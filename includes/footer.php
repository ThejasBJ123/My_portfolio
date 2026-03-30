<!-- Newsletter Section -->
<section class="py-5 bg-light border-top <?php echo getSetting('enable_newsletter', '1') == '0' ? 'd-none' : ''; ?>">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h3 class="fw-bold mb-3">Newsletter</h3>
                <p class="text-muted mb-4">Subscribe to receive updates about my latest projects and tech insights.</p>
                <form id="subscribeForm" class="d-flex gap-2 p-1 bg-white rounded-pill shadow-sm border">
                    <input type="email" name="email" class="form-control border-0 bg-transparent px-4" placeholder="Enter your email" required>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Subscribe</button>
                </form>
                <div id="subscribeMsg" class="mt-2 small"></div>

                <script>
                document.getElementById('subscribeForm').addEventListener('submit', function(e) {
                    e.preventDefault();
                    const form = this;
                    const btn = form.querySelector('button');
                    const msg = document.getElementById('subscribeMsg');
                    const originalText = btn.innerHTML;
                    
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    
                    const formData = new FormData(form);
                    
                    fetch('api/subscribe.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            msg.className = 'mt-2 small text-success fw-bold';
                            msg.innerHTML = '<i class="fas fa-check-circle me-1"></i> ' + data.message;
                            form.reset();
                        } else {
                            msg.className = 'mt-2 small text-danger fw-bold';
                            msg.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i> ' + data.message;
                        }
                    })
                    .catch(err => {
                        msg.className = 'mt-2 small text-danger';
                        msg.innerHTML = 'Something went wrong. Please try again.';
                    })
                    .finally(() => {
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                        setTimeout(() => { msg.innerHTML = ''; }, 5000);
                    });
                });
                </script>
            </div>
        </div>
    </div>
</section>

<!-- Animated Wave Footer -->
<div class="footer-wave-container">
    <svg class="footer-waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
        <defs>
            <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
        </defs>
        <g class="parallax">
            <use xlink:href="#gentle-wave" x="48" y="0" fill="rgba(var(--primary-rgb, 0, 123, 255), 0.7)" />
            <use xlink:href="#gentle-wave" x="48" y="3" fill="rgba(var(--primary-rgb, 0, 123, 255), 0.5)" />
            <use xlink:href="#gentle-wave" x="48" y="5" fill="rgba(var(--primary-rgb, 0, 123, 255), 0.3)" />
            <use xlink:href="#gentle-wave" x="48" y="7" fill="var(--footer-bg, #0f172a)" />
        </g>
    </svg>
</div>

