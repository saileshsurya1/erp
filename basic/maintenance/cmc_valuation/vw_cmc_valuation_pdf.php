<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once("../../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="16" align="center">CMC Valuation Details </h2>
        </div>');
$mpdf->setFooter('{PAGENO}');
$id = $_GET['cmcid'];
?>
<div id="page_print">
    <div id="print_header"></div>
    <div id="print_body">
        <div class="full_page">
            <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                <thead>

                    <tr>
                        <th class="text-center">SlNO</th>
                        <th class="text-center">Created On</th>
                        <th class="text-center">Created By</th>
                        <th class="text-center">Project</th>
                        <th class="text-center">SubProject</th>
                        <th class="text-center">Project Mainteance Cost</th>
                        <th class="text-center">Unit Value</th>
                        <th class="text-center">GST</th>
                        <th class="text-center">Basic Value</th>
                        <th class="text-center">GST Value</th>
                        <th class="text-center">CMC Per</th>
                        <th class="text-center">No Period</th>
                        <th class="text-center">Mode</th>
                        <th class="text-center">Billing Name</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $test = "SELECT x.*, x.id as main_id,p.`pname`,sp.`spname`, m.fullname
                                    FROM 
                                        `main_valuation_add` x
                                    LEFT JOIN 
                                        `prj_project` p ON x.`project_id` = p.`id`
                                    LEFT JOIN 
                                        `prj_subproject` sp ON x.`subproject_id` = sp.`id`
                                    LEFT JOIN 
                                        `mstr_emp` m ON x.`create_by` = m.`id`
                                
                                    WHERE  x.`status` = '1' AND x.id = $id  ";

                    $result = mysqli_query($con, $test);
                    if (!$result) {
                        die('SQL Error: ' . mysqli_error($con));
                    }
                    $i = 1;
                    if (mysqli_num_rows($result) > 0) {
                        while ($fetchp = mysqli_fetch_object($result)) {
                            $main_id = $fetchp->main_id;
                            $present_date = date('d-m-Y H:i:s A', strtotime($fetchp->present_date));
                            $prj_id = $fetchp->project_id;
                            $subprj_id = $fetchp->subproject_id;
                            $prj_nm = $fetchp->pname;
                            $subprj_nm = $fetchp->spname;
                            $created_by = $fetchp->create_by;
                            $unit_value = $fetchp->unit_value;
                            $prjmco = $fetchp->prjmco;
                            $gst = $fetchp->gst;
                            $basic_amount = $fetchp->basic_amount;
                            $gst_amount = $fetchp->gst_amount;
                            $cmc_per = $fetchp->cmc_per;
                            $mode = $fetchp->mode;
                            $billing_name = $fetchp->billing_name;
                            $created_byName = $fetchp->fullname;
                            $approve_status = $fetchp->approved_status;
                            $stage_no = $fetchp->apprv_stage;

                            if ($fetchp->mode == 'Monthly') {
                            $val = ($fetchp->cmc_per * 12) / 1;
                            }
                            if ($fetchp->mode == 'Quarterly') {
                                $val = ($fetchp->cmc_per * 12) / 3;
                            }
                            if ($fetchp->mode == 'Half Yearly') {
                                $val = ($fetchp->cmc_per * 12) / 6;
                            }
                            if ($fetchp->mode == 'Yearly') {
                                $val = ($fetchp->cmc_per * 12) / 12;
                            }
                             //- status with
                            $histrytable = "main_valuation_aprrove"; //- history table
                            $history_fornid = "prjm_id";
                            //$maintbl_id = $main_id; // - main table id
                            $histry_apvlid = "approve_by"; //= history table approve_status by id
                            $histry_act_status = 'status'; //= history table where approve_status status store
                            $histry_remrk = "remark"; //history table 
                            $stagenocol = "apvl_stage"; //- history table stage no
                            $request_amount = "";
                            $main_id_name = 'id';

                            $deptid = getdeptid($con, $created_by);

                            if ($approve_status == '0' || $approve_status == '2') {
                                $data =  payliststatuswith($con, $menuid, $stage_no, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $histry_apvlid, $histry_act_status, $main_id_name, $main_id, $stagenocol);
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
                                <td><?php echo $created_byName; ?></td>
                                <td><?php echo $prj_nm; ?></td>
                                <td><?php echo $subprj_nm; ?></td>
                                <td><?php echo $prjmco; ?></td>
                                <td><?php echo $unit_value; ?></td>
                                <td><?php echo $gst.'%'; ?></td>
                                <td><?php echo $basic_amount; ?></td>
                                <td><?php echo $gst_amount; ?></td>
                                <td><?php echo $cmc_per; ?></td>
                                <td><?php echo $val; ?></td>
                                <td><?php echo $mode; ?></td>
                                <td><?php echo $billing_name; ?></td>
                                <td><?php echo $stat; ?></td>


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
$mpdf->Output('cmc_valuation.pdf', 'D');

?>
