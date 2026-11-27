<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>

<?php 
if(isset($_POST['assigndept'])){
//echo "welcome";
if(isset($_GET['assignid'])){
$assgnid= $_GET['assignid'];
}
if(isset($_GET['type'])){
$typ= $_GET['type'];
}
//$grade = mysqli_real_escape_string($con , $_POST['grade']);
$dept_id = mysqli_real_escape_string($con, $_POST['dept']);
$designtion = mysqli_real_escape_string($con, $_POST['designtion']); 
$dept_head = $_POST['dept_head'];
$location = $_POST['location'];
$frm_org = $_POST['orgid'];
//$ctc = mysqli_real_escape_string($con, $_POST['ctc']);
//$conso = $_POST['consolidated'];
//$pf_applicability = $_POST['pf'];
//$esi_applicability = $_POST['esi'];
$transfer_last_status_hr = 'Pending';
$transfer_hr_apprv_rjctn_dt = '' ;
$transfer_final_status = 'Pending';
$transfer_last_updt_dt = date("Y-m-d");
$transfer_hr_apprv_rjctn_msg = '';
$frm_dt = $_POST['frmdt'];

//$transfer_last_status_sadmin = 'Pending';
$transfer_sadmin_apprv_rjctn_dt = '';
$transfer_sadmin_apprv_rjctn_msg = '';
$transfer_last_status_sadmin = 'Not Raised';

//to fetch vertical head accoring to changed department...start
$gt_vhead = mysqli_query($con,"SELECT `vertical_head` FROM `hr_department` WHERE `id`='$dept_id'");
$gt_vhead_ftch = mysqli_fetch_object($gt_vhead);
$gt_vhead_result = $gt_vhead_ftch->vertical_head;
//to fetch vertical head accoring to changed department...end
if($typ == 'new'){
$upsql = mysqli_query($con, "UPDATE `hr_employee_service_register_demo_transfer` SET `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `transfer_last_status_hr` = '$transfer_last_status_hr', `transfer_last_updt_dt`='$transfer_last_updt_dt', `transfer_frm_dt`='$frm_dt', `transfer_final_status`='$transfer_final_status', `transfer_last_status_sadmin`='$transfer_last_status_sadmin', `transfer_hr_apprv_rjctn_msg`='$transfer_hr_apprv_rjctn_msg', `transfer_sadmin_apprv_rjctn_dt`='$transfer_sadmin_apprv_rjctn_dt', `transfer_sadmin_apprv_rjctn_msg`='$transfer_sadmin_apprv_rjctn_msg', `vert_head`='$gt_vhead_result', `transfer_hr_apprv_rjctn_dt`='$transfer_hr_apprv_rjctn_dt', `org_nm`='$frm_org' WHERE `ref_id`=".$assgnid);
if($upsql){
$upsql21= mysqli_query($con, "UPDATE `hr_employee_service_register` SET `transfer_last_updt_dt`='$transfer_last_updt_dt' WHERE `ref_id`=".$assgnid);	
}
}
else if($typ == 'old'){
$upsql = mysqli_query($con, "UPDATE `hr_employee_service_register_demo_transfer` SET `department_id`= '$dept_id', `position`='$designtion', `dept_head`='$dept_head', `location_id`='$location', `transfer_last_status_hr` = '$transfer_last_status_hr', `transfer_last_updt_dt`='$transfer_last_updt_dt', `transfer_frm_dt`='$frm_dt', `transfer_final_status`='$transfer_final_status', `transfer_last_status_sadmin`='$transfer_last_status_sadmin', `transfer_hr_apprv_rjctn_msg`='$transfer_hr_apprv_rjctn_msg', `transfer_sadmin_apprv_rjctn_dt`='$transfer_sadmin_apprv_rjctn_dt', `transfer_sadmin_apprv_rjctn_msg`='$transfer_sadmin_apprv_rjctn_msg', `vert_head`='$gt_vhead_result', `transfer_hr_apprv_rjctn_dt`='$transfer_hr_apprv_rjctn_dt', `org_nm`='$frm_org' WHERE `emp_name`=".$assgnid);	
if($upsql){
$upsql21 = mysqli_query($con, "UPDATE `hr_employee_service_register` SET `transfer_last_updt_dt`='$transfer_last_updt_dt' WHERE `emp_name`=".$assgnid);	
}
}
  if($upsql){
	  
	  $msg ="Transfer Data Saved Successfully";
	  
    }

}


