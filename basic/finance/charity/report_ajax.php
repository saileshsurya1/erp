<?php require_once('../../config.php'); ?>

<?php
$flow_by = $_POST['user_id'];
$stage = $_POST['id'];
$filename = "Charity_report.csv";
if($stage == 1){
$file = fopen($filename,"w");
$lineData = array("Sl_No","Date","Name","Location","Charity_Type","Charity_Amount","Charity_Sub_Type","From Date","To Date","Status","Pending With");
   
fputcsv($file,$lineData);  
   
    $query = mysqli_query($con,"SELECT * FROM fin_charity_details ORDER BY `id` DESC");
    ?>
    <?php
    $i=0; 
    while($fetch=mysqli_fetch_object($query))

  {
  $i = $i+1;  

$new_date_created_on = date('d-m-y H:i:s', strtotime($fetch->created_on)); 
$new_date_created_on; 

$t_data = mysqli_query($con,"SELECT * FROM prj_creditor WHERE group_subtype='109' AND cred_status = '1' AND id = '$fetch->creditor_id'");

$fetct_cre= mysqli_fetch_object($t_data);

$name = $fetct_cre->companynm;

$location = $fetct_cre->bilattn;

if(($fetch->charity_type) == 1){ $type = "Regular Charity";}else if(($fetch->charity_type)== 2){ $type = "Irregular Charity" ;}
if(($fetch->charity_subtype) == 1){ $sub_type = "Infinity" ;}else if(($fetch->charity_subtype)== 2){ $sub_type = "Fixed" ;}else{ $sub_type = '';}


$amount = $fetch->amount;

if(($fetch->from_date) != '0000-00-00'){
	$newDate = date("d-m-y", strtotime($fetch->from_date));  
 $newDate;
}else{
  $newDate = '';
}
 if(($fetch->to_date) != '0000-00-00'){
	$newDate2 = date("d-m-y", strtotime($fetch->to_date));  
   $newDate2;
 }else{
  $newDate2 = '';
 }

 if(($fetch->status) == 0 ) { $status_record = "Pending";}
else if(($fetch->status) == 1 ) { $status_record = "Approved" ;}
else if(($fetch->status) == 2 ) { $status_record = "Initially Approved" ;}
else if(($fetch->status) == 4 ) { $status_record = "Recheck" ;}
else if(($fetch->status) == 3 ) { $status_record = "Cancel";}

if(($fetch->status) == 0 ) { 
  $prj_name = mysqli_query($con,"SELECT * FROM mstr_emp  WHERE id = 43");
  $f_prj_name = mysqli_fetch_object($prj_name);
  $pending_with = $f_prj_name->fullname;
}else if(($fetch->status) == 2 ) { 
  $prj_name = mysqli_query($con,"SELECT * FROM mstr_emp  WHERE id = 1");
  $f_prj_name = mysqli_fetch_object($prj_name);
  $pending_with = $f_prj_name->fullname;

}else{
  $pending_with = '';
}

  $lineData = array($i,$new_date_created_on,$name,$location,$type,$sub_type,$amount,$newDate,$newDate2,$status_record,$pending_with);
  fputcsv($file,$lineData); 

  }
}else if($stage == 2){
  $file = fopen($filename,"w");
$lineData = array("Sl_No","Date","Name","Location","Charity_Type","Charity_Amount","Charity_Sub_Type","From Date","To Date","Status");
   
fputcsv($file,$lineData);  
   

if($flow_by == 43){

$query = mysqli_query($con , "SELECT * FROM fin_charity_details WHERE status = 0 ORDER BY `id` DESC");
   
 }else if($flow_by == 1){	  

 $query = mysqli_query($con , "SELECT * FROM fin_charity_details WHERE status = 2 ORDER BY `id` DESC");

 }
    ?>
    <?php
  $i = 0; 

    while($fetch=mysqli_fetch_object($query))
     
  
  {
  $i = $i+1; 

  $new_date_created_on = date('d-m-y H:i:s', strtotime($fetch->created_on)); 
											    $new_date_created_on; 

 $t_data = mysqli_query($con,"SELECT * FROM prj_creditor WHERE group_subtype='109' AND cred_status = '1' AND id = '$fetch->creditor_id'");

$fetct_cre= mysqli_fetch_object($t_data);

$name = $fetct_cre->companynm;

$location = $fetct_cre->bilattn;

if(($fetch->charity_type) == 1){ $type = "Regular Charity";}else if(($fetch->charity_type)== 2){ $type = "Irregular Charity" ;}
if(($fetch->charity_subtype) == 1){ $sub_type = "Infinity" ;}else if(($fetch->charity_subtype)== 2){ $sub_type = "Fixed" ;}else{ $sub_type = '';}


$amount = $fetch->amount;

if(($fetch->from_date) != '0000-00-00'){
	$newDate = date("d-m-y", strtotime($fetch->from_date));  
 $newDate;
}else{
  $newDate = '';
}
 if(($fetch->to_date) != '0000-00-00'){
	$newDate2 = date("d-m-y", strtotime($fetch->to_date));  
   $newDate2;
 }else{
  $newDate2 = '';
 }

 if(($fetch->status) == 0 ) { $status_record = "Pending";}
else if(($fetch->status) == 1 ) { $status_record = "Approved" ;}
else if(($fetch->status) == 2 ) { $status_record = "Initially Approved" ;}
else if(($fetch->status) == 4 ) { $status_record = "Recheck" ;}
else if(($fetch->status) == 3 ) { $status_record = "Cancel";}

  $lineData = array($i,$new_date_created_on,$name,$location,$type,$sub_type,$amount,$newDate,$newDate2,$status_record);
  fputcsv($file,$lineData); 
}
}else if($stage == 3){
  $file = fopen($filename,"w");
  $lineData = array("Sl_No","Date","Name","Location","Charity_Type","Charity_Amount","Charity_Sub_Type","From Date","To Date","Status");
     
  fputcsv($file,$lineData);  
     
  
  if(in_array($flow_by, array("87"))){

    $query = mysqli_query($con , "SELECT * FROM fin_charity_details WHERE status = 0 ORDER BY `id` DESC");
     
   }
      ?>
      <?php
    $i = 0;
      while($fetch=mysqli_fetch_object($query))
       
    
    {
    $i = $i+1; 
  
    $new_date_created_on = date('d-m-y H:i:s', strtotime($fetch->created_on)); 
                            $new_date_created_on; 
  
   $t_data = mysqli_query($con,"SELECT * FROM prj_creditor WHERE group_subtype='109' AND cred_status = '1' AND id = '$fetch->creditor_id'");
  
  $fetct_cre= mysqli_fetch_object($t_data);
  
  $name = $fetct_cre->companynm;
  
  $location = $fetct_cre->bilattn;
  
  if(($fetch->charity_type) == 1){ $type = "Regular Charity";}else if(($fetch->charity_type)== 2){ $type = "Irregular Charity" ;}
  if(($fetch->charity_subtype) == 1){ $sub_type = "Infinity" ;}else if(($fetch->charity_subtype)== 2){ $sub_type = "Fixed" ;}else{ $sub_type = '';}
  
  
  $amount = $fetch->amount;
  
  if(($fetch->from_date) != '0000-00-00'){
    $newDate = date("d-m-y", strtotime($fetch->from_date));  
   $newDate;
  }else{
    $newDate = '';
  }
   if(($fetch->to_date) != '0000-00-00'){
    $newDate2 = date("d-m-y", strtotime($fetch->to_date));  
     $newDate2;
   }else{
    $newDate2 = '';
   }
  
   if(($fetch->status) == 0 ) { $status_record = "Pending";}
  else if(($fetch->status) == 1 ) { $status_record = "Approved" ;}
  else if(($fetch->status) == 2 ) { $status_record = "Initially Approved" ;}
  else if(($fetch->status) == 4 ) { $status_record = "Recheck" ;}
  else if(($fetch->status) == 3 ) { $status_record = "Cancel";}
  
    $lineData = array($i,$new_date_created_on,$name,$location,$type,$sub_type,$amount,$newDate,$newDate2,$status_record);
    fputcsv($file,$lineData); 
  }
}else if($stage == 4){
  $file = fopen($filename,"w");
  $lineData = array("Sl_No","Date","Name","Location","Charity_Type","Charity_Amount","Charity_Sub_Type","From Date","To Date","Status");
     
  fputcsv($file,$lineData);  

    $query = mysqli_query($con , "SELECT * FROM fin_charity_details WHERE status = 2 ORDER BY `id` DESC");
     
      ?>
      <?php
     $i = 0;
      while($fetch=mysqli_fetch_object($query))
       
    
    {
    $i = $i+1; 
  
    $new_date_created_on = date('d-m-y H:i:s', strtotime($fetch->created_on)); 
                            $new_date_created_on; 
  
   $t_data = mysqli_query($con,"SELECT * FROM prj_creditor WHERE group_subtype='109' AND cred_status = '1' AND id = '$fetch->creditor_id'");
  
  $fetct_cre= mysqli_fetch_object($t_data);
  
  $name = $fetct_cre->companynm;
  
  $location = $fetct_cre->bilattn;
  
  if(($fetch->charity_type) == 1){ $type = "Regular Charity";}else if(($fetch->charity_type)== 2){ $type = "Irregular Charity" ;}
  if(($fetch->charity_subtype) == 1){ $sub_type = "Infinity" ;}else if(($fetch->charity_subtype)== 2){ $sub_type = "Fixed" ;}else{ $sub_type = '';}
  
  
  $amount = $fetch->amount;
  
  if(($fetch->from_date) != '0000-00-00'){
    $newDate = date("d-m-y", strtotime($fetch->from_date));  
   $newDate;
  }else{
    $newDate = '';
  }
   if(($fetch->to_date) != '0000-00-00'){
    $newDate2 = date("d-m-y", strtotime($fetch->to_date));  
     $newDate2;
   }else{
    $newDate2 = '';
   }
  
   if(($fetch->status) == 0 ) { $status_record = "Pending";}
  else if(($fetch->status) == 1 ) { $status_record = "Approved" ;}
  else if(($fetch->status) == 2 ) { $status_record = "Initially Approved" ;}
  else if(($fetch->status) == 4 ) { $status_record = "Recheck" ;}
  else if(($fetch->status) == 3 ) { $status_record = "Cancel";}
  
    $lineData = array($i,$new_date_created_on,$name,$location,$type,$sub_type,$amount,$newDate,$newDate2,$status_record);
    fputcsv($file,$lineData); 
  }
}else if($stage == 5){
  $file = fopen($filename,"w");
  $lineData = array("Sl_No","Date","Name","Location","Charity_Type","Charity_Amount","Charity_Sub_Type","From Date","To Date","Status");
     
  fputcsv($file,$lineData);  

    $query = mysqli_query($con , "SELECT * FROM fin_charity_details WHERE status = 1 AND is_close = 0 ORDER BY `id` DESC");
     
      ?>
      <?php
    $i = 0;
      while($fetch=mysqli_fetch_object($query))
       
    
    {

    $i = $i+1; 
  
    $new_date_created_on = date('d-m-y H:i:s', strtotime($fetch->created_on)); 
                            $new_date_created_on; 
  
   $t_data = mysqli_query($con,"SELECT * FROM prj_creditor WHERE group_subtype='109' AND cred_status = '1' AND id = '$fetch->creditor_id'");
  
  $fetct_cre= mysqli_fetch_object($t_data);
  
  $name = $fetct_cre->companynm;
  
  $location = $fetct_cre->bilattn;
  
  if(($fetch->charity_type) == 1){ $type = "Regular Charity";}else if(($fetch->charity_type)== 2){ $type = "Irregular Charity" ;}
  if(($fetch->charity_subtype) == 1){ $sub_type = "Infinity" ;}else if(($fetch->charity_subtype)== 2){ $sub_type = "Fixed" ;}else{ $sub_type = '';}
  
  
  $amount = $fetch->amount;
  
  if(($fetch->from_date) != '0000-00-00'){
    $newDate = date("d-m-y", strtotime($fetch->from_date));  
   $newDate;
  }else{
    $newDate = '';
  }
   if(($fetch->to_date) != '0000-00-00'){
    $newDate2 = date("d-m-y", strtotime($fetch->to_date));  
     $newDate2;
   }else{
    $newDate2 = '';
   }
  
   if(($fetch->status) == 0 ) { $status_record = "Pending";}
  else if(($fetch->status) == 1 ) { $status_record = "Approved" ;}
  else if(($fetch->status) == 2 ) { $status_record = "Initially Approved" ;}
  else if(($fetch->status) == 4 ) { $status_record = "Recheck" ;}
  else if(($fetch->status) == 3 ) { $status_record = "Cancel";}
  
    $lineData = array($i,$new_date_created_on,$name,$location,$type,$sub_type,$amount,$newDate,$newDate2,$status_record);
    fputcsv($file,$lineData); 
  }
}
else if($stage == 6){
  $file = fopen($filename,"w");
  $lineData = array("Sl_No","Date","Name","Location","Charity_Type","Charity_Amount","Charity_Sub_Type","From Date","To Date","Status");
     
  fputcsv($file,$lineData);  

    $query = mysqli_query($con , "SELECT * FROM fin_charity_details WHERE status = 4 ORDER BY `id` DESC");
     
      ?>
      <?php
      $i = 0;
      while($fetch=mysqli_fetch_object($query))
       
    
    {
      $i = $i+1; 
  
    $new_date_created_on = date('d-m-y H:i:s', strtotime($fetch->created_on)); 
                            $new_date_created_on; 
  
   $t_data = mysqli_query($con,"SELECT * FROM prj_creditor WHERE group_subtype='109' AND cred_status = '1' AND id = '$fetch->creditor_id'");
  
  $fetct_cre= mysqli_fetch_object($t_data);
  
  $name = $fetct_cre->companynm;
  
  $location = $fetct_cre->bilattn;
  
  if(($fetch->charity_type) == 1){ $type = "Regular Charity";}else if(($fetch->charity_type)== 2){ $type = "Irregular Charity" ;}
  if(($fetch->charity_subtype) == 1){ $sub_type = "Infinity" ;}else if(($fetch->charity_subtype)== 2){ $sub_type = "Fixed" ;}else{ $sub_type = '';}
  
  
  $amount = $fetch->amount;
  
  if(($fetch->from_date) != '0000-00-00'){
    $newDate = date("d-m-y", strtotime($fetch->from_date));  
   $newDate;
  }else{
    $newDate = '';
  }
   if(($fetch->to_date) != '0000-00-00'){
    $newDate2 = date("d-m-y", strtotime($fetch->to_date));  
     $newDate2;
   }else{
    $newDate2 = '';
   }
  
   if(($fetch->status) == 0 ) { $status_record = "Pending";}
  else if(($fetch->status) == 1 ) { $status_record = "Approved" ;}
  else if(($fetch->status) == 2 ) { $status_record = "Initially Approved" ;}
  else if(($fetch->status) == 4 ) { $status_record = "Recheck" ;}
  else if(($fetch->status) == 3 ) { $status_record = "Cancel";}
  
    $lineData = array($i,$new_date_created_on,$name,$location,$type,$sub_type,$amount,$newDate,$newDate2,$status_record);
    fputcsv($file,$lineData); 
  }
}
else if($stage == 7){
  $file = fopen($filename,"w");
  $lineData = array("Sl_No","Date","Name","Location","Charity_Type","Charity_Amount","Charity_Sub_Type","From Date","To Date","Status");
     
  fputcsv($file,$lineData);  

    $query = mysqli_query($con , "SELECT * FROM fin_charity_details WHERE status = 1 AND is_close = 1 ORDER BY `id` DESC");
     
      ?>
      <?php
     $i = 0;
      while($fetch=mysqli_fetch_object($query))
       
    
    {
    $i = $i+1; 
  
    $new_date_created_on = date('d-m-y H:i:s', strtotime($fetch->created_on)); 
                            $new_date_created_on; 
  
   $t_data = mysqli_query($con,"SELECT * FROM prj_creditor WHERE group_subtype='109' AND cred_status = '1' AND id = '$fetch->creditor_id'");
  
  $fetct_cre= mysqli_fetch_object($t_data);
  
  $name = $fetct_cre->companynm;
  
  $location = $fetct_cre->bilattn;
  
  if(($fetch->charity_type) == 1){ $type = "Regular Charity";}else if(($fetch->charity_type)== 2){ $type = "Irregular Charity" ;}
  if(($fetch->charity_subtype) == 1){ $sub_type = "Infinity" ;}else if(($fetch->charity_subtype)== 2){ $sub_type = "Fixed" ;}else{ $sub_type = '';}
  
  
  $amount = $fetch->amount;
  
  if(($fetch->from_date) != '0000-00-00'){
    $newDate = date("d-m-y", strtotime($fetch->from_date));  
   $newDate;
  }else{
    $newDate = '';
  }
   if(($fetch->to_date) != '0000-00-00'){
    $newDate2 = date("d-m-y", strtotime($fetch->to_date));  
     $newDate2;
   }else{
    $newDate2 = '';
   }
  
   if(($fetch->status) == 0 ) { $status_record = "Pending";}
  else if(($fetch->status) == 1 ) { $status_record = "Approved" ;}
  else if(($fetch->status) == 2 ) { $status_record = "Initially Approved" ;}
  else if(($fetch->status) == 4 ) { $status_record = "Recheck" ;}
  else if(($fetch->status) == 3 ) { $status_record = "Cancel";}
  
    $lineData = array($i,$new_date_created_on,$name,$location,$type,$sub_type,$amount,$newDate,$newDate2,$status_record);
    fputcsv($file,$lineData); 
  }
}
fclose($file); 

	


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();
?>
<!-- 
            ::Page Nomenclature::

            # Module Name: Charity
            # Page Name: report_ajax.php
            # About Page: Charity list report download query ajax.
        
            # Creation By: Subhankar Tripathy
            # Creation Date: 2023-02-21 

            # Modification By: 
            # Modification Date: 

            # Linked Page(s): 
            # Database Tables: fin_charity_details
        -->