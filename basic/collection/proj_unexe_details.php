<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Unexe Details :" ;} ?> : Suryam Group</title>
    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">
    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
    <!-- // -->
    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
        $(document).ready(function() { 
            startclock ();
         
            $('.table').DataTable(); 
        })
    </script>
</head>
<body>

    <?php 
        $type = $_GET['type'];
        $prj_id = $_GET['prj_id'];
        $subprj_id = $_GET['sub_prj_id'];
        $total_billraised = $_GET['total_billraised'];
       

        $sql_direct_ei = mysqli_query($con,"SELECT pbr_ei.*,pbr_ei_dtl.unique_id as unique_id,pbr_ei_dtl.dated as dated 
                            FROM prj_billprint_ei AS pbr_ei
                            LEFT JOIN prj_billprint_ei_dtl AS pbr_ei_dtl ON pbr_ei.EI_inv_no=pbr_ei_dtl.EI_inv_no
                            WHERE pbr_ei.approve_status='7' AND pbr_ei.EI_inv_no!='' AND pbr_ei.project_id='".$prj_id."' AND pbr_ei.sp_id='".$subprj_id."' ");                
    ?>

    <div id="wrapper">

        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
          <?php require_once('../header.php'); // include Header Portion ?>
          <?php require_once('../menu.php'); // include Menu Portion ?>
        </nav>

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="page-header" style="text-align: center;">
                        <?php 
                        if ($type=='PI') 
                        {
                            echo "UNEXECUTED ORDER PI DETAILS";
                        }

                        if ($type=='EI') 
                        {
                            echo "UNEXECUTED ORDER EI DETAILS";
                        }

                        if ($type=='collec') 
                        {
                            echo "UNEXECUTED ORDER COLLECTION DETAILS";
                        }
                        ?>                        
                    </h4>
                    <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page.</span>
                    <?php 
                        if( isset($_GET['prj_id']) )
                        {                            
                            $sql_prj = mysqli_query($con,"SELECT pname FROM prj_project WHERE id='".$prj_id."' ");
                            $fetch_prj = mysqli_fetch_object($sql_prj);
                        ?>
                            <h5 style="text-align:center">Project Name:<?= $fetch_prj->pname;?></h5>
                        <?php
                        }

                        if( isset($_GET['sub_prj_id']) )
                        {                      
                            $sql_subprj = mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id='".$subprj_id."' ");
                            $fetch_subprj = mysqli_fetch_object($sql_subprj);
                        ?>
                            <h5 style="text-align:center">Sub Project Name:<?= $fetch_subprj->spname;?></h5>
                        <?php
                        }
                    ?>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 text-right">                                
                    <a href="proj_unexe_download.php?type=<?= $type;?>&prj_id=<?= $prj_id ?>&sub_prj_id=<?= $subprj_id ?>&tot_bill_raise=<?= $total_billraised ?>&dwn_type=inner_excel" class="btn btn-primary btn-xs">Excel</a>
                    <a href="proj_unexe_download.php?type=<?= $type;?>&prj_id=<?= $prj_id ?>&sub_prj_id=<?= $subprj_id ?>&tot_bill_raise=<?= $total_billraised ?>&dwn_type=inner_pdf" class="btn btn-success btn-xs">PDF</a>
                    <button onclick="window.location='unexecutive_order.php'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>            
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 table-responsive">
                    <table class="table table-bodered"  id="tblid">
                        <?php 
                        if ($type=='PI' || $type=='EI') 
                        {
                        ?>
                            <thead> 
                                <tr>  
                                    <th>SL NO.</th>
                                    <th>BILL TYPE</th>
                                    <th>BILL NO</th>
                                    <th>DATE</th>
                                    <th>VALUE</th>  
                                </tr> 
                            </thead> 
                            <tbody>
                            <?php
                                if ($type=='PI') 
                                {
                                    $pi=0; 

                                    $sql_pi = mysqli_query($con,"SELECT * FROM prj_billprint WHERE approve_status='7' AND inv_no!='' AND project_id='".$prj_id."' AND sp_id='".$subprj_id."' ");
                                    while( $fetch_pi = mysqli_fetch_object($sql_pi) )
                                    {
                                        $pi++;
                                        $pi_unique_id = $fetch_pi->unique_id;

                                        $WS_amt = mysqli_query($con,"SELECT SUM(amount) AS ws_amt FROM prj_amt_details WHERE unique_id='".$pi_unique_id."' ");
                                        $fetch_WS_amt = mysqli_fetch_object($WS_amt);

                                        $trl_amt = mysqli_query($con,"SELECT SUM(amount) AS trial_amt FROM prj_amt_trial_details WHERE unique_id='".$pi_unique_id."' ");
                                        $fetch_trl_amt = mysqli_fetch_object($trl_amt);

                                        $total_val_pi = $fetch_WS_amt->ws_amt + $fetch_trl_amt->trial_amt;
                                        ?>
                                        <tr>
                                            <td><?= $pi;?></td>
                                            <td>PI</td>
                                            <td><?= $fetch_pi->inv_no;?></td>
                                            <td><?= $fetch_pi->dated;?></td>
                                            <td><?= number_format($total_val_pi,2);?></td>
                                        </tr>
                                        <?php
                                    }

                                    while ($fetch_direct_ei = mysqli_fetch_object($sql_direct_ei)) 
                                    {
                                        $pi++;
                                        $dei_unique_id = $fetch_direct_ei->unique_id;
                                        
                                        $WS_amt_dei = mysqli_query($con,"SELECT SUM(amount) AS ws_amt_dei FROM prj_amt_details_ei WHERE unique_id='".$dei_unique_id."' ");
                                        $fetch_WS_amt_dei = mysqli_fetch_object($WS_amt_dei);

                                        $trl_amt_dei = mysqli_query($con,"SELECT SUM(amount) AS trial_amt_dei FROM prj_amt_trial_details_ei WHERE unique_id='".$dei_unique_id."' ");
                                        $fetch_trl_amt_dei = mysqli_fetch_object($trl_amt_dei);

                                        $dir_total_val = $fetch_WS_amt_dei->ws_amt_dei + $fetch_trl_amt_dei->trial_amt_dei;
                                        ?>
                                        <tr>
                                            <td><?= $pi;?></td>
                                            <td>Direct EI</td>
                                            <td><?= $fetch_direct_ei->EI_inv_no;?></td>
                                            <td><?= $fetch_direct_ei->dated;?></td>
                                            <td><?= number_format($dir_total_val,2);?></td>
                                        </tr>
                                        <?php
                                    }
                                } 

                                if ($type=='EI') 
                                {
                                    $ei=0; 
                                    $sql_cei = mysqli_query($con,"SELECT * FROM prj_billprint_ei WHERE approve_status='7' AND EI_inv_no!='' AND project_id='".$prj_id."' AND sp_id='".$subprj_id."' ");
                                    while( $fetch_cei = mysqli_fetch_object($sql_cei) )
                                    {
                                        $ei++;
                                        $ei_unique_id = $fetch_cei->unique_id;

                                        $WS_amt = mysqli_query($con,"SELECT SUM(amount) AS ws_amt FROM prj_amt_details_ei WHERE unique_id='".$ei_unique_id."' ");
                                        $fetch_WS_amt = mysqli_fetch_object($WS_amt);

                                        $trl_amt = mysqli_query($con,"SELECT SUM(amount) AS trial_amt FROM prj_amt_trial_details_ei WHERE unique_id='".$ei_unique_id."' ");
                                        $fetch_trl_amt = mysqli_fetch_object($trl_amt);

                                        $total_val_cei = $fetch_WS_amt->ws_amt + $fetch_trl_amt->trial_amt;
                                        ?>
                                        <tr>
                                            <td><?= $ei;?></td>
                                            <td>Converted EI</td>
                                            <td><?= $fetch_cei->EI_inv_no;?></td>
                                            <td><?= $fetch_cei->dated;?></td>
                                            <td><?= number_format($total_val_cei,2);?></td>
                                        </tr>
                                        <?php
                                    }
                                    

                                    while ($fetch_direct_ei = mysqli_fetch_object($sql_direct_ei)) 
                                    {
                                        $ei++;
                                        $dei_unique_id = $fetch_direct_ei->unique_id;

                                        $WS_amt_dei = mysqli_query($con,"SELECT SUM(amount) AS ws_amt_dei FROM prj_amt_details_ei WHERE unique_id='".$dei_unique_id."' ");
                                        $fetch_WS_amt_dei = mysqli_fetch_object($WS_amt_dei);

                                        $trl_amt_dei = mysqli_query($con,"SELECT SUM(amount) AS trial_amt_dei FROM prj_amt_trial_details_ei WHERE unique_id='".$dei_unique_id."' ");
                                        $fetch_trl_amt_dei = mysqli_fetch_object($trl_amt_dei);

                                        $dir_total_val = $fetch_WS_amt_dei->ws_amt_dei + $fetch_trl_amt_dei->trial_amt_dei;
                                        ?>
                                        <tr>
                                            <td><?= $ei;?></td>
                                            <td>Direct EI</td>
                                            <td><?= $fetch_direct_ei->EI_inv_no;?></td>
                                            <td><?= $fetch_direct_ei->dated;?></td>
                                            <td><?= number_format($dir_total_val,2);?></td>
                                        </tr>
                                        <?php
                                    }
                                }                            
                            ?> 
                            </tbody>
                        <?php
                        } 

                        if ($type=='collec')
                        {
                            $cl = 0;                            
                            ?>
                            <thead> 
                                <tr>  
                                    <th>SL NO.</th>
                                    <th>BILL NO</th>
                                    <th>DATE</th>
                                    <th>VALUE</th>  
                                </tr> 
                            </thead> 
                            <tbody>
                            <?php 
                            $sql_all_ei = mysqli_query($con,"SELECT EI_inv_no FROM prj_billprint_ei WHERE approve_status='7' AND EI_inv_no!='' AND project_id='".$prj_id."' AND sp_id='".$subprj_id."' AND collection_approve IN ('0','1','3','5') ");
                            while( $fetch_all_ei = mysqli_fetch_object($sql_all_ei) )
                            {
                                $sql_total_coll = mysqli_query($con,"SELECT id, EI_invoice_no, coll_amount, non_collt_total, collt_total,coll_date FROM coll_collection WHERE EI_invoice_no='".$fetch_all_ei->EI_inv_no."' AND collection_approve IN ('0','1','3','5')");
                                while($fetch_total_coll = mysqli_fetch_object($sql_total_coll))
                                {
                                    $cl++;
                                    ?>
                                    <tr>
                                        <td><?= $cl ?></td>
                                        <td><?= $fetch_total_coll->EI_invoice_no;?></td>
                                        <td><?= $fetch_total_coll->coll_date;?></td>
                                        <td>
                                            <?php 
                                            $total_coll =   $fetch_total_coll->coll_amount; 
                                            echo $total_coll;
                                            ?>                                                
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }
                            ?>
                            </tbody>
                            <?php
                        }
                        ?>
                    </table>
                </div> 
            </div>
        </div><!-- /#page-wrapper -->

    </div> <!-- /#wrapper -->
    <?php require_once('../footer.php'); ?>

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

</body>
</html>
