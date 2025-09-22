<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact Us - PPS Firearm Training</title>
  <link rel="icon" type="image/jpeg" href="pps-logo.jpg">

  <!-- SEO Meta Tags -->
  <meta name="description" content="Contact PPS Firearm Training at 18B Brand Road, Glenwood, Durban, 4001. Reach us via phone, WhatsApp, or email for firearm training inquiries.">
  <meta name="keywords" content="contact PPS Firearm Training, firearm training Durban, Chuma Ngombane, Glenwood, firearm courses">
  <meta name="author" content="PPS Firearm Training">
  <meta name="robots" content="index, follow">
  <meta name="geo.region" content="ZA-KZN">
  <meta name="geo.placename" content="Durban, South Africa">
  <meta name="geo.position" content="-29.860302;31.015604">
  <meta name="ICBM" content="-29.860302, 31.015604">

  <!-- Open Graph Meta Tags -->
  <meta property="og:title" content="Contact Us - PPS Firearm Training">
  <meta property="og:description" content="Get in touch with PPS Firearm Training for expert-led firearm courses. Visit us at 18B Brand Road, Glenwood, Durban, 4001, or contact us via phone, WhatsApp, or email.">
  <meta property="og:image" content="https://www.ppsfirearmtraining.co.za/pps-logo.jpg">
  <meta property="og:image:alt" content="PPS Firearm Training Logo">
  <meta property="og:url" content="https://www.ppsfirearmtraining.co.za/contact.php">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="PPS Firearm Training">
  <meta property="og:locale" content="en_ZA">

  <!-- Twitter Card Meta Tags -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Contact Us - PPS Firearm Training">
  <meta name="twitter:description" content="Contact PPS Firearm Training at 18B Brand Road, Glenwood, Durban, 4001 for firearm training inquiries via phone, WhatsApp, or email.">
  <meta name="twitter:image" content="https://www.ppsfirearmtraining.co.za/pps-logo.jpg">
  <meta name="twitter:image:alt" content="PPS Firearm Training Logo">
  <meta name="twitter:site" content="@PPSFirearm">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Font Awesome CDN -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

  <!-- Custom Styles -->
  <style>
    :root {
      --bs-primary: #E60000;
      --bs-secondary: #555555;
      --bs-dark: #000000;
      --bs-light: #FFFFFF;
    }

    * {
      box-sizing: border-box;
    }

   html, body {
      min-height: 100vh;
      margin: 0;
      padding: 0;
      overflow-x: hidden;
    }

    body {
      background-image: url('https://images.unsplash.com/photo-1550684376-efcbd6e3f031?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
      background-size: cover;
      background-attachment: fixed;
      background-position: center;
      background-repeat: no-repeat;
      color: var(--bs-light);
      display: flex;
      flex-direction: column;
    }

    main {
      flex: 1 0 auto;
    }

    footer {
      flex-shrink: 0;
    }

    .navbar {
      background-color: var(--bs-light);
      z-index: 1000;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .navbar-brand, .nav-link {
      color: var(--bs-dark) !important;
    }

    .star-divider {
      display: flex;
      justify-content: space-evenly;
      align-items: center;
      font-size: 1.5rem;
      flex-wrap: nowrap;
      margin-top: -10px;
      padding: 10px 0;
      color: var(--bs-light);
      width: 100%;
      background: rgba(0, 0, 0, 0.7);
    }

    .star-divider span {
      flex: 1 1 10%;
      text-align: center;
    }

    a {
      color: var(--bs-primary);
    }

    a:hover {
      color: #ff3333;
    }

    .bullet-menu .nav-link {
      font-weight: bold;
      font-size: 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      transition: color 0.3s ease, transform 0.2s ease;
    }

    .bullet-icon {
      width: 20px;
      height: 20px;
      flex-shrink: 0;
      fill: currentColor;
    }

    .bullet-menu .nav-link:hover {
      color: var(--bs-primary) !important;
      transform: translateX(4px);
    }

    .bullet-menu .nav-link.active {
      color: var(--bs-primary) !important;
    }

    /* Welcome Text */
    .welcome-text {
      width: 80%;
      max-width: 800px;
      margin: 0 auto;
      background: rgba(0, 0, 0, 0.7);
      color: var(--bs-light);
      padding: 20px;
      border-radius: 5px;
      text-align: center;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    /* Map, Contact Info, and Image Styles */
    .map-container {
      width: 100%;
      max-width: 350px;
      height: 250px;
      border: 1px solid var(--bs-secondary);
      border-radius: 5px;
      margin: 0 auto;
    }

    .map-container iframe {
      width: 100%;
      height: 100%;
      border: 0;
    }

    .contact-info {
      width: 100%;
      max-width: 350px;
      margin: 0 auto;
      background: var(--bs-light);
      border: 1px solid var(--bs-secondary);
      border-radius: 5px;
      padding: 20px;
      text-align: center;
      font: 16px/24px Helvetica, Arial, sans-serif;
      color: var(--bs-dark);
      height: 250px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      overflow-wrap: break-word;
    }

    .contact-info p {
      margin-bottom: 10px;
    }

    .contact-info i {
      margin-right: 5px;
    }

    .contact-info .fa-phone {
      color: var(--bs-primary);
      font-size: 1.5rem;
    }

    .contact-info .fa-whatsapp {
      color: #25D366;
      font-size: 1.5rem;
    }

    .contact-info .fa-envelope, .contact-info .fa-map-marker-alt {
      color: var(--bs-primary);
    }

    .contact-info a:hover .fa-phone, .contact-info a:hover .fa-whatsapp {
      opacity: 0.8;
    }

    .office-image {
      width: 100%;
      max-width: 350px;
      height: 250px;
      object-fit: cover;
      border: 1px solid var(--bs-secondary);
      border-radius: 5px;
      margin: 0 auto;
    }

    .operating-hours {
      width: 100%;
      max-width: 1050px;
      min-height: 120px;
      margin: 20px auto 0;
      padding: 20px;
      text-align: center;
      border: 1px solid var(--bs-secondary);
      border-radius: 5px;
      background: #f4f4f4;
      color: var(--bs-dark);
    }

    .operating-hours h3 {
      color: var(--bs-primary);
      font-weight: bold;
      margin-bottom: 15px;
    }

    .operating-hours p {
      margin-bottom: 5px;
      font-size: 1rem;
      line-height: 1.5;
    }

    footer.star-divider {
      text-align: center;
      padding: 10px 0;
      font-size: 0.9rem;
      background: rgba(0, 0, 0, 0.7); /* Match star-divider background */
    }

    footer.star-divider div {
      margin-top: 0.5rem;
    }

    h1 {
      text-transform: uppercase;
      color: var(--bs-light);
    }


    /* Responsive Adjustments */
    @media (min-width: 992px) {
      .map-container, .contact-info, .office-image {
        width: 350px;
        max-width: 350px;
      }
      .operating-hours {
        width: 95%;
        max-width: 1320px;
      }
    }

    @media (min-width: 576px) and (max-width: 991px) {
      .map-container, .contact-info, .office-image {
        width: 100%;
        max-width: 240px;
      }
      .operating-hours {
        width: 100%;
        max-width: 720px;
      }
    }

    @media (max-width: 576px) {
      .welcome-text {
        width: 100%;
        max-width: 300px;
        padding: 15px;
      }
      .welcome-text h1 {
        font-size: 2rem;
      }
      .welcome-text p {
        font-size: 0.9rem;
      }
      .map-container, .contact-info, .office-image {
        width: 100%;
        max-width: 300px;
        height: 150px;
        margin-bottom: 20px;
      }
      .contact-info {
        font-size: 14px;
        line-height: 20px;
        padding: 15px;
        height: 150px;
      }
      .operating-hours {
        width: 100%;
        max-width: 300px;
        min-height: 100px;
        padding: 15px;
        margin-top: 10px;
        margin-bottom: 10px;
      }
    }
  </style>

  <!-- Structured Data (Schema Markup) -->
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "LocalBusiness",
          "@id": "https://www.ppsfirearmtraining.co.za/#organization",
          "name": "PPS Firearm Training",
          "description": "PPS Firearm Training in Durban, South Africa offers expert firearm training by certified instructor Chuma Ngombane.",
          "url": "https://www.ppsfirearmtraining.co.za",
          "logo": "https://www.ppsfirearmtraining.co.za/pps-logo.jpg",
          "image": "https://www.ppsfirearmtraining.co.za/pps-logo.jpg",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "18B Brand Road, Glenwood",
            "addressLocality": "Durban",
            "addressRegion": "KwaZulu-Natal",
            "postalCode": "4001",
            "addressCountry": "ZA"
          },
          "geo": {
            "@type": "GeoCoordinates",
            "latitude": -29.860302,
            "longitude": 31.015604
          },
          "telephone": "+27603678312",
          "email": "info@ppsfirearmtraining.co.za",
          "openingHoursSpecification": [
            {
              "@type": "OpeningHoursSpecification",
              "dayOfWeek": [
                "Monday",
                "Tuesday",
                "Wednesday",
                "Thursday",
                "Friday"
              ],
              "opens": "08:00",
              "closes": "16:00"
            },
            {
              "@type": "OpeningHoursSpecification",
              "dayOfWeek": "Saturday",
              "opens": "08:00",
              "closes": "16:00"
            },
            {
              "@type": "OpeningHoursSpecification",
              "dayOfWeek": "Sunday",
              "opens": "00:00",
              "closes": "00:00"
            },
            {
              "@type": "OpeningHoursSpecification",
              "dayOfWeek": "PublicHoliday",
              "opens": "08:00",
              "closes": "13:00"
            }
          ],
          "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+27603678312",
            "contactType": "Customer Service",
            "areaServed": "ZA",
            "availableLanguage": "English"
          },
          "sameAs": [
            "https://wa.me/27603678312"
          ]
        },
        {
          "@type": "WebSite",
          "@id": "https://www.ppsfirearmtraining.co.za/#website",
          "url": "https://www.ppsfirearmtraining.co.za",
          "name": "PPS Firearm Training",
          "publisher": {
            "@id": "https://www.ppsfirearmtraining.co.za/#organization"
          }
        },
        {
          "@type": "ContactPage",
          "@id": "https://www.ppsfirearmtraining.co.za/contact.php#contactpage",
          "url": "https://www.ppsfirearmtraining.co.za/contact.php",
          "name": "Contact PPS Firearm Training",
          "description": "Contact PPS Firearm Training at 18B Brand Road, Glenwood, Durban, 4001 for firearm training inquiries via phone, WhatsApp, or email.",
          "isPartOf": {
            "@id": "https://www.ppsfirearmtraining.co.za/#website"
          }
        },
        {
          "@type": "SiteNavigationElement",
          "@id": "https://www.ppsfirearmtraining.co.za/#navigation",
          "name": [
            "Home",
            "About",
            "Training",
            "Place Order",
            "Contact"
          ],
          "url": [
            "https://www.ppsfirearmtraining.co.za/",
            "https://www.ppsfirearmtraining.co.za/about",
            "https://www.ppsfirearmtraining.co.za/services",
            "https://www.ppsfirearmtraining.co.za/our-work",
            "https://www.ppsfirearmtraining.co.za/contact.php"
          ]
        }
      ]
    }
  </script>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
     <a class="navbar-brand" href="/" style="display: flex; flex-direction: column; align-items: center; border: 2px solid var(--bs-dark); padding: 5px;">
        <img src="pps-logo-canva.webp" alt="PPS Logo" style="height: 50px; width: auto; max-width: 100%; object-fit: contain;">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav bullet-menu">
          <li class="nav-item">
            <a class="nav-link" href="/">
              <svg class="bullet-icon" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"/>
                <circle cx="12" cy="12" r="4" fill="currentColor"/>
                <line x1="12" y1="2" x2="12" y2="6" stroke="currentColor" stroke-width="2"/>
                <line x1="12" y1="18" x2="12" y2="22" stroke="currentColor" stroke-width="2"/>
                <line x1="2" y1="12" x2="6" y2="12" stroke="currentColor" stroke-width="2"/>
                <line x1="18" y1="12" x2="22" y2="12" stroke="currentColor" stroke-width="2"/>
              </svg>
              Home
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/about">
              <svg class="bullet-icon" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"/>
                <circle cx="12" cy="12" r="4" fill="currentColor"/>
                <line x1="12" y1="2" x2="12" y2="6" stroke="currentColor" stroke-width="2"/>
                <line x1="12" y1="18" x2="12" y2="22" stroke="currentColor" stroke-width="2"/>
                <line x1="2" y1="12" x2="6" y2="12" stroke="currentColor" stroke-width="2"/>
                <line x1="18" y1="12" x2="22" y2="12" stroke="currentColor" stroke-width="2"/>
              </svg>
              About
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/services">
              <svg class="bullet-icon" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"/>
                <circle cx="12" cy="12" r="4" fill="currentColor"/>
                <line x1="12" y1="2" x2="12" y2="6" stroke="currentColor" stroke-width="2"/>
                <line x1="12" y1="18" x2="12" y2="22" stroke="currentColor" stroke-width="2"/>
                <line x1="2" y1="12" x2="6" y2="12" stroke="currentColor" stroke-width="2"/>
                <line x1="18" y1="12" x2="22" y2="12" stroke="currentColor" stroke-width="2"/>
              </svg>
              Training
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/our-work">
              <svg class="bullet-icon" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"/>
                <circle cx="12" cy="12" r="4" fill="currentColor"/>
                <line x1="12" y1="2" x2="12" y2="6" stroke="currentColor" stroke-width="2"/>
                <line x1="12" y1="18" x2="12" y2="22" stroke="currentColor" stroke-width="2"/>
                <line x1="2" y1="12" x2="6" y2="12" stroke="currentColor" stroke-width="2"/>
                <line x1="18" y1="12" x2="22" y2="12" stroke="currentColor" stroke-width="2"/>
              </svg>
              Place Order
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="/contact.php">
              <svg class="bullet-icon" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"/>
                <circle cx="12" cy="12" r="4" fill="currentColor"/>
                <line x1="12" y1="2" x2="12" y2="6" stroke="currentColor" stroke-width="2"/>
                <line x1="12" y1="18" x2="12" y2="22" stroke="currentColor" stroke-width="2"/>
                <line x1="2" y1="12" x2="6" y2="12" stroke="currentColor" stroke-width="2"/>
                <line x1="18" y1="12" x2="22" y2="12" stroke="currentColor" stroke-width="2"/>
              </svg>
              Contact
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Contact Section -->
  <main>
    <div class="star-divider">
      <span>★</span><span>★</span><span>★</span><span style="font-size: 2rem;">★</span><span>★</span><span>★</span><span>★</span>
    </div>

    <div class="container py-4">
      <div class="welcome-text mb-4">
        <h1>Contact Us</h1>
        <p>Visit us at 18B Brand Road, Glenwood, Durban, 4001, or get in touch via phone, WhatsApp, or email for firearm training inquiries.</p>
      </div>

      <div class="row justify-content-center">
        <!-- Google Map Embed -->
        <div class="col-12 col-md-4 mb-4 d-flex justify-content-center">
          <div>
            <div class="map-container">
              <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3575.485646236979!2d31.01560431506853!3d-29.86030198196492!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1ef7a9b5b5b5b5b5%3A0x5b5b5b5b5b5b5b5b!2s18B%20Brand%20Rd%2C%20Glenwood%2C%20Durban%2C%204001%2C%20South%20Africa!5e0!3m2!1sen!2sus!4v1734678400000"
                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
              </iframe>
            </div>
            <p class="text-center mt-2">Our Location</p>
          </div>
        </div>

        <!-- Contact Details -->
        <div class="col-12 col-md-4 mb-4 d-flex justify-content-center">
          <div class="contact-info">
            <p><i class="fas fa-map-marker-alt"></i> 18B Brand Road, Glenwood, 4001</p>
            <p>
              <a href="tel:+27603678312" title="Call us"><i class="fas fa-phone"></i> +27 60 367 8312</a>
              <br>
              <a href="https://wa.me/27603678312" title="Message us on WhatsApp"><i class="fab fa-whatsapp"></i> +27 60 367 8312</a>
            </p>
            <p><i class="fas fa-envelope"></i> <a href="mailto:info@ppsfirearmtraining.co.za">Reception: info@ppsfirearmtraining.co.za</a></p>
          </div>
        </div>

        <!-- Building Image -->
        <div class="col-12 col-md-4 mb-4 d-flex justify-content-center">
          <div>
            <img src="office-outside.jpg" alt="Next To BP Garage Moore Road" class="office-image">
            <p class="text-center mt-2">Next To BP Garage Moore Road</p>
          </div>
        </div>
      </div>

      <!-- Operating Hours -->
      <div class="row">
        <div class="col-12">
          <div class="operating-hours">
            <h3>Operating Hours</h3>
            <p>Mon - Fri: 8am - 4pm<br>Saturday: 8am - 4pm<br>Sundays: Closed<br>Public Holidays: 8am - 1pm</p>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- Fixed Bottom Star Divider and Copyright -->
  <div class="star-divider">
    <span>★</span><span>★</span><span>★</span><span style="font-size: 2rem;">★</span><span>★</span><span>★</span><span>★</span>
  </div>

  <footer class="star-divider">
    <div>
      © 2025
      <a href="https://reticledev.co.za" target="_blank" style="color: var(--bs-light); text-decoration: none;">
        Reticle Dev
      </a>
    </div>
  </footer>

  <!-- Bootstrap Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>