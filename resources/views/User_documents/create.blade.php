




<form action="{{ route('user_documents.store') }}" method="POST">
    @csrf

    <input type="number" name="user_id" placeholder="ایدی نام"><br>

    <input type="text" name="type" placeholder="نوع یا تایپه"><br>

    <input type="text" name="file_path" placeholder="فایل"><br>

    <input type="text" name="reviewed_by" placeholder="نمره ریسک"><br>

    <input type="text" name="reviewed_at" placeholder="کد تایید قبلی"><br>

    <input type="text" name="description" placeholder="توضیحات"><br>

    <button type="submit">ثبت</button>
</form>

