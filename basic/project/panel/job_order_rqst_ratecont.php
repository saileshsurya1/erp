<?php 

error_reporting(0);

require_once('../../auth.php');

require_once('../../config.php'); 

require_once('function.php'); ?>

<!-- 

::Page Nomenclature::



# Module Name: Project Module <Module name for which is it used>

# Page Name: job_order_rqst.php <self page name>

# About Page: This page is used to raise Job Order.

        

# Creation By: Saheb Chakraborty 

# Creation Date: 2020-07-20



# Modification By: Prabhat Pani 

# Modification Date: 2021-08-11



# Linked Page(s): vend_dtls.php, getdtls.php, getsubproj.php, getdtls_edit.php, getdtls_delete.php, getworkdtls.php, save_order_req.php

# Database Tables: prj_joborder_req, prj_joborder_req_dtls



-->

<?php 

$ssid = $_SESSION['ERP_SESS_ID'];



$_SESSION['UNIQUE'] = rand(10000000,99999999);



$cdt = date('Y-m-d');



$qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$ssid'");

$res = mysqli_fetch_object($qry);

$m_ref = $res->mstr_ref_id;

if($m_ref == 0){

$fetch_emp = mysqli_query($con,"SELECT x.fullname,y.employee_id FROM mstr_emp x, hr_employee_service_register y, hr_department z WHERE x.id=y.emp_name AND x.id='$ssid' AND z.id=y.department_id");

           

} else {



$fetch_emp = mysqli_query($con,"SELECT x.fullname,y.employee_id  FROM mstr_emp x, hr_employee_service_register y, hr_department z WHERE x.mstr_ref_id=y.ref_id AND y.ref_id='$m_ref' AND z.id=y.department_id");

                                                   

}



while($frow = mysqli_fetch_object($fetch_emp))

{

	$empnm = $frow->fullname;

	$empid = $frow->emp_cre_id;

}







$joid = "";

if(isset($_GET['joid']))

{

	$joid = $_GET['joid'];

}





if(isset($_POST['submit'])) 

{



	$created_on = date('Y-m-d', strtotime($_POST['dt']));

	$random = date("Ymdhis");

	$organization = $_POST['organization'];

	$req_by = $_POST['req_by'];

	$code = $_POST['code'];

	$st = $_POST['st'];

	$ven_nm = $_POST['ven_nm'];

	$ven_code = $_POST['ven_code'];

	$account_no = $_POST['account_no'];

	$contact_nm = $_POST['contact_nm'];

	$addrs = $_POST['addrs'];

	$bnk_nm = $_POST['bnk_nm'];

	$design = $_POST['design'];

	$pin = $_POST['pin'];

	$branch_addr = $_POST['branch_addr'];

	$mob = $_POST['mob'];

	$gst_no = $_POST['gst_no'];

	$ifsc = $_POST['ifsc'];

	$emal = $_POST['emal'];

	$pan = $_POST['pan'];

	$alternet_mob = $_POST['alternet_mob'];  

	$proj_nm = $_POST['proj_nm']; 

	$ref = mysqli_real_escape_string($con,$_POST['ref']); 

	$sub = mysqli_real_escape_string($con,$_POST['sub']); 

	$spcl_cls = mysqli_real_escape_string($con,$_POST['spcl_cls']);

	$wrk_dur = mysqli_real_escape_string($con,$_POST['wrk_dur']);

	$load_chrg = mysqli_real_escape_string($con,$_POST['load_chrg']);

	$joborder_type = $_POST['joborder_type'];
	$currency_id = $_POST['currency_id'];

	

	$query = "INSERT INTO prj_joborder_req(proj_id,dt,orgn,req_by,emp_code,state,vendor,vendor_code,account_no,contact_nm,addr,bank_nm,desg,pin,brnch_addr,mobile,gst_no,ifsc,email,pan,alternet_mob,uniqval,ref,sub,spcl_cls,work_durn,load_chrg,joborder_type,currency) VALUES ('$proj_nm','$created_on', '$organization', '$req_by', '$code', '$st', '$ven_nm' , '$ven_code','$account_no', '$contact_nm', '$addrs', '$bnk_nm', '$design', '$pin', '$branch_addr', '$mob','$gst_no', '$ifsc', '$emal', '$pan', '$alternet_mob', '$random', '$ref', '$sub','$spcl_cls','$wrk_dur','$load_chrg','$joborder_type','$currency_id')";



	$sql = mysqli_query($con , $query);

	

	

	$lstid = mysqli_insert_id($con);

	 

	mysqli_query($con,"update prj_joborder_req set job_req_no='$lstid' where id='$lstid'") or die($con);



	if($sql){



	$cnt = count($_POST['spj']);

	for ($i=0; $i <$cnt ; $i++) 

	{



	  //$tempid = $row->id;

	  $sub_proj_id = $_POST['spj'][$i];

	  $work_descp = $_POST['desc'][$i];

	  $ssc_code = $_POST['sac_code'][$i];

	  $bm = $_POST['bm_id'][$i];

	  $qty = $_POST['qt'][$i];

	  $uom = $_POST['uom'][$i];

	  $unit_price = $_POST['unt_prc'][$i];

	  $total_amnt = $_POST['total_amnt'][$i];

	  $gst_percent = $_POST['gst_percnt'][$i];

	  $gstval = $_POST['gst_val'][$i];

	  $total = $_POST['tot_val'][$i];

	  

	mysqli_query($con,"insert into prj_joborder_req_dtls(sub_proj_id,uniqcode,work_descp,ssc_code,bm,qty,uom,unit_price,total_amnt,gst_percent,gstval,total) values('$sub_proj_id','$random','$work_descp','$ssc_code','$bm','$qty','$uom','$unit_price','$total_amnt','$gst_percent','$gstval','$total')") or die(mysqli_error($con));	

	}

}

	

	mysqli_query($con,"delete from prj_joborder_req_temp");

	



	if ($sql) {

		$msg="Job Order Request Generated Successfully.";

		include_once('Telegram/server/JobRqstTlgrm.php'); // Telegram Notification

		//header( "refresh:3;url=view_orders.php" );

	}

}



