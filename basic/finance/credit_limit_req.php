<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>
<?php include_once('../workflownotif.php');  // Workflow Notification ?>

<?php error_reporting(0);?>

<?php
	if(isset($_POST['crdtsbmt'])) // Add query
	{

			$created_on = date('Y-m-d H:i:s');
			$random = date("Ymdhis");
			$vndr_id = $_POST['vndr_id'];
			$jo_no = $_POST['jo_no'];
			$job_value = $_POST['job_value'];
			$vendor_credit_prcnt = $_POST['vendor_credit_prcnt'];
			$vendor_amount = "";
			$gst_amount = $_POST['gst_amount'];
			$v_amount = $_POST['v_amount'];
			$created_by=$_SESSION['ERP_SESS_ID'];
            $messageoverall=  $_POST['messageoverall'];
            $mymsg=  $_POST['mymsg'];
			if($jo_no!=''){
			$qryvndr = mysqli_query($con,"INSERT INTO `prj_credit_lmt_vndr` (`credit_type`,`unique_id`,`vndr_id`,`jo_no`,`job_value`,`vendor_credit_prcnt`,`vendor_amount`,`gst_amount`,`created_on`,`status`,`created_by`,`messageoverall`) VALUES ('Joborder','$random','$vndr_id','$jo_no','$job_value','$vendor_credit_prcnt','$vendor_amount','$gst_amount','$created_on','1','$created_by','$messageoverall') ");
             $last_id = mysqli_insert_id($con);
              $squeryl = mysqli_query($con,"INSERT INTO `prj_credit_lmt_vndr_approve`(`prjm_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`) VALUES ('$last_id','$messageoverall','$created_by','$created_on','0')");

             $fetch1 = mysqli_query($con,"SELECT * FROM `prj_vendor` where `id`=".$vndr_id);
        $get_res1 = mysqli_fetch_object($fetch1);
         $res=$get_res1->vendor_name;
   $frstapprvr ="82";
   $status_type = "Added";
   $notmsg = " Credit Limit For Vendor ". $res . " Added By ".$_SESSION['ERP_SESS_FULLNAME'] ." is Pending For First Stage Approval ";
     sendWfnotification($con,$notmsg,$last_id,"Credit Limit",$res,"",$frstapprvr,"finance/vw_credit_limit_req.php",$created_by);
           }else{
			$qryvndrs = mysqli_query($con,"INSERT INTO `prj_credit_lmt_vndr` (`credit_type`,`unique_id`,`vndr_id`,`vendor_amount`,`created_on`,`status`,`created_by`,`messageoverall`) VALUES ('Overalllimt','$random','$vndr_id','$v_amount','$created_on','1','$created_by','$mymsg')");
			 $last_id = mysqli_insert_id($con);
			$squeryl = mysqli_query($con,"INSERT INTO `prj_credit_lmt_vndr_approve`(`prjm_id`,`dtlmsg`,`approve_by`,`approve_date`,`status`) VALUES ('$last_id','$mymsg','$created_by','$created_on','0')");

			 $fetch1 = mysqli_query($con,"SELECT * FROM `prj_vendor` where `id`=".$vndr_id);
        $get_res1 = mysqli_fetch_object($fetch1);
         $res=$get_res1->vendor_name;
			  $frstapprvr ="82";
   $status_type = "Added";
   $notmsg = "Credit Limit For Vendor ". $res . " Added By ".$_SESSION['ERP_SESS_FULLNAME'] ." is Pending For First Stage Approval ";
     sendWfnotification($con,$notmsg,$last_id,"Credit Limit","","",$frstapprvr,"finance/vw_credit_limit_req_overall.php",$created_by);
            }
           

			 // Getting Last inserted record ID , for Telegram purpose

			if($qryvndr){
				$msg = "Vendor Credit Limit Generated Successfully.";
				echo '<script>location.href="vw_credit_limit_req.php"</script>';
				// include_once('Telegram/server/CrdtLmtTlgrm.php'); // Telegram Notification
			}else{
				echo '<script>location.href="vw_credit_limit_req_overall.php"</script>';
			}
		}
?>


<?php

