<?php
ob_start();
session_start();
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once('../../mpdf/mpdf/mpdf.php');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check database connection
    if (!$con) {
        die("Database connection failed");
    }

    $mpdf = new mPDF('c', 'A4-L', 11, 'Calibri', 10, 10, 10, 10, 5, 5, 'L');
    $mpdf->setFooter('{PAGENO}');


    $mpdf->SetWatermarkImage("123.jpg");
    $mpdf->showWatermarkImage = true;
    $mpdf->watermarkImageAlpha = 0.1;
    $mpdf->watermarkImgBehind = true;
    $mpdf->watermarkImageSize = 28;



    // Log POST parameters
    $pg_type = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query = isset($_POST["query"]) ? $_POST["query"] : '';




    ?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center">Gst Input Upload List PDF</h2>
                <table>
                    <thead>
                        <tr>
                            <th id="id" class="text-center sorting">SL.NO</th>
                            <th id="uniqu_id" class="text-center sorting">Request No</th>
                            <th id="idd" class="text-center sorting">GST No</th>
                            <th id="mat_id" class="text-center sorting">Organisation</th>
                            <th id="pr_num" class="text-center sorting">State</th>                           
                            <th id="c_by" class="text-center sorting">Created By</th>
                            <th id="created_on" class="text-center sorting">Created On</th>
                            <th id="status" class="text-center sorting">Status Details</th>
                            <th id="status" class="text-center sorting">Status</th>
                            <th id="stage" class="text-center sorting">Stage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        $result = mysqli_query($con, $query);

                        if (!$result) {
                            die("Query failed: " . mysqli_error($con));
                        }

                        $i = 1;
                        $j = 1;
                        $url = "finance/gst_input/all_gst_inout_list.php?lo_type=pending";
                        $menuid = getMenuById($con, $url);
                        while ($fetch = mysqli_fetch_object($result)) {

                            $gst_no          = $fetch->gst_no ?: 'NA';
                            $organisation    = $fetch->organisation  ?: 'NA';
                            $pname           = $fetch->pname  ?: 'NA';
                            $spname          = $fetch->spname  ?: 'NA';
                            $sname           = $fetch->sname  ?: 'NA';
                            $req_no          = $fetch->req_no  ?: 'NA';

                            $created_by_id   = $fetch->created_by;
                            $createdby       = !empty(getAllemployeedetails($con, $created_by_id)) ? getAllemployeedetails($con, $created_by_id) : "Not Available";
                            $created_on      = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
        
                            $sessionid       = $_SESSION['ERP_SESS_ID'];
                            $stat            = $fetch->gst_appr_status;
                            $stage_no        = $fetch->gst_stage_no;
                            $dt              = $fetch->created_on;
                            $datefomat       = getdateformat($con); //D-M-Y
                            $dts             = date($datefomat, strtotime($dt));
                            $table           = "fin_gst_inout_approval";
                            $fieldname       = "gst_inout_id";
                            $refid           = $fetch->gst_inout_id;
                            $refcolmn        = "appr_status";
                            $getfield        = "stage_remark";
                            $empid           = $fetch->created_by;
                            $deptid          = getdeptid($con, $empid);
                            $project_id      = $fetch->project_id;
                            $subproj_id      = $fetch->subproject_id;
                            $request_amount  = '';
                            $hstg_nm         = "stage_no";
                            $dtlsapprovercol = "act_prsn";
                            $organization_id = $fetch->org_id;

                            $maintable       = 'fin_gst_inout';
                            $maintbl_status  = 'gst_appr_status';
                            $maintbl_stage   = 'gst_stage_no';

                            
                            $group_q          = mysqli_query($con, "SELECT group_id FROM fin_gst_inout_approval WHERE id = '$refid'");
                            $group_row        = mysqli_fetch_object($group_q);
                            $group_id         = $group_row->group_id;
                            $group_id_nm      = "group_id";

                            $employeeid       = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
                            $approver_array[] = $employeeid;

                            $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $req_amount);

                            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);    
                                    
                            if ($stat == 1) {
                                $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->gst_approve_by'"));
                                $data = "Approved By $upfetch->fullname";
                            } else {
                                $data = ($stat == 0 || $stat == 2)
                                    ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
                                    : statuswithother($con, 'fin_gst_inout_approval', 'gst_inout_id', $fetch->gst_inout_id, $stat, 'act_prsn','appr_status');
                            }
                           
                            $st_style = $colors['style'];
                            $stg_cl   = $colors['stage'];



                            if ($pg_type == 'pending') {
                                $approver_values = explode(',', $approver_array[0]);
                                if (in_array($sessionid, $approver_values)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $req_no; ?></td>
                                        <td><?php echo $gst_no; ?></td>
                                        <td><?php echo $organisation; ?></td>                                    
                                        <td><?php echo $sname; ?></td>
                                        <td><?php echo $createdby; ?></td>
                                        <td><b><?php echo $created_on; ?></b></td>
                                        <td><b><?php echo $stageremark; ?></b></td>
                                        <td><b><?php echo $status; ?></b></td>
                                        <td><b><?php echo $data; ?></b></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                        <td><?php echo $req_no; ?></td>
                                        <td><?php echo $gst_no; ?></td>
                                        <td><?php echo $organisation; ?></td>
                                        <td><?php echo $sname; ?></td>                                                                           
                                        <td><?php echo $createdby; ?></td>
                                        <td><b><?php echo $created_on; ?></b></td>
                                        <td><b><?php echo $stageremark; ?></b></td>
                                        <td><b><?php echo $status; ?></b></td>
                                        <td><b><?php echo $data; ?></b></td>
                                </tr>
                                <?php
                            }
                            $j++;
                        }

                        if (mysqli_num_rows($result) == 0) {
                            ?>
                            <tr>
                                <td colspan="9">No data available</td>
                            </tr>
                            <?php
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
        border-collapse: collapse !important;
        width: 100%;
        font-family: Arial;
        border: 1px solid #464646ff; 
    }
    th, td {
        border: 1px solid #424242ff !important;  
        padding: 6px;
        font-size: 30px;
    }
    thead th {
        background-color: #bce8f1   !important; 
        color: #000 !important;           
        font-weight: bold;
        text-align: center;
    }
</style>';


    $mpdf->WriteHTML($stylesheet, 1);
    $mpdf->WriteHTML($html, 2);
    $mpdf->Output('Manual_matchBank_upload_pdf.pdf', 'D');
    exit;
}
?>