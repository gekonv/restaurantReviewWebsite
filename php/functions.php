<?php
    include "User.php";
    include "Res.php";
    include "Recenze.php";
/**
 * this file is for the functions that the other files use so that i dont have to write it again
 * @author Viet Hung Nguyen
 */
    session_start();
    // kontrola forem
/**
 * @param string $name user input
 * @return string returns a string if there is a error in the user input if its ok then return empty string
 */
    function kontrolaName($name){
        //checkni pokud jmeno uz neexistuje
        $jsonData = file_get_contents("json/users.json");
        $users = json_decode($jsonData, true);
        if($users != ""){
            foreach ($users as $user){
                if ($user['name'] === $name){
                    return "Jméno už existuje";
                }
            }
        }

        if(strlen($name) > 20){
            return "Moc dlouhé";
        } elseif(strlen($name) < 3){
            return "Moc krátké";
        }
        return "";
    }

/**
 * @param string $email user input
 * @return string return string if error and empty string if ok
 */
    function kontrolaEmail($email){
        if(str_contains($email, "@")){
            return "";
        }
        return "Není platný email";
    }

/**
 * @param string $pass user input
 * @return string return string if error and empty string if ok
 */
    function kontrolaPass($pass){
        if(strlen($pass) > 18){
            return "Moc dlouhé";
        } elseif(strlen($pass) < 6){
            return "Moc krátké(min 6)";
        }
        return "";
    }

/**
 * @return string returns a uniq id for the user by combining user_ + a random generated id
 */
    function userID() {
        $prefix = "user_";
        $uniquePart = uniqid(); // Generates a unique identifier based on the current timestamp
        return $prefix . $uniquePart;
    }

/**
 * @param string $jmeno takes in a string
 * @return string return string if error and empty string if ok
 */
    function kontrolaNameRestaur($jmeno){
        if(strlen($jmeno) > 30){
            return "Moc dlouhé";
        } elseif(strlen($jmeno) < 1){
            return "Nevalidní";
        }
        return "";
    }

/**
 * @param string $web user input
 * @return string return string if error and empty string if ok
 */
    function kontrolaWeb($web){
        if(strlen($web) > 25){
            return "Moc dlouhé";
        } elseif(strlen($web) < 1){
            return "Nevalidní";
        } elseif(!preg_match('/\.com|\.cz/', $web)){
            return "Chybí .cz nebo .com";
        }
        return "";
    }

/**
 * @param $cislo
 * @return string return string if error and empty string if ok
 */
    function kontrolaCislo($cislo){
        $pattern = '/^(\d+\s?)+$/';
        if(!preg_match($pattern, $cislo)){
            return "Jen čísla prosim";
        }
        return "";
    }

/**
 * @param string $adresa user input
 * @return string return string if error and empty string if ok
 */
    function kontrolaAdres($adresa){
        $pattern = '/^(\p{L}+(?:\s\p{L}+)*)\s(\d+)$/u';
            //'/^[a-zA-Z\s]+\s\d+$/';
        if (preg_match($pattern, $adresa)) {
            return "";
        }
        return "Nevalidní adresy";
    }

/**
 * @return string returns a uniq id for restaurants by combining res_ + a random generated id
 */
    function resID() {
        $prefix = "res_";
        $uniquePart = uniqid();
        return $prefix . $uniquePart;
    }
//save do databaze
/**
 * @param string $name user input
 * @param string $email user input
 * @param string $profile user input
 * @param string $pass user input
 * @param string $id generated id
 * @return void saves the user in json file
 */
    function ulozUser($name, $email, $profile, $pass, $id){
        $regUsers = file_get_contents("json/users.json"); //otevre soubor
        $pole = json_decode($regUsers); //nacte soubor
        $pole[] = new User($name, $email, $profile, password_hash($pass, PASSWORD_DEFAULT), $id); //nacte uzivatele
        file_put_contents("json/users.json" ,json_encode($pole, JSON_PRETTY_PRINT)); //vlozi uzivatele do souboru
    }

/**
 * @param string $jmeno user input
 * @param string $adresa user input
 * @param string $fotka user input
 * @param string $cislo user input
 * @param string $web user input
 * @param string $id generated id
 * @return void saves the restaurant in json file
 */
    function ulozRestauraci($jmeno, $adresa, $fotka, $cislo, $web, $id){
        $restaurace = file_get_contents("json/restaurace.json"); //otevre soubor
        $pole = json_decode($restaurace); //nacte soubor
        $pole[] = new Res($jmeno, $adresa, $fotka, $cislo, $web, $id, 0); //nacte uzivatele
        file_put_contents("json/restaurace.json" ,json_encode($pole, JSON_PRETTY_PRINT)); //vlozi uzivatele do souboru
    }

