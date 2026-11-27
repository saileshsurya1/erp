<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
  $history="-1"; // Variable set for History back to just 1 recent page.
?>
<!-- 
::Page Nomenclature::

# Module Name: Tender Module <Tender JV Client>
# Page Name: editjv_client.php <self page name>
# About Page: This page use For through JV Tender we can Update jv clients data..
        
# Creation By: Reemarani Prusty <who created the page>
# Creation Date: 2021-08-17 <page creation date>

# Linked Page(s): vwjvclnt_agrmt.php,vwjv_agrement.php <pages name that link with this page>
# Database Tables: tend_jv_client_basic_info, tend_jv_client_company_dtls, tend_jv_client_manpower_dtls.
#append tables:tend_jv_mnpr_apnd,tend_jv_client_basic_othadres,tend_jv_client_cmp_ligttnhist,tend_jv_client_company_otherinf,tend_jv_client_credential_apndetails,tend_jv_client_fbalancesht,tend_jv_client_fincometaskr,tend_jv_client_fcredit_limit,tend_jv_client_fin_cashclimit,tend_jv_client_sovency_certificate_limit,tend_jv_client_turnover_summary_sheet,tend_jv_client_net_worth,tend_jv_client_fworking_capital.
#Link Master tables: tend_state,tend_district.
 <tables name that link with this page>
