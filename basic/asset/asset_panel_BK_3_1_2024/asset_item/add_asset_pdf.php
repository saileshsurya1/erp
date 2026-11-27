<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once("../../mpdf/mpdf/mpdf.php");
//require_once("../finance/html2pdf/html2pdf.class.php");
include_once('../../approvalmatrixfunction.php');
if(isset($_GET['tabValue'])) {
  $mpdf = $mpdf = new mPDF('c','', 0,'Arial',5,5,8,8,5,5,'P');
  $mpdf->setFooter('{PAGENO}');      
  ob_start();
   $sl=1;
   $created_by = $_SESSION['ERP_SESS_ID'];
   $sql = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id ORDER BY `id` DESC");
   $result = $con->query($sql);
?>
<style type='text/css'>
   table {
       border-collapse: collapse;
       font-size: 12px;
     }

     table, td, th {
       border: 1px solid lightgrey;
     }

     table>tbody>tr>td{
         padding-top: 15px !important;padding-bottom: 15px !important;
     }
</style>
<div id="page_print">
     <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table width="100%">
                   <thead class='bg-dark'>
                     <tr bgcolor="#bce8f1;" style="font-size:5%;">
                        <td colspan="10" align="center" ><strong >ASSET LIST PDF REPORT</strong></td>
                     </tr>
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
                         <th class="text-center operations px-2">Pending with</th>
                      </tr>
                  </thead>
                  <tbody>
                    <?php
                    $sl=1;
                    $created_by = $_SESSION['ERP_SESS_ID'];
                    $tabId = $_GET["tabValue"];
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
                    if($tabId == '1') {
                  if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["asetname"] !='') || ($_GET["subtype"] != '') || ($_GET["itemtype"] !='') || ($_GET["usertype"] !='') || ($_GET["status"] != '')) {
                    $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id ".$wherecon." ORDER BY `id` DESC ");
                    } else {
                        $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id ORDER BY `id` DESC ");
                    }
                } elseif($tabId == '2') {
                    if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["asetname"] !='') || ($_GET["subtype"] != '') || ($_GET["itemtype"] !='') || ($_GET["usertype"] !='') || ($_GET["status"] != '')) {
                        $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status ='1' ".$wherecon." ORDER BY `id` DESC");
                    } else {
                        $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status ='1' ORDER BY `id` DESC");
                    }
                } elseif($tabId == '4') {
                    if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["asetname"] !='') || ($_GET["subtype"] != '') || ($_GET["itemtype"] !='') || ($_GET["usertype"] !='') || ($_GET["status"] != '')) {
                        $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status ='6' ".$wherecon." ORDER BY `id` DESC");
                    } else {
                        $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status ='6' ORDER BY `id` DESC");
                    }
                } elseif($tabId == '3') {
                    if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["asetname"] !='') || ($_GET["subtype"] != '') || ($_GET["itemtype"] !='') || ($_GET["usertype"] !='') || ($_GET["status"] != '')) {
                        $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status ='0' ".$wherecon." ORDER BY `id` DESCd");
                    } else {
                         $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status ='0' ORDER BY `id` DESC");
                    }
                } elseif($tabId == '5') {
                    if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["asetname"] !='') || ($_GET["subtype"] != '') || ($_GET["itemtype"] !='') || ($_GET["usertype"] !='') || ($_GET["status"] != '')) {
                        $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status ='3' ".$wherecon." ORDER BY `id` DESC");
                    } else {
                         $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status ='3' ORDER BY `id` DESC");
                    }
                } elseif($tabId == '6') {
                    if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["asetname"] !='') || ($_GET["subtype"] != '') || ($_GET["itemtype"] !='') || ($_GET["usertype"] !='') || ($_GET["status"] != '')) {
                        $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status ='4' ".$wherecon." ORDER BY `id` DESC");
                    } else {
                         $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status ='4' ORDER BY `id` DESC");
                    }
                }
                      while ($fetch = mysqli_fetch_object($result)) {
                       //echo"<pre>";print_r($row);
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
                          $table = "aset_item_msg_dtls"; //details table name
                          $fieldname = "aset_id"; // parent id coulmn name in details table
                          $getfield = "stage_remark";
                          $refid = $fetch->id;  //parent id of main table
                          $refcolmn = "app_status";
                          $stat = $fetch->status;
                       if ($stat == '0') {
                           $status = 'Request Raised';
                           $color = 'color:Orange';
                       } else {
                           $status =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn);
                           $color = 'color:blue';
                       }
                          ?>
                       <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                </td>
                <td><?php
                         $empid = $fetch->created_by; 
                         $url = "asset/asset_panel/asset_listing.php";
                         $menuid = getMenuById($con, $url);
                         $deptid = getdeptid($con, $empid);
                         $stage_no = $fetch->stage;
                         $stat = $fetch->status; 
                         if ($stat == 0 || $stat == 2) {
                             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                             $color = 'color:Red';
                         } else {
                             $data = statuswithother($con, 'aset_item_msg_dtls', 'aset_id', $fetch->id, $stat, 'emp_name');
                             $color = 'color:Green';
                         } 
                         ?>
                 <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b>
                </td>
                  </tr>
                  <?php
                   $i++;    
                      } 
                   ?> 
                   </tbody>
            </table>
            </div>
         </div>
      </div>
   </div>               
<?php
 $html = ob_get_contents();
 ob_end_clean();
 $mpdf->WriteHTML($html);
 //$mpdf->Output('wfh_report_list'.time().'.pdf','I'); 
 $mpdf->Output('add_aset_list'.time().'.pdf','D');
 exit();
?>
<?php
}
?>  