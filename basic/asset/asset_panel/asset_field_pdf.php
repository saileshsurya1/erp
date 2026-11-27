<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once("../../mpdf/mpdf/mpdf.php");
//require_once("../finance/html2pdf/html2pdf.class.php");
include_once('../../approvalmatrixfunction.php');
if(isset($_GET['tabValue'])) {
  $mpdf = $mpdf = new mPDF('c','', 0,'Arial',5,5,8,8,5,5,'P');
 
 // Define the Header/Footer before writing anything so they appear on the first page
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();
?>

 <div id="page_print">
     <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table width="100%">
                   <thead class='bg-dark'>
                    <tr bgcolor="#bce8f1;" style="font-size:5%;">
                        <td colspan="7" align="center" ><strong >ASSET FIELD PDF REPORT</strong></td>
                     </tr>
                      <tr bgcolor="#bce8f1;">
                          <th class="sn">Slno</th>
                          <th class="invoicenum px-2">Sub Type</th>
                          <th class="invoicenum px-2">Updated On </th>
                          <th class="invoicenum px-2">Updated By</th>
                          <th class="text-center operations px-2">Status</th>
                          <th class="text-center operations px-2">Pending with</th>
                          <th class="text-center operations px-2">Operation</th>
                       </tr>
                   </thead>
                  <tbody>
                  <?php
                    $sl=1;
                    $created_by = $_SESSION['ERP_SESS_ID'];
                    $tabId = $_GET["intValue"];
                    $wherecon="";
                    if ($_GET["subtype"] == '') {
                        $wherecon .= "";
                    } else {
                        $wherecon .=" AND y.id = '".$_GET["subtype"]."' ";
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
                    }
                     
            if($_GET['tabValue'] == '1') {
                  if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["subtype"] != '') || ($_GET["status"] != '')) {
                    $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` ".$wherecon." GROUP BY x.sub_type_id ");
                 } else {
                    $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` GROUP BY x.sub_type_id ");
                 }
            } elseif($_GET['tabValue'] == '2') {
                  if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["subtype"] != '') || ($_GET["status"] != '')) {
                     $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '1' ".$wherecon." GROUP BY x.sub_type_id");
                 } else {
                     $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '1'  GROUP BY x.sub_type_id");
                 }
           } elseif($_GET['tabValue'] == '4') {
                    if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["subtype"] != '') || ($_GET["status"] != '')) {
                        $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '6' ".$wherecon." GROUP BY x.sub_type_id");
                    } else {
                        $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '6' GROUP BY x.sub_type_id");
                    }
           } elseif($_GET['tabValue'] == '0') {
                    if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["subtype"] != '') || ($_GET["status"] != '')) {
                        $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '0' ".$wherecon." GROUP BY x.sub_type_id");
                    } else {
                         $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '0' GROUP BY x.sub_type_id");
                    }
           } elseif($_GET['tabValue'] == '5') {
                    if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["subtype"] != '') || ($_GET["status"] != '')) {
                        $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '3' ".$wherecon." GROUP BY x.sub_type_id");
                    } else {
                         $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '3' GROUP BY x.sub_type_id");
                    }
           } elseif($_GET['tabValue'] == '6') {
                    if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["subtype"] != '') || ($_GET["status"] != '')) {
                        $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '4' ".$wherecon." GROUP BY x.sub_type_id");
                    } else {
                         $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '4' GROUP BY x.sub_type_id");
                    }
                }
            while ($fetch = mysqli_fetch_object($result)) {
                $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' ORDER BY id DESC LIMIT 1");
                while($fetchStatus = mysqli_fetch_object($latestStatus)) {
                        //echo"<pre>";print_r($row);
       ?>
       <tr>
          <td><?php echo $sl++;?></td>
          <td><?php echo $fetch->subtypenm; ?></td>
          <td><?php echo $fetchStatus->created_on;?></td>
          <td><?php  
             $createdby=$fetchStatus->created_by;
             $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
               $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?></td>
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
                    $data = statuswithother($con, 'aset_feild_msg_dtls', 'feild_id', $fetchStatus->id, $stat, 'approved_by');
                    $color = 'color:Green';
                } 
                ?>
             <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
          </td>
          <td><a href="asset_field_dtls_view.php?id=<?php echo $fetch->sub_type_id;?>" class="btn btn-primary btn-xs fw-bolder">View</a>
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
  $content = ob_get_contents(); // Get the buffered HTML content
  ob_end_clean(); // Clean (erase) the output buffer

  $customCss = '
    .table td, .table th {
        font-size: 11px;
    }
    .bordn{
        border-bottom:none;
    }
  ';

  $mpdf->WriteHTML($customCss, 1);
  $mpdf->WriteHTML($content, 2);

  $mpdf->Output("asset_field_details.pdf", 'D');
  $mpdf->Output();
}
?>