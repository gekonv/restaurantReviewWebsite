<?php
include_once "php/functions.php";
$show = navbar();
$img = "images/profile.png";
if($show["dropdown"] == "dropdown"){
    $img = getImage($_SESSION["user_id"]);
}
$data = getRestaurace();
vypocitejHvezdy();

if ($data === null) {
    header("location: index.php");
}
//sorts the array in alphabetical order and then shows it in htmk
usort($data, function ($a, $b) {
    return strcmp($a["jmeno"], $b["jmeno"]);
});
//pagination
$itemsPerPage = 5;
$totalItems = count($data);
$totalPages = ceil($totalItems / $itemsPerPage);

// Get the current page from url, default 1
$current_page = isset($_GET["page"]) ? $_GET["page"] : 1;
$offset = ($current_page - 1) * $itemsPerPage;
?>
<!DOCTYPE html>
<html lang="cs">
    <head>
        <meta charset="UTF-8">
        <title>Seznam restaurací</title>
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/print-seznam.css" media="print">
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
    <div class="polozky">
        <?php
        for ($i = $offset; $i < min($offset + $itemsPerPage, $totalItems); $i++) {
            $entry = $data[$i];

            echo '<a href="restaurace.php?id=' . $entry["id"] . '" class="restaurant-link">';
            echo '<div class="card">';
            echo '<img src='.$entry["fotka"]. ' alt="foto restaurace">';
            echo '<div class="card_content">';
            echo '<div>';
            echo '<h3>'.htmlspecialchars($entry["jmeno"]).'</h3>';
            echo '<h5>Adresa: '.htmlspecialchars($entry["adresa"]).'</h5>';
            echo '<h5>Hodnocení: '.htmlspecialchars($entry["hodnoceni"]).'</h5>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
            echo "</a>";
        }
        ?>
    </div>
    <div class="pagination">
        <?php
        echo '<div class="pagination">';
            for ($page = 1; $page <= $totalPages; $page++) {
                if($page == $current_page){
                    $is_active = "active";
                } else{
                    $is_active = "";
                }
                echo '<a href="?page=' . $page . '" class="'. $is_active .'">' . $page . '</a>';
            }
            echo '</div>';
        ?>
    </div>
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