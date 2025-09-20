<footer id="footer" class="footer light-background">
  <div class="footer-top">
    <div class="container">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.php" class="logo d-flex align-items-center">
            <span class="sitename"></span>
          </a>
          <div class="footer-contact pt-3">
            <p><strong>Dirección:</strong> <span>Lindon UT USA</span></p>
            <p class="mt-3"><strong>Teléfono:</strong> <span>+1 385 384 6943</span></p>
            <p><strong>Email:</strong> <span>soporte@clikandfix.com</span></p>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Enlaces útiles</h4>
          <ul>
            <li><a href="#hero">Inicio</a></li>
            <li><a href="index.php">Nosotros</a></li>
            <li><a href="#Servicios">Servicios</a></li>
            <li><a href="#Clientes">Clientes</a></li>
            <li><a href="#Contactos">Contacto</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Nuestros Servicios</h4>
          <ul>
            <li><a href="mantenimientos.php">Mantenimiento de Servidores</a></li>
            <li><a href="instalacion_servicios.php">Instalación de Servidores</a></li>
            <li><a href="soporte.php">Soporte de Computadoras</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Síguenos</h4>
          <ul>
            <li><a href="https://www.facebook.com/profile.php?id=61575544163115">Facebook</a></li>
            <li><a href="https://wa.link/2tzfj8">WhatsApp</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <div class="copyright text-center">
    <div class="container d-flex flex-column flex-lg-row justify-content-center justify-content-lg-between align-items-center">
      <div class="d-flex flex-column align-items-center align-items-lg-start">
        <div>
          © Copyright <strong><span>Clik & Fix</span></strong>. Todos los derechos reservados
        </div>
        <div class="credits">
          Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
        </div>
      </div>
      <div class="social-links order-first order-lg-last mb-3 mb-lg-0">
        <a href="https://www.facebook.com/profile.php?id=61575544163115"><i class="bi bi-facebook"></i></a>
        <a href="https://wa.link/2tzfj8"><i class="bi bi-whatsapp"></i></a>
      </div>
    </div>
  </div>
</footer>

<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/php-email-form/validate.js"></script>
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
<script src="assets/vendor/typed.js/typed.umd.js"></script>
<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

<script src="assets/js/main.js"></script>

<script>
  document.querySelectorAll('a[href^="#"]').forEach(enlace => {
    enlace.addEventListener("click", function(e) {
      e.preventDefault();
      const destino = document.querySelector(this.getAttribute("href"));
      if (destino) {
        const inicio = window.scrollY;
        const final = destino.getBoundingClientRect().top + window.scrollY;
        const duracion = 700;
        let start = null;

        function animarScroll(timestamp) {
          if (!start) start = timestamp;
          const progreso = timestamp - start;
          const avance = Math.min(progreso / duracion, 1);
          window.scrollTo(0, inicio + (final - inicio) * avance);
          if (progreso < duracion) {
            requestAnimationFrame(animarScroll);
          }
        }
        requestAnimationFrame(animarScroll);
      }
    });
  });

  window.addEventListener("load", function() {
    document.getElementById("loader").style.display = "none";
  });

