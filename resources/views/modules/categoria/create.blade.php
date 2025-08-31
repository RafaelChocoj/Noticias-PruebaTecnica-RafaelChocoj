@extends('layouts.app')
@section('content')


<div class="container">

    <form method="POST" action="{{ route('categorias.store') }}">
    @csrf
    @include('modules.categoria.form')
    </form>

</div>
@endsection