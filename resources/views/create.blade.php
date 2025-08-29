<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Task</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/business-tasks.css') }}">
</head>
<body>
    <div class="app">
        <header class="header">
            <div class="header-content">
                <h1 class="app-title">Create New Task</h1>
                <a href="{{ route('tasks.index') }}" class="create-btn">
                    <span class="create-icon">←</span>
                    <span>Back to Tasks</span>
                </a>
            </div>
        </header>

        @if(session('success'))
            <div class="notification success">{{ session('success') }}</div>
        @endif
        
        <main class="main-content">
            <div class="form-wrapper">
                <form action="{{ route('tasks.store') }}" method="POST" class="task-form">
                    @csrf
                    
                    <div class="form-section">
                        <h2 class="section-title">Basic Information</h2>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="title">Task Title</label>
                                <input type="text" name="title" id="title" placeholder="Enter task title" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea name="description" id="description" rows="3" placeholder="Brief description of the task" required></textarea>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="long_description">Detailed Information</label>
                                <textarea name="long_description" id="long_description" rows="4" placeholder="Additional details, notes, or requirements" required></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h2 class="section-title">Task Settings</h2>
                        
                        <div class="form-row form-row-3">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status" id="status" required>
                                    <option value="-1">⏸ Pending</option>
                                    <option value="0">⏳ In Progress</option>
                                    <option value="1">✓ Completed</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="priority">Priority</label>
                                <select name="priority" id="priority" required>
                                    <option value="low">🟢 Low</option>
                                    <option value="medium">🟡 Medium</option>
                                    <option value="high">🔴 High</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="category">Category</label>
                                <select name="category" id="category" required>
                                    <option value="Casual">Casual</option>
                                    <option value="Business">Business</option>
                                    <option value="Fun">Fun</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="due_date">Due Date</label>
                                <input type="date" name="due_date" id="due_date" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <span>✓</span>
                            Create Task
                        </button>
                        <br>
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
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
