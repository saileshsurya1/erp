<?php include("../config.php"); ?>

<?php
	if(isset($_POST['company_id'])) {
        //print_r($_POST);exit;
		$company_id = $_POST['company_id'];
        $orgn = mysqli_query($con,"SELECT x.*,y.`sname`,y.id as yId FROM `pur_address` x, prj_state y WHERE x.`status` = '1' and x.`org_id`='$company_id' and x.`addrss_type`='Billing Address' and x.`sid`=y.`id` ");
        $option .="<option value=>--- Select ---</option>"; 
        while ($rowadd = mysqli_fetch_object($orgn)) {
            $option .="<option value='" . $rowadd->yId ."'>" . $rowadd->sname."</option>";
        }
	  echo $option;
	}

?>