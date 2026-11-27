<?php if(!isset($_GET['id1'])){?>
<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php } ?>
<?php require_once('../config.php'); ?>

<?php
$history = "-1";
if(isset($_POST['cempsvr']))
{
	//echo "hi"; exit();
	if(isset($_GET['id1'])){
	   $ref_id = $_GET['id1'];
	}

    // basic info field start.............................................

    $emp_nm = $_POST['employee_nm'];
    
    $contact_no = mysqli_real_escape_string($con, $_POST['contact_no']);

    $gender = mysqli_real_escape_string($con, $_POST['gender']);
    
    $dt_of_brth = mysqli_real_escape_string($con, $_POST['date_of_birth']);
    
    $religion = mysqli_real_escape_string($con, $_POST['religion']);
    
    $nationlity = mysqli_real_escape_string($con, $_POST['nationality']);
    
    $mstatus = mysqli_real_escape_string($con, $_POST['maritalstatus']);

    $alt_contact = mysqli_real_escape_string($con, $_POST['alt_contact']);

    $mail_id = mysqli_real_escape_string($con, $_POST['mail_id']);

    $bank_name =  mysqli_real_escape_string($con, $_POST['bank_name']);
    
    $branch_name = mysqli_real_escape_string($con, $_POST['branch_name']);
    
    $account_no = mysqli_real_escape_string($con, $_POST['acc_no']);
    
    $ifsc_code = mysqli_real_escape_string($con, $_POST['ifsc_code']);
    
    if($_FILES['attach_bank_doc']['name'] != ''){
        $extn = pathinfo($_FILES['attach_bank_doc']['name'], PATHINFO_EXTENSION);
	    $fname = pathinfo($_FILES['attach_bank_doc']['name'], PATHINFO_FILENAME);
        $pic_name1 = $fname.'-'.time().rand(1000,9999).'.'.$extn;
        $upl1 = move_uploaded_file($_FILES["attach_bank_doc"]["tmp_name"], 'photo_id/'.$pic_name1);
    } 
    else {
        $pic_name1='';
    }
    
    $present_adss = mysqli_real_escape_string($con, $_POST['present_adss']);
    $per_addss = mysqli_real_escape_string($con, $_POST['per_addss']);
    
    //basic info field end................................................................................
    
    //family details field start............................

    $fa_name = mysqli_real_escape_string($con, $_POST['fa_name']);
    $relationship = mysqli_real_escape_string($con, $_POST['reltnship']);
    $age =  mysqli_real_escape_string($con, $_POST['age']);
    $fa_contact = mysqli_real_escape_string($con, $_POST['fa_contact']);
    $fa_alt_contact = mysqli_real_escape_string($con, $_POST['fa_alt_contact']);
    $fa_occup = mysqli_real_escape_string($con, $_POST['fa_occup']);
    $fa_id_proof = $_POST['fa_id_proof'];

    if($_FILES['fa_id_pic']['name'] != ''){
        $exto = pathinfo($_FILES['fa_id_pic']['name'], PATHINFO_EXTENSION);
	    $fname = pathinfo($_FILES['fa_id_pic']['name'], PATHINFO_FILENAME);
        $fa_id = $fname.'-'.time().rand(1000,9999).'.'.$exto;

        $faupl = move_uploaded_file($_FILES["fa_id_pic"]["tmp_name"], 'photo_id/'.$fa_id);
    }
    else {
        $fa_id = '';    
    }
    //family details field end.....................................................................

    //exp non append field start...................................................................

    if(isset($_POST['expCheckbox'])){
        $esi_no = mysqli_real_escape_string($con, $_POST['esi_no']); 
    
        if($_FILES['esi_attachment']['name'] != ''){
            $extesi = pathinfo($_FILES['esi_attachment']['name'], PATHINFO_EXTENSION);
	        $fname = pathinfo($_FILES['esi_attachment']['name'], PATHINFO_FILENAME);
            $esi_pic = $fname.'-'.time().rand(1000,9999).'.'.$extesi;
            $esiupl = move_uploaded_file($_FILES["esi_attachment"]["tmp_name"], 'photo_id/'.$esi_pic);
        }
        else {
            $esi_pic = '';
        }
    
        $uan_no = mysqli_real_escape_string($con, $_POST['uan_no']);
    
        if($_FILES['uan_attachment']['name'] != ''){
            $extuan = pathinfo($_FILES['uan_attachment']['name'], PATHINFO_EXTENSION);
            $fname = pathinfo($_FILES['uan_attachment']['name'], PATHINFO_FILENAME);
            $uan_pic = $fname.'-'.time().rand(1000,9999).'.'.$extuan;

            $uanupl = move_uploaded_file($_FILES["uan_attachment"]["tmp_name"], 'photo_id/'.$uan_pic);
        }
        else {
            $uan_pic = '';  
        }
    
        $epf_no = mysqli_real_escape_string($con, $_POST['epf_no']);
    }
    else {
        $esi_no = '';
        $esi_pic = '';
        $uan_no = '';
        $uan_pic = '';
        $epf_no = '';
    }   
    // exp non append field end...................................................................

    //employer detail fields start...initially to enter blank.....................................

    $employee_id = '';
    $joining_date = '';
    $location = '';
    $position = '';
    $department = '';
    $dept_head = '';
    $off_lett = '';
    $off_let_pic = '';
    $appnt_lett = '';
    $appnt_let_pic = '';
    $job_confrm = '';
    $job_confirm_let_pic = '';
    $ctc = '';
 
    $appointed_for = '';
    //$grade = '';
    $org = '';
    $consolidated_or_not = '';
 
    $itax_pan = '';
    $st_pan_attachment = '';
    $st_uan_no = '';
    $st_uan_attachment = '';
    $st_esi_no = '';
    $st_esi_attachment = '';
    $st_pf_no = '';
    $resignation_dt = '';
    $lst_wrking_dt = '';
    $add_supporting_doc = '';
    $noc_attachment = '';
 
    //new added field for assignment form
    $pf = 'n/a';
    $esi = 'n/a';
    $lv_balance = '0';
    $entrydate = '';
    $apprv_recent_status = 'Not Raised';
    $apprv_recent_date = '';
    $lv_start_dt = '';
    $last_updated_dt = '';
    $apprv_rejct_msg = 'n/a';
 
    //new added field for assignment form
 
    $unique_id = date("Ymdhis");
    $created_on = date('Y-m-d H:i:s');
    $status = '1';

    //added extra fields for promotion
    $promo_last_updt_dt='';
    $promo_last_status_hr='Not Raised';
    $promo_last_status_sadmin='Not Raised';
    $promo_final_status='Not Raised';
    $promo_hr_apprv_rjctn_dt='';
    $promo_sadmin_apprv_rjctn_dt='';
    $promotion_frm_dt = '';
    $promo_hr_apprv_rjctn_msg = 'n/a';
    $promo_sadmin_apprv_rjctn_msg = 'n/a';
    $promo_number_of_promotion = '';
 
    //added extra fields for transfer
    $transfer_last_updt_dt='';
    $transfer_last_status_hr='Not Raised';
    $transfer_last_status_sadmin='Not Raised';
    $transfer_final_status='Not Raised';
    $transfer_hr_apprv_rjctn_dt='';
    $transfer_sadmin_apprv_rjctn_dt='';
    $transfer_frm_dt = '';
    $transfer_hr_apprv_rjctn_msg = 'n/a';
    $transfer_sadmin_apprv_rjctn_msg = 'n/a';
    $transfer_number_of_transfer = '';
 
    //added extra field for increment
 
    $inc_last_updt_dt='';
    $inc_last_status_hr='Not Raised';
    $inc_last_status_sadmin='Not Raised';
    $inc_final_status='Not Raised';
    $inc_hr_apprv_rjctn_dt='';
    $inc_sadmin_apprv_rjctn_dt='';
    $inc_frm_dt = '';
    $inc_hr_apprv_rjctn_msg = 'n/a';
    $inc_sadmin_apprv_rjctn_msg = 'n/a';
    $inc_number_of_increment = '';
    $inc_increment = '';
    $inc_present_ctc = '';

    //fields for department planning module fields update.......start
    $hirchy_lvl = '';
    $access_type = '1';
    $repting_prsn = '';
    $vrticl_head = '0';
    //fields for department planning module fields update.......end

    //for basic, hra, ca, ma update...start
    $basic = '';
    $hra = '';
    $ca = '';
    $ma = '';
    $gross = '';
    
    //added on 23/09/2022...
    $basic_yrly = '';
    $hra_yrly = '';
    $ca_yrly = '';
    $ma_yrly = '';
    $gross_yrly = '';
    $incentv_mnthly = '';
    $incentv_yrly = '';
    $spclalownc_mnthly = '';
    $spclalownc_yrly='';
    $pf_employee_mnthly = '';
    $pf_employee_yrly = '';
    $pf_employee_per = '';
    $pf_employer_mnthly = '';
    $pf_employer_yrly = '';
    $pf_employer_per = '';
    $esi_employee_mnthly = '';
    $esi_employee_yrly = '';
    $esi_employee_per = '';
    $esi_employer_mnthly = '';
    $esi_employer_yrly = '';
    $esi_employer_per = '';
    $proftax_mnthly = '';
    $proftax_yrly = '';
    $ttldeduct_mnthly = '';
    $ttldeduct_yrly='';
    $ntsal_mnthly = '';
    $ntsal_yrly = '';
    $ctc_mnthly = '';
    $ctc_yrly = '';
    $interimbonus = '';
    $lta = '';
    $retentionbonous = '';
    $gratuity = '';
    $ttlanualctcmnthly = '';
    $ttlanualctcyrly = '';

    # Implementation block for Employee_Code
    # Table Name : hr_employee_service_register, 
    # hr_employee_service_register_demo, hr_employee_service_register_demo_promot, hr_employee_service_register_increment, hr_employee_service_register_demo_transfer

    //Column Name = "employee_id"
    //$xyz = 'SGC/000001';

    $qry = mysqli_query($con, "SELECT * FROM `hr_employee_service_register` WHERE `contact_no`='$contact_no'");
    $num_rows = mysqli_num_rows($qry);
    if($num_rows > 0){
        echo "<script>alert('Already Registered with this mobile number')</script>";
    }
    else
    {
        $selqry = mysqli_query($con, "SELECT `employee_id` FROM `hr_employee_service_register` WHERE `employee_id`!='' ORDER BY `employee_id` DESC LIMIT 1");
        $numrows = mysqli_num_rows($selqry); 
        if($numrows > 0){ 
            $getRecord = mysqli_fetch_object($selqry);
            $employee_code = $getRecord->employee_id;

            $numary = explode("/", $employee_code);
            $num1 = $numary[1] * 1;
            $num = $num1 + 1;
            $EmpCode = sprintf("%06d", $num);
            $nxtEmpCode = "SGC/".$EmpCode;
        } 

        //for basic, hra, ca, ma update...end
        /*$insqry = "INSERT INTO `hr_employee_service_register` 
        (`ref_id`, `emp_name`, `contact_no`, `gender`, `date_of_birth`, `religion`, `nationality`, `marital_status`, `alt_contact`, `mail_id`, 
        `bank_name`, `branch_name`, `account_no`, `ifsc_code`, `bank_doc_attach`, `present_adss`, `permanent_addss`, `father_name`, `relationship`, 
        `father_age`, `father_contact`, `father_alt_contact`, `father_occup`, `father_id_proof`, `father_id_pic`, `exp_esi_no`, `exp_esi_attachmnt`, 
        `exp_uan_no`, `exp_uan_attachmnt`, `exp_epf_no`, `employee_id`, `date_of_joining`, `location_id`, `position`, `department_id`, `dept_head`, 
        `offr_ltr_issue_dt`, `offr_ltr_pic`, `appointmnt_ltr_issue_dt`, `appointmnt_ltr_pic`, `job_confrm_dt`, `job_confrm_pic`, `total_ctc`, `appointed_for`, 
        `org_nm`,`consolidated_or_not`, `statutory_pan_no`, `statutory_pan_attachment`, `statutory_uan_no`, `statutory_uan_attachmnet`, `statutory_esi_no`, 
        `statutory_esi_attachment`, `statutory_pf_no`, `addnl_resignation_dt`, `addnl_lst_wrking_dt`, `addnl_support_doc`, `addnl_noc_doc`, `created_on`, 
        `unique_id`, `status`, `emp_srvc_reg_update`, `old_or_new`, `pf`, `esi`, `lv_blnc`,`entrydt`, `apprv_rcnt_status`, `apprv_rcnt_dt`, `lv_start_dt`, 
        `last_updated_dt`,`apprv_rejct_msg`, `promo_last_updt_dt`, `promo_last_status_hr`, `promo_last_status_sadmin`, `promo_final_status`, 
        `promo_hr_apprv_rjctn_dt`, `promo_sadmin_apprv_rjctn_dt`, `promotion_frm_dt`, `promo_hr_apprv_rjctn_msg`, `promo_sadmin_apprv_rjctn_msg`, 
        `promo_number_of_promotion`, `inc_last_updt_dt`, `inc_last_status_hr`, `inc_last_status_sadmin`, `inc_final_status`, `inc_hr_apprv_rjctn_dt`,
        `inc_sadmin_apprv_rjctn_dt`, `inc_frm_dt`, `inc_hr_apprv_rjctn_msg`, `inc_sadmin_apprv_rjctn_msg`, `inc_number_of_increment`, `inc_increment`, 
        `inc_present_ctc`,`hierarchy_level`,`access_type`,`reporting_person`, `vertical_head`, `basic`, `hra`, `ca`, `ma`, `gross`, `transfer_last_updt_dt`, 
        `transfer_last_status_hr`, `transfer_last_status_sadmin`, `transfer_final_status`, `transfer_hr_apprv_rjctn_dt`, `transfer_sadmin_apprv_rjctn_dt`, 
        `transfer_frm_dt`, `transfer_hr_apprv_rjctn_msg`, `transfer_sadmin_apprv_rjctn_msg`, `transfer_number_of_transfer`, `basic_yrly`, `hra_yrly`, `ca_yrly`, 
        `ma_yrly`, `gross_yrly`, `incentv_mnthly`, `incentv_yrly`, `spclalownc_mnthly`, `spclalownc_yrly`, `pf_employee_mnthly`, `pf_employee_yrly`, 
        `pf_employee_per`, `pf_employer_mnthly`, `pf_employer_yrly`, `pf_employer_per`, `esi_employee_mnthly`, `esi_employee_yrly`, `esi_employee_per`, 
        `esi_employer_mnthly`, `esi_employer_yrly`, `esi_employer_per`, `proftax_mnthly`, `proftax_yrly`, `ttldeduct_mnthly`, `ttldeduct_yrly`, 
        `ntsal_mnthly`, `ntsal_yrly`, `ctc_mnthly`, `ctc_yrly`, `interimbonus`, `lta`, `retentionbonous`, `gratuity`, `ttlanualctcmnthly`, `ttlanualctcyrly`) 

        VALUES ('$ref_id', '$emp_nm', '$contact_no', '$gender', '$dt_of_brth', '$religion', '$nationlity', '$mstatus', '$alt_contact', '$mail_id', '$bank_name', 
            '$branch_name', '$account_no', '$ifsc_code', '$pic_name1', '$present_adss', '$per_addss', '$fa_name', '$relationship', '$age', '$fa_contact', 
            '$fa_alt_contact', '$fa_occup', '$fa_id_proof', '$fa_id', '$esi_no', '$esi_pic', '$uan_no', '$uan_pic', '$epf_no', '$nxtEmpCode', '', '', '', '', '', '', '', 
            '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '$created_on', '$unique_id', '$status', '0', 'Pending', '$pf', 
            '$esi', '$lv_balance', '$entrydate', '$apprv_recent_status', '$apprv_recent_date', '$lv_start_dt', '$last_updated_dt', '$apprv_rejct_msg', 
            '$promo_last_updt_dt', '$promo_last_status_hr', '$promo_last_status_sadmin', '$promo_final_status', '$promo_hr_apprv_rjctn_dt', 
            '$promo_sadmin_apprv_rjctn_dt', '$promotion_frm_dt', '$promo_hr_apprv_rjctn_msg', '$promo_sadmin_apprv_rjctn_msg', '$promo_number_of_promotion', 
            '$inc_last_updt_dt', '$inc_last_status_hr', '$inc_last_status_sadmin', '$inc_final_status', '$inc_hr_apprv_rjctn_dt', '$inc_sadmin_apprv_rjctn_dt', 
            '$inc_frm_dt', '$inc_hr_apprv_rjctn_msg', '$inc_sadmin_apprv_rjctn_msg', '$inc_number_of_increment', '$inc_increment', '$inc_present_ctc','', '1', '', 
            '$vrticl_head','$basic','$hra','$ca','$ma','$gross','$transfer_last_updt_dt','$transfer_last_status_hr','$transfer_last_status_sadmin',
            '$transfer_final_status','$transfer_hr_apprv_rjctn_dt','$transfer_sadmin_apprv_rjctn_dt', '$transfer_frm_dt', '$transfer_hr_apprv_rjctn_msg',
            '$transfer_sadmin_apprv_rjctn_msg','$transfer_number_of_transfer', '$basic_yrly', '$hra_yrly', '$ca_yrly', '$ma_yrly', '$gross_yrly', '$incentv_mnthly',
            '$incentv_yrly', '$spclalownc_mnthly', '$spclalownc_yrly', '$pf_employee_mnthly', '$pf_employee_yrly', '$pf_employee_per', '$pf_employer_mnthly',
            '$pf_employer_yrly', '$pf_employer_per', '$esi_employee_mnthly', '$esi_employee_yrly', '$esi_employee_per', '$esi_employer_mnthly', '$esi_employer_yrly',
            '$esi_employer_per', '$proftax_mnthly', '$proftax_yrly', '$ttldeduct_mnthly', '$ttldeduct_yrly', '$ntsal_mnthly', '$ntsal_yrly', '$ctc_mnthly', '$ctc_yrly', 
            '$interimbonus', '$lta', '$retentionbonous', '$gratuity', '$ttlanualctcmnthly', '$ttlanualctcyrly')";*/

        $insqry = "INSERT INTO `hr_employee_service_register` 
        (`ref_id`, `emp_name`, `contact_no`, `gender`, `date_of_birth`, `religion`, `nationality`, `marital_status`, `alt_contact`, `mail_id`, 
        `bank_name`, `branch_name`, `account_no`, `ifsc_code`, `bank_doc_attach`, `present_adss`, `permanent_addss`, `father_name`, `relationship`, 
        `father_age`, `father_contact`, `father_alt_contact`, `father_occup`, `father_id_proof`, `father_id_pic`, `exp_esi_no`, `exp_esi_attachmnt`, 
        `exp_uan_no`, `exp_uan_attachmnt`, `exp_epf_no`, `employee_id`, `date_of_joining`, `location_id`, `position`, `department_id`, `dept_head`, 
        `offr_ltr_issue_dt`, `offr_ltr_pic`, `appointmnt_ltr_issue_dt`, `appointmnt_ltr_pic`, `job_confrm_dt`, `job_confrm_pic`, `total_ctc`, `appointed_for`, 
        `org_nm`,`consolidated_or_not`, `statutory_pan_no`, `statutory_pan_attachment`, `statutory_uan_no`, `statutory_uan_attachmnet`, `statutory_esi_no`, 
        `statutory_esi_attachment`, `statutory_pf_no`, `addnl_resignation_dt`, `addnl_lst_wrking_dt`, `addnl_support_doc`, `addnl_noc_doc`, `created_on`, 
        `unique_id`, `status`, `emp_srvc_reg_update`, `old_or_new`, `pf`, `esi`, `lv_blnc`,`entrydt`, `apprv_rcnt_status`, `apprv_rcnt_dt`, `lv_start_dt`, 
        `last_updated_dt`,`apprv_rejct_msg`, `promo_last_updt_dt`, `promo_last_status_hr`, `promo_last_status_sadmin`, `promo_final_status`, 
        `promo_hr_apprv_rjctn_dt`, `promo_sadmin_apprv_rjctn_dt`, `promotion_frm_dt`, `promo_hr_apprv_rjctn_msg`, `promo_sadmin_apprv_rjctn_msg`, 
        `promo_number_of_promotion`, `inc_last_updt_dt`, `inc_last_status_hr`, `inc_last_status_sadmin`, `inc_final_status`, `inc_hr_apprv_rjctn_dt`,
        `inc_sadmin_apprv_rjctn_dt`, `inc_frm_dt`, `inc_hr_apprv_rjctn_msg`, `inc_sadmin_apprv_rjctn_msg`, `inc_number_of_increment`, `inc_increment`, 
        `inc_present_ctc`,`hierarchy_level`,`access_type`,`reporting_person`, `vertical_head`, `basic`, `hra`, `ca`, `ma`, `gross`, `transfer_last_updt_dt`, 
        `transfer_last_status_hr`, `transfer_last_status_sadmin`, `transfer_final_status`, `transfer_hr_apprv_rjctn_dt`, `transfer_sadmin_apprv_rjctn_dt`, 
        `transfer_frm_dt`, `transfer_hr_apprv_rjctn_msg`, `transfer_sadmin_apprv_rjctn_msg`, `transfer_number_of_transfer`) 

        VALUES ('$ref_id', '$emp_nm', '$contact_no', '$gender', '$dt_of_brth', '$religion', '$nationlity', '$mstatus', '$alt_contact', '$mail_id', '$bank_name', 
            '$branch_name', '$account_no', '$ifsc_code', '$pic_name1', '$present_adss', '$per_addss', '$fa_name', '$relationship', '$age', '$fa_contact', 
            '$fa_alt_contact', '$fa_occup', '$fa_id_proof', '$fa_id', '$esi_no', '$esi_pic', '$uan_no', '$uan_pic', '$epf_no', '$nxtEmpCode', '', '', '', '', '', '', '', 
            '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '$created_on', '$unique_id', '$status', '0', 'Pending', '$pf', 
            '$esi', '$lv_balance', '$entrydate', '$apprv_recent_status', '$apprv_recent_date', '$lv_start_dt', '$last_updated_dt', '$apprv_rejct_msg', 
            '$promo_last_updt_dt', '$promo_last_status_hr', '$promo_last_status_sadmin', '$promo_final_status', '$promo_hr_apprv_rjctn_dt', 
            '$promo_sadmin_apprv_rjctn_dt', '$promotion_frm_dt', '$promo_hr_apprv_rjctn_msg', '$promo_sadmin_apprv_rjctn_msg', '$promo_number_of_promotion', 
            '$inc_last_updt_dt', '$inc_last_status_hr', '$inc_last_status_sadmin', '$inc_final_status', '$inc_hr_apprv_rjctn_dt', '$inc_sadmin_apprv_rjctn_dt', 
            '$inc_frm_dt', '$inc_hr_apprv_rjctn_msg', '$inc_sadmin_apprv_rjctn_msg', '$inc_number_of_increment', '$inc_increment', '$inc_present_ctc','', '1', '', 
            '$vrticl_head','$basic','$hra','$ca','$ma','$gross','$transfer_last_updt_dt','$transfer_last_status_hr','$transfer_last_status_sadmin',
            '$transfer_final_status','$transfer_hr_apprv_rjctn_dt','$transfer_sadmin_apprv_rjctn_dt', '$transfer_frm_dt', '$transfer_hr_apprv_rjctn_msg',
            '$transfer_sadmin_apprv_rjctn_msg','$transfer_number_of_transfer')";

        $sql = mysqli_query($con, $insqry);

        if($sql){
            //to update in 'hr_onboarding_cvshortlisting_walkin_merge' table while entering into 'empreg' table///////////////////////////
            $insqry_demo = "INSERT INTO `hr_employee_service_register_demo` (`ref_id`, `emp_name`, `contact_no`, `gender`, `date_of_birth`, `religion`, `nationality`, `marital_status`, `alt_contact`, `mail_id`, `bank_name`, `branch_name`, `account_no`, `ifsc_code`, `bank_doc_attach`, `present_adss`, `permanent_addss`, `father_name`, `relationship`, `father_age`, `father_contact`, `father_alt_contact`, `father_occup`, `father_id_proof`, `father_id_pic`, `exp_esi_no`, `exp_esi_attachmnt`, `exp_uan_no`, `exp_uan_attachmnt`, `exp_epf_no`, `employee_id`, `date_of_joining`, `location_id`, `position`, `department_id`, `dept_head`, `offr_ltr_issue_dt`, `offr_ltr_pic`, `appointmnt_ltr_issue_dt`, `appointmnt_ltr_pic`, `job_confrm_dt`, `job_confrm_pic`, `total_ctc`, `appointed_for`, `org_nm`,`consolidated_or_not`, `statutory_pan_no`, `statutory_pan_attachment`, `statutory_uan_no`, `statutory_uan_attachmnet`, `statutory_esi_no`, `statutory_esi_attachment`, `statutory_pf_no`, `addnl_resignation_dt`, `addnl_lst_wrking_dt`, `addnl_support_doc`, `addnl_noc_doc`, `created_on`, `unique_id`, `status`, `emp_srvc_reg_update`, `old_or_new`, `pf`, `esi`, `lv_blnc`,`entrydt`, `apprv_rcnt_status`, `apprv_rcnt_dt`, `lv_start_dt`, `last_updated_dt`, `apprv_rejct_msg`, `vrticl_hd`, `basic`, `hra`, `ca`, `ma`, `gross`) VALUES ('$ref_id', '$emp_nm', '$contact_no', '$gender', '$dt_of_brth', '$religion', '$nationlity', '$mstatus', '$alt_contact', '$mail_id', '$bank_name', '$branch_name', '$account_no', '$ifsc_code', '$pic_name1', '$present_adss', '$per_addss', '$fa_name', '$relationship', '$age', '$fa_contact', '$fa_alt_contact', '$fa_occup', '$fa_id_proof', '$fa_id', '$esi_no', '$esi_pic', '$uan_no', '$uan_pic', '$epf_no', '$nxtEmpCode', '', '', '', '', '', '', '', '', '', '', '', '','', '', '', '', '', '', '', '', '', '', '', '', '', '', '$created_on', '$unique_id', '$status', '0', 'Pending', '$pf', '$esi', '$lv_balance', '$entrydate', '$apprv_recent_status', '$apprv_recent_date','$lv_start_dt', '$last_updated_dt', '$apprv_rejct_msg', '$vrticl_head', '$basic', '$hra', '$ca', '$ma', '$gross')";
            $sql_demo = mysqli_query($con, $insqry_demo);

            $insqry_demo2 = "INSERT INTO `hr_employee_service_register_demo_promot` (`ref_id`, `emp_name`, `contact_no`, `gender`, `date_of_birth`, `religion`, `nationality`, `marital_status`, `alt_contact`, `mail_id`, `bank_name`, `branch_name`, `account_no`, `ifsc_code`, `bank_doc_attach`, `present_adss`, `permanent_addss`, `father_name`, `relationship`, `father_age`, `father_contact`, `father_alt_contact`, `father_occup`, `father_id_proof`, `father_id_pic`, `exp_esi_no`, `exp_esi_attachmnt`, `exp_uan_no`, `exp_uan_attachmnt`, `exp_epf_no`, `employee_id`, `date_of_joining`, `location_id`, `position`, `department_id`, `dept_head`, `offr_ltr_issue_dt`, `offr_ltr_pic`, `appointmnt_ltr_issue_dt`, `appointmnt_ltr_pic`, `job_confrm_dt`, `job_confrm_pic`, `total_ctc`,`appointed_for`,`org_nm`,`consolidated_or_not`, `statutory_pan_no`, `statutory_pan_attachment`, `statutory_uan_no`, `statutory_uan_attachmnet`, `statutory_esi_no`, `statutory_esi_attachment`, `statutory_pf_no`, `addnl_resignation_dt`, `addnl_lst_wrking_dt`, `addnl_support_doc`, `addnl_noc_doc`, `created_on`, `unique_id`, `status`, `emp_srvc_reg_update`, `old_or_new`, `pf`, `esi`, `lv_blnc`,`entrydt`, `apprv_rcnt_status`, `apprv_rcnt_dt`, `lv_start_dt`, `last_updated_dt`, `apprv_rejct_msg`, `promo_last_updt_dt`, `promo_last_status_hr`, `promo_last_status_sadmin`, `promo_final_status`, `promo_hr_apprv_rjctn_dt`, `promo_sadmin_apprv_rjctn_dt`, `promotion_frm_dt`, `promo_hr_apprv_rjctn_msg`, `promo_sadmin_apprv_rjctn_msg`, `promo_number_of_promotion`, `vert_head`, `basic`, `hra`, `ca`, `ma`, `gross`) VALUES ('$ref_id', '$emp_nm', '$contact_no', '$gender', '$dt_of_brth', '$religion', '$nationlity', '$mstatus', '$alt_contact', '$mail_id', '$bank_name', '$branch_name', '$account_no', '$ifsc_code', '$pic_name1', '$present_adss', '$per_addss', '$fa_name', '$relationship', '$age', '$fa_contact', '$fa_alt_contact', '$fa_occup', '$fa_id_proof', '$fa_id', '$esi_no', '$esi_pic', '$uan_no', '$uan_pic', '$epf_no', '$nxtEmpCode', '', '', '', '', '', '', '', '', '', '', '','', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '$created_on', '$unique_id', '$status', '0', 'new', '$pf', '$esi', '$lv_balance', '$entrydate', '$apprv_recent_status', '$apprv_recent_date', '$lv_start_dt', '$last_updated_dt', '$apprv_rejct_msg', '$promo_last_updt_dt', '$promo_last_status_hr', '$promo_last_status_sadmin', '$promo_final_status', '$promo_hr_apprv_rjctn_dt', '$promo_sadmin_apprv_rjctn_dt', '$promotion_frm_dt', '$promo_hr_apprv_rjctn_msg', '$promo_sadmin_apprv_rjctn_msg', '$promo_number_of_promotion', '$vrticl_head', '$basic', '$hra', '$ca', '$ma', '$gross')";
        	$sql_demo2 = mysqli_query($con, $insqry_demo2);
        	
            $insqry_demo3 = "INSERT INTO `hr_employee_service_register_increment` (`ref_id`, `emp_name`, `contact_no`, `gender`, `date_of_birth`, `religion`, `nationality`, `marital_status`, `alt_contact`, `mail_id`, `bank_name`, `branch_name`, `account_no`, `ifsc_code`, `bank_doc_attach`, `present_adss`, `permanent_addss`, `father_name`, `relationship`, `father_age`, `father_contact`, `father_alt_contact`, `father_occup`, `father_id_proof`, `father_id_pic`, `exp_esi_no`, `exp_esi_attachmnt`, `exp_uan_no`, `exp_uan_attachmnt`, `exp_epf_no`, `employee_id`, `date_of_joining`, `location_id`, `position`, `department_id`, `dept_head`, `offr_ltr_issue_dt`, `offr_ltr_pic`, `appointmnt_ltr_issue_dt`, `appointmnt_ltr_pic`, `job_confrm_dt`, `job_confrm_pic`, `total_ctc`,`appointed_for`,`org_nm`,`consolidated_or_not`, `statutory_pan_no`, `statutory_pan_attachment`, `statutory_uan_no`, `statutory_uan_attachmnet`, `statutory_esi_no`, `statutory_esi_attachment`, `statutory_pf_no`, `addnl_resignation_dt`, `addnl_lst_wrking_dt`, `addnl_support_doc`, `addnl_noc_doc`, `created_on`, `unique_id`, `status`, `emp_srvc_reg_update`, `old_or_new`, `pf`, `esi`, `lv_blnc`,`entrydt`, `apprv_rcnt_status`, `apprv_rcnt_dt`, `lv_start_dt`, `last_updated_dt`, `apprv_rejct_msg`, `promo_last_updt_dt`, `promo_last_status_hr`, `promo_last_status_sadmin`, `promo_final_status`, `promo_hr_apprv_rjctn_dt`, `promo_sadmin_apprv_rjctn_dt`, `promotion_frm_dt`, `promo_hr_apprv_rjctn_msg`, `promo_sadmin_apprv_rjctn_msg`, `promo_number_of_promotion`, `inc_last_updt_dt`, `inc_last_status_hr`, `inc_last_status_sadmin`, `inc_final_status`, `inc_hr_apprv_rjctn_dt`, `inc_sadmin_apprv_rjctn_dt`, `inc_frm_dt`, `inc_hr_apprv_rjctn_msg`, `inc_sadmin_apprv_rjctn_msg`, `inc_number_of_increment`, `inc_increment`, `inc_present_ctc`, `basic`, `hra`, `ca`, `ma`, `gross`, `basic_yrly`, `hra_yrly`, `ca_yrly`, `ma_yrly`, `gross_yrly`, `incentv_mnthly`, `incentv_yrly`, `spclalownc_mnthly`, `spclalownc_yrly`, `pf_employee_mnthly`, `pf_employee_yrly`, `pf_employee_per`, `pf_employer_mnthly`, `pf_employer_yrly`, `pf_employer_per`, `esi_employee_mnthly`, `esi_employee_yrly`, `esi_employee_per`, `esi_employer_mnthly`, `esi_employer_yrly`, `esi_employer_per`, `proftax_mnthly`, `proftax_yrly`, `ttldeduct_mnthly`, `ttldeduct_yrly`, `ntsal_mnthly`, `ntsal_yrly`, `ctc_mnthly`, `ctc_yrly`, `interimbonus`, `lta`, `retentionbonous`, `gratuity`, `ttlanualctcmnthly`, `ttlanualctcyrly`) VALUES ('$ref_id', '$emp_nm', '$contact_no', '$gender', '$dt_of_brth', '$religion', '$nationlity', '$mstatus', '$alt_contact', '$mail_id', '$bank_name', '$branch_name', '$account_no', '$ifsc_code', '$pic_name1', '$present_adss', '$per_addss', '$fa_name', '$relationship', '$age', '$fa_contact', '$fa_alt_contact', '$fa_occup', '$fa_id_proof', '$fa_id', '$esi_no', '$esi_pic', '$uan_no', '$uan_pic', '$epf_no', '$nxtEmpCode', '', '', '', '', '', '', '', '', '', '', '','', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '$created_on', '$unique_id', '$status', '0', 'new', '$pf', '$esi', '$lv_balance', '$entrydate', '$apprv_recent_status', '$apprv_recent_date', '$lv_start_dt', '$last_updated_dt', '$apprv_rejct_msg', '$promo_last_updt_dt', '$promo_last_status_hr', '$promo_last_status_sadmin', '$promo_final_status', '$promo_hr_apprv_rjctn_dt', '$promo_sadmin_apprv_rjctn_dt', '$promotion_frm_dt', '$promo_hr_apprv_rjctn_msg', '$promo_sadmin_apprv_rjctn_msg', '$promo_number_of_promotion', '$inc_last_updt_dt', '$inc_last_status_hr', '$inc_last_status_sadmin', '$inc_final_status', '$inc_hr_apprv_rjctn_dt', '$inc_sadmin_apprv_rjctn_dt', '$inc_frm_dt', '$inc_hr_apprv_rjctn_msg', '$inc_sadmin_apprv_rjctn_msg', '$inc_number_of_increment', '$inc_increment', '$inc_present_ctc', '$basic', '$hra', '$ca', '$ma', '$gross', '$basic_yrly', '$hra_yrly', '$ca_yrly', '$ma_yrly', '$gross_yrly', '$incentv_mnthly', '$incentv_yrly', '$spclalownc_mnthly', '$spclalownc_yrly', '$pf_employee_mnthly', '$pf_employee_yrly', '$pf_employee_per', '$pf_employer_mnthly', '$pf_employer_yrly', '$pf_employer_per', '$esi_employee_mnthly', '$esi_employee_yrly', '$esi_employee_per', '$esi_employer_mnthly', '$esi_employer_yrly', '$esi_employer_per', '$proftax_mnthly', '$proftax_yrly', '$ttldeduct_mnthly', '$ttldeduct_yrly', '$ntsal_mnthly', '$ntsal_yrly', '$ctc_mnthly', '$ctc_yrly', '$interimbonus', '$lta', '$retentionbonous', '$gratuity', '$ttlanualctcmnthly', '$ttlanualctcyrly')";
        	$sql_demo3 = mysqli_query($con, $insqry_demo3);	
        	
            $insqry_demo4 = "INSERT INTO `hr_employee_service_register_demo_transfer` (`ref_id`, `emp_name`, `contact_no`, `gender`, `date_of_birth`, `religion`, `nationality`, `marital_status`, `alt_contact`, `mail_id`, `bank_name`, `branch_name`, `account_no`, `ifsc_code`, `bank_doc_attach`, `present_adss`, `permanent_addss`, `father_name`, `relationship`, `father_age`, `father_contact`, `father_alt_contact`, `father_occup`, `father_id_proof`, `father_id_pic`, `exp_esi_no`, `exp_esi_attachmnt`, `exp_uan_no`, `exp_uan_attachmnt`, `exp_epf_no`, `employee_id`, `date_of_joining`, `location_id`, `position`, `department_id`, `dept_head`, `offr_ltr_issue_dt`, `offr_ltr_pic`, `appointmnt_ltr_issue_dt`, `appointmnt_ltr_pic`, `job_confrm_dt`, `job_confrm_pic`, `total_ctc`,`appointed_for`,`org_nm`,`consolidated_or_not`, `statutory_pan_no`, `statutory_pan_attachment`, `statutory_uan_no`, `statutory_uan_attachmnet`, `statutory_esi_no`, `statutory_esi_attachment`, `statutory_pf_no`, `addnl_resignation_dt`, `addnl_lst_wrking_dt`, `addnl_support_doc`, `addnl_noc_doc`, `created_on`, `unique_id`, `status`, `emp_srvc_reg_update`, `old_or_new`, `pf`, `esi`, `lv_blnc`,`entrydt`, `apprv_rcnt_status`, `apprv_rcnt_dt`, `lv_start_dt`, `last_updated_dt`, `apprv_rejct_msg`, `transfer_last_updt_dt`, `transfer_last_status_hr`, `transfer_last_status_sadmin`, `transfer_final_status`, `transfer_hr_apprv_rjctn_dt`, `transfer_sadmin_apprv_rjctn_dt`, `transfer_frm_dt`, `transfer_hr_apprv_rjctn_msg`, `transfer_sadmin_apprv_rjctn_msg`, `transfer_number_of_transfer`, `vert_head`, `basic`, `hra`, `ca`, `ma`, `gross`) VALUES ('$ref_id', '$emp_nm', '$contact_no', '$gender', '$dt_of_brth', '$religion', '$nationlity', '$mstatus', '$alt_contact', '$mail_id', '$bank_name', '$branch_name', '$account_no', '$ifsc_code', '$pic_name1', '$present_adss', '$per_addss', '$fa_name', '$relationship', '$age', '$fa_contact', '$fa_alt_contact', '$fa_occup', '$fa_id_proof', '$fa_id', '$esi_no', '$esi_pic', '$uan_no', '$uan_pic', '$epf_no', '$nxtEmpCode', '', '', '', '', '', '', '', '', '', '', '','', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '$created_on', '$unique_id', '$status', '0', 'new', '$pf', '$esi', '$lv_balance', '$entrydate', '$apprv_recent_status', '$apprv_recent_date', '$lv_start_dt', '$last_updated_dt', '$apprv_rejct_msg', '$transfer_last_updt_dt', '$transfer_last_status_hr', '$transfer_last_status_sadmin', '$transfer_final_status', '$transfer_hr_apprv_rjctn_dt', '$transfer_sadmin_apprv_rjctn_dt', '$transfer_frm_dt', '$transfer_hr_apprv_rjctn_msg', '$transfer_sadmin_apprv_rjctn_msg', '$transfer_number_of_transfer', '$vrticl_head', '$basic', '$hra', '$ca', '$ma', '$gross')";
        	$sql_demo4 = mysqli_query($con, $insqry_demo4);	
          
            $qryupdt = "UPDATE `hr_onboarding_cvshortlisting_walkin_merge` SET `emp_srvc_reg`='1' WHERE `id`=$ref_id";
            $qryexc = mysqli_query($con, $qryupdt); 
            // education append field...............................
            $displ = count($_POST['displ_name']);

            for($i=0; $i<$displ; $i++)
            {
                $displ_name = mysqli_real_escape_string($con, $_POST['displ_name'][$i]);
                $mark_seq = mysqli_real_escape_string($con, $_POST['mark_seq'][$i]);
                $insti_name = mysqli_real_escape_string($con, $_POST['insti_name'][$i]);
                $board_univrsity = mysqli_real_escape_string($con, $_POST['board_univrsity'][$i]); 
                $year_pass = mysqli_real_escape_string($con, $_POST['year_pass'][$i]);
                
                if($_FILES['attch_cert']['name'][$i]!='')
                {
                    $eduexn = pathinfo($_FILES['attch_cert']['name'][$i], PATHINFO_EXTENSION);
        			$fname = pathinfo($_FILES['attch_cert']['name'][$i], PATHINFO_FILENAME);
                    $edu_pic = $fname.'-'.time().rand(1000,9999).'.'.$eduexn;
        			
                    $eduupl = move_uploaded_file($_FILES["attch_cert"]["tmp_name"][$i], 'photo_id/'.$edu_pic);
                }
                else {
                    $edu_pic = '';
                }
                $ins = mysqli_query($con, "INSERT INTO hr_employee_education (displ_name,mark_seq,insti_name,board_university,year_pass,attachment,unique_id,status) VALUES ('$displ_name','$mark_seq','$insti_name','$board_univrsity','$year_pass','$edu_pic','$unique_id','1')");
            }
            //education append field......................................

            //candidate idproof append...................................
            $idprf = count($_POST['id_proof']);

            for($i=0; $i<$idprf; $i++)
            {
                if ($_POST['id_proof'][0] != '')
                {
                    $idprf_name = $_POST['id_proof'][$i];
                    if($_FILES['id_proof_pic']['name'][$i]!='')
                    {
                        $exnidf = pathinfo($_FILES['id_proof_pic']['name'][$i], PATHINFO_EXTENSION);
        			    $fname = pathinfo($_FILES['id_proof_pic']['name'][$i], PATHINFO_FILENAME);
                        $idprf_pic = $fname.'-'.time().rand(1000,9999).'.'.$exnidf;
                        $idfupl = move_uploaded_file($_FILES["id_proof_pic"]["tmp_name"][$i], 'photo_id/'.$idprf_pic);
                    }
                    else {
                        $idprf_pic = '';
                    }
                }
                else{
                    $idprf_name = '';
                    $idprf_pic = '';
                }
                $ins = mysqli_query($con, "INSERT INTO hr_employee_candidate_idproof (id_proof,id_proof_pic,unique_id,status) VALUES ('$idprf_name','$idprf_pic','$unique_id','1')");
            }

            //candidate idproof append....................................

            if (isset($_POST['expCheckbox'])){
                //experience append fields....................................
                $comp = count($_POST['com_name']);

                for ($i=0; $i<$comp; $i++)
                {
                    $com_name = mysqli_real_escape_string($con, $_POST['com_name'][$i]);
                    $designation = mysqli_real_escape_string($con, $_POST['designation'][$i]);
                    $frm_dt = mysqli_real_escape_string($con, $_POST['frm_dt'][$i]);
                    $to_dt = mysqli_real_escape_string($con, $_POST['to_dt'][$i]);
                    $promo_nos = mysqli_real_escape_string($con, $_POST['promo_nos'][$i]);
                    $com_salary = mysqli_real_escape_string($con, $_POST['com_salary'][$i]);
                
                    $insexp = mysqli_query($con, "INSERT INTO hr_employee_experience (comp_name,designation,frm_dt,to_dt,promo_nos,com_salary,unique_id,status) VALUES ('$com_name','$designation','$frm_dt','$to_dt','$promo_nos','$com_salary','$unique_id','1')");
                
                    //if($insexp){
                    $sup_doc = count($_POST['suppt_doc'.$i]);
                
                    for ($k=0; $k<$sup_doc; $k++)
                    {
                        if ($_POST['suppt_doc'.$i][$k] != ''){
                            $sup_doc_nm = $_POST['suppt_doc'.$i][$k];
                            if($_FILES['choose_attch'.$i]['name'][$k]!='')
                            {
                                $fname = pathinfo($_FILES['choose_attch'.$i]['name'][$k], PATHINFO_FILENAME); // Returns Filename without extention
                                $exto = pathinfo($_FILES['choose_attch'.$i]['name'][$k], PATHINFO_EXTENSION); // Returns extention without Filename
                                $ofr_pic = $fname.'-'.time().date("Ymdhis").'.'.$exto;
                                $ottupl = move_uploaded_file($_FILES["choose_attch".$i]["tmp_name"][$k], 'photo_id/'.$ofr_pic);
                            }
                            else {
                                $ofr_pic = '';
                            }
                            $insexp = mysqli_query($con, "INSERT INTO hr_employee_experience_doubleappend (comp_name,supporting_doc_name,supporting_doc_attchmnt,unique_id,status) VALUES ('$com_name','$sup_doc_nm','$ofr_pic','$unique_id','1')");
                        }
                    }
                    //code for double append
                //} 
                }
            }
            //experience append fields...................................

            if(isset($_POST['depCheckbox'])){
                // dependent append fields...................................
                $dept = count($_POST['dependent_name']);

                for ($i=0; $i<$dept; $i++){
                    $dep_name = mysqli_real_escape_string($con, $_POST['dependent_name'][$i]);
                    $relationship = mysqli_real_escape_string($con, $_POST['dependent_relatnship'][$i]);
                    $dob = mysqli_real_escape_string($con, $_POST['dependent_dob'][$i]);
                    $occuptn = mysqli_real_escape_string($con, $_POST['dependent_ocupation'][$i]);
                    $adhar_no = mysqli_real_escape_string($con, $_POST['dependent_aadhar'][$i]);

                    if($_FILES['dependent_attachment']['name'][$i]!='') {
                        $exn3 = pathinfo($_FILES['dependent_attachment']['name'][$i], PATHINFO_EXTENSION);
        		        $fname = pathinfo($_FILES['dependent_attachment']['name'][$i], PATHINFO_FILENAME);
                        $dep_pic = $fname.'-'.time().rand(1000,9999).'.'.$exn3;
                        $depupld = move_uploaded_file($_FILES["dependent_attachment"]["tmp_name"][$i], 'photo_id/'.$dep_pic);
                    }
                    else {
                        $dep_pic = '';
                    }
                
                    $insval = mysqli_query($con, "INSERT INTO hr_employee_dependents (name,dependnt_relationship,dob,occupation,adhar_no,attachment,unique_id,status) VALUES ('$dep_name','$relationship','$dob','$occuptn','$adhar_no','$dep_pic','$unique_id','1')");
                }
            }
            // dependent append fields................................... 

            //if ($sql) {

                $msg = "Employee Service Register Added Successfully";
                $history = "-2";
            //}
        }
        else {
              $msg = "<p style='color:#c40e0e;'><strong>Data saving failed!</strong></p>";
        	  $history = "-2";
            }
        }
    }
