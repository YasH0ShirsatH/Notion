<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/business-tasks.css') }}">
</head>
<body>
    <div class="app">
        <header class="header">
            <div class="header-content">
                <h1 class="app-title">Edit Task #{{ $tasks->id }}</h1>
                <div class="header-actions">
                    <a href="{{ route('tasks.show', $tasks->id) }}" class="create-btn btn-view-header">
                        <span class="create-icon">👁️</span>
                        <span>View Task</span>
                    </a>
                    <a href="{{ route('tasks.index') }}" class="create-btn">
                        <span class="create-icon">←</span>
                        <span>Back to Tasks</span>
                    </a>
                </div>
            </div>
        </header>
        
        <main class="main-content">
            <div class="form-wrapper">
                <form action="{{ route('tasks.update', $tasks->id) }}" method="POST" class="task-form">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-section">
                        <h2 class="section-title">Basic Information</h2>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="title">Task Title</label>
                                <input type="text" name="title" id="title" value="{{ $tasks->title }}" placeholder="Enter task title" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea name="description" id="description" rows="3" placeholder="Brief description of the task" required>{{ $tasks->description }}</textarea>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="long_description">Detailed Information</label>
                                <textarea name="long_description" id="long_description" rows="4" placeholder="Additional details, notes, or requirements" required>{{ $tasks->long_description }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h2 class="section-title">Task Settings</h2>
                        
                        <div class="form-row form-row-3">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status" id="status" required>
                                    <option value="-1" {{ $tasks->status == -1 ? 'selected' : '' }}>⏸ Pending</option>
                                    <option value="0" {{ $tasks->status == 0 ? 'selected' : '' }}>⏳ In Progress</option>
                                    <option value="1" {{ $tasks->status == 1 ? 'selected' : '' }}>✓ Completed</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="priority">Priority</label>
                                <select name="priority" id="priority" required>
                                    <option value="low" {{ $tasks->priority == 'low' ? 'selected' : '' }}>🟢 Low</option>
                                    <option value="medium" {{ $tasks->priority == 'medium' ? 'selected' : '' }}>🟡 Medium</option>
                                    <option value="high" {{ $tasks->priority == 'high' ? 'selected' : '' }}>🔴 High</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="category">Category</label>
                                <select name="category" id="category" required>
                                    <option value="Casual" {{ $tasks->category == 'Casual' ? 'selected' : '' }}>Casual</option>
                                    <option value="Business" {{ $tasks->category == 'Business' ? 'selected' : '' }}>Business</option>
                                    <option value="Fun" {{ $tasks->category == 'Fun' ? 'selected' : '' }}>Fun</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="due_date">Due Date</label>
                                <input type="date" name="due_date" id="due_date" value="{{ $tasks->due_date }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <span>💾</span>
                            Update Task
                        </button>
                        <a href="{{ route('tasks.show', $tasks->id) }}" class="btn btn-secondary">
                            <span>✕</span>
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
