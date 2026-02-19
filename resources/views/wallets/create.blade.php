<?php
?>

<form action="{{ route('wallets.store')}}" method="POST">
    @csrf

    <input type="text" name="user_id" placeholder="ایدی کاربر"><br>

    <input type="text" name="balance_toman" placeholder="مقدار تومان"><br>

    <input type="text" name="balance_gold" placeholder="مقدار طلا"><br>

    <button type="submit">"ثبت"</button>

</form>

