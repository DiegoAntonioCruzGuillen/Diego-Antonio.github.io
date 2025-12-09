<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto PHP - Contáctanos</title>

    <style>
        /* Definición de la paleta de colores CSS */
        :root {
            --fondo: #0A0F1F;
            --cards: #131A2B;
            --azul-brillante: #00A8E8;
            --azul-claro: #5BC0EB;
            --texto: #ffffff;
            --acento: #FF6B6B;
            --acento-hover: #FF8A8A;
        }

        body {
            margin: 0;
            font-family: 'Calibri', sans-serif;
            background: linear-gradient(135deg, var(--fondo), var(--cards));
            background-size: 300% 300%;
            animation: moverFondo 15s infinite alternate;
            color: var(--texto);
        }

        @keyframes moverFondo {
            0% { background-position: left bottom; }
            100% { background-position: right top; }
        }

        /* NAVBAR (Mantenido) */
        .navbar {
            background: rgba(19, 26, 43, 0.85);
            padding: 15px 0;
            backdrop-filter: blur(8px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar ul {
            list-style: none;
            text-align: center;
            margin: 0;
            padding: 0;
        }
        .navbar ul li {
            display: inline-block;
            margin: 0 25px;
        }
        .navbar ul li a {
            color: var(--azul-claro);
            text-decoration: none;
            font-size: 20px;
            font-weight: bold;
            transition: 0.3s;
        }
        .navbar ul li a:hover {
            color: var(--azul-brillante);
            text-shadow: 0 0 10px var(--azul-brillante);
        }

        /* CONTENEDOR (Mantenido) */
        .contenedor {
            max-width: 650px;
            margin: 70px auto;
            padding: 40px;
            background: var(--cards);
            border-radius: 20px;
            box-shadow: 0 0 25px rgba(0, 168, 232, 0.3);
            backdrop-filter: blur(4px);
            animation: pop 0.7s ease-out;
            border: 1px solid rgba(0, 168, 232, 0.2);
        }
        @keyframes pop {
            from { transform: translateY(20px) scale(0.95); opacity: 0; }
            to { transform: translateY(0) scale(1); opacity: 1; }
        }

        h2 { 
            color: var(--texto);
            font-size: 30px;
            text-align: center;
            text-shadow: 0 0 8px var(--azul-brillante);
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 18px;
            color: var(--azul-claro);
        }

        input[type="text"], textarea {
            width: calc(100% - 24px);
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 10px;
            border: 2px solid var(--azul-claro);
            background: rgba(255, 255, 255, 0.05);
            color: var(--texto);
            font-size: 17px;
            outline: none;
            transition: 0.3s;
        }

        input[type="text"]:focus, textarea:focus {
            box-shadow: 0 0 15px var(--azul-brillante);
            border-color: var(--azul-brillante);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        input[type="submit"] {
            display: block;
            width: 100%;
            margin-top: 20px;
            padding: 15px;
            background: var(--acento);
            border: none;
            font-size: 20px;
            color: var(--texto);
            font-weight: bold;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.4);
            letter-spacing: 1px;
        }

        input[type="submit"]:hover {
            background: var(--acento-hover);
            box-shadow: 0 4px 20px var(--acento-hover);
            transform: translateY(-2px);
        }

        /* --- REDES SOCIALES MEJORADAS --- */
        .redes {
            margin-top: 80px;
            margin-bottom: 80px; /* Más espacio abajo */
            text-align: center;
        }
        .redes h3 {
            font-size: 32px; /* Un poco más grande */
            color: var(--azul-brillante);
            text-shadow: 0 0 12px var(--azul-brillante);
            margin-bottom: 40px;
        }

        .icons-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr); /* 4 iconos en una fila */
            gap: 25px; /* Menos gap para que quepan */
            max-width: 700px; /* Más ancho para la cuadrícula */
            margin: 0 auto;
            padding: 30px;
            background: var(--cards);
            border-radius: 25px; /* Bordes más redondeados */
            /* Efecto Neumorfismo Inverso para la caja */
            box-shadow: 
                -8px -8px 20px rgba(255, 255, 255, 0.05), /* Sombra clara arriba/izquierda */
                8px 8px 20px rgba(0, 0, 0, 0.6); /* Sombra oscura abajo/derecha */
        }

        .icon-container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            height: 100%;
        }

        .icons-grid img {
            width: 100%; 
            max-width: 100px; /* Iconos más pequeños pero más interactivos */
            height: auto;
            border-radius: 50%; /* Iconos circulares */
            filter: grayscale(100%) brightness(0.7); /* Desaturado inicial y oscuro */
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); /* Springy transition */
            cursor: pointer;
            /* Sombra suave */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5); 
        }

        .icons-grid img:hover {
            filter: grayscale(0%) brightness(1); /* Saturación y brillo completos */
            transform: scale(1.15) rotate(3deg); /* Escala y rotación para destacar */
            /* Sombra brillante usando azul y acento */
            box-shadow: 
                0 0 5px var(--azul-brillante),
                0 0 20px var(--acento);
            border: 3px solid var(--azul-brillante); /* Borde que aparece al hacer hover */
        }
    </style>
</head>

<body>

<nav class="navbar">
    <ul>
        <li><a href="index.php">Inicio</a></li>
        <li><a href="paquetes.php">Paquetes</a></li>
        <li><a href="formulario.php">Contáctanos</a></li>
    </ul>
</nav>

<div class="contenedor">
    <h2>Cuéntanos un poco sobre ti y dinos qué tipo de servicios te gustaría recibir. Nuestro objetivo es ofrecerte soluciones que realmente te ayuden y se adapten a tus necesidades. ✨</h2>

    <form action="agregar.php" method="post">
        <label for="autor">Tu Nombre:</label>
        <input name="autor" id="autor" type="text" placeholder="Introduce tu nombre" required>

        <label for="comentario">Tu Comentario:</label>
        <textarea name="comentario" id="comentario" rows="7" placeholder="Escribe tu comentario aquí..." required></textarea>

        <input value="Enviar Comentario" type="submit">
    </form>
</div>

<div class="redes">
    <h3>Sígueme en mis Redes 🌐</h3>

    <div class="icons-grid">
        <div class="icon-container">
            <a href="https://www.facebook.com/profile.php?id=61584508778105" target="_blank">
                <img src="https://z-m-static.xx.fbcdn.net/rsrc.php/v4/yD/r/5D8s-GsHJlJ.png" alt="Facebook">
            </a>
        </div>
        <div class="icon-container">
            <a href="https://www.instagram.com/ingeniero_diego_antonio?igsh=NXJzbmgwZWN6OXFu" target="_blank">
                <img src="https://upload.wikimedia.org/wikipedia/commons/a/a5/Instagram_icon.png" alt="Instagram">
            </a>
        </div>
        <div class="icon-container">
            <a href="https://www.tiktok.com/@ingeniero.diego.a?_r=1&_t=ZS-9242UOZPAvs" target="_blank">
                <img src="https://img.freepik.com/vector-premium/icono-falla-tik-tok-redes-sociales-icono-tik-tok-vinnitsa-ucrania-22-02-febrero-2023_250246-536.jpg?semt=ais_se_enriched&w=740&q=80" alt="TikTok">
            </a>
        </div>
        <div class="icon-container">
            <a href="https://twitter.com/" target="_blank">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/cc/X_icon.svg/1024px-X_icon.svg.png" alt="X">
            </a>
        </div>
    </div>
</div>
</div>

</body>
</html>