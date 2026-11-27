<?php
//error_reporting(0);
require_once('../auth.php');
require_once('../config.php');
include_once("../mpdf/mpdf/mpdf.php");
require_once('dbFun.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
$db = new Dbfun($con);
// $empid = $_SESSION['ERP_SESS_ID'];
//echo"<pre>";print_r($_POST);echo"</pre>";exit();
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
function  getRecordsfromDatabase($con, $fields, $table, $where = '', $orderby = '', $limit = '')
{
    if ($where != '') $where = " WHERE $where";
    if ($orderby != '') $orderby = " ORDER BY $orderby";
    if ($limit != '') $limit = " LIMIT $limit";
    $recordSet = $con->query("SELECT $fields FROM $table" . $where . $orderby . $limit);
    if (!$recordSet) return "Record Set Error";
    else return $recordSet;
}
function getCatName($tar_cat)
{
    if ($tar_cat == 1) $name = "Physical";
    else if ($tar_cat == 2) $name = "Financial";
    else if ($tar_cat == 3) $name = "Timeline";
    else if ($tar_cat == 4) $name = "All";
    return $name;
}


if (isset($_POST['action']) && $_POST['action'] == "targetlist") {
    //include_once("../mpdf/mpdf/mpdf.php");
    $mpdf = $mpdf = new mPDF('c', '', 0, 'Arial', 5, 5, 8, 8, 5, 5, 'P');
    $mpdf->setFooter('{PAGENO}');
    ob_start();
    //print_r($_POST);exit();
    $tcat = $_POST["tcat"];
    $fromdt=$_POST['fdate'];
    $todt=$_POST['tdate'];
    $fdt=$fromdt." 00:00:00";
    $tdt=$todt." 23:59:59";
    $tar = $_POST["tar"];
    $emp = $_POST["emp"];
    $dept=$_POST['dept'];
    $wgt_ach_end=$_POST['wgt_ach'];
    $status=$_POST['status'];
    $showaddach=$_POST['showaddach'];
    $sessionid = $_SESSION['ERP_SESS_ID'];
   
   if($wgt_ach_end!=''){
       $wgt_ach_st=$wgt_ach_end-20;
       $wtstmt="AND (e.phy_wt_ach_cent+e.fin_wt_ach_cent+e.tat_wt_ach_cent)>$wgt_ach_st AND (e.phy_wt_ach_cent+e.fin_wt_ach_cent+e.tat_wt_ach_cent)<=$wgt_ach_end";
   }else $wtstmt="";

   if($tcat!=''){
       $catstmt="AND a.tar_cat='$tcat'";
   }else $catstmt='';

   if($tar!=''){
       $tarstmt=" AND a.tar_no='$tar'";
   }else $tarstmt='';

   if($status!=''){
       $stat="AND a.status='$status'";
   }else $stat="";

   if($emp!=''){
       $empstmt=" AND b.id ='$emp'";
   }else $empstmt='';

   if($dept!=''){
       $deptstmt=" AND c.id ='$dept'";
   }else $deptstmt='';

   if($fromdt!='' && $todt!=''){
       $dtstmt="AND a.created BETWEEN '$fdt' AND '$tdt'";
   }else $dtstmt='';

   if($tcat==4)$colspn=20;
   else $colspn=12;

   $sql = mysqli_query($con, "SELECT b.id FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE a.department_id=5 AND b.status='1'");
   if (mysqli_num_rows($sql) > 0) {
      while ($ress = mysqli_fetch_assoc($sql)) {
         $mgmtemp[] = $ress['id'];
      }
      //$mgmtemp[]=484;
       $mgmtemp[]=1;
       $mgmtemp[]=74; 
   }
   //echo"<br>sessionid=".$sessionid;
   $sql99=mysqli_query($con, "SELECT DISTINCT a.reporting_person FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) WHERE a.reporting_person!=0 AND b.status='1' AND b.id IN(SELECT emp_id FROM target)");
   if(mysqli_num_rows($sql99)){
       // echo "<script>alert('i am n remp of target utility');</script>";
       while($ress =mysqli_fetch_assoc($sql99)){
           $repemp[] = $ress['reporting_person'];
       }
   }
   if(in_array($sessionid, $repemp)) {
       if($emp!=''){
           // echo "<script>alert('i am in remp condition loop');</script>";
           $empstmt="AND (a.emp_id=$emp )";
       }else $empstmt='';
   }
   if (in_array($sessionid, $mgmtemp)) {
       $sql = "SELECT a.id,a.tar_no,a.status,a.tar_cat,a.supervisor,a.created as tr_created,d.created as ach_created,e.phy_wt_ach_cent,e.fin_wt_ach_cent,e.tat_wt_ach_cent,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty,SUM(c.tat) as tat FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id LEFT JOIN target_achieved d on d.tar_id=a.id LEFT JOIN target_apprv_totals e ON e.tar_id=a.id where a.tar_no IS NOT NULL $catstmt $tarstmt $empstmt $deptstmt $wtstmt $dtstmt $stat GROUP BY a.tar_no DESC";
   } else if(in_array($sessionid, $repemp)){
       // echo "<script>alert('dkj')</script>";
       $sql = "SELECT a.id,a.tar_no,a.tar_cat,a.status,a.supervisor,a.created as tr_created,d.created as ach_created,e.phy_wt_ach_cent,e.fin_wt_ach_cent,e.tat_wt_ach_cent,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty,SUM(c.tat) as tat FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id LEFT JOIN target_achieved d on d.tar_id=a.id LEFT JOIN target_apprv_totals e ON e.tar_id=a.id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where (a.emp_id=$sessionid OR f.reporting_person=$sessionid) AND  a.tar_no IS NOT NULL $catstmt $tarstmt  $empstmt $deptstmt $wtstmt $dtstmt $stat GROUP BY a.tar_no DESC";
   //    exit();
   }
   else{

       $sql = "SELECT a.id,a.tar_no,a.tar_cat,a.status,a.supervisor,a.created as tr_created,d.created as ach_created,e.phy_wt_ach_cent,e.fin_wt_ach_cent,e.tat_wt_ach_cent,b.fullname,SUM(c.frequency) as frequency,SUM(c.amnt) as amnt,SUM(c.qnty) as qnty,SUM(c.tat) as tat FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id LEFT JOIN target_achieved d on d.tar_id=a.id LEFT JOIN target_apprv_totals e ON e.tar_id=a.id where a.emp_id=$sessionid AND a.tar_no IS NOT NULL $catstmt $tarstmt  $empstmt $deptstmt $wtstmt $dtstmt $stat GROUP BY a.tar_no DESC";
   }
   // echo $sql;exit();
   $result = $con->query($sql);
   ?>
    <style type="text/css">
        table {
            border-collapse: collapse;
            font-size: 12px;
        }

        table,
        td,
        th {
            border: 1px solid lightgrey;
        }

        table>tbody>tr>td {
            padding-top: 15px !important;
            padding-bottom: 15px !important;
        }
    </style>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h5 align="center"><strong>Target List PDF Report</strong></h5>
                <table width="100%">
                    <thead>
                        <!-- <tr>
                            <td colspan="11" align="center"><strong>Target List PDF Report</strong></td>
                        </tr> -->
                        <tr>
                            <th style="width:5%;">S/N</th>
                            <th style="width:2%;">Target No</th>
                            <th style="width:2%;">Category</th>
                            <th>Employee</th>
                            <th>Supervisor</th>
                            <th>Quantity</th>
                            <th>Amount</th>
                            <th>Timeline</th>
                            <!-- <th>Wtg Achievement</th> -->
                            <th>Target Created</th>
                            <th>Achmt Updated</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            $sl = 0;
                            while ($row = $result->fetch_assoc()) {
                                $total_wt_ach_cent = 0;
                                $id = $row['id'];
                                $is_ach_added = shownamefromidAlt($con, "COUNT(id)", "target_achieved", "tar_id='$id' LIMIT 1");
                                $tar_no = $row['tar_no'];
                                $tar_cat = $row['tar_cat'];
                                $tarcatname = getCatName($tar_cat);
                                $fullname = $row['fullname'];
                                $supervisor = $row['supervisor'];
                                $frequency = $row['frequency'];
                                $amnt = $row['amnt'];
                                $qnty = $row['qnty'];
                                $tat = $row['tat'];
                                $status = $row['status'];

                                $tr_created = $row['tr_created'];
                                $tr_created = date('d M Y, h:i a', strtotime($tr_created));
                                $ach_created = $row['ach_created'];

                                if ($ach_created !== null) {
                                    $ach_created = date('d M Y, h:i a', strtotime($ach_created));
                                } else {
                                    $ach_created = "";
                                }
                                $phy_wt_ach_cent = $row['phy_wt_ach_cent'];
                                $fin_wt_ach_cent = $row['fin_wt_ach_cent'];
                                $tat_wt_ach_cent = $row['tat_wt_ach_cent'];
                                $total_wt_ach_cent = $phy_wt_ach_cent + $fin_wt_ach_cent + $tat_wt_ach_cent;

                                $de_supervisor = json_decode($supervisor);
                                $lvl = 0;
                                foreach ($de_supervisor as $value) {
                                    $lvl++;
                                    $suppvsr = "L" . $lvl . ":" . shownamefromidAlt($con, "fullname", "mstr_emp", "id=$value") . " ";
                                }
                                $sl++;
                        ?>
                                <tr>
                                    <td><?= $sl ?></td>
                                    <td><?= $tar_no ?></td>
                                    <td><?= $tarcatname ?></td>
                                    <td><?= $fullname ?></td>

                                    <td>
                                        <p>
                                            <?php $de_supervisor = json_decode($supervisor);
                                            $lvl = 0;
                                            foreach ($de_supervisor as $value) {
                                                $lvl++; ?>
                                                L<?= $lvl ?> :
                                                <?= $db->shownamefromidAlt("fullname", "mstr_emp", "id=$value") ?><br>
                                            <?php } ?>
                                        </p>
                                    </td>
                                    <td><?= $qnty ?></td>
                                    <td><?= $amnt ?></td>
                                    <td><?= $tat ?></td>
                                    <!-- <td><?= $total_wt_ach_cent ?>%</td> -->
                                    <td><?= $tr_created ?></td>
                                    <td><?= $ach_created ?></td>
                                    <td>
                                        <?php if ($status == 0) {
                                            echo "Pending";
                                        } else if ($status == 1) {
                                            echo "Approved";
                                        } else if ($status == 2) {
                                            echo "Cancelled";
                                        } ?>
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
<?php
    $html = ob_get_contents();
    ob_end_clean();
    $mpdf->WriteHTML($html);
    $mpdf->Output('Target_list' . time() . '.pdf', 'I');
    //$mpdf->Output('Target_list'.time().'.pdf','D');
    exit();
} else if (isset($_POST['action_pdf']) && $_POST['action_pdf'] == "achlist_pdf") {

    $mpdf = $mpdf = new mPDF('c', '', 0, 'Arial', 5, 5, 8, 8, 5, 5, 'P');
    $mpdf->setFooter('{PAGENO}');
    ob_start();
    //print_r($_POST);exit();
    $tcat = $_POST["tcat"];
    $fromdt = $_POST['fdate'];
    $todt = $_POST['tdate'];
    $fdt = $fromdt . " 00:00:00";
    $tdt = $todt . " 23:59:59";
    $department = $_POST['dept'];
    $wgt_ach_end = $_POST['wgt_ach'];
    $emp = $_POST['emp'];
    $tar = $_POST['tar'];
    $sup = $_POST['supv'];
    // $sessionid=$_POST['sessionid'];
    if ($wgt_ach_end != '') {
        $wgt_ach_st = $wgt_ach_end - 20;
       // $wtstmt="AND (d.phy_wt_ach_cent+d.fin_wt_ach_cent+d.tat_wt_ach_cent)>$wgt_ach_st AND (d.phy_wt_ach_cent+d.fin_wt_ach_cent+d.tat_wt_ach_cent)<=$wgt_ach_end"; // this is comment because it is based on the target_total table.
       $wtstmt="AND (h.phy_wt_ach_cent+h.fin_wt_ach_cent+h.tat_wt_ach_cent)>$wgt_ach_st AND (h.phy_wt_ach_cent+h.fin_wt_ach_cent+h.tat_wt_ach_cent)<=$wgt_ach_end"; // this is based on the target_approvae_total table.
    } else $wtstmt = "";

    if ($tcat != '') {
        $catstmt = "AND a.tar_cat='$tcat'";
    } else $catstmt = '';

    if ($department != '') {
        $deptstmt = "AND g.id='$department'";
    } else $deptstmt = '';

    if ($fromdt != '' && $todt != '') {
        $dtstmt = "AND a.created BETWEEN '$fdt' AND '$tdt'";
    } else $dtstmt = '';

    if ($tar != '') {
        $tarstmt = "AND a.id='$tar'";
    } else $tarstmt = '';

    if ($sup != '') {
        $supv = "AND a.supervisor LIKE '%\"$sup\"%'";
    }

    // code for session id creation filter
    $sql = mysqli_query($con, "SELECT b.id FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) LEFT JOIN hr_department c ON c.id=a.department_id WHERE a.department_id=5 AND b.status='1' ");
    if (mysqli_num_rows($sql) > 0) {
        while ($ress = mysqli_fetch_assoc($sql)) {
            $mgmtemp[] = $ress['id'];
        }
        $mgmtemp[] = 1;
        $mgmtemp[] = 74;

        // print_r($mgmtemp);

    }

    $sql99 = mysqli_query($con, "SELECT DISTINCT a.reporting_person FROM mstr_emp b LEFT JOIN hr_employee_service_register a ON ((a.ref_id=0 AND a.emp_name=b.id) OR (a.ref_id!=0 AND b.mstr_ref_id = a.ref_id)) WHERE a.reporting_person!=0 AND b.status='1' AND b.id IN(SELECT emp_id FROM target )");
    if (mysqli_num_rows($sql99)) {
        while ($ress = mysqli_fetch_assoc($sql99)) {
            $repemp[] = $ress['reporting_person'];
        }
        // print_r($repemp);
        // exit();
    }

    if (in_array($sessionid, $mgmtemp)) {
        if ($emp != '') {
            // echo 'alert("message successfully Inserted")';
            $empstmt = "AND a.emp_id=$emp";
        } else $empstmt = '';
    } else if (in_array($sessionid, $repemp)) {
        // if($emp!=''){
        // echo 'alert("message successfully Inserted3")';
        $empstmt = "AND (a.emp_id=$sessionid OR f.reporting_person=$sessionid)";
        // }else $empstmt=''; echo 'alert("fkasdj")';
    } else {
        echo 'alert("message successfully Inserted34")';
        // exit ();
        $empstmt = "AND a.emp_id=$sessionid";
    }

    if ($tcat == 4) $colspn = 20;
    else $colspn = 12;


    $sql = "SELECT a.id as targetid,a.tar_no,a.tar_cat,a.created,a.supervisor,e.created as updated,b.fullname, d.tar_qty,d.tar_amnt,d.tar_tat,h.ach_qty,h.ach_amnt,h.ach_tat,h.phy_ach_cent, h.phy_wt_ach_cent,h.fin_ach_cent, h.fin_wt_ach_cent,h.tat_ach_cent,h.tat_wt_ach_cent,g.dept_name FROM target a LEFT JOIN mstr_emp b ON a.emp_id=b.id LEFT JOIN target_dtls c ON c.tar_id=a.id INNER JOIN target_achieved e ON a.id=e.tar_id INNER JOIN target_totals d ON d.tar_id=a.id INNER JOIN target_apprv_totals h ON h.tar_id=a.id LEFT JOIN hr_employee_service_register f ON ((f.ref_id=0 AND f.emp_name=a.emp_id) OR (f.ref_id!=0 AND b.mstr_ref_id = f.ref_id)) LEFT JOIN hr_department g ON g.id=f.department_id where a.tar_no IS NOT NULL $catstmt $deptstmt $dtstmt $wtstmt $empstmt $tarstmt $supv GROUP BY a.tar_no desc";
    // echo $sql;exit();
    // echo $sql;exit();
    $result = $con->query($sql);

?>
    <style type="text/css">
        table {
            border-collapse: collapse;
            font-size: 12px;
        }

        .tablee table,
        td,
        th {
            border: 1px solid #ccc;

        }

        table>tbody>tr>td {
            padding-top: 15px !important;
            padding-bottom: 15px !important;

        }
    </style>

    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h5 align="center"><strong>Target Vs Achievement List PDF Report</strong></h5>
                <table width="100%">
                    <thead>
                        <tr>
                            <th colspan="4" style="text-align:center;">Target Details</th>
                            <?php if ($tcat == 1 || $tcat == 4 || $tcat == '') { ?><th colspan="4" style="text-align:center;">Physical (Quantity)</th><?php } ?>
                            <?php if ($tcat == 2 || $tcat == 4 || $tcat == '') { ?><th colspan="4" style="text-align:center;">Financial (Amount)</th><?php } ?>
                            <?php if ($tcat == 3 || $tcat == 4 || $tcat == '') { ?><th colspan="4" style="text-align:center;">TAT (Days)</th><?php } ?>

                            <th colspan="4" style="text-align:center;">Details</th>

                            <th colspan="2" style="text-align:center;">Total</th>
                        </tr>
                        <tr>
                            <th>S/N</th>
                            <th>Target No</th>
                            <th>Target Type</th>
                            <th>Employee</th>
                            <?php if ($tcat == 4 || $tcat == '') {
                                for ($i = 0; $i < 3; $i++) { ?>
                                    <th>Target</th>
                                    <th>Achieved</th>
                                    <th>Achieved %</th>
                                    <th>Wtg Achieved %</th>
                                <?php }
                            } else { ?>
                                <th>Target</th>
                                <th>Achieved</th>
                                <th>Achieved %</th>
                                <th>Wtg Achieved %</th>
                            <?php } ?>

                            <th class="colshow supervisor" id="supervisor">Supervisors</th>
                            <th class="colshow department" id="Department">Department</th>
                            <th class="colshow created" id="Created">Created</th>
                            <th class="colshow updated" id="Updated">Updated</th>
                            <th>Achieved %</th>
                            <th>Wtg Achieved %</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            $sl = 0;
                            $tot_ach = 0;
                            $tot_wtg_ach = 0;
                            while ($row = $result->fetch_assoc()) {
                                $tot_ach = 0;
                                $tot_wtg_ach = 0;
                                $id = $row['targetid'];
                                $is_ach_added = shownamefromidAlt($con, "COUNT(id)", "target_achieved", "tar_id='$id' LIMIT 1");
                                $tar_no = $row['tar_no'];
                                $tar_cat = $row['tar_cat'];
                                $tarcatname = getCatName($tar_cat);
                                $fullname = $row['fullname'];
                                $dept_name = $row['dept_name'];
                                $created = $row['created'];
                                $supervisor = $row['supervisor'];
                                $created = date('h:i A, d M Y', strtotime($created));
                                $updated = $row['updated'];
                                $updated = date('h:i A, d M Y', strtotime($updated));

                                $amnt = $row['tar_amnt'];
                                $qnty = $row['tar_qty'];
                                $tat = $row['tar_tat'];
                                $ach_qty = $row['ach_qty'];
                                $ach_amnt = $row['ach_amnt'];
                                $ach_tat = $row['ach_tat'];

                                $tot_ach += $phy_ach_cent = $row['phy_ach_cent'];
                                $tot_wtg_ach += $phy_wt_ach_cent = $row['phy_wt_ach_cent'];
                                $tot_ach += $fin_ach_cent = $row['fin_ach_cent'];
                                $tot_wtg_ach += $fin_wt_ach_cent = $row['fin_wt_ach_cent'];
                                $tot_ach += $tat_ach_cent = $row['tat_ach_cent'];
                                $tot_wtg_ach += $tat_wt_ach_cent = $row['tat_wt_ach_cent'];

                                if ($tar_cat == 4) {
                                    $tot_ach = $tot_ach / 3;
                                    $tot_ach = round($tot_ach, 2);
                                }
                                $sl++;

                        ?>

                                <tr bgcolor="<?= $colcode ?>">
                                    <td><?= $sl ?></td>
                                    <td><?= $tar_no ?></td>
                                    <td><?= $tarcatname ?></td>
                                    <td><?= $fullname ?></td>
                                    <?php if ($tcat == 1 || $tcat == 4 || $tcat == '') { ?>
                                        <td><?= $qnty ?></td>
                                        <td><?= $ach_qty ?></td>
                                        <td><?= $phy_ach_cent ?></td>
                                        <td><?= $phy_wt_ach_cent ?></td>
                                    <?php }
                                    if ($tcat == 2 || $tcat == 4 || $tcat == '') { ?>
                                        <td><?= $amnt ?></td>
                                        <td><?= $ach_amnt ?></td>
                                        <td><?= $fin_ach_cent ?></td>
                                        <td><?= $fin_wt_ach_cent ?></td>
                                    <?php }
                                    if ($tcat == 3 || $tcat == 4 || $tcat == '') { ?>
                                        <td><?= $tat ?></td>
                                        <td><?php echo $ach_tat ?></td>
                                        <td><?= $tat_ach_cent ?></td>
                                        <td><?= $tat_wt_ach_cent ?></td>
                                    <?php } ?>

                                    <td class="colshow supervisor">
                                        <?php $de_supervisor = json_decode($supervisor);
                                        $lvl = 0;
                                        foreach ($de_supervisor as $value) {
                                            $lvl++; ?>
                                            L<?= $lvl ?> :
                                            <?= shownamefromidAlt($con, "fullname", "mstr_emp", "id=$value") ?><br>
                                        <?php }  ?>
                                    </td>

                                    <td class="colshow department" id=""><?= $dept_name ?></td>
                                    <td class="colshow created" id=""><?= $created ?></td>
                                    <td class="colshow updated" id=""><?= $updated ?></td>
                                    <td><?= $tot_ach ?></td>
                                    <td><strong><?= $tot_wtg_ach ?></strong></td>

                                </tr>
                            <?php
                            }
                        } else {
                            ?><tr>
                                <td colspan="<?= $colspn ?>" align="center"><strong style="color:red;">! Record not found</strong></td>
                            </tr><?php
                                }
                                    ?>
                    </tbody>


                </table>
            </div>
        </div>
    </div>
    </div>

<?php

    $html = ob_get_contents();
    ob_end_clean();
    $mpdf->WriteHTML($html);
    //$mpdf->Output('Target_list'.time().'.pdf','I'); 
    $mpdf->Output('Ach_list' . time() . '.pdf', 'i');
    exit();
}

// achivment  details table form hear 
// \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\ 
else if (isset($_POST['ach_dtls_action_pdf'])) {

    if (isset($_POST['ach_dtls_action_pdf'])) {
        $mpdf = $mpdf = new mPDF('c', '', 0, 'Arial', 5, 5, 8, 8, 5, 5, 'P');
        $mpdf->setFooter('{PAGENO}');
        ob_start();

        $target_id = $_POST['ach_dtls_action_pdf'];
        $result = mysqli_query($con, "SELECT a.*, b.id as targetdtlid, b.cat,b.work_head,b.descptn, b.amnt, b.tat,b.frequency,b.start_time,b.end_time, b.weight_cent,b.qnty, b.uom,c.fullname,c.designation,d.name as grade,e.name as center,f.name as state,g.position,h.name as category,i.name as func,j.name as vertical,k.name as bu,l.name as skill,m.name as zone,n.name as districtname,p.lname,q.dept_name,r.name as uomname,r.id as uomid, s.name as workheadname FROM target a LEFT JOIN target_dtls b ON a.id = b.tar_id LEFT JOIN mstr_emp c ON a.emp_id = c.id LEFT JOIN target_mstr_grade d ON a.grade_id=d.id LEFT JOIN target_mstr_center e ON a.cost_cent=e.id LEFT JOIN target_mstr_state f ON a.state=f.id LEFT JOIN target_mstr_category h ON a.cost_cat=h.id LEFT JOIN target_mstr_function i ON a.func=i.id LEFT JOIN target_mstr_businessunit k ON a.bu=k.id LEFT JOIN target_mstr_vertical j ON a.vert=j.id LEFT JOIN target_mstr_skill l ON a.skill=l.id LEFT JOIN target_mstr_zone m ON a.zone=m.id LEFT JOIN target_mstr_district n ON a.district=n.id LEFT JOIN hr_employee_service_register g ON ((g.ref_id=0 AND g.emp_name=a.emp_id) OR (g.ref_id!=0 AND c.mstr_ref_id = g.ref_id)) LEFT JOIN hr_location p ON p.id=g.location_id LEFT JOIN hr_department q ON q.id=g.department_id LEFT JOIN target_mstr_uom r ON r.id=b.uom LEFT JOIN target_mstr_work_type s ON s.id=b.work_head WHERE a.id =" . $target_id);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $tar_no = $row['tar_no'];
                $emp_name = $row['fullname'];
                $emp_type = $row['emp_type'];
                $tar_cat = $row['tar_cat'];
                $cat = $row['cat'];
                $targetdtls[$emp_type][$cat][] = $row;

                $office_name = $row['ofc_id'];
                $designation = $row['designation'];
                $position = $row['position'];
                $grade = $row['grade'];
                //$supervisor=$row['supervisor'];
                $supervisor = $row['supervisor'];
                $cost_category = $row['category'];
                $cost_cent = $row['center'];
                $function = $row['func'];
                $dept_name = $row['dept_name'];
                $vertical = $row['vertical'];
                $bu = $row['bu'];
                $skill = $row['skill'];
                $workshift = $row['wrk_sft'];
                $shift_st_time = $row['sft_st_time'];
                $shift_end_time = $row['sft_end_time'];
                $financial_res = $row['fin_resp'];
                $travel = $row['travel'];
                $current_loc = $row['current_loc'];
                $zone = $row['zone'];
                $state = $row['state'];
                $districtname = $row['districtname'];
                $weightage = $row['weight_cent'];
                $lname = $row['lname'];
            }

            $achres = mysqli_query($con, "SELECT * FROM target_achieved WHERE tar_id=$target_id");
            if ($achres->num_rows > 0) {
                while ($achrow = $achres->fetch_assoc()) {
                    $tar_dtls_id = $achrow['tar_dtls_id'];
                    $achvdtls[$tar_dtls_id][] = $achrow;
                }
                //echo"<pre>";print_r($achvdtls);echo"</pre>";
            }

            $tartotres = mysqli_query($con, "SELECT * FROM target_totals WHERE tar_id=$target_id");
            if ($tartotres->num_rows > 0) {
                while ($tartotrec = $tartotres->fetch_assoc()) {
                    $ach_qty = $tartotrec['ach_qty'];
                    $ach_tat = $tartotrec['ach_tat'];
                    $ach_amnt = $tartotrec['ach_amnt'];
                    $phy_ach_cent = $tartotrec['phy_ach_cent'];
                    $fin_ach_cent = $tartotrec['fin_ach_cent'];
                    $tat_ach_cent = $tartotrec['tat_ach_cent'];
                    $phy_wt_ach_cent = $tartotrec['phy_wt_ach_cent'];
                    $fin_wt_ach_cent = $tartotrec['fin_wt_ach_cent'];
                    $tat_wt_ach_cent = $tartotrec['tat_wt_ach_cent'];
                }
                //echo"<pre>";print_r($achvdtls);echo"</pre>";
            }
        }
    }
