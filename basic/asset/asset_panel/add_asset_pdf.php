<?php
session_start();
require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include_once('../../approvalmatrixfunction.php');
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
    <h4 colspan="7" align="center">Asset Item Pdf List</h4>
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
                         <th class="sn">Slno</th>
                         <th class="invoicenum px-2">Asset Name</th>
                         <th class="text-center rwqno px-2">UOM</th>
                         <th class="text-center pi px-2">HSN</th>
                         <th class="invoicenum px-2">Sub Type</th>
                         <th class="text-center rwqno px-2">Item Type</th>
                         <th class="text-center rwqno px-2">User Type</th>
                         <th class="text-center status px-2">Asset Code</th>
                         <th class="text-center operations px-2">Status</th>
                         <th class="text-center operations px-2">Created On</th>
                         <th class="text-center operations px-2">Pending with</th>
                      </tr>
                  </thead>
                  <tbody>
                    <?php
                    $sl=1;
                    $tabId = $_GET["tabValue"];
                    $query = $_GET["query"];
                    $search_input_all = $_GET['search_input_all'];
                    $sortby =  " ORDER BY a.`id` DESC";
                   $wherecon = "";
                   if ($_GET["asetname"] == '') {
                    $wherecon .="";
                   }else{
                    $wherecon .=" AND a.name = '".$_GET["asetname"]."' ";
                   }
                    if ($_GET["subtype"] == '') {
                        $wherecon .= "";
                    } else {
                        $wherecon .=" AND b.id = '".$_GET["subtype"]."' ";
                    }
                    if ($_GET["itemtype"] == '') {
                        $wherecon .= "";
                    } else {
                        $wherecon .=" AND a.consumable = '".$_GET["itemtype"]."' ";
                    }
                    if ($_GET["usertype"] == '') {
                        $wherecon .= "";
                    } else {
                        $wherecon .=" AND a.asset_type = '".$_GET["usertype"]."' ";
                   
                    }if ($_GET["created"] == '') {
                        $wherecon .= "";
                    }else {
                        $wherecon .=" AND a.created_by = '".$_GET["created"]."' ";
                    }
                    if ($_GET["status"] == '') {
                        $wherecon .= "";
                    } else {
                        $wherecon .=" AND a.status = '".$_GET["status"]."' ";
                    }
                    if ($_GET["fromDate"] && $_GET["toDate"]) {
                        $fdate = str_replace('/', '-', $_GET["fromDate"]);
                        $tdate = str_replace('/', '-', $_GET["toDate"]);  
                        $date1 = date("Y-m-d", strtotime($fdate));
                        $date2 = date("Y-m-d", strtotime($tdate));
                        $wherecon .="  AND DATE(a.created_on) BETWEEN '$date1' AND '$date2' ";
                        //echo "$wherecon";exit;
                    }

                    if ($search_input_all != '') {
                            $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
                            $is_date = false;
                            foreach ($possible_formats as $format) {
                                $date = DateTime::createFromFormat($format, $search_input_all);
                                if ($date !== false && !array_sum($date::getLastErrors())) {
                                    $search_input_all1 = $date->format('Y-m-d');
                                    $query .= " AND DATE(a.created_on) = '" . $search_input_all1 . "'";
                                    $is_date = true;
                                    // break;
                                }
                            }
                            if (!$is_date) {
                                $query .= " AND (a.name LIKE '%" . $search_input_all . "%' || a.UOM LIKE '%" . $search_input_all . "%' || a.hsn LIKE '%" . $search_input_all . "%' || b.subtypenm LIKE '%" . $search_input_all . "%' || a.consumable LIKE '%" . $search_input_all . "%' || a.asset_type LIKE '%" . $search_input_all . "%' || DATE(a.created_on) '%" . $search_input_all . "%')";
                            }
                        }

    $query.= $wherecon;
    $query.=$sortby;
    $result =mysqli_query($con,$query);
                   
      while ($fetch = mysqli_fetch_object($result)) {
       //echo"<pre>";print_r($row);
        if($tabId == '0') {
            $url = 'asset/asset_panel/asset_listing.php';
            $menuid = getMenuById($con,$url);
            $stage_no=$fetch->aprvl_stage;
            $stat = $fetch->status;
            $createddate = $fetch->created_on;
            $created_by=$fetch->created_by;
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
                     <td><?php echo $sl++; ?></td>
                     <td><?php echo $fetch->name; ?></td>
                     <td><?php echo $fetch->UOM; ?></td>
                     <td><?php echo $fetch->hsn; ?></td>
                     <td><?php echo $fetch->subtypenm; ?></td>
                     <td><?php echo $fetch->consumable; ?></td>
                     <td><?php echo $fetch->asset_type; ?></td>
                     <td><?php echo $fetch->asset_code; ?></td>
                     <td><?php
                          $stage_no  = $fetch->aprvl_stage;
                          $stat      = $fetch->status;
                          $url       = 'asset/asset_panel/asset_listing.php';
                          $menuid    = getMenuById($con,$url);// provide menu id
                          $table     = "aset_item_msg_dtls";//details table name
                          $fieldname = "aset_id";// parent id coulmn name in details table
                          $refid     = $fetch->aid;//parent id of main table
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
                <td><?php echo $fetch->created_on;?></td>
                <td><?php
                     $empid = $fetch->created_by; 
                     $url = "asset/asset_panel/asset_listing.php";
                     $menuid = getMenuById($con, $url);
                     $deptid = getdeptid($con, $empid);
                     $stage_no = $fetch->aprvl_stage;
                     $stat = $fetch->status; 
                     //echo "<pre>";print_r($fetch);

                     if ($stat == 0 || $stat == 2) {
                         $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                         $color = 'color:Red';
                    } else {
                         $data = statuswithother($con, 'aset_item_msg_dtls', 'aset_id', $fetch->aid, $stat, 'approved_by');
                         $color = 'color:Green';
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
                     <td><?php echo $fetch->name; ?></td>
                     <td><?php echo $fetch->UOM; ?></td>
                     <td><?php echo $fetch->hsn; ?></td>
                     <td><?php echo $fetch->subtypenm; ?></td>
                     <td><?php echo $fetch->consumable; ?></td>
                     <td><?php echo $fetch->asset_type; ?></td>
                     <td><?php echo $fetch->asset_code; ?></td>
                     <td><?php
                          $stage_no  = $fetch->aprvl_stage;
                          $stat      = $fetch->status;
                          $url       = 'asset/asset_panel/asset_listing.php';
                          $menuid    = getMenuById($con,$url);// provide menu id
                          $table     = "aset_item_msg_dtls";//details table name
                          $fieldname = "aset_id";// parent id coulmn name in details table
                          $refid     = $fetch->aid;//parent id of main table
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
                <td><?php echo $fetch->created_on;?></td>
                <td><?php
                     $empid = $fetch->created_by; 
                     $url = "asset/asset_panel/asset_listing.php";
                     $menuid = getMenuById($con, $url);
                     $deptid = getdeptid($con, $empid);
                     $stage_no = $fetch->aprvl_stage;
                     $stat = $fetch->status; 
                     //echo "<pre>";print_r($fetch);

                     if ($stat == 0 || $stat == 2) {
                         $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                         $color = 'color:Red';
                    } else {
                         $data = statuswithother($con, 'aset_item_msg_dtls', 'aset_id', $fetch->aid, $stat, 'approved_by');
                         $color = 'color:Green';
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
$mpdf->Output('Asset Item.pdf', 'D'); 
exit;
?>