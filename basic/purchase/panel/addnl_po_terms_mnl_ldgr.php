<?php require_once ('../../auth.php'); ?>
<?php require_once ('../../config.php');
   require_once '../../new_header.php'; ?>
<?php
   $_SESSION['UNQ'] = date('Ymdhis');
   $random_id = $_SESSION['UNQ'];
   ?>
<?php
function convertDateFormat($inputDate)
   {
       $dateArray = explode('/', $inputDate);
   
       $result = $dateArray['2'] . '-' . $dateArray['1'] . '-' . $dateArray['0'];
       return $result;
   }
   if (isset($_POST['rfqsbmt'])) // Add query
   {
       $last_id_qry = mysqli_query($con, "SELECT `quote_no` FROM `prj_quotation` order by `id` DESC limit 1;");
       $count = mysqli_num_rows($last_id_qry);
       if ($count >= 1) {
           $get_last_id = mysqli_fetch_object($last_id_qry);
           $quote_no = $get_last_id->quote_no + 1;
       } else {
           $quote_no = 1;
       }
       //$quote_no = $_POST['quote_no'];
       $prj_id = $_POST['prj_id'];
       $org_id = $_POST['org_id'];
       $supl_name = $_POST['supl_name'];
       $supl = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id` = '$supl_name' ");
       $ftchsup = mysqli_fetch_object($supl);
       $supl_address = $ftchsup->supplier_address;
       $supl_gst = $ftchsup->sup_tin_no;
       $supl_mail = $ftchsup->supplier_mail;
       $supl_contact = $ftchsup->supplier_contact;
       $bill_addrss_id = $_POST['bill_addrss_id'];
       $ship_org_id = $_POST['ship_org_id'];
       $ship_addrss_id = $_POST['ship_addrss_id'];
       $dist_id = $_POST['dist_id'];
       $address = $_POST['address'];
       $rfrnce = mysqli_real_escape_string($con, $_POST['rfrnce']);
       $ptrm_type = mysqli_real_escape_string($con, $_POST['ptrm_type']);
       $currency_id = mysqli_real_escape_string($con, $_POST['currency_id']);
       //if($ptrm_type == 'CORPORATE'){
       $sp_id = $_POST['sp_id'];
       /*}else{
       $sp_id =0;    
       }*/
       if ($ptrm_type == 'ASSETS') {
           $po_type = 'asset_purchase_order';
       }else if ($ptrm_type == 'MANUFACTURING') {
           $po_type = 'manufacturing_purchase_order';
       } else {
           $po_type = 'po_order';
       }
       $rspn_prsn_id = $_POST['rspn_prsn_id'];
       $rspnbl_cntct_no = mysqli_real_escape_string($con, $_POST['rspnbl_cntct_no']);
       $rspnbl_cntct_altrnt = mysqli_real_escape_string($con, $_POST['rspnbl_cntct_altrnt']);
       $transport_rate = mysqli_real_escape_string($con, $_POST['transport_rate']);
       $transport_gst_rate = mysqli_real_escape_string($con, $_POST['transport_gst_rate']);
       $transport_amount = mysqli_real_escape_string($con, $_POST['transport_amount']);
       $transport_gst_amount = mysqli_real_escape_string($con, $_POST['transport_gst_amount']);
       $transport_total = mysqli_real_escape_string($con, $_POST['transport_total']);
       $inspection_rate = mysqli_real_escape_string($con, $_POST['inspection_rate']);
       $inspection_gst_rate = mysqli_real_escape_string($con, $_POST['inspection_gst_rate']);
       $inspection_amount = mysqli_real_escape_string($con, $_POST['inspection_amount']);
       $inspection_gst_amount = mysqli_real_escape_string($con, $_POST['inspection_gst_amount']);
       $inspection_total = mysqli_real_escape_string($con, $_POST['inspection_total']);
       $tcs_type = mysqli_real_escape_string($con, $_POST['tcs_type']);
       $tcs_total = mysqli_real_escape_string($con, $_POST['tcs_total']);
       $tcs_rate = mysqli_real_escape_string($con, $_POST['tcs_rate']);
       $total_sum_amount = mysqli_real_escape_string($con, $_POST['total_sum_amount']);
       $total_sum_gst = mysqli_real_escape_string($con, $_POST['total_sum_gst']);
       $total_sum_all = mysqli_real_escape_string($con, $_POST['total_sum_all']);
       $warranty = mysqli_real_escape_string($con, $_POST['warranty']);
       $other_terms = addslashes($_POST['othr_cndtn']);
       $msg = addslashes($_POST['msg']);
       $delivery_schedule = convertDateFormat($_POST['dlvr_schdl']);
       $pur_meet_no = mysqli_real_escape_string($con, $_POST['pur_meet_no']);
       $pur_meet_sl_no = mysqli_real_escape_string($con, $_POST['pur_meet_sl_no']);       
       $pur_meet_dt = convertDateFormat($_POST['pur_meet_dt']);
       $created_on = date('Y-m-d H:i:s');
       $random = $_POST['random'];
       $ipaddress = $_SERVER['REMOTE_ADDR'];
       $last_id_qry = mysqli_query($con, "SELECT * FROM `prj_quotation` WHERE `po_term_type` ='2';");
       $count = mysqli_num_rows($last_id_qry);
       if ($count >= 1) {
           $inc_id = $count + 1;
       }
       $pr_no = 'WL' . sprintf("%'.05d", $inc_id);
       $query = "INSERT INTO `prj_quotation` (`po_type`,`quote_no`, `prj_id`,`sp_id`,`org_id`, `supl_name`, `supl_address`, `supl_gst`, `supl_mail`, `supl_contact`,`bill_addrss_id`,`ship_org_id`,`ship_addrss_id`,`dist_id`,`address`,`rfrnce`,`ptrm_type` ,`rspn_prsn_id`, `rspnbl_cntct_no`, `rspnbl_cntct_altrnt` ,`transport_rate`, `transport_gst_rate`, `transport_amount`, `transport_gst_amount`, `transport_total`, `inspection_rate`, `inspection_gst_rate`, `inspection_amount`, `inspection_gst_amount`, `inspection_total`, `tcs_type`, `tcs_rate`, `tcs_total`, `total_sum_amount`, `total_sum_gst`, `total_sum_all`, `warranty`, `other_terms`, `delivery_schedule`,`pur_meet_no`,`pur_meet_sl_no`,`pur_meet_dt`, `po_term_type`, `unique_id`, `created_on`,`approve`, `status`) VALUES ('$po_type', '$quote_no', '$prj_id','$sp_id' ,'$org_id', '$supl_name', '$supl_address', '$supl_gst', '$supl_mail', '$supl_contact', '$bill_addrss_id','$ship_org_id','$ship_addrss_id','$dist_id','$address','$rfrnce','$ptrm_type' ,'$rspn_prsn_id', '$rspnbl_cntct_no', '$rspnbl_cntct_altrnt','$transport_rate', '$transport_gst_rate', '$transport_amount', '$transport_gst_amount', '$transport_total', '$inspection_rate', '$inspection_gst_rate', '$inspection_amount', '$inspection_gst_amount', '$inspection_total', '$tcs_type', '$tcs_rate', '$tcs_total', '$total_sum_amount','$total_sum_gst', '$total_sum_all', '$warranty','$other_terms', '$delivery_schedule','$pur_meet_no','$pur_meet_sl_no','$pur_meet_dt', '2', '$random_id' ,'$created_on','0', '1')";
       $sql = mysqli_query($con, $query);
       $attach = $_FILES['pur_meet_attach']['name'];        
         
         foreach ($attach as $key => $attachment) {        

           if ($attachment) {

               $ext = pathinfo($_FILES['pur_meet_attach']['name'][$key], PATHINFO_EXTENSION);

               $pic_name = time() . rand(1000, 9999) . '.' . $ext;

               $attach_qry = mysqli_query($con, "INSERT INTO `prj_po_term_chat`(`quotn_id`,`chat_attach`) VALUES ('$quote_no','$pic_name')");

               $upl = move_uploaded_file($_FILES["pur_meet_attach"]["tmp_name"][$key], 'uploads/quote_chat_document/' . $pic_name);
            }
            
         }
       if ($sql) {
           $cnt = count($_POST['matid']);
           for ($i = 0;$i < $cnt;$i++) {
               $matid = $_POST["matid"][$i];
               $description = $_POST['description'][$i];
               $hsn_code = $_POST['hsn_code'][$i];
               $uom = $_POST['uom'][$i];
               $qty = $_POST['qty'][$i];
               $rate = $_POST['amnt'][$i];
               $gst_rate = $_POST['gst_rate'][$i];
               $amount = $_POST['amount'][$i];
               $gst_amount = $_POST['gst_amount'][$i];
               $total_amount = $_POST['total_amount'][$i];
               $prqry = mysqli_query($con, "INSERT INTO `prj_quotation_material`( `unique_id`, `matid`,`description`,`hsn_code`, `uom`, `qty`, `rate`, `gst_rate`, `amount`, `gst_amount`, `total_amount`, `status`) VALUES ('$random_id', '$matid','$description', '$hsn_code', '$uom', '$qty', '$rate', '$gst_rate', '$amount', '$gst_amount', '$total_amount', '1')");
               $prqry1 = mysqli_query($con, "INSERT INTO `prj_quote_material_vitual_table`( `unique_id`, `material_id`, `qty`, `pr_no`, `status`) VALUES ('$random_id', '$matid', '$qty', '$pr_no', '1')");
           }
           $ptrm_type = mysqli_real_escape_string($con, $_POST['ptrm_type']);
           //if ($ptrm_type == 'CORPORATE' || $ptrm_type == 'MANUFACTURING') {
               $sp_id = $_POST['sp_id'];
           /*} else {
               $sp_id = 0;
           }*/
           $maker_id = $_SESSION['ERP_SESS_ID'];
           $quotn_id = $quote_no;
           $prj_id = $_POST['prj_id'];
           $supl_name = $_POST['supl_name'];
           $dsptch_dt = convertDateFormat($_POST['dsptch_dt']);
           $warranty = $_POST['warranty'];
           $rate_apprvl = $_POST['rate_apprvl'];
           $othr_cndtn = addslashes($_POST['othr_cndtn']);
           $lc = $_POST['lc'];
            if(!$_POST['chque_amnt']==''){
               $chque_amnt = $_POST['chque_amnt'];
              } else{
                 $chque_amnt = '0.00'; 
              }           
           $chque_days = $_POST['chque_days'];
           if(!$_POST['crdt_amnt']==''){
              $crdt_amnt = $_POST['crdt_amnt'];
            } else{
              $crdt_amnt = '0.00' ;
            }
           $crdt_days = $_POST['crdt_days'];
           if(!$_POST['advnc_amt']==''){
              $advnc_amt = $_POST['advnc_amt'];
              } else{
                 $advnc_amt = '0.00'; 
              }
           if(!$_POST['intrm_amt']==''){
              $intrm_amt = $_POST['intrm_amt'];
              } else{
                 $intrm_amt = '0.00'; 
              }
              if(!$_POST['final_amt']==''){
              $final_amt = $_POST['final_amt'];
              } else{
                 $final_amt = '0.00'; 
              }
           if ($lc == 'Yes') {
               if(!$_POST['lc_amnt']==''){
                $lc_amnt = $_POST['lc_amnt'];
                } else{
                     $lc_amnt = '0.00'; 
                  }
               $lc_days = $_POST['lc_days'];
               $querytrm = "INSERT INTO `pur_po_terms`(`ptrm_type`,`maker_id`, `quotn_id`, `prj_id`,`sp_id`,`supl_name`,`currency`, `lc`, `lc_amnt`, `lc_days`, `chque_amnt`, `chque_days`,`crdt_amnt`,`crdt_days`,`advnc_amt`,`intrm_amt`,`final_amt`, `dsptch_dt`,`warranty`, `rate_apprvl`,`msg`, `othr_cndtn`,`stg1_approve`,`stg2_approve`,`recheck_flag`,`hold_flag`,`final_approve`,`po_flag`,`apprval_flag`,`remark`, `unique_id`, `created_on`, `status`) VALUES ('$ptrm_type','$maker_id', '$quotn_id', '$prj_id','$sp_id', '$supl_name','$currency_id', '$lc', '$lc_amnt', '$lc_days', '$chque_amnt', '$chque_days', '$crdt_amnt','$crdt_days','$advnc_amt','$intrm_amt','$final_amt','$dsptch_dt', '$warranty', '$rate_apprvl','$msg', '$othr_cndtn','0','0','0','0','0','0','0','', '$random_id', '$created_on', '1') ";
           } else {
               $querytrm = "INSERT INTO `pur_po_terms`(`ptrm_type`,`maker_id`, `quotn_id`, `prj_id`,`sp_id`,`supl_name`,`currency`, `lc`, `lc_amnt`, `lc_days`, `chque_amnt`, `chque_days`,`crdt_amnt`,`crdt_days`,`advnc_amt`,`intrm_amt`,`final_amt` ,`dsptch_dt`,  `warranty`, `rate_apprvl`,`msg`, `othr_cndtn`,`stg1_approve`,`stg2_approve`,`recheck_flag`,`hold_flag`,`final_approve`,`po_flag`,`apprval_flag`,`remark`, `unique_id`, `created_on`, `status`) VALUES ('$ptrm_type','$maker_id', '$quotn_id', '$prj_id','$sp_id', '$supl_name','$currency_id', '$lc','0.00','', '$chque_amnt', '$chque_days', '$crdt_amnt','$crdt_days','$advnc_amt','$intrm_amt','$final_amt','$dsptch_dt', '$warranty', '$rate_apprvl','$msg', '$othr_cndtn','0','0','0','0','0','0','0','', '$random_id', '$created_on', '1') ";
           }
           $sqltrm = mysqli_query($con, $querytrm);
           $last_id = mysqli_insert_id($con);
           //include_once('potermsnotfcn.php');
           $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_term_approval_msg`(`dtls_msg`, `po_status`, `prsn_id`,  `quote_no`, `created_on`,`act_status`, `status`,`remark`,`ip_address`) VALUES ('$msg', '0', '$maker_id', '$last_id', '$created_on','10', '1','','$ipaddress')");
       }

       if ($sql) {
           $msg = "PO Terms Submitted Successfully.";
           if(isset($_GET['pg'])=='pend_aprvl' && isset($_GET['pg'])){
              echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
          } else{
               echo '<script type="text/javascript">location.href="view_addnl_po_terms_ldgr.php?msg=' . $msg . '"</script>';
           }
       }
   }
   ?>
