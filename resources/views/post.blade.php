@extends('layouts.main')

@section('content')

  <div class="row justify-content-center">
    <div class="col-lg-10">

     
      <h1 class="mb-3">{{ $post->title }}</h1>

      {{-- Meta: Kategori --}}
      <p>
        Kategori:
        <a href="/category/{{ $post->category->slug }}" class="text-decoration-none">
          {{ $post->category->name }}
        </a>
      </p>


      <div style="height: 400px; background: url('https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?q=80&w=2070&auto=format&fit=crop') no-repeat center center; background-size: cover; border-radius: 15px; margin-bottom: 20px;">
      </div>


      <div class="post-meta" style="color: #6c757d; margin-bottom: 20px;">
        {{ $post->published_at->format('d M Y') }} by:
        <a href="/writer/{{ $post->writer->id }}" class="text-decoration-none">
          {{ $post->writer->name }}
        </a>
      </div>


      <article class="fs-5" style="line-height: 1.7;">
        {!! $post->body !!}
      </article>

      <a href="/" class="btn btn-dark mt-4">Kembali ke Home</a>

    </div>
  </div>

@endsection
