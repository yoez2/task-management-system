<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 400px;
            margin: 70px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 5px 18px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .input-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #999;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #4e73df;
            box-shadow: 0px 0px 4px rgba(78, 115, 223, 0.4);
        }

        button {
            width: 100%;
            padding: 12px;
            background: #4e73df;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #2e59d9;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Edit task</h1>

        <form action="{{ url('update', $task->id) }}" method="POST">
            @csrf
            

            <div class="input-group">
                <label>title</label>
                <input type="text" name="title" value="{{ $task->title }}" required>
            </div>

            <div class="input-group">
                <label>description</label>
                <input type="text" name="description" value="{{ $task->description }}" required>
            </div>

            <div class="input-group">
                <label>status</label>
                <input type="text" name="status" value="{{ $task->status }}" required>
            </div>

            <button type="submit">Update task</button>
        </form>
    </div>

</body>
</html>