if(isset($_POST['update'])) 

{

   

    $prjid = $_POST['prjid'];

	$created_on = date('Y-m-d', strtotime($_POST['dt']));

	$random = date("Ymdhis");

	$organization = $_POST['organization'];

	$req_by = $_POST['req_by'];

	$code = $_POST['code'];

	$st = $_POST['st'];

	$ven_nm = $_POST['ven_nm'];

	$ven_code = $_POST['ven_code'];

	$account_no = $_POST['account_no'];

	$contact_nm = $_POST['contact_nm'];

	$addrs = $_POST['addrs'];

	$bnk_nm = $_POST['bnk_nm'];

	$design = $_POST['design'];

	$pin = $_POST['pin'];

	$branch_addr = $_POST['branch_addr'];

	$mob = $_POST['mob'];

	$gst_no = $_POST['gst_no'];

	$ifsc = $_POST['ifsc'];

	$emal = $_POST['emal'];

	$pan = $_POST['pan'];

	$alternet_mob = $_POST['alternet_mob'];

	$proj_nm = $_POST['proj_id'];

	$ref = mysqli_real_escape_string($con,$_POST['ref']); 

	$sub = mysqli_real_escape_string($con,$_POST['sub']); 

	$spcl_cls = mysqli_real_escape_string($con,$_POST['spcl_cls']);

	$wrk_dur = mysqli_real_escape_string($con,$_POST['wrk_dur']);

	$load_chrg = mysqli_real_escape_string($con,$_POST['load_chrg']);

	

	

	$query = mysqli_query($con,"update prj_joborder_req set proj_id='$proj_nm', dt='$created_on', orgn='$organization', req_by='$req_by', emp_code='$code', state='$st', vendor='$ven_nm', vendor_code='$ven_code', account_no='$account_no', contact_nm='$contact_nm', addr='$addrs', bank_nm='$bnk_nm', desg='$design', pin='$pin', brnch_addr='$branch_addr', mobile='$mob', gst_no='$gst_no', ifsc='$ifsc', email='$emal', pan='$pan', alternet_mob='$alternet_mob', ref='$ref', sub='$sub', spcl_cls = '$spcl_cls', work_durn = '$wrk_dur', load_chrg = '$load_chrg' where id='$prjid'");



	if ($query) {

		$msg="Job Order Request Update Successfully.";

		//header( "refresh:3;url=view_orders.php" );

	}

}

?>







<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       

        <title><?php if(isset($_GET['joid'])) { echo "Update Job Order Request For rate contract:"; } else { echo "Job Order Request For rate contract:" ;} ?>  Suryam Group</title>



        <!-- Bootstrap Core CSS -->

        <link href="../../css/bootstrap.min.css" rel="stylesheet">



        <!-- MetisMenu CSS -->

        <link href="../../css/metisMenu.min.css" rel="stylesheet">



        <!-- Timeline CSS -->

        <link href="../../css/timeline.css" rel="stylesheet">



        <!-- Custom CSS -->

        <link href="../../css/startmin.css" rel="stylesheet">



        <!-- Morris Charts CSS -->

        <link href="../../css/morris.css" rel="stylesheet">



        <!-- Custom Fonts -->

        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">



        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

        <!--[if lt IE 9]>

        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

        <![endif]-->

		

		 <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>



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

	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>	

<!-- Calendar -->

<script type="text/javascript" src="../../calendar/datepicker.js"></script>

<link rel="stylesheet" type="text/css" href="../../calendar/datepicker.css"/>

<!-- //Calendar -->

		

<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>

	$(document).ready(function() { 

	  startclock ();

	  $('#ven_nm,#proj_nm').selectize({

        sortField: 'text'

      });

	  getSub();

	  getedtdtls2();

	})

</script>



<script>

  $(document).keypress(

  function(event){

    if (event.which == '13') {

      event.preventDefault();

    }

});

