<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Add New Task</title>
        <link rel="stylesheet" href="{{asset('css/add-task.css')}}">
    </head>

    <body>
        <div class="container">
            <div class="header">
                <h1>Add New Task</h1>
                <a href="{{route ('tasks.index')}}" class="back-btn">
                    Back To Task
                </a>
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

            <form action="{{route('tasks.store')}}" method="POST">
                @csrf 
                <div class="form-group">
                    <label for="title">Task Title</label>
                    <input type="text"
                            id='title'
                            name='title'
                            value="{{old('title')}}"
                            placeholder="Enter task title"
                            required>

                </div>
                <div class="form-group">
                    <label for="description">
                        Description
                    </label>
                    <textarea name="description" id="description" 
                                placeholder="Enter task description">{{old('description')}}</textarea>

                </div>

             <div class="form-group">
                <label for="priority">Priority</label>
                <select name="priority" id="priority" required>
                    <option value="Low" {{ old('priority', 'Medium') == 'Low' ? 'selected' : '' }}>Low</option>
                    <option value="Medium" {{ old('priority', 'Medium') == 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="High" {{ old('priority', 'Medium') == 'High' ? 'selected' : '' }}>High</option>
                </select>
            </div>

           <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="Pending" {{ old('status', 'Pending') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="In Progress" {{ old('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="Completed" {{ old('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>

            <div class="form-group">
                <label for="due_date">Due Date</label>
                <input type="date"
                        id="due_date"
                        name="due_date"
                        value="{{old('due_date')}}">

            </div>
            <button type="submit" class="submit-btn">
                    Save Task
            </button>


            </form>

        </div>
    </body>
</html>

