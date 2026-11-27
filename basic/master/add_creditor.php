<?php
 require_once('../auth.php'); ?>
<?php require_once('../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../config.php'); ?>

<?php
  if(isset($_POST['cstmrsbmt'])) // Add query
  {   

        $group_type = mysqli_real_escape_string($con, $_POST['group_type']);
    $group_subtype = mysqli_real_escape_string($con, $_POST['group_subtype']);


    $cstmrtype = mysqli_real_escape_string($con, $_POST['cstmrtype']);

    $prmcontact = mysqli_real_escape_string($con, $_POST['prmcontact']);

    $companynm = mysqli_real_escape_string($con, $_POST['companynm']);
    $cusmail = mysqli_real_escape_string($con, $_POST['cusmail']);
    $workph = mysqli_real_escape_string($con, $_POST['workph']);
    $mobileno = mysqli_real_escape_string($con, $_POST['mobileno']);
    $dsgntn = mysqli_real_escape_string($con, $_POST['dsgntn']);
    $dprtmnt = mysqli_real_escape_string($con, $_POST['dprtmnt']);
    $website = mysqli_real_escape_string($con, $_POST['website']);
    $gsttreat = mysqli_real_escape_string($con, $_POST['gsttreat']);
    $gstin = mysqli_real_escape_string($con, $_POST['gstin']);
if($_FILES['gstin_attach']['name']!='') {
    $extq = pathinfo($_FILES['gstin_attach']['name'], PATHINFO_EXTENSION);
    $gstin_attach = time().rand(1000,9999).'.'.$extq;
    $appntupl = move_uploaded_file($_FILES["gstin_attach"]["tmp_name"], 'customer_attach/gst_attach/'.$gstin_attach);
}
else {
    $gstin_attach = '';
}
if($_FILES['pan_attach']['name']!='') {
    $extn = pathinfo($_FILES['pan_attach']['name'], PATHINFO_EXTENSION);
    $pan_attach = time().rand(1000,9999).'.'.$extn;
    $appntupl = move_uploaded_file($_FILES["pan_attach"]["tmp_name"], 'customer_attach/pan_attach/'.$pan_attach);
}
else {
    $pan_attach = '';
}

    $pan = mysqli_real_escape_string($con, $_POST['pan']);
    $supplyplace = mysqli_real_escape_string($con, $_POST['supplyplace']);
    $taxprefer = mysqli_real_escape_string($con, $_POST['taxprefer']);

    if ($taxprefer == "Taxable") {
      $exmrsn = '';
    } 
    else {
      $exmrsn = mysqli_real_escape_string($con, $_POST['exmrsn']);
    }


    $bilattn = mysqli_real_escape_string($con, $_POST['bilattn']);
    $bilcntry = mysqli_real_escape_string($con, $_POST['bilcntry']);
    $biladd = mysqli_real_escape_string($con, $_POST['biladd']);
    $bilcity = mysqli_real_escape_string($con, $_POST['bilcity']);
    $bilstate = mysqli_real_escape_string($con, $_POST['bilstate']);
    $bilzip = mysqli_real_escape_string($con, $_POST['bilzip']);
    $bilphone = mysqli_real_escape_string($con, $_POST['bilphone']);
    $bilfax = mysqli_real_escape_string($con, $_POST['bilfax']);
    $shpattn = mysqli_real_escape_string($con, $_POST['shpattn']);
    $shpcntry = mysqli_real_escape_string($con, $_POST['shpcntry']);
    $shpadd = mysqli_real_escape_string($con, $_POST['shpadd']);
    $shpcity = mysqli_real_escape_string($con, $_POST['shpcity']);
    $shpstate = mysqli_real_escape_string($con, $_POST['shpstate']);
    $shpzip = mysqli_real_escape_string($con, $_POST['shpzip']);
    $shpphone = mysqli_real_escape_string($con, $_POST['shpphone']);
    $shpfax = mysqli_real_escape_string($con, $_POST['shpfax']);
$created_by = $_SESSION['ERP_SESS_ID'];
  
    $unique_id = date('Ymdhis');
    $created_on = date('Y-m-d H:i:s');
if($group_subtype == '1'){
    $fetchchk = mysqli_query($con,"SELECT * FROM `prj_supplier` WHERE `sup_tin_no`='$gstin' and gsttreat !='Unregistered Business' and `sup_status`!='2' ");
    $numchk=mysqli_num_rows($fetchchk);
    if($numchk>0)
    {
      $msg="Supplier Details Already Added"; 
    }
    else{
$query = "INSERT INTO `prj_supplier`(`group_type`, `group_subtype`, `cstmrtype`, `supplier_name`, `supplier_contact`, `supplier_altno`, `contact_person`, `supplier_mail`, `dsgntn`, `dprtmnt`, `website`, `gsttreat`, `sup_tin_no`, `gstin_attach`, `supplier_pan`, `pan_attach`, `supplyplace`, `taxprefer`, `exmrsn`, `bilattn`, `bilcntry`, `supplier_address`, `bilcity`, `bilstate`, `bilphone`, `bilfax`, `suplr_pincode`, `shpattn`, `shpcntry`, `shpadd`, `shpcity`, `shpstate`, `shpzip`, `shpphone`, `shpfax`,`created_by`,`sup_status`,`unique_id`, `created_on`, `status`) VALUES ('$group_type','$group_subtype','$cstmrtype','$companynm','$workph','$mobileno','$prmcontact','$cusmail','$dsgntn','$dprtmnt','$website','$gsttreat','$gstin','$gstin_attach','$pan','$pan_attach','$supplyplace','$taxprefer','$exmrsn','$bilattn','$bilcntry','$biladd','$bilcity','$bilstate','$bilphone','$bilfax','$bilzip','$shpattn','$shpcntry','$shpadd','$shpcity','$shpstate','$shpzip','$shpphone','$shpfax','$created_by','0','$unique_id','$created_on','1')";

    $sql = mysqli_query($con , $query);
 $last_id=mysqli_insert_id($con);
    if($sql){


    $oth = count($_POST['other_name']);



    for ($i=0; $i<$oth; $i++){



if ($_POST['other_name'][0] != ''){



        $other_name = $_POST['other_name'][$i];

        if($_FILES['other_attach']['name'][$i]!='') {

    $exn = pathinfo($_FILES['other_attach']['name'][$i], PATHINFO_EXTENSION);

    $other_attach = time().rand(1000,9999).'.'.$exn;

    $ottupl = move_uploaded_file($_FILES["other_attach"]["tmp_name"][$i], 'customer_attach/other_attach/'.$other_attach);
          }
         else {
    $other_attach = '';
          }
    $othins = mysqli_query($con, "INSERT INTO `prj_supplier_otherdocs`( `document_name`, `doc_attach`, `unique_id`, `status`) VALUES ('$other_name','$other_attach','$unique_id','1')");
    }
}
    require_once('tlgrm_crdtr_notification.php');
   // SupplierAddNotification($con,$last_id);
$msg="Supplier Details Added";
    }


  }
  }
  
  else if($group_subtype == '2')
   {


$fetchchk = mysqli_query($con,"SELECT * FROM `prj_vendor` WHERE `tin_no`='$gstin' and gsttreat !='Unregistered Business' and `vendor_status`!='2' ");
    $numchk=mysqli_num_rows($fetchchk);
    if($numchk>0)
    {
      $msg="Vendor Details Already Added"; 
    }
    else{ 


$query = "INSERT INTO `prj_vendor`(`group_type`, `group_subtype`, `cstmrtype`, `vendor_name`, `vendor_contact`, `vendor_altno`, `vendor_mail`, `contact_name`, `desgn`, `dprtmnt`, `website`, `gsttreat`, `tin_no`, `gstin_attach`, `vendor_pan`, `pan_attach`, `supplyplace`, `taxprefer`, `exmrsn`, `bilattn`, `bilcntry`, `vendor_address`, `bilcity`, `bilstate`, `bilphone`, `bilfax`, `pin`, `shpattn`, `shpcntry`, `shpadd`, `shpcity`, `shpstate`, `shpzip`, `shpphone`, `shpfax`, `created_by`, `vendor_status`, `unique_id`, `created_on`, `status`) VALUES ('$group_type','$group_subtype','$cstmrtype','$companynm','$workph','$mobileno','$cusmail','$prmcontact','$dsgntn','$dprtmnt','$website','$gsttreat','$gstin','$gstin_attach','$pan','$pan_attach','$supplyplace','$taxprefer','$exmrsn','$bilattn','$bilcntry','$biladd','$bilcity','$bilstate','$bilphone','$bilfax','$bilzip','$shpattn','$shpcntry','$shpadd','$shpcity','$shpstate','$shpzip','$shpphone','$shpfax','$created_by','0','$unique_id','$created_on','1')";

    $sql = mysqli_query($con , $query);
 $last_id=mysqli_insert_id($con);
    if($sql){


    $oth = count($_POST['other_name']);



    for ($i=0; $i<$oth; $i++){



if ($_POST['other_name'][0] != ''){



        $other_name = $_POST['other_name'][$i];

        if($_FILES['other_attach']['name'][$i]!='') {

    $exn = pathinfo($_FILES['other_attach']['name'][$i], PATHINFO_EXTENSION);

    $other_attach = time().rand(1000,9999).'.'.$exn;

    $ottupl = move_uploaded_file($_FILES["other_attach"]["tmp_name"][$i], 'customer_attach/other_attach/'.$other_attach);
          }
         else {
    $other_attach = '';
          }
    $othins = mysqli_query($con, "INSERT INTO `prj_vendor_otherdocs`( `document_name`, `doc_attach`, `unique_id`, `status`) VALUES ('$other_name','$other_attach','$unique_id','1')");
    }
}
 require_once('tlgrm_crdtr_notification.php');
    //VendorAddNotification($con,$last_id);
$msg="Vendor Details Added";
    }




     }
   }  


   else if($group_subtype == '3'){
$fetchchk = mysqli_query($con,"SELECT * FROM `prj_transport` WHERE `gstin`='$gstin' and gsttreat !='Unregistered Business' and `tport_status`!='2' ");
    $numchk=mysqli_num_rows($fetchchk);
    if($numchk>0)
    {
      $msg="Transporter Details Already Added"; 
    }
    else {

$query = "INSERT INTO `prj_transport`(`group_type`, `group_subtype`, `cstmrtype`, `transport_name`, `transport_person`, `transport_contact`, `transport_altno`, `transport_mail`, `dsgntn`, `dprtmnt`, `website`, `gsttreat`, `gstin`, `gstin_attach`, `pan`, `pan_attach`, `supplyplace`, `taxprefer`, `exmrsn`, `bilattn`, `bilcntry`, `transport_address`, `bilcity`, `bilstate`, `bilphone`, `bilfax`, `bilzip`, `shpattn`, `shpcntry`, `shpadd`, `shpcity`, `shpstate`, `shpzip`, `shpphone`, `shpfax`, `created_by`, `tport_status`, `unique_id`, `created_on`, `status`) VALUES ('$group_type', '$group_subtype', '$cstmrtype', '$companynm', '$prmcontact', '$workph', '$mobileno', '$cusmail', '$dsgntn', '$dprtmnt', '$website', '$gsttreat', '$gstin', '$gstin_attach', '$pan', '$pan_attach', '$supplyplace', '$taxprefer', '$exmrsn', '$bilattn', '$bilcntry', '$biladd', '$bilcity', '$bilstate', '$bilphone', '$bilfax', '$bilzip', '$shpattn', '$shpcntry', '$shpadd', '$shpcity', '$shpstate', '$shpzip', '$shpphone', '$shpfax', '$created_by', '0', '$unique_id', '$created_on', '1')";

    $sql = mysqli_query($con , $query);
 $last_id=mysqli_insert_id($con);
if($sql){

    $oth = count($_POST['other_name']);



    for ($i=0; $i<$oth; $i++){



if ($_POST['other_name'][0] != ''){



        $other_name = $_POST['other_name'][$i];

        if($_FILES['other_attach']['name'][$i]!='') {

    $exn = pathinfo($_FILES['other_attach']['name'][$i], PATHINFO_EXTENSION);

    $other_attach = time().rand(1000,9999).'.'.$exn;

    $ottupl = move_uploaded_file($_FILES["other_attach"]["tmp_name"][$i], 'customer_attach/other_attach/'.$other_attach);
          }
         else {
    $other_attach = '';
          }
    $othins = mysqli_query($con, "INSERT INTO `prj_transport_otherdocs`( `document_name`, `doc_attach`, `unique_id`, `status`) VALUES ('$other_name','$other_attach','$unique_id','1')");
    }
}
 require_once('tlgrm_crdtr_notification.php');
    //TransportAddNotification($con,$last_id);
$msg="Trnasporter Details Added";



}



    }
   }


   else {


    $fetchchk = mysqli_query($con,"SELECT * FROM `prj_creditor` WHERE `gstin`='$gstin' and gsttreat !='Unregistered Business'  and `cred_status`!='2' ");
    $numchk=mysqli_num_rows($fetchchk);
    if($numchk>0)
    {
      $msg="Creditor Details Already Added"; 
    }
    else{
$query = "INSERT INTO `prj_creditor`( `group_type`, `group_subtype`, `cstmrtype`, `prmcontact`, `companynm`, `cusmail`, `workph`, `mobileno`, `dsgntn`, `dprtmnt`, `website`, `gsttreat`, `gstin`, `pan`, `gstin_attach`, `pan_attach`, `supplyplace`, `taxprefer`, `exmrsn`, `bilattn`, `bilcntry`, `biladd`, `bilcity`, `bilstate`, `bilzip`, `bilphone`, `bilfax`, `shpattn`, `shpcntry`, `shpadd`, `shpcity`, `shpstate`, `shpzip`, `shpphone`, `shpfax`, `created_by`, `created_on`, `cred_status`, `unique_id`, `status`) VALUES ('$group_type', '$group_subtype', '$cstmrtype', '$prmcontact', '$companynm', '$cusmail', '$workph', '$mobileno', '$dsgntn', '$dprtmnt', '$website', '$gsttreat', '$gstin', '$pan', '$gstin_attach', '$pan_attach', '$supplyplace', '$taxprefer', '$exmrsn', '$bilattn', '$bilcntry', '$biladd', '$bilcity', '$bilstate', '$bilzip', '$bilphone', '$bilfax', '$shpattn', '$shpcntry', '$shpadd', '$shpcity', '$shpstate', '$shpzip', '$shpphone', '$shpfax', '$created_by', '$created_on', '0', '$unique_id', '1')";

    $sql = mysqli_query($con , $query);
$last_id=mysqli_insert_id($con);
    if($sql){


    $oth = count($_POST['other_name']);



    for ($i=0; $i<$oth; $i++){



if ($_POST['other_name'][0] != ''){



        $other_name = $_POST['other_name'][$i];

        if($_FILES['other_attach']['name'][$i]!='') {

    $exn = pathinfo($_FILES['other_attach']['name'][$i], PATHINFO_EXTENSION);

    $other_attach = time().rand(1000,9999).'.'.$exn;

    $ottupl = move_uploaded_file($_FILES["other_attach"]["tmp_name"][$i], 'customer_attach/other_attach/'.$other_attach);
          }
         else {
    $other_attach = '';
          }
    $othins = mysqli_query($con, "INSERT INTO `prj_creditor_otherdocs`( `document_name`, `doc_attach`, `unique_id`, `status`) VALUES ('$other_name','$other_attach','$unique_id','1')");
    }
}
 require_once('tlgrm_crdtr_notification.php');
    //CreditorAddNotification($con,$last_id);
$msg="Creditor Details Added";
    }


  }

   }
  
}
?>











 <?php
