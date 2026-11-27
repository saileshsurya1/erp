<?php 
require_once('../auth.php'); 
require_once('../config.php'); 
?>
<!-- 
::Page Nomenclature::

# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcentry.php <self page name>
# About Page: This page is used for lc entry addition page.
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-09-08 <page creation date>
# Modification By:  <who recently modified this page>
# Modification Date:  <page modification date>
# Linked Page(s): lcentrylist.php, get_lcr_dtls.php  <pages name that link with this page>
# Database Tables: mstr_emp , fin_lce ,fin_lce_aprv ,fin_lce_aprv, fin_lce ,fin_lcr ,prj_organisation, fin_bank,mstr_emp <tables name that link with this page>
-->

<?php 
$created_by =$_SESSION['ERP_SESS_ID'];
$current_date = date("Y-m-d H:i:s");
$todaydate = date("Y-m-d");
$edt = date('d-m-Y');
$empid = $_SESSION['ERP_SESS_ID'];
$sq = mysqli_query($con,"SELECT * FROM mstr_emp WHERE id='$empid'") or die(mysqli_error($con));
while($rrs=mysqli_fetch_array($sq))
{
	$cnnn = $rrs['fullname'];
}

if(isset($_POST['submit'])) // Add query
{  
	$lcnum = $_POST['lcnum'];
	$lcrreqnum = $_POST['lcrreqnum'];
	$partyid = $_POST['partyid'];
	$orgid = $_POST['orgid'];
	$accnoid = $_POST['accnoid'];
	$amnt = $_POST['amnt'];
	$cday = $_POST['cday'];

	$issudt = date('Y-m-d',strtotime($_POST['issudt']));
	$lstshipmntdt = date('Y-m-d',strtotime($_POST['lstshipmntdt']));
	$exprdt = date('Y-m-d',strtotime($_POST['exprdt']));

	if($exprdt<$todaydate){
		$aprvsts='2';
	}else{
		$aprvsts='0';
	}
	$issuebank = $_POST['issuebank'];
	$query = mysqli_query($con,"INSERT INTO `fin_lce`(lcnum ,lcrreqnum ,partyid ,orgid ,accnoid ,amnt ,cday ,issudt ,lstshipmntdt ,exprdt ,issuebank ,dt,created_by,created_on,aprv_status) VALUES ('$lcnum', '$lcrreqnum', '$partyid', '$orgid', '$accnoid','$amnt', '$cday', '$issudt', '$lstshipmntdt', '$exprdt', '$issuebank', '$todaydate','$created_by','$current_date','$aprvsts')") or die(mysqli_error($con)); 

	$lid = mysqli_insert_id($con);
	$insertsql=mysqli_query($con,"INSERT INTO fin_lce_aprv(lce_id,aprvr_stg,aprvr_id,dt,msg,updated_on) VALUES ('$lid','$aprvsts','$created_by','$todaydate','','$todaydate')");
	if($query){
		$msg="LC Entry Submitted Successfully  ...";
	}
}


