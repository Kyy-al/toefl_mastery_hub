<?php require 'includes/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TOEFL Mastery Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root { --neon: #00a8ff; --dark: #1e272e; }
        body { font-family: 'Inter', sans-serif; background: #f8f9fa; }
        .hero { background: linear-gradient(135deg, #1e272e 0%, #485460 100%); color: white; padding: 120px 0; }
        .btn-neon { background: var(--neon); color: white; border: none; padding: 12px 30px; border-radius: 30px; font-weight: bold; transition: 0.3s; }
        .btn-neon:hover { background: #0097e6; color: white; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,168,255,0.4); }
        .feature-card { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); transition: 0.3s; }
        .feature-card:hover { transform: translateY(-5px); border: 1px solid var(--neon); }
        .navbar { box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="index.php">TOEFL Mastery Hub</a>
            <div class="d-flex">
                <?php if(isLoggedIn()): ?>
                    <a href="<?= isAdmin() ? 'admin/index.php' : 'dashboard.php' ?>" class="btn btn-outline-primary">Dashboard</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-primary me-2">Login</a>
                    <a href="register.php" class="btn btn-primary">Get Started</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <section class="hero text-center">
        <div class="container" data-aos="fade-up">
            <h1 class="display-3 fw-bold mb-4">Master TOEFL with Smart Learning</h1>
            <p class="lead mb-5">Improve your Listening, Structure, and Reading skills with interactive practice tests, games, and modern learning tools.</p>
            <a href="register.php" class="btn-neon btn-lg me-2">Get Started</a>
            <a href="login.php" class="btn btn-outline-light btn-lg px-4">Try Demo</a>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold" data-aos="fade-up">Why Choose Us?</h2>
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-right">
                    <div class="card feature-card p-4 h-100">
                        <h4 class="text-primary mb-3">Interactive Materials</h4>
                        <p class="text-muted mb-0">Comprehensive 8 modules covering Structure, Written Expression, Reading, and Listening strategies.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up">
                    <div class="card feature-card p-4 h-100">
                        <h4 class="text-primary mb-3">Gamified Learning</h4>
                        <p class="text-muted mb-0">Play Grammar Battle and earn XP. Learning TOEFL has never been this engaging.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-left">
                    <div class="card feature-card p-4 h-100">
                        <h4 class="text-primary mb-3">Real Test Simulation</h4>
                        <p class="text-muted mb-0">Experience timed TOEFL tests with instant scoring and weakness analysis.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2026 TOEFL Mastery Hub.Group 11 and Group 12.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init();</script>
</body>
</html>