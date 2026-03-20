<?php
session_start();
include 'config.php';

// Fetch Notices
$notices = [];
$sql = "SELECT * FROM notices ORDER BY date DESC LIMIT 5";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $notices[] = $row;
    }
}
?>

<?php include(__DIR__ . "/includes/header.php"); ?>

<!-- Hero Section -->
<header id="home" class="hero">
    <div class="hero-overlay"></div>

    <div class="hero-content">
        <h1>Excellence in Education & Research</h1>
        <p>Empowering the youth of South Bihar through quality education and innovation.</p>

        <div class="hero-btns">
            <a href="#admissions" class="btn btn-primary">Apply Now</a>
            <a href="#about" class="btn btn-secondary">Learn More</a>
        </div>
    </div>
</header>

<!-- Notice Section -->
<section class="notice-section">
    <div class="container">

        <div class="section-header">
            <h2>📢 Latest Notifications</h2>
            <a href="#" class="view-all">View All →</a>
        </div>

        <div class="notice-board">
            <?php if(empty($notices)): ?>
                <p>No notices available at the moment.</p>
            <?php else: ?>
                <?php foreach($notices as $notice): ?>
                <div class="notice-item <?php echo ($notice['is_urgent'] ? 'urgent' : ''); ?>">
                    
                    <div class="notice-date">
                        <?php echo date('d M', strtotime($notice['date'])); ?>
                    </div>

                    <div class="notice-content">
                        <h3><?php echo htmlspecialchars($notice['title']); ?></h3>
                        <p>
                            <?php echo htmlspecialchars(substr($notice['description'], 0, 100)); ?>...
                        </p>
                    </div>

                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>
</section>

<!-- Student Corner -->
<section class="quick-links section-padding">
    <div class="container">
        <h2 class="section-title">Student Corner</h2>

        <div class="link-grid">
            <a href="#" class="link-card">
                📄 <h3>Examination</h3>
            </a>

            <a href="#" class="link-card">
                🎓 <h3>Results</h3>
            </a>

            <a href="#" class="link-card">
                📚 <h3>Library</h3>
            </a>

            <a href="#" class="link-card">
                💻 <h3>E-Learning</h3>
            </a>
        </div>
    </div>
</section>

<!-- Academics -->
<section id="academics" class="bg-light section-padding">
    <div class="container">

        <h2 class="section-title">Schools & Faculties</h2>

        <div class="schools-grid">
            <div class="school-card">
                <h3>School of Sciences</h3>
                <p>Physics, Chemistry, Mathematics, Computer Science.</p>
            </div>

            <div class="school-card">
                <h3>School of Humanities</h3>
                <p>History, Political Science, Sociology, English.</p>
            </div>

            <div class="school-card">
                <h3>School of Management</h3>
                <p>Commerce, Business Administration, Economics.</p>
            </div>

            <div class="school-card">
                <h3>School of Social Sciences</h3>
                <p>Law, Education, Psychology, Social Work.</p>
            </div>
        </div>

    </div>
</section>

<!-- VC Message -->
<section class="vc-message section-padding">
    <div class="container">

        <div class="vc-content">

            <div class="vc-text">
                <h2>Message from Vice Chancellor</h2>
                <p>
                    Central University of South Bihar is committed to fostering academic excellence 
                    and research innovation.
                </p>

                <p>
                    <strong>- Prof. Kameshwar Nath Singh</strong><br>
                    Vice Chancellor
                </p>
            </div>

            <div class="vc-img">
                <img src="images/vc.jpg" alt="Vice Chancellor">
            </div>

        </div>

    </div>
</section>

<?php include(__DIR__ . "/includes/footer.php"); ?>