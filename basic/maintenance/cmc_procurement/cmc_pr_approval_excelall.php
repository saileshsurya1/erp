<?php
header("Cache-Control: no-cache, must-revalidate");
header('Content-Type: text/csv');
header("Content-type: application/x-msdownload");
header('Content-Type: application/vnd.ms-excel');
header('Content-Type: application/x-msexcel');
$filename = "CMC Procrument Apprv All" . ".xls";
header("Content-Disposition: attachment; filename=$filename");
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header("Expires: 0");
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');

?>
<table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
    <thead class="bg-dark">

        <tr>
            <th class="text-center">Sl.no</th>
            <th class="text-center">Req Date</th>
            <th class="text-center">CMC Procrument No.</th>
            <th class="text-center">Organisation</th>
            <th class="text-center">Project</th>
            <th class="text-center">Sub Project</th>
            <th class="text-center">Placed By</th>
            <th class="text-center">material name </th>
            <th class="text-center">Description</th>
            <th class="text-center">Uom</th>
            <th class="text-center">Hsn</th>
            <th class="text-center">Qty</th>
            <th class="text-center">Lpp Rate</th>
            <th class="text-center">Amount</th>
            <th class="text-center">shipping Location</th>
            <th class="text-center">Contact Person name</th>
            <th class="text-center">Mobile No</th>
            <th class="text-center">Message</th>
            <th class="text-center">Status</th>
            <th class="text-center">Status With</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $action = $_REQUEST['action'];
        if ($action == "cmc_procrumentaprv") {
            //print_r($_REQUEST); exit();
            $sessionid = $_SESSION['ERP_SESS_ID'];

            $menuid = $_REQUEST['menuid'];
            $org_id = $_REQUEST['org_id'];
            $prj_id = $_REQUEST['p_id'];
            $subprj_id = $_REQUEST['sub_id'];
            $creator = $_REQUEST['created_id'];
            $cmcpr_no = $_REQUEST['cmcpr_no'];
            $from_dt = $_REQUEST['from_dt'];
            $to_dt = $_REQUEST['to_dt'];
            $sts = $_REQUEST['sts'];
            $searchall = trim($_REQUEST['searchall']);
            $tab_listdata =  $_REQUEST['tab_listdata'];

            // Construct WHERE clause
            $wherecon = "";
            $wherecon1 = "";

            if ($org_id != "") {
                $wherecon .= "AND o.organisation = '$org_id'";
            } else if ($prj_id != "") {
                $wherecon .= "AND p.pname='$prj_id'";
            } else if ($subprj_id != "") {
                $wherecon .= "AND sp.spname='$subprj_id'";
            } else if ($cmcpr_no != "") {
                $wherecon .= "AND x.cmcpr_no='$cmcpr_no'";
            }
            else if ($sts != "") {
                $wherecon .= "AND x.`approved_status`='$sts' ";
            }
            // created id 
            else if ($creator != "") {
                $wherecon .= "AND x.placed_by='$creator'";
            } else {
                $wherecon .= "";
            }
            //-status
            if ($sts != '') {
                if ($sts == '0') {
                    $wherecon .= " AND x.approved_status IN ('0','2')";
                } else {
                    $wherecon .= " AND x.approved_status='" . $sts . "'";
                }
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
                        p.pname LIKE '%$searchall%' OR 
                        sp.spname LIKE '%$searchall%' OR 
                        m.fullname LIKE '%$searchall%' OR
                        o.organisation LIKE '%$searchall%' OR
                        x.cmcpr_no LIKE '%$searchall%' 
                    )";
                }
            }
            if ($tab_listdata == "recheck_tab") {

                $wherecon1 .= " AND x.`approved_status` ='3' AND x.`approved_by`='$sessionid' ";
            } else if ($tab_listdata == "hold_tab") {

                $wherecon1 .= " AND x.`approved_status` ='4' AND x.`approved_by`='$sessionid' ";
            } else {
                $wherecon1 .= " AND x.`approved_status` IN ('0','2') ";
            }
        

        // SQL Query
 $test = "SELECT DISTINCT 
 x.*,x.id as main_id,
 p.*, 
 md.*,
 pj.*,
 pj.material_name,
 p.pname, 
 sp.spname,
 o.organisation,
 m.fullname AS empflnm,
 ms.fullname AS person_name
