<?php
    ob_start();
    require_once('../../../../auth.php');
    require_once('../../../../config.php');
    include_once('../../../../approvalmatrixfunction.php');
    //include_once("../../../../mpdf/mpdf/mpdf.php");
    require_once '../../mpdf/autoload.php';
    $mpdf = new \Mpdf\Mpdf();

    $sessionid = $_SESSION['ERP_SESS_ID'];

    if (!isset($_GET['query']) || empty(trim($_GET['query']))) {
        die('No query provided.');
    }

    $query = $_GET['query'];
    $statt = $_GET['stat'];
    $ltr_tab = $_GET['ltr_tab'];
    $value = $_GET['value'];

    $menulink_url = 'master/inventory/lock/mtrl_unlock/my_pending.php';
    $menuid = getMenuById($con, $menulink_url);

    if (!$con) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    // $mpdf = new mPDF(
    //     'c',    // mode
    //     '',     // format
    //     9,      // font size
    //     'Calibri', // font family
    //     15, 15, 16, 16, 9, 9, // margins
    //     'P'     // portrait
    // );

    if($value == 1){
        $pageHeading = "Material Unlock My Request";
        $filename = "Material Unlock My Request.pdf";
    }
    else if($value == 2){
        $pageHeading = "Material Unlock All Request";
        $filename = "Material Unlock All Request.pdf";
    }
    else if($value == 3){
        $pageHeading = "Material Unlock My Pending";
        $filename = "Material Unlock My Pending.pdf";
    }

    $mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="12" align="center">'. $pageHeading .'</h2>
        </div>');
    $mpdf->SetHTMLFooter('
        <div style="text-align: center;">
            Page {PAGENO} of {nbpg}
        </div>');
?>

<html>
    <head>
        <style>
            table {
                border-collapse: collapse;
                width: 100%;
                font-family: Arial;
            }
            th, td {
                border: 1px solid black;
                text-align: left;
                font-size: 11px;
                padding: 4px;
            }

            .status-0 { color: #fc9003; }
            .status-1 { color: #19A519; }
            .status-2 { color: #960000; }
            .status-3 { color: #fc6b03; }
            .status-4 { color: #0394fc; }
            .status-6 { color: #fc0303; }
        </style>
    </head>
    <body>
        <table>
            <thead>
                <tr>
                    <th>Sl No</th>
                    <th>Unique ID</th>
                    <th>Material Name</th>
                    <th>HSN Code</th>
                    <th>UOM</th>
                    <th>Effective Date</th>
                    <th>Created By</th>
                    <th>Created On</th>
                    <th>Active/In-active Status</th>
                    <th>Status</th>
                    <th>Pending With</th>
                    <th>Stage Remark</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $result = mysqli_query($con, $query);
                    if (!$result) {
                        die("Query failed: " . mysqli_error($con));
                    }
                    $i = 1;
                    while ($fetch = mysqli_fetch_object($result)) {
                        $dt = $fetch->created_on;
                        $dts = date("d-m-Y H:i:s", strtotime($dt));
                        $req_dt = $fetch->eff_date;
                        $req_dts = date("d-m-Y", strtotime($req_dt));
                        $emp_host = $fetch->created_by;
                        $emp_name = getAllemployeedetails($con, $emp_host);

                        $table = 'invt_mtrl_unlock_hist';
                        $fieldname = 'par_id';
                        $refid = $fetch->id;
                        $getfield = "remark";
                        $statuscol = 'status';
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

                        $stage_no = $fetch->stage;
                        $stat = $fetch->status;
                        $empid = $fetch->created_by;
                        $deptid = getdeptid($con, $empid);
                        $request_amount = "";
                        $getfield_id = 'created_by';
                        $tblid = 'id';
                        $stage_nm = "stage";
                        $maintable = "invt_mtrl_unlock";
                        $maintable_status = "status";
                        $maintable_stage = "stage";
                        $org_id = $fetch->orgn_name;
                        $group_id_name = "group_id";
                        $prj_id = $fetch->prj_name;
                        $sub_prj_id = $fetch->sub_prj_name;

                        $where = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
                        $group_id = getDbResult($con, 'group_id', $table, $where);

                        if($stat == 1){
                            $act_stat = "Unlocked";
                        }else{
                            $act_stat = "Locked";
                        }

                        if ($stat == 0 || $stat == 2) {
                            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $sub_prj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $group_id, $maintable, $maintable_status, $maintable_stage);
                        } else {
                            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
                        }

                        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);

                        $approverarray = [];
                        $approver = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $sub_prj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $statuscol, $stage_nm, $getfield_id, $org_id, $group_id_name, $group_id);

                        if (strpos($approver, ',') !== false) {
                            $approverarray = array_map('trim', explode(',', $approver));
                        } else {
                            $approverarray = [$approver];
                        }
                        if($ltr_tab == "pending"){
                            if (in_array($sessionid, $approverarray)) {
                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo !empty($fetch->unq_id) ? $fetch->unq_id : 'Not Available'; ?></td>
                                    <td><?php echo !empty($fetch->material_name) ? $fetch->material_name : 'Not Available'; ?></td>
                                    <td><?php echo !empty($fetch->hsn_code) ? $fetch->hsn_code : 'Not Available'; ?></td>
                                    <td><?php echo !empty($fetch->uom) ? $fetch->uom : 'Not Available'; ?></td>
                                    <td><?php echo !empty($req_dts) ? $req_dts : 'Not Available'; ?></td>
                                    <td><?php echo !empty($emp_name) ? $emp_name : 'Not Available'; ?></td>
                                    <td><?php echo !empty($dts) ? $dts : 'Not Available'; ?></td>
                                    <td><?php echo !empty($act_stat) ? $act_stat : 'Not Available'; ?></td>
                                    <td><?php echo !empty($status) ? $status : 'Not Available'; ?></td>
                                    <td><?php echo !empty($data) ? $data : 'Not Available'; ?></td>
                                    <td><?php echo !empty($stageremark) ? $stageremark : 'Not Available'; ?></td>
                                </tr>
                <?php
                    }
                }else{
                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo !empty($fetch->unq_id) ? $fetch->unq_id : 'Not Available'; ?></td>
                                    <td><?php echo !empty($fetch->material_name) ? $fetch->material_name : 'Not Available'; ?></td>
                                    <td><?php echo !empty($fetch->hsn_code) ? $fetch->hsn_code : 'Not Available'; ?></td>
                                    <td><?php echo !empty($fetch->uom) ? $fetch->uom : 'Not Available'; ?></td>
                                    <td><?php echo !empty($req_dts) ? $req_dts : 'Not Available'; ?></td>
                                    <td><?php echo !empty($emp_name) ? $emp_name : 'Not Available'; ?></td>
                                    <td><?php echo !empty($dts) ? $dts : 'Not Available'; ?></td>
                                    <td><?php echo !empty($act_stat) ? $act_stat : 'Not Available'; ?></td>
                                    <td><?php echo !empty($status) ? $status : 'Not Available'; ?></td>
                                    <td><?php echo !empty($data) ? $data : 'Not Available'; ?></td>
                                    <td><?php echo !empty($stageremark) ? $stageremark : 'Not Available'; ?></td>
                                </tr> 
                <?php } ?>
                <?php }if (mysqli_num_rows($result) == 0) {
                    echo '<tr><td colspan="12">No Records Found</td></tr>';
                } ?>  
            </tbody>
        </table>
    </body>
</html>
<?php
    $html = ob_get_clean();
    $mpdf->WriteHTML($html);
    $mpdf->Output($filename, 'D');
    exit;
?>