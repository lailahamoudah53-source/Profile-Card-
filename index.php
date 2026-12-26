
<?php
// ============================================
// PROFILECRAFT - PROFILE CARD GENERATOR
// ============================================

// 1. Five profile templates
$templates = [
    "purple" => [
        "name" => "Purple Modern",
        "description" => "Modern and creative",
        "color" => "#8b3dff"
    ],
    "blue" => [
        "name" => "Ocean Blue",
        "description" => "Professional look",
        "color" => "#168bff"
    ],
    "green" => [
        "name" => "Fresh Green",
        "description" => "Clean and fresh",
        "color" => "#19b86b"
    ],
    "pink" => [
        "name" => "Elegant Pink",
        "description" => "Stylish design",
        "color" => "#ed55a5"
    ],
    "orange" => [
        "name" => "Sunset Orange",
        "description" => "Warm and attractive",
        "color" => "#f39b32"
    ]
];

// 2. Five sample people (associative arrays)
$people = [
    [
        "name" => "Sarah Ahmed",
        "role" => "Developer",
        "skills" => ["PHP", "HTML", "JavaScript"],
        "image_url" => "https://i.pravatar.cc/300?img=47",
        "template" => "purple"
    ],
    [
        "name" => "Omar Khaled",
        "role" => "Designer",
        "skills" => ["UI Design", "Figma", "CSS"],
        "image_url" => "https://i.pravatar.cc/300?img=12",
        "template" => "pink"
    ],
    [
        "name" => "Maya Ali",
        "role" => "Manager",
        "skills" => ["Leadership", "Planning", "Teamwork"],
        "image_url" => "https://i.pravatar.cc/300?img=44",
        "template" => "green"
    ],
    [
        "name" => "Adam Saleh",
        "role" => "Analyst",
        "skills" => ["Data Analysis", "Excel", "SQL"],
        "image_url" => "https://i.pravatar.cc/300?img=13",
        "template" => "orange"
    ],
    [
        "name" => "Lina Samir",
        "role" => "Tester",
        "skills" => ["Testing", "Debugging", "QA"],
        "image_url" => "https://i.pravatar.cc/300?img=49",
        "template" => "blue"
    ]
];

// Helper function for safe HTML output
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// 3. Return a different color for each role
function getCardColor($role) {
    if ($role == "Developer") {
        return "#8b3dff";
    } elseif ($role == "Designer") {
        return "#ed55a5";
    } elseif ($role == "Manager") {
        return "#19b86b";
    } elseif ($role == "Analyst") {
        return "#f39b32";
    } elseif ($role == "Tester") {
        return "#168bff";
    }

    return "#8b3dff";
}

// 4. Render a profile card
function renderCard($person, $templates) {
    $templateKey = $person["template"] ?? "purple";

    if (!isset($templates[$templateKey])) {
        $templateKey = "purple";
    }

    $template = $templates[$templateKey];
    $roleColor = getCardColor($person["role"]);
    $skills = implode(", ", $person["skills"]);

    $name = e($person["name"]);
    $role = e($person["role"]);
    $image = e($person["image_url"]);
    $skills = e($skills);

    return '
    <article class="profile-card template-' . e($templateKey) . '">
        <div class="profile-card-top">
            <span class="card-brand">ProfileCraft</span>
            <span class="card-symbol">✦</span>
        </div>

        <div class="profile-avatar">
            <img src="' . $image . '" alt="' . $name . '"
                 onerror="this.src=\'https://i.pravatar.cc/300?img=1\'">
        </div>

        <div class="profile-card-content">
            <span class="role-badge" style="background:' . e($roleColor) . '">
                ' . $role . '
            </span>

            <h3>' . $name . '</h3>

            <p class="profile-skills">' . $skills . '</p>

            <div class="profile-card-footer">
                <span>Created with</span>
                <strong>ProfileCraft ♥</strong>
            </div>
        </div>
    </article>';
}

// 5. Search templates using GET
$search = trim($_GET["search"] ?? "");

$filteredTemplates = array_filter(
    $templates,
    function ($template) use ($search) {
        return $search === "" ||
            stripos($template["name"], $search) !== false ||
            stripos($template["description"], $search) !== false;
    }
);

