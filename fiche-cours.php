<?php
require_once 'config/db.php';
session_start();

// Vérifier la présence de l'ID du cours
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: cours.php');
    exit();
}

$course_id = (int) $_GET['id'];

// Récupérer le cours
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

if (!$course) {
    die("Le cours demandé est introuvable.");
}

// Récupérer les leçons
$stmtLessons = $pdo->prepare("SELECT * FROM lessons WHERE course_id = ? ORDER BY sort_order ASC");
$stmtLessons->execute([$course_id]);
$lessons = $stmtLessons->fetchAll();

// Vérifier si l'utilisateur est inscrit
$isEnrolled = false;

if (isset($_SESSION['user_id'])) {

    $stmtEnroll = $pdo->prepare("SELECT id FROM enrollments WHERE user_id=? AND course_id=?");
    $stmtEnroll->execute([$_SESSION['user_id'], $course_id]);

    if ($stmtEnroll->fetch()) {
        $isEnrolled = true;
    }
}

// Inscription
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll'])) {

    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    if (!$isEnrolled) {

        $stmtInsert = $pdo->prepare("
            INSERT INTO enrollments(user_id, course_id, progress)
            VALUES (?, ?, 0)
        ");

        $stmtInsert->execute([
            $_SESSION['user_id'],
            $course_id
        ]);
    }

    header("Location: dashboard.php");
    exit();
}

include 'includes/header.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- Partie gauche -->
        <div class="lg:col-span-8">

            <div class="bg-white rounded-3xl shadow p-8 mb-5">

                <span class="text-blue-600 font-bold">
                    <?= htmlspecialchars($course['category_label']) ?>
                </span>

                <h1 class="text-4xl font-bold mt-3">
                    <?= htmlspecialchars($course['title']) ?>
                </h1>

                <p class="text-gray-500 mt-2">
                    <?= htmlspecialchars($course['instructor']) ?>
                    -
                    <?= htmlspecialchars($course['instructor_role']) ?>
                </p>

            </div>

            <img
                src="<?= htmlspecialchars($course['image_url']) ?>"
                class="w-full rounded-3xl mb-5"
                alt="Image du cours">

            <div class="bg-white rounded-3xl shadow p-8 mb-5">

                <h2 class="text-2xl font-bold mb-4">
                    Présentation
                </h2>

                <p>
                    <?= nl2br(htmlspecialchars($course['long_description'])) ?>
                </p>

            </div>

            <div class="bg-white rounded-3xl shadow p-8">

                <h2 class="text-2xl font-bold mb-4">
                    Programme
                </h2>

                <?php if(count($lessons)>0): ?>

                    <?php foreach($lessons as $lesson): ?>

                        <div class="border rounded p-3 mb-3 d-flex justify-between">

                            <strong>
                                <?= htmlspecialchars($lesson['title']) ?>
                            </strong>

                            <span>
                                <?= htmlspecialchars($lesson['duration']) ?>
                            </span>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p>Aucune leçon disponible.</p>

                <?php endif; ?>

            </div>

        </div>

        <!-- Partie droite -->

        <div class="lg:col-span-4">

            <div class="bg-white rounded-3xl shadow p-6">

                <h2 class="text-3xl text-blue-600 font-bold">

                    <?= htmlspecialchars($course['price']) ?>

                </h2>

                <br>

                <?php if($isEnrolled): ?>

                    <a
                    href="player.php?course_id=<?= $course_id ?>"
                    class="block text-center bg-green-600 text-white py-3 rounded">

                        Continuer le cours

                    </a>

                <?php else: ?>

                    <form method="POST">

                        <button
                        type="submit"
                        name="enroll"
                        class="w-full bg-blue-600 text-white py-3 rounded">

                            S'inscrire maintenant

                        </button>

                    </form>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>