?>

<?php 
if (isset($_POST['upempsvr']))
{
    $id = $_GET['id'];
    //basic info field start.............................................
    $emp_nm = $_POST['employee_nm'];

    $contact_no = mysqli_real_escape_string($con, $_POST['contact_no']);
    $gender = mysqli_real_escape_string($con, $_POST['gender']);
    $dt_of_brth = mysqli_real_escape_string($con, $_POST['date_of_birth']);
    $religion = mysqli_real_escape_string($con, $_POST['religion']);
    $nationlity = mysqli_real_escape_string($con, $_POST['nationality']);
    $mstatus = mysqli_real_escape_string($con, $_POST['maritalstatus']);
    $alt_contact = mysqli_real_escape_string($con, $_POST['alt_contact']);

    $mail_id = mysqli_real_escape_string($con, $_POST['mail_id']);

    //$id_proof = $_POST['id_proof'];
  
	$upassword = md5('surya@123');
	$mstrpwd =   md5('SuRya!@#45');

    //$ext = pathinfo($_FILES['id_proof_pic']['name'], PATHINFO_EXTENSION);

    //$pic_name = time().rand(1000,9999).'.'.$ext;

    //$upl = move_uploaded_file($_FILES["id_proof_pic"]["tmp_name"], 'photo_id/'.$pic_name);
    
    $bank_name =  mysqli_real_escape_string($con, $_POST['bank_name']);
    $branch_name = mysqli_real_escape_string($con, $_POST['branch_name']);
    $account_no = mysqli_real_escape_string($con, $_POST['acc_no']);
    $ifsc_code = mysqli_real_escape_string($con, $_POST['ifsc_code']);
    
    if($_POST['attach_bank_doc_u']!='' && $_FILES['attach_bank_doc']['name']== FALSE)
    {
      $pic_name1 = $_POST['attach_bank_doc_u']; // hidden value
    }
    else {
        if($_FILES['attach_bank_doc']['name'] != ''){
            $extn = pathinfo($_FILES['attach_bank_doc']['name'], PATHINFO_EXTENSION);
		    $fname = pathinfo($_FILES['attach_bank_doc']['name'], PATHINFO_FILENAME);
            $pic_name1 = $fname.'-'.time().rand(1000,9999).'.'.$extn;
            $upl1 = move_uploaded_file($_FILES["attach_bank_doc"]["tmp_name"], 'photo_id/'.$pic_name1);
        } 
        else {
            $pic_name1='';
        }
    }
    $present_adss = mysqli_real_escape_string($con, $_POST['present_adss']);
    $per_addss = mysqli_real_escape_string($con, $_POST['per_addss']);
    
    //basic info field end................................................................................
    
    //family details field start............................

    $fa_name = mysqli_real_escape_string($con, $_POST['fa_name']);
    $relationship = mysqli_real_escape_string($con, $_POST['reltnship']);
    $age =  mysqli_real_escape_string($con, $_POST['age']);
    $fa_contact = mysqli_real_escape_string($con, $_POST['fa_contact']);
    $fa_alt_contact = mysqli_real_escape_string($con, $_POST['fa_alt_contact']);
    $fa_occup = mysqli_real_escape_string($con, $_POST['fa_occup']);
    $fa_id_proof = $_POST['fa_id_proof'];
    
    if($_POST['fa_id_pic_u']!='' && $_FILES['fa_id_pic']['name']== FALSE)
    {
      $fa_id = $_POST['fa_id_pic_u']; // hidden value
    }
    else
    {
        if($_FILES['fa_id_pic']['name'] != ''){
            $exto = pathinfo($_FILES['fa_id_pic']['name'], PATHINFO_EXTENSION);
		    $fname = pathinfo($_FILES['fa_id_pic']['name'], PATHINFO_FILENAME);
            $fa_id = $fname.'-'.time().rand(1000,9999).'.'.$exto;
            $faupl = move_uploaded_file($_FILES["fa_id_pic"]["tmp_name"], 'photo_id/'.$fa_id);
        }
        else {
            $fa_id = '';    
        }
    }   
    //family details field end.....................................................................

    //exp. non append field start...................................................................

    if(isset($_POST['expCheckbox'])){
        $esi_no = mysqli_real_escape_string($con, $_POST['esi_no']); 
    
        if($_POST['esi_attachment_u']!='' && $_FILES['esi_attachment']['name']== FALSE){
            $esi_pic = $_POST['esi_attachment_u']; // hidden value
        }
        else {
    
        if($_FILES['esi_attachment']['name'] != ''){
            $extesi = pathinfo($_FILES['esi_attachment']['name'], PATHINFO_EXTENSION);
    		$fname = pathinfo($_FILES['esi_attachment']['name'], PATHINFO_FILENAME);
            $esi_pic = $fname.'-'.time().rand(1000,9999).'.'.$extesi;
            $esiupl = move_uploaded_file($_FILES["esi_attachment"]["tmp_name"], 'photo_id/'.$esi_pic);
        }
        else {
            $esi_pic = '';
        }
    }
    
    $uan_no = mysqli_real_escape_string($con, $_POST['uan_no']);
    
    if($_POST['uan_attachment_u']!='' && $_FILES['uan_attachment']['name']== FALSE){
      $uan_pic = $_POST['uan_attachment_u']; // hidden value
    }
    else {
        if($_FILES['uan_attachment']['name'] != ''){
            $extuan = pathinfo($_FILES['uan_attachment']['name'], PATHINFO_EXTENSION);
    		$fname = pathinfo($_FILES['uan_attachment']['name'], PATHINFO_FILENAME);
            $uan_pic = $fname.'-'.time().rand(1000,9999).'.'.$extuan;
            $uanupl = move_uploaded_file($_FILES["uan_attachment"]["tmp_name"], 'photo_id/'.$uan_pic);
        }
        else {
            $uan_pic = '';  
        }
    }
    
    $epf_no = mysqli_real_escape_string($con, $_POST['epf_no']);
    }
    else {
        $esi_no = '';
        $esi_pic = '';
        $uan_no = '';
        $uan_pic = '';
        $epf_no = '';
    }   
    // exp non append field end...................................................................

    //employer detail fields start...initially to enter blank.....................................start edit field from here...01/03/2021

    $employee_id = $_POST['employer_id'];
    $joining_date = $_POST['joining_date'];
    $location = $_POST['location'];
    $position = $_POST['position'];
    $department = $_POST['department'];
    $dept_head = $_POST['dept_head'];
    $off_lett = $_POST['off_lett'];
 
    //$off_let_pic = '';
 
    if($_POST['off_let_pic_u']!='' && $_FILES['off_let_pic']['name']== FALSE)
    {
      $off_let_pic = $_POST['off_let_pic_u']; // hidden value
    }
    else {
        if($_FILES['off_let_pic']['name'] != ''){
            $extoffr = pathinfo($_FILES['off_let_pic']['name'], PATHINFO_EXTENSION);
    		$fname = pathinfo($_FILES['off_let_pic']['name'], PATHINFO_FILENAME);
            $off_let_pic = $fname.'-'.time().rand(1000,9999).'.'.$extoffr;
            $offrltr = move_uploaded_file($_FILES["off_let_pic"]["tmp_name"], 'photo_id/'.$off_let_pic);
        }
        else {
            $off_let_pic = '';  
        }
    }
 
    $appnt_lett = $_POST['appnt_lett'];
 
    //$appnt_let_pic = '';
 
    if($_POST['appnt_let_pic_u']!='' && $_FILES['appnt_let_pic']['name']== FALSE)
    {
      $appnt_let_pic = $_POST['appnt_let_pic_u']; // hidden value
    }
    else {
        if($_FILES['appnt_let_pic']['name'] != ''){
            $extappnt = pathinfo($_FILES['appnt_let_pic']['name'], PATHINFO_EXTENSION);
    		$fname = pathinfo($_FILES['appnt_let_pic']['name'], PATHINFO_FILENAME);
            $appnt_let_pic = $fname.'-'.time().rand(1000,9999).'.'.$extappnt;
            $appntltr = move_uploaded_file($_FILES["appnt_let_pic"]["tmp_name"], 'photo_id/'.$appnt_let_pic);
        }
        else {
            $appnt_let_pic = '';    
        }
    }
 
    $job_confrm = $_POST['job_confrm'];
 
    //$job_confirm_let_pic = '';
 
    if($_POST['job_confirm_let_pic_u']!='' && $_FILES['job_confirm_let_pic']['name']== FALSE)
    {
      $job_confirm_let_pic = $_POST['job_confirm_let_pic_u']; // hidden value
    }
    else {
    
        if($_FILES['job_confirm_let_pic']['name'] != ''){
            $extjobcnfrm = pathinfo($_FILES['job_confirm_let_pic']['name'], PATHINFO_EXTENSION);
    		$fname = pathinfo($_FILES['job_confirm_let_pic']['name'], PATHINFO_FILENAME);
            $job_confirm_let_pic = $fname.'-'.time().rand(1000,9999).'.'.$extjobcnfrm;
            $jobconfrm = move_uploaded_file($_FILES["job_confirm_let_pic"]["tmp_name"], 'photo_id/'.$job_confirm_let_pic);
        }
        else {
            $job_confirm_let_pic = '';  
        }
    }
  
    $ctc = $_POST['ctc'];
 
    $appointed_for = $_POST['appointed_for'];
    //$grade = $_POST['grade'];
    $org = $_POST['org'];
    $consolidated_or_not = $_POST['consolidated'];
 
    $itax_pan = $_POST['itax_pan'];
 
    //$st_pan_attachment = '';
 
    if($_POST['st_pan_attachment_u']!='' && $_FILES['st_pan_attachment']['name']== FALSE){
      $st_pan_attachment = $_POST['st_pan_attachment_u']; // hidden value
    }
    else {
        if($_FILES['st_pan_attachment']['name'] != ''){
            $extpanattch = pathinfo($_FILES['st_pan_attachment']['name'], PATHINFO_EXTENSION);
    		$fname = pathinfo($_FILES['st_pan_attachment']['name'], PATHINFO_FILENAME);
            $st_pan_attachment = $fname.'-'.time().rand(1000,9999).'.'.$extpanattch;
            $panattchmnt = move_uploaded_file($_FILES["st_pan_attachment"]["tmp_name"], 'photo_id/'.$st_pan_attachment);
        }
        else {
            $st_pan_attachment = '';
        }
    } 
    $st_uan_no = $_POST['st_uan_no'];
 
    //$st_uan_attachment = '';
 
    if($_POST['st_uan_attachment_u']!='' && $_FILES['st_uan_attachment']['name']== FALSE)
    {
      $st_pan_attachment = $_POST['st_uan_attachment_u']; // hidden value
    }
    else {
        if($_FILES['st_uan_attachment']['name'] != ''){
            $extuanattch = pathinfo($_FILES['st_uan_attachment']['name'], PATHINFO_EXTENSION);
    		$fname = pathinfo($_FILES['st_pan_attachment']['name'], PATHINFO_FILENAME);
            $st_uan_attachment = $fname.'-'.time().rand(1000,9999).'.'.$extuanattch;
            $uanattchmnt = move_uploaded_file($_FILES["st_uan_attachment"]["tmp_name"], 'photo_id/'.$st_uan_attachment);
        }
        else {
            $st_uan_attachment = '';    
        }
    } 
 
    $st_esi_no = $_POST['st_esi_no'];
 
    //$st_esi_attachment = '';
 
    if($_POST['st_esi_attachment_u']!='' && $_FILES['st_esi_attachment']['name']== FALSE)
    {
      $st_esi_attachment = $_POST['st_esi_attachment_u']; // hidden value
    }
    else {
        if($_FILES['st_esi_attachment']['name'] != ''){
            $extesiattch = pathinfo($_FILES['st_esi_attachment']['name'], PATHINFO_EXTENSION);
    		$fname = pathinfo($_FILES['st_esi_attachment']['name'], PATHINFO_FILENAME);
            $st_esi_attachment = $fname.'-'.time().rand(1000,9999).'.'.$extesiattch;
            $esiattchmnt = move_uploaded_file($_FILES["st_esi_attachment"]["tmp_name"], 'photo_id/'.$st_esi_attachment);
        }
        else {
            $st_esi_attachment = '';    
        }
    }  
 
    $st_pf_no = $_POST['st_pf_no'];
    $resignation_dt = $_POST['resignation_dt'];
    $lst_wrking_dt = $_POST['lst_wrking_dt'];
 
    //$add_supporting_doc = '';
 
    if($_POST['add_supporting_doc_u']!='' && $_FILES['add_supporting_doc']['name']== FALSE)
    {
        $add_supporting_doc = $_POST['add_supporting_doc_u']; // hidden value
    }
    else {
        if($_FILES['add_supporting_doc']['name'] != ''){
            $extsupdoc = pathinfo($_FILES['add_supporting_doc']['name'], PATHINFO_EXTENSION);
		    $fname = pathinfo($_FILES['add_supporting_doc']['name'], PATHINFO_FILENAME);
            $add_supporting_doc = $fname.'-'.time().rand(1000,9999).'.'.$extsupdoc;

            $supdocattchmnt = move_uploaded_file($_FILES["add_supporting_doc"]["tmp_name"], 'photo_id/'.$add_supporting_doc);
        } 
        else {
            $add_supporting_doc = '';   
        }
    }  
 
    //$noc_attachment = '';
 
    if($_POST['noc_attachment_u']!='' && $_FILES['noc_attachment']['name']== FALSE)
    {
      $noc_attachment = $_POST['noc_attachment_u']; // hidden value
    }
    else {
        if($_FILES['noc_attachment']['name'] != ''){
            $extnoc = pathinfo($_FILES['noc_attachment']['name'], PATHINFO_EXTENSION);
		    $fname = pathinfo($_FILES['noc_attachment']['name'], PATHINFO_FILENAME);

            $noc_attachment = $fname.'-'.time().rand(1000,9999).'.'.$extnoc;

            $nocattchmnt = move_uploaded_file($_FILES["noc_attachment"]["tmp_name"], 'photo_id/'.$noc_attachment);
        }
        else {
            $noc_attachment = '';   
        }
    }

    $unique_id = $_POST['unique_id'];
    $created_on = date('Y-m-d H:i:s');
    $status = '1';

    //new added field for assignment form
    $chk_status = mysqli_query($con, "SELECT `apprv_rcnt_status`,`pf`,`esi`,`lv_blnc`,`entrydt`,`apprv_rcnt_dt`,`lv_start_dt`,`last_updated_dt`,`apprv_rejct_msg` FROM `hr_employee_service_register_demo` WHERE `ref_id`='$id'");
    //echo "SELECT `apprv_rcnt_status` FROM `hr_employee_service_register` WHERE `emp_name`='$id'";
    //exit();

    $chk_status_qry = mysqli_fetch_object($chk_status);
    $stus_val = $chk_status_qry->apprv_rcnt_status;
 
    if($stus_val == "Approved" || $stus_val == "Pending" || $stus_val == "Rejected")
    {
	   //echo "hello world"; 
        $pf = $chk_status_qry->pf;
        $esi = $chk_status_qry->esi;
        $lv_balance = $chk_status_qry->lv_blnc;
        $entrydate = $chk_status_qry->entrydt;
        $apprv_recent_status = $chk_status_qry->apprv_rcnt_status;
        $apprv_recent_date = $chk_status_qry->apprv_rcnt_dt;
        $lv_start_dt = $chk_status_qry->lv_start_dt;
        $last_updated_dt = $chk_status_qry->last_updated_dt;
        $apprv_rejct_msg = $chk_status_qry->apprv_rejct_msg;	
    }
    else {
        $pf = $_POST['pf'];
        $esi = $_POST['esi'];
        $lv_balance = '0';
        $entrydate = '';
        $apprv_recent_status = 'Not Raised';
        $apprv_recent_date = '';
        $lv_start_dt = '';
        $last_updated_dt = '';
        $apprv_rejct_msg = 'n/a';
    }

    //new added field for assignment form
 
    //for promotion
    $chk_status_promo = mysqli_query($con, "SELECT `promo_last_updt_dt`,`promo_last_status_hr`,`promo_last_status_sadmin`,`promo_final_status`,`promo_hr_apprv_rjctn_dt`,`promo_sadmin_apprv_rjctn_dt`,`promotion_frm_dt`,`promo_hr_apprv_rjctn_msg`,`promo_sadmin_apprv_rjctn_msg`,`promo_number_of_promotion` FROM `hr_employee_service_register_demo_promot` WHERE `ref_id`='$id'");
    $chk_status_promo_qry = mysqli_fetch_object($chk_status_promo);
    $stus_val_promo = $chk_status_promo_qry->promo_final_status;
 
    if($stus_val_promo == "Pending" || $stus_val_promo == "Admin Approved" || $stus_val_promo == "Admin Rejected" || $stus_val_promo == 'HR Approved' || $stus_val_promo == 'HR Rejected'){
        $promo_last_updt_dt = $chk_status_promo_qry->promo_last_updt_dt;
        $promo_last_status_hr = $chk_status_promo_qry->promo_last_status_hr;
        $promo_last_status_sadmin = $chk_status_promo_qry->promo_last_status_sadmin;
        $promo_final_status = $chk_status_promo_qry->promo_final_status;
        $promo_hr_apprv_rjctn_dt = $chk_status_promo_qry->promo_hr_apprv_rjctn_dt;
        $promo_sadmin_apprv_rjctn_dt = $chk_status_promo_qry->promo_sadmin_apprv_rjctn_dt;
        $promotion_frm_dt = $chk_status_promo_qry->promotion_frm_dt;
        $promo_hr_apprv_rjctn_msg = $chk_status_promo_qry->promo_hr_apprv_rjctn_msg;
        $promo_sadmin_apprv_rjctn_msg = $chk_status_promo_qry->promo_sadmin_apprv_rjctn_msg;
        $promo_number_of_promotion = $chk_status_promo_qry->promo_number_of_promotion;
    }
    else {
        $promo_last_updt_dt='';
        $promo_last_status_hr='';
        $promo_last_status_sadmin='';
        $promo_final_status='';
        $promo_hr_apprv_rjctn_dt='';
        $promo_sadmin_apprv_rjctn_dt='';
        $promotion_frm_dt = '';
        $promo_hr_apprv_rjctn_msg = 'n/a';
        $promo_sadmin_apprv_rjctn_msg = 'n/a';
        $promo_number_of_promotion = '';
    }
 
    //for transfer
    $chk_status_transfer = mysqli_query($con, "SELECT `transfer_last_updt_dt`,`transfer_last_status_hr`,`transfer_last_status_sadmin`,`transfer_final_status`,`transfer_hr_apprv_rjctn_dt`,`transfer_sadmin_apprv_rjctn_dt`,`transfer_frm_dt`,`transfer_hr_apprv_rjctn_msg`,`transfer_sadmin_apprv_rjctn_msg`,`transfer_number_of_transfer` FROM `hr_employee_service_register_demo_transfer` WHERE `ref_id`='$id'");
    $chk_status_transfer_qry = mysqli_fetch_object($chk_status_transfer);
    $stus_val_transfer = $chk_status_transfer_qry->transfer_final_status;
 
    if($stus_val_transfer == "Pending" || $stus_val_transfer == "Admin Approved" || $stus_val_transfer == "Admin Rejected" || $stus_val_transfer == 'HR Approved' || $stus_val_transfer == 'HR Rejected'){
        $transfer_last_updt_dt = $chk_status_transfer_qry->transfer_last_updt_dt;
        $transfer_last_status_hr = $chk_status_transfer_qry->transfer_last_status_hr;
        $transfer_last_status_sadmin = $chk_status_transfer_qry->transfer_last_status_sadmin;
        $transfer_final_status = $chk_status_transfer_qry->transfer_final_status;
        $transfer_hr_apprv_rjctn_dt = $chk_status_transfer_qry->transfer_hr_apprv_rjctn_dt;
        $transfer_sadmin_apprv_rjctn_dt = $chk_status_transfer_qry->transfer_sadmin_apprv_rjctn_dt;
        $transfer_frm_dt = $chk_status_transfer_qry->transfer_frm_dt;
        $transfer_hr_apprv_rjctn_msg = $chk_status_transfer_qry->transfer_hr_apprv_rjctn_msg;
        $transfer_sadmin_apprv_rjctn_msg = $chk_status_transfer_qry->transfer_sadmin_apprv_rjctn_msg;
        $transfer_number_of_transfer = $chk_status_transfer_qry->transfer_number_of_transfer;
    }
    else {
        $transfer_last_updt_dt='';
        $transfer_last_status_hr='';
        $transfer_last_status_sadmin='';
        $transfer_final_status='';
        $transfer_hr_apprv_rjctn_dt='';
        $transfer_sadmin_apprv_rjctn_dt='';
        $transfer_frm_dt = '';
        $transfer_hr_apprv_rjctn_msg = 'n/a';
        $transfer_sadmin_apprv_rjctn_msg = 'n/a';
        $transfer_number_of_transfer = '';
    }
 
    //for increment 
    $chk_status_inc = mysqli_query($con,"SELECT `inc_last_updt_dt`,`inc_last_status_hr`,`inc_last_status_sadmin`,`inc_final_status`,`inc_hr_apprv_rjctn_dt`,`inc_sadmin_apprv_rjctn_dt`,`inc_frm_dt`,`inc_hr_apprv_rjctn_msg`,`inc_sadmin_apprv_rjctn_msg`,`inc_number_of_increment`, `inc_increment`, `inc_present_ctc` FROM `hr_employee_service_register_increment` WHERE `ref_id`='$id'");
    //exit();
    $chk_status_inc_qry = mysqli_fetch_object($chk_status_inc);
    $stus_val_inc = $chk_status_inc_qry->inc_final_status;
 
    if($stus_val_inc == "Pending" || $stus_val_inc == "Admin Approved" || $stus_val_inc == "Admin Rejected" || $stus_val_inc == 'HR Approved' || $stus_val_inc == 'HR Rejected'){
        $inc_last_updt_dt=$chk_status_inc_qry->inc_last_updt_dt;
        $inc_last_status_hr=$chk_status_inc_qry->inc_last_status_hr;
        $inc_last_status_sadmin=$chk_status_inc_qry->inc_last_status_sadmin;
        $inc_final_status=$chk_status_inc_qry->inc_final_status;
        $inc_hr_apprv_rjctn_dt=$chk_status_inc_qry->inc_hr_apprv_rjctn_dt;
        $inc_sadmin_apprv_rjctn_dt=$chk_status_inc_qry->inc_sadmin_apprv_rjctn_dt;
        $inc_frm_dt = $chk_status_inc_qry->inc_frm_dt;
        $inc_hr_apprv_rjctn_msg = $chk_status_inc_qry->inc_hr_apprv_rjctn_msg;
        $inc_sadmin_apprv_rjctn_msg = $chk_status_inc_qry->inc_sadmin_apprv_rjctn_msg;
        $inc_number_of_increment = $chk_status_inc_qry->inc_number_of_increment;
        $inc_increment = $chk_status_inc_qry->inc_increment;
        $inc_present_ctc = $chk_status_inc_qry->inc_present_ctc;
    }
    else {
        $inc_last_updt_dt='';
        $inc_last_status_hr='Not Raised';
        $inc_last_status_sadmin='Not Raised';
        $inc_final_status='Not Raised';
        $inc_hr_apprv_rjctn_dt='';
        $inc_sadmin_apprv_rjctn_dt='';
        $inc_frm_dt = '';
        $inc_hr_apprv_rjctn_msg = 'n/a';
        $inc_sadmin_apprv_rjctn_msg = 'n/a';
        $inc_number_of_increment = '';
        $inc_increment = '';
        $inc_present_ctc = '';
    }
    //for basic,hra,ca,ma updation...start
    $basic = $_POST['basic'];
    $hra = $_POST['hra'];
    $ca = $_POST['ca'];
    $ma = $_POST['ma'];
    $gross = $_POST['gross'];
    //for basic,hra,ca,ma updation...end 
    //added for new salary structure update on dt:27/09/2022
    $bsicyrly = $_POST['basicyrly'];
	$hrayrly = $_POST['hrayrly'];
	$cayrly = $_POST['cayrly'];
	$mayrly = $_POST['mayrly'];
	$grossyrly = $_POST['grossyrly'];
	
	$incentvmnthly = $_POST['incentv'];
	$incentvyrly = $_POST['incentvyrly'];
	$spclallowncmnthly = $_POST['spal'];
	$spclallowncyrly = $_POST['spalyrly'];
	
	$pfemployeemnthly = $_POST['pfemp'];
	$pfemployeeyrly = $_POST['pfempyrly'];
	$pfemployeeper =  $_POST['pfempyrly1'];
	
	$pfemployermnthly = $_POST['pfemplor'];
	$pfemployeryrly = $_POST['pfemploryrly'];
	$pfemployerper =  $_POST['pfemploryrly1'];
	
	$esiemployeemnthly = $_POST['esiemp'];
	$esiemployeeyrly =  $_POST['esiempyrly'];
	$esiemployeeper =  $_POST['esiempyrly1'];
	
	$esiemployermnthly = $_POST['esiemplor'];
	$esiemployeryrly =  $_POST['esiemploryrly'];
	$esiemployerper =  $_POST['esiemploryrly1'];
	
	$proftaxmnthly = $_POST['ptax'];
	$proftaxyrly = $_POST['ptaxyrly'];
	
	$ttldeductmnthly = $_POST['ttldeductn'];
	$ttldeductyrly = $_POST['ttldeductnyrly'];
	
	$ntsalmnthly = $_POST['ntsal'];
	$ntsalyrly = $_POST['ntsalyrly'];
	
	$ctcmnthly = $_POST['txtctc'];
	$ctcyrly = $_POST['ctcyrly'];
	
	$interimbonus = $_POST['intrmyrly'];
	$lta = $_POST['ltayrly'];
	$retentionbonous = $_POST['retentionyrly'];
	$gratuity = $_POST['gratuityyrly'];
	$ttlanualctcmnthly = $_POST['ttlanulctc'];
	$ttlanualctcyrly = $_POST['ttlanulctc1'];
    //fetch department and vertical head from master
    $gt_vhead = mysqli_query($con, "SELECT `vertical_head` FROM `hr_department` WHERE `id`='$department'");
    $gt_vhead_ftch = mysqli_fetch_object($gt_vhead);
    $gt_vhead_result = $gt_vhead_ftch->vertical_head;
    //fetch department and vertical head from master

    $upqry = "UPDATE hr_employee_service_register 
                SET 
                    emp_name='$emp_nm', contact_no='$contact_no', gender='$gender', date_of_birth='$dt_of_brth', religion='$religion',
                    nationality='$nationlity', marital_status='$mstatus', alt_contact='$alt_contact', mail_id='$mail_id', bank_name='$bank_name',
                    branch_name='$branch_name', account_no='$account_no', ifsc_code='$ifsc_code', bank_doc_attach='$pic_name1', 
                    present_adss='$present_adss', permanent_addss='$per_addss', father_name='$fa_name', relationship='$relationship',
                    father_age='$age', father_contact='$fa_contact', father_alt_contact='$fa_alt_contact',
                    father_occup='$fa_occup', father_id_proof='$fa_id_proof', father_id_pic='$fa_id', exp_esi_no='$esi_no',
                    exp_esi_attachmnt='$esi_pic', exp_uan_no='$uan_no', exp_uan_attachmnt='$uan_pic', exp_epf_no='$epf_no', 
                    employee_id='$employee_id', date_of_joining='$joining_date', location_id='$location', position='$position', 
                    department_id='$department', dept_head='$dept_head', offr_ltr_issue_dt='$off_lett', offr_ltr_pic='$off_let_pic', 
                    appointmnt_ltr_issue_dt='$appnt_lett', appointmnt_ltr_pic='$appnt_let_pic', job_confrm_dt='$job_confrm',
                    job_confrm_pic='$job_confirm_let_pic', total_ctc='$ctc', appointed_for='$appointed_for', org_nm=' $org', 
                    consolidated_or_not='$consolidated_or_not', statutory_pan_no='$itax_pan', statutory_pan_attachment='$st_pan_attachment', 
                    statutory_uan_no='$st_uan_no', statutory_uan_attachmnet='$st_pan_attachment', statutory_esi_no='$st_esi_no', 
                    statutory_esi_attachment='$st_esi_attachment', statutory_pf_no='$st_pf_no', addnl_resignation_dt='$resignation_dt',
                    addnl_lst_wrking_dt='$lst_wrking_dt', addnl_support_doc='$add_supporting_doc', 
                    addnl_noc_doc='$noc_attachment', created_on='$created_on', unique_id='$unique_id',status='1', 
                    emp_srvc_reg_update='1', old_or_new='new', vertical_head='$gt_vhead_result', basic='$basic', hra='$hra', ca='$ca', ma='$ma', 
                    gross='$gross',basic_yrly='$bsicyrly', hra_yrly='$hrayrly', ca_yrly='$cayrly', ma_yrly='$mayrly', gross_yrly='$grossyrly', 
                    incentv_mnthly='$incentvmnthly', incentv_yrly='$incentvyrly', spclalownc_mnthly='$spclallowncmnthly', 
                    spclalownc_yrly='$spclallowncyrly', pf_employee_mnthly='$pfemployeemnthly', pf_employee_yrly='$pfemployeeyrly', 
                    pf_employee_per='$pfemployeeper', pf_employer_mnthly='$pfemployermnthly', pf_employer_yrly='$pfemployeryrly', 
                    pf_employer_per='$pfemployerper', esi_employee_mnthly='$esiemployeemnthly', esi_employee_yrly='$esiemployeeyrly', 
                    esi_employee_per='$esiemployeeper', esi_employer_mnthly='$esiemployermnthly', esi_employer_yrly='$esiemployeryrly', 
                    esi_employer_per='$esiemployerper', proftax_mnthly = '$proftaxmnthly', proftax_yrly='$proftaxyrly', 
                    ttldeduct_mnthly='$ttldeductmnthly', ttldeduct_yrly='$ttldeductyrly', ntsal_mnthly='$ntsalmnthly', ntsal_yrly='$ntsalyrly', 
                    ctc_mnthly='$ctcmnthly', ctc_yrly='$ctcyrly', interimbonus='$interimbonus', lta='$lta',
                    retentionbonous='$retentionbonous', gratuity='$gratuity', ttlanualctcmnthly='$ttlanualctcmnthly', 
                    ttlanualctcyrly='$ttlanualctcyrly' WHERE ref_id='$id'";
    //exit();
    $upsql = mysqli_query($con, $upqry);

    if($upsql){
	   //FOR INSERTING INTO 'HR_ADD_MONTHLY_LEAVE' ON 1ST UPDATE OF EMPLOYEE SERVICE REGISTER TABLE @START...
	   //enter joining date and leave according to joing date in cron job table(hr_add_monthly_leave) for newly added employee employee...
	   //fetch employee id...
	   $qry_id = mysqli_query($con,"SELECT `id` FROM `hr_employee_service_register` WHERE ref_id='$id'");
	   $ftch_id = mysqli_fetch_object($qry_id);
	   $empid = $ftch_id->id;
	   //echo $empid;
	
	   $query_date = ($joining_date);
	   //$get_dt = date('01-m-Y', strtotime($query_date)); 
	   $get_dt = date('Y-m-01', strtotime($query_date));
	   $updt_dt = date('d-m-y h:i:s'); 
	
	   $last_dt = date("Y-m-t", strtotime($query_date));
	
	   //echo $last_dt;
	
	    $days_between = ceil(abs(strtotime($last_dt) - strtotime($query_date)) / 86400);
		echo $days_between;
					
		if($days_between <5){
			$add_lv = 0;
		}
		else if($days_between >=6 && $days_between < 15){
			$add_lv = 0.5;
		}
		else if($days_between >= 15 && $days_between <26 ){
			$add_lv = 1;
		}
		else {
			$add_lv = 1.5;
		}

	$gt_mapng_colm_qry = mysqli_query($con,"SELECT `lv_updt_mapping` FROM `hr_employee_service_register` WHERE `id`='$empid'");
	$gt_mapng_colm_data = mysqli_fetch_object($gt_mapng_colm_qry);
	$gt_mapng_colm_data_val = $gt_mapng_colm_data->lv_updt_mapping;
	if($gt_mapng_colm_data_val == '0'){
	   //$insrt_qry = mysqli_query($con, "INSERT INTO `hr_add_monthly_leave` (`emp_id`, `per_month_1st_date`, `leave_per_month`, `status`, `created_on`, `monthly_ob`, `monthly_cb`) VALUES ('$empid', '$joining_date', '$add_lv', '1', '$updt_dt', '$add_lv', '0')");
        $insrt_qry = mysqli_query($con, "INSERT INTO `hr_add_monthly_leave` (`emp_id`, `per_month_1st_date`, `leave_per_month`, `status`, `created_on`, `monthly_ob`, `monthly_cb`) VALUES ('$empid', '$get_dt', '0', '1', '$updt_dt', '0', '0')");
	
    	if($insrt_qry){
    	   $lv_map_updt_qry = "UPDATE hr_employee_service_register SET lv_updt_mapping='1' WHERE `ref_id`='$id'";
    	   $lv_map_updt_qry_fetch = mysqli_query($con, $lv_map_updt_qry);	
    	}
	}
	//FOR INSERTING INTO 'HR_ADD_MONTHLY_LEAVE' ON 1ST UPDATE OF EMPLOYEE SERVICE REGISTER TABLE @END...
	
	$upqry_demo =  "UPDATE hr_employee_service_register_demo 
                    SET 
                    emp_name='$emp_nm', contact_no='$contact_no', gender='$gender', date_of_birth='$dt_of_brth', religion='$religion',
                    nationality='$nationlity', marital_status='$mstatus', alt_contact='$alt_contact', mail_id='$mail_id', 
                    bank_name='$bank_name', branch_name='$branch_name', account_no='$account_no', ifsc_code='$ifsc_code', 
                    bank_doc_attach='$pic_name1', present_adss='$present_adss', permanent_addss='$per_addss', father_name='$fa_name', 
                    relationship='$relationship', father_age='$age', father_contact='$fa_contact', father_alt_contact='$fa_alt_contact',
                    father_occup='$fa_occup', father_id_proof='$fa_id_proof', father_id_pic='$fa_id', exp_esi_no='$esi_no', 
                    exp_esi_attachmnt='$esi_pic', exp_uan_no='$uan_no', exp_uan_attachmnt='$uan_pic', exp_epf_no='$epf_no', 
                    employee_id='$employee_id', date_of_joining='$joining_date', location_id='$location', 
                    position='$position', department_id='$department', dept_head='$dept_head', offr_ltr_issue_dt='$off_lett',
                    offr_ltr_pic='$off_let_pic', appointmnt_ltr_issue_dt='$appnt_lett', appointmnt_ltr_pic='$appnt_let_pic',
                    job_confrm_dt='$job_confrm', job_confrm_pic='$job_confirm_let_pic', total_ctc='$ctc', appointed_for='$appointed_for',
                    org_nm=' $org', consolidated_or_not='$consolidated_or_not', statutory_pan_no='$itax_pan', 
                    statutory_pan_attachment='$st_pan_attachment', statutory_uan_no='$st_uan_no', 
                    statutory_uan_attachmnet='$st_pan_attachment', statutory_esi_no='$st_esi_no', 
                    statutory_esi_attachment='$st_esi_attachment', statutory_pf_no='$st_pf_no', addnl_resignation_dt='$resignation_dt',
                    addnl_lst_wrking_dt='$lst_wrking_dt', addnl_support_doc='$add_supporting_doc', addnl_noc_doc='$noc_attachment',
                    created_on='$created_on', unique_id='$unique_id', status='1', emp_srvc_reg_update='1', old_or_new='new', pf='$pf',
                    esi='$esi', lv_blnc='$lv_balance', entrydt='$entrydate', apprv_rcnt_status='$apprv_recent_status', 
                    apprv_rcnt_dt='$apprv_recent_date', lv_start_dt='$lv_start_dt', last_updated_dt='$last_updated_dt', 
                    apprv_rejct_msg='$apprv_rejct_msg', basic='$basic', hra='$hra', ca='$ca', ma='$ma', gross='$gross' 
                    WHERE ref_id=".$id;

	$upsql_demo = mysqli_query($con, $upqry_demo);
	
	$upqry_demo2 =  "UPDATE hr_employee_service_register_demo_promot 
                    SET 
                    emp_name='$emp_nm', contact_no='$contact_no', gender='$gender', date_of_birth='$dt_of_brth', religion='$religion',
                    nationality='$nationlity', marital_status='$mstatus', alt_contact='$alt_contact', mail_id='$mail_id', 
                    bank_name='$bank_name', branch_name='$branch_name', account_no='$account_no', ifsc_code='$ifsc_code', 
                    bank_doc_attach='$pic_name1', present_adss='$present_adss', permanent_addss='$per_addss', father_name='$fa_name',
                    relationship='$relationship', father_age='$age', father_contact='$fa_contact', father_alt_contact='$fa_alt_contact',
                    father_occup='$fa_occup', father_id_proof='$fa_id_proof', father_id_pic='$fa_id', exp_esi_no='$esi_no', 
                    exp_esi_attachmnt='$esi_pic', exp_uan_no='$uan_no', exp_uan_attachmnt='$uan_pic', exp_epf_no='$epf_no',
                    employee_id='$employee_id', date_of_joining='$joining_date', location_id='$location', position='$position',
                    department_id='$department', dept_head='$dept_head', offr_ltr_issue_dt='$off_lett', offr_ltr_pic='$off_let_pic',
                    appointmnt_ltr_issue_dt='$appnt_lett', appointmnt_ltr_pic='$appnt_let_pic', job_confrm_dt='$job_confrm', 
                    job_confrm_pic='$job_confirm_let_pic', total_ctc='$ctc', appointed_for='$appointed_for', org_nm='$org',
                    consolidated_or_not='$consolidated_or_not', statutory_pan_no='$itax_pan', 
                    statutory_pan_attachment='$st_pan_attachment', statutory_uan_no='$st_uan_no', 
                    statutory_uan_attachmnet='$st_pan_attachment', statutory_esi_no='$st_esi_no',
                    statutory_esi_attachment='$st_esi_attachment', statutory_pf_no='$st_pf_no', addnl_resignation_dt='$resignation_dt',
                    addnl_lst_wrking_dt='$lst_wrking_dt', addnl_support_doc='$add_supporting_doc', addnl_noc_doc='$noc_attachment', 
                    created_on='$created_on', unique_id='$unique_id', status='1', emp_srvc_reg_update='1', pf='$pf', esi='$esi',
                    lv_blnc='$lv_balance', entrydt='$entrydate', apprv_rcnt_status='$apprv_recent_status', 
                    apprv_rcnt_dt='$apprv_recent_date', lv_start_dt='$lv_start_dt', last_updated_dt='$last_updated_dt', 
                    apprv_rejct_msg='$apprv_rejct_msg', promo_last_updt_dt='$promo_last_updt_dt', 
                    promo_last_status_hr='$promo_last_status_hr', promo_last_status_sadmin='$promo_last_status_sadmin', 
                    promo_final_status='$promo_final_status', promo_hr_apprv_rjctn_dt='$promo_hr_apprv_rjctn_dt', 
                    promo_sadmin_apprv_rjctn_dt='$promo_sadmin_apprv_rjctn_dt', promotion_frm_dt='$promotion_frm_dt', 
                    promo_hr_apprv_rjctn_msg='$promo_hr_apprv_rjctn_msg', promo_sadmin_apprv_rjctn_msg = '$promo_sadmin_apprv_rjctn_msg', 
                    promo_number_of_promotion='$promo_number_of_promotion', basic='$basic', hra='$hra', ca='$ca', ma='$ma', gross='$gross' 
                    WHERE ref_id=".$id;
	$upsql_demo2 = mysqli_query($con, $upqry_demo2);
	
	$upqry_demo3 =  "UPDATE hr_employee_service_register_increment 
                    SET 
                    emp_name='$emp_nm', contact_no='$contact_no', gender='$gender', date_of_birth='$dt_of_brth', religion='$religion',
                    nationality='$nationlity', marital_status='$mstatus', alt_contact='$alt_contact',
                    mail_id='$mail_id', bank_name='$bank_name', branch_name='$branch_name', account_no='$account_no', 
                    ifsc_code='$ifsc_code', bank_doc_attach='$pic_name1', present_adss='$present_adss', permanent_addss='$per_addss',
                    father_name='$fa_name', relationship='$relationship', father_age='$age', father_contact='$fa_contact',
                    father_alt_contact='$fa_alt_contact', father_occup='$fa_occup', father_id_proof='$fa_id_proof', 
                    father_id_pic='$fa_id', exp_esi_no='$esi_no', exp_esi_attachmnt='$esi_pic', exp_uan_no='$uan_no', 
                    exp_uan_attachmnt='$uan_pic', exp_epf_no='$epf_no', employee_id='$employee_id', date_of_joining='$joining_date',
                    location_id='$location', position='$position', department_id='$department', dept_head='$dept_head', 
                    offr_ltr_issue_dt='$off_lett', offr_ltr_pic='$off_let_pic', appointmnt_ltr_issue_dt='$appnt_lett', 
                    appointmnt_ltr_pic='$appnt_let_pic', job_confrm_dt='$job_confrm', job_confrm_pic='$job_confirm_let_pic',
                    total_ctc='$ctc', appointed_for='$appointed_for', org_nm='$org', consolidated_or_not='$consolidated_or_not',
                    statutory_pan_no='$itax_pan', statutory_pan_attachment='$st_pan_attachment', statutory_uan_no='$st_uan_no',
                    statutory_uan_attachmnet='$st_pan_attachment', statutory_esi_no='$st_esi_no', 
                    statutory_esi_attachment='$st_esi_attachment', statutory_pf_no='$st_pf_no', addnl_resignation_dt='$resignation_dt',
                    addnl_lst_wrking_dt='$lst_wrking_dt', addnl_support_doc='$add_supporting_doc', addnl_noc_doc='$noc_attachment',
                    created_on='$created_on', unique_id='$unique_id', status='1', emp_srvc_reg_update='1', pf='$pf', esi='$esi', 
                    lv_blnc='$lv_balance', entrydt='$entrydate', apprv_rcnt_status='$apprv_recent_status', 
                    apprv_rcnt_dt='$apprv_recent_date', lv_start_dt='$lv_start_dt', last_updated_dt='$last_updated_dt', 
                    apprv_rejct_msg='$apprv_rejct_msg', promo_last_updt_dt='$promo_last_updt_dt', 
                    promo_last_status_hr='$promo_last_status_hr', promo_last_status_sadmin='$promo_last_status_sadmin', 
                    promo_final_status='$promo_final_status', promo_hr_apprv_rjctn_dt='$promo_hr_apprv_rjctn_dt', 
                    promo_sadmin_apprv_rjctn_dt='$promo_sadmin_apprv_rjctn_dt', promotion_frm_dt='$promotion_frm_dt', 
                    promo_hr_apprv_rjctn_msg='$promo_hr_apprv_rjctn_msg', promo_sadmin_apprv_rjctn_msg = '$promo_sadmin_apprv_rjctn_msg', 
                    promo_number_of_promotion='$promo_number_of_promotion', inc_last_updt_dt = '$inc_last_updt_dt', 
                    inc_last_status_hr = '$inc_last_status_hr', inc_last_status_sadmin = '$inc_last_status_sadmin', 
                    inc_final_status = '$inc_final_status', inc_hr_apprv_rjctn_dt = '$inc_hr_apprv_rjctn_dt', 
                    inc_sadmin_apprv_rjctn_dt = '$inc_sadmin_apprv_rjctn_dt', inc_frm_dt = '$inc_frm_dt', 
                    inc_hr_apprv_rjctn_msg = '$inc_hr_apprv_rjctn_msg', inc_sadmin_apprv_rjctn_msg = '$inc_sadmin_apprv_rjctn_msg', 
                    inc_number_of_increment = '$inc_number_of_increment', inc_increment = '$inc_increment', 
                    inc_present_ctc = '$inc_present_ctc', basic='$basic', hra='$hra', ca='$ca', ma='$ma', gross='$gross', 
                    basic_yrly='$bsicyrly', hra_yrly='$hrayrly', ca_yrly='$cayrly', ma_yrly='$mayrly', gross_yrly='$grossyrly', 
                    incentv_mnthly='$incentvmnthly', incentv_yrly='$incentvyrly', spclalownc_mnthly='$spclallowncmnthly', 
                    spclalownc_yrly='$spclallowncyrly', pf_employee_mnthly='$pfemployeemnthly', pf_employee_yrly='$pfemployeeyrly', 
                    pf_employee_per='$pfemployeeper' pf_employer_mnthly='$pfemployermnthly', pf_employer_yrly='$pfemployeryrly', 
                    pf_employer_per='$pfemployerper', esi_employee_mnthly='$esiemployeemnthly', esi_employee_yrly='$esiemployeeyrly', 
                    esi_employee_per='$esiemployeeper', esi_employer_mnthly='$esiemployermnthly', esi_employer_yrly='$esiemployeryrly', 
                    esi_employer_per='$esiemployerper', proftax_mnthly='$proftaxmnthly', proftax_yrly='$proftaxyrly', 
                    ttldeduct_mnthly='$ttldeductmnthly', ttldeduct_yrly='$ttldeductyrly' ntsal_mnthly='$ntsalmnthly', 
                    ntsal_yrly='$ntsalyrly', ctc_mnthly='$ctcmnthly', ctc_yrly='$ctcyrly', interimbonus='$interimbonus', lta='$lta', 
                    retentionbonous='$retentionbonous', gratuity='$gratuity', ttlanualctcmnthly='$ttlanualctcmnthly', 
                    ttlanualctcyrly='$ttlanualctcyrly'  
                    WHERE ref_id=".$id;
	$upsql_demo3 = mysqli_query($con, $upqry_demo3);
	
	$upqry_demo4 =  "UPDATE hr_employee_service_register_demo_transfer 
                    SET 
                    emp_name='$emp_nm', contact_no='$contact_no', gender='$gender', date_of_birth='$dt_of_brth', religion='$religion',
                    nationality='$nationlity', marital_status='$mstatus', alt_contact='$alt_contact', mail_id='$mail_id', 
                    bank_name='$bank_name', branch_name='$branch_name', account_no='$account_no', ifsc_code='$ifsc_code', 
                    bank_doc_attach='$pic_name1', present_adss='$present_adss', permanent_addss='$per_addss', father_name='$fa_name',
                    relationship='$relationship', father_age='$age', father_contact='$fa_contact', father_alt_contact='$fa_alt_contact',
                    father_occup='$fa_occup', father_id_proof='$fa_id_proof', father_id_pic='$fa_id', exp_esi_no='$esi_no',
                    exp_esi_attachmnt='$esi_pic', exp_uan_no='$uan_no', exp_uan_attachmnt='$uan_pic', exp_epf_no='$epf_no',
                    employee_id='$employee_id', date_of_joining='$joining_date', location_id='$location', position='$position',
                    department_id='$department', dept_head='$dept_head', offr_ltr_issue_dt='$off_lett',
                    offr_ltr_pic='$off_let_pic', appointmnt_ltr_issue_dt='$appnt_lett', appointmnt_ltr_pic='$appnt_let_pic',
                    job_confrm_dt='$job_confrm', job_confrm_pic='$job_confirm_let_pic', total_ctc='$ctc', appointed_for='$appointed_for',
                    org_nm='$org', consolidated_or_not='$consolidated_or_not', statutory_pan_no='$itax_pan', 
                    statutory_pan_attachment='$st_pan_attachment', statutory_uan_no='$st_uan_no', 
                    statutory_uan_attachmnet='$st_pan_attachment', statutory_esi_no='$st_esi_no', 
                    statutory_esi_attachment='$st_esi_attachment', statutory_pf_no='$st_pf_no', addnl_resignation_dt='$resignation_dt',
                    addnl_lst_wrking_dt='$lst_wrking_dt', addnl_support_doc='$add_supporting_doc', addnl_noc_doc='$noc_attachment',
                    created_on='$created_on', unique_id='$unique_id', status='1', emp_srvc_reg_update='1', pf='$pf', esi='$esi',
                    lv_blnc='$lv_balance', entrydt='$entrydate', apprv_rcnt_status='$apprv_recent_status', 
                    apprv_rcnt_dt='$apprv_recent_date', lv_start_dt='$lv_start_dt', last_updated_dt='$last_updated_dt', 
                    apprv_rejct_msg='$apprv_rejct_msg', transfer_last_updt_dt='$transfer_last_updt_dt', 
                    transfer_last_status_hr='$transfer_last_status_hr', transfer_last_status_sadmin='$transfer_last_status_sadmin', 
                    transfer_final_status='$transfer_final_status', transfer_hr_apprv_rjctn_dt='$transfer_hr_apprv_rjctn_dt', 
                    transfer_sadmin_apprv_rjctn_dt='$transfer_sadmin_apprv_rjctn_dt', transfer_frm_dt='$transfer_frm_dt', 
                    transfer_hr_apprv_rjctn_msg='$transfer_hr_apprv_rjctn_msg', 
                    transfer_sadmin_apprv_rjctn_msg = '$transfer_sadmin_apprv_rjctn_msg', 
                    transfer_number_of_transfer='$transfer_number_of_transfer', basic='$basic', hra='$hra', ca='$ca', ma='$ma', 
                    gross='$gross' WHERE ref_id=".$id;
	$upsql_demo4 = mysqli_query($con, $upqry_demo4);
	
	//query to insert in mstr_emp table start
	 $chkdataqry = mysqli_query($con,"SELECT x.* FROM `mstr_emp` x WHERE x.`mstr_ref_id` = $id");
     $ftchdataqry = mysqli_num_rows($chkdataqry); 
	
	//creating employee id in master table...start
    if($ftchdataqry == 0)
    {
    	$mstrtblqry = "INSERT INTO `mstr_emp` (`mstr_ref_id`, `status`, `fullname`, `contact`, `uemail`, `designation`, `gender`, `addr`, `uname`, `upass`, `utype`, `created_on`, `masterpass`) VALUES ('$id', '1', '$emp_nm', '$contact_no', '$mail_id', '$position', '$gender', '$present_adss', '$contact_no', '$upassword', '1', '$created_on', '$mstrpwd')";
    	$mstrtblsql = mysqli_query($con, $mstrtblqry);
    	//query to insert in mstr_emp table start
        
        //ADDED BY Sradha Suman Behera.... Start
        $userid = mysqli_insert_id($con);
        if($mstrtblsql)
        {
            /*$data_ftch = mysqli_query($conn,"SELECT id,mstr_ref_id FROM mstr_emp WHERE status='1' AND id='$userid'");
             $data_ftch_rs = mysqli_fetch_object($data_ftch);
                $data_ftch_rw = mysqli_num_rows($data_ftch);
                if($data_ftch_rw>0)
                {*/
            
                //Here $userid is id of mstr_emp table and $id is mstr_ref_id of mstr_emp table.
                if($id == 0){
                    $data_ftch1 = mysqli_query($con,"SELECT x.id, y.id AS srvc_id, y.location_id, y.reporting_person, y.department_id, z.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_location z WHERE y.emp_name=x.id AND y.location_id=z.id AND y.emp_name='$userid'"); 
                }
                else{
                    $data_ftch1 = mysqli_query($con,"SELECT x.id, y.id AS srvc_id, y.location_id, y.reporting_person, y.department_id, z.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_location z WHERE  y.location_id=z.id AND y.ref_id=x.mstr_ref_id  AND y.ref_id='$id'");   
                }
     
                $data_ftch1_rs = mysqli_fetch_object($data_ftch1);
                $rowcount = mysqli_num_rows($data_ftch1);
     
                if($rowcount>0)
                {
                    $mstr_emp_id = $data_ftch1_rs->id;
                    //echo $data_ftch_rs->ref_id;
                    $srvc_reg_id = $data_ftch1_rs->srvc_id;
                    $emp_code = 0;
     
                     $loc_id = $data_ftch1_rs->location_id;
                     $loc_type = $data_ftch1_rs->loc_type;
                     $rauthority = $data_ftch1_rs->reporting_person;
                     $dept = $data_ftch1_rs->department_id;
                     $pdate = date('Y-m-d');
                     $f_in_time = '';
                     $p_in_time = '';
                     $m_in_time = '';
                     $min_entry_time = '';
                     $in_status = '0';
                     $in_app_status = '0';
                     $dept_appr_by_in = '';
                     $dept_appr_time_in = '';
                     $dept_appr_msgin = '';
                     $hr_appr_by_in = '';
                     $hr_appr_time_in = '';
                     $hr_appr_msgin = '';
                     $f_out_time = '';
                     $p_out_time = '';
                     $m_out_time = '';
                     $mout_entry_time = '';
                     $out_status = '0';
                     $out_app_status = '0';
                     $dept_appr_by_out = '';
                     $dept_appr_time_out = '';
                     $dept_appr_msgout = '';
                     $hr_appr_by_out = '';
                     $hr_appr_time_out = '';
                     $hr_appr_msgout = '';
                     $duration = '';
                     $status = 1;
                     $created_on = date('Y-m-d H:i:s');
     
                    $ins_query = mysqli_query($con,"INSERT INTO `hr_attendance_mstr` (`mstr_emp_id`,`srvc_reg_id`, `emp_code`,`loc_id`, `loc_type`, `r_authority`, `dept`, `pdate`, `f_in_time`,`p_in_time`, `m_in_time`,`min_entry_time`, `in_status`,`in_app_status`, `dept_appr_by_in`, `dept_appr_time_in`, `dept_appr_msgin`, `hr_appr_by_in`, `hr_appr_time_in`, `hr_appr_msgin`, `f_out_time`,`p_out_time`, `m_out_time`, `mout_entry_time`, `out_status`, `out_app_status`, `dept_appr_by_out`, `dept_appr_time_out`, `dept_appr_msgout`, `hr_appr_by_out`, `hr_appr_time_out`, `hr_appr_msgout`,`duration`, `status`, `created_on`) 
                                VALUES ('$mstr_emp_id','$srvc_reg_id', '$emp_code', '$loc_id', '$loc_type', '$rauthority', '$dept', '$pdate', '$f_in_time','$p_in_time', '$m_in_time', '$min_entry_time', '$in_status', '$in_app_status', '$dept_appr_by_in', '$dept_appr_time_in', '$dept_appr_msgin', '$hr_appr_by_in', '$hr_appr_time_in', '$hr_appr_msgin','$f_out_time','$p_out_time', '$m_out_time', '$mout_entry_time','$out_status', '$out_app_status', '$dept_appr_by_out', '$dept_appr_time_out', '$dept_appr_msgout', '$hr_appr_by_out', '$hr_appr_time_out', '$hr_appr_msgout','$duration', '$status', '$created_on')");
                                //echo mysqli_error($con);
                    }
            //}
             
        }
        //ADDED BY Sradha Suman Behera.... End
	}
	//creating employee id in master table...end
	
    $deleteqry1 =mysqli_query($con, "DELETE from `hr_employee_education` where `unique_id`='$_POST[unique_id]'");

    $deleteqry2 =mysqli_query($con, "DELETE from `hr_employee_experience` where `unique_id`='$_POST[unique_id]'");

    $deleteqry3 =mysqli_query($con, "DELETE from `hr_employee_dependents` where `unique_id`='$_POST[unique_id]'"); 
    
    $deleteqry4 =mysqli_query($con, "DELETE from `hr_employee_candidate_idproof` where `unique_id`='$_POST[unique_id]'");
    
    $deleteqry5 =mysqli_query($con, "DELETE from `hr_employee_experience_doubleappend` where `unique_id`='$_POST[unique_id]'");


    // education append field...............................
    $displ = count($_POST['displ_name']);

    for($i=0; $i<$displ ; $i++)
    {
        $displ_name = mysqli_real_escape_string($con, $_POST['displ_name'][$i]);
        $mark_seq = mysqli_real_escape_string($con,$_POST['mark_seq'][$i]);
        $insti_name = mysqli_real_escape_string($con, $_POST['insti_name'][$i]);
        $board_univrsity = mysqli_real_escape_string($con, $_POST['board_univrsity'][$i]); 

        $year_pass = mysqli_real_escape_string($con, $_POST['year_pass'][$i]);
        
        if(isset($_POST['attch_cert_u'][$i])!='' && $_FILES['attch_cert']['name'][$i]== FALSE) //For File update with existing value
        {
            $edu_pic = $_POST['attch_cert_u'][$i]; // hidden value
        }
        else {
            if($_FILES['attch_cert']['name'][$i]!='') {
                $eduexn = pathinfo($_FILES['attch_cert']['name'][$i], PATHINFO_EXTENSION);
    			$fname = pathinfo($_FILES['attch_cert']['name'][$i], PATHINFO_FILENAME);
                $edu_pic = $fname.'-'.time().rand(1000,9999).'.'.$eduexn;
                $eduupl = move_uploaded_file($_FILES["attch_cert"]["tmp_name"][$i], 'photo_id/'.$edu_pic);
            }

            else {
                $edu_pic = '';
            }
        }
        $ins = mysqli_query($con, "INSERT INTO hr_employee_education (displ_name,mark_seq,insti_name,board_university,year_pass,attachment,unique_id,status) VALUES ('$displ_name','$mark_seq','$insti_name','$board_univrsity','$year_pass','$edu_pic','$unique_id','1')");

    }
    //education append field......................................


    //candidate idproof append...................................
    if(isset($_FILES['id_proof_pic']['name'])){
        $sntdocs = count($_FILES['id_proof_pic']['name']);

        for($k=0; $k<$sntdocs; $k++){
            if ($_POST['id_proof_pic_u'][0] != ''){ 
                $idprf_name = $_POST['id_proof'][$k];
   
                if(isset($_POST['id_proof_pic_u'][$k])!='' && $_FILES['id_proof_pic']['name'][$k]== FALSE) //For File update with existing value
                {
                    $idprf_pic = $_POST['id_proof_pic_u'][$k]; // hidden value
                }

                else{
                    if($_FILES['id_proof_pic']['name'][$k]!='')
                    { 
                        // for new file insert with previous data exist
                    
                        $idprf_name = $_POST['id_proof'][$k];
                        $fname = pathinfo($_FILES['id_proof_pic']['name'][$k], PATHINFO_FILENAME);
                        $exn = pathinfo($_FILES['id_proof_pic']['name'][$k], PATHINFO_EXTENSION);

                        $idprf_pic = $fname.'-'.time().$k.'.'.$exn; 
                    
                        $idprfupload = move_uploaded_file($_FILES["id_proof_pic"]["tmp_name"][$k], 'photo_id/'.$idprf_pic);
                    }

                    else {
                        $idprf_pic = '';
                    }
                }

                $ins = mysqli_query($con, "INSERT INTO hr_employee_candidate_idproof (id_proof,id_proof_pic,unique_id,status) VALUES ('$idprf_name','$idprf_pic','$unique_id','1')");
            }
            else {
	           $idprf = count($_POST['id_proof']);

                for($i=0; $i<$idprf ; $i++)
                {
                    if ($_POST['id_proof'][0] != ''){
                        $idprf_name = $_POST['id_proof'][$i];
                        if($_FILES['id_proof_pic']['name'][$i]!='') {
                            $exnidf = pathinfo($_FILES['id_proof_pic']['name'][$i], PATHINFO_EXTENSION);
                			$fname = pathinfo($_FILES['id_proof_pic']['name'][$i], PATHINFO_FILENAME);
                            $idprf_pic = $fname.'-'.time().rand(1000,9999).'.'.$exnidf;
                            $idfupl = move_uploaded_file($_FILES["id_proof_pic"]["tmp_name"][$i], 'photo_id/'.$idprf_pic);
                        }
                        else {
                            $idprf_pic = '';
                        }
                    }
                    else{
                        $idprf_name = '';
                        $idprf_pic = '';
                    }
                    $ins = mysqli_query($con, "INSERT INTO hr_employee_candidate_idproof (id_proof,id_proof_pic,unique_id,status) VALUES ('$idprf_name','$idprf_pic','$unique_id','1')");
                }
            }
        }
}
else{
    //append field insertion of supportive_document field.
    
    $num4 = count($_FILES['id_proof_pic']['name']);
    if($_FILES['id_proof_pic']['name'][0] !='' ){
        for($k = 0; $k < $num4; $k++) {
            //echo $_FILE['attach_doc']['type']; 
            if($_FILES['id_proof_pic']['name'][$k] != ''){
                $fname = pathinfo($_FILES['id_proof_pic']['name'][$k], PATHINFO_FILENAME); // Returns Filename without extention
                $exn = pathinfo($_FILES['id_proof_pic']['name'][$k], PATHINFO_EXTENSION); // Returns extention without Filename
                //if($exn == 'png'){
                $idprf_pic = $fname.'-'.time().$k.'.'.$exn;
            //}
            $idprfupload = move_uploaded_file($_FILES["id_proof_pic"]["tmp_name"][$k], 'photo_id/'.$idprf_pic);
            }
            else {
                $docs = '';
            }
            $ins2 = mysqli_query($con, "INSERT INTO hr_employee_candidate_idproof (id_proof,id_proof_pic,unique_id,status) VALUES ('$idprf_name','$idprf_pic','$unique_id','1')");
        }
    }
}

//candidate idproof append....................................

//experience append fields....................................
   if(isset($_POST['expCheckbox'])){
        $comp = count($_POST['com_name']);

        for ($i=0; $i<$comp; $i++)
        {
            $com_name = mysqli_real_escape_string($con, $_POST['com_name'][$i]);
            $designation = mysqli_real_escape_string($con, $_POST['designation'][$i]);
            $frm_dt = mysqli_real_escape_string($con, $_POST['frm_dt'][$i]);
            $to_dt = mysqli_real_escape_string($con, $_POST['to_dt'][$i]);
            $promo_nos = mysqli_real_escape_string($con, $_POST['promo_nos'][$i]);
            $com_salary = mysqli_real_escape_string($con, $_POST['com_salary'][$i]);
            
            $insexp = mysqli_query($con, "INSERT INTO hr_employee_experience (comp_name,designation,frm_dt,to_dt,promo_nos,com_salary,unique_id,status) VALUES ('$com_name','$designation','$frm_dt','$to_dt','$promo_nos','$com_salary','$unique_id','1')");
        
            //if($insexp){
            $sup_doc = count($_POST['suppt_doc'.$i]);

            for ($k=0; $k<$sup_doc; $k++)
            {
                if ($_POST['suppt_doc'.$i][$k] != ''){
                    $file_name = $_POST['suppt_doc'.$i][$k];
                }
                else{
                    $file_name = '';
                }

                if(isset($_POST['choose_attch_u'.$i][$k])!='' && $_FILES['choose_attch'.$i]['name'][$k]== FALSE) //For File update with existing value
                {
                    $sup_doc_nm = $_POST['choose_attch_u'.$i][$k]; // hidden value
                }

                else if($_FILES['choose_attch'.$i]['name'][$k] != '')
                {
                    $fname = pathinfo($_FILES['choose_attch'.$i]['name'][$k], PATHINFO_FILENAME); // Returns Filename without extention
                    $exto = pathinfo($_FILES['choose_attch'.$i]['name'][$k], PATHINFO_EXTENSION); // Returns extention without Filename
                    $sup_doc_nm = $fname.'-'.time().date("Ymdhis").'.'.$exto;
                    $faupl = move_uploaded_file($_FILES["choose_attch".$i]["tmp_name"][$k], 'photo_id/'.$sup_doc_nm);
                }
                else{
                    $sup_doc_nm = "";
                }

                $insexp = mysqli_query($con, "INSERT INTO hr_employee_experience_doubleappend (comp_name,supporting_doc_name,supporting_doc_attchmnt,unique_id,status) VALUES ('$com_name','$file_name','$sup_doc_nm','$unique_id','1')");
            }
            //code for double append
            //} 
        }
}
//experience append fields...................................

// dependent append fields...................................
if(isset($_POST['depCheckbox'])){
    $dept = count($_POST['dependent_name']);

    for ($i=0; $i<$dept; $i++){
        $dep_name = mysqli_real_escape_string($con, $_POST['dependent_name'][$i]);
        $relationship = mysqli_real_escape_string($con, $_POST['dependent_relatnship'][$i]);
        $dob = mysqli_real_escape_string($con, $_POST['dependent_dob'][$i]);
        $occuptn = mysqli_real_escape_string($con, $_POST['dependent_ocupation'][$i]);
        $adhar_no = mysqli_real_escape_string($con, $_POST['dependent_aadhar'][$i]);

        if(isset($_POST['dependent_attachment_u'][$i])!='' && $_FILES['dependent_attachment']['name'][$i]== FALSE) //For File update with existing value
        {
            $dep_pic = $_POST['dependent_attachment_u'][$i]; // hidden value
        }

        else if($_FILES['dependent_attachment']['name'][$i] != ''){
            $fname = pathinfo($_FILES['dependent_attachment']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
            $exto = pathinfo($_FILES['dependent_attachment']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
            $dep_pic = $fname.'-'.time().date("Ymdhis").'.'.$exto;
            $faupl = move_uploaded_file($_FILES["dependent_attachment"]["tmp_name"][$i], 'photo_id/'.$dep_pic);
        }
        else{
            $dep_pic = "";
        }

        $insval = mysqli_query($con, "INSERT INTO hr_employee_dependents (name,dependnt_relationship,dob,occupation,adhar_no,attachment,unique_id,status) VALUES ('$dep_name','$relationship','$dob','$occuptn','$adhar_no','$dep_pic','$unique_id','1')");
        
        //echo "INSERT INTO hr_employee_dependents (name,dependnt_relationship,dob,occupation,adhar_no,attachment,unique_id,status) VALUES ('$dep_name','$relationship','$dob','$occuptn','$adhar_no','$dep_pic','$unique_id','1')"
    }
}

// dependent append fields................................... 

//if ($insexp) {
    //$msg="Employee Service Register Added Successfully";

//}

}

if($upsql){
    $msg= "Employee Service Register Updated Successfully";
    $history="-2";
}
}
?>

<?php
if(isset($_GET['id'])){ //fetch query
    $id = $_GET['id'];

    $ftqry = mysqli_query($con, "SELECT x.*, z.`lname`, d.`dept_name`, e.`fullname`, o.`organisation` FROM `hr_employee_service_register` x, `hr_location` z, `hr_department` d, `mstr_emp` e, `prj_organisation` o WHERE x.`location_id` = z.`id` AND x.`dept_head` = e.`id` AND x.`department_id` = d.`id` AND x.`org_nm` = o.`id` AND x.`ref_id`='$id' ORDER BY id DESC LIMIT 1");
    
    //$ftqry = mysqli_query($con, "SELECT x.*, z.`lname`, d.`dept_name`, e.`fullname`, o.`organisation` FROM `hr_employee_service_register` x, `hr_location` z, `hr_department` d, `mstr_emp` e, `prj_organisation` o WHERE x.`location_id` = z.`id` AND x.`dept_head` = e.`id` AND x.`department_id` = d.`id` AND x.`org_nm` = o.`id` AND x.`ref_id`='$id'");
    $result = mysqli_fetch_object($ftqry);

     /*echo "<pre>";
    print_r($result);
    exit();*/
}?>

<!DOCTYPE html>

<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Employee Service Register :" ;} ?> : Suryam Group</title>
        <!-- Bootstrap Core CSS -->

        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->

        <link href="../css/metisMenu.min.css" rel="stylesheet">


        <!-- Timeline CSS -->

        <link href="../css/timeline.css" rel="stylesheet">


        <!-- Custom CSS -->

        <link href="../css/startmin.css" rel="stylesheet">



        <!-- Morris Charts CSS -->

        <link href="../css/morris.css" rel="stylesheet">



        <!-- Custom Fonts -->

        <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">



        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->

        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->

        <!--[if lt IE 9]>

        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>

        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

        <![endif]-->

        

        <!-- jQuery -->

        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->

        <!-- <script src="../js/bootstrap.min.js"></script> -->



        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->

    

        <link rel="shortcut icon" href="../images/favicon.png" />

        <!--Clock-->
		<?php if(isset($_GET['id'])) { ?>
        <script src="../js/clock.js" type="text/javascript"></script>
		<?php } ?>
<!--//Clock-->
<style>
.salcomp{
		padding-right:30px;
	}
</style>
<?php if(isset($_GET['id'])) { ?>
<script>

$(document).ready(function() { 

  startclock ();

})

</script>
<?php } ?>


<script>

   $(function () {

    $('#datetimepicker1,#datetimepicker2,#datetimepicker3,#datetimepicker4,#datetimepicker5,#datetimepicker6,#datetimepicker7,#datetimepicker8,#datetimepicker9,#datetimepicker10,#datetimepicker11,#datetimepicker12').datetimepicker({

    format:'YYYY-MM-DD',

    });

  });

</script>

<!--script to auto calaulate hra which is half of basic....start....-->
<script>
$(document).ready(function(){
	$("#basic").keyup(function(){
		//alert("hiiiii");
		var basic_val = document.getElementById("basic").value;
		document.getElementById("hra").value = basic_val/2;
		});
	});	
</script>
<!--script to auto calaulate hra which is half of basic....end....-->

<!-- Field Validation Start -->

<script>
    $(document).ready(function(){
        $("#cempsvr").click(function(){
            var employee_id = $("#employee_id").val();
            var contact_no = $("#contact_no").val();
            var gender = $("#gender").val();
            var date_of_birth = $("#date_of_birth").val();
            var religion = $("#religion").val();
            var nationality = $("#nationality").val();
            var maritalstatus = $("#maritalstatus").val();
            var mail_id = $("#mail_id").val();
            var id_proof = $("#id_proof").val();

            <?php if(!isset($_GET['id'])) { ?>  
                var id_proof_pic = $("#id_proof_pic").val();
            <?php } ?>

            var bank_name = $("#bank_name").val();
            var branch_name = $("#branch_name").val();
            var account_no = $("#account_no").val();
            var ifsc_code = $("#ifsc_code").val();
            var present_adss = $("#present_adss").val();
            var per_addss = $("#per_addss").val();
            var fa_name = $("#fa_name").val();
            var reltnship = $("#reltnship").val();
            var age = $("#age").val();
            var fa_contact = $("#fa_contact").val();
            var fa_occup = $("#fa_occup").val();
            var fa_id_proof = $("#fa_id_proof").val();

            <?php if(!isset($_GET['id'])) { ?>  
                var fa_id_pic = $("#fa_id_pic").val();
            <?php } ?>

            var displ_name = $("#displ_name").val();
            var mark_seq = $("#mark_seq").val();
            var insti_name = $("#insti_name").val();
            var board_univrsity = $("#board_univrsity").val();
            var year_pass = $("#year_pass").val();
	
	<?php if(!isset($_GET['id'])) { ?> 
    var attch_cert = $("#attch_cert").val();
	<?php } ?>
	
    var com_name = $("#com_name").val();
    var designation = $("#designation").val();
    var frm_dt = $("#frm_dt").val();
    var to_dt = $("#to_dt").val();
    var com_salary = $("#com_salary").val();
    var suppt_doc = $("#suppt_doc").val();
	
	<?php if(!isset($_GET['id'])) { ?>
    var choose_attch = $("#choose_attch").val();
	<?php } ?>
	
    var esi_no = $("#esi_no").val();
	
	<?php if(!isset($_GET['id'])) { ?>
    var esi_attachment = $("#esi_attachment").val();
	<?php } ?>
	
    var uan_no = $("#uan_no").val();
	
	<?php if(!isset($_GET['id'])) { ?>
    var uan_attachment = $("#uan_attachment").val();
	<?php } ?>
	
    var dependent_name = $("#dependent_name").val();
    var dependent_relatnship = $("#dependent_relatnship").val();
    var dependent_dob = $("#dependent_dob").val();
    var dependent_ocupation = $("#dependent_ocupation").val();
    var dependent_aadhar = $("#dependent_aadhar").val();
	
	<?php if(!isset($_GET['id'])) { ?>
    var dependent_attachment = $("#dependent_attachment").val();
	<?php } ?>
	
    var st_uan_no = $("#st_uan_no").val();
    var st_esi_no = $("#st_esi_no").val();
    var st_pf_no = $("#st_pf_no").val();

    if (employee_id == ''){
        $('#employee_id').css("border","2px solid #ec1313");
        alert("Select Employee Name");
        $('#employee_id').focus();
        return false;
    }

    else if (contact_no == '' || isNaN(contact_no) || contact_no.length != 10 ) {
        $('#employee_id').css("border","1px solid #D3D3D3");
        $('#contact_no').css("border","2px solid #ec1313");
        alert("Enter Contact No and it should be 10 digits.");
        $('#contact_no').focus();
        return false;
    }

    else if (gender == '' ) {
        $('#employee_id,#contact_no').css("border","1px solid #D3D3D3");
        $('#gender').css("border","2px solid #ec1313");
        alert("Select Gender");
        $('#gender').focus();
        return false;
    }

    else if (date_of_birth == '' ) {
        $('#employee_id,#contact_no,#gender').css("border","1px solid #D3D3D3");
        $('#date_of_birth').css("border","2px solid #ec1313");
        alert("Select Date Of Birth");
        $('#date_of_birth').focus();
        return false;
    }

    else if (religion == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth').css("border","1px solid #D3D3D3");
        $('#religion').css("border","2px solid #ec1313");
        alert("Enter Religion");
        $('#religion').focus();
        return false;
    }

    else if (nationality == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion').css("border","1px solid #D3D3D3");
        $('#nationality').css("border","2px solid #ec1313");
        alert("Enter Nationality");
        $('#nationality').focus();
        return false;
    }

    else if (maritalstatus == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality').css("border","1px solid #D3D3D3");
        $('#maritalstatus').css("border","2px solid #ec1313");
        alert("Enter Marital Status");
        $('#maritalstatus').focus();
        return false;
    }

    else if (mail_id == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus').css("border","1px solid #D3D3D3");
        $('#mail_id').css("border","2px solid #ec1313");
        alert("Enter Email Address");
        $('#mail_id').focus();

        return false;
    }

    else if (mail_id != ''){
        //var mailid = document.getElementById('mail_id').value;
        //var mailformat = "/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/";
        var mailformat = "^([a-zA-Z0-9_\-\.]+)@([a-zA-Z0-9_\-\.]+)\.([a-zA-Z]{2,5})$";

        if (mail_id.match(mailformat)) {
            return true;
        }
        else {
            alert("Invalid mail format !");
            $('#mail_id').focus();
        }
        return false;
    }

    else if (id_proof == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id').css("border","1px solid #D3D3D3");
        $('#id_proof').css("border","2px solid #ec1313");
        alert("Select ID Proof");
        $('#id_proof').focus();
        return false;
    }

    <?php if(!isset($_GET['id'])) { ?>  
        else if (id_proof_pic == '' ) {
            $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof').css("border","1px solid #D3D3D3");
            $('#id_proof_pic').css("border","2px solid #ec1313");
            alert("Upload ID Proof Image");
            $('#id_proof_pic').focus();
            return false;
        }
    <?php } ?>

    else if (bank_name == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic').css("border","1px solid #D3D3D3");
        $('#bank_name').css("border","2px solid #ec1313");
        alert("Enter Bank Name");
        $('#bank_name').focus();
        return false;
    }

    else if (branch_name == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name').css("border","1px solid #D3D3D3");
        $('#branch_name').css("border","2px solid #ec1313");
        alert("Enter Branch Name");
        $('#branch_name').focus();
        return false;
    }

    else if (account_no == '' || isNaN(account_no) ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name').css("border","1px solid #D3D3D3");
        $('#account_no').css("border","2px solid #ec1313");
        alert("Enter Account Number");
        $('#account_no').focus();
        return false;
    }

    else if (ifsc_code == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no').css("border","1px solid #D3D3D3");
        $('#ifsc_code').css("border","2px solid #ec1313");
        alert("Enter IFSC Code");
        $('#ifsc_code').focus();
        return false;
    }

    else if (present_adss == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code').css("border","1px solid #D3D3D3");
        $('#present_adss').css("border","2px solid #ec1313");
        alert("Enter Present Address");
        $('#present_adss').focus();
        return false;
    }

    else if (per_addss == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss').css("border","1px solid #D3D3D3");
        $('#per_addss').css("border","2px solid #ec1313");
        alert("Enter Permanent Address");
        $('#per_addss').focus();
        return false;
    }

    else if (fa_name == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss').css("border","1px solid #D3D3D3");
        $('#fa_name').css("border","2px solid #ec1313");
        alert("Enter Father/Spouse/Guardian Name");
        $('#fa_name').focus();
        return false;
    }

    else if (reltnship == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name').css("border","1px solid #D3D3D3");
        $('#reltnship').css("border","2px solid #ec1313");
        alert("Enter Relationship");
        $('#reltnship').focus();
        return false;
    }

    else if (age == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship').css("border","1px solid #D3D3D3");
        $('#age').css("border","2px solid #ec1313");
        alert("Enter Age");
        $('#age').focus();
        return false;
    }

    else if (fa_contact == '' || isNaN(fa_contact) || fa_contact.length != 10 ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age').css("border","1px solid #D3D3D3");
        $('#fa_contact').css("border","2px solid #ec1313");
        alert("Enter Father/Spouse/Guardian Contact No");
        $('#fa_contact').focus();
        return false;
    }

    else if (fa_occup == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact').css("border","1px solid #D3D3D3");
        $('#fa_occup').css("border","2px solid #ec1313");
        alert("Enter Father/Spouse/Guardian Occupation");
        $('#fa_occup').focus();
        return false;
    }

    else if (fa_id_proof == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup').css("border","1px solid #D3D3D3");
        $('#fa_id_proof').css("border","2px solid #ec1313");
        alert("Select Father/Spouse/Guardian ID Proof");
        $('#fa_id_proof').focus();
        return false;
    }

    <?php if(!isset($_GET['id'])) { ?>  
        else if (fa_id_pic == '' ) {
            $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof').css("border","1px solid #D3D3D3");
            $('#fa_id_pic').css("border","2px solid #ec1313");
            alert("Upload ID Proof Image");
            $('#fa_id_pic').focus();
            return false;
        }
    <?php } ?>

    else if (displ_name == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic').css("border","1px solid #D3D3D3");
        $('#displ_name').css("border","2px solid #ec1313");
        alert("Enter Discipline Name");
        $('#displ_name').focus();
        return false;
    }

    else if (mark_seq == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name').css("border","1px solid #D3D3D3");
        $('#mark_seq').css("border","2px solid #ec1313");
        alert("Enter Mark Percentage");
        $('#mark_seq').focus();
        return false;
    }

    else if (insti_name == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq').css("border","1px solid #D3D3D3");
        $('#insti_name').css("border","2px solid #ec1313");
        alert("Enter Institution Name");
        $('#insti_name').focus();
        return false;
    }

    else if (board_univrsity == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name').css("border","1px solid #D3D3D3");
        $('#board_univrsity').css("border","2px solid #ec1313");
        alert("Enter Board University");
        $('#board_univrsity').focus();
        return false;
    }

    else if (year_pass == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity').css("border","1px solid #D3D3D3");
        $('#year_pass').css("border","2px solid #ec1313");
        alert("Enter Year of passout");
        $('#year_pass').focus();
        return false;
    }

    else if (attch_cert == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity,#year_pass').css("border","1px solid #D3D3D3");
        $('#attch_cert').css("border","2px solid #ec1313");
        alert("Attach Certificate");
        $('#attch_cert').focus();
        return false;
    }

    else if ($('#expCheckbox').is(':checked') && (com_name == '')) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity,#year_pass,#attch_cert').css("border","1px solid #D3D3D3");
        $('#com_name').css("border","2px solid #ec1313");
        alert("Enter Company Name");
        $('#com_name').focus();
        return false;
    }

    else if ($('#expCheckbox').is(':checked') && (designation == '')) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity,#year_pass,#attch_cert,#com_name').css("border","1px solid #D3D3D3");
        $('#designation').css("border","2px solid #ec1313");
        alert("Enter Designation");
        $('#designation').focus();
        return false;
    }

    else if ($('#expCheckbox').is(':checked') && (frm_dt == '')) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity,#year_pass,#attch_cert,#com_name,#designation').css("border","1px solid #D3D3D3");
        $('#frm_dt').css("border","2px solid #ec1313");
        alert("Enter From Date");
        $('#frm_dt').focus();
        return false;
    }

    else if ($('#expCheckbox').is(':checked') && (to_dt == '')) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity,#year_pass,#attch_cert,#com_name,#designation,#frm_dt').css("border","1px solid #D3D3D3");
        $('#to_dt').css("border","2px solid #ec1313");
        alert("Enter To Date");
        $('#to_dt').focus();
        return false;
    }

    else if ($('#expCheckbox').is(':checked') && (com_salary == '')) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity,#year_pass,#attch_cert,#com_name,#designation,#frm_dt,#to_dt').css("border","1px solid #D3D3D3");
        $('#com_salary').css("border","2px solid #ec1313");
        alert("Enter Salary");
        $('#com_salary').focus();
        return false;
    }

    else if ($('#expCheckbox').is(':checked') && (suppt_doc == '')) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity,#year_pass,#attch_cert,#com_name,#designation,#frm_dt,#to_dt,#com_salary').css("border","1px solid #D3D3D3");
        $('#suppt_doc').css("border","2px solid #ec1313");
        alert("Select Document");
        $('#suppt_doc').focus();
        return false;
    }

    else if ($('#expCheckbox').is(':checked') && (choose_attch == '')) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity,#year_pass,#attch_cert,#com_name,#designation,#frm_dt,#to_dt,#com_salary,#suppt_doc').css("border","1px solid #D3D3D3");
        $('#choose_attch').css("border","2px solid #ec1313");
        alert("Attach Document");
        $('#choose_attch').focus();
        return false;
    }

    else if ($('#expCheckbox').is(':checked') && (esi_attachment == '') && (esi_no != '') ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity,#year_pass,#attch_cert,#com_name,#designation,#frm_dt,#to_dt,#com_salary,#suppt_doc,#choose_attch').css("border","1px solid #D3D3D3");
        $('#esi_attachment').css("border","2px solid #ec1313");
        alert("Attach ESI Document");
        $('#esi_attachment').focus();
        return false;
    }

    else if ($('#expCheckbox').is(':checked') && (uan_attachment == '') && (uan_no != '') ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity,#year_pass,#attch_cert,#com_name,#designation,#frm_dt,#to_dt,#com_salary,#suppt_doc,#choose_attch,#esi_attachment').css("border","1px solid #D3D3D3");
        $('#uan_attachment').css("border","2px solid #ec1313");
        alert("Attach UAN Document");
        $('#uan_attachment').focus();
        return false;
    }

    else if ($('#depCheckbox').is(':checked') && (dependent_name == '')) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity,#year_pass,#attch_cert,#com_name,#designation,#frm_dt,#to_dt,#com_salary,#suppt_doc,#choose_attch,#esi_attachment,#uan_attachment').css("border","1px solid #D3D3D3");
        $('#dependent_name').css("border","2px solid #ec1313");
        alert("Enter Dependent Name");
        $('#dependent_name').focus();
        return false;
    }

    else if ($('#depCheckbox').is(':checked') && (dependent_relatnship == '')) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity,#year_pass,#attch_cert,#com_name,#designation,#frm_dt,#to_dt,#com_salary,#suppt_doc,#choose_attch,#esi_attachment,#uan_attachment,#dependent_name').css("border","1px solid #D3D3D3");
        $('#dependent_relatnship').css("border","2px solid #ec1313");
        alert("Enter Dependent Relationship");
        $('#dependent_relatnship').focus();
        return false;
    }

    else if ($('#depCheckbox').is(':checked') && (dependent_dob == '')) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity,#year_pass,#attch_cert,#com_name,#designation,#frm_dt,#to_dt,#com_salary,#suppt_doc,#choose_attch,#esi_attachment,#uan_attachment,#dependent_name,#dependent_relatnship').css("border","1px solid #D3D3D3");
        $('#dependent_dob').css("border","2px solid #ec1313");
        alert("Enter Dependent DOB");
        $('#dependent_dob').focus();
        return false;
    }

    else if ($('#depCheckbox').is(':checked') && (dependent_ocupation == '')) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity,#year_pass,#attch_cert,#com_name,#designation,#frm_dt,#to_dt,#com_salary,#suppt_doc,#choose_attch,#esi_attachment,#uan_attachment,#dependent_name,#dependent_relatnship,#dependent_dob').css("border","1px solid #D3D3D3");
        $('#dependent_ocupation').css("border","2px solid #ec1313");
        alert("Enter Dependent Occupation");
        $('#dependent_ocupation').focus();
        return false;
    }

    else if ($('#depCheckbox').is(':checked') && (dependent_aadhar == '')) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity,#year_pass,#attch_cert,#com_name,#designation,#frm_dt,#to_dt,#com_salary,#suppt_doc,#choose_attch,#esi_attachment,#uan_attachment,#dependent_name,#dependent_relatnship,#dependent_dob,#dependent_ocupation').css("border","1px solid #D3D3D3");
        $('#dependent_aadhar').css("border","2px solid #ec1313");
        alert("Enter Dependent Aadhar Number");
        $('#dependent_aadhar').focus();
        return false;
    }

    else if ($('#depCheckbox').is(':checked') && (dependent_attachment == '')) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity,#year_pass,#attch_cert,#com_name,#designation,#frm_dt,#to_dt,#com_salary,#suppt_doc,#choose_attch,#esi_attachment,#uan_attachment,#dependent_name,#dependent_relatnship,#dependent_dob,#dependent_ocupation,#dependent_aadhar').css("border","1px solid #D3D3D3");
        $('#dependent_attachment').css("border","2px solid #ec1313");
        alert("Enter Dependent Attachment");
        $('#dependent_attachment').focus();
        return false;
    }
    
    /*else if (st_uan_no == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity,#year_pass,#attch_cert,#com_name,#designation,#frm_dt,#to_dt,#com_salary,#suppt_doc,#choose_attch,#esi_attachment,#uan_attachment,#dependent_name,#dependent_relatnship,#dependent_dob,#dependent_ocupation,#dependent_aadhar,#dependent_attachment').css("border","1px solid #D3D3D3");
        $('#st_uan_no').css("border","2px solid #ec1313");
        alert("Enter UAN No");
        $('#st_uan_no').focus();
        return false;
    }

    
    else if (st_esi_no == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity,#year_pass,#attch_cert,#com_name,#designation,#frm_dt,#to_dt,#com_salary,#suppt_doc,#choose_attch,#esi_attachment,#uan_attachment,#dependent_name,#dependent_relatnship,#dependent_dob,#dependent_ocupation,#dependent_aadhar,#dependent_attachment,#st_uan_no').css("border","1px solid #D3D3D3");
        $('#st_esi_no').css("border","2px solid #ec1313");
        alert("Enter ESI No");
        $('#st_esi_no').focus();
        return false;
    }

    else if (st_pf_no == '' ) {
        $('#employee_id,#contact_no,#gender,#date_of_birth,#religion,#nationality,#maritalstatus,#mail_id,#id_proof,#id_proof_pic,#bank_name,#branch_name,#account_no,#ifsc_code,#present_adss,#per_addss,#fa_name,#reltnship,#age,#fa_contact,#fa_occup,#fa_id_proof,#fa_id_pic,#displ_name,#mark_seq,#insti_name,#board_univrsity,#year_pass,#attch_cert,#com_name,#designation,#frm_dt,#to_dt,#com_salary,#suppt_doc,#choose_attch,#esi_attachment,#uan_attachment,#dependent_name,#dependent_relatnship,#dependent_dob,#dependent_ocupation,#dependent_aadhar,#dependent_attachment,#st_uan_no,#st_esi_no').css("border","1px solid #D3D3D3");
        $('#st_pf_no').css("border","2px solid #ec1313");
        alert("Enter PF No");
        $('#st_pf_no').focus();
        return false;
    }*/
	

    else{
        return true;
    }

    });

    });

