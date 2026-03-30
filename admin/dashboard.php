<?php 
require_once 'includes/admin-header.php';

// Fetch stats
$stats = [];
$stats['projects'] = $pdo->query("SELECT count(*) FROM projects WHERE status != 'trash'")->fetchColumn();
$stats['designs'] = $pdo->query("SELECT count(*) FROM designs WHERE status != 'trash'")->fetchColumn();
$stats['messages'] = $pdo->query("SELECT count(*) FROM messages WHERE is_read = 0")->fetchColumn();
$stats['testimonials'] = $pdo->query("SELECT count(*) FROM testimonials WHERE status = 'pending'")->fetchColumn();

// Calculate total likes (Projects + Designs)
$project_likes = $pdo->query("SELECT SUM(likes_count) FROM projects WHERE status != 'trash'")->fetchColumn() ?: 0;
$design_likes = $pdo->query("SELECT SUM(likes_count) FROM designs WHERE status != 'trash'")->fetchColumn() ?: 0;
$stats['likes'] = $project_likes + $design_likes;

$stats['visitors'] = get_visitor_count($pdo);

// Fetch Chart Data (Last 6 Months Activity)
$months = [];
$counts = [];
for ($i = 5; $i >= 0; $i--) {
    $month = date('M', strtotime("-$i months"));
    $month_num = date('m', strtotime("-$i months"));
    $year = date('Y', strtotime("-$i months"));
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM activity_log WHERE MONTH(created_at) = ? AND YEAR(created_at) = ?");
    $stmt->execute([$month_num, $year]);
    
    $months[] = $month;
    $counts[] = $stmt->fetchColumn();
}
?>

<div class="d-flex justify-content-between align-items-center mb-4 text-dark">
    <h4 class="fw-bold">Admin Dashboard</h4>
    <div class="d-flex gap-2">
        <a href="generate-report.php" class="btn btn-outline-primary rounded-pill px-4">
            <i class="fas fa-download me-2"></i> Download Report
        </a>
        <div class="dropdown">
            <button class="btn btn-primary rounded-pill px-4 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="fas fa-plus me-2"></i> Quick Add
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                <li><a class="dropdown-item" href="projects/add.php"><i class="fas fa-briefcase me-2 text-primary"></i> New Project</a></li>
                <li><a class="dropdown-item" href="blog/add.php"><i class="fas fa-pen me-2 text-info"></i> New Blog Post</a></li>
                <li><a class="dropdown-item" href="designs/index.php"><i class="fas fa-paint-brush me-2 text-danger"></i> New Design</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="pages-editor/index.php"><i class="fas fa-edit me-2 text-secondary"></i> Edit Pages</a></li>
            </ul>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-2">
        <div class="card card-stat p-3">
            <h6 class="text-muted mb-2 small">Projects</h6>
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0 fw-bold"><?php echo $stats['projects']; ?></h4>
                <div class="text-primary opacity-25"><i class="fas fa-briefcase"></i></div>
            </div>
        </div>
    </div>
    
    <div class="col-md-2">
        <div class="card card-stat p-3">
            <h6 class="text-muted mb-2 small">Designs</h6>
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0 fw-bold"><?php echo $stats['designs']; ?></h4>
                <div class="text-secondary opacity-25"><i class="fas fa-paint-brush"></i></div>
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card card-stat p-3">
            <h6 class="text-muted mb-2 small">Messages</h6>
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0 fw-bold"><?php echo $stats['messages']; ?></h4>
                <div class="text-success opacity-25"><i class="fas fa-envelope"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card card-stat p-3">
            <h6 class="text-muted mb-2 small">Reviews</h6>
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0 fw-bold"><?php echo $stats['testimonials']; ?></h4>
                <div class="text-warning opacity-25"><i class="fas fa-quote-left"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card card-stat p-3">
            <h6 class="text-muted mb-2 small">Visitors</h6>
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0 fw-bold"><?php echo $stats['visitors']; ?></h4>
                <div class="text-info opacity-25"><i class="fas fa-eye"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card card-stat p-3 h-100">
            <h6 class="text-muted mb-2 small">Total Likes</h6>
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0 fw-bold"><?php echo $stats['likes']; ?></h4>
                <div class="text-danger opacity-25"><i class="fas fa-heart"></i></div>
            </div>
        </div>
    </div>
</div>

<?php 
$current_work = $pdo->query("SELECT * FROM experience WHERE end_date IS NULL AND status = 'published' ORDER BY start_date DESC LIMIT 1")->fetch();
if ($current_work):
?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm p-4 bg-primary text-white position-relative overflow-hidden">
            <div class="position-absolute end-0 top-0 p-4 opacity-25" style="font-size: 5rem;">
                <i class="fas fa-briefcase"></i>
            </div>
            <div class="position-relative z-1">
                <h6 class="text-white-50 small mb-1">Currently @</h6>
                <div class="d-flex align-items-center gap-3">
                    <h4 class="fw-bold mb-0"><?php echo $current_work['company']; ?></h4>
                    <span class="badge bg-white text-primary rounded-pill"><?php echo $current_work['position']; ?></span>
                    <a href="experience/index.php" class="btn btn-sm btn-light rounded-pill ms-3">
                        <i class="fas fa-edit me-1"></i> Quick Edit
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-4">Activity Overview</h5>
            <canvas id="activityChart" height="150"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 h-100">
            <h5 class="fw-bold mb-4">Recent Activity</h5>
            <div class="activity-log">
                <?php
                $logs = $pdo->query("SELECT * FROM activity_log ORDER BY created_at DESC LIMIT 5")->fetchAll();
                foreach($logs as $log):
                ?>
                <div class="d-flex mb-3 border-bottom pb-2">
                    <div class="flex-shrink-0 me-3">
                        <div class="bg-light p-2 rounded"><i class="fas fa-bolt text-primary"></i></div>
                    </div>
                    <div>
                        <p class="mb-0 small fw-bold"><?php echo $log['action']; ?></p>
                        <small class="text-muted"><?php echo date('M d, H:i', strtotime($log['created_at'])); ?></small>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var ctx = document.getElementById('activityChart').getContext('2d');
    var activityChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($months); ?>,
            datasets: [{
                label: 'Interactions',
                data: <?php echo json_encode($counts); ?>,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
});
</script>

<?php require_once 'includes/admin-footer.php'; ?>
