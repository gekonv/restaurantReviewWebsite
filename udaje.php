<?php
include_once "php/functions.php";
ob_start();
if (!isset($_SESSION["user_id"])) {
    header("location: index.php");
    ob_end_flush();
    exit();
}
$user_id = $_SESSION['user_id'];
$users = json_decode(file_get_contents("json/users.json"), true);
//stores the user info in variables
if($users != ""){
    foreach ($users as $user){
        if ($user["id"] === $user_id){
            $oldName = htmlspecialchars($user["name"]);
            $oldEmail = htmlspecialchars($user["email"]);
            $oldPass = $user["pass"];
            $oldImg = $user["profile"];

            $name = $user["name"];
            $email = $user["email"];
            $pass = $user["pass"];
            $img = $user["profile"];
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="cs">
    <head>
        <meta charset="UTF-8">
        <title>Změna údajů</title>
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/print-udaje.css" media="print">
        <script src="javascript/search.js" defer></script>
    </head>
    <body>
        <header>
            <nav>
                <a href="index.php">
                    <img class="logo" src="fotky/logo(1).png" alt="logo stránky">
                </a>
                <div class="search">
                    <form>
                        <label>
                            <input type="text" placeholder="Jméno restaurace, Adresa" id="userInput" autocomplete="off">
                        </label>
                    </form>
                    <div id="res">
                    </div>
                </div>
                <ul class="nav_links">
                    <li><a href="novaRestaurace.php">Máš restauraci?</a></li>
                    <li><a href="seznam.php">Seznam restaurací</a></li>
                </ul>
                <div class="dropdown">
                    <img class="profil_fotka" alt="profilovka" src="<?php echo $img ?>">
                    <div class="dropdown-content">
                        <a href="udaje.php">Změna údajů</a>
                        <a href="php/logout.php">Odhlásit se</a>
                    </div>
                </div>
            </nav>
        </header>
        <section class="zmena_body">
            <div class="udaje">
                <div class="reg_nadpis">
                Osobní údaje
                </div>
                <h4>Profilovka <img alt="profilovka" src="<?php echo $img ?>"></h4>
                <h4>Email: <?php echo $oldEmail ?></h4>
                <h4>Jméno: <?php echo $oldName ?></h4>
                <a href="zmena.php">Změnit údaje</a>
            </div>
        </section>
        <footer>
            <div id="kontakt">
                <h4>Kontakt</h4>
                <p><strong>Email:</strong> nguyev13@fel.cvut.cz</p>
            </div>
            <div id="info">
                <h4>Proč existuju</h4>
                <p>Tato stránka je moje seminární práce na předmět ZWA</p>
            </div>
        </footer>
    </body>
</html>