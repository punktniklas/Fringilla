<?php require 'db.php';?>
<?php

if(empty($user)) {
  header("Location: index.php");
  exit;
}

$password1 = $password2 = "";
$password1Err = $password2Err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $password1 = sanitizeInput($_POST["password1"]);
  $password2 = sanitizeInput($_POST["password2"]);

  if(empty($password1)) {
    $password1Err = "Lösenord måste anges.";
  } else if($password1 != $_POST["password1"]) {
    $password1Err = "Lösenordet innehåller ogiltiga tecken.";
  }

  if(empty($password2)) {
    $password2Err = "Lösenord måste anges.";
  } else if($password1 != $password2) {
    $password2Err = "Lösenorden matchar inte.";
  }

  if(empty($password1Err) && empty($password2Err)) {
      $pwdhash = password_hash($password1, PASSWORD_DEFAULT);
      $stmt = $conn->prepare(
        "UPDATE Users SET Password = ? " .
        "WHERE UserId = ?;");
      $stmt->bind_param("ss", $pwdhash, $user);
      $stmt->execute();

      header("Location: resetpwd_success.php");
      exit;
  }
}

function sanitizeInput($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>

<?php $pageTitle = 'Ändra lösenord'; require 'header.php'; ?>

    <h1>Ändra lösenord för <?php echo $user; ?></h1>
    
    <form class="formtable" action="changepwd.php" method="POST">
    <table>
    <tr><td>Lösen</td><td><input type="password" name="password1" maxlength=30 autocomplete="new-password" value="<?php echo $password1;?>"/></td><td class="errortext"><?php echo $password1Err;?></td></tr>
    <tr><td>Bekräfta lösen</td><td><input type="password" name="password2" maxlength=30 autocomplete="new-password" value="<?php echo $password2;?>"/></td><td class="errortext"><?php echo $password2Err;?></td></tr>
    </table>
    <input type='submit' value='Ändra'/>
    </form>

<?php require 'footer.php'; ?>
