<html>
<head>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<style>
    body {
        background: #ffffff;
        font-family: Calibri, sans-serif;
    }

    /* Fondo oscuro transparente */
    .overlay {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.4);
        display: flex;
        justify-content: center;
        align-items: center;
        animation: fadein 0.4s ease-out forwards;
    }

    @keyframes fadein {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* Ventanita */
    .popup {
        background: #fff;
        width: 450px;
        padding: 30px;
        border-radius: 20px;
        text-align: center;
        position: relative;
        box-shadow: 0 0 25px rgba(255, 0, 150, 0.5);
        animation: pop 0.4s ease-out;
    }

    @keyframes pop {
        0% { transform: scale(0.5); }
        80% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    /* Chispitas */
    .spark {
        position: absolute;
        width: 40px;
        height: 40px;
        background-size: contain;
        animation: sparkle 1s infinite linear;
        opacity: 0.8;
    }

    @keyframes sparkle {
        0% { transform: scale(1) rotate(0deg); }
        50% { transform: scale(1.3) rotate(180deg); }
        100% { transform: scale(1) rotate(360deg); }
    }

    .spark1 { top: -20px; left: -20px; }
    .spark2 { top: -20px; right: -20px; }
    .spark3 { bottom: -20px; left: -20px; }
    .spark4 { bottom: -20px; right: -20px; }

    .gif {
        width: 120px;
        margin-bottom: 10px;
    }

    a.boton {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 20px;
        background: #ff0099;
        color: #fff;
        font-weight: bold;
        border-radius: 10px;
        text-decoration: none;
        transition: 0.2s;
    }
    a.boton:hover {
        background: #d3007f;
        transform: scale(1.05);
    }
</style>

</head>
<body>

<?php
$autor = $_POST["autor"];
$comentario = $_POST["comentario"];
$fecha = date('Y-m-d H:i:s');

$cons_usuario = "root";
$cons_contra = "";
$cons_base_datos = "Estructura0";
$cons_equipo = "localhost";

$obj_conexion = mysqli_connect($cons_equipo, $cons_usuario, $cons_contra, $cons_base_datos);

if (!$obj_conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

$sql = "INSERT INTO mitablaeo (autor, comentario, fecha) 
        VALUES ('$autor', '$comentario', '$fecha')";

if (mysqli_query($obj_conexion, $sql)) {
    $mensaje = "Nuevo registro creado exitosamente";
} else {
    $mensaje = "Error: " . mysqli_error($obj_conexion);
}

mysqli_close($obj_conexion);
?>

<!-- Ventanita emergente -->
<div class="overlay">
    <div class="popup">

        <!-- Chispitas GIF -->
        <img class="spark spark1" src="https://i.gifer.com/7VE.gif">
        <img class="spark spark2" src="https://i.gifer.com/7VE.gif">
        <img class="spark spark3" src="https://i.gifer.com/7VE.gif">
        <img class="spark spark4" src="https://i.gifer.com/7VE.gif">

        <!-- GIF chusco -->
        <img class="gif" src="https://i.gifer.com/1amw.gif">

        <h2 style="color:#ff0099;">¡COMENTARIO ENVIADO!</h2>

        <p><?php echo $mensaje; ?></p>

        <p><b><?php echo $autor; ?></b>, gracias por tu comentario 🎉</p>

        <a class="boton" href="index.php">Regresar</a>
    </div>
</div>

</body>
</html>
