<?php
    require_once('../../../../auth.php'); 
    require_once('../../../../config.php');
    include_once('../../../../approvalmatrixfunction.php');

    $sessionid = $_SESSION['ERP_SESS_ID'];

    $filename = 'Material Lock Request Excel.csv';
    $file = fopen($filename, 'w');

    if (!$file) {
        die("Unable to open file for writing.");
    }

    $column_headers = array("Sl No.", "Unique ID", "Material Name", "HSN Code", "UOM", "Effective Date", "Created By", "Created On", "Active/In-active Status", "Status", "Pending With", "Stage Remark");
    fputcsv($file, $column_headers);

    $query = $_POST['query'];
    $statt = $_POST['stat'];
    $ltr_tab = $_POST['ltr_tab'];

    $menulink_url = 'master/inventory/lock/mtrl_lock/my_pending.php';
    $menuid = getMenuById($con, $menulink_url);

    $result = mysqli_query($con, $query);

    if (!$result) {
        die("Query failed: " . mysqli_error($con)); // Check if query is failing
    }

    $total_results = mysqli_num_rows($result);
    if ($total_results == 0) {
        echo "No records found!";
    }
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {
        $dt = $fetch->created_on;
        $dts = date("d-m-Y H:i:s", strtotime($dt));
        $req_dt = $fetch->eff_date;
        $req_dts = date("d-m-Y", strtotime($req_dt));
        $emp_host = $fetch->created_by;
        $emp_name = getAllemployeedetails($con, $emp_host, true);

        $table = 'invt_mtrl_lock_hist';
        $fieldname = 'par_id';
        $refid = $fetch->id;
        $getfield = "remark";
        $statuscol = 'status';
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

        $stage_no = $fetch->stage;
        $stat = $fetch->status;
        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $request_amount = "";
        $getfield_id = 'created_by';
        $tblid = 'id';
        $stage_nm = "stage";
        $maintable = "invt_mtrl_lock";
        $maintable_status = "status";
        $maintable_stage = "stage";
        $org_id = $fetch->orgn_name;
        $group_id_name = "group_id";
        $prj_id = $fetch->prj_name;
        $sub_prj_id = $fetch->sub_prj_name;

        $where = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
        $group_id = getDbResult($con, 'group_id', $table, $where);

        if($fetch->act_status == 1){
            $act_stat = "Locked";
        }else{
            $act_stat = "Unlocked";
        }

        if ($stat == 0 || $stat == 2) {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $sub_prj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $group_id, $maintable, $maintable_status, $maintable_stage);
        } else {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
        }

        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

        $approverarray = [];
        $approver = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $sub_prj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, $org_id, $group_id_name, $group_id);

        if (strpos($approver, ',') !== false) {
            $approverarray = array_map('trim', explode(',', $approver));
        } else {
            $approverarray = [$approver];
        }
        if($ltr_tab == "pending"){
            if (in_array($sessionid, $approverarray)) {
                $datas = array($i, $fetch->unq_id, $fetch->material_name, $fetch->hsn_code, $fetch->uom, $req_dts, $emp_name, $dts, $act_stat, $status, $data, $stageremark);
                fputcsv($file, $datas);
                $i++;
            }
        }else{
            $datas = array($i, $fetch->unq_id, $fetch->material_name, $fetch->hsn_code, $fetch->uom, $req_dts, $emp_name, $dts, $act_stat, $status, $data, $stageremark);
            fputcsv($file, $datas);
            $i++;
        }
    }
    fclose($file);

    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=" . $filename);
    header("Content-Type: application/csv");

    readfile($filename);
    unlink($filename); // Delete the file after download
    exit();
?>