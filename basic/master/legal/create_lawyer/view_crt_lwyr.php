<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');

$id = $_GET['id'];
$sql_fetch = mysqli_query($con, "SELECT x.*, y.`lawyer_type` AS lawyer_type_nm, z.`fullname` FROM `leg_create_lawyer` AS x LEFT JOIN `leg_lawyer_type` AS y ON x.`lawyer_type` = y.`id` LEFT JOIN `mstr_emp` AS z ON x.`created_by` = z.`id` WHERE x.`id`=" . $id);
$fetch = mysqli_fetch_object($sql_fetch);
?>
<title>View Lawyer Details: Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="panel tabbed-panel panel-success">
            <div class="clearfix panel-heading px-2">
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"></div>
                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                    <h4 class="fw-bolder m-0 pt-1 text-center">View Lawyer Details</h4>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="float:right;">
                    <div class="list_icon text-right">
                        <a onclick="downloadexcel(<?php echo $id; ?>)" class="btn btn-social-icon" data-toggle="tooltip" title="Download Excel">
                            <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/basic/master/legal/create_lawyer/view_crt_lwyr_pdf.php?id=<?php echo $id ?>" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF">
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
                    <div class="col-lg-12">
                        <h5 class="fw-bolder border-bottom">Basic:</h5>
                        <div class="form-row">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Lawyer Name: </label>
                                    <?php
                                    echo $fetch->lawyer_name; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Lawyer Type: </label>
                                    <?php
                                    echo $fetch->lawyer_type_nm;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Licence Number: </label>
                                    <?php
                                    echo $fetch->licence_no;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Phone Number: </label>
                                    <?php
                                    echo $fetch->phone_no; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pdt">Email Id:</label>
                                    <?php
                                    echo $fetch->email_id;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pdt">Bank Account Number:</label>
                                    <?php
                                    echo $fetch->bank_accnt_no;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pdt">IFSC Code:</label>
                                    <?php
                                    echo $fetch->ifsc_code;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pdt">Bank Name:</label>
                                    <?php
                                    echo $fetch->bank_nm;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="preby">Created By:</label>
                                    <?php
                                    echo getAllemployeedetails($con, $fetch->created_by, true);
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pdt">Created On:</label>
                                    <?php
                                    $dt = $fetch->created_on;
                                    $datefomat = getdateformat($con); //D-M-Y
                                    $dts = date($datefomat, strtotime($dt));
                                    $dtntm = explode(" ", $dt);
                                    echo $dts . " " . $dtntm[1]; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pdt">Bar Association Address:</label>
                                    <?php
                                    echo $fetch->bar_assoctn_addrss;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pdt">Other Details:</label>
                                    <?php
                                    echo $fetch->other_dtls;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Passbook:</label>
                                    <div class="form-group mb-0" id="imgDiv">
                                        <?php
                                        $supported_image = array('gif', 'jpg', 'jpeg', 'png');
                                        $src_file_name = $fetch->passbk_attch;
                                        $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                        if (in_array($ext, $supported_image)) {
                                            echo '<div class="form-group mb-0" id="imgDiv"><img src="../../legal/uploads/' . $fetch->passbk_attch . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                                        } else {
                                            echo '<a href="../../legal/uploads/' . $fetch->passbk_attch . '" target="_blank" style="color:blue">' . basename($fetch->passbk_attch) . '</a>';
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- approval trail -->
                    <?php
                    $prtyhistry = mysqli_query($con, "SELECT x.*, y.fullname FROM `leg_lawyer_history_dtls` x, `mstr_emp` y  WHERE x.`crt_lawyr_id` = " . $id . " AND x.`created_by`= y.`id`  ORDER BY x.`id` DESC");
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
<script type="text/javascript">
    $(document).ready(function() {
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(fetch) {
                console.log(fetch);
            },
            onRotate: function(fetch) {
                console.log(fetch);
            },
        });
    });
</script>
<script>
    function downloadexcel(id) {
        $.ajax({
            url: "view_crt_lwyr_excel.php",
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
                link.download = 'view_crt_lawyer_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }
</script>