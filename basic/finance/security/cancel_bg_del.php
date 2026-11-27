<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
 <!-- 
::Page Nomenclature::

# Module Name: Finance Module <All BG>
# Page Name: allbg.php <self page name>
# About Page: This page For All BG.
        
# Creation By: Reemarani Prusty <who created the page>
# Creation Date: 2021-11-25 <page creation date>

# Linked Page(s): allbg.php,pending_bg.php,recheck_bg.php,approve_bg.php,cancel_bg.php,vwbg.php <pages name that link with this page>
# Database Tables: fin_bgdtls.
#Link Master tables:mst_emp,prj_organisation,prj_state.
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
       
        <title>Cancel BG : Suryam Group</title>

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

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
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
   
   
   $('#albg').DataTable({
   
    pagingType: "full_numbers",
    stateSave: true
   
   
   });
   
   
} );
</script>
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
                        <h4 class="page-header">Cancel BG</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
              <span> 
              <?php if(isset($_GET['msg'])) {
                $msg = $_GET['msg'];
               
               echo "<center><i style=color:#33D15B;><strong>".$msg."</strong></i></center>";
                } ?>
                  
                </span>
         
                <span> <button onClick='javascript:location.href="add_bg.php"' class="btn btn-success btn-md" style="font-weight: bold;">ADD BG</button></span>
                <br><br>
              
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                    
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">

                                <?php 
                   
                            $slctalld = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `fstage_approv`='0' AND `fstage_rechk`='0' AND `fstage_cncel`='0' AND `scnds_aprvl`='0' AND `scnds_rechk`='0' AND `scnds_cancel`='0' AND `status`='1'");

                            $cntfts = mysqli_num_rows($slctalld);

                            $slctscn = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `fstage_approv`='1' AND `fstage_rechk`='0' AND `fstage_cncel`='0' AND `scnds_aprvl`='0' AND `scnds_rechk`='0' AND `scnds_cancel`='0' AND `status`='1'");

                             $cntscn = mysqli_num_rows($slctscn);


                             $slctrechk = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `created_by`='$_SESSION[ERP_SESS_ID]' AND `status`='1' AND (`fstage_rechk`='3' OR (`fstage_rechk`='0' AND`scnds_rechk`='4'))") ; 
                             $cntrchk = mysqli_num_rows($slctrechk);
                          
                          ?>    
   
        
                   <span>
                    <button onClick='javascript:location.href="allbg.php"' class="btn btn-warning btn-xm" style="font-weight: bold;">All</button>

                    <button onClick='javascript:location.href="pending_bg.php"' class="btn btn-primary btn-xm" style="font-weight: bold;">My Pending<span style="margin-left: 10px;" class="badge badge-light"><?php if($cntfts != 0 && $_SESSION['ERP_SESS_ID'] == '43'){ echo $cntfts; } elseif ($cntscn != 0 && $_SESSION['ERP_SESS_ID'] == '8') { echo $cntscn;  } ?></span></button>

                    <button onClick='javascript:location.href="approve_bg.php"' class="btn btn-success btn-xm" style="font-weight: bold;">Approve</button>

                    <button onClick='javascript:location.href="cancel_bg.php"' class="btn btn-default btn-md" style="font-weight: bold;">Cancel</button>    

                    <button onClick='javascript:location.href="recheck_bg.php"' class="btn btn-warning btn-md" style="font-weight: bold;">Recheck<span style="margin-left: 10px;" class="badge badge-light"><?php if($cntrchk != 0) { echo $cntrchk; } ?></span></button>
                     
                   
                  </span>
    
                 
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id='albg' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#e0dbdb;">   
                                            <th>#</th>
                                            <th>Organisation</th>
                                            <th>BG Date</th> 
                                            <th>Doc No</th>
                                            <th>Doc Date</th>
                                            <th>Amount</th> 
                                            <th>Bank</th>
                                            <th>Expiry</th>
                                            <th>Issued To</th>
                                            <th>State</th>
                                            <th>Prepared By</th>
                                            <th>Dept.</th>
                                            <th>Status</th>
                                            <th>Operations</th>
                                            </tr> 
                               
                                        </thead> 

                                         <tbody>
                     
                     
   <?php
                     


       $result = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `status`='1' ORDER BY `id` DESC"); 
  

    
    $i=1;
    while($fetch=mysqli_fetch_object($result))
    {
                     
       
                  
                     
    ?>               

    <?php if($fetch->fstage_approv == 0 && $fetch->fstage_rechk == 0 && $fetch->fstage_cncel == 5 && $fetch->scnds_aprvl == 0 && $fetch->scnds_rechk == 0  && $fetch->scnds_cancel == 0){ ?>  
                  
                       <tr>  
                        <td><?php echo $i++; ?></td> 
                        <td><?php 
                        $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                           $ftporg= mysqli_fetch_object($orgp);

                        echo $ftporg->organisation; 
                         ?></td>
                        <td><?php echo $fetch->bgpreprd_dt; ?></td>
                        <td><?php echo $fetch->bgdoc_no; ?></td>
                        <td><?php echo $fetch->bgd_dt; ?></td>
                        <td>
                          <?php echo $fetch->bg_amnt; ?>  
                        </td>
                        <td><?php echo $fetch->bg_bnknm; ?></td>
                        <td><?php echo $fetch->bgexpr_dt; ?></td>
                        <td><?php echo $fetch->isuedto; ?></td>
                        <td><?php 

                        $bds=$fetch->state_bg;

                        $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");

                        $fetchst = mysqli_fetch_object($sqry);

                        echo $fetchst->sname;

                         ?></td>
                        <td><?php 
                        
                        $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                        $fetche= mysqli_fetch_object($emps);

                        echo $fetche->fullname;
                         ?></td>
                        <td><?php echo $fetch->dept_bg; ?></td>
                        <td><?php echo "First Stage(Cancel)"; ?></td>
                        <td><a href="vwbg.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a></td>

                    </tr>

    <?php } elseif($fetch->fstage_approv == 1 && $fetch->fstage_rechk == 0 && $fetch->fstage_cncel == 0 && $fetch->scnds_aprvl == 0 && $fetch->scnds_rechk == 0 && $fetch->scnds_cancel == 6){ ?>


                 <tr>  
                        <td><?php echo $i++; ?></td> 
                        <td><?php 
                        $orgp= mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnstion'");
                           $ftporg= mysqli_fetch_object($orgp);

                        echo $ftporg->organisation; 
                         ?></td>
                        <td><?php echo $fetch->bgpreprd_dt; ?></td>
                        <td><?php echo $fetch->bgdoc_no; ?></td>
                        <td><?php echo $fetch->bgd_dt; ?></td>
                        <td>
                          <?php echo $fetch->bg_amnt; ?>  
                        </td>
                        <td><?php echo $fetch->bg_bnknm; ?></td>
                        <td><?php echo $fetch->bgexpr_dt; ?></td>
                        <td><?php echo $fetch->isuedto; ?></td>
                        <td><?php 

                        $bds=$fetch->state_bg;

                        $sqry= mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$bds'");

                        $fetchst = mysqli_fetch_object($sqry);

                        echo $fetchst->sname;

                         ?></td>
                        <td><?php 
                        
                        $emps= mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                        $fetche= mysqli_fetch_object($emps);

                        echo $fetche->fullname;
                         ?></td>
                        <td><?php echo $fetch->dept_bg; ?></td>
                        <td><?php echo 'Second Stage(Cancel)'; ?></td>
                        <td><a href="vwbg.php?id=<?php echo $fetch->id; ?>" style="text-decoration: none;" class="btn btn-warning btn-xs"><b>View</b></a></td>

                    </tr>

    <?php } ?>


                                     
<?php  } ?>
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
      
        