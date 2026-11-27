<?php
  header("Cache-Control: no-cache, must-revalidate");
  header("Content-type: application/x-msdownload");
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Type: application/x-msexcel');
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php');

  if(isset($_GET['tabValue'])) {
    //echo "<pre>"; print_r($_GET); exit;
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
   //print_r($_GET); exit;
      //==============use function=========
 $filename="add_aset".time().".xls";
 //print_r($filename);
  header("Content-Disposition: attachment; filename=$filename"); 
  header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
  header("Expires: 0");
?>
<table>
      <thead class="bg-dark">
         <tr><td colspan='11' align='center'><strong>ASSET ITEM LIST EXCEL REPORT</strong></td></tr>
         <tr>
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
                    $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id AND a.status ='0' ".$wherecon." ORDER BY `id` DESC");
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
  <?php 
  } 
  ?>