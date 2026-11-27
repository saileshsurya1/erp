<?php
require_once('../../../config.php');
include('rent_function.php');
?>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2();
    });
</script>
<?php
if (isset($_GET['prid'])) // Fetch query 
{
    $prid = $_GET['prid'];
    $fthcoll = mysqli_query($con, "SELECT * FROM `fin_payment_request_rent` WHERE `payreq_id`='$prid'");
    $srow = mysqli_fetch_object($fthcoll);
}
?>
<div class="row mt-2">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Update Rent Payment Details</h4>
    </div>
    <div class="form-row">
        <!-- Sreedhar 22-05-2025 -->
        <input type="hidden" id="EditId_payreqId" name='EditId_payreqId' value="<?php echo $prid; ?>">
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="orgnstn">Organisation <span style="color:red">*</span></label>
                <select class="form-control select2" name="org_id" id="org_id">
                    <?php
                    $orgid = mysqli_real_escape_string($con, $srow->org_id);
                    $gtorgnm = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `id`='$orgid' LIMIT 1");

                    if ($fthorgnm = mysqli_fetch_object($gtorgnm)) {
                        echo "<option value='" . $fthorgnm->id . "' selected>" . $fthorgnm->organisation . "</option>";
                    }

                    $orgqr = mysqli_query($con, "SELECT `id`, `organisation` FROM `prj_organisation` WHERE `status`='1' AND `id`!='$orgid' ORDER BY `organisation` ASC");
                    while ($fthorg = mysqli_fetch_object($orgqr)) {
                        echo "<option value='" . $fthorg->id . "'>" . $fthorg->organisation . "</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-12" id="errororg_id" style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;" id="org_idmsg"></strong>
            </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <label for="year">Year <span style="color:red">*</span></label>
            <select name="year" class="form-control rentdetails select2" id="year">
                <?php
                echo "<option value='" . htmlspecialchars($srow->year, ENT_QUOTES) . "' selected>" . htmlspecialchars($srow->year, ENT_QUOTES) . "</option>";
                ?>
            </select>
            <div class="col-md-12" id="erroryear" style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;" id="yearmsg"></strong>
            </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <label for="month">Payment Month <span style="color:red">*</span></label>
            <select name="month" class="form-control rentdetails select2" id="month">
                <option value="">--Select--</option>
                <?php
                $months = [
                    '01' => 'January',
                    '02' => 'February',
                    '03' => 'March',
                    '04' => 'April',
                    '05' => 'May',
                    '06' => 'June',
                    '07' => 'July',
                    '08' => 'August',
                    '09' => 'September',
                    '10' => 'October',
                    '11' => 'November',
                    '12' => 'December'
                ];

                $selectedMonth = isset($srow->month) ? $srow->month : null;

                // If editing and a month is already selected, display it first
                if (isset($_GET['prid']) && $selectedMonth && isset($months[$selectedMonth])) {
                    echo "<option value='$selectedMonth' selected>{$months[$selectedMonth]}</option>";
                }
                ?>
            </select>
            <div class="col-md-12" id="errormonth" style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;" id="monthmsg"></strong>
            </div>
        </div>


        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" style="display:block;color:red;font-size: 12px;" id="rent_month_dtls">
            <label for="type">Payment For Rent Period(Month)</label>
            <input class="form-control rentdetails" readonly id="rentmonth" value="<?php echo getPreviousMonth($srow->month); ?>" style="color:red;font-size: 12px;font-weight:500;"></input>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <label for="type">Type <span style="color:red">*</span></label>
            <select name="type" class="form-control rentdetails select2" id="type">
                <?php
                $selectedType = isset($srow->type) ? $srow->type : '';
                if (!empty($selectedType)) {
                    echo "<option value='$selectedType'>$selectedType</option>";
                }

                $rnt_type = mysqli_query($con, "SELECT DISTINCT `rent_type` FROM `rent_approval` WHERE `status` = '1'");
                while ($typ_ftch = mysqli_fetch_object($rnt_type)) {
                    if ($typ_ftch->rent_type !== $selectedType) {
                        echo "<option value='$typ_ftch->rent_type'>$typ_ftch->rent_type</option>";
                    }
                }
                ?>
            </select>
            <div class="col-md-12" id="errortype" style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;" id="typemsg"></strong>
            </div>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <label for="purpose">Purpose <span style="color:red">*</span></label>
            <select name="purpose" class="form-control rentdetails select2" id="purpose">
                <?php
                $selectedPurpose = isset($srow->purpose) ? $srow->purpose : '';
                if (!empty($selectedPurpose)) {
                    echo "<option value='$selectedPurpose'>$selectedPurpose</option>";
                }

                $rnt_pr = mysqli_query($con, "SELECT DISTINCT `purpose` FROM `rent_approval` WHERE `status` = '1'");
                while ($pr_ftch = mysqli_fetch_object($rnt_pr)) {
                    if ($pr_ftch->purpose !== $selectedPurpose) {
                        echo "<option value='" . $pr_ftch->purpose . "'>" . $pr_ftch->purpose . "</option>";
                    }
                }
                ?>
            </select>
            <div class="col-md-12" id="errorpurpose" style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;" id="purposemsg"></strong>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="attachment">Attachment <span style="color:blue;">(multiple attachment) </span><span style="color:red">*</span></label>
                <?php if (isset($_GET['prid'])) { ?>
                    <input type="hidden" name="attchfile[]" value="<?= htmlspecialchars($srow->attachments) ?>">
                    <input type="file" class="form-control" name="attach[]" id="attach" multiple>
                    <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                        <div class="attachment-preview" style="display: flex; flex-wrap: nowrap; overflow-x: auto; gap: 15px; margin-top: 15px; padding-bottom: 10px;">
                            <?php
                            $attachments = explode(',', $srow->attachments);
                            foreach ($attachments as $attachment) {
                                $attachment = trim($attachment);
                                if (!empty($attachment)) {
                                    $fileUrl = "../uploads/rentpayment/" . $attachment;
                                    $fileExtension = strtolower(pathinfo($attachment, PATHINFO_EXTENSION));
                                    $isImage = in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);

                                    echo '<div class="attachment-item" style="position: relative; width: 100px; flex: 0 0 auto;">';

                                    if ($isImage) {
                                        echo '<img src="' . $fileUrl . '" alt="' . $attachment . '" style="width: 100%; height: auto; border: 1px solid #ccc;">';
                                    } else {
                                        echo '<a href="' . $fileUrl . '" target="_blank" style="display:block; width: 100px;">' . $attachment . '</a>';
                                    }

                                    echo '<button type="button" class="btn btn-danger btn-sm remove-attachment" 
                            data-file="' . $attachment . '" 
                            style="position: absolute; top: 5px; right: 5px; padding: 0 6px;">X</button>';
                                    echo '</div>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                <?php } else { ?>
                    <input type="file" class="form-control" name="attach[]" id="attach" accept=".jpg,.jpeg,.png,.doc,.pdf,.xlsx,.xls,.csv" multiple>
                <?php } ?>
                <div class="col-md-12" id="errorattach" style="display:none;" align="center">
                    <strong style="color:red;font-size: 12px;" id="attachmsg"></strong>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12 col-lg-12 col-sm-12" id="errorrent_bind" style="display:none;" align="center">
        <strong style="color:red;font-size: 12px;" id="rent_bindmsg"></strong>
    </div>
    <div class="col-md-12 col-lg-12 col-sm-12" id="errorrent_amount" style="display:none;" align="center">
        <strong style="color:red;font-size: 12px;" id="rent_amountmsg"></strong>
    </div>
    <div class="col-lg-12 col-md-12 col-sm-12" id="rent_bind"></div>
    <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
        <div class="form-group">
            <label for="reqmsg">Message <span style="color:red">*</span></label>
            <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="3" style="resize: none;"><?php echo $srow->reqmsg; ?></textarea>
        </div>
        <div class="col-md-12" id="errorreqmsg" style="display:none;" align="center">
            <span style="color:red;font-size: 12px;" id="reqmsgmsg"></span>
        </div>
    </div>
</div>

<div id="Loader"></div>
<!-- Form Validation -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#paysbmt").click(function() {
            var org_id = $("#org_id").val();
            var year = $("#year").val();
            var month = $("#month").val();
            var type = $("#type").val();
            var purpose = $("#purpose").val();
            var attachment = $("#attach").val();
            var reqmsg = $("#reqmsg").val();
            var existingAttachments = $("input[name='attchfile[]']").length;
            var checkamnt = $('input[type="text"].ttl_rate').val();
            // Checking for Blank Fields.
            if (org_id == '') {
                $("#org_idmsg").html("! Select Organisation");
                $("#errororg_id").show().delay(6000).fadeOut();
                $('#org_id').css("border", "1px solid #ec1313");
                $('#org_id').focus();
                return false;
            } else if (year == '') {
                $("#yearmsg").html("! Select year");
                $("#erroryear").show().delay(6000).fadeOut();
                $('#year').css("border", "1px solid #ec1313");
                $('#year').focus();
                return false;
            } else if (month == '') {
                $("#monthmsg").html("! Select Month");
                $("#errormonth").show().delay(6000).fadeOut();
                $('#month').css("border", "1px solid #ec1313");
                $('#month').focus();
                return false;
            } else if (type == '') {
                $("#typemsg").html("! Select Type");
                $("#errortype").show().delay(6000).fadeOut();
                $('#type').css("border", "1px solid #ec1313");
                $('#type').focus();
                return false;
            } else if (purpose == '') {
                $("#purposemsg").html("! Select Purpose");
                $("#errorpurpose").show().delay(6000).fadeOut();
                $('#purpose').css("border", "1px solid #ec1313");
                $('#purpose').focus();
                return false;
            } else if ($('input[type=checkbox]:checked').length == 0) {
                $("#rent_bindmsg").html("! Select One Rent option Atleast");
                $("#errorrent_bind").show().delay(6000).fadeOut();
                $('#rent_bind').focus();
                return false;
            } else if (checkamnt == 0.00) {
                $("#rent_amountmsg").html("! Total amount cannot be equal to zero take atleast one rent details");
                $("#errorrent_amount").show().delay(6000).fadeOut();
                return false;
            } else if (attachment == '' && existingAttachments == 0) {
                $('#attach').css("border", "2px solid #ec1313");
                $("#attachmsg").html("! Kindly choose any attachment");
                $("#errorattach").show().delay(1000).fadeOut();
                $('#attach').focus();
                return false;
            } else if (reqmsg == '') {
                $("#reqmsgmsg").html("! Provide Request Message");
                $("#errorreqmsg").show().delay(6000).fadeOut();
                $('#reqmsg').css("border", "1px solid #ec1313");
                $('#reqmsg').focus();
                return false;
            } else {
                // Additional File Validation (Extension and Size Check)
                const allowedExtensions = ['jpeg', 'jpg', 'png', 'pdf', 'xls', 'xlsx', 'doc', 'docx', 'csv'];
                const maxFileSize = 2 * 1024 * 1024; // 2 MB
                const fileInput = document.getElementById('attach');
                const files = fileInput.files;
                let errorMessages = [];

                for (let i = 0; i < files.length; i++) {
                    let file = files[i];
                    let fileExt = file.name.split('.').pop().toLowerCase();

                    // Validate file extension
                    if (!allowedExtensions.includes(fileExt)) {
                        errorMessages.push(`Extension not allowed for file ${file.name}. Allowed types: jpeg, jpg, png, pdf, xls, xlsx, doc, docx, csv.`);
                    }

                    // Validate file size
                    if (file.size > maxFileSize) {
                        errorMessages.push(`File size must be less than or equal to 2 MB for file ${file.name}.`);
                    }
                }

                if (errorMessages.length > 0) {
                    alert(errorMessages.join('\n'));
                    event.preventDefault(); // Stop form from submitting
                    return false; // Prevent the form submission
                }

                return true; // Proceed with form submission
            }
        });
    });