if(isset($_POST['upcstmrsbmt'])){

$id = $_GET['id'];
$subtype = $_GET['subtype'];



    $cstmrtype = mysqli_real_escape_string($con, $_POST['cstmrtype']);

    $prmcontact = mysqli_real_escape_string($con, $_POST['prmcontact']);

    $companynm = mysqli_real_escape_string($con, $_POST['companynm']);
    $cusmail = mysqli_real_escape_string($con, $_POST['cusmail']);
    $workph = mysqli_real_escape_string($con, $_POST['workph']);
    $mobileno = mysqli_real_escape_string($con, $_POST['mobileno']);
    $dsgntn = mysqli_real_escape_string($con, $_POST['dsgntn']);
    $dprtmnt = mysqli_real_escape_string($con, $_POST['dprtmnt']);
    $website = mysqli_real_escape_string($con, $_POST['website']);
    $gsttreat = mysqli_real_escape_string($con, $_POST['gsttreat']);
    $gstin = mysqli_real_escape_string($con, $_POST['gstin']);

if($_POST['gstin_attach_u']!='' && $_FILES['gstin_attach']['name']== FALSE) //For File update with existing value

        {
            $gstin_attach = $_POST['gstin_attach_u']; // hidden value
        }

else{    

if($_FILES['gstin_attach']['name']!='') { // for new file insert with previous data exist


    $extq = pathinfo($_FILES['gstin_attach']['name'], PATHINFO_EXTENSION);
    $gstin_attach = time().rand(1000,9999).'.'.$extq;
    $appntupl = move_uploaded_file($_FILES["gstin_attach"]["tmp_name"], 'customer_attach/gst_attach/'.$gstin_attach);

}

else {
    $gstin_attach = '';
}

}


if($_POST['pan_attach_u']!='' && $_FILES['pan_attach']['name']== FALSE) //For File update with existing value

        {
            $pan_attach = $_POST['pan_attach_u']; // hidden value
        }

else{    

if($_FILES['pan_attach']['name']!='') {
    $extn = pathinfo($_FILES['pan_attach']['name'], PATHINFO_EXTENSION);
    $pan_attach = time().rand(1000,9999).'.'.$extn;
    $appntupl = move_uploaded_file($_FILES["pan_attach"]["tmp_name"], 'customer_attach/pan_attach/'.$pan_attach);
}

else {
    $pan_attach = '';
}

}
    $pan = mysqli_real_escape_string($con, $_POST['pan']);
    $supplyplace = mysqli_real_escape_string($con, $_POST['supplyplace']);
    $taxprefer = mysqli_real_escape_string($con, $_POST['taxprefer']);

    if ($taxprefer == "Taxable") {
      $exmrsn = '';
    } 
    else {
      $exmrsn = mysqli_real_escape_string($con, $_POST['exmrsn']);
    }
    $bilattn = mysqli_real_escape_string($con, $_POST['bilattn']);
    $bilcntry = mysqli_real_escape_string($con, $_POST['bilcntry']);
    $biladd = mysqli_real_escape_string($con, $_POST['biladd']);
    $bilcity = mysqli_real_escape_string($con, $_POST['bilcity']);
    $bilstate = mysqli_real_escape_string($con, $_POST['bilstate']);
    $bilzip = mysqli_real_escape_string($con, $_POST['bilzip']);
    $bilphone = mysqli_real_escape_string($con, $_POST['bilphone']);
    $bilfax = mysqli_real_escape_string($con, $_POST['bilfax']);
    $shpattn = mysqli_real_escape_string($con, $_POST['shpattn']);
    $shpcntry = mysqli_real_escape_string($con, $_POST['shpcntry']);
    $shpadd = mysqli_real_escape_string($con, $_POST['shpadd']);
    $shpcity = mysqli_real_escape_string($con, $_POST['shpcity']);
    $shpstate = mysqli_real_escape_string($con, $_POST['shpstate']);
    $shpzip = mysqli_real_escape_string($con, $_POST['shpzip']);
    $shpphone = mysqli_real_escape_string($con, $_POST['shpphone']);
    $shpfax = mysqli_real_escape_string($con, $_POST['shpfax']);
if($subtype == '1'){
$query = "UPDATE `prj_supplier` SET `cstmrtype`='$cstmrtype',`supplier_name`='$companynm',`supplier_contact`='$workph',`supplier_altno`='$mobileno',`contact_person`='$prmcontact',`supplier_mail`='$cusmail',`dsgntn`='$dsgntn',`dprtmnt`='$dprtmnt',`website`='$website',`gsttreat`='$gsttreat',`sup_tin_no`='$gstin',`gstin_attach`='$gstin_attach',`supplier_pan`='$pan',`pan_attach`='$pan_attach',`supplyplace`='$supplyplace',`taxprefer`='$taxprefer',`exmrsn`='$exmrsn',`bilattn`='$bilattn',`bilcntry`='$bilcntry',`supplier_address`='$biladd',`bilcity`='$bilcity',`bilstate`='$bilstate',`bilphone`='$bilphone',`bilfax`='$bilfax',`suplr_pincode`='$bilzip',`shpattn`='$shpattn',`shpcntry`='$shpcntry',`shpadd`='$shpadd',`shpcity`='$shpcity',`shpstate`='$shpstate',`shpzip`='$shpzip',`shpphone`='$shpphone',`shpfax`='$shpfax' WHERE `id`=".$id;



$sql = mysqli_query($con,$query);
if($sql){

   $deleteqry =mysqli_query($con , "DELETE from `prj_supplier_otherdocs` where `unique_id`='$_POST[unique_id]'");


 $oth = count($_POST['other_name']);



   for ($i=0; $i<$oth; $i++){

    if ($_POST['other_name'][0] != ''){


         $unique_id = $_POST['unique_id'];

         $other_name = $_POST['other_name'][$i];

         if(isset($_POST['other_attach'][$i])!='' && $_FILES['other_attach']['name'][$i]== FALSE) //For File update with existing value

         {

              $other_attach = $_POST['other_attach'][$i]; // hidden value

         }

         else{



         if($_FILES['other_attach']['name'][$i]!='') { // for new file insert with previous data exist

 $exn = pathinfo($_FILES['other_attach']['name'][$i], PATHINFO_EXTENSION);

    $other_attach = time().rand(1000,9999).'.'.$exn;

    $ottupl = move_uploaded_file($_FILES["other_attach"]["tmp_name"][$i], 'customer_attach/other_attach/'.$other_attach);

             }
             else {
                 $other_attach = '';
             }
  }
       $othins = mysqli_query($con, "INSERT INTO `prj_supplier_otherdocs`( `document_name`, `doc_attach`, `unique_id`, `status`) VALUES ('$other_name','$other_attach','$unique_id','1')");

     }
}


  $msg = "Supplier Details Updated Successfully";
}

}
else if($subtype == '2'){
$query = "UPDATE `prj_vendor` SET `cstmrtype`='$cstmrtype',`vendor_name`='$companynm',`vendor_contact`='$workph',`vendor_altno`='$mobileno',`vendor_mail`='$cusmail',`contact_name`='$prmcontact',`desgn`='$dsgntn',`dprtmnt`='$dprtmnt',`website`='$website',`gsttreat`='$gsttreat',`tin_no`='$gstin',`gstin_attach`='$gstin_attach',`vendor_pan`='$pan',`pan_attach`='$pan_attach',`supplyplace`='$supplyplace',`taxprefer`='$taxprefer',`exmrsn`='$exmrsn',`bilattn`='$bilattn',`bilcntry`='$bilcntry',`vendor_address`='$biladd',`bilcity`='$bilcity',`bilstate`='$bilstate',`bilphone`='$bilphone',`bilfax`='$bilfax',`pin`='$bilzip',`shpattn`='$shpattn',`shpcntry`='$shpcntry',`shpadd`='$shpadd',`shpcity`='$shpcity',`shpstate`='$shpstate',`shpzip`='$shpzip',`shpphone`='$shpphone',`shpfax`='$shpfax' WHERE `id`=".$id;



$sql = mysqli_query($con,$query);
if($sql){

   $deleteqry =mysqli_query($con , "DELETE from `prj_vendor_otherdocs` where `unique_id`='$_POST[unique_id]'");


 $oth = count($_POST['other_name']);



   for ($i=0; $i<$oth; $i++){

    if ($_POST['other_name'][0] != ''){


         $unique_id = $_POST['unique_id'];

         $other_name = $_POST['other_name'][$i];

         if(isset($_POST['other_attach'][$i])!='' && $_FILES['other_attach']['name'][$i]== FALSE) //For File update with existing value

         {

              $other_attach = $_POST['other_attach'][$i]; // hidden value

         }

         else{



         if($_FILES['other_attach']['name'][$i]!='') { // for new file insert with previous data exist

 $exn = pathinfo($_FILES['other_attach']['name'][$i], PATHINFO_EXTENSION);

    $other_attach = time().rand(1000,9999).'.'.$exn;

    $ottupl = move_uploaded_file($_FILES["other_attach"]["tmp_name"][$i], 'customer_attach/other_attach/'.$other_attach);

             }
             else {
                 $other_attach = '';
             }
  }
       $othins = mysqli_query($con, "INSERT INTO `prj_vendor_otherdocs`( `document_name`, `doc_attach`, `unique_id`, `status`) VALUES ('$other_name','$other_attach','$unique_id','1')");

     }
}


  $msg = "Supplier Details Updated Successfully";
}



}

else if($subtype == '3'){

$query = "UPDATE `prj_transport` SET `cstmrtype`='$cstmrtype',`transport_name`='$companynm',`transport_person`='$prmcontact',`transport_contact`='$workph',`transport_altno`='$mobileno',`transport_mail`='$cusmail',`dsgntn`='$dsgntn',`dprtmnt`='$dprtmnt',`website`='$website',`gsttreat`='$gsttreat',`gstin`='$gstin',`gstin_attach`='$gstin_attach',`pan`='$pan',`pan_attach`='$pan_attach',`supplyplace`='$supplyplace',`taxprefer`='$taxprefer',`exmrsn`='$exmrsn',`bilattn`='$bilattn',`bilcntry`='$bilcntry',`transport_address`='$biladd',`bilcity`='$bilcity',`bilstate`='$bilstate',`bilphone`='$bilphone',`bilfax`='$bilfax',`bilzip`='$bilzip',`shpattn`='$shpattn',`shpcntry`='$shpcntry',`shpadd`='$shpadd',`shpcity`='$shpcity',`shpstate`='$shpstate',`shpzip`='$shpzip',`shpphone`='$shpphone',`shpfax`='$shpfax' WHERE `id`=".$id;



$sql = mysqli_query($con,$query);


if($sql){
   $deleteqry =mysqli_query($con , "DELETE from `prj_transport_otherdocs` where `unique_id`='$_POST[unique_id]'");


 $oth = count($_POST['other_name']);



   for ($i=0; $i<$oth; $i++){

    if ($_POST['other_name'][0] != ''){


         $unique_id = $_POST['unique_id'];

         $other_name = $_POST['other_name'][$i];

         if(isset($_POST['other_attach'][$i])!='' && $_FILES['other_attach']['name'][$i]== FALSE) //For File update with existing value

         {

              $other_attach = $_POST['other_attach'][$i]; // hidden value

         }

         else{



         if($_FILES['other_attach']['name'][$i]!='') { // for new file insert with previous data exist

 $exn = pathinfo($_FILES['other_attach']['name'][$i], PATHINFO_EXTENSION);

    $other_attach = time().rand(1000,9999).'.'.$exn;

    $ottupl = move_uploaded_file($_FILES["other_attach"]["tmp_name"][$i], 'customer_attach/other_attach/'.$other_attach);

             }
             else {
                 $other_attach = '';
             }
  }
       $othins = mysqli_query($con, "INSERT INTO `prj_transport_otherdocs`( `document_name`, `doc_attach`, `unique_id`, `status`) VALUES ('$other_name','$other_attach','$unique_id','1')");

     }
}


  $msg = "Transporter Details Updated Successfully";

}

}

else{
$query ="UPDATE `prj_creditor` SET `cstmrtype`='$cstmrtype',`prmcontact`='$prmcontact',`companynm`='$companynm',`cusmail`='$cusmail',`workph`='workph',`mobileno`='$mobileno',`dsgntn`='$dsgntn',`dprtmnt`='$dprtmnt',`website`='$website',`gsttreat`='$gsttreat',`gstin`='$gstin',`pan`='$pan',`gstin_attach`='$gstin_attach',`pan_attach`='$pan_attach',`supplyplace`='$supplyplace',`taxprefer`='$taxprefer',`exmrsn`='$exmrsn',`bilattn`='$bilattn',`bilcntry`='$bilcntry',`biladd`='$biladd',`bilcity`='$bilcity',`bilstate`='$bilstate',`bilzip`='$bilzip',`bilphone`='$bilphone',`bilfax`='$bilfax',`shpattn`='$shpattn',`shpcntry`='$shpcntry',`shpadd`='$shpadd',`shpcity`='$shpcity',`shpstate`='$shpstate',`shpzip`='$shpzip',`shpphone`='$shpphone',`shpfax`='$shpfax' WHERE `id`=".$id;



$sql = mysqli_query($con,$query);


if($sql){
   $deleteqry =mysqli_query($con , "DELETE from `prj_creditor_otherdocs` where `unique_id`='$_POST[unique_id]'");


 $oth = count($_POST['other_name']);



   for ($i=0; $i<$oth; $i++){

    if ($_POST['other_name'][0] != ''){


         $unique_id = $_POST['unique_id'];

         $other_name = $_POST['other_name'][$i];

         if(isset($_POST['other_attach'][$i])!='' && $_FILES['other_attach']['name'][$i]== FALSE) //For File update with existing value

         {

              $other_attach = $_POST['other_attach'][$i]; // hidden value

         }

         else{



         if($_FILES['other_attach']['name'][$i]!='') { // for new file insert with previous data exist

 $exn = pathinfo($_FILES['other_attach']['name'][$i], PATHINFO_EXTENSION);

    $other_attach = time().rand(1000,9999).'.'.$exn;

    $ottupl = move_uploaded_file($_FILES["other_attach"]["tmp_name"][$i], 'customer_attach/other_attach/'.$other_attach);

             }
             else {
                 $other_attach = '';
             }
  }
       $othins = mysqli_query($con, "INSERT INTO `prj_creditor_otherdocs`( `document_name`, `doc_attach`, `unique_id`, `status`) VALUES ('$other_name','$other_attach','$unique_id','1')");

     }
}


  $msg = "Creditor Details Updated Successfully";

}




}

}



  ?>
