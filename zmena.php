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
$error = 1;
$errorName = "";
$errorEmail = "";
$errorProfile = "";
$errorPass = "";
$errorRepeatPass = "";
$zmena = false;

//stores the user info in variables and autofills it in the form except for password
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
//changes user info, if error is more then 0 then there is a error and it doesnt save it json file
if (isset($_POST["submit"])){
    $error = 0;
    $hej = 0;
    if(isset($_POST["name"])){
        if($_POST["name"] != $oldName){
            $errorName = kontrolaName($_POST["name"]);
        }
        if($errorName != ""){
            $error += 1;
        } else{
            $name = $_POST["name"];
        }
    }
    if(isset($_POST["email"]) and !empty($_POST["email"])){
        $errorEmail = kontrolaEmail($_POST["email"]);
        if($errorEmail != ""){
            $error += 1;
        } else{
            $email = $_POST["email"];
        }
    }
    if(isset($_POST["pass"]) and !empty($_POST["pass"])){
        $errorPass = kontrolaPass($_POST["pass"]);
        if($errorPass != ""){
            $error += 1;
            $zmena = false;
        } else{
            $zmena = true;
        }
    }
    if(isset($_POST["password2"]) and !empty($_POST["password2"])){
        if($_POST["password2"] === $_POST["pass"]){
            $error += 0;
            $zmena = true;
        } else{
            $errorRepeatPass = "Heslo není stejné";
            $error += 1;
            $zmena = false;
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
                    $img = "images/" . $user_id . "_" . $nazev;
                    $hej = 1;
                };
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
    $stary = true;
    if($zmena){
        $pass = $_POST["pass"];
        $stary = false;
    }
    if($hej == 1){
        $kam = str_replace(' ', '_', $_FILES["profile"]["tmp_name"]);
        move_uploaded_file($kam, $img);
    }
    updateUser($user_id, $name, $email, $pass, $img, $stary);
    header("location: index.php");
}
ob_end_flush();
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Změna údajů</title>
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
    <div id="zmena">
        <form id="form_registrace" action="zmena.php" method="post" enctype="multipart/form-data">
            <div class="reg_nadpis">
                Změna údajů
            </div>
            <label>Email:
                <input type="email" name="email" autofocus placeholder="<?php echo $oldEmail;  ?>" value="<?php echo $oldEmail;  ?>">
                <span class="errorRadek" id="email-js"><?php echo $errorEmail ?></span>
            </label>
            <label>Jméno:
                <input maxlength="12" type="text" name="name" placeholder="<?php echo $oldName;  ?>" value="<?php echo $oldName;  ?>">
                <span class="errorRadek" id="name-js"><?php echo $errorName ?></span>
            </label>
            <label>Heslo:
                <input minlength="6" type="password" name="pass" id="password">
                <span class="errorRadek" id="pass-js"><?php echo $errorPass ?></span>
            </label>
            <label>Potvrď heslo:
                <input minlength="6" type="password" name="password2" id="password2">
                <span class="errorRadek" id="pass2-js"><?php echo $errorRepeatPass ?></span>
            </label>
            <label>Profilovka:
                <input id="foto" type="file" name="profile" accept="image/png, image/jpg, image/jpeg">
                <span class="errorRadek" id="prof-js"><?php echo $errorProfile ?></span>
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