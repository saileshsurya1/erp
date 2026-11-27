<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');

$id = $_GET['id'];

$sql_fetch = mysqli_query($con, "SELECT x.*, pt.party_type AS party_type_name, emp.fullname AS created_by_name, sub.subtypenm AS creditor_type_name, supp.supplier_name, vend.vendor_name, trans.transport_person, cred.prmcontact FROM leg_create_party x LEFT JOIN leg_party_type pt ON pt.id = x.prty_type LEFT JOIN mstr_emp emp ON emp.id = x.created_by LEFT JOIN fin_grouping_subtype sub ON sub.id = x.creditor_type LEFT JOIN prj_supplier supp ON supp.id = x.creditor_name LEFT JOIN prj_vendor vend ON vend.id = x.creditor_name LEFT JOIN prj_transport trans ON trans.id = x.creditor_name LEFT JOIN prj_creditor cred ON cred.id = x.creditor_name WHERE x.id = $id");
$fetch = mysqli_fetch_object($sql_fetch);
?>
<title>View Create Party Approval Details: Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="panel tabbed-panel panel-success">
            <div class="clearfix panel-heading px-2">
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"></div>
                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                    <h4 class="fw-bolder m-0 pt-1 text-center">View Create Party Details</h4>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="float:right;">
                    <div class="list_icon text-right">
                        <a onclick="downloadexcel(<?php echo $id; ?>)" class="btn btn-social-icon" data-toggle="tooltip" title="Download Excel">
                            <i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i>
                        </a>
                        <a href="<?php echo SITE_URL; ?>/basic/master/legal/create_party/view_crt_prty_pdf.php?id=<?php echo $id ?>" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF">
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
                                    <label>Party Type: </label>
                                    <?php
                                    echo $fetch->party_type_name;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Party Name: </label>
                                    <?php
                                    echo $fetch->party_name; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Responsible Person: </label>
                                    <?php
                                    echo $fetch->rspnsble_prsn; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Govt. Id No.: </label>
                                    <?php
                                    echo $fetch->gvtId_no; ?>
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
                                    echo $fetch->prty_email_id;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pdt">Address:</label>
                                    <?php
                                    echo $fetch->prty_addrss;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pdt">Party Description:</label>
                                    <?php
                                    echo $fetch->prty_dscrption;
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
                                    <label for="pdt">Is he our exting party:</label>
                                    <?php
                                    echo $fetch->existing_prty;
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pdt">Creditor Type:</label>
                                    <?php
                                    if ($fetch->existing_prty == 'yes') {
                                        echo $fetch->creditor_type_name;
                                    } else {
                                        echo "Not Available";
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pdt">Creditor Name:</label>
                                    <?php
                                    $crdtr_type = $fetch->creditor_type_name;
                                    if ($crdtr_type == 'MATERIAL SUPPLIER') {
                                        echo $fetch->supplier_name ?: 'Not Available';
                                    } elseif ($crdtr_type == 'WORK VENDOR') {
                                        echo $fetch->vendor_name ?: 'Not Available';
                                    } elseif ($crdtr_type == 'TRANSPORTER') {
                                        echo $fetch->transport_person ?: 'Not Available';
                                    } else {
                                        echo $fetch->prmcontact ?: 'Not Available';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- approval trail -->
                    <?php
                    $prtyhistry = mysqli_query($con, "SELECT x.`id`, x.`crt_prty_id`, x.`message`, x.`hold_days`, x.`hold_end_date`, x.`remarks`, x.`created_by`, x.`created_on`, x.`check_status`, x.`stage_no`, x.`ip_address`, x.`device_id`, y.fullname FROM `leg_create_party_history_dtls` x, `mstr_emp` y  WHERE x.`crt_prty_id` = " . $id . " AND x.`created_by`= y.`id` ORDER BY x.`id` DESC");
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
<script>
    function downloadexcel(id) {
        $.ajax({
            url: "view_crt_prty_excel.php",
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
                link.download = 'view_crt_party_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }
</script>