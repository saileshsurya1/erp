<?php 
  require_once('../../auth.php');
  require_once('../../config.php');
?>
<?php
  if(isset($_POST['delattach']) && ($_POST['delattach'] == "delattach")){
    $sql = "DELETE FROM exp_journal_attachment WHERE id =".$_POST['val'];
    if (mysqli_query($con, $sql)) {
      echo 1;
    } else {
      echo 2;
    }
  }
?>