/**
 * @param string $cont user input
 * @param string $hodn time stamp from when the comment was made
 * @param string $id_restaurace generated restaurant id
 * @param string $user_id generated user id
 * @return void saves the review in json file
 */
    function ulozKoment($cont, $hodn, $id_restaurace, $user_id){
        $recenze = file_get_contents("json/recenze.json"); //otevre soubor
        $pole = json_decode($recenze); //nacte soubor
        $cur_date = date('d-m-Y');
        $name = getName($user_id);
        $profil = getImage($user_id);
        $pole[] = new Recenze($id_restaurace, $name, $hodn, $cur_date, $cont, $profil); //nacte uzivatele
        file_put_contents("json/recenze.json" ,json_encode($pole, JSON_PRETTY_PRINT)); //vlozi uzivatele do souboru
    }

/**
 * @param string $userId id of the user
 * @param string $newName user input
 * @param string $newEmail user input
 * @param string $newPassword user input
 * @param string $newProfile user input
 * @param boolean $stary if its false then hash the input if true then dont hash and dont change
 * @return void updates user info
 */
    function updateUser($userId, $newName, $newEmail, $newPassword, $newProfile, $stary){
        $users = json_decode(file_get_contents('json/users.json'), true);
        foreach ($users as &$user) {
            if ($user['id'] === $userId) {
                $user['name'] = $newName;
                $user['email'] = $newEmail;
                if(!$stary){
                    $user["pass"] = password_hash($newPassword, PASSWORD_DEFAULT);
                }
                $user["profile"] = $newProfile;
                file_put_contents('json/users.json', json_encode($users, JSON_PRETTY_PRINT));
                break;
            }
        }
    }

/**
 * @return void iterates through every review if id of restaurant matches then store it and calculate from every stored review that matches into average and store in json
 */
    function vypocitejHvezdy(){
        $restaureace = json_decode(file_get_contents("json/restaurace.json"), true); //ncte soubora
        foreach ($restaureace as &$res) {
            $recenze = json_decode(file_get_contents("json/recenze.json"), true); //nacte soubor
            $i = 0;
            $sum = 0;
            foreach ($recenze as $rec){
                if($res["id"] == $rec["page_id"]){
                    $i++;
                    $sum += $rec["rating"];
                    $hodnoceni = $sum / $i;
                    $hodnoceni = number_format((float)$hodnoceni,2,'.','');
                    $res["hodnoceni"] = $hodnoceni;
                }
            }
            file_put_contents("json/restaurace.json" ,json_encode($restaureace, JSON_PRETTY_PRINT));
        }
    }

    //navbar
/**
 * @return string[] returns string to show or hide a piece of navigation bar depending if the user is logged in
 */
    function navbar(){
        if (!isset($_SESSION["user_id"])) {
            $array = [
                "topNav" => "topnavRight",
                "dropdown" => "hide",
                ];
        } else{
            $array = [
                "topNav" => "hide",
                "dropdown" => "dropdown",
            ];
        }
        return $array;
    }
    //get z databaze
/**
 * @return mixed returns array of restaurants stored in json
 */
    function getRestaurace(){
        $jsonFile = "json/restaurace.json";
        $jsonData = file_get_contents($jsonFile);
        $data = json_decode($jsonData, true);
        return $data;
    }

/**
 * @param string $user_id generated id for users
 * @return mixed|void returns user name from user id
 */
    function getName($user_id){
        $jsonFile = "json/users.json";
        $jsonData = file_get_contents($jsonFile);
        $data = json_decode($jsonData, true);
        foreach ($data as $user){
            if ($user["id"] === $user_id){
                return $user["name"];
            }
        }
        die();
    }
/**
 * @param string $user_id generated id for users
 * @return mixed|void returns user image from user id
 */
    function getImage($user_id){
        $jsonFile = "json/users.json";
        $jsonData = file_get_contents($jsonFile);
        $data = json_decode($jsonData, true);
        foreach ($data as $user){
            if ($user["id"] === $user_id){
                return $user["profile"];
            }
        }
        die();
    }

/**
 * @param string $stranka_id generated restaurant id from url
 * @return array returns all the reviews for that restaurant
 */
    function getRecenze($stranka_id){
        $restaurace = [];
        $jsonFile = "json/recenze.json";
        $jsonData = file_get_contents($jsonFile);
        $data = json_decode($jsonData, true);
        foreach ($data as $res){
            if ($res["page_id"] === $stranka_id){
                $restaurace[] = $res;
            }
        }
        $restaurace = array_reverse($restaurace);
        return $restaurace;
    }
?>
