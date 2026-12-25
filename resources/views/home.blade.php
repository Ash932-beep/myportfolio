
@extends('layouts.app')

@section('title', 'Home | My Portfolio')

@section('content')

<nav class="navbar">
    <div class="container nav-content">
        <a href="#" class="logo">A<span>.</span></a>

        <div class="nav-links">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#skills">Skills</a>
            <a href="#projects">Projects</a>
            <a href="#contact">Contact</a>
        </div>

        <a href="#contact" class="nav-button">Let's Talk ↗</a>
    </div>
</nav>

<section class="hero" id="home">
    <div class="container hero-content">

        <div class="hero-text">
            <div class="availability">
                <span class="status-dot"></span>
                Available for opportunities
            </div>

            <p class="intro">HELLO, I'M</p>

            <h1>Ahmad Aizam<br>
                <span>Atrash.</span>
            </h1>

            <h2>Junior Web Developer</h2>

            <p class="hero-description">
                I enjoy building websites and digital solutions.
                Passionate about programming, web development
                and creating meaningful digital experiences.
            </p>

            <div class="hero-buttons">
                <a href="#projects" class="primary-button">
                    Explore My Work ↗
                </a>

                <a href="#about" class="secondary-button">
                    More About Me
                </a>
            </div>

            <div class="social-links">
                <a href="#">GitHub ↗</a>
                <a href="#">LinkedIn ↗</a>
                <a href="mailto:your@email.com">Email ↗</a>
            </div>
        </div>

        <div class="hero-visual">
            <div class="visual-card">
                <div class="code-top">
                    <span></span>
                    <span></span>
                    <span></span>
                    <p>developer.php</p>
                </div>

                <div class="code-content">
                    <p><span class="code-purple">class</span> Developer</p>
                    <p>{</p>
                    <p class="indent"><span class="code-blue">public</span> $name = <span class="code-green">"Ahmad"</span>;</p>
                    <p class="indent"><span class="code-blue">public</span> $role = <span class="code-green">"Web Developer"</span>;</p>
                    <p class="indent"><span class="code-blue">public</span> $passion = <span class="code-green">"Coding"</span>;</p>
                    <br>
                    <p class="indent"><span class="code-purple">function</span> create()</p>
                    <p class="indent">{</p>
                    <p class="indent2"><span class="code-purple">return</span> <span class="code-green">"Ideas into reality"</span>;</p>
                    <p class="indent">}</p>
                    <p>}</p>
                </div>

                <div class="visual-footer">
                    <span>● PHP Developer</span>
                    <span>UTF-8</span>
                </div>
            </div>

            <div class="floating-tag">✦ Always Learning</div>
        </div>

    </div>
</section>


<section class="about-section" id="about">
    <div class="container">

        <div class="about-heading">
            <p class="section-label">01 / ABOUT ME</p>
            <h2>Get to know <span>me.</span></h2>
            <p class="about-subtitle">
                A little introduction about who I am and what I do.
            </p>
        </div>

        <div class="about-grid">

            <div class="about-left">
                <div class="about-card">
                    <p class="about-greeting">HELLO THERE! 👋</p>

                    <h3>
                        I'm Ahmad Aizam Atrash,
                        an aspiring web developer.
                    </h3>

                    <p>
                        I am a Diploma in Digital Technology graduate
                        from Politeknik Sultan Mizan Zainal Abidin
                        with an interest in web development and
                        software development.
                    </p>

                    <p>
                        I enjoy exploring new technologies, learning
                        programming languages and developing digital
                        solutions. Through my academic projects and
                        internship experience, I have gained exposure
                        to website development, application development
                        and database management.
                    </p>

                    <p>
                        I am always looking for opportunities to
                        improve my technical skills, gain experience
                        and grow as a developer.
                    </p>
                </div>
            </div>

            <div class="about-right">

                <div class="info-card">
                    <span class="info-number">01</span>
                    <div>
                        <h4>Education</h4>
                        <p>Diploma in Digital Technology</p>
                        <small>Politeknik Sultan Mizan Zainal Abidin</small>
                    </div>
                </div>

                <div class="info-card">
                    <span class="info-number">02</span>
                    <div>
                        <h4>Career Interest</h4>
                        <p>Web & Software Development</p>
                        <small>Building digital solutions</small>
                    </div>
                </div>

                <div class="info-card">
                    <span class="info-number">03</span>
                    <div>
                        <h4>Experience</h4>
                        <p>Web Developer Intern</p>
                        <small>Appvolusi Sdn. Bhd.</small>
                    </div>
                </div>

                <div class="info-card">
                    <span class="info-number">04</span>
                    <div>
                        <h4>Personal Interest</h4>
                        <p>Technology & Programming</p>
                        <small>Continuous learning and improvement</small>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

<!-- SKILLS SECTION -->

