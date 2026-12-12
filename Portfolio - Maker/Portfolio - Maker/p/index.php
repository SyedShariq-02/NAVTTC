<?php
require_once '../db.php';

$username = isset($_GET['u']) ? trim($_GET['u']) : '';
if (empty($username)) { http_response_code(404); include '../includes/404.php'; exit(); }

// Fetch user
$stmt = $conn->prepare("SELECT u.id, u.username, ps.* FROM users u JOIN portfolio_settings ps ON u.id = ps.user_id WHERE u.username = ?");
$stmt->bind_param("s", $username); $stmt->execute();
$user = $stmt->get_result()->fetch_assoc(); $stmt->close();
if (!$user) { http_response_code(404); include '../includes/404.php'; exit(); }

$uid = $user['id'];
$pc = $user['primary_color'] ?? '#FF6B35';
$sc = $user['secondary_color'] ?? '#FF8C55';

// Fetch projects
$projects = [];
$stmt = $conn->prepare("SELECT * FROM projects WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $uid); $stmt->execute();
$res = $stmt->get_result();
while ($r = $res->fetch_assoc()) $projects[] = $r;
$stmt->close();

// Fetch skills
$skills = [];
$stmt = $conn->prepare("SELECT * FROM skills WHERE user_id=? ORDER BY percentage DESC");
$stmt->bind_param("i", $uid); $stmt->execute();
$res = $stmt->get_result();
while ($r = $res->fetch_assoc()) $skills[] = $r;
$stmt->close();

// Get unique categories
$categories = array_unique(array_column($projects, 'category'));

$name = htmlspecialchars($user['full_name'] ?? $user['username']);
$tagline = htmlspecialchars($user['tagline'] ?? '');
$bio = $user['bio'] ?? '';
$education = $user['education'] ?? '';
$roles_arr = array_map('trim', explode(',', $user['roles'] ?? 'Developer'));
$roles_json = json_encode($roles_arr);
$pic = $user['profile_image'] ? '../' . $user['profile_image'] : '';
$cv = $user['cv_filename'] ? '../uploads/' . htmlspecialchars($username) . '/' . htmlspecialchars($user['cv_filename']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$name?> — Portfolio</title>
    <meta name="description" content="<?=$tagline?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/style.css?v=1.1">
    <style>
       :root {
    --color-accent: <?=$pc?>;
    --color-secondary: <?=$sc?>;
    --color-accent-dim: <?=$pc?>26;
    --color-accent-shadow: <?=$pc?>4d;
    --color-dark: #1a1a1a;
}

.btn-primary,.btn-accent {
    background-color: var(--color-accent);
    border-color: var(--color-accent);
}
.btn-primary:hover,.btn-accent:hover {
    background-color: color-mix(in srgb, var(--color-accent), #000 15%);
    border-color: color-mix(in srgb, var(--color-accent), #000 15%);
}
.btn-outline-primary,.btn-outline-accent {
    border-color: var(--color-accent);
    color: var(--color-accent);
}
.btn-outline-primary:hover,.btn-outline-accent:hover {
    background: var(--color-accent);
    color: #fff;
}
.text-accent {
    color: var(--color-accent) !important;
}
.circle {
    stroke: var(--color-accent);
}
.hero-role {
    color: var(--color-accent);
}
.type-cursor {
    color: var(--color-accent);
}
.filter-tab.active,.filter-tab:hover {
    background: var(--color-accent);
    border-color: var(--color-accent);
}
.project-category {
    background: var(--color-accent);
}
.service-icon {
    color: var(--color-accent);
}
.stat-item h3 {
    color: var(--color-accent);
}
.hero-photo-container {
    border-color: var(--color-accent-dim);
    box-shadow: 0 0 80px var(--color-accent-dim), 0 30px 60px rgba(0,0,0,0.6);
}
.nav-link:hover,.nav-link.active {
    color: var(--color-accent) !important;
}
.nav-link::after {
    background: var(--color-accent);
}
.social-icon:hover {
    background: var(--color-accent);
    border-color: var(--color-accent);
}
.footer-nav a:hover {
    color: var(--color-accent);
}
.service-card:hover {
    border-color: <?=$pc?>4d;
}
.service-card::before {
    background: linear-gradient(90deg, var(--color-accent), var(--color-secondary));
}
.project-card:hover {
    border-color: <?=$pc?>4d;
}
.form-control:focus {
    border-color: var(--color-accent);
    box-shadow: 0 0 0 3px <?=$pc?>26;
}

    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg glass-nav fixed-top navbar-dark py-3">
        <div class="container">
            <a class="navbar-brand" href="#home"><span class="text-accent fw-bold"><?=substr($name,0,2)?>.</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                    <?php if($bio): ?><li class="nav-item"><a class="nav-link" href="#about">About</a></li><?php endif; ?>
                    <?php if(count($projects)>0): ?><li class="nav-item"><a class="nav-link" href="#portfolio">Projects</a></li><?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
                <a href="#contact" class="btn btn-primary px-4">Hire Me</a>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section id="home" class="hero-section">
        <canvas id="particles" style="position:absolute;inset:0;z-index:0;pointer-events:none;"></canvas>
        <div class="container"><div class="row align-items-center">
            <div class="col-lg-6 hero-content">
                <p class="hero-greeting mb-1">Hi I am</p>
                <h1 class="hero-name"><?=$name?></h1>
                <?php if($tagline): ?><p class="text-muted mb-2" style="font-size:1.1rem;"><?=$tagline?></p><?php endif; ?>
                <h2 class="hero-role"><span id="typewriter"></span><span class="type-cursor">|</span></h2>
                <div class="social-icons">
                    <?php if(!empty($user['github_url'])): ?><a href="<?=htmlspecialchars($user['github_url'])?>" target="_blank" class="social-icon"><i class="bi bi-github"></i></a><?php endif; ?>
                    <?php if(!empty($user['linkedin_url'])): ?><a href="<?=htmlspecialchars($user['linkedin_url'])?>" target="_blank" class="social-icon"><i class="bi bi-linkedin"></i></a><?php endif; ?>
                    <?php if(!empty($user['twitter_url'])): ?><a href="<?=htmlspecialchars($user['twitter_url'])?>" target="_blank" class="social-icon"><i class="bi bi-twitter"></i></a><?php endif; ?>
                    <?php if(!empty($user['website_url'])): ?><a href="<?=htmlspecialchars($user['website_url'])?>" target="_blank" class="social-icon"><i class="bi bi-globe"></i></a><?php endif; ?>
                </div>
                <div class="d-flex gap-3 mt-4">
                    <a href="#contact" class="btn btn-primary px-4 py-2">Hire Me</a>
                    <?php if($cv): ?><a href="<?=$cv?>" download class="btn btn-outline-primary px-4 py-2">Download CV</a><?php endif; ?>
                </div>
                <div class="hero-stats mt-5">
                    <div class="stat-item"><h3><?=count($projects)?>+</h3><p class="mb-0">Projects</p></div>
                    <div class="stat-item"><h3><?=count($skills)?></h3><p class="mb-0">Skills</p></div>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-5 mt-lg-0">
                <?php if($pic): ?>
                <div class="hero-photo-container"><img src="<?=htmlspecialchars($pic)?>" alt="<?=$name?>"></div>
                <?php endif; ?>
            </div>
        </div></div>
    </section>

    <!-- About -->
    <?php if($bio): ?>
    <section id="about" style="background:#0E0E0E;">
        <div class="container">
            <div class="text-center section-title"><h2>About Me</h2><p>My background and expertise</p></div>
            <div class="row align-items-center mt-5">
                <?php if($pic): ?>
                <div class="col-lg-5 text-center mb-5 mb-lg-0">
                    <div class="about-photo" style="max-width:400px;margin:0 auto;">
                        <img src="<?=htmlspecialchars($pic)?>" alt="About Me" style="max-height:500px;">
                    </div>
                </div>
                <?php endif; ?>
                <div class="<?=$pic?'col-lg-7 px-lg-5':'col-lg-10 mx-auto'?>">
                    <p class="mb-4" style="line-height:1.8;"><?=nl2br(htmlspecialchars($bio))?></p>
                    <?php if($education): ?>
                    <h5 class="mb-2 text-white"><i class="bi bi-mortarboard me-2 text-accent"></i>Education</h5>
                    <p class="mb-4"><?=nl2br(htmlspecialchars($education))?></p>
                    <?php endif; ?>
                    <?php if(count($skills)>0): ?>
                    <h5 class="mb-3 text-white">Skills</h5>
                    <div class="skills-container mb-4">
                        <?php foreach($skills as $sk): ?>
                        <div class="skill-ring">
                            <svg viewBox="0 0 36 36" class="circular-chart">
                                <path class="circle-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                                <path class="circle" stroke-dasharray="<?=$sk['percentage']?>, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                                <text x="18" y="20.35" class="percentage"><?=$sk['percentage']?>%</text>
                            </svg>
                            <div class="skill-name"><?=htmlspecialchars($sk['skill_name'])?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    <?php if($cv): ?><a href="<?=$cv?>" download class="btn btn-primary px-4">Download CV</a><?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Projects -->
    <?php if(count($projects)>0): ?>
    <section id="portfolio" style="background:var(--color-bg);">
        <div class="container">
            <div class="text-center section-title"><h2>Projects</h2><p>Check out my latest work</p></div>
            <div class="filter-tabs">
                <button class="filter-tab active" data-filter="all">All</button>
                <?php foreach($categories as $cat): ?>
                <button class="filter-tab" data-filter="<?=htmlspecialchars($cat)?>"><?=htmlspecialchars($cat)?></button>
                <?php endforeach; ?>
            </div>
            <div class="row g-4 mt-3" id="portfolio-grid">
                <?php foreach($projects as $p):
                    $thumb = !empty($p['thumbnail']) ? $p['thumbnail'] : 'https://images.unsplash.com/photo-1555949963-aa79dcee981c?w=600&q=80';
                ?>
                <div class="col-md-4 portfolio-item" data-category="<?=htmlspecialchars($p['category'])?>">
                    <div class="project-card">
                        <div class="project-img-wrapper"><img src="<?=htmlspecialchars($thumb)?>" alt="Project" class="project-img"></div>
                        <span class="project-category"><?=htmlspecialchars($p['category'])?></span>
                        <div class="project-info">
                            <h4 class="project-title text-white"><?=htmlspecialchars($p['title'])?></h4>
                            <div class="mt-1 text-light mb-2 small"><?=htmlspecialchars($p['tech_used'])?></div>
                            <p class="small text-muted mb-3"><?=htmlspecialchars(substr($p['description'],0,100))?><?=strlen($p['description'])>100?'...':''?></p>
                            <div class="d-flex gap-2 mt-auto">
                                <?php if(!empty($p['github_url'])): ?><a href="<?=htmlspecialchars($p['github_url'])?>" target="_blank" class="btn btn-sm btn-outline-light"><i class="bi bi-github"></i> GitHub</a><?php endif; ?>
                                <?php if(!empty($p['live_url'])): ?><a href="<?=htmlspecialchars($p['live_url'])?>" target="_blank" class="btn btn-sm btn-primary"><i class="bi bi-globe"></i> Live</a><?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Contact -->
    <section id="contact" style="background:rgba(15,15,15,0.4);">
        <div class="container">
            <div class="text-center section-title"><h2>Contact Me</h2><p>Feel free to reach out</p></div>
            <?php if(isset($_GET['status'])): ?>
                <?php if($_GET['status']=='success'): ?><div class="alert alert-success text-center">Message sent!</div>
                <?php else: ?><div class="alert alert-danger text-center">Error sending message.</div><?php endif; ?>
            <?php endif; ?>
            <div class="row justify-content-center mt-4"><div class="col-lg-10">
                <form action="../contact.php" method="POST">
                    <input type="hidden" name="portfolio_user" value="<?=htmlspecialchars($username)?>">
                    <div class="row g-4">
                        <div class="col-md-6"><div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required></div>
                            <div class="mb-3"><label class="form-label">Subject</label><input type="text" name="subject" class="form-control"></div></div>
                        <div class="col-md-6"><div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                            <div class="mb-3"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control"></div></div>
                        <div class="col-12"><div class="mb-3"><label class="form-label">Message</label><textarea name="message" class="form-control" rows="5" required></textarea></div></div>
                        <div class="col-12 text-end"><button type="submit" class="btn btn-primary px-5 py-2">Send Message</button></div>
                    </div>
                </form>
            </div></div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-logo"><span class="text-accent fw-bold"><?=substr($name,0,2)?>.</span></div>
            <div class="social-icons justify-content-center">
                <?php if(!empty($user['github_url'])): ?><a href="<?=htmlspecialchars($user['github_url'])?>" target="_blank" class="social-icon"><i class="bi bi-github"></i></a><?php endif; ?>
                <?php if(!empty($user['linkedin_url'])): ?><a href="<?=htmlspecialchars($user['linkedin_url'])?>" target="_blank" class="social-icon"><i class="bi bi-linkedin"></i></a><?php endif; ?>
                <?php if(!empty($user['twitter_url'])): ?><a href="<?=htmlspecialchars($user['twitter_url'])?>" target="_blank" class="social-icon"><i class="bi bi-twitter"></i></a><?php endif; ?>
            </div>
            <hr class="border-secondary opacity-25 my-4">
            <p class="text-muted small mb-0">Built with <a href="/Portfolio%20-%20Maker/" class="text-accent">PortfolioForge</a></p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Particles
        const canvas = document.getElementById('particles');
        if (canvas) {
            const ctx = canvas.getContext('2d');
            const accent = '<?=$pc?>';
            const r = parseInt(accent.slice(1,3),16), g = parseInt(accent.slice(3,5),16), b = parseInt(accent.slice(5,7),16);
            let dots = [];
            function resize() { canvas.width = canvas.parentElement.offsetWidth; canvas.height = canvas.parentElement.offsetHeight; }
            resize(); window.addEventListener('resize', resize);
            for (let i=0;i<40;i++) dots.push({x:Math.random()*canvas.width,y:Math.random()*canvas.height,r:Math.random()*2+0.5,dx:(Math.random()-0.5)*0.4,dy:(Math.random()-0.5)*0.4,o:Math.random()*0.3+0.1});
            function draw(){ctx.clearRect(0,0,canvas.width,canvas.height);dots.forEach(d=>{ctx.beginPath();ctx.arc(d.x,d.y,d.r,0,Math.PI*2);ctx.fillStyle=`rgba(${r},${g},${b},${d.o})`;ctx.fill();d.x+=d.dx;d.y+=d.dy;if(d.x<0||d.x>canvas.width)d.dx*=-1;if(d.y<0||d.y>canvas.height)d.dy*=-1;});requestAnimationFrame(draw);}
            draw();
        }
        // Typewriter
        const roles = <?=$roles_json?>;
        const el = document.getElementById('typewriter');
        let ri=0,ci=0,del=false;
        function typeLoop(){const c=roles[ri];if(!del){el.textContent=c.substring(0,ci+1);ci++;if(ci===c.length){del=true;setTimeout(typeLoop,2000);return;}setTimeout(typeLoop,100);}else{el.textContent=c.substring(0,ci-1);ci--;if(ci===0){del=false;ri=(ri+1)%roles.length;}setTimeout(typeLoop,50);}}
        typeLoop();
        // Filter
        document.querySelectorAll('.filter-tab').forEach(tab=>{tab.addEventListener('click',()=>{document.querySelectorAll('.filter-tab').forEach(t=>t.classList.remove('active'));tab.classList.add('active');const f=tab.dataset.filter;document.querySelectorAll('.portfolio-item').forEach(i=>{i.style.display=(f==='all'||i.dataset.category===f)?'block':'none';});});});
        // Scroll highlight
        const secs=document.querySelectorAll('section[id]'),links=document.querySelectorAll('.navbar-nav .nav-link');
        window.addEventListener('scroll',()=>{let cur='';secs.forEach(s=>{if(window.scrollY>=s.offsetTop-100)cur=s.id;});links.forEach(l=>{l.classList.remove('active');if(l.getAttribute('href')==='#'+cur)l.classList.add('active');});});
    });
    </script>
</body></html>