</script>

<script>

    if ( window.history.replaceState ) {

        window.history.replaceState( null, null, window.location.href );

    }

</script>

<script>

$(document).ready(function(){

	$('#submit').hide();

	$('#ven_nm').change(function(){

		var ven_nm = $('#ven_nm').val();

		$('#vndtls').load('vend_dtls.php?id='+ven_nm).fadeIn('fast');

	});

	

	$('#showall').click(function(){

		$('#submit').show();

	$('#loaddtls').load('getdtls.php?job_type='+<?php echo $_GET['job_type']?>).fadeIn('fast');

    });

});

</script>

<script>

	// Form Validation

	$(document).ready(function(){

		

	$("#submit").click(function(){

		

	/*	organization req_by code st ven_nm ven_code account_no

 contact_nm addrs bnk_nm design pin branch_addr

 mob gst_no ifsc emal pan  alternet_mob proj_nm  subproj  */

		

		

		

		

	var organization = $("#organization").val();

	var req_by = $("#req_by").val();

	var code = $("#code").val();

	var st = $("#st").val();

	var ven_nm = $("#ven_nm").val();

	var ven_code = $("#ven_code").val();

	var account_no = $("#account_no").val();

	var contact_nm = $("#contact_nm").val();

	var addrs = $("#addrs").val();

	var bnk_nm = $("#bnk_nm").val();

	var design = $("#design").val();

	var pin = $("#pin").val();

	var branch_addr = $("#branch_addr").val();

	var mob = $("#mob").val();

	var gst_no = $("#gst_no").val();

	var ifsc = $("#ifsc").val();

	var emal = $("#emal").val();

	var pan = $("#pan").val();

	var alternet_mob = $("#alternet_mob").val();

	var ref = $("#ref").val();

	var sub = $("#sub").val();

	var proj_nm = $("#proj_nm").val();

	var subproj = $("#subproj").val();





	if( organization ==''){

	$("#organization").css("border","2px solid #ec1313");

	alert("Select organization ........");

	$("#organization").focus();

	return false;

	}

	else if( req_by ==''){

	$('#organization').css("border","1px solid #D3D3D3");



	$("#req_by").css("border","2px solid #ec1313");

	alert("Requested by ......");

	$("#req_by").focus();

	return false;

	}

	/*else if( code ==''){

	$('#organization,#req_by').css("border","1px solid #D3D3D3");



	$("#code").css("border","2px solid #ec1313");

	alert("Enter employee code.......");

	$("#code").focus();

	return false;

	}*/

	else if( st ==''){

	$('#organization,#req_by,#code').css("border","1px solid #D3D3D3");



	$("#st").css("border","2px solid #ec1313");

	alert("Select state.........");

	$("#st").focus();

	return false;

	}

	else if( ven_nm ==''){

	$('#organization,#req_by,#code,#st').css("border","1px solid #D3D3D3");



	$("#ven_nm").css("border","2px solid #ec1313");

	alert("Select vendor name.......");

	$("#ven_nm").focus();

	return false;

	}	

	else if( ref ==''){

	$('#organization,#req_by,#code,#st,#ven_nm,#ven_code,#account_no,#contact_nm,#addrs,#bnk_nm,#design,#pin,#mob,#gst_no,#emal,#pan').css("border","1px solid #D3D3D3");



	$("#ref").css("border","2px solid #ec1313");

	alert("Enter reference no .....");

	$("#ref").focus();   

	return false;

	}

	else if( sub ==''){

	$('#organization,#req_by,#code,#st,#ven_nm,#ven_code,#account_no,#contact_nm,#addrs,#bnk_nm,#design,#pin,#mob,#gst_no,#emal,#pan,#ref').css("border","1px solid #D3D3D3");



	$("#sub").css("border","2px solid #ec1313");

	alert("Enter subject .....");

	$("#sub").focus();

	return false;

	}

	else if( proj_nm ==''){

	$('#organization,#req_by,#code,#st,#ven_nm,#ven_code,#account_no,#contact_nm,#addrs,#bnk_nm,#design,#pin,#mob,#gst_no,#emal,#pan,#ref,#sub').css("border","1px solid #D3D3D3");



	$("#proj_nm").css("border","2px solid #ec1313");

	alert("Select project .....");

	$("#proj_nm").focus();

	return false;

	}

	else if( subproj ==''){

	$('#organization,#req_by,#code,#st,#ven_nm,#ven_code,#account_no,#contact_nm,#addrs,#bnk_nm,#design,#pin,#mob,#gst_no,#emal,#pan,#ref,#sub,#proj_nm').css("border","1px solid #D3D3D3");



	$("#subproj").css("border","2px solid #ec1313");

	alert("Select sub-project .....");

	$("#subproj").focus();

	return false;

	}

	

	else {

		return true;

	}



	});

	});



</script> 

