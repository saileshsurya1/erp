<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php //----------------------- Code for approve deduction.
if (isset($_POST['apprddoction'])) {//------check the function.
//--------Loop Starts here.
    
	if(!empty($_POST['update'])){
        $org = mysqli_real_escape_string($con, $_POST['org_id']);
     
     $loc = mysqli_real_escape_string($con, $_POST['loc_id']);
     $month = mysqli_real_escape_string($con, $_POST['month']);
     $ddoc = mysqli_real_escape_string($con, $_POST['deduction_id']);
     $unique_id1 = $ddoc.'-'.$month.'-'.$org.'-'.$loc;
     $unique_id = str_replace(' ', '', $unique_id1); 
        //echo $unique_id;
     $appr_time = date('Y-m-d H:i:s');
     $appr_prsn = $_SESSION['ERP_SESS_ID'];
     $appr_msg = mysqli_real_escape_string($con, $_POST['message']);
        if($appr_prsn == '72')
        {
        $updatefsttbl = mysqli_query($con,"UPDATE `hr_monthly_deduction` SET `approval_status` = '1' WHERE `loc_id` = '$loc' AND `month` = '$month' AND `deduction_id` = '$ddoc' AND `org_id` = '$org' AND `uniqueid` = '$unique_id'");
           
        $updatescndtbl = mysqli_query($con,"UPDATE `hr_monthly_deduction_apvl` SET `scnd_stg_status` = '1', `scnd_req_prsn` = '$appr_prsn', `scnd_req_msg` = '$appr_msg', `scnd_req_time` = '$appr_time'  WHERE ``uniqueid` = '$unique_id' ORDER BY `id` DESC LIMIT 1");
           
        }
        else if($appr_prsn == '584')
        {
         $updatefsttbl = mysqli_query($con,"UPDATE `hr_monthly_deduction` SET `approval_status` = '2' WHERE `loc_id` = '$loc' AND `month` = '$month' AND `deduction_id` = '$ddoc' AND `org_id` = '$org' AND `uniqueid` = '$unique_id'");
            
         $updatescndtbl = mysqli_query($con,"UPDATE `hr_monthly_deduction_apvl` SET `trd_stg_status` = '1', `trd_req_prsn` = '$appr_prsn', `trd_req_msg` = '$appr_msg', `trd_req_time` = '$appr_time'  WHERE `uniqueid` = '$unique_id' ORDER BY `id` DESC LIMIT 1");
            
        }
        
        
        
        
        
 foreach($_REQUEST["update"] as $apprkey=>$value){//------loop for checked data
  $id=$_REQUEST['update'][$apprkey];
     $amount = $_REQUEST['appra'][$apprkey];
     
    
   
      $appr_deduction = mysqli_query($con,"UPDATE `hr_monthly_deduction_list` SET `appr_amount` = '$amount' WHERE `emp_srvc_reg_id` = '$id' AND `uniqueid` = '$unique_id'");
       
    
   
	 if($appr_deduction){
      if($_POST['flw_id'] == 'papp')
        { echo "<script>window.location.href='../approvals/pendingapprovals.php';</script>";
        }
      else{
         echo "<script>window.location.href='mng_deduction_statement.php';</script>";
        }
   }
 }//for loop end.
 
         //header("Location:mng_deduction_statement.php");
        if($_POST['flw_id'] == 'papp')
           {echo "<script>window.location.href='../approvals/pendingapprovals.php';</script>";
           }
        else{
          echo "<script>window.location.href='mng_deduction_statement.php';</script>";
          }
 }//first empty check if end.
else{
	$echomsg='Please select atleast one row.';
}


}
?>



