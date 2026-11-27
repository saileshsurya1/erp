
<?php include("../config.php");
 $comp_id = $_POST['comp_id'];
 $state = $_POST['state'];
if(isset($_POST['comp_id'])){
 ?>
 <?php $orgn = mysqli_query($con,"SELECT * FROM `pur_address` WHERE `status` = '1'  and org_id='$comp_id' and sid='$state' ");
                                        
     while ($rowadd = mysqli_fetch_object($orgn)) { 
       
         echo "<option value='" . $rowadd->id ."'>" . $rowadd->addrs_1.','.$rowadd->addrs_2.','.$rowadd->addrs_3."</option>";
      } ?>
  <?php }
 
   ?>  