<section class="skills-section" id="skills">
    <div class="container">

        <div class="skills-heading">
            <p class="section-label">02 / MY SKILLS</p>
            <h2>Tools & Technologies <span>I Work With.</span></h2>
            <p>
                Technologies and tools I have learned and used
                throughout my academic journey and projects.
            </p>
        </div>

        <div class="skills-grid">

            <!-- Programming Languages -->
            <div class="skill-category">
                <div class="skill-category-header">
                    <span class="category-icon">01</span>
                    <div>
                        <h3>Programming Languages</h3>
                        <p>Languages I have learned</p>
                    </div>
                </div>

                <div class="skill-list">
                    <div class="skill-item">
                        <span class="skill-icon">P</span>
                        <span>Python</span>
                    </div>

                    <div class="skill-item">
                        <span class="skill-icon">C++</span>
                        <span>C++</span>
                    </div>

                    <div class="skill-item">
                        <span class="skill-icon">J</span>
                        <span>Java</span>
                    </div>

                    <div class="skill-item">
                        <span class="skill-icon">VB</span>
                        <span>Visual Basic</span>
                    </div>

                    <div class="skill-item">
                        <span class="skill-icon">PHP</span>
                        <span>PHP</span>
                    </div>
                </div>
            </div>

            <!-- Web Development -->
            <div class="skill-category">
                <div class="skill-category-header">
                    <span class="category-icon">02</span>
                    <div>
                        <h3>Development</h3>
                        <p>Web & application development</p>
                    </div>
                </div>

                <div class="skill-list">
                    <div class="skill-item">
                        <span class="skill-icon">L</span>
                        <span>Laravel</span>
                    </div>

                    <div class="skill-item">
                        <span class="skill-icon">H</span>
                        <span>HTML</span>
                    </div>

                    <div class="skill-item">
                        <span class="skill-icon">C</span>
                        <span>CSS</span>
                    </div>

                    <div class="skill-item">
                        <span class="skill-icon">JS</span>
                        <span>JavaScript</span>
                    </div>

                    <div class="skill-item">
                        <span class="skill-icon">A</span>
                        <span>Android Studio</span>
                    </div>

                    <div class="skill-item">
                        <span class="skill-icon">W</span>
                        <span>WordPress</span>
                    </div>
                </div>
            </div>

            <!-- Tools -->
            <div class="skill-category">
                <div class="skill-category-header">
                    <span class="category-icon">03</span>
                    <div>
                        <h3>Tools & Software</h3>
                        <p>Tools I use for development</p>
                    </div>
                </div>

                <div class="skill-list">
                    <div class="skill-item">
                        <span class="skill-icon">V</span>
                        <span>Visual Studio Code</span>
                    </div>

                    <div class="skill-item">
                        <span class="skill-icon">M</span>
                        <span>MySQL</span>
                    </div>

                    <div class="skill-item">
                        <span class="skill-icon">G</span>
                        <span>GitHub</span>
                    </div>

                    <div class="skill-item">
                        <span class="skill-icon">MS</span>
                        <span>Microsoft Office</span>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- PROJECTS SECTION -->

