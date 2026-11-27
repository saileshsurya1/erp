<?php 

require_once('../../auth.php');

require_once('../../config.php'); 

require_once('function.php');?>

<!-- 

::Page Nomenclature::



# Module Name: Project Module <Module name for which is it used>

# Page Name: job_order_rqst.php <self page name>

# About Page: This page is used to raise Job Order.

        

# Creation By: Krushna chandra sahoo 

# Creation Date: 2022-06-20



# Linked Page(s): vend_dtls.php, getdtls.php, getsubproj.php, getdtls_edit.php, getdtls_delete.php, getworkdtls.php, save_order_req.php,jobworkdtls.php,save_order_reqjob.php.

# Database Tables: prj_joborder_req, prj_joborder_req_dtls

-->

<?php 

$ssid = $_SESSION['ERP_SESS_ID'];



$_SESSION['UNIQUE'] = rand(10000000,99999999);



$cdt = date('Y-m-d');


if(isset($_POST['update'])) 

{

	//print_r($_POST);exit();



    $uniqi=$_POST['uniqi'];

	$created_on = date('Y-m-d H:i:s');

	$random = date("Ymdhis");

	$getid = $_GET['id'];

	

	$bmqty_allvill=$_POST['bmqty_allvill'];

	$allbill_smqty=$_POST['allbill_smqty'];

	$billing_deviation=$_POST['billing_deviation'];



	$comment=$_POST['comments'];



	

	$query = "UPDATE  prj_village_qty SET bmqty_allvill='$bmqty_allvill',allbill_smqty ='$allbill_smqty',deviation_required_bmqty ='$billing_deviation',first_stage_aprrove='0',second_stage_aprrove='0' WHERE id='$getid'";



	$sql = mysqli_query($con , $query);



	if($sql){



	$cnt = count($_POST['habitat']);

	for ($i=0; $i <$cnt ; $i++) 

	{



	  //$tempid = $row->id;
	  $habitat = $_POST['habitat'][$i];
	  $did = $_POST['did'][$i];
	  $bid = $_POST['bid'][$i];
	  $gid = $_POST['gid'][$i];
	  $vid = $_POST['vid'][$i];

	  $bms_id = $_POST['bms_id'];

	  $bmw_id = $_POST['bmw_id'];



	  foreach($bms_id as $key=> $value)

	  {

	  	$key1=$key+1;

	  	$bml="bms_supply_vill_qty".$key1;

	  	$sup="villdtlsupid".$key1;

	  	$bms_supply_vill_qty = $_POST[$bml][$i];

	  	$villdtlsupid = $_POST[$sup][$i];



	  	if($villdtlsupid)

	  	{


	  		mysqli_query($con,"UPDATE  prj_village_qty_detail SET qty='$bms_supply_vill_qty' WHERE id='$villdtlsupid' and bm_type='Supply' and prj_vill_id='$getid'") or die(mysqli_error($con));

	  	}

	  	else{

	  		mysqli_query($con,"INSERT INTO  prj_village_qty_detail SET prj_vill_id='$getid',habbitat='$habitat',did='$did',bid='$bid',gid='$gid',vid='$vid' ,bm='$value',bm_type='Supply', qty='$bms_supply_vill_qty',status='1',created_by='$ssid',created_on='$created_on' ") or die(mysqli_error($con));

	  	}



	  		

	  }



	  foreach($bmw_id as $key=> $value)

	  {

	  	$key1=$key+1;

	  	$bmm="bms_work_vill_qty".$key1;

	  	$wok="villdtlwokid".$key1;

	  	$bms_work_vill_qty = $_POST[$bmm][$i];

	  	$villdtlwokid = $_POST[$wok][$i];



	  	if($villdtlwokid)

	  	{

	  		

	  		mysqli_query($con,"UPDATE  prj_village_qty_detail SET qty='$bms_work_vill_qty' WHERE id='$villdtlwokid' and bm_type='Work'") or die(mysqli_error($con));

	  	}

	  	else{


	  		mysqli_query($con,"INSERT INTO  prj_village_qty_detail SET prj_vill_id='$getid',habbitat='$habitat',did='$did',bid='$bid',gid='$gid',vid='$vid' ,bm='$value',bm_type='Work', qty='$bms_work_vill_qty' ,status='1',created_by='$ssid',created_on='$created_on' ") or die(mysqli_error($con));

	  	}

	  	

	  }



	 



	  

	

	}

	//For deviation qty entry

	$choose_bms = $_POST['choose_bms'];



	$nm = count($_POST['choose_bms']);

	 for ($i=0; $i <$nm ; $i++) {

	  	$numbm = $_POST['choose_bms'][$i];

	  	$uom = $_POST["subbms_uom$numbm"];

		$bms_id = $_POST["bmsdev_id$numbm"];

    	$bmsdev_type = $_POST["bmsdev_type$numbm"];

    	$subbmsdev_id = $_POST["subbmsdev_id$numbm"];

    	$standard_qty = $_POST["standard_qty$numbm"];

    	$max_qty = $_POST["max_qty$numbm"];

    	$require_billing = isset($_POST["require_billing$numbm"])?$_POST["require_billing$numbm"]:'No';

	  $villdevid = $_POST["villdevid$numbm"];

	  if($villdevid)

	  	{

	  		mysqli_query($con,"UPDATE  prj_village_qty_deviation SET standard_qty='$standard_qty',max_qty='$max_qty',reqfor_billing='$require_billing' WHERE id='$villdevid'") or die(mysqli_error($con));

	  	}

	  else{



	 	 	mysqli_query($con,"INSERT INTO  prj_village_qty_deviation SET prj_vill_id='$getid',bms_id='$bms_id' ,sub_bms_id='$subbmsdev_id',bm_type='$bmsdev_type',uom='$uom', standard_qty='$standard_qty',max_qty='$max_qty',status='1',created_by='$ssid',created_on='$created_on',reqfor_billing='$require_billing' ") or die(mysqli_error($con));

		}





	  }

	  //Deviation qty End

   }

	

	



	if ($sql) {



		$squeryl = mysqli_query($con,"INSERT INTO `prj_vilqty_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$comment','$ssid','$created_on','5')");



		$msg="Update  Billing bm qty Successfully.";



		



		//include_once('Telegram/server/JobRqstTlgrm.php'); // Telegram Notification

		//header( "refresh:3;url=view_orders.php" );

	}

}







