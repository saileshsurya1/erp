<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
    $today = date("Y-m-d");
?>
<!-- 
    ::Page Nomenclature::
    # Module Name: Finance Module <All BG>
    # Page Name: allspbg.php <self page name>
    # About Page: This page For All BG.     
    # Creation By: Gayatri <who created the page>
    # Creation Date: 2022-02-16 <page creation date>
    # Linked Page(s): allbg.php<pages name that link with this page>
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
        <title>BG Limits : Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <!-- Morris Charts CSS -->
        <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <!-- jQuery -->
        <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <!-- <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script> -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
        <link rel="shortcut icon" href="<?php echo SITE_URL; ?>/basic/images/favicon.png" />
        <!--Clock-->
        <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <!-- Data tables-->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
        <script>
            $(document).ready(function() { 
              startclock ();
            })
        </script>
        <script>
            $(document).ready(function() {
               $('.alemd').DataTable({
                pagingType: "full_numbers",
                stateSave: true
               });
            } );
        </script>
        <script src="<?php echo SITE_URL; ?>/basic/js/emdsection.js"></script>
    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
                <?php require_once('../../header.php'); // include Header Portion ?>
                <?php require_once('../../menu.php'); // include Menu Portion ?>
            </nav>
            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">BG Limits</h4>
                    </div>
                </div>
                <span> 
                <?php if(isset($_GET['msg'])) {
                    $msg = $_GET['msg'];
                    
                    echo "<center><i style=color:#33D15B;><strong>".$msg."</strong></i></center>";
                    } ?>
                </span>
                <br><br>
                <!-- /.row -->
                <div class="row">
                    <!-- Body Starts Here -->    
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <!-- all listing -->
                            <div id="All" class="tabcontent">
                               <div class="panel-body">
                                    <div class="table-responsive" class="tabcontent">
                                        <table class="table table-striped alemd" style="width:100%;" border='2'>
                                            <thead>
                                                <tr style="background-color:#e0dbdb;">
                                                    <th>Sl. No.</th>
                                                    <th>Sanction ID</th>
                                                    <th>Organisation</th>
                                                    <th>Bank Name</th>
                                                    <th>BG Limit</th>
                                                    <th>Used Limit</th>
                                                    <th>Available limit</th>
                                                    <th>Date</th>
                                                    <th>Loan Sanction Detail</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $result = mysqli_query($con, "SELECT a.id AS sanctionID, a.*,b.organisation, c.* FROM fin_loan_sanction AS a, `prj_organisation` AS b, `fin_loan_type` AS c WHERE a.id IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status = '1' GROUP BY sanc_id) AND a.`org_id`=b.`id` AND a.`id`=c.`loan_sanc_id` AND c.`loan_type`='BG' ORDER BY a.sanc_id"); 
                                                    $i=1;
                                                    while($fetch=mysqli_fetch_object($result))
                                                    {           
                                                    ?>  
                                                        <tr>
                                                            <td><?php echo $i; ?></td>
                                                            <td><?php echo $fetch->sanc_id; ?></td>
                                                            <td><?php echo $fetch->organisation; ?></td>
                                                            <?php
                                                            if($fetch->fin_inst_type=='NBFC/Others')
                                                            {
                                                                $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `id`=".$fetch->bank_nbfc_id." AND `status`='1'");
                                                                $gtnbfc = mysqli_fetch_object($nbfcqr);
                                                                $institutename= $gtnbfc->nbfcname;
                                                            }

                                                            if($fetch->fin_inst_type=='Bank')
                                                            {
                                                                $bnknameqry=mysqli_query($con,"SELECT * FROM `fin_bankname` WHERE `id`=".$fetch->bank_nbfc_id);
                                                                $getbnkname = mysqli_fetch_object($bnknameqry);
                                                                $institutename= $getbnkname->bankname;
                                                            }

                                                            /*used limit of BG later add encashed
                                                            ===================*/
                                                            $used_limit = mysqli_query($con, "SELECT SUM(`bg_amnt`) AS used_limit FROM `fin_bgdtls` WHERE `status`='1' AND `orgnstion`='".$fetch->org_id."' AND  `sanction_name`='".$fetch->sanc_id."' AND bg_encashed = '0' ");  
                                                            $result_used_limit = mysqli_fetch_object($used_limit);
                                                            if ($result_used_limit->used_limit=='') 
                                                            {
                                                                $used_BG="0";
                                                            }
                                                            else
                                                            {
                                                                $used_BG=$result_used_limit->used_limit;
                                                            }

                                                            /*processed limit of BG pending and rechek
                                                            *********************/
                                                          $processed_limit = mysqli_query($con, "SELECT SUM(`bg_amnt`) AS processed_limit FROM `fin_bgdtls` WHERE  `status` IN ('0', '2', '3','4') AND `orgnstion`='".$fetch->org_id."' AND  `sanction_name`='".$fetch->sanc_id."' AND bg_encashed = '0' ORDER BY `id` DESC");
                                                          $result_processed_limit = mysqli_fetch_object($processed_limit);

                                                          if ( $result_processed_limit->processed_limit =='' ) 
                                                          {
                                                            $result_processed_limit->processed_limit = 0;
                                                          }

                                                            /*available limit of BG
                                                            =======================*/
                                                            $used_BGLC_limit = mysqli_query($con, "SELECT SUM(x.`amnt`) AS used_bg_lc_amnt, y.fin_lclimit_id 
                                                              FROM `fin_lce` AS x 
                                                              LEFT JOIN `lclimitentry_type` AS y ON (x.issuebank = y.fin_lclimit_id AND x.limits_type=y.limits)
                                                              WHERE x.`limits_type`='BG' AND x.aprv_status IN ('2') AND  y.sanc_id_name='".$fetch->sanc_id."' ");  
                                                            $res_used_BGLC_limit = mysqli_fetch_object($used_BGLC_limit);
                                                            if ($res_used_BGLC_limit->used_bg_lc_amnt=='') 
                                                            {
                                                                $BGLC="0";
                                                            }
                                                            else
                                                            {
                                                                $BGLC=$res_used_BGLC_limit->used_bg_lc_amnt;
                                                            }

                                                            $process_BGLC_limit = mysqli_query($con, "SELECT SUM(x.`amnt`) AS process_BG_amnt, y.fin_lclimit_id 
                                                                FROM `fin_lce` AS x 
                                                                LEFT JOIN `lclimitentry_type` AS y ON (x.issuebank = y.fin_lclimit_id AND x.limits_type=y.limits)
                                                                WHERE x.`limits_type`='BG' AND y.`sanc_id_name`='".$fetch->sanc_id."' AND x.aprv_status IN ('0','1','3','4') "); //0=raise, 1=1st approve, 3&4=recheck
                                                            $res_process_BGLC_limit = mysqli_fetch_object($process_BGLC_limit);

                                                            if ( $res_process_BGLC_limit->process_BG_amnt!='' ) 
                                                            {
                                                                $process_BGLC=$res_process_BGLC_limit->process_BG_amnt;
                                                            }
                                                            else
                                                            {
                                                                $process_BGLC=0;
                                                            }

                                                            $available_limit = ($fetch->loan_limit) - ($used_BG + ($result_processed_limit->processed_limit) + $BGLC + $process_BGLC); //primary BG limit - (used BG + Process BG + used BG_LCEnrtry + procesed BG_LCEnrtry)
                                                            ?>
                                                            <td><?php echo $institutename; ?></td>
                                                            <td align="right"><?php echo $fetch->loan_limit; ?></td>
                                                            <td align="right"><?php echo number_format( $used_BG ,2); ?></td>
                                                            <td align="right"><?php echo number_format($available_limit,2); ?></td>
                                                            <td><?php echo date("d-m-Y", strtotime($fetch->do_exp));?></td>
                                                            <td>
                                                                <button class="btn btn-xs btn-success" data-toggle="modal" data-target="#myModal_<?php echo $fetch->id; ?>">Detail</button>
                                                            </td>
                                                        </tr>

                                                        <div class="modal fade" id="myModal_<?php echo $fetch->id; ?>" role="dialog">
                                                            <div class="modal-dialog modal-lg">
                                                              <div class="modal-content">
                                                                <div class="modal-header">
                                                                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                  <h4 class="modal-title">BG Limits Details</h4>
                                                                </div>

                                                                <div class="modal-body" style="padding-top:0px;">
                                                                    <div class="row">
                                                                        <div class="col-md-2">
                                                                            <h5><b>Organisation :</b></h5>
                                                                        </div>
                                                                        <div class="col-md-4"><h5><?php echo $fetch->organisation; ?><h5></div>
                                                                        <div class="col-md-2">
                                                                            <h5><b>Sanction ID :</b></h5>
                                                                        </div>
                                                                        <div class="col-md-4"><h5><?php echo $fetch->sanc_id; ?><h5></div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-2">
                                                                            <h5><b>Date :</b></h5>
                                                                        </div>
                                                                        <div class="col-md-4"><h5><?php echo date("d-m-Y", strtotime($fetch->do_exp)); ?><h5></div>
                                                                        <div class="col-md-2">
                                                                            <h5><b>BG Limit :</b></h5>
                                                                        </div>
                                                                        <div class="col-md-4"><h5><?php echo number_format($fetch->loan_limit,2); ?><h5></div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-2">
                                                                            <h5><b>Used Limit :</b></h5>
                                                                        </div>
                                                                        <div class="col-md-4"><h5><?php echo number_format( $used_BG ,2); ?><h5></div>
                                                                        <div class="col-md-2">
                                                                            <h5><b>Available Limit :</b></h5>
                                                                        </div>
                                                                        <div class="col-md-4"><h5><?php echo number_format($available_limit,2); ?><h5></div>
                                                                    </div>
                                                                </div>

                                                                <div class="modal-footer">
                                                                  <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                </div>
                                                              </div>
                                                            </div>
                                                        </div>

                                                    <?php  
                                                    $i++;
                                                    } 
                                                    ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>
                    <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>

            <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->      
        <!-- Metis Menu Plugin JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="<?php echo SITE_URL; ?>/basic/js/startmin.js"></script>
    </body>
</html>