</script>

<!--  Field Validation End -->

<script type="text/javascript">
    
    $(document).ready(function() {
        
        $("#depdiv").hide();
         
        $("#depCheckbox").click(function () {
            
            if ($(this).is(":checked")) {
                
                $("#depdiv").show(300);
                
            } else {
                
                $("#depdiv").hide(200);
            }
        });
    });
    
</script>

<script type="text/javascript">
    
    $(document).ready(function() {
        $("#expdiv").hide();
        
        $("#expCheckbox").click(function () {
            
            if ($(this).is(":checked")) {
                
                $("#expdiv").show(300);
                
            } else {
                
                $("#expdiv").hide(200);
            }
        });
    });
    
</script> 

<script type="text/javascript">

$(document).ready(function() {

    var max         = 5; //Educational  Field

    var wrap        = $(".input_fields_wrap"); 

    var add         = $(".add_field_button"); 

    var x = 1; 

    $(add).click(function(e){ 
        e.preventDefault();

        if(x < max){ 
            x++;                                
           $(wrap).append('<div id="append" class="col-lg-12" style="border: 2px dotted #33333382;border-radius: 12px;margin-top: 10px;margin-bottom: 20px; padding-top: 7px;"><div class="col-lg-4"><div class="form-group"><label for="discipline">Discipline</label><input type="text" name="displ_name[]" id="displ_name" value="" class="form-control" required="" autocomplete="off" placeholder="Discipline"></div></div><div class="col-lg-2"><div class="form-group"><label for="marks">Marks(%)</label><input type="text" name="mark_seq[]" id="mark_seq" value="" class="form-control" required="" autocomplete="off" placeholder="Board"></div></div><div class="col-lg-4"><div class="form-group"><label for="institution_ name">Institution Name</label><input type="text" name="insti_name[]" id="insti_name" value="" class="form-control" required="" autocomplete="off" placeholder="Institution Name"></div></div><div class="col-lg-4"><div class="form-group"><label for="board_univrsity">Board/University</label><input type="text" name="board_univrsity[]" id="board_univrsity" value="" class="form-control" required="" autocomplete="off" placeholder="Board/University"></div></div><div class="col-lg-2"><div class="form-group"><label for="year">Year</label><input type="text" name="year_pass[]" id="year_pass" value="" class="form-control" required="" autocomplete="off" placeholder="Year"> </div></div><div class="col-lg-4"><div class="form-group"><label for="attach certificate">Attach Certificate</label><input type="file" name="attch_cert[]" id="attch_cert" class="form-control" required="" value="" autocomplete="off"></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); 
        }
    });

   
    $(wrap).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
        $(tis).parent('#append').remove(); x--;
    })
});
</script>

