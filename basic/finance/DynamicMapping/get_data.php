<?php 
require_once('../../auth.php');
require_once('../../config.php');
   $type = mysqli_real_escape_string($con, $_POST['type']);
   if($type == 'bank')
   {
    $org_id = mysqli_real_escape_string($con, $_POST['org_id']);
    $sql = mysqli_query($con,"SELECT id,accnm FROM `fin_bankaccount` WHERE `orgid`='$org_id' AND `status`='1'");
    if(mysqli_num_rows($sql) > 0)
    {
        echo "<option value=''>---Select Account name---</option>";
        while($result = mysqli_fetch_object($sql))
        {
          echo '<option value="'. $result->id .'">' . $result->accnm . '</option>';
        }
    }
    else
    {
      echo "<option value=''>---No Account Name Found---</option>";
    } 
   }
?>