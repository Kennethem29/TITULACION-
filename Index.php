<?php
// Incluir configuración de base de datos
include 'config.php';

// Consultas para obtener datos
$jugadores_destacados = $conn->query("SELECT * FROM jugadores_destacados ORDER BY id");
$jugadores_historicos = $conn->query("SELECT * FROM jugadores_historicos ORDER BY id");
$trofeos = $conn->query("SELECT * FROM trofeos ORDER BY id");
$hitos_historicos = $conn->query("SELECT * FROM hitos_historicos ORDER BY año");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real Madrid - El Mejor Club del Mundo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            overflow-x: hidden;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }

        /* Logo con escudo */
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: #FFD700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-escudo {
            width: 50px;
            height: 50px;
            background: url('https://logos-world.net/wp-content/uploads/2020/06/Real-Madrid-Logo.png') center/contain no-repeat;
            animation: pulse 2s infinite;
            filter: drop-shadow(0 0 10px rgba(255,215,0,0.5));
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-links a:hover {
            color: #FFD700;
            transform: translateY(-2px);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #FFD700;
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            background: 
                linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.6)),
                url('https://images.unsplash.com/photo-1522778119026-d647f0596c20?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
            background-attachment: fixed;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 200px;
            height: 200px;
            background: url('https://logos-world.net/wp-content/uploads/2020/06/Real-Madrid-Logo.png') center/contain no-repeat;
            transform: translate(-50%, -50%);
            opacity: 0.1;
            z-index: 1;
            animation: floatLogo 6s ease-in-out infinite;
        }

        @keyframes floatLogo {
            0%, 100% { transform: translate(-50%, -50%) scale(1); }
            50% { transform: translate(-50%, -50%) scale(1.1); }
        }

        .hero-content h1 {
            font-size: 4rem;
            color: white;
            margin-bottom: 1rem;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.7);
            animation: fadeInUp 1s ease-out;
        }

        .hero-content p {
            font-size: 1.5rem;
            color: #ccc;
            margin-bottom: 2rem;
            animation: fadeInUp 1s ease-out 0.3s both;
        }

        .cta-button {
            background: linear-gradient(45deg, #FFD700, #FFA500);
            color: #000;
            padding: 15px 30px;
            border: none;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            animation: fadeInUp 1s ease-out 0.6s both;
        }

        .cta-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(255,215,0,0.3);
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        /* Sections */
        .section {
            padding: 80px 0;
            position: relative;
        }

        .section:nth-child(even) {
            background: rgba(255,255,255,0.05);
        }

        #historia {
            background: 
                linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)),
                url('https://phantom-marca.unidadeditorial.es/179304309a8084e5bd2c85f2517114d6/resize/828/f/jpg/assets/multimedia/imagenes/2022/06/04/16543385531782.jpg') center/cover no-repeat;
            background-attachment: fixed;
        }

        #trofeos {
            background: 
                linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                url('https://i1.wp.com/historia-biografia.com/wp-content/uploads/2018/11/1024px-Real_Madrid_C.F._the_Winner_Of_The_Champions_League_in_2018_1.jpg?fit=1024%2C683&ssl=1') center/cover no-repeat;
            background-attachment: fixed;
        }

        #jugadores {
            background: 
                linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)),
                url('https://assets.realmadrid.com/is/image/realmadrid/ND-J03-LIGA-RM-MALLORCA-ALEGRIA-GRUPO_SG25553?$Mobile$&fit=wrap&wid=312&hei=176') center/cover no-repeat;
            background-attachment: fixed;
        }

        #jugadores-historicos {
            background: 
                linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                url('https://media.cnn.com/api/v1/images/stellar/prod/cnne-1182093-el-real-madrid-de-espana-es-el-club-mas-ganador-de-la-champions-league.jpg?q=w_1110,c_fill') center/cover no-repeat;
            background-attachment: fixed;
        }

        #estadio {
            background: 
                linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                url('https://images.unsplash.com/photo-1459865264687-595d652de67e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
            background-attachment: fixed;
        }

        .section-title {
            text-align: center;
            font-size: 3rem;
            color: white;
            margin-bottom: 3rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        /* Historia */
        .timeline {
            position: relative;
            max-width: 1200px;
            margin: 40px auto;
        }

        .timeline::after {
            content: '';
            position: absolute;
            width: 6px;
            background: linear-gradient(to bottom, #FFD700, #FFA500);
            top: 0;
            bottom: 0;
            left: 50%;
            margin-left: -3px;
            border-radius: 10px;
        }

        .timeline-item {
            padding: 10px 40px;
            position: relative;
            width: 50%;
            box-sizing: border-box;
        }

        .timeline-item::after {
            content: '';
            position: absolute;
            width: 25px;
            height: 25px;
            right: -12px;
            background-color: #FFD700;
            border: 4px solid #0f3460;
            top: 15px;
            border-radius: 50%;
            z-index: 1;
        }

        .left {
            left: 0;
        }

        .right {
            left: 50%;
        }

        .right::after {
            left: -12px;
        }

        .timeline-content {
            padding: 20px 30px;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            border: 1px solid rgba(255,215,0,0.3);
        }

        .timeline-content h3 {
            color: #FFD700;
            margin-bottom: 10px;
        }

        .timeline-content p {
            color: #ddd;
        }

        /* Trofeos */
        .trofeos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .trofeo-card {
            background: linear-gradient(135deg, rgba(255,215,0,0.1), rgba(255,165,0,0.1));
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            border: 2px solid transparent;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .trofeo-card::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 50%;
            width: 80px;
            height: 80px;
            transform: translateX(-50%);
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            opacity: 0.3;
            transition: all 0.3s ease;
        }

        .trofeo-card:hover::before {
            opacity: 0.8;
            transform: translateX(-50%) scale(1.1);
        }

        .trofeo-card:nth-child(1)::before {
            background-image: url('https://img.uefa.com/imgml/uefacom/ucl/social/og-matches.jpg');
        }

        .trofeo-card:nth-child(2)::before {
            background-image: url('https://logoeps.com/wp-content/uploads/2014/09/la-liga-vector-logo.png');
        }

        .trofeo-card:nth-child(3)::before {
            background-image: url('https://logoeps.com/wp-content/uploads/2014/09/copa-del-rey-vector-logo.png');
        }

        .trofeo-card:nth-child(4)::before {
            background-image: url('https://logoeps.com/wp-content/uploads/2013/03/spanish-super-cup-vector-logo.png');
        }

        .trofeo-card:nth-child(5)::before {
            background-image: url('https://logoeps.com/wp-content/uploads/2013/03/fifa-club-world-cup-vector-logo.png');
        }

        .trofeo-card:nth-child(6)::before {
            background-image: url('https://logoeps.com/wp-content/uploads/2013/03/uefa-super-cup-vector-logo.png');
        }

        .trofeo-card:hover {
            border-color: #FFD700;
            transform: scale(1.05);
            box-shadow: 0 15px 30px rgba(255,215,0,0.2);
        }

        .trofeo-numero {
            font-size: 3rem;
            font-weight: bold;
            color: #FFD700;
            display: block;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 2;
            text-shadow: 0 0 20px rgba(255,215,0,0.5);
            margin-top: 60px;
        }

        .trofeo-nombre {
            color: white;
            font-size: 1.2rem;
            font-weight: 500;
            position: relative;
            z-index: 2;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }

        /* Jugadores */
        .jugadores-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .jugador-card {
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(15px);
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid rgba(255,215,0,0.2);
            position: relative;
        }

        .jugador-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 200px;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0.3;
            transition: opacity 0.3s ease;
        }

        .jugador-card:hover::before {
            opacity: 0.6;
        }

        .jugador-card:nth-child(1)::before {
            background-image: url('https://tmssl.akamaized.net//images/foto/galerie/vinicius-junior-real-madrid-2024-2025-1728562846-150927.jpg');
        }

        .jugador-card:nth-child(2)::before {
            background-image: url('https://assets.goal.com/images/v3/bltfeb3b770ddfe0ee5/GOAL%20-%20Blank%20WEB%20-%20Facebook%20-%202024-12-02T132540.158.png');
        }

        .jugador-card:nth-child(3)::before {
            background-image: url('https://static.foxdeportes.com/2025/06/17/kylian_renovado_9_42_15_297.jpg');
        }

        .jugador-card:nth-child(4)::before {
            background-image: url('https://static.foxdeportes.com/2024/11/14/2024-10-22T182003Z_1010925410_UP1EKAM1EXD2B_RTRMADP_3_SOCCER-CHAMPIONS-RMA-BVB-REPORT_10_47_14_694.JPG');
        }

        .jugador-card:nth-child(5)::before {
            background-image: url('https://www.defensacentral.com/uploads/s1/43/18/65/9/guler-madrid-xabi-futbol.jpeg');
        }

        .jugador-card:nth-child(6)::before {
            background-image: url('https://e00-elmundo.uecdn.es/assets/multimedia/imagenes/2022/05/26/16535787531972.jpg');
        }


        .jugador-card:nth-child(7)::before {
            background-image: url('https://assets.goal.com/images/v3/blt8088ce94d4013187/GOAL%20-%20Blank%20WEB%20-%20Facebook%20-%202024-06-28T130747.297.png?auto=webp&format=pjpg&width=3840&quality=60');
        }

        .jugador-card:nth-child(8)::before {
            background-image: url('https://www.eluniverso.com/resizer/v2/FMOLQCMBPRHJPMH6TLICZNIJS4.jpg?auth=65ab9ae9d4401bb035dd53ebb8caffcace7640d4fc4281af0ca7e2a14589e27d&width=893&height=670&quality=75&smart=true');
        }

         .jugador-card:nth-child(9)::before {
            background-image: url('https://www.aficioncentral.com/media/cache/lg/uploads/futbol-internacional/2025/julio/realmadrid-alvaro-carreras-presentacion.jpg.webp');
        }

          .jugador-card:nth-child(10)::before {
            background-image: url('https://s1.dmcdn.net/v/XYVIq1eOW9O_UO8kU/x240');
        }

          .jugador-card:nth-child(11)::before {
            background-image: url('https://futbolete.com/wp-content/uploads/2025/06/real-madrid-fichaje-dean-huijsen-defensor-mas-caro-historia-1024x576.jpg');
        }

        .jugador-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            border-color: #FFD700;
        }

        .jugador-info {
            padding: 1.5rem;
            position: relative;
            z-index: 2;
            background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.9) 60%);
            margin-top: 140px;
        }

        .jugador-nombre {
            color: #FFD700;
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .jugador-posicion {
            color: #ccc;
            font-size: 1rem;
            margin-bottom: 1rem;
        }

        .jugador-stats {
            color: white;
            font-size: 0.9rem;
            line-height: 1.4;
        }

        /* Jugadores Históricos */
        .jugadores-historicos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .jugador-historico-card {
            background: rgba(0,0,0,0.6);
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid rgba(255,215,0,0.2);
            position: relative;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        }

        .jugador-historico-imagen {
            height: 250px;
            overflow: hidden;
        }

        .jugador-historico-imagen img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .jugador-historico-card:hover .jugador-historico-imagen img {
            transform: scale(1.1);
        }

        .jugador-historico-info {
            padding: 1.5rem;
            text-align: center;
        }

        .jugador-historico-nombre {
            color: #FFD700;
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .jugador-historico-epoca {
            color: #aaa;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            display: block;
        }

        .jugador-historico-logros {
            color: white;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .jugador-historico-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.5);
            border-color: #FFD700;
        }

        /* Estadio */
        .estadio-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
            margin-top: 2rem;
        }

        .estadio-imagen {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            transition: transform 0.3s ease;
        }

        .estadio-imagen:hover {
            transform: scale(1.05);
        }

        .estadio-imagen img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 15px;
        }

        .estadio-imagen::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(255,215,0,0.1) 0%, rgba(255,165,0,0.1) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .estadio-imagen:hover::after {
            opacity: 1;
        }

        .estadio-texto {
            color: white;
        }

        .estadio-texto h3 {
            color: #FFD700;
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .estadio-texto p {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .estadio-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-top: 2rem;
        }

        .stat-item {
            background: rgba(255,215,0,0.1);
            padding: 1rem;
            border-radius: 10px;
            text-align: center;
        }

        .stat-numero {
            font-size: 2rem;
            font-weight: bold;
            color: #FFD700;
            display: block;
        }

        .stat-label {
            color: white;
            font-size: 0.9rem;
        }

        /* Footer */
        footer {
            background: 
                linear-gradient(rgba(0,0,0,0.9), rgba(0,0,0,0.9)),
                url('https://images.unsplash.com/photo-1574629810360-7efbbe195018?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
            color: white;
            text-align: center;
            padding: 2rem 0;
            border-top: 1px solid rgba(255,215,0,0.3);
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            color: #FFD700;
            margin-bottom: 1rem;
        }

        .footer-section a {
            color: #ccc;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.3s ease;
        }

        .footer-section a:hover {
            color: #FFD700;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeInUp 0.8s ease-out;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .hero-content h1 {
                font-size: 2.5rem;
            }

            .hero-content p {
                font-size: 1.2rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .timeline::after {
                left: 31px;
            }

            .timeline-item {
                width: 100%;
                padding-left: 70px;
                padding-right: 25px;
            }

            .timeline-item::after {
                left: 18px;
            }

            .left::after, .right::after {
                left: 18px;
            }

            .right {
                left: 0%;
            }

            .estadio-info {
                grid-template-columns: 1fr;
            }

            .estadio-imagen {
                order: -1;
            }

            .jugador-card::before {
                height: 150px;
            }

            .jugador-info {
                margin-top: 90px;
            }
        }

        /* Scroll effects */
        .scroll-indicator {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 4px;
            background: linear-gradient(90deg, #FFD700, #FFA500);
            z-index: 1001;
            transition: width 0.1s ease;
        }

        .admin-panel {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: rgba(255, 215, 0, 0.9);
            padding: 10px 15px;
            border-radius: 50px;
            color: #000;
            font-weight: bold;
            text-decoration: none;
            z-index: 10000;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
        }
        
        .admin-panel:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(0,0,0,0.4);
        }
    </style>
</head>
<body>
    <div class="scroll-indicator" id="scrollIndicator"></div>
    
    <a href="admin.php" class="admin-panel">Panel Admin</a>
    
    <header>
        <nav class="container">
            <div class="logo">
                <div class="logo-escudo"></div>
                <span>REAL MADRID</span>
            </div>
            <ul class="nav-links">
                <li><a href="#Home">Home</a></li>
                <li><a href="#historia">Historia</a></li>
                <li><a href="#trofeos">Trofeos</a></li>
                <li><a href="#jugadores">Jugadores</a></li>
                <li><a href="#jugadores-historicos">Leyendas</a></li>
                <li><a href="#estadio">Estadio</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="iHome" class="hero">
            <div class="hero-content">
                <h1>REAL MADRID</h1>
                <p>El Mejor Club de Fútbol del Mundo</p>
                <a href="#historia" class="cta-button">Descubre Nuestra Historia</a>
            </div>
        </section>

        <section id="historia" class="section">
            <div class="container">
                <h2 class="section-title">Nuestra Historia</h2>
                <div class="timeline">
                    <?php 
                    $side = 'left';
                    if ($hitos_historicos->num_rows > 0) {
                        while($hito = $hitos_historicos->fetch_assoc()) {
                            echo '<div class="timeline-item ' . $side . '">';
                            echo '<div class="timeline-content">';
                            echo '<h3>' . $hito['año'] . ' - ' . $hito['titulo'] . '</h3>';
                            echo '<p>' . $hito['descripcion'] . '</p>';
                            echo '</div></div>';
                            
                            // Alternar entre left y right
                            $side = ($side == 'left') ? 'right' : 'left';
                        }
                    } else {
                        echo "<p>No hay hitos históricos disponibles.</p>";
                    }
                    ?>
                </div>
            </div>
        </section>

        <section id="trofeos" class="section">
            <div class="container">
                <h2 class="section-title">Palmarés</h2>
                <div class="trofeos-grid">
                    <?php 
                    if ($trofeos->num_rows > 0) {
                        $counter = 1;
                        while($trofeo = $trofeos->fetch_assoc()) {
                            echo '<div class="trofeo-card">';
                            echo '<span class="trofeo-numero">' . $trofeo['cantidad'] . '</span>';
                            echo '<span class="trofeo-nombre">' . $trofeo['nombre'] . '</span>';
                            echo '</div>';
                            $counter++;
                        }
                    } else {
                        echo "<p>No hay trofeos disponibles.</p>";
                    }
                    ?>
                </div>
            </div>
        </section>

        <section id="jugadores" class="section">
            <div class="container">
                <h2 class="section-title">Jugadores Destacados</h2>
                <div class="jugadores-grid">
                    <?php 
                    if ($jugadores_destacados->num_rows > 0) {
                        $counter = 1;
                        while($jugador = $jugadores_destacados->fetch_assoc()) {
                            echo '<div class="jugador-card">';
                            echo '<div class="jugador-info">';
                            echo '<div class="jugador-nombre">' . $jugador['nombre'] . '</div>';
                            echo '<div class="jugador-posicion">' . $jugador['posicion'] . '</div>';
                            echo '<div class="jugador-stats">' . $jugador['estadisticas'] . '</div>';
                            echo '</div></div>';
                            $counter++;
                        }
                    } else {
                        echo "<p>No hay jugadores destacados disponibles.</p>";
                    }
                    ?>
                </div>
            </div>
        </section>
        <section id="jugadores-historicos" class="section">
            <div class="container">
                <h2 class="section-title">Leyendas del Real Madrid</h2>
                <div class="jugadores-historicos-grid">
                    <div class="jugador-historico-card">
                        <div class="jugador-historico-imagen">
                            <img src="https://www.eluniverso.com/resizer/v2/3V2XKWQ24JAVVIVBMPF7DEEGQM.jpg?auth=5a6f6926b2d8a600b28ce608997cf6e9f98485af9f90190461964d4e745bdffa&width=687&height=509&quality=75&smart=true" alt="Alfredo Di Stéfano">
                        </div>
                        <div class="jugador-historico-info">
                            <h3 class="jugador-historico-nombre">Alfredo Di Stéfano</h3>
                            <span class="jugador-historico-epoca">1953-1964</span>
                            <p class="jugador-historico-logros">
                                5 Copas de Europa consecutivas<br>
                                8 Ligas españolas<br>
                                Considerado el mejor jugador de la historia del club
                            </p>
                        </div>
                    </div>
                    <div class="jugador-historico-card">
                        <div class="jugador-historico-imagen">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTsmmxytSqnBn94bpeyk7_4YRomTVGFSeF1OQ&s" alt="Ferenc Puskás">
                        </div>
                        <div class="jugador-historico-info">
                            <h3 class="jugador-historico-nombre">Ferenc Puskás</h3>
                            <span class="jugador-historico-epoca">1958-1966</span>
                            <p class="jugador-historico-logros">
                                3 Copas de Europa<br>
                                5 Ligas españolas<br>
                                242 goles en 262 partidos
                            </p>
                        </div>
                    </div>
                    <div class="jugador-historico-card">
                        <div class="jugador-historico-imagen">
                            <img src="https://resizer.glanacion.com/resizer/v2/paco-gento-con-sus-seis-copas-de-YIQDHNQUCRCKDPZ5QJUI2J5LZU.jpg?auth=de2001a5ecd7805dd70511e6de46cd5cc9a33b3d2043e3459aa3044802cebda4&width=768&quality=70&smart=false" alt="Francisco Gento">
                        </div>
                        <div class="jugador-historico-info">
                            <h3 class="jugador-historico-nombre">Francisco Gento</h3>
                            <span class="jugador-historico-epoca">1953-1971</span>
                            <p class="jugador-historico-logros">
                                6 Copas de Europa (récord)<br>
                                12 Ligas españolas<br>
                                Jugador con más títulos del club
                            </p>
                        </div>
                    </div>
                    <div class="jugador-historico-card">
                        <div class="jugador-historico-imagen">
                            <img src="https://a2.espncdn.com/combiner/i?img=%2Fphoto%2F2020%2F0512%2Fr698073_1296x729_16%2D9.jpg" alt="Zinedine Zidane">
                        </div>
                        <div class="jugador-historico-info">
                            <h3 class="jugador-historico-nombre">Zinedine Zidane</h3>
                            <span class="jugador-historico-epoca">2001-2006</span>
                            <p class="jugador-historico-logros">
                                Balón de Oro 1998<br>
                                Mejor jugador del mundo en 2003<br>
                                Gol de volea en la final de 2002
                            </p>
                        </div>
                    </div>
                    <div class="jugador-historico-card">
                        <div class="jugador-historico-imagen">
                            <img src="https://futbolete.com/wp-content/uploads/2025/02/real-madrid-cristiano-ronaldo-razon-salida.jpg" alt="Cristiano Ronaldo">
                        </div>
                        <div class="jugador-historico-info">
                            <h3 class="jugador-historico-nombre">Cristiano Ronaldo</h3>
                            <span class="jugador-historico-epoca">2009-2018</span>
                            <p class="jugador-historico-logros">
                                4 Champions League<br>
                                450 goles en 438 partidos<br>
                                Máximo goleador histórico del club
                            </p>
                        </div>
                    </div>
                    <div class="jugador-historico-card">
                        <div class="jugador-historico-imagen">
                            <img src="https://thehardtackle.com/wp-content/uploads/2010/10/raul_gonzalez_blanco_2.jpg" alt="Raúl González">
                        </div>
                        <div class="jugador-historico-info">
                            <h3 class="jugador-historico-nombre">Raúl González</h3>
                            <span class="jugador-historico-epoca">1994-2010</span>
                            <p class="jugador-historico-logros">
                                3 Champions League<br>
                                6 Ligas españolas<br>
                                323 goles (segundo máximo goleador)
                            </p>
                        </div>  
                    </div>

                    <div class="jugador-historico-card">
                        <div class="jugador-historico-imagen">
                            <img src="https://assets-es.imgfoot.com/media/cache/642x382/luka-modric-2425-ii.jpg" alt="Luka modric">
                        </div>
                        <div class="jugador-historico-info">
                            <h3 class="jugador-historico-nombre">Luka modric</h3>
                            <span class="jugador-historico-epoca">2012-2025</span>
                            <p class="jugador-historico-logros">
                                6 Champions League<br>
                                6 Ligas españolas<br>
                                El jugador con mas titulos en la historia del club  
                            </p>
                        </div>
                    </div>
                  <div class="jugador-historico-card">
                        <div class="jugador-historico-imagen">
                            <img src="https://cdn-thegame.imago-images.com/wp-content/uploads/imago1045901715h-860x1149.jpg" alt="Luka modric">
                        </div>
                        <div class="jugador-historico-info">
                            <h3 class="jugador-historico-nombre">Tony Kroos</h3>
                            <span class="jugador-historico-epoca">2014-2024</span>
                            <p class="jugador-historico-logros">
                                6 Champions League<br>
                                6 Ligas españolas<br>
                                Uno de los mejores centrocampistas del mundo  
                            </p>    
                      </div>
                    </div>

        
        </section>

        <section id="estadio" class="section">
            <div class="container">
                <h2 class="section-title">Santiago Bernabéu</h2>
                <div class="estadio-info">
                    <div class="estadio-imagen">
                        <img src="https://imagenes.elpais.com/resizer/v2/UTNBLPGKLFMIHMSOEHKTMMFU7A.jpg?auth=4625799d1b99c8e1e2c65079f6abbbb8a8ed6e2127f3835a74893c26e06a1910&width=1200" alt="Santiago Bernabéu Stadium - Vista Aérea">
                    </div>
                    <div class="estadio-texto">
                        <h3>El Templo del Fútbol</h3>
                        <p>El Santiago Bernabéu no es solo un estadio, es un símbolo del fútbol mundial. Con su reciente renovación, se ha convertido en el estadio más moderno y tecnológico del planeta.</p>
                        <p>Sus noches mágicas de Champions League han sido testigo de las mayores gestas del fútbol, donde el "Bernabéu efecto" ha inspirado remontadas históricas.</p>
                        <p>La nueva reforma incluye un techo retráctil, campo de césped retráctil, y tecnología de vanguardia que lo posiciona como el estadio del futuro.</p>
                        <div class="estadio-stats">
                            <div class="stat-item">
                                <span class="stat-numero">81,044</span>
                                <span class="stat-label">Capacidad</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-numero">1947</span>
                                <span class="stat-label">Año Inauguración</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-numero">€1.2B</span>
                                <span class="stat-label">Costo Renovación</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-numero">360°</span>
                                <span class="stat-label">Pantalla LED</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Club</h3>
                    <a href="#">Historia</a>
                    <a href="#">Palmarés</a>
                    <a href="#">Instalaciones</a>
                    <a href="#">Transparencia</a>
                </div>
                <div class="footer-section">
                    <h3>Equipos</h3>
                    <a href="#">Primer Equipo</a>
                    <a href="#">Real Madrid Castilla</a>
                    <a href="#">Juveniles</a>
                    <a href="#">Femenino</a>
                </div>
                <div class="footer-section">
                    <h3>Aficionados</h3>
                    <a href="#">Peñas</a>
                    <a href="#">Madridismo</a>
                    <a href="#">Tienda Oficial</a>
                    <a href="#">Museo</a>
                </div>
                <div class="footer-section">
                    <h3>Contacto</h3>
                    <a href="#">Prensa</a>
                    <a href="#">Fundación</a>
                    <a href="#">Real Madrid TV</a>
                    <a href="#">Redes Sociales</a>
                </div>
            </div>
            <p>&copy; 2025 Real Madrid Club de Fútbol. ¡Hala Madrid!</p>
        </div>
    </footer>

    <script>
        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Scroll progress indicator
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const maxHeight = document.body.scrollHeight - window.innerHeight;
            const progress = (scrolled / maxHeight) * 100;
            document.getElementById('scrollIndicator').style.width = progress + '%';
        });

        // Header background on scroll
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.style.background = 'rgba(0, 0, 0, 0.9)';
            } else {
                header.style.background = 'rgba(255, 255, 255, 0.1)';
            }
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                }
            });
        }, observerOptions);

        // Observe all cards and sections
        document.querySelectorAll('.trofeo-card, .jugador-card, .jugador-historico-card, .estadio-info, .timeline-item').forEach(el => {
            observer.observe(el);
        });

        // Trofeo cards hover effect
        document.querySelectorAll('.trofeo-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.05) rotateY(5deg)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1) rotateY(0deg)';
            });
        });

        // Dynamic background particles effect
        function createParticles() {
            const particleCount = 50;
            const particles = [];
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.style.position = 'fixed';
                particle.style.width = '2px';
                particle.style.height = '2px';
                particle.style.background = 'rgba(255, 215, 0, 0.3)';
                particle.style.borderRadius = '50%';
                particle.style.pointerEvents = 'none';
                particle.style.zIndex = '-1';
                particle.style.opacity = Math.random();
                
                // Random position
                particle.style.left = Math.random() * window.innerWidth + 'px';
                particle.style.top = Math.random() * window.innerHeight + 'px';
                
                document.body.appendChild(particle);
                particles.push({
                    element: particle,
                    x: Math.random() * window.innerWidth,
                    y: Math.random() * window.innerHeight,
                    vx: (Math.random() - 0.5) * 0.5,
                    vy: (Math.random() - 0.5) * 0.5
                });
            }
            
            function animateParticles() {
                particles.forEach(particle => {
                    particle.x += particle.vx;
                    particle.y += particle.vy;
                    
                    if (particle.x < 0 || particle.x > window.innerWidth) particle.vx *= -1;
                    if (particle.y < 0 || particle.y > window.innerHeight) particle.vy *= -1;
                    
                    particle.element.style.left = particle.x + 'px';
                    particle.element.style.top = particle.y + 'px';
                });
                
                requestAnimationFrame(animateParticles);
            }
            
            animateParticles();
        }
        
        // Iniciar efecto de partículas
        createParticles();
    </script>
</body>
</html>

<?php
// Cerrar conexión
$conn->close();