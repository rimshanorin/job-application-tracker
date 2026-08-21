<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
  public function index(Request $request): Response
{
    $user = $request->user();

    $totalApplications = $user->jobApplications()->count();

    $appliedCount = $user->jobApplications()
        ->where('status', 'applied')
        ->count();

    $reviewingCount = $user->jobApplications()
        ->where('status', 'reviewing')
        ->count();

    $interviewCount = $user->jobApplications()
        ->where('status', 'interview')
        ->count();

    $offerCount = $user->jobApplications()
        ->where('status', 'offer')
        ->count();

    $rejectedCount = $user->jobApplications()
        ->where('status', 'rejected')
        ->count();

    $recentApplications = $user->jobApplications()
        ->latest()
        ->take(5)
        ->get();

    // Calculate percentages safely
    $getPercentage = function ($count) use ($totalApplications) {
        if ($totalApplications === 0) {
            return 0;
        }

        return round(($count / $totalApplications) * 100);
    };

    return Inertia::render('Dashboard', [
        'stats' => [
            'total' => $totalApplications,
            'applied' => $appliedCount,
            'reviewing' => $reviewingCount,
            'interview' => $interviewCount,
            'offer' => $offerCount,
            'rejected' => $rejectedCount,
        ],

        'analytics' => [
            'appliedPercentage' => $getPercentage($appliedCount),
            'reviewingPercentage' => $getPercentage($reviewingCount),
            'interviewPercentage' => $getPercentage($interviewCount),
            'offerPercentage' => $getPercentage($offerCount),
            'rejectedPercentage' => $getPercentage($rejectedCount),

            'successRate' => $getPercentage($offerCount),
            'interviewRate' => $getPercentage($interviewCount),
        ],

        'recentApplications' => $recentApplications,
    ]);
}
}
