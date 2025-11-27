<?php
require_once __DIR__ . '/includes/header.php';

// Fetch small featured data
$jobsStmt = $mysqli->prepare("SELECT id, title, company, location FROM jobs ORDER BY posted_time DESC LIMIT 6");
$jobsStmt->execute();
$jobs = $jobsStmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!-- Hero Section -->
<section class="text-center hero py-5 bg-light">
    <div class="container">
        <h1 class="display-4 fw-bold gradient-text bounce-text">Welcome to Placito! 🚀</h1>
        <p class="lead text-gray">
            Your ultimate destination for 
            <span class="text-purple">placement prep</span>, 
            <span class="text-pink">mock interviews</span>, and 
            <span class="text-blue">career growth</span>!
        </p>

        <div class="mt-4 placito-btns">
            <a class="btn btn-gradient me-3" href="/placito/user/register.php">Join Placito Today!</a>
            <a class="btn btn-gradient2" href="/placito/courses.php">Explore Courses 📚</a>
        </div>

        <div class="mt-3">
            <i class="bi bi-instagram fs-4 me-3 text-pink scale-icon"></i>
            <i class="bi bi-whatsapp fs-4 me-3 text-green scale-icon"></i>
            <i class="bi bi-linkedin fs-4 text-blue scale-icon"></i>
        </div>
    </div>
</section>

<!-- Why Choose Placito -->
<section class="py-5 placito-features">
    <div class="container text-center">
        <div data-aos="fade-up">
            <h2 class="fw-bold gradient-text fs-1">Why Choose Placito? 🧩</h2>
            <p>We’ve got everything you need to ace your placements!</p>
        </div>

        <div class="row g-4 mt-4" id="features-section">
            <!-- Dynamically filled from JS (same as original) -->
        </div>
    </div>
</section>

<!-- Latest Jobs -->
<section class="py-5 stats">
    <div class="container">
        <h2 class="fw-bold gradient-text fs-2 mb-4">Latest Jobs</h2>

        <div class="row g-4">
            <?php foreach ($jobs as $job): ?>
                <div class="col-md-4">
                    <div class="card p-4 features">
                        <h5 class="fw-bold"><?= esc($job['title']) ?></h5>
                        <p class="mb-2 text-gray"><?= esc($job['company']) ?> • <?= esc($job['location']) ?></p>
                        <a href="/placito/job-details.php?id=<?= (int)$job['id'] ?>" class="stretched-link"></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<!-- Success Stories -->
<section class="bg-light py-5 stories">
    <div class="container text-center">
        <h2 class="fw-bold gradient-text fs-1" data-aos="fade-up">Success Stories 🎉</h2>

        <div class="row g-4 mt-4" id="testimonials-section">
            <!-- Populated by JS (same as original design) -->
        </div>

    </div>
</section>

<!-- Final CTA -->
<section class="text-center CTA py-5 mb-10">
    <div class="container bottom-sec" data-aos="fade-up">
        <h2 class="fw-bold gradient-text fs-1">Ready to Start Your Journey? 🚀</h2>
        <p>Join thousands of students already crushing their placement goals!</p>

        <div class="mt-3 bottom-btn">
            <a class="btn btn-gradient me-3" href="/placito/user/register.php">Join Our Community 💖</a>
            <a class="btn btn-gradient2" href="/placito/contact.php">Ask a Question 💬</a>
        </div>
    </div>

    <button class="glow-button btn btn-join ms-3 fixed-btn"> 🚀 Join Now !</button>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
