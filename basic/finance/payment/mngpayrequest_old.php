<?php 
    require_once('../auth.php'); 
    require_once('../authadmin.php');
    require_once('../config.php');
    include('../approvalmatrixfunction.php');
    require_once '../new_header.php' ?>
    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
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
}
</style>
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
        $('#data_Tbl1').DataTable({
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
                                <li class=""><a href="#tab-info-1" data-toggle="tab" aria-expanded="false">Pending</a></li>
                                <li class=""><a href="#tab-info-2" data-toggle="tab" aria-expanded="false">Approval</a></li>
                                <li class=""><a href="#tab-info-3" data-toggle="tab" aria-expanded="false">Reject</a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">All Payment Requests</h5>
                            <marquee>
                                <p class="mb-0 text-danger">All Payment Requests</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                                <a onClick='javascript:location.href="addpayrequest.php"' class="btn btn-primary btn-xs fw-bolder">ADD PAYMENT REQUEST</a>
                                <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="panel-heading">
                              <?php /*?>
                                <div class="row">
                                    <form class="" name="search" method="get" action="">
                                        <div class="form-row">
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <!-- <label for="pname">Form Date</label> -->
                                                    <div class="input-group">
                                                        <input type="text" name="ddate" class="form-control" id="id_0" value="" placeholder="Form Date">
                                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <!-- <label for="pname">To Date</label> -->
                                                    <div class="input-group">
                                                        <input type="text" name="ddate" class="form-control" id="id_1" value="" placeholder="To Date">
                                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <!-- <label for="pname">Assigned By</label> -->
                                                    <select name="assignby" class="form-control selectized">
                                                        <option value="" selected="selected">Assigned By</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <!-- <label for="pname">Assigned To</label> -->
                                                    <select name="assignto" class="form-control selectized">
                                                        <option value="" selected="selected">Assigned To</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                <div class="text-center">
                                                    <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control">
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                <div class="num_rows">
                                                    <!--Show Numbers Of Rows -->
                                                    <select class="form-control" name="state" id="maxRows">
                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                        <option value="200">200</option>
                                                        <option value="5000">Show ALL Rows</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                                <div class="form-group input-group">
                                                    <input type="text" id="search_input_all" onkeyup="FilterkeyWord_all_table()" placeholder="Search.." class="form-control">
                                                    <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i>
                                                    </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6">
                                                <div class="dropdown">
                                                    <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                    </span>
                                                    <div class="dropdown_table1">
                                                        <div class="toggles">
                                                            <label>
                                                            <span>All</span>
                                                            <input type="checkbox" name="" class="checkAll" value="" >
                                                            </label>
                                                            <label>
                                                            <span>Brandname</span>
                                                            <input type="checkbox" name="toggle[]" value="sn">
                                                            </label>
                                                            <label>
                                                            <span>makeModelNo</span>
                                                            <input type="checkbox" name="toggle[]" value="pi">
                                                            </label>
                                                            <label>
                                                            <span>serialNumber</span>
                                                            <input type="checkbox" name="toggle[]" value="invoicenum">
                                                            </label>
                                                            <label>
                                                            <span>assetTag</span>
                                                            <input type="checkbox" name="toggle[]" value="rwqno">
                                                            </label>
                                                            <label>
                                                            <span>locationFrom</span>
                                                            <input type="checkbox" name="toggle[]" value="piinvoicedate">
                                                            </label>
                                                            <label>
                                                            <span>value</span>
                                                            <input type="checkbox" name="toggle[]" value="status">
                                                            </label>
                                                            <label>
                                                            <span>lastModified</span>
                                                            <input type="checkbox" name="toggle[]" value="platform">
                                                            </label>
                                                            <label>
                                                            <span>value</span>
                                                            <input type="checkbox" name="toggle[]" value="engineversion">
                                                            </label>
                                                            <label>
                                                            <span>lastModified</span>
                                                            <input type="checkbox" name="toggle[]" value="operations">
                                                            </label>
                                                            <label>
                                                            <span>View</span>
                                                            <input type="checkbox" name="toggle[]" value="viewp">
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <?php */?>
                            </div>
                            <!------------------- ALL Request ------------------->
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="tab-content" id="filterdata">
                                    <table class="table table-striped table-bordered table-hover w-100" id="data_Tbl">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="sn sorting">#</th>
                                                <th class="text-center pi sorting">Request Number</th>
                                                <th class="invoicenum sorting">Request Date</th>
                                                <th class="text-center rwqno sorting">Request For</th>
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
                                                 $result = mysqli_query($con,"SELECT x.*,x.payreqfor,x.created_on,x.id as reqid, y.fullname, z.* FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' ORDER BY x.`id` DESC");
                                                
                                                $i = 1;
                                                while($fetch=mysqli_fetch_object($result))
                                                {
                                                /* common for all request */
                                                $stat = $fetch->payreq_status; // request_status
                                                $stage_no = $fetch->stage_no;// Row stage no
                                                $requestfor = $fetch->payreqfor;
                                                if($requestfor == 'Vendor'){
                                                    $url = 'finance/payapproval_vendor.php';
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
                                                }elseif($requestfor == "Supplier"){
                                                    $url = 'finance/payapproval_supplier.php';//for menu_link
                                                    $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthsplr = mysqli_fetch_object($splrqr);
                                                   $cre_to = $fthsplr->supplier_name;
                                                   $prjname = $fthsplr->pname;
                                                }elseif($requestfor == 'Transporter'){
                                                    $url = 'finance/payapproval_transporter.php';
                                                    $tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthtrns = mysqli_fetch_object($tnsprtqr);
                                                   $cre_to = $fthtrns->transport_name;
                                                   $prjname = $fthtrns->pname;
                                                }elseif($requestfor == 'Rent'){
                                                    $url = 'finance/payapproval_rent.php';
                                                    $cre_to = "Show In View Section";
                                                   $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthtrns = mysqli_fetch_object($rentprtqr);
                                                   $prjname = $fthtrns->pname;
                                                }elseif($requestfor == 'Others'){
                                                    $url = 'finance/payapproval_others.php';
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
                                                }elseif($requestfor == 'GST'){
                                                    $url = 'finance/payapproval_gst.php';
                                                     $cre_to = "Not Available";
                                                   $prjname = "Not Available";
                                                }elseif($requestfor == 'Withdraw'){
                                                    $url = 'finance/payapproval_withdraw.php';
                                                     $cre_to = "Not Available";
                                                   $prjname = "Not Available";
                                                }elseif($requestfor == 'Collection'){
                                                    $url = 'finance/payapproval_collection.php';
                                                    $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthcln = mysqli_fetch_object($clnqr);
                                                   $cre_to = $fthcln->companynm;
                                                   $prjname = "Not Available";
                                                }elseif($requestfor == 'Operator'){
                                                    $url = 'finance/payapproval_operator.php';
                                                    $cre_to = "Operator";
                                                   $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$fetch->sub_prj'");
                                                   $fthtrns = mysqli_fetch_object($prjqry);
                                                   $prjname = $fthtrns->spname;
                                                }
                                                $getmenuid = mysqli_query($con, "SELECT * FROM master_menu WHERE menu_link LIKE '".$url."'");
                                                $getmenid = mysqli_fetch_object($getmenuid);
                                                $menuid = $getmenid->id; // menu id
                                                $created_by = $fetch->reqbyid;
                                                $departtid= getdeptid($con,$created_by); // get department id 

                                                /* code end */
                                                 if ($fetch->payreqfor == "Others") {?>
                                            <tr class="bg-org">
                                                <?php }else{?>
                                            <tr>
                                                <?php }?>
                                                <td class="sn"><?php echo $i; ?></td>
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
                                                <td class="rwqno"><?php echo $fetch->payreqfor; ?></td>
                                                <td class="piinvoicedate"><?php echo "&#8377; ".$fetch->payreq_amt; ?></td>
                                                <td class="status"><?php echo $fetch->fullname; ?></td>
                                                <td class="platform"><?php echo $cre_to; ?></td>
                                                <td class="engineversion"><?php echo $prjname; ?></td>
                                                <td class="operations">
                                                    <?php 
                                                        if($stat == '0'){
                                                            $status = 'Request Raised';
                                                            $color = 'color:Orange';
                                                        }elseif($stat == '2'){
                                                            $status =  getstatus($con,'fin_payreq_aprvl_msg','payreqid',$fetch->pay_request_id,'stage_remark');
                                                            $color = 'color:blue';
                                                        }else{
                                                            $arrayde =  getstatusdetails($con,'fin_payreq_aprvl_msg','payreqid',$fetch->pay_request_id,$stat,'stage_remark');
                                                            $status = $arrayde[0];
                                                            $color = $arrayde[1];
                                                        }
                                                    ?>
                                                    <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                                </td>
                                                <td>
                                                    <?php 
                                                        
                                                        if($stat == 0 || $stat == 2)
                                                        {
                                                            $colors = 'color:Red';
                                                            $data =  payliststatuswith($con,$menuid,$stage_no, $stat,'','',$departtid); 
                                                        }else{
                                                            $colors = 'color:Green';
                                                            $data = statuswithother($con,'fin_payreq_aprvl_msg','payreqid',$fetch->pay_request_id,$stat,'stat_msg_by');
                                                        }
                                                    ?>
                                                     <b style="<?php echo $colors; ?>"><?php echo $data; ?></b>
                                                </td>
                                                <td nowrap style="vertical-align: middle;">
                                                    <?php 
                                                        if($fetch->payreqfor=='Operator'){
                                                          echo "<a href='viewoptrpayrequest.php?id=$fetch->reqid' style='text-decoration:none;' class='btn btn-primary btn-xs'> View </a>";
                                                        }else{
                                                            echo "<a href='vwpayrequest.php?id=$fetch->reqid' style='text-decoration:none;' class='btn btn-primary btn-xs'><b>View</b></a>";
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

                            <!------------------- Pending Request Table ------------------->
                            <div class="tab-pane fade" id="tab-info-1">
                                <div class="tab-content" id="filterdata1">
                                    <table class="table table-striped table-bordered" id="data_Tbl1">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="sn sorting">#</th>
                                                <th class="text-center pi sorting">Request Number</th>
                                                <th class="invoicenum sorting">Request Date</th>
                                                <th class="text-center rwqno sorting">Request For</th>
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
                                                 $result = mysqli_query($con,"SELECT x.*,x.payreqfor,x.created_on,x.id as reqid, y.fullname, z.* FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '0' ORDER BY x.`id` DESC");
                                                
                                                $i = 1;
                                                while($fetch=mysqli_fetch_object($result))
                                                {
                                                /* common for all request */
                                                $stat = $fetch->payreq_status; // request_status
                                                $stage_no = $fetch->stage_no;// Row stage no
                                                $requestfor = $fetch->payreqfor;
                                                if($requestfor == 'Vendor'){
                                                    $url = 'finance/payapproval_vendor.php';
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
                                                }elseif($requestfor == "Supplier"){
                                                    $url = 'finance/payapproval_supplier.php';//for menu_link
                                                    $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthsplr = mysqli_fetch_object($splrqr);
                                                   $cre_to = $fthsplr->supplier_name;
                                                   $prjname = $fthsplr->pname;
                                                }elseif($requestfor == 'Transporter'){
                                                    $url = 'finance/payapproval_transporter.php';
                                                    $tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthtrns = mysqli_fetch_object($tnsprtqr);
                                                   $cre_to = $fthtrns->transport_name;
                                                   $prjname = $fthtrns->pname;
                                                }elseif($requestfor == 'Rent'){
                                                    $url = 'finance/payapproval_rent.php';
                                                    $cre_to = "Show In View Section";
                                                   $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthtrns = mysqli_fetch_object($rentprtqr);
                                                   $prjname = $fthtrns->pname;
                                                }elseif($requestfor == 'Others'){
                                                    $url = 'finance/payapproval_others.php';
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
                                                }elseif($requestfor == 'GST'){
                                                    $url = 'finance/payapproval_gst.php';
                                                     $cre_to = "Not Available";
                                                   $prjname = "Not Available";
                                                }elseif($requestfor == 'Withdraw'){
                                                    $url = 'finance/payapproval_withdraw.php';
                                                     $cre_to = "Not Available";
                                                   $prjname = "Not Available";
                                                }elseif($requestfor == 'Collection'){
                                                    $url = 'finance/payapproval_collection.php';
                                                    $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthcln = mysqli_fetch_object($clnqr);
                                                   $cre_to = $fthcln->companynm;
                                                   $prjname = "Not Available";
                                                }elseif($requestfor == 'Operator'){
                                                    $url = 'finance/payapproval_operator.php';
                                                    $cre_to = "Operator";
                                                   $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$fetch->sub_prj'");
                                                   $fthtrns = mysqli_fetch_object($prjqry);
                                                   $prjname = $fthtrns->spname;
                                                }
                                                $getmenuid = mysqli_query($con, "SELECT * FROM master_menu WHERE menu_link LIKE '".$url."'");
                                                $getmenid = mysqli_fetch_object($getmenuid);
                                                $menuid = $getmenid->id; // menu id
                                                $created_by = $fetch->reqbyid;
                                                $departtid= getdeptid($con,$created_by); // get department id 

                                                /* code end */
                                                 if ($fetch->payreqfor == "Others") {?>
                                            <tr class="bg-org">
                                                <?php }else{?>
                                            <tr>
                                                <?php }?>
                                                <td class="sn"><?php echo $i; ?></td>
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
                                                <td class="rwqno"><?php echo $fetch->payreqfor; ?></td>
                                                <td class="piinvoicedate"><?php echo "&#8377; ".$fetch->payreq_amt; ?></td>
                                                <td class="status"><?php echo $fetch->fullname; ?></td>
                                                <td class="platform"><?php echo $cre_to; ?></td>
                                                <td class="engineversion"><?php echo $prjname; ?></td>
                                                <td class="operations">
                                                    <?php 
                                                        if($stat == '0'){
                                                            $status = 'Request Raised';
                                                            $color = 'color:Orange';
                                                        }elseif($stat == '2'){
                                                            $status =  getstatus($con,'fin_payreq_aprvl_msg','payreqid',$fetch->pay_request_id,'stage_remark');
                                                            $color = 'color:blue';
                                                        }else{
                                                            $arrayde =  getstatusdetails($con,'fin_payreq_aprvl_msg','payreqid',$fetch->pay_request_id,$stat,'stage_remark');
                                                            $status = $arrayde[0];
                                                            $color = $arrayde[1];
                                                        }
                                                    ?>
                                                    <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                                </td>
                                                <td>
                                                    <?php 
                                                        
                                                        if($stat == 0 || $stat == 2)
                                                        {
                                                            $colors = 'color:Red';
                                                            $data =  payliststatuswith($con,$menuid,$stage_no, $stat,'','',$departtid); 
                                                        }else{
                                                            $colors = 'color:Green';
                                                            $data = statuswithother($con,'fin_payreq_aprvl_msg','payreqid',$fetch->pay_request_id,$stat,'stage_remark');
                                                        }
                                                    ?>
                                                     <b style="<?php echo $colors; ?>"><?php echo $data; ?></b>
                                                </td>
                                                <td nowrap style="vertical-align: middle;">
                                                    <?php 
                                                        if($fetch->payreqfor=='Operator'){
                                                          echo "<a href='viewoptrpayrequest.php?id=$fetch->reqid' style='text-decoration:none;' class='btn btn-primary btn-xs'> View </a>";
                                                        }else{
                                                            echo "<a href='vwpayrequest.php?id=<?php echo $fetch->reqid; ?>'' style='text-decoration:none;' class='btn btn-primary btn-xs'><b>View</b></a>";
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
                            <!------------------- Pending Request End ------------------->

                            <!------------------- Approved Request Table ------------------->
                            <div class="tab-pane fade" id="tab-info-2">
                                <div class="tab-content" id="filterdata2">
                                    <table class="table table-striped table-bordered" id="data_Tbl2">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="sn sorting">#</th>
                                                <th class="text-center pi sorting">Request Number</th>
                                                <th class="invoicenum sorting">Request Date</th>
                                                <th class="text-center rwqno sorting">Request For</th>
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
                                                 $result = mysqli_query($con,"SELECT x.*,x.payreqfor,x.created_on,x.id as reqid, y.fullname, z.* FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' ORDER BY x.`id` DESC");
                                                
                                                $i = 1;
                                                while($fetch=mysqli_fetch_object($result))
                                                {
                                                /* common for all request */
                                                $stat = $fetch->payreq_status; // request_status
                                                $stage_no = $fetch->stage_no;// Row stage no
                                                $requestfor = $fetch->payreqfor;
                                                if($requestfor == 'Vendor'){
                                                    $url = 'finance/payapproval_vendor.php';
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
                                                }elseif($requestfor == "Supplier"){
                                                    $url = 'finance/payapproval_supplier.php';//for menu_link
                                                    $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthsplr = mysqli_fetch_object($splrqr);
                                                   $cre_to = $fthsplr->supplier_name;
                                                   $prjname = $fthsplr->pname;
                                                }elseif($requestfor == 'Transporter'){
                                                    $url = 'finance/payapproval_transporter.php';
                                                    $tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthtrns = mysqli_fetch_object($tnsprtqr);
                                                   $cre_to = $fthtrns->transport_name;
                                                   $prjname = $fthtrns->pname;
                                                }elseif($requestfor == 'Rent'){
                                                    $url = 'finance/payapproval_rent.php';
                                                    $cre_to = "Show In View Section";
                                                   $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthtrns = mysqli_fetch_object($rentprtqr);
                                                   $prjname = $fthtrns->pname;
                                                }elseif($requestfor == 'Others'){
                                                    $url = 'finance/payapproval_others.php';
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
                                                }elseif($requestfor == 'GST'){
                                                    $url = 'finance/payapproval_gst.php';
                                                     $cre_to = "Not Available";
                                                   $prjname = "Not Available";
                                                }elseif($requestfor == 'Withdraw'){
                                                    $url = 'finance/payapproval_withdraw.php';
                                                     $cre_to = "Not Available";
                                                   $prjname = "Not Available";
                                                }elseif($requestfor == 'Collection'){
                                                    $url = 'finance/payapproval_collection.php';
                                                    $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthcln = mysqli_fetch_object($clnqr);
                                                   $cre_to = $fthcln->companynm;
                                                   $prjname = "Not Available";
                                                }elseif($requestfor == 'Operator'){
                                                    $url = 'finance/payapproval_operator.php';
                                                    $cre_to = "Operator";
                                                   $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$fetch->sub_prj'");
                                                   $fthtrns = mysqli_fetch_object($prjqry);
                                                   $prjname = $fthtrns->spname;
                                                }
                                                $getmenuid = mysqli_query($con, "SELECT * FROM master_menu WHERE menu_link LIKE '".$url."'");
                                                $getmenid = mysqli_fetch_object($getmenuid);
                                                $menuid = $getmenid->id; // menu id
                                                $created_by = $fetch->reqbyid;
                                                $departtid= getdeptid($con,$created_by); // get department id 

                                                /* code end */
                                                 if ($fetch->payreqfor == "Others") {?>
                                            <tr class="bg-org">
                                                <?php }else{?>
                                            <tr>
                                                <?php }?>
                                                <td class="sn"><?php echo $i; ?></td>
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
                                                <td class="rwqno"><?php echo $fetch->payreqfor; ?></td>
                                                <td class="piinvoicedate"><?php echo "&#8377; ".$fetch->payreq_amt; ?></td>
                                                <td class="status"><?php echo $fetch->fullname; ?></td>
                                                <td class="platform"><?php echo $cre_to; ?></td>
                                                <td class="engineversion"><?php echo $prjname; ?></td>
                                                <td class="operations">
                                                    <?php 
                                                        if($stat == '0'){
                                                            $status = 'Request Raised';
                                                            $color = 'color:Orange';
                                                        }elseif($stat == '2'){
                                                            $status =  getstatus($con,'fin_payreq_aprvl_msg','payreqid',$fetch->pay_request_id,'stage_remark');
                                                            $color = 'color:blue';
                                                        }else{
                                                            $arrayde =  getstatusdetails($con,'fin_payreq_aprvl_msg','payreqid',$fetch->pay_request_id,$stat,'stage_remark');
                                                            $status = $arrayde[0];
                                                            $color = $arrayde[1];
                                                        }
                                                    ?>
                                                    <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                                </td>
                                                <td>
                                                    <?php 
                                                        
                                                        if($stat == 0 || $stat == 2)
                                                        {
                                                            $colors = 'color:Red';
                                                            $data =  payliststatuswith($con,$menuid,$stage_no, $stat,'','',$departtid); 
                                                        }else{
                                                            $colors = 'color:Green';
                                                            $data = statuswithother($con,'fin_payreq_aprvl_msg','payreqid',$fetch->pay_request_id,$stat,'stage_remark');
                                                        }
                                                    ?>
                                                     <b style="<?php echo $colors; ?>"><?php echo $data; ?></b>
                                                </td>
                                                <td nowrap style="vertical-align: middle;">
                                                    <?php 
                                                        if($fetch->payreqfor=='Operator'){
                                                          echo "<a href='viewoptrpayrequest.php?id=$fetch->reqid' style='text-decoration:none;' class='btn btn-primary btn-xs'> View </a>";
                                                        }else{
                                                            echo "<a href='vwpayrequest.php?id=<?php echo $fetch->reqid; ?>'' style='text-decoration:none;' class='btn btn-primary btn-xs'><b>View</b></a>";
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
                                                <th class="text-center pi sorting">Request Number</th>
                                                <th class="invoicenum sorting">Request Date</th>
                                                <th class="text-center rwqno sorting">Request For</th>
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
                                                 $result = mysqli_query($con,"SELECT x.*,x.payreqfor,x.created_on,x.id as reqid, y.fullname, z.* FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '6' ORDER BY x.`id` DESC");
                                                
                                                $i = 1;
                                                while($fetch=mysqli_fetch_object($result))
                                                {
                                                /* common for all request */
                                                $stat = $fetch->payreq_status; // request_status
                                                $stage_no = $fetch->stage_no;// Row stage no
                                                $requestfor = $fetch->payreqfor;
                                                if($requestfor == 'Vendor'){
                                                    $url = 'finance/payapproval_vendor.php';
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
                                                }elseif($requestfor == "Supplier"){
                                                    $url = 'finance/payapproval_supplier.php';//for menu_link
                                                    $splrqr = mysqli_query($con, "SELECT x.*,y.supplier_name,z.pname FROM `fin_payment_request_supplier` x, `prj_supplier` y, `prj_project` z WHERE x.`splrnm`=y.`id` AND x.`prjctnm`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthsplr = mysqli_fetch_object($splrqr);
                                                   $cre_to = $fthsplr->supplier_name;
                                                   $prjname = $fthsplr->pname;
                                                }elseif($requestfor == 'Transporter'){
                                                    $url = 'finance/payapproval_transporter.php';
                                                    $tnsprtqr = mysqli_query($con, "SELECT x.*, y.transport_name, z.pname, a.spname, b.sub_bms FROM `fin_payment_request_transporter` x, `prj_transport` y, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE x.`trnsprtnm`=y.`id` AND x.`prjid`=z.`id` AND x.`subprj_id`=a.`id` AND x.`bms_id`=b.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthtrns = mysqli_fetch_object($tnsprtqr);
                                                   $cre_to = $fthtrns->transport_name;
                                                   $prjname = $fthtrns->pname;
                                                }elseif($requestfor == 'Rent'){
                                                    $url = 'finance/payapproval_rent.php';
                                                    $cre_to = "Show In View Section";
                                                   $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthtrns = mysqli_fetch_object($rentprtqr);
                                                   $prjname = $fthtrns->pname;
                                                }elseif($requestfor == 'Others'){
                                                    $url = 'finance/payapproval_others.php';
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
                                                }elseif($requestfor == 'GST'){
                                                    $url = 'finance/payapproval_gst.php';
                                                     $cre_to = "Not Available";
                                                   $prjname = "Not Available";
                                                }elseif($requestfor == 'Withdraw'){
                                                    $url = 'finance/payapproval_withdraw.php';
                                                     $cre_to = "Not Available";
                                                   $prjname = "Not Available";
                                                }elseif($requestfor == 'Collection'){
                                                    $url = 'finance/payapproval_collection.php';
                                                    $clnqr = mysqli_query($con, "SELECT x.*, y.companynm, z.subtypenm FROM `fin_payment_request_collection` x, `fin_customers` y, `fin_grouping_subtype` z WHERE x.`client_nm`=y.`id` AND x.`dbtr_typ`=z.`id` AND x.`payreq_id`='$fetch->pay_request_id'");
                                                   $fthcln = mysqli_fetch_object($clnqr);
                                                   $cre_to = $fthcln->companynm;
                                                   $prjname = "Not Available";
                                                }elseif($requestfor == 'Operator'){
                                                    $url = 'finance/payapproval_operator.php';
                                                    $cre_to = "Operator";
                                                   $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$fetch->sub_prj'");
                                                   $fthtrns = mysqli_fetch_object($prjqry);
                                                   $prjname = $fthtrns->spname;
                                                }
                                                $getmenuid = mysqli_query($con, "SELECT * FROM master_menu WHERE menu_link LIKE '".$url."'");
                                                $getmenid = mysqli_fetch_object($getmenuid);
                                                $menuid = $getmenid->id; // menu id
                                                $created_by = $fetch->reqbyid;
                                                $departtid= getdeptid($con,$created_by); // get department id 

                                                /* code end */
                                                 if ($fetch->payreqfor == "Others") {?>
                                            <tr class="bg-org">
                                                <?php }else{?>
                                            <tr>
                                                <?php }?>
                                                <td class="sn"><?php echo $i; ?></td>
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
                                                <td class="rwqno"><?php echo $fetch->payreqfor; ?></td>
                                                <td class="piinvoicedate"><?php echo "&#8377; ".$fetch->payreq_amt; ?></td>
                                                <td class="status"><?php echo $fetch->fullname; ?></td>
                                                <td class="platform"><?php echo $cre_to; ?></td>
                                                <td class="engineversion"><?php echo $prjname; ?></td>
                                                <td class="operations">
                                                    <?php 
                                                        if($stat == '0'){
                                                            $status = 'Request Raised';
                                                            $color = 'color:Orange';
                                                        }elseif($stat == '2'){
                                                            $status =  getstatus($con,'fin_payreq_aprvl_msg','payreqid',$fetch->pay_request_id,'stage_remark');
                                                            $color = 'color:blue';
                                                        }else{
                                                            $arrayde =  getstatusdetails($con,'fin_payreq_aprvl_msg','payreqid',$fetch->pay_request_id,$stat,'stage_remark');
                                                            $status = $arrayde[0];
                                                            $color = $arrayde[1];
                                                        }
                                                    ?>
                                                    <b style="<?php echo $color; ?>"><?php echo $status; ?></b>
                                                </td>
                                                <td>
                                                    <?php 
                                                        
                                                        if($stat == 0 || $stat == 2)
                                                        {
                                                            $colors = 'color:Red';
                                                            $data =  payliststatuswith($con,$menuid,$stage_no, $stat,'','',$departtid); 
                                                        }else{
                                                            $colors = 'color:Green';
                                                            $data = statuswithother($con,'fin_payreq_aprvl_msg','payreqid',$fetch->pay_request_id,$stat,'stage_remark');
                                                        }
                                                    ?>
                                                     <b style="<?php echo $colors; ?>"><?php echo $data; ?></b>
                                                </td>
                                                <td nowrap style="vertical-align: middle;">
                                                    <?php 
                                                        if($fetch->payreqfor=='Operator'){
                                                          echo "<a href='viewoptrpayrequest.php?id=$fetch->reqid' style='text-decoration:none;' class='btn btn-primary btn-xs'> View </a>";
                                                        }else{
                                                            echo "<a href='vwpayrequest.php?id=<?php echo $fetch->reqid; ?>'' style='text-decoration:none;' class='btn btn-primary btn-xs'><b>View</b></a>";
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