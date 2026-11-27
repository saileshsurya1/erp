<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>BOM vs Dispatch Report : Suryam Group</title>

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
                <h4 class="page-header">Bill Of Material</h4>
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
                  
                  $history = -1;
                ?>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <!-- <span style="float:right; padding-right:10px;">
                  <a href="download_project_distwise_report.php?pid=<?php echo $pid;?>&spid=<?php echo $spid;?>" class="btn btn-primary btn-xs" style="float: right; height:20px; margin-left: 10px; text-decoration:none;" ><b>Download</b></a>        
                </span> --> <br><br>

            <table class="table table-bordered" style="border: 3px double black;" id="table2excel">
              <thead style="background-color: #a9a9a9;">
                <tr>
                  <th>SL. NO.</th>
                  <th>PROJECT</th>
                  <th>SUB PROJECT</th>
                  <th>DISPATCHED %</th>
                  <th>VIEW</th>
                </tr>
              </thead>
              <tbody>

  <?php 
    $ftqry = mysqli_query($con,"SELECT x.`project_name` as proj, y.`id`, y.`project_name`, z.`pname`, z.`id` as pid, a.`spname`, a.`id` as spid FROM prj_bill_material x, prj_order y, prj_project z, prj_subproject a WHERE x.`project_name`=y.`id` AND y.`project_name`=z.`id` AND x.`sub_id`=a.`id` GROUP BY spid");

    $i = 1;
    while ($fetobj= mysqli_fetch_object($ftqry)) {
  ?>               

        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetobj->pname; ?></td>
            <td><?php echo $fetobj->spname; ?></td>
            <td>
                <?php 
                    $mtqr = mysqli_query($con,"SELECT SUM(qty) as sqt FROM `prj_material_info` WHERE `project_id` = '$fetobj->id' AND `sub_id` = '$fetobj->spid'");
                    $ftsm = mysqli_fetch_object($mtqr);
                    $smqty = $ftsm->sqt;

                    $unt = mysqli_query($con,"SELECT SUM(y.`qty`) as tunit FROM `prj_order` x, `prj_order_add` y WHERE x.`id` = '$fetobj->id' AND x.`unique_id` = y.`unique_id`");
                    $funt = mysqli_fetch_object($unt);
                    $unty = $funt->tunit;

                    $ttls = $smqty * $unty;

                    $dspq = mysqli_query($con,"SELECT SUM(y.`dispatched_qty_pr`) as dspqr FROM `prj_requisition` x, `prj_dispatch_initial_pr_material` y WHERE x.`project_name` = '$fetobj->id' AND x.`sp_id` = '$fetobj->spid' AND x.`reqno` = y.`pr_no`");
                    $ftdsp = mysqli_fetch_object($dspq);
                    $ttld = $ftdsp->dspqr;

                    $pend = $ttls - $ttld;

                    if($ttls != 0){

                        $workper = (($ttls - $pend)/$ttls)*100;
                        $fre = round($workper,2);
                        echo round($fre,2);
                    }

                ?>
            </td>
            <td nowrap style="text-align:center;">
                <a href="bom_in.php?pid=<?php echo $fetobj->proj; ?>&spid=<?php echo $fetobj->spid; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a> 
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