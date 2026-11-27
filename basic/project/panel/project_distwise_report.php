<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Vendor Distwise Report : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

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
        <script src="jquery.table2excel.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
        <link rel="shortcut icon" href="images/favicon.png" />

        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

        <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <style>
            label{
                text-align: center;
            }
            .glyphicon{
                line-height: 0 !important;
            }
        </style>

        <!-- DATETIMEPICKER CDNs -->
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
  });
</script>

<script>
  $(document).ready(function() {
    $('#proid,#table2excel').DataTable({
        responsive: true,
    });
  })
</script>

    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color:#2e5f77;">
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

      <div id="page-wrapper">
         <div class="row">
            <div class="col-lg-12">
              <div class="col-lg-6">
                <h4 class="page-header">Project Distwise Report</h4>
              </div>
              <div class="col-lg-6">
                <!-- Doubt -->
                <form method="post" class="form-inline" action="vndr_stck_ftch.php" style="margin-top: 40px;float: right;">
                </form>
              </div>
            </div>
                    <!-- /.col-lg-12 -->
                </div>

                <?php 
                  $id = $_GET['id'];
                  $pid = $_GET['pid'];
                  $spid = $_GET['spid'];
                  $nwqry = mysqli_query($con,"SELECT * FROM prj_bms_work_mstr WHERE id = '$id'");
                  $nwobj = mysqli_fetch_object($nwqry);

                  $history = -1;
                ?>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right; padding-right:10px;">
                  <a href="download_project_distwise_report.php?id=<?php echo $id;?>&pid=<?php echo $pid;?>&spid=<?php echo $spid;?>" class="btn btn-primary btn-xs" style="float: right; height:20px; margin-left: 10px; text-decoration:none;" ><b>Download</b></a>        
                </span> 

                <span style="float:right;">
          <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        </span> 
                   
      <fieldset>
          <legend><h5><b> Details:-</b></h5></legend>  
          <div style="text-align: center;">
            <div class="col-lg-12">
                <div class="col-lg-3">              
                    <div class="form-group">
                        <label for="jon">Project: </label>
                          <?php
                              $pid = $_GET['pid'];
                              $prjqry = mysqli_query($con,"SELECT * FROM prj_project WHERE status = '1' AND id = '$pid'");
                              $prjobj = mysqli_fetch_object($prjqry);
                              echo $prjobj->pname; 
                          ?>
                    </div>
                </div>
                <div class="col-lg-3">  
                    <div class="form-group">
                        <label for="valu">Sub Project: </label>
                          <?php
                              $spid = $_GET['spid'];
                              $sprjqry = mysqli_query($con,"SELECT * FROM prj_subproject WHERE status = '1' AND id = '$spid'");
                              $sprjobj = mysqli_fetch_object($sprjqry);
                              echo $sprjobj->spname; 
                          ?>
                    </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="dte">BM: </label>
                      <?php     
                          if(isset($nwobj->bms_work)){ echo $nwobj->bms_work; }
                      ?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">Description: </label>
                      <?php     
                          if(isset($nwobj->bms_work_alias)){ echo $nwobj->bms_work_alias; }
                      ?>
                  </div>
                </div>
            </div>
        </fieldset>
        
            <table class="table table-bordered" style="border: 3px double black;" id="table2excel">
              <thead style="background-color: #a9a9a9;">
                <tr>
                  <th>SL. NO.</th>
                  <th>DIST</th>
                  <th>BLOCK</th>
                  <th>GP</th>
                  <th>VILL</th>
                  <th>HABI</th>
                  <th>UNIT</th>
                  <th>DEPT VAL</th>
                  <th>COMP VAL</th>
                  <th>JOB VAL</th>
                  <th>VIEW</th>
                </tr>
              </thead>
              <tbody>

  <?php 
    $ftqry = mysqli_query($con,"SELECT x.*, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename` FROM prj_order_add x, prj_order_details y, prj_order z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d WHERE z.`project_name`='$pid' AND y.`sp_name`='$spid' AND x.`unique_id`=y.`unique_id` AND y.`unique_id`=z.`unique_id` AND a.`id`=x.`did` AND b.`id`=x.`bid` AND c.`id`=x.`gid` AND d.`id`=x.`vid`");

    $i = 1;
    while ($fetobj= mysqli_fetch_object($ftqry)) {

  ?>                      
        
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetobj->distname; ?></td>
            <td><?php echo $fetobj->blockname; ?></td>
            <td><?php echo $fetobj->gpname; ?></td>
            <td><?php echo $fetobj->villagename; ?></td>
            <td><?php echo $fetobj->habitatname; ?></td>
            <td><?php echo $fetobj->qty; ?></td>
            <td>
              <?php 
                $myqry = mysqli_query($con,"SELECT x.* FROM prj_bms_work_valuation x, prj_bms_valuation y WHERE x.`unique_id`=y.`unique_id` AND y.`project_id`='$pid' AND y.`subprj_id`='$spid'");
                $myobj = mysqli_fetch_object($myqry);

                if(isset($myobj->work_vlu)){
                  $cmb = $myobj->work_vlu;
                }else{
                  $cmb = 0;
                }

                $ans = $cmb*$fetobj->qty;

                echo $ans;
              ?>     
            </td>
            <td>
              <?php 
                $sqlqry = mysqli_query($con,"SELECT * FROM `prj_dpr_subwork` WHERE project_name='$pid' AND sub_prj_id='$spid' AND sub_work='$id' AND habitat='$fetobj->habitatname'");
                $sqlobj = mysqli_fetch_object($sqlqry);
                if(isset($sqlobj->work_value)){
                  $work = $sqlobj->work_value;
                }else{
                  $work = 0;
                }
                echo $work;
              ?>            
            </td>
            <td>
                <?php
                  $sqqry = mysqli_query($con,"SELECT y.`unit_price` FROM prj_joborder_req x, prj_joborder_req_dtls y, prj_sub_bms z WHERE x.`proj_id`='$pid' AND y.`sub_proj_id`='$spid' AND x.`uniqval`=y.`uniqcode` AND y.`bm`=x.`id` AND z.`main_bms_id`='$id'"); 
                  $sqobj = mysqli_fetch_object($sqqry);
                  if(isset($sqobj->unit_price)){
                    $jobval = $sqobj->unit_price;
                  }else{
                    $jobval = 0;
                  }
                  echo $jobval*$fetobj->qty;
                ?>
            </td>
            <td nowrap style="text-align:center;">
            <a href="project_vendorwise_report.php?id=<?php echo $id; ?>&pid=<?php echo $pid; ?>&spid=<?php echo $spid; ?>&did=<?php echo $fetobj->did; ?>&bid=<?php echo $fetobj->bid; ?>&gid=<?php echo $fetobj->gid; ?>&vid=<?php echo $fetobj->vid; ?>&habi=<?php echo $fetobj->habitatname; ?>&qty=<?php echo $fetobj->qty; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a> 
            </td>
          </tr>
          </tr>   
          <?php $i++; } ?>
        </tbody>

                      
                  
      </table>
             
        <div class="col-lg-12" style="padding: 20px;" id="mat_dtls">
          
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