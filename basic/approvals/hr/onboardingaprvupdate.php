<?php 
require_once('../../auth.php');
require_once('../../config.php'); 
 include('../conditionsformatrix.php'); 
 //require_once('../../project/panel/function.php');

$id = $_GET['id'];
$aprv = $_GET['aprv'];
$created_on = date('Y-m-d H:i:s');


 if($aprv == 'aid') {
   $updtapprv="UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `apprv_status`='Approved' WHERE `id`=".$id;
   $updsqlapprv = mysqli_query($con , $updtapprv);
 
  if($updsqlapprv) {
   $updtapprv="UPDATE `hr_onboarding_raise_request` SET `apprv_status`='Approved', `creation_date`='$created_on' WHERE `row_id`=".$id;
   $updsqlapprv = mysqli_query($con , $updtapprv);	  
   $msg="Approval Data Updated Successfully.";
  } 
 }
else if($aprv == 'hid'){
$updtapprv="UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `apprv_status`='Hold' WHERE `id`=".$id;
   $updsqlapprv = mysqli_query($con , $updtapprv);
 
  if($updsqlapprv) {
   $updtapprv="UPDATE `hr_onboarding_raise_request` SET `apprv_status`='Rejected', `creation_date`='$created_on' WHERE `row_id`=".$id;
   $updsqlapprv = mysqli_query($con , $updtapprv);	  
   $msg="Approval Data Updated Successfully.";
  } 	
	
}

else {
$updtapprv="UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `apprv_status`='Rejected' WHERE `id`=".$id;
   $updsqlapprv = mysqli_query($con , $updtapprv);
 
  if($updsqlapprv) {
   $updtapprv="UPDATE `hr_onboarding_raise_request` SET `apprv_status`='Rejected', `creation_date`='$created_on' WHERE `row_id`=".$id;
   $updsqlapprv = mysqli_query($con , $updtapprv);	  
   $msg="Approval Data Updated Successfully.";
  } 		
}


?>
<script>
      $(document).ready(function(){
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/approvals/hr/onboardingaprvl.php",
        success:function(result) {
          var res = $.trim(result);
          $("#aprvSection").html(res);
        }
        });

      	 });

</script>