<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
        return response()->json(['Tasks', $tasks], 200);
    }

    public function store(StoreTaskRequest $request)
    {
        $validatedData = $request->validated();
        $validatedData['user_id']  = Auth::user()->id;
        $task = Task::create($validatedData);
        return response()->json([
            'status' => 'success',
            'Task' => $task
        ], 201);
    }

    public function show(Task $task)
    {
        return response()->json([
            'Task' => $task
        ], 200);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $validatedData = $request->validated();
        $validatedData['user_id']  = Auth::user()->id;
        if ($task->user_id != Auth::user()->id)   //Authorization
        {
            return response()->json([
                'error' => 'Unauthorized'
            ], 403);
        }
        $task->update($validatedData);
        return response()->json([
            'status' => 'success',
            'Task' => $task
        ], 200);
    }

    public function destroy($taskId)
    {
        try {
            $task = Task::findOrFail($taskId);
            $task->delete();
            return response()->json([
                'Message' => 'Task deleted successfully.'
            ]);
        } catch (ModelNotFoundException $m) {
            return response()->json([
                'error' => 'Task not found..',
                'details' => $m->getMessage()
            ], 404);
        } catch (Exception $m) {
            return response()->json([
                'error' => 'Something went wrong while deleting the task',
                'details' => $m->getMessage()
            ], 400);
        }
    }

    public function getTaskUser($taskId)
    {
        $user = Task::findOrFail($taskId)->user;
        return response()->json(['User', $user]);
    }

    public function addCategoriesToTask(Request $request, $taskId)
    {
        $task = Task::findOrFail($taskId);
        $task->categories()->attach($request->category_id);
        return response()->json(['Message' => 'Categories attached successfully']);
    }

    public function getTaskCategories($taskId)
    {
        $categories = Task::findOrFail($taskId)->categories;
        return response()->json(['Categories', $categories]);
    }

    public function allTasksForAdmin()
    {
        $tasks = Task::all();
        return response()->json(['Tasks', $tasks]);
    }

    public function getTaskByOrdered()
    {
        $tasks = Auth::user()->tasks()->orderByRaw("FIELD(priority,'high','medium','low')")->get();
        return response()->json($tasks);
    }

    // public function addToFavorite($taskId)
    // {
    //     // Ensure the task exists
    //     $task = Task::findOrFail($taskId);

    //     // Get the currently authenticated user
    //     $user = Auth::user();

    //     // Sync the favorite relationship without detaching existing favorites
    //     $user->favoriteTasks()->syncWithoutDetaching([$task->id]);

    //     return response()->json([
    //         'Message' => 'Task added to favorites successfully.',
    //         'TaskId' => $taskId
    //     ], 200);
    // }

    public function addToFavorite($taskId)
    {
        // Check if the user is authenticated
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Ensure the task exists
        $task = Task::find($taskId);
        if (!$task) {
            return response()->json(['error' => 'Task not found'], 404);
        }

        // Sync the favorite relationship without detaching existing favorites
        $user->favoriteTasks()->syncWithoutDetaching([$task->id]);

        return response()->json([
            'Message' => 'Task added to favorites successfully.',
            'TaskId' => $taskId
        ], 200);
    }

    public function removeFromFavorite($taskId)
    {
        Task::findOrFail($taskId);
        $favorite = Auth::user()->favoriteTasks()->detach($taskId);
        return response()->json([
            'Message' => 'Remove favorite task successfully'
        ], 200);
    }

    public function gatFavorites()
    {
        $favorite = Auth::user()->favoriteTasks;
        return response()->json($favorite);
    }
}
