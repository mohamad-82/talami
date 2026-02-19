<form action="{{ route('BankAccounts.store') }}" method="POST">
    @csrf

    <input type="number" name="user_id" placeholder="ایدی کاربر"><br>

    <input type="text" name="bank_name" placeholder="نام بانک"><br>

    <input type="number" step="0.01" name="account_number" placeholder="شماره حساب"><br>

    <input type="number" step="0.01" name="account_holer" placeholder="نگهدارنده حساب"><br>

    <input type="number" step="0.01" name="is_default" placeholder="پیش فرض"><br>

    <input type="number" step="0.01" name="verified" placeholder="تایید"><br>



    <button type="submit">ثبت</button>
</form>



