<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskApplication;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    const MAX_APPLICATIONS = 5;

    public function index()
    {
        $tasks = auth()->user()->tasks()->with('applications.student', 'acceptedStudent')->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'naziv_rada' => 'required|string|max:255',
            'naziv_rada_engleski' => 'required|string|max:255',
            'zadatak_rada' => 'required|string',
            'tip_studija' => 'required|in:strucni,preddiplomski,diplomski',
        ]);

        auth()->user()->tasks()->create($request->all());

        return redirect()->route('tasks.index')->with('success', __('tasks.success_created'));
    }

    public function edit(Task $task)
    {
        if ($task->user_id !== auth()->id()) {
            abort(403);
        }

        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'naziv_rada' => 'required|string|max:255',
            'naziv_rada_engleski' => 'required|string|max:255',
            'zadatak_rada' => 'required|string',
            'tip_studija' => 'required|in:strucni,preddiplomski,diplomski',
        ]);

        $task->update($request->all());

        return redirect()->route('tasks.index')->with('success', __('tasks.success_updated'));
    }

    public function destroy(Task $task)
    {
        if ($task->user_id !== auth()->id()) {
            abort(403);
        }

        $task->delete();

        return redirect()->route('tasks.index')->with('success', __('tasks.success_deleted'));
    }

    // Prikaz svih radova za studente (samo dostupni)
    public function available()
    {
        $tasks = Task::with('user')
            ->whereNull('accepted_student_id')
            ->get();
        
        $myApplications = auth()->user()->taskApplications()
            ->orderBy('priority')
            ->get()
            ->keyBy('task_id');
        
        $appliedCount = $myApplications->count();
        $canApply = $appliedCount < self::MAX_APPLICATIONS;
        
        return view('tasks.available', compact('tasks', 'myApplications', 'appliedCount', 'canApply'));
    }

    // Prikaz prijava studenta s mogućnošću promjene prioriteta
    public function myApplications()
    {
        $applications = auth()->user()->taskApplications()
            ->with('task.user')
            ->orderBy('priority')
            ->get();
        
        return view('tasks.my-applications', compact('applications'));
    }

    // Student se prijavljuje na rad
    public function apply(Task $task)
    {
        if (!$task->isAvailable()) {
            return redirect()->back()->with('error', __('tasks.already_taken'));
        }

        $exists = TaskApplication::where('task_id', $task->id)
            ->where('student_id', auth()->id())
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', __('tasks.already_applied'));
        }

        // Provjeri ograničenje od 5 prijava
        $currentCount = auth()->user()->taskApplications()->count();
        if ($currentCount >= self::MAX_APPLICATIONS) {
            return redirect()->back()->with('error', __('tasks.max_applications_reached'));
        }

        // Automatski dodijeli sljedeći prioritet
        $nextPriority = $currentCount + 1;

        TaskApplication::create([
            'task_id' => $task->id,
            'student_id' => auth()->id(),
            'status' => 'pending',
            'priority' => $nextPriority,
        ]);

        return redirect()->back()->with('success', __('tasks.application_success'));
    }

    // Student ažurira prioritete svojih prijava
    public function updatePriorities(Request $request)
    {
        $request->validate([
            'priorities' => 'required|array',
            'priorities.*' => 'required|integer|min:1|max:5',
        ]);

        $priorities = $request->priorities;
        
        // Provjeri da su svi prioriteti jedinstveni
        if (count($priorities) !== count(array_unique($priorities))) {
            return redirect()->back()->with('error', __('tasks.priorities_must_be_unique'));
        }

        foreach ($priorities as $applicationId => $priority) {
            TaskApplication::where('id', $applicationId)
                ->where('student_id', auth()->id())
                ->update(['priority' => $priority]);
        }

        return redirect()->back()->with('success', __('tasks.priorities_updated'));
    }

    // Student povlači prijavu
    public function withdraw(TaskApplication $application)
    {
        if ($application->student_id !== auth()->id()) {
            abort(403);
        }

        if ($application->status === 'accepted') {
            return redirect()->back()->with('error', __('tasks.cannot_withdraw_accepted'));
        }

        $deletedPriority = $application->priority;
        $application->delete();

        // Ažuriraj prioritete ostalih prijava
        auth()->user()->taskApplications()
            ->where('priority', '>', $deletedPriority)
            ->decrement('priority');

        return redirect()->back()->with('success', __('tasks.application_withdrawn'));
    }

    // Nastavnik prihvaća studenta
    public function acceptStudent(Task $task, TaskApplication $application)
    {
        if ($task->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$task->isAvailable()) {
            return redirect()->back()->with('error', __('tasks.already_has_student'));
        }

        // Provjeri da li je prijava prioritet 1
        if ($application->priority !== 1) {
            return redirect()->back()->with('error', __('tasks.only_priority_one'));
        }

        // Prihvati studenta
        $task->update(['accepted_student_id' => $application->student_id]);
        $application->update(['status' => 'accepted']);

        // Odbij ostale prijave za ovaj rad
        TaskApplication::where('task_id', $task->id)
            ->where('id', '!=', $application->id)
            ->update(['status' => 'rejected']);

        // Odbij sve ostale prijave ovog studenta
        TaskApplication::where('student_id', $application->student_id)
            ->where('id', '!=', $application->id)
            ->update(['status' => 'rejected']);

        return redirect()->back()->with('success', __('tasks.student_accepted'));
    }

    // Prikaz prijava za nastavnika
    public function applications(Task $task)
    {
        if ($task->user_id !== auth()->id()) {
            abort(403);
        }

        $task->load(['applications' => function($query) {
            $query->orderBy('priority')->with('student');
        }, 'acceptedStudent']);
        
        return view('tasks.applications', compact('task'));
    }
}