<?php //----------------------- Code for recheck request deduction
if (isset($_POST['rechkddoction'])) {//------check the function.
//--------Loop Starts here.
	if(!empty($_POST['update'])){
        
        $rchk_month = mysqli_real_escape_string($con, $_POST['month']);
        $rchk_org = mysqli_real_escape_string($con, $_POST['org_id']);
        $rchk_loc = mysqli_real_escape_string($con, $_POST['loc_id']);
        $rchk_ddoc_id = mysqli_real_escape_string($con, $_POST['deduction_id']);
        $rchk_loc_type = mysqli_real_escape_string($con, $_POST['loc_type']);
        $rchk_msg = mysqli_real_escape_string($con, $_POST['message']);
        $unique_id1 = $rchk_ddoc_id.'-'.$rchk_month.'-'.$rchk_org.'-'.$rchk_loc;
        $unique_id = str_replace(' ', '', $unique_id1); 
        $raise_prsn1 = $_SESSION['ERP_SESS_ID'];
        $raise_msg1 = mysqli_real_escape_string($con, $_POST['message']);
        $rchk_prsn = $_SESSION['ERP_SESS_ID'];
        
        $created_on1 = date('Y-m-d H:i:s');
        
        
        $updatefsttbl = mysqli_query($con,"UPDATE `hr_monthly_deduction` SET `approval_status`='3' WHERE `loc_id`='$rchk_loc' AND `month`='$rchk_month' AND `deduction_id`='$rchk_ddoc_id' AND `org_id`='$rchk_org' AND `uniqueid`='$unique_id'");
          if($rchk_prsn == '72')
        {  
        $updatescndtbl = mysqli_query($con,"UPDATE `hr_monthly_deduction_apvl` SET `scnd_stg_status`='2', `scnd_req_prsn`='$raise_prsn1', `scnd_req_msg`='$rchk_msg', `scnd_req_time`='$created_on1'  WHERE `uniqueid`='$unique_id' ORDER BY `uniqueid` DESC LIMIT 1");

           
        }
        else if($rchk_prsn == '584')
        {
         
         $updatescndtbl = mysqli_query($con,"UPDATE `hr_monthly_deduction_apvl` SET `trd_stg_status`='2', `trd_req_prsn`='$raise_prsn1', `trd_req_msg`='$rchk_msg', `trd_req_time`='$created_on1'  WHERE `uniqueid`='$unique_id' ORDER BY `uniqueid` DESC LIMIT 1");
            
        }
        $ddctnapvdtl = mysqli_query($con,"INSERT INTO `hr_monthly_deduction_apvl` (`uniqueid`, `raise_prsn`, `raise_msg`, `raise_time`, `fst_stg_status`, `scnd_stg_status`, `trd_stg_status`, `scnd_req_prsn`,`scnd_req_msg`,`scnd_req_time`,`trd_req_prsn`, `trd_req_msg`, `trd_req_time`, `created_on`, `status`) VALUES('$unique_id','$raise_prsn1','$raise_msg1','$created_on1','1','0','0','','','','','','','$created_on1','1')");
        //echo mysqli_error($con);
        
 foreach($_REQUEST["update"] as $rchkkey=>$value){//------loop for checked data
  $srvc_reg_id = $_REQUEST['update'][$rchkkey];
     
     
     $rchk_amount = $_REQUEST['rchka'][$rchkkey];
     
     $rchk_dept_id = mysqli_real_escape_string($con, $_POST['dept_id']);
    
     
     
     $update_on1 = '';
     $update_prsn1 = '';
      
    
      $appr_time1 = '';
     $appr_prsn1 = '';
     $appr_msg1 = '';
     $rchked_prsn1 = '';
     $rchked_time1 = '';
     $appr_amount1 = '';
     
    $chkid = mysqli_query($con, "SELECT  y.`id`,y.`emp_srvc_reg_id` from `hr_monthly_deduction` x,`hr_monthly_deduction_list` y WHERE x.`uniqueid`=y.`uniqueid` AND y.`emp_srvc_reg_id` = '$srvc_reg_id' AND x.`month` = '$rchk_month' AND x.`org_id` = '$rchk_org' AND x.`loc_id` = '$rchk_loc' AND x.`deduction_id` = '$rchk_ddoc_id'");
     $chkidrs = mysqli_fetch_object($chkid);
     if(mysqli_num_rows($chkid) > 0) {//----------if the checked id exist in hr_monthly_deduction table.
     $rchk_req_time = date('Y-m-d H:i:s');
     $rchk_req_prsn = $_SESSION['ERP_SESS_ID'];
         
         $update_row = mysqli_query($con, "UPDATE `hr_monthly_deduction_list` SET `rchk_amount`='$rchk_amount', `rchk_req_time` = '$created_on1', `rchk_req_prsn` = '$rchk_prsn', `rchk_req_msg` = '$rchk_msg', `update_on`='$created_on1',`update_prsn`='$rchk_prsn' WHERE `emp_srvc_reg_id` = '$srvc_reg_id' AND `id`='$chkidrs->id'");
        
         
     }
     else {
		    // $ftchdeptid = mysqli_query($con,"SELECT department_id FROM hr_employee_service_register WHERE id='$srvc_reg_id'"); 
         
             $ftchdeptidrs = mysqli_fetch_object($ftchdeptid);
         $addrow=mysqli_query($con,"INSERT INTO `hr_monthly_deduction_list` (`uniqueid`,`emp_srvc_reg_id`, `dept_id`,  `amount`,`rchk_amount`,`verified_amount`, `created_on`,`update_on`,`update_prsn`,`status`) VALUES('$unique_id','$srvc_reg_id','$rchk_dept_id','0', '$rchk_amount', '0','$rchk_req_time', '','','1')");
         
     }
    
 }
 //------------------------------------------Loop Ends Here
 //header("Location:mng_deduction_statement.php");
       if($_POST['flw_id'] == 'papp')
    { echo "<script>window.location.href='../approvals/pendingapprovals.php';</script>";
       }
    else{
    echo "<script>window.location.href='mng_deduction_statement.php';</script>";
       }
 
}
else{
	$echomsg='Please select atleast one row.';
}


}
?>



