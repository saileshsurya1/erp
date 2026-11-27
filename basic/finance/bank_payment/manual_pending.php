<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once '../../new_header.php' ?>
<?php require_once 'payfunction.php';?>

<title>Manual payment</title>
<?php
$requestfor = isset($_GET['requestfor']) ? $_GET['requestfor'] : '';
$sessionid = $_SESSION['ERP_SESS_ID'];
$sql1 = mysqli_query($con, "SELECT `first_approver`, `sec_approver`, `third_approver`, `repayment_apprv` FROM `fin_payment_reqst_aprv` WHERE id='1'");
$fetchqapprv1 = mysqli_fetch_object($sql1);
$first  = explode(",", !empty($fetchqapprv1->first_approver) ? $fetchqapprv1->first_approver : '');
$second = explode(",", !empty($fetchqapprv1->sec_approver) ? $fetchqapprv1->sec_approver : '');
$third  = explode(",", !empty($fetchqapprv1->third_approver) ? $fetchqapprv1->third_approver : '');

$repay_apprv = explode(",", !empty($fetchqapprv1->repayment_apprv) ? $fetchqapprv1->repayment_apprv : '');
$show = "0"; // Default value
if (in_array($sessionid, $first)) {
    $frstappvid = $sessionid;
    $show = "1";
}
if (in_array($sessionid, $second)) {
    $secondappvid = $sessionid;
    $show = "1";
}
if (in_array($sessionid, $third)) {
    $thirdappvid = $sessionid;
    $show = "1";
}
if (in_array($sessionid, $repay_apprv)) {
    $repay_apprvid = $sessionid;
    $show = "1";
}
if ($sessionid == $frstappvid || $sessionid == $repay_apprvid) {
    $bankPaymentStatus = 0; 
} elseif ($sessionid == $secondappvid) {
    $bankPaymentStatus = 2;
} elseif ($sessionid == $thirdappvid) {
    $bankPaymentStatus = 3;
}

if (isset($bankPaymentStatus)) { // Ensure condition is valid before executing queries

    $commonConditions = "z.payreq_status = '1' AND z.bank_payment_sts = '".$bankPaymentStatus."' 
        AND z.payment_status = '0' AND z.payreq_dt >= '2025-01-01' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = z.pr_num)";  
    // Define request types
    $requestTypes = ['Supplier', 'Vendor', 'Transporter','Rent','Operator','Others'];
    $pendingCounts = [];

    foreach ($requestTypes as $type) {
        if($type == 'Rent'){
            $query = "
            SELECT COUNT(*) AS count
            FROM fin_all_pay_request z LEFT JOIN fin_payment_request_rent_details rnt ON rnt.payreq_id = z.pay_request_id WHERE z.payreq_status = '1' AND rnt.rnt_bank_payment_sts = '".$bankPaymentStatus."' 
        AND rnt.payment_status = '0' AND z.payreq_dt >= '2025-01-01' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = rnt.rnt_rqst_num) AND z.request_for = '$type'
        ";
        }else if($type == 'Operator'){
            $query = "
            SELECT COUNT(*) AS count
            FROM fin_all_pay_request z LEFT JOIN prj_optr_payrqst opr ON opr.pay_request_id = z.pay_request_id WHERE z.payreq_status = '1' AND opr.opr_bank_payment_sts = '".$bankPaymentStatus."' 
            AND z.payreq_dt >= '2025-01-01' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = opr.rqstno) AND z.request_for = '$type'
        ";
        }else{
            $query = "
            SELECT COUNT(*) AS count
            FROM fin_all_pay_request z WHERE $commonConditions AND z.request_for = '$type'
        ";
        }
        

        $result = mysqli_query($con, $query);
        $row = mysqli_fetch_assoc($result);
        $pendingCounts[$type] = $row['count'];
    }

    // Assign pending counts
    $supplierpending = $pendingCounts['Supplier'];
    $vendorpending = $pendingCounts['Vendor'];
    $transpending = $pendingCounts['Transporter'];
    $rentpending = $pendingCounts['Rent'];
    $operatorpending = $pendingCounts['Operator'];
    $otherspending = $pendingCounts['Others'];
}
?>
<style>
    .redcls{
        color:blue;
        font-weight:800px;
    }
    .wrap-text {
        word-wrap: break-word;
        overflow-wrap: break-word;
        white-space: normal;
        max-width: 150px; /* Adjust as needed */
    }
