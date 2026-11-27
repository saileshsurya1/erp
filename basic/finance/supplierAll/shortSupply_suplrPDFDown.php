<?php
ob_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');

if (session_id() == "") {
    session_start();
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$query = isset($_GET['query']) ?  urldecode($_GET['query']) : '';
$pageName = isset($_GET['pageNam']) ? mysqli_real_escape_string($con, $_GET['pageNam']) : '';

function shownamefromidAlt($con, $fieldname, $table, $where)
{
    $qry = "SELECT $fieldname FROM $table WHERE $where ";
    $result = $con->query($qry);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $fieldname = $row[$fieldname];
        }
        return $fieldname;
    }
}

if (empty($query) || empty($pageName)) {
    die("Invalid input.");
}

$statement = mysqli_query($con, $query);
if (!$statement) {
    die("Error in query: " . mysqli_error($con));
}
$total_data = mysqli_num_rows($statement);

$mpdf = new mPDF('c', 'A4-L', 9, 'Arial', 8, 8, 12, 12, 3, 3, 'L');
header('Content-Type: text/html; charset=utf-8');
$mpdf->SetHTMLHeader('<h2 align="center">Short Supply Supplier Invoice List</h2>');
$mpdf->setFooter('{PAGENO}');
$mpdf->SetWatermarkImage("123.jpg");
$mpdf->showWatermarkImage = true;
$mpdf->watermarkImageAlpha = 0.1;
$mpdf->watermarkImgBehind = true;
$mpdf->watermarkImageSize = 28;
ob_start();

$url = "finance/supplierAll/Short_supply_supplier_entrylist.php";
$menuid = getMenuById($con, $url);
$SiteDateFrmt = getdateformat($con);
?>
<style>
    /* Updated CSS without variables */
    .rchkstyles {
        background-color: #ffbe93;
        color: #a74402;
        width: 100%;
        vertical-align: middle;
    }

    .penstyles {
        background-color: #fbb10f3d;
        color: #cf8e09;
        width: 100%;
        vertical-align: middle;
    }

    .initialstyle {
        background-color: #e7e7ff;
        color: #696cff;
        width: 100%;
    }

    .canstyle {
        background-color: #f5c0cd;
        color: #ed063ed6;
        width: 100%;
        vertical-align: middle;
    }

    .appstyle {
        background-color: #4ee1043d;
        color: #419f0f;
        width: 100%;
        vertical-align: middle;
    }

    .hldstyles {
        background-color: #a09a1a9c;
        color: #5b6118;
        width: 100%;
        vertical-align: middle;
    }

    .notststyles {
        background-color: #0f91fb3d;
        color: #053967;
        width: 100%;
        vertical-align: middle;
    }

    /* stsdetails style */
    .rchksdatasts {
        font-weight: bold;
        color: #a74402;
        vertical-align: middle;
    }

    .pensdatasts {
        color: #cf8e09;
        font-weight: bold;
        vertical-align: middle;
    }

    .initialdatasts {
        font-weight: bold;
        color: #696cff;
        vertical-align: middle;
    }

    .candatasts {
        font-weight: bold;
        color: #ed063ed6;
        vertical-align: middle;
    }

    .appdatasts {
        font-weight: bold;
        color: #419f0f;
        vertical-align: middle;
    }

    .hldsdatasts {
        font-weight: bold;
        color: #82530d;
        vertical-align: middle;
    }

    .notsdatasts {
        font-weight: bold;
        color: #053967;
        vertical-align: middle;
    }

    table {
        width: 100%;
    }

    th,
    td {
        border: 1px solid black;
        padding: 8px;
        text-align: center;
    }

    th {
        background-color: #f9f9f9;
        /* Light background for header */
    }

    h2 {
        color: darkred;
    }


    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
        border: 1px solid black;
        padding: 8px;
        text-align: center;
    }

    th {
        background-color: #b0ccc9ff;
    }
</style>

