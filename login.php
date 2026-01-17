<?php
include_once "php/functions.php";
$name = "";
$pass = "";
$errorhlaska = "";
$error = 1;
$img = "images/profile.png";

$show = navbar();
if($show["dropdown"] == "dropdown"){
    $img = getImage($_SESSION["user_id"]);
}
//this is the logic for loging in it searches for the same name in json from user input then verifies password for that name
if(isset($_POST["login"])){
    $errorhlaska = "";
    $error = 0;
    $users = json_decode(file_get_contents("json/users.json"), true);
    $name = $_POST["username"];
    $pass = $_POST["password"];
    if($users != ""){
        foreach ($users as $user){
            if ($user["name"] === $name){
                if(password_verify($pass, $user["pass"])){
                    $_SESSION["user_id"] = $user["id"];
                    header("location: index.php");
                } else{
                    $error += 1;
                    $errorhlaska = "špatné heslo";
                    break;
                }
            } else{
                $error += 1;
                $errorhlaska = "jméno neexistuje";
            }
        }
    } else{
        $error += 1;
    }
}

?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Registrace</title>
    <link rel="stylesheet" href="css/style.css">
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
<section class="log_reg_body">
    <div class="login">
            <form id="form_registrace" action="login.php" method="post">
                <div class="reg_nadpis">
                    Přihlaš se
                </div>
                <label>Jméno:
                    <input required maxlength="12" type="text" name="username">
                    <span class="errorRadek"><?php echo $errorhlaska ?></span>
                </label>
                <label>Heslo:
                    <input required minlength="6" type="password" name="password" id="password-log">
                </label>
                <div class="have_you">
                    Ještě nemáš účet? <a href="registrace.php" id="reg">Registuj se</a>
                </div>
                <label>
                    <input type="submit" name="login" value="Přihlaš se">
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
