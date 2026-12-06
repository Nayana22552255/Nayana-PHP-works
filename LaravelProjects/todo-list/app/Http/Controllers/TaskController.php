<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)// display all the task
    {
        
        $query= Task::query();      //start buliding a databse query

        //search by tasl title or description
        if($request->filled('search')){     //checks whether the search field contains a value
            $search= $request->input('search');

            $query->where(function ($q) use ($search)
            {
                $q->where('title','like',"%{$search}%")     //search the task title
                ->orWhere('description','like', "%{$search}%");     //also search the description
            });
        }
        //filter by status
        if($request->filled('status')){
            $query->where('status',$request->input('status'));
        }

        //filter by priority
        if($request->filled('priority')){
            $query->where('priority',$request->input('priority'));
        }

        $tasks=$query->latest()->get();  
        $totalTasks=Task::count();
        $pendingTasks=Task::where('status', 'Pending')->count();
        $inProgressTasks=Task::where('status', 'In Progress')->count();
        $completedTasks=Task::where('status', 'Completed')->count();
        
        //Calculate the completion percentatge
        $completionPercentage = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
        //display the newest task first
        return view('tasks.index',compact('tasks',
                'totalTasks',
                'pendingTasks',
                'inProgressTasks',
                'completedTasks',
                'completionPercentage'
                ));        //this display the blade file
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated=$request->validate([
            'title'=>'required|string|max:255',
            'description'=>'nullable|string',
            'priority'=>'required|in:Low,Medium,High',
            'status'=>'required|in:Pending,In Progress,Completed',
            'due_date'=>'nullable|date',
        ]);
        Task::create($validated); //insert data into database
        return redirect()
            ->route('tasks.index')
            ->with('success'.'Task created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)    //display one paticular atsk
    {
        return view('tasks.show',compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        return view('tasks.edit',compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $validated=$request->validate([
            'title'=>'required|string|max:255',
            'description'=>'nullable|string',
            'priority'=>'required|in:Low,Medium,High',
            'status' => 'required|in:Pending,In Progress,Completed',
            'due_date'=>'nullable|date',
        ]);
        $task->update($validated);
        return redirect()               //rediect the user to task listing page
            ->route('tasks.index')
            ->with('success','Task updated successfully!');     //store temporary success message in the session
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()
            ->route('tasks.index')
            ->with('success','Task deleted successfully!');
    }
}
