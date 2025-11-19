<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>St. John’s College</title>
  <link rel="stylesheet" href="style.css">
  <!-- Font Awesome CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body id="top">

  <!-- Top Yellow Bar -->
  <div class="top-bar"></div>

  <!-- Main Header -->
  <header class="main-header">
    <div class="logo-section">
      <img src="johnslogo.png" alt="College Logo" class="logo">
    </div>

    <nav class="nav-menu">
      <ul>
        <li><a href="#home">Home </a><span class="arrow">▼</span></li>
        <li><a href="#about">About Us </a><span class="arrow">▼</span></li>
        <li><a href="#contact">Contact Us </a><span class="arrow">▼</span></li>
        <li>
  <ul class="menu">
  <li>
    <a href="student-login.html" class="student">Student Login</a>
  </li>
  <li>
    <a href="staff-login.html" class="staff">Staff Login</a>
  </li>
</ul>

      </ul>
    </nav>
  </header>

  <div class="small-yellow"></div>

  <!-- Video Section -->
  <section id="home" class="video-section">
    <div class="video-container">
      <video autoplay muted loop playsinline>
        <source src="college.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    </div>
  </section>

  <!-- Vision, Mission, Announcement Section -->
  <section id="about" class="vision-mission-announcement">
    <div class="container">
      <div class="card vision">
        <h2>Vision</h2>
        <p>
          St. John’s College, situated in the heart of Tirunelveli, serves the encompassing community by its obligation to develop its stuff. We strive hard to lead the students of this institution from the darkness of ignorance into the light of knowledge and wisdom with a definite focus on steady academic achievements. We are much committed to transmit our own exclusive rich heritage down to generations, thereby exclusively devoted to transfigure lives. We, being unique, stand as creators of better civilization.
        </p>
      </div>

      <div class="card mission scrollable">
        <h2>Mission</h2>
        <p>To facilitate the learning and acquisition of knowledge with the aid of modern technology and other available resources.</p>
        <p>To build the character and personality of the students with a strong moral and spiritual basis.</p>
        <p>To strengthen the teaching and learning skills and to maintain a good academic ambience.</p>
        <p>To create social responsibility and global consciousness through various external activities enunciating and ensuring a qualitative culture.</p>
        <p>To provide comprehensive adaptability to meet the diverse needs of the stakeholders.</p>
        <p>To encourage the faculty to identify new areas of knowledge and to update teaching, learning and motivating the students towards participatory learning.</p>
        <p>To produce successful young minds for the betterment of the society.</p>
      </div>

      <div class="card announcement">
    <h2>Announcement</h2>
    <div class="content">
        <?php include 'show-announcements.php'; ?>
    </div>
</div>

    </div>
  </section>
  <!-- Recent Events Section -->
<section class="recent-events">
  <h2>Recent Events</h2>
  <div class="events-grid">
  <!-- Event Card 1 -->
  <div class="event-card">
    <a href="xmas2024.html">
      <img src="xmas2024.jpeg" alt="X-Mas 2024">
      <p>X-Mas 2024</p>
    </a>
  </div>

  <!-- Event Card 2 -->
  <div class="event-card">
    <a href="jobfair2023.html">
      <img src="jobfair.jpg" alt="Job Fair 2023">
      <p>Job Fair 2023</p>
    </a>
  </div>

  <!-- Event Card 3 -->
  <div class="event-card">
    <a href="finearts.html">
      <img src="arts.jpeg" alt="Fine Arts and Youth Welfare Cell">
      <p>Fine Arts and Youth Welfare Cell</p>
    </a>
  </div>

  <!-- Event Card 4 -->
  <div class="event-card">
    <a href="carols2023.html">
      <img src="charols.jpg" alt="Christmas Carols 2023">
      <p>Christmas Carols 2023</p>
    </a>
  </div>

  <!-- Event Card 5 -->
  <div class="event-card">
    <a href="walkathon2024.html">
      <img src="walkathon.jpeg" alt="Walkathon 2024">
      <p>Walkathon 2024</p>
    </a>
  </div>

  <!-- Event Card 6 -->
  <div class="event-card">
    <a href="graduation2024.html">
      <img src="graduationday.jpeg" alt="Graduation Day 2024">
      <p>Graduation Day 2024</p>
    </a>
  </div>
</div>


  
</section>

<section class="banner-section">
  <div class="banner-container">
    <img src="johns.png" alt="College Banner">

    <!-- New heading text -->
    <div class="banner-heading">St. John’s College Palayamkottai</div>

    <!-- Already existing text -->
    <div class="banner-text">Top Quality and Learning Experience</div>
  </div>
</section>


<!-- Back to Top Button -->
<a href="#top" class="back-to-top"><i class="fas fa-arrow-up"></i></a>

  <!-- Footer Section -->
  <footer id="contact" class="footer">
    <div class="footer-container">

      <!-- Information -->
      <div class="footer-column">
        <h3>Information</h3>
        <p class="college-name">St. John’s College</p>
        <p><i class="fas fa-map-marker-alt"></i> Palayamkottai, Tirunelveli, Tamilnadu, India - 627002</p>
        <p><i class="fas fa-phone-alt"></i> +91 9876543210</p>
        <p><i class="fas fa-envelope"></i> info@stjohnscollege.edu</p>
        <p><i class="fas fa-globe"></i> www.stjohnscollege.edu</p>
        <p><i class="fab fa-facebook-f"></i> Facebook</p>
        <p><i class="fab fa-twitter"></i> Twitter</p>
        <p><i class="fab fa-instagram"></i> Instagram</p>
      </div>

      <!-- Location -->
      <div class="footer-column">
        <h3>Location</h3>
        <div class="map-container">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3943.6912017193804!2d77.73962667472328!3d8.720844391328727!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b0412032e2c0f15%3A0x68b3b479c8d8e5d1!2sSt.%20John%E2%80%99s%20College%20of%20Education!5e0!3m2!1sen!2sin!4v1758973431515!5m2!1sen!2sin" width="300" height="200" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      
    
        </div>
      </div>

      <!-- Useful Links -->
      <div class="footer-column">
        <h3>Useful Links</h3>
        <ul>
          <li><i class="fas fa-angle-right"></i> Home</li>
          <li><i class="fas fa-angle-right"></i> About Us</li>
          <li><i class="fas fa-angle-right"></i> Courses</li>
          <li><i class="fas fa-angle-right"></i> Admissions</li>
          <li><i class="fas fa-angle-right"></i> Contact</li>
        </ul>
      </div>

      <!-- Quick Links -->
      <div class="footer-column">
        <h3>Quick Links</h3>
        <ul>
          <li><i class="fas fa-angle-right"></i> Student Login</li>
          <li><i class="fas fa-angle-right"></i> Staff Login</li>
          <li><i class="fas fa-angle-right"></i> Events</li>
          <li><i class="fas fa-angle-right"></i> Gallery</li>
          <li><i class="fas fa-angle-right"></i> FAQ</li>
        </ul>
      </div>

    </div>
  </footer>

</body>
</html>
