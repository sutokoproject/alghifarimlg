@extends('layouts.frontend')

@section('content')
    <div class="min-h-screen bg-white pt-10">
        @include('components.frontend.banner-kajian', ['fotoThumbnails' => $fotoThumbnails])
        @include('components.frontend.kajian-rutin', ['jadwalKajians' => $jadwalKajians])
        @include('components.frontend.form-donasi')
    </div>
@endsection