<?php
   if (isset($_POST['uprfqsbmt'])) // Add query
   {
       $quote_id = $_GET['q_id'];
       $supl_name = $_POST['supl_name'];
       $supl = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id` = '$supl_name' ");
       $ftchsup = mysqli_fetch_object($supl);
       $supl_address = $ftchsup->supplier_address;
       $supl_gst = $ftchsup->sup_tin_no;
       $supl_mail = $ftchsup->supplier_mail;
       $supl_contact = $ftchsup->supplier_contact;
       $bill_addrss_id = $_POST['bill_addrss_id'];
       $ship_org_id = $_POST['ship_org_id'];
       $ship_addrss_id = $_POST['ship_addrss_id'];
       $dist_id = $_POST['dist_id'];
       $address = $_POST['address'];
       $rfrnce = mysqli_real_escape_string($con, $_POST['rfrnce']);
       $currency_id = mysqli_real_escape_string($con, $_POST['currency_id']);
       $rspn_prsn_id = $_POST['rspn_prsn_id'];
       $rspnbl_cntct_no = mysqli_real_escape_string($con, $_POST['rspnbl_cntct_no']);
       $rspnbl_cntct_altrnt = mysqli_real_escape_string($con, $_POST['rspnbl_cntct_altrnt']);
       $transport_rate = mysqli_real_escape_string($con, $_POST['transport_rate']);
       $transport_gst_rate = mysqli_real_escape_string($con, $_POST['transport_gst_rate']);
       $transport_amount = mysqli_real_escape_string($con, $_POST['transport_amount']);
       $transport_gst_amount = mysqli_real_escape_string($con, $_POST['transport_gst_amount']);
       $transport_total = mysqli_real_escape_string($con, $_POST['transport_total']);
       $inspection_rate = mysqli_real_escape_string($con, $_POST['inspection_rate']);
       $inspection_gst_rate = mysqli_real_escape_string($con, $_POST['inspection_gst_rate']);
       $inspection_amount = mysqli_real_escape_string($con, $_POST['inspection_amount']);
       $inspection_gst_amount = mysqli_real_escape_string($con, $_POST['inspection_gst_amount']);
       $inspection_total = mysqli_real_escape_string($con, $_POST['inspection_total']);
       $tcs_type = mysqli_real_escape_string($con, $_POST['tcs_type']);
       $tcs_total = mysqli_real_escape_string($con, $_POST['tcs_total']);
       $tcs_rate = mysqli_real_escape_string($con, $_POST['tcs_rate']);
       $total_sum_amount = mysqli_real_escape_string($con, $_POST['total_sum_amount']);
       $total_sum_gst = mysqli_real_escape_string($con, $_POST['total_sum_gst']);
       $total_sum_all = mysqli_real_escape_string($con, $_POST['total_sum_all']);
       $lc = $_POST['lc'];
       $lc_amnt = $_POST['lc_amnt'];
       $lc_days = $_POST['lc_days'];
       $chque_amnt = $_POST['chque_amnt'];
       $chque_days = $_POST['chque_days'];
       $crdt_amnt = $_POST['crdt_amnt'];
       $crdt_days = $_POST['crdt_days'];
       $advnc_amt = $_POST['advnc_amt'];
       $intrm_amt = $_POST['intrm_amt'];
       $final_amt = $_POST['final_amt'];
       $dsptch_dt = convertDateFormat($_POST['dsptch_dt']);
       $warranty = $_POST['warranty'];
       $rate_apprvl = $_POST['rate_apprvl'];
       $msg = addslashes($_POST['msg']);
       $othr_cndtn = addslashes($_POST['othr_cndtn']);
       $maker_id = $_SESSION['ERP_SESS_ID'];
       $created_on = date('Y-m-d H:i:s');
       $ipaddress = $_SERVER['REMOTE_ADDR']; 
       $delivery_schedule = convertDateFormat($_POST['dlvr_schdl']);
       $pur_meet_no = mysqli_real_escape_string($con, $_POST['pur_meet_no']);
       $pur_meet_sl_no = mysqli_real_escape_string($con, $_POST['pur_meet_sl_no']);       
       $pur_meet_dt = convertDateFormat($_POST['pur_meet_dt']);
       $upqry = "UPDATE `prj_quotation` SET `supl_name`='$supl_name',`supl_address`='$supl_address',`supl_gst`='$supl_gst',`supl_mail`='$supl_mail',`supl_contact`='$supl_contact',`bill_addrss_id`='$bill_addrss_id',`ship_org_id`='$ship_org_id',`ship_addrss_id`='$ship_addrss_id',`dist_id`='$dist_id',`address`='$address',`rfrnce`='$rfrnce',`rspn_prsn_id`='$rspn_prsn_id',`rspnbl_cntct_no`='$rspnbl_cntct_no',`rspnbl_cntct_altrnt`='$rspnbl_cntct_altrnt',`transport_rate`='$transport_rate', `transport_gst_rate`='$transport_gst_rate', `transport_amount`='$transport_amount', `transport_gst_amount`='$transport_gst_amount', `transport_total`='$transport_total', `inspection_rate`='$inspection_rate', `inspection_gst_rate`='$inspection_gst_rate', `inspection_amount`='$inspection_amount', `inspection_gst_amount`='$inspection_gst_amount', `inspection_total`='$inspection_total', `tcs_type`='$tcs_type', `tcs_rate`='$tcs_rate', `tcs_total`='$tcs_total', `total_sum_amount`='$total_sum_amount',`total_sum_gst`='$total_sum_gst', `total_sum_all`='$total_sum_all',`warranty`='$warranty',`other_terms`='$othr_cndtn',`delivery_schedule`='$delivery_schedule',`pur_meet_no`='$pur_meet_no',`pur_meet_sl_no`='$pur_meet_sl_no',`pur_meet_dt`='$pur_meet_dt' WHERE quote_no=" . $quote_id;
       $upsql = mysqli_query($con, $upqry);
       $attach = $_FILES['pur_meet_attach']['name'];        
         
         foreach ($attach as $key => $attachment) {        

           if ($attachment) {

               $ext = pathinfo($_FILES['pur_meet_attach']['name'][$key], PATHINFO_EXTENSION);

               $pic_name = time() . rand(1000, 9999) . '.' . $ext;

               $attach_qry = mysqli_query($con, "INSERT INTO `prj_po_term_chat`(`quotn_id`,`chat_attach`) VALUES ('$quote_id','$pic_name')");

               $upl = move_uploaded_file($_FILES["pur_meet_attach"]["tmp_name"][$key], 'uploads/quote_chat_document/' . $pic_name);
            }
            
         }
       $newpp = mysqli_query($con, "SELECT `recheck_flag`, `id` FROM `pur_po_terms` WHERE `quotn_id`=" . $quote_id);
       $fets = mysqli_fetch_object($newpp);
       $req_auto_id_msg = $fets->recheck_flag;
       $last_id = $fets->id;
       $deleteqry1 = mysqli_query($con, "DELETE FROM `prj_quotation_material` WHERE `unique_id`='$_POST[unique_id]'");
       $deleteqry2 = mysqli_query($con, "DELETE FROM `prj_quote_material_vitual_table` WHERE `unique_id`='$_POST[unique_id]'");
       if ($upsql) {
           if ($lc == 'Yes') {
               $upqry2 = "UPDATE `pur_po_terms` SET `currency`='$currency_id',`supl_name`='$supl_name',`lc`='$lc',`lc_amnt`= '$lc_amnt',`lc_days`='$lc_days',`chque_amnt`='$chque_amnt', `chque_days`='$chque_days', `crdt_amnt`='$crdt_amnt',`crdt_days`='$crdt_days',`advnc_amt`='$advnc_amt',`intrm_amt`='$intrm_amt',`final_amt`='$final_amt', `dsptch_dt`='$dsptch_dt',`warranty`='$warranty',`rate_apprvl`='$rate_apprvl',`msg`='$msg',`othr_cndtn`='$othr_cndtn', `recheck_flag` = '0', `final_approve` = 0 WHERE `quotn_id`=" . $quote_id;
           } else {
               $upqry2 = "UPDATE `pur_po_terms` SET `currency`='$currency_id',`supl_name`='$supl_name',`lc`='$lc',  `chque_amnt` = '$chque_amnt', `chque_days` = '$chque_days', `crdt_amnt` = '$crdt_amnt', `crdt_days` = '$crdt_days', `advnc_amt` = '$advnc_amt', `intrm_amt` = '$intrm_amt', `final_amt` = '$final_amt',`dsptch_dt`='$dsptch_dt',`warranty`='$warranty',`rate_apprvl`='$rate_apprvl',`msg`='$msg',`othr_cndtn`='$othr_cndtn', `recheck_flag` = '0', `final_approve` = 0 WHERE `quotn_id`=" . $quote_id;
           }
           $sqltrm = mysqli_query($con, $upqry2);
           $cnt = count($_POST['matid']);
           for ($i = 0;$i < $cnt;$i++) {
               $pr_no = $_POST['pr_no'];
               $unique_id = $_POST['unique_id'];
               $matid = $_POST["matid"][$i];
               $description = $_POST['description'][$i];
               $hsn_code = $_POST['hsn_code'][$i];
               $uom = $_POST['uom'][$i];
               $qty = $_POST['qty'][$i];
               $rate = $_POST['rate'][$i];
               $gst_rate = $_POST['gst_rate'][$i];
               $amount = $_POST['amount'][$i];
               $gst_amount = $_POST['gst_amount'][$i];
               $total_amount = $_POST['total_amount'][$i];
               $prqry = mysqli_query($con, "INSERT INTO `prj_quotation_material`( `unique_id`, `matid`, `description`,`hsn_code`, `uom`, `qty`, `rate`, `gst_rate`, `amount`, `gst_amount`, `total_amount`, `status`) VALUES ('$unique_id', '$matid', '$description','$hsn_code', '$uom', '$qty', '$rate', '$gst_rate', '$amount', '$gst_amount', '$total_amount', '1')");
               $prqry1 = mysqli_query($con, "INSERT INTO `prj_quote_material_vitual_table`( `unique_id`, `material_id`, `qty`, `pr_no`, `status`) VALUES ('$unique_id', '$matid', '$qty', '$pr_no', '1')");
           }
       }
       if($req_auto_id_msg == '1'){
            $ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_term_approval_msg`(`dtls_msg`, `po_status`, `prsn_id`,  `quote_no`, `created_on`,`act_status`, `status`,`remark`,`ip_address`) VALUES ('$msg', '0', '$maker_id', '$last_id', '$created_on','12', '1','CHECKED','$ipaddress')");
        }
       if ($upsql) {
           $msg = "PO Terms Updated Successfully.";
           if(isset($_GET['pg'])=='pend_aprvl' && isset($_GET['pg'])){
                  echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
              } else{
                   echo '<script type="text/javascript">location.href="view_addnl_po_terms_ldgr.php?msg=' . $msg . '"</script>';
               }
       }
   }
   ?>
<?php
   if (isset($_GET['po_id'])) {
       $id = $_GET['po_id'];
       $result = mysqli_query($con, "SELECT x.*,y.`currency` FROM `prj_quotation` x,`pur_po_terms` y WHERE x.`status`='1' AND y.`quotn_id` = x.`quote_no` AND y.`id`='$id' ");
       $ftch = mysqli_fetch_object($result);
   }
   ?>
<title>Direct PO Terms and Conditions: Suryam Group</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<!--//Clock-->
<style type="text/css">
   select[name^="matid"]+.form-control.selectize-control {
   width: 300px;
   }
</style>
<script>
   $(document).ready(function() { 
     startclock ();
   })
   $(document).keydown(function(objEvent) {
     var target = objEvent.target || objEvent.srcElement;           
     if (objEvent.keyCode == 9 &&  target.id == "qty") {  //tab pressed
         objEvent.preventDefault(); // stops its action
     }
   })
</script>
<script>
   $(function () {
      $('#datetimepicker1').datetimepicker({format:'DD/MM/YYYY'});
      $('#datetimepicker2').datetimepicker({format:'DD/MM/YYYY'});
   });
