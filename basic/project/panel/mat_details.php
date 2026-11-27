<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>BOM Material Details: Suryam Group</title>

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

       
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />
		
<!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
		      <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
          <link rel="shortcut icon" href="images/favicon.png" />

          <style>
            th{
              text-align: center;
            }
          </style>

   </head>
    <body>

        <div id="wrapper">


            <div id="page-wrapper" style="margin-left: 0;">
				<div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">BOM MATERIAL DETAILS</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				
				
				

				<?php 
					if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
				?>
			<form name="form" method="post" class="forms-sample">
				<fieldset> 
					<legend><h5><b>BOM Details:</b></h5></legend>
<?php

  $id = $_GET['bm_id'];
  $bmid = $_GET['sbm'];
  $bm_qry = mysqli_query($con,"SELECT z.`pname`, a.`spname`,x.`unique_id` FROM `prj_bill_material` x, `prj_order` y, `prj_project` z, `prj_subproject` a  WHERE x.`id`= $id AND x.`project_name` = y.`id` AND y.`project_name` = z.`id` AND x.`sub_id` = a.`id` ");

  $bm_ftch = mysqli_fetch_object($bm_qry);

?>
<div class="col-lg-12">
  <div class="col-lg-3">
    <b>Project Name: </b><?php echo $bm_ftch->pname; ?>
    <input type="hidden" name="unq_id" id="unq_id" value="<?php echo $bm_ftch->unique_id; ?>">
  </div>
  <div class="col-lg-3">
    <b>Sub-Project Name: </b><?php echo $bm_ftch->spname; ?>
  </div>
  <div class="col-lg-3">
    <b>BMS Supply: </b>
    <?php 
      $qr1 = mysqli_query($con,"SELECT sub_bms FROM prj_sub_bms WHERE id = $bmid ");
      $ft1 = mysqli_fetch_object($qr1);
      echo $ft1->sub_bms; 
    ?>
  </div>
</div>
					<div class="col-lg-12" style="margin-top: 30px;"> <b>Material Details:</b>

						<table class="table table-bordered" style="border: 3px double black;">
              <thead style="background-color: bisque;">
                <tr>
                  <th>Sl. No.</th>
                  <th>TAT</th>
                  <th>KIT Type</th>
                  <th>Item No</th>
                  <th>Part No</th>
							    <th>Materials</th>
							    <th>UOM</th>
                  <th>Specs</th>
                  <th>Consumption</th>
                  <th style="width: 250px;">Supplier</th>
							    <th>Qty</th>
							    <th>Basic Amount</th>
							    <th>Total Basic Amount</th>
                  <th>GST%</th>
                  <th>GST Value</th>
                  <th>Total Amount</th>
                </tr>
              </thead>

  <?php

    $ftqry = mysqli_query($con,"SELECT y.*,a.`material_name`,a.`uom`,a.`id` as mtide, b.`supplier_name` FROM `prj_bill_material` x,`prj_material_info` y,`prj_material` a, `prj_supplier` b WHERE x.`id` = $id AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $bmid AND y.`material_name` = a.`id` AND y.`supplier` = b.`id` AND y.`update_status` = '1' ");
    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>
                            
        <tbody>
          <tr>
            <td><?php echo $i; ?></td>
            <td style="text-align: left;"><?php echo $fetch->bom_tat; ?></td>
            <td style="text-align: left;"><?php echo $fetch->bom_kit; ?></td>
            <td style="text-align: left;"><?php echo $fetch->bom_item_no; ?></td>
            <td style="text-align: left;"><?php echo $fetch->bom_part_no; ?></td>
            <td style="text-align: left;"><?php echo $fetch->material_name; ?></td>
            <td style="text-align: left;"><?php echo $fetch->uom; ?></td>
            <td style="text-align: left;"><?php echo $fetch->tech_spec; ?></td>
            <td style="text-align: left;"><?php echo $fetch->consumption; ?></td>
            <td style="text-align: left;"><?php echo $fetch->supplier_name; ?></td>
            <td style="text-align: left;"><?php echo $fetch->qty; ?></td>
            <td style="text-align: right;"><?php echo number_format($fetch->per_pc,2); ?></td>
            <td style="text-align: right;"><?php echo number_format($fetch->total_pc,2); ?></td>
            <td style="text-align: right;"><?php echo $fetch->gst_percent; ?></td>
            <td style="text-align: right;"><?php echo number_format($fetch->gst_value,2); ?></td>
            <td style="text-align: right;"><?php echo number_format($fetch->total_amount,2); ?></td>
          </tr>   
        </tbody>

      <?php $i++; } ?>  

      <tr>
        <td colspan="7"><h6><b>Total Material Cost</b></h6></td>
        <td colspan="5"></td>
        <td colspan="1">
          <?php
            $prid = $_GET['bm_id'];
            $sb = $_GET['sbm'];
            $results= mysqli_query($con,"SELECT SUM(y.`total_pc`) AS totalbasic FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $sb AND x.`purchase_status` = '1' ");
            $rowbase = mysqli_fetch_object($results); 
            $sums = $rowbase->totalbasic;
          ?>
            <h6 style="text-align: right;"><?php echo "<b>Rs. " . number_format($sums,2). "<b>"; ?></h6>
        </td>
        <td colspan="1"></td>
        <td colspan="1">
          <?php
            $results1 = mysqli_query($con,"SELECT SUM(y.`gst_value`) AS gsttl FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $sb AND x.`purchase_status` = '1' ");
            $rowbase1 = mysqli_fetch_object($results1); 
            $sums1 = $rowbase1->gsttl;
          ?>
            <h6 style="text-align: right;"><?php echo "<b>Rs. " . number_format($sums1,2). "<b>" ; ?></h6>
        </td>
        <td colspan="1">
          <?php
            $resultmat= mysqli_query($con,"SELECT SUM(y.`total_amount`) AS total FROM `prj_bill_material` x, `prj_material_info` y WHERE x.`id`=$prid AND x.`unique_id` = y.`unique_id` AND y.`sub_work` = $sb AND x.`purchase_status` = '1' ");
            $rowto = mysqli_fetch_object($resultmat); 
            $sumtotalm = $rowto->total;
          ?>
            <h6 style="text-align: right;"><?php echo "<b>Rs. " .number_format($sumtotalm,2). "</b>" ; ?></h6>
        </td>
      </tr>               
                    
      </table>

		</div>
					  
	</fieldset>

		<!-- <div class="col-lg-12" id="sbmfrm">
		   <input type="submit" name= "bomsbmt" id="bomsbmt" value="UPDATE" class="btn btn-success mr-2" style="float:right;">
		</div> -->                              
</form>
				<p style="padding-top:20px;">&nbsp;</p>
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
       
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

		


    </body>
</html>
