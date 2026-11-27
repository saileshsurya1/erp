<?php
    ob_start();
    require_once('../../../auth.php');
    require_once('../../../config.php'); 
    include_once('../../../approvalmatrixfunction.php');
    include_once("../../../mpdf/mpdf/mpdf.php");
    
    $mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
    $mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="16" align="center">Project Valuation Approval List </h2>
        </div>');
    $mpdf->setFooter('{PAGENO}');

    $action = $_REQUEST['action'];
    if($action == "all_list_dtls"){
        //print_r($_REQUEST); exit();
        $sessionid = $_SESSION['ERP_SESS_ID'];
        
        $menuid = $_REQUEST['menuid'];
        $prj_id = $_REQUEST['p_id'];
        $subprj_id = $_REQUEST['sub_id'];
        $created_id = $_REQUEST['created_id'];
        $from_dt = $_REQUEST['from_dt'];
        $to_dt = $_REQUEST['to_dt'];
        $sts = $_REQUEST['sts'];
        $searchall = trim($_REQUEST['searchall']);
        $tab_listdata =  $_REQUEST['tab_listdata'];

        $wherecon = "";
        $wherecon1 = ""; 
        $all_data_arr = array();

        if ($prj_id == "" || $prj_id == "null") {
            $wherecon .= "";
            if ($subprj_id == "" || $subprj_id == "null") {
                $wherecon .= "";
            } else {
                $wherecon .= "AND x.subprj_id='$subprj_id' ";
            }
        } else {
            $wherecon .= "AND x.project_id='$prj_id' ";
            if ($subprj_id == "" || $subprj_id == "null") {
                $wherecon .= "";
            } else {
                $wherecon .= "AND x.subprj_id='$subprj_id' ";
            }
        }
        //-created id 
        if ($created_id != ""){
            $wherecon .= "AND x.created_by='$created_id' ";
        }
        //-status
        if($sts !=''){
            if($sts =='0'){
                $wherecon .= " AND x.approve_status IN ('0','2')";
            }else{
                $wherecon .= " AND x.approve_status='".$sts."'";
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
            if (!$is_date) {
                // Check if the input is a number with commas (e.g., 195,000.00)
                if (is_numeric(str_replace(',', '', $searchall))) {
                    // Remove commas for database comparison
                    $unformatted_searchall = str_replace(',', '', $searchall);

                    // Filter on numeric fields
                    $wherecon .= " AND (
                        x.main_vlu LIKE '%$unformatted_searchall%' OR 
                        x.db_vlu LIKE '%$unformatted_searchall%' OR 
                        x.supply_vlu LIKE '%$unformatted_searchall%' OR 
                        x.trial_vlu LIKE '%$unformatted_searchall%' OR 
                        x.comission_vlu LIKE '$unformatted_searchall'
                    )";
                } else {
                    // Treat as a text search if not a number
                    $wherecon .= " AND (
                        p.pname LIKE '%$searchall%' OR 
                        s.spname LIKE '%$searchall%' OR 
                        m.fullname LIKE '%$searchall%'
                    )";
                }
            }
        }

        if($tab_listdata == "recheck_tab"){
      
            $wherecon1 .=" AND x.`approve_status` ='3' AND x.`approved_by`='$sessionid' ";
      
        }else if($tab_listdata =="hold_tab"){
      
            $wherecon1 .=" AND x.`approve_status` ='4' AND x.`approved_by`='$sessionid' ";
      
        }else{
            $wherecon1 .=" AND x.`approve_status` IN ('0','2') ";
            
        }

        /*$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
        $mpdf->SetHTMLHeader('
            <div style="text-align: center; font-weight: 600;">
                <h2 colspan="7" align="center">MANAGE ORDER RECEIPT PDF</h2>
            </div>');
        $mpdf->setFooter('{PAGENO}');

        ob_start();*/
        ?>

        <div id="page_print">
           <div id="print_header"></div>
            <div id="print_body">
                <div class="full_page">
                    <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                        <thead>
                            <tr>
                                <th class="text-center">Sl.no</th>
                                <th class="text-center">Project Name</th>
                                <th class="text-center">Sub Project Name</th>
                                <th class="text-center">Project Value</th>
                                <th class="text-center">LOA Date </th>
                                <th class="text-center">Order Closing Date </th>
                                <th class="text-center">Maintenance Cost</th>
                                <th class="text-center">DB Cost</th>
                                <th class="text-center">Supply Cost</th>
                                <th class="text-center">Trial Run Cost</th>
                                <th class="text-center">Commissioning Cost</th>
                                <th class="text-center">Maintenance Period</th>
                                <th class="text-center">Created By</th>
                                <th class="text-center">Created Date</th>
                                <th class="text-center">status</th>
                                <th class="text-center">status with</th>
                                <!--<th class="text-center">Approval Remark</th>-->
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            
                            $test = "SELECT x.`id`, x.`unique_id`, x.`project_id`, x.`subprj_id`, x.`project_value`, x.`main_vlu`, x.`db_vlu`, x.`supply_vlu`, x.`trial_vlu`, x.`comission_vlu`, x.`main_time`,x.created_on, x.created_by , CASE WHEN x.created_by <> '' THEN m.fullname ELSE '' END AS created_byName, x.approve_status, x.apprv_stage, p.`pname`,s.`spname` FROM `prj_valuation` x 
                                INNER JOIN `prj_project` p ON x.`project_id` = p.`id` 
                                INNER JOIN `prj_subproject` s ON x.`subprj_id` = s.`id`
                                LEFT JOIN `mstr_emp` m ON x.`created_by`=m.id 
                                WHERE x.`status`='1' $wherecon $wherecon1 ORDER BY x.`id` DESC";

                            $result = mysqli_query($con, $test);
                            if (!$result) {
                                die('SQL Error: ' . mysqli_error($con));
                            }

                            $i = 1;
                            $total_data = mysqli_num_rows ($result);
                            if($total_data > 0){
                                while ($fetchp = mysqli_fetch_object($result)) {
                                    $main_id = $fetchp->id;
                                    $prj_id = $fetchp->project_id;
                                    $subprj_id = $fetchp->subprj_id;
                                    $prj_nm = $fetchp->pname;
                                    $subprj_nm = $fetchp->spname;
                                    $unique_id = $fetchp->unique_id;
                                    $created_by = $fetchp->created_by;
                                    $created_byName = $fetchp->created_byName;
                                    $approve_status = $fetchp->approve_status;
                                    $stage_no = $fetchp->apprv_stage;

                                    $project_value = number_format($fetchp->project_value,2);
                                    //--load date and closing ordering date
                                    $getres = mysqli_query($con,"SELECT x.loa_date,x.close_date FROM `prj_order` x 
                                        INNER JOIN `prj_order_details` y ON x.unique_id=y.unique_id WHERE x.project_name='".$prj_id."' and y.sp_name='".$subprj_id."' "); 
                                    $ftch_res = mysqli_fetch_object($getres); 
                                    $loa_date = date("d-m-Y", strtotime( $ftch_res->loa_date));
                                    $close_date = date("d-m-Y", strtotime( $ftch_res->close_date));

                                    //--maintenance cost
                                    $main_cost = number_format($fetchp->main_vlu,2);
                                    //--db cost
                                    $db_cost = number_format($fetchp->db_vlu,2);
                                    //--supply cost
                                    $supply_cost = number_format($fetchp->supply_vlu,2);
                                    //--trail run cost
                                    $trail_cost = number_format($fetchp->trial_vlu,2);
                                    //--commission cost
                                    $comission_cost = number_format($fetchp->comission_vlu,2);
                                    //--maintenance period
                                    $main_time = ( ($fetchp->main_time !='') ? $fetchp->main_time." Yrs" : '' );
                                   
                                    $created_on = date('d-m-Y H:i:s A', strtotime($fetchp->created_on));
                                    
                                    //- status with
                                    $histrytable = "prj_valuation_aprrove"; //- history table 
                                    $history_fornid = "prjm_id";
                                    //$maintbl_id = $main_id; // - main table id
                                    $histry_apvlid = "approve_by"; //= history table approve_status by id
                                    $histry_act_status = 'status'; //= history table where approve_status status store
                                    $histry_remrk = "remark"; //history table 
                                    $stagenocol = "apvl_stage"; //- history table stage no
                            
                                    $deptid = getdeptid($con, $created_by);
                                    if ($approve_status == '0' || $approve_status == '2') {
                                        $data =  payliststatuswith($con, $menuid, $stage_no, $approve_status, $main_id, '', $deptid, '', $created_by);
                                    } else {
                                        $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid);
                                    }
                                   
                                    if($approve_status == '0'){
                                        $stat = 'Request Raised';
                                    }else{
                                        $stat = getstatus($con,$histrytable,$history_fornid,$main_id,$histry_remrk,$histry_act_status);
                                    }
                                    //-- get approver pending 
                                    $approver = checkbutton($con, $menuid,$stage_no,$approve_status,$prj_id,$subprj_id,$deptid,$request_amount,$histrytable,$history_fornid,$main_id,$histry_apvlid,$histry_act_status,$created_by);
                                    $approvers_array = explode(',', $approver);

                                    //--Approval Remark 
                                    /*if($status == '1'){
                                        $approval_remark = "This stage is Approve";
                                    }else if($status == '3'){
                                        $approval_remark = "This stage is Recheck";
                                    }else if($status == '6'){
                                        $approval_remark = "This stage is Reject";
                                    }else if($status == '4'){
                                        $approval_remark = "This stage is Hold";
                                    }else{
                                        $approval_remark = getapprovalremark($con,$menuid,$histrytable,$main_id,$stage_no,$history_fornid,$stagenocol,$histry_act_status);
                                    }*/

                                    if($tab_listdata =="recheck_tab" || $tab_listdata =="hold_tab"){
                                        $all_data_arr[] = array(
                                            "prj_name" => $prj_nm,
                                            "subprj_name" => $subprj_nm,
                                            "project_value1" => $project_value,
                                            "loa_dt" => $loa_date,
                                            "close_dt" => $close_date,
                                            "main_cost1" => $main_cost,
                                            "db_cost1" => $db_cost,
                                            "supply_cost1" => $supply_cost,
                                            "trail_cost" => $trail_cost,
                                            "comission_cost1" => $comission_cost,
                                            "main_time1" => $main_time,
                                            "created_byNm" => $created_byName,
                                            "created_ondt" => $created_on,
                                            "status_all" => $stat,
                                            "data_all" => $data,
                                            "action_html_all" => $view_html,
                                        );
                                        $i++;
                                    }else{
                                        if(in_array($sessionid, $approvers_array)){
                                            $all_data_arr[] = array(
                                                "prj_name" => $prj_nm,
                                                "subprj_name" => $subprj_nm,
                                                "project_value1" => $project_value,
                                                "loa_dt" => $loa_date,
                                                "close_dt" => $close_date,
                                                "main_cost1" => $main_cost,
                                                "db_cost1" => $db_cost,
                                                "supply_cost1" => $supply_cost,
                                                "trail_cost1" => $trail_cost,
                                                "comission_cost1" => $comission_cost,
                                                "main_time1" => $main_time,
                                                "created_byNm" => $created_byName,
                                                "created_ondt" => $created_on,
                                                "status_all" => $stat,
                                                "data_all" => $data,
                                                "action_html_all" => $view_html,
                                            );
                                            $i++;
                                        }
                                    }
                                }
                            }
                            $sl = 0;
                            if($total_data > 0){
                                foreach ($all_data_arr as $key => $value) {
                                    $sl++;
                                    echo '
                                    <tr>
                                        <td>'.$sl.'</td>
                                        <td>'.$value['prj_name'].'</td>
                                        <td>'.$value['subprj_name'].'</td>
                                        <td>'.$value['project_value1'].'</td>
                                        <td>'.$value['loa_dt'].'</td>
                                        <td>'.$value['close_dt'].'</td>
                                        <td>'.$value['main_cost1'].'</td>
                                        <td>'.$value['db_cost1'].'</td>
                                        <td>'.$value['supply_cost1'].'</td>
                                        <td>'.$value['trail_cost1'].'</td>
                                        <td>'.$value['comission_cost1'].'</td>
                                        <td>'.$value['main_time1'].'</td>
                                        <td>'.$value['created_byNm'].'</td>
                                        <td>'.$value['created_ondt'].'</td>
                                        <td>'.$value['status_all'].'</td>
                                        <td>'.$value['data_all'].'</td>
                                        <td>'.$value['action_html_all'].'</td>
                                    </tr>';
                                    
                                }
                                if($sl==0){
                                    echo '<tr><td colspan="16"><center>No Record Found</center></td></tr>';
                                }
                            }else{
                                echo '<tr><td colspan="16"><center>No Record Found</center></td></tr>';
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
        $customCss = '
            table, th, td {
                border: 1px solid black;
                border-collapse: collapse;
            }
            .table td, .table th {
                font-size: 11px;
            }
            .bordn {
                border-bottom: none;
            }
        ';

        $mpdf->WriteHTML($customCss, 1);
        $mpdf->WriteHTML($content, 2);

        $mpdf->Output('ProjectValuationApproval'.date(dmYHis).'.pdf', 'D');
    }
?>
