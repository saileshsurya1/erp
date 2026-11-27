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
    <h4 colspan="7" align="center">Stock Entry Pdf List</h4>
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}'); 
ob_start();
?> 
<div id="page_print">
     <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="10" cellspacing="5" style="border-collapse: collapse;font-family: Arial;">
                      <tr bgcolor="#bce8f1;">
                        <th class="sorting">SN</th>
                        <th class="text-center sorting">ASSET NO</th>
                        <th class="text-center sorting">SERIAL NO</th>
                        <th class="text-center sorting">NAME OF ASSET</th>
                        <th class="text-center sorting">CATEGORY</th>
                        <th class="text-center sorting">SUB CATEGORY</th>
                        <th class="text-center sorting">DATE OF PURCHASE</th>
                        <th class="text-center sorting">SUPPLIER</th>
                        <th class="text-center sorting">INVOICE NO</th>
                        <th class="text-center sorting">QTY</th>
                        <th class="text-center sorting">ITEM SUBTYPE</th>
                        <th class="text-center sorting">CURRENT LOCATION</th>
                        <th class="text-center sorting">USED BY</th>
                        <th class="text-center sorting">FROM DATE</th>
                        <th class="text-center sorting">APPROVAL STATUS</th>
                        <th class="text-center sorting">PENDING WITH</th>
                        <th class="text-center sorting">STATUS</th>
                        <th class="text-center sorting">OPERATION</th>
                     </tr>
                 </thead>
                  <tbody>
                  <?php
                    $sl=1;
                        $search = $_GET['select_search'];
                        $tabId  = $_GET['intValue'];
                        $spname = $_GET['spname'];
                        $pname = $_GET['pname'];
                        $fromdate = $_GET['fromDate'];
                        $todate = $_GET['toDate'];
                        $query = $_GET["query"];
                        $search_input_all = $_GET['search_input_all'];
                        $sortby =  " GROUP BY x.auto_serial ORDER BY x.`id` DESC";
                        $table = '';
                        $wherecon="";

                    if ($_GET['pname']) {
                        $dop = str_replace('/', '-', $_GET["pname"]);  
                        $date1 = date("Y-m-d", strtotime($dop));
                        if ($search ==4) {
                        $wherecon .=" AND Date(x.date_purchase) = '".$date1."' ";
                        }else if($search ==10){
                            $wherecon .="AND Date(a.created_on) = '".$date1."' ";
                        }
                    }
                    if ($search ==1) {
                     $wherecon .=" AND x.auto_serial = '".$spname."' ";
                    }else if($search ==2){
                      $wherecon .=" AND x.serial_no = '".$spname."' ";
                    }else if($search ==3){
                      $wherecon .=" AND x.description = '".$spname."' ";
                    }else if($search ==5){
                      $wherecon .=" AND x.supplier = '".$spname."' ";
                    }else if($search ==6){
                      $wherecon .=" AND x.inv_no = '".$spname."' ";
                    }else if($search ==7){
                      $wherecon .=" AND x.qty = '".$spname."' ";
                    }else if($search ==8){
                      $wherecon .=" AND a.project_site = '".$spname."' ";
                    }else if($search ==9){
                      $wherecon .=" AND a.assaign_to = '".$spname."' ";
                    }else if($search ==12){
                      $wherecon .=" AND a.status = '".$spname."' ";
                    }else if($search ==11){
                      $wherecon .=" AND y.name = '".$spname."' ";
                    }else if($search ==13){
                      $wherecon .=" AND x.aset_category= '".$spname."' ";
                    }else if($search ==14){
                      $wherecon .=" AND x.aset_subcatagory= '".$spname."' ";
                    }

                    if ($_GET["fromDate"] && $_GET["toDate"]) {
                        $fdate = str_replace('/', '-', $_GET["fromDate"]);
                        $tdate = str_replace('/', '-', $_GET["toDate"]);  
                        $date1 = date("Y-m-d", strtotime($fdate));
                        $date2 = date("Y-m-d", strtotime($tdate));
                        $wherecon .="  AND date(x.created_on) BETWEEN '$date1' AND '$date2' ";
                    }

                    if (!empty($search_input_all)) {
                    $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
                    $is_date = false;
                    foreach ($possible_formats as $format) {
                        $date = DateTime::createFromFormat($format, $search_input_all);
                        if ($date !== false && !array_sum($date->getLastErrors())) {
                            $search_input_all1 = $date->format('Y-m-d');
                            $query .= " AND DATE(a.created_on) = '" . $search_input_all1 . "'";
                            $is_date = true;
                            break;
                        }
                    }
                    if (!$is_date) {
                        $query .= " AND (x.auto_serial LIKE '%" . $search_input_all . "%'|| x.serial_no LIKE '%" . $search_input_all . "%'|| x.description LIKE '%" . $search_input_all . "%'|| x.supplier LIKE '%" . $search_input_all . "%'||  x.inv_no LIKE '%" . $search_input_all . "%'|| x.qty LIKE '%" . $search_input_all . "%' || x.aset_category LIKE '%" . $search_input_all . "%'|| x.aset_subcatagory LIKE '%" . $search_input_all . "%'|| w.subtypenm LIKE '%" . $search_input_all . "%'|| y.name LIKE '%" . $search_input_all . "%')";
                    }
                }
    $query.= $wherecon;
    $query.=$sortby;
    $result =mysqli_query($con,$query);