<?php
if(isset($_GET['id'])){
    $gtid = $_GET['id'];
    $chki = mysqli_query($con,"SELECT y.* FROM `hr_employee_service_register` x, `hr_employee_experience` y WHERE x.`ref_id` = $gtid AND x.`unique_id` = y.`unique_id` ");
    $ft_chk = mysqli_num_rows($chki); 
    }
?>

<?php if((isset($_GET['id'])) && $ft_chk>0){ ?>
    <script type="text/javascript">
    
    $(document).ready(function() {
        //$("#expdiv").hide();
        $("#expdiv").show();
        // $("#expCheckbox").click(function () {
            
        //     if ($(this).is(":checked")) {
                
        //         $("#expdiv").show(300);
                
        //     } else {
                
        //         $("#expdiv").hide(200);
        //     }
        // });
    });
    
</script>
<?php } ?>

<?php
if(isset($_GET['id'])){
    $gtid = $_GET['id'];

    $chki = mysqli_query($con,"SELECT y.* FROM `hr_employee_service_register` x, `hr_employee_dependents` y WHERE x.`ref_id` = $gtid AND x.`unique_id` = y.`unique_id`");
    $ft_chk1 = mysqli_num_rows($chki); 
}?>

<?php if((isset($_GET['id'])) && $ft_chk1>0){ ?>
    <script type="text/javascript">
    
    $(document).ready(function() {
        //$("#expdiv").hide();
        $("#depdiv").show();
    });
    
</script>
<?php } ?>


