
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tableau de bord - Voyenza</title>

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
            text-decoration: none;
            color: white;
        }

        .main-content {
            flex: 1;
            padding: 35px;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
            flex-wrap: wrap;
        }

        .welcome-card {
            background: linear-gradient(120deg, #102d50, #087f99);
            color: white;
            padding: 35px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .welcome-card h1 {
            color: white;
            text-align: left;
            margin-bottom: 10px;
        }

        .welcome-card p {
            color: #e1f5fa;
        }

        .section-title {
            color: #102d50;
            margin-bottom: 18px;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 20px;
        }

        .dashboard-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #e1e8f0;
            box-shadow: 0 3px 12px rgba(16, 45, 80, 0.05);
        }

        .dashboard-card h3 {
            color: #718096;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .dashboard-card p {
            color: #102d50;
            font-size: 18px;
            font-weight: 700;
        }

        .quick-link {
            display: inline-block;
            background: #0796ad;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            margin-top: 25px;
        }

        .quick-link:hover {
            background: #067b91;
            color: white;
            text-decoration: none;
        }

        .sidebar .logout {
            margin-top: auto;
            background: #183c60;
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

            .welcome-card {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

<div class="dashboard">

    <!-- Barre latérale -->
    <aside class="sidebar">

        <div class="brand">✈ Voyenza</div>

        <a href="index.php" class="active">⌂ Tableau de bord</a>

        <a href="liste.php">☷ Liste des voyages</a>

        <a href="ajouter.php">＋ Ajouter un voyage</a>

        <a href="logout.php" class="logout">↪ Déconnexion</a>

    </aside>

    <!-- Contenu principal -->
    <main class="main-content">

        <div class="topbar">

            <div>
                <h2>Tableau de bord</h2>
                <p>Administration de votre agence de voyages</p>
            </div>

            <p>
                <strong>
                    <?php echo htmlspecialchars($_SESSION['login']); ?>
                </strong>
            </p>

        </div>

        <section class="welcome-card">

            <h1>Bienvenue sur Voyenza !</h1>

            <p>
                Bonjour
                <?php echo htmlspecialchars($_SESSION['login']); ?> !
            </p>

            <p>
                Gérez vos voyages facilement depuis votre espace personnel.
            </p>

            <a href="liste.php" class="quick-link">
                Consulter les voyages →
            </a>

        </section>

        <h2 class="section-title">Votre espace de gestion</h2>

        <div class="dashboard-cards">

            <div class="dashboard-card">
                <h3>Gestion des voyages</h3>
                <p>Consulter la liste</p>
            </div>

            <div class="dashboard-card">
                <h3>Nouvelle opération</h3>
                <p>Ajouter un voyage</p>
            </div>

            <div class="dashboard-card">
                <h3>Votre compte</h3>
                <p>Connecté</p>
            </div>

        </div>

    </main>

</div>

</body>
</html>
