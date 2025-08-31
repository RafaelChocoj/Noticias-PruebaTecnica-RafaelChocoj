<a href="{{ route('categorias') }}" class="btn btn-secundary">
    <i class="fa-solid fa-arrow-rotate-left"></i> Atras
</a>


@include('modules.mensajes')

<div class="mb-3">
  <label for="nombre" class="form-label">Nombre categoria</label>
  <input type="text" class="form-control" value="{{ isset($item->nombre)?$item->nombre:old('nombre') }}" name="nombre" id="nombre" placeholder="nombre">
</div>

<button type="submit" class="btn btn-primary">
<i class="fa-solid fa-floppy-disk"></i>Guardar</button>