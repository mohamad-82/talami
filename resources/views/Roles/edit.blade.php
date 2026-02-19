<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>ویرایش کاربر</title>
    <style>
        body {
            font-family: sans-serif;
            background: #393939;
            padding: 20px;
        }

        .container {
            width:600px;
            margin: 50px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #4f46e5;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #374151;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 12px;
            background-color: #4f46e5;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #4338ca;
        }

        .note {
            font-size: 12px;
            color: #6b7280;
            margin-top: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>ویرایش کاربر</h2>

    <form action="/roles/{{ $roles->id }}" method="POST">
        @csrf

        <label for="name">نام</label>
        <input type="text" name="name" id="name" value="{{ $roles->name }}" required>

        <label for="description">توضیحات</label>
        <input type="text" name="description" id="description" value="{{ $roles->descriptopn }}" required>

        <button type="submit">ذخیره تغییرات</button>
    </form>
</div>

</body>
</html>
