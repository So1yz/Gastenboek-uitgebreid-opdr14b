<?php
$conn = new mysqli("localhost", "root", "", "gastenboek");
if ($conn->connect_error) {
    die("Verbinding mislukt: " . $conn->connect_error);
}

// Verwijder een bericht
if(isset($_POST['verwijder'])) {
    $id = intval($_POST['id']); // ID van het bericht
    $stmt = $conn->prepare("DELETE FROM gasten WHERE ID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Update een bericht
if(isset($_POST['bewerk'])) {
    $id = intval($_POST['id']);
    $nieuwBericht = $_POST['nieuwBericht'];

    $stmt = $conn->prepare("UPDATE gasten SET bericht = ? WHERE ID = ?");
    $stmt->bind_param("si", $nieuwBericht, $id);
    $stmt->execute();
    $stmt->close();
}

// Nieuw bericht toevoegen
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['verstuur'])) {
    $naam = $_POST["naam"];
    $bericht = $_POST["bericht"];

    $stmt = $conn->prepare("INSERT INTO gasten (naam, bericht) VALUES (?, ?)");
    $stmt->bind_param("ss", $naam, $bericht);
    $stmt->execute();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gastenboek</title>
</head>
<body>
<h2>Gastenboek</h2>

<!-- Nieuw bericht -->
<form method="POST" action="">
    <label for="naam">Naam:</label>
    <input type="text" id="naam" name="naam" required placeholder="Voer uw naam in"><br><br>

    <textarea name="bericht" rows="5" cols="40" required placeholder="Voer uw bericht in"></textarea><br><br>

    <button type="submit" name="verstuur">Versturen</button>
</form>

<hr>

<?php
// berichten ophalen
$sql = "SELECT ID, naam, bericht, datumtijd FROM gasten ORDER BY datumtijd DESC";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    echo "<p><strong>" . htmlspecialchars($row["naam"]) . "</strong><br>";
    echo nl2br(htmlspecialchars($row["bericht"])) . "<br>";
    echo "<small>" . $row["datumtijd"] . "</small></p>";

    // Formulier voor bewerken
    echo '<form method="POST" style="display:inline-block; margin-right:5px;">
            <input type="hidden" name="id" value="'.$row["ID"].'">
            <input type="text" name="nieuwBericht" placeholder="Nieuw bericht" required>
            <button type="submit" name="bewerk">Bewerk</button>
          </form>';

    // Formulier voor verwijderen
    echo '<form method="POST" style="display:inline-block;">
            <input type="hidden" name="id" value="'.$row["ID"].'">
            <button type="submit" name="verwijder" onclick="return confirm(\'Weet je zeker dat je dit bericht wilt verwijderen?\')">Verwijder</button>
          </form>';

    echo "<hr>";
}

$conn->close();
?>
</body>
</html>