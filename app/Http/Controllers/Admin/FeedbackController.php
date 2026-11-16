<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        $feedbacks = Feedback::latest()
            ->paginate($this->perPage($request, 8))
            ->withQueryString();

        return view('admin.feedback.index', compact('feedbacks'));
    }
}