<?php //----------------------- Code for verify deduction.
if (isset($_POST['verifyddoction'])) {//------check the function.
//--------Loop Starts here.
    
	if(!empty($_POST['update'])){
        
      $vorg = $_POST['org_id'];
    
     $vloc = $_POST['loc_id'];
    
     $vmonth = $_POST['month'];
      
     $vddoc_id = $_POST['deduction_id'];
     
     $rchked_time = date('Y-m-d H:i:s');
        $unique_id1 = $vddoc_id.'-'.$vmonth.'-'.$vorg.'-'.$vloc;
        $unique_id = str_replace(' ', '', $unique_id1); 
      
        $updatefsttbl = mysqli_query($con,"UPDATE `hr_monthly_deduction` SET `approval_status`='4' WHERE `org_id`='$vorg' AND `loc_id`='$vloc' AND `month`='$vmonth' AND `deduction_id`='$vddoc_id' AND `uniqueid`='$unique_id'");
         
        $updatescndtbl = mysqli_query($con,"UPDATE `hr_monthly_deduction_apvl` SET `fst_stg_status`='2' WHERE `uniqueid`='$unique_id' ORDER BY `uniqueid` DESC LIMIT 1");

           
        
        
 foreach($_REQUEST["update"] as $verifykey=>$value){//------loop for checked data
  $v_id=$_REQUEST['update'][$verifykey];
     //echo $v_id;
    
     $vamount = $_REQUEST['amount'][$verifykey];
   
     $rchked_time = date('Y-m-d H:i:s');
      
    $appr_status = 4; 
     
     $rchked_prsn = $_SESSION['ERP_SESS_ID'];
   $unique_id = $vddoc_id.'-'.$vmonth.'-'.$vorg.'-'.$vloc;
    
  $vrfy_ddoc=mysqli_query($con,"UPDATE `hr_monthly_deduction_list` SET `verified_amount`='$vamount' WHERE `uniqueid`='$unique_id' AND y.emp_srvc_reg_id= '$v_id'");
	 //echo mysqli_error($con);
 }
 //------------------------------------------Loop Ends Here
 
 $uncheck=$_REQUEST['update'];
	
    
	//---------------Fetching ids.
 $query="SELECT y.id, y.emp_srvc_reg_id FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` y WHERE x.`uniqueid`=y.`uniqueid` AND x.`org_id`= '$vorg' AND x.`month` = '$vmonth' AND x.`loc_id` = '$vloc' AND x.`deduction_id` = '$vddoc_id' AND y.`emp_srvc_reg_id` NOT IN(".implode(',',array_map('intval',$uncheck)).")";
        echo "SELECT y.id, y.emp_srvc_reg_id FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` y WHERE x.`uniqueid`=y.`uniqueid` AND x.`org_id`= '$vorg' AND x.`month` = '$vmonth' AND x.`loc_id` = '$vloc' AND x.`deduction_id` = '$vddoc_id' AND y.`emp_srvc_reg_id` NOT IN(".implode(',',array_map('intval',$uncheck)).")";
        
 $result=mysqli_query($con,$query);
        while($ro=mysqli_fetch_array($result)){
  $id3=$ro['id'];
            echo $id3;
            $delete_row = mysqli_query ($con, "Delete FROM hr_monthly_deduction_list WHERE id = '$id3'   ");
            
        }
        //header("Location:mng_deduction_statement.php");  
         if($_POST['flw_id'] == 'papp')
    { echo "<script>window.location.href='../approvals/pendingapprovals.php';</script>";
         }
    else{
    echo "<script>window.location.href='mng_deduction_statement.php';</script>";
}
}
else{
	$echomsg='Please select atleast one row.';
}


}
?>




