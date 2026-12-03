
<?php
session_start();

require_once "config/connexion.php";

$erreur = "";
$login_cookie = $_COOKIE['dernier_login'] ?? '';

if (isset($_POST['connecter'])) {

    $login = trim($_POST['login']);
    $password = $_POST['password'];

    // Enregistrer le dernier login dans un cookie
    setcookie('dernier_login', $login, [
        'expires' => time() + (30 * 24 * 60 * 60),
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
    ]);

    $login_cookie = $login;

    // Vérifier les informations de connexion
    $stmt = $pdo->prepare(
        "SELECT * FROM utilisateurs WHERE login = :login"
    );

    $stmt->execute(['login' => $login]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['login'] = $user['login'];

        header("Location: index.php");
        exit;

    } else {

        $erreur = "Login ou mot de passe incorrect !";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion - Voyenza</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="login-page">

        <div class="login-container">

            <!-- Partie présentation -->
            <div class="login-banner">

                <div class="login-logo">✈</div>

                <h1>Voyenza</h1>

                <p>Explore · Book · Travel</p>

                <br>

                <p>
                    Voyagez plus loin,<br>
                    réalisez vos rêves.
                </p>

            </div>

            <!-- Partie connexion -->
            <div class="login-form-section">

                <h2>Connexion</h2>

                <p class="login-subtitle">
                    Bienvenue sur Voyenza !
                    Connectez-vous à votre compte.
                </p>

                <?php if ($erreur != ""): ?>

                    <p class="error-message">
                        <?php echo htmlspecialchars($erreur); ?>
                    </p>

                <?php endif; ?>

                <form method="POST" action="" class="login-form">

                    <label for="login">Login</label>

                    <input
                        type="text"
                        id="login"
                        name="login"
                        placeholder="Votre login"
                        value="<?php echo htmlspecialchars($login_cookie); ?>"
                        required
                    >

                    <label for="password">Mot de passe</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Votre mot de passe"
                        required
                    >

                    <button
                        type="submit"
                        name="connecter"
                        class="main-button"
                    >
                        Se connecter →
                    </button>

                </form>

            </div>

        </div>

    </div>

</body>
</html>


