//mng customer listing page

$(document).ready(function() {
    startclock();
});
function tabfunction(val) {
    document.getElementById('currentstatus').value = val;
}
$('#filter').click(function() { //for filter
    if ($('#currentstatus').val() == '') {
        var currentstatus = 10;
    } else {
        var currentstatus = $('#currentstatus').val();
    }
    var from_date = $('#from_date').val();
    var to_date = $('#to_date').val();
    var prmcontnm = $('#prmcontnm').val();
    var companynm = $('#companynm').val();
    var subtypenm = $('#subtypenm').val();
    var workph = $('#workph').val();
    var gsttreat = $('#gsttreat').val();
    var gstin = $('#gstin').val();
    var fullname = $('#fullname').val();
    $.ajax({
        url: "mngcustomerfilter.php",
        method: "POST",
        data: {
            from_date: from_date,
            to_date: to_date,
            prmcontnm: prmcontnm,
            companynm: companynm,
            subtypenm: subtypenm,
            workph: workph,
            gsttreat: gsttreat,
            gstin: gstin,
            fullname: fullname,
            currentstatus: currentstatus,

        },
        success: function(response) {
            if (response == 5) {
                alert('Please Select At least One option');
            } else {
                if (currentstatus == 1) {
                    $("#tab-info-1 #filterdata").html(response);
                    $('#data_Tbl').DataTable({
                        "pagingType": "full_numbers",
                        "searching": false
                    });
                } else if (currentstatus == 0 || currentstatus == 2) {
                    $("#tab-info-2 #filterdata2").html(response);
                    $('#data_Tbl1').DataTable({
                        "pagingType": "full_numbers",
                        "searching": false
                    });
                } else if (currentstatus == 6) {
                    $("#tab-info-3 #filterdata3").html(response);
                    $('#data_Tbl2').DataTable({
                        "pagingType": "full_numbers",
                        "searching": false
                    });
                } else if (currentstatus == 10) {
                    $("#tab-info-4 #filterdata4").html(response);
                    $('#data_Tbl3').DataTable({
                        "pagingType": "full_numbers",
                        "searching": false
                    });
                } else if (currentstatus == 4) {
                    $("#tab-info-5 #filterdata5").html(response);
                    $('#data_Tbl4').DataTable({
                        "pagingType": "full_numbers",
                        "searching": false
                    });
                } else if (currentstatus == 3) {
                    $("#tab-info-6 #filterdata6").html(response);
                    $('#data_Tbl5').DataTable({
                        "pagingType": "full_numbers",
                        "searching": false
                    });
                }
            }
        }
    });
});

