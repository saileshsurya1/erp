<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('functions.php'); ?>

<link href="../css/startmin.css" rel="stylesheet">
<script>
$(document).ready(function() {
    $('#proid').DataTable({
        "pagingType": "simple_numbers"
    });
});
</script>
<div class="panel-body">
    <div class="table-responsive">
        <table class="table table-striped" id="proid">
            <thead>
                <tr>
                    <th class="sorting">SN</th>
                    <th class="text-center sorting">INVOICE DATE</th>
                    <th class="text-center sorting">INVOICE NO</th>
                    <th class="text-center sorting">RAISED BY</th>
                    <th class="text-center sorting">CUSTOMER</th>
                    <th class="text-center sorting">AMOUNT</th>
                    <th class="text-center sorting">TRANSPORTER</th>
                    <th class="text-center sorting">VEHICLE</th>
                    <th class="text-center sorting">DRIVER</th>
                    <th class="text-center sorting">DRIVER NO</th>
                    <th class="text-center sorting">STATUS</th>
                    <th class="text-center sorting">ACTION</th>
                </tr>
            </thead>
            <tbody>

                <?php 
                // pagination
                $emplyID = array( "2","215","216","74","18","316","219","528","8","352","611");


        if (in_array($_SESSION['ERP_SESS_ID'], $emplyID)) {  // For Super Admin
            $i = 1;
            $sql = mysqli_query($con, "SELECT a.*,SUM(p.total_amt) as totalAmnt,e.fullname,emp.fullname as createdBy FROM crmwtp_dispatch_details as a LEFT JOIN crmwtp_po_items as p on a.direct_invoice_id = p.direct_invoice_id LEFT JOIN mstr_emp as e on a.customer = e.id LEFT JOIN mstr_emp as emp on emp.id = a.created_by WHERE a.dispatch_status = '0' AND a.direct_invoice_id != '0' GROUP BY a.direct_invoice_id");
            $total_results = mysqli_num_rows($sql);
    
            if($total_results == 0) { // Set For Record Not Found 
                $Error_message="NO RECORDS FOUND.";
            }
            while($result=mysqli_fetch_object($sql)) {
            ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo $result->invoice_date; ?></td>
                <td><?php echo $result->invoice_no; ?></td>
                <td><?php echo $result->createdBy; ?></td>
                <td><?php echo $result->fullname; ?></td>
                <td><?php echo $result->totalAmnt; ?></td>
                <td><?php echo $result->transporter; ?></td>
                <td><?php echo $result->vehicle_no; ?></td>
                <td><?php echo $result->driver_name; ?></td>
                <td><?php echo $result->driver_contno; ?></td>
                <td><?php echo $result->status; ?></td>
                <td nowrap="">
                    <a href="<?php echo SITE_URL; ?>/basic/crmwtp/view_additional_invoice.php?invoice_id=<?php echo $result->direct_invoice_id; ?>&types=<?php echo $_POST['types']; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                </td>
            </tr>
            <?php } } ?>
                <?php // Error Message For Record Not Found.
                    if(isset($Error_message)) {
                        echo "<tr align='center'><td colspan='10'> $Error_message </td></tr>";
                    }
                ?>
            </tbody>
        </table>


    </div>
    <!-- /.table-responsive -->

</div>