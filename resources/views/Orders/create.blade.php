<form action="{{ route('orders.store') }}" method="POST">
    @csrf

    <input type="number" name="user_id" placeholder="ایدی کاربر"><br>

    <input type="text" name="type" placeholder="تایپ"><br>

    <input type="number" step="0.01" name="weight" placeholder="وزن"><br>

    <input type="number" step="0.01" name="price_per_gram" placeholder="مقدار طلا"><br>

    <input type="number" step="0.01" name="fee_amount" placeholder="مقدارکارمزد "><br>

    <input type="number" step="0.01" name="total_price" placeholder="مقدارکارمزد "><br>

    <input type="number" step="0.01" name="status" placeholder="وضعیت "><br>

    <button type="submit">ثبت</button>
</form>



