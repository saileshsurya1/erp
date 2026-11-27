<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
$history = '-1';
if(isset($_POST['tsksbmt'])) // Add query
{
	//print_r($_POST);exit();
	$prprd_by = $_SESSION['ERP_SESS_ID'];
$pname = $_POST['pname'];
$spid = $_POST['spid'];
$client_name = $_POST['client_name'];
$email = $_POST['email'];
$address = $_POST['address']; 
$cell = $_POST['cell'];
$gst_no = $_POST['gst_no'];
$gstn_no = $_POST['gstn_no'];//fected gst
$pan_no = $_POST['pan_no'];
$billing_from = $_POST['billing_from'];//organisaqtion
$bill_frm = $_POST['bill_frm'];
$bill_type = $_POST['bill_type'];

$collection_exe = $_POST['collection_exe'];



$date1 = $_POST['date1'];
$ins_date = $_POST['ins_date'];
$unique = date("YmdHis");
$sql_reqno = mysqli_query($con,"SELECT req_no FROM prj_billprint ORDER BY req_no DESC LIMIT 1");//0
$fetch_reqno = mysqli_fetch_object($sql_reqno);
if(isset($fetch_reqno->req_no) != ''){
	 $req_no = $fetch_reqno->req_no + 1;
}else{
	$req_no = '1';
}
$msg = $_POST['msg'];
$query="INSERT INTO `prj_billprint` (`prprd_by_id`,`unique_id`, `project_id`,`sp_id`, `client_name`, `address`, `email`,`cell`, `gst_no`, `pan_no`, `orgn`, `collection_exe`, `req_no`, `dated`,`ins_date`,`first_approve_status`,`gstn_no`,`billing_from`,`bill_type`,`msg`) VALUES ('$prprd_by','$unique', '$pname','$spid', '$client_name', '$address', '$email', '$cell', '$gst_no', '$pan_no', '$billing_from', '$collection_exe', '$req_no','$date1','$ins_date','0','$gstn_no','$bill_frm','$bill_type','$msg')";

$sql = mysqli_query($con , $query);

//$last_id = mysqli_insert_id($con); // Getting Last inserted record ID , for Telegram purpose `TelegramTask.php`


if($sql) {
	if($bill_type!= '3'){
	
		//$count = count($_POST["bms_id
		if(isset($_REQUEST['bms_id'])){
			$bms_id = $_POST['bms_id']; //7 //8
		}
		
		if(isset($_REQUEST['bms_desc'])){ 
			$bms_desc = $_POST['bms_desc'];
		}
		$total_unit = $_POST['total_unit'];
		$rate = $_POST['rate'];
		$igst = $_POST['igst'];
		//$dist = $_POST['dist'];
		
		if($igst != ''){
			$igstn = $_POST['igst'];
		}else{
			$igstn = '0';
		}
		$cgst = $_POST['cgst'];
		if($cgst  != ''){
			$cgstn  = $_POST['cgst'];
		}else{
			$cgstn = '0';
		}
		$sgst = $_POST['sgst'];
		if($sgst  != ''){
			$sgstn  = $_POST['sgst'];
		}else{
			$sgstn = '0';
		}
		$gst_val = $_POST['gst_val'];
		$amount = $_POST['amount'];



		foreach ($bms_id as $key => $value) {
			$bms_id1 = $bms_id[$key];
			$bms_desc1 = $bms_desc[$key];
			$total_unit1 = $total_unit[$key];
			$rate1 = $rate[$key];
			$igst1 = $igstn[$key];
			$cgst1 = $cgstn[$key];
			$sgst1 = $sgstn[$key];
			$gst_valgst_val1 = $gst_val[$key];
			$amount1 = $amount[$key];

			if($bms_id1 != '' && $total_unit1 != '' ){

				$sql2 = mysqli_query($con,"INSERT INTO prj_amt_details(bms_id,unique_id,bms_desc,total_unit,rate,igst,cgst,sgst,gst_val,amount) VALUES('$bms_id1','$unique','$bms_desc1','$total_unit1','$rate1','$igst1','$cgst1','$sgst1','$gst_valgst_val1','$amount1')");
			}

	
}
} elseif(isset($_POST['chk_cnt'])){

		
	$nm = count($_POST['chk_cnt']); //2
	for ($i=0; $i <$nm ; $i++) {

		$numat = $_POST['chk_cnt'][$i]; //NEWNEW

		$dist  = $_POST["dist$numat"];
		$block = $_POST["block$numat"];
		$gp = $_POST["gp$numat"];
		$village = $_POST["village$numat"];
		$habitate = $_POST["habitate$numat"];
		$total_unit = $_POST["total_unit$numat"];
		$rate = $_POST["rate$numat"];
		$igst = $_POST["igst$numat"];
		$cgst = $_POST["cgst$numat"];
		$sgst = $_POST["sgst$numat"];
		$gst_val = $_POST["gst_val$numat"];
		$amount = $_POST["amount$numat"];

			
			$sql2 = mysqli_query($con,"INSERT INTO prj_amt_trial_details(unique_id,dist,block,gp,village,habitate,total_unit,rate,igst,cgst,sgst,gst_val,amount) VALUES('$unique','$dist','$block','$gp','$village','$habitate','$total_unit','$rate','$igst','$cgst','$sgst','$gst_val','$amount')");
			
		}
	}




		
	

  
  if($sql2) { $msg="Bill Print Request Has Been Successfull."; }
  	if(isset($_REQUEST['check'])){
  $cnt = count($_REQUEST['check']); //2
	//echo $cnt;
}else{
	$cnt = 0;
}
	for ($i=0; $i < $cnt; $i++) { 
		$cnt1 = $_REQUEST['check'][$i]; //72
		$distid = $_REQUEST["distid$cnt1"];
		$blockid = $_REQUEST["blockid$cnt1"];
		$gpid = $_REQUEST["gpid$cnt1"];
		$vllgid = $_REQUEST["vllgid$cnt1"];
		$habitname = $_REQUEST["habitname$cnt1"];
		$quantity = $_REQUEST["quantity$cnt1"];
		$complete_date = $_REQUEST["complete_date$cnt1"];
		$work_val = $_REQUEST["work_val$cnt1"];
		$bmsid = $_REQUEST["bmsid$cnt1"];
		$bill_unit = $_REQUEST["bill_unit$cnt1"];
		$sql_ini = mysqli_query($con,"INSERT INTO prj_billprint_request(bms_id,dist,block,gp,village,habitate,total_site,work_complete_date,value,bill_unit,unique_id)VALUES('$bmsid','$distid','$blockid','$gpid','$vllgid','$habitname','$quantity','$complete_date','$work_val','$bill_unit','$unique')");

		
	}
	$history = '-2';

}
else {
	$msg="Network Error... Kindly Try Again.";
}

}


	if(isset($_POST['uptsksbmt']))
	{
$prprd_by = $_SESSION['ERP_SESS_ID'];
$pname = $_POST['pname'];
$spid = $_POST['spid'];
$client_name = $_POST['client_name'];
$email = $_POST['email'];
$address = $_POST['address']; 
$cell = $_POST['cell'];
$gst_no = $_POST['gst_no'];
$gstn_no = $_POST['gstn_no'];//fected gst
$pan_no = $_POST['pan_no'];
$billing_from = $_POST['billing_from'];//organisaqtion
$bill_frm = $_POST['bill_frm'];
$bill_type = $_POST['bill_type'];

$collection_exe = $_POST['collection_exe'];
$req_no = $_POST['reqno'];
$date1 = $_POST['date1'];
$ins_date = $_POST['ins_date'];
$unique = date("YmdHis");
$edt = $_GET['edit_id'];
$msg = $_POST['msg'];
	$update_query = "UPDATE  prj_billprint SET project_id='$pname',sp_id='$spid',client_name='$client_name',email='$email',address='$address',cell='$cell',gst_no='$gst_no',gstn_no='$gstn_no',pan_no='$pan_no',orgn='$billing_from',billing_from='$bill_frm',collection_exe='$collection_exe ',req_no='$req_no',dated='$date1',ins_date='$ins_date',bill_type='$bill_type',update_status='1',first_approve_status='0',second_approve_status='0',msg='$msg' WHERE id='$edt'";
	//echo "UPDATE  prj_billprint SET project_id='$pname',sp_id='$spid',client_name='$client_name',email='$email',address='$address',cell='$cell',gst_no='$gst_no',gstn_no='$gstn_no',pan_no='$pan_no',orgn='$billing_from',billing_from='$bill_frm',collection_exe='$collection_exe ',req_no='$req_no',dated='$date1',ins_date='$ins_date',bill_type='$bill_type',update_status='1',first_approve_status='0',second_approve_status='0' WHERE id='$edt'";

	$sql_update = mysqli_query($con ,$update_query);

	if($sql_update) {
	
		//$count = count($_POST["bms_id
	if(isset($_REQUEST['bms_id'])){
		$bms_id = $_POST['bms_id'];
	}
	if(isset($_REQUEST['bms_desc'])){
		$bms_desc = $_POST['bms_desc'];
	}
		
		if(isset( $_POST['total_unit'])){
			$total_unit =  $_POST['total_unit'];
		}else{
			$total_unit = '';
		}
		if(isset($_POST['rate'])){
			$rate =  $_POST['rate'];
		}else{
			$rate = '';
		}
		if(isset($_POST['igst'])){
			$igst = $_POST['igst'];
		}else{
			$igst = '';
		}

		if(isset($_POST['cgst'])){
			$cgst = $_POST['cgst'];
		}else{
			$cgst = '';
		}if(isset($_POST['sgst'])){
			$sgst = $_POST['sgst'];
		}else{
			$sgst = '';
		}
		// $total_unit = $_POST['total_unit'];
		// $rate = $_POST['rate'];
		// $igst = $_POST['igst'];
		
		
		if(isset($_REQUEST['sl_no'])){
			$sl_no = $_POST['sl_no'];
		}
		if($igst != ''){
			$igstn = $_POST['igst'];
		}else{
			$igstn = '0';
		}
		//$cgst = $_POST['cgst'];
		if($cgst  != ''){
			$cgstn  = $_POST['cgst'];
		}else{
			$cgstn = '0';
		}
		//$sgst = $_POST['sgst'];
		if($sgst  != ''){
			$sgstn  = $_POST['sgst'];
		}else{
			$sgstn = '0';
		}
		if(isset($_POST['gst_val'])){
			$gst_val = $_POST['gst_val'];
		}
		if(isset($_POST['amount'])){
			$amount = $_POST['amount'];
		}
		


		$edt = $_GET['edit_id'];
		$sql_up = mysqli_query($con,"SELECT * FROM prj_billprint WHERE id='$edt'");
		$fetch_up = mysqli_fetch_object($sql_up);
		$uid=$fetch_up->unique_id;
		if($bill_type!= '3'){

		foreach ($bms_id as $key => $value) {
			$bms_id1 = $bms_id[$key];
			$bms_desc1 = $bms_desc[$key];
			$total_unit1 = $total_unit[$key];
			$rate1 = $rate[$key];
			$igst1 = $igstn[$key];
			$cgst1 = $cgstn[$key];
			$sgst1 = $sgstn[$key];
			$gst_valgst_val1 = $gst_val[$key];
			$amount1 = $amount[$key];


			$sql2_up = mysqli_query($con,"UPDATE prj_amt_details SET bms_id='$bms_id1',bms_desc='$bms_desc1',total_unit='$total_unit1',rate='$rate1',igst='$igst1',cgst='$cgst1',sgst='$sgst1',gst_val='$gst_valgst_val1',amount='$amount1' WHERE  unique_id='$uid' AND bms_id = '$bms_id1'");
			}
		} else{
					$num = count($_POST['chk_cnt']);


		// 		$dist = $_POST['dist'];
		// $block = $_POST['block'];
		// $gp = $_POST['gp'];
		// $village = $_POST['village'];
		// $habitate = $_POST['habitate'];

				for($i = 0;$i < $num; $i++){

				$sme = $_POST['chk_cnt'][$i];	
			$dist1 = $_POST["dist$sme"];
			$block1 = $_POST["block$sme"];
			$gp1  = $_POST["gp$sme"];
			$village1 = $_POST["village$sme"];
			$habitate1 = $_POST["habitate$sme"];
			$total_unit1 =$_POST["total_unit$sme"];
			$rate1 = $_POST["rate$sme"];
			$igst1 = $_POST["igst$sme"];
			$cgst1 = $_POST["cgst$sme"];
			$sgst1 = $_POST["sgst$sme"];
			$gst_val1 =$_POST["gst_val$sme"];
			$amount1 = $_POST["amount$sme"];
			$sl_no1 = $_POST["sl_no$sme"];

			$sql2_up = mysqli_query($con,"UPDATE prj_amt_trial_details SET dist='$dist1',block='$block1',gp='$gp1',village='$village1',habitate='$habitate1',total_unit='$total_unit1',rate='$rate1',igst='$igst1',cgst='$cgst1',sgst='$sgst1',gst_val='$gst_val1',amount='$amount1' WHERE  unique_id='$uid' AND habitate ='$habitate1'");
			//echo "UPDATE prj_amt_trial_details SET dist='$dist1',block='$block1',gp='$gp1',village='$village1',habitate='$habitate1',total_unit='$total_unit1',rate='$rate1',igst='$igst1',cgst='$cgst1',sgst='$sgst1',gst_val='$gst_val1',amount='$amount1' WHERE  unique_id='$uid' AND habitate ='$habitate1'";
			

		}




		}

			 if($sql2_up) { $msg="Bill Print Request Has Been Updated."; }
			 $history = '-2';
							
	}else{
		$msg="Network Error... Kindly Try Again.";
	}
	}			
						
