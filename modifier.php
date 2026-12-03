
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once "config/connexion.php";

if (!isset($_GET['id'])) {
    header("Location: liste.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM voyages WHERE id = :id");
$stmt->execute(['id' => $id]);
$voyage = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$voyage) {
    header("Location: liste.php");
    exit;
}

if (isset($_POST['modifier'])) {

    $sql = "UPDATE voyages SET
        titre = :titre,
        destination = :destination,
        description = :description,
        duree = :duree,
        prix_economy = :prix_economy,
        prix_business = :prix_business,
        compagnie_aerienne = :compagnie_aerienne,
        numero_vol = :numero_vol,
        date_depart = :date_depart,
        date_arrivee = :date_arrivee,
        nom_capitaine = :nom_capitaine
        WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'titre' => $_POST['titre'],
        'destination' => $_POST['destination'],
        'description' => $_POST['description'],
        'duree' => $_POST['duree'],
        'prix_economy' => $_POST['prix_economy'],
        'prix_business' => $_POST['prix_business'],
        'compagnie_aerienne' => $_POST['compagnie_aerienne'],
        'numero_vol' => $_POST['numero_vol'],
        'date_depart' => $_POST['date_depart'],
        'date_arrivee' => $_POST['date_arrivee'],
        'nom_capitaine' => $_POST['nom_capitaine'],
        'id' => $id
    ]);

    header("Location: liste.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Modifier un voyage - Voyenza</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #102d50;
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand {
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 45px;
        }

        .sidebar a {
            color: #dce8f3;
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            display: block;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #087f99;
            color: white;
            text-decoration: none;
        }

        .sidebar .logout {
            margin-top: auto;
            background: #183c60;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 35px;
        }

        .topbar {
            margin-bottom: 25px;
        }

        .topbar h1 {
            color: #102d50;
            text-align: left;
            margin-bottom: 5px;
        }

        .page-description {
            color: #718096;
        }

        .form-card {
            max-width: 850px;
            background: white;
            padding: 35px;
            border-radius: 13px;
            border: 1px solid #e1e8f0;
            box-shadow: 0 3px 12px rgba(16, 45, 80, 0.05);
        }

        .form-card form {
            max-width: none;
            margin: 0;
            padding: 0;
            box-shadow: none;
            border-radius: 0;
        }

        .form-section-title {
            color: #087f99;
            font-size: 17px;
            margin: 25px 0 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e1e8f0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 18px;
        }

        .form-group {
            width: 100%;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            display: block;
            color: #263b55;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-card input,
        .form-card textarea {
            display: block;
            width: 100%;
            height: 48px;
            padding: 12px 14px;
            border: 1px solid #d8e1eb;
            border-radius: 8px;
            background: #fbfcfe;
            color: #263b55;
            font-family: inherit;
            font-size: 14px;
            box-sizing: border-box;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }

        .form-card textarea {
            height: 110px;
            resize: vertical;
        }

        .form-card input:focus,
        .form-card textarea:focus {
            border-color: #0796ad;
            background: white;
            box-shadow: 0 0 0 3px rgba(7, 150, 173, 0.10);
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-top: 30px;
        }

        .form-actions button {
            width: 250px;
            height: 48px;
            border-radius: 8px;
        }

        .cancel-link {
            color: #718096;
            font-weight: 600;
            text-decoration: none;
        }

        .cancel-link:hover {
            color: #087f99;
        }

        @media (max-width: 700px) {
            .dashboard {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 20px;
            }

            .brand {
                margin-bottom: 15px;
            }

            .main-content {
                padding: 20px;
            }

            .form-card {
                padding: 20px;
            }

            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .form-actions button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="dashboard">

    <aside class="sidebar">

        <div class="brand">✈ Voyenza</div>

        <a href="index.php">⌂ Dashboard</a>

        <a href="liste.php" class="active">☷ Liste des voyages</a>

        <a href="ajouter.php">＋ Ajouter un voyage</a>

        <a href="logout.php" class="logout">↪ Déconnexion</a>

    </aside>

    <main class="main-content">

        <div class="topbar">

            <h1>Modifier le voyage</h1>

            <p class="page-description">
                Modifiez les informations du voyage sélectionné.
            </p>

        </div>

        <div class="form-card">

            <form method="POST">

                <h2 class="form-section-title">
                    Informations générales
                </h2>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="titre">Titre :</label>
                        <input type="text" id="titre" name="titre"
                            value="<?php echo htmlspecialchars($voyage['titre']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="destination">Destination :</label>
                        <input type="text" id="destination" name="destination"
                            value="<?php echo htmlspecialchars($voyage['destination']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description :</label>
                        <textarea id="description" name="description"><?php echo htmlspecialchars($voyage['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="duree">Durée (jours) :</label>
                        <input type="number" id="duree" name="duree" min="1"
                            value="<?php echo htmlspecialchars($voyage['duree']); ?>" required>
                    </div>

                </div>

                <h2 class="form-section-title">
                    Tarification
                </h2>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="prix_economy">Prix Economy :</label>
                        <input type="number" id="prix_economy" step="0.01" min="0"
                            name="prix_economy"
                            value="<?php echo htmlspecialchars($voyage['prix_economy']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="prix_business">Prix Business :</label>
                        <input type="number" id="prix_business" step="0.01" min="0"
                            name="prix_business"
                            value="<?php echo htmlspecialchars($voyage['prix_business']); ?>" required>
                    </div>

                </div>

                <h2 class="form-section-title">
                    Informations du vol
                </h2>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="compagnie_aerienne">Compagnie aérienne :</label>
                        <input type="text" id="compagnie_aerienne" name="compagnie_aerienne"
                            value="<?php echo htmlspecialchars($voyage['compagnie_aerienne']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="numero_vol">Numéro de vol :</label>
                        <input type="text" id="numero_vol" name="numero_vol"
                            value="<?php echo htmlspecialchars($voyage['numero_vol']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="date_depart">Date de départ :</label>
                        <input type="datetime-local" id="date_depart" name="date_depart"
                            value="<?php echo $voyage['date_depart'] ? date('Y-m-d\TH:i', strtotime($voyage['date_depart'])) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="date_arrivee">Date d'arrivée :</label>
                        <input type="datetime-local" id="date_arrivee" name="date_arrivee"
                            value="<?php echo date('Y-m-d\TH:i', strtotime($voyage['date_arrivee'])); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="nom_capitaine">Nom du capitaine :</label>
                        <input type="text" id="nom_capitaine" name="nom_capitaine"
                            value="<?php echo htmlspecialchars($voyage['nom_capitaine'] ?? ''); ?>">
                    </div>

                </div>

                <div class="form-actions">

                    <button type="submit" name="modifier" class="main-button">
                        Enregistrer les modifications
                    </button>

                    <a href="liste.php" class="cancel-link">
                        Annuler
                    </a>

                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>
