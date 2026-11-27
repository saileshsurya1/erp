<?php 
    require_once('../auth.php');
    require_once('../authadmin.php');
    require_once('../config.php');
    include('../approvalmatrixfunction.php');
    include('payfunction.php');
    require_once '../new_header.php' ?>
    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <title>Manage Payment Request : Suryam Group</title>
<script>
    $(document).ready(function() {
        $('#data_Tbl').DataTable({
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'csv'
                },
                {
                    extend: 'excel'
                }
            ]
        });
        $('#data_Tbl2').DataTable({
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'csv'
                },
                {
                    extend: 'excel'
                }
            ]
        });
        $('#data_Tbl3').DataTable({
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'csv'
                },
                {
                    extend: 'excel'
                }
            ]
        });
    });
</script>
<style type="text/css">
  .toggles {
    display: flex;
    flex-direction: column;
    position: absolute;
    background: #efefef;
    min-width: 200px;
    padding: 10px 20px;
    border-radius: 10px;
    right: 0;
    box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
    }
    .dropdown_table1{
    right: 0;
    padding: 0;
    box-shadow: unset;
    border: unset;
    top: 60px;
    position: absolute;
    z-index: 9999;
    display: none;
    }   
    .dropdown_table1.open{
    display:block;
    }
    #listing_tableID th,
    #listing_tableID td {
    display: none;
    }
    #listing_tableID th.actv,
    #listing_tableID td.actv {
    display: table-cell;
    }
     .dataTables_wrapper .dataTables_paginate .paginate_button {
    box-sizing: border-box;
    display: inline-block;
    min-width: 1.5em;
    padding:0px !important;
    margin-left: 2px;
    text-align: center;
    cursor: pointer;
    color: #333 !important;
    border: 1px solid transparent;
    border-radius: 2px;
</style>
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <li class="active"><a href="#listing_reqtab" data-toggle="tab" aria-expanded="true">ALL Request</a></li>
                                <li class=""><a href="#tab-info-2" data-toggle="tab" aria-expanded="false">Approved</a></li>
                                <li class=""><a href="#tab-info-3" data-toggle="tab" aria-expanded="false">Reject</a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">My Payment Requests</h5>
                            <marquee>
                                <p class="mb-0 text-danger">My Payment Requests</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <a onClick='javascript:location.href="addpayrequest.php"' class="btn btn-primary btn-xs fw-bolder">ADD PAYMENT REQUEST</a>
                                <a onClick='javascript:location.href="mngpayrequest.php"' class="btn btn-primary btn-xs fw-bolder">ALL PAYMENT REQUEST</a>
                                <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <!------------------- ALL Request ------------------->
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="tab-content" id="filterdata">
                                    <table class="table table-striped table-bordered table-hover w-100" id="data_Tbl">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="sn sorting">#</th>
                                                <th class="sn sorting">Organisation Name </th>
                                                <th class="text-center rwqno sorting">Request For</th>
                                                <th class="text-center pi sorting">Request Number</th>
                                                <th class="invoicenum sorting">Request Date</th>
                                                <th class="text-center piinvoicedate sorting">Request Amount</th>
                                                <th class="text-center status sorting">Request By</th>
                                                <th class="text-center platform sorting">Creditor Name</th>
                                                <th class="text-center engineversion sorting">Project Name</th>
                                                <th class="text-center operations sorting">Status</th>
                                                <th class="text-center viewp sorting">Status Details</th>
                                                <th>Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $result = mysqli_query($con,"SELECT x.*, x.id as reqid, y.fullname, z.* FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`reqbyid`='$_SESSION[ERP_SESS_ID]' AND x.`status`='1' ORDER BY x.`id` DESC");
                                                
                                                $i = 1;
                                                while($fetch=mysqli_fetch_object($result))
                                                {
                                                    $stat = $fetch->payreq_status;
                                                    $requestfor = $fetch->payreqfor;
                                                 // get creditor name
                                                 if ($requestfor == "Supplier") {
                                                   $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthsplr = mysqli_fetch_object($splrqr);
                                                   $cre_to = $fthsplr->supplier_name;
                                                   $prjname = $fthsplr->pname;
                                                   if($fetch->organisation_id == '0'){
                                                        $po_num = $fthsplr->po_num;
                                                        $organisation_id = getDtls($con,'org_id','prj_po_order','po_no',$po_num);
                                                   }else{
                                                        $organisation_id = $fetch->organisation_id;
                                                   }
                                                   $url = 'finance/payapproval_supplier.php';
                                                 }elseif ($requestfor == "Vendor") {
                                                   $jobreqdtls = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `jon`='$fetch->order_num'");
                                                   $jobdtls = mysqli_fetch_object($jobreqdtls);
                                                   $job_type = $jobdtls->joborder_type;
                                                   if($job_type == 1){
                                                     $bmstable = 'prj_sub_bms';
                                                   }elseif($job_type == 2 || $job_type == 3){
                                                     $bmstable = 'prj_sub_bms_rate';
                                                   }
                                                   $vnqr = mysqli_query($con, "SELECT x.*,y.*,z.vendor_name,a.pname,b.spname,c.sub_bms FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `prj_vendor` z, `prj_project` a, `prj_subproject` b, $bmstable c WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND y.`bmsid`=c.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthvndrs = mysqli_fetch_object($vnqr);
                                                   $cre_to = $fthvndrs->vendor_name;
                                                   $prjname = $fthvndrs->pname;
                                                   if($fetch->organisation_id == '0'){
                                                        $organisation_id = getDtls($con,'orgn','prj_joborder_req','jon',$fetch->order_num);
                                                   }else{
                                                        $organisation_id = $fetch->organisation_id;
                                                   }
                                                   $url = 'finance/payapproval_vendor.php';
                                                 }elseif ($requestfor == "Transporter") {
                                                   $tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthtrns = mysqli_fetch_object($tnsprtqr);
                                                   $cre_to = $fthtrns->transport_name;
                                                   $prjname = $fthtrns->pname;
                                                   if($fetch->organisation_id == '0'){
                                                        $po_num = $fthtrns->po_no;
                                                        $organisation_id = getDtls($con,'org_id','prj_po_order','po_no',$po_num);
                                                   }else{
                                                        $organisation_id = $fetch->organisation_id;
                                                   }
                                                   $url = 'finance/payapproval_transporter.php';
                                                 }elseif ($requestfor == "GST") {
                                                   $cre_to = "Not Available";
                                                   $prjname = "Not Available";
                                                   $organisation_id = getDtls($con,'orgnstn','fin_payment_request_gst','payreq_id',$fetch->pay_request_id);
                                                    $url = 'finance/payapproval_gst.php';
                                                 }elseif ($requestfor == "Withdraw") {
                                                   $cre_to = "Not Available";
                                                   $prjname = "Not Available";
                                                   $organisation_id = $fetch->organisation_id;
                                                   $url = 'finance/payapproval_withdraw.php';
                                                 }elseif ($requestfor == "Collection") {
                                                   $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthcln = mysqli_fetch_object($clnqr);
                                                   $cre_to = $fthcln->companynm;
                                                   $prjname = "Not Available";
                                                   $organisation_id = $fetch->organisation_id;
                                                   $url = 'finance/payapproval_collection.php';
                                                 }elseif ($requestfor == "Rent") {
                                                   $cre_to = "Show In View Section";
                                                   $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthtrns = mysqli_fetch_object($rentprtqr);
                                                   $prjname = $fthtrns->pname;
                                                   $organisation_id = $fetch->organisation_id;
                                                    $url = 'finance/payapproval_rent.php';
                                                 }elseif ($requestfor=="Operator"){
                                                   $cre_to = "Operator";
                                                   $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$fetch->sub_prj'");
                                                   $fthtrns = mysqli_fetch_object($prjqry);
                                                   $prjname = $fthtrns->spname;
                                                   $organisation_id = $fetch->organisation_id;
                                                   $url = 'finance/payapproval_operator.php';
                                                 }elseif ($requestfor == "Others") {
                                                   $othrqr = mysqli_query($con, "SELECT x.*,z.pname,y.subtypenm FROM `fin_payment_request_others` x,`prj_project` z, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id`AND x.`prjid`= z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthothr = mysqli_fetch_object($othrqr);
                                                   if ($fthothr->prtclr != 0) {
                                                     $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$fthothr->othrhead'");
                                                     $res = mysqli_fetch_object($sql);
                                                     $lnkwith=$res->lnkwith;
                                                     $col_nm=$res->col_nm;
                                                
                                                     $prclrid = $fthothr->prtclr;
                                                     $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
                                                     $fthprtclr = mysqli_fetch_object($gtprtclr);
                                                    $cre_to = $fthprtclr->$col_nm;
                                                   }
                                                   else {
                                                     $cre_to = "Not Available";
                                                   }
                                                  $prjname = $fthothr->pname ? $fthothr->pname : "Not Available";
                                                  $organisation_id = $fetch->organisation_id;
                                                   $url = 'finance/payapproval_others.php';
                                                }
                                                $organ_name = getDtls($con,'organisation','prj_organisation','id',$organisation_id);//get organisation name
                                            if ($fetch->payreqfor == "Others") {?>
                                            <tr class="bg-org">
                                                <?php }else{?>
                                            <tr>
                                                <?php }?>
                                                <td class="sn"><?php echo $i; ?></td>
                                                <td class="sn"><?php echo $organ_name ;?></td>
                                                <td class="rwqno"><?php echo $fetch->payreqfor; ?></td>
                                                <td class="pi">
                                                    <?php 
                                                        if ($fetch->is_multiple_prnum == 0) {
                                                          echo $fetch->pr_num;
                                                        }
                                                        else {
                                                          $prnums = explode('#', $fetch->pr_num);
                                                          echo $prnums[0].' - '.end($prnums);
                                                        }?>
                                                </td>
                                                <td class="invoicenum"><?php echo $fetch->payreqdt; ?></td>
                                                
                                                <td class="piinvoicedate"><?php echo "&#8377; ".$fetch->payreq_amt; ?></td>
                                                <td class="status"><?php echo $fetch->fullname; ?></td>
                                                <td class="platform"><?php echo $cre_to; ?></td>
                                                <td class="engineversion"><?php echo $prjname; ?></td>
                                                 <?php if($fetch->payreqfor == "Vendor" || $fetch->payreqfor == "Supplier"){?>
                                           <td style="font-weight: bolder; vertical-align: middle;">
                                              <?php 
                                                   $getmenuid = mysqli_query($con, "SELECT * FROM master_menu WHERE menu_link LIKE '".$url."'");
                                                 
                                                   $getmenid = mysqli_fetch_object($getmenuid);
                                                 
                                                   $menuid = $getmenid->id;
                                                 
                                                   $currentapprovalstage = $fetch->current_aprvl_stage;
                                                 
                                                   $totalapprovalstage = $fetch->total_aprv_stage;
                                                 
                                                   $nextapprovalstage = $fetch->nxt_aprvl_stage;
                                                 
                                                   $array =  payliststatus($con,$menuid,$request, $stat,$currentapprovalstage,$totalapprovalstage,$nextapprovalstage);
                                                 
                                                   $status = $array[0];
                                                 
                                                   $color = $array[1];
                                                 
                                                 ?>
                                              <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                           </td>
                                           <td>
                                              <?php 
                                                 $stat = $fetch->payreq_status;
                                                 
                                                 if($stat == 3 || $stat == 4 || $stat == 6 ){
                                                 
                                                    if($stat == 3){
                                                 
                                                      $status = 'Recheck';
                                                 
                                                    }
                                                 
                                                    if($stat == 4){
                                                 
                                                      $status = 'Hold';
                                                 
                                                    }
                                                 
                                                    if($stat == 6){
                                                 
                                                      $status = 'Reject';
                                                 
                                                    }
                                                 
                                                    $emp_msg = mysqli_query($con,"SELECT * FROM fin_payreq_aprvl_msg WHERE payreqid = '".$fetch->pay_request_id."' ORDER BY id DESC limit 1");
                                                 
                                                      $fetchmsg_id = mysqli_fetch_object($emp_msg);
                                                 
                                                      $empappid_msg = $fetchmsg_id->stat_msg_by;
                                                 
                                                      $empdtlsqry = mysqli_query($con,"SELECT * FROM mstr_emp WHERE id = '".$empappid_msg."'");
                                                 
                                                      $fetchempdtls = mysqli_fetch_object($empdtlsqry);
                                                 
                                                      $emparray = $fetchempdtls->fullname;
                                                 
                                                    $data = $status.' BY '.$emparray;
                                                 
                                                 }else{ 
                                                 
                                                   $request = $fetch->payreqfor;
                                                 
                                                   if($request == 'Vendor'){
                                                 
                                                        $url = 'finance/payapproval_vendor.php';
                                                 
                                                     }elseif($request == 'Supplier'){
                                                 
                                                        $url = 'finance/payapproval_supplier.php';
                                                 
                                                     }elseif($request == 'Transporter'){
                                                 
                                                        $url = 'finance/payapproval_transporter.php';
                                                 
                                                     }elseif($request == 'Rent'){
                                                 
                                                        $url = 'finance/payapproval_rent.php';
                                                 
                                                     }elseif($request == 'Others'){
                                                 
                                                        $url = 'finance/payapproval_others.php';
                                                 
                                                     }elseif($request == 'GST'){
                                                 
                                                        $url = 'finance/payapproval_gst.php';
                                                 
                                                     }elseif($request == 'Withdraw'){
                                                 
                                                        $url = 'finance/payapproval_withdraw.php';
                                                 
                                                     }elseif($request == 'Collection'){
                                                 
                                                        $url = 'finance/payapproval_collection.php';
                                                 
                                                     }elseif($request == 'Operator'){
                                                 
                                                        $url = 'finance/payapproval_operator.php';
                                                 
                                                     }
                                                 
                                                  $getmenuid = mysqli_query($con, "SELECT * FROM master_menu WHERE menu_link LIKE '".$url."'");
                                                 
                                                  $getmenid = mysqli_fetch_object($getmenuid);
                                                 
                                                  $menuid = $getmenid->id;
                                                 
                                                  $currentapprovalstage = $fetch->current_aprvl_stage;
                                                 
                                                  $totalapprovalstage = $fetch->total_aprv_stage;
                                                 
                                                  $nextapprovalstage = $fetch->nxt_aprvl_stage;
                                                 
                                                  $data =  payliststatuswith($con,$menuid,$request, $stat,$currentapprovalstage,$totalapprovalstage,$nextapprovalstage);
                                                 
                                                 }
                                                 
                                                 ?>
                                              <p><?php echo $data; ?></p>
                                           </td>
                                           <?php }else{?>
                                           <td style="font-weight: bolder; vertical-align: middle;">
                                              <?php 
                                                 $stat = $fetch->payreq_status;
                                                 
                                                 if ($stat == 1) {
                                                 
                                                   echo "<span style='color: #0f6d69;'>Request Raised</span>";
                                                 
                                                 }
                                                 
                                                 else if ($stat == 2) {
                                                 
                                                   echo "<span style='color: #305837bf;'>Awaiting Approval</span>";
                                                 
                                                 }
                                                 
                                                 else if ($stat == 3) {
                                                 
                                                   echo "<span style='color: #10e034f7;'>Approved</span>";
                                                 
                                                 }
                                                 
                                                 else if ($stat == 4) {
                                                 
                                                   echo "<span style='color: #9da706;'>Hold</span>";
                                                 
                                                 }
                                                 
                                                 else if ($stat == 5) {
                                                 
                                                   echo "<span style='color: #af750b;'>Object</span>";
                                                 
                                                 }
                                                 
                                                 else {
                                                 
                                                   echo "<span style='color: #ff0000f7;'>Reject</span>";
                                                 
                                                 }
                                                 
                                                 ?>
                                           </td>
                                           <td>
                                              <?php 
                                                 $stat = $fetch->payreq_status;
                                                 
                                                 $current_aprvl_stage = $fetch->current_aprvl_stage;
                                                 
                                                 $total_aprv_stage = $fetch->total_aprv_stage;
                                                 
                                                 $nxt_aprvl_stage = $fetch->nxt_aprvl_stage;
                                                 
                                                 if($fetch->payreqfor == 'Supplier'){
                                                 
                                                   $requestamount = $fetch->payreq_amt;
                                                 
                                                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_supplier` WHERE `minamt` < '".$requestamount."' AND `maxamt` > '".$requestamount."'");
                                                 
                                                   $se = mysqli_num_rows($maxamount);
                                                 
                                                   if($se > 0){
                                                 
                                                     if($stat == 1 || $stat == 2){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_supplier` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$nxt_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                     }elseif($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_supplier` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$current_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 4){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 5){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='5'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 6){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='6'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Reject By ".$empdeta['fullname']."</span>";
                                                 
                                                     }
                                                 
                                                   }else{
                                                 
                                                     echo "<span style='color: #0f6d69;'>No One Assign For this stage</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'Transporter'){
                                                 
                                                   $requestamount = $fetch->payreq_amt;
                                                 
                                                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_transporter` WHERE `minamt` < '".$requestamount."' AND `maxamt` > '".$requestamount."'");
                                                 
                                                   $se = mysqli_num_rows($maxamount);
                                                 
                                                   if($se > 0){
                                                 
                                                     if($stat == 1 || $stat == 2){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_transporter` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$nxt_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                     }elseif($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_transporter` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$current_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 4){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 5){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='5'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 6){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='6'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Reject By ".$empdeta['fullname']."</span>";
                                                 
                                                     }
                                                 
                                                   }else{
                                                 
                                                     echo "<span style='color: #0f6d69;'>No One Assign For this stage</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'Vendor'){
                                                 
                                                   $requestamount = $fetch->payreq_amt;
                                                 
                                                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_vendor` WHERE `minamt` < '".$requestamount."' AND `maxamt` > '".$requestamount."'");
                                                 
                                                   $se = mysqli_num_rows($maxamount);
                                                 
                                                   if($se > 0){
                                                 
                                                     if($stat == 1 || $stat == 2){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_vendor` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$nxt_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                     }elseif($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_vendor` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$current_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 4){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 5){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='5'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 6){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='6'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Reject By ".$empdeta['fullname']."</span>";
                                                 
                                                     }
                                                 
                                                   }else{
                                                 
                                                     echo "<span style='color: #0f6d69;'>No One Assign For this stage</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'Rent'){ 
                                                 
                                                   $requestamount = $fetch->payreq_amt;
                                                 
                                                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_rent` WHERE `minamt` < '".$requestamount."' AND `maxamt` > '".$requestamount."'");
                                                 
                                                   $se = mysqli_num_rows($maxamount);
                                                 
                                                   if($se > 0){
                                                 
                                                     if($stat == 1 || $stat == 2){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_rent` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$nxt_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                     }elseif($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_rent` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$current_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 4){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 5){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='5'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 6){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='6'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Reject By ".$empdeta['fullname']."</span>";
                                                 
                                                     }
                                                 
                                                   }else{
                                                 
                                                     echo "<span style='color: #0f6d69;'>No One Assign For this stage</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'Others'){
                                                 
                                                   if ($current_aprvl_stage == 0 && $stat == 1 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 2 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 2 && $stat == 3){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`='2'");
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                   }else if ($current_aprvl_stage == 0 && $stat == 4 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Hold By ".$empname."</span>";
                                                 
                                                   }else if ($current_aprvl_stage == 0 && $stat == 5 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Object By ".$empname."</span>";
                                                 
                                                   }else if ($current_aprvl_stage == 0 && $stat == 6 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Reject By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 4 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Hold By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 5 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Object By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 6 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Reject By ".$empname."</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'GST'){
                                                 
                                                   if ($current_aprvl_stage == 0 && $stat == 1 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                   }else if ($current_aprvl_stage == 0 && $stat == 4 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Hold By ".$empname."</span>";
                                                 
                                                   }else if ($current_aprvl_stage == 0 && $stat == 5 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Object By ".$empname."</span>";
                                                 
                                                   }else if ($current_aprvl_stage == 0 && $stat == 6 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Reject By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 2 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 4 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Hold By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 5 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                    $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Object By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 6 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Reject By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 2 && $stat == 3 && $nxt_aprvl_stage == 3){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_transporter WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 2 && $stat == 4 && $nxt_aprvl_stage == 3){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_transporter WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Hold By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 2 && $stat == 5 && $nxt_aprvl_stage == 3){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_transporter WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Object By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 2 && $stat == 6 && $nxt_aprvl_stage == 3){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_transporter WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Reject By ".$empname."</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'Withdraw'){
                                                 
                                                   $requestamount = $fetch->payreq_amt;
                                                 
                                                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_withdraw` WHERE `minamt` < '".$requestamount."' AND `maxamt` > '".$requestamount."'");
                                                 
                                                   $se = mysqli_num_rows($maxamount);
                                                 
                                                   if($se > 0){
                                                 
                                                     if($stat == 1 || $stat == 2){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_withdraw` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$nxt_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                     }elseif($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_withdraw` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$current_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 4){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 5){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='5'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 6){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='6'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Reject By ".$empdeta['fullname']."</span>";
                                                 
                                                     }
                                                 
                                                   }else{
                                                 
                                                     echo "<span style='color: #0f6d69;'>No One Assign For this stage</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'Collection'){
                                                 
                                                   $requestamount = $fetch->payreq_amt;
                                                 
                                                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_collection` WHERE `minamt` < '".$requestamount."' AND `maxamt` > '".$requestamount."'");
                                                 
                                                   $se = mysqli_num_rows($maxamount);
                                                 
                                                   if($se > 0){
                                                 
                                                     if($stat == 1 || $stat == 2){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_collection` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$nxt_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                     }elseif($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_collection` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$current_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 4){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 5){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 6){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Reject By ".$empname."</span>";
                                                 
                                                     }
                                                 
                                                   }else{
                                                 
                                                     echo "<span style='color: #0f6d69;'>No One Assign For this stage</span>";
                                                 
                                                   }
                                                 
                                                 }
                                                 elseif($fetch->payreqfor == 'Operator')
                                                 {
                                                    $currentstatus = $fetch->current_aprvl_stage;
                                                    $status = $fetch->status;
                                                    $totalstg = $fetch->total_aprv_stage;
                                                    $payreq_status = $fetch->payreq_status;
                                                 
                                                    if ($currentstatus == 0 && $status == 1 && $nxt_aprvl_stage == 1) {
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=".$nxt_aprvl_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empdtls->fullname."</span>";
                                                    }
                                                 
                                                    if ($currentstatus == 1 && $status == 1 && $nxt_aprvl_stage == 2){
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=".$nxt_aprvl_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empdtls->fullname."</span>";
                                                    }
                                                 
                                                    if ($currentstatus == 2 && $status == 1 && $nxt_aprvl_stage == 3) {
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=".$nxt_aprvl_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empdtls->fullname."</span>";
                                                    }
                                                 
                                                    if ($currentstatus == 3 && $status == 1 && $nxt_aprvl_stage == 4) {
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=".$nxt_aprvl_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empdtls->fullname."</span>";
                                                    }
                                                 
                                                    if ($currentstatus == 0 && $stat == 4 && $nxt_aprvl_stage == 1) {
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=".$nxt_aprvl_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdtls->fullname."</span>";
                                                    }
                                                 
                                                    if ($currentstatus == 0 && $stat == 5 && $nxt_aprvl_stage == 1) {
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=".$nxt_aprvl_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empdtls->fullname."</span>";
                                                    }
                                                 
                                                    //if ($currentstatus=$stat=3 && $stat==$total_aprv_stage) {
                                                    if($currentstatus==$totalstg && $status==1 && $payreq_status==$totalstg){
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stage`=".$total_aprv_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empdtls->fullname."</span>";
                                                    }
                                                 }?>
                                           </td>
                                           <?php }?>
                                           <td nowrap style="vertical-align: middle;">
                                              <?php 
                                                 if ($fetch->payreqfor == "Vendor" || $fetch->payreqfor == "Supplier"){
                                                 
                                                  if ($fetch->payreq_status == 0){?>
                                              <a href="addpayrequest.php?id=<?php echo $fetch->reqid; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                              <?php }}else{
                                                 if ($fetch->payreq_status == 1){?>
                                              <a href="addpayrequest.php?id=<?php echo $fetch->reqid; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                              <?php }} ?>
                                              <?php if($fetch->payreqfor=='Operator'){?>
                                                 <a href='<?php echo SITE_URL; ?>/basic/finance/viewoptrpayrequest.php?id=<?php echo $fetch->reqid;?>' style='text-decoration:none;' class='btn btn-primary btn-xs'> View </a>;
                                                 
                                                 <?php }else{?>
                                              <a href="<?php echo SITE_URL; ?>/basic/finance/payment/vwpayrequest.php?id=<?php echo $fetch->reqid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                              <?php
                                                 }
                                                 
                                                 ?>
                                           </td>
                                            </tr>
                                            </tr>
                                            <?php 
                                                $i++; 
                                                } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!------------------- ALL Request End ------------------->
                            <!------------------- Approved Request Table ------------------->
                            <div class="tab-pane fade" id="tab-info-2">
                                <div class="tab-content" id="filterdata2">
                                    <table class="table table-striped table-bordered" id="data_Tbl2">
                                        <thead class="bg-dark">
                                            <tr>
                                                 <th class="sn sorting">#</th>
                                                <th class="sn sorting">Organisation Name </th>
                                                <th class="text-center rwqno sorting">Request For</th>
                                                <th class="text-center pi sorting">Request Number</th>
                                                <th class="invoicenum sorting">Request Date</th>
                                                <th class="text-center piinvoicedate sorting">Request Amount</th>
                                                <th class="text-center status sorting">Request By</th>
                                                <th class="text-center platform sorting">Creditor Name</th>
                                                <th class="text-center engineversion sorting">Project Name</th>
                                                <th class="text-center operations sorting">Status</th>
                                                <th class="text-center viewp sorting">Status Details</th>
                                                <th>Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $result = mysqli_query($con,"SELECT x.*, x.id as reqid, y.fullname, z.* FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`reqbyid`='$_SESSION[ERP_SESS_ID]' AND x.`status`='1' AND z.`payreq_status` = '1' ORDER BY x.`id` DESC");
                                                
                                                $i = 1;
                                                while($fetch=mysqli_fetch_object($result))
                                                {
                                                    $stat = $fetch->payreq_status;
                                                    $requestfor = $fetch->payreqfor;
                                                 // get creditor name
                                                 if ($requestfor == "Supplier") {
                                                   $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthsplr = mysqli_fetch_object($splrqr);
                                                   $cre_to = $fthsplr->supplier_name;
                                                   $prjname = $fthsplr->pname;
                                                   if($fetch->organisation_id == '0'){
                                                        $po_num = $fthsplr->po_num;
                                                        $organisation_id = getDtls($con,'org_id','prj_po_order','po_no',$po_num);
                                                   }else{
                                                        $organisation_id = $fetch->organisation_id;
                                                   }
                                                   $url = 'finance/payapproval_supplier.php';
                                                 }elseif ($requestfor == "Vendor") {
                                                   $jobreqdtls = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `jon`='$fetch->order_num'");
                                                   $jobdtls = mysqli_fetch_object($jobreqdtls);
                                                   $job_type = $jobdtls->joborder_type;
                                                   if($job_type == 1){
                                                     $bmstable = 'prj_sub_bms';
                                                   }elseif($job_type == 2 || $job_type == 3){
                                                     $bmstable = 'prj_sub_bms_rate';
                                                   }
                                                   $vnqr = mysqli_query($con, "SELECT x.*,y.*,z.vendor_name,a.pname,b.spname,c.sub_bms FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `prj_vendor` z, `prj_project` a, `prj_subproject` b, $bmstable c WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND y.`bmsid`=c.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthvndrs = mysqli_fetch_object($vnqr);
                                                   $cre_to = $fthvndrs->vendor_name;
                                                   $prjname = $fthvndrs->pname;
                                                   if($fetch->organisation_id == '0'){
                                                        $organisation_id = getDtls($con,'orgn','prj_joborder_req','jon',$fetch->order_num);
                                                   }else{
                                                        $organisation_id = $fetch->organisation_id;
                                                   }
                                                   $url = 'finance/payapproval_vendor.php';
                                                 }elseif ($requestfor == "Transporter") {
                                                   $tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthtrns = mysqli_fetch_object($tnsprtqr);
                                                   $cre_to = $fthtrns->transport_name;
                                                   $prjname = $fthtrns->pname;
                                                   if($fetch->organisation_id == '0'){
                                                        $po_num = $fthtrns->po_no;
                                                        $organisation_id = getDtls($con,'org_id','prj_po_order','po_no',$po_num);
                                                   }else{
                                                        $organisation_id = $fetch->organisation_id;
                                                   }
                                                   $url = 'finance/payapproval_transporter.php';
                                                 }elseif ($requestfor == "GST") {
                                                   $cre_to = "Not Available";
                                                   $prjname = "Not Available";
                                                   $organisation_id = getDtls($con,'orgnstn','fin_payment_request_gst','payreq_id',$fetch->pay_request_id);
                                                    $url = 'finance/payapproval_gst.php';
                                                 }elseif ($requestfor == "Withdraw") {
                                                   $cre_to = "Not Available";
                                                   $prjname = "Not Available";
                                                   $organisation_id = $fetch->organisation_id;
                                                   $url = 'finance/payapproval_withdraw.php';
                                                 }elseif ($requestfor == "Collection") {
                                                   $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthcln = mysqli_fetch_object($clnqr);
                                                   $cre_to = $fthcln->companynm;
                                                   $prjname = "Not Available";
                                                   $organisation_id = $fetch->organisation_id;
                                                   $url = 'finance/payapproval_collection.php';
                                                 }elseif ($requestfor == "Rent") {
                                                   $cre_to = "Show In View Section";
                                                   $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthtrns = mysqli_fetch_object($rentprtqr);
                                                   $prjname = $fthtrns->pname;
                                                   $organisation_id = $fetch->organisation_id;
                                                    $url = 'finance/payapproval_rent.php';
                                                 }elseif ($requestfor=="Operator"){
                                                   $cre_to = "Operator";
                                                   $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$fetch->sub_prj'");
                                                   $fthtrns = mysqli_fetch_object($prjqry);
                                                   $prjname = $fthtrns->spname;
                                                   $organisation_id = $fetch->organisation_id;
                                                   $url = 'finance/payapproval_operator.php';
                                                 }elseif ($requestfor == "Others") {
                                                   $othrqr = mysqli_query($con, "SELECT x.*,z.pname,y.subtypenm FROM `fin_payment_request_others` x,`prj_project` z, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id`AND x.`prjid`= z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthothr = mysqli_fetch_object($othrqr);
                                                   if ($fthothr->prtclr != 0) {
                                                     $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$fthothr->othrhead'");
                                                     $res = mysqli_fetch_object($sql);
                                                     $lnkwith=$res->lnkwith;
                                                     $col_nm=$res->col_nm;
                                                
                                                     $prclrid = $fthothr->prtclr;
                                                     $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
                                                     $fthprtclr = mysqli_fetch_object($gtprtclr);
                                                    $cre_to = $fthprtclr->$col_nm;
                                                   }
                                                   else {
                                                     $cre_to = "Not Available";
                                                   }
                                                  $prjname = $fthothr->pname ? $fthothr->pname : "Not Available";
                                                  $organisation_id = $fetch->organisation_id;
                                                   $url = 'finance/payapproval_others.php';
                                                }
                                                $organ_name = getDtls($con,'organisation','prj_organisation','id',$organisation_id);//get organisation name
                                            if ($fetch->payreqfor == "Others") {?>
                                            <tr class="bg-org">
                                                <?php }else{?>
                                            <tr>
                                                <?php }?>
                                                <td class="sn"><?php echo $i; ?></td>
                                                <td class="sn"><?php echo $organ_name ;?></td>
                                                <td class="rwqno"><?php echo $fetch->payreqfor; ?></td>
                                                <td class="pi">
                                                    <?php 
                                                        if ($fetch->is_multiple_prnum == 0) {
                                                          echo $fetch->pr_num;
                                                        }
                                                        else {
                                                          $prnums = explode('#', $fetch->pr_num);
                                                          echo $prnums[0].' - '.end($prnums);
                                                        }?>
                                                </td>
                                                <td class="invoicenum"><?php echo $fetch->payreqdt; ?></td>
                                                
                                                <td class="piinvoicedate"><?php echo "&#8377; ".$fetch->payreq_amt; ?></td>
                                                <td class="status"><?php echo $fetch->fullname; ?></td>
                                                <td class="platform"><?php echo $cre_to; ?></td>
                                                <td class="engineversion"><?php echo $prjname; ?></td>
                                                 <?php if($fetch->payreqfor == "Vendor" || $fetch->payreqfor == "Supplier"){?>
                                           <td style="font-weight: bolder; vertical-align: middle;">
                                              <?php 
                                                   $getmenuid = mysqli_query($con, "SELECT * FROM master_menu WHERE menu_link LIKE '".$url."'");
                                                 
                                                   $getmenid = mysqli_fetch_object($getmenuid);
                                                 
                                                   $menuid = $getmenid->id;
                                                 
                                                   $currentapprovalstage = $fetch->current_aprvl_stage;
                                                 
                                                   $totalapprovalstage = $fetch->total_aprv_stage;
                                                 
                                                   $nextapprovalstage = $fetch->nxt_aprvl_stage;
                                                 
                                                   $array =  payliststatus($con,$menuid,$request, $stat,$currentapprovalstage,$totalapprovalstage,$nextapprovalstage);
                                                 
                                                   $status = $array[0];
                                                 
                                                   $color = $array[1];
                                                 
                                                 ?>
                                              <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                           </td>
                                           <td>
                                              <?php 
                                                 $stat = $fetch->payreq_status;
                                                 
                                                 if($stat == 3 || $stat == 4 || $stat == 6 ){
                                                 
                                                    if($stat == 3){
                                                 
                                                      $status = 'Recheck';
                                                 
                                                    }
                                                 
                                                    if($stat == 4){
                                                 
                                                      $status = 'Hold';
                                                 
                                                    }
                                                 
                                                    if($stat == 6){
                                                 
                                                      $status = 'Reject';
                                                 
                                                    }
                                                 
                                                    $emp_msg = mysqli_query($con,"SELECT * FROM fin_payreq_aprvl_msg WHERE payreqid = '".$fetch->pay_request_id."' ORDER BY id DESC limit 1");
                                                 
                                                      $fetchmsg_id = mysqli_fetch_object($emp_msg);
                                                 
                                                      $empappid_msg = $fetchmsg_id->stat_msg_by;
                                                 
                                                      $empdtlsqry = mysqli_query($con,"SELECT * FROM mstr_emp WHERE id = '".$empappid_msg."'");
                                                 
                                                      $fetchempdtls = mysqli_fetch_object($empdtlsqry);
                                                 
                                                      $emparray = $fetchempdtls->fullname;
                                                 
                                                    $data = $status.' BY '.$emparray;
                                                 
                                                 }else{ 
                                                 
                                                   $request = $fetch->payreqfor;
                                                 
                                                   if($request == 'Vendor'){
                                                 
                                                        $url = 'finance/payapproval_vendor.php';
                                                 
                                                     }elseif($request == 'Supplier'){
                                                 
                                                        $url = 'finance/payapproval_supplier.php';
                                                 
                                                     }elseif($request == 'Transporter'){
                                                 
                                                        $url = 'finance/payapproval_transporter.php';
                                                 
                                                     }elseif($request == 'Rent'){
                                                 
                                                        $url = 'finance/payapproval_rent.php';
                                                 
                                                     }elseif($request == 'Others'){
                                                 
                                                        $url = 'finance/payapproval_others.php';
                                                 
                                                     }elseif($request == 'GST'){
                                                 
                                                        $url = 'finance/payapproval_gst.php';
                                                 
                                                     }elseif($request == 'Withdraw'){
                                                 
                                                        $url = 'finance/payapproval_withdraw.php';
                                                 
                                                     }elseif($request == 'Collection'){
                                                 
                                                        $url = 'finance/payapproval_collection.php';
                                                 
                                                     }elseif($request == 'Operator'){
                                                 
                                                        $url = 'finance/payapproval_operator.php';
                                                 
                                                     }
                                                 
                                                  $getmenuid = mysqli_query($con, "SELECT * FROM master_menu WHERE menu_link LIKE '".$url."'");
                                                 
                                                  $getmenid = mysqli_fetch_object($getmenuid);
                                                 
                                                  $menuid = $getmenid->id;
                                                 
                                                  $currentapprovalstage = $fetch->current_aprvl_stage;
                                                 
                                                  $totalapprovalstage = $fetch->total_aprv_stage;
                                                 
                                                  $nextapprovalstage = $fetch->nxt_aprvl_stage;
                                                 
                                                  $data =  payliststatuswith($con,$menuid,$request, $stat,$currentapprovalstage,$totalapprovalstage,$nextapprovalstage);
                                                 
                                                 }
                                                 
                                                 ?>
                                              <p><?php echo $data; ?></p>
                                           </td>
                                           <?php }else{?>
                                           <td style="font-weight: bolder; vertical-align: middle;">
                                              <?php 
                                                 $stat = $fetch->payreq_status;
                                                 
                                                 if ($stat == 1) {
                                                 
                                                   echo "<span style='color: #0f6d69;'>Request Raised</span>";
                                                 
                                                 }
                                                 
                                                 else if ($stat == 2) {
                                                 
                                                   echo "<span style='color: #305837bf;'>Awaiting Approval</span>";
                                                 
                                                 }
                                                 
                                                 else if ($stat == 3) {
                                                 
                                                   echo "<span style='color: #10e034f7;'>Approved</span>";
                                                 
                                                 }
                                                 
                                                 else if ($stat == 4) {
                                                 
                                                   echo "<span style='color: #9da706;'>Hold</span>";
                                                 
                                                 }
                                                 
                                                 else if ($stat == 5) {
                                                 
                                                   echo "<span style='color: #af750b;'>Object</span>";
                                                 
                                                 }
                                                 
                                                 else {
                                                 
                                                   echo "<span style='color: #ff0000f7;'>Reject</span>";
                                                 
                                                 }
                                                 
                                                 ?>
                                           </td>
                                           <td>
                                              <?php 
                                                 $stat = $fetch->payreq_status;
                                                 
                                                 $current_aprvl_stage = $fetch->current_aprvl_stage;
                                                 
                                                 $total_aprv_stage = $fetch->total_aprv_stage;
                                                 
                                                 $nxt_aprvl_stage = $fetch->nxt_aprvl_stage;
                                                 
                                                 if($fetch->payreqfor == 'Supplier'){
                                                 
                                                   $requestamount = $fetch->payreq_amt;
                                                 
                                                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_supplier` WHERE `minamt` < '".$requestamount."' AND `maxamt` > '".$requestamount."'");
                                                 
                                                   $se = mysqli_num_rows($maxamount);
                                                 
                                                   if($se > 0){
                                                 
                                                     if($stat == 1 || $stat == 2){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_supplier` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$nxt_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                     }elseif($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_supplier` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$current_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 4){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 5){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='5'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 6){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='6'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Reject By ".$empdeta['fullname']."</span>";
                                                 
                                                     }
                                                 
                                                   }else{
                                                 
                                                     echo "<span style='color: #0f6d69;'>No One Assign For this stage</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'Transporter'){
                                                 
                                                   $requestamount = $fetch->payreq_amt;
                                                 
                                                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_transporter` WHERE `minamt` < '".$requestamount."' AND `maxamt` > '".$requestamount."'");
                                                 
                                                   $se = mysqli_num_rows($maxamount);
                                                 
                                                   if($se > 0){
                                                 
                                                     if($stat == 1 || $stat == 2){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_transporter` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$nxt_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                     }elseif($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_transporter` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$current_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 4){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 5){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='5'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 6){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='6'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Reject By ".$empdeta['fullname']."</span>";
                                                 
                                                     }
                                                 
                                                   }else{
                                                 
                                                     echo "<span style='color: #0f6d69;'>No One Assign For this stage</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'Vendor'){
                                                 
                                                   $requestamount = $fetch->payreq_amt;
                                                 
                                                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_vendor` WHERE `minamt` < '".$requestamount."' AND `maxamt` > '".$requestamount."'");
                                                 
                                                   $se = mysqli_num_rows($maxamount);
                                                 
                                                   if($se > 0){
                                                 
                                                     if($stat == 1 || $stat == 2){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_vendor` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$nxt_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                     }elseif($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_vendor` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$current_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 4){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 5){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='5'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 6){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='6'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Reject By ".$empdeta['fullname']."</span>";
                                                 
                                                     }
                                                 
                                                   }else{
                                                 
                                                     echo "<span style='color: #0f6d69;'>No One Assign For this stage</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'Rent'){ 
                                                 
                                                   $requestamount = $fetch->payreq_amt;
                                                 
                                                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_rent` WHERE `minamt` < '".$requestamount."' AND `maxamt` > '".$requestamount."'");
                                                 
                                                   $se = mysqli_num_rows($maxamount);
                                                 
                                                   if($se > 0){
                                                 
                                                     if($stat == 1 || $stat == 2){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_rent` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$nxt_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                     }elseif($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_rent` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$current_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 4){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 5){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='5'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 6){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='6'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Reject By ".$empdeta['fullname']."</span>";
                                                 
                                                     }
                                                 
                                                   }else{
                                                 
                                                     echo "<span style='color: #0f6d69;'>No One Assign For this stage</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'Others'){
                                                 
                                                   if ($current_aprvl_stage == 0 && $stat == 1 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 2 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 2 && $stat == 3){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`='2'");
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                   }else if ($current_aprvl_stage == 0 && $stat == 4 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Hold By ".$empname."</span>";
                                                 
                                                   }else if ($current_aprvl_stage == 0 && $stat == 5 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Object By ".$empname."</span>";
                                                 
                                                   }else if ($current_aprvl_stage == 0 && $stat == 6 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Reject By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 4 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Hold By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 5 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Object By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 6 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Reject By ".$empname."</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'GST'){
                                                 
                                                   if ($current_aprvl_stage == 0 && $stat == 1 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                   }else if ($current_aprvl_stage == 0 && $stat == 4 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Hold By ".$empname."</span>";
                                                 
                                                   }else if ($current_aprvl_stage == 0 && $stat == 5 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Object By ".$empname."</span>";
                                                 
                                                   }else if ($current_aprvl_stage == 0 && $stat == 6 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Reject By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 2 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 4 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Hold By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 5 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                    $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Object By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 6 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Reject By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 2 && $stat == 3 && $nxt_aprvl_stage == 3){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_transporter WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 2 && $stat == 4 && $nxt_aprvl_stage == 3){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_transporter WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Hold By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 2 && $stat == 5 && $nxt_aprvl_stage == 3){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_transporter WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Object By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 2 && $stat == 6 && $nxt_aprvl_stage == 3){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_transporter WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Reject By ".$empname."</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'Withdraw'){
                                                 
                                                   $requestamount = $fetch->payreq_amt;
                                                 
                                                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_withdraw` WHERE `minamt` < '".$requestamount."' AND `maxamt` > '".$requestamount."'");
                                                 
                                                   $se = mysqli_num_rows($maxamount);
                                                 
                                                   if($se > 0){
                                                 
                                                     if($stat == 1 || $stat == 2){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_withdraw` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$nxt_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                     }elseif($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_withdraw` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$current_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 4){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 5){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='5'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 6){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='6'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Reject By ".$empdeta['fullname']."</span>";
                                                 
                                                     }
                                                 
                                                   }else{
                                                 
                                                     echo "<span style='color: #0f6d69;'>No One Assign For this stage</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'Collection'){
                                                 
                                                   $requestamount = $fetch->payreq_amt;
                                                 
                                                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_collection` WHERE `minamt` < '".$requestamount."' AND `maxamt` > '".$requestamount."'");
                                                 
                                                   $se = mysqli_num_rows($maxamount);
                                                 
                                                   if($se > 0){
                                                 
                                                     if($stat == 1 || $stat == 2){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_collection` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$nxt_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                     }elseif($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_collection` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$current_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 4){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 5){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 6){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Reject By ".$empname."</span>";
                                                 
                                                     }
                                                 
                                                   }else{
                                                 
                                                     echo "<span style='color: #0f6d69;'>No One Assign For this stage</span>";
                                                 
                                                   }
                                                 
                                                 }
                                                 elseif($fetch->payreqfor == 'Operator')
                                                 {
                                                    $currentstatus = $fetch->current_aprvl_stage;
                                                    $status = $fetch->status;
                                                    $totalstg = $fetch->total_aprv_stage;
                                                    $payreq_status = $fetch->payreq_status;
                                                 
                                                    if ($currentstatus == 0 && $status == 1 && $nxt_aprvl_stage == 1) {
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=".$nxt_aprvl_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empdtls->fullname."</span>";
                                                    }
                                                 
                                                    if ($currentstatus == 1 && $status == 1 && $nxt_aprvl_stage == 2){
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=".$nxt_aprvl_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empdtls->fullname."</span>";
                                                    }
                                                 
                                                    if ($currentstatus == 2 && $status == 1 && $nxt_aprvl_stage == 3) {
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=".$nxt_aprvl_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empdtls->fullname."</span>";
                                                    }
                                                 
                                                    if ($currentstatus == 3 && $status == 1 && $nxt_aprvl_stage == 4) {
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=".$nxt_aprvl_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empdtls->fullname."</span>";
                                                    }
                                                 
                                                    if ($currentstatus == 0 && $stat == 4 && $nxt_aprvl_stage == 1) {
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=".$nxt_aprvl_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdtls->fullname."</span>";
                                                    }
                                                 
                                                    if ($currentstatus == 0 && $stat == 5 && $nxt_aprvl_stage == 1) {
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=".$nxt_aprvl_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empdtls->fullname."</span>";
                                                    }
                                                 
                                                    //if ($currentstatus=$stat=3 && $stat==$total_aprv_stage) {
                                                    if($currentstatus==$totalstg && $status==1 && $payreq_status==$totalstg){
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stage`=".$total_aprv_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empdtls->fullname."</span>";
                                                    }
                                                 }?>
                                           </td>
                                           <?php }?>
                                           <td nowrap style="vertical-align: middle;">
                                              <?php 
                                                 if ($fetch->payreqfor == "Vendor" || $fetch->payreqfor == "Supplier"){
                                                 
                                                  if ($fetch->payreq_status == 0){?>
                                              <a href="addpayrequest.php?id=<?php echo $fetch->reqid; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                              <?php }}else{
                                                 if ($fetch->payreq_status == 1){?>
                                              <a href="addpayrequest.php?id=<?php echo $fetch->reqid; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                              <?php }} ?>
                                              <?php if($fetch->payreqfor=='Operator'){?>
                                                 <a href='<?php echo SITE_URL; ?>/basic/finance/viewoptrpayrequest.php?id=<?php echo $fetch->reqid;?>' style='text-decoration:none;' class='btn btn-primary btn-xs'> View </a>;
                                                 
                                                 <?php }
                                                 
                                                 else{?>
                                               <a href="<?php echo SITE_URL; ?>/basic/finance/payment/vwpayrequest.php?id=<?php echo $fetch->reqid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                              <?php
                                                 }
                                                 
                                                 ?>
                                           </td>
                                            </tr>
                                            </tr>
                                            <?php 
                                                $i++; 
                                                } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!------------------- Approved Request End ------------------->

                            <!------------------- Reject Request Table ------------------->
                            <div class="tab-pane fade" id="tab-info-3">
                                <div class="tab-content" id="filterdata3">
                                    <table class="table table-striped table-bordered" id="data_Tbl3">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="sn sorting">#</th>
                                                <th class="sn sorting">Organisation Name </th>
                                                <th class="text-center rwqno sorting">Request For</th>
                                                <th class="text-center pi sorting">Request Number</th>
                                                <th class="invoicenum sorting">Request Date</th>
                                                <th class="text-center piinvoicedate sorting">Request Amount</th>
                                                <th class="text-center status sorting">Request By</th>
                                                <th class="text-center platform sorting">Creditor Name</th>
                                                <th class="text-center engineversion sorting">Project Name</th>
                                                <th class="text-center operations sorting">Status</th>
                                                <th class="text-center viewp sorting">Status Details</th>
                                                <th>Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $result = mysqli_query($con,"SELECT x.*, x.id as reqid, y.fullname, z.* FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`reqbyid`='$_SESSION[ERP_SESS_ID]' AND x.`status`='1' AND z.`payreq_status` = '6' ORDER BY x.`id` DESC");
                                                
                                                $i = 1;
                                                while($fetch=mysqli_fetch_object($result))
                                                {
                                                    $stat = $fetch->payreq_status;
                                                    $requestfor = $fetch->payreqfor;
                                                 // get creditor name
                                                 if ($requestfor == "Supplier") {
                                                   $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthsplr = mysqli_fetch_object($splrqr);
                                                   $cre_to = $fthsplr->supplier_name;
                                                   $prjname = $fthsplr->pname;
                                                   if($fetch->organisation_id == '0'){
                                                        $po_num = $fthsplr->po_num;
                                                        $organisation_id = getDtls($con,'org_id','prj_po_order','po_no',$po_num);
                                                   }else{
                                                        $organisation_id = $fetch->organisation_id;
                                                   }
                                                   $url = 'finance/payapproval_supplier.php';
                                                 }elseif ($requestfor == "Vendor") {
                                                   $jobreqdtls = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE `jon`='$fetch->order_num'");
                                                   $jobdtls = mysqli_fetch_object($jobreqdtls);
                                                   $job_type = $jobdtls->joborder_type;
                                                   if($job_type == 1){
                                                     $bmstable = 'prj_sub_bms';
                                                   }elseif($job_type == 2 || $job_type == 3){
                                                     $bmstable = 'prj_sub_bms_rate';
                                                   }
                                                   $vnqr = mysqli_query($con, "SELECT x.*,y.*,z.vendor_name,a.pname,b.spname,c.sub_bms FROM `fin_payment_request_vendor` x, `fin_payment_request_vendor_subprj` y, `prj_vendor` z, `prj_project` a, `prj_subproject` b, $bmstable c WHERE x.`id`=y.`vndr_req_id` AND x.`vendornm`=z.`id` AND x.`prjnm`=a.`id` AND y.`subprjid`=b.`id` AND y.`bmsid`=c.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthvndrs = mysqli_fetch_object($vnqr);
                                                   $cre_to = $fthvndrs->vendor_name;
                                                   $prjname = $fthvndrs->pname;
                                                   if($fetch->organisation_id == '0'){
                                                        $organisation_id = getDtls($con,'orgn','prj_joborder_req','jon',$fetch->order_num);
                                                   }else{
                                                        $organisation_id = $fetch->organisation_id;
                                                   }
                                                   $url = 'finance/payapproval_vendor.php';
                                                 }elseif ($requestfor == "Transporter") {
                                                   $tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthtrns = mysqli_fetch_object($tnsprtqr);
                                                   $cre_to = $fthtrns->transport_name;
                                                   $prjname = $fthtrns->pname;
                                                   if($fetch->organisation_id == '0'){
                                                        $po_num = $fthtrns->po_no;
                                                        $organisation_id = getDtls($con,'org_id','prj_po_order','po_no',$po_num);
                                                   }else{
                                                        $organisation_id = $fetch->organisation_id;
                                                   }
                                                   $url = 'finance/payapproval_transporter.php';
                                                 }elseif ($requestfor == "GST") {
                                                   $cre_to = "Not Available";
                                                   $prjname = "Not Available";
                                                   $organisation_id = getDtls($con,'orgnstn','fin_payment_request_gst','payreq_id',$fetch->pay_request_id);
                                                    $url = 'finance/payapproval_gst.php';
                                                 }elseif ($requestfor == "Withdraw") {
                                                   $cre_to = "Not Available";
                                                   $prjname = "Not Available";
                                                   $organisation_id = $fetch->organisation_id;
                                                   $url = 'finance/payapproval_withdraw.php';
                                                 }elseif ($requestfor == "Collection") {
                                                   $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthcln = mysqli_fetch_object($clnqr);
                                                   $cre_to = $fthcln->companynm;
                                                   $prjname = "Not Available";
                                                   $organisation_id = $fetch->organisation_id;
                                                   $url = 'finance/payapproval_collection.php';
                                                 }elseif ($requestfor == "Rent") {
                                                   $cre_to = "Show In View Section";
                                                   $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthtrns = mysqli_fetch_object($rentprtqr);
                                                   $prjname = $fthtrns->pname;
                                                   $organisation_id = $fetch->organisation_id;
                                                    $url = 'finance/payapproval_rent.php';
                                                 }elseif ($requestfor=="Operator"){
                                                   $cre_to = "Operator";
                                                   $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$fetch->sub_prj'");
                                                   $fthtrns = mysqli_fetch_object($prjqry);
                                                   $prjname = $fthtrns->spname;
                                                   $organisation_id = $fetch->organisation_id;
                                                   $url = 'finance/payapproval_operator.php';
                                                 }elseif ($requestfor == "Others") {
                                                   $othrqr = mysqli_query($con, "SELECT x.*,z.pname,y.subtypenm FROM `fin_payment_request_others` x,`prj_project` z, `fin_grouping_subtype` y WHERE x.`othrhead`=y.`id`AND x.`prjid`= z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthothr = mysqli_fetch_object($othrqr);
                                                   if ($fthothr->prtclr != 0) {
                                                     $sql = mysqli_query($con,"SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$fthothr->othrhead'");
                                                     $res = mysqli_fetch_object($sql);
                                                     $lnkwith=$res->lnkwith;
                                                     $col_nm=$res->col_nm;
                                                
                                                     $prclrid = $fthothr->prtclr;
                                                     $gtprtclr = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith WHERE `id`='$prclrid'");
                                                     $fthprtclr = mysqli_fetch_object($gtprtclr);
                                                    $cre_to = $fthprtclr->$col_nm;
                                                   }
                                                   else {
                                                     $cre_to = "Not Available";
                                                   }
                                                  $prjname = $fthothr->pname ? $fthothr->pname : "Not Available";
                                                  $organisation_id = $fetch->organisation_id;
                                                   $url = 'finance/payapproval_others.php';
                                                }
                                                $organ_name = getDtls($con,'organisation','prj_organisation','id',$organisation_id);//get organisation name
                                            if ($fetch->payreqfor == "Others") {?>
                                            <tr class="bg-org">
                                                <?php }else{?>
                                            <tr>
                                                <?php }?>
                                                <td class="sn"><?php echo $i; ?></td>
                                                <td class="sn"><?php echo $organ_name ;?></td>
                                                <td class="rwqno"><?php echo $fetch->payreqfor; ?></td>
                                                <td class="pi">
                                                    <?php 
                                                        if ($fetch->is_multiple_prnum == 0) {
                                                          echo $fetch->pr_num;
                                                        }
                                                        else {
                                                          $prnums = explode('#', $fetch->pr_num);
                                                          echo $prnums[0].' - '.end($prnums);
                                                        }?>
                                                </td>
                                                <td class="invoicenum"><?php echo $fetch->payreqdt; ?></td>
                                                
                                                <td class="piinvoicedate"><?php echo "&#8377; ".$fetch->payreq_amt; ?></td>
                                                <td class="status"><?php echo $fetch->fullname; ?></td>
                                                <td class="platform"><?php echo $cre_to; ?></td>
                                                <td class="engineversion"><?php echo $prjname; ?></td>
                                                 <?php if($fetch->payreqfor == "Vendor" || $fetch->payreqfor == "Supplier"){?>
                                           <td style="font-weight: bolder; vertical-align: middle;">
                                              <?php 
                                                   $getmenuid = mysqli_query($con, "SELECT * FROM master_menu WHERE menu_link LIKE '".$url."'");
                                                 
                                                   $getmenid = mysqli_fetch_object($getmenuid);
                                                 
                                                   $menuid = $getmenid->id;
                                                 
                                                   $currentapprovalstage = $fetch->current_aprvl_stage;
                                                 
                                                   $totalapprovalstage = $fetch->total_aprv_stage;
                                                 
                                                   $nextapprovalstage = $fetch->nxt_aprvl_stage;
                                                 
                                                   $array =  payliststatus($con,$menuid,$request, $stat,$currentapprovalstage,$totalapprovalstage,$nextapprovalstage);
                                                 
                                                   $status = $array[0];
                                                 
                                                   $color = $array[1];
                                                 
                                                 ?>
                                              <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                           </td>
                                           <td>
                                              <?php 
                                                 $stat = $fetch->payreq_status;
                                                 
                                                 if($stat == 3 || $stat == 4 || $stat == 6 ){
                                                 
                                                    if($stat == 3){
                                                 
                                                      $status = 'Recheck';
                                                 
                                                    }
                                                 
                                                    if($stat == 4){
                                                 
                                                      $status = 'Hold';
                                                 
                                                    }
                                                 
                                                    if($stat == 6){
                                                 
                                                      $status = 'Reject';
                                                 
                                                    }
                                                 
                                                    $emp_msg = mysqli_query($con,"SELECT * FROM fin_payreq_aprvl_msg WHERE payreqid = '".$fetch->pay_request_id."' ORDER BY id DESC limit 1");
                                                 
                                                      $fetchmsg_id = mysqli_fetch_object($emp_msg);
                                                 
                                                      $empappid_msg = $fetchmsg_id->stat_msg_by;
                                                 
                                                      $empdtlsqry = mysqli_query($con,"SELECT * FROM mstr_emp WHERE id = '".$empappid_msg."'");
                                                 
                                                      $fetchempdtls = mysqli_fetch_object($empdtlsqry);
                                                 
                                                      $emparray = $fetchempdtls->fullname;
                                                 
                                                    $data = $status.' BY '.$emparray;
                                                 
                                                 }else{ 
                                                 
                                                   $request = $fetch->payreqfor;
                                                 
                                                   if($request == 'Vendor'){
                                                 
                                                        $url = 'finance/payapproval_vendor.php';
                                                 
                                                     }elseif($request == 'Supplier'){
                                                 
                                                        $url = 'finance/payapproval_supplier.php';
                                                 
                                                     }elseif($request == 'Transporter'){
                                                 
                                                        $url = 'finance/payapproval_transporter.php';
                                                 
                                                     }elseif($request == 'Rent'){
                                                 
                                                        $url = 'finance/payapproval_rent.php';
                                                 
                                                     }elseif($request == 'Others'){
                                                 
                                                        $url = 'finance/payapproval_others.php';
                                                 
                                                     }elseif($request == 'GST'){
                                                 
                                                        $url = 'finance/payapproval_gst.php';
                                                 
                                                     }elseif($request == 'Withdraw'){
                                                 
                                                        $url = 'finance/payapproval_withdraw.php';
                                                 
                                                     }elseif($request == 'Collection'){
                                                 
                                                        $url = 'finance/payapproval_collection.php';
                                                 
                                                     }elseif($request == 'Operator'){
                                                 
                                                        $url = 'finance/payapproval_operator.php';
                                                 
                                                     }
                                                 
                                                  $getmenuid = mysqli_query($con, "SELECT * FROM master_menu WHERE menu_link LIKE '".$url."'");
                                                 
                                                  $getmenid = mysqli_fetch_object($getmenuid);
                                                 
                                                  $menuid = $getmenid->id;
                                                 
                                                  $currentapprovalstage = $fetch->current_aprvl_stage;
                                                 
                                                  $totalapprovalstage = $fetch->total_aprv_stage;
                                                 
                                                  $nextapprovalstage = $fetch->nxt_aprvl_stage;
                                                 
                                                  $data =  payliststatuswith($con,$menuid,$request, $stat,$currentapprovalstage,$totalapprovalstage,$nextapprovalstage);
                                                 
                                                 }
                                                 
                                                 ?>
                                              <p><?php echo $data; ?></p>
                                           </td>
                                           <?php }else{?>
                                           <td style="font-weight: bolder; vertical-align: middle;">
                                              <?php 
                                                 $stat = $fetch->payreq_status;
                                                 
                                                 if ($stat == 1) {
                                                 
                                                   echo "<span style='color: #0f6d69;'>Request Raised</span>";
                                                 
                                                 }
                                                 
                                                 else if ($stat == 2) {
                                                 
                                                   echo "<span style='color: #305837bf;'>Awaiting Approval</span>";
                                                 
                                                 }
                                                 
                                                 else if ($stat == 3) {
                                                 
                                                   echo "<span style='color: #10e034f7;'>Approved</span>";
                                                 
                                                 }
                                                 
                                                 else if ($stat == 4) {
                                                 
                                                   echo "<span style='color: #9da706;'>Hold</span>";
                                                 
                                                 }
                                                 
                                                 else if ($stat == 5) {
                                                 
                                                   echo "<span style='color: #af750b;'>Object</span>";
                                                 
                                                 }
                                                 
                                                 else {
                                                 
                                                   echo "<span style='color: #ff0000f7;'>Reject</span>";
                                                 
                                                 }
                                                 
                                                 ?>
                                           </td>
                                           <td>
                                              <?php 
                                                 $stat = $fetch->payreq_status;
                                                 
                                                 $current_aprvl_stage = $fetch->current_aprvl_stage;
                                                 
                                                 $total_aprv_stage = $fetch->total_aprv_stage;
                                                 
                                                 $nxt_aprvl_stage = $fetch->nxt_aprvl_stage;
                                                 
                                                 if($fetch->payreqfor == 'Supplier'){
                                                 
                                                   $requestamount = $fetch->payreq_amt;
                                                 
                                                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_supplier` WHERE `minamt` < '".$requestamount."' AND `maxamt` > '".$requestamount."'");
                                                 
                                                   $se = mysqli_num_rows($maxamount);
                                                 
                                                   if($se > 0){
                                                 
                                                     if($stat == 1 || $stat == 2){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_supplier` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$nxt_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                     }elseif($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_supplier` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$current_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 4){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 5){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='5'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 6){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='6'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Reject By ".$empdeta['fullname']."</span>";
                                                 
                                                     }
                                                 
                                                   }else{
                                                 
                                                     echo "<span style='color: #0f6d69;'>No One Assign For this stage</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'Transporter'){
                                                 
                                                   $requestamount = $fetch->payreq_amt;
                                                 
                                                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_transporter` WHERE `minamt` < '".$requestamount."' AND `maxamt` > '".$requestamount."'");
                                                 
                                                   $se = mysqli_num_rows($maxamount);
                                                 
                                                   if($se > 0){
                                                 
                                                     if($stat == 1 || $stat == 2){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_transporter` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$nxt_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                     }elseif($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_transporter` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$current_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 4){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 5){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='5'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 6){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='6'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Reject By ".$empdeta['fullname']."</span>";
                                                 
                                                     }
                                                 
                                                   }else{
                                                 
                                                     echo "<span style='color: #0f6d69;'>No One Assign For this stage</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'Vendor'){
                                                 
                                                   $requestamount = $fetch->payreq_amt;
                                                 
                                                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_vendor` WHERE `minamt` < '".$requestamount."' AND `maxamt` > '".$requestamount."'");
                                                 
                                                   $se = mysqli_num_rows($maxamount);
                                                 
                                                   if($se > 0){
                                                 
                                                     if($stat == 1 || $stat == 2){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_vendor` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$nxt_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                     }elseif($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_vendor` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$current_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 4){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 5){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='5'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 6){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='6'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Reject By ".$empdeta['fullname']."</span>";
                                                 
                                                     }
                                                 
                                                   }else{
                                                 
                                                     echo "<span style='color: #0f6d69;'>No One Assign For this stage</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'Rent'){ 
                                                 
                                                   $requestamount = $fetch->payreq_amt;
                                                 
                                                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_rent` WHERE `minamt` < '".$requestamount."' AND `maxamt` > '".$requestamount."'");
                                                 
                                                   $se = mysqli_num_rows($maxamount);
                                                 
                                                   if($se > 0){
                                                 
                                                     if($stat == 1 || $stat == 2){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_rent` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$nxt_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                     }elseif($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_rent` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$current_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 4){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 5){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='5'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 6){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='6'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Reject By ".$empdeta['fullname']."</span>";
                                                 
                                                     }
                                                 
                                                   }else{
                                                 
                                                     echo "<span style='color: #0f6d69;'>No One Assign For this stage</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'Others'){
                                                 
                                                   if ($current_aprvl_stage == 0 && $stat == 1 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 2 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 2 && $stat == 3){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`='2'");
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                   }else if ($current_aprvl_stage == 0 && $stat == 4 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Hold By ".$empname."</span>";
                                                 
                                                   }else if ($current_aprvl_stage == 0 && $stat == 5 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Object By ".$empname."</span>";
                                                 
                                                   }else if ($current_aprvl_stage == 0 && $stat == 6 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Reject By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 4 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Hold By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 5 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Object By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 6 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_others WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Reject By ".$empname."</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'GST'){
                                                 
                                                   if ($current_aprvl_stage == 0 && $stat == 1 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                   }else if ($current_aprvl_stage == 0 && $stat == 4 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Hold By ".$empname."</span>";
                                                 
                                                   }else if ($current_aprvl_stage == 0 && $stat == 5 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Object By ".$empname."</span>";
                                                 
                                                   }else if ($current_aprvl_stage == 0 && $stat == 6 && $nxt_aprvl_stage == 1) {
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Reject By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 2 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 4 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Hold By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 5 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                    $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Object By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 1 && $stat == 6 && $nxt_aprvl_stage == 2){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_gst WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Reject By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 2 && $stat == 3 && $nxt_aprvl_stage == 3){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_transporter WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 2 && $stat == 4 && $nxt_aprvl_stage == 3){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_transporter WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Hold By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 2 && $stat == 5 && $nxt_aprvl_stage == 3){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_transporter WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Object By ".$empname."</span>";
                                                 
                                                   }elseif($current_aprvl_stage == 2 && $stat == 6 && $nxt_aprvl_stage == 3){
                                                 
                                                     $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_transporter WHERE `stageid`=".$nxt_aprvl_stage);
                                                 
                                                     $count = mysqli_num_rows($getapproval);
                                                 
                                                     if($count == 1){
                                                 
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                 
                                                       $empnm = $approvaldet->empnm;
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                 
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                 
                                                       $empname = $empdtls->fullname;
                                                 
                                                     }else{
                                                 
                                                       $emdidss = array();
                                                 
                                                       while ($approvaldet=mysqli_fetch_array($getapproval)){
                                                 
                                                           $emdidss[] = $approvaldet['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emdidss);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                     } 
                                                 
                                                     echo "<span style='color: #0f6d69;'>Reject By ".$empname."</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'Withdraw'){
                                                 
                                                   $requestamount = $fetch->payreq_amt;
                                                 
                                                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_withdraw` WHERE `minamt` < '".$requestamount."' AND `maxamt` > '".$requestamount."'");
                                                 
                                                   $se = mysqli_num_rows($maxamount);
                                                 
                                                   if($se > 0){
                                                 
                                                     if($stat == 1 || $stat == 2){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_withdraw` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$nxt_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                     }elseif($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_withdraw` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$current_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 4){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 5){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='5'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 6){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='6'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Reject By ".$empdeta['fullname']."</span>";
                                                 
                                                     }
                                                 
                                                   }else{
                                                 
                                                     echo "<span style='color: #0f6d69;'>No One Assign For this stage</span>";
                                                 
                                                   }
                                                 
                                                 }elseif($fetch->payreqfor == 'Collection'){
                                                 
                                                   $requestamount = $fetch->payreq_amt;
                                                 
                                                   $maxamount = mysqli_query($con, "SELECT * FROM `fin_payaprv_amount_collection` WHERE `minamt` < '".$requestamount."' AND `maxamt` > '".$requestamount."'");
                                                 
                                                   $se = mysqli_num_rows($maxamount);
                                                 
                                                   if($se > 0){
                                                 
                                                     if($stat == 1 || $stat == 2){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_collection` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$nxt_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empname."</span>";
                                                 
                                                     }elseif($stat == 3 &&  $current_aprvl_stage == $total_aprv_stage){
                                                 
                                                       $totalstg = mysqli_fetch_object($maxamount);
                                                 
                                                       $amid = $totalstg->id;
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.*, y.fullname FROM `fin_payaprv_emp_collection` x, `mstr_emp` y WHERE x.`empnm`=y.`id` AND x.`amtid`='$amid' AND x.`stage`='".$current_aprvl_stage."' ORDER BY x.`id` ASC");
                                                 
                                                       $emplid = array();
                                                 
                                                       foreach ($splrsql as $key => $value) {
                                                 
                                                         $emplid[] = $value['empnm'];
                                                 
                                                       }
                                                 
                                                       $empid = implode(",", $emplid);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id IN ($empid)");
                                                 
                                                       $emdnamess = array();
                                                 
                                                       while ($empdeta=mysqli_fetch_array($empdetails)){
                                                 
                                                           $emdnamess[] = $empdeta['fullname'];
                                                 
                                                       }
                                                 
                                                       $empname = implode(",", $emdnamess);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 4){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdeta['fullname']."</span>";
                                                 
                                                     }elseif($stat == 5){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empname."</span>";
                                                 
                                                     }elseif($stat == 6){
                                                 
                                                       $splrsql = mysqli_query($con, "SELECT x.* FROM `fin_payreq_aprvl_msg` x WHERE x.`payreqid`='$fetch->pay_request_id' AND x.`payreq_status`='4'");
                                                 
                                                       $empdtless = mysqli_fetch_object($splrsql);
                                                 
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE id = ".$empdtless->stat_msg_by);
                                                 
                                                       $empdeta=mysqli_fetch_array($empdetails);
                                                 
                                                       echo "<span style='color: #0f6d69;'>Reject By ".$empname."</span>";
                                                 
                                                     }
                                                 
                                                   }else{
                                                 
                                                     echo "<span style='color: #0f6d69;'>No One Assign For this stage</span>";
                                                 
                                                   }
                                                 
                                                 }
                                                 elseif($fetch->payreqfor == 'Operator')
                                                 {
                                                    $currentstatus = $fetch->current_aprvl_stage;
                                                    $status = $fetch->status;
                                                    $totalstg = $fetch->total_aprv_stage;
                                                    $payreq_status = $fetch->payreq_status;
                                                 
                                                    if ($currentstatus == 0 && $status == 1 && $nxt_aprvl_stage == 1) {
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=".$nxt_aprvl_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empdtls->fullname."</span>";
                                                    }
                                                 
                                                    if ($currentstatus == 1 && $status == 1 && $nxt_aprvl_stage == 2){
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=".$nxt_aprvl_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empdtls->fullname."</span>";
                                                    }
                                                 
                                                    if ($currentstatus == 2 && $status == 1 && $nxt_aprvl_stage == 3) {
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=".$nxt_aprvl_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empdtls->fullname."</span>";
                                                    }
                                                 
                                                    if ($currentstatus == 3 && $status == 1 && $nxt_aprvl_stage == 4) {
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=".$nxt_aprvl_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Pending With ".$empdtls->fullname."</span>";
                                                    }
                                                 
                                                    if ($currentstatus == 0 && $stat == 4 && $nxt_aprvl_stage == 1) {
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=".$nxt_aprvl_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Hold By ".$empdtls->fullname."</span>";
                                                    }
                                                 
                                                    if ($currentstatus == 0 && $stat == 5 && $nxt_aprvl_stage == 1) {
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=".$nxt_aprvl_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Object By ".$empdtls->fullname."</span>";
                                                    }
                                                 
                                                    //if ($currentstatus=$stat=3 && $stat==$total_aprv_stage) {
                                                    if($currentstatus==$totalstg && $status==1 && $payreq_status==$totalstg){
                                                       $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stage`=".$total_aprv_stage);
                                                       $approvaldet = mysqli_fetch_object($getapproval);
                                                       $empnm = $approvaldet->empnm;
                                                       $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
                                                       $empdtls = mysqli_fetch_object($empdetails);
                                                       echo "<span style='color: #0f6d69;'>Approved And Released By ".$empdtls->fullname."</span>";
                                                    }
                                                 }?>
                                           </td>
                                           <?php }?>
                                           <td nowrap style="vertical-align: middle;">
                                              <?php 
                                                 if ($fetch->payreqfor == "Vendor" || $fetch->payreqfor == "Supplier"){
                                                 
                                                  if ($fetch->payreq_status == 0){?>
                                              <a href="addpayrequest.php?id=<?php echo $fetch->reqid; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                              <?php }}else{
                                                 if ($fetch->payreq_status == 1){?>
                                              <a href="addpayrequest.php?id=<?php echo $fetch->reqid; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                              <?php }} ?>
                                              <?php if($fetch->payreqfor=='Operator'){?>
                                                 <a href='<?php echo SITE_URL; ?>/basic/finance/viewoptrpayrequest.php?id=<?php echo $fetch->reqid;?>' style='text-decoration:none;' class='btn btn-primary btn-xs'> View </a>;
                                                 
                                                 <?php }
                                                 
                                                 else{?>
                                               <a href="<?php echo SITE_URL; ?>/basic/finance/payment/vwpayrequest.php?id=<?php echo $fetch->reqid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                              <?php
                                                 }
                                                 
                                                 ?>
                                           </td>
                                            </tr>
                                            </tr>
                                            <?php 
                                                $i++; 
                                                } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!------------------- Reject Request End ------------------->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>
<script>
    //tooltip mouseover PDF xsl
    $(function () {
       $('[data-toggle="tooltip"]').tooltip()
    });
    //End tooltip mouseover PDF xsl
    
    // $("#data_Tbl").dataTable();
     $('.checkAll').change(function() {
                if (this.checked) {
                    $('#listing_tableID th, #listing_tableID td').addClass('actv');
                    $('.toggles :checkbox').prop('checked', true);
                    
                } else {
                    $('#listing_tableID th, #listing_tableID td').removeClass('actv');
                    $('.toggles :checkbox').prop('checked', false); 
                }
            });
            $(document).ready(function () {
                $('#listing_tableID th, #listing_tableID td').addClass('actv');
                $('.toggles :checkbox').prop('checked', true);
              
                let $form = $('.toggles');
    
                function toggleColumn(event) {
                    let $checkbox = $(event.target);
                    let value = $checkbox.val();
                    let $target = $(`.${value}`);
                    if ($checkbox.is(':checked')) {
                        $target.addClass('actv');
                    } else {
                        $target.removeClass('actv');
                        $('.checkAll:checkbox').prop('checked', false);
                    }
                }
                $form.on('change', toggleColumn);
            });
    
            $(".table_filtericon").click("on", function(){
                $(".dropdown_table1").toggleClass("open");
            });
</script>