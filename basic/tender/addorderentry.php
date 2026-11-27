<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  $history="-1"; // Variable set for History back to just 1 recent page.

  if(isset($_POST['usrsbmt'])) // Add query
  {
    $tndrnum =  mysqli_real_escape_string($con, $_POST['tndrnum']);

    $unique_code =  "T".rand(100,999)."END".rand(100,999)."ER";
    $otndrname=mysqli_real_escape_string($con, $_POST['tndrname']);
    $onsubdtoe=mysqli_real_escape_string($con, $_POST['onsubdt']);
    $offsubdtoe=mysqli_real_escape_string($con, $_POST['offsubdt']);

    $wrkordr = mysqli_real_escape_string($con, $_POST['wrkordr']);
    $loadt = mysqli_real_escape_string($con, $_POST['loadt']);
    $acptdeadline = mysqli_real_escape_string($con, $_POST['acptdeadline']);
    $acptltrno = mysqli_real_escape_string($con, $_POST['acptltrno']);
    $agrmntddln =  mysqli_real_escape_string($con, $_POST['agrmntddln']);
    $agrmntno =  mysqli_real_escape_string($con, $_POST['agrmntno']);
    $loaval =  mysqli_real_escape_string($con, $_POST['loaval']);
    $loaqnty =  mysqli_real_escape_string($con, $_POST['loaqnty']);
    $cmpltnenddt =  mysqli_real_escape_string($con, $_POST['cmpltnenddt']);
    $bomapwo =  mysqli_real_escape_string($con, $_POST['bomapwo']);
    $cpbg = mysqli_real_escape_string($con, $_POST['cpbg']);
    $valdt = mysqli_real_escape_string($con, $_POST['valdt']);
    $cpbgval = mysqli_real_escape_string($con, $_POST['cpbgval']);
    $pbg = mysqli_real_escape_string($con, $_POST['pbg']);
    $validitydt = mysqli_real_escape_string($con, $_POST['validitydt']);
    $pbgval = mysqli_real_escape_string($con, $_POST['pbgval']);
    $emdrtrn = mysqli_real_escape_string($con, $_POST['emdrtrn']);
    $rtrndt = mysqli_real_escape_string($con, $_POST['rtrndt']);
    $emdval = mysqli_real_escape_string($con, $_POST['emdval']);
    $tstrpt = mysqli_real_escape_string($con, $_POST['tstrpt']);
    $matinspctn = mysqli_real_escape_string($con, $_POST['matinspctn']);
    $inspctndt = mysqli_real_escape_string($con, $_POST['inspctndt']);
    $mininsqnty = mysqli_real_escape_string($con, $_POST['mininsqnty']);
    $cmpltncert = mysqli_real_escape_string($con, $_POST['cmpltncert']);
    $issuedt = mysqli_real_escape_string($con, $_POST['issuedt']);
    $preparedby = mysqli_real_escape_string($con, $_POST['preparedby']);
    $prepareddt = mysqli_real_escape_string($con, $_POST['prepareddt']);
    $checkedby = mysqli_real_escape_string($con, $_POST['checkedby']);
    $wohoto = mysqli_real_escape_string($con, $_POST['wohoto']);
    $wohodt = mysqli_real_escape_string($con, $_POST['wohodt']);
    $cchoto = mysqli_real_escape_string($con, $_POST['cchoto']);
    $cchodt = mysqli_real_escape_string($con, $_POST['cchodt']);
    $created_on = date('Y-m-d H:i:s');

 if(isset($_POST['upldloa'])!= '' && empty($_FILES['upldloa']['name'])){
    $ful = pathinfo($_FILES['upldloa']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $ulext = pathinfo($_FILES['upldloa']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $upldloa = $ful.'-'.time().'.'.$ulext;
    move_uploaded_file($_FILES["upldloa"]["tmp_name"], 'uploads/orderentry/main/'.$upldloa);
}
else{
   $upldloa="";
}
if(isset($_POST['upldacptltr'])!= '' && empty($_FILES['upldacptltr']['name'])){
    $fua = pathinfo($_FILES['upldacptltr']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $uaext = pathinfo($_FILES['upldacptltr']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $upldacptltr = $fua.'-'.time().'.'.$uaext;
    move_uploaded_file($_FILES["upldacptltr"]["tmp_name"], 'uploads/orderentry/main/'.$upldacptltr);
}
else{
  $upldacptltr="";
}
if(isset($_POST['upldagrmnt'])!= '' && empty($_FILES['upldagrmnt']['name'])){

    $fupag = pathinfo($_FILES['upldagrmnt']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $upagext = pathinfo($_FILES['upldagrmnt']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $upldagrmnt = $fupag.'-'.time().'.'.$upagext;
    move_uploaded_file($_FILES["upldagrmnt"]["tmp_name"], 'uploads/orderentry/main/'.$upldagrmnt);
}
else{
$upldagrmnt="";
}

if(isset($_POST['pbgupld'])!= '' && empty($_FILES['pbgupld']['name'])){

    $fup = pathinfo($_FILES['pbgupld']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $puext = pathinfo($_FILES['pbgupld']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $pbgupld = $fup.'-'.time().'.'.$puext;
    move_uploaded_file($_FILES["pbgupld"]["tmp_name"], 'uploads/orderentry/main/'.$pbgupld);
}
else{
   $pbgupld="";
}

if(isset($_POST['cpbgupld'])!= '' && empty($_FILES['cpbgupld']['name'])){

    $fuc = pathinfo($_FILES['cpbgupld']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $cuext = pathinfo($_FILES['cpbgupld']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $cpbgupld = $fuc.'-'.time().'.'.$cuext;
    move_uploaded_file($_FILES["cpbgupld"]["tmp_name"], 'uploads/orderentry/main/'.$cpbgupld);
}
else{
  $cpbgupld="";
}

if(isset($_POST['rtnemdupld'])!= '' && empty($_FILES['rtnemdupld']['name'])){

    $fure = pathinfo($_FILES['rtnemdupld']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $reuext = pathinfo($_FILES['rtnemdupld']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $rtnemdupld = $fure.'-'.time().'.'.$reuext;
    move_uploaded_file($_FILES["rtnemdupld"]["tmp_name"], 'uploads/orderentry/main/'.$rtnemdupld);
}
else{
   $rtnemdupld="";
}

if(isset($_POST['upldtstrpt'])!= '' && empty($_FILES['upldtstrpt']['name'])){

    $futr = pathinfo($_FILES['upldtstrpt']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $truext = pathinfo($_FILES['upldtstrpt']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $upldtstrpt = $futr.'-'.time().'.'.$truext;
    move_uploaded_file($_FILES["upldtstrpt"]["tmp_name"], 'uploads/orderentry/main/'.$upldtstrpt);
}
else{
 $upldtstrpt="";
}

if(isset($_POST['upldcert'])!= '' && empty($_FILES['upldcert']['name'])){

    $fupcr = pathinfo($_FILES['upldcert']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $crupext = pathinfo($_FILES['upldcert']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $upldcert = $fupcr.'-'.time().'.'.$crupext;
    move_uploaded_file($_FILES["upldcert"]["tmp_name"], 'uploads/orderentry/main/'.$upldcert);
}
else{
  $upldcert="";
}

    // Main Table Insertion
    $insquery = "INSERT INTO `tend_orderentry` ( `unique_code`, `tndrnum`,`otndrname`,`onsubdtoe`,`offsubdtoe`, `wrkordr`, `loadt`, `upldloa`, `acptdeadline`, `acptltrno`, `upldacptltr`, `agrmntddln`, `agrmntno`, `upldagrmnt`, `loaval`, `loaqnty`, `cmpltnenddt`, `bomapwo`, `cpbg`, `valdt`, `cpbgval`, `pbg`, `validitydt`, `pbgval`, `emdrtrn`, `rtrndt`, `emdval`, `pbgupld`, `cpbgupld`, `rtnemdupld`, `upldtstrpt`, `tstrpt`, `matinspctn`, `inspctndt`, `mininsqnty`, `cmpltncert`, `issuedt`, `upldcert`, `preparedby`, `prepareddt`, `checkedby`, `wohoto`, `wohodt`, `cchoto`, `cchodt`, `created_on`, `status`) VALUES ('$unique_code', '$tndrnum', '$otndrname','$onsubdtoe','$offsubdtoe', '$wrkordr', '$loadt', '$upldloa', '$acptdeadline', '$acptltrno', '$upldacptltr', '$agrmntddln', '$agrmntno', '$upldagrmnt', '$loaval', '$loaqnty', '$cmpltnenddt', '$bomapwo', '$cpbg', '$valdt', '$cpbgval', '$pbg', '$validitydt', '$pbgval', '$emdrtrn', '$rtrndt', '$emdval', '$pbgupld', '$cpbgupld', '$rtnemdupld', '$upldtstrpt', '$tstrpt', '$matinspctn', '$inspctndt', '$mininsqnty', '$cmpltncert', '$issuedt', '$upldcert', '$preparedby', '$prepareddt', '$checkedby', '$wohoto', '$wohodt', '$cchoto', '$cchodt', '$created_on', '1')";

    $sql = mysqli_query($con, $insquery);

    if ($sql) {

      // Technical Specification Append Insertion
        $num = count($_POST['techspecs']);

        for($i = 0; $i < $num; $i++) {

          if($_POST['techspecs'][0]!="") {

            $techspecs =  mysqli_real_escape_string($con, $_POST['techspecs'][$i]);

            $insqry = mysqli_query($con, "INSERT INTO `tend_orderentry_techspecs` (`unq_code`, `techspecs`, `status`) VALUES ('$unique_code', '$techspecs', '1')");
          }
        }
      // End of Technical Specification Append Insertion


      // Manufacturer / Supplier Append Insertion
        $total = count($_POST['supplier']);

        for($i = 0; $i < $total; $i++) {

          if($_POST['supplier'][0]!="") {

            $supplier =  mysqli_real_escape_string($con, $_POST['supplier'][$i]);

            $insqry = mysqli_query($con, "INSERT INTO `tend_orderentry_suppliers` (`unq_code`, `supplier`, `status`) VALUES ('$unique_code', '$supplier', '1')");
          }
        }
      // End of Manufacturer / Supplier Append Insertion


      // Other Terms & Conditions Append Insertion
        $ttl = count($_POST['othrterms']);

        for($i = 0; $i < $ttl; $i++) {

          if($_POST['othrterms'][0]!="") {

            $othrterms =  mysqli_real_escape_string($con, $_POST['othrterms'][$i]);

            $insqry = mysqli_query($con, "INSERT INTO `tend_orderentry_tnc` (`unq_code`, `othrterms`, `status`) VALUES ('$unique_code', '$othrterms', '1')");
          }
        }
      // End of Other Terms & Conditions Append Insertion


      // New Items Changed Append Insertion
        $ttl = count($_POST['itemschngd']);

        for($i = 0; $i < $ttl; $i++) {

          if($_POST['itemschngd'][0]!="") {

            $itemschngd = mysqli_real_escape_string($con, $_POST['itemschngd'][$i]);

            $insqry = mysqli_query($con, "INSERT INTO `tend_orderentry_items_changed` (`unq_code`, `itemschngd`, `status`) VALUES ('$unique_code', '$itemschngd', '1')");
          }
        }
      // End of New Items Changed Append Insertion


      // New Supplier Append Insertion
        $cntr = count($_POST['nwsupplier']);

        for($i = 0; $i < $cntr; $i++) {

          if($_POST['nwsupplier'][0]!="") {

            $nwsupplier =  mysqli_real_escape_string($con, $_POST['nwsupplier'][$i]);

            $insqry = mysqli_query($con, "INSERT INTO `tend_orderentry_newsupplier` (`unq_code`, `nwsupplier`, `status`) VALUES ('$unique_code', '$nwsupplier', '1')");
          }
        }
      // End of New Supplier Append Insertion


      // Letters & Communication Append Insertion
        if (isset($_POST['ltrcomm'][0]) && $_POST['ltrcomm'][0]!= '') {
          $counter = count($_POST['ltrcomm']);

          for ($i=0; $i < $counter; $i++) {
            $ltrcomm = mysqli_real_escape_string($con, $_POST['ltrcomm'][$i]);
            $commdt = mysqli_real_escape_string($con, $_POST['commdt'][$i]);

            if ($_FILES['upldltr']['name'][$i] != "") {
              $flnm = pathinfo($_FILES['upldltr']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['upldltr']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
              $ltrs = $flnm.'-'.date("dmY").$i.'.'.$ext;
              $mvqtfl = move_uploaded_file($_FILES["upldltr"]["tmp_name"][$i], 'uploads/orderentry/letters/'.$ltrs);
            }

            else {
              $ltrs = "";
            }

            $insrtn = mysqli_query($con, "INSERT INTO `tend_orderentry_letters` (`unq_code`, `ltrcomm`, `commdt`, `upldltr`, `status`) VALUES ('$unique_code', '$ltrcomm', '$commdt', '$ltrs', '1')");
          }
        }
      // End of Letters & Communication Append Insertion

      $msg = "<p style='color:#1578a5;'><strong>Tender Order Entry data has been added successfully</strong></p>";
    }
    
    else {
      $msg = "<p style='color:#c40e0e;'><strong>Order Entry data can't be added or Similar data already exist</strong></p>";
    }
  }
?>

<?php

  if (isset($_POST['upusrsbmt'])) // Update Query
  {
    $id=$_GET['id'];
     $tcdqry = mysqli_query($con, "SELECT * FROM `tend_orderentry` WHERE id=$id");
    $fetchod = mysqli_fetch_object($tcdqry);
     $tndrnum =  mysqli_real_escape_string($con, $_POST['tndrnum']);
        $otndrname=mysqli_real_escape_string($con, $_POST['tndrname']);
    $onsubdtoe=mysqli_real_escape_string($con, $_POST['onsubdt']);
    $offsubdtoe=mysqli_real_escape_string($con, $_POST['offsubdt']);

    $wrkordr = mysqli_real_escape_string($con, $_POST['wrkordr']);
    $loadt = mysqli_real_escape_string($con, $_POST['loadt']);
    $acptdeadline = mysqli_real_escape_string($con, $_POST['acptdeadline']);
    $acptltrno = mysqli_real_escape_string($con, $_POST['acptltrno']);
    $agrmntddln =  mysqli_real_escape_string($con, $_POST['agrmntddln']);
    $agrmntno =  mysqli_real_escape_string($con, $_POST['agrmntno']);
    $loaval =  mysqli_real_escape_string($con, $_POST['loaval']);
    $loaqnty =  mysqli_real_escape_string($con, $_POST['loaqnty']);
    $cmpltnenddt =  mysqli_real_escape_string($con, $_POST['cmpltnenddt']);
    $bomapwo =  mysqli_real_escape_string($con, $_POST['bomapwo']);
    $cpbg = mysqli_real_escape_string($con, $_POST['cpbg']);
    $valdt = mysqli_real_escape_string($con, $_POST['valdt']);
    $cpbgval = mysqli_real_escape_string($con, $_POST['cpbgval']);
    $pbg = mysqli_real_escape_string($con, $_POST['pbg']);
    $validitydt =  mysqli_real_escape_string($con, $_POST['validitydt']);
    $pbgval =  mysqli_real_escape_string($con, $_POST['pbgval']);
    $emdrtrn =  mysqli_real_escape_string($con, $_POST['emdrtrn']);
    $rtrndt =  mysqli_real_escape_string($con, $_POST['rtrndt']);
    $emdval =  mysqli_real_escape_string($con, $_POST['emdval']);
    $tstrpt = mysqli_real_escape_string($con, $_POST['tstrpt']);
    $matinspctn = mysqli_real_escape_string($con, $_POST['matinspctn']);
    $inspctndt =  mysqli_real_escape_string($con, $_POST['inspctndt']);
    $mininsqnty =  mysqli_real_escape_string($con, $_POST['mininsqnty']);
    $cmpltncert =  mysqli_real_escape_string($con, $_POST['cmpltncert']);
    $issuedt =  mysqli_real_escape_string($con, $_POST['issuedt']);
    $preparedby =  mysqli_real_escape_string($con, $_POST['preparedby']);
    $prepareddt =  mysqli_real_escape_string($con, $_POST['prepareddt']);
    $checkedby =  mysqli_real_escape_string($con, $_POST['checkedby']);
    $wohoto =  mysqli_real_escape_string($con, $_POST['wohoto']);
    $wohodt =  mysqli_real_escape_string($con, $_POST['wohodt']);
    $cchoto =  mysqli_real_escape_string($con, $_POST['cchoto']);
    $cchodt =  mysqli_real_escape_string($con, $_POST['cchodt']);

    if($_POST['oldloa']!='' && $_FILES['upldloa']['name']== FALSE) {
      $upldloa = $_POST['oldloa']; // old value
    }
    
    else {
      $ful = pathinfo($_FILES['upldloa']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $ulext = pathinfo($_FILES['upldloa']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $upldloa = $ful.'-'.time().'.'.$ulext;
      move_uploaded_file($_FILES["upldloa"]["tmp_name"], 'uploads/orderentry/main/'.$upldloa);
    }


    if($_POST['oldacltr']!='' && $_FILES['upldacptltr']['name']== FALSE) {
      $upldacptltr = $_POST['oldacltr']; // old value
    }
    
    else {
      $fua = pathinfo($_FILES['upldacptltr']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $uaext = pathinfo($_FILES['upldacptltr']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $upldacptltr = $fua.'-'.time().'.'.$uaext;
      move_uploaded_file($_FILES["upldacptltr"]["tmp_name"], 'uploads/orderentry/main/'.$upldacptltr);
    }


    if($_POST['oldagrmnt']!='' && $_FILES['upldagrmnt']['name']== FALSE) {
      $upldagrmnt = $_POST['oldagrmnt']; // old value
    }
    
    else {
      $fupag = pathinfo($_FILES['upldagrmnt']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $upagext = pathinfo($_FILES['upldagrmnt']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $upldagrmnt = $fupag.'-'.time().'.'.$upagext;
      move_uploaded_file($_FILES["upldagrmnt"]["tmp_name"], 'uploads/orderentry/main/'.$upldagrmnt);
    }


    if($_POST['oldpbg']!='' && $_FILES['pbgupld']['name']== FALSE) {
      $pbgupld = $_POST['oldpbg']; // old value
    }
    
    else {
      $fup = pathinfo($_FILES['pbgupld']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $puext = pathinfo($_FILES['pbgupld']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $pbgupld = $fup.'-'.time().'.'.$puext;
      move_uploaded_file($_FILES["pbgupld"]["tmp_name"], 'uploads/orderentry/main/'.$pbgupld);
    }


    if($_POST['oldcpbg']!='' && $_FILES['cpbgupld']['name']== FALSE) {
      $cpbgupld = $_POST['oldcpbg']; // old value
    }
    
    else {
      $fuc = pathinfo($_FILES['cpbgupld']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $cuext = pathinfo($_FILES['cpbgupld']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $cpbgupld = $fuc.'-'.time().'.'.$cuext;
      move_uploaded_file($_FILES["cpbgupld"]["tmp_name"], 'uploads/orderentry/main/'.$cpbgupld);
    }


    if($_POST['oldremd']!='' && $_FILES['rtnemdupld']['name']== FALSE) {
      $rtnemdupld = $_POST['oldremd']; // old value
    }
    
    else {
      $fure = pathinfo($_FILES['rtnemdupld']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $reuext = pathinfo($_FILES['rtnemdupld']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $rtnemdupld = $fure.'-'.time().'.'.$reuext;
      move_uploaded_file($_FILES["rtnemdupld"]["tmp_name"], 'uploads/orderentry/main/'.$rtnemdupld);
    }


    if($_POST['oldtstrpt']!='' && $_FILES['upldtstrpt']['name']== FALSE) {
      $upldtstrpt = $_POST['oldtstrpt']; // old value
    }
    
    else {
      $futr = pathinfo($_FILES['upldtstrpt']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $truext = pathinfo($_FILES['upldtstrpt']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $upldtstrpt = $futr.'-'.time().'.'.$truext;
      move_uploaded_file($_FILES["upldtstrpt"]["tmp_name"], 'uploads/orderentry/main/'.$upldtstrpt);
    }


    if($_POST['oldcert']!='' && $_FILES['upldcert']['name']== FALSE) {
      $upldcert = $_POST['oldcert']; // old value
    }
    
    else {
      $fupcr = pathinfo($_FILES['upldcert']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $crupext = pathinfo($_FILES['upldcert']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $upldcert = $fupcr.'-'.time().'.'.$crupext;
      move_uploaded_file($_FILES["upldcert"]["tmp_name"], 'uploads/orderentry/main/'.$upldcert);
    }


    $updqry = "UPDATE `tend_orderentry` SET `tndrnum`='$tndrnum',`otndrname`='$otndrname',`onsubdtoe`='$onsubdtoe',`offsubdtoe`='$offsubdtoe',`wrkordr`='$wrkordr',`loadt`='$loadt',`upldloa`='$upldloa',`acptdeadline`='$acptdeadline',`acptltrno`='$acptltrno',`upldacptltr`='$upldacptltr',`agrmntddln`='$agrmntddln',`agrmntno`='$agrmntno',`upldagrmnt`='$upldagrmnt',`loaval`='$loaval',`loaqnty`='$loaqnty',`cmpltnenddt`='$cmpltnenddt',`bomapwo`='$bomapwo',`cpbg`='$cpbg',`valdt`='$valdt',`cpbgval`='$cpbgval',`pbg`='$pbg',`validitydt`='$validitydt',`pbgval`='$pbgval',`emdrtrn`='$emdrtrn',`rtrndt`='$rtrndt',`emdval`='$emdval',`pbgupld`='$pbgupld',`cpbgupld`='$cpbgupld',`rtnemdupld`='$rtnemdupld',`upldtstrpt`='$upldtstrpt',`tstrpt`='$tstrpt',`matinspctn`='$matinspctn',`inspctndt`='$inspctndt',`mininsqnty`='$mininsqnty',`cmpltncert`='$cmpltncert',`issuedt`='$issuedt',`upldcert`='$upldcert',`preparedby`='$preparedby',`prepareddt`='$prepareddt',`checkedby`='$checkedby',`wohoto`='$wohoto',`wohodt`='$wohodt',`cchoto`='$cchoto',`cchodt`='$cchodt' WHERE `id`=".$id;

    $updsql = mysqli_query($con, $updqry);

    if ($updsql) {

      // Update of Technical Specifications Append

        $dltspecs = mysqli_query($con , "DELETE FROM `tend_orderentry_techspecs` WHERE `unq_code`='$fetchod->unique_code'");
         if(isset($_POST['techspecs'][0])!="") {
  
        $cntspecs = count($_POST['techspecs']);

        for($i = 0; $i < $cntspecs;  $i++) {

       
            $unqcd = $fetchod->unique_code;
            $techspecs = mysqli_real_escape_string($con, $_POST['techspecs'][$i]);
        
            $inspt = mysqli_query($con, "INSERT INTO `tend_orderentry_techspecs` (`unq_code`, `techspecs`, `status`) VALUES ('$unqcd','$techspecs', '1')");
          }  
        }
      // End of Update of Technical Specifications Append


      // Update of Manufacturer / Supplier Append
        $dltsplrs = mysqli_query($con , "DELETE FROM `tend_orderentry_suppliers` WHERE `unq_code`='$fetchod->unique_code'");
  
      if(isset($_POST['supplier'][0])!="")
        {
          $cntsplrs = count($_POST['supplier']);
        for($i = 0; $i < $cntsplrs;  $i++) {
  
            $unqcode = $fetchod->unique_code;
            $supplier = mysqli_real_escape_string($con, $_POST['supplier'][$i]);
        
            $inspt = mysqli_query($con, "INSERT INTO `tend_orderentry_suppliers` (`unq_code`, `supplier`, `status`) VALUES ('$unqcode','$supplier', '1')");
          }  
        }
      // End of Update of Manufacturer / Supplier Append


      // Update of Other Terms & Conditions Append
        $dltterms = mysqli_query($con , "DELETE FROM `tend_orderentry_tnc` WHERE `unq_code`='$fetchod->unique_code'");

if(isset($_POST['othrterms'][0])!='' && empty($_FILES['othrterms']['name']))
 {

        $cntterms = count($_POST['othrterms']);

        for($i = 0; $i < $cntterms;  $i++) {   
            $uncode = $fetchod->unique_code;
            $othrterms = mysqli_real_escape_string($con, $_POST['othrterms'][$i]);
        
            $inspt = mysqli_query($con, "INSERT INTO `tend_orderentry_tnc` (`unq_code`, `othrterms`, `status`) VALUES ('$uncode','$othrterms', '1')");
          }  
        }
      // End of Update of Other Terms & Conditions Append


      // Update of New Items Changed Append
        $delitems = mysqli_query($con , "DELETE FROM `tend_orderentry_items_changed` WHERE `unq_code`='$fetchod->unique_code'");

  if(isset($_POST['itemschngd'][0])!='')
 {
        $cntitems = count($_POST['itemschngd']);

        for($i = 0; $i < $cntitems;  $i++) {

            $uncode = $fetchod->unique_code;
            $itemschngd = mysqli_real_escape_string($con, $_POST['itemschngd'][$i]);
        
            $inspt = mysqli_query($con, "INSERT INTO `tend_orderentry_items_changed` (`unq_code`, `itemschngd`, `status`) VALUES ('$uncode','$itemschngd', '1')");
          }  
        }
      // End of Update of New Items Changed Append


      // Update of New Supplier Append
        $delnwsplr = mysqli_query($con , "DELETE FROM `tend_orderentry_newsupplier` WHERE `unq_code`='$fetchod->unique_code'");
  
     if(isset($_POST['nwsupplier'][0])!='')
  {
        $nwsplrs = count($_POST['nwsupplier']);

        for($i = 0; $i < $nwsplrs;  $i++) {  
            $uncd = $fetchod->unique_code;
            $nwsupplier = mysqli_real_escape_string($con, $_POST['nwsupplier'][$i]);
        
            $inspt = mysqli_query($con, "INSERT INTO `tend_orderentry_newsupplier` (`unq_code`, `nwsupplier`, `status`) VALUES ('$uncd','$nwsupplier', '1')");
          }  
        }
      // End of Update of New Supplier Append


      // Update of Letters And Communication Append

        $dltltrs = mysqli_query($con , "DELETE FROM `tend_orderentry_letters` WHERE `unq_code`='$fetchod->unique_code'"); 

  
          if(isset($_POST['ltrcomm'][0])!='' && empty($_FILES['ltrcomm']['name']))
        {
          $counter = count($_POST['ltrcomm']);

          for ($i=0; $i < $counter; $i++) {
            $uc = $fetchod->unique_code;
            $ltrcomm = mysqli_real_escape_string($con, $_POST['ltrcomm'][$i]);
            $commdt = mysqli_real_escape_string($con, $_POST['commdt'][$i]);

            if ($_FILES['upldltr']['name'][$i] != "") {
              $flnm = pathinfo($_FILES['upldltr']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['upldltr']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
              $ltrs = $flnm.'-'.date("dmY").$i.'.'.$ext;
              $mvqtfl = move_uploaded_file($_FILES["upldltr"]["tmp_name"][$i], 'uploads/orderentry/letters/'.$ltrs);
            }

            else if ($_POST['oldletter'][$i] != "" && $_FILES['upldltr']['name'][$i] == "") {
              $ltrs = mysqli_real_escape_string($con, $_POST['oldletter'][$i]);
            }

            else {
              $ltrs = "";
            }

            $insrtn = mysqli_query($con, "INSERT INTO `tend_orderentry_letters` (`unq_code`, `ltrcomm`, `commdt`, `upldltr`, `status`) VALUES ('$uc', '$ltrcomm', '$commdt', '$ltrs', '1')");
          }
        }
      // End of Update of Letters And Communication Append
    
      $msg = "Order Entry details updated successfully";
    }
    else {
      $msg = "Problem occurs during updation of Order Entry details";
    }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id`
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `tend_orderentry` WHERE `status`='1'  AND `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Order Entry : Suryam Group"; } else { echo "Add Order Entry : Suryam Group";} ?></title>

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
        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

        <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->
        <script>
        $(document).ready(function() { 
          startclock ();
        })
        </script>




<!-- Append of Technical Specification -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addTechSpecs"); //Fields wrapper
    var add_button      = $("#AddTS"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="row" id="append"><div class="col-lg-10"><div class="form-group"><input type="text" name="techspecs[]" id="techspecs" class="form-control" placeholder="Technical Specification" autocomplete="off"></div> </div><button class="btn btn-danger" id="remove_ts" style="margin-left: 15px;">X</button></div>');
      }
    });

    $(wrapper).on("click","#remove_ts", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append').remove(); x--;
    });
  });
</script>
<!-- End of Append of Technical Specification -->

<!-- Append of Manufacturer / Supplier -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addSupplier"); //Fields wrapper
    var add_button      = $("#AddS"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="row" id="append2"><div class="col-lg-10"><div class="form-group"><input type="text" name="supplier[]" id="supplier" class="form-control" placeholder="Mention Manufacturer or Supplier Name" autocomplete="off"></div> </div><button class="btn btn-danger" id="remove_sup" style="margin-left: 15px;">X</button></div>');
      }
    });

    $(wrapper).on("click","#remove_sup", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append2').remove(); x--;
    });
  });
</script>
<!-- End of Append of Manufacturer / Supplier -->


<!-- Append of Other Terms & Conditions -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addTnC"); //Fields wrapper
    var add_button      = $("#AddTC"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="row" id="append3"><div class="col-lg-10"><div class="form-group"><input type="text" name="othrterms[]" id="othrterms" class="form-control" placeholder="Mention Other Terms & Conditions" autocomplete="off"></div> </div><button class="btn btn-danger" id="remove_tc" style="margin-left: 15px;">X</button></div>');
      }
    });

    $(wrapper).on("click","#remove_tc", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append3').remove(); x--;
    });
  });
</script>
<!-- End of Append of Other Terms & Conditions -->


<!-- Append of New Items Changed -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addItemsChngd"); //Fields wrapper
    var add_button      = $("#AddIC"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="row" id="append4"><div class="col-lg-10"><div class="form-group"><input type="text" name="itemschngd[]" id="itemschngd" class="form-control" placeholder="New Changed Item" autocomplete="off"></div> </div><button class="btn btn-danger" id="remove_ic" style="margin-left: 15px;">X</button></div>');
      }
    });

    $(wrapper).on("click","#remove_ic", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append4').remove(); x--;
    });
  });
</script>
<!-- End of Append of New Items Changed -->


<!-- Append of New Supplier -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addNewSupply"); //Fields wrapper
    var add_button      = $("#AddNS"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="row" id="append5"><div class="col-lg-10"><div class="form-group"><input type="text" name="nwsupplier[]" id="nwsupplier" class="form-control" placeholder="New Supplier Name" autocomplete="off"></div></div><button class="btn btn-danger" id="remove_ns" style="margin-left: 15px;">X</button></div>');
      }
    });

    $(wrapper).on("click","#remove_ns", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append5').remove(); x--;
    });
  });
</script>
<!-- End of Append of New Supplier -->


<!-- Append of Letter Details -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addLtrComm"); //Fields wrapper
    var add_button      = $("#AddLC"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 20; // for datepicker

    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="row" id="append6"><div class="col-lg-4"><div class="form-group"><label for="ltrcomm">Letters And Communication</label><input type="text" name="ltrcomm[]" id="ltrcomm" class="form-control" placeholder="Mention About Letter & Communication" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="commdt">Date of Communication</label><div class="input-group date" id="datetimepicker'+y+'"><input type="text" name="commdt[]" id="commdt" class="form-control" placeholder="yyyy-mm-dd" autocomplete="off"><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span> </div></div></div><div class="col-lg-3"><div class="form-group"><label for="commdt">Upload Letter</label><input type="file" class="form-control" name="upldltr[]" id="upldltr"></div></div><button class="btn btn-danger" id="remove_ld" style="margin-left: 15px; margin-top: 20px;">X</button></div>');
      }

      $('#datetimepicker'+y).datetimepicker({ format:'YYYY-MM-DD', });
      y++;

    });

    $(wrapper).on("click","#remove_ld", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append6').remove(); x--;
    });
  });
</script>
<!-- End of Append of Letter Details -->


<!-- Script for DateTimepickers -->
<script>
  $(function () {
    $('#datetimepicker1,#datetimepicker2,#datetimepicker3,#datetimepicker4,#datetimepicker5,#datetimepicker6,#datetimepicker7,#datetimepicker8,#datetimepicker9,#datetimepicker10,#datetimepicker11').datetimepicker({
      format:'YYYY-MM-DD',
    });
  });
</script>
<!-- End of Script for DateTimepickers -->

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
                  <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['id'])) { echo "Update Order Entry Details"; } else { echo "Add Order Entry Details" ;} ?></h3>
                </div>
                <!-- /.col-lg-12 -->
				      </div>
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
		            <span style="float:right;">
                  <a href="mngorderentry.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
        				</span>
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
             <?php
                // if (isset($_GET['id'])) {
                //   $tndrdtls = mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_searching` y WHERE x.`id`=".$_GET['id']." AND x.`tndrnum`=y.`tndrnum`");
                //   $fthdtls = mysqli_fetch_object($tndrdtls);
                // }  
              ?>
            <div class="row">
              <div class="col-lg-6 col-lg-offset-3">
                <div class="form-group">
                  <label for="tndrnum">Select Tender Number</label>
                     <input type="text" name="tndrnum" id="tndrnum" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->tndrnum;} ?>" placeholder="Tender Number">
                </div>
              </div>
            </div>
            <!-- START OF TENDER DETAILS -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Tender Details:</b></h5></legend>
             
              <div class="col-lg-12">
                <div class="row">
                  <div class="col-lg-12 col-md-12">
                    <div class="form-group">
                      <label for="tndrname">Tender Name</label>
                      <textarea class="form-control" name="tndrname" id="tndrname" rows="3" placeholder="Name of The Tender" style="resize: none;" ><?php if (isset($_GET['id'])) {echo $row->otndrname;} ?></textarea>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-6 col-md-6">
                    <div class="form-group">
                      <label for="onsubdt">Submission Last Date (Online)</label>
                       <div class='input-group date' id='datetimepicker1'>
                    <input type="text" name="onsubdt" id="onsubdt" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off" value="<?php if(isset($_GET['id'])) {echo $row->onsubdtoe;} ?>">
                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div> 
                    </div>
                  </div>
                  <div class="col-lg-6 col-md-6">
                    <div class="form-group">
                      <label for="offsubdt">Submission Last Date (Offline)</label>
                      <div class='input-group date' id='datetimepicker2'>
                    <input type="text" name="offsubdt" id="offsubdt" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off" value="<?php if(isset($_GET['id'])) {echo $row->offsubdtoe;} ?>">
                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div>
                    </div>
                  </div>
                </div>
              </div>
            </fieldset>
            <!-- END OF TENDER DETAILS -->

            <!-- START OF ORDER ENTRY DETAILS -->
    				<fieldset style="margin-left: 10px; margin-bottom: 20px;">
              <legend><h5><b style="color: #752c2c;">Order Entry Details:</b></h5></legend>
              <div class="col-lg-12">
                <div class="row">
                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                      <label for="wrkordr">Work Order / LOA No.</label>
                      <input type="text" name="wrkordr" id="wrkordr" class="form-control" placeholder="Mention The Work Order / LOA No." autocomplete="off" value="<?php if(isset($_GET['id'])) {echo $row->wrkordr;} ?>">
                    </div>
                  </div>
                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                      <label for="loadt">Work Order / LOA  Date</label>
                      <div class='input-group date' id='datetimepicker1'>
                        <input type="text" name="loadt" id="loadt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->loadt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                      </div> 
                    </div>
                  </div>
                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                      <label for="upldloa">Upload Work Order / LOA</label>
                    <?php if (isset($_GET['id'])){ ?>
                      <input type="text" class="form-control" name="oldloa" id="oldloa" value="<?php echo $row->upldloa; ?>" readonly>
                    <?php } ?>
                      <input type="file" name="upldloa" id="upldloa" class="form-control">
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                        <label for="acptdeadline">Acceptance Deadline</label>
                        <div class='input-group date' id='datetimepicker2'>
                          <input type="text" name="acptdeadline" id="acptdeadline" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->acptdeadline;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                          <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                          </span>
                        </div> 
                    </div>
                  </div>
                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                      <label for="acptltrno">Acceptance Letter No</label>
                      <input type="text" name="acptltrno" id="acptltrno" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->acptltrno;} ?>" placeholder="Letter Number" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                      <label for="upldacptltr">Acceptance Letter Upload</label>
                    <?php if (isset($_GET['id'])){ ?>
                      <input type="text" class="form-control" name="oldacltr" id="oldacltr" value="<?php echo $row->upldacptltr; ?>" readonly>
                    <?php } ?>
                      <input type="file" name="upldacptltr" id="upldacptltr" class="form-control">
                    </div>
                  </div>
                </div>
                
                <div class="row">
                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                        <label for="agrmntddln">Agreement Deadline</label>
                        <div class='input-group date' id='datetimepicker3'>
                          <input type="text" name="agrmntddln" id="agrmntddln" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->agrmntddln;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                          <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                          </span>
                        </div> 
                    </div>
                  </div>
                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                      <label for="agrmntno">Agreement No</label>
                      <input type="text" name="agrmntno" id="agrmntno" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->agrmntno;} ?>" placeholder="Agreement Number" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                      <label for="upldagrmnt">Upload Agreement</label>
                    <?php if (isset($_GET['id'])){ ?>
                      <input type="text" class="form-control" name="oldagrmnt" id="oldagrmnt" value="<?php echo $row->upldagrmnt; ?>" readonly>
                    <?php } ?>
                      <input type="file" name="upldagrmnt" id="upldagrmnt" class="form-control">
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="loaval">WO / LOA Value</label>
                      <div class='input-group'>
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="loaval" id="loaval" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->loaval;} ?>" autocomplete="off" placeholder="9999.99">
                      </div> 
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="loaqnty">WO / LOA Quantity</label>
                      <div class='input-group'>
                        <input type="text" name="loaqnty" id="loaqnty" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->loaqnty;} ?>" autocomplete="off" placeholder="Total No. of LOA">
                        <span class="input-group-addon"><strong>No.s</strong></span>
                      </div> 
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="cmpltnenddt">Completion End Date</label>
                      <div class='input-group date' id='datetimepicker4'>
                        <input type="text" name="cmpltnenddt" id="cmpltnenddt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->cmpltnenddt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="bomapwo">BOM As Per WO / LOA</label>
                      <select name="bomapwo" id="bomapwo" class="form-control">
                      <?php
                        if (isset($_GET['id'])){
                          echo "<option value='".$row->bomapwo."'>".$row->bomapwo."</option>";
                        }
                      ?>
                        <option value="">--- Select ---</option>
                        <option value="Same">Same</option>
                        <option value="Revised">Revised</option>
                      </select>
                    </div>
                  </div>

                  <div class="col-lg-6 col-md-12" style="border: 3px double #1f5d4b; border-radius: 10px;">
                    <div class="addTechSpecs" style="margin-top: 10px; margin-bottom: 10px;">
                      <div class="row">
                        <div class="col-lg-10">
                          <div class="form-group">
                            <label for="techspecs">Technical Specification</label>
                          <?php if(!isset($_GET['id'])) { ?>
                            <input type="text" name="techspecs[]" id="techspecs" class="form-control" autocomplete="off" placeholder="Technical Specification">
                          <?php } ?>
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label>Add</label>
                            <div id="AddTS">
                              <button class="btn btn-primary" id="AddTS"><strong>+</strong></button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Division for EDIT -->       
                      <?php 
                      if (isset($_GET['id'])) {
                        $techsqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_orderentry` x, `tend_orderentry_techspecs` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                        
                        $count_techs = mysqli_num_rows($techsqry);
                        
                        if($count_techs > 0) {
                          $x = 1;
                          while($gttechs = mysqli_fetch_object($techsqry)) {
                      ?>
                      <div id="append" class="row">
                        <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                        <div class="col-lg-10 ">
                          <div class="form-group">
                            <input type="text" class="form-control" name="techspecs[]" id="techspecs" value="<?php echo $gttechs->techspecs; ?>">
                          </div>
                        </div>
                        <button class="btn btn-danger" id="remove_ts" style="margin-left: 15px;"><strong>X</strong></button>
                      </div>
                      <!-- // -->
                    <?php $x++; } } } ?>
                    </div>
                  </div>

                  <div class="col-lg-6 col-md-12" style="border: 3px double #1f5d4b; border-radius: 10px;">
                    <div class="addSupplier" style="margin-top: 10px; margin-bottom: 10px;">
                      <div class="row">
                        <div class="col-lg-10">
                          <div class="form-group">
                            <label for="supplier">Manufacturer / Supplier</label>
                          <?php if(!isset($_GET['id'])) { ?>
                            <input type="text" name="supplier[]" id="supplier" class="form-control" autocomplete="off" placeholder="Mention Manufacturer or Supplier Name">
                          <?php } ?>
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label>Add</label>
                            <div id="AddS">
                              <button class="btn btn-primary" id="AddS"><strong>+</strong></button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Division for EDIT -->       
                      <?php 
                        if (isset($_GET['id'])) {
                          $splrqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_orderentry` x, `tend_orderentry_suppliers` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                          
                          $count_splr = mysqli_num_rows($splrqry);
                          
                          if($count_splr > 0) {
                            $x = 1;
                            while($gtsplr = mysqli_fetch_object($splrqry)) {
                      ?>
                      <div id="append2" class="row">
                        <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                        <div class="col-lg-10 ">
                          <div class="form-group">
                            <input type="text" class="form-control" name="supplier[]" id="supplier" value="<?php echo $gtsplr->supplier; ?>">
                          </div>
                        </div>
                        <button class="btn btn-danger" id="remove_sup" style="margin-left: 15px;"><strong>X</strong></button>
                      </div>
                      <!-- // -->
                    <?php $x++; } } } ?>
                    </div>
                  </div>
                </div>

                <div class="row" style="margin-top: 20px;">
                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                      <label for="cpbg">CPBG</label>
                      <select name="cpbg" id="cpbg" class="form-control">
                        <?php
                          if (isset($_GET['id'])){
                            echo "<option value='".$row->cpbg."'>".$row->cpbg."</option>";
                          }
                        ?>
                        <option value="">--- Select ---</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                      <label for="valdt">Validity Date</label>
                      <div class='input-group date' id='datetimepicker5'>
                        <input type="text" name="valdt" id="valdt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->valdt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                      <label for="cpbgval">CPBG Value</label>
                      <div class='input-group'>
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="cpbgval" id="cpbgval" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->cpbgval;} ?>" autocomplete="off" placeholder="9999.99">
                      </div> 
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                      <label for="pbg">(CMC) PBG</label>
                      <select name="pbg" id="pbg" class="form-control">
                        <?php
                          if (isset($_GET['id'])){
                            echo "<option value='".$row->pbg."'>".$row->pbg."</option>";
                          }
                        ?>
                        <option value="">--- Select ---</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                      <label for="validitydt">Validity Date</label>
                      <div class='input-group date' id='datetimepicker5'>
                        <input type="text" name="validitydt" id="validitydt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->validitydt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                      <label for="pbgval">PBG Value</label>
                      <div class='input-group'>
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="pbgval" id="pbgval" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->pbgval;} ?>" autocomplete="off" placeholder="9999.99">
                      </div> 
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                      <label for="emdrtrn">EMD Return</label>
                      <select name="emdrtrn" id="emdrtrn" class="form-control">
                        <?php
                          if (isset($_GET['id'])){
                            echo "<option value='".$row->emdrtrn."'>".$row->emdrtrn."</option>";
                          }
                        ?>
                        <option value="">--- Select ---</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                      <label for="rtrndt">Return Date</label>
                      <div class='input-group date' id='datetimepicker6'>
                        <input type="text" name="rtrndt" id="rtrndt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->rtrndt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 col-md-6">
                    <div class="form-group">
                      <label for="emdval">EMD Value</label>
                      <div class='input-group'>
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="emdval" id="emdval" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->emdval;} ?>" autocomplete="off" placeholder="9999.99">
                      </div> 
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="pbgupld">PBG Upload</label>
                    <?php if (isset($_GET['id'])){ ?>
                      <input type="text" class="form-control" name="oldpbg" id="oldpbg" value="<?php echo $row->pbgupld; ?>" readonly>
                    <?php } ?>
                      <input type="file" name="pbgupld" id="pbgupld" class="form-control">
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="cpbgupld">CPBG Upload</label>
                    <?php if (isset($_GET['id'])){ ?>
                      <input type="text" class="form-control" name="oldcpbg" id="oldcpbg" value="<?php echo $row->cpbgupld; ?>" readonly>
                    <?php } ?>
                      <input type="file" name="cpbgupld" id="cpbgupld" class="form-control">
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="rtnemdupld">Returned EMD Upload</label>
                    <?php if (isset($_GET['id'])){ ?>
                      <input type="text" class="form-control" name="oldremd" id="oldremd" value="<?php echo $row->rtnemdupld; ?>" readonly>
                    <?php } ?>
                      <input type="file" name="rtnemdupld" id="rtnemdupld" class="form-control">
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="upldtstrpt">New Test Report Upload</label>
                    <?php if (isset($_GET['id'])){ ?>
                      <input type="text" class="form-control" name="oldtstrpt" id="oldtstrpt" value="<?php echo $row->upldtstrpt; ?>" readonly>
                    <?php } ?>
                      <input type="file" name="upldtstrpt" id="upldtstrpt" class="form-control">
                    </div>
                  </div>
                  <div class="col-lg-6 col-md-6">
                    <div class="form-group">
                      <label for="tstrpt">Test Report Any Changes Required</label>
                      <textarea class="form-control" name="tstrpt" id="tstrpt" rows="3" placeholder="Mention The Changes In Test Report" autocomplete="off" style="resize: none;"><?php if(isset($_GET['id'])) {echo $row->tstrpt;} ?></textarea>
                    </div>
                  </div>

                  <div class="col-lg-6 col-md-12" style="border: 3px double #1f5d4b; border-radius: 10px;">
                    <div class="addTnC" style="margin-top: 10px; margin-bottom: 10px;">
                      <div class="row">
                        <div class="col-lg-10">
                          <div class="form-group">
                            <label for="othrterms">Other Terms & Conditions</label>
                          <?php if(!isset($_GET['id'])) { ?>
                            <input type="text" name="othrterms[]" id="othrterms" class="form-control" autocomplete="off" placeholder="Mention Other Terms & Conditions">
                          <?php } ?>
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label>Add</label>
                            <div id="AddTC">
                              <button class="btn btn-primary" id="AddTC"><strong>+</strong></button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Division for EDIT -->       
                      <?php 
                        if (isset($_GET['id'])) {
                          $tncsqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_orderentry` x, `tend_orderentry_tnc` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                          
                          $count_tncs = mysqli_num_rows($tncsqry);
                          
                          if($count_tncs > 0) {
                            $x = 1;
                            while($gttnc = mysqli_fetch_object($tncsqry)) {
                      ?>
                      <div id="append3" class="row">
                        <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                        <div class="col-lg-10 ">
                          <div class="form-group">
                            <input type="text" class="form-control" name="othrterms[]" id="othrterms" value="<?php echo $gttnc->othrterms; ?>">
                          </div>
                        </div>
                        <button class="btn btn-danger" id="remove_tc" style="margin-left: 15px;"><strong>X</strong></button>
                      </div>
                      <!-- // -->
                    <?php $x++; } } } ?>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-6 col-md-12" style="border: 3px double #1f5d4b; border-radius: 10px;">
                    <div class="addItemsChngd" style="margin-top: 10px; margin-bottom: 10px;">
                      <div class="row">
                        <div class="col-lg-10">
                          <div class="form-group">
                            <label for="itemschngd">New Items Changed</label>
                          <?php if(!isset($_GET['id'])) { ?>
                            <input type="text" name="itemschngd[]" id="itemschngd" class="form-control" autocomplete="off" placeholder="New Changed Item">
                          <?php } ?>
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label>Add</label>
                            <div id="AddIC">
                              <button class="btn btn-primary" id="AddIC"><strong>+</strong></button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Division for EDIT -->       
                      <?php 
                        if (isset($_GET['id'])) {
                          $itmchngqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_orderentry` x, `tend_orderentry_items_changed` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                          
                          $count_itmchng = mysqli_num_rows($itmchngqry);
                          
                          if($count_itmchng > 0) {
                            $x = 1;
                            while($gtitmchng = mysqli_fetch_object($itmchngqry)) {
                      ?>
                      <div id="append4" class="row">
                        <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                        <div class="col-lg-10 ">
                          <div class="form-group">
                            <input type="text" class="form-control" name="itemschngd[]" id="itemschngd" value="<?php echo $gtitmchng->itemschngd; ?>">
                          </div>
                        </div>
                        <button class="btn btn-danger" id="remove_ic" style="margin-left: 15px;"><strong>X</strong></button>
                      </div>
                      <!-- // -->
                    <?php $x++; } } } ?>
                    </div>
                  </div>

                  <div class="col-lg-6 col-md-12" style="border: 3px double #1f5d4b; border-radius: 10px;">
                    <div class="addNewSupply" style="margin-top: 10px; margin-bottom: 10px;">
                      <div class="row">
                        <div class="col-lg-10">
                          <div class="form-group">
                            <label for="nwsupplier">New Supplier</label>
                          <?php if(!isset($_GET['id'])) { ?>
                            <input type="text" name="nwsupplier[]" id="nwsupplier" class="form-control" autocomplete="off" placeholder="New Supplier Name">
                          <?php } ?>
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label>Add</label>
                            <div id="AddNS">
                              <button class="btn btn-primary" id="AddNS"><strong>+</strong></button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Division for EDIT -->       
                      <?php 
                        if (isset($_GET['id'])) {
                          $nwsplrqry = mysqli_query($con, "SELECT x.*,y.* FROM `tend_orderentry` x, `tend_orderentry_newsupplier` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                          
                          $count_nwsplr = mysqli_num_rows($nwsplrqry);
                          
                          if($count_nwsplr > 0) {
                            $x = 1;
                            while($gtnwsplr = mysqli_fetch_object($nwsplrqry)) {
                      ?>
                      <div id="append5" class="row">
                        <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                        <div class="col-lg-10 ">
                          <div class="form-group">
                            <input type="text" class="form-control" name="nwsupplier[]" id="nwsupplier" value="<?php echo $gtnwsplr->nwsupplier; ?>">
                          </div>
                        </div>
                        <button class="btn btn-danger" id="remove_ns" style="margin-left: 15px;"><strong>X</strong></button>
                      </div>
                      <!-- // -->
                    <?php $x++; } } } ?>
                    </div>
                  </div>
                </div>


                <div class="row" style="margin-top: 10px;">
                  <div class="col-lg-12 col-md-12" style="border: 3px double #1f5d4b; border-radius: 10px;">
                    <div class="addLtrComm" style="margin-top: 10px; margin-bottom: 10px;">
                      <div class="row">
                      <?php if (!isset($_GET['id'])) { ?>
                        <div class="col-lg-4">
                          <div class="form-group">
                            <label for="ltrcomm">Letters And Communication</label>
                            <input type="text" name="ltrcomm[]" id="ltrcomm" class="form-control" autocomplete="off" placeholder="Mention About Letter & Communication">
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="commdt">Date of Communication</label>
                            <div class='input-group date' id='datetimepicker8'>
                              <input type="text" name="commdt[]" id="commdt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->commdt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                              <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar"></span>
                              </span>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="upldltr">Upload Letter</label>
                            <input type="file" class="form-control" name="upldltr[]" id="upldltr">
                          </div>
                        </div>
                      <?php } ?>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label>Add</label>
                            <div id="AddLC">
                              <button class="btn btn-primary" id="AddLC"><strong>+</strong></button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Division for EDIT -->       
                      <?php 
                        if (isset($_GET['id'])) {
                          $ltrsqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_orderentry` x, `tend_orderentry_letters` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                          
                          $count_ltrs = mysqli_num_rows($ltrsqry);
                          
                          if($count_ltrs > 0) {
                            $x = 1;
                            while($gtltrs = mysqli_fetch_object($ltrsqry)) {
                      ?>
                      <div id="append6" class="row">
                        <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                        <div class="col-lg-4">
                          <div class="form-group">
                            <label for="ltrcomm">Letters And Communication</label>
                            <input type="text" class="form-control" name="ltrcomm[]" id="ltrcomm" value="<?php if(isset($_GET['id'])) {echo $gtltrs->ltrcomm;} ?>">
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="commdt">Date of Communication</label>
                            <div class='input-group date' id='datetimepicker8'>
                              <input type="text" name="commdt[]" id="commdt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $gtltrs->commdt;} ?>">
                              <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar"></span>
                              </span>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="upldltr">Letter Attachment</label>
                            <input type="text" class="form-control" name="oldletter[]" id="oldletter" value="<?php if (isset($_GET['id'])) {echo $gtltrs->upldltr;} ?>" readonly>
                          </div>
                        </div>
                        <button class="btn btn-danger" id="remove_ld" style="margin-left: 15px; margin-top: 20px;"><strong>X</strong></button>
                      </div>
                      <!-- // -->
                    <?php $x++; } } } ?>
                    </div>
                  </div>
                </div>

                <div class="row" style="margin-top: 20px;">
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="matinspctn">Material Inspection</label>
                      <input type="text" class="form-control" name="matinspctn" id="matinspctn" value="<?php if(isset($_GET['id'])) {echo $row->matinspctn;} ?>" placeholder="Mention Details About Material Inspection" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="inspctndt">Inspection Date</label>
                      <div class='input-group date' id='datetimepicker9'>
                        <input type="text" name="inspctndt" id="inspctndt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->inspctndt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="mininsqnty">Minimum Inspection Quantity</label>
                      <input type="text" class="form-control" name="mininsqnty" id="mininsqnty" value="<?php if(isset($_GET['id'])) {echo $row->mininsqnty;} ?>" placeholder="No. of Minimum Inspection Quantity" autocomplete="off">
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="cmpltncert">Completion Certificate</label>
                      <input type="text" class="form-control" name="cmpltncert" id="cmpltncert" value="<?php if(isset($_GET['id'])) {echo $row->cmpltncert;} ?>" placeholder="Completion Certificate" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="issuedt">Issue Date</label>
                      <div class='input-group date' id='datetimepicker10'>
                        <input type="text" name="issuedt" id="issuedt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->issuedt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="upldcert">Upload Certificate</label>
                    <?php if (isset($_GET['id'])) { ?>
                      <input type="text" class="form-control" name="oldcert" id="oldcert" value="<?php echo $row->upldcert; ?>" readonly>
                    <?php } ?>
                      <input type="file" class="form-control" name="upldcert" id="upldcert">
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="preparedby">Prepared By</label>
                      <select class="form-control" name="preparedby" id="preparedby">
                        <?php
                          if (isset($_GET['id'])) {
                            $pbid = $row->preparedby;
                            $pbempqry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$pbid'");
                            $fthpbemp = mysqli_fetch_object($pbempqry);
                            echo "<option value='".$fthpbemp->id."'>".$fthpbemp->fullname."</option>";
                          }
                        ?>
                        <option value="">--- Select ---</option>
                        <?php
                          $emply = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                          while ($fchemp = mysqli_fetch_object($emply)) {
                            echo "<option value='$fchemp->id'>$fchemp->fullname</option>";
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="prepareddt">Prepared Date</label>
                      <div class='input-group date' id='datetimepicker10'>
                        <input type="text" name="prepareddt" id="prepareddt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->prepareddt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="checkedby">Checked By</label>
                      <select class="form-control" name="checkedby" id="checkedby">
                        <?php
                          if (isset($_GET['id'])) {
                            $cbid = $row->checkedby;
                            $cbempqry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$cbid'");
                            $fthcbemp = mysqli_fetch_object($cbempqry);
                            echo "<option value='".$fthcbemp->id."'>".$fthcbemp->fullname."</option>";
                          }
                        ?>
                        <option value="">--- Select ---</option>
                        <?php
                          $emps = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                          while ($ftchemp = mysqli_fetch_object($emps)) {
                            echo "<option value='$ftchemp->id'>$ftchemp->fullname</option>";
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="wohoto">WO Hard Copy Hand Over To</label>
                      <select class="form-control" name="wohoto" id="wohoto">
                        <?php
                          if (isset($_GET['id'])) {
                            $hoid = $row->wohoto;
                            $hoempqry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$hoid'");
                            $fthhoemp = mysqli_fetch_object($hoempqry);
                            echo "<option value='".$fthhoemp->id."'>".$fthhoemp->fullname."</option>";
                          }
                        ?>
                        <option value="">--- Select ---</option>
                        <?php
                          $empls = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                          while ($fempl = mysqli_fetch_object($empls)) {
                            echo "<option value='$fempl->id'>$fempl->fullname</option>";
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="wohodt">WO Hand Over Date</label>
                      <div class='input-group date' id='datetimepicker11'>
                        <input type="text" name="wohodt" id="wohodt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->wohodt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="cchoto">Completion Certificate Hand Over To</label>
                      <select class="form-control" name="cchoto" id="cchoto">
                        <?php
                          if (isset($_GET['id'])) {
                            $cchoid = $row->cchoto;
                            $cchoempqry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$cchoid'");
                            $fthcchoemp = mysqli_fetch_object($cchoempqry);
                            echo "<option value='".$fthcchoemp->id."'>".$fthcchoemp->fullname."</option>";
                          }
                        ?>
                        <option value="">--- Select ---</option>
                        <?php
                          $emps = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                          while ($ftchemp = mysqli_fetch_object($emps)) {
                            echo "<option value='$ftchemp->id'>$ftchemp->fullname</option>";
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="cchodt">CC Hand Over Date</label>
                      <div class='input-group date' id='datetimepicker11'>
                        <input type="text" name="cchodt" id="cchodt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->wohodt;} ?>" placeholder="yyyy-mm-dd" autocomplete="off">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
    				</fieldset>
            <!-- END OF ORDER ENTRY DETAILS -->

            <div class="col-lg-12">
    				  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upusrsbmt"; } else { echo "usrsbmt";} ?>" id="usrsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD";} ?>" class="btn btn-success mr-2" style="float:right;">
    				</div>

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
