@extends('layouts.app')

@section('title', 'Aula Virtual')

@section('content')
<style>
    /* ------------------------------------------- */
    /* ESTILOS CSS - DASHBOARD MARRÓN OSCURO */
    /* ------------------------------------------- */
    
    /* Contenedor Principal (Tono café, más claro que el fondo) */
    .dark-brown-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 50px;
        min-height: 85vh; 
        background-color: #4E342E; /* Tono café */
        border-radius: 18px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3); /* Sombra más notoria */
        font-family: 'figtree', sans-serif;
        border: 1px solid #5D4037; /* Borde marrón medio */
    }

    /* Título Principal (Letras blancas) */
    .dark-brown-title {
        font-size: 3.5rem; 
        font-weight: 800;
        margin-bottom: 10px;
        color: #FFFFFF; /* Letras blancas */
        text-align: center;
    }
    
    /* Mensaje de Bienvenida (Letras crema/blancas) */
    .welcome-text {
        font-size: 1.3rem;
        font-weight: 400;
        color: #EFEBE9; /* Letras crema */
        margin-bottom: 50px;
        text-align: center;
    }

    /* Contenedor de Tarjetas (Grid) */
    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
        gap: 25px; 
        width: 100%;
        max-width: 1100px;
    }

    /* Estilo de las Tarjetas (¡Todas del mismo color!) */
    .menu-card {
        background-color: #5D4037; /* Marrón medio (más claro que el fondo) */
        border-radius: 15px;
        padding: 30px 25px;
        text-align: center;
        text-decoration: none;
        transition: transform 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        border: 1px solid #795548; /* Borde marrón más claro */
    }

    .menu-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
        background-color: #6D4C41; /* Un poco más claro al pasar el mouse */
    }

    /* Ícono (Emojis) */
    .card-icon {
        font-size: 3rem;
        margin-bottom: 15px;
        display: block;
        /* Los emojis tienen su propio color, pero los que elegí son marrones */
    }

    /* Título de la tarjeta (el enlace) (Letras blancas) */
    .card-title-link {
        font-size: 1.3rem;
        font-weight: 700;
        text-decoration: none;
        display: block;
        color: #FFFFFF; /* Letras blancas */
    }

</style>

<div class="dark-brown-container">
    
    <h1 class="dark-brown-title">Panel de Gestión</h1>
    <p class="welcome-text">
        ¡Hola, **{{ Auth::user()->name }}**! Elige un módulo para comenzar.
    </p>

    <div class="menu-grid">
        
        <a href="{{ route('aulas.index') }}" class="menu-card">
            <span class="card-icon">🚪</span>
            <h3 class="card-title-link">Gestión de Aulas</h3>
        </a>
        <a href="{{ route('docentes.index') }}" class="menu-card">
            <span class="card-icon">💼</span>
            <h3 class="card-title-link">Registro de Docentes</h3>
        </a>
        <a href="{{ route('materias.index') }}" class="menu-card">
            <span class="card-icon">📜</span>
            <h3 class="card-title-link">Catálogo de Materias</h3>
        </a>
        
        <a href="{{ route('horarios.index') }}" class="menu-card">
            <span class="card-icon">🕰️</span>
            <h3 class="card-title-link">Horarios Base</h3>
        </a>
        <a href="{{ route('reservas.index') }}" class="menu-card">
            <span class="card-icon">📔</span>
            <h3 class="card-title-link">Reservas de Aula</h3>
        </a>
        <a href="{{ route('focos.index') }}" class="menu-card">
            <span class="card-icon">💡</span>
            <h3 class="card-title-link">Focos</h3>
        </a>
        
        <a href="{{ route('aires.index') }}" class="menu-card">
            <span class="card-icon">🍂</span>
            <h3 class="card-title-link">Aire Acondicionado</h3>
        </a>
        <a href="{{ route('muebles.index') }}" class="menu-card">
            <span class="card-icon">🪑</span>
            <h3 class="card-title-link">Inventario y Muebles</h3>
        </a>
        <a href="{{ route('historial-focos.index') }}" class="menu-card">
            <span class="card-icon">🗃️</span>
            <h3 class="card-title-link">Visualizar Historial</h3>
        </a>

    </div>
</div>
@endsection