<script>
$(document).ready(function() {
	 	 $("#currency_id").change(function() {   
			  var currency = $("#currency_id").val();
                if(currency == '1'){ $(".currency").html('<i class="fa fa-rupee"></i>'); $("#currency").val(1);}				
                else if(currency == '2'){ $(".currency").html('<i class="fa fa-usd"></i>');$("#currency").val(2);}               
                else if(currency == ''){
                   $(".currency").html('<i class="fa fa-rupee"></i>');
                   $("#currency").val(1);
                }
			  });

	 });

function getSub()

{ 



   var projval = document.getElementById('proj_nm').value;

   

	    $('#sub_projdiv').load('getsubproj.php?proj='+projval).fadeIn('fast');

		$('#loadwork').hide();	

		$('#svbtn').css('display','none');



}



function getedtdtls2()

{

	if (document.getElementById('unqidd') != null) {

    var unqidd = document.getElementById('unqidd').value;

    var job_type = document.getElementById('joborder_type').value;

    }

	

		$('#getedtdtls').load('getdtls_edit.php?unqi='+unqidd+'&job_type='+job_type).fadeIn('fast');

}



function rcDelete(rcid)

{

	$('#getedtdtls').load('getdtls_delete.php?rcid='+rcid).fadeIn('fast');

}



function getWorkdtls()

{

	var unqi ="";

	var projval = document.getElementById('proj_nm').value;

	var subproj = document.getElementById('subproj').value;
	var currency_id = document.getElementById('currency_id').value;

	if (document.getElementById('unqidd') != null) {

    var unqi = document.getElementById('unqidd').value;

    }

	

	

	

	if(subproj != "" && projval!="")

	{

		if(unqi == "")

		{

			

			$('#loadwork').load('getworkdtls_ratecont.php?proj='+projval+'&subproj='+subproj+'&currency_id='+currency_id).fadeIn('fast');

			$('#showall').css('display','block');	

		    $('#svbtn').css('display','block');	

		}

		else

		{

			

		   $('#loadwork').load('getworkdtls_ratecont.php?proj='+projval+'&subproj='+subproj+'&unqis='+unqi).fadeIn('fast');

		   $('#svbtn').css('display','block');

		   

		}

	}

	else

	{



		$('#loadwork').hide();	

		$('#svbtn').css('display','none');

		$('#showall').css('display','none');	

		 

	}



	

}



</script>



