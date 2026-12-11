<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Feedback::with('student')
            ->whereNull('admin_hidden_at')
            ->latest();

        if (in_array($request->status, ['new', 'read'], true)) {
            $query->where('status', $request->status);
        }

        if (in_array($request->category, ['general', 'bug', 'suggestion', 'content'], true)) {
            $query->where('category', $request->category);
        }

        $feedbacks = $query->paginate(12)->withQueryString();

        $stats = [
            'total'   => Feedback::whereNull('admin_hidden_at')->count(),
            'new'     => Feedback::whereNull('admin_hidden_at')->where('status', 'new')->count(),
            'average' => round((float) Feedback::whereNull('admin_hidden_at')->whereNotNull('rating')->avg('rating'), 1),
        ];

        return view('admin.feedback.index', compact('feedbacks', 'stats'));
    }

    public function markRead(Feedback $feedback)
    {
        $feedback->update(['status' => 'read']);

        return back()->with('success', 'Feedback marked as read.');
    }

    public function destroy(Feedback $feedback)
    {
        $feedback->update(['admin_hidden_at' => now()]);

        return back()->with('success', 'Feedback removed from the admin list.');
    }
}