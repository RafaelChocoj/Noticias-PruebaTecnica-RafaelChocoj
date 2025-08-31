@extends('layouts.app')

@section('content')
<div class="container">
    @include('modules.mensajes')

    <div class="row g-1" id="noticias-row">
        @foreach($items as $item)
            @include('modules.noticia_public.partials.card', ['item' => $item])
        @endforeach
    </div>

    <div id="loader" class="text-center my-3" style="display:none;">
        <span>Cargando...</span>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let page = 1;
    let loading = false;

    window.addEventListener('scroll', function() {
        if (loading) return;

        if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 100) {
            loading = true;
            page++;
            const url = "{{ request()->url() }}?page=" + page;

            document.getElementById('loader').style.display = 'block';

            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(res => res.text())
                .then(html => {
                    document.getElementById('loader').style.display = 'none';
                    if (html.trim().length == 0) return; // no hay más páginas
                    document.getElementById('noticias-row').insertAdjacentHTML('beforeend', html);
                    loading = false;
                });
        }
    });
});
</script>
@endsection
