<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once("../../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: 600;">
        <h2 align="center">Job Order Status Report </h2>
    </div>');
$mpdf->setFooter('{PAGENO}');

$action = $_REQUEST['action'];
if ($action == "job_status") {

    $wherecon = "";
    $wherecon1 = "";
   
    // $creator = $_REQUEST['creator'];
    $vendor_name = $_REQUEST['vendor_name'];
    $project = $_REQUEST['project'];
    $subproject = $_REQUEST['subproject'];
    $job_id = $_REQUEST['job_id'];
    $from_dt = $_REQUEST['from_dt'];
    $to_dt = $_REQUEST['to_dt'];
    $searchall = trim($_REQUEST['search_input_all']);
    $tab_listdata =  $_REQUEST['tab_listdata'];

    if ($vendor_name != "") {
        $wherecon .= " AND a.id = '$vendor_name'";
    }
    if ($project != "") {
        $wherecon .= " AND z.id ='$project'";
    }
    if ($subproject != "") {
        $wherecon .= " AND f.id ='$subproject'";
    }
    if ($job_id != "") {
        $wherecon .= " AND x.jon='$job_id'";
    }else {
        $wherecon .= "";
    }

  
    if ($from_dt != '' && $to_dt != '') {
        $fdt = date('Y-m-d', strtotime($from_dt));
        $tdt = date('Y-m-d', strtotime($to_dt));
        $wherecon .= " AND date(x.`jondt`) BETWEEN '" . $fdt . "' AND '" . $tdt . "'";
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
              $wherecon .= " AND (DATE(x.jondt) = '$searchall1')";

            $is_date = true;
            break;
        }
    }
    if (!$is_date) {

        $wherecon .= " AND (
                x.jon LIKE '%$searchall%' OR
                z.pname LIKE '%$searchall%' OR 
                f.spname LIKE '%$searchall%' OR 
                a.vendor_name LIKE '%$searchall%' OR   
                g.total_amnt LIKE '%$searchall%' 
                
            )";
    }
}

    if ($tab_listdata == "running") {
        $wherecon1 .= " AND x.`jo_status` ='0' ";

    } else if ($tab_listdata == "cancelled") {
        $wherecon1 .= " AND x.`jo_status` ='1' ";

    } else if ($tab_listdata == "closed") {
        $wherecon1 .= " AND x.`jo_status` ='2' ";

    } else if ($tab_listdata == "completed") {
        $wherecon1 .= "AND x.`jo_status` ='4' ";
    
    } else {
        $wherecon1 .= " AND x.`jo_status` ='0'";
    }
    if ($col == "" && $ord == "desc") {
        $order_by = "ORDER BY x.`id` desc";
    } else {
        $order_by = " ORDER BY " . $col . ' ' . $ord;
    }
    
    $query ="SELECT
    z.pname, 
    f.spname,
    a.vendor_name as vndrnm,
    g.total_amnt,
    x.*, 
    y.*
FROM 
    prj_joborder_req x 
    LEFT JOIN prj_joborder_req_dtls g ON x.uniqval = g.uniqcode  
    LEFT JOIN prj_dpr_subwork y ON x.jon = y.jo_no  
    LEFT JOIN prj_dpr_work w ON y.unique_id = w.unique_id
    LEFT JOIN prj_project z ON x.proj_id = z.id 
    LEFT JOIN prj_subproject f ON g.sub_proj_id = f.id 
    LEFT JOIN prj_vendor a ON x.vendor = a.id   
WHERE 
    first_stage_approve='1' 
    AND second_stage_approve='1' 
    AND jon!='' 
    $wherecon  $wherecon1   
    GROUP BY x.id DESC  "; 
    $result = mysqli_query($con, $query);
    if (!$result) {
        die('SQL Error: ' . mysqli_error($con));
    }

    // Generate PDF content
?>
    <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse; font-family: Arial; font-size: 11px;">
        <thead>
            <tr>
                    <th width="5%">SL.No</th>
                    <th width="10%">JO. Date</th>
                    <th width="10%">JO. No</th>
                    <th width="15%">Project</th>
                    <th width="15%">Sub Project</th>
                    <th width="15%">Vendor Name</th>
                    <th width="10%">Amount</th>
                    <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 1;
            while ($row = mysqli_fetch_object($result)) {
                $uniqval = $row->uniqval;
                $vnd_id =  $row->vendor;
                $ssq = mysqli_query($con, "SELECT sub_proj_id, SUM(total) as tot FROM prj_joborder_req_dtls WHERE uniqcode='$uniqval'");
                $ro = mysqli_fetch_object($ssq);
                $totval = $ro->tot;
                $subproj = $ro->sub_proj_id;

                $jon = $row->jon;
                  // Fetch work value from prj_dpr_subwork
                  $get_result = mysqli_query($con, "SELECT `work_value` FROM `prj_dpr_subwork` WHERE jo_no ='$jon'");
                  $get_data = mysqli_num_rows($get_result);
  
                  $val = "PENDING"; // Default status
  
                  if ($get_data > 0) {
                      $resw = mysqli_query($con, "SELECT COALESCE(SUM(`work_value`), 0) as work FROM `prj_dpr_subwork` WHERE `jo_no`='$jon'")
                          or die(mysqli_error($con));
                      $reswq = mysqli_fetch_object($resw);
                      $get_workv = $reswq->work;
  
                      // Determine job order status
                      // $val = ($get_workv == $totval) ? "COMPLETE" : "INPROGRESS";
                      if ($get_data > 0) {
                          if ($get_workv == $totval) {
                              $val = '<span style="color: green; font-weight: bold;">COMPLETE</span>';
                          } else {
                              $val = '<span style="color: orange; font-weight: bold;">INPROGRESS</span>';
                          }
                      }
                    } 
                  

                 echo'<tr>
                    <td>' . $i . '</td>  
                    <td>' . date('d-m-Y', strtotime($row->jondt)) . '</td>                  
                    <td>' . $jon . '</td>
                    <td>' . $row->pname . '</td>
                    <td>' . $row->spname . '</td>
                    <td>' . $row->vndrnm . '</td>
                    <td>' . $totval . '</td>

                   <td class="text-center">
                        ' . ($row->jo_status == '0' ? '<span style="color:rgb(30, 143, 54);">' . $val . '</span>' : 
                        ($row->jo_status == '1' ? '<span style="color:rgb(241, 62, 12);">Cancelled</span>' : 
                        ($row->jo_status == '2' ? '<span style="color:rgb(226, 19, 174);">Closed</span>' : 
                        ($row->jo_status == '4' ? '<span style="color:rgb(27, 14, 207);">Completed</span>' :
                         '<span style="color: #6c757d;">Unknown</span>')))) . '
                    </td>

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
    $mpdf->Output('Job_Order_Status.pdf', 'D');
}
?>