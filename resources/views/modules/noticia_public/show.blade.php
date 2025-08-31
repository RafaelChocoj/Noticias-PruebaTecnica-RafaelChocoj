@extends('layouts.app')
@section('content')


<div class="container">

<a href="{{ route('noticias.all') }}" class="btn btn-secundary">
    <i class="fa-solid fa-arrow-rotate-left"></i> Atras
</a>

<div class="mb-3">

<p class="card-text"><span class="badge text-bg-warning">{{ $item->categoria->nombre }}</span></p>
<h2 class="card-title">{{ $item->titulo }}</h2>  

<p><span>Por: {{$item->usuario->name}}</span></p>
<p><span>Publicado: {{$item->created_at->format('d/m/Y H:i:s')}}</span></p>

<div class="mb-3">
@if(isset($item->foto))
<img src="{{ asset('storage').'/'.$item->foto}}" width="500">
@endif 
</div>

<div class="mb-3">
    <label for="contenido">Contenido</label>
    <p>{!! $item->contenido  !!}</p>
</div>

<h2 class="card-title">{{ $item->no_visitas }}</h2>  

</div>
</div>


<div class="container">
<h3>Recomendaciones</h3>
<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
  <a href="{{ route('noticias.all.show',[$item->id,'C']) }}"  class="btn {{ $tipo == 'C' ? 'btn-warning' : 'btn-light' }}">Categoria</a>
  <a href="{{ route('noticias.all.show',[$item->id,'A']) }}" class="btn {{ $tipo == 'A' ? 'btn-warning' : 'btn-light' }}">Autor</a>
</div>
</br>
</br>


<div class="container">
<div class="row g-1">

@foreach($recomen as $item)
<div class="col-md-2">

<div class="card h-100" style="width: 10rem;">
  <img src="{{ asset('storage').'/'. $item->foto}}"  width="100" class="card-img-top">
  <div class="card-body">
    <h5 class="card-title">{{$item->titulo}}</h5>
    <p class="card-text"><span class="badge text-bg-warning">{{$item->categoria->nombre}}</span></p>

    <p><span>Por: {{$item->usuario->name}}</span></p>
    <p><span>Publicado: {{$item->created_at->format('d/m/Y H:i:s')}}</span></p>

    <!--<p><span>visitas: {{$item->no_visitas}}</span></p>-->
    <a href="{{ route('noticias.all.show',[$item->id,'C']) }}" class="btn btn-warning">
      <i class="fa-solid fa-eye"></i>ver
      </a>
  </div>
</div>

</div>
@endforeach

</div>
</div>

@endsection