while ($fetch = mysqli_fetch_object($result)) {
    if($tabId == 0){
        $url = 'asset/asset_panel/stock_entry/stock_list_appr.php';
        $menuid = getMenuById($con,$url);
        $stage_no=$fetch->xstage;
       $stat = $fetch->xstatus;
       $createddate = $fetch->created_on;
       $created_by=$fetch->xcreated;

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
            <td><?php echo $fetch->auto_serial ?></td>
            <td><?php echo $fetch->serial_no; ?></td>
            <td><?php echo $fetch->description; ?></td>
            <td>
               <?php
                  if( $fetch->aset_category != '') {
                    echo $fetch->aset_category;
                  }
                  ?>
            </td>
            <td>
               <?php
                  if( $fetch->aset_subcatagory != '') {
                    echo $fetch->aset_subcatagory;
                  }
                  ?>
            </td>
            <td><?php echo $fetch->date_purchase; ?></td>
            <td><?php echo $fetch->supplier; ?></td>
            <td><?php echo $fetch->inv_no; ?></td>
            <td><?php echo $fetch->qty; ?></td>
            <td>
               <?php
                  $serial = $fetch->item_name;
                  $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = '$serial' AND x.item_name = y.id ORDER BY y.id DESC LIMIT 1") ;
                  if(mysqli_num_rows($ass_data) > 0) {
                    while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                      $fetch_ass_data->name;
                    }
                  }
                  ?>
            </td>
            <td><?php echo $fetch->godowo; ?></td>
            <td></td>
            <td></td>
            <td>
                <?php
                     $stage_no  = $fetch->xstage;
                     $stat      = $fetch->xstatus;
                     $url       = 'asset/asset_panel/stock_entry/stock_list_appr.php';
                     $menuid    = getMenuById($con,$url);// provide menu id
                     $table     = "asset_stock_entry_msg_dtls";//details table name
                     $fieldname = "stock_entry_id";// parent id coulmn name in details table
                     $refid     = $fetch->xid;//parent id of main table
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
                     $empid    = $fetch->xcreated; 
                     $url      = "asset/asset_panel/stock_entry/stock_list_appr.php";
                     $menuid   = getMenuById($con, $url);
                     $deptid   = getdeptid($con, $empid);
                     $stage_no = $fetch->xstage;
                     $stat     = $fetch->xstatus; 
                     if ($stat == 0 || $stat == 2) {
                         $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                         $color = 'color:Red';
                     } else {
                         $data = statuswithother($con, 'asset_stock_entry_msg_dtls', 'stock_entry_id', $fetch->id, $stat, 'approved_by');
                         $color = 'color:Green';
                     } 
                     ?>
                  <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
            </td>
            
            <td>Not Assigned</td>
            <td><a href="view_stock.php?id=<?php echo $fetch->id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
            <?php if($fetch->status == 0 && $fetch->xcreated == $created_by){
               echo  "<a href='' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
               }else if($fetch->status == 3 && $fetch->xcreated == $created_by){
               echo  "<a href='' class='btn btn-info btn-xs fw-bolder'>Recheck</a>" ;
               }?> 
               </td>
           </tr>
         <?php } }else { ?>
            <tr>
                <td><?php echo $sl++; ?></td>
                <td><?php echo $fetch->auto_serial ?></td>
                <td><?php echo $fetch->serial_no; ?></td>
                <td><?php echo $fetch->description; ?></td>
                <td>
                   <?php
                      if( $fetch->aset_category != '') {
                        echo $fetch->aset_category;
                      }
                      ?>
                </td>
                <td>
                   <?php
                      if( $fetch->aset_subcatagory != '') {
                        echo $fetch->aset_subcatagory;
                      }
                      ?>
                </td>
                <td><?php echo $fetch->date_purchase; ?></td>
                <td><?php echo $fetch->supplier; ?></td>
                <td><?php echo $fetch->inv_no; ?></td>
                <td><?php echo $fetch->qty; ?></td>
                <td>
                   <?php
                      $serial = $fetch->item_name;
                      $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_item_creation y WHERE x.item_name = '$serial' AND x.item_name = y.id ORDER BY y.id DESC LIMIT 1") ;
                      if(mysqli_num_rows($ass_data) > 0) {
                        while($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                         echo $fetch_ass_data->name;
                        }
                      }
                      ?>
                </td>
                <?php
                $serial = $fetch->auto_serial;
                 $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
                  if(mysqli_num_rows($ass_data) > 0) {
                    while($fetch_ass_data = mysqli_fetch_object($ass_data)) {               
                      $current = $fetch_ass_data->project_site;
                      $name = $fetch_ass_data->fullname; 
                      $date =  $fetch_ass_data->assaign_dt;
                      $assgn = "assigned";
                    }
                  }else{
                      $current = $fetch_ass_data->godowo;
                      $name = $fetch_ass_data->fullname; 
                      $date =  $fetch_ass_data->assaign_dt;
                      $assgn = "Not assigned";
                  }
                  ?>
                <td><?php echo $current; ?></td>
                <td><?php echo $name; ?></td>
                <td><?php echo $date; ?></td>
                <td>
                    <?php
                         $stage_no  = $fetch->xstage;
                         $stat      = $fetch->xstatus;
                         $url       = 'asset/asset_panel/stock_entry/stock_list_appr.php';
                         $menuid    = getMenuById($con,$url);// provide menu id
                         $table     = "asset_stock_entry_msg_dtls";//details table name
                         $fieldname = "stock_entry_id";// parent id coulmn name in details table
                         $refid     = $fetch->xid;//parent id of main table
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
                         $empid    = $fetch->xcreated; 
                         $url      = "asset/asset_panel/stock_entry/stock_list_appr.php";
                         $menuid   = getMenuById($con, $url);
                         $deptid   = getdeptid($con, $empid);
                         $stage_no = $fetch->xstage;
                         $stat     = $fetch->xstatus; 
                         if ($stat == 0 || $stat == 2) {
                             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                             $color = 'color:Red';
                         } else {
                             $data = statuswithother($con, 'asset_stock_entry_msg_dtls', 'stock_entry_id', $fetch->xid, $stat, 'approved_by');
                             $color = 'color:Green';
                         } 
                         ?>
                      <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                </td>
                
                <td><?php echo $assgn;?></td>
                <td><a href="view_stock.php?id=<?php echo $fetch->xid;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
                <?php if($fetch->status == 0 && $fetch->xcreated == $created_by){
                   echo  "<a href='' class='btn btn-info btn-xs fw-bolder'>Edit</a>" ;
                   }else if($fetch->status == 3 && $fetch->xcreated == $created_by){
                   echo  "<a href='' class='btn btn-info btn-xs fw-bolder'>Recheck</a>" ;
                   }?> 
                   </td>
             </tr>
         <?php } } ?>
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
$mpdf->Output('Stock List.pdf', 'D'); 
exit;
?>