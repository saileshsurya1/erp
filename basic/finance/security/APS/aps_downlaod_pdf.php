<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../mpdf/mpdf/mpdf.php');

$mpdf = new mPDF(
    'c',    // mode - default ''
    'A4-L',    // format - A4, for example, default ''
    11,     // font size - default 0
    'Arial',    // default font family
    15,    // margin_left
    15,    // margin right
    15,    // margin top
    15,    // margin bottom
    5,     // margin header
    5,     // margin footer
    'L'
);
$mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: 600;">
        <h2 colspan="16" align="center">ALL Bank Limit</h2>
    </div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');
ob_start();

?>
<?php

      
$date1 = $_GET['from_date'];
$date2 = $_GET['to_date'];
$tabid = $_GET['id']; // corresponds to 'tabid' in JS
$session_id = $_GET['sesid']; // corresponds to 'session_id' in JS
$tend = $_GET['tend']; // corresponds to 'tend' in JS
$state = $_GET['state']; //die;
$dept = $_GET['dept']; // corresponds to 'dept' in JS
$org = $_GET['organz']; 
$aps_amnt = $_GET['aps_amnt']; // corresponds to 'aps_amnt' in JS
$return_dt = $_GET['return_dt']; // corresponds to 'return_dt' in JS
$status = $_GET['status']; 
$altbsurch = $_GET['altbsurch']; //die;// corresponds to 'altbsurch' in JS
$emp_name = $_GET['raised']; ;
$aps_no = $_GET['aps_id']; 
$pg_type = $_POST['pg_type'];



if($date1 != '' && $date2 != ''){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND CAST(x.`apsd_dt` AS DATE) >= '$date1' AND CAST(x.`return_dt` AS DATE) <= '$date2' ";

}else if($date1){
    $date1 = date("Y-m-d", strtotime($_GET['from_date']));
    $dates .="  AND DATE(x.`apsd_dt`) = '$date1' ";
}else if($date2){
    $date2 = date("Y-m-d", strtotime($_GET['to_date']));
    $dates .="  AND DATE(x.`return_dt`) = '$date2' ";
}else{
    $dates = "";
}
if ($status != '') {
  if ($status == '0') {
      $query = " AND (x.`status` LIKE '%0%' OR x.`status` LIKE '%2%') ";
  } else {
      $query = " AND x.`status` LIKE '%$status%' ";
  }
}
   
     $search .= "AND o.`id` LIKE '%$org%' AND d.`id` LIKE '%$dept%' AND x.`id` LIKE '%$aps_no%' AND t.`id` LIKE '%$tend%' AND x.`created_by` LIKE '%$emp_name%' AND x.`state_aps` LIKE '%$state%' AND x.`status` LIKE '%$status%' $query";

     $search_2 .= " AND (DATE_FORMAT(x.`apsd_dt`, '%d-%m-%Y') LIKE '%$altbsurch%' OR " .
     "DATE_FORMAT(x.`return_dt`, '%d-%m-%Y') LIKE '%$altbsurch%' OR " .
     "CONCAT('aps', x.`id`) LIKE '%$altbsurch%' OR " .
     "t.`id` LIKE '%$altbsurch%' OR " .
     "t.`order_entry_id` LIKE '%$altbsurch%' OR " .  // Added tender column search
     "x.`created_by` LIKE '%$altbsurch%' OR " .
     "s.`sname` LIKE '%$altbsurch%' OR " .
     "x.`status` LIKE '%$altbsurch%' OR " .
     "o.`organisation` LIKE '%$altbsurch%' OR " .
     "m.`fullname` LIKE '%$altbsurch%')";

   


