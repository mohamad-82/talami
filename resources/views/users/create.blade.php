<?php
?>

<form action="{{ route('users.store') }}" method="POST">
@csrf

<input type="text" name="name" placeholder="نام"><br>
<input type="text" name="phone" placeholder="شماره"><br>
<input type="password" name="password" placeholder="رمز عبور"><br>
<input type="number" name="role_id" placeholder="role id"><br>
<input type="date" name="birth_date"><br>
<button type="submit">ثبت</button>
</form>
