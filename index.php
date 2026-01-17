<?php
include_once "php/functions.php";
$show = navbar();
$img = "images/profile.png";
$data = getRestaurace();
vypocitejHvezdy();
//gets array of all restaurants
$restaurace = json_decode(file_get_contents("json/restaurace.json"), true);
//gets the 8 newest restaurants that were registered
$nejnovejsi = array_slice($restaurace, -8, 8, true);
//reverses the array so that it makes sense for the users that will read it
$nejnovejsi = array_reverse($nejnovejsi, true);
if($show["dropdown"] == "dropdown"){
    $img = getImage($_SESSION["user_id"]);
}
?>
<!DOCTYPE html>
<html lang="cs">
    <head>
        <meta charset="UTF-8">
        <title>hl.stranka</title>
        <link rel="stylesheet" media="screen" href="css/style.css">
        <link rel="stylesheet" media="print" href="css/print-hl.css">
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
                <div class="<?php echo $show["topNav"] ?>">
                    <a href="login.php" class="login_btn">Login</a>
                    <a href="registrace.php" class="leg_btn">Register</a>
                </div>
                <div class="<?php echo $show["dropdown"] ?>">
                    <img class="profil_fotka" alt="profilovka" src="<?php echo $img ?>">
                    <div class="dropdown-content">
                        <a href="udaje.php">Změna údajů</a>
                        <a href="php/logout.php">Odhlásit se</a>
                    </div>
                </div>
            </nav>
        </header>
        <section class="main">
            <h1>Nejlepší stránka na hodnocení restaurací</h1>
        </section>
        <section class="new_restaurants">
            <h2>Nově přidané restaurace</h2>
            <div class="show_new">
                <?php
                    foreach ($nejnovejsi as $novy) {
                        echo '<div class="new">';
                        echo    '<a href="restaurace.php?id=' . $novy["id"] . '">';
                        echo        '<img src='.$novy["fotka"]. ' alt="foto restaurace">';
                        echo        '<div class="description">';
                        echo            '<h3>'.htmlspecialchars($novy["jmeno"]).'</h3>';
                        echo            '<div>Adresa: '.htmlspecialchars($novy["adresa"]).'</div>';
                        echo            '<div>Hodnocení:'.htmlspecialchars($novy["hodnoceni"]).' </div>';
                        echo        '</div>';
                        echo    '</a>';
                        echo '</div>';
                    }
                ?>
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