<?php if((!isset($_GET['id'])) || ((isset($_GET['id'])) && $ft_chk == 0 ) ){ ?>

<script type="text/javascript">

$(document).ready(function() {

    var max         = 5; //Educational  Field

    var wrap        = $(".input_fields_wrapinsidell"); 

    var add         = $(".addinside_field_button"); 

    var x = 1; 
    var yt = 0;
	
    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++;                                
        	var dataId = $(".exp0").attr("data-id");
        	//alert(dataId);
            
           $(wrap).append('<div id="append" class="col-lg-12"><div class="col-lg-2"></div><div class="col-lg-2"></div><div class="col-lg-3"><div class="form-group"><label for="">Supporting Document</label><select name="suppt_doc'+dataId+'[]" id="suppt_doc" class="form-control" required><option value="">--Select--</option><option value="Offer Letter">Offer Letter</option><option value="Reliving Letter">Reliving Letter</option><option value="Appointment Letter">Appointment Letter</option><option value="Salary Proof">Salary Proof</option></select></div></div><div class="col-lg-3"><div class="form-group"><label for="choose_attchment">Choose Attachment</label><input type="file" name="choose_attch'+dataId+'[]" id="choose_attch" class="form-control" value= "" autocomplete="off" required></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); 

        }
        dataId++;
    });

   yt++;

    $(wrap).on("click",".remove_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#append').remove(); x--;

    })

});

</script>
<?php } ?>


<?php if(!isset($_GET['id'])){ ?>
<script type="text/javascript">

$(document).ready(function() {
    
    //alert("xyz");
    
    var max         = 5; //Experience  Field

    var wrap        = $(".input_fields_wraptwo"); 

    var add         = $(".addtwo_field_button"); 

    var r = 10;
    var q = 10;
    var x = 1; 
    var zr = 1;

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="appendtwo" class="col-lg-12" style="border: 2px dotted #1959a996;border-radius: 12px;margin-top: 10px;margin-bottom: 20px;padding-top: 7px;"><div class="try'+x+'" data-id="'+x+'"><div class="col-lg-4"> <div class="form-group"> <label for="com_name">Company Name</label> <input type="text" name="com_name[]" id="com_name" class="form-control" required="" autocomplete="off" placeholder="Company Name"> </div></div><div class="col-lg-4"> <div class="form-group"> <label for="designation">Designation</label> <input type="text" name="designation[]" id="designation" class="form-control" required="" autocomplete="off" placeholder="Designation"> </div></div><div class="col-lg-2"><div class="form-group"><label for="frm_date">From Date</label><div class="input-group date" id="datetimepicker1'+q+'"> <input type="text" name="frm_dt[]" id="frm_dt" class="form-control" placeholder="YYYY-MM-DD" value="" required="" autocomplete="off"> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span></span></div></div></div><div class="col-lg-2"><div class="form-group"><label for="to_date">To Date</label><div class="input-group date" id="datetimepicker2'+r+'"><input type="text" name="to_dt[]" id="to_dt" class="form-control" placeholder="YYYY-MM-DD" value="" required="" autocomplete="off"> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span></span> </div></div></div><div class="col-lg-2"><div class="form-group"><label for="promo_nos">No. Of Promotions</label><input type="number" name="promo_nos[]" id="promo_nos" class="form-control" required="" autocomplete="off" placeholder="No. Of Promotions"> </div></div><div class="col-lg-2"><div class="form-group"><label for="com_salary">Salary</label><div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" name="com_salary[]" id="com_salary" class="form-control" required="" autocomplete="off" placeholder="Salary"></div></div></div><div class="col-lg-3"><div class="form-group"><label for="">Supporting Document</label><select name="suppt_doc'+zr+'[]" id="suppt_doc" class="form-control exp'+zr+'" data-id="'+zr+'"><option value="">--Select--</option><option value="Offer Letter">Offer Letter</option><option value="Reliving Letter">Reliving Letter</option><option value="Appointment Letter">Appointment Letter</option><option value="Salary Proof">Salary Proof</option></select></div></div><div class="col-lg-3"><div class="form-group"><label for="choose_attchment">Choose Attachment</label><input type="file" name="choose_attch'+zr+'[]" id="choose_attch" class="form-control" value= "" autocomplete="off"></div></div></div><button id="addce" class="btn btn-xs btn-primary addce'+x+'" data-id="'+x+'" style="margin-top: 25px;margin-right:2px;">+</button><button class="btn btn-danger btn-xs removetwo_field" style="margin-top:25px;float:right;">X</button></div>');

        }
        
        $('#datetimepicker1'+q,).datetimepicker({ format:'YYYY-MM-DD',  });
        q++;
        
        $('#datetimepicker2'+r,).datetimepicker({ format:'YYYY-MM-DD',  });
        r++;
        zr++;
    });

   

    $(wrap).on("click",".removetwo_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendtwo').remove(); x--;

    });
    
    $("#addrem").click(function(){

        var dataId = $(".try"+x).attr("data-id"); 
        //alert(dataId);

        var max_fields      = 100; //Maximum input boxes allowed
        var wrapper         = $(".try"+dataId); //Fields wrapper
        var add_button      = $(".addce"+dataId); //Add button ID
       
        var xq = 1; //initlal text box count
        var ye = 10;
        var yt = 0;
        //var inc = 1;
        
        //var dataId1 = $('.exp'+inc).attr("data-id");
        $(add_button).click(function(e){ //on add input button click
        //alert(dataId);
            e.preventDefault();
            if(xq < max_fields){ //max input box allowed
                xq++; //text box increment
         var k = x-1;
            var dataId1 = $('.exp'+k).attr("data-id");  //alert(dataId1);  
               $(wrapper).append('<div class="col-lg-12 append2'+dataId+'"><div class="col-lg-2"></div><div class="col-lg-2"></div><div class="col-lg-3"><div class="form-group"><label for="">Supporting Document</label><select name="suppt_doc'+dataId1+'[]" id="suppt_doc" class="form-control"><option value="">--Select--</option><option value="Offer Letter">Offer Letter</option><option value="Reliving Letter">Reliving Letter</option><option value="Appointment Letter">Appointment Letter</option><option value="Salary Proof">Salary Proof</option></select></div></div><div class="col-lg-3"><div class="form-group"><label for="choose_attchment">Choose Attachment</label><input type="file" name="choose_attch'+dataId1+'[]" id="choose_attch" class="form-control" value= "" autocomplete="off"></div></div><button id="remove_field2'+dataId+'" class="btn btn-xs btn-danger" style="margin-top: 15px;">X</button></div>'); //add input box
              
            }else{
                alert('Maximum '+max_fields+' groups are allowed.');
            }
        dataId1++; k++;
        });
        
        
        //alert(dataId);
        $(wrapper).on("click","#remove_field2"+dataId, function(e){ //user click on remove text
            e.preventDefault(); 
            $(this).parent('.append2'+dataId).remove(); xq--;
        });
    });

});

</script>

<?php } ?>


<?php if(isset($_GET['id'])){ ?>
<script type="text/javascript">

$(document).ready(function() {
    
    //alert("xyz");
    
    var max         = 5; //Experience  Field

    var wrap        = $(".input_fields_wraptwo"); 

    var add         = $(".addtwo_field_button"); 

    var r = 10;
    var q = 10;
    var x = 1; 
    var zr = $("#mixvl").val();
    //alert(zr);

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            //var gg = $("#mixvl").val();

            //alert(gg);

           $(wrap).append('<div id="appendtwo" class="col-lg-12" style="border: 2px dotted #1959a996;border-radius: 12px;margin-top: 10px;margin-bottom: 20px;padding-top: 7px;"><div class="try'+x+'" data-id="'+x+'"><div class="col-lg-4"> <div class="form-group"> <label for="com_name">Company Name</label> <input type="text" name="com_name[]" id="com_name" class="form-control" required="" autocomplete="off" placeholder="Company Name"> </div></div><div class="col-lg-4"> <div class="form-group"> <label for="designation">Designation</label> <input type="text" name="designation[]" id="designation" class="form-control" required="" autocomplete="off" placeholder="Designation"> </div></div><div class="col-lg-2"><div class="form-group"><label for="frm_date">From Date</label><div class="input-group date" id="datetimepicker1'+q+'"> <input type="text" name="frm_dt[]" id="frm_dt" class="form-control" placeholder="YYYY-MM-DD" value="" required="" autocomplete="off"> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span></span></div></div></div><div class="col-lg-2"><div class="form-group"><label for="to_date">To Date</label><div class="input-group date" id="datetimepicker2'+r+'"><input type="text" name="to_dt[]" id="to_dt" class="form-control" placeholder="YYYY-MM-DD" value="" required="" autocomplete="off"> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span></span> </div></div></div><div class="col-lg-2"><div class="form-group"><label for="promo_nos">No. Of Promotions</label><input type="number" name="promo_nos[]" id="promo_nos" class="form-control" required="" autocomplete="off" placeholder="No. Of Promotions"> </div></div><div class="col-lg-2"><div class="form-group"><label for="com_salary">Salary</label><div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" name="com_salary[]" id="com_salary" class="form-control" required="" autocomplete="off" placeholder="Salary"></div></div></div><div class="col-lg-3"><div class="form-group"><label for="">Supporting Document</label><select name="suppt_doc'+zr+'[]" id="suppt_doc" class="form-control exp'+zr+'" data-id="'+zr+'"><option value="">--Select--</option><option value="Offer Letter">Offer Letter</option><option value="Reliving Letter">Reliving Letter</option><option value="Appointment Letter">Appointment Letter</option><option value="Salary Proof">Salary Proof</option></select></div></div><div class="col-lg-3"><div class="form-group"><label for="choose_attchment">Choose Attachment</label><input type="file" name="choose_attch'+zr+'[]" id="choose_attch" class="form-control" value= "" autocomplete="off"></div></div></div><button id="addce" class="btn btn-xs btn-primary addce'+x+'" data-id="'+x+'" style="margin-top: 25px;margin-right:2px;">+</button><button class="btn btn-danger btn-xs removetwo_field" style="margin-top:25px;float:right;">X</button></div>');
           

        }
        
        $('#datetimepicker1'+q,).datetimepicker({ format:'YYYY-MM-DD',  });
        q++;
        
        $('#datetimepicker2'+r,).datetimepicker({ format:'YYYY-MM-DD',  });
        r++;
        zr++;
        //gg++;
        //alert(gg);

    });

   

    $(wrap).on("click",".removetwo_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendtwo').remove(); x--;zr--;

    });
    
    $("#addrem").click(function(){

        var dataId = $(".try"+x).attr("data-id"); 
        //alert(dataId);

        var max_fields      = 100; //Maximum input boxes allowed
        var wrapper         = $(".try"+dataId); //Fields wrapper
        var add_button      = $(".addce"+dataId); //Add button ID
       
        var xq = 1; //initlal text box count
        var ye = 10;
        var yt = 0;
        //var inc = 1;
        
        //var dataId1 = $('.exp'+inc).attr("data-id");
        $(add_button).click(function(e){ //on add input button click
        //alert(dataId);
            e.preventDefault();
            if(xq < max_fields){ //max input box allowed
                xq++; //text box increment
            var k = zr-1;
            //alert('.exp'+zr);
            var dataId1 = $('.exp'+k).attr("data-id");  //alert(dataId1);  
               $(wrapper).append('<div class="col-lg-12 append2'+dataId+'"><div class="col-lg-2"></div><div class="col-lg-2"></div><div class="col-lg-3"><div class="form-group"><label for="">Supporting Document</label><select name="suppt_doc'+dataId1+'[]" id="suppt_doc" class="form-control"><option value="">--Select--</option><option value="Offer Letter">Offer Letter</option><option value="Reliving Letter">Reliving Letter</option><option value="Appointment Letter">Appointment Letter</option><option value="Salary Proof">Salary Proof</option></select></div></div><div class="col-lg-3"><div class="form-group"><label for="choose_attchment">Choose Attachment</label><input type="file" name="choose_attch'+dataId1+'[]" id="choose_attch" class="form-control" value= "" autocomplete="off"></div></div><button id="remove_field2'+dataId+'" class="btn btn-xs btn-danger" style="margin-top: 15px;">X</button></div>'); //add input box
              
            }else{
                alert('Maximum '+max_fields+' groups are allowed.');
            }
        dataId1++; k++;
        });
        
        
        //alert(dataId);
        $(wrapper).on("click","#remove_field2"+dataId, function(e){ //user click on remove text
            e.preventDefault(); 
            $(this).parent('.append2'+dataId).remove(); xq--;
        });
    });

});

</script>

<?php } ?>


<script type="text/javascript">

/*$(document).ready(function() {

    var max         = 10; 

    var wrap        = $(".input_fields_wrapthree"); 

    var add         = $(".addthree_field_button"); 

   

    var x = 1; 

    var y = 10;

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++; 

            

           $(wrap).append('<div id="appendthree" class="col-lg-12" > <div class="col-lg-3"> <div class="form-group"><div class="input-group date" id="datetimepicker'+y+'"> <input type="text" name="oth_lett[]" id="oth_lett" class="form-control" placeholder="YYYY-MM-DD" value="" required="" autocomplete="off"> <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span> </span> </div></div></div><div class="col-lg-3"><div class="form-group"><input type="file" name="oth_let_pic[]" id="oth_let_pic" class="form-control" required="" value="" autocomplete="off"></div></div><button class="btn btn-danger btn-xs removethree_field" style="margin-top:3px;">X</button></div>'); 

          

        }

        $('#datetimepicker'+y).datetimepicker({ format:'YYYY-MM-DD',  });



y++;

    });

   $(wrap).on("click",".removethree_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendthree').remove(); x--;

    });

});*/



</script>

<script type="text/javascript">

$(document).ready(function() {

    var max         = 5; //Educational  Field

    var wrap        = $(".input_fields_wrapfour"); 

    var add         = $(".fouradd_field_button"); 

   
    var n = 10;
    var x = 1; 

    $(add).click(function(e){
       //alert("hi");exit;      

        e.preventDefault();

        if(x < max){ 

            x++;                                

            

            $(wrap).append('<div id="appendfour" class="col-lg-12" style="border: 2px dotted #33333382;border-radius: 12px;margin-top: 10px;margin-bottom: 20px; padding-top: 7px;"><div class="col-lg-4"><div class="form-group"><label for="dependent_name">Name</label><input type="text" name="dependent_name[]" id="dependent_name" value="" class="form-control" autocomplete="off" placeholder="Name" required></div></div><div class="col-lg-4"><div class="form-group"><label for="relationship">Relationship</label><input type="text" name="dependent_relatnship[]" id="dependent_relatnship"  class="form-control" autocomplete="off" placeholder="Relationship" required></div></div><div class="col-lg-3"><div class="form-group"><label for="dependent_dob">DOB</label><div class="input-group date" id="datetimepicker3'+n+'"><input type="text" name="dependent_dob[]" id="dependent_dob" class="form-control" placeholder="YYYY-MM-DD"  value= "" autocomplete="off" required><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span></div></div></div><div class="col-lg-4"><div class="form-group"><label for="dependent_ocupation">Occupation</label><input type="text" name="dependent_ocupation[]" id="dependent_ocupation" value="" class="form-control" autocomplete="off" placeholder="Occupation" required></div></div><div class="col-lg-4"><div class="form-group"><label for="dependent_aadhar">Aadhar No</label><input type="text" name="dependent_aadhar[]" id="dependent_aadhar" value="" class="form-control" autocomplete="off" placeholder="Aadhar No" required></div></div><div class="col-lg-3"><div class="form-group"><label for="dependent_attachment">Attachment</label><input type="file" name="dependent_attachment[]" id="dependent_attachment" class="form-control"  value= "" autocomplete="off" required></div></div><button class="btn btn-danger btn-xs removefour_field" style="margin-top:3px;">X</button></div>'); 

        $('#datetimepicker3'+n,).datetimepicker({ format:'YYYY-MM-DD', 
        });
        n++;
    

        }

    });

   

    $(wrap).on("click",".removefour_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendfour').remove(); x--;

    })

});

</script>


<script type="text/javascript">

$(document).ready(function() {

    var max         = 5; //Educational  Field

    var wrap       = $(".input_fields_wrapattchmnt"); 

    var add         = $(".addtwoattchment_field_button"); 

   

    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++;                                

            

           $(wrap).append('<div id="append" class="col-lg-12" style="border: 2px dotted #33333382;border-radius: 12px;margin-top: 10px;margin-bottom: 20px; padding-top: 7px;"><div class="col-lg-4"><div class="form-group"><label for="discipline">Discipline</label><input type="text" name="displ_name[]" id="displ_name" value="" class="form-control" required="" autocomplete="off" placeholder="Discipline"></div></div><div class="col-lg-2"><div class="form-group"><label for="marks">Marks(%)</label><input type="text" name="mark_seq[]" id="mark_seq" value="" class="form-control" required="" autocomplete="off" placeholder="Board"></div></div><div class="col-lg-4"><div class="form-group"><label for="institution_ name">Institution Name</label><input type="text" name="insti_name[]" id="insti_name" value="" class="form-control" required="" autocomplete="off" placeholder="Institution Name"></div></div><div class="col-lg-4"><div class="form-group"><label for="board_univrsity">Board/University</label><input type="text" name="board_univrsity[]" id="board_univrsity" value="" class="form-control" required="" autocomplete="off" placeholder="Board/University"></div></div><div class="col-lg-2"><div class="form-group"><label for="year">Year</label><input type="text" name="year_pass[]" id="year_pass" value="" class="form-control" required="" autocomplete="off" placeholder="Year"> </div></div><div class="col-lg-4"><div class="form-group"><label for="attach certificate">Attach Certificate</label><input type="file" name="attch_cert[]" id="attch_cert" class="form-control" required="" value="" autocomplete="off"></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); 

          

        }

    });

   

    $(wrap).on("click",".remove_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#append').remove(); x--;

    })

});

</script>

<script type="text/javascript">

$(document).ready(function() {

    var max         = 5; //Educational  Field

    var wrap        = $(".input_fields_wrapidprf"); 

    var add         = $(".addidprf_field_button"); 


    var x = 1; 

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++;                                

           $(wrap).append('<div id="appendidprf" class="col-lg-12"><div class="col-lg-3"><div class="form-group"><label for="id_proof">ID Proof </label><select name="id_proof[]" id="id_proof"  class="form-control" required=""><option value="">--Select--</option><option value="Adhar Card">Adhar Card</option><option value="Pan Card">Pan Card</option><option value="Passport">Passport</option><option value="Voter Id">Voter Id</option><option value="Drving Licence">Driving Licence</option></select></div></div><div class="col-lg-3"><div class="form-group"><label for="id_proof_pic">Image</label><input type="file" name="id_proof_pic[]" id="id_proof_pic" class="form-control" required="" value="" autocomplete="off"></div></div><button class="btn btn-danger btn-xs removeidprf_field" style="margin-top:3px;">X</button></div>'); 

        }

    });

    $(wrap).on("click",".removeidprf_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#appendidprf').remove(); x--;

    })

});

</script>

<script type="text/javascript">

$(document).ready(function() {

    var max         = 5; //Educational  Field

    var wrap        = $(".input_fields_wrapinside"); 

    var add         = $(".addinside_field_button"); 

   

    var x = 1; 
    var yt = 0;

    $(add).click(function(e){ 

        e.preventDefault();

        if(x < max){ 

            x++;                                

            

           $(wrap).append('<div id="append" class="col-lg-12"><div class="col-lg-2"></div><div class="col-lg-2"></div><div class="col-lg-3"><div class="form-group"><label for="">Supporting Document</label><select name="suppt_doc'+yt+'[]" id="suppt_doc" class="form-control"><option value="">--Select--</option><option value="Offer Letter">Offer Letter</option><option value="Reliving Letter">Reliving Letter</option><option value="Appointment Letter">Appointment Letter</option><option value="Salary Proof">Salary Proof</option></select></div></div><div class="col-lg-3"><div class="form-group"><label for="choose_attchment">Choose Attachment</label><input type="file" name="choose_attch'+yt+'[]" id="choose_attch" class="form-control" value= "" autocomplete="off"></div></div><button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div>'); 

          

        }
yt++;
    });

   

    $(wrap).on("click",".remove_field", function(e){ //user click on remove text

        e.preventDefault(); 

        $(this).parent('#append').remove(); x--;

    })

});

</script>




<script>
    function FillAddress(f) {
    if(f.addrs.checked == true) {
    f.per_addss.value = f.present_adss.value;
  }
}
            
</script>

