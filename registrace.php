<?php
include_once "php/functions.php";
$name = "";
$email = "";
$profile = "images/profile.png";
$pass = "";
$pass2 = "";
$errorName = "";
$errorEmail = "";
$errorProfile = "";
$errorPass = "";
$errorRepeatPass = "";
$error = 1;
$img = "images/profile.png";
$hej = 0;

$id = userID();
$show = navbar();
if($show["dropdown"] == "dropdown"){
    $img = getImage($_SESSION["user_id"]);
}
//registers new users if error is more then 0 then there is a error and it doesnt save it json file
if(isset($_POST["registr"])){
    $error = 0;
    $hej = 0;
    if(isset($_POST["name"])){
        $name = $_POST["name"];
        $errorName = kontrolaName($_POST["name"]);
        if($errorName != ""){
            $error += 1;
            $name = "";
        }
    }
    if(isset($_POST["email"]) and !empty($_POST["email"])){
        $email = $_POST["email"];
        $errorEmail = kontrolaEmail($_POST["email"]);
        if($errorEmail != ""){
            $error += 1;
            $email = "";
        }
    }
    if($_FILES["profile"]["error"] === 1){
        $error += 1;
        $errorProfile = "Moc velký(max 2MB)";
    }
    if(is_uploaded_file($_FILES["profile"]["tmp_name"])) {

        if ($_FILES["profile"]["size"] != 0) {
            $check = getimagesize($_FILES["profile"]["tmp_name"]);
            if ($check !== false) {
                if ($_FILES["profile"]["size"] > 2 * 1024 * 1024) {
                    $errorProfile = "Moc velký(max 2MB)";
                    $error += 1;
                }
                $imageFileType = strtolower(pathinfo($_FILES["profile"]["name"], PATHINFO_EXTENSION));
                if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
                    $errorProfile = "Pouze jpg, png nebo jpeg";
                    $error += 1;
                }else{
                    $nazev = str_replace(' ', '_', basename($_FILES["profile"]["name"]));
                    $profile = "images/" . $id . "_" . $nazev;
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

    if(isset($_POST["password"])){
        $pass = $_POST["password"];
        $errorPass = kontrolaPass($_POST["password"]);
        if($errorPass != ""){
            $error += 1;
        }
    }
    if(isset($_POST["password2"])){
        if($_POST["password2"] === $_POST["password"]){
            $error += 0;
        } else{
            $errorRepeatPass = "Heslo není stejné";
            $error += 1;
        }
    }
}

if($error == 0){
    if($hej == 1){
        $kam = str_replace(' ', '_', $_FILES["profile"]["tmp_name"]);
        move_uploaded_file($kam, $profile);
    }
    ulozUser($name, $email, $profile, $pass, $id);
    header("location: index.php");
}
?>

<!DOCTYPE html>
<html lang="cs">
    <head>
        <meta charset="UTF-8">
        <title>Registrace</title>
        <link rel="stylesheet" href="css/style.css">
        <script src="javascript/search.js" defer></script>
        <script src="javascript/registrace.js" defer></script>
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
        <section class="log_reg_body">
            <div class="log_reg">
                    <form enctype="multipart/form-data" id="form_registrace" action="registrace.php" method="post">
                        <div class="reg_nadpis">
                            Registrace
                        </div>
                        <h5 id="povin">* povinné položky</h5>
                        <label>Email:
                            <input type="email" name="email" autofocus value="<?php echo htmlspecialchars($email);?>">
                            <span class="errorRadek" id="email-js"><?php echo $errorEmail ?></span>
                        </label>
                        <label>Jméno:
                            <input required maxlength="20" type="text" name="name" value="<?php echo htmlspecialchars($name);?>">
                            <span class="errorRadek" id="name-js">*<?php echo $errorName ?></span>
                        </label>
                        <label>Heslo:
                            <input required minlength="6" type="password" name="password" id="password">
                            <span class="errorRadek" id="pass-js">*<?php echo $errorPass ?></span>
                        </label>
                        <label>Potvrď heslo:
                            <input required minlength="6" type="password" name="password2" id="password2">
                            <span class="errorRadek" id="pass2-js">*<?php echo $errorRepeatPass ?></span>
                        </label>
                        <label>Profilovka:
                            <input id="foto" type="file" name="profile"  accept="image/png, image/jpg, image/jpeg">
                            <span class="errorRadek" id="prof-js"><?php echo $errorProfile ?></span>
                        </label>
                        <div class="have_you">
                            Máš už účet? <a href="login.php" id="log">Přihlaš se</a>
                        </div>
                        <label>
                            <input type="submit" name="registr" value="Registrovat">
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