<?php
/**
 * player.php
 * Lecteur de leçon dynamique permettant à l'étudiant de mettre à jour son avancement.
 */
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$course_id = isset($_GET['course_id']) ? $_GET['course_id'] : '';

if (!$course_id) {
    header('Location: dashboard.php');
    exit;
}

try {
    // 1. Récupérer les détails du cours
    $stmt_course = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt_course->execute([$course_id]);
    $course = $stmt_course->fetch();

    if (!$course) {
        die("Cours introuvable.");
    }

    // 2. Récupérer l'inscription active
    $stmt_enroll = $pdo->prepare("SELECT * FROM enrollments WHERE user_id = ? AND course_id = ?");
    $stmt_enroll->execute([$user_id, $course_id]);
    $enrollment = $stmt_enroll->fetch();

    if (!$enrollment) {
        die("Vous n'êtes pas inscrit à ce cours.");
    }

    // 3. Récupérer toutes les leçons ordonnées
    $stmt_lessons = $pdo->prepare("SELECT * FROM lessons WHERE course_id = ? ORDER BY sort_order ASC");
    $stmt_lessons->execute([$course_id]);
    $lessons = $stmt_lessons->fetchAll();

    if (empty($lessons)) {
        die("Aucun module disponible dans ce cours pour l'instant.");
    }

    // Index de la leçon active
    $active_index = isset($_GET['lesson_index']) ? (int)$_GET['lesson_index'] : 0;
    if ($active_index < 0 || $active_index >= count($lessons)) {
        $active_index = 0;
    }
    $active_lesson = $lessons[$active_index];

    // Traitement lors de la complétion d'un module
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complete_lesson'])) {
        $total_lessons = count($lessons);
        $next_index = $active_index + 1;
        $new_progress = min(100, round(($next_index / $total_lessons) * 100));

        // Met à jour le pourcentage de progression
        $update_stmt = $pdo->prepare("UPDATE enrollments SET progress = ? WHERE user_id = ? AND course_id = ?");
        $update_stmt->execute([$new_progress, $user_id, $course_id]);

        if ($next_index < $total_lessons) {
            header("Location: player.php?course_id=" . urlencode($course_id) . "&lesson_index=" . $next_index);
        } else {
            header("Location: dashboard.php?completed_course=" . urlencode($course_id));
        }
        exit;
    }
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

$page_title = $active_lesson['title'];
require_once 'includes/header.php';
?>

<div class="container-fluid py-4 bg-light" style="min-height: calc(100vh - 120px);">
    <div class="container">
        
        <!-- Navigation fil d'Ariane -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="dashboard.php" class="text-success text-decoration-none">Tableau de bord</a></li>
                    <li class="breadcrumb-item active text-muted"><?php echo htmlspecialchars($course['title']); ?></li>
                </ol>
            </nav>
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="fa-solid fa-chevron-left me-1"></i> Espace Étudiant</a>
        </div>

        <div class="row g-4">
            <!-- Lecteur de Vidéo / Contenu -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-3 overflow-hidden bg-white mb-4">
                    <div class="video-container position-relative bg-dark d-flex align-items-center justify-content-center text-white" style="height: 380px; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);">
                        <div class="text-center p-4">
                            <i class="fa-solid fa-play-circle text-warning mb-3" style="font-size: 3.5rem;"></i>
                            <h5 class="fw-bold"><?php echo htmlspecialchars($active_lesson['title']); ?></h5>
                            <p class="text-white-50 small mb-0"><i class="fa-regular fa-clock text-warning me-1"></i> Durée : <?php echo htmlspecialchars($active_lesson['duration']); ?></p>
                            <span class="badge bg-success mt-3 px-3 py-1.5 rounded-pill">Diffusion locale - Bamako</span>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <h4 class="fw-bold text-dark mb-2"><?php echo htmlspecialchars($active_lesson['title']); ?></h4>
                        <p class="text-muted leading-relaxed mb-4"><?php echo htmlspecialchars($active_lesson['description']); ?></p>
                        
                        <div class="p-3 bg-light rounded-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <h6 class="fw-bold mb-1 text-dark">Vous avez compris ce module de cours ?</h6>
                                <p class="text-muted small mb-0">Validez votre progression pour avancer vers la certification.</p>
                            </div>
                            <form action="" method="POST">
                                <button type="submit" name="complete_lesson" class="btn btn-success rounded-pill fw-bold px-4 py-2 hover-up shadow-sm">
                                    <i class="fa-solid fa-circle-check me-1"></i> Marquer comme terminé
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste latérale de leçons -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-3 bg-white overflow-hidden">
                    <div class="p-3 bg-dark text-white border-bottom border-success border-3">
                        <h5 class="fw-bold mb-1 small text-uppercase tracking-wider">Programme de Formation</h5>
                        <p class="text-white-50 mb-0 text-xs"> Progression de votre apprentissage : <?php echo (int)$enrollment['progress']; ?>%</p>
                    </div>
                    <div class="list-group list-group-flush max-h-[480px] overflow-auto">
                        <?php foreach ($lessons as $index => $lesson): ?>
                            <?php 
                            $is_active = ($index === $active_index);
                            $indicator_class = $is_active ? 'bg-success bg-opacity-10 border-start border-success border-4' : '';
                            ?>
                            <a href="player.php?course_id=<?php echo urlencode($course_id); ?>&lesson_index=<?php echo $index; ?>" 
                               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center p-3 border-bottom border-slate-100 <?php echo $indicator_class; ?>">
                                <div class="pe-2">
                                    <h6 class="fw-bold mb-1 small text-dark"><?php echo htmlspecialchars($lesson['title']); ?></h6>
                                    <span class="text-muted text-xs"><i class="fa-regular fa-clock me-1"></i><?php echo htmlspecialchars($lesson['duration']); ?></span>
                                </div>
                                <span class="badge rounded-pill <?php echo $is_active ? 'bg-warning text-dark' : 'bg-secondary text-white'; ?> small font-mono">#<?php echo $index + 1; ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>