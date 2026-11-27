<?php
require_once('../auth.php');
require_once('../config.php');
include('../functions.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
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

$finalapvemp[] = 1;
$sql99 = mysqli_query($con, "SELECT DISTINCT a.reporting_person FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) WHERE a.reporting_person!=0 AND b.status='1' AND b.id IN(SELECT emp_id FROM target WHERE id IN(SELECT tar_id FROM target_achieved))");
if (mysqli_num_rows($sql99)) {
    while ($ress = mysqli_fetch_assoc($sql99)) {
        $repemp[] = $ress['reporting_person'];
    }
}
if (in_array($sessionid, $finalapvemp)) { //mngmt login

    $myquery = mysqli_query($con, "SELECT a.id as targetid,a.tar_no,a.tar_cat,a.created,a.supervisor,e.created as updated,b.fullname, d.tar_qty,d.tar_amnt,d.tar_tat,h.ach_qty,h.ach_amnt,h.ach_tat,h.phy_ach_cent, h.phy_wt_ach_cent,h.fin_ach_cent, h.fin_wt_ach_cent,h.tat_ach_cent,h.tat_wt_ach_cent,g.dept_name FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id INNER JOIN target_achieved e ON a.id=e.tar_id INNER JOIN target_totals d ON d.tar_id=a.id INNER JOIN target_apprv_totals h ON h.tar_id=a.id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where a.tar_no IS NOT NULL AND e.status=2 GROUP BY a.tar_no desc");
} else if (in_array($sessionid, $repemp)) { //Reporting person login

    $myquery = mysqli_query($con, "SELECT a.id as targetid,a.tar_no,a.tar_cat,a.created,a.supervisor,e.created as updated,b.fullname, d.tar_qty,d.tar_amnt,d.tar_tat,h.ach_qty,h.ach_amnt,h.ach_tat,h.phy_ach_cent, h.phy_wt_ach_cent,h.fin_ach_cent, h.fin_wt_ach_cent,h.tat_ach_cent,h.tat_wt_ach_cent,g.dept_name FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id INNER JOIN target_achieved e ON a.id=e.tar_id INNER JOIN target_totals d ON d.tar_id=a.id INNER JOIN target_apprv_totals h ON h.tar_id=a.id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where (a.emp_id=$sessionid OR f.reporting_person=$sessionid) AND a.tar_no IS NOT NULL AND e.status=0 GROUP BY a.tar_no desc");
}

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
        <div class="panel-body table-responsive" style="padding:5px">
            <table id="dlrtbl" class="table table-hover table-bordered">
                <thead class="head_style">
                    <tr>
                        <th colspan="4" style="text-align:center;">Target Details</th>
                        <!-- <th colspan="2" style="text-align:center;">Physical (Quantity)</th> -->
                        <!-- <th colspan="2" style="text-align:center;">Financial (Amount)</th> -->
                        <!-- <th colspan="2" style="text-align:center;">TAT (Days)</th> -->
                        <th colspan="2" style="text-align:center;">Total</th>
                        <th></th>
                    </tr>
                    <tr class="">
                        <th>S/N</th>
                        <th>Target No</th>
                        <th>Target Type</th>
                        <th>Employee</th>

                        <!-- tihs is comment for feature requirement it will be work by just doing commetout  -->

                        <!-- <th>Target</th> -->
                        <!-- <th>Achieved</th> -->
                        <!-- <th>Achieved %</th> -->
                        <!-- <th>Wtg Achieved %</th> -->
                        <!-- <th>Target</th> -->
                        <!-- <th>Achieved</th> -->
                        <!-- <th>Achieved %</th> -->
                        <!-- <th>Wtg Achieved %</th> -->
                        <!-- <th>Target</th> -->
                        <!-- <th>Achieved</th> -->
                        <!-- <th>Achieved %</th> -->
                        <!-- <th>Wtg Achieved %</th> -->



                        <th>Achieved %</th>
                        <th>Wtg Achieved %</th>
                        <th>Operation</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = $myquery;
                    if (mysqli_num_rows($sql) > 0) {
                        $sl = 0;
                        //$tot_ach=0;
                        //$tot_wtg_ach=0;
                        while ($row = mysqli_fetch_assoc($sql)) {
                            $tot_ach = 0;
                            $tot_wtg_ach = 0;
                            $id = $row['targetid'];

                            $tar_no = $row['tar_no'];
                            $tar_cat = $row['tar_cat'];
                            if ($tar_cat == 1) $tarcatname = "Physical";
                            else if ($tar_cat == 2) $tarcatname = "Financial";
                            else if ($tar_cat == 3) $tarcatname = "Timeline";
                            else if ($tar_cat == 4) $tarcatname = "All";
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
                                $tot_ach = $tot_ach ;
                                $tot_ach = round($tot_ach, 2);
                            }
                            $tot_wtg_ach += $tat_wt_ach_cent = $row['tat_wt_ach_cent'];


                            $sl++;
                    ?>

                    <tr <?php echo $colcode ?>>
                        <td><?php echo $sl ?></td>
                        <td><?php echo $tar_no ?></td>
                        <td><?php echo $tarcatname ?></td>
                        <td style="text-align: justify;"><?php echo $fullname ?></td>
                        <!-- <td><?php echo $qnty ?></td> -->
                        <!-- <td><?php echo $ach_qty ?></td> -->
                        <!-- <td><?php echo $phy_ach_cent ?></td> -->
                        <!-- <td><?php echo $phy_wt_ach_cent ?></td> -->

                        <!-- <td><?php echo $amnt ?></td> -->
                        <!-- <td><?php echo $ach_amnt ?></td> -->
                        <!-- <td><?php echo $fin_ach_cent ?></td> -->
                        <!-- <td><?php echo $fin_wt_ach_cent ?></td> -->

                        <!-- <td><?php echo $tat ?></td> -->
                        <!-- <td><?php echo $ach_tat; ?></td> -->
                        <!-- <td><?php echo $tat_ach_cent ?></td> -->
                        <!-- <td><?php echo $tat_wt_ach_cent ?></td> -->

                        <td><?php echo $tot_ach ?></td>
                        <td><strong><?php echo $tot_wtg_ach ?></strong></td>

                        <td>
                            <a class="btn btn-warning btn-xs" style="font-weight: 600;color:black"
                                href="../achievement/achv_dtls.php?id=<?php echo $id ?>">Details</a>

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