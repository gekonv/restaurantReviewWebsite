<?php
include_once "php/functions.php";
$jmeno = "";
$adresa = "";
$id = "";
$fotka = "";
$web = "";
$cislo = "";
$errorJmeno = "";
$errorAdresa = "";
$errorFotka = "";
$errorCislo = "";
$errorWeb = "";
$error = 1;
$fotka = "images/restaurace_default.png";
$img = "images/profile.png";
$hej = 0;

$show = navbar();
if($show["dropdown"] == "dropdown"){
    $img = getImage($_SESSION["user_id"]);
}
//registers new restaurants if error is more then 0 then there is a error and it doesnt save it json file
if(isset($_POST["submit"])){
    $error = 0;
    if(isset($_POST["name"])){
        $jmeno = $_POST["name"];
        $errorJmeno = kontrolaNameRestaur($_POST["name"]);
        if($errorJmeno != ""){
            $error += 1;
            $jmeno = "";
        }
    }
    if(isset($_POST["adresa"])){
        $adresa = $_POST["adresa"];
        $errorAdresa = kontrolaAdres($_POST["adresa"]);
        if($errorAdresa != ""){
            $error += 1;
            $adresa = "";
        }
    }
    if(isset($_POST["web"]) and !empty($_POST["web"])){
        $web = $_POST["web"];
        $errorWeb = kontrolaWeb($_POST["web"]);
        if($errorWeb != ""){
            $error += 1;
            $web = "";
        }
    }
    if(isset($_POST["cislo"]) and !empty($_POST["cislo"])){
        $cislo = $_POST["cislo"];
        $errorCislo = kontrolaCislo($_POST["cislo"]);
        if($errorCislo != ""){
            $error += 1;
            $cislo = "";
        }
    }

    if($_FILES["fotka"]["error"] === 1){
        $error += 1;
        $errorProfile = "Moc velký(max 2MB)";
    }

    if(is_uploaded_file($_FILES["fotka"]["tmp_name"])) {
        if ($_FILES["fotka"]["size"] != 0) {
            $check = getimagesize($_FILES["fotka"]["tmp_name"]);
            if ($check !== false) {
                if ($_FILES["fotka"]["size"] > 2 * 1024 * 1024) {
                    $errorProfile = "Moc velký(max 2MB)";
                    $error += 1;
                }
                $imageFileType = strtolower(pathinfo($_FILES["fotka"]["name"], PATHINFO_EXTENSION));
                if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
                    $errorProfile = "Pouze jpg, png nebo jpeg";
                    $error += 1;
                }else{
                    $hej = 1;
                }
            } else {
                $error += 1;
                $errorProfile = "Pouze jpg, png nebo jpeg";
            }
        } else {
            $error += 1;
            $errorProfile = "Není obrázek nebo moc velký";
        }
    }
}

if($error == 0){
    $id = resID();
    if($hej == 1){
        $nazev = str_replace(' ', '_', basename($_FILES["fotka"]["name"]));
        $fotka = $uploadFile = "images/" . $id . "_" . $nazev;
        $kam = str_replace(' ', '_', $_FILES["fotka"]["tmp_name"]);
        move_uploaded_file($kam, $fotka);
    }
    ulozRestauraci($jmeno, $adresa, $fotka, $cislo, $web, $id);
    header("location: index.php");
}

?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Nová restaurace</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="javascript/restaurace.js" defer></script>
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
<section class="zmena_body">
    <div id="nova">
        <form id="form_nova" action="novaRestaurace.php" method="post" enctype="multipart/form-data">
                <div class="reg_nadpis">
                    Přidat restauraci
                </div>
                <h5 id="povin">* povinné položky</h5>
                <label>Jméno:
                    <input id="name" required maxlength="15" type="text" name="name" value="<?php echo htmlspecialchars($jmeno);?>">
                    <span class="errorRadek" id="name-js">*<?php echo $errorJmeno ?></span>
                </label>
                <label>Adresa:
                    <input id="adres" required type="text" name="adresa" placeholder="ulice a číslo popisný" value="<?php echo htmlspecialchars($adresa);?>">
                    <span class="errorRadek" id="adres-js">*<?php echo $errorAdresa ?></span>
                </label>
                <label>Webová stránka:
                    <input id="web" minlength="3" type="text" name="web" value="<?php echo htmlspecialchars($web);?>">
                    <span class="errorRadek" id="web-js"><?php echo $errorWeb ?></span>
                </label>
                <label>tel. číslo:
                    <input id="tel" minlength="9" type="text" name="cislo" value="<?php echo htmlspecialchars($cislo);?>">
                    <span class="errorRadek" id="tel-js"><?php echo $errorCislo ?></span>
                </label>
                <label>fotka:
                    <input id="foto" type="file" name='fotka' accept="image/png, image/gif, image/jpeg">
                    <span class="errorRadek" id="foto-js"><?php echo $errorFotka ?></span>
                </label>
                <label>
                    <input type="submit" name="submit" value="Potvrdit">
                </label>
        </form>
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