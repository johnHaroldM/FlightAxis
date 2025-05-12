<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    // Show the form for creating a new task (admin only)
public function create()
{
    // Admin creates tasks, but does not assign them to anyone yet
    return view('Task.create');
}

// Store the new task in the database (admin only)
public function store(Request $request)
{
    // Validate incoming data
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'status' => 'required|in:Pending,In Progress,Completed,Cancelled',
    ]);

    // Create the new task without assigning it to a user initially
    Task::create([
        'title' => $request->title,
        'description' => $request->description,
        'assigned_to' => null, // No user assigned at creation
        'created_by' => Auth::id(), // Admin or user creating the task
        'status' => $request->status,
    ]);

    // Get unassigned tasks for index view
    $tasks = Task::whereNull('assigned_to')->paginate(10);
    
    return view('Task.index', compact('tasks'))->with('success', 'Task created successfully!');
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
}