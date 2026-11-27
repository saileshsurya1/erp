<?php
ob_start(); // Start output buffering
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once("../../mpdf/mpdf/mpdf.php");

$query = $_GET['query'];

// mPDF instantiation
$mpdf = new mPDF(
    'c',    // mode - default ''
    '',    // format - A4, for example, default ''
    9,     // font size - default 0
    'Calibri',    // default font family
    15,    // margin_left
    15,    // margin right
    16,    // margin top
    16,    // margin bottom
    9,     // margin header
    9,     // margin footer
    'P'    // L - landscape, P - portrait
);


$mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: 600;">
        <h2 colspan="12" align="center">Loan Limit Sanction List Details</h2>
    </div>
');

$mpdf->SetHTMLFooter('
    <div style="text-align: center;">
        Page {PAGENO} of {nbpg}
    </div>
');

$statusMapping = array(
    '1' => 'Approve',
    '0' => 'Request Raised',
    '2' => 'Pending',
    '3' => 'Recheck',
    '6' => 'Reject',
    '4' => 'Hold'
);

?>

<style>
    .mt-1 { margin-top: 5px !important; }
    table { border-collapse: collapse; }
    table, td, th { border: 1px solid black; }
    td, th { padding: 5px; }

</style>

<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <table class="table table-bordered" style="width:100%;">
                <thead>
                    <tr>
                        <th class="text-center" id="sl_no">Sl. No.</th>
                        <th class="text-center" id="org">ORGANISATION</th>
                        <th class="text-center" id="sanc_id">Sanction ID</th>
                        <th class="text-center" id="ltr_no">LETTER NO</th>
                        <th class="text-center" id="fin_inst_nm">FINANCIAL INST NAME</th>
                        <th class="text-center" id="branch">BRANCH</th>
                        <th class="text-center" id="fin_inst_type">FIN INST TYPE</th>
                        <th class="text-center" id="amnt">SANC AMT</th>
                        <th class="text-center" id="st_sanc">DT OF SANC</th>
                        <th class="text-center" id="dt_exp">DT OF EXP</th>
                        <th class="text-center" id="cby">Created BY</th>
                        <th class="text-center" id="cby">Created ON</th>
                        <th class="text-center" id="status">STATUS</th>
                        <th class="text-center" id="status_details">Status Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($con, $query);
                    $total_results = mysqli_num_rows($result);
                    if ($total_results == 0) {
                        echo "<tr><td colspan='14' style='text-align:center;'>NO RECORDS FOUND</td></tr>";
                    } else {
                        $i = 1;
                        while ($fetch = mysqli_fetch_object($result)) {
                            $sqlorg = mysqli_query($con, "SELECT organisation FROM `prj_organisation` WHERE id='$fetch->org_id'");
                            $fetchorg = mysqli_fetch_object($sqlorg);
                            if ($fetch->fin_inst_type == 'Bank') {
                                $bnkid = $fetch->bank_nbfc_id;
                                $inst_nm = $bnkid ? mysqli_fetch_object(mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$bnkid'"))->bankname : "Not Available";
                            } else {
                                $nbfcid = $fetch->bank_nbfc_id;
                                $inst_nm = $nbfcid ? mysqli_fetch_object(mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `id`='$nbfcid'"))->nbfcname : "Not Available";
                            }

                            $dt = date(getdateformat($con), strtotime($fetch->do_sanc));
                            $e_dt = date(getdateformat($con), strtotime($fetch->do_exp));
                            $cron_time_sql = mysqli_query($con, "SELECT created_on FROM `fin_loan_sanction_history_details` WHERE `loan_sanc_id` = $fetch->id AND `check_status` = 0 AND `stage_num` = 0 ORDER BY id ASC LIMIT 1");
                            $fetch_time = mysqli_fetch_object($cron_time_sql);
                            if ($fetch_time) {
                                $con_dtts = $fetch_time->created_on;
                                $dateformat = getdateformat($con); 
                                $c_dt = date($dateformat, strtotime($con_dtts));
                                $your_array = explode(" ", $con_dtts);
                            }

                            $status = getstatus($con, "fin_loan_sanction_history_details", "loan_sanc_id", $fetch->id, "remark", "check_status");
                            $status_details = ($fetch->finaldd_status == 0 || $fetch->finaldd_status == 2)
                                ? payliststatuswith($con, getMenuById($con, "finance/loan_sanction/loansanction.php"), $fetch->stage_no, $fetch->finaldd_status, '', '', getdeptid($con, $fetch->created_by), '', $fetch->created_by)
                                : statuswithother($con, "fin_loan_sanction_history_details", "loan_sanc_id", $fetch->id, $fetch->finaldd_status, "created_by");

                            echo "
                            <tr>
                                <td class='text-center'>{$i}</td>
                                <td class='text-center'>{$fetchorg->organisation}</td>
                                <td class='text-center'>{$fetch->sanc_id}</td>
                                <td class='text-center'>{$fetch->letter_no}</td>
                                <td class='text-center'>{$inst_nm}</td>
                                <td class='text-center'>{$fetch->branch_name}</td>
                                <td class='text-center'>{$fetch->fin_inst_type}</td>
                                <td class='text-center'>{$fetch->sanc_amt}</td>
                                <td class='text-center'>{$dt}</td>
                                <td class='text-center'>{$e_dt}</td>
                                <td class='text-center'>{$fetch->fullname}</td>
                                <td class='text-center'>". $c_dt . ' ' . $your_array[1] ."</td>
                                <td class='text-center'>{$status}</td>
                                <td class='text-center'>{$status_details}</td>
                            </tr>";
                            $i++;
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$html = ob_get_contents();
ob_end_clean(); 

$mpdf->WriteHTML($html);

$mpdf->Output('Loan_Limit_Sanction_List.pdf', 'D');
?>