<?php
if(isset($_GET['id'])){

$id = $_GET['id'];

$subtype = $_GET['subtype'];


if($subtype == '1'){

        $sql_fetch = mysqli_query($con,"SELECT x.*,y.`typenm`,z.`subtypenm`,a.`sname` FROM `prj_supplier` x,`fin_grouping_type` y,`fin_grouping_subtype` z,`prj_state` a WHERE x.`group_type`=y.`id` AND x.`supplyplace`=a.`id` AND x.`group_subtype`= z.`id` AND x.`id`=".$id);

            $fetch = mysqli_fetch_object($sql_fetch);
}
else if($subtype == '2'){

        $sql_fetch = mysqli_query($con,"SELECT x.*,y.`typenm`,z.`subtypenm`,a.`sname` FROM `prj_vendor` x,`fin_grouping_type` y,`fin_grouping_subtype` z,`prj_state` a WHERE x.`group_type`=y.`id` AND x.`supplyplace`=a.`id` AND x.`group_subtype`= z.`id` AND x.`id`=".$id);

            $fetch = mysqli_fetch_object($sql_fetch);
}

else if($subtype == '3'){

        $sql_fetch = mysqli_query($con,"SELECT x.*,y.`typenm`,z.`subtypenm`,a.`sname` FROM `prj_transport` x,`fin_grouping_type` y,`fin_grouping_subtype` z,`prj_state` a WHERE x.`group_type`=y.`id` AND x.`supplyplace`=a.`id` AND x.`group_subtype`= z.`id` AND x.`id`=".$id);

            $fetch = mysqli_fetch_object($sql_fetch);
}

else{

        $sql_fetch = mysqli_query($con,"SELECT x.*,y.`typenm`,z.`subtypenm`,a.`sname` FROM `prj_creditor` x,`fin_grouping_type` y,`fin_grouping_subtype` z,`prj_state` a WHERE x.`group_type`=y.`id` AND x.`supplyplace`=a.`id` AND x.`group_subtype`= z.`id` AND x.`id`=".$id);

            $fetch = mysqli_fetch_object($sql_fetch);
}


}

 ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['id'])) { echo "Update Creditor Details"; } else { echo "Add Creditor Details" ;} ?> : Suryam Group</title>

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
    <script src="../js/bootstrap.min.js"></script>
		
    <link rel="shortcut icon" href="../images/favicon.png" />

     <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous">

    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>

    <script>
    // Form Validation
    $(document).ready(function(){
    	
      $("#cstmrsbmt").click(function(){
        	
        var group_subtype = $("#group_subtype").val();
        //var salutation = $("#salutation").val();
        var prmcontact = $("#prmcontact").val();
        var companynm = $("#companynm").val();
        var workph = $("#workph").val();
        var website = $("#website").val();
        var gsttreat = $("#gsttreat").val();
        var gstin = $("#gstin").val();
        var gstinval = $("#gstinval").val();
        var pan = $("#pan").val();
        var supplyplace = $("#supplyplace").val();

        var bilattn = $("#bilattn").val();
        var bilcntry = $("#bilcntry").val();
        var biladd = $("#biladd").val();
        var bilcity = $("#bilcity").val();
        var bilstate = $("#bilstate").val();
        var bilzip = $("#bilzip").val();
        var bilphone = $("#bilphone").val();
        var shpattn = $("#shpattn").val();
        var shpcntry = $("#shpcntry").val();
        var shpadd = $("#shpadd").val();
        var shpcity = $("#shpcity").val();
        var shpstate = $("#shpstate").val();
        var shpzip = $("#shpzip").val();
        var shpphone = $("#shpphone").val();


        // Checking for Blank Fields.
        if(group_subtype ==''){
          $('#group_subtype').css("border","2px solid #ec1313");
          alert("Select The Group Sub type For Customer");
          $('#group_subtype').focus();
          return false;
        }
        // if(salutation ==''){
        //   $('#group_subtype').css("border","1px solid #D3D3D3");
        //   $('#salutation').css("border","2px solid #ec1313");
        //   alert("Select The Salutation For The Primary Contact Name");
        //   $('#salutation').focus();
        //   return false;
        // }

        else if (prmcontact == '') {
          $('#group_subtype,#salutation').css("border","1px solid #D3D3D3");

          $('#prmcontact').css("border","2px solid #ec1313");
          alert("Mention The Primary Contact Name");
          $('#prmcontact').focus();
          return false;
        }

        else if (companynm == '') {
          $('#group_subtype,#salutation, #prmcontact').css("border","1px solid #D3D3D3");

          $('#companynm').css("border","2px solid #ec1313");
          alert("Mention The Company Name");
          $('#companynm').focus();
          return false;
        }

        else if (workph == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm').css("border","1px solid #D3D3D3");

          $('#workph').css("border","2px solid #ec1313");
          alert("Provide The Work Phone Number");
          $('#workph').focus();
          return false;
        }

       /* else if (website == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph').css("border","1px solid #D3D3D3");

          $('#website').css("border","2px solid #ec1313");
          alert("Mention The Website Address");
          $('#website').focus();
          return false;
        }*/

        else if (gsttreat == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website').css("border","1px solid #D3D3D3");

          $('#gsttreat').css("border","2px solid #ec1313");
          alert("Select The GST Treatment");
          $('#gsttreat').focus();
          return false;
        }
        else if (gstin == '' && (gsttreat == 'Registered Business - Regular' || gsttreat == 'Registered Business - Composition' || gsttreat == 'Special Economic Zone')) {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website,#gsttreat').css("border","1px solid #D3D3D3");

          $('#gstin').css("border","2px solid #ec1313");
          alert("Please Enter GSTIN");
          $('#gstin').focus();
          return false;
        }
        // else if (gstin != '' && gsttreat != 'Unregistered Business' && gstinval==1) {
        //   $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website,#gsttreat').css("border","1px solid #D3D3D3");

        //   $('#gstin').css("border","2px solid #ec1313");
        //   alert("Customer already exist.Please Enter another  GSTIN");
        //   $('#gstin').focus();
        //   return false;
        // }
        else if (pan == '' && (gsttreat == 'Registered Business - Regular' || gsttreat == 'Registered Business - Composition' || gsttreat == 'Special Economic Zone')) {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website,#gsttreat,#gstin').css("border","1px solid #D3D3D3");

          $('#pan').css("border","2px solid #ec1313");
          alert("Please enter pan");
          $('#pan').focus();
          return false;
        }
        else if (supplyplace == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website,#gsttreat,#gstin,#pan').css("border","1px solid #D3D3D3");

          $('.selectized').css("border","2px solid #ec1313");
          alert("Select The supply place");
          $('.selectized').focus();
          return false;
        }

        

        else if (bilattn == '') {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #supplyplace').css("border","1px solid #D3D3D3");

          $('#bilattn').css("border","2px solid #ec1313");
          alert("Mention The Billing Attention");
          $('#addrs').click();
          $('#bilattn').focus();
          return false;
        }

        else if (bilcntry == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn').css("border","1px solid #D3D3D3");

          $('#bilcntry').css("border","2px solid #ec1313");
          alert("Mention The Billing Country Name");
          $('#bilcntry').focus();
          return false;
        }

        else if (biladd == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry').css("border","1px solid #D3D3D3");

          $('#biladd').css("border","2px solid #ec1313");
          alert("Mention The Billing Address");
          $('#biladd').focus();
          return false;
        }

        else if (bilcity == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd').css("border","1px solid #D3D3D3");

          $('#bilcity').css("border","2px solid #ec1313");
          alert("Mention The Billing City");
          $('#bilcity').focus();
          return false;
        }

        else if (bilstate == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity').css("border","1px solid #D3D3D3");

          $('#bilstate').css("border","2px solid #ec1313");
          alert("Mention The Billing State");
          $('#bilstate').focus();
          return false;
        }

        else if (bilzip == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate').css("border","1px solid #D3D3D3");

          $('#bilzip').css("border","2px solid #ec1313");
          alert("Mention The Billing Zip Code");
          $('#bilzip').focus();
          return false;
        }

        else if (bilphone == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip').css("border","1px solid #D3D3D3");

          $('#bilphone').css("border","2px solid #ec1313");
          alert("Mention The Billing Phone Number");
          $('#bilphone').focus();
          return false;
        }

        else if (shpattn == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone').css("border","1px solid #D3D3D3");

          $('#shpattn').css("border","2px solid #ec1313");
          alert("Mention The Shipping Attention");
          $('#shpattn').focus();
          return false;
        }

        else if (shpcntry == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone, #shpattn').css("border","1px solid #D3D3D3");

          $('#shpcntry').css("border","2px solid #ec1313");
          alert("Mention The Shipping Country");
          $('#shpcntry').focus();
          return false;
        }

        else if (shpadd == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone, #shpattn, #shpcntry').css("border","1px solid #D3D3D3");

          $('#shpadd').css("border","2px solid #ec1313");
          alert("Mention The Shipping Address");
          $('#shpadd').focus();
          return false;
        }

        else if (shpcity == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone, #shpattn, #shpcntry, #shpadd').css("border","1px solid #D3D3D3");

          $('#shpcity').css("border","2px solid #ec1313");
          alert("Mention The Shipping City");
          $('#shpcity').focus();
          return false;
        }

        else if (shpstate == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone, #shpattn, #shpcntry, #shpadd, #shpcity').css("border","1px solid #D3D3D3");

          $('#shpstate').css("border","2px solid #ec1313");
          alert("Mention The Shipping State");
          $('#shpstate').focus();
          return false;
        }

        else if (shpzip == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone, #shpattn, #shpcntry, #shpadd, #shpcity, #shpstate').css("border","1px solid #D3D3D3");

          $('#shpzip').css("border","2px solid #ec1313");
          alert("Mention The Shipping Zip Code");
          $('#shpzip').focus();
          return false;
        }

        else if (shpphone == '') {
          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone, #shpattn, #shpcntry, #shpadd, #shpcity, #shpstate, #shpzip').css("border","1px solid #D3D3D3");

          $('#shpphone').css("border","2px solid #ec1313");
          alert("Mention The Shipping Phone Number");
          $('#shpphone').focus();
          return false;
        }

        else {
        	return true;
        }
      });
    });
    </script>

    <script type="text/javascript">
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
    </script>