//add customer page
// Form Validation
$(document).ready(function() {
    $("#cstmrsbmt").click(function() {
        var group_subtype = $("#group_subtype").val();
        var salutation = $("#salutation").val();
        var prmcontact = $("#prmcontact").val();
        var companynm = $("#companynm").val();
        var cusmail = $("#cusmail").val();
        var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
        var workph = $("#workph").val();
        var dsgntn = $("#dsgntn").val();
        var dprtmnt = $("#dprtmnt").val();
        var gsttreat = $("#gsttreat").val();
        var gstin = $("#gstinvalue").val();
        var pan = $("#pan").val();
        var regex = /([A-Z]){5}([0-9]){4}([A-Z]){1}$/;
        var supplyplace = $("#supplyplace").val();
        var exmrsn = $("#exmrsn").val();
        var bilattn = $("#bilattn").val();
        var bilcntry = $("#bilcntry").val();
        var biladd = $("#biladd").val();
        var bilcity = $("#bilcity").val();
        var bilstate = $("#bilstate").val();
        var bilzip = $("#bilzip").val();
        var isValidZip = /^[1-9]{1}[0-9]{2}\s{0,1}[0-9]{3}$/gm;
        var bilphone = $("#bilphone").val();
        var shpattn = $("#shpattn").val();
        var shpcntry = $("#shpcntry").val();
        var shpadd = $("#shpadd").val();
        var shpcity = $("#shpcity").val();
        var shpstate = $("#shpstate").val();
        var shpzip = $("#shpzip").val();
        var shpphone = $("#shpphone").val();
        var taxprefer = $('#taxprefer:checked').val();
        // Checking for Blank Fields.
        if(group_subtype == '' || prmcontact == ''|| companynm == '' || cusmail == '' || workph == '' || dsgntn == '' || dprtmnt == ''|| gsttreat == '' || supplyplace == '' || bilattn == '' || bilcntry == '' || biladd == '' || bilcity == '' || bilstate == '' || bilzip == '' || bilphone == '' || shpattn == '' || shpcntry == '' || shpadd == '' || shpcity == '' || shpstate == '' || shpzip == '' || shpphone == '' ){
            if (group_subtype == '') {
                $("#group_subtypemsg").html("! Select The Group Sub type For Customer");
                $("#errorgroup_subtype").show().delay(6000).fadeOut();
                $('#group_subtype').css("border", "1px solid #ec1313");
                $("#group_subtype").delay(5000).css("border", "1px solid #ccc");
                $('#group_subtype').focus();
                return false;
            } 
            if (prmcontact == '') {
                $("#prmcontactmsg").html("! Mention The Primary Contact Name");
                $("#errorprmcontact").show().delay(6000).fadeOut();
                $('#prmcontact').css("border", "1px solid #ec1313");
                $("#prmcontact").delay(5000).css("border", "1px solid #ccc");
                $('#prmcontact').focus();
                return false;
            }
            if (prmcontact == '' && !isNaN(prmcontact)) {
                $("#prmcontactmsg").html("! The Primary Contact Name should be in letters");
                $("#errorprmcontact").show().delay(6000).fadeOut();
                $('#prmcontact').css("border", "1px solid #ec1313");
                $("#prmcontact").delay(5000).css("border", "1px solid #ccc");
                $('#prmcontact').focus();
                return false;
            }
            if (companynm == '') {
                $("#companynmmsg").html("! Mention The Company Name");
                $("#errorcompanynm").show().delay(6000).fadeOut();
                $('#companynm').css("border", "1px solid #ec1313");
                $("#companynm").delay(5000).css("border", "1px solid #ccc");
                $('#companynm').focus();
                return false;
            }
            if (cusmail == '') {
                $("#cusmailmsg").html("! Mention The email");
                $("#errorcusmail").show().delay(6000).fadeOut();
                $('#cusmail').css("border", "1px solid #ec1313");
                $("#cusmail").delay(5000).css("border", "1px solid #ccc");
                $('#cusmail').focus();
                return false;
            } 
            if (cusmail != '' && !re.test(cusmail)) {
                $("#cusmailmsg").html("! invalid email id");
                $("#errorcusmail").show().delay(6000).fadeOut();
                $('#cusmail').css("border", "1px solid #ec1313");
                $("#cusmail").delay(5000).css("border", "1px solid #ccc");
                $('#cusmail').focus();
                return false;
            }
            if (workph == '') {
                $("#workphmmsg").html("!Provide The Work Phone Number");
                $("#errorworkph").show().delay(6000).fadeOut();
                $('#workph').css("border", "1px solid #ec1313");
                $("#workph").delay(5000).css("border", "1px solid #ccc");
                $('#workph').focus();
                return false;
            }
            if (workph != '' && isNaN(workph)) {
                $("#workphmmsg").html("!The Work Phone Number should be in digits only");
                $("#errorworkph").show().delay(6000).fadeOut();
                $('#workph').css("border", "1px solid #ec1313");
                $("#workph").delay(5000).css("border", "1px solid #ccc");
                $('#workph').focus();
                return false;
            }
            if (dsgntn == '') {
                $("#dsgntnmsg").html("!Provide The designation");
                $("#errordsgntn").show().delay(6000).fadeOut();
                $('#dsgntn').css("border", "1px solid #ec1313");
                $("#dsgntn").delay(5000).css("border", "1px solid #ccc");
                $('#dsgntn').focus();
                return false;
            }
            if (dprtmnt == '') {
                $("#dprtmntmsg").html("!Provide The department");
                $("#errordprtmnt").show().delay(6000).fadeOut();
                $('#dprtmnt').css("border", "1px solid #ec1313");
                $("#dprtmnt").delay(5000).css("border", "1px solid #ccc");
                $('#dprtmnt').focus();
                return false;
            }
            if (gsttreat == '') {
                $("#gsttreatmsg").html("!Select The GST Treatment");
                $("#errorgsttreat").show().delay(6000).fadeOut();
                $('#gsttreat').css("border", "1px solid #ec1313");
                $("#gsttreat").delay(5000).css("border", "1px solid #ccc");
                $('#gsttreat').focus();
                return false;
            }
            if (gsttreat != 'Unregistered Business' && gstin == '') {
                $("#gstinvalmsg").html("!Please Enter GSTIN / UIN");
                $("#errorgstinval").show().delay(6000).fadeOut();
                $('#gstinval').css("border", "1px solid #ec1313");
                $("#gstinval").delay(5000).css("border", "1px solid #ccc");
                $('#gstinval').focus();
                return false;
            }
            if (supplyplace == '') {
                $("#supplyplacemsg").html("!Select The supply place");
                $("#errorsupplyplace").show().delay(6000).fadeOut();
                $('#supplyplace').css("border", "1px solid #ec1313");
                $("#supplyplace").delay(5000).css("border", "1px solid #ccc");
                $('#supplyplace').focus();
                return false;
            }
            if (exmrsn == '' && taxprefer == "Tax Exempt") {
                $("#exmrsnmsg").html("!Mention The Exemption Reason");
                $("#errorexmrsn").show().delay(6000).fadeOut();
                $('#exmrsn').css("border", "1px solid #ec1313");
                $("#exmrsn").delay(5000).css("border", "1px solid #ccc");
                $('#exmrsn').focus();
                return false;
            }
            if (gsttreat != 'Unregistered Business' && pan == '') {
                $("#panmsg").html("!Mention the PAN");
                $("#errorpan").show().delay(6000).fadeOut();
                $('#pan').css("border", "1px solid #ec1313");
                $("#pan").delay(5000).css("border", "1px solid #ccc");
                $('#pan').focus();
                return false;
            } 
            if (bilattn == '') {
                alert("Please Move to next Tab!");
                $("#bilattnmsg").html("!Mention The Billing Attention");
                $("#errorbilattn").show().delay(6000).fadeOut();
                $('#bilattn').css("border", "1px solid #ec1313");
                $("#bilattn").delay(5000).css("border", "1px solid #ccc");
                $('#bilattn').focus();
                return false;
            }
            if (bilcntry == '') {
                $("#bilcntrynmsg").html("!Mention The Billing Country Name");
                $("#errorbilcntry").show().delay(6000).fadeOut();
                $('#bilcntry').css("border", "1px solid #ec1313");
                $("#bilcntry").delay(5000).css("border", "1px solid #ccc");
                $('#bilcntry').focus();
                return false;
            }
            if (biladd == '') {
                $("#biladdmsg").html("!Mention The Billing Address");
                $("#errorbiladd").show().delay(6000).fadeOut();
                $('#biladd').css("border", "1px solid #ec1313");
                $("#biladd").delay(5000).css("border", "1px solid #ccc");
                $('#biladd').focus();
                return false;
            }
            if (bilcity == '') {
                $("#bilcitymsg").html("!Mention The Billing City");
                $("#errorbilcity").show().delay(6000).fadeOut();
                $('#bilcity').css("border", "1px solid #ec1313");
                $("#bilcity").delay(5000).css("border", "1px solid #ccc");
                $('#bilcity').focus();
                return false;
            }
            if (bilstate == '') {
                $("#bilstatemsg").html("!Mention The Billing State");
                $("#errorbilstate").show().delay(6000).fadeOut();
                $('#bilstate').css("border", "1px solid #ec1313");
                $("#bilstate").delay(5000).css("border", "1px solid #ccc");
                $('#bilstate').focus();
                return false;
            }
            if (bilzip == '') {
                $("#bilzipmsg").html("!Mention The Zip Code");
                $("#errorbilzip").show().delay(6000).fadeOut();
                $('#bilzip').css("border", "1px solid #ec1313");
                $("#bilzip").delay(5000).css("border", "1px solid #ccc");
                $('#bilzip').focus();
                return false;
            }
            if (!isValidZip.test(bilzip)) {
                $("#bilzipmsg").html("!Write The Correct Zip Code.It should Be Six Digits");
                $("#errorbilzip").show().delay(6000).fadeOut();
                $('#bilzip').css("border", "1px solid #ec1313");
                $("#bilzip").delay(5000).css("border", "1px solid #ccc");
                $('#bilzip').focus();
                return false;
            }if (bilphone == '') {
                $("#bilphonemsg").html("!Mention The Billing Phone Number");
                $("#errorbilphone").show().delay(6000).fadeOut();
                $('#bilphone').css("border", "1px solid #ec1313");
                $("#bilphone").delay(5000).css("border", "1px solid #ccc");
                $('#bilphone').focus();
                return false;
            }if (isNaN(bilphone)) {
                $("#bilphonemsg").html("!The Phone Number should be in digits only");
                $("#errorbilphone").show().delay(6000).fadeOut();
                $('#bilphone').css("border", "1px solid #ec1313");
                $("#bilphone").delay(5000).css("border", "1px solid #ccc");
                $('#bilphone').focus();
                return false;
            }if (shpattn == '') {
                $('#shpattn').focus();
                $("#shpattnmsg").html("!Mention The Shipping Attention");
                $("#errorshpattn").show().delay(6000).fadeOut();
                $('#shpattn').css("border", "1px solid #ec1313");
                $("#shpattn").delay(5000).css("border", "1px solid #ccc");
                $('#shpattn').focus();
                return false;
            }if (shpcntry == '') {
                $('#shpcntry').focus();
                $("#shpcntrymsg").html("!Mention The Shipping Country");
                $("#errorshpcntry").show().delay(6000).fadeOut();
                $('#shpcntry').css("border", "1px solid #ec1313");
                $("#shpcntry").delay(5000).css("border", "1px solid #ccc");
                $('#shpcntry').focus();
                return false;
            }if (shpadd == '') {
                $('#shpadd').focus();
                $("#shpaddmsg").html("!Mention The Shipping Address");
                $("#errorshpadd").show().delay(6000).fadeOut();
                $('#shpadd').css("border", "1px solid #ec1313");
                $("#shpadd").delay(5000).css("border", "1px solid #ccc");
                $('#shpadd').focus();
                return false;
            }if (shpcity == '') {
                $('#shpcity').focus();
                $("#shpcitymsg").html("!Mention The Shipping City");
                $("#errorshpcity").show().delay(6000).fadeOut();
                $('#shpcity').css("border", "1px solid #ec1313");
                $("#shpcity").delay(5000).css("border", "1px solid #ccc");
                $('#shpcity').focus();
                return false;
            }if (shpstate == '') {
                $('#shpstate').focus();
                $("#shpstatemsg").html("!Mention The Shipping State!");
                $("#errorshpstate").show().delay(6000).fadeOut();
                $('#shpstate').css("border", "1px solid #ec1313");
                $("#shpstate").delay(5000).css("border", "1px solid #ccc");
                $('#shpstate').focus();
                return false;
            }if (shpzip == '') {
                $('#shpzip').focus();
                $("#shpzipmsg").html("!MWrite The Correct Zip Code.It should Be Six Digits");
                $("#errorshpzip").show().delay(6000).fadeOut();
                $('#shpzip').css("border", "1px solid #ec1313");
                $("#shpzip").delay(5000).css("border", "1px solid #ccc");
                $('#shpzip').focus();
                return false;
            }
            if (shpphone == '') {
                $('#shpphone').focus();
                $("#shpphonemsg").html("!Mention The Shipping Attention");
                $("#errorshpphone").show().delay(6000).fadeOut();
                $('#shpphone').css("border", "1px solid #ec1313");
                $("#shpphone").delay(5000).css("border", "1px solid #ccc");
                $('#shpphone').focus();
                return false;
            } 
        } else {
            document.getElementsByClassName("cstmr").disabled = true;
            $.ajax({
                url: "ajax_mngcustomer_status_updt.php",
                type : "POST",
                dataType : 'json', // data type
                data : $("#customer_form").serialize()+ "&action=submit",
                success : function(result) {
                    document.getElementsByClassName("cstmr").disabled = false;
                    if(result == '2'){
                        alert("Customer Details Already Added ! Gst Number Or phone Number should be Different");
                    }else if(result == '1'){
                        window.location.href = "mngcustomer.php";
                    }
                }
            });
        }
    });
});
$(document).ready(function() {
    $("input[type='radio']").change(function() {
        if ($(this).val() == "Tax Exempt") {
            $("#showReason").show();
        } else {
            $("#showReason").hide();
        }
    });
});

