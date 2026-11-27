<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once("../../mpdf/mpdf/mpdf.php");

$query = $_GET['query'];
$subgrptyp_type = $_REQUEST['subgrptyp_type'];
$sessionid = $_SESSION['ERP_SESS_ID'];

$mpdf = new mPDF(
    'c',    // mode - default ''
    '',    // format - A4, for example, default ''
    9,     // font size - default 0
    'Calibri',    // default font family
    15,    // margin_left
    15,    // margin right
    16,    // margin top
    16,    // margin bottom
    9,     // margin header
    9,     // margin footer
    'P'    // L - landscape, P - portrait
);

$mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="12" align="center"> Sub Type List Details</h2>
        </div>');
$mpdf->SetHTMLFooter('
        <div style="text-align: center;">
            Page {PAGENO} of {nbpg}
        </div>');
$statusMapping = array(
    '1' => 'Approve',
    '0' => 'Request Raise',
    '2' => 'Pending',
    '3' => 'Recheck',
    '6' => 'Reject',
    '4' => 'Hold'
);


?>
<style>
    .mt-1 {
        margin-top: 5px !important;
    }

    table {
        border-collapse: collapse;
    }

    table,
    td,
    th {
        border: 1px solid black;
    }

    td,
    th {
        padding: 5px;
    }

    .status-0 {
        color: #fc9003;
    }

    .status-1 {
        color: ##19A519;
    }

    .status-2 {
        color: #960000;
    }

    .status-3 {
        color: #fc6b03;
    }

    .status-4 {
        color: #0394fc;
    }

    .status-6 {
        color: #fc0303;
    }
</style>
<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <table class="table table-bordered" style="width:100%" ;>
                <thead>
                    <tr class="bg-dark">
                        <th class="text-center">SL No.</th>
                        <th class="text-center">Reference No.</th>
                        <th class="text-center">Sub Type</th>
                        <th class="text-center">Groupping Name</th>
                        <th class="text-center">Indivisual/Link With Master Table</th>
                        <th class="text-center">Created On</th>
                        <th class="text-center">Created By</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Approval Status Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($con, $query);
                    $total_results = mysqli_num_rows($result);
                    if ($total_results == 0) {
                        $Error_message = "NO RECORDS FOUND.";
                    }
                    $i = 1;
                    while ($fetch = mysqli_fetch_object($result)) {
                        $statusText = isset($statusMapping[$fetch->status]) ? $statusMapping[$fetch->status] : 'Unknown';
                        $statusClass = 'status-' . $fetch->status;

                        $url = "finance/grouping/mngsubtype.php";
                        $menuid = getMenuById($con, $url);
                        $fetch->subtypenm;
                        $stat = $fetch->status;
                        $stage_no = $fetch->stage_no;
                        $dt = $fetch->created_on;
                        $datefomat = getdateformat($con); //D-M-Y
                        $dts = date($datefomat, strtotime($dt));
                        $table = "fin_grouping_subtype_hstry_dtls";
                        $fieldname = "parent_id";
                        $refcolmn = "approve_status";
                        $empid = $fetch->created_by;
                        $deptid = getdeptid($con, $empid);
                        $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                        if ($stat == 0) {
                            $status = 'Request Raised';
                            $color = 'color:orange';
                        } else {
                            $getfield = "remark";
                            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                            $color = 'color:green';
                        }
                        if ($stat == 0 || $stat == 2) {
                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                            $color1 = 'color:Red';
                        } else {
                            $data = statuswithother($con, 'fin_grouping_subtype_hstry_dtls', 'parent_id', $fetch->id, $stat, 'created_by');
                            $color1 = 'color:Green';
                        }
                        $approver_values = explode(',', $employeeid);

                        $undgr = $fetch->undergrp;
                        $typnmid = $fetch->grptypnm;
                        $grouppingTypeName = '';

                        if ($undgr == "Head") {
                            $hdqr = mysqli_query($con, "SELECT `id`, `headnm` FROM `fin_grouping_head` WHERE `id`='$typnmid'");
                            if ($hdqr && mysqli_num_rows($hdqr) > 0) {
                                $fchhd = mysqli_fetch_object($hdqr);
                                $grouppingTypeName = $fchhd->headnm . " ($undgr)";
                            }
                        } elseif ($undgr == "Group") {
                            $grpqr = mysqli_query($con, "SELECT x.id, x.groupnm, y.headnm FROM `fin_grouping_group` x INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` WHERE x.`id`='$typnmid'");
                            if ($grpqr && mysqli_num_rows($grpqr) > 0) {
                                $fchgrp = mysqli_fetch_object($grpqr);
                                $grouppingTypeName = $fchgrp->groupnm . " ($undgr)<br/>&#10149; " . $fchgrp->headnm . " (Head)";
                            }
                        } elseif ($undgr == "Sub Group") {
                            $sbgrqr = mysqli_query($con, "SELECT x.id, x.subgrpnm, g.groupnm, y.headnm FROM `fin_grouping_subgroup` x INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` WHERE x.`id`='$typnmid'");
                            if ($sbgrqr && mysqli_num_rows($sbgrqr) > 0) {
                                $fchsbgrp = mysqli_fetch_object($sbgrqr);
                                $grouppingTypeName = $fchsbgrp->subgrpnm . " ($undgr) <br/>&#10149; " . $fchsbgrp->groupnm . " (Group) <br/>&nbsp; &#10149; " . $fchsbgrp->headnm . " (Head)";
                            }
                        } elseif ($undgr == "Type") {
                            $typqr = mysqli_query($con, "SELECT x.id, x.typenm, y.headnm, g.groupnm, s.subgrpnm FROM `fin_grouping_type` x INNER JOIN `fin_grouping_head` y ON x.`headid` = y.`id` INNER JOIN `fin_grouping_group` g ON x.`groupid` = g.`id` INNER JOIN `fin_grouping_subgroup` s ON x.`subgrpid` = s.`id` WHERE x.`id`='$typnmid'");
                            if ($typqr && mysqli_num_rows($typqr) > 0) {
                                $fchtyp = mysqli_fetch_object($typqr);
                                $grouppingTypeName = $fchtyp->typenm . " ($undgr) <br/>&#10149; " . $fchtyp->subgrpnm . " (Sub Group) <br/>&nbsp; &#10149; " . $fchtyp->groupnm . " (Group) <br/>&nbsp;&nbsp;&nbsp; &#10149; " . $fchtyp->headnm . " (Head)";
                            }
                        }

                        $tblnm = $fetch->lnkwith;
                        $mstr_tbl_id = $fetch->mstr_tbl_id;
                        $linkWithMasterTable = '';
                        if ($tblnm != '') {
                            if ($tblnm != 'Indivisual') {
                                $prpsqr = mysqli_query($con, "SELECT `purpose_for` FROM `all_master_tables` WHERE `id`='$mstr_tbl_id'");
                                if ($prpsqr && mysqli_num_rows($prpsqr) > 0) {
                                    $fthprps = mysqli_fetch_object($prpsqr);
                                    $linkWithMasterTable = $fthprps->purpose_for;
                                }
                            } else {
                                $linkWithMasterTable = $tblnm;
                            }
                        }
                    ?>
                        <?php
                        $statusText = isset($statusMapping[$fetch->status]) ? $statusMapping[$fetch->status] : 'Unknown';
                        $statusClass = 'status-' . $fetch->status;
                        if ($subgrptyp_type == 'hold') {
                        ?>
                            <tr>
                                <td class="text-center"><?php echo $i; ?></td>
                                <td class="text-center">ERPSUB_<?php echo $fetch->id; ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->subtypenm) ? $fetch->subtypenm : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($grouppingTypeName) ? $grouppingTypeName : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($linkWithMasterTable) ? $linkWithMasterTable : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                                <td class="text-center <?php echo $statusClass; ?>"><?php echo $statusText; ?></td>
                                <td class="text-center">
                                    <font color="<?php echo $color1; ?>"><?php echo (!empty($data) ? $data : 'Not Available'); ?></font>
                                </td>
                            </tr>
                        <?php
                        } else if ($subgrptyp_type == 'approve') {
                        ?>
                            <tr>
                                <td class="text-center"><?php echo $i; ?></td>
                                <td class="text-center">ERPSUB_<?php echo $fetch->id; ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->subtypenm) ? $fetch->subtypenm : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($grouppingTypeName) ? $grouppingTypeName : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($linkWithMasterTable) ? $linkWithMasterTable : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                                <td class="text-center <?php echo $statusClass; ?>"><?php echo $statusText; ?></td>
                                <td class="text-center">
                                    <font color="<?php echo $color1; ?>"><?php echo (!empty($data) ? $data : 'Not Available'); ?></font>
                                </td>
                            </tr>
                        <?php
                        } else if ($subgrptyp_type == 'reject') {
                        ?>
                            <tr>
                                <td class="text-center"><?php echo $i; ?></td>
                                <td class="text-center">ERPSUB_<?php echo $fetch->id; ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->subtypenm) ? $fetch->subtypenm : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($grouppingTypeName) ? $grouppingTypeName : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($linkWithMasterTable) ? $linkWithMasterTable : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                                <td class="text-center <?php echo $statusClass; ?>"><?php echo $statusText; ?></td>
                                <td class="text-center">
                                    <font color="<?php echo $color1; ?>"><?php echo (!empty($data) ? $data : 'Not Available'); ?></font>
                                </td>
                            </tr>
                        <?php
                        } else if ($subgrptyp_type == 'recheck') {
                        ?>
                            <tr>
                                <td class="text-center"><?php echo $i; ?></td>
                                <td class="text-center">ERPSUB_<?php echo $fetch->id; ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->subtypenm) ? $fetch->subtypenm : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($grouppingTypeName) ? $grouppingTypeName : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($linkWithMasterTable) ? $linkWithMasterTable : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                                <td class="text-center <?php echo $statusClass; ?>"><?php echo $statusText; ?></td>
                                <td class="text-center">
                                    <font color="<?php echo $color1; ?>"><?php echo (!empty($data) ? $data : 'Not Available'); ?></font>
                                </td>
                            </tr>
                        <?php
                        } else if (in_array($sessionid, $approver_values)) {
                        ?>
                            <tr>
                                <td class="text-center"><?php echo $i; ?></td>
                                <td class="text-center">ERPSUB_<?php echo $fetch->id; ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->subtypenm) ? $fetch->subtypenm : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($grouppingTypeName) ? $grouppingTypeName : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($linkWithMasterTable) ? $linkWithMasterTable : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                                <td class="text-center <?php echo $statusClass; ?>"><?php echo $statusText; ?></td>
                                <td class="text-center">
                                    <font color="<?php echo $color1; ?>"><?php echo (!empty($data) ? $data : 'Not Available'); ?></font>
                                </td>
                            </tr>
                        <?php
                        } else {
                        ?>
                            <tr>
                                <td class="text-center"><?php echo $i; ?></td>
                                <td class="text-center">ERPSUB_<?php echo $fetch->id; ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->subtypenm) ? $fetch->subtypenm : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($grouppingTypeName) ? $grouppingTypeName : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($linkWithMasterTable) ? $linkWithMasterTable : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                                <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                                <td class="text-center <?php echo $statusClass; ?>"><?php echo $statusText; ?></td>
                                <td class="text-center">
                                    <font color="<?php echo $color1; ?>"><?php echo (!empty($data) ? $data : 'Not Available'); ?></font>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    <?php
                        $i++;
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
//$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$mpdf->WriteHTML($html);
$mpdf->Output('Manage subtype.pdf', 'D');
//exit();   
?>