<?php require_once('../config.php');
include_once("../mpdf/mpdf/mpdf.php");
require_once("../approvalmatrixfunction.php");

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
    'P'
);  // L - landscape, P - portrait


ob_start();
?>
<style>
    table {
        border-collapse: collapse;
    }

    table,
    td,
    th {
        border: 1px solid black;
    }
</style>

<div id="page_print">
    <div id="print_header">
    </div>
    <div id="print_body">

        <div class="full_page">
            <table width="100%">
                <?php
                $id = $_GET['id'];
                $sessionid = $_SESSION['ERP_SESS_ID'];
                $sql_fetch = mysqli_query($con, "SELECT x.*,y.`sname`,z.`distname`,a.`organisation` FROM `pur_address` x,`prj_state` y,`prj_district` z,`prj_organisation` a where x.`sid`=y.`id` AND x.`org_id`=a.`id` AND x.`did`=z.`id` AND x.`id`=" . $id);
                // echo "SELECT x.*,y.`sname`,z.`distname`,a.`organisation` FROM `pur_address` x,`prj_state` y,`prj_district` z,`prj_organisation` a where x.`sid`=y.`id` AND x.`org_id`=a.`id` AND x.`did`=z.`id` AND x.`id`= $id";
                // exit;
                $fetch = mysqli_fetch_object($sql_fetch);
                ?>
                <tr>
                    <td colspan="10">
                        <center style="font-size: 25px;font-weight: 600; color: darkred;"><strong><b>Manage Address
                                    Details</b></strong></center>
                    </td>
                </tr>
                <tr>
                    <td colspan="5">
                        <b>Organisation: </b><?php
                        echo $fetch->organisation; ?><br>
                    </td>
                    <td colspan="5">
                        <b>Address Type: </b><?php echo $fetch->addrss_type; ?><br>
                    </td>
                </tr>
                <tr>
                    <td colspan="5">
                        <b>State Name: </b><?php echo $fetch->sname; ?><br>
                    </td>
                    <td colspan="5">
                        <b>District Name: </b><?php echo $fetch->distname; ?><br>
                    </td>
                </tr>
                <tr>
                    <td colspan="5">
                        <b>GST No: </b><?php echo strtoupper($fetch->gst_no); ?><br>

                    </td>
                    <td colspan="5">
                        <b>Addres Line 1: </b><?php

                        echo $fetch->addrs_1; ?><br>
                    </td>
                </tr>
                <tr>

                    <td colspan="5">
                        <b>Addres Line 1: </b><?php

                        echo $fetch->addrs_2; ?><br>
                    </td>
                    <td colspan="5">
                        <b>Addres Line 1: </b><?php

                        echo $fetch->addrs_3; ?><br>
                    </td>
                </tr>
                <tr>
                    <td colspan="10">
                        <b>PIN Code: </b><?php echo $fetch->pin_code; ?><br>
                    </td>
                </tr>
                <tr>
                    <td colspan="5">
                        <b>Created On: </b><?php echo date('d-m-Y H:i:s A', strtotime($fetch->created_on)); ?><br>
                    </td>
                </tr>
            </table>




            <?php
            $resultapp = mysqli_query($con, "SELECT DISTINCT a.*, m.fullname AS empflnm FROM `pur_address_approval_history` a LEFT JOIN  `mstr_emp` m ON a.`approve_by` = m.`id` WHERE  a.rel_id = $id ORDER BY a.id DESC");

            if ($resultapp->num_rows > 0) {
                ?>
                <table class="table table-bordered table-hover table-striped">

                    <thead class="table-success">
                        <tr>
                            <td colspan="10">
                                <center style="font-size: 25px;font-weight: 600; color: darkred;"><strong><b>Approval Trails</b></strong></center>
                            </td>
                        </tr>
                        <tr>
                            <th>Sl. No</th>
                            <th>Status</th>
                            <th>Action By</th>
                            <th>Message</th>
                            <th>IP Address</th>
                            <th>Action Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $a = 0;
                        while ($ftchappv = $resultapp->fetch_object()) {
                            $a++;
                            $emp_name = $ftchappv->empflnm;
                            $stats = $ftchappv->status;
                            $remark = $ftchappv->remark;
                            $ip_address = $ftchappv->ip_address;
                            $message_all = $ftchappv->dtlmsg;

                            if ($remark != '') {
                                $remark_stat = $remark;
                            } else {
                                switch ($stats) {
                                    case '0':
                                        $remark_stat = "<b class='text-warning'>Raised</b>";
                                        break;
                                    case '2':
                                        $remark_stat = "<b class='text-success'>Approved</b>";
                                        break;
                                    case '3':
                                    case '4':
                                        $remark_stat = "<b class='text-danger'>Rejected</b>";
                                        break;
                                    case '1':
                                        $remark_stat = "<b class='text-primary'>Passed</b>";
                                        break;
                                    default:
                                        $remark_stat = "-";
                                }
                            }

                            echo "<tr>
                    <td>$a</td>
                    <td><i>$remark_stat</i></td>
                    <td>" . getAllemployeedetails($con, $ftchappv->approve_by) . "</td>
                    <td>$message_all</td>
                    <td>$ip_address</td>
                    <td>" . (!empty($ftchappv->approve_dt) ? date('d-m-Y H:i:s A', strtotime($ftchappv->approve_dt)) : '') . "</td>
                    </tr>";
                        }
                        ?>
                    </tbody>
                </table>
                <?php
            }
            ?>












        </div>
    </div>
</div>

<?php
$html = ob_get_contents();
ob_end_clean();

// $mpdf->WriteHTML($html);
$mpdf->WriteHTML(utf8_encode($html));

$mpdf->Output('View_manage_Address-' . $id . '.pdf', 'D');
exit;
?>