<h2>لیست کاربران</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@foreach( $setting as $set)
    <p>{{ $set->key }} - {{ $set->value }}
    </p>
@endforeach


