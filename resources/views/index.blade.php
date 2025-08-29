
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasks</title>
    <link rel="stylesheet" href="{{ asset('css/business-tasks.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="app">
        <header class="header">
            <div class="header-content">
                <h1 class="app-title">Task Manager</h1>
                <a href="{{ route('tasks.create') }}" class="create-btn">
                    <span class="create-icon">+</span>
                    <span>New Task</span>
                </a>
            </div>
        </header>

        @if(session('success'))
            <div class="notification success">{{ session('success') }}</div>
        @endif
        
        <main class="main-content">
            <div class="tasks-container">
                @forelse ($tasks as $task)
                    <article class="task-item">
                        <div class="task-header">
                            <h3 class="task-title" id="task-title">Task  {{ $task->id }} -> " {{ $task->title }} "</h3>
                            @if ($task->status == 1)
                                <span class="status completed">✓</span>
                            @elseif($task->status == 0)
                                <span class="status in-progress">⏳</span>
                            @elseif($task->status == -1)
                                <span class="status pending">⏸</span>
                            @else
                                <span class="status unknown">?</span>
                            @endif
                        </div>


                        
                        <p class="task-description" id="task-description"><b><span style="color:#3b82f6;font-style:italic;">Description</span></b> -> {{ $task->description }}</p>
                        
                        <div class="task-details">
                            <div class="task-info">
                                <span class="info-item due-date">📅 Due Date -> {{ $task->due_date }}</span>
                                <span class="info-item priority priority-{{ $task->priority }}">{{ ucfirst($task->priority) }}</span>
                                <span class="info-item category">{{ $task->category }}</span>
                            </div>
                            
                            <div class="task-actions">
                                <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-view">View</a>
                                <a href="{{ route('tasks.edit', $task->id) }}" class=" btn-edit">Edit</a>
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="delete-form">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class=" btn-delete">Delete</button>
                                </form>
                                
                            </div>
                            
                        </div>
                        <button  class=" btn-edit decision" id="decision">Complete</button>
                    </article>
                @empty
                    <div class="empty-state">
                        <div class="empty-icon">📝</div>
                        <h3>No tasks yet</h3>
                        <p>Create your first task to get started</p>
                        <a href="{{ route('tasks.create') }}" class="btn btn-primary">Create Task</a>
                    </div>
                @endforelse
            </div>
        </main>
    </div>
</body>

<script src="{{ asset('js/custom.js')  }}"></script>

</html>