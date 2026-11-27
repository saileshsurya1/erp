<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');
include('../../../approvalmatrixfunction.php');
include_once('functions.php');
$created_by      = $_SESSION['ERP_SESS_ID'];
$created_by_name = $_SESSION['ERP_SESS_FULLNAME'];

// IF ACCOUNT NUMBER NOT FOUND IN BENEFICIARY THEN SHOW ERROR AND GO BACK
// if (!$accnumName_obj->account_no) {
//     echo "<script>alert('No matching account number found: {$accuntnum}');window.history.back();</script>";
//     exit;
// }

if (isset($_GET['id'])) {
    $id       = $_GET['id'];

    // ==============================
    // Main Query
    // ==============================
    $sql = mysqli_query($con, "SELECT x.acct_number_id,x.sub_type,x.beneficiary_nm,x.amount,x.trans_type,x.attmt,y.stmt_accunt_num,y.stmt_benenm FROM fin_coll_stmt_map x JOIN fin_coll_stmt_map_hstry y on y.parent_id = x.id WHERE x.id=$id ORDER BY y.id LIMIT 1");
    $row_main = mysqli_fetch_object($sql);

    // ==============================
    // Title
    // ==============================
    $title    = "Update Bank Statement Mapping ";
} else {
    $title = "Bank Statement Mapping ";

    $map_id              = $_GET['map_id'] ?? '';
    //$subtype             = $_GET['subtype'] ?? '';
    $statement_bene_name = $_GET['bene'] ?? '';

    $accuntnum           = $_GET['accuntnum'] ?? '';
    $amount              = $_GET['amount'] ?? '';
    $trans_type          = $_GET['trans_type'] ?? '';
}

// ==============================
// Get Beneficiary Name By Account Number
// ==============================
$beneficiary_data = getBeneficiaryByAccountNumber($con, $accuntnum);
?>
<title><?php echo $title; ?> : Suryam Group</title>
<link rel="stylesheet" href="styles.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center"><?php echo $title; ?>
                    <span class="float-right list_icon mt-1">
                        <a href="bank_statement.php" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel-body p-1">
                    <form id="form_submit" class="form-row" method="post" enctype="multipart/form-data">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="row mt-2 mb-2">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                    <!-- First Line -->
                                    <div class="row">
                                        <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
                                            <div class="form-group">
                                                <label>SubType<span class="modal_error"> *</span></label>
                                                <input type="text" class="form-control" name="subtype" id="subtype" readonly value="<?php echo !($id) ? $beneficiary_data['subtype'] : $row_main->sub_type; ?>">
                                                <small id="subtype_error" class="modal_error"></small>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
                                            <div class="form-group">
                                                <label>Statement Beneficiary Name <span class="modal_error"> *</span></label>
                                                <input type="text" class="form-control" name="statement_bene_name" id="statement_bene_name" readonly value="<?php echo !($id) ? $statement_bene_name : $row_main->stmt_benenm; ?>">
                                                <small id="statement_bene_name_error" class="modal_error"></small>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
                                            <div class="form-group">
                                                <label>Beneficiary Account Number <span class="modal_error"> *</span></label>

                                                <select name="bene_account_number" class="form-control select2" id="bene_account_number">
                                                    <?php
                                                    $sql_accuntNum = mysqli_query($con, "SELECT id, account_no FROM fin_beneficiary_accuntdtls ORDER BY account_no DESC");

                                                    echo "<option value=''>--Select Account Number--</option>";

                                                    while ($row_accuntNum = mysqli_fetch_object($sql_accuntNum)) {

                                                        $selected = '';

                                                        if (!empty($accuntnum) && $accuntnum == $row_accuntNum->account_no) {
                                                            $selected = 'selected';
                                                        } else if (!empty($id) && $row_main->acct_number_id == $row_accuntNum->id) {
                                                            $selected = 'selected';
                                                        }

                                                        echo "<option value='{$row_accuntNum->id}' $selected>{$row_accuntNum->account_no}</option>";
                                                    }
                                                    ?>
                                                </select>

                                                <small id="bene_account_number_error" class="modal_error"></small>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
                                            <div class="form-group">




                                                <label>ERP Beneficiary Name <span class="modal_error"> *</span></label>

                                                <div class="accunt-wrapper">

                                                    <input type="text" class="form-control" name="erp_bene_name" id="erp_bene_name" readonly value="<?php if (!empty($map_id) && !empty($beneficiary_data['bene_nm'])) {
                                                                                                                                                        echo $beneficiary_data['bene_nm'];
                                                                                                                                                    } elseif (!empty($id) && !empty($row_main->beneficiary_nm)) {
                                                                                                                                                        echo $row_main->beneficiary_nm;
                                                                                                                                                    } else {
                                                                                                                                                        echo '';
                                                                                                                                                    } ?>">

                                                    <!-- spinner -->
                                                    <div id="bene_loader" class="spinner"></div>

                                                </div>

                                                <small id="erp_bene_name_error" class="modal_error"></small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Second Line -->
                                    <div class="row">
                                        <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
                                            <div class="form-group">
                                                <label>Amount <span class="modal_error"> *</span></label>
                                                <input type="text" class="form-control" name="amount" id="amount" readonly value="<?php echo !($id) ? $amount : $row_main->amount; ?>">
                                                <small id="amount_error" class="modal_error"></small>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                                            <div class="form-group">
                                                <label>Deposit / Withdrawal <span class="modal_error"> *</span></label>
                                                <input type="text" class="form-control" name="transaction_type" id="transaction_type" readonly value="<?php echo !($id) ? $trans_type ?? "" : $row_main->trans_type; ?>">
                                                <small id="transaction_type_error" class="modal_error"></small>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                            <div class="form-group">
                                                <label for="attmt">Attachment</label><span class="span"> *</span>
                                                <input type="file" class="form-control" id="attmt" name="attmt" accept=".jpg,.jpeg,.png">
                                                <small class="form-text text-muted">
                                                    Allowed file types: JPG, JPEG, PNG.
                                                </small>
                                                <input type="hidden" name="old_attmt" id="old_attmt" value="<?= $row_main->attmt; ?>">
                                                <?php if (isset($_GET['id']) && !empty($row_main->attmt)) { ?>
                                                    <div style="margin-top:5px;">
                                                        <a href="images/<?= $row_main->attmt; ?>" target="_blank">View Current File</a>
                                                    </div>
                                                    <!-- For Download -->
                                                    <a href="images/<?= $row_main->attmt; ?>" download>Download</a>
                                                <?php  } ?>
                                                <small id="attmt_error" class="modal_error"></small>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="reqmsg" class="required">Message/Remarks</label><span class="span"> *</span>
                                                <textarea class="form-control" name="reqmsg" id="reqmsg" rows="2" placeholder="Any Remarks or Message" autocomplete="off"></textarea>
                                                <div class="col-md-12" id="errorreqmsg" style="display:none;">
                                                    <small style="color:red;font-size: 10px;" id="reqmsgmsg"></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Third Line -->
                                    <div class="row">

                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 pull-right">
                                            <div class="form-group mt-3">
                                                <button type="submit" class="form-control btn btn-success" id="submit"><?= isset($id) ? 'Update' : 'Submit';  ?></button>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script src="<?php echo SITE_URL; ?>/basic/finance/bank_payment/collection/Common_JS/validation.js"></script>
