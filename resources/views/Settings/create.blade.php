
<form action="{{ route('Settings.index') }}" method="POST">
    @csrf

    <input type="text" name="key" placeholder="ایدی کیف پول"><br>

    <input type="text" name="value" placeholder="مقدار به تومان"><br>





    <button type="submit">ثبت</button>
</form>


