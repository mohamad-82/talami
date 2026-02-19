<form action="{{ route('identity_verifications.store') }}" method="POST">
    @csrf


    <input type="number" name="user_id" placeholder="ایدی کاربر"><br>

    <input type="text" name="verification_type" placeholder="نوع تایید (email, phone)"><br>


    <input type="text" name="provider" placeholder="provider (sms, manual)"><br>

    <input type="text" name="target_value" placeholder="ایمیل یا شماره"><br>

    <label>
        <input type="radio" name="status" value="1"> تایید شده
    </label>
    <label>
        <input type="radio" name="status" value="0"> رد شده
    </label><br>

    <input type="text" name="reference_id" placeholder="کد تایید قبلی"><br>
    <input type="text" name="response_data" placeholder="کد تایید قبلی"><br>

    <button type="submit">ثبت</button>
</form>
