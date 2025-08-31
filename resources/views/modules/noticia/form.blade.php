
<a href="{{ route('noticias') }}" class="btn btn-secundary">
    <i class="fa-solid fa-arrow-rotate-left"></i> Atras
</a>


@include('modules.mensajes')
<div class="mb-3">
    <label for="categoria_id" class="form-label">Categoria</label>
    <select name="categoria_id" id="categoria_id" class="form-select" required>
        <option value>Seleccione una categoria</option>
        @foreach($categorias as $itm)
            <option value="{{$itm->id}}" {{ isset($item->categoria_id) && $item->categoria_id == $itm->id ? 'selected':'' }}>
                {{$itm->nombre}}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
  <label for="titulo" class="form-label">Titulo</label>
  <input type="text" class="form-control" value="{{ isset($item->titulo)?$item->titulo:old('titulo') }}" name="titulo" id="titulo" placeholder="titulo">
</div>

<div class="mb-3">
  <label for="foto" class="form-label">Foto</label>
  <input type="file" name="foto" id="foto" class="form-control">
  @if(isset($item->foto))
  <img src="{{ asset('storage').'/'. $item->foto}}" width="500">
  @endif
</div>

<div class="mb-3">
  <label for="contenido" class="form-label">Contenido</label>
    <textarea required type="file" name="contenido" id="contenido"  rows ="10" class="form-control">
    {{ isset($item->contenido)?$item->contenido:old('contenido') }}
    </textarea>
</div>


{{-- CKEditor 5 --}}
<script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#contenido'))
        .catch(error => {
            console.error(error);
        });
</script>
<button type="submit" class="btn btn-primary">
<i class="fa-solid fa-floppy-disk"></i>Guardar</button>