<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title> - <?php echo isset($page_title) ? $page_title : 'Soporte Técnico Profesional'; ?></title>
  <meta name="description" content="Servicios de soporte técnico, instalación y mantenimiento de servidores y computadoras.">
  <meta name="keywords" content="Clik & Fix, soporte técnico, mantenimiento, instalación de servidores, computadoras">

  <link href="assets/img/logooficial.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <link href="assets/css/main.css" rel="stylesheet">
  
  
</head>

<body class="index-page">

<div id="loader">
  <div class="spinner"></div>
</div>


<?php
$current_page = basename($_SERVER['PHP_SELF']);
if ($current_page == 'index.php'): 
?>
<section id="colorSlider" class="section p-0">
  <style>
    body { margin: 0; font-family: Arial, sans-serif; }

    #sliderContainer { position: relative; height: 80vh; overflow: hidden; }
    #sliderContainer .slide {
      position: absolute; inset: 0;
      display: flex; align-items: center; justify-content: center;
      font-size: 2rem; font-weight: bold; color: white;
      transition: opacity 0.6s ease;
      opacity: 0;
    }
    #sliderContainer .slide.active { opacity: 1; }

    #sliderContainer .s1 { background: url('assets/img/slider/computer.jpg') center/cover no-repeat; }
    #sliderContainer .s2 { background: url('assets/img/slider/computer1.jpg') center/cover no-repeat; }
    #sliderContainer .s3 { background: url('assets/img/slider/limpia.jpg') center/cover no-repeat; }
    #sliderContainer .s4 { background: url('assets/img/slider/limpia1.jpg') center/cover no-repeat; }

    #sliderContainer button {
      position: absolute; top: 50%; transform: translateY(-50%);
      background: rgba(0,0,0,0.5); border: none; color: white;
      font-size: 2rem; cursor: pointer; padding: 0.5rem 1rem; z-index: 10;
    }
    #prevBtn { left: 10px; }
    #nextBtn { right: 10px; }

    #dots { position: absolute; bottom: 15px; left: 50%; transform: translateX(-50%); z-index: 10; }
    .dot {
      display: inline-block; width: 12px; height: 12px;
      background: rgba(255,255,255,0.5); border-radius: 50%;
      margin: 0 5px; cursor: pointer;
    }
    .dot.active { background: white; }
  </style>

  <div id="sliderContainer">
    <div class="slide s1 active">
      <h1><b><center>Mantenemos tus equipos<br>y servidores funcionando<br>sin interrupciones</center></b></h1>
    </div>
    <div class="slide s2">
      <h1><b><center>Atención remota y<br>presencial con técnicos certificados 24/7</center></b></h1>
    </div>
    <div class="slide s3">
      <h1><b><center>Desde PCs hasta servidores críticos, cuidamos toda<br>tu infraestructura TI.</center></b></h1>
    </div>
    <div class="slide s4">
      <h1><b><center>Seguridad, confianza y<br>soporte siempre disponible.</center></b></h1>
    </div>

    <button id="prevBtn">⟨</button>
    <button id="nextBtn">⟩</button>

    <div id="dots">
      <span data-index="0" class="dot active"></span>
      <span data-index="1" class="dot"></span>
      <span data-index="2" class="dot"></span>
      <span data-index="3" class="dot"></span>
    </div>
  </div>

  <script>
    (function(){
      const slides = document.querySelectorAll('#sliderContainer .slide');
      const dots = document.querySelectorAll('#dots .dot');
      let i = 0;

      function showSlide(n){
        slides[i].classList.remove('active');
        dots[i].classList.remove('active');
        i = (n + slides.length) % slides.length;
        slides[i].classList.add('active');
        dots[i].classList.add('active');
      }

      document.getElementById('prevBtn').onclick = ()=> showSlide(i-1);
      document.getElementById('nextBtn').onclick = ()=> showSlide(i+1);
      dots.forEach((dot, index)=> dot.onclick = ()=> showSlide(index));

      setInterval(()=> showSlide(i+1), 4000);
    })();
  </script>
</section>
<?php endif; ?>

<header id="header" class="header d-flex align-items-center fixed-top">
  <div class="container d-flex align-items-center justify-content-between">
    <a href="index.php" class="logo d-flex align-items-center me-auto me-xl-0">
      <img src="assets/img/imagens.jpeg" class="sitename" style="width:80px; height:80px; object-fit:cover; border-radius:8px; margin-right:10px;" alt="Clik & Fix Logo">
      <h1 style="margin:0; font-size:28px; font-weight:bold;"></h1>
    </a>

    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Inicio</a></li>
        <li class="dropdown">
          <a href="#"><span>Servicios</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
          <ul>
            <li><a href="soporte.php">Soporte de Computadoras</a></li>
            <li><a href="mantenimientos.php">Mantenimiento de Servidores</a></li>
            <li><a href="instalacion_servicios.php">Instalación de Servidores</a></li>
            
          </ul>
        </li>
        <li><a href="index.php#Nosotros">Nosotros</a></li>
        <li><a href="index.php#Contactos">Contactos</a></li>
        <li class="dropdown">
  <a href="#"><span>Idioma</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
  <ul>
    <li><a href="#" class="lang-btn" data-lang="es">Español</a></li>
    <li><a href="#" class="lang-btn" data-lang="en">English</a></li>
  </ul>
</li>
      </ul>
      
      
      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>

    <a class="btn-getstarted" href="index.php#Contactos">Contáctenos</a>
  </div>
</header>