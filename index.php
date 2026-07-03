<?php
/**
 * index.php
 * Page d'accueil officielle eLearning Bamako avec chargement dynamique des cours vedettes.
 */
$page_title = "Accueil";
require_once 'config/db.php';
require_once 'includes/header.php';

try {
    // Récupère les 3 cours vedettes de la base de données
    $stmt = $pdo->query("SELECT * FROM courses LIMIT 3");
    $courses = $stmt->fetchAll();
} catch (PDOException $e) {
    $courses = [];
}
?>

<!-- Section d'En-tête Hero -->
<header class="hero-section text-center text-md-start">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7 py-3">
                <span class="badge bg-warning text-dark mb-3 fw-bold px-3 py-2 text-uppercase tracking-wider">Formations Pratiques à Bamako</span>
                <h1 class="display-4 fw-bold mb-3 text-white leading-tight">Développez vos compétences d'avenir au Mali</h1>
                <p class="lead text-light opacity-90 mb-4">Rejoignez notre plateforme de e-learning locale. Des formations pratiques adaptées au marché de l'emploi malien, dispensées par des professionnels de Bamako Tech.</p>
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-md-start">
                    <a href="cours.php" class="btn btn-warning btn-lg px-4 fw-bold text-dark rounded-pill shadow-sm hover-up"><i class="fa-solid fa-book-open me-2"></i> Découvrir les Cours</a>
                    <a href="register.php" class="btn btn-outline-light btn-lg px-4 rounded-pill hover-up"><i class="fa-solid fa-user-plus me-2"></i> S'inscrire gratuitement</a>
                </div>
            </div>
            <div class="col-md-5 d-none d-md-block text-center">
                <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=600" alt="E-learning Bamako" class="img-fluid rounded-4 shadow-lg border border-secondary border-2">
            </div>
        </div>
    </div>
</header>

<!-- Chiffres clés / Bénéfices -->
<section class="py-5 bg-white shadow-sm border-bottom">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="p-3">
                    <i class="fa-solid fa-graduation-cap text-success fa-2x mb-3"></i>
                    <h4 class="fw-bold mb-1">Formations Certifiées</h4>
                    <p class="text-muted small">Obtenez un certificat de réussite reconnu par les entreprises partenaires au Mali.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3">
                    <i class="fa-solid fa-user-tie text-warning fa-2x mb-3"></i>
                    <h4 class="fw-bold mb-1">Instructeurs de Bamako</h4>
                    <p class="text-muted small">Apprenez avec des ingénieurs et créatifs actifs de la capitale.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3">
                    <i class="fa-solid fa-laptop-code text-danger fa-2x mb-3"></i>
                    <h4 class="fw-bold mb-1">Pratique et Projets</h4>
                    <p class="text-muted small">Concevez des sites web, des designs Figma, et des publicités concrètes.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cours Vedettes -->
<main class="container my-5">
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold mb-1"><i class="fa-solid fa-star text-warning me-2"></i>Nos Formations Vedettes</h2>
            <p class="text-muted small mb-0">Initiez-vous aux compétences technologiques indispensables au Mali.</p>
        </div>
        <a href="cours.php" class="btn btn-outline-success rounded-pill px-4 fw-medium btn-sm">Voir tout le catalogue <i class="fa-solid fa-arrow-right ms-1"></i></a>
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
                                <a href="fiche-cours.php?id=<?php echo urlencode($course['id']); ?>" class="btn btn-outline-success w-100 mt-3 rounded-pill fw-medium">Voir le Programme</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="p-4 bg-white rounded-3 shadow-sm border border-slate-100">
                    <i class="fa-solid fa-circle-exclamation text-warning fa-2x mb-2"></i>
                    <p class="text-muted mb-0">Aucun cours trouvé. Veuillez importer les cours dans phpMyAdmin ou vérifier votre fichier <strong>config/db.php</strong>.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>