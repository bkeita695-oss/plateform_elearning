<?php
// register.php
require_once 'config/db.php';
session_start();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($name) && !empty($email) && !empty($password)) {
        // Vérifier si l'email existe déjà
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Cet email est déjà utilisé.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            if ($stmt->execute([$name, $email, $hashedPassword])) {
                $success = 'Inscription réussie ! Vous pouvez maintenant vous connecter.';
            } else {
                $error = 'Une erreur est survenue lors de l\'inscription.';
            }
        }
    } else {
        $error = 'Veuillez remplir tous les champs.';
    }
}
include 'includes/header.php';
?>

<div class="max-w-md mx-auto my-16 bg-white p-8 rounded-3xl border border-gray-150 shadow-xl">
    <div class="text-center mb-6">
        <h2 class="font-display text-3xl font-bold text-gray-900">Créer un compte</h2>
        <p class="text-sm text-gray-500 mt-1">Rejoignez notre réseau de formation d'avenir à Bamako</p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="bg-red-50 text-red-700 p-3 rounded-xl text-sm mb-4"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="bg-green-50 text-green-700 p-3 rounded-xl text-sm mb-4"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1 font-mono">Nom complet</label>
            <input type="text" name="name" required class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-500" placeholder="Mamadou Diallo">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1 font-mono">Adresse Email</label>
            <input type="email" name="email" required class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-500" placeholder="mamadou@gmail.com">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1 font-mono">Mot de passe</label>
            <input type="password" name="password" required class="block w-full px-4 py-2.5 border border-gray-200 rounded-xl outline-none focus:border-blue-500" placeholder="••••••••">
        </div>
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl shadow-md transition-colors">Créer mon compte</button>
    </form>
    <p class="text-center text-sm text-gray-500 mt-4">Déjà inscrit ? <a href="login.php" class="text-blue-600 font-semibold hover:underline">Se connecter</a></p>
</div>

<?php include 'includes/footer.php'; ?>