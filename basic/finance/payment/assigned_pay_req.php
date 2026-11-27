<?php 
require_once('../../auth.php');
require_once('../../config.php'); 
require_once '../../new_header.php';
include('payfunction.php');
error_reporting(0);
function getdateformat($con)
{ // get currency form dynamic table

    $getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");

    $getdate = mysqli_fetch_assoc($getdateformatdetails);

    return $getdate['value'];
}
?>
<title>Unassiged payment</title>
<?php
$requestfor = isset($_GET['requestfor']) ? $_GET['requestfor'] : 'Vendor';
$sessionid = $_SESSION['ERP_SESS_ID'];
$requestTypes = ['Supplier', 'Vendor', 'Transporter','Rent','Operator','Others','GST','Withdraw','Collection'];
$pendingCounts = [];
foreach ($requestTypes as $type) {
    if($type == 'Supplier' || $type == 'Vendor' || $type == 'Transporter' || $type == 'Rent' || $type == 'Operator' || $type == 'Others' ){
        if($type == 'Supplier'){
            $query = "SELECT COUNT(z.id) AS count FROM fin_all_pay_request z WHERE z.status = '1' AND z.request_for = 'Supplier' AND z.payreq_status = '1' AND z.payment_status = '0' AND z.bank_payment_sts = '1' AND z.request_for = '$type' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num)";
            $result = mysqli_query($con, $query);
            $row = mysqli_fetch_assoc($result);
            $pendingCounts[$type] = $row['count'];
        }
        else if($type == 'Rent'){
            $query = "SELECT COUNT(z.id) AS count FROM fin_all_pay_request z WHERE z.status = '1' AND z.request_for = 'Rent' AND z.payreq_status = '1' AND z.payment_status = '0' AND z.bank_payment_sts = '1' AND z.request_for = '$type' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num)";
            $result = mysqli_query($con, $query);
            $row = mysqli_fetch_assoc($result);
            $pendingCounts[$type] = $row['count'];
        }
        else if($type == 'Operator'){
            $query = "SELECT COUNT(z.id) AS count FROM fin_all_pay_request z WHERE z.status = '1' AND z.payreq_status = '1' AND z.payment_status = '0' AND z.bank_payment_sts = '1' AND z.request_for = '$type' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num)";
            $result = mysqli_query($con, $query);
            $row = mysqli_fetch_assoc($result);
            $pendingCounts[$type] = $row['count'];  
        }
        else{
            $query = "SELECT COUNT(z.id) AS count FROM fin_all_pay_request z WHERE z.status = '1'  AND z.request_for = '$type' AND  z.payreq_status = '1' AND z.payment_status = '0' AND z.bank_payment_sts = '1' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num)";
            $result = mysqli_query($con, $query);
            $row = mysqli_fetch_assoc($result);
            $pendingCounts[$type] = $row['count'];
        }
        

    }
    else if($type == 'Expense' || $type == 'HR'){
        $query = "SELECT COUNT(*) AS count FROM fin_all_pay_request  WHERE `request_for` = '$type' AND `status_code` = 's' AND `status_description` = 'success'";
        $result = mysqli_query($con, $query);
        $row = mysqli_fetch_assoc($result);
        $pendingCounts[$type] = $row['count'];
    }
    
}
// Assign pending counts
$supplierpending = $pendingCounts['Supplier'];
$vendorpending = $pendingCounts['Vendor'];
$transpending = $pendingCounts['Transporter'];
$rentpending = $pendingCounts['Rent'];
$operatorpending = $pendingCounts['Operator'];
$otherspending = $pendingCounts['Others'];
$expensepending = $pendingCounts['Expense'];
$hrpending = $pendingCounts['HR'];
?>
<style>
    .redcls{
        color:blue;
        font-weight:800px;
    }
    /* #listing_tableID thead {
    position: sticky;
    top: -1px;
    z-index: 999;
    background: #f9f9f9;
    }
    #listing_reqtab .table-responsive {
        overflow-x: auto;
        overflow-y: auto;
        max-height: 500px;
    } */
