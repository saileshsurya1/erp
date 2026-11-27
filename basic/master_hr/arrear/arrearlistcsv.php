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
   //print_r($_GET); exit;
      //==============use function=========
 $filename="arrear_list".time().".xls";
 //print_r($filename);
  header("Content-Disposition: attachment; filename=$filename"); 
  header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
  header("Expires: 0");
    ?>
    <table>
      <thead class="bg-dark">
         <tr><td colspan='6' align='center'><strong>ARRAER LIST EXCEL REPORT</strong></td></tr>
         <tr>
            <th class="sn">S/N</th>
            <th class="text-center pi">DATE</th>
            <th class="invoicenum">ARREAR NAME</th>
            <th class="text-center rwqno">CALCULATION ON</th>
            <th class="text-center status">STATUS</th>
            <th class="text-center operations">PENDING WITH</th>
        </tr>
      </thead>
      <tbody>
         <?php
            $sl=1;
            $created_by = $_SESSION['ERP_SESS_ID'];
            if($_GET['tabValue'] == '1'){
            $result = mysqli_query($con,"SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal from hr_arrear_mstr a left join master_type_dtls b on a.arrear_id=b.id left join master_type_dtls c on a.arrear_calculation_id=c.id ORDER BY `id` DESC");
            
            }elseif($_GET['tabValue'] == '2') {
            $result = mysqli_query($con,"SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal from hr_arrear_mstr a left join master_type_dtls b on a.arrear_id=b.id left join master_type_dtls c on a.arrear_calculation_id=c.id WHERE ".$peding_stg." ORDER BY a.`id` DESC");
        
        }elseif($_GET['tabValue'] == '3'){
           $result = mysqli_query($con,"SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal from hr_arrear_mstr a left join master_type_dtls b on a.arrear_id=b.id left join master_type_dtls c on a.arrear_calculation_id=c.id WHERE a.status='1' ORDER BY `id` DESC");
         
         }elseif($_GET['tabValue'] == '4'){
           $result = mysqli_query($con,"SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal from hr_arrear_mstr a left join master_type_dtls b on a.arrear_id=b.id left join master_type_dtls c on a.arrear_calculation_id=c.id WHERE a.status='6' ORDER BY `id` DESC");
         
         }elseif($_GET['tabValue'] == '5'){
          $result = mysqli_query($con,"SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal from hr_arrear_mstr a left join master_type_dtls b on a.arrear_id=b.id left join master_type_dtls c on a.arrear_calculation_id=c.id WHERE a.status='3' ORDER BY `id` DESC");
         
         }elseif($_GET['tabValue'] == '6'){
            $currentdt = date("Y-m-d");
          $result = mysqli_query($con,"SELECT a.*,b.mstr_type_value,c.mstr_type_value as arrear_cal from hr_arrear_mstr a left join master_type_dtls b on a.arrear_id=b.id left join master_type_dtls c on a.arrear_calculation_id=c.id WHERE a.status='4' ORDER BY `id` DESC");
         }
              while ($row = mysqli_fetch_object($result)) {
               $created_on=$row->created_on;
               $created = date('d M Y,h:i A', strtotime($created_on));
               //echo"<pre>";print_r($row);
            ?>
         <tr>
            <td><?php echo $sl++; ?></td>
            <td><?php echo $row->created_on;?></td>
            <td><?php echo $row->mstr_type_value;?></td>
            <td><?php echo $row->arrear_cal;?></td>
            <td>
                <?php
                $table = "hr_arrear_mstr_dtls"; //details table name
               $fieldname = "arrear_mstr_id"; // parent id coulmn name in details table
               $getfield = "remarks";
               $refid = $row->id; //parent id of main table
               $refcolmn = "approved_status";
               $stat = $row->status;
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
            <td>
            <?php
               $empid = $row->created_by;
                $url = "hr/arrear/arrear_list.php";
                //$url = "master_hr/arrear/arrear_list.php";
               $menuid = getMenuById($con, $url);
               $deptid = getdeptid($con, $empid);
               $stage_no = $row->stage_no;
               $stat = $row->status;
               if ($stat == 0 || $stat == 2) {
                   $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                   $color = 'color:Red';
               } else {
                   $data = statuswithother($con, 'hr_arrear_mstr_dtls', 'arrear_mstr_id', $row->id, $stat, 'emp_name');
                   $color = 'color:Green';
               }
               ?>
            <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
            </td>
        </tr>
         <?php
               } 
            ?> 
      </tbody>
    </table>
  <?php 
  } 
  ?>