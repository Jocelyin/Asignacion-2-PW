<h1>Lista de Productos</h1>

@foreach ($productos as $p)
    <div>
        <h3>{{ $p->nombre }}</h3>
        <p>{{ $p->descripcion }}</p>
        <strong>${{ $p->precio }}</strong>
    </div>
    <hr>
@endforeach