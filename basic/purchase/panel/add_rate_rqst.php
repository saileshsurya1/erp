<?php require_once ('../../auth.php'); ?>
<?php require_once ('../../config.php');
   require_once '../../new_header.php';
   ?>
<?php
   function convertDateFormat($inputDate) {
       $dateArray = explode('/', $inputDate);
       $result = $dateArray['2'] . '-' . $dateArray['1'] . '-' . $dateArray['0'];
       return $result;
   }
   if (isset($_POST['sbmtrtrqst'])) {
       $out = array();
       $prj_type = $_POST['prj_type'];
       $last_id_qry = mysqli_query($con, "SELECT `req_no_rr` FROM `pur_rate_request` WHERE `status`='1' ORDER BY `id` DESC LIMIT 1");
       $count = mysqli_num_rows($last_id_qry);
       if ($count >= 1) {
           $get_last_id = mysqli_fetch_object($last_id_qry);
           $req_auto_id = $get_last_id->req_no_rr;
           $get_last = explode("/", $req_auto_id);
           $inc_id = $get_last[1] + 1;
       } else {
           $inc_id = '1';
       }
       $req_no_rr = 'RR/' . $inc_id;
       $req_dte_rr = convertDateFormat($_POST['req_dte_rr']);
       $req_rr_by_id = $_SESSION['ERP_SESS_ID'];
       $prj_id = $_POST['prj_id'];
       $pr_no = $_POST['pr_number'];
       $sub_prjct = $_POST['sub_prjct'];
       /*if (isset($_POST['sub_prjct'])) {
           foreach ($_POST['sub_prjct'] as $sprjct) {
               $sqlp = mysqli_query($con, "SELECT  `spname` FROM `prj_subproject` WHERE status= '1' AND `id` = '$sprjct'");
               $resp = mysqli_fetch_object($sqlp);
               array_push($out, $resp->spname);
           }
           $sub_prjct = implode(',', $out);
       } else {
           if ($prj_type == '1') {
               $sql_fetchs = mysqli_query($con, "SELECT y.`sp_id` FROM `prj_order` x, `prj_requisition` y,`prj_subproject` z, `prj_req_approval` a WHERE x.`project_name` = '$prj_id' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND y.`sp_id`=z.`id` AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'EPC' AND y.`reqno` = '$pr_no'");
               $row = mysqli_fetch_object($sql_fetchs);
               $sub_prjct_id = $row->sp_id;
           }
           if ($prj_type == '6') {
               $sql_fetchs = mysqli_query($con, "SELECT y.`sp_id` FROM `prj_order` x, `prj_requisition` y, `prj_req_approval` a WHERE y.`project_name` = '$prj_id' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'Office' AND y.`reqno` = '$pr_no'");
               $row = mysqli_fetch_object($sql_fetchs);
               $sub_prjct_id = $row->sp_id;
           }
           if ($prj_type == '3') {
               $nw_qr = mysqli_query($con, "SELECT x.`subprj_id` FROM `main_pr_req` x WHERE x.`approval`= '2'   AND x.`project_id`=" . $prj_id . " AND x.`cmcpr_no` = '" . $pr_no . "'");
               $nw_ft = mysqli_fetch_object($nw_qr);
               $sub_prjct_id = $nw_ft->subprj_id;
           }
           if ($prj_type == '4') {
               $rsc_qry = mysqli_query($con, "SELECT x.`subprj_id` FROM `resco_pr_req` x WHERE x.`approval`= '2' AND x.`project_id`=" . $prj_id . " AND x.`rescopr_no` = '" . $pr_no . "'");
               $rsco_ft = mysqli_fetch_object($rsc_qry);
               $sub_prjct_id = $rsco_ft->subprj_id;
           }
           if ($prj_type == '5') {
               $aset_qry = mysqli_query($con, "SELECT x.* FROM `aset_pr` x WHERE x.`status`= '1' AND x.`project`=" . $prj_id . " AND x.`aset_pr_no` = '" . $pr_no . "'");
               $aset_ft = mysqli_fetch_object($aset_qry);
               $sub_prjct_id = $aset_ft->sub_prj;
           }
           if($prj_type == '7'){
                $aset_qry = mysqli_query($con,"SELECT x.* FROM `order_requirement_stock` x WHERE x.`Approve_status`= 'APPROVE' AND x.`Unit_Name`=".$prj_id." AND x.`Stock_Order_No` = '".$pr_no."'");
                  $aset_ft = mysqli_fetch_object($aset_qry);
                $sub_prjct_id = $aset_ft->Plant_Name;
              }
           $sqlp = mysqli_query($con, "SELECT  `spname` FROM `prj_subproject` WHERE status= '1' AND `id` = '$sub_prjct_id'");
           $resp = mysqli_fetch_object($sqlp);
           $sub_prjct = $resp->spname;
       }*/
       $mtrls = mysqli_real_escape_string($con, $_POST['mtrls']);
       $supplier = mysqli_real_escape_string($con, $_POST['supplier']);
       $location = mysqli_real_escape_string($con, $_POST['location']);
       $pur_meet_no = mysqli_real_escape_string($con, $_POST['pur_meet_no']);
       $pur_meet_sl_no = mysqli_real_escape_string($con, $_POST['pur_meet_sl_no']);
       $currency = $_POST['currency_id'];
       $pur_meet_dt = convertDateFormat($_POST['pur_meet_dt']);
       
       $sum_ttl_amnt = mysqli_real_escape_string($con, $_POST['sum_ttl_amnt']);
       $ttl_gst_amnt = mysqli_real_escape_string($con, $_POST['ttl_gst_amnt']);
       $final_amount = mysqli_real_escape_string($con, $_POST['final_amount']);
       $transrport = mysqli_real_escape_string($con, $_POST['transrport']);
       $pay_terms = mysqli_real_escape_string($con, $_POST['pay_terms']);
       $dlvry_schdle = mysqli_real_escape_string($con, $_POST['dlvry_schdle']);
       $others = mysqli_real_escape_string($con, $_POST['others']);
       $remark = mysqli_real_escape_string($con, $_POST['remark']);
       $r_stg = mysqli_query($con, "SELECT * FROM `mstr_rate_rqst_type` WHERE `id` ='$prj_type' ");
       $r_ftch = mysqli_fetch_object($r_stg);
       $cnt = mysqli_num_rows($r_stg);
       if ($cnt >= 1) {
           $no_of_stgs = $r_ftch->no_of_stages;
       } else {
           $no_of_stgs = '';
       }
       //echo $no_of_stgs;
       $current_stage = 'Raised';
       $next_stage = 'Stage 1';
       $created_on = date('Y-m-d H:i:s');
       $unique_id = date('Ymdhis');
       $ipaddress = $_SERVER['REMOTE_ADDR'];
       $sql = mysqli_query($con, "INSERT INTO `pur_rate_request`(`prj_type`,`req_no_rr`, `req_dte_rr`, `req_rr_by_id`, `prj_id`, `sub_prjct`, `mtrls`, `supplier`, `location`,`currency`,`pur_meet_no`,`pur_meet_sl_no`,`pur_meet_dt`, `sum_ttl_amnt`, `ttl_gst_amnt`, `final_amount`, `transrport`, `pay_terms`, `dlvry_schdle`, `others`,`remark`,`cncl_flag`,`cncl_reason`,`cncl_by_id`,`no_of_stgs`,`current_no_of_stages`,`current_stage`,`next_stage`,`apprval_flag`,`created_on`, `unique_id`, `status`) VALUES ('$prj_type','$req_no_rr', '$req_dte_rr', '$req_rr_by_id', '$prj_id', '$sub_prjct', '$mtrls', '$supplier', '$location','$currency','$pur_meet_no','$pur_meet_sl_no','$pur_meet_dt', '$sum_ttl_amnt', '$ttl_gst_amnt', '$final_amount', '$transrport', '$pay_terms', '$dlvry_schdle', '$others','$remark','0','','0','$no_of_stgs','0','$current_stage','$next_stage','0' ,'$created_on', '$unique_id', '1')");
       $last_id = mysqli_insert_id($con);
       $attach = $_FILES['pur_meet_attach']['name'];        
         
         foreach ($attach as $key => $attachment) {        

           if ($attachment) {

               $ext = pathinfo($_FILES['pur_meet_attach']['name'][$key], PATHINFO_EXTENSION);

               $pic_name = time() . rand(1000, 9999) . '.' . $ext;

               $attach_qry = mysqli_query($con, "INSERT INTO `prj_rate_rqst_chat`(`rate_req_id`,`chat_attach`) VALUES ('$last_id','$pic_name')");

               $upl = move_uploaded_file($_FILES["pur_meet_attach"]["tmp_name"][$key], 'uploads/quote_chat_document/' . $pic_name);
            }
            
         }  
       if ($sql) {
           $cnt = count($_POST['material_id']);
           for ($i = 0;$i < $cnt;$i++) {
               $material_id = $_POST['material_id'][$i];
               $specfn = mysqli_real_escape_string($con, $_POST['specfn'][$i]);
               $uom = mysqli_real_escape_string($con, $_POST['uom'][$i]);
               $qty = mysqli_real_escape_string($con, $_POST['qty'][$i]);
               $rate = mysqli_real_escape_string($con, $_POST['rate'][$i]);
               $amnt = mysqli_real_escape_string($con, $_POST['amnt'][$i]);
               $gst = mysqli_real_escape_string($con, $_POST['gst'][$i]);
               $gst_amnt = mysqli_real_escape_string($con, $_POST['gst_amnt'][$i]);
               $ttl_amnt = mysqli_real_escape_string($con, $_POST['ttl_amnt'][$i]);
               $lpp_amnt = mysqli_real_escape_string($con, $_POST['lpp_amnt'][$i]);
               if ($lpp_amnt == '') {
                   $lpp_amnt = '0';
               }
               $ins_qry = mysqli_query($con, "INSERT INTO `pur_rate_request_materials`(`material_id`, `specfn`, `uom`, `qty`, `rate`, `amnt`, `gst`, `gst_amnt`, `ttl_amnt`,`lpp_amnt` ,`unique_id`, `status`) VALUES ('$material_id', '$specfn', '$uom', '$qty', '$rate', '$amnt', '$gst', '$gst_amnt', '$ttl_amnt','$lpp_amnt', '$unique_id', '1')");
           }
       }
       if ($sql) {
           $ins_qry = mysqli_query($con, "INSERT INTO `pur_rate_request_apprvl`(`rate_req_id`, `stage_name`, `dtls_msg`, `approved_by`, `created_on`,`ip_address`, `status`) VALUES ('$last_id', 'Raised', '','$req_rr_by_id', '$req_dte_rr','$ipaddress', '1')");
           include_once ('rate_rqst_tlgrm_ntfcn.php');
           $msg = "Rate Request Added Successfully.";
           echo '<script type="text/javascript">location.href="mng_rate_rqst.php?msg=' . $msg . '"</script>';
           exit;
       }
   }
   ?>
