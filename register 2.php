<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registreren</title>
</head>
<body>
<!--title-->
<h2>Gebruiker Registreren</h2>

<!--form-->
<form action="#" method="post">   
    <!--username--> 
    <div>
        <label for="gebruikersNaam">Gebruikersnaam:</label><br>
        <input type="text" id="gebruikersNaam" name="gebruikersNaam" required>
    </div>

    <!--email-->
    <div>
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required>
    </div>

    <!--wachtwoord-->
    <div>
        <label for="wachtwoord">Wachtwoord:</label><br>
        <input type="password" id="wachtwoord" name="wachtwoord" required>
    </div>

    <!--submit-->
    <div>
        <input type="submit" name="registreer" value="Registreer"> 
    </div>
</form>

<!--php-->
<?php
if(isset($_POST['registreer'])) {
    include 'config.php';

    try {
        $db = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);

        // SQL query om gebruiker toe te voegen
        $query = $db->prepare("INSERT INTO gebruikers(gebruikersNaam, email, wachtwoord) VALUES(:gebruikersNaam, :email, :wachtwoord)");

        // sanitize en hash
        $username = filter_input(INPUT_POST, 'gebruikersNaam', FILTER_SANITIZE_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = password_hash($_POST['wachtwoord'], PASSWORD_DEFAULT);

        // bind waarden
        $query->bindParam(':gebruikersNaam', $username);
        $query->bindParam(':email', $email);
        $query->bindParam(':wachtwoord', $password);

        // uitvoeren
        if($query->execute()) {
            echo "De nieuwe gebruiker is succesvol toegevoegd.";
        } else {
            echo "Er is een fout opgetreden bij het toevoegen van de nieuwe gebruiker.";
        }

    } catch(PDOException $e) {
        die("Error!: " . $e->getMessage());
    }
}
?>
<br><br>
<a href="index.php">Terug naar inlogpagina</a>
</body>
</html>