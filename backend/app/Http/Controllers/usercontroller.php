<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
class usercontroller extends Controller
{
     public function getUserConnected(Request $request)
    {
        $user = $request->user(); 
        return response()->json($user);
    }

    public function getOwnTasks(Request $request)
    {
        $userId = $request->user()->id;

        // نجيب التاسكات اللي مسندة للمستخدم اللي متصل
        $tasks =Task::with('assignedUser', 'creator')
            ->where('assigned_to', $userId)
            ->get();

        return response()->json($tasks);
    }



      // ✅ إنشاء مهمة خاصة بالمستخدم المتصل
    public function createOwnTask(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:pending,in_progress,completed',
        ]);

        $task = Task::create([
            'title'       => $request->title,
            'description' => $request->description,
            'status'      => $request->status,
            'assigned_to' => Auth::id(),   // ✅ يسند المهمة للمستخدم المتصل
            'created_by'  => Auth::id(),   // ✅ كذلك الخالق هو نفسو
        ]);

        return response()->json([
            'message' => 'Task created successfully ✅',
            'task'    => $task
        ], 201);
    }
}
