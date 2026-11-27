<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
//======================================================================================
# Module Name: Finance Module
# Page Name: Vendor Entry List excel downlod. By Sreedhar Panigrahi
# About Page: This page is used for Vendor invoice entry list request php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 19-10-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 19-10-2023 
# Database Tables: 
//======================================================================================
header("Content-type: text/csv");
header("Content-Disposition: attachment; filename=project_dpr_list.csv");
header("Pragma: no-cache");
header("Expires: 0");
$output = fopen("php://output", "w");

if (session_id() == "") {
    session_start();
}
$query = $_POST['query'];
$caltype = $_POST['caltype'];

$stme12 = mysqli_query($con, $query);
$total_data = mysqli_fetch_row($stme12);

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
$url = "finance/AdjustmentAll/adjustmentEntList.php";
$menuid = getMenuById($con, $url);

if ($caltype == '99') {
    fputcsv($output, array('Sl.No', 'Invoice No.', 'Organisation Name', 'Project Name', 'Sub Project Name', 'Debit Party', 'Creidt Party', 'Total Amount', 'Invoice Date', 'Created By', 'Created On', 'Status', 'Status Details'));
    if ($total_data > 0) {
        $i = 1;
        mysqli_data_seek($stme12, 0);
        while ($fetchp = mysqli_fetch_object($stme12)) {

            $parentTableId = $fetchp->AdjId;
            $invno = $fetchp->adj_no;
            $organisation = $fetchp->organisation;
            $InvAmount = $fetchp->InvAmount;
            $entry_date = date('d-m-Y', strtotime($fetchp->manualdate));
            $InvDate = date('d-m-Y', strtotime($fetchp->entry_date));
            $enterby = $fetchp->enterby;
            $empcode = $fetchp->empcode;
            $status = $fetchp->status;
            $stageNo = $fetchp->stageNo;
            $deptid = getdeptid($con, $empcode);
            
            $pname = $fetchp->pname;
            $spname = $fetchp->spname;
            if(empty($pname)) $pname = 'Not Available';
            if(empty($spname)) $spname = 'Not Available';

            $approverarray = [];
            $approver = getapprover($con, $menuid, $stageNo, $status, '', '', $deptid, $fetchp->InvAmount, $empcode);
            if (strpos($approver, ',') !== false) {
                $approverarray = array_map('trim', explode(',', $approver));
            } else {
                $approverarray = array(trim($approver));
            }

            if (in_array($sessionid, $approverarray)) {

                if (in_array($status, [0, 2])) {
                    $stsdetails = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $deptid, $InvAmount, $empcode, 'adjustment_actn_history', 'adj_id', 'createdBy', 'status', 'id', $parentTableId, 'stageNo');
                } else {
                    $stsdetails = statuswithother($con, 'adjustment_actn_history', 'adj_id', $parentTableId, $status, 'createdBy', 'status');
                }
                $stname = getstatus($con, 'adjustment_actn_history', 'adj_id', $parentTableId, 'remark', 'status');
                if ($stname == 'Not Available' && $status == 0) $stname = 'Pending';

                $drList = [];
                $crList = [];
                $name = '';
                $col_nms = '';

                // Fetch credit and debit details
                $result = mysqli_query($con, "SELECT * FROM adjustment_entry_details WHERE adj_id='$parentTableId'");
                while ($fetchp = mysqli_fetch_object($result)) {
                    $dc_typ = $fetchp->dc_typ;  // Debit or Credit 
                    $inv_typ = $fetchp->inv_typ;  // Particular or Category
                    $nm = $fetchp->nm;  // Head type or name
                    $dbt = $fetchp->dbt;  // Debit amount
                    $crdt = $fetchp->crdt;  // Credit amount


                    $getbmsqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype`  WHERE id='$inv_typ' AND `status`='1'");
                    while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                        $id = $fthbms->id;
                        $subtypenm = $fthbms->subtypenm;
                        $lnkwith = $fthbms->lnkwith;
                        $col_nm = $fthbms->col_nm;
                    }
                    if ($col_nm != '') {
                        $qury = mysqli_query($con, "SELECT id,$col_nm FROM $lnkwith WHERE id='$nm'");
                        while ($row = mysqli_fetch_object($qury)) {
                            $col_nms = $row->$col_nm;
                        }
                    } else $col_nms = "NA";

                    $trans_for1 = $fetchp->trans_for;
                    if ($inv_typ == 12 && $trans_for1 == 2) {
                        $trans_for = 'RESCO';
                        $prj = $fetchp->prj;
                        $subprj = $fetchp->subprj;
                        $unit = $fetchp->unit;
                        /* get project name*/
                        $get_prj = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE id='$prj' ");
                        $fthprj = mysqli_fetch_object($get_prj);
                        $project_name = $fthprj->pname;
                        /* get sub project name*/
                        $get_subprj = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE id='$subprj' ");
                        $fth_subprj = mysqli_fetch_object($get_subprj);
                        $sub_prjname = $fth_subprj->spname;
                        /* get unit name*/
                        $get_untdtls = mysqli_query($con, "SELECT `id`, `unitname` FROM `resco_unitbill` WHERE `id`='$unit'");
                        $ftch_untdtls = mysqli_fetch_object($get_untdtls);
                        $unit_name = $ftch_untdtls->unitname;
                        $name =  $col_nms . " (Client)," . $trans_for . " (Type)," . $project_name . " (Project)," . $sub_prjname . " (Subproject)," . $unit_name . " (Unit)";
                    } else if ($inv_typ == 12 && $trans_for1 == 1) {
                        $trans_for = 'EPC';
                        $name =  $col_nms . " (Client)," . $trans_for . " (Type)";
                    } else $name = $col_nms;



                    // Categorize into Credit or Debit columns
                    if ($dc_typ == '1') {
                        $drList[] = $subtypenm . " -> " .  $name . " ( " . $dbt . " )";
                    } elseif ($dc_typ == '2') {
                        $crList[] = $subtypenm . " -> " . $name . " ( " . $crdt . " )";
                    }
                }

                $drDetails =  implode("\n", $drList) ;
                $crDetails =  implode("\n", $crList) ;

                fputcsv($output, array($i, $invno, $organisation, $pname,$spname, $drDetails, $crDetails, $InvAmount, $InvDate, $enterby, $entry_date, $stname, $stsdetails));
                $i++;
            }
        }
    } else {
        fputcsv($output, array('No Data Found please check with listing or Any Error Occurred'));
    }
} else if ($caltype == '999') {
    if ($total_data > 0) {
        $i = 1;
        fputcsv($output, array('Sl.No', 'Invoice No.', 'Invoice Date', 'Organisation Name', 'Project Name', 'Sub Project Name', 'Type of Payment', 'Invoice type', 'Type Name', 'Debit Rs', 'Credit Rs', 'Created By', 'Created On', 'Status', 'Status Details'));

        mysqli_data_seek($stme12, 0);
        while ($fetchp = mysqli_fetch_object($stme12)) {

            $parentTableId = $fetchp->AdjId;
            $invno = $fetchp->adj_no;
            $organisation = $fetchp->organisation;
            $InvAmount = $fetchp->InvAmount;
            // $entry_date = date('d-m-Y', strtotime($fetchp->entry_date));
            // $manualdate = date('d-m-Y', strtotime($fetchp->manualdate));

            $entry_date = date('d-m-Y', strtotime($fetchp->manualdate));
            $InvDate = date('d-m-Y', strtotime($fetchp->entry_date));
            $enterby = $fetchp->enterby;
            $empcode = $fetchp->empcode;
            $status = $fetchp->status;
            $stageNo = $fetchp->stageNo;
            
            $pname = $fetchp->pname;
            $spname = $fetchp->spname;
            if(empty($pname)) $pname = 'Not Available';
            if(empty($spname)) $spname = 'Not Available';

            $deptid = getdeptid($con, $empcode);

            if (in_array($status, [0, 2])) {
                $stsdetails = payliststatuswith($con, $menuid, $stageNo, $status, '', '', $deptid, $InvAmount, $empcode, 'adjustment_actn_history', 'adj_id', 'createdBy', 'status', 'id', $parentTableId, 'stageNo');
            } else {
                $stsdetails = statuswithother($con, 'adjustment_actn_history', 'adj_id', $parentTableId, $status, 'createdBy', 'status');
            }
            $stname = getstatus($con, 'adjustment_actn_history', 'adj_id', $parentTableId, 'remark', 'status');
            if ($stname == 'Not Available' && $status == 0) $stname = 'Pending';

            $debitTot = 0;
            $creditTot = 0;

            $approverarray = [];
            $approver = getapprover($con, $menuid, $stageNo, $status, '', '', $deptid, $fetchp->InvAmount, $empcode);
            if (strpos($approver, ',') !== false) {
                $approverarray = array_map('trim', explode(',', $approver));
            } else {
                $approverarray = array(trim($approver));
            }

            if (in_array($sessionid, $approverarray)) {


                $result = mysqli_query($con, "SELECT * FROM adjustment_entry_details WHERE adj_id='$parentTableId'");
                while ($fetchp2 = mysqli_fetch_object($result)) {
                    $dc_typ = $fetchp2->dc_typ;
                    $inv_typ = $fetchp2->inv_typ;
                    $nm = $fetchp2->nm;
                    $dbt = $fetchp2->dbt;
                    if ($dbt == '' || $dbt == 'NULL') {
                        $dbt = 0;
                    }
                    $crdt = $fetchp2->crdt;
                    if ($crdt == '' || $crdt == 'NULL') {
                        $crdt = 0;
                    }

                    $ivv = ($dc_typ == '1') ? "Debit" : "Credit";

                    $getbmsqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE id='$inv_typ' AND `status`='1'");
                    while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                        $subtypenm = $fthbms->subtypenm;
                        $lnkwith = $fthbms->lnkwith;
                        $col_nm = $fthbms->col_nm;
                    }

                    if ($col_nm != '') {
                        $qury = mysqli_query($con, "SELECT id, $col_nm FROM $lnkwith WHERE id='$nm'");
                        while ($row = mysqli_fetch_object($qury)) {
                            $col_nms = $row->$col_nm;
                        }
                    } else {
                        $col_nms = "NA";
                    }

                    if ($inv_typ == 12 && $fetchp2->trans_for == 2) {
                        $get_prj = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE id='$fetchp2->prj'");
                        $project_name = mysqli_fetch_object($get_prj)->pname;

                        $get_subprj = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id='$fetchp2->subprj'");
                        $sub_prjname = mysqli_fetch_object($get_subprj)->spname;

                        $get_untdtls = mysqli_query($con, "SELECT unitname FROM `resco_unitbill` WHERE id='$fetchp2->unit'");
                        $unit_name = mysqli_fetch_object($get_untdtls)->unitname;

                        $heads = "$col_nms (Client), $project_name (Project), $sub_prjname (Subproject), $unit_name (Unit)";
                    } else if ($inv_typ == 12 && $fetchp2->trans_for == 1) {
                        $heads = "$col_nms (Client), EPC (Type)";
                    } else {
                        $heads = $col_nms;
                    }

                    $debitTot += $dbt;
                    $creditTot += $crdt;

                    fputcsv($output, array($i, $invno, $InvDate, $organisation, $pname,$spname, $ivv, $subtypenm, $heads, $dbt, $crdt, $enterby, $entry_date, $stname, $stsdetails));
                }
                $i++;
            }
        }
    } else {
        fputcsv($output, array('No Data Found, please check with listing or Any Error Occurred'));
    }
}

fclose($output);
