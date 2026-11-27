<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: vw_ofc_mtrl.php <self page name>
# About Page: This page is used for view of assigned material details of Office project.
        
# Creation By: Prabhat Pani 
# Creation Date: 2021-08-18

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-18

# Linked Page(s): view_orders.php
# Database Tables: 

-->

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Office Material Details: Suryam Group</title>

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

<style>
  .focus:focus
    {
        background:black;
        color: white;
    }
    .focus{
      color: brown;
      text-decoration: none;
      font-size: 10px;
      font-weight: bolder;
      border-radius: 15px 50px;
      box-shadow: 3px 3px;
    }
    
    a:focus{
        color:green;
        font-size:11px;
        font-weight:bolder;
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
                        <h4 class="page-header">View Material Details</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php	
          $pid=$_GET['pid'];
          $spid = $_GET['spid'];
          $sql_fetch = mysqli_query($con,"SELECT y.`pname`,y.id as pride, z.`spname`, z.`id` as spide FROM `prj_ofc_bom` x, `prj_project` y, `prj_subproject` z WHERE x.`prj_id` = '$pid' AND x.`sprj_id` = '$spid' AND x.`prj_id` = y.`id` AND x.`sprj_id` = z.`id` AND x.`status` = '1' ");
          $fetch = mysqli_fetch_object($sql_fetch);

          $pnm = mysqli_query($con,"SELECT pname FROM prj_project WHERE id = '$pid' ");
          $fpnm = mysqli_fetch_object($pnm);

          $spnm = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id = '$spid' ");
          $fspnm = mysqli_fetch_object($spnm);
        ?>
                <!-- /.row -->
  <div class="row">
                <!-- Body Starts Here --> 

                <span>
                  <a href="req_ofc.php?pid=<?php echo $pid; ?>&spid=<?php echo $spid; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;background: darkcyan;">Requisition Form</a>
                </span>
                   
		<span style="float:right;">
		  <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
		</span>	 


				<fieldset>
          <legend><h5><b>Material Details</b></h5></legend>
          <div class="col-lg-12" style="margin-top: 20px;margin-bottom: 30px;">
            <div class="col-lg-6">
              <h5><b>Project Name: </b><?php echo $fpnm->pname;  ?></h5>
            </div>
            <div class="col-lg-6">
              <h5><b>Sub-project Name: </b><?php echo $fspnm->spname;  ?></h5>
            </div>
          </div>

            <table class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>Billing Milestone</th>
                  <!-- <th>Sl. No</th> -->
                  <th>Material Name</th>
                  <th>UOM</th>
                </tr>
              </thead>

              <?php   
                          
                $prid = $_GET['pid'];
                $spjid = $_GET['spid'];
                $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`sub_bms`, z.* FROM `prj_ofc_mat` x, `prj_sub_bms` y, `prj_ofc_bom` z WHERE z.`prj_id` = $prid AND z.`sprj_id` = $spjid AND x.`unique_id`= z.`unique_id` AND x.`bms_supply` = y.`id` AND z.`status`='1'  GROUP BY y.`sub_bms` ");
                $i = 1;
                  // $fetchs = mysqli_fetch_object($sql_fetchs);

                while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
    
                  <tbody>

                    <?php

                      $sql_fetch1 = mysqli_query($con,"SELECT x.*,y.`sub_bms`, z.`material_name` FROM `prj_ofc_mat` x, `prj_sub_bms` y, `prj_material` z WHERE x.`unique_id`= '$fetchs->unique_id' AND x.`bms_supply` = y.`id` AND x.`bms_supply` = '$fetchs->bms_supply' AND x.`mat_id` = z.`id` ");

                      $cntu = mysqli_num_rows($sql_fetch1);
                      
                    ?>

                    <td rowspan="<?php echo $cntu+1; ?>" style="background: lightgreen;font-weight: bold;">
                      <?php if (isset($fetchs->sub_bms)) { echo $fetchs->sub_bms; } ?>
                    </td>

                    <?php
                      $jk = 1;
                      while ($fetchs1 = mysqli_fetch_object($sql_fetch1)) {
                    ?>

                    <tr>
                      <!-- <td><?php echo $jk; ?></td> -->
                      <td><?php if (isset($fetchs1->material_name)) { echo $fetchs1->material_name; } ?></td>
                      <td><?php if (isset($fetchs1->uom)) { echo $fetchs1->uom; } ?></td>
                      
                    </tr>
                    <?php $jk++; } ?>
                  </tbody>
                
                <?php $i++; } ?>
              </table>

          </fieldset>

          <script>
            $(document).ready(function(){
              $("#reqt").click(function(){
                $("#collapse6").toggle();
              });
            });
          </script>

          <fieldset>
            <button id="reqt" class="focus">REQUISITION DETAILS</button>

            <div class="accordion">
          <div id="collapse6" style="display: none;">
            <fieldset>
                      <legend><h5><b>Requisition Details:-</b></h5></legend>

                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            
                            <th>Req No</th>
                            <th>Req Date</th>
                            <th>Placed By</th>
                            <th>Sub Work</th>
                            <th>More Details</th>
                            <th>Operation</th>
                          </tr>
                        </thead>

                        <?php   
                          
                          $pid = $_GET['pid'];
                          $spid = $_GET['spid'];

                          $sql_fetchm = mysqli_query($con,"SELECT x.*,z.`sub_bms`,b.`fullname` FROM `prj_requisition` x, `prj_sub_bms` z, `mstr_emp` b, `prj_req_approval` d WHERE x.`project_name`= $pid AND x.`sp_id` = $spid AND x.`unique_id` = d.`unique_id` AND d.`approve` = '1' AND x.`sub_work` = z.`id` AND x.`req_person` = b.`id` AND x.`status`='1'");
                          $i = 1;

                          while ($fetchm = mysqli_fetch_object($sql_fetchm)) { 
                              $req_no = $fetchm->reqno;?>
                              <tbody>
                                <tr>
                                  <td><?php echo $i; ?></td>
                  
                                  <td>
                                    <?php 
                                      if (isset($fetchm->reqno)){ 
                                        echo $fetchm->reqno; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php 
                                      if (isset($fetchm->req_date)){ 
                                        echo $fetchm->req_date; 
                                    } ?>
                                  </td>
                                  <td>
                                    <?php
                                      $place = mysqli_query($con, "SELECT b.`fullname` FROM `prj_requisition` a, `mstr_emp` b WHERE a.`project_name`= $pid AND a.`sp_id` = $spid AND a.`placed_by` = b.`id` AND a.`status` = '1' ");
                                      $placeby = mysqli_fetch_object($place);

                                      echo $placeby->fullname;
                                    ?>
                                  </td>
                                  <td>
                                    <?php if (isset($fetchm->sub_bms)) { 
                                      echo $fetchm->sub_bms; } 
                                    ?>
                                  </td>
                                  
                                  <td>
                                    <div class="accordion">
                                      <a data-toggle="collapse" data-parent="#accordion" href="#collapse7-<?php echo $i;?>" style="text-decoration: none;">Click For More</a>
                                    </div>
                                  </td>
                                  <td>
                                    <!-- <a href="req_ofc.php?unique_id=<?php echo $fetchm->unique_id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
                                  </td>
                                </tr>
                              </tbody>

                              
              <tr>
                <td colspan='8'>
                  <div id="collapse7-<?php echo $i;?>" class="panel-collapse collapse"><br>
                    
                      <table class="table table-bordered table-hover" style="margin-top: 10px;">
                        <thead>
                          <tr id="disp">
                            <th>Sl. No</th>
                            <th>Material Name</th>
                            <th>UOM</th>
                            <th>Specs</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Total Amount</th>
                            <th>GST %</th>
                            <th>Total GST</th>
                            <th>Total Value</th>
                          </tr>
                        </thead>
                          <?php 
                            $pr_ide = $_GET['pid'];
                            $sp_ide = $_GET['spid'];

                            $sql_fetchs = mysqli_query($con,"SELECT x.*,y.material_name, SUM(x.final_qty) as fnl, SUM(x.total_amnt) as tlamt, SUM(x.total_gst) as tlgst, SUM(x.total_value) as tlvlu FROM `prj_requisition` z, `prj_requisition_bom` x, `prj_material` y WHERE z.`project_name` = $pr_ide AND z.`sp_id` = $sp_ide AND x.`unique_id` = z.`unique_id` AND x.`material_name` = y.`id` AND x.`status`='1' AND z.reqno = '$req_no' GROUP BY(x.material_name)");

                            $po = 1;
                            // $fetchs = mysqli_fetch_object($sql_fetchs);
                            while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                                <tbody>
                                  <tr>
                                    <td><?php echo $po; ?></td>
                                    <td><?php echo $fetchs->material_name; ?></td>
                                    <td><?php echo $fetchs->uom; ?></td>
                                    <td><?php echo $fetchs->specs; ?></td>
                                    <td><?php echo $fetchs->fnl.$fetchs->uom; ?></td>
                                    <td><?php echo $fetchs->unit_price; ?></td>
                                    <td><?php echo $fetchs->tlamt; ?></td>
                                    <td><?php echo $fetchs->gst." %"; ?></td>
                                    <td><?php echo $fetchs->tlgst; ?></td>
                                    <td><?php echo $fetchs->tlvlu; ?></td>
                                  </tr>
                                </tbody>
                            <?php
                              $po++; 
                              } ?>
                      </table>
                  </div>
                </td>
              </tr>
                          <?php
                            $i++; 
                            } ?>
                          </table>
                        </fieldset>
          </div>
        </div>
          </fieldset>
				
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
