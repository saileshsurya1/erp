<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); 

require_once('function.php');
?>

<!-- 

::Page Nomenclature::



# Module Name: Project Module <Module name for which is it used>

# Page Name: vw_bms.php <self page name>

# About Page: This page is used for view of BMS details and assign SUB BMS.



# Modification By: jyoti rani panda 

# Modification Date: 2022-09-10



# Linked Page(s): 

# Database Tables: prj_manpower_tow, prj_bms_supply_mstr, prj_bms_work_mstr,prj_sub_bms



-->

<?php

$prsnid = $_SESSION['ERP_SESS_ID'];

if(isset($_POST['approve'])){


     $getid = $_GET['id'];

   
    $approve_date = date('Y-m-d H:i:s');


    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);


    mysqli_query($con,"UPDATE prj_village_qty SET first_stage_aprrove='1' WHERE id='$getid'");


    $squeryl = mysqli_query($con,"INSERT INTO `prj_vilqty_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','1')");


echo '<script>location.href="view_village_qty.php"</script>';


  } 



 if(isset($_POST['sec_approve'])){



     $getid = $_GET['id'];



    

    $approve_date = date('Y-m-d H:i:s');



    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);



    mysqli_query($con,"UPDATE prj_village_qty SET second_stage_aprrove='1' WHERE id='$getid'");

   

    $squeryl = mysqli_query($con,"INSERT INTO `prj_vilqty_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','2')");

   echo '<script>location.href="view_village_qty.php"</script>';

  

 }





if(isset($_POST['reject']))

{

  $getid = $_GET['id'];



 $approve_date = date('Y-m-d H:i:s');



    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);



  if($_SESSION['ERP_SESS_ID'] == '16' || $_SESSION['ERP_SESS_ID'] == '288') {   





  mysqli_query($con,"UPDATE prj_village_qty SET first_stage_aprrove='3' WHERE id='$getid'");



     }elseif ($_SESSION['ERP_SESS_ID'] == '624' || $_SESSION['ERP_SESS_ID'] == '12'|| $_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '42'|| $_SESSION['ERP_SESS_ID'] == '895') {



    mysqli_query($con,"UPDATE prj_village_qty SET second_stage_aprrove='3' WHERE id='$getid'");

    } 



  $squeryl = mysqli_query($con,"INSERT INTO `prj_vilqty_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','4')");

   echo '<script>location.href="view_village_qty.php"</script>';

}





if(isset($_POST['recheck']))

{



  $getid = $_GET['id'];



  //echo $reject_id;

  $approve_date = date('Y-m-d H:i:s');



    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);





    if($_SESSION['ERP_SESS_ID'] == '16' || $_SESSION['ERP_SESS_ID'] == '288') {   



  mysqli_query($con,"UPDATE prj_village_qty SET first_stage_aprrove='2' WHERE id='$getid'");



     }elseif ($_SESSION['ERP_SESS_ID'] == '624' || $_SESSION['ERP_SESS_ID'] == '12' || $_SESSION['ERP_SESS_ID'] == '1' || $_SESSION['ERP_SESS_ID'] == '42'|| $_SESSION['ERP_SESS_ID'] == '895') {



    mysqli_query($con,"UPDATE prj_village_qty SET second_stage_aprrove='2' WHERE id='$getid'");

    }



$squeryl = mysqli_query($con,"INSERT INTO `prj_vilqty_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','3')");

   echo '<script>location.href="view_village_qty.php"</script>';

} 

 ?>



<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       

        <title>View Billing Milestone: Suryam Group</title>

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

        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

        <![endif]-->

		

		 <!-- jQuery -->

        <script src="../../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <script src="../../js/bootstrap.min.js"></script>

		

		<link rel="shortcut icon" href="../../images/favicon.png" />

<!--Clock-->

<script src="../../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<script>

$(document).ready(function() { 

  startclock ();

})

