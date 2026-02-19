<?php
    ?>

<form method="POST" action="{{route('roles.store')}}">
@csrf

<input type="text" name="name" placeholder="نام" value="{{ old('name') }}">
<input type="text" name="description" placeholder="توضیحات" value="{{ old('description') }}">


<button type="submit">ذخیره</button>
</form>
</div>

</body>
</html>