<footer class="main-footer py-5 text-white">
    <div class="container">
        <div class="row g-4 mb-5">
            <!-- Brand Column -->
            <div class="col-lg-4">
                <a class="navbar-brand fw-bold mb-4 d-block" href="index.php" style="font-size: 1.5rem;">
                    <span class="text-white"><?php echo getSetting('logo_text_1', 'THEJAS'); ?></span> 
                    <span class="text-primary-light"><?php echo getSetting('logo_text_2', 'BJ'); ?></span>
                </a>
                <p class="text-white-50 mb-4 pe-lg-5">
                    <?php echo getSetting('hero_tagline', 'Crafting high-performance digital solutions with modern aesthetics.'); ?>
                </p>
                <div class="footer-social">
                    <a href="<?php echo getSetting('linkedin_url', '#'); ?>" class="social-btn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="<?php echo getSetting('github_url', '#'); ?>" class="social-btn"><i class="fab fa-github"></i></a>
                    <a href="<?php echo getSetting('twitter_url', '#'); ?>" class="social-btn"><i class="fab fa-twitter"></i></a>
                    <a href="<?php echo getSetting('instagram_url', '#'); ?>" class="social-btn"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-4">
                <h5 class="fw-bold mb-4 text-white">Explore</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Me</a></li>
                    <li><a href="projects.php">Projects</a></li>
                    <li><a href="designs.php">Designs</a></li>
                </ul>
            </div>

            <!-- More Links -->
            <div class="col-lg-2 col-md-4">
                <h5 class="fw-bold mb-4 text-white">Resources</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="blog.php">Blog</a></li>
                    <li><a href="shop.php">Digital Shop</a></li>
                    <li><a href="certificates.php">Certifications</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>

            <!-- Contact/Support -->
            <div class="col-lg-4 col-md-4">
                <h5 class="fw-bold mb-4 text-white">Get in Touch</h5>
                <ul class="list-unstyled contact-info">
                    <li class="mb-3 d-flex align-items-center">
                        <div class="icon-box-sm bg-primary rounded-circle me-3">
                            <i class="fas fa-envelope small"></i>
                        </div>
                        <a href="mailto:<?php echo getSetting('email_address', 'hello@thejasbj.com'); ?>" class="text-white-50"><?php echo getSetting('email_address', 'hello@thejasbj.com'); ?></a>
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <div class="icon-box-sm bg-success rounded-circle me-3">
                            <i class="fab fa-whatsapp small"></i>
                        </div>
                        <a href="https://wa.me/<?php echo getSetting('whatsapp_number', ''); ?>" class="text-white-50"><?php echo getSetting('whatsapp_number', 'Chat with me'); ?></a>
                    </li>
                    <li class="d-flex align-items-center">
                        <div class="icon-box-sm bg-danger rounded-circle me-3">
                            <i class="fas fa-map-marker-alt small"></i>
                        </div>
                        <span class="text-white-50"><?php echo getSetting('location', 'Karnataka, India'); ?></span>
                    </li>
                </ul>
            </div>
        </div>

        <hr class="border-white-10 mb-4 opacity-10">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="text-white-50 mb-0 small">&copy; <?php echo date('Y'); ?> <span class="text-white fw-bold"><?php echo getSetting('logo_text_1', 'THEJAS'); ?> <?php echo getSetting('logo_text_2', 'BJ'); ?></span>. <?php echo getSetting('footer_text', 'All rights reserved.'); ?></p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                <div class="footer-bottom-links small">
                    <a href="#" class="text-white-50 mx-2 text-decoration-none">Privacy Policy</a>
                    <a href="#" class="text-white-50 mx-2 text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
:root {
    --footer-bg: #0f172a;
    --primary-light: #3b82f6;
    --primary-rgb: 59, 130, 246;
}

.main-footer {
    background: var(--footer-bg);
    position: relative;
}

.text-primary-light {
    color: var(--primary-light);
}

.border-white-10 {
    border-color: rgba(255, 255, 255, 0.1) !important;
}

/* Wave Animation */
.footer-wave-container {
    position: relative;
    width: 100%;
    height: 10vh;
    min-height: 100px;
    max-height: 150px;
    background: transparent;
    margin-bottom: -1px; /* Avoid pixel gap */
}

.footer-waves {
    position: relative;
    width: 100%;
    height: 100%;
    margin-bottom: -7px;
}

.parallax > use {
    animation: move-forever 25s cubic-bezier(.55,.5,.45,.5) infinite;
}
.parallax > use:nth-child(1) { animation-delay: -2s; animation-duration: 7s; }
.parallax > use:nth-child(2) { animation-delay: -3s; animation-duration: 10s; }
.parallax > use:nth-child(3) { animation-delay: -4s; animation-duration: 13s; }
.parallax > use:nth-child(4) { animation-delay: -5s; animation-duration: 20s; }

@keyframes move-forever {
    0% { transform: translate3d(-90px,0,0); }
    100% { transform: translate3d(85px,0,0); }
}

/* Footer Content Styles */
.footer-links li {
    margin-bottom: 12px;
}

.footer-links a {
    color: rgba(255, 255, 255, 0.5);
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-block;
}

.footer-links a:hover {
    color: white;
    transform: translateX(5px);
}

