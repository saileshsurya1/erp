<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<!-- 
    ::Page Nomenclature::
    
    # Module Name: Finance Module <All APS>
    # Page Name: allaps.php <self page name>
    # About Page: This page For All APS.
            
    # Creation By: Gayatri <who created the page>
    # Creation Date: 2022-02-16 <page creation date>
    
    # Linked Page(s): allaps.php<pages name that link with this page>
    # Database Tables: fin_fddtls.
    #Link Master tables:mst_emp,prj_organisation.
     <tables name that link with this page>
    -->   
<?php
    $history="-1";
    ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>All APS : Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <!-- <script src="../js/bootstrap.min.js"></script> -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <!-- Data tables-->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <link href="../css/startmin.css" rel="stylesheet">
        <script>
            $(document).ready(function() { 
              startclock ();
            })
        </script>
        <script>
            $(document).ready(function() {
               $('#alemd').DataTable({
                pagingType: "full_numbers",
                stateSave: true
               });
            } );
        </script>
        <script src="../js/emdsection.js"></script>
    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
                <?php require_once('../header.php'); // include Header Portion ?>
                <?php require_once('../menu.php'); // include Menu Portion ?>
            </nav>
            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">All APS</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <span> 
                <?php if(isset($_GET['msg'])) {
                    $msg = $_GET['msg'];
                    
                    echo "<center><i style=color:#33D15B;><strong>".$msg."</strong></i></center>";
                    } ?>
                </span>
                <span> <button onClick='javascript:location.href="add_aps.php"' class="btn btn-success btn-md" style="font-weight: bold;">ADD APS</button></span>
                <br><br>
                <!-- /.row -->
                <div class="row">
                    <!-- Body Starts Here -->    
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">   
                                <?php 
                                    $slctalld = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `fstage_approv`='0' AND `fstage_rechk`='0' AND `fstage_cncel`='0' AND `scnds_aprvl`='0' AND `scnds_rechk`='0' AND `scnds_cancel`='0' AND `status`='1'");
                                    $cntfts = mysqli_num_rows($slctalld);
                                    $slctscn = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `fstage_approv`='1' AND `fstage_rechk`='0' AND `fstage_cncel`='0' AND `scnds_aprvl`='0' AND `scnds_rechk`='0' AND `scnds_cancel`='0' AND `status`='1'");
                                     $cntscn = mysqli_num_rows($slctscn);
                                     $slctrechk = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `created_by`='$_SESSION[ERP_SESS_ID]' AND `status`='1' AND (`fstage_rechk`='3' OR (`fstage_rechk`='0' AND`scnds_rechk`='4'))") ; 
                                     $cntrchk = mysqli_num_rows($slctrechk);
                                     $secondcancel = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `fstage_approv`='0' AND `fstage_rechk`='0' AND `fstage_cncel`='5' AND `scnds_aprvl`='0' AND `scnds_rechk`='0' AND `scnds_cancel`='0' AND `status`='1'");
                                    $seccancel = mysqli_num_rows($secondcancel);
                                    ?>    
                                <span>
                                <button onClick='javascript:location.href="allaps.php"'  class="btn btn-default btn-md" style="font-weight: bold;">All</button>
                                <button onClick='javascript:location.href="pending_aps.php"' class="btn btn-primary btn-xm" style="font-weight: bold;">My Pending<span style="margin-left: 10px;" class="badge badge-light"><?php if($cntfts != 0 && $_SESSION['ERP_SESS_ID'] == '43'){ echo $cntfts; } elseif ($cntscn != 0 && $_SESSION['ERP_SESS_ID'] == '8') { echo $cntscn;  } ?></span></button>
                                <button onClick='javascript:location.href="approve_aps.php"' class="btn btn-success btn-xm" style="font-weight: bold;">Approve</button>
                                <button onClick='javascript:location.href="cancel_aps.php"' class="btn btn-danger btn-xm" style="font-weight: bold;">Cancel<span style="margin-left: 10px;" class="badge badge-light"><?php if($seccancel != 0 && $_SESSION['ERP_SESS_ID'] == '8'){ echo $seccancel; }?></span></button>    
                                <button onClick='javascript:location.href="recheck_aps.php"' class="btn btn-warning btn-md" style="font-weight: bold;">Recheck<span style="margin-left: 10px;" class="badge badge-light"><?php if($cntrchk != 0) { echo $cntrchk; } ?></span></button>
                                </span>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id='alemd' style="width:100%;" border='2'>
                                        <thead>
                                            <tr style="background-color:#e0dbdb;">
                                                <th>#</th>
                                                <th>APS NO.</th>
                                                <th>Organisation</th>
                                                <th>Tender No</th>
                                                <th>State</th>
                                                <th>Dept</th>
                                                <th>Amount</th>
                                                <th>R. Date</th>
                                                <th>Status</th>
                                                <th>View & Operate</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $today = date("Y-m-d");
                                                $result = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE `status`='1' And return_dt > $today ORDER BY `id` DESC"); 
                                                $i=1;
                                                while($fetch=mysqli_fetch_object($result))
                                                {           
                                                ?>  
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo "aps".$fetch->id; ?></td>
                                                    <td><?php 
                                                    $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                                                       $ftporg= mysqli_fetch_object($orgp);
                                                    
                                                    echo $ftporg->organisation; 
                                                     ?></td>
                                                    <td><?php 
                                                    $tend= mysqli_query($con, "SELECT `tndrnum` FROM `tend_searching` WHERE `id`='$fetch->aps_tender_no'");
                                                       $fted= mysqli_fetch_object($tend);
                                                    echo $fted->tndrnum; 
                                                     ?></td>
                                                     <td><?php 
                                                    $bds=$fetch->state_aps;
                                                    
                                                    $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");
                                                    
                                                    $fetchst = mysqli_fetch_object($sqry);
                                                    
                                                    echo $fetchst->sname;
                                                    
                                                     ?></td>
                                                    <td>
                                                        <?php  
                                                        $deptid = $fetch->dept_aps;
                                                        $sqry= mysqli_query($con, "SELECT * FROM `tend_department` WHERE `id`='$deptid'");
                                                        $fetchst = mysqli_fetch_object($sqry);
                                                        echo $fetchst->department; 
                                                        ?>
                                                    </td>
                                                    <td><?php echo $fetch->aps_amnt; ?></td>
                                                    <td><?php if($fetch->return_dt != '0000-00-00'){echo $fetch->return_dt;}else{ echo "Not Available";} ?></td>
                                                    <td><?php 
                                                    if($fetch->fstage_approv == 0 && $fetch->fstage_rechk == 0 && $fetch->fstage_cncel == 0 && $fetch->scnds_aprvl == 0 && $fetch->scnds_rechk == 0 && $fetch->scnds_cancel == 0){
                                                    
                                                      echo "Waiting For Approval";
                                                    
                                                    } 
                                                    elseif ($fetch->fstage_approv == 1 && $fetch->fstage_rechk == 0 && $fetch->fstage_cncel == 0 && $fetch->scnds_aprvl == 0 && $fetch->scnds_rechk == 0 && $fetch->scnds_cancel == 0) {
                                                    
                                                      echo "First Stage (Approve)";
                                                     
                                                    } 
                                                    
                                                    elseif ($fetch->fstage_approv == 0 && $fetch->fstage_rechk == 3 && $fetch->fstage_cncel == 0 && $fetch->scnds_aprvl == 0 && $fetch->scnds_rechk == 0 && $fetch->scnds_cancel == 0) {
                                                    
                                                      echo "First Stage (Recheck)";
                                                       
                                                     } 
                                                     elseif ($fetch->fstage_approv == 0 && $fetch->fstage_rechk == 0 && $fetch->fstage_cncel == 5  && $fetch->scnds_aprvl == 0 && $fetch->scnds_rechk == 0 && $fetch->scnds_cancel == 0 ) {
                                                    
                                                       echo "First Stage(Cancel)";
                                                     }
                                                     elseif ($fetch->fstage_approv == 0 && $fetch->fstage_rechk == 0 && $fetch->fstage_cncel == 5  && $fetch->scnds_aprvl == 0 && $fetch->scnds_rechk == 0 && $fetch->scnds_cancel == 6 ) {
                                                    
                                                       echo "Second Stage(Cancel)";
                                                     }
                                                     elseif ($fetch->fstage_approv == 1 && $fetch->fstage_rechk == 0 && $fetch->fstage_cncel == 0 && $fetch->scnds_aprvl == 2 && $fetch->scnds_rechk == 0 && $fetch->scnds_cancel == 0) {
                                                    
                                                      echo "Second Stage(Approve)";
                                                      
                                                     }
                                                     elseif($fetch->fstage_approv == 0 && $fetch->fstage_rechk == 0 && $fetch->fstage_cncel == 0 && $fetch->scnds_aprvl == 0 && $fetch->scnds_rechk == 4 && $fetch->scnds_cancel == 0){
                                                    
                                                      echo "Second Stage(Recheck)";
                                                    
                                                     }
                                                     elseif ($fetch->fstage_approv == 0 && $fetch->fstage_rechk == 0 && $fetch->fstage_cncel == 0 && $fetch->scnds_aprvl == 0 && $fetch->scnds_rechk == 0 && $fetch->scnds_cancel == 6) {
                                                    
                                                       echo "Second Stage(Cancel)";
                                                       
                                                     }
                                                    ?></td>
                                                <td>
                                                    <a href="viewaps.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a>
                                                    <?php if($fetch->fstage_approv == 0 && $fetch->fstage_rechk == 0 && $fetch->fstage_cncel == 0 && $fetch->scnds_aprvl == 0 && $fetch->scnds_rechk == 0 && $fetch->scnds_cancel == 0  &&  $fetch->created_by == $_SESSION['ERP_SESS_ID']){ ?>
                                                    <a href="add_aps.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>Edit</b></a>
                                                    <?php } ?>
                                                </td>
                                                </tr>
                                            <?php  $i++;} ?>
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
            <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->      
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
    </body>
</html>