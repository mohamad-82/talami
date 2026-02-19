<form action="{{ route('KycAuditLogs.store') }}" method="POST">
    @csrf


    <input type="number" name="user_id" placeholder="ایدی کاربر"><br>

    <input type="text" name="action" placeholder="نوع تایید (email, phone)"><br>


    <input type="text" name="ip_address" placeholder="provider (sms, manual)"><br>

    <input type="text" name="user_agent" placeholder="ایمیل یا شماره"><br>

        <input type="radio" name="status" value="1"> تایید شده<br>

    <input type="text" name="data" placeholder="داده"><br>


    <button type="submit">ثبت</button>
</form>

