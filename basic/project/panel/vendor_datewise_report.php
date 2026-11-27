<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Vendor Date Wise Report : Suryam Group</title>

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
                <h4 class="page-header">Vendor Date Wise Report</h4>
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
                  $bms_id = $_GET['sbid'];
                  $did = $_GET['did'];
                  $bid = $_GET['bid'];
                  $gid = $_GET['gid'];
                  $vid = $_GET['vid'];
                  $habitat = $_GET['habitat'];
                  $qty = $_GET['qty'];

                  $fqry = mysqli_query($con,"SELECT DISTINCT z.*, x.`pname`, x.`id` as prjid, y.`spname`, y.`pid`, y.`id` as spjid, a.`sub_proj_id`,a.`uniqcode`, a.`id` as jqid, a.`total`, d.`sub_bms` FROM `prj_vendor` b, `prj_project` x, `prj_subproject` y, `prj_joborder_req` z, `prj_joborder_req_dtls` a, `prj_sub_bms` d WHERE z.`jon` = '$id' AND x.`id`=y.`pid` AND y.`id`=a.`sub_proj_id` AND z.`first_stage_approve` = '1' AND z.`second_stage_approve` = '1' AND a.`uniqcode` = z.`uniqval` AND d.`id`=a.`bm`");

                  $fobj = mysqli_fetch_object($fqry);

                  $history = -1;
                ?>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right; padding-right:10px;">
                    <a href="download_vendor_datewise_report.php?id=<?php echo $id;?>&bms_id=<?php echo $bms_id;?>&did=<?php echo $did;?>&bid=<?php echo $bid;?>&gid=<?php echo $gid; ?>&vid=<?php echo $vid;?>&habitat=<?php echo $habitat;?>&qty=<?php echo $qty;?>" class="btn btn-primary btn-xs" style="float: right; height:20px; margin-left: 10px; text-decoration:none;" ><b>Download</b></a>            
                </span> 
                <span style="float:right;">
          <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        </span> 
                   
      <fieldset>
          <legend><h5><b>Valuation Details:-</b></h5></legend>  
          <div style="text-align: center;">
            <div class="col-lg-12">
                <div class="col-lg-3">              
                    <div class="form-group">
                        <label for="pono">JOB Order No.: </label>
                           <?php if(isset($fobj->jon)){ echo $fobj->jon;} ?>
                    </div>
                </div>
                <div class="col-lg-3">  
                    <div class="form-group">
                        <label for="loa_date">Project: </label>
                        <?php if(isset($fobj->pname)){ echo $fobj->pname;} ?>
                    </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="award_value">Sub Project: </label>
                      <?php if(isset($fobj->spname)){ echo $fobj->spname; } ?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">BMS: </label>
                      <?php 
                        
                        $sb = mysqli_query($con,"SELECT sub_bms FROM prj_sub_bms WHERE id = '$bms_id' ");
                        $ftcsb = mysqli_fetch_object($sb);
                        echo $ftcsb->sub_bms;
                      ?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">District: </label>
                      <?php 
                        
                        $dq = mysqli_query($con,"SELECT `distname` FROM  prj_district  WHERE id='$did'");
                        $do = mysqli_fetch_object($dq);
                        echo $do->distname;
                      ?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">Block: </label>
                      <?php 
                        
                        $bq = mysqli_query($con,"SELECT `blockname` FROM prj_block  WHERE id = '$bid' ");
                        $bo = mysqli_fetch_object($bq);
                        echo $bo->blockname;
                      ?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">GP: </label>
                      <?php 
                        
                        $gpq = mysqli_query($con,"SELECT `gpname` FROM prj_gpanchayat WHERE id = '$gid'");
                        $gpo = mysqli_fetch_object($gpq);
                        echo $gpo->gpname;
                      ?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">Village: </label>
                      <?php 
                        $vq = mysqli_query($con,"SELECT `villagename` FROM prj_village WHERE id = '$vid'");
                        $vo = mysqli_fetch_object($vq);
                        echo $vo->villagename;
                      ?>
                  </div>
                </div>
                 <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">Habitat: </label>
                      <?php 
                        
                        
                        echo $habitat;
                      ?>
                  </div>
                </div>
                 <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">Unit Total: </label>
                      <?php 
                        $bmi = $_GET['sbid'];
                        
                        
                        echo $qty;
                      ?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">Job Value: </label>
                      <?php 
                        $sumqry = mysqli_query($con,"SELECT unit_price FROM `prj_joborder_req_dtls`WHERE bm = '$bmi' AND `uniqcode` = '$fobj->uniqval'");
                        $sumfth = mysqli_fetch_object($sumqry);
                        if(isset($sumfth->unit_price)){
                            $sum = $sumfth->unit_price*$qty; 
                        }else{
                            $sum = '0';
                        }     
                            echo $sum;
                      ?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">Comp: </label>
                      <?php 
                        $workqry = mysqli_query($con,"SELECT `work_value` FROM `prj_dpr_subwork` WHERE project_name = '$fobj->prjid' AND sub_prj_id = '$fobj->spjid' AND sub_work = '$bms_id' AND vendor_name = '$fobj->vendor' AND `habitat`= '$habitat'");
                        $workfth = mysqli_fetch_object($workqry);
                        if(isset($workfth->work_value)){
                              $value = $workfth->work_value;
                          }else{
                              $value = '0';
                          }
                              echo $value;
              ?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">Pend: </label>
                      <?php 
                        $pend = ($sum - $value);
                        echo $pend;
                      ?>
                  </div>
                </div>
                <div class="col-lg-3">  
                  <div class="form-group">
                      <label for="unit_value">Work %: </label>
                      <?php 
                        if($sum==0){
                          $prc = 0;
                        }else{
                          $workper = (($sum - $pend)/$sum)*100;
                          $prc = round($workper,2);
                        }
                        echo $prc;
                      ?>
                  </div>
                </div>
            </div>
        </fieldset>
        
            <table class="table table-bordered" style="border: 3px double black;" id="table2excel">
              <thead style="background-color: #a9a9a9;">
                <tr>
                  <th>SL. NO.</th>
                  <th>DATE & TIME</th>
                  <th>WORK %</th>
                  <th>WORK VAL</th>
                  <th>REPORTED BY</th>
                </tr>
              </thead>
              <tbody>

  <?php 
  
    $ftqry = mysqli_query($con,"SELECT x.*,z.`fullname` FROM prj_dpr_subwork x,prj_dpr_work y,mstr_emp z WHERE x.`habitat`='$habitat' AND x.`unique_id`=y.`unique_id` AND z.`id`=y.`report_submit_by`");

    $i = 1;
    while ($fetch= mysqli_fetch_object($ftqry)) {

  ?>                      
        
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->created_on; ?></td>
            <td><?php echo $fetch->work_percent; ?></td>
            <td><?php echo $fetch->work_value; ?></td>
            <td><?php echo $fetch->fullname; ?></td>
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