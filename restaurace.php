<?php
include_once "php/functions.php";
ob_start();
$show = navbar();
$img = "images/profile.png";
if($show["dropdown"] == "dropdown"){
    $img = getImage($_SESSION["user_id"]);
}
$data = getRestaurace();
vypocitejHvezdy();
$jmeno = "";
$adresa = "";
$fotka = "";
$cislo = "";
$web = "";
$errorName = "";
$id = "";

if(isset($_GET["id"])){
    $_SESSION["stranka"] = $_GET["id"];
    vypocitejHvezdy();
}
//takes all the data for a restaurant with the set id and shows all the data for the users
if(isset($_SESSION["stranka"])){
    $nasel = false;
    foreach ($data as $restaurace){
        if ($restaurace["id"] === $_SESSION["stranka"]){
            $jmeno = $restaurace["jmeno"];
            $adresa = $restaurace["adresa"];
            $fotka = $restaurace["fotka"];
            $cislo = $restaurace["cislo"];
            $web = $restaurace["web"];
            $id_restaurace = $restaurace["id"];
            $hodnoceni = $restaurace["hodnoceni"];
            $nasel = true;
            vypocitejHvezdy();
            break;
        }
    }
    if(!$nasel){
        header("location: index.php");
    }
}
//stores a review in json if the text isnt too long and calculates the average for the restaurant
$recenze = getRecenze($id_restaurace);
if(isset($_SESSION["user_id"])){
    $koment = "koment";
    if(isset($_POST["send"])){
        $cont = $_POST["content"];
        $hodn = $_POST["hodnoceni"];
        if(strlen($cont) <= 250){
            ulozKoment($cont, $hodn, $_SESSION["stranka"], $_SESSION["user_id"]);
            vypocitejHvezdy();
            header("location: index.php");
        } else{
            $errorName = "text je moc dlouhý";
        }
    }
} else{
    $koment = "hide";
}
//pagination
$itemsPerPage = 5;
$totalItems = count($recenze);
$totalPages = ceil($totalItems / $itemsPerPage);
$current_page = isset($_GET["page"]) ? $_GET["page"] : 1;
$offset = ($current_page - 1) * $itemsPerPage;
?>
<!DOCTYPE html>
<html lang="cs">
    <head>
        <meta charset="UTF-8">
        <title>Restaurace</title>
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/print-res.css" media="print">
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
        <section class="restaurace">
            <ul>
                <li class="fotka">
                    <img src="<?php echo $fotka ?>" alt="fotka_restaurace">
                </li>
            </ul>
            <div class="popis">
                <h2><?php echo htmlspecialchars($jmeno) ?></h2>
                <div class="rating">
                    <p>hodnocení: <?php echo $hodnoceni?>/5</p>
                </div>
                <div class="detaily">
                    <p><strong>Adresa:</strong> <?php echo htmlspecialchars($adresa) ?></p>
                    <p><strong>Číslo</strong> <?php echo htmlspecialchars($cislo) ?></p>
                    <p><strong>Web</strong> <?php echo htmlspecialchars($web) ?></p>
                </div>
            </div>
        </section>
        <section class="recenze">
            <div id="print-kom" class=<?php echo $koment ?>>
                <h3>Napiš recenzi</h3>
                <form class="koment_form" action="restaurace.php" method="post">
                    <label>
                        <textarea name="content" cols="70" rows="5" placeholder="Sem napiš tvojí recenzi (max 250 zanků)"></textarea>
                    </label>
                    <label>
                        <select name="hodnoceni">
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                        </select>
                    </label>
                    <label>
                        <input type="submit" name="send" value="Odeslat">
                        <span class="errorRadek"><?php echo $errorName ?></span>
                    </label>
                </form>
            </div>
            <div class="komenty">
                <h2>Recenze</h2>
                <?php
                for ($i = $offset; $i < min($offset + $itemsPerPage, $totalItems); $i++){
                    $entry = $recenze[$i];
                    echo '<div class="comment-container">';
                    echo '<img src='.$entry["profile"].' alt="Profile Image" class="profile-image">';
                    echo '<div class="user-info-comment">';
                    echo '<div class="user-name-count">';
                    echo '<span>'.htmlspecialchars($entry["name"]).'</span>';
                    echo '<span>Hodnotil:'.$entry["rating"].'/5 </span>';
                    echo '</div>';
                    echo '<div class="comment-text">';
                    echo  htmlspecialchars($entry["comment"]);
                    echo '</div>';
                    echo '<div class="comment-date">';
                    echo  $entry["date"];
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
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