</script>
<!-- End of Form Validation -->
<script>
    $(document).ready(function() {
        $("#org_id").change(function() {
            if ($(this).val() != '') {
                $('#year').attr('disabled', false);
                $('#month').attr('disabled', false);
                $('#type').attr('disabled', false);
                $('#purpose').attr('disabled', false);
            }
        })
    })
</script>

<script>
    $(document).ready(function() {
        $(".rentdetails").change(function() {
            if ($(this).val() != '') {
                var org = $("#org_id").val();
                var yr = $("#year").val();
                var mnth = $("#month").val();
                var typ = $("#type").val();
                var prps = $("#purpose").val();
                var EditId_payreqId = $("#EditId_payreqId").val();

                if (org && yr && mnth && typ && prps && EditId_payreqId) {
                    $.ajax({
                        url: "<?php echo SITE_URL; ?>/basic/finance/payment/rentPayment/get_rnt_pymnt_rqst.php",
                        type: 'POST',
                        data: {
                            org_id: org,
                            yr_nm: yr,
                            mnth_nm: mnth,
                            type: typ,
                            purpose: prps,
                            EditId_payreqId: EditId_payreqId
                        },
                        beforeSend: function() {
                            $("#Loader").html(`
                            <div id="preloader-background">
                                <div id="circle-loader" style="position: fixed; left: 0; right: 0; margin: 0 auto;"></div>
                                <svg id="centre-logo" width="0.833in" height="0.931in">
                                    <image x="0px" y="0px" width="70px" height="70px" xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
                                </svg>
                            </div>
                        `);
                        },
                        success: function(response) {
                            $("#Loader").empty();
                            var resp = $.trim(response);
                            $("#rent_bind").html(resp);

                            if (typeof bindRentCheckboxEvents === 'function') {
                                bindRentCheckboxEvents();
                            }
                            if (typeof calculateInitialRentTotal === 'function') {
                                calculateInitialRentTotal();
                            }
                        },
                        error: function(xhr, status, error) {
                            $("#Loader").empty();
                            console.error("AJAX Error:", status, error);
                            alert("Something went wrong while loading rent payment data.");
                        }
                    });
                } else {
                    $("#rent_bind").html('');
                }
            }
        });

        $('#month').change(function() {
            var monthnum = $("#month").val();
            var monthname = getMonthName(monthnum);
            $("#rent_month_dtls").show();
            $("#rentmonth").val(monthname);
        });

        function getMonthName(monthNumber) {
            const date = new Date();
            date.setMonth(monthNumber - 1);
            return date.toLocaleString('en-US', {
                month: 'long'
            });
        }

        var selectedYear = $('#year').val();
        for (var i = new Date().getFullYear(); i > 2000; i--) {
            if (i != selectedYear) {
                $('#year').append($('<option />').val(i).html(i));
            }
        }
    });
