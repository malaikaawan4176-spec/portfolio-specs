<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Malaika Sajid | Professional Portfolio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --accent: #fc4c02; /* Alime Style Orange Accent */
            --dark: #111111;
            --light-grey: #f5f7fa;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #555;
            overflow-x: hidden;
        }

        /* Navigation - Alime Style */
        .navbar {
            padding: 25px 0;
            transition: all 0.5s;
            background: transparent;
        }
        .navbar.sticky {
            padding: 15px 0;
            background: #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .navbar-brand { font-weight: 700; color: var(--dark) !important; letter-spacing: 2px; }
        .nav-link { font-weight: 500; color: var(--dark) !important; margin-left: 20px; text-transform: uppercase; font-size: 13px; }

        /* Hero Section */
        .hero {
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1497215728101-856f4ea42174?ixlib=rb-4.0.3&auto=format&fit=crop&w=1740&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            color: #fff;
            text-align: center;
        }
        .hero-text h1 { font-size: clamp(2.5rem, 6vw, 5rem); font-weight: 700; margin-bottom: 20px; }
        .hero-text p { font-size: 18px; letter-spacing: 3px; text-transform: uppercase; margin-bottom: 40px; }

        /* Profile Image - Fixed Size */
        .profile-container {
            margin-top: -100px;
            position: relative;
            z-index: 10;
        }
        .profile-img {
            width: 250px;
            height: 250px;
            border-radius: 50%;
            border: 10px solid #fff;
            object-fit: cover;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        /* Sections Styling */
        section { padding: 100px 0; }
        .section-heading { text-align: center; margin-bottom: 70px; }
        .section-heading h2 { font-weight: 700; font-size: 36px; color: var(--dark); position: relative; }
        .section-heading h2::after { content: ''; display: block; width: 50px; height: 3px; background: var(--accent); margin: 15px auto; }

        /* Skill Grid - Alime Style */
        .skill-item {
            position: relative;
            overflow: hidden;
            border-radius: 0;
            margin-bottom: 30px;
            height: 350px;
        }
        .skill-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }
        .skill-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.7);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: 0.5s;
            color: #fff;
            padding: 20px;
            text-align: center;
        }
        .skill-item:hover .skill-overlay { opacity: 1; }
        .skill-item:hover .skill-img { transform: scale(1.1); }

        /* Experience Card */
        .exp-card {
            background: #fff;
            padding: 40px;
            border-bottom: 3px solid var(--accent);
            box-shadow: 0 5px 25px rgba(0,0,0,0.05);
            transition: 0.3s;
        }
        .exp-card:hover { transform: translateY(-5px); }

        /* Button */
        .alime-btn {
            background: var(--accent);
            color: #fff;
            padding: 15px 40px;
            border-radius: 0;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 2px;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }
        .alime-btn:hover { background: var(--dark); color: #fff; }

        /* Footer */
        footer { background: var(--dark); color: #fff; padding: 50px 0; text-align: center; }
        .social-icons a { color: #fff; margin: 0 15px; font-size: 20px; transition: 0.3s; }
        .social-icons a:hover { color: var(--accent); }

        @media (max-width: 768px) {
            .hero-text h1 { font-size: 3rem; }
            .profile-img { width: 180px; height: 180px; }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="#">MALAIKA SAJID.</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="fas fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#skills">Portfolio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#experience">Experience</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <div class="hero-text" data-aos="fade-up">
                <p>QA Engineer & Project Lead</p>
                <h1>Quality is not an act,<br> it is a habit.</h1>
                <a href="#about" class="alime-btn">Discover More</a>
            </div>
        </div>
    </section>

    <div class="container text-center profile-container">
        <img src="{{ asset('images/mala.png') }}" alt="Malaika Sajid" class="profile-img" data-aos="zoom-in">
    </div>

    <section id="about">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center" data-aos="fade-up">
                    <div class="section-heading">
                        <h2>My Story</h2>
                    </div>
                    <p class="lead">I am a graduate of <strong>University of Education Lahore (CGPA 3.35)</strong>, specializing in software quality assurance and team leadership. With a deep focus on Manual Testing and UAT, I bridge the gap between complex requirements and flawless execution.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="skills" class="bg-light">
        <div class="container">
            <div class="section-heading" data-aos="fade-up">
                <h2>My Expertise</h2>
            </div>
            <div class="row g-0">
                <div class="col-md-4 col-sm-6" data-aos="fade-up">
                    <div class="skill-item">
                        <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=600" class="skill-img" alt="QA">
                        <div class="skill-overlay">
                            <h4>QA Testing</h4>
                            <p>Manual, Regression & UAT Testing</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="skill-item">
                        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=600" class="skill-img" alt="Management">
                        <div class="skill-overlay">
                            <h4>Project Lead</h4>
                            <p>Agile, Scrum & Sprint Planning</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="skill-item">
                        <img src="https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=600" class="skill-img" alt="FYP">
                        <div class="skill-overlay">
                            <h4>FYP (BIT)</h4>
                            <p>SDLC Management & Documentation</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="experience">
        <div class="container">
            <div class="section-heading" data-aos="fade-up">
                <h2>Work Journey</h2>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="exp-card mb-4" data-aos="fade-left">
                        <div class="d-flex justify-content-between">
                            <h4 class="fw-bold">Project Lead & QA Specialist</h4>
                            <span class="text-muted">2025 - Present</span>
                        </div>
                        <p class="text-primary fw-bold">5D Solutions – Rawalpindi</p>
                        <p>Leading international QA workflows, bug tracking in Jira, and coordinating cross-functional sprints.</p>
                    </div>
                    <div class="exp-card" data-aos="fade-left" data-aos-delay="100">
                        <div class="d-flex justify-content-between">
                            <h4 class="fw-bold">QA Intern</h4>
                            <span class="text-muted">May 2025 - Sept 2025</span>
                        </div>
                        <p class="text-primary fw-bold">Software Quality Assurance</p>
                        <p>Executed over 100 manual test cases and documented bug lifecycle processes.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="bg-light">
        <div class="container">
            <div class="section-heading" data-aos="fade-up">
                <h2>Get In Touch</h2>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-6 text-center">
                    <p class="mb-5">I am available for senior QA roles and Project Leadership opportunities. Let's discuss your next project.</p>
                    <a href="mailto:Malaikaawan4176@gmail.com" class="alime-btn mb-4">Email Malaika</a>
                    <div class="social-icons mt-4">
                        <a href="https://www.linkedin.com/in/malaika-awan-7503a630b"><i class="fab fa-linkedin-in text-dark"></i></a>
                        <a href="https://github.com/malaikaawan4176-spec"><i class="fab fa-github text-dark"></i></a>
                        <a href="tel:+923361987504"><i class="fas fa-phone text-dark"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p class="mb-0">&copy; 2026 Malaika Sajid | Professional QA Portfolio | UE Lahore BIT Graduate</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });

        // Sticky Nav Effect
        window.onscroll = function() {
            var nav = document.getElementById('mainNav');
            if (window.pageYOffset > 100) {
                nav.classList.add("sticky");
            } else {
                nav.classList.remove("sticky");
            }
        };
    </script>
</body>
</html>