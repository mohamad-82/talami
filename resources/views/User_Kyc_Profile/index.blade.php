<?php


?>
<h2>لیست کاربران</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@foreach($userk as $use)
    <p>{{ $use->user_id }} - {{ $use->current_level }}-{{$use->is_verified}}-{{$use->rick_score}}-{{$use->last_verified}}</p>
@endforeach




