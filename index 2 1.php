<?php
// link met config
require "config.php";

// nieuwe sessie starten of hervatten
session_start();

if(isset($_POST["login"])) {
    try {
        $username = filter_input(INPUT_POST, "gebruikersNaam", FILTER_SANITIZE_SPECIAL_CHARS);
        $password = $_POST["wachtwoord"];

        $query = $db->prepare("SELECT * FROM gebruikers WHERE gebruikersNaam = :user");
        $query->bindParam(":user", $username, PDO::PARAM_STR);
        $query->execute();

        if($query->rowCount() == 1) {
            $result = $query->fetch();

            if(password_verify($password, $result["wachtwoord"])) {
                // sessiegegevens opslaan
                $_SESSION["gebruiker"] = $username;
                $_SESSION["IDgebruikers"] = $result["IDgebruikers"];
                $_SESSION["is_admin"] = $result["is_admin"];

                // check admin status
                if($result["is_admin"] == 1) {
                    // redirect naar adminpagina
                    header("location: adminGastenboek.php");
                    exit;
                } else {
                    // normale gebruiker naar gastenboek
                    header("location: gastenboek.php");
                    exit;
                }
            } else {
                echo "Onjuiste gebruikersnaam of wachtwoord.";
            }
        } else {
            echo "Onjuiste gebruikersnaam of wachtwoord.";
        }

    } catch(PDOException $e) {
        die("Error!: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inloggen</title>
</head>
<body>
    <h2>Inloggen</h2>
    <form action="" method="post">
        <div>
            <label for="gebruikersNaam">Gebruikersnaam:</label>
            <input type="text" id="gebruikersNaam" name="gebruikersNaam" required>
        </div>
        <div>
            <label for="wachtwoord">Wachtwoord:</label>
            <input type="password" id="wachtwoord" name="wachtwoord" required> 
        </div>
        <div>
            <input type="submit" name="login" value="Inloggen">
        </div>
    </form>
    <br/>
    <a href="register.php">Registreren</a>
</body>
</html>