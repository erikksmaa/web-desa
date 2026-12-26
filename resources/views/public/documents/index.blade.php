@extends('layouts.public')
@section('title', 'Berkas dan Unduhan — '.$siteSettings->get('site.name', config('app.name')))
@section('content')
<x-public.page-header title="Berkas dan Unduhan" description="Dokumen publik dan informasi resmi desa yang dapat diunduh." />
<div class="container public-section">
<form action="{{ route('documents.index') }}" method="GET" class="public-filter">
<div><label class="form-label" for="document-search">Cari judul berkas</label><input class="form-control" id="document-search" name="search" type="search" maxlength="255" value="{{ request('search') }}"></div>
<div><label class="form-label" for="document-category">Kategori</label><select class="form-select" id="document-category" name="category"><option value="">Semua kategori</option>@foreach ($categories as $id=>$name)<option value="{{ $id }}" @selected((string) request('category') === (string) $id)>{{ $name }}</option>@endforeach</select></div>
<div class="public-filter__actions"><button class="btn btn-primary" type="submit">Cari</button>@if (request()->filled('search') || request()->filled('category'))<a class="btn btn-outline-secondary" href="{{ route('documents.index') }}">Atur ulang</a>@endif</div>
</form>
<div class="public-document-list">
@forelse ($documents as $item)
<x-public.document-item :item="$item" />
@empty
<p class="public-empty-state">Tidak ada berkas yang sesuai.</p>
@endforelse
</div>
<div class="public-pagination">{{ $documents->links() }}</div>
</div>
@endsection
