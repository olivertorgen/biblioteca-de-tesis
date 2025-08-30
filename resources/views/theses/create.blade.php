<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espacio para tesistas</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="container">
        <h1>Espacio para tesistas</h1>

        <form action="{{ route('theses.store') }}" method="POST" enctype="multipart/form-data">
            @csrf @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-group">
                <label for="title">Título:</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required>
            </div>

            <div class="form-group">
                <label for="author">Autor(a):</label>
                <input type="text" id="author" name="author" value="{{ old('author') }}" required>
            </div>
            
            <div class="form-group">
                <label for="keywords">Palabras clave:</label>
                <input type="text" id="keywords" name="keywords" value="{{ old('keywords') }}">
                <small>Separe las palabras clave con comas (ej: "Historia, América Latina, Siglo XX")</small>
            </div>
            
            <div class="form-group">
                <label for="publication_year">Año:</label>
                <input type="number" id="publication_year" name="publication_year" value="{{ old('publication_year', date('Y')) }}" required>
            </div>

            <div class="form-group">
                <label for="file">Subir archivo (PDF):</label>
                <input type="file" id="file" name="file" required>
            </div>
            
            <div class="form-group">
                <label for="cover_image">Subir portada (JPG/PNG):</label>
                <input type="file" id="cover_image" name="cover_image" required>
            </div>

            <button type="submit" class="btn btn-primary">Publicar tesis</button>

        </form>
    </div>
</body>
</html>