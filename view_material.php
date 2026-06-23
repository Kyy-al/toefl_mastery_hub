<?php
require 'config/database.php';
require 'includes/functions.php';
if (!isLoggedIn()) redirect('login.php');

if (!isset($_GET['id'])) redirect('materials.php');
 $id = $_GET['id'];

 $stmt = $pdo->prepare("SELECT * FROM materials WHERE id = ?");
 $stmt->execute([$id]);
 $material = $stmt->fetch();

if(!$material) redirect('materials.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($material['title']) ?> - TOEFL Mastery Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; }
        .sidebar { min-height: 100vh; background: #1e272e; color: white; position: fixed; width: 250px; }
        .sidebar a { color: #d2dae2; text-decoration: none; padding: 18px 25px; display: block; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #00a8ff; color: white; }
        .main-content { margin-left: 250px; padding: 30px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="p-4 border-bottom border-secondary">TOEFL Hub</h4>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="materials.php" class="active">📚 Materials</a>
        <a href="practice.php">📝 Practice Test</a>
        <a href="games.php">🎮 Games</a>
        <a href="leaderboard.php">🏆 Leaderboard</a>
        <a href="logout.php" class="text-danger">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="card p-5">
            <a href="materials.php" class="text-primary text-decoration-none mb-3 d-block">&larr; Back to Materials</a>
            <span class="badge bg-primary mb-2"><?= htmlspecialchars($material['category']) ?></span>
            <h2 class="fw-bold mb-4"><?= htmlspecialchars($material['title']) ?></h2>
            <hr>
            <div class="content fs-5 lh-base">
                <?= $material['content'] ?>
            </div>
            <div class="mt-5 p-4 bg-light rounded text-center">
                <h5>Ready to test your knowledge?</h5>
                <a href="practice.php" class="btn btn-primary fw-bold mt-2 px-4">Take Structure Test</a>
            </div>
        </div>
    </div>
</body>
</html>