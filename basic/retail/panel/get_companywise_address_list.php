
<?php include("../../config.php");
 $comp_id = $_POST['comp_id'];
if(isset($_POST['comp_id'])){
 ?>
 <?php $orgn = mysqli_query($con,"SELECT x.*,y.`sname` FROM `pur_address` x, prj_state y WHERE x.`status` = '1' and x.`org_id`='".$comp_id."' and x.`addrss_type`='Billing Address' and x.`sid`=y.`id` ");
                                        echo "<option value=''>--Select--</option>";
                                           while ($rowadd = mysqli_fetch_object($orgn)) { 
                                             
                                               echo "<option value='" . $rowadd->id ."'>" . $rowadd->sname."</option>";
                                            } ?>
  <?php }
 
   ?>  
 