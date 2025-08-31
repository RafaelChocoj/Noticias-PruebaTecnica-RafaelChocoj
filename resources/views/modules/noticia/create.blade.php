@extends('layouts.app')
@section('content')


<div class="container">

    <form method="POST" action="{{ route('noticias.store') }}" enctype="multipart/form-data">
    @csrf
    @include('modules.noticia.form')
    </form>

</div>
@endsection