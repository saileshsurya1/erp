<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  $history="-1"; // Variable set for History back to just 1 recent page.
  
  $tcdqry = mysqli_query($con, "SELECT * FROM `tend_searching` WHERE `status`='1' ORDER BY `id` DESC");
  $tcrows = mysqli_num_rows($tcdqry);
  $pad_length = 4;
  $pad_char = 0;

  if ($tcrows > 0) {
    $rows = mysqli_fetch_object($tcdqry);
    
    $tcdnum = $rows->tndrcode;
    $tcdno = $tcdnum+1;
 
    $str = str_pad($tcdno, $pad_length, $pad_char, STR_PAD_LEFT);
  }
  else {
    $tcdno = 1;
    $str = str_pad($tcdno, $pad_length, $pad_char, STR_PAD_LEFT);
  }

  if(isset($_POST['usrsbmt']) || isset($_POST['usrdrft'])) // Add query
  {
  $tndrname =  mysqli_real_escape_string($con, $_POST['tndrname']);
  $tndrcode = $str;
  $tndrnum =  mysqli_real_escape_string($con, $_POST['tndrnum']);
  $tndrid = mysqli_escape_string($con, $_POST['tndrid']);//CHANGES
	$state = mysqli_real_escape_string($con, $_POST['state']);

  if($_POST['pubdt'] != "") { //For Bid Publish Date
  $pubdt = date("Y-m-d", strtotime($_POST['pubdt']));
   }
   else{
    $pubdt="";
   }

	$tndrsubmode = mysqli_real_escape_string($con, $_POST['tndrsubmode']);

	if($tndrsubmode == 'Online'){ //Changes the submission mode 
    $onsubdt = date("Y-m-d H:i:s", strtotime($_POST['onsubdt']));
	$offsubdt = '';
	} else if($tndrsubmode == 'Offline'){
  $offsubdt = date("Y-m-d H:i:s", strtotime($_POST['offsubdt']));
	$onsubdt= '';
	} else if($tndrsubmode == 'Online & Offline'){
	$onsubdt = date("Y-m-d H:i:s", strtotime($_POST['onsubdt']));
	 $offsubdt = date("Y-m-d H:i:s", strtotime($_POST['offsubdt']));
	}
	else {
	$onsubdt = '';
	 $offsubdt = '';	
	}

  if($_POST['bidmeetdt'] != "") { //For Pre-Bid Meeting Date & Time
	$bidmeetdt = date("Y-m-d H:i:s", strtotime($_POST['bidmeetdt']));
	}
	else {
		$bidmeetdt=""; // For Blank
	}

 if($_POST['tchbidodt'] != "") { //For Bid Opening Date
  $tchbidodt = date("Y-m-d", strtotime($_POST['tchbidodt']));
   } else{
    $tchbidodt="";
   }

	  $searchby = $_SESSION['ERP_SESS_ID'];
    $searchdt = date("Y-m-d", strtotime($_POST['searchdt']));
	  $srcweb =  mysqli_real_escape_string($con, $_POST['srcweb']);
    $eprcrweb =  mysqli_real_escape_string($con, $_POST['eprcrweb']);
    $departweb =  mysqli_real_escape_string($con, $_POST['departweb']);
	  $cntry =  mysqli_real_escape_string($con, $_POST['cntry']);
    $dprtmnt =  mysqli_real_escape_string($con, $_POST['dprtmnt']);
    $address = mysqli_real_escape_string($con, $_POST['address']);
    $conprsn = mysqli_real_escape_string($con, $_POST['conprsn']);
    $contact = mysqli_real_escape_string($con, $_POST['contact']);
    $conemail = mysqli_real_escape_string($con, $_POST['conemail']);
	  $prjtyp = mysqli_real_escape_string($con, $_POST['prjtyp']);
    $segment = mysqli_real_escape_string($con, $_POST['segment']);
    $tndrtype = mysqli_real_escape_string($con, $_POST['tndrtype']);
	  $slcttd = mysqli_real_escape_string($con, $_POST['slcttd']);
    $estquan = mysqli_real_escape_string($con, $_POST['estquan']);
    $inrecost = mysqli_real_escape_string($con, $_POST['inrecost']);
	  $secdpst = mysqli_real_escape_string($con, $_POST['secdpst']);
	  $emdshp = mysqli_real_escape_string($con, $_POST['emdshp']);
    $techelig = mysqli_real_escape_string($con, $_POST['techelig']);
    $finelig = mysqli_real_escape_string($con, $_POST['finelig']); 
	  $genelig = mysqli_real_escape_string($con, $_POST['genelig']);
	  $qfyst = mysqli_real_escape_string($con, $_POST['qfyst']);
 
    $created_by = $_SESSION['ERP_SESS_ID'];
    $unique_code = "T".rand(100,999)."END".rand(100,999)."ER";
    if(isset($_POST['usrdrft'])){ // For draft status
      $status = 6;
    } else{ // for other status
      $status = 1;
    }

    $created_on = date('Y-m-d H:i:s');
    
    // Main Table Insertion
    $insquery = "INSERT INTO `tend_searching` (`unique_code`, `tndrname`, `tndrcode`, `tndrnum`, `tndrid`, `state`, `pubdt`, `onsubdt`, `offsubdt`, `bidmeetdt`, `tchbidodt`, `tndrsubmode`, `searchby`, `searchdt`, `srcweb`, `eprcrweb`, `departweb`, `cntry`, `dprtmnt`, `address`, `conprsn`, `contact`, `conemail`, `prjtyp`, `segment`, `tndrtype`, `slcttd`, `estquan`, `inrecost`, `secdpst`, `emdshp`, `techelig`, `finelig`, `genelig`, `qfyst`,`is_bid_done`,`approval_stage`,`final_approval`, `created_on`, `created_by`, `status`) VALUES ('$unique_code', '$tndrname', '$tndrcode', '$tndrnum', '$tndrid', '$state', '$pubdt', '$onsubdt', '$offsubdt', '$bidmeetdt', '$tchbidodt', '$tndrsubmode', '$searchby', '$searchdt', '$srcweb', '$eprcrweb', '$departweb', '$cntry', '$dprtmnt', '$address', '$conprsn', '$contact', '$conemail', '$prjtyp','$segment','$tndrtype', '$slcttd', '$estquan', '$inrecost', '$secdpst', '$emdshp', '$techelig', '$finelig', '$genelig', '$qfyst', '0','$status','0', '$created_on', '$created_by', '1')";
	
   
    $sql = mysqli_query($con, $insquery);
  
    $last_id = mysqli_insert_id($con); // Last insert id for approval

    if ($sql) {

     

      // Upload Tender Documents
        if ($_FILES['updcrgndm']['name'][0]!='') {
        $cn_td = count($_FILES['updtendocs']['name']);

        for($g = 0; $g < $cn_td; $g++) {

          $fnm = pathinfo($_FILES['updtendocs']['name'][$g], PATHINFO_FILENAME); // Returns Filename without extention
          $exn = pathinfo($_FILES['updtendocs']['name'][$g], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $fnm.'-'.date("dmY").$g.'.'.$exn;
          $intd = move_uploaded_file($_FILES["updtendocs"]["tmp_name"][$g], 'uploads/searching/tenderdocs/'.$docs);

          $instd = mysqli_query($con, "INSERT INTO `tend_searching_tendocs` (`unique_code`, `updtendocs`, `status`) VALUES ('$unique_code', '$docs', '1')");
        }
      }
      // End of Upload Tender Documents

      // Upload Corrigendums
	 // if(file_exists($_FILES['updcrgndm']['name'][0])){
        if ($_FILES['updcrgndm']['name'][0]!='') {
    // do this, upload file

         $cn_cr = count($_FILES['updcrgndm']['name']);

        for($h = 0; $h < $cn_cr; $h++) {

          $filenm = pathinfo($_FILES['updcrgndm']['name'][$h], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['updcrgndm']['name'][$h], PATHINFO_EXTENSION); // Returns extention without Filename
          $crs = $filenm.'-'.date("dmY").$h.'.'.$extn;
          $incr = move_uploaded_file($_FILES["updcrgndm"]["tmp_name"][$h], 'uploads/searching/corrigendums/'.$crs);

          $inscr = mysqli_query($con, "INSERT INTO `tend_searching_upldcrgndm` (`unique_code`, `updcrgndm`, `status`) VALUES ('$unique_code', '$crs', '1')");        
        }
    } 
	//  }
      // End of Upload Corrigendums
    

      // Approval Insertion
      $apprvqr = mysqli_query($con,"SELECT * FROM `tend_approval_matrix` WHERE `aprv_form`='Searching' AND `status`='1'");
      $getemp = mysqli_fetch_object($apprvqr);
      $firstemp = $getemp->frstgemp;
      $empid = $firstemp;

        $ins = mysqli_query($con, "INSERT INTO `tend_final_approval` (`tndrnum`, `fmtype`, `fmid`, `aprvlstg`, `empid`, `rjct_rsn`, `status`) VALUES ('$tndrnum','Searching', '$last_id', '1', '$empid', '', '0')");
      

      // End of Approval Insertion
    
if(isset($_POST['usrdrft'])){

    $msg = "<p style='color:#1578a5;'><strong>Searching Data Has Been Drafted Successfully</strong></p>";
     } else{
      $msg = "<p style='color:#1578a5;'><strong>Searching Data Has Been Added Successfully</strong></p>";
    }
   }
      
    else {
      $msg = "<p style='color:#c40e0e;'><strong>Searching data can't be added or Similar data already exist</strong></p>";
    }
  }
  
?>

<?php

  if (isset($_POST['upusrsbmt']) || isset($_POST['upreapply']) || isset($_POST['upusrdrft'])) // Update Query
  {
    $id=$_GET['id'];
   
	$state = mysqli_real_escape_string($con, $_POST['state']);

  if($_POST['pubdt'] != "") { //For Bid Publish Date
	$pubdt = date("Y-m-d", strtotime($_POST['pubdt']));
   }
   else{
    $pubdt="";
   }

	if($_POST['bidmeetdt'] != "") { //For Pre-Bid Meeting Date & Time
	$bidmeetdt = date("Y-m-d H:i:s", strtotime($_POST['bidmeetdt']));
	}
	else {
		$bidmeetdt="";
	}
  if($_POST['tchbidodt'] != "") { //For Bid Opening Date
	$tchbidodt = date("Y-m-d", strtotime($_POST['tchbidodt']));
   } else{
    $tchbidodt="";
   }

	$tndrsubmode = mysqli_real_escape_string($con, $_POST['tndrsubmode']);
	if($tndrsubmode == 'Online'){
    $onsubdt = date("Y-m-d H:i:s", strtotime($_POST['onsubdt']));
  	$offsubdt = '';
	} else if($tndrsubmode == 'Offline'){
    $offsubdt = date("Y-m-d H:i:s", strtotime($_POST['offsubdt']));
 	  $onsubdt= '';
	} else if($tndrsubmode == 'Online & Offline'){
	 $onsubdt = date("Y-m-d H:i:s", strtotime($_POST['onsubdt']));
	 $offsubdt = date("Y-m-d H:i:s", strtotime($_POST['offsubdt']));
	}
	else {
	 $onsubdt = '';
	 $offsubdt = '';	
	}
	
	$searchby = $_SESSION['ERP_SESS_ID'];
  $searchdt = date("Y-m-d", strtotime($_POST['searchdt']));
	$srcweb =  mysqli_real_escape_string($con, $_POST['srcweb']);
  $eprcrweb =  mysqli_real_escape_string($con, $_POST['eprcrweb']);
  $departweb =  mysqli_real_escape_string($con, $_POST['departweb']);
	$cntry =  mysqli_real_escape_string($con, $_POST['cntry']);
  $dprtmnt =  mysqli_real_escape_string($con, $_POST['dprtmnt']);
  $address = mysqli_real_escape_string($con, $_POST['address']);
  $conprsn = mysqli_real_escape_string($con, $_POST['conprsn']);
  $contact = mysqli_real_escape_string($con, $_POST['contact']);
  $conemail = mysqli_real_escape_string($con, $_POST['conemail']);
	$prjtyp = mysqli_real_escape_string($con, $_POST['prjtyp']);
  $segment = mysqli_real_escape_string($con, $_POST['segment']);
  $tndrtype = mysqli_real_escape_string($con, $_POST['tndrtype']);
	$slcttd = mysqli_real_escape_string($con, $_POST['slcttd']);
  $estquan = mysqli_real_escape_string($con, $_POST['estquan']);
  $inrecost = mysqli_real_escape_string($con, $_POST['inrecost']);
	$secdpst = mysqli_real_escape_string($con, $_POST['secdpst']);
	$emdshp = mysqli_real_escape_string($con, $_POST['emdshp']);
  $techelig = mysqli_real_escape_string($con, $_POST['techelig']);
  $finelig = mysqli_real_escape_string($con, $_POST['finelig']); 
	$genelig = mysqli_real_escape_string($con, $_POST['genelig']);
	$qfyst = mysqli_real_escape_string($con, $_POST['qfyst']);

   if(isset($_POST['upusrdrft'])){ //For Drafted status
      $status = 6;
    } else{ //for Other status
      $status = 1;
    }
   

    $updqry = "UPDATE `tend_searching` SET `state`='$state',`pubdt`='$pubdt',`onsubdt`='$onsubdt',`offsubdt`='$offsubdt',`bidmeetdt`='$bidmeetdt',`tchbidodt`='$tchbidodt',`tndrsubmode`='$tndrsubmode',`searchby`='$searchby',`searchdt`='$searchdt',`srcweb`='$srcweb',`eprcrweb`='$eprcrweb',`departweb`='$departweb',`cntry`='$cntry',`dprtmnt`='$dprtmnt',`address`='$address',`conprsn`='$conprsn',`contact`='$contact',`conemail`='$conemail',`prjtyp`='$prjtyp',`segment`='$segment',`tndrtype`='$tndrtype',`slcttd`='$slcttd',`estquan`='$estquan',`inrecost`='$inrecost',`secdpst`='$secdpst',`emdshp`='$emdshp',`techelig`='$techelig',`finelig`='$finelig',`genelig`='$genelig',`qfyst`='$qfyst',`approval_stage`='$status' WHERE `id`=".$id;
	

    $updsql = mysqli_query($con, $updqry);

    if ($updsql) {


      // Update of Upload Tender Docs

       // First Delete all the Tender-docs records from the database before any action
     $deltd = mysqli_query($con , "DELETE FROM `tend_searching_tendocs` WHERE `unique_code`='$_POST[unique_code]'"); 

        $uncd = $_POST['unique_code'];

        // When Previous Inserted data fetched but No New Files added
        if(isset($_POST['updtendocs_u'][0])!='' && empty($_FILES['updtendocs']['name']))
        {
           
          $tndr_docs = count($_POST['updtendocs_u']);
              
          for ($x=0; $x < $tndr_docs; $x++) 
          { // start loop

            $tdocs = $_POST['updtendocs_u'][$x];

            $tdocsins = mysqli_query($con, "INSERT INTO `tend_searching_tendocs` (`unique_code`, `updtendocs`, `status`) VALUES ('$uncd','$tdocs','1')");
          }

        }

        // When Previous Inserted data fetched and New Files also added
        else if(isset($_POST['updtendocs_u'][0])!='' && $_FILES['updtendocs']['name']== TRUE)
        {

          $tndr_docs = count($_POST['updtendocs_u']);

          for ($x=0; $x < $tndr_docs; $x++) 
          { // start loop

            $tdocs = $_POST['updtendocs_u'][$x];

            $tdocsins = mysqli_query($con, "INSERT INTO `tend_searching_tendocs` (`unique_code`, `updtendocs`, `status`) VALUES ('$uncd','$tdocs','1')");
          }

           if($_FILES['updtendocs']['name'][0]!=''){
          $tndr_files = count($_FILES['updtendocs']['name']);

          for ($x=0; $x < $tndr_files; $x++) 
            { // start loop
              
              $flnm = pathinfo($_FILES['updtendocs']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['updtendocs']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $tdocs = $flnm.date("dmY").$x.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["updtendocs"]["tmp_name"][$x], 'uploads/searching/tenderdocs/'.$tdocs);

              $tdocsins = mysqli_query($con, "INSERT INTO `tend_searching_tendocs` (`unique_code`, `updtendocs`, `status`) VALUES ('$uncd','$tdocs','1')");
            }
          }
       }
          // When fetched all Previous Inserted data deleted and only New Files added
  else if($_FILES['updtendocs']['name'][0]!=''){

            $tndr_files = count($_FILES['updtendocs']['name']);

            for ($x=0; $x < $tndr_files; $x++) 
            { // start loop

              $flnm = pathinfo($_FILES['updtendocs']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['updtendocs']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $tdocs = $flnm.date("dmY").$x.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["updtendocs"]["tmp_name"][$x], 'uploads/searching/tenderdocs/'.$tdocs);
           
              $tdocsins = mysqli_query($con, "INSERT INTO `tend_searching_tendocs` (`unique_code`, `updtendocs`, `status`) VALUES ('$uncd','$tdocs','1')");
            }
          }
      // End of Update of Upload Tender Docs


        // Update of Upload Corrigendum

    //First Delete all the records from the database before any action
      $delcr = mysqli_query($con , "DELETE FROM `tend_searching_upldcrgndm` WHERE `unique_code`='$_POST[unique_code]'");

     $uc = $_POST['unique_code'];


// When Previous Inserted data fetched but No New Files added
        if(isset($_POST['updcrgndm_u'][0])!='' && empty($_FILES['updcrgndm']['name']))
        {
           
          $cntt = count($_POST['updcrgndm_u']);
              
          for ($x=0; $x < $cntt; $x++) 
          { // start loop

            $crs = $_POST['updcrgndm_u'][$x];

            $crsins = mysqli_query($con, "INSERT INTO tend_searching_upldcrgndm (unique_code, updcrgndm, status) VALUES ('$uc','$crs','1')");
            
          }

        }

        // When Previous Inserted data fetched and New Files also added
        else if(isset($_POST['updcrgndm_u'][0])!='' && $_FILES['updcrgndm']['name']== TRUE)
        {

          $cntt = count($_POST['updcrgndm_u']);

          for ($x=0; $x < $cntt; $x++) 
          { // start loop

            $crs = $_POST['updcrgndm_u'][$x];

            $crsins =mysqli_query($con, "INSERT INTO tend_searching_upldcrgndm (unique_code, updcrgndm, status) VALUES ('$uc','$crs','1')");
            
          }

          if($_FILES['updcrgndm']['name'][0]!=''){
          $tndr_files = count($_FILES['updcrgndm']['name']);

          for ($x=0; $x < $tndr_files; $x++) 
            { // start loop
              
              $flnm = pathinfo($_FILES['updcrgndm']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['updcrgndm']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $crs = $flnm.date("dmY").$x.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["updcrgndm"]["tmp_name"][$x], 'uploads/searching/corrigendums/'.$crs);

              $crsins = mysqli_query($con, "INSERT INTO tend_searching_upldcrgndm (unique_code, updcrgndm, status) VALUES ('$uc','$crs','1')");
              }
            }
          }

          // When fetched all Previous Inserted data deleted and only New Files added
          else if($_FILES['updcrgndm']['name'][0]!=''){

            $tndr_files = count($_FILES['updcrgndm']['name']);

            for ($x=0; $x < $tndr_files; $x++) 
            { // start loop

              $flnm = pathinfo($_FILES['updcrgndm']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['updcrgndm']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $crs = $flnm.date("dmY").$x.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["updcrgndm"]["tmp_name"][$x], 'uploads/searching/corrigendums/'.$crs);
           
              $crsins = mysqli_query($con, "INSERT INTO tend_searching_upldcrgndm (unique_code, updcrgndm, status) VALUES ('$uc','$crs','1')");
            }
       }
      // End of Update of Upload Corrigendum
	  //for approval
	  if (isset($_POST['upreapply'])) {
        $updstg = mysqli_query($con, "UPDATE `tend_searching` SET `approval_stage`='1' WHERE `id`='$id'");
      }
    if(isset($_POST['upusrdrft'])) {
      $msg = "Searching Details Drafted Successfully.";
      } else{
      $msg = "Searching Details Updated Successfully.";
     }

    }
    else {
      $msg = "Problem occurs during updation of Searching details.";
    }
  } 

?>


<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `tend_searching` WHERE `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title>Add A Searching : Suryam Group</title>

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
    <!--//Clock-->

    
    <script>
    $(document).ready(function() { 
      startclock ();
    })
    </script>

 <script>
  // Form Validation
  $(document).ready(function(){
    
    $("#usrsbmt").click(function(){
      
    var tndrname = $("#tndrname").val();
    var tndrnum = $("#tndrnum").val();
	  var tndrid = $("#tndrid").val();
	  //var tndorg = $("#tndorg").val();
	  var state = $("#state").val();
	  var pubdt = $("#pubdt").val();
    var onsubdt = $("#onsubdt").val();
    var offsubdt = $("#offsubdt").val();
	  //var bidmeetdt = $("#bidmeetdt").val();
	  var tchbidodt = $("#tchbidodt").val();
	  var tndrsubmode = $("#tndrsubmode").val();
	  //var subdt = $("#subdt").val(); 
	  var searchby = $("#searchby").val();
    var searchdt = $("#searchdt").val();
    var srcweb = $("#srcweb").val();
    var eprcrweb = $("#eprcrweb").val();
	  var departweb = $("#departweb").val();
	  var cntry = $("#cntry").val();
    var dprtmnt = $("#dprtmnt").val();
	  var prjtyp = $("#prjtyp").val();
    var segment = $("#segment").val();
    var tndrtype = $("#tndrtype").val();
	  var typeoftd = $("#typeoftd").val();
    var estquan = $("#estquan").val();
	  var inrecost = $("#inrecost").val();
	  //var secdpst = $("#secdpst").val();
    var emdshp = $("#emdshp").val();
	  //var techelig = $("#techelig").val();
	  //var finelig = $("#finelig").val();
	  //var genelig = $("#genelig").val();
	  var updtendocs = $("#updtendocs").val();
	 // var updcrgndm = $("#updcrgndm").val();
	  var qfyst = $("#qfyst").val();
    var currency = $("#currency").val();
    var bideng = $("#bideng").val();

      // Checking for Blank Fields.
      var numbers = /^[0-9]+\.?[0-9]*$/;

      if(tndrname ==''){
        $('#tndrname').css("border","2px solid #ec1313");
        alert("Provide The Tender Name");
        $('#tndrname').focus();
        return false;
      }

      else if(tndrnum ==''){
        $('#tndrname').css("border","1px solid #D3D3D3");

        $('#tndrnum').css("border","2px solid #ec1313");
        alert("Provide Tender Number");
        $('#tndrnum').focus();
        return false;
      }
	  else if(tndrid ==''){
        $('#tndrname, #tndrnum').css("border","1px solid #D3D3D3");

        $('#tndrid').css("border","2px solid #ec1313");
        alert("Provide Tender ID");
        $('#tndrid').focus();
        return false;
      }
	  
	  
	   else if(state ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg').css("border","1px solid #D3D3D3");

        $('#state').css("border","2px solid #ec1313");
        alert("Provide State");
        $('#state').focus();
        return false;
      }
	  
	  else if(pubdt ==''){
        $('#tndrname, #tndrnum, #tndrid, #state').css("border","1px solid #D3D3D3");

        $('#pubdt').css("border","2px solid #ec1313");
        alert("Provide The Bid Publish Date");
        $('#pubdt').focus();
        return false;
      }
	  
	   // else if( departweb ==''){
    //    $('#tndrname,#tndrnum,#tndrid,#tndorg,#state').css("border","1px solid #D3D3D3");

    //    $('#departweb').css("border","2px solid #ec1313");
    //    alert("Provide State");
    //    $('#departweb').focus();
    //     return false;
    //  }
	  else if(tndrsubmode ==''){
        $('#tndrname, #tndrnum, #tndrid, #state, #pubdt').css("border","1px solid #D3D3D3");

        $('#tndrsubmode').css("border","2px solid #ec1313");
        alert("Select Tender Submission Mode");
        $('#tndrsubmode').focus();
        return false;
      }
	  else if(tndrsubmode == "Online" && onsubdt ==''){

        $('#tndrname, #tndrnum, #tndrid, #state, #pubdt,#tndrsubmode').css("border","1px solid #D3D3D3");

        $('#onsubdt').css("border","2px solid #ec1313");
        alert("Provide Last Date For Online Submission");
        $('#onsubdt').focus();
        return false;
      }
	  
	  
	  else if(tndrsubmode == "Offline" && offsubdt ==''){

      $('#tndrname, #tndrnum, #tndrid, #state, #pubdt,#tndrsubmode,#onsubdt').css("border","1px solid #D3D3D3");

        $('#offsubdt').css("border","2px solid #ec1313");
        alert("Provide Last Date For Offline Submission");
        $('#offsubdt').focus();
        return false;
      }
	  //else if(tndrsubmode == "Online & Offline" && onsubdt =='' && offsubdt ==''){

     // $('#tndrname, #tndrnum, #tndrid, #state, #pubdt,#tndrsubmode,#onsubdt').css("border","1px solid #D3D3D3");

        //$('#Online & Offline').css("border","2px solid #ec1313");
        //alert("Provide Last Date For Offline Submission");
        //$('#Online & Offline').focus();
        ///return false;
      //}
	 
	  
	  //else if( bidmeetdt ==''){
        // $('#tndrname, #tndrnum,#tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt').css("border","1px solid #D3D3D3");

         //$('#bidmeetdt').css("border","2px solid #ec1313");
         //alert("Provide Pre-Bid Meeting Date and Time");
       // $('#bidmeetdt').focus();
        //return false;
       //}
	   
	    else if(tchbidodt ==''){
         $('#tndrname, #tndrnum, #tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt').css("border","1px solid #D3D3D3");

         $('#tchbidodt').css("border","2px solid #ec1313");
         alert("Provide Technical Bid Opening Date");
        $('#tchbidodt').focus();
        return false;
       }
	   
	   else if(searchby ==''){
        $('#tndrname, #tndrnum, #tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt, #tchbidodt').css("border","1px solid #D3D3D3");

        $('#searchby').css("border","2px solid #ec1313");
        alert("Select The Search By");
        $('#searchby').focus();
        return false;
      }

      else if(searchdt ==''){
        $('#tndrname, #tndrnum, #tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt, #tchbidodt, #searchby').css("border","1px solid #D3D3D3");

        $('#searchdt').css("border","2px solid #ec1313");
        alert("Provide The Search Date");
        $('#searchdt').focus();
        return false;
      }
	  
	   else if(srcweb ==''){
        $('#tndrname, #tndrnum, #tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt, #tchbidodt, #searchby, #searchdt').css("border","1px solid #D3D3D3");

        $('#srcweb').css("border","2px solid #ec1313");
        alert("Provide The Source Website Address");
        $('#srcweb').focus();
        return false;
      }

      else if(eprcrweb ==''){
        $('#tndrname, #tndrnum, #tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt, #tchbidodt, #searchby, #searchdt, #srcweb').css("border","1px solid #D3D3D3");

        $('#eprcrweb').css("border","2px solid #ec1313");
        alert("Provide The E-Procurement Website Address");
        $('#eprcrweb').focus();
        return false;
      }

      else if(departweb ==''){
        $('#tndrname, #tndrnum, #tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt, #tchbidodt, #searchby, #searchdt, #srcweb, #eprcrweb').css("border","1px solid #D3D3D3");

        $('#departweb').css("border","2px solid #ec1313");
        alert("Provide The Department Website Address");
        $('#departweb').focus();
        return false;
      }
	  
	   else if(cntry ==''){
        $('#tndrname, #tndrnum, #tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt, #tchbidodt, #searchby, #searchdt, #srcweb, #eprcrweb, #departweb').css("border","1px solid #D3D3D3");

        $('#cntry').css("border","2px solid #ec1313");
        alert("Provide The Name of The Country");
        $('#cntry').focus();
        return false;
      }

      else if(dprtmnt ==''){
        $('#tndrname, #tndrnum, #tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt, #tchbidodt, #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry').css("border","1px solid #D3D3D3");

        $('#dprtmnt').css("border","2px solid #ec1313");
        alert("Provide The Department Name of The Tender");
        $('#dprtmnt').focus();
        return false;
      }
	  
	   else if(prjtyp ==''){
        $('#tndrname, #tndrnum, #tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt, #tchbidodt, #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt').css("border","1px solid #D3D3D3");

        $('#prjtyp').css("border","2px solid #ec1313");
        alert("Provide The Project Type");
        $('#prjtyp').focus();
        return false;
      }

      else if(segment ==''){
        $('#tndrname, #tndrnum, #tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt, #tchbidodt, #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp').css("border","1px solid #D3D3D3");

        $('#segment').css("border","2px solid #ec1313");
        alert("Select Segment Type");
        $('#segment').focus();
        return false;
      }

      else if(tndrtype ==''){
        $('#tndrname, #tndrnum, #tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt, #tchbidodt, #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment').css("border","1px solid #D3D3D3");

        $('#tndrtype').css("border","2px solid #ec1313");
        alert("Select Tender Type");
        $('#tndrtype').focus();
        return false;
      }

     else if(typeoftd ==''){
        $('#tndrname, #tndrnum, #tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt, #tchbidodt, #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype').css("border","1px solid #D3D3D3");

        $('#typeoftd').css("border","2px solid #ec1313");
        alert("Select The Type of Selected Tender");
        $('#typeoftd').focus();
        return false;
      }
	  
	  else if(estquan ==''){
        $('#tndrname, #tndrnum, #tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt, #tchbidodt, #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype, #typeoftd').css("border","1px solid #D3D3D3");

        $('#estquan').css("border","2px solid #ec1313");
        alert("Provide The Tender Quantity");
        $('#estquan').focus();
        return false;
      }
	    //else if( estquan =='' || isNaN(estquan)){
       // $('#tndrname, #tndrnum, #tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt, #tchbidodt, #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype, #typeoftd').css("border","1px solid #D3D3D3");

       // $('#estquan').css("border","2px solid #ec1313");
        //alert("Provide The Estimated Quantity In Numbers");
        ///$('#estquan').focus();
       // return false;
      //}
	  
	   else if(inrecost ==''){
        $('#tndrname, #tndrnum, #tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt, #tchbidodt, #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype, #typeoftd, #estquan').css("border","1px solid #D3D3D3");

        $('#inrecost').css("border","2px solid #ec1313");
        alert("Provide The Tender Value In INR");
        $('#inrecost').focus();
        return false;
      }

      else if (!inrecost.match(numbers)) {
        $('#inrecost').css("border","2px solid #ec1313");
        alert("Provide Tender Value In INR In Number Or Decimal Format");
        $('#inrecost').focus();
        return false;
      }
	  // else if(secdpst ==''){
   //      $('#tndrname, #tndrnum, #tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt, #tchbidodt, #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype, #typeoftd, #estquan, #inrecost').css("border","1px solid #D3D3D3");

   //      $('#secdpst').css("border","2px solid #ec1313");
   //      alert("Provide The EMD/Security Deposit In INR");
   //      $('#secdpst').focus();
   //      return false;
   //    }

   //    else if (!secdpst.match(numbers)) {
   //      $('#secdpst').css("border","2px solid #ec1313");
   //      alert("Provide EMD/Security Deposit In Number Or Decimal Format");
   //      $('#secdpst').focus();
   //      return false;
   //    }
	  
	   else if(emdshp ==''){
        $('#tndrname, #tndrnum, #tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt, #tchbidodt, #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype, #typeoftd, #estquan, #inrecost, #secdpst, #emdshp').css("border","1px solid #D3D3D3");

        $('#emdshp').css("border","2px solid #ec1313");
        alert("Provide The Shape of EMD");
        $('#emdshp').focus();
        return false;
      }
	  
	  
	  
	  
	   else if(updtendocs ==''){
     
        $('#tndrname, #tndrnum, #tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt, #tchbidodt, #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype, #typeoftd, #estquan, #inrecost, #secdpst, #emdshp').css("border","1px solid #D3D3D3");

        $('#updtendocs').css("border","2px solid #ec1313");
        alert("Pick Tender Documents To Upload");
        $('#updtendocs').focus();
        return false;
    
      }
	  
	 /* else if( updcrgndm ==''){
     
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype, #typeoftd, #estquan, #inrecost, #secdpst, #emdshp, #techelig, #finelig, #genelig, #updtendocs').css("border","1px solid #D3D3D3");

        $('#updcrgndm').css("border","2px solid #ec1313");
        alert("Pick Tender Corrigendum Documents To Upload");
        $('#updcrgndm').focus();
        return false;
    
      }*/
	  
	   else if(qfyst ==''){
     
        $('#tndrname, #tndrnum, #tndrid, #state, #pubdt, #tndrsubmode, #onsubdt, #offsubdt, #tchbidodt, #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype, #typeoftd, #estquan, #inrecost, #secdpst, #emdshp, #updtendocs').css("border","1px solid #D3D3D3");

        $('#qfyst').css("border","2px solid #ec1313");
        alert("Select Qualifying Status");
        $('#qfyst').focus();
        return false;
    
      }
	  

      else {
        return true;
      }

    });
  });

</script>
<!-- For Drafted validation -->
<script type="text/javascript">
   $(document).ready(function(){
   $("#usrdrft").click(function(){

    var tndrname = $("#tndrname").val();
    var tndrnum = $("#tndrnum").val();
    var tndrid = $("#tndrid").val();
    var tndrsubmode = $("#tndrsubmode").val();
    var onsubdt = $("#onsubdt").val();
    var offsubdt = $("#offsubdt").val();
    //var bidmeetdt = $("#bidmeetdt").val();
    var segment = $("#segment").val();
    var inrecost = $("#inrecost").val();
       // Checking for Blank Fields.
      var numbers = /^[0-9]+\.?[0-9]*$/;

     if(tndrname ==''){
        $('#tndrname').css("border","2px solid #ec1313");
        alert("Provide The Tender Name");
        $('#tndrname').focus();
        return false;
      }

      else if(tndrnum ==''){
        $('#tndrname').css("border","1px solid #D3D3D3");

        $('#tndrnum').css("border","2px solid #ec1313");
        alert("Provide Tender Number");
        $('#tndrnum').focus();
        return false;
      }
    else if(tndrid ==''){
        $('#tndrname, #tndrnum').css("border","1px solid #D3D3D3");

        $('#tndrid').css("border","2px solid #ec1313");
        alert("Provide Tender ID");
        $('#tndrid').focus();
        return false;
      }
        else if(tndrsubmode ==''){
        $('#tndrname, #tndrnum, #tndrid').css("border","1px solid #D3D3D3");

        $('#tndrsubmode').css("border","2px solid #ec1313");
        alert("Select Tender Submission Mode");
        $('#tndrsubmode').focus();
        return false;
      }
    else if(tndrsubmode == "Online" && onsubdt ==''){

        $('#tndrname, #tndrnum, #tndrid,#tndrsubmode').css("border","1px solid #D3D3D3");

        $('#onsubdt').css("border","2px solid #ec1313");
        alert("Provide Last Date For Online Submission");
        $('#onsubdt').focus();
        return false;
      }
    
    else if(tndrsubmode == "Offline" && offsubdt ==''){

      $('#tndrname, #tndrnum, #tndrid,#tndrsubmode,#onsubdt').css("border","1px solid #D3D3D3");

        $('#offsubdt').css("border","2px solid #ec1313");
        alert("Provide Last Date For Offline Submission");
        $('#offsubdt').focus();
        return false;
      }
      // else if( bidmeetdt ==''){
      //   $('#tndrname, #tndrnum,#tndrid, #tndrsubmode, #onsubdt, #offsubdt').css("border","1px solid #D3D3D3");

      //    $('#bidmeetdt').css("border","2px solid #ec1313");
      //    alert("Provide Pre-Bid Meeting Date and Time");
      //  $('#bidmeetdt').focus();
      //   return false;
      //  }
        else if(segment ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndrsubmode, #onsubdt, #offsubdt, #bidmeetdt').css("border","1px solid #D3D3D3");

        $('#segment').css("border","2px solid #ec1313");
        alert("Select Segment Type");
        $('#segment').focus();
        return false;
      }
      else if(inrecost ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndrsubmode, #onsubdt, #offsubdt, #segment, #bidmeetdt').css("border","1px solid #D3D3D3");

        $('#inrecost').css("border","2px solid #ec1313");
        alert("Provide The Tender value In INR");
        $('#inrecost').focus();
        return false;
      }

      else if (!inrecost.match(numbers)) {
        $('#inrecost').css("border","2px solid #ec1313");
        alert("Provide Tender Value In INR In Number Or Decimal Format");
        $('#inrecost').focus();
        return false;
      }
     else {
        return true;
      }
    
   });
 });
</script>
<!-- End of Drafted validation -->

<!-- Fetch of Department Details -->
<script>
  $(document).ready(function() {
    $("#dprtmnt").change(function() { 
      var depart = $(this).val();
      
      if(depart != "") {
        $.ajax({
          url:"department.php",
          data:{dprtmnt:depart},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            var str = resp;
            var dprtinfo = str.split("*");
            
            document.getElementById("address").value = dprtinfo[0];
            document.getElementById("conprsn").value = dprtinfo[1];
            document.getElementById("contact").value = dprtinfo[2];
            document.getElementById("conemail").value = dprtinfo[3];
            
            // alert(str);
          }
        });
      } 

    });
  });
</script>
<!-- End of Fetch of Department Details -->


<!-- Append of Upload Tender Docs -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $(".addTenDocs"); //Fields wrapper
    var add_button      = $(".Addtd"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append5"><div class="col-lg-8"><div class="form-group"><input type="file" name="updtendocs[]" id="updtendocs" class="form-control" required></div></div><button class="btn btn-danger remove_tend">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_tend", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append5').remove(); x--;
    });
  });
</script>
<!-- End of Append of Upload Tender Docs -->

<!-- Append of Upload Tender Docs -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 100; //Maximum input boxes allowed
    var wrapper         = $(".addCorr"); //Fields wrapper
    var add_button      = $(".Addcr"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append6"><div class="col-lg-8"><div class="form-group"><input type="file" name="updcrgndm[]" id="updcrgndm" class="form-control"></div></div><button class="btn btn-danger remove_corri">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_corri", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append6').remove(); x--;
    });
  });
</script>
<!-- End of Append of Upload Tender Docs -->


<!-- Script for DateTimepickers -->
<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2,#datetimepicker5,#datetimepicker8').datetimepicker({
      format:'YYYY-MM-DD LT',//
    });

    $('#datetimepicker3,#datetimepicker4,#datetimepicker6,#datetimepicker7').datetimepicker({
      format:'YYYY-MM-DD',
    });
  });
</script>
<!-- End of Script for DateTimepickers -->

<script>
  $(document).ready(function(){
    $('#testrpt').on('change', function() {
      if (this.value == 'Not Required'){
        $("#hideNameOf").hide();
      }
      else{
        $("#hideNameOf").show();
      }
    });
  });
</script>
<!--Script for submission mode  -->
<script type="text/javascript">
  function display() {
    y = $('#tndrsubmode').val();
    if(y == 'Online')
    {
      $('#onlnlst').show();
    
      $('#oflnlst').hide();
    } else if(y == 'Offline'){
	 $('#onlnlst').hide();
    
      $('#oflnlst').show();
	} else if(y == 'Online & Offline'){
		 $('#onlnlst').show();
    
      $('#oflnlst').show();
	}
	else{
	 $('#onlnlst').hide();
    
      $('#oflnlst').hide();	
		
	}
  }
</script>

<?php if (isset($_GET['id'])) { ?>
  <script type="text/javascript">
    $(document).ready(function(){
      display(); //view for update page
       $("#tndrsubmode").change(function(){
        display();
      });
    });
  </script>
<?php } else { ?>
<script>
  $(document).ready(function(){
    $('#onlnlst,#oflnlst').hide();
    $("#tndrsubmode").change(function(){
      display();
    });
  });
</script>
<?php } ?>



<script>
$(document).ready(function(){
	
	$("#tndrsubmode").change(function(){
		 var tns = $(this).val();

		 if(tns == 'Online & Offline'){

		 	$("#onsubdt").attr('required','required');
		 	$("#offsubdt").attr('required','required');
		 }
		
	})
})
</script>
<!--End Of script submission mode -->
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
            <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['id'])) { echo "Update Searching Details"; } else { echo "Add A Searching Details" ;} ?></h3>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
        <span style="float:right;">
          <a href="mngsearching.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
        </span>
        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
        <?php if(isset($statusMsg)) { echo "<i style=color:#33D15B;>".$statusMsg."</i>"; } ?>
        <?php if(isset($msgStatus)) { echo "<i style=color:#33D15B;>".$msgStatus."</i>"; } ?>
        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
         
		  <!-- Reject Section -->
        <?php
          if (isset($_GET['id']) && $row->approval_stage == 0) {
            $srchid = $_GET['id'];
            $fapqr = mysqli_query($con, "SELECT `rjct_rsn` FROM `tend_final_approval` WHERE `fmtype`='Searching' AND `fmid`='$srchid' ORDER BY `rjct_on` DESC limit 1");
            $fthrsn = mysqli_fetch_object($fapqr);
        ?>
          <fieldset style="margin-left: 10px;">
            <legend><h5><b style="color: #752c2c;">Reject Reason:</b></h5></legend>
            <div class="col-lg-12">
              <div class="col-lg-12">
                <div class="form-group">
                  <label for="rjctn">Reason of Tender Rejection</label>
                  <textarea class="form-control" name="rjctn" id="rjctn" rows="3" placeholder="Reject Reason" autocomplete="off" style="resize: none;border: 3px solid red;"><?php if(isset($_GET['id'])) { echo $fthrsn->rjct_rsn; } ?></textarea>
                </div>
              </div>
            </div>
          </fieldset>
        <?php } ?>
          <!-- End of Reject Section -->
          <!-- START OF TENDER DETAILS -->
          <fieldset style="margin-left: 10px;">
            <legend><h5><b style="color: #752c2c;">Tender Details:</b></h5></legend>
            <div class="col-lg-12">
              <div class="col-lg-12">
                <div class="form-group">
                  <label for="tndrname">Tender Name</label>
                  <textarea class="form-control" name="tndrname" id="tndrname" rows="3" placeholder="Name of The Tender" autocomplete="off" style="resize: none;"><?php if(isset($_GET['id'])) { echo $row->tndrname; } ?></textarea>
                </div>
              </div>
              
            </div>
            <div class="col-lg-12">
              <div class="col-lg-4 col-md-6">
                <div class="form-group">
                  <label for="tndrnum">Tender Number</label>
                  <input type="text" class="form-control" name="tndrnum" id="tndrnum" placeholder="Number of The Tender" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->tndrnum; } ?>">
                </div>
              </div>
              <div class="col-lg-4 col-md-6">
                <div class="form-group">
                  <label for="tndrid">Tender ID</label>
                  <input type="text" class="form-control" name="tndrid" id="tndrid" placeholder="Mention The Tender ID" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->tndrid; } ?>">
                </div>
              </div>
             
                <div class="col-lg-4 col-md-6">
                <div class="form-group">
                  <label for="state">State</label>
                  <select name="state" class="form-control" id="state">
                    <?php
                      if (isset($_GET['id'])) { // update purpose
                        if($row->state !=''){
                        $fthqry = mysqli_query($con, "SELECT x.*, y.sname FROM `tend_searching` x, `tend_state` y WHERE x.`state`= y.`id` AND x.`id`=".$_GET['id']);
                        $getqry = mysqli_fetch_object($fthqry);

                        echo '<option value="'. $getqry->state . '">' . $getqry->sname .'</option>';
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
            </div>
		  <div class="col-lg-12">
			<div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="pubdt">Bid Publish Date</label>
                  <div class='input-group date' id='datetimepicker4'>
                    <input type="text" name="pubdt" id="pubdt" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->pubdt; } ?>">
                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div>
                </div>
              </div>
			  
			  			  <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="tndrsubmode"> Submission Mode</label>
                  <select class="form-control" name="tndrsubmode" id="tndrsubmode">
                    <?php
                      if (isset($_GET['id'])) {
                        if($row->tndrsubmode !=''){
                        echo '<option value="'. $row->tndrsubmode . '">' . $row->tndrsubmode .'</option>';
                       }
                      }
                    ?>
                    <option value="">--- Select ---</option>
                    <option value="Online">Online</option>
                    <option value="Offline">Offline</option>
                    <option value="Online & Offline">Online & Offline</option>
                  </select>
                </div>
              </div>
			  
			  
              <div id ="onlnlst" class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="onsubdt">Submission Last Date (Online)</label>
                  <div class='input-group date' id='datetimepicker1'>
                    <input type="text" name="onsubdt" id="onsubdt" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->onsubdt; } ?>">
                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div> 
                </div>
              </div>
			  
			   <div id="oflnlst" class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="offsubdt">Submission Last Date (Offline)</label>
                  <div class='input-group date' id='datetimepicker2'>
                    <input type="text" name="offsubdt" id="offsubdt" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->offsubdt; } ?>">
                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div> 
                </div>
              </div>
       
             <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="bidmeetdt">Pre-Bid Meeting Date & Time</label>
                  <div class='input-group date' id='datetimepicker5'>
                    <input type="text" name="bidmeetdt" id="bidmeetdt" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->bidmeetdt; } ?>">
                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div> 
                </div>
              </div>
			  
			  <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="tchbidodt"> Bid Opening Date</label>
                  <div class='input-group date' id='datetimepicker6'>
                    <input type="text" name="tchbidodt" id="tchbidodt" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->tchbidodt; } ?>">
                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div> 
                </div>
              </div>
			  

			  
             </div>
          </fieldset>
          <!-- END OF TENDER DETAILS -->

          <!-- START OF SEARCH DETAILS -->
          <fieldset style="margin-left: 10px;">
            <legend><h5><b style="color: #752c2c;">Search Details:</b></h5></legend>
            <div class="col-lg-12">
                <div class="col-lg-3">
                <div class="form-group">
                  <label for="searchby">Search By</label>
                  <input type="text" class="form-control" name="searchby" id="searchby" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" readonly>
                </div>
              </div>
			  
			  <div class="col-lg-3">
                <div class="form-group">
                  <label for="searchdt">Search Date</label>
                  <div class='input-group date' id='datetimepicker3'>
                    <input type="text" name="searchdt" id="searchdt" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off" value="<?php echo date('Y-m-d'); ?>" readonly>
                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div> 
                </div>
              </div>
			  <?php // for current date
     $date = date('YYYY-MM-DD');
    ?>
			  <div class="col-lg-3">
                <div class="form-group">
                  <label for="srcweb">Source Website</label>
                  <input type="text" class="form-control" name="srcweb" id="srcweb" placeholder="https://www.sourcewebsite.com/" autocomplete="off" value="<?php if(isset($_GET['id'])) {echo $row->srcweb;} ?>">
                </div>
              </div>
			  <div class="col-lg-3">
                <div class="form-group">
                  <label for="eprcrweb">E-Procurement Website</label>
                  <input type="text" class="form-control" name="eprcrweb" id="eprcrweb" placeholder="https://www.eprocurementwebsite.com/" autocomplete="off" value="<?php if(isset($_GET['id'])) {echo $row->eprcrweb;} ?>">
                </div>
              </div>
            </div>
			
            <div class="col-lg-12">
			  <div class="col-lg-4">
                <div class="form-group">
                  <label for="departweb">Department Website</label>
                  <input type="text" class="form-control" name="departweb" id="departweb" placeholder="https://www.departmentwebsite.com/" autocomplete="off" value="<?php if(isset($_GET['id'])) {echo $row->departweb;} ?>">
                </div>
              </div>
			  <div class="col-lg-4 col-md-6">
                <div class="form-group">
                  <label for="cntry">Country</label>
                  <input type="text" class="form-control" name="cntry" id="cntry" placeholder="Name of The Country" autocomplete="off" value="<?php if(isset($_GET['id'])) {echo $row->cntry;} ?>">
                </div>
              </div>
			  
			  <div class="col-lg-4 col-md-6">
                <div class="form-group">
                  <label for="dprtmnt">Department</label>
                  <select class="form-control" name="dprtmnt" id="dprtmnt">
                    <?php
                      if (isset($_GET['id'])) {
                        if($row->dprtmnt != 0){
                        $getdprt = mysqli_query($con, "SELECT * FROM `tend_department` WHERE `status`='1' AND `id`=".$row->dprtmnt);
                        $fthdprt = mysqli_fetch_object($getdprt);
                        echo '<option value="'. $row->dprtmnt . '">' . $fthdprt->department .'</option>';
                       }
                      }
                    ?>
                    <option value="">--- Select ---</option>
                    <?php
                      $fdq = mysqli_query($con, "SELECT * FROM `tend_department` WHERE `status`='1' ORDER BY `department` ASC");
                      while($gdq = mysqli_fetch_object($fdq)) {
                        echo '<option value="'. $gdq->id . '">' . $gdq->department .'</option>';
                      }
                    ?>
                  </select>
                </div>
              </div>
            </div>
	
            <div class="col-lg-12">
              <div class="col-lg-6">
                <div class="form-group">
                  <label for="address">Address</label>
                  <textarea class="form-control" rows="2" name="address" id="address" style="resize: none;" readonly><?php if (isset($_GET['id'])) {echo $row->address;} ?></textarea>
                </div>
              </div>
			  <div class="col-lg-6 col-md-6">
                <div class="form-group">
                  <label for="conprsn">Contact Person</label>
                  <input type="text" class="form-control" name="conprsn" id="conprsn" value="<?php if (isset($_GET['id'])) {echo $row->conprsn;} ?>" readonly>
                </div>
              </div>
            </div>
			<div class="col-lg-12">
			  <div class="col-lg-6 col-md-6">
                <div class="form-group">
                  <label for="contact">Contact Details</label>
                  <input type="text" class="form-control" name="contact" id="contact" value="<?php if (isset($_GET['id'])) {echo $row->contact;} ?>" readonly>
                </div>
              </div>
              <div class="col-lg-6 col-md-6">
                <div class="form-group">
                  <label for="conemail">Email ID of The Person</label>
                  <input type="text" class="form-control" name="conemail" id="conemail" value="<?php if (isset($_GET['id'])) {echo $row->conemail;} ?>" readonly>
                </div>
              </div>
			 </div>
          </fieldset>
          <!-- END OF SEARCH DETAILS -->

          <fieldset style="margin-left: 10px;">
		  <legend><h5><b style="color: #752c2c;">Others:</b></h5></legend>
            <div class="col-lg-12">
              <div class="col-lg-3">
                <div class="form-group">
                  <label for="prjtyp">Project Type</label>
                  <select class="form-control" name="prjtyp" id="prjtyp">
                    <?php
                      if (isset($_GET['id'])) {
                          if ($row->prjtyp !='') {
                        echo '<option value="'. $row->prjtyp . '">' . $row->prjtyp .'</option>';
                       }
                      }
                    ?>
                    <option value="">--- Select ---</option>
                    <option value="Solar">Solar</option>
                    <option value="Electrical">Electrical</option>
                    <option value="Mechanical">Mechanical</option>
                    <option value="Civil">Civil</option>
                    <option value="NBI">NBI</option>
                  </select>
                </div>
              </div>
			  <div class="col-lg-3">
                <div class="form-group">
                  <label for="segment">Segment</label>
                  <select class="form-control" name="segment" id="segment">
                    <?php
                      if (isset($_GET['id'])) {
                        if ($row->segment !='') {
                        echo '<option value="'. $row->segment . '">' . $row->segment .'</option>';
                       }
                      }
                    ?>
                    <option value="">--- Select ---</option>
                    <option value="WTP">WTP</option>
                    <option value="STP">STP</option>
                    <option value="Meter">Meter</option>
                    <option value="WSS">WSS</option>
                    <option value="ETP">ETP</option>
                    <option value="Medical Equipment">Medical Equipment</option>
                    <option value="Others">Others</option>
                  </select>
                 
                </div>
              </div>
			  
			  <div class="col-lg-3">
                <div class="form-group">
                  <label for="tndrtype">Type of Tender</label>
                  <select name="tndrtype" id="tndrtype" class="form-control">
                    <?php
                      if (isset($_GET['id'])) {
                          if($row->tndrtype !=''){
                        echo '<option value="'. $row->tndrtype . '">' . $row->tndrtype .'</option>';
                       }
                      }
                    ?>
                    <option value="">--- Select ---</option>
                    <option value="Limited">Limited</option>
                    <option value="Open">Open</option>
                  </select>
                </div>
              </div>
			   <div class="col-lg-3">
                <div class="form-group">
                  <label for="slcttd">Actual Tender Type</label>
                  <select name="slcttd" id="slcttd" class="form-control">
                    <?php
                      if (isset($_GET['id'])) {
                        if($row->slcttd !=''){
                        echo '<option value="'. $row->slcttd . '">' . $row->slcttd .'</option>';
                       }
                      }
                    ?>
                    <option value="">--- Select ---</option>
                    <option value="CAPEX">CAPEX</option>
                    <option value="EMPALMENT">EMPALMENT</option>
					          <option value="RATE CONTRACT">RATE CONTRACT</option>
				           	<option value="RESCO">RESCO</option>
					          <option value="Others">Others</option>
                  </select>
                </div>
              </div>
			  
            </div>
			
			<legend><h5><b style="color: #752c2c;">Finance:</b></h5></legend>
		 <div class="col-lg-12">
			  <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="estquan">Tender Quantity</label>
                  <input type="text" name="estquan" id="estquan" class="form-control" placeholder="Tender Quantity" value="<?php if(isset($_GET['id'])) { echo $row->estquan; } ?>" autocomplete="off">
                </div>
              </div>
			  
			   <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="inrecost">Tender value (INR)</label>
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" name="inrecost" id="inrecost" class="form-control" placeholder="9699.99" value="<?php if(isset($_GET['id'])) { echo $row->inrecost; } ?>" autocomplete="off">
                  </div>
                </div>
              </div>
			<div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="secdpst">EMD Value (INR)</label>
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" name="secdpst" id="secdpst" class="form-control" placeholder="9699.99" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->secdpst; } ?>">
                  </div>
                </div>
              </div>
			<div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="emdshp">Shape of EMD</label>
                  <input type="text" name="emdshp" id="emdshp" class="form-control" placeholder="Shape of EMD" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->emdshp; } ?>">
                </div>
             </div>
			</div>
			
			
			<div class="col-lg-12">
			<div class="col-lg-4">
                <div class="form-group">
                  <label for="techelig">Technical Eligibility</label>
                  <textarea class="form-control" name="techelig" id="techelig" rows="5" placeholder="Mention Technical Eligibility" style="resize: none;"><?php if (isset($_GET['id'])) {echo $row->techelig;} ?></textarea>
                </div>
              </div>
			  <div class="col-lg-4">
                <div class="form-group">
                  <label for="finelig">Financial Eligibility</label>
                  <textarea class="form-control" name="finelig" id="finelig" rows="5" placeholder="Mention Financial Eligibility" style="resize: none;"><?php if (isset($_GET['id'])) {echo $row->finelig;} ?></textarea>
                </div>
              </div>
			  <div class="col-lg-4">
                <div class="form-group">
                  <label for="genelig">General Eligibility</label>
                  <textarea class="form-control" name="genelig" id="genelig" rows="5" placeholder="Mention General Eligibility" style="resize: none;"><?php if (isset($_GET['id'])) {echo $row->genelig;} ?></textarea>
                </div>
              </div>
			</div>
            
          </fieldset>

          <fieldset style="margin-left: 10px;">
            <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
              <!-- Upload Tender Documents -->
              <div class="col-lg-6" style="margin-top: 10px; margin-bottom: 10px;">
                <div class="addTenDocs">
                  <div class="col-lg-8">
                    <div class="form-group">
                      <label for="updtendocs">Upload Tender Documents</label>
                      <?php if (!isset($_GET['id'])) { ?>
                      <input type="file" class="form-control" name="updtendocs[]" id="updtendocs">
                      <?php } ?>
                    </div>                    
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label>Add More</label>
                      <div id="Addtd">
                        <a href="javascript:void(0)" class="btn btn-primary Addtd" id="add">+</a>
                      </div>
                    </div>
                  </div>
                  <?php 
                  if (isset($_GET['id'])) {
                    $tdqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_searching` x, `tend_searching_tendocs` y WHERE x.`unique_code` = y.`unique_code` AND x.`id`=".$_GET['id']);
                    
                    $cnt_td = mysqli_num_rows($tdqry);   
                     if($cnt_td > 0) {                  
                    
                    $c = 1;
                    while($gettd=mysqli_fetch_object($tdqry)) {
                  ?>
                  <div id="append5" class="col-lg-12">
				          <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>"> 
                    <div class="col-lg-8 col-md-8">
                      <div class="form-group">
                     <?php 
                        if (isset($_GET['id'])) {
                          if($gettd->updtendocs !='') { 
                      ?>
                        <input type="text" class="form-control" name="updtendocs[]" id="updtendocs" value="<?php echo $gettd->updtendocs;?>" readonly>
                        <input type="hidden" class="form-control" name="updtendocs_u[]" value="<?php echo $gettd->updtendocs; ?>">
                      <?php } } ?>
                      </div>
                    </div>
                    <?php if($c>1){ ?>
                    <button class="btn btn-danger remove_tend"><b>X</b></button>
                  <?php } ?>
                  </div>
                  <!-- // -->
                  <?php $c++; }  } else{ ?>
                     <div id="append5" class="col-lg-12">
                       <div class="col-lg-8 col-md-8">
                      <div class="form-group">
                         <input type="file" class="form-control" name="updtendocs[]" id="updtendocs" value="">                                              
                      </div>
                    </div>
                     </div>  

                <?php }  } ?>
				  <!-- <input type="hidden" name="unique_code" id="unique_code" value="<?php //echo $row->unique_code; ?>"> -->
                </div>
              </div>
              <!-- End of Upload Tender Documents -->

              <!-- Upload Corrigendum -->
              <div class="col-lg-6" style="margin-top: 10px; margin-bottom: 10px;">
                <div class="addCorr">
                  <div class="col-lg-8">
                    <div class="form-group">
                      <label for="updcrgndm">Upload Corrigendum</label>
                      <?php if (!isset($_GET['id'])) { ?>
                      <input type="file" class="form-control" name="updcrgndm[]" id="updcrgndm">
                      <?php } ?>
                    </div>                    
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label>Add More</label>
                      <div id="Addcr">
                        <a href="javascript:void(0)" class="btn btn-primary Addcr" id="add">+</a>
                      </div>
                    </div>
                  </div>
                  <?php 
                  if (isset($_GET['id'])) {
                    $crqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_searching` x, `tend_searching_upldcrgndm` y WHERE x.`unique_code` = y.`unique_code` AND x.`id`=".$_GET['id']);
                    
                    $cnt_cr = mysqli_num_rows($crqry);                      
                    if($cnt_cr > 0) {
                    $f = 1;
                    while($getcat=mysqli_fetch_object($crqry)) {
                  ?>
                  <div id="append6" class="col-lg-12">
                    <div class="col-lg-8 col-md-8">
                      <div class="form-group">
                        
                        <?php 
                        if (isset($_GET['id'])) {
                          if($getcat->updcrgndm !='') { 
                      ?>
                       <input type="text" class="form-control" value="<?php echo $getcat->updcrgndm; ?>" readonly>
                        <input type="hidden" class="form-control" name="updcrgndm_u[]" value="<?php echo $getcat->updcrgndm; ?>">
                        <?php } } ?> 
                                                         
                      </div>
                    </div>
                    <?php if($f>1){?>
                    <button class="btn btn-danger remove_corri"><b>X</b></button>
                <?php }?>
                  </div>
                  
                  <?php $f++; }  } else{ ?>
				  <div id="append6" class="col-lg-12">
				  	<input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                    <div class="col-lg-8 col-md-8">
                      <div class="form-group">
                         <input type="file" class="form-control" name="updcrgndm[]" id="updcrgndm" value="">                                              
                      </div>
                    </div>
                  </div>
				  <?php } } ?>
                </div>
              </div>
              <!-- End of Upload Corrigendum -->
            </div>
			
			<div class="col-lg-12" style="margin-top: 10px; margin-bottom: 20px;">
			<div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="qfyst">Qualifying Status</label>
                    <select class="form-control" name="qfyst" id="qfyst">
                      <?php
                      if (isset($_GET['id'])) {
                          if($row->qfyst !=''){
                        echo '<option value="'. $row->qfyst . '">' . $row->qfyst .'</option>';
                       }
                      }
                    ?>
            
                       <option value="">--- Select Qualifying ---</option>
                       <option value="Qualified with JV">Qualified with JV</option>
                       <option value="Qualified with MAF">Qualified with MAF</option>
                       <option value="Yes">Yes</option>
                       <option value="No">No</option>
                    </select>
                  </div>
                </div>
			</div>
       
         
          </fieldset>
     
<br>
<br><br>
          <?php if (isset($_GET['id']) && $row->approval_stage == 0) { ?>
          <div class="col-lg-12">
            <input type="submit" name="upreapply" id="upreapply" value="Update & Re-Apply" class="btn btn-success mr-2" style="float:right;">
          </div>
        <?php } else { ?>
          <div class="col-lg-9">
            &nbsp;
          </div>
          <div class="col-lg-3">
            <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upusrsbmt"; } else { echo "usrsbmt"; } ?>" id="usrsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD";} ?>" class="btn btn-success mr-2" style="float:right;">
            <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upusrdrft"; } else { echo "usrdrft"; } ?>" id="usrdrft" value="<?php if(isset($_GET['id'])) { echo "Draft & Save"; } else { echo "Draft & Save";} ?>" class="btn btn-warning mr-2">
          </div>
        <?php } ?>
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
