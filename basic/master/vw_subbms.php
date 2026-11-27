<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 

function empname($con,$emp_id){

     $empname = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='$emp_id'");
            $fthe = mysqli_fetch_object($empname);
            return $fthe->fullname;
 }

  $id=$_GET['vid'];
          $sql_fetch = mysqli_query($con,"SELECT x.suply_cost,x.project_id,x.sproject_id,y.`pname`,y.id as pride FROM `prj_manpower_tow` x, `prj_project` y WHERE x.`id` = '$id' AND x.`project_id` = y.`id` AND x.`status` = '1' ");
          $fetch = mysqli_fetch_object($sql_fetch);
           $get_suplycost = $fetch->suply_cost;

?>


<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: vw_bms.php <self page name>
# About Page: This page is used for view of BMS details and assign SUB BMS.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-07-20

# Modification By: jyotirani panda
# Modification Date: 2022-09-10

# Linked Page(s): 
# Database Tables: prj_manpower_tow, prj_bms_supply_mstr, prj_bms_work_mstr,prj_sub_bms

-->

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>View Billing Milestone: Suryam Group</title>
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
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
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
                        <h4 class="page-header">View Billing Milestone</h4>

                    </div>

                    <!-- /.col-lg-12 -->
                </div>
             <!-- /.row -->
                <div class="row">

                   <?php if($_GET['msg']=='update') { ?><div class="alert alert-success">Sub Billing Milestone Updated Successfully
            </div>
                </div><?php } ?>
                <?php if($_GET['msg']=='add') {?> <div class="alert alert-success">Sub Billing Milestone Add Successfully
      </div><?php } ?>
                <!-- Body Starts Here --> 
                   
    <span style="float:right;">
    <a href="mngsubtow.php"><button  class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button></a>
    </span>  


        <fieldset>

        <?php

      if($get_suplycost=='No')
      {
        $sqlsupply = mysqli_query($con,"SELECT count(`main_bms_id`) as tot_supply FROM `prj_sub_bms` WHERE `project_id`='$fetch->project_id' AND  `sproject_id` IN ('$fetch->sproject_id') AND `bms_type`='Supply'");

          $get_tot_sup = mysqli_fetch_object($sqlsupply);
          $totalsupply = $get_tot_sup->tot_supply;

          $sqlwork= mysqli_query($con,"SELECT count(`main_bms_id`) as tot_work FROM `prj_sub_bms` WHERE `project_id`='$fetch->project_id' AND  `sproject_id` IN ('$fetch->sproject_id') AND `bms_type`='Work'");

          $get_tot_work = mysqli_fetch_object($sqlwork);
          $totalwork = $get_tot_work->tot_work;

          if($totalsupply!=$totalwork){

            echo "<h4 style='color:red;'>Work Sub Billing Milestone should be same with Supply Sub Billing Milestone according to there BMS.</h4>";
          }

      }


        ?>
          <legend>
            <h5>
              <b>Billing Milestone Details:-</b>
            </h5>
          </legend> 
          <div class="container">
            <div class="col-lg-12">
              <div class="col-lg-6">
                <div class="form-group">
                  <label for="pname">Project Name: </label>
                  <?php echo $fetch->pname; ?>
                </div>

              </div>

              <div class="col-lg-6">
                <div class="form-group">
                  <label for="pname">Sub Project Name: </label>
                  <?php
                    $spj = $fetch->sproject_id;
                    $exsp = explode(',',$spj);
                    $cn  = count($exsp);

                    for($nt = 0; $nt < $cn; $nt++){
                        $spq = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '$exsp[$nt]' ");
                        $ftsq = mysqli_fetch_object($spq);
                        if(isset($ftsq->spname)){
                          echo "<li>".$ftsq->spname."</li>";
                        }
                    }
                  ?>
                </div>
              </div>            
            </div>
          </div>

          <legend><h6><b>Supply</b></h6></legend>
          <table class="table table-bordered table-hover">
            <thead>
              <tr id="disp">
                <th style="text-align: center;">Sl. No</th>
                <th style="text-align: center;">Billing Milestone</th>
                <th style="text-align: center;">Description</th>
                <th style="text-align: center;">Alias</th>
                <th style="text-align: center;">HSN Code</th>
                <th style="text-align: center;">UOM</th>
                <th style="text-align: center;">Action</th>
                <th style="text-align: center;">Status</th>
              </tr>
            </thead>

            <?php 
              
              $getid = $_GET['vid'];
              $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`id` = $getid AND x.`unique_id` = y.`unique_id` AND x.`status`='1'");

              $i = 1;
              // $fetchs = mysqli_fetch_object($sql_fetchs);

              while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                <tbody>
                  <tr>
                    <td style="text-align: center;"><?php echo $i; ?></td>
                    <td style="text-align: center;"><?php echo $fetchs->bms_supply; ?></td>
                    <td style="text-align: center;"><?php echo $fetchs->bms_supply_desc; ?></td>
                    <td style="text-align: center;"><?php echo $fetchs->bms_supply_alias; ?></td>
                    <td style="text-align: center;"><?php echo $fetchs->bms_supply_ssc; ?></td>
                    <td style="text-align: center;"><?php echo $fetchs->bms_supply_uom; ?></td>
                    <td nowrap style="text-align: center;">
                      <!-- <div class="accordion"> -->
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse3-<?php echo $fetchs->id;?>" style="text-decoration: none;">View Sub BMS</a>&nbsp;&nbsp;&nbsp;
                      <!-- </div> -->

                      <?php
                        $try = mysqli_query($con,"SELECT id FROM `prj_sub_bms` WHERE main_bms_id = $fetchs->id AND project_id = $fetch->pride AND bms_type = 'Supply' ");
                        $cnttry = mysqli_num_rows($try);
                        if($cnttry < 1){ 
                      ?>
                      <a href="addsub_bms.php?supply_id=<?php echo $fetchs->id;?>&id=<?php echo $getid;?> " style="text-decoration:none;" class="btn btn-success btn-xs"><b>Assign Sub BMS</b></a>
                    <?php } ?>
                    <?php if($cnttry >= 1){ ?>
                      <a href="addsub_bms.php?edit_supply_id=<?php echo $fetchs->id; ?>&id=<?php echo $getid;?> " style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit Sub BMS</b></a>
                    <?php } ?>
                    </td>

                    <td>
                      
                     <?php
                    $sub_bms = mysqli_query($con,"SELECT sec_stage_approve, first_stage_aprrove FROM `prj_sub_bms` WHERE main_bms_id = $fetchs->id AND bms_type = 'Supply' ORDER BY id DESC limit 1");
                     $qys = mysqli_fetch_object($sub_bms);
                     $count = mysqli_num_rows($sub_bms);

                if($count>0)
                {
                 ?>


                  <?php if($qys->first_stage_aprrove == '1' && $qys->sec_stage_approve == '1'){
                      echo "<b style='color:green;'>Approved</b>";
                    }
                      if($qys->first_stage_aprrove == '2' || $qys->sec_stage_approve == '2'){
                      echo "<b style='color:orange;'>Recheck</b>";
                    }
                    if($qys->first_stage_aprrove == '0' && $qys->sec_stage_approve == '0'){
                      echo "<b style='color:orange;'>Pending</b>";
                    }
                     if($qys->first_stage_aprrove == '1' && $qys->sec_stage_approve == '0'){
                      echo "<b style='color:orange;'>PASSED</b>";
                    }
                    if($qys->first_stage_aprrove == '3' || $qys->sec_stage_approve == '3'){
                      echo "<b style='color:red;'>Rejected </b>";
                    }
                }else{
                     echo "<b style='color:blue;'>Not Initiated</b>";  
                }
               ?>
                               
                        
                    </td>
                  </tr>
                </tbody>

                <tr>
                  <td colspan='5'>
                    <div id="collapse3-<?php echo $fetchs->id;?>" class="panel-collapse collapse"><br>

                      <table class="table table-bordered table-hover">
                        <tr>
                        <th> Sub BMS:</th>
                         <th> Alias:</th>
                         <th> HSN Code:</th>
                         <th> UOM:</th>
                         <th> Status:</th>
                        
                      </tr>
                      <?php
                            $sub_bms = mysqli_query($con,"SELECT * FROM `prj_sub_bms` WHERE main_bms_id = $fetchs->id AND bms_type = 'Supply' ");
                            while($ftch_bms = mysqli_fetch_object($sub_bms)){
                               $count = mysqli_num_rows($sub_bms);

                            if($count>0)
                            {
                        ?>
                      <tr>
                        <td><?php echo $ftch_bms->sub_bms; ?></td>
                        <td><?php echo $ftch_bms->alias_name; ?></td>
                        <td><?php echo $ftch_bms->code; ?></td>
                        <td><?php echo $ftch_bms->uom; ?></td>
                        <td> 
                          <?php if($ftch_bms->first_stage_aprrove == '1' && $ftch_bms->sec_stage_approve == '1'){
                          echo "<b style='color:green;'>Approved</b>";
                            }
                          if($ftch_bms->first_stage_aprrove == '2' || $ftch_bms->sec_stage_approve == '2'){
                          echo "<b style='color:orange;'>Recheck</b>";
                        }
                        if($ftch_bms->first_stage_aprrove == '0' && $ftch_bms->sec_stage_approve == '0'){
                          echo "<b style='color:orange;'>Pending</b>";
                        }
                         if($ftch_bms->first_stage_aprrove == '1' && $ftch_bms->sec_stage_approve == '0'){
                          echo "<b style='color:orange;'>PASSED</b>";
                        }
                        if($ftch_bms->first_stage_aprrove == '3' || $ftch_bms->sec_stage_approve == '3'){
                          echo "<b style='color:red;'>Rejected </b>";
                        }
                      }
                      else{
                           echo "<b style='color:blue;'>Not Initiated</b>";  
                      } 
                    ?></td>
                      </tr>
                    <?php } ?>
                    </table>
           
                    </div>
                  </td>
                </tr>

            <?php $i++; } ?>
          </table>

          <legend><h6><b>Work</b></h6></legend>
          <table class="table table-bordered table-hover">
            <thead>
              <tr id="disp1">
                <th style="text-align: center;">Sl. No</th>
                <th style="text-align: center;">Billing Milestone</th>
                <th style="text-align: center;">Description</th>
                <th style="text-align: center;">Alias</th>
                <th style="text-align: center;">SAC Code</th>
                <th style="text-align: center;">UOM</th>
                <th style="text-align: center;">Action</th>
                <th style="text-align: center;">Status</th>
              </tr>
            </thead>

            <?php 
              
              $getid = $_GET['vid'];
              $sql_fetchs = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_work_mstr` y WHERE x.`id`=$getid AND x.`unique_id` = y.`unique_id` AND x.`status`='1'");

              $sqlsuppl = mysqli_query($con,"SELECT y.* FROM `prj_manpower_tow` x, `prj_bms_supply_mstr` y WHERE x.`id`=$getid AND x.`unique_id` = y.`unique_id` AND x.`status`='1'");

              
              $i = 1;

              // $fetchs = mysqli_fetch_object($sql_fetchs);

              while ($fetchs = mysqli_fetch_object($sql_fetchs)) {

                $get_datasupply = mysqli_fetch_object($sqlsuppl);

               ?>
                            
                <tbody>
                  <tr>
                    <td style="text-align: center;"><?php echo $i; ?></td>
                    <td style="text-align: center;"><?php echo $fetchs->bms_work; ?></td>
                    <td style="text-align: center;"><?php echo $fetchs->bms_work_desc; ?></td>
                    <td style="text-align: center;"><?php echo $fetchs->bms_work_alias; ?></td>
                    <td style="text-align: center;"><?php echo $fetchs->bms_work_ssc; ?></td>
                    <td style="text-align: center;"><?php echo $fetchs->bms_work_uom; ?></td>
                    <td nowrap style="text-align: center;">
                     <!--  <div class="accordion"> -->
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse4-<?php echo $fetchs->id;?>" style="text-decoration: none;">View Sub BMS</a>&nbsp;&nbsp;&nbsp;
                      <!-- </div> -->

                      <?php
                        $try = mysqli_query($con,"SELECT * FROM `prj_sub_bms` WHERE main_bms_id = $fetchs->id AND project_id = $fetch->pride AND bms_type = 'Work'");
                        //echo "SELECT * FROM `prj_sub_bms` WHERE main_bms_id = $fetchs->id AND project_id = $fetch->pride AND bms_type = 'Work'";
                        $cnttry = mysqli_num_rows($try);
                        if($cnttry < 1){ 
                      ?>
                      <?php if($get_suplycost == 'No') {?>
                      <a href="addsub_bms.php?work_id=<?php echo $fetchs->id; ?>&id=<?php echo $getid;?>&sup=<?php echo $get_datasupply->id;?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Assign Sub BMS</b></a>
                     <?php } else{?>
                       <a href="addsub_bms.php?work_id=<?php echo $fetchs->id; ?>&id=<?php echo $getid;?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Assign Sub BMS</b></a>
                     <?php } ?>
                    <?php } ?>
                    <?php if($cnttry >= 1){ ?>
                       <?php if($get_suplycost=='No') {?>
                      <a href="addsub_bms.php?edit_work_id=<?php echo $fetchs->id; ?>&id=<?php echo $getid;?>&sup=<?php echo $get_datasupply->id;?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit Sub BMS</b></a>
                         <?php } else{?>
                       <a href="addsub_bms.php?edit_work_id=<?php echo $fetchs->id; ?>&id=<?php echo $getid;?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit Sub BMS</b></a>    
                          <?php } ?>
                    <?php } ?>
                    </td>
                    <td>  
                     <?php
                            $sub_bms = mysqli_query($con,"SELECT sec_stage_approve,first_stage_aprrove FROM `prj_sub_bms` WHERE main_bms_id = $fetchs->id AND bms_type = 'Work' ORDER BY id DESC limit 1");
                            $qys = mysqli_fetch_object($sub_bms);

                            $count = mysqli_num_rows($sub_bms);

                if($count>0)
                {
                 ?>


                  <?php if($qys->first_stage_aprrove == '1' && $qys->sec_stage_approve == '1'){
                      echo "<b style='color:green;'>Approved</b>";
                    }
                      if($qys->first_stage_aprrove == '2' || $qys->sec_stage_approve == '2'){
                      echo "<b style='color:orange;'>Recheck</b>";
                    }
                    if($qys->first_stage_aprrove == '0' && $qys->sec_stage_approve == '0'){
                      echo "<b style='color:orange;'>Pending</b>";
                    }
                     if($qys->first_stage_aprrove == '1' && $qys->sec_stage_approve == '0'){
                      echo "<b style='color:orange;'>PASSED</b>";
                    }
                    if($qys->first_stage_aprrove == '3' || $qys->sec_stage_approve == '3'){
                      echo "<b style='color:red;'>Rejected </b>";
                    }
                }else{
                     echo "<b style='color:blue;'>Not Initiated</b>";  
                }
               ?>
                               </td>
                  </tr>
                </tbody>

                <tr>
                  <td colspan='5'>
                    <div id="collapse4-<?php echo $fetchs->id;?>" class="panel-collapse collapse"><br>

                      
                      <table class="table table-bordered table-hover">
                        <tr>
                        <th> Sub BMS:</th>
                         <th> Alias:</th>
                         <th> HSN Code:</th>
                         <th> UOM:</th>
                         <th> Status:</th>
                        
                      </tr>
                       <?php

                            $sub_bms = mysqli_query($con,"SELECT * FROM `prj_sub_bms` WHERE main_bms_id = $fetchs->id AND bms_type = 'Work' ");
                            while($ftch_bms = mysqli_fetch_object($sub_bms)){

                            $count = mysqli_num_rows($sub_bms);

                            if($count>0)
                            {
                        ?>
                      <tr>
                        <td><?php echo $ftch_bms->sub_bms; ?></td>
                        <td><?php echo $ftch_bms->alias_name;?></td>
                        <td><?php echo $ftch_bms->code; ?></td>
                        <td><?php echo $ftch_bms->uom; ?></td>
                        <td>
                        <?php if($ftch_bms->first_stage_aprrove == '1' && $ftch_bms->sec_stage_approve == '1'){
                          echo "<b style='color:green;'>Approved</b>";
                            }
                          if($ftch_bms->first_stage_aprrove == '2' || $ftch_bms->sec_stage_approve == '2'){
                          echo "<b style='color:orange;'>Recheck</b>";
                        }
                        if($ftch_bms->first_stage_aprrove == '0' && $ftch_bms->sec_stage_approve == '0'){
                          echo "<b style='color:orange;'>Pending</b>";
                        }
                         if($ftch_bms->first_stage_aprrove == '1' && $ftch_bms->sec_stage_approve == '0'){
                          echo "<b style='color:orange;'>PASSED</b>";
                        }
                        if($ftch_bms->first_stage_aprrove == '3' || $ftch_bms->sec_stage_approve == '3'){
                          echo "<b style='color:red;'>Rejected </b>";
                        }
                      }
                      else{
                           echo "<b style='color:blue;'>Not Initiated</b>";  
                      } 
                      
                    ?>
                 
               </td>
                      </tr>
                    <?php } ?>
                    </table>
                        
                    </div>
                  </td>
                </tr>

            <?php $i++; } ?>
          </table>
        </fieldset>
<table class="table table-bordered table-hover table-responsive">
              <tbody><tr id="disp1">
                <th>Sl. No</th>
                <th>Status</th>
                <th>By</th>
                <th>Date</th>
                <th>Messgae</th>  
              </tr>
          <?php 
            $resultapp = mysqli_query($con,"SELECT status,approve_date,dtlmsg,approve_by from prj_subbms_aprrove where project_id = '$fetch->project_id' AND  sproject_id IN ('$fetch->sproject_id')");
            $a=1;
            while($ftchappv = mysqli_fetch_object($resultapp)){
          ?>
                          
              <tr>
                <td><?=$a;?></td>
                <td> 
                  <?php 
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
                  ?>    
                </td>
                <td><?=empname($con,$ftchappv->approve_by)?></td>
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
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

    </body>
</html>
