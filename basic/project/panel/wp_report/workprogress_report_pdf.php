<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include_once("../../../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: 600;">
        <h2 align="center">Work Progress Report </h2>
    </div>');
$mpdf->setFooter('{PAGENO}');

$action = $_REQUEST['action'];
if ($action == "wp_report") {

    $wherecon = "";
    $wherecon1 = "";
   
    // $creator = $_REQUEST['creator'];
    $vendor_name = $_REQUEST['vendor_name'];
    $project = $_REQUEST['project'];
    $subproject = $_REQUEST['subproject'];
    $job_id = $_REQUEST['job_id'];
    $dist_name = $_REQUEST['dist_name'];
    $habitat_name = $_REQUEST['habitat_name'];
    $from_dt = $_REQUEST['from_dt'];
    $to_dt = $_REQUEST['to_dt'];
    $searchall = trim($_REQUEST['search_input_all']);
    $tab_listdata =  $_REQUEST['tab_listdata'];


    if ($vendor_name != "") {
        $wherecon .= "AND a.id = '$vendor_name'";
    } else if ($project != "") {
        $wherecon .= "AND z.id ='$project'";
    } else if ($subproject != "") {
        $wherecon .= "AND f.id ='$subproject'";
    } else if ($job_id != "") {
        $wherecon .= "AND t.id='$job_id' ";
    } else if ($dist_name != "") {
        $wherecon .= "AND h.id='$dist_name' ";
    } else if ($habitat_name != "") {
        $wherecon .= "AND y.habitat='$habitat_name' ";
    } else {
        $wherecon .= "";
    }

    //  //-status
    //  if ($sts != '') {
    //     if ($sts == '0') {
    //         $wherecon .= " AND x.approve_status IN ('0','2')";
    //     } else {
    //         $wherecon .= " AND x.approve_status='" . $sts . "'";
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
                $wherecon .= " AND (DATE(x.created_on) = '" . $searchall1 . "' 
                 OR DATE(k.dpr_date) = '" . $searchall1 . "')";
            
                $is_date = true;
                break;
            }
        }

        if (!$is_date) {

            $wherecon .= " AND (
                        z.pname LIKE '%$searchall%' OR 
                        f.spname LIKE '%$searchall%' OR 
                        k.dpr_date LIKE '%$searchall%' OR 
                        h.distname LIKE '%$searchall%' OR
                        y.habitat LIKE '%$searchall%' OR
                        x.created_on LIKE '%$searchall%' OR   
                        d.fullname LIKE '%$searchall%' OR   
                        a.vendor_name LIKE '%$searchall%' OR   
                        y.jo_no LIKE '%$searchall%' OR   
                        e.uom LIKE '%$searchall%' OR   
                        e.alias_name LIKE '%$searchall%' OR 
                        y.cmplt_unit LIKE '%$searchall%' OR     
                        y.total_unit LIKE '%$searchall%' OR        
                        y.work_value LIKE '%$searchall%'    
               )";
        } 
    }

    // Tab-specific condition

    if ($tab_listdata == "pending_tab") {

        $wherecon1 .= " AND x.`approve`='0'";
    } else {
        $wherecon1 .= " AND x.`approve`='1'";
    }

    // Execute Query
     $query = "SELECT DISTINCT 
                        z.pname, 
                        f.spname, 
                        e.alias_name, 
                        e.uom, 
                        x.created_on AS report_date, 
                        d.fullname, 
                        a.vendor_name AS vanm, 
                         
                        k.dpr_date, 
                        h.distname, 
                        y.* 
                            FROM 
                                prj_dpr_work x 
                                LEFT JOIN prj_dpr_subwork y ON x.unique_id = y.unique_id 
                                LEFT JOIN prj_dpr k ON x.last_dpr_id = k.id 
                                LEFT JOIN prj_district h ON y.did = h.id 
                                LEFT JOIN prj_project z ON y.project_name = z.id 
                                LEFT JOIN mstr_emp d ON x.report_submit_by = d.id 
                                LEFT JOIN prj_subproject f ON y.sub_prj_id = f.id 
                                LEFT JOIN prj_vendor a ON y.vendor_name = a.id 
                                LEFT JOIN prj_sub_bms e ON y.sub_work = e.id 
                                LEFT JOIN prj_joborder_req t ON y.jo_no = t.jon 
                            WHERE 
                                x.status = '1'   $wherecon  $wherecon1 ORDER BY x.id DESC ";



    $result = mysqli_query($con, $query);
    if (!$result) {
        die('SQL Error: ' . mysqli_error($con));
    }

    // Generate PDF content
