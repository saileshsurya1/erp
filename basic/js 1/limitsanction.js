$(document).ready(function(){
    $(".fdno_emd").change(function(){
        var fdid =$(this).val();
        var parameter = "FD";
        if(fdid !=''){
            $.ajax({
                url:"getajaxfile_dtl.php",
                data:{fdid:fdid,parameter:parameter},
                type:'POST',
                dataType: "json",
                success:function(data) {
                    document.getElementById("amtfd_emd").value = data.fd_amt;
                    document.getElementById("fdremnamt").value = data.remaingfd_amt;
                    document.getElementById("expirybd_date").value = data.fdexpr_date;
                    document.getElementById("bankfd_name").value = data.fd_banknm;
                    document.getElementById("bank_ifsc").value = data.bank_ifsc;
                    document.getElementById("fd_attach").value = data.fd_attach; 
                }
            });
        }else{
            document.getElementById("amtfd_emd").value = '';
            document.getElementById("fdremnamt").value = '';
            document.getElementById("expirybd_date").value = '';
            document.getElementById("bankfd_name").value = '';
            document.getElementById("bank_ifsc").value = '';
            document.getElementById("fd_attach").value = ''; 
        }
    });
    $(".bgno_emd").change(function(){
        var bgid =$(this).val();
        var parameter = "BG";
        if(bgid !=''){
            $.ajax({
                url:"getajaxfile_dtl.php",
                data:{bgid:bgid,parameter:parameter},
                type:'POST',
                dataType: "json",
                success:function(data) {
                    document.getElementById("amtbg_emd").value = data.bg_amnt;
                    document.getElementById("expirybd_date").value = data.bgexpr_dt;
                    document.getElementById("bg_bnknm").value = data.bg_bnknm;
                    document.getElementById("bgdoc_no").value = data.bgdoc_no;
                    document.getElementById("bg_attch").value = data.bg_attch;
                }
            });
        }else{
            document.getElementById("amtbg_emd").value = '';
            document.getElementById("expirybd_date").value = '';
            document.getElementById("bg_bnknm").value = '';
            document.getElementById("bgdoc_no").value = '';
            document.getElementById("bg_attch").value = '';
        }
    });
    $(".ddno_emd").change(function(){
        var ddid =$(this).val();
        var parameter = "DD";
        if(ddid !=''){
            $.ajax({
                url:"getajaxfile_dtl.php",
                data:{ddid:ddid,parameter:parameter},
                type:'POST',
                dataType: "json",
                success:function(data) {
                    document.getElementById("amtdd_emd").value = data.amtdd_emd;
                    document.getElementById("expirybd_date").value = data.ddexpr_date;
                    document.getElementById("dd_bnknm").value = data.dd_banknm;
                    document.getElementById("dd_attch").value = data.dd_attch;
                    document.getElementById("ddamt_usdg").value = data.amtdd_emd;
                }
            });
        }else{
            document.getElementById("amtdd_emd").value = '';
            document.getElementById("expirybd_date").value = '';
            document.getElementById("dd_bnknm").value = '';
            document.getElementById("dd_attch").value = '';
            document.getElementById("ddamt_usdg").value = '';
        }
    });
    $("#emd_tender_no").change(function(){
        var tenderno =$('#emd_tender_no').val();
        if(tenderno !=''){
            $.ajax({
                url:"getajaxfile_dtl.php",
                data:{tenderno:tenderno},
                type:'POST',
                dataType: "json",
                success:function(data) {
                    document.getElementById("dept_emd").value = data.departmentid; 
                    document.getElementById("dept_emds").value = data.department; 
                    document.getElementById("state_emd").value = data.stateid;
                    document.getElementById("state_emdv").value = data.state; 
                }
            });
        }else{
            document.getElementById("dept_emds").value = ''; 
            document.getElementById("dept_emd").value = ''; 
            document.getElementById("state_emd").value = ''; 
            document.getElementById("state_emdv").value = ''; 
        }
    });
    $("#cpbg_tender_no").change(function(){
        var cpbgtenderno =$('#cpbg_tender_no').val();
        var action = 'cpbgtender';
        if(cpbgtenderno !=''){
            $.ajax({
                url:"getajaxfile_dtl.php",
                data:{action:action,cpbgtenderno:cpbgtenderno},
                type:'POST',
                dataType: "json",
                success:function(data) {
                    document.getElementById("dept_cpbg").value = data.department; 
                    document.getElementById("dept_cpbgs").value = data.departmentid; 
                    document.getElementById("state_cpbg").value = data.stateid;
                    document.getElementById("state_cpbgv").value = data.state;
                    if(data.organisation == 1){
                        document.getElementById("oranisation_section").innerHTML = 
                        '<label for="cpbg_dt">Organisation</label><select name="orgnstion" id="orgnstion" class="form-control"><option value="">---Select---</option><option value="1">Surya International</option><option value="2">Suryam International Private Limited</option><option value="3">Wattplus Energy Pvt Ltd</option><option value="4">Surya International Enterprise Private Limited</option><option value="5">IYRO INDUSTRY</option><option value="6">Moneymela Fintech pvt. Ltd</option><option value="7">Solarative solution pvt ltd </option></select>';
                    }else{
                        document.getElementById("oranisation_section").innerHTML = 
                        '<label for="cpbg_dt">Organisation</label><input type="text" id="orgnstion" name="orgnstion" class="form-control" placeholder="Enter Department" autocomplete="off" readonly value="">';
                    }
                }
            });
        }else{
            document.getElementById("dept_cpbgs").value = ''; 
            document.getElementById("dept_cpbg").value = ''; 
            document.getElementById("state_cpbg").value = ''; 
            document.getElementById("state_cpbgv").value = '';
            document.getElementById("orgnstion").value = '';

        }
        
    });
    $("#spbg_tender_no").change(function(){
        var cpbgtenderno =$('#spbg_tender_no').val();
        var action = 'cpbgtender';
        if(cpbgtenderno !=''){
            $.ajax({
                url:"getajaxfile_dtl.php",
                data:{action:action,cpbgtenderno:cpbgtenderno},
                type:'POST',
                dataType: "json",
                success:function(data) {
                    document.getElementById("dept_spbg").value = data.department; 
                    document.getElementById("dept_spbgs").value = data.departmentid; 
                    document.getElementById("state_spbg").value = data.stateid;
                    document.getElementById("state_spbgv").value = data.state;
                    if(data.organisation == 1){
                        document.getElementById("oranisation_section").innerHTML = 
                        '<label for="cpbg_dt">Organisation</label><select name="orgnstion" id="orgnstion" class="form-control"><option value="">---Select---</option><option value="1">Surya International</option><option value="2">Suryam International Private Limited</option><option value="3">Wattplus Energy Pvt Ltd</option><option value="4">Surya International Enterprise Private Limited</option><option value="5">IYRO INDUSTRY</option><option value="6">Moneymela Fintech pvt. Ltd</option><option value="7">Solarative solution pvt ltd </option></select>';
                    }else{
                        document.getElementById("oranisation_section").innerHTML = 
                        '<label for="cpbg_dt">Organisation</label><input type="text" id="orgnstion" name="orgnstion" class="form-control" placeholder="Enter Department" autocomplete="off" readonly value="">';
                    }
                }
            });
        }else{
            document.getElementById("dept_spbgs").value = ''; 
            document.getElementById("dept_spbg").value = ''; 
            document.getElementById("state_spbg").value = ''; 
            document.getElementById("state_spbgv").value = '';
            document.getElementById("orgnstion").value = '';

        }
        
    });
    $("#aps_tender_no").change(function(){
        var apstenderno =$('#aps_tender_no').val();
        var action = 'apstender';
        if(apstenderno !=''){
            $.ajax({
                url:"getajaxfile_dtl.php",
                data:{action:action,apstenderno:apstenderno},
                type:'POST',
                dataType: "json",
                success:function(data) {
                    document.getElementById("dept_aps").value = data.department; 
                    document.getElementById("dept_apss").value = data.departmentid; 
                    document.getElementById("state_aps").value = data.stateid;
                    document.getElementById("state_apsv").value = data.state;
                    if(data.organisation == 1){
                        document.getElementById("oranisation_section").innerHTML = 
                        '<label for="cpbg_dt">Organisation</label><select name="orgnstion" id="orgnstion" class="form-control"><option value="">---Select---</option><option value="1">Surya International</option><option value="2">Suryam International Private Limited</option><option value="3">Wattplus Energy Pvt Ltd</option><option value="4">Surya International Enterprise Private Limited</option><option value="5">IYRO INDUSTRY</option><option value="6">Moneymela Fintech pvt. Ltd</option><option value="7">Solarative solution pvt ltd </option></select>';
                    }else{
                        document.getElementById("oranisation_section").innerHTML = 
                        '<label for="cpbg_dt">Organisation</label><input type="text" id="orgnstion" name="orgnstion" class="form-control" placeholder="Enter Department" autocomplete="off" readonly value="">';
                    }
                }
            });
        }else{
            document.getElementById("dept_apss").value = ''; 
            document.getElementById("dept_aps").value = ''; 
            document.getElementById("state_aps").value = ''; 
            document.getElementById("state_apsv").value = '';
            document.getElementById("orgnstion").value = '';

        }
        
    });
}) ;
//For Remaining FD Amount
function addUsda(){
    var fdamnt= 0;
    var fdusdamt = 0;
    var fdramount = 0;
    var obj = document.getElementsByTagName("*");
    for(var i=0; i < obj.length; i++) {
        if(obj[i].name == "amtfd_emd[]") {
            var fdamnt = obj[i].value;
        }
        if(obj[i].name == "fdremnamt[]"){
            var fdramount = obj[i].value;
        }
        if(obj[i].name == "fdamt_usdg[]") {
            var fdusdamt = obj[i].value;
        }
        if(obj[i].name == "ramtfd_emd[]") {
            if(fdamnt == fdramount){
                obj[i].value =(parseFloat(fdamnt) - parseFloat(fdusdamt));
                var rnmamnti = obj[i].value;
            }else{
                obj[i].value =(parseFloat(fdramount) - parseFloat(fdusdamt));
                var rnmamnte = obj[i].value;
            }
        }
    }
}
//total value 
$(document).on("keyup", "input[type='text']",  function() {
      var sumtolv = 0;
        $(".tolval").each(function(){
                sumtolv += +$(this).val();
            });
        $(".totl_amnt").val(sumtolv.toFixed(2));

});

/////
function docnochange(docid,sectype,rowid,organisation){
    $('#loadalldeatils'+rowid).load('lsgetfinancedetails.php?docid='+docid+'&sectype='+sectype+'&rowid='+rowid+'&organisation='+organisation).fadeIn('fast');
}
function docnochangefunc(docid,sectype,rowid,organisation){
    $('#loadaptbl'+rowid).load('lsgetothersdetails.php?docid='+docid+'&sectype='+sectype+'&rowid='+rowid+'&organisation='+organisation).fadeIn('fast');
}