<script>

    $(function () {

        $('#dt').datetimepicker({format:'YYYY-MM-DD'});

    });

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

               

			   <?php require_once('../../header.php'); // include Header Portion ?>

               

			   <?php require_once('../../menu.php'); // include Menu Portion ?>

              

            </nav>



                <div id="page-wrapper">

				<div class="row">

				<div class="col-lg-12">

				 <span style="float:right;margin-top: 40px;">

                    <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>

                    </span>

				</div>

				

                <div class="col-lg-12">

	                <h4 class="page-header">

					<?php if(isset($_GET['joid'])) { echo "Update Job Order Request For rate contract :"; } else { echo "Job Order Request For rate contract :" ;} ?>

					</h4> 

				</div>

			   </div>



                

			   <form name="form" method="post">

                <!-- /.row -->

             <div class="row">

                <!-- Body Starts Here -->    

			<?php if(isset($msg)) { echo "<i style=color:#008000;>".$msg."</i>"; } ?>		

			<?php 

			if(!isset($_GET['joid'])) 

			{

			?>



                  	<div class="fieldVendor">

						<div class="col-lg-12">

				

				



							<div class="col-lg-2"> 

								<div class="form-group">

									<label><b>Date</b></label>

									<input type="text" name="dt" id="dt" readonly class="form-control" value="<?php echo $cdt; ?>">

								</div>

							</div>

							

								<div class="col-lg-2"> 

								<div class="form-group">

									<label><b>Organisation</b></label>

									<select name="organization" id="organization" class="form-control">

									<option value="">---Select---</option>

									<?php 

									$fetch_org = mysqli_query($con,"select * from prj_organisation where status='1'") or die(mysqli_error($con));

									while($ro_org = mysqli_fetch_object($fetch_org))

									{

										$organisation_nm = $ro_org->organisation;

										$organisation_id = $ro_org->id;

										

										?>

										<option value="<?php echo $organisation_id; ?>"><?php echo $organisation_nm; ?></option>

										<?php

									}

									?>

									</select>

								</div>

							</div>





							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Req By.</b></label>

									<input type="text" readonly name="req_by" id="req_by" class="form-control" value="<?php echo $empnm; ?>">

								</div>

							</div>





							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Code</b></label>

									<input type="text" readonly name="code" id="code" class="form-control" placeholder="Enter Employee ID" value="<?php echo $empid; ?>">

								</div>

							</div>





							<div class="col-lg-2">

								<div class="form-group">

									<label><b>State</b></label>

									<select name="st" id="st" class="form-control">

									<option value="">---Select---</option>

									<?php 

									$fetch_state = mysqli_query($con,"select * from prj_state where status='1'") or die(mysqli_error($con));

									while($ro_st = mysqli_fetch_object($fetch_state))

									{

										$sname = $ro_st->sname;

										$st_id = $ro_st->id;

										

										?>

										<option value="<?php echo $st_id; ?>"><?php echo $sname; ?></option>

										<?php

									}

									?>

									</select>

								</div>

							</div>





							<div class="col-lg-2">  

								<div class="form-group">

									<label><b>Vendor/Firm Name</b></label>

									<select name="ven_nm" id="ven_nm" class="form-control">

									<option value="">---Select---</option>

									<?php 

									$fetch_vend = mysqli_query($con,"select * from prj_vendor where status='1'") or die(mysqli_error($con));

									while($ro_vnd = mysqli_fetch_object($fetch_vend))

									{

										$vendor_name = $ro_vnd->vendor_name;

										$vendor_id = $ro_vnd->id;

										

										?>

										<option value="<?php echo $vendor_id; ?>"><?php echo $vendor_name; ?></option>

										<?php

									}

									?>

									</select>

								</div>

							</div>



                           <div id="vndtls">

						   

							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Firm / Vendor Code</b></label>

									<input type="text" readonly name="ven_code" id="ven_code" class="form-control">

								</div>

							</div>





							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Account No.</b></label>

									<input type="number" readonly name="account_no" id="account_no" class="form-control">

								</div>

							</div>





							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Contact Name</b></label>

									<input type="text" readonly name="contact_nm" id="contact_nm" class="form-control" >

								</div>

							</div>





							<div class="col-lg-6">

								<div class="form-group">

									<label><b>Address</b></label>

									<textarea readonly name="addrs" id="addrs" class="form-control" ></textarea>

								</div>

							</div>





							<div class="col-lg-2">

								<div class="form-group"> 

									<label><b>Bank Name</b></label>

									<input type="text" readonly name="bnk_nm" id="bnk_nm" class="form-control" >

								</div>

							</div>





							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Designation</b></label>

									<input type="text" readonly name="design" id="design" class="form-control" >

								</div>

							</div>



							

							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Pin</b></label>

									<input type="text" readonly name="pin" id="pin" class="form-control" >

								</div>

							</div>





							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Branch Address</b></label>

									<input type="text" readonly name="branch_addr" id="branch_addr" class="form-control" >

								</div>

							</div>

							

							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Mobile No.</b></label>

									<input type="number" readonly name="mob" id="mob" class="form-control" >

								</div>

							</div>

							

							<div class="col-lg-2">

								<div class="form-group">

									<label><b>GSTIN No.</b></label>

									<input type="text" readonly name="gst_no" id="gst_no" class="form-control" >

								</div>

							</div>

							

							<div class="col-lg-2">

								<div class="form-group">

									<label><b>IFSC Code</b></label>

									<input type="text" readonly name="ifsc" id="ifsc" class="form-control" >

								</div>

							</div>

							

							<div class="col-lg-2">

								<div class="form-group">

									<label><b>E-Mail</b></label>

									<input type="text" readonly name="emal" id="emal" class="form-control" >

								</div>

							</div>

							

							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Pan No.</b></label>

									<input type="text" readonly name="pan" id="pan" class="form-control">

								</div>

							</div>

							

								<div class="col-lg-2">

								<div class="form-group">

									<label><b>Alternate Mobile</b></label>

									<input type="number" readonly name="alternet_mob" id="alternet_mob" class="form-control">

								</div>

							</div>

							

							

							

							</div>

							

							<div class="col-lg-4">

								<div class="form-group">

									<label><b>Reference</b></label>

									<input type="text" name="ref" id="ref" class="form-control">

								</div>

							</div>  



							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Work Duration (in Days)</b></label>

									<input type="text" name="wrk_dur" id="wrk_dur" class="form-control" placeholder="Enter Duration in Days">

								</div>

							</div>



							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Loading & Unloading Charges</b></label>

									<input type="text" name="load_chrg" id="load_chrg" class="form-control" placeholder="Enter Loading & Unloading Charges">

								</div>

							</div>

							

							<div class="col-lg-4">

								<div class="form-group">

									<label><b>Subject</b></label>

									<textarea name="sub" id="sub" class="form-control"></textarea>

								</div>

							</div>



							<div class="col-lg-4">

								<div class="form-group">

									<label><b>Special Clause</b></label>

									<textarea name="spcl_cls" id="spcl_cls" class="form-control"></textarea>

									<input type='hidden' name="joborder_type" id="joborder_type" value="<?php echo $_GET['job_type']; ?>">

								</div>

							</div>


							<div class="col-lg-12">
								<div class="col-lg-4">
								<div class="form-group">
									<label><b>Cureency</b></label>
									<select name="currency_id" id="currency_id" class="form-control" required="">
                                    <option value="">--Select--</option>
                                    <?php 
                                    $get_cur = mysqli_query($con,"select * from mstr_currency");
                                    $i=1;
                                   while($getres = mysqli_fetch_object($get_cur)){

                                   	echo" <option value='$getres->id'>$getres->currency($getres->currency_code)</option>";


                                   	$i++;
                                   }


                                    ?>
				             
                                   </select>
								</div>
							</div>
							</div>
							





					</div>	

					

					      <div class="col-lg-12" style="padding-top:15px;">

					

											

					     </div>	



	                      <div class="col-lg-12">

						

							<div class="col-lg-4">

								<div class="form-group">

									<label><b>Project Name.</b></label>

									<select name="proj_nm" id="proj_nm" class="form-control" onchange="getSub()">

									<option value="">---Select---</option>

									<?php

									$sqll = mysqli_query($con,"select * from prj_project where status = '1'") or die(mysqli_error($con));

									while($ro = mysqli_fetch_object($sqll))

									{

										$id = $ro->id;

										$pname = $ro->pname;

										?>

										<option value='<?php echo $id; ?>'><?php echo $pname; ?></option>

										<?php

									}	

									?>

									</select>          

								</div>

							</div>	



                            <div class="col-lg-4">

								<div class="form-group">

									<label><b>Sub Project Name.</b></label>

									<div id="sub_projdiv">

									<select name="subproj" id="subproj" class="form-control">

									<option value="">---Select---</option>

									</select>

									</div>

								</div>

							</div>	

							

							

							

							 

							

                            <div id="showbt">

                               <div class="col-lg-4" style="text-align:right;padding-top:23px;">

							<div class="form-group">

							

							<input type="button" value="Show all" id="showall" class="btn btn-primary" style="display:none;">

							

							</div>

							</div>

							</div>

							

					     </div>	

						 

						   <div class="col-lg-12" style="padding-top:25px;">

					

											

					        </div>	

							

						  

							 <div class="col-lg-12">

							 <div id="loadwork">

							  </div>

							 



							 <div class="col-lg-12" style="text-align:right;">

							<div class="form-group" id="svbtn" style="display:none;">

							 <button type="button" name="save" id="save" style="text-align:center;" class="btn btn-success">SAVE</button>

							</div>

							</div>

							

							 

							 </div>	

							 

							 

							 

							 

				<script>

					$(document).on('click','#save',function(e) {

						$('#loaddtls').load('getdtls.php?job_type'+<?php echo $_GET['job_type']; ?>).fadeIn('fast');

					    var data = $("#loadwork").find('*').serialize();

					   

					    $.ajax({

					        data: data,

					        type: "POST",

					        url: "save_order_req.php",

					        success: function(e){

					            alert("Data Submitted Successfully");

									$('#loadwork').hide();

		                            $('#svbtn').css('display','none');

					        }

						});

					});

				</script>

						 

						<div class="col-lg-12">

					     	<div id="loaddtls">

					     	</div>	

					    </div>	

				 <!-- //Body Ends Here -->    	

                </div>

				

			<div class="col-lg-12" style="text-align:right;">

				<div class="form-group">

			 		<input type="submit" name="submit" id="submit" value="SUBMIT" style="text-align:center;" class="btn btn-info">

				</div>

			</div>

			

			<?php 

			}

			if(isset($_GET['joid']))

			{

				

				$result = mysqli_query($con,"select * from prj_joborder_req where id='$joid'"); 

				while($fetchp=mysqli_fetch_object($result))

					{

						$prjid = $fetchp->id;

						$dt = $fetchp->dt;

						$orgn = $fetchp->orgn;

						$state = $fetchp->state;

						$vendor = $fetchp->vendor;

						$vendor_code = $fetchp->vendor_code;

						$account_no = $fetchp->account_no;

						$contact_nm = $fetchp->contact_nm;

						$addr = $fetchp->addr;

						$bank_nm = $fetchp->bank_nm;

						$desg = $fetchp->desg;

						$pin = $fetchp->pin;

						$brnch_addr = $fetchp->brnch_addr;

						$mobile = $fetchp->mobile;

						$gst_no = $fetchp->gst_no;

						$ifsc = $fetchp->ifsc;

						$email = $fetchp->email;

						$pan = $fetchp->pan;

						$alternet_mob = $fetchp->alternet_mob;

						$proj_id = $fetchp->proj_id;

						//$unqi = $fetchp->uniqval;

						$unqidd = $fetchp->uniqval;

						$ref = $fetchp->ref;

						$sub = $fetchp->sub;

						$spcl_cls = $fetchp->spcl_cls;

						$work_durn = $fetchp->work_durn;

						$load_chrg = $fetchp->load_chrg;

						$job_type = $fetchp->joborder_type;

						

						//$dts = date('d-m-Y',strtotime($dt));

						

					}

				?>

				          	<div class="fieldVendor">

						<div class="col-lg-12">

				

				



							<div class="col-lg-2"> 

								<div class="form-group">

									<label><b>Date</b></label>

									<input type="text" name="dt" id="dt" readonly class="form-control" value="<?php echo $dt; ?>">

								</div>

							</div>

							<input type="hidden" name="unqidd" id="unqidd" value="<?php echo $unqidd; ?>">

							

								<div class="col-lg-2">

								<div class="form-group">

									<label><b>Organisation</b></label>

									<select name="organization" id="organization" class="form-control">

									<option value="">---Select---</option>

									<?php 

									$fetch_org = mysqli_query($con,"select * from prj_organisation where status='1'") or die(mysqli_error($con));

									while($ro_org = mysqli_fetch_object($fetch_org))

									{

										$organisation_nm = $ro_org->organisation;

										$organisation_id = $ro_org->id;

										

										?>

										<option value="<?php echo $organisation_id; ?>"<?php if($orgn == $organisation_id){echo 'selected';}?>><?php echo $organisation_nm; ?></option>

										<?php

									}

									?>

									</select>

								</div>

							</div>





							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Req By.</b></label>

									<input type="text" readonly name="req_by" id="req_by" class="form-control" value="<?php echo $empnm; ?>">

								</div>

							</div>





							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Code</b></label>

									<input type="text" readonly name="code" id="code" class="form-control" placeholder="Enter Employee ID" value="<?php echo $empid; ?>">

								</div>

							</div>





							<div class="col-lg-2">

								<div class="form-group">

									<label><b>State</b></label>

									<select name="st" id="st" class="form-control">

									<option value="">---Select---</option>

									<?php 

									$fetch_state = mysqli_query($con,"select * from prj_state where status='1'") or die(mysqli_error($con));

									while($ro_st = mysqli_fetch_object($fetch_state))

									{

										$sname = $ro_st->sname;

										$st_id = $ro_st->id;

										

										?>

										<option value="<?php echo $st_id; ?>"<?php if($state == $st_id){echo 'selected';}?>><?php echo $sname; ?></option>

										<?php

									}

									?>

									</select>

								</div>

							</div>

                    <input type="hidden" name="prjid" id="prjid" value="<?php echo $prjid; ?>">



							<div class="col-lg-2">  

								<div class="form-group">

									<label><b>Vendor/Firm Name</b></label>

									<select name="ven_nm" id="ven_nm" class="form-control">

									<option value="">---Select---</option>

									<?php 

									$fetch_vend = mysqli_query($con,"select * from prj_vendor where status='1'") or die(mysqli_error($con));

									while($ro_vnd = mysqli_fetch_object($fetch_vend))

									{

										$vendor_name = $ro_vnd->vendor_name;

										$vendor_id = $ro_vnd->id;

										

										?>

										<option value="<?php echo $vendor_id; ?>"<?php if($vendor == $vendor_id){echo 'selected';}?>><?php echo $vendor_name; ?></option>

										<?php

									}

									?>

									</select>

								</div>

							</div>



                           <div id="vndtls">

						   

							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Firm / Vendor Code</b></label>

									<input type="text" readonly name="ven_code" id="ven_code" class="form-control" value="<?php echo $vendor_code; ?>">

								</div>

							</div>





							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Account No.</b></label>

									<input type="number" readonly name="account_no" id="account_no" class="form-control" value="<?php echo $account_no; ?>">

								</div>

							</div>





							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Contact Name</b></label>

									<input type="text" readonly name="contact_nm" id="contact_nm" class="form-control" value="<?php echo $contact_nm; ?>">

								</div>

							</div>





							<div class="col-lg-6">

								<div class="form-group">

									<label><b>Address</b></label>

									<textarea readonly name="addrs" id="addrs" class="form-control" ><?php echo $addr; ?></textarea>

								</div>

							</div>





							<div class="col-lg-2">

								<div class="form-group"> 

									<label><b>Bank Name</b></label>

									<input type="text" readonly name="bnk_nm" id="bnk_nm" class="form-control" value="<?php echo $bank_nm; ?>">

								</div>

							</div>





							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Designation</b></label>

									<input type="text" readonly name="design" id="design" class="form-control" value="<?php echo $desg; ?>">

								</div>

							</div>



							

							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Pin</b></label>

									<input type="text" readonly name="pin" id="pin" class="form-control" value="<?php echo $pin; ?>">

								</div>

							</div>





							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Branch Address</b></label>

									<input type="text" readonly name="branch_addr" id="branch_addr" class="form-control" value="<?php echo $brnch_addr; ?>">

								</div>

							</div>

							

							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Mobile No.</b></label>

									<input type="number" readonly name="mob" id="mob" class="form-control" value="<?php echo $mobile; ?>">

								</div>

							</div>

							

							<div class="col-lg-2">

								<div class="form-group">

									<label><b>GSTIN No.</b></label>

									<input type="text" readonly name="gst_no" id="gst_no" class="form-control" value="<?php echo $gst_no; ?>">

								</div>

							</div>

							

							<div class="col-lg-2">

								<div class="form-group">

									<label><b>IFSC Code</b></label>

									<input type="text" readonly name="ifsc" id="ifsc" class="form-control" value="<?php echo $ifsc; ?>">

								</div>

							</div>

							

							<div class="col-lg-2">

								<div class="form-group">

									<label><b>E-Mail</b></label>

									<input type="text" readonly name="emal" id="emal" class="form-control" value="<?php echo $email; ?>">

								</div>

							</div>

							

							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Pan No.</b></label>

									<input type="text" readonly name="pan" id="pan" class="form-control" value="<?php echo $pan; ?>">

								</div>

							</div>

							

								<div class="col-lg-2">

								<div class="form-group">

									<label><b>Alternate Mobile</b></label>

									<input type="number" readonly name="alternet_mob" id="alternet_mob" class="form-control" value="<?php echo $alternet_mob; ?>">

								</div>

							</div>

							

						

							

							</div>

							

							<div class="col-lg-4">

							<div class="form-group">

							<label><b>Reference</b></label>

							<input type="text" name="ref" id="ref" class="form-control" value="<?php echo $ref; ?>">

							</div>

							</div>  



							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Work Duration (in Days)</b></label>

									<input type="text" name="wrk_dur" id="wrk_dur" class="form-control" value="<?php echo $work_durn; ?>">

								</div>

							</div>



							<div class="col-lg-2">

								<div class="form-group">

									<label><b>Loading & Unloading Charges</b></label>

									<input type="text" name="load_chrg" id="load_chrg" class="form-control" value="<?php echo $load_chrg; ?>">

								</div>

							</div>

							

							<div class="col-lg-2">

							<div class="form-group">

							<label><b>Subject</b></label>

							<textarea name="sub" id="sub" class="form-control"><?php echo $sub; ?></textarea>

							</div>

							</div>



							<div class="col-lg-2">

							<div class="form-group">

							<label><b>Special Clause</b></label>

							<textarea name="spcl_cls" id="spcl_cls" class="form-control"><?php echo $spcl_cls; ?></textarea>

							</div>

							</div>

                          

					</div>	

					

					      <div class="col-lg-12" style="padding-top:15px;text-align:right;">

					

		<input type="button" name="refrs" id="refrs" value="Refresh" class="btn btn-warning" onclick="getedtdtls2()">			

					     </div>	

                          <div class="col-lg-12" style="padding-top:8px;">

                           <div id="getedtdtls"></div>

                          </div>

						 

						 <div class="col-lg-12" style="padding-top:15px;">

					

											

					     </div>	



	                      <div class="col-lg-12">

					    <input type='hidden' name="proj_id" id="proj_id" value="<?php echo $proj_id; ?>">

					    <input type='hidden' name="joborder_type" id="joborder_type" value="<?php echo $job_type; ?>">

							<div class="col-lg-4">

								<div class="form-group">

									<label><b>Project Name.</b></label>

									<select name="proj_nm" id="proj_nm" class="form-control">

									<option value="">---Select---</option>

									<?php

									$sqll = mysqli_query($con,"select * from prj_project") or die(mysqli_error($con));

									while($ro = mysqli_fetch_object($sqll))

									{

										$id = $ro->id;

										$pname = $ro->pname;

										?>

										<option value='<?php echo $id; ?>'<?php if($proj_id == $id){echo 'selected';}?> disabled><?php echo $pname; ?></option>

										<?php

									}	

									?>

									</select>

								</div>

							</div>	



                            <div class="col-lg-4">

								<div class="form-group">

									<label><b>Sub Project Name.</b></label>

									<div id="sub_projdiv">

									<select name="subproj" id="subproj" class="form-control">

									<option value="">---Select---</option>

									</select>

									</div>

								</div>

							</div>	





							

					     </div>	

						 

						   <div class="col-lg-12" style="padding-top:25px;">

					

											

					        </div>	

							

							

						  

							 <div class="col-lg-12" id="">

							 <div id="loadwork">

							  </div>

							 



							 <div class="col-lg-12" style="text-align:right;">

							<div class="form-group" id="svbtn" style="display:none;">

							 <button type="button" name="save" id="save" style="text-align:center;" class="btn btn-success">SAVE</button>

							</div>

							</div>

							

							 

							 </div>	

							 

							 

							 

							 

                   <script>

					$(document).on('click','#save',function(e) {

						

					    var data = $("#loadwork").find('input').serialize();

					   

					    $.ajax({

					        data: data,

					        type: "POST",

					        url: "save_order_req.php",

					        success: function(e){

					            alert("Data Submitted Successfully");

									$('#loadwork').hide();	

		                            $('#svbtn').css('display','none');

					        }

						});

						

						

					});

				</script>

						 

						 <div class="col-lg-12">

					     <div id="loaddtls">

					     </div>	

					     </div>	

				 <!-- //Body Ends Here -->    	

                </div>

				

			<div class="col-lg-12" style="text-align:right;">

			<div class="form-group">

			 <input type="submit" name="update" id="update" value="Update" style="text-align:center;" class="btn btn-info">

			</div>

			</div>

				<?php

			}

			?>

					

                <!-- /.row -->

            </div>

			

			</form>

			

            <!-- /#page-wrapper -->

			

        <?php require_once('../../footer.php'); ?>

		

        </div>

		

        <!-- /#wrapper -->



        <!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>



        <script>

		

        </script>



    </body>

</html>

