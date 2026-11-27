<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');

$id = $_GET['id'];

$sql = "SELECT f.id AS witness_id, f.cs_no, f.party_nm, m.case_id, m.case_no, m.regd_date, ct.case_type, st.sname AS state_name, crt.court_name, p.party_name,p.rspnsble_prsn, p.phone_no, p.prty_email_id, p.prty_addrss, pt.party_type FROM leg_crt_witness AS f LEFT JOIN leg_create_case_dtl AS m ON f.cs_no = m.id LEFT JOIN leg_case_type AS ct ON m.case_typ_id = ct.id LEFT JOIN prj_state AS st ON m.state_id = st.id LEFT JOIN leg_create_court AS crt ON m.court_id = crt.id LEFT JOIN leg_create_party AS p ON f.party_nm = p.id LEFT JOIN leg_party_type AS pt ON p.prty_type = pt.id WHERE f.id = $id ";

$result = mysqli_query($con, $sql);
$fetch = mysqli_fetch_object($result);

?>
<title>View Create Witness Details: Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="panel tabbed-panel panel-success">
            <div class="clearfix panel-heading px-2">
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"></div>
                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                    <h4 class="fw-bolder m-0 pt-1 text-center">View Create Witness Details</h4>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="float:right;">
                    <div class="list_icon text-right">
                        <a onclick="downloadexcel(<?php echo $id; ?>)" class="btn btn-social-icon" data-toggle="tooltip" title="Download Excel">
                            <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/basic/master/legal/create_witness/view_wtnss_pdf.php?id=<?php echo $id ?>" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF">
                            <i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i>
                        </a>
                        <a href="<?php echo isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '#'; ?>">
                            <i class="fa-solid fa-square-left fa-2xl"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-row">
                            <div class="col-lg-12">
                                <h5 class="fw-bolder border-bottom">Case Details:</h5>

                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Case Id:</label>
                                        <?php echo $fetch->case_id; ?>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Case No:</label>
                                        <?php echo $fetch->case_no; ?>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Case Type:</label>
                                        <?php echo $fetch->case_type; ?>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>State:</label>
                                        <?php echo $fetch->state_name; ?>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Court:</label>
                                        <?php echo $fetch->court_name; ?>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Registration Date:</label>
                                        <?php
                                        $datefomat = getdateformat($con); // Ex: 'd-m-Y'
                                        $regd_dts = date($datefomat, strtotime($fetch->regd_date));
                                        echo $regd_dts;
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-lg-12">
                                <h5 class="fw-bolder border-bottom">Party Details:</h5>

                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Party Name:</label>
                                        <?php echo $fetch->party_name; ?>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Party Type:</label>
                                        <?php echo $fetch->party_type; ?>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Responsible Person:</label>
                                        <?php echo $fetch->rspnsble_prsn; ?>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Party Phone Number:</label>
                                        <?php echo $fetch->phone_no; ?>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Party Email Id:</label>
                                        <?php echo $fetch->prty_email_id; ?>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Party Address:</label>
                                        <?php echo $fetch->prty_addrss; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-lg-12">
                                <h5 class="fw-bolder border-bottom">Witness Details:</h5>
                                <div class="form-row">
                                    <?php
                                    $query = "SELECT f.wtnss_type AS wtnsstp, m.id AS witness_id, m.witness_type, f.wtnss_name, f.wtnss_ph_no, f.wtnss_email_id, f.wtnss_addrss, f.created_by, f.created_on, f.attachment, y.fullname FROM leg_crt_witness_dtls AS f INNER JOIN `mstr_emp` AS y ON f.`created_by` = y.`id` LEFT JOIN leg_witness_type AS m ON f.wtnss_type = m.id WHERE f.wtnss_dtls_id = $id";
                                    $result = mysqli_query($con, $query);
                                    if ($result && mysqli_num_rows($result) > 0) {
                                    ?>
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ml-2" id="hdslct">
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-center">Sl.NO</th>
                                                            <th class="text-center">Witness Type</th>
                                                            <th class="text-center">Witness Name</th>
                                                            <th class="text-center">Phone Number</th>
                                                            <th class="text-center">Email Id</th>
                                                            <th class="text-center">Address</th>
                                                            <th class="text-center">Created By</th>
                                                            <th class="text-center">Created On</th>
                                                            <th class="text-center">Attachment</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="getdetails">
                                                        <?php
                                                        $i = 1;
                                                        while ($wtnss_dtls = mysqli_fetch_object($result)) {
                                                            $dt = $wtnss_dtls->created_on;
                                                            $datefomat = getdateformat($con);
                                                            $dts = date($datefomat, strtotime($dt));
                                                            $dtntm = explode(" ", $dt);

                                                            $supported_image = ['gif', 'jpg', 'jpeg', 'png'];
                                                            $src_file_name = $wtnss_dtls->attachment;
                                                            $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION));
                                                            $attachment = '';

                                                            if (!empty($src_file_name)) {
                                                                if (in_array($ext, $supported_image)) {
                                                                    $attachment = '<img src="../../legal/wtnss_uploads/' . htmlspecialchars($src_file_name) . '" 
                                                            class="thumbnail" alt="Attachment Image" 
                                                            width="150" height="100" style="margin:0px">';
                                                                } else {
                                                                    $attachment = '<a href="../../legal/wtnss_uploads/' . htmlspecialchars($src_file_name) . '" 
                                                            target="_blank" style="color:blue">' . htmlspecialchars(basename($src_file_name)) . '</a>';
                                                                }
                                                            } else {
                                                                $attachment = 'Not Available';
                                                            }
                                                        ?>
                                                            <tr>
                                                                <td class="text-center"><?php echo $i; ?></td>
                                                                <td class="text-center align-middle">
                                                                    <?php echo (!empty($wtnss_dtls->witness_type) ? htmlspecialchars($wtnss_dtls->witness_type) : 'Not Available'); ?>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <?php echo (!empty($wtnss_dtls->wtnss_name) ? htmlspecialchars($wtnss_dtls->wtnss_name) : 'Not Available'); ?>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <?php echo (!empty($wtnss_dtls->wtnss_ph_no) ? htmlspecialchars($wtnss_dtls->wtnss_ph_no) : 'Not Available'); ?>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <?php echo (!empty($wtnss_dtls->wtnss_email_id) ? htmlspecialchars($wtnss_dtls->wtnss_email_id) : 'Not Available'); ?>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <?php echo (!empty($wtnss_dtls->wtnss_addrss) ? htmlspecialchars($wtnss_dtls->wtnss_addrss) : 'Not Available'); ?>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <?php echo (!empty(getAllemployeedetails($con, $wtnss_dtls->created_by, true)) ? htmlspecialchars(getAllemployeedetails($con, $wtnss_dtls->created_by, true)) : 'Not Available'); ?>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <?php echo (!empty($dts . " " . $dtntm[1]) ? htmlspecialchars($dts . " " . $dtntm[1]) : 'Not Available'); ?>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <div style="display: flex; justify-content: center; align-items: center; height: 100%;" id="imgDiv">
                                                                        <?php echo $attachment; ?>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        <?php
                                                            $i++;
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    <?php
                                    } else {
                                        echo '<p class="text-center">No witness details found.</p>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- approval trail -->
                    <?php
                    $prtyhistry = mysqli_query($con, "SELECT x.*, y.fullname FROM `leg_crt_wtnss_history_dtls` x, `mstr_emp` y WHERE x.`crt_wtnss_id` = " . $id . " AND x.`created_by`= y.`id`  ORDER BY x.`id` DESC");
                    if (mysqli_num_rows($prtyhistry) > 0) {
                    ?>
                        <div class="col-lg-12">
                            <div class="panel tabbed-panel panel-success">
                                <div class="panel-heading clearfix p-0">
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <h4 class="fw-bolder text-center">Approval Trail:</h4>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr class="bg-dark">
                                                <th class="text-center">Sl.NO</th>
                                                <th class="text-center">Stage Remark</th>
                                                <th class="text-center">Action By</th>
                                                <th class="text-center">Message</th>
                                                <th class="text-center">Date & Time</th>
                                                <th class="text-center">Ip Address</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $i = 1;
                                            while ($row = mysqli_fetch_object($prtyhistry)) {
                                                $dt = $row->created_on;
                                                $datefomat = getdateformat($con); //D-M-Y
                                                $dts = date($datefomat, strtotime($dt));
                                                $dtntm = explode(" ", $dt);
                                                if ($row->check_status == '2') {
                                                    $status = 'Pending';
                                                } else if ($row->check_status == '4') {
                                                    $status = 'Hold';
                                                } else if ($row->check_status == '1') {
                                                    $status = 'Approved';
                                                } else if ($row->check_status == '6') {
                                                    $status = 'Reject';
                                                } else if ($row->check_status == '3') {
                                                    $status = 'Recheck';
                                                }
                                            ?>
                                                <tr>
                                                    <td class="text-center"><?php echo $i ?></td>
                                                    <td class="text-center"><?php echo $row->remarks; ?></td>
                                                    <td class="text-center"><?php echo getAllemployeedetails($con, $row->created_by, true); ?></td>
                                                    <td class="text-center"><?php echo $row->message; ?></td>
                                                    <td class="text-center"><?php echo $dts . " " . $dtntm[1]; ?></td>
                                                    <td class="text-center"><?php echo $row->ip_address; ?></td>
                                                </tr>
                                            <?php $i++;
                                            } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
    </section>
</div>
<?php
require_once('../../../new_footer.php');
?>
<!---Image rotate--->
<script type="text/javascript">
    $(document).ready(function() {
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
        });
    });
</script>
<script>
    function downloadexcel(id) {
        $.ajax({
            url: "view_wtnss_excel.php",
            method: "POST",
            data: {
                id: id
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'view_witness_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }
</script>