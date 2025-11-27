<?php  
require_once 'includes/header.php';

// Fetch all jobs
$stmt = $mysqli->prepare("SELECT * FROM jobs ORDER BY posted_time DESC");
$stmt->execute();
$jobs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Board - Placito</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/placito/assets/css/styles.css">

    <style>
        body { background-color:#f5f7fa; font-family:'Fredoka', sans-serif; }

        .filter-btn {
            border-radius: 30px; padding: 8px 20px; font-weight: 600;
            margin-right: 8px; color:#4b5563; background:white; border:1px solid #4b5563;
        }
        .filter-btn.active {
            background: linear-gradient(90deg, #9333ea, #ec4899);
            color:white !important;
            box-shadow:0 4px 12px rgba(217,70,239,0.3);
        }
        .job-card {
            border-radius:15px; background:#fff;
            box-shadow:0 4px 12px rgba(0,0,0,0.05);
            padding:20px; transition:0.3s;
        }
        .job-card:hover { transform: translateY(-5px); }

        .apply-btn {
            background:linear-gradient(90deg,#9333ea,#ec4899);
            border:none; color:white; padding:8px 20px; font-weight:600; border-radius:20px;
        }

        .company-box {
            background:#fff; padding:15px; border-radius:12px;
            text-align:center;
            box-shadow:0 4px 10px rgba(0,0,0,0.05);
        }

        .search-box {
            display:flex; align-items:center; gap:10px;
            padding:15px; background:white; border-radius:50px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            margin-bottom:25px;
        }
    </style>

</head>

<body>

<!-- Hero -->
<div class="text-center job my-5" data-aos="fade-up">
    <h1 class="fw-bold gradient-text display-5">Job Board 💼</h1>
    <p class="lead text-gray max-w-2xl mx-auto">
        Discover amazing opportunities from top companies! Your dream job is just a click away! 🚀
    </p>
</div>

<!-- Search -->
<section class="container" data-aos="fade-up">
    <div class="search-box">
        <i class="bi bi-search fs-5 text-gray"></i>
        <input id="searchInput" class="w-100 border-0 outline-0" placeholder="Search jobs, companies, or skills.." type="text">
        <button onclick="searchJobs()" class="btn btn-join">
            <i class="bi bi-search"></i> Search
        </button>
    </div>
</section>

<section data-aos="fade-up">
    <div class="container py-5">

        <!-- Filters -->
        <div class="mb-4 filter-tags">
            <button class="btn filter-btn active" onclick="filterJobs('All')">All</button>
            <button class="btn filter-btn" onclick="filterJobs('Tech')">Tech</button>
            <button class="btn filter-btn" onclick="filterJobs('Non-tech')">Non-tech</button>
            <button class="btn filter-btn" onclick="filterJobs('Internship')">Internship</button>
            <button class="btn filter-btn" onclick="filterJobs('Remote')">Remote</button>
        </div>

        <!-- Trending Companies -->
        <h5 class="fw-bold mb-3">🔥 Trending Companies</h5>
        <div class="row mb-4" id="companies"></div>

        <!-- Latest Jobs -->
        <h5 class="fw-bold mb-3">✨ Latest Opportunities</h5>
        <div class="row" id="jobCards">

            <?php foreach($jobs as $job): ?>
            <div class="col-md-6 mb-4 job-item" 
                 data-category="<?= esc($job['category']) ?>"
                 data-type="<?= esc($job['job_type']) ?>"
                 data-company="<?= esc($job['company']) ?>"
                 data-title="<?= esc($job['title']) ?>">

                <div class="job-card" data-aos="fade-up">

                    <div class="d-flex justify-content-between">
                        <h6 class="fw-bold"><?= esc($job['title']) ?></h6>
                        <span class="badge-custom px-2 py-1" 
                              style="background:#f3e8ff;color:#6b21a8;">
                            <?= esc($job['job_type']) ?>
                        </span>
                    </div>

                    <p class="text-muted mb-1">
                        <strong><?= esc($job['company']) ?></strong> ⭐ <?= esc($job['rating']) ?>
                    </p>

                    <p class="small text-muted"><?= esc($job['location']) ?></p>
                    <p class="small text-muted">💰 <?= esc($job['salary']) ?></p>

                    <a href="/placito/job-details.php?id=<?= $job['id'] ?>" 
                       class="apply-btn w-100 text-center d-block mt-2">
                        Apply Now 🚀
                    </a>

                </div>
            </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>

<script>
// Trending companies (demo)
const companies = [
    { name: 'Google', openings: 45 },
    { name: 'Microsoft', openings: 32 },
    { name: 'Amazon', openings: 28 },
    { name: 'Meta', openings: 19 },
    { name: 'Apple', openings: 15 },
    { name: 'Netflix', openings: 12 }
];

function renderCompanies() {
    document.getElementById("companies").innerHTML =
        companies.map(c => `
        <div class="col-6 col-md-2 mb-3">
            <div class="company-box">
                <h6 class="fw-bold">${c.name}</h6>
                <small class="text-muted">${c.openings} openings</small>
            </div>
        </div>`
        ).join('');
}

renderCompanies();

/* Filtering Logic */
function filterJobs(filter) {
    document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
    [...document.querySelectorAll('.filter-btn')].filter(btn => btn.textContent === filter)[0].classList.add('active');

    document.querySelectorAll('.job-item').forEach(item => {
        const type = item.dataset.type;
        const category = item.dataset.category;

        if (filter === "All") item.style.display = "block";
        else if (filter === type || filter === category) item.style.display = "block";
        else item.style.display = "none";
    });
}

/* Search Jobs */
function searchJobs() {
    const value = document.getElementById("searchInput").value.toLowerCase();

    document.querySelectorAll('.job-item').forEach(item => {
        const title = item.dataset.title.toLowerCase();
        const company = item.dataset.company.toLowerCase();

        if (title.includes(value) || company.includes(value)) {
            item.style.display = "block";
        } else {
            item.style.display = "none";
        }
    });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
AOS.init({ duration: 1000, once: true });
</script>

<?php require_once 'includes/footer.php'; ?>
</body>
</html>