<?php
   if (isset($_POST['upsbmtrtrqst'])) {
       $out = array();
       $id = $_GET['id'];
       $pr_no = $_POST['pr_number'];
       /*$_POST['prj_id'];
        //$sub_prjct = mysqli_real_escape_string($con, $_POST['sub_prjct']);
        if(isset($_POST['sub_prjct'])){
        foreach($_POST['sub_prjct'] as $sprjct){
             $sqlp = mysqli_query($con, "SELECT  `spname` FROM `prj_subproject` WHERE status= '1' AND `id` = '$sprjct'");
             $resp = mysqli_fetch_object($sqlp);          
             array_push($out, $resp->spname);
         } 
         $sub_prjct = implode(',',$out);
       } else if($_POST['pr_number']){
             if($prj_type == '1'){
           $sql_fetchs = mysqli_query($con,"SELECT y.`sp_id` FROM `prj_order` x, `prj_requisition` y,`prj_subproject` z, `prj_req_approval` a WHERE x.`project_name` = '$prj_id' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND y.`sp_id`=z.`id` AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'EPC' AND y.`reqno` = '$pr_no'");
           $row = mysqli_fetch_object($sql_fetchs);
           $sub_prjct_id = $row->sp_id;
         }
         if($prj_type == '6'){
         
           $sql_fetchs = mysqli_query($con,"SELECT y.`sp_id` FROM `prj_order` x, `prj_requisition` y, `prj_req_approval` a WHERE y.`project_name` = '$prj_id' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'Office' AND y.`reqno` = '$pr_no'");
           $row = mysqli_fetch_object($sql_fetchs);
           $sub_prjct_id = $row->sp_id;
           
         }
         if($prj_type == '3'){
           $nw_qr = mysqli_query($con,"SELECT x.`subprj_id` FROM `main_pr_req` x WHERE x.`approval`= '2'   AND x.`project_id`=".$prj_id." AND x.`cmcpr_no` = '".$pr_no."'");
           $nw_ft = mysqli_fetch_object($nw_qr);
           $sub_prjct_id = $nw_ft->subprj_id;
         }
         if($prj_type == '4'){
         
           $rsc_qry = mysqli_query($con,"SELECT x.`subprj_id` FROM `resco_pr_req` x WHERE x.`approval`= '2' AND x.`project_id`=".$prj_id." AND x.`rescopr_no` = '".$pr_no."'");
           $rsco_ft = mysqli_fetch_object($rsc_qry);
           $sub_prjct_id = $rsco_ft->subprj_id;
         }
         if($prj_type == '5'){
           $aset_qry = mysqli_query($con,"SELECT x.* FROM `aset_pr` x WHERE x.`status`= '1' AND x.`project`=".$prj_id." AND x.`aset_pr_no` = '".$pr_no."'");
             $aset_ft = mysqli_fetch_object($aset_qry);
           $sub_prjct_id = $aset_ft->sub_prj;
         }
       
         $sqlp = mysqli_query($con, "SELECT  `spname` FROM `prj_subproject` WHERE status= '1' AND `id` = '$sub_prjct_id'");
             $resp = mysqli_fetch_object($sqlp);
             $sub_prjct = $resp->spname;
           } else{
         $result1 = mysqli_query($con, "SELECT `sub_prjct` FROM `pur_rate_request` WHERE `status`='1' AND `current_stage` = 'Revised' AND `cncl_flag`= '0' AND `id` = '$id' GROUP BY `req_no_rr` ORDER BY `id` DESC");
         $resp1 = mysqli_fetch_object($result1);
         $sub_prjct = $resp1->sub_prjct;
       }*/
       $mtrls = mysqli_real_escape_string($con, $_POST['mtrls']);
       $supplier = mysqli_real_escape_string($con, $_POST['supplier']);
       $location = mysqli_real_escape_string($con, $_POST['location']);
       $pur_meet_no = mysqli_real_escape_string($con, $_POST['pur_meet_no']);
       $pur_meet_sl_no = mysqli_real_escape_string($con, $_POST['pur_meet_sl_no']);      
       $pur_meet_dt = convertDateFormat($_POST['pur_meet_dt']);
       $sum_ttl_amnt = mysqli_real_escape_string($con, $_POST['sum_ttl_amnt']);
       $ttl_gst_amnt = mysqli_real_escape_string($con, $_POST['ttl_gst_amnt']);
       $final_amount = mysqli_real_escape_string($con, $_POST['final_amount']);
       $transrport = mysqli_real_escape_string($con, $_POST['transrport']);
       $pay_terms = mysqli_real_escape_string($con, $_POST['pay_terms']);
       $dlvry_schdle = mysqli_real_escape_string($con, $_POST['dlvry_schdle']);
       $others = mysqli_real_escape_string($con, $_POST['others']);
       $remark = mysqli_real_escape_string($con, $_POST['remark']);
       $req_rr_by_id = $_SESSION['ERP_SESS_ID'];
       $created_on = date('Y-m-d H:i:s');
       $ipaddress = $_SERVER['REMOTE_ADDR'];
       $upsql = mysqli_query($con, "UPDATE `pur_rate_request` SET `mtrls`='$mtrls',`supplier`='$supplier',`location`='$location',`pur_meet_no`='$pur_meet_no',`pur_meet_sl_no`='$pur_meet_sl_no',`pur_meet_dt`='$pur_meet_dt',`sum_ttl_amnt`='$sum_ttl_amnt',`ttl_gst_amnt`='$ttl_gst_amnt',`final_amount`='$final_amount',`transrport`='$transrport',`pay_terms`='$pay_terms',`dlvry_schdle`='$dlvry_schdle',`others`='$others',`remark` = '$remark' WHERE `id`=" . $id);
       $result = mysqli_query($con, "SELECT * FROM `pur_rate_request` WHERE `status`='1' AND `current_stage` = 'Rechecked' AND `cncl_flag`= '0' AND `id` = '$id' GROUP BY `req_no_rr` ORDER BY `id` DESC");
       if (mysqli_num_rows($result) > 0) {
           $upsql1 = mysqli_query($con, "UPDATE `pur_rate_request` SET `current_stage`='Raised',`next_stage`='Stage 1' WHERE `id`=" . $id);
       }

       $attach = $_FILES['pur_meet_attach']['name'];        
         
         foreach ($attach as $key => $attachment) {        

           if ($attachment) {

               $ext = pathinfo($_FILES['pur_meet_attach']['name'][$key], PATHINFO_EXTENSION);

               $pic_name = time() . rand(1000, 9999) . '.' . $ext;

               $attach_qry = mysqli_query($con, "INSERT INTO `prj_rate_rqst_chat`(`rate_req_id`,`chat_attach`) VALUES ('$id','$pic_name')");

               $upl = move_uploaded_file($_FILES["pur_meet_attach"]["tmp_name"][$key], 'uploads/quote_chat_document/' . $pic_name);
            }
            
         }  
       if ($upsql) {
           $deleteqry1 = mysqli_query($con, "DELETE from `pur_rate_request_materials` where `unique_id`='$_POST[unique_id]'");
           $cnt = count($_POST['material_id']);
           for ($i = 0;$i < $cnt;$i++) {
               $unique_id = $_POST['unique_id'];
               $material_id = $_POST['material_id'][$i];
               $specfn = mysqli_real_escape_string($con, $_POST['specfn'][$i]);
               $uom = mysqli_real_escape_string($con, $_POST['uom'][$i]);
               $qty = mysqli_real_escape_string($con, $_POST['qty'][$i]);
               $rate = mysqli_real_escape_string($con, $_POST['rate'][$i]);
               $amnt = mysqli_real_escape_string($con, $_POST['amnt'][$i]);
               $gst = mysqli_real_escape_string($con, $_POST['gst'][$i]);
               $gst_amnt = mysqli_real_escape_string($con, $_POST['gst_amnt'][$i]);
               $ttl_amnt = mysqli_real_escape_string($con, $_POST['ttl_amnt'][$i]);
               $lpp_amnt = mysqli_real_escape_string($con, $_POST['lpp_amnt'][$i]);
               $ins_qry = mysqli_query($con, "INSERT INTO `pur_rate_request_materials`(`material_id`, `specfn`, `uom`, `qty`, `rate`, `amnt`, `gst`, `gst_amnt`, `ttl_amnt`,`lpp_amnt` ,`unique_id`, `status`) VALUES ('$material_id', '$specfn', '$uom', '$qty', '$rate', '$amnt', '$gst', '$gst_amnt', '$ttl_amnt','$lpp_amnt', '$unique_id', '1')");
           }
       }
       if ($upsql) {
           $ins_qry = mysqli_query($con, "INSERT INTO `pur_rate_request_apprvl`(`rate_req_id`, `stage_name`, `dtls_msg`, `approved_by`, `created_on`,`ip_address`, `status`) VALUES ('$id', 'Raised', '','$req_rr_by_id', '$created_on','$ipaddress', '1')");
           $msg = "Rate Request Updated Successfully.";
           echo '<script type="text/javascript">location.href="mng_rate_rqst.php?msg=' . $msg . '"</script>';
           exit;
       }
   }
   ?>
