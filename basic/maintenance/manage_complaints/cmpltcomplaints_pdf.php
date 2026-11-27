<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once("../../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: 600;">
        <h2 align="center">Completed Complaints </h2>
    </div>');
$mpdf->setFooter('{PAGENO}');
$sessionid = $_SESSION['ERP_SESS_ID'];
$action = $_REQUEST['action'];
if ($action == "cmpltcomplaints") {

    $wherecon = "";
    $wherecon1 = "";
   
    $cmplnt_assignto = $_REQUEST['cmplnt_assignto'];
    $comp_type = $_REQUEST['comp_type'];
    $ticket_num = $_REQUEST['ticket_num'];
    $prj_id = $_REQUEST['project'];
    $subprj_id = $_REQUEST['subproject'];
    $created_id = $_REQUEST['created_id'];
    $from_dt = $_REQUEST['from_dt'];
    $to_dt = $_REQUEST['to_dt'];
    $sts = $_REQUEST['sts'];
    $searchall = trim($_REQUEST['searchall']);
    $tab_listdata =  $_REQUEST['tab_listdata'];

    if ($ticket_num != "") {
        $wherecon .= "AND x.ticket_number = '$ticket_num'";
        // echo  $wherecon;
    } else if (!empty($cmplnt_assignto)) {
        $safe_id = addslashes($cmplnt_assignto);  // addslashes() escapes any special characters (like ', ", \, or NULL)
          $wherecon .= " AND x.ticket_number IN (
              SELECT ticket_number FROM main_complaints_assigned_to 
              WHERE cmplnt_assignedto = '$safe_id'
          )";
  }else if ($comp_type != "") {
        $wherecon .= "AND b.cname='$comp_type' ";
    } else if ($prj_id != "") {
        $wherecon .= "AND y.pname='$prj_id' ";
    } else if ($subprj_id != "") {
        $wherecon .= "AND c.spname='$subprj_id' ";
    }
    
    // created id 
    else if ($created_id != "") {
        $wherecon .= "AND x.complaintby_id='$created_id' ";
    } else {
        $wherecon .= "";
        //echo  $wherecon;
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
                $wherecon .= " AND date(x.`created_on`) = '" . $searchall1 . "'";
                $is_date = true;
                break;
            }
        }
        if (!$is_date) {
            // Check if the input is a number with commas (e.g., 195,000.00)
            // Treat as a text search if not a number
            $wherecon .= " AND (
                    x.complaint_by LIKE '%$searchall%' OR
                    ms.fullname LIKE '%$searchall%' OR
                    x.ticket_number LIKE '%$searchall%' OR
                    y.pname LIKE '%$searchall%' OR 
                    c.spname LIKE '%$searchall%' OR 
                    b.cname LIKE '%$searchall%' 
                   
                )";
                 
    }
}
    
    $query ="SELECT 
    x.*,  
    a.cmplnt_assignedto,
    y.pname, 
    z.sname, 
    c.spname, 
    b.cname, 
    m.fullname AS complaint_by_name,
    GROUP_CONCAT(DISTINCT ms.fullname SEPARATOR ', ') AS assigned_to_names
FROM main_complaints x
LEFT JOIN prj_project y ON x.costcent = y.id
LEFT JOIN mstr_status z ON x.complaint_status = z.id
LEFT JOIN prj_subproject c ON x.sub_proj = c.id
LEFT JOIN main_complain_mstr b ON x.cid = b.id
LEFT JOIN mstr_emp m ON x.complaintby_id = m.id
LEFT JOIN main_complaints_assigned_to a ON x.ticket_number = a.ticket_number
LEFT JOIN mstr_emp ms ON a.cmplnt_assignedto = ms.id
WHERE x.status = '1' AND x.`complaint_status` IN (4,5) AND x.ticket_number IN (
SELECT ticket_number FROM main_complaints_assigned_to 
WHERE cmplnt_assignedto = '$sessionid') $wherecon 
    GROUP BY x.id ORDER BY x.id DESC  "; 

    $result = mysqli_query($con, $query);
    if (!$result) {
        die('SQL Error: ' . mysqli_error($con));
    }

    // Generate PDF content
?>
    <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse; font-family: Arial; font-size: 11px;">
        <thead>
            <tr>
                <th>SlNo</th>
                <th>Created By</th>
                <th>Assigned To</th>
                <th>Ticket Number</th>
                <th>Project Name</th>
                <th>SubProject Name</th>
                <th>Registered Date</th>
                <th>Complain Type</th>
                <th>Status</th>
                <th>Closing Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 1;
            while ($fetchp = mysqli_fetch_object($result)) {
                $main_id = $fetchp->main_id;
                $ticket_number = $fetchp->ticket_number;
                $cmplnt_assignedto = $fetchp->assigned_to_names;
                $prj_nm = $fetchp->pname;
                $subprj_nm = $fetchp->spname;
                $complaint_by = $fetchp->complaint_by_name;
                 $created_on = date('d-m-Y H:i:s A', strtotime($fetchp->created_on));
                $cname = $fetchp->cname;
                $status = $fetchp->sname;
                // $created_on = $fetchp->created_on;
                // echo  $created_on;exit;
                
               $tktexist = mysqli_query($con, "SELECT ticket_number FROM main_sitereports WHERE ticket_number='$fetchp->ticket_number'");
               $cnttkt = mysqli_num_rows($tktexist);
               $delay_status = '';
               
               if ($cnttkt > 0) {
                   $fthclsdt = mysqli_query($con, "SELECT created_on FROM main_sitereports WHERE ticket_number='$fetchp->ticket_number' AND complaint_status IN (1,2,3,6) ORDER BY created_on DESC");
                   $getclsdt = mysqli_fetch_object($fthclsdt);
                   $count = mysqli_num_rows($fthclsdt);
               
                   if ($count >= 1) {
                       $close = date("Y-m-d", strtotime($fetchp->closedt));
                       $current = date("Y-m-d");
               
                       if ($current > $close) {
                           $diffcal = date_diff(date_create($current), date_create($close));
                           $differ = $diffcal->format("%a");
                           $delay_status = "<span style='color: #d61818; font-weight: bold;'>$differ Days (Delayed)</span>";
                       } else {
                           $delay_status = "<span style='color: #1eb575; font-weight: bold;'>On Time</span>";
                       }
                   }
               } else {
                   $clsdt = date("Y-m-d", strtotime($fetchp->closedt));
                   $crntdt = date("Y-m-d");
               
                   if ($crntdt > $clsdt) {
                       $dtdiff = date_diff(date_create($crntdt), date_create($clsdt));
                       $difference = $dtdiff->format("%a");
                       $delay_status = "<span style='color: #d61818; font-weight: bold;'>$difference Days (Delayed)</span>";
                   } else {
                       $delay_status = "<span style='color: #1eb575; font-weight: bold;'>On Time</span>";
                   }
               }
                 echo'<tr>
                        <td>' . $i . '</td>
                        <td>' . $complaint_by . '</td>
                        <td>' . $cmplnt_assignedto . '</td>
                        <td>' . $ticket_number . '</td>
                        <td>' . $prj_nm . '</td>
                        <td>' . $subprj_nm . '</td>
                        <td>' . $created_on . '</td>
                        <td>' . $cname . '</td>
                        <td><span style="color:red;">' . $status . '</span></td>
                        <td>' . $delay_status . '</td>
                       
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
    $mpdf->Output('completed_complaints.pdf', 'D');
}
?>