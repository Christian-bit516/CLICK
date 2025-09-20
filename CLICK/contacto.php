<?php
  $pageTitle = "Contacto";
  $bodyClass = "service-details-page";
  include 'includes/header.php';
?>

<section id="Contactos" class="contact section">
  <div class="container section-title" data-aos="fade-up">
    <h2>Contacto</h2>
    <p>Estamos aquí para ayudarte con cualquier consulta o solicitud de soporte técnico.</p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row">
      <!-- Info -->
      <div class="col-lg-6 mb-5" data-aos="fade-right" data-aos-delay="200">
        <div class="contact-info-section">
          <div class="info-header">
            <h3>Conéctate con Nosotros</h3>
            <p>Nuestro equipo está disponible para brindarte soluciones rápidas y efectivas.</p>
          </div>

          <div class="contact-info-grid">
            <div class="info-item" data-aos="zoom-in" data-aos-delay="250">
              <div class="info-icon"><i class="bi bi-geo-alt-fill"></i></div>
              <div class="info-content">
                <h5>Visítanos</h5>
                <p>Lindon UT  USA</p>
              </div>
            </div>

            <div class="info-item" data-aos="zoom-in" data-aos-delay="300">
              <div class="info-icon"><i class="bi bi-envelope-fill"></i></div>
              <div class="info-content">
                <h5>Mándanos un Gmail</h5>
                <p>soporte@clikandfix.com</p>
              </div>
            </div>

            <div class="info-item" data-aos="zoom-in" data-aos-delay="350">
              <div class="info-icon"><i class="bi bi-telephone-fill"></i></div>
              <div class="info-content">
                <h5>WhatsApp</h5>
                <p>+1 385 384 6943</p>
              </div>
            </div>

            <div class="info-item" data-aos="zoom-in" data-aos-delay="400">
              <div class="info-icon"><i class="bi bi-clock-fill"></i></div>
              <div class="info-content">
                <h5>Horario de Atención</h5>
                <p>Las 24 Horas</p>
              </div>
            </div>
          </div>

          <div class="social-contact" data-aos="fade-up" data-aos-delay="450">
            <h5>Síguenos en Redes Sociales</h5>
            <div class="social-icons">
              <a href="https://www.facebook.com/profile.php?id=61575544163115" class="social-icon">
                <i class="bi bi-facebook"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      
      <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
        <div class="contact-form-wrapper">
          <div class="form-header">
            <h3>Envíanos un Mensaje</h3>
            <p>Completa el formulario y uno de nuestros técnicos se pondrá en contacto contigo:</p>
          </div>

          <form action="forms/contact.php" method="post" class="php-email-form">
            <div class="mb-3">
              <label for="contactName" class="form-label">Nombre completo</label>
              <input type="text" name="name" class="form-control" id="contactName" required>
            </div>

            <div class="mb-3">
              <label for="contactEmail" class="form-label">Correo electrónico</label>
              <input type="email" class="form-control" name="email" id="contactEmail" required>
            </div>

            <div class="mb-3">
              <label for="contactPhone" class="form-label">Número de teléfono</label>
              <input type="tel" class="form-control" name="phone" id="contactPhone">
            </div>

            <div class="mb-3">
              <label for="contactSubject" class="form-label">Asunto</label>
              <input type="text" class="form-control" name="subject" id="contactSubject" required>
            </div>

            <div class="mb-4">
              <label for="contactMessage" class="form-label">Mensaje</label>
              <textarea class="form-control" name="message" id="contactMessage" rows="5" required></textarea>
            </div>

            <div class="my-3">
              <div class="loading">Cargando</div>
              <div class="error-message"></div>
              <div class="sent-message">Su mensaje ha sido enviado. ¡Gracias!</div>
            </div>

            <button type="submit" class="submit-btn">
              <span>Enviar Mensaje</span>
              <i class="bi bi-arrow-right"></i>
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
