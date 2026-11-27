<?php
session_start();
require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include_once('../../../approvalmatrixfunction.php');
if(isset($_GET['tabValue'])) {
$mpdf = new mPDF('c',    // mode - default ''
 'A4-L',    // format - A4, for example, default ''
 11,     // font size - default 0
 'Calibri',    // default font family
 10,    // margin_left
 10,    // margin right
 10,    // margin top
 10,    // margin bottom
 5,     // margin header
 5,     // margin footer
 'L');  // L - landscape, P - portrait

$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: 500;">
    <h4 colspan="7" align="center">Manage Banker Update</h4>
</div>');
$mpdf->setFooter('{PAGENO}'); 
ob_start();
?> 
<div id="page_print">
     <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="10" cellspacing="5" style="border-collapse: collapse;font-family: Arial;">
                      <tr bgcolor="#bce8f1;">
                        <th class="text-center" id="id">SL No</th>
                        <th class="text-center" id="creatby">Created By</th>
                        <th class="text-center" id="creaton">Created On</th>
                        <th class="text-center" id="reqno">Request No</th>
                        <th class="text-center" id="financer">Financer</th>
                        <th class="text-center" id="bank">Banker</th>
                        <th class="text-center" id="inv" >Request Amount</th>
                        <th class="text-center" id="doa">Date Of Approval</th>
                        <th class="text-center" id="creditdays">Credit Days</th>
                        <th class="text-center" id="due_dt">Due Dates</th>
                        <th class="text-center" id="roi">Rate of interest</th>
                        <th class="text-center" id="interest">Interest Amount</th>
                        <th class="text-center" id="sts">Status</th>    
                        <th class="text-center" id="stg">Status By</th>
                      </tr>
                  </thead>
                  <tbody>
                    <?php
                    $sl=1;
                    $tabId = $_GET["tabValue"];
                    $query = base64_decode($_GET['query']);
                    $search_input_all = $_GET['search_input_all'];
                    $sortby =  " ORDER BY x.`id` DESC";
                    $wherecon = "";
                    if ($_GET["financer"] == '') {
                        $wherecon .="";
                    }else{
                        $wherecon .=" AND x.finacer_id = '".$_GET["financer"]."' ";
                    }
                    if ($_GET["banker"] == '') {
                        $wherecon .="";
                    }else{
                        $wherecon .=" AND x.bank_id = '".$_GET["banker"]."' ";
                    }
                    if ($_GET["creatby"] == '') {
                        $wherecon .= "";
                    } else {
                        $wherecon .=" AND x.created_by = '".$_GET["creatby"]."' ";
                    }
                    if ($_GET["reqno"] == '') {
                        $wherecon .= "";
                    } else {
                        $wherecon .=" AND x.request_no = '".$_GET["reqno"]."' ";
                    }
                    if ($_GET["status"] == '') {
                        $wherecon .= "";
                    } else {
                        $wherecon .=" AND x.status = '".$_GET["status"]."' ";
                    }
                    
                    if ($_GET["fromDate"] && $_GET["toDate"]) {
                        $fdate = str_replace('/', '-', $_GET["fromDate"]);
                        $tdate = str_replace('/', '-', $_GET["toDate"]);  
                        $date1 = date("Y-m-d", strtotime($fdate));
                        $date2 = date("Y-m-d", strtotime($tdate));
                        $wherecon .="  AND DATE(x.created_on) BETWEEN '$date1' AND '$date2' ";
                        //echo "$wherecon";exit;
                    }

                    if (!empty($search_input_all)) {
                        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y/m/d', 'Y-m-d'];
                        $is_date = false;

                        foreach ($possible_formats as $format) {
                            $date = DateTime::createFromFormat($format, $search_input_all);
                            if ($date !== false && !array_sum($date::getLastErrors())) {
                                $search_input_all1 = $date->format('Y-m-d');
                                $query .= " AND (DATE(x.created_on) = '" . $search_input_all1 . "' 
                                         OR DATE(x.date_of_aprve) = '" . $search_input_all1 . "' 
                                         OR DATE(x.due_date) = '" . $search_input_all1 . "')";
                                $is_date = true;
                                break; // Exit loop once a valid date is found
                            }
                        }

                        if (!$is_date) {
                            $query .= " AND (y.bankname LIKE '%" . $search_input_all . "%' 
                                         OR a.companynm LIKE '%" . $search_input_all . "%' 
                                         OR b.fullname LIKE '%" . $search_input_all . "%' 
                                         OR x.status LIKE '%" . $search_input_all . "%' 
                                         OR x.credit_days LIKE '%" . $search_input_all . "%'
                                         OR c.discount_req_no LIKE '%" . $search_input_all . "%' 
                                         OR x.rate_of_interest LIKE '%" . $search_input_all . "%')";
                        }
                    }


    $query.= $wherecon;
    $query.=$sortby;
    $result =mysqli_query($con,$query);
                   
      while ($fetch = mysqli_fetch_object($result)) {
          $create = date('d-m-Y H:i:s A', strtotime($fetch->created_on));
          $reqnoqry = mysqli_query($con,"SELECT discount_req_no FROM fin_rxil_discounting WHERE id = '" . $fetch->request_no . "'");
        $fetchreqno = mysqli_fetch_object($reqnoqry);
        if($tabId == '0') {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $url = 'finance/RXIL/banker_update/pending_bnk_update.php';
            $menuid = getMenuById($con,$url);
            $stage_no=$fetch->stage;
            $stat = $fetch->status;
            $createddate = $fetch->created_on;
            $created_by=$fetch->created_by;
            $requestamt = $fetch->value;
            $prj_id = '';
            $subprj_id = '';
            $table = 'fin_rxil_bankerupdate_histry';
            $fieldname = 'bankerupdate_id';
            $refid = $fetch->xid;
            $refcolmn = 'app_status';
            $stage_nm = 'stage_no';
            $getfield_id = 'approved_by';
            $dept_id=getdeptid($con,$created_by);
            $approver_array = [];
            $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by,$table,$fieldname,$refid,$refcolmn,$stage_nm,$getfield_id);
            $approver_array[] = $approvar;
            $approver_values = explode(',', $approver_array[0]);
            if (in_array($sessionid, $approver_values)) {
                    ?>
                    <tr>
                     <td><?php echo $sl++; ?></td>
                     <td><?php echo $fetch->fullname; ?></td>
                     <td><?php echo $create; ?></td>
                     <td><?php echo $fetch->discount_req_no; ?></td>
                     <td><?php echo $fetch->companynm; ?></td>
                     <td><?php echo $fetch->bankname; ?></td>
                     <td><?php echo $fetch->value;?></td>
                     <td><?php echo date('d-m-Y', strtotime($fetch->date_of_aprve)); ?></td>
                     <td><?php echo $fetch->credit_days; ?></td>
                     <td><?php echo date('d-m-Y', strtotime($fetch->due_date)); ?></td>
                     <td><?php echo $fetch->rate_of_interest; ?></td>
                     <td><?php echo number_format($fetch->interest_amount, 2); ?></td>
                     <td><?php
                        $table     = "fin_rxil_bankerupdate_histry"; // details table name
                        $fieldname = "bankerupdate_id"; // parent id column name in details table
                        $refid     = $fetch->xid; // parent id of main table
                        $refcolmn  = "app_status";
                        $getfield  = "stage_remark"; // to fetch approved by id from details table

                        if ($stat == '0') {
                            $status = 'Raised';
                        } else {
                            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);  
                        }
                          ?>
                          <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                </td>
                <td><?php
                    $empid     = $fetch->created_by;
                    $deptid    = getdeptid($con, $empid);
                    $stage_no  = $fetch->stage;
                    $stat      = $fetch->status;
                    $project_id = '';
                    $subproj_id = '';
                    $request_amount = $fetch->value;
                    $getfield_id = "approved_by";
                    $statuscol = "app_status";
                    $tblid     = 'id';
                    $url       = 'finance/RXIL/banker_update/pending_bnk_update.php';
                    $menuid    = getMenuById($con, $url); // provide menu id
                    $table     = "fin_rxil_bankerupdate_histry"; // details table name
                    $fieldname = "bankerupdate_id"; // parent id column name in details table
                    $refid     = $fetch->xid; // parent id of main table
                    $refcolmn  = "app_status";
                    $getfield  = "stage_remark"; // to fetch approved by id from details table
                    $stageColumnHistory = "stage_no";

                    if ($stat == 0 || $stat == 2 ) {
                         $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid,$request_amount, $empid,$table,$fieldname,$getfield_id,$statuscol,$tblid,$refid,$stageColumnHistory);
                    }else {
                        $data = statuswithother($con, 'fin_rxil_bankerupdate_histry', 'bankerupdate_id', $refid, $stat, 'approved_by');
                    }
                ?>
             <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
                </td>
                  </tr>
                  <?php
                   $i++;    
                     } }else{ ?>
                    <tr>
                     <td><?php echo $sl++; ?></td>
                     <td><?php echo $fetch->fullname; ?></td>
                     <td><?php echo $create; ?></td>
                     <td><?php echo $fetch->discount_req_no; ?></td>
                     <td><?php echo $fetch->companynm; ?></td>
                     <td><?php echo $fetch->bankname; ?></td>
                     <td><?php echo $fetch->value;?></td>
                     <td><?php echo date('d-m-Y', strtotime($fetch->date_of_aprve)); ?></td>
                     <td><?php echo $fetch->credit_days; ?></td>
                     <td><?php echo date('d-m-Y', strtotime($fetch->due_date)); ?></td>
                     <td><?php echo $fetch->rate_of_interest; ?></td>
                     <td><?php echo number_format($fetch->interest_amount, 2); ?></td>
                     <td><?php
                        $table     = "fin_rxil_bankerupdate_histry"; // details table name
                        $fieldname = "bankerupdate_id"; // parent id column name in details table
                        $refid     = $fetch->xid; // parent id of main table
                        $refcolmn  = "app_status";
                        $getfield  = "stage_remark"; // to fetch approved by id from details table

                        if ($stat == '0') {
                            $status = 'Raised';
                        } else {
                            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);  
                        }
                          ?>
                          <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                </td>
                <td><?php
                    $empid     = $fetch->created_by;
                    $deptid    = getdeptid($con, $empid);
                    $stage_no  = $fetch->stage;
                    $stat      = $fetch->status;
                    $project_id = '';
                    $subproj_id = '';
                    $request_amount = $fetch->value;
                    $getfield_id = "approved_by";
                    $statuscol = "app_status";
                    $tblid     = 'id';
                    $url       = 'finance/RXIL/banker_update/pending_bnk_update.php';
                    $menuid    = getMenuById($con, $url); // provide menu id
                    $table     = "fin_rxil_bankerupdate_histry"; // details table name
                    $fieldname = "bankerupdate_id"; // parent id column name in details table
                    $refid     = $fetch->xid; // parent id of main table
                    $refcolmn  = "app_status";
                    $getfield  = "stage_remark"; // to fetch approved by id from details table
                    $stageColumnHistory = "stage_no";

                    if ($stat == 0 || $stat == 2 ) {
                         $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid,$request_amount, $empid,$table,$fieldname,$getfield_id,$statuscol,$tblid,$refid,$stageColumnHistory);
                    }else {
                        $data = statuswithother($con, 'fin_rxil_bankerupdate_histry', 'bankerupdate_id', $refid, $stat, 'approved_by');
                    }
                ?>
             <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
                </td>
                  </tr>
                  <?php
                   $i++;    
                      }
                  }
                   
                   ?> 
                   </tbody>
            </table>
            </div>
         </div>
      </div>
   </div>               
<?php
}
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); // By Jitendra
$stylesheet = '<style>.table td, .table th {
        font-size: 11px;
    }
.bordn{
  border-bottom:none;
}</style>';
$mpdf->WriteHTML($stylesheet,1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Bankerupdate.pdf', 'D'); 
exit;
?>