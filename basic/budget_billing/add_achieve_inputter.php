<?php
require_once('../auth.php');
require_once('../config.php');
include "dbFun.php";
$db = new Dbfun($con);
//======================================================================================
# Module Name: Billing Budget Module
# About Page: This page is used by management team for Adding Budgets.
# Creation By: Trupti
# Creation Date: 2023-05-20
# Linked Page(s): budget_list.php
# Database Tables: budget_achieve_inputter, budget_achieve_detls, budget_variance_percent, budget_variance_amount
//======================================================================================

if (isset($_POST['submit'])) {
    // echo"<pre>";print_r($_POST);echo"</pre>";exit();
    $createdby = $_SESSION['ERP_SESS_ID'];
    $budget_unique_id = $_GET['uniq_id'];
    $achv_unique_id = "ACHV-".date("YmdHis");
    $tablename1 = "budget_achieve_inputter";
    $tablename2 = "budget_achieve_detls";
    $tablename3 = "budget_variance_percent";
    $tablename4 = "budget_variance_amount";

    $all_achv['budget_unique_id'] = $budget_unique_id;
    $all_achv['select_year'] = $_POST['selct_year'];
    $all_achv['collec_achiev'] = $_POST['collec_achvmnt'];
    $all_achv['bill_PI_achiev'] = $_POST['billing_PI_achvmnt'];
    $all_achv['achv_uniq_id'] = $achv_unique_id;
    $all_achv['jan_tot_achv'] = $_POST['tot_mnth_achv']['jan'];
    $all_achv['feb_tot_achv'] = $_POST['tot_mnth_achv']['feb'];
    $all_achv['march_tot_achv'] = $_POST['tot_mnth_achv']['march'];
    $all_achv['april_tot_achv'] = $_POST['tot_mnth_achv']['apr'];
    $all_achv['may_tot_achv'] = $_POST['tot_mnth_achv']['may'];
    $all_achv['june_tot_achv'] = $_POST['tot_mnth_achv']['june'];
    $all_achv['july_tot_achv'] = $_POST['tot_mnth_achv']['july'];
    $all_achv['aug_tot_achv'] = $_POST['tot_mnth_achv']['aug'];
    $all_achv['sep_tot_achv'] = $_POST['tot_mnth_achv']['sep'];
    $all_achv['oct_tot_achv'] = $_POST['tot_mnth_achv']['oct'];
    $all_achv['nov_tot_achv'] = $_POST['tot_mnth_achv']['nov'];
    $all_achv['dec_tot_achv'] = $_POST['tot_mnth_achv']['dec'];
    $all_achv['tot_achv_months'] = $_POST['tot_mnth_achv']['total'];
    $all_achv['created_by'] = $createdby;

    $addrecord = $db->addRecordtoDatabase($all_achv, $tablename1);
    if ($addrecord) {

        $mnth_vrnce_prcnt = array(); $mnth_vrnce_amnt = array();

        if (isset($_POST['bsns_dept_name']) && $_POST['bsns_dept_name'][0] != "") {
            $bsns_dept = $_POST['bsns_dept_name'];
            $dtl_achv = array(); 

            foreach ($bsns_dept as $key => $bsnsdept) {
                $dtl_achv['budget_unique_id'] = $budget_unique_id;
                $dtl_achv['bsns_dtl_id'] = $_POST['budgt_dtl_id'][$key];
                $dtl_achv['achv_uniq_id'] = $achv_unique_id;
                $dtl_achv['jan_achv'] = $_POST['bsns_achv_jan'][$key];
                $dtl_achv['feb_achv'] = $_POST['bsns_achv_feb'][$key];
                $dtl_achv['march_achv'] = $_POST['bsns_achv_march'][$key];
                $dtl_achv['apr_achv'] = $_POST['bsns_achv_apr'][$key];
                $dtl_achv['may_achv'] = $_POST['bsns_achv_may'][$key];
                $dtl_achv['june_achv'] = $_POST['bsns_achv_june'][$key];
                $dtl_achv['july_achv'] = $_POST['bsns_achv_july'][$key];
                $dtl_achv['aug_achv'] = $_POST['bsns_achv_aug'][$key];
                $dtl_achv['sep_achv'] = $_POST['bsns_achv_sep'][$key];
                $dtl_achv['oct_achv'] = $_POST['bsns_achv_oct'][$key];
                $dtl_achv['nov_achv'] = $_POST['bsns_achv_nov'][$key];
                $dtl_achv['dec_achv'] = $_POST['bsns_achv_dec'][$key];
                $dtl_achv['tot_achv_mnth'] = $_POST['achv_month_total'][$key];
                $adddtl_achv = $db->addRecordtoDatabase($dtl_achv, $tablename2);
            }
        }

        $mnth_vrnce_prcnt['budget_unique_id'] = $budget_unique_id;
        $mnth_vrnce_prcnt['achv_uniq_id'] = $achv_unique_id;  
        $mnth_vrnce_prcnt['jan_varnce_prcnt'] = $_POST['var_percnt']['jan'];
        $mnth_vrnce_prcnt['feb_varnce_prcnt'] = $_POST['var_percnt']['feb'];
        $mnth_vrnce_prcnt['march_varnce_prcnt'] = $_POST['var_percnt']['march'];
        $mnth_vrnce_prcnt['apr_varnce_prcnt'] = $_POST['var_percnt']['apr'];
        $mnth_vrnce_prcnt['may_varnce_prcnt'] = $_POST['var_percnt']['may'];
        $mnth_vrnce_prcnt['june_varnce_prcnt'] = $_POST['var_percnt']['june'];
        $mnth_vrnce_prcnt['july_varnce_prcnt'] = $_POST['var_percnt']['july'];
        $mnth_vrnce_prcnt['aug_varnce_prcnt'] = $_POST['var_percnt']['aug'];
        $mnth_vrnce_prcnt['sep_varnce_prcnt'] = $_POST['var_percnt']['sep'];
        $mnth_vrnce_prcnt['oct_varnce_prcnt'] = $_POST['var_percnt']['oct'];
        $mnth_vrnce_prcnt['nov_varnce_prcnt'] = $_POST['var_percnt']['nov'];
        $mnth_vrnce_prcnt['dec_varnce_prcnt'] = $_POST['var_percnt']['dec'];
        $mnth_vrnce_prcnt['tot_vrnce_prcnt'] = $_POST['var_percnt']['total'];

        $addtotmonth = $db->addRecordtoDatabase($mnth_vrnce_prcnt, $tablename3);

        $mnth_vrnce_amnt['budget_unique_id'] = $budget_unique_id;
        $mnth_vrnce_amnt['achv_uniq_id'] = $achv_unique_id;  
        $mnth_vrnce_amnt['jan_varnce_amnt'] = $_POST['var_amnt']['jan'];
        $mnth_vrnce_amnt['feb_varnce_amnt'] = $_POST['var_amnt']['feb'];
        $mnth_vrnce_amnt['march_varnce_amnt'] = $_POST['var_amnt']['march'];
        $mnth_vrnce_amnt['apr_varnce_amnt'] = $_POST['var_amnt']['apr'];
        $mnth_vrnce_amnt['may_varnce_amnt'] = $_POST['var_amnt']['may'];
        $mnth_vrnce_amnt['june_varnce_amnt'] = $_POST['var_amnt']['june'];
        $mnth_vrnce_amnt['july_varnce_amnt'] = $_POST['var_amnt']['july'];
        $mnth_vrnce_amnt['aug_varnce_amnt'] = $_POST['var_amnt']['aug'];
        $mnth_vrnce_amnt['sep_varnce_amnt'] = $_POST['var_amnt']['sep'];
        $mnth_vrnce_amnt['oct_varnce_amnt'] = $_POST['var_amnt']['oct'];
        $mnth_vrnce_amnt['nov_varnce_amnt'] = $_POST['var_amnt']['nov'];
        $mnth_vrnce_amnt['dec_varnce_amnt'] = $_POST['var_amnt']['dec'];
        $mnth_vrnce_amnt['tot_vrnce_amnt'] = $_POST['var_amnt']['total'];

        $addtotmonth = $db->addRecordtoDatabase($mnth_vrnce_amnt, $tablename4);
    }
}

