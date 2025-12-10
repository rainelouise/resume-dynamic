<?php
session_start();
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../classes/TechnicalSkill.php';

$skill = new TechnicalSkill();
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
    if ($skill->delete($id)) {
        $_SESSION['message'] = 'Skill deleted successfully';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Failed to delete skill';
        $_SESSION['message_type'] = 'danger';
    }
    header('Location: skills.php');
    exit;
}

// Handle edit request
if (isset($_GET['edit'])) {
    $editingId = (int)$_GET['edit'];
    $editData = $skill->read($editingId);
    if (!$editData) {
        $editingId = null;
        $editData = null;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = $_POST['category'] ?? '';
    $description = $_POST['description'] ?? '';
    $id = $_POST['id'] ?? null;

    if (empty($category) || empty($description)) {
        $_SESSION['message'] = 'Category and description are required';
        $_SESSION['message_type'] = 'danger';
    } else {
        if ($id) {
            // Update existing
            if ($skill->update($id, $category, $description)) {
                $_SESSION['message'] = 'Skill updated successfully';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Failed to update skill';
                $_SESSION['message_type'] = 'danger';
            }
        } else {
            // Create new
            if ($skill->create($category, $description)) {
                $_SESSION['message'] = 'Skill created successfully';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Failed to create skill';
                $_SESSION['message_type'] = 'danger';
            }
        }
    }

    // Redirect to prevent form resubmission
    header('Location: skills.php');
    exit;
}

// Get all skills
$skills = $skill->getAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Technical Skills - Admin</title>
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
        .skill-item {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .skill-info h4 {
            margin: 0 0 5px 0;
            color: #333;
        }
        .skill-info p {
            margin: 0;
            color: #666;
        }
        .skill-actions a {
            margin-left: 10px;
            padding: 5px 15px;
            border-radius: 5px;
            text-decoration: none;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Manage Technical Skills</h1>
            <a href="dashboard.php" class="btn-back">Back to Dashboard</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="form-container">
            <h2><?php echo $editingId ? 'Edit Skill' : 'Add New Skill'; ?></h2>
            <form method="POST" action="">
                <?php if ($editingId): ?>
                    <input type="hidden" name="id" value="<?php echo $editingId; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="category"><strong>Category</strong></label>
                    <input type="text" class="form-control" id="category" name="category"
                           value="<?php echo htmlspecialchars($editData['category'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="description"><strong>Description</strong></label>
                    <textarea class="form-control" id="description" name="description" rows="3" required><?php echo htmlspecialchars($editData['description'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="btn btn-submit">
                    <?php echo $editingId ? 'Update' : 'Add'; ?> Skill
                </button>
                <?php if ($editingId): ?>
                    <a href="skills.php" class="btn-cancel">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="list-container">
            <h2>Existing Skills</h2>
            <?php if (empty($skills)): ?>
                <p class="text-muted">No skills added yet.</p>
            <?php else: ?>
                <?php foreach ($skills as $s): ?>
                    <div class="skill-item">
                        <div class="skill-info">
                            <h4><?php echo htmlspecialchars($s['category']); ?></h4>
                            <p><?php echo htmlspecialchars($s['description']); ?></p>
                        </div>
                        <div class="skill-actions">
                            <a href="?edit=<?php echo $s['id']; ?>" class="btn-edit">Edit</a>
                            <a href="?delete=<?php echo $s['id']; ?>" class="btn-delete"
                               onclick="return confirm('Are you sure you want to delete this skill?')">Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>