<script>
//binding for reporting head fetch//
    <?php /*if(isset($_GET['id'])) { // Binding for edit ?>

        $(document).ready(function() {

		 $("#department").change(function() { 

      var dept = $(this).val();
   

       if(dept != "") {

        $.ajax({

          url:"check_data.php",

          data:{dept_id:dept},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;

            var depthdinfo = str.split("*");

           document.getElementById("dept_head").value = depthdinfo[0];
		}

        });

      } 


	});
  });

<?php }*/?>
function myFunction() {
	var x = document.getElementById("department").value;
	var y = document.getElementById("emp_nm").value;
	//alert(x);
	$.ajax({

          url:"fetch_depthead.php",

          data:{dept:x, emp_id:y},

          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;

            var info = str.split('*');

           

            document.getElementById("dept_head").value = info[0];

            //document.getElementById("repo_person").value = empinfo[1];

              //alert(str);

          }

        });
	
	}
</script>
<script>
function isNumber(evt)
       {
          var charCode = (evt.which) ? evt.which : evt.keyCode;
          if (charCode != 46 && charCode > 31 
            && (charCode < 48 || charCode > 57))
             return false;

          return true;
       }
</script>

<script>
$(document).ready(function(){
//function checkData(){
	$("#ctc").keyup(function(){
		//alert("hello");
    	var x = document.getElementById("consolidated").value;
    	//alert(x);
    	var y = document.getElementById("ctc").value;
    	var g = document.getElementById("basic").value;
    	if(x != '' && g != ''){
    		$.ajax({
                url:"get_gross_salary.php",
                data:{consoidt:x, basic:g, ctc:y},
                type:'POST',
                success:function(response) {
                    var resp = $.trim(response);
                    var str = resp;
                    var info = str.split("*");
                    document.getElementById("gross").value = info[0];
                    //document.getElementById("repo_person").value = empinfo[1];
                    // alert(str);
                }
            });
    	}
    //}
    });
});
</script>
	
<script>
	$(document).ready(function(){
    	$('#consolidated'). on('change', function() {
        	var x = document.getElementById("consolidated").value;
        	//alert(x);
        	var y = document.getElementById("ctc").value;
        	var g = document.getElementById("basic").value;
        	if(y != '' && g != ''){
        		$.ajax({
                    url:"get_gross_salary.php",
                    data:{consoidt:x, basic:g, ctc:y},
                    type:'POST',
                    success:function(response) {
                        var resp = $.trim(response);
                        var str = resp;
                        var info = str.split("*");
                        document.getElementById("gross").value = info[0];
                    }
                });
        	} 
        });
	});
</script>

<script>
    $(document).ready(function(){
        //function checkData(){
	    $('#basic').keyup(function(){
    		//alert("hello");
        	var x = document.getElementById("consolidated").value;
        	//alert(x);
        	var y = document.getElementById("ctc").value;
        	var g = document.getElementById("basic").value;
    	    if(x != '' && y != ''){
        		$.ajax({
                    url:"get_gross_salary.php",
                    data:{consoidt:x, basic:g, ctc:y},
                    type:'POST',
                    success:function(response) {
                        var resp = $.trim(response);
                        var str = resp;
                        var info = str.split("*");
                        document.getElementById("gross").value = info[0];
                    }
                });
    	    }
        });
    });
</script>

</head>

<body>
        <div id="wrapper">
			<!-- Navigation -->
			<?php if (isset($_GET['id'])) { ?>
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
                <?php require_once('../header.php'); // include Header Portion ?>
    			<?php require_once('../menu.php'); // include Menu Portion ?>
			</nav>
			<?php } else { ?>
			
			<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;text-align: center;font-size: 35px;color: whitesmoke;font-style: oblique;min-height: 60px;">
			 WELCOME TO GROUPSURYA...
			</nav>
			
			<?php } ?>

            <div id="page-wrapper" <?php if(isset($_GET['id1'])){ ?> style="margin-left: 0px;" <?php } ?> >

                <div class="row">

                    <div class="col-lg-12">

						   <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else if(isset($_GET['id1'])) { echo "Please Fillup the Employee Service Register Form:" ;} else { echo "Employee Service Register :" ;} ?></h4>

						   <b><span style="font-size:10px; color: #c23611;">**Kindly don't refresh the page while Entering the Details, For upload files use the file naming format with no special character, can use like- e.g adharcard_photo_upload</span></b>

						   <span style="float:right;">

							<!--<a href="#" onClick="javascript:history.go(-1)" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>-->
							<?php if(isset($_GET['id1'])) { ?>
							<button onClick='javascript:location.href="onboarding_offerltr_acceptance_format.php?did=<?php echo $_GET['id1']; ?>"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
							<?php } else { ?>
							<button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
							<!--<button onClick='javascript:location.href="mngempsrvc_new.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>-->		
							<?php } ?>
						   </span>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here -->    

                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

                   <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                        <fieldset>
                            <legend><h5><b>Basic:</b></h5></legend>
						 
					        <div style="width: 22%;padding:0.02px;background-color: #dddddda6;border-radius: 36px;margin-left: 39%;margin-top: 5px;margin-bottom: 6px;"><h4 style="padding-left:2px;">CANDIDATE SIDE DETAILS</h4></div>
						
        						<div class="col-lg-12">
        						    <input type="hidden" name="emp_nm" id="emp_nm" value="<?php echo $result->emp_name; ?>">
                                    <div class="col-lg-6">              
        								<div class="form-group">
                                            <label for="employee_nm">Employee Name </label>
                                            <input type="text" name="employee_nm" id="employee_id" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->emp_name ; } ?>" placeholder="Employee Name" autocomplete="off" />    
        								</div>
                                    </div>

                                    <div class="col-lg-6">  
                                        <div class="form-group">
        									<label for="contact_no">Contact No. </label>
        									<input type="text" name="contact_no" id="contact_no" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->contact_no ; } ?>" placeholder="Contact No."autocomplete="off" maxlength="10" />
                                        </div>
                                    </div>
                                </div>
                        
                                <div class="col-lg-12">
    						        <div class="col-lg-6">
    									<div class="form-group">
    									    <label for="alterntv_contact">Alternative Contact No.</label>
    										<input type="text" name="alt_contact" id="alt_contact" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->alt_contact ; } ?>" placeholder="Alternative Contact No."autocomplete="off" maxlength="10" />
    									</div>
                                    </div>

                                    <div class="col-lg-6">              
                                        <div class="form-group">
                                            <label for="gender">Gender</label>
                                            <select name="gender" id="gender" class="form-control" >
                                                <?php   
                                                if(isset($_GET['id'])){
                                                    echo '<option value="'. $result->gender .'">'. $result->gender .'</option> ';?>
                                                    <option value="">--Select--</option>
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                                <?php 
                                                }?>
                                            
                                                <?php if(!isset($_GET['id'])){?>
                                                    <option value="">--Select--</option>
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                                <?php 
                                                } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                        
                                <div class="col-lg-12">
						            <div class="col-lg-6">  
                                        <div class="form-group">
                                            <label for="date_of_birth">Date Of Birth</label>
                                            <div class='input-group date' id='datetimepicker1'>
                                                <input type="text" name="date_of_birth" id="date_of_birth" placeholder="YYYY-MM-DD" value="<?php if(isset($_GET['id'])){ echo $result->date_of_birth; } ?>" class="form-control datepicker" autocomplete="off">
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                        
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="religion">Religion</label>

                                            <select name="religion" id="religion" class="form-control">
                                                <?php
                                                if(isset($_GET['id'])){
                                                    echo '<option value="'. $result->religion .'">'. $result->religion .'</option> ';?>
                                                    <option value="">--Select--</option>
                                                    <option value="Hinduism">Hinduism</option>
                                                    <option value="Buddhism">Buddhism</option>
                                                    <option value="Christianity">Christianity</option>
                                                    <option value="Islam">Islam</option>
                                                    <option value="Jainism">Jainism</option>
                                                    <option value="Sikhism">Sikhism</option>
                                                <?php 
                                                }?>
                                                    
                                                <?php if(!isset($_GET['id']))
                                                {?>                                     
                                                    <option value="">--Select--</option>
                                                    <option value="Hinduism">Hinduism</option>
                                                    <option value="Buddhism">Buddhism</option>
                                                    <option value="Christianity">Christianity</option>
                                                    <option value="Islam">Islam</option>
                                                    <option value="Jainism">Jainism</option>
                                                    <option value="Sikhism">Sikhism</option>
                                                <?php 
                                                } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                        
                        <div class="col-lg-12">
						
							<div class="col-lg-6">

                                <div class="form-group">

                                    <label for="nationality">Nationality</label>

                                    <select name="nationality" id="nationality"  class="form-control">

                                                <?php   

                                                if(isset($_GET['id'])){
                                                    echo '<option value="'. $result->nationality .'">'. $result->nationality .'</option> '; ?>
													<option value="">--Select--</option>
													<option value="Indian">Indian</option>
                                               <?php }

                                                ?>

                                                 <?php if(!isset($_GET['id'])){?>                            
                                                            
                                                <option value="">--Select--</option>
                                                <option value="Indian">Indian</option>
                                                <?php } ?>
                                    </select>           

                                </div>

                            </div>
                        
                            <div class="col-lg-6">

                                <div class="form-group">

                                    <label for="marital_status">Marital Status</label>

                                     
                                    <select name="maritalstatus" id="maritalstatus"  class="form-control" placeholder="Marital Status" autocomplete="off">

                                                <?php   

                                                if(isset($_GET['id'])){
                                                    echo '<option value="'. $result->marital_status .'">'. $result->marital_status .'</option> ';?>
                                                    <option value="">--Select--</option>
                                                    <option value="Single">Single</option>
                                                    <option value="Married">Married</option>
                                                    <option value="Widowed">Widowed</option>
                                                    <option value="Divorced">Divorced</option>
                                                    <option value="Separated">Separated</option>
                                                <?php }

                                                ?>

                                                <?php if(!isset($_GET['id'])){?>                            
                                                            
                                                <option value="">--Select--</option>
                                                <option value="Single">Single</option>
                                                <option value="Married">Married</option>
                                                <option value="Widowed">Widowed</option>
                                                <option value="Divorced">Divorced</option>
                                                <option value="Separated">Separated</option>
                                                <?php } ?>
                                    </select>           

                                </div>

                            </div>

                            

                        </div>
                        
                        <div class="col-lg-12"> <!-- for binding purpose -->

                            <b><p style="color: darkred;" id="empname"></p></b>

                        </div>

                        <div class="col-lg-12">
                            <div class="col-lg-6">  
                                <div class="form-group">
                                    <label for="mail_id">Email </label>
                                    <input type="email" name="mail_id" id="mail_id" class="form-control"  value= "<?php if(isset($_GET['id'])){ echo $result->mail_id ; } ?>" placeholder="Email" autocomplete="off" required />
                                </div>
                            </div> 
                        </div>
                        
                        <div class = "input_fields_wrapidprf">
                            <div class="col-lg-12">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                    
                                    <?php if(!isset($_GET['id'])) { ?>
                                        <label for="id_proof">ID Proof </label>

                                        <select name="id_proof[]" id="id_proof"  class="form-control" >

                                            <option value="">--Select--</option>

                                            <option value="Adhar Card">Adhar Card</option>

                                            <option value="Pan Card">Pan Card</option>

                                            <option value="Passport">Passport</option>
											
											<option value="Voter Id">Voter Id</option>
											
											<option value="Drving Licence">Driving Licence</option>

                                        </select> 
                                        
                                    <?php } ?>
                                    </div>

                                </div>

                                <div class="col-lg-3">              

                                    <div class="form-group">
                                    
                                    <?php if(!isset($_GET['id'])) { ?>
                                        <label for="id_proof_pic">Image</label>

                                        <input type="file" name="id_proof_pic[]" id="id_proof_pic" class="form-control"  value="" autocomplete="off">
                                    <?php } ?>  

                                    </div>

                                </div>
                                
                                
                                <div class="col-lg-2">

                                    <div class="form-group">

                                       <button class="btn btn-primary btn-xs addidprf_field_button">+</button>

                                    </div>

                                </div> 

                            </div>  
                                
                                
                            <?php 
                            if (isset($_GET['id'])) {
                                $ftcqryid = mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_employee_candidate_idproof x, hr_employee_service_register y WHERE y.ref_id=$id AND y.unique_id = x.unique_id");
                                $k = 1;      
                                while($idqqry = mysqli_fetch_object($ftcqryid))
                                { ?>

                                <div id="appendidprf" class="col-lg-12">

                                    <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id; ?>" readonly />
                                    
                                    <div class="col-lg-3">

                                        <div class="form-group">
                                            <label for="id_proof">ID Proof </label>
                                            <select name="id_proof[]" id="id_proof" class="form-control" >
                                                <?php 
                                                if(isset($_GET['id'])){
                                                    echo '<option value="'.$idqqry->id_proof.'">'.$idqqry->id_proof.'</option>';        
                                                }?>
                                                <option value="">--Select--</option>
                                                <option value="Adhar Card">Adhar Card</option>
                                                <option value="Pan Card">Pan Card</option>
                                                <option value="Passport">Passport</option>
												<option value="Voter Id">Voter Id</option>
												<option value="Drving Licence">Driving Licence</option>
                                            </select>
                                        </div>
                                    </div>
                    
                                            <div class="col-lg-3">
                                                <div class="form-group">
                                                    <label for="id_proof_pic">Image</label>
                                                    <input type="file" name="id_proof_pic[]" id="id_proof_pic" class="form-control">
                                                   
                                                    <?php
                                                    if(isset($_GET['id'])){
                                                        if($idqqry->id_proof_pic!='')
                                                        {?>
                                                            <?php echo $idqqry->id_proof_pic; ?>
                                                            <input type="hidden" name="id_proof_pic_u[]" value="<?php  echo $idqqry->id_proof_pic;  ?>"class= "form-control">
                                                        <?php  
                                                        }
                                                        else { ?>
                                                            <input type="hidden" name="id_proof_pic_u[]" value="" class= "form-control">    
                                                        <?php   }  
                                                    } ?> 
                                                </div>
                                            </div>
            
                                        <?php if($k > 1) { ?>
                                            <button class="btn btn-danger btn-xs removeidprf_field" style="margin-top:3px;">X</button>
                                        <?php } ?>  
                    
                                </div>

                            <?php $k++; }
								$cnt = mysqli_num_rows($ftcqryid);
							if($cnt == 0){?>
							
							<div class="col-lg-12">
                            
                                <div class="col-lg-3">              

                                    <div class="form-group">
                                    
                                    <?php //if(!isset($_GET['id'])) { ?>
                                        <label for="id_proof">ID Proof </label>

                                        <select name="id_proof[]" id="id_proof"  class="form-control" >

                                            <option value="">--Select--</option>

                                            <option value="Adhar Card">Adhar Card</option>

                                            <option value="Pan Card">Pan Card</option>

                                            <option value="Passport">Passport</option>
											
											<option value="Voter Id">Voter Id</option>
											
											<option value="Drving Licence">Driving Licence</option>

                                        </select> 
                                        
                                    <?php //} ?>
                                    </div>

                                </div>

                                <div class="col-lg-3">              

                                    <div class="form-group">
                                    
                                    <?php //if(!isset($_GET['id'])) { ?>
                                        <label for="id_proof_pic">Image</label>

                                        <input type="file" name="id_proof_pic[]" id="id_proof_pic" class="form-control"  value="" autocomplete="off">
                                    <?php //} ?>  

                                    </div>

                                </div>
                                
                                
                                

                            </div>
								
							<?php } 
							
							} ?>
							 
                                
                                
                                
                    </div>  
                        
                        <div class="col-lg-12">

                                <div class="col-lg-6">              

                                    <div class="form-group">

                                        <label for="bank_name">Bank Name</label>

                                        <input type="text" name="bank_name" id="bank_name" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->bank_name; } ?>" placeholder="Bank Name"autocomplete="off">

                                    </div>

                                </div>

                                <div class="col-lg-6">  

                                    <div class="form-group">

                                     <label for="Branch name">Branch Name</label>

                                     <input type="text" name="branch_name" id="branch_name" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->branch_name; } ?>" placeholder="Branch Name" autocomplete="off">

                                    </div>

                                </div>

                        </div>
                        
                        <div class="col-lg-12">

                                <div class="col-lg-6">              

                                    <div class="form-group">

                                        <label for="Acc_no">Account Number</label>

                                        <input type="text" name="acc_no" id="account_no" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->account_no; } ?>" placeholder="Account Number" autocomplete="off">

                                    </div>

                                </div>

                                <div class="col-lg-3">  

                                    <div class="form-group">

                                     <label for="ifsc_code">IFSC Code</label>

                                     <input type="text" name="ifsc_code" id="ifsc_code" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->ifsc_code; } ?>" placeholder="IFSC Code" autocomplete="off">

                                                    

                                    </div>

                                </div>
                                <div class="col-lg-3">  
                                    <div class="form-group">
                                        <label for="document">Attach Doc</label>
                                        <input type="file" name="attach_bank_doc" id="attach_doc" class="form-control"  value="" autocomplete="off">

                                        <?php
                                        if(isset($_GET['id'])){

                                            if($result->bank_doc_attach!='')
                                            { ?>
                                                <?php echo $result->bank_doc_attach; ?>
                                                <input type="hidden" name="attach_bank_doc_u" value="<?php  echo $result->bank_doc_attach;  ?>"class= "form-control">
                                            <?php    
                                            } 
                                            else { ?>
                                                <input type="hidden" name="attach_bank_doc_u" value=""class= "form-control">
                                            <?php 
                                            }  
                                        }  ?>
                                    </div>
                                </div>
                            </div>
                        
                        <div class="col-lg-12">

                                <div class="col-lg-6">  

                                    <div class="form-group">

                                    <label for="present_adss">Presesnt Address</label>

                                    <textarea name="present_adss" id="present_adss" class="form-control" rows="3" autocomplete="off"><?php if(isset($_GET['id'])){ echo $result->present_adss; } ?></textarea>

                                    </div>

                                </div>

                                <div class="col-lg-6">              

                                    <div class="form-group">

                                        <label for="per_addss">Permanent Address</label>&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="addrs" onclick="FillAddress(this.form)">
                                              Check, If Same as Presesnt Address

                                        <!-- <input type="checkbox" name="checkadd" id="checkadd">&nbsp;Same as Presesnt Address -->

                                        <textarea name="per_addss" id="per_addss" class="form-control" rows="3" autocomplete="off"><?php if(isset($_GET['id'])){ echo $result->permanent_addss; } ?></textarea>

                                    </div>

                                </div>
                        </div>
                        </fieldset>
                        <fieldset><legend><h5><b>Family Details:</b></h5></legend>

                        <div class="col-lg-12">

                               <div class="col-lg-6">  

                                    <div class="form-group">

                                     <label for="fa_name">Father/Spouse/Guardian Name </label>

                                     <input type="text" name="fa_name" id="fa_name" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->father_name; } ?>" placeholder="Father/Spouse/Guardian Name" autocomplete="off">

                                    </div>

                                </div>
                                
                                <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="relationship">Relationship</label>

                                    <select name="reltnship" id="reltnship"  class="form-control" >

                                            <?php   

                                            if(isset($_GET['id'])){
                                                echo '<option value="'. $result->relationship .'">'. $result->relationship .'</option> ';?>
												<option value="">--Select--</option>
												<option value="Father">Father</option>
												<option value="Spouse">Spouse</option>
												<option value="Guardian">Guardian</option>
                                            <?php }

                                            ?>

                                             <?php if(!isset($_GET['id'])){?>

                                            <option value="">--Select--</option>
                                            <option value="Father">Father</option>
                                            <option value="Spouse">Spouse</option>
                                            <option value="Guardian">Guardian</option>
                                            
                                            <?php } ?>
                                    </select> 

                                    </div>
                                </div>
                                
                                <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="age">Age</label>

                                        <input type="number" name="age" id="age" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->father_age; } ?>" placeholder="Age" autocomplete="off">

                                    </div>

                                </div>

                        </div>

                        <div class="col-lg-12">
                            <div class="col-lg-6">              
                                <div class="form-group">
                                    <label for="fa_contact">Father/Spouse/Guardian Contact Number </label>
                                    <input type="text" name="fa_contact" id="fa_contact" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->father_contact; } ?>" placeholder="Father/Spouse/Guardian Contact Number"autocomplete="off" maxlength="10">
                                </div>
                            </div>
                            
                            <div class="col-lg-6">  
                                <div class="form-group">
                                    <label for="fa_alt_contact">Father/Spouse/Guardian Alternative Contact Number </label>
                                    <input type="text" name="fa_alt_contact" id="fa_alt_contact" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->father_alt_contact; } ?>" placeholder="Father/Spouse/Guardian Alternative Contact Number"autocomplete="off" maxlength="10">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="col-lg-6">              
                                <div class="form-group">
                                    <label for="fa_occup">Father/Spouse/Guardian Occupation </label>
                                    <input type="text" name="fa_occup" id="fa_occup" class="form-control" value="<?php if(isset($_GET['id'])){ echo $result->father_occup; } ?>" placeholder="Father/Spouse/Guardian Occupation" autocomplete="off">
                                </div>
                            </div>

                            <div class="col-lg-3">              
                                <div class="form-group">
                                    <label for="fa_id_proof">Father/Spouse/Guardian ID Proof</label>
                                    <select name="fa_id_proof" id="fa_id_proof" class="form-control">
                                        <?php 
                                        if(isset($_GET['id'])){
                                            echo '<option value="'.$result->father_id_proof.'">'.$result->father_id_proof.'</option>';
                                        }?>
                                        <option value="">--Select--</option>
                                        <option value="Adhar Card">Adhar Card</option>
                                        <option value="Pan Card">Pan Card</option>
                                        <option value="Passport">Passport</option>
										<option value="Voter Id">Voter Id</option>
										<option value="Drving Licence">Driving Licence</option>
                                    </select> 
                                </div>
                            </div>

                            <div class="col-lg-3">              
                                <div class="form-group">
                                    <label for="fa_id_pic">Image</label>
                                    <input type="file" name="fa_id_pic" id="fa_id_pic" class="form-control"  value= "" autocomplete="off">

                                    <?php
                                    if(isset($_GET['id']))
                                    {
                                        if($result->father_id_pic!='')
                                        {?>

                                            <?php echo $result->father_id_pic; ?>
                                            <input type="hidden" name="fa_id_pic_u" value="<?php  echo $result->father_id_pic;  ?>"class= "form-control">
                                        <?php    
                                        }
                                        else { ?>
                                            <input type="hidden" name="fa_id_pic_u" value=""class= "form-control">
                                        <?php 
                                        }  
                                    } ?>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                <fieldset>
                <legend><h5><b>Educational Details:</b></h5></legend>

        
                <div class="input_fields_wrap">
                    <div class="col-lg-12" <?php if(!isset($_GET['id'])) { ?> style="border: 2px dotted #33333382;border-radius: 12px;margin-top: 10px;margin-bottom: 20px; padding-top: 7px;" <?php } ?>>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <?php 
                                if(!isset($_GET['id'])) { ?>
                                    <label for="displ_name">Discipline</label>
                                    <input type="text" name="displ_name[]" id="displ_name" value="" class="form-control" autocomplete="off" placeholder="Discipline"> 
                                <?php 
                                } ?>
                            </div> 
                        </div>

                        <div class="col-lg-2">
                            <div class="form-group">
                                <?php 
                                if(!isset($_GET['id']))
                                { ?>
                                    <label for="mark_seq">Marks(%)</label>
                                    <input type="text" name="mark_seq[]" id="mark_seq"  class="form-control" autocomplete="off" placeholder="Mark Precentage"> 
                                <?php 
                                } ?>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group">
                                <?php 
                                if(!isset($_GET['id'])) { ?>
                                    <label for="insti_name">Institution Name</label>
                                    <input type="text" name="insti_name[]" id="insti_name" value="" class="form-control" autocomplete="off" placeholder="Institution Name"> 
                                <?php 
                                } ?>
                            </div> 
                        </div>
                        
                        <div class="col-lg-4">

                            <div class="form-group">
                             
                                <?php if(!isset($_GET['id'])) { ?>

                                <label for="board_university">Board/University</label>

                                <input type="text" name="board_univrsity[]" id="board_univrsity" value="" class="form-control" autocomplete="off" placeholder="Board/University"> 

                                <?php } ?>
                            </div> 

                        </div>

                        <div class="col-lg-2">

                            <div class="form-group">
                            
                               <?php if(!isset($_GET['id'])) { ?>

                                <label for="year_pass">Year</label>

                                <input type="text" name="year_pass[]" id="year_pass" value="" class="form-control" autocomplete="off" placeholder="Year" maxlength="4"> 

                                   <?php } ?>

                            </div> 

                        </div>
                          
                        <div class="col-lg-4">

                            <div class="form-group">
                            
                            <?php if(!isset($_GET['id'])) { ?>
                            
                            <label for="attach_certificate">Attach Certificate</label>
                            
                            <input type="file" name="attch_cert[]" id="attch_cert" class="form-control"  value= "" autocomplete="off">
                            <?php } ?>
                                         
                            </div> 

                        </div>
                    <?php if(!isset($_GET['id'])) { ?>
                     
                     <div class="col-lg-2">

                            <div class="form-group">

                               <button class="btn btn-primary btn-xs add_field_button">+</button>

                            </div>

                        </div>
                            
                    <?php } ?>
                          
                </div> 
                <?php 
                if(isset($_GET['id'])) { ?>
                    <div class="col-lg-2">
                        <div class="form-group">
                           <button class="btn btn-primary btn-xs add_field_button">+</button>
                        </div>
                    </div> 
                <?php 
                } ?>

            <?php 
            if (isset($_GET['id']))
            {
                $ftcqry = mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_employee_education x, hr_employee_service_register y WHERE y.ref_id=$id AND y.unique_id = x.unique_id");
                $k = 1;  
                while($req=mysqli_fetch_object($ftcqry))
                {?>

            <div id="append" class="col-lg-12" style="border: 2px dotted #33333382;border-radius: 12px;margin-top: 10px;margin-bottom: 20px; padding-top: 7px;">

                <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $result->unique_id; ?>">

                    <div class="col-lg-4">

                        <div class="form-group">
                        
                        <label for="displ_name">Discipline</label>

                            <input type="text" name="displ_name[]" id="displ_name" value="<?php if(isset($_GET['id'])){ echo $req->displ_name ; } ?>" class="form-control" autocomplete="off" placeholder="Discipline">

                        </div>

                    </div>

                    <div class="col-lg-2">

                        <div class="form-group">
                        
                        <label for="mark_seq">Marks(%)</label>

                            <input type="text" name="mark_seq[]" id="mark_seq" value="<?php if(isset($_GET['id'])){ echo $req->mark_seq ; } ?>" class="form-control" autocomplete="off" placeholder="Board">

                        </div>

                    </div>

                    <div class="col-lg-4">

                        <div class="form-group">
                        
                        <label for="insti_name">Institution Name</label>

                            <input type="text" name="insti_name[]" id="insti_name" value="<?php if(isset($_GET['id'])){ echo $req->insti_name ; } ?>" class="form-control" autocomplete="off" placeholder="Institution Name">

                        </div>

                    </div>
                    
                    <div class="col-lg-4">

                            <div class="form-group">
                            
                            <label for="board_university">Board/University</label>

                                <input type="text" name="board_univrsity[]" id="board_univrsity" value="<?php if(isset($_GET['id'])){ echo $req->board_university ; } ?>" class="form-control" autocomplete="off" placeholder="Board/University">

                            </div> 

                    </div>

                    <div class="col-lg-2">
                        <div class="form-group">
                            <label for="year_pass">Year</label>
                            <input type="text" name="year_pass[]" id="year_pass" value="<?php if(isset($_GET['id'])){ echo $req->year_pass ; } ?>" class="form-control" autocomplete="off" placeholder="Year"> </div>
                        </div>
                    
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="attach_certificate">Attach Certificate</label>
                                <input type="file" name="attch_cert[]" id="attch_cert" class="form-control">                       
                                <?php
                                if(isset($_GET['id'])){
                                    if($req->attachment!='')
                                    { ?>
                                        <?php echo $req->attachment; ?>

                                        <input type="hidden" name="attch_cert_u[]" value="<?php  echo $req->attachment;  ?>"class= "form-control">
                                    <?php  
                                    }
                                    else { ?>
                                        <input type="hidden" name="attch_cert_u[]" value="" class= "form-control">                          
                                    <?php 
                                    }  
                                }  ?>                    
                            </div>
                        </div>
            
                        <?php if($k > 1) { ?>
                            <button class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button>
                        <?php } ?> 
                    </div>

                    <?php 
                    $k++; } 
                    } ?>
                </div>
            </fieldset>
        <fieldset>
        <legend>
        <?php
        if(isset($_GET['id'])){
            $gtid = $_GET['id'];
            $chki = mysqli_query($con,"SELECT y.* FROM `hr_employee_service_register` x, `hr_employee_experience` y WHERE x.`ref_id` = $gtid AND x.`unique_id` = y.`unique_id` ");
            $ft_chk = mysqli_num_rows($chki); 
        }?>
    <input type="checkbox" name="expCheckbox" id="expCheckbox" value="2" <?php if((isset($_GET['id']))&&$ft_chk > 0){echo "checked";} ?>>
    <label for="expdetail"><h5><b>Check, If Experienced:</b></h5></label>
 </legend>
 
