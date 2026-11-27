<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php 
if(isset($_POST['jva_id'])) {

   $jva_id =$_POST['jva_id'];
   
   $sid = $_POST['sid'];

$clnt_name=$_POST['name_call'];

$call_date= mysqli_real_escape_string($con, $_POST['call_date']);

$call_dur= '';
//mysqli_real_escape_string($con, $_POST['call_dur']);

$call_detls= mysqli_real_escape_string($con, $_POST['call_detls']);

$created_by= $_SESSION['ERP_SESS_ID'];

$created_on= date('Y-m-d H:i:s');
// $slctchasn= mysqli_query($con, "SELECT * FROM `tend_jvasg_call_dtls` WHERE `jvasgn_id`='$jva_id' AND `srch_id`='$sid' ");
// $cntasgn= mysql_num_rows($slctchasn);

// if($cntasgn == 0){

$instcqr= "INSERT INTO `tend_jvasg_call_dtls`( `srch_id`, `jvasgn_id`, `call_prcby`, `clnt_name`, `call_date`, `call_dur`, `call_detls`, `jvasgncall_by`, `created_on`, `status`) VALUES ('$sid','$jva_id','$created_by','$clnt_name','$call_date','$call_dur','$call_detls','$created_by','$created_on','1')";


$sqrcal= mysqli_query($con, $instcqr);

if($sqrcal){

  $msg="Call Data Successfully Added";

}
//}
else{
  $msg= "Call Data Not Added";
}

?>

                
                              

<?php   

 $qryftst = mysqli_query($con, "SELECT x.*, y.`fullname`, DATE(x.created_on) as cdate FROM `tend_jvasg_call_dtls` x, `mstr_emp` y where x.`jvasgncall_by` = y.`id` AND x.`jvasgn_id` = '$jva_id' AND x.`srch_id`='$sid' ORDER BY x.`id` DESC");
 
 

 $p = 1;

  while($fch_jvcall = mysqli_fetch_object($qryftst))

    {

?>   


                            
                                 <tr>

                                  <td><?php echo $p; ?></td> 

                                  <td ><?php echo $fch_jvcall->cdate; ?></td>

                                  <td><?php echo $fch_jvcall->fullname; ?></td>

                                  <td><?php echo $fch_jvcall->clnt_name ?></td>

                                  <td><?php echo $fch_jvcall->call_date; ?></td>

                                  <td><?php echo $fch_jvcall->call_dur; ?></td>

                                  <td><?php echo $fch_jvcall->call_detls; ?></td>

                                  <td></td>     

                                 </tr>


                        

 <?php $p++; }  ?> 
                              
                    

<?php

}

?>




