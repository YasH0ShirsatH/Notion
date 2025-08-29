<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::latest()->get();
        return view('index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $tasks = new Task;
        $tasks->title = $request->title;
        $tasks->description = $request->description;
        $tasks->long_description = $request->long_description; 
        $tasks->status = $request->status;
        $tasks->priority = $request->priority;
        $tasks->category = $request->category; 
        $tasks->due_date = $request->due_date;
        $tasks->save();

        return redirect('tasks')->with('success','Successfully Added Task');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $tasks = Task::find($id);
        return view('show', compact('tasks'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tasks = Task::find($id);
        return view('edit', compact('tasks'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tasks = Task::find($id);
        $tasks->title = $request->title;
        $tasks->description = $request->description;
        $tasks->long_description = $request->long_description;
        $tasks->status = $request->status;
        $tasks->priority = $request->priority;
        $tasks->category = $request->category;
        $tasks->due_date = $request->due_date;
        $tasks->save();
        return redirect('tasks')->with('success', 'Successfully Updated Task');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tasks = Task::findOrFail($id);
        $tasks->delete();
        return redirect('tasks')->with('success', 'Successfully Deleted Task');
    }
}
