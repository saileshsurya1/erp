<?php require_once('../../auth.php'); ?>
 <!-- ../authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Complete Status: Suryam Group</title>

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
                        <h4 class="page-header">Completed Status</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->       
          <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <span>
                            <!-- <button onclick="javascript:location.href='material_issue.php'" class="btn btn-success btn-xs" style="font-weight: bold;">MATERIAL ISSUE</button> -->
                            <!-- <a href="dpr_check.php" class="btn btn-success btn-xs">ADD DAILY REPORT</a> --> 

                            <a href="pr_status.php" class="btn btn-info btn-xs"><b>PENDING</b></a>  
                            <a href="comp_status.php" class="btn btn-default btn-md active"><b>COMPLETED</b></a>
                        </span>
        
                        <span style="float:right;">
                        <!-- <form name='search' method='get'>
                          <input type='text' name='search_by' placeholder='Search Name' autocomplete='off' style="width:95px;" required>
                          <input type='submit' value='Search' class="btn btn-success btn-xs">
                        </form> -->
                        
                        </span> 
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="proid">
                                <thead> 
                                  <tr> 
                                        <th>Sl. No</th>
                                        <th>PR No</th>
                                        <th>Date</th>
                                        <th>Project</th>
                                        <th>Sub Project</th>
                                        <th>Billing Milestone</th>
                                        <th>Complete Date</th>
                                        <th>Ageing</th>
                                        <th>Status</th>
                                        <th>View</th>   
                                  </tr> 
                                </thead> 
                                <tbody>


<?php

  $ftqry = mysqli_query($con, "SELECT x.*, a.pname, b.spname, c.sub_bms, d.created_on as dte, e.dispatched_qty_pr, y.final_qty FROM prj_requisition x, prj_requisition_bom y, prj_order z, prj_project a, prj_subproject b, prj_sub_bms c,prj_dispatch d, prj_dispatch_initial_pr_material e WHERE x.unique_id=y.unique_id AND x.project_name=z.id AND a.id=z.project_name AND x.sp_id=b.id AND x.sub_work_new=c.id AND d.unique_id=e.unique_id AND e.matrl_id_pr=y.material_name AND e.pr_no=x.reqno AND e.dispatched_qty_pr=y.final_qty GROUP BY x.reqno");
    $i=1; 
    while($ftobj = mysqli_fetch_object($ftqry)) {
?>
  <tr> 
    <td><?php echo $i; ?></td> 
    <td><?php echo $ftobj->reqno; ?></td>
    <td><?php echo $ftobj->created_on; ?></td>
    <td><?php echo $ftobj->pname; ?></td>    
    <td><?php echo $ftobj->spname; ?></td>
    <td><?php if(isset($ftobj->sub_bms)){ echo $ftobj->sub_bms; } else { echo 'No BMS available'; } ?></td>
    <td><?php echo $ftobj->dte; ?></td>
    <td>
        <?php 
            $start_dte = strtotime($ftobj->created_on);
            $end_dte = strtotime($ftobj->dte);
            $sec = $end_dte-$start_dte;
            $res = ceil($sec/86400);
            echo $res." days";
        ?>
    </td>
    <td><?php if($ftobj->dispatched_qty_pr==$ftobj->final_qty){ echo "Completed"; } else { echo "Pending"; } ?></td>
    
    <td nowrap>
        <a href="prwise_report.php?pr=<?php echo $ftobj->reqno; ?>&dt=<?php echo $ftobj->created_on; ?>&sp=<?php echo $ftobj->sp_id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs">
            <b>View</b>
        </a>
    </td>
  </tr> 
<?php $i++; } ?>
<?php 
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>

                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>              
         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <center> <?php require_once('../../footer.php'); ?> </center>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
