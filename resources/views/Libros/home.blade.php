<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Libros</title>
</head>
<body>
    <h1>CATÁLOGO DE LIBROS</h1>
    <!-- Div para ajustar la forma en la que se ven los libros en toda la pantalla ---> 
    <div style="display:flex; flex-wrap:wrap; gap:20px:">

        @foreach($libros as $libro)
        <!-- Div para acomodar el tamaño de los libros -->
        <div style="width:200px;">

            <!-- Titulo libro -->
             <h3>
                {{ $libro['volumenInfo']['title'] ?? 'Sin título' }}
                <!-- Autores de libro -->
                 <p>
                    {{ $libro['volumenInfo']['authors'][0] ?? 'Autor desconocido' }}
                 </p>
                 <!-- Imagen del libro -->
                 @if(isset($libro['volumenInfo']['imageLinks']['thumbnail']))
                    <img src="{{ $libro['volumenInfo']['imageLinks']['thumbnail'] }}" alt="No hay xd">
                 @endif
             </h3>
            <!-- Autores de libro -->
             <!-- Imagen del libro -->

        </div>

        @endforeach

    </div>

</body>
</html>