</script>

<script>
    function RentEMIdetails(){
        var org = $("#org_id").val();
                var yr = $("#year").val();
                var mnth = $("#month").val();
                var typ = $("#type").val();
                var prps = $("#purpose").val();
                var EditId_payreqId = $("#EditId_payreqId").val();

                if (org && yr && mnth && typ && prps && EditId_payreqId) {
                    $.ajax({
                        url: "<?php echo SITE_URL; ?>/basic/finance/payment/rentPayment/get_rnt_pymnt_rqst.php",
                        type: 'POST',
                        data: {
                            org_id: org,
                            yr_nm: yr,
                            mnth_nm: mnth,
                            type: typ,
                            purpose: prps,
                            EditId_payreqId: EditId_payreqId
                        },
                        beforeSend: function() {
                            $("#Loader").html(`
                            <div id="preloader-background">
                                <div id="circle-loader" style="position: fixed; left: 0; right: 0; margin: 0 auto;"></div>
                                <svg id="centre-logo" width="0.833in" height="0.931in">
                                    <image x="0px" y="0px" width="70px" height="70px" xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
                                </svg>
                            </div>
                        `);
                        },
                        success: function(response) {
                            $("#Loader").empty();
                            var resp = $.trim(response);
                            $("#rent_bind").html(resp);

                            if (typeof bindRentCheckboxEvents === 'function') {
                                bindRentCheckboxEvents();
                            }
                            if (typeof calculateInitialRentTotal === 'function') {
                                calculateInitialRentTotal();
                            }
                        },
                        error: function(xhr, status, error) {
                            $("#Loader").empty();
                            console.error("AJAX Error:", status, error);
                            alert("Something went wrong while loading rent payment data.");
                        }
                    });
                } else {
                    $("#rent_bind").html('');
                }
    }
    function bindRentCheckboxEvents() {
        // Handle select-all checkbox
        $('#choose_rnt_code').off('click').on('click', function() {
            var isChecked = $(this).is(':checked');
            $('.rnt_chk_bx').prop('checked', isChecked).trigger('change');
        });

        // Handle each individual checkbox change
        $('.rnt_chk_bx').off('change').on('change', function() {
            var idx = $(this).data('idx');
            var enable = $(this).is(':checked');

            $('#rnt_code' + idx + ', #rnt_pymnt_dt' + idx + ', #client' + idx + ', #p_id' + idx + ', #sp_id' + idx + ', #rate' + idx).prop('disabled', !enable);

            calculateRentTotal();

            if (!enable) {
                $('#choose_rnt_code').prop('checked', false);
            }
        });
    }

    function calculateRentTotal() {
        var total = 0;
        $('.rnt_chk_bx:checked').each(function() {
            total += parseFloat($(this).val()) || 0;
        });
        $('#ttl_rate').val(total.toFixed(2));
    }

    // Call this after table loads to calculate pre-checked total
    function calculateInitialRentTotal() {
        $('.rnt_chk_bx:checked').each(function() {
            $(this).trigger('change'); // Trigger logic like it's checked manually
        });
    }