</script>
<script>
   // Form Validation
   $(document).ready(function(){
   $("#rfqsbmt").click(function(){
   var prj_id = $("#prj_id").val();
   var org_id = $("#org_id").val();
   var supl_name = $("#supl_name").val();
   var bill_addrss_id = $("#bill_addrss_id").val();
   var ship_addrss_id = $("#ship_addrss_id").val();  
   var total_sum_amount = $("#total_sum_amount").val();
   var dsptch_dt = $("#dsptch_dt").val();  
   var warranty = $("#warranty").val();
   var rate_apprvl = $("#rate_apprvl").val();
   var othr_cndtn = $("#othr_cndtn").val();
   var dlvr_schdl = $("#dlvr_schdl").val();
   if( prj_id ==''){
   $('#prj_id').css("border","2px solid #ec1313");
   alert("Select Project Name");
   $('#prj_id').focus();
   return false;
   }
   else if( org_id ==''){
   $('#prj_id ,#bms_id').css("border","1px solid #D3D3D3");
   $('#org_id').css("border","2px solid #ec1313");
   alert("Select Organisation");
   $('#org_id').focus();
   return false;
   }
   else if( supl_name ==''){
   $('#prj_id ,#bms_id,#org_id').css("border","1px solid #D3D3D3");
   $('#supl_name').css("border","2px solid #ec1313");
   alert("Select Supplier Name");
   $('#supl_name').focus();
   return false;
   }
       else if( bill_addrss_id ==''){
   $('#prj_id ,#bms_id,#org_id,#supl_name').css("border","1px solid #D3D3D3");
   $('#bill_addrss_id').css("border","2px solid #ec1313");
   alert("Select Billing Address.");
   $('#bill_addrss_id').focus();
   return false;
   }
       else if( ship_addrss_id ==''){
   $('#prj_id ,#bms_id,#org_id,#supl_name,#bill_addrss_id').css("border","1px solid #D3D3D3");
   
   $('#ship_addrss_id').css("border","2px solid #ec1313");
   alert("Select Shipping Address");
   $('#ship_addrss_id').focus();
   return false;
   }    
       else if( total_sum_amount ==''){
   $('#prj_id ,#bms_id,#org_id,#supl_name,#bill_addrss_id,#ship_addrss_id,#pr_no').css("border","1px solid #D3D3D3");
   $('#total_sum_amount').css("border","2px solid #ec1313");
   alert("Click The Calculation Button");
   $('#total_sum_amount').focus();
   return false;
   }
                       else if( dsptch_dt ==''){
   $('#prj_id ,#bms_id,#org_id,#supl_name,#bill_addrss_id,#ship_addrss_id,#pr_no,#total_sum_amount,#pay_terms,#advnc_amt,#intrm_amt,#final_amt,#bg_amnt,#lc_days,#credit_amnt,#credit_days').css("border","1px solid #D3D3D3");
   
   $('#dsptch_dt').css("border","2px solid #ec1313");
   alert("Enter Dispatch Date");
   $('#dsptch_dt').focus();
   return false;
   }
                             else if( warranty ==''){
   $('#prj_id ,#bms_id,#org_id,#supl_name,#bill_addrss_id,#ship_addrss_id,#pr_no,#total_sum_amount,#pay_terms,#advnc_amt,#intrm_amt,#final_amt,#bg_amnt,#lc_days,#credit_amnt,#credit_days,#dsptch_dt,#days_delivery').css("border","1px solid #D3D3D3");
   $('#warranty').css("border","2px solid #ec1313");
   alert("Enter Warranty");
   $('#warranty').focus();
   return false;
   }
                             else if( rate_apprvl ==''){
   $('#prj_id ,#bms_id,#org_id,#supl_name,#bill_addrss_id,#ship_addrss_id,#pr_no,#total_sum_amount,#pay_terms,#advnc_amt,#intrm_amt,#final_amt,#bg_amnt,#lc_days,#credit_amnt,#credit_days,#dsptch_dt,#days_delivery,#warranty').css("border","1px solid #D3D3D3");
   $('#rate_apprvl').css("border","2px solid #ec1313");
   alert("Enter Rate Approval");
   $('#rate_apprvl').focus();
   return false;
   }
                               else if( othr_cndtn ==''){
   $('#prj_id ,#bms_id,#org_id,#supl_name,#bill_addrss_id,#ship_addrss_id,#pr_no,#total_sum_amount,#pay_terms,#advnc_amt,#intrm_amt,#final_amt,#bg_amnt,#lc_days,#credit_amnt,#credit_days,#dsptch_dt,#days_delivery,#warranty,#rate_apprvl').css("border","1px solid #D3D3D3");
   $('#othr_cndtn').css("border","2px solid #ec1313");
   alert("Enter Other Conditions");
   $('#othr_cndtn').focus();
   return false;
   }
                                 else if( dlvr_schdl ==''){
   $('#prj_id ,#bms_id,#org_id,#supl_name,#bill_addrss_id,#ship_addrss_id,#pr_no,#total_sum_amount,#pay_terms,#advnc_amt,#intrm_amt,#final_amt,#bg_amnt,#lc_days,#credit_amnt,#credit_days,#dsptch_dt,#days_delivery,#warranty,#rate_apprvl,#othr_cndtn').css("border","1px solid #D3D3D3");
   $('#dlvr_schdl').css("border","2px solid #ec1313");
   alert("Enter Delivery Schedule");
   $('#dlvr_schdl').focus();
   return false;
   }
   else{
   return true;
   }
   
      });
       });
</script>
<script type="text/javascript">//serach option in select box
   $(document).ready(function () {
      /*$("#rspn_prsn_id").selectize({        
          sortField: 'text',
          
      });*/
      $("#supl_name").selectize({      
          sortField: 'text',
          create: function(input){ 
            $("#supl_bind").html('');
        window.open('add_mstr_creditor.php?nm='+input+'&unique_id=<?php echo $random_id; ?>', '_blank','width=800,height=500');              
   }
      });
   });
</script> 
<script>
   $(document).ready(function(){ 
   $("#supl_name").change(function(){ 
   var supl = $(this).val();
   if(supl != ''){
   $.ajax({
   url:"check_addrs.php",
   data:{supl_id:supl},
   type: 'POST',
   success:function(response){
   var resp = $.trim(response);
   $("#supl_bind").html(resp);
   }
   })
   }
   })
   })
</script>
<script>
   $(document).ready(function(){ 
     $("#ptrm_type").change(function(){         
       var prj = $("#prj_id").val();
       var typ = $(this).val();
       if(typ == 'MANUFACTURING'){ 
        var ptm_typ = 1;
        $.ajax({

                    url:"getmvpo.php",

                    data:{ptm_typ:ptm_typ},

                    type:'POST',

                    success:function(response) {

                      //var resp = $.trim(response);
                      var resp = jQuery.parseJSON(response);

                      
                      $("#prj_id").html(resp.prjList);
          }

    });
       }else{
         $.ajax({
           url:"get_rqston_prj.php",
           data:{ptm_typ:typ},
           type:'POST',
           success:function(response) {
             var resp = $.trim(response);
             $("#prj_id").html(resp);
   //$("#pr_no").html('<option value="">------- Select --------</option>');
                                     }
                 });                            
   }
                   /*if(typ == "CORPORATE"){
                     $("#sp_div").show();
                   }else{
                     $("#sp_div").hide();
                   }*/
                   
        //$("#mtrl_dtls").html('');
       // $("#bttn").hide();                
   });
     $("#prj_id").change(function(){          
       var prj = $("#prj_id").val();
       var typ = $("#ptrm_type").val();
   
       $.ajax({
           url:"get_rqston_prj.php",
           data:{prjct_id:prj, prjct_typ:typ},
           type:'POST',
           success:function(response) {
             var resp = $.trim(response);
             $("#org_id").html(resp);  
   
             /*if(typ == "EPC") {
               var org = $("#org_id").val();
               
               //var org = $("#org_id").val();
               if(org != "") {
                 $.ajax({
                   url:"check_addrs.php",
                   data:{o_id:org},
                   type:'POST',
                   success:function(response) {
                     var resp = $.trim(response);
                     $("#bill_addrss_id").html(resp);
                     $("#bill_bind").html('');
                   }
                 });
               } 
             }*/                   
           }
                 }); 
   
       //if(typ == 'CORPORATE'){
         if(typ != "") {
                   $.ajax({
           url:"get_sb_prj.php",
           data:{p_id:prj},
           type:'POST',
           success:function(response) {
             var resp = $.trim(response);
             $("#sp_id").html(resp);
                                     }
                 });
         }
       //} 
       
        //$("#mtrl_dtls").html('');
        //$("#bttn").hide();
   
       $.ajax({
      url:"bind_req_mnl_matrl.php",
      data:{prjj_id:prj},
      type:"POST", 
      success:function(response){
       var resp = $.trim(response); 
        $("#matid").html(resp);     
         /*$("#matid").selectize({
             sortField: 'text'
         });*/
      }
   });
                                  
   
                                       });
   
     $("#matid").change(function() { 
   
       var mtrl = $("#matid").val();
         $.ajax({
           url:"get_mtrls_rr.php",
           data:{mtrlId:mtrl},
           type:'POST',
           success:function(response) {
             var resp = JSON.parse(response);                  
             $("#uom").val(resp.uom);                
             $("#hsn_code").val(resp.hsn);
           }
         });
        });
     
   
                                 });
</script>
<script>
   $(document).ready(function() {              
      $("#rspn_prsn_id").change(function() {          
       var emp = $(this).val();                 
       if(emp != "") {
         $.ajax({
           url:"getmtrlpo.php",
           data:{emp_id:emp},
           type:'POST',
           success:function(response) {
             $("#rspnbl_cntct_no").val(response);
           }
         });
   
       }
       else if(emp == ''){
          $("#rspnbl_cntct_no").val('');
       }
     });
   $("#currency_id").change(function() {   
   var currency = $("#currency_id").val();
       if(currency == 'INR'){ $(".currency").html('<i class="fa fa-rupee"></i>');}				
       else if(currency == 'USD'){ $(".currency").html('<i class="fa fa-usd"></i>');}
       else if(currency == 'EURO'){ $(".currency").html('<i class="fa fa-euro"></i>');}  
       else if(currency == 'GBP'){ $(".currency").html('<i class="fa fa-gbp"></i>');}  
       else if(currency == 'CNY'){ $(".currency").html('<i class="fa fa-cny"></i>');}                 
       else if(currency == ''){
          $(".currency").html('<i class="fa fa-rupee"></i>');
       }
   }); 
       
   });
