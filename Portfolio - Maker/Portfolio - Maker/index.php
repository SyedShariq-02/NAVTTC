<?php
session_start();
$logged_in = isset($_SESSION['user_id']);
$base = '/Portfolio%20-%20Maker';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PortfolioForge — Build Your Portfolio in Minutes</title>
    <meta name="description" content="Create a stunning professional portfolio website in minutes. No code, no hassle, just your work.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/style.css?v=1.1">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg glass-nav fixed-top navbar-dark py-3">
        <div class="container">
            <a class="navbar-brand" href="#"><span class="text-accent fw-bold">Portfolio</span>Forge</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#demo">Live Demo</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#how">How It Works</a></li>
                </ul>
                <div class="d-flex gap-2">
                    <?php if($logged_in): ?>
                        <a href="dashboard/" class="btn btn-primary px-4">Dashboard</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-primary px-3">Login</a>
                        <a href="register.php" class="btn btn-primary px-4">Sign Up Free</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section id="home" class="hero-section">
        <canvas id="particles" style="position:absolute;inset:0;z-index:0;pointer-events:none;"></canvas>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 hero-content text-center text-lg-start">
                    <div class="landing-badge mb-3">
                        <span class="badge-pill">🚀 Free & Open Source</span>
                    </div>
                    <h1 class="hero-name" style="font-size:3.5rem;">Build your portfolio<br><span class="text-accent-gradient">in minutes</span></h1>
                    <p class="text-light mb-4" style="font-size:1.2rem;max-width:520px;">
                        No code. No hassle. Just your work.<br>
                        Sign up, fill in your info, pick your colors — your portfolio is <strong class="text-white">live instantly</strong>.
                    </p>
                    <div class="d-flex gap-3 flex-wrap justify-content-center justify-content-lg-start">
                        <a href="register.php" class="btn btn-primary btn-lg px-5 py-3">
                            <i class="bi bi-rocket-takeoff me-2"></i>Create Your Free Portfolio
                        </a>
                    </div>
                    <div class="hero-stats mt-5">
                        <div class="stat-item"><h3>5 min</h3><p class="mb-0">Setup Time</p></div>
                        <div class="stat-item"><h3>7+</h3><p class="mb-0">Color Themes</p></div>
                        <div class="stat-item"><h3>100%</h3><p class="mb-0">Free</p></div>
                    </div>
                </div>
                <div class="col-lg-5 mt-5 mt-lg-0">
                    <div class="landing-hero-visual">
                        <div class="floating-card card-1 glass-surface">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:35px;height:35px;border-radius:50%;background:linear-gradient(135deg,#FF6B35,#FF8C55);"></div>
                                <div><div class="small text-white fw-bold">Your Name</div><div class="small text-muted">AI Engineer</div></div>
                            </div>
                        </div>
                        <div class="floating-card card-2 glass-surface">
                            <div class="d-flex gap-2 flex-wrap">
                                <span class="color-dot" style="background:#FF6B35;"></span>
                                <span class="color-dot" style="background:#0077B6;"></span>
                                <span class="color-dot" style="background:#7B2FBE;"></span>
                                <span class="color-dot" style="background:#2D6A4F;"></span>
                                <span class="color-dot" style="background:#E94560;"></span>
                            </div>
                            <div class="small text-muted mt-2">Pick your colors</div>
                        </div>
                        <div class="floating-card card-3 glass-surface">
                            <div class="small text-accent mb-1"><i class="bi bi-link-45deg"></i></div>
                            <div class="small text-white">/p/yourusername</div>
                            <div class="small text-muted">Your live URL</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Live Demo -->
    <section id="demo" style="background:#0E0E0E;">
        <div class="container">
            <div class="text-center section-title">
                <h2>See it in action</h2>
                <p>This is exactly what your portfolio will look like. Your name, your projects, your colors.</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="demo-browser glass-surface">
                        <div class="demo-browser-bar">
                            <div class="demo-dots"><span></span><span></span><span></span></div>
                            <div class="demo-url">portfolioforge.local/p/abdulrehman</div>
                        </div>
                        <div class="demo-content">
                            <div class="demo-hero-preview">
                                <div class="row align-items-center p-4">
                                    <div class="col-7">
                                        <p class="small text-muted mb-0">Hi I am</p>
                                        <h3 class="text-white fw-bold mb-1">Abdul Rehman</h3>
                                        <p class="text-accent small mb-2">AI Engineer</p>
                                        <div class="d-flex gap-2">
                                            <span class="btn btn-sm btn-primary" style="font-size:0.7rem;">Hire Me</span>
                                            <span class="btn btn-sm btn-outline-primary" style="font-size:0.7rem;">Download CV</span>
                                        </div>
                                    </div>
                                    <div class="col-5 text-center">
                                        <div style="width:100px;height:100px;border-radius:50%;background:linear-gradient(135deg,#222,#333);border:2px solid rgba(255,107,53,0.3);margin:0 auto;display:flex;align-items:center;justify-content:center;">
                                            <i class="bi bi-person-fill text-muted" style="font-size:2.5rem;"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <p class="text-muted">Built with PortfolioForge — by <strong class="text-white">Abdul Rehman</strong>, AI Engineer</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section id="features">
        <div class="container">
            <div class="text-center section-title"><h2>Features</h2><p>Everything you need, nothing you don't</p></div>
            <div class="row g-4 mt-2">
                <div class="col-md-6 col-lg-3">
                    <div class="service-card"><i class="bi bi-palette service-icon"></i><h4>Custom Colors</h4><p>7 beautiful presets or use the color wheel. Your portfolio, your brand.</p></div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="service-card"><i class="bi bi-link-45deg service-icon"></i><h4>Live URL</h4><p>Get your own public portfolio link instantly. Share it anywhere.</p></div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="service-card"><i class="bi bi-folder service-icon"></i><h4>Project Showcase</h4><p>Add unlimited projects with categories, tech stack, GitHub & demo links.</p></div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="service-card"><i class="bi bi-envelope service-icon"></i><h4>Contact Form</h4><p>Built-in contact form with a message inbox in your dashboard.</p></div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how" style="background:#0E0E0E;">
        <div class="container">
            <div class="text-center section-title"><h2>How It Works</h2><p>Three simple steps to your online presence</p></div>
            <div class="row g-4 mt-2 justify-content-center">
                <div class="col-md-4">
                    <div class="how-step text-center">
                        <div class="how-step-number">1</div>
                        <h4 class="text-white mt-3">Sign Up</h4>
                        <p class="text-muted">Create your account with a unique username. Takes 30 seconds.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="how-step text-center">
                        <div class="how-step-number">2</div>
                        <h4 class="text-white mt-3">Fill Your Info</h4>
                        <p class="text-muted">Add your bio, projects, skills, and choose your color theme.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="how-step text-center">
                        <div class="how-step-number">3</div>
                        <h4 class="text-white mt-3">Go Live</h4>
                        <p class="text-muted">Your portfolio is instantly live at /p/yourusername. Share it!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Banner -->
    <section style="background:linear-gradient(135deg,rgba(255,107,53,0.1),rgba(255,140,85,0.05));">
        <div class="container text-center py-3">
            <h2 class="text-white mb-3">Ready to build your portfolio?</h2>
            <p class="text-light mb-4">Join PortfolioForge — it's completely free.</p>
            <a href="register.php" class="btn btn-primary btn-lg px-5 py-3"><i class="bi bi-rocket-takeoff me-2"></i>Get Started Now</a>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-logo"><span class="text-accent fw-bold">Portfolio</span>Forge</div>
            <div class="footer-nav">
                <a href="#home">Home</a><a href="#features">Features</a><a href="#how">How It Works</a>
                <a href="login.php">Login</a><a href="register.php">Register</a>
            </div>
            <hr class="border-secondary opacity-25 my-4">
            <p class="text-muted small mb-0">Made with ❤️ by Abdul Rehman</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Particles
        const canvas = document.getElementById('particles');
        if (canvas) {
            const ctx = canvas.getContext('2d');
            let dots = [];
            function resize() { canvas.width = canvas.parentElement.offsetWidth; canvas.height = canvas.parentElement.offsetHeight; }
            resize(); window.addEventListener('resize', resize);
            for (let i=0;i<40;i++) dots.push({x:Math.random()*canvas.width,y:Math.random()*canvas.height,r:Math.random()*2+0.5,dx:(Math.random()-0.5)*0.4,dy:(Math.random()-0.5)*0.4,o:Math.random()*0.3+0.1});
            function draw(){ctx.clearRect(0,0,canvas.width,canvas.height);dots.forEach(d=>{ctx.beginPath();ctx.arc(d.x,d.y,d.r,0,Math.PI*2);ctx.fillStyle=`rgba(255,107,0,${d.o})`;ctx.fill();d.x+=d.dx;d.y+=d.dy;if(d.x<0||d.x>canvas.width)d.dx*=-1;if(d.y<0||d.y>canvas.height)d.dy*=-1;});requestAnimationFrame(draw);}
            draw();
        }
        // Scroll highlight
        const secs = document.querySelectorAll('section[id]'), links = document.querySelectorAll('.navbar-nav .nav-link');
        window.addEventListener('scroll', () => { let cur=''; secs.forEach(s => { if(window.scrollY >= s.offsetTop - 100) cur=s.id; }); links.forEach(l => { l.classList.remove('active'); if(l.getAttribute('href')==='#'+cur) l.classList.add('active'); }); });
    });
    </script>
</body>
</html>