</script>
<style type="text/css">
  .cursor{
    pointer-events: none;
    background-color:#eee;
    opacity: 1;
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

                        <h4 class="page-header">View  Billing BM Qty</h4>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

        <?php	

          $id=$_GET['id'];

          $sql_fetch = mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname` FROM `prj_village_qty` x, `prj_project` y,`prj_subproject` z WHERE x.`id` = '$id' AND x.`project_id` = y.`id` AND x.`status` = '1' and z.id=x.subprj_id  ");

          $fetch = mysqli_fetch_object($sql_fetch);

        ?>			   

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here --> 

                   

		<span style="float:right;">

		<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>

		</span>



		<div class="col-lg-12">

			<div class="col-lg-3">

				<div class="form-group">

					<label><b>Project Name.</b></label>

					<div id="projdiv">

					<?php echo $fetch->pname; ?>  

					</div>        

				</div>

			</div>	



	        <div class="col-lg-3">

				<div class="form-group">

					<label><b>Sub Project Name.</b></label>

					<div id="sub_projdiv">

					<?php echo $fetch->spname; ?>   

					</div>

				</div>

			</div>

			<div class="col-lg-3">

				<div class="form-group">

					<label><b>Is BM qty same for all Billing</b></label>

					<div id="sub_projdiv">

						<?php echo $fetch->bmqty_allvill; ?>

					

					</div>

				</div>

			</div>

			<div class="col-lg-3">

				<div class="form-group">

					<label><b>Is all Billing Milestone having same qty</b></label>

					<div id="sub_projdiv">

					<?php echo $fetch->allbill_smqty; ?>

					</div>

				</div>

			</div>	 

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

			       

			              $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`project_id` = $proj AND FIND_IN_SET ('$subproj',sproject_id) AND x.`unique_id` = y.`unique_id` AND x.`status`='1'  AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");



			              while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>

			            <td style="text-align: center;"><?php echo $fetchs->bms_supply."<br/>(".$fetchs->bms_supply_alias.")"; ?>

			            <input type="hidden" name="bms_id[]" value="<?php echo $fetchs->id; ?>">

			              

			            </td>



			        <?php  } ?>

			         <?php 

			          $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_work_mstr` y WHERE x.`project_id` = $proj AND  FIND_IN_SET ('$subproj',sproject_id) AND x.`unique_id` = y.`unique_id` AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");

			          while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>

			                <td style="text-align: center;"><?php echo $fetchs->bms_work."<br/>(".$fetchs->bms_work_alias.")"; ?>

			                  <input type="hidden" name="bmw_id[]" value="<?php echo $fetchs->id; ?>">

			                </td>

			        <?php  } ?>



			      </tr>

			 		</thead>

			 		<tbody>

			 		<?php 

			 		if(mysqli_num_rows($sql)>0)

			 		{

			      $total_vill=mysqli_num_rows($sql);

			 		 $i = 1;

			    while ($fetchs = mysqli_fetch_object($sql)) { ?> 

			 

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

			              $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`project_id` = $proj AND FIND_IN_SET('$subproj',sproject_id) AND x.`unique_id` = y.`unique_id` AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");

			                $j=1;

			                $total_bms=mysqli_num_rows($sql_fetchs);

			              while ($fetchs2 = mysqli_fetch_object($sql_fetchs)) {


			             $fetchupd = mysqli_query($con,"SELECT y.qty FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`id`=$id AND x.id = y.prj_vill_id and y.habbitat='$fetchs->habitatname' and y.did='$fetchs->did' and y.bid='$fetchs->bid' and y.gid='$fetchs->gid' and y.vid='$fetchs->vid' and y.bm='$fetchs2->id' and y.bm_type='Supply'");



							$rowupd = mysqli_fetch_array($fetchupd);

			               ?>

			            <td style="text-align: center;"><input type="text" class="form-control  allsame vill<?php echo $i?> bms<?php echo $j?>" name="bms_supply_vill_qty<?php echo $j?>[]" value="<?php echo $rowupd['qty'];?>" readonly="" required="" style="width: 80px;"></td>



			        <?php  $j++;} ?>

			         <?php 

			          $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_work_mstr` y WHERE x.`project_id` = $proj AND FIND_IN_SET('$subproj',sproject_id)  AND x.`unique_id` = y.`unique_id` AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");

			          $j=1;

			          $total_bmw=mysqli_num_rows($sql_fetchs);

			          while ($fetchs2 = mysqli_fetch_object($sql_fetchs)) { 

			          	$fetchupd = mysqli_query($con,"SELECT y.qty FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`id`=$id AND x.id = y.prj_vill_id and y.habbitat='$fetchs->habitatname' and y.did='$fetchs->did' and y.bid='$fetchs->bid' and y.gid='$fetchs->gid' and y.vid='$fetchs->vid' and y.bm='$fetchs2->id' and y.bm_type='Work'");



							$rowupd = mysqli_fetch_array($fetchupd);

			          	?>

			          <td style="text-align: center;"><input type="text" class="form-control allsame vill<?php echo $i?> bmw<?php echo $j?>" name="bms_work_vill_qty<?php echo $j?>[]" value="<?php echo $rowupd['qty'];?>" readonly="" required="" style="width: 80px;"></td>

			        <?php $j++; } ?>

			      </tr>

			    

			    <?php

			      $i++; 

			      } 

			    }

			      ?>

			      <tr>

			      	<td colspan="6">Total</td>

			      	<?php 

		              $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`project_id` = $proj AND  FIND_IN_SET('$subproj',sproject_id) AND x.`unique_id` = y.`unique_id` AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");

		                $j=1;

		                $total_bms=mysqli_num_rows($sql_fetchs);

		              while ($fetchs2 = mysqli_fetch_object($sql_fetchs)) {
		                  
      


		           $fetchupd = mysqli_query($con,"SELECT SUM(y.qty) as tqty FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`id`=$id AND x.id = y.prj_vill_id and  y.bm='$fetchs2->id' and y.bm_type='Supply'");
                              



						$rowupd = mysqli_fetch_array($fetchupd);

		               ?>

		            <td style="text-align: center;"><input type="text" class="form-control  allsame vill<?php echo $i?> bms<?php echo $j?>" name="bms_supply_vill_qty<?php echo $j?>[]" value="<?php echo $rowupd['tqty'];?>" readonly="" required="" style="width: 80px;"></td>



		        <?php  $j++;} ?>

		         <?php 

		          $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_work_mstr` y WHERE x.`project_id` = $proj AND  FIND_IN_SET('$subproj',sproject_id) AND x.`unique_id` = y.`unique_id` AND x.`status`='1' AND y.`first_stage_aprrove`='1' AND y.`sec_stage_approve`='1'");

		          $j=1;

		          $total_bmw=mysqli_num_rows($sql_fetchs);

		          while ($fetchs2 = mysqli_fetch_object($sql_fetchs)) { 

		          	$fetchupd = mysqli_query($con,"SELECT SUM(y.qty) as tqty FROM `prj_village_qty` x, `prj_village_qty_detail` y WHERE x.`id`=$id AND x.id = y.prj_vill_id and y.bm='$fetchs2->id' and y.bm_type='Work'");



						$rowupd = mysqli_fetch_array($fetchupd);

		          	?>

		          <td style="text-align: center;"><input type="text" class="form-control allsame vill<?php echo $i?> bmw<?php echo $j?>" name="bms_work_vill_qty<?php echo $j?>[]" value="<?php echo $rowupd['tqty'];?>" readonly="" required="" style="width: 80px;"></td>

		        <?php $j++; } ?>

			      </tr>

			      <input type="hidden" name="total_vill" id="total_vill" value="<?php echo $total_vill;?>">

			      <input type="hidden" name="total_bms" id="total_bms" value="<?php echo $total_bms;?>">

			      <input type="hidden" name="total_bmw"  id="total_bmw" value="<?php echo $total_bmw;?>">

			    </tbody>

			 	</table>

			</div>

			</div> 

			<!-- Deviation Qty start -->
			<div class="col-lg-12">
			  <div class="col-lg-3">
			    <div class="form-group">
			      <label><b>Is any Deviation required in Billing Qty </b></label>
			     <?php echo $deviation_required_bmqty ?>
			    </div>
			  </div>
			</div>
			 <div class="col-lg-12"> 
			    <table id="bilng_devtn" class="table table-bordered table-hover">
			        <tr>
			          <td>#</td>
			          <td>BMS NAME</td>
			          <td>SUB BMS</td>
			          <td>UOM</td>
			          <td>STAND QTY</td>
			          <td>MAX QTY</td>
			          <td>REQ FOR BILLING</td>
			        </tr>
			      <?php 
			          $sql_fetchs = mysqli_query($con,"SELECT x.id,x.sub_bms,x.uom,y.bms_supply FROM `prj_sub_bms` x, `prj_bms_supply_mstr` y,prj_village_qty_deviation z WHERE x.`project_id` = $proj AND FIND_IN_SET('$subproj',sproject_id) AND x.`main_bms_id` = y.`id` AND x.bms_type='Supply'  AND x.`first_stage_aprrove`='1' AND x.`sec_stage_approve`='1'  AND z.sub_bms_id=x.id AND z.prj_vill_id='$id'");
			          $i=1;
			          while ($fetchs = mysqli_fetch_object($sql_fetchs)) {

			               $fetchupd = mysqli_query($con,"SELECT y.* FROM `prj_village_qty` x, `prj_village_qty_deviation` y WHERE x.`id`=$id AND x.id = y.prj_vill_id  and y.sub_bms_id='$fetchs->id' and y.bm_type='Supply'");
			               $rowupd = mysqli_fetch_array($fetchupd);
			           ?>
			            <tr>
			              <td><?php echo $i; ?>
			                  <input type="checkbox" class="form-check-input choose_bms  cursor" id="choose_bms<?php echo $i; ?>" name="choose_bms[]" value="<?php echo $fetchs->id; ?>" <?php if($rowupd['sub_bms_id']==$fetchs->id){ echo 'checked';} ?>>

			              </td>
			            <td style="text-align: center;"><?php echo $fetchs->bms_supply; ?>
			              <input type="hidden" name="bmsdev_id<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->bms_supply; ?>">
			              <input type="hidden" name="bmsdev_type<?php echo $fetchs->id; ?>" value="Supply">
			            </td>
			            <td style="text-align: center;"><?php echo $fetchs->sub_bms; ?>
			              <input type="hidden" name="subbmsdev_id<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->sub_bms; ?>">
			            </td>
			            <td style="text-align: center;"><?php echo $fetchs->uom; ?>
			              <input type="hidden" name="subbms_uom<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->uom; ?>">
			            </td>
			            <td><input type="text" name="standard_qty<?php echo $i;?>" id="standard_qty<?php echo $fetchs->id; ?>" data-id="<?php echo $fetchs->id; ?>"  class="form-control  cursor" onkeypress="ValidateNumberOnly();" value="<?php echo $rowupd['standard_qty'];?>" ></td>
			            <td><input type="text" name="max_qty<?php echo $fetchs->id; ?>" id="max_qty<?php echo $fetchs->id; ?>" data-id="<?php echo $fetchs->id; ?>"  class="form-control  cursor" onkeypress="ValidateNumberOnly();" value="<?php echo $rowupd['max_qty'];?>" ></td>
			            <td><input type="checkbox" class="form-check-input require_billing cursor" id="require_billing<?php echo $fetchs->id; ?>" name="require_billing<?php echo $fetchs->id; ?>" value="Yes" <?php if($rowupd['reqfor_billing']=='Yes'){ echo 'checked';} ?>>
			            	<input type="hidden" name="villdevid<?php echo $fetchs->id; ?>" value="<?php echo $rowupd['id']; ?>">
			            </td>

			          </tr>

			    <?php  $i++;} ?>
			     <?php 
			      $sql_fetchs = mysqli_query($con,"SELECT x.id,x.sub_bms,x.uom,y.bms_work FROM `prj_sub_bms` x, `prj_bms_work_mstr` y,prj_village_qty_deviation z WHERE x.`project_id` = $proj AND FIND_IN_SET('$subproj',sproject_id) AND x.`main_bms_id` = y.`id` AND x.bms_type='Work'  AND x.`first_stage_aprrove`='1' AND x.`sec_stage_approve`='1'  AND z.sub_bms_id=x.id AND z.prj_vill_id='$id'");
			      while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 

			        $fetchupd = mysqli_query($con,"SELECT y.* FROM `prj_village_qty` x, `prj_village_qty_deviation` y WHERE x.`id`=$id AND x.id = y.prj_vill_id  and y.sub_bms_id='$fetchs->id' and y.bm_type='Work'");
			         $rowupd = mysqli_fetch_array($fetchupd);

			        ?>
			            <tr>
			              <td><?php echo $i; ?>
			                  <input type="checkbox" class="form-check-input choose_bms cursor" id="choose_bms<?php echo $i; ?>" name="choose_bms[]" value="<?php echo $fetchs->id; ?>" <?php if($rowupd['sub_bms_id']==$fetchs->id){ echo 'checked';} ?>>                
			              </td>
			               <td style="text-align: center;"><?php echo $fetchs->bms_work; ?>
			                 <input type="hidden" name="bmsdev_id<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->bms_work; ?>">
			                 <input type="hidden" name="bmsdev_type<?php echo $fetchs->id; ?>" value="Work">
			               </td>
			               <td style="text-align: center;"><?php echo $fetchs->sub_bms; ?>
			                <input type="hidden" name="subbmsdev_id<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->sub_bms; ?>">
			               </td>
			            <td style="text-align: center;"><?php echo $fetchs->uom; ?>
			               <input type="hidden" name="subbms_uom<?php echo $fetchs->id; ?>" value="<?php echo $fetchs->uom; ?>">

			            </td>
			                <td><input type="text" name="standard_qty<?php echo $fetchs->id; ?>" id="standard_qty<?php echo $fetchs->id; ?>"  class="form-control cursor" data-id="<?php echo $fetchs->id; ?>" onkeypress="ValidateNumberOnly();" value="<?php echo $rowupd['standard_qty'];?>"  ></td>
			                 <td><input type="text" name="max_qty<?php echo $fetchs->id; ?>" id="max_qty<?php echo $fetchs->id; ?>" data-id="<?php echo $fetchs->id; ?>"  class="form-control  cursor" onkeypress="ValidateNumberOnly();" value="<?php echo $rowupd['max_qty'];?>" ></td>
			            <td><input type="checkbox" class="form-check-input require_billing cursor" id="require_billing<?php echo $fetchs->id; ?>" name="require_billing<?php echo $fetchs->id; ?>" value="Yes" <?php if($rowupd['reqfor_billing']=='Yes'){ echo 'checked';} ?>>
			            	<input type="hidden" name="villdevid<?php echo $fetchs->id; ?>" value="<?php echo $rowupd['id']; ?>">

			            </td>
			          </tr>
			    <?php  $i++; } ?>
			      </table>
			</div>

		<?php 

		$get_appv = mysqli_query($con,"SELECT * FROM prj_village_qty where id='$id'");

       $appvstatus = mysqli_fetch_object($get_appv);

        $app_first  = $appvstatus->first_stage_aprrove;

        $app_second  = $appvstatus->second_stage_aprrove;

        if($app_first==0)

        {

        	$appfirstid=array('16','288');

					$appsecondid=array();

        }

        else{

        	$appfirstid=array('16','288');

					$appsecondid=array('624','12','1','42','895');

        }



		if((in_array($prsnid,$appfirstid) && $app_first==0) || (in_array($prsnid,$appsecondid) && $app_second==0)){

		 ?>

		<div class="col-sm-12">

        <div class="row">

          <div class="col-sm-7">



          <ul class="nav nav-tabs tabtop">

          <li class="active"><a href="#tab_default1" style="font-weight: bold;" data-toggle="tab">APPROVE</a></li>

          <li> <a href="#tab_default2" style="font-weight: bold;" data-toggle="tab">RECHECK </a></li>

          <li> <a href="#tab_default3" style="font-weight: bold;" data-toggle="tab">REJECT </a></li>

        </ul>



          </div>

          </div>

          </div>

         

           <div class="tab-content margin-tops">

          <div class="tab-pane fade in active" id="tab_default1">

            <div class="col-lg-12">

            <form method="post"> 

              <div class="col-lg-6">

                <div class="form-group"><br>

                  <label for="pname">Message</label>  

                 <textarea  class="form-control" name="reas" required> </textarea>

                </div> 

               
               <?php 

               if($app_first  == '1'){ 

                          ?>
              

           <button  class="btn btn-success btn-xs" style="font-weight: bold;"  name="sec_approve" type="submit">APPROVE</button>

                     <?php }else{ ?>

          <button  class="btn btn-success btn-xs" style="font-weight: bold;"  name="approve" type="submit">APPROVE</button>

                     <?php 

                      }

                    ?> 

             



              </div>

           </form>

            </div>

				</div>



         <div class="tab-pane fade in" id="tab_default2">

          <div class="col-lg-12">

            <form method="post" action=""> 

              <div class="col-lg-6">

                

                <div class="form-group"><br>

                  <label for="pname">Message</label>

                 <textarea  class="form-control" name="reas" required=""> </textarea>

                </div>

                <button class="btn btn-success btn-xs" style="font-weight: bold;" name="recheck" type="submit">RECHECK</button>

              </div>

            </form>

            </div>

         </div>





         <div class="tab-pane fade in" id="tab_default3">

          <div class="col-lg-12">

             <form method="post" action="">

              <div class="col-lg-6">

               

                <div class="form-group"><br>

                  <label for="pname">Message</label>

                

                 <textarea  class="form-control" name="reas" required=""> </textarea>



                </div>

                <button type="submit" class="btn btn-success btn-xs" style="font-weight: bold;"  name="reject" type="submit">REJECT</button>

              </div>

            </form>

            </div>

         </div>

       </div> 

   <?php } ?>

				

      <table class="table table-bordered table-hover table-responsive">

              <tbody><tr id="disp1">

                <th>Sl. No</th>

                <th>Status</th>

                <th>By</th>

                <th>Date</th>

                <th>Messgae</th>  

              </tr>

          <?php 

            $resultapp = mysqli_query($con,"SELECT * from prj_vilqty_aprrove where prjm_id='$id'");

            $a=1;

            while($ftchappv = mysqli_fetch_object($resultapp)){



          ?>

                          

              <tr>

                <td><?=$a;?></td>

                <td> 

                  <?php 

                  if($ftchappv->status == '0'){

                       echo "<b style='color:orange;'>Raised</b>";

                       }

                  if($ftchappv->status == '2'){

                         echo "<b style='color:green;'>Approved</b>";

                         }

                        if($ftchappv->status == '3'){

                        echo "<b style='color:orange;'>Recheck</b>";

                        }

                       if($ftchappv->status == '1'){

                       echo "<b style='color:blue;'>Passed</b>";

                       }

                    if($ftchappv->status == '4'){

                           echo "<b style='color:red;'>Rejected</b>";

                      }
                    if($ftchappv->status == '5'){
                           echo "<b style='color:orange;'>Updated</b>";
                      }

                  ?>    

                </td>

                <td><?=getEmpName($con,$ftchappv->approve_by)?></td>

                <td><?=$ftchappv->approve_date;?></td>

                <td><?=$ftchappv->dtlmsg;?></td>

        </tr>

<?php 

$a++;

}

?>

</tbody>





  </table>

        

				 <!-- //Body Ends Here -->    	

                </div>

                <!-- /.row -->

            </div>

            <!-- /#page-wrapper -->

        <?php require_once('../../footer.php'); ?>

        </div>

        <!-- /#wrapper -->



        <!-- Metis Menu Plugin JavaScript -->

        <script src="../../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../../js/startmin.js"></script>



    </body>

</html>

