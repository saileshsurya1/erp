<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Daily Report: Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
		
		 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
		
		<link rel="shortcut icon" href="images/favicon.png" />

		<link href="../../css/lightbox.css" rel="stylesheet">
		<script src="../../js/lightbox.js"></script>
		<script>
		    lightbox.option({
		      'resizeDuration': 200,
		      'wrapAround': true
		    })
		</script>
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<style>
	body{
		background-color: white !important;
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
                        <center><h5 class="page-header" style="color: brown;font-weight: bolder;">DAILY REPORT DETAILS</h5></center>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>	   
                <!-- /.row -->

       <!--  VIEW ALL DETAILS STARTS FROM HERE... -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
		<span style="float:right;">
		  <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
		</span><br>	

            <?php
              $dpr_id = $_GET['id'];
              $work = mysqli_query($con, "SELECT `dpr_value` FROM `prj_dpr_work` WHERE `id` = $dpr_id AND `status` = '1'");
              $dpr_value = mysqli_fetch_object($work); 
              $work_val = $dpr_value->dpr_value;
              //echo $work_val;

              if($work_val == 'yes'){  //FOR WORK
            ?>
            <fieldset>
          <legend><h5><b>Work Details:-</b></h5></legend>
            
                    <table class="table table-bordered table-hover" style="border: 3px double cadetblue;">
                      <thead>
                        <tr>
                          <th>Sl. No</th>
                          <th style="width: 140px;">Cost Center</th>
                          <th>District</th>
                          <th>Block</th>
                          <th>Gram Panchayat</th>
                          <th>Village</th>
                          <th>Site / Habitat Name</th>
                          <th>Sub Work, Material & Site Pic Details</th>
                        </tr>
                      </thead>

                      <?php 
                        $id=$_GET['id'];
                        $sql_fetch = mysqli_query($con,"SELECT x.*,y.*,d.sub_work as su,z.distname,a.blockname,b.gpname,c.villagename,d.habitat,d.work_remark,d.*,e.sub_bms,f.vendor_name FROM `prj_dpr_work` x , `prj_project` y, `prj_district` z, `prj_block` a, `prj_gpanchayat` b, `prj_village` c, `prj_dpr_subwork` d, `prj_sub_bms` e, `prj_vendor` f WHERE x.id = $id AND x.unique_id = d.unique_id AND d.project_name = y.id AND d.did = z.id AND d.bid = a.id AND d.gid=b.id AND d.vid=c.id AND d.sub_work = e.id AND d.vendor_name = f.id AND x.status='1'");

                        $i =1;
                        $j = 1;

                        while($fetch = mysqli_fetch_object($sql_fetch)){
                      ?>    
                            
                            <tbody>
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php if(isset($fetch->pname)) {echo $fetch->pname;} ?></td>
                                <td><?php if(isset($fetch->distname)) {echo $fetch->distname;} ?></td>
                                <td><?php if(isset($fetch->blockname)) {echo $fetch->blockname;} ?></td>
                                <td><?php if(isset($fetch->gpname)) {echo $fetch->gpname;} ?></td>
                                <td><?php if(isset($fetch->villagename)) {echo $fetch->villagename;} ?></td>
                                <td><?php if(isset($fetch->habitat)) {echo $fetch->habitat;} ?></td>
                                
                                <td>
                                  <div class="accordion">
                                    <center><a data-toggle="collapse" data-parent="#accordion" href="#collapse5-<?php echo $i;?>" style="text-decoration: none;">Click Here</a></center>
                                  </div>
                                </td>
                              </tr>
                            </tbody>
                          <tr>
                            <td colspan="10">
                            <div id="collapse5-<?php echo $i;?>" class="panel-collapse collapse"><br>
                              <table class="table table-bordered table-hover">
                                <thead>
                                  <tr>
                                    <th>Sl.No</th>
                                    <th>Sub Work</th>
                                    <th style="width: 140px;">Vendor Name</th>
                                    <th>No of Labours Used</th>
                                    <th>Site Completed</th>
                                    <th>Work Value</th>
                                    <th>Work Percent</th>
                                    <th>Achievement</th>
                                    <th style="width: 80px;">Remarks</th>
                                    <th>Material and Site Pic Details</th>
                                  </tr>
                                </thead>

                                <tbody>
                                  <tr>
                                    <td><?php echo $j; ?></td>
                                    <td><?php if(isset($fetch->sub_bms)) {echo $fetch->sub_bms;} ?></td>
                                    <td><?php if(isset($fetch->vendor_name)) {echo $fetch->vendor_name;} ?></td>
                                    <td><?php if(isset($fetch->no_of_labour)) {echo $fetch->no_of_labour;} ?></td>
                                    <td><?php if(isset($fetch->compl_vendor)) {echo $fetch->compl_vendor;} ?></td>
                                    <td><?php if(isset($fetch->work_value)) {echo $fetch->work_value;} ?></td>
                                    <td><?php if(isset($fetch->work_percent)) {echo $fetch->work_percent;} ?></td>
                                    <td><?php if(isset($fetch->activity)) {echo $fetch->activity;} ?></td>
                                    <td><?php if(isset($fetch->work_remark)) {echo $fetch->work_remark;} ?></td>
                                    <td>
                                      <div class="accordion">
                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse6-<?php echo $i;?>" style="text-decoration: none;">Click Here</a>
                                      </div>
                                    </td>
                                  </tr>
                                </tbody>

                                <tr>
                                  <td colspan="10">
                                    <div id="collapse6-<?php echo $i;?>" class="panel-collapse collapse"><br>
                                      <div class="col-lg-12">
                                        <table class="table table-bordered append_field" style="border:3px double black;">
                                          <thead>
                                            <tr>
                                              <th>Material</th>
                                              <th>UOM</th>
                                              <th>Used Qty</th>
                                              <th>Qty Dmg</th>
                                              <th>Theft Qty</th>
                                              <th>Pending Qty</th>
                                            </tr>
                                          </thead>

                                          <tbody>
                                            <?php 
                                              $ide = $_GET['id'];
                                              $sql_fetchm = mysqli_query($con,"SELECT z.*,a.* FROM `prj_dpr_work` x , `prj_dpr_material` z, `prj_material` a WHERE x.`id` = $ide AND z.`sub_work` = $fetch->su AND x.`unique_id` = z.`unique_id` AND z.`material_name` = a.`id` AND x.`status`='1'");
                                              $jk = 1;
                                              while($fetchm = mysqli_fetch_object($sql_fetchm)){
                                            ?>
                                            <tr>
                                              <td><?php echo $fetchm->material_name;?></td>
                                              <td><?php echo $fetchm->uom;?></td>
                                              <td><?php echo $fetchm->used_quantity." Nos";?></td>
                                              <td><?php echo $fetchm->quantity_dmg." Nos";?></td>
                                              <td><?php echo $fetchm->theft_qty." Nos";?></td>
                                              <td><?php echo $fetchm->pndng_qty." Nos";?></td>
                                            </tr>
                                            <?php $jk++; } ?>
                                          </tbody>
                                        </table>
                                    </div>
                                    

                                    <?php
                                      $pcid = $_GET['id'];
                                      $sql_fetchpic = mysqli_query($con,"SELECT z.* FROM `prj_dpr_work` x , `prj_dpr_sitepic` z WHERE x.`id` = $pcid AND z.`site_name` = '$fetch->habitat' AND x.`unique_id` = z.`unique_id` AND x.`status`='1'");
                                        
                                      while($fetchpic = mysqli_fetch_object($sql_fetchpic)){   
                                    ?>
                                    <div class="col-lg-12">
                                      <legend><h5><b>Site Pic:-</b></h5></legend><br>
                                      <div class="col-lg-3">
                                        <div class="form-group">
                                          <a href="<?php echo 'sitepic/'.$fetchpic->site_pic;?>" data-lightbox="sitework"><img src="<?php echo 'sitepic/'.$fetchpic->site_pic;?>" width="225" class="thumbnail" height="150"></a>    
                                        </div>
                                      </div> 
                                      
                                    </div>
                                    <?php  } ?>
                                    </div>
                                  </td>
                                </tr>
                              </table>
            
                            </div>
                            </td>
                          </tr>
                        <?php
                          $i++; 
                          $j++;
                          } ?>
                    
                    </table>
                  </fieldset><br>

                  

          <fieldset>
            <legend><h5><b>Issues:-</b></h5></legend> 
            
              <div class="col-lg-12" style="border: 3px double cadetblue;">
                <?php
                  $sql_fetchise = mysqli_query($con,"SELECT x.*,y.* FROM `prj_dpr_site_issue` x , `prj_dpr_work` y WHERE y.id=$id AND x.unique_id = y.unique_id AND x.status='1' ");
                  while($fetchise = mysqli_fetch_object($sql_fetchise)){
                ?>

                <p style="margin-top: 20px;">
                  <b><?php echo $fetchise->issues; ?>: </b>
                  <span><?php echo $fetchise->site_issue; ?></span>
                </p>
                
              <?php } ?>
              </div>
            
          </fieldset><br>
                  
                            

				<?php
				$sql_fetchexp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_dpr_expense` x , `prj_dpr_work` y WHERE y.id=$id AND x.unique_id = y.unique_id AND x.status='1' ");
        		$fetchexp = mysqli_fetch_object($sql_fetchexp);
				?>

				<fieldset>
                    <legend><h5><b>Expenses:-</b></h5></legend>	


                    <div class="col-lg-12" style="border: 3px double cadetblue;">
                      <table class="table table-bordered table-hover" style="margin-top: 20px;">
                      <tr><b>Fuel</b></tr>
                      <td>Amount: <?php echo "Rs. " .$fetchexp->fuel_amount; ?></td>
                      <td>Distance Covered: <?php echo $fetchexp->distance_fuel." Kms";?></td>
                      <td>From: <?php echo $fetchexp->distance_from; ?></td>
                      <td>To: <?php echo $fetchexp->distance_to; ?></td>
                    </table>

                    <table class="table table-bordered table-hover">
                      <tr><b>Auto</b></tr>
                      <td>Amount: <?php echo "Rs. " .$fetchexp->auto_amount; ?></td>
                      <td>Distance Covered: <?php echo $fetchexp->distance_auto." Kms";?></td>
                      <td>From: <?php echo $fetchexp->auto_distance_from; ?></td>
                      <td>To: <?php echo $fetchexp->auto_distance_to; ?></td>
                    </table>

                    <table class="table table-bordered table-hover">
                      <tr><b>Labour</b></tr>
                      <td>Quantity : <?php echo $fetchexp->labour_no. " Nos";?></td>
                      <td>Amount: <?php echo "Rs. " .$fetchexp->labour_amount; ?></td>
                    </table>

                    <table class="table table-bordered table-hover">
                      <tr><b>Local Material Purchase</b></tr>
                      <td>Details : <?php echo $fetchexp->local_material_details;?></td>
                      <td>Quantity : <?php echo $fetchexp->local_material_qty. " Nos";?></td>
                      <td>Amount: <?php echo "Rs. " .$fetchexp->local_material_amt; ?></td>
                      <td>
                        Local Material Receipt : 
                        <a href="downloadlcl.php?id=<?php echo $fetchexp->id; ?>&&download_file=<?php echo $fetchexp->local_material_file; ?>"><?php echo $fetchexp->local_material_file; ?></a>
                      </td>
                    </table>

                    <table class="table table-bordered table-hover">
                      <tr><b>Other Details</b></tr>
                      <td>Details : <?php echo $fetchexp->other_details;?></td>
                      <td>Amount: <?php echo "Rs. " .$fetchexp->other_amount; ?></td>
                      <td>
                        Other Receipt : 
                        <a href="downloadoth.php?id=<?php echo $fetchexp->id; ?>&&download_file=<?php echo $fetchexp->other_file; ?>"><?php echo $fetchexp->other_file; ?></a>
                      </td>
                    </table>
                    </div>
				</fieldset><br>

        <fieldset>
            <legend><h5><b>Employee Remarks:-</b></h5></legend>
            <div class="col-lg-4">  
              <div class="form-group">
                <label for="remarks">Remarks: </label>
                <?php 
                  $reid = $_GET['id'];
                  $remark = mysqli_query($con,"SELECT remarks from `prj_dpr_work` WHERE id = '$reid'");
                  $fetchr = mysqli_fetch_object($remark);
                  echo $fetchr->remarks;
                ?>
              </div>
            </div>
        </fieldset>
      <?php } else{ //FOR NO WORK

                $dpid = $_GET['id'];
                $prj = mysqli_query($con,"SELECT x.`reason`, z.`pname` FROM `prj_dpr_work` x, `prj_dpr_subwork` y, `prj_project` z WHERE x.`id` = $dpid AND x.`unique_id` = y.`unique_id` AND y.`project_name` = z.`id` AND x.`status` = '1' ");
                $fetch_detail = mysqli_fetch_object($prj);
      ?>
        <fieldset>
          <legend><h5><b>Work Details:-</b></h5></legend>
          <div class="col-lg-12">
            <div class="col-lg-4">
              <h5><b>Project Name:</b> <?php echo $fetch_detail->pname; ?></h5>
            </div>
            <div class="col-lg-4">
              <h5><b>Reason:</b> <?php echo $fetch_detail->reason; ?></h5>
            </div>
          </div>
        </fieldset><br>

        <?php
          $idp = $_GET['id'];
          $sql_fetchexp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_dpr_expense` x , `prj_dpr_work` y WHERE y.`id`=$idp AND x.`unique_id` = y.`unique_id` AND x.`status`='1' ");
          $fetchexp = mysqli_fetch_object($sql_fetchexp);
        ?>

        <fieldset>
                    <legend><h5><b>Expenses:-</b></h5></legend> 

                    <table class="table table-bordered table-hover">
                      <tr><b>Fuel</b></tr>
                      <td>Amount: <?php echo "Rs. " .$fetchexp->fuel_amount; ?></td>
                      <td>Distance Covered: <?php echo $fetchexp->distance_fuel." Kms";?></td>
                      <td>From: <?php echo $fetchexp->distance_from; ?></td>
                      <td>To: <?php echo $fetchexp->distance_to; ?></td>
                    </table>

                    <table class="table table-bordered table-hover">
                      <tr><b>Auto</b></tr>
                      <td>Amount: <?php echo "Rs. " .$fetchexp->auto_amount; ?></td>
                      <td>Distance Covered: <?php echo $fetchexp->distance_auto." Kms";?></td>
                      <td>From: <?php echo $fetchexp->auto_distance_from; ?></td>
                      <td>To: <?php echo $fetchexp->auto_distance_to; ?></td>
                    </table>

                    <table class="table table-bordered table-hover">
                      <tr><b>Labour</b></tr>
                      <td>Quantity : <?php echo $fetchexp->labour_no. " Nos";?></td>
                      <td>Amount: <?php echo "Rs. " .$fetchexp->labour_amount; ?></td>
                    </table>

                    <table class="table table-bordered table-hover">
                      <tr><b>Local Material Purchase</b></tr>
                      <td>Details : <?php echo $fetchexp->local_material_details;?></td>
                      <td>Quantity : <?php echo $fetchexp->local_material_qty. " Nos";?></td>
                      <td>Amount: <?php echo "Rs. " .$fetchexp->local_material_amt; ?></td>
                      <td>
                        Local Material Receipt : 
                        <a href="downloadlcl.php?id=<?php echo $fetchexp->id; ?>&&download_file=<?php echo $fetchexp->local_material_file; ?>"><?php echo $fetchexp->local_material_file; ?></a>
                      </td>
                    </table>

                    <table class="table table-bordered table-hover">
                      <tr><b>Other Details</b></tr>
                      <td>Details : <?php echo $fetchexp->other_details;?></td>
                      <td>Amount: <?php echo "Rs. " .$fetchexp->other_amount; ?></td>
                      <td>
                        Other Receipt : 
                        <a href="downloadoth.php?id=<?php echo $fetchexp->id; ?>&&download_file=<?php echo $fetchexp->other_file; ?>"><?php echo $fetchexp->other_file; ?></a>
                      </td>
                    </table>
        </fieldset>

      <?php } ?>

      <!-- <?php
        //else{  //FOR STORE WORK

                //$dprid = $_GET['id'];
                //$prj = mysqli_query($con,"SELECT x.*,a.`distname`, z.`pname` FROM `prj_store_dpr_work` x,`prj_district` a, `prj_project` z WHERE x.`id` = $dprid AND x.`dist_id` = a.`id` AND x.`project_id` = z.`id` AND x.`status` = '1' ");
                //$fetch_detail = mysqli_fetch_object($prj);
      ?>
        <fieldset>
          <legend><h5><b>Work Details:-</b></h5></legend>
          <div class="col-lg-12">
            <div class="col-lg-4">
              <h5><b>Project Name:</b> <?php //echo $fetch_detail->pname; ?></h5>
            </div>
            <div class="col-lg-4">
              <h5><b>District:</b> <?php //echo $fetch_detail->distname; ?></h5>
            </div>
            <div class="col-lg-4">
              <h5><b>Reason:</b> <?php //echo $fetch_detail->reason; ?></h5>
            </div>
          </div>
        </fieldset><br>

          <?php
          //$idp = $_GET['id'];
          //$sql_fetchexp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_dpr_expense` x , `prj_dpr_work` y WHERE y.`id`=$idp AND x.`unique_id` = y.`unique_id` AND x.`status`='1' ");
          //$fetchexp = mysqli_fetch_object($sql_fetchexp);
        ?>

        <fieldset>
                    <legend><h5><b>Expenses:-</b></h5></legend> 
                    
                    <table class="table table-bordered table-hover">
                      <tr><b>Fuel</b></tr>
                      <td>Amount: <?php //echo "Rs. " .$fetchexp->fuel_amount; ?></td>
                      <td>Distance Covered: <?php //echo $fetchexp->distance_fuel." Kms";?></td>
                      <td>From: <?php //echo $fetchexp->distance_from; ?></td>
                      <td>To: <?php //echo $fetchexp->distance_to; ?></td>
                    </table>

                    <table class="table table-bordered table-hover">
                      <tr><b>Auto</b></tr>
                      <td>Amount: <?php //echo "Rs. " .$fetchexp->auto_amount; ?></td>
                      <td>Distance Covered: <?php //echo $fetchexp->distance_auto." Kms";?></td>
                      <td>From: <?php //echo $fetchexp->auto_distance_from; ?></td>
                      <td>To: <?php //echo $fetchexp->auto_distance_to; ?></td>
                    </table>

                    <table class="table table-bordered table-hover">
                      <tr><b>Labour</b></tr>
                      <td>Quantity : <?php// echo $fetchexp->labour_no. " Nos";?></td>
                      <td>Amount: <?php //echo "Rs. " .$fetchexp->labour_amount; ?></td>
                    </table>

                    <table class="table table-bordered table-hover">
                      <tr><b>Local Material Purchase</b></tr>
                      <td>Details : <?php// echo $fetchexp->local_material_details;?></td>
                      <td>Quantity : <?php //echo $fetchexp->local_material_qty. " Nos";?></td>
                      <td>Amount: <?php //echo "Rs. " .$fetchexp->local_material_amt; ?></td>
                      <td>
                        Local Material Receipt : 
                        <a href="downloadlcl.php?id=<?php //echo $fetchexp->id; ?>&&download_file=<?php //echo $fetchexp->local_material_file; ?>"><?php //echo $fetchexp->local_material_file; ?></a>
                      </td>
                    </table>

                    <table class="table table-bordered table-hover">
                      <tr><b>Other Details</b></tr>
                      <td>Details : <?php //echo $fetchexp->other_details;?></td>
                      <td>Amount: <?php //echo "Rs. " .$fetchexp->other_amount; ?></td>
                      <td>
                        Other Receipt : 
                        <a href="downloadoth.php?id=<?php //echo $fetchexp->id; ?>&&download_file=<?php //echo $fetchexp->other_file; ?>"><?php //echo $fetchexp->other_file; ?></a>
                      </td>
                    </table>
        </fieldset>

      <?php //} ?> -->
          	</div>
        </div>
							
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
