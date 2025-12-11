<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display task</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            margin-top: 30px;
            color: #333;
        }

        .top-bar {
            text-align: center;
            margin-top: 20px;
        }

        input[type="search"] {
            padding: 10px;
            width: 250px;
            border-radius: 5px;
            border: 1px solid #999;
        }

        input[type="submit"] {
            padding: 10px 15px;
            background: #4e73df;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background: #2e59d9;
        }

        .btn-add {
            padding: 10px 15px;
            background: #1cc88a;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-left: 10px;
        }

        .btn-add:hover {
            background: #17a673;
        }

        table {
            width: 80%;
            margin: 30px auto;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        th {
            background: #4e73df;
            color: white;
            padding: 12px;
            text-align: center;
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #dddddd;
        }

        tr:hover {
            background: #f1f3f7;
        }

        .btn-delete {
            padding: 6px 12px;
            background: #e74a3b;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn-delete:hover {
            background: #c0392b;
        }

        .btn-edit {
            padding: 6px 12px;
            background: #f6c23e;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn-edit:hover {
            background: #dda514;
        }
    </style>
</head>

<body>

    <h1>Display task</h1>

    <div class="top-bar">
        <form action="{{ url('search') }}" method="get" style="display:inline-block;">
            <input type="search" name="search" placeholder="Search task">
            <input type="submit" value="Search">
        </form>

        <a class="btn-add" href="{{ url('home') }}">+ Add task</a>
    </div>

    <table>
        <tr>
            <th>title</th>
            <th>description</th>
            <th>staus</th>
            <th>Delete</th>
            <th>Edit</th>
        </tr>

        @foreach($data as $task)
        <tr>
            <td>{{ $task->title }}</td>
            <td>{{ $task->description }}</td>
            <td>{{ $task->status }}</td>

            <td>
                <a class="btn-delete" href="{{ url('delete', $task->id) }}">Delete</a>
            </td>

            <td>
                <a class="btn-edit" href="{{ url('edit', $task->id) }}">Edit</a>
            </td>
        </tr>
        @endforeach
    </table>

</body>
</html>
