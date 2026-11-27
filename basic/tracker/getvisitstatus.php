<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<?php 
$visit_status=$_POST['visit_status'];
  $date=date('Y-m-d');
  if($visit_status==5)
  {
    $splyqr = mysqli_query($con, "SELECT * FROM `api_user_visit` v, mstr_emp e,fin_customers c WHERE  `start_date`='$date' and e.id=v.user_id and c.id=v.customer_id ");
  }
  else if($visit_status==4){
    $splyqr = mysqli_query($con, "SELECT * FROM `api_user_visit` v, mstr_emp e,fin_customers c WHERE  `start_date`='$date' and e.id=v.user_id and c.id=v.customer_id and v.visit_status='1'  and v.`checkin_status`='0' ");
  }
  else{
    $splyqr = mysqli_query($con, "SELECT * FROM `api_user_visit` v, mstr_emp e,fin_customers c WHERE  `start_date`='$date' and e.id=v.user_id and c.id=v.customer_id and v.visit_status='$visit_status'");
  }
  
    while($fthst = mysqli_fetch_object($splyqr))
    {
   ?>
   <tr>
    <td><b><?php echo $fthst->companynm; ?></b> | <?php echo $fthst->fullname; ?>
    <span style="float: right;"> <?php echo $fthst->start_time; ?></span></td>
    
    </tr>
  <?php } ?>