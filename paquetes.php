<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Estructura 0 | Paquetes • Soluciones Web y Soporte TI</title>
<meta name="description" content="Catálogo de paquetes de servicios: Desarrollo web, soporte técnico, mantenimiento y reparación de equipos." />

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">

<style>
/* ===================== PALETA MODERNA DE ESTRUCTURA 0 ===================== */
:root{
  --fondo:#0A0F1F;
  --cards:#131A2B;
  --azul-brillante:#00A8E8; 
  --azul-claro:#5BC0EB;
  --texto:#ffffff;  
  --blanco:#ffffff; 
  --acento:#FF6B6B;  
  --acento-hover:#FF8A8A;
}

/* ===================== BASE ===================== */
hmtl,body{ margin:0; padding:0; }
body{
  font-family:'Inter', sans-serif;
  background:var(--fondo);
  color:var(--texto); /* APLICACIÓN DEL COLOR BLANCO CLARO */
  overflow-x:hidden;
}

/* ===================== NAVBAR ===================== */
.navbar{
  position:sticky; 
  top:0; left:0;
  width:100%;
  padding:18px 0;
  display:flex;
  justify-content:center;
  backdrop-filter:blur(8px);
  background:rgba(19,26,43,0.95); 
  z-index:1000;
  transition:0.4s;
  box-shadow:0 4px 10px rgba(0,0,0,0.3);
}
.navbar ul{
  list-style:none;
  display:flex;
  gap:45px;
  margin:0;
  padding:0;
}
.navbar a{
  color:var(--azul-claro);
  font-weight:700;
  text-transform:uppercase;
  letter-spacing:0.6px;
  transition:0.3s;
  font-size:18px;
  text-decoration:none; 
  display:inline-block; 
}
.navbar a:hover{
  color:var(--acento);
  transform:scale(1.08);
}

