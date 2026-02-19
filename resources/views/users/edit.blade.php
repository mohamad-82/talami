<body>

<div class="container">
    <h2>ویرایش کاربر</h2>

    <form action="/users/{{ $users->id }}" method="POST">
        @csrf


        <label for="name">نام</label>
        <input type="text" name="name" id="name" value="{{ $users->name }}" required>

        <label for="phone">شماره موبایل</label>
        <input type="text" name="phone" id="phone" value="{{ $users->phone}}" required>


        <label for="password">رمز عبور</label>
        <input type="text" name="password" id="password" value="{{ $users->password }}" required>


        <label for="role_id">ایدی _نقش</label>
        <input type="text" name="role_id" id="role_id" value="{{ $users->role_id }}" required>

        <button type="submit">ذخیره تغییرات</button>
    </form>
</div>

</body>


