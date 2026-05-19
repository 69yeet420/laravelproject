<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Notifications\GradeApprovedNotification;
use App\Notifications\EditRequestResolvedNotification;
use App\Models\GradeEditRequest;
use App\Models\GradeUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminGradeController extends Controller
{
    public function index()
    {
        $pendingUploads = GradeUpload::where('status', 'submitted')
            ->with('classRoom', 'uploader')->get();
        $pendingRequests = GradeEditRequest::where('status', 'pending')
            ->with('classRoom', 'teacher')->get();

        return view('admin.grades', compact('pendingUploads', 'pendingRequests'));
    }

    // Registrar approves a submitted grade upload → status becomes 'approved'
    public function approveUpload(int $id)
    {
        $upload = GradeUpload::findOrFail($id);
        $upload->update(['status' => 'approved', 'approved_at' => now()]);

        // Notify the teacher
        $upload->uploader->notify(new GradeApprovedNotification(
            term: $upload->term,
            classCode: $upload->classRoom->code,
        ));

        return back()->with('success', 'Grades approved successfully.');
    }

    // Admin approves an edit request → teacher can re-upload
    public function approveEditRequest(int $id)
    {
        $req = GradeEditRequest::findOrFail($id);
        $req->update(['status' => 'approved', 'resolved_at' => now()]);

        // Notify the teacher
        $req->teacher->notify(new EditRequestResolvedNotification(
            status: 'approved',
            term: $req->term,
            classCode: $req->classRoom->code,
        ));

        return back()->with('success', 'Edit request approved. Teacher can now re-upload.');
    }

    public function denyEditRequest(int $id)
    {
        $req = GradeEditRequest::findOrFail($id);
        $req->update(['status' => 'denied', 'resolved_at' => now()]);

        $req->teacher->notify(new EditRequestResolvedNotification(
            status: 'denied',
            term: $req->term,
            classCode: $req->classRoom->code,
        ));

        return back()->with('success', 'Edit request denied.');
    }
}