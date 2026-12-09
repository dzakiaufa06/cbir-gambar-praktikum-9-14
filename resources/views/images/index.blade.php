@extends('layouts.app')
@section('title', 'Daftar Gambar')
@section('content')
<section class="hero mb-4"><div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
  <div><div class="small-label">Koleksi dataset</div><h1 class="h3 mb-1">Daftar Gambar</h1><p class="text-secondary mb-0">{{ $images->count() }} gambar tersimpan beserta fitur warna.</p></div>
  <div class="d-flex gap-2"><form method="post" action="{{ route('images.reindex') }}">@csrf<button class="btn btn-outline-primary">Reindex Fitur</button></form><a class="btn btn-primary" href="{{ route('images.create') }}">+ Tambah Gambar</a></div>
</div></section>
@if($images->isEmpty())<div class="alert alert-info">Belum ada gambar. Tambahkan gambar pertama untuk mulai membuat dataset.</div>@else
<div class="row g-4">@foreach($images as $image)
  <div class="col-sm-6 col-lg-4"><article class="card h-100">
    <img class="card-img-top" src="{{ asset('storage/'.$image->image_path) }}" alt="{{ $image->name }}">
    <div class="card-body d-flex flex-column"><div class="d-flex justify-content-between align-items-start gap-2"><h2 class="h5 mb-1">{{ $image->name }}</h2><span class="feature-badge">{{ count($image->features ?? []) === 512 ? '512 fitur' : 'Belum ada' }}</span></div>
      <p class="text-secondary small flex-grow-1">{{ $image->description ?: 'Tidak ada deskripsi.' }}</p>
      <div class="d-flex gap-2"><a class="btn btn-sm btn-outline-primary" href="{{ route('images.show', $image) }}">Detail</a><a class="btn btn-sm btn-outline-secondary" href="{{ route('images.edit', $image) }}">Edit</a><form method="post" action="{{ route('images.destroy', $image) }}" onsubmit="return confirm('Hapus gambar ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></div>
    </div>
  </article></div>
@endforeach</div>@endif
@endsection
