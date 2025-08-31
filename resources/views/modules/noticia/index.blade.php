@extends('layouts.app')
@section('content')


<div class="container">
@include('modules.mensajes')

<div class="card-body">
    <a href="{{ route('noticias.create') }}" class="btn btn-success">
        <i class="fa-solid fa-circle-plus"></i> Nuevo
    </a>
</div>
</br>

<div class="container">
<div class="row g-1">

@foreach($items as $item)
<div class="col-md-4">

<div class="card h-100" style="width: 18rem;">
  <img src="{{ asset('storage').'/'. $item->foto}}" class="card-img-top">
  <div class="card-body">
    <h5 class="card-title">{{$item->titulo}}</h5>
    <p class="card-text"><span class="badge text-bg-warning">{{$item->categoria->nombre}}</span></p>

    <p><span>Por: {{$item->usuario->name}}</span></p>
    <p><span>Por: {{$item->created_at->format('d/m/Y H:i:s')}}</span></p>
    
    <form method="POST" action="{{ route('noticias.destroy',$item->id) }}">
        @csrf
        @method('DELETE')
        <a href="{{ route('noticias.edit',$item->id) }}" class="btn btn-warning">
            <i class="fa-solid fa-pen-to-square"></i>Editar
        </a>
        <button class="btn btn-danger" onclick="return confirm('Esta seguro de eliminar?')">
            <i class="fa-solid fa-trash"></i></button>
    </form>

  </div>
</div>

</div>
@endforeach

</div>
</div>




{!! $items->links() !!}


</div>
@endsection