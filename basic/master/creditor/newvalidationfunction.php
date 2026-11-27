<script type="text/javascript">
  
  $(document).ready(function() {

startclock ();

//rent details required validation

            $("#rentdtls").click(function(){

                const allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'gif'];
                const allowedExtensionsother = ['pdf', 'jpg', 'jpeg', 'xlsx'];
                function validateFileInputother(inputElement){
                    const fileList = inputElement[0].files;
                    const inputId = inputElement.attr('id');
                    const errorMsgId = `error${inputId}`;
                    const errorMsg  = `${inputId}msg`;

                    if ($('#' + errorMsgId).length === 0) {
                        inputElement.after(`<div id="${errorMsgId}" style="display: none;"></div>`);
                    }
                    $('#' + errorMsg).text('');
                    $('#' + errorMsgId).hide();

                     for (let i = 0; i < fileList.length; i++) {
                        const fileName = fileList[i].name;
                        const fileExtension = fileName.split('.').pop().toLowerCase();
                        if (!allowedExtensionsother.includes(fileExtension)) {
                            $('#' + errorMsg).text(`Invalid file type for ${inputId}. Supported formats: PDF, JPG, JPEG, XLSX`);
                            $('#' + errorMsgId).show();

                            inputElement.val(''); // Clear the file input

                            return false;
                        }
                     }
                     return true;
                }
                function validateFileInput(inputElement) {
                    const fileList = inputElement[0].files;
                    const inputId = inputElement.attr('id');
                    const errorMsgId = `error${inputId}`;
                    const errorMsg = `${inputId}msg`;

                    
                    if ($('#' + errorMsgId).length === 0) {
                        inputElement.after(`<div id="${errorMsgId}" style="display: none;"></div>`);
                    }

                    // Clear the previous error message
                    $('#' + errorMsg).text('');
                    $('#' + errorMsgId).hide();

                    for (let i = 0; i < fileList.length; i++) {
                        const fileName = fileList[i].name;
                        const fileExtension = fileName.split('.').pop().toLowerCase();

                        if (!allowedExtensions.includes(fileExtension)) {
                            $('#' + errorMsg).text(`Invalid file type for ${inputId}. Supported formats: PDF, JPG, JPEG, PNG, GIF`);
                            $('#' + errorMsgId).show();

                            inputElement.val(''); // Clear the file input

                            return false;
                        }
                    }
                    return true;
                }



                const isAgreementAttachValid = validateFileInput($('#agrmnt_attach'));
                const isPanAttachValid = validateFileInput($('#pan_attach'));
                const isAadharAttachValid = validateFileInput($('#aadhar_attach'));
                const isOtherAttachValid = validateFileInputother($('#other_attach'));

                if(!isOtherAttachValid){
                    return false;
                }
                if (!isAgreementAttachValid || !isPanAttachValid || !isAadharAttachValid ) {
                    return false;
                }

                var org_id = $("#org_id").val();
                var prj_id = $("#projectj_id").val();  
                var sp_id = $("#sp_id").val(); 

                var req_no = $("#req_no").val(); 

                var owner_id = $("#owner_id").val(); 

                var rent_start_dt = $("#rent_start_dt").val(); 

                var rent_end_dt = $("#rent_end_dt").val(); 

                var sd_amount = $("#sd_amount").val(); 

                var shape  = $("#shape").val(); 

                var pymnt_dt  = $("#pymnt_dt").val(); 

                var due_dt  = $("#due_dt").val(); 

                var rent_place = $("#rent_place").val(); 

                var increment = $("#increment").val(); 

                var agrmnt_no = $("#agrmnt_no").val(); 

                var agrmnt_dt = $("#agrmnt_dt").val();

                var terms_condtn = $("#terms_condtn").val();

                <?php if(!isset($_GET['id'])) {?>

                    var agrmnt_attach     = $("#agrmnt_attach").val(); 

                <?php } ?>

                var pan_no = $("#pan_no").val(); 
                var aadhar_no = $("#aadhar_no").val(); 
                var other_attach = $("#other_attach").val(); 

                <?php if(!isset($_GET['id'])) {?>

                        var pan_attach = $("#pan_attach").val(); 

                <?php } ?>

                

                <?php if(!isset($_GET['id'])) {?>

                        var aadhar_attach = $("#aadhar_attach").val(); 

                <?php } ?>

                
                <?php if(!isset($_GET['id'])) {?>

                        var other_attach = $("#other_attach").val(); 

                <?php } ?>

                if( org_id ==''){

                    $("#org_idmsg").html("! Select Organisation.");

                    $("#errororg_id").show().delay(6000).fadeOut();

                    $('#org_id').css("border","1px solid #ec1313");

                    $('#org_id').focus();

                    return false;

                }else if(prj_id ==''){

                    $("#prj_idmsg").html("! Select Project.");

                    $("#errorprj_id").show().delay(6000).fadeOut();

                    $('#projectj_id').css("border","1px solid #ec1313");

                    $('#projectj_id').focus();

                    return false;

                }else if(sp_id ==''){

                    $("#sp_idmsg").html("! Select Sub Project.");

                    $("#errorsp_id").show().delay(6000).fadeOut();

                    $('#sp_id').css("border","1px solid #ec1313");

                    $('#sp_id').focus();

                    return false;

                }else if(req_no ==''){

                    $("#req_nomsg").html("! Select Req No.");

                    $("#errorreq_no").show().delay(6000).fadeOut();

                    $('#req_no').css("border","1px solid #ec1313");

                    $('#req_no').focus();

                    return false;

                }else if(owner_id =='')
                {

                    $("#owner_idmsg").html("! Select Owner.");

                    $("#errorowner_id").show().delay(6000).fadeOut();

                    $('#owner_id').css("border","1px solid #ec1313");

                    $('#owner_id').focus();

                    return false;

                }else if(rent_start_dt =='')
                {

                    $("#rent_start_dtmsg").html("! Select Rent Start Date.");

                    $("#errorrent_start_dt").show().delay(6000).fadeOut();

                    $('#rent_start_dt').css("border","1px solid #ec1313");

                    $('#rent_start_dt').focus();

                    return false;

                }else if( Date.parse(pymnt_dt) < Date.parse(rent_start_dt))
                {

                    $("#pymnt_dtmsg").html("payment Date should be greater than Rent Start Date");

                    $("#errorpymnt_dt").show().delay(6000).fadeOut();

                    $('#pymnt_dt').css("border","1px solid #ec1313");

                    $('#pymnt_dt').focus();

                    return false;
                }else if(rent_end_dt =='')
                {

                    $("#rent_end_dtmsg").html("! Select Rent End Date.");

                    $("#errorrent_end_dt").show().delay(6000).fadeOut();

                    $('#rent_end_dt').css("border","1px solid #ec1313");

                    $('#rent_end_dt').focus();

                    return false;

                }else if( Date.parse(rent_start_dt) > Date.parse(rent_end_dt)){

                $("#rent_end_dtmsg").html("! Rent End Date should be greater than Rent Start Date");

                $("#errorrent_end_dt").show().delay(6000).fadeOut();

                $('#rent_end_dt').css("border","1px solid #ec1313");

                $('#rent_end_dt').focus();

                return false;

                }else if(sd_amount ==''){

                    $("#sd_amountmsg").html("! Enter SD Amount.");

                    $("#errorsd_amount").show().delay(6000).fadeOut();

                    $('#sd_amount').css("border","1px solid #ec1313");

                    $('#sd_amount').focus();

                    return false;

                }else if(shape ==''){

                    $("#shapemsg").html("! Enter Shape.");

                    $("#errorshape").show().delay(6000).fadeOut();

                    $('#shape').css("border","1px solid #ec1313");

                    $('#shape').focus();

                    return false;

                }else if(pymnt_dt ==''){

                    $("#pymnt_dtmsg").html("! Select Payment Date.");

                    $("#errorpymnt_dt").show().delay(6000).fadeOut();

                    $('#pymnt_dt').css("border","1px solid #ec1313");

                    $('#pymnt_dt').focus();

                    return false;

                }else if(due_dt ==''){

                    $("#due_dtmsg").html("! Select Due Date.");

                    $("#errordue_dt").show().delay(6000).fadeOut();

                    $('#due_dt').css("border","1px solid #ec1313");

                    $('#due_dt').focus();

                    return false;

                }else if(rent_place ==''){

                    $("#rent_placemsg").html("! Enter Place.");

                    $("#errorrent_place").show().delay(6000).fadeOut();

                    $('#rent_place').css("border","1px solid #ec1313");

                    $('#rent_place').focus();

                    return false;

                }else if(increment ==''){

                    $("#incrementmsg").html("! Enter Increment.");

                    $("#errorincrement").show().delay(6000).fadeOut();

                    $('#increment').css("border","1px solid #ec1313");

                    $('#increment').focus();

                    return false;

                }else if(agrmnt_no ==''){

                    $("#agrmnt_nomsg").html("! Enter Rent Agreement No.");

                    $("#erroragrmnt_no").show().delay(6000).fadeOut();

                    $('#agrmnt_no').css("border","1px solid #ec1313");

                    $('#agrmnt_no').focus();

                    return false;

                }else if(agrmnt_dt ==''){

                    $("#agrmnt_dtmsg").html("! Select Agreement Date.");

                    $("#erroragrmnt_dt").show().delay(6000).fadeOut();

                    $('#agrmnt_dt').css("border","1px solid #ec1313");

                    $('#agrmnt_dt').focus();

                    return false;

                }

                <?php if(!isset($_GET['id'])) {?>

                else if(agrmnt_attach ==''){

                    $("#agrmnt_attachmsg").html("! Select Agreement Attach.");

                    $("#erroragrmnt_attach").show().delay(6000).fadeOut();

                    $('#agrmnt_attach').css("border","1px solid #ec1313");

                    $('#agrmnt_attach').focus();

                    return false;

                }

                <?php } ?>

                else if(pan_no ==''){

                    $("#pan_nomsg").html("! Enter Pan No.");

                    $("#errorpan_no").show().delay(6000).fadeOut();

                    $('#pan_no').css("border","1px solid #ec1313");

                    $('#pan_no').focus();

                    return false;

                }

                <?php if(!isset($_GET['id'])) {?>

                else if(pan_attach ==''){

                    $("#pan_attachmsg").html("! Select Pan Attach.");

                    $("#errorpan_attach").show().delay(6000).fadeOut();

                    $('#pan_attach').css("border","1px solid #ec1313");

                    $('#pan_attach').focus();

                    return false;

                }
                <?php } ?>
                else if(aadhar_no ==''){

                    $("#pan_nomsg").html("! Enter Pan No.");

                    $("#erroraad_no").show().delay(6000).fadeOut();

                    $('#aadhar_no').css("border","1px solid #ec1313");

                    $('#aadhar_no').focus();

                    return false;

                }
                <?php if(!isset($_GET['id'])) {?>
                else if(aadhar_attach ==''){
                    $("#aadh_attachmsg").html("! Select adhar Attach.");

                    $("#erroraadh_attach").show().delay(6000).fadeOut();

                    $('#aadhar_attach').css("border","1px solid #ec1313");

                    $('#aadhar_attach').focus();

                    return false;

                }

                <?php }?>

               


                
                else if( terms_condtn =='') {

                $("#terms_condtnmsg").html("! Add Terms And Conditions.");

                $("#errorterms_condtn").show().delay(6000).fadeOut();

                $('#terms_condtn').css("border","1px solid #ec1313");

                $('#terms_condtn').focus();

                return false;

                }else{ 
                    
                    $.ajax({
                     url:"<?php echo SITE_URL; ?>/basic/rent/panel/rent_details.php",
                     method:"POST",
                     data:$('#userForm').serialize(),
                     success:function(data){
                        // alert(data);
                        if (data == 1) {
                            alert("Data inserted successfully");
                            window.location.href = 'mng_rent_dtls.php';

                        }
                    }
                    });

                }

            });


});
</script>