if($tabid == '10'){    

    $result = mysqli_query($con, "SELECT x.*,x.id as main_id,y.*,m.fullname, o.organisation, d.department, s.sname ,t.`order_entry_id` FROM fin_apsdtls AS x INNER JOIN mstr_emp AS m ON x.created_by = m.id INNER JOIN fin_apsapndtls y ON x.id = y.aps_id INNER JOIN prj_organisation AS o ON o.id = x.orgnstion INNER JOIN tend_loi AS t ON t.id = x.aps_tender_no INNER JOIN tend_department AS d ON d.id = x.dept_aps INNER JOIN prj_state AS s ON s.id = x.state_aps WHERE x.status != '10' $dates $search $search_2 GROUP BY x.id DESC");
}
else if($tabid == '0'){
   
    $result = mysqli_query($con, "SELECT x.*,y.*,m.fullname,y.*, o.organisation, d.department, s.sname ,t.`order_entry_id` FROM fin_apsdtls AS x INNER JOIN mstr_emp AS m ON x.created_by = m.id INNER JOIN fin_apsapndtls y ON x.id = y.aps_id INNER JOIN prj_organisation AS o ON o.id = x.orgnstion INNER JOIN tend_loi AS t ON t.id = x.aps_tender_no INNER JOIN tend_department AS d ON d.id = x.dept_aps INNER JOIN prj_state AS s ON s.id = x.state_aps where (x.status = '0' OR x.status = '2') $dates $search $search_2 GROUP BY x.id DESC");
}else if($tabid == '1'){
    $result = mysqli_query($con, "SELECT x.*,x.id as main_id,y.*,m.fullname,y.*, o.organisation, d.department, s.sname , t.`order_entry_id`FROM fin_apsdtls AS x INNER JOIN mstr_emp AS m ON x.created_by = m.id INNER JOIN fin_apsapndtls y ON x.id = y.aps_id INNER JOIN prj_organisation AS o ON o.id = x.orgnstion INNER JOIN tend_loi AS t ON t.id = x.aps_tender_no INNER JOIN tend_department AS d ON d.id = x.dept_aps INNER JOIN prj_state AS s ON s.id = x.state_aps where x.stage_no = '1' $condition $dates $search $search_2 GROUP BY x.id DESC");
}else if($tabid == '6'){
    $result = mysqli_query($con, "SELECT SELECT x.*,x.id as main_id,y.*,m.fullname,y.*, o.organisation, d.department, s.sname ,t.`order_entry_id` FROM fin_apsdtls AS x INNER JOIN mstr_emp AS m ON x.created_by = m.id INNER JOIN fin_apsapndtls y ON x.id = y.aps_id INNER JOIN prj_organisation AS o ON o.id = x.orgnstion INNER JOIN tend_loi AS t ON t.id = x.aps_tender_no INNER JOIN tend_department AS d ON d.id = x.dept_aps INNER JOIN prj_state AS s ON s.id = x.state_aps where x.status = '6' $condition $dates $search $search_2 GROUP BY x.id DESC");
}else if($tabid == '3'){
 
    $result = mysqli_query($con, "SELECT y.*,x.*,x.id as main_id,m.fullname, o.organisation, d.department, s.sname , t.`order_entry_id` FROM fin_apsdtls AS x INNER JOIN mstr_emp AS m ON x.created_by = m.id INNER JOIN prj_organisation AS o ON o.id = x.orgnstion INNER JOIN tend_loi AS t ON t.id = x.aps_tender_no INNER JOIN tend_department AS d ON d.id = x.dept_aps INNER JOIN prj_state AS s ON s.id = x.state_aps INNER JOIN fin_apsapndtls y ON x.id = y.aps_id where x.status = '3'  $condition $dates $search $search_2 GROUP BY x.id DESC");
}else if($tabid == '4'){

 
    $result = mysqli_query($con, "SELECT y.*,x.*,x.id as main_id,m.fullname , o.organisation,d.department,t.`order_entry_id`,s.sname, h.aps_id , h.check_status, h.created_by as hc_by FROM fin_apsdtls as x INNER JOIN fin_aps_enquiry_msgs as h ON x.id = h.aps_id INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN prj_organisation o ON o.id = x.orgnstion INNER JOIN prj_state s ON s.id = x.state_aps INNER JOIN tend_loi t ON t.id = x.aps_tender_no INNER JOIN tend_department d ON d.id = x.dept_aps INNER JOIN fin_apsapndtls y ON x.id = y.aps_id where x.status = '4' AND h.check_status = '4' AND h.created_by ='" . $sesid . "' $dates $search $search_2 GROUP BY x.id DESC");
}


$total_data = mysqli_num_rows($result);
?>
<table>
<thead> 
                       
