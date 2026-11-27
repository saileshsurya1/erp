<?php
  header("Cache-Control: no-cache, must-revalidate");
  header("Content-type: application/x-msdownload");
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Type: application/x-msexcel');
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php');

  if(isset($_GET['tabValue'])) {
   $tabid = $_GET['id'];
   $tabId = $_GET["tabValue"];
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
        //echo "$wherecon";exit;
    }
   //print_r($_GET); exit;
      //==============use function=========
 $filename="asset_field".time().".xls";
 //print_r($filename);
  header("Content-Disposition: attachment; filename=$filename"); 
  header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
  header("Expires: 0");
?>
    <table>
      <thead class="bg-dark">
         <tr><td colspan='14' align='center'><strong>Asset Field Excel</strong></td></tr>
         <tr>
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
        if($tabId == '1') {
                  if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["subtype"] != '') || ($_GET["status"] != '')) {
                    $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` ".$wherecon." GROUP BY x.sub_type_id ");
            } else {
                $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` GROUP BY x.sub_type_id ");
            }
        } elseif($tabId == '2') {
            if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["subtype"] != '') || ($_GET["status"] != '')) {
                $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '1' ".$wherecon." GROUP BY x.sub_type_id");
            } else {
                $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '1'  GROUP BY x.sub_type_id");
            }
        } elseif($tabId == '4') {
            if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["subtype"] != '') || ($_GET["status"] != '')) {
                $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '6' ".$wherecon." GROUP BY x.sub_type_id");
            } else {
                $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '6' GROUP BY x.sub_type_id");
            }
        } elseif($tabId == '0') {
            if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["subtype"] != '') || ($_GET["status"] != '')) {
                $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '0' ".$wherecon." GROUP BY x.sub_type_id");
            } else {
                 $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '0' GROUP BY x.sub_type_id");
            }
        } elseif($tabId == '5') {
            if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || ($_GET["subtype"] != '') || ($_GET["status"] != '')) {
                $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '3' ".$wherecon." GROUP BY x.sub_type_id");
            } else {
                 $result = mysqli_query($con,"SELECT x.*,y.subtypenm FROM `aset_feild_entry` x, `fin_grouping_subtype` y WHERE x.`sub_type_id` = y.`id` AND x.status = '3' GROUP BY x.sub_type_id");
            }
        } elseif($tabId == '6') {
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
  <?php 
  } 
  ?>