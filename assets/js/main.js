/**
 * Main JS - Cursor Animation and UI interactions
 */

document.addEventListener('DOMContentLoaded', () => {
    const cursorDot = document.querySelector(".cursor-dot");
    const cursorOutline = document.querySelector(".cursor-outline");

    if (!cursorDot || !cursorOutline) return;

    // Theme Toggle Logic
    const themeToggle = document.querySelector('.theme-toggle');
    const currentTheme = localStorage.getItem('theme');

    if (currentTheme === 'dark') {
        document.body.classList.add('dark-mode');
        if (themeToggle) themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
    }

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            const theme = document.body.classList.contains('dark-mode') ? 'dark' : 'light';
            localStorage.setItem('theme', theme);
            themeToggle.innerHTML = theme === 'dark' ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
        });
    }

    // Scroll Progress logic
    const scrollProgress = document.querySelector('.scroll-progress');
    window.addEventListener('scroll', () => {
        const totalHeight = document.body.scrollHeight - window.innerHeight;
        const progress = (window.pageYOffset / totalHeight) * 100;
        if (scrollProgress) scrollProgress.style.width = `${progress}%`;
    });

    // Remove Preloader
    const preloader = document.getElementById('preloader');
    if (preloader) {
        window.addEventListener('load', () => {
            preloader.style.opacity = '0';
            setTimeout(() => {
                preloader.style.visibility = 'hidden';
            }, 500);
        });

        // Safety timeout
        setTimeout(() => {
            if (preloader.style.visibility !== 'hidden') {
                preloader.style.opacity = '0';
                preloader.style.visibility = 'hidden';
            }
        }, 3000);
    }

    // Image Reveal on Scroll
    const observerOptions = {
        threshold: 0.1
    };

    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate__animated', entry.target.dataset.animation || 'animate__fadeInUp');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.reveal-on-scroll').forEach(el => {
        imageObserver.observe(el);
    });

    // Welcome Toast initialization
    const welcomeToastEl = document.getElementById('welcomeToast');
    if (welcomeToastEl) {
        const toast = new bootstrap.Toast(welcomeToastEl, { delay: 5000 });
        setTimeout(() => {
            toast.show();
        }, 3000);
    }

    // Cursor Logic (Existing)
    let mouseX = 0;
    let mouseY = 0;
    let outlineX = 0;
    let outlineY = 0;

    window.addEventListener("mousemove", (e) => {
        mouseX = e.clientX;
        mouseY = e.clientY;

        // Dot follows cursor exactly
        cursorDot.style.left = `${mouseX}px`;
        cursorDot.style.top = `${mouseY}px`;
    });

    const animateOutline = () => {
        // Smooth easing for the outline
        outlineX += (mouseX - outlineX) * 0.15;
        outlineY += (mouseY - outlineY) * 0.15;

        cursorOutline.style.left = `${outlineX}px`;
        cursorOutline.style.top = `${outlineY}px`;

        requestAnimationFrame(animateOutline);
    };

    animateOutline();

    // Hover effect for links and buttons
    const interactiveElements = document.querySelectorAll('a, button, .btn, .card, .clickable, .form-control');

    interactiveElements.forEach(el => {
        el.addEventListener('mouseenter', () => {
            cursorOutline.classList.add('cursor-hover');
        });

        el.addEventListener('mouseleave', () => {
            cursorOutline.classList.remove('cursor-hover');
        });
    });


    // Click effect (modified to not interfere with standard clicks)
    window.addEventListener('mousedown', () => {
        if(cursorOutline) cursorOutline.style.transform = 'translate(-50%, -50%) scale(0.8)';
    });

    window.addEventListener('mouseup', () => {
        if(cursorOutline) cursorOutline.style.transform = 'translate(-50%, -50%) scale(1)';
    });

    // Back To Top Button Logic
    const backToTopBtn = document.getElementById('backToTop');
    
    if(backToTopBtn) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTopBtn.classList.add('show');
            } else {
                backToTopBtn.classList.remove('show');
            }
        });

        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
});
