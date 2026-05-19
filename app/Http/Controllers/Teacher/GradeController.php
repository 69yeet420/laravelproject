<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\GradeEditRequest;
use App\Models\GradeUpload;
use App\Models\User;
use App\Notifications\GradeSubmittedNotification;
use App\Notifications\GradeEditRequestNotification;
use App\Notifications\GradeApprovedNotification;  // not used here but good to import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;


class GradeController extends Controller
{
    /**
     * Show the grade sheet for a class.
     */
    public function show(int $classId)
    {
        $teacherId = Teacher::where('user_id', Auth::id())->value('id');

        $class = SchoolClass::where('id', $classId)
            ->where('teacher_id', $teacherId)
            ->with(['gradeUploads'])
            ->firstOrFail();

        $terms = ['prelims', 'midterms', 'finals'];
        $uploads = [];
        $grades = [];

        foreach ($terms as $term) {
            $upload = $class->gradeUploadForTerm($term);
            $uploads[$term] = $upload;
            if ($upload && $upload->grades_json) {
                $grades[$term] = json_decode($upload->grades_json, true);
            }
        }

        $students = $this->mergeGrades($grades, $terms);

        // --- ITO ANG BAGONG CODES ---
        $editRequests = [];
        $editApprovedStatus = [];
        foreach ($terms as $term) {
            // Status ng request (Pending)
            $editRequests[$term] = GradeEditRequest::where('class_id', $classId)
                ->where('teacher_id', $teacherId)
                ->where('term', $term)
                ->where('status', 'pending')
                ->exists();

            // Status ng request (Approved) - Ito ang mag-uunlock ng button
            $editApprovedStatus[$term] = GradeEditRequest::where('class_id', $classId)
                ->where('teacher_id', $teacherId)
                ->where('term', $term)
                ->where('status', 'approved')
                ->exists();
        }

        return view('Faculty.grades.show', compact(
            'class',
            'uploads',
            'grades',
            'students',
            'terms',
            'editRequests',
            'editApprovedStatus'
        ));
    }
    public function upload(Request $request, int $classId)
    {
        $teacherId = Teacher::where('user_id', Auth::id())->value('id');

        $class = SchoolClass::where('id', $classId)
            ->where('teacher_id', $teacherId)
            ->firstOrFail();

        $request->validate([
            'term' => 'required|in:prelims,midterms,finals',
            'file' => 'required|file|mimes:xlsx|max:10240',
            'password' => 'required|string',
        ]);

        // Password confirmation
        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()->withErrors(['password' => 'Incorrect password. Please try again.'])
                ->withInput();
        }

        $term = $request->term;

        // Kunin ang existing record
        $existing = $class->gradeUploadForTerm($term);

        // Check if grades are approved and if teacher has permission to edit
        if ($existing && $existing->isApproved()) {
            if (!$existing->canBeEditedBy($teacherId)) {
                return back()->withErrors([
                    'file' => 'Grades for this term have already been approved. Submit an edit request to make changes.'
                ]);
            }
        }

        // Store the file
        $file = $request->file('file');
        $filename = $file->getClientOriginalName();
        $path = $file->store("grade_uploads/{$classId}/{$term}", 'local');

        // Parse the Excel file
        $parsed = $this->parseGradeFile(Storage::disk('local')->path($path));

        if (empty($parsed)) {
            Storage::disk('local')->delete($path);
            return back()->withErrors([
                'file' => 'Could not read grade data from the file. Make sure you are using the correct template.'
            ]);
        }

        // Delete old upload record for this term if re-uploading (Approved but Edit Granted)
        if ($existing) {
            if (Storage::disk('local')->exists($existing->file_path)) {
                Storage::disk('local')->delete($existing->file_path);
            }
            $existing->delete();
        }

        // Create new record with 'uploaded' status
        GradeUpload::create([
            'class_id' => $classId,
            'uploaded_by' => $teacherId,
            'term' => $term,
            'file_path' => $path,
            'original_filename' => $filename,
            'grades_json' => json_encode($parsed),
            'status' => 'uploaded',
        ]);

