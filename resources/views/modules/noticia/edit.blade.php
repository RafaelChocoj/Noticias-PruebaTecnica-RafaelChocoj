@extends('layouts.app')
@section('content')


<div class="container">

    <form method="POST" action="{{ route('noticias.update',$item->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    @include('modules.noticia.form')
    </form>

</div>
@endsection