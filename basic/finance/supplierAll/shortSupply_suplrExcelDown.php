<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');

header("Content-type: text/csv");
header("Content-Disposition: attachment; filename=smrn_invoice_list.csv");
header("Pragma: no-cache");
header("Expires: 0");

$output = fopen("php://output", "w");

$sessionid = $_SESSION['ERP_SESS_ID'];
if (session_id() == "") {
    session_start();
}

$query = $_POST['query'];  // Ensure this is sanitized in production!
$SiteDateFrmt = 'd-m-Y';   // Set your default date format
$url = "finance/supplierAll/Short_supply_supplier_entrylist.php";
$menuid = getMenuById($con, $url);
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

$query = $_POST['query'];
$limit = $_POST['limit'];
$pageName = $_POST['pageNam'];
$caltype = $_POST['caltype'];

$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
if ($caltype == '99') {
    if ($pageName == 'Alldata') {
        if ($total_data > 0) {
            fputcsv($output, ['S/N',  'Invoice No.','PO No.', 'Invoice Date.', 'Dispatch Date.', 'Supplier Name', 'Organisation Name', 'Project Name', 'Sub-Project Name', 'Created By', 'Created On', 'Status', 'Status Details']);
            $i = 1;
            while ($fetchp = mysqli_fetch_object($statement)) {
                $parentTableId = $fetchp->id;
                $smrnId = $fetchp->smrn_id;
                $created_by = $fetchp->created_by;
                $created_on = $fetchp->created_dt;
                $invc_dte = $fetchp->challan_dt;
                $dispatch_date = $fetchp->smrn_dt;
                $suplr_inv_id = $fetchp->suplr_inv_id;
                $parentMRNid = shownamefromidAlt($con, 'mrnid', 'fin_inv_proc_supplier', "id='$suplr_inv_id'");
                $inv_no = $fetchp->invNo;
                $stageNo = $fetchp->stageNo;
                $status = $fetchp->status;
                $deptid = getdeptid($con, $created_by);

                $org_name_id = $fetchp->org_id;
                $orgName = $fetchp->organisation;
                $pname = $fetchp->pname;
                $spname = $fetchp->spname;
                $supplier_name = $fetchp->supplier_name;
                $created_byNm = $fetchp->fullname;
                $po_no = $fetchp->po_no;

                $created_on = date('d-m-Y H:i:s', strtotime($created_on));
                $dispatch_date = date($SiteDateFrmt, strtotime($dispatch_date));
                $invc_dte = date($SiteDateFrmt, strtotime($invc_dte));

                if ($status == 0 || $status == 2) {
                    $stsdetails = payliststatuswith($con, $menuid, $stageNo, $status, $fetchp->prj_id, $fetchp->sprj_id, $deptid, '', $created_by, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', 'created_by', 'status', 'id', $parentTableId, 'stageNo', $org_name_id);
                } else {
                    $stsdetails = statuswithother($con, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', $parentTableId, $status, 'created_by', 'status');
                }

                $stname = getstatus($con, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', $parentTableId, 'remark', 'status');
                if ($stname == 'Not Available' && $status == 0) $stname = 'Pending';

                fputcsv($output, [$i, $inv_no,$po_no, $invc_dte, $dispatch_date, $supplier_name, $orgName, $pname, $spname, $created_byNm, $created_on, $stname, $stsdetails]);

                $i++;
            }
        } else {
            fputcsv($output, ['No data found. Please try again.']);
        }
    } else if ($pageName == 'shrmns') {
        if ($total_data > 0) {
            // Header row
            fputcsv($output, ['S/N', 'Invoice No.','PO No.', 'Invoice Date.', 'Dispatch Date.', 'Supplier Name', 'Organisation Name', 'Project Name', 'Sub-Project Name', 'Created By', 'Created On', 'Status', 'Status Details']);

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

                fputcsv($output, [$i,  $inv_no,$po_no, $invc_dte, $dispatch_date, $supplier_name, $orgName, $pname, $spname, $created_byNm, $created_on, 'Not Generated', '--']);

                $i++;
            }
        } else {
            fputcsv($output, ['No data was found. Please try your request again.']);
        }
    } else if ($pageName == 'appvpending') {
        fputcsv($output, ['S/N',  'Invoice No.','PO No.', 'Invoice Date', 'Dispatch Date', 'Supplier Name', 'Organisation', 'Project', 'Sub-Project', 'Created By', 'Created On', 'Status', 'Status Details']);

        if ($total_data > 0) {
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

                $parentMRNid = shownamefromidAlt($con, 'mrnid', 'fin_inv_proc_supplier', "id='$suplr_inv_id'");
                $created_by = $fetchp->created_by;
                $org_name_id = $fetchp->org_id;
                $prj_id = $fetchp->prj_id;
                $sprj_id = $fetchp->sprj_id;
                $stageNo = $fetchp->stageNo;
                $status = $fetchp->status;
                $po_no = $fetchp->po_no;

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

                    fputcsv($output, [$i, $inv_no,$po_no, $invc_dte, $dispatch_date, $supplier_name, $orgName, $pname, $spname, $created_byNm, $created_on, $stname, $stsdetails]);

                    $i++;
                }
            }

            if ($i == 1) {
                fputcsv($output, ['No records found for your session ID.']);
            }
        } else {
            fputcsv($output, ['No data was found. Please try again.']);
        }
    }
} else if ($caltype == '999') {
    if ($pageName == 'Alldata') {
        fputcsv($output, ['S/N', 'Invoice No.', 'Invoice Date.', 'Dispatch Date.', 'Supplier Name', 'Supplier Address', 'Supplier GST No.', 'Organisation Name', 'Organization Address', 'Organization GST No.', 'Transit Reference No.', 'Main MRN Date', 'Project Name', 'Sub-Project Name', 'Created By', 'Created On', 'Status', 'Status Details', 'Main Invoice No.', 'PO No.', 'Sl.No', 'Type', 'Description', 'HSN', 'UOM', 'Quantity', 'Rate', 'Amount', 'IGST %', 'CGST %', 'SGST %', 'GST Amount', 'Total Amount', 'Is TCS Applicable', 'TCS Category ', 'TCS Percentage', 'TCS Value', 'Grand Total']);

        if ($total_data > 0) {
            $i = 1;
            while ($fetchp = mysqli_fetch_object($statement)) {
                $parentTableId = $fetchp->id;
                $smrnId = $fetchp->smrn_id;
                $created_by = $fetchp->created_by;
                $created_on = date('d-m-Y H:i:s', strtotime($fetchp->created_dt));
                $invc_dte = date($SiteDateFrmt, strtotime($fetchp->challan_dt));
                $dispatch_date = date($SiteDateFrmt, strtotime($fetchp->smrn_dt));
                $suplr_inv_id = $fetchp->suplr_inv_id;
                $inv_no = $fetchp->invNo;
                $stageNo = $fetchp->stageNo;
                $status = $fetchp->status;
                $deptid = getdeptid($con, $created_by);

                $invFetch = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM `fin_inv_proc_supplier` WHERE `id`='$suplr_inv_id'"));
                if (!$invFetch) continue;

                $mymrn = $invFetch->mrnid;
                $po_no = $invFetch->po_no;
                $suplr_id = $invFetch->suplr_id;
                $Mainchallan_dt = date('d-m-Y', strtotime($invFetch->challan_dt));
                $MainInvNo = $invFetch->challan_no;
                $dispatch_dt = $invFetch->dispatch_dt;
                $is_tcs = $invFetch->is_tcs;
                $subtypes = $invFetch->subtypes;
                $tcsprcnt = $invFetch->tcsprcnt;
                $tcstot = $invFetch->tcstot;

                $qry0res = mysqli_fetch_object(mysqli_query($con, "SELECT sup_tin_no, supplier_address FROM prj_supplier WHERE id='$suplr_id'"));
                $supl_gst = $qry0res->sup_tin_no ? $qry0res->sup_tin_no : '';
                $suplr_addr = $qry0res->supplier_address ? $qry0res->supplier_address : '';

                $fet = mysqli_fetch_object(mysqli_query($con, "SELECT a.`unique_id` FROM `prj_mrn` x JOIN `prj_dispatch` a ON x.`inv_no` = a.`inv_no` WHERE x.`status` = '1' AND x.`id` = '$mymrn'"));
                $unique_id = $fet->unique_id ? $fet->unique_id : '';

                $po_array = [];
                $po_qry = mysqli_query($con, "SELECT DISTINCT y.`ref_po_no` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`inv_no` = '$MainInvNo' AND x.`suplr_name_id` = '$suplr_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$unique_id' AND x.`status` = '1'");
                while ($ft_po = mysqli_fetch_object($po_qry)) $po_array[] = trim($ft_po->ref_po_no);
                $po_string = implode(",", $po_array);

                $fe = mysqli_fetch_object(mysqli_query($con, "SELECT y.gst_no as org_gst, y.addrs_1, y.addrs_2, y.addrs_3 FROM prj_po_order x JOIN pur_address y ON x.bill_addrss_id = y.id WHERE x.po_no = '$po_no'"));
                $org_gst = $fe->org_gst ? $fe->org_gst : '';
                $fulladdr = trim(($fe->addrs_1 ? $fe->addrs_1 : '') . ', ' . ($fe->addrs_2 ? $fe->addrs_2 : '') . ', ' . ($fe->addrs_3 ? $fe->addrs_3 : ''));

                $orgName = $fetchp->organisation;
                $pname = $fetchp->pname;
                $spname = $fetchp->spname;
                $supplier_name = $fetchp->supplier_name;
                $created_byNm = $fetchp->fullname;

                $stsdetails = ($status == 0 || $status == 2) ? payliststatuswith($con, $menuid, $stageNo, $status, $fetchp->prj_id, $fetchp->sprj_id, $deptid, '', $created_by, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', 'created_by', 'status', 'id', $parentTableId, 'stageNo', $fetchp->org_id) : statuswithother($con, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', $parentTableId, $status, 'created_by', 'status');
                $stname = getstatus($con, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', $parentTableId, 'remark', 'status');
                if ($stname == 'Not Available' && $status == 0) $stname = 'Pending';

                $is_tcsShsupply = $is_tcs == '1' ? 'Yes' : 'No';
                $subtypenm = '----';
                if ($is_tcs == '1') {
                    $subtypeRes = mysqli_fetch_object(mysqli_query($con, "SELECT subtypenm FROM `fin_grouping_subtype` WHERE status='1' AND id='$subtypes'"));
                    $subtypenm = $subtypeRes->subtypenm ? $subtypeRes->subtypenm : 'Not found';
                }
                $tcs_prcntShsupply = $is_tcs == '1' ? $tcsprcnt . '%' : '---';
                $tcs_amountShsupply = $fetchp->tcs_amount ? $fetchp->tcs_amount : 0;

                $row_sum = mysqli_fetch_assoc(mysqli_query($con, "SELECT SUM(actual_grandTotl) AS gTotal FROM fin_inv_proc_meterial_shmrn WHERE shmrn_inv_id = '$parentTableId' GROUP BY shmrn_inv_id"));
                $ShortSupplyInvoiceValue = ($row_sum['gTotal'] ? $row_sum['gTotal'] : 0) + $tcs_amountShsupply;

                $query692 = mysqli_query($con, "SELECT * FROM `fin_inv_proc_meterial_shmrn` WHERE shmrn_inv_id = '$parentTableId'");
                $a = 0;
                while ($fet = mysqli_fetch_object($query692)) {
                    $a++;
                    $typeCrDr = $fet->type == '1' ? "Cr" : ($fet->type == '0' ? "Dr" : "--");
                    fputcsv($output, [$i, $inv_no, $invc_dte, $dispatch_date, $supplier_name, $suplr_addr, $supl_gst, $orgName, $fulladdr, $org_gst, $unique_id, $Mainchallan_dt, $pname, $spname, $created_byNm, $created_on, $stname, $stsdetails, $MainInvNo, $po_no, $a, $typeCrDr, $fet->descp, $fet->hsn, $fet->uom, $fet->actual_qty, $fet->actual_rate, $fet->actual_total, $fet->actual_igst, $fet->actual_cgst, $fet->actual_sgst, $fet->actual_totl_gstAmnt, $fet->actual_grandTotl, $is_tcsShsupply, $subtypenm, $tcs_prcntShsupply, $tcs_amountShsupply, $ShortSupplyInvoiceValue]);
                }
                $i++;
            }
        } else {
            fputcsv($output, ['No data found. Please try again.']);
        }
    } else if ($pageName == 'appvpending') {

        fputcsv($output, ['S/N',  'Invoice No.', 'Invoice Date.', 'Dispatch Date.', 'Supplier Name', 'Supplier Address', 'Supplier GST No.', 'Organisation Name', 'Organization Address', 'Organization GST No.', 'Transit Reference No.', 'Main MRN Date', 'Project Name', 'Sub-Project Name', 'Created By', 'Created On', 'Status', 'Status Details', 'Main Invoice No.', 'PO No.', 'Sl.No', 'Type', 'Description', 'HSN', 'UOM', 'Quantity', 'Rate', 'Amount', 'IGST %', 'CGST %', 'SGST %', 'GST Amount', 'Total Amount', 'Is TCS Applicable', 'TCS Category ', 'TCS Percentage', 'TCS Value', 'Grand Total']);

        if ($total_data > 0) {
            $i = 1;
            while ($fetchp = mysqli_fetch_object($statement)) {
                $parentTableId = $fetchp->id;
                $suplr_inv_id = $fetchp->suplr_inv_id;
                $created_by = $fetchp->created_by;

                $deptid = getdeptid($con, $created_by);
                $empdtls = explode(',', checkbutton($con, $menuid, $fetchp->stageNo, $fetchp->status, $fetchp->prj_id, $fetchp->sprj_id, $deptid, '', 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', $parentTableId, 'created_by', 'status', $created_by, 'stageNo', $fetchp->org_id));

                if (!in_array($sessionid, $empdtls)) continue;

                $status = $fetchp->status;
                $stsdetails = ($status == 0 || $status == 2)
                    ? payliststatuswith($con, $menuid, $fetchp->stageNo, $status, $fetchp->prj_id, $fetchp->sprj_id, $deptid, '', $created_by, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', 'created_by', 'status', 'id', $parentTableId, 'stageNo', $fetchp->org_id)
                    : statuswithother($con, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', $parentTableId, $status, 'created_by', 'status');

                $stname = getstatus($con, 'fin_inv_proc_supplier_history_shmrn', 'shmrn_inv_id', $parentTableId, 'remark', 'status');
                if ($stname == 'Not Available' && $status == 0) $stname = 'Pending';

                $invFetch = mysqli_fetch_object(mysqli_query($con, "SELECT * FROM `fin_inv_proc_supplier` WHERE `id` = '$suplr_inv_id'"));
                if (!$invFetch) continue;

                $Mainchallan_dt = date('d-m-Y', strtotime($invFetch->challan_dt));
                $MainInvNo = $invFetch->challan_no;
                $po_no = $invFetch->po_no;
                $suplr_id = $invFetch->suplr_id;
                $unique_id = '';
                $fet = mysqli_fetch_object(mysqli_query($con, "SELECT a.`unique_id` FROM `prj_mrn` x JOIN `prj_dispatch` a ON x.`inv_no` = a.`inv_no` WHERE x.`status` = '1' AND x.`id` = '{$invFetch->mrnid}'"));
                if ($fet) $unique_id = $fet->unique_id;

                $po_array = [];
                $po_qry = mysqli_query($con, "SELECT DISTINCT y.`ref_po_no` FROM `prj_dispatch` x, `prj_dispatch_initial_pr_material` y WHERE x.`inv_no` = '$MainInvNo' AND x.`suplr_name_id` = '$suplr_id' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = '$unique_id' AND x.`status` = '1'");
                while ($ft_po = mysqli_fetch_object($po_qry)) {
                    $po_array[] = trim($ft_po->ref_po_no);
                }

                $qry0res = mysqli_fetch_object(mysqli_query($con, "SELECT sup_tin_no, supplier_address FROM prj_supplier WHERE id = '$suplr_id'"));
                $supl_gst = $qry0res->sup_tin_no ?? '';
                $suplr_addr = $qry0res->supplier_address ?? '';

                $fe = mysqli_fetch_object(mysqli_query($con, "SELECT y.gst_no as org_gst, y.addrs_1, y.addrs_2, y.addrs_3 FROM prj_po_order x JOIN pur_address y ON x.bill_addrss_id = y.id WHERE x.po_no = '$po_no'"));
                $org_gst = $fe->org_gst ?? '';
                $fulladdr = trim(($fe->addrs_1 ?? '') . ', ' . ($fe->addrs_2 ?? '') . ', ' . ($fe->addrs_3 ?? ''));

                $is_tcsShsupply = ($invFetch->is_tcs == '1') ? 'Yes' : 'No';
                $subtypenm = '----';
                $tcs_prcntShsupply = '---';
                if ($invFetch->is_tcs == '1') {
                    $subtypeRes = mysqli_fetch_object(mysqli_query($con, "SELECT subtypenm FROM `fin_grouping_subtype` WHERE status = '1' AND id = '{$invFetch->subtypes}'"));
                    if ($subtypeRes) {
                        $subtypenm = $subtypeRes->subtypenm;
                        $tcs_prcntShsupply = $invFetch->tcsprcnt . '%';
                    }
                }

                $tcs_amountShsupply = $fetchp->tcs_amount ?? 0;
                $sumrow = mysqli_fetch_assoc(mysqli_query($con, "SELECT SUM(actual_grandTotl) AS gTotal FROM fin_inv_proc_meterial_shmrn WHERE shmrn_inv_id = '$parentTableId' GROUP BY shmrn_inv_id"));
                $ShortSupplyInvoiceValue = ($sumrow['gTotal'] ?? 0) + $tcs_amountShsupply;

                $queryItems = mysqli_query($con, "SELECT * FROM `fin_inv_proc_meterial_shmrn` WHERE shmrn_inv_id = '$parentTableId'");
                $sl = 0;
                while ($fet = mysqli_fetch_object($queryItems)) {
                    $sl++;
                    $typeCrDr = $fet->type == '1' ? 'Cr' : ($fet->type == '0' ? 'Dr' : '--');
                    fputcsv($output, [
                        $i, $fetchp->invNo, date($SiteDateFrmt, strtotime($fetchp->challan_dt)), date($SiteDateFrmt, strtotime($fetchp->smrn_dt)), $fetchp->supplier_name, $suplr_addr, $supl_gst, $fetchp->organisation, $fulladdr, $org_gst, $unique_id, $Mainchallan_dt, $fetchp->pname, $fetchp->spname, $fetchp->fullname, date('d-m-Y H:i:s', strtotime($fetchp->created_dt)), $stname, $stsdetails, $MainInvNo, $po_no, $sl, $typeCrDr, $fet->descp, $fet->hsn, $fet->uom, $fet->actual_qty, $fet->actual_rate, $fet->actual_total, $fet->actual_igst, $fet->actual_cgst, $fet->actual_sgst, $fet->actual_totl_gstAmnt, $fet->actual_grandTotl, $is_tcsShsupply, $subtypenm, $tcs_prcntShsupply, $tcs_amountShsupply, $ShortSupplyInvoiceValue
                    ]);
                }

                $i++;
            }

            if ($i == 1) {
                fputcsv($output, ['No Records Found']);
            }
        }
    }
}
fclose($output);
exit;
