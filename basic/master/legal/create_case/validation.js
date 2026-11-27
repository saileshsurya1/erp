
$("form").submit(function(e) {
    var case_num          = document.getElementById("case_num").value;
    var registration_date = document.getElementById("registration_date").value;
    var year_id           = document.getElementById("year_id").value;
    var crt_case_type     = document.getElementById("crt_case_type").value;
    var state             = document.getElementById("state").value;
    var court_type        = document.getElementById("court_type").value;
    var text_box          = document.getElementById("text_box").value;
    var hearing_date      = document.getElementById("hearing_date").value;
    var lawyer_type       = document.getElementById("lawyer_type").value;
    var petitioner_name   = document.getElementById("petitioner_name").value;
    var petitioner_id     = document.getElementById("petitioner_id").value;
    var atch_file         = document.getElementById("atch_file").value;
    var crtcase_desc      = document.getElementById("crtcase_desc").value;  

    var crt_party_name    = document.getElementById("crt_party_name").value; 

    var depnd_en      = document.getElementById("dependent_typ_1").value;  
    var dependent_name    = document.getElementById("dependent_name_1").value;  
    var phone_num    = document.getElementById("phone_num_1").value;  
    // console.log(phone_num);
    var email_id    = document.getElementById("email_id_1").value;  
    var address   = document.getElementById("address_1").value;  
    const nameRegex = /^[a-zA-Z\s]+$/;

    if(case_num === ""){
        document.getElementById("caseno").innerHTML = "** Case No cannot be empty! **";
        return false;
    } else {
        document.getElementById("caseno").innerHTML = "";
    }
    if(registration_date === ""){
        document.getElementById("regd_date").innerHTML = "** Please Select Date! **";
        return false;
    } else {
        document.getElementById("regd_date").innerHTML = "";
    }
    if(year_id === ""){
        document.getElementById("case_year").innerHTML = "** Please Select Your Case Year! **";
        return false;
    } else {
        document.getElementById("case_year").innerHTML = "";
    }
    if(crt_case_type === ""){
        document.getElementById("case_type").innerHTML = "** Please Select Case Type! **";
        return false;
    } else {
        document.getElementById("case_type").innerHTML = "";
    }
    if(state === ""){
        document.getElementById("sl_state").innerHTML = "** Please Select Your State! **";
        return false;
    } else {
        document.getElementById("sl_state").innerHTML = "";
    }
    if(court_type === ""){
        document.getElementById("court").innerHTML = "** Please Select Court Type! **";
        return false;
    } else {
        document.getElementById("court").innerHTML = "";
    }
    if(text_box === ""){
        document.getElementById("sect").innerHTML = "** Enter Your Text! **";
        return false;
    } else {
        document.getElementById("sect").innerHTML = "";
    }
    if(lawyer_type === ""){
        document.getElementById("asign_lwer").innerHTML = "** Please Select Lawyer Type! **";
        return false;
    } else {
        document.getElementById("asign_lwer").innerHTML = "";
    }
    if(petitioner_name === ""){
        document.getElementById("petioner").innerHTML = "** Please Enter Petitioner Name! **";
        return false;
    } else {
        document.getElementById("petioner").innerHTML = "";
    }
    if(petitioner_id === ""){
        document.getElementById("petioner_id").innerHTML = "** Please Enter Petitioner ID! **";
        return false;
    } else {
        document.getElementById("petioner_id").innerHTML = "";
    }
    if(hearing_date === ""){
        document.getElementById("hearibg_dt").innerHTML = "** Please Enter Hearing Date! **";
        return false;
    } else {
        document.getElementById("hearibg_dt").innerHTML = "";
    }
    if(atch_file === ""){
        document.getElementById("file").innerHTML = "** Please Select File! **";
        return false;
    } else {
        document.getElementById("file").innerHTML = "";
    }
    if(crtcase_desc === ""){
        document.getElementById("desc").innerHTML = "** Please Enter Your Description! **";
        return false;
    } else {
        document.getElementById("desc").innerHTML = "";
    }
    // party Type

     if(crt_party_name === ""){
        document.getElementById("party").innerHTML = "** Please Enter Your party! **";
        return false;

    } else {
        document.getElementById("party").innerHTML = "";

    } 
    // Dependent
    if(depnd_en === ""){
        document.getElementById("depnd").innerHTML = "** Please Enter Your Dependent Id! **";
        return false;

    } else {
        document.getElementById("depnd").innerHTML = "";

    } if(dependent_name === ""){
        document.getElementById("depnd_name").innerHTML = "** Please Enter Your Dependent Name! **";
        return false;

    } if (!nameRegex.test(dependent_name)) {
        document.getElementById("depnd_name").innerHTML = "** Name must contain only alphabets and spaces!**";
        return false;

    }else {
        document.getElementById("depnd_name").innerHTML = "";

    }if(phone_num === ""){
        document.getElementById("phone").innerHTML = "** Please Enter Your Phone number! **";
        return false;

    } if(isNaN(phone_num)){
        document.getElementById("phone").innerHTML="** please enter only Number! **";
        return false;

    }if(phone_num.length>10 || phone_num.length<10){
        document.getElementById("phone").innerHTML="** please enter valid 10 digit mobile number ! **";
        return false;

    }else {
        document.getElementById("phone").innerHTML = "";

    } if(email_id === ""){
        document.getElementById("email").innerHTML = "** Please Enter Your Email id! **";
        return false;

    } if(email_id.indexOf('@')<=0){
        document.getElementById("email").innerHTML="** please enter valid Email id";
        return false;

    }if(email_id.charAt(email_id.length-4) !=='.' && email.charAt(email_id.length-3) !=='.'){
        document.getElementById("email").innerHTML="** please enter valid Email id ";
        return false;

    } else {
        document.getElementById("email").innerHTML = "";

    }if(address === ""){
        document.getElementById("addss").innerHTML = "** Please Enter Your Address! **";
        return false;

    }if(!isNaN(address)){
        document.getElementById("addss").innerHTML="** please enter proper Address! **";
        return false;

    } else {
        document.getElementById("addss").innerHTML = "";
    }

});