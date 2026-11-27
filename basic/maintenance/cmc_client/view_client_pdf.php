<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once("../../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="16" align="center">CMC Clients  View </h2>
        </div>');
$mpdf->setFooter('{PAGENO}');
$id = $_GET['cmcid'];
$menulink_url = 'maintenance/cmc_client/client_approval.php';
$menuid = getMenuById($con, $menulink_url); // provide menu id
?>
<div id="page_print">
    <div id="print_header"></div>
    <div id="print_body">
        <div class="full_page">
            <table border="1" cellpadding="7" cellspacing="7" style="border-collapse: collapse;font-family: Arial;">
                <thead>

                    <tr>
                        <th>SlNO</th>
                        <th>Organisation</th>
                        <th>Project</th>
                        <th>Sub-Project</th>
                        <th>Client Name</th>
                        <th>Address</th>
                        <th>GST IN</th>
                        <th>Desig.</th>
                        <th>Dept</th>
                        <th>mobile No</th>
                        <th>Mail</th>
                        <th>Created By</th>
                        <th>Created On</th>
                        <th>Status</th>
                        <th>Status With</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $test = "SELECT 
                                    x.*, x.id AS main_id,x.created_on AS create_date,
                                    y.prmcontnm, y.biladd, y.gstin, y.mobileno, y.cusmail,y.dsgntn,y.dprtmnt,
                                    p.pname,
                                    sp.spname,
                                    o.organisation,
                                    m.fullname
                                FROM 
                                    main_client_add x
                                LEFT JOIN 
                                fin_customers y ON x.client_id = y.id
                                LEFT JOIN 
                                `prj_project` p ON x.`project_id` = p.`id`
                                LEFT JOIN 
                                `prj_subproject` sp ON x.`subprj_id` = sp.`id`
                                LEFT JOIN 
                                `mstr_emp` m ON x.`create_by` = m.`id`
                                LEFT JOIN `prj_organisation` o ON p.ptype_org = o.id
                                WHERE x.`status` = '1' AND x.id = $id  ";

                    $result = mysqli_query($con, $test);
                    if (!$result) {
                        die('SQL Error: ' . mysqli_error($con));
                    }
                    $i = 1;
                    if (mysqli_num_rows($result) > 0) {
                        while ($fetchp = mysqli_fetch_object($result)) {
                            $main_id = $fetchp->main_id;
                            $org_name = $fetchp->organisation;
                            $created_byName = $fetchp->fullname;
                            $created_on = date('d-m-Y H:i:s', strtotime($fetchp->create_date));
                            $prj_id = $fetchp->project_id;
                            $subprj_id = $fetchp->subprj_id;
                            $created_by = $fetchp->create_by;
                            $prj_nm = $fetchp->pname;
                            $subprj_nm = $fetchp->spname;
                            $client_name = $fetchp->prmcontnm;
                            $bil_address = $fetchp->biladd;
                            $gstin = $fetchp->gstin;
                            $cusmail = $fetchp->cusmail;
                            $mobile_no = $fetchp->mobileno;
                            $dsgntn = $fetchp->dsgntn;
                            $dprtmnt = $fetchp->dprtmnt;
                            $approve_status = $fetchp->approved_status;
                            $approved_by = $fetchp->approved_by;
                            $stage_no = $fetchp->apprv_stage;

                            //- status with
                            $histrytable = "main_client_aprrove"; //- history table 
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
                                <td><?php echo $org_name; ?></td>
                                <td><?php echo $prj_nm; ?></td>
                                <td><?php echo $subprj_nm; ?></td>
                                <td><?php echo $client_name; ?></td>
                                <td><?php echo $bil_address; ?></td>
                                <td><?php echo $gstin; ?></td>
                                <td><?php echo $dsgntn; ?></td>
                                <td><?php echo $dprtmnt; ?></td>
                                <td><?php echo $mobile_no; ?></td>
                                <td><?php echo $cusmail; ?></td>
                                <td><?php echo $created_byName; ?></td>
                                <td><?php echo $created_on; ?></td>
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
$mpdf->Output('cmc_clients_view.pdf', 'D');

?>