<?php
require_once('../auth.php');
require_once('../config.php');
include "dbFun.php";
$db = new Dbfun($con);
$sessionid = $_SESSION['ERP_SESS_ID'];
//======================================================================================
# Module Name: Achievement Module
# Page Name: target_list.php
# About Page: This page is used by management team and employee for viewing List of Targets.
# Creation By: Chinmayee majhi
# Creation Date: 2023-04-05
# Modification By: Sandeep Kumar Jena
# Modification Date: 2023-04-08
# Linked Page(s): add_target.php
# Database Tables: target, target_dtls
//======================================================================================
$sql = mysqli_query($con, "SELECT b.* FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) OR (a.reporting_person !=0 AND b.id=a.emp_name )LEFT JOIN hr_department c ON c.id=a.department_id WHERE a.department_id=5 AND b.status='1'");
if (mysqli_num_rows($sql) > 0) {
    while ($ress = mysqli_fetch_assoc($sql)) {
        $mgmtemp[] = $ress['id'];
    }
    // $mgmtemp[]=484;
    $mgmtemp[] = 1;
    $mgmtemp[] = 74;
}
$sql99 = mysqli_query($con, "SELECT DISTINCT a.reporting_person FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) WHERE a.reporting_person!=0 AND b.status='1' AND b.id IN(SELECT emp_id FROM target WHERE id IN(SELECT tar_id FROM target_achieved))");
if (mysqli_num_rows($sql99)) {
    while ($ress = mysqli_fetch_assoc($sql99)) {
        $repemp[] = $ress['reporting_person'];
    }
}
if (in_array($sessionid, $mgmtemp)) { //mngmt login
    $empstmt = '';
    $empstmt2 = '';
    $pagetitle = "Target Vs Achievement List";
    $myquery = "SELECT a.id as targetid,a.tar_no,a.tar_cat,a.created,a.supervisor,e.created as updated,b.fullname, d.tar_qty,d.tar_amnt,d.tar_tat,h.ach_qty,h.ach_amnt,h.ach_tat,h.phy_ach_cent, h.phy_wt_ach_cent,h.fin_ach_cent, h.fin_wt_ach_cent,h.tat_ach_cent,h.tat_wt_ach_cent,g.dept_name FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id INNER JOIN target_achieved e ON a.id=e.tar_id INNER JOIN target_totals d ON d.tar_id=a.id INNER JOIN target_apprv_totals h ON h.tar_id=a.id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where a.tar_no IS NOT NULL GROUP BY a.tar_no desc";
} else if (in_array($sessionid, $repemp)) { //Reporting person login
    $empstmt = "AND a.emp_id=$sessionid";
    $empstmt2 = "AND a.id=$sessionid";
    $pagetitle = "Target Vs Achievement List";
    $myquery = "SELECT a.id as targetid,a.tar_no,a.tar_cat,a.created,a.supervisor,e.created as updated,b.fullname, d.tar_qty,d.tar_amnt,d.tar_tat,h.ach_qty,h.ach_amnt,h.ach_tat,h.phy_ach_cent, h.phy_wt_ach_cent,h.fin_ach_cent, h.fin_wt_ach_cent,h.tat_ach_cent,h.tat_wt_ach_cent,g.dept_name FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id INNER JOIN target_achieved e ON a.id=e.tar_id INNER JOIN target_totals d ON d.tar_id=a.id INNER JOIN target_apprv_totals h ON h.tar_id=a.id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where (a.emp_id=$sessionid OR f.reporting_person=$sessionid) AND a.tar_no IS NOT NULL GROUP BY a.tar_no desc";
} else { //emp login
    $empstmt = "AND a.emp_id=$sessionid";
    $empstmt2 = "AND a.id=$sessionid";
    $pagetitle = "My Target Vs Achievement List";
    $myquery = "SELECT a.id as targetid,a.tar_no,a.tar_cat,a.created,a.supervisor,e.created as updated,b.fullname, d.tar_qty,d.tar_amnt,d.tar_tat,h.ach_qty,h.ach_amnt,h.ach_tat,h.phy_ach_cent, h.phy_wt_ach_cent,h.fin_ach_cent, h.fin_wt_ach_cent,h.tat_ach_cent,h.tat_wt_ach_cent,g.dept_name FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id INNER JOIN target_achieved e ON a.id=e.tar_id INNER JOIN target_totals d ON d.tar_id=a.id INNER JOIN target_apprv_totals h ON h.tar_id=a.id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where a.emp_id=$sessionid AND a.tar_no IS NOT NULL GROUP BY a.tar_no desc";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Achievement : Suryam Group</title>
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
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"
        integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"
        integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    <link rel="shortcut icon" href="images/favicon.png" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->

    <!-- date picker -->
    <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
    <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
    <!-- date picker -->


    <!-- multiple selector cdn -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
    <script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script> -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.js">
    </script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/css/bootstrap-multiselect.css">

    <!-- multiple selector cdn -->

    <!-- jquery code for multiple seleciot n -->
    <script>
    /*$(document).ready(function() {
            var multipleSelectDropdown = new Choices('#inputGroupSelect04', {
                removeItemButton: true
            });
        });*/

    $(document).ready(function() {
        $('#multiple-checkboxes').multiselect({
            includeSelectAllOption: true
        });
    });
    </script>
    <!-- end of code of multiple secleciton  -->

    <style type="text/css">
    .form-control {
        padding: 5px 5px;
    }

    .ui-widget-header {
        color: black;
    }

    /* multiple select box style */
    .btn .caret {
        margin-top: 7px;
        float: right;
    }

    .btn-group>.btn:first-child {
        margin-left: 0;
        width: 160px;
        text-align: left;
    }

    .table-responsive {
        overflow-y: auto;
        max-height: 400px;
        border: 1px solid #dcd3d3;
    }

    .sticky-thead {
        position: sticky;
        top: -1px;
        background-color: #f8f9fa;
        /* Optional: Set the background color for the sticky header */
        z-index: 1;
        /* Optional: Set a higher z-index to ensure the header appears above other elements */
    }


    /* for firefox and other bowser table border style  */
    table {
        width: 100%;
        /* text-align: center; */
        border-collapse: separate;
        /* Don't collapse */
        border-spacing: 0;
    }

    table th {
        /* Apply both top and bottom borders to the <th> */
        border-top: 2px solid;
        border-bottom: 2px solid;
        border-right: 2px solid;
        text-align: center;
    }

    table td {
        /* For cells, apply the border to one of each side only (right but not left, bottom but not top) */
        border-bottom: 2px solid;
        border-right: 2px solid;
    }

    table th:first-child,
    table td:first-child {
        border-left: 2px solid;
    }

    table thead th {
        position: sticky;
        top: 0;
        background-color: #edecec;
    }

    .table>thead>tr>th,
    .table>tbody>tr>td {
        vertical-align: middle;
    }

    .table>tbody>tr:hover {
        box-shadow:  1px 1px 10px 1px black;
    }
    </style>

    <script>
    $(document).ready(function() {
        startclock();
    });
    </script>
    <script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
    </script>

</head>

<body>
    <div id="wrapper">
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion 
            ?>
            <?php require_once('../menu.php');  ?>
        </nav>
        <div id="page-wrapper">
            <? //php// print_r($mgmtemp);
            ?>
            <section class="top-sec">
                <div class="row pt-2">
                    <div class="col-lg-10">
                        <h4 class="float-left"><b id="talisthdng"></b><b><?php echo $pagetitle ?> </b></h4>
                        <input type="hidden" name="sessionid" id="sessionid" value="<?php echo $sessionid ?>">
                    </div>
                    <div class="col-lg-2">
                        <a class="btn btn-primary float-right" href="target_list.php">Target List</a>
                    </div>
                </div><!-- /.row -->
                <div class="row">
                    <div class="panel-body">
                        <form method="post" action="target_exptocsv.php" target="_blank" id="exportForm">

                            <div class="col-md-12" style="padding: 0px;">
                                <div class="col-md-2" id="custoptions" style="padding-left: 0px;">
                                    <label for="cat">Category</label>
                                    <select name="tcat" id="tcat" class="form-control" onchange="tvafilter()">
                                        <option value="">Select Target Category</option>
                                        <option value="1">Physical</option>
                                        <option value="2">Financial</option>
                                        <option value="3">Timeline</option>
                                        <option value="4">All</option>
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="target">Target No.</label>
                                        <select name="tar" id="tar" class="form-control select"
                                            aria-describedby="basic-addon1" data-toggle="tooltip"
                                            onchange="tvafilter()">
                                            <option value="">Select Target No.</option>
                                            <?php
                                            if (in_array($sessionid, $repemp)) {
                                                // echo "<script>alert('i am in rempemp');</script>";
                                                $sql = "SELECT a.id,a.tar_no FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id INNER JOIN target_achieved e ON a.id=e.tar_id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) WHERE (a.emp_id=$sessionid OR f.reporting_person=$sessionid) AND a.tar_no IS NOT NULL GROUP BY a.tar_no desc";
                                            } else {
                                                $sql = "SELECT a.id,a.tar_no FROM target a INNER JOIN target_achieved e ON a.id=e.tar_id where a.id>0 $empstmt group by a.tar_no desc";
                                            }

                                            $result = mysqli_query($con, $sql);
                                            while ($row = mysqli_fetch_object($result)) {
                                                echo '<option value="' . $row->id . '">' . $row->tar_no . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="employee">Employee</label>
                                        <select name="emp" id="emp" class="form-control select2 empclass"
                                            aria-describedby="basic-addon1" data-toggle="tooltip"
                                            onchange="tvafilter()">
                                            <option value="">Select Employee</option>
                                            <?php
                                            if (in_array($sessionid, $repemp)) {
                                                // echo "<script>alert('i am in rempemp');</script>";
                                                $sql = "SELECT b.id,b.fullname FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id INNER JOIN target_achieved e ON a.id=e.tar_id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) WHERE (a.emp_id=$sessionid OR f.reporting_person= $sessionid) AND a.tar_no IS NOT NULL GROUP BY b.id ORDER BY b.fullname";
                                            } else {
                                                $sql = "SELECT a.id,a.fullname FROM mstr_emp a LEFT JOIN target b ON a.id=b.emp_id INNER JOIN target_achieved e ON b.id=e.tar_id where a.status='1' $empstmt2 group by a.id ORDER BY a.fullname ASC";
                                            }

                                            $result = mysqli_query($con, $sql);

                                            while ($row = mysqli_fetch_object($result)) {
                                                echo '<option value="' . $row->id . '">' . $row->fullname . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="cat">Department</label>
                                        <select name="dept" id="dept" class="form-control select"
                                            aria-describedby="basic-addon1" data-toggle="tooltip"
                                            onchange="tvafilter()">
                                            <option value="">Select Department</option>
                                            <?php
                                            if (in_array($sessionid, $repemp)) {
                                                $sql = "SELECT g.id, g.dept_name FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id INNER JOIN target_achieved e ON a.id=e.tar_id INNER JOIN target_totals d ON d.tar_id=a.id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where (a.emp_id=$sessionid OR f.reporting_person=$sessionid) AND a.tar_no IS NOT NULL GROUP BY g.dept_name desc";
                                            } else {
                                                $sql = "SELECT g.id,g.dept_name FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id INNER JOIN target_achieved e ON a.id=e.tar_id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where a.id>0 $empstmt group by g.id ORDER BY g.dept_name ASC";
                                            }
                                            $result = mysqli_query($con, $sql);
                                            while ($row = mysqli_fetch_object($result)) {
                                                echo '<option value="' . $row->id . '">' . $row->dept_name . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="target">Weightage Achieved</label>
                                        <select name="wgt_ach" id="wgt_ach" class="form-control" onchange="tvafilter()">
                                            <option value="">Select achieved weight</option>
                                            <option value="20">1-20</option>
                                            <option value="40">21-40</option>
                                            <option value="60">41-60</option>
                                            <option value="80">61-80</option>
                                            <option value="100">81-100</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2" id="custoptions">
                                    <label for="cat">Supervisors</label>
                                    <select name="supv" id="supv" class="form-control" onchange="tvafilter()">
                                        <option value="">Select Supervisor</option>
                                        <?php
                                        if (in_array($sessionid, $repemp)) {
                                            // $sql = "SELECT a.supervisor FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id INNER JOIN target_achieved e ON a.id=e.tar_id INNER JOIN target_totals d ON d.tar_id=a.id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where (a.emp_id=$sessionid OR f.reporting_person=$sessionid) AND a.tar_no IS NOT NULL GROUP BY g.dept_name desc";
                                            $sql = "SELECT a.supervisor FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id INNER JOIN target_achieved e ON a.id=e.tar_id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) WHERE (a.emp_id=$sessionid OR f.reporting_person=$sessionid) AND a.tar_no IS NOT NULL GROUP BY a.tar_no desc";
                                        } else {
                                            $sql = "SELECT a.supervisor FROM target a, target_achieved b WHERE b.tar_id=a.id $empstmt GROUP BY b.tar_id";
                                        }

                                        //$sql = "SELECT supervisor FROM target a, target_achieved b WHERE b.tar_id=a.id $empstmt GROUP BY b.tar_id";
                                        $result = $con->query($sql);
                                        if ($result->num_rows > 0) {
                                            $supervisors = array();
                                            while ($row = $result->fetch_assoc()) {
                                                $supervisor = $row['supervisor'];
                                                $de_supervisor = json_decode($supervisor);
                                                $supervisors = array_merge($supervisors, $de_supervisor);
                                            }
                                            $uniqueSupervisors = array_unique($supervisors);
                                            foreach ($uniqueSupervisors as $value) {
                                                $rol = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$value");
                                                echo '<option value="' . $value . '">' . $rol . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12" style="padding: 0px;">

                                <div class="col-md-2" id="custoptions" style="padding-left: 0px;">
                                    <label for="cat">Column To Show</label><br>
                                    <select id="multiple-checkboxes" multiple="multiple" class="form-control"
                                        placeholder="custome fields" name="cusfield[]">
                                        <option value="1">Department</option>
                                        <option value="2">Created</option>
                                        <option value="3">Updated</option>
                                        <option value="4">Supervisors</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="date">From Date</label>
                                        <input type="text" name="fdate" id="fdate" class="form-control input-sm dtt"
                                            value="<?php echo $created ?>" readonly placeholder="Select Date">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="date">To Date</label>
                                        <input type="text" name="tdate" id="tdate" class="form-control input-sm dtt"
                                            value="<?php echo $updated ?>" readonly placeholder="Select Date">
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <div class="form-group" id="resetdiv" style="display: none;">
                                        <input type="button" value="Date Reset" class="btn btn-sm btn-warning"
                                            onclick="resetForm()" style="margin-top: 20px;font-weight:600;">
                                    </div>
                                </div>
                                <div class="col-md-2 " style="float:right">
                                    <div class="form-group " style="float:right">
                                        <input type="hidden" name="action_excel" value="achlist_excel">
                                        <button type="button" id="excelButton" class="btn btn-sm btn-primary"
                                            style="margin-top: 20px; font-weight: 600;">EXCEL</button>

                                        <input type="hidden" name="action_pdf" value="achlist_pdf">
                                        <button type="button" id="pdfButton" class="btn btn-sm btn-warning"
                                            style="margin-top: 20px; font-weight: 600;">PDF</button>
                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>

                    <div class="panel panel-default">
                        <!-- <div class="panel-heading">
                            <strong id="talisthdng"></strong><strong> Target Vs Achievement</strong>
                        </div> -->
                        <style type="text/css">
                        /*table#talist td,th {
                               display: none;
                            }*/
                        /*table#talist th:nth-child(19),th:nth-child(20),th:nth-child(21) {
                               display: none;
                            }
                            table#talist td:nth-child(19),td:nth-child(20),td:nth-child(21) {
                               display: none;
                            }
                            tr#mainhead>th:nth-child(6),tr#mainhead>th:nth-child(7),tr#mainhead>th:nth-child(8) {
                               display: none;
                            }*/
                        </style>
                        <div class="panel-body " style="padding:2px">
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered" id="talist">
                                    <thead class="sticky-thead">
                                        <tr class="active" id="mainhead">
                                            <th colspan="4" style="text-align:center;">Target Details</th>
                                            <th colspan="4" style="text-align:center;">Physical (Quantity)</th>
                                            <th colspan="4" style="text-align:center;">Financial (Amount)</th>
                                            <th colspan="4" style="text-align:center;">TAT (Days)</th>
                                            <th colspan="2" style="text-align:center;">Total</th>
                                            <th></th>
                                            <th class="colshow supervisor"></th>
                                            <th class="colshow department"></th>
                                            <th class="colshow created"></th>
                                            <th class="colshow updated"></th>
                                        </tr>
                                        <tr class="active">
                                            <th>S/N</th>
                                            <th>Target No</th>
                                            <th>Target Type</th>
                                            <th>Employee</th>
                                            <th>Target</th>
                                            <th>Achieved</th>
                                            <th>Achieved %</th>
                                            <th>Wtg Achieved %</th>
                                            <th>Target</th>
                                            <th>Achieved</th>
                                            <th>Achieved %</th>
                                            <th>Wtg Achieved %</th>
                                            <th>Target</th>
                                            <th>Achieved</th>
                                            <th>Achieved %</th>
                                            <th>Wtg Achieved %</th>
                                            <th>Achieved %</th>
                                            <th>Wtg Achieved %</th>
                                            <th class="colshow supervisor">Supervisors</th>
                                            <th class="colshow department" id="Department">Department</th>
                                            <th class="colshow created" id="Created">Created</th>
                                            <th class="colshow updated" id="Updated">Updated</th>
                                            <th>Operation</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sql = $myquery;
                                        $result = $con->query($sql);
                                        if ($result->num_rows > 0) {
                                            $sl = 0;
                                            //$tot_ach=0;
                                            //$tot_wtg_ach=0;
                                            while ($row = $result->fetch_assoc()) {
                                                $tot_ach = 0;
                                                $tot_wtg_ach = 0;
                                                $id = $row['targetid'];
                                                $is_ach_added = $db->shownamefromidAlt("COUNT(id)", "target_achieved", "tar_id='$id' LIMIT 1");
                                                $tar_no = $row['tar_no'];
                                                $tar_cat = $row['tar_cat'];
                                                $tarcatname = $db->getCatName($tar_cat);
                                                $fullname = $row['fullname'];
                                                $frequency = $row['frequency'];
                                                $amnt = $row['tar_amnt'];
                                                $qnty = $row['tar_qty'];
                                                $tat = $row['tar_tat'];
                                                $ach_qty = $row['ach_qty'];
                                                $ach_amnt = $row['ach_amnt'];
                                                $ach_tat = $row['ach_tat'];
                                                $department = $row['dept_name'];
                                                $created = $row['created'];

                                                $supervisor = $row['supervisor'];

                                                $created = date('h:i A, d M Y', strtotime($created));
                                                $updated = $row['updated'];
                                                $updated = date('h:i A, d M Y', strtotime($updated));

                                                $tot_ach += $phy_ach_cent = $row['phy_ach_cent'];
                                                $tot_wtg_ach += $phy_wt_ach_cent = $row['phy_wt_ach_cent'];
                                                $tot_ach += $fin_ach_cent = $row['fin_ach_cent'];
                                                $tot_wtg_ach += $fin_wt_ach_cent = $row['fin_wt_ach_cent'];
                                                $tot_ach += $tat_ach_cent = $row['tat_ach_cent'];
                                                if ($tar_cat == 4) {
                                                    $tot_ach = $tot_ach;
                                                    $tot_ach = round($tot_ach, 2);
                                                }
                                                $tot_wtg_ach += $tat_wt_ach_cent = $row['tat_wt_ach_cent'];

                                                //=====color===============
                                                // if ($tot_wtg_ach == 100) $colcode = 'style="background-color:green;color:white;"';
                                                // else if ($tot_wtg_ach > 80) $colcode = 'style="background-color:blue;color:white;"';
                                                // else if ($tot_wtg_ach > 60) $colcode = 'style="background-color:yellow;"';
                                                // else if ($tot_wtg_ach > 40) $colcode = 'style="background-color:violet;"';
                                                // else if ($tot_wtg_ach > 20) $colcode = 'style="background-color:red;color:white;"';
                                                // else $colcode = 'style="background-color:gray;color:white;"';

                                                //=====new color===============
                                                if ($tot_wtg_ach == 100) $colcode = 'style="background-color:#70db70d9;"'; //green
                                                else if ($tot_wtg_ach > 80) $colcode = 'style="background-color:#1919dc54;"'; //blue
                                                else if ($tot_wtg_ach > 60) $colcode = 'style="background-color:#ffff0052;"'; //yellow
                                                else if ($tot_wtg_ach > 40) $colcode = 'style="background-color:#e87be880;"'; //violet
                                                else if ($tot_wtg_ach > 20) $colcode = 'style="background-color:#ff080859;"'; //red
                                                else $colcode = 'style="background-color:#8080807d;"'; //gray
                                                //=====new color===============
                                                $sl++;
                                        ?>

                                        <tr <?php echo $colcode ?>>
                                            <td><?php echo $sl ?></td>
                                            <td><?php echo $tar_no ?></td>
                                            <td><?php echo $tarcatname ?></td>
                                            <td><?php echo $fullname ?></td>
                                            <td><?php echo $qnty ?></td>
                                            <td><?php echo $ach_qty ?></td>
                                            <td><?php echo $phy_ach_cent ?></td>
                                            <td><?php echo $phy_wt_ach_cent ?></td>

                                            <td><?php echo $amnt ?></td>
                                            <td><?php echo $ach_amnt ?></td>
                                            <td><?php echo $fin_ach_cent ?></td>
                                            <td><?php echo $fin_wt_ach_cent ?></td>

                                            <td><?php echo $tat ?></td>
                                            <td><?php echo $ach_tat; ?></td>
                                            <td><?php echo $tat_ach_cent ?></td>
                                            <td><?php echo $tat_wt_ach_cent ?></td>

                                            <td><?php echo $tot_ach ?></td>
                                            <td><strong><?php echo $tot_wtg_ach ?></strong></td>

                                            <td class="colshow supervisor">
                                                <?php $de_supervisor = json_decode($supervisor);
                                                        $lvl = 0;
                                                        foreach ($de_supervisor as $value) {

                                                            $lvl++; ?>
                                                L<?php echo $lvl ?> :
                                                <?php echo $db->shownamefromidAlt("fullname", "mstr_emp", "id=$value") ?><br>
                                                <?php }  ?>
                                            </td>

                                            <td class="colshow department" id=""><?php echo $department ?></td>
                                            <td class="colshow created" id=""><?php echo $created ?></td>
                                            <td class="colshow updated" id=""><?php echo $updated ?></td>
                                            <td>
                                                <a class="btn btn-primary" style="font-weight: 600;"
                                                    href="achv_dtls.php?id=<?php echo $id ?>">Details</a>

                                            </td>
                                        </tr>
                                        <?php
                                            }
                                        }
                                        ?>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </div>

        <script type="text/javascript">
        $(".dtt").datepicker({
            dateFormat: "yy-mm-dd",
            maxDate: 0,
            changeMonth: true,
            changeYear: true,
            onSelect: function(dateText) {
                //alert("hello");
                tvafilter();
            }
        });

        function tvafilter() {
            var tcat = $("#tcat").val();
            var fdate = $("#fdate").val();
            var dept = $("#dept").val();
            var tdate = $("#tdate").val();
            var wgt_ach = $("#wgt_ach").val();
            var emp = $("#emp").val();
            var tar = $("#tar").val();
            var supv = $("#supv").val();

            var sessionid = $("#sessionid").val();

            // alert("sessionid");

            if (tcat == 1) {
                $("#talisthdng").html("Physical ");
            } else if (tcat == 2) {
                $("#talisthdng").html("Financial ");
            } else if (tcat == 3) {
                $("#talisthdng").html("Timeline ");
            } else if (tcat == 4) {
                $("#talisthdng").html("All ");
            } else {
                $("#talisthdng").html("");
            }

            if ((fdate != '' && tdate != '') || (fdate == '' && tdate == '')) {
                if (fdate != '' && tdate != '') {
                    $("#resetdiv").show();
                }
                $.ajax({
                    url: "target_utility.php",
                    type: "POST",
                    data: {
                        action: "getFltrTAList", //435 line in target_utility.php page.
                        tcat: tcat,
                        fdate: fdate,
                        tdate: tdate,
                        dept: dept,
                        wgt_ach: wgt_ach,
                        emp: emp,
                        tar: tar,
                        supv: supv,
                        sessionid: sessionid

                    },
                    success: function(res) {
                        //console.log(res);
                        if (res) {
                            $("#talist").html(res);
                            // Hide all columns first
                            $("th.colshow, td.colshow").hide();
                            var columnToShow = $("#multiple-checkboxes").val();
                            var ss = $.trim(columnToShow);
                            var spl = ss.split(",");
                            for (var i = 0; i < spl.length; i++) {
                                var currentColumn = parseInt(spl[i]);
                                if (currentColumn == 1) {
                                    $("th.department, td.department").show();
                                }
                                if (currentColumn == 2) {
                                    $("th.created, td.created").show();
                                }
                                if (currentColumn == 3) {
                                    $("th.updated, td.updated").show();
                                }
                                if (currentColumn == 4) {
                                    $("th.supervisor, td.supervisor").show();
                                }
                            }

                        }
                    }
                });
            } else {
                alert("please enter from date and to date");
            }
        }

        function resetForm() {
            if ($("#fdate").val() != "" && $("#tdate").val() != "") {
                $("#fdate").val("");
                $("#tdate").val("");
                $("#resetdiv").hide();
                tvafilter();
            }
        }

        $(document).ready(function() {
            // Hide all columns by default
            $("th.colshow, td.colshow").hide();

            $("#multiple-checkboxes").change(function() {
                // Hide all columns first
                $("th.colshow, td.colshow").hide();

                var columnToShow = $(this).val();

                var ss = $.trim(columnToShow);
                var spl = ss.split(",");

                for (var i = 0; i < spl.length; i++) {
                    var currentColumn = parseInt(spl[i]);
                    if (currentColumn == 1) {
                        $("th.department, td.department").show();
                    }
                    if (currentColumn == 2) {
                        $("th.created, td.created").show();
                    }
                    if (currentColumn == 3) {
                        $("th.updated, td.updated").show();
                    }
                    if (currentColumn == 4) {
                        $("th.supervisor, td.supervisor").show();
                    }
                }
            });
        });
        </script>

        <script>
        document.getElementById('pdfButton').addEventListener('click', function() {
            document.getElementById('exportForm').setAttribute('action', 'target_pdf.php');
            document.getElementById('exportForm').submit();
        });
        document.getElementById('excelButton').addEventListener('click', function() {
            document.getElementById('exportForm').setAttribute('action', 'target_exptocsv.php');
            document.getElementById('exportForm').submit();
        });
        </script>

        <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>
</body>

</html>