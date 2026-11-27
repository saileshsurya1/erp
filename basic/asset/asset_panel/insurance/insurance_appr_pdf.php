<?php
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
    <h4 colspan="7" align="center">Maintenance Request Pdf List</h4>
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
                      <tr>
                          <th id="" class="sorting">Slno</th>
                           <th id="" class="sorting">Asset No</th>
                           <th id="" class="sorting">Item</th> 
                           <th id="" class="sorting">Serial No</th>
                           <th id="" class="sorting">Name</th>
                           <th id="" class="sorting">Insurance Company</th>
                           <th id="" class="sorting">Valid Upto</th>
                           <th id="" class="sorting">Status</th>
                           <th id="" class="sorting">Approval Status</th>
                           <th id="" class="sorting">Pending with</th>
                     </tr>
                  <tbody>
                  <?php
                        $tabId  = $_GET['intValue'];
                        $fromdate = $_GET['fromDate'];
                        $todate = $_GET['toDate'];
                        $assno = $_GET['assno'];
                        $item = $_GET['itemname'];
                        $serial = $_GET['serial_no'];
                        $name = $_GET['name'];
                        $insco = $_GET['insco'];
                        $status = $_GET['status'];
                        $appstatus = $_GET['appstatus'];
                        $query = $_GET["query"];
                        $search_input_all = $_GET['search_input_all'];
                        $sortby =  " ORDER BY a.id DESC";
                        $table = '';
                        $wherecon="";

                        if ($_GET["assno"] == '') {
                        $wherecon .="";
                       }else{
                        $wherecon .=" AND y.auto_serial = '".$_GET["assno"]."' ";
                       }
                       if ($_GET["itemname"] == '') {
                        $wherecon .="";
                       }
                       else{
                        $wherecon .=" AND y.id = '".$_GET["itemname"]."' ";
                       }
                       if ($_GET["serial_no"] == '') {
                        $wherecon .="";
                       }
                       else{
                        $wherecon .=" AND y.id = '".$_GET["serial_no"]."' ";
                       }
                       if ($_GET["name"] == '') {
                        $wherecon .="";
                       }
                       else{
                        $wherecon .=" AND a.feild_name = '".$_GET["name"]."' ";
                       }
                       if ($_GET["insco"] == '') {
                        $wherecon .="";
                       }
                       else{
                        $wherecon .=" AND z.ins_comp = '".$_GET["insco"]."' ";
                       }
                       if ($_GET["appstatus"] == '') {
                        $wherecon .="";
                       }
                       else{
                        $wherecon .=" AND x.appr_status = '".$_GET["appstatus"]."' ";
                       }
                       if ($_GET["status"] == '') {
                        $wherecon .="";
                       }else{
                        $wherecon .=" AND x.appr_status = '".$_GET["status"]."' ";
                       }
                        
                        if ($_GET["fromDate"] && $_GET["toDate"]) {
                            $fdate = str_replace('/', '-', $_GET["fromDate"]);
                            $tdate = str_replace('/', '-', $_GET["toDate"]);  
                            $date1 = date("Y-m-d", strtotime($fdate));
                            $date2 = date("Y-m-d", strtotime($tdate));
                            $wherecon .=" AND date(x.created_on) BETWEEN '$date1' AND '$date2'";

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
                                    break;
                                }
                            }
                            if (!$is_date) {
                                $query .= " AND (y.auto_serial LIKE '%" . $search_input_all . "%' OR y.description LIKE '%" . $search_input_all . "%' OR y.serial_no LIKE '%" . $search_input_all . "%' OR z.ins_comp LIKE '%" . $search_input_all . "%')";
                            }
                        }

                        $query.= $wherecon;
                        $query.=$sortby;
                        $result =mysqli_query($con,$query);
                $i=1;
                while ($fetch = mysqli_fetch_object($result)) {
                   if($tab_ID == 0){

                    $qryy = mysqli_query($con,"SELECT x.*,y.*,y.id as yid,z.* FROM aset_stock_assaignment x,aset_stock_entry y,aset_stock_entry_vechile z  WHERE x.asset_no = y.auto_serial AND y.id = z.name_id AND x.status = '1' AND z.name_id = $fetch->name_id");
                     
                    $qry = mysqli_fetch_object($qryy);
                ?>
                 <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo $qry->auto_serial; ?></td>
                    <td><?php echo $qry->description; ?></td>
                    <td><?php echo $qry->serial_no; ?></td>
                    <td>
                    <?php
                    $assaign = $qry->auto_serial;
                    $queryan = mysqli_query($con,"SELECT x.*,y.fullname  from aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to = y.id AND x.asset_no = '$assaign' AND x.status = '1' ORDER BY x.id DESC LIMIT 1");
                    $fetch_name = mysqli_fetch_object($queryan);
                    if(mysqli_num_rows($queryan)>0 )
                    {
                       echo $name = $fetch_name->fullname;
                    }
                    else
                    {
                       echo $name = "Not assaigned";
                    }
                        ?>
                </td>
                <td><?php echo $fetch->ins_comp?></td>
                <td>
                    <?php
                       $valid_upto = '';
                        $startdate = $fetch->valid_date;
                        $today = date('Y-m-d');
                         $new_date = date('Y-m-d ', strtotime($startdate.' - 30 days'));
                        if ($today >= $new_date ) {
                          echo  $valid_upto = '<span style="color:#FF0000;font-size: 1.2em;">'.$fetch->valid_date.'</span>'; 
                        }else{
                          echo $valid_upto = '<span style="color:#228B22;font-size: 1.2em;">'.$fetch->valid_date.'</span>';  
                        }
                       
                       ?>
                   </td>
                   <td>
                       <?php
                       $date = $fetch->valid_date;
                        $today = date('Y-m-d');
                        if ($today > $date) 
                        {
                         echo $status = "Inactive";
                           
                        }
                        else
                        {
                         echo $status = "Active"; 
                        }
                       ?>
                   </td>
                   <td>
                       <?php
                          $stage_no  = $fetch->stage;
                          $stat      = $fetch->appr_status;
                          $url       = 'asset/asset_panel/insurance/insurance_list.php';
                          $menuid    = getMenuById($con,$url);// provide menu id
                          $table     = "aset_update_ins_msg";//details table name
                          $fieldname = "ins_id";// parent id coulmn name in details table
                          $refid     = $fetch->id;//parent id of main table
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
                    <td><?php //echo $fetch_position->fullname; ?>
                       <?php
                             $empid = $fetch->updated_by;
                             $url = "asset/asset_panel/insurance/insurance_list.php";
                             $menuid = getMenuById($con, $url);
                             $deptid = getdeptid($con, $empid);
                             $stage_no = $fetch->stage;
                             $stat = $fetch->appr_status; 

                             if ($stat == 0 || $stat == 2) {
                                 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid);
                                 $color = 'color:Red';
                            } else {
                                 $data = statuswithother($con, 'aset_update_ins_msg', 'ins_id', $fetch->id, $stat, 'approved_by');
                                 $color = 'color:Green';
                            } 
                        ?>
                     <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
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
$mpdf->Output('Maintenance Request.pdf', 'D'); 
exit;
?>