<script src="includes/rent_date_validation.js"></script>
<script>
    <?php if (!isset($_GET['id'])) { ?>

        $(document).ready(function() {

            $("#rent_type").change(function() {

                var rent_typ = $(this).val();

                if (rent_typ == 'Machine') {

                    $("#machine_typ").show();

                    $("#machine_type").attr('required', 'required');

                    $('#house_type').removeAttr('required');

                    $('#house_position').removeAttr('required');

                    $('#locality').removeAttr('required');

                    $("#house_typ").hide();

                } else if (rent_typ == 'House & Building') {

                    $("#house_typ").show();

                    $("#local_pos").show();

                    $("#house_type").attr('required', 'required');

                    $("#house_position").attr('required', 'required');

                    $("#locality").attr('required', 'required');

                    $('#machine_type').removeAttr('required');

                    $("#machine_typ").hide();

                } else if (rent_typ == '') {

                    $("#house_typ").hide();

                    $("#machine_typ").hide();

                    $("#local_pos").hide();

                    $('#machine_type').removeAttr('required');

                    $('#house_type').removeAttr('required');

                    $('#house_position').removeAttr('required');

                    $('#locality').removeAttr('required');

                }

            });

        });

    <?php } ?>

    <?php if (isset($_GET['id'])) { ?>

        $(document).ready(function() {

            var rent_type_up = $("#rent_type").val();

            if (rent_type_up == "Machine") {

                var m_vl =
                    "<?php echo "<option value='" . $fetch->machine_type . "' selected>" . $fetch->machine_type . "</option>" ?>";
                var lc_lt =
                    "<?php echo "<option value='" . $fetch->locality . "' selected>" . $fetch->locality . "</option>" ?>";

                $("#machine_typ").show();

                $("#machine_type").prepend(m_vl);

                $("#local_pos").show();

                $("#locality").prepend(lc_lt);

                $('#house_type').removeAttr('required');

                $('#house_position').removeAttr('required');

                $('#locality').removeAttr('required');

                $("#house_typ").hide();

                $("#local_pos").hide();

            } else {

                var h_vl =
                    "<?php echo "<option value='" . $fetch->house_type . "' selected>" . $fetch->house_type . "</option>" ?>";

                var h_p =
                    "<?php echo "<option value='" . $fetch->house_position . "' selected>" . $fetch->house_position . "</option>" ?>";

                var lc_lt =
                    "<?php echo "<option value='" . $fetch->locality . "' selected>" . $fetch->locality . "</option>" ?>";

                $("#house_typ").show();

                $("#local_pos").show();

                $("#house_type").prepend(h_vl);

                $("#house_position").prepend(h_p);

                $("#locality").prepend(lc_lt);

                $('#machine_typ').removeAttr('required');

                $("#machine_typ").hide();

            }

            $("#rent_type").change(function() {

                var rn_v = $(this).val();

                var ma_val = '<?php echo $fetch->rent_type ?>';

                if (rn_v == "Machine" && ma_val == "Machine") {

                    var m_vl_u =
                        "<?php echo "<option value='" . $fetch->machine_type . "' selected>" . $fetch->machine_type . "</option>" ?>";

                    $("#machine_typ").show();

                    $("#machine_type").children('option:first').html(m_vl_u);

                    $('#house_type').removeAttr('required');

                    $('#house_position').removeAttr('required');

                    $('#locality').removeAttr('required');

                    $("#house_typ").hide();

                    $("#local_pos").hide();

                } else if (rn_v == "House & Building" && ma_val == "House & Building") {

                    var h_vl_u =
                        "<?php echo "<option value='" . $fetch->house_type . "' selected>" . $fetch->house_type . "</option>" ?>";

                    var h_p_u =
                        "<?php echo "<option value='" . $fetch->house_position . "' selected>" . $fetch->house_position . "</option>" ?>";

                    var lc_lt_u =
                        "<?php echo "<option value='" . $fetch->locality . "' selected>" . $fetch->locality . "</option>" ?>";

                    $("#house_typ").show();

                    $("#local_pos").show();

                    $("#house_type").children('option:first').html(h_vl_u);

                    $("#house_position").children('option:first').html(h_p_u);

                    $("#locality").children('option:first').html(lc_lt_u);

                    $('#machine_typ').removeAttr('required');

                    $("#machine_typ").hide();

                } else if (rn_v == "Machine" && ma_val == "House & Building") {

                    $("#machine_typ").show();

                    $("#machine_type").attr('required', 'required');

                    $('#house_type').removeAttr('required');

                    $('#house_position').removeAttr('required');

                    $('#locality').removeAttr('required');

                    $("#local_pos").hide();

                    $("#house_typ").hide();

                } else if (rn_v == "House & Building" && ma_val == "Machine") {

                    $("#house_typ").show();

                    $("#local_pos").show();

                    $("#house_type").attr('required', 'required');

                    $('#machine_type').removeAttr('required');

                    $("#machine_typ").hide();

                    $("#house_position").attr('required', 'required');

                    $("#locality").attr('required', 'required');

                } else if (rn_v == '') {

                    $("#house_typ").hide();

                    $("#machine_typ").hide();

                    $("#local_pos").hide();

                    $('#machine_type').removeAttr('required');

                    $('#house_type').removeAttr('required');

                    $('#house_position').removeAttr('required');

                    $('#locality').removeAttr('required');

                    // $("#machine_type").children('option:first').remove();

                    // $('#house_type').children('option:first').remove();

                }

            })

        });

    <?php } ?>

    if (window.history.replaceState) {

        history.replaceState(null, null, window.location.href);

    }

    // get date format in rent details page

    $(function() {

        $('#datetimepicker1,#datetimepicker2,#datetimepicker3,#datetimepicker4,#datetimepicker5').datetimepicker({
            format: 'YYYY-MM-DD'
        });

    });

    // Get sub project on change og project in rent request page

    $(document).ready(function() {

        startclock();

        $("#prj_id").change(function() {

            var prj = $(this).val();

            if (prj != "") {

                $.ajax({

                    url: "get_sub_prj.php",

                    data: {
                        p_id: prj
                    },

                    type: 'POST',

                    success: function(response) {

                        var resp = $.trim(response);

                        $("#sub_prj_id").html(resp);

                    }

                });

            } else {

                $("#sub_prj_id").html('<option value="">---Select---</option>');

            }

        });

        //add multiple terms and condition in rent request page

        $("#add_trms").click(function(e) {

            $('#nw_tbl > tbody:last-child').append(

                '<tr>' // need to change closing tag to an opening `<tr>` tag.

                +
                '<td colspan="11"><input type="text" name="terms_condtn[]" id="terms_condtn" placeholder="Terms & Conditions" autocomplete="off" class="form-control" value="" required></td>'

                +
                '<td> <button type="button" class="btn btn-danger btn-xs" id="rmv"><strong>X</strong></button></td>'

                +
                '</tr>');

        });



        $("#nw_tbl").on("click", "#rmv", function() {

            $(this).closest("tr").remove();

        });

        //rent approval required validation

        $("#rentaprvl").click(function() {

            var prj_type = $("#prj_type").val();

            var rent_type = $("#rent_type").val();

            var purpose = $("#purpose").val();

            var prj_id = $("#prj_id").val();
            var org_id = $("#org_name").val();
            var sub_prj_id = $("#sub_prj_id").val();

            var rate = $("#rate").val();

            var mode = $("#mode").val();

            var owner_id = $("#owner_id").val();

            var terms_condtn = $("#terms_condtn").val();

            var machine_type = $("#machine_type").val();

            var house_type = $("#house_type").val();

            var house_position = $("#house_position").val();


            //14-10-26 start
            var plot_no = $("#plot_no").val();
            var pin = $("#pin").val();
            var location_val = $("#location").val();
            var city = $("#city").val();
            var state = $("#state").val();
            var land_mark = $("#land_mark").val();
            var owner_property_address = $("#owner_property_address").val();
            //14-10-26 end

            //var locality = $("#locality").val();

            if (prj_type == '') {

                $("#prj_typemsg").html("! Select Project Type.");

                $("#errorprj_type").show().delay(6000).fadeOut();

                $('#prj_type').css("border", "1px solid #ec1313");

                $('#prj_type').focus();

                return false;

            } else if (rent_type == '') {

                $("#rent_typemsg").html("! Select Rent Type.");

                $("#errorrent_type").show().delay(6000).fadeOut();

                $('#rent_type').css("border", "1px solid #ec1313");

                $('#rent_type').focus();

                return false;

            } else if (purpose == '') {

                $("#purposemsg").html("! Select Rent Purpose.");

                $("#errorpurpose").show().delay(6000).fadeOut();

                $('#purpose').css("border", "1px solid #ec1313");

                $('#purpose').focus();

                return false;

            } else if (prj_id == '') {

                $("#prj_idmsg").html("! Select Project.");

                $("#errorprj_id").show().delay(6000).fadeOut();

                $('#prj_id').css("border", "1px solid #ec1313");

                $('#prj_id').focus();

                return false;

            } else if (org_id == '') {

                $("#orgmsg").html("! Select Organisation.");

                $("#errororg").show().delay(6000).fadeOut();

                $('#org_name').css("border", "1px solid #ec1313");

                $('#org_name').focus();

                return false;

            } else if (sub_prj_id == '') {

                $("#sub_prj_idmsg").html("! Select Sub Project.");

                $("#errorsub_prj_id").show().delay(6000).fadeOut();

                $('#sub_prj_id').css("border", "1px solid #ec1313");

                $('#sub_prj_id').focus();

                return false;

            } else if (rate == '') {

                $("#ratemsg").html("! Enter Rent Rate.");

                $("#errorrate").show().delay(6000).fadeOut();

                $('#rate').css("border", "1px solid #ec1313");

                $('#rate').focus();

                return false;

            } else if (mode == '') {

                $("#modemsg").html("! Select Payment Mode.");

                $("#errormode").show().delay(6000).fadeOut();

                $('#mode').css("border", "1px solid #ec1313");

                $('#mode').focus();

                return false;

            } else if (owner_id == '') {

                $("#ownermsg").html("! Select Owner Name.");

                $("#errorowner").show().delay(6000).fadeOut();

                $('#owner_id').css("border", "1px solid #ec1313");

                $('#owner_id').focus();

                return false;

            } else if (rent_type == 'Machine' && machine_type == '') {

                $("#machine_typemsg").html("! Select Machine Type.");

                $("#errormachine_type").show().delay(6000).fadeOut();

                $('#machine_type').css("border", "1px solid #ec1313");

                $('#machine_type').focus();

                return false;

            } else if (rent_type == 'House & Building' && house_type == '') {

                $("#house_typemsg").html("! Select House Type.");

                $("#errorhouse_type").show().delay(6000).fadeOut();

                $('#house_type').css("border", "1px solid #ec1313");

                $('#house_type').focus();

                return false;

            } else if (rent_type == 'House & Building' && house_position == '') {

                $("#house_positionmsg").html("! Select House Type.");

                $("#errorhouse_position").show().delay(6000).fadeOut();

                $('#house_position').css("border", "1px solid #ec1313");

                $('#house_position').focus();

                return false;

            } else if (rent_type == 'House & Building' && locality == '') {

                $("#localitymsg").html("! Select Locality.");

                $("#errorlocality").show().delay(6000).fadeOut();

                $('#locality').css("border", "1px solid #ec1313");

                $('#locality').focus();

                return false;

            } else if (terms_condtn == '') {

                $("#terms_condtnmsg").html("! Add Terms And Conditions.");

                $("#errorterms_condtn").show().delay(6000).fadeOut();

                $('#terms_condtn').css("border", "1px solid #ec1313");

                $('#terms_condtn').focus();

                return false;

            } else {

                return true;

            }

        });

        //rent details required validation
        function showRentFieldError(fieldId, message) {
            $("#" + fieldId + "msg").html(message);
            $("#error" + fieldId).show().delay(6000).fadeOut();
            $("#" + fieldId).css("border", "1px solid #ec1313");
        }

        $("#rent_start_dt, #rent_end_dt, #pymnt_dt").on("change dp.change", function() {
            var id = $(this).attr("id");
            $("#" + id).css("border", "");
            $("#error" + id).hide();

            var rent_start_dt = $.trim($("#rent_start_dt").val() || "");
            var rent_end_dt = $.trim($("#rent_end_dt").val() || "");
            var pymnt_dt = $.trim($("#pymnt_dt").val() || "");
            var pay_mode = $.trim($("#pay_mode").val() || "");
            var todayStr = RentDateValidator.getTodayYmd();

            if (id === "rent_start_dt" && rent_start_dt !== "") {
                var s = RentDateValidator.parseYmd(rent_start_dt);
                if (!s) {
                    showRentFieldError("rent_start_dt", "! Invalid Rent Start Date format (YYYY-MM-DD).");
                    return;
                }
            }
            if ((id === "rent_start_dt" || id === "rent_end_dt") && rent_end_dt !== "") {
                var e = RentDateValidator.parseYmd(rent_end_dt);
                var t2 = RentDateValidator.parseYmd(todayStr);
                if (!e) {
                    showRentFieldError("rent_end_dt", "! Invalid Rent End Date format (YYYY-MM-DD).");
                    return;
                }
                if (e < t2) {
                    showRentFieldError("rent_end_dt", "! Rent End Date cannot be in the past.");
                    return;
                }
                if (rent_start_dt !== "" && rent_start_dt >= rent_end_dt) {
                    showRentFieldError("rent_end_dt", "! Rent End Date must be after Rent Start Date.");
                    return;
                }
            }
            if (pymnt_dt !== "" && rent_start_dt !== "" && rent_end_dt !== "") {
                var dateErr = RentDateValidator.validate({
                    rentStartDt: rent_start_dt,
                    rentEndDt: rent_end_dt,
                    pymntDt: pymnt_dt,
                    payMode: pay_mode
                });
                if (dateErr) {
                    showRentFieldError(dateErr.field, dateErr.message);
                }
            }
        });

        $("#rentdtls").click(function() {


            function validatePAN(pan) {
                const panPattern = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;
                return panPattern.test(pan);
            }

            function validateADHAR(adhar) {
                const adharPattern = /^\d{12}$/;
                return adharPattern.test(adhar);
            }

            $("#org_id, #projectj_id, #sp_id, #req_no, #owner_id, #rent_start_dt, #rent_end_dt, #sd_amount, #shape, #pymnt_dt, #due_dt, #rent_place, #increment, #agrmnt_no, #agrmnt_dt, #agrmnt_attach, #pan_no, #pan_attach, #aadhar_no, #aadhar_attach, #terms_condtn").css("border", "");

            var org_id = $("#org_id").val();

            var prj_id = $("#projectj_id").val();

            var sp_id = $("#sp_id").val();

            var req_no = $("#req_no").val();

            var owner_id = $("#owner_id").val();

            var rent_start_dt = $.trim($("#rent_start_dt").val() || "");

            var rent_end_dt = $.trim($("#rent_end_dt").val() || "");

            var sd_amount = $("#sd_amount").val();

            var shape = $("#shape").val();

            var pymnt_dt = $.trim($("#pymnt_dt").val() || "");

            var due_dt = $("#due_dt").val();

            var rent_place = $("#rent_place").val();

            var increment = $("#increment").val();

            var agrmnt_no = $("#agrmnt_no").val();

            var agrmnt_dt = $("#agrmnt_dt").val();

            var terms_condtn = $("#terms_condtn").val();
            var pay_mode = $.trim($("#pay_mode").val() || "");

            var todayStr = RentDateValidator.getTodayYmd();
            var parsedStart = RentDateValidator.parseYmd(rent_start_dt);
            var parsedEnd = RentDateValidator.parseYmd(rent_end_dt);
            var parsedToday = RentDateValidator.parseYmd(todayStr);

            <?php if (!isset($_GET['id'])) { ?>

                var agrmnt_attach = $("#agrmnt_attach").val();

            <?php } ?>

            var pan_no = $("#pan_no").val();

            <?php if (!isset($_GET['id'])) { ?>

                var pan_attach = $("#pan_attach").val();

            <?php } ?>
            var adhar_no = $("#aadhar_no").val();

            <?php if (!isset($_GET['id'])) { ?>

                var adhar_attach = $("#aadhar_attach").val();

            <?php } ?>

            if (org_id == '') {

                $("#org_idmsg").html("! Select Organisation.");

                $("#errororg_id").show().delay(6000).fadeOut();

                $('#org_id').css("border", "1px solid #ec1313");

                $('#org_id').focus();

                return false;

            } else if (prj_id == '') {

                $("#prj_idmsg").html("! Select Project.");

                $("#errorprj_id").show().delay(6000).fadeOut();

                $('#projectj_id').css("border", "1px solid #ec1313");

                $('#projectj_id').focus();

                return false;

            } else if (sp_id == '') {

                $("#sp_idmsg").html("! Select Sub Project.");

                $("#errorsp_id").show().delay(6000).fadeOut();

                $('#sp_id').css("border", "1px solid #ec1313");

                $('#sp_id').focus();

                return false;

            } else if (req_no == '') {

                $("#req_nomsg").html("! Select Req No.");

                $("#errorreq_no").show().delay(6000).fadeOut();

                $('#req_no').css("border", "1px solid #ec1313");

                $('#req_no').focus();

                return false;

            } else if (owner_id == '') {

                $("#owner_idmsg").html("! Select Owner.");

                $("#errorowner_id").show().delay(6000).fadeOut();

                $('#owner_id').css("border", "1px solid #ec1313");

                $('#owner_id').focus();

                return false;

            } else if (rent_start_dt == '') {

                showRentFieldError("rent_start_dt", "! Select Rent Start Date.");

                $('#rent_start_dt').focus();

                return false;

            } else if (!parsedStart) {

                showRentFieldError("rent_start_dt", "! Invalid Rent Start Date format (YYYY-MM-DD).");

                $('#rent_start_dt').focus();

                return false;

            } else if (rent_end_dt == '') {

                showRentFieldError("rent_end_dt", "! Select Rent End Date.");

                $('#rent_end_dt').focus();

                return false;

            } else if (!parsedEnd) {

                showRentFieldError("rent_end_dt", "! Invalid Rent End Date format (YYYY-MM-DD).");

                $('#rent_end_dt').focus();

                return false;

            } else if (parsedEnd < parsedToday) {

                showRentFieldError("rent_end_dt", "! Rent End Date cannot be in the past.");

                $('#rent_end_dt').focus();

                return false;

            } else if (parsedStart >= parsedEnd) {

                showRentFieldError("rent_end_dt", "! Rent End Date must be after Rent Start Date.");

                $('#rent_end_dt').focus();

                return false;

            } else if (sd_amount == '') {

                $("#sd_amountmsg").html("! Enter SD Amount.");

                $("#errorsd_amount").show().delay(6000).fadeOut();

                $('#sd_amount').css("border", "1px solid #ec1313");

                $('#sd_amount').focus();

                return false;

            } else if (shape == '') {

                $("#shapemsg").html("! Enter Shape.");

                $("#errorshape").show().delay(6000).fadeOut();

                $('#shape').css("border", "1px solid #ec1313");

                $('#shape').focus();

                return false;

            } else if (RentDateValidator.validate({
                    rentStartDt: rent_start_dt,
                    rentEndDt: rent_end_dt,
                    pymntDt: pymnt_dt,
                    payMode: pay_mode
                })) {

                var dateErr = RentDateValidator.validate({
                    rentStartDt: rent_start_dt,
                    rentEndDt: rent_end_dt,
                    pymntDt: pymnt_dt,
                    payMode: pay_mode
                });
                showRentFieldError(dateErr.field, dateErr.message);
                $('#' + dateErr.field).focus();
                return false;

            } else if (due_dt == '') {

                $("#due_dtmsg").html("! Select Due Date.");

                $("#errordue_dt").show().delay(6000).fadeOut();

                $('#due_dt').css("border", "1px solid #ec1313");

                $('#due_dt').focus();

                return false;

            } else if (rent_place == '') {

                $("#rent_placemsg").html("! Enter Place.");

                $("#errorrent_place").show().delay(6000).fadeOut();

                $('#rent_place').css("border", "1px solid #ec1313");

                $('#rent_place').focus();

                return false;

            } else if (increment == '') {

                $("#incrementmsg").html("! Enter Increment.");

                $("#errorincrement").show().delay(6000).fadeOut();

                $('#increment').css("border", "1px solid #ec1313");

                $('#increment').focus();

                return false;

            } else if (agrmnt_no == '') {

                $("#agrmnt_nomsg").html("! Enter Rent Agreement No.");

                $("#erroragrmnt_no").show().delay(6000).fadeOut();

                $('#agrmnt_no').css("border", "1px solid #ec1313");

                $('#agrmnt_no').focus();

                return false;

            } else if (agrmnt_dt == '') {

                $("#agrmnt_dtmsg").html("! Select Agreement Date.");

                $("#erroragrmnt_dt").show().delay(6000).fadeOut();

                $('#agrmnt_dt').css("border", "1px solid #ec1313");

                $('#agrmnt_dt').focus();

                return false;

            }

            <?php if (!isset($_GET['id'])) { ?>

                else if (agrmnt_attach == '') {

                    $("#agrmnt_attachmsg").html("! Select Agreement Attach.");

                    $("#erroragrmnt_attach").show().delay(6000).fadeOut();

                    $('#agrmnt_attach').css("border", "1px solid #ec1313");

                    $('#agrmnt_attach').focus();

                    return false;

                }

            <?php } ?>

            else if (pan_no == '' || !validatePAN(pan_no)) {

                $("#pan_nomsg").html("! Invalid Pan Number Format.");

                $("#errorpan_no").show().delay(6000).fadeOut();

                $('#pan_no').css("border", "1px solid #ec1313");

                $('#pan_no').focus();

                return false;

            }

            <?php if (!isset($_GET['id'])) { ?>

                else if (pan_attach == '') {

                    $("#pan_attachmsg").html("! Select Pan Attach.");

                    $("#errorpan_attach").show().delay(6000).fadeOut();

                    $('#pan_attach').css("border", "1px solid #ec1313");

                    $('#pan_attach').focus();

                    return false;

                }

            <?php } ?>

            else if (adhar_no == '' || !validateADHAR(adhar_no)) {

                $("#adhar_nomsg").html("! Invalid Adhar Number Format.");

                $("#erroraad_no").show().delay(6000).fadeOut();

                $('#aadhar_no').css("border", "1px solid #ec1313");

                $('#aadhar_no').focus();

                return false;

            }

            <?php if (!isset($_GET['id'])) { ?>

                else if (adhar_attach == '') {

                    $("#aadh_attachmsg").html("! Select Adhar Attach.");

                    $("#erroraadh_attach").show().delay(6000).fadeOut();

                    $('#aadhar_attach').css("border", "1px solid #ec1313");

                    $('#aadhar_attach').focus();

                    return false;

                }

            <?php } ?>

            else if (terms_condtn == '') {

                $("#terms_condtnmsg").html("! Add Terms And Conditions.");

                $("#errorterms_condtn").show().delay(6000).fadeOut();

                $('#terms_condtn').css("border", "1px solid #ec1313");

                $('#terms_condtn').focus();

                return false;

            } else {

                return true;

            }

        });

        // get sub project while changing project id in rent details page

        $("#projectj_id").change(function() {

            var prj = $(this).val();

            if (prj != "") {

                $.ajax({

                    url: "get_sub_prj.php",

                    data: {
                        p_id: prj
                    },

                    type: 'POST',

                    success: function(response) {

                        var resp = $.trim(response);

                        $("#sp_id").html(resp);

                    }

                });

            } else {

                $("#sp_id").html('<option value="">---Select---</option>');

            }



            $("#req_no").html('<option value="">---Select---</option>');

            $("#req_bind").html('');

        });

        // get Request number while changing project id in rent details page

        $("#projectj_id").change(function() {

            var prj = $(this).val();

            var sub_prj = '';

            if (prj != "") {

                $.ajax({

                    url: "get_req_no.php",

                    data: {
                        prj_id: prj,
                        sp_id: sub_prj
                    },

                    type: 'POST',

                    success: function(response) {

                        var resp = $.trim(response);

                        $("#req_no").html(resp);

                    }

                });

            } else {

                $("#req_no").html('<option value="">---Select---</option>');

            }

            $("#req_bind").html('');

        });

        // get Request number while changing sub project id in rent details page

        $("#sp_id").change(function() {

            var sub_prj = $(this).val();

            var prj = $("#projectj_id").val();

            if (sub_prj != "") {

                $.ajax({

                    url: "get_req_no.php",

                    data: {
                        sp_id: sub_prj,
                        prj_id: prj
                    },

                    type: 'POST',

                    success: function(response) {

                        var resp = $.trim(response);

                        $("#req_no").html(resp);

                    }

                });

            } else {

                $("#req_no").html('<option value="">---Select---</option>');

            }

            $("#req_bind").html('');

        });

        $("#prj_id").change(function() {

            var prj = $(this).val();

            if (prj != "") {

                $.ajax({

                    url: "get_organisation.php",

                    data: {
                        p_id: prj
                    },

                    type: 'POST',

                    success: function(response) {

                        var resp = $.trim(response);
                        $("#org_name").html(resp);
                    }

                });

            }

        });

        //add multiple terms and condition in rent details section

        $("#add_terms").click(function(e) {

            $('#nw_tbl > tbody:last-child').append(

                '<tr>' // need to change closing tag to an opening `<tr>` tag.

                +
                '<td colspan="11"><input type="text" name="terms_condtn[]" id="terms_condtn" placeholder="Terms & Conditions" autocomplete="off" class="form-control" value="" required></td>'

                +
                '<td> <button type="button" class="btn btn-danger btn-xs" id="rmv"><strong>X</strong></button></td>'

                +
                '</tr>');

        });

        $("#nw_tbl").on("click", "#rmv", function() {

            $(this).closest("tr").remove();

        });

        // get request details on change of req number in rent details page

        $("#req_no").change(function() {

            var req = $(this).val();

            if (req != "") {

                $.ajax({

                    url: "get_req_no.php",

                    data: {
                        req_n: req
                    },

                    type: 'POST',

                    success: function(response) {

                        var resp = $.trim(response);

                        $("#req_bind").html(resp);

                    }

                });

            } else {

                $("#req_bind").html('');

            }

        });

        // Get owner details on chnage of owner details in rent details

        $("#owner_id").change(function() {

            var c_id = $(this).val();

            if (c_id != "") {

                $.ajax({

                    url: "get_owner_dtls.php",

                    data: {
                        cmpny: c_id
                    },

                    type: 'POST',

                    success: function(response) {

                        var resp = $.trim(response);

                        $("#ownr_bind").html(resp);

                    }

                });

            } else {

                $("#ownr_bind").html('');

            }

        });

    });

    // function for numeric and decimal valution.

    function isNumber(evt) {

        var charCode = (evt.which) ? evt.which : evt.keyCode;

        if (charCode != 46 && charCode > 31

            &&
            (charCode < 48 || charCode > 57))

            return false;



        return true;

    }
</script>