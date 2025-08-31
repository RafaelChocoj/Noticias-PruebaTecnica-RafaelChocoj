@extends('layouts.app')
@section('content')


<div class="container">
@include('modules.mensajes')

<div class="card-body">
    <a href="{{ route('categorias.create') }}" class="btn btn-success">
        <i class="fa-solid fa-circle-plus"></i> Nuevo
    </a>
</div>

<table class="table table-hover">
  <thead>
    <tr>
      <th scope="col">Nombre</th>
      <th scope="col">Acciones</th>
    </tr>
  </thead>
  @foreach($items as $item)
  <tbody>
    <tr>
      <td>{{$item->nombre}}</td>
      <td>
        
        <form method="POST" action="{{ route('categorias.destroy',$item->id) }}">
            @csrf
            @method('DELETE')
            <a href="{{ route('categorias.edit',$item->id) }}" class="btn btn-warning">
                <i class="fa-solid fa-pen-to-square"></i>
            </a>
            <button class="btn btn-danger" onclick="return confirm('Esta seguro de eliminar')">
                <i class="fa-solid fa-trash"></i></button>
            </form>
        
      </td>
    </tr>
  </tbody>
  @endforeach
</table>
{!! $items->links() !!}

</div>
@endsection