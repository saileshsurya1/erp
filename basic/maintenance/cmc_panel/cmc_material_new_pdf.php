<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once("../../mpdf/mpdf/mpdf.php");

// Set UTF-8 character encoding for the MySQL connection
mysqli_set_charset($con, "utf8mb4");

// Initialize mPDF
$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: 600;">
        <h2 colspan="16" align="center">CMC Material User List</h2>
    </div>
');
$mpdf->setFooter('{PAGENO}');

$action = $_REQUEST['action'];
if ($action == "all_list_dtls") {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $orgn = $_REQUEST['orgn'];
    $prj_id = $_REQUEST['p_id'];
    $subprj_id = $_REQUEST['sub_id'];
    $material_name = $_REQUEST['material_name'];
    $created_id = $_REQUEST['created_id'];
    $uom = $_REQUEST['uom'];
    $hsncode = $_REQUEST['hsncode'];
    $from_dt = $_REQUEST['from_dt'];
    $to_dt = $_REQUEST['to_dt'];
    $searchall = trim($_REQUEST['searchall']);

    $wherecon = "";

    if ($orgn != "") {
        $wherecon .= "AND o.organisation='$orgn' ";
    } else if ($prj_id != "") {
        $wherecon .= "AND x.project_id='$prj_id' ";
    } else if ($subprj_id != "") {
        $wherecon .= "AND x.subproject_id='$subprj_id' ";
    } else if ($material_name != "") {
        $wherecon .= "AND x.material='$material_name' ";
    } else if ($created_id != "") {
        $wherecon .= "AND x.created_by='$created_id' ";
    } else if ($uom != "") {
        $wherecon .= "AND y.uom='$uom' ";
    } else if ($hsncode != "") {
        $wherecon .= "AND y.hsn_code='$hsncode' ";
    }

    if ($from_dt != '' && $to_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $wherecon .= " AND Date(x.`created_on`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
    }

    if ($searchall != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;
        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $searchall);
            if ($date !== false) {
                $searchall1 = $date->format('Y-m-d');
                $wherecon .= " AND Date(x.`created_on`) = '" . $searchall1 . "'";
                $is_date = true;
                break;
            }
        }

        if (!$is_date) {
            $wherecon .= " AND (
                o.organisation LIKE '%$searchall%' OR
                p.pname LIKE '%$searchall%' OR 
                sp.spname LIKE '%$searchall%' OR 
                y.material_name LIKE '%$searchall%' OR
                y.uom LIKE '%$searchall%' OR
                y.hsn_code LIKE '%$searchall%' OR
                m.fullname LIKE '%$searchall%' OR
                x.created_on LIKE '%$searchall%'
            )";
        }
    }

    ?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr>
                            <th class="text-center">Sl.no</th>
                            <th class="text-center">Organisation Name</th>
                            <th class="text-center">Project Name</th>
                            <th class="text-center">Sub Project Name</th>
                            <th class="text-center">Material Name</th>
                            <th class="text-center">UOM</th>
                            <th class="text-center">HSN Code</th>
                            <th class="text-center">Created By</th>
                            <th class="text-center">Created On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $test = "SELECT x.*, x.id as main_id, x.created_on as createon,
                            p.pname, sp.spname, y.*, m.fullname, o.organisation
                            FROM `main_material_add` x
                            LEFT JOIN `prj_project` p ON x.project_id = p.`id`
                            LEFT JOIN `prj_subproject` sp ON x.subproject_id = sp.`id`
                            LEFT JOIN `prj_material` y ON x.material = y.`id`
                            LEFT JOIN `mstr_emp` m ON x.`created_by` = m.`id`
                            LEFT JOIN `prj_organisation` o ON p.ptype_org = o.id
                            WHERE y.`status` = '1' $wherecon GROUP BY x.id DESC";

                        $result = mysqli_query($con, $test);
                        if (!$result) {
                            die('SQL Error: ' . mysqli_error($con));
                        }

                        $i = 1;
                        if (mysqli_num_rows($result) > 0) {
                            while ($fetchp = mysqli_fetch_object($result)) {
                                $main_id = htmlspecialchars($fetchp->main_id, ENT_QUOTES, 'UTF-8');
                                $orgn = htmlspecialchars($fetchp->organisation, ENT_QUOTES, 'UTF-8');
                                $prj_nm = htmlspecialchars($fetchp->pname, ENT_QUOTES, 'UTF-8');
                                $subprj_nm = htmlspecialchars($fetchp->spname, ENT_QUOTES, 'UTF-8');
                                $material_name = htmlspecialchars($fetchp->material_name, ENT_QUOTES, 'UTF-8');
                                $uom = htmlspecialchars($fetchp->uom, ENT_QUOTES, 'UTF-8');
                                $hsn_code = htmlspecialchars($fetchp->hsn_code, ENT_QUOTES, 'UTF-8');
                                $created_by = (!empty($fetchp->created_by) && $fetchp->created_by != 0) 
                                      ? $fetchp->fullname 
                                      : 'NA';
                                 
                                   $created_on = (!empty($fetchp->createon) && $fetchp->createon !== '0000-00-00 00:00:00') 
                                      ? date('d-m-Y H:i:s', strtotime($fetchp->createon)) 
                                      : 'NA';
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $orgn; ?></td>
                                    <td><?php echo $prj_nm; ?></td>
                                    <td><?php echo $subprj_nm; ?></td>
                                    <td><?php echo $material_name; ?></td>
                                    <td><?php echo $uom; ?></td>
                                    <td><?php echo $hsn_code; ?></td>
                                    <td><?php echo $created_by; ?></td>
                                    <td><?php echo $created_on; ?></td>
                                </tr>
                                <?php
                                $i++;
                            }
                        } else {
                            echo '<tr><td colspan="9"><center>No Record Found</center></td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php

    $content = ob_get_contents();
    ob_end_clean();

    // Add custom CSS for styling
    $customCss = '
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }
        .table td, .table th {
            font-size: 11px;
        }
    ';
    $mpdf->WriteHTML($customCss, 1);
    $mpdf->WriteHTML($content, 2);

    // Output PDF
    $mpdf->Output('cmc_material_list_' . date('dmYHis') . '.pdf', 'D');
}
?>
