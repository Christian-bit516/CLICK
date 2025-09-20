<?php
$page_title = "Inicio - Soporte Técnico Profesional"; // Este título se manejaría en el JS o en el header.php si también se internacionaliza
include 'includes/header.php';
?>

<main class="main">

  <section id="hero" class="hero section">
    <div class="container">
      <div class="hero-wrapper">
        <div class="hero-main-content text-center">
          <h1 class="hero-title" data-aos="zoom-in" data-aos-delay="200">
            Click & Fix<br>
            <span class="typed" data-typed-items="Eficientes,Innovadores,Creativos"></span>
          </h1>

          <p class="hero-description" data-aos="fade-up" data-aos-delay="300" data-i18n="hero.description">
            Brindamos soluciones rápidas y seguras en mantenimiento, reparación y administración de equipos y
            servidores. Nos enfocamos en garantizar la continuidad y seguridad tecnológica de tu negocio.
          </p>

          <div class="hero-actions" data-aos="fade-up" data-aos-delay="400">
            <a href="#Contactos" class="action-btn primary">
              <span data-i18n="hero.request_support_button">Solicitar Soporte</span>
              <i class="bi bi-arrow-right"></i>
            </a>
          </div>

          <div class="hero-image-showcase" data-aos="fade-up" data-aos-delay="500">
            <div class="image-wrapper">
              <img src="assets/img/slider/img1.jpg" class="img-fluid" alt="Strategic Overview">
              <div class="floating-card card-1" data-aos="fade-right" data-aos-delay="600">
                <div class="card-content">
                  <div class="card-icon">
                    <i class="bi bi-graph-up-arrow"></i>
                  </div>
                  <div class="card-info">
                    <h4><span data-purecounter-start="0" data-purecounter-end="89" class="purecounter"></span>%</h4>
                    <p data-i18n="hero.success_benchmark">Success Benchmark</p>
                  </div>
                </div>
              </div>
              <div class="floating-card card-2" data-aos="fade-left" data-aos-delay="700">
                <div class="card-content">
                  <div class="card-icon">
                    <i class="bi bi-people"></i>
                  </div>
                  <div class="card-info">
                    <h4><span data-purecounter-start="0" data-purecounter-end="500" class="purecounter"></span>+</h4>
                    <p data-i18n="hero.satisfied_clients">Satisfied Clients</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <section id="Nosotros" class="about section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row align-items-center justify-content-between g-lg-5">
        <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
          <div class="image-wrapper">
            <img src="assets/img/about/about-portrait-7.webp" class="img-fluid rounded" alt="About Us Image">
          </div>
        </div>

        <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
          <div class="content">
            <h2 class="mb-4" data-i18n="about.title">Nosotros</h2>
            <h5 class="mb-4" data-i18n="about.subtitle">¿Quiénes Somos?</h5>

            <p data-i18n="about.description">Somos un equipo especializado en soporte técnico de computadoras, servidores y redes. Nuestro objetivo es garantizar que tu infraestructura tecnológica funcione de manera segura, estable y sin interrupciones, brindando soluciones confiables tanto a empresas como a usuarios particulares</p>

            <div class="features-list mt-5" data-aos="fade-up" data-aos-delay="400">
              <div class="row g-4">
                <div class="col-md-6">
                  <div class="feature-item">
                    <i class="bi bi-award"></i>
                    <h5 data-i18n="about.feature1_title">Confiabilidad</h5>
                    <p data-i18n="about.feature1_description">Soporte confiable y seguro para tus sistemas.</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="feature-item">
                    <i class="bi bi-lightbulb"></i>
                    <h5 data-i18n="about.feature2_title">Seguridad</h5>
                    <p data-i18n="about.feature2_description">Compromiso con la seguridad y continuidad de tu negocio.</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="feature-item">
                    <i class="bi bi-people"></i>
                    <h5 data-i18n="about.feature3_title">Professionalismo</h5>
                    <p data-i18n="about.feature3_description">Técnicos certificados y en constante actualización.</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="feature-item">
                    <i class="bi bi-graph-up-arrow"></i>
                    <h5 data-i18n="about.feature4_title">Atención Personalizada</h5>
                    <p data-i18n="about.feature4_description">Atención personalizada y soporte remoto 24/7.</p>
                  </div>
                </div>
              </div>
            </div>

            <div class="mt-5" data-aos="fade-up" data-aos-delay="600">
              <a href="#Servicios" class="btn btn-primary me-3" data-i18n="about.view_more_button">Ver mas</a>
              <a href="#Contactos" class="btn btn-outline-primary" data-i18n="about.contact_us_button">Contactanos</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <section id="Caracteristicas" class="features section">

    <div class="container section-title" data-aos="fade-up">
      <h2 data-i18n="features.title">Caracteristicas</h2>
      <p data-i18n="features.description">Brindamos soporte técnico rápido y confiable, disponible 24/7. Nuestro equipo de técnicos certificados garantiza <br>la seguridad de tus sistemas y ofrece soluciones personalizadas para mantener la continuidad de tu negocio.</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row align-items-center mb-5">
        <div class="col-lg-6" data-aos="fade-right" data-aos-delay="150">
          <div class="intro-content">
            <h2 data-i18n="features.why_choose_us_title">¿Por qué elegirnos?</h2>
            <p data-i18n="features.why_choose_us_description">Brindamos soluciones confiables y rápidas en soporte técnico, servidores y redes. Nuestro objetivo es asegurar la continuidad de tus sistemas con atención personalizada.</p>
            <div class="feature-stats">
              <div class="stat-item">
                <span class="stat-number" data-i18n="features.stat1_number">Certificados</span>
                <span class="stat-label" data-i18n="features.stat1_label">en hardware y servidores</span>
              </div>
              <div class="stat-item">
                <span class="stat-number" data-i18n="features.stat2_number">99.9%</span>
                <span class="stat-label" data-i18n="features.stat2_label">Disponibilidad garantizada en servidores</span>
              </div>
              <div class="stat-item">
                <span class="stat-number" data-i18n="features.stat3_number">24/7</span>
                <span class="stat-label" data-i18n="features.stat3_label">Soporte técnico a toda hora</span>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
          <div class="intro-image">
            <img src="assets/img/slider/img.jpg" alt="Features" class="img-fluid">
          </div>
        </div>
      </div>

      <div class="features-grid">
        <div class="feature-item" data-aos="flip-up" data-aos-delay="250">
          <div class="feature-number">01</div>
          <div class="feature-content">
            <div class="feature-icon">
              <i class="bi bi-lightning-charge"></i>
            </div>
            <h4 data-i18n="features.item1_title">Soporte técnico rápido y eficiente</h4>
            <p data-i18n="features.item1_description">Brindamos soluciones inmediatas para garantizar el rendimiento óptimo de tus computadoras y servidores..</p>
            <div class="feature-tags">
              <span class="tag" data-i18n="features.item1_tag1">Velocidad</span>
              <span class="tag" data-i18n="features.item1_tag2">Optimización de sistemas</span>
            </div>
          </div>
        </div>

        <div class="feature-item" data-aos="flip-up" data-aos-delay="300">
          <div class="feature-number">02</div>
          <div class="feature-content">
            <div class="feature-icon">
              <i class="bi bi-shield-check"></i>
            </div>
            <h4 data-i18n="features.item2_title">Seguridad informática</h4>
            <p data-i18n="features.item2_description">Protegemos tus computadoras contra virus, malware y pérdida de datos con soluciones confiables.</p>
            <div class="feature-tags">
              <span class="tag" data-i18n="features.item2_tag1">Seguro</span>
              <span class="tag" data-i18n="features.item2_tag2">Protegido</span>
            </div>
          </div>
        </div>

        <div class="feature-item" data-aos="flip-up" data-aos-delay="350">
          <div class="feature-number">03</div>
          <div class="feature-content">
            <div class="feature-icon">
              <i class="bi bi-people-fill"></i>
            </div>
            <h4 data-i18n="features.item3_title">Atención personalizada</h4>
            <p data-i18n="features.item3_description">Ofrecemos soporte remoto y presencial adaptado a las necesidades de cada usuario o empresa.</p>
            <div class="feature-tags">
              <span class="tag" data-i18n="features.item3_tag1">Soporte humano</span>
              <span class="tag" data-i18n="features.item3_tag2">Disponibilidad</span>
            </div>
          </div>
        </div>

        <div class="feature-item" data-aos="flip-up" data-aos-delay="400">
          <div class="feature-number">04</div>
          <div class="feature-content">
            <div class="feature-icon">
              <i class="bi bi-graph-up-arrow"></i>
            </div>
            <h4 data-i18n="features.item4_title">Diagnóstico avanzado</h4>
            <p data-i18n="features.item4_description">Detectamos y resolvemos problemas de hardware y software con rapidez y precisión.</p>
            <div class="feature-tags">
              <span class="tag" data-i18n="features.item4_tag1">Revisión</span>
              <span class="tag" data-i18n="features.item4_tag2">Análisis</span>
            </div>
          </div>
        </div>

        <div class="feature-item" data-aos="flip-up" data-aos-delay="450">
          <div class="feature-number">05</div>
          <div class="feature-content">
            <div class="feature-icon">
              <i class="bi bi-gear-fill"></i>
            </div>
            <h4 data-i18n="features.item5_title">Mantenimiento inteligente</h4>
            <p data-i18n="features.item5_description">Implementamos rutinas de mantenimiento que prolongan la vida útil de tus computadoras.</p>
            <div class="feature-tags">
              <span class="tag" data-i18n="features.item5_tag1">Cuidado</span>
              <span class="tag" data-i18n="features.item5_tag2">Prevención</span>
            </div>
          </div>
        </div>

        <div class="feature-item" data-aos="flip-up" data-aos-delay="500">
          <div class="feature-number">06</div>
          <div class="feature-content">
            <div class="feature-icon">
              <i class="bi bi-cloud-arrow-up"></i>
            </div>
            <h4 data-i18n="features.item6_title">Conectividad segura</h4>
            <p data-i18n="features.item6_description">Instalamos y optimizamos redes para garantizar un acceso rápido, seguro y estable.</p>
            <div class="feature-tags">
              <span class="tag" data-i18n="features.item6_tag1">Redes</span>
              <span class="tag" data-i18n="features.item6_tag2">Escalabilidad</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <section id="Servicios" class="services section">
    <div class="container section-title" data-aos="fade-up">
      <h2 data-i18n="services.title">Servicios</h2>
      <p data-i18n="services.description">Brindamos soluciones completas en soporte técnico para computadoras, servidores y redes, garantizando seguridad, continuidad y atención inmediata para tu negocio.</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <div class="intro-content" data-aos="fade-right" data-aos-delay="100">
            <div class="section-badge mb-3" data-aos="zoom-in" data-aos-delay="50">
              <i class="bi bi-star-fill"></i>
              <span data-i18n="services.badge">LO QUE HACEMOS</span>
            </div>
            <h2 class="section-heading mb-4" data-i18n="services.heading">Soporte Técnico Confiable para tu Tecnología</h2>
            <p class="section-description mb-4" data-i18n="services.intro_description">Brindamos mantenimiento, reparación y soluciones informáticas que aseguran el rendimiento de tus computadoras, servidores y redes. Nuestro equipo especializado ofrece atención rápida y personalizada para que tu negocio nunca se detenga.</p>
            <a href="mantenimientos.php" class="cta-button" data-aos="fade-right" data-aos-delay="200" data-i18n="services.cta_button">Conoce nuestros servicios</a>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="hero-visual" data-aos="fade-left" data-aos-delay="150">
            <img src="assets/img/services/services-1.webp" alt="Services" class="img-fluid">
          </div>
        </div>
      </div>

      <div class="services-grid mt-5">
        <div class="row g-4">
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="service-card">
              <div class="card-number">
                <span>01</span>
              </div>
              <div class="card-content">
                <h5 class="service-title">
                  <a href="mantenimientos.php" data-i18n="services.item1_title">Mantenimiento de Computadoras</a>
                </h5>
                <p class="service-description" data-i18n="services.item1_description">Reparación, optimización y soporte preventivo para asegurar el rendimiento continuo de tus equipos.</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="service-card">
              <div class="card-number">
                <span>02</span>
              </div>
              <div class="card-content">
                <h5 class="service-title">
                  <a href="instalacion_servicios.php" data-i18n="services.item2_title">Administración de Servidores</a>
                </h5>
                <p class="service-description" data-i18n="services.item2_description">Instalación, configuración y monitoreo de servidores para garantizar estabilidad y seguridad.</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-card">
              <div class="card-number">
                <span>03</span>
              </div>
              <div class="card-content">
                <h5 class="service-title">
                  <a href="soporte.php" data-i18n="services.item3_title">Seguridad Informática</a>
                </h5>
                <p class="service-description" data-i18n="services.item3_description">Protección contra virus, malware y amenazas cibernéticas que puedan comprometer tus datos.</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="service-card">
              <div class="card-number">
                <span>04</span>
              </div>
              <div class="card-content">
                <h5 class="service-title">
                  <a href="soporte.php" data-i18n="services.item4_title">Soporte Remoto y Presencial</a>
                </h5>
                <p class="service-description" data-i18n="services.item4_description">Asistencia inmediata a distancia o en sitio, según lo que tu negocio necesite.</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="service-card">
              <div class="card-number">
                <span>05</span>
              </div>
              <div class="card-content">
                <h5 class="service-title">
                  <a href="contacto.php" data-i18n="services.item5_title">Respaldo y Recuperación de Datos</a>
                </h5>
                <p class="service-description" data-i18n="services.item5_description">Soluciones de backup seguras y restauración confiable para proteger la información crítica.</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-card">
              <div class="card-number">
                <span>06</span>
              </div>
              <div class="card-content">
                <h5 class="service-title">
                  <a href="instalacion_servicios.php" data-i18n="services.item6_title">Instalación y Soporte de Redes</a>
                </h5>
                <p class="service-description" data-i18n="services.item6_description">Configuración de redes seguras y estables para mejorar la conectividad y el trabajo en equipo.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <section id="faq" class="faq section">
    <div class="container section-title" data-aos="fade-up">
      <h2 data-i18n="faq.title">Preguntas Frecuentes</h2>
      <p data-i18n="faq.description">Encuentra respuestas a las preguntas más comunes sobre nuestros servicios y productos.</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="faq-list">
            <div class="faq-item faq-active" data-aos="fade-up" data-aos-delay="100">
              <h3 data-i18n="faq.q1_title">¿Ofrecen soporte a domicilio o solo remoto?</h3>
              <div class="faq-content">
                <p data-i18n="faq.q1_answer">Ofrecemos ambos servicios: soporte remoto inmediato y soporte presencial cuando sea necesario.</p>
              </div>
              <i class="bi bi-plus faq-toggle"></i>
            </div>

            <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
              <h3 data-i18n="faq.q2_title">¿Atienden solo a empresas o también a usuarios particulares?</h3>
              <div class="faq-content">
                <p data-i18n="faq.q2_answer">Ofrecemos soluciones tanto para empresas como para usuarios individuales.</p>
              </div>
              <i class="bi bi-plus faq-toggle"></i>
            </div>

            <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
              <h3 data-i18n="faq.q3_title">¿Qué tipo de problemas de computadora solucionan?</h3>
              <div class="faq-content">
                <p data-i18n="faq.q3_answer">Realizamos diagnósticos, reparación de hardware, eliminación de virus, recuperación de datos y mantenimiento preventivo.</p>
              </div>
              <i class="bi bi-plus faq-toggle"></i>
            </div>

            <div class="faq-item" data-aos="fade-up" data-aos-delay="400">
              <h3 data-i18n="faq.q4_title">¿Pueden administrar y dar soporte a servidores?</h3>
              <div class="faq-content">
                <p data-i18n="faq.q4_answer">Sí, contamos con técnicos especializados en instalación, configuración y monitoreo de servidores.</p>
              </div>
              <i class="bi bi-plus faq-toggle"></i>
            </div>

            <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
              <h3 data-i18n="faq.q5_title">¿El servicio está disponible las 24 horas?</h3>
              <div class="faq-content">
                <p data-i18n="faq.q5_answer">Sí, ofrecemos soporte técnico 24/7 para garantizar continuidad y seguridad en tus sistemas.</p>
              </div>
              <i class="bi bi-plus faq-toggle"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <section id="Contactos" class="contact section">
    <div class="container section-title" data-aos="fade-up">
      <h2 data-i18n="contact.title">Contacto</h2>
      <p data-i18n="contact.description">Estamos aquí para ayudarte con cualquier consulta o solicitud de soporte técnico.</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row justify-content-center">
        <div class="col-lg-8" data-aos="fade-right" data-aos-delay="200">
          <div class="contact-info-section text-center">
            <div class="info-header">
              <h3 data-i18n="contact.connect_title">Conéctate con Nosotros</h3>
              <p data-i18n="contact.connect_description">Nuestro equipo está disponible para brindarte soluciones rápidas y efectivas.</p>
            </div>

            <div class="contact-info-grid">
              <div class="info-item" data-aos="zoom-in" data-aos-delay="250">
                <div class="info-icon">
                  <i class="bi bi-geo-alt-fill"></i>
                </div>
                <div class="info-content">
                  <h5 data-i18n="contact.visit_us_title">Visítanos</h5>
                  <p data-i18n="contact.visit_us_address">Lindon UT, Lima – Perú</p>
                </div>
              </div>

              <div class="info-item" data-aos="zoom-in" data-aos-delay="300">
                <div class="info-icon">
                  <i class="bi bi-envelope-fill"></i>
                </div>
                <div class="info-content">
                  <h5 data-i18n="contact.email_title">Mándanos un Gmail</h5>
                  <p data-i18n="contact.email_address">soporte@clikandfix.com</p>
                </div>
              </div>

              <div class="info-item" data-aos="zoom-in" data-aos-delay="350">
                <div class="info-icon">
                  <i class="bi bi-telephone-fill"></i>
                </div>
                <div class="info-content">
                  <h5 data-i18n="contact.call_us_title">Llámanos</h5>
                  <p data-i18n="contact.call_us_number">+1 385 384 6943</p>
                </div>
              </div>

              <div class="info-item" data-aos="zoom-in" data-aos-delay="400">
                <div class="info-icon">
                  <i class="bi bi-clock-fill"></i>
                </div>
                <div class="info-content">
                  <h5 data-i18n="contact.hours_title">Horario de Atención</h5>
                  <p data-i18n="contact.hours_schedule">Lunes a Sábado: 8:00 AM – 7:00 PM</p>
                </div>
              </div>
            </div>

            <div class="social-contact" data-aos="fade-up" data-aos-delay="450">
              <h5 data-i18n="contact.social_media_title">Síguenos en Redes Sociales</h5>
              <div class="social-icons">
                <a href="https://www.facebook.com/profile.php?id=61575544163115" class="social-icon"><i class="bi bi-facebook"></i></a>
                <a href="https://wa.link/2tzfj8" class="social-icon"><i class="bi bi-whatsapp"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include 'includes/footer.php'; ?>