// 6. Handle profile generation using POST
$generatedPerson = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $role = trim($_POST["role"] ?? "");
    $skillsInput = trim($_POST["skills"] ?? "");
    $imageUrl = trim($_POST["image_url"] ?? "");
    $selectedTemplate = $_POST["template"] ?? "purple";

    $allowedRoles = [
        "Developer",
        "Designer",
        "Manager",
        "Analyst",
        "Tester"
    ];

    if ($name === "" || $skillsInput === "" || !in_array($role, $allowedRoles)) {
        $error = "Please complete all required fields correctly.";
    } elseif (!isset($templates[$selectedTemplate])) {
        $error = "Please select a valid template.";
    } elseif ($imageUrl !== "" && !filter_var($imageUrl, FILTER_VALIDATE_URL)) {
        $error = "Please enter a valid image URL.";
    } else {

        $skills = array_filter(
            array_map("trim", explode(",", $skillsInput))
        );

        $generatedPerson = [
            "name" => $name,
            "role" => $role,
            "skills" => $skills,
            "image_url" => $imageUrl !== ""
                ? $imageUrl
                : "https://i.pravatar.cc/300?img=1",
            "template" => $selectedTemplate
        ];

        // Add the newly created card to the people array
        $people[] = $generatedPerson;
    }
}

// 7. Statistics
$totalPeople = count($people);
$totalTemplates = count($templates);
$today = date("F j, Y");

$selectedTemplate = $_POST["template"] ?? "purple";