?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>BILL PRINT REQUEST : Suryam Group</title>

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
		
<!-- Calendar Date Picker-->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

 <!--    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">


<!-- //Calendar -->
<!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />		
<!-- // Used For Auto Typing Search-->		
		
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>
	$(document).ready(function() { 

	$('#collection_exe').selectize();
});
</script>
<script>

	$(function () {

    	$('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});

    });



</script>
<!-- <script>
// Form Validation
$(document).ready(function(){
  
$("#tsksbmt").click(function(){
  alert('submit');
var igst = $("#igst").val();
// var from_date = $("#from_date").val();
// var to_date = $("#to_date").val();
// var reason_leave = $("#reason_leave").val();// Checking for Blank Fields.

if(igst ==''){
//$('#office_name').css("border","2px solid #D3D3D3")
$('#igst').css("border","2px solid #ec1313");
alert("Please Select Leave Type");
$('#igst').focus();
return false;
} 

// if(from_date ==''){
//     $('#lv_type').css("border","2px solid #D3D3D3");
//     $('#from_date').css("border","2px solid #ec1313");
//         alert("Please Select From Date");
//         $('#from_date').focus();
//         return false;
// }

// if(to_date ==''){
//     $('#lv_type,#from_date').css("border","2px solid #D3D3D3");
//     $('#to_date').css("border","2px solid #ec1313");
//         alert("Please Select To Date");
//         $('#to_date').focus();
//         return false;
// }

// if(reason_leave ==''){
//     $('#lv_type,#from_date,#to_date').css("border","2px solid #D3D3D3");
//     $('#reason_leave').css("border","2px solid #ec1313");
//         alert("Please Enter Reason For Leave");
//         $('#program').focus();
//         return false;
// }

else {
  return true;
}

});
});

</script> -->
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">BILL PRINT REQUEST</h4>
						<span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while assigning the form.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick="javascript:history.go('<?php echo $history;?>')" class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>
				</span>	
				 						
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>Bill Print:</b></h5></legend>	
				
				
<!-- Used For Auto Typing Search -->				
<script type="text/javascript">
  $(document).ready(function () {
      $('#proj').selectize({
          sortField: 'text'
      });
  });
</script>	
<!-- //Used For Auto Typing Search -->			
						
				<div class="col-lg-12">
				  
				   <div class="col-lg-3">
					<div class="form-group"> 	
                      <label for="taskto">Project</label>
					 
						<select name="pname" id="proj" class="form-control" >
											
											<?php
											if(isset($_GET['edit_id'])){
												$edt = $_GET['edit_id'];
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.pname FROM prj_billprint x,prj_project y WHERE x.id='$edt' AND x.project_id=y.id ORDER BY pname");
												$fetch_updt = mysqli_fetch_object($sql_udpt);

													echo '<option value="'. $fetch_updt->project_id . '">' . $fetch_updt->pname .'</option>';
											}
											?>
											<?php
											if(!isset($_GET['edit_id'])){ ?>
									<option value="">--Select Project--</option>
											<?php
												$pq = "SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY `pname`"; 
												$pfq=mysqli_query($con,$pq); 

												while ($pgq = mysqli_fetch_object($pfq))
														{ 
													echo '<option value="'. $pgq->id . '">' . $pgq->pname .'</option>';
														}
											?>
										<?php } ?>
						</select>
					</div>
				  </div>
				 
					

					<div class="col-lg-3">
					<div class="form-group"> 	
                      <label for="taskto">Subproject</label>
					 <select name="spid" id="spid" class="form-control">
					 	<?php
											if(isset($_GET['edit_id'])){
												$edt = $_GET['edit_id'];
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.spname FROM prj_billprint x,prj_subproject y WHERE x.id='$edt' AND x.sp_id=y.id ORDER BY spname");
												$fetch_updt = mysqli_fetch_object($sql_udpt);

													echo '<option value="'. $fetch_updt->sp_id . '">' . $fetch_updt->spname .'</option>';
											}
											?>
											<?php
											if(!isset($_GET['edit_id'])){ ?>
											<option value="">--Select Sub-Project--</option>
										<?php } ?>
										</select> 
						
					</div>
				  </div>
				  
				  <?php
				  if(isset($_GET['edit_id'])){
				  	$edt = $_GET['edit_id'];
				  $sql_up = mysqli_query($con,"SELECT * FROM prj_billprint WHERE id='$edt'");
				  $fetch_up = mysqli_fetch_object($sql_up);
				}
				  ?>
				
				  		<div class="col-lg-3">
					<div class="form-group"> 	
                      <label for="taskto">Client Name</label>
					  	
						<input type="text" name="client_name" class="form-control" id="client_name" readonly value="<?php if(isset($_GET['edit_id'])) { if(isset($fetch_up->client_name)){ echo $fetch_up->client_name; } }?>">
					</div>
				  </div>
				  <div class="col-lg-3">
					<div class="form-group"> 	
                      <label for="taskto">Address</label>
					  <textarea class="form-control" id="address" name="address" readonly >
					  	<?php if(isset($_GET['edit_id'])) { echo $fetch_up->address; } ?>
					  </textarea>
						
					</div>
				  </div>
				</div>
				<div class="col-lg-12">
				  
				  <div class="col-lg-3">
					<div class="form-group"> 	
                      <label for="taskto">Email</label>
					  
						<input type="text" name="email" class="form-control" id="email" value="<?php if(isset($_GET['edit_id'])) { echo $fetch_up->email; } ?>" readonly>
					</div>
				  </div>
				  
				  <div class="col-lg-3">
					<div class="form-group"> 	
                      <label for="taskto">CELL</label>
					 <input type="text" name="cell" class="form-control" id="cell" readonly value="<?php if(isset($_GET['edit_id'])) { echo $fetch_up->cell; } ?>">
						
					</div>
				  </div>
							  <script>
			        $(document).ready(function(){
			            $('#proj').change(function(){
			                project = $(this).val();
			                //alert(project);
			                if(project != ''){
			                    $.ajax({
			                        url:'check.php',
			                        data:{pro_id:project},
			                        type:'POST',
			                        success:function(bat){
			                            var sd = $.trim(bat);
			                            $('#spid').html(sd);
			                          ///alert(sd);
			                        }

			                    });
			                }
			            });

			            
			        });
			    </script>
			    <script>
			    	$(document).ready(function(){
			    		$('#spid').change(function(){
			    			subproject = $(this).val();
			    			project = $('#proj').val();
			    			//alert(project);
			    			if(subproject != ''){
			    				$.ajax({
			    					url:'get_clientdetails.php',
			    					data:{proj_id:project,sp_id:subproject},
			    					type:'POST',
			    					success:function(cat){
			    						var ss = $.trim(cat);
			    						//$('#client_name').val(ss);
			    						var de = ss;
			    						var sev = de.split("*");
			    						$('#client_name').val(sev[0]);
			    						$('#address').val(sev[1]);
			    						$('#gst_no').val(sev[2]);
			    						$('#pan_no').val(sev[3]);
			    						$('#email').val(sev[4]);
			    						$('#cell').val(sev[5]);
			    					}
			    				});
			    			}else if(subproject == ''){

			    						$('#client_name').val() = '';
			    						$('#address').val() = '';
			    						$('#gst_no').val() = '';
			    						$('#pan_no').val() = '';
			    						$('#email').val() = '';
			    						$('#cell').val() = '';

			    			}
			    		});
			    	});

			    </script>
			    <script>
			        $(document).ready(function(){
		           $('#billing_from').change(function(){
			                org = $(this).val();
			                //alert(project);
			                if(org != ''){
			                    $.ajax({
			                        url:'check_billfrom.php',
			                        data:{orgn:org},
			                        type:'POST',
			                        success:function(bat){
			                            var og = $.trim(bat);
			                            $('#bill_frm').html(og);
			                         // alert(og);
			                        }

			                    });
			                }
			            });

			            
			        });
			    </script>
			  
				<script>
			    	$(document).ready(function(){

			    		$('#bill_type').change(function(){
			    			billtype = $(this).val();
			    			project = $('#proj').val();
			    			subproject = $('#spid').val();
			    			client_gst =  $('#gst_no').val();
			    			state_gst = $('#gstn_no').val();
			    			//alert(project);
			    			if(billtype == '1'){
			    				$.ajax({
			    					url:'get_report.php',
			    					data:{proj_id:project,sp_id:subproject,bill_typeid:billtype,clnt_gst:client_gst,st_gst:state_gst},
			    					type:'POST',
			    					success:function(cat){
			    						var ss = $.trim(cat);
			    						$('#ssp').html(ss);
			    					}
			    				});
			    				//$('#ssp1').hide();
			    			}

			    			if(billtype == '2'){

			    				$.ajax({
			    					url:'get_supply_report.php',
			    					data:{proj_id:project,sp_id:subproject,bill_typeid:billtype,clnt_gst:client_gst,st_gst:state_gst},
			    					type:'POST',
			    					success:function(cat){
			    						var ss = $.trim(cat);
			    						$('#ssp').html(ss);
			    					}
			    				});
			    				//$('#ssp').hide();
			    			}
			    			if(billtype == '3'){

			    				$.ajax({
			    					url:'get_trialrun_report.php',
			    					data:{proj_id:project,sp_id:subproject,bill_typeid:billtype,clnt_gst:client_gst,st_gst:state_gst},
			    					type:'POST',
			    					success:function(cat){
			    						var ss = $.trim(cat);
			    						$('#ssp').html(ss);
			    					}
			    				});
			    				//$('#ssp').hide();
			    			}
			    		});
			    	});

			    </script>

			    <?php if(isset($_GET['edit_id'])){ ?>
			    	<script>
			    	$(document).ready(function(){
			    		
			    		//$('#bill_type').change(function(){
			    			edit = '<?php echo $_GET['edit_id'];?>';
			    			billtype = $('#bill_type').val();
			    			project = $('#proj').val();
			    			subproject = $('#spid').val();
			    			client_gst =  $('#gst_no').val();
			    			state_gst = $('#gstn_no').val();
			    			//alert(project);
			    			if(billtype == '1'){
			    				$.ajax({
			    					url:'get_report.php',
			    					data:{proj_id:project,sp_id:subproject,bill_typeid:billtype,clnt_gst:client_gst,st_gst:state_gst,edit_id:edit},
			    					type:'POST',
			    					success:function(cat){
			    						var ss = $.trim(cat);
			    						$('#ssp').html(ss);
			    					}
			    				});
			    			}
			    			if(billtype == '2'){
			    				$.ajax({
			    					url:'get_supply_report.php',
			    					data:{proj_id:project,sp_id:subproject,bill_typeid:billtype,clnt_gst:client_gst,st_gst:state_gst,edit_id:edit},
			    					type:'POST',
			    					success:function(cat){
			    						var ss = $.trim(cat);
			    						$('#ssp').html(ss);
			    					}
			    				});
			    			}
			    			if(billtype == '3'){
			    				$.ajax({
			    					url:'get_trialrun_report.php',
			    					data:{proj_id:project,sp_id:subproject,bill_typeid:billtype,clnt_gst:client_gst,st_gst:state_gst,edit_id:edit},
			    					type:'POST',
			    					success:function(cat){
			    						var ss = $.trim(cat);
			    						$('#ssp').html(ss);
			    					}
			    				});
			    			}
			    		//});
			    	});

			    </script>
			<?php } ?>
				  <div class="col-lg-3">
					<div class="form-group"> 	
                      <label for="taskto">GST.No</label>
					 
						<input type="text" name="gst_no" class="form-control" id="gst_no" readonly value="<?php if(isset($_GET['edit_id'])) { echo $fetch_up->gst_no; } ?>">
					</div>
				  </div>
				  <div class="col-lg-3">
					<div class="form-group"> 	
                      <label for="taskto">PAN.No</label>
					  <input type="text" name="pan_no" class="form-control" id="pan_no" readonly value="<?php if(isset($_GET['edit_id'])) { echo $fetch_up->pan_no; } ?>">
						
					</div>

				  </div>
				  </div>
				  
			

				<div class="col-lg-12">
					 <div class="col-lg-3">
					<div class="form-group"> 	
                      <label for="taskto">Organisation</label>
					 <select name="billing_from" id="billing_from" class="form-control">
					 	<?php if(isset($_GET['edit_id'])){
												$edt = $_GET['edit_id'];
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.organisation FROM prj_billprint x,prj_organisation y WHERE x.id='$edt' AND x.orgn=y.id ORDER BY organisation");
												$fetch_updt = mysqli_fetch_object($sql_udpt);

													echo '<option value="'. $fetch_updt->orgn . '">' . $fetch_updt->organisation .'</option>';
											}
											?>
						<option value="">--Select Organisation--</option>
						<?php
						$sql = "SELECT id,organisation FROM prj_organisation";
						$res = mysqli_query($con,$sql);
						while ($fetch_org = mysqli_fetch_object($res)) {?>
							<option value="<?php echo $fetch_org->id;?>"><?php echo $fetch_org->organisation;?></option>
						<?php
					}
						?>
						</select> 
						
					</div>
				  </div>

				   <div class="col-lg-3">
					<div class="form-group"> 	
                      <label for="taskto">Billing From</label>
					 <select name="bill_frm" id="bill_frm" class="form-control">
					 	<?php if(isset($_GET['edit_id'])){
												$edt = $_GET['edit_id'];
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.sname,z.* FROM pur_address x,prj_state y,prj_billprint z  WHERE x.addrss_type='Billing Address' AND x.sid=y.id AND z.id='$edt' AND y.id=z.billing_from");

												$fetch_updt = mysqli_fetch_object($sql_udpt);

													echo '<option value="'. $fetch_updt->billing_from . '">' . $fetch_updt->sname .'</option>';
											
											?>
						<option value="">--Select Billing From--</option>
						<?php
						 $sql = mysqli_query($con,"SELECT x.*,y.sname FROM pur_address x,prj_state y  WHERE x.addrss_type='Billing Address' AND x.sid=y.id AND x.org_id='$fetch_up->orgn'");
						$count = mysqli_num_rows($sql);
						if($count > 0){?>
							
							<?php
						while ($fetch_sql = mysqli_fetch_object($sql)) { ?>
							<option value="<?php echo $fetch_sql->sid;?>"><?php echo $fetch_sql->sname;?></option>
						<?php

					} }
					else {  ?>
						<option value="">NO DATA Found</option>
					<?php } } ?>
						</select> 
						
					</div>
				  </div>
				    <div class="col-lg-3">
					<div class="form-group"> 	
                      <label for="taskto">GSTNO</label>
					 <input type="text" name="gstn_no" id="gstn_no" class="form-control" readonly value="<?php if(isset($_GET['edit_id'])) { echo $fetch_up->gstn_no; } ?>">
						 
						
					</div>
					<?php
					if(isset($_GET['edit_id'])){?>
						<input type="hidden" name="reqno" value="<?php if(isset($_GET['edit_id'])) { echo $fetch_up->req_no; } ?>">
					<?php
				}
					?>

				  </div>
				  <div class="col-lg-3">
					<div class="form-group"> 	
                      <label for="taskto">Date</label>
					  
						<input type="text" name="date1" class="form-control" id="date1" value="<?php echo  date('Y-m-d');?>" readonly>
					</div>
				  </div>
				  
				</div>
						<div class="col-lg-12">
					 <div class="col-lg-3">
					<div class="form-group"> 	
                      <label for="taskto">Instrument Date</label>
					  <div class='input-group date' id='datetimepicker1'>

									<input type="text" class="form-control" name="ins_date" id="ins_date" value="<?php if(isset($_GET['edit_id'])) { echo $fetch_up->ins_date; } ?>">

									<span class="input-group-addon">

	                          			<span class="glyphicon glyphicon-calendar"></span>

	                        		</span>

                    			</div>
					</div>
				  </div>
			
				  	  <div class="col-lg-3">
					<div class="form-group"> 	
                      <label for="taskto">Collection Exe</label>
					 <select name="collection_exe" id="collection_exe" class="form-control">
					 	<?php if(isset($_GET['edit_id'])){
												$edt = $_GET['edit_id'];
												$sql_udpt = mysqli_query($con,"SELECT x.*,y.fullname FROM prj_billprint x,mstr_emp y  WHERE x.id='$edt' AND x.collection_exe=y.id AND y.status='1'");
												$fetch_updt = mysqli_fetch_object($sql_udpt);

													echo '<option value="'. $fetch_updt->collection_exe . '">' . $fetch_updt->fullname .'</option>';
											}
											?>
							<option value="">--Collection Exe--</option>
						<?php
						$sqll = "SELECT id,fullname FROM mstr_emp WHERE status='1'";
						$res1 = mysqli_query($con,$sqll);
						while ($fetch_emp = mysqli_fetch_object($res1)) {?>
							<option value="<?php echo $fetch_emp->id;?>"><?php echo  $fetch_emp->fullname;?></option>
						<?php
					}
						?>

					</select> 
						
					</div>
				  </div>
			
				  <div class="col-lg-3">
					<div class="form-group"> 	
                      <label for="taskto">Bill Type</label>

					 <select name="bill_type" id="bill_type" class="form-control">
					 	<?php if(!isset($_GET['edit_id'])){ ?>
					 	<option value="">SELECT Bill Type</option>
					 	<option value="1">Work</option>
					 	<option value="2">Supply</option>
					 	<option value="3">Trial run</option>
					 	<?php } ?>

					 	<?php if((isset($_GET['edit_id'])) && ($fetch_up->bill_type == '1') ) { ?>
					 		<option value="1">Work</option>
					 	<?php } ?>
					 	<?php if((isset($_GET['edit_id'])) && ($fetch_up->bill_type == '2') ) { ?>
					 		<option value="2">Supply</option>
					 	<?php } ?>
					 	<?php if((isset($_GET['edit_id'])) && ($fetch_up->bill_type == '3') ) { ?>
					 		<option value="3">Trial Run</option>
					 	<?php } ?>
					 </select>
						 
						
					</div>
				  </div>
				    
				  </div>
				  <div class="col-lg-12">
					<div class="form-group"> 	
                      <label for="taskto">Note</label>
					 <textarea name="msg" id='msg' class="form-control" rows="7" cols="100"><?php if(isset($_GET['edit_id'])){
					 	echo $fetch_up->msg;
					 }?> </textarea>
						
					</div>

				  </div>
				   <?php if(!isset($_GET['edit_id'])){ ?>
				  	<script>
			    	$(document).ready(function(){
			    		
			    		$('#bill_frm').change(function(){

			    			var billfrm = $(this).val();
			    			billtype = $('#bill_type').val();
			    			project = $('#proj').val();
			    			subproject = $('#spid').val();
			    			client_gst =  $('#gst_no').val();
			    			state_gst = $('#gstn_no').val();
			    			
			    			orgn_id = $('#billing_from').val();
			    			if(billfrm != ''){
			    				$.ajax({
			    					url:'get_gst_state.php',
			    					data:{org_id:orgn_id,billfrm_id:billfrm},
			    					type:'POST',
			    					success:function(rat){
			    						var ss1 = $.trim(rat);

			    						$('#gstn_no').val(ss1);
			    						
			    						

			    					}
			    				});
			    				
			    			}
			    			if(billtype == '1'){
			    				//alert()
			    				$.ajax({
			    					url:'get_report.php',
			    					data:{proj_id:project,sp_id:subproject,bill_typeid:billtype,clnt_gst:client_gst,orgn:orgn_id,bill_frm:billfrm,st_gst:state_gst},
			    					type:'POST',
			    					success:function(cat){
			    						var ss = $.trim(cat);
			    						//alert(ss);
			    						$('#ssp').html(ss);
			    					}
			    				});
			    			}
			    			if(billtype == '2'){
			    				//alert()
			    				$.ajax({
			    					url:'get_supply_report.php',
			    					data:{proj_id:project,sp_id:subproject,bill_typeid:billtype,clnt_gst:client_gst,orgn:orgn_id,bill_frm:billfrm,st_gst:state_gst},
			    					type:'POST',
			    					success:function(cat){
			    						var ss = $.trim(cat);
			    						//alert(ss);
			    						$('#ssp').html(ss);
			    					}
			    				});
			    			}
			    			if(billtype == '3'){
			    				//alert()
			    				$.ajax({
			    					url:'get_trialrun_report.php',
			    					data:{proj_id:project,sp_id:subproject,bill_typeid:billtype,clnt_gst:client_gst,orgn:orgn_id,bill_frm:billfrm,st_gst:state_gst},
			    					type:'POST',
			    					success:function(cat){
			    						var ss = $.trim(cat);
			    						//alert(ss);
			    						$('#ssp').html(ss);
			    					}
			    				});
			    			}

			    		});
			    	});

			    </script>
			    	<?php } ?>
			    <?php if(isset($_GET['edit_id'])){ ?>

			    	<script>
			    	$(document).ready(function(){
			    		
			    		$('#bill_frm').change(function(){

			    			var billfrm = $(this).val();
			    			billtype = $('#bill_type').val();
			    			project = $('#proj').val();
			    			subproject = $('#spid').val();
			    			client_gst =  $('#gst_no').val();
			    			state_gst = $('#gstn_no').val();
			    			edit = '<?php echo $_GET['edit_id'];?>';
			    			orgn_id = $('#billing_from').val();
			    			if(billfrm != ''){
			    				$.ajax({
			    					url:'get_gst_state.php',
			    					data:{org_id:orgn_id,billfrm_id:billfrm},
			    					type:'POST',
			    					success:function(rat){
			    						var ss1 = $.trim(rat);
			    						$('#gstn_no').val(ss1);
			    						
			    						

			    					}
			    				});
			    				
			    			}
			    			if(billtype == '1'){
			    				//alert()
			    				$.ajax({
			    					url:'get_report.php',
			    					data:{proj_id:project,sp_id:subproject,bill_typeid:billtype,clnt_gst:client_gst,orgn:orgn_id,bill_frm:billfrm,st_gst:state_gst,edit_id:edit},
			    					type:'POST',
			    					success:function(cat){
			    						var ss = $.trim(cat);
			    						//alert(ss);
			    						$('#ssp').html(ss);
			    					}
			    				});
			    			}
			    			if(billtype == '2'){
			    				//alert()
			    				$.ajax({
			    					url:'get_supply_report.php',
			    					data:{proj_id:project,sp_id:subproject,bill_typeid:billtype,clnt_gst:client_gst,orgn:orgn_id,bill_frm:billfrm,st_gst:state_gst,edit_id:edit},
			    					type:'POST',
			    					success:function(cat){
			    						var ss = $.trim(cat);
			    						//alert(ss);
			    						$('#ssp').html(ss);
			    					}
			    				});
			    			}
			    			if(billtype == '3'){
			    				//alert()
			    				$.ajax({
			    					url:'get_trialrun_report.php',
			    					data:{proj_id:project,sp_id:subproject,bill_typeid:billtype,clnt_gst:client_gst,orgn:orgn_id,bill_frm:billfrm,st_gst:state_gst,edit_id:edit},
			    					type:'POST',
			    					success:function(cat){
			    						var ss = $.trim(cat);
			    						//alert(ss);
			    						$('#ssp').html(ss);
			    					}
			    				});
			    			}

			    		});
			    	});

			    </script>
			    <?php }?>

				</fieldset>
					
				<div class="col-lg-12" id="ssp" style="margin-top: 20px;">
						
					</div>	
					<div class="col-lg-12" id="ssp1" style="margin-top: 20px;">
						
					</div>
				<div class="col-lg-12">
					<?php
					if(isset($_POST['edit_id'])){}
					?>
				   <input type="submit" name="<?php if(isset($_GET['edit_id'])){echo "uptsksbmt";} else{echo "tsksbmt";}?>" id="tsksbmt"
				   value="<?php if(isset($_GET['edit_id'])) { echo "UPDATE"; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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

    </body>
</html>
