

<form action="{{ route('ExternalServices.store') }}" method="POST">
    @csrf

    <input type="text" name="name" placeholder="نام سرویس"><br>

    <input type="text" name="service_type" placeholder="تایپه سرویس"><br>

    <input type="text"  name="config" placeholder="کانفیگ"><br>

    <input type="text"  name="is_active" placeholder="اکتبو"><br>

    <button type="submit">ثبت</button>
</form>
