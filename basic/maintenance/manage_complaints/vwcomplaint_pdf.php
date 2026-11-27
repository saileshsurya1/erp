<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
include_once("../../mpdf/mpdf/mpdf.php");

$mpdf = new mPDF('c', '', '7', 'Arial', 15, 15, 16, 16, 9, 9, 'P');
$mpdf->SetHTMLHeader('
        <div style="text-align: center; font-weight: 600;">
            <h2 colspan="16" align="center">Manage_Complains Details </h2>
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
                        <th class="text-center">Created By</th>
                        <th class="text-center">Assigned To</th>
                        <th class="text-center">Ticket Number</th>
                        <th class="text-center">Project Name</th>
                        <th class="text-center">Sub Project Name</th>
                        <th class="text-center">State</th>
                        <th class="text-center">District</th>
                        <th class="text-center">Block</th>
                        <th class="text-center">Gram Panchayat</th>
                        <th class="text-center">Village</th>
                        <th class="text-center">Habitat</th>
                        <th class="text-center">Customer's Contact Number</th>
                        <th class="text-center">Issue</th>
                        <th class="text-center">Org. Name</th>
                        <th class="text-center">Complaint Type</th>
                        <th class="text-center">Complaint Raised On</th>
                        <th class="text-center">Closing Dur.Complaint</th>
                        <th class="text-center">Total Unit Assigned Complaint</th>
                        <th class="text-center">Complaint Status</th>
                        <th class="text-center">Closing Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $test = "SELECT 
                                x.*,  
                                a.cmplnt_assignedto,
                                o.organisation,
                                y.pname, 
                                z.sname, 
                                c.spname, 
                                b.cname, 
                                e.sname AS stname, 
                                f.distname, 
                                g.blockname, 
                                h.gpname, 
                                i.villagename, 
                                a.created_on AS created_dt, 
                                j.habitatname, 
                                k.cname,
                                m.fullname AS complaint_by_name,
                                GROUP_CONCAT(DISTINCT ms.fullname SEPARATOR ', ') AS assigned_to_names
                            FROM main_complaints x
                            LEFT JOIN prj_project y ON x.costcent = y.id
                            LEFT JOIN mstr_status z ON x.complaint_status = z.id
                            LEFT JOIN prj_subproject c ON x.sub_proj = c.id
                            LEFT JOIN prj_state e ON x.sid = e.id
                            LEFT JOIN prj_district f ON x.did = f.id
                            LEFT JOIN prj_block g ON x.bid = g.id
                            LEFT JOIN prj_gpanchayat h ON x.gpid = h.id
                            LEFT JOIN prj_village i ON x.vid = i.id
                            LEFT JOIN prj_order_add j ON x.hid = j.id
                            LEFT JOIN main_complain_mstr k ON x.cid = k.id
                            LEFT JOIN main_complain_mstr b ON x.cid = b.id
                            LEFT JOIN mstr_emp m ON x.complaintby_id = m.id
                            LEFT JOIN main_complaints_assigned_to a ON x.ticket_number = a.ticket_number
                            LEFT JOIN prj_organisation o ON y.ptype_org = o.id
                            LEFT JOIN mstr_emp ms ON a.cmplnt_assignedto = ms.id
                            WHERE x.status = '1' AND x.`complaint_status` IN (1,2,3,6)  AND x.id = $id ";

                    $result = mysqli_query($con, $test);
                    if (!$result) {
                        die('SQL Error: ' . mysqli_error($con));
                    }
                    $i = 1;
                    if (mysqli_num_rows($result) > 0) {
                        while ($fetchp = mysqli_fetch_object($result)) {
                            $main_id = $fetchp->main_id;
                            $ticket_number = $fetchp->ticket_number;
                            $cmplnt_assignedto = $fetchp->assigned_to_names;
                            $prj_nm = $fetchp->pname;
                            $subprj_nm = $fetchp->spname;
                            $created_on = date('d-m-Y H:i:s A', strtotime($fetchp->created_on));
                            $complaint_status = $fetchp->sname;
                            $stname = $fetchp->stname;
                            $distname = $fetchp->distname;
                            $blockname = $fetchp->blockname;
                            $gpname = $fetchp->gpname;
                            $villagename = $fetchp->villagename;
                            $hid = $fetchp->hid;
                            $cuscontact = $fetchp->cuscontact;
                            $complaint = $fetchp->complaint;
                            $organisation = $fetchp->organisation;
                            $cname = $fetchp->cname;
                            $created_dt = $fetchp->created_dt;
                            $clsdur = $fetchp->clsdur;
                            $usdhbtt = $fetchp->usdhbtt;
                            $complaint_by_name = $fetchp->complaint_by_name;
                            

                            $tktexist = mysqli_query($con, "SELECT ticket_number FROM main_sitereports WHERE ticket_number='$fetchp->ticket_number'");
                            $cnttkt = mysqli_num_rows($tktexist);
                            $delay_status = '';

                            if ($cnttkt > 0) {
                                $fthclsdt = mysqli_query($con, "SELECT created_on FROM main_sitereports WHERE ticket_number='$fetchp->ticket_number' AND complaint_status IN (1,2,3,6) ORDER BY created_on DESC");
                                $getclsdt = mysqli_fetch_object($fthclsdt);
                                $count = mysqli_num_rows($fthclsdt);

                                if ($count >= 1) {
                                    $close = date("Y-m-d", strtotime($fetchp->closedt));
                                    $current = date("Y-m-d");

                                    if ($current > $close) {
                                        $diffcal = date_diff(date_create($current), date_create($close));
                                        $differ = $diffcal->format("%a");
                                        $delay_status = "<span style='color: #d61818; font-weight: bold;'>$differ Days (Delayed)</span>";
                                    } else {
                                        $delay_status = "<span style='color: #1eb575; font-weight: bold;'>On Time</span>";
                                    }
                                }
                            } else {
                                $clsdt = date("Y-m-d", strtotime($fetchp->closedt));
                                $crntdt = date("Y-m-d");

                                if ($crntdt > $clsdt) {
                                    $dtdiff = date_diff(date_create($crntdt), date_create($clsdt));
                                    $difference = $dtdiff->format("%a");
                                    $delay_status = "<span style='color: #d61818; font-weight: bold;'>$difference Days (Delayed)</span>";
                                } else {
                                    $delay_status = "<span style='color: #1eb575; font-weight: bold;'>On Time</span>";
                                }
                            }
                    ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $complaint_by_name; ?></td>
                                <td><?php echo $cmplnt_assignedto; ?></td>
                                <td><?php echo $ticket_number; ?></td>
                                <td><?php echo $prj_nm; ?></td>
                                <td><?php echo $subprj_nm; ?></td>
                                <td><?php echo $stname; ?></td>
                                <td><?php echo $distname; ?></td>
                                <td><?php echo $blockname; ?></td>
                                <td><?php echo $gpname; ?></td>
                                <td><?php echo $villagename; ?></td>
                                <td><?php echo $hid; ?></td>
                                <td><?php echo $cuscontact; ?></td>
                                <td><?php echo $complaint; ?></td>
                                <td><?php echo $organisation; ?></td>
                                <td><?php echo $cname; ?></td>
                                <td><?php echo $created_dt; ?></td>
                                <td><?php echo $clsdur; ?></td>
                                <td><?php echo $usdhbtt; ?></td>
                                <td><?php echo $complaint_status; ?></td>
                                <td><?php echo $delay_status; ?></td>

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
$mpdf->Output('Manage_Complains.pdf', 'D');

?>