<?php
   if (isset($_GET['id'])) {
       $id = $_GET['id'];
       $ftqry = mysqli_query($con, "SELECT x.*,y.`pname`,z.`fullname` FROM `pur_rate_request` x,`prj_project`y,`mstr_emp` z WHERE x.`prj_id`=y.`id`AND x.`req_rr_by_id`=z.`id` AND x.`id`=" . $id);
       $result = mysqli_fetch_object($ftqry);
   }
   ?>
<title><?php if (isset($_GET['id'])) {
   echo "Update Details :";
   } else {
   echo "Rate Request :";
   } ?> : Suryam Group</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<style>
   @media (min-width: 320px) and (max-width: 1199px) {
   .form-control{
   width: -webkit-fill-available;
   }
   }
</style>
<script type="text/javascript">
   if (window.history.replaceState) {
     history.replaceState(null, null, window.location.href);
   }
</script>
<script>
   $(document).ready(function() {
     var x = 2;
     var y = 2;
     var z = 2;
     $("#add_mtrl").click(function(e) {
       var prjtype = $('#prj_type').val();
       var prj = $("#prj_id").val();
       var subprj = $("#sub_prjct").val();
       var prno = $("#pr_number").val();             
       var reqtype = $("input[name=material_type]:checked").val();
   
       var data = localStorage.getItem("matrlIds");
   
   
       
        
        
      if(reqtype=='1'){
       $.ajax({
         url: "get_mtrls_rr.php",
         data: {p_id: prj,ptype:prjtype,subprj :subprj},
         type: 'POST',
         success: function(response) {  
           var resp = $.trim(response);
           $("#material_id" + y).html(resp);
           $("#material_id" + y).selectize({
             sortField: 'text'
           });
           y++;
         }
       });
     }else{
      $.ajax({
         url: "get_mtrls_rr.php",
         data: {prp_id: prj,prptype:prjtype,prno :prno,subprj :subprj},
         type: 'POST',
         success: function(response) {  
           var resp = $.trim(response);
           $("#material_id" + y).html(resp);
           $("#material_id" + y).selectize({
             sortField: 'text'
           });
           y++;
         }
       });
   
     }
       $('#nw_tbl > tbody:last-child').append(
         '<tr>' // need to change closing tag to an opening `<tr>` tag.
         +
         '<td style="width:20em;"> <select name="material_id[]" id="material_id' + x + '" data-id="' + x + '" class="form-control" onchange="setmatvalue(this,' + x + ');" required><option value="">--Select--</option></select></td>' +
         ' <td> <input type="text" name="specfn[]" id="specfn" placeholder="Specification" autocomplete="off" class="form-control" value=""></td>' +
         '<td> <input type="text" name="uom[]" id="uom' + x + '" placeholder="UOM" data-id="' + x + '" autocomplete="off" readonly class="form-control" value=""></td>' +
         '<td> <input type="text" name="qty[]" id="qty" placeholder="QTY" autocomplete="off" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" required="" class="form-control" value="" onkeyup="return getValues();"></td>' +
         '<td> <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="text" name="rate[]" id="rate" placeholder="Rate" autocomplete="off" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" required="" class="form-control" value="" onkeyup="return getValues();"></div></td>' +
         '<td> <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="text" name="amnt[]" id="amnt" placeholder="Amount" autocomplete="off" readonly class="form-control amnt" value="" onkeyup="return getValues();"></div></td>' +
         '<td> <select name="gst[]" id="gst" class="form-control" onchange="return getValues();" style="width: 75px;" required=""><option value="">--Select--</option><option value="0">0</option><option value="5">5</option><option value="12">12</option><option value="18">18</option> <option value="28">28</option> </select></td>' +
         '<td> <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="text" name="gst_amnt[]" id="gst_amnt" placeholder="GST Amount" autocomplete="off" readonly class="form-control gst_amnt" value=""></div></td>' +
         '<td> <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="text" name="ttl_amnt[]" id="ttl_amnt" placeholder="Total Amount" autocomplete="off" readonly class="form-control ttl_amnt" value=""></div></td>' +
         '<td> <input type="text" name="lpp_amnt[]" id="lpp_amnt' + x + '" placeholder="LPP Amount" data-id="' + x + '" autocomplete="off" readonly class="form-control" value="" readonly=""></td>' +
         '<td> <button type="button" class="btn btn-danger btn-xs" id="rmv"><strong>X</strong></button></td>' +
         '</tr>');
       x++;
       $("#material_id" + z).change(function() {
         var dataId = $(this).attr("data-id");
         var mtrl = $("#material_id" + dataId).val();
         //alert(mtrl);
         $.ajax({
           url: "get_mtrls_rr.php",
           data: {
             mtrl_id: mtrl,
             ptype:prjtype
           },
           type: 'POST',
           success: function(response) {
             var resp = $.trim(response);
             $("#uom" + dataId).val(resp);
           }
         });
        /* var array =[];
       $('select[name^="material_id"]').map(function() {
   //return $(this).val();
   array.push($(this).val());
   });*/
   var selectedOptions = $('select option:selected');
       $('select option').removeAttr('disabled');
       
   selectedOptions.each(function() {
   var value = this.value;
   if (value !== ''){           
   var id = $(this).parent('select[name*="material_id"]').prop('id');
   var options = $('select[name*="material_id"]:not(#' + id + ') option[value=' + value + ']');
   options.css('display', 'none');
   }
   }); 
   
   
   // localStorage.setItem("matrlIds", JSON.stringify(array));
   
       });
       $("#material_id" + z).change(function() {
         //alert("HELLO");
         var data_Id = $(this).attr("data-id");
         var mtrl_l = $("#material_id" + data_Id).val();
         // alert(data_Id);
         $.ajax({
           url: "get_lpp_rr.php",
           data: {
             mtrl_id_lpp: mtrl_l
           },
           type: 'POST',
           success: function(response) {
             var resp = $.trim(response);
             $("#lpp_amnt" + data_Id).val(resp);
           }
         });
       });
       z++;
     });
     $("#nw_tbl").on("click", "#rmv", function() {
       $(this).closest("tr").remove();
       // for calculation removal part
       var cal_sum = 0;
       var cal_gst = 0;
       var cal_grss = 0;
       $(".amnt").each(function() {
         cal_sum += +$(this).val();
       });
       $(".gst_amnt").each(function() {
         cal_gst += +$(this).val();
       });
       $(".ttl_amnt").each(function() {
         cal_grss += +$(this).val();
       });
       $(".sum_ttl_amnt").val(cal_sum.toFixed(2));
       $(".ttl_gst_amnt").val(cal_gst.toFixed(2));
       $(".final_amount").val(cal_grss.toFixed(2));
       // end
   
      /* var array =[];
       $('select[name^="material_id"]').map(function() {
   //return $(this).val();
   array.push($(this).val());
   });
   
   
   
    localStorage.setItem("matrlIds", JSON.stringify(array));*/
     });
   });
