<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once("../../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="16" align="center">CMC Valuation Approval Details </h2>
        </div>');
$mpdf->setFooter('{PAGENO}');

$action = $_REQUEST['action'];
if ($action == "valuation_apprv") {
    //print_r($_REQUEST); exit();
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menuid = $_REQUEST['menuid'];
    $org_id = $_REQUEST['org_id'];
    $prj_id = $_REQUEST['p_id'];
    $subprj_id = $_REQUEST['sub_id'];
    $bill_id = $_REQUEST['bill_id'];
    $creator = $_REQUEST['created_id'];
    $from_dt = $_REQUEST['from_dt'];
    $to_dt = $_REQUEST['to_dt'];
    $sts = $_REQUEST['sts'];
    $searchall = trim($_REQUEST['searchall']);
    $tab_listdata =  $_REQUEST['tab_listdata'];

    // Construct WHERE clause
    $wherecon = "";
    $wherecon1 = "";

      if ($org_id != "") {
        $wherecon .= "AND o.id='$org_id' ";
    } else if ($prj_id != "") {
        $wherecon .= "AND p.id='$prj_id' ";
    } else if ($subprj_id != "") {
        $wherecon .= "AND sp.id='$subprj_id' ";
    } else if ($bill_id != "") {
        $wherecon .= "AND x.id='$bill_id' ";
    } else if ($sts != "") {
        $wherecon .= "AND x.`approved_status`='$sts' ";
    } // created id 
    else if ($created_id != "") {
        $wherecon .= "AND x.create_by='$created_id' ";
    } else {
        $wherecon .= "";
    }

    if ($from_dt != '' && $to_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $wherecon .= " AND date(x.`present_date`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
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
                $wherecon .= " AND date(x.present_date) = '" . $searchall1 . "'";
                $is_date = true;
                break;
            }
        }
        if (!$is_date) {
            $wherecon .= " AND (
                    o.organisation LIKE '%$searchall%' OR
                    p.pname LIKE '%$searchall%' OR 
                    sp.spname LIKE '%$searchall%' OR 
                    x.billing_name LIKE '%$searchall%' OR
                    m.fullname LIKE '%$searchall%' OR
                    x.unit_value LIKE '%$searchall%' OR
                    x.gst LIKE '%$searchall%' OR
                    x.basic_amount LIKE '%$searchall%' OR
                    x.gst_amount LIKE '%$searchall%' OR
                    x.cmc_per LIKE '%$searchall%' OR
                    x.unique_id LIKE '%$searchall%' 
                )";
        }
    }

    //-status
    if ($tab_listdata == "recheck_tab") {

        $wherecon1 .= " AND x.`approved_status` ='3' AND x.`approved_by`='$sessionid' ";
    } else if ($tab_listdata == "hold_tab") {

        $wherecon1 .= " AND x.`approved_status` ='4' AND x.`approved_by`='$sessionid' ";
    } else {
        $wherecon1 .= " AND x.`approved_status` IN ('0','2') ";
    }
