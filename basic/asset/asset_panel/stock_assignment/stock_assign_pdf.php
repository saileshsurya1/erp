<?php
//require_once('../../auth.php');
session_start();
require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include_once('../../../approvalmatrixfunction.php');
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
    <h4 colspan="7" align="center">Stock Assaign Pdf List</h4>
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}'); 
ob_start();
?> 
 <div id="page_print">
     <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;">
                      <tr>
                       <th class="sorting">SN NO</th>
                       <th class="text-center sorting">ASSET NO</th>
                       <th class="text-center sorting">SERIAL NO</th>
                       <th class="text-center sorting">NAME OF ASSET</th>
                       <th class="text-center sorting">DATE OF PURCHASE</th>
                       <th class="text-center sorting">ASSIGN BY</th>
                       <th class="text-center sorting">CURRENT LOCATION</th>
                       <th class="text-center sorting">USED BY</th>
                       <th class="text-center sorting">ASSIGN DATE</th>
                       <th class="text-center sorting">STATUS</th>
                       <th class="text-center sorting">PENDING WITH</th>
                    </tr>
                  <tbody>
                  <?php
                    if(isset($_GET['intValue'])) {
                        //echo "<pre>"; print_r($_GET); exit;
                        $tabId  = $_GET['intValue'];
                        $dop = $_GET['dop'];
                        $fromdate = $_GET['fromDate'];
                        $todate = $_GET['toDate'];
                        $assno  = $_GET['assno'];
                        $serialno = $_GET['serialno'];
                        $assname = $_GET['assname'];
                        $loc = $_GET['loc'];
                        $usedby  = $_GET['usedby'];
                        $stat = $_GET['stat'];
                        $query = $_GET["query"];
                        $search_input_all = $_GET['search_input_all'];
                        $sortby =  " GROUP BY y.auto_serial ORDER BY x.id DESC";
                        $table = '';
                        $wherecon="";

                        if ($_GET["dop"] == '') {
                        $wherecon .="";
                       }else{
                        $wherecon .=" AND y.date_purchase = '".$_GET["dop"]."' ";
                       }
                        if ($_GET["assno"] == '') {
                        $wherecon .="";
                       }else{
                        $wherecon .=" AND y.auto_serial = '".$_GET["assno"]."' ";
                       }
                       if ($_GET["serialno"] == '') {
                        $wherecon .="";
                       }
                       else{
                        $wherecon .=" AND y.serial_no = '".$_GET["serialno"]."' ";
                       }
                       if ($_GET["assname"] == '') {
                        $wherecon .="";
                       }
                       else{
                        $wherecon .=" AND y.description = '".$_GET["assname"]."' ";
                       }
                       if ($_GET["loc"] == '') {
                        $wherecon .="";
                       }
                       else{
                        $wherecon .=" AND x.project_site = '".$_GET["loc"]."' ";
                       }
                       if ($_GET["usedby"] == '') {
                        $wherecon .="";
                       }
                       else{
                        $wherecon .=" AND z.fullname = '".$_GET["usedby"]."' ";
                       }
                       if ($_GET["stat"] == '') {
                        $wherecon .="";
                       }else{
                        $wherecon .=" AND x.appr_status = '".$_GET["stat"]."' ";
                       }

                        if ($_GET["fromDate"] && $_GET["toDate"]) {
                            $fdate = str_replace('/', '-', $_GET["fromDate"]);
                            $tdate = str_replace('/', '-', $_GET["toDate"]);  
                            $date1 = date("Y-m-d", strtotime($fdate));
                            $date2 = date("Y-m-d", strtotime($tdate));
                            $wherecon .="  AND (x.created_on) BETWEEN '$date1' AND '$date2' ";
                        }

                        if (!empty($search_input_all)) {
                        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y/m/d', 'Y-m-d'];
                        $is_date = false;
                        foreach ($possible_formats as $format) {
                            $date = DateTime::createFromFormat($format, $search_input_all);
                            if ($date !== false) {
                                $search_input_all1 = $date->format('Y-m-d');
                                $query .= " AND DATE(a.created_on) = '" . $search_input_all1 . "'";
                                $is_date = true;
                                break;
                            }
                        }
                        if (!$is_date) {
                            $query .= " AND (y.`auto_serial` LIKE '%" . $search_input_all . "%' || y.`serial_no` LIKE '%" . $search_input_all . "%' || y.`description` LIKE '%" . $search_input_all . "%' || y.`date_purchase` LIKE '%" . $search_input_all . "%' || y.`godowo` LIKE '%" . $search_input_all . "%' || x.`status` LIKE '%" . $search_input_all . "%')";
                        }
                    }

                    $query.= $wherecon;
                    $query.=$sortby;
                    $result =mysqli_query($con,$query);
                        
                    $i=1; 
                while ($fetch = mysqli_fetch_object($result)) {
                    $assign = mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$fetch->xcreatedby");
                    $assgn_by = mysqli_fetch_object($assign); 
                   
                    if($tabId == 0){
                    $url = 'asset/asset_panel/stock_assignment/stock_assign.php';
                    $menuid = getMenuById($con,$url);
                    $stage_no=$fetch->xstage;
                    $stat = $fetch->appr_status;
                    $createddate = $fetch->xcreated;
                    $created_by=$fetch->xcreatedby;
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
                   ?>
           <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo $fetch->auto_serial ?></td>
                <td><?php echo $fetch->serial_no; ?></td>
                <td><?php echo $fetch->description; ?></td>
                <td><?php echo $fetch->date_purchase; ?></td>
                <td><?php echo $assgn_by->fullname; ?></td>

                
                <?php
                   $serial = $fetch->auto_serial;
                   $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no  ORDER BY y.id DESC LIMIT 1") ;

                   $co = mysqli_num_rows($ass_data);
                   if(mysqli_num_rows($ass_data) > 0) {
                     while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                   ?>
                <td><?php echo $fetch_ass_data->project_site; ?></td>
                <td><?php echo $fetch_ass_data->fullname; ?></td>
                <td><?php echo date('d-m-Y', strtotime($fetch_ass_data->assaign_dt));?></td>
                <td>
                   <?php
                    $serial = $fetch->auto_serial;
                    $id = $fetch->xid;
                    $ass_data = mysqli_query($con, "SELECT x.*, x.id as xid, y.*, y.id as yid,y.stage as ystage FROM aset_stock_entry x, aset_stock_assaignment y WHERE y.asset_no = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1");

                    if (mysqli_num_rows($ass_data) > 0) {
                        while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                         //echo "<pre>";print_r($fetch_ass_data);
                   ?>
                <?php 
                   $stage_no  = $fetch_ass_data->ystage;
                   $stat      = $fetch_ass_data->appr_status; 
                   $url       = 'asset/asset_panel/stock_assignment/stock_assign.php';
                   $menuid    = getMenuById($con,$url);// provide menu id
                   $table     = "aset_stock_assign_msg_dtls";//details table name
                   $fieldname = "stock_assign_id";// parent id coulmn name in details table
                   $refid     = $fetch_ass_data->id;//parent id of main table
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
                   <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                </td>
                <td>
                   <?php
                         $empid    = $fetch_ass_data->created_by; 
                         $url      = "asset/asset_panel/stock_assignment/stock_assign.php";
                         $menuid   = getMenuById($con, $url);
                         $deptid   = getdeptid($con, $empid);
                         $stage_no = $fetch_ass_data->ystage; 
                         $stat     = $fetch_ass_data->appr_status; 
                         if ($stat == 0 || $stat == 2) {
                             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                             $color = 'color:Red';
                         } else {
                             $data = statuswithother($con, ' aset_stock_assign_msg_dtls', 'stock_assign_id', $fetch_ass_data->id, $stat, 'approved_by');
                             $color = 'color:Green';
                         } 
                         ?>
                      <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                </td>
                <?php 
                    }
                }
            }
        } else {
            ?>
        <td><?php echo $fetch->godowo; ?></td>
        <td></td>
        <td></td>
       <td>
           <?php 
              if ($fetch_ass_data->status == 1) {
                echo 'Approved';
              }elseif ($fetch_ass_data->status == 0) {
                echo 'Rejected';
              }else{
                echo 'Pending';
              }
              ?>
        </td>
        <?php } ?>
     </tr>
     <?php } }else{ ?> 
        <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo $fetch->auto_serial ?></td>
                <td><?php echo $fetch->serial_no; ?></td>
                <td><?php echo $fetch->description; ?></td>
                <td><?php echo $fetch->date_purchase; ?></td>
                <td><?php echo $assgn_by->fullname; ?></td>
                
                <?php
                   $serial = $fetch->auto_serial;
                   $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no  ORDER BY y.id DESC LIMIT 1") ;

                   $co = mysqli_num_rows($ass_data);
                   if(mysqli_num_rows($ass_data) > 0) {
                     while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                   ?>
                <td><?php echo $fetch_ass_data->project_site; ?></td>
                <td><?php echo $fetch_ass_data->fullname; ?></td>
                <td><?php echo date('d-m-Y', strtotime($fetch_ass_data->assaign_dt));?></td>
            <?php } } ?>
                <td>
                   <?php
                   $serial = $fetch->auto_serial;
                    $id = $fetch->xid;
                    $ass_data = mysqli_query($con, "SELECT x.*, x.id as xid, y.*, y.id as yid,y.stage as ystage FROM aset_stock_entry x, aset_stock_assaignment y WHERE y.asset_no = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1");

                    if (mysqli_num_rows($ass_data) > 0) {
                        while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                         //echo "<pre>";print_r($fetch_ass_data);
                   ?>
                <?php 
                   $stage_no  = $fetch_ass_data->ystage;
                   $stat      = $fetch_ass_data->appr_status; 
                   $url       = 'asset/asset_panel/stock_assignment/stock_assign.php';
                   $menuid    = getMenuById($con,$url);// provide menu id
                   $table     = "aset_stock_assign_msg_dtls";//details table name
                   $fieldname = "stock_assign_id";// parent id coulmn name in details table
                   $refid     = $fetch_ass_data->id;//parent id of main table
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
                   <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                </td>
                <td>
                   <?php
                         $empid    = $fetch_ass_data->created_by; 
                         $url      = "asset/asset_panel/stock_assignment/stock_assign.php";
                         $menuid   = getMenuById($con, $url);
                         $deptid   = getdeptid($con, $empid);
                         $stage_no = $fetch_ass_data->ystage; 
                         $stat     = $fetch_ass_data->appr_status; 
                         if ($stat == 0 || $stat == 2) {
                             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                             $color = 'color:Red';
                         } else {
                             $data = statuswithother($con, ' aset_stock_assign_msg_dtls', 'stock_assign_id', $fetch_ass_data->id, $stat, 'approved_by');
                             $color = 'color:Green';
                         } 
                         ?>
                      <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                </td>
                <?php } } else { ?>
        <td><?php echo $fetch->godowo; ?></td>
        <td></td>
        <td></td>
       <td>
           <?php 
              if ($fetch_ass_data->status == 1) {
                echo 'Approved';
              }elseif ($fetch_ass_data->status == 0) {
                echo 'Rejected';
              }else{
                echo 'Pending';
              }
              ?>
        </td>
        <?php } ?>
     </tr>
     <?php } }  ?>
              </tbody>
           </table>
        </div>
     </div>
  </div>
</div>               
<?php
}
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
$mpdf->Output('Stock Assign.pdf', 'D'); 
exit;
?>