<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>Manage Opening Balance View</title>

<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $get_data =  "SELECT x.id,x.orgnsn,x.opnbalfor,x.seltypname,x.amt_type,x.prj_name,x.sprj_name,x.opnbalamt,x.opnbal_date,x.req_no,x.created_on,y.`fullname`,z.`organisation` , w.`subtypenm` , p.`pname` , s.`spname` FROM `fin_opening_balance` x, `mstr_emp` y , `prj_organisation` z , fin_grouping_subtype w , prj_project p , prj_subproject s WHERE x.`created_by`=y.`id` AND x.`orgnsn`=z.`id` AND x.`opnbalfor`=w.`id` AND x.`prj_name`=p.`id` AND x.`sprj_name`=s.`id` AND x.id = '$id'";
    $result = mysqli_query($con, $get_data);
    if ($result) {
        $row = mysqli_fetch_object($result);
        $org = $row->orgnsn;
        $opnbalfor = $row->opnbalfor;
        $seltypname = $row->seltypname;
        if ($seltypname == -1) $head_name = 'N/A';
        $amt_type = $row->amt_type;
        $prj_name = $row->prj_name;
        $sprj_name = $row->sprj_name;
        $opnbalamt = $row->opnbalamt;
        $created_by = $row->fullname;
        $opnbal_date = $row->opnbal_date;
        $org_name = $row->organisation;
        $subtypenm = $row->subtypenm;
        $pname = $row->pname;
        $spname = $row->spname;
        $req_no = $row->req_no;
        $created_on = date(getdateformat($con) . ' H:i:s', strtotime($row->created_on));

        $table = 'fin_opening_balance_history';
        $fieldname = 'parent_id';
        $refid = $row->id;
        $getfield = "remark";
        $statuscol = 'status';
        /* function to get status */
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

        if ($opnbalfor == 1 || $opnbalfor == 73) { //Supplier
            $gtsplrqr = mysqli_query($con, "SELECT `supplier_name` FROM `prj_supplier` WHERE `id`='$seltypname'");
            $fchsplr = mysqli_fetch_object($gtsplrqr);
            $head_name = $fchsplr->supplier_name;
        } else if ($opnbalfor == 2) { //Vendor
            $gtvndrqr = mysqli_query($con, "SELECT `vendor_name` FROM `prj_vendor` WHERE `id`='$seltypname'");
            $fchvndr = mysqli_fetch_object($gtvndrqr);
            $head_name = $fchvndr->vendor_name;
        } else if ($opnbalfor == 3) { //Transporter
            $gttrnsprtqr = mysqli_query($con, "SELECT `transport_name` FROM `prj_transport` WHERE `id`='$seltypname'");
            $fchtrnsprt = mysqli_fetch_object($gttrnsprtqr);
            $head_name .= $fchtrnsprt->transport_name;
        } else if ($opnbalfor == 38 || $opnbalfor == 65 || $opnbalfor == 66 || $opnbalfor == 67 || $opnbalfor == 78) { //EMployee
            $gtemp = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$seltypname'");
            $fchemp = mysqli_fetch_object($gtemp);
            $head_name .= $fchemp->fullname;
        } else if ($opnbalfor == 11) { //Manufacture Debtors
            $gtdbtr = mysqli_query($con, "SELECT `companynm` FROM `fin_customers` WHERE `id`='$seltypname'");
            $fchbtr = mysqli_fetch_object($gtdbtr);
            $head_name .= $fchbtr->companynm;
        } else if ($opnbalfor == 10) { //GST
            $gtgst = mysqli_query($con, "SELECT `gstslab`,`iotyp` FROM `fin_gst_slab` WHERE `id`='$seltypname'");
            $fchgst = mysqli_fetch_object($gtgst);
            $head_name .= $fchgst->gstslab . " ($fchgst->iotyp)";
        }
    }
}
?>
<div id="wrapper">
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center">
                    Opening Balance Details
                    <span class="float-right">
                        <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip"
                            data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf"
                                style="color: #c12f2f;"></i></a>
                        <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                            data-placement="top" title="Download Excel"><i
                                class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                        <a href="javascript:window.history.back();" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="panel panel-default">
                <!-- /.Request Details Santosh 14/07/2025-->
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">
                        <i class="fa-duotone fa-rectangle-list fa-beat"></i> Request Details
                    </h5>
                </div>
                <div class="panel-body">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Payment Request No.:</strong> <?php echo $req_no; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Organiation :</strong> <?php echo $org_name; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Project :</strong> <?php echo  $pname; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Sub Project:</strong> <?php echo $spname; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Type/Head :</strong> <?php echo $subtypenm; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Head Name :</strong> <?php echo $head_name; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Amount Type :</strong> <?php echo $amt_type; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Request Amount:</strong> <?php echo $opnbalamt; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Request By:</strong> <?php echo $created_by; ?></p>
                                <?php $CreatedById = $fthpr->CrbyId; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Created On:</strong> <?php echo $created_on; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <p><strong>Status :</strong> <?php echo $status; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
                                <p><strong>Requested Amount (as per Indian currency ) :
                                        <?php $words = convertToIndianCurrency(abs($opnbalamt));
                                        echo ucwords($words); ?>
                                        Only.</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            $menuurl = 'master_fin/manage_opening_balance/mngopenbal.php';
            $menuid = getMenuById($con, $menuurl);
            $total_aprv_stage = getTotalapprovalstage($con, $menuid);
            $main_table_query = mysqli_query($con, "SELECT req_no,`stage_no`,`apv_status`,`created_by`,`prj_name`,`sprj_name`,`opnbalamt`,`orgnsn` FROM fin_opening_balance WHERE  id = '$id' ");
            $openbal_data = mysqli_fetch_object($main_table_query);
            $stage_no =  $openbal_data->stage_no;
            $created_by = $openbal_data->created_by;
            $apval_status = $openbal_data->apv_status;
            $gettable = 'fin_opening_balance_history'; //history_table
            $colfield1 = 'parent_id'; //history_table_column
            $colfield2 = 'approved_by'; //history_table_column
            $colfield3 = 'status'; //history_table_column
            $refdata1 = $id;
            $dept_id = getdeptid($con, $created_by);
            $project_id = $openbal_data->prj_name;
            $subproj_id = $openbal_data->sprj_name;
            $orgn_id = $openbal_data->orgnsn;
            $request_amount = $openbal_data->opnbalamt;
            $stageColumnHistory = "stage_no";
            $group_id_nm = "group_id";
            $tblid = 'id';
            $where = "$colfield1 = '$refdata1' ORDER BY `$tblid` DESC LIMIT 1";
            $group_id = getDbResult($con, $group_id_nm, $gettable, $where);
            $appfirstid = checkbutton($con, $menuid, $stage_no, $apval_status, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $orgn_id, $group_id_nm, $group_id);
            $approver = explode(',', $appfirstid);
            $cntapprvrs = count($approver);
            $appr_code = "";
            if ($apval_status == 1) {
                $appr_code = "post";
            } else {
                $appr_code = "during";
            }

            $approver_query = mysqli_query($con, "SELECT `approved_by` FROM fin_opening_balance_history WHERE  parent_id = '$id' AND status = '4' ORDER BY `created_on` DESC LIMIT 1");
            $mngopenbal_approver = mysqli_fetch_object($approver_query);
            $approved_by = $mngopenbal_approver->approved_by;

            $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");

            $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1"); //
            ?>
            <div class="panel panel-default">
                <?php if(isset($_GET['pageName'])){
                 if (in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4)) { ?>
                    <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">
                            <div class="nav nav-pills">
                                <?php while ($fetch = mysqli_fetch_array($qry)) {
                                    if ($apval_status != 4 && $fetch['name'] != "Release") {
                                ?>
                                        <a class="btn <?php if ($fetch['name'] == "Approve") echo "btn-success";
                                                        else if ($fetch['name'] == "Hold") echo "btn-primary";
                                                        else if ($fetch['name'] == "Recheck") echo "btn-warning";
                                                        else if ($fetch['name'] == "Reject") echo "btn-danger" ?>"
                                            href="#tab_<?php echo $fetch['name']; ?>" role="button" data-toggle="tab"
                                            aria-expanded="false" style="color:white"><?php echo $fetch['name']; ?></a>
                                    <?php } else if ($fetch['name'] == "Release" && $apval_status == 4 && $approved_by == $sessionid) { ?>
                                        <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                            data-toggle="tab" aria-expanded="false"
                                            style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                <?php
                                    }
                                } ?>

                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-1">
                        <div class="tab-content p-0">
                            <?php
                            $qry2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");
                            while ($fetch1 = mysqli_fetch_array($qry2)) {
                            ?>

                                <div class="tab-pane fade <?php if ($act_rels != '') {
                                                                echo $act_rels;
                                                            } else {
                                                                $act_rels == '';
                                                            } ?>"
                                    id="tab_<?php echo $fetch1['name']; ?>">
                                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                        id="submit<?php echo $fetch1['name']; ?>Form">
                                        <div class="row">
                                            <?php if ($fetch1['name'] == "Hold") { ?>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <div class="form-group">
                                                        <label>Hold Days</label>
                                                        <input type="number" class="form-control" name="hold_days"
                                                            id="hold_days">
                                                        <div class="error-message" id="hold_days_error"
                                                            style="color: red; display: none;">Please enter a valid number
                                                            of days.</div>
                                                    </div>
                                                </div>
                                            <?php }
                                            if ($fetch['name'] != "Release") {

                                                $act_rels = "";
                                            }
                                            ?>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <label for="cancel_rf">
                                                            <h5 class="fw-bolder m-0"><?php echo $fetch1['name']; ?>
                                                                Reason</h5>
                                                        </label>

                                                        <textarea class="form-control" name="<?php echo $fetch1['name']; ?>"
                                                            id="<?php echo $fetch1['name']; ?>" rows="3"
                                                            style="resize: none;" required=""
                                                            placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>
                                                        <div class="error-message" id="<?php echo $fetch1['name']; ?>_error"
                                                            style="color: red; display: none;">Please enter a message.
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" name="parent_id" value="<?php echo $_GET['id']; ?>">
                                                <input type="hidden" name="menu_id" value="<?= $menuid; ?>">
                                                <input type="hidden" name="open_bal" value="<?= $request_amount; ?>">
                                                <input type="hidden" name="apval_status" value="<?= $apval_status; ?>">
                                                <input type="hidden" name="created_by" value="<?= $created_by; ?>">
                                                <input type="hidden" name="stage_no" value="<?= $stage_no; ?>">
                                                <input type="hidden" name="group_id" value="<?= $group_id; ?>">
                                                <input type="hidden" name="orgn_id" value="<?= $orgn_id; ?>">
                                                <input type="hidden" name="project_id" value="<?= $project_id; ?>">
                                                <input type="hidden" name="subproj_id" value="<?= $subproj_id; ?>">
                                                <input type="hidden" name="req_no" value="<?= $openbal_data->req_no; ?>">
                                                <input type="hidden" name="url" value="<?= $menuurl; ?>">
                                                <input type="hidden" name="group_id" value="<?= $group_id; ?>">

                                                <?php while ($fetch_button = mysqli_fetch_array($tab_query)) {
                                                    $button_active = $fetch_button['name'];
                                                } ?>
                                                <input type="hidden" name="dynamic_button" value="<?= $button_active; ?>">
                                                <button type="button" name="<?php echo $fetch1['name']; ?>_Submit"
                                                    id="<?php echo $fetch1['name']; ?>_Submit" value="Submit"
                                                    class="btn btn-success mr-2 mt-4"
                                                    onclick="tab_submit('<?php echo $fetch1['name']; ?>')">Submit
                                                </button>

                                            </div>
                                        </div>
                                    </form>
                                </div>

                            <?php }
                            ?>
                        </div>
                    </div>
                <?php } } ?>
            </div>
            <?php
            $history = "SELECT remark,message,created_on,approved_by,ip_address FROM `fin_opening_balance_history` WHERE `parent_id` = $id ORDER BY  `id`  ASC ";
            $history_query = mysqli_query($con, $history);
            if (mysqli_num_rows($history_query) > 0) {
                $i = 1;
            ?>
                <div class="panel-group" id="accordion">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne"
                                    class="text-decoration-none"> <i
                                        class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details
                                    :</a>
                            </h4>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover">
                                <thead class="bg-success">
                                    <th>Sl.NO</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action By</th>
                                    <th class="text-center">Message</th>
                                    <th class="text-center">Trail Date and Time</th>
                                    <th class="text-center">IP Address</th>
                                </thead>
                                <?php while ($row = mysqli_fetch_object($history_query)) { ?>
                                    <tbody class="text-center">
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $row->remark; ?></td>
                                        <td><?php
                                            $apv_query = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id ='$row->approved_by'");
                                            $approved_by = mysqli_fetch_assoc($apv_query);
                                            echo htmlspecialchars($approved_by['fullname']);
                                            ?>
                                        </td>
                                        <td><?php echo $row->message; ?></td>
                                        <td><?php echo date(getdateformat($con) . ' H:i:s', strtotime($row->created_on)); ?></td>
                                        <td><?php echo $row->ip_address; ?></td>
                                    </tbody>
                                <?php } ?>
                            </table>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    function tab_submit(tab_name) {
        var msg = $('#' + tab_name).val();
        var errorDiv = $('#' + tab_name + '_error');
        var rejform = $('#submit' + tab_name + 'Form');

        if (tab_name == "Hold") {
            var holdDays = $('#hold_days').val();

            if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <=
                0) {
                $('#hold_days').css("border", "2px solid #ec1313");
                $('#hold_days').focus();
                $('#hold_days_error').text(
                    "Please enter a valid number of days.").show();
                return false;
            }
        }

        if (msg == '') {
            $('#' + tab_name).css("border",
                "2px solid #ec1313");
            $('#' + tab_name).focus();
            errorDiv.text("Please enter a message.").show();
            return false;
        }

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/manage_opening_balance/submit_mgnopenbal_apvl.php",
            data: rejform.serialize() +
                "&action=" + tab_name,
            hold_days: holdDays,
            type: 'POST',
            beforeSend: function() {
                $('tbody').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                if (data == 1) {
                    swal({
                        title: 'Opening Balance successfully ' + tab_name,
                        text: 'Successfully ' + tab_name + '!',
                        type: 'success',
                        confirmButtonColor: '#DD6B55'
                    }, function() {
                        window.history.back();
                    });
                }
            }
        });

    }

    var query = "<?php echo $get_data; ?>";
    var history_query = "<?php echo $history; ?>";

    function downloadexcel() {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/manage_opening_balance/view_mngopenbal_excel.php",
            method: "POST",
            data: {
                query: query,
                history_query: history_query
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'view_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
    }

    function downloadpdf() {
        var url = "view_mngopenbal_pdf.php?query=" + encodeURIComponent(query) + "&history=" + encodeURIComponent(history_query);
        window.open(url, '_blank');
    }
</script>