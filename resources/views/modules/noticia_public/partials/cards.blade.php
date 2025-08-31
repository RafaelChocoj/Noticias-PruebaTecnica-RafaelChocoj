@foreach($items as $item)
    @include('modules.noticia_public.partials.card', ['item' => $item])
@endforeach