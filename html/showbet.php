<?php require 'db.php';?>
<?php
  if(empty($user)) {
    header("Location: index.php");
    exit;
  }
  $day = $_GET["day"];
?>

<?php $pageTitle = 'NHL-bloggens tips'; require 'header.php'; ?>
<script>
  function copyToClipboard(elm_id) {
    var copyText = document.getElementById("bettxt");
    var text = copyText.innerText;
    var btn = document.getElementById("copybtn");
    navigator.clipboard.writeText(text).then(function() {
      btn.textContent = "Kopierat!";
      setTimeout(function() { btn.textContent = "Kopiera"; }, 2000);
    });
  }
</script>

<table class="betstring">
<tr><td id="bettxt">

<?php
  $stmt = $conn->prepare(
    "SELECT h.Code AS Home, a.Code AS Away, b.Winner " .
    "FROM Games g " .
    "JOIN Teams h ON (h.TeamId = g.Home) " .
    "JOIN Teams a ON (a.TeamId = g.Away) " .
    "LEFT OUTER JOIN Bets b ON(b.GameId = g.GameId AND b.UserId = ?)" .
    "WHERE Date = ? " .
    "ORDER BY OrderInDay;");
  $stmt->bind_param("ss", $user, $day);
  $stmt->execute();
  $result = $stmt->get_result();

  while($row = $result->fetch_assoc()) {
    $winner = $row["Winner"];
    echo $row["Home"] . "-" . $row["Away"] . " " . (empty($winner) ? "X" : $winner) . "<br/>\n";
  }
  
?>
</td></tr>
</table>
<button type="button" id="copybtn" class="primary" onclick="copyToClipboard('bettxt')">Kopiera</button><p/>
Klicka på Kopiera-knappen för att kopiera din tipsrad
till klippbordet för enkel inklistring i bloggspåret.
<p/>
<a href="bet.php?day=<?php echo $day; ?>">Ändra tipset</a>

<?php require 'footer.php'; ?>
