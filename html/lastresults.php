<?php
  require 'db.php';
  require 'utils.php';

  $stmt = $conn->prepare(
    "SELECT DISTINCT Date " .
    "FROM Games " .
    "WHERE Winner IS NOT NULL AND SeasonId = ? " .
    "ORDER BY Date DESC LIMIT 1");
  $stmt->bind_param("s", $selectedSeason);
  $stmt->execute();

  if($row = $stmt->get_result()->fetch_assoc()) {
    header("Location: dayresults.php?day=" . $row["Date"]);
    exit;
  }
?>
<?php $pageTitle = 'Senaste resultat'; require 'header.php'; ?>

    <h1>Senaste resultat</h1>

    <p>Det finns inga resultat än för <?php echo formatSeason($selectedSeason); ?>.</p>

<?php require 'footer.php'; ?>
