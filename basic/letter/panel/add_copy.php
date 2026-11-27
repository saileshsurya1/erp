<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?> 
<?php
if(isset($_POST['letteraprvl']))
{
   
    $organisation=mysqli_real_escape_string($con,$_POST['orgnstn_id']);

    if ($organisation == '1'){
 $org_nm = 'SI';

    }elseif ($organisation == '2') {
       $org_nm = 'SIPL';
    }else {
       $org_nm = 'SIND';
    }
    $department=mysqli_real_escape_string($con,$_POST['dept_id']);
     if($department == 11){  
           // for Hr starts here
     $letter_type=mysqli_real_escape_string($con,$_POST['letter_type']);     
     $signature_type=mysqli_real_escape_string($con,$_POST['signature_type']);
      $letter_to=mysqli_real_escape_string($con,$_POST['letter_to']);
      $letter_category_type=mysqli_real_escape_string($con,$_POST['letter_category_type']);
      if($letter_category_type == 'Offer letter'){
        $ltr_ctg_typ = 'OL';
      }elseif ($letter_category_type == 'Appointment letter') {
        $ltr_ctg_typ ='AL';
      }elseif ($letter_category_type == 'Confirmation letter') {
        $ltr_ctg_typ ='CL';
      }elseif ($letter_category_type == 'Warning letter') {
        $ltr_ctg_typ ='WL';
      }elseif ($letter_category_type == 'Termination letter') {
        $ltr_ctg_typ ='TL';
      }elseif ($letter_category_type == 'Increment letter') {
        $ltr_ctg_typ ='IL';
      }elseif ($letter_category_type == 'Promotion letter') {
        $ltr_ctg_typ ='PL';
      }elseif ($letter_category_type == 'Transfer letter') {
        $ltr_ctg_typ ='TFL';
      }elseif ($letter_category_type == 'Demotion letter') {
        $ltr_ctg_typ ='DL';
      }else  {
        $ltr_ctg_typ ='TSL';
      }                      
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);
      if($branch_office == 'Bhubaneswar'){
$ofc = 'BBS';
      }
      else {
       $ofc = 'GUR'; 
      }
 if (date('m') > 3) { $fncl_year = date('Y')."-".(date('y') +1); } else { $fncl_year = (date('Y')-1)."-".date('y'); }

     $nw_qry = mysqli_query($con,"SELECT `letter_no` FROM `ltr_details` WHERE `status`='1' ORDER BY `id` DESC limit 1 ");
     $get_ltr_no = mysqli_fetch_object($nw_qry);
     if(mysqli_num_rows($nw_qry) > 0 ){
      $ltr_lst_no = $get_ltr_no->letter_no;
      $exp = explode("/",$ltr_lst_no);
      $lst_no = $exp[4]+1;
     } 
     else {
 $lst_no = '1';
     }
     $letter_no = ''.$org_nm.'/HR-'.$ltr_ctg_typ.'/BO-'.$ofc.'/'.$fncl_year.'/'.$lst_no.'';
      $dept_head=mysqli_real_escape_string($con,$_POST['dept_head']);
     $signing_auth=mysqli_real_escape_string($con,$_POST['signing_auth']); 
      $salutation=mysqli_real_escape_string($con,$_POST['salutation']); 
      $letter_by = $_SESSION['ERP_SESS_ID'];
      $letter_status = 0;
      $subject=mysqli_real_escape_string($con,$_POST['subject']);
     $reference=mysqli_real_escape_string($con,$_POST['reference']);     
     $kind_attention=mysqli_real_escape_string($con,$_POST['kind_attention']);
     $through_proper_channel=mysqli_real_escape_string($con,$_POST['through_proper_channel']);
    $body=mysqli_real_escape_string($con,$_POST['body']);
     $c_c=mysqli_real_escape_string($con,$_POST['c_c']);     
     $b_cc=mysqli_real_escape_string($con,$_POST['b_cc']);
   $created_on = date('Y-m-d H:i:s');
   $sql = mysqli_query($con,"INSERT INTO `ltr_details`(`organisation`,`department`,`letter_type`,`signature_type`,`letter_to`,`letter_category_type`,`letter_no`,`branch_office`,`dept_head`,`signing_auth`,`salutation`,`letter_by`,`letter_status`,`subject`,`reference`,`kind_attention`,`through_proper_channel`,`body`,`cc`,`bcc`,`created_on`,`status`)VALUES('$organisation','$department','$letter_type','$signature_type','$letter_to',
    '$letter_category_type','$letter_no','$branch_office','$dept_head','$signing_auth','$salutation','$letter_by','$letter_status','$subject','$reference','$kind_attention','$through_proper_channel','$body','$c_c','$b_cc','$created_on','1')");


  
} 
// for hr end here...



// for project you can put condition here 

else  if($department == 6){ 

// write your respective things here....
 $letter_type=mysqli_real_escape_string($con,$_POST['letter_type']);     
     $signature_type=mysqli_real_escape_string($con,$_POST['signature_type']);
      $letter_to=mysqli_real_escape_string($con,$_POST['letter_to1']);
      $letter_category_type=mysqli_real_escape_string($con,$_POST['letter_category_type1']); 
       if($letter_category_type == 'Offer letter'){
        $ltr_ctg_typ = 'OL';
      }elseif ($letter_category_type == 'Appointment letter') {
        $ltr_ctg_typ ='AL';
      }elseif ($letter_category_type == 'Confirmation letter') {
        $ltr_ctg_typ ='CL';
      }elseif ($letter_category_type == 'Warning letter') {
        $ltr_ctg_typ ='WL';
      }elseif ($letter_category_type == 'Termination letter') {
        $ltr_ctg_typ ='TL';
      }elseif ($letter_category_type == 'Increment letter') {
        $ltr_ctg_typ ='IL';
      }elseif ($letter_category_type == 'Promotion letter') {
        $ltr_ctg_typ ='PL';
      }elseif ($letter_category_type == 'Transfer letter') {
        $ltr_ctg_typ ='TFL';
      }elseif ($letter_category_type == 'Demotion letter') {
        $ltr_ctg_typ ='DL';
      }elseif ($letter_category_type == 'Temporary Suspension letter') {
        $ltr_ctg_typ ='TSL';
      }else  {
        $ltr_ctg_typ ='OT';
      }                      
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);
      if($branch_office == 'Bhubaneswar'){
$ofc = 'BBS';
      }
      else {
       $ofc = 'GUR'; 
      }
 if (date('m') > 3) { $fncl_year = date('Y')."-".(date('y') +1); } else { $fncl_year = (date('Y')-1)."-".date('y'); }

     $nw_qry = mysqli_query($con,"SELECT `letter_no` FROM `ltr_project_details` WHERE `status`='1' ORDER BY `id` DESC limit 1 ");
     $get_ltr_no = mysqli_fetch_object($nw_qry);
     if(mysqli_num_rows($nw_qry) > 0 ){
      $ltr_lst_no = $get_ltr_no->letter_no;
      $exp = explode("/",$ltr_lst_no);
      $lst_no = $exp[4]+1;
     } 
     else {
 $lst_no = '1';
     }
     $letter_no = ''.$org_nm.'/PR-'.$ltr_ctg_typ.'/BO-'.$ofc.'/'.$fncl_year.'/'.$lst_no.'';       
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);
    
      $dept_head=mysqli_real_escape_string($con,$_POST['dept_head']);
     $signing_auth=mysqli_real_escape_string($con,$_POST['signing_auth']); 
      $salutation=mysqli_real_escape_string($con,$_POST['salutation']); 
      $letter_by = $_SESSION['ERP_SESS_ID'];
      $letter_status = 0;
      $subject=mysqli_real_escape_string($con,$_POST['subject']);
     $reference=mysqli_real_escape_string($con,$_POST['reference']);     
     $kind_attention=mysqli_real_escape_string($con,$_POST['kind_attention']);
     $through_proper_channel=mysqli_real_escape_string($con,$_POST['through_proper_channel']);
    $body=mysqli_real_escape_string($con,$_POST['body']);
     $c_c=mysqli_real_escape_string($con,$_POST['c_c']);     
     $b_cc=mysqli_real_escape_string($con,$_POST['b_cc']);
   $created_on = date('Y-m-d H:i:s');
   $sql = mysqli_query($con,"INSERT INTO `ltr_project_details`(`organisation`,`department`,`letter_type`,`signature_type`,`letter_to`,`letter_category_type`,`letter_no`,`branch_office`,`dept_head`,`signing_auth`,`salutation`,`letter_by`,`letter_status`,`subject`,`reference`,`kind_attention`,`through_proper_channel`,`body`,`cc`,`bcc`,`created_on`,`status`)VALUES('$organisation','$department','$letter_type','$signature_type','$letter_to','$letter_category_type','$letter_no','$branch_office','$dept_head','$signing_auth','$salutation','$letter_by','$letter_status','$subject','$reference','$kind_attention','$through_proper_channel','$body','$c_c','$b_cc','$created_on','1')");
  
}
// for project ends here

