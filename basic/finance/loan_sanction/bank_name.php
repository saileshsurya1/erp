<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['btype'])) {
  $b_type = $_POST['btype'];
  if ($b_type == 'Bank') {
    $bnkqr = mysqli_query($con, "SELECT `id`,`bankname` FROM `fin_bankname` ");
    if(mysqli_num_rows($bnkqr) > 0) {
        echo "<option value=''>---Select Institute Name---</option>";
        while($row = mysqli_fetch_object($bnkqr)) {
          echo "<option value='".$row->id."'>".$row->bankname."</option>";
        }
    }else{
    echo "<option value=''>No Records Found</option>";
    }

  } else {
    $nbfcqr = mysqli_query($con, "SELECT `id`,`nbfcname` FROM `fin_nbfc` ");
    if(mysqli_num_rows($nbfcqr) > 0) {
        echo "<option value=''>---Select Institute Name---</option>";
        while($row = mysqli_fetch_object($nbfcqr)) {
          echo "<option value='".$row->id."'>".$row->nbfcname."</option>";
        }
    }else{
    echo "<option value=''>No Records Found</option>";
    }
  }
} 
?>