</style>
<div id="page-wrapper"> 
        <section class="top-sec animatePageIn" id="pageContent">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                  <div class="panel tabbed-panel panel-info">
                     <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                           <!-- <ul class="nav nav-tabs">
                            <?php echo $pendstatement1;?>
                              <li class="<?php if($requestfor == 'Supplier'){?>active<?php }?>"><a href="#listing_reqtab" data-toggle="tab" aria-expanded="true" onclick="addToUrl('Supplier')">Supplier<span class="redcls"> <?php echo "(".$supplierpending.")";?></span></a></li>
                              <li class="<?php if($requestfor == 'Vendor'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Vendor')">Vendor<span class="redcls"> <?php echo "(".$vendorpending.")";?></span></a></li>
                              <li class="<?php if($requestfor == 'Transporter'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Transporter')">Transporter<span class="redcls"> <?php echo "(".$transpending.")";?></span></a></li>
                              <li class="<?php if($requestfor == 'Rent'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Rent')">Rent<span class="redcls"> <?php echo "(".$rentpending.")";?></span></a></li>
                              <li class="<?php if($requestfor == 'Operator'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Operator')">Operator<span class="redcls"> <?php echo "(".$operatorpending.")";?></span></a></li>
                              <li class="<?php if($requestfor == 'Others'){?>active<?php }?>"><a href="#" data-toggle="tab" aria-expanded="false"  onclick="addToUrl('Others')">Others<span class="redcls"> <?php echo "(".$otherspending.")";?></span></a></li>
                           </ul> -->
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Net/Manual Banking Approval</h5>
                            <marquee><p class="mb-0 text-danger">Net Banking Approval / Manual Banking Approval</p></marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                           <div class="list_icon text-right mr-1">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            </div>
                        </div>
                     </div>
                        
                     <div class="panel-body p-0">
                        <div class="tab-content">
                            <input name="requestfor" value="<?php echo $requestfor; ?>" id="requestfor" type ="hidden">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                           <div class="form-row">
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="org_name" id="org_name" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">Select Organisation</option>
                                                        <?php $fetchemp = mysqli_query($con, "SELECT id, organisation FROM `prj_organisation` WHERE status = '1'");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                             </div>
                                             
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                   <!-- <label for="pname">Assigned To</label> -->
                                                    <select name="prj_project" class="form-control select2" id="prj_project" onChange="load_data('', 0)">
                                                      <option value="">Select Project</option>
                                                       <?php $fetchpro = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE status = '1'");
                                                        while ($fetchprjproject = mysqli_fetch_object($fetchpro)) { ?>
                                                            <option value="<?php echo $fetchprjproject->id; ?>"><?php echo $fetchprjproject->pname; ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                   <select name="sub_project" id="sub_project" class="form-control select2" onChange="load_data('', 0)">
                                                      <option value="">Sub Project name</option>
                                                        <?php $fetchsubpro = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE status = '1'");
                                                        while ($fetchprjsubproject = mysqli_fetch_object($fetchsubpro)) { ?>
                                                            <option value="<?php echo $fetchprjsubproject->id; ?>"><?php echo $fetchprjsubproject->spname; ?></option>
                                                        <?php } ?>
                                                   </select>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                   <select name="req_num" id="req_num" class="form-control select2" onChange="load_data('', 0)">
                                                      <option value="">Request Number</option>
                                                        <?php 
                                                           if($requestfor == 'Rent'){
                                                              $fetchsubpro = mysqli_query($con, "SELECT r.id, r.rnt_rqst_num AS pr_num FROM `fin_all_pay_request` f LEFT JOIN fin_payment_request_rent_details r ON f.pay_request_id = r.payreq_id WHERE f.payreq_status = '1' AND f.request_for = '$requestfor' AND r.rnt_bank_payment_sts = '".$bankPaymentStatus."' AND r.payment_status = '0' AND f.payreq_dt >= '2025-01-01'");
                                                            }else if($requestfor == 'Operator'){
                                                              $fetchsubpro = mysqli_query($con, "SELECT op.id, op.rqstno AS pr_num FROM `fin_all_pay_request` f LEFT JOIN prj_optr_payrqst op ON f.pay_request_id = op.pay_request_id WHERE f.payreq_status = '1' AND f.request_for = '$requestfor' AND op.opr_bank_payment_sts = '".$bankPaymentStatus."' AND f.payreq_dt >= '2025-01-01'");
                                                            }else if($requestfor == 'Expense'){
                                                              $fetchsubpro = mysqli_query($con, "SELECT exp.req_no AS pr_num FROM `exp_payment_request` exp WHERE exp.is_approve_show = '1' AND exp.bank_payment_sts = '".$bankPaymentStatus."' AND exp.req_time >= '2025-01-01'");
                                                            }else{
                                                                $fetchsubpro = mysqli_query($con, "SELECT id, pr_num FROM `fin_all_pay_request` WHERE payreq_status = '1' AND request_for = '$requestfor' AND bank_payment_sts = '".$bankPaymentStatus."' AND payment_status = '0' AND payreq_dt >= '2025-01-01'"); 
                                                            }
                                                        while ($fetchprjsubproject = mysqli_fetch_object($fetchsubpro)) { ?>
                                                            <option value="<?php echo $fetchprjsubproject->pr_num; ?>"><?php echo $fetchprjsubproject->pr_num; ?></option>
                                                        <?php } ?>
                                                   </select>
                                                </div>
                                             </div>
                                             <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                   <select name="req_amt" id="req_amt" class="form-control select2" onChange="load_data('', 0)">
                                                      <option value="">Request Amount</option>
                                                        <?php 
                                                         if($requestfor == 'Rent'){
                                                             $amtqry = mysqli_query($con, "SELECT DISTINCT rnt.rate AS payreq_amt FROM fin_all_pay_request fall LEFT JOIN `fin_payment_request_rent_details` rnt ON fall.pay_request_id = rnt.payreq_id WHERE fall.payreq_status = '1' AND rnt.rnt_bank_payment_sts = '".$bankPaymentStatus."' AND rnt.payment_status = '0' AND fall.payreq_dt >= '2025-01-01'");
                                                         }else if($requestfor == 'Operator'){
                                                             $amtqry = mysqli_query($con, "SELECT DISTINCT op.totalamnt AS payreq_amt FROM fin_all_pay_request fall LEFT JOIN `prj_optr_payrqst` op ON fall.pay_request_id = op.pay_request_id WHERE  fall.payreq_status = '1' AND op.opr_bank_payment_sts = '".$bankPaymentStatus."' AND fall.payreq_dt >= '2025-01-01'");
                                                         }else if($requestfor == 'Expense'){
                                                             $amtqry = mysqli_query($con, "SELECT exp.total_amount AS payreq_amt FROM `exp_payment_request` exp WHERE exp.is_approve_show = '1' AND exp.bank_payment_sts = '".$bankPaymentStatus."' AND exp.req_time >= '2025-01-01'");
                                                         }else{
                                                            $amtqry = mysqli_query($con, "SELECT payreq_amt FROM `fin_all_pay_request` WHERE payreq_status = '1' AND request_for = '$requestfor' AND payreq_status = '1' AND bank_payment_sts = '".$bankPaymentStatus."' AND payment_status = '0' AND payreq_dt >= '2025-01-01'");
                                                         }
                                                        while ($ftcamtqry = mysqli_fetch_object($amtqry)) { ?>
                                                            <option value="<?php echo $ftcamtqry->payreq_amt; ?>"><?php echo $ftcamtqry->payreq_amt; ?></option>
                                                        <?php } ?>
                                                   </select>
                                                </div>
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
                                                        <!-- <a href="./finance/bank_payment/manual_pending.php?requestfor=Supplier" class="btn" onClick="history.go(0);">Refresh</a> -->
                                                        <a href="manual_pending.php?requestfor=<?php echo $requestfor; ?>" class="btn btn-bitbucket mr-2 pull-left" onclick="window.location.reload();">
                                                        <i class="fa-duotone fa-arrows-rotate"></i>
                                                        </a>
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
                                                <th class="sorting">SN</th>
                                                <th class="text-center sorting">Organization  Name</th>
                                                <th class="text-center sorting">Request Number</th>
                                                <th class="text-center sorting">Request To/For</th>
                                                <th class="text-center sorting">Request BY</th>
                                                <th class="text-center sorting">Request Date</th>
                                                <th class="text-center sorting">Request Amount</th>
                                                <th class="text-center sorting">Project Name</th>
                                                <th class="text-center sorting">Sub Project Name</th>
                                                <th class="text-center sorting">OPERATIONS</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if($requestfor == 'Rent'){
                                                $baseQuery = "SELECT z.id AS zid, rnt.id AS rnt_id, rnt.p_id, rnt.sp_id,z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, rnt.rnt_rqst_num AS rnt_rqst_num, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, rnt.rate AS payreq_amt, rnt.client, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, rnt.rnt_bank_payment_sts, z.bank_payment_sts FROM fin_all_pay_request z LEFT JOIN `fin_payment_request_rent_details` rnt ON rnt.payreq_id = z.pay_request_id WHERE z.payreq_status = '1' AND z.request_for = '$requestfor' AND z.payreq_dt >= '2025-01-01'";
                                            }else if($requestfor == 'Operator'){
                                                $baseQuery = "SELECT op.id AS op_id,op.rqstno, z.pr_num,op.totalamnt As payreq_amt,z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum,z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts FROM fin_all_pay_request z LEFT JOIN prj_optr_payrqst op ON z.pay_request_id = op.pay_request_id WHERE z.payreq_status = '1' AND z.request_for = '$requestfor' AND z.payreq_dt >= '2025-01-01'";
                                            }else if($requestfor == 'Expense'){
                                                $baseQuery = "SELECT exp.id AS exp_id, exp.prj_org_id AS organisation_id, exp.req_no, exp.req_for AS party_name, exp.req_by AS payreq_by_id, exp.req_time AS payreq_dt, exp.total_amount AS payreq_amt, exp.project_id,exp.sub_project_id FROM exp_payment_request exp WHERE exp.is_approve_show = '1' AND exp.req_time >= '2025-01-01'";
                                            }else{
                                                $baseQuery = "SELECT z.id AS zid, z.pay_request_id, z.organisation_id, z.payreq_by_id, z.is_multiple_prnum, z.pr_num, z.payreq_dt, z.request_for, z.rqst_for_form_id, z.party_name, z.order_num, z.sub_prj, z.bms, z.payreq_amt, z.amt_range_id, z.amt_type, z.payreq_status, z.payment_status, z.bank_payment_sts FROM fin_all_pay_request z WHERE z.payreq_status = '1' AND z.request_for = '$requestfor' AND z.payreq_dt >= '2025-01-01'";
                                            }
                                            if($sessionid == $frstappvid || $sessionid == $repay_apprvid){
                                                // Pending Payments Query for first and repay approval
                                                if($requestfor == 'Rent'){
                                                    $result1 = $baseQuery . "AND rnt.rnt_bank_payment_sts = '0' AND rnt.payment_status = '0'  AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = rnt.rnt_rqst_num)"; 
                                                }else if($requestfor == 'Operator'){
                                                    $result1 = $baseQuery . "AND op.opr_bank_payment_sts = '0' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = op.rqstno)"; 
                                                }else if($requestfor == 'Expense'){
                                                    $result1 = $baseQuery . "AND exp.bank_payment_sts = '0' AND exp.payment_status = '0' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = exp.req_no)"; 
                                                }else{
                                                    $result1 = $baseQuery . "AND z.bank_payment_sts = '0' AND z.payment_status = '0'  AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = z.pr_num)";
                                                }
                                            }elseif($sessionid == $secondappvid){
                                                // Pending Payments Query for second approval
                                                if($requestfor == 'Rent'){
                                                    $result1 = $baseQuery . "AND rnt.rnt_bank_payment_sts = '2' AND rnt.payment_status = '0' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = rnt.rnt_rqst_num)";
                                                }else if($requestfor == 'Operator'){
                                                    $result1 = $baseQuery . "AND op.opr_bank_payment_sts = '2' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = op.rqstno)"; 
                                                }else if($requestfor == 'Expense'){
                                                    $result1 = $baseQuery . "AND exp.bank_payment_sts = '2' AND exp.payment_status = '0' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = exp.req_no)"; 
                                                }else{
                                                    $result1 = $baseQuery . "AND z.bank_payment_sts = '2' AND z.payment_status = '0' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = z.pr_num)";
                                                }
                                            }elseif($sessionid == $thirdappvid){
                                                // Pending Payments Query for third approval
                                                if($requestfor == 'Rent'){
                                                   $result1 = $baseQuery . "AND rnt.rnt_bank_payment_sts = '3' AND rnt.payment_status = '0' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = rnt.rnt_rqst_num)";
                                                }else if($requestfor == 'Operator'){
                                                    $result1 = $baseQuery . "AND op.opr_bank_payment_sts = '3' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = op.rqstno)"; 
                                                }else if($requestfor == 'Expense'){
                                                    $result1 = $baseQuery . "AND exp.bank_payment_sts = '3' AND exp.payment_status = '0' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = exp.req_no)"; 
                                                }else{
                                                    $result1 = $baseQuery . "AND z.bank_payment_sts = '3' AND z.payment_status = '0' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry p WHERE p.preqnum = z.pr_num)";
                                                }
                                            }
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
        load_data(); 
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
        var pgNm = "Manualpendinglist";
        if(start!=""){
            var start= "<?php echo $_SESSION['pgNum'];?>"; }
            var query = "<?php echo $result1;?>";
            var requestfor = $('#requestfor').val();  
            var org_name = $('#org_name').val(); 
            var prj_project = $('#prj_project').val();  
            var sub_project = $('#sub_project').val();
            var req_num = $('#req_num').val();
            var req_amt = $('#req_amt').val();
            //var party_name = $('#party_name').val();
            if( org_name!=''){
                if (requestfor === 'Expense') {
                   query += " AND exp.prj_org_id = '"+org_name+"'";
                }else{
                   query += " AND  z.organisation_id = '"+org_name+"'";
                }
            }
            if (prj_project != '') {
                if (requestfor === 'Expense') {
                   query += " AND exp.project_id = '"+prj_project+"'";
                }else if (requestfor === 'Rent') {
                    query += " AND rnt.p_id = '"+prj_project+"'";
                }else{
                    query += " AND EXISTS (SELECT 1 FROM ";
                    if (requestfor === 'Supplier') {
                        query += "fin_payment_request_supplier s WHERE z.pay_request_id = s.payreq_id AND s.prjctnm = '" + prj_project + "'";
                    } else if (requestfor === 'Vendor') {
                        query += "fin_payment_request_vendor v WHERE z.pay_request_id = v.payreq_id AND v.prjnm = '" + prj_project + "'";
                    }else if (requestfor === 'Transporter') {
                        query += "fin_payment_request_transporter t WHERE z.pay_request_id = t.payreq_id AND t.prjid = '" + prj_project + "'";
                    }else if (requestfor === 'Operator') {
                        query += "prj_optr_payrqst o WHERE z.pay_request_id = o.pay_request_id AND o.projectid = '" + prj_project + "'";
                    }else if (requestfor === 'Others') {
                        query += "fin_payment_request_others fo WHERE z.pay_request_id = fo.payreq_id AND fo.prjid = '" + prj_project + "'";
                    }
                    query += ")";
                }
            }
            if (sub_project != '') {
                if (requestfor === 'Expense') {
                   query += " AND exp.sub_project_id = '"+sub_project+"'";
                }else if (requestfor === 'Rent') {
                    query += " AND rnt.sp_id = '"+sub_project+"'";
                }else{
                   query += " AND z.sub_prj = '" + sub_project + "' ";
                }
            }
            if (req_num!= '') {
                if (requestfor === 'Rent') {
                    query += " AND rnt.rnt_rqst_num like '" + req_num + "' ";
                }else if (requestfor === 'Operator') {
                    query += " AND op.rqstno like '" + req_num + "' ";
                }else if (requestfor === 'Expense') {
                   query += " AND exp.req_no = '"+ req_num +"'";
                }else{
                    query += " AND z.pr_num like '" + req_num + "' ";
                }
                
            }
            if (req_amt != '') {
                if (requestfor === 'Rent') {
                    query += " AND rnt.rate ='" + req_amt + "' ";
                }else if(requestfor === 'Operator') {
                  query += " AND op.totalamnt ='" + req_amt + "' ";
                }else if (requestfor === 'Expense') {
                   query += " AND exp.total_amount = '"+ req_amt +"'";
                }else{
                  query += " AND z.payreq_amt ='" + req_amt + "' ";
                }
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
                if(requestfor === 'Expense') {
                  sortby = " ORDER BY exp.id ASC";
                }else{
                   sortby = " ORDER BY z.id ASC";
                }  
            }
        query += sortby;
        console.log(query);
        $.ajax({
            url:"get_manual_pendinglist.php",
            method:"POST",                   
            data:{query:query,page:current,limit:limit,pageName:pgNm,start:start,requestfor:requestfor},                    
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

    function downloadexcel_all() {
        var pgNm = "Manualpendinglist";
        var query = "<?php echo $result1;?>";
        var requestfor = $('#requestfor').val();  
        var org_name = $('#org_name').val(); 
        var prj_project = $('#prj_project').val();  
        var sub_project = $('#sub_project').val();
        var req_num = $('#req_num').val();
        var req_amt = $('#req_amt').val();
        //var party_name = $('#party_name').val();
        if( org_name!=''){
            if (requestfor === 'Expense') {
                query += " AND exp.prj_org_id = '"+org_name+"'";
            }else{
                query += " AND  z.organisation_id = '"+org_name+"'";
            }
        }
        if (prj_project != '') {
            if (requestfor === 'Expense') {
                query += " AND exp.project_id = '"+prj_project+"'";
            }else if (requestfor === 'Rent') {
                query += " AND rnt.p_id = '"+prj_project+"'";
            }else{
                query += " AND EXISTS (SELECT 1 FROM ";
                if (requestfor === 'Supplier') {
                    query += "fin_payment_request_supplier s WHERE z.pay_request_id = s.payreq_id AND s.prjctnm = '" + prj_project + "'";
                } else if (requestfor === 'Vendor') {
                    query += "fin_payment_request_vendor v WHERE z.pay_request_id = v.payreq_id AND v.prjnm = '" + prj_project + "'";
                }else if (requestfor === 'Transporter') {
                    query += "fin_payment_request_transporter t WHERE z.pay_request_id = t.payreq_id AND t.prjid = '" + prj_project + "'";
                }else if (requestfor === 'Operator') {
                    query += "prj_optr_payrqst o WHERE z.pay_request_id = o.pay_request_id AND o.projectid = '" + prj_project + "'";
                }else if (requestfor === 'Others') {
                    query += "fin_payment_request_others fo WHERE z.pay_request_id = fo.payreq_id AND fo.prjid = '" + prj_project + "'";
                }
                query += ")";
            }
        }
        if (sub_project != '') {
            if (requestfor === 'Expense') {
                query += " AND exp.sub_project_id = '"+sub_project+"'";
            }else if (requestfor === 'Rent') {
                query += " AND rnt.sp_id = '"+sub_project+"'";
            }else{
                query += " AND z.sub_prj = '" + sub_project + "' ";
            }
        }
        if (req_num!= '') {
            if (requestfor === 'Rent') {
                query += " AND rnt.rnt_rqst_num like '" + req_num + "' ";
            }else if (requestfor === 'Operator') {
                query += " AND op.rqstno like '" + req_num + "' ";
            }else if (requestfor === 'Expense') {
                query += " AND exp.req_no = '"+ req_num +"'";
            }else{
                query += " AND z.pr_num like '" + req_num + "' ";
            }
        }
        if (req_amt != '') {
            if (requestfor === 'Rent') {
                query += " AND rnt.rate ='" + req_amt + "' ";
            }else if(requestfor === 'Operator') {
                query += " AND op.totalamnt ='" + req_amt + "' ";
            }else if (requestfor === 'Expense') {
                query += " AND exp.total_amount = '"+ req_amt +"'";
            }else{
                query += " AND z.payreq_amt ='" + req_amt + "' ";
            }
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
            if(requestfor === 'Expense') {
                sortby = " ORDER BY exp.id ASC";
            }else{
                sortby = " ORDER BY z.id ASC";
            } 
        }
        query += sortby;
        $.ajax({
            url: "manual_pending_download.php",
            method: "POST",
            data:{query:query,pageName:pgNm,requestfor:requestfor}, 
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'manual_pending.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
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
    
      
</script>