else  if($department == 10){ //for purchase starts

// write your respective things here....
 $letter_type=mysqli_real_escape_string($con,$_POST['letter_type']);     
     $signature_type=mysqli_real_escape_string($con,$_POST['signature_type']);
      $letter_to=mysqli_real_escape_string($con,$_POST['letter_to1']);
      $letter_category_type=mysqli_real_escape_string($con,$_POST['letter_category_type1']);
           if($letter_category_type == 'Offer letter'){
        $ltr_ctg_typ = 'OL';
      }elseif ($letter_category_type == 'Appointment letter') {
        $ltr_ctg_typ ='AL';
      }elseif ($letter_category_type == 'Confirmation letter') {
        $ltr_ctg_typ ='CL';
      }elseif ($letter_category_type == 'Warning letter') {
        $ltr_ctg_typ ='WL';
      }elseif ($letter_category_type == 'Termination letter') {
        $ltr_ctg_typ ='TL';
      }elseif ($letter_category_type == 'Increment letter') {
        $ltr_ctg_typ ='IL';
      }elseif ($letter_category_type == 'Promotion letter') {
        $ltr_ctg_typ ='PL';
      }elseif ($letter_category_type == 'Transfer letter') {
        $ltr_ctg_typ ='TFL';
      }elseif ($letter_category_type == 'Demotion letter') {
        $ltr_ctg_typ ='DL';
      }elseif ($letter_category_type == 'Temporary Suspension letter') {
        $ltr_ctg_typ ='TSL';
      }else  {
        $ltr_ctg_typ ='OT';
      }                                        
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);
      if($branch_office == 'Bhubaneswar'){
$ofc = 'BBS';
      }
      else {
       $ofc = 'GUR'; 
      }
 if (date('m') > 3) { $fncl_year = date('Y')."-".(date('y') +1); } else { $fncl_year = (date('Y')-1)."-".date('y'); }

     $nw_qry = mysqli_query($con,"SELECT `letter_no` FROM `ltr_purchase_details` WHERE `status`='1' ORDER BY `id` DESC limit 1 ");
     $get_ltr_no = mysqli_fetch_object($nw_qry);
     if(mysqli_num_rows($nw_qry) > 0 ){
      $ltr_lst_no = $get_ltr_no->letter_no;
      $exp = explode("/",$ltr_lst_no);
      $lst_no = $exp[4]+1;
     } 
     else {
 $lst_no = '1';
     }
     $letter_no = ''.$org_nm.'/PUR-'.$ltr_ctg_typ.'/BO-'.$ofc.'/'.$fncl_year.'/'.$lst_no.'';
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);

    
      $dept_head=mysqli_real_escape_string($con,$_POST['dept_head']);
     $signing_auth=mysqli_real_escape_string($con,$_POST['signing_auth']); 
         $salutation=mysqli_real_escape_string($con,$_POST['salutation']);
      $letter_by = $_SESSION['ERP_SESS_ID'];
      $letter_status = 0;
      $subject=mysqli_real_escape_string($con,$_POST['subject']);
     $reference=mysqli_real_escape_string($con,$_POST['reference']);     
     $kind_attention=mysqli_real_escape_string($con,$_POST['kind_attention']);
     $through_proper_channel=mysqli_real_escape_string($con,$_POST['through_proper_channel']);
    $body=mysqli_real_escape_string($con,$_POST['body']);
     $c_c=mysqli_real_escape_string($con,$_POST['c_c']);     
     $b_cc=mysqli_real_escape_string($con,$_POST['b_cc']);
   $created_on = date('Y-m-d H:i:s');
   $sql = mysqli_query($con,"INSERT INTO `ltr_purchase_details`(`organisation`,`department`,`letter_type`,`signature_type`,`letter_to`,`letter_category_type`,`letter_no`,`branch_office`,`dept_head`,`signing_auth`,`salutation`,`letter_by`,`letter_status`,`subject`,`reference`,`kind_attention`,`through_proper_channel`,`body`,`cc`,`bcc`,`created_on`,`status`)VALUES('$organisation','$department','$letter_type','$signature_type','$letter_to','$letter_category_type','$letter_no','$branch_office','$dept_head','$signing_auth','$salutation','$letter_by','$letter_status','$subject','$reference','$kind_attention','$through_proper_channel','$body','$c_c','$b_cc','$created_on','1')");
}//for purchase ends here
else  if($department == 8){ //for collection starts

// write your respective things here....
 $letter_type=mysqli_real_escape_string($con,$_POST['letter_type']);     
     $signature_type=mysqli_real_escape_string($con,$_POST['signature_type']);
      $letter_to=mysqli_real_escape_string($con,$_POST['letter_to1']);
      $letter_category_type=mysqli_real_escape_string($con,$_POST['letter_category_type1']);
           if($letter_category_type == 'Offer letter'){
        $ltr_ctg_typ = 'OL';
      }elseif ($letter_category_type == 'Appointment letter') {
        $ltr_ctg_typ ='AL';
      }elseif ($letter_category_type == 'Confirmation letter') {
        $ltr_ctg_typ ='CL';
      }elseif ($letter_category_type == 'Warning letter') {
        $ltr_ctg_typ ='WL';
      }elseif ($letter_category_type == 'Termination letter') {
        $ltr_ctg_typ ='TL';
      }elseif ($letter_category_type == 'Increment letter') {
        $ltr_ctg_typ ='IL';
      }elseif ($letter_category_type == 'Promotion letter') {
        $ltr_ctg_typ ='PL';
      }elseif ($letter_category_type == 'Transfer letter') {
        $ltr_ctg_typ ='TFL';
      }elseif ($letter_category_type == 'Demotion letter') {
        $ltr_ctg_typ ='DL';
      }elseif ($letter_category_type == 'Temporary Suspension letter') {
        $ltr_ctg_typ ='TSL';
      }else  {
        $ltr_ctg_typ ='OT';
      }                                        
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);
      if($branch_office == 'Bhubaneswar'){
$ofc = 'BBS';
      }
      else {
       $ofc = 'GUR'; 
      }
 if (date('m') > 3) { $fncl_year = date('Y')."-".(date('y') +1); } else { $fncl_year = (date('Y')-1)."-".date('y'); }

     $nw_qry = mysqli_query($con,"SELECT `letter_no` FROM `ltr_collection_details` WHERE `status`='1' ORDER BY `id` DESC limit 1 ");
     $get_ltr_no = mysqli_fetch_object($nw_qry);
     if(mysqli_num_rows($nw_qry) > 0 ){
      $ltr_lst_no = $get_ltr_no->letter_no;
      $exp = explode("/",$ltr_lst_no);
      $lst_no = $exp[4]+1;
     } 
     else {
 $lst_no = '1';
     }
     $letter_no = ''.$org_nm.'/COL-'.$ltr_ctg_typ.'/BO-'.$ofc.'/'.$fncl_year.'/'.$lst_no.'';
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);

    
      $dept_head=mysqli_real_escape_string($con,$_POST['dept_head']);
     $signing_auth=mysqli_real_escape_string($con,$_POST['signing_auth']); 
         $salutation=mysqli_real_escape_string($con,$_POST['salutation']);
      $letter_by = $_SESSION['ERP_SESS_ID'];
      $letter_status = 0;
      $subject=mysqli_real_escape_string($con,$_POST['subject']);
     $reference=mysqli_real_escape_string($con,$_POST['reference']);     
     $kind_attention=mysqli_real_escape_string($con,$_POST['kind_attention']);
     $through_proper_channel=mysqli_real_escape_string($con,$_POST['through_proper_channel']);
    $body=mysqli_real_escape_string($con,$_POST['body']);
     $c_c=mysqli_real_escape_string($con,$_POST['c_c']);     
     $b_cc=mysqli_real_escape_string($con,$_POST['b_cc']);
   $created_on = date('Y-m-d H:i:s');
   $sql = mysqli_query($con,"INSERT INTO `ltr_collection_details`(`organisation`,`department`,`letter_type`,`signature_type`,`letter_to`,`letter_category_type`,`letter_no`,`branch_office`,`dept_head`,`signing_auth`,`salutation`,`letter_by`,`letter_status`,`subject`,`reference`,`kind_attention`,`through_proper_channel`,`body`,`cc`,`bcc`,`created_on`,`status`)VALUES('$organisation','$department','$letter_type','$signature_type','$letter_to','$letter_category_type','$letter_no','$branch_office','$dept_head','$signing_auth','$salutation','$letter_by','$letter_status','$subject','$reference','$kind_attention','$through_proper_channel','$body','$c_c','$b_cc','$created_on','1')");
}//for collection ends here
else  if($department == 3){ //for tender starts

// write your respective things here....
 $letter_type=mysqli_real_escape_string($con,$_POST['letter_type']);     
     $signature_type=mysqli_real_escape_string($con,$_POST['signature_type']);
      $letter_to=mysqli_real_escape_string($con,$_POST['letter_to1']);
      $letter_category_type=mysqli_real_escape_string($con,$_POST['letter_category_type1']);
           if($letter_category_type == 'Offer letter'){
        $ltr_ctg_typ = 'OL';
      }elseif ($letter_category_type == 'Appointment letter') {
        $ltr_ctg_typ ='AL';
      }elseif ($letter_category_type == 'Confirmation letter') {
        $ltr_ctg_typ ='CL';
      }elseif ($letter_category_type == 'Warning letter') {
        $ltr_ctg_typ ='WL';
      }elseif ($letter_category_type == 'Termination letter') {
        $ltr_ctg_typ ='TL';
      }elseif ($letter_category_type == 'Increment letter') {
        $ltr_ctg_typ ='IL';
      }elseif ($letter_category_type == 'Promotion letter') {
        $ltr_ctg_typ ='PL';
      }elseif ($letter_category_type == 'Transfer letter') {
        $ltr_ctg_typ ='TFL';
      }elseif ($letter_category_type == 'Demotion letter') {
        $ltr_ctg_typ ='DL';
      }elseif ($letter_category_type == 'Temporary Suspension letter') {
        $ltr_ctg_typ ='TSL';
      }else  {
        $ltr_ctg_typ ='OT';
      }                                         
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);
      if($branch_office == 'Bhubaneswar'){
$ofc = 'BBS';
      }
      else {
       $ofc = 'GUR'; 
      }
 if (date('m') > 3) { $fncl_year = date('Y')."-".(date('y') +1); } else { $fncl_year = (date('Y')-1)."-".date('y'); }

     $nw_qry = mysqli_query($con,"SELECT `letter_no` FROM `ltr_tender_details` WHERE `status`='1' ORDER BY `id` DESC limit 1 ");
     $get_ltr_no = mysqli_fetch_object($nw_qry);
     if(mysqli_num_rows($nw_qry) > 0 ){
      $ltr_lst_no = $get_ltr_no->letter_no;
      $exp = explode("/",$ltr_lst_no);
      $lst_no = $exp[4]+1;
     } 
     else {
 $lst_no = '1';
     }
     $letter_no = ''.$org_nm.'/TR-'.$ltr_ctg_typ.'/BO-'.$ofc.'/'.$fncl_year.'/'.$lst_no.'';
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);

    
      $dept_head=mysqli_real_escape_string($con,$_POST['dept_head']);
     $signing_auth=mysqli_real_escape_string($con,$_POST['signing_auth']); 
         $salutation=mysqli_real_escape_string($con,$_POST['salutation']);
      $letter_by = $_SESSION['ERP_SESS_ID'];
      $letter_status = 0;
      $subject=mysqli_real_escape_string($con,$_POST['subject']);
     $reference=mysqli_real_escape_string($con,$_POST['reference']);     
     $kind_attention=mysqli_real_escape_string($con,$_POST['kind_attention']);
     $through_proper_channel=mysqli_real_escape_string($con,$_POST['through_proper_channel']);
    $body=mysqli_real_escape_string($con,$_POST['body']);
     $c_c=mysqli_real_escape_string($con,$_POST['c_c']);     
     $b_cc=mysqli_real_escape_string($con,$_POST['b_cc']);
   $created_on = date('Y-m-d H:i:s');
   $sql = mysqli_query($con,"INSERT INTO `ltr_tender_details`(`organisation`,`department`,`letter_type`,`signature_type`,`letter_to`,`letter_category_type`,`letter_no`,`branch_office`,`dept_head`,`signing_auth`,`salutation`,`letter_by`,`letter_status`,`subject`,`reference`,`kind_attention`,`through_proper_channel`,`body`,`cc`,`bcc`,`created_on`,`status`)VALUES('$organisation','$department','$letter_type','$signature_type','$letter_to','$letter_category_type','$letter_no','$branch_office','$dept_head','$signing_auth','$salutation','$letter_by','$letter_status','$subject','$reference','$kind_attention','$through_proper_channel','$body','$c_c','$b_cc','$created_on','1')");
}//for tender ends here
else  if($department == 2){ //for finance starts

// write your respective things here....
 $letter_type=mysqli_real_escape_string($con,$_POST['letter_type']);     
     $signature_type=mysqli_real_escape_string($con,$_POST['signature_type']);
      $letter_to=mysqli_real_escape_string($con,$_POST['letter_to1']);
      $letter_category_type=mysqli_real_escape_string($con,$_POST['letter_category_type1']);
           if($letter_category_type == 'Offer letter'){
        $ltr_ctg_typ = 'OL';
      }elseif ($letter_category_type == 'Appointment letter') {
        $ltr_ctg_typ ='AL';
      }elseif ($letter_category_type == 'Confirmation letter') {
        $ltr_ctg_typ ='CL';
      }elseif ($letter_category_type == 'Warning letter') {
        $ltr_ctg_typ ='WL';
      }elseif ($letter_category_type == 'Termination letter') {
        $ltr_ctg_typ ='TL';
      }elseif ($letter_category_type == 'Increment letter') {
        $ltr_ctg_typ ='IL';
      }elseif ($letter_category_type == 'Promotion letter') {
        $ltr_ctg_typ ='PL';
      }elseif ($letter_category_type == 'Transfer letter') {
        $ltr_ctg_typ ='TFL';
      }elseif ($letter_category_type == 'Demotion letter') {
        $ltr_ctg_typ ='DL';
      }elseif ($letter_category_type == 'Temporary Suspension letter') {
        $ltr_ctg_typ ='TSL';
      }else  {
        $ltr_ctg_typ ='OT';
      }                               
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);
      if($branch_office == 'Bhubaneswar'){
$ofc = 'BBS';
      }
      else {
       $ofc = 'GUR'; 
      }
 if (date('m') > 3) { $fncl_year = date('Y')."-".(date('y') +1); } else { $fncl_year = (date('Y')-1)."-".date('y'); }

     $nw_qry = mysqli_query($con,"SELECT `letter_no` FROM `ltr_finance_details` WHERE `status`='1' ORDER BY `id` DESC limit 1 ");
     $get_ltr_no = mysqli_fetch_object($nw_qry);
     if(mysqli_num_rows($nw_qry) > 0 ){
      $ltr_lst_no = $get_ltr_no->letter_no;
      $exp = explode("/",$ltr_lst_no);
      $lst_no = $exp[4]+1;
     } 
     else {
 $lst_no = '1';
     }
     $letter_no = ''.$org_nm.'/FIN-'.$ltr_ctg_typ.'/BO-'.$ofc.'/'.$fncl_year.'/'.$lst_no.'';
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);
      $dept_head=mysqli_real_escape_string($con,$_POST['dept_head']);
     $signing_auth=mysqli_real_escape_string($con,$_POST['signing_auth']); 
         $salutation=mysqli_real_escape_string($con,$_POST['salutation']);
      $letter_by = $_SESSION['ERP_SESS_ID'];
      $letter_status = 0;
      $subject=mysqli_real_escape_string($con,$_POST['subject']);
     $reference=mysqli_real_escape_string($con,$_POST['reference']);     
     $kind_attention=mysqli_real_escape_string($con,$_POST['kind_attention']);
     $through_proper_channel=mysqli_real_escape_string($con,$_POST['through_proper_channel']);
    $body=mysqli_real_escape_string($con,$_POST['body']);
     $c_c=mysqli_real_escape_string($con,$_POST['c_c']);     
     $b_cc=mysqli_real_escape_string($con,$_POST['b_cc']);
   $created_on = date('Y-m-d H:i:s');
   $sql = mysqli_query($con,"INSERT INTO `ltr_finance_details`(`organisation`,`department`,`letter_type`,`signature_type`,`letter_to`,`letter_category_type`,`letter_no`,`branch_office`,`dept_head`,`signing_auth`,`salutation`,`letter_by`,`letter_status`,`subject`,`reference`,`kind_attention`,`through_proper_channel`,`body`,`cc`,`bcc`,`created_on`,`status`)VALUES('$organisation','$department','$letter_type','$signature_type','$letter_to','$letter_category_type','$letter_no','$branch_office','$dept_head','$signing_auth','$salutation','$letter_by','$letter_status','$subject','$reference','$kind_attention','$through_proper_channel','$body','$c_c','$b_cc','$created_on','1')");
}//for finance ends here

