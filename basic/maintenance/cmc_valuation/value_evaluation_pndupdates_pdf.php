<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once("../../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="16" align="center">CMC Valuation Pending Updates </h2>
        </div>');
$mpdf->setFooter('{PAGENO}');
$sessionid = $_SESSION['ERP_SESS_ID'];
$action = $_REQUEST['action'];
if ($action == "valuation_updates") {
    //print_r($_REQUEST); exit();
    $org_id = $_REQUEST['org_id'];
    $prj_id = $_REQUEST['p_id'];
    $subprj_id = $_REQUEST['sub_id'];
    $bill_id = $_REQUEST['bill_id'];
    $created_id = $_REQUEST['created_id'];
    $from_dt = $_REQUEST['from_dt'];
    $to_dt = $_REQUEST['to_dt'];
    $sts = $_REQUEST['sts'];
    $searchall = trim($_REQUEST['searchall']);
    $tab_listdata =  $_REQUEST['tab_listdata'];

    if ($org_id != "") {
        $wherecon .= "AND o.id='$org_id' ";
    } else if ($prj_id != "") {
        $wherecon .= "AND p.id='$prj_id' ";
    } else if ($subprj_id != "") {
        $wherecon .= "AND sp.id='$subprj_id' ";
    } else if ($bill_id != "") {
        $wherecon .= "AND x.id='$bill_id' ";
    }else if ($created_id != "") {
        $wherecon .= "AND x.create_by='$created_id' ";
    } else {
        $wherecon .= "";
    }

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
                    x.main_bill_name LIKE '%$searchall%' OR
                    m.fullname LIKE '%$searchall%' OR
                    x.main_vlu LIKE '%$searchall%' OR
                    x.main_gst LIKE '%$searchall%' OR
                    x.main_basic LIKE '%$searchall%' OR
                    x.main_gst_val LIKE '%$searchall%' OR
                    x.main_time LIKE '%$searchall%'
                )";
        }
    }
?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr>
                            <th class="text-center">SlNO</th>
                            <th class="text-center">Created On</th>
                            <th class="text-center">Created By</th>
                            <th class="text-center">Organisation</th>
                            <th class="text-center">Project</th>
                            <th class="text-center">SubProject</th>
                            <th class="text-center">CMC Value</th>
                            <th class="text-center">GST</th>
                            <th class="text-center">Basic Value</th>
                            <th class="text-center">GST Value</th>
                            <th class="text-center">SMC Per</th>
                            <th class="text-center">Billing Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // SQL Query
                        $test = "SELECT x.*, x.id as main_id, p.pname, sp.spname, m.fullname, o.organisation
                                        FROM 
                                            prj_valuation x 
                                        LEFT JOIN 
                                            prj_project p ON x.project_id = p.id
                                        LEFT JOIN 
                                            prj_subproject sp ON x.subprj_id = sp.id
                                        LEFT JOIN 
                                            mstr_emp m ON x.created_by = m.id
                                        LEFT JOIN 
                                            prj_organisation o ON p.ptype_org = o.id
                                    
                                        WHERE  
                                            x.maintenance = 'Yes' 
                                            AND p.ptype = 'EPC' 
                                            AND p.status = '1' 
                                            AND sp.status = '1' 
                                            AND x.approve_status = '1' 
                                         $wherecon ORDER BY x.`id` DESC";

                        $result = mysqli_query($con, $test);
                        if (!$result) {
                            die('SQL Error: ' . mysqli_error($con));
                        }
                        $i = 1;
                        if (mysqli_num_rows($result) > 0) {
                            while ($fetchp = mysqli_fetch_object($result)) {
                                $main_id = $fetchp->main_id;
                                $created_on = date('d-m-Y H:i:s A', strtotime($fetchp->created_on));
                                $org_name = $fetchp->organisation;
                                $prj_id = $fetchp->project_id;
                                $subprj_id = $fetchp->subprj_id;
                                $prj_nm = $fetchp->pname;
                                $subprj_nm = $fetchp->spname;
                                $created_by = $fetchp->created_by;
                                $main_vlu = $fetchp->main_vlu;
                                $main_gst = $fetchp->main_gst;
                                $main_basic = $fetchp->main_basic;
                                $main_gst_val = $fetchp->main_gst_val;
                                $main_time = $fetchp->main_time;
                                $main_bill_name = $fetchp->main_bill_name;
                                $created_byName = $fetchp->fullname;

                                $approve_status = $fetchp->approve_status;
                                $stage_no = $fetchp->apprv_stage;

                        ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $created_on; ?></td>
                                    <td><?php echo $created_byName; ?></td>
                                    <td><?php echo $org_name; ?></td>
                                    <td><?php echo $prj_nm; ?></td>
                                    <td><?php echo $subprj_nm; ?></td>
                                    <td><?php echo $main_vlu; ?></td>
                                    <td><?php echo $main_gst . '%'; ?></td>
                                    <td><?php echo $main_basic; ?></td>
                                    <td><?php echo $main_gst_val; ?></td>
                                    <td><?php echo $main_time; ?></td>
                                    <td><?php echo $main_bill_name; ?></td>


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
    $mpdf->Output('cmc_valuation_Pending.pdf', 'D');
}
?>