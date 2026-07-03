<?php
/**
 * cours.php
 * Catalogue complet des formations adaptées au marché de l'emploi au Mali.
 */
$page_title = "Nos Cours";
require_once 'config/db.php';
require_once 'includes/header.php';

$selected_category = isset($_GET['categorie']) ? $_GET['categorie'] : 'all';

try {
    // 1. Récupère dynamiquement les catégories existantes depuis la base de données
    $cat_query = $pdo->query("SELECT DISTINCT category_id, category_label FROM courses");
    $categories = $cat_query->fetchAll();

    // 2. Filtre les formations par catégorie si une sélection est active
    if ($selected_category !== 'all') {
        $stmt = $pdo->prepare("SELECT * FROM courses WHERE category_id = ?");
        $stmt->execute([$selected_category]);
    } else {
        $stmt = $pdo->query("SELECT * FROM courses");
    }
    $courses = $stmt->fetchAll();
} catch (PDOException $e) {
    $categories = [];
    $courses = [];
}
?>

<div class="container my-5">
    <div class="text-center mb-5">
        <span class="badge bg-success text-white mb-2 px-3 py-1.5 uppercase rounded-pill small">Catalogue Officiel</span>
        <h1 class="fw-bold display-5">Toutes Nos Formations</h1>
        <p class="text-muted mx-auto" style="max-width: 650px;">
            Développez vos compétences professionnelles avec des programmes 100% pratiques adaptés au marché de l'emploi au Mali.
        </p>
    </div>

    <!-- Filtres des Catégories dynamiques -->
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
        <a href="cours.php?categorie=all" class="btn <?php echo $selected_category === 'all' ? 'btn-success shadow-sm' : 'btn-outline-secondary'; ?> rounded-pill px-4">Tous les cours</a>
        <?php foreach ($categories as $cat): ?>
            <a href="cours.php?categorie=<?php echo urlencode($cat['category_id']); ?>" 
               class="btn <?php echo $selected_category === $cat['category_id'] ? 'btn-success shadow-sm' : 'btn-outline-secondary'; ?> rounded-pill px-4">
                <?php echo htmlspecialchars($cat['category_label']); ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Grille des Cours -->
    <div class="row g-4">
        <?php if (!empty($courses)): ?>
            <?php foreach ($courses as $course): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 course-card shadow-sm border-0">
                        <div class="position-relative">
                            <img src="<?php echo htmlspecialchars($course['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($course['title']); ?>" style="height: 200px; object-fit: cover;">
                            <span class="badge position-absolute top-0 start-0 m-3 badge-category px-3 py-2 rounded-pill shadow-sm">
                                <?php echo htmlspecialchars($course['category_label']); ?>
                            </span>
                        </div>
                        <div class="card-body d-flex flex-column justify-content-between p-4">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2 text-muted small">
                                    <span><i class="fa-regular fa-clock me-1 text-success"></i> <?php echo htmlspecialchars($course['duration']); ?></span>
                                    <span><i class="fa-solid fa-signal me-1 text-warning"></i> <?php echo htmlspecialchars($course['level']); ?></span>
                                </div>
                                <h5 class="card-title fw-bold text-dark mb-2"><?php echo htmlspecialchars($course['title']); ?></h5>
                                <p class="card-text text-muted small mb-4"><?php echo htmlspecialchars($course['description']); ?></p>
                            </div>
                            
                            <div>
                                <div class="d-flex align-items-center mb-3">
                                    <img src="<?php echo htmlspecialchars($course['instructor_avatar']); ?>" class="rounded-circle me-2 border border-secondary" alt="<?php echo htmlspecialchars($course['instructor']); ?>" style="width: 32px; height: 32px; object-fit: cover;">
                                    <div class="small">
                                        <div class="fw-bold text-dark"><?php echo htmlspecialchars($course['instructor']); ?></div>
                                        <div class="text-muted text-xs"><?php echo htmlspecialchars($course['instructor_role']); ?></div>
                                    </div>
                                </div>
                                <hr class="my-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="price-tag text-success fw-bold"><?php echo htmlspecialchars($course['price']); ?></div>
                                    <div class="text-warning small fw-bold">
                                        <i class="fa-solid fa-star me-1"></i><?php echo htmlspecialchars($course['rating']); ?>/5
                                    </div>
                                </div>
                                <a href="fiche-cours.php?id=<?php echo urlencode($course['id']); ?>" class="btn btn-outline-success w-100 mt-3 rounded-pill fw-medium">En savoir plus</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="p-5 bg-white rounded-3 shadow-sm text-center border">
                    <i class="fa-solid fa-graduation-cap text-muted fa-3x mb-3"></i>
                    <p class="text-muted">Aucune formation n'est disponible dans cette catégorie pour le moment.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php 
require_once 'includes/footer.php'; 
?>