<?php 

   require_once('../auth.php');

   require_once('../config.php');

   setlocale(LC_MONETARY, 'en_IN');

   $history="-1";

     include('../workflownotif.php');

   ?>

<?php

   if(isset($_POST['aprvreq']) || isset($_POST['holdreq']) || isset($_POST['objreq']) || isset($_POST['rjctreq']))

   { 
       $payreqid = $_GET['id'];
       $allpayreqid = $_GET['reqid'];//request id
       $reqaprvlmsg = mysqli_real_escape_string($con, $_POST['reqaprvlmsg']);
       $reqaprvstg = mysqli_real_escape_string($con, $_POST['reqaprvstg']);
       $ttlaprvstg = mysqli_real_escape_string($con, $_POST['ttlaprvstg']);
       $reqfor = mysqli_real_escape_string($con, $_POST['reqfor']);
       $stat_msg_by = $_SESSION['ERP_SESS_ID'];
       $created_on = date('Y-m-d H:i:s');
       if (isset($_POST['aprvreq'])) {

           if ($ttlaprvstg == $reqaprvstg) {

             $payreq_status = 3;

           }else{

             $payreq_status = 2;

           }

       }else if (isset($_POST['holdreq'])) {

           $payreq_status = 4;

       }else if (isset($_POST['rjctreq'])) {

          $payreq_status = 6;

       }
       $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`payreq_status`, `stat_msg_by`, `created_on`) VALUES ('$payreqid', '$allpayreqid', '$reqaprvlmsg', '$reqaprvstg','$payreq_status','$stat_msg_by', '$created_on')");
       if($sql) {
        if (isset($_POST['aprvreq'])) {//approval section
               $newnxtstg = $reqaprvstg + 1;
               if ($ttlaprvstg == $reqaprvstg) {
                   $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage`='$reqaprvstg', `nxt_aprvl_stage`='$newnxtstg',`payreq_status`='3' WHERE `id`='$allpayreqid'");
               }else{
                   $updstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage`='$reqaprvstg', `nxt_aprvl_stage`='$newnxtstg', `payreq_status`='2' WHERE `id`='$allpayreqid'");
               }
               /*notification */
               if ($reqfor == "Supplier")
               {
                 $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '".$payreqid."'");
                 $final_req = mysqli_fetch_object($supplierdetails);
                 $final_req_amt = $final_req->payreq_amt;
                 $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_supplier` WHERE `minamt` < '".$final_req_amt."' AND `maxamt` > '".$final_req_amt."'");
                 $se = mysqli_num_rows($maxamount);
                 if($se > 0)
                 {
                   $totalstg = mysqli_fetch_object($maxamount);
                   $amid = $totalstg->id;
                   if($ttlaprvstg == $reqaprvstg)
                   {
                        $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$payreqid."' AND `payreq_status` = '3'");
                        $final_req = mysqli_fetch_object($supplierdetails);
                        $last_id = $final_req->payreqid;
                        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");
                        $empdtls = mysqli_fetch_object($empdetails);
                        $empname = $empdtls->fullname;//Action Done by this person
                        $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$payreqid."'");
                        $requestby = mysqli_fetch_object($requestbydtls);
                        $requestbyid = $requestby->payreq_by_id;
                        $notificationmsg = "Supplier Request Amount of: RS ".$requestby->payreq_amt." Final Approved By ".$empname;
                        sendWfnotification($con,$notificationmsg,$last_id,"Supplier",'','',$requestbyid,"finance/mngmypayreq.php",'');
                    }else{

                     $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_supplier` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$newnxtstg."' ORDER BY x.`id` ASC");

                     $emplid = array();

                     foreach ($splrsql as $key => $value){

                       $emplid[] = $value['empnm'];

                     }

                     $employeeid = implode(",", $emplid);

                     $last_id = $final_req->payreq_id;

                     $notificationmsg = "Payment Request for Supplier having Request Amount of: RS ".$final_req_amt." Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";

                     sendWfnotification($con,$notificationmsg,$last_id,"Supplier",'','',$employeeid,"finance/payapproval_supplier.php",'');

                   }
                   $redirecturl = 'finance/payapproval_supplier.php';
                 }

               }elseif ($reqfor == "Vendor") {
                 /* tds calculation */
                 $tds_cent = mysqli_real_escape_string($con, $_POST['tds_cent']);
                 $tds_val = mysqli_real_escape_string($con, $_POST['tds_val']);
                 $payable_amt = mysqli_real_escape_string($con, $_POST['payable_amt']);
                 $fnlamtqr = mysqli_query($con, "UPDATE `fin_payment_request_vendor_subprj` SET `tds_cent`='$tds_cent', `tds_val`='$tds_val', `payable_amt`='$payable_amt' WHERE `payreqid`='$payreqid'");
                 /* tds calculation */
                 $vendordetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_vendor_subprj` WHERE `payreqid` = '".$payreqid."'");
                 $final_vreq = mysqli_fetch_object($vendordetails);
                 $vfinal_req_amt = $final_vreq->req_amt;
                 $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_vendor` WHERE `minamt` < '".$vfinal_req_amt."' AND `maxamt` > '".$vfinal_req_amt."'");
                 $se = mysqli_num_rows($maxamount);
                 if($se > 0){
                   $totalstg = mysqli_fetch_object($maxamount);
                   $amid = $totalstg->id;
                   if($ttlaprvstg == $reqaprvstg) {
                       $vendordetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$payreqid."' AND `payreq_status` = '3'");
                       $final_vvreq = mysqli_fetch_object($vendordetails);
                       $last_id = $payreqid;
                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_vvreq->stat_msg_by."'");
                       $empdtls = mysqli_fetch_object($empdetails);
                       $empname = $empdtls->fullname;//Action Done by this person
                       $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$payreqid."'");
                       $requestby = mysqli_fetch_object($requestbydtls);
                       $requestbyid = $requestby->payreq_by_id;//Action Raised by this person
                       $notificationmsg = "Vendor Request Amount of: RS ".$requestby->payreq_amt." Final Approved By".$empname;
                       sendWfnotification($con,$notificationmsg,$last_id,"Vendor",'','',$requestbyid,"finance/mngmypayreq.php",'');
                   }else{
                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_vendor` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$newnxtstg."' ORDER BY x.`id` ASC");
                       $emplid = array();
                       foreach ($splrsql as $key => $value) {
                         $emplid[] = $value['empnm'];
                       }
                       $employeeid = implode(",", $emplid);
                       $last_id = $payreqid;
                       $notificationmsg = "Payment Request for Vendor having Request Amount: RS ".$vfinal_req_amt." Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";

                       sendWfnotification($con,$notificationmsg,$last_id,"Vendor",'','',$employeeid,"finance/payapproval_vendor.php",'');
                   }
                   $redirecturl = 'finance/payapproval_vendor.php';
                 } 
               }elseif ($reqfor == "Transporter") {
                   $transportdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_transporter` WHERE `payreq_id` = '".$payreqid."'");
                   $final_treq = mysqli_fetch_object($transportdetails);
                   $Tfinal_req_amt = $final_treq->rqst_amnt;
                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_transporter` WHERE `minamt` < '".$Tfinal_req_amt."' AND `maxamt` > '".$Tfinal_req_amt."'");
                   $se = mysqli_num_rows($maxamount);
                   if($se > 0){
                     $totalstg = mysqli_fetch_object($maxamount);
                     $amid = $totalstg->id;
                     if($ttlaprvstg == $reqaprvstg) {
                         $transportdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$payreqid."' AND `payreq_status` = '3'");
                         $final_trreq = mysqli_fetch_object($transportdetails);
                         $last_id = $payreqid;
                         $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_trreq->stat_msg_by."'");
                         $empdtls = mysqli_fetch_object($empdetails);
                         $empname = $empdtls->fullname;//Action Done by this person
                         $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$payreqid."'");
                         $requestby = mysqli_fetch_object($requestbydtls);
                         $requestbyid = $requestby->payreq_by_id;//Action Raised by this person
                         $notificationmsg = "Transporter Request Amount of: RS ".$requestby->payreq_amt." Final Approved By".$_SESSION['ERP_SESS_FULLNAME'];
                         sendWfnotification($con,$notificationmsg,$last_id,"Transporter",'','',$requestbyid,"finance/mngmypayreq.php",'');
                     }else{
                         $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_transporter` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$newnxtstg."' ORDER BY x.`id` ASC");
                         $emplid = array();
                         foreach ($splrsql as $key => $value) {
                           $emplid[] = $value['empnm'];
                         }
                         $employeeid = implode(",", $emplid);
                         $last_id = $final_req->payreq_id;
                         $notificationmsg = "Payment Request for Transporter having Request Amount: RS ".$Tfinal_req_amt." Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
                         sendWfnotification($con,$notificationmsg,$last_id,"Transporter",'','',$employeeid,"finance/payapproval_transporter.php",'');

                     }
                     $redirecturl = 'finance/payapproval_transporter.php';
                   }
               }elseif ($reqfor == "Collection") {
                   $collectiondetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_collection` WHERE `payreq_id` = '".$payreqid."'");
                   $final_ctreq = mysqli_fetch_object($collectiondetails);
                   $Cfinal_req_amt = $final_ctreq->rqst_amnt;
                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_collection` WHERE `minamt` < '".$Cfinal_req_amt."' AND `maxamt` > '".$Cfinal_req_amt."'");
                   $se = mysqli_num_rows($maxamount);
                   if($se > 0){
                     $totalstg = mysqli_fetch_object($maxamount);
                     $amid = $totalstg->id;
                     if($ttlaprvstg == $reqaprvstg) {
                         $collectiondetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$payreqid."' AND `payreq_status` = '3'");
                         $final_coreq = mysqli_fetch_object($collectiondetails);
                         $last_id = $payreqid;
                         $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_coreq->stat_msg_by."'");
                         $empdtls = mysqli_fetch_object($empdetails);
                         $empname = $empdtls->fullname;//Action Done by this person
                         $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$payreqid."'");
                         $requestby = mysqli_fetch_object($requestbydtls);
                         $requestbyid = $requestby->payreq_by_id;//Action Raised by this person
                         $notificationmsg = "Collection Request Amount of: RS ".$requestby->payreq_amt." Approved By".$_SESSION['ERP_SESS_FULLNAME'];
                         sendWfnotification($con,$notificationmsg,$last_id,"Collection",'','',$requestbyid,"finance/mngmypayreq.php",'');
                     }else{
                         $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_collection` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$newnxtstg."' ORDER BY x.`id` ASC");
                         $emplid = array();
                         foreach ($splrsql as $key => $value) {
                           $emplid[] = $value['empnm'];
                         }
                         $employeeid = implode(",", $emplid);
                         $last_id = $payreqid;
                         $notificationmsg = "Payment Request for Collection having Request Amount: RS ".$Cfinal_req_amt." Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
                         sendWfnotification($con,$notificationmsg,$last_id,"Collection",'','',$employeeid,"finance/payapproval_collection.php",'');
                     }
                     $redirecturl = 'finance/payapproval_collection.php';
                   }  
               }elseif ($reqfor == "GST") {
                   $gstdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_gst` WHERE `payreq_id` = '".$payreqid."'");
                   $final_gtreq = mysqli_fetch_object($gstdetails);
                   $gfinal_req_amt = $final_gtreq->amnt;
                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_gst` WHERE `minamt` < '".$gfinal_req_amt."' AND `maxamt` > '".$gfinal_req_amt."'");
                   $se = mysqli_num_rows($maxamount);
                   if($se > 0){
                     $totalstg = mysqli_fetch_object($maxamount);
                     $amid = $totalstg->id;
                     if($ttlaprvstg == $reqaprvstg) {
                         $gstdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$payreqid."' AND `payreq_status` = '3'");
                         $final_gstreq = mysqli_fetch_object($gstdetails);
                         $last_id = $payreqid;
                         $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_gstreq->stat_msg_by."'");
                         $empdtls = mysqli_fetch_object($empdetails);
                         $empname = $empdtls->fullname;//Action Done by this person
                         $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$payreqid."'");
                         $requestby = mysqli_fetch_object($requestbydtls);
                         $requestbyid = $requestby->payreq_by_id;//Action Raised by this person
                         $notificationmsg = "GST Request Amount of: RS ".$requestby->payreq_amt." Final Approved By".$_SESSION['ERP_SESS_FULLNAME'];
                         sendWfnotification($con,$notificationmsg,$last_id,"GST",'','',$requestbyid,"finance/mngmypayreq.php",'');
                     }else{
                         $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_gst` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$newnxtstg."' ORDER BY x.`id` ASC");
                         $emplid = array();
                         foreach ($splrsql as $key => $value) {
                           $emplid[] = $value['empnm'];
                         }
                         $employeeid = implode(",", $emplid);
                         $last_id = $final_req->payreq_id;
                         $notificationmsg = "Payment Request for GST having Request Amount: RS ".$gfinal_req_amt." Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
                         sendWfnotification($con,$notificationmsg,$last_id,"GST",'','',$employeeid,"finance/payapproval_gst.php",'');
                     }
                     $redirecturl = 'finance/payapproval_gst.php';
                   }
               }elseif ($reqfor == "Withdraw") {
                   $withdrawtdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_withdraw` WHERE `payreq_id` = '".$payreqid."'");
                   $final_wireq = mysqli_fetch_object($withdrawtdetails);
                   $wfinal_req_amt = $final_wireq->req_amnt;
                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_withdraw` WHERE `minamt` < '".$wfinal_req_amt."' AND `maxamt` > '".$wfinal_req_amt."'");
                   $se = mysqli_num_rows($maxamount);
                   if($se > 0){
                     $totalstg = mysqli_fetch_object($maxamount);
                     $amid = $totalstg->id;
                     if($ttlaprvstg == $reqaprvstg) {
                         $withdrawdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$payreqid."' AND `payreq_status` = '3'");
                         $final_wrreq = mysqli_fetch_object($withdrawdetails);
                         $last_id = $payreqid;
                         $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_wrreq->stat_msg_by."'");
                         $empdtls = mysqli_fetch_object($empdetails);
                         $empname = $empdtls->fullname;//Action Done by this person
                         $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$payreqid."'");
                         $requestby = mysqli_fetch_object($requestbydtls);
                         $requestbyid = $requestby->payreq_by_id;//Action Raised by this person
                         $notificationmsg = "Withdraw Request Amount of: RS ".$wfinal_req_amt." Final Approved By".$_SESSION['ERP_SESS_FULLNAME'];
                         sendWfnotification($con,$notificationmsg,$last_id,"Withdraw",'','',$requestbyid,"finance/mngmypayreq.php",'');
                     }else{
                         $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_withdraw` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$newnxtstg."' ORDER BY x.`id` ASC");
                         $emplid = array();
                         foreach ($splrsql as $key => $value) {
                           $emplid[] = $value['empnm'];
                         }
                         $employeeid = implode(",", $emplid);
                         $last_id = $final_req->payreq_id;
                         $notificationmsg = "Payment Request for Withdraw having Request Amount: RS ".$wfinal_req_amt." Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
                         sendWfnotification($con,$notificationmsg,$last_id,"Withdraw",'','',$employeeid,"finance/payapproval_withdraw.php",'');
                     }
                     $redirecturl = 'finance/payapproval_withdraw.php';
                   }
                   
               }elseif ($reqfor == "Others") {
                   $othersdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_others` WHERE `payreq_id` = '".$payreqid."'");
                   $final_otreq = mysqli_fetch_object($othersdetails);
                   $ofinal_req_amt = $final_otreq->reqst_amt;
                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_others` WHERE `minamt` < '".$ofinal_req_amt."' AND `maxamt` > '".$ofinal_req_amt."'");
                   $se = mysqli_num_rows($maxamount);
                   if($se > 0){
                     $totalstg = mysqli_fetch_object($maxamount);
                     $amid = $totalstg->id;
                     if($ttlaprvstg == $reqaprvstg) {
                         $otherssdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$payreqid."' AND `payreq_status` = '3'");
                         $final_otreq = mysqli_fetch_object($otherssdetails);
                         $last_id = $payreqid;
                         $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_otreq->stat_msg_by."'");
                         $empdtls = mysqli_fetch_object($empdetails);
                         $empname = $empdtls->fullname;//Action Done by this person
                         $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$payreqid."'");
                         $requestby = mysqli_fetch_object($requestbydtls);
                         $requestbyid = $requestby->payreq_by_id;//Action Raised by this person
                         $notificationmsg = "Others Request Amount of: RS ".$ofinal_req_amt." Final Approved By".$_SESSION['ERP_SESS_FULLNAME'];
                         sendWfnotification($con,$notificationmsg,$last_id,"Others",'','',$requestbyid,"finance/mngmypayreq.php",'');
                     }else{
                         $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_withdraw` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$newnxtstg."' ORDER BY x.`id` ASC");
                         $emplid = array();
                         foreach ($splrsql as $key => $value) {
                           $emplid[] = $value['empnm'];
                         }
                         $employeeid = implode(",", $emplid);
                         $last_id = $payreqid;
                         $notificationmsg = "Payment Request for Others having Request Amount: RS ".$ofinal_req_amt." Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
                         sendWfnotification($con,$notificationmsg,$last_id,"Others",'','',$employeeid,"finance/payapproval_others.php",'');

                     }
                     $redirecturl = 'finance/payapproval_others.php';
                   }
               }elseif ($reqfor == "Rent") {
                   $rentdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent` WHERE `payreq_id` = '".$payreqid."'");
                   $final_rentreq = mysqli_fetch_object($rentdetails);
                   $rentfinal_req_amt = $final_rentreq->ttl_rate;
                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_rent` WHERE `minamt` < '".$rentfinal_req_amt."' AND `maxamt` > '".$rentfinal_req_amt."'");
                   $se = mysqli_num_rows($maxamount);
                   if($se > 0){
                     $totalstg = mysqli_fetch_object($maxamount);
                     $amid = $totalstg->id;
                     if($ttlaprvstg == $reqaprvstg) {
                         $withdrawdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$payreqid."' AND `payreq_status` = '3'");
                         $final_wrreq = mysqli_fetch_object($withdrawdetails);
                         $last_id = $payreqid;
                         $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_wrreq->stat_msg_by."'");
                         $empdtls = mysqli_fetch_object($empdetails);
                         $empname = $empdtls->fullname;//Action Done by this person
                         $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$payreqid."'");
                         $requestby = mysqli_fetch_object($requestbydtls);
                         $requestbyid = $requestby->payreq_by_id;//Action Raised by this person
                         $notificationmsg = "Rent Request Amount of: RS ".$rentfinal_req_amt." Final Approved By".$_SESSION['ERP_SESS_FULLNAME'];

                         sendWfnotification($con,$notificationmsg,$last_id,"Rent",'','',$requestbyid,"finance/mngmypayreq.php",'');
                     }else{
                         $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_rent` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$newnxtstg."' ORDER BY x.`id` ASC");
                         $emplid = array();
                         foreach ($splrsql as $key => $value) {
                           $emplid[] = $value['empnm'];
                         }
                         $employeeid = implode(",", $emplid);
                         $last_id = $final_req->payreq_id;
                         $notificationmsg = "Payment Request for Rent having Request Amount: RS ".$rentfinal_req_amt." Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";

                         sendWfnotification($con,$notificationmsg,$last_id,"Rent",'','',$employeeid,"finance/payapproval_rent.php",'');
                     }
                     $redirecturl = 'finance/payapproval_others.php';
                   }
               }
               /*notification */
               if($_GET['types']=='pendings'){
                   echo"<script>";
                   echo"document.location='../approvals/pendingapprovals.php'";
                   echo"</script>";
               }else{
                    echo"<script>";
                    echo"document.location='../".$redirecturl."'";
                    echo"</script>";
                    $msg = "Payment Request Has Been Approved";
               }
        }else if (isset($_POST['holdreq'])) {//Hold Section

           $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='4' WHERE `pay_request_id`='".$payreqid."'");

           $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$payreqid."' AND `payreq_status` = '4'");

           $final_req = mysqli_fetch_object($supplierdetails);

           $last_id = $final_req->payreqid;

           $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");

           $empdtls = mysqli_fetch_object($empdetails);

           $empname = $empdtls->fullname;//Action Done by this person

           $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$payreqid."'");

           $requestby = mysqli_fetch_object($requestbydtls);

           $requestbyid = $requestby->payreq_by_id;//created by this person

           /*notification */

             if($reqfor == "Supplier") {

               $notificationmsg = "Payment Request for Supplier having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;

               sendWfnotification($con,$notificationmsg,$last_id,"Supplier",'','',$requestbyid,"finance/mngmypayreq.php",'');
                $redirecturl = 'finance/payapproval_supplier.php';
             }elseif($reqfor == "Vendor") {

               $notificationmsg = "Payment Request for Vendor having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;

               sendWfnotification($con,$notificationmsg,$last_id,"Vendor",'','',$requestbyid,"finance/mngmypayreq.php",'');
               $redirecturl = 'finance/payapproval_vendor.php';
             }elseif ($reqfor == "Transporter") {

                 $notificationmsg ="Payment Request for Transport having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;

                 sendWfnotification($con,$notificationmsg,$last_id,"Transporter",'','',$requestbyid,"finance/mngmypayreq.php",'');
                $redirecturl = 'finance/payapproval_transporter.php';
             }elseif ($reqfor == "Collection") {

                 $notificationmsg ="Payment Request for Collection having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;

                 sendWfnotification($con,$notificationmsg,$last_id,"Collection",'','',$requestbyid,"finance/mngmypayreq.php",'');
                 $redirecturl = 'finance/payapproval_collection.php';
             }elseif ($reqfor == "Withdraw") {

                 $notificationmsg ="Payment Request for Withdraw having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;

                 sendWfnotification($con,$notificationmsg,$last_id,"Withdraw",'','',$requestbyid,"finance/mngmypayreq.php",'');
                 $redirecturl = 'finance/payapproval_withdraw.php';
             }elseif ($reqfor == "GST") {
                 $notificationmsg ="Payment Request for GST having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
                 sendWfnotification($con,$notificationmsg,$last_id,"GST",'','',$requestbyid,"finance/mngmypayreq.php",'');
                 $redirecturl = 'finance/payapproval_gst.php';
             }elseif ($reqfor == "Others") {
                 $notificationmsg ="Payment Request for Others having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
                 sendWfnotification($con,$notificationmsg,$last_id,"Others",'','',$requestbyid,"finance/mngmypayreq.php",'');
                 $redirecturl = 'finance/payapproval_others.php';
             }elseif ($reqfor == "Rent") {
                 $notificationmsg ="Payment Request for Rent having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
                 sendWfnotification($con,$notificationmsg,$last_id,"Rent",'','',$requestbyid,"finance/mngmypayreq.php",'');
                 $redirecturl = 'finance/payapproval_rent.php';
             }
           /*notification */
           if($_GET['types']=='pendings'){
               echo"<script>";
               echo"document.location='../approvals/pendingapprovals.php'";
               echo"</script>";
           }else{
                echo"<script>";
                echo"document.location='../".$redirecturl."'";
                echo"</script>";
               $msg = "Payment Request Has Been Hold";

           }
        }else if (isset($_POST['objreq'])) {//Hold Section
           $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='5' WHERE `id`='$allpayreqid'");
           $gtpnm = mysqli_query($con, "SELECT * FROM `fin_all_pay_request`WHERE `id`='$allpayreqid'");
           $fthpnm = mysqli_fetch_object($gtpnm);
            if($fthpnm->request_for == 'Vendor'){
               $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_vendor` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");
               $fnlstat2 = mysqli_query($con, "UPDATE `fin_payment_request_vendor_subprj` SET `status`='6' WHERE `payreqid`='$fthpnm->pay_request_id'");
               if($_GET['types']=='pendings'){
                   echo"<script>";
                   echo"document.location='../approvals/pendingapprovals.php'";
                   echo"</script>";
               }else{
                    $redirecturl = 'finance/payapproval_vendor.php';
                    echo"<script>";
                    echo"document.location='../".$redirecturl."'";
                    echo"</script>";
                   $msg = "Payment Request Has Been Rejected";
               }
            }elseif($fthpnm->request_for == 'Supplier'){
                $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_supplier` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");
                $fnlstat2 = mysqli_query($con, "UPDATE `fin_payment_request_supplier_pr` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");
                $fnlstat3 = mysqli_query($con, "UPDATE `fin_payment_request_supplier_transport` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");
                if($_GET['types']=='pendings'){
                    echo"<script>";
                    echo"document.location='../approvals/pendingapprovals.php'";
                    echo"</script>";
                }else{
                    $redirecturl = 'finance/payapproval_supplier.php';
                    echo"<script>";
                    echo"document.location='../".$redirecturl."'";
                    echo"</script>";
                    $msg = "Payment Request Has Been Rejected";
                }
            }elseif($fthpnm->request_for == 'Rent'){
                $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_rent` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");
                $fnlstat2 = mysqli_query($con, "UPDATE `fin_payment_request_rent_details` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");
                if($_GET['types']=='pendings'){
                    echo"<script>";
                    echo"document.location='../approvals/pendingapprovals.php'";
                    echo"</script>";
                }else{
                    $redirecturl = 'finance/payapproval_rent.php';
                    echo"<script>";
                    echo"document.location='../".$redirecturl."'";
                    echo"</script>";
                    $msg = "Payment Request Has Been Rejected";                }
           }elseif($fthpnm->request_for == 'GST'){
                $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_gst` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");

             if($_GET['types']=='pendings'){

                 echo"<script>";

                 echo"document.location='../approvals/pendingapprovals.php'";

                 echo"</script>";

             }else{
                $redirecturl = 'finance/payapproval_gst.php';
                    echo"<script>";
                    echo"document.location='../".$redirecturl."'";
                    echo"</script>";
                 $msg = "Payment Request Has Been Rejected";

             }

           }elseif($fthpnm->request_for == 'Withdraw'){

             $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_withdraw` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");

             if($_GET['types']=='pendings'){

                 echo"<script>";

                 echo"document.location='../approvals/pendingapprovals.php'";

                 echo"</script>";

             }else{
                $redirecturl = 'finance/payapproval_withdraw.php';
                    echo"<script>";
                    echo"document.location='../".$redirecturl."'";
                    echo"</script>";
                 $msg = "Payment Request Has Been Rejected";

             }

           }elseif($fthpnm->request_for == 'Collection'){

             $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_collection` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");

             if($_GET['types']=='pendings'){

                 echo"<script>";

                 echo"document.location='../approvals/pendingapprovals.php'";

                 echo"</script>";

             }else{
                $redirecturl = 'finance/payapproval_collection.php';
                    echo"<script>";
                    echo"document.location='../".$redirecturl."'";
                    echo"</script>";
                 $msg = "Payment Request Has Been Rejected";

             }

           }elseif($fthpnm->request_for == 'Others'){

             $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_others` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");

             if($_GET['types']=='pendings'){

                 echo"<script>";

                 echo"document.location='../approvals/pendingapprovals.php'";

                 echo"</script>";

             }else{
                $redirecturl = 'finance/payapproval_others.php';
                    echo"<script>";
                    echo"document.location='../".$redirecturl."'";
                    echo"</script>";
                 $msg = "Payment Request Has Been Rejected";

             }

           }

        }else if (isset($_POST['rjctreq'])) { //Reject Section

           $gtpnm = mysqli_query($con, "SELECT * FROM `fin_all_pay_request`WHERE `id`='$allpayreqid'");

           $fthpnm = mysqli_fetch_object($gtpnm);

           if($fthpnm->request_for == 'Vendor'){

               $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `id`='$allpayreqid'");

               $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_vendor` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");

               $fnlstat2 = mysqli_query($con, "UPDATE `fin_payment_request_vendor_subprj` SET `status`='6' WHERE `payreqid`='$fthpnm->pay_request_id'");

               /*notification*/

               $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$payreqid."' AND `payreq_status` = '6'");

               $final_req = mysqli_fetch_object($supplierdetails);

               $last_id = $final_req->payreqid;

               $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");

               $empdtls = mysqli_fetch_object($empdetails);

               $empname = $empdtls->fullname;//Action Done by this person

               $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$payreqid."'");

               $requestby = mysqli_fetch_object($requestbydtls);

               $requestbyid = $requestby->payreq_by_id;//created by this person

               $notificationmsg = "Payment Request for Vendor having Request Amount: RS ".$requestby->payreq_amt." is Rejected by ".$empname;

               sendWfnotification($con,$notificationmsg,$last_id,"Vendor",'','',$requestbyid,"finance/mngmypayreq.php",'');

             /*notification*/

               if($_GET['types']=='pendings'){

                   echo"<script>";

                   echo"document.location='../approvals/pendingapprovals.php'";

                   echo"</script>";

               }else{
                    $redirecturl = 'finance/payapproval_vendor.php';
                    echo"<script>";
                    echo"document.location='../".$redirecturl."'";
                    echo"</script>";
                   $msg = "Payment Request Has Been Rejected";

               }

           }elseif($fthpnm->request_for == 'Supplier'){

             $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `id`='$allpayreqid'");

             $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_supplier` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");

             $fnlstat2 = mysqli_query($con, "UPDATE `fin_payment_request_supplier_pr` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");

             $fnlstat3 = mysqli_query($con, "UPDATE `fin_payment_request_supplier_transport` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");

             /*notification*/

               $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$payreqid."' AND `payreq_status` = '6'");

               $final_req = mysqli_fetch_object($supplierdetails);

               $last_id = $final_req->payreqid;

               $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");

               $empdtls = mysqli_fetch_object($empdetails);

               $empname = $empdtls->fullname;//Action Done by this person

               $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$payreqid."'");

               $requestby = mysqli_fetch_object($requestbydtls);

               $requestbyid = $requestby->payreq_by_id;//created by this person

               $notificationmsg = "Payment Request for Supplier having Request Amount: RS ".$requestby->payreq_amt." is Rejected by ".$empname;

               sendWfnotification($con,$notificationmsg,$last_id,"Supplier",'','',$requestbyid,"finance/mngmypayreq.php",'');

             /*notification*/

             if($_GET['types']=='pendings'){

                 echo"<script>";

                 echo"document.location='../approvals/pendingapprovals.php'";

                 echo"</script>";

             }else{
                $redirecturl = 'finance/payapproval_supplier.php';
                    echo"<script>";
                    echo"document.location='../".$redirecturl."'";
                    echo"</script>";
                 $msg = "Payment Request Has Been Rejected";

             }

           }elseif($fthpnm->request_for == 'Rent'){

             $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `id`='$allpayreqid'");

             $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_rent` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");

             $fnlstat2 = mysqli_query($con, "UPDATE `fin_payment_request_rent_details` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");

             /*notification*/

               $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$payreqid."' AND `payreq_status` = '6'");

               $final_req = mysqli_fetch_object($supplierdetails);

               $last_id = $final_req->payreqid;

               $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");

               $empdtls = mysqli_fetch_object($empdetails);

               $empname = $empdtls->fullname;//Action Done by this person

               $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$payreqid."'");

               $requestby = mysqli_fetch_object($requestbydtls);

               $requestbyid = $requestby->payreq_by_id;//created by this person

               $notificationmsg = "Payment Request for Rent having Request Amount: RS ".$requestby->payreq_amt." is Rejected by ".$empname;

               sendWfnotification($con,$notificationmsg,$last_id,"Rent",'','',$requestbyid,"finance/mngmypayreq.php",'');

             /*notification*/

             if($_GET['types']=='pendings'){

                 echo"<script>";

                 echo"document.location='../approvals/pendingapprovals.php'";

                 echo"</script>";

             }else{
                $redirecturl = 'finance/payapproval_rent.php';
                    echo"<script>";
                    echo"document.location='../".$redirecturl."'";
                    echo"</script>";
                 $msg = "Payment Request Has Been Rejected";

             }

           }elseif($fthpnm->request_for == 'GST'){

             $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `id`='$allpayreqid'");

             $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_gst` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");

             if($_GET['types']=='pendings'){

                 echo"<script>";

                 echo"document.location='../approvals/pendingapprovals.php'";

                 echo"</script>";

             }else{
                 $redirecturl = 'finance/payapproval_gst.php';
                    echo"<script>";
                    echo"document.location='../".$redirecturl."'";
                    echo"</script>";
                 $msg = "Payment Request Has Been Rejected";

             }

             /*notification*/

               $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$payreqid."' AND `payreq_status` = '6'");

               $final_req = mysqli_fetch_object($supplierdetails);

               $last_id = $final_req->payreqid;

               $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");

               $empdtls = mysqli_fetch_object($empdetails);

               $empname = $empdtls->fullname;//Action Done by this person

               $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$payreqid."'");

               $requestby = mysqli_fetch_object($requestbydtls);

               $requestbyid = $requestby->payreq_by_id;//created by this person

               $notificationmsg = "Payment Request for GST having Request Amount: RS ".$requestby->payreq_amt." is Rejected by ".$empname;

               sendWfnotification($con,$notificationmsg,$last_id,"GST",'','',$requestbyid,"finance/mngmypayreq.php",'');

             /*notification*/

           }elseif($fthpnm->request_for == 'Withdraw'){

             $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `id`='$allpayreqid'");

             $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_withdraw` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");

             /*notification*/

               $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$payreqid."' AND `payreq_status` = '6'");

               $final_req = mysqli_fetch_object($supplierdetails);

               $last_id = $final_req->payreqid;

               $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");

               $empdtls = mysqli_fetch_object($empdetails);

               $empname = $empdtls->fullname;//Action Done by this person

               $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$payreqid."'");

               $requestby = mysqli_fetch_object($requestbydtls);

               $requestbyid = $requestby->payreq_by_id;//created by this person

               $notificationmsg = "Payment Request for Withdraw having Request Amount: RS ".$requestby->payreq_amt." is Rejected by ".$empname;

               sendWfnotification($con,$notificationmsg,$last_id,"Withdraw",'','',$requestbyid,"finance/mngmypayreq.php",'');

             /*notification*/

             if($_GET['types']=='pendings'){

                 echo"<script>";

                 echo"document.location='../approvals/pendingapprovals.php'";

                 echo"</script>";

             }else{
                 $redirecturl = 'finance/payapproval_withdraw.php';
                    echo"<script>";
                    echo"document.location='../".$redirecturl."'";
                    echo"</script>";
                 $msg = "Payment Request Has Been Rejected";

             }

           }elseif($fthpnm->request_for == 'Collection'){

             $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `id`='$allpayreqid'");

             $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_collection` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");

              /*notification*/

               $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$payreqid."' AND `payreq_status` = '6'");

               $final_req = mysqli_fetch_object($supplierdetails);

               $last_id = $final_req->payreqid;

               $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");

               $empdtls = mysqli_fetch_object($empdetails);

               $empname = $empdtls->fullname;//Action Done by this person

               $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$payreqid."'");

               $requestby = mysqli_fetch_object($requestbydtls);

               $requestbyid = $requestby->payreq_by_id;//created by this person

               $notificationmsg = "Payment Request for Collection having Request Amount: RS ".$requestby->payreq_amt." is Rejected by ".$empname;

               sendWfnotification($con,$notificationmsg,$last_id,"Collection",'','',$requestbyid,"finance/mngmypayreq.php",'');

               /*notification*/

             if($_GET['types']=='pendings'){

                 echo"<script>";

                 echo"document.location='../approvals/pendingapprovals.php'";

                 echo"</script>";

             }else{
                 $redirecturl = 'finance/payapproval_collection.php';
                    echo"<script>";
                    echo"document.location='../".$redirecturl."'";
                    echo"</script>";
                 $msg = "Payment Request Has Been Rejected";

             }

           }elseif($fthpnm->request_for == 'Others'){

             $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `id`='$allpayreqid'");

             $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_others` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");

             if($_GET['types']=='pendings'){

                 echo"<script>";

                 echo"document.location='../approvals/pendingapprovals.php'";

                 echo"</script>";

             }else{
                $redirecturl = 'finance/payapproval_others.php';
                    echo"<script>";
                    echo"document.location='../".$redirecturl."'";
                    echo"</script>";
                 $msg = "Payment Request Has Been Rejected";

             }

             /*notification*/

               $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$payreqid."' AND `payreq_status` = '6'");

               $final_req = mysqli_fetch_object($supplierdetails);

               $last_id = $final_req->payreqid;

               $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");

               $empdtls = mysqli_fetch_object($empdetails);

               $empname = $empdtls->fullname;//Action Done by this person

               $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$payreqid."'");

               $requestby = mysqli_fetch_object($requestbydtls);

               $requestbyid = $requestby->payreq_by_id;//created by this person

               $notificationmsg = "Payment Request for Others having Request Amount: RS ".$requestby->payreq_amt." is Rejected by ".$empname;

               sendWfnotification($con,$notificationmsg,$last_id,"Others",'','',$requestbyid,"finance/mngmypayreq.php",'');

               /*notification*/

           }elseif($fthpnm->request_for == 'Transporter'){

             $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `id`='$allpayreqid'");

             $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_transporter` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");

              /*notification*/

               $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$payreqid."' AND `payreq_status` = '6'");

               $final_req = mysqli_fetch_object($supplierdetails);

               $last_id = $final_req->payreqid;

               $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");

               $empdtls = mysqli_fetch_object($empdetails);

               $empname = $empdtls->fullname;//Action Done by this person

               $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$payreqid."'");

               $requestby = mysqli_fetch_object($requestbydtls);

               $requestbyid = $requestby->payreq_by_id;//created by this person

               $notificationmsg = "Payment Request for Transporter having Request Amount: RS ".$requestby->payreq_amt." is Rejected by ".$empname;

               sendWfnotification($con,$notificationmsg,$last_id,"Transporter",'','',$requestbyid,"finance/mngmypayreq.php",'');

               /*notification*/

               if($_GET['types']=='pendings'){

                 echo"<script>";

                 echo"document.location='../approvals/pendingapprovals.php'";

                 echo"</script>";

               }else{
                $redirecturl = 'finance/payapproval_transporter.php';
                    echo"<script>";
                    echo"document.location='../".$redirecturl."'";
                    echo"</script>";
                 $msg = "Payment Request Has Been Rejected";

               }

           }

        }

       }else {

           $msg = "Review Can Not Be Added Twice for The Same Stage Approval";

           /*if($_GET['types']=='pendings'){

               echo"<script>";

               echo"document.location='../approvals/pendingapprovals.php'";

               echo"</script>";

           }else{

               $msg = "Payment Request Has Been Rejected";

           }*/

       }

   }

   ?>

