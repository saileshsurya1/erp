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
                        <h4 class="page-header">Budget List</h4>
                    </div>
                </div>
                <!-- /.row -->

                <div class="row">
                    <?php $get_mng_arr = array();
                        $join_query = " LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id))";
                        $managmnt_array = $db->getRecordsfromWithJoin("b.id, b.fullname", "mstr_emp AS b", $join_query, "b.status='1' AND b.id>0 AND a.department_id=5","b.fullname ASC","");
                        if ($managmnt_array && count($managmnt_array) > 0) {
                            foreach ($managmnt_array as $key => $managmnt) {
                                $get_mng_arr['emp_id'][] = $managmnt['id'];
                                $get_mng_arr['emp_name'][] = $managmnt['fullname'];
                            }
                        }   

                        if( in_array($sessionid, $get_mng_arr['emp_id']) ){ ?>
                            <div class="panel-heading">
                                <span><button onClick='javascript:location.href="add_budgettarget.php"' class="btn btn-success btn-md" style="font-weight: bold;">Add Budget</button>
                                </span>
                            </div>
                        <?php  } ?>
                    <div class="col-lg-12 col-md-12">
                        <div class="home-content-top">
                     
                            <div class="panel tabbed-panel panel-info">
                                <div class="panel-heading clearfix">                                    
                                    <div class=" pull-left">
                                        <ul class="nav nav-tabs">
                                            <li class="active">
                                                <a href="#tab-info-1" data-toggle="tab" aria-expanded="false">All Budget</a>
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
                                                            <th>Year</th>
                                                            <th>Zone Name</th>
                                                            <th>BU Name</th>
                                                            <th>Sub BU Name</th>
                                                            <th>Collection Target</th>
                                                            <th>Billing PI Target</th>
                                                            <th>Expenses Head</th>
                                                            <th>Sub Expenses Head</th>
                                                            <th>Sub Sub Expenses Head</th>
                                                            <th>Pay Sent Category</th>
                                                            <th>Responsible Office</th>
                                                            <th>Owner Name</th>
                                                            <th>1st Level Sup.</th>
                                                            <th>2nd Level Sup.</th>
                                                            <th>Total Budget</th>
                                                            <th>Created By</th>
                                                            <th>Operation</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $i=0; 
                                                        if ( in_array($sessionid, $get_mng_arr['emp_id']) ) {
                                                            $budg_target_arry = $db->getRecordsfromDatabase("*"," budget_target_inputter","",'id ASC','');
                                                        }else {
                                                            $budg_target_arry = $db->getRecordsfromDatabase("*"," budget_target_inputter","owner_name=$sessionid",'id ASC','');
                                                        }

                                                        if ($budg_target_arry && count($budg_target_arry) > 0) {

                                                            foreach ($budg_target_arry as $key => $budg_target) {
                                                                $i++;
                                                                $budget_unique_id = $budg_target['budget_unique_id'];
                                                                $zone_id = $budg_target['zone_id'];
                                                                $bu_id = $budg_target['bsns_unit_id'];
                                                                $sub_bu_id = $budg_target['sub_bsns_unit_id'];
                                                                $expns_head_id = $budg_target['expns_head_id'];
                                                                $subexpns_head_id = $budg_target['subexpns_head_id'];
                                                                $subsubexpns_head_id = $budg_target['subsubexpns_head_id'];
                                                                $paysent_cat = $budg_target['paysent_cat'];
                                                                $owner_id = $budg_target['owner_name'];
                                                                $owner_dept = $budg_target['owner_dept'];
                                                                $first_lvl_supp = $budg_target['first_lvl_supp'];
                                                                $secnd_lvl_supp = $budg_target['secnd_lvl_supp'];
                                                                $created_by = $budg_target['created_by'];

                                                                if($zone_id=='zone1'){
                                                                    $zone_name = "Zone 1";
                                                                }
                                                                if($zone_id=='zone2'){
                                                                    $zone_name = "Zone 2";
                                                                }
                                                                if($zone_id=='zone3'){
                                                                    $zone_name = "Zone 3";
                                                                }
                                                                ?>
                                                                <tr>
                                                                    <td><?= $i ?></td>
                                                                    <td><?= $budg_target['year'] ?></td>
                                                                    <td><?= $zone_name ?></td>
                                                                    <td><?= $db->shownamefromidAlt("name", "target_mstr_businessunit", "id=$bu_id") ?></td>
                                                                    <td><?= $db->shownamefromidAlt("name", "target_mstr_subbusinessunit", "id=$sub_bu_id") ?></td>
                                                                    <td><?= $budg_target['collection_target'] ?></td>
                                                                    <td><?= $budg_target['billing_PI_target'] ?></td>
                                                                    <td><?= $db->shownamefromidAlt("name", "target_mstr_expenseshead", "id=$expns_head_id") ?></td>
                                                                    <td><?= $db->shownamefromidAlt("name", "target_mstr_subexpense", "id=$subexpns_head_id") ?></td>
                                                                    <td><?= $db->shownamefromidAlt("name", "target_mstr_subsubhead", "id=$subsubexpns_head_id") ?></td>
                                                                    <td><?= $db->shownamefromidAlt("name", "target_mstr_paysentcategory", "id=$paysent_cat") ?></td>
                                                                    <td><?= $budg_target['responsible_office'] ?></td>
                                                                    <td><?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$owner_id") ?><br>
                                                                    <span style="color: blue;">( <?= $db->shownamefromidAlt("dept_name", "hr_department", "id=$owner_dept") ?> )</span></td>
                                                                    <td><?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$first_lvl_supp") ?></td>
                                                                    <td><?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$secnd_lvl_supp") ?></td>
                                                                    <td><?= $budg_target['tot_budget_amount'] ?></td>
                                                                    <td><?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by") ?></td>
                                                                    <td>
                                                                        <a target="_blank" href="budget_target_detls.php?uniq_id=<?=$budget_unique_id?>" class="btn btn-primary">View</a>
                                                                        <?php if ( $owner_id == $sessionid ) { ?>
                                                                            <a target="_blank" href="add_achieve_inputter.php?uniq_id=<?=$budget_unique_id?>" class="btn btn-info">Add Achieve</a>
                                                                        <?php } ?>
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

