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

if(isset($_POST['submit'])) 

{

	//print_r($_POST);exit();



    $uniqi=$_POST['uniqi'];

	$created_on = date('Y-m-d H:i:s');

	$random = date("Ymdhis");



	$proj_nm=$_POST['proj_nm'];

	$subproj=$_POST['subproj'];

	$bmqty_allvill=$_POST['bmqty_allvill'];

	$allbill_smqty=$_POST['allbill_smqty'];
	$billing_deviation=$_POST['billing_deviation'];

	$comment=$_POST['comments'];

$check=mysqli_query($con,"SELECT * from prj_village_qty where project_id='$proj_nm' and subprj_id='$subproj' AND first_stage_aprrove!='3' AND second_stage_aprrove!='3'  ");

  $checkrows=mysqli_num_rows($check);

   if($checkrows>0) {

    $msg="Billing BM qty already exist!..";

   } else {  

$query = "INSERT INTO prj_village_qty(project_id,subprj_id,bmqty_allvill,allbill_smqty,deviation_required_bmqty,created_by,created_on,status) VALUES ('$proj_nm','$subproj','$bmqty_allvill','$allbill_smqty', '$billing_deviation','$ssid','$created_on', '1')";



	$sql = mysqli_query($con , $query);

	

	$lstid = mysqli_insert_id($con);

	 



	if($sql){



	$cnt = count($_POST['habitat']);

	for ($i=0; $i <$cnt ; $i++) 

	{

      $location_id = $_POST['assign_id'][$i];

	  //$tempid = $row->id;

	  $habitat = mysqli_real_escape_string($con , $_POST['habitat'][$i]);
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

	  	$bms_supply_vill_qty = $_POST[$bml][$i];


	  		mysqli_query($con,"insert into prj_village_qty_detail(prj_vill_id,habbitat,did,bid,gid,vid,bm,bm_type,qty,status,created_by,created_on) values('$lstid','$habitat','$did','$bid','$gid','$vid','$value','Supply','$bms_supply_vill_qty','1','$ssid','$created_on')") or die(mysqli_error($con));

	  }



	  foreach($bmw_id as $key=> $value)

	  {

	  	$key1=$key+1;

	  	$bmm="bms_work_vill_qty".$key1;

	  	$bms_work_vill_qty = $_POST[$bmm][$i];



	  		mysqli_query($con,"insert into prj_village_qty_detail(prj_vill_id,habbitat,did,bid,gid,vid,bm,bm_type,qty,status,created_by,created_on,location_id) values('$lstid','$habitat','$did','$bid','$gid','$vid','$value','Work','$bms_work_vill_qty','1','$ssid','$created_on','$location_id')") or die(mysqli_error($con));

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
	  

	  mysqli_query($con,"INSERT INTO  prj_village_qty_deviation SET prj_vill_id='$lstid',bms_id='$bms_id' ,sub_bms_id='$subbmsdev_id',bm_type='$bmsdev_type',uom='$uom', standard_qty='$standard_qty',max_qty='$max_qty',status='1',created_by='$ssid',created_on='$created_on',reqfor_billing='$require_billing' ") or die(mysqli_error($con));


	  }
	  //Deviation qty End

   }

	

	



	if ($sql) {

		$squeryl = mysqli_query($con,"INSERT INTO `prj_vilqty_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$lstid','$comment','$ssid','$created_on','0')");



		$msg="Add  Billing bm qty Successfully.";



		



		//include_once('Telegram/server/JobRqstTlgrm.php'); // Telegram Notification

		//header( "refresh:3;url=view_orders.php" );

	}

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

       

        <title><?php if(isset($_GET['joid'])) { echo "Update  Billing qty :"; } else { echo "Add Billing qty :" ;} ?>  Suryam Group</title>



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
<style>
.notes {
  background-color: lightgrey;
  width: 800px;
  border: 3px solid red;
  padding: 5px;
  margin: 5px;
  font-style: italic;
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

function getSub()

{ 



   var projval = document.getElementById('proj_nm').value;

   

	    $('#subproj').load('getsub.php?prid='+projval).fadeIn('fast');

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

    opacity: 0.4;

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

					<?php if(isset($_GET['joid'])) { echo "Update Billing qty :"; } else { echo "Add Billing qty :" ;} ?>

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

									<select name="proj_nm" id="proj_nm" class="form-control" onchange="getSub()">

									<option value="">---Select---</option>

									<?php

									$sqll = mysqli_query($con,"SELECT DISTINCT y.pname,y.id FROM `prj_order` x, `prj_project` y WHERE x.project_name = y.id AND  x.status ='1' AND x.approve_status='1'");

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



                            <div class="col-lg-3">

								<div class="form-group">

									<label><b>Sub Project Name.</b></label>

									<div id="sub_projdiv">

									<select name="subproj" id="subproj" class="form-control" onchange="getWorkdtls()">

									<option value="">---Select---</option>

									</select>

									</div>

								</div>

							</div>

							<div class="col-lg-3">

								<div class="form-group">

									<label><b>Is BM qty same for all Billing</b></label>

									<div id="sub_projdiv1">

									<select name="bmqty_allvill" id="bmqty_allvill" class="form-control">

									<option value="">---Select---</option>

									<option value="Yes">Yes</option>

									<option value="No">No</option>

									</select>

									</div>

								</div>

							</div>

							<div class="col-lg-3">

								<div class="form-group">

									<label><b>Is all Billing Milestone having same qty</b></label>

									<div id="sub_projdiv2">

									<select name="allbill_smqty" id="allbill_smqty" class="form-control">

									<option value="">---Select---</option>

									<option value="Yes">Yes</option>

									<option value="No">No</option>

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

							 <div id="loadwork">

							  </div>

							  

							</div>	

							 

							 

							 

							 

				

						 

						

				 <!-- //Body Ends Here -->    	

               

				

			<div class="col-lg-12" style="text-align:right;">

				<div class="form-group">

			 		<input type="submit" name="submit" id="submit" value="Confirm" style="text-align:center;" class="btn btn-info">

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

		$("#bmqty_allvill,#allbill_smqty").change(function() {

			var bmqty_allvill = $('#bmqty_allvill').val();

			var allbill_smqty = $('#allbill_smqty').val();

			var prjw = $("#proj_nm").val();

			var subp = $("#subproj").val();

			var suply_cost = $("#supply_cost").val();

			if(bmqty_allvill != "" && allbill_smqty!="" && prjw!='' && subp!='' ) {

				if(bmqty_allvill=='No' && allbill_smqty=='No')

				{

					$('.allsame').removeClass('cursor').val('');

					if(suply_cost=='No')

					{

						$('.allbmwsm').addClass('cursor').val('');

						

					}

					$('#Modal').hide();
					$('.billdev').hide();

				}

				else{

					if((bmqty_allvill=='No' && allbill_smqty=='Yes') || (bmqty_allvill=='Yes' && allbill_smqty=='Yes'))
					{
						$('.billdev').show();
					}
					else{
						$('.billdev').hide();
					}

					$.ajax({

					url:"get_village_bms_qty.php",

					data:{bmqty_allvill:bmqty_allvill,allbill_smqty:allbill_smqty,prj_id:prjw,sp:subp},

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

		});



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





        </script>



    </body>

</html>

