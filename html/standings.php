<?php require 'db.php';?>
<?php require 'utils.php';?>
<?php $season = $_GET["season"]; ?>

<?php $pageTitle = 'Totalen'; require 'header.php'; ?>

<h1>Totalen <?php echo formatSeason($season); ?></h1>
    
<table class="infotable striped">
<?php

  $stmt = $conn->prepare(
    "SELECT u.Name, SUM(b.Winner = g.Winner) AS Points, COUNT(*) AS Bets, SUM(b.Winner = g.Winner) / COUNT(*) AS BetRatio " .
    "FROM Bets b " .
    "JOIN Games g USING (GameId) " .
    "JOIN Users u USING (UserId) " .
    "WHERE g.SeasonId = ? AND g.Winner IS NOT NULL " .
    "GROUP BY UserId " .
    "ORDER BY Points DESC");
  $stmt->bind_param("s", $season);
  $stmt->execute();
  $result = $stmt->get_result();

  echo "<thead><tr><th>Namn</th><th>Antal rätt&nbsp;</th><th>Tippade matcher&nbsp;</th><th>Andel rätt</th></tr></thead>\n<tbody>\n";
  while($row = $result->fetch_assoc()) {
    echo "<tr><td class='infotablecellwithpad'>" . $row["Name"] . "</td><td>" . $row["Points"] . "</td><td>" . $row["Bets"] . "</td><td>" . ((int)($row["BetRatio"] * 100)) . "%</td></tr>\n";
  }
  echo "</tbody>\n";
?>
</table>

<h2>Sammanlagt</h2>
    
<table class="infotable striped">
<?php

  $stmt = $conn->prepare(
    "SELECT SUM(b.Winner = g.Winner) AS Points, COUNT(*) AS Bets, SUM(b.Winner = g.Winner) / COUNT(*) AS BetRatio " .
    "FROM Bets b " .
    "JOIN Games g USING (GameId) " .
    "WHERE g.SeasonId = ? AND g.Winner IS NOT NULL ");
  $stmt->bind_param("s", $season);
  $stmt->execute();
  $result = $stmt->get_result();

  echo "<thead><tr><th>Antal rätt&nbsp;</th><th>Tippade matcher&nbsp;</th><th>Andel rätt</th></tr></thead>\n<tbody>\n";
  while($row = $result->fetch_assoc()) {
    echo "<tr><td>" . $row["Points"] . "</td><td>" . $row["Bets"] . "</td><td>" . ((int)($row["BetRatio"] * 100)) . "%</td></tr>\n";
  }
  echo "</tbody>\n";
?>
</table>

<?php require 'footer.php'; ?>