<?php

   if(isset($_POST['aprvpayreq'])) {
     $preqid = $_GET['id'];//payment request id

     $requestid = $_GET['reqid'];// id

     $holdobjmsg = mysqli_real_escape_string($con, $_POST['holdobjmsg']);

     $aprvstg = mysqli_real_escape_string($con, $_POST['aprvstg']);

     $msg_by = $_SESSION['ERP_SESS_ID'];

     $created_on = date('Y-m-d H:i:s');

     if ($aprvstg == 1) {

         $payment_status = 1;

     }else {

         $payment_status = 2;

     }

     $sqlqr = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`payreq_status`, `stat_msg_by`, `created_on`) VALUES ('$preqid', '$allpreqid', '$holdobjmsg', '$aprvstg','$payment_status', '$msg_by', '$created_on')");

     if ($sqlqr) {

       if ($aprvstg == 1) {

         $reqstatus = 1;

       } 

       else {

         $reqstatus = 2;

       }

       $updqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='$reqstatus' WHERE `id`='$requestid' AND `pay_request_id`='$preqid'");

       if ($updqr) {

         $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$preqid."' AND `payreq_status` = '".$reqstatus."' order by id desc limit 1");

         $final_req = mysqli_fetch_object($supplierdetails);

         $last_id = $final_req->payreqid;

         $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");

         $empdtls = mysqli_fetch_object($empdetails);

         $empname = $empdtls->fullname;//Action Done by this person

         $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$preqid."'");

         $requestby = mysqli_fetch_object($requestbydtls);

         $requestbyid = $requestby->payreq_by_id;//created by this person

         $reqfor = $requestby->request_for;//reuest for

         if($reqfor == "Supplier") {

           $notificationmsg = "Payment Request for Supplier having Request Amount: RS ".$requestby->payreq_amt." is Released by ".$empname;

           sendWfnotification($con,$notificationmsg,$last_id,"Supplier",'','',$requestbyid,"/finance/mngmypayreq.php",'');
           $redirecturl = 'finance/payapproval_supplier.php';
         }elseif($reqfor == "Vendor") {
           $notificationmsg = "Payment Request for Vendor having Request Amount: RS ".$requestby->payreq_amt." is Released by ".$empname;
           sendWfnotification($con,$notificationmsg,$last_id,"Vendor",'','',$requestbyid,"/finance/mngmypayreq.php",'');
           $redirecturl = 'finance/payapproval_vendor.php';
         }elseif ($reqfor == "Transporter") {
             $notificationmsg ="Payment Request for Transport having Request Amount: RS ".$requestby->payreq_amt." is Released by ".$empname;
             sendWfnotification($con,$notificationmsg,$last_id,"Transporter",'','',$requestbyid,"/finance/mngmypayreq.php",'');
             $redirecturl = 'finance/payapproval_transporter.php';
         }elseif ($reqfor == "Collection") {
             $notificationmsg ="Payment Request for Collection having Request Amount: RS ".$requestby->payreq_amt." is Released by ".$empname;
             sendWfnotification($con,$notificationmsg,$last_id,"Collection",'','',$requestbyid,"/finance/mngmypayreq.php",'');
             $redirecturl = 'finance/payapproval_collection.php';
         }elseif ($reqfor == "Withdraw") {
             $notificationmsg ="Payment Request for Withdraw having Request Amount: RS ".$requestby->payreq_amt." is Released by ".$empname;
             sendWfnotification($con,$notificationmsg,$last_id,"Withdraw",'','',$requestbyid,"/finance/mngmypayreq.php",'');
             $redirecturl = 'finance/payapproval_withdraw.php';
         }elseif ($reqfor == "GST") {
             $notificationmsg ="Payment Request for GST having Request Amount: RS ".$requestby->payreq_amt." is Released by ".$empname;
             sendWfnotification($con,$notificationmsg,$last_id,"GST",'','',$requestbyid,"/finance/mngmypayreq.php",'');
             $redirecturl = 'finance/payapproval_gst.php';
         }elseif ($reqfor == "Others") {
             $notificationmsg ="Payment Request for Others having Request Amount: RS ".$requestby->payreq_amt." is Released by ".$empname;
             sendWfnotification($con,$notificationmsg,$last_id,"Others",'','',$requestbyid,"/finance/mngmypayreq.php",'');
             $redirecturl = 'finance/payapproval_others.php';
         }

         if($_GET['types']=='pendings'){

             echo"<script>";

             echo"document.location='../approvals/pendingapprovals.php'";

             echo"</script>";

         }else{
             echo"<script>";
                echo"document.location='../".$redirecturl."'";
                echo"</script>";
             $msg = "Payment Has Been Released";

         }

       }

       else {

         if($_GET['types']=='pendings'){

             echo"<script>";

             echo"document.location='../approvals/pendingapprovals.php'";

             echo"</script>";

         }else{

             $msg = "Payment Can't be released";

         }

         

       }

     }

   

   }

   if(isset($_POST['rjctpayreq'])){//reject
     $preqid = $_GET['id'];//payment request id
     $requestid = $_GET['reqid'];// id
     $holdobjmsg = mysqli_real_escape_string($con, $_POST['holdobjmsg']);
     $msg_by = $_SESSION['ERP_SESS_ID'];
     $created_on = date('Y-m-d H:i:s');
     $sqlqr = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`payreq_status`, `stat_msg_by`, `created_on`) VALUES ('$preqid', '$requestid', '$holdobjmsg', '$aprvstg','6', '$msg_by', '$created_on')");
    if ($sqlqr) {
       $updqr = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status` = '6' WHERE `pay_request_id`='$preqid'");
        $supplierdetails = mysqli_query($con, "SELECT * FROM `fin_payreq_aprvl_msg` WHERE `payreqid` = '".$preqid."' AND `payreq_status` = '6'");
         $final_req = mysqli_fetch_object($supplierdetails);
         $last_id = $final_req->payreqid;
         $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$final_req->stat_msg_by."'");
         $empdtls = mysqli_fetch_object($empdetails);
         $empname = $empdtls->fullname;//Action Done by this person
         $requestbydtls = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='".$preqid."'");
         $requestby = mysqli_fetch_object($requestbydtls);
         $requestbyid = $requestby->payreq_by_id;//created by this person
         $reqfor = $requestby->request_for;//reuest for
         if($reqfor == "Supplier") {
           $notificationmsg = "Payment Request for Supplier having Request Amount: RS ".$requestby->payreq_amt." is Reject by ".$empname;
           sendWfnotification($con,$notificationmsg,$last_id,"Supplier",'','',$requestbyid,"/finance/mngmypayreq.php",'');
            $redirecturl = 'finance/payapproval_supplier.php';
         }elseif($reqfor == "Vendor") {
           $notificationmsg = "Payment Request for Vendor having Request Amount: RS ".$requestby->payreq_amt." is Reject by ".$empname;
           sendWfnotification($con,$notificationmsg,$last_id,"Vendor",'','',$requestbyid,"/finance/mngmypayreq.php",'');
           $redirecturl = 'finance/payapproval_vendor.php';
         }elseif ($reqfor == "Transporter") {
             $notificationmsg ="Payment Request for Transport having Request Amount: RS ".$requestby->payreq_amt." is Reject by ".$empname;
             sendWfnotification($con,$notificationmsg,$last_id,"Transporter",'','',$requestbyid,"/finance/mngmypayreq.php",'');
             $redirecturl = 'finance/payapproval_transporter.php';
         }elseif ($reqfor == "Collection") {
             $notificationmsg ="Payment Request for Collection having Request Amount: RS ".$requestby->payreq_amt." is Reject by ".$empname;
             sendWfnotification($con,$notificationmsg,$last_id,"Collection",'','',$requestbyid,"/finance/mngmypayreq.php",'');
             $redirecturl = 'finance/payapproval_collection.php';
         }elseif ($reqfor == "Withdraw") {
             $notificationmsg ="Payment Request for Withdraw having Request Amount: RS ".$requestby->payreq_amt." is Reject by ".$empname;
             sendWfnotification($con,$notificationmsg,$last_id,"Withdraw",'','',$requestbyid,"/finance/mngmypayreq.php",'');
             $redirecturl = 'finance/payapproval_withdraw.php';
         }elseif ($reqfor == "GST") {
             $notificationmsg ="Payment Request for GST having Request Amount: RS ".$requestby->payreq_amt." is Reject by ".$empname;
             sendWfnotification($con,$notificationmsg,$last_id,"GST",'','',$requestbyid,"/finance/mngmypayreq.php",'');
             $redirecturl = 'finance/payapproval_gst.php';
         }elseif ($reqfor == "Others") {
             $notificationmsg ="Payment Request for Others having Request Amount: RS ".$requestby->payreq_amt." is Reject by ".$empname;
             sendWfnotification($con,$notificationmsg,$last_id,"Others",'','',$requestbyid,"/finance/mngmypayreq.php",'');
             $redirecturl = 'finance/payapproval_others.php';
         }
         if($_GET['types']=='pendings'){
               echo"<script>";
               echo"document.location='../approvals/pendingapprovals.php'";
               echo"</script>";
         }else{
            echo"<script>";
            echo"document.location='../".$redirecturl."'";
            echo"</script>";
             $msg = "Payment Has Been Rejected after Hold";
         }

    }

   }

   ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>View Payment Request Details: Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">
        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>    
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>
            $(document).ready(function() { 
            
              startclock ();
            
            })
            
        </script>
        <script>
            // Form Validation
            
            $(document).ready(function(){
            
              
            
              $("#aprvreq, #holdreq, #objreq, #rjctreq").click(function(){
            
                
            
                var reqaprvlmsg = $("#reqaprvlmsg").val();
            
            
            
                if(reqaprvlmsg =='') {
            
                  $('#reqaprvlmsg').css("border","2px solid #ec1313");
            
                  alert("Kindly provide your desired instructions or message");
            
                  $('#reqaprvlmsg').focus();
            
                  return false;
            
                }
            
            
            
                else {
            
                  return true;
            
                }
            
              });
            
            });
            
        </script>
        <!-- Payable Amount Calculation -->
        <script type="text/javascript">
            function calc() {
            
              var ttl_tds = 0;
            
              var fnl_payamt = 0;
            
            
            
              var subprj_val = $("#spval").val();
            
              var reqamt = $("#reqamt").val();
            
              var tds_cent = $("#tds_cent").val();
            
            
            
              ttl_tds = ((reqamt * tds_cent)/100).toFixed(2);
            
              fnl_payamt = (reqamt - ttl_tds).toFixed(2);
            
            
            
              if (parseInt(fnl_payamt) > parseInt(reqamt)) {
            
                alert('Enter Valid TDS Deduction Percentage');
            
                $("#tds_cent").val('');
            
                $("#tds_val").val('');
            
                $("#payable_amt").val('');
            
              }
            
              else {
            
                $("#tds_val").val(ttl_tds);
            
                $("#payable_amt").val(fnl_payamt);
            
              }
            
            }
            
        </script>
        <!-- End of Payable Amount Calculation -->
    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
                <?php require_once('../header.php'); // include Header Portion ?>
                <?php require_once('../menu.php'); // include Menu Portion ?>
            </nav>
            <?php
                if (isset($_GET['id'])) {
                
                  $prid = $_GET['id'];
                
                  echo "SELECT x.*, y.fullname FROM `fin_payment_request` x, `mstr_emp` y WHERE x.`reqbyid`=y.`id` AND x.`status`='1' AND x.`id`='$prid'";
                
                  $getpr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payment_request` x, `mstr_emp` y WHERE x.`reqbyid`=y.`id` AND x.`status`='1' AND x.`id`='$prid'");
                
                  $fthpr = mysqli_fetch_object($getpr);
                
                }
                
                ?>
            <div id="page-wrapper">
                <section class="top-sec">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <h3 class="page-header alert-success p-3 mb-2 text-center fw-bolder text-uppercase" style="color: #900c09; ">View Payment Request Details</h3>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="text-right">
                                <button onClick='javascript:history.go(<?php if(isset($msg)) { echo '-2'; } else { echo $history; } ?>)' class="btn btn-warning fw-bolder">Back</button>
                            </div>
                        </div>
                    </div>
                    <!-- /.row -->
                    <div class="row">
                        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>
                        <div class="row" style="margin: auto;">
                            <fieldset>
                                <legend>
                                    <h5><b style="color: #2bc59b; margin-left: 20px;">Details</b></h5>
                                </legend>
                                <div class="form-row">
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Request Date: </label>
                                            <?php echo $fthpr->payreqdt; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Request By: </label>
                                            <?php echo $fthpr->fullname; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Employee Code of Request By: </label>
                                            <?php echo $fthpr->empcode; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Payment Request For: </label>
                                            <?php echo $fthpr->payreqfor; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Created On: </label>
                                            <?php echo $fthpr->created_on; ?>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- Supplier Details -->
                            <?php
                                if ($fthpr->payreqfor == "Supplier") {
                                
                                  $preqid = $_GET['id'];
                                
                                  $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$preqid'");
                                
                                  $fthsplr = mysqli_fetch_object($splrqr);
                                
                                ?>
                            <fieldset>
                                <legend>
                                    <h5><b style="color: #2bc59b; margin-left: 20px;">Supplier Payment Request Details</b></h5>
                                </legend>
                                <div class="form-row">
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Supplier Name: </label>
                                            <?php echo $fthsplr->supplier_name; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Debit/Credit Balance: </label>
                                            &#x20B9; <?php echo $fthsplr->dcbal; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Credit Limit: </label>
                                            &#x20B9; <?php echo $fthsplr->crlim; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Project Name: </label>
                                            <?php echo $fthsplr->pname; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>PO Number: </label>
                                            <?php echo $fthsplr->po_num; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>PO Date: </label>
                                            <?php echo $fthsplr->podt; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>PO Amount: </label>
                                            &#x20B9; <?php echo $fthsplr->poamt; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Transportation Amount: </label>
                                            &#x20B9; <?php echo $fthsplr->trnsprtamt; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Inspection Amount: </label>
                                            &#x20B9; <?php echo $fthsplr->inspcamt; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label>Message: </label>
                                            <?php echo $fthsplr->reqmsg; ?>
                                        </div>
                                    </div>
                                </div>
                                <?php /* old code ?>
                                <legend>
                                    <h6><b style="color: #a74212f2; margin-left: 20px;">PR Details</b></h6>
                                </legend>
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-responsive">
                                            <thead>
                                                <tr>
                                                    <!-- <th>Sl. No.</th> -->
                                                    <th>Request No.</th>
                                                    <!-- <th>PR No.</th> -->
                                                    <th>Sub Project</th>
                                                    <th>BMS</th>
                                                    <th>Work Desc (Alias)</th>
                                                    <th>PR Amount</th>
                                                    <th>Paid</th>
                                                    <th>Balance</th>
                                                    <th>Request Amount</th>
                                                </tr>
                                            </thead>
                                            <?php 
                                                $rqstid = $fthpr->id;
                                                
                                                $splrid = $fthsplr->id;
                                                
                                                $prqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_supplier_pr` WHERE `payreq_id`='$rqstid' AND `splr_req_id`='$splrid'");
                                                
                                                $a = 1;
                                                
                                                while ($fthprs = mysqli_fetch_object($prqr)) {
                                                
                                                ?>
                                            <tbody>
                                                <tr>
                                                    <!-- <td><?php //echo $a; ?></td> -->
                                                    <td><?php echo $fthprs->sreqnum; ?></td>
                                                    <!-- <td><?php //echo $fthprs->prnum; ?></td> -->
                                                    <td><?php echo $fthprs->subprj; ?></td>
                                                    <td><?php echo $fthprs->bmsnm ? $fthprs->bmsnm : "Not Available"; ?></td>
                                                    <td><?php
                                                        $bms_qry = mysqli_query($con,"SELECT y.`alias_name` FROM `prj_sub_bms` y WHERE  y.`sub_bms`='$fthprs->bmsnm' AND  y.`project_id`='$fthsplr->prjctnm' AND find_in_set ('$fthprs->subprjid',sproject_id)");
                                                        
                                                        $bms_ftch = mysqli_fetch_object($bms_qry);
                                                        
                                                        if(!empty($bms_ftch->alias_name)){echo $bms_ftch->alias_name;}else{echo "Not Available"; };
                                                        
                                                        ?>
                                                    </td>
                                                    <td>&#x20B9; <?php echo $fthprs->pramt; ?></td>
                                                    <td>&#x20B9; <?php echo $fthprs->paid_amt; ?></td>
                                                    <td>&#x20B9; <?php echo $fthprs->remain_bal; ?></td>
                                                    <td>&#x20B9; <?php echo $fthprs->reqamt; ?></td>
                                                </tr>
                                            </tbody>
                                            <?php $a++; } ?>
                                            <tbody>
                                                <tr>
                                                    <th colspan="4">Total: </th>
                                                    <th>&#x20B9; <?php echo $fthsplr->total_pramt; ?></th>
                                                    <th>&#x20B9; <?php echo $fthsplr->ttl_paid_amt; ?></th>
                                                    <th>&#x20B9; <?php echo $fthsplr->ttl_balance; ?></th>
                                                    <th>&#x20B9; <?php echo $fthsplr->ttl_reqamt; ?></th>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-9">
                                        <legend>
                                            <h6><b style="color: #a74212f2; margin-left: 20px;">Transportation Details</b></h6>
                                        </legend>
                                        <div class="col-lg-12">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-responsive">
                                                    <thead>
                                                        <tr>
                                                            <th>Sl No.</th>
                                                            <th>Request No.</th>
                                                            <th>Transportation Reason</th>
                                                            <th>Request Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <?php
                                                        $prq_id = $fthpr->id;
                                                        
                                                        $splr_id = $fthsplr->id;
                                                        
                                                        
                                                        
                                                        $strqr = mysqli_query($con, "SELECT x.*,y.subtypenm FROM `fin_payment_request_supplier_transport` x, `fin_grouping_subtype` y WHERE x.`trns_rsn`=y.`id` AND x.`payreq_id`='$prq_id' AND x.`splr_req_id`='$splr_id'");
                                                        
                                                        $q = 1;
                                                        
                                                        while ($fchtr = mysqli_fetch_object($strqr)) {
                                                        
                                                        ?>
                                                    <tbody>
                                                        <tr>
                                                            <td><?php echo $q; ?></td>
                                                            <td><?php echo $fchtr->streqnum; ?></td>
                                                            <td><?php echo $fchtr->subtypenm; ?></td>
                                                            <td>&#x20B9; <?php echo $fchtr->trans_req; ?></td>
                                                        </tr>
                                                    </tbody>
                                                    <?php $q++; } ?>
                                                    <tbody>
                                                        <tr>
                                                            <th colspan="3">Total Transportation Amount: </th>
                                                            <th>&#x20B9; <?php echo $fthsplr->ttl_trns_amt; ?></th>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <legend>
                                            <h6><b style="color: #a74212f2; margin-left: 20px;">Final Amount</b></h6>
                                        </legend>
                                        <div class="form-group">
                                            <label>Final Request Amount: </label>
                                            &#x20B9; <?php echo $fthsplr->final_req_amt; ?>
                                        </div>
                                    </div>
                                </div>
                                <?php */?>
                            </fieldset>
                            <div class="clearfix"></div>
                            <div class="table-responsive">
                                <!-- PO Details here-->
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Sl. No.</th>
                                            <th>PO No.</th>
                                            <th>Project</th>
                                            <th>PO Amount</th>
                                            <th>Request Amounts</th>
                                            <th>Paid</th>
                                            <th>Payment Pending</th>
                                            <th>Inprocess Amount</th>
                                            <th>Balance</th>
                                        </tr>
                                    </thead>
                                    <?php 
                                        $po_nm = $fthsplr->po_num;
                                        
                                        $po_details = mysqli_query($con,"SELECT * FROM `prj_po_order` WHERE `status`='1' AND `po_no`='$po_nm'");
                                        
                                        $i = 1;
                                        
                                        $alltotal = 0;
                                        
                                        while($pr_ftch= mysqli_fetch_object($po_details)) {
                                        
                                          $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$pr_ftch->prj_id'");
                                        
                                          $fthpnm = mysqli_fetch_object($gtpnm);
                                        
                                          $inprocessamount = mysqli_query($con, "SELECT SUM(final_req_amt) as sum_pay FROM fin_payment_request_supplier where po_num = '".$po_nm."' and `status`='1'");
                                        
                                          $processamt = mysqli_fetch_object($inprocessamount);
                                        
                                          $paidamount = mysqli_query($con, "SELECT SUM(pr_paid_amnt) as paid_sum FROM fin_payment_entry_supplier where ponum = '".$po_nm."' and `status`='1'");
                                        
                                          $paidamt = mysqli_fetch_object($paidamount);
                                        
                                          $poid = $pr_ftch->id;
                                        
                                        ?>
                                    <tbody>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td class="openpomodal" data-toggle="modal" data-target="#poopenmodal"  data-poid="<?php echo $poid; ?>" style="color:#0000FF; cursor:pointer; font-size:12px">
                                                <?php echo $po_nm; ?>
                                                <input type="hidden" class="form-control" name="ponum[]" id="prnum<?php echo $i; ?>" value="<?php echo $po_nm; ?>" readonly>
                                            </td>
                                            <td>
                                                <?php 
                                                    echo $fthpnm->pname;
                                                    
                                                    ?>    
                                            </td>
                                            <td>
                                                <?php
                                                    echo $pr_ftch->total_sum_all;
                                                    
                                                    ?>
                                            </td>
                                            <td>
                                                &#x20B9;<?php
                                                    echo $fthsplr->ttl_reqamt;
                                                    
                                                    ?>
                                            </td>
                                            <td>
                                                &#x20B9;<?php if($paidamt->paid_sum != ''){ echo $paidamt->paid_sum;}else{ echo "0.00";}?>
                                            </td>
                                            <td>
                                                &#x20B9;<?php if($paidamt->paid_sum != ''){ echo $processamt->sum_pay-$paidamt->paid_sum;}else{ echo $processamt->sum_pay-'0.00';}?>
                                            </td>
                                            <td>
                                                &#x20B9;<?php $process = $processamt->sum_pay - $paidamt->paid_sum; echo number_format((float)$process, 2, '.', ''); ?>
                                            </td>
                                            <td>
                                                &#x20B9;<?php $balance = $pr_ftch->total_sum_all-$processamt->sum_pay; echo number_format((float)$balance, 2, '.', ''); ?>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <?php $i++; unset($sum_ttl); }?>
                                </table>
                            </div>
                            <!-- PR Details here-->
                            <fieldset>
                                <div id="prdetails" class="well well-sm" data-toggle="collapse" data-target="#prdetailsdiv"> 
                                    <span style="color:#0000FF; text-decoration:underline; cursor:pointer; font-size:12px"> 
                                    <i class="fa fa-hand-o-right"></i> Click Here To See PR Details 
                                    </span> 
                                </div>
                                <div id="prdetailsdiv" class="col-lg-12 collapse">
                                    <legend>
                                        <h6><b style="color: #2bc59b; margin-left: 20px;">PR Details</b></h6>
                                    </legend>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-responsive">
                                                <thead>
                                                    <tr>
                                                        <!-- <th>Sl. No.</th> -->
                                                        <th>Request No.</th>
                                                        <!-- <th>PR No.</th> -->
                                                        <th>Sub Project</th>
                                                        <th>BMS</th>
                                                        <th>Work Desc (Alias)</th>
                                                        <th>PR Amount</th>
                                                        <th>Request Amounts</th>
                                                        <th>Paid</th>
                                                        <th>In Process</th>
                                                        <th>Balance</th>
                                                    </tr>
                                                </thead>
                                                <?php 
                                                    $rqstid = $fthpr->id;
                                                    
                                                    $splrid = $fthsplr->id;
                                                    
                                                    $prqr = mysqli_query($con, "SELECT * FROM `fin_payment_request_supplier_pr` WHERE `payreq_id`='$rqstid' AND `splr_req_id`='$splrid' AND `po_num`='$po_nm' ");
                                                    
                                                    $a = 1;
                                                    
                                                    while ($fthprs = mysqli_fetch_object($prqr)) {
                                                    
                                                      $inprocessamount = mysqli_query($con, "SELECT SUM(reqamt) as sum_pay FROM fin_payment_request_supplier_pr where po_num = '".$po_nm."' and `status`='1'");
                                                    
                                                      $processamt = mysqli_fetch_object($inprocessamount);
                                                    
                                                      $paidamount = mysqli_query($con, "SELECT SUM(paid_amt) as paid_sum FROM fin_payment_request_supplier_pr where po_num = '".$po_nm."' and `status`='1'");
                                                    
                                                      $paidamt = mysqli_fetch_object($paidamount);
                                                    
                                                      $singleinprocessamount = mysqli_query($con, "SELECT SUM(reqamt) as sum_singpay FROM fin_payment_request_supplier_pr where po_num = '".$po_nm."' AND sreqnum = '".$fthprs->sreqnum."' and `status`='1'");
                                                    
                                                      $singleprocessamt = mysqli_fetch_object($singleinprocessamount);
                                                    
                                                    ?>
                                                <tbody>
                                                    <tr>
                                                        <!-- <td><?php //echo $a; ?></td> -->
                                                        <td><?php echo $fthprs->sreqnum; ?></td>
                                                        <!-- <td><?php //echo $fthprs->prnum; ?></td> -->
                                                        <td><?php echo $fthprs->subprj; ?></td>
                                                        <td><?php echo $fthprs->bmsnm ? $fthprs->bmsnm : "Not Available"; ?></td>
                                                        <td><?php
                                                            $sub_projectid = mysqli_query($con,"SELECT y.`id` FROM `prj_subproject` y WHERE  y.`spname`='$fthprs->subprj'"); 
                                                            
                                                            $spftchd = mysqli_fetch_object($sub_projectid);
                                                            
                                                            $bms_qry = mysqli_query($con,"SELECT y.`alias_name` FROM `prj_sub_bms` y WHERE  y.`sub_bms`='$fthprs->bmsnm' AND  y.`project_id`='$fthsplr->prjctnm' AND y.`sproject_id` = '$spftchd->id'");
                                                            
                                                            $bms_ftch = mysqli_fetch_object($bms_qry);
                                                            
                                                            if(!empty($bms_ftch->alias_name)){echo $bms_ftch->alias_name;}else{echo "Not Available"; };
                                                            
                                                            ?>
                                                        </td>
                                                        <td>&#x20B9; <?php echo $fthprs->pramt; ?></td>
                                                        <td>&#x20B9; <?php echo $fthprs->reqamt; ?></td>
                                                        <td>&#x20B9; <?php echo $fthprs->paid_amt; ?></td>
                                                        <td>&#x20B9;<?php $process = $processamt->sum_pay - $paidamt->paid_sum; echo number_format((float)$process, 2, '.', ''); ?></td>
                                                        <td>&#x20B9; <?php $balanc = $fthprs->pramt-$processamt->sum_pay;echo number_format((float)$balanc, 2, '.', ''); ?></td>
                                                    </tr>
                                                </tbody>
                                                <?php $a++; } ?>
                                                <tbody>
                                                    <tr>
                                                        <th colspan="4">Total: </th>
                                                        <th>&#x20B9; <?php echo $fthsplr->total_pramt; ?></th>
                                                        <th>&#x20B9; <?php echo $fthsplr->ttl_reqamt; ?></th>
                                                        <th> <?php //echo $fthsplr->ttl_paid_amt; ?></th>
                                                        <th><?php //echo $fthsplr->ttl_balance; ?></th>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- Transport Details here-->
                            <fieldset>
                                <div id="transportdetails" class="well well-sm" data-toggle="collapse" data-target="#transportdetailsdiv"> 
                                    <span style="color:#0000FF; text-decoration:underline; cursor:pointer; font-size:12px"> 
                                    <i class="fa fa-hand-o-right"></i> Click Here To See Other Details
                                    </span> 
                                </div>
                                <div id="transportdetailsdiv" class="col-lg-12 collapse">
                                    <div class="row">
                                        <div class="col-lg-9">
                                            <legend>
                                                <h6><b style="color: #2bc59b; margin-left: 20px;">Other Details</b></h6>
                                            </legend>
                                            <div class="col-lg-12 col-md-12 col-sm-12">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-responsive">
                                                        <thead>
                                                            <tr>
                                                                <th>Sl No.</th>
                                                                <th>Request No.</th>
                                                                <th>Other Reason</th>
                                                                <th>Request Amount</th>
                                                                <th>Paid Amount</th>
                                                                <th>Balance Amount</th>
                                                            </tr>
                                                        </thead>
                                                        <?php
                                                            $prq_id = $fthpr->id;
                                                            
                                                            $splr_id = $fthsplr->id;
                                                            
                                                            
                                                            
                                                            $strqr = mysqli_query($con, "SELECT x.*,y.subtypenm FROM `fin_payment_request_supplier_transport` x, `fin_grouping_subtype` y WHERE x.`trns_rsn`=y.`id` AND x.`payreq_id`='$prq_id' AND x.`splr_req_id`='$splr_id'");
                                                            
                                                            $q = 1;
                                                            
                                                            while ($fchtr = mysqli_fetch_object($strqr)) {
                                                            
                                                            ?>
                                                        <tbody>
                                                            <tr>
                                                                <td><?php echo $q; ?></td>
                                                                <td><?php echo $fchtr->streqnum; ?></td>
                                                                <td><?php echo $fchtr->subtypenm; ?></td>
                                                                <td>&#x20B9; <?php echo $fchtr->trans_req; ?></td>
                                                                <td>&#x20B9;<?php echo 0;//echo $fchtr->trans_req; ?></td>
                                                                <td>&#x20B9;<?php echo 0;//echo $fchtr->trans_req; ?></td>
                                                            </tr>
                                                        </tbody>
                                                        <?php $q++; } ?>
                                                        <tbody>
                                                            <tr>
                                                                <th colspan="3">Total Transportation Amount: </th>
                                                                <th>&#x20B9; <?php echo $fthsplr->ttl_trns_amt; ?></th>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <legend>
                                                <h6><b style="color: #2bc59b; margin-left: 20px;">Final Amount</b></h6>
                                            </legend>
                                            <div class="form-group">
                                                <label>Final Request Amount: </label>
                                                &#x20B9; <?php echo $fthsplr->final_req_amt; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- end details -->
                            <!-- Messages During Supplier Approval -->
                            <?php 
                                $req_id = $_GET['id'];
                                
                                $msgqr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$req_id'");
                                
                                if (mysqli_num_rows($msgqr) > 0) {
                                
                                ?>
                            <fieldset>
                                <legend>
                                    <h5><b style="color: #2bc59b; margin-left: 20px;">Message/Instructions During Approval</b></h5>
                                </legend>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Approval Stage</th>
                                                    <th>Approved By</th>
                                                    <th>Message/Instructions</th>
                                                    <th>Date</th>
                                                    <th>Time</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php } while ($getmsg = mysqli_fetch_object($msgqr)) { 
                                                    $approveTime = $getmsg->created_on;
                                                    
                                                    $newapproveTime = date('h:i A', strtotime($approveTime));
                                                    
                                                    $newdate = date('Y:m:d', strtotime($approveTime));
                                                    
                                                    ?>
                                                <tr>
                                                    <td><?php echo $getmsg->reqaprvstg; ?></td>
                                                    <td><?php echo $getmsg->fullname; ?></td>
                                                    <td><?php echo $getmsg->reqaprvlmsg; ?></td>
                                                    <td><?php echo $newdate; ?></td>
                                                    <td><?php echo $newapproveTime; ?></td>
                                                </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- End of Messages During Supplier Approval -->
                            <!-- Supplier Review Section -->
                            <?php 
                                if (!isset($msg)) {
                                
                                  if(isset($_GET['id']) && isset($_GET['reqid'])) { 
                                
                                    $pay_req_id = $_GET['id'];
                                
                                    $all_payreq_id = $_GET['reqid'];
                                
                                
                                
                                    $dtlqr = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='$all_payreq_id'");
                                
                                    if (mysqli_num_rows($dtlqr) > 0) {
                                
                                      $gtdtls = mysqli_fetch_object($dtlqr);
                                
                                      if (($gtdtls->total_aprv_stage != $gtdtls->current_aprvl_stage) && ($gtdtls->payreq_status == '1' || $gtdtls->payreq_status == '2')) { 
                                
                                ?>
                            <div class="col-lg-12">
                                <legend>
                                    <center>
                                        <h5 style="font-weight: bolder; color: #bf5306;">Supplier Review Section</h5>
                                    </center>
                                </legend>
                                <form name="form" method="post" class="forms-sample">
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="reqaprvlmsg">Any Message/Instruction</label>
                                                        <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="reqaprvstg">Approval Stage</label>
                                                        <input type="text" class="form-control" name="reqaprvstg" id="reqaprvstg" value="<?php echo $gtdtls->nxt_aprvl_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="ttlaprvstg">Total Approval Stages</label>
                                                        <input type="text" class="form-control" name="ttlaprvstg" id="ttlaprvstg" value="<?php echo $gtdtls->total_aprv_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="reqfor">Request For</label>
                                                        <input type="text" class="form-control" name="reqfor" id="reqfor" value="Supplier" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <input type="submit" name="aprvreq" id="aprvreq" value="Approve" class="btn btn-success mr-2" onclick="return confirm('Are You Sure You Want To Approve This Payment Request?');">
                                                        <input type="submit" name="holdreq" id="holdreq" value="Hold" class="btn btn-primary mr-2" onclick="return confirm('Are You Sure You Want To Hold This Payment Request?');">
                                                        <!-- <input type="submit" name="objreq" id="objreq" value="Object" class="btn btn-warning mr-2" onclick="return confirm('Are You Sure You Want To Object This Payment Request?');"> -->
                                                        <input type="submit" name="rjctreq" id="rjctreq" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are You Sure You Want To Reject This Payment Request?');">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </form>
                            </div>
                            <?php } else if (($gtdtls->total_aprv_stage != $gtdtls->current_aprvl_stage) && ($gtdtls->payreq_status == '4' || $gtdtls->payreq_status == '5')) { ?>
                            <div class="col-lg-12">
                                <legend>
                                    <center>
                                        <h5 style="font-weight: bolder; color: #bf5306;">Supplier Review Section</h5>
                                    </center>
                                </legend>
                                <form name="form" method="post" class="forms-sample">
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="holdobjmsg">Message</label>
                                                        <textarea class="form-control" name="holdobjmsg" id="holdobjmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="aprvstg">Approval Stage</label>
                                                        <input type="text" class="form-control" name="aprvstg" id="aprvstg" value="<?php echo $gtdtls->nxt_aprvl_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <input type="submit" name="aprvpayreq" id="aprvpayreq" value="Release" class="btn btn-success mr-2" onclick="return confirm('Are You Sure You Want To Release This Payment Request?');">
                                                        <input type="submit" name="rjctpayreq" id="rjctpayreq" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are You Sure You Want To Reject This Payment Request?');">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </form>
                            </div>
                            <?php } } } } ?>
                            <!-- End of Supplier Review Section -->
                            <?php } ?>
                            <!-- End of Supplier Details -->
                            <!-- Vendor Details -->
                            <?php 
                                if ($fthpr->payreqfor == "Vendor") {
                                
                                  $prid = $_GET['id'];
                                
                                  $getjobordertypeid = mysqli_query($con, "SELECT jobodrnum FROM `fin_payment_request_vendor` WHERE `payreq_id`='$prid'");
                                
                                  $joborerid = mysqli_fetch_object($getjobordertypeid);// get job order id from request page
                                
                                  $getjoborderdetails = mysqli_query($con, "SELECT joborder_type FROM `prj_joborder_req` WHERE `jon`='$joborerid->jobodrnum'");
                                
                                  $joborerdtls = mysqli_fetch_object($getjoborderdetails);// check job order type 
                                
                                  if($joborerdtls->joborder_type == '3' || $joborerdtls->joborder_type == '2'){
                                
                                    $subbmstable = 'prj_sub_bms_rate';
                                
                                  }elseif($joborerdtls->joborder_type == '1'){
                                
                                    $subbmstable = 'prj_sub_bms';
                                
                                  }
                                
                                  $vnqr = mysqli_query($con, "SELECT x.*,y.*,z.vendor_name,a.pname,b.spname,c.sub_bms FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `prj_vendor` z, `prj_project` a, `prj_subproject` b, `".$subbmstable."` c WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND y.`bmsid`=c.`id` AND x.`payreq_id`='$prid'");
                                
                                  $fthvndrs = mysqli_fetch_object($vnqr);
                                
                                ?>
                            <fieldset>
                                <legend>
                                    <h5><b style="color: #148c98; margin-left: 20px;">Vendor Payment Request Details</b></h5>
                                </legend>
                                <div class="col-lg-12">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Vendor Name: </label>
                                            <?php echo $fthvndrs->vendor_name; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Credit Limit: </label>
                                            &#x20B9; <?php echo $fthvndrs->crlimit; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Debit/Credit Balance: </label>
                                            &#x20B9; <?php echo $fthvndrs->dtcrbal; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Project Name: </label>
                                            <?php echo $fthvndrs->pname; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Job Order Number: </label>
                                            <?php echo $fthvndrs->jobodrnum; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Job Order Value: </label>
                                            &#x20B9; <?php echo money_format('%!i', $fthvndrs->jobodrval);?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Work Value: </label>
                                            &#x20B9; <?php echo $fthvndrs->workval; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Invoice Value: </label>
                                            &#x20B9; <?php echo $fthvndrs->invcval; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Amount Paid: </label>
                                            &#x20B9; <?php echo $fthvndrs->paidamt; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Amount pending: </label>
                                            &#x20B9; <?php echo $fthvndrs->amtpend; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <label>Message: </label>
                                            <?php echo $fthvndrs->reqmsg; ?>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- Job Order Details here-->
                            <?php
                                // check job order type
                                
                                $joucqr = mysqli_query($con, "SELECT `joborder_type` FROM `prj_joborder_req` WHERE `jon`='$fthvndrs->jobodrnum'");
                                
                                $fthuc = mysqli_fetch_object($joucqr);
                                
                                $jobordertype = $fthuc->joborder_type;
                                
                                ?>
                            <fieldset>
                                <div class="col-lg-12">
                                    <legend>
                                        <h6><strong style="color: #36790d;">Job Order Details</strong></h6>
                                    </legend>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-responsive">
                                            <thead>
                                                <tr>
                                                    <th>Job Order No.</th>
                                                    <th>Project</th>
                                                    <th>JO Amount</th>
                                                    <th>Inprocess Amount</th>
                                                    <th>Paid</th>
                                                    <th>Request Amounts</th>
                                                    <th>Balance</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                    $fthvndrs->req_amt;
                                                    
                                                    $requestamount = mysqli_query($con, "SELECT SUM(req_amt) as sum_request FROM fin_payment_request_vendor_subprj subproject INNER JOIN fin_payment_request_vendor vendorrequest ON vendorrequest.id = subproject.vndr_req_id where  vendorrequest.jobodrnum = '".$fthvndrs->jobodrnum."' AND vendorrequest.status = '1'");
                                                    
                                                    $requestamt = mysqli_fetch_object($requestamount);
                                                    
                                                    $ttlpaidamount = mysqli_query($con, "SELECT SUM(amt_paid) as amt_paid FROM fin_payment_request_vendor_subprj subproject INNER JOIN fin_payment_request_vendor vendorrequest ON vendorrequest.id = subproject.vndr_req_id where vendorrequest.jobodrnum = '".$fthvndrs->jobodrnum."'AND vendorrequest.status = '1'");
                                                    
                                                    $tpaidamt = mysqli_fetch_object($ttlpaidamount);
                                                    
                                                    $tpaidvalue = $tpaidamt->amt_paid;
                                                    
                                                    $balance = $fthvndrs->jobodrval - $requestamt->sum_request;
                                                    
                                                    ?>
                                                <tr>
                                                    <td>
                                                        <?php echo $fthvndrs->jobodrnum; ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $fthvndrs->pname; ?> 
                                                    </td>
                                                    <td>
                                                        &#x20B9; <?php echo money_format('%!i', $fthvndrs->jobodrval);?>
                                                    </td>
                                                    <td>
                                                        &#x20B9; <?php echo money_format('%!i', $requestamt->sum_request);?>
                                                    </td>
                                                    <td>
                                                        &#x20B9; <?php echo money_format('%!i', $tpaidvalue);?>
                                                    </td>
                                                    <td style="color:blue;">&#x20B9; <?php echo money_format('%!i', $fthvndrs->req_amt);?></td>
                                                    <td>&#x20B9; <?php echo money_format('%!i', $balance); ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- Sub Project Details here-->
                            <fieldset>
                                <div class="col-lg-12">
                                    <legend>
                                        <h6><strong style="color: #36790d;">Sub Project Details</strong></h6>
                                    </legend>
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Sub Project</th>
                                                    <th>BMS</th>
                                                    <th>Work Desc (Alias)</th>
                                                    <th>Value</th>
                                                    <th>Inprocess Amount</th>
                                                    <th>Paid</th>
                                                    <th>Request Amount</th>
                                                    <th>Balance</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                    $bmsid = $fthvndrs->bmsid;
                                                    
                                                    $subprjid = $fthvndrs->subprjid;
                                                    
                                                    $inprocessamount = mysqli_query($con, "SELECT SUM(req_amt) as sum_request FROM fin_payment_request_vendor_subprj subproject INNER JOIN fin_payment_request_vendor vendorrequest ON vendorrequest.id = subproject.vndr_req_id where subprjid = '".$subprjid."' AND bmsid = '".$bmsid."' AND jobodrnum = '".$fthvndrs->jobodrnum."' AND vendorrequest.status = '1'");
                                                    
                                                    $processamt = mysqli_fetch_object($inprocessamount);
                                                    
                                                    $paidamount = mysqli_query($con, "SELECT SUM(amt_paid) as amt_paid FROM fin_payment_request_vendor_subprj subproject INNER JOIN fin_payment_request_vendor vendorrequest ON vendorrequest.id = subproject.vndr_req_id where subprjid = '".$subprjid."' AND bmsid = '".$bmsid."' AND jobodrnum = '".$fthvndrs->jobodrnum."' AND vendorrequest.status = '1'");
                                                    
                                                      $paidamt = mysqli_fetch_object($paidamount);
                                                    
                                                      $paidvalue = $paidamt->amt_paid;
                                                    
                                                      $processamnt = $processamt->sum_request;
                                                    
                                                      $totalamt = $fthvndrs->subprj_val;
                                                    
                                                      $balance = $fthvndrs->subprj_val-$processamnt;
                                                    
                                                    ?>
                                                <tr>
                                                    <td><?php echo $fthvndrs->spname; ?></td>
                                                    <td><?php echo $fthvndrs->sub_bms; ?></td>
                                                    <td><?php echo $fthvndrs->work_desc; ?></td>
                                                    <td>&#x20B9; <?php echo money_format('%!i', $fthvndrs->subprj_val);?></td>
                                                    <td>&#x20B9; <?php echo money_format('%!i', $processamnt);?></td>
                                                    <td>&#x20B9; <?php echo money_format('%!i', $paidvalue);?></td>
                                                    <td style="color:blue;">&#x20B9; <?php echo  money_format('%!i', $fthvndrs->req_amt);?></td>
                                                    <td>&#x20B9; <?php echo money_format('%!i', $balance);?></td>
                                                </tr>
                                                <?php 
                                                    $prid = $fthpr->id;
                                                    
                                                    $statqr = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id`='$prid'");
                                                    
                                                    $getstat = mysqli_fetch_object($statqr);
                                                    
                                                    if ($getstat->payreq_status == 3) { 
                                                    
                                                    ?>
                                                <tr>
                                                    <th colspan="5">TDS Deduction</th>
                                                    <td><?php echo $fthvndrs->tds_cent; ?>  &#37;</td>
                                                    <td>&#x20B9; <?php echo $fthvndrs->tds_val; ?></td>
                                                </tr>
                                                <tr>
                                                    <th colspan="6">Final Payable Amount</th>
                                                    <td>&#x20B9; <?php echo $fthvndrs->payable_amt; ?></td>
                                                </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- Messages During Approval -->
                            <?php 
                                $rqstid = $_GET['id'];
                                
                                $msgqr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid'");
                                
                                if (mysqli_num_rows($msgqr) > 0) {
                                
                                ?>
                            <fieldset>
                                <legend>
                                    <h5><b style="color: #bf5306; margin-left: 20px;">Message/Instructions During Approval</b></h5>
                                </legend>
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Stage No</th>
                                                    <th>Action By</th>
                                                    <th>Message/Instructions</th>
                                                    <th>Date</th>
                                                    <th>Time</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php } while ($getmsg = mysqli_fetch_object($msgqr)) { 
                                                    $approveTime = $getmsg->created_on;
                                                    
                                                    $newapproveTime = date('h:i A', strtotime($approveTime));
                                                    
                                                    $newdate = date('Y:m:d', strtotime($approveTime));
                                                    
                                                    
                                                    
                                                    ?>
                                                <tr>
                                                    <td><?php echo $getmsg->reqaprvstg; ?></td>
                                                    <td><?php echo $getmsg->fullname; ?></td>
                                                    <td><?php echo $getmsg->reqaprvlmsg; ?></td>
                                                    <td><?php echo $newdate ; ?></td>
                                                    <td><?php echo $newapproveTime ; ?></td>
                                                </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- End of Messages During Approval -->
                            <!-- Vendor Review Section -->
                            <?php 
                                if (!isset($msg)) {
                                
                                  if(isset($_GET['id']) && isset($_GET['reqid'])) { 
                                
                                    $pay_req_id = $_GET['id'];
                                
                                    $all_payreq_id = $_GET['reqid'];
                                
                                
                                
                                    $dtlsqr = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='$all_payreq_id'");
                                
                                    if (mysqli_num_rows($dtlsqr) > 0) {
                                
                                      $getdtls = mysqli_fetch_object($dtlsqr);
                                
                                      if (($getdtls->total_aprv_stage != $getdtls->current_aprvl_stage) && ($getdtls->payreq_status == '1' || $getdtls->payreq_status == '2')) { 
                                
                                ?>
                            <div class="col-lg-12">
                                <legend>
                                    <center>
                                        <h5 style="font-weight: bolder; color: #bf5306;">Vendor Review Section</h5>
                                    </center>
                                </legend>
                                <form name="form" method="post" class="forms-sample">
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <?php if($getdtls->total_aprv_stage == $getdtls->nxt_aprvl_stage) { ?>
                                                <div class="col-lg-3">
                                                    <div class="form-group">
                                                        <label>Sub-Project Value</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                            <input type="text" class="form-control" name="spval" id="spval" onkeyup="calc()" value="<?php echo $fthvndrs->subprj_val; ?>" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <label>Request Amount</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                            <input type="text" class="form-control" name="reqamt" id="reqamt" onkeyup="calc()" value="<?php echo $fthvndrs->req_amt; ?>" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <label>TDS Deduction</label>
                                                        <div class="input-group">
                                                            <input type="number" name="tds_cent" id="tds_cent" class="form-control" onkeyup="calc()" placeholder="9.99" autocomplete="off" required>
                                                            <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="form-group">
                                                        <label>TDS Value</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                            <input type="text" class="form-control" name="tds_val" id="tds_val" placeholder="Total TDS Value" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <div class="form-group">
                                                        <label>Final Payable Amount</label>
                                                        <div class="input-group">
                                                            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                            <input type="text" class="form-control" name="payable_amt" id="payable_amt" placeholder="Final Payable Amount" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php } ?>
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="reqaprvlmsg">Any Message/Instruction</label>
                                                        <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="reqaprvstg">Approval Stage</label>
                                                        <input type="text" class="form-control" name="reqaprvstg" id="reqaprvstg" value="<?php echo $getdtls->nxt_aprvl_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="ttlaprvstg">Total Approval Stages</label>
                                                        <input type="text" class="form-control" name="ttlaprvstg" id="ttlaprvstg" value="<?php echo $getdtls->total_aprv_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="reqfor">Request For</label>
                                                        <input type="text" class="form-control" name="reqfor" id="reqfor" value="Vendor" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <input type="submit" name="aprvreq" id="aprvreq" value="Approve" class="btn btn-success mr-2" onclick="return confirm('Are You Sure You Want To Approve This Payment Request?');">
                                                        <input type="submit" name="holdreq" id="holdreq" value="Hold" class="btn btn-primary mr-2" onclick="return confirm('Are You Sure You Want To Hold This Payment Request?');">
                                                        <!-- <input type="submit" name="objreq" id="objreq" value="Object" class="btn btn-warning mr-2" onclick="return confirm('Are You Sure You Want To Object This Payment Request?');"> -->
                                                        <input type="submit" name="rjctreq" id="rjctreq" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are You Sure You Want To Reject This Payment Request?');">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </form>
                            </div>
                            <?php } else if (($getdtls->total_aprv_stage != $getdtls->current_aprvl_stage) && ($getdtls->payreq_status == '4' || $getdtls->payreq_status == '5')) { ?>
                            <div class="col-lg-12">
                                <legend>
                                    <center>
                                        <h5 style="font-weight: bolder; color: #bf5306;">Vendor Review Section</h5>
                                    </center>
                                </legend>
                                <form name="form" method="post" class="forms-sample">
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="holdobjmsg">Message</label>
                                                        <textarea class="form-control" name="holdobjmsg" id="holdobjmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="aprvstg">Approval Stage</label>
                                                        <input type="text" class="form-control" name="aprvstg" id="aprvstg" value="<?php echo $getdtls->nxt_aprvl_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <input type="submit" name="aprvpayreq" id="aprvpayreq" value="Release" class="btn btn-success mr-2" onclick="return confirm('Are You Sure You Want To Release This Payment Request?');">
                                                        <input type="submit" name="rjctpayreq" id="rjctpayreq" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are You Sure You Want To Reject This Payment Request?');">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </form>
                            </div>
                            <?php } } } } ?>
                            <!-- End of Vendor Review Section -->
                            <?php } ?>
                            <!-- End of Vendor Details -->
                            <!-- Start of Transporter Details -->
                            <?php 
                                if ($fthpr->payreqfor == "Transporter") {
                                
                                  $pr_id = $_GET['id'];
                                
                                  $tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$pr_id'");
                                
                                  $fthtrns = mysqli_fetch_object($tnsprtqr);
                                
                                ?>
                            <fieldset>
                                <legend>
                                    <h5><b style="color: #148c98; margin-left: 20px;">Transporter Payment Request Details</b></h5>
                                </legend>
                                <div class="col-lg-12">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Transporter Name: </label>
                                            <?php echo $fthtrns->transport_name; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Credit Limit: </label>
                                            &#x20B9; <?php echo $fthtrns->cr_lmt; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Debit/Credit Balance: </label>
                                            &#x20B9; <?php echo $fthtrns->dt_cr_bal; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Project Name: </label>
                                            <?php echo $fthtrns->pname; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Sub Project Name: </label>
                                            <?php echo $fthtrns->spname; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Billing Milestone: </label>
                                            <?php echo $fthtrns->sub_bms; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>PO Number: </label>
                                            <?php echo $fthtrns->po_no; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Place From: </label>
                                            <?php echo $fthtrns->plc_from; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Place To: </label>
                                            <?php echo $fthtrns->place_to; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Distance: </label>
                                            <?php echo $fthtrns->distance." km"; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Material: </label>
                                            <?php echo $fthtrns->material; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Material Weight: </label>
                                            <?php echo $fthtrns->mat_weight." kg"; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Service Type: </label>
                                            <?php echo $fthtrns->srvc_typ; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Lorry Model: </label>
                                            <?php echo $fthtrns->lorry_model; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Dala Type: </label>
                                            <?php echo $fthtrns->dala_type; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Carrying Capacity: </label>
                                            <?php echo $fthtrns->carry_cap." kg"; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Total Amount: </label>
                                            &#x20B9; <?php echo $fthtrns->amount; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Rate Per KM: </label>
                                            &#x20B9; <?php echo $fthtrns->rate_per_km; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Rate Per KG: </label>
                                            &#x20B9; <?php echo $fthtrns->rate_per_kg; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Advance Percentage: </label>
                                            <?php echo $fthtrns->adv_cent; ?> &#37;
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Advance Amount: </label>
                                            &#x20B9; <?php echo $fthtrns->adv_amnt; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Final Amount: </label>
                                            &#x20B9; <?php echo $fthtrns->final_amnt; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Request Amount: </label>
                                            &#x20B9; <?php echo $fthtrns->rqst_amnt; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <label>Message: </label>
                                            <?php echo $fthtrns->reqmsg; ?>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- Messages During Transporter Approval -->
                            <?php 
                                $rqstid = $_GET['id'];
                                
                                $msg_qr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid'");
                                
                                if (mysqli_num_rows($msg_qr) > 0) {
                                
                                ?>
                            <fieldset>
                                <legend>
                                    <h5><b style="color: #bf5306; margin-left: 20px;">Message/Instructions During Approval</b></h5>
                                </legend>
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Approval Stage</th>
                                                    <th>Approved By</th>
                                                    <th>Message/Instructions</th>
                                                    <th>Date</th>
                                                    <th>Time</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php } while ($gtmsg = mysqli_fetch_object($msg_qr)) { 
                                                    $approveTime = $gtmsg->created_on;
                                                    
                                                    $newapproveTime = date('h:i A', strtotime($approveTime));
                                                    
                                                    $newdate = date('Y:m:d', strtotime($approveTime));
                                                    
                                                    ?>
                                                <tr>
                                                    <td><?php echo $gtmsg->reqaprvstg; ?></td>
                                                    <td><?php echo $gtmsg->fullname; ?></td>
                                                    <td><?php echo $gtmsg->reqaprvlmsg; ?></td>
                                                    <td><?php echo $newdate ; ?></td>
                                                    <td><?php echo $newapproveTime ; ?></td>
                                                </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- End of Messages During Transporter Approval -->
                            <!-- Transporter Review Section -->
                            <?php 
                                if (!isset($msg)) {
                                
                                  if(isset($_GET['id']) && isset($_GET['reqid'])) { 
                                
                                    // $pay_req_id = $_GET['id'];
                                
                                    $all_preq_id = $_GET['reqid'];
                                
                                
                                
                                    $dtls_qr = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='$all_preq_id'");
                                
                                    if (mysqli_num_rows($dtls_qr) > 0) {
                                
                                      $get_dtls = mysqli_fetch_object($dtls_qr);
                                
                                      if (($get_dtls->total_aprv_stage != $get_dtls->current_aprvl_stage) && ($get_dtls->payreq_status == '1' || $get_dtls->payreq_status == '2')) { 
                                
                                ?>
                            <div class="col-lg-12">
                                <legend>
                                    <center>
                                        <h5 style="font-weight: bolder; color: #bf5306;">Transporter Review Section</h5>
                                    </center>
                                </legend>
                                <form name="form" method="post" class="forms-sample">
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="reqaprvlmsg">Any Message/Instruction</label>
                                                        <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="reqaprvstg">Approval Stage</label>
                                                        <input type="text" class="form-control" name="reqaprvstg" id="reqaprvstg" value="<?php echo $get_dtls->nxt_aprvl_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="ttlaprvstg">Total Approval Stages</label>
                                                        <input type="text" class="form-control" name="ttlaprvstg" id="ttlaprvstg" value="<?php echo $get_dtls->total_aprv_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="reqfor">Request For</label>
                                                        <input type="text" class="form-control" name="reqfor" id="reqfor" value="Transporter" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <input type="submit" name="aprvreq" id="aprvreq" value="Approve" class="btn btn-success mr-2" onclick="return confirm('Are You Sure You Want To Approve This Payment Request?');">
                                                        <input type="submit" name="holdreq" id="holdreq" value="Hold" class="btn btn-primary mr-2" onclick="return confirm('Are You Sure You Want To Hold This Payment Request?');">
                                                        <!--  <input type="submit" name="objreq" id="objreq" value="Object" class="btn btn-warning mr-2" onclick="return confirm('Are You Sure You Want To Object This Payment Request?');"> -->
                                                        <input type="submit" name="rjctreq" id="rjctreq" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are You Sure You Want To Reject This Payment Request?');">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </form>
                            </div>
                            <?php } else if (($get_dtls->total_aprv_stage != $get_dtls->current_aprvl_stage) && ($get_dtls->payreq_status == '4' || $get_dtls->payreq_status == '5')) { ?>
                            <div class="col-lg-12">
                                <legend>
                                    <center>
                                        <h5 style="font-weight: bolder; color: #bf5306;">Transporter Review Section</h5>
                                    </center>
                                </legend>
                                <form name="form" method="post" class="forms-sample">
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="holdobjmsg">Message</label>
                                                        <textarea class="form-control" name="holdobjmsg" id="holdobjmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="aprvstg">Approval Stage</label>
                                                        <input type="text" class="form-control" name="aprvstg" id="aprvstg" value="<?php echo $get_dtls->nxt_aprvl_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <input type="submit" name="aprvpayreq" id="aprvpayreq" value="Release" class="btn btn-success mr-2" onclick="return confirm('Are You Sure You Want To Release This Payment Request?');">
                                                        <input type="submit" name="rjctpayreq" id="rjctpayreq" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are You Sure You Want To Reject This Payment Request?');">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </form>
                            </div>
                            <?php } } } } ?>
                            <!-- End of Transporter Review Section -->
                            <?php } ?>
                            <!-- End of Transporter Details -->
                            <!-- Start of GST Details -->
                            <?php 
                                if ($fthpr->payreqfor == "GST") {
                                
                                  $payrq = $_GET['id'];
                                
                                  $gstqr = mysqli_query($con, "SELECT x.*, y.organisation, z.sname FROM `fin_payment_request_gst` x, `prj_organisation` y, `prj_state` z WHERE x.`orgnstn`=y.`id` AND x.`statenm`=z.`id` AND x.`payreq_id`='$payrq'");
                                
                                  $fthgst = mysqli_fetch_object($gstqr);
                                
                                ?>
                            <fieldset>
                                <legend>
                                    <h5><b style="color: #148c98; margin-left: 20px;">GST Payment Request Details</b></h5>
                                </legend>
                                <div class="col-lg-12">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Organisation: </label>
                                            <?php echo $fthgst->organisation; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>State: </label>
                                            <?php echo $fthgst->sname; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>GSTIN No: </label>
                                            <?php echo $fthgst->gstin; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Request Amount: </label>
                                            &#x20B9; <?php echo $fthgst->amnt; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <label>Message: </label>
                                            <?php echo $fthgst->reqmsg; ?>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- Messages During GST Approval -->
                            <?php 
                                $rqst_id = $_GET['id'];
                                
                                $rvwqr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqst_id'");
                                
                                if (mysqli_num_rows($rvwqr) > 0) {
                                
                                ?>
                            <fieldset>
                                <legend>
                                    <h5><b style="color: #bf5306; margin-left: 20px;">Messages/Instructions During Approval</b></h5>
                                </legend>
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Approval Stage</th>
                                                    <th>Approved By</th>
                                                    <th>Message/Instructions</th>
                                                    <th>Date</th>
                                                    <th>Time</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php } while ($gtrvw = mysqli_fetch_object($rvwqr)) {
                                                    $approveTime = $gtrvw->created_on;
                                                    
                                                    $newapproveTime = date('h:i A', strtotime($approveTime));
                                                    
                                                    $newdate = date('Y:m:d', strtotime($approveTime));
                                                    
                                                    
                                                    
                                                    ?>
                                                <tr>
                                                    <td><?php echo $gtrvw->reqaprvstg; ?></td>
                                                    <td><?php echo $gtrvw->fullname; ?></td>
                                                    <td><?php echo $gtrvw->reqaprvlmsg; ?></td>
                                                    <td><?php echo $newdate ; ?></td>
                                                    <td><?php echo $newapproveTime ; ?></td>
                                                </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- End of Messages During GST Approval -->
                            <!-- GST Review Section -->
                            <?php 
                                if (!isset($msg)) {
                                
                                  if(isset($_GET['id']) && isset($_GET['reqid'])) { 
                                
                                    // $pay_req_id = $_GET['id'];
                                
                                    $prq = $_GET['reqid'];
                                
                                
                                
                                    $dqr = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='$prq'");
                                
                                    if (mysqli_num_rows($dqr) > 0) {
                                
                                      $dtls = mysqli_fetch_object($dqr);
                                
                                      if (($dtls->total_aprv_stage != $dtls->current_aprvl_stage) && ($dtls->payreq_status == '1' || $dtls->payreq_status == '2')) { 
                                
                                ?>
                            <div class="col-lg-12">
                                <legend>
                                    <center>
                                        <h5 style="font-weight: bolder; color: #bf5306;">GST Review Section</h5>
                                    </center>
                                </legend>
                                <form name="form" method="post" class="forms-sample">
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="reqaprvlmsg">Any Message/Instruction</label>
                                                        <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="reqaprvstg">Approval Stage</label>
                                                        <input type="text" class="form-control" name="reqaprvstg" id="reqaprvstg" value="<?php echo $dtls->nxt_aprvl_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="ttlaprvstg">Total Approval Stages</label>
                                                        <input type="text" class="form-control" name="ttlaprvstg" id="ttlaprvstg" value="<?php echo $dtls->total_aprv_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="reqfor">Request For</label>
                                                        <input type="text" class="form-control" name="reqfor" id="reqfor" value="GST" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <input type="submit" name="aprvreq" id="aprvreq" value="Approve" class="btn btn-success mr-2" onclick="return confirm('Are You Sure You Want To Approve This Payment Request?');">
                                                        <input type="submit" name="holdreq" id="holdreq" value="Hold" class="btn btn-primary mr-2" onclick="return confirm('Are You Sure You Want To Hold This Payment Request?');">
                                                        <!-- <input type="submit" name="objreq" id="objreq" value="Object" class="btn btn-warning mr-2" onclick="return confirm('Are You Sure You Want To Object This Payment Request?');"> -->
                                                        <input type="submit" name="rjctreq" id="rjctreq" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are You Sure You Want To Reject This Payment Request?');">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </form>
                            </div>
                            <?php } else if (($dtls->total_aprv_stage != $dtls->current_aprvl_stage) && ($dtls->payreq_status == '4' || $dtls->payreq_status == '5')) { ?>
                            <div class="col-lg-12">
                                <legend>
                                    <center>
                                        <h5 style="font-weight: bolder; color: #bf5306;">GST Review Section</h5>
                                    </center>
                                </legend>
                                <form name="form" method="post" class="forms-sample">
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="holdobjmsg">Message</label>
                                                        <textarea class="form-control" name="holdobjmsg" id="holdobjmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="aprvstg">Approval Stage</label>
                                                        <input type="text" class="form-control" name="aprvstg" id="aprvstg" value="<?php echo $dtls->nxt_aprvl_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <input type="submit" name="aprvpayreq" id="aprvpayreq" value="Release" class="btn btn-success mr-2" onclick="return confirm('Are You Sure You Want To Release This Payment Request?');">
                                                        <input type="submit" name="rjctpayreq" id="rjctpayreq" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are You Sure You Want To Reject This Payment Request?');">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </form>
                            </div>
                            <?php } } } } ?>
                            <!-- End of GST Review Section -->
                            <?php } ?>
                            <!-- End of GST Details -->
                            <!-- Start of Withdraw Details -->
                            <?php 
                                if ($fthpr->payreqfor == "Withdraw") {
                                
                                  $pay_rq = $_GET['id'];
                                
                                  $wdqr = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payment_request_withdraw` x, `mstr_emp` y WHERE x.`drwrnm`=y.`id` AND x.`payreq_id`='$pay_rq'");
                                
                                  $fthwdr = mysqli_fetch_object($wdqr);
                                
                                ?>
                            <fieldset>
                                <legend>
                                    <h5><b style="color: #148c98; margin-left: 20px;">Withdraw Payment Request Details</b></h5>
                                </legend>
                                <div class="col-lg-12">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Name: </label>
                                            <?php echo $fthwdr->fullname; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Request Amount: </label>
                                            &#x20B9; <?php echo $fthwdr->req_amnt; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <label>Message: </label>
                                            <?php echo $fthwdr->reqmsg; ?>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- Messages During Withdraw Approval -->
                            <?php 
                                $rqid = $_GET['id'];
                                
                                $review_qr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqid'");
                                
                                if (mysqli_num_rows($review_qr) > 0) {
                                
                                ?>
                            <fieldset>
                                <legend>
                                    <h5><b style="color: #bf5306; margin-left: 20px;">Messages/Instructions During Approval</b></h5>
                                </legend>
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Approval Stage</th>
                                                    <th>Approved By</th>
                                                    <th>Message/Instructions</th>
                                                    <th>Date</th>
                                                    <th>Time</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php } while ($gt_rvw = mysqli_fetch_object($review_qr)) { 
                                                    $approveTime = $gt_rvw->created_on;
                                                    
                                                    $newapproveTime = date('h:i A', strtotime($approveTime));
                                                    
                                                    $newdate = date('Y:m:d', strtotime($approveTime));
                                                    
                                                    
                                                    
                                                    ?>
                                                <tr>
                                                    <td><?php echo $gt_rvw->reqaprvstg; ?></td>
                                                    <td><?php echo $gt_rvw->fullname; ?></td>
                                                    <td><?php echo $gt_rvw->reqaprvlmsg; ?></td>
                                                    <td><?php echo $newdate ; ?></td>
                                                    <td><?php echo $newapproveTime ; ?></td>
                                                </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- End of Messages During Withdraw Approval -->
                            <!-- Withdraw Review Section -->
                            <?php 
                                if (!isset($msg)) {
                                
                                  if(isset($_GET['id']) && isset($_GET['reqid'])) { 
                                
                                    // $pay_req_id = $_GET['id'];
                                
                                    $p_rq = $_GET['reqid'];
                                
                                
                                
                                    $d_qr = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='$p_rq'");
                                
                                    if (mysqli_num_rows($d_qr) > 0) {
                                
                                      $all_dtls = mysqli_fetch_object($d_qr);
                                
                                      if (($all_dtls->total_aprv_stage != $all_dtls->current_aprvl_stage) && ($all_dtls->payreq_status == '1' || $all_dtls->payreq_status == '2')) { 
                                
                                ?>
                            <div class="col-lg-12">
                                <legend>
                                    <center>
                                        <h5 style="font-weight: bolder; color: #bf5306;">Withdraw Review Section</h5>
                                    </center>
                                </legend>
                                <form name="form" method="post" class="forms-sample">
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="reqaprvlmsg">Any Message/Instruction</label>
                                                        <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="reqaprvstg">Approval Stage</label>
                                                        <input type="text" class="form-control" name="reqaprvstg" id="reqaprvstg" value="<?php echo $all_dtls->nxt_aprvl_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="ttlaprvstg">Total Approval Stages</label>
                                                        <input type="text" class="form-control" name="ttlaprvstg" id="ttlaprvstg" value="<?php echo $all_dtls->total_aprv_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="reqfor">Request For</label>
                                                        <input type="text" class="form-control" name="reqfor" id="reqfor" value="Withdraw" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <input type="submit" name="aprvreq" id="aprvreq" value="Approve" class="btn btn-success mr-2" onclick="return confirm('Are You Sure You Want To Approve This Payment Request?');">
                                                        <input type="submit" name="holdreq" id="holdreq" value="Hold" class="btn btn-primary mr-2" onclick="return confirm('Are You Sure You Want To Hold This Payment Request?');">
                                                        <!-- <input type="submit" name="objreq" id="objreq" value="Object" class="btn btn-warning mr-2" onclick="return confirm('Are You Sure You Want To Object This Payment Request?');"> -->
                                                        <input type="submit" name="rjctreq" id="rjctreq" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are You Sure You Want To Reject This Payment Request?');">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </form>
                            </div>
                            <?php } else if (($all_dtls->total_aprv_stage != $all_dtls->current_aprvl_stage) && ($all_dtls->payreq_status == '4' || $all_dtls->payreq_status == '5')) { ?>
                            <div class="col-lg-12">
                                <legend>
                                    <center>
                                        <h5 style="font-weight: bolder; color: #bf5306;">Withdraw Review Section</h5>
                                    </center>
                                </legend>
                                <form name="form" method="post" class="forms-sample">
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="holdobjmsg">Message</label>
                                                        <textarea class="form-control" name="holdobjmsg" id="holdobjmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="aprvstg">Approval Stage</label>
                                                        <input type="text" class="form-control" name="aprvstg" id="aprvstg" value="<?php echo $all_dtls->nxt_aprvl_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <input type="submit" name="aprvpayreq" id="aprvpayreq" value="Release" class="btn btn-success mr-2" onclick="return confirm('Are You Sure You Want To Release This Payment Request?');">
                                                        <input type="submit" name="rjctpayreq" id="rjctpayreq" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are You Sure You Want To Reject This Payment Request?');">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </form>
                            </div>
                            <?php } } } } ?>
                            <!-- End of Withdraw Review Section -->
                            <?php } ?>
                            <!-- End of Withdraw Details -->
                            <!-- Start of Collection Details -->
                            <?php 
                                if ($fthpr->payreqfor == "Collection") {
                                
                                  $pyrq = $_GET['id'];
                                
                                  $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$pyrq'");
                                
                                  $fthcln = mysqli_fetch_object($clnqr);
                                
                                ?>
                            <fieldset>
                                <legend>
                                    <h5><b style="color: #148c98; margin-left: 20px;">Collection Payment Request Details</b></h5>
                                </legend>
                                <div class="col-lg-12">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Debtor Type: </label>
                                            <?php echo $fthcln->subtypenm; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Client Name: </label>
                                            <?php echo $fthcln->companynm; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Debit/Credit Balanace: </label>
                                            &#x20B9; <?php echo $fthcln->crdtbal; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label>Request Amount: </label>
                                            &#x20B9; <?php echo $fthcln->rqst_amnt; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <label>Message: </label>
                                            <?php echo $fthcln->reqmsg; ?>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- Messages During Collection Approval -->
                            <?php 
                                $rqid = $_GET['id'];
                                
                                $review_qr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqid'");
                                
                                if (mysqli_num_rows($review_qr) > 0) {
                                
                                ?>
                            <fieldset>
                                <legend>
                                    <h5><b style="color: #bf5306; margin-left: 20px;">Messages/Instructions During Approval</b></h5>
                                </legend>
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Approval Stage</th>
                                                    <th>Approved By</th>
                                                    <th>Message/Instructions</th>
                                                    <th>Date</th>
                                                    <th>Time</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php } while ($gt_rvw = mysqli_fetch_object($review_qr)) {
                                                    $approveTime = $gt_rvw->created_on;
                                                    
                                                    $newapproveTime = date('h:i A', strtotime($approveTime));
                                                    
                                                    $newdate = date('Y:m:d', strtotime($approveTime));
                                                    
                                                    ?>
                                                <tr>
                                                    <td><?php echo $gt_rvw->reqaprvstg; ?></td>
                                                    <td><?php echo $gt_rvw->fullname; ?></td>
                                                    <td><?php echo $gt_rvw->reqaprvlmsg; ?></td>
                                                    <td><?php echo $newdate ; ?></td>
                                                    <td><?php echo $newapproveTime ; ?></td>
                                                </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- End of Messages During Collection Approval -->
                            <!-- Collection Review Section -->
                            <?php 
                                if (!isset($msg)) {
                                
                                  if(isset($_GET['id']) && isset($_GET['reqid'])) { 
                                
                                    // $pay_req_id = $_GET['id'];
                                
                                    $prqid = $_GET['reqid'];
                                
                                
                                
                                    $rqstqr = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='$prqid'");
                                
                                    if (mysqli_num_rows($rqstqr) > 0) {
                                
                                      $req_dtls = mysqli_fetch_object($rqstqr);
                                
                                      if (($req_dtls->total_aprv_stage != $req_dtls->current_aprvl_stage) && ($req_dtls->payreq_status == '1' || $req_dtls->payreq_status == '2')) { 
                                
                                ?>
                            <div class="col-lg-12">
                                <legend>
                                    <center>
                                        <h5 style="font-weight: bolder; color: #bf5306;">Collection Review Section</h5>
                                    </center>
                                </legend>
                                <form name="form" method="post" class="forms-sample">
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="reqaprvlmsg">Any Message/Instruction</label>
                                                        <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="reqaprvstg">Approval Stage</label>
                                                        <input type="text" class="form-control" name="reqaprvstg" id="reqaprvstg" value="<?php echo $req_dtls->nxt_aprvl_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="ttlaprvstg">Total Approval Stages</label>
                                                        <input type="text" class="form-control" name="ttlaprvstg" id="ttlaprvstg" value="<?php echo $req_dtls->total_aprv_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="reqfor">Request For</label>
                                                        <input type="text" class="form-control" name="reqfor" id="reqfor" value="Collection" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <input type="submit" name="aprvreq" id="aprvreq" value="Approve" class="btn btn-success mr-2" onclick="return confirm('Are You Sure You Want To Approve This Payment Request?');">
                                                        <input type="submit" name="holdreq" id="holdreq" value="Hold" class="btn btn-primary mr-2" onclick="return confirm('Are You Sure You Want To Hold This Payment Request?');">
                                                        <!-- <input type="submit" name="objreq" id="objreq" value="Object" class="btn btn-warning mr-2" onclick="return confirm('Are You Sure You Want To Object This Payment Request?');"> -->
                                                        <input type="submit" name="rjctreq" id="rjctreq" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are You Sure You Want To Reject This Payment Request?');">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </form>
                            </div>
                            <?php } else if (($req_dtls->total_aprv_stage != $req_dtls->current_aprvl_stage) && ($req_dtls->payreq_status == '4' || $req_dtls->payreq_status == '5')) { ?>
                            <div class="col-lg-12">
                                <legend>
                                    <center>
                                        <h5 style="font-weight: bolder; color: #bf5306;">Collection Review Section</h5>
                                    </center>
                                </legend>
                                <form name="form" method="post" class="forms-sample">
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="holdobjmsg">Message</label>
                                                        <textarea class="form-control" name="holdobjmsg" id="holdobjmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="aprvstg">Approval Stage</label>
                                                        <input type="text" class="form-control" name="aprvstg" id="aprvstg" value="<?php echo $req_dtls->nxt_aprvl_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <input type="submit" name="aprvpayreq" id="aprvpayreq" value="Release" class="btn btn-success mr-2" onclick="return confirm('Are You Sure You Want To Release This Payment Request?');">
                                                        <input type="submit" name="rjctpayreq" id="rjctpayreq" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are You Sure You Want To Reject This Payment Request?');">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </form>
                            </div>
                            <?php } } } } ?>
                            <!-- End of Collection Review Section -->
                            <?php } ?>
                            <!-- End of Collection Details -->
                            <!-- Start of Rent Details -->
                            <?php 
                                if ($fthpr->payreqfor == "Rent") {
                                
                                  $pyrq = $_GET['id'];
                                
                                  $rnt_qry = mysqli_query($con, "SELECT x.*,y.`organisation` FROM `fin_payment_request_rent` x,`prj_organisation` y WHERE x.`org_id`=y.`id` AND x.`payreq_id`='$pyrq' AND x.`status`='1'");
                                
                                  $ftch_rnt = mysqli_fetch_object($rnt_qry);
                                
                                ?>
                            <fieldset>
                                <legend>
                                    <h5><b style="color: #148c98; margin-left: 20px;">Rent Payment Request Details</b></h5>
                                </legend>
                                <div class="col-md-12 row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Organisation: </label>
                                            <?php echo $ftch_rnt->organisation; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Year: </label>
                                            <?php echo $ftch_rnt->year; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Payment Month: </label>
                                            <?php    
                                                $mnth= $ftch_rnt->month;
                                                
                                                if($mnth == '01')
                                                
                                                {
                                                
                                                  $mn_nm = 'Janaury';
                                                
                                                }
                                                
                                                else if($mnth == '02'){
                                                
                                                  $mn_nm = 'February';
                                                
                                                }
                                                
                                                else if($mnth == '03'){
                                                
                                                  $mn_nm = 'March';
                                                
                                                }
                                                
                                                else if($mnth == '04'){
                                                
                                                  $mn_nm = 'April';
                                                
                                                }
                                                
                                                else if($mnth == '05'){
                                                
                                                  $mn_nm = 'May';
                                                
                                                }
                                                
                                                else if($mnth == '06'){
                                                
                                                  $mn_nm = 'June';
                                                
                                                }
                                                
                                                else if($mnth == '07'){
                                                
                                                  $mn_nm = 'July';
                                                
                                                }
                                                
                                                else if($mnth == '08'){
                                                
                                                  $mn_nm = 'August';
                                                
                                                }
                                                
                                                else if($mnth == '09'){
                                                
                                                  $mn_nm = 'September';
                                                
                                                }
                                                
                                                else if($mnth == '10'){
                                                
                                                  $mn_nm = 'October';
                                                
                                                }
                                                
                                                else if($mnth == '11'){
                                                
                                                  $mn_nm = 'November';
                                                
                                                }
                                                
                                                else if($mnth == '12'){
                                                
                                                  $mn_nm = 'December';
                                                
                                                } 
                                                
                                                echo $mn_nm; 
                                                
                                                ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Payment For Month: </label>
                                            <?php    
                                                $mnth= $ftch_rnt->month;
                                                
                                                if($mnth == '01')
                                                
                                                {
                                                
                                                  $premnth = date("F", strtotime("-1 month", strtotime(date("F") . "1")) ) . "\n";
                                                
                                                }
                                                
                                                else if($mnth == '02'){
                                                
                                                  $premnth = date("M", strtotime("-1 month", strtotime(date("F") . "2")) ) . "\n";
                                                
                                                }
                                                
                                                else if($mnth == '03'){
                                                
                                                  $premnth = date("M", strtotime("-1 month", strtotime(date("F") . "3")) ) . "\n";
                                                
                                                }
                                                
                                                else if($mnth == '04'){
                                                
                                                  $premnth = date("M", strtotime("-1 month", strtotime(date("F") . "4")) ) . "\n";
                                                
                                                }
                                                
                                                else if($mnth == '05'){
                                                
                                                  $mn_nm = 'May';
                                                
                                                  $premnth = date("M", strtotime("-1 month", strtotime(date("F") . "5")) ) . "\n";
                                                
                                                }
                                                
                                                else if($mnth == '06'){
                                                
                                                  $mn_nm = 'June';
                                                
                                                  $premnth = date("M", strtotime("-1 month", strtotime(date("F") . "6")) ) . "\n";
                                                
                                                }
                                                
                                                else if($mnth == '07'){
                                                
                                                  $mn_nm = 'July';
                                                
                                                  $premnth = date("M", strtotime("-1 month", strtotime(date("F") . "7")) ) . "\n";
                                                
                                                }
                                                
                                                else if($mnth == '08'){
                                                
                                                  $mn_nm = 'August';
                                                
                                                  $premnth = date("M", strtotime("-1 month", strtotime(date("F") . "8")) ) . "\n";
                                                
                                                }
                                                
                                                else if($mnth == '09'){
                                                
                                                  $mn_nm = 'September';
                                                
                                                  $premnth = date("M", strtotime("-1 month", strtotime(date("F") . "9")) ) . "\n";
                                                
                                                }
                                                
                                                else if($mnth == '10'){
                                                
                                                  $mn_nm = 'October';
                                                
                                                  $premnth = date("M", strtotime("-1 month", strtotime(date("F") . "10")) ) . "\n";
                                                
                                                }
                                                
                                                else if($mnth == '11'){
                                                
                                                  $mn_nm = 'November';
                                                
                                                  $premnth = date("M", strtotime("-1 month", strtotime(date("F") . "11")) ) . "\n";
                                                
                                                }
                                                
                                                else if($mnth == '12'){
                                                
                                                  $mn_nm = 'December';
                                                
                                                  $premnth = date("M", strtotime("-1 month", strtotime(date("F") . "12")) ) . "\n";
                                                
                                                } 
                                                
                                                echo $premnth; 
                                                
                                                ?>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Type: </label>
                                            <?php echo $ftch_rnt->type; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Purpose: </label>
                                            <?php echo $ftch_rnt->purpose; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 row">
                                    <table class="table table-bordered table-responsive">
                                        <thead>
                                            <tr>
                                                <th>Sl. No.</th>
                                                <th>Rent Code</th>
                                                <th>Payment Date</th>
                                                <th>Client</th>
                                                <th>Project</th>
                                                <th>Sub Project</th>
                                                <th>Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                /* old code 
                                                
                                                $dtls_qry =mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname` FROM `fin_payment_request_rent_details` x,`prj_project` y,`prj_subproject` z WHERE x.`p_id`=y.`id` AND x.`sp_id`=z.`id` AND x.`payreq_id`='$pyrq' ");*/
                                                
                                                $dtls_qry =mysqli_query($con,"SELECT x.*,y.`pname`,z.`spname`,a.`year`,a.`month` FROM `fin_payment_request_rent_details` x,`prj_project` y,`prj_subproject` z,`fin_payment_request_rent` a WHERE x.`p_id`=y.`id` AND x.`sp_id`=z.`id` AND x.`payreq_id`='$pyrq' AND a.`payreq_id`='$pyrq' ");
                                                
                                                $i =1;
                                                
                                                while($rn_f = mysqli_fetch_object($dtls_qry)){
                                                
                                                   $ownerdetaisl = mysqli_query($con,"SELECT * FROM `prj_creditor` WHERE id = ".$rn_f->client);
                                                
                                                   $ownerdet = mysqli_fetch_object($ownerdetaisl);
                                                
                                                   $rentdetaisl = mysqli_query($con,"SELECT * FROM `rent_entry_details` WHERE rent_code = '".$rn_f->rnt_code."'");
                                                
                                                   $rentdet = mysqli_fetch_object($rentdetaisl);
                                                
                                                   $paydate = $rentdet->pymnt_dt;
                                                
                                                   $paydate = explode("-", $paydate);
                                                
                                                   $paymentdate = $paydate[2]."-".$rn_f->month."-".$rn_f->year;
                                                
                                                ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $rn_f->rnt_code; ?></td>
                                                <td><?php echo $paymentdate; ?></td>
                                                <td><?php echo $ownerdet->companynm; ?></td>
                                                <td><?php echo $rn_f->pname; ?></td>
                                                <td><?php echo $rn_f->spname; ?></td>
                                                <td><?php echo money_format('%!i', $rn_f->rate);?></td>
                                            </tr>
                                            <?php $i++;} ?>
                                            <tr>
                                                <td colspan="5"></td>
                                                <td><b>Total Amount :</b></td>
                                                <td><?php echo money_format('%!i', $ftch_rnt->ttl_rate); ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </fieldset>
                            <!-- Messages During Rent Approval -->
                            <?php 
                                $reqid = $_GET['id'];
                                
                                $rev_qr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$reqid'");
                                
                                if (mysqli_num_rows($rev_qr) > 0) {
                                
                                ?>
                            <fieldset>
                                <legend>
                                    <h5><b style="color: #bf5306; margin-left: 20px;">Messages/Instructions During Approval</b></h5>
                                </legend>
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Approval Stage</th>
                                                    <th>Approved By</th>
                                                    <th>Message/Instructions</th>
                                                    <th>Date</th>
                                                    <th>Time</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php } while ($gt_rvw = mysqli_fetch_object($rev_qr)) { 
                                                    $approveTime = $gt_rvw->created_on;
                                                    
                                                    $newapproveTime = date('h:i A', strtotime($approveTime));
                                                    
                                                    $newdate = date('Y:m:d', strtotime($approveTime));
                                                    
                                                    ?>
                                                <tr>
                                                    <td><?php echo $gt_rvw->reqaprvstg; ?></td>
                                                    <td><?php echo $gt_rvw->fullname; ?></td>
                                                    <td><?php echo $gt_rvw->reqaprvlmsg; ?></td>
                                                    <td><?php echo $newdate ; ?></td>
                                                    <td><?php echo $newapproveTime ; ?></td>
                                                </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </fieldset>
                            <!-- End of Messages During Rent Approval -->
                            <?php 
                                if (!isset($msg)) {
                                
                                  if(isset($_GET['id']) && isset($_GET['reqid'])) { 
                                
                                    // $pay_req_id = $_GET['id'];
                                
                                    $prqid = $_GET['reqid'];
                                
                                
                                
                                    $rqstqr = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='$prqid'");
                                
                                    if (mysqli_num_rows($rqstqr) > 0) {
                                
                                       echo $rntreq_dtls->payreq_status;
                                
                                      $rntreq_dtls = mysqli_fetch_object($rqstqr);
                                
                                      if (($rntreq_dtls->total_aprv_stage != $rntreq_dtls->current_aprvl_stage) && ($rntreq_dtls->payreq_status == '1' || $rntreq_dtls->payreq_status == '2')) { 
                                
                                ?>
                            <div class="col-lg-12">
                                <legend>
                                    <center>
                                        <h5 style="font-weight: bolder; color: #bf5306;">Rent Review Section</h5>
                                    </center>
                                </legend>
                                <form name="form" method="post" class="forms-sample">
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="reqaprvlmsg">Any Message/Instruction</label>
                                                        <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="reqaprvstg">Approval Stage</label>
                                                        <input type="text" class="form-control" name="reqaprvstg" id="reqaprvstg" value="<?php echo $rntreq_dtls->nxt_aprvl_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="ttlaprvstg">Total Approval Stages</label>
                                                        <input type="text" class="form-control" name="ttlaprvstg" id="ttlaprvstg" value="<?php echo $rntreq_dtls->total_aprv_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="reqfor">Request For</label>
                                                        <input type="text" class="form-control" name="reqfor" id="reqfor" value="Rent" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <input type="submit" name="aprvreq" id="aprvreq" value="Approve" class="btn btn-success mr-2" onclick="return confirm('Are You Sure You Want To Approve This Payment Request?');">
                                                        <input type="submit" name="holdreq" id="holdreq" value="Hold" class="btn btn-primary mr-2" onclick="return confirm('Are You Sure You Want To Hold This Payment Request?');">
                                                        <!--  <input type="submit" name="objreq" id="objreq" value="Object" class="btn btn-warning mr-2" onclick="return confirm('Are You Sure You Want To Object This Payment Request?');"> -->
                                                        <input type="submit" name="rjctreq" id="rjctreq" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are You Sure You Want To Reject This Payment Request?');">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </form>
                            </div>
                            <?php } else if (($rntreq_dtls->total_aprv_stage != $rntreq_dtls->current_aprvl_stage) && ($rntreq_dtls->payreq_status == '4' || $rntreq_dtls->payreq_status == '5')) { ?>
                            <div class="col-lg-12">
                                <legend>
                                    <center>
                                        <h5 style="font-weight: bolder; color: #bf5306;">Rent Review Section</h5>
                                    </center>
                                </legend>
                                <form name="form" method="post" class="forms-sample">
                                    <fieldset>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="holdobjmsg">Message</label>
                                                        <textarea class="form-control" name="holdobjmsg" id="holdobjmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4" style="display: none;">
                                                    <div class="form-group">
                                                        <label for="aprvstg">Approval Stage</label>
                                                        <input type="text" class="form-control" name="aprvstg" id="aprvstg" value="<?php echo $rntreq_dtls->nxt_aprvl_stage; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                    <div style="float: right;">
                                                        <input type="submit" name="aprvpayreq" id="aprvpayreq" value="Release" class="btn btn-success mr-2" onclick="return confirm('Are You Sure You Want To Release This Payment Request?');">
                                                        <input type="submit" name="rjctpayreq" id="rjctpayreq" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are You Sure You Want To Reject This Payment Request?');">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </form>
                            </div>
                            <?php } } } } ?>
                            <?php } ?>
                            <!-- End of Rent Details -->
                            <!-- Start of Charity Details -->
                            <?php
                                if ($fthpr->payreqfor == "charity") {
                                
                                
                                    ?>
                            <div class="tab-content" style="margin:10px;">
                                <!--------------------------------------All tabs table --start--------------------------------------------------------------->                          
                                <div class="tab-pane fade in active" id="all" class="panel panel-success">
                                    <div class="tab-pane fade in active" id="all">
                                        <div class="table-responsive">
                                            <table class="table table-striped" id="my_request_table">
                                                <thead>
                                                    <tr>
                                                        <th>Sl No</th>
                                                        <th>Date</th>
                                                        <th>Name</th>
                                                        <th>Location</th>
                                                        <th>Charity Type</th>
                                                        <th>Charity Amount</th>
                                                        <th>Paytime Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="all_data_show_new">
                                                    <?php
                                                        $result = mysqli_query($con, "SELECT DISTINCT y.*,x.amount as newamount FROM fin_payment_request_charity x , fin_charity_details y WHERE x.org_id = y.creditor_id AND x.payreq_id = $fthpr->id;");
                                                        
                                                        
                                                        
                                                        $i = 1;
                                                        
                                                        while ($fetch = mysqli_fetch_object($result)) {
                                                        
                                                            ?>
                                                    <tr>
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php
                                                            $new_date_created_on = date('d-m-Y g:i A', strtotime($fetch->created_on));
                                                            echo $new_date_created_on ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                                $t_data = mysqli_query($con, "SELECT * FROM prj_creditor WHERE group_subtype='109' AND cred_status = '1' AND id = $fetch->creditor_id");
                                                                
                                                                $fetct_cre = mysqli_fetch_object($t_data);
                                                                
                                                                echo $fetct_cre->companynm; ?>
                                                        </td>
                                                        <td><?php echo $fetct_cre->bilattn ?></td>
                                                        <td>
                                                            <?php if (($fetch->charity_type) == 1) {
                                                                echo "Regular Charity";
                                                                } else if (($fetch->charity_type) == 2) {
                                                                echo "Irregular Charity";
                                                                } ?>
                                                        </td>
                                                        <td><?php echo $fetch->amount ?></td>
                                                        <td><?php echo $fetch->newamount ?></td>
                                                    </tr>
                                                    <?php $i++;
                                                        } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- /.table-responsive -->
                                    </div>
                                </div>
                                <!--------------------------------------All tabs table --end----------------------------------------------------------------->
                            </div>
                            <fieldset>
                                <?php
                                    $orgn = mysqli_query($con, "SELECT * FROM fin_all_pay_request WHERE pay_request_id = $fthpr->id;");
                                    
                                    $roworg = mysqli_fetch_object($orgn)
                                    
                                    
                                        ?>
                                <div class="row col-md-12">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label>Remarks: </label>
                                            <?php echo $roworg->remarks; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Total Amount: </label>
                                            <?php echo $roworg->payreq_amt; ?>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <?php } ?>
                            <!-- END of Charity Details -->
                            <!-- Start of Others Details -->
                            <?php 
                                if ($fthpr->payreqfor == "Others") {
                                
                                  $pay_rq = $_GET['id'];
                                
                                  $othrqr = mysqli_query($con, "SELECT x.*, y.subtypenm FROM `fin_payment_request_others` x, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id` AND x.`payreq_id`='$pay_rq'");
                                
                                  $fthothr = mysqli_fetch_object($othrqr);
                                
                                ?>
                            <div class="bg-org">
                                <fieldset>
                                    <legend>
                                        <h5><b style="color: #148c98; margin-left: 20px;">Others Payment Request Details</b></h5>
                                    </legend>
                                    <div class="col-lg-12">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Head: </label>
                                                <?php echo $fthothr->subtypenm; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Payment to be Credit to: </label>
                                                <?php
                                                    if ($fthothr->prtclr != 0) {
                                                    
                                                      $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$fthothr->othrhead'");
                                                    
                                                      $res = mysqli_fetch_object($sql);
                                                    
                                                      $lnkwith=$res->lnkwith;
                                                    
                                                      $col_nm=$res->col_nm;
                                                    
                                                    
                                                    
                                                      $prclrid = $fthothr->prtclr;
                                                    
                                                      $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
                                                    
                                                      $fthprtclr = mysqli_fetch_object($gtprtclr);
                                                    
                                                      echo $fthprtclr->$col_nm;
                                                    
                                                    }
                                                    
                                                    else {
                                                    
                                                      echo "NA";
                                                    
                                                    }
                                                    
                                                    ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Request Amount: </label>
                                                &#x20B9; <?php echo $fthothr->reqst_amt; ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Project Name: </label>
                                                <?php
                                                    $gtprtclr = mysqli_query($con, "SELECT `pname` FROM prj_project WHERE `id`='".$fthothr->prjid."'");
                                                    
                                                      $fthprtclr = mysqli_fetch_object($gtprtclr);
                                                    
                                                      echo $fthprtclr->pname;
                                                    
                                                    ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Sub project Name: </label>
                                                <?php
                                                    $gtprtclr = mysqli_query($con, "SELECT `spname` FROM prj_subproject WHERE `id`='".$fthothr->subprj_id."'");
                                                    
                                                      $fthprtclr = mysqli_fetch_object($gtprtclr);
                                                    
                                                      echo $fthprtclr->spname;
                                                    
                                                    ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                            <div class="form-group">
                                                <label>Message/Remarks: </label>
                                                <?php echo $fthothr->reqmsg; ?>
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                                <!-- Messages During Others Approval -->
                                <?php 
                                    $rqstid = $_GET['id'];
                                    
                                    $review_qr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_payreq_aprvl_msg` x, `mstr_emp` y WHERE x.`stat_msg_by`=y.`id` AND x.`payreqid`='$rqstid'");
                                    
                                    if (mysqli_num_rows($review_qr) > 0) {
                                    
                                    ?>
                                <fieldset>
                                    <legend>
                                        <h5><b style="color: #bf5306; margin-left: 20px;">Messages/Instructions During Approval</b></h5>
                                    </legend>
                                    <div class="col-lg-12">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Approval Stage</th>
                                                        <th>Approved By</th>
                                                        <th>Message/Instructions</th>
                                                        <th>Date</th>
                                                        <th>Time</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php } while ($gt_rvw = mysqli_fetch_object($review_qr)) { 
                                                        $approveTime = $gt_rvw->created_on;
                                                        
                                                        $newapproveTime = date('h:i A', strtotime($approveTime));
                                                        
                                                        $newdate = date('Y:m:d', strtotime($approveTime));
                                                        
                                                        
                                                        
                                                        ?>
                                                    <tr>
                                                        <td><?php echo $gt_rvw->reqaprvstg; ?></td>
                                                        <td><?php echo $gt_rvw->fullname; ?></td>
                                                        <td><?php echo $gt_rvw->reqaprvlmsg; ?></td>
                                                        <td><?php echo $newdate ; ?></td>
                                                        <td><?php echo $newapproveTime ; ?></td>
                                                    </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </fieldset>
                                <!-- End of Messages During Others Approval -->
                                <!-- Others Review Section -->
                                <?php 
                                    if (!isset($msg)) {
                                    
                                      if(isset($_GET['id']) && isset($_GET['reqid'])) { 
                                    
                                        // $pay_req_id = $_GET['id'];
                                    
                                        $p_rq = $_GET['reqid'];
                                    
                                    
                                    
                                        $oqr = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `id`='$p_rq'");
                                    
                                        if (mysqli_num_rows($oqr) > 0) {
                                    
                                          $othrdtls = mysqli_fetch_object($oqr);
                                    
                                          if (($othrdtls->total_aprv_stage != $othrdtls->current_aprvl_stage) && ($othrdtls->payreq_status == '1' || $othrdtls->payreq_status == '2')) { 
                                    
                                    ?>
                                <div class="col-lg-12">
                                    <legend>
                                        <center>
                                            <h5 style="font-weight: bolder; color: #bf5306;">Others Review Section</h5>
                                        </center>
                                    </legend>
                                    <form name="form" method="post" class="forms-sample">
                                        <fieldset>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <label for="reqaprvlmsg">Any Message/Instruction</label>
                                                            <textarea class="form-control" name="reqaprvlmsg" id="reqaprvlmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4" style="display: none;">
                                                        <div class="form-group">
                                                            <label for="reqaprvstg">Approval Stage</label>
                                                            <input type="text" class="form-control" name="reqaprvstg" id="reqaprvstg" value="<?php echo $othrdtls->nxt_aprvl_stage; ?>" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4" style="display: none;">
                                                        <div class="form-group">
                                                            <label for="ttlaprvstg">Total Approval Stages</label>
                                                            <input type="text" class="form-control" name="ttlaprvstg" id="ttlaprvstg" value="<?php echo $othrdtls->total_aprv_stage; ?>" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4" style="display: none;">
                                                        <div class="form-group">
                                                            <label for="reqfor">Request For</label>
                                                            <input type="text" class="form-control" name="reqfor" id="reqfor" value="Others" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                        <div style="float: right;">
                                                            <input type="submit" name="aprvreq" id="aprvreq" value="Approve" class="btn btn-success mr-2" onclick="return confirm('Are You Sure You Want To Approve This Payment Request?');">
                                                            <input type="submit" name="holdreq" id="holdreq" value="Hold" class="btn btn-primary mr-2" onclick="return confirm('Are You Sure You Want To Hold This Payment Request?');">
                                                            <!-- <input type="submit" name="objreq" id="objreq" value="Object" class="btn btn-warning mr-2" onclick="return confirm('Are You Sure You Want To Object This Payment Request?');"> -->
                                                            <input type="submit" name="rjctreq" id="rjctreq" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are You Sure You Want To Reject This Payment Request?');">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </form>
                                </div>
                                <?php } else if (($othrdtls->total_aprv_stage != $othrdtls->current_aprvl_stage) && ($othrdtls->payreq_status == '4' || $othrdtls->payreq_status == '5')) { ?>
                                <div class="col-lg-12">
                                    <legend>
                                        <center>
                                            <h5 style="font-weight: bolder; color: #bf5306;">Others Review Section</h5>
                                        </center>
                                    </legend>
                                    <form name="form" method="post" class="forms-sample">
                                        <fieldset>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <label for="holdobjmsg">Message</label>
                                                            <textarea class="form-control" name="holdobjmsg" id="holdobjmsg" rows="3" style="resize: none;" placeholder="Message/Instructions If Any" autocomplete="off"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4" style="display: none;">
                                                        <div class="form-group">
                                                            <label for="aprvstg">Approval Stage</label>
                                                            <input type="text" class="form-control" name="aprvstg" id="aprvstg" value="<?php echo $othrdtls->nxt_aprvl_stage; ?>" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
                                                        <div style="float: right;">
                                                            <input type="submit" name="aprvpayreq" id="aprvpayreq" value="Release" class="btn btn-success mr-2" onclick="return confirm('Are You Sure You Want To Release This Payment Request?');">
                                                            <input type="submit" name="rjctpayreq" id="rjctpayreq" value="Reject" class="btn btn-danger mr-2" onclick="return confirm('Are You Sure You Want To Reject This Payment Request?');">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </form>
                                </div>
                                <?php } } } } ?>
                                <!-- End of Others Review Section -->
                            </div>
                            <?php } ?>
                            <!-- End of Others Details -->
                        </div>
                        <!-- //Body Ends Here -->
                    </div>
                </section>
            </div>
            <!-- /#page-wrapper -->
            <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->
        <!-- modal -->
        <div class="modal fade" id="poopenmodal" tabindex="-1" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title">PO Details</h4>
                    </div>
                    <div class="modal-body">
                        <div class="loader">
                            Your request is processing.....please wait
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- end -->    
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>
        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
        <script type="text/javascript">
            $('.openpomodal').on('click',function() {
            
              var poid = $(this).data("poid");
            
               $.ajax({
            
                    type: 'POST',
            
                    url: "<?php echo SITE_URL; ?>/basic/finance/podeatilsreturn.php",
            
                    data: { poid : poid },
            
                    cache: false,
            
                    beforeSend: function() {
            
                       $('.loader').show(); // Assuming that you have some loader defined
            
                    },
            
                    success: function(html){
            
                      $("#poopenmodal").find(".modal-body").empty();
            
                      $("#poopenmodal").find(".modal-body").append(html);
            
                   },
            
                });
            
            });
            
        </script>
    </body>
</html>