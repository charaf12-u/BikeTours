<?php include './includes/core/lang.php'; ?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">

<head>

  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>BikeTours | Guided Bike Tours & Cycling Adventures</title>
  <meta name="description"
    content="BikeTours offers unforgettable guided bike tours and cycling adventures. Discover nature, cities, and culture on two wheels." />

  <meta name="keywords" content="bike tours, cycling tours, guided bike tours, bicycle travel, cycling adventures" />

  <meta name="author" content="Soubi Charaf" />

  <meta name="robots" content="index, follow" />

  <link rel="canonical" href="https://biketours.com/" />

  <link rel="icon" type="image/png" href="./assets/img/logo.png" />

  <link rel="stylesheet" href="./assets/css/style.css?v=21" />
  <link rel="stylesheet" href="./includes/core/lang.php" />
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <!-- Open Graph (Facebook & WhatsApp) -->
  <meta property="og:title" content="BikeTours | Guided Bike Tours & Cycling Adventures" />
  <meta property="og:description"
    content="Explore the world with BikeTours – unique cycling experiences for all levels." />
  <meta property="og:image" content="https://biketours.com/assets/img/logo.png" />
  <meta property="og:url" content="https://biketours.com/" />
  <meta property="og:type" content="website" />

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="BikeTours | Guided Bike Tours" />
  <meta name="twitter:description" content="Join BikeTours for unforgettable cycling adventures." />
  <meta name="twitter:image" content="https://biketours.com/assets/img/logo.png" />

  <!-- JSON-LD Structured Data -->
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "TouristBusiness",
  "name": "BikeTours",
  "url": "https://biketours.com",
  "logo": "https://biketours.com/assets/img/logo.png",
  "address": {
    "@type": "PostalAddress",
    "addressCountry": "Morocco"
  },
  "sameAs": [
    "https://www.facebook.com/biketours",
    "https://www.instagram.com/biketours"
  ]
}
</script>

</head>

