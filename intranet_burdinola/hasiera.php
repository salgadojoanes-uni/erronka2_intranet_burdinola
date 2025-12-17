<?php
// Login-a iraunkor mantentzeko, saioa erabiltzen dugu
session_start();

// Saioa hasita ez badago, login-era bidali
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="eu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Burdinola - Hasiera</title>
    <link rel="icon" type="image/png" href="">
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="orria">

    <header class="goiburua">
        <div class="goiburua__barrua">

            <div class="goiburua__ezkerra">
                <img src="img/burdinola.png" class="goiburua__logoa" alt="Burdinola logoa">
                <div>
                    <h1 class="goiburua__izenburua">Burdinola Intraneta</h1>
                    <p class="goiburua__azpititulu">
                        Ongi etorri, <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong>
                    </p>
                </div>
            </div>

            <a class="botoia botoia--gorria" style="width:auto; padding:10px 12px;"
               href="php/logout/index.php">
                Saioa amaitu
            </a>

        </div>
    </header>

    <main class="edukia">
        <section class="panela">
            <h2 class="izenburua" style="margin:0 0 10px;">Gure Zerbitzuak</h2>

            <div class="botoi-sarea">
                <a class="botoia botoia--esteka" href="http://192.168.71.109/glpi/" target="_blank" rel="noopener noreferrer">
                    GLPI
                </a>

                <a class="botoia botoia--esteka" href="http://localhost/wordpress/" target="_blank" rel="noopener noreferrer">
                    Web orria
                </a>
            </div>

            <p class="testu-txikia" style="margin-top:14px;">
                Metalgintzako barne-atzipena • Burdinola
            </p>
        </section>
    </main>

</body>
</html>
