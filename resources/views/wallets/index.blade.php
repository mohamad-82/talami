<?php
?>
<h2>لیست کاربران</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@foreach($wallet as $wal)
    <p>{{ $wal->user_id }} - {{ $wal->balance_toman }}-{{$wal->balance_gold}}-{{$wal->token}}-</p>
@endforeach
