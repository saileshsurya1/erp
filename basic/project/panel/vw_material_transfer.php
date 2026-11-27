<?php require_once('../../auth.php'); ?>
 <!-- ../authadmin.php Set This Page For Only Admin Accessible --> 
<?php require_once('../../config.php'); ?>

<?php
if(isset($_GET['rid'])) // Delete query
{
$id = $_GET['rid'];
$del = "DELETE FROM `prj_mtrl_issue` WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);

if($delsql) { $delmsg="Record Deleted Successfully."; }
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Material Transfer Details: Suryam Group</title>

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
                        <h4 class="page-header">MATERIAL TRANSFER DETAILS</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
      <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>   
          <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span>
                                    <button onclick="javascript:location.href='material_transfer.php'" class="btn btn-success btn-xs" style="font-weight: bold;">MATERIAL TRANSFER</button>
                                    <!-- <a href="dpr_check.php" class="btn btn-success btn-xs">ADD DAILY REPORT</a> --> 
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
                                                <th>MIT No</th>
                                                <th>Date</th>
                                                <th>Project Name</th>
                                                <th>Sub Project</th>
                                                <th>BMS</th>
                                                <th>Issued By</th>
                                                <th>Receiver Project</th>
                                                <th>Receiver Sub Project</th>
                                                <th>Status</th>
                                                <th>Operations</th>  
                                            </tr> 
                                        </thead> 
                                        <tbody>


<?php
        $ses_id = $_SESSION['ERP_SESS_ID'];
        $sqil = mysqli_query($con,"SELECT receive_by FROM prj_material_trnsfr WHERE status = '1' ");
        $ftsq = mysqli_fetch_object($sqil);
        if(isset($ftsq->receive_by)){
        if($ses_id == $ftsq->receive_by )
          {
            //$search_by = mysqli_real_escape_string($con,$_GET['search_by']);
            //$pm = $_SESSION['ERP_SESS_ID']; // Prevent SQL-Injection
            $result = mysqli_query($con,"SELECT x.`id` as mitno,x.`issued_dt`, x.`receive_by`, y.`pname`,z.`spname`, d.`fullname`, e.`vendor_name`, f.`sub_bms` FROM `prj_material_trnsfr` x, `prj_project` y, `prj_subproject` z, `mstr_emp` d, `prj_vendor` e, `prj_sub_bms` f WHERE x.`prjct_id` = y.`id` AND x.`sub_prjct_id` = z.`id` AND x.`issued_by` = d.`id` AND x.`vndr_id` = e.`id` AND x.`bms_id` = f.`id` AND x.`receive_by` = $ses_id ORDER BY x.`created_on`");

          }
        else
          {
            
            //$pms = $_SESSION['ERP_SESS_ID'];
            $test = "SELECT x.`id` as mitno,x.`issued_dt`, x.`receive_by`, y.`pname`,z.`spname`, d.`fullname`, e.`vendor_name`, f.`sub_bms` FROM `prj_material_trnsfr` x, `prj_project` y, `prj_subproject` z, `mstr_emp` d, `prj_vendor` e, `prj_sub_bms` f WHERE x.`prjct_id` = y.`id` AND x.`sub_prjct_id` = z.`id` AND x.`issued_by` = d.`id` AND x.`vndr_id` = e.`id` AND x.`bms_id` = f.`id` ORDER BY x.`created_on`";
            $result = mysqli_query($con,$test);
          }

   
$i=1; 
    while($fetchp=mysqli_fetch_object($result))
      {
?>
        <tr> 
            <td><?php echo $i; ?></td> 
            <td><?php echo $fetchp->mitno; ?></td>
            <td><?php echo $fetchp->issued_dt; ?></td>
            <td><?php echo $fetchp->pname; ?></td>
            <td><?php echo $fetchp->spname; ?></td>
            <td><?php echo $fetchp->sub_bms; ?></td>
            <td><?php echo $fetchp->fullname; ?></td>
            <?php
                $str = mysqli_query($con,"SELECT y.`pname`,z.`spname` FROM `prj_material_trnsfr` x, `prj_project` y, `prj_subproject` z WHERE x.`rcv_prjct_id` = y.`id` AND x.`rcv_sub_prjct_id` = z.`id` ORDER BY x.`created_on`"); 
                $ftstr = mysqli_fetch_object($str);
            ?>
            <td><?php echo $ftstr->pname; ?></td>
            <td><?php echo $ftstr->spname; ?></td>
            <td></td>
            <td nowrap>
              <a href="vw_mtrl_trnsfr.php?id=<?php echo $i; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
              <a href="material_transfer.php?id=<?php echo $fetchp->mitno; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>

            <?php
                $set_id = $_SESSION['ERP_SESS_ID'];
                if($set_id == $fetchp->receive_by) {
            ?>
              <a href="material_transfer_rcv.php?tid=<?php echo $fetchp->mitno; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Recieve</b></a>
            <?php } ?>
              <!-- <a href="vw_material_issue.php?rid=<?php echo $i; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b></a> -->
            </td>
        </tr> 
        <?php $i++; } } ?>
        <?php // Error Message For Record Not Found.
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
