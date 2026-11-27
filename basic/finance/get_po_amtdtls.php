<?php include("../config.php"); ?>
<?php
    if(isset($_POST['po_nm'])) { 
        $po_nm = $_POST['po_nm'];
        //$prjnm = $_POST['prjnm'];

        $po_details = mysqli_query($con,"SELECT * FROM `prj_po_order` WHERE `status`='1' AND `po_no`='$po_nm'");
      
        $alltotal = 0;
        while($pr_ftch= mysqli_fetch_object($po_details)) 
        {
            $getprojectdtls = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$pr_ftch->prj_id'");
            $fetchprojectdetails = mysqli_fetch_object($getprojectdtls);
            $inprocessamount = mysqli_query($con, "SELECT SUM(final_req_amt) as sum_pay FROM fin_payment_request_supplier where po_num = '".$po_nm."'");
            $processamt = mysqli_fetch_object($inprocessamount);

            // $paidamount = mysqli_query($con, "SELECT SUM(pr_paid_amnt) as paid_sum FROM fin_payment_entry_supplier where ponum = '".$po_nm."'");
            // $paidamt = mysqli_fetch_object($paidamount);

            $balanceamount = $pr_ftch->total_sum_all-$processamt->sum_pay;
            echo number_format((float)$balanceamount, 2, '.', '');
        }
    }
  ?>