<script>
    const map_id = "<?php echo $map_id; ?>";
    // const original_subtype = "<?php //echo !($id) ? $subtype : $row_main->sub_type; 
                                    ?>";
    const original_statement_bene_name = "<?php echo !($id) ? $statement_bene_name : $row_main->stmt_benenm; ?>";
    const original_accuntnum = "<?php echo !($id) ? $accuntnum : $row_main->stmt_accunt_num; ?>";

    const original_amount = "<?php echo !($id) ? $amount : $row_main->amount; ?>";
    const original_trans_type = "<?php echo !($id) ? $trans_type : $row_main->trans_type; ?>";

    const SITE_URL = "<?= SITE_URL; ?>/basic/finance/bank_payment/collection/submit_form.php";
    const id = "<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>";
    const created_by = "<?php echo $created_by; ?>";
    const created_by_name = "<?php echo $created_by_name; ?>";

    $(document).ready(function() {

        // ===================================================
        // Validate file input for bank details and BHIM screenshot
        // ===================================================
        $('.attmt').on('change', function() {
            const file = this.files[0];

            if (!file) return;

            const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            const fileName = file.name.toLowerCase();
            const validExtensions = ['.jpg', '.jpeg', '.png'];

            const isValidType = validTypes.includes(file.type);
            const isValidExtension = validExtensions.some(ext => fileName.endsWith(ext));

            if (!isValidType || !isValidExtension) {
                alert('Only JPG, JPEG, and PNG files are allowed.');

                $(this).val(''); // reset input
            }
        });

        // ===================================================
        // On Change Of Subtype Get Beneficiary Names
        // =================================================== 
        $('#bene_account_number').on('change', function() {

            const accountnm_id = $(this).val();

            // Reset dropdown
            $('#erp_bene_name')
                .val('Loading...')
                .prop('disabled', true);

            // Show spinner
            $('#bene_loader').show();

            // Validate And Hide Spinner
            if (!accountnm_id) {
                $('#erp_bene_name')
                    .val('')
                    .attr('placeholder', 'Select a bene account number first')
                    .prop('disabled', true);

                $('#bene_loader').hide();
                return;
            }
            $('#erp_bene_name').prop('disabled', true);

            $.ajax({
                type: 'POST',
                url: 'fetch_beneficiary.php',
                data: {
                    id: accountnm_id,
                    action: 'fetch_beneficiarynm'
                },
                dataType: 'json',

                success: function(data) {

                    $('#erp_bene_name')
                        .val(data.beneficiary_nm || '')
                        .attr('placeholder', data.beneficiary_nm ? '' : 'No beneficiary name found');

                    $('#subtype')
                        .val(data.subtype || '')
                        .attr('placeholder', data.subtype ? '' : 'No subtype found');

                    $('#erp_bene_name, #subtype').prop('disabled', false);
                },

                error: function(xhr) {
                    console.log("Error:", xhr.responseText);

                    $('#erp_bene_name')
                        .val('')
                        .attr('placeholder', 'Error fetching beneficiary name')
                        .prop('disabled', false);
                },

                complete: function() {
                    // ✅ ALWAYS hide spinner
                    $('#bene_loader').hide();
                }
            });
        });

    });
</script>