if(isset($_GET['id'])) // Fetch query w.r.t `id` 

{

$id = $_GET['id'];

$fetchupd = mysqli_query($con,"SELECT * FROM `prj_credit_lmt_vndr`  WHERE `id`=$id ");

$rowupd = mysqli_fetch_array($fetchupd);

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
		<link rel="shortcut icon" href="../images/favicon.png" />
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

<script type="text/javascript">

$(document).ready(function(){
  
	$("#crdtsbmt").click(function(){
	 	var vendor_credit_prcnt = $("#vendor_credit_prcnt").val();
        var gst_amount = $("#gst_amount").val();
		var messageoverall =   $("#messageoverall").val();
		
		var error = 0;
     if( vendor_credit_prcnt =='')
		{
			 error += 1;
			$('#vendor_credit_prcnt').css("border","1px solid red");
		}
		else
		{
			$('#vendor_credit_prcnt').css("border","1px solid green");
		}
		if( gst_amount =='')
		{
			 error += 1;
			$('#gst_amount').css("border","1px solid red");
		}
		else
		{
			$('#gst_amount').css("border","1px solid green");
		}
		 
		if( messageoverall =='')
		{
			 error += 1;
			$('#messageoverall').css("border","1px solid red");
		}
		else
		{
			$('#messageoverall').css("border","1px solid green");
		}

		
    if(error > 0)
  	{
    	return false; 
  	}

	});
});

</script>
<script>
	$(function () {
    	$('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
    });
</script>

<script>
  $(document).ready(function () {
      $('#vndr_id').selectize({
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
                        <h4 class="page-header"><b><?php if(isset($_GET['id'])) { echo "Update Vendor Credit Limit Request Details :"; } else { echo "Vendor Credit Limit Request :" ;} ?></b></h4>

						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the credit limit request form.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>

                <!-- /.row -->
                <div class="row">
               <span style="float:right;">
					<button onClick='javascript:location.href="vw_credit_limit_req.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>

				<?php 
					if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
				?>

			<form name="form" method="post" class="forms-sample">
				<script>
				    $(document).ready(function() {
				      $("#vndr_id").change(function() { 
				        var vndr_id = $(this).val();
				        if(vndr_id != "") {
				          $.ajax({
				           url:"getjo_no.php", 
				            data:{v_id:vndr_id},
				            type:'POST',
				            success:function(response) {
				              var resp = $.trim(response);
				              $("#jo_no").html(resp);
				            }
				          });
				        } 
				      });

				      $("#jo_no").change(function() { 
				        var jo_no = $(this).val();
				        if(jo_no != "") {
				          $.ajax({
				           url:"getjo_vlu.php", 
				            data:{jo:jo_no},
				            type:'POST',
				            success:function(response) {
				              var resp = $.trim(response);
				              $("#job_value").val(resp);
				            }
				          });
				        } 
				      });
				    });
				</script>
				<script type="text/javascript">
        $(document).ready(function () {
           $("#vendor_credit_prcnt").keyup(function(){
      var gst = parseInt($("#vendor_credit_prcnt").val());
       var total = parseInt($("#credit_prcnt").val()); 
       if(gst>total)
       {
        alert("Credit Amount Can't Be More Than JO Value");
         $("#vendor_credit_prcnt").val(total);
       }
        }); 
       });
      </script>
 <script type="text/javascript">
    $(document).ready(function () {
      $("#vendor_credit_prcnt").change(function(){
       var unit = parseFloat($("#job_value").val()); 
       var gst = parseFloat($("#vendor_credit_prcnt").val());
       var basic = parseFloat((unit*gst)/(100)).toFixed(2);
       $("#gst_amount").val(basic);
      }); 
    });
  </script>
  <script type="text/javascript">
    $(document).ready(function () {
      $("#vendor_credit_prcnt").keyup(function(){
       var unit = parseFloat($("#job_value").val()); 
       var gst = parseFloat($("#vendor_credit_prcnt").val());
       var basic = parseFloat((unit*gst)/(100)).toFixed(2);
       $("#gst_amount").val(basic);
      }); 
    });
  </script>
			<fieldset id="vndr" style="margin-top: 20px;">
					
					<div class="col-lg-12">
						<div class="col-lg-3">
							<div class="form-group">
								<label for="name">Vendor Name</label>
								<?php
			                        $ven = "SELECT * FROM `prj_vendor` WHERE `status`= '1'";
			                        $ftchmat = mysqli_query($con,$ven); 
			                    ?>
			                    <select name="vndr_id" id="vndr_id" class="form-control">
			                        <option value="">Select Vendor</option>
			                        <?php while ($rowm = mysqli_fetch_object($ftchmat)) { ?>
			                        <?php echo "<option value='" . $rowm->id ."'>" . $rowm->vendor_name."</option>";
			                        } ?>
			                    </select>
							</div>
						</div>
						<!-- <div class="col-lg-2">
							<div class="form-group">
								<label for="jo_no">Select Type</label>
                           <span style="float: right;">
                                    <select name="crdt_type" id="crdt_type" class="form-control">
                                        <option value="">Select Type</option>
                                       <option value="overalllimit" name="credit_limit_type" id="credit_limit">OVERALL LIMIT</option>
                                       <option value="jorelated" name="credit_limit_type" id="credit_limit_type">JOB ORDER VALUE</option>
                                    </select>
                                </span>
                                </div>
						</div> -->
					</div>

					
					<div class="col-lg-12" id="jorelated">
                        <div class="col-lg-2">
							<div class="form-group">
								<label for="jo_no">Job Order No</label>
								<select name="jo_no" id="jo_no" class="form-control">
									<option>Select Job Order No</option>
								</select>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="job_value">Job Order Value</label>
								<input type="text" name="job_value" id="job_value" placeholder="Enter Job value" class="form-control" autocomplete="off" readonly>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="form-group">
								<label for="credit">Credit %</label>
								<input type="hidden" name="credit_prcnt" id="credit_prcnt" value="100"  onKeyPress="return validateNumber(event)" class="form-control" autocomplete="off">
								<input type="text" name="vendor_credit_prcnt" id="vendor_credit_prcnt" required onKeyPress="return validateNumber(event)"   placeholder="Enter Credit %" class="form-control" autocomplete="off">
							</div>
						</div>
						<div class="col-lg-3">
							<div class="form-group">
								<label for="amount">Credit Amount</label>
								<input type="text" name="gst_amount" onKeyPress="return validateNumber(event)" required id="gst_amount" placeholder="Enter Amount"  class="form-control" autocomplete="off">
							</div>
						</div>
						
						<div class="col-lg-3">
							<div class="form-group">
								<label for="amount">Message</label>
                                <textarea name="messageoverall" id="messageoverall" required  placeholder="Enter Message" class="form-control" autocomplete="off"></textarea>
							</div>
						</div>
					</div>
				</div>
				</fieldset>
               <script type="text/javascript">
                    function validateNumber(event) {
                    var key = window.event ? event.keyCode : event.which;
                    if (event.keyCode === 8 || event.keyCode === 46 ) {
                    return true;
                    } else if ( key < 48 || key > 57 ) {
                    return false;
                    } else {
                    return true;
                    }
                    };
               </script>
       <script type="text/javascript">
      $('#vendor_credit_prcnt').keypress(function(evt) {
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
      $('#v_amount').keypress(function(evt) {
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
                   <script>
				    $(document).ready(function() {
				      $("#suplr_id").change(function() { 
				        var suplr_id = $(this).val();
				        if(suplr_id != "") {
				          $.ajax({
				           url:"getjo_no.php", 
				            data:{s_id:suplr_id},
				            type:'POST',
				            success:function(response) {
				              var resp = $.trim(response);
				              $("#po_no").html(resp);
				            }
				          });
				        } 
				      });

				      $("#po_no").change(function() { 
				        var po_no = $(this).val();
				        if(po_no != "") {
				          $.ajax({
				           url:"getjo_vlu.php", 
				            data:{po:po_no},	
				            type:'POST',
				            success:function(response) {
				              var resp = $.trim(response);
				              $("#po_value").val(resp);
				            }
				          });
				        } 
				      });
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

