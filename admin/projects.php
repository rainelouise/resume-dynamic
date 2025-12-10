<?php
session_start();
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../classes/Project.php';

$project = new Project();
$message = '';
$messageType = '';
$editingId = null;
$editData = null;

// Get message from session (PRG pattern)
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $messageType = $_SESSION['message_type'] ?? 'info';
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $projectData = $project->read($id);
    if ($projectData && $project->delete($id)) {
        // Delete image file if it exists and is not in assets/images
        $imagePath = $projectData['image_path'];
        if ($imagePath && strpos($imagePath, 'uploads/projects/') !== false && file_exists('../' . $imagePath)) {
            unlink('../' . $imagePath);
        }
        $_SESSION['message'] = 'Project deleted successfully';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Failed to delete project';
        $_SESSION['message_type'] = 'danger';
    }
    header('Location: projects.php');
    exit;
}

// Handle edit request
if (isset($_GET['edit'])) {
    $editingId = (int)$_GET['edit'];
    $editData = $project->read($editingId);
    if (!$editData) {
        $editingId = null;
        $editData = null;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $tech_used = $_POST['tech_used'] ?? '';
    $id = $_POST['id'] ?? null;

    // Get existing image path if editing
    if ($id && $editData) {
        $image_path = $editData['image_path'] ?? '';
    } else {
        $image_path = '';
    }

    if (empty($title) || empty($description) || empty($tech_used)) {
        $_SESSION['message'] = 'Title, description, and tech used are required';
        $_SESSION['message_type'] = 'danger';
        header('Location: projects.php');
        exit;
    } else {
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/projects/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $fileExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($fileExtension, $allowedExtensions)) {
                $fileName = uniqid() . '_' . time() . '.' . $fileExtension;
                $targetPath = $uploadDir . $fileName;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    // Delete old image if updating and old image is in uploads folder
                    if ($id && $editData && strpos($editData['image_path'], 'uploads/projects/') !== false) {
                        $oldPath = '../' . $editData['image_path'];
                        if (file_exists($oldPath)) {
                            unlink($oldPath);
                        }
                    }
                    $image_path = 'uploads/projects/' . $fileName;
                } else {
                    $_SESSION['message'] = 'Failed to upload image';
                    $_SESSION['message_type'] = 'danger';
                    header('Location: projects.php');
                    exit;
                }
            } else {
                $_SESSION['message'] = 'Invalid image format. Allowed: JPG, PNG, GIF';
                $_SESSION['message_type'] = 'danger';
                header('Location: projects.php');
                exit;
            }
        } elseif (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $_SESSION['message'] = 'Image upload error';
            $_SESSION['message_type'] = 'danger';
            header('Location: projects.php');
            exit;
        }

        $hasError = false;
        if ($id) {
            // Update existing
            if ($project->update($id, $title, $description, $tech_used, $image_path)) {
                $_SESSION['message'] = 'Project updated successfully';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Failed to update project';
                $_SESSION['message_type'] = 'danger';
                $hasError = true;
            }
        } else {
            // Create new - image is required for new projects
            if (empty($image_path)) {
                $_SESSION['message'] = 'Image is required for new projects';
                $_SESSION['message_type'] = 'danger';
                $hasError = true;
            } elseif ($project->create($title, $description, $tech_used, $image_path)) {
                $_SESSION['message'] = 'Project created successfully';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Failed to create project';
                $_SESSION['message_type'] = 'danger';
                $hasError = true;
            }
        }

        // Redirect to prevent form resubmission
        header('Location: projects.php');
        exit;
    }
}