?>

<?php
if(isset($_GET['assignid'])){

$assnid = $_GET['assignid'];
$typ11= $_GET['type'];
if($typ11 == 'new'){
$qry = mysqli_query($con, "SELECT x.*, z.`lname`, d.`dept_name`, f.fullname, o.organisation FROM `hr_employee_service_register` x, `hr_location` z, `hr_department` d, prj_organisation o, `mstr_emp` f WHERE x.`location_id` = z.`id` AND x.`department_id` = d.`id` AND x.`dept_head`=f.`id` AND x.`org_nm`=o.`id` AND x.`ref_id` = '$assnid'");
}
else if($typ11 == 'old'){
$qry = mysqli_query($con, "SELECT x.*, z.`lname`, d.`dept_name`, f.fullname, o.organisation FROM `hr_employee_service_register` x, `hr_location` z, `hr_department` d, prj_organisation o, `mstr_emp` f WHERE x.`location_id` = z.`id` AND x.`department_id` = d.`id` AND x.`dept_head`=f.`id` AND x.`org_nm`=o.`id` AND x.`emp_name` = '$assnid'");	
}
$result = mysqli_fetch_object($qry);
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Salary & Department :"; } else { echo "Assign Salary & Department :" ;} ?> : Suryam Group</title>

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

        <!-- <script src="../js/bootstrap.min.js"></script> -->



        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->

    

        <link rel="shortcut icon" href="../images/favicon.png" />

        <!--Clock-->

        <script src="../js/clock.js" type="text/javascript"></script>

<!--//Clock-->
<script src="https://code.jquery.com/ui/1.11.0/jquery-ui.js"></script>
		<link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"/>  

<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>
  if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
</script>

<script>
$(document).ready(function(){
	$("#assigndept").click(function(){
		//alert("hiiii");
		var dept_nm =$("#dept").val();

        var designation = $("#designtion").val();
		
		var organisation = $("#orgid").val();
		
		var dept_head = $("#dept_head").val();
		
		var location = $("#location").val();
		
		var from_date = $("#frmdt").val();
		
	if (dept_nm == '') {

	$('#dept').css("border","1px solid #D3D3D3");

	$('#dept').css("border","2px solid #ec1313");

	alert("Enter Department Name");

	$('#dept').focus();

	return false;

	}	
	
	if (designation == '') {

	$('#dept').css("border","1px solid #D3D3D3");

    $('#designtion').css("border","2px solid #ec1313");

	alert("Enter Designation");

	$('#designtion').focus();

	return false;
    }
	
	if (organisation == ''){
	
    $('#dept,#designtion').css("border","1px solid #D3D3D3");

    $('#orgid').css("border","2px solid #ec1313");

	alert("Enter Organisation Name");

	$('#orgid').focus();

	return false;	
		
	}
	if (dept_head == ''){
	
    $('#dept,#designtion,#orgid').css("border","1px solid #D3D3D3");

    $('#dept_head').css("border","2px solid #ec1313");

	alert("Enter Department Head");

	$('#dept_head').focus();

	return false;	
		
	}
	
	if (location == ''){
	
    $('#dept,#designtion,#orgid,#dept_head').css("border","1px solid #D3D3D3");

    $('#location').css("border","2px solid #ec1313");

	alert("Enter Location");

	$('#location').focus();

	return false;	
		
	}
	
	if (from_date == ''){
	
    $('#dept,#designtion,#orgid,#dept_head,#location').css("border","1px solid #D3D3D3");

    $('#frmdt').css("border","2px solid #ec1313");

	alert("Enter Date from When to be Transferred");

	$('#frmdt').focus();

	return false;	
		
	}
	
	});	
});
</script>

 <script type="text/javascript">//search option in select box


   $(document).ready(function () {
      /*$("#grade").selectize({
          sortField: 'text'
      });*/
        $("#dept").selectize({
          sortField: 'text'
      });
	  /*$('#dept_head').selectize({
          sortField: 'text'
			});*/
	  $('#location').selectize({
          sortField: 'text'
			});		
  });


</script>
<script>

   $(function () {

    $('#datetimepicker3').datetimepicker({

      format:'YYYY-MM',
      
      widgetPositioning:{
        horizontal: 'auto',
        vertical: 'bottom'
       
    }
      

    });

  });

</script>

<script>
function myFunctionn() {
	var x = document.getElementById("dept").value;
	//var y = document.getElementById("emp_nm").value;
	//alert(x);
	$.ajax({
		
          url:"fetch_depthead_transfer.php",

          data:{dept:x},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;

            var info = str.split('*');

           

            document.getElementById("dept_head").value = info[0];

            //document.getElementById("repo_person").value = empinfo[1];

              //alert(str);

          }

        });
	
	}
 </script>
 </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>
			<?php 
			if($typ11 == 'new'){
				$a = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `mstr_ref_id`='$assnid'");
			} else if($typ11 == 'old'){
				$a = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$assnid'");
				
			}
			$a1 = mysqli_fetch_object($a);
			$a2 = $a1->fullname;
			?>
            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Transfer :"; } else { echo "Manage Transfer :" ;} ?></h4>
                        <h4 class="page-header">Employee Name : <i><?php echo $a2;?></i></h4>
					</div>
                    <!-- /.col-lg-12 -->
				    	
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:location.href="transfer_allrequest.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
				</span>					
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>Basic:</b></h5></legend>	
					
					  
					  <div class="col-lg-12">
						<!--<div class="col-lg-4">
							<div class="form-group">
							<label for="grade">Grade</label>
								<select name="grade" id="grade"  class="form-control" onchange="checkDatagrd();">

                                            <?php   

                                            /*if(isset($result->grade) !== ''){



                                               echo '<option value="'. $result->grade .'">'. $result->grade_name .'</option> ';?>
                                               <option value="">--Select--</option>

                                            <?php

                                                $grdqry = "SELECT * FROM hr_mstr_grade WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->grade_name .'</option> ';

                                                } ?>
                                     
                                            <?php } else {*/?>
											<option value="">--Select--</option>
											<?php

                                                /*$grdqry = "SELECT * FROM hr_mstr_grade WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->grade_name .'</option> ';

                                                } ?>	
											<?php }*/ ?>
									</select>
							</div>
						</div>-->
						<div class="col-lg-4">
							<div class="form-group">
								<label for="dept">Department</label>
									
								<select name="dept" id="dept"  class="form-control" onchange="myFunctionn()">

                                            <?php   

                                            if(isset($result->department_id) !== ''){



                                               echo '<option value="'. $result->department_id .'">'. $result->dept_name .'</option> ';?>
                                               <option value="">--Select--</option>

                                            <?php

                                                $grdqry = "SELECT * FROM hr_department WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->dept_name .'</option> ';

                                                } ?>
                                     
                                            <?php } else {?>
											<option value="">--Select--</option>
											<?php

                                                $grdqry = "SELECT * FROM hr_department WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->dept_name .'</option> ';

                                                } ?>	
											<?php } ?>
								</select>
							</div>
						</div>
						<div class="col-lg-4">
                            <div class="form-group">

                                <label for="designation">Designation</label>

                                <input type="text" name="designtion" id="designtion" class="form-control" value= "<?php if(isset($result->position) != ''){ echo $result->position;} ?>" readonly placeholder="Designation" autocomplete="off">


                            </div>
                        </div> 
						<div class="col-lg-4">
							<div class="form-group">
								<label for="organisation">From Organisation</label>
									
								<select name="orgid" id="orgid"  class="form-control">

                                            <?php   

                                            if(isset($result->org_nm) !== ''){



                                               echo '<option value="'. $result->org_nm .'">'. $result->organisation .'</option> ';?>
                                               <option value="">--Select--</option>

                                            <?php

                                                $grdqry = "SELECT * FROM prj_organisation WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->organisation .'</option> ';

                                                } ?>
                                     
                                            <?php } else {?>
											<option value="">--Select--</option>
											<?php

                                                $grdqry = "SELECT * FROM prj_organisation WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->organisation .'</option> ';

                                                } ?>	
											<?php } ?>
								</select>
							</div>
						</div>
					  </div>
					  
                      <div class="col-lg-12">
                          <div class="col-lg-4">
                                <div class="form-group">

                                <label for="depthead">Department Head</label>
									
								<select name="dept_head" id="dept_head"  class="form-control" readonly>

                                            <?php   

                                            if(isset($result->dept_head) !== ''){



                                               echo '<option value="'. $result->dept_head .'">'. $result->fullname .'</option> ';?>
                                               <option value="">--Select--</option>

                                            <?php

                                                $grdqry = "SELECT * FROM mstr_emp WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->fullname .'</option> ';

                                                } ?>
                                     
                                            <?php } else {?>
											<option value="">--Select--</option>
											<?php

                                                $grdqry = "SELECT * FROM hr_department WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->dept_name .'</option> ';

                                                } ?>	
											<?php } ?>
								</select>


                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">

                                    <label for="Location">Location </label>

                    				<select name="location" id="location"  class="form-control">

                                            <?php   

                                            if(isset($result->location_id) !== ''){



                                               echo '<option value="'. $result->location_id .'">'. $result->lname .'</option> ';?>
                                               <option value="">--Select--</option>

                                            <?php

                                                $grdqry = "SELECT * FROM hr_location WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->lname .'</option> ';

                                                } ?>
                                     
                                            <?php } else {?>
											<option value="">--Select--</option>
											<?php

                                                $grdqry = "SELECT * FROM hr_department WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->dept_name .'</option> ';

                                                } ?>	
											<?php } ?>
									</select>


                                </div>
								
                            </div> 
							<div class="col-lg-4">

                    			<div class="form-group">

                    				<label for="from_dt">From Date</label>

                    				<div class='input-group date' id='datetimepicker3'>

                                        <input type="text" name="frmdt" id="frmdt" class="form-control" placeholder="YYYY-MM" value= "<?php if(isset($result->transfer_frm_dt) != ''){ echo $result->transfer_frm_dt;} ?>" autocomplete="off">
										
										<span class="input-group-addon">

                                            <span class="glyphicon glyphicon-calendar"></span>

                                        </span>

                                    </div>
                    			</div>

                    		</div>
							<!--<div class="col-lg-4">

                    			<div class="form-group">

                    				<label for="consolidated">Consolidated</label>

                    				<select name="consolidated" id="consolidated"  class="form-control" onchange="myFunction()">

                                            <?php   

                                            /*if(isset($result->consolidated_or_not) != ''){

											   echo '<option value="'. $result->consolidated_or_not .'">'. $result->consolidated_or_not .'</option> ';?>
                                               <option value="">--Select--</option>
												<option value="Yes">Yes</option>
												<option value="No">No</option>
												
                                            <?php } else {*/?>
											 
									
											<option value="">--Select--</option>
											<option value="Yes">Yes</option>
												<option value="No">No</option>
                                            <?php //} ?>
									</select>  
                    			</div>

                    		</div>-->
					</div>
					
					<!--pf,esi applicability start-->
					
						<!--<div class="col-lg-4">

                    			<div class="form-group">

                    				<!--<label for="pf">PF Applicability</label>

                    				<input type="hidden" name="pf" id="pf" class="form-control"  value= "<?php if($result->pf == ''){ if($result->consolidated_or_not == 'Yes'){echo 'No';} else if($result->consolidated_or_not == 'No'){ echo 'Yes';} else { echo '';} } else { echo $result->pf; } ?>" placeholder="PF Applicability" autocomplete="off" readonly>

                    			</div>

                    	</div>
						<div class="col-lg-4">

                    			<div class="form-group">

                    				<!--<label for="esi">ESI Applicability</label>
									
									<?php 
									
									  /*$qry = "SELECT * FROM `hr_mstr_sal_component` WHERE `grade` = '$result->grade_name'";
									  $exec_qry = mysqli_query($con, $qry);
									  $ftch = mysqli_fetch_object($exec_qry);
									   
									  $qrydta31 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI APPLICABLE UPTO'";
									  $qry_exc31 = mysqli_query($con, $qrydta31);
									  $fetch31 = mysqli_fetch_object($qry_exc31);
									  $amount_fr_esi = $fetch31->value;
									  
									  $qrydta = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYEE'";
									  $qry_exc = mysqli_query($con, $qrydta);
									  $fetch = mysqli_fetch_object($qry_exc);
									  $a = $fetch->value;
									  $b = $ftch->basic;
									  $c = round($b*($a/100), 2);
									  
									  
									  $qrydta1 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYER EPS'";
									  $qry_exc1 = mysqli_query($con, $qrydta1);
									  $fetch1 = mysqli_fetch_object($qry_exc1); 
									  $a1 = $fetch1->value;
									  $b1 = $ftch->basic;
									  $c1 = round($b1*($a1/100), 2);
									  
									  
									  $qrydta2 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'EPF EMPLOYER EPF'";
									  $qry_exc2 = mysqli_query($con, $qrydta2);
									  $fetch2 = mysqli_fetch_object($qry_exc2); 
									  $a2 = $fetch2-> value;
									  $b2 = $ftch->basic;
									  $c2 = $b2*($a2/100);
									  
									  
									  
									  $fnl_sal=$result->total_ctc;
									  $c21 = $c1+$c2;
									  $sal1 = $fnl_sal-$c21;//for internal calculation
									  //gross calculation
									  $qrydta4 = "SELECT `value` FROM `hr_mstr_statutory` WHERE `segment` = 'ESI EMPLOYER'";
									  $qry_exc4 = mysqli_query($con, $qrydta4);
									  $fetch4 = mysqli_fetch_object($qry_exc4);
									  $a4 = $fetch4->value;
									  $amnt_to_cal_gross = round($sal1*100/(100+$a4), 2);
									  if($amnt_to_cal_gross<=$amount_fr_esi){
										  $esi = 'Yes';
									  }else{
										  $esi = 'No';
									  }*/
									?>

                    				<input type="hidden" name="esi" id="esi" class="form-control"  value= "<?php if($result->esi == ''){if($result->consolidated_or_not == 'Yes'){echo 'No';} else if($result->consolidated_or_not == 'No'){ echo $esi;} else { echo '';} } else { echo $result->esi; } ?>" placeholder="ESI Applicability" autocomplete="off" readonly>

                    			</div>

                        </div>
						<div class="col-lg-4">

                    			<div class="form-group">

                    				<input type="hidden" name="ctc" id="ctc" class="form-control" value= "<?php if(isset($result->total_ctc) != ''){ echo $result->total_ctc;} ?>" placeholder="CTC" autocomplete="off">

                    			</div>

                    	</div>-->
					
                    <!--pf,esi applicability end-->  
					
                      <div class="col-lg-12">

							<input type="submit" name="<?php if(isset($_GET['id'])) { echo "updatedept"; } else { echo "assigndept" ;} ?>" id="assigndept"

                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ASSIGN" ;} ?>" class="btn btn-success mr-2" style="float:right;">

                        </div>
				
				</fieldset> 
					</form>
				
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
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