</style>
<div id="page-wrapper"> 
        <section class="top-sec animatePageIn" id="pageContent">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                  <div class="panel tabbed-panel panel-info">
                     <div class="panel-heading clearfix p-0">
                        <div class="row px-2 p-0">
                            <div class="col-lg-8 col-md-4 col-sm-6 col-xs-12 pull-left  mb-1 mt-1">
                                <a href="mngpayrequest.php" style="border: 1px solid #007BFF; background-color:<?php echo $bgc ?> ; color: <?php echo $tc ?>;padding: 6px 15px;" class="btn btn-md <?php echo $atv ?>" target="_blank">ALL Request</a>
                                <a href="mngpayrequest.php?tab_type=apprv" style="border: 1px solid #28A745; background-color: <?php echo $abgc ?>; color: <?php echo $atc ?>;padding: 6px 15px;" class="btn btn-md <?php echo $eatv ?>" target="_blank">Approved</a>
                                <a href="mngpayrequest.php?tab_type=reject" style="border: 1px solid #DC3545; background-color: <?php echo $rbgc; ?>; color: <?php echo $ratc; ?>;padding: 6px 15px;" class="btn btn-md <?php echo $ratv; ?>" target="_blank">Reject</a>
                                <a href="assigned_pay_req.php" style="border: 1px solid #17a2b8; background-color: #17a2b8; color: #fff;padding: 6px 15px;" class="btn btn-md active">Not Assigned</a>
                                <a href="partiallyassn.php" style="border: 1px solid #ffc107; background-color: <?php echo $p_bg_col; ?>; color: <?php echo $p_col; ?>;padding: 6px 15px;" class="btn btn-md <?php echo $p_active; ?>">Partially Assigned</a>
                            </div>
                        </div>
                        <div class="row px-2">
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left">
                                <ul class="nav nav-tabs">
                                    <?php echo $pendstatement1;?>
                                    <li class="<?php if($requestfor == 'Vendor'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Vendor')">Vendor</a></li>
                                    <li class="<?php if($requestfor == 'Supplier'){?>active<?php }?>"><a href="#listing_reqtab" data-toggle="tab" aria-expanded="true" onclick="addToUrl('Supplier')">Supplier<?php echo $supplierpending;?></a></li>
                                    <li class="<?php if($requestfor == 'Transporter'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Transporter')">Transporter</a></li>
                                    <li class="<?php if($requestfor == 'Rent'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Rent')">Rent</a></li>
                                    <li class="<?php if($requestfor == 'Operator'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Operator')">Operator</a></li>
                                    <li class="<?php if($requestfor == 'Others'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Others')">Others</a></li>
                                    <li class="<?php if($requestfor == 'GST'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('GST')">GST</a></li>
                                    <li class="<?php if($requestfor == 'Withdraw'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Withdraw')">Withdraw</a></li>
                                    <li class="<?php if($requestfor == 'Collection'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Collection')">Collection</a></li>
                                    
                                </ul>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <h5 class="fw-bolder m-0 pt-1 text-center">Unassigned Pyment Request</h5>
                                <marquee><p class="mb-0 text-danger">Unassigned Pyment Request</p></marquee>
                            </div>
                            <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                            <input type="hidden" name="session_id" id="session_id" value=<?php echo $_SESSION['ERP_SESS_ID']; ?>>

                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                </div>
                            </div>
                        </div>
                        
                     </div>
                     <?php 
                            $condition = ' AND `bank_payment_sts` = "1" AND `request_for` = "'.$requestfor.'"';
                            
                    ?>
                     <div class="panel-body p-0">
                        <div class="tab-content">
                            <input name="requestfor" value="<?php echo $requestfor; ?>" id="requestfor" type ="hidden">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading">
                                    <div class="row">
                                    <form class="" name="search" method="get" action="">
                                        <div class="form-row">
                                           <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <div class="form-group">
                                                        <input type="date" name="fdate" class="form-control" id="fdate" value="" placeholder="Date From" onChange="load_data('', 0)">

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <div class="form-group">
                                                        <input type="date" name="edate" class="form-control" id="todate" value="" placeholder="Date To" onChange="load_data('', 0)">

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="org_name" id="org_name" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">Select Organisation</option>

                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT id, organisation FROM `prj_organisation` WHERE status = '1'");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="r_number" id="r_number" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">Request Number</option>
                                                        <?php $fetchdept = mysqli_query($con, "SELECT id,pr_num,is_multiple_prnum  FROM `fin_all_pay_request` WHERE status='1' $condition   ORDER BY `id` DESC");
                                                        while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                                            if ($fetchdeptrs->is_multiple_prnum == 0) {
                                                                $pr_num = $fetchdeptrs->pr_num;
                                                            } else {
                                                                $prnums = explode('#', $fetchdeptrs->pr_num);
                                                                $pr_num =  $prnums[0] . ' - ' . end($prnums);
                                                            }
                                                        ?>
                                                            <option value="<?php echo $fetchdeptrs->id; ?>"><?php echo $pr_num; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="order_number" id="order_number" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">Order Number</option>
                                                        <?php $fetchorder = mysqli_query($con, "SELECT DISTINCT order_num  FROM `fin_all_pay_request` WHERE status='1' $condition   ORDER BY `id` DESC");
                                                        while ($fetchrders = mysqli_fetch_object($fetchorder)) {
                                                            $ordernumber = $fetchrders->order_num;
                                                        ?>
                                                            <option value="<?php echo $ordernumber; ?>"><?php echo $ordernumber; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1 ">
                                                    <select name="r_amount" id="r_amount" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">Request Amount</option>
                                                        <?php $fetchdept = mysqli_query($con, "SELECT DISTINCT payreq_amt FROM `fin_all_pay_request`  WHERE status='1' $condition   ORDER BY `id` DESC");
                                                        while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                                            $payreq_amt = $fetchdeptrs->payreq_amt;
                                                        ?>
                                                            <option value="<?php echo $payreq_amt; ?>">&#8377 <?php echo $payreq_amt; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="emp_name" id="emp_name" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">Pay Request By - (Employee)</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT `id`,`fullname` FROM `mstr_emp` WHERE `status`='1'");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->fullname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12" id="creditor">
                                                <!-- Sreeo onload this is required do not remove this div-->
                                            </div>
                                             <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                                    <div class="num_rows mb-1">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows" onChange="load_data('', 0)">
                                                           <option value="10">10</option>
                                                           <option value="25">25</option>
                                                           <option value="50">50</option>
                                                           <option value="100">100</option>
                                                           <option value="200">200</option>
                                                           <option value="5000">Show ALL Rows</option>
                                                        </select>
                                                  </div>
                                             </div>
                                             <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                                    <div class="num_rows mb-1">
                                                        <a href="<?php echo SITE_URL; ?>/basic/finance/payment/assigned_pay_req.php?requestfor=Vendor" class="btn" onClick="history.go(0);">Refresh Page</a>
                                                    </div>
                                             </div>
                                           </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th>#</th>
                                                <th id="Organisation" class="text-center">Organisation Name </th>
                                                <th id="Request" class="text-center">Request For</th>
                                                <th id="rNumber" class="text-center pi ">Request Number</th>
                                                <th id="rDate" class="invoicenum ">Request Date</th>
                                                <th id="rAmount" class="text-center piinvoicedate ">Request Amount</th>
                                                <th id="rBy" class="text-center status ">Request By</th>
                                                <th id="Creditor" class="text-center platform ">Creditor Name</th>
                                                <th id="Project" class="text-center engineversion ">Project Name</th>
                                                <th id="Project" class="text-center engineversion ">Business Unit</th>
                                                <th id="Project" class="text-center engineversion ">Order Number</th>
                                                <th id="Status" class="text-center operations ">Status</th>
                                                <th id="dStatus" class="text-center viewp ">Status Details</th>
                                                <th id="reflect_ledger">Reflect in Ledger</th>
                                                <th>Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                if($requestfor == 'Supplier'){
                                                    $result1 = "SELECT x.*, x.id AS reqid, y.fullname, z.*, s.organisation, p.othrhead, p.prtclr FROM fin_payment_request x JOIN mstr_emp y ON x.reqbyid = y.id JOIN fin_all_pay_request z ON x.id = z.pay_request_id LEFT JOIN prj_organisation s ON s.id = z.organisation_id LEFT JOIN fin_payment_request_others p ON z.pay_request_id = p.payreq_id WHERE x.status = '1' AND z.payreq_status = '1' AND z.bank_payment_sts = '1' AND z.request_for = 'Supplier' AND ( NOT EXISTS ( SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num ) AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry f WHERE f.preqnum IN ( SELECT spr.sreqnum FROM fin_payment_request_supplier_pr spr WHERE spr.payreq_id = z.pay_request_id ) ) AND NOT EXISTS ( SELECT 1 FROM fin_payment_entry f WHERE f.preqnum IN (SELECT st.streqnum FROM fin_payment_request_supplier_transport st WHERE st.payreq_id = z.pay_request_id)))";
                                                }
                                                else if($requestfor == 'Rent'){
                                                    $result1 = "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN fin_payment_request_rent t ON t.payreq_id = z.pay_request_id LEFT JOIN fin_payment_request_rent_details u ON t.id = u.last_rnt_req_id LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`bank_payment_sts` = '1' AND z.request_for = 'Rent' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = u.rnt_rqst_num)";
                                                }
                                                else if($requestfor == 'Operator'){
                                                    $result1 = "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_optr_payrqst op ON op.pay_request_id = z.pay_request_id LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.request_for = 'Operator' AND z.`payreq_status` = '1' AND z.`bank_payment_sts` = '1' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = op.rqstno)";
                                                }
                                                else {
                                                    $result1 = "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.request_for = '$requestfor' AND z.`payreq_status` = '1' AND z.`bank_payment_sts` = '1' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = z.pr_num)";
                                                }
                                                // 
                                            ?>
                                        </tbody>
                                    </table>
                                    <!-- <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12"> -->
                                     <div id="rows_count"></div>
                                </div>
                                <!-- <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                                    <div class='pagination-container'>
                                        <nav>
                                            <ul class="pagination">
                                            </ul>
                                            <ul class="pagination1"></ul>
                                        </nav>
                                    </div>
                                </div> -->
                                <!-- </div> -->
                            </div>
                           
                        </div>
                     </div>
                  </div>
                </div>
           </div>
        </section>
    </div>
    <?php require_once('../../new_footer.php'); ?>
</div>
<!-- /#wrapper -->
<script type="text/javascript">
    $(document).ready(function(){
       $('#listing_tableID th').addClass('sorting');  
        load_data('',0);
       });

      $('#listing_tableID th').on("click", function(){                 
        if ($(this).hasClass("desc")){
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('asc');
            
        } else{
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('desc');

            
        }
        load_data(); 
     }); 
    function load_data(current, start){
        var limit = $('#maxRows').val();
        var pgNm = "notAssigned";
        if(start!=""){
            var start= "<?php echo $_SESSION['pgNum'];?>"; }
            var query = "<?php echo $result1;?>";
            var requestfor = $('#requestfor').val();  
            var fdt = $('#fdate').val();
        var tdt = $('#todate').val();
        var emp_name = $('#emp_name').val();
        var org_name = $('#org_name').val();
        var payreqfor = requestfor;
        var forcreditor = requestfor;
        var cr_name = '';
        var headname = '';
        var cr_otheName = '';
        if (forcreditor == '') {
            forcreditor = 'blank';
        } else if (forcreditor == 'Supplier') {
            if ($('#cr_nameSupplier').length) {
                cr_name = $('#cr_nameSupplier').val();
            }
        } else if (forcreditor == 'Vendor') {
            if ($('#cr_nameVendor').length) {
                cr_name = $('#cr_nameVendor').val();
            }
        } else if (forcreditor == 'Transporter') {
            if ($('#cr_nameTransporter').length) {
                cr_name = $('#cr_nameTransporter').val();
            }
        } else if (forcreditor == 'Others') {
            if ($('#cr_nameHead').length) {
                headname = $('#cr_nameHead').val();
                if ($('#cr_otheName').length) {
                    cr_otheName = $('#cr_otheName').val();
                    // alert(cr_otheName)
                }
            }
        }
        var r_number = $('#r_number').val();
        var order_number = $('#order_number').val();
        var r_amount = $('#r_amount').val();
        
        var pf = $('#pf').val();
        if (fdt != '' && tdt != '') {
            query += " AND x.`payreqdt` BETWEEN '" + fdt + "' AND '" + tdt + "' ";
        } else if (fdt != '') {
            query += " AND x.`payreqdt` = '" + fdt + "' ";
        } else if (tdt != '') {
            query += " AND x.`payreqdt` = '" + tdt + "' ";
        }
        if (emp_name != '') {
            query += " AND x.`reqbyid` ='" + emp_name + "' ";
        }
        if (org_name != '') {
            query += " AND z.`organisation_id` ='" + org_name + "' ";
        }
        if (payreqfor != '') {
            query += " AND x.payreqfor  LIKE '%" + payreqfor + "%' ";
        }
        if (r_number != '') {
            query += " AND z.id  ='" + r_number + "'";
        }
        if (order_number != '') {
            query += " AND z.order_num  ='" + order_number + "'";
        }
        if (r_amount != '') {
            query += " AND z.`payreq_amt` LIKE '%" + r_amount + "%' ";
        }
        if (cr_name !== '') {
            query += " AND z.party_name ='" + cr_name + "'  ";
            var crid = cr_name;
        }
        if (headname !== '') {
            query += " AND p.`othrhead` ='" + headname + "'  ";
        }
        if (cr_otheName !== '') {
            query += " AND p.`prtclr` ='" + cr_otheName + "'  ";
        }
        var ascsortfield, ascsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');
        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            sortby = "ORDER BY `x`.`id` DESC ";
        }
       
        query += sortby;
        console.log(query);
        $.ajax({
            url:"get_data_allpayreq_asgn.php",
            method:"POST",                   
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                payreqfor: forcreditor,
                crid: crid,
                headname: headname,
                cr_otheName: cr_otheName,
            },                    
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },                  
            success:function(data)
            {
                var obj = jQuery.parseJSON(data);
                //var obj = JSON.stringify(data);
                console.log(obj['tbl']);
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        })
    }
    function navPage(current){
      $('li.page-item').removeClass('active');
      $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
      load_data(current);
    }



