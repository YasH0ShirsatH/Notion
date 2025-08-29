<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Details</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/business-tasks.css') }}">
</head>
<body>
    <div class="app">
        <header class="header">
            <div class="header-content">
                <h1 class="app-title">Task Details</h1>
                <div class="header-actions">
                    <a href="{{ route('tasks.edit', $tasks->id) }}" class="create-btn btn-edit-header">
                        <span class="create-icon">✏️</span>
                        <span>Edit Task</span>
                    </a>
                    <a href="{{ route('tasks.index') }}" class="create-btn">
                        <span class="create-icon">←</span>
                        <span>Back to Tasks</span>
                    </a>
                </div>
            </div>
        </header>
        
        <main class="main-content">
            <div class="task-detail-container">
                <article class="task-detail-card">
                    <div class="task-detail-header">
                        <div class="task-title-section">
                            <h2 class="task-detail-title">{{ $tasks->title }}</h2>
                            <div class="task-id">Task #{{ $tasks->id }}</div>
                        </div>
                        <div class="task-status-badge">
                            @if ($tasks->status == 1)
                                <span class="status completed">✓</span>
                            @elseif($tasks->status == 0)
                                <span class="status in-progress">⏳</span>
                            @elseif($tasks->status == -1)
                                <span class="status pending">⏸</span>
                            @else
                                <span class="status unknown">?</span>
                            @endif
                        </div>
                    </div>

                    <div class="task-detail-content">
                        <div class="content-section">
                            <h3 class="section-label">Description</h3>
                            <p class="task-description-detail">{{ $tasks->description }}</p>
                        </div>

                        @if($tasks->long_description)
                        <div class="content-section">
                            <h3 class="section-label">Detailed Information</h3>
                            <div class="task-long-description-detail">{{ $tasks->long_description }}</div>
                        </div>
                        @endif

                        <div class="task-meta-grid">
                            <div class="meta-card">
                                <div class="meta-label">Due Date</div>
                                <div class="meta-value">📅 {{ $tasks->due_date }}</div>
                            </div>
                            
                            <div class="meta-card">
                                <div class="meta-label">Priority</div>
                                <div class="meta-value priority-{{ $tasks->priority }}">
                                    @if($tasks->priority == 'high')
                                        🔴 High
                                    @elseif($tasks->priority == 'medium')
                                        🟡 Medium
                                    @else
                                        🟢 Low
                                    @endif
                                </div>
                            </div>
                            
                            <div class="meta-card">
                                <div class="meta-label">Category</div>
                                <div class="meta-value">{{ $tasks->category }}</div>
                            </div>
                            
                            <div class="meta-card">
                                <div class="meta-label">Status</div>
                                <div class="meta-value">
                                    @if ($tasks->status == 1)
                                        ✅ Completed
                                    @elseif($tasks->status == 0)
                                        🔄 In Progress
                                    @elseif($tasks->status == -1)
                                        ⏳ Pending
                                    @else
                                        ❓ Unknown
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </article>

                <div class="task-actions-section">
                    <div class="action-buttons">
                        <a href="{{ route('tasks.edit', $tasks->id) }}" class=" btn-edit">
                            <span>✏️</span>
                            Edit Task
                        </a>
                        <a href="{{ route('tasks.index') }}" class="btn btn-view">
                            <span>📋</span>
                            All Tasks
                        </a>
                        <form action="{{ route('tasks.destroy', $tasks->id) }}" method="POST" class="delete-form">
                            @csrf 
                            @method('DELETE')
                            <button type="submit" class=" btn-delete" onclick="return confirm('Are you sure you want to delete this task?')">
                                <span>🗑️</span>
                                Delete Task
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
