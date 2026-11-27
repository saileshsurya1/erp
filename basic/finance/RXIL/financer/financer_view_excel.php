<?php
header("Cache-Control: no-cache, must-revalidate");
header("Content-type: application/x-msdownload");
header('Content-Type: application/vnd.ms-excel');
header('Content-Type: application/x-msexcel');
require_once('../../../auth.php');
require_once('../../../config.php');
include "financer_common_function.php";

$sessionid = $_SESSION['ERP_SESS_ID'];
$id = $_GET["view_id"];
$query = "SELECT x.*,x.`id` as xid,y.`id`,y.`companynm`,b.`id`,b.`fullname`,c.`organisation` FROM `fin_rxil_financer` x,`prj_creditor` y,`mstr_emp` b,`prj_organisation` c WHERE x.`financer_id`=y.`id` AND x.`created_by`=b.`id` AND x.`orgnz_id`=c.`id` AND x.`id`=".$id;

$result = mysqli_query($con, $query); 
$fetch = mysqli_fetch_object($result);
$filename = "Financer_details_Excel.xls";
header("Content-Disposition: attachment; filename=$filename");
?>
<!--Basic Details-->
<table border="1">
    <thead class="bg-dark">
        <tr>
            <th colspan='9' class="text-center">Financer Details</th>
        </tr>
        <tr>
            <th colspan='9' class="text-center">Basic</th>  
        </tr>
        <tr style="background-color: #e9ecef;">
            <th>Financer Req No</th>
            <th>Organisation</th>
            <th>Financer</th>
            <th>Total Amount</th>
            <th>Valid From</th>
            <th>Valid Upto</th>
            <th>Created On</th>
            <th>Created By</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><?php echo "Financer Req No ".$fetch->xid; ?></td>
            <td><?php echo $fetch->organisation; ?></td>
            <td><?php echo $fetch->companynm; ?></td>
            <td><?php echo number_format($fetch->total_amount,2); ?></td>
            <td><?php echo date('d-m-Y', strtotime($fetch->valid_dt)); ?></td>
            <td><?php echo date('d-m-Y', strtotime($fetch->valid_upto)); ?></td>
            <td><?php echo date('d-m-Y H:i:s', strtotime($fetch->created_dt)); ?></td>
            <td><?php echo $fetch->fullname; ?></td>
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

<!------Bank & limit details ------------>

<table border="1" class="table table-striped table-bordered table-hover">
    <thead class="bg-dark">
        <tr>
            <th colspan='3'>Bank & Limit Details</th>
        </tr>
        <tr style="background-color: #e9ecef;">
            <th style="width: 73px;">Sl.NO</th>
            <th>Bank</th>
            <th>Limit</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query_action = mysqli_query($con, "SELECT d.bank_id, d.limit_val, b.bankname FROM fin_rxil_financer_dtls d JOIN fin_bankname b ON d.bank_id = b.id WHERE d.financer_id = $id");
        $sl = 1;
        while ($row = mysqli_fetch_assoc($query_action)) { 
            $bankname = htmlspecialchars($row["bankname"]);
            $limit = $row["limit_val"];
            $limit_amount = number_format($limit, 2); 
            $totalLimit += $limit;
        ?>
        <tr>
            <td><?php echo $sl; ?></td>
            <td class="text-warning2 fw-bolder"><?php echo $bankname; ?></td>
            <td><?php echo $limit_amount; ?></td>
        </tr>
        <?php $sl++; } ?>
    </tbody>
</table>
<table border="1">
    <thead class="bg-dark">
        <tr >
            <th>Total Amount</th>
            <th colspan="1"></th>
            <th ><?php echo number_format($fetch->total_amount, 2); ?></th>
        </tr>
        <tr>
            <th>Total Amount In Words</th>
            <th colspan="1"></th>
            <th ><?php echo htmlspecialchars(convert_number_to_words($totalLimit), ENT_QUOTES, 'UTF-8') . ' rupees only'; ?></th>
        </tr>
    </thead>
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
        $query_action = mysqli_query($con , "SELECT * FROM fin_rxil_financer_histry WHERE financer_id = '$id' ORDER BY id DESC;");
        $i=1;
         while($fatch=mysqli_fetch_object($query_action)){
   
         ?>
        <tr>
          <td><?php echo $i;?></td>
          <td class="text-warning2 fw-bolder"><?php echo $fatch->stage_remark;?></td>
          <td><?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");

              $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
         <td><?php echo $create = date('d-m-Y H:i:s A', strtotime($fatch->created_on));?> 
             </td>
          <td><?php echo $fatch->message;?></td>
          <td><?php echo $fatch->ip_addrs;?></td>
       </tr>
       <?php $i++; } ?>
    </tbody>
</table>


