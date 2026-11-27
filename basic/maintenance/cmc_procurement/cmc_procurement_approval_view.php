<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');  // Workflow Notification 
include_once('../../approvalmatrixfunction.php'); /// dynamic approve_status
require_once('../../new_header.php'); //-  for header
?>
<title>CMC Procurement Approval View : Suryam Group</title>
<?php
$id = $_GET['id'];
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

$menulink_url = 'maintenance/cmc_procurement/cmc_pr_approval.php';
$menuid = getMenuById($con, $menulink_url); // provide menu id
$sessionid = $_SESSION['ERP_SESS_ID'];

$test = "SELECT DISTINCT 
            x.*,x.id as main_id,
            a.*,
            p.*, 
            p.pname, 
            sp.spname,
            o.organisation,
            m.fullname AS empflnm,
            ms.fullname AS contact_person
        FROM 
             `main_pr_req` x 
        LEFT JOIN  
            `main_approval_accept` a ON a.`rel_id` = x.`id`
        LEFT JOIN 
            `prj_project` p ON x.`project_id` = p.`id`
        LEFT JOIN 
            `prj_subproject` sp ON x.`subprj_id` = sp.`id`
        LEFT JOIN 
            `prj_organisation` o ON x.`org` = o.`id`
        LEFT JOIN 
            `mstr_emp` m ON x.`placed_by` = m.`id`
        LEFT JOIN 
            mstr_emp ms ON x.contact_person = ms.id
        
        WHERE  x.`status` = '1' AND x.id = $id ";



$result = mysqli_query($con, $test);
while ($fetchp = mysqli_fetch_object($result)) {
    $main_id = $fetchp->main_id;
    $created_on = date('d-m-Y H:i:s A', strtotime($fetchp->present_date));
    $cmcpr_no = $fetchp->cmcpr_no;
    $org_name = $fetchp->organisation;
    $org_id = $fetchp->org;
    $project_name = $fetchp->project_id;
    $subproject_name = $fetchp->subprj_id;
    $prj_nm = $fetchp->pname;
    $subprj_nm = $fetchp->spname;
    $created_by = $fetchp->placed_by;
    $approve_by = $fetchp->approve_by;
    $created_byName = $fetchp->empflnm;
    $shipping = $fetchp->shipping;
    $contact_person = $fetchp->contact_person;
    $contact_no = $fetchp->contact_no;
    $message = $fetchp->message;
    $message_all = $fetchp->dtlmsg;
    $approve_status = $fetchp->approved_status;
    $stage_no = $fetchp->apprv_stage;
    $deptid = getdeptid($con, $created_by); //- dipartment id

}