?>

    <style>
        .tablee {
            border-collapse: collapse;
            margin: auto;

        }

        .tablee table,
        td,
        th {
            border: 1px solid #ccc;

        }

        table {
            border-collapse: collapse;
            font-size: 12px;
        }

        table>tbody>tr>td {
            padding-top: 15px !important;
            padding-bottom: 15px !important;

        }

        h5 {
            margin: 8px 0px 8px 0px;
        }
    </style>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table width="100%">

                    <tr>
                        <td align="center" colspan="12">
                            <strong>Target Vs Achievements Details</strong>
                        </td>
                    </tr>

                    <tbody>
                        <tr>
                            <td colspan="4">
                                <label for="tarno"><b>Target No:-</b></label><?php echo $tar_no; ?><br>
                                <label for="empname"><b>Employee Name:-</b></label><?php echo $emp_name; ?><br>
                                <label for="office name"><b>Office Name:-</b></label>
                                <?php if ($office_name == 1) {
                                    echo 'Bhubneswar';
                                } else if ($office_name == 2) {
                                    echo 'Gurgaon';
                                } else {
                                    echo 'Berhampur';
                                } ?><br>
                                <label for="designation"><b>Designation:-</b></label><?php echo $designation; ?><br>


                            </td>
                            <td colspan="4">
                                <label for="position"><b>Position:-</b></label><?php echo $position; ?><br>
                                <label for="grade:"><b>Grade:-</b></label><?php echo $grade; ?><br>
                                <label for="Dept."><b>Department:-</b></label><?php echo $dept_name; ?><br>
                            </td>
                            <td colspan="4">
                                <label for="supervisior"><b>Supervisor:-</b></label><br>
                                <?php $de_supervisor = json_decode($supervisor);
                                $lvl = 0;
                                foreach ($de_supervisor as $value) {
                                    $lvl++; ?>
                                    L<?= $lvl ?> :
                                    <?= shownamefromidAlt($con, "fullname", "mstr_emp", "id=$value") ?><br>
                                <?php }  ?>

                            </td>
                        </tr>
                        <tr>
                            <td colspan="4">
                                <label for="cost_category"><b>Cost_Category:-</b></label><?php echo $cost_category; ?><br>
                                <label for="cost_center"><b>Cost_Center:-</b></label><?php echo $cost_cent; ?><br>
                                <label for="function"><b>Function:-</b></label><?php echo $function; ?><br>
                                <label for="vertical"><b>Vertical:-</b></label><?php echo $vertical; ?><br>
                                <label for="bu"><b>Business Unit:-</b></label><?php echo $bu; ?><br>

                            </td>
                            <td colspan="4">
                                <label for="skill"><b>Skill:-</b></label><?php echo $skill; ?><br>
                                <label for="work_shift"><b>Work_shift:-</b></label><?php if ($workshift == 1) {
                                                                                        echo 'Day';
                                                                                    } else if ($workshift == 2) {
                                                                                        echo 'Both';
                                                                                    } ?><br>
                                <label for="shift st time"><b>Shift st Time:-</b></label><?php echo $shift_st_time; ?><br>
                                <label for="Shift end Time"><b>Shift End Time:-</b></label><?php echo $shift_end_time; ?><br>
                                <label for="financial r"><b>Financial Responsibility:-</b></label><?php if ($financial_res == 1) {
                                                                                                        echo 'High';
                                                                                                    } else if ($financial_res == 2) {
                                                                                                        echo 'Mid';
                                                                                                    } else {
                                                                                                        echo 'Low';
                                                                                                    } ?>

                            </td>
                            <td colspan="4">
                                <label for="travel"><b>Travel:-</b></label><?php if ($travel == 1) {
                                                                                echo 'Static';
                                                                            } else {
                                                                                echo 'Travel';
                                                                            } ?><br>
                                <label for="current location"><b>Current Location:-</b></label><?php echo $lname; ?><br>
                                <label for="zone"><b>Zone:-</b></label><?php echo $zone; ?><br>
                                <label for="state"><b>State:-</b></label><?php echo $state; ?><br>
                                <label for="district"><b>District:-</b></label><?php echo $districtname; ?><br>
                            </td>
                        </tr>
                        <?php
                        foreach ($targetdtls as $emptype => $emptpdtls) {
                            if ($emptype == 1) $emptypename = "Office";
                            else if ($emptype == 2) $emptypename = "Site";
                            else if ($emptype == 3) $emptypename = "Factory";
                            foreach ($emptpdtls as $category => $catdtls) {
                                if ($category == 1) {
                                    $catname = "Physical";
                                    $qntname = "Quantity";
                                    $colspan = "4";
                                } else if ($category == 2) {
                                    $catname = "Financial";
                                    $qntname = "Amount";
                                    $colspan = "3";
                                } else if ($category == 3) {
                                    $catname = "TAT";
                                    $qntname = "Days";
                                    $colspan = "3";
                                } else if ($category == 4) {
                                    $catname = "All";
                                    $qntname = "";
                                    $colspan = "3";
                                }
                        ?>
                    </tbody>
                </table>

                <h5><strong><?= $catname . " Target for " . $emptypename . " Employee" ?></strong></h5>

                <table>
                    <tbody>
                        <!-- <tr>
                                    <td colspan="12" align="center"><strong><?= $catname . " Target for " . $emptypename . " Employee" ?></strong></td>
                                </tr> -->
                        <thead>
                            <tr>
                                <?php if ($category == 3) { ?><th width="120px">Work Head</th><?php } ?>
                                <th style="width:200px;">Target Desc.</th>
                                <th style="width:100px;">Target <?= $qntname ?></th>
                                <?php if ($category == 1 || $category == 3) { ?><th style="width:40px;">Uom</th><?php } ?>
                                <?php if ($category == 1 || $category == 2) { ?><th style="width:70px;">Frequency</th><?php } ?>
                                <th style="width:80px;">Start Date</th>
                                <?php if ($category == 1 || $category == 2) { ?><th style="width:80px;">End Date</th><?php } ?>
                                <th style="width:80px;">Weight %</th>
                                <th colspan="7">Achievement</th>
                            </tr>
                        </thead>
                        <?php
                                $manual_tot_achper = 0;
                                $manual_tot_wtper = 0;
                                $totqntyvalue = 0;
                                $totweight_cent = 0;
                                $tot_ageing = 0;
                                $count = 0;
                                $a = 0;
                                $tat_wt_ach_cent_a = 0;
                                foreach ($catdtls as $dtls) {
                                    //print_r($dtls);
                                    $tar_no = $dtls['tar_no'];
                                    $uomname = $dtls['uomname'];
                                    $uomid = $dtls['uomid'];
                                    $workheadname = $dtls['workheadname'];
                                    $targetdtlid = $dtls['targetdtlid'];
                                    $start_time = $dtls['start_time'];

                                    $tstime = $start_time;
                                    $start_time = date("d M Y, h:i a", strtotime($start_time));
                                    $end_time = $dtls['end_time'];
                                    $end_time = date("d M Y, h:i a", strtotime($end_time));

                                    $totweight_cent += $weight_cent = $dtls['weight_cent'];

                                    if ($category == 1) {
                                        $qntyvalue = $dtls['qnty'];
                                    } else if ($category == 2) {
                                        $qntyvalue = $dtls['amnt'];
                                    } else if ($category == 3) {
                                        $qntyvalue = $dtls['tat'];
                                    }
                                    $weight_cent = $dtls['weight_cent'];

                                    $totqntyvalue += $qntyvalue; ?>
                            <tr>
                                <?php if ($category == 3) { ?><td style="text-align:left;padding-left:8px"><?php echo $workheadname; ?></td><?php } ?>
                                <td style="text-align:left;padding-left:8px"><?php echo $dtls['descptn']; ?></td>
                                <td><?php echo $qntyvalue; ?></td>
                                <?php if ($category == 1 || $category == 3) { ?><td><?php echo $uomname; ?></td><?php } ?>
                                <?php if ($category == 1 || $category == 2) { ?><td><?php echo $dtls['frequency']; ?></td><?php } ?>
                                <td><?= $start_time ?></td>
                                <?php if ($category == 1 || $category == 2) { ?><td><?php echo $end_time; ?></td><?php } ?>
                                <td><?php echo $dtls['weight_cent']; ?></td>
                                <td colspan="7" width="10%">
                                    <table width="450px">
                                        <thead>
                                            <tr>
                                                <?php if ($category == 1 || $category == 2) { ?>
                                                    <th width="75px">Ach <?= $qntname ?></th>
                                                <?php }
                                                if ($category == 1) { ?><th width="50px">Uom</th><?php } ?>
                                                <th width="140px" colspan="<?php if ($category != 1) echo 2; ?>">Date</th>
                                                <th width="55px">Achieved %</th>
                                                <th width="55px">Wtg Achieved %</th>
                                                <?php if ($category == 3) { ?><th width="20px">Ageing in <?= $uomname ?></th><?php } ?>
                                                <th width="75px">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php

                                            $sumqntyamnt = 0;
                                            $sumqntyachper = 0;


                                            foreach ($achvdtls[$targetdtlid] as $achdtlls) {
                                                $ach_id = $achdtlls['id'];
                                                $date = $achdtlls['date'];
                                                $compltndt = $date;
                                                $status = $achdtlls['status'];
                                                $comment = $achdtlls['comment'];
                                                $datee = date("d M Y, h:i a", strtotime($date));
                                                if ($category == 1) {
                                                    $qntyamnt = $achdtlls['qnty'];
                                                    if ($status == 1) {
                                                        $sumqntyamnt += $qntyamnt;
                                                        $manual_tot_achper += $qntyamnt;
                                                        $manual_tot_wtper = $manual_tot_achper;
                                                    }
                                                } else if ($category == 2) {
                                                    $qntyamnt = $achdtlls['amnt'];
                                                    if ($status == 1) {
                                                        $sumqntyamnt += $qntyamnt;
                                                        $manual_tot_achper += $qntyamnt;
                                                        $manual_tot_wtper = $manual_tot_achper;
                                                    }
                                                } else if ($category == 3) {
                                                    //$qntyamnt=$achdtlls['tat'];


                                                    if ($status == 1) {
                                                        $count++;
                                                        $tqnty = $dtls['tat'];
                                                        $twc = $totweight_cent;
                                                        $uommid = $uomid;
                                                        if ($uommid == 14) {
                                                            $compltndt = date("Y-m-d H:i:s", strtotime($compltndt));
                                                            $diff = strtotime($compltndt) - strtotime($tstime);
                                                            $diffdays = ceil($diff / (60 * 60 * 24));
                                                            $tat_ach_cent_a = ($tqnty / $diffdays) * 100;
                                                            if ($diffdays <= $tqnty) {
                                                                $tat_wt_ach_cent_a = $twc;
                                                            } else if ($diffdays > $tqnty) {
                                                                $tat_wt_ach_cent_a = ($tqnty * $twc) / $diffdays;
                                                            }
                                                            $tat_ach_cent_a = round($tat_ach_cent_a, 2);
                                                            $tat_wt_ach_cent_a = round($tat_wt_ach_cent_a, 2);
                                                        } else if ($uommid == 15) {
                                                            $compltndt = date("Y-m-d H:i:s", strtotime($compltndt));
                                                            $diff = strtotime($compltndt) - strtotime($tstime);
                                                            $diffhours = ceil($diff / (60 * 60));
                                                            $tat_ach_cent_a = ($tqnty / $diffhours) * 100;
                                                            $tat_ach_cent_a = round($tat_ach_cent_a, 2);
                                                            if ($diffhours <= $tqnty) {
                                                                $tat_wt_ach_cent_a = $twc;
                                                            } else if ($diffhours > $tqnty) {
                                                                $tat_wt_ach_cent_a = ($tqnty * $twc) / $diffhours;
                                                                $tat_wt_ach_cent_a = round($tat_wt_ach_cent_a, 2);
                                                            }
                                                            $tat_ach_cent_a = round($tat_ach_cent_a, 2);
                                                            $tat_wt_ach_cent_a = round($tat_wt_ach_cent_a, 2);
                                                        } else if ($uommid == 16) {
                                                            $compltndt = date("Y-m-d H:i:s", strtotime($compltndt));
                                                            $diff = strtotime($compltndt) - strtotime($tstime);
                                                            $diffminutes = ceil($diff / 60);
                                                            $jsdata['diff'] = ($diffminutes);
                                                            $tat_ach_cent_a = ($tqnty / $diffminutes) * 100;
                                                            $tat_ach_cent_a = round($tat_ach_cent_a, 2);
                                                            if ($diffminutes <= $tqnty) {
                                                                $tat_wt_ach_cent_a = $twc;
                                                            } else if ($diffminutes > $tqnty) {
                                                                $tat_wt_ach_cent_a = ($tqnty * $twc) / $diffminutes;
                                                                $tat_wt_ach_cent_a = round($tat_wt_ach_cent_a, 2);
                                                            }
                                                            $tat_ach_cent_a = round($tat_ach_cent_a, 2);
                                                            $tat_wt_ach_cent_a = round($tat_wt_ach_cent_a, 2);
                                                        }

                                                        $a += $tat_ach_cent_a;
                                                    }


                                                    if ($uomid == 14) {
                                                        $diff = strtotime($date) - strtotime($start_time);
                                                        if ($status == 1) {
                                                            $diffdays = round($diff / (60 * 60 * 24));
                                                        } else {
                                                            $diffdays = 0.00;
                                                        }
                                                        $tot_ageing += $diffdays - $qntyvalue;
                                                    } else if ($uomid == 15) {
                                                        $diff = strtotime($date) - strtotime($start_time);
                                                        if ($status == 1) {
                                                            $diffdays = round($diff / (60 * 60));
                                                        } else {
                                                            $diffdays = 0.00;
                                                        }
                                                        $tot_ageing += $diffdays - $qntyvalue;
                                                    } else if ($uomid == 16) {
                                                        $diff = strtotime($date) - strtotime($start_time);
                                                        if ($status == 1) {
                                                            $diffdays = round($diff / (60));
                                                        } else {
                                                            $diffdays = 0.00;
                                                        }
                                                        $tot_ageing += $diffdays - $qntyvalue;
                                                    }

                                                    // $diff=strtotime($date)-strtotime($start_time);
                                                    // $diffdays=round($diff / (60 * 60 * 24));
                                                    // $ageing=$diffdays-$qntyvalue;
                                                    // $tot_ageing+=$ageing;
                                                    //echo"<br>qntyamnt=".$qntyvalue;
                                                    $ageing = $achdtlls['ageing'];
                                                    // echo "<script>alert(".$tot_ageing.")</script>";
                                                }
                                                $uom = $achdtlls['uom'];
                                                $ach_cent = $achdtlls['ach_cent'];
                                                $wt_ach_cent = $achdtlls['wt_ach_cent'];
                                            ?>
                                                <tr>
                                                    <?php if ($category == 1 || $category == 2) { ?><td align="right"><?= $qntyamnt ?></td><?php } ?>
                                                    <?php if ($category == 1) { ?><td align="center"><?= $uom ?></td><?php } ?>
                                                    <td colspan="<?php if ($category != 1) echo 2; ?>"><?= $datee ?></td>
                                                    <td align="right"><?= $ach_cent ?></td>
                                                    <td align="right"><?= $wt_ach_cent ?></td>
                                                    <?php if ($category == 3) { ?><td align="center"><?= $ageing ?></td><?php } ?>
                                                    <td align="center">

                                                        <?php if ($status == 0) { ?>Waiting
                                                        <?php } else if ($status == 1) { ?>Finally Approved
                                                        <?php } else if ($status == 2) { ?>Initially Approved
                                                        <?php } else if ($status == 3) { ?>Cancelled
                                                    <?php } ?>
                                                    </td>
                                                </tr>
                                                <?php if ($category == 3) {
                                                    if ($comment != '') { ?>
                                                        <tr>
                                                            <td colspan="7" style="text-align:justify;">
                                                                <?= $comment ?>
                                                            </td>
                                                        </tr>
                                                <?php }
                                                } ?>
                                            <?php } ?>

                                            <?php
                                            $sumqntyachper = round((($sumqntyamnt / $qntyvalue) * 100), 2);
                                            $sumqntywtachper = round((($sumqntyamnt / $qntyvalue) * $weight_cent), 2);
                                            if ($sumqntywtachper > $weight_cent) {
                                                $sumqntywtachper = $weight_cent;
                                            }

                                            ?>
                                            <?php if ($category != 3) { ?>
                                                <tr>
                                                    <td colspan="7">
                                                        <center><strong>Total</strong></center>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td align="right">
                                                        <strong><?= number_format((float)$sumqntyamnt, 2, '.', '') ?></strong>
                                                    </td>
                                                    <?php if ($category == 1) { ?> <td colspan=""></td>
                                                        <td></td><?php } ?>
                                                    <?php if ($category == 2) { ?> <td colspan="<?php if ($category == 2) echo 2; ?>"></td><?php } ?>
                                                    <td align="right">
                                                        <strong><?= $sumqntyachper ?></strong>
                                                    </td>
                                                    <td align="right">
                                                        <strong><?= $sumqntywtachper ?></strong>
                                                    </td>
                                                    <td></td>
                                                    <td></td>

                                                </tr>
                                            <?php } ?>

                                        </tbody>
                                    </table>
                                </td>
                            </tr><?php
                                } ?>
                        <tr>

                            <?php if ($category != 3) { ?>
                                <td colspan="<?php if ($category == 1) echo 2; ?>"><strong>Grand Total </strong></td>
                                <?php if ($category == 2) { ?><td><strong><?= number_format((float)$totqntyvalue, 2, '.', ''); ?></strong></td> <?php } ?>
                                <td colspan="<?= $colspan ?>"></td><?php } ?>

                            <?php if ($category == 3) { ?>
                                <td colspan="3"><strong>Grand Total </strong></td>
                                <!-- <td><?= $totqntyvalue ?></td> -->
                                <td colspan="2"></td>
                            <?php } ?>

                            <td><strong><?php echo  number_format((float)$totweight_cent, 2, '.', ''); ?></strong></td>
                            <?php
                                if ($category == 1) { ?>
                                <!-- <td width="70px"><?= $ach_qty ?></td> -->
                                <td width="10%">
                                    <table width="450px" height="100%">
                                        <tr>
                                            <td width="75px"></td>
                                            <td width="50px"></td>
                                            <td width="140px"></td>
                                            <td width="57px" align="right"><strong>
                                                    <?php // $phy_ach_cent 
                                                    $manual_tot_achper = $manual_tot_achper / $totqntyvalue * 100;
                                                    echo number_format((float)$manual_tot_achper, 2, '.', '');
                                                    ?>
                                                </strong>
                                            </td>
                                            <td width="57px" align="right"><strong>
                                                    <?php //$phy_wt_ach_cent 
                                                    $manual_tot_wtper = $manual_tot_wtper / $totqntyvalue * $totweight_cent;
                                                    if ($manual_tot_wtper > $totweight_cent) {
                                                        $manual_tot_wtper = $totweight_cent;
                                                    }
                                                    echo number_format((float)$manual_tot_wtper, 2, '.', '');
                                                    ?>
                                                </strong>
                                            </td>
                                            <td width="75px"></td>

                                        </tr>
                                    </table>
                                </td>
                            <?php } else if ($category == 2) { ?>

                                <td>
                                    <table class="dkd" width="450px" height="100px">
                                        <tr>
                                            <td width="75px" align="right"><strong><?= number_format((float)$manual_tot_achper, 2); ?></strong></td>
                                            <!-- <td width="50px"></td> -->
                                            <td width="140px"></td>
                                            <td width="57px" align="right"><strong><?php // $fin_ach_cent 
                                                                                    $manual_tot_achper = $manual_tot_achper / $totqntyvalue * 100;
                                                                                    echo number_format((float)$manual_tot_achper, 2, '.', '');
                                                                                    ?>
                                                </strong>
                                            </td>
                                            <td width="57px" height="27px" align="right"><strong><?php // $fin_wt_ach_cent 
                                                                                                    $manual_tot_wtper = $manual_tot_wtper / $totqntyvalue * $totweight_cent;
                                                                                                    if ($manual_tot_wtper > $totweight_cent) {
                                                                                                        $manual_tot_wtper = $totweight_cent;
                                                                                                    }
                                                                                                    echo number_format((float)$manual_tot_wtper, 2, '.', '');
                                                                                                    ?>
                                                </strong>
                                            </td>
                                            <td width="75px"></td>

                                        </tr>
                                    </table>
                                </td>
                            <?php } else if ($category == 3) {
                            ?>
                                <td>
                                    <table width="450px">
                                        <tr>
                                            <td width="140px"></td>
                                            <td width="56px" align="right"><strong><?= $a / $count ?></strong></td>
                                            <td width="56px" align="right"><strong><?php if ($tat_wt_ach_cent_a > $totweight_cent) echo $totweight_cent;
                                                                                    else {
                                                                                        echo $tat_wt_ach_cent_a;
                                                                                    }  ?></strong></td>
                                            <td width="43px"></td>
                                            <td width="75px"></td>
                                        </tr>
                                    </table>
                                </td>
                            <?php } ?>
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






<?php

    $html = ob_get_contents();
    ob_end_clean();
    $mpdf->WriteHTML($html);
    //$mpdf->Output('Target_list'.time().'.pdf','I'); 
    $mpdf->Output('Ach_dtls_list' . time() . '.pdf', 'i');
    exit();
}
?>