if(isset($_GET['uniq_id'])){
   $bsns_uniq_id=$_GET['uniq_id'];
   $result = mysqli_query($con, "SELECT * FROM budget_target_inputter WHERE budget_unique_id='".$bsns_uniq_id."' ");
   if($result->num_rows > 0){
      while ($row = $result->fetch_assoc()){ 
        if($row['zone_id']=='zone1'){
            $zone_name = 'zone 1';
        }  
        if($row['zone_id']=='zone2'){
            $zone_name = 'zone 2';
        }  
        if($row['zone_id']=='zone3'){
            $zone_name = 'zone 3';
        }   
         $year=$row['year'];
         $zone_id = $row['zone_id'];
         $bu_id = $row['bsns_unit_id'];
         $sub_bu_id = $row['sub_bsns_unit_id'];
         $collec_target = $row['collection_target'];
         $bill_PI_target = $row['billing_PI_target'];
         $expns_head_id = $row['expns_head_id'];
         $subexpns_head_id = $row['subexpns_head_id'];
         $subsubexpns_head_id = $row['subsubexpns_head_id'];
         $paysent_cat = $row['paysent_cat'];
         $respons_office = $row['responsible_office'];
         $owner_id = $row['owner_name'];
         $owner_dept = $row['owner_dept'];
         $first_lvl_supp = $row['first_lvl_supp'];
         $secnd_lvl_supp = $row['secnd_lvl_supp'];
         $tot_budget_amount = $row['tot_budget_amount'];
         $created_by = $row['created_by'];
      }
   }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Budget Achievement : Suryam Group</title>
    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">
    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->

    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    <link rel="shortcut icon" href="images/favicon.png" />

    <!-- Calendar -->
    <script type="text/javascript" src="../calendar/datepicker.js"></script>
    <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css" />
    <!-- //Calendar -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->

    <!-- select2 -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- select2 -->

    <style type="text/css">
        .form-control {
            padding: 5px 5px;
        }

        .panel-default {
            margin: 8px 14px 8px 14px;
        }
    </style>

    <script>
        $(document).ready(function() {
            startclock();
        });
    </script>

    <style>
        input:invalid {
            border: 28px solid red;
            background-color: #ffe6e6;
        }
        .panel-default{
            box-shadow: 0px 0px 1.5px 0px black;
        }
    </style>
</head>

<body>
    <div id="wrapper">
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion ?>
            <?php require_once('../menu.php'); ?>
        </nav>
        <div id="page-wrapper">
            <section class="top-sec">
                <div class="row pt-2">
                    <div class="col-lg-10">
                        <h4 class="float-left"><b>Add Achievement</b></h4>
                    </div>
                    <div class="col-lg-2">
                        <a class="btn btn-primary float-right" href="budget_achieve_list.php">Achievement List</a>
                    </div>
                </div><!-- /.row -->
                <div class="row">
                    <form action="" name="form" method="POST" class="forms-sample" onsubmit="return valid(event)">
                        <div class="row">
                            <div class="col-lg-3">
                                <input type="text" name="selct_year" id="selct_year" class="form-control" value="<?= $year ?>" readonly>
                            </div>
                        </div>

                        <fieldset>
                            <div class="row">
                                <div class="panel-default" >
                                    <div class="panel-body" style="background-color:#bce8f1;">
                                        <div class="row">
                                            <div class="col-lg-12">

                                                <div class="form-group">
                                                    <div class="col-lg-1">
                                                        <label for="zone_name">Zone Name</label>
                                                        <input type="text" name="zone_name" id="zone_name" class="form-control" value="<?= $zone_name ?>" readonly>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <label for="bu_name">BU Name</label>
                                                        <input type="text" name="bu_name" id="bu_name" class="form-control" value="<?= $db->shownamefromidAlt("name", "target_mstr_businessunit", "id=$bu_id") ?>" readonly>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <label for="bu_name">Sub BU Name</label>
                                                        <input type="text" name="sub_bu_name" id="sub_bu_name" class="form-control" value="<?= $db->shownamefromidAlt("name", "target_mstr_subbusinessunit", "id=$sub_bu_id") ?>" readonly>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <label for="collec_target">Collection Target</label>
                                                        <input type="text" class="form-control" name="collec_target" id="collec_target" value="<?php echo $collec_target; ?>" readonly>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <label for="collec_target">Collection Achievement</label>
                                                        <input type="text" class="form-control" name="collec_achvmnt" id="collec_achvmnt" value="">
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <label for="billing_PI_target">Billing PI Target (Work) </label>
                                                        <input type="text" class="form-control" name="billing_PI_target" id="billing_PI_target" value="<?php echo $bill_PI_target; ?>" readonly>
                                                    </div>
                                                     <div class="col-lg-2">
                                                        <label for="billing_PI_achvmnt">Billing PI Achievement (Work) </label>
                                                        <input type="text" class="form-control" name="billing_PI_achvmnt" id="billing_PI_achvmnt" >
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset>
                                <div class="row" id="ofblock">
                                    <div class="panel panel-default">                               
                                        <div class="panel-body" style="background-color:#eafbd3">
                                            <div class="row">
                                                <div class="col-lg-12 ">
                                                    <div class="form-group">
                                                        <div class="col-lg-2 "  id="empselect">
                                                            <div class="form-group">
                                                                <label for="empid" id="emp">Expenses Head</label>
                                                                <input type="text" name="expns_head" id="expns_head" class="form-control" value="<?= $db->shownamefromidAlt("name", "target_mstr_expenseshead", "id=$expns_head_id") ?>" readonly>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-2" >
                                                            <div class="form-group">
                                                                <label for="sub_expns_head">Sub Expenses Head</label>
                                                                <input type="text" name="sub_expns_head" id="sub_expns_head" class="form-control" value="<?= $db->shownamefromidAlt("name", "target_mstr_subexpense", "id=$subexpns_head_id") ?>" readonly>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-2" >
                                                            <div class="form-group">
                                                                <label for="sub_sub_expns_head">Sub Sub Expenses Head</label>
                                                                <input type="text" name="sub_sub_expns_head" id="sub_sub_expns_head" class="form-control" value="<?= $db->shownamefromidAlt("name", "target_mstr_subsubhead", "id=$subsubexpns_head_id") ?>" readonly>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-2" >
                                                            <div class="form-group">
                                                                <label for="Pay_sent_category">Pay Sent Category</label>
                                                                <input type="text" name="Pay_sent_category" id="Pay_sent_category" class="form-control" value="<?= $db->shownamefromidAlt("name", "target_mstr_paysentcategory", "id=$paysent_cat") ?>" readonly>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-2" >
                                                            <div class="form-group">
                                                                <label for="gid">Responsible Office</label>
                                                                <input type="text" name="respnsbl_office" id="respnsbl_office" class="form-control" value="<?php echo $respons_office; ?>" readonly>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-2" >
                                                            <div class="form-group">
                                                                <label for="owner_name">Owner Name</label>
                                                                <input type="text" name="respnsbl_office" id="respnsbl_office" class="form-control" value="<?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$owner_id") ?>" readonly>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-2" >
                                                            <div class="form-group">
                                                                <label for="department">Owner Dept.</label>
                                                                <input type="text" class="form-control" name="owner_deptname" id="owner_deptname" value="<?= $db->shownamefromidAlt("dept_name", "hr_department", "id=$owner_dept") ?>" readonly>
                                                                <input type="hidden" class="form-control" name="owner_deptid" id="owner_deptid">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-2 before" >
                                                            <div class="form-group">
                                                                <label for="coid">1st Level Sup.</label>
                                                                <input type="text" class="form-control" name="first_level_supp" id="first_level_supp" value="<?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$first_lvl_supp") ?>" readonly>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-2 before" >
                                                            <div class="form-group">
                                                                <label for="coid">2nd Level Sup.</label>
                                                                <input type="text" class="form-control" name="secnd_level_supp" id="secnd_level_supp" value="<?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$secnd_lvl_supp") ?>" readonly>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-2" >
                                                            <div class="form-group">
                                                                <label for="functin">Total Budget Amount</label>
                                                                <input type="text" class="form-control" name="tot_budget_amnt"  id="tot_budget_amnt" value="<?php echo $tot_budget_amount; ?>" readonly>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-2" >
                                                            <div class="form-group">
                                                                <label for="functin"></label>   
                                                                <input type="submit" class="btn btn-primary btn-xs" name="tot_budget_amnt" value="Update Details">
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- end of office locaiton type div block code -->

                            <!--  code for target Category for physical  -->
                            <fieldset>
                                <div class="row clone-hear-phy " id="physicalblock">
                                    <div class="panel panel-default">
                                        <div class="panel-heading" style="background-color:#F3E2D7;padding:5px 0 5px 15px;">
                                            <h4 class="m-0">Business Budget:-</h4>
                                        </div>                                  
                                        <div class="panel-body p-0" style="background-color:#fff8f8">
                                            <?php
                                            $bsns_budget_array = $db->getRecordsfromDatabase("*","budget_target_bsnsdetail","budget_unique_id=$bsns_uniq_id","id ASC",''); 
                                            foreach($bsns_budget_array as $key => $bsns_budget){
                                                $dept_id = $bsns_budget['dept_name'];
                                                $owner_id = $bsns_budget['dept_owner_name'];
                                                $fst_lvl_sup = $bsns_budget['first_level_supervisor'];
                                                $sec_lvl_supp = $bsns_budget['sec_level_supervisor'];
                                                $bsns_month_total = $bsns_budget['jan'] + $bsns_budget['feb'] + $bsns_budget['march'] + $bsns_budget['april'] + $bsns_budget['may'] + $bsns_budget['june'] + $bsns_budget['july'] + $bsns_budget['august']+ $bsns_budget['september'] + $bsns_budget['october'] + $bsns_budget['november'] + $bsns_budget['december'];
                                                ?>
                                                <div class="row row-to-clone-phy" id="row-clone-<?=$key+1?>">

                                                    <div class="col-lg-12 col-md-12 p-0 mt-1" id="">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                                                            <div class="col-lg-2">
                                                                <div class="form-group">
                                                                    <label for="Target">Business Dept Name</label> 
                                                                    <input type="text" class="form-control" name="bsns_dept_name[]"  id="bsns_dept_name" value="<?= $db->shownamefromidAlt("dept_name", "hr_department", "id=$dept_id") ?>" readonly> 
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2">
                                                                <div class="form-group">
                                                                    <label for="targetq">Business Owner Name</label>
                                                                    <input type="text" class="form-control" name="bsns_own_name[]"  id="bsns_own_name" value="<?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$owner_id") ?>" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2 before" >
                                                                <div class="form-group">
                                                                    <label for="coid">1st Level Supervisor</label>
                                                                    <input type="text" class="form-control" name="bsns_frstlevlsupp[]"  id="bsns_frstlevlsupp" value="<?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$fst_lvl_sup") ?>" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2 before" >
                                                                <div class="form-group">
                                                                    <label for="coid">2nd Level Supervisor</label>
                                                                    <input type="text" class="form-control" name="bsns_secndlevlsupp[]"  id="bsns_secndlevlsupp" value="<?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$sec_lvl_supp") ?>" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2">
                                                                <div class="form-group">
                                                                    <label for="uom">Amount</label>
                                                                    <input type="text" class="form-control bsns_budgt_amnt" name="bsns_budgt_amnt[]" value="<?= $bsns_budget['amount'] ?>" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2 mt-2" >
                                                                <input type="hidden" class="form-control" name="budgt_dtl_id[]" value="<?= $bsns_budget['id'] ?>">
                                                                <input type="submit" class="btn btn-primary btn-md" name="tot_budget_amnt" value="Update Details">                                                  
                                                            </div>
                                                            <div class="clearfix"></div>
                                                            <div class="col-lg-12"><legend><h5 >Target Dtls:-</h5></legend></div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="freq">JAN</label>
                                                                    <input type="text" id="bsns_bdg_jan" name="bsns_bdg_jan[]" class="form-control p_refq numeric_input" value="<?= $bsns_budget['jan'] ?>" readonly>
                                                                </div>
                                                            </div>                                                  
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="freq">FEB</label>
                                                                    <input type="text" id="bsns_bdg_feb" name="bsns_bdg_feb[]" class="form-control p_refq numeric_input" value="<?= $bsns_budget['feb'] ?>" readonly>
                                                                </div>
                                                            </div>                                                      
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="freq">MARCH</label>
                                                                    <input type="text" id="bsns_bdg_march" name="bsns_bdg_march[]" class="form-control p_refq numeric_input" value="<?= $bsns_budget['march'] ?>" readonly>
                                                                </div>
                                                            </div>                                                      
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="freq">APR</label>
                                                                    <input type="text" id="bsns_bdg_apr" name="bsns_bdg_apr[]" class="form-control p_refq numeric_input" value="<?= $bsns_budget['april'] ?>" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="tstd">MAY</label>
                                                                    <input type="text" id="bsns_bdg_may" name="bsns_bdg_may[]" class="form-control p_refq numeric_input" value="<?= $bsns_budget['may'] ?>" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="tend">JUNE</label>
                                                                    <input type="text" id="bsns_bdg_june" name="bsns_bdg_june[]" class="form-control p_refq numeric_input" value="<?= $bsns_budget['june'] ?>" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="weig">JULY</label>
                                                                    <input type="text" id="bsns_bdg_july" name="bsns_bdg_july[]" class="form-control p_refq numeric_input" value="<?= $bsns_budget['july'] ?>" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="weig">AUG</label>
                                                                    <input type="text" id="bsns_bdg_aug" name="bsns_bdg_aug[]" class="form-control p_refq numeric_input" value="<?= $bsns_budget['august'] ?>" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="weig">SEP</label>
                                                                    <input type="text" id="bsns_bdg_sep" name="bsns_bdg_sep[]" class="form-control p_refq numeric_input" value="<?= $bsns_budget['september'] ?>" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="weig">OCT</label>
                                                                    <input type="text" id="bsns_bdg_oct" name="bsns_bdg_oct[]" class="form-control p_refq numeric_input" value="<?= $bsns_budget['october'] ?>" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="weig">NOV</label>
                                                                    <input type="text" id="bsns_bdg_nov" name="bsns_bdg_nov[]" class="form-control p_refq numeric_input" value="<?= $bsns_budget['november'] ?>" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="weig">DEC</label>
                                                                    <input type="text" id="bsns_bdg_dec" name="bsns_bdg_dec[]" class="form-control p_refq numeric_input" value="<?= $bsns_budget['december'] ?>" readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="weig">Total</label>
                                                                    <input type="text" id="bsns_month_total" name="bsns_month_total[]"  class="form-control p_weig numeric_input" value="<?= $bsns_month_total ?>" readonly>
                                                                </div>
                                                            </div>

                                                            <div class="clearfix"></div>
                                                            <div class="col-lg-12"><legend><h5 >Achievement Dtls:-</h5></legend></div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="freq">JAN</label>
                                                                    <input type="text" id="bsns_achv_jan" name="bsns_achv_jan[]" class="form-control p_achvq numeric_input" value="" onkeyup="calculateAchieve(this);">
                                                                </div>
                                                            </div>                                                  
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="freq">FEB</label>
                                                                    <input type="text" id="bsns_achv_feb" name="bsns_achv_feb[]" class="form-control p_achvq numeric_input" value="" onkeyup="calculateAchieve(this);">
                                                                </div>
                                                            </div>                                                      
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="freq">MARCH</label>
                                                                    <input type="text" id="bsns_achv_march" name="bsns_achv_march[]" class="form-control p_achvq numeric_input" value="" onkeyup="calculateAchieve(this);">
                                                                </div>
                                                            </div>                                                      
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="freq">APR</label>
                                                                    <input type="text" id="bsns_achv_apr" name="bsns_achv_apr[]" class="form-control p_achvq numeric_input" value="" onkeyup="calculateAchieve(this);">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="tstd">MAY</label>
                                                                    <input type="text" id="bsns_achv_may" name="bsns_achv_may[]" class="form-control p_achvq numeric_input" value="" onkeyup="calculateAchieve(this);">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="tend">JUNE</label>
                                                                    <input type="text" id="bsns_achv_june" name="bsns_achv_june[]" class="form-control p_achvq numeric_input" value="" onkeyup="calculateAchieve(this);">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="weig">JULY</label>
                                                                    <input type="text" id="bsns_achv_july" name="bsns_achv_july[]" class="form-control p_achvq numeric_input" value="" onkeyup="calculateAchieve(this);">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="weig">AUG</label>
                                                                    <input type="text" id="bsns_achv_aug" name="bsns_achv_aug[]" class="form-control p_achvq numeric_input" value="" onkeyup="calculateAchieve(this);">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="weig">SEP</label>
                                                                    <input type="text" id="bsns_achv_sep" name="bsns_achv_sep[]" class="form-control p_achvq numeric_input" value="" onkeyup="calculateAchieve(this);">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="weig">OCT</label>
                                                                    <input type="text" id="bsns_achv_oct" name="bsns_achv_oct[]" class="form-control p_achvq numeric_input" value="" onkeyup="calculateAchieve(this);">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="weig">NOV</label>
                                                                    <input type="text" id="bsns_achv_nov" name="bsns_achv_nov[]" class="form-control p_achvq numeric_input" value="" onkeyup="calculateAchieve(this);">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="weig">DEC</label>
                                                                    <input type="text" id="bsns_achv_dec" name="bsns_achv_dec[]" class="form-control p_achvq numeric_input" value="" onkeyup="calculateAchieve(this);">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1">
                                                                <div class="form-group">
                                                                    <label for="weig">Total</label>
                                                                    <input type="text" id="achv_month_total" name="achv_month_total[]"  class="form-control p_weig numeric_input" readonly>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <?php 
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- end of physicalblock Target Category code  -->

                            <!--  code for target Category  timeline-->
                            <fieldset>
                                <div class="row clone-hear-tl" id="achievment_block">
                                    <div class="panel panel-default">
                                        <div class="panel-heading" style="background-color:#cefad7;padding:5px 0 5px 15px;">
                                            <h4>Month Wise Detail:-</h4>
                                        </div>
                                        <div class="panel-body" style="background-color:#ecfbf7">
                                            <div class="row">
                                                <?php 
                                                $budg_targetmonth = $db->getRecordsfromDatabase("*","budget_target_month","budget_unique_id=$bsns_uniq_id","id ASC",'');
                                                $row_targetmonth = $budg_targetmonth->fetch_assoc(); 
                                                ?>
                                                <div class="col-lg-12 row-to-clone-tl">
                                                    <div class="col-lg-12"><legend><h5 >Target Dtls:-</h5></legend></div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="freq">JAN</label>
                                                            <input type="text" id="tot_month_jan_targ" name="tot_month_targ[jan]" class="form-control p_freq numeric_input" value="<?= $row_targetmonth['jan'] ?>" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="freq">FEB</label>
                                                            <input type="text" id="tot_month_feb_targ" name="tot_month_targ[feb]" class="form-control p_freq numeric_input" value="<?= $row_targetmonth['feb'] ?>" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="freq">MARCH</label>
                                                            <input type="text" id="tot_month_march_targ" name="tot_month_targ[march]" class="form-control p_freq numeric_input" value="<?= $row_targetmonth['march'] ?>" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="freq">APR</label>
                                                            <input type="text" id="tot_month_apr_targ" name="tot_month_targ[apr]" class="form-control p_freq numeric_input" value="<?= $row_targetmonth['april'] ?>" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="tstd">MAY</label>
                                                            <input type="text" id="tot_month_may_targ" name="tot_month_targ[may]" class="form-control p_freq numeric_input" value="<?= $row_targetmonth['may'] ?>" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="tend">JUNE</label>
                                                            <input type="text" id="tot_month_june_targ" name="tot_month_targ[june]" class="form-control p_freq numeric_input" value="<?= $row_targetmonth['june'] ?>" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">JULY</label>
                                                            <input type="text" id="tot_month_july_targ" name="tot_month_targ[july]" class="form-control p_weig numeric_input" value="<?= $row_targetmonth['july'] ?>" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">AUG</label>
                                                            <input type="text" id="tot_month_aug_targ" name="tot_month_targ[aug]" class="form-control p_weig numeric_input" value="<?= $row_targetmonth['aug'] ?>" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">SEP</label>
                                                            <input type="text" id="tot_month_sep_targ" name="tot_month_targ[sep]" class="form-control p_weig numeric_input" value="<?= $row_targetmonth['sep'] ?>" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">OCT</label>
                                                            <input type="text" id="tot_month_oct_targ" name="tot_month_targ[oct]" class="form-control p_weig numeric_input" value="<?= $row_targetmonth['oct'] ?>" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">NOV</label>
                                                            <input type="text" id="tot_month_nov_targ" name="tot_month_targ[nov]" class="form-control p_weig numeric_input" value="<?= $row_targetmonth['nov'] ?>" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">DEC</label>
                                                            <input type="text" id="tot_month_dec_targ" name="tot_month_targ[dec]" class="form-control p_weig numeric_input" value="<?= $row_targetmonth['december'] ?>" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">Total</label>
                                                            <input type="text" id="tot_month_targ" name="tot_month_targ[total]" class="form-control p_weig numeric_input" value="<?= $row_targetmonth['tot_budget_month'] ?>" readonly>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12 row-to-clone-tl">
                                                    <div class="col-lg-12"><legend><h5 >Achievement Dtls:-</h5></legend></div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="freq">JAN</label>
                                                            <input type="text" id="tot_mth_achv_jan" name="tot_mnth_achv[jan]" class="form-control p_freq numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="freq">FEB</label>
                                                            <input type="text" id="tot_mth_achv_feb" name="tot_mnth_achv[feb]" class="form-control p_freq numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="freq">MARCH</label>
                                                            <input type="text" id="tot_mth_achv_march" name="tot_mnth_achv[march]" class="form-control p_freq numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="freq">APR</label>
                                                            <input type="text" id="tot_mth_achv_apr" name="tot_mnth_achv[apr]" class="form-control p_freq numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="tstd">MAY</label>
                                                            <input type="text" id="tot_mth_achv_may" name="tot_mnth_achv[may]" class="form-control p_freq numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="tend">JUNE</label>
                                                            <input type="text" id="tot_mth_achv_june" name="tot_mnth_achv[june]" class="form-control p_freq numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">JULY</label>
                                                            <input type="text" id="tot_mth_achv_july" name="tot_mnth_achv[july]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">AUG</label>
                                                            <input type="text" id="tot_mth_achv_aug" name="tot_mnth_achv[aug]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">SEP</label>
                                                            <input type="text" id="tot_mth_achv_sep" name="tot_mnth_achv[sep]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">OCT</label>
                                                            <input type="text" id="tot_mth_achv_oct" name="tot_mnth_achv[oct]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">NOV</label>
                                                            <input type="text" id="tot_mth_achv_nov" name="tot_mnth_achv[nov]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">DEC</label>
                                                            <input type="text" id="tot_mth_achv_dec" name="tot_mnth_achv[dec]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">Total</label>
                                                            <input type="text" id="tot_mth_achieve" name="tot_mnth_achv[total]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12 row-to-clone-tl">
                                                    <div class="col-lg-12"><legend><h5 >Variance Percentage %:-</h5></legend></div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="freq">JAN</label>
                                                            <input type="text" id="var_percnt_jan" name="var_percnt[jan]" class="form-control p_freq numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="freq">FEB</label>
                                                            <input type="text" id="var_percnt_feb" name="var_percnt[feb]" class="form-control p_freq numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="freq">MARCH</label>
                                                            <input type="text" id="var_percnt_march" name="var_percnt[march]" class="form-control p_freq numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="freq">APR</label>
                                                            <input type="text" id="var_percnt_apr" name="var_percnt[apr]" class="form-control p_freq numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="tstd">MAY</label>
                                                            <input type="text" id="var_percnt_may" name="var_percnt[may]" class="form-control p_freq numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="tend">JUNE</label>
                                                            <input type="text" id="var_percnt_june" name="var_percnt[june]" class="form-control p_freq numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">JULY</label>
                                                            <input type="text" id="var_percnt_july" name="var_percnt[july]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">AUG</label>
                                                            <input type="text" id="var_percnt_aug" name="var_percnt[aug]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">SEP</label>
                                                            <input type="text" id="var_percnt_sep" name="var_percnt[sep]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">OCT</label>
                                                            <input type="text" id="var_percnt_oct" name="var_percnt[oct]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">NOV</label>
                                                            <input type="text" id="var_percnt_nov" name="var_percnt[nov]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">DEC</label>
                                                            <input type="text" id="var_percnt_dec" name="var_percnt[dec]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">Total</label>
                                                            <input type="text" id="tot_var_percnt" name="var_percnt[total]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12 row-to-clone-tl">
                                                    <div class="col-lg-12"><legend><h5 >Variance Amount:-</h5></legend></div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="freq">JAN</label>
                                                            <input type="text" id="var_amnt_jan" name="var_amnt[jan]" class="form-control p_freq numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="freq">FEB</label>
                                                            <input type="text" id="var_amnt_feb" name="var_amnt[feb]" class="form-control p_freq numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="freq">MARCH</label>
                                                            <input type="text" id="var_amnt_march" name="var_amnt[march]" class="form-control p_freq numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="freq">APR</label>
                                                            <input type="text" id="var_amnt_apr" name="var_amnt[apr]" class="form-control p_freq numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="tstd">MAY</label>
                                                            <input type="text" id="var_amnt_may" name="var_amnt[may]" class="form-control p_freq numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="tend">JUNE</label>
                                                            <input type="text" id="var_amnt_june" name="var_amnt[june]" class="form-control p_freq numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">JULY</label>
                                                            <input type="text" id="var_amnt_july" name="var_amnt[july]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">AUG</label>
                                                            <input type="text" id="var_amnt_aug" name="var_amnt[aug]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">SEP</label>
                                                            <input type="text" id="var_amnt_sep" name="var_amnt[sep]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">OCT</label>
                                                            <input type="text" id="var_amnt_oct" name="var_amnt[oct]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">NOV</label>
                                                            <input type="text" id="var_amnt_nov" name="var_amnt[nov]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">DEC</label>
                                                            <input type="text" id="var_amnt_dec" name="var_amnt[dec]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-1">
                                                        <div class="form-group">
                                                            <label for="weig">Total</label>
                                                            <input type="text" id="tot_varnc_amnt" name="var_amnt[total]" class="form-control p_weig numeric_input" readonly>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- end code for timeline -->

                            <div class="row sub" style="margin-bottom: 50px;">
                                <div class="row">
                                    <div class="col-lg-10">
                                        <h4 class="errordiv " id="errstr" style="color:red"></h4>
                                    </div>
                                    <div class="col-lg-2"><button type="submit" name="submit" class="btn btn-primary btn-md " id="sub1" style="float: right;width: -webkit-fill-available;font-weight: bold;">SUBMIT</button></div>

                                </div>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
            <!-- /#page-wrapper -->
            <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

    <!-- physical block clone code start -->
    <script>
        $('.select2').select2();
    </script>
    <!-- end of physial block clone code  -->

    <!-- code for all field validaiton  -->
    <script type="text/javascript">
        function valid(e) {
            // e.preventDefault();
            let zone_name = $("#zone_name").val(),
                bu_name = $("#bu_name").val(),
                sub_bu_name = $("#sub_bu_name").val(),
                collec_target = $("#collec_target").val(),
                billing_PI_target = $("#billing_PI_target").val(),
                expns_head = $("#expns_head").val(),
                sub_expns_head = $("#sub_expns_head").val(),
                sub_sub_expns_head = $("#sub_sub_expns_head").val(),
                Pay_sent_category = $("#Pay_sent_category").val(),
                respnsbl_office = $("#respnsbl_office").val(),
                owner_name = $("#owner_name").val(),
                owner_deptname = $("#owner_deptname").val(),
                first_level_supp = $("#first_level_supp").val(),
                secnd_level_supp = $("#secnd_level_supp").val(),
                tot_budget_amnt = $('#tot_budget_amnt').val();

            var bsns_dept_name = document.querySelectorAll('select[name="bsns_dept_name[]"]'),
                bsns_own_name = document.querySelectorAll("select[name='bsns_own_name[]']"),
                bsns_frstlevlsupp = document.querySelectorAll("select[name='bsns_frstlevlsupp[]']"),
                bsns_secndlevlsupp = document.querySelectorAll("select[name='bsns_secndlevlsupp[]']"),
                bsns_budgt_amnt = document.querySelectorAll('input[name="bsns_budgt_amnt[]"]'),
                bsns_bdg_jan = document.querySelectorAll("input[name='bsns_bdg_jan[]']"),
                bsns_bdg_feb = document.querySelectorAll("input[name='bsns_bdg_feb[]']"),
                bsns_bdg_march = document.querySelectorAll("input[name='bsns_bdg_march[]']"),
                bsns_bdg_apr = document.querySelectorAll("input[name='bsns_bdg_apr[]']"),
                bsns_bdg_may = document.querySelectorAll("input[name='bsns_bdg_may[]']"),
                bsns_bdg_june = document.querySelectorAll("input[name='bsns_bdg_june[]']"),
                bsns_bdg_july = document.querySelectorAll("input[name='bsns_bdg_july[]']"),
                bsns_bdg_aug = document.querySelectorAll("input[name='bsns_bdg_aug[]']"),
                bsns_bdg_sep = document.querySelectorAll("input[name='bsns_bdg_sep[]']"),
                bsns_bdg_oct = document.querySelectorAll("input[name='bsns_bdg_oct[]']"),
                bsns_bdg_nov = document.querySelectorAll("input[name='bsns_bdg_nov[]']"),
                bsns_bdg_dec = document.querySelectorAll("input[name='bsns_bdg_dec[]']"),
                bsns_month_total = document.querySelectorAll("input[name='bsns_month_total[]']");

            if (zone_name == "") {
                $('#zone_name').select2('focus'); 
                $('#zone_name').select2('open');
                $("#errstr").text("! Zone is Required");
                $(".errordiv").show().delay(4000).fadeOut();
                return false;
            }

            if (bu_name == "") {
                $('#bu_name').select2('focus'); 
                $('#bu_name').select2('open');
                $("#errstr").text("! Business Unit is Required");
                $(".errordiv").show().delay(4000).fadeOut();
                return false;
            } 

            if (sub_bu_name == "") {
                $("#errstr").text("! Sub Business Unit is Required");
                $(".errordiv").show().delay(4000).fadeOut();
                return false;
            }

            if (collec_target == "") {
                $('#collec_target').focus(); 
                $("#errstr").text("! Collection Target Amount is Required");
                $(".errordiv").show().delay(4000).fadeOut();
                return false;
            }

            if (billing_PI_target == "") {
                $('#billing_PI_target').focus(); 
                $("#errstr").text("! Billing PI Target Amount is Required");
                $(".errordiv").show().delay(4000).fadeOut();
                return false;
            }

            if (expns_head == "") {
                $('#expns_head').select2('focus'); 
                $('#expns_head').select2('open');
                $("#errstr").text("! Expense Head is Required");
                $(".errordiv").show().delay(4000).fadeOut();
                return false;
            }

            if (sub_expns_head == "") {
                $('#sub_expns_head').select2('focus'); 
                $('#sub_expns_head').select2('open');
                $("#errstr").text("! Sub Expense Head is Required");
                $(".errordiv").show().delay(4000).fadeOut();
                return false;
            }

            if (sub_sub_expns_head == "") {
                $('#sub_sub_expns_head').select2('focus'); 
                $('#sub_sub_expns_head').select2('open');
                $("#errstr").text("! Sub Sub Expense Head is Required");
                $(".errordiv").show().delay(4000).fadeOut();
                return false;
            }

            if (Pay_sent_category == "") {
                $('#Pay_sent_category').select2('focus');
                $('#Pay_sent_category').select2('open');
                $("#errstr").text("! Pay Sent Category is Required");
                $(".errordiv").show().delay(4000).fadeOut();
                return false;
            }

            if (respnsbl_office == "") {
                $('#respnsbl_office').focus(); 
                $("#errstr").text("! Respnsbl Office is Required");
                $(".errordiv").show().delay(4000).fadeOut();
                return false;
            }

            if (owner_name == "") {
                $('#owner_name').select2('focus'); 
                $('#owner_name').select2('open');
                $("#errstr").text("! Owner Name is Required");
                $(".errordiv").show().delay(4000).fadeOut();
                return false;
            }

            if (owner_deptname == "") {
                $("#errstr").text("! Owner Department Name is Required");
                $(".errordiv").show().delay(4000).fadeOut();
                return false;
            }

            if (first_level_supp == "") {
                $('#first_level_supp').select2('focus'); 
                $('#first_level_supp').select2('open');
                $("#errstr").text("! First Level Supplier is Required");
                $(".errordiv").show().delay(4000).fadeOut();
                return false;
            }

            if (secnd_level_supp == "") {
                $('#secnd_level_supp').select2('focus'); 
                $('#secnd_level_supp').select2('open');
                $("#errstr").text("! First Level Supplier is Required");
                $(".errordiv").show().delay(4000).fadeOut();
                return false;
            }

            if (tot_budget_amnt == "") {
                $('#tot_budget_amnt').focus(); 
                $("#errstr").text("! Total Budget Amount is Required");
                $(".errordiv").show().delay(4000).fadeOut();
                return false;
            } 

            for (var i = 0; i < bsns_dept_name.length; i++) {
                var each_dept_name = bsns_dept_name[i];

                if (each_dept_name.value.trim() === '') {
                    $(each_dept_name).focus();
                    $("#errstr").text("All Business Dept Name Fields should be filled in Bussiness Budget!!");
                    $(".errordiv").show().delay(4000).fadeOut();
                    return false;
                }
            }

            for (var i = 0; i < bsns_own_name.length; i++) {
                var each_own_name = bsns_own_name[i];

                if (each_own_name.value.trim() === '') {
                    $(each_own_name).focus();
                    $("#errstr").text("All Business Owner Name Fields should be filled in Bussiness Budget!!");
                    $(".errordiv").show().delay(4000).fadeOut();
                    return false;
                }
            }

            for (var i = 0; i < bsns_frstlevlsupp.length; i++) {
                var each_frstlevlsupp = bsns_frstlevlsupp[i];

                if (each_frstlevlsupp.value.trim() === '') {
                    $(each_frstlevlsupp).focus();
                    $("#errstr").text("All 1st Level Supervisor Fields should be filled in Bussiness Budget!!");
                    $(".errordiv").show().delay(4000).fadeOut();
                    return false;
                }
            }

            for (var i = 0; i < bsns_secndlevlsupp.length; i++) {
                var each_secndlevlsupp = bsns_secndlevlsupp[i];

                if (each_secndlevlsupp.value.trim() === '') {
                    $(each_secndlevlsupp).focus();
                    $("#errstr").text("All 2nd Level Supervisor Fields should be filled in Bussiness Budget!!");
                    $(".errordiv").show().delay(4000).fadeOut();
                    return false;
                }
            }

            for (var i = 0; i < bsns_bdg_jan.length; i++) {
                var each_bdg_jan = bsns_bdg_jan[i];

                if (each_bdg_jan.value.trim() === '') {
                    $(each_bdg_jan).focus();
                    $("#errstr").text("Amount should be filled in January Bussiness Budget!!");
                    $(".errordiv").show().delay(4000).fadeOut();
                    return false;
                }
            }

            for (var i = 0; i < bsns_bdg_feb.length; i++) {
                var each_bdg_feb = bsns_bdg_feb[i];

                if (each_bdg_feb.value.trim() === '') {
                    $(each_bdg_feb).focus();
                    $("#errstr").text("Amount should be filled in February Bussiness Budget!!");
                    $(".errordiv").show().delay(4000).fadeOut();
                    return false;
                }
            }

            for (var i = 0; i < bsns_bdg_march.length; i++) {
                var each_bdg_march = bsns_bdg_march[i];

                if (each_bdg_march.value.trim() === '') {
                    $(each_bdg_march).focus();
                    $("#errstr").text("Amount should be filled in March Bussiness Budget!!");
                    $(".errordiv").show().delay(4000).fadeOut();
                    return false;
                }
            }

            for (var i = 0; i < bsns_bdg_apr.length; i++) {
                var each_bdg_apr = bsns_bdg_apr[i];

                if (each_bdg_apr.value.trim() === '') {
                    $(each_bdg_apr).focus();
                    $("#errstr").text("Amount should be filled in April Bussiness Budget!!");
                    $(".errordiv").show().delay(4000).fadeOut();
                    return false;
                }
            }

            for (var i = 0; i < bsns_bdg_may.length; i++) {
                var each_bdg_may = bsns_bdg_may[i];

                if (each_bdg_may.value.trim() === '') {
                    $(each_bdg_may).focus();
                    $("#errstr").text("Amount should be filled in May Bussiness Budget!!");
                    $(".errordiv").show().delay(4000).fadeOut();
                    return false;
                }
            }

            for (var i = 0; i < bsns_bdg_june.length; i++) {
                var each_bdg_june = bsns_bdg_june[i];

                if (each_bdg_june.value.trim() === '') {
                    $(each_bdg_june).focus();
                    $("#errstr").text("Amount should be filled in June Bussiness Budget!!");
                    $(".errordiv").show().delay(4000).fadeOut();
                    return false;
                }
            }

            for (var i = 0; i < bsns_bdg_july.length; i++) {
                var each_bdg_july = bsns_bdg_july[i];

                if (each_bdg_july.value.trim() === '') {
                    $(each_bdg_july).focus();
                    $("#errstr").text("Amount should be filled in July Bussiness Budget!!");
                    $(".errordiv").show().delay(4000).fadeOut();
                    return false;
                }
            }

            for (var i = 0; i < bsns_bdg_aug.length; i++) {
                var each_bdg_aug = bsns_bdg_aug[i];

                if (each_bdg_aug.value.trim() === '') {
                    $(each_bdg_aug).focus();
                    $("#errstr").text("Amount should be filled in August Bussiness Budget!!");
                    $(".errordiv").show().delay(4000).fadeOut();
                    return false;
                }
            }

            for (var i = 0; i < bsns_bdg_sep.length; i++) {
                var each_bdg_sep = bsns_bdg_sep[i];

                if (each_bdg_sep.value.trim() === '') {
                    $(each_bdg_sep).focus();
                    $("#errstr").text("Amount should be filled in September Bussiness Budget!!");
                    $(".errordiv").show().delay(4000).fadeOut();
                    return false;
                }
            }

            for (var i = 0; i < bsns_bdg_oct.length; i++) {
                var each_bdg_oct = bsns_bdg_oct[i];

                if (each_bdg_oct.value.trim() === '') {
                    $(each_bdg_oct).focus();
                    $("#errstr").text("Amount should be filled in October Bussiness Budget!!");
                    $(".errordiv").show().delay(4000).fadeOut();
                    return false;
                }
            }

            for (var i = 0; i < bsns_bdg_nov.length; i++) {
                var each_bdg_nov = bsns_bdg_nov[i];

                if (each_bdg_nov.value.trim() === '') {
                    $(each_bdg_nov).focus();
                    $("#errstr").text("Amount should be filled in November Bussiness Budget!!");
                    $(".errordiv").show().delay(4000).fadeOut();
                    return false;
                }
            }

            for (var i = 0; i < bsns_bdg_dec.length; i++) {
                var each_bdg_dec = bsns_bdg_dec[i];

                if (each_bdg_dec.value.trim() === '') {
                    $(each_bdg_dec).focus();
                    $("#errstr").text("Amount should be filled in December Bussiness Budget!!");
                    $(".errordiv").show().delay(4000).fadeOut();
                    return false;
                }
            }

            /*for (var i = 0; i < bsns_month_total.length; i++) {
                var each_month_total = bsns_month_total[i];
                alert(bsns_budgt_amnt[i]);

                if (bsns_month_total.value.trim() === '') {
                    $(each_bdg_dec).focus();
                    $("#errstr").text("Amount should be filled in December Bussiness Budget!!");
                    $(".errordiv").show().delay(4000).fadeOut();
                    return false;
                }
            }*/

            var sum_budgt_amnt = 0;
            for (var i = 0; i < bsns_budgt_amnt.length; i++) {
                var each_budgt_amnt = bsns_budgt_amnt[i];

                sum_budgt_amnt += parseFloat(each_budgt_amnt.value);

                if (each_budgt_amnt.value.trim() === '') {
                    $(each_budgt_amnt).focus();
                    $("#errstr").text("All Amount Fields should be filled in Bussiness Budget!!");
                    $(".errordiv").show().delay(4000).fadeOut();
                    return false;
                }
            }
            // console.log(sum_budgt_amnt);

            if (sum_budgt_amnt > tot_budget_amnt ) {
                $("#errstr").text("Sum of budget amount <= total budget amount !!");
                $(".errordiv").show().delay(4000).fadeOut();
                return false;
            }

            return true;
        }
    </script>
    <!-- end of all field validaiton  -->

    <!-- script for only number input validation -->
    <script type="text/javascript">
        window.addEventListener('load', function() {
            function validateNumericInput(input) {
                if (isNaN(input.value)) {
                    input.value = '';
                    $("#errstr").text("! Please enter only numbers");
                    $(".errordiv").show().delay(1000).fadeOut();
                }
            }
            document.addEventListener('input', function(event) {
                if (event.target.classList.contains('numeric_input')) {
                    validateNumericInput(event.target);
                }
            });
            document.querySelectorAll('.numeric_input').forEach(function(input) {
                validateNumericInput(input);
            });
        });
    </script>
    <!-- end of only number input validation -->

    <!-- code for calculateAchieve of some fields -->
    <script>
        function calculateAchieve(elem) {
            let parent_id = $(elem).closest('.row-to-clone-phy').prop('id');
            let menu = document.querySelector('#'+parent_id);
            const inputs = menu.querySelectorAll(".p_achvq");

            let sum = 0;
            let val = 0;
            for (let i = 0; i < inputs.length; i++) {
                if (inputs[i].value == "") {
                    val = 0;
                    sum += val;
                } else {
                    val = parseFloat(inputs[i].value);
                    sum += val;
                }
            }
            menu.querySelector('#achv_month_total').value = sum;

            var jan_tot_achv = 0; let jan_val = 0;
            let jan_field = document.querySelectorAll('[name="bsns_achv_jan[]"]');
            for(var i = 0; i < jan_field.length; i++) {
                if (jan_field[i].value == "") {
                    jan_val = 0;
                } else {
                    jan_val = parseFloat(jan_field[i].value);
                }

                jan_tot_achv += jan_val;
            }

            var feb_tot_achv = 0; let feb_val = 0;
            let feb_field = document.querySelectorAll('[name="bsns_achv_feb[]"]');
            for(var i = 0; i < feb_field.length; i++) {
                if (feb_field[i].value == "") {
                    feb_val = 0;
                } else {
                    feb_val = parseFloat(feb_field[i].value);
                }

                feb_tot_achv += feb_val;
            }

            var march_tot_achv = 0; let march_val = 0;
            let march_field = document.querySelectorAll('[name="bsns_achv_march[]"]');
            for(var i = 0; i < march_field.length; i++) {
                if (march_field[i].value == "") {
                    march_val = 0;
                } else {
                    march_val = parseFloat(march_field[i].value);
                }

                march_tot_achv += march_val;
            }

            var apr_tot_achv = 0; let apr_val = 0;
            let apr_field = document.querySelectorAll('[name="bsns_achv_apr[]"]');
            for(var i = 0; i < apr_field.length; i++) {
                if (apr_field[i].value == "") {
                    apr_val = 0;
                } else {
                    apr_val = parseFloat(apr_field[i].value);
                }

                apr_tot_achv += apr_val;
            }

            var may_tot_achv = 0; let may_val = 0;
            let may_field = document.querySelectorAll('[name="bsns_achv_may[]"]');
            for(var i = 0; i < may_field.length; i++) {
                if (may_field[i].value == "") {
                    may_val = 0;
                } else {
                    may_val = parseFloat(may_field[i].value);
                }

                may_tot_achv += may_val;
            }

            var june_tot_achv = 0; let june_val = 0;
            let june_field = document.querySelectorAll('[name="bsns_achv_june[]"]');
            for(var i = 0; i < june_field.length; i++) {
                if (june_field[i].value == "") {
                    june_val = 0;
                } else {
                    june_val = parseFloat(june_field[i].value);
                }

                june_tot_achv += june_val;
            }

            var july_tot_achv = 0; let july_val = 0;
            let july_field = document.querySelectorAll('[name="bsns_achv_july[]"]');
            for(var i = 0; i < july_field.length; i++) {
                if (july_field[i].value == "") {
                    july_val = 0;
                } else {
                    july_val = parseFloat(july_field[i].value);
                }

                july_tot_achv += july_val;
            }

            var aug_tot_achv = 0; let aug_val = 0;
            let aug_field = document.querySelectorAll('[name="bsns_achv_aug[]"]');
            for(var i = 0; i < aug_field.length; i++) {
                if (aug_field[i].value == "") {
                    aug_val = 0;
                } else {
                    aug_val = parseFloat(aug_field[i].value);
                }

                aug_tot_achv += aug_val;
            }

            var sep_tot_achv = 0; let sep_val = 0;
            let sep_field = document.querySelectorAll('[name="bsns_achv_sep[]"]');
            for(var i = 0; i < sep_field.length; i++) {
                if (sep_field[i].value == "") {
                    sep_val = 0;
                } else {
                    sep_val = parseFloat(sep_field[i].value);
                }

                sep_tot_achv += sep_val;
            }

            var oct_tot_achv = 0; let oct_val = 0;
            let oct_field = document.querySelectorAll('[name="bsns_achv_oct[]"]');
            for(var i = 0; i < oct_field.length; i++) {
                if (oct_field[i].value == "") {
                    oct_val = 0;
                } else {
                    oct_val = parseFloat(oct_field[i].value);
                }

                oct_tot_achv += oct_val;
            }

            var nov_tot_achv = 0; let nov_val = 0;
            let nov_field = document.querySelectorAll('[name="bsns_achv_nov[]"]');
            for(var i = 0; i < nov_field.length; i++) {
                if (nov_field[i].value == "") {
                    nov_val = 0;
                } else {
                    nov_val = parseFloat(nov_field[i].value);
                }

                nov_tot_achv += nov_val;
            }

            var dec_tot_achv = 0; let dec_val = 0;
            let dec_field = document.querySelectorAll('[name="bsns_achv_dec[]"]');
            for(var i = 0; i < dec_field.length; i++) {
                if (dec_field[i].value == "") {
                    dec_val = 0;
                } else {
                    dec_val = parseFloat(dec_field[i].value);
                }

                dec_tot_achv += dec_val;
            }

            let tot_month_achieve = parseFloat(jan_tot_achv) + parseFloat(feb_tot_achv) + parseFloat(march_tot_achv) + parseFloat(apr_tot_achv) + parseFloat(may_tot_achv) + parseFloat(june_tot_achv) + parseFloat(july_tot_achv) + parseFloat(aug_tot_achv) + parseFloat(sep_tot_achv) + parseFloat(oct_tot_achv) + parseFloat(nov_tot_achv) + parseFloat(dec_tot_achv) ;

            document.getElementById('tot_mth_achv_jan').value = jan_tot_achv;
            document.getElementById('tot_mth_achv_feb').value = feb_tot_achv;
            document.getElementById('tot_mth_achv_march').value = march_tot_achv;
            document.getElementById('tot_mth_achv_apr').value = apr_tot_achv;
            document.getElementById('tot_mth_achv_may').value = may_tot_achv;
            document.getElementById('tot_mth_achv_june').value = june_tot_achv;
            document.getElementById('tot_mth_achv_july').value = july_tot_achv;
            document.getElementById('tot_mth_achv_aug').value = aug_tot_achv;
            document.getElementById('tot_mth_achv_sep').value = sep_tot_achv;
            document.getElementById('tot_mth_achv_oct').value = oct_tot_achv;
            document.getElementById('tot_mth_achv_nov').value = nov_tot_achv;
            document.getElementById('tot_mth_achv_dec').value = dec_tot_achv;
            document.getElementById('tot_mth_achieve').value = tot_month_achieve;

            let tot_targ_jan = document.querySelector('#tot_month_jan_targ').value,
                tot_targ_feb = document.querySelector('#tot_month_feb_targ').value,
                tot_targ_march = document.querySelector('#tot_month_march_targ').value,
                tot_targ_apr = document.querySelector('#tot_month_apr_targ').value,
                tot_targ_may = document.querySelector('#tot_month_may_targ').value,
                tot_targ_june = document.querySelector('#tot_month_june_targ').value,
                tot_targ_july = document.querySelector('#tot_month_july_targ').value,
                tot_targ_aug = document.querySelector('#tot_month_aug_targ').value,
                tot_targ_sep = document.querySelector('#tot_month_sep_targ').value,
                tot_targ_oct = document.querySelector('#tot_month_oct_targ').value,
                tot_targ_nov = document.querySelector('#tot_month_nov_targ').value,
                tot_targ_dec= document.querySelector('#tot_month_dec_targ').value;

            let var_prcnt_jan = parseFloat(jan_tot_achv/tot_targ_jan)*100,
                var_prcnt_feb = parseFloat(feb_tot_achv/tot_targ_feb)*100,
                var_prcnt_march = parseFloat(march_tot_achv/tot_targ_march)*100,
                var_prcnt_apr = parseFloat(apr_tot_achv/tot_targ_apr)*100,
                var_prcnt_may = parseFloat(may_tot_achv/tot_targ_may)*100,
                var_prcnt_june = parseFloat(june_tot_achv/tot_targ_june)*100,
                var_prcnt_july = parseFloat(july_tot_achv/tot_targ_july)*100,
                var_prcnt_aug = parseFloat(aug_tot_achv/tot_targ_aug)*100,
                var_prcnt_sep = parseFloat(sep_tot_achv/tot_targ_sep)*100,
                var_prcnt_oct = parseFloat(oct_tot_achv/tot_targ_oct)*100,
                var_prcnt_nov = parseFloat(nov_tot_achv/tot_targ_nov)*100,
                var_prcnt_dec = parseFloat(dec_tot_achv/tot_targ_dec)*100;

            let tot_varnc_prcnt = parseFloat(var_prcnt_jan) + parseFloat(var_prcnt_feb) + parseFloat(var_prcnt_march) + parseFloat(var_prcnt_apr) + parseFloat(var_prcnt_may) + parseFloat(var_prcnt_june) + parseFloat(var_prcnt_july) + parseFloat(var_prcnt_aug) + parseFloat(var_prcnt_sep) + parseFloat(var_prcnt_oct) + parseFloat(var_prcnt_nov) + parseFloat(var_prcnt_dec) ;

            document.getElementById('var_percnt_jan').value = var_prcnt_jan.toFixed(2);
            document.getElementById('var_percnt_feb').value = var_prcnt_feb.toFixed(2);
            document.getElementById('var_percnt_march').value = var_prcnt_march.toFixed(2);
            document.getElementById('var_percnt_apr').value = var_prcnt_apr.toFixed(2);
            document.getElementById('var_percnt_may').value = var_prcnt_may.toFixed(2);
            document.getElementById('var_percnt_june').value = var_prcnt_june.toFixed(2);
            document.getElementById('var_percnt_july').value = var_prcnt_july.toFixed(2);
            document.getElementById('var_percnt_aug').value = var_prcnt_aug.toFixed(2);
            document.getElementById('var_percnt_sep').value = var_prcnt_sep.toFixed(2);
            document.getElementById('var_percnt_oct').value = var_prcnt_oct.toFixed(2);
            document.getElementById('var_percnt_nov').value = var_prcnt_nov.toFixed(2);
            document.getElementById('var_percnt_dec').value = var_prcnt_dec.toFixed(2);
            document.getElementById('tot_var_percnt').value = tot_varnc_prcnt.toFixed(2);

            let var_amnt_jan = parseFloat(tot_targ_jan) - parseFloat(jan_tot_achv),
                var_amnt_feb = parseFloat(tot_targ_feb) - parseFloat(feb_tot_achv),
                var_amnt_march = parseFloat(tot_targ_march) - parseFloat(march_tot_achv),
                var_amnt_apr = parseFloat(tot_targ_apr) - parseFloat(apr_tot_achv),
                var_amnt_may = parseFloat(tot_targ_may) - parseFloat(may_tot_achv),
                var_amnt_june = parseFloat(tot_targ_june) - parseFloat(june_tot_achv),
                var_amnt_july = parseFloat(tot_targ_july) - parseFloat(july_tot_achv),
                var_amnt_aug = parseFloat(tot_targ_aug) - parseFloat(aug_tot_achv),
                var_amnt_sep = parseFloat(tot_targ_sep) - parseFloat(sep_tot_achv),
                var_amnt_oct = parseFloat(tot_targ_oct) - parseFloat(oct_tot_achv),
                var_amnt_nov = parseFloat(tot_targ_nov) - parseFloat(nov_tot_achv),
                var_amnt_dec = parseFloat(tot_targ_dec) - parseFloat(dec_tot_achv);

            let tot_varnce_amnt = parseFloat(var_amnt_jan) + parseFloat(var_amnt_feb) + parseFloat(var_amnt_march) + parseFloat(var_amnt_apr) + parseFloat(var_amnt_may) + parseFloat(var_amnt_june) + parseFloat(var_amnt_july) + parseFloat(var_amnt_aug) + parseFloat(var_amnt_sep) + parseFloat(var_amnt_oct) + parseFloat(var_amnt_nov) + parseFloat(var_amnt_dec) ;

            document.getElementById('var_amnt_jan').value = var_amnt_jan;
            document.getElementById('var_amnt_feb').value = var_amnt_feb;
            document.getElementById('var_amnt_march').value = var_amnt_march;
            document.getElementById('var_amnt_apr').value = var_amnt_apr;
            document.getElementById('var_amnt_may').value = var_amnt_may;
            document.getElementById('var_amnt_june').value = var_amnt_june;
            document.getElementById('var_amnt_july').value = var_amnt_july;
            document.getElementById('var_amnt_aug').value = var_amnt_aug;
            document.getElementById('var_amnt_sep').value = var_amnt_sep;
            document.getElementById('var_amnt_oct').value = var_amnt_oct;
            document.getElementById('var_amnt_nov').value = var_amnt_nov;
            document.getElementById('var_amnt_dec').value = var_amnt_dec;
            document.getElementById('tot_varnc_amnt').value = tot_varnce_amnt;
        }

        /*$(document).on("click", ".remove-field-phy, .remove-field-fin, .remove-field", function() {
            calculateSum();
        });*/
    </script>

    <style type="text/css">
        .row-to-clone-phy{
            border: 2px dashed pink;
            margin: 10px 5px;
        }

        #achievment_block .row-to-clone-tl{
            border: 2px ridge #02f7d6;
            margin: 10px 0;
        }
    </style>
</body>

</html>