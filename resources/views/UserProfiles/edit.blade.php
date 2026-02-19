<h2>ویرایش کاربر</h2>

<form action="{{ route('UserProfiles.update', $userprofile->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>کد ملی</label>
    <input type="text" name="name" value="{{ $userprofile->national_code }}" required>

    <br><br>

    <label>تاریخ تولد</label>
    <input type="text" name="phone" value="{{ $userprofile->birth_date }}" required>

    <br><br>


    <label>نام پدر</label>
    <input type="text" name="phone" value="{{ $userprofile->father_name }}" required>

    <br><br>

    <label>userprofile ID</label>
    <input type="text" name="role_id" value="{{ $users->role_id }}">

    <br><br>

    <button type="submit">💾 ذخیره تغییرات</button>
</form>



