
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My To-Do List</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

<div class="dashboard-container">

    <!-- Header -->
    <div class="page-header">
        <div>
            <h1>My To-Do List</h1>
            <p>Organize your work and achieve your goals.</p>
        </div>

        <a href="{{ route('tasks.create') }}" class="add-btn">
            + Add New Task
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <!-- Dashboard Statistics -->
    <h2 class="section-title">Dashboard Overview</h2>

    <div class="dashboard-cards">

        <div class="stat-card total-card">
            <span>Total Tasks</span>
            <h3>{{ $totalTasks }}</h3>
        </div>

        <div class="stat-card pending-card">
            <span>Pending Tasks</span>
            <h3>{{ $pendingTasks }}</h3>
        </div>

        <div class="stat-card progress-card">
            <span>In Progress</span>
            <h3>{{ $inProgressTasks }}</h3>
        </div>

        <div class="stat-card completed-card">
            <span>Completed Tasks</span>
            <h3>{{ $completedTasks }}</h3>
        </div>

    </div>

    <!-- Progress -->
    <div class="completion-section">
        <div class="progress-heading">
            <h3>Task Completion Progress</h3>
            <strong>{{ $completionPercentage }}%</strong>
        </div>

        <div class="progress-bar">
            <div class="progress-fill"
                 style="width: {{ $completionPercentage }}%;">
            </div>
        </div>
    </div>

    <!-- All Tasks -->
    <div class="tasks-section">

        <div class="tasks-heading">
            <h2>All Tasks</h2>
        </div>

        <!-- Search and Filter -->
        <form action="{{ route('tasks.index') }}"
              method="GET"
              class="filter-form">

            <div class="form-group">
                <label for="search">Search Tasks</label>

                <input type="text"
                       id="search"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search by title or description">
            </div>

            <div class="form-group">
                <label for="status">Status</label>

                <select name="status" id="status">
                    <option value="">All Statuses</option>

                    <option value="Pending"
                        {{ request('status') == 'Pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="In Progress"
                        {{ request('status') == 'In Progress' ? 'selected' : '' }}>
                        In Progress
                    </option>

                    <option value="Completed"
                        {{ request('status') == 'Completed' ? 'selected' : '' }}>
                        Completed
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="priority">Priority</label>

                <select name="priority" id="priority">
                    <option value="">All Priorities</option>

                    <option value="Low"
                        {{ request('priority') == 'Low' ? 'selected' : '' }}>
                        Low
                    </option>

                    <option value="Medium"
                        {{ request('priority') == 'Medium' ? 'selected' : '' }}>
                        Medium
                    </option>

                    <option value="High"
                        {{ request('priority') == 'High' ? 'selected' : '' }}>
                        High
                    </option>
                </select>
            </div>

            <button type="submit" class="filter-btn">
                Search
            </button>

            <a href="{{ route('tasks.index') }}" class="reset-btn">
                Reset
            </a>

        </form>

        <!-- Task Table -->
        <div class="table-container">

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <td>{{ $task->id }}</td>

                            <td class="task-title">
                                {{ $task->title }}
                            </td>

                            <td>
                                <span class="priority-badge
                                    {{ strtolower($task->priority) }}">
                                    {{ $task->priority }}
                                </span>
                            </td>

                            <td>
                                <span class="status-badge
                                    {{ $task->status == 'Pending' ? 'pending' : ($task->status == 'Completed' ? 'completed' : 'in-progress') }}">
                                    {{ $task->status }}
                                </span>
                            </td>

                            <td>
                                {{ $task->due_date?->format('Y-m-d') ?? 'Not set' }}
                            </td>

                            <td class="action-buttons">

                                <a href="{{ route('tasks.edit', $task->id) }}"
                                   class="edit-btn">
                                    Edit
                                </a>

                                <form action="{{ route('tasks.destroy', $task->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this task?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>

                                </form>

                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="empty-message">
                                No tasks found. Add your first task!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </div>
    <button type="button" id="themeToggle" class="theme-toggle"> 🌙 Dark Mode</button>

</div>

<script src="{{asset('js/dark-mode.js')}}"></script>
</body>
</html>
