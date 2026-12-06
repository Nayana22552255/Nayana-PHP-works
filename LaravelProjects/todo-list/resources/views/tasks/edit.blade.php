<!DOCTYPE html>
<html lag="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Edit Task</title>
        <link rel="stylesheet" href="{{asset('css/edit-task.css')}}">
    </head>

    <body>
        <div class="container">
            <div class="header">
                <h1>Edit Task</h1>
                <a href="{{route('tasks.index')}}" class="back-btn">Back To Task</a>

            </div>

            @if ($errors->any())
            <div class="error-message">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{$error}}</li>
                    @endforeach
                </ul>

            </div>
            @endif

            <form action="{{route('tasks.update', $task->id)}}"  method="POST">
                @csrf 
                @method('PUT')

                <div class="form-group">
                    <label for="title">Task Title</label>
                    <input type="text"
                            id="title"
                            name="title"
                            value="{{old('title',$task->title)}}"
                            required>      

                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea name="description" id="description">{{ old('description',$task->description) }}</textarea>

                  <div class="form-group">
                <label for="priority">Priority</label>

                <select name="priority" id="priority" required>
                    <option value="Low" {{ old('priority', $task->priority) == 'Low' ? 'selected' : '' }}>Low</option>

                    <option value="Medium" {{ old('priority', $task->priority) == 'Medium' ? 'selected' : '' }}>Medium</option>

                    <option value="High" {{ old('priority', $task->priority) == 'High' ? 'selected' : '' }}>High</option>
                </select>
            </div>

    <div class="form-group">
    <label for="status">Status</label>

    <select name="status" id="status" required>

        <option value="Pending"{{ old('status', $task->status) == 'Pending' ? 'selected' : '' }}>Pending</option>
        <option value="In Progress"{{ old('status', $task->status) == 'In Progress' ? 'selected' : '' }}>In Progress</option>
        <option value="Completed"{{ old('status', $task->status) == 'Completed' ? 'selected' : '' }}>Completed</option>

    </select>
</div>

            <div class="form-group">
                <label for="due_date">Due Date</label>
                <input type="date"
                        id="due_date"
                        name="due_date"
                        value="{{old('due_date' , $task->due_date?->format('Y-m-d'))}}">
            </div>

            <button type="submit" class="submit-btn">
                    Update Task
            </button>

              
            </form>

        </div>
    </body>

</html>
