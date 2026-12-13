<?php require 'db.php';?>
<?php require 'utils.php';?>
<?php $season = $_GET["season"]; ?>

<?php $pageTitle = 'Klubbligan'; require 'header.php'; ?>

    <h1>&#x1f36d Klubbligan <?php echo formatSeason($season); ?></h1>
    
    <table class="striped">
<?php

  $stmt = $conn->prepare(
    "SELECT u.Name, SUM(dr.Lollipop) AS Lollipops " .
    "FROM DayResults dr " .
    "JOIN Users u USING (UserId) " .
    "WHERE dr.SeasonId = ? " .
    "GROUP BY UserId " .
    "ORDER BY Lollipops DESC");
  $stmt->bind_param("s", $season);
  $stmt->execute();
  $result = $stmt->get_result();

  while($row = $result->fetch_assoc()) {
    echo "<tr><td class='infotablecellwithpad'>" . $row["Name"] . "</td><td>" . $row["Lollipops"] . "</td></tr>";
  }
?>
</table>

<?php require 'footer.php'; ?>
