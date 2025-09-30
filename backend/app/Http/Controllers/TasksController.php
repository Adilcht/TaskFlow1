<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TasksController extends Controller
{
    /**
     * Create a new task.
     */
   public function createTask(Request $request)
{
    $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'nullable|string',
        'status'      => 'required|in:pending,in_progress,completed',
        'assigned_to' => 'required|exists:users,id',
    ]);

    $task = Task::create([
        'title'       => $request->title,
        'description' => $request->description,
        'status'      => $request->status,
        'assigned_to' => $request->assigned_to,
        'created_by'  => Auth::id(),
    ]);

    // 🔹 نجيب التاش مع العلاقات
    $task = Task::with('assignedUser', 'creator')->find($task->id);

    return response()->json([
        'message' => 'Task created successfully ✅',
        'task'    => $task
    ], 201);
}


 /**
     * read all tasks.
     */
     public function getAllTasks(Request $request)
    {
        // نجيب جميع التاسكات + المستخدم اللي تسند ليه
        $tasks = Task::with('assignedUser', 'creator')->get();

        // نرجعهم بصيغة JSON
        return response()->json($tasks);
    }



    // ✅ Update task
public function updateTask(Request $request, $id)
{
    $task = Task::findOrFail($id);

    $request->validate([
        'title' => 'sometimes|string|max:255',
        'description' => 'nullable|string',
        'status' => 'in:pending,in_progress,completed',
        'assigned_to' => 'exists:users,id',
    ]);

    $task->update($request->all());

    // ✅ رجع التاش من جديد مع العلاقة ديال assignedUser
    $task = Task::with('assignedUser')->find($task->id);

    return response()->json(['message' => 'Task updated successfully', 'task' => $task]);
}


// ❌ Delete task
public function deleteTask($id)
{
    $task = Task::findOrFail($id);
    $task->delete();

    return response()->json(['message' => 'Task deleted successfully']);
}

}
