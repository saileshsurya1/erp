<?php
session_start();
require_once('../../config.php');
include_once('mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');
if(isset($_GET['intValue'])) {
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


 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: 500;">
    <h4 colspan="6" align="center">Field Details Pdf</h4>
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}'); 
ob_start();
?>

<div id="page_print">
     <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="6" cellspacing="5" style="border-collapse: collapse;font-family: Arial;">
                      <tr bgcolor="#bce8f1;">
                        <th id="id" class="sorting">Slno</th>
                          <th id="sub" class="text-center sorting">Sub Type</th>
                          <th id="creat" class="text-center sorting">Created On </th>
                          <th id="cretb" class="text-center sorting">Created By</th>
                          <th id="stat" class="text-center sorting">Status</th>
                          <th id="pend" class="text-center sorting">Pending with</th>
                     </tr>
                 </thead>
                  <tbody>
                  <?php
                    $sl=1;
                        $tabValue  = $_GET['intValue'];
                        $fromdate = $_GET['fromDate'];
                        $todate = $_GET['toDate'];
                        $subtype = $_GET['subtype'];
                        $created = $_GET['created'];
                        $status = $_GET['status'];
                        $query = $_GET["query"];
                        $search_input_all = $_GET['search_input_all'];
                        $sortby =  " GROUP BY x.sub_type_id ORDER BY x.id ASC";
                        $table = '';
                        $wherecon="";

                        if ($_GET["subtype"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .=" AND y.id = '".$_GET["subtype"]."' ";
                        }
                        if ($_GET["created"] == '') {
                            $wherecon .= "";
                        }else {
                            $wherecon .=" AND x.created_by = '".$_GET["created"]."' ";
                        }
                        // if ($_GET["status"] != '' && $_GET['status'] != 0) {
                        //     $wherecon .= "";
                        // } else {
                        //     $wherecon .=" AND x.status = '".$_GET["status"]."' AND x.fltr_status = '".$_GET["status"]."' ";
                        // }
                        // if ($_GET["status"] != '' && $_GET['status'] == 0) {
                        //     $wherecon .= "";
                        // } else {
                        //     $wherecon .=" AND x.status = '".$_GET["status"]."' AND x.fltr_status = '2' ";
                        // }

                      if ($_GET["fromDate"] && $_GET["toDate"]) {
                          $fdate = str_replace('/', '-', $_GET["fromDate"]);
                          $tdate = str_replace('/', '-', $_GET["toDate"]);  
                          $date1 = date("Y-m-d", strtotime($fdate));
                          $date2 = date("Y-m-d", strtotime($tdate));
                          $wherecon .="AND date(x.created_on) BETWEEN '$date1' AND '$date2'";
                          //echo "$wherecon";exit;
                      }
                      if ($search_input_all != '') {
                        $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
                        $is_date = false;
                        foreach ($possible_formats as $format) {
                            $date = DateTime::createFromFormat($format, $search_input_all);
                            if ($date !== false && !array_sum($date::getLastErrors())) {
                                $search_input_all1 = $date->format('Y-m-d');
                                $query .= " AND DATE(x.created_on) = '" . $search_input_all1 . "'";
                                $is_date = true;
                                // break;
                            }
                        }
                        if (!$is_date) {
                            $query .= " AND (y.subtypenm LIKE '%" . $search_input_all . "%' || z.fullname LIKE '%" . $search_input_all . "%' )";
                        }
                    }


    $query.= $wherecon;
    $query.=$sortby;

    $result =mysqli_query($con,$query);
   while ($fetch = mysqli_fetch_object($result)) {
       if($tabValue == 1){
            $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' AND status = 1 ORDER BY id DESC LIMIT 1");
        }if($tabValue == 10){
            $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' ORDER BY id DESC LIMIT 1");
           
        }if($tabValue == 6){
            $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' AND status = 6 ORDER BY id DESC LIMIT 1");
        }if($tabValue == 0){
            $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' AND ( status = '0' OR status = '2') ORDER BY id DESC ");
        }if($tabValue == 3){
            $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' AND status = 3 ORDER BY id DESC LIMIT 1");
        }if($tabValue == 4){
            $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' AND status = 4 ORDER BY id DESC LIMIT 1");
        }
        while ($fetchStatus = mysqli_fetch_object($latestStatus)) {
            if($tabValue == 0){
                $url = 'asset/asset_panel/asset_field_appr.php';
                $menuid = getMenuById($con,$url);
                $stage_no=$fetchStatus->aprvl_stage;

                $stat = $fetchStatus->status;
                
                $createddate = $fetchStatus->created_on;
               
                $created_by=$fetchStatus->created_by;
                
                $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
                $getapproval=mysqli_fetch_object($approval_sqry);
                $parent_id = $getapproval->id;
                
                $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                $stage_number = mysqli_num_rows($approval_sqrydtls1);
                if($stage_number==0){
                    $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                    $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
                    $dtls_emp_type = $getapproval_final->emp_type;
                }else{
                    $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                    $getapproval_emp=mysqli_fetch_object($approval_emp);
                    $dtls_emp_type = $getapproval_emp->emp_type;
                }
                $dept_id=getdeptid($con,$created_by);
                $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
                $appr_arr=explode(",",$approvar);
                $emp_id = $_SESSION['ERP_SESS_ID'];
                if(in_array($emp_id,$appr_arr)){
                    $create = date('d-m-Y H:i:s A', strtotime($fetchStatus->created_on));
                    $createdby=$fetchStatus->created_by;
                    $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
                    $empdtlsm = mysqli_fetch_object($empdetailsm);
               
               ?>
               <tr>
                <td><?php echo $sl++; ?></td>
                <td><?php echo $fetch->subtypenm ?></td>
                <td><?php echo $create; ?></td>
                <td><?php echo $empdtlsm->fullname; ?></td>
                <td>
                    <?php
                         $stage_no  = $fetchStatus->aprvl_stage;
                         $stat      = $fetchStatus->status;
                         $url       = 'asset/asset_panel/asset_field_appr.php';
                         $menuid    = getMenuById($con,$url);// provide menu id
                         $table     = "aset_feild_msg_dtls";//details table name
                         $fieldname = "feild_id";// parent id coulmn name in details table
                         $refid     = $fetchStatus->id;//parent id of main table
                         $refcolmn  = "app_status";
                         $getfield  ="stage_remark";//to fetch approved by id from details table
                         if ($stat == '0') {
                         $status = 'Request Raised';
                         $color = 'color:Orange';
                         } else {
                            $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                            $color = 'color:green';
                         }
                         ?>
                      <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                </td>
                <td>
                    <?php
                         $empid    = $fetchStatus->created_by; 
                         $url      = "asset/asset_panel/asset_field_appr.php";
                         $menuid   = getMenuById($con, $url);
                         $deptid   = getdeptid($con, $empid);
                         $stage_no = $fetchStatus->aprvl_stage;
                         $stat     = $fetchStatus->status; 
                         if ($stat == 0 || $stat == 2) {
                             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                             $color = 'color:Red';
                         } else {
                             $data = $data = statuswithother($con, 'aset_feild_msg_dtls', 'feild_id', $refid, $stat, 'approved_by');
                             $color = 'color:Green';
                         } 
                         ?>
                      <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                </td>
                
             </tr>
         <?php } }else { 
            $create = date('d-m-Y H:i:s A', strtotime($fetchStatus->created_on));
        $createdby=$fetchStatus->created_by;
        $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
        $empdtlsm = mysqli_fetch_object($empdetailsm);
            ?>
            <tr>
                <td><?php echo $sl++; ?></td>
                <td><?php echo $fetch->subtypenm ?></td>
                <td><?php echo $create; ?></td>
                <td><?php echo $empdtlsm->fullname; ?></td>
                <td>
                    <?php
                         $stage_no  = $fetchStatus->aprvl_stage;
                         $stat      = $fetchStatus->status;
                         $url       = 'asset/asset_panel/asset_field_appr.php';
                         $menuid    = getMenuById($con,$url);// provide menu id
                         $table     = "aset_feild_msg_dtls";//details table name
                         $fieldname = "feild_id";// parent id coulmn name in details table
                         $refid     = $fetchStatus->id;//parent id of main table
                         $refcolmn  = "app_status";
                         $getfield  ="stage_remark";//to fetch approved by id from details table
                         if ($stat == '0') {
                         $status = 'Request Raised';
                         $color = 'color:Orange';
                         } else {
                            $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
                            $color = 'color:green';
                         }
                         ?>
                      <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                </td>
                <td>
                    <?php
                         $empid    = $fetchStatus->created_by; 
                         $url      = "asset/asset_panel/asset_field_appr.php";
                         $menuid   = getMenuById($con, $url);
                         $deptid   = getdeptid($con, $empid);
                         $stage_no = $fetchStatus->aprvl_stage;
                         $stat     = $fetchStatus->status; 
                         if ($stat == 0 || $stat == 2) {
                             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                             $color = 'color:Red';
                         } else {
                             $data = $data = statuswithother($con, 'aset_feild_msg_dtls', 'feild_id', $refid, $stat, 'approved_by');
                             $color = 'color:Green';
                         } 
                         ?>
                      <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                </td>
             </tr>
         <?php } } } ?>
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

$mpdf->Output('Field details.pdf', 'D'); 

exit;

?>