?>
    <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse; font-family: Arial; font-size: 11px;">
        <thead>
            <tr>
                <th>Sl.no</th>
                <th>DPR Date</th>
                <th>Creation Date</th>
                <th>Employee Name</th>
                <th>Project</th>
                <th>Sub Project</th>
                <th>District</th>
                <th>Site / Habitat Name</th>
                <th>vendor</th>
                <th>jobno</th>
                <th>work type</th>
                <th>UOM</th>
                <th>No Of Labor Used</th>
                <th>Assign Qty</th>
                <th>Unit Rate</th>
                <th>Complete Qty</th>
                <th>acv %</th>
                <th>acv amount</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 1;
            while ($fetchp = mysqli_fetch_object($result)) {

                echo '<tr>
                <td>'.$i.'</td>
                <td>' . date('d-m-Y', strtotime($fetchp->dpr_date)) . '</td>
                <td>' . date('d-m-Y H:i:s A', strtotime($fetchp->report_date)) . '</td>
                <td>'.$fetchp->fullname.'</td>
                <td>'.$fetchp->pname.'</td>
                <td>'.$fetchp->spname.'</td>
                <td>'.$fetchp->distname.'</td>
                <td>'.$fetchp->habitat.'</td>
                <td>'.$fetchp->vanm.'</td>
                <td>'.$fetchp->jo_no.'</td>
                <td>'.$fetchp->alias_name.'</td>
                <td>'.$fetchp->uom.'</td>
                <td>'.$fetchp->no_of_labour.'</td>
         <td>';
    
 $qry = mysqli_query($con, "SELECT SUM(y.`qty`) as asqty FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y WHERE x.`vendor_id` =  '$fetchp->vendor_name' AND x.`unique_id` = y.`unique_id` AND y.`habitat` = '$fetchp->habitat' AND y.`bms` = '$fetchp->sub_work' and x.`vendor_jo`='$fetchp->jo_no' ");
    $ftch_qry = mysqli_fetch_object($qry);
    echo $ftch_qry->asqty;

echo'</td>
    <td>';

    $selb = "SELECT y.`total`, y.`qty` FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y WHERE x.`jon` = '$fetchp->jo_no' AND x.`uniqval` = y.`uniqcode` AND y.`bm` ='$fetchp->sub_work' AND x.`first_stage_approve` = '1' AND x.`second_stage_approve` = '1'";
    $resb = mysqli_query($con, $selb);
    $fetc = mysqli_fetch_object($resb);
    echo $fetc->total / $fetc->qty;

    echo '</td>
    <td>'.$fetchp->wrkng_unit.'</td>
    <td>'.$fetchp->work_percent.'</td>
    <td>';

    $wrkvalqry = mysqli_query($con, "SELECT SUM(a.work_value) as work_value FROM prj_dpr_subwork a WHERE a.sub_work='$fetchp->sub_work' AND a.jo_no='$fetchp->jo_no' AND a.status='1' AND a.activity LIKE '%Completed%' ");
    $wrkvalress = mysqli_fetch_assoc($wrkvalqry);
    $avwrkval = $wrkvalress['work_value'];

    if (is_null($avwrkval)) {
        $wrkvalqry2 = mysqli_query($con, "SELECT SUM(a.work_value) as work_value FROM prj_dpr_subwork a WHERE a.sub_work='$fetchp->sub_work' AND a.jo_no='$fetchp->jo_no' AND a.status='1' ");
        $wrkvalress2 = mysqli_fetch_assoc($wrkvalqry2);
        $avwrkval = $wrkvalress2['work_value'];
    }

    echo $fetchp->work_value;

    echo '</td>
    <td>'.$fetchp->work_remark.'</td>
</tr>';

                $i++;
            }
            ?>
        </tbody>
    </table>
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
   
    // send the captured HTML from the output buffer to the mPDF class for processing.
    $mpdf->WriteHTML($html, 2);
    // D is for download, I is for browser output, F is for local save, S is to return as string.
    $mpdf->Output('WP_report.pdf', 'D');
}
?>