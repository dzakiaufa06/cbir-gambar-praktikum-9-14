@extends('layouts.app')
@section('title', 'Edit Gambar')
@section('content')<section class="hero"><div class="small-label">Perbarui koleksi</div><h1 class="h3">Edit Gambar</h1><form method="post" action="{{ route('images.update', $image) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('images.form', ['image' => $image])<div class="d-flex gap-2"><button class="btn btn-primary">Perbarui</button><a class="btn btn-light" href="{{ route('images.index') }}">Kembali</a></div></form></section>@endsection
