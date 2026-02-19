<form action="{{ route('wallet_transactions.store') }}" method="POST">
    @csrf

    <input type="number" name="wallet_id" placeholder="ایدی کیف پول"><br>

    <input type="text" name="type" placeholder="تایپ"><br>

    <input type="number" step="0.01" name="amount_toman" placeholder="مبلغ به تومان"><br>

    <input type="number" step="0.01" name="amount_gold" placeholder="مقدار طلا"><br>

    <textarea name="description" placeholder="توضیحات"></textarea><br>

    <button type="submit">ثبت</button>
</form>


