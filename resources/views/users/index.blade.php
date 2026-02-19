<?php
    ?>
<h2>لیست کاربران</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif


@foreach($users as $user)

    <p>- {{ $user->name }}-{{$user->phone}}-{{ $user->password }}-{{ $user->role->name ?? 'بدون نقش' }}
    </p>

    <div class="actions">
        <!-- ویرایش -->
        <a href="/users/{{ $user->id }}/edit" class="button edit">
            ویرایش
        </a>

        <!-- حذف -->
        <form action="/users/{{ $user->id }}/delete" method="POST">
            @csrf
            <button class="button delete"
                    onclick="return confirm('آیا مطمئنی؟')">
                حذف
            </button>
        </form>
    </div>
@endforeach