else  if($department == 9){ //for commercial starts

// write your respective things here....
 $letter_type=mysqli_real_escape_string($con,$_POST['letter_type']);     
     $signature_type=mysqli_real_escape_string($con,$_POST['signature_type']);
      $letter_to=mysqli_real_escape_string($con,$_POST['letter_to1']);
      $letter_category_type=mysqli_real_escape_string($con,$_POST['letter_category_type1']);
           if($letter_category_type == 'Offer letter'){
        $ltr_ctg_typ = 'OL';
      }elseif ($letter_category_type == 'Appointment letter') {
        $ltr_ctg_typ ='AL';
      }elseif ($letter_category_type == 'Confirmation letter') {
        $ltr_ctg_typ ='CL';
      }elseif ($letter_category_type == 'Warning letter') {
        $ltr_ctg_typ ='WL';
      }elseif ($letter_category_type == 'Termination letter') {
        $ltr_ctg_typ ='TL';
      }elseif ($letter_category_type == 'Increment letter') {
        $ltr_ctg_typ ='IL';
      }elseif ($letter_category_type == 'Promotion letter') {
        $ltr_ctg_typ ='PL';
      }elseif ($letter_category_type == 'Transfer letter') {
        $ltr_ctg_typ ='TFL';
      }elseif ($letter_category_type == 'Demotion letter') {
        $ltr_ctg_typ ='DL';
      }elseif ($letter_category_type == 'Temporary Suspension letter') {
        $ltr_ctg_typ ='TSL';
      }else  {
        $ltr_ctg_typ ='OT';
      }                                         
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);
      if($branch_office == 'Bhubaneswar'){
$ofc = 'BBS';
      }
      else {
       $ofc = 'GUR'; 
      }
 if (date('m') > 3) { $fncl_year = date('Y')."-".(date('y') +1); } else { $fncl_year = (date('Y')-1)."-".date('y'); }

     $nw_qry = mysqli_query($con,"SELECT `letter_no` FROM `ltr_commercial_details` WHERE `status`='1' ORDER BY `id` DESC limit 1 ");
     $get_ltr_no = mysqli_fetch_object($nw_qry);
     if(mysqli_num_rows($nw_qry) > 0 ){
      $ltr_lst_no = $get_ltr_no->letter_no;
      $exp = explode("/",$ltr_lst_no);
      $lst_no = $exp[4]+1;
     } 
     else {
 $lst_no = '1';
     }
     $letter_no = ''.$org_nm.'/COM-'.$ltr_ctg_typ.'/BO-'.$ofc.'/'.$fncl_year.'/'.$lst_no.'';
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);

    
      $dept_head=mysqli_real_escape_string($con,$_POST['dept_head']);
     $signing_auth=mysqli_real_escape_string($con,$_POST['signing_auth']); 
         $salutation=mysqli_real_escape_string($con,$_POST['salutation']);
      $letter_by = $_SESSION['ERP_SESS_ID'];
      $letter_status = 0;
      $subject=mysqli_real_escape_string($con,$_POST['subject']);
     $reference=mysqli_real_escape_string($con,$_POST['reference']);     
     $kind_attention=mysqli_real_escape_string($con,$_POST['kind_attention']);
     $through_proper_channel=mysqli_real_escape_string($con,$_POST['through_proper_channel']);
    $body=mysqli_real_escape_string($con,$_POST['body']);
     $c_c=mysqli_real_escape_string($con,$_POST['c_c']);     
     $b_cc=mysqli_real_escape_string($con,$_POST['b_cc']);
   $created_on = date('Y-m-d H:i:s');
   $sql = mysqli_query($con,"INSERT INTO `ltr_commercial_details`(`organisation`,`department`,`letter_type`,`signature_type`,`letter_to`,`letter_category_type`,`letter_no`,`branch_office`,`dept_head`,`signing_auth`,`salutation`,`letter_by`,`letter_status`,`subject`,`reference`,`kind_attention`,`through_proper_channel`,`body`,`cc`,`bcc`,`created_on`,`status`)VALUES('$organisation','$department','$letter_type','$signature_type','$letter_to','$letter_category_type','$letter_no','$branch_office','$dept_head','$signing_auth','$salutation','$letter_by','$letter_status','$subject','$reference','$kind_attention','$through_proper_channel','$body','$c_c','$b_cc','$created_on','1')");
}//commercial ends here
else  if($department == 13){ //for marketing starts

// write your respective things here....
 $letter_type=mysqli_real_escape_string($con,$_POST['letter_type']);     
     $signature_type=mysqli_real_escape_string($con,$_POST['signature_type']);
      $letter_to=mysqli_real_escape_string($con,$_POST['letter_to1']);
      $letter_category_type=mysqli_real_escape_string($con,$_POST['letter_category_type1']);
           if($letter_category_type == 'Offer letter'){
        $ltr_ctg_typ = 'OL';
      }elseif ($letter_category_type == 'Appointment letter') {
        $ltr_ctg_typ ='AL';
      }elseif ($letter_category_type == 'Confirmation letter') {
        $ltr_ctg_typ ='CL';
      }elseif ($letter_category_type == 'Warning letter') {
        $ltr_ctg_typ ='WL';
      }elseif ($letter_category_type == 'Termination letter') {
        $ltr_ctg_typ ='TL';
      }elseif ($letter_category_type == 'Increment letter') {
        $ltr_ctg_typ ='IL';
      }elseif ($letter_category_type == 'Promotion letter') {
        $ltr_ctg_typ ='PL';
      }elseif ($letter_category_type == 'Transfer letter') {
        $ltr_ctg_typ ='TFL';
      }elseif ($letter_category_type == 'Demotion letter') {
        $ltr_ctg_typ ='DL';
      }elseif ($letter_category_type == 'Temporary Suspension letter') {
        $ltr_ctg_typ ='TSL';
      }else  {
        $ltr_ctg_typ ='OT';
      }                                         
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);
      if($branch_office == 'Bhubaneswar'){
$ofc = 'BBS';
      }
      else {
       $ofc = 'GUR'; 
      }
 if (date('m') > 3) { $fncl_year = date('Y')."-".(date('y') +1); } else { $fncl_year = (date('Y')-1)."-".date('y'); }

     $nw_qry = mysqli_query($con,"SELECT `letter_no` FROM `ltr_marketing_details` WHERE `status`='1' ORDER BY `id` DESC limit 1 ");
     $get_ltr_no = mysqli_fetch_object($nw_qry);
     if(mysqli_num_rows($nw_qry) > 0 ){
      $ltr_lst_no = $get_ltr_no->letter_no;
      $exp = explode("/",$ltr_lst_no);
      $lst_no = $exp[4]+1;
     } 
     else {
 $lst_no = '1';
     }
     $letter_no = ''.$org_nm.'/MAR-'.$ltr_ctg_typ.'/BO-'.$ofc.'/'.$fncl_year.'/'.$lst_no.'';
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);

    
      $dept_head=mysqli_real_escape_string($con,$_POST['dept_head']);
     $signing_auth=mysqli_real_escape_string($con,$_POST['signing_auth']); 
         $salutation=mysqli_real_escape_string($con,$_POST['salutation']);
      $letter_by = $_SESSION['ERP_SESS_ID'];
      $letter_status = 0;
      $subject=mysqli_real_escape_string($con,$_POST['subject']);
     $reference=mysqli_real_escape_string($con,$_POST['reference']);     
     $kind_attention=mysqli_real_escape_string($con,$_POST['kind_attention']);
     $through_proper_channel=mysqli_real_escape_string($con,$_POST['through_proper_channel']);
    $body=mysqli_real_escape_string($con,$_POST['body']);
     $c_c=mysqli_real_escape_string($con,$_POST['c_c']);     
     $b_cc=mysqli_real_escape_string($con,$_POST['b_cc']);
   $created_on = date('Y-m-d H:i:s');
   $sql = mysqli_query($con,"INSERT INTO `ltr_marketing_details`(`organisation`,`department`,`letter_type`,`signature_type`,`letter_to`,`letter_category_type`,`letter_no`,`branch_office`,`dept_head`,`signing_auth`,`salutation`,`letter_by`,`letter_status`,`subject`,`reference`,`kind_attention`,`through_proper_channel`,`body`,`cc`,`bcc`,`created_on`,`status`)VALUES('$organisation','$department','$letter_type','$signature_type','$letter_to','$letter_category_type','$letter_no','$branch_office','$dept_head','$signing_auth','$salutation','$letter_by','$letter_status','$subject','$reference','$kind_attention','$through_proper_channel','$body','$c_c','$b_cc','$created_on','1')");
}//marketing ends here
else  if($department == 7){ //for maintenance starts

// write your respective things here....
 $letter_type=mysqli_real_escape_string($con,$_POST['letter_type']);     
     $signature_type=mysqli_real_escape_string($con,$_POST['signature_type']);
      $letter_to=mysqli_real_escape_string($con,$_POST['letter_to1']);
      $letter_category_type=mysqli_real_escape_string($con,$_POST['letter_category_type1']);
           if($letter_category_type == 'Offer letter'){
        $ltr_ctg_typ = 'OL';
      }elseif ($letter_category_type == 'Appointment letter') {
        $ltr_ctg_typ ='AL';
      }elseif ($letter_category_type == 'Confirmation letter') {
        $ltr_ctg_typ ='CL';
      }elseif ($letter_category_type == 'Warning letter') {
        $ltr_ctg_typ ='WL';
      }elseif ($letter_category_type == 'Termination letter') {
        $ltr_ctg_typ ='TL';
      }elseif ($letter_category_type == 'Increment letter') {
        $ltr_ctg_typ ='IL';
      }elseif ($letter_category_type == 'Promotion letter') {
        $ltr_ctg_typ ='PL';
      }elseif ($letter_category_type == 'Transfer letter') {
        $ltr_ctg_typ ='TFL';
      }elseif ($letter_category_type == 'Demotion letter') {
        $ltr_ctg_typ ='DL';
      }elseif ($letter_category_type == 'Temporary Suspension letter') {
        $ltr_ctg_typ ='TSL';
      }else  {
        $ltr_ctg_typ ='OT';
      }                                         
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);
      if($branch_office == 'Bhubaneswar'){
$ofc = 'BBS';
      }
      else {
       $ofc = 'GUR'; 
      }
 if (date('m') > 3) { $fncl_year = date('Y')."-".(date('y') +1); } else { $fncl_year = (date('Y')-1)."-".date('y'); }

     $nw_qry = mysqli_query($con,"SELECT `letter_no` FROM `ltr_maintenance_details` WHERE `status`='1' ORDER BY `id` DESC limit 1 ");
     $get_ltr_no = mysqli_fetch_object($nw_qry);
     if(mysqli_num_rows($nw_qry) > 0 ){
      $ltr_lst_no = $get_ltr_no->letter_no;
      $exp = explode("/",$ltr_lst_no);
      $lst_no = $exp[4]+1;
     } 
     else {
 $lst_no = '1';
     }
     $letter_no = ''.$org_nm.'/MAIN-'.$ltr_ctg_typ.'/BO-'.$ofc.'/'.$fncl_year.'/'.$lst_no.'';
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);

    
      $dept_head=mysqli_real_escape_string($con,$_POST['dept_head']);
     $signing_auth=mysqli_real_escape_string($con,$_POST['signing_auth']); 
         $salutation=mysqli_real_escape_string($con,$_POST['salutation']);
      $letter_by = $_SESSION['ERP_SESS_ID'];
      $letter_status = 0;
      $subject=mysqli_real_escape_string($con,$_POST['subject']);
     $reference=mysqli_real_escape_string($con,$_POST['reference']);     
     $kind_attention=mysqli_real_escape_string($con,$_POST['kind_attention']);
     $through_proper_channel=mysqli_real_escape_string($con,$_POST['through_proper_channel']);
    $body=mysqli_real_escape_string($con,$_POST['body']);
     $c_c=mysqli_real_escape_string($con,$_POST['c_c']);     
     $b_cc=mysqli_real_escape_string($con,$_POST['b_cc']);
   $created_on = date('Y-m-d H:i:s');
   $sql = mysqli_query($con,"INSERT INTO `ltr_maintenance_details`(`organisation`,`department`,`letter_type`,`signature_type`,`letter_to`,`letter_category_type`,`letter_no`,`branch_office`,`dept_head`,`signing_auth`,`salutation`,`letter_by`,`letter_status`,`subject`,`reference`,`kind_attention`,`through_proper_channel`,`body`,`cc`,`bcc`,`created_on`,`status`)VALUES('$organisation','$department','$letter_type','$signature_type','$letter_to','$letter_category_type','$letter_no','$branch_office','$dept_head','$signing_auth','$salutation','$letter_by','$letter_status','$subject','$reference','$kind_attention','$through_proper_channel','$body','$c_c','$b_cc','$created_on','1')");
}//maintenance ends here
else  if($department == 17){ //for medical starts

// write your respective things here....
 $letter_type=mysqli_real_escape_string($con,$_POST['letter_type']);     
     $signature_type=mysqli_real_escape_string($con,$_POST['signature_type']);
      $letter_to=mysqli_real_escape_string($con,$_POST['letter_to1']);
      $letter_category_type=mysqli_real_escape_string($con,$_POST['letter_category_type1']);
           if($letter_category_type == 'Offer letter'){
        $ltr_ctg_typ = 'OL';
      }elseif ($letter_category_type == 'Appointment letter') {
        $ltr_ctg_typ ='AL';
      }elseif ($letter_category_type == 'Confirmation letter') {
        $ltr_ctg_typ ='CL';
      }elseif ($letter_category_type == 'Warning letter') {
        $ltr_ctg_typ ='WL';
      }elseif ($letter_category_type == 'Termination letter') {
        $ltr_ctg_typ ='TL';
      }elseif ($letter_category_type == 'Increment letter') {
        $ltr_ctg_typ ='IL';
      }elseif ($letter_category_type == 'Promotion letter') {
        $ltr_ctg_typ ='PL';
      }elseif ($letter_category_type == 'Transfer letter') {
        $ltr_ctg_typ ='TFL';
      }elseif ($letter_category_type == 'Demotion letter') {
        $ltr_ctg_typ ='DL';
      }elseif ($letter_category_type == 'Temporary Suspension letter') {
        $ltr_ctg_typ ='TSL';
      }else  {
        $ltr_ctg_typ ='OT';
      }                                         
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);
      if($branch_office == 'Bhubaneswar'){
$ofc = 'BBS';
      }
      else {
       $ofc = 'GUR'; 
      }
 if (date('m') > 3) { $fncl_year = date('Y')."-".(date('y') +1); } else { $fncl_year = (date('Y')-1)."-".date('y'); }

     $nw_qry = mysqli_query($con,"SELECT `letter_no` FROM `ltr_medical_details` WHERE `status`='1' ORDER BY `id` DESC limit 1 ");
     $get_ltr_no = mysqli_fetch_object($nw_qry);
     if(mysqli_num_rows($nw_qry) > 0 ){
      $ltr_lst_no = $get_ltr_no->letter_no;
      $exp = explode("/",$ltr_lst_no);
      $lst_no = $exp[4]+1;
     } 
     else {
 $lst_no = '1';
     }
     $letter_no = ''.$org_nm.'/MED-'.$ltr_ctg_typ.'/BO-'.$ofc.'/'.$fncl_year.'/'.$lst_no.'';
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);
      $dept_head=mysqli_real_escape_string($con,$_POST['dept_head']);
     $signing_auth=mysqli_real_escape_string($con,$_POST['signing_auth']); 
         $salutation=mysqli_real_escape_string($con,$_POST['salutation']);
      $letter_by = $_SESSION['ERP_SESS_ID'];
      $letter_status = 0;
      $subject=mysqli_real_escape_string($con,$_POST['subject']);
     $reference=mysqli_real_escape_string($con,$_POST['reference']);     
     $kind_attention=mysqli_real_escape_string($con,$_POST['kind_attention']);
     $through_proper_channel=mysqli_real_escape_string($con,$_POST['through_proper_channel']);
    $body=mysqli_real_escape_string($con,$_POST['body']);
     $c_c=mysqli_real_escape_string($con,$_POST['c_c']);     
     $b_cc=mysqli_real_escape_string($con,$_POST['b_cc']);
   $created_on = date('Y-m-d H:i:s');
   $sql = mysqli_query($con,"INSERT INTO `ltr_medical_details`(`organisation`,`department`,`letter_type`,`signature_type`,`letter_to`,`letter_category_type`,`letter_no`,`branch_office`,`dept_head`,`signing_auth`,`salutation`,`letter_by`,`letter_status`,`subject`,`reference`,`kind_attention`,`through_proper_channel`,`body`,`cc`,`bcc`,`created_on`,`status`)VALUES('$organisation','$department','$letter_type','$signature_type','$letter_to','$letter_category_type','$letter_no','$branch_office','$dept_head','$signing_auth','$salutation','$letter_by','$letter_status','$subject','$reference','$kind_attention','$through_proper_channel','$body','$c_c','$b_cc','$created_on','1')");
}//medical ends here
else  if($department == 15){ //for manufacturing starts

// write your respective things here....
 $letter_type=mysqli_real_escape_string($con,$_POST['letter_type']);     
     $signature_type=mysqli_real_escape_string($con,$_POST['signature_type']);
      $letter_to=mysqli_real_escape_string($con,$_POST['letter_to1']);
      $letter_category_type=mysqli_real_escape_string($con,$_POST['letter_category_type1']);
           if($letter_category_type == 'Offer letter'){
        $ltr_ctg_typ = 'OL';
      }elseif ($letter_category_type == 'Appointment letter') {
        $ltr_ctg_typ ='AL';
      }elseif ($letter_category_type == 'Confirmation letter') {
        $ltr_ctg_typ ='CL';
      }elseif ($letter_category_type == 'Warning letter') {
        $ltr_ctg_typ ='WL';
      }elseif ($letter_category_type == 'Termination letter') {
        $ltr_ctg_typ ='TL';
      }elseif ($letter_category_type == 'Increment letter') {
        $ltr_ctg_typ ='IL';
      }elseif ($letter_category_type == 'Promotion letter') {
        $ltr_ctg_typ ='PL';
      }elseif ($letter_category_type == 'Transfer letter') {
        $ltr_ctg_typ ='TFL';
      }elseif ($letter_category_type == 'Demotion letter') {
        $ltr_ctg_typ ='DL';
      }elseif ($letter_category_type == 'Temporary Suspension letter') {
        $ltr_ctg_typ ='TSL';
      }else  {
        $ltr_ctg_typ ='OT';
      }                                         
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);
      if($branch_office == 'Bhubaneswar'){
$ofc = 'BBS';
      }
      else {
       $ofc = 'GUR'; 
      }
 if (date('m') > 3) { $fncl_year = date('Y')."-".(date('y') +1); } else { $fncl_year = (date('Y')-1)."-".date('y'); }

     $nw_qry = mysqli_query($con,"SELECT `letter_no` FROM `ltr_manufacturing_details` WHERE `status`='1' ORDER BY `id` DESC limit 1 ");
     $get_ltr_no = mysqli_fetch_object($nw_qry);
     if(mysqli_num_rows($nw_qry) > 0 ){
      $ltr_lst_no = $get_ltr_no->letter_no;
      $exp = explode("/",$ltr_lst_no);
      $lst_no = $exp[4]+1;
     } 
     else {
 $lst_no = '1';
     }
     $letter_no = ''.$org_nm.'/MAN-'.$ltr_ctg_typ.'/BO-'.$ofc.'/'.$fncl_year.'/'.$lst_no.'';
      $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);
      $dept_head=mysqli_real_escape_string($con,$_POST['dept_head']);
     $signing_auth=mysqli_real_escape_string($con,$_POST['signing_auth']); 
         $salutation=mysqli_real_escape_string($con,$_POST['salutation']);
      $letter_by = $_SESSION['ERP_SESS_ID'];
      $letter_status = 0;
      $subject=mysqli_real_escape_string($con,$_POST['subject']);
     $reference=mysqli_real_escape_string($con,$_POST['reference']);     
     $kind_attention=mysqli_real_escape_string($con,$_POST['kind_attention']);
     $through_proper_channel=mysqli_real_escape_string($con,$_POST['through_proper_channel']);
    $body=mysqli_real_escape_string($con,$_POST['body']);
     $c_c=mysqli_real_escape_string($con,$_POST['c_c']);     
     $b_cc=mysqli_real_escape_string($con,$_POST['b_cc']);
   $created_on = date('Y-m-d H:i:s');
   $sql = mysqli_query($con,"INSERT INTO `ltr_manufacturing_details`(`organisation`,`department`,`letter_type`,`signature_type`,`letter_to`,`letter_category_type`,`letter_no`,`branch_office`,`dept_head`,`signing_auth`,`salutation`,`letter_by`,`letter_status`,`subject`,`reference`,`kind_attention`,`through_proper_channel`,`body`,`cc`,`bcc`,`created_on`,`status`)VALUES('$organisation','$department','$letter_type','$signature_type','$letter_to','$letter_category_type','$letter_no','$branch_office','$dept_head','$signing_auth','$salutation','$letter_by','$letter_status','$subject','$reference','$kind_attention','$through_proper_channel','$body','$c_c','$b_cc','$created_on','1')");
}//manufacturing ends here
 if($sql)
  {
   $msg = "Letter Details Added Successfully";
  }
}

