<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../classes/Auth.php';

$auth = new Auth();

if (isset($_GET['logout'])) {
    $auth->logout();
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Resume</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <style>
        body {
            background: #f5f5f5;
            padding: 20px;
        }
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .dashboard-header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .dashboard-header h1 {
            margin: 0;
            color: #333;
        }
        .header-buttons {
            display: flex;
            gap: 10px;
        }
        .btn-view {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
        }
        .btn-view:hover {
            background: #218838;
            color: white;
        }
        .btn-logout {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
        }
        .btn-logout:hover {
            background: #c82333;
            color: white;
        }
        .card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card h3 {
            color: #667eea;
            margin-bottom: 15px;
        }
        .card p {
            color: #666;
            margin-bottom: 20px;
        }
        .btn-manage {
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-manage:hover {
            background: #5568d3;
            color: white;
        }
        .row {
            display: flex;
            flex-wrap: wrap;
            margin: -10px;
        }
        .col-md-6 {
            flex: 0 0 50%;
            padding: 10px;
        }
        @media (max-width: 768px) {
            .col-md-6 {
                flex: 0 0 100%;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>Admin Dashboard</h1>
            <div class="header-buttons">
                <a href="../index.php" class="btn-view" target="_blank">View Resume</a>
                <a href="?logout=1" class="btn-logout">Logout</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <h3>Personal Information</h3>
                    <p>Manage your name, title, and header description.</p>
                    <a href="personal_info.php" class="btn-manage">Manage Personal Info</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <h3>About Section</h3>
                    <p>Manage your personal information and about content.</p>
                    <a href="about.php" class="btn-manage">Manage About</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <h3>Technical Skills</h3>
                    <p>Add, edit, or remove technical skill categories and descriptions.</p>
                    <a href="skills.php" class="btn-manage">Manage Skills</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <h3>Projects</h3>
                    <p>Manage your portfolio projects, including images and descriptions.</p>
                    <a href="projects.php" class="btn-manage">Manage Projects</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <h3>Education & Certifications</h3>
                    <p>Update your education background and certifications.</p>
                    <a href="education.php" class="btn-manage">Manage Education</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>