<body>

  <canvas id="canvas"></canvas>

  <header>
    <div class="logo">
      <img src="./assets/img/logoT.png" alt="biketours">
    </div>

    <nav>
      <a href="#home" class="active" style="--clr:#FF4500"
        data-text="<?php echo $t['home']; ?>"><?php echo $t['home']; ?></a>
      <a href="#fleet" style="--clr:#FF4500" data-text="<?php echo $t['fleet']; ?>"><?php echo $t['fleet']; ?></a>
      <a href="#experiences" style="--clr:#FF4500"
        data-text="<?php echo $t['experiences']; ?>"><?php echo $t['experiences']; ?></a>
      <a href="#safety" style="--clr:#FF4500" data-text="<?php echo $t['safety']; ?>"><?php echo $t['safety']; ?></a>
      <a href="#contact" style="--clr:#FF4500" data-text="<?php echo $t['contact']; ?>"><?php echo $t['contact']; ?></a>
    </nav>

    <div class="extra-nav">
      <a href="https://wa.me/212658057634" target="_blank"><?php echo $t['whatsapp'] ?></a>
    </div>

    <div id="menu" class="hamburger-menu">
      <svg width="35px" height="35px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M4 18L20 18" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
        <path d="M4 12L20 12" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
        <path d="M4 6L20 6" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
      </svg>
    </div>

    <!-- Mobile Nav -->
    <div id="nav-mobile" class="mobile-nav">
      <div id="close-mobile" class="close">
        <svg width="40px" height="40px" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <style>
              .cls-1 {
                fill: none;
                stroke: #ffffff;
                stroke-linecap: round;
                stroke-linejoin: round;
                stroke-width: 2px;
              }
            </style>
          </defs>

          <title />

          <g id="cross">
            <line class="cls-1" x1="7" x2="25" y1="7" y2="25" />

            <line class="cls-1" x1="7" x2="25" y1="25" y2="7" />
          </g>
        </svg>
      </div>
      <ul>
        <li><a class="nav-link active" href="#home" style="--clr:#FF4500"
            data-text="<?php echo $t['home']; ?>"><?php echo $t['home']; ?></a></li>
        <li><a class="nav-link" href="#fleet" style="--clr:#FF4500"
            data-text="<?php echo $t['fleet']; ?>"><?php echo $t['fleet']; ?></a></li>
        <li><a class="nav-link" href="#experiences" style="--clr:#FF4500"
            data-text="<?php echo $t['experiences']; ?>"><?php echo $t['experiences']; ?></a></li>
        <li><a class="nav-link" href="#safety" style="--clr:#FF4500"
            data-text="<?php echo $t['safety']; ?>"><?php echo $t['safety']; ?></a></li>
        <li><a class="nav-link" href="#contact" style="--clr:#FF4500"
            data-text="<?php echo $t['contact']; ?>"><?php echo $t['contact']; ?></a></li>
      </ul>
    </div>
  </header>

  <section id="about" class="about">
    <div class="container">
      <div class="content">
        <div class="about-me">

          <div data-aos="zoom-in-left" data-aos-delay="300" class="description">
            <div class="name-role">
              <h1 data-aos="zoom-in-down" data-aos-delay="300" class="title">
                <?php echo $t['inner']; ?>
              </h1>
            </div>
            <p>
              <?php echo $t['biks'] ?>
              <br /><br />
              <?php echo $t['Experience_ride'] ?>
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Fleet Section -->
  <section id="fleet" class="fleet">
    <div class="container">
      <h2 class="section-title" data-aos="fade-up"><?php echo $t['our_bikes']; ?></h2>
      <div class="bike-grid">
        <?php
        include './includes/core/db.php';
        if ($pdo) {
          $stmt = $pdo->query("SELECT * FROM bikes LIMIT 3");
          while ($bike = $stmt->fetch()) {
            ?>
            <div class="bike-card" data-aos="fade-up" data-aos-delay="100">
              <div class="bike-image">
                <img src="<?php echo $bike['image_url']; ?>" alt="<?php echo $bike['name']; ?>">
                <span class="bike-type"><?php echo $t[$bike['type']]; ?></span>
              </div>
              <div class="bike-info">
                <h3><?php echo $bike['name']; ?></h3>
                <p class="location"><?php echo $bike['usage_location']; ?></p>
                <div class="price">
                  <span class="amount"><?php echo $bike['price_per_hour']; ?> DH</span>
                  <span class="unit">/ <?php echo $t['price_h']; ?></span>
                </div>
                <div class="actions">
                  <a href="details.php?id=<?php echo $bike['id']; ?>" class="btn-details"><?php echo $t['details']; ?></a>
                  <button class="btn-reserve"
                    onclick="openReservationModal(<?php echo $bike['id']; ?>)"><?php echo $t['reserve']; ?></button>
                </div>
              </div>
            </div>
            <?php
          }
        }
        ?>
      </div>
    </div>
  </section>

  <!-- Experiences Section -->
  <section id="experiences" class="experiences">
    <div class="container">
      <h2 class="section-title" data-aos="fade-up"><?php echo $t['our_trips']; ?></h2>
      <div class="trip-grid">
        <?php
        if ($pdo) {
          $stmt = $pdo->query("SELECT * FROM trips LIMIT 3");
          while ($trip = $stmt->fetch()) {
            $whatsapp_msg = urlencode("Hello! I'm interested in booking the " . $trip['name'] . " trip in " . $trip['location'] . ".");
            ?>
            <div class="experience-card" data-aos="fade-up" data-aos-delay="100">
              <div class="experience-image">
                <img src="<?php echo $trip['image_url']; ?>" alt="<?php echo $trip['name']; ?>">
                <span class="experience-duration"><?php echo $trip['duration']; ?></span>
              </div>
              <div class="experience-info">
                <span class="location"><?php echo $trip['location']; ?></span>
                <h3><?php echo $trip['name']; ?></h3>
                <p class="description"><?php echo $trip['description']; ?></p>
                <div class="experience-footer">
                  <div class="experience-price">
                    <span class="label"><?php echo $t['trip_price']; ?></span>
                    <span class="amount"><?php echo $trip['price']; ?> DH</span>
                    <span class="label" style="display: inline; font-size: 0.75rem;">/
                      <?php echo $t['trip_person']; ?></span>
                  </div>
                  <a href="https://wa.me/212658057634?text=<?php echo $whatsapp_msg; ?>" target="_blank"
                    class="btn-book-trip">
                    <?php echo $t['book_trip']; ?>
                  </a>
                </div>
              </div>
            </div>
            <?php
          }
        }
        ?>
      </div>
    </div>
  </section>

  <!-- Safety Section -->
  <section id="safety" class="safety">
    <div class="container">
      <h2 class="section-title" data-aos="fade-up"><?php echo $t['safety']; ?></h2>
      <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">
        Your safety is our top priority. All our bikes are regularly maintained and equipped with premium safety
        features.
      </p>

      <div class="safety-grid">
        <div class="safety-card" data-aos="fade-up" data-aos-delay="100">
          <div class="safety-icon-wrapper">
            <svg viewBox="0 0 24 24" fill="none" class="premium-icon" stroke="currentColor" stroke-width="2">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
              <path d="M9 12l2 2 4-4" />
            </svg>
          </div>
          <h3>Premium Safety Gear</h3>
          <p>Professional helmets, reflective safety vests, and high-intensity LED lights included with every rental.
          </p>
        </div>

        <div class="safety-card" data-aos="fade-up" data-aos-delay="200">
          <div class="safety-icon-wrapper">
            <svg viewBox="0 0 24 24" fill="none" class="premium-icon" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="3" />
              <path
                d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-2 2 2 2 0 01-2-2v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83 0 2 2 0 010-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 01-2-2 2 2 0 012-2h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 012-2 2 2 0 012 2v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 0 2 2 0 010 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 012 2 2 2 0 01-2 2h-.09a1.65 1.65 0 00-1.51 1z" />
            </svg>
          </div>
          <h3>Expert Maintenance</h3>
          <p>Our fleet undergoes rigorous 25-point inspections daily by certified mechanics to ensure peak performance.
          </p>
        </div>

        <div class="safety-card" data-aos="fade-up" data-aos-delay="300">
          <div class="safety-icon-wrapper">
            <svg viewBox="0 0 24 24" fill="none" class="premium-icon" stroke="currentColor" stroke-width="2">
              <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" />
              <circle cx="12" cy="10" r="3" />
            </svg>
          </div>
          <h3>GPS Security</h3>
          <p>Advanced real-time tracking systems on every bike for navigation assistance and immediate emergency
            response.</p>
        </div>

        <div class="safety-card" data-aos="fade-up" data-aos-delay="400">
          <div class="safety-icon-wrapper">
            <svg viewBox="0 0 24 24" fill="none" class="premium-icon" stroke="currentColor" stroke-width="2">
              <path
                d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z" />
            </svg>
          </div>
          <h3>24/7 Roadside Assistance</h3>
          <p>Round-the-clock specialized support. Just one call away for any mechanical issues or local guidance.</p>
        </div>

        <div class="safety-card" data-aos="fade-up" data-aos-delay="500">
          <div class="safety-icon-wrapper">
            <svg viewBox="0 0 24 24" fill="none" class="premium-icon" stroke="currentColor" stroke-width="2">
              <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
              <circle cx="9" cy="7" r="4" />
              <path d="M23 21v-2a4 4 0 00-3-3.87" />
              <path d="M16 3.13a4 4 0 010 7.75" />
            </svg>
          </div>
          <h3>Personalized Briefing</h3>
          <p>Detailed orientation by local experts covering routes, traffic etiquette, and mountain biking techniques.
          </p>
        </div>

        <div class="safety-card" data-aos="fade-up" data-aos-delay="600">
          <div class="safety-icon-wrapper">
            <svg viewBox="0 0 24 24" fill="none" class="premium-icon" stroke="currentColor" stroke-width="2">
              <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
              <path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16" />
            </svg>
          </div>
          <h3>Full Coverage Insurance</h3>
          <p>Worry-free exploration with our comprehensive incident coverage included automatically with every booking.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="contact">
    <div class="container">
      <h2 class="section-title" data-aos="fade-up"><?php echo $t['contact']; ?></h2>
      <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">
        Get in touch with us for reservations, inquiries, or any questions you may have.
      </p>

      <div class="contact-grid">
        <div class="contact-info" data-aos="fade-right">
          <div class="contact-item">
            <div class="contact-icon">📍</div>
            <div class="contact-details">
              <h3>Location</h3>
              <p>Beni Mellal, Morocco</p>
              <p>Atlas Mountains Region</p>
            </div>
          </div>

          <div class="contact-item">
            <div class="contact-icon">📞</div>
            <div class="contact-details">
              <h3>Phone</h3>
              <p><a href="tel:+212658057634">+212 658 057 634</a></p>
              <p>Available 24/7</p>
            </div>
          </div>

          <div class="contact-item">
            <div class="contact-icon">💬</div>
            <div class="contact-details">
              <h3>WhatsApp</h3>
              <p><a href="https://wa.me/212658057634" target="_blank">Chat with us</a></p>
              <p>Quick responses guaranteed</p>
            </div>
          </div>

          <div class="contact-item">
            <div class="contact-icon">⏰</div>
            <div class="contact-details">
              <h3>Working Hours</h3>
              <p>Monday - Sunday</p>
              <p>8:00 AM - 8:00 PM</p>
            </div>
          </div>
        </div>

        <div class="contact-form-wrapper" data-aos="fade-left">
          <form class="contact-form" id="contactForm">
            <div class="form-row">
              <div class="form-group">
                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" required placeholder="Enter your name">
              </div>

              <div class="form-group">
                <label for="contact-email">Email</label>
                <input type="email" id="contact-email" name="email" required placeholder="your@email.com">
              </div>
            </div>

            <div class="form-group">
              <label for="subject">Subject</label>
              <input type="text" id="subject" name="subject" required placeholder="What is this about?">
            </div>

            <div class="form-group">
              <label for="message">Message</label>
              <textarea id="message" name="message" rows="5" required
                placeholder="Write your message here..."></textarea>
            </div>

            <button type="submit" class="btn-submit">
              <span>Send Message</span>
            </button>
          </form>
          <div id="contactFormStatus"></div>
        </div>
      </div>
    </div>
  </section>


  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <img src="./assets/img/logoT.png" alt="BikeTours" class="footer-logo">
          <p>Experience the beauty of Morocco on two wheels. Premium bike rentals and guided tours in the heart of the
            Atlas.</p>
        </div>
        <div class="footer-links">
          <h4>
            <?php echo $t['quick_links']; ?>
          </h4>
          <ul>
            <li><a href="#home">
                <?php echo $t['home']; ?>
              </a></li>
            <li><a href="#fleet">
                <?php echo $t['fleet']; ?>
              </a></li>
            <li><a href="#about">
                <?php echo $t['about']; ?>
              </a></li>
            <li><a href="#contact">
                <?php echo $t['contact']; ?>
              </a></li>
          </ul>
        </div>
        <div class="footer-social">
          <h4>Follow Us</h4>
          <div class="social-icons">
            <a href="#" title="Instagram">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill="currentColor">
                <path
                  d="M16 0c-4.349 0-4.891 0.021-6.593 0.093-1.709 0.084-2.865 0.349-3.885 0.745-1.052 0.412-1.948 0.959-2.833 1.849-0.891 0.885-1.443 1.781-1.849 2.833-0.396 1.020-0.661 2.176-0.745 3.885-0.077 1.703-0.093 2.244-0.093 6.593s0.021 4.891 0.093 6.593c0.084 1.704 0.349 2.865 0.745 3.885 0.412 1.052 0.959 1.948 1.849 2.833 0.885 1.891 1.781 1.443 2.833 1.849 1.020 0.391 2.181 0.661 3.885 0.745 1.703 0.077 2.244 0.093 6.593 0.093s4.891-0.021 6.593-0.093c1.704-0.084 2.865-0.355 3.885-0.745 1.052-0.412 1.948-0.959 2.833-1.849 0.891-0.885 1.443-1.776 1.849-2.833 0.391-1.020 0.661-2.181 0.745-3.885 0.077-1.703 0.093-2.244 0.093-6.593s-0.021-4.891-0.093-6.593c-0.084-1.704-0.355-2.871-0.745-3.885-0.412-1.052-0.959-1.948-1.849-2.833-0.885-0.891-1.776-1.443-2.833-1.849-1.020-0.396-2.181-0.661-3.885-0.745-1.703-0.077-2.244-0.093-6.593-0.093zM16 2.88c4.271 0 4.781 0.021 6.469 0.093 1.557 0.073 2.405 0.333 2.968 0.553 0.751 0.291 1.276 0.635 1.844 1.197 0.557 0.557 0.901 1.088 1.192 1.839 0.22 0.563 0.48 1.411 0.553 2.968 0.072 1.688 0.093 2.199 0.093 6.469s-0.021 4.781-0.099 6.469c-0.084 1.557-0.344 2.405-0.563 2.968-0.303 0.751-0.641 1.276-1.199 1.844-0.563 0.557-1.099 0.901-1.844 1.192-0.556 0.22-1.416 0.48-2.979 0.553-1.697 0.072-2.197 0.093-6.479 0.093s-4.781-0.021-6.48-0.099c-1.557-0.084-2.416-0.344-2.979-0.563-0.76-0.303-1.281-0.641-1.839-1.199-0.563-0.563-0.921-1.099-1.197-1.844-0.224-0.556-0.48-1.416-0.563-2.979-0.057-1.677-0.084-2.197-0.084-6.459 0-4.26 0.027-4.781 0.084-6.479 0.083-1.563 0.339-2.421 0.563-2.979 0.276-0.761 0.635-1.281 1.197-1.844 0.557-0.557 1.079-0.917 1.839-1.199 0.563-0.219 1.401-0.479 2.964-0.557 1.697-0.061 2.197-0.083 6.473-0.083zM16 7.787c-4.541 0-8.213 3.677-8.213 8.213 0 4.541 3.677 8.213 8.213 8.213 4.541 0 8.213-3.677 8.213-8.213 0-4.541-3.677-8.213-8.213-8.213zM16 21.333c-2.948 0-5.333-2.385-5.333-5.333s2.385-5.333 5.333-5.333c2.948 0 5.333 2.385 5.333 5.333s-2.385 5.333-5.333 5.333zM26.464 7.459c0 1.063-0.865 1.921-1.923 1.921-1.063 0-1.921-0.859-1.921-1.921 0-1.057 0.864-1.917 1.921-1.917s1.923 0.86 1.923 1.917z">
                </path>
              </svg>
            </a>
            <a href="#" title="Facebook">
              <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 32 32">
                <path
                  d="M32 16c0-8.839-7.167-16-16-16-8.839 0-16 7.161-16 16 0 7.984 5.849 14.604 13.5 15.803v-11.177H9.437v-4.625h4.063v-3.527c0-4.009 2.385-6.223 6.041-6.223 1.751 0 3.584 0.312 3.584 0.312v3.937h-2.021c-1.984 0-2.604 1.235-2.604 2.5v3h4.437l-0.713 4.625h-3.724v11.177c7.645-1.199 13.5-7.819 13.5-15.803z">
                </path>
              </svg>
            </a>
            <a href="#" title="Twitter">
              <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 32 32">
                <path
                  d="M31.937 6.093c-1.177 0.516-2.437 0.871-3.765 1.032 1.355-0.813 2.391-2.099 2.885-3.631-1.271 0.74-2.677 1.276-4.172 1.579-1.192-1.276-2.896-2.079-4.787-2.079-3.625 0-6.563 2.937-6.563 6.557 0 0.521 0.063 1.021 0.172 1.495-5.453-0.255-10.287-2.875-13.52-6.833-0.568 0.964-0.891 2.084-0.891 3.303 0 2.281 1.161 4.281 2.916 5.457-1.073-0.031-2.083-0.328-2.968-0.817v0.079c0 3.181 2.26 5.833 5.26 6.437-0.547 0.145-1.131 0.229-1.724 0.229-0.421 0-0.823-0.041-1.224-0.115 0.844 2.604 3.26 4.5 6.14 4.557-2.239 1.755-5.077 2.801-8.135 2.801-0.521 0-1.041-0.025-1.563-0.088 2.917 1.86 6.36 2.948 10.079 2.948 12.067 0 18.661-9.995 18.661-18.651 0-0.276 0-0.557-0.021-0.839 1.287-0.917 2.401-2.079 3.281-3.396z">
                </path>
              </svg>
            </a>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy;
          <?php echo date('Y'); ?> BikeTours. All rights reserved.
        </p>
        <p>Crafted with ❤️ in Morocco</p>
      </div>
    </div>
  </footer>


  <!-- Reservation Modal -->
  <div id="reservationModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal()">&times;</span>
      <h2>Reserve Your Bike</h2>
      <form id="reservationForm">
        <input type="hidden" id="bike_id" name="bike_id" value="">
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" required placeholder="Enter your email">
        </div>
        <div class="form-group">
          <label>Phone Number</label>
          <input type="tel" name="phone" required placeholder="+212 ...">
        </div>
        <button type="submit" class="btn-reserve">Confirm Reservation</button>
      </form>
      <div id="reservationStatus"></div>
    </div>
  </div>


  <script src="./assets/js/main.js?v=5"></script>
  <script type="module" src="./assets/js/cursor.js?v=7"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init();

    function openReservationModal(id) {
      document.getElementById('bike_id').value = id;
      document.getElementById('reservationModal').classList.add('show');
    }

    function closeModal() {
      document.getElementById('reservationModal').classList.remove('show');
    }

    // Modal click-off closure
    window.onclick = function (event) {
      let modal = document.getElementById('reservationModal');
      if (event.target == modal) {
        closeModal();
      }
    }

    document.getElementById('reservationForm')?.addEventListener('submit', function (e) {
      e.preventDefault();
      const formData = new FormData(this);
      const statusDiv = document.getElementById('reservationStatus');
      statusDiv.innerHTML = "Submitting...";

      fetch('includes/handlers/reserve.php', {
        method: 'POST',
        body: formData
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            statusDiv.innerHTML = "<p style='color: #4ade80; margin-top: 15px;'>Reservation request sent! We will contact you soon.</p>";
            this.reset();
            setTimeout(closeModal, 3000);
          } else {
            statusDiv.innerHTML = "<p style='color: #ef4444; margin-top: 15px;'>Error: " + data.message + "</p>";
          }
        })
        .catch(err => {
          statusDiv.innerHTML = "<p style='color: #ef4444; margin-top: 15px;'>Something went wrong. Please try again.</p>";
        });
    });
  </script>

</body>


</html>