-->
<?php 
//Submit of Basic Information
if(isset($_POST['userbasic'])){
   $cmp_name = mysqli_real_escape_string($con, $_POST['cmp_name']);
   $b_address = mysqli_real_escape_string($con, $_POST['b_address']);
   $line_one= mysqli_real_escape_string($con, $_POST['line_one']);
   $line_two= mysqli_real_escape_string($con, $_POST['line_two']);
   $line_three= mysqli_real_escape_string($con, $_POST['line_three']);
   $b_pin = mysqli_real_escape_string($con, $_POST['b_pin']);
   $b_state = mysqli_real_escape_string($con, $_POST['b_state']);
   $b_dist = mysqli_real_escape_string($con, $_POST['b_dist']);
   $b_cntperson = mysqli_real_escape_string($con, $_POST['b_cntperson']);
   $b_designa = mysqli_real_escape_string($con, $_POST['b_designa']);
   $b_cntno = mysqli_real_escape_string($con, $_POST['b_cntno']);
   $b_altcnt = mysqli_real_escape_string($con, $_POST['b_altcnt']);
   $b_email = mysqli_real_escape_string($con, $_POST['b_email']);
   $b_business = mysqli_real_escape_string($con, $_POST['b_business']);
   $created_by =  $_SESSION['ERP_SESS_ID'];
   $created_on = date('Y-m-d H:i:s'); 

  // Basic Information Table Insertion
    $insquery = "INSERT INTO `tend_jv_client_basic_info` (`cmp_name`, `b_address`, `line_one`, `line_two`, `line_three`, `b_pin`, `b_state`, `b_dist`, `b_cntperson`, `b_designa`, `b_cntno`, `b_altcnt`, `b_email`, `b_business`, `created_by`, `created_on`, `check_status`, `status`) VALUES ('$cmp_name','$b_address','$line_one','$line_two','$line_three','$b_pin','$b_state','$b_dist','$b_cntperson','$b_designa','$b_cntno','$b_altcnt','$b_email','$b_business','$created_by','$created_on','0','1')";
  
$sql= mysqli_query($con, $insquery);
if($sql){
   //Append of Basic Information
    $sbidqr = mysqli_query($con, "SELECT `id` FROM `tend_jv_client_basic_info` WHERE `cmp_name`='$cmp_name' AND `status`='1'");
      $getbid = mysqli_fetch_object($sbidqr);
      $basicm_id = $getbid->id;
      
       if($_POST['othr_address'][0]!="") {
       $cnt = count($_POST['othr_address']);
    
        for($i = 0; $i < $cnt; $i++) {
    
         $othr_address = mysqli_real_escape_string($con, $_POST['othr_address'][$i]);

          $insqry = mysqli_query($con, "INSERT INTO `tend_jv_client_basic_othadres`(`basicmn_id`, `othr_address`, `basica_by`, `createda_on`, `status`) VALUES ('$basicm_id','$othr_address','$created_by','$created_on','1')");
         
      
    }
   }
     

   $msg = "Basic Information Added Successfully";
    //header("Location: mngjvclient.php?msg=$msg");
} else{
  $msg = "Basic Information can't be added or Similar data already exist";
   //header("Location: mngjvclient.php?msg=$msg");
}
  echo"<script>";
    echo"document.location='mngjvclient.php?msg=".$msg."'";
    echo"</script>";
}
//End of Submit Basic Information
?>
<?php 
if(isset($_POST['usercmpdt'])){ //Submit of company Details
   $bid=$_GET['basic_id'];

  $sid= $_GET['srch_id'];
   $cin_cd = mysqli_real_escape_string($con, $_POST['cin_cd']);
   $cmpnm_cd = mysqli_real_escape_string($con, $_POST['cmpnm_cd']);
   $cmpst_cd= mysqli_real_escape_string($con, $_POST['cmpst_cd']);
   $roc_cd= mysqli_real_escape_string($con, $_POST['roc_cd']);
   $rgstno_cd= mysqli_real_escape_string($con, $_POST['rgstno_cd']);
   $cmpnyct_cd = mysqli_real_escape_string($con, $_POST['cmpnyct_cd']);
   $cmp_subct_cd = mysqli_real_escape_string($con, $_POST['cmp_subct_cd']);
   $cls_cmp_cd = mysqli_real_escape_string($con, $_POST['cls_cmp_cd']);

   if($cls_cmp_cd == "Private"){ //if private is selected

   $prv_rgfcd = mysqli_real_escape_string($con, $_POST['prv_rgfcd']);

 if(isset($_FILES['prv_rupcd']['name'])!= '' && !empty($_FILES['prv_pdup']['name'])){
    $ful = pathinfo($_FILES['prv_rupcd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $ulext = pathinfo($_FILES['prv_rupcd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $prv_rupcd = $ful.'-'.time().'.'.$ulext;
    move_uploaded_file($_FILES["prv_rupcd"]["tmp_name"], 'uploads/jvclient/companyd/'.$prv_rupcd);
}
else{
   $prv_rupcd="";
}

   $prv_pdcd = mysqli_real_escape_string($con, $_POST['prv_pdcd']);
  
if(isset($_FILES['prv_pdup']['name'])!= '' && !empty($_FILES['prv_pdup']['name'])){
    $fua = pathinfo($_FILES['prv_pdup']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $uaext = pathinfo($_FILES['prv_pdup']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $prv_pdup = $fua.'-'.time().'.'.$uaext;
    move_uploaded_file($_FILES["prv_pdup"]["tmp_name"], 'uploads/jvclient/companyd/'.$prv_pdup);
}
else{
  $prv_pdup="";
}
    $pro_rfirm="";
    $pro_rupldcd="";
    $pro_pded="";
    $pro_pupld="";
    $ptr_rof="";
    $ptr_rupld="";
    $ptr_pded="";
    $ptr_pupd="";
    $pl_rfirm="";
    $pl_ruplcd="";
    $pl_plded="";
    $pl_plupld="";
    $pl_aoat="";
    $upl_apvtl="";
    $lm_rfirm="";
    $lm_ruplcd="";
    $lm_lded="";
    $lm_ldupld="";
    $lm_aoa="";
    $updl_alm="";
   }
   else if($cls_cmp_cd == "Proprietorship"){ //if Proprietorship is selected
    $pro_rfirm = mysqli_real_escape_string($con, $_POST['pro_rfirm']);
   if($_FILES['pro_rupldcd']['name']!= '' && !empty($_FILES['pro_rupldcd']['name'])){

    $fpupag = pathinfo($_FILES['pro_rupldcd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $uprpagext = pathinfo($_FILES['pro_rupldcd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $pro_rupldcd = $fpupag.'-'.time().'.'.$uprpagext;
    move_uploaded_file($_FILES["pro_rupldcd"]["tmp_name"], 'uploads/jvclient/companyd/'.$pro_rupldcd);
   }
    else{
    $pro_rupldcd="";
    }

   $pro_pded = mysqli_real_escape_string($con, $_POST['pro_pded']);
    if($_FILES['pro_pupld']['name']!= '' && !empty($_FILES['pro_pupld']['name'])){

    $spupag = pathinfo($_FILES['pro_pupld']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $uprdpagext = pathinfo($_FILES['pro_pupld']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $pro_pupld = $spupag.'-'.time().'.'.$uprdpagext;
    move_uploaded_file($_FILES["pro_pupld"]["tmp_name"], 'uploads/jvclient/companyd/'.$pro_pupld);
   }
    else{
    $pro_pupld="";
    }
    $prv_rgfcd="";
    $prv_rupcd="";
    $prv_pdcd="";
    $prv_pdup="";
    $ptr_rof="";
    $ptr_rupld="";
    $ptr_pded="";
    $ptr_pupd="";
    $pl_rfirm="";
    $pl_ruplcd="";
    $pl_plded="";
    $pl_plupld="";
    $pl_aoat="";
    $upl_apvtl="";
    $lm_rfirm="";
    $lm_ruplcd="";
    $lm_lded="";
    $lm_ldupld="";
    $lm_aoa="";
    $updl_alm="";
   } else if($cls_cmp_cd == "Partnership"){ //if Partnership is selected
  
   $ptr_rof = mysqli_real_escape_string($con, $_POST['ptr_rof']);

   if($_FILES['ptr_rupld']['name']!= '' && !empty($_FILES['ptr_rupld']['name'])){

    $fptupag = pathinfo($_FILES['ptr_rupld']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $uptragext = pathinfo($_FILES['ptr_rupld']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $ptr_rupld = $fptupag.'-'.time().'.'.$uptragext;
    move_uploaded_file($_FILES["ptr_rupld"]["tmp_name"], 'uploads/jvclient/companyd/'.$ptr_rupld);
   }
    else{
    $ptr_rupld="";
    }

   $ptr_pded = mysqli_real_escape_string($con, $_POST['ptr_pded']);
    if($_FILES['ptr_pupd']['name']!= '' && !empty($_FILES['ptr_pupd']['name'])){

    $sptupag = pathinfo($_FILES['ptr_pupd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $uptdagext = pathinfo($_FILES['ptr_pupd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $ptr_pupd = $sptupag.'-'.time().'.'.$uptdagext;
    move_uploaded_file($_FILES["ptr_pupd"]["tmp_name"], 'uploads/jvclient/companyd/'.$ptr_pupd);
   }
    else{
    $ptr_pupd="";
    }
    $prv_rgfcd="";
    $prv_rupcd="";
    $prv_pdcd="";
    $prv_pdup="";
    $pro_rfirm="";
    $pro_rupldcd="";
    $pro_pded="";
    $pro_pupld="";
    $pl_rfirm="";
    $pl_ruplcd="";
    $pl_plded="";
    $pl_plupld="";
    $pl_aoat="";
    $upl_apvtl="";
    $lm_rfirm="";
    $lm_ruplcd="";
    $lm_lded="";
    $lm_ldupld="";
    $lm_aoa="";
    $updl_alm="";
   } else if($cls_cmp_cd == "Private Limited"){ //if Private Limited is selected
     $pl_rfirm = mysqli_real_escape_string($con, $_POST['pl_rfirm']);

   if($_FILES['pl_ruplcd']['name']!= '' && !empty($_FILES['pl_ruplcd']['name'])){

    $fplupag = pathinfo($_FILES['pl_ruplcd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $uplagext = pathinfo($_FILES['pl_ruplcd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $pl_ruplcd = $fplupag.'-'.time().'.'.$uplagext;
    move_uploaded_file($_FILES["pl_ruplcd"]["tmp_name"], 'uploads/jvclient/companyd/'.$pl_ruplcd);
   }
    else{
    $pl_ruplcd="";
    }

   $pl_plded = mysqli_real_escape_string($con, $_POST['pl_plded']);
    if($_FILES['pl_plupld']['name']!= '' && !empty($_FILES['pl_plupld']['name'])){

    $splupag = pathinfo($_FILES['pl_plupld']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $uplpagext = pathinfo($_FILES['pl_plupld']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $pl_plupld = $splupag.'-'.time().'.'.$uplpagext;
    move_uploaded_file($_FILES["pl_plupld"]["tmp_name"], 'uploads/jvclient/companyd/'.$pl_plupld);
   }
    else{
    $pl_plupld="";
    }

    $pl_aoat = mysqli_real_escape_string($con, $_POST['pl_aoat']);
    if($_FILES['upl_apvtl']['name']!= '' && !empty($_FILES['upl_apvtl']['name'])){

    $spvtlpag = pathinfo($_FILES['upl_apvtl']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $upvtpagext = pathinfo($_FILES['upl_apvtl']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $upl_apvtl = $spvtlpag.'-'.time().'.'.$upvtpagext;
    move_uploaded_file($_FILES["upl_apvtl"]["tmp_name"], 'uploads/jvclient/companyd/'.$upl_apvtl);
   }
    else{
    $upl_apvtl="";
    }

    $prv_rgfcd="";
    $prv_rupcd="";
    $prv_pdcd="";
    $prv_pdup="";
    $pro_rfirm="";
    $pro_rupldcd="";
    $pro_pded="";
    $pro_pupld="";
    $ptr_rof="";
    $ptr_rupld="";
    $ptr_pded="";
    $ptr_pupd="";
    $lm_rfirm="";
    $lm_ruplcd="";
    $lm_lded="";
    $lm_ldupld="";
    $lm_aoa="";
    $updl_alm="";
   } else if($cls_cmp_cd =="Limited"){ //if Limited is selected

    $lm_rfirm = mysqli_real_escape_string($con, $_POST['lm_rfirm']);

   if($_FILES['lm_ruplcd']['name']!= '' && !empty($_FILES['lm_ruplcd']['name'])){

    $flupag = pathinfo($_FILES['lm_ruplcd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $uplmagext = pathinfo($_FILES['lm_ruplcd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $lm_ruplcd = $flupag.'-'.time().'.'.$uplmagext;
    move_uploaded_file($_FILES["lm_ruplcd"]["tmp_name"], 'uploads/jvclient/companyd/'.$lm_ruplcd);
   }
    else{
    $lm_ruplcd="";
    }

   $lm_lded = mysqli_real_escape_string($con, $_POST['lm_lded']);
    if($_FILES['lm_ldupld']['name']!= '' && !empty($_FILES['lm_ldupld']['name'])){

    $slupag = pathinfo($_FILES['lm_ldupld']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $upldagext = pathinfo($_FILES['lm_ldupld']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $lm_ldupld = $slupag.'-'.time().'.'.$upldagext;
    move_uploaded_file($_FILES["lm_ldupld"]["tmp_name"], 'uploads/jvclient/companyd/'.$lm_ldupld);
   }
    else{
    $lm_ldupld="";
    }

    $lm_aoa = mysqli_real_escape_string($con, $_POST['lm_aoa']);
    if($_FILES['updl_alm']['name']!= '' && !empty($_FILES['updl_alm']['name'])){

    $sloaupag = pathinfo($_FILES['updl_alm']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $uploadagext = pathinfo($_FILES['updl_alm']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $updl_alm = $sloaupag.'-'.time().'.'.$uploadagext;
    move_uploaded_file($_FILES["updl_alm"]["tmp_name"], 'uploads/jvclient/companyd/'.$updl_alm);
   }
    else{
    $updl_alm="";
    }

    $prv_rgfcd="";
    $prv_rupcd="";
    $prv_pdcd="";
    $prv_pdup="";
    $pro_rfirm="";
    $pro_rupldcd="";
    $pro_pded="";
    $pro_pupld="";
    $ptr_rof="";
    $ptr_rupld="";
    $ptr_pded="";
    $ptr_pupd="";
    $pl_rfirm="";
    $pl_ruplcd="";
    $pl_plded="";
    $pl_plupld="";
    $pl_aoat="";
    $upl_apvtl="";
   }
   else if($cls_cmp_cd ==""){
    $prv_rgfcd="";
    $prv_rupcd="";
    $prv_pdcd="";
    $prv_pdup="";
    $pro_rfirm="";
    $pro_rupldcd="";
    $pro_pded="";
    $pro_pupld="";
    $ptr_rof="";
    $ptr_rupld="";
    $ptr_pded="";
    $ptr_pupd="";
    $pl_rfirm="";
    $pl_ruplcd="";
    $pl_plded="";
    $pl_plupld="";
    $pl_aoat="";
    $upl_apvtl="";
    $lm_rfirm="";
    $lm_ruplcd="";
    $lm_lded="";
    $lm_ldupld="";
    $lm_aoa="";
    $updl_alm="";
   }
   $dt_incp_cd = mysqli_real_escape_string($con, $_POST['dt_incp_cd']);
   $age_cmp_cd = mysqli_real_escape_string($con, $_POST['age_cmp_cd']);
   $activ_cd = mysqli_real_escape_string($con, $_POST['activ_cd']);

    if($_FILES['cmpprf_cd']['name']!= '' && !empty($_FILES['cmpprf_cd']['name'])){ //For company Profile

    $scpfpupag = pathinfo($_FILES['cmpprf_cd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $upcfagext = pathinfo($_FILES['cmpprf_cd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $cmpprf_cd = $scpfpupag.'-'.time().'.'.$upcfagext;
    move_uploaded_file($_FILES["cmpprf_cd"]["tmp_name"], 'uploads/jvclient/companyd/'.$cmpprf_cd);
   }
    else{
    $cmpprf_cd="";
    }

   $cmplnk_cd = mysqli_real_escape_string($con, $_POST['cmplnk_cd']); 

     if($_FILES['uppan_cd']['name']!= '' && !empty($_FILES['uppan_cd']['name'])){ // for Pan

    $spanupag = pathinfo($_FILES['uppan_cd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $upangext = pathinfo($_FILES['uppan_cd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $uppan_cd = $spanupag.'-'.time().'.'.$upangext;
    move_uploaded_file($_FILES["uppan_cd"]["tmp_name"], 'uploads/jvclient/companyd/'.$uppan_cd);
   }
    else{
    $uppan_cd="";
    }

     if($_FILES['upmsme_cd']['name']!= '' && !empty($_FILES['upmsme_cd']['name'])){ // For  MSME

    $smseupag = pathinfo($_FILES['upmsme_cd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $upmsagext = pathinfo($_FILES['upmsme_cd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $upmsme_cd = $smseupag.'-'.time().'.'.$upmsagext;
    move_uploaded_file($_FILES["upmsme_cd"]["tmp_name"], 'uploads/jvclient/companyd/'.$upmsme_cd);
   }
    else{
    $upmsme_cd="";
    }

     if($_FILES['upgst_cd']['name']!= '' && !empty($_FILES['upgst_cd']['name'])){ // For GST

    $sgupag = pathinfo($_FILES['upgst_cd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $upgsagext = pathinfo($_FILES['upgst_cd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $upgst_cd = $sgupag.'-'.time().'.'.$upgsagext;
    move_uploaded_file($_FILES["upgst_cd"]["tmp_name"], 'uploads/jvclient/companyd/'.$upgst_cd);
   }
    else{
    $upgst_cd="";
    }

    if($_FILES['upcntlis_cd']['name']!= '' && !empty($_FILES['upcntlis_cd']['name'])){ // For contractor licence

    $sclupag = pathinfo($_FILES['upcntlis_cd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $upcntagext = pathinfo($_FILES['upcntlis_cd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $upcntlis_cd = $sclupag.'-'.time().'.'.$upcntagext;
    move_uploaded_file($_FILES["upcntlis_cd"]["tmp_name"], 'uploads/jvclient/companyd/'.$upcntlis_cd);
   }
    else{
    $upcntlis_cd="";
    }
  $litigh_cd = mysqli_real_escape_string($con, $_POST['litigh_cd']); 

   $details_by =  $_SESSION['ERP_SESS_ID'];
   $details_on = date('Y-m-d H:i:s'); 

//company details insert 
    $insquerycdt = "INSERT INTO `tend_jv_client_company_dtls`(`basic_id`, `cin_cd`, `cmpnm_cd`, `cmpst_cd`, `roc_cd`, `rgstno_cd`, `cmpnyct_cd`, `cmp_subct_cd`, `cls_cmp_cd`, `prv_rgfcd`, `prv_rupcd`, `prv_pdcd`, `prv_pdup`, `pro_rfirm`, `pro_rupldcd`, `pro_pded`, `pro_pupld`, `ptr_rof`, `ptr_rupld`, `ptr_pded`, `ptr_pupd`, `pl_rfirm`, `pl_ruplcd`, `pl_plded`, `pl_plupld`, `pl_aoat`, `upl_apvtl`, `lm_rfirm`, `lm_ruplcd`, `lm_lded`, `lm_ldupld`,`lm_aoa`, `updl_alm`, `dt_incp_cd`, `age_cmp_cd`, `activ_cd`, `cmpprf_cd`, `cmplnk_cd`, `uppan_cd`, `upmsme_cd`, `upgst_cd`, `upcntlis_cd`, `litigh_cd`, `details_by`, `details_on`, `status`) VALUES ('$bid','$cin_cd','$cmpnm_cd','$cmpst_cd','$roc_cd','$rgstno_cd','$cmpnyct_cd','$cmp_subct_cd','$cls_cmp_cd','$prv_rgfcd','$prv_rupcd','$prv_pdcd','$prv_pdup','$pro_rfirm','$pro_rupldcd','$pro_pded','$pro_pupld','$ptr_rof','$ptr_rupld','$ptr_pded','$ptr_pupd','$pl_rfirm','$pl_ruplcd','$pl_plded','$pl_plupld','$pl_aoat','$upl_apvtl','$lm_rfirm','$lm_ruplcd','$lm_lded','$lm_ldupld','$lm_aoa','$updl_alm','$dt_incp_cd','$age_cmp_cd','$activ_cd','$cmpprf_cd','$cmplnk_cd','$uppan_cd','$upmsme_cd','$upgst_cd','$upcntlis_cd','$litigh_cd','$details_by','$details_on','1')";


//For jv  Selection manpower main table


   //End Of manpower 

  $sqlc= mysqli_query($con, $insquerycdt);

  $last_idmnm=mysqli_insert_id($con);

    
   $instjvs= mysqli_query($con, "INSERT INTO `tend_jv_client_finalsmnp`(`srch_id`, `select_id`,`mnpm_id`,`clscmp`, `p_rupld`, `p_pupld`, `pro_uplds`, `pro_pupds`, `ptr_rupds`, `ptr_pupds`, `pl_rups`, `pl_mupd`, `pl_aupd`, `lm_rupls`, `lm_mupls`, `lm_aupls`, `cprf_upls`, `pan_upls`, `msme_upls`, `gst_upls`, `cnts_upls`, `created_by`, `created_on`, `status`) VALUES ('$sid','$bid','$last_idmnm','$cls_cmp_cd','$prv_rupcd','$prv_pdup','$pro_rupldcd','$pro_pupld','$ptr_rupld','$ptr_pupd','$pl_ruplcd','$pl_plupld','$upl_apvtl','$lm_ruplcd','$lm_ldupld','$updl_alm','$cmpprf_cd','$uppan_cd','$upmsme_cd','$upgst_cd','$upcntlis_cd','$details_by','$details_on','1')");

   
if($sqlc){
 
 //Append of Company Details
    $scdidqr = mysqli_query($con, "SELECT * FROM `tend_jv_client_company_dtls` WHERE `basic_id`='$bid' AND `status`='1'");
      $getcid = mysqli_fetch_object($scdidqr);
      $cmpd_id = $getcid->id;

      if($litigh_cd == "Yes"){
       if($_POST['cmp_deptm'][0]!="") {
       $cnt = count($_POST['cmp_deptm']);
    
        for($i = 0; $i < $cnt; $i++) {
    
         $cmp_deptm = mysqli_real_escape_string($con, $_POST['cmp_deptm'][$i]);
         $ltg_form = $_POST['ltg_form'][$i];
         $ltg_to= $_POST['ltg_to'][$i]; 
         $litigation_by =  $_SESSION['ERP_SESS_ID'];
         $litigation_on = date('Y-m-d H:i:s');   
        $insqry = mysqli_query($con, "INSERT INTO `tend_jv_client_cmp_ligttnhist`(`cmp_id`, `cmp_deptm`, `ltg_form`, `ltg_to`, `litigation_by`, `litigation_on`, `status`) VALUES ('$cmpd_id','$cmp_deptm','$ltg_form','$ltg_to','$litigation_by','$litigation_on','1')");
      
         
      
    }
   }    
 }
 //For Other Address

    if($_POST['othename'][0]!="") {
       $cnt = count($_POST['othename']);
    
        for($i = 0; $i < $cnt; $i++) {
    
         $othename = mysqli_real_escape_string($con, $_POST['othename'][$i]);
          if ($_FILES['upldothr']['name'][$i] != "") {
          $flnm = pathinfo($_FILES['upldothr']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['upldothr']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["upldothr"]["tmp_name"][$i], 'uploads/jvclient/cmpotherup/'.$docs);
            }

            else {
              $docs = "";
            }
         $add_on = date('Y-m-d H:i:s'); 
         $add_by =  $_SESSION['ERP_SESS_ID'];  
        $insqry = mysqli_query($con, "INSERT INTO `tend_jv_client_company_otherinf`(`cmpy_id`, `othename`, `upldothr`, `create_by`, `create_on`, `status`) VALUES ('$cmpd_id','$othename','$docs','$add_by','$add_on','1')");

       //JV Selections Other Attachments
      $last_idinco=mysqli_insert_id($con);
     

        $instcoth= mysqli_query($con, "INSERT INTO `tend_jv_client_finalscothi` (`srch_id`,`select_id`,`coth_id`,`othernm`,`othruplds`,`created_by`,`created_on`,`status`) VALUES('$sid','$bid','$last_idinco','$othename','$docs','$add_by','$add_on','1')");

       //End Of JV selection Other Attachments
       
      
    }
   } 


   $msg = "<p style='color:#1578a5;'><strong>Company Details Added Successfully</strong></p>";

} else{
  $msg = "<p style='color:#c40e0e;'><strong>Company Details can't be added or Similar data already exist</strong></p>";
}

}
//End of Compamy Details submit 
?>
<?php
  if(isset($_POST['usermnpwe'])){ //Submit Of Manapower Details
   $bid=$_GET['basic_id'];
   $sid= $_GET['srch_id'];  
   $skld_lb = mysqli_real_escape_string($con, $_POST['skld_lb']);
   $non_skl = mysqli_real_escape_string($con, $_POST['non_skl']);
   $ofic_staf= mysqli_real_escape_string($con, $_POST['ofic_staf']);
   $fild_staf= mysqli_real_escape_string($con, $_POST['fild_staf']);
   $mpdetails_by =  $_SESSION['ERP_SESS_ID'];
   $mpdetails_on = date('Y-m-d H:i:s'); 

  //Manpower Details insert
    $insquerymdt = "INSERT INTO `tend_jv_client_manpower_dtls` (`basic_id`, `skld_lb`, `non_skl`, `ofic_staf`, `fild_staf`, `mpdetails_by`, `mpdetails_on`, `status`) VALUES ('$bid','$skld_lb','$non_skl','$ofic_staf','$fild_staf','$mpdetails_by','$mpdetails_on','1')";
   

  $sqlm= mysqli_query($con, $insquerymdt);
if($sqlm){
 //Append of Manapower Details
   $midqr = mysqli_query($con, "SELECT * FROM `tend_jv_client_manpower_dtls` WHERE `basic_id`='$bid' AND `status`='1'");
      $getmid = mysqli_fetch_object($midqr);
      $md_id = $getmid->id;
      
       if($_POST['name_md'][0]!="") {
       $cnt = count($_POST['name_md']);
    
        for($i = 0; $i < $cnt; $i++) {
    
         $name_md =  mysqli_real_escape_string($con, $_POST['name_md'][$i]);
         $desgnt_md =  mysqli_real_escape_string($con, $_POST['desgnt_md'][$i]);
         $exp_mn =  mysqli_real_escape_string($con, $_POST['exp_mn'][$i]);
         $cnt_md =  mysqli_real_escape_string($con, $_POST['cnt_md'][$i]);  
         $altcnt_md =  mysqli_real_escape_string($con, $_POST['altcnt_md'][$i]); 
         $email_md = mysqli_real_escape_string($con, $_POST['email_md'][$i]);
         if ($_FILES['md_upld']['name'][$i] != "") { 

            $flexpnm = pathinfo($_FILES['md_upld']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
            $exeptn = pathinfo($_FILES['md_upld']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
            $mpdocs = $flexpnm.'-'.date("dmY").$i.'.'.$exeptn;
            $movefl = move_uploaded_file($_FILES["md_upld"]["tmp_name"][$i], 'uploads/jvclient/manpwerup/'.$mpdocs);
            }

            else {
              $mpdocs = "";
            }


          $insqry = mysqli_query($con, "INSERT INTO `tend_jv_mnpr_apnd` (`md_id`,`name_md`, `desgnt_md`,`exp_mn`,`cnt_md`,`altcnt_md`,`email_md`,`md_upld`,`create_on`,`created_by`, `status`) VALUES ('$md_id','$name_md', '$desgnt_md','$exp_mn','$cnt_md','$altcnt_md','$email_md','$mpdocs', '$mpdetails_on','$mpdetails_by','1')");

  // insert For JV selection Man power Table
 
    $last_idimn=mysqli_insert_id($con);

    $insrmnpd= mysqli_query($con, "INSERT INTO `tend_jv_cllient_finalsmndtl`(`srch_id`, `mselect_id`,`mnpw_id`,`mpdname`,`mpdesgn`, `mnpd_upld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$bid','$last_idimn','$name_md','$desgnt_md','$mpdocs','$mpdetails_by','$mpdetails_on','1')");

   //End Of Manpower Details


         
      
    }
   }
     

   $msg = "<p style='color:#1578a5;'><strong>Manpower Details Added Successfully</strong></p>";

} else{
  $msg = "<p style='color:#c40e0e;'><strong>Manpower Details can't be added or Similar data already exist</strong></p>";
   }
  }
 //End of  Manapower Details 
 ?>
 <?php
 if(isset($_POST['usercred'])){ //Submit For Credential Details
$id = $_GET['basic_id'];

$sid=$_GET['srch_id'];
       if($_POST['sgm_crd'][0]!="") {
       $cnt = count($_POST['sgm_crd']);
    
        for($i = 0; $i < $cnt; $i++) {
    
         $sgm_crd =  mysqli_real_escape_string($con, $_POST['sgm_crd'][$i]);
         $dept_crd =  mysqli_real_escape_string($con, $_POST['dept_crd'][$i]);
         $state_crd =  mysqli_real_escape_string($con, $_POST['state_crd'][$i]);  
         $caty_crd =  mysqli_real_escape_string($con, $_POST['caty_crd'][$i]); 
         $tech_usd = mysqli_real_escape_string($con, $_POST['tech_usd'][$i]);
         $cntval= mysqli_real_escape_string($con, $_POST['cntval'][$i]);
        if ($_FILES['upexpcrt']['name'][$i] != "") { 

         $flenm = pathinfo($_FILES['upexpcrt']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $exetn = pathinfo($_FILES['upexpcrt']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $doces = $flenm.'-'.date("dmY").$i.'.'.$exetn;
          $movefl = move_uploaded_file($_FILES["upexpcrt"]["tmp_name"][$i], 'uploads/jvclient/expcert/'.$doces);
            }

            else {
              $doces = "";
            }


          if ($_FILES['upwrkod']['name'][$i] != "") { 
          $flwnm = pathinfo($_FILES['upwrkod']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $exwtn = pathinfo($_FILES['upwrkod']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docws = $flwnm.'-'.date("dmY").$i.'.'.$exwtn;
          $movefl = move_uploaded_file($_FILES["upwrkod"]["tmp_name"][$i], 'uploads/jvclient/workorder/'.$docws);
            }

            else {
              $docws = "";
            } 
         $details_by = $_SESSION['ERP_SESS_ID'];
         $detail_on = date('Y-m-d H:i:s');  

          $insqry = mysqli_query($con, "INSERT INTO `tend_jv_client_credential_apndetails`(`basic_id`, `sgm_crd`, `dept_crd`, `state_crd`, `caty_crd`, `tech_usd`, `cntval`, `expcrt`, `wrkod`, `details_by`, `create_on`, `status`) VALUES ('$id','$sgm_crd','$dept_crd','$state_crd','$caty_crd','$tech_usd','$cntval','$doces','$docws','$details_by','$detail_on','1')");

       // Start Of Jv Selections Credential Details

        $last_idicrd=mysqli_insert_id($con);

        $insrtcrd= mysqli_query($con, "INSERT INTO `tend_jv_client_finalscrdtl`(`srch_id`, `select_id`,`crdt_id`,`csegment`, `expupld`, `wrkupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$id','$last_idicrd','$sgm_crd','$doces','$docws','$details_by','$detail_on','1')");

    //End Of jv selections Credential Details
          
         
      
    }
    
   }
   if(isset($_POST['usercred'])) {
    $msg = "<p style='color:#1578a5;'><strong>Credential Details Added Successfully</strong></p>";
   }
 else{
   $msg = "<p style='color:#c40e0e;'><strong>Credential Details can't be added or Similar data already exist</strong></p>";
   } 
}
  ?>
<?php
if(isset($_POST['userfincd'])){
    $id= $_GET['basic_id'];

    $sid= $_GET['srch_id'];

         $add_on = date('Y-m-d H:i:s'); 
         $add_by =  $_SESSION['ERP_SESS_ID'];  
        if($_POST['bls_finyr'][0]!="") {
         $cntb = count($_POST['bls_finyr']);
       
        for($i = 0; $i < $cntb; $i++) {
    
          $bls_finyr = mysqli_real_escape_string($con, $_POST['bls_finyr'][$i]);
          if ($_FILES['upbls_att']['name'][$i] != "") {
          $flbnm = pathinfo($_FILES['upbls_att']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extnb = pathinfo($_FILES['upbls_att']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docsb = $flbnm.'-'.date("dmY").$i.'.'.$extnb;
          $movefl = move_uploaded_file($_FILES["upbls_att"]["tmp_name"][$i], 'uploads/jvclient/balancesht/'.$docsb);
            }
            else {
              $docsb = "";
            }
         
        $insqry = mysqli_query($con, "INSERT INTO `tend_jv_client_fbalancesht`(`basic_id`, `bls_finyr`, `bls_att`, `balance_dtl_on`, `balance_dtl_by`, `status`) VALUES ('$id','$bls_finyr','$docsb',' $add_on','$add_by','1')");

         //Jv Selection Balance Sheet
       
      $last_idibls= mysqli_insert_id($con);

        $instbls= mysqli_query($con, "INSERT INTO `tend_jv_client_finalsbals`(`srch_id`, `select_id`,`fbls_id`, `blns_year`, `balsupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$id','$last_idibls','$bls_finyr','$docsb','$add_by','$add_on','1')");

       //End Of Jv Selection Balance Sheet
    
    }
   } 
//End Of Balance sheet

   //Income Tax Return
   
        if($_POST['itr_finyr'][0]!="") {
         $cntr = count($_POST['itr_finyr']);
    
        for($i = 0; $i < $cntr; $i++) {
    
          $itr_finyr = mysqli_real_escape_string($con, $_POST['itr_finyr'][$i]);
          if ($_FILES['upitr_att']['name'][$i] != "") {
          $flinm = pathinfo($_FILES['upitr_att']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extni = pathinfo($_FILES['upitr_att']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docsi = $flinm.'-'.date("dmY").$i.'.'.$extni;
          $movefl = move_uploaded_file($_FILES["upitr_att"]["tmp_name"][$i], 'uploads/jvclient/incometasks/'.$docsi);
            }

           else {
            $docsi = "";
            }
         
        $insqry = mysqli_query($con, "INSERT INTO `tend_jv_client_fincometaskr`(`basic_id`, `itr_finyr`, `itr_att`, `create_on`, `create_by`, `status`) VALUES ('$id','$itr_finyr','$docsi','$add_on','$add_by','1')"); 

      //Jv Selection Income Task Return

     $last_idinsnc= mysqli_insert_id($con);

       $institask= mysqli_query($con, "INSERT INTO `tend_jv_client_finalsincomt`(`srch_id`, `select_id`,`finct_id`,`inctskyr`, `inctskupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$id','$last_idinsnc','$itr_finyr','$docsi','$add_by','$add_on','1')");

      //End Of Income Task Return
        
    }
   } 

 // End Income Tax Return
   //For Credit Limit
        if($_POST['crd_finyr'][0]!="") {
         $cntcl = count($_POST['crd_finyr']);
    
        for($i = 0; $i < $cntcl; $i++) {
    
          $crd_finyr = mysqli_real_escape_string($con, $_POST['crd_finyr'][$i]);
          if ($_FILES['upcrd_att']['name'][$i] != "") {
          $flcrnm = pathinfo($_FILES['upcrd_att']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extncr = pathinfo($_FILES['upcrd_att']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docscr = $flcrnm.'-'.date("dmY").$i.'.'.$extncr;
          $movefl = move_uploaded_file($_FILES["upcrd_att"]["tmp_name"][$i], 'uploads/jvclient/creditlimit/'.$docscr);
            }

           else {
            $docscr = "";
            }
         
        $insqry = mysqli_query($con, "INSERT INTO `tend_jv_client_fcredit_limit`(`basic_id`, `crd_finyr`, `crd_att`, `create_on`, `create_by`, `status`) VALUES ('$id','$crd_finyr','$docscr','$add_on','$add_by','1')");
        
        //JV Selections Credit Limit

        $last_idinscrl= mysqli_insert_id($con);

        $insrcl= mysqli_query($con, "INSERT INTO `tend_jv_client_finalscreditl`(`srch_id`, `select_id`,`clm_id`,`clmtyear`, `crdlimup`, `created_by`, `created_on`, `status`) VALUES ('$sid','$id','$last_idinscrl','$crd_finyr','$docscr','$add_by','$add_on','1')");

        //End Of Credit Limit
      
    }
   } 
   //End Credit Limit

   //For Cash Credit Limit
           if($_POST['ccl_finyr'][0]!="") {
         $cntccl = count($_POST['ccl_finyr']);
    
        for($i = 0; $i < $cntccl; $i++) {
    
          $ccl_finyr = mysqli_real_escape_string($con, $_POST['ccl_finyr'][$i]);
          if ($_FILES['upccl_att']['name'][$i] != "") {
          $flccnm = pathinfo($_FILES['upccl_att']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extncc = pathinfo($_FILES['upccl_att']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docscc = $flccnm.'-'.date("dmY").$i.'.'.$extncc;
          $movefl = move_uploaded_file($_FILES["upccl_att"]["tmp_name"][$i], 'uploads/jvclient/cashcrdlim/'.$docscc);
            }

           else {
            $docscc = "";
            }
         
        $insqry = mysqli_query($con, "INSERT INTO `tend_jv_client_fin_cashclimit`(`basic_id`, `ccl_finyr`, `ccl_att`, `create_on`, `create_by`, `status`) VALUES ('$id','$ccl_finyr','$docscc','$add_on','$add_by','1')");
       
          //JV Selection Cash Credit Limit

        $last_idicshcl = mysqli_insert_id($con);
             
          $insrccl= mysqli_query($con, "INSERT INTO `tend_jv_client_finalscshclm`(`srch_id`, `select_id`,`cshlm_id`,`cshlmyear`, `ccrdlupl`, `created_by`, `created_on`, `status`) VALUES ('$sid','$id','$last_idicshcl','$ccl_finyr','$docscc','$add_by', '$add_on','1')");

        //End Of Cash Credit Limit
      
    }
   } 
   //End Cash Credit Limit

   //For Sovency Certificate Limit
        if($_POST['scl_finyr'][0]!="") {
         $cntsl = count($_POST['scl_finyr']);
    
        for($i = 0; $i < $cntsl; $i++) {
    
          $scl_finyr = mysqli_real_escape_string($con, $_POST['scl_finyr'][$i]);
          if ($_FILES['upscl_att']['name'][$i] != "") {
          $flscnm = pathinfo($_FILES['upscl_att']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extnsl = pathinfo($_FILES['upscl_att']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docscl = $flscnm.'-'.date("dmY").$i.'.'.$extnsl;
          $movefl = move_uploaded_file($_FILES["upscl_att"]["tmp_name"][$i], 'uploads/jvclient/sovencycert/'.$docscl);
            }

           else {
            $docscl = "";
            }
         
        $insqry = mysqli_query($con, "INSERT INTO `tend_jv_client_sovency_certificate_limit`(`basic_id`, `scl_finyr`, `scl_att`, `create_on`, `create_by`, `status`) VALUES ('$id','$scl_finyr','$docscl','$add_on','$add_by','1')");
       
       //Jv Selection Sovency Certificate Limit 

        $last_idiscl= mysqli_insert_id($con);

         $insrtsvl= mysqli_query($con, "INSERT INTO `tend_jv_client_finalsvcrtlm`(`srch_id`, `select_id`,`scvl_id`,`scvlyear`, `svclupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$id','$last_idiscl','$scl_finyr','$docscl','$add_by','$add_on','1')");

        //End Of Sovency Certificate Limit 
      
    }
   }
   //End Sovency Certificate Limit

   //For Turnover Summary Sheet
           if($_POST['tos_finyr'][0]!="") {
         $cntos = count($_POST['tos_finyr']);
    
        for($i = 0; $i < $cntos; $i++) {
    
          $tos_finyr = mysqli_real_escape_string($con, $_POST['tos_finyr'][$i]);
          if ($_FILES['uptos_att']['name'][$i] != "") {
          $fltosnm = pathinfo($_FILES['uptos_att']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extntos = pathinfo($_FILES['uptos_att']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docstos = $fltosnm.'-'.date("dmY").$i.'.'.$extntos;
          $movefl = move_uploaded_file($_FILES["uptos_att"]["tmp_name"][$i], 'uploads/jvclient/turnovers/'.$docstos);
            }

           else {
            $docstos = "";
            }
         
        $insqry = mysqli_query($con, "INSERT INTO `tend_jv_client_turnover_summary_sheet`(`basic_id`, `tos_finyr`, `tos_att`, `create_on`, `create_by`, `status`) VALUES ('$id','$tos_finyr','$docstos','$add_on','$add_by','1')");
       
        // Start Of Jv selection Turnover Summary Sheet 

        $last_iditss= mysqli_insert_id($con);
       
     $irturno= mysqli_query($con, "INSERT INTO `tend_jv_client_finalsturnos`(`srch_id`, `select_id`,`tnvr_id`, `tnsfyear`, `turnovupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$id','$last_iditss','$tos_finyr','$docstos','$add_by','$add_on','1')");

        //End Of Turnover Summary Sheet 

    }
   }
   //End Turnover Summary Sheet

   //For Net Worth
        if($_POST['nw_finyr'][0]!="") {
         $cntnw = count($_POST['nw_finyr']);
    
        for($i = 0; $i < $cntnw; $i++) {
    
          $nw_finyr = mysqli_real_escape_string($con, $_POST['nw_finyr'][$i]);
          if ($_FILES['upnw_att']['name'][$i] != "") {
          $flnwnm = pathinfo($_FILES['upnw_att']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extnw = pathinfo($_FILES['upnw_att']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docsnw = $flnwnm.'-'.date("dmY").$i.'.'.$extnw;
          $movefl = move_uploaded_file($_FILES["upnw_att"]["tmp_name"][$i], 'uploads/jvclient/networth/'.$docsnw);
            }

           else {
            $docsnw = "";
            }
         
        $insqry = mysqli_query($con, "INSERT INTO `tend_jv_client_net_worth`(`basic_id`, `nw_finyr`, `nw_att`, `create_on`, `create_by`, `status`) VALUES ('$id','$nw_finyr','$docsnw','$add_on','$add_by','1')");

         // Jv Selection Net Worth

        $last_idintw= mysqli_insert_id($con);

         $irnetwt= mysqli_query($con, "INSERT INTO `tend_jv_client_finalsnetwrth`(`srch_id`, `select_id`,`nw_id`,`ntwfyear`, `netwrtupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$id','$last_idintw','$nw_finyr','$docsnw','$add_by','$add_on','1')");

    // End Of JV selection Net Worth
       
      
    }
   } 
   //End Net Worth
   //For Working Capital
        if($_POST['wrc_finyr'][0]!="") {
         $cntwc = count($_POST['wrc_finyr']);
    
        for($i = 0; $i < $cntwc; $i++) {
    
          $wrc_finyr = mysqli_real_escape_string($con, $_POST['wrc_finyr'][$i]);
          if ($_FILES['upwcr_att']['name'][$i] != "") {
          $flwcnm = pathinfo($_FILES['upwcr_att']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extwc = pathinfo($_FILES['upwcr_att']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docswc = $flwcnm.'-'.date("dmY").$i.'.'.$extwc;
          $movefl = move_uploaded_file($_FILES["upwcr_att"]["tmp_name"][$i], 'uploads/jvclient/workcpt/'.$docswc);
            }

           else {
            $docswc = "";
            }
         
        $insqry = mysqli_query($con, "INSERT INTO `tend_jv_client_fworking_capital`(`basic_id`, `wrc_finyr`, `wrc_att`, `create_on`, `create_by`, `status`) VALUES ('$id','$wrc_finyr','$docswc','$add_on','$add_by','1')");

         //JV selections Working Capital 
      $last_idiwk= mysqli_insert_id($con);

         $instwrkc= mysqli_query($con, "INSERT INTO `tend_jv_client_finalswrkcpt`(`srch_id`, `select_id`,`wrkc_id`, `wcfyear`, `wrkcupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$id','$last_idiwk','$wrc_finyr','$docswc','$add_by','$add_on','1')");

        // End Of Working Capital 
       
      
    }
   } 
   //End Working Capital

   if(isset($_POST['userfincd'])){
     $msg = "<p style='color:#1578a5;'><strong>Financial Details Added Successfully</strong></p>";
   }else{
    $msg = "<p style='color:#c40e0e;'><strong>Financial Details can't be added or Similar data already exist</strong></p>";
   }

}

 ?>
<!--Update -->
<?php
//Update Of Basic Infomation
if(isset($_POST['upuserbasic'])){
   $id = $_GET['basic_id'];
   $cmp_name = mysqli_real_escape_string($con, $_POST['cmp_name']);
   $b_address = mysqli_real_escape_string($con, $_POST['b_address']);
   $line_one= mysqli_real_escape_string($con, $_POST['line_one']);
   $line_two= mysqli_real_escape_string($con, $_POST['line_two']);
   $line_three= mysqli_real_escape_string($con, $_POST['line_three']);
   $b_pin = mysqli_real_escape_string($con, $_POST['b_pin']);
   $b_state = mysqli_real_escape_string($con, $_POST['b_state']);
   $b_dist = mysqli_real_escape_string($con, $_POST['b_dist']);
   $b_cntperson = mysqli_real_escape_string($con, $_POST['b_cntperson']);
   $b_designa = mysqli_real_escape_string($con, $_POST['b_designa']);
   $b_cntno = mysqli_real_escape_string($con, $_POST['b_cntno']);
   $b_altcnt = mysqli_real_escape_string($con, $_POST['b_altcnt']);
   $b_email = mysqli_real_escape_string($con, $_POST['b_email']);
   $b_business = mysqli_real_escape_string($con, $_POST['b_business']);


    $updqry = "UPDATE `tend_jv_client_basic_info` SET `cmp_name`='$cmp_name',`b_address`='$b_address',`line_one`='$line_one',`line_two`='$line_two',`line_three`='$line_three',`b_pin`='$b_pin',`b_state`='$b_state',`b_dist`='$b_dist',`b_cntperson`='$b_cntperson',`b_designa`='$b_designa',`b_cntno`='$b_cntno',`b_altcnt`='$b_altcnt',`b_email`='$b_email',`b_business`='$b_business' WHERE `id`=".$id;

    $updsql = mysqli_query($con, $updqry);
     if ($updsql) {
       // For Address   
      $cntads = count($_POST['othr_address']);
      
      for($j = 0; $j < $cntads; $j++) {

       if(isset($_POST['apads_id'][$j])) {

         $othr_address =  mysqli_real_escape_string($con, $_POST['othr_address'][$j]);
         $apads_id= mysqli_real_escape_string($con, $_POST['apads_id'] [$j]);

      $vndsins = mysqli_query($con, "UPDATE `tend_jv_client_basic_othadres` SET `othr_address`='$othr_address' WHERE `id`='$apads_id'");
     

        }
        else if(isset($_POST['othr_address'][$j])){

          if($_POST['othr_address'][$j] !=''){
         $othr_address =  mysqli_real_escape_string($con, $_POST['othr_address'][$j]);
       
          $created_by= $_SESSION['ERP_SESS_ID'];     
          $created_on = date('Y-m-d H:i:s');  

      $insqryad = mysqli_query($con, "INSERT INTO `tend_jv_client_basic_othadres`(`basicmn_id`, `othr_address`, `basica_by`, `createda_on`, `status`) VALUES ('$id','$othr_address','$created_by','$created_on','1')");
         }
        }    
      }
// End Of Address
      $msg = "<p style='color:#1578a5;'><strong>Basic Information Update Successfully</strong></p>";

     } else{
    $msg = "<p style='color:#c40e0e;'><strong>Basic Information can't be Update or Similar data already exist</strong></p>";
  }
}
//End Of Basic Information Update 
 ?>
 <?php
// Update of Company Details
if(isset($_POST['upusercmpdt'])){

   $id = $_GET['basic_id'];

  $sid= $_GET['srch_id'];

   $cin_cd = mysqli_real_escape_string($con, $_POST['cin_cd']);
   $cmpnm_cd = mysqli_real_escape_string($con, $_POST['cmpnm_cd']);
   $cmpst_cd= mysqli_real_escape_string($con, $_POST['cmpst_cd']);
   $roc_cd= mysqli_real_escape_string($con, $_POST['roc_cd']);
   $rgstno_cd= mysqli_real_escape_string($con, $_POST['rgstno_cd']);
   $cmpnyct_cd = mysqli_real_escape_string($con, $_POST['cmpnyct_cd']);
   $cmp_subct_cd = mysqli_real_escape_string($con, $_POST['cmp_subct_cd']);
   $cls_cmp_cd = mysqli_real_escape_string($con, $_POST['cls_cmp_cd']);
   
    if($cls_cmp_cd == "Private"){ //if private is selected

   $prv_rgfcd = mysqli_real_escape_string($con, $_POST['prv_rgfcd']);

    if($_POST['oldprv_rupcd']!='' && $_FILES['prv_rupcd']['name']== FALSE) {
      $prv_rupcd = $_POST['oldprv_rupcd']; // old value
    }
    
    else if($_FILES['prv_rupcd']['name'] !='') {
      $ful = pathinfo($_FILES['prv_rupcd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $ulext = pathinfo($_FILES['prv_rupcd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $prv_rupcd = $ful.'-'.time().'.'.$ulext;
      move_uploaded_file($_FILES["prv_rupcd"]["tmp_name"], 'uploads/jvclient/companyd/'.$prv_rupcd);
    }
    else{
      $prv_rupcd="";
    }

   $prv_pdcd = mysqli_real_escape_string($con, $_POST['prv_pdcd']);
  

    if($_POST['oldprv_pdup']!='' && $_FILES['prv_pdup']['name']== FALSE) {

      $prv_pdup = $_POST['oldprv_pdup']; // old value
      
    }
    
    else if($_FILES['prv_pdup']['name']){
      $fua = pathinfo($_FILES['prv_pdup']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $uaext = pathinfo($_FILES['prv_pdup']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $prv_pdup = $fua.'-'.time().'.'.$uaext;
      move_uploaded_file($_FILES["prv_pdup"]["tmp_name"], 'uploads/jvclient/companyd/'.$prv_pdup);
    }
    else{
      $prv_pdup="";
    }

    $pro_rfirm="";
    $pro_rupldcd="";
    $pro_pded="";
    $pro_pupld="";
    $ptr_rof="";
    $ptr_rupld="";
    $ptr_pded="";
    $ptr_pupd="";
    $pl_rfirm="";
    $pl_ruplcd="";
    $pl_plded="";
    $pl_plupld="";
    $pl_aoat="";
    $upl_apvtl="";
    $lm_rfirm="";
    $lm_ruplcd="";
    $lm_lded="";
    $lm_ldupld="";
    $lm_aoa="";
    $updl_alm="";
    }
   else if($cls_cmp_cd == "Proprietorship"){ //if Proprietorship is selected

    $pro_rfirm = mysqli_real_escape_string($con, $_POST['pro_rfirm']);

     if($_POST['oldpro_rupldcd']!='' && $_FILES['pro_rupldcd']['name']== FALSE) {
      $pro_rupldcd = $_POST['oldpro_rupldcd']; // old value
    }
    
    else if($_FILES['pro_rupldcd']['name'] !='') {
      $fpupag = pathinfo($_FILES['pro_rupldcd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $uprpagext = pathinfo($_FILES['pro_rupldcd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $pro_rupldcd = $fpupag.'-'.time().'.'.$uprpagext;
    move_uploaded_file($_FILES["pro_rupldcd"]["tmp_name"], 'uploads/jvclient/companyd/'.$pro_rupldcd);
    }
    else{
     $pro_rupldcd=""; 
    }

   $pro_pded = mysqli_real_escape_string($con, $_POST['pro_pded']);

   if($_POST['oldpro_pupld'] != '' && $_FILES['pro_pupld'] ['name']== FALSE){
    $pro_pupld = $_POST['oldpro_pupld'];
   } 
   else if($_FILES['pro_pupld']['name'] !=''){
    $spupag = pathinfo($_FILES['pro_pupld']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $uprdpagext = pathinfo($_FILES['pro_pupld']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $pro_pupld = $spupag.'-'.time().'.'.$uprdpagext;
    move_uploaded_file($_FILES["pro_pupld"]["tmp_name"], 'uploads/jvclient/companyd/'.$pro_pupld);
   }
   else{
    $pro_pupld ="";
   }
    $prv_rgfcd="";
    $prv_rupcd="";
    $prv_pdcd="";
    $prv_pdup="";
    $ptr_rof="";
    $ptr_rupld="";
    $ptr_pded="";
    $ptr_pupd="";
    $pl_rfirm="";
    $pl_ruplcd="";
    $pl_plded="";
    $pl_plupld="";
    $pl_aoat="";
    $upl_apvtl="";
    $lm_rfirm="";
    $lm_ruplcd="";
    $lm_lded="";
    $lm_ldupld="";
    $lm_aoa="";
    $updl_alm="";
   } 
   else if($cls_cmp_cd == "Partnership"){ //if Partnership is selected
  
   $ptr_rof = mysqli_real_escape_string($con, $_POST['ptr_rof']);

   if($_POST['oldpttr_rupld']!='' && $_FILES['ptr_rupld']['name']== FALSE){
      $ptr_rupld = $_POST['oldpttr_rupld']; // old value
    }
    else if($_FILES['ptr_rupld']['name'] !='') {
    $fptupag = pathinfo($_FILES['ptr_rupld']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $uptragext = pathinfo($_FILES['ptr_rupld']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $ptr_rupld = $fptupag.'-'.time().'.'.$uptragext;
    move_uploaded_file($_FILES["ptr_rupld"]["tmp_name"], 'uploads/jvclient/companyd/'.$ptr_rupld); 
    }else{
      $ptr_rupld="";
    }

   $ptr_pded = mysqli_real_escape_string($con, $_POST['ptr_pded']);

     if($_POST['oldpttr_pupd']!='' && $_FILES['ptr_pupd']['name']== FALSE){

      $ptr_pupd = $_POST['oldpttr_pupd']; // old value
    }
    else if($_FILES['ptr_pupd']['name'] !='') {
  
      $sptupag = pathinfo($_FILES['ptr_pupd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $uptdagext = pathinfo($_FILES['ptr_pupd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $ptr_pupd = $sptupag.'-'.time().'.'.$uptdagext;
      move_uploaded_file($_FILES["ptr_pupd"]["tmp_name"], 'uploads/jvclient/companyd/'.$ptr_pupd);
    }
    else{
      $ptr_pupd="";
    }
    $prv_rgfcd="";
    $prv_rupcd="";
    $prv_pdcd="";
    $prv_pdup="";
    $pro_rfirm="";
    $pro_rupldcd="";
    $pro_pded="";
    $pro_pupld="";
    $pl_rfirm="";
    $pl_ruplcd="";
    $pl_plded="";
    $pl_plupld="";
    $pl_aoat="";
    $upl_apvtl="";
    $lm_rfirm="";
    $lm_ruplcd="";
    $lm_lded="";
    $lm_ldupld="";
    $lm_aoa="";
    $updl_alm="";
   }
   else if($cls_cmp_cd == "Private Limited"){ //if Private Limited is selected
     $pl_rfirm = mysqli_real_escape_string($con, $_POST['pl_rfirm']);

   if($_POST['oldpl_ruplcd']!='' && $_FILES['pl_ruplcd']['name']== FALSE){
    
      $pl_ruplcd = $_POST['oldpl_ruplcd']; // old value
    }
    else if($_FILES['pl_ruplcd']['name'] !='') {
     $fplupag = pathinfo($_FILES['pl_ruplcd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $uplagext = pathinfo($_FILES['pl_ruplcd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $pl_ruplcd = $fplupag.'-'.time().'.'.$uplagext;
    move_uploaded_file($_FILES["pl_ruplcd"]["tmp_name"], 'uploads/jvclient/companyd/'.$pl_ruplcd);
    }
    else{
      $pl_ruplcd="";
    }

   $pl_plded = mysqli_real_escape_string($con, $_POST['pl_plded']);
 
    if($_POST['oldpl_plupld']!='' && $_FILES['pl_plupld']['name']== FALSE){
     
      $pl_plupld = $_POST['oldpl_plupld']; // old value
    }
    else if($_FILES['pl_plupld']['name'] !='') {    
    $splupag = pathinfo($_FILES['pl_plupld']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $uplpagext = pathinfo($_FILES['pl_plupld']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $pl_plupld = $splupag.'-'.time().'.'.$uplpagext;
    move_uploaded_file($_FILES["pl_plupld"]["tmp_name"], 'uploads/jvclient/companyd/'.$pl_plupld);
    }
    else{
      $pl_plupld="";
    }

   $pl_aoat = mysqli_real_escape_string($con, $_POST['pl_aoat']);

    if($_POST['oldupl_apvtl']!='' && $_FILES['upl_apvtl']['name']== FALSE){
     
      $upl_apvtl = $_POST['oldupl_apvtl']; // old value
    }
    else if($_FILES['upl_apvtl']['name'] !=''){    
     $spvtlpag = pathinfo($_FILES['upl_apvtl']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $upvtpagext = pathinfo($_FILES['upl_apvtl']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $upl_apvtl = $spvtlpag.'-'.time().'.'.$upvtpagext;
    move_uploaded_file($_FILES["upl_apvtl"]["tmp_name"], 'uploads/jvclient/companyd/'.$upl_apvtl);
    }
    else{
      $upl_apvtl="";
    }

    $prv_rgfcd="";
    $prv_rupcd="";
    $prv_pdcd="";
    $prv_pdup="";
    $pro_rfirm="";
    $pro_rupldcd="";
    $pro_pded="";
    $pro_pupld="";
    $ptr_rof="";
    $ptr_rupld="";
    $ptr_pded="";
    $ptr_pupd="";
    $lm_rfirm="";
    $lm_ruplcd="";
    $lm_lded="";
    $lm_ldupld="";
    $lm_aoa="";
    $updl_alm="";
   } else if($cls_cmp_cd =="Limited"){ //if Limited is selected

    $lm_rfirm = mysqli_real_escape_string($con, $_POST['lm_rfirm']);

    if($_POST['oldlm_ruplcd']!='' && $_FILES['lm_ruplcd']['name']== FALSE){

      $lm_ruplcd = $_POST['oldlm_ruplcd']; // old value
    }
    else if($_FILES['lm_ruplcd']['name'] !='') {    
     $flupag = pathinfo($_FILES['lm_ruplcd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $uplmagext = pathinfo($_FILES['lm_ruplcd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $lm_ruplcd = $flupag.'-'.time().'.'.$uplmagext;
    move_uploaded_file($_FILES["lm_ruplcd"]["tmp_name"], 'uploads/jvclient/companyd/'.$lm_ruplcd);
    }else{
      $lm_ruplcd="";
    }

    $lm_lded = mysqli_real_escape_string($con, $_POST['lm_lded']);

    if($_POST['oldlm_ldupld']!='' && $_FILES['lm_ldupld']['name']== FALSE){
    $lm_ldupld = $_POST['oldlm_ldupld']; // old value
    }
    else if($_FILES['lm_ldupld']['name'] !='') {    
    $slupag = pathinfo($_FILES['lm_ldupld']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $upldagext = pathinfo($_FILES['lm_ldupld']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $lm_ldupld = $slupag.'-'.time().'.'.$upldagext;
    move_uploaded_file($_FILES["lm_ldupld"]["tmp_name"], 'uploads/jvclient/companyd/'.$lm_ldupld);
    }
    else{
      $lm_ldupld="";
    }

    $lm_aoa = mysqli_real_escape_string($con, $_POST['lm_aoa']);

    if($_POST['oldupdl_alm']!='' && $_FILES['updl_alm']['name']== FALSE){
    $updl_alm = $_POST['oldupdl_alm']; // old value
    }
    else if($_FILES['updl_alm']['name'] !='') {    
    $sloaupag = pathinfo($_FILES['updl_alm']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $uploadagext = pathinfo($_FILES['updl_alm']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $updl_alm = $sloaupag.'-'.time().'.'.$uploadagext;
    move_uploaded_file($_FILES["updl_alm"]["tmp_name"], 'uploads/jvclient/companyd/'.$updl_alm);
    }
    else{
      $updl_alm="";
    }

    $prv_rgfcd="";
    $prv_rupcd="";
    $prv_pdcd="";
    $prv_pdup="";
    $pro_rfirm="";
    $pro_rupldcd="";
    $pro_pded="";
    $pro_pupld="";
    $ptr_rof="";
    $ptr_rupld="";
    $ptr_pded="";
    $ptr_pupd="";
    $pl_rfirm="";
    $pl_ruplcd="";
    $pl_plded="";
    $pl_plupld="";
    $pl_aoat="";
    $upl_apvtl="";
  
   }
   else if($cls_cmp_cd ==""){
    $prv_rgfcd="";
    $prv_rupcd="";
    $prv_pdcd="";
    $prv_pdup="";
    $pro_rfirm="";
    $pro_rupldcd="";
    $pro_pded="";
    $pro_pupld="";
    $ptr_rof="";
    $ptr_rupld="";
    $ptr_pded="";
    $ptr_pupd="";
    $pl_rfirm="";
    $pl_ruplcd="";
    $pl_plded="";
    $pl_plupld="";
    $pl_aoat="";
    $upl_apvtl="";
    $lm_rfirm="";
    $lm_ruplcd="";
    $lm_lded="";
    $lm_ldupld="";
    $lm_aoa="";
    $updl_alm="";
   }

   $dt_incp_cd = mysqli_real_escape_string($con, $_POST['dt_incp_cd']);
   $age_cmp_cd = mysqli_real_escape_string($con, $_POST['age_cmp_cd']);
   $activ_cd = mysqli_real_escape_string($con, $_POST['activ_cd']);

   if($_POST['oldcmpf']!='' && $_FILES['cmpprf_cd']['name']== FALSE){ // For Comapany Profile
    $cmpprf_cd = $_POST['oldcmpf']; // old value
    }
    else if($_FILES['cmpprf_cd']['name'] !='') {    
    $scpfpupag = pathinfo($_FILES['cmpprf_cd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $upcfagext = pathinfo($_FILES['cmpprf_cd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $cmpprf_cd = $scpfpupag.'-'.time().'.'.$upcfagext;
    move_uploaded_file($_FILES["cmpprf_cd"]["tmp_name"], 'uploads/jvclient/companyd/'.$cmpprf_cd);
    } else{
      $cmpprf_cd="";
    }

   $cmplnk_cd = mysqli_real_escape_string($con, $_POST['cmplnk_cd']);  
    if($_POST['olduppan']!='' && $_FILES['uppan_cd']['name']== FALSE){ //For Pan
    $uppan_cd = $_POST['olduppan']; // old value
    }
    else if($_FILES['uppan_cd']['name'] !='') {    
    $spanupag = pathinfo($_FILES['uppan_cd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $upangext = pathinfo($_FILES['uppan_cd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $uppan_cd = $spanupag.'-'.time().'.'.$upangext;
    move_uploaded_file($_FILES["uppan_cd"]["tmp_name"], 'uploads/jvclient/companyd/'.$uppan_cd);
    }
    else{
      $uppan_cd='';
    }

   if($_POST['oldupmsme_cd']!='' && $_FILES['upmsme_cd']['name']== FALSE){ //For MSME
    $upmsme_cd = $_POST['oldupmsme_cd']; // old value
    }
    else if($_FILES['upmsme_cd']['name'] !='') {    
    $smseupag = pathinfo($_FILES['upmsme_cd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $upmsagext = pathinfo($_FILES['upmsme_cd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $upmsme_cd = $smseupag.'-'.time().'.'.$upmsagext;
    move_uploaded_file($_FILES["upmsme_cd"]["tmp_name"], 'uploads/jvclient/companyd/'.$upmsme_cd);
    }else{
      $upmsme_cd="";
    }

    if($_POST['oldupgst_cd']!='' && $_FILES['upgst_cd']['name']== FALSE){ //For GST
    $upgst_cd = $_POST['oldupgst_cd']; // old value
    }
    else if($_FILES['upgst_cd']['name'] != '') {    
    $sgupag = pathinfo($_FILES['upgst_cd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $upgsagext = pathinfo($_FILES['upgst_cd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $upgst_cd = $sgupag.'-'.time().'.'.$upgsagext;
    move_uploaded_file($_FILES["upgst_cd"]["tmp_name"], 'uploads/jvclient/companyd/'.$upgst_cd);
    } else{
      $upgst_cd="";
    }

    if($_POST['oldupcntlis_cd']!='' && $_FILES['upcntlis_cd']['name']== FALSE){ //For Contractor Licence
    $upcntlis_cd = $_POST['oldupcntlis_cd']; // old value
    }
    else if($_FILES['upcntlis_cd']['name'] !='') {    
    $sclupag = pathinfo($_FILES['upcntlis_cd']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $upcntagext = pathinfo($_FILES['upcntlis_cd']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $upcntlis_cd = $sclupag.'-'.time().'.'.$upcntagext;
    move_uploaded_file($_FILES["upcntlis_cd"]["tmp_name"], 'uploads/jvclient/companyd/'.$upcntlis_cd);
    }
    else{
      $upcntlis_cd="";
    }
  $litigh_cd = mysqli_real_escape_string($con, $_POST['litigh_cd']); 

    $updcmpqry = "UPDATE `tend_jv_client_company_dtls` SET `cin_cd`='$cin_cd',`cmpnm_cd`='$cmpnm_cd',`cmpst_cd`='$cmpst_cd',`roc_cd`='$roc_cd',`rgstno_cd`='$rgstno_cd',`cmpnyct_cd`='$cmpnyct_cd',`cmp_subct_cd`='$cmp_subct_cd',`cls_cmp_cd`='$cls_cmp_cd',`prv_rgfcd`='$prv_rgfcd',`prv_rupcd`='$prv_rupcd',`prv_pdcd`='$prv_pdcd',`prv_pdup`='$prv_pdup',`pro_rfirm`='$pro_rfirm',`pro_rupldcd`='$pro_rupldcd',`pro_pded`='$pro_pded',`pro_pupld`='$pro_pupld',`ptr_rof`='$ptr_rof',`ptr_rupld`='$ptr_rupld',`ptr_pded`='$ptr_pded',`ptr_pupd`='$ptr_pupd',`pl_rfirm`='$pl_rfirm',`pl_ruplcd`='$pl_ruplcd',`pl_plded`='$pl_plded',`pl_plupld`='$pl_plupld',`pl_aoat`='$pl_aoat',`upl_apvtl`='$upl_apvtl',`lm_rfirm`='$lm_rfirm',`lm_ruplcd`='$lm_ruplcd',`lm_lded`='$lm_lded',`lm_ldupld`='$lm_ldupld',`lm_aoa`='$lm_aoa',`updl_alm`='$updl_alm',`dt_incp_cd`='$dt_incp_cd',`age_cmp_cd`='$age_cmp_cd',`activ_cd`='$activ_cd',`cmpprf_cd`='$cmpprf_cd',`cmplnk_cd`='$cmplnk_cd',`uppan_cd`='$uppan_cd',`upmsme_cd`='$upmsme_cd',`upgst_cd`='$upgst_cd',`upcntlis_cd`='$upcntlis_cd',`litigh_cd`='$litigh_cd' WHERE `basic_id`=".$id;

    $updcmpsql = mysqli_query($con, $updcmpqry);
//Update of  Jv Selection Company detail main table

    $slctmd = mysqli_query($con, "SELECT * FROM `tend_jv_client_finalsmnp` WHERE `srch_id`='$sid' AND `select_id`='$id'");
    $fetmmid= mysqli_fetch_object( $slctmd);

    $mmp_id=$fetmmid->mnpm_id;

$updmnd= mysqli_query($con, "UPDATE `tend_jv_client_finalsmnp` SET `clscmp`='$cls_cmp_cd',`p_rupld`='$prv_rupcd',`p_pupld`='$prv_pdup',`pro_uplds`='$pro_rupldcd',`pro_pupds`='$pro_pupld',`ptr_rupds`='$ptr_rupld',`ptr_pupds`='$ptr_pupd',`pl_rups`='$pl_ruplcd',`pl_mupd`='$pl_plupld',`pl_aupd`='$upl_apvtl',`lm_rupls`='$lm_ruplcd',`lm_mupls`='$lm_ldupld',`lm_aupls`='$updl_alm',`cprf_upls`='$cmpprf_cd',`pan_upls`='$uppan_cd',`msme_upls`='$upmsme_cd',`gst_upls`='$upgst_cd',`cnts_upls`='$upcntlis_cd' WHERE `srch_id` = '$sid' AND `select_id`='$id' AND `mnpm_id`='$mmp_id'");


 //End Of Jv selection's  Company Details
     if ($updcmpsql) {

      // For Litigation History   
        $cntlth = count($_POST['cmp_deptm']);
        
        for($j = 0; $j < $cntlth; $j++) {
   
         if(isset($_POST['apnth_id'][$j])) {
           if($litigh_cd == "Yes"){
           $cmp_deptm =  mysqli_real_escape_string($con, $_POST['cmp_deptm'][$j]);
           $apnth_id= mysqli_real_escape_string($con, $_POST['apnth_id'] [$j]);
           $ltg_form = $_POST['ltg_form'][$j];
           $ltg_to= $_POST['ltg_to'][$j]; 
         
         

          $vndsins = mysqli_query($con, "UPDATE `tend_jv_client_cmp_ligttnhist` SET `cmp_deptm`='$cmp_deptm',`ltg_form`='$ltg_form',`ltg_to`='$ltg_to' WHERE `id`='$apnth_id'");
             }
             else{
            $slltn = mysqli_query($con, "SELECT * FROM tend_jv_client_company_dtls WHERE `basic_id`='$id' AND `status`='1' "); 
            $fetchltn = mysqli_fetch_object($slltn);
            $cmp_id =  $fetchltn->id;

            $dtap=mysqli_query($con, "DELETE FROM `tend_jv_client_cmp_ligttnhist` WHERE `cmp_id`='$cmp_id'");
             }

            }
          else{
       if($litigh_cd == "Yes"){
           $cmp_deptm =  mysqli_real_escape_string($con, $_POST['cmp_deptm'][$j]);
           $ltg_form = $_POST['ltg_form'][$j];
           $ltg_to= $_POST['ltg_to'][$j]; 
           $slltn = mysqli_query($con, "SELECT * FROM tend_jv_client_company_dtls WHERE `basic_id`='$id' AND `status`='1' ");
           
            $fetchltn = mysqli_fetch_object($slltn);
            $cmp_id =  $fetchltn->id;
            $litigation_by= $_SESSION['ERP_SESS_ID'];     
            $litigation_on = date('Y-m-d H:i:s'); 
         


       $insqryad = mysqli_query($con, "INSERT INTO `tend_jv_client_cmp_ligttnhist`( `cmp_id`, `cmp_deptm`, `ltg_form`, `ltg_to`, `litigation_by`, `litigation_on`, `status`) VALUES ('$cmp_id','$cmp_deptm','$ltg_form','$ltg_to','$litigation_by','$litigation_on','1')");
           } 

     
          }
         
        }
// Litigation History 

  //Other Attachments
        $cntotha = count($_POST['othename']);
        
        for($j = 0; $j < $cntotha; $j++) {

         if(isset($_POST['apoth_id'][$j])){

           $othename =  mysqli_real_escape_string($con, $_POST['othename'][$j]);
           $apoth_id= mysqli_real_escape_string($con, $_POST['apoth_id'] [$j]);
          if($_FILES['upldothr']['name'][$j]=='') //For File update with existing value
          
          {
            $docs = $_POST['upldothr_u'][$j]; // hidden value
          }
          else{
            $flnm = pathinfo($_FILES['upldothr']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
              $extn = pathinfo($_FILES['upldothr']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$j.'.'.$extn;
              $movefl = move_uploaded_file($_FILES["upldothr"]["tmp_name"][$j], 'uploads/jvclient/cmpotherup/'.$docs);
          }
            $upcoth = mysqli_query($con, "UPDATE `tend_jv_client_company_otherinf` SET `othename`='$othename',`upldothr`='$docs' WHERE `id`='$apoth_id'");

            //update For Jv Selections Other Attachments

            $upjsoth = mysqli_query($con, "UPDATE `tend_jv_client_finalscothi` SET `othernm`='$othename',`othruplds`='$docs' WHERE `srch_id`='$sid' AND `select_id`='$id' AND `coth_id`='$apoth_id'");

            //End Of JV selection 


        }
          else{

            if($_POST['othename'][$j] !=''){

           $othename =  mysqli_real_escape_string($con, $_POST['othename'][$j]);
         
            if($_FILES['upldothr']['name'][$j]!='') { // for new file insert with previous data exist
              $flnm = pathinfo($_FILES['upldothr']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
              $extn = pathinfo($_FILES['upldothr']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$j.'.'.$extn;
              $movefl = move_uploaded_file($_FILES["upldothr"]["tmp_name"][$j], 'uploads/jvclient/cmpotherup/'.$docs);
      
            }

            else {
              $docs = '';
            }

           $slothi = mysqli_query($con, "SELECT * FROM tend_jv_client_company_dtls WHERE `basic_id`='$id' AND `status`='1'");
       
            $fetchothi = mysqli_fetch_object($slothi);
            $cmp_id =  $fetchothi->id;
            $create_by= $_SESSION['ERP_SESS_ID'];     
            $create_on = date('Y-m-d H:i:s');  

       $insqryota = mysqli_query($con, "INSERT INTO `tend_jv_client_company_otherinf`(`cmpy_id`, `othename`, `upldothr`, `create_by`, `create_on`, `status`) VALUES ('$cmp_id','$othename','$docs','$create_by','$create_on','1')");

       //JV Selections Other Attachments
      $last_idco=mysqli_insert_id($con);
     

        $instcoth= mysqli_query($con, "INSERT INTO `tend_jv_client_finalscothi` (`srch_id`,`select_id`,`coth_id`,`othernm`,`othruplds`,`created_by`,`created_on`,`status`) VALUES('$sid','$id','$last_idco','$othename','$docs','$create_by','$create_on','1')");

       //End Of JV selection Other Attachments

           }
          }
         
        }
       //Other Attachments 
      $msg = "<p style='color:#1578a5;'><strong>Company Details Update Successfully</strong></p>";

     } else{
    $msg = "<p style='color:#c40e0e;'><strong>Company Details can't be Update or Similar data already exist</strong></p>";
  }
}
//End Of Company Details Update
  ?>
  <?php
//Upadate Of Manpower Details
if(isset($_POST['upusermnpwe'])){

   $bid=$_GET['basic_id'];
    $sid= $_GET['srch_id'];

   $skld_lb = mysqli_real_escape_string($con, $_POST['skld_lb']);
   $non_skl = mysqli_real_escape_string($con, $_POST['non_skl']);
   $ofic_staf= mysqli_real_escape_string($con, $_POST['ofic_staf']);
   $fild_staf= mysqli_real_escape_string($con, $_POST['fild_staf']);
  


    $updcmpqry = "UPDATE `tend_jv_client_manpower_dtls` SET `skld_lb`='$skld_lb',`non_skl`='$non_skl',`ofic_staf`='$ofic_staf',`fild_staf`='$fild_staf' WHERE `basic_id`=".$bid;

    $updcmpsql = mysqli_query($con, $updcmpqry);
     if ($updcmpsql) {

      $cnttpra = count($_POST['name_md']);
      

     for($j = 0; $j < $cnttpra; $j++) {

       if(isset($_POST['apnd_id'][$j])) {
        
         $name_md =  mysqli_real_escape_string($con, $_POST['name_md'][$j]);
         $apnd_id= mysqli_real_escape_string($con, $_POST['apnd_id'] [$j]);
         $desgnt_md =  mysqli_real_escape_string($con, $_POST['desgnt_md'][$j]);
         $exp_mn =  mysqli_real_escape_string($con, $_POST['exp_mn'][$j]);
         $cnt_md =  mysqli_real_escape_string($con, $_POST['cnt_md'][$j]);  
         $altcnt_md =  mysqli_real_escape_string($con, $_POST['altcnt_md'][$j]); 
         $email_md = mysqli_real_escape_string($con, $_POST['email_md'][$j]);
          if($_FILES['md_upld']['name'][$j]=='') //For File update with existing value
          
          {
            $mpdocs = $_POST['md_upld_u'][$j]; // hidden value
          }
          else{
            
            $flexpnm = pathinfo($_FILES['md_upld']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
            $exeptn = pathinfo($_FILES['md_upld']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
            $mpdocs = $flexpnm.'-'.date("dmY").$j.'.'.$exeptn;
            $movefl = move_uploaded_file($_FILES["md_upld"]["tmp_name"][$j], 'uploads/jvclient/manpwerup/'.$mpdocs);
          }
         
      $vndsins = mysqli_query($con, "UPDATE `tend_jv_mnpr_apnd` SET `name_md`='$name_md',`desgnt_md`='$desgnt_md',`exp_mn`='$exp_mn',`cnt_md`='$cnt_md',`altcnt_md`='$altcnt_md',`email_md`='$email_md',`md_upld`='$mpdocs' WHERE `id`='$apnd_id'");
      // Update of JV selections Manpower Details

       $updmndap= mysqli_query($con, "UPDATE `tend_jv_cllient_finalsmndtl` SET `mpdname`='$name_md',`mpdesgn`='$desgnt_md',`mnpd_upld`='$mpdocs' WHERE `srch_id`='$sid' AND `mselect_id`='$bid' AND `mnpw_id`='$apnd_id'");

      //End Of JV selection Manapower Details
     
        }
        else{

          if($_POST['name_md'][$j] !=''){

         $name_md =  mysqli_real_escape_string($con, $_POST['name_md'][$j]);
         $desgnt_md =  mysqli_real_escape_string($con, $_POST['desgnt_md'][$j]);
         $exp_mn =  mysqli_real_escape_string($con, $_POST['exp_mn'][$j]);
         $cnt_md =  mysqli_real_escape_string($con, $_POST['cnt_md'][$j]);  
         $altcnt_md =  mysqli_real_escape_string($con, $_POST['altcnt_md'][$j]); 
         $email_md = mysqli_real_escape_string($con, $_POST['email_md'][$j]);
          if($_FILES['md_upld']['name'][$j]!='') { // for new file insert with previous data exist
              $flexpnm = pathinfo($_FILES['md_upld']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
            $exeptn = pathinfo($_FILES['md_upld']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
            $mpdocs = $flexpnm.'-'.date("dmY").$j.'.'.$exeptn;
            $movefl = move_uploaded_file($_FILES["md_upld"]["tmp_name"][$j], 'uploads/jvclient/manpwerup/'.$mpdocs);
      
            }

            else {
              $mpdocs = '';
            }
         $data_1 = mysqli_query($con,"SELECT * FROM tend_jv_client_manpower_dtls WHERE  basic_id ='$bid'");
          $fetch_d = mysqli_fetch_object($data_1);
          $mdd_id =  $fetch_d->id;

          $mpdetails_by= $_SESSION['ERP_SESS_ID'];     
          $mpdetails_on = date('Y-m-d H:i:s');   

    $insqry = mysqli_query($con, "INSERT INTO `tend_jv_mnpr_apnd` (`md_id`,`name_md`,`desgnt_md`,`exp_mn`,`cnt_md`,`altcnt_md`,`email_md`,`md_upld`,`create_on`,`created_by`,`status`) VALUES ('$mdd_id','$name_md', '$desgnt_md','$exp_mn','$cnt_md','$altcnt_md','$email_md','$mpdocs','$mpdetails_on','$mpdetails_by','1')");

    // insert For JV selection Man power Table
 
    $last_idmn=mysqli_insert_id($con);

    $insrmnpd= mysqli_query($con, "INSERT INTO `tend_jv_cllient_finalsmndtl`(`srch_id`, `mselect_id`,`mnpw_id`,`mpdname`,`mpdesgn`, `mnpd_upld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$bid','$last_idmn','$name_md','$desgnt_md','$mpdocs','$mpdetails_by','$mpdetails_on','1')");

   //End Of Manpower Details

          }
   
        }
       
      }


      $msg = "<p style='color:#1578a5;'><strong>Manpower Details Update Successfully</strong></p>";

     } else{
    $msg = "<p style='color:#c40e0e;'><strong>Manpower Details can't be Update or Similar data already exist</strong></p>";
  }
}
//End Of Manpower Details Update
  ?> 
  <?php 
if(isset($_POST['upusercred'])){

   $bid=$_GET['basic_id'];

    $sid= $_GET['srch_id'];
  
     $cntcrdd = count($_POST['sgm_crd']);
      
     for($j = 0; $j < $cntcrdd; $j++) {

            if(isset($_POST['apcrd_id'][$j])) {
         $sgm_crd =  mysqli_real_escape_string($con, $_POST['sgm_crd'][$j]);
         $apcrd_id= mysqli_real_escape_string($con, $_POST['apcrd_id'] [$j]);
         $dept_crd =  mysqli_real_escape_string($con, $_POST['dept_crd'][$j]);
         $state_crd =  mysqli_real_escape_string($con, $_POST['state_crd'][$j]);  
         $caty_crd =  mysqli_real_escape_string($con, $_POST['caty_crd'][$j]); 
         $tech_usd = mysqli_real_escape_string($con, $_POST['tech_usd'][$j]);
         $cntval= mysqli_real_escape_string($con, $_POST['cntval'][$j]);
         
          if($_FILES['upexpcrt']['name'][$j]=='') //For File update with existing value
          {
            $docexs = $_POST['upexpcrt_u'][$j]; // hidden value
          }
          else{
           $flenm = pathinfo($_FILES['upexpcrt']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
          $exetn = pathinfo($_FILES['upexpcrt']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
          $docexs = $flenm.'-'.date("dmY").$j.'.'.$exetn;
          $movefl = move_uploaded_file($_FILES["upexpcrt"]["tmp_name"][$j], 'uploads/jvclient/expcert/'.$docexs);
            
          }

          if($_FILES['upwrkod']['name'][$j]=='') //For File update with existing value
          {
            $docwsu = $_POST['upwrkod_u'][$j]; // hidden value
          }
          else{
          
          $flwnmu = pathinfo($_FILES['upwrkod']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
          $exwtnu = pathinfo($_FILES['upwrkod']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
          $docwsu = $flwnmu.'-'.date("dmY").$j.'.'.$exwtnu;
          $movefl = move_uploaded_file($_FILES["upwrkod"]["tmp_name"][$j], 'uploads/jvclient/workorder/'.$docwsu);
          }
         
       $vndsins = mysqli_query($con, "UPDATE `tend_jv_client_credential_apndetails` SET `basic_id`='$bid',`sgm_crd`='$sgm_crd',`dept_crd`='$dept_crd',`state_crd`='$state_crd',`caty_crd`='$caty_crd',`tech_usd`='$tech_usd',`cntval`='$cntval',`expcrt`='$docexs',`wrkod`='$docwsu' WHERE `id`='$apcrd_id'");

       //Update of JV selection Credential Details
    
    $updjcr= mysqli_query($con, "UPDATE `tend_jv_client_finalscrdtl` SET `csegment`='$sgm_crd',`expupld`='$docexs',`wrkupld`='$docwsu' WHERE `srch_id`='$sid' AND `select_id`='$bid' AND `crdt_id`='$apcrd_id'");

 //End Of Credential Details
        }
                else{
             if($_POST['sgm_crd'][$j] !=''){

         $sgm_crd =  mysqli_real_escape_string($con, $_POST['sgm_crd'][$j]);
         $dept_crd =  mysqli_real_escape_string($con, $_POST['dept_crd'][$j]);
         $state_crd =  mysqli_real_escape_string($con, $_POST['state_crd'][$j]);  
         $caty_crd =  mysqli_real_escape_string($con, $_POST['caty_crd'][$j]); 
         $tech_usd = mysqli_real_escape_string($con, $_POST['tech_usd'][$j]);
         $cntval= mysqli_real_escape_string($con, $_POST['cntval'][$j]);
          if ($_FILES['upexpcrt']['name'][$j] != "") { 

          $flenm = pathinfo($_FILES['upexpcrt']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
          $exetn = pathinfo($_FILES['upexpcrt']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
          $doces = $flenm.'-'.date("dmY").$j.'.'.$exetn;
          $movefl = move_uploaded_file($_FILES["upexpcrt"]["tmp_name"][$j], 'uploads/jvclient/expcert/'.$doces);
            }

            else {
              $doces = "";
            }
          if ($_FILES['upwrkod']['name'][$j] != "") { 
          $flwnm = pathinfo($_FILES['upwrkod']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
          $exwtn = pathinfo($_FILES['upwrkod']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
          $docws = $flwnm.'-'.date("dmY").$j.'.'.$exwtn;
          $movefl = move_uploaded_file($_FILES["upwrkod"]["tmp_name"][$j], 'uploads/jvclient/workorder/'.$docws);
            }

            else {
              $docws = "";
            } 
          $cdetails_by= $_SESSION['ERP_SESS_ID'];     
          $cdetails_on = date('Y-m-d H:i:s');     
       $insqry = mysqli_query($con, "INSERT INTO `tend_jv_client_credential_apndetails`(`basic_id`, `sgm_crd`, `dept_crd`, `state_crd`, `caty_crd`, `tech_usd`, `cntval`, `expcrt`, `wrkod`, `details_by`, `create_on`, `status`) VALUES ('$bid','$sgm_crd','$dept_crd','$state_crd','$caty_crd','$tech_usd','$cntval','$doces','$docws','$cdetails_by','$cdetails_on','1')");

// Start Of Jv Selections Credential Details

        $last_idcrd=mysqli_insert_id($con);

        $insrtcrd= mysqli_query($con, "INSERT INTO `tend_jv_client_finalscrdtl`(`srch_id`, `select_id`,`crdt_id`,`csegment`, `expupld`, `wrkupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$bid','$last_idcrd','$sgm_crd','$doces','$docws','$cdetails_by','$cdetails_on','1')");

    //End Of jv selections Credential Details
           }
   
          }
        }
if(isset($_POST['upusercred'])){

  $msg = "<p style='color:#1578a5;'><strong>Credential Details Update Successfully</strong></p>";
    } else{
  $msg = "<p style='color:#c40e0e;'><strong>Credential Details can't be Update or Similar data already exist</strong></p>";
    }  
   
}

  ?> 
<?php
  if(isset($_POST['upuserfincd'])){

  $id= $_GET['basic_id'];

$sid= $_GET['srch_id'];

    //Balance Sheet
        $cntbls = count($_POST['bls_finyr']);
        
        for($j = 0; $j < $cntbls; $j++) {

         if(isset($_POST['apndbl_id'][$j])){

           $bls_finyr =  mysqli_real_escape_string($con, $_POST['bls_finyr'][$j]);
           $apndbl_id= mysqli_real_escape_string($con, $_POST['apndbl_id'][$j]);
          if($_FILES['upbls_att']['name'][$j]=='') //For File update with existing value
          {
            $docsb = $_POST['upbls_att_u'][$j]; // hidden value
          }
          else{
          $flbnm = pathinfo($_FILES['upbls_att']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
          $extnb = pathinfo($_FILES['upbls_att']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
          $docsb = $flbnm.'-'.date("dmY").$j.'.'.$extnb;
          $movefl = move_uploaded_file($_FILES["upbls_att"]["tmp_name"][$j], 'uploads/jvclient/balancesht/'.$docsb);
          }

            $upfbal = mysqli_query($con, "UPDATE `tend_jv_client_fbalancesht` SET `bls_finyr`='$bls_finyr',`bls_att`='$docsb' WHERE `id`='$apndbl_id'");

          //Update For JV selection Balance Sheet

          $updjbs= mysqli_query($con, "UPDATE `tend_jv_client_finalsbals` SET `blns_year`='$bls_finyr',`balsupld`='$docsb' WHERE `srch_id`='$sid' AND `select_id`='$id' AND `fbls_id`='$apndbl_id'");

          // End  Balance Sheet
           


        }
          else{

            if($_POST['bls_finyr'][$j] !=''){

           $bls_finyr =  mysqli_real_escape_string($con, $_POST['bls_finyr'][$j]);
            if($_FILES['upbls_att']['name'][$j]!='') { // for new file insert with previous data exist
                $flbnm = pathinfo($_FILES['upbls_att']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
                $extnb = pathinfo($_FILES['upbls_att']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
                $docsb = $flbnm.'-'.date("dmY").$j.'.'.$extnb;
                $movefl = move_uploaded_file($_FILES["upbls_att"]["tmp_name"][$j], 'uploads/jvclient/balancesht/'.$docsb);
            }

            else {
              $docsb = '';
            }

            $create_on = date('Y-m-d H:i:s'); 
            $create_by= $_SESSION['ERP_SESS_ID'];     
             

       $insbls = mysqli_query($con, "INSERT INTO `tend_jv_client_fbalancesht`(`basic_id`, `bls_finyr`, `bls_att`, `balance_dtl_on`, `balance_dtl_by`, `status`) VALUES ('$id','$bls_finyr','$docsb','$create_on','$create_by','1')");

       //Jv Selection Balance Sheet
       
      $last_idbls= mysqli_insert_id($con);

        $instbls= mysqli_query($con, "INSERT INTO `tend_jv_client_finalsbals`(`srch_id`, `select_id`,`fbls_id`, `blns_year`, `balsupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$id','$last_idbls','$bls_finyr','$docsb','$create_by','$create_on','1')");

       //End Of Jv Selection Balance Sheet
    
           }
     
          }
         
        }
       //End Balance Sheet
      //Income Task Return
          $cntitr = count($_POST['itr_finyr']);
        
        for($j = 0; $j < $cntitr; $j++) {

         if(isset($_POST['apndir_id'][$j])){

           $itr_finyr =  mysqli_real_escape_string($con, $_POST['itr_finyr'][$j]);
           $apndir_id= mysqli_real_escape_string($con, $_POST['apndir_id'] [$j]);
          if($_FILES['upitr_att']['name'][$j]=='') //For File update with existing value
          {
            $docsi = $_POST['upitr_att_u'][$j]; // hidden value
          }
          else{
          $flinm = pathinfo($_FILES['upitr_att']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
          $extni = pathinfo($_FILES['upitr_att']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
          $docsi = $flinm.'-'.date("dmY").$j.'.'.$extni;
          $movefl = move_uploaded_file($_FILES["upitr_att"]["tmp_name"][$j], 'uploads/jvclient/incometasks/'.$docsi);
          }
            $upfinct = mysqli_query($con, "UPDATE `tend_jv_client_fincometaskr` SET `itr_finyr`='$itr_finyr',`itr_att`='$docsi' WHERE `id`='$apndir_id'");

            //JV Selection Income Task Return

            $updtint = mysqli_query($con, "UPDATE `tend_jv_client_finalsincomt` SET `inctskyr`='$itr_finyr',`inctskupld`='$docsi' WHERE `srch_id`='$sid' AND `select_id`='$id' AND `finct_id`='$apndir_id'");

            //End Income Task Return
          

        }
          else{

            if($_POST['itr_finyr'][$j] !=''){

            $itr_finyr =  mysqli_real_escape_string($con, $_POST['itr_finyr'][$j]);
            if($_FILES['upitr_att']['name'][$j]!='') { // for new file insert with previous data exist
              $flinm = pathinfo($_FILES['upitr_att']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
              $extni = pathinfo($_FILES['upitr_att']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
              $docsi = $flinm.'-'.date("dmY").$j.'.'.$extni;
              $movefl = move_uploaded_file($_FILES["upitr_att"]["tmp_name"][$j], 'uploads/jvclient/incometasks/'.$docsi);
            }

            else {
              $docsi = '';
            }

            $create_on = date('Y-m-d H:i:s');  

            $create_by= $_SESSION['ERP_SESS_ID'];     
          
      $insintr = mysqli_query($con, "INSERT INTO `tend_jv_client_fincometaskr`(`basic_id`, `itr_finyr`, `itr_att`, `create_on`, `create_by`, `status`) VALUES ('$id','$itr_finyr','$docsi','$create_on','$create_by','1')");

      //Jv Selection Income Task Return

     $last_idinc= mysqli_insert_id($con);

       $institask= mysqli_query($con, "INSERT INTO `tend_jv_client_finalsincomt`(`srch_id`, `select_id`,`finct_id`,`inctskyr`, `inctskupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$id','$last_idinc','$itr_finyr','$docsi','$create_by','$create_on','1')");

      //End Of Income Task Return
       
            }
     
          }
         
        }
      // End Income Task Return 

        //Credit Limit
        $cntcrdl = count($_POST['crd_finyr']);
        
        for($j = 0; $j < $cntcrdl; $j++) {

         if(isset($_POST['apndcl_id'][$j])){

           $crd_finyr =  mysqli_real_escape_string($con, $_POST['crd_finyr'][$j]);
           $apndcl_id= mysqli_real_escape_string($con, $_POST['apndcl_id'] [$j]);
          if($_FILES['upcrd_att']['name'][$j]=='') //For File update with existing value
          {
            $docscr = $_POST['upcrd_att_u'][$j]; // hidden value
          }
          else{
          $flcrnm = pathinfo($_FILES['upcrd_att']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
          $extncr = pathinfo($_FILES['upcrd_att']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
          $docscr = $flcrnm.'-'.date("dmY").$j.'.'.$extncr;
          $movefl = move_uploaded_file($_FILES["upcrd_att"]["tmp_name"][$j], 'uploads/jvclient/creditlimit/'.$docscr);
          }
            $upfbal = mysqli_query($con, "UPDATE `tend_jv_client_fcredit_limit` SET `crd_finyr`='$crd_finyr',`crd_att`='$docscr' WHERE `id`='$apndcl_id'");

            //Update Of JV selection Credit Limit

            $updtjc=mysqli_query($con, "UPDATE `tend_jv_client_finalscreditl` SET `clmtyear`='$crd_finyr',`crdlimup`='$docscr' WHERE `srch_id`='$sid' AND `select_id`='$id' AND `clm_id`='$apndcl_id'");

            //End Of Credit Limit
         }
          else{
             if($_POST['crd_finyr'][$j] !=''){
             $crd_finyr =  mysqli_real_escape_string($con, $_POST['crd_finyr'][$j]);
            if($_FILES['upcrd_att']['name'][$j]!='') { // for new file insert with previous data exist
              $flcrnm = pathinfo($_FILES['upcrd_att']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
              $extncr = pathinfo($_FILES['upcrd_att']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
              $docscr = $flcrnm.'-'.date("dmY").$j.'.'.$extncr;
              $movefl = move_uploaded_file($_FILES["upcrd_att"]["tmp_name"][$j], 'uploads/jvclient/creditlimit/'.$docscr);
            }

            else {
              $docscr = '';
            }

            $create_on = date('Y-m-d H:i:s');
            $create_by= $_SESSION['ERP_SESS_ID'];     
              

        $inscrl = mysqli_query($con, "INSERT INTO `tend_jv_client_fcredit_limit`(`basic_id`, `crd_finyr`, `crd_att`, `create_on`, `create_by`, `status`) VALUES ('$id','$crd_finyr','$docscr','$create_on','$create_by','1')");

        //JV Selections Credit Limit

     $last_idcrl= mysqli_insert_id($con);

        $insrcl= mysqli_query($con, "INSERT INTO `tend_jv_client_finalscreditl`(`srch_id`, `select_id`,`clm_id`,`clmtyear`, `crdlimup`, `created_by`, `created_on`, `status`) VALUES ('$sid','$id','$last_idcrl','$crd_finyr','$docscr','$create_by','$create_on','1')");

        //End Of Credit Limit
           }
     
          }
         
        }   
       //End Credit Limit

     //Cash Credit Limit
        $cntccrdl = count($_POST['ccl_finyr']);
        
        for($j = 0; $j < $cntccrdl; $j++) {

         if(isset($_POST['apndccl_id'][$j])){

           $ccl_finyr =  mysqli_real_escape_string($con, $_POST['ccl_finyr'][$j]);
           $apndccl_id= mysqli_real_escape_string($con, $_POST['apndccl_id'] [$j]);
          if($_FILES['upccl_att']['name'][$j]=='') //For File update with existing value
          {
            $docscc = $_POST['upccl_att_u'][$j]; // hidden value
          } 
          else{
            $flccnm = pathinfo($_FILES['upccl_att']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
            $extncc = pathinfo($_FILES['upccl_att']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
            $docscc = $flccnm.'-'.date("dmY").$j.'.'.$extncc;
            $movefl = move_uploaded_file($_FILES["upccl_att"]["tmp_name"][$j], 'uploads/jvclient/cashcrdlim/'.$docscc);
          }
            $upfbal = mysqli_query($con, "UPDATE `tend_jv_client_fin_cashclimit` SET `ccl_finyr`='$ccl_finyr',`ccl_att`='$docscc' WHERE `id`='$apndccl_id'");


            //Update For JV Selection Cash Credit Limit
      
      $updtjccl= mysqli_query($con, "UPDATE `tend_jv_client_finalscshclm` SET `cshlmyear`='$ccl_finyr',`ccrdlupl`='$docscc' WHERE `srch_id`='$sid' AND `select_id`='$id' AND `cshlm_id`='$apndccl_id'");

            //End Of Cash Credit Limit
          

         }
          else{
            if($_POST['ccl_finyr'][$j] !=''){
             $ccl_finyr =  mysqli_real_escape_string($con, $_POST['ccl_finyr'][$j]);
            
            if($_FILES['upccl_att']['name'][$j]!='') { // for new file insert with previous data exist
              $flccnm = pathinfo($_FILES['upccl_att']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
              $extncc = pathinfo($_FILES['upccl_att']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
              $docscc = $flccnm.'-'.date("dmY").$j.'.'.$extncc;
              $movefl = move_uploaded_file($_FILES["upccl_att"]["tmp_name"][$j], 'uploads/jvclient/cashcrdlim/'.$docscc);
            }

            else {
              $docscc = '';
            }

            $create_on = date('Y-m-d H:i:s');  
            $create_by= $_SESSION['ERP_SESS_ID'];     
           
        $insccl = mysqli_query($con, "INSERT INTO `tend_jv_client_fin_cashclimit`(`basic_id`, `ccl_finyr`, `ccl_att`, `create_on`, `create_by`, `status`) VALUES ('$id','$ccl_finyr','$docscc','$create_on','$create_by','1')");

        //JV Selection Cash Credit Limit

        $last_idcshcl = mysqli_insert_id($con);
             
          $insrccl= mysqli_query($con, "INSERT INTO `tend_jv_client_finalscshclm`(`srch_id`, `select_id`,`cshlm_id`,`cshlmyear`, `ccrdlupl`, `created_by`, `created_on`, `status`) VALUES ('$sid','$id','$last_idcshcl','$ccl_finyr','$docscc','$create_by', '$create_on','1')");

        //End Of Cash Credit Limit
        
            }
     
          }
         
        }  
     // End Cash Credit Limit 

     //Sovency Certificate Limit
         $cntscl = count($_POST['scl_finyr']);
        
        for($j = 0; $j < $cntscl; $j++) {

         if(isset($_POST['apndscl_id'][$j])){

           $scl_finyr =  mysqli_real_escape_string($con, $_POST['scl_finyr'][$j]);
           $apndscl_id= mysqli_real_escape_string($con, $_POST['apndscl_id'] [$j]);
          if($_FILES['upscl_att']['name'][$j]=='') //For File update with existing value
          {
            $docscl = $_POST['upscl_att_u'][$j]; // hidden value
          }
          else{
            $flscnm = pathinfo($_FILES['upscl_att']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
            $extnsl = pathinfo($_FILES['upscl_att']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
            $docscl = $flscnm.'-'.date("dmY").$j.'.'.$extnsl;
            $movefl = move_uploaded_file($_FILES["upscl_att"]["tmp_name"][$j], 'uploads/jvclient/sovencycert/'.$docscl);
          }
            $upfbal = mysqli_query($con, "UPDATE `tend_jv_client_sovency_certificate_limit` SET `scl_finyr`='$scl_finyr',`scl_att`='$docscl' WHERE `id`='$apndscl_id'");

            // Update For JV Selection Sovency Certificate Limit

            $updjsvl= mysqli_query($con, "UPDATE `tend_jv_client_finalsvcrtlm` SET `scvlyear`='$scl_finyr',`svclupld`='$docscl' WHERE `srch_id`='$sid' AND `select_id`='$id' AND `scvl_id`='$apndscl_id'");

            //End Sovency Certificate Limit
         

         }
          else{
            if($_POST['scl_finyr'][$j] !=''){
             $scl_finyr =  mysqli_real_escape_string($con, $_POST['scl_finyr'][$j]);
            
            if($_FILES['upscl_att']['name'][$j]!='') { // for new file insert with previous data exist
            $flscnm = pathinfo($_FILES['upscl_att']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
            $extnsl = pathinfo($_FILES['upscl_att']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
            $docscl = $flscnm.'-'.date("dmY").$j.'.'.$extnsl;
            $movefl = move_uploaded_file($_FILES["upscl_att"]["tmp_name"][$j], 'uploads/jvclient/sovencycert/'.$docscl);
            }

            else {
              $docscl = '';
            }

            $create_on = date('Y-m-d H:i:s'); 
            $create_by= $_SESSION['ERP_SESS_ID'];     
            

        $insbls = mysqli_query($con, "INSERT INTO `tend_jv_client_sovency_certificate_limit`(`basic_id`, `scl_finyr`, `scl_att`, `create_on`, `create_by`, `status`) VALUES ('$id','$scl_finyr','$docscl','$create_on','$create_by','1')");

        //Jv Selection Sovency Certificate Limit 

        $last_idscl= mysqli_insert_id($con);

         $insrtsvl= mysqli_query($con, "INSERT INTO `tend_jv_client_finalsvcrtlm`(`srch_id`, `select_id`,`scvl_id`,`scvlyear`, `svclupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$id','$last_idscl','$scl_finyr','$docscl','$create_by','$create_on','1')");

        //End Of Sovency Certificate Limit 
       
           }
     
          }
         
        }  
     //End Sovency Certificate Limit 

      //Turnover Summary Sheet
        $cntonv = count($_POST['tos_finyr']);
        
        for($j = 0; $j < $cntonv; $j++) {

         if(isset($_POST['apndtsv_id'][$j])){

           $tos_finyr =  mysqli_real_escape_string($con, $_POST['tos_finyr'][$j]);
           $apndtsv_id= mysqli_real_escape_string($con, $_POST['apndtsv_id'] [$j]);
          if($_FILES['uptos_att']['name'][$j]=='') //For File update with existing value
          {
            $docstos = $_POST['uptos_att_u'][$j]; // hidden value
          }
          else{
            $fltosnm = pathinfo($_FILES['uptos_att']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
            $extntos = pathinfo($_FILES['uptos_att']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
            $docstos = $fltosnm.'-'.date("dmY").$j.'.'.$extntos;
            $movefl = move_uploaded_file($_FILES["uptos_att"]["tmp_name"][$j], 'uploads/jvclient/turnovers/'.$docstos);
          }
            $upfbal = mysqli_query($con, "UPDATE `tend_jv_client_turnover_summary_sheet` SET `tos_finyr`='$tos_finyr',`tos_att`='$docstos' WHERE `id`='$apndtsv_id'");

            //Update For Jv selection Turnover Summary Sheet 

         $updtsh= mysqli_query($con, "UPDATE `tend_jv_client_finalsturnos` SET `tnsfyear`='$tos_finyr',`turnovupld`='$docstos' WHERE `srch_id`='$sid' AND `select_id`='$id' AND `tnvr_id`='$apndtsv_id'");

            //End Jv selection Turnover Summary Sheet 
            

         }
          else{
            if($_POST['tos_finyr'][$j] !=''){
             $tos_finyr =  mysqli_real_escape_string($con, $_POST['tos_finyr'][$j]);
              if($_FILES['uptos_att']['name'][$j]!='') { // for new file insert with previous data exist
              $fltosnm = pathinfo($_FILES['uptos_att']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
              $extntos = pathinfo($_FILES['uptos_att']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
              $docstos = $fltosnm.'-'.date("dmY").$j.'.'.$extntos;
              $movefl = move_uploaded_file($_FILES["uptos_att"]["tmp_name"][$j], 'uploads/jvclient/turnovers/'.$docstos);
            }

            else {
              $docstos = '';
            }

            $create_on = date('Y-m-d H:i:s');
            $create_by= $_SESSION['ERP_SESS_ID'];     
              

        $insbls = mysqli_query($con, "INSERT INTO `tend_jv_client_turnover_summary_sheet`(`basic_id`, `tos_finyr`, `tos_att`, `create_on`, `create_by`, `status`) VALUES ('$id','$tos_finyr','$docstos','$create_on','$create_by','1')");

        // Start Of Jv selection Turnover Summary Sheet 

        $last_idtss= mysqli_insert_id($con);
       
     $irturno= mysqli_query($con, "INSERT INTO `tend_jv_client_finalsturnos`(`srch_id`, `select_id`,`tnvr_id`, `tnsfyear`, `turnovupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$id','$last_idtss','$tos_finyr','$docstos','$create_by','$create_on','1')");

        //End Of Turnover Summary Sheet 

           }
     
          }
         
        } 
      //End Turnover Summary Sheet 

     //Net Worth
        $cntnwr = count($_POST['nw_finyr']);
        
        for($j = 0; $j < $cntnwr; $j++) {

         if(isset($_POST['apndnw_id'][$j])){

           $nw_finyr =  mysqli_real_escape_string($con, $_POST['nw_finyr'][$j]);
           $apndnw_id= mysqli_real_escape_string($con, $_POST['apndnw_id'] [$j]);
          if($_FILES['upnw_att']['name'][$j]=='') //For File update with existing value
          {
            $docsnw = $_POST['upnw_att_u'][$j]; // hidden value
          }
          else{
            $flnwnm = pathinfo($_FILES['upnw_att']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
            $extnw = pathinfo($_FILES['upnw_att']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
            $docsnw = $flnwnm.'-'.date("dmY").$j.'.'.$extnw;
            $movefl = move_uploaded_file($_FILES["upnw_att"]["tmp_name"][$j], 'uploads/jvclient/networth/'.$docsnw);
          }
            $upfbal = mysqli_query($con, "UPDATE `tend_jv_client_net_worth` SET `nw_finyr`='$nw_finyr',`nw_att`='$docsnw' WHERE `id`='$apndnw_id'");

            //Update Of JV Selection Net Worth

            $updtntw= mysqli_query($con, "UPDATE `tend_jv_client_finalsnetwrth` SET `ntwfyear`='$nw_finyr',`netwrtupld`='$docsnw' WHERE `srch_id`='$sid' AND `select_id`= '$id' AND `nw_id`= '$apndnw_id'");

            //End Of Net Worth
           

         }
          else{
             if($_POST['nw_finyr'][$j] !=''){
             $nw_finyr =  mysqli_real_escape_string($con, $_POST['nw_finyr'][$j]);
              if($_FILES['upnw_att']['name'][$j]!='') { // for new file insert with previous data exist
              $flnwnm = pathinfo($_FILES['upnw_att']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
              $extnw = pathinfo($_FILES['upnw_att']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
              $docsnw = $flnwnm.'-'.date("dmY").$j.'.'.$extnw;
              $movefl = move_uploaded_file($_FILES["upnw_att"]["tmp_name"][$j], 'uploads/jvclient/networth/'.$docsnw);
            }

            else {
              $docsnw = '';
            }

            $create_on = date('Y-m-d H:i:s');
            $create_by= $_SESSION['ERP_SESS_ID'];     
              

        $insbls = mysqli_query($con, "INSERT INTO `tend_jv_client_net_worth`(`basic_id`, `nw_finyr`, `nw_att`, `create_on`, `create_by`, `status`) VALUES ('$id','$nw_finyr','$docsnw','$create_on','$create_by','1')");

      // Jv Selection Net Worth

        $last_idntw= mysqli_insert_id($con);

         $irnetwt= mysqli_query($con, "INSERT INTO `tend_jv_client_finalsnetwrth`(`srch_id`, `select_id`,`nw_id`,`ntwfyear`, `netwrtupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$id','$last_idntw','$nw_finyr','$docsnw','$create_by','$create_on','1')");

    // End Of JV selection Net Worth

          }
       
          }
         
        } 

  //End Net Worth
         
   //Working Capital
        $cntnwr = count($_POST['wrc_finyr']);
        
        for($j = 0; $j < $cntnwr; $j++) {

         if(isset($_POST['apndwc_id'][$j])){

           $wrc_finyr =  mysqli_real_escape_string($con, $_POST['wrc_finyr'][$j]);
           $apndwc_id= mysqli_real_escape_string($con, $_POST['apndwc_id'] [$j]);
          if($_FILES['upwcr_att']['name'][$j]=='') //For File update with existing value
          {
            $docswc = $_POST['upwcr_att_u'][$j]; // hidden value
          }
          else{
            $flwcnm = pathinfo($_FILES['upwcr_att']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
            $extwc = pathinfo($_FILES['upwcr_att']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
            $docswc = $flwcnm.'-'.date("dmY").$j.'.'.$extwc;
            $movefl = move_uploaded_file($_FILES["upwcr_att"]["tmp_name"][$j], 'uploads/jvclient/workcpt/'.$docswc);
          }
            $upfbal = mysqli_query($con, "UPDATE `tend_jv_client_fworking_capital` SET `wrc_finyr`='$wrc_finyr',`wrc_att`='$docswc' WHERE `id`='$apndwc_id'");
     //Update of Jv selection Working Capital

      $updwrkc= mysqli_query($con, "UPDATE `tend_jv_client_finalswrkcpt` SET `wcfyear`='$wrc_finyr',`wrkcupld`='$docswc' WHERE `srch_id`='$sid' AND `select_id`='$id' AND `wrkc_id`='$apndwc_id'");

     //End of Jv selection Working Capital

         }
          else{
            if($_POST['wrc_finyr'][$j] !=''){
              $wrc_finyr =  mysqli_real_escape_string($con, $_POST['wrc_finyr'][$j]);
              if($_FILES['upwcr_att']['name'][$j]!='') { // for new file insert with previous data exist
              $flwcnm = pathinfo($_FILES['upwcr_att']['name'][$j], PATHINFO_FILENAME); // Returns Filename without extention
              $extwc = pathinfo($_FILES['upwcr_att']['name'][$j], PATHINFO_EXTENSION); // Returns extention without Filename
              $docswc = $flwcnm.'-'.date("dmY").$j.'.'.$extwc;
              $movefl = move_uploaded_file($_FILES["upwcr_att"]["tmp_name"][$j], 'uploads/jvclient/workcpt/'.$docswc);
            }

            else {
              $docswc = '';
            }

            $create_on = date('Y-m-d H:i:s');
            $create_by= $_SESSION['ERP_SESS_ID'];     
             

        $insbls = mysqli_query($con, "INSERT INTO `tend_jv_client_fworking_capital`(`basic_id`, `wrc_finyr`, `wrc_att`, `create_on`, `create_by`, `status`) VALUES ('$id','$wrc_finyr','$docswc','$create_on','$create_by','1')");

        //JV selections Working Capital 
      $last_idwk= mysqli_insert_id($con);

         $instwrkc= mysqli_query($con, "INSERT INTO `tend_jv_client_finalswrkcpt`(`srch_id`, `select_id`,`wrkc_id`, `wcfyear`, `wrkcupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$id','$last_idwk','$wrc_finyr','$docswc','$create_by','$create_on','1')");

        // End Of Working Capital 
       
            }
     
          }
         
        } 
   // End Working Capital   
    if(isset($_POST['upuserfincd'])){

      $msg = "<p style='color:#1578a5;'><strong>Finance Details Update Successfully</strong></p>";
    } else{
      $msg = "<p style='color:#c40e0e;'><strong>Finance Details can't be Update or Similar data already exist</strong></p>";
    }  
  }
  ?>
<!--End of update -->
<?php
  if(isset($_GET['basic_id']))
  {
    $id = $_GET['basic_id'];
    $fetch = mysqli_query($con,"SELECT * FROM `tend_jv_client_basic_info` WHERE `id`=".$id);
    //$cnt_cmpdtl= mysqli_num_rows($fetchcmp);
    $row = mysqli_fetch_object($fetch);

   $fetchcmp = mysqli_query($con,"SELECT * FROM `tend_jv_client_company_dtls` WHERE `basic_id`=".$id);
   $cnt_cmpdtl= mysqli_num_rows($fetchcmp);
   $rowcmp = mysqli_fetch_object($fetchcmp);

   $fetchmnp = mysqli_query($con,"SELECT * FROM `tend_jv_client_manpower_dtls` WHERE `basic_id`=".$id);
   $cnt_mnpdtl= mysqli_num_rows($fetchmnp);
   $rowmnp = mysqli_fetch_object($fetchmnp);

  $fetchcrd = mysqli_query($con,"SELECT x.`id`,y.* FROM `tend_jv_client_basic_info` x, `tend_jv_client_credential_apndetails` y WHERE x.`id`=y.`basic_id` AND y.`basic_id`=".$id);
   $cnt_crddtl= mysqli_num_rows($fetchcrd);
   $rowcrd = mysqli_fetch_object($fetchcrd);

   $fetchfinb = mysqli_query($con,"SELECT x.`id`,y.* FROM `tend_jv_client_basic_info` x, `tend_jv_client_fbalancesht` y WHERE x.`id`=y.`basic_id` AND y.`basic_id`=".$id);
   $cnt_findb= mysqli_num_rows($fetchfinb);

   $fetchfinit = mysqli_query($con,"SELECT x.`id`,y.* FROM `tend_jv_client_basic_info` x, `tend_jv_client_fincometaskr` y WHERE x.`id`=y.`basic_id` AND y.`basic_id`=".$id);
   $cnt_findit= mysqli_num_rows($fetchfinit);
  
    $fethfcl = mysqli_query($con,"SELECT x.`id`,y.* FROM `tend_jv_client_basic_info` x, `tend_jv_client_fcredit_limit` y WHERE x.`id`=y.`basic_id` AND y.`basic_id`=".$id);
   $cnt_fcl= mysqli_num_rows($fethfcl);

    $fetchfccl = mysqli_query($con,"SELECT x.`id`,y.* FROM `tend_jv_client_basic_info` x, `tend_jv_client_fin_cashclimit` y WHERE x.`id`=y.`basic_id` AND y.`basic_id`=".$id);
   $cnt_fccl= mysqli_num_rows($fetchfccl);

    $fetchfscl = mysqli_query($con,"SELECT x.`id`,y.* FROM `tend_jv_client_basic_info` x, `tend_jv_client_sovency_certificate_limit` y WHERE x.`id`=y.`basic_id` AND y.`basic_id`=".$id);
   $cnt_fscl= mysqli_num_rows($fetchfscl);

    $fethftss = mysqli_query($con,"SELECT x.`id`,y.* FROM `tend_jv_client_basic_info` x, `tend_jv_client_turnover_summary_sheet` y WHERE x.`id`=y.`basic_id` AND y.`basic_id`=".$id);
   $cnt_ftss= mysqli_num_rows($fethftss);

    $fetchfcnw = mysqli_query($con,"SELECT x.`id`,y.* FROM `tend_jv_client_basic_info` x, `tend_jv_client_net_worth` y WHERE x.`id`=y.`basic_id` AND y.`basic_id`=".$id);
   $cnt_fcnw= mysqli_num_rows($fetchfcnw);

    $fetchfwrc = mysqli_query($con,"SELECT x.`id`,y.* FROM `tend_jv_client_basic_info` x, `tend_jv_client_fworking_capital` y WHERE x.`id`=y.`basic_id` AND y.`basic_id`=".$id);
   $cnt_fwrc= mysqli_num_rows($fetchfwrc);


  }
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title>Add JV Client : Suryam Group</title>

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
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <!-- <script src="../js/bootstrap.min.js"></script> -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <!-- <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script> -->
    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- DATETIMEPICKER CDNs -->

    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>

     <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
    <!--//Clock-->
    <script>
    $(document).ready(function() { 
      startclock ();
    })
    </script>
<?php if(isset($_GET['basic_id'])){ ?>
<script type="text/javascript">
  $(document).ready(function(){

    $('#abchb<?php echo $row->id; ?>').show();
    $('#abcscnd<?php echo $row->id; ?>').hide();

    $("#abchb<?php echo $row->id; ?>").click(function(){
      $('#showac<?php echo $row->id; ?>').toggle('show');
      $('#lrgtab<?php echo $row->id; ?>').addClass('col-sm-12');
    $('#abcscnd<?php echo $row->id; ?>').show();
    $('#abchb<?php echo $row->id; ?>').hide();
    });

     $("#abcscnd<?php echo $row->id; ?>").click(function(){ 
      $('#showac<?php echo $row->id; ?>').toggle('show');
       $('#lrgtab<?php echo $row->id; ?>').removeClass('col-sm-12');
      $('#abchb<?php echo $row->id; ?>').show();
      $('#abcscnd<?php echo $row->id; ?>').hide();
     });
  });
</script>
<?php } ?>

<!--CSS For Tabs -->
<style type="text/css">
.tabs-left {
  border-bottom: none;
  border-right: 1px solid #ddd;
}

.tabs-left>li {
  float: none;
 margin:0px;
  
}

.tabs-left>li.active>a,
.tabs-left>li.active>a:hover,
.tabs-left>li.active>a:focus {
  border-bottom-color: #ddd;
  border-right-color: transparent;
  background:#f90;
  border:none;
  border-radius:0px;
  margin:0px;
}
.nav-tabs>li>a:hover {
    /* margin-right: 2px; */
    line-height: 1.42857143;
    border: 1px solid transparent;
    /* border-radius: 4px 4px 0 0; */
}
.tabs-left>li.active>a::after{content: "";
    position: absolute;
    top: 10px;
    right: -10px;
    border-top: 10px solid transparent;
  border-bottom: 10px solid transparent;
  
  border-left: 10px solid #f90;
    display: block;
    width: 0;}

     input[type="text"]::placeholder { 
    text-align: right;
    color: red;
   }
   .abc{
    pointer-events: none;
    background-color: #eee; 

   }
</style>
<!--Css For Tabs -->

<!--Validation For Basic Information -->
<script type="text/javascript">
   $(document).ready(function(){
    
    $("#userbasic").click(function(){
    var cmp_name= $("#cmp_name").val();
    var b_address= $("#b_address").val();
    var line_one= $("#line_one").val();
    var b_state =$("#b_state").val();
    var b_cntperson = $("#b_cntperson").val();
    var b_designa= $("#b_designa").val();
    var b_cntno = $("#b_cntno").val();
    //For email
    var b_email = $("#b_email").val();
    var atposition=b_email.indexOf("@");  
    var dotposition=b_email.lastIndexOf(".");  
    // End of email
    var b_business = $("#b_business").val();


     if(cmp_name ==''){
        $('#cmp_name').css("border","2px solid #ec1313");
        alert("Provide The Company Name");
        $('#cmp_name').focus();
        return false;
      }
      else if(b_address ==''){
        $('#cmp_name').css("border","1px solid #D3D3D3");

        $('#b_address').css("border","2px solid #ec1313");
        alert("Provide The Address");
        $('#b_address').focus();
        return false;
      }
      else if(line_one ==''){
        $('#cmp_name,#b_address').css("border","1px solid #D3D3D3");

        $('#line_one').css("border","2px solid #ec1313");
        alert("Provide The Line one");
        $('#line_one').focus();
        return false;
      } 
      else if(b_state ==''){
        $('#cmp_name,#b_address,#line_one').css("border","1px solid #D3D3D3");

        $('#b_state').css("border","2px solid #ec1313");
        alert("Provide The The State Name");
        $('#b_state').focus();
        return false;
      } 
        else if(b_cntperson ==''){
        $('#cmp_name,#b_address,#line_one,#b_state').css("border","1px solid #D3D3D3");

        $('#b_cntperson').css("border","2px solid #ec1313");
        alert("Provide The Contact Person");
        $('#b_cntperson').focus();
        return false;
      } 
       else if(b_designa ==''){
        $('#cmp_name,#b_address,#line_one,#b_state,#b_cntperson').css("border","1px solid #D3D3D3");

        $('#b_designa').css("border","2px solid #ec1313");
        alert("Provide The Designation");
        $('#b_designa').focus();
        return false;
      } 
       else if(b_cntno ==''){
        $('#cmp_name,#b_address,#line_one,#b_state,#b_cntperson,#b_designa').css("border","1px solid #D3D3D3");

        $('#b_cntno').css("border","2px solid #ec1313");
        alert("Provide The Contact No");
        $('#b_cntno').focus();
        return false;
      } 
      else if(b_email ==''){
        $('#cmp_name,#b_address,#line_one,#b_state,#b_cntperson,#b_designa,#b_cntno').css("border","1px solid #D3D3D3");

        $('#b_email').css("border","2px solid #ec1313");
        alert("Provide The Email");
        $('#b_email').focus();
        return false;
      } 
       else if(atposition<1 || dotposition<atposition+2 || dotposition+3>=b_email.length){
        $('#cmp_name,#b_address,#line_one,#b_state,#b_cntperson,#b_designa,#b_cntno').css("border","1px solid #D3D3D3");

        $('#b_email').css("border","2px solid #ec1313");
       alert("Please Enter a Valid E-mail Address"); 
        $('#b_email').focus();
        return false;
       
      } 

       else if(b_business==''){
        $('#cmp_name,#b_address,#line_one,#b_state,#b_cntperson,#b_designa,#b_cntno,#b_email').css("border","1px solid #D3D3D3");

        $('#b_business').css("border", "2px solid #ec1313");
        alert("Provide The Type Of Bussiness");
        $('#b_business').focus();
        return false;
      }
      else {
        return true;
      }

   });

  });
</script>
<!--End Validation For Basic Information -->

<!-- Validation For Manpower Details -->

<script type="text/javascript">
  
  $(document).ready(function(){

     $("#usermnpwe").click(function(){

    var email_md = $("#email_md").val();

    var atposition=email_md.indexOf("@");  

    var dotposition=email_md.lastIndexOf(".");  

     if(email_md !=''){
      if(atposition<1 || dotposition<atposition+2 || dotposition+3>=email_md.length){

       
        $('#email_md').css("border","2px solid #ec1313");
        alert("Please Enter a Valid E-mail Address");
        $('#email_md').focus();
        return false;
       
      }
       else {
         $('#email_md').css("border","1px solid #D3D3D3");
        return true;
      }
    }
      

     });


     

  });

</script>
<!--Appand For Company Details Litigation History -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addLTH"); //Fields wrapper
    var add_button      = $(".AddLH"); //Add button ID
   
    var x = 1; //initlal text box count
   //var y = 10; // for datepicker x
   var z = 15; //for datepicker z
   var a = 20; //for datepicker a


    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append1"><div class="col-lg-3"><div class="form-group"><label for="cmp_deptm">Department</label><input type="text" name="cmp_deptm[]" id="cmp_deptm" class="form-control" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="ltg_form">Period Of Litigation From</label><div class="input-group date" id="datetimepicker'+z+'"><input type="text" name="ltg_form[]" id="ltg_form" class="form-control"><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span></div></div></div><div class="col-lg-3"><div class="form-group"><label for="ltg_to">Period Of Litigation to</label><div class="input-group date" id="datetimepicker'+a+'"><input type="text" name="ltg_to[]" id="ltg_to" class="form-control"><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span></div></div></div><button type="button" class="btn btn-danger btn-xs remove_lth" style="margin-top: 22px;">X</button></div>');
      }
    $('#datetimepicker'+z).datetimepicker({ format:'YYYY-MM-DD', });
    $('#datetimepicker'+a).datetimepicker({ format:'YYYY-MM-DD', });
       z++; a++;
    });

    $(wrapper).on("click",".remove_lth", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append1').remove(); x--;
    });
  });
</script>
<!--End Append Litigation History If Any -->

<!--Appand For Manpower Details -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addMgl"); //Fields wrapper
    var add_button      = $(".AddMl"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-3"><div class="form-group"><label for="name_md">Name</label><input type="text" name="name_md[]" id="name_md" class="form-control" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="desgnt_md">Designation</label><input type="text" name="desgnt_md[]" id="desgnt_md" class="form-control" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="exp_mn">Experience</label><input type="text" name="exp_mn[]" id="exp_mn" class="form-control" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="cnt_md">Contact</label><input type="text" name="cnt_md[]" id="cnt_md" class="form-control" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="altcnt_md">Alt Contact</label><input type="text" name="altcnt_md[]" id="altcnt_md" class="form-control" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="email_md">Email</label><input type="text" name="email_md[]" id="email_md'+x+'" class="form-control" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="md_upld">Uplode</label><input type="file" name="md_upld[]" id="md_upld" class="form-control" autocomplete="off"></div></div><button type="button" class="btn btn-danger btn-xs remove_mgl" style="margin-top: 22px;">X</button></div>');

      }



    });


     
   

    $(wrapper).on("click",".remove_mgl", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append').remove(); x--;
    });

    $("#usermnpwe").click(function(){
  
for(var i=2; i<=x; i++)
{
    var email_md = $("#email_md"+i).val();

    var atpositionw=email_md.indexOf("@");  

    var dotpositionw=email_md.lastIndexOf(".");  

   if(email_md !=''){

      if(atpositionw<1 || dotpositionw<atpositionw+2 || dotpositionw+3>=email_md.length){
        $('#email_md'+i).css("border","1px solid #D3D3D3");

        $('#email_md'+i).css("border","2px solid #ec1313");
        alert("Please Enter a Valid E-mail Address");
        $('#email_md'+i).focus();
        return false;
       
      } 
       else{
         $('#email_md'+i).css("border","1px solid #D3D3D3");
      }

     

    }
  }
       
    });
  });



</script>
<!--End Append -->
<!--Company Details Other information -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addOTH"); //Fields wrapper
    var add_button      = $(".AddOT"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append2"><div class="col-lg-4"><div class="form-group"><label for="othename">Name</label><input type="text" name="othename[]" id="othename" class="form-control" autocomplete="off"></div></div><div class="col-lg-4"><div class="form-group"><label for="upldothr">Attachment</label><input type="file" name="upldothr[]" id="upldothr" class="form-control"></div></div><button type="button" class="btn btn-danger btn-xs remove_othr" style="margin-top: 22px;">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_othr", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append2').remove(); x--;
    });
  });
</script>
<!--End Of Company Details Other information -->
<!--Credential Details -->
<script>
      $(document).ready(function() {


        $("#addCrdnt").click(function(e){ 
                    $('#crdnc > tbody:last-child').append(

            '<tr>'// need to change closing tag to an opening <tr> tag.
           
            +'<td><input type="text" class="form-control" name="sgm_crd[]" id="sgm_crd" style="width: 150px" autocomplete="off"></td>'
            +'<td><input type="text" class="form-control" name="dept_crd[]" id="dept_crd"  style="width: 140px" autocomplete="off" ></td>'
            +'<td><input type="text" class="form-control" name="state_crd[]" id="state_crd"  style="width: 100px" autocomplete="off"></td>'
            +'<td><input type="text" name="caty_crd[]" id="caty_crd" class="form-control"  style="width: 100px" autocomplete="off"></td>'
            +'<td><input type="text" class="form-control" name="tech_usd[]" id="tech_usd" style="width: 150px" autocomplete="off"></td>'
            +'<td><input type="text" class="form-control" name="cntval[]" id="cntval" style="width: 100px" autocomplete="off"></td>'
            +'<td><input type="file" class="form-control" name="upexpcrt[]" id="upexpcrt" style="width: 150px" autocomplete="off"></td>'
            +'<td><input type="file" class="form-control" name="upwrkod[]" id="upwrkod" style="width: 150px" autocomplete="off"></td>'
            +'<td><button type="button" class="btn btn-danger btn-xs" id="remove_crdn"><strong>X</strong></button></td>'
            +'</tr>');

        });
  
     $("#crdnc").on("click", "#remove_crdn", function() {
     $(this).closest("tr").remove();
   
   
          });

      });
    </script>
<!--End Credential Details -->
<!--Script For Balance Sheet -->
 <script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addBlSH"); //Fields wrapper
    var add_button      = $(".AddBS"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append3"><div class="col-lg-4"><div class="form-group"><label for="bls_finyr">Financial Year</label><input type="text" name="bls_finyr[]" id="bls_finyr" class="form-control" autocomplete="off"></div></div><div class="col-lg-4"><div class="form-group"><label for="upbls_att">Attachment</label><input type="file" name="upbls_att[]" id="upbls_att" class="form-control"></div></div><button type="button" class="btn btn-danger btn-xs remove_blsh" style="margin-top: 22px;">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_blsh", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append3').remove(); x--;
    });
  });
</script>
<!--End Balance Sheet -->
<!--Start Of Append Income Task Return -->
  <script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addITR"); //Fields wrapper
    var add_button      = $(".AddTR"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append4"><div class="col-lg-4"><div class="form-group"><label for="itr_finyr">Financial Year</label><input type="text" name="itr_finyr[]" id="itr_finyr" class="form-control" autocomplete="off"></div></div><div class="col-lg-4"><div class="form-group"><label for="upitr_att">Attachment</label><input type="file" name="upitr_att[]" id="upitr_att" class="form-control"></div></div><button type="button" class="btn btn-danger btn-xs remove_itr" style="margin-top: 22px;">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_itr", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append4').remove(); x--;
    });
  });
</script>
<!--End Of Append Income Task Return -->
<!--Credit Limit -->
  <script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addCRL"); //Fields wrapper
    var add_button      = $(".AddCL"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append5"><div class="col-lg-4"><div class="form-group"><label for="crd_finyr">Financial Year</label><input type="text" name="crd_finyr[]" id="crd_finyr" class="form-control" autocomplete="off"></div></div><div class="col-lg-4"><div class="form-group"><label for="upcrd_att">Attachment</label><input type="file" name="upcrd_att[]" id="upcrd_att" class="form-control"></div></div><button type="button" class="btn btn-danger btn-xs remove_crl" style="margin-top: 22px;">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_crl", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append5').remove(); x--;
    });
  });
</script>
<!--End OF Credit Limit-->
<!-- Cash Credit Limit -->
  <script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addCHL"); //Fields wrapper
    var add_button      = $(".AddCCL"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append6"><div class="col-lg-4"><div class="form-group"><label for="ccl_finyr">Financial Year</label><input type="text" name="ccl_finyr[]" id="ccl_finyr" class="form-control" autocomplete="off"></div></div><div class="col-lg-4"><div class="form-group"><label for="upccl_att">Attachment</label><input type="file" name="upccl_att[]" id="upccl_att" class="form-control"></div></div><button type="button" class="btn btn-danger btn-xs remove_ccl" style="margin-top: 22px;">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_ccl", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append6').remove(); x--;
    });
  });
</script>
<!--End OF Cash Credit Limit-->
<!--Sovency Certificate Limit -->
  <script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addSCL"); //Fields wrapper
    var add_button      = $(".AddSL"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append7"><div class="col-lg-4"><div class="form-group"><label for="scl_finyr">Financial Year</label><input type="text" name="scl_finyr[]" id="scl_finyr" class="form-control" autocomplete="off"></div></div><div class="col-lg-4"><div class="form-group"><label for="upscl_att">Attachment</label><input type="file" name="upscl_att[]" id="upscl_att" class="form-control"></div></div><button type="button" class="btn btn-danger btn-xs remove_scl" style="margin-top: 22px;">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_scl", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append7').remove(); x--;
    });
  });
</script>
<!--End Of Sovency Certificate Limit -->
<!--Turnover Summary Sheet-->
  <script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addTOS"); //Fields wrapper
    var add_button      = $(".AddTS"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append8"><div class="col-lg-4"><div class="form-group"><label for="tos_finyr">Financial Year</label><input type="text" name="tos_finyr[]" id="tos_finyr" class="form-control" autocomplete="off"></div></div><div class="col-lg-4"><div class="form-group"><label for="uptos_att">Attachment</label><input type="file" name="uptos_att[]" id="uptos_att" class="form-control"></div></div><button type="button" class="btn btn-danger btn-xs remove_tos" style="margin-top: 22px;">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_tos", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append8').remove(); x--;
    });
  });
</script>
<!-- End Of Turnover Summary Sheet -->
<!--Start Net Worth -->
  <script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addNTW"); //Fields wrapper
    var add_button      = $(".AddNW"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append9"><div class="col-lg-4"><div class="form-group"><label for="nw_finyr">Financial Year</label><input type="text" name="nw_finyr[]" id="nw_finyr" class="form-control" autocomplete="off"></div></div><div class="col-lg-4"><div class="form-group"><label for="upnw_att">Attachment</label><input type="file" name="upnw_att[]" id="upnw_att" class="form-control"></div></div><button type="button" class="btn btn-danger btn-xs remove_mgl" style="margin-top: 22px;">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_mgl", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append9').remove(); x--;
    });
  });
</script>
<!-- End Net Worth -->
<!--Working Capital -->
  <script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addWRC"); //Fields wrapper
    var add_button      = $(".AddWC"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append10"><div class="col-lg-4"><div class="form-group"><label for="wrc_finyr">Financial Year</label><input type="text" name="wrc_finyr[]" id="wrc_finyr" class="form-control" autocomplete="off"></div></div><div class="col-lg-4"><div class="form-group"><label for="upwcr_att">Attachment</label><input type="file" name="upwcr_att[]" id="upwcr_att" class="form-control"></div></div><button type="button" class="btn btn-danger btn-xs remove_wc" style="margin-top: 22px;">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_wc", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append10').remove(); x--;
    });
  });
</script>
<!--End Of Work Capital -->
<!--Extra Basic Address -->
  <script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addADS"); //Fields wrapper
    var add_button      = $(".AddARS"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append11"><div class="col-lg-6"><div class="form-group"><label for="othr_address">Address</label><input type="text" name="othr_address[]" id="othr_address" class="form-control" autocomplete="off"></div></div><button type="button" class="btn btn-danger btn-xs remove_ads" style="margin-top: 22px;">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_ads", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append11').remove(); x--;
    });
  });
</script>
<!--End Of Basic Extra Address -->
<!-- Script for DateTimepickers -->
<script>
   $(function () {
    $('#datetimepicker,#datetimepicker1,#datetimepicker2').datetimepicker({
      format:'YYYY-MM-DD',
    });
  });
</script>
<!-- End of Script for DateTimepickers -->
<!--Script For Age of Company-->
 <script>
  function dayD()
 {

   var iTime = new Date();// Today Date
   //alert(iTime);
   var oTime = document.getElementById('dt_incp_cd').value;//  Incorporation Date
   //alert(oTime);

     let inTime = moment(iTime, 'YYYY-MM-DD');
    let outTime = moment(oTime, 'YYYY-MM-DD');
   let duration = moment.duration(inTime.diff(outTime));

 

     let diff = duration.format("Y [years] M [months] d [days]");
   

    document.getElementById('age_cmp_cd').value = diff;
}
</script>
<!--End Of Age of Company -->
<?php if(isset($_GET['basic_id'])){ ?>
<script type="text/javascript">
  $(document).ready(function() {

 $('li').removeClass('abc');

});
</script>
<?php } ?>
<!--For Litigation History If Any -->
<script type="text/javascript">
  function display() {
    y = $('#litigh_cd').val();
    if(y == 'Yes')
    {
      $('#ltgthsty').show();
    }else{
      $('#ltgthsty').hide();
    }
  }
</script>
<?php if (isset($_GET['basic_id'])) { ?>
  <script type="text/javascript">
    $(document).ready(function(){
      display(); //view for update page
       $("#litigh_cd").change(function(){
        display();
      });
    });
  </script>
<?php } else { ?>
<script>
  $(document).ready(function(){
    $('#ltgthsty').hide();
    $("#litigh_cd").change(function(){
      display();
    });
  });
</script>
<?php } ?>
<!--End of Litigation History If Any -->
<!--Start Class of Company -->
<script type="text/javascript">
  function displayOne() {
    z = $('#cls_cmp_cd').val();
    if(z == 'Private'){
      $('#pvt').show();
      $('#prohip').hide();
      $('#ptnship').hide();
      $('#pvtltm').hide();
      $('#limited').hide();
    }
    else if(z == 'Proprietorship'){
      $('#prohip').show();
      $('#pvt').hide();
      $('#ptnship').hide();
      $('#pvtltm').hide();
      $('#limited').hide();
    }
    else if(z == 'Partnership'){
      $('#pvt').hide();
      $('#prohip').hide();
      $('#ptnship').show();
      $('#pvtltm').hide();
      $('#limited').hide();
    }
    else if(z == 'Private Limited'){
      $('#pvt').hide();
      $('#prohip').hide();
      $('#ptnship').hide();
      $('#pvtltm').show();
      $('#limited').hide();
    }
    else if(z == 'Limited'){
      $('#pvt').hide();
      $('#prohip').hide();
      $('#ptnship').hide();
      $('#pvtltm').hide();
      $('#limited').show();
    }
    else if(z == ''){
       $('#pvt').hide();
      $('#prohip').hide();
      $('#ptnship').hide();
      $('#pvtltm').hide();
      $('#limited').hide();
    }
  }
</script>
<?php if (isset($_GET['basic_id'])) { ?>
  <script type="text/javascript">
    $(document).ready(function(){
      displayOne(); //view for update page
       $("#cls_cmp_cd").change(function(){
        displayOne();
      });
    });
  </script>
<?php } else { ?>
<script>
  $(document).ready(function(){
      $('#pvt').hide();
      $('#prohip').hide();
      $('#ptnship').hide();
      $('#pvtltm').hide();
      $('#limited').hide();
    $("#cls_cmp_cd").change(function(){
      displayOne();
    });
  });
</script>
<?php } ?>
<!--End Class Of Company -->
  </head>

  <body>

    <div id="wrapper">

      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
           
      <?php require_once('../header.php'); // include Header Portion ?>
             
      <?php require_once('../menu.php'); // include Menu Portion ?>
          
      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php echo "JV Client" ; ?></h3>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
        <?php
        $shrid= $_GET['srch_id'];
        ?>
        <span style="float:right;">
          <a href="vwjvclnt_agrmt.php?bid=<?php echo $row->id; ?>&srch_id=<?php echo $shrid; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
        </span>
        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
        <br><br>
        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
        <?php if(isset($_GET['basic_id'])){ ?>    
         <button type="button" id="abchb<?php echo $row->id; ?>"><i class="fa fa-arrow-left"></i></button>
         <button type="button" id="abcscnd<?php echo $row->id; ?>"><i class="fa fa-arrow-right"></i></button>   
       <?php } ?>
            <fieldset style="margin-left: 10px;">
           
        <div class="col-sm-12">
              <h3>Client Details</h3>
              <hr/>
              <div id="showac<?php echo $row->id; ?>" class="col-xs-3"> <!-- required for floating -->
                <!-- Nav tabs -->
                <ul class="nav nav-tabs tabs-left sideways">
                  <li class="active"><a href="#basic-v" data-toggle="tab">Basic Information</a></li>
                  <li class="abc"><a href="#company-v" data-toggle="tab">Company Details</a></li>
                  <li class="abc"><a href="#manpower-v" data-toggle="tab">Manpower Details</a></li>
                  <li class="abc"><a href="#credential-v" data-toggle="tab">Credential Details</a></li>
                   <li class="abc"><a href="#financial-v" data-toggle="tab">Financial Reports</a></li>
                </ul>
              </div>

              <div id="lrgtab<?php echo $row->id; ?>" class="col-xs-9">
                <!-- Tab panes -->
                <div class="tab-content">
              <!--Start Of Basic Information -->    
                  <div class="tab-pane active" id="basic-v">
                    <legend>Basic Information</legend>
                   <div class="col-lg-12">
                      <div class="col-lg-4">
                        <div class="form-group">
                         <label for="">Company Name </label>
                         <input type="text" name="cmp_name" id="cmp_name" class="form-control" value="<?php if(isset($_GET['basic_id'])) {echo $row->cmp_name;}?>" placeholder="*" autocomplete="off">
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="b_address">Address</label>
                          <input type="text" name="b_address" id="b_address" class="form-control" value="<?php if(isset($_GET['basic_id'])) {echo $row->b_address;}?>" placeholder="*" autocomplete="off">
                        </div>
                      </div>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="line_one">Line 1</label>
                          <input type="text" name="line_one" id="line_one" class="form-control" value="<?php if(isset($_GET['basic_id'])) {echo $row->line_one;}?>" placeholder="*" autocomplete="off">
                        </div>
                      </div>
                    </div>
                   <div class="col-lg-12">
                      <div class="col-lg-4">
                       <div class="form-group">
                        <label for="line_two">Line 2</label>
                        <input type="text" name="line_two" id="line_two" class="form-control" value="<?php if(isset($_GET['basic_id'])) {echo $row->line_two;}?>" autocomplete="off">
                       </div>
                      </div>
                    <div class="col-lg-4">
                     <div class="form-group">
                      <label for="line_three">Line 3</label>
                      <input type="text" name="line_three" id="line_three" class="form-control" value="<?php if(isset($_GET['basic_id'])) {echo $row->line_three;}?>" autocomplete="off">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                       <label for="b_pin">Pin</label>
                       <input type="text" name="b_pin" id="b_pin" class="form-control" value="<?php if(isset($_GET['basic_id'])) {echo $row->b_pin;}?>" autocomplete="off">
                      </div>
                    </div>
                 </div>
                <div class="col-lg-12">
                
                  <div class="col-lg-4">
                    <div class="form-group">
                     <label for="b_state">State</label>
                      <select name="b_state" id="b_state" class="form-control">
                       <?php
                      if (isset($_GET['basic_id'])) { // update purpose
                        if($row->b_state !=''){
                        $fthqry = mysqli_query($con, "SELECT x.*, y.sname FROM `tend_jv_client_basic_info` x, `tend_state` y WHERE x.`b_state`= y.`id` AND x.`id`=".$_GET['basic_id']);
                        $getqry = mysqli_fetch_object($fthqry);

                        echo '<option value="'. $getqry->b_state . '">' . $getqry->sname .'</option>';
                       }
                      }
                    ?>
                    <option value="">--Select State--</option>
                    <?php
                      $prjqry = "SELECT * FROM `tend_state` WHERE `status`='1' ORDER BY `sname` ASC"; 
                      $fetprjqry = mysqli_query($con,$prjqry); 

                      while ($getprj = mysqli_fetch_object($fetprjqry))
                      { 
                        echo '<option value="'. $getprj->id . '">' . $getprj->sname .'</option>';
                      }
                    ?>
                      </select>
                    </div>
                 </div>
                   <div class="col-lg-4">
                    <div class="form-group">
                      <label for="b_dist">Dist</label>
                       <select name="b_dist" id="b_dist" class="form-control">
                      <?php
                      if (isset($_GET['basic_id'])) { // update purpose
                        if($row->b_dist !=''){
                        $fthqry = mysqli_query($con, "SELECT x.*, y.dname FROM `tend_jv_client_basic_info` x, `tend_district` y WHERE x.`b_dist`= y.`id` AND x.`id`=".$_GET['basic_id']);
                        $getqry = mysqli_fetch_object($fthqry);

                        echo '<option value="'. $getqry->b_dist . '">' . $getqry->dname .'</option>';
                       }
                      }
                    ?>
                    <option value="">--Select Dist--</option>
                    <?php
                      $prjdqry = "SELECT * FROM `tend_district` WHERE `status`='1' ORDER BY `dname` ASC"; 
                      $fetprjdqry = mysqli_query($con,$prjdqry); 

                      while ($getprjd = mysqli_fetch_object($fetprjdqry))
                      { 
                        echo '<option value="'. $getprjd->id . '">' . $getprjd->dname .'</option>';
                      }
                    ?>
                      </select>
                      </div>
                    </div>
                  <div class="col-lg-4">
                      <div class="form-group">
                        <label for="b_cntperson">Contact Person</label>
                          <input type="text" name="b_cntperson" id="b_cntperson" class="form-control" value="<?php if(isset($_GET['basic_id'])) {echo $row->b_cntperson;}?>" placeholder="*" autocomplete="off">
                        </div>
                    </div>
                </div>
              <div class="col-lg-12">
               <div class="col-lg-4">
                <div class="form-group">
                  <label for="b_designa">Designation</label>
                  <input type="text" name="b_designa" id="b_designa" class="form-control" value="<?php if(isset($_GET['basic_id'])) {echo $row->b_designa;}?>" placeholder="*" autocomplete="off">
                </div>
              </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="b_cntno">Contact Number</label>
                    <input type="text" name="b_cntno" id="b_cntno" class="form-control" value="<?php if(isset($_GET['basic_id'])) {echo $row->b_cntno;}?>" placeholder="*" autocomplete="off">
                  </div>
                </div>
               <div class="col-lg-4">
                 <div class="form-group">
                  <label for="b_altcnt">Alternate Contact</label>
                  <input type="text" name="b_altcnt" id="b_altcnt" class="form-control" value="<?php if(isset($_GET['basic_id'])) {echo $row->b_altcnt;}?>" autocomplete="off">
                </div>
              </div>
            </div>                                                           

            <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="b_email">Email</label>
                    <input type="text" name="b_email" id="b_email" class="form-control" value="<?php if(isset($_GET['basic_id'])) {echo $row->b_email;}?>" placeholder="*" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="b_business">Type Of Bussiness</label>
                    <input type="text" name="b_business" id="b_business" class="form-control" value="<?php if(isset($_GET['basic_id'])) {echo $row->b_business;}?>" placeholder="*" autocomplete="off">
                  </div>
                 </div>  
          <!--Start Of extra Address  -->
              <div  class="row addADS">
                  <div class="col-lg-12">
                  <?php if (!isset($_GET['basic_id'])){  ?> 
                     <div class="col-lg-6">
                       <div class="form-group">
                         <label for="othr_address">Address</label>
                         <input type="text" name="othr_address[]" id="othr_address" class="form-control" autocomplete="off">
                       </div>
                     </div>
                   <?php } ?>
                      <div class="col-lg-3">
                        <div class="form-group">
                         <label>Add</label>
                          <div id="AddARS">
                            <a href="javascript:void(0)" class="btn btn-primary btn-xs AddARS" id="add">＋</a>
                          </div>
                       </div>
                      </div> 
                 </div>
            <?php if(isset($_GET['basic_id'])) { 
                    
              $othaqry=mysqli_query($con, "SELECT x.*,y.*,x.`id` AS `apads_id` FROM `tend_jv_client_basic_othadres` x, `tend_jv_client_basic_info` y WHERE x.`basicmn_id` = y.`id` AND x.`basicmn_id`=".$_GET['basic_id']);
             
                            
                $count_othra = mysqli_num_rows($othaqry);
                            
                if($count_othra > 0) {
                $x = 1;
                while($gtothra=mysqli_fetch_object($othaqry)) {



                                ?>

                <div id="append11" class="col-lg-12">
                  <input type="hidden" name="apads_id[]" id="apads_id" value="<?php echo $gtothra->apads_id; ?>">
                     <div class="col-lg-6">
                       <div class="form-group">
                         <label for="othr_address">Address</label>
                         <input type="text" name="othr_address[]" id="othr_address" class="form-control" value="<?php echo $gtothra->othr_address; ?>" autocomplete="off">
                       </div>
                     </div>
                </div>
                <?php $x++; } } else{ ?>
                   
                <div id="append11" class="col-lg-12">  
                     <div class="col-lg-6">
                       <div class="form-group">
                         <label for="othr_address">Address</label>
                         <input type="text" name="othr_address[]" id="othr_address" class="form-control" autocomplete="off">
                       </div>
                     </div>
                 
                 </div>
                    <!--Else Append Div -->
                  <?php } } ?>

                 </div>
                   <!--End Append Wapper -->
                   <!--End Of Working Capital -->                                   
               </div>
             <br>
          <div class="col-lg-12">
            <input type="submit" id="userbasic" name="<?php if(isset($_GET['basic_id'])) { echo "upuserbasic"; } else { echo "userbasic" ;} ?>" id="usrsbmt" value="<?php if(isset($_GET['basic_id'])) { echo "UPDATE"; } else { echo "Submit" ;} ?>" class="btn btn-success mr-2" style="float: right;">
              
           </div>
         </div>
          <!--End Of Basic Information -->  

            <!--Start Of Company Details -->
                  <div class="tab-pane" id="company-v">
                    <legend>Company Details</legend>
                        <div class="col-lg-12">
                           <div class="col-lg-3">
                            <div class="form-group">
                              <label for="cin_cd">CIN</label>
                              <input type="text" name="cin_cd" id="cin_cd" class="form-control" value="<?php if(isset($rowcmp->cin_cd)) {echo $rowcmp->cin_cd;}?>" autocomplete="off">
                         </div>
                      </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                             <label for="cmpnm_cd">Company Name</label>
                             <input type="text" name="cmpnm_cd" id="cmpnm_cd" class="form-control" value="<?php if(isset($_GET['basic_id'])) {echo $row->cmp_name;}?>" autocomplete="off" readonly >
                            </div>
                        </div>
                       <div class="col-lg-3">
                         <div class="form-group">
                          <label for="cmpst_cd">Comapny Status</label>
                       <select name="cmpst_cd" id="cmpst_cd" class="form-control">
                         <?php
                          if (isset($_GET['basic_id'])) {
                            if($rowcmp->cmpst_cd !=''){
                            echo '<option value="'. $rowcmp->cmpst_cd . '">' . $rowcmp->cmpst_cd .'</option>';
                           }
                          }
                        ?>
                       <option value="">--- Select ---</option>
                       <option value="Active">Active</option>
                         </select>
                         </div>
                       </div>
                       <div class="col-lg-3">
                            <div class="form-group">
                              <label for="roc_cd">RoC</label>
                              <input type="text" name="roc_cd" id="roc_cd" class="form-control" value="<?php if(isset($rowcmp->roc_cd)) {echo $rowcmp->roc_cd;}?>" autocomplete="off">
                         </div>
                      </div>
                   </div>        

                   <div class="col-lg-12">
                           
                        <div class="col-lg-3">
                           <div class="form-group">
                             <label for="rgstno_cd">Registration Number</label>
                             <input type="text" name="rgstno_cd" id="rgstno_cd" class="form-control" value="<?php if(isset($rowcmp->rgstno_cd)) {echo $rowcmp->rgstno_cd;}?>" autocomplete="off">
                            </div>
                        </div>
                       <div class="col-lg-3">
                         <div class="form-group">
                          <label for="cmpnyct_cd">Company Category</label>
                           <select name="cmpnyct_cd" id="cmpnyct_cd" class="form-control">
                             <?php
                                if (isset($_GET['basic_id'])) {
                                  if($rowcmp->cmpnyct_cd !=''){
                                  echo '<option value="'. $rowcmp->cmpnyct_cd . '">' . $rowcmp->cmpnyct_cd .'</option>';
                                 }
                                }
                              ?>
                               <option value="">--- Select ---</option>
                               <option value="Company limited by Shares">Company limited by Shares</option>
                         </select>
                         </div>
                       </div>
                       <div class="col-lg-3">
                          <div class="form-group">
                            <label for="cmp_subct_cd">Company Sub Category </label>
                            <select name="cmp_subct_cd" id="cmp_subct_cd" class="form-control">
                               <?php
                              if (isset($_GET['basic_id'])) {
                                 if($rowcmp->cmp_subct_cd !=''){
                                  echo '<option value="'. $rowcmp->cmp_subct_cd . '">' . $rowcmp->cmp_subct_cd .'</option>';
                                           }
                                       }
                                 ?>
                                   <option value="">--- Select ---</option>
                                   <option value="Non-govt company">Non-govt company</option>
                            </select>
                         </div>
                      </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                             <label for="cls_cmp_cd">Class of Company</label>
                             <select name="cls_cmp_cd" id="cls_cmp_cd" class="form-control">
                               <?php
                              if (isset($_GET['basic_id'])) {
                                if($rowcmp->cls_cmp_cd !=''){
                                echo '<option value="'. $rowcmp->cls_cmp_cd . '">' . $rowcmp->cls_cmp_cd .'</option>';
                               }
                              }
                           ?>
                             <option value="">--- Select ---</option>
                             <option value="Private">Private</option>
                             <option value="Proprietorship">Proprietorship</option>
                             <option value="Partnership">Partnership</option>
                             <option value="Private Limited">Private Limited</option>
                             <option value="Limited">Limited</option>
                            </select>
                            </div>
                        </div>
                   </div>  
                   <div class="col-lg-12">
                    <!--Start Of Private -->
                     <div id="pvt" class="col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin: 6px;">
                      <label>Private</label>
                       <br>
                       <div class="col-lg-3">
                         <div class="form-group">
                           <label for="prv_rgfcd">Registration Of Firm</label>
                           <input type="text" name="prv_rgfcd" id="prv_rgfcd" class="form-control" value="<?php if(isset($rowcmp->prv_rgfcd)) {echo $rowcmp->prv_rgfcd;}?>" autocomplete="off">
                         </div>
                       </div>
                        <div class="col-lg-3">
                         <div class="form-group">
                           <label for="prv_rupcd">Upload</label>
                           <?php if(isset($rowcmp->prv_rupcd)){ ?> 
                           <input type="text" class="form-control" name="oldprv_rupcd" id="oldprv_rupcd" value="<?php echo $rowcmp->prv_rupcd; ?>" readonly>
                           <?php } ?>
                           <input type="file" name="prv_rupcd" id="prv_rupcd" class="form-control">
                         </div>
                       </div> 
                        <div class="col-lg-3">
                         <div class="form-group">
                           <label for="prv_pdcd">Private Deed</label>
                           <input type="text" name="prv_pdcd" id="prv_pdcd" class="form-control" value="<?php if(isset($rowcmp->prv_pdcd)) {echo $rowcmp->prv_pdcd;} ?>" autocomplete="off">
                         </div>
                       </div>
                        <div class="col-lg-3">
                         <div class="form-group">
                           <label for="prv_pdup">Upload</label>
                            <?php if(isset($rowcmp->prv_pdup)){ ?> 
                           <input type="text" class="form-control" name="oldprv_pdup" id="oldprv_pdup" value="<?php echo $rowcmp->prv_pdup; ?>" readonly>
                           <?php } ?>
                           <input type="file" name="prv_pdup" id="prv_pdup" class="form-control">
                         </div>
                       </div>    
                     </div>
                     <!--End Of Private -->
                    <!-- Start Proprietorship -->
                    <div id="prohip" class="col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin: 6px;">
                      <label>Proprietorship</label>
                       <br>
                       <div class="col-lg-3">
                         <div class="form-group">
                           <label for="pro_rfirm">Registration Of Firm</label>
                           <input type="text" name="pro_rfirm" id="pro_rfirm" class="form-control" value="<?php if(isset($rowcmp->pro_rfirm)) {echo $rowcmp->pro_rfirm;} ?>" autocomplete="off">
                         </div>
                       </div>
                        <div class="col-lg-3">
                         <div class="form-group">
                           <label for="pro_rupldcd">Upload</label>
                           <?php if(isset($rowcmp->pro_rupldcd)){ ?> 
                           <input type="text" class="form-control" name="oldpro_rupldcd" id="oldpro_rupldcd" value="<?php echo $rowcmp->pro_rupldcd; ?>" readonly>
                           <?php } ?>
                           <input type="file" name="pro_rupldcd" id="pro_rupldcd" class="form-control">
                         </div>
                       </div> 
                        <div class="col-lg-3">
                         <div class="form-group">
                           <label for="pro_pded">Proprietorship Deed</label>
                           <input type="text" name="pro_pded" id="pro_pded" class="form-control" value="<?php if(isset($rowcmp->pro_pded)){ echo $rowcmp->pro_pded;} ?>" autocomplete="off">
                         </div>
                       </div>
                        <div class="col-lg-3">
                         <div class="form-group">
                           <label for="pro_pupld">Upload</label>
                           <?php if(isset($rowcmp->pro_pupld)){ ?> 
                           <input type="text" class="form-control" name="oldpro_pupld" id="oldpro_pupld" value="<?php echo $rowcmp->pro_pupld; ?>" readonly>
                           <?php } ?>
                           <input type="file" name="pro_pupld" id="pro_pupld" class="form-control">
                         </div>
                       </div>    
                     </div>
                     <!-- End Of Proprietorship -->
                    <!-- Start Partnership -->
                    <div id="ptnship" class="col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin: 6px;">
                      <label>Partnership</label>
                       <br>
                       <div class="col-lg-3">
                         <div class="form-group">
                           <label for="ptr_rof">Registration Of Firm</label>
                           <input type="text" name="ptr_rof" id="ptr_rof" class="form-control" value="<?php if(isset($rowcmp->ptr_rof)){ echo $rowcmp->ptr_rof;} ?>" autocomplete="off">
                         </div>
                       </div>
                        <div class="col-lg-3">
                         <div class="form-group">
                           <label for="ptr_rupld">Upload</label>
                           <?php if(isset($rowcmp->ptr_rupld)){ ?> 
                           <input type="text" class="form-control" name="oldpttr_rupld" id="oldpttr_rupld" value="<?php echo $rowcmp->ptr_rupld; ?>" readonly>
                           <?php } ?>
                           <input type="file" name="ptr_rupld" id="ptr_rupld" class="form-control">
                         </div>
                       </div> 
                        <div class="col-lg-3">
                         <div class="form-group">
                           <label for="ptr_pded">Partnership Deed</label>
                           <input type="text" name="ptr_pded" id="ptr_pded" class="form-control" value="<?php if(isset($rowcmp->ptr_pded)){ echo $rowcmp->ptr_pded;} ?>" autocomplete="off">
                         </div>
                       </div>
                        <div class="col-lg-3">
                         <div class="form-group">
                           <label for="ptr_pupd">Upload</label>
                             <?php if(isset($rowcmp->ptr_pupd)){ ?> 
                           <input type="text" class="form-control" name="oldpttr_pupd" id="oldpttr_pupd" value="<?php echo $rowcmp->ptr_pupd; ?>" readonly>
                           <?php } ?>
                           <input type="file" name="ptr_pupd" id="ptr_pupd" class="form-control">
                         </div>
                       </div>    
                     </div>
                     <!-- End Of Partnership -->
                    <!-- Start Private Limited -->
                    <div id="pvtltm" class="col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin: 6px;">
                      <label>Private Limited</label>
                       <br>
                       <div class="col-lg-3">
                         <div class="form-group">
                           <label for="pl_rfirm">Cretificate Of Incorpation</label>
                           <input type="text" name="pl_rfirm" id="pl_rfirm" class="form-control" value="<?php if(isset($rowcmp->pl_rfirm)){ echo $rowcmp->pl_rfirm;} ?>" autocomplete="off">
                         </div>
                       </div>
                        <div class="col-lg-3">
                         <div class="form-group">
                           <label for="pl_ruplcd">Upload</label>
                            <?php if(isset($rowcmp->pl_ruplcd)){ ?> 
                           <input type="text" class="form-control" name="oldpl_ruplcd" id="oldpl_ruplcd" value="<?php echo $rowcmp->pl_ruplcd; ?>" readonly>
                           <?php } ?>
                           <input type="file" name="pl_ruplcd" id="pl_ruplcd" class="form-control">
                         </div>
                       </div> 
                        <div class="col-lg-3">
                         <div class="form-group">
                           <label for="pl_plded">MOA</label>
                           <input type="text" name="pl_plded" id="pl_plded" class="form-control" value="<?php if(isset($rowcmp->pl_plded)){ echo $rowcmp->pl_plded;} ?>" autocomplete="off">
                         </div>
                       </div>
                        <div class="col-lg-3">
                         <div class="form-group">
                           <label for="pl_plupld">Upload</label>
                            <?php if(isset($rowcmp->pl_plupld)){ ?> 
                           <input type="text" class="form-control" name="oldpl_plupld" id="oldpl_plupld" value="<?php echo $rowcmp->pl_plupld; ?>" readonly>
                           <?php } ?>
                           <input type="file" name="pl_plupld" id="pl_plupld" class="form-control">
                         </div>
                       </div>    
                       <div class="col-lg-3">
                         <div class="form-group">
                           <label for="pl_aoat">AOA</label>
                           <input type="text" name="pl_aoat" id="pl_aoat" class="form-control" value="<?php if(isset($rowcmp->pl_aoat)){ echo $rowcmp->pl_aoat;} ?>" autocomplete="off">
                         </div>
                       </div>
                        <div class="col-lg-3">
                         <div class="form-group">
                           <label for="upl_apvtl">Upload</label>
                            <?php if(isset($rowcmp->upl_apvtl)){ ?> 
                           <input type="text" class="form-control" name="oldupl_apvtl" id="oldupl_apvtl" value="<?php echo $rowcmp->upl_apvtl; ?>" readonly>
                           <?php } ?>
                           <input type="file" name="upl_apvtl" id="upl_apvtl" class="form-control">
                         </div>
                       </div>    
                     </div>
                     <!-- End Of Private Limited -->
                     <!--Limited -->
                    <div id="limited" class="col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin: 6px;">
                      <label>Limited</label>
                      <br>
                       <div class="col-lg-3">
                         <div class="form-group">
                           <label for="lm_rfirm">Cretificate Of Incorpation</label>
                           <input type="text" name="lm_rfirm" id="lm_rfirm" class="form-control" value="<?php if(isset($rowcmp->lm_rfirm)){ echo $rowcmp->lm_rfirm;} ?>" autocomplete="off">
                         </div>
                       </div>
                        <div class="col-lg-3">
                         <div class="form-group">
                           <label for="lm_ruplcd">Upload</label>
                           <?php if(isset($rowcmp->lm_ruplcd)){ ?> 
                           <input type="text" class="form-control" name="oldlm_ruplcd" id="oldlm_ruplcd" value="<?php echo $rowcmp->lm_ruplcd; ?>" readonly>
                           <?php } ?>
                           <input type="file" name="lm_ruplcd" id="lm_ruplcd" class="form-control">
                         </div>
                       </div> 
                        <div class="col-lg-3">
                         <div class="form-group">
                           <label for="lm_lded">MOA</label>
                           <input type="text" name="lm_lded" id="lm_lded" class="form-control" value="<?php if(isset($rowcmp->lm_lded)){ echo $rowcmp->lm_lded;} ?>" autocomplete="off">
                         </div>
                       </div>
                        <div class="col-lg-3">
                         <div class="form-group">
                           <label for="lm_ldupld">Upload</label>
                           <?php if(isset($rowcmp->lm_ldupld)){ ?> 
                           <input type="text" class="form-control" name="oldlm_ldupld" id="oldlm_ldupld" value="<?php echo $rowcmp->lm_ldupld; ?>" readonly>
                           <?php } ?>
                           <input type="file" name="lm_ldupld" id="lm_ldupld" class="form-control">
                         </div>
                       </div> 
                      <div class="col-lg-3">
                         <div class="form-group">
                           <label for="lm_aoa">AOA</label>
                           <input type="text" name="lm_aoa" id="lm_aoa" class="form-control" value="<?php if(isset($rowcmp->lm_aoa)){ echo $rowcmp->lm_aoa;} ?>" autocomplete="off">
                         </div>
                       </div>
                        <div class="col-lg-3">
                         <div class="form-group">
                           <label for="updl_alm">Upload</label>
                            <?php if(isset($rowcmp->upl_apvtl)){ ?> 
                           <input type="text" class="form-control" name="oldupdl_alm" id="oldupdl_alm" value="<?php echo $rowcmp->updl_alm; ?>" readonly>
                           <?php } ?>
                           <input type="file" name="updl_alm" id="updl_alm" class="form-control">
                         </div>
                       </div>    
                     </div>
                     <!-- End Of Limited -->

                   </div>
                   
                     <div class="col-lg-12">     
                       <div class="col-lg-3">
                         <div class="form-group">
                          <label for="dt_incp_cd">Date of Incorporation</label>
                           <div class='input-group date' id='datetimepicker'>
                          <input type="text" name="dt_incp_cd" id="dt_incp_cd" class="form-control" value="<?php if(isset($rowcmp->dt_incp_cd)) { echo $rowcmp->dt_incp_cd; }?>" onblur="dayD();">
                           <span class="input-group-addon">
                           <span class="glyphicon glyphicon-calendar"></span>
                           </span>
                        </div>
                         </div>
                       </div>
                       <div class="col-lg-3">
                            <div class="form-group">
                              <label for="age_cmp_cd">Age of Company</label>
                              <input type="text" name="age_cmp_cd" id="age_cmp_cd" class="form-control" value="<?php if(isset($rowcmp->age_cmp_cd)) {echo $rowcmp->age_cmp_cd;}?>" readonly>
                         </div>
                      </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                             <label for="activ_cd">Activity</label>
                             <input type="text" name="activ_cd" id="activ_cd" class="form-control" value="<?php if(isset($rowcmp->activ_cd)) {echo $rowcmp->activ_cd;}?>" autocomplete="off">
                            </div>
                        </div>
                       <div class="col-lg-3">
                           <div class="form-group">
                             <label for="cmpprf_cd">Company Profile</label>
                             <?php if (isset($rowcmp)){ ?>
                         <input type="text" class="form-control" name="oldcmpf" id="oldcmpf" value="<?php echo $rowcmp->cmpprf_cd; ?>" readonly>
                      <?php } ?>
                             <input type="file" name="cmpprf_cd" id="cmpprf_cd" class="form-control" value="">
                            </div>
                        </div>
                      
                   </div>         
                  
                   <div class="col-lg-12"> 
                      <div class="col-lg-3">
                           <div class="form-group">
                             <label for="cmplnk_cd">Company Link</label>
                             <input type="text" name="cmplnk_cd" id="cmplnk_cd" class="form-control" value="<?php if(isset($rowcmp->cmplnk_cd)) { echo $rowcmp->cmplnk_cd; } ?>" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                             <label for="uppan_cd">PAN</label>
                             <?php if(isset($rowcmp->uppan_cd)){ ?> 
                           <input type="text" class="form-control" name="olduppan" id="olduppan" value="<?php echo $rowcmp->uppan_cd; ?>" readonly>
                           <?php } ?>
                             <input type="file" name="uppan_cd" id="uppan_cd" class="form-control" value="">
                            </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                             <label for="upmsme_cd">MSME</label>
                             <?php if(isset($rowcmp->upmsme_cd)){ ?> 
                           <input type="text" class="form-control" name="oldupmsme_cd" id="oldupmsme_cd" value="<?php echo $rowcmp->upmsme_cd; ?>" readonly>
                           <?php } ?>
                             <input type="file" name="upmsme_cd" id="upmsme_cd" class="form-control" value="">
                            </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                             <label for="upgst_cd">GST</label>
                             <?php if(isset($rowcmp->upgst_cd)){ ?> 
                           <input type="text" class="form-control" name="oldupgst_cd" id="oldupgst_cd" value="<?php echo $rowcmp->upgst_cd; ?>" readonly>
                           <?php } ?>
                             <input type="file" name="upgst_cd" id="upgst_cd" class="form-control" value="">
                            </div>
                        </div>
                       
                   </div> 
                   <!--/class= col-lg-12 -->

                  <div class="col-lg-12"> 
                     <div class="col-lg-3">
                           <div class="form-group">
                             <label for="upcntlis_cd">Contractor Licence</label>
                              <?php if(isset($rowcmp->upcntlis_cd)){ ?> 
                           <input type="text" class="form-control" name="oldupcntlis_cd" id="oldupcntlis_cd" value="<?php echo $rowcmp->upcntlis_cd; ?>" readonly>
                           <?php } ?>
                             <input type="file" name="upcntlis_cd" id="upcntlis_cd" class="form-control" value="">
                            </div>
                        </div>
                    <!--Start Of  Litigation History-->
                    <div class="col-lg-4"> 
                      <div class="form-group">
                        <label for="litigh_cd">Litigation History If Any</label>
                             <select name="litigh_cd" id="litigh_cd" class="form-control">
                               <?php
                              if (isset($_GET['basic_id'])) {
                                if($rowcmp->litigh_cd !=''){
                                echo '<option value="'. $rowcmp->litigh_cd . '">' . $rowcmp->litigh_cd .'</option>';
                               }
                              }
                           ?>
                              <option value="">--- Select ---</option>
                              <option value="Yes">Yes</option>
                              <option value="No">No</option>
                             </select>  
                       </div>
                    </div>
                 <!--End Of Litigation History -->

            <!--Seleceted part Of Litigation History --> 
             <div id="ltgthsty" class="col-lg-12"  style="border: 3px double #1f5d4b; border-radius: 10px; margin: 6px;">
                <div  class="row addLTH">
                <?php if(!isset($rowcmp)){  ?> 
                  <div class="col-lg-12">
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="cmp_deptm">Department</label>
                      <input type="text" name="cmp_deptm[]" id="cmp_deptm" class="form-control" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                     <label for="ltg_form">Litigation From</label>
                       <div class='input-group date' id='datetimepicker1'>
                          <input type="text" name="ltg_form[]" id="ltg_form" class="form-control">
                           <span class="input-group-addon">
                           <span class="glyphicon glyphicon-calendar"></span>
                           </span>
                        </div>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="ltg_to">Litigation to</label>
                      <div class='input-group date' id='datetimepicker2'>
                          <input type="text" name="ltg_to[]" id="ltg_to" class="form-control">
                           <span class="input-group-addon">
                           <span class="glyphicon glyphicon-calendar"></span>
                           </span>
                        </div>
                    </div>
                  </div>       
                  <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddLH">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddLH" id="add">＋</a>
                      </div>
                   </div>
                </div> 
                 </div>
             <?php } else { 
                    
              $ltigqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_jv_client_company_dtls` x, `tend_jv_client_cmp_ligttnhist` y WHERE x.`id` = y.`cmp_id` AND x.`basic_id`=".$_GET['basic_id']);
                $count_litig = mysqli_num_rows($ltigqry);
                            
                if($count_litig > 0) {
                $x = 1;
                while($gtlitig=mysqli_fetch_object($ltigqry)) {



                                ?>

                <div id="append1" class="col-lg-12">
                  <input type="hidden" name="apnth_id[]" id="apnth_id" value="<?php echo $gtlitig->id; ?>">
                  <div class="col-lg-3">
                    <div class="form-group">
                    <label for="cmp_deptm">Department</label>
                      <input type="text" name="cmp_deptm[]" id="cmp_deptm" class="form-control" value="<?php echo $gtlitig->cmp_deptm; ?>" autocomplete="off">
                    </div>
                  </div>
                    <div class="col-lg-3">
                    <div class="form-group">
                     <label for="ltg_form">Litigation From</label>
                       <div class='input-group date' id='datetimepicker1'>
                          <input type="text" name="ltg_form[]" id="ltg_form" class="form-control" value="<?php echo $gtlitig->ltg_form; ?>">
                           <span class="input-group-addon">
                           <span class="glyphicon glyphicon-calendar"></span>
                           </span>
                        </div>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="ltg_to">Litigation to</label>
                      <div class='input-group date' id='datetimepicker2'>
                          <input type="text" name="ltg_to[]" id="ltg_to" class="form-control" value="<?php echo $gtlitig->ltg_to; ?>">
                           <span class="input-group-addon">
                           <span class="glyphicon glyphicon-calendar"></span>
                           </span>
                        </div>
                    </div>
                  </div>
                   <?php if ($x > 1) { ?>
             
              <?php } else {  ?>
            <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddLH">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddLH" id="add">＋</a>
                      </div>
                   </div>
                </div>
              
              <?php } ?>
                </div>
                <?php $x++; } } else{ ?>
                   
                <div id="append1" class="col-lg-12">  
                  <div class="col-lg-3">
                    <div class="form-group">
                     <label for="cmp_deptm">Department</label>
                      <input type="text" name="cmp_deptm[]" id="cmp_deptm" class="form-control" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                     <label for="ltg_form">Litigation From</label>
                       <div class='input-group date' id='datetimepicker1'>
                          <input type="text" name="ltg_form[]" id="ltg_form" class="form-control">
                           <span class="input-group-addon">
                           <span class="glyphicon glyphicon-calendar"></span>
                           </span>
                        </div>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="ltg_to">Litigation to</label>
                      <div class='input-group date' id='datetimepicker2'>
                          <input type="text" name="ltg_to[]" id="ltg_to" class="form-control">
                           <span class="input-group-addon">
                           <span class="glyphicon glyphicon-calendar"></span>
                           </span>
                        </div>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddLH">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddLH" id="add">＋</a>
                      </div>
                   </div>
                  </div> 
                 </div>
                    <!--Else Append Div -->
                  <?php } } ?>

                 </div>
                   <!--End Append Wapper -->
               </div>
                  <!--End Border Div with hide Show ID -->
             </div>
                  <!-- /col-lg-12 -->
               <div class="col-lg-12">
                <label>Other Attachments</label>
                <div  class="row addOTH">
                <?php if (!isset($cnt_cmpdtl)){  ?> 
                  <div class="col-lg-12">
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="othename">Name</label>
                         <input type="text" name="othename[]" id="othename" class="form-control" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upldothr">Attachment</label>
                         <input type="file" name="upldothr[]" id="upldothr" class="form-control">
                       </div>
                     </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                         <label>Add</label>
                          <div id="AddOT">
                            <a href="javascript:void(0)" class="btn btn-primary btn-xs AddOT" id="add">＋</a>
                          </div>
                       </div>
                      </div> 
                 </div>
             <?php } else { 
                    
              $othqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_jv_client_company_dtls` x, `tend_jv_client_company_otherinf` y WHERE x.`id` = y.`cmpy_id` AND x.`basic_id`=".$_GET['basic_id']);
                            
                $count_othr = mysqli_num_rows($othqry);
                            
                if($count_othr > 0) {
                $x = 1;
                while($gtothr=mysqli_fetch_object($othqry)) {



                                ?>

                <div id="append2" class="col-lg-12">
                  <input type="hidden" name="apoth_id[]" id="apoth_id" value="<?php echo $gtothr->id; ?>">
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="othename">Name</label>
                         <input type="text" name="othename[]" id="othename" class="form-control" value="<?php echo $gtothr->othename; ?>" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upldothr">Attachment</label>
                          <?php 
                            if($gtothr->upldothr !='') { 
                          ?>
                          <input type="text" class="form-control" name="oldupldothrs[]" id="oldupldothrs" value="<?php echo $gtothr->upldothr; ?>" readonly>
                         <input type="hidden" class="form-control" name="upldothr_u[]"  value="<?php echo $gtothr->upldothr; ?>">
                         <?php } else { ?>
                          <input type="hidden" class="form-control" name="upldothr_u[]"  value="">
                           <?php }  ?>
                         <input type="file" class="form-control" name="upldothr[]" id="upldothr">
                       </div>
                     </div>
                   <?php if ($x > 1) { ?>
             
              <?php } else {  ?>
            <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddOT">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddOT" id="add">＋</a>
                      </div>
                   </div>
                </div>
              
              <?php } ?>
                </div>
                <?php $x++; } } else{ ?>
                   
                <div id="append2" class="col-lg-12">  
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="othename">Name</label>
                         <input type="text" name="othename[]" id="othename" class="form-control" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upldothr">Attachment</label>
                         <input type="file" name="upldothr[]" id="upldothr" class="form-control">
                       </div>
                     </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddOT">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddOT" id="add">＋</a>
                      </div>
                   </div>
                  </div> 
                 </div>
                    <!--Else Append Div -->
                  <?php } } ?>

                 </div>
                   <!--End Append Wapper -->
               </div>   
          <br><br>
         <div class="col-lg-12">
          <?php if(!isset($cnt_cmpdtl) || $cnt_cmpdtl == 0){ ?>
              <input type="submit" name="usercmpdt" id="usercmpdt" value="Submit" class="btn btn-success mr-2" style="float: right;">
        <?php }else{ ?>
            <input type="submit" name="upusercmpdt" id="usercmpdt" value="Update" class="btn btn-success mr-2" style="float: right;">
          <?php } ?>        
           </div>
                   
            </div>
            <!--End Of Company Details -->

                  <!--Start Of Manpower Details -->
                  <div class="tab-pane" id="manpower-v">
                    <legend>Manpower Details</legend>
                   <div class="col-lg-12">
                   <div class="row addMgl">
                   <?php if(!isset($cnt_mnpdtl)) {  ?> 
                  <div class="col-lg-12">
                   <div class="col-lg-3">
                    <div class="form-group">
                      <label for="name_md">Name</label>
                      <input type="text" name="name_md[]" id="name_md" class="form-control" autocomplete="off">
                    </div>
                  </div>
                   <div class="col-lg-3">
                    <div class="form-group">
                      <label for="desgnt_md">Designation</label>
                      <input type="text" name="desgnt_md[]" id="desgnt_md" class="form-control" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="exp_mn">Experience</label>
                      <input type="text" name="exp_mn[]" id="exp_mn" class="form-control" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="cnt_md">Contact</label>
                      <input type="text" name="cnt_md[]" id="cnt_md" class="form-control" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                     <label for="altcnt_md">Alt Contact</label>
                     <input type="text" name="altcnt_md[]" id="altcnt_md" class="form-control" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="email_md">Email</label>
                      <input type="text" name="email_md[]" id="email_md" class="form-control" autocomplete="off">
                    </div>
                  </div>
                <div class="col-lg-3">
                    <div class="form-group">
                      <label for="md_upld">Upload</label>
                      <input type="file" name="md_upld[]" id="md_upld" class="form-control">
                    </div>
                  </div>
                  
                  <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddMl">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddMl" id="add">＋</a>
                      </div>
                   </div>
                </div> 
                 </div>
             <?php } else { 
                    
              $maroqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_jv_client_manpower_dtls` x, `tend_jv_mnpr_apnd` y WHERE x.`id` = y.`md_id` AND x.`basic_id`=".$_GET['basic_id']);
                            
                $count_mnpa = mysqli_num_rows($maroqry);
                            
                if($count_mnpa > 0) {
                $x = 1;
                while($gtmnpt=mysqli_fetch_object($maroqry)) {

                                ?>

                <div id="append" class="col-lg-12">
                  <input type="hidden" name="apnd_id[]" id="apnd_id" value="<?php echo $gtmnpt->id; ?>">
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="name_md">Name</label>
                      <input type="text" name="name_md[]" id="name_md" class="form-control" value="<?php echo $gtmnpt->name_md; ?>" autocomplete="off">
                    </div>
                  </div>
                   <div class="col-lg-3">
                    <div class="form-group">
                      <label for="desgnt_md">Designation</label>
                      <input type="text" name="desgnt_md[]" id="desgnt_md" class="form-control" value="<?php echo $gtmnpt->desgnt_md; ?>" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="exp_mn">Experience</label>
                      <input type="text" name="exp_mn[]" id="exp_mn" class="form-control" value="<?php echo $gtmnpt->exp_mn; ?>" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="cnt_md">Contact</label>
                      <input type="text" name="cnt_md[]" id="cnt_md" class="form-control" value="<?php echo $gtmnpt->cnt_md; ?>" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                     <label for="altcnt_md">Alt Contact</label>
                     <input type="text" name="altcnt_md[]" id="altcnt_md" class="form-control" value="<?php echo $gtmnpt->altcnt_md; ?>" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="email_md">Email</label>
                      <input type="text" name="email_md[]" id="email_md" class="form-control" value="<?php echo $gtmnpt->email_md; ?>" autocomplete="off">
                    </div>
                  </div>
                    <div class="col-lg-3">
                    <div class="form-group">
                      <label for="md_upld">Upload</label>
                        <?php 
                            if($gtmnpt->md_upld !='') { 
                         ?>
                          <input type="text" class="form-control" name="oldmd_upld[]" id="oldmd_upld" value="<?php echo $gtmnpt->md_upld; ?>" readonly>
                         <input type="hidden" class="form-control" name="md_upld_u[]"  value="<?php echo $gtmnpt->md_upld; ?>">
                         <?php } else { ?>
                          <input type="hidden" class="form-control" name="md_upld_u[]"  value="">
                           <?php }  ?>
                         <input type="file" class="form-control" name="md_upld[]" id="md_upld">
                    </div>
                  </div>
                  
                   <?php if ($x > 1) { ?>
             
              <?php } else {  ?>
            <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddMl">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddMl" id="add">＋</a>
                      </div>
                   </div>
                </div>
              
              <?php } ?>
                </div>
                <!--If Append -->
                <?php $x++; } } else{ ?>
                   
                <div id="append" class="col-lg-12">
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="name_md">Name</label>
                      <input type="text" name="name_md[]" id="name_md" class="form-control" autocomplete="off">
                    </div>
                  </div>
                   <div class="col-lg-3">
                    <div class="form-group">
                      <label for="desgnt_md">Designation</label>
                      <input type="text" name="desgnt_md[]" id="desgnt_md" class="form-control" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="exp_mn">Experience</label>
                      <input type="text" name="exp_mn[]" id="exp_mn" class="form-control" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="cnt_md">Contact</label>
                      <input type="text" name="cnt_md[]" id="cnt_md" class="form-control" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                     <label for="altcnt_md">Alt Contact</label>
                     <input type="text" name="altcnt_md[]" id="altcnt_md" class="form-control" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="email_md">Email</label>
                      <input type="text" name="email_md[]" id="email_md" class="form-control" autocomplete="off">
                    </div>
                  </div>
                    <div class="col-lg-3">
                    <div class="form-group">
                      <label for="md_upld">Upload</label>
                      <input type="file" name="md_upld[]" id="md_upld" class="form-control">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddMl">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddMl" id="add">＋</a>
                      </div>
                   </div>
                  </div> 
                 </div>
                 <!-- Else Append-->
                  <?php } } ?>

                </div>
                    <!--Append Wapper -->
              </div>        
                  <!--/col-lg-12 -->
                 <div class="col-lg-12">
                         <div class="col-lg-3">
                           <div class="form-group">
                             <label for="skld_lb">No. Of Skilled Labour</label>
                             <input type="text" name="skld_lb" id="skld_lb" class="form-control" value="<?php if(isset($rowmnp->skld_lb)) {echo $rowmnp->skld_lb;}else{ echo '';}?>" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                              <label for="non_skl">No. Of Non Skilled Labour</label>
                              <input type="text" name="non_skl" id="non_skl" class="form-control" value="<?php if(isset($rowmnp->non_skl)) {echo $rowmnp->non_skl;} ?>" autocomplete="off">
                         </div>
                      </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                             <label for="ofic_staf">No. Of Office Staffs</label>
                             <input type="text" name="ofic_staf" id="ofic_staf" class="form-control" value="<?php if(isset($rowmnp->ofic_staf)) {echo $rowmnp->ofic_staf;} ?>" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-lg-3">
                           <div class="form-group">
                             <label for="fild_staf">No. Of field Staffs</label>
                             <input type="text" name="fild_staf" id="fild_staf" class="form-control" value="<?php if(isset($rowmnp->fild_staf)) {echo $rowmnp->fild_staf;} ?>" autocomplete="off">
                            </div>
                        </div>
                   </div>  
                        <!--/col-lg-12 -->
                                        
                      <br><br>
             <div class="col-lg-12">
              <?php if(!isset($rowmnp)){ ?>
              
              <input type="submit" name="usermnpwe" id="usermnpwe" value="Submit" class="btn btn-success mr-2" style="float: right;">
               <?php } else{ ?>
                <input type="submit" name="upusermnpwe" id="usermnpwe" value="Update" class="btn btn-success mr-2" style="float: right;">
               <?php } ?>                 
                     </div>
            </div>
                  <!--End Of Manpower Details -->
                  <!--Start Of credential Details -->
               <div class="tab-pane" id="credential-v">
                <legend>Credential Details</legend>
                    <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                  
                            <div class="panel-body">
                               <div class="CrdApp" style="overflow-X:auto;">
                                    <table id="crdnc" class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>Segment</th>
                                                <th>Dept</th>
                                                <th>State</th>
                                                <th>Capacity</th>
                                                <th>Technology Used</th>
                                                <th>Contact Value</th>
                                                <th>Experience cert</th>
                                                <th>Work Order</th>
                                                <th style="text-align: center;"><i class="fa fa-gear" style="font-size:24px"></i></th>
                        
                                            </tr>
                                        </thead>
                                        <tbody>
                      <?php if ($cnt_crddtl==0) { ?>
                         <tr>
                            <td><input type="text" class="form-control" name="sgm_crd[]" id="sgm_crd" style="width: 150px" autocomplete="off"></td>
                            <td><input type="text" class="form-control" name="dept_crd[]" id="dept_crd"  style="width: 140px" autocomplete="off" ></td>
                            <td><input type="text" class="form-control" name="state_crd[]" id="state_crd"  style="width: 100px" autocomplete="off"></td>
                             <td> 
                              <input type="text" name="caty_crd[]" id="caty_crd" class="form-control"  style="width: 100px" autocomplete="off">
                              </td>
                             <td><input type="text" class="form-control" name="tech_usd[]" id="tech_usd" style="width: 150px" autocomplete="off"></td>
                            <td><input type="text" class="form-control" name="cntval[]" id="cntval" style="width: 100px" autocomplete="off"></td>
                            <td><input type="file" class="form-control" name="upexpcrt[]" id="upexpcrt" style="width: 150px" autocomplete="off"></td>
                            <td>          
                              <input type="file" class="form-control" name="upwrkod[]" id="upwrkod" style="width: 150px" autocomplete="off">
                            </td>
              
                           <td><div class="form-group">
                                  <div>
                                    <button type="button" class="btn btn-primary btn-xs" id="addCrdnt"><strong>+</strong></button>
                                  </div>
                                </div> 
                              </td>
               
                        </tr>
                                            
                        <?php } else
                        {
                          $crdqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_jv_client_basic_info` x, `tend_jv_client_credential_apndetails` y WHERE x.`id` = y.`basic_id` AND y.`basic_id`=".$_GET['basic_id']);
                          
                          $cnt_crd = mysqli_num_rows($crdqry);
                          
                          if($cnt_crd > 0) {
                            $x = 0;
                            while($getcrd = mysqli_fetch_object($crdqry)) {
                              $x++;
                              ?>
                
                    
                            <tr>
                              <input type="hidden" name="apcrd_id[]" id="apcrd_id" value="<?php echo $getcrd->id;  ?>">
                            <td><input type="text" class="form-control" name="sgm_crd[]" id="sgm_crd" style="width: 150px" autocomplete="off" value="<?php echo $getcrd->sgm_crd;  ?>"></td>
                            <td><input type="text" class="form-control" name="dept_crd[]" id="dept_crd"  style="width: 140px" autocomplete="off" value="<?php echo $getcrd->dept_crd;  ?>"></td>
                            <td><input type="text" class="form-control" name="state_crd[]" id="state_crd"  style="width: 100px" autocomplete="off" value="<?php echo $getcrd->state_crd;  ?>" ></td>
                            <td> 
                              <input type="text" name="caty_crd[]" id="caty_crd" class="form-control"  style="width: 100px" autocomplete="off" value="<?php echo $getcrd->caty_crd;  ?>" >
                            </td>
                            <td><input type="text" class="form-control" name="tech_usd[]" id="tech_usd" style="width: 150px" autocomplete="off" value="<?php echo $getcrd->tech_usd;  ?>"></td>
                            <td><input type="text" class="form-control" name="cntval[]" id="cntval" style="width: 100px" autocomplete="off" value="<?php echo $getcrd->cntval;  ?>"></td>
                            <td>
                               <?php 
                            if($getcrd->expcrt !='') { 
                         ?>
                          <input type="text" class="form-control" name="oldupexpcrt[]" id="oldupexpcrt" value="<?php echo $getcrd->expcrt; ?>" style="width: 150px" readonly>
                          <input type="hidden" class="form-control" name="upexpcrt_u[]"  value="<?php echo $getcrd->expcrt; ?>" style="width: 150px">
                          <?php } else { ?>
                          <input type="hidden" class="form-control" name="upexpcrt_u[]" value="" style="width: 150px">
                           <?php }  ?>
                           <input type="file" class="form-control" name="upexpcrt[]" id="upexpcrt" style="width: 150px">
                            </td>
                            <td> 
                          <?php 
                            if($getcrd->wrkod !='') { 
                           ?>
                          <input type="text" class="form-control" name="oldupwrkod[]" id="oldupwrkod" value="<?php echo $getcrd->wrkod; ?>" style="width: 150px" readonly>
                          <input type="hidden" class="form-control" name="upwrkod_u[]"  value="<?php echo $getcrd->wrkod; ?>" style="width: 150px">
                          <?php } else { ?>
                          <input type="hidden" class="form-control" name="upwrkod_u[]" value="" style="width: 150px">
                           <?php }  ?>
                           <input type="file" class="form-control" name="upwrkod[]" id="upwrkod" style="width: 150px">         
                            </td>
                            <?php if ($x > 1) { ?>
                           
                            <?php } else {  ?>
                            <td>
                              <div class="form-group">
                                        <div>
                                          <button type="button" class="btn btn-primary btn-xs" id="addCrdnt"><strong>+</strong></button>
                                          </div>
                                   </div>
                                </td>
                            
                            <?php } ?>
                                                          </tr>
                            <?php } } else{ ?>
                  <tr>
                            <td><input type="text" class="form-control" name="sgm_crd[]" id="sgm_crd" style="width: 150px" autocomplete="off"></td>
                            <td><input type="text" class="form-control" name="dept_crd[]" id="dept_crd"  style="width: 140px" autocomplete="off" ></td>
                            <td><input type="text" class="form-control" name="state_crd[]" id="state_crd"  style="width: 100px" autocomplete="off"></td>
                             <td> 
                              <input type="text" name="caty_crd[]" id="caty_crd" class="form-control"  style="width: 100px" autocomplete="off">
                              </td>
                             <td><input type="text" class="form-control" name="tech_usd[]" id="tech_usd" style="width: 150px" autocomplete="off"></td>
                            <td><input type="text" class="form-control" name="cntval[]" id="cntval" style="width: 100px" autocomplete="off"></td>
                            <td><input type="file" class="form-control" name="upexpcrt[]" id="upexpcrt" style="width: 150px" autocomplete="off"></td>
                            <td>          
                              <input type="file" class="form-control" name="upwrkod[]" id="upwrkod" style="width: 150px" autocomplete="off">
                            </td>
              
                           <td> <div class="form-group">
                                  <div>
                                    <button type="button" class="btn btn-primary btn-xs" id="addCrdnt"><strong>+</strong></button>
                                  </div>
                            </div> </td>
               
                            </tr>

             <?php } } ?>
                       
                     </tbody>
                </table>
                
             </div>
                       
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
                <?php if($cnt_crddtl==0){ ?>
                <input type="submit" name="usercred" id="usercred" class="btn btn-success mr-2" value="Submit" style="float: right;">
              <?php } else{ ?>
                <input type="submit" name="upusercred" id="upusercred" class="btn btn-success mr-2" value="Update" style="float: right;">
              <?php } ?>
                </div>
                <!--End Of Manpower Details -->
                <!--Financial Details -->
              <div class="tab-pane" id="financial-v">
               <legend>Financial Details</legend>
              <div class="col-lg-12">
                  <label style="color: #900c09;">Balance Sheet</label>
                <div  class="row addBlSH">
                <?php if($cnt_findb==0){  ?> 
                  <div class="col-lg-12">
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="bls_finyr">Financial Year</label>
                         <input type="text" name="bls_finyr[]" id="bls_finyr" class="form-control" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upbls_att">Attachment</label>
                         <input type="file" name="upbls_att[]" id="upbls_att" class="form-control">
                       </div>
                     </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                         <label>Add</label>
                          <div id="AddBS">
                            <a href="javascript:void(0)" class="btn btn-primary btn-xs AddBS" id="add">＋</a>
                          </div>
                       </div>
                      </div> 
                 </div>
             <?php } else { 
                    
              $blsqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_jv_client_basic_info` x, `tend_jv_client_fbalancesht` y WHERE x.`id` = y.`basic_id` AND x.`id`=".$_GET['basic_id']);
                            
                $count_bls = mysqli_num_rows($blsqry);
                            
                if($count_bls > 0) {
                $x = 1;
                while($gtbls=mysqli_fetch_object($blsqry)) {



                                ?>

                <div id="append3" class="col-lg-12">
                  <input type="hidden" name="apndbl_id[]" id="apndbl_id" value="<?php echo $gtbls->id; ?>">
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="bls_finyr">Financial Year</label>
                         <input type="text" name="bls_finyr[]" id="bls_finyr" class="form-control" value="<?php echo $gtbls->bls_finyr; ?>" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upbls_att">Attachment</label>
                          <?php 
                            if($gtbls->bls_att !='') { 
                         ?>
                          <input type="text" class="form-control" name="oldupbls_att[]" id="oldupbls_att" value="<?php echo $gtbls->bls_att; ?>" readonly>
                         <input type="hidden" class="form-control" name="upbls_att_u[]"  value="<?php echo $gtbls->bls_att; ?>">
                         <?php } else { ?>
                          <input type="hidden" class="form-control" name="upbls_att_u[]"  value="">
                           <?php }  ?>
                         <input type="file" class="form-control" name="upbls_att[]" id="upbls_att">
                       </div>
                     </div>
                   <?php if ($x > 1) { ?>
             
              <?php } else {  ?>
            <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddBS">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddBS" id="add">＋</a>
                      </div>
                   </div>
                </div>
              
              <?php } ?>
                </div>
                <?php $x++; } } else{ ?>
                   
                <div id="append3" class="col-lg-12">  
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="bls_finyr">Financial Year</label>
                         <input type="text" name="bls_finyr[]" id="bls_finyr" class="form-control" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upbls_att">Attachment</label>
                         <input type="file" name="upbls_att[]" id="upbls_att" class="form-control">
                       </div>
                     </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddBS">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddBS" id="add">＋</a>
                      </div>
                   </div>
                  </div> 
                 </div>
                    <!--Else Append Div -->
                  <?php } } ?>

                 </div>
          <!--End Append Wapper -->
       <!--Start Of Income Task Return -->
         <label style="color: #900c09;">Income Tax Return</label>    
               <div  class="row addITR">
                <?php if ($cnt_findit==0){  ?> 
                  <div class="col-lg-12">
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="itr_finyr">Financial Year</label>
                         <input type="text" name="itr_finyr[]" id="itr_finyr" class="form-control" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upitr_att">Attachment</label>
                         <input type="file" name="upitr_att[]" id="upitr_att" class="form-control">
                       </div>
                     </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                         <label>Add</label>
                          <div id="AddTR">
                            <a href="javascript:void(0)" class="btn btn-primary btn-xs AddTR" id="add">＋</a>
                          </div>
                       </div>
                      </div> 
                 </div>
             <?php } else { 
                    
              $itrqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_jv_client_basic_info` x, `tend_jv_client_fincometaskr` y WHERE x.`id` = y.`basic_id` AND x.`id`=".$_GET['basic_id']);
                            
                $count_itaskr = mysqli_num_rows($itrqry);
                            
                if($count_itaskr > 0) {
                $x = 1;
                while($gtincmt=mysqli_fetch_object($itrqry)) {



                                ?>

                <div id="append4" class="col-lg-12">
                  <input type="hidden" name="apndir_id[]" id="apndir_id" value="<?php echo $gtincmt->id; ?>">
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="itr_finyr">Financial Year</label>
                         <input type="text" name="itr_finyr[]" id="itr_finyr" class="form-control" value="<?php echo $gtincmt->itr_finyr; ?>" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upitr_att">Attachment</label>
                         <?php 
                            if($gtincmt->itr_att !='') { 
                         ?>
                          <input type="text" class="form-control" name="oldupitr_att[]" id="oldupitr_att" value="<?php echo $gtincmt->itr_att; ?>" readonly>
                         <input type="hidden" class="form-control" name="upitr_att_u[]"  value="<?php echo $gtincmt->itr_att; ?>">
                         <?php } else { ?>
                          <input type="hidden" class="form-control" name="upitr_att_u[]"  value="">
                           <?php }  ?>
                         <input type="file" class="form-control" name="upitr_att[]" id="upitr_att">
                       </div>
                     </div>
                   <?php if ($x > 1) { ?>
             
              <?php } else {  ?>
                 <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddTR">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddTR" id="add">＋</a>
                      </div>
                   </div>
                </div>
              
              <?php } ?>
                </div>
                <?php $x++; } } else{ ?>
                   
                <div id="append4" class="col-lg-12">  
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="itr_finyr">Financial Year</label>
                         <input type="text" name="itr_finyr[]" id="itr_finyr" class="form-control" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upitr_att">Attachment</label>
                         <input type="file" name="upitr_att[]" id="upitr_att" class="form-control">
                       </div>
                     </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddTR">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddTR" id="add">＋</a>
                      </div>
                   </div>
                  </div> 
                 </div>
                    <!--Else Append Div -->
                  <?php } } ?>

                 </div>
                   <!--End Append Wapper -->
               <!--End Of Income Task Return -->

        <!--Start Of Credit Limit -->
         <label style="color: #900c09;">Credit Limit</label>
           <div  class="row addCRL">
                <?php if ($cnt_fcl==0){  ?> 
                  <div class="col-lg-12">
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="crd_finyr">Financial Year</label>
                         <input type="text" name="crd_finyr[]" id="crd_finyr" class="form-control" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upcrd_att">Attachment</label>
                         <input type="file" name="upcrd_att[]" id="upcrd_att" class="form-control">
                       </div>
                     </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                         <label>Add</label>
                          <div id="AddCL">
                            <a href="javascript:void(0)" class="btn btn-primary btn-xs AddCL" id="add">＋</a>
                          </div>
                       </div>
                      </div> 
                 </div>
             <?php } else { 
                    
              $crdlmqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_jv_client_basic_info` x, `tend_jv_client_fcredit_limit` y WHERE x.`id` = y.`basic_id` AND x.`id`=".$_GET['basic_id']);
                            
                $count_clm = mysqli_num_rows($crdlmqry);
                            
                if($count_clm > 0) {
                $x = 1;
                while($gtcrdlim=mysqli_fetch_object($crdlmqry)) {



                                ?>

                <div id="append5" class="col-lg-12">
                  <input type="hidden" name="apndcl_id[]" id="apndcl_id" value="<?php echo $gtcrdlim->id; ?>">
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="crd_finyr">Financial Year</label>
                         <input type="text" name="crd_finyr[]" id="crd_finyr" class="form-control" value="<?php echo $gtcrdlim->crd_finyr; ?>" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upcrd_att">Attachment</label>
                          <?php 
                            if($gtcrdlim->crd_att !='') { 
                         ?>
                          <input type="text" class="form-control" name="oldupcrd_att[]" id="oldupcrd_att" value="<?php echo $gtcrdlim->crd_att; ?>" readonly>
                         <input type="hidden" class="form-control" name="upcrd_att_u[]"  value="<?php echo $gtcrdlim->crd_att; ?>">
                         <?php } else { ?>
                          <input type="hidden" class="form-control" name="upcrd_att_u[]"  value="">
                           <?php }  ?>
                         <input type="file" class="form-control" name="upcrd_att[]" id="upcrd_att">
                       </div>
                     </div>
                   <?php if ($x > 1) { ?>
             
              <?php } else {  ?>
            <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddCL">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddCL" id="add">＋</a>
                      </div>
                   </div>
                </div>
              
              <?php } ?>
                </div>
                <?php $x++; } } else{ ?>
                   
                <div id="append5" class="col-lg-12">  
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="crd_finyr">Financial Year</label>
                         <input type="text" name="crd_finyr[]" id="crd_finyr" class="form-control" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upcrd_att">Attachment</label>
                         <input type="file" name="upcrd_att[]" id="upcrd_att" class="form-control">
                       </div>
                     </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddCL">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddCL" id="add">＋</a>
                      </div>
                   </div>
                  </div> 
                 </div>
                    <!--Else Append Div -->
                  <?php } } ?>

                 </div>
                   <!--End Append Wapper -->
                   <!--End Of Credit Limit -->
              
     <!--Start Of Cash Credit Limit -->
           <label style="color: #900c09;">Cash Credit Limit</label>
              <div  class="row addCHL">
                <?php if ($cnt_fccl==0){  ?> 
                  <div class="col-lg-12">
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="ccl_finyr">Financial Year</label>
                         <input type="text" name="ccl_finyr[]" id="ccl_finyr" class="form-control" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upccl_att">Attachment</label>
                         <input type="file" name="upccl_att[]" id="upccl_att" class="form-control">
                       </div>
                     </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                         <label>Add</label>
                          <div id="AddCCL">
                            <a href="javascript:void(0)" class="btn btn-primary btn-xs AddCCL" id="add">＋</a>
                          </div>
                       </div>
                      </div> 
                 </div>
             <?php } else { 
                    
              $cclqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_jv_client_basic_info` x, `tend_jv_client_fin_cashclimit` y WHERE x.`id` = y.`basic_id` AND x.`id`=".$_GET['basic_id']);
                            
                $count_cclm = mysqli_num_rows($cclqry);
                            
                if($count_cclm > 0) {
                $x = 1;
                while($gtcclim=mysqli_fetch_object($cclqry)) {



                                ?>

                <div id="append6" class="col-lg-12">
                  <input type="hidden" name="apndccl_id[]" id="apndccl_id" value="<?php echo $gtcclim->id; ?>">
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="ccl_finyr">Financial Year</label>
                         <input type="text" name="ccl_finyr[]" id="ccl_finyr" class="form-control" value="<?php echo $gtcclim->ccl_finyr; ?>" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upccl_att">Attachment</label>
                        <?php 
                            if($gtcclim->ccl_att !='') { 
                         ?>
                          <input type="text" class="form-control" name="oldupccl_att[]" id="oldupccl_att" value="<?php echo $gtcclim->ccl_att; ?>" readonly>
                         <input type="hidden" class="form-control" name="upccl_att_u[]"  value="<?php echo $gtcclim->ccl_att; ?>">
                         <?php } else { ?>
                          <input type="hidden" class="form-control" name="upccl_att_u[]"  value="">
                           <?php }  ?>
                         <input type="file" class="form-control" name="upccl_att[]" id="upccl_att">
                       </div>
                     </div>
                   <?php if ($x > 1) { ?>
             
              <?php } else {  ?>
            <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddCCL">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddCCL" id="add">＋</a>
                      </div>
                   </div>
                </div>
              
              <?php } ?>
                </div>
                <?php $x++; } } else{ ?>
                   
                <div id="append6" class="col-lg-12">  
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="ccl_finyr">Financial Year</label>
                         <input type="text" name="ccl_finyr[]" id="ccl_finyr" class="form-control" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upccl_att">Attachment</label>
                         <input type="file" name="upccl_att[]" id="upccl_att" class="form-control">
                       </div>
                     </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddCCL">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddCCL" id="add">＋</a>
                      </div>
                   </div>
                  </div> 
                 </div>
                    <!--Else Append Div -->
                  <?php } } ?>

                 </div>
                   <!--End Append Wapper -->
                   <!--End Of Cash Credit Limit -->

        <!--Start Of Sovency Certificate Limit -->
           <label style="color: #900c09;">Sovency Certificate Limit</label>
              <div  class="row addSCL">
                <?php if ($cnt_fscl==0){  ?> 
                  <div class="col-lg-12">
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="scl_finyr">Financial Year</label>
                         <input type="text" name="scl_finyr[]" id="scl_finyr" class="form-control" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upscl_att">Attachment</label>
                         <input type="file" name="upscl_att[]" id="upscl_att" class="form-control">
                       </div>
                     </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                         <label>Add</label>
                          <div id="AddSL">
                            <a href="javascript:void(0)" class="btn btn-primary btn-xs AddSL" id="add">＋</a>
                          </div>
                       </div>
                      </div> 
                 </div>
             <?php } else { 
                    
              $svcqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_jv_client_basic_info` x, `tend_jv_client_sovency_certificate_limit` y WHERE x.`id` = y.`basic_id` AND x.`id`=".$_GET['basic_id']);
                            
                $count_svc = mysqli_num_rows($svcqry);
                            
                if($count_svc > 0) {
                $x = 1;
                while($gtsvc=mysqli_fetch_object($svcqry)) {



                                ?>

                <div id="append7" class="col-lg-12">
                  <input type="hidden" name="apndscl_id[]" id="apndscl_id" value="<?php echo $gtsvc->id; ?>">
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="scl_finyr">Financial Year</label>
                         <input type="text" name="scl_finyr[]" id="scl_finyr" class="form-control" value="<?php echo $gtsvc->scl_finyr; ?>" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upscl_att">Attachment</label>
                         <?php 
                            if($gtsvc->scl_att !='') { 
                         ?>
                          <input type="text" class="form-control" name="oldupscl_att[]" id="oldupscl_att" value="<?php echo $gtsvc->scl_att; ?>" readonly>
                         <input type="hidden" class="form-control" name="upscl_att_u[]"  value="<?php echo $gtsvc->scl_att; ?>">
                         <?php } else { ?>
                          <input type="hidden" class="form-control" name="upscl_att_u[]"  value="">
                           <?php }  ?>
                         <input type="file" class="form-control" name="upscl_att[]" id="upscl_att">
                       </div>
                     </div>
                   <?php if ($x > 1) { ?>
             
              <?php } else {  ?>
            <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddSL">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddSL" id="add">＋</a>
                      </div>
                   </div>
                </div>
              
              <?php } ?>
                </div>
                <?php $x++; } } else{ ?>
                   
                <div id="append7" class="col-lg-12">  
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="scl_finyr">Financial Year</label>
                         <input type="text" name="scl_finyr[]" id="scl_finyr" class="form-control" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upscl_att">Attachment</label>
                         <input type="file" name="upscl_att[]" id="upscl_att" class="form-control">
                       </div>
                     </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddSL">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddSL" id="add">＋</a>
                      </div>
                   </div>
                  </div> 
                 </div>
                    <!--Else Append Div -->
                  <?php } } ?>

                 </div>
                   <!--End Append Wapper -->
                   <!--End Of Sovency Certificate Limit -->

                   <!--Start Of Turnover Summary Sheet -->
           <label style="color: #900c09;">Turnover Summary Sheet</label>
              <div  class="row addTOS">
                <?php if ($cnt_ftss==0){  ?> 
                  <div class="col-lg-12">
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="tos_finyr">Financial Year</label>
                         <input type="text" name="tos_finyr[]" id="tos_finyr" class="form-control" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="uptos_att">Attachment</label>
                         <input type="file" name="uptos_att[]" id="uptos_att" class="form-control">
                       </div>
                     </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                         <label>Add</label>
                          <div id="AddTS">
                            <a href="javascript:void(0)" class="btn btn-primary btn-xs AddTS" id="add">＋</a>
                          </div>
                       </div>
                      </div> 
                 </div>
             <?php } else { 
                    
              $tssqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_jv_client_basic_info` x, `tend_jv_client_turnover_summary_sheet` y WHERE x.`id` = y.`basic_id` AND x.`id`=".$_GET['basic_id']);
                            
                $count_tss = mysqli_num_rows($tssqry);
                            
                if($count_tss > 0) {
                $x = 1;
                while($gtturnos=mysqli_fetch_object($tssqry)) {



                                ?>

                <div id="append8" class="col-lg-12">
                  <input type="hidden" name="apndtsv_id[]" id="apndtsv_id" value="<?php echo $gtturnos->id; ?>">
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="tos_finyr">Financial Year</label>
                         <input type="text" name="tos_finyr[]" id="tos_finyr" class="form-control" value="<?php echo $gtturnos->tos_finyr; ?>" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="uptos_att">Attachment</label>
                        <?php 
                            if($gtturnos->tos_att !='') { 
                         ?>
                          <input type="text" class="form-control" name="olduptos_att[]" id="olduptos_att" value="<?php echo $gtturnos->tos_att; ?>" readonly>
                         <input type="hidden" class="form-control" name="uptos_att_u[]"  value="<?php echo $gtturnos->tos_att; ?>">
                         <?php } else { ?>
                          <input type="hidden" class="form-control" name="uptos_att_u[]"  value="">
                           <?php }  ?>
                         <input type="file" class="form-control" name="uptos_att[]" id="uptos_att">
                       </div>
                     </div>
                   <?php if ($x > 1) { ?>
             
              <?php } else {  ?>
            <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddTS">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddTS" id="add">＋</a>
                      </div>
                   </div>
                </div>
              
              <?php } ?>
                </div>
                <?php $x++; } } else{ ?>
                   
                <div id="append8" class="col-lg-12">  
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="tos_finyr">Financial Year</label>
                         <input type="text" name="tos_finyr[]" id="tos_finyr" class="form-control" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="uptos_att">Attachment</label>
                         <input type="file" name="uptos_att[]" id="uptos_att" class="form-control">
                       </div>
                     </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddTS">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddTS" id="add">＋</a>
                      </div>
                   </div>
                  </div> 
                 </div>
                    <!--Else Append Div -->
                  <?php } } ?>

                 </div>
                   <!--End Append Wapper -->
                   <!--End Of Turnover Summary Sheet -->

                   <!--Start Of Net Worth -->
           <label style="color: #900c09;">Net Worth</label>
              <div  class="row addNTW">
                <?php if ($cnt_fcnw==0){  ?> 
                  <div class="col-lg-12">
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="nw_finyr">Financial Year</label>
                         <input type="text" name="nw_finyr[]" id="nw_finyr" class="form-control" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upnw_att">Attachment</label>
                         <input type="file" name="upnw_att[]" id="upnw_att" class="form-control">
                       </div>
                     </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                         <label>Add</label>
                          <div id="AddNW">
                            <a href="javascript:void(0)" class="btn btn-primary btn-xs AddNW" id="add">＋</a>
                          </div>
                       </div>
                      </div> 
                 </div>
             <?php } else { 
                    
              $netwqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_jv_client_basic_info` x, `tend_jv_client_net_worth` y WHERE x.`id` = y.`basic_id` AND x.`id`=".$_GET['basic_id']);
                            
                $count_netw = mysqli_num_rows($netwqry);
                            
                if($count_netw > 0) {
                $x = 1;
                while($gtnetw=mysqli_fetch_object($netwqry)) {



                                ?>

                <div id="append9" class="col-lg-12">
                  <input type="hidden" name="apndnw_id[]" id="apndnw_id" value="<?php echo $gtnetw->id; ?>">
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="nw_finyr">Financial Year</label>
                         <input type="text" name="nw_finyr[]" id="nw_finyr" class="form-control" value="<?php echo $gtnetw->nw_finyr; ?>" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upnw_att">Attachment</label>
  
                         <?php 
                            if($gtnetw->nw_att !='') { 
                         ?>
                          <input type="text" class="form-control" name="oldupnw_att[]" id="oldupnw_att" value="<?php echo $gtnetw->nw_att; ?>" readonly>
                         <input type="hidden" class="form-control" name="upnw_att_u[]"  value="<?php echo $gtnetw->nw_att; ?>">
                         <?php } else { ?>
                          <input type="hidden" class="form-control" name="upnw_att_u[]"  value="">
                           <?php }  ?>
                         <input type="file" class="form-control" name="upnw_att[]" id="upnw_att">
                       </div>
                     </div>
                   <?php if ($x > 1) { ?>
             
              <?php } else {  ?>
            <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddNW">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddNW" id="add">＋</a>
                      </div>
                   </div>
                </div>
              
              <?php } ?>
                </div>
                <?php $x++; } } else{ ?>
                   
                <div id="append9" class="col-lg-12">  
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="nw_finyr">Financial Year</label>
                         <input type="text" name="nw_finyr[]" id="nw_finyr" class="form-control" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upnw_att">Attachment</label>
                         <input type="file" name="upnw_att[]" id="upnw_att" class="form-control">
                       </div>
                     </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddNW">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddNW" id="add">＋</a>
                      </div>
                   </div>
                  </div> 
                 </div>
                    <!--Else Append Div -->
                  <?php } } ?>

                 </div>
                   <!--End Append Wapper -->
                   <!--End Of Net Worth -->

          <!--Start Of Working Capital -->
           <label style="color: #900c09;">Working Capital</label>
              <div  class="row addWRC">
                <?php if ($cnt_fwrc==0){  ?> 
                  <div class="col-lg-12">
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="wrc_finyr">Financial Year</label>
                         <input type="text" name="wrc_finyr[]" id="wrc_finyr" class="form-control" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upwcr_att">Attachment</label>
                         <input type="file" name="upwcr_att[]" id="upwcr_att" class="form-control">
                       </div>
                     </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                         <label>Add</label>
                          <div id="AddWC">
                            <a href="javascript:void(0)" class="btn btn-primary btn-xs AddWC" id="add">＋</a>
                          </div>
                       </div>
                      </div> 
                 </div>
             <?php } else { 
                    
              $wrkcqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_jv_client_basic_info` x, `tend_jv_client_fworking_capital` y WHERE x.`id` = y.`basic_id` AND x.`id`=".$_GET['basic_id']);
                            
                $count_wrkc = mysqli_num_rows($wrkcqry);
                            
                if($count_wrkc > 0) {
                $x = 1;
                while($gtwrkc=mysqli_fetch_object($wrkcqry)) {



                  ?>

                <div id="append10" class="col-lg-12">
                  <input type="hidden" name="apndwc_id[]" id="apndwc_id" value="<?php echo $gtwrkc->id; ?>">
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="wcr_finyr">Financial Year</label>
                         <input type="text" name="wrc_finyr[]" id="wrc_finyr" class="form-control" value="<?php echo $gtwrkc->wrc_finyr; ?>" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="upwcr_finyr">Attachment</label>
                          <?php 
                            if($gtwrkc->wrc_att !='') { 
                         ?>
                          <input type="text" class="form-control" name="oldupwcr_att[]" id="oldupwcr_att" value="<?php echo $gtwrkc->wrc_att; ?>" readonly>
                         <input type="hidden" class="form-control" name="upwcr_att_u[]"  value="<?php echo $gtwrkc->wrc_att; ?>">
                         <?php } else { ?>
                          <input type="hidden" class="form-control" name="upwcr_att_u[]"  value="">
                           <?php }  ?>
                         <input type="file" class="form-control" name="upwcr_att[]" id="upwcr_att">
                       </div>
                     </div>
                   <?php if ($x > 1) { ?>
             
              <?php } else {  ?>
            <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddWC">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddWC" id="add">＋</a>
                      </div>
                   </div>
                </div>
              
              <?php } ?>
                </div>
                <?php $x++; } } else{ ?>
                   
                <div id="append10" class="col-lg-12">  
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="wrc_finyr">Financial Year</label>
                         <input type="text" name="wrc_finyr[]" id="wrc_finyr" class="form-control" autocomplete="off">
                       </div>
                     </div>
                     <div class="col-lg-4">
                       <div class="form-group">
                         <label for="wcr_att">Attachment</label>
                         <input type="file" name="upwcr_att[]" id="upwcr_att" class="form-control">
                       </div>
                     </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddWC">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddWC" id="add">＋</a>
                      </div>
                   </div>
                  </div> 
                 </div>
                    <!--Else Append Div -->
                  <?php } } ?>

                 </div>
                   <!--End Append Wapper -->
                   <!--End Of Working Capital --> 
                   <!-- $cnt_findit,$cnt_fcl,$cnt_fccl,$cnt_fscl,$cnt_ftss,$cnt_fcnw,$cnt_fwrc -->
         <?php if($cnt_findb ==0 && $cnt_findit ==0 && $cnt_fcl ==0 && $cnt_fccl ==0 && $cnt_fscl ==0 && $cnt_ftss ==0 && $cnt_fcnw == 0 && $cnt_fwrc ==0){ ?>
            <input type="submit" name="userfincd" id="userfincd" class="btn btn-success mr-2" value="Submit" style="float: right;">
          <?php } else{ ?>
            <input type="submit" name="upuserfincd" id="upuserfincd" class="btn btn-success mr-2" value="Update" style="float: right;">
          <?php } ?> 
               </div> 
                 <!--/ col-lg-12 -- >
                       
              </div>
               <!--End Of Finance Tab -- >
            </div>
            <!--End Of tab-content -->

              </div>
              <!--/ class="col-xs-9" -->

              <div class="clearfix"></div>

            </div>
            <!-- /class="col-sm-12" -->
      
              </fieldset>

        </form>
        
        <p style="padding-top:20px;">&nbsp;</p>
              
        <!-- //Body Ends Here -->
        </div>
        <!-- /.row -->
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->      

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

  </body>
</html>
