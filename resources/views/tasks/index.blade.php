<h2>My Tasks</h2>

<a href="{{ route('tasks.create') }}">Add Task</a>

@foreach ($tasks as $task)
    <div>
        <h3>{{ $task->title }}</h3>
        <p>{{ $task->status }}</p>
        <a href="{{ route('tasks.edit', $task) }}">Edit</a>
        <form method="POST" action="{{ route('tasks.destroy', $task) }}">
            @csrf @method('DELETE')
            <button>Delete</button>
        </form>
    </div>
@endforeach