</script>
<!-- script to disable right click -->
<script>
// document.addEventListener("contextmenu", function(event) {
//     event.preventDefault();
// });
</script>
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function () {
        const tables = document.querySelectorAll(
            "#listing_tableID, #listing_vendor, #listing_transport, #listing_rent, #listing_operator, #listing_others"
        );

        tables.forEach((table) => {
            const thead = table.querySelector("thead");

            if (thead) {
                const tableContainer = table.closest(".table-responsive");

                tableContainer.addEventListener("scroll", function () {
                    let scrollTop = tableContainer.scrollTop;
                    thead.style.position = "sticky";
                    thead.style.top = "0"; // Stick to the top of the container
                    thead.style.zIndex = "999";
                    thead.style.background = "#f9f9f9"; // Ensure visibility
                });
            }
        });
    });
    function addToUrl(requestfor) {
      let url = new URL(window.location.href);
        url.searchParams.set('requestfor', requestfor);
        window.location.href = url.toString(); // Reloads the page with updated URL
    }
    function downloadexcel() {
            var tabid = "1";
        var session_id = $('#session_id').val();
        var fdt = $('#fdate').val();
        var tdt = $('#todate').val();
        var org_name = $('#org_name').val();
        var r_number = $('#r_number').val();
        var order_number = $('#order_number').val();
        var r_amount = $('#r_amount').val();
        var emp_name = $('#emp_name').val();
        var payreqfor = $('#requestfor').val();

        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/payment/assigned_pay_req_excel.php?id=" + tabid +
            "&sesid=" + session_id + "&from_date=" + fdt +
            "&to_date=" + tdt + "&emp_name=" + emp_name + "&org_name=" + org_name + "&r_number=" + r_number +"&order_number=" + order_number +
            "&r_amount=" + r_amount + "&payreqfor=" + payreqfor);
    }
</script>
<script>
    $(document).ready(function () {
        // When FROM DATE is selected
        $("#fdate").on("change", function () {
            var fromDate = $(this).val();
            $("#todate").attr("min", fromDate); // Set min date for To Date
        });

        // When TO DATE is selected
        $("#todate").on("change", function () {
            var toDate = $(this).val();
            $("#fdate").attr("max", toDate); // Set max date for From Date
        });
    });
</script>