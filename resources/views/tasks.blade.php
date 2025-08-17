<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
</head>
<body>
    <h1>All Tasks</h1>

    <!-- Search -->
    <form method="GET" action="{{ route('tasks.index') }}">
        <input type="text" name="search" placeholder="Search tasks..." value="{{ request('search') }}">
        <button type="submit">Search</button>
    </form>

    <!-- Show Tasks -->
    <ul>
        @foreach($tasks as $task)
            <li>
                {{ $task->title }} - {{ $task->description }}
                <form method="POST" action="{{ route('tasks.destroy', $task->id) }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
                <a href="{{ route('tasks.edit', $task->id) }}">Edit</a>
            </li>
        @endforeach
    </ul>

    <!-- Create Task -->
    <h2>Create Task</h2>
    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <input type="text" name="title" placeholder="Task title" required>
        <textarea name="description" placeholder="Description"></textarea>
        <button type="submit">Save</button>
    </form>
</body>
</html>
