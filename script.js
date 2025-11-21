        // --- Feather Icons ---
        feather.replace();

        // --- Typing Animation ---
        new Typed('#typing-text', {
            strings: ['Software Engineer', 'Web Developer', 'PHP Enthusiast', 'Problem Solver'],
            typeSpeed: 50,
            backSpeed: 30,
            loop: true,
            backDelay: 2000,
        });

        // --- Mobile Menu ---
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });

        // --- Portfolio Filter ---
        const filterBtns = document.querySelectorAll('.filter-btn');
        const portfolioGrid = document.getElementById('portfolio-grid');
        const portfolioItems = document.querySelectorAll('.portfolio-item');
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const filter = btn.dataset.filter;

                portfolioGrid.style.opacity = 0;
                setTimeout(() => {
                    portfolioItems.forEach(item => {
                        item.style.display = (filter === 'all' || item.dataset.category === filter) ? 'block' : 'none';
                    });
                    portfolioGrid.style.opacity = 1;
                }, 300);
            });
        });
        
        // --- Reveal on Scroll ---
        const revealElements = document.querySelectorAll('.reveal');
        const revealOnScroll = () => {
            const windowHeight = window.innerHeight;
            revealElements.forEach(el => {
                if (el.getBoundingClientRect().top < windowHeight - 100) {
                    el.classList.add('visible');
                }
            });
        };
        window.addEventListener('scroll', revealOnScroll);
        revealOnScroll();

        // --- Back to Top Button ---
        const toTopButton = document.getElementById('to-top-button');
        window.onscroll = () => {
            if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
                toTopButton.classList.remove("hidden");
            } else {
                toTopButton.classList.add("hidden");
            }
        };
        toTopButton.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

        // --- 3D Tilt Effect for Portfolio Cards ---
        function vanillaTilt(element) {
            const card = element;
            card.addEventListener("mousemove", (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const { width, height } = rect;
                const rotateX = (y / height - 0.5) * -15;
                const rotateY = (x / width - 0.5) * 15;
                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-8px)`;
            });
            card.addEventListener("mouseleave", () => {
                card.style.transform = "perspective(1000px) rotateX(0) rotateY(0) translateY(0)";
            });
        }
        document.querySelectorAll('.portfolio-item.card').forEach(vanillaTilt);
        
        // --- Enhanced Navbar on Scroll ---
        const header = document.querySelector('header');
        const navLinks = document.querySelectorAll('nav a.nav-link');
        const sections = document.querySelectorAll('main section[id]');

        const onScroll = () => {
            // Handle background transparency
            if (window.scrollY > 50) {
                header.classList.remove('transparent');
            } else {
                header.classList.add('transparent');
            }

            // Handle active link highlighting
            let currentSection = "";
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                if (pageYOffset >= sectionTop - 70) { // Offset for header height
                    currentSection = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href').includes(currentSection)) {
                    link.classList.add('active');
                }
            });
        };
        // Run on page load and on scroll
        document.addEventListener('DOMContentLoaded', onScroll);
        window.addEventListener('scroll', onScroll);