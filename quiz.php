<?php
// quiz.php
require_once 'config/db.php';
session_start();

if (!isset($_SESSION['user_id']) || !isset($_GET['course_id'])) {
    header('Location: login.php');
    exit;
}

$course_id = $_GET['course_id'];
$score = null;

// Simulation simple de quiz via PHP pour vérification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q1 = $_POST['q1'] ?? '';
    $q2 = $_POST['q2'] ?? '';

    $correct = 0;
    if ($q1 === 'B') $correct++;
    if ($q2 === 'A') $correct++;

    $score = round(($correct / 2) * 100);

    if ($score >= 80) {
        // Mettre à jour la progression du cours à 100% dans la base de données
        $stmt = $pdo->prepare('UPDATE enrollments SET progress = 100 WHERE user_id = ? AND course_id = ?');
        $stmt->execute([$_SESSION['user_id'], $course_id]);
    }
}
include 'includes/header.php';
?>

<div class="max-w-2xl mx-auto my-12 bg-white p-8 rounded-3xl border border-gray-150 shadow-xl space-y-6">
    <div class="border-b pb-4">
        <h2 class="font-display text-2xl font-bold text-gray-900">Quiz de certification CSS & Web</h2>
        <p class="text-sm text-gray-500 mt-0.5">Validez votre examen avec au moins 80% de bonnes réponses.</p>
    </div>

    <?php if ($score !== null): ?>
        <div class="text-center p-6 bg-gray-50 border rounded-2xl space-y-4">
            <h3 class="text-xl font-bold">Votre Score : <span class="text-blue-600 font-mono"><?= $score ?>%</span></h3>
            <?php if ($score >= 80): ?>
                <p class="text-sm text-green-700 font-semibold">🎉 Félicitations ! Vous avez réussi le test de certification.</p>
                <div class="border-8 border-double border-yellow-600 p-6 rounded-xl mt-4 space-y-4">
                    <span class="text-xs font-bold text-yellow-700 block uppercase font-mono tracking-widest">Attestation de formation</span>
                    <h4 class="font-display text-xl font-bold text-gray-900"><?= htmlspecialchars($_SESSION['user_name']) ?></h4>
                    <p class="text-xs text-gray-500">Pour avoir validé avec succès l'ensemble du programme pédagogique.</p>
                </div>
            <?php else: ?>
                <p class="text-sm text-red-600">Vous n'avez pas atteint le seuil de 80%. Prenez le temps de réviser et réessayez !</p>
            <?php endif; ?>
            <a href="dashboard.php" class="inline-block mt-4 px-6 py-2 bg-blue-600 text-white font-semibold rounded-xl text-sm">Retourner au dashboard</a>
        </div>
    <?php else: ?>
        <form method="POST" class="space-y-6">
            <!-- Question 1 -->
            <div class="space-y-3">
                <p class="font-semibold text-gray-800">1. Que signifie CSS ?</p>
                <div class="space-y-2">
                    <label class="flex items-center gap-3 p-3 border rounded-xl hover:bg-gray-50 cursor-pointer text-sm">
                        <input type="radio" name="q1" value="A" required>
                        <span>A) Computer Style Sheets</span>
                    </label>
                    <label class="flex items-center gap-3 p-3 border rounded-xl hover:bg-gray-50 cursor-pointer text-sm">
                        <input type="radio" name="q1" value="B">
                        <span>B) Cascading Style Sheets</span>
                    </label>
                </div>
            </div>

            <!-- Question 2 -->
            <div class="space-y-3">
                <p class="font-semibold text-gray-800">2. Quelle balise HTML est utilisée pour lier un fichier CSS externe ?</p>
                <div class="space-y-2">
                    <label class="flex items-center gap-3 p-3 border rounded-xl hover:bg-gray-50 cursor-pointer text-sm">
                        <input type="radio" name="q2" value="A" required>
                        <span>A) &lt;link rel="stylesheet" href="style.css"&gt;</span>
                    </label>
                    <label class="flex items-center gap-3 p-3 border rounded-xl hover:bg-gray-50 cursor-pointer text-sm">
                        <input type="radio" name="q2" value="B">
                        <span>B) &lt;style src="style.css"&gt;</span>
                    </label>
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl shadow transition-colors">Confirmer mes réponses</button>
        </form>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>