<?php require 'db.php';?>
<?php require 'utils.php';?>
<?php $season = $_GET["season"]; ?>

<?php $pageTitle = 'Flest tippade matcher'; require 'header.php'; ?>

<h1>Flest tippade matcher <?php echo formatSeason($season); ?></h1>
    
<table class="infotable striped">
<?php

  $stmt = $conn->prepare(
    "SELECT u.Name, COUNT(*) AS NumBets, (SELECT COUNT(*) FROM Games WHERE SeasonId = ? AND Winner IS NOT NULL) AS NumGames " .
    "FROM Bets b " .
    "JOIN Games g USING (GameId) " .
    "JOIN Users u USING (UserId) " .
    "WHERE g.SeasonId = ? AND g.Winner IS NOT NULL " .
    "GROUP BY UserId " .
    "ORDER BY NumBets DESC");
  $stmt->bind_param("ss", $season, $season);
  $stmt->execute();
  $result = $stmt->get_result();

  echo "<thead><tr><th>Namn</th><th>Antal tips&nbsp;</th><th>Andel</th></tr></thead>\n<tbody>\n";
  while($row = $result->fetch_assoc()) {
    echo "<tr><td class='infotablecellwithpad'>" . $row["Name"] . "</td><td>" . $row["NumBets"] . "</td><td>" . ((int)($row["NumBets"] * 100 / $row["NumGames"])) . "%</td></tr>\n";
  }
  echo "</tbody>\n";
?>
</table>

<?php require 'footer.php'; ?>
