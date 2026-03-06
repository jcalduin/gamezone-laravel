<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>GameZone</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f4f4f4; }
        h1 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #2c3e50; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .badge { padding: 5px 10px; border-radius: 4px; color: white; font-size: 0.8em; }
        .si { background-color: #27ae60; }
        .no { background-color: #c0392b; }
        .precio-alto { color: #ca1804; font-weight: bold; }
    </style>
</head>
<body>
    <h1> GameZone: Mi Colección</h1>
    <p>Total de juegos: {{ $juegos->count() }}</p>
    <div style="text-align: center; margin-bottom: 20px;">
        <a href="{{ route('juegos.create') }}" style="background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
            + Nuevo Juego
        </a>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Titulo</th>
                <th>Desarrolladora</th>
                <th>Año</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($juegos as $juego)
            <tr>
                <td>{{ $juego->id }}</td>
                <td><strong>{{ $juego->titulo }}</strong></td>
                <td>{{ $juego->desarrolladora }}</td>
                <td>{{ $juego->anio }}</td>
                <td>
                    @if ($juego->precio > 50)
                        <span class="precio-alto">{{ $juego->precio }} €</span>
                    @else
                        {{ $juego->precio }} €
                    @endif
                </td>
                <td>
                    @if($juego->completado)
                        <span class="badge si">COMPLETADO</span>
                    @else
                        <span class="badge no">PENDIENTE</span>
                    @endif
                </td>
                <td>
                    <form action="{{ route('juegos.destroy', $juego->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: red; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer;">
                            Eliminar
                        </button> 
                    </form> 
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($juegos->isEmpty())
        <p style="text-align:center">Todavía no has añadido juegos...</p>
    @endif
</body>
</html>