<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJobApplicationRequest;
use App\Http\Requests\UpdateJobApplicationRequest;
use App\Models\JobApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class JobApplicationController extends Controller
{
    /**
     * Display all applications of the authenticated user.
     */
   public function index(Request $request)
{
    $search = $request->input('search');
    $status = $request->input('status');

    $applications = $request->user()
        ->jobApplications()
        ->when($search, function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('company_name', 'like', "%{$search}%")
                    ->orWhere('job_title', 'like', "%{$search}%");
            });
        })
        ->when($status, function ($query, $status) {
            $query->where('status', $status);
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return Inertia::render('Applications/Index', [
        'applications' => $applications,

        'filters' => [
            'search' => $search,
            'status' => $status,
        ],
    ]);
}

    /**
     * Show the create application page.
     */
    public function create(): Response
    {
        return Inertia::render('Applications/Create');
    }

    /**
     * Store a new job application.
     */
    public function store(StoreJobApplicationRequest $request): RedirectResponse
    {
        $request->user()
            ->jobApplications()
            ->create($request->validated());

        return to_route('applications.index')
            ->with('success', 'Job application created successfully.');
    }

    /**
     * Show a single application.
     */
    public function show(
        Request $request,
        JobApplication $application
    ): Response {
        $this->ensureOwnership($request, $application);

        return Inertia::render('Applications/Show', [
            'application' => $application,
        ]);
    }

    /**
     * Show the edit page.
     */
    public function edit(
        Request $request,
        JobApplication $application
    ): Response {
        $this->ensureOwnership($request, $application);

        return Inertia::render('Applications/Edit', [
            'application' => $application,
        ]);
    }

    /**
     * Update an application.
     */
    public function update(
        UpdateJobApplicationRequest $request,
        JobApplication $application
    ): RedirectResponse {
        $this->ensureOwnership($request, $application);

        $application->update($request->validated());

        return to_route('applications.index')
            ->with('success', 'Job application updated successfully.');
    }

    /**
     * Delete an application.
     */
    public function destroy(
        Request $request,
        JobApplication $application
    ): RedirectResponse {
        $this->ensureOwnership($request, $application);

        $application->delete();

        return to_route('applications.index')
            ->with('success', 'Job application deleted successfully.');
    }

    /**
     * Prevent users from accessing another user's application.
     */
    private function ensureOwnership(
        Request $request,
        JobApplication $application
    ): void {
        abort_unless(
            $application->user_id === $request->user()->id,
            403
        );
    }
}
