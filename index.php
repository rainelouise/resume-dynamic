<?php
require_once __DIR__ . '/classes/PersonalInfo.php';
require_once __DIR__ . '/classes/About.php';
require_once __DIR__ . '/classes/TechnicalSkill.php';
require_once __DIR__ . '/classes/Project.php';
require_once __DIR__ . '/classes/Education.php';
require_once __DIR__ . '/classes/Certification.php';

// Fetch data from database
$personalInfo = new PersonalInfo();
$about = new About();
$technicalSkill = new TechnicalSkill();
$project = new Project();
$education = new Education();
$certification = new Certification();

$personal = $personalInfo->read();
$aboutData = $about->read();
$skills = $technicalSkill->getAll();
$projects = $project->getAll();
$educations = $education->getAll();
$certifications = $certification->getAll();

// Default values if database is empty
$name = $personal['name'] ?? 'Raine Caldo';
$title = $personal['title'] ?? 'Software Engineer';
$description = $personal['description'] ?? 'I am a software engineer with expertise in building robust, efficient, and scalable web applications. Skilled in full-stack development, clean coding practices, and problem-solving, I create solutions that drive real impact and innovation.';
$aboutContent = $aboutData['content'] ?? '';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <title>Resume Website</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="assets/images/favicon.png" type="image/png">

    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/lineicons.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/default.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div class="preloader">
        <div class="loader">
            <div class="ytp-spinner">
                <div class="ytp-spinner-container">
                    <div class="ytp-spinner-rotator">
                        <div class="ytp-spinner-left">
                            <div class="ytp-spinner-circle"></div>
                        </div>
                        <div class="ytp-spinner-right">
                            <div class="ytp-spinner-circle"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--====== HEADER START ======-->
    <section class="header_area">
        <div class="header_navbar">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-expand-lg">
                            <a class="navbar-brand" href="index.php">
                            </a>
                            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                            </button>

                            <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                                <ul id="nav" class="navbar-nav ml-auto">
                                    <li class="nav-item active"><a class="page-scroll" href="#home">Home</a></li>
                                    <li class="nav-item"><a class="page-scroll" href="#about">About</a></li>
                                    <li class="nav-item"><a class="page-scroll" href="#skills">Technical Skills</a></li>
                                    <li class="nav-item"><a class="page-scroll" href="#project">Projects</a></li>
                                    <li class="nav-item"><a class="page-scroll" href="#education">Education</a></li>
                                    <li class="nav-item"><a href="admin/login.php">Admin</a></li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div id="home" class="header_hero d-flex align-items-center" style="min-height: 500px;">
            <ul class="header_social d-none d-lg-block">
                <li><a href="#"><i class="lni lni-facebook-filled"></i></a></li>
                <li><a href="#"><i class="lni lni-twitter-filled"></i></a></li>
                <li><a href="#"><i class="lni lni-instagram-filled"></i></a></li>
                <li><a href="#"><i class="lni lni-linkedin-original"></i></a></li>
            </ul>

            <div class="container">
                <div class="row align-items-stretch justify-content-center justify-content-lg-between">
                    <div class="col-lg-6 d-flex align-items-center">
                        <div class="header_hero_content">
                            <h5 class="header_sub_title">Hello, I'm</h5>
                            <h2 class="header_title"><?php echo htmlspecialchars($name); ?></h2>
                            <span><?php echo htmlspecialchars($title); ?></span>
                            <p><?php echo htmlspecialchars($description); ?></p>
                        </div>
                    </div>
                    <div class="col-lg-6 d-flex align-items-center justify-content-center">
                        <!-- Empty hero image placeholder to maintain height -->
                        <div class="header_hero_image" style="height: 850px; width: 100%;"></div>
                    </div>
                </div>
            </div>
            <div class="header_hero_shape d-none d-lg-block"></div>
        </div>
    </section>
    <!--====== HEADER END ======-->


    <!--====== ABOUT START ======-->
    <section id="about" class="about_area pt-70 pb-120">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-6 col-md-9">
                    <div class="about_image mt-50">
                        <img src="<?php echo htmlspecialchars($aboutData['image_path'] ?? 'assets/images/about-hero.png'); ?>" alt="About Me">
                        <div class="about_shape"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about_content mt-45">
                        <div class="section_title">
                            <h5 class="sub_title">About Me</h5>
                            <h3 class="main_title">Get to Know Me</h3>
                            <ul class="line">
                                <li></li>
                                <li></li>
                                <li></li>
                            </ul>
                        </div>
                        <?php if ($aboutContent): ?>
                            <?php
                            // Split content by double newlines to create paragraphs
                            $paragraphs = preg_split('/\n\s*\n/', $aboutContent);
                            foreach ($paragraphs as $paragraph):
                                $paragraph = trim($paragraph);
                                if (!empty($paragraph)):
                            ?>
                                    <p><?php echo nl2br(htmlspecialchars($paragraph)); ?></p>
                            <?php
                                endif;
                            endforeach;
                            ?>
                        <?php else: ?>
                            <p>No about content available.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== ABOUT END ======-->

    <!--====== TECHNICAL SKILLS START ======-->
    <section id="skills" class="services_area pt-115 pb-120 gray-bg">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="section_title text-center pb-30">
                        <h5 class="sub_title">Technical Skills</h5>
                        <h3 class="main_title">Tech Stack I Use</h3>
                        <ul class="line">
                            <li></li>
                            <li></li>
                            <li></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row">
                <?php if (!empty($skills)): ?>
                    <?php
                    $icons = ['lni-code', 'lni-network', 'lni-layers', 'lni-cog', 'lni-database', 'lni-server'];
                    $iconIndex = 0;
                    foreach ($skills as $skill):
                        $icon = $icons[$iconIndex % count($icons)];
                        $iconIndex++;
                    ?>
                        <div class="col-lg-4 col-sm-6">
                            <div class="single_service mt-30">
                                <div class="service_icon"><i class="lni <?php echo $icon; ?>"></i></div>
                                <div class="service_content">
                                    <h4 class="service_title"><?php echo htmlspecialchars($skill['category']); ?></h4>
                                    <p><?php echo htmlspecialchars($skill['description']); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <p class="text-center">No technical skills available.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <!--====== TECH SKILLS END ======-->

    <!--====== PROJECTS START ======-->
    <section id="project" class="services_area pt-115 pb-120">
        <div class="container">
            <div class="section_title text-center pb-30">
                <h5 class="sub_title">Projects</h5>
                <h3 class="main_title">Sample Project Templates</h3>
                <ul class="line">
                    <li></li>
                    <li></li>
                    <li></li>
                </ul>
            </div>

            <div class="row justify-content-center">
                <?php if (!empty($projects)): ?>
                    <?php foreach ($projects as $proj): ?>
                        <div class="col-lg-6 col-sm-6 mb-4 d-flex">
                            <div class="single_service mt-30 flex-grow-1 d-flex flex-column">
                                <div class="service_icon">
                                    <img src="<?php echo htmlspecialchars($proj['image_path']); ?>" alt="<?php echo htmlspecialchars($proj['title']); ?>" class="img-fluid rounded">
                                </div>
                                <div class="service_content mt-3 flex-grow-1 d-flex flex-column justify-between">
                                    <div>
                                        <h4 class="service_title"><?php echo htmlspecialchars($proj['title']); ?></h4>
                                        <p><?php echo htmlspecialchars($proj['description']); ?></p>
                                    </div>
                                    <p class="mt-2"><strong>Tech Used:</strong> <?php echo htmlspecialchars($proj['tech_used']); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <p class="text-center">No projects available.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <!--====== PROJECTS END ======-->


    <!--====== EDUCATION START ======-->
    <section id="education" class="call_to_action_area">
        <div class="container">
            <div class="call_to_action_wrapper">
                <div class="call_to_action_box d-md-flex justify-content-between align-items-center">
                    <div class="call_to_action_content">
                        <h3 class="action_title">Education & Certifications</h3>
                        <ul class="line">
                            <li></li>
                            <li></li>
                            <li></li>
                        </ul>
                        <?php if (!empty($educations)): ?>
                            <?php foreach ($educations as $edu): ?>
                                <p><strong><?php echo htmlspecialchars($edu['degree']); ?></strong><br><?php echo htmlspecialchars($edu['institution']); ?></p>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <?php if (!empty($certifications)): ?>
                            <p><strong>Certifications:</strong></p>
                            <ul>
                                <?php foreach ($certifications as $cert): ?>
                                    <li><?php echo htmlspecialchars($cert['title']); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <?php if (empty($educations) && empty($certifications)): ?>
                            <p>No education or certifications available.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== EDUCATION END ======-->

    <!--====== JS FILES ======-->
    <script src="assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="assets/js/vendor/modernizr-3.7.1.min.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/jquery.appear.min.js"></script>
    <script src="assets/js/jquery.easing.min.js"></script>
    <script src="assets/js/scrolling-nav.js"></script>
    <script src="assets/js/main.js"></script>

</body>

</html>