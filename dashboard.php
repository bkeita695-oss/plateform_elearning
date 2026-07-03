<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT c.*
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE e.user_id = ?
");

$stmt->execute([$user_id]);
$courses = $stmt->fetchAll();
?>

<h2>Bienvenue <?= $_SESSION['user_name'] ?></h2>

<h3>Mes cours</h3>

<?php foreach($courses as $course): ?>

    <div style="border:1px solid #ddd; padding:10px; margin:10px;">
        <h4><?= $course['title'] ?></h4>
        <a href="player.php?course_id=<?= $course['id'] ?>">Continuer</a>
    </div>

<?php endforeach; ?>