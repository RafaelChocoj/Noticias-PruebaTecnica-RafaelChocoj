@extends('layouts.app')
@section('content')


<div class="container">

    <form method="POST" action="{{ route('categorias.update', $item->id) }}">
    @csrf
    @method('PATCH')
    @include('modules.categoria.form')
    </form>

</div>
@endsection