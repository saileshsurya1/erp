finance/payment/addpayrequest.php
---------------------------------

include_once "../../erp_reports/all_activity/function.php";

if ($insertAprvl) {
    $module = "Finance";
    $sub_module = "Payment";
    $sub_sub_module = "Payment Approvals";
    $sub_sub_sub_module = "Supplier";
    $sts_dtls = "Raised"; // put action status details 
    $module_dtls = "finance/payment/supplierPayment/supplier_view.php?id=" . $last_all_pay_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
}


basic\finance\payment\supplierPayment\suplr_edit.php
----------------------------------------------------
include_once "../../../erp_reports/all_activity/function.php";

if ($insertAprvl) {
    $module = "Finance";
    $sub_module = "Payment";
    $sub_sub_module = "Payment Approvals";
    $sub_sub_sub_module = "Supplier";
    $sts_dtls = "Update"; // put action status details
    $module_dtls = "finance/payment/supplierPayment/supplier_view.php?id=" . $splr_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
}



finance\payment_includes\paymentapproval_suplier_ajax.php
---------------------------------------------------------
include_once "../../erp_reports/all_activity/function.php";

if ($paystatus == '1') {
            $sts_dtls = "Final Approved"; // put action status details
            $module_dtls = "finance/payment/supplierPayment/supplier_view.php?id=" . $payreqid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
}else{
            $sts_dtls = "Approved"; // put action status details
            $module_dtls = "finance/payment/supplierPayment/supplier_view.php?id=" . $payreqid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);
}



            $sts_dtls = "Hold"; // put action status details
            $module_dtls = "finance/payment/supplierPayment/supplier_view.php?id=" . $payreqid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);



            $sts_dtls = "Reject"; // put action status details
            $module_dtls = "finance/payment/supplierPayment/supplier_view.php?id=" . $payreqid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);



            $sts_dtls = "Release"; // put action status details
            $module_dtls = "finance/payment/supplierPayment/supplier_view.php?id=" . $payreqid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);



            $sts_dtls = "Recheck"; // put action status details
            $module_dtls = "finance/payment/supplierPayment/supplier_view.php?id=" . $payreqid;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ipaddress, $reqbyid, $sub_sub_module, $sub_sub_sub_module);