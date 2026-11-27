<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: HR
# Page Name: actionpg_monthly_deduction.php
# About Page: This page is used for list page .
        
# Creation By: Sradha Suman Behera
# Creation Date: 
# Modification By: Sradha Suman Behera
# Modification Date: 2022-07-25,2023-04-17

# Linked Page(s): raise_deduction.php
# Database Tables: hr_monthly_deduction
-->
<?php //----------------------- Code for Update Deduction
    if(isset($_POST['updateddoction'])) {//------check the function.
    //--------Loop Starts here.
    //Here we check wheather checked data available or not.
	if(!empty($_POST['update'])){
        foreach($_REQUEST["update"] as $updatekey=>$value){//------loop for checked data
             $id = $_REQUEST['update'][$updatekey];
             $month = mysqli_real_escape_string($con, $_POST['month']);
             $organisation = mysqli_real_escape_string($con, $_POST['org_id']);
             $location = mysqli_real_escape_string($con, $_POST['loc_id']);
             $ddoc_id = mysqli_real_escape_string($con, $_POST['deduction_id']);
             $amount = $_REQUEST['req'][$updatekey];
        
     
              $chkid = mysqli_query($con, "SELECT y.`id` from `hr_monthly_deduction` x, `hr_monthly_deduction_list` y WHERE x.`uniqueid`=y.`uniqueid` AND y.`emp_srvc_reg_id` = '$id' AND x.`month` = '$month' AND x.`org_id` = '$organisation' AND x.`loc_id` = '$location' AND x.`deduction_id` = '$ddoc_id'");
              $chkidrs = mysqli_fetch_object($chkid);
                if (mysqli_num_rows($chkid) > 0) {//----------if the checked id exist in hr_monthly_deduction table.
                    $update_on = date('Y-m-d H:i:s');
                    $update_prsn = $_SESSION['ERP_SESS_ID'];
        
                    $update_row = mysqli_query($con, "UPDATE `hr_monthly_deduction_list` SET `amount`='$amount', `update_on` = '$update_on', `update_prsn` = '$update_prsn' WHERE emp_srvc_reg_id = '$id' AND id= '$chkidrs->id'");
         
                    }
                // if checked id's are not exist in hr_monthly_deduction_list table then enter as new data.
                else {
                    $srvc_reg_id = $_REQUEST['update'][$updatekey];
                    $dept_id1 = mysqli_real_escape_string($con, $_POST['dept_id']);
       
                    $loc_id1 = mysqli_real_escape_string($con, $_POST['loc_id']);
                    $loc_type1 = $_POST['loc_type'][$updatekey];
                    $org_id1 = mysqli_real_escape_string($con, $_POST['org_id']);
                    $ddoc_type1 = mysqli_real_escape_string($con, $_POST['deduction_id']);
                    $my_details = mysqli_real_escape_string($con, $_POST['month']);
                    $amount1 = $_REQUEST['req'][$updatekey];
                    $created_on = date('Y-m-d H:i:s');
                    $rchk_amount = '';
                    $raise_prsn = $_SESSION['ERP_SESS_ID'];
    
                    $unique_id = $ddoc_type1.'-'.$my_details.'-'.$org_id1.'-'.$loc_id1;
     
                    $update_on = '';
                    $update_prsn = '';
                    $rchk_prsn = '';
                    $rchk_req_time = '';
                    $rchk_msg = '';
                    $appr_time = '';
                    $appr_prsn = '';
                    $appr_msg = '';
                    $rchked_prsn = '';
                    $rchked_time = '';
                    $appr_amount = '';
         
                       $addrow=mysqli_query($con,"INSERT INTO `hr_monthly_deduction_list` (`uniqueid`,`emp_srvc_reg_id`, `dept_id`,  `amount`,`rchk_amount`,`verified_amount`, `created_on`,`update_on`,`update_prsn`,`status`) VALUES('$unique_id','$srvc_reg_id','$dept_id1','$amount1', '0', '0','$created_on', '','','1')");
		 
                     }
     
              }
                    //------------------------------------------Loop Ends Here
 
    $uncheck=$_REQUEST['update'];
    $loc_id2 = $_POST['loc_id'];
     
        
     $org_id2 = $_POST['org_id'];
     $ddoc_type2 = $_POST['deduction_id'];
     $month2 = $_POST['month'];
	//---------------Fetching ids.
        $query=mysqli_query($con,"SELECT y.id, y.emp_srvc_reg_id FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` y WHERE x.`uniqueid`=y.`uniqueid` AND x.`org_id`= '$org_id2' AND x.`month` = '$month2' AND x.`loc_id` = '$loc_id2' AND x.`deduction_id` = '$ddoc_type2' AND y.`emp_srvc_reg_id` NOT IN(".implode(',',array_map('intval',$uncheck)).")");
        //echo "SELECT y.id, y.emp_srvc_reg_id FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` y WHERE x.`uniqueid`=y.`uniqueid` AND x.`org_id`= '$org_id2' AND x.`month` = '$month2' AND x.`loc_id` = '$loc_id2' AND x.`deduction_id` = '$ddoc_type2' AND y.`emp_srvc_reg_id` NOT IN(".implode(',',array_map('intval',$uncheck)).")";
        //echo mysqli_error($con);
        while($ro=mysqli_fetch_array($query)){
            $id3=$ro['id'];
            // echo $id3;
            $delete_row = mysqli_query ($con, "Delete FROM `hr_monthly_deduction_list` WHERE `id` = '$id3'   ");
            
              }
        //header("Location:mng_deduction_statement.php"); 
        if($_POST['flw_id'] == 'papp')
         { echo "<script>window.location.href='../approvals/pendingapprovals.php';</script>";
         }
        else{
    
           echo "<script>window.location.href='mng_deduction_statement.php';</script>";
            }
    }
    //If checked data is not there then pass the message.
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
         
        $updatescndtbl = mysqli_query($con,"UPDATE `hr_monthly_deduction_apvl` SET fst_stg_status='2' WHERE uniqueid='$unique_id' ORDER BY uniqueid DESC LIMIT 1");

           
        
        
 foreach($_REQUEST["update"] as $verifykey=>$value){//------loop for checked data
  $v_id=$_REQUEST['update'][$verifykey];
     //echo $v_id;
    
     $vamount = $_REQUEST['amount'][$verifykey];
   
     $rchked_time = date('Y-m-d H:i:s');
      
    $appr_status = 4; 
     
     $rchked_prsn = $_SESSION['ERP_SESS_ID'];
   //$unique_id = $vddoc_id.'-'.$vmonth.'-'.$vorg.'-'.$vloc;
   
  $vrfy_ddoc=mysqli_query($con,"UPDATE `hr_monthly_deduction_list` SET `verified_amount`='$vamount' WHERE `uniqueid`='$unique_id' AND emp_srvc_reg_id= '$v_id'");
     

 }
 //------------------------------------------Loop Ends Here
 
 $uncheck=$_REQUEST['update'];
	
    
	//---------------Fetching ids.
 $query="SELECT y.id, y.emp_srvc_reg_id FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` y WHERE x.`uniqueid`=y.`uniqueid` AND x.`org_id`= '$vorg' AND x.`month` = '$vmonth' AND x.`loc_id` = '$vloc' AND x.`deduction_id` = '$vddoc_id' AND y.`emp_srvc_reg_id` NOT IN(".implode(',',array_map('intval',$uncheck)).")";
       // echo "SELECT y.id, y.emp_srvc_reg_id FROM `hr_monthly_deduction` x, `hr_monthly_deduction_list` y WHERE x.`uniqueid`=y.`uniqueid` AND x.`org_id`= '$vorg' AND x.`month` = '$vmonth' AND x.`loc_id` = '$vloc' AND x.`deduction_id` = '$vddoc_id' AND y.`emp_srvc_reg_id` NOT IN(".implode(',',array_map('intval',$uncheck)).")";
        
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


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Monthly Deduction Details: Suryam Group</title>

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
        <![endif]-->ca
		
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
                       <h4 class="page-header">Monthly Deduction Details</h4>
						
                        <span style="float:right;">
                           <a onClick="javascript:history.go(-1)" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                        </span>
                    </div>
                    <!-- /.col-lg-12 -->
                 </div>
                 <div class="col-lg-12">
                    <?php if(isset($echomsg)) { echo "<i style=color:#33D15B;><b>".$echomsg."</b></i>"; } ?>
                </div>
                <?php                      
                //--------------------------------------------------------------Query for fetching status.
                
                $month = $_GET['month'];
                            $org = $_GET['org'];
                            $loc = $_GET['loc'];
                            $ddoc_type = $_GET['ddoc_type'];
                $status_details = mysqli_query($con , "SELECT x.approval_status, y.status FROM `hr_monthly_deduction` x, `hr_mstr_deductions` y WHERE x.deduction_id = y.id AND x.month = '$month' AND x.org_id = '$org' AND x.loc_id = '$loc' AND x.deduction_id = '$ddoc_type' ");
               // echo "SELECT x.approval_status, y.status FROM `hr_monthly_deduction` x, `hr_mstr_deductions` y WHERE x.deduction_id = y.id AND x.month = '$month' AND x.org_id = '$org' AND x.loc_id = '$loc' AND x.deduction_id = '$ddoc_type'";
                
                $result = mysqli_fetch_object($status_details);
                //--------------------------------------------------------------Condition for fetching data for update.
                if($result->approval_status == '0' && $result->status == '1' ){
               
					 ?>

                <!-- /.row -->
                <div class="row" style="margin-top:10px; ">
                <!-- Body Starts Here -->   
                <form action="actionpg_monthly_deduction.php" method="post" >
		              <div class="panel panel-default ">
                        <table class="table table-striped table responsive " >
                            
							<tr>
                            <th> <input type="checkbox" id="select-all"> &nbsp;All</th>
                            <th>#1</th>
							<th>Employee Name</th>
							<th>Organisation</th>
							<th>Location</th>
							<th>Department</th>
							<th>Deduction Type</th>
				            <th>Amount</th>
                            </tr>
							
					<?php 
					$month1 = $_GET['month'];
                            $org1 = $_GET['org'];
                            $loc1 = $_GET['loc'];
                            $ddoc_type1 = $_GET['ddoc_type'];
					
					
                     $all_rec = mysqli_query($con,"SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation, l.fullname as name FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k,mstr_emp l WHERE  x.ref_id = 0 AND x.emp_name = l.id AND l.status <> '2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$org' AND x.location_id = '$loc' UNION (SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation, l.fullname as name FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k,mstr_emp l WHERE x.ref_id <> 0 AND l.mstr_ref_id = x.ref_id AND l.status <> '2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$org' AND x.location_id = '$loc') ORDER BY name ASC");
              
                      $i='1';
  while($allrec_fetch=mysqli_fetch_object($all_rec))
  {
					
      $id1 = $allrec_fetch->id;
      
      $mddct_rec = mysqli_query($con,"SELECT x.`id`, z.`emp_srvc_reg_id`, z.`amount`, x.`deduction_id`, y.`deduction_type` FROM `hr_monthly_deduction` x, `hr_mstr_deductions` y, `hr_monthly_deduction_list` z,`hr_monthly_deduction_apvl` k WHERE x.uniqueid=z.uniqueid AND x.uniqueid=k.uniqueid AND x.`deduction_id` = y.`id` AND z.`emp_srvc_reg_id` = '$id1' AND x.`org_id` = '$org1' AND x.`loc_id` = '$loc1' AND x.`deduction_id` = '$ddoc_type1' AND x.`month` = '$month1'");
      //echo "Select x.`id`, z.`emp_srvc_reg_id`, z.`amount`, x.`deduction_id`, y.`deduction_type` FROM `hr_monthly_deduction` x, `hr_mstr_deductions` y, `hr_monthly_deduction_list` z,`hr_monthly_deduction_apvl` k WHERE x.uniqueid=z.uniqueid AND x.uniqueid=k.uniqueid AND x.`deduction_id` = y.`id` AND z.`emp_srvc_reg_id` = '$id1' AND x.`org_id` = '$org1' AND x.`loc_id` = '$loc1' AND x.`deduction_id` = '$ddoc_type1' AND x.`month` = '$month1'";
      $mddctrec_fetch=mysqli_fetch_object($mddct_rec);
                       if (mysqli_num_rows($mddct_rec) > 0) {
					?>
							
						<tr>
                            <td><input type="hidden" name="month" class="form-check-input" value="<?php echo $_GET['month'];?>">
								<input type="hidden" name="org_id" class="form-check-input" value="<?php echo $_GET['org'];?>">
                                <input type="hidden" name="loc_id" class="form-check-input" value="<?php echo $_GET['loc'];?>">
								<input type="hidden" name="deduction_id" class="form-check-input" value="<?php echo $_GET['ddoc_type'];?>">
                                <input type="hidden" name="loc_type[<?php echo $mddctrec_fetch->emp_srvc_reg_id; ?>]" class="form-check-input" value="<?php echo $allrec_fetch->loc_type;  ?>">
								<input type="hidden" name="dept_id" class="form-check-input" value="<?php echo $allrec_fetch->department_id;  ?>">
								<input type="checkbox" name="update[<?php echo $mddctrec_fetch->emp_srvc_reg_id; ?>]" class="form-check-input" value="<?php echo $mddctrec_fetch->emp_srvc_reg_id; ?>" checked>
											
											</td>
                            
                            <td><?php echo $i; ?></td> 
							<td><?php 
                         
                    $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$mddctrec_fetch->emp_srvc_reg_id'");
                              $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);                      
                        if($ftchnmres1->ref_id != 0){
            echo $ftchnmres1->emp_name; 
            } else{
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              echo $ftchnmres->fullname;
            }
                                           
                                                    ?></td> 
							<td><?php echo $allrec_fetch->organisation;  ?></td>
							<td><?php echo $allrec_fetch->lname;  ?></td>
							<td><?php echo $allrec_fetch->dept_name;  ?></td>
                            <td><?php echo $mddctrec_fetch->deduction_type;  ?></td>
                                <td><input type="text" name="req[<?php echo $mddctrec_fetch->emp_srvc_reg_id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  class="form-check-input" value="<?php echo $mddctrec_fetch->amount; ?>" style="width:150px;"></td>
                            
                            </tr>
							
						
				
                   <?php }
      else{?>
          
          <tr>
                            <td><input type="hidden" name="month" class="form-check-input" value="<?php echo $_GET['month'];?>">
								<input type="hidden" name="org_id" class="form-check-input" value="<?php echo $_GET['org'];?>">
                                <input type="hidden" name="loc_id" class="form-check-input" value="<?php echo $_GET['loc'];?>">
								<input type="hidden" name="deduction_id" class="form-check-input" value="<?php echo $_GET['ddoc_type'];?>">
                                 <input type="hidden" name="loc_type[<?php echo $allrec_fetch->id; ?>]" class="form-check-input" value="<?php echo $allrec_fetch->loc_type;  ?>">
								<input type="hidden" name="dept_id" class="form-check-input" value="<?php echo $allrec_fetch->department_id;  ?>">
								<input type="checkbox" name="update[<?php echo $allrec_fetch->id; ?>]" class="form-check-input " value="<?php echo $allrec_fetch->id; ?>" >
											
											</td>
                            <td><?php echo $i;?></td> 
							<td><?php 
                         
                         $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$allrec_fetch->id'");
                              $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);                      
                        if($ftchnmres1->ref_id != 0){
            echo $ftchnmres1->emp_name; 
            } else{
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              echo $ftchnmres->fullname;
            }
                                           
                                                    ?></td> 
							<td><?php echo $allrec_fetch->organisation;  ?></td>
							<td><?php echo $allrec_fetch->lname;  ?></td>
							<td><?php echo $allrec_fetch->dept_name;  ?></td>
							<td><?php 
           
           $ddoctyp_name = mysqli_query($con,"Select y.`deduction_type` FROM `hr_monthly_deduction` x, `hr_mstr_deductions` y WHERE x.`deduction_id` = y.`id` AND deduction_id = '$ddoc_type1'  ");
      $ddoctypname_fetch=mysqli_fetch_object($ddoctyp_name);
                                echo $ddoctypname_fetch->deduction_type; ?></td>
              <td><input type="text" name="req[<?php echo $allrec_fetch->id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"   class="form-check-input " style="width:150px;"></td></tr>
                            
          
          
      <?php }
      $i++;} ?>
                            
                </table>
            
                        <span>
                           <input type="hidden" name="flw_id" value="<?php if(isset($_GET['flw_id'])){ echo $_GET['flw_id'];}else{echo '';}?>">
                            <input type="submit" name="updateddoction" value="UPDATE"  class="btn btn-success btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-top:15px;height:30px;width:70px;" >
                        </span>
                        
                     </div>
                </form>
				 <!-- //Body Ends Here -->    	
                </div><!--Table body-->
                <?php } 
               //---------------------------------------------------------Condition for fetching appr_status for verify the rechk request.
                else if($result->approval_status == '3' && $result->status == '1'){
                ?>
                <div class="row" style="margin-top:10px;">
                <!-- Body Starts Here -->   
                    <div class="panel panel-default">
                        <form action="actionpg_monthly_deduction.php" method="post">
						    <table class="table table-striped table responsive">
                            
							<tr>
                            <th> <input type="checkbox" id="select-all"> &nbsp;All</th>
                            <th>2#</th>
							<th>Employee Name</th>
							<th>Organisation</th>
							<th>Location</th>
							<th>Department</th>
							<th>Deduction Type</th>
				            <th>Amount</th>
                            <th>Recheck Amount</th></tr>
							
					<?php 
					        $month = $_GET['month'];
                            $org = $_GET['org'];
                            $loc = $_GET['loc'];
                            $ddoc_type = $_GET['ddoc_type'];
					
					
                      $rchkdetails = mysqli_query($con,"SELECT x.`id`, x.`ref_id`, x.`department_id`,x.`location_id`, x.`emp_name`, x.`org_nm`, y.`dept_name`, z.`lname`, z.`loc_type`, k.`organisation`, l.fullname AS name FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k,mstr_emp l WHERE  x.ref_id = 0 AND x.emp_name = l.id AND l.status <> '2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$org' AND x.location_id = '$loc' UNION (SELECT x.id, x.ref_id, x.department_id,x.location_id, x.emp_name, x.org_nm, y.dept_name, z.lname, z.loc_type, k.organisation, l.fullname AS name FROM hr_employee_service_register x, hr_department y, hr_location z, prj_organisation k,mstr_emp l WHERE x.ref_id <> 0 AND l.mstr_ref_id = x.ref_id AND l.status<>'2' AND x.department_id = y.id AND x.location_id = z.id AND x.org_nm = k.id AND x.org_nm = '$org' AND x.location_id = '$loc') ORDER BY name ASC");
                   /* echo "SELECT distinct x.`id`, z.`emp_srvc_reg_id`, z.`amount`,z.`rchk_amount`, x.`deduction_id`, y.`deduction_type`, x.`org_id`, x.loc_id, z.dept_id, o.organisation, p.lname ,q.dept_name ,z.rchk_amount FROM `hr_monthly_deduction` x, `hr_mstr_deductions` y, `hr_monthly_deduction_list` z,`hr_monthly_deduction_apvl` k, prj_organisation o, hr_location p,hr_department q WHERE x.uniqueid=z.uniqueid AND x.uniqueid=k.uniqueid AND x.`deduction_id` = y.`id` AND x.`org_id` = '$org' AND x.`loc_id` = '$loc' AND x.`deduction_id` = '$ddoc_type' AND x.`month` = '$month' AND x.org_id=o.id AND x.loc_id=p.id AND z.dept_id=q.id AND x.approval_status='3'";*/
                   // echo "SELECT x.`id`, z.`emp_srvc_reg_id`, z.`amount`, x.`deduction_id`, y.`deduction_type`, x.`org_id`, x.loc_id, z.dept_id, o.organisation, p.lname ,q.dept_name ,z.rchk_amount FROM `hr_monthly_deduction` x, `hr_mstr_deductions` y, `hr_monthly_deduction_list` z,`hr_monthly_deduction_apvl` k, prj_organisation o, hr_location p,hr_department q WHERE x.uniqueid=z.uniqueid AND x.uniqueid=k.uniqueid AND x.`deduction_id` = y.`id` AND x.`org_id` = '$org' AND x.`loc_id` = '$loc' AND x.`deduction_id` = '$ddoc_type' AND x.`month` = '$month' AND x.org_id=o.id AND x.loc_id=p.id AND z.dept_id=q.id AND x.approval_status='3'";
                   
                      $i=1;
                          
                
                     while($fetchrchkdetails = mysqli_fetch_object($rchkdetails)){
                         $emp_srvc_id = $fetchrchkdetails->id;
      
                          $mddct_recf = mysqli_query($con,"SELECT distinct x.`id`, z.`emp_srvc_reg_id`, z.`amount`,z.`rchk_amount`, x.`deduction_id`, y.`deduction_type`, x.`org_id`, x.loc_id, z.dept_id, o.organisation, p.lname ,q.dept_name ,z.rchk_amount FROM `hr_monthly_deduction` x, `hr_mstr_deductions` y, `hr_monthly_deduction_list` z,`hr_monthly_deduction_apvl` k, prj_organisation o, hr_location p,hr_department q WHERE x.uniqueid=z.uniqueid AND x.uniqueid=k.uniqueid AND x.`deduction_id` = y.`id` AND z.`emp_srvc_reg_id` = '$emp_srvc_id' AND x.`org_id` = '$org' AND x.`loc_id` = '$loc' AND x.`deduction_id` = '$ddoc_type' AND x.`month` = '$month' AND x.org_id=o.id AND x.loc_id=p.id AND z.dept_id=q.id AND x.approval_status='3'");
                        
                        
                         $mddct_recfrs = mysqli_fetch_object($mddct_recf);
                         if (mysqli_num_rows($mddct_recf) > 0) {//CHECKING ID EXIST OR NOT
					?>
							
						<tr>
                            <td><input type="hidden" name="month" class="form-check-input" value="<?php echo $_GET['month'];?>">
								<input type="hidden" name="org_id" class="form-check-input" value="<?php echo $_GET['org'];?>">
                                <input type="hidden" name="loc_id" class="form-check-input" value="<?php echo $_GET['loc'];?>">
								<input type="hidden" name="deduction_id" class="form-check-input" value="<?php echo $_GET['ddoc_type'];?>">
								<input type="checkbox" name="update[<?php echo $mddct_recfrs->emp_srvc_reg_id; ?>]" class="form-check-input" value="<?php echo $mddct_recfrs->emp_srvc_reg_id; ?>" checked style="pointer-events: none;">
											
											</td>
                            <!--serial no-->
                            <td><?php echo $i;?></td>
                            
                            <!--Name-->
							<td><?php 
                                   
                                    $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$mddct_recfrs->emp_srvc_reg_id'");
                                    $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);                      
                                    if($ftchnmres1->ref_id != 0){
                                      echo $ftchnmres1->emp_name; 
                                    } else{
                                         $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
                                         $ftchnmres = mysqli_fetch_object($ftchnmqry);
                                          echo $ftchnmres->fullname;
                                       }
                                           
                                       ?>
                            </td> 
                             
                            <!--Organisation Name-->
							<td><?php echo $fetchrchkdetails->organisation;  ?></td>
                            
                            <!--Location Name-->
							<td><?php echo $fetchrchkdetails->lname;  ?></td>
                            
							<!--Department Name-->
							<td><?php echo $fetchrchkdetails->dept_name;  ?></td>
                            
                            <!--Deduction Type-->
                            <td><?php echo $mddct_recfrs->deduction_type;  ?></td>
                              
                             <td><input type="text" name="amount[]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php echo $mddct_recfrs->amount;  ?>" class="form-control" style="width:150px;"></td>
							<td><input type="text" name="rchk_amount[]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php echo $mddct_recfrs->rchk_amount;  ?>" class="form-control" style="width:150px;" readonly></td>
                            
                            </tr>
							
						
				
                   <?php }
      else{?>
          
          <tr>
                            <td><input type="hidden" name="month" class="form-check-input" value="<?php echo $_GET['month'];?>">
								<input type="hidden" name="org_id" class="form-check-input" value="<?php echo $_GET['org'];?>">
                                <input type="hidden" name="loc_id" class="form-check-input" value="<?php echo $_GET['loc'];?>">
								<input type="hidden" name="deduction_id" class="form-check-input" value="<?php echo $_GET['ddoc_type'];?>">
                                 <input type="hidden" name="loc_type" class="form-check-input" value="<?php echo $fetchrchkdetails->loc_type;  ?>">
								<input type="hidden" name="dept_id" class="form-check-input" value="<?php echo $fetchrchkdetails->department_id;  ?>">
								<input type="checkbox" name="update[<?php echo $fetchrchkdetails->id; ?>]" class="form-check-input " value="<?php echo $fetchrchkdetails->id; ?>" >
											
							</td>
              
                             <!--Serial No-->
                            <td><?php echo $i;?></td> 
              
                            <!--Name-->
							<td><?php 
                         
                                 $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$emp_srvc_id'");
                                 $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);                      
                                 if($ftchnmres1->ref_id != 0){
                                    echo $ftchnmres1->emp_name; 
                                  } else{
                                     $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
                                     $ftchnmres = mysqli_fetch_object($ftchnmqry);
                                     echo $ftchnmres->fullname;
                                  }
                                           
                                                    ?>
                            </td> 
                            
                            <!--Organisation Name-->
                            <td><?php echo $fetchrchkdetails->organisation;  ?></td>
                            
                            <!--Location Name-->
                            <td><?php echo $fetchrchkdetails->lname;  ?></td>
              
                            <!--Department Name-->
                            <td><?php echo $fetchrchkdetails->dept_name;  ?></td>
              
                            <!--Deduction Type-->
                            <td><?php 
           
                                  $ddoctyp_name = mysqli_query($con,"SELECT y.`deduction_type` FROM `hr_monthly_deduction` x, `hr_mstr_deductions` y WHERE x.`deduction_id` = y.`id` AND deduction_id = '$ddoc_type'  ");
                                  $ddoctypname_fetch=mysqli_fetch_object($ddoctyp_name);
                                  echo $ddoctypname_fetch->deduction_type; ?>
                            </td>
							 
							<!--Amount-->
                            <td><input type="text" name="amount[]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  value="<?php echo $mddct_recfrs->amount;  ?>" class="form-control" style="width:150px;"></td>
              
                            <!--Recheck Amount-->
                            <td><input type="text" name="rchka[<?php echo $allrec_fetchf->id; ?>]" pattern="((\d+)((\.\d{1,2})?))$" title="please enter decimal and number value only"  class="form-control" style="width:150px;">
                            </td></tr>
							
          
          
      <?php }
      $i++;} ?>
                 </table>
                            <span>
                              <input type="hidden" name="flw_id" value="<?php if(isset($_GET['flw_id'])){ echo $_GET['flw_id'];}else{echo '';}?>">
                              <input type="submit" name="verifyddoction" value="VERIFY"  class="btn btn-success btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-top:15px;height:30px;width:70px;" >
                            </span>
                        </form>
                    </div>
				
				 <!-- //Body Ends Here -->    	
                </div><!--Table body-->
                <?php } 
                //--------------------------------------------------------------Condition for fetching appr_status
                else if($result->approval_status == '2' && $result->status == '1'){
                ?>
                <div class="row" style="margin-top:10px;">
                <!-- Body Starts Here -->   
                 <form action="actionpg_monthly_deduction.php" >
					<div class="panel panel-default">
						<table class="table table-striped table responsive">
                            
							<tr>
                           
                                
                            <th>#3</th>
							<th>Employee Name</th>
							<th>Organisation</th>
							<th>Location</th>
							<th>Department</th>
							<th>Deduction Type</th>
								<th>Verified Amount</th></tr>
							
					<?php 
					$month = $_GET['month'];
                            $org = $_GET['org'];
                            $loc = $_GET['loc'];
                            $ddoc_type = $_GET['ddoc_type'];
					
					
                      $verified_details = mysqli_query($con , "SELECT x.*, y.lname, z.organisation, k.dept_name, l.deduction_type FROM `hr_monthly_deduction` x,`hr_location` y, `prj_organisation` z ,`hr_department` k ,`hr_mstr_deductions` l WHERE x.loc_id = y.id AND x.org_id = z.id AND x.dept_id = k.id AND x.deduction_id = l.id AND x.month = '$month' AND x.org_id = '$org' AND x.loc_id = '$loc' AND x.deduction_id = '$ddoc_type' ORDER BY x.id DESC");

                      $i=1;
                          
                
                     while($ftchvrfydetails = mysqli_fetch_object($verified_details)){
					?>
							
						<tr>
                           
                            <td><?php echo $i;?></td> 
							<td><?php 
                         
                         $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$ftchvrfydetails->emp_srvc_reg_id'");
                              $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);                      
                        if($ftchnmres1->ref_id != 0){
            echo $ftchnmres1->emp_name; 
            } else{
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              echo $ftchnmres->fullname;
            }
                                           
                                                    ?></td> 
							<td><?php echo $ftchvrfydetails->organisation;  ?></td>
							<td><?php echo $ftchvrfydetails->lname;  ?></td>
							<td><?php echo $ftchvrfydetails->dept_name;  ?></td>
							<td><?php echo $ftchvrfydetails->deduction_type;  ?></td>
							<td><?php echo $ftchvrfydetails->verified_amount;  ?></td>
							
						
				
                   <?php $i++;} ?>
                 </table>
                     </div></form>
				
				 <!-- //Body Ends Here -->    	
                </div><!--Table body-->
                <?php } 
                //--------------------------------------------------------------Condition for fetching appr_status
                else if($result->status == '0'){
                ?>
                <div class="panel panel-default">
                    <div class="panel-body">
                <!-- /.row -->
                <div class="row" style="margin-top:10px;">
                <!-- Body Starts Here -->   
                
					
    
						<table class="table table-striped table responsive">
                            
							<tr>
                            
                            <th>#4</th>
							<th>Employee Name</th>
							<th>Organisation</th>
							<th>Location</th>
							<th>Department</th>
							<th>Deduction Type</th>
								<th>Amount</th></tr>
							
					<?php 
					$month = $_GET['month'];
                            $org = $_GET['org'];
                            $loc = $_GET['loc'];
                            $ddoc_type = $_GET['ddoc_type'];
					
					
                      $emidetails = mysqli_query($con , "SELECT x.*, y.lname, z.organisation, k.dept_name, l.deduction_type FROM `hr_monthly_deduction` x,`hr_location` y, `prj_organisation` z ,`hr_department` k ,`hr_mstr_deductions` l WHERE x.loc_id = y.id AND x.org_id = z.id AND x.dept_id = k.id AND x.deduction_id = l.id AND x.month = '$month' AND x.org_id = '$org' AND x.loc_id = '$loc' AND x.deduction_id = '$ddoc_type' ORDER BY x.id DESC");

                      $i=1;
                          
                
                     while($fetchemidetails = mysqli_fetch_object($emidetails)){
					?>
							
						<tr>
                            
                            <td><?php echo $i;?></td> 
							<td><?php 
                         
                         $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetchemidetails->emp_srvc_reg_id'");
                              $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);                      
                        if($ftchnmres1->ref_id != 0){
            echo $ftchnmres1->emp_name; 
            } else{
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              echo $ftchnmres->fullname;
            }
                                           
                                                    ?></td> 
							<td><?php echo $fetchemidetails->organisation;  ?></td>
							<td><?php echo $fetchemidetails->lname;  ?></td>
							<td><?php echo $fetchemidetails->dept_name;  ?></td>
							<td><?php echo $fetchemidetails->deduction_type;  ?></td>
							<td><?php echo $fetchemidetails->amount;  ?></td>
							
						
				
                   <?php $i++;} ?>
                 </table>
                        </div></div>
				
				 <!-- //Body Ends Here -->    	
                </div><!--Table body-->
                <?php } 
                //--------------------------------------------------------------Condition for fetching appr_status
                else{
                ?>
                <div class="row" style="margin-top:10px;">
                <!-- Body Starts Here -->   
                
					<div class="panel panel-default">
    
						<table class="table table-striped table responsive">
                            
							<tr>
                            
                            <th>#5</th>
							<th>Employee Name</th>
							<th>Organisation</th>
							<th>Location</th>
							<th>Department</th>
							<th>Deduction Type</th>
								<th>Amount</th></tr>
							
					<?php 
					$month = $_GET['month'];
                            $org = $_GET['org'];
                            $loc = $_GET['loc'];
                            $ddoc_type = $_GET['ddoc_type'];
					
					
                      $emidetails = mysqli_query($con , "SELECT x.*, y.lname, z.organisation, k.dept_name, l.deduction_type FROM `hr_monthly_deduction` x,`hr_location` y, `prj_organisation` z ,`hr_department` k ,`hr_mstr_deductions` l WHERE x.loc_id = y.id AND x.org_id = z.id AND x.dept_id = k.id AND x.deduction_id = l.id AND x.month = '$month' AND x.org_id = '$org' AND x.loc_id = '$loc' AND x.deduction_id = '$ddoc_type' ORDER BY x.id DESC");

                      $i=1;
                          
                
                     while($fetchemidetails = mysqli_fetch_object($emidetails)){
					?>
							
						<tr>
                            
                            <td><?php echo $i;?></td> 
							<td><?php 
                         
                         $ftchnmqry1 = mysqli_query($con, "SELECT ref_id, emp_name FROM hr_employee_service_register WHERE id='$fetchemidetails->emp_srvc_reg_id'");
                              $ftchnmres1 = mysqli_fetch_object($ftchnmqry1);                      
                        if($ftchnmres1->ref_id != 0){
            echo $ftchnmres1->emp_name; 
            } else{
              $ftchnmqry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id='$ftchnmres1->emp_name'");
              $ftchnmres = mysqli_fetch_object($ftchnmqry);
              echo $ftchnmres->fullname;
            }
                                           
                                                    ?></td> 
							<td><?php echo $fetchemidetails->organisation;  ?></td>
							<td><?php echo $fetchemidetails->lname;  ?></td>
							<td><?php echo $fetchemidetails->dept_name;  ?></td>
							<td><?php echo $fetchemidetails->deduction_type;  ?></td>
							<td><?php echo $fetchemidetails->amount;  ?></td>
							
						
				
                   <?php $i++;} ?>
                 </table>
                    </div>
				
				 <!-- //Body Ends Here -->    	
                </div><!--Table body-->
                <?php } 
                ?>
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
