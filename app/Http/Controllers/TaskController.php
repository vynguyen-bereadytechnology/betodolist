<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function creatTask(Request $request)
    {
        // Validate the request data
        $request->validate([
            'task' => 'required|string|max:255',
        ]);

        // Create the task
        auth()->user()->tasks()->create([
            'task' => $request->task,
            'completed' => false,
        ]);

        return redirect()->route('home')->with('success', 'Task created successfully.');
    }

    public function deleteTask($taskId)
    {
        // Find the task by ID and ensure it belongs to the authenticated user
        $task = auth()->user()->tasks()->findOrFail($taskId);

        // Delete the task
        $task->delete();

        return redirect()->route('home')->with('success', 'Task deleted successfully.');
    }

    public function toggleTask($taskId)
    {
        // Find the task by ID and ensure it belongs to the authenticated user
        $task = auth()->user()->tasks()->findOrFail($taskId);

        // Toggle the completed status
        $task->completed = !$task->completed;
        $task->save();

        return redirect()->route('home')->with('success', 'Task status updated successfully.');
    }
}
