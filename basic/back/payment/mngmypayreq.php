<?php 
    require_once('../../auth.php');
    require_once('../../authadmin.php');
    require_once('../../config.php');
    include('../../approvalmatrixfunction.php');
    include('payfunction.php');
    require_once '../../new_header.php' ?>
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
    <link href="<?php echo SITE_URL; ?>/basic/finance/payment/css/finance.css" rel="stylesheet">
    <script type="text/javascript" charset="utf8" src="<?php echo SITE_URL; ?>/basic/finance/payment/js/finance.js"></script>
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
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <li class="active"><a href="#listing_reqtab" data-toggle="tab" aria-expanded="true">ALL Request</a></li>
                                <li class=""><a href="#tab-info-2" data-toggle="tab" aria-expanded="false">Approval</a></li>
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
                                <a href="<?php echo SITE_URL; ?>/basic/finance/payment/addpayrequest.php" class="btn btn-primary btn-xs fw-bolder">ADD PAYMENT REQUEST</a>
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
                                                    $stage_no = $fetch->current_aprvl_stage;
                                                    $requestfor = $fetch->payreqfor;
                                                    if($fetch->currency == '' || $fetch->currency == 'INR'){
                                                        $currency =  'Rs';
                                                      }else if($fetch->currency == 'USD'){
                                                        $currency =  '$';
                                                      }else if($fetch->currency == 'EURO'){
                                                        $currency = '€';
                                                      }else if($fetch->currency == 'GBP'){
                                                        $currency = '£';
                                                      }else if($fetch->currency == 'CNY'){
                                                        $currency = '¥';
                                                      }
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
                                                    
                                                    <td class="piinvoicedate"><?php echo $currency." ".$fetch->payreq_amt; ?></td>
                                                    <td class="status"><?php echo $fetch->fullname; ?></td>
                                                    <td class="platform"><?php echo $cre_to; ?></td>
                                                    <td class="engineversion"><?php echo $prjname; ?></td>
                                                    <td>
                                                        <?php
                                                        if($stat == '0'){
                                                            $status = 'Request Raised';
                                                            $color = 'color:Orange';
                                                        }else{
                                                            $status =  getstatus($con,'fin_payreq_aprvl_msg','allpayreqid',$fetch->id,'stage_remark','payreq_status');
                                                            $color = 'color:blue';
                                                        }
                                                        ?>
                                                    <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        $empid = $fetch->created_by;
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
                                                        $menuid = getMenuById($con, $url);
                                                        $deptid = getdeptid($con, $empid);
                                                        $stage_no = $fetch->current_aprvl_stage;
                                                        if($stat == 0 || $stat == 2)
                                                          {
                                                            $data =  payliststatuswith($con,$menuid,$stage_no, $stat,'','',$deptid,'',$empid);
                                                            $color = 'color:Red';
                                                            
                                                          }
                                                          else
                                                          {
                                                             $data = statuswithother($con,'fin_payreq_aprvl_msg','payreqid',$fetch->id,$stat,'stat_msg_by');
                                                             $color = 'color:Green';
                                                          }
                                                        ?>
                                                    <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                    </td>
                                                    <td nowrap style="vertical-align: middle;">
                                                        <?php 
                                                            if ($fetch->payreq_status == 0)
                                                            {?>
                                                        <a href="addpayrequest.php?id=<?php echo $fetch->reqid; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                        <?php 
                                                            } 
                                                            
                                                            if($fetch->payreqfor=='Operator'){
                                                              echo "<a href='viewoptrpayrequest.php?id=$fetch->reqid' style='text-decoration:none;' class='btn btn-primary btn-xs'> View </a>";
                                                            }
                                                            else{?>
                                                        <a href="vwpayrequest.php?id=<?php echo $fetch->reqid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                        <?php
                                                            }
                                                            ?>
                                                    </td>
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
                                                 // get creditor name
                                                 if ($fetch->payreqfor == "Supplier") {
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
                                                 }elseif ($fetch->payreqfor == "Vendor") {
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
                                                 }elseif ($fetch->payreqfor == "Transporter") {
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
                                                 }elseif ($fetch->payreqfor == "GST") {
                                                   $cre_to = "Not Available";
                                                   $prjname = "Not Available";
                                                   $organisation_id = getDtls($con,'orgnstn','fin_payment_request_gst','payreq_id',$fetch->pay_request_id);
                                                 }elseif ($fetch->payreqfor == "Withdraw") {
                                                   $cre_to = "Not Available";
                                                   $prjname = "Not Available";
                                                   $organisation_id = $fetch->organisation_id;
                                                 }elseif ($fetch->payreqfor == "Collection") {
                                                   $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthcln = mysqli_fetch_object($clnqr);
                                                   $cre_to = $fthcln->companynm;
                                                   $prjname = "Not Available";
                                                   $organisation_id = $fetch->organisation_id;
                                                 }elseif ($fetch->payreqfor == "Rent") {
                                                   $cre_to = "Show In View Section";
                                                   $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthtrns = mysqli_fetch_object($rentprtqr);
                                                   $prjname = $fthtrns->pname;
                                                   $organisation_id = $fetch->organisation_id;
                                                 }elseif ($fetch->payreqfor=="Operator"){
                                                   $cre_to = "Operator";
                                                   $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$fetch->sub_prj'");
                                                   $fthtrns = mysqli_fetch_object($prjqry);
                                                   $prjname = $fthtrns->spname;
                                                   $organisation_id = $fetch->organisation_id;
                                                 }elseif ($fetch->payreqfor == "Others") {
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
                                                }
                                                $organdetails = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='".$organisation_id."'");
                                                $organdtls = mysqli_fetch_object($organdetails);
                                                $organ_name = $organdtls->organisation ? $organdtls->organisation : "Not Available";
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
                                                <td>
                                                    <?php
                                                    if($stat == '0'){
                                                        $status = 'Request Raised';
                                                        $color = 'color:Orange';
                                                    }else{
                                                        $status =  getstatus($con,'fin_payreq_aprvl_msg','allpayreqid',$fetch->id,'stage_remark','payreq_status');
                                                        $color = 'color:blue';
                                                    }
                                                    ?>
                                                <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                                </td>
                                                <td>
                                                    <?php
                                                    $empid = $fetch->created_by;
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
                                                    $menuid = getMenuById($con, $url);
                                                    $deptid = getdeptid($con, $empid);
                                                    $stage_no = $fetch->current_aprvl_stage;
                                                    if($stat == 0 || $stat == 2)
                                                      {
                                                        $data =  payliststatuswith($con,$menuid,$stage_no, $stat,'','',$deptid,'',$empid);
                                                        $color = 'color:Red';
                                                        
                                                      }
                                                      else
                                                      {
                                                          $data = statuswithother($con,'fin_payreq_aprvl_msg','allpayreqid',$fetch->id,'payreq_status','stat_msg_by');
                                                         $color = 'color:Green';
                                                      }
                                                    ?>
                                                <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                </td>
                                                <td nowrap style="vertical-align: middle;">
                                                    <?php 
                                                        if ($fetch->payreq_status == 0)
                                                        {?>
                                                    <a href="addpayrequest.php?id=<?php echo $fetch->reqid; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                    <?php 
                                                        } 
                                                        
                                                        if($fetch->payreqfor=='Operator'){
                                                          echo "<a href='viewoptrpayrequest.php?id=$fetch->reqid' style='text-decoration:none;' class='btn btn-primary btn-xs'> View </a>";
                                                        }
                                                        else{?>
                                                    <a href="vwpayrequest.php?id=<?php echo $fetch->reqid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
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
                                                    $stage_no = $fetch->current_aprvl_stage;
                                                 // get creditor name
                                                 if ($fetch->payreqfor == "Supplier") {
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
                                                 }elseif ($fetch->payreqfor == "Vendor") {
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
                                                 }elseif ($fetch->payreqfor == "Transporter") {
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
                                                 }elseif ($fetch->payreqfor == "GST") {
                                                   $cre_to = "Not Available";
                                                   $prjname = "Not Available";
                                                   $organisation_id = getDtls($con,'orgnstn','fin_payment_request_gst','payreq_id',$fetch->pay_request_id);
                                                 }elseif ($fetch->payreqfor == "Withdraw") {
                                                   $cre_to = "Not Available";
                                                   $prjname = "Not Available";
                                                   $organisation_id = $fetch->organisation_id;
                                                 }elseif ($fetch->payreqfor == "Collection") {
                                                   $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthcln = mysqli_fetch_object($clnqr);
                                                   $cre_to = $fthcln->companynm;
                                                   $prjname = "Not Available";
                                                   $organisation_id = $fetch->organisation_id;
                                                 }elseif ($fetch->payreqfor == "Rent") {
                                                   $cre_to = "Show In View Section";
                                                   $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthtrns = mysqli_fetch_object($rentprtqr);
                                                   $prjname = $fthtrns->pname;
                                                   $organisation_id = $fetch->organisation_id;
                                                   $url = 'finance/payapproval_rent.php';
                                                 }elseif ($fetch->payreqfor=="Operator"){
                                                   $cre_to = "Operator";
                                                   $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$fetch->sub_prj'");
                                                   $fthtrns = mysqli_fetch_object($prjqry);
                                                   $prjname = $fthtrns->spname;
                                                   $organisation_id = $fetch->organisation_id;
                                                 }elseif ($fetch->payreqfor == "Others") {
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
                                                }
                                                $organdetails = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='".$organisation_id."'");
                                                $organdtls = mysqli_fetch_object($organdetails);
                                                $organ_name = $organdtls->organisation ? $organdtls->organisation : "Not Available";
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
                                                <td>
                                                    <?php
                                                    if($stat == '0'){
                                                        $status = 'Request Raised';
                                                        $color = 'color:Orange';
                                                    }else{
                                                        $status =  getstatus($con,'fin_payreq_aprvl_msg','allpayreqid',$fetch->id,'stage_remark','payreq_status');
                                                        $color = 'color:blue';
                                                    }
                                                    ?>
                                                <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                                </td>
                                                <td>
                                                    <?php
                                                    $empid = $fetch->created_by;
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
                                                    $menuid = getMenuById($con, $url);
                                                    $deptid = getdeptid($con, $empid);
                                                    $stage_no = $fetch->current_aprvl_stage;
                                                    if($stat == 0 || $stat == 2)
                                                      {
                                                        $data =  payliststatuswith($con,$menuid,$stage_no, $stat,'','',$deptid,'',$empid);
                                                        $color = 'color:Red';
                                                        
                                                      }
                                                      else
                                                      {
                                                         $data = statuswithother($con,'fin_payreq_aprvl_msg','allpayreqid',$fetch->id,'payreq_status','stat_msg_by');
                                                         $color = 'color:Green';
                                                      }
                                                    ?>
                                                <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                </td>
                                                <td nowrap style="vertical-align: middle;">
                                                    <?php 
                                                        if ($fetch->payreq_status == 0)
                                                        {?>
                                                    <a href="addpayrequest.php?id=<?php echo $fetch->reqid; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                    <?php 
                                                        } 
                                                        
                                                        if($fetch->payreqfor=='Operator'){
                                                          echo "<a href='viewoptrpayrequest.php?id=$fetch->reqid' style='text-decoration:none;' class='btn btn-primary btn-xs'> View </a>";
                                                        }
                                                        else{?>
                                                    <a href="vwpayrequest.php?id=<?php echo $fetch->reqid; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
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
<?php require_once('../../new_footer.php'); ?>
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