// Get all projects
$projects = $project->getAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects - Admin</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <style>
        body {
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header h1 {
            margin: 0;
            color: #333;
        }
        .btn-back {
            background: #6c757d;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
        }
        .btn-back:hover {
            background: #5a6268;
            color: white;
        }
        .form-container, .list-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .form-container h2, .list-container h2 {
            color: #667eea;
            margin-bottom: 20px;
        }
        .btn-submit {
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
        }
        .btn-submit:hover {
            background: #5568d3;
        }
        .btn-cancel {
            background: #6c757d;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            margin-left: 10px;
        }
        .btn-cancel:hover {
            background: #5a6268;
            color: white;
        }
        .project-item {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 15px;
            display: flex;
            gap: 20px;
        }
        .project-image {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 5px;
        }
        .project-info {
            flex: 1;
        }
        .project-info h4 {
            margin: 0 0 10px 0;
            color: #333;
        }
        .project-info p {
            margin: 5px 0;
            color: #666;
        }
        .project-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .project-actions a {
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            text-align: center;
        }
        .btn-edit {
            background: #28a745;
            color: white;
        }
        .btn-edit:hover {
            background: #218838;
            color: white;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        .btn-delete:hover {
            background: #c82333;
            color: white;
        }
        .current-image {
            margin-top: 10px;
        }
        .current-image img {
            max-width: 200px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Manage Projects</h1>
            <a href="dashboard.php" class="btn-back">Back to Dashboard</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="form-container">
            <h2><?php echo $editingId ? 'Edit Project' : 'Add New Project'; ?></h2>
            <form method="POST" action="" enctype="multipart/form-data">
                <?php if ($editingId): ?>
                    <input type="hidden" name="id" value="<?php echo $editingId; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="title"><strong>Title</strong></label>
                    <input type="text" class="form-control" id="title" name="title"
                           value="<?php echo htmlspecialchars($editData['title'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="description"><strong>Description</strong></label>
                    <textarea class="form-control" id="description" name="description" rows="5" required><?php echo htmlspecialchars($editData['description'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="tech_used"><strong>Tech Used</strong></label>
                    <input type="text" class="form-control" id="tech_used" name="tech_used"
                           value="<?php echo htmlspecialchars($editData['tech_used'] ?? ''); ?>" required>
                    <small class="form-text text-muted">e.g., HTML, Tailwind CSS, PHP, MySQL</small>
                </div>

                <div class="form-group">
                    <label for="image"><strong>Project Image</strong></label>
                    <input type="file" class="form-control-file" id="image" name="image"
                           accept="image/jpeg,image/jpg,image/png,image/gif" <?php echo $editingId ? '' : 'required'; ?>>
                    <small class="form-text text-muted">Allowed formats: JPG, PNG, GIF<?php echo $editingId ? ' (Leave empty to keep current image)' : ''; ?></small>
                    <?php if ($editingId && $editData && $editData['image_path']): ?>
                        <div class="current-image">
                            <p><strong>Current Image:</strong></p>
                            <img src="../<?php echo htmlspecialchars($editData['image_path']); ?>" alt="Current project image">
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-submit">
                    <?php echo $editingId ? 'Update' : 'Add'; ?> Project
                </button>
                <?php if ($editingId): ?>
                    <a href="projects.php" class="btn-cancel">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="list-container">
            <h2>Existing Projects</h2>
            <?php if (empty($projects)): ?>
                <p class="text-muted">No projects added yet.</p>
            <?php else: ?>
                <?php foreach ($projects as $p): ?>
                    <div class="project-item">
                        <img src="../<?php echo htmlspecialchars($p['image_path']); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>" class="project-image">
                        <div class="project-info">
                            <h4><?php echo htmlspecialchars($p['title']); ?></h4>
                            <p><?php echo htmlspecialchars($p['description']); ?></p>
                            <p><strong>Tech Used:</strong> <?php echo htmlspecialchars($p['tech_used']); ?></p>
                        </div>
                        <div class="project-actions">
                            <a href="?edit=<?php echo $p['id']; ?>" class="btn-edit">Edit</a>
                            <a href="?delete=<?php echo $p['id']; ?>" class="btn-delete"
                               onclick="return confirm('Are you sure you want to delete this project?')">Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>