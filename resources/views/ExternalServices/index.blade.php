
<h2>لیست کاربران</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@foreach( $externalServices as $external)
    <p>{{ $external->name }} - {{ $external ->service_type}}-{{$external->config}}-{{$external->is_active}}}</p>
@endforeach



