<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
 

<!DOCTYPE html>
<html lang="en">
   <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>BOM vs Dispatch: Suryam Group</title>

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
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
        <link rel="shortcut icon" href="images/favicon.png" />
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->

        <!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->

<!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
         <script>
          $(document).ready(function() {
            startclock ();
          })
        </script>

        <script>
          $(document).ready(function() {
            startclock ();
            $('#proid').DataTable();
          })
        </script>

        <style>
          td{
            padding: 4px !important;
            border: 2px solid darkgrey !important;
          }
        </style>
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
                <h4 class="page-header">BOM vs Dispatch Report</h4>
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
                  $pid = $_GET['pid'];
                  $spid = $_GET['spid'];

                  $history = -1;
                ?>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <!-- <span style="float:right; padding-right:10px;">
                  <a href="download_project_distwise_report.php?id=<?php echo $id;?>&pid=<?php echo $pid;?>&spid=<?php echo $spid;?>" class="btn btn-primary btn-xs" style="float: right; height:20px; margin-left: 10px; text-decoration:none;" ><b>Download</b></a>        
                </span> --> 

                <span style="float:right;">
          <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        </span> 
                   
      <fieldset>
          <legend><h5><b> Details:-</b></h5></legend>  
          <div style="text-align: center;">
            <div class="col-lg-12">
                <div class="col-lg-3">              
                  <div class="form-group">
                      <label for="prjct">Project: </label>
                      <?php
                        $pid = $_GET['pid'];
                        $prjqry = mysqli_query($con,"SELECT a.*, b.`id`, a.`id` as newid FROM prj_project a, prj_order b WHERE a.`status`='1' AND b.`id`='$pid' AND b.`project_name`=a.`id`");
                        $prjobj = mysqli_fetch_object($prjqry);
                        echo $prjobj->pname;
                      ?>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="sbprjct">Sub Project: </label>
                    <?php
                      $spid = $_GET['spid'];
                      $sprjqry = mysqli_query($con,"SELECT * FROM prj_subproject WHERE status = '1' AND id = '$spid'");
                      $sprjobj = mysqli_fetch_object($sprjqry);
                      echo $sprjobj->spname;
                    ?>
                  </div>
                </div>
            </div>
        </fieldset>

  

  <table class="table table-bordered" style="border: 3px double black;">
    <thead style="background-color: #a9a9a9;">
      <tr>
        <!-- <th>SL. NO.</th> -->
        <th>BMS</th>
        <th>SUB BMS</th>
        <th>MATERIALS</th>
        <th>UOM</th>
        <th>QTY/UNIT</th>
        <th>TOTAL UNIT</th>
        <th>TOTAL QTY</th>
        <th>DISPATCHED</th>
        <th>PENDING</th>
        <th>%</th>
      </tr>
    </thead>
    <tbody>

      <?php 

    $myqry = mysqli_query($con, "SELECT d.`bms_supply`, d.`id` as bid FROM prj_bms_supply_mstr d, prj_manpower_tow c WHERE c.`project_id`='$prjobj->newid' AND c.`unique_id`=d.`unique_id` GROUP BY d.`id`");
    $cntu = mysqli_num_rows($myqry);
   
    $i = 1;
    while ($myobj = mysqli_fetch_object($myqry)) {

  ?>

      <?php
        $nwqry = mysqli_query($con, "SELECT a.`sub_bms`, a.`id` as aid FROM `prj_sub_bms` a, `prj_bms_supply_mstr` b WHERE a.`main_bms_id`='$myobj->bid' AND a.`bms_type` = 'Supply' GROUP BY a.`sub_bms` ");
      
        $cntr = mysqli_num_rows($nwqry);

        while($nwobj = mysqli_fetch_object($nwqry)){

          $pj = $_GET['pid'];
          $spj = $_GET['spid'];

          $mtqr = mysqli_query($con,"SELECT x.*, y.`material_name`, y.`uom`, y.`id` as mtrid FROM `prj_material_info` x, `prj_material` y WHERE x.`project_id` = $pj AND x.`sub_id` = $spj AND x.`sub_work` = '$nwobj->aid' AND x.`material_name` = y.`id`");

          $_SESSION['cntr'] = mysqli_num_rows($mtqr);

          $_SESSION['mlti'] = $_SESSION['cntr'] + 1;
      ?>
<tr>
  <td rowspan="<?php echo $_SESSION['mlti']; ?>" style="vertical-align : middle;text-align:center;background: antiquewhite;"><?php echo "<b>" .$myobj->bms_supply."</b>"; ?></td>

  <td rowspan="<?php echo $_SESSION['mlti']; ?>" style="vertical-align : middle;text-align:center;background: aliceblue;"><?php echo "<b>" .$nwobj->sub_bms."</b>"; ?></td>
</tr>
        
      <?php 
        $mt = 1;
        while($ftqry = mysqli_fetch_object($mtqr)){ 
      ?>
      <tr rowspan="<?php echo $_SESSION['mlti']; ?>">
        <td colspan="1"><?php echo $ftqry->material_name; ?></td>
        <td><?php echo $ftqry->uom; ?></td>
        <td><?php if($ftqry->qty != '' ){ $qtn = $ftqry->qty; echo round($qtn,2); }else{$qtn = '0'; echo $qtn;} ?></td>
        <td>
        <?php
          $pjd = $_GET['pid'];
          $unt = mysqli_query($con,"SELECT SUM(y.`qty`) as tunit FROM `prj_order` x, `prj_order_add` y WHERE x.`id` = $pjd AND x.`unique_id` = y.`unique_id`");
          $funt = mysqli_fetch_object($unt);
          $unty = $funt->tunit;
          echo $unty;
        ?>
        </td>
        <td>
          <?php
            $vrty = $ftqry->qty * $unty;
            if(isset($vrty)){
              echo round($vrty,2); 
            }else{
              echo 0;
            }
          ?>
        </td>
        <td>
          <?php
            $dspq = mysqli_query($con,"SELECT y.`dispatched_qty_pr` FROM `prj_requisition` x, `prj_dispatch_initial_pr_material` y WHERE x.`project_name` = '$pj' AND x.`sp_id` = '$spj' AND x.`reqno` = y.`pr_no` AND y.`matrl_id_pr` = '$ftqry->mtrid' ");
            $ftdsp = mysqli_fetch_object($dspq);
            if(isset($ftdsp->dispatched_qty_pr)){
              $dspt = $ftdsp->dispatched_qty_pr;
              echo round($dspt,2);
            }else{
              $dspt = "0";
              echo $dspt;
            }
          ?>
        </td>
        <td><?php $pndg = $vrty - $dspt; echo round($pndg,2); ?></td>
        <td>
          <?php 
            if($vrty != 0){
              $workper = (($vrty - $pndg)/$vrty)*100;
              $fre = round($workper,2);
              echo round($fre,2);
            }else{
              echo 0;
            } 
          ?>
        </td>
      </tr>
    <?php $mt++; } } ?>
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