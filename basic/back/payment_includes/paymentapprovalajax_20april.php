<?php 
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
if ($_POST['action'] == 'approved') {
   $payreqid = $_POST['payid'];
   $allpayreqid = $_POST['requestid'];//request id
   $reqaprvlmsg =$_POST['reqaprvlmsg'];
   $approvedstage = $_POST['approvedstage'];
   $ttlaprvstg = $_POST['totalstage'];
   $requestfor = $_POST['requestfor'];
   $stat_msg_by = $_SESSION['ERP_SESS_ID'];
   $stageno = $_POST['stageno'];
   $created_on = date('Y-m-d H:i:s');
    if ($ttlaprvstg == $approvedstage) {
         $payreq_status = 1;
    }else{
        $payreq_status = 2;
    }
    $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`payreq_status`, `stat_msg_by`, `created_on`) VALUES ('$payreqid', '$allpayreqid', '$reqaprvlmsg', '$approvedstage','$payreq_status','$stat_msg_by', '$created_on')");
    if($sql) {
    	$newnxtstg = $approvedstage + 1;
        if ($ttlaprvstg == $approvedstage) {
           $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage`='$approvedstage', `nxt_aprvl_stage`='$newnxtstg',`payreq_status`='1' WHERE `id`='$allpayreqid'");
        }else{
           $updstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `current_aprvl_stage`='$approvedstage', `nxt_aprvl_stage`='$newnxtstg', `payreq_status`='2' WHERE `id`='$allpayreqid'");
        }
        if($requestfor == 'Vendor'){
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
	            if($ttlaprvstg == $approvedstage) {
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
	               echo 1;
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
	               echo 1;
	       		}        
	 		}
    	}
    	if($requestfor == 'Supplier'){
	    	$supplierdetails = mysqli_query($con, "SELECT * FROM `fin_all_pay_request` WHERE `pay_request_id` = '".$payreqid."'");
	     	$final_req = mysqli_fetch_object($supplierdetails);
	     	$final_req_amt = $final_req->payreq_amt;
	     	$maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_supplier` WHERE `minamt` < '".$final_req_amt."' AND `maxamt` > '".$final_req_amt."'");
	     	$se = mysqli_num_rows($maxamount);
	     	if($se > 0)
	        {
	           $totalstg = mysqli_fetch_object($maxamount);
	           $amid = $totalstg->id;
	           if($ttlaprvstg == $approvedstage)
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
	                echo 1;
	            }else{
		          //   $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_supplier` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$newnxtstg."' ORDER BY x.`id` ASC");
		          //   $emplid = array();
		          //   foreach ($splrsql as $key => $value){
		          //     $emplid[] = $value['empnm'];
		          //   }
		          //   $employeeid = implode(",", $emplid);
		          //   $last_id = $final_req->payreq_id;
		          //   $notificationmsg = "Payment Request for Supplier having Request Amount of: RS ".$final_req_amt." Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
		          //   sendWfnotification($con,$notificationmsg,$last_id,"Supplier",'','',$employeeid,"finance/payapproval_supplier.php",'');
		          //   echo 1;
		            $result = mysqli_query($con,"SELECT * FROM `fin_all_pay_request` WHERE `id`='$allpayreqid'");                 
                    $fetch=mysqli_fetch_object($result);
                    $url = 'finance/payapproval_supplier.php';
                    $menuid = getMenuById($con,$url);
                    $currentapprovalstage = $fetch->current_aprvl_stage;
                    $totalapprovalstage = $fetch->total_aprv_stage;
                    $nextapprovalstage = $fetch->nxt_aprvl_stage;
                    $stat = $fetch->payreq_status;
                    $employeeid = getapprover($con,$menuid,$request, $stat,$currentapprovalstage,$totalapprovalstage,$nextapprovalstage);
		            $last_id = $final_req->payreq_id;
		            $notificationmsg = "Payment Request for Supplier having Request Amount of: RS ".$final_req_amt." Approved By ".$_SESSION['ERP_SESS_FULLNAME']. " is pending for Next stage approval";
		            sendWfnotification($con,$notificationmsg,$last_id,"Supplier",'','',$employeeid,"finance/payapproval_supplier.php",'');
		            echo 1;
	           }
	        }
	    }
	    if($requestfor == 'Transporter'){
	       $transportdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_transporter` WHERE `payreq_id` = '".$payreqid."'");
           $final_treq = mysqli_fetch_object($transportdetails);
           $Tfinal_req_amt = $final_treq->rqst_amnt;
           $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_transporter` WHERE `minamt` < '".$Tfinal_req_amt."' AND `maxamt` > '".$Tfinal_req_amt."'");
           $se = mysqli_num_rows($maxamount);
            if($se > 0){
             $totalstg = mysqli_fetch_object($maxamount);
             $amid = $totalstg->id;
             	if($ttlaprvstg == $approvedstage) {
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
	                 echo 1;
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
	                 echo 1;
             	}
         	}
	    }
	    if($requestfor == 'GST'){
	       	$gstdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_gst` WHERE `payreq_id` = '".$payreqid."'");
           	$final_gtreq = mysqli_fetch_object($gstdetails);
           	$gfinal_req_amt = $final_gtreq->amnt;
           	$maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_gst` WHERE `minamt` < '".$gfinal_req_amt."' AND `maxamt` > '".$gfinal_req_amt."'");
           	$se = mysqli_num_rows($maxamount);
           	if($se > 0){
             	$totalstg = mysqli_fetch_object($maxamount);
             	$amid = $totalstg->id;
             	if($ttlaprvstg == $approvedstage) {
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
                 	echo 1;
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
                 	echo 1;
             	}
           }
	    }
	    if($requestfor == 'Collection'){
	       	$collectiondetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_collection` WHERE `payreq_id` = '".$payreqid."'");
	        $final_ctreq = mysqli_fetch_object($collectiondetails);
	        $Cfinal_req_amt = $final_ctreq->rqst_amnt;
	        $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_collection` WHERE `minamt` < '".$Cfinal_req_amt."' AND `maxamt` > '".$Cfinal_req_amt."'");
	        $se = mysqli_num_rows($maxamount);
            if($se > 0){
	            $totalstg = mysqli_fetch_object($maxamount);
	            $amid = $totalstg->id;
	            if($ttlaprvstg == $approvedstage) {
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
	                 echo 1;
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
	                 echo 1;
	            }
        	}  
	    }
	    if($requestfor == 'Withdraw'){
	    	$withdrawtdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_withdraw` WHERE `payreq_id` = '".$payreqid."'");
           	$final_wireq = mysqli_fetch_object($withdrawtdetails);
           	$wfinal_req_amt = $final_wireq->req_amnt;
           	$maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_withdraw` WHERE `minamt` < '".$wfinal_req_amt."' AND `maxamt` > '".$wfinal_req_amt."'");
           	$se = mysqli_num_rows($maxamount);
           	if($se > 0){
             	$totalstg = mysqli_fetch_object($maxamount);
             	$amid = $totalstg->id;
             	if($ttlaprvstg == $approvedstage) {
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
	                echo 1;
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
                 	echo 1;
             	}
           }
	    }
	    if($requestfor == 'Rent'){
	    	$rentdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent` WHERE `payreq_id` = '".$payreqid."'");
           	$final_rentreq = mysqli_fetch_object($rentdetails);
           	$rentfinal_req_amt = $final_rentreq->ttl_rate;
           	$maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_rent` WHERE `minamt` < '".$rentfinal_req_amt."' AND `maxamt` > '".$rentfinal_req_amt."'");
           	$se = mysqli_num_rows($maxamount);
            if($se > 0){
	            $totalstg = mysqli_fetch_object($maxamount);
	            $amid = $totalstg->id;
	            if($ttlaprvstg == $approvedstage) {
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
	                 echo 1;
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
                     echo 1;
             	}
            }
	    }
	    if($requestfor == 'Others'){
	    	$othersdetails = mysqli_query($con, "SELECT * FROM `fin_payment_request_others` WHERE `payreq_id` = '".$payreqid."'");
           	$final_otreq = mysqli_fetch_object($othersdetails);
           	$ofinal_req_amt = $final_otreq->reqst_amt;
           	$maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_others` WHERE `minamt` < '".$ofinal_req_amt."' AND `maxamt` > '".$ofinal_req_amt."'");
           	$se = mysqli_num_rows($maxamount);
           	if($se > 0){
             $totalstg = mysqli_fetch_object($maxamount);
             $amid = $totalstg->id;
             if($ttlaprvstg == $approvedstage) {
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
                  echo 1;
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
                 echo 1;
             }
           	}
	    }
    }
   	
}
if ($_POST['action'] == 'hold') {
	$payreqid = $_POST['payid'];
    $allpayreqid = $_POST['requestid'];//request id
    $reqaprvlmsg =$_POST['reqaprvlmsg'];
    $approvedstage = $_POST['approvedstage'];
    $ttlaprvstg = $_POST['totalstage'];
    $requestfor = $_POST['requestfor'];
    $stat_msg_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
	$payreq_status = 4;
	$sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`payreq_status`, `stat_msg_by`, `created_on`) VALUES ('$payreqid', '$allpayreqid', '$reqaprvlmsg', '$approvedstage','$payreq_status','$stat_msg_by', '$created_on')");
	if($sql) {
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
        if($requestfor == "Supplier") {
        	$notificationmsg = "Payment Request for Supplier having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
			sendWfnotification($con,$notificationmsg,$last_id,"Supplier",'','',$requestbyid,"finance/mngmypayreq.php",'');
        }elseif($requestfor == "Vendor") {
        	$notificationmsg = "Payment Request for Vendor having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
   			sendWfnotification($con,$notificationmsg,$last_id,"Vendor",'','',$requestbyid,"finance/mngmypayreq.php",'');
        }elseif ($requestfor == "Transporter") {
        	$notificationmsg ="Payment Request for Transport having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
   			sendWfnotification($con,$notificationmsg,$last_id,"Transporter",'','',$requestbyid,"finance/mngmypayreq.php",'');
        }elseif ($requestfor == "Collection") {
		    $notificationmsg ="Payment Request for Collection having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
		    sendWfnotification($con,$notificationmsg,$last_id,"Collection",'','',$requestbyid,"finance/mngmypayreq.php",'');
		}elseif ($reqfor == "Withdraw") {
            $notificationmsg ="Payment Request for Withdraw having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
            sendWfnotification($con,$notificationmsg,$last_id,"Withdraw",'','',$requestbyid,"finance/mngmypayreq.php",'');
        }elseif ($reqfor == "GST") {
            $notificationmsg ="Payment Request for GST having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
            sendWfnotification($con,$notificationmsg,$last_id,"GST",'','',$requestbyid,"finance/mngmypayreq.php",'');
        }elseif ($reqfor == "Others") {
            $notificationmsg ="Payment Request for Others having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
            sendWfnotification($con,$notificationmsg,$last_id,"Others",'','',$requestbyid,"finance/mngmypayreq.php",'');
        }elseif ($reqfor == "Rent") {
            $notificationmsg ="Payment Request for Rent having Request Amount: RS ".$requestby->payreq_amt." is Hold by ".$empname;
            sendWfnotification($con,$notificationmsg,$last_id,"Rent",'','',$requestbyid,"finance/mngmypayreq.php",'');
        }
        /*notification */
        echo 1;
	}
}
if ($_POST['action'] == 'reject') {
   $payreqid = $_POST['payid'];
   $allpayreqid = $_POST['requestid'];//request id
   $reqaprvlmsg =$_POST['reqaprvlmsg'];
   $approvedstage = $_POST['approvedstage'];
   $ttlaprvstg = $_POST['totalstage'];
   $requestfor = $_POST['requestfor'];
   $stat_msg_by = $_SESSION['ERP_SESS_ID'];
   $created_on = date('Y-m-d H:i:s');
   $payreq_status = 6;
   $sql = mysqli_query($con, "INSERT INTO `fin_payreq_aprvl_msg` (`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`,`payreq_status`, `stat_msg_by`, `created_on`) VALUES ('$payreqid', '$allpayreqid', '$reqaprvlmsg', '$approvedstage','$payreq_status','$stat_msg_by', '$created_on')");
   if($sql) {
   		$gtpnm = mysqli_query($con, "SELECT * FROM `fin_all_pay_request`WHERE `id`='$allpayreqid'");
		$fthpnm = mysqli_fetch_object($gtpnm);
		if($requestfor == 'Vendor'){
	       $fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='".$payreq_status."' WHERE `id`='$allpayreqid'");
	       $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_vendor` SET `status`='".$payreq_status."' WHERE `payreq_id`='$fthpnm->pay_request_id'");
	       $fnlstat2 = mysqli_query($con, "UPDATE `fin_payment_request_vendor_subprj` SET `status`='".$payreq_status."' WHERE `payreqid`='$fthpnm->pay_request_id'");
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
	       echo 1;
	   	}
	   	if($requestfor == 'Supplier'){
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
               echo 1;
	   	}
	   	if($requestfor == 'Rent'){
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
             echo 1;
	   	}
	   	if($requestfor == 'GST'){
	   		$fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `id`='$allpayreqid'");
   			$fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_gst` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");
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
   
               sendWfnotification($con,$notificationmsg,$last_id,"GST",'','',$requestbyid,"finance/mngmypayreq.php",'');echo 1;
	   	}
	   	if($requestfor == 'Withdraw'){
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
   
               sendWfnotification($con,$notificationmsg,$last_id,"Withdraw",'','',$requestbyid,"finance/mngmypayreq.php",'');echo 1;
	   	}
	    if($requestfor == 'Collection'){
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
               echo 1;
	    }
	    if($requestfor == 'Others'){
	   		$fnlstat = mysqli_query($con, "UPDATE `fin_all_pay_request` SET `payreq_status`='6' WHERE `id`='$allpayreqid'");
   
             $fnlstat1 = mysqli_query($con, "UPDATE `fin_payment_request_others` SET `status`='6' WHERE `payreq_id`='$fthpnm->pay_request_id'");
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
               echo 1;
	    }
	    if($requestfor == 'Transporter'){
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
               echo 1;
	    }
   }
}
?>