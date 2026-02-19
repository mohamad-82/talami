@if(session('success'))
    <div style="
        width:600px;
        margin:20px auto;
        background:#d1fae5;
        color:#065f46;
        padding:10px;
        border-radius:6px;
        text-align:center;
        font-weight:bold;
    ">
        {{ session('success') }}
    </div>
@endif

<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>لیست افراد</title>
    <style>
        body {
            font-family: sans-serif;
            background: #f5f5f5;
        }

        table {
            width: 700px;
            margin: 20px auto;
            background: white;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #4f46e5;
            color: white;
        }

        tr:nth-child(even) {
            background: #f9fafb;
        }

        a.button {
            padding: 5px 10px;
            border-radius: 4px;
            color: white;
            text-decoration: none;
            font-size: 13px;
        }

        .edit {
            background: #22c55e;
        }

        .delete {
            background: #ef4444;
            border: none;
            cursor: pointer;
        }

        .actions {
            display: flex;
            gap: 5px;
            justify-content: center;
        }
    </style>
</head>
<body>

<table>
    <tr>
        <th>ID</th>
        <th>نام</th>
        <th>توضیحات</th>
    </tr>

    @foreach($roles as $role)
        <tr>
            <td>{{ $role->id }}</td>
            <td>{{ $role->name }}</td>
            <td>{{ $role->description }}</td>

        </tr>
        <div class="actions">
            <!-- ویرایش -->
            <a href="/roles/{{ $role->id }}/edit" class="button edit">
                ویرایش
            </a>

            <!-- حذف -->
            <form action="/roles/{{ $role->id }}/delete" method="POST">
                @csrf
                <button class="button delete"
                        onclick="return confirm('آیا مطمئنی؟')">
                    حذف
                </button>
            </form>
        </div>

    @endforeach
</table>

</body>
</html>



