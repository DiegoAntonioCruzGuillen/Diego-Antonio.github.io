<!-- Nuevo index con la paleta modernizada y el diseño mejorado -->
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Estructura 010 • Soluciones Web y Soporte TI</title>
<meta name="description" content="Estructura 0: Desarrollo web profesional, soporte técnico, mantenimiento, reparación, optimización e instalación de software." />

<!-- Fuente moderna -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
<style>
/* ===================== PALETA NUEVA ===================== */
:root{
  --fondo:#0A0F1F;
  --cards:#131A2B;
  --azul-brillante:#00A8E8;
  --azul-claro:#5BC0EB;
  --texto:#D9E6F2;
  --blanco:#ffffff;
  --acento:#FF6B6B;
  --acento-hover:#FF8A8A;
}

/* ===================== BASE ===================== */
hmtl,body{ margin:0; padding:0; }
body{
  font-family:'Inter', sans-serif;
  background:var(--fondo);
  color:var(--texto);
  overflow-x:hidden;
}

/* ===================== NAVBAR ===================== */
.navbar{
  position:fixed;
  top:0; left:0;
  width:100%;
  padding:18px 0;
  display:flex;
  justify-content:center;
  backdrop-filter:blur(8px);
  background:rgba(19,26,43,0.85);
  z-index:1000;
  transition:0.4s;
}
.navbar.scrolled{
  background:rgba(0,168,232,0.12);
  box-shadow:0 4px 22px rgba(0,168,232,0.3);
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
}
.navbar a:hover{
  color:var(--acento);
  transform:scale(1.08);
}

/* ===================== LOGO SUPERIOR ===================== */



/* ===================== HEADER ===================== */
header{
  padding:120px 20px 80px;
  text-align:center;
  background:linear-gradient(135deg, #0A0F1F 0%, #131A2B 100%);
  position:relative;
  overflow:hidden;
}
header h1{
  font-size:58px;
  margin:0;
  color:var(--blanco);
  text-shadow:0 0 15px rgba(0,168,232,0.4);
}
header p{
  max-width:580px;
  margin:auto;
  font-size:20px;
  color:#dfe9f8;
}
.btn{
  display:inline-block;
  margin-top:18px;
  padding:14px 32px;
  background:var(--acento);
  color:var(--blanco);
  font-weight:700;
  border-radius:10px;
  transition:0.3s;
}
.btn:hover{
  background:var(--acento-hover);
  transform:scale(1.05);
}

/* Animación / Ilustración */
.header-anim{ margin-top:25px; }
.anim-img{
  width:290px;
  border-radius:14px;
  box-shadow:0 0 22px rgba(0,168,232,0.35);
}

/* ===================== SECCIONES ===================== */
section{
  max-width:1050px;
  margin:auto;
  padding:70px 20px;
  opacity:0;
  transform:translateY(35px);
  transition:1s;
}
section.visible{
  opacity:1;
  transform:translateY(0);
}
h2{
  text-align:center;
  color:var(--blanco);
  font-size:38px;
  margin-bottom:12px;
}
p{ font-size:18px; line-height:1.6; }

/* ===================== TARJETAS ===================== */
.grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
  gap:30px;
  margin-top:35px;
}
.card{
  background:var(--cards);
  padding:25px;
  border-radius:14px;
  border-left:4px solid var(--azul-brillante);
  box-shadow:0 6px 18px rgba(0,0,0,0.4);
  transition:0.3s;
}
.card:hover{
  transform:translateY(-6px) scale(1.03);
  box-shadow:0 12px 28px rgba(0,168,232,0.35);
}
.card h3{
  color:var(--azul-claro);
  font-size:22px;
  margin-top:0;
}

/* ===================== VIDEO ===================== */
.video{
  margin-top:25px;
  border-radius:16px;
  overflow:hidden;
  box-shadow:0 0 18px rgba(0,168,232,0.25);
}

/* ===================== FOOTER ===================== */
footer{
  background:#080C18;
  padding:40px 20px;
  text-align:center;
  color:var(--texto);
  margin-top:40px;
}
</style>

<script>
window.addEventListener('scroll',()=>{
  document.querySelector('.navbar').classList.toggle('scrolled',window.scrollY>50);
});
</script>

</head>
<body>

<!-- LOGO -->


<!-- NAV -->
<nav class="navbar">
  <ul>
    <li><a href="index.php">Inicio</a></li>

    <li><a href="paquetes.php">Paquetes</a></li>
       <li><a href="formulario.php">contactanos</a></li>
  </ul>
</nav>

<!-- HEADER -->
<header>
  <h1>Estructura 0</h1>
  <p>Soluciones digitales, soporte técnico y desarrollo web profesional a tu medida.</p>
  <a href="#servicios" class="btn">Comenzar ahora</a>

  <div class="header-anim">
<img src="LOGO.png" class="anim-img">
  </div>
</header>

<main>
<section id="presentacion">
  <h2>¿Quién soy?</h2>
  <p>Soy el <b>Ingeniero Diego Antonio</b>, creador de <b>Estructura 0</b> y egresado del <b>ITTLA</b> del <b>Tecnológico Nacional de México</b>. Mi enfoque es crear soluciones digitales efectivas, sitios web modernos y soporte técnico integral.</p>
</section>

<section id="servicios">
  <h2>Servicios</h2>

  <div class="grid">
    <div class="card">
      <h3>Desarrollo Web Profesional</h3>
      <p>Diseños modernos, rápidos y totalmente adaptados.</p>
    </div>

    <div class="card">
      <h3>Soporte Técnico</h3>
      <p>Asistencia remota y presencial, diagnósticos y formateos.</p>
    </div>

    <div class="card">
      <h3>Mantenimiento y Reparación</h3>
      <p>Limpieza profunda, cambio de piezas y optimización.</p>
    </div>

    <div class="card">
      <h3>Instalación de Software</h3>
      <p>Windows, Office, software profesional y más.</p>
    </div>

    <div class="card">
      <h3>Optimización</h3>
      <p>Mejora de rendimiento, limpieza interna y ajustes.</p>
    </div>

    <div class="card">
      <h3>Recuperación de Datos</h3>
      <p>Archivos borrados o inaccesibles.</p>
    </div>
  </div>
</section>

<section id="videopresentacion">
  <h2>Conóceme en 1 minuto</h2>
  <p>Te cuento quién soy y qué hago en este breve video.</p>

  <div class="video">
    <iframe width="560" height="315" src="https://www.youtube.com/embed/xKx15C7BDyA" frameborder="0" allowfullscreen></iframe>
  </div>
</section>
</main>

<footer>
  <p>© 2025 Estructura 010 • Ingeniería & Soluciones Tecnológicas</p>
</footer>

<script>
const sections=document.querySelectorAll('section');
const observer=new IntersectionObserver(entries=>{
  entries.forEach(entry=>{
    if(entry.isIntersecting){ entry.target.classList.add('visible'); }
  });
},{threshold:0.2});
sections.forEach(sec=>observer.observe(sec));
</script>

</body>
</html>
