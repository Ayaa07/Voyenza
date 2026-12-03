
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once "config/connexion.php";

// Nombre de voyages par page
$voyagesParPage = 5;

// Page actuelle
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

// Nombre total de voyages
$totalVoyages = (int) $pdo->query(
    "SELECT COUNT(*) FROM voyages"
)->fetchColumn();

// Nombre total de pages
$totalPages = max(1, (int) ceil($totalVoyages / $voyagesParPage));

// Vérifier la page demandée
if ($page > $totalPages) {
    $page = $totalPages;
}

// Calcul du début
$debut = ($page - 1) * $voyagesParPage;

// Récupérer les voyages
$stmt = $pdo->prepare(
    "SELECT * FROM voyages
     ORDER BY id DESC
     LIMIT :debut, :limite"
);

$stmt->bindValue(':debut', $debut, PDO::PARAM_INT);
$stmt->bindValue(':limite', $voyagesParPage, PDO::PARAM_INT);
$stmt->execute();

$voyages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calcul des résultats affichés
$premierResultat = $totalVoyages > 0 ? $debut + 1 : 0;
$dernierResultat = min($debut + $voyagesParPage, $totalVoyages);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Liste des voyages - Voyenza</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #263b55;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 240px;
            height: 100vh;
            background: #102d50;
            padding: 30px 20px;
            color: white;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 40px;
            font-size: 27px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 7px;
            margin-bottom: 10px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #0796ad;
        }

        .main-content {
            margin-left: 240px;
            padding: 35px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .page-header h1 {
            color: #102d50;
            margin: 0;
            font-size: 27px;
        }

        .add-button {
            background: #0796ad;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 7px;
            font-weight: bold;
        }

        .add-button:hover {
            background: #067b91;
        }

        .table-container {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(16, 45, 80, 0.07);
            overflow-x: auto;
        }

        .table-info {
            margin-bottom: 18px;
            color: #718096;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        thead {
            background: #102d50;
            color: white;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #e1e8f0;
            white-space: nowrap;
        }

        th {
            font-size: 13px;
        }

        td {
            font-size: 14px;
        }

        tbody tr:hover {
            background: #f5f9fc;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .edit-link,
        .delete-button {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .edit-link {
            background: #e2f3f7;
            color: #067b91;
        }

        .delete-button {
            background: #fff0ef;
            color: #c0392b;
        }

        .edit-link:hover {
            background: #ccebf1;
        }

        .delete-button:hover {
            background: #fbd9d6;
        }

        .empty-message {
            text-align: center;
            padding: 30px;
            color: #718096;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 9px 14px;
            border-radius: 6px;
            text-decoration: none;
            background: white;
            color: #102d50;
            border: 1px solid #e1e8f0;
        }

        .pagination .current {
            background: #0796ad;
            color: white;
            border-color: #0796ad;
        }

        .pagination a:hover {
            background: #e2f3f7;
        }

        @media (max-width: 800px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .sidebar h2 {
                margin-bottom: 15px;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <h2>Voyenza</h2>

        <a href="index.php">Dashboard</a>
        <a href="liste.php" class="active">Liste des voyages</a>
        <a href="ajouter.php">Ajouter un voyage</a>
        <a href="logout.php">Déconnexion</a>
    </aside>

    <main class="main-content">

        <div class="page-header">
            <h1>Liste des voyages</h1>

            <a href="ajouter.php" class="add-button">
                + Ajouter un voyage
            </a>
        </div>

        <div class="table-container">

            <p class="table-info">
                Affichage de <?= $premierResultat ?>
                à <?= $dernierResultat ?>
                sur <?= $totalVoyages ?> voyages
            </p>

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Destination</th>
                        <th>Durée</th>
                        <th>Prix Economy</th>
                        <th>Prix Business</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($voyages)): ?>

                        <?php foreach ($voyages as $voyage): ?>

                            <tr>
                                <td>
                                    <?= htmlspecialchars($voyage['id']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($voyage['titre']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($voyage['destination']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($voyage['duree']) ?> jours
                                </td>

                                <td>
                                    <?= number_format((float)$voyage['prix_economy'], 2) ?>
                                </td>

                                <td>
                                    <?= number_format((float)$voyage['prix_business'], 2) ?>
                                </td>

                                <td>
                                    <div class="actions">

                                        <a
                                            href="modifier.php?id=<?= (int)$voyage['id'] ?>"
                                            class="edit-link">
                                            Modifier
                                        </a>

                                        <form
                                            action="supprimer.php"
                                            method="POST"
                                            onsubmit="return confirm('Voulez-vous vraiment supprimer ce voyage ?');">

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int)$voyage['id'] ?>">

                                            <button
                                                type="submit"
                                                class="delete-button">
                                                Supprimer
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="empty-message">
                                Aucun voyage disponible pour le moment.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <?php if ($totalPages > 1): ?>

            <div class="pagination">

                <?php if ($page > 1): ?>
                    <a href="liste.php?page=<?= $page - 1 ?>">
                        Précédent
                    </a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                    <?php if ($i == $page): ?>

                        <span class="current">
                            <?= $i ?>
                        </span>

                    <?php else: ?>

                        <a href="liste.php?page=<?= $i ?>">
                            <?= $i ?>
                        </a>

                    <?php endif; ?>

                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="liste.php?page=<?= $page + 1 ?>">
                        Suivant
                    </a>
                <?php endif; ?>

            </div>

        <?php endif; ?>

    </main>

</body>
</html>
