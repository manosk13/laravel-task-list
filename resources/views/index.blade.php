@extends('layouts.app')

@section('title', 'The list of tasks')
@section('content')

<nav class="mb-4">
    <a class="link" href="{{ route('tasks.create') }}">Add a new task</a>
</nav>
<!-- directive class means that we can add style based on some condition ---->
@forelse ($tasks as $task)
   <div>
    <a @class(['line-through' => $task->completed]) href="{{ route('tasks.show',['task' => $task->id]) }}">
        {{ $task->title }}
    </a>
    </div>
@empty
    <div>There is no title</div>
@endforelse

<!-- pagination ---->
@if ($tasks->count())
<nav class="mt-4">
    {{ $tasks->links() }}
</nav>
@endif

@endsection