</script>



<script type="text/javascript">
    $(document).ready(function() {
        RentEMIdetails();
        let currentYear = new Date().getFullYear();
        let currentMonth = new Date().getMonth() + 1; // getMonth() returns 0-11

        // Populate the year dropdown
        for (let i = currentYear; i > 2000; i--) {
            $('#year').append($('<option />').val(i).html(i));
        }

        // Function to update months while keeping the selected one
        function updateMonths(selectedYear, selectedMonth) {
            $('#month').prop('disabled', false);
            $('#month').find('option').not(':first').remove(); // Remove previous months

            let monthExists = false; // To track if the previous selection exists in the new list

            for (let i = 1; i <= 12; i++) {
                if (selectedYear == 2025 && i >= currentMonth) {
                    continue; // Skip future months if it's 2025
                }
                let monthValue = i < 10 ? '0' + i : i; // Format month as '01', '02', etc.
                let monthName = new Date(2000, i - 1, 1).toLocaleString('default', {
                    month: 'long'
                });
                let option = $('<option />').val(monthValue).html(monthName);

                // Check if this month was previously selected
                if (monthValue == selectedMonth) {
                    option.prop('selected', true);
                    monthExists = true;
                }

                $('#month').append(option);
            }

            // If the previous selected month is no longer valid, reset selection
            if (!monthExists) {
                $('#month').val('');
            }
        }

        // Initial check if a year is already selected (e.g., during editing)
        let selectedYear = $('#year').val();
        let selectedMonth = $('#month').val();
        if (selectedYear) {
            updateMonths(selectedYear, selectedMonth);
        }

        // Year change event
        $('#year').change(function() {
            let selectedYear = $(this).val();
            let selectedMonth = $('#month').val(); // Save the selected month
            updateMonths(selectedYear, selectedMonth);
        });
    });
</script>

<!--attachment Script below-->
<script>
    $(document).ready(function() {
        $(".remove-attachment").click(function() {
            var fileToRemove = $(this).data("file");
            var parentDiv = $(this).closest(".attachment-item");

            if (confirm("Are you sure you want to remove this file?")) {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/rentPayment/rent_function.php",
                    type: "POST",
                    data: {
                        file: fileToRemove,
                        payreq_id: <?= json_encode($_GET['prid']) ?>,
                        action: "delete_attachment"
                    },
                    success: function(response) {
                        if (response.trim() === "success") {
                            parentDiv.remove();
                            location.reload();
                        } else {
                            alert("Error removing file. Please try again.");
                        }
                    }
                });
            }
        });
    });
</script>