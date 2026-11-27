<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once("../../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="16" align="center">CMC Client Approval Details </h2>
        </div>');
$mpdf->setFooter('{PAGENO}');

$action = $_REQUEST['action'];
if ($action == "client_approval") {
    //print_r($_REQUEST); exit();
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $menuid = $_REQUEST['menuid'];
    $org = $_REQUEST['org'];
    $prj_id = $_REQUEST['p_id'];
    $subprj_id = $_REQUEST['sub_id'];
    $client_id = $_REQUEST['client_id'];
    $gst = $_REQUEST['gst'];
    $creator = $_REQUEST['created_id'];
    $from_dt = $_REQUEST['from_dt'];
    $to_dt = $_REQUEST['to_dt'];
    $sts = $_REQUEST['sts'];
    $searchall = trim($_REQUEST['searchall']);
    $tab_listdata =  $_REQUEST['tab_listdata'];

    // Construct WHERE clause
    $wherecon = "";
    $wherecon1 = "";

    if ($org != "") {
        $wherecon .= "AND o.organisation='$org' ";
    }
    if ($prj_id != "") {
        $wherecon .= "AND p.pname='$prj_id' ";
    } else if ($subprj_id != "") {
        $wherecon .= "AND sp.spname='$subprj_id' ";
    } else if ($client_id != "") {
        $wherecon .= "AND y.prmcontnm='$client_id' ";
    } else if ($gst != "") {
        $wherecon .= "AND y.gstin='$gst' ";
    } else if ($sts != "") {
        $wherecon .= "AND x.`approved_status`='$sts' ";
    } // created id 
    else if ($created_id != "") {
        $wherecon .= "AND x.create_by='$created_id' ";
    } else {
        $wherecon .= "";
    }

    // //-status
    // if ($sts != '') {
    //     if ($sts == '0') {
    //         $wherecon .= " AND x.approved_status IN ('0','2')";
    //     } else {
    //         $wherecon .= " AND x.approved_status='" . $sts . "'";
    //     }
    // }

    if ($from_dt != '' && $to_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $wherecon .= " AND date(x.`created_on`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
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
            $wherecon .= " AND (
                    o.organisation LIKE '%$searchall%' OR
                    p.pname LIKE '%$searchall%' OR 
                    sp.spname LIKE '%$searchall%' OR 
                    y.prmcontnm LIKE '%$searchall%' OR
                    m.fullname LIKE '%$searchall%' OR
                    y.biladd LIKE '%$searchall%' OR
                    y.gstin LIKE '%$searchall%' OR
                    y.mobileno LIKE '%$searchall%' OR
                    y.cusmail LIKE '%$searchall%'  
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
                            <th>SlNO</th>
                            <th>Organisation</th>
                            <th>Project</th>
                            <th>Sub-Project</th>
                            <th>Client Name</th>
                            <th>Address</th>
                            <th>GST IN</th>
                            <th>mobile No</th>
                            <th>Mail</th>
                            <th>Created By</th>
                            <th>Created On</th>
                            <th>Status</th>
                            <th>Status With</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // SQL Query
                        $test = "SELECT 
                                    x.*, x.id AS main_id,x.created_on AS create_date,
                                    y.prmcontnm, y.biladd, y.gstin, y.mobileno, y.cusmail,y.dsgntn,y.dprtmnt,
                                    p.pname,
                                    sp.spname,
                                    o.organisation,
                                    m.fullname
                                FROM 
                                    main_client_add x
                                LEFT JOIN 
                                fin_customers y ON x.client_id = y.id
                                LEFT JOIN 
                                `prj_project` p ON x.`project_id` = p.`id`
                                LEFT JOIN 
                                `prj_subproject` sp ON x.`subprj_id` = sp.`id`
                                LEFT JOIN 
                                `mstr_emp` m ON x.`create_by` = m.`id`
                                LEFT JOIN 
                                `prj_organisation` o ON p.ptype_org = o.id
                                WHERE x.`status` = '1' $wherecon $wherecon1  ORDER BY x.`id` DESC";

                        $result = mysqli_query($con, $test);
                        if (!$result) {
                            die('SQL Error: ' . mysqli_error($con));
                        }
                        $i = 1;
                        if (mysqli_num_rows($result) > 0) {
                            while ($fetchp = mysqli_fetch_object($result)) {
                                $main_id = $fetchp->main_id;
                                $org_name = $fetchp->organisation;
                                $created_byName = $fetchp->fullname;
                                $created_on = date('d-m-Y H:i:s', strtotime($fetchp->create_date));
                                $prj_id = $fetchp->project_id;
                                $subprj_id = $fetchp->subprj_id;
                                $created_by = $fetchp->create_by;
                                $prj_nm = $fetchp->pname;
                                $subprj_nm = $fetchp->spname;
                                $client_name = $fetchp->prmcontnm;
                                $bil_address = $fetchp->biladd;
                                $gstin = $fetchp->gstin;
                                $cusmail = $fetchp->cusmail;
                                $mobile_no = $fetchp->mobileno;
                                $approve_status = $fetchp->approved_status;
                                $approved_by = $fetchp->approved_by;
                                $stage_no = $fetchp->apprv_stage;

                                $histrytable = "main_client_aprrove"; //- history table 
                                $history_fornid = "prjm_id";
                                //$maintbl_id = $main_id; // - main table id
                                $histry_apvlid = "approve_by"; //= history table approve_status by id
                                $histry_act_status = 'status'; //= history table where approve_status status store
                                $histry_remrk = "remark"; //history table 
                                $stagenocol = "apvl_stage"; //- history table stage no
                                $request_amount = "";
                                $main_id_name = 'id';
                                $org_id = '';

                                $deptid = getdeptid($con, $created_by);
                                if ($approve_status == '0' || $approve_status == '2') {
                                    $data =  payliststatuswith($con, $menuid, $stage_no, $approve_status, $prj_id, $subprj_id, $deptid, "", $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol, $org_id);
                                } else {
                                    $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid);
                                }

                                if ($approve_status == '0') {
                                    $stat = 'Request Raised';
                                } else {
                                    $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                                }

                                $approver = checkbutton($con,  $menuid, $stage_no, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $histrytable, $history_fornid, $main_id, $histry_apvlid, $histry_act_status, $created_by, $stagenocol, $org_id);

                                $approvers_array = explode(',', $approver);

                                if ($tab_listdata == "recheck_tab" || $tab_listdata == "hold_tab") {
                        ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $org_name; ?></td>
                                        <td><?php echo $prj_nm; ?></td>
                                        <td><?php echo $subprj_nm; ?></td>
                                        <td><?php echo $client_name; ?></td>
                                        <td><?php echo $bil_address; ?></td>
                                        <td><?php echo $gstin; ?></td>
                                        <td><?php echo $mobile_no; ?></td>
                                        <td><?php echo $cusmail; ?></td>
                                        <td><?php echo $created_byName; ?></td>
                                        <td><?php echo $created_on; ?></td>
                                        <td><?php echo $stat; ?></td>
                                        <td><?php echo $data; ?></td>
                                    </tr>
                                    <?php

                                } else {
                                    if (in_array($sessionid, $approvers_array)) {
                                    ?>
                                        <tr>
                                            <td><?php echo $i++;?></td>
                                            <td><?php echo $org_name; ?></td>
                                            <td><?php echo $prj_nm; ?></td>
                                            <td><?php echo $subprj_nm; ?></td>
                                            <td><?php echo $client_name; ?></td>
                                            <td><?php echo $bil_address; ?></td>
                                            <td><?php echo $gstin; ?></td>
                                            <td><?php echo $mobile_no; ?></td>
                                            <td><?php echo $cusmail; ?></td>
                                            <td><?php echo $created_byName; ?></td>
                                            <td><?php echo $created_on; ?></td>
                                            <td><?php echo $stat; ?></td>
                                            <td><?php echo $data; ?></td>
                                        </tr>
                               <?php
                                   
                                  }
                                }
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

    $mpdf->Output('CMC_Client_Approval' . '.pdf', 'D');
}
?>