<script type="text/javascript">
$(document).ready(function() {
    var max_fields      = 7; //Maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap"); //Fields wrapper
    var add_button      = $(".add_field_button"); //Add button ID
   
    var x = 1; //initlal text box count
    var s = 2;
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
           $(wrapper).append('<div class="col-lg-12" id="append"> <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">   <div class="form-group">        <input type="text" class="form-control other_name" name="other_name[]" id="other_name'+s+'"  placeholder="Enter Name" autocomplete="off"> </div>   </div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"> <input type="file" class="form-control" name="other_attach[]" id="other_attach'+s+'" placeholder="Mention GSTIN/UIN" autocomplete="off"></div></div><button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button> </div>'); //add input box


    } 
 
    


    });



    s++;





    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append').remove(); x--;
    })
      
});
</script>  


<script type="text/javascript">
  
  if(window.history.replaceState){
    history.replaceState(null, null, window.location.href);
  }
</script>

<!-- <script type="text/javascript">
  $(document).ready(function(){
  $("#other_name").keyup(function(){
alert('fg');
//$("#other_attach"+s).attr('required','required');
})
});
</script> -->
    <script>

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
    </script>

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
            <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Creditor Details"; } else { echo "Add Creditor Details" ;} ?></h4>
          </div>
          <!-- /.col-lg-12 -->
        </div>
			  <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->  
  				<span style="float:right;">
  					<button onClick='<?php if(isset($_GET['id'])){if($subtype ==1){ echo 'javascript:location.href="mngcreditor.php"';}else if($subtype ==2){echo 'javascript:location.href="mng_crdtr_vendor.php"';}else if($subtype ==3){echo 'javascript:location.href="mng_crdtr_transport.php"';}else{echo 'javascript:location.href="mng_crdtr_other.php"';}}else{ if(isset($msg)) { echo 'javascript:history.go(-2)';}else{ echo 'javascript:history.go(-1)';};} ?>' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
  				</span>					
				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
				    <fieldset>
              <legend><h5><b>&nbsp;</b></h5></legend>	
               <div class="row" style="margin-left: 10px;">
                <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                  <div class="form-group">
                    <label for="cstmrtype">Type </label><br>
                     <select class="form-control " name="group_type" readonly>
                      <?php
                        $plcqr = mysqli_query($con, "SELECT * FROM `fin_grouping_type` WHERE `status`='1' and id='3'");
                        while ($fthplc = mysqli_fetch_object($plcqr)) {
                          $select='';
                          if ($fetch->group_type == $fthplc->id) {
                             $select='selected';
                          }
                          echo "<option value='".$fthplc->id."'".$select.">".$fthplc->typenm."</option>";
                        }
                      ?>
                    </select>
                   
                  </div>
                </div>
                <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                  <div class="form-group">
                    <label for="cstmrtype"> SubType</label><br>
                   <select class="form-control " name="group_subtype" id="group_subtype">

                      <option value="">--- Select ---</option>
                      <?php
                        $plcqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `undergrp`='Type' and `grptypnm`='3' and  `status`='1'");
                        while ($fthplc = mysqli_fetch_object($plcqr)) {
                           $select='';
                           if(isset($_GET['id'])){
                           if ($fetch->group_subtype == $fthplc->id) {
                             $select='selected';
                          }
                        }
                          echo "<option value='".$fthplc->id."'".$select.">".$fthplc->subtypenm."</option>";
                        }
                      ?>
                    </select>
                  </div>
                </div>
              </div>
				      <div class="row" style="margin-left: 10px;">
                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                  <div class="form-group">
                    <label for="cstmrtype">Customer Type</label><br>
                    <input type="radio" name="cstmrtype" id="cstmrtype" value="Business"
                      <?php
                        if (isset($_GET['id'])) {
                          if ($fetch->cstmrtype == "Business") {
                            echo "checked";
                          }
                        } else { echo "checked"; }
                      ?>> Business &nbsp; &nbsp;
                    <input type="radio" name="cstmrtype" id="cstmrtype" value="Individual"
                      <?php
                        if (isset($_GET['id'])) {
                          if ($fetch->cstmrtype == "Individual") {
                            echo "checked";
                          }
                        }
                      ?>> Individual
                  </div>
                </div>
              </div>
                  <?php 