<div id="expdiv">
    <div class="input_fields_wraptwo">

				<div class="col-lg-2">

                    <div class="form-group">
                        <button id="addrem" class="btn btn-primary btn-xs addtwo_field_button">+</button>
                    </div>
                                    
                </div>
				<script>
                    $("#expCheckbox").click(function(){
                        if($('input[name="expCheckbox"]:checked')){
                            $("#chkw").val(10);
                        }
                    });   
                </script>
                <div class="col-lg-12" id="shwdv" <?php if((!isset($_GET['id'])) || ((isset($_GET['id'])) && $ft_chk == 0 )){ ?> style="border: 2px dotted #33333382;border-radius: 12px;margin-top: 10px;margin-bottom: 20px; padding-top: 7px;" <?php } ?>> 

                                    <div class="col-lg-4">

                                       <div class="form-group">

                                          <?php if((!isset($_GET['id'])) || ((isset($_GET['id'])) && $ft_chk == 0 )){ ?>  

                                         <label for="com_name">Company Name</label>

                                        <input type="text" name="com_name[]" id="com_name"  class="form-control" autocomplete="off" placeholder="Company Name"> 

                                          <?php } ?>

                                       </div> 

                                    </div>                  

                                   

                                 <div class="col-lg-4">

                                     <div class="form-group">

                                        <?php if((!isset($_GET['id'])) || ((isset($_GET['id'])) && $ft_chk == 0 )){ ?>  

                                        <label for="designation">Designation</label>

                                        <input type="text" name="designation[]" id="designation"  class="form-control" autocomplete="off" placeholder="Designation">

                                   <?php } ?>

                                     </div>

                                </div>

                                <div class="col-lg-2">

                                     <div class="form-group">

                                        <?php if((!isset($_GET['id'])) || ((isset($_GET['id'])) && $ft_chk == 0 )){ ?> 

                                        <label for="from_dt">From Date</label>

                                        <div class='input-group date' id='datetimepicker8'>

                                                <input type="text" name="frm_dt[]" id="frm_dt" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off">

                                            <span class="input-group-addon">

                                                <span class="glyphicon glyphicon-calendar"></span>

                                            </span>

                                        </div>

                                   <?php } ?>

                                     </div>

                                </div> 
                                <div class="col-lg-2">

                                     <div class="form-group">

                                        <?php if((!isset($_GET['id'])) || ((isset($_GET['id'])) && $ft_chk == 0 )){ ?> 

                                        <label for="to_dt">To Date</label>

                                        <div class='input-group date' id='datetimepicker9'>

                                                <input type="text" name="to_dt[]" id="to_dt" class="form-control" placeholder="YYYY-MM-DD"   autocomplete="off">

                                            <span class="input-group-addon">

                                                <span class="glyphicon glyphicon-calendar"></span>

                                            </span>

                                        </div>

                                   <?php } ?>

                                     </div>

                                </div>

                                                 

                                   <div class="col-lg-2">

                                       <div class="form-group">

                                       <?php if((!isset($_GET['id'])) || ((isset($_GET['id'])) && $ft_chk == 0 )){ ?> 

                                         <label for="promo_nos">No. Of Promotions</label>

                                        

                                          <input type="number" name="promo_nos[]" id="promo_nos"  class="form-control" autocomplete="off" placeholder="No. Of Promotions"> 

                                           <?php } ?>

                                       </div> 

                                    </div>                  

                                   

                                <div class="col-lg-2">

                                        <div class="form-group">

                                             <?php if((!isset($_GET['id'])) || ((isset($_GET['id'])) && $ft_chk == 0 )){ ?>  

                                            <label for="com_salary">Salary</label>

                                            <div class="input-group">

                                               <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                            

                                              <input type="text" name="com_salary[]" id="com_salary"  class="form-control" autocomplete="off" placeholder="Salary">

                                            </div>

                                             <?php } ?>

                                  

                                        </div>
                                </div> 
                                
                            <div class = "input_fields_wrapinsidell">
                                <div class="col-lg-3">

                                        <div class="form-group">

                                        <?php if((!isset($_GET['id'])) || ((isset($_GET['id'])) && $ft_chk == 0 )){ ?> 
                                        
                                            <label for="">Supporting Document</label>
                                            <select name="suppt_doc0[]" id="suppt_doc" class="form-control exp0" data-id="0" <?php if(isset($_POST['expCheckbox'])) { ?> required <?php } ?> >
                                            <option value="">--Select--</option>
                                            <option value="Offer Letter">Offer Letter</option>
                                            <option value="Reliving Letter">Reliving Letter</option>
                                            <option value="Appointment Letter">Appointment Letter</option>
                                            <option value="Salary Proof">Salary Proof</option>
                                            </select>
                                            <?php } ?>
                                        </div>
                                </div>
                                
                            
                            
                                <div class="col-lg-3">
                                        
                                    <div class="form-group">

                                            <?php if((!isset($_GET['id'])) || ((isset($_GET['id'])) && $ft_chk == 0 )){ ?> 
                                            
                                            <label for="choose_attchment">Choose Attachment</label>

                                            <input type="file" name="choose_attch0[]" id="choose_attch" class="form-control"  value= "" autocomplete="off" <?php if(isset($_POST['expCheckbox'])) { ?> required <?php } ?>>

                                            <?php } ?>
                                    </div>
                                </div>

                                <?php if((!isset($_GET['id'])) || ((isset($_GET['id'])) && $ft_chk == 0 )){ ?> 
                                
                                <div class="col-lg-1">

                                    <div class="form-group">

                                        <button id="addinside" class="btn btn-primary btn-xs addinside_field_button">+</button>

                                    </div>
                                    
                                </div> 
                            <?php } ?>
                                
                            </div>
                            
                    <?php //if(!isset($_GET['id'])){?>
                                <!--<div class="col-lg-2">

                                    <div class="form-group" style="margin-left: 81px;">

                                        <button id="addrem" class="btn btn-primary btn-xs addtwo_field_button">+</button>

                                    </div>
                                    
                                </div>-->
                    <?php //} ?>          
                              
                                
                </div> 
                <?php //if(isset($_GET['id'])){?>
                                
                    <?php //} ?>              
                    <?php 

                    if (isset($_GET['id'])) {

                        $ftexqry = mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_employee_experience x, hr_employee_service_register y WHERE y.ref_id=$id AND y.unique_id = x.unique_id");

                    $k = 1;  
                    $gt = 8788;    
                    $qw = 0;
					$cntrw = mysqli_num_rows($ftexqry);
                    while($reex=mysqli_fetch_object($ftexqry)) { 

                    ?>



                    <div id="appendtwo" class="col-lg-12" style="border: 2px dotted #a9193a96;border-radius: 12px;margin-top: 10px;margin-bottom: 20px;">
						<input type="hidden" name="mixvl" id="mixvl" value="<?php echo $cntrw; ?>">
                        <div class="col-lg-4">

                            <div class="form-group">

                                <label for="com_name">Company Name</label>

                                <input type="text" name="com_name[]" id="com_name" value="<?php if(isset($_GET['id'])){ echo $reex->comp_name ; } ?>" class="form-control" autocomplete="off" placeholder="Company Name"> 
								
							</div>

                        </div>

                        <div class="col-lg-4">

                            <div class="form-group">

                                <label for="designation">Designation</label>

                                <input type="text" name="designation[]" id="designation" value="<?php if(isset($_GET['id'])){ echo $reex->designation ; } ?>" class="form-control" autocomplete="off" placeholder="Designation"> 
							</div>

                        </div>

                        <div class="col-lg-2">

                                <div class="form-group">
                                   <label for="frm_dt">From Date</label>
                                    <div class="input-group date" id="datetimepicker8">

                                        <input type="text" name="frm_dt[]" id="frm_dt" value="<?php if(isset($_GET['id'])){ echo $reex->frm_dt; } ?>" class="form-control" placeholder="YYYY-MM-DD" value="" autocomplete="off"> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span> </span>

                                    </div>

                                </div>

                        </div>
                        
                        <div class="col-lg-2">

                                <div class="form-group">
                                <label for="to_dt">To Date</label>

                                    <div class="input-group date" id="datetimepicker9">

                                        <input type="text" name="to_dt[]" id="to_dt" value="<?php if(isset($_GET['id'])){ echo $reex->to_dt; } ?>" class="form-control" placeholder="YYYY-MM-DD" value="" autocomplete="off"> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span> </span>

                                    </div>

                                </div>

                        </div>

                        <div class="col-lg-2">

                            <div class="form-group">
                                
                                <label for="promo_nos">No. Of Promotions</label>

                                <input type="number" name="promo_nos[]" id="promo_nos" value="<?php if(isset($_GET['id'])){ echo $reex->promo_nos ; } ?>" class="form-control" autocomplete="off" placeholder="No. Of Promotions"> 
                            </div>

                        </div>

                        <div class="col-lg-2">

                            <div class="form-group">

                                <label for="com_salary">Salary</label>

                                <div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span>

                                    <input type="text" name="com_salary[]" id="com_salary" value="<?php if(isset($_GET['id'])){ echo $reex->com_salary ; } ?>" class="form-control" autocomplete="off" placeholder="Salary"> 
								</div>

                            </div>

                        </div>

                        <?php if(isset($_GET['id'])){ ?>

                            <div class="col-lg-1">
                                <div class="form-group">
                                    <button id="addinside" class="btn btn-primary btn-xs addinside_field_button1<?php echo $gt; ?>">+</button>
                                </div>
                            </div>
							
                        <?php } ?>
						<?php
   /* if(isset($_GET['id'])){
        $gtid1 = $_GET['id'];
        $chki1 = mysqli_query($con,"SELECT y.* FROM `hr_employee_service_register` x, `hr_employee_experience` y WHERE x.`ref_id` = $gtid1 AND x.`unique_id` = y.`unique_id` ");
        $ft_chk1 = mysqli_num_rows($chki1); 
        }
    ?>

<?php //if(isset($_POST['expCheckbox']) )  { ?>
<script> 
var a = '<?php echo $ft_chk1; ?>';
if ($('#expCheckbox').is(':checked') && (a == 0) ){
	alert("jhghjgj");
}
</script>

 
<input type="text" id="a1">
<?php// } */?>
						

<script type="text/javascript">

    $(document).ready(function() {

        var max         = 5; //Educational  Field
         
        var x = 1; 
        var yt = '<?php echo $qw; ?>';
        var qt = 8789;
        //var ty = $("#abcnew").val();
        //alert(ty);

        var dataId = '<?php echo $gt; ?>';
        //alert(dataId);
        var wrap        = $(".input_fields_wrapinside1"+dataId); 
        var add         = $(".addinside_field_button1"+dataId);

        $(add).click(function(e){ 

            e.preventDefault();

            if(x < max){ 

                x++; 
                //yt++;
                qt++;                               

                
               $(wrap).append('<div id="append1'+dataId+'" data-id="'+qt+'" class="col-lg-12"><div class="col-lg-2"></div><div class="col-lg-2"></div><div class="col-lg-1"></div><div class="col-lg-3"><div class="form-group"><label for="">Supporting Document</label><select name="suppt_doc'+yt+'[]" id="suppt_doc" class="form-control" required><option value="">--Select--</option><option value="Offer Letter">Offer Letter</option><option value="Reliving Letter">Reliving Letter</option><option value="Appointment Letter">Appointment Letter</option><option value="Salary Proof">Salary Proof</option></select></div></div><div class="col-lg-3"><div class="form-group"><label for="choose_attchment">Choose Attachment</label><input type="file" name="choose_attch'+yt+'[]" id="choose_attch" class="form-control" value= "" autocomplete="off" required></div></div><button class="btn btn-danger btn-xs remove_fielddbl'+dataId+'" style="margin-top:5px;">X</button></div>'); 

            }

        });

       

        $(wrap).on("click",'.remove_fielddbl'+dataId, function(e){ //user click on remove text
		
		//alert("hiiiiiiii");
            e.preventDefault(); 
            //var ttk = qt-1;
            //var dataId = $("#append1"+dataId).attr("data-id");
            //alert(dataId);

            $(this).parent('#append1'+dataId).remove(); x--; qt--;

        })

    });

</script>

                    <div class="input_fields_wrapinside1<?php echo $gt; ?>" id="abc" data-id="<?php echo $gt; ?>">
                            
                        <?php 
                        $dbl = mysqli_query($con,"SELECT * FROM hr_employee_experience_doubleappend WHERE unique_id = '$reex->unique_id' AND comp_name = '$reex->comp_name'");
                        $kj = 1;
                        //$qw = 0;
                        while($ft_dbl = mysqli_fetch_object($dbl)){
                        ?>
                        
                        <div id="append1<?php echo $gt; ?>">
                            <div class="col-lg-2"></div>
                                <div class="col-lg-2"></div>
                                <div class="col-lg-1"></div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label for="supporting document">Supporting Document</label>
                                        <select name="suppt_doc<?php echo $qw; ?>[]" id="suppt_doc" class="form-control">
                                            <?php 
                                            if(isset($_GET['id'])){
                                                echo '<option value="'.$ft_dbl->supporting_doc_name.'">'.$ft_dbl->supporting_doc_name.'</option>';
                                            }?>
                                            <option value="">--Select--</option>
                                            <option value="Offer Letter">Offer Letter</option>
                                            <option value="Reliving Letter">Reliving Letter</option>
                                            <option value="Appointment Letter">Appointment Letter</option>
                                            <option value="Salary Proof">Salary Proof</option>
                                        </select>    
                                    </div>
                                </div>
                        
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="document">Attach Doc</label>
                                    <input type="file" name="choose_attch<?php echo $qw; ?>[]" id="choose_attch" class="form-control"  value="" autocomplete="off">
                                    <?php
                                    if(isset($_GET['id'])){
                                        if($ft_dbl->supporting_doc_attchmnt!='')
                                        { ?>
                                            <?php echo $ft_dbl->supporting_doc_attchmnt; ?>
                                            <input type="hidden" name="choose_attch_u<?php echo $qw; ?>[]" value="<?php  echo $ft_dbl->supporting_doc_attchmnt; ?>"class= "form-control">
                                        <?php 
                                        }
                                        else { ?>
                                          <input type="hidden" name="choose_attch_u<?php echo $qw; ?>[]" value=""class= "form-control">
                                        <?php 
                                        }  
                                    }  ?>
                                </div>
                            </div>

                            <?php if( $kj> 1) { ?>
                                <div class="col-lg-1 remove_fielddbl<?php echo $gt; ?>">
                                    <div class="form-group">
                                        <button class="btn btn-danger btn-xs remove_fielddbl<?php echo $gt; ?>" style="margin-top: 18px;">X</button>
                                    </div>
                                </div>
                            <?php } ?>                
                        </div>
                        <?php $kj++; } ?>
                    </div>
                    
                    <?php if( $k> 1) {?>
                        <button class="btn btn-danger btn-xs removetwo_field" style="margin-top:55px;float: right;">X</button>
                    <?php } ?>

                </div>

                <?php $k++;$qw++;$gt++; }} ?>

            </div>
            <div class="col-lg-12" style="border: 2px dotted #33333382;border-radius: 12px;margin-top: 10px;margin-bottom: 20px; padding-top:7px;">
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="esi_no">ESI No.</label>
                        <input type="text" name="esi_no" id="esi_no" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->exp_esi_no; } ?>" placeholder="ESI Number" autocomplete="off">
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="document">Attach Doc</label>
                        <input type="file" name="esi_attachment" id="esi_attachment" class="form-control"  value="" autocomplete="off">

                        <?php
                        if(isset($_GET['id'])){
                            if($result->exp_esi_attachmnt!='')
                            {?>
                                <?php echo $result->exp_esi_attachmnt; ?>
                                <input type="hidden" name="esi_attachment_u" value="<?php echo $result->exp_esi_attachmnt; ?>"class= "form-control">
                            <?php  
                            } else { ?>
                                <input type="hidden" name="esi_attachment_u" value=""class= "form-control">
                            <?php 
                            }  
                        }  ?>
                    </div>
                </div>
            </div>

        <div class="col-lg-12" style="border: 2px dotted #33333382;border-radius: 12px;margin-top: 10px;margin-bottom: 20px; padding-top:7px;">
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="uan_no">UAN No.</label>
                    <input type="text" name="uan_no" id="uan_no" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->exp_uan_no; } ?>" placeholder="UAN Number" autocomplete="off">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="document">Attach Doc</label>
                    <input type="file" name="uan_attachment" id="uan_attachment" class="form-control"  value="" autocomplete="off">

                    <?php
                    if(isset($_GET['id'])){
                        if($result->exp_uan_attachmnt!='')
                        {?>
                            <?php echo $result->exp_esi_attachmnt; ?>
                            <input type="hidden" name="uan_attachment_u" value="<?php echo $result->exp_uan_attachmnt; ?>"class= "form-control">
                        <?php    
                        } 
                        else { ?>
                            <input type="hidden" name="uan_attachment_u" value=""class= "form-control">
                        <?php 
                        }  
                    }  ?>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="epf_no">EPF No.</label>
                    <input type="text" name="epf_no" id="epf_no" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->exp_epf_no; } ?>" placeholder="EPF Number" autocomplete="off">
                </div>
            </div>
        </div>
    </div>
</fieldset>

<fieldset>
    <legend>
        <?php
        if(isset($_GET['id'])){
            $gtid = $_GET['id'];
            $chki = mysqli_query($con,"SELECT y.* FROM `hr_employee_service_register` x, `hr_employee_dependents` y WHERE x.`ref_id` = $gtid AND x.`unique_id` = y.`unique_id` ");
            $ft_chk1 = mysqli_num_rows($chki); 
        }?>
        <input type="checkbox" name="depCheckbox" id="depCheckbox" value="1" <?php if((isset($_GET['id']))&&$ft_chk1 > 0){echo "checked";} ?>>
        <label for="dependants"><h5><b>Check, If Having Dependents:</b></h5></label>
    </legend>

    
    <div class="input_fields_wrapfour" id="depdiv">
        <div class="col-lg-12" <?php if((!isset($_GET['id'])) || ((isset($_GET['id'])) && $ft_chk1 == 0 ) ){ ?> style="border: 2px dotted #33333382;border-radius: 12px;margin-top: 10px;margin-bottom: 20px; padding-top:7px;" <?php } ?>>

            <div class="col-lg-4">
                <div class="form-group">
                    <?php 
                    if((!isset($_GET['id'])) || ((isset($_GET['id'])) && $ft_chk1 == 0 ) ){ ?>
                        <label for="dependent_name">Name</label>
                        <input type="text" name="dependent_name[]" id="dependent_name" value="" class="form-control" autocomplete="off" placeholder="Name"> 
                    <?php 
                    } ?>
                </div> 
            </div>

            <div class="col-lg-4">
                <div class="form-group">
                    <?php 
                    if((!isset($_GET['id'])) || ((isset($_GET['id'])) && $ft_chk1 == 0 ) ){ ?>
                        <label for="relationship">Relationship</label>
                        <input type="text" name="dependent_relatnship[]" id="dependent_relatnship" class="form-control" autocomplete="off" placeholder="Relationship">
                    <?php 
                    } ?>
                </div>
            </div>

                         

                        <div class="col-lg-3">

                            <div class="form-group">

                                        

                                        <?php if((!isset($_GET['id'])) || ((isset($_GET['id'])) && $ft_chk1 == 0 ) ){ ?>
                                            <label for="dependent_dob">DOB</label>

                                        <div class='input-group date' id='datetimepicker10'>

                                        <input type="text" name="dependent_dob[]" id="dependent_dob" class="form-control" placeholder="YYYY-MM-DD"  value= "" autocomplete="off">

                                        <span class="input-group-addon">

                                            <span class="glyphicon glyphicon-calendar"></span>

                                        </span>

                                        </div>

                            <?php } ?>

                                               

                            </div>

                        </div>
                        
                        <div class="col-lg-4">

                             <div class="form-group">
                             
                                <?php if((!isset($_GET['id'])) || ((isset($_GET['id'])) && $ft_chk1 == 0 ) ){ ?>

                                <label for="dependent_ocupation">Occupation</label>

                                <input type="text" name="dependent_ocupation[]" id="dependent_ocupation" value="" class="form-control" autocomplete="off" placeholder="Occupation"> 

                                <?php } ?>

                             </div> 

                        </div>

                        <div class="col-lg-4">

                            <div class="form-group">
                            
                               <?php if((!isset($_GET['id'])) || ((isset($_GET['id'])) && $ft_chk1 == 0 ) ){ ?>

                                <label for="dependent_aadhar">Aadhar No</label>

                                <input type="text" name="dependent_aadhar[]" id="dependent_aadhar" value="" class="form-control" autocomplete="off" placeholder="Aadhar No"> 

                                   <?php } ?>

                            </div> 

                        </div>
                          
                        <div class="col-lg-3">

                            <div class="form-group">
                            
                            <?php if((!isset($_GET['id'])) || ((isset($_GET['id'])) && $ft_chk1 == 0 ) ){ ?>
                            
                            <label for="dependent_attachment">Attachment</label>
                            
                            <input type="file" name="dependent_attachment[]" id="dependent_attachment" class="form-control"  value= "" autocomplete="off">
                            <?php } ?>
                                         
                            </div> 

                        </div>
                
                <?php if(!isset($_GET['id'])){?>
                <div class="col-lg-1">

                        <div class="form-group">

                               <button class="btn btn-primary btn-xs fouradd_field_button">+</button>

                        </div>

                </div>
                <?php } ?>
                          

                         
                </div>
                
                <?php if(isset($_GET['id'])){?>
                <div class="col-lg-1">

                        <div class="form-group">

                               <button class="btn btn-primary btn-xs fouradd_field_button">+</button>

                        </div>

                </div>
                <?php } ?>
           

            <?php 
            if (isset($_GET['id'])) {

                $ftcqry = mysqli_query($con, "SELECT x.*,y.unique_id FROM hr_employee_dependents x, hr_employee_service_register y WHERE y.ref_id=$id AND y.unique_id = x.unique_id");
                $k = 1;      

                while($req = mysqli_fetch_object($ftcqry)) { 

                ?>


            <div id="appendfour" class="col-lg-12" style="border: 2px dotted #33333382;border-radius: 12px;margin-top: 10px;margin-bottom: 20px; padding-top: 7px;">

                <!-- <input type="text" name="unique_id" id="unique_id" value="<?php echo $result->unique_id; ?>"> -->

                    <div class="col-lg-4">

                        <div class="form-group">
                        
                        <label for="dependent_name">Name</label>

                            <input type="text" name="dependent_name[]" id="dependent_name" value="<?php if(isset($_GET['id'])){ echo $req->name ; } ?>" class="form-control" autocomplete="off" placeholder="Name">

                        </div>

                    </div>

                    <div class="col-lg-4">

                        <div class="form-group">
                        
                        <label for="dependent_relatnship">Relationship</label>

                            <input type="text" name="dependent_relatnship[]" id="dependent_relatnship" value="<?php if(isset($_GET['id'])){ echo $req->dependnt_relationship ; } ?>" class="form-control" autocomplete="off" placeholder="Relationship">

                        </div>

                    </div>

                    <div class="col-lg-3">

                        <label for="dependent_dob">DOB</label>

                            <!-- <input type="text" name="dependent_dob[]" id="dependent_dob" value="<?php if(isset($_GET['id'])){ echo $req->dependent_dob ; } ?>" class="form-control" autocomplete="off" placeholder="DOB"> -->
                            
                            <div class="form-group">

                                    <div class="input-group date" id="datetimepicker10">

                                        <input type="text" name="dependent_dob[]" id="dependent_dob" value="<?php if(isset($_GET['id'])){ echo $req->dob; } ?>" class="form-control" placeholder="YYYY-MM-DD" value="" autocomplete="off"> <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span> </span>

                                    </div>

                                </div>
                    </div>
                    
                    <div class="col-lg-4">

                            <div class="form-group">
                            
                            <label for="dependent_ocupation">Occupation</label>

                                <input type="text" name="dependent_ocupation[]" id="dependent_ocupation" value="<?php if(isset($_GET['id'])){ echo $req->occupation ; } ?>" class="form-control" autocomplete="off" placeholder="Occupation">

                            </div> 

                    </div>

                    <div class="col-lg-4">

                        <div class="form-group">
                            <label for="dependent_aadhar">Aadhar No.</label>
                            <input type="text" name="dependent_aadhar[]" id="dependent_aadhar" value="<?php if(isset($_GET['id'])){ echo $req->adhar_no ; } ?>" class="form-control" autocomplete="off" placeholder="Aadhar No"> </div>
                        </div>
                    
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="dependant_attachment">Attachment</label>
                                <input type="file" name="dependent_attachment[]" id="dependent_attachment" class="form-control" value="" autocomplete="off">

                                <?php
                                if(isset($_GET['id'])){
                                    if($req->attachment!='')
                                    {?>
                                        <?php echo $req->attachment; ?>
                                        <input type="hidden" name="dependent_attachment_u[]" value="<?php echo $req->attachment; ?>" class= "form-control">
                                    <?php 
                                    }
                                    else { ?>
                                        <input type="hidden" name="dependent_attachment_u[]" value="" class= "form-control">

                                    <?php }
                                } ?>
                            </div>
                        </div>
            
                        <?php if($k > 1) { ?>
                            <button class="btn btn-danger btn-xs removefour_field" style="margin-top:3px;">X</button>
                        <?php } ?>
                    </div>

             <?php $k++; } } ?>

</div>

        

</fieldset>

