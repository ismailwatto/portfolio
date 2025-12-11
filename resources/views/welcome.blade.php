@extends('layout.master')

@section('content')
    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <img src="assets/img/profile/ismail.png" alt="" data-aos="fade-in">

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row justify-content-center">
          <div class="col-lg-8 text-center">
            <h2>Hi, I'm Muhammad Ismail</h2>
            <p>I'm a <span class="typed" data-typed-items="PHP, LARAVEL, HTML, CSS, BOOTSTRAP, JQUERY, AJAX, MySql, GIT"></span><span class="typed-cursor" aria-hidden="true"></span> Developer</p>            <div class="social-links">
              <a href="https://github.com/ismailwatto" target="_blank"><i class="bi bi-github"></i></a>
              <a href="https://www.facebook.com/share/17ZeFppFfU/" target="_blank"><i class="bi bi-facebook"></i></a>
              <a href="https://www.linkedin.com/in/mismail195/" target="_blank"><i class="bi bi-linkedin"></i></a>
            </div>
          </div>
        </div>
      </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span class="subtitle">About Me</span>
        <h2>About Me</h2>
        <p>I'm a PHP Laravel Developer with 2 years of experience, specializing in HTML, CSS, Bootstrap, Vue, Ajax, and jQuery. I deliver efficient solutions for diverse projects, including fleet management systems, e-commerce platforms, management systems, and online stores.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-5">
          <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="150">
            <div class="profile-card">
              <div class="profile-header">
                <div class="profile-avatar">
                  <img src="assets/img/profile/ismail.jpeg" class="img-fluid" alt="">
                  <div class="status-indicator"></div>
                </div>
                <h3>Muhammad Ismail</h3>
                <span class="role">Full Stack Developer</span>
                <div class="rating">
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-fill"></i>
                  <i class="bi bi-star-half"></i>
                  <span>4.8</span>
                </div>
              </div>

              <div class="profile-stats">
                <div class="stat-item">
                  <h4>20+</h4>
                  <p>Projects</p>
                </div>
                <div class="stat-item">
                  <h4>2+</h4>
                  <p>Years</p>
                </div>
                <div class="stat-item">
                  <h4>3</h4>
                  <p>Awards</p>
                </div>
              </div>

              <div class="profile-actions">
                <a href="{{ asset('assets/docs/Muhammad%20Ismail(Laravel%20Developer).pdf') }}" class="btn-primary" download><i class="bi bi-download"></i> Download CV</a>
                <a href="https://wa.me/9203074996989" class="btn-secondary" target="_blank"><i class="bi bi-whatsapp"></i> Contact</a>
              </div>

              <div class="social-connect">
                <a href="https://github.com/ismailwatto" target="_blank"><i class="bi bi-github"></i></a>
                <a href="https://www.facebook.com/share/17ZeFppFfU/" target="_blank"><i class="bi bi-facebook"></i></a>
                <a href="https://www.linkedin.com/in/mismail195/" target="_blank"><i class="bi bi-linkedin"></i></a>
              </div>
            </div>
          </div>

          <div class="col-lg-8" data-aos="fade-left" data-aos-delay="200">
            <div class="content-wrapper">
                <div class="bio-section">
                    <div class="section-tag">About Me</div>
                    <h2>Transforming Ideas into Digital Reality</h2>
                    <p>With expertise in backend development, Laravel, and MySQL, I bring ideas to life. My skills include PHP, LARAVEL, HTML, CSS, BOOTSTRAP, MySql, GIT, JQUERY, AJAX, MVC, and PROJECT DEVELOPMENT.</p>
                    <p>I've worked on projects like Fleet Wonder, Atomshop.pk, Tarteel Quran, Smart School, and getmetaflexglp.com, delivering efficient and effective solutions.</p>
                </div>

              <div class="details-grid">
                <div class="detail-item" data-aos="fade-up" data-aos-delay="250">
                  <i class="bi bi-briefcase"></i>
                  <div class="detail-content">
                    <span>Experience</span>
                    <strong>2+ Years</strong>
                  </div>
                </div>

                <div class="detail-item" data-aos="fade-up" data-aos-delay="300">
                  <i class="bi bi-mortarboard"></i>
                  <div class="detail-content">
                    <span>Degree</span>
                    <strong>Bachelor in Engineering</strong>
                  </div>
                </div>

                <div class="detail-item" data-aos="fade-up" data-aos-delay="350">
                  <i class="bi bi-geo-alt"></i>
                  <div class="detail-content">
                    <span>Based In</span>
                    <strong>Pakistan, Lahore</strong>
                  </div>
                </div>

                <div class="detail-item" data-aos="fade-up" data-aos-delay="100">
                  <i class="bi bi-envelope"></i>
                  <div class="detail-content">
                    <span>Email</span>
                    <strong>mismailwatto195@gmail.com</strong>
                  </div>
                </div>

                <div class="detail-item" data-aos="fade-up" data-aos-delay="150">
                  <i class="bi bi-phone"></i>
                  <div class="detail-content">
                    <span>Phone</span>
                    <strong>+92 03074996989</strong>
                  </div>
                </div>

                <div class="detail-item" data-aos="fade-up" data-aos-delay="200">
                  <i class="bi bi-calendar-check"></i>
                  <div class="detail-content">
                    <span>Availability</span>
                    <strong>Open to Work</strong>
                  </div>
                </div>
              </div>

              <div class="skills-showcase" data-aos="fade-up" data-aos-delay="250">
                <div class="section-tag">Core Skills</div>
                <h3>Technical Proficiency</h3>
              
                <div class="skills-list skills-animation">
                  <div class="skill-item">
                    <div class="skill-info">
                      <span class="skill-name">PHP & Laravel</span>
                      <span class="skill-percent">95%</span>
                    </div>
                    <div class="progress">
                      <div class="progress-bar" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>
              
                  <div class="skill-item">
                    <div class="skill-info">
                      <span class="skill-name">HTML, CSS, & Bootstrap</span>
                      <span class="skill-percent">90%</span>
                    </div>
                    <div class="progress">
                      <div class="progress-bar" role="progressbar" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>
              
                  <div class="skill-item">
                    <div class="skill-info">
                      <span class="skill-name">MySQL & Database Management</span>
                      <span class="skill-percent">88%</span>
                    </div>
                    <div class="progress">
                      <div class="progress-bar" role="progressbar" aria-valuenow="88" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>
              
                  <div class="skill-item">
                    <div class="skill-info">
                      <span class="skill-name">GIT & Version Control</span>
                      <span class="skill-percent">80%</span>
                    </div>
                    <div class="progress">
                      <div class="progress-bar" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>

                  <div class="skill-item">
                    <div class="skill-info">
                      <span class="skill-name">JavaScript, Ajax, jQuery, & Vue.js</span>
                      <span class="skill-percent">65%</span>
                    </div>
                    <div class="progress">
                      <div class="progress-bar" role="progressbar" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /About Section -->

    <!-- Resume Section -->
    <section id="resume" class="resume section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <span class="subtitle">Resume</span>
          <h2>Resume</h2>
          <p>Passionate Laravel Developer with 2+ years of experience building efficient, scalable, and user-friendly web applications. Skilled in PHP, Laravel, Vue, jQuery, Ajax, and API integrations, delivering clean and maintainable code for diverse industries.</p>
        </div><!-- End Section Title -->
      
        <div class="container" data-aos="fade-up" data-aos-delay="100">
      
          <div class="row gy-5">
      
            <!-- EXPERIENCE SECTION -->
            <div class="col-lg-6">
              <div class="experience-section">
                <div class="section-header" data-aos="fade-right" data-aos-delay="200">
                  <div class="header-content">
                    <span class="section-badge">Experience</span>
                    <h2>Professional Journey</h2>
                    <p>Hands-on experience in backend development, e-commerce systems, fleet management platforms, and custom business solutions.</p>
                  </div>
                </div>
      
                <div class="experience-cards">
      
                  <!-- JOB 1 -->
                  <div class="exp-card featured" data-aos="zoom-in" data-aos-delay="300">
                    <div class="card-header">
                      <div class="company-logo">
                        <i class="bi bi-buildings"></i>
                      </div>
                      <div class="period-badge">Present</div>
                    </div>
                    <div class="card-body">
                      <h3>Laravel Developer</h3>
                      <p class="company-name">Innovabe Solutions</p>
                      <span class="duration">2024 - Present</span>
                      <p class="description">
                        Working closely with senior developers to build scalable and feature-rich systems. Contributing to fleet management, automation features, KYC verification systems, and large-scale project modules using Laravel, MySQL, and REST APIs.
                      </p>
                      <div class="skills-tags">
                        <span class="skill-tag">Laravel</span>
                        <span class="skill-tag">PHP</span>
                        <span class="skill-tag">MySQL</span>
                        <span class="skill-tag">Strategy</span>
                        <span class="skill-tag">Innovation</span>
                      </div>
                    </div>
                  </div>
      
                  <!-- JOB 2 -->
                  <div class="exp-card" data-aos="zoom-in" data-aos-delay="350">
                    <div class="card-header">
                      <div class="company-logo">
                        <i class="bi bi-laptop"></i>
                      </div>
                    </div>
                    <div class="card-body">
                      <h3>Junior Laravel Developer</h3>
                      <p class="company-name">Interactive Tech Solutions</p>
                      <span class="duration">2023 - 2024</span>
                      <p class="description">
                        Contributed to an advanced e-commerce platform, implementing product management, order modules, API integration, and backend logic using Laravel and MySQL.
                      </p>
                      <div class="skills-tags">
                        <span class="skill-tag">Laravel</span>
                        <span class="skill-tag">PHP</span>
                        <span class="skill-tag">Strategy</span>
                      </div>
                    </div>
                  </div>
      
                </div>
              </div>
            </div>
      
            <!-- EDUCATION SECTION -->
            <div class="col-lg-6">
              <div class="education-section">
                <div class="section-header" data-aos="fade-left" data-aos-delay="200">
                  <div class="header-content">
                    <span class="section-badge">Education</span>
                    <h2>Academic Background</h2>
                    <p>Strong foundation in engineering and computer science concepts with excellent academic performance.</p>
                  </div>
                </div>
      
                <div class="education-timeline" data-aos="fade-left" data-aos-delay="300">
                  <div class="timeline-track">
      
                    <!-- BS DEGREE -->
                    <div class="timeline-item">
                      <div class="timeline-marker">
                        <i class="bi bi-mortarboard-fill"></i>
                      </div>
                      <div class="timeline-content">
                        <div class="education-meta">
                          <span class="year-range">2019 - 2022</span>
                          <span class="degree-level">Bachelor</span>
                        </div>
                        <h4>BS Ch Engineering</h4>
                        <p class="institution">Khwaja Fareed University of Engineering & IT, Rahim Yar Khan</p>
                        <p class="description">Graduated with strong analytical skills, problem-solving abilities, and a keen interest in software development.</p>
                        <div class="achievement">
                          <i class="bi bi-award"></i>
                          <span>CGPA: 3.2</span>
                        </div>
                      </div>
                    </div>
      
                    <!-- FSC -->
                    <div class="timeline-item">
                      <div class="timeline-marker">
                        <i class="bi bi-book"></i>
                      </div>
                      <div class="timeline-content">
                        <div class="education-meta">
                          <span class="year-range">2017 - 2018</span>
                          <span class="degree-level">Intermediate (FSc)</span>
                        </div>
                        <h4>Pre-Engineering</h4>
                        <p class="institution">Govt. College of Science Multan</p>
                        <p class="description">Secured 80% marks in Pre-Engineering with excellent mathematics and physics background.</p>
                      </div>
                    </div>
      
                    <!-- MATRIC -->
                    <div class="timeline-item">
                      <div class="timeline-marker">
                        <i class="bi bi-patch-check-fill"></i>
                      </div>
                      <div class="timeline-content">
                        <div class="education-meta">
                          <span class="year-range">2015 - 2016</span>
                          <span class="degree-level">Matriculation</span>
                        </div>
                        <h4>Science Group</h4>
                        <p class="institution">Govt. High School Dokota</p>
                        <p class="description">Passed with 89% securing a strong academic base in science and mathematics.</p>
                      </div>
                    </div>
      
                  </div>
                </div>
      
              </div>
            </div>
      
          </div>
      
        </div>
      
      </section><!-- /Resume Section -->
      

    <!-- Services Section -->
    <section id="services" class="services section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <span class="subtitle">Services</span>
            <h2>Services</h2>
            <p>I provide professional backend and full-stack web development services using Laravel, PHP, Vue.js, jQuery, and modern web technologies. From custom systems to API integrations and dashboards, I turn ideas into powerful digital products.</p>
        </div><!-- End Section Title -->
        
        <div class="container" data-aos="fade-up" data-aos-delay="100">
        
            <div class="row gy-4">
        
            <!-- SERVICE 1 -->
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="service-item">
                <div class="icon-wrapper">
                    <i class="bi bi-code-slash"></i>
                </div>
                <h4>Laravel Development</h4>
                <p>Custom Laravel applications, REST APIs, authentication systems, migrations, cron jobs, scheduling, and optimized backend logic.</p>
                <a href="service-details.html" class="read-more">
                    <span>Explore</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
                </div>
            </div>
        
            <!-- SERVICE 2 (FEATURED) -->
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="service-item featured">
                <div class="featured-tag">Featured</div>
                <div class="icon-wrapper">
                    <i class="bi bi-laptop"></i>
                </div>
                <h4>Full Stack Web Development</h4>
                <p>End-to-end development using Laravel, MySQL, Vue.js, Ajax, jQuery, and Bootstrap for responsive and dynamic web apps.</p>
                <a href="service-details.html" class="read-more">
                    <span>Explore</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
                </div>
            </div>
        
            <!-- SERVICE 3 -->
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="service-item">
                <div class="icon-wrapper">
                    <i class="bi bi-diagram-3"></i>
                </div>
                <h4>API Integration & Development</h4>
                <p>Building secure REST APIs, third-party integrations (Stripe, Payment Gateways, Google APIs), and realtime data handling.</p>
                <a href="service-details.html" class="read-more">
                    <span>Explore</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
                </div>
            </div>
        
            <!-- SERVICE 4 -->
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="400">
                <div class="service-item">
                <div class="icon-wrapper">
                    <i class="bi bi-speedometer2"></i>
                </div>
                <h4>Dashboard & Admin Panels</h4>
                <p>Custom admin panels, management dashboards, roles & permissions, reports, charts, and real-time monitoring.</p>
                <a href="service-details.html" class="read-more">
                    <span>Explore</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
                </div>
            </div>
        
            <!-- SERVICE 5 -->
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="service-item">
                <div class="icon-wrapper">
                    <i class="bi bi-shop"></i>
                </div>
                <h4>E-Commerce Development</h4>
                <p>Custom online stores, product management, cart systems, orders, inventory, and complete backend logic.</p>
                <a href="service-details.html" class="read-more">
                    <span>Explore</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
                </div>
            </div>
        
            <!-- SERVICE 6 -->
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="service-item">
                <div class="icon-wrapper">
                    <i class="bi bi-database-check"></i>
                </div>
                <h4>Database Design & Optimization</h4>
                <p>MySQL database architecture, query optimization, indexing, relationships, and performance tuning.</p>
                <a href="service-details.html" class="read-more">
                    <span>Explore</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
                </div>
            </div>
        
            <!-- SERVICE 7 -->
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="service-item">
                <div class="icon-wrapper">
                    <i class="bi bi-bug-fill"></i>
                </div>
                <h4>Bug Fixing & Maintenance</h4>
                <p>Fixing backend issues, improving performance, code refactoring, version control setup, and long-term project support.</p>
                <a href="service-details.html" class="read-more">
                    <span>Explore</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
                </div>
            </div>
        
            <!-- SERVICE 8 -->
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="400">
                <div class="service-item">
                <div class="icon-wrapper">
                    <i class="bi bi-hdd-network"></i>
                </div>
                <h4>System Automation</h4>
                <p>Automated tasks, scheduled jobs, cron-based processing, data syncing, and workflow automation using Laravel.</p>
                <a href="service-details.html" class="read-more">
                    <span>Explore</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
                </div>
            </div>
        
            </div>
        
            <!-- CTA -->
            <div class="row mt-5">
            <div class="col-12" data-aos="fade-up" data-aos-delay="200">
                <div class="cta-box">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                    <h3>Transform Your Vision Into Reality</h3>
                    <p>Let's build high-quality, scalable web applications tailored to your business needs.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end text-center">
                    <a href="#contact" class="cta-btn">Start Your Project</a>
                    </div>
                </div>
                </div>
            </div>
            </div>
        
        </div>
        
    </section><!-- /Services Section -->      

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
        <span class="subtitle">Portfolio</span>
        <h2>Portfolio</h2>
        <p>Explore some of the projects I have developed using PHP, Laravel, MySQL, Vue.js, jQuery, and Bootstrap. These include e-commerce platforms, management systems, online stores, and GPS solutions.</p>
        </div><!-- End Section Title -->
    
        <div class="container" data-aos="fade-up" data-aos-delay="100">
    
        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
            <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="200">
            <li data-filter="*" class="filter-active">All Work</li>
            <li data-filter=".filter-ecommerce">E-Commerce</li>
            <li data-filter=".filter-gps">GPS & Tracking</li>
            <li data-filter=".filter-education">Education</li>
            <li data-filter=".filter-management">Management Systems</li>
            </ul>
    
            <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="300">
    
            <!-- AtomShop -->
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-ecommerce">
                <div class="portfolio-card">
                <div class="portfolio-image-container">
                    <img src="assets/img/portfolio/atomshop.png" alt="AtomShop Project" class="img-fluid" loading="lazy">
                    <div class="portfolio-overlay">
                    <div class="portfolio-info">
                        <span class="project-category">E-Commerce</span>
                        <h4>AtomShop.pk</h4>
                    </div>
                    <div class="portfolio-actions">
                        <a href="assets/img/portfolio/atomshop.png" class="glightbox portfolio-link">
                        <i class="bi bi-plus-lg"></i>
                        </a>
                        <a href="https://atomshop.pk" target="_blank" class="portfolio-details">
                        <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    </div>
                </div>
                <div class="portfolio-meta">
                    <div class="project-tags">
                    <span class="tag">Laravel</span>
                    <span class="tag">PHP</span>
                    <span class="tag">MySql</span>
                    <span class="tag">GIT</span>
                    <span class="tag">JQUERY</span>
                    <span class="tag">API</span>
                    </div>
                    <div class="project-year">2025</div>
                </div>
                </div>
            </div>
    
            <!-- Fleet Wonder -->
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-gps">
                <div class="portfolio-card">
                <div class="portfolio-image-container">
                    <img src="assets/img/portfolio/fleetwonder.png" alt="Fleet Wonder Project" class="img-fluid" loading="lazy">
                    <div class="portfolio-overlay">
                    <div class="portfolio-info">
                        <span class="project-category">GPS & Fleet Management</span>
                        <h4>Fleet Wonder</h4>
                    </div>
                    <div class="portfolio-actions">
                        <a href="assets/img/portfolio/fleetwonder.png" class="glightbox portfolio-link">
                        <i class="bi bi-plus-lg"></i>
                        </a>
                        <a href="https://gps.fleetwonder.com" target="_blank" class="portfolio-details">
                        <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    </div>
                </div>
                <div class="portfolio-meta">
                    <div class="project-tags">
                        <span class="tag">Laravel</span>
                        <span class="tag">PHP</span>
                        <span class="tag">MySql</span>
                        <span class="tag">GIT</span>
                        <span class="tag">JQUERY</span>
                        <span class="tag">API</span>
                    </div>
                    <div class="project-year">2024</div>
                </div>
                </div>
            </div>
    
            <!-- Tarteel Quran -->
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-education">
                <div class="portfolio-card">
                <div class="portfolio-image-container">
                    <img src="assets/img/portfolio/tarteel.jpeg" alt="Tarteel Quran Project" class="img-fluid" loading="lazy">
                    <div class="portfolio-overlay">
                    <div class="portfolio-info">
                        <span class="project-category">Education Management</span>
                        <h4>Tarteel Quran</h4>
                    </div>
                    <div class="portfolio-actions">
                        <a href="assets/img/portfolio/tarteel.jpeg" class="glightbox portfolio-link">
                        <i class="bi bi-plus-lg"></i>
                        </a>
                        <a href="https://app.learnquran.online" target="_blank" class="portfolio-details">
                        <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    </div>
                </div>
                <div class="portfolio-meta">
                    <div class="project-tags">
                        <span class="tag">Laravel</span>
                        <span class="tag">PHP</span>
                        <span class="tag">MySql</span>
                        <span class="tag">GIT</span>
                        <span class="tag">JQUERY</span>
                    </div>
                    <div class="project-year">2023</div>
                </div>
                </div>
            </div>
    
            <!-- Smart School -->
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-management">
                <div class="portfolio-card">
                <div class="portfolio-image-container">
                    <img src="assets/img/portfolio/smartschool.png" alt="Smart School Project" class="img-fluid" loading="lazy">
                    <div class="portfolio-overlay">
                    <div class="portfolio-info">
                        <span class="project-category">School Management</span>
                        <h4>Smart School</h4>
                    </div>
                    <div class="portfolio-actions">
                        <a href="assets/img/portfolio/smartschool.png" class="glightbox portfolio-link">
                        <i class="bi bi-plus-lg"></i>
                        </a>
                        <a href="https://smartschool.com.pk" target="_blank" class="portfolio-details">
                        <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    </div>
                </div>
                <div class="portfolio-meta">
                    <div class="project-tags">
                        <span class="tag">Laravel</span>
                        <span class="tag">PHP</span>
                        <span class="tag">MySql</span>
                        <span class="tag">GIT</span>
                        <span class="tag">JQUERY</span>
                    </div>
                    <div class="project-year">2025</div>
                </div>
                </div>
            </div>
    
            <!-- ArmixTracer -->
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-gps">
                <div class="portfolio-card">
                <div class="portfolio-image-container">
                    <img src="assets/img/portfolio/armixtracer.png" alt="ArmixTracer Project" class="img-fluid" loading="lazy">
                    <div class="portfolio-overlay">
                    <div class="portfolio-info">
                        <span class="project-category">GPS Tracking</span>
                        <h4>ArmixTracer</h4>
                    </div>
                    <div class="portfolio-actions">
                        <a href="assets/img/portfolio/armixtracer.png" class="glightbox portfolio-link">
                        <i class="bi bi-plus-lg"></i>
                        </a>
                        <a href="https://armixtrack.com/" target="_blank" class="portfolio-details">
                        <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    </div>
                </div>
                <div class="portfolio-meta">
                    <div class="project-tags">
                        <span class="tag">Laravel</span>
                        <span class="tag">PHP</span>
                        <span class="tag">MySql</span>
                        <span class="tag">GIT</span>
                        <span class="tag">JQUERY</span>
                        <span class="tag">API</span>
                    </div>
                    <div class="project-year">2024</div>
                </div>
                </div>
            </div>
    
            <!-- Metaflex GLP -->
            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-ecommerce">
                <div class="portfolio-card">
                <div class="portfolio-image-container">
                    <img src="assets/img/portfolio/metaflex.png" alt="Metaflex GLP Project" class="img-fluid" loading="lazy">
                    <div class="portfolio-overlay">
                    <div class="portfolio-info">
                        <span class="project-category">E-Commerce</span>
                        <h4>Metaflex GLP</h4>
                    </div>
                    <div class="portfolio-actions">
                        <a href="assets/img/portfolio/metaflex.png" class="glightbox portfolio-link">
                        <i class="bi bi-plus-lg"></i>
                        </a>
                        <a href="https://www.getmetaflexglp.com" target="_blank" class="portfolio-details">
                        <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    </div>
                </div>
                <div class="portfolio-meta">
                    <div class="project-tags">
                    <span class="tag">Laravel</span>
                    <span class="tag">PHP</span>
                    <span class="tag">MySql</span>
                    <span class="tag">GIT</span>
                    <span class="tag">JQUERY</span>
                    <span class="tag">Bootstrap</span>
                    </div>
                    <div class="project-year">2024</div>
                </div>
                </div>
            </div>
    
            </div>
    
        </div>
    
        <div class="portfolio-bottom" data-aos="fade-up" data-aos-delay="400">
            <div class="row align-items-center">
            <div class="col-lg-8">
                <h3>Like what you see?</h3>
                <p>Interested in building a project like these? Let's collaborate to turn your ideas into digital solutions.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="#contact" class="btn btn-accent">Let's Work Together</a>
            </div>
            </div>
        </div>
    
        </div>
    
    </section><!-- /Portfolio Section -->
  

    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span class="subtitle">Contact</span>
        <h2>Contact</h2>
        <p>Feel free to reach out for projects, collaborations, or general inquiries. I usually respond within a few hours.</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4">
            <div class="info-item">
              <div class="icon-wrapper">
                <i class="bi bi-geo-alt"></i>
              </div>
              <div>
                <h3>Address</h3>
                <p>Lahore Punjab Pakistan</p>
              </div>
            </div>

            <div class="info-item">
              <div class="icon-wrapper">
                <i class="bi bi-telephone"></i>
              </div>
              <div>
                <h3>Call Me</h3>
                <p>+9203074996989</p>
              </div>
            </div>

            <div class="info-item">
              <div class="icon-wrapper">
                <i class="bi bi-envelope"></i>
              </div>
              <div>
                <h3>Email Me</h3>
                <p>mismailwatto195@gmail.com</p>
              </div>
            </div>

          </div>

          <div class="col-lg-8">
            <form id="contactForm" method="POST">
                @csrf
                <div class="row gy-4">
                    <div class="col-md-6">
                        <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                    </div>
                    <div class="col-md-6">
                        <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                    </div>
                    <div class="col-md-12">
                        <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                    </div>
                    <div class="col-md-12">
                        <textarea name="message" rows="6" class="form-control" placeholder="Message" required></textarea>
                    </div>
                    <div class="col-md-12 text-center">
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </div>
                </div>
            </form>
            <div id="formMessage" class="mt-3"></div>
          </div>

        </div>

      </div>

    </section><!-- /Contact Section -->
@endsection