?>

    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr>
                            <th class="text-center">Sl.NO</th>
                            <th class="text-center">Unique Id</th>
                            <th class="text-center">Created On</th>
                            <th class="text-center">Created By</th>
                            <th class="text-center">Organisation</th>
                            <th class="text-center">Project</th>
                            <th class="text-center">SubProject</th>
                            <th class="text-center">CMC Value</th>
                            <th class="text-center">GST</th>
                            <th class="text-center">Basic Value</th>
                            <th class="text-center">GST Value</th>
                            <th class="text-center">CMC Per</th>
                            <th class="text-center">Billing Name</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Status With</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // SQL Query
                        $test = "SELECT  x.*, 
                                        x.id as main_id,
                                        p.`pname`,
                                        sp.`spname`, 
                                        m.fullname,
                                        o.`organisation`
                                    FROM 
                                        `main_valuation_add` x
                                    LEFT JOIN 
                                        `prj_project` p ON x.`project_id` = p.`id`
                                    LEFT JOIN 
                                        `prj_subproject` sp ON x.`subproject_id` = sp.`id`
                                    LEFT JOIN 
                                        `mstr_emp` m ON x.`create_by` = m.`id`
                                    LEFT JOIN 
                                        `prj_organisation` o ON x.`org_id` = o.`id`
                                
                                    WHERE  x.`status` = '1' $wherecon $wherecon1  ORDER BY x.`id` DESC";

                        $result = mysqli_query($con, $test);

                        // Check SQL Query Execution
                        if (!$result) {
                            die('SQL Error: ' . mysqli_error($con));
                        }

                        $i = 1;
                        $total_data = mysqli_num_rows($result);
                        $all_data_arr = []; // Array to store all fetched data

                        if ($total_data > 0) {
                            while ($fetchp = mysqli_fetch_object($result)) {
                                $main_id = $fetchp->main_id;
                                $unique_id=$fetchp->unique_id;
                                $present_date = date('d-m-Y H:i:s A', strtotime($fetchp->present_date));
                                $org_name = $fetchp->organisation;
                                $prj_id = $fetchp->project_id;
                                $subprj_id = $fetchp->subproject_id;
                                $prj_nm = $fetchp->pname;
                                $subprj_nm = $fetchp->spname;
                                $created_by = $fetchp->create_by;
                                $cmc_value = $fetchp->unit_value;
                                $gst = $fetchp->gst;
                                $basic_amount = $fetchp->basic_amount;
                                $gst_amount = $fetchp->gst_amount;
                                $cmc_per = $fetchp->cmc_per;
                                $billing_name = $fetchp->billing_name;
                                $created_byName = $fetchp->fullname;
                                $approve_status = $fetchp->approved_status;
                                $stage_no = $fetchp->apprv_stage;

                                $histrytable = "main_valuation_aprrove"; //- history table 
                                $history_fornid = "prjm_id";
                                //$maintbl_id = $main_id; // - main table id
                                $histry_apvlid = "approve_by"; //= history table approve_status by id
                                $histry_act_status = 'status'; //= history table where approve_status status store
                                $histry_remrk = "remark"; //history table 
                                $stagenocol = "apvl_stage"; //- history table stage no
                                $request_amount = "";
                                $main_id_name = 'id';

                                $deptid = getdeptid($con, $created_by);
                                if ($approve_status == '0' || $approve_status == '2') {
                                    $data =  payliststatuswith($con, $menuid, $stage_no, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol);
                                } else {
                                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                                }

                                $stat = ($approve_status == '0') ? 'Request Raised' : getstatus($con, 'main_valuation_aprrove', 'prjm_id', $main_id, 'remark', 'status');
                                $approver = checkbutton($con, $menuid, $stage_no, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $created_by);
                                //$approvers_array = explode(',', $approver);

                                // Check if current session ID is in approvers
                                $approvers_array = explode(',', $approver);
                                if ($tab_listdata == "recheck_tab" || $tab_listdata == "hold_tab") {
                                    $all_data_arr[] = [
                                        //"id" => $main_id,
                                        "unique_id" => $unique_id,
                                        "present_date" => $present_date,
                                        "create_by" => $created_byName,
                                        "organisation" => $org_name,
                                        "pname" => $prj_nm,
                                        "spname" => $subprj_nm,
                                        "cmc_value" => $cmc_value,
                                        "gst" => $gst,
                                        "basic_amount" => $basic_amount,
                                        "gst_amount" => $gst_amount,
                                        "cmc_per" => $cmc_per,
                                        "billing_name" => $billing_name,
                                        // "created_on" => $created_on,
                                        "approved_status" => $approve_status,
                                        "apprv_stage" => $stage_no,
                                        "approved_by" => $approved_by,
                                        "status" => $status,
                                        // "ip_address" => $ip_address,
                                        "status_all" => '<span ' . $style . ' data-toggle="tooltip" data-placement="top" title="' . $stat . '"><b>' . $stat . '</b></span>',
                                        "data_all" => '<span><b>' . $data . '</b></span>'
                                       
                                    ];
                                    $i++;
                                } else {
                                    if (in_array($sessionid, $approvers_array)) {
                                        $all_data_arr[] = [
                                            //"id" => $main_id,
                                            "unique_id" => $unique_id,
                                            "present_date" => $present_date,
                                            "create_by" => $created_byName,
                                            "organisation" => $org_name,
                                            "pname" => $prj_nm,
                                            "spname" => $subprj_nm,
                                            "cmc_value" => $cmc_value,
                                            "gst" => $gst,
                                            "basic_amount" => $basic_amount,
                                            "gst_amount" => $gst_amount,
                                            "cmc_per" => $cmc_per,
                                            "billing_name" => $billing_name,
                                            // "created_on" => $created_on,
                                            "approved_status" => $approve_status,
                                            "apprv_stage" => $stage_no,
                                            "approved_by" => $approved_by,
                                            "status" => $status,
                                            // "ip_address" => $ip_address,
                                            "status_all" => '<span ' . $style . ' data-toggle="tooltip" data-placement="top" title="' . $stat . '"><b>' . $stat . '</b></span>',
                                           "data_all" => '<span><b>' . $data . '</b></span>'
                                            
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
                                            <td>' . $value['unique_id'] . '</td>
                                            <td>' . $value['present_date'] . '</td>
                                            <td>' . $value['create_by'] . '</td>
                                            <td>' . $value['organisation'] . '</td>
                                            <td>' . $value['pname'] . '</td>
                                            <td>' . $value['spname'] . '</td>
                                            <td>' . $value['cmc_value'] . '</td>
                                            <td>' . $value['gst'] . '%</td>
                                            <td>' . $value['basic_amount'] . '</td>
                                            <td>' . $value['gst_amount'] . '</td>
                                            <td>' . $value['cmc_per'] . '</td>
                                            <td>' . $value['billing_name'] . '</td>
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
            </div>
        </div>
    </div>

    <?php
    $html = ob_get_contents();
    ob_end_clean();
    $html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
    $stylesheet = '<style>
            table {
                border-collapse: collapse;
                width: 100%;
            }
            th, td {
                border: 1px solid black;

                text-align: left;
            }
            th {
                background-color: #bce8f1;
            }

        </style>';

    $mpdf->WriteHTML($stylesheet, 1);

    $mpdf->WriteHTML($html, 2);
    $mpdf->Output('cmc_valuation.pdf', 'D');
}
?>