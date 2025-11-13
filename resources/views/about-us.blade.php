{{-- 1. Numpang ke layout main --}}
@extends('layouts.main')

{{-- 2. Isi "lubang" @yield('content') --}}
@section('content')

  <div classclass="row justify-content-center">
    <div class="col-lg-8">
      {{-- Ambil UI dari Figure 9 --}}
      <h1 class="mb-4">About EduFun</h1>

      {{-- Ambil teks dari soal --}}
      <p style="font-size: 1.1rem; line-height: 1.8;">
        EduFun adalah perusahaan pendidikan berbasis teknologi asal Indonesia. EduFun menyediakan layanan akses pendidikan dalam format tulisan berbahasa Indonesia yang disajikan secara online melalui website.
      </p>
      <p style="font-size: 1.1rem; line-height: 1.8;">
        Hingga Juni 2024, EduFun memiliki lebih dari 10 ribu pengguna. EduFun hadir sebagai bentuk revolusi dari pendidikan di Indonesia dengan mengedepankan cara berpikir kritis, logis, rasional, dan sumber pengetahuan sains yang terintegrasi terhadap semua mahasiswa IT di Indonesia.
      </p>
      <p style="font-size: 1.1rem; line-height: 1.8;">
        EduFun bercita-cita mencetak generasi Indonesia yang memahami ilmu pengetahuan dan cinta belajar.
      </p>

    </div>
  </div>

@endsection
