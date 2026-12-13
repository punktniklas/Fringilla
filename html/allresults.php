<?php require 'db.php';?>
<?php require 'utils.php';?>

<?php $pageTitle = 'Alla dagar med resultat'; require 'header.php'; ?>

    <h1>Alla dagar med resultat <?php echo formatSeason($selectedSeason); ?></h1>
    <ul>

<?php
$stmt = $conn->prepare("SELECT DISTINCT Date FROM Games WHERE Winner IS NOT NULL AND SeasonId = ? ORDER BY Date");
$stmt->bind_param("s", $selectedSeason);
$stmt->execute();
$result = $stmt->get_result();

while($row = $result->fetch_assoc()) {
  echo "<li><a href='dayresults.php?day=" . $row["Date"] . "'>" . $row["Date"] . "</a></li>\n";
}
?>
    </ul>

<?php require 'footer.php'; ?>
