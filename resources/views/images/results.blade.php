@extends('layouts.app')
@section('title', 'Hasil Pencarian')
@section('content')
<section class="hero mb-4"><div class="d-flex flex-wrap gap-4 align-items-center"><img class="query-image" src="{{ $queryPreview }}" alt="Gambar query"><div><div class="small-label">Hasil pencarian</div><h1 class="h3 mb-1">Gambar paling mirip</h1><p class="text-secondary mb-2">Query: {{ $queryName }}</p><p class="mb-0">Urutan menggunakan cosine similarity pada histogram HSV 512 bin.</p></div></div></section>
@if($results->isEmpty())<div class="alert alert-warning">Belum ada gambar koleksi dengan fitur. Jalankan Reindex Fitur atau tambah gambar ketika Python aktif.</div>@else
<div class="table-responsive bg-white rounded-4 shadow-sm"><table class="table table-hover align-middle mb-0"><thead><tr><th>#</th><th>Gambar</th><th>Nama</th><th>Skor</th><th>Label</th><th>Aksi</th></tr></thead><tbody>@foreach($results as $index => $image)<tr><td>{{ $index + 1 }}</td><td><img src="{{ asset('storage/'.$image->image_path) }}" alt="{{ $image->name }}" width="82" height="62" style="object-fit:cover;border-radius:8px"></td><td>{{ $image->name }}</td><td><strong>{{ number_format($image->similarity_percent, 2) }}%</strong></td><td>{{ $image->similarity_label }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('images.show', $image) }}">Detail</a></td></tr>@endforeach</tbody></table></div>
@endif
<a class="btn btn-light mt-3" href="{{ route('images.search.form') }}">Cari lagi</a>
@endsection
