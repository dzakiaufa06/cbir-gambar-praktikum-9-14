@extends('layouts.app')
@section('title', 'Tambah Gambar')
@section('content')<section class="hero"><div class="small-label">Dataset CBIR</div><h1 class="h3">Tambah Gambar</h1><p class="text-secondary">Sistem akan meminta Flask mengekstrak 512 fitur sebelum data disimpan.</p><form method="post" action="{{ route('images.store') }}" enctype="multipart/form-data">@csrf @include('images.form')<div class="d-flex gap-2"><button class="btn btn-primary">Simpan</button><a class="btn btn-light" href="{{ route('images.index') }}">Kembali</a></div></form></section>@endsection