        return redirect()->route('teacher.grades.show', $classId)
            ->with('success', ucfirst($term) . ' grades uploaded successfully. You can now review and submit them.');
    }

    /**
     * Submit uploaded grades to the registrar for approval.
     */
    public function submit(Request $request, int $classId)
    {
        $teacherId = Teacher::where('user_id', Auth::id())->value('id');

        $class = SchoolClass::where('id', $classId)
            ->where('teacher_id', $teacherId)
            ->firstOrFail();

        $request->validate([
            'term' => 'required|in:prelims,midterms,finals',
        ]);

        $upload = $class->gradeUploadForTerm($request->term);

        if (!$upload || $upload->status !== 'uploaded') {
            return back()->withErrors(['term' => 'No uploaded grades found for this term, or grades have already been submitted.']);
        }

        $upload->update([
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        // Notify all admins
        $admins = User::where('role', 'admin')->orWhere('role', 'registrar')->get();
        foreach ($admins as $admin) {
            $admin->notify(new GradeSubmittedNotification(
                teacherName: Auth::user()->name,
                classCode: $class->code,
                className: $class->name,
                section: $class->section,
                term: ucfirst($request->term),
            ));
        }

        return redirect()->route('teacher.grades.show', $classId)
            ->with('success', ucfirst($request->term) . ' grades submitted for registrar approval.');
    }

    /**
     * Submit an edit request for an approved term.
     */
    public function editRequest(Request $request, int $classId)
    {
        $teacherId = Teacher::where('user_id', Auth::id())->value('id');

        $class = SchoolClass::where('id', $classId)
            ->where('teacher_id', $teacherId)
            ->firstOrFail();

        $request->validate([
            'term' => 'required|in:prelims,midterms,finals',
            'reason' => 'required|string|min:10|max:500',
        ]);

        // Prevent duplicate pending requests
        $existing = GradeEditRequest::where('class_id', $classId)
            ->where('teacher_id', $teacherId)
            ->where('term', $request->term)
            ->where('status', 'pending')
            ->exists();

        if ($existing) {
            return back()->withErrors(['reason' => 'You already have a pending edit request for this term.']);
        }

        GradeEditRequest::create([
            'class_id' => $classId,
            'teacher_id' => $teacherId,
            'term' => $request->term,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        // Notify all admins
        $admins = User::where('role', 'admin')->orWhere('role', 'registrar')->get();
        foreach ($admins as $admin) {
            $admin->notify(new GradeEditRequestNotification(
                teacherName: Auth::user()->name,
                classCode: $class->code,
                term: $request->term,
            ));
        }

        return redirect()->route('teacher.grades.show', $classId)
            ->with('success', 'Edit request submitted. The admin will review your request.');
    }

    /**
     * Download the student list as CSV.
     */
    public function downloadList(int $classId)
    {
        $teacherId = Teacher::where('user_id', Auth::id())->value('id');

        $class = SchoolClass::where('id', $classId)
            ->where('teacher_id', $teacherId)
            ->with(['gradeUploads', 'students'])
            ->firstOrFail();

        $terms = ['prelims', 'midterms', 'finals'];
        $grades = [];
        foreach ($terms as $term) {
            $upload = $class->gradeUploadForTerm($term);
            if ($upload && $upload->grades_json) {
                $grades[$term] = collect(json_decode($upload->grades_json, true))->keyBy('id');
            }
        }

        $rows[] = [
            '#',
            'Student ID',
            'Name',
            'Course',
            'Year Level',
            'Prelims Avg',
            'Prelims Equiv',
            'Midterms Avg',
            'Midterms Equiv',
            'Finals Avg',
            'Finals Equiv',
            'Final Grade',
            'Final Equiv',
            'Remarks'
        ];

        $i = 1;
        foreach ($class->students as $student) {
            $sid = $student->student_number ?? '';
            $course = $student->course ?? '';
            $yrLevel = $student->year_level ?? '';

            $row = [$i++, $sid, $student->name, $course, $yrLevel];

            $lastFg = $lastEquiv = $lastRemarks = '';
            foreach ($terms as $term) {
                $g = $grades[$term][$sid] ?? null;
                $row[] = $g['avg'] ?? '';
                $row[] = $g['equiv'] ?? '';
                if ($g) {
                    $lastFg = $g['final_grade'] ?? '';
                    $lastEquiv = $g['final_equiv'] ?? '';
                    $lastRemarks = $g['remarks'] ?? '';
                }
            }
            $row[] = $lastFg;
            $row[] = $lastEquiv;
            $row[] = $lastRemarks;
            $rows[] = $row;
        }

        $filename = 'grade_list_' . $class->code . '_' . $class->section . '.csv';
        $csv = implode("\n", array_map(fn($r) => implode(',', array_map(fn($v) => '"' . str_replace('"', '""', $v) . '"', $r)), $rows));

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Download the grade template Excel file.
     */
    public function downloadTemplate(int $classId)
    {
        $teacherId = Teacher::where('user_id', Auth::id())->value('id');

        $class = SchoolClass::where('id', $classId)
            ->where('teacher_id', $teacherId)
            ->firstOrFail();

        $spreadsheet = new Spreadsheet();

        $headerStyle = [
            'font' => [
                'bold' => true,
                'name' => 'Arial',
                'size' => 10,
                'color' => ['argb' => 'FFFFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF01273E']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ];
        $labelStyle = [
            'font' => ['bold' => true, 'name' => 'Arial', 'size' => 10],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
        ];
        $cellStyle = [
            'font' => ['name' => 'Arial', 'size' => 10],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ];

        // ── stlist sheet ──────────────────────────────────────────────
        $stlist = $spreadsheet->getActiveSheet();
        $stlist->setTitle('stlist');

        $stlist->setCellValue('B1', 'SCHEDULE');
        $stlist->setCellValue('F1', 'STUDENT FINAL MARKING');
        $stlist->setCellValue('B2', 'DATE');
        $stlist->setCellValue('E2', 'DRP');
        $stlist->setCellValue('F2', 'FAILURE DUE TO ABSTRACT');
        $stlist->setCellValue('B3', 'TIME');
        $stlist->setCellValue('E3', 'INC');
        $stlist->setCellValue('F3', 'INCOMPLETE');
        $stlist->setCellValue('B4', 'ROOM');
        $stlist->setCellValue('E4', 'IP');
        $stlist->setCellValue('F4', 'IN PROGRESS');
        $stlist->setCellValue('B5', 'UNIT');
        $stlist->setCellValue('B6', 'LECTURE/LAB');
        foreach (['B2', 'B3', 'B4', 'B5', 'B6'] as $cell) {
            $stlist->getStyle($cell)->applyFromArray($labelStyle);
        }

        $stlist->setCellValue('A11', 'STUDENT LIST');
        $stlist->getStyle('A11')->getFont()->setBold(true);

        // Column headers row 13 - use coordinate strings instead of column numbers
        $stlistHeaders = [
            'A13' => 'NO.',
            'B13' => 'STUDENT NUMBER',
            'C13' => 'STUDENT NAME',
            'D13' => 'ACADEMIC PROGRAM'
        ];
        foreach ($stlistHeaders as $coord => $label) {
            $stlist->setCellValue($coord, $label);
            $stlist->getStyle($coord)->applyFromArray($headerStyle);
        }

        // 40 student rows
        for ($r = 14; $r <= 53; $r++) {
            $stlist->setCellValue('A' . $r, $r - 13);
            foreach (['A', 'B', 'C', 'D'] as $col) {
                $stlist->getStyle($col . $r)->applyFromArray($cellStyle);
            }
        }

        $stlist->getColumnDimension('A')->setWidth(6);
        $stlist->getColumnDimension('B')->setWidth(18);
        $stlist->getColumnDimension('C')->setWidth(28);
        $stlist->getColumnDimension('D')->setWidth(20);
        $stlist->getColumnDimension('E')->setWidth(8);
        $stlist->getColumnDimension('F')->setWidth(26);

        // ── Grade Sheet ───────────────────────────────────────────────
        $gs = $spreadsheet->createSheet();
        $gs->setTitle('Grade Sheet');

        $groupHeaders = [
            'A1' => 'NO.',
            'B1' => 'STUDENT NUMBER',
            'C1' => 'STUDENT NAME',
            'D1' => 'QUIZZES',
            'I1' => 'AVERAGE',
            'J1' => 'CLASS STANDING',
            'O1' => 'AVERAGE',
            'P1' => 'MAJOR EXAM',
            'Q1' => 'FINAL GRADE',
            'R1' => 'EQUIVALENT',
            'S1' => 'REMARKS',
        ];
        foreach ($groupHeaders as $coord => $val) {
            $gs->setCellValue($coord, $val);
            $gs->getStyle($coord)->applyFromArray($headerStyle);
        }
        $gs->mergeCells('D1:H1');
        $gs->mergeCells('J1:N1');
        foreach (['A', 'B', 'C', 'I', 'O', 'P', 'Q', 'R', 'S'] as $col) {
            $gs->mergeCells("{$col}1:{$col}2");
            $gs->getStyle("{$col}1")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        }

        $subStyle = [
            'font' => [
                'bold' => true,
                'name' => 'Arial',
                'size' => 10,
                'color' => ['argb' => 'FFFFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFD9D9D9']
            ],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ];
        $subLabels = [
            'D2' => 'Q1',
            'E2' => 'Q2',
            'F2' => 'Q3',
            'G2' => 'Q4',
            'H2' => 'Q5',
            'I2' => 'AVG',
            'J2' => 'CS1',
            'K2' => 'CS2',
            'L2' => 'CS3',
            'M2' => 'CS4',
            'N2' => 'CS5',
            'O2' => 'AVG',
            'P2' => 'EXAM',
            'Q2' => 'FINAL',
            'R2' => 'EQUIV',
            'S2' => 'REMARKS',
        ];
        foreach ($subLabels as $coord => $val) {
            $gs->setCellValue($coord, $val);
            $gs->getStyle($coord)->applyFromArray($subStyle);
        }

        // Student rows 3–42 - use coordinate strings throughout
        $gsColumns = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S'];
        for ($i = 1; $i <= 40; $i++) {
            $r = $i + 2;
            $stR = $i + 13;
            $gs->setCellValue("A{$r}", $i);
            $gs->setCellValue("B{$r}", "=stlist!B{$stR}");
            $gs->setCellValue("C{$r}", "=stlist!C{$stR}");
            $gs->setCellValue("I{$r}", "=IFERROR(AVERAGE(D{$r}:H{$r}),\"\")");
            $gs->setCellValue("O{$r}", "=IFERROR(AVERAGE(J{$r}:N{$r}),\"\")");
            $gs->setCellValue("Q{$r}", "=IFERROR(I{$r}*0.2+O{$r}*0.4+P{$r}*0.4,\"\")");
            $gs->setCellValue("R{$r}", "=IFERROR(IFS(Q{$r}>=96,1,Q{$r}>=93,1.25,Q{$r}>=90,1.5,Q{$r}>=87,1.75,Q{$r}>=84,2,Q{$r}>=81,2.25,Q{$r}>=78,2.5,Q{$r}>=75,2.75,Q{$r}>=70,3,TRUE,5),\"\")");
            foreach ($gsColumns as $col) {
                $gs->getStyle("{$col}{$r}")->applyFromArray($cellStyle);
            }
        }

        $colWidths = [
            'A' => 6,
            'B' => 18,
            'C' => 28,
            'D' => 8,
            'E' => 8,
            'F' => 8,
            'G' => 8,
            'H' => 8,
            'I' => 8,
            'J' => 8,
            'K' => 8,
            'L' => 8,
            'M' => 8,
            'N' => 8,
            'O' => 8,
            'P' => 10,
            'Q' => 12,
            'R' => 10,
            'S' => 14
        ];
        foreach ($colWidths as $col => $w) {
            $gs->getColumnDimension($col)->setWidth($w);
        }

        $spreadsheet->setActiveSheetIndex(0);

        $filename = 'grade_sheet_' . $class->code . '_' . $class->section . '.xlsx';
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Get file history for a term (JSON response).
     */
    public function fileHistory(int $classId, string $term)
    {
        $teacherId = Teacher::where('user_id', Auth::id())->value('id');

        $class = SchoolClass::where('id', $classId)
            ->where('teacher_id', $teacherId)
            ->firstOrFail();

        $uploads = GradeUpload::where('class_id', $classId)
            ->where('term', $term)
            ->orderBy('created_at', 'desc')
            ->get(['original_filename', 'status', 'created_at', 'submitted_at']);

        return response()->json($uploads);
    }

    // ─────────────────────────────────────────────────────────────
    // Private helpers
    // ─────────────────────────────────────────────────────────────

    /**
     * Parse an uploaded Excel grade file.
     * Returns array of student grade rows.
     */
    private function parseGradeFile(string $filePath): array
    {
        try {
            $filePath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $filePath);

            // Load WITHOUT read-data-only so formulas can be calculated
            $spreadsheet = IOFactory::load($filePath);

            $stlist = $spreadsheet->getSheetByName('stlist')
                ?? $spreadsheet->getSheet(0);

            $gs = $spreadsheet->getSheetByName('Grade Sheet')
                ?? ($spreadsheet->getSheetCount() > 1
                    ? $spreadsheet->getSheet(1)
                    : $spreadsheet->getActiveSheet());

            $parsed = [];

            // stlist data starts at row 14, Grade Sheet data starts at row 3
            // stlist row 14 = Grade Sheet row 3, offset = 11
            for ($stRow = 14; $stRow <= 53; $stRow++) {
                $id = trim((string) ($stlist->getCell('B' . $stRow)->getValue() ?? ''));
                $name = trim((string) ($stlist->getCell('C' . $stRow)->getValue() ?? ''));

                // Skip empty student rows
                if (!$id && !$name)
                    continue;

                $gsRow = $stRow - 11;

                // Use getCalculatedValue() to evaluate the formulas
                try {
                    $finalGrade = $gs->getCell('Q' . $gsRow)->getCalculatedValue();
                    $equiv = $gs->getCell('R' . $gsRow)->getCalculatedValue();
                } catch (\Throwable $calcErr) {
                    $finalGrade = null;
                    $equiv = null;
                }

                $remarks = trim((string) ($gs->getCell('S' . $gsRow)->getValue() ?? ''));

                $parsed[] = [
                    'id' => $id ?: '',
                    'name' => $name ?: '',
                    'avg' => $this->fmt($finalGrade),
                    'equiv' => $this->fmt($equiv),
                    'final_grade' => $this->fmt($finalGrade),
                    'final_equiv' => $this->fmt($equiv),
                    'remarks' => $remarks ?: '',
                ];
            }

            \Log::debug('Parsed ' . count($parsed) . ' student rows from stlist');

            return $parsed;

        } catch (\Throwable $e) {
            \Log::error('Grade file parse error: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            return [];
        }
    }

    /**
     * Merge grades from multiple terms into a unified student list.
     */
    private function mergeGrades(array $gradesByTerm, array $terms): array
    {
        $map = [];
        foreach ($terms as $term) {
            if (empty($gradesByTerm[$term]))
                continue;
            foreach ($gradesByTerm[$term] as $row) {
                $id = $row['id'];
                if (!isset($map[$id])) {
                    $map[$id] = ['id' => $id, 'name' => $row['name']];
                }
                $map[$id]["{$term}_avg"] = $row['avg'] ?? '';
                $map[$id]["{$term}_equiv"] = $row['equiv'] ?? '';
                $map[$id]['final_grade'] = $row['final_grade'] ?? '';
                $map[$id]['final_equiv'] = $row['final_equiv'] ?? '';
                $map[$id]['remarks'] = $row['remarks'] ?? '';
            }
        }
        return array_values($map);
    }

    private function fmt($val): string
    {
        if ($val === null || $val === '')
            return '';
        $n = is_numeric($val) ? (float) $val : null;
        return $n !== null ? number_format($n, 2) : (string) $val;
    }

    private function lastIndexOf(array $arr, callable $fn): int|false
    {
        for ($i = count($arr) - 1; $i >= 0; $i--) {
            if ($fn($arr[$i]))
                return $i;
        }
        return false;
    }
}

