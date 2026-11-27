<?php
ob_start();
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once("../../../mpdf/mpdf/mpdf.php");
$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="16" align="center">Procurement Request Details </h2>
        </div>');
$mpdf->setFooter('{PAGENO}');
$proc_type = $_POST['proc_type'];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
?>
    <div id="page_print">
        <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <h2 align="center">Basic Details PDF </h2>
                <table border="1" style="border-collapse: collapse;font-family: Arial;">
                    <thead>
                        <tr>
                            <th>SL.NO</th>
                            <th>Asset PR No</th>
                            <th>Creation Date</th>
                            <th>Request By</th>
                            <th>Request For</th>
                            <th>Item Details</th>
                            <th>Cost Center</th>
                            <th>Sub Project</th>
                            <th>Location</th>
                            <th>Status</th> 
                            <th>Pending With</th>
                            <th>Approval Date</th> 
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $sessionid = $_SESSION['ERP_SESS_ID'];
                            $tabId  = $_POST['intValue'];
                            $fromDate = isset($_POST['fromDate']) ? $_POST['fromDate'] : '';
                            $toDate = isset($_POST['toDate']) ? $_POST['toDate'] : '';
                            $asetpr = isset($_POST['asetpr']) ? $_POST['asetpr'] : '';
                            $reqby = isset($_POST['reqby']) ? $_POST['reqby'] : '';
                            $reqfor = isset($_POST['reqfor']) ? $_POST['reqfor'] : '';
                            $item = isset($_POST['item']) ? $_POST['item'] : '';
                            $costcent = isset($_POST['costcent']) ? $_POST['costcent'] : '';
                            $loc = isset($_POST['loc']) ? $_POST['loc'] : '';
                            $subprj = isset($_POST['subprj']) ? $_POST['subprj'] : '';
                            $status = isset($_POST['status']) ? $_POST['status'] : '';
                            $query = isset($_POST['query']) ? $_POST['query'] : '';
                            // $proc_type = isset($_POST['proc_type']) ? $_POST['proc_type'] : '';
                            $search_input_all = isset($_POST['search_input_all']) ? trim($_POST['search_input_all']) : ''; 

                            if ($fromDate != '' && $toDate != '') {
                            $query .= " AND DATE(x.created_on) BETWEEN '$fromDate' AND '$toDate' ";
                            }
                            if ($asetpr != '') {
                                $query .= " AND x.aset_pr_no = '$asetpr' ";
                            }
                            if ($reqby != '') {
                                $query .= " AND x.req_by = '$reqby' ";
                            }
                            if ($reqfor != '') {
                                $query .= " AND a.req_for = '$reqfor' ";
                            }
                            if ($item != '') {
                                $query .= " AND w.id = '$item' ";
                            }
                            if ($costcent != '') {
                                $query .= " AND v.id = '$costcent' ";
                            }
                            if ($loc != '') {
                                $query .= " AND x.godown = '$loc' ";
                            }
                            if ($subprj != '') {
                                $query .= " AND b.id = '$subprj' ";
                            }
                            if ($status != '') {
                                $query .= " AND x.status = '$status' ";
                            }    

                                if ($search_input_all != '') {
                                    $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
                                    $is_date = false;

                                    foreach ($possible_formats as $format) {
                                        $date = DateTime::createFromFormat($format, $search_input_all);
                                        if ($date !== false) {
                                            $search_input_all1 = $date->format('Y-m-d');
                                            $query .= " AND DATE(x.created_on) = '$search_input_all1' ";
                                            $is_date = true;
                                            break;
                                        }
                                    }

                                    if (!$is_date) {
                                        $query .= " AND (
                                            x.aset_pr_no LIKE '%$search_input_all%' OR 
                                            x.created_on LIKE '%$search_input_all%' OR 
                                            z.fullname LIKE '%$search_input_all%' OR 
                                            w.name LIKE '%$search_input_all%' OR 
                                            b.spname LIKE '%$search_input_all%' OR 
                                            v.pname LIKE '%$search_input_all%' OR 
                                            x.godown LIKE '%$search_input_all%' OR 
                                            x.status LIKE '%$search_input_all%' OR 
                                            x.created_on LIKE '%$search_input_all%'
                                        )";
                                    }
                                }

                                $query .= " GROUP BY x.aset_pr_no ORDER BY x.`id` DESC ";
                                $result = mysqli_query($con, $query);
                                $i=1;$j=1;
                                $url = "asset/asset_panel/procurement_new/procurement_list.php";
                                $menuid = getMenuById($con, $url);
                                $i=1;$j=1;
                                while ($fetch = mysqli_fetch_object($result)) {
                                    //for data fetching...
                                    $sessionid = $_SESSION['ERP_SESS_ID'];
                                    $slno =  $i;
                                    $aset_pr_no = $fetch->aset_pr_no;
                                    $created_on = date('d-m-Y H:i:s A', strtotime($fetch->created_on));

                                    $id=$fetch->xid;
                                    $query1 = mysqli_query($con,"SELECT x.id,x.req_by,y.fullname FROM aset_pr x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id");
                                    $fetch_name = mysqli_fetch_object( $query1);
                                    $req_by =  $fetch_name->fullname;

                                    $id=$fetch->xid;
                                    $query2 = mysqli_query($con,"SELECT x.id, x.last_id, x.req_for, y.fullname, x.dept, h.dept_name FROM aset_pr_to x JOIN mstr_emp y ON x.req_for = y.id LEFT JOIN hr_department h ON x.dept = h.id WHERE x.last_id = '$id';");
                                    $fetch_name = mysqli_fetch_object( $query2);
                                    $req_for = $fetch_name->fullname;
                                    $deptnm = $fetch_name->dept_name;


                                    $id = $fetch->xid;
                                    $qry = "SELECT x.*, y.name, z.pr_id, z.amount, z.message FROM aset_pr_detail as x LEFT JOIN aset_item_creation as y on x.aset_name = y.id LEFT JOIN aset_pr_req_to as z on x.last_id=z.pr_id WHERE z.pr_id = '$id' GROUP BY x.id";

                                    $query2 = mysqli_query($con, $qry);
                                    //$j = 1;
                                    $item = ""; 

                                    while ($ftch_dtl = mysqli_fetch_object($query2)) {
                                        $item .=  $ftch_dtl->name . ',';
                                    }

                                    $item = rtrim($item, ',');
                                    
                                    $query3 = mysqli_query($con,"SELECT x.id,x.pr_id,x.req_to,x.date,y.fullname FROM aset_pr_req_to x, mstr_emp y WHERE x.pr_id = '$id' AND x.req_to = y.id ORDER BY x.id DESC LIMIT 1");
                                    $fetch_position = mysqli_fetch_object( $query3);
                                    if($fetch->xstatus == 1){
                                    $date = date('d-m-Y',strtotime($fetch_position->date));
                                    }else{
                                        $date = '';
                                    }

                                    $godown = $fetch->godown;
                                    $project = $fetch->pname;
                                    $subprj = $fetch->spname;

                                    $stage_no= $fetch->xstage;
                                    $stat = $fetch->xstatus;
                                    $prj_id = $fetch->project;
                                    $subproj_id = $fetch->sub_prj;
                                    $created_by= $fetch->xreqby;
                                    $dept_id= getdeptid($con,$created_by);
                                    $request_amount = $fetch->amount;
                                    $rec_id = $fetch->xid;
                                    $orgn_id = $fetch->organization_id;
                                    $table = "aset_pr_req_to";  /// history table
                                    $fieldname = "pr_id"; // parent id column name in details table
                                    $refid = $fetch->xid; // parent id of main table
                                    $getfield  = "stage_remark"; /// status remark
                                    $refcolmn  = "status";  ///// history table status colunm name
                                    $dtlsapprovercol = "req_to";  //// approver id colunm name in history table
                                    $hstg_nm = "stage_no";
                                    $approver_array = array();
                                    
                                    $employeeid = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $subproj_id, $dept_id, $request_amount, $created_by, $table, $fieldname, $rec_id, $refcolmn, $hstg_nm, $dtlsapprovercol, $orgn_id);

                                        $approver_array[] = $employeeid;

                                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

                                            if ($stat == 1) { 
                                                // Fetch the latest approver from aset_pr_req_to history table for this PR record
                                                $upfetch = mysqli_fetch_object(mysqli_query($con,"SELECT m.fullname FROM aset_pr_req_to h LEFT JOIN mstr_emp m ON h.req_to = m.id WHERE h.pr_id = '$refid' AND h.status = '1' ORDER BY h.id DESC LIMIT 1"));

                                                if ($upfetch && !empty($upfetch->fullname)) {
                                                    $data = "Approved By $upfetch->fullname";
                                                } else {
                                                    $data = "Approved by other"; // fallback if no match
                                                }

                                            } else {
                                                $data = ($stat == 0 || $stat == 2)
                                                    ? payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $subproj_id, $dept_id, $request_amount, $created_by, $table, $fieldname, $dtlsapprovercol, $refcolmn, $refid, $refid, $hstg_nm, $orgn_id)
                                                    : statuswithother($con, $table, $fieldname, $rec_id, $stat, $dtlsapprovercol, $refcolmn);
                                            }

                                            $ColorOptions = [
                                                                '0' => [
                                                                    'style' => 'background-color:#fbb10f3d; color:#cf8e09;',
                                                                    'stage' => 'color:#cf8e09;'
                                                                ],
                                                                '6' => [
                                                                    'style' => 'background-color:#f5c0cd; color:#ed063ed6;',
                                                                    'stage' => 'color:#ed063ed6;'
                                                                ],
                                                                '3' => [
                                                                    'style' => 'background-color:#ffbe93; color:#a74402;',
                                                                    'stage' => 'color:#a74402;'
                                                                ],
                                                                '1' => [
                                                                    'style' => 'background-color:#4ee1043d; color:#419f0f;',
                                                                    'stage' => 'color:#419f0f;'
                                                                ]
                                                            ];

                                                            $default = [
                                                                'style' => 'background-color:#e7e7ff; color:#696cff;',
                                                                'stage' => 'color:#696cff;'
                                                            ];

                                    if ($tabId == '0') {
                                        $approver_values = explode(',', $approver_array[0]);
                                        if (in_array($sessionid, $approver_values)) {
                                            ?>
                                            <tr>
                                                <td><?php echo $i++; ?></td>
                                                <td><?php echo $aset_pr_no; ?></td>
                                                <td><?php echo $created_on; ?></td>
                                                <td><?php echo $req_by; ?></td>
                                                <td><?php echo $req_for; ?></td>
                                                <td><?php echo $item; ?></td>
                                                <td><?php echo $project; ?></td>
                                                <td><?php echo $subprj; ?></td>
                                                <td><?php echo $godown; ?></td>
                                                <td><span style="<?php echo $st_style; ?>"><b><?php echo $status; ?></b></span></td>
                                                <td><span style="<?php echo $stg_cl; ?>"><b><?php echo $data; ?></b></span></td>
                                                <td><b><?php echo $date; ?></b></td>                                                                  
                                            </tr>   
                                            <?php 
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                                <td><?php echo $aset_pr_no; ?></td>
                                                <td><?php echo $created_on; ?></td>
                                                <td><?php echo $req_by; ?></td>
                                                <td><?php echo $req_for; ?></td>
                                                <td><?php echo $item; ?></td>
                                                <td><?php echo $project; ?></td>
                                                <td><?php echo $subprj; ?></td>
                                                <td><?php echo $godown; ?></td>
                                                <td><span style="<?php echo $st_style; ?>"><b><?php echo $status; ?></b></span></td>
                                                <td><span style="<?php echo $stg_cl; ?>"><b><?php echo $data; ?></b></span></td>
                                                <td><b><?php echo $date; ?></b></td>                                 
                                        </tr>   
                                        <?php
                                    }
                                    $j++;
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
    $mpdf->Output('Procurement_Request.pdf', 'D');
?>