.social-btn {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.05);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    color: white;
    margin-right: 10px;
    transition: all 0.3s ease;
    text-decoration: none;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.social-btn:hover {
    background: var(--primary-light);
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(var(--primary-rgb), 0.4);
    color: white;
}

.icon-box-sm {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.contact-info a {
    text-decoration: none;
    transition: 0.3s;
}

.contact-info a:hover {
    color: white !important;
}

body.dark-mode .footer-wave-container {
    background: transparent;
}
</style>

<!-- Welcome Toast -->
<?php if(getSetting('enable_welcome_toast', '1') == '1'): ?>
<div class="toast-container position-fixed bottom-0 start-0 p-3" style="z-index: 10000;">
  <div id="welcomeToast" class="toast align-items-center text-white bg-primary border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        <i class="fas fa-hand-sparkles me-2"></i> <?php echo getSetting('welcome_message', 'Welcome to my portfolio! Glad you are here.'); ?>
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>
<?php endif; ?>



<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/likes.js"></script>

<!-- AOS Animation Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<!-- Vanilla Tilt -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.0/vanilla-tilt.min.js"></script>
<!-- Typed.js for Hero Scramble -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/typed.js/2.0.12/typed.min.js"></script>

<script>
    // Initialize AOS
    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });

    // Initialize 3D Tilt on Cards
    VanillaTilt.init(document.querySelectorAll(".card:not(.no-tilt), .service-item, .project-card"), {
        max: 5,
        speed: 400,
        glare: true,
        "max-glare": 0.2,
        scale: 1.02
    });

    // Custom Cursor Logic
    const cursorDot = document.querySelector('.cursor-dot');
    const cursorOutline = document.querySelector('.cursor-outline');

    if (cursorDot && cursorOutline) {
        window.addEventListener("mousemove", function (e) {
            const posX = e.clientX;
            const posY = e.clientY;

            // Dot follows instantly
            cursorDot.style.left = `${posX}px`;
            cursorDot.style.top = `${posY}px`;

            // Outline follows with lag
            cursorOutline.animate({
                left: `${posX}px`,
                top: `${posY}px`
            }, { duration: 500, fill: "forwards" });
        });
        
        // Expand cursor on hoverable elements
        document.querySelectorAll("a, button, input, textarea").forEach(item => {
            item.addEventListener("mouseenter", () => {
                cursorOutline.classList.add("hovered");
            });
            item.addEventListener("mouseleave", () => {
                cursorOutline.classList.remove("hovered");
            });
        });
    }

    // Scroll Progress Bar
    window.addEventListener("scroll", () => {
        const scrollTop = document.documentElement.scrollTop || document.body.scrollTop;
        const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = (scrollTop / scrollHeight) * 100;
        const progressBar = document.querySelector(".scroll-progress");
        if(progressBar) progressBar.style.width = scrolled + "%";
    });
</script>

<!-- Custom Footer Scripts -->
<?php echo getSetting('footer_scripts'); ?>

<!-- Back to Top Button -->
<button class="back-to-top" id="backToTop" title="Go to top">
    <i class="fas fa-arrow-up"></i>
</button>

<!-- WhatsApp Floating Icon -->
<a href="<?php echo getSetting('fab_link', 'https://wa.me/' . getSetting('whatsapp_number', '')); ?>" class="whatsapp-float" target="_blank">
    <i class="<?php echo getSetting('fab_icon', 'fab fa-whatsapp'); ?>"></i>
</a>

<style>
.whatsapp-float {
    position: fixed;
    width: 60px;
    height: 60px;
    bottom: 90px; /* Above the toast/copyright if needed, or 20px if no bottom bar obstruction */
    right: 20px;
    background-color: <?php echo getSetting('fab_color', '#25d366'); ?>;
    color: #FFF;
    border-radius: 50%;
    text-align: center;
    font-size: 30px;
    box-shadow: 2px 2px 3px #999;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: transform 0.3s ease;
}

.whatsapp-float:hover {
    transform: scale(1.1);
    color: white;
}
</style>

</body>
</html>
