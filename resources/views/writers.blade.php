@extends('layouts.main')

@section('content')

  <h1 class="mb-5 text-center"> Our Writers:</h1>

  <div class="row justify-content-center">


    @foreach ($writers as $writer)
    <div class="col-md-4 text-center mb-4">


      <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=1887&auto=format&fit=crop"
           class="img-fluid rounded-circle mb-3"
           alt="{{ $writer->name }}"
           style="width: 200px; height: 200px; object-fit: cover;">


      <a href="/writer/{{ $writer->id }}" class="text-decoration-none text-dark">
       
        <h4 class="fw-bold">{{ $writer->name }}</h4>
      </a>

      <p class="text-muted">{{ $writer->specialization }}</p>

    </div>
    @endforeach

  </div>

@endsection