const translations = {
  "es": {
    // {
  "hero": {
    "description": "Brindamos soluciones rápidas y seguras en mantenimiento, reparación y administración de equipos y servidores. Nos enfocamos en garantizar la continuidad y seguridad tecnológica de tu negocio.",
    "request_support_button": "Solicitar Soporte",
    "success_benchmark": "Success Benchmark",
    "satisfied_clients": "Satisfied Clients"
  },
  "about": {
    "title": "Nosotros",
    "subtitle": "¿Quiénes Somos?",
    "description": "Somos un equipo especializado en soporte técnico de computadoras, servidores y redes. Nuestro objetivo es garantizar que tu infraestructura tecnológica funcione de manera segura, estable y sin interrupciones, brindando soluciones confiables tanto a empresas como a usuarios particulares",
    "feature1_title": "Confiabilidad",
    "feature1_description": "Soporte confiable y seguro para tus sistemas.",
    "feature2_title": "Seguridad",
    "feature2_description": "Compromiso con la seguridad y continuidad de tu negocio.",
    "feature3_title": "Professionalismo",
    "feature3_description": "Técnicos certificados y en constante actualización.",
    "feature4_title": "Atención Personalizada",
    "feature4_description": "Atención personalizada y soporte remoto 24/7.",
    "view_more_button": "Ver mas",
    "contact_us_button": "Contactanos"
  },
  "features": {
    "title": "Caracteristicas",
    "description": "Brindamos soporte técnico rápido y confiable, disponible 24/7. Nuestro equipo de técnicos certificados garantiza la seguridad de tus sistemas y ofrece soluciones personalizadas para mantener la continuidad de tu negocio.",
    "why_choose_us_title": "¿Por qué elegirnos?",
    "why_choose_us_description": "Brindamos soluciones confiables y rápidas en soporte técnico, servidores y redes. Nuestro objetivo es asegurar la continuidad de tus sistemas con atención personalizada.",
    "stat1_number": "Certificados",
    "stat1_label": "en hardware y servidores",
    "stat2_number": "99.9%",
    "stat2_label": "Disponibilidad garantizada en servidores",
    "stat3_number": "24/7",
    "stat3_label": "Soporte técnico a toda hora",
    "item1_title": "Soporte técnico rápido y eficiente",
    "item1_description": "Brindamos soluciones inmediatas para garantizar el rendimiento óptimo de tus computadoras y servidores.",
    "item1_tag1": "Velocidad",
    "item1_tag2": "Optimización de sistemas",
    "item2_title": "Seguridad informática",
    "item2_description": "Protegemos tus computadoras contra virus, malware y pérdida de datos con soluciones confiables.",
    "item2_tag1": "Seguro",
    "item2_tag2": "Protegido",
    "item3_title": "Atención personalizada",
    "item3_description": "Ofrecemos soporte remoto y presencial adaptado a las necesidades de cada usuario o empresa.",
    "item3_tag1": "Soporte humano",
    "item3_tag2": "Disponibilidad",
    "item4_title": "Diagnóstico avanzado",
    "item4_description": "Detectamos y resolvemos problemas de hardware y software con rapidez y precisión.",
    "item4_tag1": "Revisión",
    "item4_tag2": "Análisis",
    "item5_title": "Mantenimiento inteligente",
    "item5_description": "Implementamos rutinas de mantenimiento que prolongan la vida útil de tus computadoras.",
    "item5_tag1": "Cuidado",
    "item5_tag2": "Prevención",
    "item6_title": "Conectividad segura",
    "item6_description": "Instalamos y optimizamos redes para garantizar un acceso rápido, seguro y estable.",
    "item6_tag1": "Redes",
    "item6_tag2": "Escalabilidad"
  },
  "services": {
    "title": "Servicios",
    "description": "Brindamos soluciones completas en soporte técnico para computadoras, servidores y redes, garantizando seguridad, continuidad y atención inmediata para tu negocio.",
    "badge": "LO QUE HACEMOS",
    "heading": "Soporte Técnico Confiable para tu Tecnología",
    "intro_description": "Brindamos mantenimiento, reparación y soluciones informáticas que aseguran el rendimiento de tus computadoras, servidores y redes. Nuestro equipo especializado ofrece atención rápida y personalizada para que tu negocio nunca se detenga.",
    "cta_button": "Conoce nuestros servicios",
    "item1_title": "Mantenimiento de Computadoras",
    "item1_description": "Reparación, optimización y soporte preventivo para asegurar el rendimiento continuo de tus equipos.",
    "item2_title": "Administración de Servidores",
    "item2_description": "Instalación, configuración y monitoreo de servidores para garantizar estabilidad y seguridad.",
    "item3_title": "Seguridad Informática",
    "item3_description": "Protección contra virus, malware y amenazas cibernéticas que puedan comprometer tus datos.",
    "item4_title": "Soporte Remoto y Presencial",
    "item4_description": "Asistencia inmediata a distancia o en sitio, según lo que tu negocio necesite.",
    "item5_title": "Respaldo y Recuperación de Datos",
    "item5_description": "Soluciones de backup seguras y restauración confiable para proteger la información crítica.",
    "item6_title": "Instalación y Soporte de Redes",
    "item6_description": "Configuración de redes seguras y estables para mejorar la conectividad y el trabajo en equipo."
  },
  "faq": {
    "title": "Preguntas Frecuentes",
    "description": "Encuentra respuestas a las preguntas más comunes sobre nuestros servicios y productos.",
    "q1_title": "¿Ofrecen soporte a domicilio o solo remoto?",
    "q1_answer": "Ofrecemos ambos servicios: soporte remoto inmediato y soporte presencial cuando sea necesario.",
    "q2_title": "¿Atienden solo a empresas o también a usuarios particulares?",
    "q2_answer": "Ofrecemos soluciones tanto para empresas como para usuarios individuales.",
    "q3_title": "¿Qué tipo de problemas de computadora solucionan?",
    "q3_answer": "Realizamos diagnósticos, reparación de hardware, eliminación de virus, recuperación de datos y mantenimiento preventivo.",
    "q4_title": "¿Pueden administrar y dar soporte a servidores?",
    "q4_answer": "Sí, contamos con técnicos especializados en instalación, configuración y monitoreo de servidores.",
    "q5_title": "¿El servicio está disponible las 24 horas?",
    "q5_answer": "Sí, ofrecemos soporte técnico 24/7 para garantizar continuidad y seguridad en tus sistemas."
  },
  "contact": {
    "title": "Contacto",
    "description": "Estamos aquí para ayudarte con cualquier consulta o solicitud de soporte técnico.",
    "connect_title": "Conéctate con Nosotros",
    "connect_description": "Nuestro equipo está disponible para brindarte soluciones rápidas y efectivas.",
    "visit_us_title": "Visítanos",
    "visit_us_address": "Lindon UT, Lima – Perú",
    "email_title": "Mándanos un Gmail",
    "email_address": "soporte@clikandfix.com",
    "call_us_title": "Llámanos",
    "call_us_number": "+1 385 384 6943",
    "hours_title": "Horario de Atención",
    "hours_schedule": "Lunes a Sábado: 8:00 AM – 7:00 PM",
    "social_media_title": "Síguenos en Redes Sociales"
  },

  "en": {
    // {
  "hero": {
    "description": "We provide fast and secure solutions in maintenance, repair, and administration of equipment and servers. We focus on ensuring the continuity and technological security of your business.",
    "request_support_button": "Request Support",
    "success_benchmark": "Success Benchmark",
    "satisfied_clients": "Satisfied Clients"
  },
  "about": {
    "title": "About Us",
    "subtitle": "Who Are We?",
    "description": "We are a team specialized in technical support for computers, servers, and networks. Our goal is to ensure that your technological infrastructure functions securely, stably, and without interruptions, providing reliable solutions for both businesses and individual users.",
    "feature1_title": "Reliability",
    "feature1_description": "Reliable and secure support for your systems.",
    "feature2_title": "Security",
    "feature2_description": "Commitment to the security and continuity of your business.",
    "feature3_title": "Professionalism",
    "feature3_description": "Certified technicians in constant update.",
    "feature4_title": "Personalized Attention",
    "feature4_description": "Personalized attention and 24/7 remote support.",
    "view_more_button": "View More",
    "contact_us_button": "Contact Us"
  },
  "features": {
    "title": "Features",
    "description": "We provide fast and reliable technical support, available 24/7. Our team of certified technicians guarantees the security of your systems and offers personalized solutions to maintain the continuity of your business.",
    "why_choose_us_title": "Why Choose Us?",
    "why_choose_us_description": "We provide reliable and fast solutions in technical support, servers, and networks. Our goal is to ensure the continuity of your systems with personalized attention.",
    "stat1_number": "Certified",
    "stat1_label": "in hardware and servers",
    "stat2_number": "99.9%",
    "stat2_label": "Guaranteed server availability",
    "stat3_number": "24/7",
    "stat3_label": "Technical support at all times",
    "item1_title": "Fast and efficient technical support",
    "item1_description": "We provide immediate solutions to ensure optimal performance of your computers and servers.",
    "item1_tag1": "Speed",
    "item1_tag2": "System Optimization",
    "item2_title": "IT Security",
    "item2_description": "We protect your computers against viruses, malware, and data loss with reliable solutions.",
    "item2_tag1": "Secure",
    "item2_tag2": "Protected",
    "item3_title": "Personalized attention",
    "item3_description": "We offer remote and on-site support tailored to the needs of each user or company.",
    "item3_tag1": "Human support",
    "item3_tag2": "Availability",
    "item4_title": "Advanced diagnostics",
    "item4_description": "We detect and resolve hardware and software problems quickly and accurately.",
    "item4_tag1": "Review",
    "item4_tag2": "Analysis",
    "item5_title": "Smart maintenance",
    "item5_description": "We implement maintenance routines that extend the lifespan of your computers.",
    "item5_tag1": "Care",
    "item5_tag2": "Prevention",
    "item6_title": "Secure connectivity",
    "item6_description": "We install and optimize networks to ensure fast, secure, and stable access.",
    "item6_tag1": "Networks",
    "item6_tag2": "Scalability"
  },
  "services": {
    "title": "Services",
    "description": "We provide comprehensive technical support solutions for computers, servers, and networks, ensuring security, continuity, and immediate attention for your business.",
    "badge": "WHAT WE DO",
    "heading": "Reliable Technical Support for Your Technology",
    "intro_description": "We provide maintenance, repair, and IT solutions that ensure the performance of your computers, servers, and networks. Our specialized team offers fast and personalized attention so your business never stops.",
    "cta_button": "Learn about our services",
    "item1_title": "Computer Maintenance",
    "item1_description": "Repair, optimization, and preventive support to ensure the continuous performance of your equipment.",
    "item2_title": "Server Administration",
    "item2_description": "Installation, configuration, and monitoring of servers to ensure stability and security.",
    "item3_title": "IT Security",
    "item3_description": "Protection against viruses, malware, and cyber threats that may compromise your data.",
    "item4_title": "Remote and On-site Support",
    "item4_description": "Immediate assistance remotely or on-site, depending on your business needs.",
    "item5_title": "Data Backup and Recovery",
    "item5_description": "Secure backup solutions and reliable restoration to protect critical information.",
    "item6_title": "Network Installation and Support",
    "item6_description": "Configuration of secure and stable networks to improve connectivity and teamwork."
  },
  "faq": {
    "title": "Frequently Asked Questions",
    "description": "Find answers to the most common questions about our services and products.",
    "q1_title": "Do you offer on-site or only remote support?",
    "q1_answer": "We offer both services: immediate remote support and on-site support when necessary.",
    "q2_title": "Do you only serve businesses or also individual users?",
    "q2_answer": "We offer solutions for both businesses and individual users.",
    "q3_title": "What kind of computer problems do you solve?",
    "q3_answer": "We perform diagnostics, hardware repair, virus removal, data recovery, and preventive maintenance.",
    "q4_title": "Can you administer and support servers?",
    "q4_answer": "Yes, we have technicians specialized in server installation, configuration, and monitoring.",
    "q5_title": "Is the service available 24 hours?",
    "q5_answer": "Yes, we offer 24/7 technical support to ensure continuity and security in your systems."
  },
  "contact": {
    "title": "Contact",
    "description": "We are here to help you with any query or technical support request.",
    "connect_title": "Connect With Us",
    "connect_description": "Our team is available to provide you with fast and effective solutions.",
    "visit_us_title": "Visit Us",
    "visit_us_address": "Lindon UT, Lima – Peru",
    "email_title": "Send us an Email",
    "email_address": "soporte@clikandfix.com",
    "call_us_title": "Call Us",
    "call_us_number": "+1 385 384 6943",
    "hours_title": "Opening Hours",
    "hours_schedule": "Monday to Saturday: 8:00 AM – 7:00 PM",
    "social_media_title": "Follow Us on Social Media"
  }
 }
}
}
function setLanguage(lang) {
  document.querySelectorAll("[data-i18n]").forEach(el => {
    const key = el.getAttribute("data-i18n");
    if (translations[lang] && translations[lang][key]) {
      el.innerHTML = translations[lang][key];
    }
  });
}

// Botones de idioma
document.querySelectorAll(".lang-btn").forEach(btn => {
  btn.addEventListener("click", (e) => {
    e.preventDefault();
    const lang = btn.getAttribute("data-lang");
    setLanguage(lang);
    localStorage.setItem("lang", lang);
  });
});

// Cargar idioma guardado al iniciar
document.addEventListener("DOMContentLoaded", () => {
  const savedLang = localStorage.getItem("lang") || "es";
  setLanguage(savedLang);
});

</script>

</body>
</html>