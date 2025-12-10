<?php
session_start();
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../classes/Education.php';
require_once __DIR__ . '/../classes/Certification.php';

$education = new Education();
$certification = new Certification();
$message = '';
$messageType = '';
$editingEduId = null;
$editingCertId = null;
$editEduData = null;
$editCertData = null;

// Get message from session (PRG pattern)
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $messageType = $_SESSION['message_type'] ?? 'info';
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

// Handle education delete
if (isset($_GET['delete_edu'])) {
    $id = (int)$_GET['delete_edu'];
    if ($education->delete($id)) {
        $_SESSION['message'] = 'Education deleted successfully';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Failed to delete education';
        $_SESSION['message_type'] = 'danger';
    }
    header('Location: education.php');
    exit;
}

// Handle certification delete
if (isset($_GET['delete_cert'])) {
    $id = (int)$_GET['delete_cert'];
    if ($certification->delete($id)) {
        $_SESSION['message'] = 'Certification deleted successfully';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Failed to delete certification';
        $_SESSION['message_type'] = 'danger';
    }
    header('Location: education.php');
    exit;
}

// Handle education edit request
if (isset($_GET['edit_edu'])) {
    $editingEduId = (int)$_GET['edit_edu'];
    $editEduData = $education->read($editingEduId);
    if (!$editEduData) {
        $editingEduId = null;
        $editEduData = null;
    }
}

// Handle certification edit request
if (isset($_GET['edit_cert'])) {
    $editingCertId = (int)$_GET['edit_cert'];
    $editCertData = $certification->read($editingCertId);
    if (!$editCertData) {
        $editingCertId = null;
        $editCertData = null;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';

    if ($type === 'education') {
        $degree = $_POST['degree'] ?? '';
        $institution = $_POST['institution'] ?? '';
        $id = $_POST['id'] ?? null;

        if (empty($degree) || empty($institution)) {
            $_SESSION['message'] = 'Degree and institution are required';
            $_SESSION['message_type'] = 'danger';
        } else {
            if ($id) {
                if ($education->update($id, $degree, $institution)) {
                    $_SESSION['message'] = 'Education updated successfully';
                    $_SESSION['message_type'] = 'success';
                } else {
                    $_SESSION['message'] = 'Failed to update education';
                    $_SESSION['message_type'] = 'danger';
                }
            } else {
                if ($education->create($degree, $institution)) {
                    $_SESSION['message'] = 'Education added successfully';
                    $_SESSION['message_type'] = 'success';
                } else {
                    $_SESSION['message'] = 'Failed to add education';
                    $_SESSION['message_type'] = 'danger';
                }
            }
        }
    } elseif ($type === 'certification') {
        $title = $_POST['title'] ?? '';
        $id = $_POST['id'] ?? null;

        if (empty($title)) {
            $_SESSION['message'] = 'Certification title is required';
            $_SESSION['message_type'] = 'danger';
        } else {
            if ($id) {
                if ($certification->update($id, $title)) {
                    $_SESSION['message'] = 'Certification updated successfully';
                    $_SESSION['message_type'] = 'success';
                } else {
                    $_SESSION['message'] = 'Failed to update certification';
                    $_SESSION['message_type'] = 'danger';
                }
            } else {
                if ($certification->create($title)) {
                    $_SESSION['message'] = 'Certification added successfully';
                    $_SESSION['message_type'] = 'success';
                } else {
                    $_SESSION['message'] = 'Failed to add certification';
                    $_SESSION['message_type'] = 'danger';
                }
            }
        }
    }

    // Redirect to prevent form resubmission
    header('Location: education.php');
    exit;
}

// Get all data
$educations = $education->getAll();
$certifications = $certification->getAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Education & Certifications - Admin</title>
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
        .section-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .section-container h2 {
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
        .item-list {
            margin-top: 20px;
        }
        .item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .item-info h4 {
            margin: 0 0 5px 0;
            color: #333;
        }
        .item-info p {
            margin: 0;
            color: #666;
        }
        .item-actions a {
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
            <h1>Manage Education & Certifications</h1>
            <a href="dashboard.php" class="btn-back">Back to Dashboard</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <!-- Education Section -->
        <div class="section-container">
            <h2><?php echo $editingEduId ? 'Edit Education' : 'Add Education'; ?></h2>
            <form method="POST" action="">
                <input type="hidden" name="type" value="education">
                <?php if ($editingEduId): ?>
                    <input type="hidden" name="id" value="<?php echo $editingEduId; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="degree"><strong>Degree</strong></label>
                    <input type="text" class="form-control" id="degree" name="degree"
                           value="<?php echo htmlspecialchars($editEduData['degree'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="institution"><strong>Institution</strong></label>
                    <input type="text" class="form-control" id="institution" name="institution"
                           value="<?php echo htmlspecialchars($editEduData['institution'] ?? ''); ?>" required>
                </div>

                <button type="submit" class="btn btn-submit">
                    <?php echo $editingEduId ? 'Update' : 'Add'; ?> Education
                </button>
                <?php if ($editingEduId): ?>
                    <a href="education.php" class="btn-cancel">Cancel</a>
                <?php endif; ?>
            </form>

            <div class="item-list">
                <h3>Existing Education</h3>
                <?php if (empty($educations)): ?>
                    <p class="text-muted">No education entries added yet.</p>
                <?php else: ?>
                    <?php foreach ($educations as $edu): ?>
                        <div class="item">
                            <div class="item-info">
                                <h4><?php echo htmlspecialchars($edu['degree']); ?></h4>
                                <p><?php echo htmlspecialchars($edu['institution']); ?></p>
                            </div>
                            <div class="item-actions">
                                <a href="?edit_edu=<?php echo $edu['id']; ?>" class="btn-edit">Edit</a>
                                <a href="?delete_edu=<?php echo $edu['id']; ?>" class="btn-delete"
                                   onclick="return confirm('Are you sure you want to delete this education entry?')">Delete</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Certifications Section -->
        <div class="section-container">
            <h2><?php echo $editingCertId ? 'Edit Certification' : 'Add Certification'; ?></h2>
            <form method="POST" action="">
                <input type="hidden" name="type" value="certification">
                <?php if ($editingCertId): ?>
                    <input type="hidden" name="id" value="<?php echo $editingCertId; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="title"><strong>Certification Title</strong></label>
                    <input type="text" class="form-control" id="title" name="title"
                           value="<?php echo htmlspecialchars($editCertData['title'] ?? ''); ?>" required>
                </div>

                <button type="submit" class="btn btn-submit">
                    <?php echo $editingCertId ? 'Update' : 'Add'; ?> Certification
                </button>
                <?php if ($editingCertId): ?>
                    <a href="education.php" class="btn-cancel">Cancel</a>
                <?php endif; ?>
            </form>

            <div class="item-list">
                <h3>Existing Certifications</h3>
                <?php if (empty($certifications)): ?>
                    <p class="text-muted">No certifications added yet.</p>
                <?php else: ?>
                    <?php foreach ($certifications as $cert): ?>
                        <div class="item">
                            <div class="item-info">
                                <h4><?php echo htmlspecialchars($cert['title']); ?></h4>
                            </div>
                            <div class="item-actions">
                                <a href="?edit_cert=<?php echo $cert['id']; ?>" class="btn-edit">Edit</a>
                                <a href="?delete_cert=<?php echo $cert['id']; ?>" class="btn-delete"
                                   onclick="return confirm('Are you sure you want to delete this certification?')">Delete</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>