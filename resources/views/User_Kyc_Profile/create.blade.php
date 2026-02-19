



<form action="{{ route('User_kycProfiles.store') }}" method="POST">
    @csrf

    <input type="number" name="user_id" placeholder="ایدی نام"><br>

    <input type="text" name="current_level" placeholder="وضعیت ثبت نام"><br>

    <input type="number" name="is_verified" placeholder="تایید شده؟ (0 یا 1)"><br>

    <input type="number" name="risk_score" placeholder="نمره ریسک"><br>

    <input type="text" name="last_verified" placeholder="کد تایید قبلی"><br>

    <button type="submit">ثبت</button>
</form>


