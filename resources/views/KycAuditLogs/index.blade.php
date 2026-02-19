


<h2>لیست کاربران</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@foreach($log as $lo)
    <p>{{ $lo->user_id }} - {{ $lo->action }}-}-{{$lo->ip_address}}-{{$lo->useragent}}
        -{{$lo->status}}-{{$lo->data}}</p>
@endforeach