</script>
<script>
   $(document).ready(function() {
   
     $("#prj_type").change(function() {
       $('#lpp_amnt').val('');
       $('#uom').val('');
       var prjtype = $(this).val();
       if (prjtype != "") {
         $.ajax({
           url: "get_mtrls_rr.php",
           data: {
             p_type: prjtype
           },
           type: 'POST',
           success: function(response) {
             var resp = $.trim(response);
             $("#prj_id").html(resp);
             $("#prjID").val(prjtype);
             $('#material_id').closest('tr').nextAll('tr').remove();
             $('#material_id').selectize()[0].selectize.destroy();
             $('#material_id').html('');
             $("#sub_prjct").html('');
             $("#pr_number").html('');
           }
         });
       }
     });
     $("#prj_id").change(function() {
       $('#lpp_amnt').val('');
       $('#uom').val('');
       var prj = $(this).val();
      var prjtype = $('#prj_type').val();
       if (prjtype != "") {
         $.ajax({
           url: "get_mtrls_rr.php",
           data: {
             prj_type: prjtype,
             prj: prj
           },
           type: 'POST',
           success: function(response) {
             var resp = $.trim(response);
             $("#sub_prjct").html(resp);
             $("#prjID").val(prjtype);
             $('#material_id').closest('tr').nextAll('tr').remove();
             $('#material_id').selectize()[0].selectize.destroy();
             $('#material_id').html('');
              $('#sub_prjct').select2();
           }
         });
       }
     });
     
     $("#sub_prjct").change(function() {
       $('#lpp_amnt').val('');
       $('#uom').val('');
       var prjid = $('#prj_id').val();
       var prjtype = $("#prj_type").val();
       var subprj = $(this).val();
       if (prjid != "") {
         $.ajax({
           url: "get_mtrls_rr.php",
           data: {
             prjid: prjid,
             prptype: prjtype,
             subprj :subprj
           },
           type: 'POST',
           success: function(response) {
             var resp = $.trim(response);
             $("#pr_number").html(resp);
             $('#material_id').closest('tr').nextAll('tr').remove();
             $('#material_id').selectize()[0].selectize.destroy();
             $('#material_id').html('');
           }
         });
       }
     });
     $("#sub_prjct").change(function() {
       $('#lpp_amnt').val('');
       $('#uom').val('');
       $('#material_id').closest('tr').nextAll('tr').remove();
       $('#material_id').selectize()[0].selectize.destroy();
       $('#material_id').html('');
       //alert("HELLO");
       var prj = $('#prj_id').val();
       var prjtype = $('#prj_type').val();
       var subprj = $(this).val();
       if (prj != "") {
         $.ajax({
           url: "get_mtrls_rr.php",
           data: {
             p_id: prj,
             ptype: prjtype,
             subprj :subprj
           },
           type: 'POST',
           success: function(response) {
             var resp = $.trim(response);
             //console.log(resp);
             $("#material_id").html(resp);
             //$("#material_id").addOption(resp);
             $("#material_id").selectize({
               sortField: 'text'
             });
           }
         });
       }
     });
     
     $("#pr_number").change(function() {
       $('#lpp_amnt').val('');
       $('#uom').val('');
       $('#material_id').closest('tr').nextAll('tr').remove();
       $('#material_id').selectize()[0].selectize.destroy();
       $('#material_id').html('');
       //alert("HELLO");
       var prj = $('#prj_id').val();
       var prjtype = $('#prj_type').val();
       var prno = $(this).val();
        var subprj = $('#sub_prjct').val();
       if (prj != "") {
         $.ajax({
           url: "get_mtrls_rr.php",
           data: {
             prp_id: prj,
             prptype: prjtype,
             prno :prno,
             subprj :subprj
           },
           type: 'POST',
           success: function(response) { 
             var resp = $.trim(response);
             $("#material_id").html(resp);
             //$("#material_id").addOption(resp);
             $("#material_id").selectize({
               sortField: 'text'
             });
           }
         });
       }
     });
     
   //   $('#sub_prjct').select2({
   //               placeholder: "Select Sub project",
   //               minimumInputLength: 1,
   //               required: "Please select your starting point."
   //           });
   });