<!-- fields to add during edit -->


						<?php
    if(isset($_GET['id'])){
        $gtid1 = $_GET['id'];
        $chkdata = mysqli_query($con,"SELECT x.* FROM `hr_employee_service_register` x WHERE x.`ref_id` = $gtid1");
        $fetch_chk = mysqli_num_rows($chkdata); 
	
    

 if($fetch_chk>0){ ?>
 
 
 <?php
if(isset($_GET['id'])){
	$rid = $_GET['id'];
//echo $rid;	
//$ftqry1 = mysqli_query($con, "SELECT x.`apply_pos`, z.`final_salary` FROM `hr_onboarding_cvshortlisting_walkin_merge` x, `hr_onboarding_raise_request` z WHERE x.`id` = z.`row_id` AND x.`id`='$rid'");

$ftqry1 = mysqli_query($con, "SELECT DISTINCT(x.apply_pos), x.offer_letter_attchmnt, z.*, j.rept_per, m.fullname, c.created_on, c.organisation_id, o.organisation, d.dept_name, l.lname, x.dept, x.loctn FROM hr_onboarding_cvshortlisting_walkin_merge x, hr_onboarding_raise_request z, mstr_emp m, hr_job_description j, hr_onboarding_raise_offerltr c, hr_location l, hr_department d, prj_organisation o WHERE d.id = x.dept AND l.id = x.loctn AND x.id = z.row_id AND x.jd_no = j.jdno AND c.row_id = x.id AND j.rept_per=m.id AND c.organisation_id=o.id AND x.id='$rid'");

$gtres = mysqli_fetch_object($ftqry1);	
}
$created_on = $gtres->created_on;
$createDate = new DateTime($created_on);
$offr_ltr_issue_dt = $createDate->format('Y-m-d');

$consolidate = $gtres->consolidated_or_nt;

if($consolidate == 'Yes'){
	$pf = 'No';
	$esi = 'No';
}
else if($consolidate == 'No'){
	$pf = 'Yes';
	$nwqry = mysqli_query($con,"SELECT `gross_sal` from  hr_onboarding_sal_calculation WHERE row_id = '$rid'");
	$ftch = mysqli_fetch_object($nwqry);
	$dta = $ftch->gross_sal;
	if($dta>=21000){
		$esi = 'No';
	}
	else{
		$esi = 'Yes';
	}
} 
else {
	$pf='Not Applicable';
	$esi = 'Not Applicable';
}
?>
						<input type="hidden" name="pf" id="pf" value="<?php echo $pf; ?>">

						<input type="hidden" name="esi" id="esi" value="<?php echo $esi; ?>">
                        <div style="width: 23%;padding:0.02px;background-color: #dddddda6;border-radius: 36px;margin-left: 41%;margin-top: 10px;"><h4 style="padding-left:2px;">GROUP SURYA DETAILS</h4></div>
                        
                        <fieldset><legend><h5><b>Employer Details:</b></h5></legend>
                            
                            
                        <div class="col-lg-12">

                                <div class="col-lg-4">              

                                    <div class="form-group">

                                        <label for="employer_id">Employee Id</label>

                                        <input type="text" name="employer_id" id="employer_id" class="form-control"  value= "<?php if(isset($_GET['id'])){ echo $result->employee_id; } ?>" placeholder="Employee Id" autocomplete="off">

                                    </div>

                                </div>

                                <div class="col-lg-4">  

                                    <div class="form-group">

                                     <label for="joining_date">Date of Joining </label>

                                     <div class='input-group date' id='datetimepicker4'>

                                        <input type="text" name="joining_date" id="joining_date" class="form-control" style="background-color:#d2d2d2" placeholder="YYYY-MM-DD" readonly value= "<?php if(isset($_GET['id']) && ($result->date_of_joining !== '0000-00-00')){ echo $result->date_of_joining; } else { echo date('Y-m-d'); } ?>" autocomplete="off">
										
										<span class="input-group-addon">

                                            <span class="glyphicon glyphicon-calendar"></span>

                                        </span>

                                     </div>

                                    </div>

                                </div>

                                <div class="col-lg-4">              

                                    <div class="form-group">

                                        <label for="location">Location</label>
                                        
                                        <select name="location" id="location"  class="form-control" style="background-color:#d2d2d2">

                                            <?php   

                                            if(isset($_GET['id']) && $result->location_id != '0'){



                                               echo '<option value="'. $result->location_id .'">'. $result->lname .'</option> ';?>
                                               
                                               <option value="">--Select--</option>

                                            <?php

                                                $loctnqry = "SELECT * FROM hr_location WHERE status='1' ";

                                                $qry_exe = mysqli_query($con,$loctnqry);

                                                while ($qry_rslt = mysqli_fetch_object($qry_exe))

                                                {

                                                    echo '<option value="'. $qry_rslt->id .'">'. $qry_rslt->lname .'</option> ';

                                                }?>
                                            <?php } else{

                                            ?>

                                            <?php echo '<option value="'. $gtres->loctn .'">'. $gtres->lname .'</option> ';?>
                                            <option value="">--Select--</option>

                                            <?php

                                                $loctnqry = "SELECT * FROM hr_location WHERE status='1' ";

                                                $qry_exe = mysqli_query($con,$loctnqry);

                                                while ($qry_rslt = mysqli_fetch_object($qry_exe))

                                                {

                                                    echo '<option value="'. $qry_rslt->id .'">'. $qry_rslt->lname .'</option> ';

                                                }

                                            } ?>



                                        </select> 

                                    </div>

                                </div>

                        </div>
                        
                        <div class="col-lg-12">

                                <div class="col-lg-4">              

                                    <div class="form-group">

                                        <label for="position">Position</label>

                                        <input type="text" name="position" id="position" class="form-control" readonly value= "<?php if(isset($_GET['id']) && ($result->position != '')){ echo $result->position;} else { echo $gtres->apply_pos; } ?>" placeholder="Position" autocomplete="off" style="background-color:#d2d2d2">

                                    </div>

                                </div>

                                <div class="col-lg-4">  

                                <div class="form-group">

                                    <label for="department">Department</label>
                                     
                                    <select name="department" id="department"  class="form-control" onChange="myFunction()" style="background-color:#d2d2d2">

                                            <?php   

                                            if(isset($_GET['id']) && $result->department_id !== '0'){



                                               echo '<option value="'. $result->department_id .'">'. $result->dept_name .'</option> ';?>
                                               <option value="">--Select--</option>

                                            <?php

                                                $deptqry = "SELECT * FROM hr_department WHERE status='1' ";

                                                $qry_exe1 = mysqli_query($con,$deptqry);

                                                while ($qry_rslt1 = mysqli_fetch_object($qry_exe1))

                                                {

                                                    echo '<option value="'. $qry_rslt1->id .'">'. $qry_rslt1->dept_name .'</option> ';

                                                } ?>
                                     
                                            <?php } else {?>
											 
									
											<?php echo '<option value="'. $gtres->dept .'">'. $gtres->dept_name .'</option> ';?>
                                               
                                            <option value="">--Select--</option>

                                            <?php

                                                $deptqry = "SELECT * FROM hr_department WHERE status='1' ";

                                                $qry_exe1 = mysqli_query($con,$deptqry);

                                                while ($qry_rslt1 = mysqli_fetch_object($qry_exe1))

                                                {

                                                    echo '<option value="'. $qry_rslt1->id .'">'. $qry_rslt1->dept_name .'</option> ';

                                                }

                                            } ?>
									</select>  
                                </div>

                                </div>

                                <div class="col-lg-4">              

                                    <div class="form-group">

                                        <label for="dept_head">Department Head</label>

                                        <select name="dept_head" id="dept_head"  class="form-control" style="background-color:#d2d2d2">

                                            <?php   

                                            if(isset($_GET['id']) && $result->dept_head !== '0'){



                                               echo '<option value="'. $result->dept_head .'">'. $result->fullname .'</option> ';?>
                                               <option value="">--Select--</option>

                                            <?php

                                                $depthdqry = "SELECT * FROM mstr_emp WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$depthdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->fullname .'</option> ';

                                                } ?>
                                                
                                            <?php } else {

                                            ?>

                                            <?php echo '<option value="'. $gtres->rept_per .'">'. $gtres->fullname .'</option> ';?> 

                                            <option value="">--Select--</option>

                                            <?php

                                                $depthdqry = "SELECT * FROM mstr_emp WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$depthdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->fullname .'</option> ';

                                                }

                                            } ?>



										</select> 

                                    </div>

                                </div>

                        </div>
                            
                            
                        <div class="col-lg-12"> 
                            
                                <div class="col-lg-3">              
                                    <div class="form-group">
                                        <label for="off_lett">Offer Letter Issue Date</label>

                                        <div class='input-group date' id='datetimepicker2'>
                                            <input type="text" name="off_lett" id="off_lett" class="form-control" placeholder="YYYY-MM-DD"  value= "<?php if(isset($_GET['id']) && ($result->offr_ltr_issue_dt != '0000-00-00')){ echo $result->offr_ltr_issue_dt; } else { echo $offr_ltr_issue_dt;} ?>" autocomplete="off" style="background-color:#d2d2d2">
                                            <span class="input-group-addon">
                                                <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="off_let_pic">Attachment</label>

                                        

                                        <input type="file" name="off_let_pic" id="off_let_pic" class="form-control"  value= "" autocomplete="off" style="background-color:#d2d2d2">

                                         <?php

                                        if(isset($_GET['id'])){



                                        if($result->offr_ltr_pic!='')

                                                { 

                                                ?>

                                                 <?php echo $result->offr_ltr_pic; ?>

                                                <input type="hidden" name="off_let_pic_u" value="<?php  echo $result->offr_ltr_pic;  ?>"class= "form-control">

                                        <?php    } else if($result->offr_ltr_pic=='') {
										
										echo $gtres->offer_letter_attchmnt; ?>

                                                <input type="hidden" name="off_let_pic_u" value="<?php  echo $gtres->offer_letter_attchmnt;  ?>"class= "form-control">
											
										<?php } else{ ?>
                                            <input type="hidden" name="off_let_pic_u" value=""class= "form-control">
                                        <?php }  } ?>

                                               

                                    </div>

                                </div>
                            
                                <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="appnt_lett">Appointment Letter Issue Date</label>

                                        <div class='input-group date' id='datetimepicker3'>

											<input type="text" name="appnt_lett" id="appnt_lett" class="form-control" placeholder="YYYY-MM-DD"  value= "<?php if(isset($_GET['id'])){ echo $result->appointmnt_ltr_issue_dt; } ?>" autocomplete="off">

											<span class="input-group-addon">

												<span class="glyphicon glyphicon-calendar"></span>

											</span>

                                        </div>

                                    </div>

                                </div>


                                <div class="col-lg-3">              
                                    <div class="form-group">
                                        <label for="appnt_let_pic">Attachment</label>
                                        <input type="file" name="appnt_let_pic" id="appnt_let_pic" class="form-control"  value= "" autocomplete="off">
                                        <?php
                                        if(isset($_GET['id'])){
                                            if($result->appointmnt_ltr_pic!='')
                                            { ?>
                                                <?php echo $result->appointmnt_ltr_pic; ?> 
                                                <input type="hidden" name="appnt_let_pic_u" value="<?php echo $result->appointmnt_ltr_pic; ?> "class= "form-control">
                                            <?php    
                                            }
                                            else { ?>
                                                <input type="hidden" name="appnt_let_pic_u" value=""class= "form-control">

                                            <?php   
                                            } 
                                        } ?>
                                    </div>
                                </div>

                        </div>

                        <div class="col-lg-12">

                            <div class="col-lg-3">  
                                <div class="form-group">
                                    <label for="job_confrm">Date of  Job Confirmation </label>
                                    <div class='input-group date' id='datetimepicker4'>
                                        <input type="text" name="job_confrm" id="job_confrm" class="form-control" placeholder="YYYY-MM-DD"  value= "<?php if(isset($_GET['id'])){ echo $result->job_confrm_dt; } ?>" autocomplete="off">
                                        <span class="input-group-addon">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                                
                                <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="job_confirm_let_pic">Attachment</label>

                                        <input type="file" name="job_confirm_let_pic" id="job_confirm_let_pic" class="form-control"  value= "" autocomplete="off">

                                        <?php
                                        if(isset($_GET['id'])){

                                        if($result->job_confrm_pic!='')
                                        { ?>

                                            <?php echo $result->job_confrm_pic; ?> 

                                            <input type="hidden" name="job_confirm_let_pic_u" value="<?php echo $result->job_confrm_pic; ?> "class= "form-control">

                                        <?php    } else { ?>

                                            <input type="hidden" name="job_confirm_let_pic_u" value=""class= "form-control">

                                     <?php   } } ?>

                                    </div>

                                </div>

                                <div class="col-lg-3">              
									<div class="form-group">
										<label for="ctc">CTC</label>
										<input type="text" name="ctc" id="ctc" class="form-control" style="background-color:#d2d2d2" value="<?php if(isset($_GET['id']) && ($result->total_ctc != 0)){ echo $result->total_ctc; } else { echo $gtres->final_salary; } ?>" placeholder="CTC" required autocomplete="off" onkeypress="javascript: return isNumber(event);" readonly>
									</div>
								</div>
								
								<div class="col-lg-3">  
								    <div class="form-group">
										<label for="appointed_for">Appointed For</label>
										<select name="appointed_for" id="appointed_for"  class="form-control" style="background-color:#d2d2d2">
											<?php   
											if(isset($_GET['id']) && $result->appointed_for !== ''){
												echo '<option value="'. $result->appointed_for .'">'. $result->appointed_for .'</option> ';?>
												<option value="">--Select--</option>
												<option value="Office">Office</option>
												<option value="Site">Site</option>		
											<?php 
                                            }
                                            else {?>
												<?php echo '<option value="'. $gtres->appontd_fr .'">'. $gtres->appontd_fr .'</option> ';?> 
												<option value="">--Select--</option>
												<option value="Office">Office</option>
												<option value="Site">Site</option>
												<?php 
                                            } ?>
										</select>  
								    </div>

							    </div>
								
								<!--<div class="col-lg-3">  
									<div class="form-group">
										<label for="basic">BASIC</label>
										<input type="text" name="basic" id="basic" class="form-control" style="background-color:#d2d2d2" value="<?php if(isset($_GET['id']) && ($result->basic != '')){ echo $result->basic; } else {echo $gtres->basic;} ?>" required placeholder="Basic" autocomplete="off" onkeypress="javascript: return isNumber(event);">		
									</div>
								</div>-->
						</div>
						
						<div class="col-lg-12">
							<!--<div class="col-lg-3">  
								<div class="form-group">
								<label for="hra">HRA</label>
									<input type="text" name="hra" id="hra" class="form-control" style="background-color:#d2d2d2" value="<?php// if(isset($_GET['id']) && ($result->hra != '')){ echo $result->hra; } else { echo $gtres->hra; } ?>" placeholder="Hra=(basic/2)" readonly autocomplete="off" onkeypress="javascript: return isNumber(event);">
								</div>
							</div>
							<div class="col-lg-3">  
								<div class="form-group">
									<label for="ca">CA</label>
									<input type="text" name="ca" id="ca" class="form-control" style="background-color:#d2d2d2" value="<?php// if(isset($_GET['id']) && ($result->ca != '')){ echo $result->ca; } else { echo $gtres->ca; } ?>" placeholder="Ca" autocomplete="off" onkeypress="javascript: return isNumber(event);">
								</div>
							</div>
							<div class="col-lg-3">  
								<div class="form-group">
								<label for="ma">MA</label>
								<input type="text" name="ma" id="ma" class="form-control" style="background-color:#d2d2d2" value="<?php //if(isset($_GET['id']) && ($result->ma != '')){ echo $result->ma; } else { echo $gtres->ma; } ?>" placeholder="Ma" autocomplete="off" onkeypress="javascript: return isNumber(event);">
								</div>
							</div>
							
							<div class="col-lg-3">
								<div class="form-group">
									<label for="gross">Gross Salary</label>
									<input type="text" name="gross" id="gross" class="form-control" placeholder="Gross Pay" value="<?php //if(isset($_GET['id']) && ($result->gross != '')){ echo $result->gross; } else { echo $gtres->gross; } ?>" required readonly style="background-color: darkgrey;color:black;"> 
								</div>
							</div>-->
							
						    <!--<div class="col-lg-3">  
								<div class="form-group">
    color: black;

                                    <label for="grade">Grade</label>
                                     
                                    <select name="grade" id="grade"  class="form-control" style="background-color:#d2d2d2">

                                            <?php   

                                            //if(isset($_GET['id']) && $result->grade !== '0'){



                                               //echo '<option value="'. $result->grade .'">'. $result->grade_name .'</option> ';?>
                                               <option value="">--Select--</option>

                                            <?php

                                                /*$grdqry = "SELECT * FROM hr_mstr_grade WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->grade_name .'</option> ';

                                                } ?>
                                     
                                            <?php } else {*/?>
											 
									
											<?php //echo '<option value="'. $gtres->grade .'">'. $gtres->grade_name .'</option> ';?>
                                               
                                            <option value="">--Select--</option>

                                            <?php

                                                /*$grdqry = "SELECT * FROM hr_mstr_grade WHERE status='1' ";

                                                $qry_exe2 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt2 = mysqli_fetch_object($qry_exe2))

                                                {

                                                    echo '<option value="'. $qry_rslt2->id .'">'. $qry_rslt2->grade_name .'</option> ';

                                                }

                                            } */?>
									</select>  
                                </div>

                            </div>-->
							
						</div>
						<div class="col-lg-12">
							
							
							<div class="col-lg-3">  
								<div class="form-group">

                                    <label for="consolidted_or_nt">Consolidated or Not</label>
                                     
                                    <select name="consolidated" id="consolidated"  class="form-control" style="background-color:#d2d2d2" required>

                                            <?php   

                                            if(isset($_GET['id']) && $result->consolidated_or_not !== ''){

											   echo '<option value="'. $result->consolidated_or_not .'">'. $result->consolidated_or_not .'</option> ';?>
                                               <option value="">--Select--</option>
												<option value="Yes">Yes</option>
												<option value="No">No</option>
												
                                            <?php } else {?>
											 
									
											<?php echo '<option value="'. $gtres->consolidated_or_nt .'">'. $gtres->consolidated_or_nt .'</option> ';?>
                                               
                                            <option value="">--Select--</option>
											<option value="Yes">Yes</option>
												<option value="No">No</option>
                                            <?php } ?>
									</select>  
                                </div>

                            </div>	
							<div class="col-lg-3">  
								<div class="form-group">

                                    <label for="frm_organisation">From Organisation</label>
                                     
                                    <select name="org" id="org"  class="form-control" style="background-color:#d2d2d2">

                                            <?php   

                                            if(isset($_GET['id']) && $result->org_nm !== '0'){

                                               echo '<option value="'. $result->org_nm .'">'. $result->organisation .'</option> ';?>
                                               <option value="">--Select--</option>

                                            <?php

                                                $grdqry = "SELECT * FROM prj_organisation WHERE status='1' ";

                                                $qry_exe3 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt3 = mysqli_fetch_object($qry_exe3))
                                                {
                                                    echo '<option value="'. $qry_rslt3->id .'">'. $qry_rslt3->organisation .'</option> ';

                                                } ?>
                                     
                                            <?php } else {?>
											 
									
											<?php echo '<option value="'. $gtres->organisation_id .'">'. $gtres->organisation .'</option> ';?>
                                               
                                            <option value="">--Select--</option>

                                            <?php

                                                $grdqry = "SELECT * FROM prj_organisation WHERE status='1' ";

                                                $qry_exe3 = mysqli_query($con,$grdqry);

                                                while ($qry_rslt3 = mysqli_fetch_object($qry_exe3))
                                                {
                                                    echo '<option value="'. $qry_rslt3->id .'">'. $qry_rslt3->organisation .'</option> ';

                                                }

                                            } ?>
									</select>  
                                </div>

                            </div>
						</div>
						<div class="col-lg-12" style="margin: 15px;"> </div>
						<p><center><b><u>SALARY COMPONENTS</u></b></center></p>
						<center>
							<table class="salcomptbl">
							    <tr>
									<td class="salcomp"></td>
									<td class="salcomp" style="padding-left: 53px;">MONTHLY</td>
									<td class="salcomp" style="padding-left: 53px;">YEARLY</td>
								</tr>
								<tr>
									<td class="salcomp">
									   <b>BASIC</b>
									</td>
									<td class="salcomp">
									   <input type="text" name="basic" id="basic" class="form-control" placeholder="Enter" required onkeypress="javascript: return isNumber(event);" onkeyup="checkData();" value="<?php if(isset($_GET['id']) && ($result->basic != '')){ echo $result->basic; } else {echo $gtres->basic;} ?>" readonly>
									</td>
									<td class="salcomp">
									   <input type="text" name="basicyrly" id="basicyrly" class="form-control" value="<?php if(isset($_GET['id']) && ($result->basic_yrly != '')){ echo $result->basic_yrly; } else {echo $gtres->basic_yrly;} ?>" readonly>
									</td>
								</tr>
								<tr>
									<td class="salcomp">
									   <b>HRA</b>
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" placeholder="Enter" name="hra" id="hra" class="form-control" value="<?php if(isset($_GET['id']) && ($result->hra != '')){ echo $result->hra; } else {echo $gtres->hra;} ?>" readonly required> 
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="hrayrly" id="hrayrly" class="form-control" value="<?php if(isset($_GET['id']) && ($result->hra_yrly != '')){ echo $result->hra_yrly; } else {echo $gtres->hra_yrly;} ?>"readonly>
									</td>
								</tr>
								<tr>
									<td class="salcomp">
									   <b>CA</b>
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="ca" placeholder="Enter" id="ca" class="form-control" value="<?php if(isset($_GET['id']) && ($result->ca != '')){ echo $result->ca; } else {echo $gtres->ca;} ?>" readonly required onkeypress="javascript: return isNumber(event);"> 
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="cayrly" id="cayrly" class="form-control" value="<?php if(isset($_GET['id']) && ($result->ca_yrly != '')){ echo $result->ca_yrly; } else {echo $gtres->ca_yrly;} ?>" readonly>
									</td>
								</tr>
								<tr>
									<td class="salcomp"><b>MA</b></td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="ma" placeholder="Enter" id="ma" class="form-control" value="<?php if(isset($_GET['id']) && ($result->ma != '')){ echo $result->ma; } else {echo $gtres->ma;} ?>" required readonly onkeypress="javascript: return isNumber(event);"> 
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="mayrly" id="mayrly" class="form-control" value="<?php if(isset($_GET['id']) && ($result->ma_yrly != '')){ echo $result->ma_yrly; } else {echo $gtres->ma_yrly;} ?>" readonly>
									</td>
								</tr>
								<tr>
									<td class="salcomp">
									   <b>INCENTIVE</b>
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="incentv" id="incentv" class="form-control" value="<?php if(isset($_GET['id']) && ($result->incentv_mnthly != '')){ echo $result->incentv_mnthly; } else {echo $gtres->incentv_mnthly;} ?>" readonly> 
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="incentvyrly" id="incentvyrly" class="form-control" value="<?php if(isset($_GET['id']) && ($result->incentv_yrly != '')){ echo $result->incentv_yrly; } else {echo $gtres->incentv_yrly;} ?>" readonly>
									</td>
								</tr>
								<tr>
									<td class="salcomp">
									   <b>SPECIAL ALLOWANCES</b>
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="spal" id="spal" class="form-control"  value="<?php if(isset($_GET['id']) && ($result->spclalownc_mnthly != '')){ echo $result->spclalownc_mnthly; } else {echo $gtres->spclalownc_mnthly;}?>" readonly> 
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="spalyrly" id="spalyrly" class="form-control" value="<?php if(isset($_GET['id']) && ($result->spclalownc_yrly != '')){ echo $result->spclalownc_yrly; } else {echo $gtres->spclalownc_yrly;}?>" readonly>
									</td>
								</tr>
								<tr>
									<td class="salcomp">
									   <b>GROSS SALARY</b>
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="gross" id="gross" class="form-control" value="<?php if(isset($_GET['id']) && ($result->gross != '')){ echo $result->gross; } else {echo $gtres->gross;}?>" readonly> 
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="grossyrly" id="grossyrly" class="form-control" value="<?php if(isset($_GET['id']) && ($result->gross_yrly != '')){ echo $result->gross_yrly; } else {echo $gtres->gross_yrly;}?>" readonly>
									</td>
								</tr>
								<tr><td colspan="3" style="padding-top:5px;"><center><b style="color:red;"><u>DEDUCTIONS</u></b></center></td></tr><br>	
								<tr>
									<td class="salcomp">
									   <b>PF(EMPLOYEES CONTRIBUTION)</b>
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="pfemp" id="pfemp" class="form-control" value="<?php if(isset($_GET['id']) && ($result->pf_employee_mnthly != '')){ echo $result->pf_employee_mnthly; } else {echo $gtres->pf_employee_mnthly;}?>" readonly> 
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="pfempyrly" id="pfempyrly" class="form-control" value="<?php if(isset($_GET['id']) && ($result->	pf_employee_yrly != '')){ echo $result->pf_employee_yrly; } else {echo $gtres->	pf_employee_yrly;}?>" readonly>
									</td>
									<td><input type="text" name="pfempyrly1" id="pfempyrly1" class="form-control" value="<?php if(isset($_GET['id']) && ($result->	pf_employee_per != '')){ echo $result->pf_employee_per; } else {echo $gtres->	pf_employee_per;}?>" readonly></td>
								</tr>
								<tr>
									<td class="salcomp">
									   <b>PF(EMPLOYER CONTRIBUTION)</b>
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="pfemplor" id="pfemplor" class="form-control" value="<?php if(isset($_GET['id']) && ($result->	pf_employer_mnthly != '')){ echo $result->pf_employer_mnthly; } else {echo $gtres->pf_employer_mnthly;}?>" readonly> 
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="pfemploryrly" id="pfemploryrly" class="form-control" value="<?php if(isset($_GET['id']) && ($result->	pf_employer_yrly != '')){ echo $result->pf_employer_yrly; } else {echo $gtres->pf_employer_yrly;}?>" readonly>
									</td>
									<td><input type="text" name="pfemploryrly1" id="pfemploryrly1" class="form-control" value="<?php if(isset($_GET['id']) && ($result->	pf_employer_per != '')){ echo $result->pf_employer_per; } else {echo $gtres->pf_employer_per;}?>" readonly></td>
								</tr>
								<tr>
									<td class="salcomp">
									   <b>ESI(EMPLOYEES CONTRIBUTION)</b>
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="esiemp" id="esiemp" class="form-control" value="<?php if(isset($_GET['id']) && ($result->esi_employee_mnthly != '')){ echo $result->esi_employee_mnthly; } else {echo $gtres->esi_employee_mnthly;}?>" readonly> 
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="esiempyrly" id="esiempyrly" class="form-control" value="<?php if(isset($_GET['id']) && ($result->	esi_employee_yrly != '')){ echo $result->esi_employee_yrly; } else {echo $gtres->esi_employee_yrly;}?>" readonly>
									</td>
									<td><input type="text" name="esiempyrly1" id="esiempyrly1" class="form-control" value="<?php if(isset($_GET['id']) && ($result->	esi_employee_per != '')){ echo $result->esi_employee_per; } else {echo $gtres->esi_employee_per;}?>" readonly></td>
								</tr>
								<tr>
									<td class="salcomp">
									   <b>ESI(EMPLOYER CONTRIBUTION)</b>
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="esiemplor" id="esiemplor" class="form-control" value="<?php if(isset($_GET['id']) && ($result->esi_employer_mnthly != '')){ echo $result->esi_employer_mnthly; } else {echo $gtres->esi_employer_mnthly;}?>" readonly> 
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="esiemploryrly" id="esiemploryrly" class="form-control" value="<?php if(isset($_GET['id']) && ($result->esi_employer_yrly != '')){ echo $result->esi_employer_yrly; } else {echo $gtres->esi_employer_yrly;}?>" readonly>
									</td>
									<td><input type="text" name="esiemploryrly1" id="esiemploryrly1" class="form-control" value="<?php if(isset($_GET['id']) && ($result->esi_employer_per != '')){ echo $result->esi_employer_per; } else {echo $gtres->esi_employer_per;}?>" readonly></td>
								</tr>
								<tr>
									<td class="salcomp">
									<b>PROFESSIONAL TAX</b></td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="ptax" id="ptax" class="form-control" value="<?php if(isset($_GET['id']) && ($result->proftax_mnthly != '')){ echo $result->proftax_mnthly; } else {echo $gtres->proftax_mnthly;}?>" readonly> 
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="ptaxyrly" id="ptaxyrly" class="form-control" value="<?php if(isset($_GET['id']) && ($result->proftax_yrly != '')){ echo $result->proftax_yrly; } else {echo $gtres->proftax_yrly;}?>" readonly>
									</td>
								</tr>
								<tr>
									<td class="salcomp">
									   <b>TOTAL DEDUCTIONS</b></td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="ttldeductn" id="ttldeductn" class="form-control" value="<?php if(isset($_GET['id']) && ($result->ttldeduct_mnthly != '')){ echo $result->ttldeduct_mnthly; } else {echo $gtres->ttldeduct_mnthly;}?>" readonly> 
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="ttldeductnyrly" id="ttldeductnyrly" class="form-control" value="<?php if(isset($_GET['id']) && ($result->ttldeduct_yrly != '')){ echo $result->ttldeduct_yrly; } else {echo $gtres->ttldeduct_yrly;}?>" readonly>
									</td>
								</tr>
								<tr>
									<td class="salcomp">
									   <b>NET SALARY PAYABLE</b>
                                    </td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="ntsal" id="ntsal" class="form-control" value="<?php if(isset($_GET['id']) && ($result->ntsal_mnthly != '')){ echo $result->ntsal_mnthly; } else {echo $gtres->ntsal_mnthly;}?>" readonly> 
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="ntsalyrly" id="ntsalyrly" class="form-control" value="<?php if(isset($_GET['id']) && ($result->ntsal_yrly != '')){ echo $result->ntsal_yrly; } else {echo $gtres->ntsal_yrly;}?>" readonly>
									</td>
								</tr>
								<tr>
									<td class="salcomp">
									   <b>CTC</b>
                                    </td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="txtctc" id="txtctc" class="form-control" value="<?php if(isset($_GET['id']) && ($result->ctc_mnthly != '')){ echo $result->ctc_mnthly; } else {echo $gtres->ctc_mnthly;}?>" readonly> 
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="ctcyrly" id="ctcyrly" class="form-control" value="<?php if(isset($_GET['id']) && ($result->ctc_yrly != '')){ echo $result->ctc_yrly; } else {echo $gtres->ctc_yrly;}?>" readonly>
									</td>
								</tr>
								<tr>
									<td class="salcomp">
									   <b>INTERIM ANNUAL BONUS</b>
                                    </td>
									<td class="salcomp" style="padding-top:5px;">
									   <!--<input type="text" name="intrm" id="intrm<?php //echo $fetch->id;?>" class="form-control" readonly>--> 
									</td>
									<td class="salcomp" style="padding-top:5px;">
									   <input type="text" name="intrmyrly" id="intrmyrly" class="form-control" value="<?php if(isset($_GET['id']) && ($result->interimbonus != '')){ echo $result->interimbonus; } else {echo $gtres->interimbonus;}?>" readonly>
									</td>
								</tr>
								<tr>
									<td class="salcomp">
									<b>LTA</b></td>
									<td class="salcomp" style="padding-top:5px;">
									<!--<input type="text" name="lta" id="lta<?php echo $fetch->id;?>" class="form-control" readonly>--> 
									</td>
									<td class="salcomp" style="padding-top:5px;">
									<input type="text" name="ltayrly" id="ltayrly" class="form-control" value="<?php if(isset($_GET['id']) && ($result->lta != '')){ echo $result->lta; } else {echo $gtres->lta;}?>" readonly>
									</td>
								</tr>
								<tr>
									<td class="salcomp">
									<b>RETENTION BONUS</b></td>
									<td class="salcomp" style="padding-top:5px;">
									<!--<input type="text" name="retention" id="retention<?php //echo $fetch->id;?>" class="form-control" readonly>--> 
									</td>
									<td class="salcomp" style="padding-top:5px;">
									<input type="text" name="retentionyrly" id="retentionyrly" class="form-control" value="<?php if(isset($_GET['id']) && ($result->retentionbonous != '')){ echo $result->retentionbonous; } else {echo $gtres->retentionbonous;}?>" readonly>
									</td>
								</tr>
								<tr>
									<td class="salcomp">
									<b>GRATUITY</b></td>
									<td class="salcomp" style="padding-top:5px;">
									<!--<input type="text" name="gratuity" id="gratuity<?php //echo $fetch->id;?>" class="form-control" readonly>--> 
									</td>
									<td class="salcomp" style="padding-top:5px;">
									<input type="text" name="gratuityyrly" id="gratuityyrly" class="form-control" value="<?php if(isset($_GET['id']) && ($result->gratuity != '')){ echo $result->gratuity; } else {echo $gtres->gratuity;}?>" readonly>
									</td>
								</tr>
								<tr>
									<td class="salcomp">
									<b>TOTAL ANNUAL CTC</b></td>
									<td class="salcomp" style="padding-top:5px;">
									<input type="text" name="ttlanulctc" id="ttlanulctc" class="form-control" value="<?php if(isset($_GET['id']) && ($result->ttlanualctcmnthly != '')){ echo $result->ttlanualctcmnthly; } else {echo $gtres->ttlanualctcmnthly;}?>" readonly>
									</td>
									<td class="salcomp" style="padding-top:5px;"><b>
									<input type="text" name="ttlanulctc1" id="ttlanulctc1" class="form-control" value="<?php if(isset($_GET['id']) && ($result->ttlanualctcyrly != '')){ echo $result->ttlanualctcyrly; } else {echo $gtres->ttlanualctcyrly;}?>" readonly></b>
									</td>
								</tr>
								

							</table>
						</center>

</fieldset>




<fieldset><legend><h5><b>Statutory Part:</b></h5></legend>
                            
                        <div class="col-lg-12"> 
                            
                                <div class="col-lg-3">              

                                    <div class="form-group">

                                            <label for="itax_pan">Income Tax Number ( PAN)</label>

                                     <input type="text" name="itax_pan" id="itax_pan" class="form-control"  value= "<?php if(isset($_GET['id'])){ echo $result->statutory_pan_no ; } ?>" placeholder="Income Tax Number ( PAN)"autocomplete="off">

                                    </div>

                                </div>
                                
                                <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="pan_attachment">Attachment</label>

                                        <input type="file" name="st_pan_attachment" id="st_pan_attachment" class="form-control"  value= "" autocomplete="off">

                                        <?php
                                        if(isset($_GET['id'])){

                                        if($result->statutory_pan_attachment!='')
                                        { ?>
                                            <?php echo $result->statutory_pan_attachment; ?> 
                                                
                                            <input type="hidden" name="st_pan_attachment_u" value="<?php echo $result->statutory_pan_attachment; ?> "class= "form-control">

                                        <?php    } else { ?>
                                            
                                        <input type="hidden" name="st_pan_attachment_u" value=""class= "form-control">
                                        
                                        <?php } }?>

                                    </div>

                                </div>
                            
                                <div class="col-lg-3">              
                                    <div class="form-group">
                                        <label for="uan_no">Universal Account Number (UAN) </label>

                                        <input type="text" name="st_uan_no" id="st_uan_no" class="form-control"  value= "<?php if(isset($_GET['id'])){ echo $result->statutory_uan_no ; } ?>" placeholder="Universal Account Number (UAN)"autocomplete="off">
        
                                    </div>

                                </div>



                                <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="uan_attachment">Attachment</label>

                                        <input type="file" name="st_uan_attachment" id="st_uan_attachment" class="form-control"  value= "" autocomplete="off">

                                        <?php

                                        if(isset($_GET['id'])){



                                        if($result->statutory_uan_attachmnet!='')

                                                { 

                                                ?>

                                                <?php echo $result->statutory_uan_attachmnet; ?> 

                                              
                                                <input type="hidden" name="st_uan_attachment_u" value="<?php echo $result->statutory_uan_attachmnet; ?> "class= "form-control">

                                        <?php    } else { ?>

                                            <input type="hidden" name="st_uan_attachment_u" value=""class= "form-control">

                                     <?php   } } ?>

                                               

                                    </div>

                                </div>

                        </div>
                        
                        <div class="col-lg-12"> 
                            
                                <div class="col-lg-3">              

                                    <div class="form-group">

                                            <label for="esi_no">ESI No.</label>

                                     <input type="text" name="st_esi_no" id="st_esi_no" class="form-control"  value= "<?php if(isset($_GET['id'])){ echo $result->statutory_esi_no ; } ?>" placeholder="ESI No"autocomplete="off">

                                    </div>

                                </div>
                                
                                <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="esi_attachment">Attachment</label>

                                        

                                        <input type="file" name="st_esi_attachment" id="st_esi_attachment" class="form-control"  value= "" autocomplete="off">

                                         <?php

                                        if(isset($_GET['id'])){



                                        if($result->statutory_esi_attachment!='')

                                                { 

                                                ?>

                                                 <?php echo $result->statutory_esi_attachment; ?>  

                                                <input type="hidden" name="st_esi_attachment_u" value="<?php echo $result->statutory_esi_attachment; ?> "class= "form-control">

                                        <?php } else { ?>
                                            <input type="hidden" name="st_esi_attachment_u" value=""class= "form-control">
                                        <?php } }?>

                                               

                                    </div>

                                </div>
                            
                                <div class="col-lg-6">              

                                    <div class="form-group">

                                        <label for="pf_no">PF No.</label>

                                     <input type="text" name="st_pf_no" id="st_pf_no" class="form-control"  value= "<?php if(isset($_GET['id'])){ echo $result->statutory_pf_no ; } ?>" placeholder="Provident Fund No(PF)" autocomplete="off">
                                    </div>

                                </div>

                        </div>
                        
                        
                    <div class="col-lg-12" style="margin: 15px;" > </div>
</fieldset>

<fieldset><legend><h5><b>Additional Information:</b></h5></legend>

                                <div class="col-lg-12"> 
                                
                                    <div class="col-lg-3"> 
                                    
                                        <div class="form-group">

                                            <label for="resignation_dt">Resignation Date</label>
                                            <div class='input-group date' id='datetimepicker11'>

                                            <input type="text" name="resignation_dt" id="resignation_dt" class="form-control" placeholder="YYYY-MM-DD"  value= "<?php if(isset($_GET['id'])){ echo $result->addnl_resignation_dt; } ?>" autocomplete="off">

                                                <span class="input-group-addon">

                                                    <span class="glyphicon glyphicon-calendar"></span>

                                                </span>

                                            </div>  
                                         
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-3"> 
                                        <div class="form-group">
                                            <label for="lst_wrking_day">Last Working Day</label>
                                            <div class='input-group date' id='datetimepicker12'>
                                                <input type="text" name="lst_wrking_dt" id="lst_wrking_dt" class="form-control" placeholder="YYYY-MM-DD"  value= "<?php if(isset($_GET['id'])){ echo $result->addnl_lst_wrking_dt; } ?>" autocomplete="off">
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>  
                                        </div>
                                    </div>  
                                    
                                    <div class="col-lg-3">
                                    
                                        <div class="form-group">
                                            <label for="supporting_doc">Supporting Document</label>
                                            <input type="file" name="add_supporting_doc" id="add_supporting_doc" class="form-control"  value= "" autocomplete="off">

                                            <?php
                                            if(isset($_GET['id'])){
                                                if($result->addnl_support_doc!='')
                                                { ?>
                                                    <?php echo $result->addnl_support_doc; ?>
                                                    <input type="hidden" name="add_supporting_doc_u" value="<?php echo $result->addnl_support_doc; ?> "class= "form-control">
                                                <?php 
                                                }
                                                else { ?>
                                                    <input type="hidden" name="add_supporting_doc_u" value=""class= "form-control">
                                                <?php } 
                                            } ?>
                                        </div>
                                        
                                    </div>
                                    
                                    <div class="col-lg-3"> 
                                        <div class="form-group">
                                            <label for="noc_attachment">NOC Attachment</label>
                                            <input type="file" name="noc_attachment" id="noc_attachment" class="form-control"  value= "" autocomplete="off">
                                            <?php
                                            if(isset($_GET['id'])){
                                                if($result->addnl_noc_doc!='')
                                                { ?>
                                                    <?php echo $result->addnl_noc_doc; ?> 
                                                    <input type="hidden" name="noc_attachment_u" value="<?php echo $result->addnl_noc_doc; ?> "class= "form-control">
                                                <?php  
                                                } 
                                                else { ?> 
                                                    <input type="hidden" name="noc_attachment_u" value=""class= "form-control">
                                                <?php 
                                                } 
                                            }?>
                                        </div>
                                    </div>  
                                </div>
</fieldset>
	<?php } } ?>
<!-- fields to show at the time of edit -->


                        <div class="col-lg-12">



                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upempsvr"; } else { echo "cempsvr" ;} ?>" id="cempsvr"

                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">

                        </div>

                    



                </form>

                    

                            

                 <!-- //Body Ends Here -->      

                </div>

                <!-- /.row -->

            </div>

            <!-- /#page-wrapper -->
		<?php if(isset($_GET['id1']) || isset($_GET['id'])) { ?>
        <?php require_once('../footer.php'); ?>
		<?php } ?>
        </div>

        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->


        <script src="../js/metisMenu.min.js"></script>



        <!-- Custom Theme JavaScript -->

        <script src="../js/startmin.js"></script>



    </body>

</html>

