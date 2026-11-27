<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
require_once('classes/CommonFunction.php');

$tab                  = $_GET['tab'] ?? '';
$CreditLimitFunctions = new CommonFunction($con);
$operatorList         = $CreditLimitFunctions->getOperatorList();

$id = $_GET['id'] ?? '';

if (!empty($id)) {
    // Edit Mode
    $query = mysqli_query($con, "SELECT ocl.optr_id, ocl.org_id, org.organisation AS orgnm, ocl.prj_id, p.pname, ocl.subprj_id, sp.spname, ocl.from_date, ocl.to_date, ocl.amount, ocl.attmt, ocl.created_by
    FROM fin_optr_credit_limit AS ocl
    LEFT JOIN prj_organisation AS org ON org.id = ocl.org_id
    LEFT JOIN prj_project AS p ON p.id = ocl.prj_id
    LEFT JOIN prj_subproject AS sp ON sp.id = ocl.subprj_id
    WHERE ocl.id = '$id'");

    $fetch = mysqli_fetch_object($query);

    if (!$fetch || $fetch->created_by != $_SESSION['ERP_SESS_ID']) {
        echo "<script>
            alert('You are not authorized to edit this record.');
            window.location.href = 'my_credit_limit.php';
        </script>";
        exit;
    }

    $optr_id    = $fetch->optr_id;
    $org_id     = $fetch->org_id;
    $orgnm      = $fetch->orgnm;
    $prj_id     = $fetch->prj_id;
    $pname      = $fetch->pname;
    $subprj_id  = $fetch->subprj_id;
    $spname     = $fetch->spname;
    $from_date  = $fetch->from_date;
    $to_date    = $fetch->to_date;
    $amount     = $fetch->amount;
    $attmt      = $fetch->attmt;
    $created_by = $fetch->created_by;

    $tittle = 'Edit Operator Credit Limit';
} else {
    $tittle = 'Add Operator Credit Limit';
}
?>
<title><?php echo $tittle; ?> : Suryam Group</title>
<link rel="stylesheet" href="css/form.css">
<link rel="stylesheet" href="css/sweetalert.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">
                    <?php echo $tittle; ?>
                    <span class="float-right list_icon mt-1">
                        <form action="my_credit_limit.php" method="POST" id="backForm">
                            <input type="hidden" name="tab" value="<?php echo htmlspecialchars($tab); ?>">
                            <button type="submit" class="btn p-0 border-0 bg-transparent" title="Back">
                                <i class="fa-duotone fa-square-left fa-2xl" style="--fa-primary-color: #1f4e8c; --fa-secondary-color: #4a90d9; --fa-secondary-opacity: 0.5;"></i>
                            </button>
                        </form>
                    </span>
                </h4>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel-body p-1">

                    <!-- for skeleton loader -->
                    <div id="formSkeleton" class="form-skeleton">
                        <div class="row">
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="skeleton-label"></div>
                                <div class="skeleton-input"></div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="skeleton-label"></div>
                                <div class="skeleton-input"></div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="skeleton-label"></div>
                                <div class="skeleton-input"></div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="skeleton-label"></div>
                                <div class="skeleton-input"></div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="skeleton-label"></div>
                                <div class="skeleton-input"></div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="skeleton-label"></div>
                                <div class="skeleton-input"></div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="skeleton-label"></div>
                                <div class="skeleton-input"></div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="skeleton-label"></div>
                                <div class="skeleton-textarea"></div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="skeleton-label"></div>
                                <div class="skeleton-input"></div>
                            </div>
                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                                <div class="skeleton-button"></div>
                            </div>
                        </div>
                    </div>

                    <form id="form_submit" class="form-row" method="post" enctype="multipart/form-data" style="display:none;">

                        <!-- Operator -->
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="operator_id">Operator Name</label><span class="required">*</span>
                                <select name="operator_id" id="operator_id" class="form-control select2" required>
                                    <option value="">--Select Operator--</option>
                                    <?php foreach ($operatorList as $operator) { ?>
                                        <option value="<?php echo $operator['id']; ?>"
                                            <?php echo (isset($optr_id) && $optr_id == $operator['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($operator['operatorname']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                                <small id="operator_error" class="modal_error"></small>
                            </div>
                        </div>

                        <!-- Organisation -->
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="organisation">Organisation</label><span class="required">*</span>
                                <input type="text" id="organisation" name="organisation" class="form-control"
                                    placeholder="Organisation" value="<?= htmlspecialchars($orgnm ?? '') ?>" disabled>
                                <input type="hidden" name="org_id" id="org_id" value="<?= htmlspecialchars($org_id ?? '') ?>">
                                <small id="org_error" class="modal_error"></small>
                            </div>
                        </div>

                        <!-- Project -->
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="project">Project</label><span class="required">*</span>
                                <input type="text" id="project" name="project" class="form-control"
                                    placeholder="Project" value="<?= htmlspecialchars($pname ?? '') ?>" disabled>
                                <input type="hidden" name="prj_id" id="prj_id" value="<?= htmlspecialchars($prj_id ?? '') ?>">
                                <small id="prj_error" class="modal_error"></small>
                            </div>
                        </div>

                        <!-- Sub Project -->
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="subproject">Sub Project</label><span class="required">*</span>
                                <input type="text" id="subproject" name="subproject" class="form-control"
                                    placeholder="Sub Project" value="<?= htmlspecialchars($spname ?? '') ?>" disabled>
                                <input type="hidden" name="subprj_id" id="subprj_id" value="<?= htmlspecialchars($subprj_id ?? '') ?>">
                                <small id="subprj_error" class="modal_error"></small>
                            </div>
                        </div>

                        <!-- From Date -->
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="from_date">From Date</label><span class="required">*</span>
                                <input type="date" name="from_date" id="from_date" class="form-control"
                                    value="<?= htmlspecialchars($from_date ?? '') ?>" required>
                                <small id="from_date_error" class="modal_error"></small>
                            </div>
                        </div>

                        <!-- To Date -->
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="to_date">To Date</label><span class="required">*</span>
                                <input type="date" name="to_date" id="to_date" class="form-control"
                                    value="<?= htmlspecialchars($to_date ?? '') ?>" required>
                                <small id="to_date_error" class="modal_error"></small>
                            </div>
                        </div>

                        <!-- Amount -->
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="amount">Amount</label><span class="required">*</span>
                                <input type="number" name="amount" id="amount" class="form-control"
                                    placeholder="Enter Amount" min="0" step="0.01"
                                    value="<?= htmlspecialchars($amount ?? '') ?>" required>
                                <small id="amount_error" class="modal_error"></small>
                            </div>
                        </div>

                        <!-- Remark -->
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="remark">Remark</label><span class="required">*</span>
                                <textarea name="remark" id="remark" class="form-control" rows="2" placeholder="Enter Remark" title="Remark" required></textarea>
                                <small id="remark_error" class="modal_error"></small>
                            </div>
                        </div>

                        <!-- Attachment -->
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="attachment">Attachment</label>
                                <input type="file" name="attachment" id="attachment" class="form-control"
                                    accept=".pdf,.jpg,.jpeg,.png" title="Attachment" autocomplete="off">
                                <small class="text-muted">Allowed formats: PDF, JPG, JPEG, PNG.</small>

                                <?php if (!empty($attmt)) { ?>
                                    <div class="mt-2">
                                        <a href="<?php echo htmlspecialchars('uploads/' . $attmt) ?>" target="_blank">View Existing Attachment</a>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group mt-3">
                                <button type="submit" name="submit" class="btn btn-success" id="submit" title="Submit">
                                    <?php echo !empty($id) ? 'Update' : 'Submit'; ?>
                                </button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </section>

    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 erp-loader"></div>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script src="js/form.js"></script>
<script src="js/commonFunctions.js"></script>
<script>
    // this handles the browser back url
    handleBrowserBack('backForm');

    const SITE_URL = '<?php echo SITE_URL; ?>';

    const submit_url = SITE_URL + '/basic/finance/CreditLimit/operator_credit_limit/ajax/credit_limit_form_ajax.php';

    const fetch_orgprjsubprj_url = SITE_URL + '/basic/finance/CreditLimit/operator_credit_limit/ajax/get_orgprjsubprj_ajax.php';

    const session_id = '<?php echo $_SESSION['ERP_SESS_ID']; ?>';

    const id = '<?php echo $id; ?>';
</script>