if (!isset($templates[$selectedTemplate])) {
    $selectedTemplate = "purple";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ProfileCraft | Profile Card Generator</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">
    <a href="index.php" class="logo">
        <span class="logo-icon">▣</span>
        Profile<span>Craft</span>
    </a>

    <nav>
        <a href="#home" class="active">Home</a>
        <a href="#templates">Templates</a>
        <a href="#about">About</a>
        <a href="#help">Help</a>
    </nav>

    <div class="nav-date">
        <span>▦</span>
        <?php echo e($today); ?>
    </div>
</header>

<main id="home">

    <!-- HERO -->
    <section class="hero">
        <div class="hero-decoration decoration-one"></div>
        <div class="hero-decoration decoration-two"></div>

        <div class="hero-content">
            <span class="eyebrow">YOUR IDENTITY, YOUR STYLE</span>

            <h1>
                Profile Card
                <span>Generator</span>
            </h1>

            <p>Create your professional profile card in seconds.</p>

            <a href="#generator" class="hero-button">
                Create Your Card <span>→</span>
            </a>
        </div>
    </section>

    <!-- STATISTICS -->
    <section class="stats container">

        <div class="stat-card">
            <div class="stat-icon purple-icon">▱</div>
            <div>
                <p>Templates Available</p>
                <h2><?php echo $totalTemplates; ?></h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon gold-icon">★</div>
            <div>
                <p>Profiles Created</p>
                <h2><?php echo $totalPeople; ?></h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue-icon">▦</div>
            <div>
                <p>Today's Date</p>
                <h2 class="date-value"><?php echo e($today); ?></h2>
            </div>
        </div>

    </section>

    <!-- TEMPLATE SELECTION -->
    <section class="templates-section container" id="templates">

        <div class="section-heading">
            <div>
                <span class="section-icon">◉</span>
                <h2>Choose a Template</h2>
            </div>

            <form method="GET" action="index.php" class="search-form">
                <span>⌕</span>
                <input
                    type="text"
                    name="search"
                    placeholder="Search templates..."
                    value="<?php echo e($search); ?>"
                >
                <button type="submit">Search</button>
            </form>
        </div>

        <div class="template-grid">

            <?php foreach ($filteredTemplates as $key => $template): ?>

                <button
                    type="button"
                    class="template-option <?php echo $key === $selectedTemplate ? 'selected' : ''; ?>"
                    data-template="<?php echo e($key); ?>"
                    style="--template-color: <?php echo e($template['color']); ?>"
                >
                    <span class="template-check">✓</span>
                    <span class="template-art"></span>

                    <span class="template-info">
                        <strong><?php echo e($template["name"]); ?></strong>
                        <small><?php echo e($template["description"]); ?></small>
                    </span>
                </button>

            <?php endforeach; ?>

            <?php if (empty($filteredTemplates)): ?>
                <p class="empty-message">No templates found. Try another search.</p>
            <?php endif; ?>

        </div>

        <?php if ($search !== ""): ?>
            <a href="index.php" class="clear-search">Clear Search</a>
        <?php endif; ?>

    </section>

    <!-- GENERATOR -->
    <section class="generator-section container" id="generator">

        <div class="generator-panel">

            <div class="panel-heading">
                <span class="section-icon">✎</span>
                <div>
                    <h2>Your Information</h2>
                    <p>Fill in your details to create your card.</p>
                </div>
            </div>

            <?php if ($error !== ""): ?>
                <div class="error-message"><?php echo e($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php#generator" id="profileForm">

                <input
                    type="hidden"
                    name="template"
                    id="selectedTemplate"
                    value="<?php echo e($selectedTemplate); ?>"
                >

                <div class="form-row">

                    <div class="form-group">
                        <label for="name">Full Name <span>*</span></label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Enter your full name"
                            value="<?php echo e($_POST['name'] ?? ''); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="role">Professional Role <span>*</span></label>
                        <select id="role" name="role" required>
                            <option value="">Choose your role</option>

                            <?php
                            $roles = [
                                "Developer",
                                "Designer",
                                "Manager",
                                "Analyst",
                                "Tester"
                            ];

                            foreach ($roles as $roleOption):
                            ?>
                                <option
                                    value="<?php echo e($roleOption); ?>"
                                    <?php echo (($_POST['role'] ?? '') === $roleOption) ? 'selected' : ''; ?>
                                >
                                    <?php echo e($roleOption); ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                </div>

                <div class="form-group">
                    <label for="skills">Skills <span>*</span></label>
                    <input
                        type="text"
                        id="skills"
                        name="skills"
                        placeholder="PHP, HTML, CSS, JavaScript"
                        value="<?php echo e($_POST['skills'] ?? ''); ?>"
                        required
                    >
                    <small class="input-hint">Separate your skills with commas.</small>
                </div>

                <div class="form-group">
                    <label for="image_url">Profile Image URL <small>(Optional)</small></label>
                    <input
                        type="url"
                        id="image_url"
                        name="image_url"
                        placeholder="https://example.com/image.jpg"
                        value="<?php echo e($_POST['image_url'] ?? ''); ?>"
                    >
                </div>

                <button type="submit" class="generate-button">
                    <span>✦</span>
                    Generate My Card
                    <span>→</span>
                </button>

            </form>

        </div>

        <!-- LIVE PREVIEW -->
        <div class="preview-panel">

            <div class="panel-heading preview-heading">
                <div>
                    <span class="section-icon">◉</span>
                    <h2>Live Preview</h2>
                </div>

                <span class="preview-label">★ Your Personal Card</span>
            </div>

            <div class="preview-area">

                <div class="preview-dots"></div>

                <article
                    class="profile-card preview-card template-<?php echo e($selectedTemplate); ?>"
                    id="liveCard"
                >

                    <div class="profile-card-top">
                        <span class="card-brand">ProfileCraft</span>
                        <span class="card-symbol">✦</span>
                    </div>

                    <div class="profile-avatar">
                        <img
                            id="previewImage"
                            src="<?php echo e($generatedPerson['image_url'] ?? 'https://i.pravatar.cc/300?img=1'); ?>"
                            alt="Profile picture"
                        >
                    </div>

                    <div class="profile-card-content">

                        <span class="role-badge" id="previewRole">
                            <?php echo e($generatedPerson['role'] ?? 'Your Role'); ?>
                        </span>

                        <h3 id="previewName">
                            <?php echo e($generatedPerson['name'] ?? 'Your Name'); ?>
                        </h3>

                        <p class="profile-skills" id="previewSkills">
                            <?php
                            echo e(
                                isset($generatedPerson)
                                ? implode(", ", $generatedPerson["skills"])
                                : "Your skills will appear here"
                            );
                            ?>
                        </p>

                        <div class="profile-card-footer">
                            <span>Created with</span>
                            <strong>ProfileCraft ♥</strong>
                        </div>

                    </div>

                </article>

            </div>

            <?php if ($generatedPerson !== null): ?>
                <div class="success-message">
                    Your profile card has been generated successfully!
                </div>
            <?php endif; ?>

        </div>

    </section>

    <!-- GENERATED PROFILE CARDS -->
    <section class="community-section container" id="about">

        <div class="community-heading">
            <div>
                <span class="eyebrow">GET INSPIRED</span>
                <h2>Explore Profile Examples</h2>
                <p>Discover different professional profiles created with ProfileCraft.</p>
            </div>
        </div>

        <div class="community-grid">

            <?php foreach ($people as $person): ?>

                <?php echo renderCard($person, $templates); ?>

            <?php endforeach; ?>

        </div>

    </section>

    <!-- ABOUT -->
    <section class="about-section container" id="help">
        <div class="about-content">
            <span class="eyebrow">ABOUT PROFILECRAFT</span>
            <h2>Make Your First Impression <span>Unforgettable.</span></h2>
            <p>
                ProfileCraft helps you create attractive professional profile cards.
                Choose a design, enter your information, and generate your own card
                in a few simple steps.
            </p>
        </div>

        <div class="about-features">
            <div><span>✦</span> Easy to use</div>
            <div><span>✦</span> Multiple templates</div>
            <div><span>✦</span> Professional designs</div>
        </div>
    </section>

</main>

<!-- FOOTER -->
<footer class="footer">
    <p>Designed with <span>♥</span> using PHP, HTML & CSS</p>
    <p><strong>ProfileCraft</strong> - Personal Profile Card Generator</p>
</footer>

<script src="js/script.js"></script>

</body>
</html>
