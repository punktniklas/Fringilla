<?php require 'db.php';?>
<?php require 'utils.php';?>

<!DOCTYPE html>
<html lang="sv">
  <head>
    <meta charset="utf-8">
    <title>Alla dagar med resultat</title>
   <link rel="stylesheet" type="text/css" media="screen" href="fringilla.css" />
</head>
<body>
<table cellpadding="0" cellspacing="0">
  <tr><td colspan="2" id="top">
    <?php require 'top.php';?>
  </td></tr>
  <tr>
    <td valign="top" id="menu" class="menutext">
      <?php require 'menu.php';?>
    </td>
    <td valign="top" id="main">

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

</td>
</tr>
</table>
</body>
</html>