</script>
<script>
   $(document).ready(function() {
     $("#material_id").change(function() {
       //alert("HELLO");
       var mtrl = $(this).val();
       var prjtype = $('#prj_type').val();
       if (mtrl != "") {
         $.ajax({
           url: "get_mtrls_rr.php",
           data: {
             mtrl_id: mtrl,
             ptype: prjtype
           },
           type: 'POST',
           success: function(response) {
             var resp = $.trim(response);
             $("#uom").val(resp);
           }
         });
       }
       /*var array =[];
       $('select[name^="material_id"]').map(function() {
   //return $(this).val();
   array.push($(this).val());
   });
   
   
   
    localStorage.setItem("matrlIds", JSON.stringify(array));*/
     });
     
   });
</script>
<script>
   $(document).ready(function() {
     $("#material_id").change(function() {
       //alert("HELLO");
       var mtrl_l = $(this).val();
       if (mtrl_l != "") {
         $.ajax({
           url: "get_lpp_rr.php",
           data: {
             mtrl_id_lpp: mtrl_l
           },
           type: 'POST',
           success: function(response) {
             var resp = $.trim(response);
             $("#lpp_amnt").val(resp);
           }
         });
       }
     });
   });
</script>
<script>
   $(document).ready(function() {
     $("#currency_id").change(function() {
       var currency = $("#currency_id").val();
       if (currency == 'INR') {
         $(".currency").html('<i class="fa fa-rupee"></i>');
       } else if (currency == 'USD') {
         $(".currency").html('<i class="fa fa-usd"></i>');
       } else if (currency == 'EURO') {
         $(".currency").html('<i class="fa fa-euro"></i>');
       } else if (currency == 'GBP') {
         $(".currency").html('<i class="fa fa-gbp"></i>');
       } else if (currency == 'CNY') {
         $(".currency").html('<i class="fa fa-cny"></i>');
       } else if (currency == '') {
         $(".currency").html('<i class="fa fa-rupee"></i>');
       }
     });
     $("#sbmtrtrqst").click(function() {
       var prj_id = $("#prj_id").val();
       var mtrls = $("#mtrls").val();
       var supplier = $("#supplier").val();
       var location = $("#location").val();
       if (prj_id == '') {
         $('#prj_id-selectized').css("border", "2px solid #ec1313");
         alert("Select Project.");
         $('#prj_id-selectized').focus();
         return false;
       } else if (mtrls == '') {
         $('#prj_id').css("border", "1px solid #D3D3D3");
         $('#mtrls').css("border", "2px solid #ec1313");
         alert("Enter Materials.");
         $('#mtrls').focus();
         return false;
       } else if (supplier == '') {
         $('#prj_id,#mtrls').css("border", "1px solid #D3D3D3");
         $('#supplier').css("border", "2px solid #ec1313");
         alert("Enter Supplier Name.");
         $('#supplier').focus();
         return false;
       } else if (location == '') {
         $('#prj_id,#mtrls,#supplier').css("border", "1px solid #D3D3D3");
         $('#location').css("border", "2px solid #ec1313");
         alert("Enter Location.");
         $('#location').focus();
         return false;
       } else {
         return true;
       }
     })
   })
</script>
<script>
   function SUPLReq() {
     var reqSupl = $("input[name=supl_ex]:checked").val();
     if (reqSupl == '1') {
       $("#location").attr('readonly', 'readonly');
     } else {
       $("#location").removeAttr('readonly');
     }
   }
   
   function material() {
       
    $('#material_id').closest('tr').nextAll('tr').remove();
    $('#material_id').selectize()[0].selectize.destroy();
    $('#material_id').html('');
     
     var reqtype = $("input[name=material_type]:checked").val();
     if (reqtype == '1') {
       //$("#subproject").show();
       $("#prdetails").hide();
       var prj = $('#prj_id').val();
            var prjtype = $('#prj_type').val();
            var subprj = $("#sub_prjct").val();
              if (prj != "") {
                           $.ajax({
                             url: "get_mtrls_rr.php",
                             data: {
                               p_id: prj,
                               ptype: prjtype,
                               subprj :subprj,
                             },
                             type: 'POST',
                             beforeSend: function() {    
                                 $("#bind_mtrl").html('<h5 style="color:darkred;text-shadow: 20px;">Loading... Please Wait...</h5>');
                                 
                              },
                             success: function(response) {
                               var resp = $.trim(response);
                               if(resp==0){
                     
                                 $("#bind_mtrl").html('<div class="col-lg-12"><h4 style="color:darkred;text-shadow: 20px;">NO MATERIALS FOUND</h4></div>');
                              
                               } else {
                                  
                                  $("#choose_mat").html(resp);
                                  $("#bind_mtrl").html('');
                                  
                                  $("#choose_mat").selectize({
                                    sortField: 'text'
                                  });
                               }
                             }
                           });
                         }
     } else {
       $("#prdetails").show();
      // $("#subproject").hide();
     }
   }
   
   function setmatvalue(str, id)
   
   {
   
   var data=[];
   
   $('.item').each(function () {
   
   var mid=$(this).data('value');
   
   data.push(mid);
   
   });
   
   var sttr=str.value;
   
   var chckvl= findValueInArray(sttr,data);
   
   if(chckvl>1)
   
   { 
   
   $('#material_id'+id).siblings().css("border","2px solid #ec1313");
   
   alert('Duplicate value found! Please select another value.');
   
   $('#material_id'+id).closest('tr').remove();
   
   $('#material_id'+id).siblings().focus();
   
   return false;
   
   
   
   }
   
   else{
   
   $('#material_id'+id).siblings().css("border","1px solid #D3D3D3");
   
   return true;
   
   }
   
   
   
   
   
   }
   
   function findValueInArray(value,arr){
   
   var result = 0;
   
   
   
   for(var i=0; i<arr.length; i++){
   
   var name = arr[i];
   
   if(name == value){
   
   result =result+1;
   
   //break;
   
   }
   
   }
   
   
   
   return result;
   
   }
