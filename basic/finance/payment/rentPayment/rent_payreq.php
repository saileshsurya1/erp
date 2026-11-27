<?php require_once('../../../config.php'); ?>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2();
    });
</script>
<div class="row mt-2">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Rent Payment Details</h4>
    </div>

    <div class="form-row">
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="orgnstn">Organisation <span style="color:red">*</span></label>
                <select class="form-control rentdetails select2" name="org_id" id="org_id">
                    <option value="">--- Select Organisation ---</option>
                    <?php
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
            <select name="year" class="form-control rentdetails select2" id="year" disabled="">
                <option value="">--Select--</option>
                <script type="text/javascript">
                    for (i = new Date().getFullYear(); i > 2000; i--) {
                        $('#year').append($('<option />').val(i).html(i));
                    }
                </script>
            </select>
            <div class="col-md-12" id="erroryear" style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;" id="yearmsg"></strong>
            </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <label for="month">Payment Month <span style="color:red">*</span></label>
            <select name="month" class="form-control rentdetails select2" id="month" disabled="">
                <option value=''>--Select--</option>
                <option value='01'>Janaury</option>
                <option value='02'>February</option>
                <option value='03'>March</option>
                <option value='04'>April</option>
                <option value='05'>May</option>
                <option value='06'>June</option>
                <option value='07'>July</option>
                <option value='08'>August</option>
                <option value='09'>September</option>
                <option value='10'>October</option>
                <option value='11'>November</option>
                <option value='12'>December</option>
            </select>
            <div class="col-md-12" id="errormonth" style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;" id="monthmsg"></strong>
            </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" style="display:none;color:red;font-size: 12px;" id="rent_month_dtls">
            <label for="type">Payment For Rent Period(Month)</label>
            <input class="form-control rentdetails" readonly id="rentmonth" value="" style="color:red;font-size: 12px;font-weight:500;"></input>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <label for="type">Type <span style="color:red">*</span></label>
            <select name="type" class="form-control rentdetails select2" id="type" disabled="">
                <option value="">---Select---</option>
                <?php $rnt_type = mysqli_query($con, "SELECT DISTINCT `rent_type` FROM `rent_approval` WHERE `status` = '1'");
                while ($typ_ftch = mysqli_fetch_object($rnt_type)) {
                    echo "<option value='" . $typ_ftch->rent_type . "'>" . $typ_ftch->rent_type . "</option>";
                } ?>
            </select>
            <div class="col-md-12" id="errortype" style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;" id="typemsg"></strong>
            </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <label for="purpose">Purpose <span style="color:red">*</span></label>
            <select name="purpose" class="form-control rentdetails select2" id="purpose" disabled="">
                <option value="">---Select---</option>
                <?php $rnt_pr = mysqli_query($con, "SELECT DISTINCT `purpose` FROM `rent_approval` WHERE `status` = '1'");
                while ($pr_ftch = mysqli_fetch_object($rnt_pr)) {
                    echo "<option value='" . $pr_ftch->purpose . "'>" . $pr_ftch->purpose . "</option>";
                } ?>
            </select>
            <div class="col-md-12" id="errorpurpose" style="display:none;" align="center">
                <strong style="color:red;font-size: 12px;" id="purposemsg"></strong>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="attachment">Attachment <span style="color:blue;">(multiple attachment) </span><span style="color:red">*</span></label>
                <input type="file" class="form-control" name="attach[]" id="attach" accept=".jpg,.jpeg,.png,.doc,.pdf,.xlsx,.xls,.csv" multiple>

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
            <textarea class="form-control" name="reqmsg" id="reqmsg" placeholder="Any Message" autocomplete="off" rows="3" style="resize: none;"></textarea>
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

                $('form[name="form"]').on('submit', function() {
                    $('.rnt_chk_bx').each(function() {
                        const idx = $(this).data('idx');
                        const isChecked = $(this).is(':checked');

                        // Disable fields in unchecked rows
                        if (!isChecked) {
                            $('#rnt_code' + idx).prop('disabled', true);
                            $('#rnt_pymnt_dt' + idx).prop('disabled', true);
                            $('#client' + idx).prop('disabled', true);
                            $('#p_id' + idx).prop('disabled', true);
                            $('#sp_id' + idx).prop('disabled', true);
                            $('#rate' + idx).prop('disabled', true);
                            $('#rent_emi_code' + idx).prop('disabled', true);
                            $('#updt_dt' + idx).prop('disabled', true);
                            $('#rent_tbl_id' + idx).prop('disabled', true);
                        }
                    });
                });

                return true; // Proceed with form submission
            }
        });
    });
