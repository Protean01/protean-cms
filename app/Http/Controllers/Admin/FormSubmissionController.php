<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FormSubmission;
use Illuminate\Http\Request;

class FormSubmissionController extends Controller
{
    public function index(Request $request)
    {
        $query = FormSubmission::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('form_type', $request->type);
        }

        $submissions = $query->paginate(20)->withQueryString();

        $counts = [
            'new'      => FormSubmission::where('status', 'new')->count(),
            'read'     => FormSubmission::where('status', 'read')->count(),
            'archived' => FormSubmission::where('status', 'archived')->count(),
        ];

        return view('admin.submissions.index', compact('submissions', 'counts'));
    }

    public function show(FormSubmission $submission)
    {
        if ($submission->isNew()) {
            $submission->markRead();
        }
        return view('admin.submissions.show', compact('submission'));
    }

    public function updateStatus(Request $request, FormSubmission $submission)
    {
        $request->validate(['status' => ['required', 'in:new,read,archived']]);
        $submission->update(['status' => $request->status]);
        return back()->with('success', 'Status updated.');
    }

    public function destroy(FormSubmission $submission)
    {
        $submission->delete();
        return redirect()->route('admin.submissions.index')->with('success', 'Submission deleted.');
    }
}
