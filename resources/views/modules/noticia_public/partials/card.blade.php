<div class="col-md-4 noticia-card">
    <div class="card h-100" style="width: 18rem;">
        <img src="{{ asset('storage').'/'. $item->foto}}" class="card-img-top">
        <div class="card-body">
            <h5 class="card-title">{{$item->titulo}}</h5>
            <p class="card-text"><span class="badge text-bg-warning">{{$item->categoria->nombre}}</span></p>
            <p><span>Por: {{$item->usuario->name}}</span></p>
            <p><span>Publicado: {{$item->created_at->format('d/m/Y H:i:s')}}</span></p>
            <p><span>visitas: {{$item->no_visitas}}</span></p>
            <a href="{{ route('noticias.all.show',[$item->id,'C']) }}" class="btn btn-warning">
                <i class="fa-solid fa-eye"></i> ver
            </a>
        </div>
    </div>
</div>
