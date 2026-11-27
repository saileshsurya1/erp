<?php
//include("../config.php");
require_once('../auth.php');
require_once('../config.php');
// require_once('../dbFun.php');
include('../functions.php');
// session_start();
$sessionid = $_SESSION['ERP_SESS_ID'];
//======================================================================================
# Module Name: Achievement Module
# Page Name: target_list.php
# About Page: This page is used by reporting person and approveer for viewing List of Pending Targets.
# Creation By: Sreedhar Panigrahi
# Creation Date: 2023-07-12
# Modification By: Sandeep Kumar Jena
# Modification Date: 
# Linked Page(s): approval_types.php
# Database Tables: target, target_dtls
//======================================================================================


function shownamefromidAlt($con, $fieldname, $table, $where)
{
    $qry = " SELECT $fieldname FROM $table WHERE $where ";
    $result = $con->query($qry);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $fieldname = $row[$fieldname];
        }
        return $fieldname;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
        $(document).ready(function() {
            $('#dlrtbl').DataTable({
                "pagingType": "simple_numbers"
            });
        });
    </script>
    <style>
        .head_style {
        background-color: #e7ecf3;
    }

    .table>thead>tr>th,
    .table>tbody>tr>td {
        text-align: center;
        vertical-align: middle;
    }
    </style>
</head>
<body>
    <div class="panel panel-default mt-1">
        <div class="panel-heading p-3" style="background-color: #6eaef2eb;color:black">
            <label class="">My Pendings</label>
        </div>
        <div class="panel-body" style="padding:5px" style="background-color: #6aedf2;">
            <table id="dlrtbl" class="table table-hover table-bordered" width="100%">
                <thead class="head_style">
                    <tr>
                        <th style="width:5%; ">S/N</th>
                        <th style="width:2%;">Target No</th>
                        <th style="width:2%;">Category</th>
                        <th>Employee</th>
                        <th>Supervisor</th>
                        <th>Quantity</th>
                        <th>Amount</th>
                        <th>Timeline</th>
                        <!-- <th>Wtg Achvmt</th> -->
                        <!-- <th>Department</th> -->
                        <th>Target Created</th>

                        <th>Status</th>
                        <th style="width:15%;">Operation</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    //   385 = Manish Shaw         
                    $sessionid = $_SESSION['ERP_SESS_ID'];
                    // echo $sessionid;



                    $sql99 = mysqli_query($con, "SELECT DISTINCT a.reporting_person FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) WHERE a.reporting_person!=0 AND b.status='1' AND b.id IN(SELECT emp_id FROM target )");
                    if (mysqli_num_rows($sql99)) {
                        while ($ress = mysqli_fetch_assoc($sql99)) {
                            $repemp[] = $ress['reporting_person'];
                        }
                    }

                    if (in_array($sessionid, $repemp)) {
                        $sql = mysqli_query($con, "SELECT a.id,a.tar_no,a.emp_id,a.tar_cat,a.status,a.supervisor,a.created as tr_created,d.created as ach_created,e.phy_wt_ach_cent,e.fin_wt_ach_cent,e.tat_wt_ach_cent,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty,SUM(c.tat) as tat FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id LEFT JOIN target_achieved d on d.tar_id=a.id LEFT JOIN target_apprv_totals e ON e.tar_id=a.id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where (a.emp_id=$sessionid OR f.reporting_person=$sessionid) AND a.tar_no IS NOT NULL AND a.status=0 GROUP BY a.tar_no DESC");
                    }
                    $k = mysqli_num_rows($sql);
                    // exit();
                    // echo "<script>alert('dkfj')</script>";
                    if ($k) {

                        $st = 1;
                        while ($row = mysqli_fetch_assoc($sql)) {
                            $total_wt_ach_cent = 0;
                            $id = $row['id'];

                            $tar_no = $row['tar_no'];
                            $tar_cat = $row['tar_cat'];
                            if ($tar_cat == 1) $tarcatname = "Physical";
                            else if ($tar_cat == 2) $tarcatname = "Financial";
                            else if ($tar_cat == 3) $tarcatname = "Timeline";
                            else if ($tar_cat == 4) $tarcatname = "All";

                            $fullname = $row['fullname'];
                            $supervisor = $row['supervisor'];
                            $frequency = $row['frequency'];
                            $amnt = $row['amnt'];
                            $qnty = $row['qnty'];
                            $tat = $row['tat'];
                            $status = $row['status'];
                            $emp_id = $row['emp_id'];

                            if ($sessionid == $emp_id) {
                                $showaddach = 1;
                            } else {
                                $showaddach = 0;
                            }

                            $tr_created = $row['tr_created'];
                            $tr_created = date('d M Y, h:i a', strtotime($tr_created));

                            $phy_wt_ach_cent = $row['phy_wt_ach_cent'];
                            $fin_wt_ach_cent = $row['fin_wt_ach_cent'];
                            $tat_wt_ach_cent = $row['tat_wt_ach_cent'];
                            $total_wt_ach_cent = $phy_wt_ach_cent + $fin_wt_ach_cent + $tat_wt_ach_cent;

                            $sl++;
                        ?>
                            <tr>
                                <td><?= $sl ?></td>
                                <td><?= $tar_no ?></td>
                                <td><?= $tarcatname ?></td>
                                <td><?= $fullname ?></td>
                                <td>
                                    <?php $de_supervisor = json_decode($supervisor);
                                    $lvl = 0;
                                    foreach ($de_supervisor as $value) {
                                        $lvl++; ?>
                                        L<?= $lvl ?> :
                                        <?php echo  shownamefromidAlt($con, "fullname", "mstr_emp", "id=$value") ?><br>
                                    <?php } ?>
                                </td>
                                <td><?= $qnty ?></td>
                                <td><?= $amnt ?></td>
                                <td><?= $tat ?></td>
                                <!-- <td><?= $total_wt_ach_cent ?>%</td> -->

                                <td style="width: 80px;"><?= $tr_created ?></td>
                                <td style="color:<?php if ($status == 0) {
                                                        echo "#c89130";
                                                    } else if ($status == 1) {
                                                        echo "#3c761f";
                                                    } else if ($status == 2) {
                                                        echo "red";
                                                    } ?>;font-weight:bold;">
                                    <div class="p-1" style="background-color:white;width:fit-content;height:fit-content; margin:auto;margin-top:10%">
                                        <?php if ($status == 0) {
                                            echo "Pending";
                                        } else if ($status == 1) {
                                            echo "Approved";
                                        } else if ($status == 2) {
                                            echo "Cancelled";
                                        } ?></div>
                                </td>
                                <td style="text-align: center; vertical-align: middle;">
                                    <a class="btn btn-warning btn-xs" style="font-weight: 600;color:black" href="../achievement/target_dtls.php?id=<?= $id ?>">Details</a>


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
</body>

</html>