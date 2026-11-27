
    // Form Validation
    $(document).ready(function(){
        var allowedFormats = ['doc', 'jpg', 'jpeg', 'png', 'pdf'];
        $("#cstmrsbmt").click(function(){
          
            var salutation = $("#salutation").val();
            var prmcontact = $("#prmcontact").val();        
            var companynm = $("#companynm").val();  
            var cusmail = $("#cusmail").val(); 
            var workph = $("#workph").val();
            var dsgntn = $("#dsgntn").val();
            var dprtmnt = $("#dprtmnt").val();                          
            var website = $("#website").val();    
            var gsttreat = $("#gsttreat").val(); 
            var gstin = $("#gstin").val();                      
            var pan = $("#pan").val();
            var supplyplace = $("#supplyplace").val();
            var bilattn = $("#bilattn").val();
            var bilcntry = $("#bilcntry").val();
            var biladd = $("#biladd").val();            
            var bilcity = $("#bilcity").val();
            var bilstate = $("#bilstate").val();
            var bilzip = $("#bilzip").val();
            var bilphone = $("#bilphone").val();
            var bilfax = $("#bilfax").val();
            var shpattn = $("#shpattn").val();
            var shpcntry = $("#shpcntry").val();
            var shpadd = $("#shpadd").val();
            var shpcity = $("#shpcity").val();
            var shpstate = $("#shpstate").val();
            var shpzip = $("#shpzip").val();
            var shpphone = $("#shpphone").val();
            var shpfax = $('#shpfax').val();
            var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            var regex = /([A-Z]){5}([0-9]){4}([A-Z]){1}$/;
            var isValidZip = /^[1-9]{1}[0-9]{2}\s{0,1}[0-9]{3}$/gm;
            
            // Checking for Blank Fields.
            if (salutation == '') {
                $("#salutationmsg").html("! Select the Salutation");
                $("#errorsalutation").show().delay(6000).fadeOut();
                $('#salutation').css("border", "1px solid #ec1313");
                $('#salutation').focus();
                return false;
            }
            else if (prmcontact == '') {
                $("#prmcontactmsg").html("! Mention The Supplier Name");
                $("#errorprmcontact").show().delay(6000).fadeOut();
                $('#prmcontact').css("border", "1px solid #ec1313");
                $('#prmcontact').focus();
                return false;
            }else if (!isNaN(prmcontact)) {
                $("#prmcontactmsg").html("! The Primary Contact Name should be in letters");
                $("#errorprmcontact").show().delay(6000).fadeOut();
                $('#prmcontact').css("border", "1px solid #ec1313");
                $('#prmcontact').focus();
                return false;
            } 
            else if (companynm == '') {
                $("#companynmmsg").html("! Mention The Company Name");
                $("#errorcompanynm").show().delay(6000).fadeOut();
                $('#companynm').css("border", "1px solid #ec1313");
                $('#companynm').focus();
                return false;
            }
            else if (cusmail == '') {
                $("#cusmailmsg").html("! Mention The email");
                $("#errorcusmail").show().delay(6000).fadeOut();
                $('#cusmail').css("border", "1px solid #ec1313");
                $('#cusmail').focus();
                return false;
            }else if (!re.test(cusmail)) {
                $("#cusmailmsg").html("! invalid email id");
                $("#errorcusmail").show().delay(6000).fadeOut();
                $('#cusmail').css("border", "1px solid #ec1313");
                $('#cusmail').focus();
                return false;
            }
            else if (workph == '') {
                $("#workphmmsg").html("!Provide The Work Phone Number");
                $("#errorworkph").show().delay(6000).fadeOut();
                $('#workph').css("border", "1px solid #ec1313");
                $('#workph').focus();
                return false;
            }else if (isNaN(workph)) {
                $("#workphmmsg").html("!The Work Phone Number should be in digits only");
                $("#errorworkph").show().delay(6000).fadeOut();
                $('#workph').css("border", "1px solid #ec1313");
                $('#workph').focus();
                return false;
            }
            else if (dsgntn == '') {
                $("#dsgntnmsg").html("!Provide The designation");
                $("#errordsgntn").show().delay(6000).fadeOut();
                $('#dsgntn').css("border", "1px solid #ec1313");
                $('#dsgntn').focus();
                return false;
            }
            else if (dprtmnt == '') {
                $("#dprtmntmsg").html("!Provide The department");
                $("#errordprtmnt").show().delay(6000).fadeOut();
                $('#dprtmnt').css("border", "1px solid #ec1313");
                $('#dprtmnt').focus();
                return false;
            }
            else if (website == '') {
                $("#websitemsg").html("!Mentions The Website");
                $("#errorwebsite").show().delay(6000).fadeOut();
                $('#website').css("border", "1px solid #ec1313");
                $('#website').focus();
                return false;
            }
            else if (gsttreat == '') {
                $("#gsttreatmsg").html("!Select The GST Treatment");
                $("#errorgsttreat").show().delay(6000).fadeOut();
                $('#gsttreat').css("border", "1px solid #ec1313");
                $('#gsttreat').focus();
                return false;
            } 
            else if (supplyplace == '') {
                $("#supplyplacemsg").html("!Select The supply place");
                $("#errorsupplyplace").show().delay(6000).fadeOut();
                $('#supplyplace').css("border", "1px solid #ec1313");
                $('#supplyplace').focus();
                return false;
            } 
            else if (gstin == '') {
                $("#gstinvalmsg").html("!Please Enter GSTIN / UIN");
                $("#errorgstinval").show().delay(6000).fadeOut();
                $('#gstinval').css("border", "1px solid #ec1313");
                $('#gstinval').focus();
                return false;
            }
            else if (pan == '') {
                $("#panmsg").html("!Mention the PAN");
                $("#errorpan").show().delay(6000).fadeOut();
                $('#pan').css("border", "1px solid #ec1313");
                $('#pan').focus();
                return false;
            } else if (!regex.test(pan)) {
                $("#panmsg").html("!Incorrect PAN");
                $("#errorpan").show().delay(6000).fadeOut();
                $('#pan').css("border", "1px solid #ec1313");
                $('#pan').focus();
                return false;
            }
            else if (bilattn == '') {
                $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #supplyplace').css("border", "1px solid #D3D3D3");
                alert("Please Move to next Tab!");
                $("#bilattnmsg").html("!Mention The Billing Attention");
                $("#errorbilattn").show().delay(6000).fadeOut();
                $('#bilattn').css("border", "1px solid #ec1313");
                $('#bilattn').focus();
                return false;
            }
            else if (bilcntry == '') {
                $("#bilcntrynmsg").html("!Mention The Billing Country Name");
                $("#errorbilcntry").show().delay(6000).fadeOut();
                $('#bilcntry').css("border", "1px solid #ec1313");
                $('#bilcntry').focus();
                return false;
            }
            else if (biladd == '') {
                $("#biladdmsg").html("!Mention The Billing Address");
                $("#errorbiladd").show().delay(6000).fadeOut();
                $('#biladd').css("border", "1px solid #ec1313");
                $('#biladd').focus();
                return false;
            }
            else if (bilcity == '') {
                $("#bilcitymsg").html("!Mention The Billing City");
                $("#errorbilcity").show().delay(6000).fadeOut();
                $('#bilcity').css("border", "1px solid #ec1313");
                $('#bilcity').focus();
                return false;
            }
            else if (bilstate == '') {
                $("#bilstatemsg").html("!Mention The Billing State");
                $("#errorbilstate").show().delay(6000).fadeOut();
                $('#bilstate').css("border", "1px solid #ec1313");
                $('#bilstate').focus();
                return false;
            }
            else if (bilzip == '') {
                $("#bilzipmsg").html("!Mention The Zip Code");
                $("#errorbilzip").show().delay(6000).fadeOut();
                $('#bilzip').css("border", "1px solid #ec1313");
                $('#bilzip').focus();
                return false;
            }else if (!isValidZip.test(bilzip)) {
                $("#bilzipmsg").html("!Write The Correct Zip Code.It should Be Six Digits");
                $("#errorbilzip").show().delay(6000).fadeOut();
                $('#bilzip').css("border", "1px solid #ec1313");
                $('#bilzip').focus();
                return false;
            }
            else if (bilphone == '') {
                $("#bilphonemsg").html("!Mention The Billing Phone Number");
                $("#errorbilphone").show().delay(6000).fadeOut();
                $('#bilphone').css("border", "1px solid #ec1313");
                $('#bilphone').focus();
                return false;
            } else if (isNaN(bilphone)) {
                $("#bilphonemsg").html("!The Phone Number should be in digits only");
                $("#errorbilphone").show().delay(6000).fadeOut();
                $('#bilphone').css("border", "1px solid #ec1313");
                $('#bilphone').focus();
                return false;
            }
            else if (bilfax == '') {
                $("#bilfaxmsg").html("!Mention The Billing Fax Number");
                $("#errorbilfax").show().delay(6000).fadeOut();
                $('#bilfax').css("border", "1px solid #ec1313");
                $('#bilfax').focus();
                return false;
            } else if (isNaN(bilphone)) {
                $("#bilfaxmsg").html("!The Fax Number should be in digits only");
                $("#errorbilfax").show().delay(6000).fadeOut();
                $('#bilfax').css("border", "1px solid #ec1313");
                $('#bilfax').focus();
                return false;
            }
            else if (shpattn == '') {
                $('#shpattn').focus();
                $("#shpattnmsg").html("!Mention The Shipping Attention");
                $("#errorshpattn").show().delay(6000).fadeOut();
                $('#shpattn').css("border", "1px solid #ec1313");
                $('#shpattn').focus();
                return false;
            }
            else if (shpcntry == '') {
                $('#shpcntry').focus();
                $("#shpcntrymsg").html("!Mention The Shipping Country");
                $("#errorshpcntry").show().delay(6000).fadeOut();
                $('#shpcntry').css("border", "1px solid #ec1313");
                $('#shpcntry').focus();
                return false;
            }
            else if (shpadd == '') {
                $('#shpadd').focus();
                $("#shpaddmsg").html("!Mention The Shipping Address");
                $("#errorshpadd").show().delay(6000).fadeOut();
                $('#shpadd').css("border", "1px solid #ec1313");
                $('#shpadd').focus();
                return false;
            }
            else if (shpcity == '') {
                $('#shpcity').focus();
                $("#shpcitymsg").html("!Mention The Shipping City");
                $("#errorshpcity").show().delay(6000).fadeOut();
                $('#shpcity').css("border", "1px solid #ec1313");
                $('#shpcity').focus();
                return false;
            }
            else if (shpstate == '') {
                $('#shpstate').focus();
                $("#shpstatemsg").html("!Mention The Shipping State!");
                $("#errorshpstate").show().delay(6000).fadeOut();
                $('#shpstate').css("border", "1px solid #ec1313");
                $('#shpstate').focus();
                return false;
            } 
            else if (shpzip == '') {
                $('#shpzip').focus();
                $("#shpzipmsg").html("!MWrite The Correct Zip Code.It should Be Six Digits");
                $("#errorshpzip").show().delay(6000).fadeOut();
                $('#shpzip').css("border", "1px solid #ec1313");
                $('#shpzip').focus();
                return false;
            }
            else if (shpphone == '') {
                $('#shpphone').focus();
                $("#shpphonemsg").html("!Mention The Shipping Phone Number");
                $("#errorshpphone").show().delay(6000).fadeOut();
                $('#shpphone').css("border", "1px solid #ec1313");
                $('#shpphone').focus();
                return false;
            }
            else if (shpphone == '') {
                $('#shpfax').focus();
                $("#shpfaxemsg").html("!Mention The Shipping Fax");
                $("#errorshpfax").show().delay(6000).fadeOut();
                $('#shpfax').css("border", "1px solid #ec1313");
                $('#shpfax').focus();
                return false;
            }
            else {
                return true;
            }
        });
    }); 

    $(document).ready(function(){
        $("input[type='radio']").change(function(){
            if($(this).val()=="Tax Exempt"){
            $("#exmrsn").attr("required",true);
            $("#showReason").show();
            }
            else {
            $("#showReason").hide();
            }
        });
    });

    $(document).ready(function() {
        var max_fields      = 7; 
        var wrapper         = $(".input_fields_wrap");
        var add_button      = $(".add_field_button");
    
        var x = 1; 
        $(add_button).click(function(e){ 
            e.preventDefault();
            if(x < max_fields){ 
                x++; 
            $(wrapper).append('<div class="col-lg-12" id="append"> <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">   <div class="form-group"> <input type="text" class="form-control" name="other_name[]" id="other_name"  placeholder="Enter Name" autocomplete="off"> </div>   </div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"> <input type="file" class="form-control" name="other_attach[]" id="other_attach" placeholder="Mention GSTIN/UIN" autocomplete="off"></div></div><button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button> </div>'); //add input box
        }
        });
    
        $(wrapper).on("click",".remove_field", function(e){ 
            e.preventDefault(); 
        $(this).parent('#append').remove(); x--;
        });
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
    //form validation end
    