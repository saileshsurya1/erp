<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); 
include "dbFun.php";
$db = new Dbfun($con);
$sessionid = $_SESSION['ERP_SESS_ID']; ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Budget List: Suryam Group</title>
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
        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
        <!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>
        <!-- Data tables-->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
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
            })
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
                        <h4 class="page-header">Achieve List</h4>
                    </div>
                </div>
                <!-- /.row -->

                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <div class="home-content-top">
                     
                            <div class="panel tabbed-panel panel-info">
                                <div class="panel-heading clearfix">                                    
                                    <div class=" pull-left">
                                        <ul class="nav nav-tabs">
                                            <li class="active">
                                                <a href="#tab-info-1" data-toggle="tab" aria-expanded="false">All Achieve</a>
                                            </li>                                            
                                        </ul>
                                    </div>
                                </div>
                                <div class="panel-body">
                                    <div class="tab-content">
                                        <div class="tab-pane fade active in" id="tab-info-1">

                                            <div class="col-md-12 table-responsive">
                                                <table class="table table-striped table-hover table-bordered tbl" id="Bill_approve_tbl">
                                                    <thead>
                                                        <tr>
                                                            <th>Sl.No.</th>
                                                            <th>Achieve Year</th>
                                                            <th>Zone Name</th>
                                                            <th>BU Name</th>
                                                            <th>Sub BU Name</th>
                                                            <th>Collection Target</th>
                                                            <th>Billing PI Target</th>
                                                            <th>Collection Achievement</th>
                                                            <th>Billing PI Achievement</th>
                                                            <th>Total Target</th>
                                                            <th>Total Achievement</th>
                                                            <th>Total Variance %</th>
                                                            <th>Total Variance Amount</th>
                                                            <th>Created By</th>
                                                            <th>Operation</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                    					<?php
                                    					$i=0; 
                                    					$budg_achv_arry = $db->getRecordsfromDatabase("*"," budget_achieve_inputter","",'id ASC','');
														if ($budg_achv_arry && count($budg_achv_arry) > 0) {

															foreach ($budg_achv_arry as $key => $budg_achv) {
																$i++;
																$budget_unique_id = $budg_achv['budget_unique_id'];
                                                                $achv_uniq_id = $budg_achv['achv_uniq_id'];

                                                                $budget_target = $db->getRecordsfromDatabase("*"," budget_target_inputter","budget_unique_id=$budget_unique_id",'','');
                                                                $res_budg_targ = mysqli_fetch_object($budget_target);
                                                                //print_r($res_budg_targ);

																$zone_id = $res_budg_targ->zone_id;
                                                                $bu_id = $res_budg_targ->bsns_unit_id;
                                                                $sub_bu_id = $res_budg_targ->sub_bsns_unit_id;

																$created_by = $budg_achv['created_by'];
																?>
																<tr>
																	<td><?= $i ?></td>
																	<td><?= $budg_achv['select_year'] ?></td>
																	<td><?=$db->shownamefromidAlt("name", "target_mstr_zone", "id=$zone_id") ?></td>
                                                                    <td><?= $db->shownamefromidAlt("name", "target_mstr_businessunit", "id=$bu_id") ?></td>
                                                                    <td><?= $db->shownamefromidAlt("name", "target_mstr_subbusinessunit", "id=$sub_bu_id") ?></td>
                                                                    <td><?= $res_budg_targ->collection_target ?></td>
                                                                    <td><?= $res_budg_targ->billing_PI_target ?></td>
                                                                    <td><?= $budg_achv['collec_achiev'] ?></td>
                                                                    <td><?= $budg_achv['bill_PI_achiev'] ?></td>
                                                                    <td><?= $res_budg_targ->tot_budget_amount ?></td>
                                                                    <td><?= $budg_achv['tot_achv_months'] ?></td>
                                                                    <td><?= $db->shownamefromidAlt("tot_vrnce_prcnt", "budget_variance_percent", "budget_unique_id=$budget_unique_id AND achv_uniq_id='$achv_uniq_id'") ?></td>
                                                                    <td><?= $db->shownamefromidAlt("tot_vrnce_amnt", "budget_variance_amount", "budget_unique_id=$budget_unique_id AND achv_uniq_id='$achv_uniq_id'") ?></td>
                                                                    <td><?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by") ?></td>
                                                                    <td>
                                                                        <a target="_blank" href="achieve_view.php?budg_uniq_id=<?=$budget_unique_id?>&achv_uniq_id=<?=$achv_uniq_id?>" class="btn btn-primary">View</a>
                                                                    </td>
																</tr>
																<?php
															}
														} ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
            <!-- /#page-wrapper -->
            <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>

        <script type="text/javascript">
        	$('#Bill_approve_tbl').DataTable({
                "pagingType": "simple_numbers",
                "destroy": true,
            });
        </script>

    </body>
</html>

