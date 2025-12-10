<?php
session_start();
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../classes/About.php';

$about = new About();
$message = '';
$messageType = '';

// Get message from session (PRG pattern)
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $messageType = $_SESSION['message_type'] ?? 'info';
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = $_POST['content'] ?? '';
    $id = $_POST['id'] ?? null;
    $image_path = $aboutData['image_path'] ?? 'assets/images/about-hero.png';

    if (empty($content)) {
        $_SESSION['message'] = 'Content cannot be empty';
        $_SESSION['message_type'] = 'danger';
    } else {
        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/about/';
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
                    if ($id && $aboutData && isset($aboutData['image_path']) && strpos($aboutData['image_path'], 'uploads/about/') !== false) {
                        $oldPath = '../' . $aboutData['image_path'];
                        if (file_exists($oldPath)) {
                            unlink($oldPath);
                        }
                    }
                    $image_path = 'uploads/about/' . $fileName;
                } else {
                    $_SESSION['message'] = 'Failed to upload image';
                    $_SESSION['message_type'] = 'danger';
                    header('Location: about.php');
                    exit;
                }
            } else {
                $_SESSION['message'] = 'Invalid image format. Allowed: JPG, PNG, GIF';
                $_SESSION['message_type'] = 'danger';
                header('Location: about.php');
                exit;
            }
        } elseif (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $_SESSION['message'] = 'Image upload error';
            $_SESSION['message_type'] = 'danger';
            header('Location: about.php');
            exit;
        }

        if ($id) {
            // Update existing
            if ($about->update($id, $content, $image_path)) {
                $_SESSION['message'] = 'About content updated successfully';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Failed to update about content';
                $_SESSION['message_type'] = 'danger';
            }
        } else {
            // Create new
            if ($about->create($content, $image_path)) {
                $_SESSION['message'] = 'About content created successfully';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Failed to create about content';
                $_SESSION['message_type'] = 'danger';
            }
        }
    }

    // Redirect to prevent form resubmission
    header('Location: about.php');
    exit;
}

// Get existing about content
$aboutData = $about->read();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage About - Admin</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <style>
        body {
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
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
        .form-group {
            margin-bottom: 20px;
        }
        .btn-submit {
            background: #667eea;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
        }
        .btn-submit:hover {
            background: #5568d3;
        }
        textarea {
            min-height: 300px;
        }
        .current-image {
            margin-top: 10px;
        }
        .current-image img {
            max-width: 300px;
            border-radius: 5px;
            border: 2px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Manage About Section</h1>
            <a href="dashboard.php" class="btn-back">Back to Dashboard</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <?php if ($aboutData): ?>
                <input type="hidden" name="id" value="<?php echo $aboutData['id']; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="image"><strong>About Photo</strong></label>
                <input type="file" class="form-control-file" id="image" name="image"
                       accept="image/jpeg,image/jpg,image/png,image/gif">
                <small class="form-text text-muted">Allowed formats: JPG, PNG, GIF (Leave empty to keep current image)</small>
                <?php if ($aboutData && isset($aboutData['image_path']) && $aboutData['image_path']): ?>
                    <div class="current-image">
                        <p><strong>Current Photo:</strong></p>
                        <img src="../<?php echo htmlspecialchars($aboutData['image_path']); ?>" alt="Current about photo">
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="content"><strong>About Content</strong></label>
                <textarea class="form-control" id="content" name="content" required><?php echo htmlspecialchars($aboutData['content'] ?? ''); ?></textarea>
                <small class="form-text text-muted">Enter your about content. You can use line breaks for paragraphs.</small>
            </div>

            <button type="submit" class="btn btn-submit">
                <?php echo $aboutData ? 'Update' : 'Create'; ?> About Content
            </button>
        </form>
    </div>
</body>
</html>