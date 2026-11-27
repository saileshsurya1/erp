<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<?php require_once('../../config.php'); ?>


<?php
  if(isset($_POST['ordr'])) {
    $nm = $_POST['ordr'];
    $sql = "SELECT y.`postn`,  y.`id` FROM `dolr_ordr_gnrt_postndetls` x,`dolr_postn` y WHERE x.`postn`=y.`id` and `dolr_ordr_gnrt_id`='$nm'";
    $res = mysqli_query($con, $sql);

    if(mysqli_num_rows($res) > 0) 
    { ?>
    <option value=''>--SELECT--</option>
   <?php 
      while($row = mysqli_fetch_object($res)) 
      {
        echo "<option value='".$row->id."'>".$row->postn."</option>";
      }
    }
    else 
    {
      echo "<option value=''>No Records Found</option>";
    }
  }




if(isset($_POST['ordrno']))
{
  $nm = $_POST['ordrno'];
  $sql = "SELECT * from dolr_pymnt_entry where ordr_no='$nm' and status='1'";
  $res = mysqli_query($con, $sql);
  $cnt=mysqli_num_rows($res);  
  echo $cnt;
}
?>