<?php
require '../config/database.php';
require '../includes/functions.php';
if (!isLoggedIn() || !isAdmin()) {
    header("Location: ../login.php");
    exit();
}

// Handle Add Material
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $title = sanitize($_POST['title']);
    $category = sanitize($_POST['category']);
    $content = $_POST['content']; 
    $video_url = sanitize($_POST['video_url']);
    
    $image_path = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/";
        $image_name = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allow_types = array('jpg', 'jpeg', 'png', 'gif');
        if (in_array($imageFileType, $allow_types)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_path = 'uploads/' . $image_name;
            }
        }
    }
    
    $stmt = $pdo->prepare("INSERT INTO materials (title, category, content, video_url, image_path) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$title, $category, $content, $video_url, $image_path]);
    header("Location: materials.php");
    exit();
}

// Handle Update Material (EDIT)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = sanitize($_POST['title']);
    $category = sanitize($_POST['category']);
    $content = $_POST['content']; 
    $video_url = sanitize($_POST['video_url']);
    
    // Ambil data image lama
    $stmt_old = $pdo->prepare("SELECT image_path FROM materials WHERE id = ?");
    $stmt_old->execute([$id]);
    $old_data = $stmt_old->fetch();
    $image_path = $old_data['image_path']; // Defaultnya pakai gambar lama

    // Cek apakah admin upload gambar baru
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/";
        $image_name = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allow_types = array('jpg', 'jpeg', 'png', 'gif');
        
        if (in_array($imageFileType, $allow_types)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                // Hapus gambar lama jika ada
                if ($old_data['image_path'] && file_exists("../" . $old_data['image_path'])) {
                    unlink("../" . $old_data['image_path']);
                }
                $image_path = 'uploads/' . $image_name;
            }
        }
    }

    $stmt = $pdo->prepare("UPDATE materials SET title = ?, category = ?, content = ?, video_url = ?, image_path = ? WHERE id = ?");
    $stmt->execute([$title, $category, $content, $video_url, $image_path, $id]);
    header("Location: materials.php");
    exit();
}

// Handle Delete Material
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Hapus file gambar dari server sebelum hapus data DB
    $stmt_old = $pdo->prepare("SELECT image_path FROM materials WHERE id = ?");
    $stmt_old->execute([$id]);
    $old_data = $stmt_old->fetch();
    if ($old_data && $old_data['image_path'] && file_exists("../" . $old_data['image_path'])) {
        unlink("../" . $old_data['image_path']);
    }

    $stmt = $pdo->prepare("DELETE FROM materials WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: materials.php");
    exit();
}

// Cek apakah sedang dalam mode Edit
 $edit_mode = false;
 $edit_data = null;
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $stmt = $pdo->prepare("SELECT * FROM materials WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_data = $stmt->fetch();
}

 $materials = $pdo->query("SELECT * FROM materials ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Materials - TOEFL Mastery Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        .sidebar { min-height: 100vh; background: #1e272e; color: white; position: fixed; width: 250px; }
        .sidebar a { color: #d2dae2; text-decoration: none; padding: 18px 25px; display: block; transition: 0.3s; font-size: 1.1rem; }
        .sidebar a:hover, .sidebar a.active { background: #e74c3c; color: white; }
        .main-content { margin-left: 250px; padding: 30px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .material-img { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; }
    </style>
    
    <!-- Script TinyMCE untuk Editor Teks Rapi -->
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
      tinymce.init({
        selector: '#materialContent',
        menubar: false,
        plugins: 'lists link image autoresize',
        toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image',
        height: 400
      });
    </script>
</head>
<body>
    <div class="sidebar">
        <h4 class="p-4 border-bottom border-secondary">Admin Panel</h4>
        <a href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="materials.php" class="active"><i class="bi bi-book"></i> Manage Materials</a>
        <a href="../logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

    <div class="main-content">
        <h2 class="fw-bold mb-4"><i class="bi bi-journal-text me-2"></i>Manage Materials</h2>
        
        <!-- FORM ADD / EDIT -->
        <div class="card p-4 mb-4">
            <?php if($edit_mode): ?>
                <h5 class="mb-3 text-warning"><i class="bi bi-pencil-square me-1"></i> Edit Material: <?= htmlspecialchars($edit_data['title']) ?></h5>
            <?php else: ?>
                <h5 class="mb-3"><i class="bi bi-plus-circle me-1"></i> Add New Material</h5>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <?php if($edit_mode): ?>
                    <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                <?php endif; ?>

                <div class="row mb-3">
                    <div class="col-md-8">
                        <label class="form-label fw-bold">Material Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g., Structure Part 1" value="<?= $edit_mode ? htmlspecialchars($edit_data['title']) : '' ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Category</label>
                        <select name="category" class="form-control" required>
                            <?php $cats = ['Introduction', 'Structure', 'Written Expression', 'Reading', 'Listening']; ?>
                            <?php foreach($cats as $c): ?>
                                <option value="<?= $c ?>" <?= $edit_mode && $edit_data['category'] == $c ? 'selected' : '' ?>><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-8">
                        <label class="form-label fw-bold">YouTube Video URL (Optional)</label>
                        <input type="url" name="video_url" class="form-control" placeholder="https://www.youtube.com/watch?v=XXXXX" value="<?= $edit_mode ? htmlspecialchars($edit_data['video_url']) : '' ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Upload Image (Optional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <?php if($edit_mode && $edit_data['image_path']): ?>
                            <small class="text-success">Current image: <a href="../<?= $edit_data['image_path'] ?>" target="_blank">View</a> (Leave empty to keep it)</small>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Content</label>
                    <!-- ID materialContent wajib ada agar TinyMCE aktif di sini -->
                    <textarea name="content" id="materialContent" class="form-control" rows="10" required><?= $edit_mode ? $edit_data['content'] : '' ?></textarea>
                    <small class="text-muted">Gunakan toolbar di atas untuk membuat teks tebal, miring, atau list (poin-poin).</small>
                </div>
                
                <?php if($edit_mode): ?>
                    <button type="submit" name="update" class="btn btn-warning fw-bold"><i class="bi bi-save me-1"></i> Update Material</button>
                    <a href="materials.php" class="btn btn-secondary"><i class="bi bi-x-circle me-1"></i> Cancel Edit</a>
                <?php else: ?>
                    <button type="submit" name="add" class="btn btn-primary fw-bold"><i class="bi bi-plus-lg me-1"></i> Add Material</button>
                <?php endif; ?>
            </form>
        </div>

        <!-- TABLE LIST MATERIALS -->
        <div class="card p-4">
            <h5 class="mb-3">Existing Materials</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Video</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($materials as $m): ?>
                        <tr>
                            <td><?= $m['id'] ?></td>
                            <td>
                                <?php if($m['image_path']): ?>
                                    <img src="../<?= $m['image_path'] ?>" class="material-img" alt="Img">
                                <?php else: ?>
                                    <span class="text-muted">No Img</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($m['title']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($m['category']) ?></span></td>
                            <td>
                                <?php if($m['video_url']): ?>
                                    <a href="<?= $m['video_url'] ?>" target="_blank" class="btn btn-sm btn-outline-danger"><i class="bi bi-youtube"></i> Video</a>
                                <?php else: ?>
                                    <span class="text-muted">No Video</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="materials.php?edit=<?= $m['id'] ?>" class="btn btn-sm btn-warning fw-bold"><i class="bi bi-pencil"></i> Edit</a>
                                <a href="materials.php?delete=<?= $m['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to DELETE this material?')"><i class="bi bi-trash"></i> Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>