<?php
// Santosh 14/07/2025
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

$filename = 'raisedopening_balance_all_excel.csv';

$file = fopen($filename, 'w');
$column_headers = [ "Sl.No.","Oraganisation", "Project", "Sub Project", "Type / Head","Head Name", "Amount Type","Opening Balance Amount","Balance As On Date","Created By","Created On","Status","Status Details", "Stage Mark" , "Active/Inactive Status No." , "Aproval Status No." , "Stage_no" , "	Req_no"];
fputcsv($file, $column_headers);

$query = $_POST['query'];

$url = "master_fin/manage_opening_balance/mngopenbal.php";
$menuid = getMenuById($con, $url);

$result = mysqli_query($con,$query);
$total_results = mysqli_num_rows($result);

$i = 1;
if($total_results>0){
    while ($fetch = mysqli_fetch_object($result)) { 
        $row_data = array();
        // print_r($fetch);exit;
        // Head Name
        $nmid = $fetch->seltypname;

                    if ($fetch->opnbalfor==1 || $fetch->opnbalfor==73) { //Supplier
                        $gtsplrqr = mysqli_query($con, "SELECT `supplier_name` FROM `prj_supplier` WHERE `id`='$nmid'");
                        $fchsplr = mysqli_fetch_object($gtsplrqr);
        $head_name = $fchsplr->supplier_name;
                    }
                    else if ($fetch->opnbalfor ==2) { //Vendor
                        $gtvndrqr = mysqli_query($con, "SELECT `vendor_name` FROM `prj_vendor` WHERE `id`='$nmid'");
                        $fchvndr = mysqli_fetch_object($gtvndrqr);
        $head_name = $fchvndr->vendor_name ;
                    }
                    else if ($fetch->opnbalfor ==3) { //Transporter
                        $gttrnsprtqr = mysqli_query($con, "SELECT `transport_name` FROM `prj_transport` WHERE `id`='$nmid'");
                        $fchtrnsprt = mysqli_fetch_object($gttrnsprtqr);
        $head_name = $fchtrnsprt->transport_name;
                    }
                    else if ($fetch->opnbalfor == 38 || $fetch->opnbalfor == 65 || $fetch->opnbalfor == 66 || $fetch->opnbalfor == 67 || $fetch->opnbalfor == 78) { //EMployee
                        $gtemp = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$nmid'");
                        $fchemp = mysqli_fetch_object($gtemp);
        $head_name = $fchemp->fullname;
                    }
                    else if ($fetch->opnbalfor ==11) { //Manufacture Debtors
                        $gtdbtr = mysqli_query($con, "SELECT `companynm` FROM `fin_customers` WHERE `id`='$nmid'");
                        $fchbtr = mysqli_fetch_object($gtdbtr);
        $head_name = $fchbtr->companynm ;
                    }
                    else if ($fetch->opnbalfor ==10) { //GST
                        $gtgst = mysqli_query($con, "SELECT `gstslab`,`iotyp` FROM `fin_gst_slab` WHERE `id`='$nmid'");
                        $fchgst = mysqli_fetch_object($gtgst);
        $head_name = $fchgst->gstslab . " ($fchgst->iotyp)" ;
                    }
        // Status And Status Details Approver All data Santosh 12/07/2025
        $stage_no = $fetch->stage_no;
        $stat = $fetch->apv_status;
        $project_id = $fetch->prj_name;
        $subproj_id = $fetch->sprj_name;
        $empid = $fetch->created_by;
        $request_amount = $fetch->opnbalamt;
        $deptid = getdeptid($con, $empid);
        $table ='fin_opening_balance_history';
        $fieldname = 'parent_id';
        $getfield_id = 'approved_by';
        $statuscol = 'status';
        $tblid = 'id';
        $refid = $fetch->id;
        $stage_nm = "stage_no";  
        $orgn_id = $fetch->orgnsn;
        $group_id_nm = "group_id";
        $where = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
        $group_id = getResult($con,$group_id_nm , $table, $where);
        $getfield = "remark";
        /* function to get status */
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol); 

        /* function to get next approver */
        if ($stat == 1) {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
        } elseif ($stat == 0 || $stat == 2) {
            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id,$group_id_nm, $group_id);

        } elseif ($stat == 6) {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
        } elseif ($stat == 4) {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
        } elseif ($stat == 3) {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
        }
        $parallel_stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

        $row_data[] = $i;
        $row_data[] = $fetch->organisation;
        $row_data[] = $fetch->pname;
        $row_data[] = $fetch->spname;
        $row_data[] = $fetch->subtypenm;
        $row_data[] = $head_name;
        $row_data[] = $fetch->amt_type;
        $row_data[] = $fetch->opnbalamt;
        $row_data[] = $fetch->opnbal_date;
        $row_data[] = $fetch->fullname;
        $row_data[] = $fetch->created_on;
        $row_data[] = $status;
        $row_data[] = $data;
        $row_data[] = $parallel_stageremark;
        $row_data[] = $fetch->status;
        $row_data[] = $fetch->apv_status;
        $row_data[] = $fetch->stage_no;
        $row_data[] = $fetch->req_no;
        fputcsv($file, $row_data);
        $i++;
    }
}else{
    $Error_message = "NO RECORDS FOUND.";
}


fclose($file);
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");

readfile($filename);

// deleting file
unlink($filename);
exit();

?>
