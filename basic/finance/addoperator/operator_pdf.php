<?php
session_start();
require_once('../../config.php');
include_once("../../../mpdf/mpdf/mpdf.php");
include_once('../../approvalmatrixfunction.php');
if (isset($_GET['tabValue'])) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $mpdf = new mPDF(
        'c',    // mode - default ''
        'A4-L',    // format - A4, for example, default ''
        11,     // font size - default 0
        'Calibri',    // default font family
        10,    // margin_left
        10,    // margin right
        10,    // margin top
        10,    // margin bottom
        5,     // margin header
        5,     // margin footer
        'L'
    );  // L - landscape, P - portrait

    $mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: 500;">
    <h4 colspan="7" align="center">Operator List</h4>
</div>');
    $mpdf->setFooter('{PAGENO}');
    $mpdf->SetWatermarkImage("123.jpg");
    $mpdf->showWatermarkImage = true;
    $mpdf->watermarkImageAlpha = 0.1;
    $mpdf->watermarkImgBehind = true;
    $mpdf->watermarkImageSize = 28;
    ob_start();
?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table border="1" cellpadding="10" cellspacing="5" style="border-collapse: collapse;font-family: Arial;">
                    <tr bgcolor="#bce8f1;">
                        <th class="text-center" id="id">Sl No.</th>
                        <th class="text-center" id="optrnm">Operator</th>
                        <th class="text-center" id="orgnm">Organisation</th>
                        <th class="text-center" id="prjnm">Project</th>
                        <th class="text-center" id="subprjnm">Sub Project</th>
                        <th class="text-center" id="state">State</th>
                        <th class="text-center" id="district">District</th>
                        <th class="text-center" id="block">Block</th>
                        <th class="text-center" id="village">Village</th>
                        <th class="text-center" id="gp">Gp</th>
                        <th class="text-center" id="habitat">Habitat</th>
                        <th class="text-center" id="created_by">Created By</th>
                        <th class="text-center" id="created_on">Created On</th>
                        <th class="text-center" id="sts">Status</th>
                        <th class="text-center" id="stg">Status Details</th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sl = 1;
                        $tabId = $_GET["tabValue"];
                        $query = base64_decode($_GET['query']);
                        $search_input_all = $_GET['search_input_all'];
                        $sortby =  " ORDER BY x.`id` DESC";
                        $wherecon = "";
                        if ($_GET["operatornm"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .= " AND x.id = '" . $_GET["operatornm"] . "' ";
                        }
                        if ($_GET["orgnm"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon += " AND d.orgid = '" . $_GET["orgnm"] . "' ";
                        }
                        if ($_GET["project"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .= " AND y.id = '" . $_GET["project"] . "' ";
                        }
                        if ($_GET["subprj"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .= " AND z.id = '" . $_GET["subprj"] . "' ";
                        }
                        if ($_GET["state"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .= " AND a.id = '" . $_GET["state"] . "' ";
                        }
                        if ($_GET["district"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .= " AND b.id = '" . $_GET["district"] . "' ";
                        }
                        if ($_GET["block"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .= " AND c.id = '" . $_GET["block"] . "' ";
                        }
                        if ($_GET["village"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .= " AND h.id = '" . $_GET["village"] . "' ";
                        }
                        if ($_GET["gp"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .= " AND i.id = '" . $_GET["gp"] . "' ";
                        }
                        if ($_GET["habitat"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .= " AND f.id = '" . $_GET["habitat"] . "' ";
                        }
                        if ($_GET["creatby"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .= " AND g.id = '" . $_GET["creatby"] . "' ";
                        }
                        if ($_GET["status"] == '') {
                            $wherecon .= "";
                        } else {
                            $wherecon .= " AND x.approvalstatus = '" . $_GET["status"] . "' ";
                        }

                        if ($_GET["fromDate"] && $_GET["toDate"]) {
                            $fdate = str_replace('/', '-', $_GET["fromDate"]);
                            $tdate = str_replace('/', '-', $_GET["toDate"]);
                            $date1 = date("Y-m-d", strtotime($fdate));
                            $date2 = date("Y-m-d", strtotime($tdate));
                            $wherecon .= " AND DATE(x.createdon) BETWEEN '" . $fdate . "' AND '" . $tdate . "'";
                        }
                        if (!empty($search_input_all)) {
                            $possible_formats = ['d/m/Y', 'd-m-Y', 'Y/m/d', 'Y-m-d'];
                            $is_date = false;

                            foreach ($possible_formats as $format) {
                                $date = DateTime::createFromFormat($format, $search_input_all);
                                if ($date !== false && !array_sum($date::getLastErrors())) {
                                    $search_input_all1 = $date->format('Y-m-d');
                                    $query .= " AND (DATE(x.createdon) = '" . $search_input_all1 . "')";

                                    $is_date = true;
                                    break; // Exit loop once a valid date is found
                                }
                            }

                            if (!$is_date) {
                                $query .= " AND (x.operatorname LIKE '%" . $search_input_all . "%' OR o.organisation LIKE '%" . $search_input_all . "%' 
                        OR y.pname LIKE '%" . $search_input_all . "%' 
                        OR z.spname LIKE '%" . $search_input_all . "%' 
                        OR a.sname LIKE '%" . $search_input_all . "%' 
                        OR b.distname LIKE '%" . $search_input_all . "%' 
                        OR c.blockname LIKE '%" . $search_input_all . "%' 
                        OR h.villagename LIKE '%" . $search_input_all . "%' 
                        OR i.gpname LIKE '%" . $search_input_all . "%' 
                        OR f.habitatname LIKE '%" . $search_input_all . "%' 
                        OR g.fullname LIKE '%" . $search_input_all . "%')";
                            }
                        }

                        $query .= $wherecon;
                        $query .= $sortby;
                        $result = mysqli_query($con, $query);

                        while ($fetch = mysqli_fetch_object($result)) {
                            $oprtr = $fetch->operatorname;
                            $org1 = getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->orgid);
                            $org = !empty($org1) ? htmlspecialchars($org1) : 'NA';
                            $project = getDtls($con, 'pname', 'prj_project', 'id', $fetch->prjid);
                            $subproject = getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->subprjid);
                            $state = getDtls($con, 'sname', 'prj_state', 'id', $fetch->stateid);
                            $district = getDtls($con, 'distname', 'prj_district', 'id', $fetch->distid);
                            $block = getDtls($con, 'blockname', 'prj_block', 'id', $fetch->blockid);
                            $village = getDtls($con, 'villagename', 'prj_village', 'id', $fetch->villageid);
                            $gp = getDtls($con, 'gpname', 'prj_gpanchayat', 'id', $fetch->gpid);
                            $habitat = getHabitatName($fetch->fId, $fetch->stateid, $fetch->distid, $fetch->blockid);
                            $fullname = getemployeedetails($con, $fetch->enteredby);
                            $orgn_id = $fetch->orgid;
                            $created_by = $fetch->enteredby;
                            $url = 'finance/addoperator/operator_pending.php';
                            $menuid = getMenuById($con, $url);
                            $dept_id = getdeptid($con, $created_by);
                            $stage_no = $fetch->stage_no;
                            $stat = $fetch->approvalstatus;
                            $createddate = $fetch->createdon;
                            $requestamt = '';
                            $prj_id = $fetch->prjid;
                            $subprj_id = $fetch->subprjid;
                            $table = 'prj_optr_approval_details';
                            $fieldname = 'optrid';
                            $refid = $fetch->operatorid;
                            $refcolmn = 'approvalstatus';
                            $stage_nm = 'stage_no';
                            $getfield_id = "approvedby";
                            $tblid     = 'operatorid';
                            $getfield  = "remarks";

                            if ($fetch->status == 1) {
                                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

                                if ($stat == 0 || $stat == 2) {
                                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $dept_id, $requestamt, $created_by, $table, $fieldname, $getfield_id, $refcolmn, $tblid, $refid, $stage_nm, $orgn_id);
                                } else {
                                    $data = statuswithother($con, 'prj_optr_approval_details', 'optrid', $refid, $stat, 'approvedby');
                                }
                                $statusall = '<span class= "badgereview" style="' . $st_style . '"><b>' . $status . '</b></span>';
                            } else if ($fetch->status == 0 && $stat == 6) {
                                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                $data = statuswithother($con, 'prj_optr_approval_details', 'optrid', $refid, $stat, 'approvedby');
                                $statusall = '<span class= "badgereview" style="' . $st_style . '"><b>' . $status . '</b></span>';
                            } else {
                                $sql = mysqli_query($con, "SELECT operatorname FROM `prj_optr_master` WHERE replacedbyid = '$fetch->operatorid'");
                                $sqlfetch = mysqli_fetch_object($sql);

                                $status = 'This operator has been replaced by <b>' . htmlspecialchars($sqlfetch->operatorname) . '</b>.';
                                $data = '';
                                $statusall = '<div style="padding:10px; border:1px solid #f5c2c7; background-color:#f8d7da; color:#842029; border-radius:5px; font-family:Arial, sans-serif;">
                ' . $status . '
            </div>';
                            }

                            if ($tabId == 0) {
                                $approver_array = [];
                                $approvar = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subprj_id, $dept_id, $requestamt, $created_by, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id, $orgn_id);

                                $approver_array[] = $approvar;
                                $approver_values = explode(',', $approver_array[0]);
                                if (in_array($sessionid, $approver_values)) {
                        ?>
                                    <tr>
                                        <td><?php echo $sl++; ?></td>
                                        <td><?php echo $oprtr; ?></td>
                                        <td><?php echo $org; ?></td>
                                        <td><?php echo $project; ?></td>
                                        <td><?php echo $subproject; ?></td>
                                        <td><?php echo $state; ?></td>
                                        <td><?php echo $district; ?></td>
                                        <td><?php echo $block; ?></td>
                                        <td><?php echo $village; ?></td>
                                        <td><?php echo $gp; ?></td>
                                        <td><?php echo $habitat; ?></td>
                                        <td><?php echo $fullname; ?></td>
                                        <td><?php echo date('d-m-Y H:i:s', strtotime($fetch->createdon)); ?></td>
                                        <td><?php echo $statusall; ?></td>
                                        <td><?php echo $data; ?></td>
                                    </tr>
                                <?php
                                    $i++;
                                }
                            } else { ?>
                                <tr>
                                    <td><?php echo $sl++; ?></td>
                                    <td><?php echo $oprtr; ?></td>
                                    <td><?php echo $org; ?></td>
                                    <td><?php echo $project; ?></td>
                                    <td><?php echo $subproject; ?></td>
                                    <td><?php echo $state; ?></td>
                                    <td><?php echo $district; ?></td>
                                    <td><?php echo $block; ?></td>
                                    <td><?php echo $village; ?></td>
                                    <td><?php echo $gp; ?></td>
                                    <td><?php echo $habitat; ?></td>
                                    <td><?php echo $fullname; ?></td>
                                    <td><?php echo date('d-m-Y H:i:s', strtotime($fetch->createdon)); ?></td>
                                    <td><?php echo $statusall; ?></td>
                                    <td><?php echo $data; ?></td>
                                </tr>
                        <?php
                                $i++;
                            }
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>
<?php
}
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $returnfld = 'NA'; // Default value

    $sqlqry = mysqli_query($con, "SELECT $scrchfld FROM $table WHERE $tblcndtion='$srchcndtn'") or die(mysqli_error($con));

    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }

    return $returnfld;
}
function getHabitatName($habid, $stateid, $distid, $blkid)
{
    global $con;

    $habid = mysqli_real_escape_string($con, $habid);
    $distid = mysqli_real_escape_string($con, $distid);
    $blkid = mysqli_real_escape_string($con, $blkid);

    $sql = mysqli_query($con, "SELECT habitatname FROM prj_order_add WHERE id='$habid' AND did='$distid' AND bid='$blkid' AND status='1'");

    if ($sql && mysqli_num_rows($sql) > 0) {
        $habitatdata = mysqli_fetch_object($sql);
        return $habitatdata->habitatname;
    } else {
        return "NA";
    }
}
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); // By Jitendra
$stylesheet = '<style>.table td, .table th {
        font-size: 11px;
    }
.bordn{
  border-bottom:none;
}</style>';
$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Operator List.pdf', 'D');
exit;
?>