?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                <h4 class="alert-success p-3 text-center">CMC Procurement Details
                    <span class="pull-right">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1,<?= $id ?>);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2,<?= $id ?>)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-solid fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <fieldset>
                    <legend style="color: #5bc0de; ">
                        <h5><b>Procurement Request Details:</b></h5>
                    </legend>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>CMC Request Date :</strong></label>
                                <?php echo $created_on; ?>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>CMC Procrument No. :</strong></label>
                                <?php echo $cmcpr_no; ?>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>Organisation :</strong> </label>
                                <?php echo $org_name; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>Project :</strong></label>
                                <?php echo $prj_nm; ?>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>Sub Project :</strong></label>
                                <?php echo $subprj_nm; ?>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>Created By :</strong></label>
                                <?php echo $created_byName; ?>

                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>CMC Shipping Addressy :</strong></label>
                                <?php echo $shipping; ?>

                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>CMC Contact Person :</strong></label>
                                <?php echo $contact_person; ?>

                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>CMC Contact Number :</strong></label>
                                <?php echo $contact_no; ?>

                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="serial"><strong>CMC Request Message :</strong></label>
                                <?php echo $message; ?>
                            </div>
                        </div>
                    </div>
                </fieldset>
            </div>
        </div>
       <?php
            function numToWordsRec($number) {
                $words = array(
                    0 => 'Zero', 1 => 'One', 2 => 'Two',
                    3 => 'Three', 4 => 'Four', 5 => 'Five',
                    6 => 'Six', 7 => 'Seven', 8 => 'Eight',
                    9 => 'Nine', 10 => 'Ten', 11 => 'Eleven',
                    12 => 'Twelve', 13 => 'Thirteen', 
                    14 => 'Fourteen', 15 => 'Fifteen',
                    16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
                    19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
                    40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
                    70 => 'Seventy', 80 => 'Eighty',
                    90 => 'Ninety'
                );

                if ($number < 20) {
                    return $words[$number];
                }

                if ($number < 100) {
                    return $words[10 * floor($number / 10)] .
                        ($number % 10 > 0 ? ' ' . $words[$number % 10] : '');
                }

                if ($number < 1000) {
                    return $words[floor($number / 100)] . ' Hundred' 
                        . ($number % 100 > 0 ? ' ' . numToWordsRec($number % 100) : '');
                }

                if ($number < 100000) { // Less than 1 lakh
                    return numToWordsRec(floor($number / 1000)) .
                        ' Thousand' . ($number % 1000 > 0 ? ' ' . numToWordsRec($number % 1000) : '');
                }

                if ($number < 10000000) { // Less than 1 crore
                    return numToWordsRec(floor($number / 100000)) .
                        ' Lakh' . ($number % 100000 > 0 ? ' ' . numToWordsRec($number % 100000) : '');
                }

                return numToWordsRec(floor($number / 10000000)) .
                    ' Crore' . ($number % 10000000 > 0 ? ' ' . numToWordsRec($number % 10000000) : '');
            }

            function amountInWordsINR($amount) {
                $amount_parts = explode('.', number_format($amount, 2, '.', ''));
                $rupees = (int)$amount_parts[0];
                $paisa = (int)$amount_parts[1];

                $rupees_part = numToWordsRec($rupees) . ' Rupees';
                $paisa_part = '';

                if ($paisa > 0) {
                    $paisa_part = ' and ' . numToWordsRec($paisa) . ' Paisa';
                }

                return $rupees_part . $paisa_part;
            }
        ?>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <fieldset>
                    <legend>
                        <h5><b style="color: #5bc0de;">Material Details:</b></h5>
                    </legend>

                    <div class="border-bottom col-lg-12">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Slno</th>
                                    <th>Material</th>
                                    <th>Description</th>
                                    <th>UOM</th>
                                    <th>HSN</th>
                                    <th>QTY</th>
                                    <th>Project Wise Stock</th>
                                    <th>Org Wise Stock</th>
                                    <th>Rate (₹)</th>
                                    <th>Amount (₹)</th>
                                    <th>LPP Rate</th>
                                    <th>LPP Amount</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query1 = mysqli_query($con, "SELECT * FROM `main_pr_req_detail` WHERE `rel_id` = '$id'");
                                $i = 1;
                                $sum = 0;
                                $ttl_amt = 0;
                                $sum_total_amount = 0;
                                $sum_lpp_amount = 0;
                                while ($ftch_req = mysqli_fetch_object($query1)) {
                                    $total_amount = $ftch_req->total_amount;
                                     $sum_total_amount += $total_amount;
                                ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td>
                                            <?php
                                            if (mysqli_num_rows($query1) > 0) {
                                                $material = mysqli_query($con, "SELECT * FROM `prj_material` WHERE `id` = '$ftch_req->material'AND status='1'");
                                                $fetch_mat = mysqli_fetch_object($material);
                                                echo $fetch_mat->material_name;
                                            }
                                            ?>

                                        </td>
                                        <td><?php if (mysqli_num_rows($query1) > 0) {
                                                echo $ftch_req->description;
                                            } ?></td>
                                        <td><?php if (mysqli_num_rows($query1) > 0) {
                                                echo $ftch_req->uom;
                                            } ?></td>
                                        <td><?php if (mysqli_num_rows($query1) > 0) {
                                                echo $ftch_req->hsn;
                                            } ?></td>
                                        <td><?php if (mysqli_num_rows($query1) > 0) {
                                                echo $qty = $ftch_req->qty;
                                            } ?></td>
                                            <td><?php echo $prj_stock=$ftch_req->prj_stock;?></td>
                                            <td><?php echo $org_stock=$ftch_req->org_stock;?></td>
                                            <td><?php echo $rate=$ftch_req->amount;?></td>
                                            <td><?php echo $total_amount=$ftch_req->total_amount;?></td>
                                        <td>
                                            <?php
                                            $mtrl_fetch = mysqli_query($con, "SELECT MAX(L.created_on)as yy FROM ( SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$ftch_req->material' UNION SELECT s.`created_on` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$ftch_req->material' ) as L  ORDER BY L.created_on DESC ");
                                            if ($rw = mysqli_num_rows($mtrl_fetch) > 0) {
                                                $fetchp2 = mysqli_fetch_object($mtrl_fetch);
                                                $rate_ft = mysqli_query($con, "SELECT a.`rate` FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.`created_on`='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$ftch_req->material' UNION SELECT t.`rate` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` and s.`created_on`='$fetchp2->yy' AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$ftch_req->material'");
                                                if ($rww = mysqli_num_rows($rate_ft) > 0) {
                                                    $rt = mysqli_fetch_object($rate_ft);
                                                    echo $rat = $rt->rate;
                                                    $sum = $sum + $rt->rate;
                                                } else {
                                                    $rat = 0;
                                                    echo "NA";
                                                }
                                            }
                                            ?>

                                        </td>
                                        <td>
                                            <?php echo $amt = $qty * $rat;
                                            $sum_lpp_amount += $amt;
                                            $ttl_amt = $ttl_amt + ($qty * $rat)

                                            ?>
                                        </td>
                                    </tr>
                                <?php
                                    $i++;
                                }
                                ?>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                        <b>Total LPP Amount:</b> <?= "Rs. " . number_format($sum_lpp_amount, 2); ?>
                                    </td>
                                    <td>
                                        <b>Total Amount:</b> <?= "Rs. " . number_format($sum_total_amount, 2); ?><br>
                                        <b>In Words:</b> <?= amountInWordsINR($sum_total_amount); ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </fieldset>
            </div>
        </div>
        <!--action history start--->
        <!-- Approval Section start  -->
        <?php
        //- status with
        $histrytable = "main_approval_accept"; //- history table 
        $history_fornid = "rel_id";
        $maintbl_id = $_GET['id']; // - main table id
        $histry_apvlid = "approve_by"; //= history table approve_status by id
        $histry_act_status = 'status'; //= history table where approve_status status store
        $histry_remrk = "remark"; //history table 
        $stagenocol = "apvl_stage"; //- history table stage no
        $request_amount = $fetchp->grand_total;
        $group_id_nm = "group_id";
        $where = "$history_fornid = '$maintbl_id' ORDER BY id DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $histrytable, $where);

        // $approver_dtls  = checkbutton($con, $menuid, $stage_no, $approve_status, $gid, $gid, $deptid, $gid, $histrytable = '', $history_fornid = '', $maintbl_id, $histry_apvlid = '', $histry_act_status = '', $created_by);
        if ($approve_status == 4) {
            $query = "SELECT approve_by FROM main_approval_accept WHERE rel_id='$id' ORDER BY id DESC LIMIT 1";
            $asql = mysqli_query($con, $query);
            $fetchs = mysqli_fetch_object($asql);
            $approver = array($fetchs->approve_by);
        } else {
            // $approver_dtls  = checkbutton($con, $menuid, $stage_no, $approve_status, $project_name, $subproject_name, $deptid, $request_amount, $histrytable, $history_fornid, $maintbl_id, $histry_apvlid, $histry_act_status, $created_by, $stagenocol, $org_id);
            $approver_dtls  = checkbutton($con, $menuid, $stage_no, $approve_status, $project_name, $subproject_name, $deptid, $request_amount, $histrytable, $history_fornid, $maintbl_id, $histry_apvlid, $histry_act_status, $created_by, $stagenocol, $org_id, $group_id_nm, $group_id);
            $approver = explode(',', $approver_dtls);
        }

        //print_r($approver);
        $cntapprvrs = count($approver);

        if ($approve_status == 1) {
            $appr_code = "post";
        } else {
            $appr_code = "during";
        }

        $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");

        $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
        ?>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
                <div class="panel panel-default">
                    <?php if (in_array($sessionid, $approver) && ($approve_status == 0 || $approve_status == 2 || $approve_status == 4)) { ?>
                        <div class="panel-heading clearfix p-1 bg-dark">
                            <div class="pull-left">
                                <div class="nav nav-pills">
                                    <?php
                                    while ($fetch = mysqli_fetch_array($qry)) {
                                        if ($approve_status != 4 && $fetch['name'] != "Release") {

                                    ?>
                                            <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                data-toggle="tab" aria-expanded="false"
                                                style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                        <?php } else if ($fetch['name'] == "Release" && $approve_status == 4) { ?>
                                            <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                                data-toggle="tab" aria-expanded="false"
                                                style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                    <?php
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="panel-body p-1">
                            <div class="tab-content p-0">
                                <?php
                                $qry2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");
                                while ($fetch1 = mysqli_fetch_array($qry2)) {

                                ?>
                                    <div class="tab-pane fade <?php if ($act_rels != '') {
                                                                    echo $act_rels;
                                                                } else {
                                                                    $act_rels == '';
                                                                } ?>"
                                        id="tab_<?php echo $fetch1['name']; ?>">
                                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                            id="submit<?php echo $fetch1['name']; ?>Form">
                                            <div class="row">
                                                <?php if ($fetch1['name'] == "Hold") { ?>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <div class="form-group">
                                                            <label>Hold Days</label>
                                                            <input type="number" class="form-control" name="hold_days"
                                                                id="hold_days">
                                                            <div class="error-message" id="hold_days_error"
                                                                style="color: red; display: none;">Please enter a valid number
                                                                of days.</div>
                                                        </div>
                                                    </div>
                                                <?php }
                                                if ($fetch['name'] != "Release") {

                                                    $act_rels = "";
                                                }
                                                ?>
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <label for="cancel_rf">
                                                                <h5 class="fw-bolder m-0"><?php echo $fetch1['name']; ?>
                                                                    Reason</h5>
                                                            </label>

                                                            <textarea class="form-control"
                                                                name="<?php echo $fetch1['name']; ?>"
                                                                id="<?php echo $fetch1['name']; ?>" rows="3"
                                                                style="resize: none;" required=""
                                                                placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>
                                                            <div class="error-message"
                                                                id="<?php echo $fetch1['name']; ?>_error"
                                                                style="color: red; display: none;">Please enter a message.
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" value="<?php echo $_GET['id']; ?>" name="main_id"
                                                        id="main_id">
                                                    <input type="hidden" name="menuid" value="<?= $menuid; ?>"
                                                        id="menuid">
                                                    <input type="hidden" name="apval_status" value="<?= $approve_status; ?>"
                                                        id="apval_status">
                                                    <input type="hidden" name="creator" value="<?= $created_by; ?>"
                                                        id="creator">
                                                    <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">

                                                    <input type="hidden" name="prj_name" value="<?= $prj_nm; ?>" id="prj_name">

                                                    <input type="hidden" name="subprj_name" value="<?= $subprj_nm; ?>" id="subprj_name">
                                                    <input type="hidden" name="org" value="<?= $org_name; ?>" id="org">
                                                    <?php while ($fetch_button = mysqli_fetch_array($tab_query)) {
                                                        $button_active = $fetch_button['name'];
                                                    } ?>
                                                    <input type="hidden" name="dynamic_button"
                                                        value="<?= $button_active; ?>" id="dynamic_button">
                                                    <button type="button" name="<?php echo $fetch1['name']; ?>_Submit"
                                                        id="<?php echo $fetch1['name']; ?>_Submit" value="Submit"
                                                        class="btn btn-success mr-2 mt-4"
                                                        onclick="tab_submit('<?php echo $fetch1['name']; ?>')">Submit
                                                    </button>

                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                <?php
                                }
                                ?>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
        <!-- Approval Section end  -->
        <!--action history start--->
        <?php
        $resultapp = mysqli_query($con, "SELECT DISTINCT 
          
            a.*, m.fullname AS empflnm
            
        FROM 
            `main_approval_accept` a 
        LEFT JOIN 
            `mstr_emp` m ON a.`approve_by` = m.`id`
        WHERE  a.rel_id = $id ORDER BY a.id DESC");

        if ($resultapp->num_rows > 0) {

        ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:-</h5>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body scrollable-msg">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr class="bg-success" id="disp1">
                                            <th style="width: 73px;">Sl.NO</th>
                                            <th>Status</th>
                                            <th>Approved By</th>
                                            <th>IP Address</th>
                                            <th>Approved Date</th>
                                            <th>Message</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php

                                        $a = 0;
                                        while ($ftchappv = $resultapp->fetch_object()) {
                                            $a++;
                                            $emp_name =  $ftchappv->empflnm;
                                            $stats = $ftchappv->status;
                                            $remark = $ftchappv->remark;
                                            $ip_address = $ftchappv->ip_address;
                                            $message_all = $ftchappv->dtlmsg;

                                            if ($remark != '') {
                                                $remark_stat = $remark;
                                            } else {
                                                //0- Raised , 2- Approved , 3- Recheck, 1 - Passed, 4-Rejected
                                                if ($ftchappv->status == '0') {
                                                    $remark_stat = "<b style='color:orange;'>Raised</b>";
                                                }
                                                if ($ftchappv->status == '2') {
                                                    $remark_stat = "<b style='color:green;'>Approved</b>";
                                                }
                                                if ($ftchappv->status == '3') {
                                                    $remark_stat = "<b style='color:red;'>Rejected</b>";
                                                }
                                                if ($ftchappv->status == '1') {
                                                    $remark_stat = "<b style='color:blue;'>Passed</b>";
                                                }
                                                if ($ftchappv->status == '4') {
                                                    $remark_stat = "<b style='color:red;'>Rejected</b>";
                                                }
                                            }
                                        ?>
                                            <tr>
                                                <td><?php echo $a; ?></td>
                                                <td><b><i><?php echo $remark_stat; ?></i></b></td>
                                                <td><?php echo $emp_name; ?></td>
                                                <td><?php echo $ip_address; ?></td>
                                                <td><?php echo date('d-m-Y H:i:s A', strtotime($ftchappv->approve_dt)); ?></td>
                                                <td><?php echo $message_all; ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
        <!--action history end --->
        <script>
            function tab_submit(tab_name) {
                var msg = $('#' + tab_name).val();
                var errorDiv = $('#' + tab_name + '_error');
                var rejform = $('#submit' + tab_name + 'Form');

                if (tab_name == "Hold") {
                    var holdDays = $('#hold_days').val();

                    if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <=
                        0) {
                        $('#hold_days').css("border", "2px solid #ec1313");
                        $('#hold_days').focus();
                        $('#hold_days_error').text(
                            "Please enter a valid number of days.").show();
                        return false;
                    }
                }

                if (msg == '') {
                    $('#' + tab_name).css("border",
                        "2px solid #ec1313");
                    $('#' + tab_name).focus();
                    errorDiv.text("Please enter a message.").show();
                    return false;
                }

                $.ajax({
                    url: "cmcpr_approval_view_ajax.php",
                    data: rejform.serialize() +
                        "&action=" + tab_name,
                    type: 'POST',
                    beforeSend: function() {
                        $('#loading').html(
                            '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                        );
                    },
                    success: function(data) {
                        // return false;
                        if (data == 1) {
                            swal({
                                title: 'CMC Procurement ' + tab_name,
                                text: 'Successfully ' + tab_name + '!',
                                type: 'success',
                                confirmButtonColor: '#5bc0de'
                            }, function() {
                                //window.history.back();
                                <?php
                                if (isset($_GET['types']) && $_GET['types'] == 'pending') {
                                    echo 'window.location.href="../../../approvals/pendingapprovals.php"';
                                } else {
                                    echo 'window.location.href="cmc_pr_approval.php";';
                                }
                                ?>
                            });
                        } else {
                            setTimeout(function() {
                                swal({
                                    icon: "error",
                                    title: "Oops...",
                                    text: "Something went wrong!",
                                }, function() {
                                    location.reload(); // this is your location reload.
                                });
                            }, 1000);

                        }
                    }
                });


            }
        </script>
        <!--action history end --->
        <!-- /#page-wrapper -->
        <?php require_once('../../new_footer.php'); ?>
        <script>
            function download_excelpdf(option) {

                if (option == 1) {
                    var cmcid = "<?= $id; ?>";
                    window.location.replace("cmcpr_approval_view_pdf.php?cmcid=" + cmcid);
                }
                if (option == 2) {
                    var cmcid = "<?= $id; ?>";
                    window.location.replace("cmcpr_approval_view_excel.php?cmcid=" + cmcid);
                }

            }
        </script>