if(isset($_POST['update'])) // Add query
{
	
	$id=$_GET['id'];
	$lcnum = $_POST['lcnum'];
	$lcrreqnum = $_POST['lcrreqnum'];
	$partyid = $_POST['partyid'];
	$orgid = $_POST['orgid'];
	$accnoid = $_POST['accnoid'];
	$amnt = $_POST['amnt'];
	$cday = $_POST['cday'];

	$issudt = date('Y-m-d',strtotime($_POST['issudt']));
	$lstshipmntdt = date('Y-m-d',strtotime($_POST['lstshipmntdt']));
	$exprdt = date('Y-m-d',strtotime($_POST['exprdt']));

	$issuebank = $_POST['issuebank'];
	$query = mysqli_query($con,"UPDATE`fin_lce` SET lcnum ='$lcnum' ,lcrreqnum ='$lcrreqnum' ,partyid = '$partyid' ,orgid = '$orgid' ,accnoid = '$accnoid' ,amnt = '$amnt' ,cday = '$cday' ,issudt = '$issudt' , lstshipmntdt = '$lstshipmntdt' ,exprdt = '$exprdt' ,issuebank = '$issuebank' ,dt = '$todaydate' WHERE id='$id'") or die(mysqli_error($con));
	$qwertyqry = mysqli_query($con,"DELETE FROM `fin_lce_aprv` WHERE lce_id='$id' ") or die(mysqli_error($con));
	$insertsql=mysqli_query($con,"INSERT INTO fin_lce_aprv (lce_id,aprvr_stg,aprvr_id,dt,msg,updated_on) VALUES ('$id','0','$created_by','$todaydate','','$todaydate')");
	
	if($query){ 
		$msg="LC Entry Updated Successfully  ...";
	}
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>LC Entry : Suryam Group</title>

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
		<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
        <!-- DATETIMEPICKER CDNs -->
          <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

          <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
       
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<style>
			label{
				text-align: center;
			}
		</style>
		
<!-- Calendar -->
<script type="text/javascript" src="../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
<!-- //Calendar -->
		
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
	$(document).ready(function() { 
	  startclock ();
	});
	
	
</script>

<!-- SELECTIZE CDNs -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous"/>
        <!-- SELECTIZE CDNs -->
<script>
  if ( window.history.replaceState ) {
        window.history.replaceState(null,null,window.location.href);
    }
  </script>

<script>
    $(function(){ 
        $('#issudt,#lstshipmntdt,#exprdt').datetimepicker({format:'YYYY-MM-DD'});
    });
</script>

<script>
	$(document).ready(function(){
		// party pr_id cday esd eed
	$("#submit,#update").click(function(){
	var lcnum = $("#lcnum").val();	
	var lcrreqnum = $("#lcrreqnum").val();
	var partynm = $("#partynm").val();
	var orgnm = $("#orgnm").val();
	var dtt = $("#dtt").val();
	var issuebank = $("#issuebank").val();
	var accno = $("#accno").val();
	var eed = $("#eed").val();
	var issudt=$("#issudt").val();
	var lstshipmntdt=$("#lstshipmntdt").val();
	var exprdt=$("#exprdt").val();   
	var cday=$("#cday").val();


	var acclmt=$("#acclmt").val();
	var acclmt =parseFloat(acclmt);
	var prvamnt=$("#prvamnt").val();
	var prvamnt =parseFloat(prvamnt);
	var amnt=$("#amnt").val();
	var amount=amnt;
	var amnt=$("#amnt").val();

	var amnt =parseFloat(amnt);

var ttlsumval= +prvamnt + +amnt;
var rqvalue= acclmt-prvamnt;

//alert(" acclmt "+acclmt+" prvamnt = "+prvamnt+" amnt = "+amnt+" rqvalue = "+rqvalue)
//return false;    issudt

	if( lcnum ==''){
		alert("Enter LC No. ");
		$("#lcnum").focus();
		return false;
	}else if( lcrreqnum ==''){
		alert("Select RQ No. ");
		$("#lcrreqnum").focus();
		return false;
	}else if( issuebank ==''){
		alert("Issuing Bank Not Choosen .......");
		$("#issuebank").focus();
		return false;
	}else if( amount == '' ){
		alert("Enter Amount .... ");
		$("#amnt").focus();
		return false;
	}else if(amnt > rqvalue){
		alert("Enter Amount must be less than or equal to "+rqvalue);
		$("#amnt").focus();
		return false;
	}else if( accno ==''){
		alert("Enter Account Number .......");
		$("#accno").focus();
		return false;
	}else if( issudt == '' ){   issudt
		alert("Select Issue Date .... ");
		$("#issudt").focus();
		return false;
	}else if( eed ==''){
		alert("Enter Expire Date ......");
		$("#eed").focus();
		return false;
	}else if( lstshipmntdt == '' ){
		alert("Select Last Shipment Date .... ");
		$("#lstshipmntdt").focus();
		return false;
	}else if( exprdt == '' ){
		alert("Select Expiry Date .... ");
		$("#exprdt").focus();
		return false;
	}else if( cday == '' ){
		alert("Enter Credit Days .... ");
		$("#cday").focus();
		return false;
	}
	else
	{
		return true;
	}

	});
	});

</script>

<script>
	$(document).ready(function () {
		$('#matid').selectize({
		    sortField: 'text'
		});
	});
</script>

<script type="text/javascript">
  $(document).ready(function()
   {
    var max_fieldss      = 100; //Maximum input boxes allowed
    var wrappers         = $(".input_fields_wraps"); //Fields wrapper
    var add_buttons      = $(".add_field_buttons"); //Add button ID
    var x = 1; //initlal text box count
      $(add_buttons).click(function(e){ //on add input button click
          e.preventDefault(); //max input box allowed
              if(x < max_fieldss){ //max input box allowed
                x++;
             $(wrappers).append('<div class="col-lg-12" id="append"><div class="col-lg-4"><div class="form-group"><input type="text" name="txt[]" id="txt" class="form-control" required></div></div><div class="col-lg-2"><button class="btn btn-danger btn-xs " id="remove_field" style="margin-top:3px;">X</button></div>'); 
            //add input box
		   }		
      });

  $(wrappers).on("click","#remove_field", function(e){ //user click on remove text 
       e.preventDefault();
      $(this).closest('#append').remove();
      
    });
  });
</script>

<script>

</script>

<style>
  .glyphicon{
    line-height: 0 !important;
  }
</style>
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
                        <h4 class="page-header">LC Entry Details</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div><br>

                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
				<!-- 
				<span style="float:right;">
					<button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
				</span> -->	
				
				<span style="float:right;">
					<a href="lcentrylist.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
				</span><br><br>

				<?php 
					if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

				
					<?php 
					if(isset($_GET['id'])){
					$id=$_GET['id'];
					//echo "id = ".$id;
					$query = mysqli_query($con,"SELECT x.*, b.`bnkname`,b.`accnum`,y.`organisation`, z.`supplier_name`, a.`lcrno`, c.`fullname` FROM `fin_lce` x,`fin_lcr` a,`prj_supplier` z,`prj_organisation` y,`fin_bank` b,`mstr_emp` c  WHERE x.`lcrreqnum`=a.`id`and x.`id`='$id' and  x.`partyid`=z.`id` and x.`orgid`=y.`id` and x.`accnoid`=b.`id` and x.`created_by`= c.`id` and x.`status`='1' ORDER BY x.`id` DESC ");
					$fetcheddata = mysqli_fetch_object($query);
					} ?>
					<input type="hidden" name="rcrdid" id="rcrdid" value="<?php if(isset($_GET['id'])){ echo $id; } ?>" >
					<div class="fieldVendor">
						<div class="col-lg-12" style="padding: 20px; margin-bottom: 10px;">
							<div class="col-lg-4">
							 <div class="form-group">
							   <label for="org">LC Number</label>
							   <input type="text" name="lcnum" id="lcnum"  class="form-control" value="<?php if(isset($_GET['id'])) { echo $fetcheddata->lcnum; } ?>" placeholder="Enter LC Number..." autocomplete="off">
							 </div>
							</div>
							<div class="col-lg-4">
							 <div class="form-group">
							   <label for="org">Request Number</label>
							   <select name="lcrreqnum" id="lcrreqnum" class="form-control">
						       <?php 
								if(isset($_GET['id'])){  
									echo "<option value='$fetcheddata->lcrreqnum'>$fetcheddata->lcrno</option>";
								} ?>
							   <option value=""> --- Select RQ No. --- </option>
							   <?php 
							   	$sqlqry=mysqli_query($con,"SELECT id,lcrno FROM `fin_lcr` WHERE status='1' AND aprv_status='3'");
							   	$cnt=mysqli_num_rows($sqlqry);
							   	if($cnt>0)
							   	{
							   		while($data=mysqli_fetch_object($sqlqry)){
							   			echo "<option value='$data->id'>$data->lcrno</option>";
							   		}
							   	}else{
							   		echo "<option value='$data->id'>No Request No. Available</option>";
							   	}
							   	 ?>
							   </select>
							 </div>
							</div>
							<div class="col-lg-4">
							 <div class="form-group">
							   <label for="org">Party</label>
							   <input type="text" name="partynm" id="partynm"  class="form-control" placeholder="Party Name Here..." value="<?php if(isset($_GET['id'])){ echo $fetcheddata->supplier_name; } ?>"  readonly>
							   <input type="hidden" name="partyid" id="partyid" value="<?php if(isset($_GET['id'])){ echo $fetcheddata->partyid; } ?>" class="form-control" placeholder="Party ID Here..." readonly>
							 </div>
							</div>
							<div class="col-lg-4">
							 <div class="form-group">
							   <label for="org">Organisation</label>
							   <input type="text" name="orgnm" id="orgnm" value="<?php if(isset($_GET['id'])){ echo $fetcheddata->organisation; } ?>" class="form-control" placeholder="Organisation Name Here..." readonly>
							   <input type="hidden" name="orgid" id="orgid" value="<?php if(isset($_GET['id'])){ echo $fetcheddata->orgid; } ?>" class="form-control" placeholder="Organisation ID Here..." readonly>
							 </div>  
							</div>	<!-- -->
							<div class="col-lg-4">
							 <div class="form-group">
								<label for="org">Issuing Bank</label>
								<select name="issuebank" id="issuebank"  class="form-control">
									<?php 
										if(isset($_GET['id'])){ 
											echo "<option value='$fetcheddata->issuebank'>$fetcheddata->bnkname</option>";
											$deptmntqry=mysqli_query($con,"SELECT * FROM `fin_bank` WHERE status='1' AND orgname='$fetcheddata->orgid'");
											$deptcnt=mysqli_num_rows($deptmntqry);
											if($deptcnt>0)
											{
												echo "<option value=''>--Select Bank--</option>";
												while($data=mysqli_fetch_object($deptmntqry))
												{
													echo "<option value='$data->id'>$data->bnkname</option>";
												}
											}else{
												echo "<option>No Records Found</option>";
											}
										} ?>
									<option value="">-- Choose Issuing Bank --</option>
								</select>
							 </div>
							</div>

							<div class="col-lg-4">
							 <div class="form-group">
							   <label for="org">Account No.</label>
							   <input type="text" name="accnoshow" id="accnoshow" class="form-control" value="<?php 
								if(isset($_GET['id'])){ echo $fetcheddata->accnum; } ?>" placeholder="Account Number Here ...." readonly>
								<input type="hidden" name="accnoid" id="accnoid" class="form-control" value="<?php 
								if(isset($_GET['id'])){ echo $fetcheddata->accnoid; } ?>" placeholder="Account ID Here ...." readonly>
							 </div>  
							</div>

							<div class="col-lg-4">
							 <div class="form-group">
							   <label for="org">A/C Limit</label>
								<div class="input-group">
									<span class="input-group-addon"><i class="fa fa-rupee"></i></span>   
									<input type="text" step="0.01" name="acclmt" id="acclmt" class="form-control" placeholder="9699.99" value="<?php 
								if(isset($_GET['id'])){ echo $fetcheddata->amnt; } ?>" autocomplete="off" onkeypress="return ssd(this, event);" readonly>
								</div>
							 </div>
							</div>


							<div class="col-lg-4">
							 <div class="form-group">
							   <label for="org">Limit Already Entered</label>
								<div class="input-group">
									<span class="input-group-addon"><i class="fa fa-rupee"></i></span>   
									<input type="text" step="0.01" name="prvamnt" id="prvamnt" class="form-control" placeholder="9699.99" value="<?php 
								if(isset($_GET['id'])){ echo $fetcheddata->amnt; } ?>" autocomplete="off" onkeypress="return ssd(this, event);" readonly>
								</div>
							 </div>  
							</div>

							<div class="col-lg-4">
							 <div class="form-group">
							   <label for="org">Amount</label>
								<div class="input-group">
									<span class="input-group-addon"><i class="fa fa-rupee"></i></span>   
									<input type="text" step="0.01" name="amnt" id="amnt" class="form-control" placeholder="9699.99" value="<?php 
								if(isset($_GET['id'])){ echo $fetcheddata->amnt; } ?>" autocomplete="off" onkeypress="return ssd(this, event);">
								</div>
							 </div>  
							</div>

							


							<div class="col-lg-4">
								<div class="form-group">
									<label for="ltr_ctg_nm">Issuing Date :</label>
									<div class="input-group">
									<input type="text" name="issudt" placeholder="Select Issuing Date" id="issudt" class="form-control" value="<?php if(isset($_GET['id'])) { echo $fetcheddata->issudt; } ?>" >
									<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
									</div>
								</div>
							</div>
							<!-- 3rd repeat here -->
							<div class="col-lg-4">
								<div class="form-group">
									<label for="ltr_ctg_nm">Last Shipment Date :</label>
									<div class="input-group">
									<input type="text" value="<?php if(isset($_GET['id'])) { if($fetcheddata->lstshipmntdt!="0000-00-00"){ echo $fetcheddata->lstshipmntdt; }else{ echo ""; } } ?>" class="form-control" name="lstshipmntdt"  placeholder="Select Valid From Date" id="lstshipmntdt">
									<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
									</div>
								</div>
							</div>
							<div class="col-lg-4" id="vldupto">
								<div class="form-group">
									<label for="ltr_ctg_nm">Expiry Date :</label>
									<div class="input-group">
									<input type="text" name="exprdt" id="exprdt"  value="<?php if(isset($_GET['id'])) { if($fetcheddata->exprdt!="0000-00-00"){ echo $fetcheddata->exprdt; }else{ echo ""; } } ?>" class="form-control" placeholder="Select Valid Upto Date">
									<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
									</div>
								</div>
							</div>
							<div class="col-lg-4">
							 <div class="form-group">
							   <label for="cday">Credit Days</label>
						       <input type="text" name="cday" id="cday" class="form-control" value="<?php 
								if(isset($_GET['id'])){ echo $fetcheddata->cday; } ?>" placeholder="Enter Only Numbers ...." autocomplete="off" onkeypress="return isNumberKey(event);">
							 </div>
							</div>

						</div>
				<div class="col-lg-12"><br>
     		     <input type="submit" name="<?php if(isset($_GET['id'])){ echo "update"; }else{ echo "submit"; } ?>" id="<?php if(isset($_GET['id'])){ echo "update"; }else{ echo "submit"; } ?>" value="<?php if(isset($_GET['id'])){ echo "UPDATE"; }else{ echo "SUBMIT"; } ?>" class="btn btn-success mr-2" style="float:right;">
				</div>                              
			</form>
				<p style="padding-top:20px;">&nbsp;</p>
			<!-- //Body Ends Here  -->    	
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
<script type="text/javascript">
$("#lcrreqnum").change(function(){
      var reqnumber = $("#lcrreqnum").val();      
      if( reqnumber != ''){
        $.ajax(
        {
          url:"get_lcr_dtls.php",
          data:{reqnumber:reqnumber},
          type:'POST',
          success:function(hulk)
          {
            var sd = $.trim(hulk);
            var str = sd;
            var orderinfo = str.split("*"); // partynm partyid orgnm orgid issuebank
            document.getElementById("orgid").value = orderinfo[0];
            document.getElementById("orgnm").value = orderinfo[1];
            document.getElementById("partyid").value = orderinfo[2];
            document.getElementById("partynm").value = orderinfo[3];
            $("#issuebank").html(orderinfo[4]);
          }
        });
      }else{
      	document.getElementById("orgid").value = '';
        document.getElementById("orgnm").value = '';
        document.getElementById("partyid").value = '';
        document.getElementById("partynm").value = '';
        $("#issuebank").html(orderinfo[4]);
      } 
  })

  $("#issuebank").change(function(){
      var issuebank = $("#issuebank").val();
      var orgid=$("#orgid").val();
      if( issuebank != '')
      {
        $.ajax(
        {
          url:"get_lcr_dtls.php",
          data:{issuebank:issuebank,orgid:orgid},
          type:'POST',
          success:function(hulk)
          {
            var sd = $.trim(hulk);
            var str = sd;
            var acc=str.split("*");
            //alert(str);
            document.getElementById("accnoshow").value = acc[0];
            document.getElementById("accnoid").value = acc[1];  // acclmt  prvamnt
            document.getElementById("acclmt").value = acc[2];
            document.getElementById("prvamnt").value = acc[3];
          }
        });
      }else{
	      	document.getElementById("accnoshow").value = '';
	      	document.getElementById("accnoid").value = '';
	      	document.getElementById("acclmt").value = '';
	        document.getElementById("prvamnt").value = '';
      }      
  }) 

	function ssd(txt, evt) {   
	var charCode = (evt.which) ? evt.which : evt.keyCode;
		if (charCode == 46) {
		//Check if the text already contains the . character
		if (txt.value.indexOf('.') === -1) {
			return true;
		} else {
			return false;
		}
		} else{

		if (charCode > 31 && (charCode < 48 || charCode > 57))
			return false;
		}
		return true;
	}

$(function() {
$("#reqnum").chosen();
$("#lcrreqnum").chosen();
$("#perpose").chosen();
$("").chosen();
$("#pr_id").chosen();
});

function isNumberKey(evt){
    var charCode = (evt.which) ? evt.which : evt.keyCode
    return !(charCode > 31 && (charCode < 48 || charCode > 57));
}
</script>

    </body>
</html>