if(isset($_GET['id'])){?>
<script>
$("#group_subtype").css("pointer-events","none");
</script>

 <?php } ?> 
              <div class="row" style="margin-left: 10px;">

                                <div class="col-lg-4 ">
                  <div class="form-group">
                    <label for="prmcontact">Primary Contact</label><br>
                    <div class="row">
                      <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                        <input type="text" class="form-control" name="prmcontact" id="prmcontact" placeholder="Name of The Customer" value="<?php if (isset($_GET['id'])) { if($subtype == '1'){echo $fetch->contact_person;} else if($subtype == '2'){echo $fetch->contact_name;} else if($subtype == '3'){echo $fetch->transport_person;}else{echo $fetch->prmcontact;}  } ?>" autocomplete="off" >
                      </div>
    
                    </div>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="companynm">Company Name</label><br>
                    <input type="text" class="form-control" name="companynm" id="companynm" value="<?php if (isset($_GET['id'])) { if($subtype == '1'){echo $fetch->supplier_name;} else if($subtype == '2'){echo $fetch->vendor_name;}else if($subtype == '3'){echo $fetch->transport_name;} else{echo $fetch->companynm;}  } ?>" placeholder="Name of The Company" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3 ">
                  <div class="form-group">
                    <label for="cusmail">Customer Email</label><br>
                    <input type="email" class="form-control" name="cusmail" id="cusmail" value="<?php if (isset($_GET['id'])) { if($subtype == '1'){echo $fetch->supplier_mail;} else if($subtype == '2'){echo $fetch->vendor_mail;} else if($subtype == '3'){echo $fetch->transport_mail;}else{echo $fetch->cusmail;}  } ?>" placeholder="Mail ID of The Customer" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-4 ">
                  <div class="form-group">
                    <label for="cusphone">Customer Phone</label><br>
                    <div class="row">
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                        <input type="text" class="form-control" name="workph" id="workph" value="<?php if (isset($_GET['id'])) {if($subtype == '1'){echo $fetch->supplier_contact;} else if($subtype == '2'){echo $fetch->vendor_contact;}else if($subtype == '3'){echo $fetch->transport_contact;}else{echo $fetch->workph;} } ?>" placeholder="Work Phone" autocomplete="off">
                      </div>
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="margin-left: -20px;">
                        <input type="text" class="form-control" name="mobileno" id="mobileno" value="<?php if (isset($_GET['id'])) { if($subtype == '1'){echo $fetch->supplier_altno;} else if($subtype == '2'){echo $fetch->vendor_altno;} else if($subtype == '3'){echo $fetch->transport_altno;}else{echo $fetch->mobileno;}} ?>" placeholder="Mobile" autocomplete="off">
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-2 ">
                  <div class="form-group">
                    <label for="dsgntn">Designation</label><br>
                    <input type="text" class="form-control" name="dsgntn" id="dsgntn" value="<?php if (isset($_GET['id'])) {  if($subtype == '1'){echo $fetch->dsgntn;} else if($subtype == '2'){echo $fetch->desgn;} else if($subtype == '3'){echo $fetch->dsgntn;}else{echo $fetch->dsgntn;}} ?>" placeholder="Mention Designation" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="dprtmnt">Department</label><br>
                    <input type="text" class="form-control" name="dprtmnt" id="dprtmnt" value="<?php if (isset($_GET['id'])) { if($subtype == '1'){echo $fetch->dprtmnt;} else if($subtype == '2'){echo $fetch->dprtmnt;}else if($subtype == '3'){echo $fetch->dprtmnt;}else{echo $fetch->dprtmnt;}} ?>" placeholder="Department Name" autocomplete="off">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="website">Website</label><br>
                    <input type="text" class="form-control" name="website" id="website" value="<?php if (isset($_GET['id'])) { if($subtype == '1'){echo $fetch->website;} else if($subtype == '2'){echo $fetch->website;}else if($subtype == '3'){echo $fetch->website;}else{echo $fetch->website;}} ?>" placeholder="www.websitename.com" autocomplete="off">
                  </div>
                </div>

                <div class="col-lg-12" style="margin-top: 10px;">
                  <div class="panel panel-default" style="overflow: auto;">
                    <!-- <div class="panel-heading">
                      Basic Tabs
                    </div> -->
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                      <!-- Nav tabs -->
                      <ul class="nav nav-tabs">
                        <li class="active"><a href="#othrdtls" data-toggle="tab">Other Details</a></li>
                        <li><a href="#address" data-toggle="tab" id="addrs">Address</a></li>
                        <!-- <li><a href="#contacts" data-toggle="tab">Contact Persons</a></li> -->
                      </ul>

                      <!-- Tab panes -->
                      <div class="tab-content">
                        <div class="tab-pane fade in active" id="othrdtls">
                          <div class="othrcontent" style="margin-top: 10px;">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                              <div class="form-group">
                                <label for="gsttreat">GST Treatment</label><br>
                                <select class="form-control" name="gsttreat" id="gsttreat">
                                  <?php
                                    if (isset($_GET['id'])) {
                                      echo "<option value='".$fetch->gsttreat."'>".$fetch->gsttreat."</option>";
                                    }
                                  ?>
                                  <option value="">--- Select ---</option>
                                  <option value="Registered Business - Regular">Registered Business - Regular</option>
                                  <option value="Registered Business - Composition">Registered Business - Composition</option>
                                  <option value="Unregistered Business">Unregistered Business</option>
                                  <option value="Consumer">Consumer</option>
                                  <option value="Overseas">Overseas</option>
                                  <option value="Special Economic Zone">Special Economic Zone</option>
                                  <option value="Deemed Export">Deemed Export</option>
                                </select>
                              </div>
                            </div>
                             <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                              <div class="form-group">
                                <label for="supplyplace">Place Of Supply</label><br>
                                <select class="form-control selectized" name="supplyplace" id="supplyplace">
                                  <?php
                                    if (isset($_GET['id'])) {
                                      $stid = $fetch->supplyplace;
                                      $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
                                      $fthst = mysqli_fetch_object($splyqr);
                                      echo "<option value='".$fthst->id."'>".$fthst->sname."</option>";
                                    }
                                  ?>
                                  <option value="">--- Select ---</option>
                                  <?php
                                    $plcqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");
                                    while ($fthplc = mysqli_fetch_object($plcqr)) {
                                      echo "<option value='".$fthplc->id."'>".$fthplc->sname."</option>";
                                    }
                                  ?>
                                </select>
                              </div>
                            </div>
                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                              <div class="form-group">
                                <label for="taxprefer">Tax Preference</label><br>
                                <input type="radio" name="taxprefer" id="taxprefer" value="Taxable" 
                                <?php 
                                  if (isset($_GET['id'])) {
                                    if ($fetch->taxprefer == "Taxable") {
                                      echo "checked";
                                    }
                                  } else { echo "checked"; }
                                ?>> Taxable &nbsp; &nbsp;
                                <input type="radio" name="taxprefer" id="taxprefer" value="Tax Exempt"
                                <?php 
                                  if (isset($_GET['id'])) {
                                    if ($fetch->taxprefer == "Tax Exempt") {
                                      echo "checked";
                                    }
                                  }
                                ?>> Tax Exempt
                              </div>
                            </div>
                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12" id="showReason" style="
                            <?php
                              if (isset($_GET['id'])) {
                                if ($fetch->taxprefer == "Taxable") {
                                  echo "display: none;";
                                }
                              } else { echo "display: none;"; }
                            ?>">
                              <div class="form-group">
                                <label for="exmrsn">Exemption Reason</label><br>
                                <input type="text" class="form-control" name="exmrsn" id="exmrsn" value="<?php if (isset($_GET['id'])) { echo $fetch->exmrsn; } ?>" placeholder="Reason for Excluding This Contact From GST" autocomplete="off">
                              </div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                              <div class="form-group">
                                <label for="gstin">GSTIN / UIN</label><br>
                                <input type="text" class="form-control" name="gstin" id="gstin" value="<?php if (isset($_GET['id'])) { if($subtype == '1'){echo $fetch->sup_tin_no;} else if($subtype == '2'){echo $fetch->tin_no;}else if($subtype == '3'){echo $fetch->gstin;}else{echo $fetch->gstin;}} ?>" placeholder="Mention GSTIN/UIN" autocomplete="off" <?php if(isset($_GET['id'])){ echo 'readonly';} ?>>
                                <input type="hidden" name="gstinval" id="gstinval" value="">
                              </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                <label for="gstin_attach">GSTIN Attachment</label><br>
                                <input type="file" class="form-control" name="gstin_attach" id="gstin_attach" value="" placeholder="Mention GSTIN/UIN" autocomplete="off">
                                <?php if(isset($_GET['id'])) {?>
                                  <br>
                                  <span><a href="customer_attach/gst_attach/<?php echo $fetch->gstin_attach;  ?>" target="_blank"><?php echo $fetch->gstin_attach;  ?></a></span>

                                  <input type="hidden" name="gstin_attach_u" value="<?php if($fetch->gstin_attach != ''){echo $fetch->gstin_attach;}else{echo ' ';} ?>"class= "form-control">
                                <?php } ?>
                              </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                              <div class="form-group">
                                <label for="pan">PAN</label><br>
                                <input type="text" class="form-control" name="pan" id="pan" value="<?php if (isset($_GET['id'])) { if($subtype == '1'){echo $fetch->supplier_pan;} else if($subtype == '2'){echo $fetch->vendor_pan;}else if($subtype == '3'){echo $fetch->pan;}else{echo $fetch->pan;}} ?>" placeholder="Provide PAN" autocomplete="off">
                              </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                              <div class="form-group">
                                <label for="pan_attach">Pan Attachment</label><br>
                                <input type="file" class="form-control" name="pan_attach" id="pan_attach" value="" placeholder="Mention GSTIN/UIN" autocomplete="off">
                                 <?php if(isset($_GET['id'])) {?>
                                  <br>
                                  <span><a href="customer_attach/pan_attach/<?php echo $fetch->pan_attach;  ?>" target="_blank"><?php echo $fetch->pan_attach;  ?></a></span>
                                     <input type="hidden" name="pan_attach_u" value="<?php if($fetch->pan_attach != ''){echo $fetch->pan_attach;}else{echo ' ';} ?>"class= "form-control">
                                <?php } ?>
                              </div>
                            </div>
                            <div class="input_fields_wrap">
                             
                            <div  class="col-lg-12">
                         <?php if(isset($_GET['id'])){ ?>
<input type="hidden" name="unique_id" value="<?php echo $fetch->unique_id; ?>">
                            <?php  }?>
                         <?php if (!isset($_GET['id'])) {?>
              
                                <div class="clearfix"></div>
                          <!--     <?php //} }}?> -->
                              
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                  <div class="form-group">
                                    <label for="other_name">Other</label><br>
                                    <input type="text" class="form-control" name="other_name[]" id="other_name"  placeholder="Enter Attachment Name" autocomplete="off">
                                  </div>
                                </div>
                            
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                  <div class="form-group">
                                    <label for="other_attach">Other Attachment</label><br>
                                    <input type="file" class="form-control" name="other_attach[]" id="other_attach"  placeholder="Mention GSTIN/UIN" autocomplete="off">

                                  </div>
                                </div>
                                <?php } ?>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                  <div class="form-group">
                                    <label for="other">&nbsp;</label>
                                    <button type="button" class="btn btn-primary btn-xs add_field_button" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                  </div>
                                </div>
                              
                             </div>
          <?php if(isset($_GET['id'])){ 

                                if($subtype == '1'){
                                $attachother = mysqli_query($con, "SELECT * FROM `prj_supplier_otherdocs` WHERE `status`='1' and unique_id='".$fetch->unique_id."'");


                                $coun = mysqli_num_rows($attachother);

} else if($subtype == '2'){

                     $attachother = mysqli_query($con, "SELECT * FROM `prj_vendor_otherdocs` WHERE `status`='1' and unique_id='".$fetch->unique_id."'");


                                $coun = mysqli_num_rows($attachother);


}

else if($subtype == '3'){
                  $attachother = mysqli_query($con, "SELECT * FROM `prj_transport_otherdocs` WHERE `status`='1' and unique_id='".$fetch->unique_id."'");


                                $coun = mysqli_num_rows($attachother);

}

else{

  $attachother = mysqli_query($con, "SELECT * FROM `prj_creditor_otherdocs` WHERE `status`='1' and unique_id='".$fetch->unique_id."'");


                                $coun = mysqli_num_rows($attachother);
  
}

                                if($coun > 0)
                                 {

                     $k = 1;   
                        while ($fthother = mysqli_fetch_object($attachother)) { ?>

<div class="col-lg-12" id="append">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
        <div class="form-group"> 
          <input type="text" class="form-control" name="other_name[]" id="other_name" value="<?php echo $fthother->document_name; ?>" placeholder="Enter Name" autocomplete="off"> 
        </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
        <div class="form-group"> 
          <input type="file" class="form-control" name="other_attach[]" value="" id="other_attach" placeholder="Mention GSTIN/UIN" autocomplete="off">
          <?php if($fthother->doc_attach != ''){ ?>

   <input type="hidden" name="other_attach[]" value="<?php echo $fthother->doc_attach; ?>" class= "form-control">
 <?php } ?>
           <span><a href="customer_attach/other_attach/<?php echo  $fthother->doc_attach;  ?>" target="_blank"><?php echo  $fthother->doc_attach;  ?></a></span>
        </div>
    </div>

                        <?php if($k> 1) {?>              
    <button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button> 
<?php } ?>
  </div>
  <?php $k++; }} else{ ?>
<div class="col-lg-12" id="append3">
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
        <div class="form-group"> <input type="text" class="form-control" name="other_name[]" id="other_name" placeholder="Enter Name" autocomplete="off"> </div>
    </div>
    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
        <div class="form-group"> <input type="file" class="form-control" name="other_attach[]" id="other_attach" placeholder="Mention GSTIN/UIN" autocomplete="off"></div>
    </div>
  </div>

  <?php }  }?>

                         
                           
                          </div>
                        </div>

                        <div class="tab-pane fade" id="address">
                          <div class="adrs" style="margin-top: 10px;">
                            <div class="row">
                              <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                <h5><strong style="text-decoration: underline;">BILLING ADDRESS</strong></h5>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="bilattn">Attention</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input class="form-control" type="text" name="bilattn" id="bilattn" value="<?php if (isset($_GET['id'])) { echo $fetch->bilattn; } ?>" placeholder="Billing Attention" autocomplete="off">
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="bilcntry">Country</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <select class="form-control" name="bilcntry" id="bilcntry">
                                      <?php
                                        if (isset($_GET['id'])) {
                                          echo "<option value='".$fetch->bilcntry."'>".$fetch->bilcntry."</option>";
                                        }
                                      ?>
                                      <option value="">Select</option>
                                      <option value="India">India</option>
                                      <option value="Myanmar (Burma)">Myanmar (Burma)</option>
                                      <option value="Sri Lanka">Sri Lanka</option>
                                      <option value="Bangladesh">Bangladesh</option>
                                      <option value="Thailand">Thailand</option>
                                      <option value="China">China</option>
                                    </select>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="biladd">Address</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <textarea class="form-control" name="biladd" id="biladd" rows="3" placeholder="Billing Address Details" autocomplete="off" style="resize: none;"><?php if (isset($_GET['id'])) { if($subtype == '1'){echo $fetch->supplier_address;} else if($subtype == '2'){echo $fetch->vendor_address;}else if($subtype == '3'){echo $fetch->transport_address;}else{echo $fetch->biladd;}} ?></textarea>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="bilcity">City</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input class="form-control" type="text" name="bilcity" id="bilcity" value="<?php if (isset($_GET['id'])) { echo $fetch->bilcity; } ?>" placeholder="Name of The City" autocomplete="off">
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="bilstate">State</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <select class="form-control" name="bilstate" id="bilstate">
                                      <?php
                                      if(isset($_GET['id'])){
                                        $blstid = $fetch->bilstate;
                                        $sqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$blstid'");
                                        $fst = mysqli_fetch_object($sqr);
                                        echo "<option value='".$fst->id."'>".$fst->sname."</option>";
                                      }?>
                                      <option value="">--Select--</option>
                                      <?php
                                        $sqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");
                                        while ($fthst = mysqli_fetch_object($sqr)) {
                                          echo "<option value='".$fthst->id."'>".$fthst->sname."</option>";
                                        }
                                      ?>
                                    </select>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="bilzip">Zip Code</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input type="text" class="form-control" name="bilzip" id="bilzip" value="<?php if (isset($_GET['id'])) { if($subtype == '1'){echo $fetch->suplr_pincode;}else if($subtype == '2'){echo $fetch->pin;}else if($subtype == '3'){echo $fetch->bilzip;}else{echo $fetch->bilzip;} } ?>" placeholder="Enter ZIP" autocomplete="off">
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="bilphone">Phone</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input type="text" class="form-control" name="bilphone" id="bilphone" value="<?php if (isset($_GET['id'])) { echo $fetch->bilphone; } ?>" placeholder="Provide Phone Number" autocomplete="off">
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="bilfax">Fax</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input type="text" class="form-control" name="bilfax" id="bilfax" value="<?php if (isset($_GET['id'])) { echo $fetch->bilfax; } ?>" placeholder="Fax Number If Any" autocomplete="off">
                                  </div>
                                </div>
                              </div>
                              <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                <div class="row">
                                  <div class="col-lg-6">
                                    <h5><strong style="text-decoration: underline;">SHIPPING ADDRESS</strong></h5>
                                  </div>
                                  <div class="col-lg-6">
                                    <input type="button" class="btn btn-info" name="copybildtls" id="copybildtls" value="▼ Copy Billing Address" onClick="getShipDtls();">
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="shpattn">Attention</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input class="form-control" type="text" name="shpattn" id="shpattn" value="<?php if (isset($_GET['id'])) { echo $fetch->shpattn; } ?>" placeholder="Shipping Attention" autocomplete="off">
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="shpcntry">Country</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <select class="form-control" name="shpcntry" id="shpcntry">
                                      <?php
                                        if (isset($_GET['id'])) {
                                          echo "<option value='".$fetch->shpcntry."'>".$fetch->shpcntry."</option>";
                                        }
                                      ?>
                                      <option value="">--Select--</option>
                                      <option value="India">India</option>
                                      <option value="Myanmar (Burma)">Myanmar (Burma)</option>
                                      <option value="Sri Lanka">Sri Lanka</option>
                                      <option value="Bangladesh">Bangladesh</option>
                                      <option value="Thailand">Thailand</option>
                                      <option value="China">China</option>
                                    </select>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="shpadd">Address</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <textarea class="form-control" name="shpadd" id="shpadd" rows="3" placeholder="Shipping Address Details" autocomplete="off" style="resize: none;"><?php if (isset($_GET['id'])) { echo $fetch->shpadd; } ?></textarea>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="shpcity">City</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input class="form-control" type="text" name="shpcity" id="shpcity" value="<?php if (isset($_GET['id'])) { echo $fetch->shpcity; } ?>" placeholder="Name of The City" autocomplete="off">
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="shpstate">State</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <select class="form-control" name="shpstate" id="shpstate">
                                      <?php
                                      if(isset($_GET['id'])){
                                        $sid = $fetch->shpstate;
                                        $stateqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$sid'");
                                        $fhst = mysqli_fetch_object($stateqr);

                                        echo "<option value='".$fhst->id."'>".$fhst->sname."</option>";
                                     } ?>
                                      <option value="">Select</option>
                                      <?php
                                        $sqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");
                                        while ($fthst = mysqli_fetch_object($sqr)) {
                                          echo "<option value='".$fthst->id."'>".$fthst->sname."</option>";
                                        }
                                      ?>
                                    </select>
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="shpzip">Zip Code</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input type="text" class="form-control" name="shpzip" id="shpzip" value="<?php if (isset($_GET['id'])) { echo $fetch->shpzip; } ?>" placeholder="Enter ZIP" autocomplete="off">
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="shpphone">Phone</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input type="text" class="form-control" name="shpphone" id="shpphone" value="<?php if (isset($_GET['id'])) { echo $fetch->shpphone; } ?>" placeholder="Provide Phone Number" autocomplete="off">
                                  </div>
                                </div>
                                <div class="row">
                                  <div class="col-lg-4">
                                    <label for="shpfax">Fax</label>
                                  </div>
                                  <div class="col-lg-8 form-group">
                                    <input type="text" class="form-control" name="shpfax" id="shpfax" value="<?php if (isset($_GET['id'])) { echo $fetch->shpfax; } ?>" placeholder="Fax Number If Any" autocomplete="off">
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>

                       
                      </div>
                    </div>
                    <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
                </div>
                <!-- /.col-lg-6 -->

                <div class="col-lg-12">	
                  <div class="form-group">
    						    <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upcstmrsbmt"; } else { echo "cstmrsbmt" ;} ?>" id="cstmrsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
    				      </div>
                </div>
				      </div>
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
   <script type="text/javascript">
  $(document).ready(function () {
      $('#supplyplace').selectize({
          sortField: 'text'
      });
  });

</script>
  </body>
</html>