</script>
<!-- End of Form Validation -->
<script>
    $(document).ready(function() {
        const currentYear = new Date().getFullYear();
        const currentMonth = new Date().getMonth() + 1;

        // Populate year dropdown
        for (let y = currentYear; y > 2000; y--) {
            $('#year').append($('<option />').val(y).text(y));
        }

        // Initialise Select2
        $('.select2').select2();

        // Organisation change
        $('#org_id').change(function() {
            let org = $(this).val();

            if (org !== '') {
                // Enable related fields
                $('#year, #month, #type, #purpose').prop('disabled', false).val('').trigger('change');
                $("#rent_bind").html('');
                $("#rentmonth").val('');
                $("#rent_month_dtls").hide();
            } else {
                // Reset and disable if no org selected
                $('#year, #month, #type, #purpose').val('').prop('disabled', true).trigger('change');
                $("#rent_bind").html('');
                $("#rentmonth").val('');
                $("#rent_month_dtls").hide();
            }
        });

        // Year change - re-populate month
        $('#year').change(function() {
            let selectedYear = $(this).val();

            $('#month').prop('disabled', false);
            $('#month').html('<option value="">--Select--</option>'); // Reset month list

            for (let m = 1; m <= 12; m++) {
                if (selectedYear == currentYear && m >= currentMonth) continue;

                let mVal = m < 10 ? '0' + m : m;
                let mName = new Date(2000, m - 1).toLocaleString('default', {
                    month: 'long'
                });

                $('#month').append($('<option />').val(mVal).text(mName));
            }

            // Delay rent fetch to allow change propagation
            checkAllFieldsAndFetch();
        });

        // Month change
        $('#month').change(function() {
            const selectedMonth = parseInt($(this).val()) || 0;

            if (selectedMonth > 0) {
                let previousMonth = selectedMonth - 1;
                if (previousMonth === 0) {
                    previousMonth = 12; // Wrap around to December
                }

                const monthName = new Date(2000, previousMonth - 1).toLocaleString('default', {
                    month: 'long'
                });

                $('#rent_month_dtls').show();
                $('#rentmonth').val(monthName);
            } else {
                $('#rent_month_dtls').hide();
                $('#rentmonth').val('');
            }

            checkAllFieldsAndFetch();
        });


        // Other dropdown changes
        $('#type, #purpose').change(function() {
            checkAllFieldsAndFetch();
        });

        function checkAllFieldsAndFetch() {
            const org = $('#org_id').val();
            const yr = $('#year').val();
            const mnth = $('#month').val();
            const typ = $('#type').val();
            const prps = $('#purpose').val();

            if (org && yr && mnth && typ && prps) {
                // All fields valid, trigger AJAX
                fetchRentEMIData(org, yr, mnth, typ, prps);
            } else {
                // Hide or reset rent data section
                $("#rent_bind").html('');
            }
        }

    });
</script>

<!-- Rend emi code Script  -->
<script>
    function fetchRentEMIData(org, yr, mnth, typ, prps) {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/rentPayment/get_rnt_pymnt_rqst.php",
            type: "POST",
            data: {
                org_id: org,
                yr_nm: yr,
                mnth_nm: mnth,
                type: typ,
                purpose: prps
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
                var resp = $.trim(response);
                $("#rent_bind").html(resp);
                $(document).trigger('rentTableLoaded');
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error:", status, error);
                alert("Failed to load rent payment data.");
            },
            complete: function() {
                $("#Loader").empty(); // Clear loader after success or error
            }
        });

    }

    function updateTotalRent() {
        let total = 0;
        $('.rnt_chk_bx:checked').each(function() {
            total += parseFloat($(this).val()) || 0;
        });
        $('#ttl_rate').val(total.toFixed(2));
    }

    $(document).ready(function() {

        // When individual checkbox changes
        $(document).on('change', '.rnt_chk_bx', function() {
            const idx = $(this).data('idx');
            const enable = $(this).is(':checked');

            $('#rnt_code' + idx +
                ', #rnt_pymnt_dt' + idx +
                ', #client' + idx +
                ', #p_id' + idx +
                ', #sp_id' + idx +
                ', #rate' + idx +
                ', #rent_emi_code' + idx +
                ', #updt_dt' + idx +
                ', #rent_tbl_id' + idx
            ).prop('disabled', !enable);

            // Uncheck select-all if any row is unchecked
            if (!enable) {
                $('#choose_rnt_code').prop('checked', false);
            }

            updateTotalRent();
        });

        // Trigger `.change()` for all initially loaded checkboxes after rent table loads
        $(document).on('rentTableLoaded', function() {
            $('.rnt_chk_bx').each(function() {
                $(this).trigger('change');
            });
            updateTotalRent();
        });
    });
</script>

<script>
    $(document).ready(function() {
        // Master checkbox toggle all
        $(document).on('click', '#choose_rnt_code', function() {
            const isChecked = $(this).is(':checked');

            $('.rnt_chk_bx').each(function() {
                const idx = $(this).data('idx');
                $(this).prop('checked', isChecked);

                // Enable or disable related fields
                $('#rnt_code' + idx).prop('disabled', !isChecked);
                $('#rnt_pymnt_dt' + idx).prop('disabled', !isChecked);
                $('#client' + idx).prop('disabled', !isChecked);
                $('#p_id' + idx).prop('disabled', !isChecked);
                $('#sp_id' + idx).prop('disabled', !isChecked);
                $('#rate' + idx).prop('disabled', !isChecked);
                $('#rent_emi_code' + idx).prop('disabled', !isChecked);
                $('#updt_dt' + idx).prop('disabled', !isChecked);
                $('#rent_tbl_id' + idx).prop('disabled', !isChecked);
            });

            updateTotalRent();
        });
    });
</script>