<?php
header("Cache-Control: no-cache, must-revalidate");
header("Content-type: application/x-msdownload");
header('Content-Type: application/vnd.ms-excel');
header('Content-Type: application/x-msexcel');
require_once('../../../auth.php');
require_once('../../../config.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$id = $_GET["view_id"];
$query = "SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,a.`id`,a.`companynm`,b.`id`,b.`fullname` FROM `fin_rxil_bankerupdate` x,`fin_bankname` y,`mstr_emp` b,`prj_creditor` a WHERE x.`bank_id`=y.`id` AND x.`created_by`=b.`id` AND x.`financer_id` = a.`id` AND x.`id`=".$id;

$result = mysqli_query($con, $query); 

$fetch = mysqli_fetch_object($result);

$limit = $fetch->limit;
$limit_used = $fetch->limit_used;
$limit_process = $fetch->limit_process;
$limit_available = $limit - ($limit_used + $limit_process);

$filename = "Bankerupdate_details_Excel.xls";
header("Content-Disposition: attachment; filename=$filename");
?>

<!--Basic Details-->
<table border="1">
    <thead class="bg-dark">
        <tr>
            <th colspan='16' class="text-center">Banker Update Details</th>
        </tr>
        <tr>
            <th colspan='16' class="text-center">Basic</th>  
        </tr>
        <tr style="background-color: #e9ecef;">
            <th>Financer</th>
            <th>Discount Request No</th>
            <th>Bank</th>
            <th>Request Amount</th>
            <th>Limit</th>
            <th>Limit Used</th>
            <th>Limit In Process</th>
            <th>Limit Available</th>
            <th>Date Of Approve</th>
            <th>Credit Days</th>
            <th>Due Date</th>
            <th>Rate Of Interest</th>
            <th>Interest Amount</th>
            <th>Message</th>
            <th>Created By</th>
            <th>Created On</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $qry = mysqli_query($con,"SELECT discount_req_no FROM fin_rxil_discounting WHERE id=$fetch->request_no");
        $qry_fetch = mysqli_fetch_object($qry);
        $disc_req = $qry_fetch->discount_req_no;
        $totalLimit = 0;
        $totalLimit1 = 0;
        $qry = mysqli_query($con, "SELECT value FROM fin_rxil_bankerupdate WHERE financer_id=$fetch->financer_id AND status IN(0,2)");
         if ($qry) {
                while ($row = mysqli_fetch_object($qry)) {
                    $totalLimit += $row->value;
                }
                $limit_process = $totalLimit;
            } else {
                $limit_process = '0.00';
         }
         $qry1 = mysqli_query($con, "SELECT limit_used FROM fin_rxil_bankerupdate WHERE financer_id=$fetch->financer_id AND status=1");
         if ($qry) {
             while ($row1 = mysqli_fetch_object($qry1)) {
                 $totalLimit1 += $row1->limit_used;
             }
             $limit_used = $totalLimit1;
            } else {
                $limit_used = '0.00';
         }
         $limit = $fetch->limit;
         $limit_available = $limit - ($limit_used + $limit_process);

         $limit_1 = number_format($limit);
         $limit_used_1 = number_format($limit_used);
         $limit_process_1 = number_format($limit_process);
         $limit_available_1 = number_format($limit_available);
        ?>
        <tr>
            <td><?php echo $fetch->companynm; ?></td>
            <td><?php echo $disc_req; ?></td>
            <td><?php echo $fetch->bankname; ?></td>
            <td><?php echo number_format($fetch->value, 2); ?></td>
            <td><?php echo $limit_1; ?></td>
            <td><?php echo $limit_used_1; ?></td>
            <td><?php echo $limit_process_1; ?></td>
            <td><?php echo $limit_available_1; ?></td>
            <td><?php echo $fetch->date_of_aprve; ?></td>
            <td><?php echo $fetch->credit_days; ?></td>
            <td><?php echo $fetch->due_date; ?></td>
            <td><?php echo $fetch->rate_of_interest; ?></td>
            <td><?php echo number_format($fetch->interest_amount,2); ?></td>
            <td><?php echo $fetch->message; ?></td>
            <td><?php echo $fetch->fullname; ?></td>
            <td><?php echo date('d-m-Y H:i:s', strtotime($fetch->created_on)); ?></td>
            <td>
                <?php 
                $stat = $fetch->status;
                $statusLabels = [
                    0 => ['label' => 'Raised', 'color' => '#ff9600'],
                    1 => ['label' => 'Approved', 'color' => 'green'],
                    2 => ['label' => 'Inprogress', 'color' => '#696cff'],
                    3 => ['label' => 'Recheck', 'color' => '#a74402'],
                    4 => ['label' => 'Hold', 'color' => '#696cff'],
                    6 => ['label' => 'Reject', 'color' => '#ed063ed6'],
                ];

                $status = isset($statusLabels[$stat]) ? $statusLabels[$stat]['label'] : '';
                $color = isset($statusLabels[$stat]) ? $statusLabels[$stat]['color'] : '';

                echo '<b><span style="color: ' . $color . ';">' . $status . '</span></b>';
                ?>    
            </td>
        </tr>
    </tbody>
</table>

<!--Approver Action Details-->
<table border="1" class="table table-striped table-bordered table-hover">
    <thead class="bg-dark">
        <tr>
            <th colspan='6'>Approver Action Message</th>
        </tr>
        <tr style="background-color: #e9ecef;">
            <th style="width: 73px;">Sl.NO</th>
            <th>Status</th>
            <th>Action By</th>
            <th>Date</th>
            <th>Message</th>
            <th>IP Address</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query_action = mysqli_query($con , "SELECT * FROM fin_rxil_bankerupdate_histry WHERE bankerupdate_id = '$id' ORDER BY id DESC;");
        $i=1;
         while($fatch=mysqli_fetch_object($query_action)){
   
         ?>
        <tr>
          <td><?php echo $i;?></td>
          <td class="text-warning2 fw-bolder"><?php echo $fatch->stage_remark;?></td>
          <td>
             <?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");

              $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
         <td><?php echo $create = date('d-m-Y H:i:s A', strtotime($fatch->created_on));?> 
             </td>
          <td><?php echo $fatch->message;?></td>
          <td><?php echo $fatch->ip_addrs;?></td>
       </tr>
       <?php $i++; } ?>
    </tbody>
</table>


