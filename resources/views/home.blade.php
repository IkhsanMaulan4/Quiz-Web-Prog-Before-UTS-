
@extends('layouts.main')


@section('content')


  <div class="row mb-4">
    <div class="col-12">
      <div style="height: 400px; background: url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=2071&auto=format&fit=crop') no-repeat center center; background-size: cover; border-radius: 15px;">

      </div>
    </div>
  </div>

  <h2 class="mb-4">Artikel Terbaru</h2>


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

@endsection