<tr class="bg-dark">
    <th class="text-center" id="sl_no">Sl No.</th>
    <th id="aps_id" class="text-center">APS NO.</th>
    <th class="text-center" id="organz">Organisation</th>
    <th class="text-center" id="tend">Tender No</th>
    <th class="text-center" id="state">State</th>
    <th class="text-center" id="dept">Dept</th>
    <th class="text-center" id="aps_amnt">Amount</th>
    <th class="text-center" id="aps_dt">APS Date</th>
    <th class="text-center" id="return_dt">Returnable Date</th>
    <th class="text-center" id="raised">Raised By</th>
    <th class="text-center" id="status">Status</th>
    <th class="text-center" id="aprov_sts">Status Details</th>
    <th class="text-center">Security Details</th>
</tr>
</thead>
<?php
if ($total_data == 0) // Set For Record Not Found 
{
    $Error_message = "NO RECORDS FOUND.";
}
      if ($total_data > 0) {
            $i =  1;
            while ($fetch = mysqli_fetch_object($result)) {
                  $stat = $fetch->status;
                  $stage_no = $fetch->stage_no;
                  $dt = $fetch->created_on;
                  $datefomat = getdateformat($con); //D-M-Y
                  $dts = date($datefomat, strtotime($dt));
                  $table = "fin_aps_enquiry_msgs";
                  $fieldname = "aps_id";
                  $refid = $fetch->aps_id;//die;
                  $refcolmn = "check_status";
                  $empid = $fetch->created_by;
                  $deptid = getdeptid($con, $empid);
                  $approver_array = [];
                  $project_id = '';
                  $subproj_id = '';
                  $request_amount = $fetch->aps_amnt;
                  $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                  $approver_array[] = $employeeid;
                  /* function to get status */
                  $getfield = "remark";
                  $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                  $ff="SELECT " . $getfield . " as remark," . $refcolmn . " as status FROM " . $table . "  WHERE " . $fieldname . "= " . $refid . " AND " . $refcolmn . " != '10'  ORDER BY id DESC LIMIT 1";

                  $last_id = $parent_id;
                       
                 
    

                  $color = 'color:green';
                 
                  /* function to get next approver */
                  if ($stat == 1) {
                
                  $data = statuswithother($con, 'fin_aps_enquiry_msgs', 'aps_id', $fetch->id, $stat, 'created_by');
                        $badgeClass = 'badgeapproved';
                        $bgColor = '#4ee1043d';
                        $fontColor = '#419f0f';
                        $color1 = 'primary';
                  } elseif ($stat == 0 || $stat == 2) {
                        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                        $badgeClass = 'badgepending';
                        $bgColor = '#fbb10f3d';
                        $fontColor = '#cf8e09';
                        $color1 = '#e8a807';
                  } elseif ($stat == 6) {
                        $data = statuswithother($con, 'fin_aps_enquiry_msgs', 'aps_id', $fetch->id, $stat, 'created_by');
                        $badgeClass = 'badgecancelled';
                        $bgColor = '#f5c0cd';
                        $fontColor = '#ed063ed6';
                        $color1 = 'red';
                  } elseif ($stat == 4) {
                        $data = statuswithother($con, 'fin_aps_enquiry_msgs', 'aps_id', $fetch->id, $stat, 'created_by');
                        $badgeClass = 'badgereview';
                        $bgColor = '#e7e7ff';
                        $fontColor = '#696cff';
                        $color1 = 'blue';
                  } elseif ($stat == 3) {
                        $data = statuswithother($con, 'fin_aps_enquiry_msgs', 'aps_id', $fetch->id, $stat, 'created_by');
                        $badgeClass = 'badgereview';
                        $bgColor = '#ffbe93';
                        $fontColor = '#a74402';
                        $color1 = '#fc5603';
                  }
                  if ($pg_type == 'pending') {
                      
                    $return_date = $fetch->return_dt;
                    $aps_datefomat = getdateformat($con); //D-M-Y
                    $aps_return_dt = date($aps_datefomat, strtotime($return_date));

                    
                   
                    $aps_apsd_dt = $fetch->apsd_dt;
                    $aps_apsd_datefomat = getdateformat($con); //D-M-Y
                    $apsd_dt = date($aps_apsd_datefomat, strtotime($aps_apsd_dt));

                    echo '<tr>';
                    echo '<td class="text-center">' . $i . '</td>';
                    echo '<td class="text-center">' . "aps" . $fetch->aps_id . '</td>';
                    echo '<td class="text-center">' . $fetch->organisation . '</td>';
                    echo '<td class="text-center">' . $fetch->order_entry_id . '</td>';
                    echo '<td class="text-center">' . $fetch->sname . '</td>';
                    echo '<td class="text-center">' . $fetch->department . '</td>';
                    echo '<td class="text-center">' . $fetch->aps_amnt . '</td>';
                    echo '<td class="text-center">' . $apsd_dt . '</td>';
                    echo '<td class="text-center">' . $aps_return_dt . '</td>';
                    echo '<td class="text-center">' . $fetch->fullname . '</td>';
                    echo '<td class="text-center"><span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span></td>';
                    echo '<td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>';
                    echo '<td class="text-center">';
                  
                    
                    echo '<div class="form-group">';
                    echo '<table class="table table-bordered">';
                    echo '<thead>
                            <tr>
                                <th>SL No.</th>
                                <th>Security Type</th>
                                <th>No.</th>
                                <th>Amount</th>
                                <th>Amount Used</th>
                                <th>Remaining Amount</th>
                            </tr>
                        </thead>';
                    
                    $sl = 1;
                    $slctapnd = mysqli_query($con, "SELECT * FROM `fin_apsapndtls` WHERE `aps_id`='$fetch->aps_id'");
                    $count_emda = mysqli_num_rows($slctapnd);
                    
                    if ($count_emda > 0) {
                        echo '<tbody>';
                        while ($fetchbgap = mysqli_fetch_object($slctapnd)) {
                            // Determine the document number based on security type
                            if ($fetchbgap->secrytpe == 'FD') {
                                $getdpr = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fetchbgap->docno_emd'");
                                $getnmdprts = mysqli_fetch_object($getdpr);
                                $accno = $getnmdprts->fd_no;
                            } elseif ($fetchbgap->secrytpe == 'BG') {
                                $getdpr = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$fetchbgap->docno_emd'");
                                $getnmdprts = mysqli_fetch_object($getdpr);
                                $accno = $getnmdprts->bgdoc_no;
                            } elseif ($fetchbgap->secrytpe == 'DD') {
                                $getdpr = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$fetchbgap->docno_emd'");
                                $getnmdprts = mysqli_fetch_object($getdpr);
                                $accno = $getnmdprts->dd_no;
                            } elseif (in_array($fetchbgap->secrytpe, ['TD', 'TC', 'RTGS', 'Others'])) {
                                $accno = $fetchbgap->docno_emd;
                            }
                    
                            // Determine amounts
                            $ammount = $fetchbgap->amtfd_emd;
                            $usedammount = ($fetchbgap->secrytpe == 'FD') ? $fetchbgap->fdamt_usdg : $ammount;
                            $amount_remain = ($fetchbgap->secrytpe == 'FD') ? $fetchbgap->ramtfd_emd : 0.00;
                    
                            // Output row
                            echo '<tr>';
                            echo '<td>' . $sl . '</td>';
                            echo '<td>' . $fetchbgap->secrytpe . '</td>';
                            echo '<td>' . $accno . '</td>';
                            echo '<td>' . $ammount . '</td>';
                            echo '<td>' . $usedammount . '</td>';
                            echo '<td>' . $amount_remain . '</td>';
                            echo '</tr>';
                    
                            $sl++;
                        }
                        echo '</tbody>';
                    }
                    
                    echo '</table>';
                    echo '</div>';
                    echo '</td>';
                    
                    echo '</td>';
                    echo '</tr>';
                    

                    $i++;
              } else {
                      
                        $return_date = $fetch->return_dt;
                        $aps_datefomat = getdateformat($con); //D-M-Y
                        $aps_return_dt = date($aps_datefomat, strtotime($return_date));

                        
                       
                        $aps_apsd_dt = $fetch->apsd_dt;
                        $aps_apsd_datefomat = getdateformat($con); //D-M-Y
                        $apsd_dt = date($aps_apsd_datefomat, strtotime($aps_apsd_dt));

                        echo '<tr>';
                        echo '<td class="text-center">' . $i . '</td>';
                        echo '<td class="text-center">' . "aps" . $fetch->aps_id . '</td>';
                        echo '<td class="text-center">' . $fetch->organisation . '</td>';
                        echo '<td class="text-center">' . $fetch->order_entry_id . '</td>';
                        echo '<td class="text-center">' . $fetch->sname . '</td>';
                        echo '<td class="text-center">' . $fetch->department . '</td>';
                        echo '<td class="text-center">' . $fetch->aps_amnt . '</td>';
                        echo '<td class="text-center">' . $apsd_dt . '</td>';
                        echo '<td class="text-center">' . $aps_return_dt . '</td>';
                        echo '<td class="text-center">' . $fetch->fullname . '</td>';
                        echo '<td class="text-center"><span class="' . $badgeClass . '" style="--bg-clr: ' . $bgColor . '; --font-clr-white-rglr: ' . $fontColor . '; --width100;">' . $status . '</span></td>';
                        echo '<td class="text-center"><font color="' . $color1 . '">' . $data . '</font></td>';
                        echo '<td class="text-center">';
                      
                        
                        echo '<div class="form-group">';
                        echo '<table class="table table-bordered">';
                        echo '<thead>
                                <tr>
                                    <th>SL No.</th>
                                    <th>Security Type</th>
                                    <th>No.</th>
                                    <th>Amount</th>
                                    <th>Amount Used</th>
                                    <th>Remaining Amount</th>
                                </tr>
                            </thead>';
                        
                        $sl = 1;
                        $slctapnd = mysqli_query($con, "SELECT * FROM `fin_apsapndtls` WHERE `aps_id`='$fetch->aps_id'");
                        $count_emda = mysqli_num_rows($slctapnd);
                        
                        if ($count_emda > 0) {
                            echo '<tbody>';
                            while ($fetchbgap = mysqli_fetch_object($slctapnd)) {
                                // Determine the document number based on security type
                                if ($fetchbgap->secrytpe == 'FD') {
                                    $getdpr = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fetchbgap->docno_emd'");
                                    $getnmdprts = mysqli_fetch_object($getdpr);
                                    $accno = $getnmdprts->fd_no;
                                } elseif ($fetchbgap->secrytpe == 'BG') {
                                    $getdpr = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$fetchbgap->docno_emd'");
                                    $getnmdprts = mysqli_fetch_object($getdpr);
                                    $accno = $getnmdprts->bgdoc_no;
                                } elseif ($fetchbgap->secrytpe == 'DD') {
                                    $getdpr = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$fetchbgap->docno_emd'");
                                    $getnmdprts = mysqli_fetch_object($getdpr);
                                    $accno = $getnmdprts->dd_no;
                                } elseif (in_array($fetchbgap->secrytpe, ['TD', 'TC', 'RTGS', 'Others'])) {
                                    $accno = $fetchbgap->docno_emd;
                                }
                        
                                // Determine amounts
                                $ammount = $fetchbgap->amtfd_emd;
                                $usedammount = ($fetchbgap->secrytpe == 'FD') ? $fetchbgap->fdamt_usdg : $ammount;
                                $amount_remain = ($fetchbgap->secrytpe == 'FD') ? $fetchbgap->ramtfd_emd : 0.00;
                        
                                // Output row
                                echo '<tr>';
                                echo '<td>' . $sl . '</td>';
                                echo '<td>' . $fetchbgap->secrytpe . '</td>';
                                echo '<td>' . $accno . '</td>';
                                echo '<td>' . $ammount . '</td>';
                                echo '<td>' . $usedammount . '</td>';
                                echo '<td>' . $amount_remain . '</td>';
                                echo '</tr>';
                        
                                $sl++;
                            }
                            echo '</tbody>';
                        }
                        
                        echo '</table>';
                        echo '</div>';
                        echo '</td>';
                        
                        echo '</td>';
                        echo '</tr>';
                        

                        $i++;
                  }
            }
      } else {
            $noRes = "No Records Found";
            echo '<tr>';

           echo '<td class="text-center" colspan="12">' . $noRes . '</td>
      
                  </tr>';
      }


?>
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
    }
    th {
        background-color: #f9f9f9
    }
</style>';

$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('APS.pdf', 'D');
exit;
?>