if(isset($_GET['id'])) // Fetch query w.r.t `id` 



{



$id = $_GET['id'];



$fetchupd = mysqli_query($con,"SELECT x.*,x.id as orid, y.* FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`id`=$id AND x.id = y.prj_vill_id");



$rowupd = mysqli_fetch_array($fetchupd);



}

?>



<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       

        <title><?php if(isset($_GET['joid'])) { echo "Update Billing qty :"; } else { echo "Add Billing qty :" ;} ?>  Suryam Group</title>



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

		

		<link rel="shortcut icon" href="images/favicon.png"/>



		<style>

			label{

				text-align: center;

			}

		</style>



		<style>

     @import url(https://fonts.googleapis.com/css?family=Lato:400,900,700,300);

  .heading4{font-size:18px;font-weight:400;font-family:'Lato', sans-serif;color:#111111;margin:0px 0px 5px 0px;}

  .heading1{font-size:30px;line-height:20px;font-family:'Lato', sans-serif;text-transform:uppercase;color:#1b2834;font-weight:900;}

  .content-quality{float:left;width:193px;}

  .content-quality p{margin-left:10px;font-family:'Open Sans', sans-serif;font-size:14px;font-weight:600;line-height:17px;}

  .content-quality p span{display:block;}

  .tabtop li a{font-family:'Lato', sans-serif;font-weight:700;color:#1b2834;border-radius:0px;margin-right:22.008px;border:1px solid #ebebeb !important;}

  .tabtop .active a:before{content:"";position:absolute;top:15px;left:82px;color:#e31837;font-size:30px;}

  .tabtop li a:hover{color:#e31837 !important;text-decoration:none;}

  .tabtop .active a:hover{color:#fff !important;}

  .tabtop .active a{background-color:#e31837 !important;color:#FFF !important;}

  .margin-tops{margin-top:30px;}

  .tabtop li a:last-child{padding:10px 22px;}

  .thbada{padding:10px 28px !important;}

  section p{font-family:'Lato', sans-serif;}

  .margin-tops4{margin-top:20px;}

  .tabsetting{border-top:5px solid #ebebeb;padding-top:6px;}

  .services{background-color:#d4d4d4;min-height:710px;padding:65px 0 27px 0;}

  .services a:hover{color:#000;}

  .services h1{margin-top:0px !important;}

  .heading-container p{font-family:'Lato', sans-serif;text-align:center;font-size:16px !important;text-transform:uppercase;}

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

      getWorkdtls();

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

function getSub()

{ 



   var projval = document.getElementById('proj_nm').value;

   

	    $('#sub_projdiv').load('getsubproj.php?proj='+projval).fadeIn('fast');

		$('#loadwork').hide();	

		$('#submit').css('display','none');



}



function getedtdtls2()

{

	if (document.getElementById('unqidd') != null) {

    var unqidd = document.getElementById('unqidd').value;

    }

	

		$('#getedtdtls').load('getdtls_edit.php?unqi='+unqidd).fadeIn('fast');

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

	if (document.getElementById('unqidd') != null) {

    var unqi = document.getElementById('unqidd').value;

    }

	

	

	

	if(subproj != "" && projval!="")

	{

		if(unqi == "")

		{

			

			$('#loadwork').load('get_village_details.php?proj='+projval+'&subproj='+subproj).fadeIn('fast');

			$('#showall').css('display','block');	

		    $('#submit').css('display','block');	

		}

		else

		{

			

		   $('#loadwork').load('get_village_details.php?proj='+projval+'&subproj='+subproj+'&unqis='+unqi).fadeIn('fast');

		   $('#submit').css('display','block');

		   

		}

	}

	else

	{



		$('#loadwork').hide();	

		$('#submit').css('display','none');

		$('#showall').css('display','none');	

		 

	}



	

}







function getjobWorkdtls()

{

	

	var jobno = $('#joborder').val();

	var vendor_id = $('#ven_nm').val();

	var unqi ="";

	if (document.getElementById('unqidd') != null) {

    var unqi = document.getElementById('unqidd').value;

    }

	if(jobno != "")

	{

			

		   $('#jobwork').load('jobworkdtls.php?jobordno='+jobno+'&vendor_id='+vendor_id).fadeIn('fast');

		    $('#projname').load('projname.php?jobordno='+jobno).fadeIn('fast');

		   $('#svbtnj').css('display','block');







		if(unqi == "")

		{

			

			  $('#jobwork').load('jobworkdtls.php?jobordno='+jobno+'&vendor_id='+vendor_id).fadeIn('fast');

			   $('#projname').load('projname.php?jobordno='+jobno).fadeIn('fast');

			  $('#showall1').css('display','block');	

		   $('#svbtnj').css('display','block');

		   	

		}

		else

		{

			

		    $('#jobwork').load('jobworkdtls.php?jobordno='+jobno+'&unqis='+unqi+'&vendor_id='+vendor_id).fadeIn('fast');

		    $('#projname').load('projname.php?jobordno='+jobno).fadeIn('fast');

		    $('#svbtnj').css('display','block');

		  

		   

		}



		   

	

	}

	else{

		$('#jobwork').hide();

		$('#projname').hide();

		 $('#showall1').css('display','none');

		 $('#svbtnj').css('display','none');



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

<style type="text/css">

  .cursor{

    pointer-events: none;

    opacity: 0.7;

    background-color: #eee;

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

					<?php if(isset($_GET['id'])) { echo "Update Billing qty :"; } else { echo "Add Billing qty :" ;} ?>

					</h4> 

				</div>

			   </div>



                

			   <form name="form" method="post">

                <!-- /.row -->

             <div class="row">

                <!-- Body Starts Here -->    

			<?php if(isset($msg)) { echo "<i style=color:#008000;>".$msg."</i>"; } ?>		

			



                  	<div class="fieldVendor">

						



 



     <div class="tab-content">

     	

                  <div class="tab-pane fade in active" id="tab_default1">



	                      <div class="col-lg-12">

					

							<div class="col-lg-3">

								<div class="form-group">

									<label><b>Project Name.</b></label>

									<select name="proj_nm" id="proj_nm" class="form-control cursor" onchange="getSub()">

									<option value="">---Select---</option>

									<?php

									$sqll = mysqli_query($con,"select * from prj_project where status = '1'") or die(mysqli_error($con));

									while($ro = mysqli_fetch_object($sqll))

									{

										$id = $ro->id;

										$pname = $ro->pname;

										?>

										<option value='<?php echo $id; ?>'<?php if($rowupd['project_id']==$id){echo 'selected';}?>><?php echo $pname; ?></option>

										<?php

									}	

									?>

									</select>          

								</div>

							</div>	



                            <div class="col-lg-3">

								<div class="form-group">

									<label><b>Sub Project Name.</b></label>

									<div id="sub_projdiv">

									<select name="subproj" id="subproj" class="form-control cursor" onchange="getWorkdtls()">

											<?php

											$sqlll = mysqli_query($con,"select * from prj_subproject where id='".$rowupd['subprj_id']."' ") or die(mysqli_error($con));

											while($roe = mysqli_fetch_object($sqlll))

											{

												$spid = $roe->id;

												$spname = $roe->spname;

												?>

												<option value='<?php echo $spid; ?>'><?php echo $spname; ?></option>

												<?php

											}	

											?>

										</select>

									</div>

								</div>

							</div>

							<div class="col-lg-3">

								<div class="form-group">

									<label><b>Is BM qty same for all Billing</b></label>

									<div id="sub_projdiv">

									<select name="bmqty_allvill" id="bmqty_allvill" class="form-control">

									<option value="">---Select---</option>

									<option value="Yes"<?php if($rowupd['bmqty_allvill']=='Yes'){echo 'selected';}?>>Yes</option>

									<option value="No"<?php if($rowupd['bmqty_allvill']=='No'){echo 'selected';}?>>No</option>

									</select>

									</div>

								</div>

							</div>

							<div class="col-lg-3">

								<div class="form-group">

									<label><b>Is all Billing Milestone having same qty</b></label>

									<div id="sub_projdiv">

									<select name="allbill_smqty" id="allbill_smqty" class="form-control">

									<option value="">---Select---</option>

									<option value="Yes"<?php if($rowupd['allbill_smqty']=='Yes'){echo 'selected';}?>>Yes</option>

									<option value="No"<?php if($rowupd['allbill_smqty']=='No'){echo 'selected';}?>>No</option>

									</select>

									</div>

								</div>

							</div>



														 

							

                            <div id="showbt">

                               <div class="col-lg-4" style="padding-top:23px;">

							<div class="form-group">

							

							<div id="site_nameq"></div>

							

							</div>

							</div>

							</div>

							

					     </div>	

						 

						    <div class="col-lg-12" style="padding-top:25px;">

					

											

					        </div>	

							

						  

							 <div class="col-lg-12">

		<?php

			

			$id = $_GET['id'];

			$fetchupd = mysqli_query($con,"SELECT x.*,x.id as orid, y.* FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`id`=$id AND x.id = y.prj_vill_id");



			$rowupd = mysqli_fetch_array($fetchupd);

			 $proj= $rowupd['project_id'];

			 $subproj=$rowupd['subprj_id'];



			 $sql_fetch = mysqli_query($con,"SELECT x.*, x.`unit_cost` as untc ,y.*, x.id as mat_id, x.unique_id as unid, a.`spname` FROM `prj_order` x , `prj_project` y, `prj_order_details` z, `prj_subproject` a WHERE  x.project_name = y.id AND x.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND x.status='1' AND x.project_name ='$proj' AND z.`sp_name`='$subproj' ");

			  $fetch = mysqli_fetch_object($sql_fetch);



			$sql = mysqli_query($con,"SELECT x.* , y.spname , z.distname , a.blockname,b.gpname,c.villagename, d.* FROM `prj_order_details` x , `prj_subproject` y , `prj_district` z , `prj_block` a, `prj_gpanchayat` b, `prj_village` c, `prj_order_add` d WHERE x.unique_id ='$fetch->unique_id' AND x.`unique_id` = d.`unique_id` AND x.sp_name = y.id AND d.did = z.id AND d.bid = a.id AND d.gid = b.id AND d.vid = c.id AND x.status='1' ") or die(mysqli_error($con));



			 $suply_cost='';

			  $sql_fet = mysqli_query($con,"SELECT x.* FROM `prj_manpower_tow` x, prj_bms_work_mstr y,prj_bms_supply_mstr z WHERE x.`project_id` = '$proj' AND sproject_id='$subproj'  AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1' AND z.`first_stage_aprrove`='1' AND z.`sec_stage_approve`='1' AND x.unique_id=y.unique_id AND x.unique_id =z.unique_id");

			  if(mysqli_num_rows($sql_fet)>0){

			    $fetch_sup = mysqli_fetch_object($sql_fet);



			    $suply_cost=$fetch_sup->suply_cost;

			  }

			 ?>



			<div class="table-responsive">

				<table class="table table-bordered">

			 		<thead>

			 			<tr>

			        <th>Sl. No</th>

			        <th>District</th>

			        <th>Block</th>

			        <th>Gramapanchayat</th>

			        <th>Village</th>

			        <th>Habitat</th>

			          <?php 

			              $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`project_id` = $proj AND x.`sproject_id` IN ('$subproj') AND x.`unique_id` = y.`unique_id` AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");



			              while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>

			            <td style="text-align: center;"><?php echo $fetchs->bms_supply; ?>

			            <input type="hidden" name="bms_id[]" value="<?php echo $fetchs->id; ?>">

			              

			            </td>



			        <?php  } ?>

			         <?php 

			          $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_work_mstr` y WHERE x.`project_id` = $proj AND x.`sproject_id` IN ('$subproj') AND x.`unique_id` = y.`unique_id` AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");

			          while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>

			                <td style="text-align: center;"><?php echo $fetchs->bms_work; ?>

			                  <input type="hidden" name="bmw_id[]" value="<?php echo $fetchs->id; ?>">

			                </td>

			        <?php  } ?>



			      </tr>

			 		</thead>

			 		<?php 

			 		if(mysqli_num_rows($sql)>0)

			 		{

			      $total_vill=mysqli_num_rows($sql);

			 		 $i = 1;

			    while ($fetchs = mysqli_fetch_object($sql)) { ?> 

			 		<tbody>

			      <tr>

			        <td><?php echo $i; ?></td>

			        <td><?php echo $fetchs->distname; ?>
			        <input type="hidden" name="did[]" value="<?php echo $fetchs->did; ?>">
			        </td>
			        <td><?php echo $fetchs->blockname; ?>
			        <input type="hidden" name="bid[]" value="<?php echo $fetchs->bid; ?>">
			        </td>
			        <td><?php echo $fetchs->gpname; ?>
			        <input type="hidden" name="gid[]" value="<?php echo $fetchs->gid; ?>">
			        </td>
			        <td><?php echo $fetchs->villagename; ?>
			        <input type="hidden" name="vid[]" value="<?php echo $fetchs->vid; ?>">
			        </td>

			        <td><?php echo $fetchs->habitatname; ?>

			          <input type="hidden" name="habitat[]" value="<?php echo $fetchs->habitatname; ?>">

			        </td>

			        <?php 
    
			              $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`project_id` = $proj AND x.`sproject_id` IN ('$subproj') AND x.`unique_id` = y.`unique_id` AND x.`status`='1'  AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");

			                $j=1;

			                $total_bms=mysqli_num_rows($sql_fetchs);

			              while ($fetchs2 = mysqli_fetch_object($sql_fetchs)) {


			             $fetchupd = mysqli_query($con,"SELECT y.qty,y.id FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`id`=$id AND x.id = y.prj_vill_id and y.habbitat='$fetchs->habitatname' and y.did='$fetchs->did' and y.bid='$fetchs->bid' and y.gid='$fetchs->gid' and y.vid='$fetchs->vid' and y.bm='$fetchs2->id'");



							$rowupd = mysqli_fetch_array($fetchupd);
							
						



			               ?>

			            <td style="text-align: center;"><input type="text" class="form-control cursor   allsame vill<?php echo $i?> bms<?php echo $j?>" name="bms_supply_vill_qty<?php echo $j?>[]" value="<?php echo $rowupd['qty'];?>"  required="" data-id="<?php echo $i?><?php echo $j?>" onkeypress="ValidateNumberOnly();" style="width: 80px;">

			            	<input type="hidden" name="villdtlsupid<?php echo $j?>[]" value="<?php echo $rowupd['id']; ?>" >

			            </td>



			        <?php  $j++;} ?>

			         <?php 

			          $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_work_mstr` y WHERE x.`project_id` = $proj AND x.`sproject_id` IN ('$subproj') AND x.`unique_id` = y.`unique_id` AND x.`status`='1'  AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");

			          $j=1;

			          $total_bmw=mysqli_num_rows($sql_fetchs);

			          while ($fetchs2 = mysqli_fetch_object($sql_fetchs)) { 

			          	$fetchupd = mysqli_query($con,"SELECT y.qty,y.id FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`id`=$id AND x.id = y.prj_vill_id and y.habbitat='$fetchs->habitatname' and y.did='$fetchs->did' and y.bid='$fetchs->bid' and y.gid='$fetchs->gid' and y.vid='$fetchs->vid' and y.bm='$fetchs2->id'");



							$rowupd = mysqli_fetch_array($fetchupd);

			          	?>

			          <td style="text-align: center;"><input type="text" class="form-control  cursor allsame allbmwsm vill<?php echo $i?> bmw<?php echo $j?>" name="bms_work_vill_qty<?php echo $j?>[]" value="<?php echo $rowupd['qty'];?>" id="bms_work_vill_qty<?php echo $i?><?php echo $j?>"   required="" onkeypress="ValidateNumberOnly();" style="width: 80px;">

			          	<input type="hidden" name="villdtlwokid<?php echo $j?>[]" value="<?php echo $rowupd['id']; ?>">

			          </td>

			        <?php $j++; } ?>

			      </tr>

			    </tbody>

			    <?php

			      $i++; 

			      } 

			    }

			      ?>

			      <input type="hidden" name="total_vill" id="total_vill" value="<?php echo $total_vill;?>">

			      <input type="hidden" name="total_bms" id="total_bms" value="<?php echo $total_bms;?>">

			      <input type="hidden" name="total_bmw"  id="total_bmw" value="<?php echo $total_bmw;?>">

			      <input type="hidden" name="supply_cost"  id="supply_cost" value="<?php echo $suply_cost;?>">

			 	</table>

			</div>

			</div>

			

			<div class="col-lg-12">

			  <div class="form-group">

			      <textarea name="comments" id="comments"  placeholder="Comments" style="text-align:center;" class="form-control"></textarea>

			    </div>

			</div>	



			<!-- Deviation Qty start -->

			<div class="col-lg-12 billdev">

			  <div class="col-lg-3">

			    <div class="form-group">

			      <label><b>Is any Deviation required in Billing Qty </b></label>

			      <select name="billing_deviation" id="billing_deviation" class="form-control" onchange="getBillingDeviation(this.value)">

			          <option value="Yes"<?php if($deviation_required_bmqty=='Yes'){echo 'selected';}?>>Yes</option>

			          <option value="No"<?php if($deviation_required_bmqty=='No'){echo 'selected';}?>>No</option>

			      </select>

			    </div>

			  </div>

			</div>



			 <div class="col-lg-12"> 

			    <table id="bilng_devtn" class="table table-bordered table-hover">

			        <tr>

			          <td>#</td>

			          <td>BMS NAME</td>

			          <td>SUB BMS</td>
			          <td>NAME</td>
			          <td>UOM</td>

			          <td>STAND QTY</td>

			          <td>MAX QTY</td>

			          <td>REQ FOR BILLING</td>

			        </tr>

			      <?php 

			          $sql_fetchs = mysqli_query($con,"SELECT x.id,x.sub_bms,x.alias_name,x.uom,y.bms_supply,y.id as bmid FROM `prj_sub_bms` x, `prj_bms_supply_mstr` y WHERE x.`project_id` = $proj AND FIND_IN_SET('$subproj',sproject_id) AND x.`main_bms_id` = y.`id` AND x.bms_type='Supply'  AND x.`first_stage_aprrove`='1' AND x.`sec_stage_approve`='1'");

			          $i=1;

			          while ($fetchs = mysqli_fetch_object($sql_fetchs)) {



			               $fetchupd = mysqli_query($con,"SELECT y.* FROM `prj_village_qty` x, `prj_village_qty_deviation` y WHERE x.`id`=$id AND x.id = y.prj_vill_id  and y.sub_bms_id='$fetchs->id' and y.bm_type='Supply'");

			               $rowupd = mysqli_fetch_array($fetchupd);

			           ?>

			            <tr class="hide">

			              <td><?php echo $i; ?>

			                  <input type="checkbox" class="form-check-input choose_bms <?php if($rowupd['id']!=''){ echo'cursor'; } ?>" id="choose_bms<?php echo $i; ?>" name="choose_bms[]" value="<?php echo $fetchs->id; ?>" <?php if($rowupd['sub_bms_id']==$fetchs->id){ echo 'checked';} ?>>



			              </td>

			            <td style="text-align: center;"><?php echo $fetchs->bms_supply; ?>

			              <input type="hidden" name="bmsdev_id<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->bmid; ?>">

			              <input type="hidden" name="bmsdev_type<?php echo $fetchs->id; ?>" value="Supply">

			            </td>

			            <td style="text-align: center;"><?php echo $fetchs->sub_bms; ?>

			              <input type="hidden" name="subbmsdev_id<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->id; ?>">

			            </td>

			          
			            <td style="text-align: center;"><?php echo $fetchs->uom; ?>

			              <input type="hidden" name="subbms_uom<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->uom; ?>">

			            </td>

			            <td><input type="text" name="standard_qty<?php echo $fetchs->id;?>" id="standard_qty<?php echo $fetchs->id; ?>" data-id="<?php echo $fetchs->id; ?>"  class="form-control  <?php if($rowupd['id']==''){ echo'cursor'; }?>"  onKeyPress="return isNumberKey(event)" value="<?php echo $rowupd['standard_qty'];?>" ></td>

			            <td><input type="text" name="max_qty<?php echo $fetchs->id; ?>" id="max_qty<?php echo $fetchs->id; ?>" data-id="<?php echo $fetchs->id; ?>"  class="form-control  <?php if($rowupd['id']==''){ echo'cursor'; }?>" onkeypress="ValidateNumberOnly();" value="<?php echo $rowupd['max_qty'];?>" ></td>

			            <td><input type="checkbox" class="form-check-input require_billing" id="require_billing<?php echo $fetchs->id; ?>" name="require_billing<?php echo $fetchs->id; ?>" value="Yes" <?php if($rowupd['reqfor_billing']=='Yes'){ echo 'checked';} ?>>

			            	<input type="hidden" name="villdevid<?php echo $fetchs->id; ?>" value="<?php echo $rowupd['id']; ?>">

			            </td>



			          </tr>



			    <?php  $i++;} ?>

			     <?php 

			      $sql_fetchs = mysqli_query($con,"SELECT x.id,x.sub_bms,x.uom,y.bms_work,x.alias_name,y.id as bmid FROM `prj_sub_bms` x, `prj_bms_work_mstr` y WHERE x.`project_id` = $proj AND FIND_IN_SET('$subproj',sproject_id) AND x.`main_bms_id` = y.`id` AND x.bms_type='Work'  AND x.`first_stage_aprrove`='1' AND x.`sec_stage_approve`='1'");

			      while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 



			        $fetchupd = mysqli_query($con,"SELECT y.* FROM `prj_village_qty` x, `prj_village_qty_deviation` y WHERE x.`id`=$id AND x.id = y.prj_vill_id  and y.sub_bms_id='$fetchs->id' and y.bm_type='Work'");

			         $rowupd = mysqli_fetch_array($fetchupd);



			        ?>

			            <tr>

			              <td><?php echo $i; ?>

			                  <input type="checkbox" class="form-check-input choose_bms <?php if($rowupd['id']!=''){ echo'cursor'; }?>" id="choose_bms<?php echo $i; ?>" name="choose_bms[]" value="<?php echo $fetchs->id; ?>" <?php if($rowupd['sub_bms_id']==$fetchs->id){ echo 'checked';} ?>>                

			              </td>

			               <td style="text-align: center;"><?php echo $fetchs->bms_work; ?>

			                 <input type="hidden" name="bmsdev_id<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->bmid; ?>">

			                 <input type="hidden" name="bmsdev_type<?php echo $fetchs->id; ?>" value="Work">

			               </td>

			               <td style="text-align: center;"><?php echo $fetchs->sub_bms; ?>

			                <input type="hidden" name="subbmsdev_id<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->id; ?>">

			               </td>
			                <td ><?php echo $fetchs->alias_name; ?>

			               

			               </td>

			            <td style="text-align: center;"><?php echo $fetchs->uom; ?>

			               <input type="hidden" name="subbms_uom<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->uom; ?>">



			            </td>

			                <td><input type="text" name="standard_qty<?php echo $fetchs->id; ?>" id="standard_qty<?php echo $fetchs->id; ?>"  class="form-control <?php if($rowupd['id']==''){ echo'cursor'; }?>" data-id="<?php echo $fetchs->id; ?>" onKeyPress="return isNumberKey(event)"  value="<?php echo $rowupd['standard_qty'];?>"  ></td>

			                 <td><input type="text" name="max_qty<?php echo $fetchs->id; ?>" id="max_qty<?php echo $fetchs->id; ?>" data-id="<?php echo $fetchs->id; ?>"  class="form-control  <?php if($rowupd['id']==''){ echo'cursor'; }?>" onkeypress="ValidateNumberOnly();" value="<?php echo $rowupd['max_qty'];?>" ></td>

			            <td><input type="checkbox" class="form-check-input require_billing" id="require_billing<?php echo $fetchs->id; ?>" name="require_billing<?php echo $fetchs->id; ?>" value="Yes" <?php if($rowupd['reqfor_billing']=='Yes'){ echo 'checked';} ?>>

			            	<input type="hidden" name="villdevid<?php echo $fetchs->id; ?>" value="<?php echo $rowupd['id']; ?>">



			            </td>

			          </tr>

			    <?php  $i++; } ?>

			      </table>

			</div>				 

							 

							 

							 

				

						 

						

				 <!-- //Body Ends Here -->    	

               

				

			<div class="col-lg-12" style="text-align:right;">

				<div class="form-group">

			 		<input type="submit" name="update" id="submit" value="Update" style="text-align:center;" class="btn btn-info">

				</div>

			</div>

			 </div>



 

		</div>



			

			

					

                <!-- /.row -->

            </div>

			

			</form>

			</div>

	</div>



            <!-- /#page-wrapper -->

			

        <?php require_once('../../footer.php'); ?>

		

        </div>

		

        <!-- /#wrapper -->



        <!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>



        <script>

        	getBMSQty();

		$("#bmqty_allvill,#allbill_smqty").change(function() {

			getBMSQty();

		});

		function getBMSQty()

		{

			var bmqty_allvill = $('#bmqty_allvill').val();

			var allbill_smqty = $('#allbill_smqty').val();

			var prjw = $("#proj_nm").val();

			var subp = $("#subproj").val();

			var suply_cost = $("#supply_cost").val();

			var id='<?php echo $id;?>';

			if(bmqty_allvill != "" && allbill_smqty!="" && prjw!='' && subp!='' ) {

				if(bmqty_allvill=='No' && allbill_smqty=='No')

				{

					$('.allsame').removeClass('cursor');

					if(suply_cost=='No')

					{

						$('.allbmwsm').addClass('cursor');

						

					}

					$('#Modal').hide();

					$('.billdev').hide();

				}

				else{

					if((bmqty_allvill=='No' && allbill_smqty=='Yes') || (bmqty_allvill=='Yes' && allbill_smqty=='Yes') ||(bmqty_allvill=='No' && allbill_smqty=='No') || (bmqty_allvill=='Yes' && allbill_smqty=='No'))

					{

						$('.billdev').show();

						  $('#bilng_devtn').css('display','block');



					}

					else{

						$('.billdev').hide();

						  $('#bilng_devtn').css('display','none');



					}

					$.ajax({

					url:"get_village_bms_qty.php",

					data:{bmqty_allvill:bmqty_allvill,allbill_smqty:allbill_smqty,prj_id:prjw,sp:subp,id:id},

					type:'POST',

					 beforeSend: function(){

					    $('#site_nameq').html("Loading...");

					  },

					success:function(response) {

						$('.allsame').addClass('cursor');

						var resp = $.trim(response);

						$("#site_nameq").html(resp);



						$('#Modal').click();

					}

				});

				}

				

			} 

		}



		$(document).on('click','#site_data',function(e) {

			var bmqty_allvill = $('#bmqty_allvill').val();

			var allbill_smqty = $('#allbill_smqty').val();



			var total_vill = $('#total_vill').val();

			var total_bms = $('#total_bms').val();

			var total_bmw = $('#total_bmw').val();



			if(bmqty_allvill=='Yes' && allbill_smqty=='Yes')

				{

					var data = $("#bms_qty").val();

		   

	    			$('.allsame').val(data);

				}

			else if(bmqty_allvill=='Yes' && allbill_smqty=='No')

				{

					for (var i = 1; i <=total_bms; i++) {

						var data = $("#bms_supply_qty"+i).val();

		   

	    				$('.bms'+i).val(data);

					}

				for (var i = 1; i <=total_bmw; i++) {

					var data = $("#bms_work_qty"+i).val();

	   

    				$('.bmw'+i).val(data);

				}

					

					

				}

			else if(bmqty_allvill=='No' && allbill_smqty=='Yes')

			{

				for (var i = 1; i <=total_vill; i++) {

						var data = $("#req_qty"+i).val();

		   

	    				$('.vill'+i).val(data);

					}

			}

						

			

		});



		$(document).on('keyup','.supplcst',function(e) {

			var bmsval = $(this).val();

			var bmsdatid = $(this).attr('data-id');



			var bmqty_allvill = $('#bmqty_allvill').val();

			var allbill_smqty = $('#allbill_smqty').val();

			var suply_cost = $("#supply_cost").val();

			



			if(bmqty_allvill=='Yes' && allbill_smqty=='No' && suply_cost=='No')

				{

					var data = $("#bms_qty").val();

		   

	    			$('#bms_work_qty'+bmsdatid).val(bmsval);

				}

			

						

			

		});

		$(document).on('keyup','.allsame',function(e) {

			var bmsval = $(this).val();

			var bmsdatid = $(this).attr('data-id');



			var bmqty_allvill = $('#bmqty_allvill').val();

			var allbill_smqty = $('#allbill_smqty').val();



			var suply_cost = $("#supply_cost").val();



			if(bmqty_allvill=='No' && allbill_smqty=='No' && suply_cost=='No')

				{

					//var data = $("#bms_qty").val();

		   

	    			$('#bms_work_vill_qty'+bmsdatid).val(bmsval);

				}

			

						

			

		});



		 function ValidateNumberOnly()

            {

            if ((event.keyCode < 48 || event.keyCode > 57)) 

            {

               event.returnValue = false;

            }

            }

         function isNumberKey(evt)

               {

                  var charCode = (evt.which) ? evt.which : evt.keyCode;

                  if (charCode != 46 && charCode > 31 

                    && (charCode < 48 || charCode > 57))

                     return false;



                  return true;

               }

            function getBillingDeviation(val)

		  {

		      if(val=='Yes')

		      {

		        $('#bilng_devtn').css('display','block');

		      }

		      else{

		        $('#bilng_devtn').css('display','none');

		      }

		  }



        </script>

         <script type="text/javascript">

     $(document).ready(function () {

           

            $(".choose_bms").click(function () {

              var bmss=$(this).val();

                if($(this).prop('checked')==true){

                  $(this).closest('tr').find('#standard_qty'+bmss).removeClass('cursor').attr('required',$(this).prop('checked'));

                  $(this).closest('tr').find('#max_qty'+bmss).removeClass('cursor').attr('required',$(this).prop('checked'));



                }

                else{

                  $(this).closest('tr').find('#standard_qty'+bmss).val('').addClass('cursor').attr('required',$(this).prop('checked'));

                  $(this).closest('tr').find('#max_qty'+bmss).val('').addClass('cursor').attr('required',$(this).prop('checked'));



                } 

                

            



            });

            

          });

</script>



    </body>

</html>