<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <table border="1" cellspacing="0" cellpadding="5">
                <thead>
                    <tr>
                        <th>S/N</th>
                        <!--<th>SMRN No.</th>-->
                        <th>Invoice No.</th>
                        <th>PO No.</th>
                        <th>Invoice Date</th>
                        <th>Dispatch Date</th>
                        <th>Supplier Name</th>
                        <th>Organisation Name</th>
                        <th>Project Name</th>
                        <th>Sub-Project Name</th>
                        <th>Created By</th>
                        <th>Created On</th>
                        <th>Status</th>
                        <th>Status Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($pageName == 'Alldata' && $total_data > 0) {
                        $i = 1;
                        while ($fetchp = mysqli_fetch_object($statement)) {
                            $parentTableId = $fetchp->id;
                            $smrnId = $fetchp->smrn_id;
                            $created_by = $fetchp->created_by;
                            $created_on = date('d-m-Y H:i:s', strtotime($fetchp->created_dt));
                            $invc_dte = date($SiteDateFrmt, strtotime($fetchp->challan_dt));
                            $dispatch_date = date($SiteDateFrmt, strtotime($fetchp->smrn_dt));
                            $inv_no = $fetchp->invNo;

                            $stageNo = $fetchp->stageNo;
                            $status = $fetchp->status;
                            $deptid = getdeptid($con, $created_by);
                            $org_name_id = $fetchp->org_id;
                            $po_no = $fetchp->po_no;

                            $orgName = $fetchp->organisation;
                            $pname = $fetchp->pname;
                            $spname = $fetchp->spname;
                            $supplier_name = $fetchp->supplier_name;
                            $created_byNm = $fetchp->fullname;

                            if ($status == 0 || $status == 2) {
                                $stsdetails = payliststatuswith($con, $menuid, $stageNo, $status, $fetchp->prj_id, $fetchp->sprj_id, $deptid, '', $created_by, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', 'created_by', 'status', 'id', $parentTableId, 'stageNo', $org_name_id);
                            } else {
                                $stsdetails = statuswithother($con, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', $parentTableId, $status, 'created_by', 'status');
                            }

                            $stname = getstatus($con, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', $parentTableId, 'remark', 'status');
                            if ($stname == 'Not Available' && $status == 0) $stname = 'Pending';

                            echo "
                            <tr>
                                <td>{$i}</td>
                                <td>{$smrnId}</td>
                                <td>{$inv_no}</td>
                                <td>{$po_no}</td>
                                <td>{$invc_dte}</td>
                                <td>{$dispatch_date}</td>
                                <td>{$supplier_name}</td>
                                <td>{$orgName}</td>
                                <td>{$pname}</td>
                                <td>{$spname}</td>
                                <td>{$created_byNm}</td>
                                <td>{$created_on}</td>
                                <td>{$stname}</td>
                                <td>{$stsdetails}</td>
                            </tr>";
                            $i++;
                        }
                    } else if ($pageName == 'shrmns' && $total_data > 0) {
                        $i = 1;
                        while ($fetchp = mysqli_fetch_object($statement)) {
                            $smrnId = $fetchp->smrnId;
                            $inv_no = $fetchp->inv_no;
                            $invc_dte = date($SiteDateFrmt, strtotime($fetchp->invc_dte));
                            $dispatch_date = date($SiteDateFrmt, strtotime($fetchp->dispatch_date));
                            $supplier_name = $fetchp->supplier_name;
                            $orgName = $fetchp->orgName;
                            $pname = $fetchp->projectName;
                            $spname = $fetchp->subProjectName;
                            $created_byNm = $fetchp->createdByName;
                            $created_on = date($SiteDateFrmt, strtotime($fetchp->created_on));
                            $po_no = $fetchp->po_no;

                            echo "
                            <tr>
                                <td>{$i}</td>
                                <td>{$inv_no}</td>
                                <td>{$po_no}</td>
                                <td>{$invc_dte}</td>
                                <td>{$dispatch_date}</td>
                                <td>{$supplier_name}</td>
                                <td>{$orgName}</td>
                                <td>{$pname}</td>
                                <td>{$spname}</td>
                                <td>{$created_byNm}</td>
                                <td>{$created_on}</td>
                                <td>Not Generated</td>
                                <td>--</td>
                            </tr>";
                            $i++;
                        }
                    } else if ($pageName == 'appvpending' && $total_data > 0) {
                        $i = 1;
                        while ($fetchp = mysqli_fetch_object($statement)) {
                            $parentTableId = $fetchp->id;
                            $smrnId = $fetchp->smrn_id;
                            $inv_no = $fetchp->invNo;
                            $invc_dte = date($SiteDateFrmt, strtotime($fetchp->challan_dt));
                            $dispatch_date = date($SiteDateFrmt, strtotime($fetchp->smrn_dt));
                            $supplier_name = $fetchp->supplier_name;
                            $orgName = $fetchp->organisation;
                            $pname = $fetchp->pname;
                            $spname = $fetchp->spname;
                            $created_byNm = $fetchp->fullname;
                            $created_on = date('d-m-Y H:i:s', strtotime($fetchp->created_dt));
                            $suplr_inv_id = $fetchp->suplr_inv_id;
                            $po_no = $fetchp->po_no;

                            $parentMRNid = shownamefromidAlt($con,'mrnid', 'fin_inv_proc_supplier', "id='$suplr_inv_id'");
                            $created_by = $fetchp->created_by;
                            $org_name_id = $fetchp->org_id;
                            $prj_id = $fetchp->prj_id;
                            $sprj_id = $fetchp->sprj_id;
                            $stageNo = $fetchp->stageNo;
                            $status = $fetchp->status;

                            $deptid = getdeptid($con, $created_by);
                            $action_button_show = checkbutton($con, $menuid, $stageNo, $status, $prj_id, $sprj_id, $deptid, '', 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', $parentTableId, 'created_by', 'status', $created_by, 'stageNo', $org_name_id);
                            $empdtls = explode(',', $action_button_show);

                            if (in_array($sessionid, $empdtls)) {
                                if ($status == 0 || $status == 2) {
                                    $stsdetails = payliststatuswith($con, $menuid, $stageNo, $status, $prj_id, $sprj_id, $deptid, '', $created_by, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', 'created_by', 'status', 'id', $parentTableId, 'stageNo', $org_name_id);
                                } else {
                                    $stsdetails = statuswithother($con, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', $parentTableId, $status, 'created_by', 'status');
                                }

                                $stname = getstatus($con, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', $parentTableId, 'remark', 'status');
                                if ($stname == 'Not Available' && $status == 0) $stname = 'Pending';

                                echo "
                                    <tr>
                                        <td>{$i}</td>
                                        <td>{$inv_no}</td>
                                        <td>{$po_no}</td>
                                        <td>{$invc_dte}</td>
                                        <td>{$dispatch_date}</td>
                                        <td>{$supplier_name}</td>
                                        <td>{$orgName}</td>
                                        <td>{$pname}</td>
                                        <td>{$spname}</td>
                                        <td>{$created_byNm}</td>
                                        <td>{$created_on}</td>
                                        <td>{$stname}</td>
                                        <td>{$stsdetails}</td>
                                    </tr>";
                                $i++;
                            }
                        }
                        if ($i == 1) {
                            echo "<tr><td colspan='13' align='center'>Currently there is no No Pending record Present for approval. .</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='13' align='center'>No data found. Please try again.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$html = ob_get_clean();
$mpdf->WriteHTML($html);
$mpdf->Output($pageName . '.pdf', 'D');
exit();
?>