?>
<?php
if(isset($_POST['upletteraprvl'])){
  $id = $_GET['id'];
  $dept = $_GET['dept'];
    $organisation=mysqli_real_escape_string($con,$_POST['orgnstn_id']);
   $department=mysqli_real_escape_string($con,$_POST['dept_id']);
   
     $letter_type=mysqli_real_escape_string($con,$_POST['letter_type']);     
     $signature_type=mysqli_real_escape_string($con,$_POST['signature_type']);
      $letter_to=mysqli_real_escape_string($con,$_POST['letter_to']);
        $letter_category_type=mysqli_real_escape_string($con,$_POST['letter_category_type']);
        $branch_office=mysqli_real_escape_string($con,$_POST['branch_office']);
        $dept_head=mysqli_real_escape_string($con,$_POST['dept_head']);
     $signing_auth=mysqli_real_escape_string($con,$_POST['signing_auth']);
     $salutation=mysqli_real_escape_string($con,$_POST['salutation']);  
      $letter_by = $_SESSION['ERP_SESS_ID'];
      $letter_status = 0;
   $subject=mysqli_real_escape_string($con,$_POST['subject']);
     $reference=mysqli_real_escape_string($con,$_POST['reference']);     
     $kind_attention=mysqli_real_escape_string($con,$_POST['kind_attention']);
     $through_proper_channel=mysqli_real_escape_string($con,$_POST['through_proper_channel']);
    $body=mysqli_real_escape_string($con,$_POST['body']);
// if($letter_category_type == 'Others'){
      $c_c=mysqli_real_escape_string($con,$_POST['c_c']);     
         $b_cc=mysqli_real_escape_string($con,$_POST['b_cc']);
   // }
   // else{
   //   $c_c=mysqli_real_escape_string($con,$_POST['c_c1']);     
   //   $b_cc=mysqli_real_escape_string($con,$_POST['b_cc1']);
   // }

     if($dept == '11'){
$upsql = mysqli_query($con,"UPDATE `ltr_details` SET `organisation`='$organisation',`department`='$department',`letter_type`='$letter_type',`signature_type`='$signature_type',`letter_to`='$letter_to',`letter_category_type`='$letter_category_type',`branch_office`='$branch_office',`dept_head`='$dept_head',`signing_auth`='$signing_auth',`salutation`='$salutation',`letter_by`='$letter_by',`subject`='$subject',`reference`='$reference',`kind_attention`='$kind_attention',`through_proper_channel`='$through_proper_channel',`body`='$body',`cc`='$c_c',`bcc`='$b_cc' WHERE `id`=".$id);
}elseif($dept == '6'){
 $upsql = mysqli_query($con,"UPDATE `ltr_project_details` SET `organisation`='$organisation',`department`='$department',`letter_type`='$letter_type',`signature_type`='$signature_type',`letter_to`='$letter_to',`letter_category_type`='$letter_category_type',`branch_office`='$branch_office',`dept_head`='$dept_head',`signing_auth`='$signing_auth',`salutation`='$salutation',`letter_by`='$letter_by',`subject`='$subject',`reference`='$reference',`kind_attention`='$kind_attention',`through_proper_channel`='$through_proper_channel',`body`='$body',`cc`='$c_c',`bcc`='$b_cc' WHERE `id`=".$id);
}
elseif($dept == '10'){
 $upsql = mysqli_query($con,"UPDATE `ltr_purchase_details` SET `organisation`='$organisation',`department`='$department',`letter_type`='$letter_type',`signature_type`='$signature_type',`letter_to`='$letter_to',`letter_category_type`='$letter_category_type',`branch_office`='$branch_office',`dept_head`='$dept_head',`signing_auth`='$signing_auth',`letter_by`='$letter_by',`subject`='$subject',`reference`='$reference',`kind_attention`='$kind_attention',`through_proper_channel`='$through_proper_channel',`body`='$body',`cc`='$c_c',`bcc`='$b_cc' WHERE `id`=".$id);

}
elseif($dept == '8'){
 $upsql = mysqli_query($con,"UPDATE `ltr_collection_details` SET `organisation`='$organisation',`department`='$department',`letter_type`='$letter_type',`signature_type`='$signature_type',`letter_to`='$letter_to',`letter_category_type`='$letter_category_type',`branch_office`='$branch_office',`dept_head`='$dept_head',`signing_auth`='$signing_auth',`letter_by`='$letter_by',`subject`='$subject',`reference`='$reference',`kind_attention`='$kind_attention',`through_proper_channel`='$through_proper_channel',`body`='$body',`cc`='$c_c',`bcc`='$b_cc' WHERE `id`=".$id);
}
elseif($dept == '3'){
 $upsql = mysqli_query($con,"UPDATE `ltr_tender_details` SET `organisation`='$organisation',`department`='$department',`letter_type`='$letter_type',`signature_type`='$signature_type',`letter_to`='$letter_to',`letter_category_type`='$letter_category_type',`branch_office`='$branch_office',`dept_head`='$dept_head',`signing_auth`='$signing_auth',`letter_by`='$letter_by',`subject`='$subject',`reference`='$reference',`kind_attention`='$kind_attention',`through_proper_channel`='$through_proper_channel',`body`='$body',`cc`='$c_c',`bcc`='$b_cc' WHERE `id`=".$id);

}elseif($dept == '2'){
 $upsql = mysqli_query($con,"UPDATE `ltr_finance_details` SET `organisation`='$organisation',`department`='$department',`letter_type`='$letter_type',`signature_type`='$signature_type',`letter_to`='$letter_to',`letter_category_type`='$letter_category_type',`branch_office`='$branch_office',`dept_head`='$dept_head',`signing_auth`='$signing_auth',`letter_by`='$letter_by',`subject`='$subject',`reference`='$reference',`kind_attention`='$kind_attention',`through_proper_channel`='$through_proper_channel',`body`='$body',`cc`='$c_c',`bcc`='$b_cc' WHERE `id`=".$id);
}
 elseif($dept == '9'){
 $upsql = mysqli_query($con,"UPDATE `ltr_commercial_details` SET `organisation`='$organisation',`department`='$department',`letter_type`='$letter_type',`signature_type`='$signature_type',`letter_to`='$letter_to',`letter_category_type`='$letter_category_type',`branch_office`='$branch_office',`dept_head`='$dept_head',`signing_auth`='$signing_auth',`letter_by`='$letter_by',`subject`='$subject',`reference`='$reference',`kind_attention`='$kind_attention',`through_proper_channel`='$through_proper_channel',`body`='$body',`cc`='$c_c',`bcc`='$b_cc' WHERE `id`=".$id);
 }elseif($dept == '13'){
 $upsql = mysqli_query($con,"UPDATE `ltr_marketing_details` SET `organisation`='$organisation',`department`='$department',`letter_type`='$letter_type',`signature_type`='$signature_type',`letter_to`='$letter_to',`letter_category_type`='$letter_category_type',`branch_office`='$branch_office',`dept_head`='$dept_head',`signing_auth`='$signing_auth',`letter_by`='$letter_by',`subject`='$subject',`reference`='$reference',`kind_attention`='$kind_attention',`through_proper_channel`='$through_proper_channel',`body`='$body',`cc`='$c_c',`bcc`='$b_cc' WHERE `id`=".$id);
 }
 elseif($dept == '7'){
 $upsql = mysqli_query($con,"UPDATE `ltr_maintenance_details` SET `organisation`='$organisation',`department`='$department',`letter_type`='$letter_type',`signature_type`='$signature_type',`letter_to`='$letter_to',`letter_category_type`='$letter_category_type',`branch_office`='$branch_office',`dept_head`='$dept_head',`signing_auth`='$signing_auth',`letter_by`='$letter_by',`subject`='$subject',`reference`='$reference',`kind_attention`='$kind_attention',`through_proper_channel`='$through_proper_channel',`body`='$body',`cc`='$c_c',`bcc`='$b_cc' WHERE `id`=".$id);
}
elseif($dept == '17'){
 $upsql = mysqli_query($con,"UPDATE `ltr_medical_details` SET `organisation`='$organisation',`department`='$department',`letter_type`='$letter_type',`signature_type`='$signature_type',`letter_to`='$letter_to',`letter_category_type`='$letter_category_type',`branch_office`='$branch_office',`dept_head`='$dept_head',`signing_auth`='$signing_auth',`letter_by`='$letter_by',`subject`='$subject',`reference`='$reference',`kind_attention`='$kind_attention',`through_proper_channel`='$through_proper_channel',`body`='$body',`cc`='$c_c',`bcc`='$b_cc' WHERE `id`=".$id);
}
elseif($dept == '15'){
 $upsql = mysqli_query($con,"UPDATE `ltr_manufacturing_details` SET `organisation`='$organisation',`department`='$department',`letter_type`='$letter_type',`signature_type`='$signature_type',`letter_to`='$letter_to',`letter_category_type`='$letter_category_type',`branch_office`='$branch_office',`dept_head`='$dept_head',`signing_auth`='$signing_auth',`letter_by`='$letter_by',`subject`='$subject',`reference`='$reference',`kind_attention`='$kind_attention',`through_proper_channel`='$through_proper_channel',`body`='$body',`cc`='$c_c',`bcc`='$b_cc' WHERE `id`=".$id);
}
if($upsql){
$msg = "Letter Details Updated Successfully";  
}
}

 ?>
 <?php
