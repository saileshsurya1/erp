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
            `mstr_emp` ms ON x.`contact_person` = ms.`id`
        
        WHERE  x.`status` = '1' AND x.id = $id ";



$result = mysqli_query($con, $test);
$fetchp = mysqli_fetch_object($result);
// while () {
$main_id = $fetchp->main_id;
$created_on = date('d-m-Y H:i:s A', strtotime($fetchp->present_date));
$cmcpr_no = $fetchp->cmcpr_no;
$org_name = $fetchp->organisation;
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

// }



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
                                <label for="serial"><strong>CMC Shipping Address :</strong></label>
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
                                    $material_name = "NA";
                                    $rat = 0;
                                    $qty = $ftch_req->qty;

                                    // Get material name
                                    $material = mysqli_query($con, "SELECT * FROM `prj_material` WHERE `id` = '$ftch_req->material' AND status='1'");
                                    if ($material && mysqli_num_rows($material) > 0) {
                                        $fetch_mat = mysqli_fetch_object($material);
                                        $material_name = $fetch_mat->material_name;
                                    }

                                    // Get latest rate
                                    $mtrl_fetch = mysqli_query($con, "
                                SELECT MAX(L.created_on) as yy FROM (
                                    SELECT z.created_on
                                    FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z, prj_cs_quotation_material a
                                    WHERE x.rfq_no=y.rfq_no AND y.cs_status='4'
                                        AND z.quote_no=y.quote_no AND z.unique_id=a.unique_id
                                        AND a.matid='$ftch_req->material'
                                    UNION
                                    SELECT s.created_on
                                    FROM pur_rate_request s, pur_rate_request_materials t
                                    WHERE s.unique_id=t.unique_id AND s.no_of_stgs=s.current_no_of_stages
                                        AND s.status='1' AND t.material_id='$ftch_req->material'
                                ) as L
                                ORDER BY L.created_on DESC
                            ");
                                    if ($mtrl_fetch && mysqli_num_rows($mtrl_fetch) > 0) {
                                        $fetchp2 = mysqli_fetch_object($mtrl_fetch);

                                        $rate_ft = mysqli_query($con, "
                                    SELECT a.rate
                                    FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z, prj_cs_quotation_material a
                                    WHERE x.rfq_no=y.rfq_no AND y.cs_status='4'
                                        AND z.created_on='$fetchp2->yy'
                                        AND z.quote_no=y.quote_no AND z.unique_id=a.unique_id
                                        AND a.matid='$ftch_req->material'
                                    UNION
                                    SELECT t.rate
                                    FROM pur_rate_request s, pur_rate_request_materials t
                                    WHERE s.unique_id=t.unique_id AND s.created_on='$fetchp2->yy'
                                        AND s.no_of_stgs=s.current_no_of_stages AND s.status='1'
                                        AND t.material_id='$ftch_req->material'
                                ");

                                        if ($rate_ft && mysqli_num_rows($rate_ft) > 0) {
                                            $rt = mysqli_fetch_object($rate_ft);
                                            $rat = $rt->rate;
                                            $sum += $rat;
                                        }
                                    }

                                    $amt = $qty * $rat;
                                    $sum_lpp_amount += $amt;
                                    $ttl_amt += $amt;
                                ?>
                                    <tr>
                                        <td><?= $i; ?></td>
                                        <td><?= $material_name; ?></td>
                                        <td><?= $ftch_req->description; ?></td>
                                        <td><?= $ftch_req->uom; ?></td>
                                        <td><?= $ftch_req->hsn; ?></td>
                                        <td><?= $qty; ?></td>
                                         <td><?php echo $prj_stock=$ftch_req->prj_stock;?></td>
                                            <td><?php echo $org_stock=$ftch_req->org_stock;?></td>
                                            <td><?php echo $rate=$ftch_req->amount;?></td>
                                            <td><?php echo $total_amount=$ftch_req->total_amount;?></td>
                                        <td><?= ($rat > 0) ? number_format($rat, 2) : 'NA'; ?></td>
                                        <td><?= number_format($amt, 2); ?></td>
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
                                        <b>Total LPP:</b> <?= "Rs. " . number_format($sum_lpp_amount, 2); ?>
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
        <?php
        $resultapp = mysqli_query($con, "SELECT DISTINCT 
            a.*,
            m.fullname AS empflnm
        FROM 
            `main_approval_accept` a 
        LEFT JOIN 
            `mstr_emp` m ON a.`approve_by` = m.`id`

        WHERE  a.rel_id = $id  ORDER BY a.id DESC");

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
    </section>
</div>

<?php
        }
?>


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