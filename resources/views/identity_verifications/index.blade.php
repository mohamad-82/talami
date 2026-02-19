


<h2>لیست کاربران</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@foreach($identity as $iden)
    <p>{{ $iden->user_id }} - {{ $iden->verified_type }}-{{$iden->provider}}-{{$iden->target_value}}-{{$iden->status}}
        -{{$iden->refrence_id}}-{{$iden->response_data}}</p>
@endforeach


