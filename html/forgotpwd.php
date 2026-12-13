<?php require 'db.php';?>
<?php
$errorType = array_key_exists("errorType", $_GET) ? $_GET["errorType"] : "";

?>

<?php $pageTitle = 'Glömt lösenord'; require 'header.php'; ?>

    <h1>Glömt lösenord</h1>

    Ange antingen ditt login/användarnamn eller E-postadress. Om det finns en användare med någon av dessa
    kommer ett email att skickas till den E-postadress som angavs vid registrering med en länk för att
    kunna välja ett nytt lösenord.<p/>

<?php
if(!empty($errorType)) {
  echo "<p class='errortext'>";
  if($errorType == "userid") {
    echo "Finns ingen användare med det användarnamnet.";
  } else if($errorType == "email") {
    echo "Finns ingen användare med den E-postadressen.";
  } else if($errorType == "noinput") {
    echo "Ange antingen användarnamn eller E-postadress.";
  } else {
    echo "Okänt fel...";
  }
  echo "</p>\n";
}
?>

    <form class="formtable" action="postforgotpwd.php" method="POST">
    <table>
    <tr><td>Användarnamn</td><td><input type="text" name="userid" maxlength=20 autocomplete="username" autocapitalize="none" autocorrect="off" spellcheck="false"/></td></tr>
    <tr><td>E-post</td><td><input type="email" name="email" maxlength=50 autocomplete="email"/></td></tr>
    </table>
    <input type='submit' value='Skicka'>
    </form>

<?php require 'footer.php'; ?>
