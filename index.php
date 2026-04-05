<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yuvak | Portfolio</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <a href="#" class="logo">
            <div class="logo-icon">Y</div>
            Yuvak
        </a>

        <div class="nav-right">
            <nav id="nav-menu">
                <a href="#home" class="active">Home</a>
                <a href="#about">About</a>
                <a href="#experience">Experience</a>
                <a href="#skills">Skills</a>
                <a href="#contact" class="btn nav-btn">Contact</a>
            </nav>
            <button id="theme-toggle" class="theme-toggle" aria-label="Toggle Dark Mode">
                <i class="fas fa-moon"></i>
            </button>
        </div>
    </header>

    <div class="container">
        
        <!-- HERO SECTION (GRID) -->
        <section id="home" class="hero">
            <div class="hero-left">
                <h1>Hello, I'm<br>Yuvak Ratnaparkhi</h1>
                <h2 class="sub-heading">Computer Science Student & Aspiring Developer</h2>

                <p class="hero-desc">
                    Building responsive web experiences and data-driven solutions. 
                    I am passionate about <span class="highlight">Web Development</span>, 
                    <span class="highlight">Data Analytics</span>, 
                    <span class="highlight">Machine Learning</span> & <span class="highlight">DSA</span>.                
                </p>
                <div>
                    <a href="#contact" class="btn">Say Hello!</a>
                </div>
            </div>
            
            <div class="hero-right">
                <div class="image-wrapper">
                    <!-- Clean, small circular image with gradient ring -->
                    <img src="profile_image.jpeg" alt="Yuvak Portrait" class="hero-img">
                </div>
            </div>
        </section>

        <!-- ABOUT SECTION -->
        <section id="about" class="about">
            <h2 class="section-title">About Me.</h2>
            <div class="section-desc">
                <p>
                    I’m a Computer Science student based in India who loves the process of building things for the web. I enjoy the challenge of making sure a website looks great while also performing reliably under the hood, whether I'm designing modern interfaces.
                </p> <br>
                <p>
                    Right now, I am primarily focusing on mastering Data Structures and Algorithms (DSA) to sharpen my problem-solving skills. When I’m not practicing logic, I’m usually exploring how data and machine learning can make my applications smarter and more helpful.
                </p>
            </div>
            
            <div class="education-section mt-50">
                <div class="subsection-header mb-20">
                    <h3 class="subsection-title">Education</h3>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-icon">
                        <i class="fas fa-university" style="color: var(--accent);"></i>
                    </div>
                    <div class="timeline-content">
                        <h4>Rashtrasant Tukadoji Maharaj Nagpur University (RTMNU)</h4>
                        <p class="timeline-subtitle">Bachelor of Technology</p>
                        <p class="timeline-date">2023 – Present</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-icon">
                        <i class="fas fa-graduation-cap" style="color: var(--accent);"></i>
                    </div>
                    <div class="timeline-content">
                        <h4>Yeshwantrao Chavan College of Engineering - YCCE</h4>
                        <p class="timeline-date">2023 – Present</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- EXPERIENCE SECTION -->
        <section id="experience" class="experience">
            <h2 class="section-title">Experience</h2>
            
            <div class="experience-list mt-50">
                <div class="timeline-item">
                    <div class="timeline-icon bg-owl"><i class="fas fa-robot"></i></div>
                    <div class="timeline-content">
                        <h4>AI/ML Research Intern</h4>
                        <p class="timeline-subtitle">Overload Ware Labs Ai (Owl Ai) · Internship</p>
                        <p class="timeline-date">Feb 2026 - Present · 2 mos<br>Remote</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-icon bg-apex"><i class="fas fa-chart-line"></i></div>
                    <div class="timeline-content">
                        <h4>Data Analyst</h4>
                        <p class="timeline-subtitle">ApexPlanet Software Pvt Ltd · Internship</p>
                        <p class="timeline-date">Feb 2026 - Present · 2 mos<br>Remote</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-icon bg-maincrafts"><i class="fas fa-cube"></i></div>
                    <div class="timeline-content">
                        <h4>Java Full Stack Developer</h4>
                        <p class="timeline-subtitle">Main Crafts Technology · Internship</p>
                        <p class="timeline-date">Jan 2026 · 1 mo<br>Remote</p>
                        <p class="timeline-skills"><i class="fas fa-gem"></i> Spring Boot, Java and +3 skills</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-icon bg-internpe"><i class="fas fa-laptop-code"></i></div>
                    <div class="timeline-content">
                        <h4>Web Developer</h4>
                        <p class="timeline-subtitle">InternPe · Internship</p>
                        <p class="timeline-date">Jun 2025 - Jul 2025 · 2 mos<br>Remote</p>
                        <p class="timeline-skills"><i class="fas fa-gem"></i> HTML, Cascading Style Sheets (CSS) and +1 skill</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SKILLS SECTION -->
        <section id="skills" class="skills-dark">
            <h2 class="skills-title">What I do</h2>
            <p class="skills-desc text-center">I am doing Bachelor's in Software engineering and I will graduate in the near future. I am a Web Developer and currently working on various projects.</p>
            
            <div class="skills-container">
                <div class="skills-sidebar">
                    <div class="skills-vertical-text">Skills</div>
                    <div class="skills-line"></div>
                </div>
                
                <div class="skills-grid-dark">
                    <div class="skill-box"><i class="fab fa-html5 skill-icon html-color"></i><p>HTML</p></div>
                    <div class="skill-box"><i class="fab fa-css3-alt skill-icon css-color"></i><p>CSS</p></div>
                    <div class="skill-box"><i class="fab fa-js skill-icon js-color"></i><p>JAVASCRIPT</p></div>
                    <div class="skill-box"><i class="fab fa-java skill-icon java-color"></i><p>JAVA</p></div>
                    <div class="skill-box"><i class="fas fa-database skill-icon sql-color"></i><p>MYSQL</p></div>
                    <div class="skill-box"><i class="fas fa-leaf skill-icon spring-color"></i><p>SPRING BOOT</p></div>
                    <div class="skill-box"><i class="fas fa-project-diagram skill-icon maven-color"></i><p>MAVEN</p></div>
                    <div class="skill-box"><i class="fab fa-github skill-icon github-color"></i><p>GITHUB</p></div>
                </div>
            </div>
        </section>

        <!-- EXACT MATCH CONTACT FORM -->
        <section id="contact" class="contact-section">
            <div class="contact-card">
                <div class="contact-header">
                    <h2>Contact Us</h2>
                    <p>Fill out the form below and representative will contact you soon</p>
                </div>
                
                <form action="contact.php" method="POST" class="contact-card-form">
                    <div class="input-stacked-group">
                        <div class="input-row">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" name="name" placeholder="Name" required>
                        </div>
                        <div class="input-row">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" name="email" placeholder="Email" required>
                        </div>
                        <div class="input-row">
                            <!-- Using mobile icon + "Phone" text as requested, mapped to "message" backend var -->
                            <i class="fas fa-mobile-alt input-icon"></i>
                            <input type="text" name="message" placeholder="Phone" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="send-btn">Send Message</button>
                    
                    <div class="contact-footer">
                        <p>You may also call us at +91 9860123456</p>
                    </div>
                </form>
            </div>
        </section>

    </div>

    <footer>
        <div class="footer-content">
            <a href="#" class="logo">
                <div class="logo-icon">Y</div>
                Yuvak Ratnaparkhi
            </a>
            <p>© 2026 Yuvak Ratnaparkhi. All Rights Reserved.</p>
            <div class="footer-socials">
                <a href="https://github.com/yuvak-ratnaparkhi" target="_blank" aria-label="GitHub"><i class="fab fa-github"></i></a>
                <a href="https://www.linkedin.com/in/yuvak-ratnaparkhi/" target="_blank" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
