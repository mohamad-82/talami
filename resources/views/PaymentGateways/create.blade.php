<form action="{{ route('payment_gateways.store') }}" method="POST">
    @csrf

    <input type="text" name="name" placeholder="ایدی کاربر"><br>

    <input type="number" name="code" placeholder="کد"><br>

    <input type="number" step="0.01" name="weight" placeholder="وزن"><br>

    <input type="number"  name="config" placeholder="مقدار طلا"><br>

    <input type="number" name="is_active" placeholder="مقدارکارمزد "><br>

    <input type="number"  name="priority" placeholder="مقدارکارمزد "><br>



    <button type="submit">ثبت</button>
</form>




