


<h2>لیست کاربران</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@foreach($user_documents as $doc)
    <p>{{ $doc->user_id }} - {{ $doc->type }}-{{$doc->file_path}}-{{$doc->status}}-
        {{$doc->reviewed_by}}-{{$doc->reviewed_at}}-{{$doc->description}}</p>
@endforeach





