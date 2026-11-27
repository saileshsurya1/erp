<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once("../../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'D');
$mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="16" align="center">CMC Procurement Details </h2>
        </div>');
$mpdf->setFooter('{PAGENO}');
$id = $_GET['cmcid'];
$menulink_url = 'maintenance/cmc_procurement/cmc_pr_approval.php';
$menuid = getMenuById($con, $menulink_url); // provide menu id
?>
<div id="page_print">
    <div id="print_header"></div>
    <div id="print_body">
        <div class="full_page">
            <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                <thead>
                    <tr>
                        <th class="text-center">SlNO</th>
                        <th class="text-center">Req Date</th>
                        <th class="text-center">CMC Procrument No.</th>
                        <th class="text-center">Organisation</th>
                        <th class="text-center">Project</th>
                        <th class="text-center">Sub Project</th>
                        <th class="text-center">CMC Shipping Address</th>
                        <th class="text-center">CMC Contact Person</th>
                        <th class="text-center">CMC Contact Number</th>
                        <th class="text-center">CMC Request Message</th>
                        <th class="text-center">Created By</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Status With</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $test = "SELECT DISTINCT 
                                    x.*,x.id as main_id,
                                    p.*, 
                                    p.pname, 
                                    sp.spname,
                                    o.organisation,
                                    m.fullname AS empflnm,
                                    ms.fullname AS contact_person
                                FROM 
                                    `main_pr_req` x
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

                                WHERE  x.`status` = '1' AND x.id = $id ORDER BY x.id DESC";

                    $result = mysqli_query($con, $test);
                    if (!$result) {
                        die('SQL Error: ' . mysqli_error($con));
                    }
                    $i = 1;
                    if (mysqli_num_rows($result) > 0) {
                        while ($fetchp = mysqli_fetch_object($result)) {
                            $main_id = $fetchp->main_id;
                            $present_date = date('d-m-Y H:i:s A', strtotime($fetchp->present_date));
                            $cmcpr_no = $fetchp->cmcpr_no;
                            $org_name = $fetchp->organisation;
                            $prj_id = $fetchp->project_id;
                            $subprj_id = $fetchp->subprj_id;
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

                            //- status with
                            $histrytable = "main_approval_accept"; //- history table 
                            $history_fornid = "rel_id";
                            //$maintbl_id = $main_id; // - main table id
                            $histry_apvlid = "approve_by"; //= history table approve_status by id
                            $histry_act_status = 'status'; //= history table where approve_status status store
                            $histry_remrk = "remark"; //history table 
                            $stagenocol = "apvl_stage"; //- history table stage no
                            $request_amount = $fetchp->grand_total;
                            $main_id_name = 'id';

                            $deptid = getdeptid($con, $created_by);

                            if ($approve_status == '0' || $approve_status == '2') {
                                $data =  payliststatuswith($con, $menuid, $stage_no, $approve_status, $prj_id, $subprj_id, $deptid, "", $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol, $fetchp->org);
                            } else {
                                $data = statuswithother($con, $histrytable, $history_fornid, $main_id, $approve_status, $histry_apvlid, $histry_act_status);
                            }
                            if ($approve_status == '0') {
                                $stat = 'Request Raised';
                            } else {
                                $stat = getstatus($con, $histrytable, $history_fornid, $main_id, $histry_remrk, $histry_act_status);
                            }
                    ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $present_date; ?></td>
                                <td><?php echo $cmcpr_no; ?></td>
                                <td><?php echo $org_name; ?></td>
                                <td><?php echo $prj_nm; ?></td>
                                <td><?php echo $subprj_nm; ?></td>
                                <td><?php echo $shipping; ?></td>
                                <td><?php echo $contact_person; ?></td>
                                <td><?php echo $contact_no; ?></td>
                                <td><?php echo $message; ?></td>
                                <td><?php echo $created_byName; ?></td>
                                <td><?php echo $stat; ?></td>
                                <td><?php echo $data; ?></td>

                            </tr>
                    <?php
                            $i++;
                        }
                    } else {
                        echo '<tr><td colspan="16"><center>No Record Found</center></td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<br><br>
<div id="page_print">
    <div id="print_header"></div>
    <div id="print_body">
        <div class="full_page">
            <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                <thead>
                    <tr>
                        <th>Slno</th>
                        <th>Material</th>
                        <th>Description</th>
                        <th>UOM</th>
                        <th>HSN</th>
                        <th>QTY</th>
                        <th>LPP Rate</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query1 = mysqli_query($con, "SELECT * FROM `main_pr_req_detail` WHERE `rel_id` = '$id'");
                    $i = 1;
                    $sum = 0;
                    $ttl_amt = 0;

                    while ($ftch_req = mysqli_fetch_object($query1)) {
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
                        $ttl_amt += $amt;
                    ?>
                        <tr>
                            <td><?= $i; ?></td>
                            <td><?= $material_name; ?></td>
                            <td><?= $ftch_req->description; ?></td>
                            <td><?= $ftch_req->uom; ?></td>
                            <td><?= $ftch_req->hsn; ?></td>
                            <td><?= $qty; ?></td>
                            <td><?= ($rat > 0) ? number_format($rat, 2) : 'NA'; ?></td>
                            <td><?= number_format($amt, 2); ?></td>
                        </tr>
                    <?php
                        $i++;
                    }
                    ?>
                </tbody>
            </table>
            <tr>
                <td>
                    <b>Total LPP:</b> <?= "Rs. " . number_format($sum, 2); ?>
                </td>
                <td>
                    <b>Total Amount:</b> <?= "Rs. " . number_format($ttl_amt, 2); ?><br>
                    <b>In Words:</b> <?= amountInWordsINR($ttl_amt); ?>
                </td>
            </tr>

        </div>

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
<?php
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$stylesheet = '<style>
            table {
                border-collapse: collapse;
                width: 100%;
            }
            th, td {
                border: 1px solid black;

                text-align: left;
            }
            th {
                background-color: #bce8f1;
            }

        </style>';

$mpdf->WriteHTML($stylesheet, 1);

$mpdf->WriteHTML($html, 2);
$mpdf->Output('cmc_Procurement.pdf', 'D');

?>