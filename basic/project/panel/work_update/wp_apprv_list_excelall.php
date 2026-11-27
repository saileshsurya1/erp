<?php
    header("Cache-Control: no-cache, must-revalidate");
    header('Content-Type: text/csv');
    header("Content-type: application/x-msdownload");
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Type: application/x-msexcel');
    $filename="WorkUpdate".time().".xls";
    header("Content-Disposition: attachment; filename=$filename"); 
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header("Expires: 0");
    require_once('../../../auth.php');
    require_once('../../../config.php');
    include_once('../../../approvalmatrixfunction.php');

    
?>
    <table border="1">
        <thead class="bg-dark">
            <tr><td colspan='16' ><h2><b><center>WorkUpdate Approval List </center></b></h2></td></tr>
            <th class="text-center">Sl.no</th>
                <th class="text-center">WP Ref Id</th>
                <th class="text-center">Project Name</th>
                <th class="text-center">Sub Project Name</th>
                <th class="text-center">Having Work</th>
                <th class="text-center">SubWork Name</th>
                <th class="text-center">Vendor Name</th>
                <th class="text-center">JO No</th>
                <th class="text-center">Created By</th>
                <th class="text-center">Created Date</th>
                <th class="text-center">Labour Used</th>
                <th class="text-center">Work Unit</th>
                <th class="text-center">Work Value</th>
                <th class="text-center">Work Percent</th>
                <th class="text-center">Remarks</th>
                <th class="text-center">status</th>
                <th class="text-center">status with</th>
        </thead>
        <tbody>

            <?php
            $action = $_REQUEST['action'];
            $sessionid = $_SESSION['ERP_SESS_ID'];
        
            $menuid = $_REQUEST['menuid'];
            $prj_id = $_REQUEST['p_id'];
            $subprj_id = $_REQUEST['sub_id'];
            $jo_id= $_REQUEST['jo_id'];
            $v_id= $_REQUEST['v_id'];
            $created_id = $_REQUEST['created_id'];
            $from_dt = $_REQUEST['from_dt'];
            $to_dt = $_REQUEST['to_dt'];
            $sts = $_REQUEST['sts'];
            $searchall = trim($_REQUEST['searchall']);
            $tab_listdata =  $_REQUEST['tab_listdata'];

            $wherecon = "";
            $wherecon1 = ""; 

            if ($prj_id == "" || $prj_id == "null") {
            $wherecon .= "";
            if ($subprj_id == "" || $subprj_id == "null") {
                $wherecon .= "";
            } else {
                $wherecon .= "AND p.sub_prj_id='$subprj_id' ";
            }
        } else {
            $wherecon .= "AND p.project_name='$prj_id' ";
            if ($subprj_id == "" || $subprj_id == "null") {
                $wherecon .= "";
            } else {
                $wherecon .= "AND p.sub_prj_id='$subprj_id' ";
            }
        }
        //-created id 
        if ($created_id != ""){
            $wherecon .= "AND x.report_submit_by='$created_id' ";
        }
         if ($jo_id != ""){
            $wherecon .= "AND p.jo_no='$jo_id' ";
        }
         if ($v_id != ""){
            $wherecon .= "AND p.vendor_name='$v_id' ";
        }
        //-status
        if($sts !=''){
            if($sts =='0'){
                $wherecon .= " AND x.approve IN ('0','2')";
            }else{
                $wherecon .= " AND x.approve='".$sts."'";
            }
              
        }
        if($from_dt !='' && $to_dt !=''){
            $fdt = date('Y-m-d', strtotime($from_dt));
            $tdt = date('Y-m-d', strtotime($to_dt));
            $wherecon .= " AND date(x.`created_on`) BETWEEN '".$fdt."' AND '".$tdt."'";  
        }
            //- for all search
            if ($searchall != '') {
                $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
                $is_date = false;
                foreach ($possible_formats as $format) {
                    $date = DateTime::createFromFormat($format, $searchall);
                    if ($date !== false) {
                        // Successfully parsed the date
                        $searchall1 = $date->format('Y-m-d');
                        $wherecon .= " AND date(x.created_on) = '" . $searchall1 . "'";
                        $is_date = true;
                        break;
                    }
                }
               if ($searchall != '') {
            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
            $is_date = false;
            foreach ($possible_formats as $format) {
                $date = DateTime::createFromFormat($format, $searchall);
                if ($date !== false) {
                    // Successfully parsed the date
                    $searchall1 = $date->format('Y-m-d');
                    $wherecon .= " AND date(x.created_on) = '" . $searchall1 . "'";
                    $is_date = true;
                    break;
                }
            }
            if (!$is_date) {
                // Check if the input is a number with commas (e.g., 195,000.00)
                  // Treat as a text search if not a number
                    $wherecon .= " AND (
                        proj.pname LIKE '%$searchall%' OR 
                        subproj.spname LIKE '%$searchall%' OR 
                        m.fullname LIKE '%$searchall%' OR
                        vendor.vendor_name LIKE '%$searchall%' OR
                        x.id LIKE '%$searchall%' OR
                        p.jo_no LIKE '%$searchall%' 
                    )";
                
            }
        }
            }

           if($tab_listdata == "recheck_tab"){
      
            $wherecon1 .=" AND x.`approve` ='3' AND x.`approved_by`='$sessionid' ";
      
        }else if($tab_listdata =="hold_tab"){
      
            $wherecon1 .=" AND x.`approve` ='4' AND x.`approved_by`='$sessionid' ";
      
        }else{
            $wherecon1 .=" AND x.`approve` IN ('0','2') ";
            
        }

            $test = "SELECT DISTINCT 
                        x.*, x.id as main_id,
                        p.*, 
                        proj.pname, 
                        subproj.spname, 
                        m.fullname AS empflnm, 
                        vendor.vendor_name,subbms.alias_name
                    FROM 
                        `prj_dpr_work` x
                    INNER JOIN 
                        `prj_dpr_subwork` p ON x.`unique_id` = p.`unique_id` AND x.id = p.dprwrk_id
                    INNER JOIN 
                        `prj_dpr_aprrove` s ON x.`unique_id` = s.`prjm_id`  AND x.`id` = s.`dpr_id`
                    INNER JOIN 
                        `prj_project` proj ON p.`project_name` = proj.`id`
                    INNER JOIN 
                        `prj_subproject` subproj ON p.`sub_prj_id` = subproj.`id`
                    INNER JOIN 
                        `prj_vendor` vendor ON p.`vendor_name` = vendor.`id`
                    INNER JOIN 
                        `prj_sub_bms` subbms ON p.`sub_work` = subbms.`id`
                    LEFT JOIN 
                        `mstr_emp` m ON x.`report_submit_by` = m.`id`
                    WHERE  x.`status` = '1' AND x.having_wu='Yes' $wherecon $wherecon1 ORDER BY x.id DESC";

            $result = mysqli_query($con, $test);
            if (!$result) {
                die('SQL Error: ' . mysqli_error($con));
            }

           $i = 1;
