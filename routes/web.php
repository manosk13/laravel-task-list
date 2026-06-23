<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Response;
use Illuminate\Http\Request;

use App\Models\Task;
use App\Http\Requests\TaskRequest;

Route::get('/',function() {
    return redirect()->route('tasks.index');
});

// route with blade template
Route::get('/tasks', function () {
    return view('index',[
        'tasks' => Task::latest()->paginate()
    ]);
})->name('tasks.index');

// create a route for displaying a view without fetching data
Route::view('/tasks/create','create')->name('tasks.create');

// route named tasks.show find the task with specific id from index.blade and redirects
// to show.blade passing the whole task object

Route::get('/tasks/{task}', function (Task $task) {
    return view('show', [
        'task' => $task

    ]);
})->name('tasks.show');

Route::get('/tasks/{task}/edit', function (Task $task) {
    return view('edit', [
        'task' => $task

    ]);
})->name('tasks.edit');

// route with post verb
Route::post('/tasks', function(TaskRequest $request) {
   $task = Task::create($request->validated());

   return redirect()->route('tasks.show',['task' => $task->id])
        ->with('success','Task created successfully!');

})->name('tasks.store');

// route with put verb for update a task
Route::put('/tasks/{task}', function(Task $task, TaskRequest $request) {
    $task->update($request->validated());

    return redirect()->route('tasks.show',['task' => $task->id])
        ->with('success','Task updated successfully!');

})->name('tasks.update');

// route for delete a task
Route::delete('/tasks/{task}', function(Task $task) {
    $task->delete();

    return redirect()->route('tasks.index')
        ->with('success','Task deleted successfully!');

})->name('tasks.destroy');

// route with put that will activate the status of a task //
Route::put('/tasks/{task}/toggle-complete', function (Task $task) {
    $task->toggleComplete();
    return redirect()->back()->with('success','Task state updated');
})->name('tasks.toggle-completed');