/* ===================== HEADER ===================== */
header{
  padding:70px 30px 50px;
  text-align:center;
  background:linear-gradient(135deg, #0A0F1F 0%, #131A2B 100%);
  position:relative;
  overflow:hidden;
}
header h1{
  font-size:42px; 
  margin:0;
  color:var(--blanco); /* APLICACIÓN DEL BLANCO PURO */
  text-shadow:0 0 15px rgba(0,168,232,0.4);
}
header p{
  max-width:600px;
  margin:10px auto 0;
  font-size:18px;
  color:#dfe9f8;
}
.logo-header {
  width: 110px;
  margin-bottom: 15px;
  border-radius:50%;
  box-shadow:0 0 15px rgba(0,168,232,0.5);
}

/* ===================== CONTENEDOR GENERAL ===================== */
.paquetes-container {
  max-width: 1050px;
  margin: 50px auto;
  padding: 0 20px;
}

/* ===================== CATEGORÍAS ===================== */
.categoria {
  font-size: 32px;
  color: var(--azul-claro);
  border-left: 5px solid var(--azul-brillante);
  padding-left: 15px;
  margin: 50px 0 25px;
  font-weight: 700;
  text-transform:uppercase;
  letter-spacing:1px;
}

/* ===================== PAQUETES (TARJETAS) ===================== */
.paquete {
  background: var(--cards);
  padding: 25px;
  border-radius: 14px;
  border-left: 4px solid var(--azul-brillante);
  box-shadow: 0 6px 18px rgba(0,0,0,0.4);
  margin-bottom: 25px;
  transition: 0.3s;
}
.paquete:hover{
  transform:translateY(-6px);
  box-shadow:0 12px 28px rgba(0,168,232,0.35);
}

.paquete h3 {
  color: var(--azul-brillante);
  font-size: 24px;
  margin: 0;
  margin-bottom: 5px;
}

.precio {
  margin: 8px 0 15px;
  font-size: 19px;
  color: var(--acento); 
  font-weight:600;
}

.paquete ul {
  list-style: none;
  padding: 0;
  margin: 0;
}
.paquete ul li {
  margin-bottom: 8px;
  color: var(--texto); /* APLICACIÓN DEL COLOR BLANCO CLARO */
  position: relative;
  padding-left: 25px;
  font-size:17px;
}
.paquete ul li::before {
  content: '✓'; 
  color: var(--azul-claro);
  font-weight: 800;
  position: absolute;
  left: 0;
  top: 0;
}
</style>
</head>

<body>

<nav class="navbar">
  <ul>
    <li><a href="index.php">Inicio</a></li>
    <li><a href="paquetes.php">Paquetes</a></li>
    <li><a href="formulario.php">contactanos</a></li>
  </ul>
</nav>


<header>
  <img src="RUTA_DE_TU_LOGO_AQUI" class="logo-header" alt="Logo Estructura Cero">

  <h1>Paquetes Profesionales</h1>
  <p>Servicios completos, precios claros y resultados garantizados.</p>
</header>

<div class="paquetes-container">

  <div class="categoria">Paquetes de Desarrollo Web</div>

  <div class="paquete">
    <h3>Landing Page – Básico</h3>
    <div class="precio">$1,000 – $2,500 MXN</div>
    <ul>
      <li>Página única profesional</li>
      <li>Diseño responsivo</li>
      <li>Botón de WhatsApp</li>
      <li>Optimización básica</li>
      <li>Seguridad SSL</li>
    </ul>
  </div>

  <div class="paquete">
    <h3>Web Emprendedor – Completa</h3>
    <div class="precio">$3,500 – $6,500 MXN</div>
    <ul>
      <li>3 a 5 secciones</li>
      <li>Portafolio o galería</li>
      <li>Formulario profesional</li>
      <li>SEO básico</li>
      <li>Integración redes sociales</li>
    </ul>
  </div>

  <div class="paquete">
    <h3>Premium – Web Avanzada</h3>
    <div class="precio">$8,000 – $12,000 MXN</div>
    <ul>
      <li>6–12 secciones premium</li>
      <li>Animaciones avanzadas</li>
      <li>Blog administrable</li>
      <li>Chat directo</li>
      <li>SEO avanzado</li>
    </ul>
  </div>


  <div class="categoria">Paquetes de Soporte Técnico y Mantenimiento</div>

  <div class="paquete">
    <h3>Mantenimiento Básico</h3>
    <div class="precio">$150 – $250 MXN</div>
    <ul>
      <li>Limpieza de software</li>
      <li>Optimización ligera</li>
      <li>Eliminación de basura</li>
    </ul>
  </div>

  <div class="paquete">
    <h3>Mantenimiento Completo</h3>
    <div class="precio">$300 – $450 MXN</div>
    <ul>
      <li>Limpieza profunda</li>
      <li>Optimización avanzada</li>
      <li>Eliminación de malware</li>
      <li>Revisión completa</li>
    </ul>
  </div>

  <div class="paquete">
    <h3>Formateo Profesional</h3>
    <div class="precio">$350 – $500 MXN</div>
    <ul>
      <li>Instalación limpia de Windows</li>
      <li>Drivers y Office</li>
      <li>Programas esenciales</li>
      <li>Optimización completa</li>
    </ul>
  </div>

  <div class="paquete">
    <h3>Reparación General</h3>
    <div class="precio">$500 – $1,200 MXN</div>
    <ul>
      <li>Solución de fallas</li>
      <li>Problemas de arranque</li>
      <li>Problemas de rendimiento</li>
      <li>Revisión física básica</li>
    </ul>
  </div>


  <div class="categoria">Paquetes de Seguridad y Recuperación de Datos</div>

  <div class="paquete">
    <h3>Seguridad Esencial</h3>
    <div class="precio">$250 – $400 MXN</div>
    <ul>
      <li>Antivirus profesional</li>
      <li>Limpieza de virus</li>
      <li>Protección de red</li>
    </ul>
    </div>

  <div class="paquete">
    <h3>Hardening Avanzado</h3>
    <div class="precio">$600 – $1,200 MXN</div>
    <ul>
      <li>Blindaje del sistema</li>
      <li>Auditoría de seguridad</li>
      <li>Eliminación de vulnerabilidades</li>
    </ul>
  </div>

  <div class="paquete">
    <h3>Recuperación Básica</h3>
    <div class="precio">$250 – $600 MXN</div>
    <ul>
      <li>Archivos recientemente eliminados</li>
    </ul>
  </div>

  <div class="paquete">
    <h3>Recuperación Avanzada</h3>
    <div class="precio">$1,000 – $2,500 MXN</div>
    <ul>
      <li>USB / discos dañados</li>
      <li>Archivos eliminados hace tiempo</li>
    </ul>
  </div>


  <div class="categoria">Paquetes de Instalación de Software</div>

  <div class="paquete">
    <h3>Instalación de Software</h3>
    <div class="precio">$50 – $120 por programa</div>
    <ul>
      <li>Drivers</li>
      <li>Navegadores</li>
      <li>Office</li>
      <li>Programas esenciales</li>
    </ul>
  </div>

  <div class="paquete">
    <h3>Instalación Completa</h3>
    <div class="precio">$300 – $500 MXN</div>
    <ul>
      <li>Office completo</li>
      <li>Navegadores</li>
      <li>Utilidades Pro</li>
      <li>Configuración personalizada</li>
    </ul>
  </div>

</div>
</body>
</html>