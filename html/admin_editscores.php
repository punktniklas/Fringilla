<?php require 'db.php';?>
<?php require 'assertadmin.php';?>

<?php $pageTitle = 'Ändra matchresultat'; require 'header.php'; ?>

    <h1>Ändra matchresultat</h1>

    <form action="admin_editscoreforday.php" method="GET">
      Välj matchdag.<p/>
      <select name="editday">
<?php
  $stmt = $conn->prepare("SELECT DISTINCT Date FROM Games WHERE SeasonId = ? ORDER BY Date;");
  $stmt->bind_param("s", $selectedSeason);
  $stmt->execute();
  $result = $stmt->get_result();
  while($row = $result->fetch_assoc()) {
    echo "<option value='" . $row["Date"] . "'>" . $row["Date"] . "</option>\n";
  }
?>
      </select><p/>
      <input type="submit" value="Välj">
    </form>

<?php require 'footer.php'; ?>