</script>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12">
            <h4 class="page-header alert-success p-3 text-center">
               <?php if (isset($_GET['id'])) {
                  echo "Update Details :";
                  } else {
                  echo "Rate Request :";
                  } ?>
               <span class="pull-right">
               <a href="mng_rate_rqst.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
               </span>
            </h4>
         </div>
      </div>
      <div class="row">
         <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <h6 class="fw-bolder text-danger">* Kindly don't refresh the page while submitting the form.</h6>
         </div>
      </div>
      <div class="row">
         <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
            <div class="col-lg-12 col-md-12 col-sm-12">
               <h5 class="fw-bolder border-bottom">Details:</h5>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <fieldset>
                  <div class="form-row mb-2">
                     <?php
                        $last_id_qry = mysqli_query($con, "SELECT `req_no_rr` FROM `pur_rate_request` WHERE `status`='1' ORDER BY `req_no_rr` DESC LIMIT 1;");
                        $count = mysqli_num_rows($last_id_qry);
                        if ($count >= 1) {
                            $get_last_id = mysqli_fetch_object($last_id_qry);
                            $req_auto_id = $get_last_id->req_no_rr;
                            $get_last = explode("/", $req_auto_id);
                            $inc_id = $get_last[1] + 1;
                        } else {
                            $inc_id = '1';
                        }
                        $req_no = 'RR/' . $inc_id;
                        ?>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="req_no_rr">REQ No.</label>
                           <input type="text" name="req_no_rr" id="req_no_rr" placeholder="REQ No." readonly="" autocomplete="off" class="form-control" value="<?php if (isset($_GET['id'])) {
                              echo $result->req_no_rr;
                              } else {
                              echo $req_no;
                              } ?>">
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="req_dte_rr">Date</label>
                           <input type="text" name="req_dte_rr" id="req_dte_rr" placeholder="Date" readonly="" autocomplete="off" class="form-control" value="<?php if (isset($_GET['id'])) {
                              echo $result->req_dte_rr;
                              } else {
                              echo date('d/m/Y');
                              } ?>">
                        </div>
                     </div>
                     <?php $rfqby = $_SESSION['ERP_SESS_FULLNAME']; ?>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="ltr_ctg_nm">REQ By :</label>
                           <input type="text" class="form-control" name="rfq_by_rr" id="rfq_by_rr" value="<?php echo $rfqby; ?>" readonly>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="prj_type">Project Type</label>
                           <select name="prj_type" class="form-control select2" id="prj_type" required="">
                              <?php
                                 if (isset($_GET['id'])) { ?>
                              <script>
                                 $("#prj_type").css("pointer-events", "none");
                              </script>
                              <?php
                                 
                                 $typ_t = mysqli_query($con, "SELECT prj_type as nw_id from mstr_rate_rqst_type WHERE id=" . $result->prj_type);
                                 //echo "SELECT prj_type as nw_id from mstr_rate_rqst_type WHERE id=".$result->prj_type;
                                 $typ_ftch = mysqli_fetch_object($typ_t);
                                 echo '<option value="' . $result->prj_type . '">' . $typ_ftch->nw_id . '</option>';
                                 } ?>
                              <?php if (!isset($_GET['id'])) { ?>
                              <option value="">--Select--</option>
                              <?php $typ = "SELECT * from mstr_rate_rqst_type WHERE status= '1' ";
                                 $typqry = mysqli_query($con, $typ);
                                 while ($typftch = mysqli_fetch_object($typqry)) { ?>
                              <?php echo "<option value='" . $typftch->id . "'>" . $typftch->prj_type . "</option>";
                                 } }?>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <!-- for binding purpose -->
                        <b>
                           <p style="color: darkred;" id="allocation"></p>
                        </b>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="prj_id">Project Name</label>
                           <select name="prj_id" id="prj_id" class="form-control select2">
                              <?php
                                 if (isset($_GET['id'])) {
                                     echo "<option value='" . $result->prj_id . "'>" . $result->pname . "</option>";
                                 }
                                 if (!isset($_GET['id'])) { ?>
                              <option value="">Select Project Name</option>
                              <?php
                                 } ?>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12"  id="subproject">
                        <div class="form-group">
                           <label for="sub_prjct">Sub Project</label>
                           <select name="sub_prjct" id="sub_prjct" class="form-control sub_prjct">
                              <?php
                                 if (isset($_GET['id'])) {
                                     echo "<option value='" . $result->sub_prjct . "'>" . $result->spname . "</option>";
                                 }
                                 if (!isset($_GET['id'])) { ?>
                              <option value="">Select Sub Project Name</option>
                              <?php
                                 } ?>
                           </select>
                        </div>
                     </div>
                     <?php
                        if (!isset($_GET['id'])) { ?>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <label>&nbsp;</label>
                        <fieldset class="form-group">
                           <div class="checkbox-inline p-0">
                              <label class="form-check-label">
                              <input type="radio" class="form-check-input" name="material_type" checked value="1" onClick="material();" checked> General
                              </label>
                           </div>
                           <div class="checkbox-inline p-0">
                              <label class="form-check-label">
                              <input type="radio" class="form-check-input" name="material_type" value="0" onClick="material();"> PR Wise
                              </label>
                           </div>
                        </fieldset>
                     </div>
                     <?php
                        } ?>
                     
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" style="display:none;" id="prdetails">
                        <div class="form-group">
                           <label for="prdetails">PR Number</label>
                           <select name="pr_number" id="pr_number" class="form-control select2">
                              <?php
                                 if (!isset($_GET['id'])) { ?>
                              <option value="">Select PR Number</option>
                              <?php
                                 } ?>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="mtrls">Materials</label>
                           <input type="text" name="mtrls" id="mtrls" placeholder="Materials" autocomplete="off" class="form-control" value="<?php if (isset($_GET['id'])) {
                              echo $result->mtrls;
                              } ?>">
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="">Currency</label>
                           <select name="currency_id" id="currency_id" class="form-control select2" required>
                              <option value="">--Select--</option>
                              <option value="INR">Indian Rupee (INR)</option>
                              <option value="USD">US Dollar (USD)</option>
                              <option value="EURO">Euro (Euro)</option>
                              <option value="GBP">British Pound (GBP)</option>
                              <option value="CNY">Chinese Yuan Renminbi (CNY)</option>
                           </select>
                        </div>
                     </div>
                     <!--<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <label>Supplier</label>
                        <fieldset class="form-group">
                           <div class="checkbox-inline p-0">
                              <label class="form-check-label">
                              <input type="radio" class="form-check-input" name="supl_ex" value="1" onClick="SUPLReq();"> Exist
                              </label>
                           </div>
                           <div class="checkbox-inline p-0">
                              <label class="form-check-label">
                              <input type="radio" class="form-check-input" name="supl_ex" value="0" onClick="SUPLReq();"> New
                              </label>
                           </div>
                        </fieldset>
                        </div>-->
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="supplier">Supplier Name</label>
                           <select name="supplier" id="supplier" class="form-control select2">
                            <option value=""> Supplier Name</option>
                            <?php $fetchemp = mysqli_query($con, "SELECT `id`,`supplier_name` FROM `pur_supplier` WHERE `status`='1' GROUP BY `supplier_name`");
                                while ($fetch = mysqli_fetch_object($fetchemp)) { ?>
                                    <option value="<?php echo $fetch->id; ?>">
                                    <?php echo $fetch->supplier_name; ?></option>
                            <?php
                                } ?>                            
                          </select>
                           <!--<input type="text" name="supplier" id="supplier" placeholder="Supplier Name" autocomplete="off" class="form-control" value="<?php if (isset($_GET['id'])) {
                              // echo $result->supplier;
                              } ?>">-->
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="location">Location</label>
                           <textarea name="location" id="location" placeholder="Location" autocomplete="off" class="form-control"><?php if (isset($_GET['id'])) {
                              echo $result->location;
                              } ?></textarea>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="location">Purchase Meet No.</label>
                           <input type="text" name="pur_meet_no" id="pur_meet_no" placeholder="Purchase Meet No." autocomplete="off" required class="form-control" value="<?php if (isset($_GET['id'])) {
                              echo $result->pur_meet_no;
                              } ?>">
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="location">Purchase Meet Serial No.</label>
                           <input type="text" name="pur_meet_sl_no" id="pur_meet_sl_no" placeholder="Purchase Meet Serial No." autocomplete="off" required class="form-control" value="<?php if (isset($_GET['id'])) {
                              echo $result->pur_meet_sl_no;
                              } ?>">
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="pur_meet_dt">Purchase Meet Date</label>
                           <div class="input-group date" id="id_0">
                              <input type="text" class="form-control" name="pur_meet_dt" id="pur_meet_dt" value="<?php if (isset($_GET['id'])) {
                              echo $result->pur_meet_dt;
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
                           <input type="file" name="pur_meet_attch[]" class="form-control" required="" multiple="">                           
                        </div>
                     </div>
                     
                  </div>
                  <?php if (isset($_GET['id'])) { ?>
                  <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id; ?>">
                  <?php
                     } ?>
                  <div class="table-responsive" style="overflow:visible;">
                     <table class="table table-bordered"id="nw_tbl">
                        <thead>
                           <tr class="bg-dark">
                              <th>Materials</th>
                              <th>Spec</th>
                              <th>UOM</th>
                              <th>QTY</th>
                              <th>Rate</th>
                              <th>Amount</th>
                              <th>GST %</th>
                              <th>GST Amount</th>
                              <th>Total Amount</th>
                              <th>LPP Amount</th>
                              <th>Operation</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php if (!isset($_GET['id'])) { ?>
                           <tr>
                              <td style="width:20em;">
                                 <select name="material_id[]" id="material_id" class="form-control" onchange="setmatvalue(this);" required>
                                    <option value="">--Select--</option>
                                 </select>
                              </td>
                              <td> <input type="text" name="specfn[]" id="specfn" placeholder="Specification" autocomplete="off" class="form-control" value=""></td>
                              <td> <input type="text" name="uom[]" id="uom" placeholder="UOM" autocomplete="off" readonly class="form-control" value=""></td>
                              <td> <input type="text" name="qty[]" id="qty" placeholder="QTY" autocomplete="off" required="" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control" value="" onkeyup="return getValues();"></td>
                              <td>
                                 <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="text" name="rate[]" id="rate" placeholder="Rate" autocomplete="off" required="" class="form-control" value="" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" onkeyup="return getValues();"></div>
                              </td>
                              <td>
                                 <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="text" name="amnt[]" id="amnt" placeholder="Amount" autocomplete="off" readonly class="form-control amnt" value="" onkeyup="return getValues();"></div>
                              </td>
                              <td>
                                 <select name="gst[]" id="gst" class="form-control" onchange="return getValues();" style="width: 75px;" required="">
                                    <option value="">--Select--</option>
                                    <option value="0">0</option>
                                    <option value="5">5</option>
                                    <option value="12">12</option>
                                    <option value="18">18</option>
                                    <option value="28">28</option>
                                 </select>
                              </td>
                              <td>
                                 <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="text" name="gst_amnt[]" id="gst_amnt" placeholder="GST Amount" autocomplete="off" readonly class="form-control gst_amnt" value=""></div>
                              </td>
                              <td>
                                 <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="text" name="ttl_amnt[]" id="ttl_amnt" placeholder="Total Amount" autocomplete="off" readonly class="form-control ttl_amnt" value=""></div>
                              </td>
                              <td> <input type="text" name="lpp_amnt[]" id="lpp_amnt" placeholder="LPP Amount" autocomplete="off" readonly class="form-control" value="" readonly=""></td>
                              <td> <button type="button" class="btn btn-primary btn-xs" id="add_mtrl"><strong>+</strong></button></td>
                           </tr>
                           <?php
                              } ?>
                           <?php if (isset($_GET['id'])) {
                              $sql_fetchs = mysqli_query($con, "SELECT x.*,y.`material_name` FROM `pur_rate_request_materials` x,`prj_material` y WHERE x.`material_id`=y.`id` AND x.`unique_id`=" . $result->unique_id);
                              $k = 1;
                              $i = 550;
                              // $fetchs = mysqli_fetch_object($sql_fetchs);
                              while ($fetch = mysqli_fetch_object($sql_fetchs)) { ?>
                           <tr>
                              <td>
                                 <select name="material_id[]" id="material_id<?php echo $i; ?>" class="form-control">
                                    <?php echo "<option value='" . $fetch->material_id . "'>" . $fetch->material_name . "</option>"; ?>
                                    <!--<option value="">--Select--</option>-->
                                    <?php
                                       /*$project_ref_id = $result->prj_id;
                                                                        $sqll = "SELECT  DISTINCT(z.`material_name`)as `mtrl_nm`,z.`id`  FROM `prj_order` x,`prj_material_info` y,`prj_material` z WHERE x.`project_name`='$project_ref_id' AND x.`id` =y.`project_id` AND y.`material_name` = z.`id`";
                                                                        $ress = mysqli_query($con, $sqll);
                                                                        while ($row = mysqli_fetch_object($ress)) {
                                                                          echo "<option value='" . $row->id . "'>" . $row->mtrl_nm . "</option>";
                                                                        }*/
                                       ?>
                                 </select>
                              </td>
                              <td> <input type="text" name="specfn[]" id="specfn<?php echo $i; ?>" placeholder="Specification" autocomplete="off" class="form-control" value="<?php echo $fetch->specfn; ?>"></td>
                              <td> <input type="text" name="uom[]" id="uom<?php echo $i; ?>" placeholder="UOM" autocomplete="off" readonly class="form-control" value="<?php echo $fetch->uom; ?>"></td>
                              <td> <input type="text" name="qty[]" id="qty<?php echo $i; ?>" placeholder="QTY" autocomplete="off" required="" class="form-control" value="<?php echo $fetch->qty; ?>" onkeyup="return getValues();"></td>
                              <td>
                                 <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="text" name="rate[]" id="rate<?php echo $i; ?>" placeholder="Rate" autocomplete="off" required="" class="form-control" value="<?php echo $fetch->rate; ?>" onkeyup="return getValues();"></div>
                              </td>
                              <td>
                                 <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="text" name="amnt[]" id="amnt<?php echo $i; ?>" placeholder="Amount" autocomplete="off" readonly class="form-control amnt" value="<?php echo $fetch->amnt; ?>" onkeyup="return getValues();"></div>
                              </td>
                              <td>
                                 <select name="gst[]" id="gst<?php echo $i; ?>" class="form-control" onchange="return getValues();" style="width: 75px;" required="">
                                    <?php echo "<option value='" . $fetch->gst . "'>" . $fetch->gst . "</option>"; ?>
                                    <option value="">--Select--</option>
                                    <option value="0">0</option>
                                    <option value="5">5</option>
                                    <option value="12">12</option>
                                    <option value="18">18</option>
                                    <option value="28">28</option>
                                 </select>
                              </td>
                              <td>
                                 <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="text" name="gst_amnt[]" id="gst_amnt<?php echo $i; ?>" placeholder="GST Amount" autocomplete="off" readonly class="form-control gst_amnt" value="<?php echo $fetch->gst_amnt; ?>"></div>
                              </td>
                              <td>
                                 <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="text" name="ttl_amnt[]" id="ttl_amnt<?php echo $i; ?>" placeholder="Total Amount" autocomplete="off" readonly class="form-control ttl_amnt" value="<?php echo $fetch->ttl_amnt; ?>"></div>
                              </td>
                              <td> <input type="text" name="lpp_amnt[]" id="lpp_amnt<?php echo $i; ?>" placeholder="LPP Amount" autocomplete="off" readonly class="form-control" value="<?php echo $fetch->lpp_amnt; ?>" readonly=""></td>
                              <td><?php if ($k > 1) { ?>
                                 <button type="button" class="btn btn-danger btn-xs" id="rmv"><strong>X</strong></button>
                                 <?php
                                    } else { ?>
                                 <button type="button" class="btn btn-primary btn-xs" id="add_mtrl"><strong>+</strong></button>
                                 <?php
                                    } ?>
                              </td>
                           </tr>
                           <script>
                              $(document).ready(function() {
                                $("#material_id<?php echo $i; ?>").change(function() { //alert("HELLO");
                                  var mtrl = $(this).val();
                                  if (mtrl != "") {
                                    $.ajax({
                                      url: "get_mtrls_rr.php",
                                      data: {
                                        mtrl_id: mtrl
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                        var resp = $.trim(response);
                                        $("#uom<?php echo $i; ?>").val(resp);
                                      }
                                    });
                                  }
                                });
                              });
                           </script>
                           <script>
                              $(document).ready(function() {
                                $("#material_id<?php echo $i; ?>").change(function() {
                                  //alert("HELLO");
                                  var mtrl_l = $(this).val();
                                  if (mtrl_l != "") {
                                    $.ajax({
                                      url: "get_lpp_rr.php",
                                      data: {
                                        mtrl_id_lpp: mtrl_l
                                      },
                                      type: 'POST',
                                      success: function(response) {
                                        var resp = $.trim(response);
                                        $("#lpp_amnt<?php echo $i; ?>").val(resp);
                                      }
                                    });
                                  }
                                });
                              });
                           </script>
                           <?php $k++;
                              $i++;
                              }
                              } ?>
                        </tbody>
                     </table>
                  </div>
                  <script>
                     function getValues() {
                       var gst = 0;
                       var obj = document.getElementsByTagName("*");
                       for (var i = 0; i < obj.length; i++) {
                         if (obj[i].name == "qty[]") {
                           var qty = obj[i].value;
                         }
                         if (obj[i].name == "rate[]") {
                           var rate = obj[i].value;
                         }
                         if (obj[i].name == "gst[]") {
                           var gst = obj[i].value;
                         }
                         if (obj[i].name == "amnt[]") {
                           if (qty > 0 && rate > 0) {
                             obj[i].value = (qty * rate).toFixed(2);
                             var amount = obj[i].value;
                           } else {
                             obj[i].value = 0;
                           }
                         }
                         if (obj[i].name == "gst_amnt[]") {
                           if (amount > 0 && gst > 0) {
                             obj[i].value = (amount * gst / 100).toFixed(2);
                             var amount_g = obj[i].value;
                           } else {
                             obj[i].value = 0;
                           }
                         }
                         if (obj[i].name == "ttl_amnt[]") {
                           if (rate > 0 && amount_g > 0 && gst > 0) {
                             obj[i].value = (parseFloat(amount) + parseFloat(amount_g));
                             // var amount_g = obj[i].value;
                           } else if (rate > 0 && gst == 0) {
                             obj[i].value = amount;
                           } else {
                             obj[i].value = 0;
                           }
                         }
                       }
                     }
                  </script>
                  <div class="mt-2">
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="sum_ttl_amnt">Sum Total Amount</label>
                           <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="text" name="sum_ttl_amnt" id="sum_ttl_amnt" placeholder="Sum Total Amount" readonly="" autocomplete="off" class="form-control sum_ttl_amnt" value="<?php if (isset($_GET['id'])) {
                              echo $result->sum_ttl_amnt;
                              } ?>"></div>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="ttl_gst_amnt">Total GST Amount</label>
                           <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="text" name="ttl_gst_amnt" id="ttl_gst_amnt" placeholder="Total GST Amount" readonly="" autocomplete="off" class="form-control ttl_gst_amnt" value="<?php if (isset($_GET['id'])) {
                              echo $result->ttl_gst_amnt;
                              } ?>"></div>
                        </div>
                     </div>
                     <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="final_amount">Final Amount</label>
                           <div class="input-group"><span class="input-group-addon currency"><i class="fa fa-rupee"></i></span><input type="text" name="final_amount" id="final_amount" placeholder="Final Amount" readonly="" autocomplete="off" class="form-control final_amount" value="<?php if (isset($_GET['id'])) {
                              echo $result->final_amount;
                              } ?>"></div>
                        </div>
                     </div>
                  </div>
                  <script>
                     $(document).on("keyup", "input[type='text']", function() { //input type added due to multiple field key up......
                       var cal_sum = 0;
                       var cal_gst = 0;
                       var cal_grss = 0;
                       $(".amnt").each(function() {
                         cal_sum += +$(this).val();
                       });
                       $(".gst_amnt").each(function() {
                         cal_gst += +$(this).val();
                       });
                       $(".ttl_amnt").each(function() {
                         cal_grss += +$(this).val();
                       });
                       if (cal_grss > 100000) {
                         alert('Rate Request amount is not more than 1 Lakh');
                         $("#sbmtrtrqst").attr('disabled', 'disabled');
                       } else {
                         $("#sbmtrtrqst").removeAttr('disabled');
                       }
                       $(".sum_ttl_amnt").val(cal_sum.toFixed(2));
                       $(".ttl_gst_amnt").val(cal_gst.toFixed(2));
                       $(".final_amount").val(cal_grss.toFixed(2));
                     });
                  </script>
                  <script>
                     $(document).on("change", "select", function() {
                       var cal_gst = 0;
                       var cal_grss = 0;
                       $(".gst_amnt").each(function() {
                         cal_gst += +$(this).val();
                       });
                       $(".ttl_amnt").each(function() {
                         cal_grss += +$(this).val();
                       });
                       if (cal_grss > 100000) {
                         alert('Rate Request amount is not more than 1 Lakh');
                         $("#sbmtrtrqst").attr('disabled', 'disabled');
                       } else {
                         $("#sbmtrtrqst").removeAttr('disabled');
                       }
                       $(".ttl_gst_amnt").val(cal_gst.toFixed(2));
                       $(".final_amount").val(cal_grss.toFixed(2));
                     });
                  </script>
                  <div class="mt-2">
                     <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="transrport">Transportation</label>
                           <input type="text" name="transrport" id="transrport" placeholder="Transportation" autocomplete="off" class="form-control " value="<?php if (isset($_GET['id'])) {
                              echo $result->transrport;
                              } ?>">
                        </div>
                     </div>
                     <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="pay_terms">Pay Terms</label>
                           <input type="text" name="pay_terms" id="pay_terms" placeholder="Pay Terms" autocomplete="off" class="form-control " value="<?php if (isset($_GET['id'])) {
                              echo $result->pay_terms;
                              } ?>">
                        </div>
                     </div>
                     <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="dlvry_schdle">Delivery Schedule</label>
                           <input type="text" name="dlvry_schdle" id="dlvry_schdle" placeholder="Delivery Schedule" autocomplete="off" class="form-control " value="<?php if (isset($_GET['id'])) {
                              echo $result->dlvry_schdle;
                              } ?>">
                        </div>
                     </div>
                     <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="others">Others</label>
                           <input type="text" name="others" id="others" placeholder="Others" autocomplete="off" class="form-control " value="<?php if (isset($_GET['id'])) {
                              echo $result->others;
                              } ?>">
                        </div>
                     </div>
                     <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="others">Remark</label>
                           <textarea name="remark" id="remark" placeholder="Remark" autocomplete="off" class="form-control "><?php if (isset($_GET['id'])) {
                              echo $result->remark;
                              } ?></textarea>
                        </div>
                     </div>
                  </div>
               </fieldset>
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <input type="submit" name="<?php if (isset($_GET['id'])) {
                     echo "upsbmtrtrqst";
                     } else {
                     echo "sbmtrtrqst";
                     } ?>" id="sbmtrtrqst" value="<?php if (isset($_GET['id'])) {
                     echo "UPDATE";
                     } else {
                     echo "SUBMIT";
                     } ?>" class="btn btn-success mb-2 pull-right">
               </div>
            </div>
         </form>
      </div>
   </section>
</div>
<!-- /#page-wrapper -->
<?php require_once ('../../new_footer.php'); ?>