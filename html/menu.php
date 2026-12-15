<section class="account" aria-label="Användarkonto">
<?php
if(empty($user)) {
?>
  <form action="login.php" method="POST" class="login">
    <label for="login-userid">Login</label>
    <input type="text" id="login-userid" name="userid" autocomplete="username" autocapitalize="none" autocorrect="off" spellcheck="false" required>
    <label for="login-password">Lösen</label>
    <input type="password" id="login-password" name="password" autocomplete="current-password" required>
    <input type="submit" value="Logga in">
  </form>

<?php
  if(array_key_exists("badlogin", $_SESSION)) {
    echo "<p class='errortext' role='alert'>Inloggningen misslyckades.</p>\n";
    unset($_SESSION["badlogin"]);
  }
?>
  <ul>
    <li><a href='newuser.php'>Registrera ny användare</a></li>
    <li><a href='forgotpwd.php'>Glömt lösen</a></li>
  </ul>
<?php
} else {
  echo "<p>Inloggad:<br/>" . $_SESSION["fullname"] . "</p>";
?>
<form action="logout.php" method="POST">
  <input type="submit" value="Logga ut">
</form>

<h3>Ändra</h3>
<ul>
  <li><a href='changeuser.php'>Uppgifter</a></li>
  <li><a href='changepwd.php'>Lösen</a></li>
</ul>
<?php
}
?>
</section>

<h3>Statistik</h3>
<ul>
  <li><a href="standings.php?season=<?php echo $selectedSeason; ?>">Totalen</a></li>
  <li><a href="golds.php?season=<?php echo $selectedSeason; ?>">Guldligan</a></li>
  <li><a href="lollipops.php?season=<?php echo $selectedSeason; ?>">Klubbligan</a></li>
  <li><a href="perteam.php?season=<?php echo $selectedSeason; ?>">Tips per lag</a></li>
  <li><a href="mostbets.php?season=<?php echo $selectedSeason; ?>">Flest tips</a></li>
</ul>

<?php
  if(array_key_exists("isadmin", $_SESSION)) {
?>
<hr/>
<h3>Admin</h3>
<ul>
  <li><a href="admin_editbets.php">Ändra användares tips</a></li>
  <li><a href="admin_editscores.php">Ändra matchresultat</a></li>
  <li><a href="admin_viewbets.php">Lagda tips</a></li>
</ul>
<?php
  }
?>

<hr/>
<ul>
  <li><a href="lastresults.php">Senaste resultat</a></li>
<?php if(!empty($user)) { ?>
  <li><a href="bettoday.php">Tippa dagens</a></li>
<?php } ?>
  <li><a href="index.php">Startsida</a></li>
</ul>
