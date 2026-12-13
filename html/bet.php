<?php require 'db.php';?>
<?php $day = $_GET["day"]; ?>

<?php $pageTitle = 'Tippa ' . $day; require 'header.php'; ?>

    <h1>Tippa <?php echo $day; ?></h1>
    
    <h2>Matcher</h2>
    <form action="postbet.php" method="POST">
    <input type="hidden" name="day" value="<?php echo $day;?>"/>
    <table class="bettable">
      <tr><th colspan=2>Hemma</th><th></th><th colspan=2>Borta</th><th class="timeleft">Tid kvar</th></tr>
<?php

  $stmt = $conn->prepare(
    "SELECT g.GameId, h.Code AS Home, a.Code AS Away, b.Winner, g.StartTime < NOW() AS TooLate, TIMESTAMPDIFF(SECOND, NOW(), g.StartTime) AS SecondsLeft " .
    "FROM Games g " .
    "JOIN Teams h ON (h.TeamId = g.Home) " .
    "JOIN Teams a ON (a.TeamId = g.Away) " .
    "LEFT OUTER JOIN Bets b ON(b.GameId = g.GameId AND b.UserId = ?)" .
    "WHERE Date = ? " .
    "ORDER BY OrderInDay;");
  $stmt->bind_param("ss", $user, $day);
  $stmt->execute();
  $result = $stmt->get_result();

  $showButton = FALSE;
  while($row = $result->fetch_assoc()) {
    $gameid = $row["GameId"];
    $winner = $row["Winner"];
    $toolate = $row["TooLate"];
    if(!$toolate) {
        $showButton = TRUE;
    }
    $disabled = $toolate ? " disabled" : "";
    echo "<tr" . ($toolate ? " class='toolate'" : "") . ">\n";
    echo "<td><label for='h-$gameid'>" . $row["Home"] . "</label></td>\n";
    echo "<td><input type='radio' id='h-$gameid' name='winner-$gameid' value='1'" . ($winner == 1 ? " checked" : "") . "$disabled/></td>\n";
    echo "<td>-</td>\n";
    echo "<td><input type='radio' id='a-$gameid' name='winner-$gameid' value='2'" . ($winner == 2 ? " checked" : "") . "$disabled/></td>\n";
    echo "<td><label for='a-$gameid'>" . $row["Away"] . "</label></td>\n";
    echo "<td class='timeleft'>" . ($toolate ? "För sent" : formatTimeLeft($row["SecondsLeft"])) . "</td>\n";
    echo "</tr>\n";
  }

function formatTimeLeft($seconds) {
  if($seconds < 60) {
    return "$seconds s";
  }
  $minutes = (int)($seconds / 60);
  $seconds = $seconds % 60;
  if($minutes < 60) {
    return "$minutes m $seconds s";
  }
  $hours = (int)($minutes / 60);
  $minutes = $minutes % 60;
  if($hours < 24) {
    return "$hours h $minutes m";
  }
  $days = (int)($hours / 24);
  $hours = ($hours % 24);
  return "$days d $hours h";
}
?>
    </table>

<?php
  if($showButton && !empty($user)) {
    echo "<input type='submit' value='Tippa' class='primary'>\n";
  }
?>

    </form>

<?php require 'footer.php'; ?>