FROM 
 `main_pr_req` x
LEFT JOIN
 `prj_project` p ON x.`project_id` = p.`id`
LEFT JOIN 
 `prj_subproject` sp ON x.`subprj_id` = sp.`id`
LEFT JOIN
 `prj_organisation` o ON x.`org` = o.`id`
LEFT JOIN 
 `mstr_emp` m ON x.`placed_by` = m.`id`
LEFT JOIN 
 `mstr_emp` ms ON x.`contact_person` = ms.`id`
LEFT JOIN 
 `main_pr_req_detail` md ON x.`id` = md.`rel_id`
LEFT JOIN 
 `prj_material` pj ON md.`material` = pj.`id`

WHERE  x.`status` = '1' $wherecon $wherecon1  ORDER BY x.`id` DESC";

        $result = mysqli_query($con, $test);
        if (!$result) {
            die('SQL Error: ' . mysqli_error($con));
        }
        $i = 1;
        $ttl_amt = 0;
        $total_data = mysqli_num_rows($result);
        $all_data_arr = []; // Array to store all fetched data
        if ($total_data > 0) {
            while ($fetchp = mysqli_fetch_object($result)) {
                // echo '<pre>';print_r($fetchp);exit;
                $main_id = $fetchp->main_id;
                $created_on = date('d-m-Y H:i:s A', strtotime($fetchp->present_date));
                $cmcpr_no = $fetchp->cmcpr_no;
                $org_name = $fetchp->organisation;
                $prj_id = $fetchp->project_id;
                $subprj_id = $fetchp->subprj_id;
                $prj_nm = $fetchp->pname;
                $subprj_nm = $fetchp->spname;
                $created_by = $fetchp->placed_by;
                $created_byName = $fetchp->empflnm;
                $approve_status = $fetchp->approved_status;
                $apprv_stage = $fetchp->apprv_stage;

                $shipping_location= $fetchp->shipping;
                $contact_person= $fetchp->person_name;
                $mobile_num= $fetchp->contact_no;
                $message= $fetchp->message;
              // materials
              $material_name= $fetchp->material_name;
              $description= $fetchp->description;
              $uom= $fetchp->uom;
              $hsn= $fetchp->hsn;
              $qty= $fetchp->qty;
              $mtrl_fetch = mysqli_query($con, "SELECT MAX(L.created_on)as yy FROM ( SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->material_name' UNION SELECT s.`created_on` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->material_name' ) as L  ORDER BY L.created_on DESC ");
              if ($rw = mysqli_num_rows($mtrl_fetch) > 0) {
                  $fetchp2 = mysqli_fetch_object($mtrl_fetch);
                  $rate_ft = mysqli_query($con, "SELECT a.`rate` FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.`created_on`='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchp->material_name' UNION SELECT t.`rate` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` and s.`created_on`='$fetchp2->yy' AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchp->material_name'");
                  if ($rww = mysqli_num_rows($rate_ft) > 0) {
                      $rt = mysqli_fetch_object($rate_ft);
                      echo $rat = $rt->rate;
                      $sum = $sum + $rt->rate;
                  } else {
                      $rat = 0;
                    //   echo "NA";
                  }
              }
              $lpp_rate = $ttl_amt + ($qty * $rat);
            //   $amt = $qty * $rat;
           
                //- status with
                $histrytable = "main_approval_accept"; //- history table 
                $history_fornid = "rel_id";
                //$maintbl_id = $main_id; // - main table id
                $histry_apvlid = "approve_by"; //= history table approve_status by id
                $histry_act_status = 'status'; //= history table where approve_status status store
                $histry_remrk = "remark"; //history table 
                $stagenocol = "apvl_stage"; //- history table stage no
                $request_amount = $fetchp->grand_total;
                $main_id_name = 'id';
               // $subprj_id = "";

                $deptid = getdeptid($con, $created_by);
                if ($approve_status == '0' || $approve_status == '2') {
                    $data =  payliststatuswith($con, $menuid, $apprv_stage, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol,$fetchp->org);
                } else {
                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                }

                $stat = ($approve_status == '0') ? 'Request Raised' : getstatus($con, 'main_approval_accept', 'rel_id', $main_id, 'remark', 'status');
                $approver = checkbutton($con, $menuid, $apprv_stage, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $created_by);
                //$approvers_array = explode(',', $approver);

                // Check if current session ID is in approvers
                $approvers_array = explode(',', $approver);
              //  print_r($approvers_array);exit;
                if ($tab_listdata == "recheck_tab" || $tab_listdata == "hold_tab") {
                    $all_data_arr[] = [
                        //"id" => $main_id,
                        "present_date" => $created_on,
                        "cmcpr_no" => $cmcpr_no,
                        "organisation" => $org_name,
                        "pname" => $prj_nm,
                        "spname" => $subprj_nm,
                        "placed_by" => $created_byName,
                        "material_name" => $material_name,
                        "description" => $description,
                        "uom" => $uom,
                        "hsn" => $hsn,
                        "qty" => $qty,
                        "lpp_rate" => $lpp_rate,
                        "amt" => $qty * $rat,
                        "shipping" => $shipping_location,
                        "contact_person" => $contact_person,
                        "contact_no" => $mobile_num,
                        "message" => $message,
                        //"created_on" => $created_on,
                        "approved_status" => $approve_status,
                        "apprv_stage" => $apprv_stage,
                        "approved_by" => $approved_by,
                        "status" => $status,
                        "ip_address" => $ip_address,
                       "status_all" =>   $stat ,
                        "data_all" =>  $data ,
                        "action_html_all" => $view_html
                    ];
                    $i++;
                } else {
                    if (in_array($sessionid, $approvers_array)) {
                        $all_data_arr[] = [

                            //"id" => $main_id,
                            "present_date" => $created_on,
                            "cmcpr_no" => $cmcpr_no,
                            "organisation" => $org_name,
                            "pname" => $prj_nm,
                            "spname" => $subprj_nm,
                            "placed_by" => $created_byName,
                            "material_name" => $material_name,
                            "description" => $description,
                            "uom" => $uom,
                            "hsn" => $hsn,
                            "qty" => $qty,
                            "lpp_rate" => $lpp_rate,
                            "amt" => $qty * $rat,
                            "shipping" => $shipping_location,
                            "contact_person" => $contact_person,
                            "contact_no" => $mobile_num,
                            "message" => $message,
                            // "created_on" => $created_on,
                            "approved_status" => $approve_status,
                            "apprv_stage" => $apprv_stage,
                            "approved_by" => $approved_by,
                            "status" => $status,
                            "ip_address" => $ip_address,
                            "status_all" =>  $stat,
                            "data_all" =>   $data ,
                            "action_html_all" => $view_html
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
                     <td>' . $value['present_date'] . '</td>
                     <td>' . $value['cmcpr_no'] . '</td>
                     <td>' . $value['organisation'] . '</td>
                     <td>' . $value['pname'] . '</td>
                     <td>' . $value['spname'] . '</td>
                     <td>' . $value['placed_by'] . '</td>
                     <td>' . $value['material_name'] . '</td>
                     <td>' . $value['description'] . '</td>
                     <td>' . $value['uom'] . '</td>
                     <td>' . $value['hsn'] . '</td>
                     <td>' . $value['qty'] . '</td>
                     <td>' . $value['lpp_rate'] . '</td>
                     <td>' . $value['amt'] . '</td>
                     <td>' . $value['shipping'] . '</td>
                     <td>' . $value['contact_person'] . '</td>
                     <td>' . $value['contact_no'] . '</td>
                     <td>' . $value['message'] . '</td>
                     <td>' . $value['status_all'] . '</td>
                     <td>' . $value['data_all'] . '</td>
                     

                 </tr>';
                }
            } else {
                echo '<tr><td colspan="16"><center>No Record Found</center></td></tr>';
            }
        }
        ?>
    </tbody>
</table>