if(isset($_GET['id'])){
$id = $_GET['id'];
$dept=$_GET['dept'];
if($dept == '11'){
$up_ftch= mysqli_query($con,"SELECT x.*,y.fullname ,z.`dept_name`,p.`organisation` as `o_nm`,(select y.fullname from mstr_emp y WHERE y.id = x.dept_head) as dept_hd_nm ,(select y.fullname from mstr_emp y WHERE y.id = x.signing_auth) as s_nme FROM ltr_details x,mstr_emp y,hr_department z,prj_organisation p WHERE y.id = x.letter_to AND x.`department`= z.`id` and x.`organisation`=p.`id` and x.`status`='1' and x.`id`=".$id);
}elseif($dept == '6'){
  $up_ftch= mysqli_query($con,"SELECT x.*,y.fullname ,z.`dept_name`,p.`organisation` as `o_nm`,(select y.fullname from mstr_emp y WHERE y.id = x.dept_head) as dept_hd_nm ,(select y.fullname from mstr_emp y WHERE y.id = x.signing_auth) as s_nme FROM ltr_project_details x,mstr_emp y,hr_department z,prj_organisation p WHERE y.id = x.letter_to AND x.`department`= z.`id` and x.`organisation`=p.`id` and x.`status`='1' and x.`id`=".$id);
}elseif($dept == '10'){
  $up_ftch= mysqli_query($con,"SELECT x.*,y.fullname ,z.`dept_name`,p.`organisation` as `o_nm`,(select y.fullname from mstr_emp y WHERE y.id = x.dept_head) as dept_hd_nm ,(select y.fullname from mstr_emp y WHERE y.id = x.signing_auth) as s_nme FROM ltr_purchase_details x,mstr_emp y,hr_department z,prj_organisation p WHERE y.id = x.letter_to AND x.`department`= z.`id` and x.`organisation`=p.`id` and x.`status`='1' and x.`id`=".$id);
}elseif($dept == '8'){
  $up_ftch= mysqli_query($con,"SELECT x.*,y.fullname ,z.`dept_name`,p.`organisation` as `o_nm`,(select y.fullname from mstr_emp y WHERE y.id = x.dept_head) as dept_hd_nm ,(select y.fullname from mstr_emp y WHERE y.id = x.signing_auth) as s_nme FROM ltr_collection_details x,mstr_emp y,hr_department z,prj_organisation p WHERE y.id = x.letter_to AND x.`department`= z.`id` and x.`organisation`=p.`id` and x.`status`='1' and x.`id`=".$id);
}elseif($dept == '3'){
  $up_ftch= mysqli_query($con,"SELECT x.*,y.fullname ,z.`dept_name`,p.`organisation` as `o_nm`,(select y.fullname from mstr_emp y WHERE y.id = x.dept_head) as dept_hd_nm ,(select y.fullname from mstr_emp y WHERE y.id = x.signing_auth) as s_nme FROM ltr_tender_details x,mstr_emp y,hr_department z,prj_organisation p WHERE y.id = x.letter_to AND x.`department`= z.`id` and x.`organisation`=p.`id` and x.`status`='1' and x.`id`=".$id);
}elseif($dept == '2'){
  $up_ftch= mysqli_query($con,"SELECT x.*,y.fullname ,z.`dept_name`,p.`organisation` as `o_nm`,(select y.fullname from mstr_emp y WHERE y.id = x.dept_head) as dept_hd_nm ,(select y.fullname from mstr_emp y WHERE y.id = x.signing_auth) as s_nme FROM ltr_finance_details x,mstr_emp y,hr_department z,prj_organisation p WHERE y.id = x.letter_to AND x.`department`= z.`id` and x.`organisation`=p.`id` and x.`status`='1' and x.`id`=".$id);
}

elseif($dept == '9'){
  $up_ftch= mysqli_query($con,"SELECT x.*,y.fullname ,z.`dept_name`,p.`organisation` as `o_nm`,(select y.fullname from mstr_emp y WHERE y.id = x.dept_head) as dept_hd_nm ,(select y.fullname from mstr_emp y WHERE y.id = x.signing_auth) as s_nme FROM ltr_commercial_details x,mstr_emp y,hr_department z,prj_organisation p WHERE y.id = x.letter_to AND x.`department`= z.`id` and x.`organisation`=p.`id` and x.`status`='1' and x.`id`=".$id);
}elseif($dept == '13'){
  $up_ftch= mysqli_query($con,"SELECT x.*,y.fullname ,z.`dept_name`,p.`organisation` as `o_nm`,(select y.fullname from mstr_emp y WHERE y.id = x.dept_head) as dept_hd_nm ,(select y.fullname from mstr_emp y WHERE y.id = x.signing_auth) as s_nme FROM  ltr_marketing_details x,mstr_emp y,hr_department z,prj_organisation p WHERE y.id = x.letter_to AND x.`department`= z.`id` and x.`organisation`=p.`id` and x.`status`='1' and x.`id`=".$id);
}
elseif($dept == '7'){
  $up_ftch= mysqli_query($con,"SELECT x.*,y.fullname ,z.`dept_name`,p.`organisation` as `o_nm`,(select y.fullname from mstr_emp y WHERE y.id = x.dept_head) as dept_hd_nm ,(select y.fullname from mstr_emp y WHERE y.id = x.signing_auth) as s_nme FROM ltr_maintenance_details x,mstr_emp y,hr_department z,prj_organisation p WHERE y.id = x.letter_to AND x.`department`= z.`id` and x.`organisation`=p.`id` and x.`status`='1' and x.`id`=".$id);
}
elseif($dept == '17'){
  $up_ftch= mysqli_query($con,"SELECT x.*,y.fullname ,z.`dept_name`,p.`organisation` as `o_nm`,(select y.fullname from mstr_emp y WHERE y.id = x.dept_head) as dept_hd_nm ,(select y.fullname from mstr_emp y WHERE y.id = x.signing_auth) as s_nme FROM ltr_medical_details x,mstr_emp y,hr_department z,prj_organisation p WHERE y.id = x.letter_to AND x.`department`= z.`id` and x.`organisation`=p.`id` and x.`status`='1' and x.`id`=".$id);
}
elseif($dept == '15'){
  $up_ftch= mysqli_query($con,"SELECT x.*,y.fullname ,z.`dept_name`,p.`organisation` as `o_nm`,(select y.fullname from mstr_emp y WHERE y.id = x.dept_head) as dept_hd_nm ,(select y.fullname from mstr_emp y WHERE y.id = x.signing_auth) as s_nme FROM ltr_manufacturing_details x,mstr_emp y,hr_department z,prj_organisation p WHERE y.id = x.letter_to AND x.`department`= z.`id` and x.`organisation`=p.`id` and x.`status`='1' and x.`id`=".$id);
}
$fetch = mysqli_fetch_object($up_ftch);
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php if(isset($_GET['id'])) { echo "Update Details "; } else { echo "Letter Details " ;} ?> : Suryam Group</title>
        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet"> 
        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">
        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">
        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="images/favicon.png" />
<!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->
           <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
          <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
  $(document).ready(function() { 
    startclock ();
  })
</script>
<script type="text/javascript">
  
$(document).ready(function(){
 $("#letteraprvl").click(function(){

var organisation = $("#orgnstn_id").val();
var department = $("#dept_id").val();
var letter_type = $("#letter_type").val();
var signature_type = $("#signature_type").val();
var letter_to= $("#letter_to").val();
var letter_to1=$("#letter_to1").val();
var letter_category_type=$("#letter_category_type").val();
var letter_category_type1=$("#letter_category_type1").val();
var branch_office = $("#branch_office1").val();
var dept_head = $("#dept_head").val();
var signing_auth= $("#signing_auth").val();
            if(organisation ==''){
            $('#orgnstn_id').css("border","2px solid #ec1313");
            alert("select organisation.");
            $('#orgnstn_id').focus();
            return false;
            }
            else if(department ==''){
           $('#orgnstn_id').css("border","1px solid #D3D3D3");

            $('#dept_id').css("border","2px solid #ec1313");
            alert("select department.");
            $('#dept_id').focus();
            return false;
            }
            else if(letter_type ==''){
           $('#orgnstn_id,#dept_id').css("border","1px solid #D3D3D3");
            $('#letter_type').css("border","2px solid #ec1313");
            alert("Select letter type.");
            $('#letter_type').focus();
            return false;
            }    
          else if(signature_type ==''){
           $('#orgnstn_id,#dept_id,#letter_type').css("border","1px solid #D3D3D3");
            $('#signature_type').css("border","2px solid #ec1313");
            alert("Select signature type.");
            $('#signature_type').focus();
            return false;
            } 
            else if(letter_to =='' && department =='11'){
           $('#orgnstn_id,#dept_id,#letter_type,#signature_type').css("border","1px solid #D3D3D3");
            $('#letter_to').css("border","2px solid #ec1313");
            alert("Select letter to.");
            $('#letter_to').focus();
            return false;
            }
             else if(letter_to1 =='' && department !='11'){
           $('#orgnstn_id,#dept_id,#letter_type,#signature_type').css("border","1px solid #D3D3D3");
            $('#letter_to1').css("border","2px solid #ec1313");
            alert("Select letter to.");
            $('#letter_to1').focus();
            return false;
            }
             else if(letter_category_type =='' && department == '11'){
           $('#orgnstn_id,#dept_id,#letter_type,#signature_type,#letter_to').css("border","1px solid #D3D3D3");

            $('#letter_category_type').css("border","2px solid #ec1313");
            alert("Select letter category type.");
            $('#letter_category_type').focus();
            return false;
            }
             else if(letter_category_type1 =='' && department != '11'){
           $('#orgnstn_id,#dept_id,#letter_type,#signature_type,#letter_to').css("border","1px solid #D3D3D3");

            $('#letter_category_type1').css("border","2px solid #ec1313");
            alert("Select letter category type.");
            $('#letter_category_type1').focus();
            return false;
            }
              else if(branch_office ==''){
           $('#orgnstn_id,#dept_id,#letter_type,#signature_type').css("border","1px solid #D3D3D3");
            $('#branch_office1').css("border","2px solid #ec1313");
            alert("Select branch office.");
            $('#branch_office1').focus();
            return false;
            }
             else if(dept_head ==''){
           $('#orgnstn_id,#dept_id,#letter_type,#signature_type,#branch_office1').css("border","1px solid #D3D3D3");
            $('#dept_head').css("border","2px solid #ec1313");
            alert("Select department head.");
            $('#dept_head').focus();
            return false;
            }
           //  else if(signing_auth ==''){
           // $('#orgnstn_id,#dept_id,#letter_type,#signature_type,#branch_office1,#dept_head').css("border","1px solid #D3D3D3");
           //  $('#signing_auth').css("border","2px solid #ec1313");
           //  alert("Select Signing Authority.");
           //  $('#signing_auth').focus();
           //  return false;
              else if(salutation ==''){
           $('#orgnstn_id,#dept_id,#letter_type,#signature_type,#branch_office1,#dept_head').css("border","1px solid #D3D3D3");
            $('#salutation').css("border","2px solid #ec1313");
            alert("Select Salutation.");
            $('#salutation').focus();
            return false;
            }
             else{

            return true;
    } 
     })

})
        </script>
   </head>
   <script>
                      $(document).ready(function(){
                        $('#aa').hide();
                        $('#ss').hide();
                        $('#dept_id').change(function(){
                            var dept = $('#dept_id').val(); 
                             //alert(dept);
                             if(dept == '11'){
                             $('#ss').show();
                                $('#aa').hide();
                             }else{
                               $('#ss').hide();
                               $('#aa').show();
                             }

                        })
                      
                       
                      });
                    </script>
                   
         <?php
         if(isset($_GET['id'])){?>
          <script>
                      $(document).ready(function(){
                        $('#aa').hide();
                        $('#ss').hide();
                        //$('#dept_id').change(function(){
                            var dept = $('#dept_id').val();
                             //alert(dept);
                             if(dept == '11'){
                             $('#ss').show();
                              $('#aa').hide();
                             }else{
                               $('#ss').hide();
                               $('#aa').show();
                             }

                        })
                      
                       
                      //});
                    </script>
         <?php 
       }
         ?>
           <script>
                      $(document).ready(function(){
                        $('#ol').hide();
                       // $('#all').show();
                        $('#letter_category_type').change(function(){
                            var ltr_ctg_typ = $('#letter_category_type').val(); 
                             //alert(dept);
                             if(ltr_ctg_typ == 'Others'){
                             $('#ol').show();
                                //$('#all').hide();
                             }else{
                               $('#ol').hide();
                               //$('#all').show();
                             }

                        });
                       $('#letter_category_type1').change(function(){
                            var ltr_ctg_typ = $('#letter_category_type1').val(); 
                             //alert(dept);
                             if(ltr_ctg_typ == 'Others'){
                             $('#ol').show();
                               // $('#all').hide();
                             }else{
                               $('#ol').hide();
                               //$('#all').show();
                             }

                        })
                       
                      });
                    </script>
                     <?php
         if(isset($_GET['id'])){?>
          <script>
                      $(document).ready(function(){
                        $('#ol').hide();
                        //$('#all').hide();
                        //$('#dept_id').change(function(){
                            var ltr_ctg_typ = $('#letter_category_type').val();
                             //alert(dept);
                             if(ltr_ctg_typ == 'Others'){
                             $('#ol').show();
                             // $('#all').hide();
                             }else{
                               $('#ol').hide();
                               //$('#all').show();
                             }

                        })
                      
                       
                      //});
                    </script>
         <?php 
       }
         ?>

    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
        <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Letter Details :" ;} ?></h4>
            <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while submitting the form.</span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  

        <span style="float:right;">
          <button onClick='javascript:location.href="mng_letter.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        </span>

        <?php 
          if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; }
        ?>
      <form name="form" method="post" class="forms-sample">
        <fieldset> 
          <legend><h5><b>Details:</b></h5></legend>

        <div class="col-lg-12">
                   <div class="col-lg-6">
                          <div class="form-group">
                               <label for="orgnstn_id">Organisation</label>
                                <select name="orgnstn_id" class="form-control" id="orgnstn_id">
                                   <?php
                                    if(isset($_GET['id'])) {
                              echo "<option value='" .$fetch->organisation."'>" .$fetch->o_nm."</option>";

                                    }?>
                                 <option value="">--Select--</option>
                                   <?php $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status` = '1' ");
                 while ($roworg = mysqli_fetch_object($orgn)) { 
                     echo "<option value='" . $roworg->id ."'>" . $roworg->organisation."</option>";
                  } ?>     
                                                </select>
                            </div>
                   </div>
                   <div class="col-lg-6">
                          <div class="form-group">
                               <label for="dept_id">Department</label>
         <select name="dept_id" class="form-control" id="dept_id">
                   <?php
                                    if(isset($_GET['id'])) {
                              echo "<option value='" .$fetch->department."'>" .$fetch->dept_name."</option>";

                                    }?>
                                                    <option value="">--Select--</option>

                                                   <?php $dept_qry = mysqli_query($con,"SELECT * FROM `hr_department` WHERE `status` = '1' ");
                                while ($dept_ft = mysqli_fetch_object($dept_qry)) { 
                                 echo "<option value='" . $dept_ft->id ."'>" . $dept_ft->dept_name."</option>";
                                         } ?>     
                                                </select>
                            </div>
                   </div>
                    </div>
                    
                      <div class="col-lg-12">
                   <div class="col-lg-6">
                          <div class="form-group">
                               <label for="letter_type">Letter Type</label>
                                   <select name="letter_type" class="form-control" id="letter_type">
                                            <?php
                                    if(isset($_GET['id'])) {
                              echo "<option value='" .$fetch->letter_type."'>" .$fetch->letter_type."</option>";
                                    }?>
                       <option value="">--Select--</option>  
                                            <option value="Issued">Issued</option> 
                                          <option value="Received">Received</option> 
                                    </select>
                            </div>
                   </div>
                       <div class="col-lg-6">
                          <div class="form-group">
                               <label for="Signature_type">Signature Type</label>
                                   <select name="signature_type" class="form-control" id="signature_type">
                                          <?php
                                    if(isset($_GET['id'])) {
                              echo "<option value='" .$fetch->signature_type."'>" .$fetch->signature_type."</option>";
                                    }?>
                                         <option value="">--Select--</option>  
                                          <option value="Signing Authority">Signing Authority</option> 
                                          <option value="Propriotor">Propriotor</option> 
                                           <option value="Partner">Partner</option> 
                                          <option value="Managing director">Managing director</option> 
                                          <option value="Authorised Signator">Authorised Signator</option> 
                                    </select>
                            </div>
                   </div>
               </div>
     
   <script>
           $(document).ready(function(){
             $('#signing_auth').css("pointer-events","none"); 
            $('#signature_type').change(function(){
              var type = $(this).val();
              if(type == 'Managing director'){

                  $('#signing_auth').css("pointer-events","auto"); 

              }else if(type == 'Authorised Signator'){

                    $('#signing_auth').css("pointer-events","auto"); 
                
              }
              else{
                 $('#signing_auth').css("pointer-events","none"); 
              }
            });
           });
    </script>
  <div class="col-lg-12" id="aa">
        <div class="col-lg-6">

                    <div class="form-group">

                      <label for="to">To</label>
                     
                      <textarea name="letter_to1" id="letter_to1" class="form-control"><?php if(isset($_GET['id'])) { echo $fetch->letter_to;} ?></textarea>

                    </div>

                  </div>
          <div class="col-lg-6">
             <div class="form-group">
                  <label for="letter_category">Letter Category Type</label>
                  
                    <select name="letter_category_type1" class="form-control" id="letter_category_type1">
                      <?php if(isset($_GET['id'])) {
                              echo "<option value='" .$fetch->letter_category_type."'>" .$fetch->letter_category_type."</option>";
                            }?>
                      <option value="">--select--</option> 
                      <option value="Others">Others</option> 
                    </select> 
          </div>
        </div>
      </div>
             
                 <div class="col-lg-12" id="ss">
                     <div class="col-lg-6">
                          <div class="form-group">
                               <label for="letter_to">To</label>
                                   <select name="letter_to" class="form-control" id="letter_to">
                                     <?php
                                    if(isset($_GET['id'])) {
                              echo "<option value='" .$fetch->letter_to."'>" .$fetch->fullname."</option>";

                                    }?>
                                         <option value="">--Select--</option>                                          
                        <?php $to_qry = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `status` = '1' ");
                         while ($row_to = mysqli_fetch_object($to_qry)) { 
                          echo "<option value='" . $row_to->id ."'>" . $row_to->fullname."</option>";
                            } ?>     
                                    </select>
                            </div>
                   </div>
                    <div class="col-lg-6">
                          <div class="form-group">
                                <label for="letter_category_type">Letter Category Type</label>
                                   <select name="letter_category_type" class="form-control" id="letter_category_type"> 
                                     <?php
                                    if(isset($_GET['id'])) {
                              echo "<option value='" .$fetch->letter_category_type."'>" .$fetch->letter_category_type."</option>";
                                    }else{ ?>       
                                            <option value="">--Select--</option>  
                                          <option value="Offer letter">Offer letter</option> 
                                          <option value="Appointment letter">Appointment letter</option>  
                                          <option value="Confirmation letter">Confirmation letter</option> 
                                          <option value="Warning letter">Warning letter</option>  
                                          <option value="Termination letter">Termination letter</option> 
                                          <option value="Increment letter">Increment letter</option>  
                                          <option value="Promotion letter">Promotion letter</option> 
                                          <option value="Transfer letter">Transfer letter</option>  
                                          <option value="Demotion letter">Demotion letter</option> 
                                          <option value="Temporary Suspension letter">Temporary Suspension letter</option>
                                          <option value="Others">Others</option> 
                                          <?php }?> 
                                    </select>
                            </div>
                   </div>
               </div>
            
        <div class="col-lg-12">
                   <div class="col-lg-6">
                          <div class="form-group">
                                <label for="branch">Branch Office</label>
                                   <select name="branch_office" class="form-control" id="branch_office1"> 
                                     <?php
                                    if(isset($_GET['id'])) {
                              echo "<option value='" .$fetch->branch_office."'>" .$fetch->branch_office."</option>";

                                    }?>       
                                            <option value="">--Select--</option>  
                                          <option value="Bhubaneswar">Bhubaneswar</option> 
                                          <option value="Gurgaon">Gurgaon</option>  
                                    </select>
                            </div>
                   </div>
                         <div class="col-lg-6">
                          <div class="form-group">
                               <label for="dept">Department Head</label>
                                   <select name="dept_head" class="form-control" id="dept_head">
                                     <?php
                                    if(isset($_GET['id'])) {
                              echo "<option value='" .$fetch->dept_head."'>" .$fetch->dept_hd_nm."</option>";

                                    }?>
                                         <option value="">--Select--</option>                                          
                        <?php $dept_qry = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `status` = '1' ");
                         while ($row_to = mysqli_fetch_object($dept_qry)) { 
                          echo "<option value='" . $row_to->id ."'>" . $row_to->fullname."</option>";
                            } ?>     
                                    </select>
                            </div>
                   </div>
        </div>
        <div class="col-lg-12">
        <div class="col-lg-6">
                          <div class="form-group">
                               <label for="signing">Signing Authority</label>
                                   <select name="signing_auth" class="form-control" id="signing_auth">
                                     <?php
                                    if(isset($_GET['id'])) {
                              echo "<option value='" .$fetch->signing_auth."'>" .$fetch->s_nme ."</option>";
                                    }?>
                                         <option value="">--Select--</option>                                          
                        <?php $sign_qry = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `status` = '1' ");
                         while ($row_to = mysqli_fetch_object($sign_qry)) { 
                          echo "<option value='" . $row_to->id ."'>" . $row_to->fullname."</option>";
                            } ?>     
                                    </select>
                            </div>
                   </div>
                    <div class="col-lg-6">
                          <div class="form-group">
                             
                             <label for="salutation">Salutation</label>
                                   <select name="salutation" class="form-control" id="salutation"> 
                                            <?php
                                    if(isset($_GET['id'])) {
                              echo "<option value='" .$fetch->salutation."'>" .$fetch->salutation ."</option>";

                                    }?>
                                            <option value="">--Select--</option>  
                                         <option value="Thanking You">Thanking You</option> 
                                          <option value="Thanks and Rewards">Thanks And Regards</option>  
                                        
                                    </select>
                   </div>
                 </div>
               </div>
               <div id="ol">
                 <div class="col-lg-12" >
                   <div class="col-lg-4">
                          <div class="form-group">
                               
                                 <input type="checkbox" name="sbjct" id="sbjct" <?php if(isset($_GET['id'])){ if($fetch->subject != ''){echo 'checked';}} ?> ><b>Subject</b>
                                   
                           </div>
                   </div>
                   <?php if(isset($_GET['id'])){ if($fetch->subject != ''){ ?> 
                    <script>

            $(document).ready(function(){
               
                $('#subject').removeAttr('readonly', false);
   
                   });
          </script> 

                   <?php }} ?>
                   <script>

             $(document).ready(function(){
                 $('#sbjct').click(function() {
                $('#subject').attr('readonly', !this.checked);
                 $('#subject').val('', !this.checked);
                  $('#subject').attr('required', 'required');
                  });
                     });
          
          </script>
                   <div class="col-lg-8">
                          <div class="form-group">
                               
                              <textarea name="subject" id="subject" class="form-control" readonly=""><?php if(isset($_GET['id'])){ echo $fetch->subject;} ?></textarea>
                           </div>
                   </div>
                 </div>
                 <div class="col-lg-12" >
                   <div class="col-lg-4">
                          <div class="form-group">
                                 <input type="checkbox" name="ref" id="ref" <?php if(isset($_GET['id'])){ if($fetch->reference != ''){echo 'checked';}} ?>  ><b>Reference</b>
                                   
                           </div>
                   </div>
                   <?php if(isset($_GET['id'])){ if($fetch->reference != ''){ ?> 
                    <script>
            $(document).ready(function(){
                $('#reference').removeAttr('readonly', false);
   
                   });
          </script> 

                   <?php }} ?>
                   <script>
                $(document).ready(function(){
                 $('#ref').click(function() {
                $('#reference').attr('readonly', !this.checked);
                 $('#reference').val('', !this.checked);
                  $('#reference').attr('required', 'required');
                  });
                     });
          </script>
                   <div class="col-lg-8" >
                          <div class="form-group">     
                               <textarea name="reference" id="reference" class="form-control" readonly=""><?php if(isset($_GET['id'])){ echo $fetch->reference;} ?></textarea>
                           </div>
                   </div>
                   </div>
                <div class="col-lg-12" >
                   <div class="col-lg-4">
                          <div class="form-group">
                                 <input type="checkbox" name="kind_atten" id="kind_atten" <?php if(isset($_GET['id'])){ if($fetch->kind_attention != ''){echo 'checked';}} ?>  ><b>Kind Attention</b>
                                   
                           </div>
                   </div>
                   <?php if(isset($_GET['id'])){ if($fetch->kind_attention != ''){ ?> 
                    <script>

            $(document).ready(function(){
               
                $('#kind_attention').removeAttr('readonly', false);
   
                   });
          </script> 

                   <?php }} ?>
                   <script>

            $(document).ready(function(){
                 $('#kind_atten').click(function() {
                $('#kind_attention').attr('readonly', !this.checked);
                 $('#kind_attention').val('', !this.checked);
                 $('#kind_attention').attr('required', 'required');
              });
                   });
          </script>
                   <div class="col-lg-8">
                          <div class="form-group">
                               
                                <textarea name="kind_attention" id="kind_attention" class="form-control" readonly="readonly"><?php if(isset($_GET['id'])){ echo $fetch->kind_attention;} ?></textarea>

                           </div>
                   </div>
                   </div>
                    <div class="col-lg-12" >
                   <div class="col-lg-4">
                          <div class="form-group">
                            
                                
                                 <input type="checkbox" class="form-check-input" id="thr_pro_chnl" name="thr_pro_chnl[]" value=""<?php if(isset($_GET['id'])){ if($fetch->through_proper_channel != ''){echo 'checked';}} ?>><b>Through Proper Channel</b>
                           </div>
                   </div>
                   
                   <script>
    $(document).ready(function(){
        $('#thr_pro_chnl').change(function(){
     if ($(this).is(':checked')) {
   $("#through_proper_channel").val('Through Proper Channel');
} else {
 $("#through_proper_channel").val('');

}
})
    })
</script>
         
                   <div class="col-lg-8">
                          <div class="form-group">     
                                 <input type="hidden" placeholder="enter through proper channel" name="through_proper_channel" class="form-control" id="through_proper_channel" value="" autocomplete="off" <?php if(isset($_GET['id'])){ echo $fetch->kind_attention;} ?>>
                           </div>
                   </div>
               </div>
                    <div class="col-lg-12" >
                   <div class="col-lg-4">
                          <div class="form-group">
                                 <input type="checkbox" name="bdy" id="bdy"  <?php if(isset($_GET['id'])){ if($fetch->body  != ''){echo 'checked';} }?>> <b>Body</b>
                           </div>
                   </div>
                    <?php if(isset($_GET['id'])){ if($fetch->body != ''){ ?> 
                    <script>

            $(document).ready(function(){
               
                $('#body').removeAttr('readonly', false);
   
                   });
               </script> 

                   <?php }} ?>
                   <script>
                $(document).ready(function(){
                $('#bdy').click(function() {
                $('#body').attr('readonly', !this.checked);
                 $('#body').val('', !this.checked);
                 $('#body').attr('required', 'required');
                  });
                     });
          </script>
                   <div class="col-lg-8">
                          <div class="form-group">     
                               <textarea name="body" id="body" class="form-control" readonly="readonly"><?php if(isset($_GET['id'])){ echo $fetch->body;} ?></textarea>

                           </div>
                   </div>
                   </div>
                   </div>
                     <div class="col-lg-12">
                   <div class="col-lg-4">
                          <div class="form-group">
                                 <input type="checkbox" name="cc" id="cc"<?php if(isset($_GET['id'])){ if($fetch->cc!= ''){echo 'checked';}} ?>><b>CC</b>
                           </div>
                   </div>
                    <?php if(isset($_GET['id'])){ if($fetch->cc != ''){ ?> 
                    <script>

            $(document).ready(function(){
               
                $('#c_c').removeAttr('readonly', false);
   
                   });
               </script> 

                   <?php }} ?>
                   <script>
              $(document).ready(function(){
                 $('#cc').click(function() {
                $('#c_c').attr('readonly', !this.checked);
                 $('#c_c').val('', !this.checked);
                 $('#c_c').attr('required', 'required');
                  });
                     });
          </script>
                   <div class="col-lg-8">
                          <div class="form-group">     
                               <textarea name="c_c" id="c_c" class="form-control" readonly="readonly"><?php if(isset($_GET['id'])){ echo $fetch->cc;} ?></textarea>
                           </div>
                   </div>
                   </div>
                      <div class="col-lg-12">
                   <div class="col-lg-4">
                          <div class="form-group">
                                 <input type="checkbox" name="bcc" id="bcc" <?php if(isset($_GET['id'])){ if($fetch->bcc!= ''){echo'checked';}} ?>><b>Bcc</b>
                           </div>
                   </div>
                    <?php if(isset($_GET['id'])){ if($fetch->bcc != ''){ ?> 
                    <script>

            $(document).ready(function(){
               
                $('#b_cc').removeAttr('readonly', false);
   
                   });
               </script> 

                   <?php }} ?>
                   <script>
                $(document).ready(function(){
                 $('#bcc').click(function() {
                $('#b_cc').attr('readonly', !this.checked);
                 $('#b_cc').val('', !this.checked);
                 $('#b_cc').attr('required', 'required');
                  });
                     });
          </script>
                   <div class="col-lg-8">
                          <div class="form-group">     
                                <textarea name="b_cc" id="b_cc" class="form-control" readonly="readonly"><?php if(isset($_GET['id'])){ echo $fetch->bcc;} ?></textarea>
                           </div>
                   </div>
                   </div>
                   
                   

       
           </fieldset>
      <div class="col-lg-12" >
           <input type="submit" name="<?php if(isset($_GET['id'])){echo "upletteraprvl";} else{echo "letteraprvl";}?>" id="letteraprvl" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
        </div> 
                        
      </form>
   <!-- //Body Ends Here -->      
                </div>

              </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
                     <!-- /.row -->
            </div>
        <!-- /#wrapper -->
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    


    </body>
</html>
