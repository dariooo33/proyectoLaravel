<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'VideoJuegos')</title>

    {{-- Link CSS --}}
    <!-- <link rel="stylesheet" href="{{ asset('css/games.css') }}"> -->

    <style>
        /* =========================== */
/*        FUENTES Y BODY       */
/* =========================== */

body {
    font-family: 'Roboto', Arial, Helvetica, sans-serif;
    background-color: #1f1f2e;
    color: #f5f5f5;
    margin: 0;
    padding: 0;
}

/* =========================== */
/*           NAVBAR            */
/* =========================== */

.navbar {
    background-color: #4e73df;
    padding: 15px 0;
    color: #fff;
}

.nav-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 90%;
    max-width: 1200px;
    margin: 0 auto;
}

.navbar a {
    color: #fff;
    text-decoration: none;
}

.navbar .logo a {
    font-size: 24px;
    font-weight: bold;
}

.navbar ul {
    display: flex;
    gap: 20px;
    list-style: none;
}

.navbar ul li a:hover {
    text-decoration: underline;
}

/* =========================== */
/*           CONTENIDO         */
/* =========================== */

.container {
    width: 90%;
    max-width: 1200px;
    margin: 0 auto;
}

/* =========================== */
/*            INICIO           */
/* =========================== */

.inicio {
    text-align: center;
    margin: 40px 0 20px 0;
}

.inicio h2 {
    font-size: 28px;
    color: #fff;
}

/* =========================== */
/*           GRID JUEGOS       */
/* =========================== */

.row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
}

/* =========================== */
/*             CARD            */
/* =========================== */

.card {
    background-color: #2a2a3d;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.4);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    display: flex;
    flex-direction: column;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.6);
}

/* =========================== */
/*            IMAGEN           */
/* =========================== */

.card img, .game-image img, .form-container img {
    width: 100%;
    height: auto;
    object-fit: cover;
    border-radius: 12px;
}

/* =========================== */
/*           CARD BODY         */
/* =========================== */

.card-body {
    padding: 15px;
    flex-grow: 1;
}

.card-title {
    font-size: 20px;
    margin-bottom: 10px;
    color: #fff;
}

.card-text {
    font-size: 14px;
    color: #ccc;
    margin-bottom: 10px;
}

.card-body ul {
    padding-left: 0;
    list-style: none;
    font-size: 14px;
    color: #ddd;
}

.card-body li {
    margin-bottom: 5px;
}

/* =========================== */
/*             BOTONES         */
/* =========================== */

.btn {
    display: inline-block;
    margin-top: 10px;
    padding: 8px 14px;
    background-color: #4e73df;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
    transition: background-color 0.2s ease;
    border: none;
    cursor: pointer;
}

.btn:hover {
    background-color: #2e59d9;
}

.btn-danger {
    background-color: #dc3545;
}

.btn-danger:hover {
    background-color: #bb2d3b;
}

.btn-success {
    background-color: #28a745;
}

.btn-success:hover {
    background-color: #218838;
}

/* =========================== */
/*         FORMULARIO          */
/* =========================== */

.form-container {
    background: #2a2a3d;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.4);
    max-width: 600px;
    margin: 0 auto 40px auto;
}

form {
    display: flex;
    flex-direction: column;
}

label {
    margin-top: 15px;
    font-weight: bold;
    font-size: 14px;
    color: #fff;
}

input, textarea {
    margin-top: 5px;
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #555;
    background-color: #1f1f2e;
    color: #fff;
    font-size: 14px;
}

input:focus, textarea:focus {
    outline: none;
    border-color: #4e73df;
}

/* =========================== */
/*          ALERTS             */
/* =========================== */

.alert {
    background-color: #dc35458c;
    padding: 15px;
    border-radius: 8px;
    color: #fff;
    text-align: center;
    margin-top: 20px;
}

/* =========================== */
/*       DETALLE JUEGO         */
/* =========================== */

.game-detail {
    display: flex;
    gap: 40px;
    margin: 40px 0;
    flex-wrap: wrap;
}

.game-info h2 {
    margin-bottom: 15px;
    color: #fff;
}

.descripcion {
    margin-bottom: 20px;
    font-size: 15px;
    color: #ccc;
}

.game-info ul {
    list-style: none;
    padding: 0;
}

.game-info li {
    margin-bottom: 8px;
    color: #ddd;
}

.acciones {
    margin-top: 20px;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

/* =========================== */
/*           FOOTER            */
/* =========================== */

.footer {
    background-color: #111;
    color: #fff;
    text-align: center;
    padding: 15px 0;
    margin-top: 40px;
}

/* =========================== */
/*          RESPONSIVE         */
/* =========================== */

@media (max-width: 768px) {
    .game-detail {
        flex-direction: column;
        align-items: center;
    }

    .game-image img {
        width: 100%;
        max-width: 350px;
    }

    .form-container {
        padding: 20px;
    }
}

    </style>

    {{-- Opcional: Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>

    {{-- NAVBAR --}}
    <header class="navbar">
        <div class="container nav-container">
            <h1 class="logo">
                <a href="{{ route('home') }}">🎮 VideoJuegos</a>
            </h1>
            <nav>
                <ul>
                    <li><a href="{{ route('home') }}">Inicio</a></li>
                    <li><a href="{{ route('games.create') }}">Añadir Juego</a></li>
                </ul>
            </nav>
        </div>
    </header>

    {{-- CONTENIDO --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="footer">
        <div class="container">
            <p>© {{ date('Y') }} VideoJuegos. Todos los derechos reservados.</p>
        </div>
    </footer>

</body>
</html>