<?php //----------------------- Code for verify and approve deduction.
if (isset($_POST['vrfyapprddoc'])) {//------check the function.
//--------Loop Starts here.
    
	if(!empty($_POST['update'])){
        
 foreach($_REQUEST["update"] as $fapprkey=>$value){//------loop for checked data
  $id=$_REQUEST['update'][$fapprkey];
     
     $org = mysqli_real_escape_string($con, $_POST['org_id']);
    
     $loc = mysqli_real_escape_string($con, $_POST['loc_id']);
      
     $month = mysqli_real_escape_string($con, $_POST['month']);
     
     $ddoc = mysqli_real_escape_string($con, $_POST['deduction_id']);
     
     $verify_amount = $_REQUEST['vrfya'][$fapprkey];
     
     $appr_time = date('Y-m-d H:i:s');
     
     $appr_status = 3; 
     
     $appr_prsn = $_SESSION['ERP_SESS_ID'];
     
     $appr_msg = mysqli_real_escape_string($con, $_POST['message']);
    
   
      $vrfyappr_deduction = mysqli_query($con,"UPDATE `hr_monthly_deduction` SET `appr_status`='$appr_status', `appr_amount`='$verify_amount',`appr_time` = '$appr_time', `appr_prsn` = '$appr_prsn',`appr_msg` = '$appr_msg'  WHERE org_id='$org' AND loc_id='$loc' AND month='$month' AND deduction_id='$ddoc' AND id = '$id'");
	 if($vrfyappr_deduction){
   //header("Location:mng_deduction_statement.php");
         if($_POST['flw_id'] == 'papp')
    {
             echo "<script>window.location.href='../approvals/pendingapprovals.php';</script>";}
    else{
    echo "<script>window.location.href='mng_deduction_statement.php';</script>";
       }
         
   }
 }
 

 }

else{
	$echomsg='Please select atleast one row.';
}


}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Deduction Approval: Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="../images/favicon.png" />
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>
/*    
var join = '<?php //echo $fetch->date_join;?>'; 
var today = '<?php// echo date("Y-m-d"); ?>'; 

let inTime = moment(join, 'YYYY-MM-DD');
let outTime = moment(today, 'YYYY-MM-DD');
let duration = moment.duration(outTime.diff(inTime));
 
let diff = duration.format("y [years] M [month] d [days]");



*/
</script>
<script>$(document).ready(function() {
    $('#select-all').click(function() {
        var checked = this.checked;
        $('input[type="checkbox"]').each(function() {
        this.checked = checked;
    });
    })
});
   
    
    </script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Approval of Deduction</h4>
						
                        <span style="float:right;">
                         <a onClick="javascript:history.go(-1)" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                        </span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <div class="col-lg-12">
                    <?php if(isset($echomsg)) { echo "<i style=color:#33D15B;><b>".$echomsg."</b></i>"; } ?>
                </div>
                <div class="row" style="margin-top:10px; ">
                <!-- Body Starts Here -->   
                    <?php
                            $f_month = $_GET['month']; // f for finance
                            $f_org = $_GET['org'];
                            $f_loc = $_GET['loc'];
                            $fddoc_type = $_GET['ddoc_type'];
                           if($_SESSION['ERP_SESS_ID'] == '72' || $_SESSION['ERP_SESS_ID'] == '584')
                           {  $ftch_status = mysqli_query($con,"SELECT 
                            MAX(y.`id`) AS id,x.`approval_status` ,y.`fst_stg_status`, y.`scnd_stg_status`, y.`trd_stg_status` FROM `hr_monthly_deduction` x, `hr_monthly_deduction_apvl` y WHERE x.`uniqueid`=y.`uniqueid` AND x.`deduction_id` = '$fddoc_type' AND x.`loc_id` = '$f_loc' AND x.`org_id` = '$f_org' AND x.`month` = '$f_month'  GROUP BY x.`loc_id`, x.`org_id`, x.`month`"); 
                           }
                           else if($_SESSION['ERP_SESS_ID'] == '43')
                           {}
                            
                            
                           $ftchstatus_rs = mysqli_fetch_object($ftch_status);
                    //This condition is for first approval person.
					if($ftchstatus_rs->approval_status == '0' || $ftchstatus_rs->approval_status == '4')
                    {?>
                    <!--  Direct Approval and Recheck-->
                <form action="approve_deduction.php" method="post" >
		<div class="panel panel-default ">
            
   
						<table class="table table-striped table responsive " >
                            
							<tr>
                            <th> <input type="checkbox" id="select-all"> &nbsp;All</th>
												<th>#1</th>

												<th>Employee</th>

												<th>Department</th>
                                                
                                                <th>Deduction Type</th>

												<th>Amount</th>
                                                
                                                <th>Check Amount</th>
                                
                               
                            </tr>
							
					<?php 
					$f_month = $_GET['month']; // f for finance
                            $f_org = $_GET['org'];
                            $f_loc = $_GET['loc'];
                            $fddoc_type = $_GET['ddoc_type'];
                            
                           
					// fETCHING DATA FROM SRVC REGISTER ON ORG AND LOC
                     $all_recf = mysqli_query($con,"SELECT x.`id`, x.`ref_id`, x.`department_id`,x.`location_id`, x.`emp_name`, x.`org_nm`, y.`dept_name`, z.`lname`, z.`loc_type`, k.`organisation`, l.fullname AS name FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k,mstr_emp l WHERE  x.ref_id = 0 AND x.emp_name = l.id AND l.status <> '2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$f_org' AND x.location_id = '$f_loc' UNION (SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation, l.fullname AS name FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k,mstr_emp l WHERE x.ref_id <> 0 AND l.mstr_ref_id = x.ref_id AND l.status<>'2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$f_org' AND x.location_id = '$f_loc') ORDER BY name ASC");

                      $i='1';
  while($allrec_fetchf = mysqli_fetch_object($all_recf))//CHECKING ID IN LOOP
  {
					
      $emp_srvc_id = $allrec_fetchf->id;
      
      $mddct_recf = mysqli_query($con,"SELECT x.`id`, z.`emp_srvc_reg_id`, z.`amount`, z.`rchk_amount`,z.`verified_amount`, x.`deduction_id`, y.`deduction_type` FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` z, `hr_mstr_deductions` y WHERE x.`uniqueid`=z.`uniqueid` AND x.`deduction_id` = y.`id` AND z.`emp_srvc_reg_id` = '$emp_srvc_id' AND x.`org_id` = '$f_org ' AND x.`loc_id` = '$f_loc' AND x.`deduction_id` = '$fddoc_type' AND x.`month` = '$f_month'");
      //echo "SELECT x.`id`, z.`emp_srvc_reg_id`, z.`amount`, z.`rchk_amount`, x.`deduction_id`, y.`deduction_type` FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` z, `hr_mstr_deductions` y WHERE x.`uniqueid`=z.`uniqueid` AND x.`deduction_id` = y.`id` AND z.`emp_srvc_reg_id` = '$emp_srvc_id' AND x.`org_id` = '$f_org ' AND x.`loc_id` = '$f_loc' AND x.`deduction_id` = '$fddoc_type' AND x.`month` = '$f_month'";
      $mddctrec_fetchf = mysqli_fetch_object($mddct_recf);
                       if (mysqli_num_rows($mddct_recf) > 0) {//CHECKING ID EXIST OR NOT
					?>
							
						<tr>
                            <td><input type="hidden" name="month" class="form-check-input" value="<?php echo $_GET['month'];?>">
								<input type="hidden" name="org_id" class="form-check-input" value="<?php echo $_GET['org'];?>">
                                <input type="hidden" name="loc_id" class="form-check-input" value="<?php echo $_GET['loc'];?>">
								<input type="hidden" name="deduction_id" class="form-check-input" value="<?php echo $_GET['ddoc_type'];?>">
								<input type="checkbox" name="update[<?php echo $mddctrec_fetchf->emp_srvc_reg_id; ?>]" class="form-check-input" value="<?php echo $mddctrec_fetchf->emp_srvc_reg_id; ?>" checked style="pointer-events: none;">
											
											</td>
                            
                            <td><?php echo $i;?></td> 
							<td><?php 
                         
                    $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$mddctrec_fetchf->emp_srvc_reg_id'");
                              $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);                      
                        if($ftchnmres1->ref_id != 0){
            echo $ftchnmres1->emp_name; 
            } else{
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              echo $ftchnmres->fullname;
            }
                                           
                                                    ?></td> 
							
							<td><?php echo $allrec_fetchf->dept_name;  ?></td>
                            <td><?php echo $mddctrec_fetchf->deduction_type;  ?></td>
                              
                             <td><input type="text"  name="appra[<?php echo $mddctrec_fetchf->emp_srvc_reg_id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  class="form-check-input" value="<?php if($ftchstatus_rs->approval_status == '4'){ echo $mddctrec_fetchf->verified_amount; }else{ echo $mddctrec_fetchf->amount; }?>" style="width:150px;" readonly></td>
                            
                            <td><input type="text" name="rchka[<?php echo $mddctrec_fetchf->emp_srvc_reg_id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  class="form-check-input" value="<?php echo $mddctrec_fetchf->rchk_amount; ?>" style="width:150px;"></td>
                            
                            </tr>
							
						
				
                   <?php }
      else{?>
          
          <tr>
                            <td><input type="hidden" name="month" class="form-check-input" value="<?php echo $_GET['month'];?>">
								<input type="hidden" name="org_id" class="form-check-input" value="<?php echo $_GET['org'];?>">
                                <input type="hidden" name="loc_id" class="form-check-input" value="<?php echo $_GET['loc'];?>">
								<input type="hidden" name="deduction_id" class="form-check-input" value="<?php echo $_GET['ddoc_type'];?>">
                                 <input type="hidden" name="loc_type" class="form-check-input" value="<?php echo $allrec_fetchf->loc_type;  ?>">
								<input type="hidden" name="dept_id" class="form-check-input" value="<?php echo $allrec_fetchf->department_id;  ?>">
								<input type="checkbox" name="update[<?php echo $allrec_fetchf->id; ?>]" class="form-check-input " value="<?php echo $allrec_fetchf->id; ?>" >
											
											</td>
                            <td><?php echo $i;?></td> 
							<td><?php 
                         
                         $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$allrec_fetchf->id'");
                              $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);                      
                        if($ftchnmres1->ref_id != 0){
            echo $ftchnmres1->emp_name; 
            } else{
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              echo $ftchnmres->fullname;
            }
                                           
                                                    ?></td> 
              <td><?php echo $allrec_fetchf->dept_name;  ?></td>
              <td><?php 
           
           $ddoctyp_name = mysqli_query($con,"SELECT y.`deduction_type` FROM `hr_monthly_deduction` x, `hr_mstr_deductions` y WHERE x.`deduction_id` = y.`id` AND deduction_id = '$fddoc_type'  ");
      $ddoctypname_fetch=mysqli_fetch_object($ddoctyp_name);
                                echo $ddoctypname_fetch->deduction_type; ?></td>
							
							
              <td><?php echo 'N/A' ?></td>
                            <td><input type="text" name="rchka[<?php echo $allrec_fetchf->id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"   class="form-check-input " style="width:150px;"></td></tr>
							
          
          
      <?php }
      $i++;} ?>
                            
                </table>
            
                        
                    
                    </div>
                    <div class="col-lg-12">
                                          <div class="col-lg-4">
                                              <input type="hidden" name="flw_id" value="<?php if(isset($_GET['flw_id'])){ echo $_GET['flw_id'];}else{echo '';}?>">
                                              <lable for="message"><b>Message:</b> </lable><textarea col="70" row="70" class="form-control " name="message" placeholder="Add any message here." style="margin-bottom:15px;"></textarea></div>
                                          <div class="col-lg-8">
								<input type="submit" name="rechkddoction" value="Recheck" class="btn btn-primary btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-top:15px;height:30px;width:70px;" >                                    
                                    <input type="submit" name="apprddoction" value="APPROVED"  class="btn btn-success btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-top:15px;height:30px;width:90px;" >
                                    
		</div></div></form><?php
                    
                    }//---------end of first if clause
                    //This condition is for 2nd approval person.
                    if($ftchstatus_rs->approval_status == '1')
                    {?>
                    <!--  Direct Approval and Recheck-->
                <form action="approve_deduction.php" method="post" >
		<div class="panel panel-default ">
            
   
						<table class="table table-striped table responsive " >
                            
							<tr>
                            <th> <input type="checkbox" id="select-all"> &nbsp;All</th>
												<th>#</th>

												<th>Employee</th>

												<th>Department</th>
                                                
                                                <th>Deduction Type</th>

												<th>Amount</th>
                                                
                                                <th>Check Amount</th>
                                
                               
                            </tr>
							
					<?php 
					$f_month = $_GET['month']; // f for finance
                            $f_org = $_GET['org'];
                            $f_loc = $_GET['loc'];
                            $fddoc_type = $_GET['ddoc_type'];
                            
                           
					// fETCHING DATA FROM SRVC REGISTER ON ORG AND LOC
                     $all_recf = mysqli_query($con,"SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k,mstr_emp l WHERE  x.ref_id = 0 AND x.emp_name = l.id AND l.status='1' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$f_org' AND x.location_id = '$f_loc' UNION (SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k,mstr_emp l WHERE x.ref_id <> 0 AND l.mstr_ref_id = x.ref_id AND l.status='1' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$f_org' AND x.location_id = '$f_loc')");
                      

                      $i='1';
  while($allrec_fetchf = mysqli_fetch_object($all_recf))//CHECKING ID IN LOOP
  {
					
      $emp_srvc_id = $allrec_fetchf->id;
      
      $mddct_recf = mysqli_query($con,"SELECT x.`id`, z.`emp_srvc_reg_id`, z.`amount`, z.`rchk_amount`,z.`verified_amount`, x.`deduction_id`,x.`approval_status`, y.`deduction_type` FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` z, `hr_mstr_deductions` y WHERE x.`uniqueid`=z.`uniqueid` AND x.`deduction_id` = y.`id` AND z.`emp_srvc_reg_id` = '$emp_srvc_id' AND x.`org_id` = '$f_org ' AND x.`loc_id` = '$f_loc' AND x.`deduction_id` = '$fddoc_type' AND x.`month` = '$f_month'");
      //echo "SELECT x.`id`, z.`emp_srvc_reg_id`, z.`amount`, z.`rchk_amount`,z.`verified_amount` x.`deduction_id`,x.`approval_status`, y.`deduction_type` FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` z, `hr_mstr_deductions` y WHERE x.`uniqueid`=z.`uniqueid` AND x.`deduction_id` = y.`id` AND z.`emp_srvc_reg_id` = '$emp_srvc_id' AND x.`org_id` = '$f_org ' AND x.`loc_id` = '$f_loc' AND x.`deduction_id` = '$fddoc_type' AND x.`month` = '$f_month'";
      $mddctrec_fetchf = mysqli_fetch_object($mddct_recf);
                       if (mysqli_num_rows($mddct_recf) > 0) {//CHECKING ID EXIST OR NOT
					?>
							
						<tr>
                            <td><input type="hidden" name="month" class="form-check-input" value="<?php echo $_GET['month'];?>">
								<input type="hidden" name="org_id" class="form-check-input" value="<?php echo $_GET['org'];?>">
                                <input type="hidden" name="loc_id" class="form-check-input" value="<?php echo $_GET['loc'];?>">
								<input type="hidden" name="deduction_id" class="form-check-input" value="<?php echo $_GET['ddoc_type'];?>">
								<input type="checkbox" name="update[<?php echo $mddctrec_fetchf->emp_srvc_reg_id; ?>]" class="form-check-input" value="<?php echo $mddctrec_fetchf->emp_srvc_reg_id; ?>" checked style="pointer-events: none;">
											
											</td>
                            
                            <td><?php echo $i;?></td> 
							<td><?php 
                         
                    $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$mddctrec_fetchf->emp_srvc_reg_id'");
                              $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);                      
                        if($ftchnmres1->ref_id != 0){
            echo $ftchnmres1->emp_name; 
            } else{
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              echo $ftchnmres->fullname;
            }
                                           
                                                    ?></td> 
							
							<td><?php echo $allrec_fetchf->dept_name;  ?></td>
                            <td><?php echo $mddctrec_fetchf->deduction_type;  ?></td>
                              
                             <td><input type="text"  name="appra[<?php echo $mddctrec_fetchf->emp_srvc_reg_id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  class="form-check-input" value="<?php if($mddctrec_fetchf->approval_status == '1' && $mddctrec_fetchf->verified_amount != '0.00'){ echo $mddctrec_fetchf->verified_amount; }else{echo $mddctrec_fetchf->amount;}?>" style="width:150px;" readonly></td>
                            
                            
                            
                            <td><input type="text" name="rchka[<?php echo $mddctrec_fetchf->emp_srvc_reg_id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  class="form-check-input" value="<?php echo $mddctrec_fetchf->rchk_amount; ?>" style="width:150px;"></td>
                            
                            </tr>
							
						
				
                   <?php }
      else{?>
          
          <tr>
                            <td><input type="hidden" name="month" class="form-check-input" value="<?php echo $_GET['month'];?>">
								<input type="hidden" name="org_id" class="form-check-input" value="<?php echo $_GET['org'];?>">
                                <input type="hidden" name="loc_id" class="form-check-input" value="<?php echo $_GET['loc'];?>">
								<input type="hidden" name="deduction_id" class="form-check-input" value="<?php echo $_GET['ddoc_type'];?>">
                                 <input type="hidden" name="loc_type" class="form-check-input" value="<?php echo $allrec_fetchf->loc_type;  ?>">
								<input type="hidden" name="dept_id" class="form-check-input" value="<?php echo $allrec_fetchf->department_id;  ?>">
								<input type="checkbox" name="update[<?php echo $allrec_fetchf->id; ?>]" class="form-check-input " value="<?php echo $allrec_fetchf->id; ?>" >
											
											</td>
                            <td><?php echo $i;?></td> 
							<td><?php 
                         
                         $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$allrec_fetchf->id'");
                              $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);                      
                         if($ftchnmres1->ref_id != 0){
                                echo $ftchnmres1->emp_name; 
                          } else{
                             $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
                             $ftchnmres = mysqli_fetch_object($ftchnmqry);
                             echo $ftchnmres->fullname;
                           }
                                           
                                                    ?></td> 
              <td><?php echo $allrec_fetchf->dept_name;  ?></td>
              <td><?php 
           
                       $ddoctyp_name = mysqli_query($con,"Select y.`deduction_type` FROM `hr_monthly_deduction` x, `hr_mstr_deductions` y WHERE x.`deduction_id` = y.`id` AND deduction_id = '$fddoc_type'  ");
                         $ddoctypname_fetch=mysqli_fetch_object($ddoctyp_name);
                         echo $ddoctypname_fetch->deduction_type; ?></td>
							
							
              <td><?php echo 'N/A' ?></td>
                            <td><input type="text" name="rchka[<?php echo $allrec_fetchf->id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"   class="form-check-input " style="width:150px;"></td></tr>
							
          
          
      <?php }
      $i++;} ?>
                            
                </table>
            
                        
                    
                    </div>
                    <div class="col-lg-12">
                                          <div class="col-lg-4">
                                              <input type="hidden" name="flw_id" value="<?php if(isset($_GET['flw_id'])){ echo $_GET['flw_id'];}else{echo '';}?>">
                                              <lable for="message"><b>Message:</b> </lable><textarea col="70" row="70" class="form-control " name="message" placeholder="Add any message here." style="margin-bottom:15px;"></textarea></div>
                                          <div class="col-lg-8">
								<input type="submit" name="rechkddoction" value="Recheck" class="btn btn-primary btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-top:15px;height:30px;width:70px;" >                                    
                                    <input type="submit" name="apprddoction" value="APPROVED"  class="btn btn-success btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-top:15px;height:30px;width:90px;" >
                                    
		</div></div></form><?php
                    
                    }//---------end of first if clause
                    /*
                    if($ftchstatus_rs->scnd_stg_status == '2' || $ftchstatus_rs->trd_stg_status == '2')//---------Start of 2nd if clause for verified data.
                    {
                    ?>
                    <form action="approve_deduction.php" method="post" >
		<div class="panel panel-default ">
            
   
						<table class="table table-striped table responsive " >
                            
							<tr>
                            <th> <input type="checkbox" id="select-all"> &nbsp;All</th>
												<th>#</th>

												<th>Employee</th>

												<th>Department</th>
                                                
                                                <th>Deduction Type</th>

												<th>Amount</th>
                                                
                                                <th>Verified Amount</th>
                            </tr>
							
					<?php 
					$f_month = $_GET['month']; // f for finance
                            $f_org = $_GET['org'];
                            $f_loc = $_GET['loc'];
                            $fddoc_type = $_GET['ddoc_type'];
                            
                           
					
      $vrfy_recf = mysqli_query($con,"Select x.`id`, x.`emp_srvc_reg_id`, x.`amount`, x.`verified_amount`, x.`deduction_id`, y.`deduction_type`, z.`dept_name` FROM `hr_monthly_deduction` x, `hr_mstr_deductions` y, `hr_department` z WHERE x.dept_id = z.id AND x.`deduction_id` = y.`id` AND x.`appr_status` =  '2' AND x.`org_id` = '$f_org' AND x.`loc_id` = '$f_loc' AND x.`deduction_id` = '$fddoc_type' AND x.`month` = '$f_month' ORDER BY x.id DESC");
     
                       $i='1';
  while($vrfyrec_rs = mysqli_fetch_object($vrfy_recf))
  {
					?>
							
						<tr>
                            <td><input type="hidden" name="month" class="form-check-input" value="<?php echo $_GET['month'];?>">
								<input type="hidden" name="org_id" class="form-check-input" value="<?php echo $_GET['org'];?>">
                                <input type="hidden" name="loc_id" class="form-check-input" value="<?php echo $_GET['loc'];?>">
								<input type="hidden" name="deduction_id" class="form-check-input" value="<?php echo $_GET['ddoc_type'];?>">
								<input type="checkbox" name="update[<?php echo $vrfyrec_rs->id; ?>]" class="form-check-input" value="<?php echo $vrfyrec_rs->id; ?>" checked style="pointer-events: none;">
											
											</td>
                            
                            <td><?php echo $i;?></td> 
							<td><?php 
                         
                    $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$vrfyrec_rs->emp_srvc_reg_id'");
                              $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);                      
                        if($ftchnmres1->ref_id != 0){
            echo $ftchnmres1->emp_name; 
            } else{
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              echo $ftchnmres->fullname;
            }
                                           
                                                    ?></td> 
							
							<td><?php echo $vrfyrec_rs->dept_name;  ?></td>
                           <td><?php //---------Code for fetching deduction Type
           
           $ddoctyp_name = mysqli_query($con,"Select y.`deduction_type` FROM `hr_monthly_deduction` x, `hr_mstr_deductions` y WHERE x.`deduction_id` = y.`id` AND deduction_id = '$fddoc_type'  ");
      $ddoctypname_fetch=mysqli_fetch_object($ddoctyp_name);
                                echo $ddoctypname_fetch->deduction_type; ?></td>
							
                                <td><?php echo $vrfyrec_rs->amount; ?> </td>
                            <td><input type="text" name="vrfya[<?php echo $vrfyrec_rs->id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  class="form-check-input" value="<?php echo $vrfyrec_rs->verified_amount; ?>" style="width:150px;"></td>
                            
                            </tr>
							
						
				
                   <?php  $i++;} ?>
                            
                </table>
            
                        
                    
                    </div>
                    <div class="col-lg-12">
                                          <div class="col-lg-4">
                                              <input type="hidden" name="flw_id" value="<?php if(isset($_GET['flw_id'])){ echo $_GET['flw_id'];}else{echo '';}?>">
                                              <lable for="message"><b>Message:</b> </lable><textarea col="70" row="70" class="form-control " name="message" placeholder="Add any message here." style="margin-bottom:15px;"></textarea></div>
                                          <div class="col-lg-8">
								                                 
                                    <input type="submit" name="vrfyapprddoc" value="APPROVED"  class="btn btn-success btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-top:15px;height:30px;width:90px;" >
                                    
		</div></div></form><?php }// end of 2nd if clause.*/?>
				 <!-- //Body Ends Here -->    	
                </div><!--Table body-->
              
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
