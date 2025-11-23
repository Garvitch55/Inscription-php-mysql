<?php
require_once __DIR__ . '/controller/pdo.php'; // on inclut la connexion
require_once __DIR__ . '/config.php';
start_page('Liste des inscrits');

try {
    // Préparer et exécuter la requête
    $stmt = $pdo->prepare("SELECT * FROM inscrits ORDER BY lastname ASC");
    $stmt->execute();

    // Récupérer tous les utilisateurs
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

//Calcul de l'âge pour insérer dans le tableau
$usersWithAge = [];

foreach ($users as $user) {
    // Vérifie que la date n'est pas vide ou invalide
    $birthdateObj = DateTime::createFromFormat('Y-m-d', $user['birthdate']);
    $age = $birthdateObj ? (new DateTime())->diff($birthdateObj)->y : 'Inconnue';

    // Ajoute une nouvelle clé "age" à l'utilisateur
    $user['age'] = $age;

    // Stocke dans un nouveau tableau
    $usersWithAge[] = $user;
}
?>

<div class="container py-5">
    <h1 class="mb-3">Liste des inscrits</h1>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Date de naissance</th>
                <th>Age</th>
                <th>Ville</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($usersWithAge)): ?>
                <?php foreach ($usersWithAge as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['lastname']) ?></td>
                        <td><?= htmlspecialchars($user['firstname']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['phone']) ?></td>
                        <td><?= htmlspecialchars($user['birthdate']) ?></td>
                        <td><?= htmlspecialchars($user['age']) ?> ans</td>
                        <td><?= htmlspecialchars($user['city']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">Aucun utilisateur trouvé.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>

</html>