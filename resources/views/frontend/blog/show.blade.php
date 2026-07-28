 @extends('layouts.app')

@section('title', $blog->title)

@section('content')
<div class="container py-5">
    <h1>{{ $blog->title }}</h1>

    @if(!empty($blog->main_image))
        <img src="{{ asset($blog->main_image) }}" alt="{{ $blog->title }}" style="max-width:100%;">
    @endif

    <div class="mt-4">
        {!! $blog->main_content !!}
    </div>
</div>
@endsection
