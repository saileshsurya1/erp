<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Valuation Details: Suryam Group</title>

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
		
		<link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>


<!-- To Fix table header -->
<style>
  th {
    background: white;
    position: sticky;
    top: 50px;
    box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.6);
  }
</style>
<!-- To Fix table header -->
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
                        <h5 class="page-header" style="color: brown;">PROJECT VALUATION DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php	
          $id=$_GET['id'];
          $sql_fetch = mysqli_query($con,"SELECT x.*, z.`pname`,a.`spname` FROM `prj_valuation` x , `prj_project` z, `prj_subproject` a WHERE x.`id` = $id AND x.`project_id` = z.`id` AND x.`subprj_id` = a.`id` AND x.`status` = '1' ");
          $fetch = mysqli_fetch_object($sql_fetch);
        ?>			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
		<span style="float:right;">
		<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
		</span>	 	
				<fieldset>
          <legend><h5><b>Valuation Details:-</b></h5></legend>	
	        <div class="container" style="text-align: center;">
            <div class="col-lg-12">
                <div class="col-lg-3">              
                    <div class="form-group">
                        <label for="pono">Project Name: </label>
                           <?php if(isset($fetch->pname)){ echo $fetch->pname;} ?>
                    </div>
                </div>
                <div class="col-lg-3">  
                    <div class="form-group">
                        <label for="loa_date">Sub Project Name: </label>
                        <?php if(isset($fetch->spname)){ echo $fetch->spname;} ?>
                    </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="award_value">Project Value: </label>
                      <?php if(isset($fetch->project_value)){ echo"<b>Rs. " .number_format($fetch->project_value)."</b>"; } ?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">Unit Cost: </label>
                      <?php if(isset($fetch->unit_cost)){ echo"<b>Rs. " .number_format($fetch->unit_cost)."</b>"; } ?>
                  </div>
                </div>
            </div>
				</fieldset>
        <table class="table table-bordered table-hover" style="margin-top: 15px;">
          <tr>
            <td><b>Maintenance</b></td>
            <td><b><?php if(isset($fetch->maintenance)){ echo $fetch->maintenance; } ?></b></td>
            <td><b>Percent :</b> <?php if(isset($fetch->prcnt)){ echo $fetch->prcnt." %"; } ?></td>
            <td><b>Value :</b> <?php if(isset($fetch->main_vlu)){ echo "Rs. ". $fetch->main_vlu; } ?></td>
            <td><b>GST :</b> <?php if(isset($fetch->main_gst)){ echo $fetch->main_gst." %"; } ?></td>
            <td><b>Basic Value :</b> <?php if(isset($fetch->main_basic)){ echo "Rs. ". $fetch->main_basic; } ?></td>
            <td><b>GST Value :</b> <?php if(isset($fetch->main_gst_val)){ echo "Rs. ". $fetch->main_gst_val; } ?></td>
            <td><b>Period :</b> <?php if(isset($fetch->main_time)){ echo $fetch->main_time." Yrs"; } ?></td>
            <td><b></b> <?php if(isset($fetch->select_main)){ echo $fetch->select_main; } ?></td>
            <td><b>Mode :</b> <?php if(isset($fetch->select_main_mode)){ echo $fetch->select_main_mode; } ?></td>
          </tr>

          <tr>
            <td><b>DB Cost</b></td>
            <td><b>Percent :</b> <?php if(isset($fetch->db_prcnt)){ echo $fetch->db_prcnt." %"; } ?></td>
            <td colspan="8"><b>Value :</b> <?php if(isset($fetch->db_vlu)){ echo "Rs. ". $fetch->db_vlu; } ?></td>
          </tr>

          <tr>
            <td><b>Supply Cost</b></td>
            <td><b><?php if(isset($fetch->supply)){ echo $fetch->supply; } ?></b></td>
            <td><b>Percent :</b> <?php if(isset($fetch->supply_prcnt)){ echo $fetch->supply_prcnt." %"; } ?></td>
            <td><b>Value :</b> <?php if(isset($fetch->supply_vlu)){ echo "Rs. ". $fetch->supply_vlu; } ?></td>
            <!-- <td><b>GST :</b> <?php if(isset($fetch->supply_gst)){ echo $fetch->supply_gst." %"; } ?></td>
            <td><b>Basic Value :</b> <?php if(isset($fetch->supply_basic)){ echo "Rs. ". $fetch->supply_basic; } ?></td>
            <td colspan="4"><b>GST Value :</b> <?php if(isset($fetch->supply_gst_val)){ echo "Rs. ". $fetch->supply_gst_val; } ?></td> -->
          </tr>

          <tr>
            <td><b>Trial Run Cost</b></td>
            <td><b><?php if(isset($fetch->trial_cost)){ echo $fetch->trial_cost; } ?></b></td>
            <td><b>Percent :</b> <?php if(isset($fetch->trial_prcnt)){ echo $fetch->trial_prcnt." %"; } ?></td>
            <td><b>Value :</b> <?php if(isset($fetch->trial_vlu)){ echo "Rs. ". $fetch->trial_vlu; } ?></td>
            <td><b>GST :</b> <?php if(isset($fetch->trial_gst)){ echo $fetch->trial_gst." %"; } ?></td>
            <td><b>Basic Value :</b> <?php if(isset($fetch->trial_basic)){ echo "Rs. ". $fetch->trial_basic; } ?></td>
            <td colspan="4"><b>GST Value :</b> <?php if(isset($fetch->trial_gst_val)){ echo "Rs. ". $fetch->trial_gst_val; } ?></td>
          </tr>

          <tr>
            <td><b>Commissioning Cost</b></td>
            <td></td>
            <td><b>Percent :</b> <?php if(isset($fetch->comission_prcnt)){ echo $fetch->comission_prcnt." %"; } ?></td>
            <td><b>Value :</b> <?php if(isset($fetch->comission_vlu)){ echo "Rs. ". $fetch->comission_vlu; } ?></td>
            <!-- <td><b>GST :</b> <?php if(isset($fetch->comission_gst)){ echo $fetch->comission_gst." %"; } ?></td>
            <td><b>Basic Value :</b> <?php if(isset($fetch->comission_basic)){ echo "Rs. ". $fetch->comission_basic; } ?></td>
            <td colspan="4"><b>GST Value :</b> <?php if(isset($fetch->comission_gst_val)){ echo "Rs. ". $fetch->comission_gst_val; } ?></td> -->
          </tr>
        </table>

        <fieldset>
          <legend><h5><b>BMS Supply</b></h5></legend>
          <a href="bms_valuation.php?id=<?php echo $_GET['id']; ?>" style="text-decoration:none;float: right;" class="btn btn-warning btn-xs"><b>Edit</b></a>
        </fieldset>

        <table class="table table-bordered table-hover" style="margin-top: 15px;">

          <thead>
            <tr>
              <th>Sl. No</th>
              <th>Billing Milestone</th>
              <th>Percent</th>
              <th>Supply Cost</th>
              <th>GST%</th>
              <th>Basic Value</th>
              <th>GST Value</th>
            </tr>
          </thead>

          <?php 
            $new_id = $_GET['id'];      
            $sql_fetchs = mysqli_query($con,"SELECT z.*, a.`bms_supply` FROM `prj_valuation` x, `prj_bms_valuation` y , `prj_bms_supply_valuation` z , `prj_bms_supply_mstr` a WHERE x.`id` = $new_id AND x.`project_id` = y.`project_id` AND x.`subprj_id` = y.`subprj_id` AND y.`unique_id` = z.`unique_id` AND z.`bms_supply_id` = a.`id` AND x.`status`='1' ");

            $i = 1;
            // $fetchs = mysqli_fetch_object($sql_fetchs);

            while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                
                <tbody>
                  <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php if(isset($fetchs->bms_supply)){ echo $fetchs->bms_supply; } ?></td>
                    <td><?php if(isset($fetchs->supply_prcnt)){ echo $fetchs->supply_prcnt." %"; } ?></td>
                    <td><?php if(isset($fetchs->supply_vlu)){ echo "Rs. ".$fetchs->supply_vlu; } ?></td>
                    <td><?php if(isset($fetchs->supply_gst)){ echo $fetchs->supply_gst." %"; } ?></td>
                    <td><?php if(isset($fetchs->supply_basic)){ echo "Rs. ".$fetchs->supply_basic; } ?></td>
                    <td><?php if(isset($fetchs->supply_gst_val)){ echo "Rs. ".$fetchs->supply_gst_val; } ?></td>
                  </tr>
                </tbody>
            <?php
              $i++; 
              } ?>

              <tr>
                <td colspan="3"><b>Total</b></td>
                <td><?php 
                      $new_id = $_GET['id'];
                      $sql_fetchs = mysqli_query($con,"SELECT SUM(z.supply_vlu) as mixsupl FROM `prj_valuation` x, `prj_bms_supply_valuation` z WHERE x.`id` = $new_id AND x.`status`='1' ");
                      $ftcha = mysqli_fetch_object($sql_fetchs);
                      echo "Rs. " .$ftcha->mixsupl;
                    ?> 
                </td>
              </tr>
          
        </table>

        <fieldset>
          <legend><h5><b>BMS Work</b></h5></legend>
        </fieldset>

        <table class="table table-bordered table-hover" style="margin-top: 15px;">

          <thead>
            <tr>
              <th>Sl. No</th>
              <th>Billing Milestone</th>
              <th>Percent</th>
              <th>Commissioning Cost</th>
              <th>Trial Run Cost</th>
              <th>GST%</th>
              <th>Basic Value</th>
              <th>GST Value</th>
            </tr>
          </thead>

          <?php 
            $new_id = $_GET['id'];      
            $sql_fetchs = mysqli_query($con,"SELECT z.*, a.`bms_work` FROM `prj_valuation` x, `prj_bms_valuation` y , `prj_bms_work_valuation` z , `prj_bms_work_mstr` a WHERE x.`id` = $new_id AND x.`project_id` = y.`project_id` AND x.`subprj_id` = y.`subprj_id` AND y.`unique_id` = z.`unique_id` AND z.`bms_work_id` = a.`id` AND x.`status`='1' ");

            $i = 1;
            // $fetchs = mysqli_fetch_object($sql_fetchs);

            while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                
                <tbody>
                  <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php if(isset($fetchs->bms_work)){ echo $fetchs->bms_work;} ?></td>
                    <td><?php if(isset($fetchs->work_prcnt)){ echo $fetchs->work_prcnt." %";} ?></td>
                    <td><?php if(isset($fetchs->work_vlu)){ echo "Rs. ".$fetchs->work_vlu;} ?></td>
                    <td><?php if(isset($fetchs->trial_vlu)){ echo "Rs. ".$fetchs->trial_vlu; }?></td>
                    <td><?php if(isset($fetchs->comission_gst)){ echo "Rs. ".$fetchs->comission_gst; }?></td>
                    <td><?php if(isset($fetchs->comission_basic)){ echo "Rs. ".$fetchs->comission_basic; }?></td>
                    <td><?php if(isset($fetchs->comission_gst_val)){ echo "Rs. ".$fetchs->comission_gst_val; }?></td>
                  </tr>
                </tbody>
            <?php
              $i++; 
              } ?>

              <tr>
                <td colspan="3"><b>Total</b></td>
                <td><?php 
                      $new_id = $_GET['id'];
                      $sql_fetchs = mysqli_query($con,"SELECT SUM(z.work_vlu) as mixwrk, SUM(z.trial_vlu) as mixtrl  FROM `prj_valuation` x, `prj_bms_work_valuation` z WHERE x.`id` = $new_id AND x.`status`='1' ");
                      $ftcha = mysqli_fetch_object($sql_fetchs);
                      echo "Rs. " .$ftcha->mixwrk;
                    ?> 
                </td>
                <td>
                  <?php echo "Rs. " .$ftcha->mixtrl; ?>
                </td>
              </tr>
          
        </table>
                        
              
            </div>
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
