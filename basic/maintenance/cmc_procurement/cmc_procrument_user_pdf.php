<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once("../../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="16" align="center">CMC Procurement User Details </h2>
        </div>');
$mpdf->setFooter('{PAGENO}');

$action = $_REQUEST['action'];
if ($action == "cmc_procrument") {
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
        $wherecon .= "AND o.organisation = $org_id";
    } else if ($prj_id != "") {
        $wherecon .= "AND p.pname='$prj_id' ";
    } else if ($subprj_id != "") {
        $wherecon .= "AND sp.spname='$subprj_id' ";
    } else if ($cmcpr_no != "") {
        $wherecon .= "AND x.cmcpr_no='$cmcpr_no' ";
    }else if ($sts != "") {
        $wherecon .= "AND x.`approved_status`='$sts' ";
    }
    // created id 
    else if ($creator != "") {
        $wherecon .= "AND x.placed_by='$creator' ";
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
            // Check if the input is a number with commas (e.g., 195,000.00)
            // Treat as a text search if not a number
            $wherecon .= " AND (
                        p.pname LIKE '%$searchall%' OR 
                        sp.spname LIKE '%$searchall%' OR 
                        m.fullname LIKE '%$searchall%' OR
                        o.organisation LIKE '%$searchall%' OR
                        x.cmcpr_no LIKE '%$searchall%' 
                    )";
        }
    }

    if($tab_listdata=="approval_tab"){
      
        $wherecon1 .=" AND x.`approved_status` ='1' AND x.`placed_by`='$sessionid' ";
  
    }else if($tab_listdata=="pending_tab"){
  
        $wherecon1 .=" AND x.`approved_status` IN ('0','2') AND x.`placed_by`='$sessionid' ";
  
    }else if($tab_listdata == "recheck_tab"){
  
        $wherecon1 .=" AND x.`approved_status` ='3' AND x.`placed_by`='$sessionid' ";
  
    }else if($tab_listdata =="reject_tab"){
  
        $wherecon1 .="AND x.`approved_status` ='6' AND x.`placed_by`='$sessionid' ";
  
    }else if($tab_listdata =="hold_tab"){
  
        $wherecon1 .=" AND x.`approved_status` ='4' AND x.`placed_by`='$sessionid' ";
  
    }else{
        $wherecon1 .=" AND x.`placed_by`='$sessionid' ";
        
    }

?>

    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr>
                            <th class="text-center">Sl.no</th>
                            <th class="text-center">Req Date</th>
                            <th class="text-center">CMC Procrument No.</th>
                            <th class="text-center">Organisation</th>
                            <th class="text-center">Project</th>
                            <th class="text-center">Sub Project</th>
                            <th class="text-center">Placed By</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Status With</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // SQL Query
                        $test = "SELECT DISTINCT 
                        x.*,x.id as main_id,
                        p.*, 
                        p.pname, 
                        sp.spname,
                        o.organisation,
                        m.fullname AS empflnm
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
                    WHERE  x.`status` = '1' $wherecon $wherecon1  ORDER BY x.`id` DESC";

                        $result = mysqli_query($con, $test);
                        if (!$result) {
                            die('SQL Error: ' . mysqli_error($con));
                        }

                        $i = 1;
                        if (mysqli_num_rows($result) > 0) {
                            while ($fetchp = mysqli_fetch_object($result)) {
                                $main_id = $fetchp->main_id;
                                $present_date = date('d-m-Y', strtotime($fetchp->present_date)) ;
                                $org_name = $fetchp->organisation;
                                 $prj_id = $fetchp->project_id;
                                 $subprj_id = $fetchp->subprj_id;
                                $prj_nm = $fetchp->pname;
                                $subprj_nm = $fetchp->spname;
                                $cmcpr_no = $fetchp->cmcpr_no;
                                $created_by = $fetchp->placed_by;
                                $created_byName = $fetchp->empflnm;
                                $approve_status = $fetchp->approved_status;
                                $stage_no = $fetchp->apprv_stage;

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
                                
                                $deptid = getdeptid($con, $created_by);
                                
                                if ($approve_status == '0' || $approve_status == '2') {
                                    $data =  payliststatuswith($con, $menuid, $stage_no, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol,$fetchp->org);
                    
                                    $labelcolor = 'style="color:#cf8e09';
                                    $style = 'class="badgepending" style="--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100;"';
                                } else {
                                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid,$histry_act_status);
                                }
                               
                                if($approve_status == '0'){
                                    $stat = 'Request Raised';
                                }else{
                                    $stat = getstatus($con,$histrytable,$history_fornid,$main_id,$histry_remrk,$histry_act_status);
                                }
                        ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $present_date; ?></td>
                                    <td><?php echo $cmcpr_no; ?></td>
                                    <td><?php echo $org_name; ?></td>
                                    <td><?php echo $prj_nm; ?></td>
                                    <td><?php echo $subprj_nm; ?></td>
                                    <td><?php echo $created_byName; ?></td>
                                    <td><?php echo $stat; ?></td>
                                    <td><?php echo $data; ?></td>

                                </tr>
                        <?php
                                $i++;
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

    $mpdf->Output('cmc_procrument' . '.pdf', 'D');
}
?>