<?php include("../../../config.php"); ?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

// print_r($_REQUEST);
$request_num = $_REQUEST['request_num'];
$peid = $_REQUEST['peid'];
$sql = mysqli_query($con, "SELECT a.*,b.organisation,c.pname,d.spname FROM `fin_fddtls` a,prj_organisation b,prj_project c,prj_subproject d WHERE a.`unique_fd_id`='$request_num' AND a.orgnist=b.id AND a.prj_id=c.id AND a.sprj_id=d.id");
$fdDetails = mysqli_fetch_object($sql);
?>
<div class="row" style="margin-top: 20px;">
    <center>
        <h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">FD Payment Details</h4>
    </center>
    <div class="col-lg-12">
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="org_id">FD REQ No.<span style="color:red">*</span></label>
                <input type="text" class="form-control" name="unique_id" id="unique_id" value="<?= $request_num ?>"
                    readonly style="font-weight:bold;">
            </div>

            <div class="form-group">
                <label for="org_id">FD No.<span style="color:red">*</span></label>
                <input type="text" class="form-control" name="fd_no" id="fd_no" value="<?= $fdDetails->fd_no ?>"
                    readonly>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="prjctnm">Project Name<span style="color:red">*</span></label>
                <input type="text" class="form-control" name="prjctname" id="prjctname" value="<?= $fdDetails->pname ?>"
                    readonly>
                <input type="hidden" class="form-control" name="prjctid" id="prjctid" value="<?= $fdDetails->prj_id ?>">

            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="sbprjctnm">Sub Project Name<span style="color:red">*</span></label>
                <input type="hidden" name="sbprjctid" id="sbprjctid" value="<?= $fdDetails->sprj_id ?>">
                <input type="text" class="form-control" name="sbprjctnm" id="sbprjctnm"
                    value="<?= $fdDetails->spname ?>" readonly>

            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="org_name">Organisation Name<span style="color:red">*</span></label>
                <input type="text" class="form-control" name="orgnist" id="orgnist"
                    value="<?= $fdDetails->organisation ?>" readonly>
                <input type="hidden" class="form-control" name="orgnistid" id="orgnistid"
                    value="<?= $fdDetails->orgnist ?>">
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="acc_no">Account No<span style="color:red">*</span></label>
                <input type="text" class="form-control" name="acc_no" id="acc_no" value="<?= $fdDetails->accntno ?>"
                    readonly>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="bank_name">Bank Name<span style="color:red">*</span></label>
                <input type="text" class="form-control" name="bank_name" id="bank_name"
                    value="<?= $fdDetails->fd_banknm ?>" readonly>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="ifsc">Bank IFSC<span style="color:red">*</span></label>
                <input type="text" class="form-control" name="ifsc" id="ifsc" value="<?= $fdDetails->bank_ifsc ?>"
                    readonly>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="purpose">Purpose<span style="color:red">*</span></label>
                <input type="text" class="form-control" name="fdpurpose" id="purpose" required="true">
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="amount">FD Amount</label>
                <input type="text" class="form-control" name="fd_rqst_amt" id="amount" value="<?= $fdDetails->fd_amt ?>"
                    readonly>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="amount">Other Charges Reason</label>
                <select class="form-control" name="other_reason" id="othres">
                    <option value="">---Select---</option>
                    <?php
                    $queryoth = mysqli_query($con, "SELECT id,subtypenm FROM fin_grouping_subtype WHERE lnkwith LIKE 'Indivisual'");
                    while ($other = mysqli_fetch_object($queryoth)) {
                        echo "<option value='$other->id'>" . $other->subtypenm . "</option>";
                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="amount">Other Charges</label>
                <input type="text" class="form-control" name="other_amt"
                    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..*)\\./g, '$1')"
                    id="oth_amount" onkeyup="calc();" required="true">
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="message">Message<span style="color:red">*</span></label>
                <textarea name="fdmessage" id="message" class="form-control" required="true"></textarea>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="fd_attch">Attachment</label>

                <input type="file" name="fd_attch" id="fd_attch" class="form-control" autocomplete="off">
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="amount">Total Amount</label>
                <input type="text" class="form-control" name="total_amount" id="total_amount" readonly>
            </div>
        </div>
    </div>

</div>
</div>

<script>
    function calc() {
        var fd_amt = parseFloat($("#amount").val()) || 0.00;
        var oth_amt = parseFloat($("#oth_amount").val()) || 0.00;
        var all_total = parseFloat(fd_amt) + parseFloat(oth_amt);
        $("#total_amount").val(all_total.toFixed(2));
    }
    $(document).ready(function () {
        $('#othres').select2();
        $('#oth_amount').prop('disabled', true);
        $('#othres').on('change', function () {
            if ($(this).val() === '') {
                $('#oth_amount').prop('disabled', true).val('');
                calc();
            } else {
                $('#oth_amount').prop('disabled', false);
            }
        });
    });
</script>