<section id="projects" class="projects-section">
    <div class="projects-container">

        <!-- Section Heading -->
        <div class="projects-heading">
            <div>
                <span class="section-label">MY PORTFOLIO</span>
                <h2>Featured Projects<span>.</span></h2>
                <p>Some projects I've worked on during my studies and internship.</p>
            </div>

            <div class="project-count">
                <h3>05</h3>
                <span>Projects</span>
            </div>
        </div>

        <!-- Featured Project: HRMS -->
        <div class="featured-project">

            <div class="featured-preview hrms-preview">
                <div class="preview-top">
                    <span>MY PROJECT</span>
                    <span>01 / 05</span>
                </div>

                <div class="hrms-window">
                    <div class="window-header">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>

                    <div class="window-content">
                        <div class="fake-sidebar"></div>

                        <div class="fake-dashboard">
                            <div class="fake-heading"></div>

                            <div class="fake-stats">
                                <div></div>
                                <div></div>
                                <div></div>
                            </div>

                            <div class="fake-table"></div>
                            <div class="fake-table short"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="featured-info">
                <span class="project-status in-progress">
                    In Progress
                </span>

                <span class="project-category">PERSONAL PROJECT</span>

                <h3>HRMS – Leave Management System</h3>

                <p>
                    A web-based leave management system developed to
                    manage employee leave applications, approvals and
                    leave records through different user roles.
                </p>

                <div class="project-tech">
                    <span>Laravel</span>
                    <span>PHP</span>
                    <span>MySQL</span>
                    <span>HTML</span>
                    <span>CSS</span>
                </div>

                <div class="project-note">
                    <i class="fas fa-code"></i>
                    Currently under development
                </div>
            </div>

        </div>

        <!-- Other Projects -->
        <div class="project-grid">

            <!-- MyCoSec -->
            <div class="project-card">
                <div class="project-card-preview mycosec-preview">
                    <span class="preview-number">02</span>
                    <i class="fas fa-building"></i>
                    <h3>MyCoSec</h3>
                    <span>Corporate Management System</span>
                </div>

                <div class="project-card-content">
                    <span class="project-status internship">
                        Internship Project
                    </span>

                    <h3>MyCoSec</h3>

                    <p>
                        A corporate secretarial management system.
                        Involved in selected development and interface
                        related tasks during internship.
                    </p>

                    <div class="project-tech">
                        <span>Laravel</span>
                        <span>PHP</span>
                        <span>MySQL</span>
                    </div>
                </div>
            </div>

            <!-- GotKimchi -->
            <div class="project-card">
                <div class="project-card-preview gotkimchi-preview">
                    <span class="preview-number">03</span>
                    <i class="fas fa-store"></i>
                    <h3>GotKimchi</h3>
                    <span>Korean Food Website</span>
                </div>

                <div class="project-card-content">
                    <span class="project-status live">
                        Live Website
                    </span>

                    <h3>GotKimchi Website</h3>

                    <p>
                        A product-focused website for a Korean food
                        business, featuring product information,
                        website content and shop pages.
                    </p>

                    <div class="project-tech">
                        <span>WordPress</span>
                        <span>Elementor</span>
                        <span>Web Design</span>
                    </div>

                    <a href="https://gotkimchiv2.avsandbox.site/"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="project-link">
                        View Website <i class="fas fa-arrow-up-right-from-square"></i>
                    </a>
                </div>
            </div>

            <!-- Olek Salai -->
            <div class="project-card">
                <div class="project-card-preview olek-preview">
                    <span class="preview-number">04</span>
                    <i class="fas fa-utensils"></i>
                    <h3>Olek Salai</h3>
                    <span>Traditional Food Website</span>
                </div>

                <div class="project-card-content">
                    <span class="project-status internship">
                        Internship Project
                    </span>

                    <h3>Olek Salai Website</h3>

                    <p>
                        A traditional food business website designed
                        to showcase smoked meat products and highlight
                        the brand's heritage identity.
                    </p>

                    <div class="project-tech">
                        <span>WordPress</span>
                        <span>Elementor</span>
                        <span>Web Design</span>
                    </div>
                </div>
            </div>

            <!-- GLEADS -->
            <div class="project-card">
                <div class="project-card-preview gleads-preview">
                    <span class="preview-number">05</span>
                    <i class="fas fa-microchip"></i>
                    <h3>GLEADS</h3>
                    <span>Gas Leakage Detection System</span>
                </div>

                <div class="project-card-content">
                    <span class="project-status academic">
                        Academic Project
                    </span>

                    <h3>GLEADS – Gas Leakage Detection</h3>

                    <p>
                        An IoT-based gas leakage detection system
                        using sensors, an alarm, an LCD display
                        and Firebase monitoring.
                    </p>

                    <div class="project-tech">
                        <span>ESP32</span>
                        <span>Firebase</span>
                        <span>IoT</span>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>


<!-- Contact Section -->
<section class="contact section" id="contact">
    <div class="container">

        <div class="section-heading">
            <span class="section-subtitle">GET IN TOUCH</span>
            <h2>Let's Connect</h2>
            <p>
                Have a project, opportunity or just want to say hello?
                Feel free to reach out.
            </p>
        </div>

        <div class="contact-container">

            <!-- Left Content -->
            <div class="contact-intro">
                <span class="contact-tag">CONTACT ME</span>

                <h3>
                    Let's work<br>
                    <span>together.</span>
                </h3>

                <p>
                    I'm always open to discussing new opportunities,
                    creative ideas and projects.
                </p>

                <div class="contact-socials">
                    <a href="https://www.tiktok.com/@aaashhh04_?"
                       target="_blank" rel="noopener noreferrer"
                       aria-label="TikTok">
                        <i class="fab fa-tiktok"></i>
                    </a>

                    <a href="https://www.instagram.com/_ejammm/"
                       target="_blank" rel="noopener noreferrer"
                       aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>

                    <a href="https://www.threads.net/@_ejammm"
                       target="_blank" rel="noopener noreferrer"
                       aria-label="Threads">
                        <i class="fab fa-threads"></i>
                    </a>
                </div>

                <span class="social-caption">FOLLOW ME ON SOCIAL MEDIA</span>
            </div>

            <!-- Right Contact Details -->
            <div class="contact-details">

                <h3>Contact Information</h3>

                <a href="mailto:aizamahmad231@gmail.com"
                   class="contact-detail-item">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <span>Email</span>
                        <h4>aizamahmad231@gmail.com</h4>
                    </div>
                    <i class="fas fa-arrow-up-right-from-square contact-arrow"></i>
                </a>

                <a href="https://wa.me/60167327527"
                   class="contact-detail-item"
                   target="_blank" rel="noopener noreferrer">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <span>Phone / WhatsApp</span>
                        <h4>Let's talk on WhatsApp</h4>
                    </div>
                    <i class="fas fa-arrow-up-right-from-square contact-arrow"></i>
                </a>

                <div class="contact-detail-item">
                    <div class="contact-icon">
                        <i class="fas fa-location-dot"></i>
                    </div>
                    <div>
                        <span>Location</span>
                        <h4>Selangor, Malaysia</h4>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>


@endsection
