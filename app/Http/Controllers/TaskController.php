<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TaskController extends Controller
{
    // Show the form for creating a new task (admin only)
public function create()
{
      $users = User::orderBy('name')->get();
    // Admin creates tasks, but does not assign them to anyone yet
    return view('Task.create',compact('users'));
}

// Store the new task in the database (admin only)
public function store(Request $request)
{
    // Validate incoming data
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'status' => 'required|in:Pending,In Progress,Completed,Cancelled',
        'user_id' => 'nullable|exists:users,id',
        'due_date' => 'nullable|date|after_or_equal:today',
        'priority' => 'nullable|in:Low,Medium,High',
    ]);

    Log::info('Creating task', $validated + ['created_by' => Auth::id()]);

    // Create the new task
    $task = Task::create([
        'title' => $validated['title'],
        'description' => $validated['description'],
        'assigned_to' => $validated['user_id'],
        'created_by' => Auth::id(),
        'status' => $validated['status'],
        'due_date' => $validated['due_date'],
        'priority' => $validated['priority'],
    ]);

    Log::info('Task successfully created', ['task_id' => $task->id]);

    // Return JSON response for AJAX
    if ($request->wantsJson() || $request->ajax()) {
        return response()->json([
            'success' => true,
            'message' => 'Task created successfully!',
            'task' => $task
        ]);
    }

    // Traditional redirect for non-AJAX requests
    return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
}


// Show all tasks (for admin or employee to see unassigned tasks)
public function index()
{
    $tasks = Task::whereNull('assigned_to')->paginate(10); // Paginate the results (10 tasks per page)

    return view('Task.index', compact('tasks'));
}

// Employee can take a task (assign themselves)
public function takeTask($id)
{
    // Find the task
    $task = Task::findOrFail($id);

    // Ensure the task is not already taken (status is 'Pending' and not assigned)
    if ($task->assigned_to === null && $task->status === 'Pending') {
        // Assign the task to the currently authenticated employee
        $task->assigned_to = Auth::id(); // Employee assigns themselves to the task
        $task->status = 'In Progress'; // Update task status to "In Progress"
        $task->save();

        // Get unassigned tasks for the index view
        $tasks = Task::whereNull('assigned_to')->paginate(10);
        
        return view('Task.index', compact('tasks'))->with('success', 'You have taken the task successfully!');
    }

    // Get unassigned tasks for the index view
    $tasks = Task::whereNull('assigned_to')->paginate(10);
    
    return view('Task.index', compact('tasks'))->with('error', 'This task is already taken or not available.');
}

// Admin and employee can view specific tasks
public function show($id)
{
    $task = Task::with('invoices')->findOrFail($id); // You can add invoices relationship if necessary
    return view('Task.show', compact('task'));
}
public function getMyTasks()
{
    try {
        $tasks = Task::where('assigned_to', Auth::id())
            ->with(['creator:id,name', 'assignee:id,name'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $tasks,
            'message' => 'Tasks retrieved successfully'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to retrieve tasks',
            'error' => $this->errorMessage($e)
        ], 500);
    }
}


    // API: Get all unassigned tasks (available for employees to take)
   public function getAvailableTasks()
{
    try {
        $tasks = Task::whereNull('assigned_to')
            ->where('status', 'Pending')
        ->with(['creator:id,name', 'assignee:id,name']) // <--- fixed here
            ->orderBy('created_at', 'desc')
            ->get();

        // Log the result
        Log::info('Available tasks retrieved:', ['task_count' => $tasks->count(), 'task_ids' => $tasks->pluck('id')]);

        return response()->json([
            'success' => true,
            'data' => $tasks,
            'message' => 'Available tasks retrieved successfully'
        ]);
    } catch (\Exception $e) {
        Log::error('Failed to retrieve available tasks: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Failed to retrieve available tasks',
            'error' => $this->errorMessage($e)
        ], 500);
    }
}

    // API: Employee takes a task (assigns themselves)
    public function takeTaskApi($id)
    {
        try {
            $task = Task::findOrFail($id);

            // Check if task is available
            if ($task->assigned_to !== null) {
                return response()->json([
                    'success' => false,
                    'message' => 'This task is already assigned to someone else.'
                ], 400);
            }

            if ($task->status !== 'Pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'This task is not available for assignment.'
                ], 400);
            }

            // Assign task to current user
            $task->assigned_to = Auth::id();
            $task->status = 'In Progress';
            $task->save();

            // Log activity
            $this->logActivity('task', 'assigned', "Task '{$task->title}' was assigned to you");

            return response()->json([
                'success' => true,
                'message' => 'Task assigned successfully!',
                'data' => $task->load(['creator:id,name', 'assignee:id,name'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to assign task',
                'error' => $this->errorMessage($e)
            ], 500);
        }
    }
public function destroy(Task $task)
{
    try {
        $task->delete(); // 👈 Soft delete

        return redirect()->route('tasks.index')
            ->with('success', 'Task moved to trash successfully.');
    } catch (\Exception $e) {
        return redirect()->back()
            ->with('error', 'Failed to delete the task. Please try again.');
    }
}

    // API: Update task status
    public function updateTaskStatus(Request $request, $id)
    {
        try {
            $request->validate([
                'status' => 'required|in:Pending,In Progress,Completed,Cancelled'
            ]);

            $task = Task::findOrFail($id);

            // Check if user is assigned to this task
            if ($task->assigned_to !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not assigned to this task.'
                ], 403);
            }

            $oldStatus = $task->status;
            $task->status = $request->status;
            $task->save();

            // Log activity
            $this->logActivity('task', 'updated', "Task '{$task->title}' status changed from {$oldStatus} to {$request->status}");

            return response()->json([
                'success' => true,
                'message' => 'Task status updated successfully!',
                'data' => $task->load(['creator:id,name', 'assignedUser:id,name'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update task status',
                'error' => $this->errorMessage($e)
            ], 500);
        }
    }

    // Helper method to log activities
    private function logActivity($type, $action, $description)
    {
        // You can create an Activity model or log to a activities table
        // For now, we'll assume you have an activities table
        DB::table('activities')->insert([
            'user_id' => Auth::id(),
            'type' => $type,
            'action' => $action,
            'description' => $description,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
    // In your controller
    public function checkAdminStatus()
    {
        return response()->json([
            'isAdmin' => auth()->user()->isAdmin(),
            'role' => auth()->user()->role?->name,
            'permissions' => auth()->user()->permissions()->pluck('name')
        ]);
    }
}