<?php

namespace App\Http\Controllers\Teacher;


use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Attendance;
use App\Models\ClassMeeting;
use App\Models\ClassSchedule;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Show the attendance grid for a class.
     */
    public function index(Request $request, SchoolClass $schoolClass)
    {
        $class = $schoolClass;
        $students = $class->students()->orderBy('students.last_name')->get();

        // Your ClassSchedule uses the column 'day' (not 'day_of_week')
        $schedules = ClassSchedule::where('class_id', $class->id)->get();
        $scheduledDays = $schedules->pluck('day')->toArray();

        $selectedMonth = $request->get('month', Carbon::now()->format('Y-m'));

        $startDate = Carbon::parse($selectedMonth . '-01')->startOfMonth();
        $endDate = Carbon::parse($selectedMonth . '-01')->endOfMonth();

        // Build dates from the recurring schedule
        $scheduleDates = [];
        for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {
            if (in_array($date->format('l'), $scheduledDays)) {
                $scheduleDates[] = [
                    'date' => $date->format('Y-m-d'),
                    'type' => 'schedule',
                ];
            }
        }

        // Merge in any manually added make-up dates
        $manualDates = ClassMeeting::where('class_id', $class->id)
            ->whereBetween('meeting_date', [$startDate, $endDate])
            ->orderBy('meeting_date')
            ->get()
            ->map(fn($m) => ['date' => $m->meeting_date, 'type' => 'manual'])
            ->toArray();

        $dates = collect(array_merge($scheduleDates, $manualDates))
            ->unique('date')
            ->sortBy('date')
            ->values();

        // Fetch all attendance records for the month, keyed by "studentId_date"
        $records = Attendance::where('class_id', $class->id)
            ->whereBetween('attendance_date', [$startDate, $endDate])
            ->get()
            ->keyBy(fn($item) => $item->student_number . '_' . $item->attendance_date);

        return view('Classes.attendance', compact(
            'class',
            'students',
            'dates',
            'records',
            'selectedMonth'
        ));
    }

    /**
     * Add a manual make-up class date.
     */
    public function addDate(Request $request, SchoolClass $schoolClass)
    {
        $class = $schoolClass;

        $request->validate([
            'meeting_date' => 'required|date',
        ]);

        // Check if the date already exists as a scheduled class day
        $dayOfWeek = \Carbon\Carbon::parse($request->meeting_date)->format('l'); // e.g. "Monday"

        $alreadyScheduled = ClassSchedule::where('class_id', $class->id)
            ->where('day', $dayOfWeek)
            ->exists();

        if ($alreadyScheduled) {
            return redirect()
                ->route('classes.attendance', ['schoolClass' => $class->id])
                ->with('error', 'That date is already covered by the class schedule.');
        }

        ClassMeeting::firstOrCreate([
            'class_id' => $class->id,
            'meeting_date' => $request->meeting_date,
        ]);

        return redirect()
            ->route('classes.attendance', ['schoolClass' => $class->id])
            ->with('success', 'Date added successfully.');
    }

    /**
     * Save attendance records (today only).
     */
    public function store(Request $request, SchoolClass $schoolClass)
    {
        $class = $schoolClass;
        $request->validate([
            'attendance' => 'nullable|array',
        ]);

        foreach ($request->attendance ?? [] as $student_id => $dates) {
            foreach ($dates as $date => $status) {

                // Only allow saving today's attendance
                if (!Carbon::parse($date)->isToday()) {
                    continue;
                }

                if ($status === null || $status === '') {
                    continue;
                }

                if (!in_array($status, ['P', 'A', 'L', 'E'])) {
                    continue;
                }

                Attendance::updateOrCreate(
                    [
                        'student_id' => $student_id,
                        'class_id' => $class->id,
                        'attendance_date' => $date,
                    ],
                    ['status' => $status]
                );
            }
        }

        return back()->with('success', 'Attendance saved successfully.');
    }

    /**
     * Delete a manual make-up date (only if no attendance has been recorded for it).
     */
    public function deleteDate(SchoolClass $schoolClass, string $date)
    {
        $class = $schoolClass;
        $hasAttendance = Attendance::where('class_id', $class->id)
            ->where('attendance_date', $date)
            ->whereNotNull('status')
            ->exists();

        if ($hasAttendance) {
            return redirect()
                ->route('classes.attendance', ['schoolClass' => $class->id])
                ->with('error', 'This make-up class date cannot be deleted because attendance has already been saved.');
        }

        ClassMeeting::where('class_id', $class->id)
            ->where('meeting_date', $date)
            ->delete();

        return redirect()
            ->route('classes.attendance', ['schoolClass' => $class->id])
            ->with('success', 'Make-up class date deleted successfully.');
    }

    /**
     * Render the print-friendly attendance summary.
     */
    public function printSummary(Request $request, SchoolClass $schoolClass)
    {
        $class = $schoolClass;
        $request->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
        ]);

        $students = $class->students()->orderBy('students.last_name')->get();

        $records = Attendance::where('class_id', $class->id)
            ->whereBetween('attendance_date', [$request->from_date, $request->to_date])
            ->get()
            ->groupBy('student_number');

        return view('Classes.print-summary', compact(
            'class',
            'students',
            'records',
        ) + [
            'fromDate' => $request->from_date,
            'toDate' => $request->to_date,
        ]);
    }
}