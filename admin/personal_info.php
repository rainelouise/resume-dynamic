<?php
session_start();
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../classes/PersonalInfo.php';

$personalInfo = new PersonalInfo();
$message = '';
$messageType = '';

// Get message from session (PRG pattern)
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $messageType = $_SESSION['message_type'] ?? 'info';
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

// Get existing personal info
$personal = $personalInfo->read();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $id = $_POST['id'] ?? null;

    if (empty($name) || empty($title) || empty($description)) {
        $_SESSION['message'] = 'All fields are required';
        $_SESSION['message_type'] = 'danger';
    } else {
        if ($id) {
            // Update existing
            if ($personalInfo->update($id, $name, $title, $description)) {
                $_SESSION['message'] = 'Personal information updated successfully';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Failed to update personal information';
                $_SESSION['message_type'] = 'danger';
            }
        } else {
            // Create new if doesn't exist
            if ($personalInfo->create($name, $title, $description)) {
                $_SESSION['message'] = 'Personal information created successfully';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Failed to create personal information';
                $_SESSION['message_type'] = 'danger';
            }
        }
    }

    // Redirect to prevent form resubmission
    header('Location: personal_info.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Personal Info - Admin</title>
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Manage Personal Information</h1>
            <a href="dashboard.php" class="btn-back">Back to Dashboard</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <?php if ($personal): ?>
                <input type="hidden" name="id" value="<?php echo $personal['id']; ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="name"><strong>Name</strong></label>
                <input type="text" class="form-control" id="name" name="name"
                       value="<?php echo htmlspecialchars($personal['name'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="title"><strong>Title/Profession</strong></label>
                <input type="text" class="form-control" id="title" name="title"
                       value="<?php echo htmlspecialchars($personal['title'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label for="description"><strong>Description</strong></label>
                <textarea class="form-control" id="description" name="description" rows="4" required><?php echo htmlspecialchars($personal['description'] ?? ''); ?></textarea>
            </div>

            <button type="submit" class="btn btn-submit"><?php echo $personal ? 'Update' : 'Create'; ?> Personal Information</button>
        </form>
    </div>
</body>
</html>