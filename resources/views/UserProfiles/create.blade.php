


<form action="{{ route('UserProfiles.store') }}" method="POST">
    @csrf

    <input type="number" name="user_id" placeholder="ایدی نام"><br>
    <input type="number" name="national_code" placeholder="کدملی"><br>
    <input type="date" name="birth_date" placeholder="تاریخ تولد"><br>
    <input type="text" name="father_name" placeholder="نام پدر"><br>
    <button type="submit">ثبت</button>
</form>


