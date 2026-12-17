<?php
  require 'db.php';
  require 'utils.php';

  if(empty($user)) {
    header("Location: index.php");
    exit;
  }

  // Game days follow North American dates, same as on the start page.
  date_default_timezone_set("America/Los_Angeles");
  $today = date("Y-m-d");

  $stmt = $conn->prepare("SELECT 1 FROM Games WHERE Date = ? AND SeasonId = ? LIMIT 1");
  $stmt->bind_param("ss", $today, $selectedSeason);
  $stmt->execute();

  if($stmt->get_result()->fetch_assoc()) {
    header("Location: bet.php?day=$today");
    exit;
  }
?>
<?php $pageTitle = 'Tippa dagens'; require 'header.php'; ?>

    <h1>Tippa dagens</h1>

    <p>Det är inga matcher idag (<?php echo $today; ?>) för <?php echo formatSeason($selectedSeason); ?>.</p>

<?php require 'footer.php'; ?>
