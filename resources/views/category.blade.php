@extends('layouts.main')

@section('content')

 
  <h1 class="mb-4">{{ $category->name }}</h1>


  @if ($posts->count())


    @foreach ($posts as $post)
      <div class="post-card">

        <div class="post-card-img-container">
          <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=2070&auto=format&fit=crop" alt="{{ $post->title }}" class="post-card-img">
        </div>


        <div class="post-card-content">
          <h3 class="post-card-title">{{ $post->title }}</h3>
          <div class="post-card-meta">
            {{ $post->published_at->format('d M Y') }} by: {{ $post->writer->name }}
          </div>
          <p class="post-card-excerpt">{{ $post->excerpt }}</p>
          <a href="/post/{{ $post->slug }}" class="post-card-read-more">read more...</a>
        </div>
      </div>
    @endforeach

  @else

    <p class="fs-4 text-center">Belum ada postingan di kategori ini.</p>
  @endif

@endsection
