
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RUSAGRAPHY ROOM LIMITED</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&family=Source+Sans+3:ital,wght@0,300;0,400;0,600;1,300;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="templatemo-parallax-starter.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* ── Register Modal ─────────────────────────── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 2000;
            background: rgba(0, 0, 0, 0.80);
            backdrop-filter: blur(6px);
            justify-content: center;
            align-items: center;
        }
        .modal-overlay.open { display: flex; }

        .modal-box {
            background: #1a1a1a;
            border: 1px solid rgba(255,255,255,0.15);
            width: 420px;
            max-width: 90vw;
            padding: 48px 40px;
            position: relative;
            animation: modalPop 0.35s cubic-bezier(0.22,1,0.36,1);
        }
        @keyframes modalPop {
            from { transform: translateY(24px) scale(0.97); opacity: 0; }
            to   { transform: translateY(0) scale(1); opacity: 1; }
        }
        .modal-close {
            position: absolute; top: 16px; right: 20px;
            font-size: 22px; color: rgba(255,255,255,0.4);
            background: none; border: none; cursor: pointer;
            line-height: 1; transition: color 0.2s;
        }
        .modal-close:hover { color: #fff; }

        .modal-box h2 {
            font-family: 'Oswald', sans-serif;
            font-weight: 300;
            font-size: 28px;
            letter-spacing: 6px;
            color: #fff;
            text-align: center;
            margin-bottom: 32px;
            text-transform: uppercase;
        }
        .modal-box input {
            width: 100%;
            font-family: 'Source Sans 3', sans-serif;
            font-size: 14px;
            font-weight: 300;
            color: #fff;
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.18);
            padding: 14px 18px;
            outline: none;
            margin-bottom: 14px;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }
        .modal-box input:focus { border-color: rgba(255,255,255,0.6); }
        .modal-box input::placeholder { color: rgba(255,255,255,0.35); }

        .modal-box .btn-submit {
            width: 100%; text-align: center;
            justify-content: center;
            margin-top: 8px;
        }

        /* ── Register link style ────────────────────── */
        .register-link {
            color: rgba(255,255,255,0.8);
            text-decoration: underline;
            text-underline-offset: 3px;
            cursor: pointer;
            transition: color 0.2s;
        }
        .register-link:hover { color: #fff; }

        /* ── Login form "Don't have account" row ───── */
        .login-form .login-footer-text {
            text-align: center;
            font-size: 14px;
            color: rgba(255,255,255,0.5);
            margin-top: 4px;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav id="templatemo-nav">
        <div class="nav-container">
            <a href="#home" class="nav-logo">RUSAGRAPHY ROOM LIMITED</a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                <span></span><span></span><span></span>
            </button>
            <ul class="nav-links" id="navLinks">
                <li><a href="#home" class="active">HOME</a></li>
                <li><a href="#about">ABOUT</a></li>
                <li><a href="#services">SERVICES</a></li>
                <li><a href="#gallery">GALLERY</a></li>
                <li><a href="#contact">CONTACT</a></li>
                <li><a href="#login">LOGIN</a></li>
            </ul>
        </div>
    </nav>

    <!-- Section 1: Home / Hero -->
    <section id="home" class="parallax-section">
        <div class="parallax-bg" data-speed="0.5" style="background-image: url('images/parallax-bg-07.jpg')"></div>
        <div class="parallax-overlay"></div>
        <div class="section-content">
            <h1 class="section-title hero-title">WELCOME TO MY CARRIER</h1>
            <p class="section-subtitle caps">WE CREATE BEAUTIFUL IMAGE</p>
            <a href="#about" class="btn-scroll">EXPLORE</a>
        </div>
    </section>

    <!-- Section 2: About -->
    <section id="about" class="parallax-section">
        <div class="parallax-bg" data-speed="0.45" style="background-image: url('images/parallax-bg-06.jpg')"></div>
        <div class="parallax-overlay"></div>
        <div class="section-content">
            <h2 class="section-title">ABOUT US</h2>
            <div class="about-cols">
                <div class="about-col">
                    <div class="about-thumb thumb-top-left">
                        <img src="images/yp (1).png" alt="Our Team">
                    </div>
                    <p>"Where youth meets motion, nothing stays still."
"Noise, laughter, and the beginning of something bigger."
"Energy you can't stage, only capture."</p>
                    <p>That image was taken at Kigali Golf by <a href="https://www.instagram.com/rusa.photographer/p/DTKnt6fiItE/" rel="nofollow" target="_blank">Rusa Photographer</a>.</p>
                </div>
                <div class="about-col">
                    <div class="about-thumb-wide">
                        <img src="images/yp (2).png" alt="Our Process">
                    </div>
                    <p>"We remember. We reflect. We choose never again."
"Kwibuka 32 — honouring lives, preserving memory."
"Memory is responsibility."
"A nation remembers, so history is never repeated."</p>
                </div>
            </div>
            <p class="unsplash-credit">Images courtesy of <a href="https://www.behance.net/rsw2" target="_blank">Rusa Photographer</a></p>
        </div>
    </section>

    <!-- Section 3: Services -->
    <section id="services" class="parallax-section">
        <div class="parallax-bg" data-speed="0.55" style="background-image: url('images/parallax-bg-09.jpg')"></div>
        <div class="parallax-overlay overlay-dark"></div>
        <div class="section-content">
            <h2 class="section-title">WHAT I DO</h2>
            <p class="section-subtitle caps">Corporate &middot; Event &middot; Concert &middot; Sport &middot; Product</p>
            <div class="services-grid">
                <div class="service-item">
                    <div class="service-icon">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="6" y="12" width="28" height="18" rx="3" stroke="white" stroke-width="1.5"/>
                            <rect x="14" y="8" width="8" height="4" stroke="white" stroke-width="1.5"/>
                            <circle cx="20" cy="21" r="5" stroke="white" stroke-width="1.5"/>
                            <circle cx="20" cy="21" r="2" fill="white"/>
                            <circle cx="10" cy="16" r="1" fill="white"/>
                        </svg>
                    </div>
                    <h3>PHOTOGRAPHY</h3>
                    <p class="caps">CAPTURING MOMENTS WITH CLARITY AND PURPOSE</p>
                </div>
                <div class="service-item">
                    <div class="service-icon">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 28L12 34L18 32L30 20L24 14L10 28Z" stroke="white" stroke-width="1.5" fill="none"/>
                            <path d="M24 14L28 10L32 14L28 18L24 14Z" stroke="white" stroke-width="1.5" fill="none"/>
                            <line x1="8" y1="34" x2="20" y2="34" stroke="white" stroke-width="1.5"/>
                        </svg>
                    </div>
                    <h3>EDITING</h3>
                    <p class="caps">REFINING CONTENT WITH PRECISION AND DETAIL</p>
                </div>
                <div class="service-item">
                    <div class="service-icon">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="20" cy="20" r="3" stroke="white" stroke-width="1.5" fill="none"/>
                            <line x1="20" y1="17" x2="20" y2="8" stroke="white" stroke-width="1.5"/>
                            <line x1="23" y1="20" x2="32" y2="20" stroke="white" stroke-width="1.5"/>
                            <line x1="20" y1="23" x2="20" y2="32" stroke="white" stroke-width="1.5"/>
                            <line x1="17" y1="20" x2="8" y2="20" stroke="white" stroke-width="1.5"/>
                            <rect x="16" y="5" width="8" height="5" rx="1" stroke="white" stroke-width="1.5"/>
                            <rect x="27" y="16" width="5" height="8" rx="1" stroke="white" stroke-width="1.5"/>
                            <rect x="16" y="30" width="8" height="5" rx="1" stroke="white" stroke-width="1.5"/>
                            <rect x="5" y="16" width="5" height="8" rx="1" stroke="white" stroke-width="1.5"/>
                        </svg>
                    </div>
                    <h3>MEDIA COORDINATOR</h3>
                    <p class="caps">ORGANIZING AND DISTRIBUTING CONTENT ACROSS PLATFORMS</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 4: Gallery -->
    <section id="gallery" class="parallax-section">
        <div class="parallax-bg" data-speed="0.5" style="background-image: url('images/parallax-bg-08.jpg')"></div>
        <div class="parallax-overlay"></div>
        <div class="section-content">
            <h2 class="section-title">OUR WORK</h2>
            <div class="content-block">
                <p>From boutique startups to established brands, our portfolio reflects a commitment to quality and attention to detail. Each project is an opportunity to push boundaries and explore new ideas.</p>
                <div class="stats-row">
                    <div class="stat-item">
                        <span class="stat-number">150+</span>
                        <span class="stat-label caps">PROJECTS COMPLETED</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">80+</span>
                        <span class="stat-label caps">HAPPY CLIENTS</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">8</span>
                        <span class="stat-label caps">YEARS OF EXPERIENCE</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 5: Contact -->
    <section id="contact" class="parallax-section">
        <div class="parallax-bg" data-speed="0.5" style="background-image: url('images/parallax-bg-05.jpg')"></div>
        <div class="parallax-overlay overlay-medium"></div>
        <div class="section-content">
            <h2 class="section-title">GET IN TOUCH</h2>
            <p class="section-subtitle caps">LET'S START SOMETHING GREAT TOGETHER</p>
            <div class="contact-form-wrap">
                <form id="contactForm" class="contact-form">
                    <div class="form-row">
                        <input type="text"  name="fullname" placeholder="Your name"  required>
                        <input type="email" name="email"    placeholder="Your email" required>
                    </div>
                    <textarea name="message" placeholder="Your message" required></textarea>
                    <button type="submit" class="btn-submit">SEND MESSAGE</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Section 6: Login -->
    <section id="login" class="parallax-section">
        <div class="parallax-bg" data-speed="0.5" style="background-image: url('images/parallax-bg-05.jpg')"></div>
        <div class="parallax-overlay overlay-medium"></div>
        <div class="section-content">
            <h2 class="section-title">LOGIN</h2>
            <p class="section-subtitle caps">Welcome back — please sign in</p>
            <div class="login-form-wrap">
                <form id="loginForm" class="login-form">
                    <div class="form-row">
                        <input type="email"    name="email"    placeholder="Your email" required>
                        <input type="password" name="password" placeholder="Password"   required>
                    </div>
                    <button type="submit" class="btn-submit">LOGIN</button>
                    <p class="login-footer-text">
                        Don't have an account?
                        <a href="#" class="register-link" id="openModal">Register here</a>
                    </p>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="templatemo-footer">
        <p>Copyright &copy; 2026 RUSAGRAPHY ROOM LIMITED &mdash; Designed by
            <a href="https://www.behance.net/rsw2" rel="nofollow" target="_blank">RUSA PHOTOGRAPHER</a>
        </p>
    </footer>

    <!-- ── Register Modal ──────────────────────────── -->
    <div class="modal-overlay" id="registerModal">
        <div class="modal-box">
            <button class="modal-close" id="closeModal">&times;</button>
            <h2>Create Account</h2>
            <form id="registerForm">
                <input type="text"     name="fullname" placeholder="Full Name"     required>
                <input type="email"    name="email"    placeholder="Email Address" required>
                <input type="password" name="password" placeholder="Password"      required>
                <button type="submit" class="btn-submit">REGISTER</button>
            </form>
        </div>
    </div>

    <!-- ── Scripts ─────────────────────────────────── -->
    <script src="templatemo-parallax-script.js"></script>

    <script>
    // ── Modal open / close ─────────────────────────
    const modal    = document.getElementById('registerModal');
    const openBtn  = document.getElementById('openModal');
    const closeBtn = document.getElementById('closeModal');

    openBtn.addEventListener('click', function (e) {
        e.preventDefault();
        modal.classList.add('open');
    });
    closeBtn.addEventListener('click', function () {
        modal.classList.remove('open');
    });
    modal.addEventListener('click', function (e) {
        if (e.target === modal) modal.classList.remove('open');
    });

    // ── Shared fetch helper ────────────────────────
    // All 3 forms → message.php with action field
    function submitForm(formId, action, onSuccess) {
        var form = document.getElementById(formId);
        if (!form) return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            var fd = new FormData(this);
            fd.append('action', action);

            fetch('message.php', { method: 'POST', body: fd })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (data.status === 'success') {
                        onSuccess(data, form);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops!',
                            text: data.message,
                            confirmButtonColor: '#ffffff',
                            background: '#1a1a1a',
                            color: '#ffffff'
                        });
                    }
                })
                .catch(function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Network Error',
                        text: 'Could not reach the server. Please try again.',
                        confirmButtonColor: '#ffffff',
                        background: '#1a1a1a',
                        color: '#ffffff'
                    });
                });
        });
    }

    // ── LOGIN ──────────────────────────────────────
    submitForm('loginForm', 'login', function (data) {
        Swal.fire({
            icon: 'success',
            title: 'Welcome back!',
            text: data.message,
            confirmButtonColor: '#ffffff',
            background: '#1a1a1a',
            color: '#ffffff',
            timer: 2500,
            timerProgressBar: true,
            showConfirmButton: false
        }).then(function () {
            window.location.href = 'ubutumwa.php';
        });
    });

    // ── REGISTER ───────────────────────────────────
    submitForm('registerForm', 'register', function (data, form) {
        modal.classList.remove('open');
        form.reset();
        Swal.fire({
            icon: 'success',
            title: 'Account created!',
            text: data.message,
            confirmButtonColor: '#ffffff',
            background: '#1a1a1a',
            color: '#ffffff',
            timer: 2500,
            timerProgressBar: true,
            showConfirmButton: false
        }).then(function () {
            window.location.href = 'index.php';
        });
    });

    // ── CONTACT ────────────────────────────────────
    submitForm('contactForm', 'contact', function (data, form) {
        form.reset();
        Swal.fire({
            icon: 'success',
            title: 'Message sent!',
            text: data.message,
            confirmButtonColor: '#ffffff',
            background: '#1a1a1a',
            color: '#ffffff',
            timer: 2500,
            timerProgressBar: true,
            showConfirmButton: false
        });
    });
    </script>

</body>
</html>
