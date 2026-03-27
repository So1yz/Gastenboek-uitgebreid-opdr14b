<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $naam = $_POST["naam"];
    $bericht = $_POST["bericht"];

    $conn = new mysqli("localhost", "root", "", "gastenboek");

    if ($conn->connect_error) {
        die("Verbinding mislukt: " . $conn->connect_error);
    }

    $sql = "INSERT INTO gasten (naam, bericht) VALUES ('$naam', '$bericht')";

    if ($conn->query($sql) === TRUE) {
        echo "Bericht opgeslagen!";
    } else {
        echo "Fout: " . $conn->error;
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>gastenboek</title>
 </head>
 <body>
  <!--tekstvak naam-->
  <form method="POST" action="">
   <label for="naam">Naam:</label>
   <input type="text" id="naam" name="naam" required placeholder="Voer uw naam in"><br><br>
  
   <!--tekstvak bericht-->
   <textarea name="bericht" rows="5" cols="40" required placeholder="Voer uw bericht in"></textarea><br><br>
 
    <!--knop-->
    <button type="submit">Versturen</button>
  </form>

  <?php
// tonen van alle berichten
   $conn = new mysqli("localhost", "root", "", "gastenboek");

   $sql = "SELECT naam, bericht, datumtijd FROM gasten ORDER BY datumtijd DESC";
   $result = $conn->query($sql);

    while($row = $result->fetch_assoc()) {
      echo "<p><strong>" . $row["naam"] . "</strong><br>";
      echo $row["bericht"] . "<br>";
      echo "<small>" . $row["datumtijd"] . "</small></p><hr>";
  }

$conn->close();
?>

 </body>
</html>