</script>
<div id="page-wrapper">
   <section class="top-sec">
   <div class="row">
      <div class="col-lg-12">
         <h5 class="alert-success p-3 text-center">DIRECT PO TERMS AND CONDITIONS<span class="pull-right">
            <a href="view_addnl_po_terms_ldgr.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
            </span>
         </h5>
      </div>
      <!-- /.col-lg-12 -->
   </div>
   <!-- /.row -->
   <div class="row">
      <!-- Body Starts Here -->                    
      <?php
         if (isset($msg)) {
             echo "<b style=color:green;>" . $msg . "</b>";
             echo "<br><br>";
         }
         if (isset($message)) {
             echo "<b style=color:green;>" . $message . "</b>";
             echo "<br>";
         }
         ?>
      <form name="form" method="POST" class="forms-sample" enctype="multipart/form-data">
         <div class="row">
            <div class="col-lg-12">
               <div class="col-lg-4">
                  <div class="form-group">
                     <label for="ptrm_type">Type</label> 
                     <select name="ptrm_type" id="ptrm_type" class="form-control select2" required="">
                        <?php if (isset($_GET['po_id'])) {
                           echo "<option value='" . $ftch->ptrm_type . "'>" . $ftch->ptrm_type . "</option>";
                           }
                           if (!isset($_GET['po_id'])) { ?>
                        <option value="">--Select--</option>
                        <option value="CMC">CMC</option>
                        <option value="EPC">EPC</option>
                        <option value="ASSETS">ASSETS</option>
                        <option value="RESCO CMC">RESCO CMC</option>
                        <option value="CORPORATE">CORPORATE</option>
                        <option value="MANUFACTURING">MANUFACTURING</option>
                        <?php
                           } ?>
                     </select>
                  </div>
               </div>
               <div class="col-lg-4">
                  <div class="form-group">
                     <label for="">Project Name</label>          
                     <select name="prj_id" id="prj_id" class="form-control select2">
                        <?php if (isset($_GET['po_id'])) {
                           $prjqry = mysqli_query($con, "SELECT `pname` FROM `prj_project` WHERE `status`='1' AND `id`=" . $ftch->prj_id);
                           $prjfch = mysqli_fetch_object($prjqry);
                           echo "<option value='" . $ftch->prj_id . "'>" . $prjfch->pname . "</option>";
                           }
                           if (!isset($_GET['po_id'])) { ?>
                        <option value="">Select Project</option>
                        <?php
                           } ?>
                     </select>
                  </div>
               </div>
               <?php
                  if (isset($_GET['po_id'])) {
                      if ($ftch->sp_id != 0) {
                  ?>
               <script>
                  $(document).ready(function(){
                  
                   $("#sp_div").show();
                  })
               </script>
               <?php
                  }
                  } ?>
               <div class="col-lg-4" id="sp_div">
                  <div class="form-group">
                     <label for="">Sub Project Name</label>          
                     <select name="sp_id" id="sp_id" class="form-control select2">
                        <?php if (isset($_GET['po_id'])) {
                           $sp_qry = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE `id`=" . $ftch->sp_id);
                           $sp_ft = mysqli_fetch_object($sp_qry);
                           echo "<option value='" . $ftch->sp_id . "'>" . $sp_ft->spname . "</option>";
                           }
                           if (!isset($_GET['po_id'])) { ?>
                        <option value="">----Select----</option>
                        <?php
                           } ?>     
                     </select>
                  </div>
               </div>
               <div class="col-lg-4">
                  <div class="form-group">
                     <label for="">Organisation</label>
                     <select name="org_id" id="org_id" class="form-control select2">
                        <?php if (isset($_GET['po_id'])) {
                           $orgqry = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `status`='1' AND `id`=" . $ftch->org_id);
                           $orgfch = mysqli_fetch_object($orgqry);
                           echo "<option value='" . $ftch->org_id . "'>" . $orgfch->organisation . "</option>";
                           }
                           if (!isset($_GET['po_id'])) { ?>
                        <option value="">Select Organisation</option>
                        <?php $orgn = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status` = '1' AND `id` NOT IN('0','3') ");
                           while ($roworg = mysqli_fetch_object($orgn)) {
                               echo "<option value='" . $roworg->id . "'>" . $roworg->organisation . "</option>";
                           }
                           } ?>
                     </select>
                  </div>
               </div>
            </div>
            <div class="col-lg-12">
               <div class="col-lg-4">
                  <div class="form-group">
                     <label for="supl_name">Supplier Name</label>                  
                     <select name="supl_name" id="supl_name" class="form-control">
                        <?php if (isset($_GET['po_id'])) {
                           $orgqry = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `sup_status`='1' AND `id`=" . $ftch->supl_name);
                           $orgfch = mysqli_fetch_object($orgqry);
                           echo "<option value='" . $ftch->supl_name . "'>" . $orgfch->supplier_name . "</option>";
                           } ?>
                        <option value="">--Select--</option>
                        <?php
                           $spl = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `sup_status`='1'");
                           while ($ftspl = mysqli_fetch_object($spl)) {
                               echo "<option value='" . $ftspl->id . "'>" . $ftspl->supplier_name . "</option>";
                           } ?>
                     </select>
                     <p id="supl_bind" style="font-size:15px; ;"></p>
                  </div>
               </div>
               <div class="col-lg-4">
                  <div class="form-group">
                     <label for="bill_addrss_id">Billing Address</label> 
                     <select name="bill_addrss_id" id="bill_addrss_id" class="form-control select2">
                        <?php if (isset($_GET['po_id'])) {
                           $orgqry = mysqli_query($con, "SELECT y.`sname` FROM `pur_address` x,`prj_state` y WHERE x.`sid`=y.`id` AND x.`id`=" . $ftch->bill_addrss_id);
                           $orgfch = mysqli_fetch_object($orgqry);
                           echo "<option value='" . $ftch->bill_addrss_id . "'>" . $orgfch->sname . "</option>";
                           }
                           if (!isset($_GET['po_id'])) { ?>
                        <option value="">--Select--</option>
                        <?php
                           } ?>
                     </select>
                  </div>
               </div>
               <div class="col-lg-4">
                  <div class="form-group">
                     <label for="rfrnce">Reference</label>
                     <textarea name="rfrnce" id="rfrnce" placeholder="Reference" autocomplete="off" class="form-control"><?php if (isset($_GET['po_id'])) {
                        echo $ftch->rfrnce;
                        } ?></textarea>
                  </div>
               </div>
            </div>
            <div class="col-lg-12" id="bill_bind">
            </div>
            <div class="col-lg-12">
               <div class="col-lg-4">
                  <div class="form-group">
                     <label for="">Shipping Organisation</label> 
                     <select name="ship_org_id" id="ship_org_id" class="form-control select2" required>
                        <?php if (isset($_GET['po_id'])) {
                           $orgqry = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `status`='1' AND `id`=" . $ftch->ship_org_id);
                           $orgfch = mysqli_fetch_object($orgqry);
                           echo "<option value='" . $ftch->ship_org_id . "'>" . $orgfch->organisation . "</option>";
                           } ?>
                        <option value="">Select Organisation</option>
                        <?php $orgn = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status` = '1' AND `id` NOT IN('3') ");
                           while ($roworg = mysqli_fetch_object($orgn)) {
                               echo "<option value='" . $roworg->id . "'>" . $roworg->organisation . "</option>";
                           } ?>
                     </select>
                  </div>
               </div>
               <div class="col-lg-2">
                  <div class="form-group">
                     <label for="ship_addrss_id">Shipping Address</label>          
                     <select name="ship_addrss_id" id="ship_addrss_id" class="form-control select2">
                        <?php if (isset($_GET['po_id'])) {
                           $orgqry = mysqli_query($con, "SELECT y.* FROM `prj_state` y WHERE  y.`id`=" . $ftch->ship_addrss_id);
                           $orgfch = mysqli_fetch_object($orgqry);
                           echo "<option value='" . $ftch->ship_addrss_id . "'>" . $orgfch->sname . "</option>";
                           }
                           if (!isset($_GET['po_id'])) { ?> 
                        <option value="">--Select--</option>
                        <?php
                           } ?>
                     </select>
                  </div>
               </div>
               <div class="col-lg-2">
                  <div class="form-group">
                     <label for="dist_id">District</label>          
                     <select name="dist_id" id="dist_id" class="form-control select2" required>
                        <?php if (isset($_GET['po_id'])) {
                           $dstqry = mysqli_query($con, "SELECT y.* FROM `prj_district` y WHERE  y.`id`=" . $ftch->dist_id);
                           $dstfch = mysqli_fetch_object($dstqry);
                           echo "<option value='" . $ftch->dist_id . "'>" . $dstfch->distname . "</option>";
                           }
                           if (!isset($_GET['po_id'])) { ?>
                        <option value="">--Select--</option>
                        <?php
                           } ?>
                     </select>
                  </div>
               </div>
               <div class="col-lg-4">
                  <div class="form-group">
                     <label for="address">Address</label>          
                     <select name="address" id="address" class="form-control select2" required>
                        <?php if (isset($_GET['po_id'])) {
                           $adsqry = mysqli_query($con, "SELECT y.* FROM `pur_address` y WHERE  y.`id`=" . $ftch->address);
                           $adsfch = mysqli_fetch_object($adsqry);
                           echo "<option value='" . $ftch->address . "'>" . $adsfch->addrs_1 . "</option>";
                           }
                           if (!isset($_GET['po_id'])) { ?>
                        <option value="">--Select--</option>
                        <?php
                           } ?>
                     </select>
                  </div>
               </div>
            </div>
            <div class="col-lg-12" id="ship_bind">
            </div>
            <div class="col-lg-12">
               <div class="col-lg-4">
                  <div class="form-group">
                     <label for="">Responsible Person</label>
                     <select name="rspn_prsn_id" id="rspn_prsn_id" class="form-control select2" required>
                        <?php if (isset($_GET['po_id'])) {
                           $snqry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`=" . $ftch->rspn_prsn_id);
                           $ftprsn_id = mysqli_fetch_object($snqry);
                           echo "<option value='" . $ftch->rspn_prsn_id . "'>" . $ftprsn_id->fullname . "</option>";
                           } ?>
                        <option value="">--Select--</option>
                        <?php
                           $prsnqry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1'");
                           while ($ftprsn = mysqli_fetch_object($prsnqry)) {
                               echo "<option value='" . $ftprsn->id . "'>" . $ftprsn->fullname . "</option>";
                           }
                           ?>
                     </select>
                  </div>
               </div>
               <div class="col-lg-4">
                  <div class="form-group">
                     <label for="rspnbl_cntct_no">Contact No.</label>
                     <input type="text" name="rspnbl_cntct_no" id="rspnbl_cntct_no" placeholder="Contact No." autocomplete="off" class="form-control" value="<?php if (isset($_GET['po_id'])) {
                        echo $ftch->rspnbl_cntct_no;
                        } ?>" readonly>
                  </div>
               </div>
               <div class="col-lg-4">
                  <div class="form-group">
                     <label for="rspnbl_cntct_altrnt">Alternate Contact No.</label>
                     <input type="text" name="rspnbl_cntct_altrnt" id="rspnbl_cntct_altrnt" placeholder="Alternate Contact No." autocomplete="off" class="form-control" value="<?php if (isset($_GET['po_id'])) {
                        echo $ftch->rspnbl_cntct_altrnt;
                        } ?>" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" />
                  </div>
               </div>
            </div>
            <?php
            if (isset($_GET['po_id'])) {
                $term_id = $_GET['po_id'];
                $termq = mysqli_query($con, "SELECT * FROM `pur_po_terms` WHERE `id` = $term_id");
                $ftch_term = mysqli_fetch_object($termq);
            }
            ?>
            <div class="col-lg-12">
               <div class="col-lg-4">
                  <div class="form-group">
                     <label for="">Currency</label>
                     <select name="currency_id" id="currency_id" class="form-control select2" required>
                        <?php if (isset($_GET['po_id'])) {
                           } ?>
                        <option value="">--Select--</option>
                        <option value="INR" <?php if ($ftch->currency == "INR") {
                           echo "selected";
                           } ?>>Indian Rupee (INR)</option>
                        <option value="USD" <?php if ($ftch->currency == "USD") {
                           echo "selected";
                           } ?>>US Dollar (USD)</option>
                        <option value="EURO" <?php if ($ftch->currency == "EURO") {
                           echo "selected";
                           } ?>>Euro (Euro)</option>
                        <option value="GBP" <?php if ($ftch->currency == "GBP") {
                           echo "selected";
                           } ?>>British Pound (GBP)</option>
                        <option value="CNY" <?php if ($ftch->currency == "CNY") {
                           echo "selected";
                           } ?>>Chinese Yuan Renminbi (CNY)</option>
                     </select>
                  </div>
               </div>
            </div>
            </div>
            <?php
               if (isset($_GET['po_id'])) {
                   $sql_fetchm = mysqli_query($con, "SELECT x.*,y.`material_name` FROM `prj_quotation_material` x,`prj_material` y WHERE x.`matid` =y.`id`  AND x.`unique_id`=" . $ftch->unique_id . "");
                   $sql_fetchm1 = mysqli_query($con, "SELECT `pr_no` FROM `prj_quote_material_vitual_table` WHERE  `unique_id`=" . $ftch->unique_id . "");
                   $show1 = mysqli_fetch_object($sql_fetchm1);
                   $j = 1;
               ?>
              
               <div class="table-responsive">
            <table class="table table-bordered table-hover" style="border: 2px solid grey;" id="nw_tbl">
               <tr>
                  <th>Materials</th>
                  <th>Description</th>
                  <th>HSN</th>
                  <th>UOM</th>
                  <th>Quantity</th>
                  <th>Rate</th>
                  <th>GST</th>
                  <th>Amount</th>
                  <th>GST Amount</th>
                  <th>Total Amount</th>
                  <th><button type="button" class="btn btn-primary btn-xs" id="add_mtrl"><strong>+</strong></button></th>
               </tr>
               <?php
                  while ($show = mysqli_fetch_object($sql_fetchm)) {
                  ?>
               <tr>
                  <td>
                     <input type="hidden" class="form-control" id="pr_no" name="pr_no" value="<?php echo $show1->pr_no; ?>" >
                     <input type="hidden" class="form-control" id="unique_id" name="unique_id" value="<?php echo $ftch->unique_id; ?>" > 
                     <input type="hidden" class="form-control" id="matid" name="matid[]" value="<?php echo $show->matid; ?>" > <?php echo $show->material_name; ?>
                  </td>
                  <td>
                     <input type="text" name="description[]" id="description" class="form-control" value="<?php echo $show->description; ?>">      
                  </td>
                  <td>
                     <input type="text" name="hsn_code[]" id="hsn_code" class="form-control" value="<?php echo $show->hsn_code; ?>" readonly>      
                  </td>
                  <td>
                     <input type="text" name="uom[]" id="uom" class="form-control" value="<?php echo $show->uom; ?>" readonly>      
                  </td>
                  <td>
                     <input type="text" name="qty[]" id="qty" class="form-control" onkeyup="getValues()" value="<?php echo $show->qty; ?>">      
                  </td>
                  <td>
                     <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="text" name="rate[]" id="rate" placeholder="Amount" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control amnt" value="<?php echo $show->rate; ?>" onkeyup="return getValues();"></div>
                  </td>
                  <td>
                     <select name="gst_rate[]" id="gst_rate" class="form-control" onchange="return getValues();" style="width: 75px;" required>
                        <?php echo "<option value='" . $show->gst_rate . "'>" . $show->gst_rate . "</option>"; ?>          
                        <option value="0">0</option>
                        <option value="5">5</option>
                        <option value="12">12</option>
                        <option value="18">18</option>
                        <option value="28">28</option>
                     </select>
                  </td>
                  <td>
                     <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="amount[]" id="amount" class="form-control" placeholder="Enter Amount" onkeyup="return getValues()" readonly value="<?php echo $show->amount; ?>" readonly>
                     </div>
                  </td>
                  <td>
                     <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="number" name="gst_amount[]" id="gst_amount" class="form-control" placeholder="Enter GST Amount" onkeyup="return getValues()" readonly value="<?php echo $show->gst_amount; ?>" readonly>
                     </div>
                  </td>
                  <td>
                     <input type="text" name="total_amount[]" id="total_amount" class="form-control" placeholder="Enter Total Amount" readonly onkeyup="getValues()" value="<?php echo $show->total_amount; ?>" readonly>
                  </td>
                  <td> <button type="button" class="btn btn-danger btn-xs" id="rmv"><strong>X</strong></button></td>
               </tr>
               <script> 
                  function getValues() {
                  
                          var qty = 0;
                          var rate = 0;
                          var gst_percent=0;
                  var total_price=0;
                  var total_gst_price=0;
                  var total_sum_amount=0;
                  var inputs = document.getElementsByName('total_amount[]');
                  var inputs1 = document.getElementsByName('gst_amount[]');
                  var inputs2 = document.getElementsByName('amount[]');			
                          var obj = document.getElementsByTagName("*");
                          
                          for(var i=0; i<obj.length; i++) {
                            if(obj[i].id == "qty"){ 
                              var qty = obj[i].value;
                            }
                  
                            if(obj[i].id == "rate"){
                              var rate = obj[i].value;
                            }
                  
                            if(obj[i].id == "gst_rate"){
                              var gst_percent= obj[i].value;
                            }
                            if(obj[i].id == "amount") {
                              if(qty > 0 && rate > 0){
                                obj[i].value = (qty*rate).toFixed(2);
                              }
                              else{
                                obj[i].value = 0;
                              }
                            }
                            if(obj[i].id == "gst_amount") {
                              if(qty > 0 && rate > 0){
                                obj[i].value = ((qty*rate*gst_percent)/100).toFixed(2);
                              }
                              else{
                                obj[i].value = 0;
                              }
                            }
                            if(obj[i].id == "total_amount") {
                              if(qty > 0 && rate > 0){
                                obj[i].value = ((qty*rate)+((qty*rate)*gst_percent/100)).toFixed(2);
                              }
                              else{
                                obj[i].value = 0;
                              }
                            }			  
                          }			
                  for(var j=0; j<inputs.length; j++) {
                  var ip = inputs[j];			
                  total_price += parseFloat(ip.value);
                  }			
                  for(var k=0; k<inputs.length; k++) {
                  var ip1 = inputs1[k];			
                  total_gst_price += parseFloat(ip1.value);
                  }
                  for(var l=0; l<inputs.length; l++) {
                  var ip2 = inputs2[l];			
                  total_sum_amount += parseFloat(ip2.value);
                  }
                  jQuery("#total_price").val(total_price);
                  var tcs_price = parseFloat(jQuery("#tcs_rate").val());				
                  var transport_total =  parseFloat(jQuery("#transport_total").val());
                  var inspection_total =  parseFloat(jQuery("#inspection_total").val());
                  var transport_gst_amount = parseFloat(jQuery("#transport_gst_amount").val());
                  var inspection_gst_amount = parseFloat(jQuery("#inspection_gst_amount").val());
                  var inspection_amount = parseFloat(jQuery("#inspection_amount").val());
                  var transport_amount = parseFloat(jQuery("#transport_amount").val());
                  var tcs_total = ((total_price*tcs_price)/100).toFixed(2);
                  jQuery("#tcs_total").val(tcs_total);
                  var tcs_total = parseFloat(jQuery("#tcs_total").val());
                              var total_sum_gst = (total_gst_price+transport_gst_amount+inspection_gst_amount).toFixed(2);				
                  jQuery("#total_sum_gst").val(total_sum_gst);		
                  var total_sum_price = (total_sum_amount+transport_amount+inspection_amount).toFixed(2);
                  jQuery("#total_sum_amount").val(total_sum_price);
                  var total_sum_all = (total_price+tcs_total+inspection_amount).toFixed(2); 				
                  jQuery("#total_sum_all").val(total_sum_all);	
                  
                      //LC 
                      var lc = $('#lc').val();
                                    var po_amnt = $("#total_sum_all").val();
                                    if(lc == 'Yes'){
                                      $("#lc_amnt_vw").show();
                                      $("#lc_days_vw").show();
                                      $("#lc_amnt").val(po_amnt);
                                        $("#nw_no_vw").show();
                                        $('#chque_amnt').attr('readonly', true);
                                      $('#chque_days').attr('readonly', true);
                                      $('#crdt_amnt').attr('readonly', true);
                                      $('#crdt_days').attr('readonly', true);
                                       $('#advnc_amt').attr('readonly', true);
                                       $('#final_amt').attr('readonly', true);
                                         $('#intrm_amt').attr('readonly', true);
                  $("#chque_amnt").val('');
                  $('#chque_days').val('');
                                         $("#crdt_amnt").val('');
                      $("#crdt_days").val(''); 
                      $("#advnc_amt").val('');
                        $("#intrm_amt").val('');
                        $("#final_amt").val('');
                                    }
                                    
                                    else if(lc == 'No'){
                                       $("#nw_no_vw").show(); 
                                      $("#chque_amnt").val(po_amnt);
                                       $("#chque_days").val('');
                     $("#crdt_amnt").val('');
                      $("#crdt_days").val(''); 
                      $("#advnc_amt").val('');
                        $("#intrm_amt").val('');
                        $("#final_amt").val('');
                                         $("#lc_amnt_vw").hide();
                                      $("#lc_days_vw").hide();
                                      $("#lc_amnt").val('');
                                      $('#chque_amnt').removeAttr('readonly',);
                                      $('#chque_days').removeAttr('readonly');
                                      $('#crdt_amnt').attr('readonly', true);
                                      $('#crdt_days').attr('readonly', true);
                                       $('#advnc_amt').attr('readonly', true);
                                       $('#final_amt').attr('readonly', true);
                                         $('#intrm_amt').attr('readonly', true);
                                    }
                                  	
                        }
                      
               </script>
               <?php $j++;
                  } ?>  
            </table>
            </div>
            <?php
               } else {
               ?>
               <div class=" table-responsive">
            <table class="table table-bordered table-hover" style="border: 2px solid grey;" id="nw_tbl">
               <thead>
                  <tr>
                     <th>Materials</th>
                     <th>Description</th>
                     <th>HSN</th>
                     <th>UOM</th>
                     <th>Quantity</th>
                     <th>Rate</th>
                     <th>GST</th>
                     <th>Amount</th>
                     <th>GST Amount</th>
                     <th>Total Amount</th>
                     <th></th>
                  </tr>
               </thead>
               <tbody>
                  <tr>
                     <td>
                        <select id="matid" name="matid[]" class="form-control select2">
                           <option value="">--Select--</option>
                        </select>
                     </td>
                     <td> <input type="text" name="description[]" id="description" class="form-control" value="" ></td>
                     <td> <input type="text" name="hsn_code[]" id="hsn_code" class="form-control" value="" readonly></td>
                     <td><input type="text" name="uom[]" id="uom" class="form-control" value="" readonly></td>
                     <td> <input type="text" name="qty[]" id="qty" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control" onkeyup="return getValues();" ></td>
                     <td>
                        <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="text" name="amnt[]" id="amnt" placeholder="Amount" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control amnt" value="" onkeyup="return getValues();"></div>
                     </td>
                     <td >
                        <select name="gst_rate[]" id="gst_rate" class="form-control" onchange="return getValues();" style="width: 75px;" required>
                           <option value="">--Select--</option>
                           <option value="0">0</option>
                           <option value="5">5</option>
                           <option value="12">12</option>
                           <option value="18">18</option>
                           <option value="28">28</option>
                        </select>
                     </td>
                     <td>
                        <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="number" name="amount[]" id="amount" class="form-control" placeholder="Enter Amount" onkeyup="return getValues()" readonly value="0"></div>
                     </td>
                     <td>
                        <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="number" name="gst_amount[]" id="gst_amount" class="form-control" placeholder="Enter GST Amount" readonly value="0"></div>
                     </td>
                     <td>
                        <div class="input-group">
                           <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                           <input type="text" name="total_amount[]" id="total_amount" class="form-control" placeholder="Enter Total Amount" readonly value="0">
                        </div>
                     </td>
                     <td>  <button type="button" class="btn btn-primary btn-xs" id="add_mtrl"><strong>+</strong></button></td>
                  </tr>
               </tbody>
            </table>
            </div>
            <script> 
               function getValues() { 
                           var qty = 0;
                           var rate = 0;
                           var gst_percent=0;
                     var total_price=0;
                     var total_gst_price=0;
                     var total_sum_amount=0;
                     var inputs = document.getElementsByName('total_amount[]');
                     var inputs1 = document.getElementsByName('gst_amount[]');
                     var inputs2 = document.getElementsByName('amount[]');     
                           var obj = document.getElementsByTagName("*");
                           
                           for(var i=0; i<obj.length; i++) {
                             if(obj[i].id == "qty"){ 
                               var qty = obj[i].value;
                             }
               
                             if(obj[i].id == "amnt"){
                               var rate = obj[i].value;
                             }
               
                             if(obj[i].id == "gst_rate"){
                               var gst_percent= obj[i].value;
                             }
                             if(obj[i].id == "amount") {
                               if(qty > 0 && rate > 0){
                                 obj[i].value = (qty*rate).toFixed(2);
                               }
                               else{
                                 obj[i].value = 0;
                               }
                             }
               
                             if(obj[i].id == "gst_amount") {
                               if(qty > 0 && rate > 0){
                                 obj[i].value = ((qty*rate*gst_percent)/100).toFixed(2);
                               }
                               else{
                                 obj[i].value = 0;
                               }
                             }
               
                             if(obj[i].id == "total_amount") {
                               if(qty > 0 && rate > 0){
                                 obj[i].value = ((qty*rate)+((qty*rate)*gst_percent/100)).toFixed(2);
                               }
                               else{
                                 obj[i].value = 0;
                               }
                             }
                       
                           }
                     
                     for(var j=0; j<inputs.length; j++) {
                     var ip = inputs[j];      
                       total_price += parseFloat(ip.value);
                     }
                     
                     for(var k=0; k<inputs.length; k++) {
                     var ip1 = inputs1[k];      
                       total_gst_price += parseFloat(ip1.value);
                     }
                     for(var l=0; l<inputs.length; l++) {
                     var ip2 = inputs2[l];      
                       total_sum_amount += parseFloat(ip2.value);
                     }
                       jQuery("#total_price").val(total_price);
                       var tcs_price = parseFloat(jQuery("#tcs_rate").val());            
                       var transport_total =  parseFloat(jQuery("#transport_total").val());
                       var inspection_total =  parseFloat(jQuery("#inspection_total").val());
                       var transport_gst_amount = parseFloat(jQuery("#transport_gst_amount").val());
                       var inspection_gst_amount = parseFloat(jQuery("#inspection_gst_amount").val());
                       var inspection_amount = parseFloat(jQuery("#inspection_amount").val());
                       var transport_amount = parseFloat(jQuery("#transport_amount").val());
                       var tcs_total = ((total_price*tcs_price)/100).toFixed(2);
                       jQuery("#tcs_total").val(tcs_total);
                       var tcs_total = parseFloat(jQuery("#tcs_total").val());
                               var total_sum_gst = (total_gst_price+transport_gst_amount+inspection_gst_amount).toFixed(2);        
                       jQuery("#total_sum_gst").val(total_sum_gst);    
                       var total_sum_price = (total_sum_amount+transport_amount+inspection_amount).toFixed(2);
                       jQuery("#total_sum_amount").val(total_sum_price);
                       var total_sum_all = (total_price+tcs_total+inspection_amount).toFixed(2);         
                       jQuery("#total_sum_all").val(total_sum_all);        
                         }
                       
            </script><?php
               } ?>
            <?php
               if (isset($_GET['po_id'])) {
                   $term_id = $_GET['po_id'];
                   $termq = mysqli_query($con, "SELECT * FROM `pur_po_terms` WHERE `id` = $term_id");
                   $ftch_term = mysqli_fetch_object($termq);
               }
               ?> 
            <input type="hidden" name="total_price" id="total_price" value="">
            <div class="row" style="margin-top: 20px;">
               <div class="col-lg-12">
                  <div class="col-lg-2">
                     <h5><b>TCS</b></h5>
                  </div>
                  <div class="col-lg-2">
                     <div id="displayform" class="input-group">
                        <select name="tcs_type" id="tcs_type" class="form-control">
                           <?php if (isset($_GET['po_id'])) {
                              $cnyqry = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `id`=" . $ftch->tcs_type);
                              $ftprsn_id = mysqli_fetch_object($cnyqry);
                              echo "<option value='" . $ftch->rspn_prsn_id . "'>" . $ftprsn_id->subtypenm . "</option>";
                              } ?>
                           <?php $result = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1' ORDER BY `created_on` DESC"); ?>
                           <option value="">--Select--</option>
                           <?php while ($fetch = mysqli_fetch_object($result)) {
                              ?>
                           <option value="<?php echo $fetch->id; ?>" ><?php echo $fetch->subtypenm; ?></option>
                           <?php
                              } ?> 
                        </select>
                     </div>
                  </div>
                  <div class="col-lg-2">
                     <div id="displayform" class="input-group">
                        <input type="text" name="tcs_rate" id="tcs_rate" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control"  value="<?php if (isset($_GET['po_id'])) {
                           echo $ftch->tcs_rate;
                           } else {
                           echo 0;
                           } ?>">
                        <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                     </div>
                  </div>
                  <div class="col-lg-2">
                  </div>
                  <div class="col-lg-2">
                  </div>
                  <div class="col-lg-2">
                     <div id="displayform" class="input-group">
                        <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="tcs_total" value="<?php if (isset($_GET['po_id'])) {
                           echo $ftch->tcs_total;
                           } ?>" id="tcs_total" class="form-control" placeholder="Enter Total Amount" readonly>
                     </div>
                  </div>
               </div>
            </div>
            <div class="row" style="margin-top: 20px;">
               <div class="col-lg-12">
                  <div class="col-lg-2">
                     <h5><b>Transportation</b></h5>
                  </div>
                  <div class="col-lg-2">
                     <div id="displayform" class="input-group">
                        <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="transport_rate" id="transport_rate" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control" autocomplete="off" placeholder="Enter Rate" value="<?php if (isset($_GET['po_id'])) {
                           echo $ftch->transport_rate;
                           } else {
                           echo 0;
                           } ?>">
                     </div>
                  </div>
                  <div class="col-lg-2">
                     <div id="displayform" class="input-group">
                        <input type="text" name="transport_gst_rate" value="<?php if (isset($_GET['po_id'])) {
                           echo $ftch->transport_gst_rate;
                           } ?>" id="transport_gst_rate" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control" placeholder="Enter GST Rate">
                        <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                     </div>
                  </div>
                  <div class="col-lg-2">
                     <div id="displayform" class="input-group">
                        <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="transport_amount" value="<?php if (isset($_GET['po_id'])) {
                           echo $ftch->transport_amount;
                           } else {
                           echo 0;
                           } ?>" id="transport_amount" autocomplete="off" class="form-control" placeholder="Enter Amount" readonly>
                     </div>
                  </div>
                  <div class="col-lg-2">
                     <div id="displayform" class="input-group">
                        <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="transport_gst_amount" value="<?php if (isset($_GET['po_id'])) {
                           echo $ftch->transport_gst_amount;
                           } else {
                           echo 0;
                           } ?>" id="transport_gst_amount" class="form-control" placeholder="Enter GST Amount" readonly>
                     </div>
                  </div>
                  <div class="col-lg-2">
                     <div id="displayform" class="input-group">
                        <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="transport_total" value="<?php if (isset($_GET['po_id'])) {
                           echo $ftch->transport_total;
                           } else {
                           echo 0;
                           } ?>" id="transport_total" class="form-control" placeholder="Enter Total Amount" readonly>
                     </div>
                  </div>
               </div>
            </div>
            <div class="row" style="margin-top: 20px;">
               <div class="col-lg-12">
                  <div class="col-lg-2">
                     <h5><b>Inspection</b></h5>
                  </div>
                  <div class="col-lg-2">
                     <div id="displayform" class="input-group">
                        <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="inspection_rate" id="inspection_rate" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"  class="form-control" autocomplete="off" placeholder="Enter Rate" value="<?php if (isset($_GET['po_id'])) {
                           echo $ftch->inspection_rate;
                           } else {
                           echo 0;
                           } ?>">
                     </div>
                  </div>
                  <div class="col-lg-2">
                     <div id="displayform" class="input-group">
                        <input type="text" name="inspection_gst_rate" value="<?php if (isset($_GET['po_id'])) {
                           echo $ftch->inspection_gst_rate;
                           } ?>" id="inspection_gst_rate" autocomplete="off" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" placeholder="Enter GST Rate">
                        <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                     </div>
                  </div>
                  <div class="col-lg-2">
                     <div id="displayform" class="input-group">
                        <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="inspection_amount" value="<?php if (isset($_GET['po_id'])) {
                           echo $ftch->inspection_amount;
                           } else {
                           echo 0;
                           } ?>" id="inspection_amount" class="form-control" placeholder="Enter Amount" readonly>
                     </div>
                  </div>
                  <div class="col-lg-2">
                     <div id="displayform" class="input-group">
                        <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="inspection_gst_amount" value="<?php if (isset($_GET['po_id'])) {
                           echo $ftch->inspection_gst_amount;
                           } else {
                           echo 0;
                           } ?>" id="inspection_gst_amount" class="form-control" placeholder="Enter GST Amount" readonly>
                     </div>
                  </div>
                  <div class="col-lg-2">
                     <div id="displayform" class="input-group">
                        <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="inspection_total" value="<?php if (isset($_GET['po_id'])) {
                           echo $ftch->inspection_total;
                           } else {
                           echo 0;
                           } ?>" id="inspection_total" class="form-control" placeholder="Enter Total Amount" readonly>
                     </div>
                  </div>
               </div>
            </div>
            <div class="row" style="margin-top: 20px;">
               <div class="col-lg-12">
                  <div class="col-lg-6">
                  </div>
                  <div class="col-lg-2">
                     <div class="form-group">
                        <div class="input-group">
                           <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                           <input type="text" name="total_sum_amount" id="total_sum_amount" class="form-control" value="<?php if (isset($_GET['po_id'])) {
                              echo $ftch->total_sum_amount;
                              } ?>" readonly>
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-2">
                     <div class="form-group">
                        <div class="input-group">
                           <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                           <input type="text" name="total_sum_gst" id="total_sum_gst" value="<?php if (isset($_GET['po_id'])) {
                              echo $ftch->total_sum_gst;
                              } ?>" class="form-control" readonly>
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-2">
                     <div class="form-group">
                        <div class="input-group">
                           <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                           <input type="text" name="total_sum_all" id="total_sum_all" value="<?php if (isset($_GET['po_id'])) {
                              echo $ftch->total_sum_all;
                              } ?>" class="form-control" readonly>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <script>
               $(document).ready(function() { 
                 $("#transport_rate").keyup(function() { 
                   $b = $("#transport_rate").val();
                  /* if($b==''){
               $tnsamt = 0;
               }else{
                 $tnsamt = parseFloat($b).toFixed(2);
               }*/
               
               $gst = $("#transport_gst_rate").val();
                   $new = (($b*$gst)/100).toFixed(2);
                   $("#transport_gst_amount").val($new);
                   $("#transport_rate").val($b);
                 });
                 $("#transport_gst_rate").keyup(function() {
                   $amount = $("#transport_amount").val();
                   $gst = $("#transport_gst_rate").val();
                   $new = (($amount*$gst)/100).toFixed(2);
                   $("#transport_gst_amount").val($new);
                 });
                 $("#transport_gst_rate,#transport_rate").keyup(function() {
                   $gsa = parseFloat($("#transport_gst_amount").val());
                   $amounts = parseFloat($("#transport_amount").val());
                   $mix = ($amounts+$gsa).toFixed(2);
                   $("#transport_total").val($mix); 
                 });
               });
            </script>
            <script>
               $(document).ready(function() {
                 $("#inspection_rate").keyup(function() {
                   $b = $("#inspection_rate").val();
                  /* if($b==''){
               $insamt = 0;
               }else{
                   $insamt = parseFloat($b).toFixed(2);
               }*/
               
               $gst = $("#inspection_gst_rate").val();
                   $new = (($b*$gst)/100).toFixed(2);
                   $("#inspection_gst_amount").val($new);
                   $("#inspection_rate").val($b);
                 });
               
                 $("#inspection_gst_rate").keyup(function() {
                   $amount = $("#inspection_amount").val();
                   $gst = $("#inspection_gst_rate").val();
                   $new = (($amount*$gst)/100).toFixed(2);
                   $("#inspection_gst_amount").val($new);
                 });
               
                 $("#inspection_gst_rate,#inspection_rate").keyup(function() {
                   $gsa = parseFloat($("#inspection_gst_amount").val());
                   $amounts = parseFloat($("#inspection_amount").val());
                   $mix = ($amounts+$gsa).toFixed(2);
                   $("#inspection_total").val($mix); 
                 });
               });
            </script> 
            <script>
               $(document).ready(function() { 
               $("#tcs_rate").keyup(function() {
               $amount = $("#total_price").val();
               $gst = $("#tcs_rate").val();
               if($gst == ''){
               $new = 0;
               $gst=0;
               $("#tcs_rate").val($new);
               }else{
               $new = (($amount*$gst)/100).toFixed(2); 
               }   
               $("#tcs_total").val($new);
               });
               });
            </script>
            <script>
               $(document).ready(function() {
               $("#rate,#gst_rate,#transport_rate,#transport_gst_rate,#inspection_rate,#inspection_gst_rate,#tcs_rate").keyup(function(a){ 
                   a.preventDefault();
                   $totalnew=0;
                   $totalgst=0;
                   $totalsum =0;
                   $trns=0;
                   $insp=0;
               $tcs=0;
                   $("[id='amount']").each(function() { 
                     $totalnew += parseFloat($(this).val()); 
                   });
                   $trns = parseFloat($("#transport_amount").val());
                   $insp = parseFloat($("#inspection_amount").val());
                   $sumnew = ($totalnew+$trns+$insp).toFixed(2);
                   $("#total_sum_amount").val($sumnew);
                   $("[id='gst_amount']").each(function() { 
                     $totalgst += parseFloat($(this).val()); 
                   });
               
                   $trnsgst = parseFloat($("#transport_gst_amount").val());
                   $inspgst = parseFloat($("#inspection_gst_amount").val());
                   $sumnew = ($totalgst+$trnsgst+$inspgst).toFixed(2);
               
                   $("#total_sum_gst").val($sumnew);
                   $("[id='total_amount']").each(function() {                
               
                     $totalsum += parseFloat($(this).val()); 
                   });
               
                   $trnstotal = parseFloat($("#transport_total").val());
                   $insptotal = parseFloat($("#inspection_total").val());        
               
               $tcstotal = parseFloat($("#tcs_total").val()); 
                   $sumnew = ($totalsum+$trnstotal+$insptotal+$tcstotal).toFixed(2);
               
                   $("#total_sum_all").val($sumnew);
                 });
               });
            </script>
            <script>
               $(document).ready(function() {
                 var x = 2;
                 var y= 2;
                 var z= 2;
               $("#add_mtrl").click(function(e){ 
               var prj = $("#prj_id").val();
                $.ajax({
                                   url:"bind_req_mnl_matrl.php",
                                   type:'POST',
                                   data:{prjj_id:prj},
                                   success:function(response) {
                                     var resp = $.trim(response);
                                     $("#matid"+y).html(resp);
                                     $("#matid"+y).selectize({
                                         sortField: 'text'
                                     });
                                     y++;
                }
                 });                   
               
                         $('#nw_tbl > tbody:last-child').append(
                           '<tr>'// need to change closing tag to an opening `<tr>` tag.        
               
                           +'<td> <select id="matid'+x+'" name="matid[]" data-id="'+x+'" class="form-control select2"><option value="">--Select--</option></select></td>'
               
                           +' <td> <input type="text" name="description[]" id="description" autocomplete="off" class="form-control" value=""></td>'
               
                           +'<td><input type="text" name="hsn_code[]" id="hsn_code'+x+'" autocomplete="off" class="form-control" value="" readonly></td>'
               
                           +'<td> <input type="text" name="uom[]" id="uom'+x+'" placeholder="UOM" autocomplete="off" readonly class="form-control" value="" onkeyup="return getValues();"></td>'
               
                           +'<td> <input type="text" name="qty[]" id="qty" placeholder="QTY" autocomplete="off" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" required="" class="form-control" value="" onkeyup="return getValues();"></td>'
               
                           +'<td> <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="text" name="amnt[]" id="amnt" placeholder="Amount" autocomplete="off" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" required="" class="form-control" value="" onkeyup="return getValues();"></div></td>'
               
                           
               
                           +'<td> <select ame="gst_rate[]" id="gst_rate" class="form-control" onchange="return getValues();" style="width: 75px;" required=""><option value="">--Select--</option><option value="0">0</option><option value="5">5</option><option value="12">12</option><option value="18">18</option> <option value="28">28</option> </select></td>'
               
                           +'<td> <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="number" name="amount[]" id="amount" class="form-control amount" placeholder="Enter Amount" onkeyup="return getValues()" readonly value="0"></div></td>'
               
                           +'<td> <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="number" name="gst_amount[]" id="gst_amount" class="form-control gst_amount" placeholder="Enter GST Amount" onkeyup="return getValues()" readonly value="0"></div></td>'
               
                           +'<td> <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="text" name="total_amount[]" id="total_amount" placeholder="Total Amount" autocomplete="off" readonly class="form-control ttl_amnt" value=""></div></td>'
                           
               
                           +'<td> <button type="button" class="btn btn-danger btn-xs" id="rmv"><strong>X</strong></button></td>'
               
                           +'</tr>');                                      
               
                     x++;  
                  $("#matid"+z).change(function() { 
                   var dataId = $(this).attr("data-id");  
                               var mtrl = $("#matid"+dataId).val();
                                 $.ajax({
                                   url:"get_mtrls_rr.php",
                                   data:{mtrlId:mtrl},
                                   type:'POST',
                                   success:function(response) {
                                     var resp = JSON.parse(response);
                                     
                                     $("#uom"+dataId).val(resp.uom);                
                                     $("#hsn_code"+dataId).val(resp.hsn);
                                   }
                                 });
                                });
                             
                    z++;
                    });
                    $("#nw_tbl").on("click", "#rmv", function() {
                  $(this).closest("tr").remove();
               // for calculation removal part
                        getValues();
               });
                    });
                   
            </script>
         </div>
         <div class="row" style="margin-top: 20px;">
            <div class="col-lg-12">
               <div class="col-lg-4">
                  <div class="form-group">
                     <label for="lc">LC</label>                
                     <select name="lc" id="lc" class="form-control" required="">
                        <?php if (isset($_GET['po_id'])) {
                           echo '<option value="' . $ftch_term->lc . '">' . $ftch_term->lc . '</option>';
                           }
                           if (!isset($_GET['po_id'])) { ?>
                        <option value="">--Select--</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                        <?php
                           } ?>
                     </select>
                  </div>
               </div>
               <div class="col-lg-2" id="lc_amnt_vw" style="display: none;">
                  <div class="form-group">
                     <label for="lc_amnt">LC Amount</label>
                     <div class="input-group">
                        <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="lc_amnt" id="lc_amnt" class="form-control" onkeyup="this.value=this.value.replace(/[^\d.]+/g,'')" autocomplete="off" placeholder="Enter LG/BG Amount" value="<?php if (isset($term_id)) {
                           echo $ftch_term->lc_amnt;
                           } ?>">
                     </div>
                  </div>
               </div>
               <div class="col-lg-2" id="lc_days_vw" style="display: none;">
                  <label for="lc_days">Days</label>
                  <div class="input-group">
                     <input type="number" name="lc_days" id="lc_days" class="form-control" autocomplete="off" placeholder="Enter Days" value="<?php if (isset($term_id)) {
                        echo $ftch_term->lc_days;
                        } ?>">
                     <span class="input-group-addon"><b>Days</b></span>
                  </div>
               </div>
            </div>
            <div class="col-lg-12" id="nw_no_vw" style="display: none;">
               <div class="col-lg-2" >
                  <div class="form-group">
                     <label for="chque_amnt">Cheque</label>
                     <div class="input-group">
                        <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="chque_amnt" id="chque_amnt" class="form-control" onkeyup="this.value=this.value.replace(/[^\d.]+/g,'')" autocomplete="off" placeholder="Cheque" value="<?php if (isset($term_id)) {
                           echo $ftch_term->chque_amnt;
                           } ?>">
                     </div>
                  </div>
               </div>
               <div class="col-lg-2" >
                  <label for="chque_days">Days</label>
                  <div class="input-group">
                     <input type="number" name="chque_days" id="chque_days" class="form-control" autocomplete="off" placeholder="Enter Days" value="<?php if (isset($term_id)) {
                        echo $ftch_term->chque_days;
                        } ?>">
                     <span class="input-group-addon"><b>Days</b></span>
                  </div>
               </div>
               <div class="col-lg-2" >
                  <div class="form-group">
                     <label for="crdt_amnt">Credit Amount</label>
                     <div class="input-group">
                        <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>                  
                        <input type="text" name="crdt_amnt" id="crdt_amnt" class="form-control" onkeyup="this.value=this.value.replace(/[^\d.]+/g,'')" autocomplete="off" placeholder="Credit Amount" value="<?php if (isset($term_id)) {
                           echo $ftch_term->crdt_amnt;
                           } ?>" readonly>
                     </div>
                     <input type="hidden" name="crdt_amnt_hddn" id="crdt_amnt_hddn" class="form-control"  value="">
                  </div>
               </div>
               <div class="col-lg-2">
                  <label for="crdt_days">Days</label>
                  <div class="input-group">
                     <input type="number" name="crdt_days" id="crdt_days" class="form-control" autocomplete="off" placeholder="Enter Days" value="<?php if (isset($term_id)) {
                        echo $ftch_term->crdt_days;
                        } ?>" readonly>
                     <span class="input-group-addon"><b>Days</b></span>
                  </div>
               </div>
               <div class="col-lg-2" >
                  <div class="form-group">
                     <label for="advnc_amt">Advance Amount</label>
                     <div class="input-group">
                        <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="advnc_amt" id="advnc_amt" class="form-control" onkeyup="this.value=this.value.replace(/[^\d.]+/g,'')" autocomplete="off" placeholder="Enter Advance Amount" value="<?php if (isset($term_id)) {
                           echo $ftch_term->advnc_amt;
                           } ?>" readonly>
                        <input type="hidden" name="advnc_amt_hddn" id="advnc_amt_hddn" class="form-control" placeholder="Enter Advance Amount" value="" >
                     </div>
                  </div>
               </div>
               <div class="col-lg-2" >
                  <div class="form-group">
                     <label for="intrm_amt">Interim Payment</label>
                     <div class="input-group">
                        <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="intrm_amt" id="intrm_amt" class="form-control" onkeyup="this.value=this.value.replace(/[^\d.]+/g,'')" autocomplete="off" placeholder="Enter Interim Amount" value="<?php if (isset($term_id)) {
                           echo $ftch_term->intrm_amt;
                           } ?>" readonly>
                     </div>
                  </div>
               </div>
               <div class="col-lg-2">
                  <div class="form-group">
                     <label for="final_amt">Final Amount</label>
                     <div class="input-group">
                        <span class="input-group-addon currency"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="final_amt" id="final_amt" class="form-control" placeholder="Enter Final Amount" onkeyup="this.value=this.value.replace(/[^\d.]+/g,'')" autocomplete="off" value="<?php if (isset($term_id)) {
                           echo $ftch_term->final_amt;
                           } ?>" readonly>
                        <input type="hidden" name="final_amt_hddn" id="final_amt_hddn" class="form-control" placeholder="Enter Final Amount" autocomplete="off" value="" >
                     </div>
                  </div>
               </div>
            </div>
            <!-- Calculation for Advance, Interim,final amount -->
            <script>
               $(document).ready(function(){
                $("#lc").change(function(){
                  var lc = $(this).val();
                  var po_amnt = $("#total_sum_all").val();
                  if(lc == 'Yes'){
                    $("#lc_amnt_vw").show();
                    $("#lc_days_vw").show();
                    $("#lc_amnt").val(po_amnt);
                      $("#nw_no_vw").show();
                      $('#chque_amnt').attr('readonly', true);
                    $('#chque_days').attr('readonly', true);
                    $('#crdt_amnt').attr('readonly', true);
                    $('#crdt_days').attr('readonly', true);
                     $('#advnc_amt').attr('readonly', true);
                     $('#final_amt').attr('readonly', true);
                       $('#intrm_amt').attr('readonly', true);
               $("#chque_amnt").val('');
               $('#chque_days').val('');
                       $("#crdt_amnt").val('');
               $("#crdt_days").val(''); 
               $("#advnc_amt").val('');
               $("#intrm_amt").val('');
               $("#final_amt").val('');
                  }
                  else if( lc == ''){
                    $("#lc_amnt_vw").hide();
                    $("#lc_days_vw").hide();
                    $("#lc_amnt").val('');
                     $("#nw_no_vw").hide();                     
                    $("#chque_amnt").val(''); 
                  }
                  else if(lc == 'No'){
                     $("#nw_no_vw").show(); 
                    $("#chque_amnt").val(po_amnt);
                     $("#chque_days").val('');
               $("#crdt_amnt").val('');
               $("#crdt_days").val(''); 
               $("#advnc_amt").val('');
               $("#intrm_amt").val('');
               $("#final_amt").val('');
                       $("#lc_amnt_vw").hide();
                    $("#lc_days_vw").hide();
                    $("#lc_amnt").val('');
                    $('#chque_amnt').removeAttr('readonly',);
                    $('#chque_days').removeAttr('readonly');
                    $('#crdt_amnt').attr('readonly', true);
                    $('#crdt_days').attr('readonly', true);
                     $('#advnc_amt').attr('readonly', true);
                     $('#final_amt').attr('readonly', true);
                       $('#intrm_amt').attr('readonly', true);
                  }
                })
               })
            </script>
            <script>
               $(document).ready(function(){
                $("#lc_amnt").keyup(function(){
                  var chque_amnt = $("#lc_amnt").val();
                   var po_amnt = $("#total_sum_all").val();
                   
                      var nw_amnt = po_amnt - chque_amnt; 
                      if(nw_amnt<0){
                       alert("LC Can't Be Greater Than PO Amount.");
                       $("#lc_amnt").val(po_amnt);
                       return false;
                    }else{
                    $('#chque_amnt').removeAttr('readonly');
                    $('#chque_days').removeAttr('readonly');                        
                     $("#chque_amnt").val(nw_amnt);
                    }
                })
                $("#chque_amnt").keyup(function(){
                  var chq_amnt = $("#chque_amnt").val();
                  var lc = $('#lc').val();
                  var lc_amt = $("#lc_amnt").val();                      
                   var po_amnt = $("#total_sum_all").val();                    
                  var po_amnt2 = po_amnt - lc_amt;
                 if(lc == 'Yes'){
                   var nw_amnt = po_amnt2 - chq_amnt;
                   console.log(nw_amnt);
                 } else {
                  var nw_amnt = po_amnt - chq_amnt;
                 } 
                 if(nw_amnt<0){
                       alert("Cheque Can't Be Greater Than PO Amount.");
                       $("#chque_amnt").val(po_amnt2);
                       return false;
                    }else{
                         $("#crdt_amnt_vw").show();
                    $("#crdt_days_vw").show();
                    $('#crdt_amnt').removeAttr('readonly');
                    $('#crdt_days').removeAttr('readonly');
                    $("#crdt_amnt_hddn").val(nw_amnt);
                     $("#crdt_amnt").val(nw_amnt);
                    }
                })
                $("#crdt_amnt").keyup(function(){ 
                    var crdt_amnt_cal =  $("#crdt_amnt").val();
                     var crdt_nw =  $("#crdt_amnt_hddn").val();
                   var amnt = crdt_nw - crdt_amnt_cal;
                   if(amnt<0){
                       alert("Credit Can't Be Greater Than PO Amount.");
                       $("#crdt_amnt").val(crdt_nw);
                       return false;
                    }else{
                      $("#advnc_amt_vw").show();
                    $("#intrm_amt_vw").show();
                     $("#final_amt_vw").show();
                     $('#advnc_amt').removeAttr('readonly');
                     $("#advnc_amt").val(amnt);
                     $("#advnc_amt_hddn").val(amnt);
                    }
                })
                  $("#advnc_amt").keyup(function(){
                    var advnc_amt_cal =  $("#advnc_amt").val();
                     var advnc_amt_nw =  $("#advnc_amt_hddn").val();
                   var amnt_adv = advnc_amt_nw - advnc_amt_cal;
                   if(amnt_adv<0){
                       alert("Advance Can't Be Greater Than PO Amount.");
                       $("#advnc_amt").val(advnc_amt_nw);
                       return false;
                    }else{
                      //$('#final_amt').removeAttr('readonly');
                       $('#intrm_amt').removeAttr('readonly');
                     $("#final_amt").val(amnt_adv);
                      $("#final_amt_hddn").val(amnt_adv);
                    }
                })
                  $("#intrm_amt").keyup(function(){
                    var fnl =  $("#final_amt_hddn").val();
                     var intrm  =  $("#intrm_amt").val(); 
                   var calc = fnl - intrm;
                     $("#final_amt").val(calc); 
                })                   
               })
            </script>  
            <div class="col-lg-12">
               <div class="col-lg-4">
                  <div class="form-group">
                     <label for="dsptch_dt">Dispatch Date</label>
                     <div class='input-group date' id='datetimepicker1'>
                        <input type="text" class="form-control" name="dsptch_dt" id="dsptch_dt" autocomplete="off"  placeholder="Enter Dispatch Date" value="<?php if (isset($term_id)) {
                           echo date('d/m/Y', strtotime($ftch_term->dsptch_dt));
                           } ?>" style="pointer-events:none;">
                        <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4">
                  <label for="warranty">Warranty</label>
                  <div class="input-group">
                     <input type="text" name="warranty" id="warranty" class="form-control" autocomplete="off" placeholder="Enter warranty period" value="<?php if (isset($term_id)) {
                        echo $ftch_term->warranty;
                        } ?>">
                     <span class="input-group-addon"><b>Yrs</b></span>
                  </div>
               </div>
               <div class="col-lg-4">
                  <div class="form-group">
                     <label for="rate_apprvl">Rate Approval</label>                
                     <select name="rate_apprvl" id="rate_apprvl" class="form-control">
                        <?php if (isset($_GET['po_id'])) {
                           echo "<option value='" . $ftch_term->rate_apprvl . "'>" . $ftch_term->rate_apprvl . "</option>";
                           } ?>
                        <option value="">--Select--</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                     </select>
                  </div>
               </div>
            </div>
            <div class="col-lg-12">
               <div class="col-lg-4">
                  <div class="form-group">
                     <label for="othr_cndtn">Message</label>
                     <textarea name="msg" id="msg" class="form-control" autocomplete="off" placeholder="Enter Message"><?php if (isset($term_id)) {
                        echo $ftch_term->msg;
                        } ?></textarea>
                  </div>
               </div>
               <div class="col-lg-4">
                  <div class="form-group">
                     <label for="othr_cndtn">Other Conditions <span style="color:darkred;">(* Use "/" For Line Separation)</span></label>
                     <textarea name="othr_cndtn" id="othr_cndtn" class="form-control" autocomplete="off" placeholder="Enter Other Conditions"><?php if (isset($term_id)) {
                        echo $ftch_term->othr_cndtn;
                        } ?></textarea>
                  </div>
               </div>
               <div class="col-lg-4">
                  <div class="form-group">
                     <label for="dlv_scdl">Expected Delivery Date</label>
                     <div class='input-group date' id='datetimepicker2'>
                        <input type="text" class="form-control" name="dlvr_schdl" id="dlvr_schdl" autocomplete="off"  placeholder="Expected Delivery Date" value="<?php if (isset($_GET['po_id'])) {
                           echo date('d/m/Y', strtotime($ftch->delivery_schedule));
                           } ?>" style="pointer-events: none;">
                        <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-lg-12">
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="location">Purchase Meet No.</label>
                           <input type="text" name="pur_meet_no" id="pur_meet_no" placeholder="Purchase Meet No." autocomplete="off" required class="form-control" value="<?php if (isset($_GET['po_id'])) {
                              echo $ftch->pur_meet_no;
                              } ?>">
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="location">Purchase Meet Serial No.</label>
                           <input type="text" name="pur_meet_sl_no" id="pur_meet_sl_no" placeholder="Purchase Meet Serial No." autocomplete="off" required class="form-control" value="<?php if (isset($_GET['po_id'])) {
                              echo $ftch->pur_meet_sl_no;
                              } ?>">
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="pur_meet_dt">Purchase Meet Date</label>
                           <div class="input-group date" id="id_0">
                              <input type="text" class="form-control" name="pur_meet_dt" id="pur_meet_dt" value="<?php if (isset($_GET['po_id'])) {
                              echo $ftch->pur_meet_dt;
                              }  ?>" placeholder="Purchase Meet Date" required>
                              <span class="input-group-addon">
                              <span class="glyphicon glyphicon-calendar"></span>
                              </span>
                           </div>                           
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="pur_meet_dt">Whatsapp Chat Attachment</label>
                           <input type="file" name="pur_meet_attach[]" class="form-control" required="" multiple="">                           
                        </div>
                     </div>
                 </div>
         </div>
         <br>
         <script>
            $(document).ready(function() {
              $("#transport_rate").keyup(function() {              
                $b = $("#transport_rate").val();
              $tnsamt = parseFloat($b).toFixed(2);			
            $gst = $("#transport_gst_rate").val();
                $new = (($b*$gst)/100).toFixed(2);
                $("#transport_gst_amount").val($new);             
                $("#transport_amount").val($tnsamt);
              });
              $("#transport_gst_rate").keyup(function() {
                $amount = $("#transport_amount").val();
                $gst = $("#transport_gst_rate").val();
                $new = (($amount*$gst)/100).toFixed(2);
                $("#transport_gst_amount").val($new);
              });
              $("#transport_gst_rate,#transport_rate").keyup(function() {
                $gsa = parseFloat($("#transport_gst_amount").val());
                $amounts = parseFloat($("#transport_amount").val());
                $mix = ($amounts+$gsa).toFixed(2);
                $("#transport_total").val($mix); 
              });
            });
         </script>
         <script>
            $(document).ready(function() {
              $("#inspection_rate").keyup(function() {
                $b = $("#inspection_rate").val();
                $insamt = parseFloat($b).toFixed(2);			  
            $gst = $("#inspection_gst_rate").val();
                $new = (($b*$gst)/100).toFixed(2);
                $("#inspection_gst_amount").val($new);
                $("#inspection_amount").val($insamt);
              });
              $("#inspection_gst_rate").keyup(function() {
                $amount = $("#inspection_amount").val();
                $gst = $("#inspection_gst_rate").val();
                $new = (($amount*$gst)/100).toFixed(2);
                $("#inspection_gst_amount").val($new);
              });
              $("#inspection_gst_rate,#inspection_rate").keyup(function() {
                $gsa = parseFloat($("#inspection_gst_amount").val());
                $amounts = parseFloat($("#inspection_amount").val());
                $mix = ($amounts+$gsa).toFixed(2);
                $("#inspection_total").val($mix);			  
              });
            });
         </script>		
         <script>
            $(document).ready(function() {
              $("#tcs_rate").keyup(function() {
                $amount = $("#total_price").val();
                $gst = $("#tcs_rate").val();
                $new = (($amount*$gst)/100).toFixed(2);								  
                $("#tcs_total").val($new);
              });            
            });
         </script>
         <script>
            $(document).ready(function() {           
            $("#rate,#gst_rate,#transport_rate,#transport_gst_rate,#inspection_rate,#inspection_gst_rate,#tcs_rate").keyup(function(a){			
                a.preventDefault();
                $totalnew=0;
                $totalgst=0;
                $totalsum =0;
                $trns=0;
                $insp=0;
            $tcs=0;
                $("[id='amount']").each(function() {                
                  $totalnew += parseFloat($(this).val()); 
                });
                $trns = parseFloat($("#transport_amount").val());
                $insp = parseFloat($("#inspection_amount").val());
                $sumnew = ($totalnew+$trns+$insp).toFixed(2);              
                $("#total_sum_amount").val($sumnew);
                $("[id='gst_amount']").each(function() {                
                  $totalgst += parseFloat($(this).val()); 
                });             
                $trnsgst = parseFloat($("#transport_gst_amount").val());
                $inspgst = parseFloat($("#inspection_gst_amount").val());
                $sumnew = ($totalgst+$trnsgst+$inspgst).toFixed(2);             
                $("#total_sum_gst").val($sumnew);
                $("[id='total_amount']").each(function() {                
                  $totalsum += parseFloat($(this).val()); 
                });              
                $trnstotal = parseFloat($("#transport_total").val());
                $insptotal = parseFloat($("#inspection_total").val());			  
            $tcstotal = parseFloat($("#tcs_total").val());
                $sumnew = ($totalsum+$trnstotal+$insptotal+$tcstotal).toFixed(2);             
                $("#total_sum_all").val($sumnew);
              });
            });
         </script>
         <!-- calculation for edit -->
         <?php if (isset($_GET['po_id']) && $ftch_term->lc == 'Yes') { ?>
         <script>
            $("#lc_amnt_vw").show();
            $("#lc_days_vw").show();                          
            $("#rate,#gst_rate,#transport_rate,#transport_gst_rate,#inspection_rate,#inspection_gst_rate,#tcs_rate").keyup(function(a){
            a.preventDefault();
            $totalnew=0;
            $totalgst=0;
            $totalsum =0;
            $trns=0;
            $insp=0;
            $tcs=0;
            $("[id='amount']").each(function() {
            
            $totalnew += parseFloat($(this).val()); 
            });              
            $trns = parseFloat($("#transport_amount").val());
            $insp = parseFloat($("#inspection_amount").val());
            $sumnew = ($totalnew+$trns+$insp).toFixed(2);             
            $("#total_sum_amount").val($sumnew);
            $("[id='gst_amount']").each(function() {                
            $totalgst += parseFloat($(this).val()); 
            });              
            $trnsgst = parseFloat($("#transport_gst_amount").val());
            $inspgst = parseFloat($("#inspection_gst_amount").val());
            $sumnew = ($totalgst+$trnsgst+$inspgst).toFixed(2);             
            $("#total_sum_gst").val($sumnew);
            $("[id='total_amount']").each(function() {                
            $totalsum += parseFloat($(this).val()); 
            });              
            $trnstotal = parseFloat($("#transport_total").val());
            $insptotal = parseFloat($("#inspection_total").val());
            $tcstotal = parseFloat($("#tcs_total").val());
            $sumnew = ($totalsum+$trnstotal+$insptotal+$tcstotal).toFixed(2);             
            $("#total_sum_all").val($sumnew);
            $("#lc_amnt").val($sumnew);
            });
         </script>
         <?php
            } ?>
         <!-- end of calculation for edit -->
         <!-- calc for no and crdt amnt  = total amount -->
         <?php if (isset($_GET['po_id']) && $ftch_term->lc == 'No') { ?>
         <script>
            $("#nw_no_vw").show();               
            $("#rate,#gst_rate,#transport_rate,#transport_gst_rate,#inspection_rate,#inspection_gst_rate,#tcs_rate").keyup(function(a){
            a.preventDefault();
            $totalnew=0;
            $totalgst=0;
            $totalsum =0;
            $trns=0;
            $insp=0;
            $tcs=0;
            $("[id='amount']").each(function() {
             
             $totalnew += parseFloat($(this).val()); 
            });              
            $trns = parseFloat($("#transport_amount").val());
            $insp = parseFloat($("#inspection_amount").val());
            $sumnew = ($totalnew+$trns+$insp).toFixed(2);             
            $("#total_sum_amount").val($sumnew);
            $("[id='gst_amount']").each(function() {                
             $totalgst += parseFloat($(this).val()); 
            });              
            $trnsgst = parseFloat($("#transport_gst_amount").val());
            $inspgst = parseFloat($("#inspection_gst_amount").val());
            $sumnew = ($totalgst+$trnsgst+$inspgst).toFixed(2);
            
            $("#total_sum_gst").val($sumnew);
            $("[id='total_amount']").each(function() {                
             $totalsum += parseFloat($(this).val()); 
            });
            $trnstotal = parseFloat($("#transport_total").val());
            $insptotal = parseFloat($("#inspection_total").val());
            $tcstotal = parseFloat($("#tcs_total").val());
            $sumnew = ($totalsum+$trnstotal+$insptotal+$tcstotal).toFixed(2);             
            $("#total_sum_all").val($sumnew);
            $("#chque_amnt").val($sumnew);
            $("#crdt_amnt").val('');
             $("#crdt_days").val('');
              $("#advnc_amt").val('');
               $("#intrm_amt").val('');
                $("#final_amt").val('');
            });
         </script>
         <?php
            } ?>
         <!-- end -->
         <script>    
            $("#org_id").change(function() { 
                var org = $("#org_id").val();
                if(org != "") {
                  $.ajax({
                    url:"check_addrs.php",
                    data:{o_id:org},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#bill_addrss_id").html(resp);
                      $("#bill_bind").html('');
                    }
                  });
                } 
                  else if(org == ""){
                  $("#bill_addrss_id").html('<option value="">--Select--</option>');
                }
            });
         </script>
         <script>    
            $("#ship_org_id").change(function() { 
                var org = $("#ship_org_id").val();
                if(org != "") {
                  $.ajax({
                    url:"check_addrs.php",
                    data:{or_id:org},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#ship_addrss_id").html(resp);
                       $("#ship_bind").html('');
                          $("#dist_id").html('<option>--Select--</option>');
                    $("#address").html('<option>--Select--</option>');
                    }
                  });
                } 
                        else if(org == ""){
                           $("#ship_bind").html('');
                  $("#ship_addrss_id").html('<option value="">--Select--</option>');
                    $("#dist_id").html('<option>--Select--</option>');
                    $("#address").html('<option>--Select--</option>');
                }
            });
         </script>
         <script>    
            $("#bill_addrss_id").change(function() { 
                var bill = $("#bill_addrss_id").val();
                if(bill != "") {
                  $.ajax({
                    url:"check_addrs.php",
                    data:{bill_id:bill},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#bill_bind").html(resp);
                    }
                  });
                } 
                else if(bill == ""){
                  $("#bill_bind").html('');
                }
            });
         </script>
         <script>
            <?php if (isset($_GET['po_id'])) { ?>  
               $(document).ready(function() {
                  var bill = $("#bill_addrss_id").val();
                  if(bill != "") {
                    $.ajax({
                      url:"check_addrs.php",
                      data:{bill_id:bill},
                      type:'POST',
                      success:function(response) {
                        var resp = $.trim(response);
                        $("#bill_bind").html(resp);
                      }
                    });
                  } 
                       else if(bill == ""){
                    $("#bill_bind").html('');
                  }
              });
             <?php
               } ?>
         </script>
         <script>    
            $("#ship_addrss_id").change(function() { 
                var ship = $("#ship_addrss_id").val();
                if(ship != "") {
                  $.ajax({
                    url:"check_addrs.php",
                    data:{ship_id:ship},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#dist_id").html(resp);
                    }
                  });
                } else if(ship == ""){
                  $("#ship_bind").html('');
                    $("#dist_id").html('<option>--Select--</option>');
                    $("#address").html('<option>--Select--</option>');
                }
            });
         </script>
         <script>    
            $("#dist_id").change(function() { 
                var dist = $("#dist_id").val();
                 var orgn = $("#ship_org_id").val();
                if(dist != "") {
                  $.ajax({
                    url:"check_addrs.php",
                    data:{d_id:dist,orgn_id:orgn},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#address").html(resp);
                    }
                  });
                } else if(dist == ""){
                  $("#ship_bind").html('');
                   $("#address").html('<option>--Select--</option>');
                }
            });
         </script>
         <script>    
            $("#address").change(function() { 
                var addrs = $("#address").val();
                if(addrs != "") {
                  $.ajax({
                    url:"check_addrs.php",
                    data:{ad_id:addrs},
                    type:'POST',
                    success:function(response) {
                      var resp = $.trim(response);
                      $("#ship_bind").html(resp);
                    }
                  });
                } else if(addrs == ""){
                  $("#ship_bind").html('');
                }
            });
         </script>
         <script>    
            <?php if (isset($_GET['po_id'])) { ?>  
              $(document).ready(function() { 
                 var addrs = $("#address").val();
                 if(addrs != "") {
                   $.ajax({
                     url:"check_addrs.php",
                     data:{ad_id:addrs},
                     type:'POST',
                     success:function(response) {
                       var resp = $.trim(response);
                       $("#ship_bind").html(resp);
                     }
                   });
                 }        
             });
               <?php
               } ?>
         </script>
         <div class="col-lg-12">
            <div class="form-group">
               <input type="submit" name="<?php if (isset($_GET['po_id'])) {
                  echo "uprfqsbmt";
                  } else {
                  echo "rfqsbmt";
                  } ?>" id="rfqsbmt" value="<?php if (isset($_GET['po_id'])) {
                  echo "UPDATE";
                  } else {
                  echo "SUBMIT";
                  } ?>" class="btn btn-success mr-2" style="float:right;">
            </div>
         </div>
      </form>
   </div>
</div>
<!-- //Body Ends Here -->      
</div>
<!-- /.row -->
</div>
<!-- /#page-wrapper -->
<?php require_once ('../../new_footer.php'); ?>