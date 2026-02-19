<form action="{{ route('Transactions.index') }}" method="POST">
    @csrf

    <input type="number" name="wallet_id" placeholder="ایدی کیف پول"><br>

    <input type="number" name="amount_toman" placeholder="مقدار به تومان"><br>

    <input type="number" name="payment_gateway_id" placeholder="وزن"><br>

    <input type="number"  name="data_gateway" placeholder="مقدار طلا"><br>

    <input type="number" name="status" placeholder="مقدارکارمزد "><br>

    <input type="text"  name="description" placeholder="مقدارکارمزد "><br>



    <button type="submit">ثبت</button>
</form>




