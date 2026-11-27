<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php include_once('../workflownotif.php');  // Workflow Notification ?>

<?php
	if(isset($_POST['upcrdtsbmt'])) // Add query
	{        
			$created_on = date('Y-m-d H:i:s');
			$random = date("Ymdhis");
			$created_by=$_SESSION['ERP_SESS_ID'];
            $mymsg=  $_POST['mymsg'];
             $emp_name_spcl=$_POST['emp_name_spcl'];   
            $crdt_amt_spcl=$_POST['crdt_amt_spcl'];
            if($crdt_amt_spcl==NULL){
            $num_results = count($_POST['s_period']);
            for($i = 0; $i < $num_results; $i++) {
             $id=$_POST['id'][$i];  
			$s_period=$_POST['s_period'][$i];
			$s_age=$_POST['s_age'][$i];
			
			$qryvndr = mysqli_query($con,"UPDATE `prj_credit_lmt_empl` SET  `unique_id` = '$random', `s_period` = '$s_period', `s_age` = '$s_age', `created_on` =  '$created_on' , `status` = '1',`is_approve`= '0',`second_is_approve`='0',`mymsg`='$mymsg' WHERE id = $id");
			$last_id = mysqli_insert_id($con);
			  $frstapprvr ="584";
   $status_type = "Updated";
   $notmsg = "Employee Credit Limit " . $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME'] ." is Pending For First Stage Approval ";
     sendWfnotification($con,$notmsg,$last_id,"Employee Credit Limit","","",$frstapprvr,"project/panel/vw_credit_limit_req_emp.php",$created_by);
            if($qryvndr){
				$msg = "Employee Credit Limit Updated Successfully.";
				echo "<script>window.location.href = 'vw_credit_limit_req_emp.php?msg=$msg';</script>";
			}
        }
    }else{
 $id=$_POST['id'];
 $qryvndr = mysqli_query($con,"UPDATE `prj_credit_lmt_empl` SET  `unique_id` = '$random', `emp_name_spcl` = '$emp_name_spcl', `crdt_amt_spcl` = '$crdt_amt_spcl', `created_on` =  '$created_on' , `status` = '1',`is_approve`= '0',`second_is_approve`='0',`mymsg`='$mymsg' WHERE id = $id");
            $last_id = mysqli_insert_id($con);
              $frstapprvr ="584";
   $status_type = "Updated";
   $notmsg = "Employee Credit Limit " . $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME'] ." is Pending For First Stage Approval ";
     sendWfnotification($con,$notmsg,$last_id,"Employee Credit Limit","","",$frstapprvr,"project/panel/vw_credit_limit_req_emp.php",$created_by);
            if($qryvndr){
                $msg = "Employee Credit Limit Updated Successfully.";
                echo "<script>window.location.href = 'vw_credit_limit_req_emp.php?msg=$msg';</script>";
            }
        }	
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php if(isset($_GET['id'])) { echo "Update Credit Limit Request :"; } else { echo "Credit Limit Request :" ;} ?> : Suryam Group</title>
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
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
		<!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
		<link rel="shortcut icon" href="images/favicon.png" />
		<style>
			label{
				text-align: center;
			}
			.glyphicon{
				line-height: 0 !important;
			}
		</style>
<!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
<!-- DATETIMEPICKER CDNs -->

<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

<script>
	$(document).ready(function() { 
	  startclock ();
	})
</script>

<script>
	$(function () {
    	$('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
    });
</script>

<script>
  $(document).ready(function () {
      $('#emplr_id').selectize({
          sortField: 'text'
      });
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Credit Limit Request :" ;} ?></h4>

						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the credit limit request form.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>

                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<!-- <span style="float:right;">
					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
				</span> -->

				<span style="float:right;">
					<button onClick='javascript:location.href="vw_credit_limit_req_emp.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>

			<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>Update Employee Credit Limit Request:</b></h5></legend>
					
				</fieldset>
        <?php  
        $edit_id = $_GET['id'];
        $unique_id = $_GET['unique_id'];
        $sql_fetch = mysqli_query($con,"SELECT * FROM `prj_credit_lmt_empl` WHERE `unique_id` = '$unique_id' AND status='1'");
          $fetch = mysqli_fetch_object($sql_fetch); 
if($fetch->emp_name_spcl==''&& $fetch->crdt_amt_spcl==''){
          ?>        
	 <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                             <th>Service Period (In Year's)</th>
                              <th>Salary %age</th>
           
                           </tr>
                        </thead>
				<?php
					
					// $edit_id = $_GET['id'];
					$unique_id = $_GET['unique_id'];
				$qryedit = mysqli_query($con,"SELECT * FROM `prj_credit_lmt_empl`  WHERE `unique_id` = '$unique_id' AND `status` ='1' AND `emp_name_spcl`    ='' ");
					$i=1;
    
    while ($fetchs = mysqli_fetch_object($qryedit)) {
        ?><fieldset  style="margin-top: 20px;">
        <tbody>
            <td><?php echo $i; ?> 
            <input type="hidden" name="sino[]" id="sino" class="form-control" value="<?php echo $i; ?>">
            <input type="hidden" name="unq_id" id="unq_id" value="<?php echo $fetchs->unique_id; ?>">
            <input type="hidden" name="id[]" id="id" value="<?php echo $fetchs->id; ?>"></td>
           <td> <input type="text" name="s_period[]" id="s_period" placeholder="Service Period" autocomplete="off" required="" class="form-control" value="<?php echo $fetchs->s_period; ?>" onKeyPress="return validateNumber(event)" onkeyup="return getValues();"></td>
           <td> <input type="text" name="s_age[]" id="s_age" placeholder="Salary Percentage" autocomplete="off" required="" onKeyPress="return validateNumber(event)" class="form-control" value="<?php echo $fetchs->s_age; ?>" onkeyup="return getValues();"></td>
           </tbody>
    </fieldset>
       </table>
            <?php
             $i++;
      }}else{
        ?>
        <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                             <th>Employee Name</th>
                              <th>Amount</th>
           
                           </tr>
                        </thead>
                                <?php
                    
                    // $edit_id = $_GET['id'];
                    $unique_id = $_GET['unique_id'];
                $qryedit = mysqli_query($con,"SELECT * FROM `prj_credit_lmt_empl`  WHERE `unique_id` = '$unique_id' AND `status` ='1' ");
                    $i=1;
    
    while ($fetchs = mysqli_fetch_object($qryedit)) {
        ?>
                        <?php 

$apprv_by_name=mysqli_query($con,"SELECT fullname from mstr_emp where id='$fetchs->emp_name_spcl'");

 $fetch_apprv_name=mysqli_fetch_object($apprv_by_name);
            ?>
            <tbody>
            <td><?php echo $i; ?> 
            <input type="hidden" name="sino" id="sino" class="form-control" value="<?php echo $i; ?>">
            <input type="hidden" name="unq_id" id="unq_id" value="<?php echo $fetchs->unique_id; ?>">
            <input type="hidden" name="id" id="id" value="<?php echo $fetchs->id; ?>"></td>
          
<td> <input type="hidden" name="emp_name_spcl" id="emp_name_spcl" placeholder="Service Period" autocomplete="off" required="" class="form-control" value="<?php echo$fetchs->emp_name_spcl; ?>"><input type="text" name="emp_name_spcls" id="emp_name_spcls" readonly placeholder="Service Period" autocomplete="off" required="" class="form-control" value="<?php echo $fetch_apprv_name->fullname; ?>"></td>
           <td> <input type="text" name="crdt_amt_spcl" id="crdt_amt_spcl" placeholder="Salary Percentage" autocomplete="off" required="" onKeyPress="return validateNumber(event)" class="form-control" value="<?php echo $fetchs->crdt_amt_spcl; ?>" onkeyup="return getValues();"></td></tbody>
        <?php $i++; }
                
                } 
            ?>
           </fieldset>
       </table>
       <?php 
   
       $qryedits = mysqli_query($con,"SELECT * FROM `prj_credit_lmt_empl`  WHERE `unique_id` = '$unique_id' AND `status` ='1' ");
	  $fetchss = mysqli_fetch_object($qryedits) ;?>
       <div class="col-lg-12" style="margin-top: 50px;">
   <div class="col-lg-4">
                              <div class="form-group">
                                <label for="mymsg">Message</label>
                                  <input type="text" name="mymsg" id="mymsg" placeholder="Enter Message"  autocomplete="off" class="form-control mymsg" value="<?php echo $fetchss->mymsg; ?>">
                              </div>
                        </div>
                    </div>
        <script type="text/javascript">
  function validateNumber(event) {
    var key = window.event ? event.keyCode : event.which;
    if (event.keyCode === 8 || event.keyCode === 46) {
        return true;
    } else if ( key < 48 || key > 57 ) {
        return false;
    } else {
        return true;
    }
};
</script>
 <script type="text/javascript">
      $('#s_period').keypress(function(evt) {
  evt = (evt) ? evt : window.event;
  var charCode = (evt.which) ? evt.which : evt.keyCode;
  if (charCode == 8 || charCode == 37) {
    return true;
  } else if (charCode == 46 && $(this).val().indexOf('.') != -1) {
    return false;
  } else if (charCode > 31 && charCode != 46 && (charCode < 48 || charCode > 57)) {
    return false;
  }
  return true;
});
     </script> 
     <script type="text/javascript">
      $('#s_age').keypress(function(evt) {
  evt = (evt) ? evt : window.event;
  var charCode = (evt.which) ? evt.which : evt.keyCode;
  if (charCode == 8 || charCode == 37) {
    return true;
  } else if (charCode == 46 && $(this).val().indexOf('.') != -1) {
    return false;
  } else if (charCode > 31 && charCode != 46 && (charCode < 48 || charCode > 57)) {
    return false;
  }
  return true;
});
     </script> 
<div class="col-lg-12">
				   <input type="submit" name="<?php if(isset($_GET['id'])){echo "upcrdtsbmt";} else{echo "crdtsbmt";}?>" id="crdtsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
				</div>            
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

<script>
 $(function() 
 { 
      $( "#datepicker" ).datepicker({
      changeMonth:true,
      changeYear:true,
      yearRange:"-100:+0",
      dateFormat:"dd MM yy"
     });
 });
</script>
    </body>
</html>

