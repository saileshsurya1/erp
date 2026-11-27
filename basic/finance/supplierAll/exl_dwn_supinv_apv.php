<?php
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
//======================================================================================
# Module Name: Finance Module
# Page Name: Supplier invoice processing . By Sreedhar Panigrahi
# About Page: This page is used for sUPPLIER INVOICE PROCESSING EXCEL DOWNLOD FOR ALL TAB
# Creation By: Sreedhar Panigrahi
# Creation Date: 11-03-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 11-03-2023 
# Database Tables: 
//======================================================================================
// error_reporting(0);
session_start();
$sessionid = $_SESSION['ERP_SESS_ID'];
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$downldType = $_POST['downldType'];
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
function shownamefromidAlt($con, $fieldname, $table, $where) {
    $qry = "SELECT `$fieldname` FROM `$table` WHERE $where";
    $result = mysqli_query($con, $qry);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row[$fieldname];
    }

    return null; // Return null if no result is found
}

if ($pageName == "pending" && $downldType == '99') {
    $header = "" . "\t" . "" . "\t" . "" . "\t" . "" . "\t" . "SUPPLIER INVOICE LIST (Pendings) " . "\t" . "" . "\t" . "" . "\t" . "\n";
    echo $header;
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename=project_dpr_list.xls');
    $header = "SL NO" . "\t" . "Supplier" . "\t" . "Invoice No" . "\t" . "Invoice Date" . "\t" . "Organisation" . "\t" . "PO Number" . "\t" . "Invoice Amount" . "\t" . "Dispatch Date" . "\t" . "Status" . "\t" . "Status Details";
    $url = "finance/supplierAll/mngsplrinvproc.php";
    $menuid = getMenuById($con, $url);
    if ($total_data > 0) {
        $i = 0 + 1;
        echo $header;
        while ($fet = mysqli_fetch_object($statement)) {
            $ide = $fet->id;
            $mrnid = $fet->mrnid;
            $suplr_id = $fet->suplr_id;
            $challan_no = $fet->challan_no;
            $challan_dt = $fet->challan_dt;
            $dispatch_dt = $fet->dispatch_dt;
            $descp_commer_dt = $fet->descp_commer_dt;
            $descp_finance_dt = $fet->descp_finance_dt;
            $status = $fet->status;
            $totAmount = shownamefromidAlt($con,'billed_tot','fin_inv_proc_supplier_tcs',"sup_id='$ide'");
            $organisation = $fet->organisation;
            $stmsg = "<strong style='color:orange;'>Raised </strong>";
            $stat = $fet->apv_status;
            $stage_no = $fet->curent_aprvl_stage;
            $created_by = $fet->created_by;
            $squery = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = $created_by");
            $sres = mysqli_fetch_assoc($squery);
            $creatorname = $sres['fullname'];
            $supplier_name = $fet->supplier_name;
            $cust_status = $stat;
            $created_by = $created_by;
            $stage_no = $stage_no;
            $po_no = $fet->po_no;
            $deptid = getdeptid($con, $created_by);
            $employeeid = getapprover($con, $menuid, $stage_no, $cust_status, '', '', $deptid, '', $created_by);

            $table = "fin_inv_proc_supplier_history";
            $fieldname = "fin_inv_sup_id";
            $refid = $ide;
            $refcolmn = "act_status";

            if ($stat == 0) {
                $status = 'Request Raised';
            }
            if ($stat != 0) {
                $getfield = "remarks";
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                if ($status === 'Not Available') $status = 'Final Approved';
            }
            if ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid = '');
            } else if ($stat == 1) {
                $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $ide, $stat, 'created_by');
            } else if ($stat == 4) {
                $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $ide, $stat, 'created_by');
            } else {
                $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $ide, $stat, 'created_by');
            }

            $data2 = 'Request Raised by ' . $creatorname .   $data;

            echo "\n" . $i . "\t" . ucwords(strtolower($supplier_name)) . "\t" . $challan_no . "\t" . date('d-m-Y', strtotime($challan_dt)) . "\t" . ucwords(strtolower($organisation)) . "\t" . $po_no . "\t" . $totAmount . "\t" . date('d-m-Y', strtotime($dispatch_dt)) . "\t" . $status . "\t" . $data;

            $i++;
        }
    }
} else if ($pageName == "all" && $downldType == '99') {
    $header = "" . "\t" . "" . "\t" . "" . "\t" . "" . "\t" . "SUPPLIER INVOICE LIST (All Amount Asigned) " . "\t" . "" . "\t" . "" . "\t" . "\n";
    echo $header;
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename=project_dpr_list.xls');
    $header = "SL NO" . "\t" . "Supplier" . "\t" . "Invoice No" . "\t" . "Invoice Date" . "\t" . "Organisation" . "\t" . "PO Number" . "\t" . "Invoice Amount" . "\t" . "Dispatch Date" . "\t" . "Status" . "\t" . "Status Details" . "\t". "Final Approval Date";
    $url = "finance/supplierAll/mngsplrinvproc.php";
    $menuid = getMenuById($con, $url);
    if ($total_data > 0) {
        $i = 0 + 1;
        echo $header;
        while ($fet = mysqli_fetch_object($statement)) {
            $ide = $fet->id;
            $mrnid = $fet->mrnid;
            $suplr_id = $fet->suplr_id;
            $challan_no = $fet->challan_no;
            $challan_dt = $fet->challan_dt;
            $dispatch_dt = $fet->dispatch_dt;
            $descp_commer_dt = $fet->descp_commer_dt;
            $descp_finance_dt = $fet->descp_finance_dt;
            $status = $fet->status;
            $organisation = $fet->organisation;
            $stmsg = "<strong style='color:orange;'>Raised </strong>";
            $stat = $fet->apv_status;
            $totAmount = shownamefromidAlt($con,'billed_tot','fin_inv_proc_supplier_tcs',"sup_id='$ide'");
            $stage_no = $fet->curent_aprvl_stage;
            $created_by = $fet->created_by;
            $squery = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = $created_by");
            $sres = mysqli_fetch_assoc($squery);
            $creatorname = $sres['fullname'];
            $supplier_name = $fet->supplier_name;
            $cust_status = $stat;
            $created_by = $created_by;
            $po_no = $fet->po_no;
            $stage_no = $stage_no;
            $deptid = getdeptid($con, $created_by);
            $employeeid = getapprover($con, $menuid, $stage_no, $cust_status, '', '', $deptid, '', $created_by);
            $table = "fin_inv_proc_supplier_history";
            $fieldname = "fin_inv_sup_id";
            $refid = $ide;
            $refcolmn = "act_status";
            if ($stat == 0) {
                $status = 'Request Raised';
                $color = 'color:#b77b08';
            }
            if ($stat != 0) {
                $getfield = "remarks";
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                if ($status === 'Not Available') $status = 'Final Approved';
            }
            if ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', '');
            } else if ($stat == 1) {
                $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $ide, $stat, 'created_by');
            } else if ($stat == 4) {
                $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $ide, $stat, 'created_by');
            } else {
                $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $ide, $stat, 'created_by');
            }
            if ($stat == '1') {
                      $FnlApvDt = shownamefromidAlt($con,'created_at','fin_inv_proc_supplier_history',"fin_inv_sup_id ='$ide' AND act_status='1'");
                    if (empty($FnlApvDt)) {
                        $FnlApvDt = isset($fet->descp_finance_dt) ? $fet->descp_finance_dt : 'Not Available';
                        $FnlApvDt = date('d-m-Y H:i:s', strtotime($FnlApvDt));
                    } elseif (!empty($FnlApvDt)) {
                        $FnlApvDt = date('d-m-Y H:i:s', strtotime($FnlApvDt));
                    } else {
                        $FnlApvDt = 'Not Available';
                    }
                } elseif ($stat == '0') {
                    $FnlApvDt = 'Approve Pending';
                } elseif ($stat == '2') {
                    $FnlApvDt = 'Approve Pending';
                } else {
                    $FnlApvDt = '-----';
                }
            $data2 = 'Request Raised by ' . $creatorname .   $data;
            echo "\n" . $i . "\t" . ucwords(strtolower($supplier_name)) . "\t" . $challan_no . "\t" . date('d-m-Y', strtotime($challan_dt)) . "\t" . ucwords(strtolower($organisation)) . "\t" . $po_no . "\t" . $totAmount . "\t" . date('d-m-Y', strtotime($dispatch_dt)) . "\t" . $status . "\t" . $data2 . "\t" . $FnlApvDt;
            $i++;
        }
    }
} else if ($pageName != "pending" && $downldType == '909') {
    $header = "SUPPLIER INVOICE LIST (All Amount Assigned)\n";
    echo $header;

    // Set headers for Excel download
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename=project_dpr_list.xls');

    // Define the column headers
    $header = "SL NO\tSupplier\tSupplier GST\tInvoice No\tInvoice Date\tOrganisation\tOrganization GST\tDispatch Date\tStatus\tStatus Details\tCreated By\tCreated Date\t Final Approval Date\tPO Number\tSl\tType\tDescription\tHSN\tUOM\tQTY Billed\tQTY Actual\tRate\tAmount\tIGST %\tCGST %\tSGST %\tGST Amount\tRow Total\tIS TCS Applicable\tTCS Type\tTCS %\tTCS Amount\tBilled Value\tBilled GST\tBilled TCS\tBilled Grand Total\tActual Value\tActual GST\tActual TCS\tActual Grand Total\tDifference Value\tDifference GST\tDifference TCS\tDifference Grand Total\n";
    echo $header;

    $url = "finance/supplierAll/mngsplrinvproc.php";
    $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
        $i = 0 + 1;

        // Loop through the data
        while ($fet = mysqli_fetch_object($statement)) {
            $ide = $fet->id;
            $mrnid = $fet->mrnid;
            $suplr_id = $fet->suplr_id;
            $challan_no = $fet->challan_no;
            $challan_dt = $fet->challan_dt;
            $dispatch_dt = $fet->dispatch_dt;
            $descp_commer_dt = $fet->descp_commer_dt;
            $descp_finance_dt = $fet->descp_finance_dt;
            $status = $fet->status;
            $organisation = $fet->organisation;
            $stmsg = "<strong style='color:orange;'>Raised </strong>";
            $stat = $fet->apv_status;
            $stage_no = $fet->curent_aprvl_stage;
            $created_by = $fet->created_by;
            $squery = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = $created_by");
            $sres = mysqli_fetch_assoc($squery);
            $creatorname = $sres['fullname'];
            $supplier_name = $fet->supplier_name;
            $cust_status = $stat;
            $stage_no = $stage_no;
            $deptid = getdeptid($con, $created_by);
            $employeeid = getapprover($con, $menuid, $stage_no, $cust_status, '', '', $deptid, '', $created_by);
            $table = "fin_inv_proc_supplier_history";
            $fieldname = "fin_inv_sup_id";
            $refid = $ide;

            $is_tcs = $fet->is_tcs;
            $subtypes = $fet->subtypes;
            $tcsprcnt = $fet->tcsprcnt;
            $tcstot = $fet->tcstot;
            $po_no = $fet->po_no;
            $userdt = $fet->created_on;

            $qry0 = mysqli_query($con, "SELECT sup_tin_no FROM prj_supplier WHERE id=$suplr_id") or die(mysqli_error($con));
            while ($qry0res = mysqli_fetch_object($qry0)) {
                $supl_gst = $qry0res->sup_tin_no;
            }
            $gstt = mysqli_query($con, "SELECT y.gst_no as org_gst FROM prj_po_order x, pur_address y WHERE x.bill_addrss_id = y.id AND x.po_no = '$po_no'") or die(mysqli_error($con));
            while ($fe = mysqli_fetch_object($gstt)) {
                $org_gst = $fe->org_gst;
            }

            $refcolmn = "act_status";
            if ($stat == 0) {
                $status = 'Request Raised';
                $color = 'color:#b77b08';
            }
            if ($stat != 0) {
                $getfield = "remarks";
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                if ($status === 'Not Available') $status = 'Final Approved';
            }
            if ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', '');
            } else if ($stat == 1) {
                $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $ide, $stat, 'created_by');
            } else if ($stat == 4) {
                $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $ide, $stat, 'created_by');
            } else {
                $data = statuswithother($con, 'fin_inv_proc_supplier_history', 'fin_inv_sup_id', $ide, $stat, 'created_by');
            }
            $data2 = $data;
             if ($stat == '1') {
                      $FnlApvDt = shownamefromidAlt($con,'created_at','fin_inv_proc_supplier_history',"fin_inv_sup_id ='$ide' AND act_status='1'");
                    if (empty($FnlApvDt)) {
                        $FnlApvDt = isset($fet->descp_finance_dt) ? $fet->descp_finance_dt : 'Not Available';
                        $FnlApvDt = date('d-m-Y H:i:s', strtotime($FnlApvDt));
                    } elseif (!empty($FnlApvDt)) {
                        $FnlApvDt = date('d-m-Y H:i:s', strtotime($FnlApvDt));
                    } else {
                        $FnlApvDt = 'Not Available';
                    }
                } elseif ($stat == '0') {
                    $FnlApvDt = 'Approve Pending';
                } elseif ($stat == '2') {
                    $FnlApvDt = 'Approve Pending';
                } else {
                    $FnlApvDt = '-----';
                }

            

            $gsttot = 0;
            $totam = 0;
            $totacttotal = 0;
            $totactgst = 0;
            $totls = 0;
            $igst = 0;
            $cgst = 0;
            $sgst = 0;
            $qbilled_val = 0;
            $qbilled_vals = 0;
            $qactual_val = 0;
            $qactual_vals = 0;
            $qbilled_gst = 0;
            $qbilled_gsts = 0;
            $qactual_gsts = 0;
            $gstotls = 0;
            $otherdeduction = 0;

            $sql = mysqli_query($con, "select * from fin_inv_proc_meterial where status='1' and inv_supplier_id='$ide' and qty_billed > '0'") or die(mysqli_error($con));
            $a = 1;
            while ($row = mysqli_fetch_object($sql)) {
                $rcid = $row->id;
                $descp = $row->descp;
                $type  = $row->type;
                $hsn = $row->hsn;
                $uom = $row->uom;
                $qty_billed = $row->qty_billed;
                $qty_actual = $row->qty_actual;
                $rate = $row->rate;
                $total = $row->total;
                $acttotal = $qty_actual * $rate;
                $totacttotal += $acttotal;
                $igst = $row->igst;
                $cgst = $row->cgst;
                $sgst = $row->sgst;
                $igstamnt = $row->igstamnt;
                $cgstamnt = $row->cgstamnt;
                $sgstamnt = $row->sgstamnt;
                //$gstamnt = $row->gstamnt;   
                $gstamntw = $row->gstamnt;
                $totl = $row->totl;

                if ($igst > 0) {
                    $totgst = $acttotal * $igst / 100;
                } else if ($cgst > 0 && $sgst > 0) {
                    $totgst = $acttotal * ($cgst + $sgst) / 100;
                } else $totgst = 0;

                $totactgst += $totgst;

                if (is_numeric($descp)) {

                    $sqlq = mysqli_query($con, "select * from fin_grouping_subtype where status='1' and id='$descp'") or die(mysqli_error($con));
                    while ($rowq = mysqli_fetch_object($sqlq)) {
                        $descp = $rowq->subtypenm;
                    }
                }

                $gstamnt = $igstamnt + $cgstamnt + $sgstamnt;
                $gst_rate = $igst + $cgst + $sgst;
                if ($type == 0) {
                    if ($igst != 0 || $cgst != 0 || $sgst != 0) {
                        $totam -= $total;
                        $totls -= $totl;
                        $gstotls -= $gstamntw;
                    } else {
                        $otherdeduction += $total;
                    }
                } else if ($type == 1) {
                    $gstotls += $gstamntw;
                    $totam += $total;
                    $totls += $totl;
                }


                if ($type == 1) {
                    $printType = 'CR';
                } else if ($type == 0) {
                    $printType = 'DR';
                }

                $tcsApplicatble = ($is_tcs == '1') ? 'Yes' : 'No';
                if ($is_tcs == '1') {
                    $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1' and id='$subtypes'");
                    while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                        $tcsType =  $fthbms->subtypenm;
                    }
                }

                $sqz = mysqli_query($con, "select * from fin_inv_proc_supplier_tcs where status='1' and sup_id='$ide'") or die(mysqli_error($con));
                while ($rz = mysqli_fetch_object($sqz)) {
                    $billed_val = $rz->billed_val;
                    $billed_gst = $rz->billed_gst;
                    $billed_tcs = $rz->billed_tcs;
                    $billed_tot = $rz->billed_tot;
                    $actl_val = $rz->actl_val;
                    $actl_gst = $rz->actl_gst;
                    $actl_tcs = $rz->actl_tcs;
                    $actl_tot = $rz->actl_tot;
                    $diff_val = $rz->diff_val;
                    $diff_gst = $rz->diff_gst;
                    $diff_tcs = $rz->diff_tcs;
                    $diff_tot = $rz->diff_tot;
                }

                $tcs_type = isset($tcsType) ? $tcsType : '';
                $tcs_pct = isset($tcsprcnt) ? $tcsprcnt : '';
                $tcs_value = isset($tcstot) ? $tcstot : '';




                echo $i . "\t"
                    . ucwords(strtolower($supplier_name)) . "\t"
                    . $supl_gst . "\t"
                    . $challan_no . "\t"
                    . (isset($challan_dt) ? date('d-m-Y', strtotime($challan_dt)) : '') . "\t"
                    . ucwords(strtolower($organisation)) . "\t"
                    . $org_gst . "\t"
                    . (isset($dispatch_dt) ? date('d-m-Y', strtotime($dispatch_dt)) : '') . "\t"
                    . $status . "\t"
                    . $data2 . "\t"
                    . $creatorname . "\t"
                    . $userdt . "\t"
                    . $FnlApvDt . "\t"
                    . $po_no . "\t"
                    . $a . "\t"
                    . ($row->type == 1 ? 'CR' : 'DR') . "\t"
                    . $descp . "\t"
                    . $hsn . "\t"
                    . $uom . "\t"
                    . $qty_billed . "\t"
                    . $qty_actual . "\t"
                    . $rate . "\t"
                    . $total . "\t"
                    . $igst . "\t"
                    . $cgst . "\t"
                    . $sgst . "\t"
                    . $gstamnt . "\t"
                    . $totl . "\t"
                    . $tcsApplicatble . "\t"
                    . $tcsType . "\t"
                    . $tcsprcnt . "\t"
                    . $tcstot . "\t"
                    . $billed_val . "\t"
                    . $billed_gst . "\t"
                    . $billed_tcs . "\t"
                    . $billed_tot . "\t"
                    . $actl_val . "\t"
                    . $actl_gst . "\t"
                    . $actl_tcs . "\t"
                    . $actl_tot . "\t"
                    . $diff_val . "\t"
                    . $diff_gst . "\t"
                    . $diff_tcs . "\t"
                    . $diff_tot . "\n";
                $a++;
            }
            $i++;
        }
    }
}
