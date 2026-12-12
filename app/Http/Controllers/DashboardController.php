<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $resumes = Auth::user()
            ->resumes()
            ->with('recommendations.job')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('dashboard', [
            'resumes' => $resumes,
            'activeJobCount' => Job::query()->where('is_active', true)->where('is_sample', true)->count(),
            'liveJobs' => Job::query()
                ->where('is_active', true)
                ->where('is_sample', false)
                ->whereNotNull('application_url')
                ->orderByDesc('posted_at')
                ->get(),
        ]);
    }
}
