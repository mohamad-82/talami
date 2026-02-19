<form action="{{ route('RequestWithdraw.store') }}" method="POST">
    @csrf


    <input type="number" name="amount_toman" placeholder="ایدی کاربر"><br>

    <input type="radio" name="status" placeholder="نوع تایید (email, phone)"><br>


    <input type="text" name="wallet_transaction" placeholder="یدی تراکنش"><br>

    <button type="submit">ثبت</button>
</form>


