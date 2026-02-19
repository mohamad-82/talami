

<form action="{{ route('Bank_Account_Verifications.store') }}" method="POST">
@csrf

<input type="number" name="bank_account_id" placeholder="ایدی حساب بانکی"><br>

<input type="text" name="status" placeholder="وضعیت فعلی"><br>

<input type="text"  name="provider" placeholder="شماره حساب"><br>

<input type="number" step="0.01" name="account_holer" placeholder="نگهدارنده حساب"><br>

<input type="number" step="0.01" name="is_default" placeholder="پیش فرض"><br>

<input type="number" step="0.01" name="verified" placeholder="تایید"><br>



<button type="submit">ثبت</button>
</form>