$(document).ready(function() {
    var max_fields = 7; //Maximum input boxes allowed
    var wrapper = $(".input_fields_wrap"); //Fields wrapper
    var add_button = $(".add_field_button"); //Add button ID
    var x = 1; //initlal text box count
    $(add_button).click(function(e) { //on add input button click
        e.preventDefault();
        if (x < max_fields) { //max input box allowed
            x++; //text box increment
            $(wrapper).append('<div class="col-lg-12" id="append"> <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">   <div class="form-group">        <input type="text" class="form-control" name="other_name[]" id="other_name"  placeholder="Enter Name" autocomplete="off"> </div>   </div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"> <input type="file" class="form-control" name="other_attach[]" id="other_attach" placeholder="Mention GSTIN/UIN" autocomplete="off"></div></div><button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button> </div>'); //add input box
        }
    });
    $(wrapper).on("click", ".remove_field", function(e) { //user click on remove text
        e.preventDefault();
        $(this).parent('#append').remove();
        x--;
    })
});
function getShipDtls() {

    var bilattn = document.getElementById("bilattn");
    var shpattn = document.getElementById("shpattn");
    var attn = bilattn.value;
    shpattn.value = attn;

    var bilcntry = document.getElementById("bilcntry");
    var shpcntry = document.getElementById("shpcntry");
    var cntry = bilcntry.value;
    shpcntry.value = cntry;

    var biladd = document.getElementById("biladd");
    var shpadd = document.getElementById("shpadd");
    var addrs = biladd.value;
    shpadd.value = addrs;

    var bilcity = document.getElementById("bilcity");
    var shpcity = document.getElementById("shpcity");
    var city = bilcity.value;
    shpcity.value = city;

    var bilstate = document.getElementById("bilstate");
    var shpstate = document.getElementById("shpstate");
    var state = bilstate.value;
    shpstate.value = state;

    var bilzip = document.getElementById("bilzip");
    var shpzip = document.getElementById("shpzip");
    var zip = bilzip.value;
    shpzip.value = zip;

    var bilphone = document.getElementById("bilphone");
    var shpphone = document.getElementById("shpphone");
    var phone = bilphone.value;
    shpphone.value = phone;

    var bilfax = document.getElementById("bilfax");
    var shpfax = document.getElementById("shpfax");
    var fax = bilfax.value;
    shpfax.value = fax;
}

$(document).ready(function() {
    $('#group_subtype,#salutation,#gsttreat,#supplyplace,#bilcntry,#bilstate,#shpcntry,#shpstate').select2();
    $('.taskTable').DataTable({
        "aaSorting": []
    });
});

function Checkgstin() {
    var gstin = $('#gstinvalue').val();
    if (gstin != "") {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/checkgstinno.php",
            data: {
                gstin: gstin
            },
            type: 'POST',

            success: function(response) {

                $('#gstinval').val(response);
            }
        });
    }
}

// to remove required class from label
$("#gsttreat").change(function(){   // 1st way
    if($('#gsttreat').val() == 'Unregistered Business'){
        $('#gstlabel').removeClass('required');
    }else{
        $('#gstlabel').addClass('required');
    }
});