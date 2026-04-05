<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with(['category', 'user'])->get();
        return view('cms.tasks.index', compact('tasks'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('cms.tasks.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:pending,completed'
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'category_id' => $request->category_id,
            'user_id' => 1, // Defaulting to 1 for testing
        ]);

        // Returning JSON for Axios
        return response()->json(['message' => 'Task Created Successfully'], 200);
    }

    public function edit(Task $task)
    {
        $categories = Category::all();
        return view('cms.tasks.edit', compact('task', 'categories'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:pending,completed'
        ]);

        $task->update($request->all());

        return response()->json(['message' => 'Task Updated Successfully'], 200);
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return response()->json(['message' => 'Task Moved to Archive'], 200);
    }

    // --- Soft Delete Archive Functions ---
    public function trashed()
    {
        $tasks = Task::onlyTrashed()->with(['category', 'user'])->get();
        return view('cms.tasks.trashed', compact('tasks'));
    }

    public function restore($id)
    {
        Task::onlyTrashed()->findOrFail($id)->restore();
        return redirect()->route('tasks.trashed')->with('success', 'Restored successfully.');
    }

    public function forceDelete($id)
    {
        Task::onlyTrashed()->findOrFail($id)->forceDelete();
        return redirect()->route('tasks.trashed')->with('success', 'Permanently Deleted.');
    }

    public function switchUser($id)
    {
        session(['active_user_id' => $id]);
        return redirect()->back()->with('success', 'User Switched Successfully');
    }
}