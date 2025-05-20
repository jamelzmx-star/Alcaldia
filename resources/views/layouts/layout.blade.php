<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        /* body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
        } */

        /* Fondo interactivo */
        .interactive-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, #ffffff, #9b59b6);
            transition: background 0.1s ease-out;
            z-index: -1;
        }

        .v-100 {
            position: relative;
            z-index: 1;
        }

        .container {
            z-index: 2;
            position: relative;
        }
    </style>
</head>
<body>

    
    @yield('content')

    <!-- Fondo interactivo -->
    <div class="interactive-bg" id="interactive-bg"></div>

{{--     <section class="v-100">
        @include('navbar')
        <div class="container mt-4">
            @yield('content') 
        </div>
    </section> --}}

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

    <script>
        // Fondo interactivo que sigue al ratón
        const interactiveBg = document.getElementById('interactive-bg');

        document.addEventListener('mousemove', (e) => {
            const mouseX = e.clientX;
            const mouseY = e.clientY;

            // Cambiar el fondo basado en la posición del ratón
            const gradient = `radial-gradient(circle at ${mouseX}px ${mouseY}px, #9b59b6, #ffffff)`;
            interactiveBg.style.background = gradient;
        });
    </script>
</body>
</html>