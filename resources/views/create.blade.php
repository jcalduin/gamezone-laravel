<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Juego</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 600px; margin: 0 auto; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type="text"], input[type="number"], select { width: 100%; padding: 8px; margin-top: 5px; }
        .error { color: red; font-size: 0.8em; margin-top: 2px; }
        button { margin-top: 20px; padding: 10px 20px; background: #3498db; color: white; border: none; cursor: pointer; }
        .checkbox-container { margin-top: 15px; }
    </style>
</head>
<body>
    <h1>+ Añadir Nuevo Juego</h1>
    
    <form action="{{ route('juegos.store') }}" method="POST">
        @csrf <!-- Token de seguridad para formularios en Laravel -->
        
        <label>Título:</label>
        <input type="text" name="titulo" value="{{ old('titulo') }}"> 
        @error('titulo') <div class="error">{{ $message }}</div> @enderror

        <label>Desarrolladora:</label>
        <input type="text" name="desarrolladora" value="{{ old('desarrolladora') }}">
        @error('desarrolladora') <div class="error">{{ $message }}</div> @enderror

        <label>Género:</label>
        <select name="genero">
            <option value="">Selecciona un género</option>
            <option value="Acción" {{ old('genero') == 'Acción' ? 'selected' : '' }}>Acción</option>
            <option value="Aventura" {{ old('genero') == 'Aventura' ? 'selected' : '' }}>Aventura</option>
            <option value="RPG" {{ old('genero') == 'RPG' ? 'selected' : '' }}>RPG</option>
            <option value="Estrategia" {{ old('genero') == 'Estrategia' ? 'selected' : '' }}>Estrategia</option>
            <option value="Deportes" {{ old('genero') == 'Deportes' ? 'selected' : '' }}>Deportes</option>
        </select>
        @error('genero') <div class="error">{{ $message }}</div> @enderror

        <label>Año de lanzamiento:</label>
        <input type="number" name="anio" value="{{ old('anio') }}">
        @error('anio') <div class="error">{{ $message }}</div> @enderror

        <label>Precio (€):</label>
        <input type="number" step="0.01" name="precio" value="{{ old('precio') }}">
        @error('precio') <div class="error">{{ $message }}</div> @enderror

        <div class="checkbox-container">
            <label>
                <input type="checkbox" name="completado" value="1" {{ old('completado') ? 'checked' : '' }}>
                ¿Ya te lo has pasado?
            </label>
        </div>

        <button type="submit">Guardar Juego</button>
        <a href="{{ route('juegos.index') }}" style="margin-left: 10px; text-decoration:none;">Cancelar</a>
    </form>
</body>
</html>