$total_data = mysqli_num_rows($result);
$all_data_arr = []; // Array to store all fetched data

if ($total_data > 0) {
    while ($fetchp = mysqli_fetch_object($result)) {
        $prj_id = $fetchp->project_name;
        $subprj_id = $fetchp->sub_prj_id;
        $main_id = $fetchp->main_id;
        $prj_nm = $fetchp->pname;
        $subprj_nm = $fetchp->spname;
        $dpr_value = $fetchp->dpr_value;
        $jo_no = $fetchp->jo_no;
        $vendor_name = $fetchp->vendor_name;
        $created_byName = $fetchp->empflnm;
        $alias_name=  $fetchp->alias_name;  
                $no_of_labour=$fetchp->no_of_labour;
                $wrkng_unit=$fetchp->wrkng_unit;
                $work_value=$fetchp->work_value;
                $work_percent=$fetchp->work_percent;
                $work_remark=$fetchp->work_remark;
        $created_on = date('d-m-Y', strtotime($fetchp->created_on));
        $approve_status = $fetchp->approve;
        $apprv_stage = $fetchp->apprv_stage;
        $gid='';
        $request_amount = $fetchp->work_value;
        $main_id_name='id';
         $created_by = $fetchp->report_submit_by;
        // Determine Status
          $histrytable = "prj_dpr_aprrove"; //- history table 
                $history_fornid = "dpr_id";
                //$maintbl_id = $main_id; // - main table id
                $histry_apvlid = "approve_by"; //= history table approve_status by id
                $histry_act_status = 'status'; //= history table where approve_status status store
                $histry_remrk = "remark"; //history table 
                $stagenocol = "apvl_stage"; //- history table stage no
        $deptid = getdeptid($con, $created_by);
        if ($approve_status == '0' || $approve_status == '2') {
             $data =  payliststatuswith($con, $menuid, $apprv_stage, $approve_status,$prj_id,$subprj_id, $deptid,$request_amount,$created_by,$histrytable,$history_fornid,$histry_apvlid,$histry_act_status, $main_id_name,$main_id,$stagenocol);        } else {
             $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid,$histry_act_status);
        }

        $stat = ($approve_status == '0') ? 'Request Raised' : getstatus($con, 'prj_dpr_aprrove', 'dpr_id', $main_id, 'remark', 'status');
        $approver = checkbutton($con, $menuid,$apprv_stage,$approve_status,$gid,$gid,$deptid,$gid,$histrytable,$history_fornid,$main_id,$histry_apvlid,$histry_act_status,$created_by);
           //$approvers_array = explode(',', $approver);

        // Check if current session ID is in approvers
        $approvers_array = explode(',', $approver);
        if ($tab_listdata == "recheck_tab" || $tab_listdata == "hold_tab") {
            $all_data_arr[] = [
                "id" => $main_id,
                "project_name" => $prj_nm,
                "sub_prj_id" => $subprj_nm,
                "dpr_value" => $dpr_value,
                "jo_no" => $jo_no,
                "vendor_name" => $vendor_name,
                "alias_name" => $alias_name,
                "no_of_labour" => $no_of_labour,
                "wrkng_unit" => $wrkng_unit,
                "work_value" => $work_value,
                "work_percent" => $work_percent,
                "work_remark" => $work_remark,
                "created_by" => $created_byName,
                "created_on" => $created_on,
                "approve_status" => $approve_status,
                "apprv_stage" => $apprv_stage,
                "status_all" => '<span data-toggle="tooltip" title="' . $stat . '"><b>' . $stat . '</b></span>',
                "data_all" => '<span><b>' . $data . '</b></span>',
                "action_html_all" => $view_html,
            ];
            $i++;
        }
        else{
                        if(in_array($sessionid, $approvers_array)){
                            $all_data_arr[] = [
                                        "id" => $main_id,
                                        "project_name" => $prj_nm,
                                        "sub_prj_id" => $subprj_nm,
                                        "dpr_value" => $dpr_value,
                                        "jo_no" => $jo_no,
                                        "vendor_name" => $vendor_name,
                                        "alias_name" => $alias_name,
                                        "no_of_labour" => $no_of_labour,
                                        "wrkng_unit" => $wrkng_unit,
                                        "work_value" => $work_value,
                                        "work_percent" => $work_percent,
                                        "work_remark" => $work_remark,
                                        "created_by" => $created_byName,
                                        "created_on" => $created_on,
                                        "approve_status" => $approve_status,
                                        "apprv_stage" => $apprv_stage,
                                        "status_all" => '<span data-toggle="tooltip" title="' . $stat . '"><b>' . $stat . '</b></span>',
                                        "data_all" => '<span><b>' . $data . '</b></span>',
                                        "action_html_all" => $view_html,
                                    ];
                            $i++;
                        }
                    }
    }
}

// Display Data
$sl = 0;
if ($total_data > 0 && !empty($all_data_arr)) {
    foreach ($all_data_arr as $key => $value) {
        $sl++;
        echo '
        <tr>
            <td>' . $sl . '</td>
            <td>' . $value['id'] . '</td>
            <td>' . $value['project_name'] . '</td>
            <td>' . $value['sub_prj_id'] . '</td>
            <td>' . $value['dpr_value'] . '</td>
            <td>' . $value['alias_name'] . '</td>
            <td>' . $value['vendor_name'] . '</td>
            <td>' . $value['jo_no'] . '</td>
            <td>' . $value['created_by'] . '</td>

            <td>' . $value['created_on'] . '</td>
            <td>' . $value['no_of_labour'] . '</td>
            <td>' . $value['wrkng_unit'] . '</td>
            <td>' . $value['work_value'] . '</td>
            <td>' . $value['work_percent'] . '</td>
            <td>' . $value['work_remark'] . '</td>
            
            <td>' . $value['status_all'] . '</td>
            <td>' . $value['data_all'] . '</td>
            
        </tr>';
    }
} else {
    echo '<tr><td colspan="16"><center>No Record Found</center></td></tr>';
}
            ?>
      </tbody>
    </table>
 



