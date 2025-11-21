<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yogish Aditya - Software Engineer</title>
    
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>💻</text></svg>">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0d1117; /* Even darker background */
            color: #E5E7EB;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0d1117; }
        ::-webkit-scrollbar-thumb { background: #38bdf8; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #0ea5e9; }

        /* Animated Gradient Text */
        .animated-gradient-text {
            background: linear-gradient(90deg, #38bdf8, #818cf8, #f472b6, #38bdf8);
            background-size: 200% 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradient-animation 5s ease infinite;
        }

        @keyframes gradient-animation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Card Styles & Hover Effects */
        .card {
            background-color: #161b22;
            border: 1px solid #30363d;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            will-change: transform;
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 0 25px rgba(56, 189, 248, 0.3);
            border-color: #38bdf8;
        }
        
        .skill-card, .testimonial-card {
            background-color: #161b22;
            border: 1px solid #30363d;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .skill-card:hover, .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 15px rgba(129, 140, 248, 0.2);
        }

        .tag { background-color: #30363d; color: #D1D5DB; }
        .filter-btn.active { background-color: #38bdf8; color: #0d1117; box-shadow: 0 0 10px rgba(56, 189, 248, 0.5); }
        .filter-btn { transition: all 0.3s ease; }

        /* Scroll Animation */
        .reveal { opacity: 0; transform: translateY(30px); transition: opacity 0.8s ease, transform 0.8s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        /* Typing animation cursor */
        .typed-cursor {
            color: #38bdf8;
            font-size: 2rem;
        }

        /* Navbar Enhancements */
        header.transparent {
            background-color: transparent;
            backdrop-filter: none;
            box-shadow: none;
        }
        header {
            transition: background-color 0.4s ease, box-shadow 0.4s ease, backdrop-filter 0.4s ease;
        }
        .nav-link {
            position: relative;
            padding-bottom: 8px; /* Give space for the underline */
            transition: color 0.3s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            background-color: #38bdf8;
            transition: width 0.3s ease-in-out;
        }
        .nav-link:hover {
            color: #E5E7EB; /* Keep it bright on hover */
        }
        .nav-link:hover::after, .nav-link.active::after {
            width: 100%;
        }
        .nav-link.active {
            color: #38bdf8;
            font-weight: 600;
        }
    </style>
</head>
<body class="antialiased">

    <header class="fixed top-0 left-0 right-0 z-50 bg-[#0d1117]/80 backdrop-blur-sm shadow-lg shadow-black/10 transparent">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <a href="#home" class="text-2xl font-bold animated-gradient-text">YA</a>
                <nav class="hidden md:flex space-x-8 text-sm">
                    <a href="#home" class="nav-link text-gray-300">Home</a>
                    <a href="#about" class="nav-link text-gray-300">About</a>
                    <a href="#education" class="nav-link text-gray-300">Education</a>
                    <a href="#skills" class="nav-link text-gray-300">Skills</a>
                    <a href="#portfolio" class="nav-link text-gray-300">Portfolio</a>
                    <!-- <a href="#testimonials" class="nav-link text-gray-300">Testimonials</a> -->
                    <a href="#contact" class="nav-link text-gray-300">Contact</a>
                </nav>
                <button id="mobile-menu-btn" class="md:hidden focus:outline-none">
                    <i data-feather="menu" class="text-white"></i>
                </button>
            </div>
        </div>
        <div id="mobile-menu" class="hidden md:hidden">
            <a href="#home" class="block py-2 px-6 text-sm text-gray-300 hover:bg-gray-800">Home</a>
            <a href="#about" class="block py-2 px-6 text-sm text-gray-300 hover:bg-gray-800">About</a>
            <a href="#education" class="block py-2 px-6 text-sm text-gray-300 hover:bg-gray-800">Education</a>
            <a href="#skills" class="block py-2 px-6 text-sm text-gray-300 hover:bg-gray-800">Skills</a>
            <a href="#portfolio" class="block py-2 px-6 text-sm text-gray-300 hover:bg-gray-800">Portfolio</a>
            <!-- <a href="#testimonials" class="block py-2 px-6 text-sm text-gray-300 hover:bg-gray-800">Testimonials</a> -->
            <a href="#contact" class="block py-2 px-6 text-sm text-gray-300 hover:bg-gray-800">Contact</a>
        </div>
    </header>

    <main>
        <section id="home" class="min-h-screen flex items-center bg-[#0d1117]">
            <div class="container mx-auto px-6 text-center">
                <h1 class="text-4xl md:text-6xl font-extrabold text-white leading-tight">
                    Hi, I'm <span class="animated-gradient-text">Yogish Aditya</span>
                </h1>
                <p class="mt-4 text-2xl text-gray-300">I'm a <span id="typing-text"></span></p>
                <div class="mt-8 flex justify-center space-x-6">
                    <a href="https://id.linkedin.com/in/yogish-aditya-852b32314" class="text-gray-400 hover:text-sky-400 transition-transform transform hover:scale-110">
                        <i data-feather="linkedin" class="w-8 h-8"></i>
                    </a>
                    <a href="https://www.instagram.com/yogdittt/" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-sky-400 transition-transform transform hover:scale-110">
                        <i data-feather="instagram" class="w-8 h-8"></i>
                    </a>
                </div>
                <a href="#portfolio" class="mt-12 inline-block bg-sky-500 text-white font-bold py-3 px-8 rounded-full hover:bg-sky-600 transition-all transform hover:scale-105 shadow-lg shadow-sky-500/20">
                    View My Work
                </a>
            </div>
        </section>

        <section id="about" class="py-20 sm:py-32 reveal">
            <div class="container mx-auto px-6">
                <div class="lg:flex items-center justify-between gap-16">
                    <div class="lg:w-1/2">
                        <h2 class="text-3xl font-bold text-white mb-4">About Me</h2>
                        <p class="text-gray-300 mb-4">
                            Hello! I'm Yogish Aditya, a 17-year-old programmer with a deep interest in software development. I am currently honing my skills at <span class="font-semibold text-sky-400">SMK Budi Luhur Vocational School</span>, where I major in IT Software Engineering.
                        </p>
                        <p class="text-gray-300 mb-6">
                            My journey in programming started with a curiosity for how things work, which quickly grew into a passion for building beautiful and functional websites and applications. I thrive on challenges and am always eager to learn new technologies and improve my craft.
                        </p>
                        <a href="#contact" class="text-sky-400 font-semibold hover:underline">Let's connect &rarr;</a>
                    </div>
                    <div class="lg:w-5/12 mt-10 lg:mt-0">
                        <img src="Assets/pp.jpg" alt="Yogish Aditya Portrait" class="rounded-2xl shadow-2xl w-full">
                    </div>
                </div>
            </div>
        </section>

        <section id="education" class="py-20 sm:py-32 bg-[#0d1117] reveal">
            <div class="container mx-auto px-6">
                <h2 class="text-3xl font-bold text-white text-center mb-16">My Education Journey</h2>
                <div class="relative max-w-2xl mx-auto border-l-2 border-gray-700">
                    <div class="relative mb-8 pl-8">
                        <div class="absolute -left-[11px] top-1 w-5 h-5 rounded-full bg-sky-500 border-4 border-gray-800"></div>
                        
                        <p class="text-sm font-medium text-sky-400">2023 - Present</p>
                        <h3 class="mt-1 text-xl font-bold text-white">SMK Budi Luhur Vocational School</h3>
                        <p class="mt-2 text-gray-300">Pursuing a major in IT Software Engineering, focusing on building a strong foundation in software development principles, web technologies, and database management.</p>
                    </div>

                    <div class="relative pl-8">
                        <div class="absolute -left-[11px] top-1 w-5 h-5 rounded-full bg-gray-700 border-4 border-gray-800"></div>
                        <h3 class="mt-1 text-xl font-bold text-gray-500">Future Endeavors</h3>
                        <p class="mt-2 text-gray-400">Eager to continue my learning journey in Computer Science or a related field at a higher level.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="skills" class="py-20 sm:py-32 bg-[#161b22] reveal">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-3xl font-bold text-white mb-12">My Technical Skills</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 max-w-4xl mx-auto">
                    <div class="skill-card flex flex-col items-center p-6 rounded-xl">
                    <img src="Assets/skills/html.png" alt="">                           <h3 class="text-xl font-semibold text-white">HTML</h3>
                    </div>
                    <div class="skill-card flex flex-col items-center p-6 rounded-xl">
                    <img src="Assets/skills/css.png" alt="">                        
                        <h3 class="text-xl font-semibold text-white">CSS</h3>
                    </div>
                    <div class="skill-card flex flex-col items-center p-6 rounded-xl">
                    <img src="Assets/skills/php.png" alt="">   
                        <h3 class="text-xl font-semibold text-white">PHP</h3>
                    </div>
                    <div class="skill-card flex flex-col items-center p-6 rounded-xl">
                    <img src="Assets/skills/db.png" alt="">   
                        <h3 class="text-xl font-semibold text-white">MySQL</h3>
                    </div>
                </div>
            </div>
        </section>

        <?php include 'portfolio.php'; ?>

        <!-- <section id="testimonials" class="py-20 sm:py-32 bg-[#161b22] reveal">
            <div class="container mx-auto px-6">
                <h2 class="text-3xl font-bold text-white text-center mb-12">What Others Say</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
                    <div class="testimonial-card p-8 rounded-lg">
                        <i data-feather="message-circle" class="w-10 h-10 text-sky-400 mb-4"></i>
                        <p class="text-gray-300 mb-6">"Yogish is an incredibly dedicated and fast-learning programmer. His ability to grasp complex concepts and apply them to projects is truly impressive."</p>
                        <div>
                            <p class="font-bold text-white">A. Teacher</p>
                            <p class="text-sm text-gray-400">IT Teacher, SMK Budi Luhur</p>
                        </div>
                    </div>
                    <div class="testimonial-card p-8 rounded-lg">
                        <i data-feather="message-circle" class="w-10 h-10 text-sky-400 mb-4"></i>
                        <p class="text-gray-300 mb-6">"Working with Yogish was a fantastic experience. He is a great collaborator and brought a lot of creative and technical solutions to our project."</p>
                        <div>
                            <p class="font-bold text-white">B. Classmate</p>
                            <p class="text-sm text-gray-400">Fellow Student</p>
                        </div>
                    </div>
                    <div class="testimonial-card p-8 rounded-lg">
                        <i data-feather="message-circle" class="w-10 h-10 text-sky-400 mb-4"></i>
                        <p class="text-gray-300 mb-6">"He consistently delivers high-quality work and has a keen eye for detail. I would highly recommend him for any web development task."</p>
                        <div>
                            <p class="font-bold text-white">C. Client</p>
                            <p class="text-sm text-gray-400">Freelance Project Client</p>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->

        <section id="contact" class="py-20 sm:py-32 reveal">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-3xl font-bold text-white">Get In Touch</h2>
                <p class="text-gray-300 mt-4 max-w-2xl mx-auto">
                    I'm currently open to new opportunities and collaborations. If you have a project in mind or just want to say hi, feel free to reach out!
                </p>
                <a href="mailto:your.email@example.com" class="mt-8 inline-block bg-gradient-to-r from-sky-500 to-indigo-500 text-white font-bold py-4 px-10 rounded-full hover:from-sky-600 hover:to-indigo-600 transition-all transform hover:scale-105 shadow-lg shadow-sky-500/30">
                    Say Hello
                </a>
            </div>
        </section>
    </main>

    <footer class="bg-[#0d1117] border-t border-gray-800">
        <div class="container mx-auto px-6 py-6 text-center text-gray-400">
            <p>&copy; 2025 Yogish Aditya. All Rights Reserved.</p>
        </div>
    </footer>
    
    <button id="to-top-button" title="Go To Top"
        class="hidden fixed z-50 bottom-10 right-10 p-3 border-0 w-12 h-12 rounded-full shadow-md bg-sky-500 hover:bg-sky-600 text-white text-lg font-semibold transition-all duration-300">
        <i data-feather="arrow-up"></i>
    </button>

<script src="script.js"></script>
</body>
</html>