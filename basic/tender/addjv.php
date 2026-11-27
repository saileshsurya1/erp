<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  $history="-1"; // Variable set for History back to just 1 recent page.

  if(isset($_POST['usrsbmt'])) // Add query
  {
    $tndrnum =  mysqli_real_escape_string($con, $_POST['tndrnum']);

    $getids = mysqli_query($con, "SELECT * FROM `tend_techbid` WHERE `tndrnum`='$tndrnum'");
    $fthids = mysqli_fetch_object($getids);

    $srch_id = $fthids->srch_id;
    $techbid_id = $fthids->id;
    $unique_code = $fthids->unique_code;

    $jvconnm = mysqli_real_escape_string($con, $_POST['jvconnm']);
    $srccomp = mysqli_real_escape_string($con, $_POST['srccomp']);
    $jvorcon = mysqli_real_escape_string($con, $_POST['jvorcon']);
    $maxpartners = mysqli_real_escape_string($con, $_POST['maxpartners']);
    $fpname = mysqli_real_escape_string($con, $_POST['fpname']);
    $fpadd =  mysqli_real_escape_string($con, $_POST['fpadd']);
    $spname =  mysqli_real_escape_string($con, $_POST['spname']);
    $spadd =  mysqli_real_escape_string($con, $_POST['spadd']);
    $tpname =  mysqli_real_escape_string($con, $_POST['tpname']);
    $tpadd =  mysqli_real_escape_string($con, $_POST['tpadd']);
    $jvtnc =  mysqli_real_escape_string($con, $_POST['jvtnc']);
    $jvpattern = mysqli_real_escape_string($con, $_POST['jvpattern']);
    $cncrnprsn = mysqli_real_escape_string($con, $_POST['cncrnprsn']);
    $targetdt = mysqli_real_escape_string($con, $_POST['targetdt']);
    $actualdt = mysqli_real_escape_string($con, $_POST['actualdt']);
    $jvstatus =  mysqli_real_escape_string($con, $_POST['jvstatus']);
    $moudt =  mysqli_real_escape_string($con, $_POST['moudt']);
    $jvcredvpqc =  mysqli_real_escape_string($con, $_POST['jvcredvpqc']);
    $hchoto =  mysqli_real_escape_string($con, $_POST['hchoto']);
    $hndovrdt =  mysqli_real_escape_string($con, $_POST['hndovrdt']);
    $created_on = date('Y-m-d H:i:s');


    $fjvf = pathinfo($_FILES['jvformat']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $jvfext = pathinfo($_FILES['jvformat']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $jvformat = $fjvf.'-'.time().'.'.$jvfext;
    move_uploaded_file($_FILES["jvformat"]["tmp_name"], 'uploads/jvcon/jvformat/'.$jvformat);


    $fjva = pathinfo($_FILES['upldjvagrmnt']['name'], PATHINFO_FILENAME); // Returns Filename without extention
    $jvaext = pathinfo($_FILES['upldjvagrmnt']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
    $upldjvagrmnt = $fjva.'-'.time().'.'.$jvaext;
    move_uploaded_file($_FILES["upldjvagrmnt"]["tmp_name"], 'uploads/jvcon/agreements/'.$upldjvagrmnt);


    // Main Table Insertion
    $insquery = "INSERT INTO `tend_jvcon` (`srch_id`, `techbid_id`, `unique_code`, `tndrnum`, `jvconnm`, `srccomp`, `jvorcon`, `maxpartners`, `fpname`, `fpadd`, `spname`, `spadd`, `tpname`, `tpadd`, `jvtnc`, `jvpattern`, `cncrnprsn`, `targetdt`, `actualdt`, `jvformat`, `jvstatus`, `moudt`, `jvcredvpqc`, `upldjvagrmnt`, `hchoto`, `hndovrdt`, `created_on`, `status`) VALUES ('$srch_id', '$techbid_id', '$unique_code', '$tndrnum', '$jvconnm', '$srccomp', '$jvorcon', '$maxpartners', '$fpname', '$fpadd', '$spname', '$spadd', '$tpname', '$tpadd', '$jvtnc', '$jvpattern', '$cncrnprsn', '$targetdt', '$actualdt', '$jvformat', '$jvstatus', '$moudt', '$jvcredvpqc', '$upldjvagrmnt', '$hchoto', '$hndovrdt', '$created_on', '1')";

    $sql = mysqli_query($con, $insquery);

    if ($sql) {

      // Contacts of Lead Member Append Insertion
        if (isset($_POST['fpconprsn'][0]) && $_POST['fpconprsn'][0]!= '') {
          $counter = count($_POST['fpconprsn']);

          for ($i=0; $i < $counter; $i++) {
            $fpconprsn = mysqli_real_escape_string($con, $_POST['fpconprsn'][$i]);
            $fpconnum = mysqli_real_escape_string($con, $_POST['fpconnum'][$i]);
            $fpemail = mysqli_real_escape_string($con, $_POST['fpemail'][$i]);
            $fpdesig = mysqli_real_escape_string($con, $_POST['fpdesig'][$i]);

            $insrtn = mysqli_query($con, "INSERT INTO `tend_jvcon_lead_contacts` (`unq_code`, `fpconprsn`, `fpconnum`, `fpemail`, `fpdesig`, `status`) VALUES ('$unique_code', '$fpconprsn', '$fpconnum', '$fpemail', '$fpdesig', '1')");
          }
        }
      // End of Contacts of Lead Member Append Insertion


      // Contacts of Second Party Append Insertion
        if (isset($_POST['spconprsn'][0]) && $_POST['spconprsn'][0]!= '') {
          $counter = count($_POST['spconprsn']);

          for ($i=0; $i < $counter; $i++) {
            $spconprsn = mysqli_real_escape_string($con, $_POST['spconprsn'][$i]);
            $spconnum = mysqli_real_escape_string($con, $_POST['spconnum'][$i]);
            $spemail = mysqli_real_escape_string($con, $_POST['spemail'][$i]);
            $spdesig = mysqli_real_escape_string($con, $_POST['spdesig'][$i]);

            $insrtn = mysqli_query($con, "INSERT INTO `tend_jvcon_second_contacts` (`unq_code`, `spconprsn`, `spconnum`, `spemail`, `spdesig`, `status`) VALUES ('$unique_code', '$spconprsn', '$spconnum', '$spemail', '$spdesig', '1')");
          }
        }
      // End of Contacts of Second Party Append Insertion


      // Contacts of Third Party Append Insertion
        if (isset($_POST['tpconprsn'][0]) && $_POST['tpconprsn'][0]!= '') {
          $counter = count($_POST['tpconprsn']);

          for ($i=0; $i < $counter; $i++) {
            $tpconprsn = mysqli_real_escape_string($con, $_POST['tpconprsn'][$i]);
            $tpconnum = mysqli_real_escape_string($con, $_POST['tpconnum'][$i]);
            $tpemail = mysqli_real_escape_string($con, $_POST['tpemail'][$i]);
            $tpdesig = mysqli_real_escape_string($con, $_POST['tpdesig'][$i]);

            $insrtn = mysqli_query($con, "INSERT INTO `tend_jvcon_third_contacts` (`unq_code`, `tpconprsn`, `tpconnum`, `tpemail`, `tpdesig`, `status`) VALUES ('$unique_code', '$tpconprsn', '$tpconnum', '$tpemail', '$tpdesig', '1')");
          }
        }
      // End of Contacts of Third Party Append Insertion


      // Scope of Work Append Insertion
        if (isset($_POST['scopenm'][0]) && $_POST['scopenm'][0]!= '') {
          $counter = count($_POST['scopenm']);

          for ($i=0; $i < $counter; $i++) {
            $scopenm = mysqli_real_escape_string($con, $_POST['scopenm'][$i]);
            $scopedtls = mysqli_real_escape_string($con, $_POST['scopedtls'][$i]);
            $partynm = mysqli_real_escape_string($con, $_POST['partynm'][$i]);

            $insrtn = mysqli_query($con, "INSERT INTO `tend_jvcon_workscopes` (`unq_code`, `scopenm`, `scopedtls`, `partynm`, `status`) VALUES ('$unique_code', '$scopenm', '$scopedtls', '$partynm', '1')");
          }
        }
      // End of Scope of Work Append Insertion


      // Document Sharing Append Insertion
        if (isset($_POST['docname'][0]) && $_POST['docname'][0]!= '') {
          $counter = count($_POST['docname']);

          for ($i=0; $i < $counter; $i++) {
            $docname = mysqli_real_escape_string($con, $_POST['docname'][$i]);
            $docdtls = mysqli_real_escape_string($con, $_POST['docdtls'][$i]);
            $docparty = mysqli_real_escape_string($con, $_POST['docparty'][$i]);
            $docshrdt = mysqli_real_escape_string($con, $_POST['docshrdt'][$i]);

            if ($_FILES['docupld']['name'][$i] != "") {
              $flnm = pathinfo($_FILES['docupld']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['docupld']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$i.'.'.$ext;
              $mvfl = move_uploaded_file($_FILES["docupld"]["tmp_name"][$i], 'uploads/jvcon/sharedocs/'.$docs);
            }

            else {
              $docs = "";
            }


            $insrtn = mysqli_query($con, "INSERT INTO `tend_jvcon_sharedocs` (`unq_code`, `docname`, `docdtls`, `docparty`, `docshrdt`, `docupld`, `status`) VALUES ('$unique_code', '$docname', '$docdtls', '$docparty', '$docshrdt', '$docs', '1')");
          }
        }
      // End of Document Sharing Append Insertion


      $msg = "<p style='color:#1578a5;'><strong>Tender JV-Consortium - Tech Tie Up data has been added successfully</strong></p>";
    }
    
    else {
      $msg = "<p style='color:#c40e0e;'><strong>JV-Consortium - Tech Tie Up data can't be added or Similar data already exist</strong></p>";
    }
  }
?>

<?php
  
  if (isset($_POST['upusrsbmt'])) // Update Query
  {
    $id=$_GET['id'];
    $jvconnm = mysqli_real_escape_string($con, $_POST['jvconnm']);
    $srccomp = mysqli_real_escape_string($con, $_POST['srccomp']);
    $jvorcon = mysqli_real_escape_string($con, $_POST['jvorcon']);
    $maxpartners = mysqli_real_escape_string($con, $_POST['maxpartners']);
    $fpname = mysqli_real_escape_string($con, $_POST['fpname']);
    $fpadd = mysqli_real_escape_string($con, $_POST['fpadd']);
    $spname = mysqli_real_escape_string($con, $_POST['spname']);
    $spadd = mysqli_real_escape_string($con, $_POST['spadd']);
    $tpname = mysqli_real_escape_string($con, $_POST['tpname']);
    $tpadd = mysqli_real_escape_string($con, $_POST['tpadd']);
    $jvtnc = mysqli_real_escape_string($con, $_POST['jvtnc']);
    $jvpattern = mysqli_real_escape_string($con, $_POST['jvpattern']);
    $cncrnprsn = mysqli_real_escape_string($con, $_POST['cncrnprsn']);
    $targetdt = mysqli_real_escape_string($con, $_POST['targetdt']);
    $actualdt = mysqli_real_escape_string($con, $_POST['actualdt']);
    $jvstatus = mysqli_real_escape_string($con, $_POST['jvstatus']);
    $moudt = mysqli_real_escape_string($con, $_POST['moudt']);
    $jvcredvpqc = mysqli_real_escape_string($con, $_POST['jvcredvpqc']);
    $hchoto = mysqli_real_escape_string($con, $_POST['hchoto']);
    $hndovrdt = mysqli_real_escape_string($con, $_POST['hndovrdt']);

    if($_POST['oldjvformat']!='' && $_FILES['jvformat']['name']== FALSE) {
      $jvformat = $_POST['oldjvformat']; // old value
    }
    
    else {
      $fjvf = pathinfo($_FILES['jvformat']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $jvfext = pathinfo($_FILES['jvformat']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $jvformat = $fjvf.'-'.time().'.'.$jvfext;
      move_uploaded_file($_FILES["jvformat"]["tmp_name"], 'uploads/jvcon/jvformat/'.$jvformat);
    }


    if($_POST['oldjvagrmnt']!='' && $_FILES['upldjvagrmnt']['name']== FALSE) {
      $upldjvagrmnt = $_POST['oldjvagrmnt']; // old value
    }
    
    else {
      $fua = pathinfo($_FILES['upldjvagrmnt']['name'], PATHINFO_FILENAME); // Returns Filename without extention
      $uaext = pathinfo($_FILES['upldjvagrmnt']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
      $upldjvagrmnt = $fua.'-'.time().'.'.$uaext;
      move_uploaded_file($_FILES["upldjvagrmnt"]["tmp_name"], 'uploads/jvcon/agreements/'.$upldjvagrmnt);
    }


    $updqry = "UPDATE `tend_jvcon` SET `jvconnm`='$jvconnm',`srccomp`='$srccomp',`jvorcon`='$jvorcon',`maxpartners`='$maxpartners',`fpname`='$fpname',`fpadd`='$fpadd',`spname`='$spname',`spadd`='$spadd',`tpname`='$tpname',`tpadd`='$tpadd',`jvtnc`='$jvtnc',`jvpattern`='$jvpattern',`cncrnprsn`='$cncrnprsn',`targetdt`='$targetdt',`actualdt`='$actualdt',`jvformat`='$jvformat',`jvstatus`='$jvstatus',`moudt`='$moudt',`jvcredvpqc`='$jvcredvpqc',`upldjvagrmnt`='$upldjvagrmnt',`hchoto`='$hchoto',`hndovrdt`='$hndovrdt' WHERE `id`=".$id;

    $updsql = mysqli_query($con, $updqry);

    if ($updsql) {

      // Update of Contacts of Lead Member Append

        $dltldcons = mysqli_query($con , "DELETE FROM `tend_jvcon_lead_contacts` WHERE `unq_code`='$_POST[unique_code]'");
        
        $cntcs = count($_POST['fpconprsn']);

        for($i = 0; $i < $cntcs;  $i++) {

          if($_POST['fpconprsn'][0]!="") {

            $unqcd = $_POST['unique_code'];
            $fpconprsn = mysqli_real_escape_string($con, $_POST['fpconprsn'][$i]);
            $fpconnum = mysqli_real_escape_string($con, $_POST['fpconnum'][$i]);
            $fpemail = mysqli_real_escape_string($con, $_POST['fpemail'][$i]);
            $fpdesig = mysqli_real_escape_string($con, $_POST['fpdesig'][$i]);

            $inst = mysqli_query($con, "INSERT INTO `tend_jvcon_lead_contacts` (`unq_code`, `fpconprsn`, `fpconnum`, `fpemail`, `fpdesig`, `status`) VALUES ('$unqcd', '$fpconprsn', '$fpconnum', '$fpemail', '$fpdesig', '1')");
          }
        }
      // End of Update of Contacts of Lead Member Append


      // Update of Contacts of Second Party Append

        $dltspcons = mysqli_query($con , "DELETE FROM `tend_jvcon_second_contacts` WHERE `unq_code`='$_POST[unique_code]'");
        
        $cnspcs = count($_POST['spconprsn']);

        for($i = 0; $i < $cnspcs;  $i++) {

          if($_POST['spconprsn'][0]!="") {

            $unqcd = $_POST['unique_code'];
            $spconprsn = mysqli_real_escape_string($con, $_POST['spconprsn'][$i]);
            $spconnum = mysqli_real_escape_string($con, $_POST['spconnum'][$i]);
            $spemail = mysqli_real_escape_string($con, $_POST['spemail'][$i]);
            $spdesig = mysqli_real_escape_string($con, $_POST['spdesig'][$i]);
        
            $inst = mysqli_query($con, "INSERT INTO `tend_jvcon_second_contacts` (`unq_code`, `spconprsn`, `spconnum`, `spemail`, `spdesig`, `status`) VALUES ('$unqcd', '$spconprsn', '$spconnum', '$spemail', '$spdesig', '1')");
          }
        }
      // End of Update of Contacts of Second Party Append


      // Update of Contacts of Third Party Append

        $dltspcons = mysqli_query($con , "DELETE FROM `tend_jvcon_third_contacts` WHERE `unq_code`='$_POST[unique_code]'");
        
        $cntpcs = count($_POST['tpconprsn']);

        for($i = 0; $i < $cntpcs;  $i++) {

          if($_POST['tpconprsn'][0]!="") {

            $unqcd = $_POST['unique_code'];
            $tpconprsn = mysqli_real_escape_string($con, $_POST['tpconprsn'][$i]);
            $tpconnum = mysqli_real_escape_string($con, $_POST['tpconnum'][$i]);
            $tpemail = mysqli_real_escape_string($con, $_POST['tpemail'][$i]);
            $tpdesig = mysqli_real_escape_string($con, $_POST['tpdesig'][$i]);
        
            $inst = mysqli_query($con, "INSERT INTO `tend_jvcon_third_contacts` (`unq_code`, `tpconprsn`, `tpconnum`, `tpemail`, `tpdesig`, `status`) VALUES ('$unqcd', '$tpconprsn', '$tpconnum', '$tpemail', '$tpdesig', '1')");
          }
        }
      // End of Update of Contacts of Third Party Append


      // Update of Scope of Work Append

        $dltscps = mysqli_query($con , "DELETE FROM `tend_jvcon_workscopes` WHERE `unq_code`='$_POST[unique_code]'");
        
        $cnscps = count($_POST['scopenm']);

        for($i = 0; $i < $cnscps;  $i++) {

          if($_POST['scopenm'][0]!="") {

            $unqcd = $_POST['unique_code'];
            $scopenm = mysqli_real_escape_string($con, $_POST['scopenm'][$i]);
            $scopedtls = mysqli_real_escape_string($con, $_POST['scopedtls'][$i]);
            $partynm = mysqli_real_escape_string($con, $_POST['partynm'][$i]);
        
            $inst = mysqli_query($con, "INSERT INTO `tend_jvcon_workscopes` (`unq_code`, `scopenm`, `scopedtls`, `partynm`, `status`) VALUES ('$unqcd', '$scopenm', '$scopedtls', '$partynm', '1')");
          }
        }
      // End of Update of Scope of Work Append


      // Update of Document Sharing Append

        //First Delete all the records from the database before any action
        $dltdocs = mysqli_query($con , "DELETE FROM `tend_jvcon_sharedocs` WHERE `unq_code`='$_POST[unique_code]'");

        $uncd = $_POST['unique_code'];

        // When Previous Inserted data fetched but No New Files added
        if(isset($_POST['docupld'][0])!='' && empty($_FILES['docupld']['name']))
        {

          $cn_docs = count($_POST['docupld']);
          
          for ($x=0; $x < $cn_docs; $x++)
          { // start loop

            $docname = $_POST['docname'][$x];
            $docdtls = $_POST['docdtls'][$x];
            $docparty = $_POST['docparty'][$x];
            $docshrdt = $_POST['docshrdt'][$x];
            $docs = $_POST['docupld'][$x];

            $docsins = mysqli_query($con, "INSERT INTO `tend_jvcon_sharedocs` (`unq_code`, `docname`, `docdtls`, `docparty`, `docshrdt`, `docupld`, `status`) VALUES ('$uncd', '$docname', '$docdtls', '$docparty', '$docshrdt', '$docs', '1')");
          }
        }


        // When Previous Inserted data fetched and New Files also added
        else if(isset($_POST['docupld'][0])!='' && $_FILES['docupld']['name']== TRUE)
        {

          $cn_docs = count($_POST['docupld']);
          
          for ($x=0; $x < $cn_docs; $x++)
          { // start loop

            $docname = $_POST['docname'][$x];
            $docdtls = $_POST['docdtls'][$x];
            $docparty = $_POST['docparty'][$x];
            $docshrdt = $_POST['docshrdt'][$x];
            $docs = $_POST['docupld'][$x];

            $docsins = mysqli_query($con, "INSERT INTO `tend_jvcon_sharedocs` (`unq_code`, `docname`, `docdtls`, `docparty`, `docshrdt`, `docupld`, `status`) VALUES ('$uncd', '$docname', '$docdtls', '$docparty', '$docshrdt', '$docs', '1')");
          }

          
          $cn_files = count($_FILES['docupld']['name']);

          for ($x=0; $x < $td_files; $x++) 
          { // start loop

            $docname = $_POST['docname'][$x];
            $docdtls = $_POST['docdtls'][$x];
            $docparty = $_POST['docparty'][$x];
            $docshrdt = $_POST['docshrdt'][$x];

            $flnm = pathinfo($_FILES['docupld']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
            $ext = pathinfo($_FILES['docupld']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
            $docs = $flnm.'-'.date("dmY").'.'.$ext;
            $movedoc = move_uploaded_file($_FILES["docupld"]["tmp_name"][$x], 'uploads/jvcon/sharedocs/'.$docs);

            $docsins = mysqli_query($con, "INSERT INTO `tend_jvcon_sharedocs` (`unq_code`, `docname`, `docdtls`, `docparty`, `docshrdt`, `docupld`, `status`) VALUES ('$uncd', '$docname', '$docdtls', '$docparty', '$docshrdt', '$docs', '1')");
          }
        }


        // When fetched all Previous Inserted data deleted and only New Files added
        else {

          $cn_files = count($_FILES['docupld']['name']);

          for ($x=0; $x < $td_files; $x++) 
          { // start loop

            $docname = $_POST['docname'][$x];
            $docdtls = $_POST['docdtls'][$x];
            $docparty = $_POST['docparty'][$x];
            $docshrdt = $_POST['docshrdt'][$x];

            $flnm = pathinfo($_FILES['docupld']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
            $ext = pathinfo($_FILES['docupld']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
            $docs = $flnm.'-'.date("dmY").'.'.$ext;
            $movedoc = move_uploaded_file($_FILES["docupld"]["tmp_name"][$x], 'uploads/jvcon/sharedocs/'.$docs);

            $docsins = mysqli_query($con, "INSERT INTO `tend_jvcon_sharedocs` (`unq_code`, `docname`, `docdtls`, `docparty`, `docshrdt`, `docupld`, `status`) VALUES ('$uncd', '$docname', '$docdtls', '$docparty', '$docshrdt', '$docs', '1')");
          }
        }
      // End of Update of Document Sharing Append
    
      $msg = "JV-Consortium - Tech Tie Up details updated successfully";
    }
    else {
      $msg = "Problem occurs during updation of JV-Consortium - Tech Tie Up details";
    }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id`
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `tend_jvcon` WHERE `status`='1'  AND `id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title><?php if(isset($_GET['id'])) { echo "Update JV-Consortium - Tech Tie Up : Suryam Group"; } else { echo "Add JV-Consortium - Tech Tie Up : Suryam Group";} ?></title>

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

    <script>
      // Form Validation
      $(document).ready(function() {
        $("#usrsbmt").click(function() {
          var tndrnum = $("#tndrnum").val();
          var jvconnm = $("#jvconnm").val();
          var srccomp = $("#srccomp").val();
          var jvorcon = $("#jvorcon").val();
          var maxpartners = $("#maxpartners").val();
          var fpname = $("#fpname").val();
          var fpadd = $("#fpadd").val();
          var jvstatus = $("#jvstatus").val();
          var moudt = $("#moudt").val();

          // var numbers = /^[0-9]+\.?[0-9]*$/;

          if( tndrnum ==''){
            $('#tndrnum').css("border","2px solid #ec1313");
            alert("Select The Tender Number of Whom You Want To Provide The Order Entry Details");
            $('#tndrnum').focus();
            return false;
          }

          else if( jvconnm =='') {
            $('#tndrname').css("border","1px solid #D3D3D3");

            $('#jvconnm').css("border","2px solid #ec1313");
            alert("Mention The Name");
            $('#jvconnm').focus();
            return false;
          }

          else if( srccomp =='') {
            $('#tndrname, #jvconnm').css("border","1px solid #D3D3D3");

            $('#srccomp').css("border","2px solid #ec1313");
            alert("Select The Source Company Name");
            $('#srccomp').focus();
            return false;
          }

          else if( jvorcon =='') {
            $('#tndrname, #jvconnm, #srccomp').css("border","1px solid #D3D3D3");

            $('#jvorcon').css("border","2px solid #ec1313");
            alert("Pick JV / Consortium");
            $('#jvorcon').focus();
            return false;
          }

          else if( maxpartners =='') {
            $('#tndrname, #jvconnm, #srccomp, #jvorcon').css("border","1px solid #D3D3D3");

            $('#maxpartners').css("border","2px solid #ec1313");
            alert("Mention The Maximum Number of Partners");
            $('#maxpartners').focus();
            return false;
          }

          else if( fpname =='') {
            $('#tndrname, #jvconnm, #srccomp, #jvorcon, #maxpartners').css("border","1px solid #D3D3D3");

            $('#fpname').css("border","2px solid #ec1313");
            alert("Mention The Name of Lead Member/First Party");
            $('#fpname').focus();
            return false;
          }

          else if( fpadd =='') {
            $('#tndrname, #jvconnm, #srccomp, #jvorcon, #maxpartners, #fpname').css("border","1px solid #D3D3D3");

            $('#fpadd').css("border","2px solid #ec1313");
            alert("Mention The Address of The Lead Member");
            $('#fpadd').focus();
            return false;
          }

          else if( jvstatus =='') {
            $('#tndrname, #jvconnm, #srccomp, #jvorcon, #maxpartners, #fpname, #fpadd').css("border","1px solid #D3D3D3");

            $('#jvstatus').css("border","2px solid #ec1313");
            alert("Pick The JV/Consortium Status");
            $('#jvstatus').focus();
            return false;
          }

          else if( moudt =='') {
            $('#tndrname, #jvconnm, #srccomp, #jvorcon, #maxpartners, #fpname, #fpadd, #jvstatus').css("border","1px solid #D3D3D3");

            $('#moudt').css("border","2px solid #ec1313");
            alert("Pick The MOU Date");
            $('#moudt').focus();
            return false;
          }

          else {
            return true;
          }
        });
      });
    </script>

    <!-- Fetch of Tender Details -->
    <script>
      $(document).ready(function() {
        $("#tndrnum").change(function() { 
          var tdrnum = $(this).val();
          
          if(tdrnum != "") {
            $.ajax({
              url:"getdtls.php",
              data:{tndrnum:tdrnum},
              type:'POST',
              success:function(response) {
                var resp = $.trim(response);
                var str = resp;
                var tndrinfo = str.split("#");
                
                document.getElementById("tndrname").value = tndrinfo[0];
                document.getElementById("onsubdt").value = tndrinfo[1];
                document.getElementById("offsubdt").value = tndrinfo[2];
              }
            });
          }
        });
      });
    </script>
    <!-- End of Fetch of Department Details -->


    <!-- Append of Lead Member Contacts -->
    <script type="text/javascript">
      $(document).ready(function() {
        var max_fields      = 10; //Maximum input boxes allowed
        var wrapper         = $(".addContacts"); //Fields wrapper
        var add_button      = $("#AddC"); //Add button ID
       
        var x = 1; //initlal text box count

        $(add_button).click(function(e){ //on add input button click
          e.preventDefault();
          if(x < max_fields){ //max input box allowed
            x++; //text box increment
        
            $(wrapper).append('<div class="row" id="append"><div class="col-lg-3"><div class="form-group"><label for="fpconprsn">Contact Person</label><input type="text" name="fpconprsn[]" id="fpconprsn" class="form-control" autocomplete="off" placeholder="Name of The Contact Person" required></div></div><div class="col-lg-3"><div class="form-group"><label for="fpconnum">Contact Number</label><input type="text" name="fpconnum[]" id="fpconnum" class="form-control" autocomplete="off" placeholder="Contact Number" required></div></div><div class="col-lg-3"><div class="form-group"><label for="fpemail">Email ID</label><input type="email" class="form-control" name="fpemail[]" id="fpemail" placeholder="mail@example.com" autocomplete="off" required></div></div><div class="col-lg-2"><div class="form-group"><label for="fpdesig">Designation</label> <input type="text" name="fpdesig[]" id="fpdesig" class="form-control" autocomplete="off" placeholder="Contact Number" required></div></div><button class="btn btn-danger" id="remove_cntct" style="margin-left: 15px; margin-top: 20px;">X</button></div>');
          }
        });

        $(wrapper).on("click","#remove_cntct", function(e){ //user click on remove text
          e.preventDefault(); 
          $(this).parent('#append').remove(); x--;
        });
      });
    </script>
    <!-- End of Append of Lead Member Contacts -->


    <!-- Append of Second Party Conatcts -->
    <script type="text/javascript">
      $(document).ready(function() {
        var max_fields      = 10; //Maximum input boxes allowed
        var wrapper         = $(".addSPCons"); //Fields wrapper
        var add_button      = $("#AddSPC"); //Add button ID
       
        var x = 1; //initlal text box count

        $(add_button).click(function(e){ //on add input button click
          e.preventDefault();
          if(x < max_fields){ //max input box allowed
            x++; //text box increment
        
            $(wrapper).append('<div class="row" id="append2"><div class="col-lg-3"><div class="form-group"><label for="spconprsn">Contact Person</label><input type="text" name="spconprsn[]" id="spconprsn" class="form-control" autocomplete="off" placeholder="Name of The Contact Person" required></div></div><div class="col-lg-3"><div class="form-group"><label for="spconnum">Contact Number</label><input type="text" name="spconnum[]" id="spconnum" class="form-control" autocomplete="off" placeholder="Contact Number" required></div></div><div class="col-lg-3"><div class="form-group"><label for="spemail">Email ID</label><input type="email" class="form-control" name="spemail[]" id="spemail" placeholder="mail@example.com" autocomplete="off" required></div></div><div class="col-lg-2"><div class="form-group"><label for="spdesig">Designation</label> <input type="text" name="spdesig[]" id="spdesig" class="form-control" autocomplete="off" placeholder="Contact Number" required></div></div><button class="btn btn-danger" id="remove_spc" style="margin-left: 15px; margin-top: 20px;">X</button></div>');
          }
        });

        $(wrapper).on("click","#remove_spc", function(e){ //user click on remove text
          e.preventDefault(); 
          $(this).parent('#append2').remove(); x--;
        });
      });
    </script>
    <!-- End of Append of Second Party Conatcts -->


    <!-- Append of Third Party Conatcts -->
    <script type="text/javascript">
      $(document).ready(function() {
        var max_fields      = 10; //Maximum input boxes allowed
        var wrapper         = $(".addTPConts"); //Fields wrapper
        var add_button      = $("#AddTPC"); //Add button ID
       
        var x = 1; //initlal text box count

        $(add_button).click(function(e){ //on add input button click
          e.preventDefault();
          if(x < max_fields){ //max input box allowed
            x++; //text box increment
        
            $(wrapper).append('<div class="row" id="append3"><div class="col-lg-3"><div class="form-group"><label for="tpconprsn">Contact Person</label><input type="text" name="tpconprsn[]" id="tpconprsn" class="form-control" autocomplete="off" placeholder="Name of The Contact Person" required></div></div><div class="col-lg-3"><div class="form-group"><label for="tpconnum">Contact Number</label><input type="text" name="tpconnum[]" id="tpconnum" class="form-control" autocomplete="off" placeholder="Contact Number" required></div></div><div class="col-lg-3"><div class="form-group"><label for="tpemail">Email ID</label><input type="email" class="form-control" name="tpemail[]" id="tpemail" placeholder="mail@example.com" autocomplete="off" required></div></div><div class="col-lg-2"><div class="form-group"><label for="tpdesig">Designation</label> <input type="text" name="tpdesig[]" id="tpdesig" class="form-control" autocomplete="off" placeholder="Contact Number" required></div></div><button class="btn btn-danger" id="remove_tpc" style="margin-left: 15px; margin-top: 20px;">X</button></div>');
          }
        });

        $(wrapper).on("click","#remove_tpc", function(e){ //user click on remove text
          e.preventDefault(); 
          $(this).parent('#append3').remove(); x--;
        });
      });
    </script>
    <!-- End of Append of Third Party Conatcts -->


    <!-- Append of Scope of Work -->
    <script type="text/javascript">
      $(document).ready(function() {
        var max_fields      = 10; //Maximum input boxes allowed
        var wrapper         = $(".addScope"); //Fields wrapper
        var add_button      = $("#AddS"); //Add button ID
       
        var x = 1; //initlal text box count

        $(add_button).click(function(e){ //on add input button click
          e.preventDefault();
          if(x < max_fields){ //max input box allowed
            x++; //text box increment
        
            $(wrapper).append('<div class="row" id="append4"><div class="col-lg-3 col-md-6"><div class="form-group"> <label for="scopenm">Scope Name</label><input type="text" class="form-control" name="scopenm[]" id="scopenm" placeholder="Name of The Scope" autocomplete="off" required></div></div><div class="col-lg-6 col-md-6"><div class="form-group"><label for="scopedtls">Scope Details</label><textarea class="form-control" name="scopedtls[]" id="scopedtls" placeholder="Describe the scopes in details" autocomplete="off" rows="2" style="resize: none;" required></textarea></div></div><div class="col-lg-2 col-md-6"><div class="form-group"> <label for="partynm">From Which Party</label><select class="form-control" name="partynm[]" id="partynm" required><option value="">--- Select ---</option><option value="First Party">First Party</option><option value="Second Party">Second Party</option><option value="Third Party">Third Party</option> </select></div></div><button class="btn btn-danger" id="remove_scp" style="margin-left: 15px; margin-top: 20px;">X</button></div>');
          }
        });

        $(wrapper).on("click","#remove_scp", function(e){ //user click on remove text
          e.preventDefault(); 
          $(this).parent('#append4').remove(); x--;
        });
      });
    </script>
    <!-- End of Append of Scope of Work -->


    <!-- Append of Document Sharing -->
    <script type="text/javascript">
      $(document).ready(function() {
        var max_fields      = 10; //Maximum input boxes allowed
        var wrapper         = $(".addDocShare"); //Fields wrapper
        var add_button      = $("#AddDS"); //Add button ID
       
        var x = 1; //initlal text box count
        var y = 20; // for datepicker

        $(add_button).click(function(e){ //on add input button click
          e.preventDefault();
          if(x < max_fields){ //max input box allowed
            x++; //text box increment
        
            $(wrapper).append('<div class="row" id="append5"><div class="col-lg-2"><div class="form-group"> <label for="docname">Document Name</label><input type="text" class="form-control" name="docname[]" id="docname" placeholder="Document Name" autocomplete="off" required></div></div><div class="col-lg-3"><div class="form-group"><label for="docdtls">Document Details</label><textarea class="form-control" name="docdtls[]" id="docdtls" placeholder="Describe The Document details" autocomplete="off" rows="3" style="resize: none;" required></textarea></div></div><div class="col-lg-2"><div class="form-group"><label for="docparty">Party Name</label><select class="form-control" name="docparty[]" id="docparty" required><option value="">--- Select ---</option><option value="First Party">First Party</option><option value="Second Party">Second Party</option><option value="Third Party">Third Party</option></select></div></div><div class="col-lg-2"><div class="form-group"><label for="docshrdt">Date of Sharing</label><div class="input-group date" id="datetimepicker'+y+'"><input type="text" class="form-control" name="docshrdt[]" id="docshrdt" placeholder="yyyy-mm-dd" autocomplete="off" required><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"> </span></span></div></div></div><div class="col-lg-2"><div class="form-group"><label for="docupld">Upload Document</label> <input type="file" class="form-control" name="docupld[]" id="docupld" required></div></div><button class="btn btn-danger" id="remove_ds" style="margin-left: 15px; margin-top: 20px;">X</button></div>');
          }

          $('#datetimepicker'+y).datetimepicker({ format:'YYYY-MM-DD', });
          y++;

        });

        $(wrapper).on("click","#remove_ds", function(e){ //user click on remove text
          e.preventDefault(); 
          $(this).parent('#append5').remove(); x--;
        });
      });
    </script>
    <!-- End of Append of Document Sharing -->


    <!-- Script for DateTimepickers -->
    <script>
      $(function () {
        $('#datetimepicker1,#datetimepicker2,#datetimepicker3,#datetimepicker4,#datetimepicker5').datetimepicker({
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
                  <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['id'])) { echo "Update JV-Consortium - Tech Tie Up Details"; } else { echo "Add JV-Consortium - Tech Tie Up Details" ;} ?></h3>
                </div>
                <!-- /.col-lg-12 -->
				      </div>
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
		            <span style="float:right;">
                  <a href="mngjv.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
        				</span>
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
            <div class="row">
              <div class="col-lg-6 col-lg-offset-3">
                <div class="form-group">
                  <label for="tndrnum">Select Tender Number</label>
                  <select class="form-control" name="tndrnum" id="tndrnum">
                    <?php
                      if (isset($_GET['id'])) {
                        $cstid = $_GET['id'];
                        $gettn = mysqli_query($con, "SELECT `tndrnum` FROM `tend_docsupgrd` WHERE `status`='1' AND `id`='$cstid'");
                        $fthtn = mysqli_fetch_object($gettn);
                        echo '<option value="'. $fthtn->tndrnum . '">' . $fthtn->tndrnum .'</option>';
                      }

                      else {
                    ?>
                    <option value=''>--- Select ---</option>
                    <?php
                        $tnqry = mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_approval` y WHERE x.`unique_code`=y.`unq_code` AND x.`tndrnum`=y.`tender_num` AND y.`aprvl_form`='Tech Bidding' AND y.`is_approved`='1' AND x.`status`='1'");

                        while ($fthtn = mysqli_fetch_object($tnqry)) {
                          $tnum = $fthtn->tender_num;
                          echo '<option value="'.$tnum.'">' .$tnum.'</option>';
                        }
                      }  
                    ?>
                  </select>
                </div>
              </div>
            </div>

            <!-- START OF JV DETAILS -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Tender Details:</b></h5></legend>
              <?php
                if (isset($_GET['id'])) {
                  $tndrdtls = mysqli_query($con, "SELECT x.*,y.* FROM `tend_costing` x, `tend_searching` y WHERE x.`id`=".$_GET['id']." AND x.`tndrnum`=y.`tndrnum`");
                  $fthdtls = mysqli_fetch_object($tndrdtls);
                }
              ?>
              <div class="col-lg-12">
                <div class="row">
                  <div class="col-lg-12 col-md-12">
                    <div class="form-group">
                      <label for="tndrname">Tender Name</label>
                      <textarea class="form-control" name="tndrname" id="tndrname" rows="3" placeholder="Name of The Tender" style="resize: none;" readonly><?php if (isset($_GET['id'])) {echo $fthdtls->tndrname;} ?></textarea>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-6 col-md-6">
                    <div class="form-group">
                      <label for="onsubdt">Submission Last Date (Online)</label>
                      <input type="text" name="onsubdt" id="onsubdt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $fthdtls->onsubdt;} ?>" placeholder="yyyy-mm-dd" readonly>
                    </div>
                  </div>
                  <div class="col-lg-6 col-md-6">
                    <div class="form-group">
                      <label for="offsubdt">Submission Last Date (Offline)</label>
                      <input type="text" name="offsubdt" id="offsubdt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $fthdtls->offsubdt;} ?>" placeholder="yyyy-mm-dd" readonly>
                    </div>
                  </div>
                </div>
              </div>
            </fieldset>
            <!-- END OF TENDER DETAILS -->

            <!-- START OF JV DETAILS -->
    				<fieldset style="margin-left: 10px; margin-bottom: 20px;">
              <legend><h5><b style="color: #752c2c;">JV-Consortium - Tech Tie Up Details:</b></h5></legend>
              <div class="col-lg-12">
                <div class="row">
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="jvconnm">JV-Consortium Name</label>
                      <input type="text" class="form-control" name="jvconnm" id="jvconnm" value="<?php if (isset($_GET['id'])) {echo $row->jvconnm;} ?>" placeholder="Mention The Name of JV-Consortium" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="srccomp">Source Company</label>
                      <select class="form-control" name="srccomp" id="srccomp">
                        <?php
                          if (isset($_GET['id'])) {
                            $cmpnid = $row->srccomp;
                            $cmpnmqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1' AND `id`='$cmpnid'");
                            $cmpn = mysqli_fetch_object($cmpnmqr);
                            echo '<option value="'.$cmpn->id.'">'.$cmpn->organisation.'</option>';
                          }
                        ?>
                        <option value="">--- Select ---</option>
                        <?php
                          $cmpns = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1'");
                          while ($fthcmp = mysqli_fetch_object($cmpns)) {
                            echo "<option value='".$fthcmp->id."'>".$fthcmp->organisation."</option>";
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="jvorcon">JV / Consortium</label>
                      <select class="form-control" name="jvorcon" id="jvorcon">
                      <?php
                        if (isset($_GET['id'])) {
                          echo '<option value="'.$row->jvorcon.'">'.$row->jvorcon.'</option>';
                        }
                      ?>
                        <option value="">--- Select ---</option>
                        <option value="JV">JV</option>
                        <option value="Consortium">Consortium</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="maxpartners">Maximum Number of Partners</label>
                      <input type="text" class="form-control" name="maxpartners" id="maxpartners" value="<?php if (isset($_GET['id'])) {echo $row->maxpartners;} ?>" placeholder="Max No. of Partners" autocomplete="off">
                    </div>
                  </div>
                </div>

                <div class="row">
                  <legend><h6><b style="color: #077d68;">Lead Member / First Party</b></h6></legend>
                  <div class="col-lg-5 col-md-5">
                    <div class="form-group">
                      <label for="fpname">Name</label>
                      <input type="text" name="fpname" id="fpname" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->fpname;} ?>" placeholder="First Party Name" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-7 col-md-7">
                    <div class="form-group">
                      <label for="fpadd">Address</label>
                      <textarea class="form-control" name="fpadd" id="fpadd" placeholder="Address Details of The First Party" autocomplete="off" rows="2" style="resize: none;"><?php if(isset($_GET['id'])) {echo $row->fpadd;} ?></textarea>
                    </div>
                  </div>

                  <div class="col-lg-12 col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin-bottom: 20px;">
                    <legend><h6><strong>Contacts of Lead Member</strong></h6></legend>
                    <div class="addContacts" style="margin-top: 10px;">
                      <div class="row">
                      <?php if(!isset($_GET['id'])) { ?>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="fpconprsn">Contact Person</label>
                            <input type="text" name="fpconprsn[]" id="fpconprsn" class="form-control" autocomplete="off" placeholder="Name of The Contact Person">
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="fpconnum">Contact Number</label>
                            <input type="text" name="fpconnum[]" id="fpconnum" class="form-control" autocomplete="off" placeholder="Contact Number">
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="fpemail">Email ID</label>
                            <input type="email" class="form-control" name="fpemail[]" id="fpemail" placeholder="mail@example.com" autocomplete="off">
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label for="fpdesig">Designation</label>
                            <input type="text" name="fpdesig[]" id="fpdesig" class="form-control" autocomplete="off" placeholder="Job Position">
                          </div>
                        </div>
                      <?php } ?>
                        <div class="col-lg-1">
                          <div class="form-group">
                            <label>Add</label>
                            <div id="AddC">
                              <button class="btn btn-primary" id="AddC"><strong>+</strong></button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Division for EDIT -->       
                      <?php 
                        if (isset($_GET['id'])) {
                          $ldconsqr = mysqli_query($con, "SELECT x.*,y.* FROM `tend_jvcon` x, `tend_jvcon_lead_contacts` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                          
                          $count_ldcons = mysqli_num_rows($ldconsqr);
                          
                          if($count_ldcons > 0) {
                            $x = 1;
                            while($gtldcon = mysqli_fetch_object($ldconsqr)) {
                      ?>
                      <div id="append" class="row">
                        <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="fpconprsn">Contact Person</label>
                            <input type="text" name="fpconprsn[]" id="fpconprsn" class="form-control" value="<?php echo $gtldcon->fpconprsn; ?>" autocomplete="off" placeholder="Name of The Contact Person">
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="fpconnum">Contact Number</label>
                            <input type="text" name="fpconnum[]" id="fpconnum" class="form-control" value="<?php echo $gtldcon->fpconnum; ?>" autocomplete="off" placeholder="Contact Number">
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="fpemail">Email ID</label>
                            <input type="email" class="form-control" name="fpemail[]" id="fpemail" value="<?php echo $gtldcon->fpemail; ?>" placeholder="mail@example.com" autocomplete="off">
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label for="fpdesig">Designation</label>
                            <input type="text" name="fpdesig[]" id="fpdesig" class="form-control" value="<?php echo $gtldcon->fpdesig; ?>" autocomplete="off" placeholder="Job Position">
                          </div>
                        </div>
                        <button class="btn btn-danger" id="remove_cntct" style="margin-left: 15px; margin-top: 22px;"><strong>X</strong></button>
                      </div>
                      <!-- // -->
                    <?php $x++; } } } ?>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <legend><h6><b style="color: #077d68;">Second Party</b></h6></legend>
                  <div class="col-lg-5 col-md-5">
                    <div class="form-group">
                      <label for="spname">Name</label>
                      <input type="text" name="spname" id="spname" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->spname;} ?>" placeholder="Second Party Name" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-7 col-md-7">
                    <div class="form-group">
                      <label for="spadd">Address</label>
                      <textarea class="form-control" name="spadd" id="spadd" placeholder="Address Details of The Second Party" autocomplete="off" rows="2" style="resize: none;"><?php if(isset($_GET['id'])) {echo $row->spadd;} ?></textarea>
                    </div>
                  </div>

                  <div class="col-lg-12 col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin-bottom: 20px;">
                    <legend><h6><strong>Contacts of Second Party</strong></h6></legend>
                    <div class="addSPCons" style="margin-top: 10px;">
                      <div class="row">
                      <?php if(!isset($_GET['id'])) { ?>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="spconprsn">Contact Person</label>
                            <input type="text" name="spconprsn[]" id="spconprsn" class="form-control" autocomplete="off" placeholder="Name of The Contact Person">
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="spconnum">Contact Number</label>
                            <input type="text" name="spconnum[]" id="spconnum" class="form-control" autocomplete="off" placeholder="Contact Number">
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="spemail">Email ID</label>
                            <input type="email" class="form-control" name="spemail[]" id="spemail" placeholder="mail@example.com" autocomplete="off">
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label for="spdesig">Designation</label>
                            <input type="text" name="spdesig[]" id="spdesig" class="form-control" autocomplete="off" placeholder="Job Position">
                          </div>
                        </div>
                      <?php } ?>
                        <div class="col-lg-1">
                          <div class="form-group">
                            <label>Add</label>
                            <div id="AddSPC">
                              <button class="btn btn-primary" id="AddSPC"><strong>+</strong></button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Division for EDIT -->       
                      <?php 
                        if (isset($_GET['id'])) {
                          $sconsqry = mysqli_query($con, "SELECT x.*,y.* FROM `tend_jvcon` x, `tend_jvcon_second_contacts` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                          
                          $count_scons = mysqli_num_rows($sconsqry);
                          
                          if($count_scons > 0) {
                            $x = 1;
                            while($gtscon = mysqli_fetch_object($sconsqry)) {
                      ?>
                      <div id="append2" class="row">
                        <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="spconprsn">Contact Person</label>
                            <input type="text" name="spconprsn[]" id="spconprsn" class="form-control" value="<?php echo $gtscon->spconprsn; ?>" autocomplete="off" placeholder="Name of The Contact Person">
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="spconnum">Contact Number</label>
                            <input type="text" name="spconnum[]" id="spconnum" class="form-control" value="<?php echo $gtscon->spconnum; ?>" autocomplete="off" placeholder="Contact Number">
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="spemail">Email ID</label>
                            <input type="email" class="form-control" name="spemail[]" id="spemail" value="<?php echo $gtscon->spemail; ?>" placeholder="mail@example.com" autocomplete="off">
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label for="spdesig">Designation</label>
                            <input type="text" name="spdesig[]" id="spdesig" class="form-control" value="<?php echo $gtscon->spdesig; ?>" autocomplete="off" placeholder="Job Position">
                          </div>
                        </div>
                        <button class="btn btn-danger" id="remove_spc" style="margin-left: 15px; margin-top: 22px;"><strong>X</strong></button>
                      </div>
                      <!-- // -->
                    <?php $x++; } } } ?>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <legend><h6><b style="color: #077d68;">Third Party</b></h6></legend>
                  <div class="col-lg-5 col-md-5">
                    <div class="form-group">
                      <label for="tpname">Name</label>
                      <input type="text" name="tpname" id="tpname" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->tpname;} ?>" placeholder="Third Party Name" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-7 col-md-7">
                    <div class="form-group">
                      <label for="tpadd">Address</label>
                      <textarea class="form-control" name="tpadd" id="tpadd" placeholder="Address Details of The Third Party" autocomplete="off" rows="2" style="resize: none;"><?php if(isset($_GET['id'])) {echo $row->tpadd;} ?></textarea>
                    </div>
                  </div>

                  <div class="col-lg-12 col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin-bottom: 20px;">
                    <legend><h6><strong>Contacts of Third Party</strong></h6></legend>
                    <div class="addTPConts" style="margin-top: 10px;">
                      <div class="row">
                      <?php if(!isset($_GET['id'])) { ?>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="tpconprsn">Contact Person</label>
                            <input type="text" name="tpconprsn[]" id="tpconprsn" class="form-control" autocomplete="off" placeholder="Name of The Contact Person">
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="tpconnum">Contact Number</label>
                            <input type="text" name="tpconnum[]" id="tpconnum" class="form-control" autocomplete="off" placeholder="Contact Number">
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="tpemail">Email ID</label>
                            <input type="email" class="form-control" name="tpemail[]" id="tpemail" placeholder="mail@example.com" autocomplete="off">
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label for="tpdesig">Designation</label>
                            <input type="text" name="tpdesig[]" id="tpdesig" class="form-control" autocomplete="off" placeholder="Job Position">
                          </div>
                        </div>
                      <?php } ?>  
                        <div class="col-lg-1">
                          <div class="form-group">
                            <label>Add</label>
                            <div id="AddTPC">
                              <button class="btn btn-primary" id="AddTPC"><strong>+</strong></button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Division for EDIT -->       
                      <?php 
                        if (isset($_GET['id'])) {
                          $tconsqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_jvcon` x, `tend_jvcon_third_contacts` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                          
                          $count_tcons = mysqli_num_rows($tconsqry);
                          
                          if($count_tcons > 0) {
                            $x = 1;
                            while($gttcon = mysqli_fetch_object($tconsqry)) {
                      ?>
                      <div id="append3" class="row">
                        <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="tpconprsn">Contact Person</label>
                            <input type="text" name="tpconprsn[]" id="tpconprsn" class="form-control" value="<?php echo $gttcon->tpconprsn; ?>" autocomplete="off" placeholder="Name of The Contact Person">
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="tpconnum">Contact Number</label>
                            <input type="text" name="tpconnum[]" id="tpconnum" class="form-control" value="<?php echo $gttcon->tpconnum; ?>" autocomplete="off" placeholder="Contact Number">
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="tpemail">Email ID</label>
                            <input type="email" class="form-control" name="tpemail[]" id="tpemail" value="<?php echo $gttcon->tpemail; ?>" placeholder="mail@example.com" autocomplete="off">
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label for="tpdesig">Designation</label>
                            <input type="text" name="tpdesig[]" id="tpdesig" class="form-control" value="<?php echo $gttcon->tpdesig; ?>" autocomplete="off" placeholder="Job Position">
                          </div>
                        </div>
                        <button class="btn btn-danger" id="remove_tpc" style="margin-left: 15px; margin-top: 22px;"><strong>X</strong></button>
                      </div>
                      <!-- // -->
                    <?php $x++; } } } ?>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-6 col-md-12">
                    <div class="form-group">
                      <label for="jvtnc">JV Terms & Conditions</label>
                      <textarea class="form-control" name="jvtnc" id="jvtnc" placeholder="Mention The Terms & Conditions" autocomplete="off" rows="3" style="resize: none;"><?php if (isset($_GET['id'])) {echo $row->jvtnc;} ?></textarea>
                    </div>
                  </div>
                  <div class="col-lg-6 col-md-12">
                    <div class="form-group">
                      <label for="jvpattern">Sharing Pattern of JV</label>
                      <textarea class="form-control" name="jvpattern" id="jvpattern" placeholder="Mention The Sharing Pattern of JV" autocomplete="off" rows="3" style="resize: none;"><?php if (isset($_GET['id'])) {echo $row->jvpattern;} ?></textarea>
                    </div>
                  </div>
                </div>
                
                <div class="row">
                  <legend><h6><b style="color: #077d68;">Scope of Work</b></h6></legend>
                  <div class="col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin-bottom: 20px;">
                    <div class="addScope" style="margin-top: 10px;">
                      <div class="row">
                      <?php if(!isset($_GET['id'])) { ?>   
                        <div class="col-lg-3 col-md-6">
                          <div class="form-group">
                            <label for="scopenm">Scope Name</label>
                            <input type="text" class="form-control" name="scopenm[]" id="scopenm" value="EMD Scope" readonly>
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label for="scopedtls">Scope Details</label>
                            <textarea class="form-control" name="scopedtls[]" id="scopedtls" placeholder="Describe the scopes in details" autocomplete="off" rows="2" style="resize: none;"></textarea>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-6">
                          <div class="form-group">
                            <label for="partynm">From Which Party</label>
                            <select class="form-control" name="partynm[]" id="partynm">
                              <option value="">--- Select ---</option>
                              <option value="First Party">First Party</option>
                              <option value="Second Party">Second Party</option>
                              <option value="Third Party">Third Party</option>
                            </select>
                          </div>
                        </div>
                      <?php } ?>  
                        <div class="col-lg-1">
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
                          $scpsqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_jvcon` x, `tend_jvcon_workscopes` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                          
                          $count_scps = mysqli_num_rows($scpsqry);
                          
                          if($count_scps > 0) {
                            $x = 1;
                            while($gtscp = mysqli_fetch_object($scpsqry)) {
                      ?>
                      <div id="append4" class="row">
                        <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                        <div class="col-lg-3 col-md-6">
                          <div class="form-group">
                            <label for="scopenm">Scope Name</label>
                            <input type="text" class="form-control" name="scopenm[]" id="scopenm" value="<?php if(isset($_GET['id'])) {echo $gtscp->scopenm;} ?>">
                          </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                          <div class="form-group">
                            <label for="scopedtls">Scope Details</label>
                            <textarea class="form-control" name="scopedtls[]" id="scopedtls" placeholder="Describe the scopes in details" autocomplete="off" rows="2" style="resize: none;"><?php echo $gtscp->scopedtls; ?></textarea>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-6">
                          <div class="form-group">
                            <label for="partynm">From Which Party</label>
                            <select class="form-control" name="partynm[]" id="partynm">
                              <?php
                                if (isset($_GET['id'])) {
                                  echo '<option value="'.$gtscp->partynm.'">'.$gtscp->partynm.'</option>';
                                }
                              ?>
                              <option value="">--- Select ---</option>
                              <option value="First Party">First Party</option>
                              <option value="Second Party">Second Party</option>
                              <option value="Third Party">Third Party</option>
                            </select>
                          </div>
                        </div>
                        <button class="btn btn-danger" id="remove_scp" style="margin-left: 15px; margin-top: 22px;"><strong>X</strong></button>
                      </div>
                      <!-- // -->
                    <?php $x++; } } } ?>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <legend><h6><b style="color: #077d68;">Document Sharing</b></h6></legend>
                  <div class="col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin-bottom: 20px;">
                    <div class="addDocShare" style="margin-top: 10px;">
                      <div class="row">
                      <?php if (!isset($_GET['id'])) { ?>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label for="docname">Document Name</label>
                            <input type="text" class="form-control" name="docname[]" id="docname" placeholder="Document Name" autocomplete="off">
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="docdtls">Document Details</label>
                            <textarea class="form-control" name="docdtls[]" id="docdtls" placeholder="Describe The Document details" autocomplete="off" rows="3" style="resize: none;"></textarea>
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label for="docparty">Party Name</label>
                            <select class="form-control" name="docparty[]" id="docparty">
                              <option value="">--- Select ---</option>
                              <option value="First Party">First Party</option>
                              <option value="Second Party">Second Party</option>
                              <option value="Third Party">Third Party</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label for="docshrdt">Date of Sharing</label>
                            <div class='input-group date' id='datetimepicker1'>
                              <input type='text' class="form-control" name="docshrdt[]" id="docshrdt" placeholder="yyyy-mm-dd" autocomplete="off">
                              <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar"></span>
                              </span>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label for="docupld">Upload Document</label>
                            <input type="file" class="form-control" name="docupld[]" id="docupld">
                          </div>
                        </div>
                      <?php } ?>  
                        <div class="col-lg-1">
                          <div class="form-group">
                            <label>Add</label>
                            <div id="AddDS">
                              <button class="btn btn-primary" id="AddDS"><strong>+</strong></button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Division for EDIT -->       
                      <?php 
                        if (isset($_GET['id'])) {
                          $docsqry = mysqli_query($con, "SELECT x.*,y.* FROM `tend_jvcon` x, `tend_jvcon_sharedocs` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                          
                          $count_docs = mysqli_num_rows($docsqry);
                          
                          if($count_docs > 0) {
                            $x = 1;
                            while($gtdoc = mysqli_fetch_object($docsqry)) {
                      ?>
                      <div id="append5" class="row">
                        <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label for="docname">Document Name</label>
                            <input type="text" class="form-control" name="docname[]" id="docname" value="<?php if(isset($_GET['id'])) {echo $gtdoc->docname;} ?>" placeholder="Document Name" autocomplete="off">
                          </div>
                        </div>
                        <div class="col-lg-3">
                          <div class="form-group">
                            <label for="docdtls">Document Details</label>
                            <textarea class="form-control" name="docdtls[]" id="docdtls" placeholder="Describe The Document details" autocomplete="off" rows="3" style="resize: none;"><?php if(isset($_GET['id'])) {echo $gtdoc->docdtls;} ?></textarea>
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label for="docparty">Party Name</label>
                            <select class="form-control" name="docparty[]" id="docparty">
                              <?php
                                if (isset($_GET['id'])) {
                                  echo '<option value="'.$gtdoc->docparty.'">'.$gtdoc->docparty.'</option>';
                                }
                              ?>
                              <option value="">--- Select ---</option>
                              <option value="First Party">First Party</option>
                              <option value="Second Party">Second Party</option>
                              <option value="Third Party">Third Party</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label for="docshrdt">Date of Sharing</label>
                            <div class='input-group date' id='datetimepicker1'>
                              <input type='text' class="form-control" name="docshrdt[]" id="docshrdt" placeholder="yyyy-mm-dd" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $gtdoc->docshrdt; } ?>">
                              <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar"></span>
                              </span>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-2">
                          <div class="form-group">
                            <label for="docupld">Upload Document</label>
                            <input type="text" class="form-control" name="docupld[]" id="docupld" value="<?php echo $gtdoc->docupld; ?>" readonly>
                          </div>
                        </div>
                        <button class="btn btn-danger" id="remove_ds" style="margin-left: 15px; margin-top: 22px;"><strong>X</strong></button>
                      </div>
                      <!-- // -->
                    <?php $x++; } } } ?>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="cncrnprsn">Concerned Person</label>
                      <input type="text" class="form-control" name="cncrnprsn" id="cncrnprsn" value="<?php if (isset($_GET['id'])) {echo $row->cncrnprsn;} ?>" placeholder="Name of The concerned Person" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="targetdt">Target Date</label>
                      <div class='input-group date' id='datetimepicker2'>
                        <input type='text' class="form-control" name="targetdt" id="targetdt" placeholder="yyyy-mm-dd" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->targetdt; } ?>">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="actualdt">Actual Date</label>
                      <div class='input-group date' id='datetimepicker3'>
                        <input type='text' class="form-control" name="actualdt" id="actualdt" placeholder="yyyy-mm-dd" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->actualdt; } ?>">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="jvformat">Upload JV Format</label>
                    <?php if (isset($_GET['id'])) {?>
                      <input type="text" class="form-control" name="oldjvformat" id="oldjvformat" value="<?php echo $row->jvformat; ?>" readonly>
                    <?php } ?>
                      <input type="file" class="form-control" name="jvformat" id="jvformat">
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="jvstatus">JV / Consortium Status</label>
                      <select class="form-control" name="jvstatus" id="jvstatus">
                        <?php
                          if (isset($_GET['id'])) {
                            echo '<option value="'.$row->jvstatus.'">'.$row->jvstatus.'</option>';
                          }
                        ?>
                        <option value="">--- Select ---</option>
                        <option value="In Process">In Process</option>
                        <option value="Completed">Completed</option>
                        <option value="Document Shared">Document Shared</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="moudt">MOU Date</label>
                      <div class='input-group date' id='datetimepicker4'>
                        <input type='text' class="form-control" name="moudt" id="moudt" placeholder="yyyy-mm-dd" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->moudt; } ?>">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="jvcredvpqc">JV/Consortium Credential VS PQC</label>
                      <input type="text" class="form-control" name="jvcredvpqc" id="jvcredvpqc" value="<?php if(isset($_GET['id'])) { echo $row->jvcredvpqc; } ?>" placeholder="Mention JV/Conso. Credential vs PQC" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="upldjvagrmnt">Upload JV Agreement</label>
                    <?php if (isset($_GET['id'])) {?>
                      <input type="text" class="form-control" name="oldjvagrmnt" id="oldjvagrmnt" value="<?php echo $row->upldjvagrmnt; ?>" readonly>
                    <?php } ?>
                      <input type="file" class="form-control" name="upldjvagrmnt" id="upldjvagrmnt">
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-5">
                    <div class="form-group">
                      <label for="hchoto">Hard Copy Hand Over To</label>
                      <select class="form-control" name="hchoto" id="hchoto">
                        <?php
                          if (isset($_GET['id'])) {
                            $empid = $row->hchoto;
                            $empqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$empid'");
                            $emp = mysqli_fetch_object($empqr);
                            echo '<option value="'.$emp->id.'">'.$emp->fullname.'</option>';
                          }
                        ?>
                        <option value="">--- Select ---</option>
                        <?php
                          $emps = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1'");
                          while ($fchemps = mysqli_fetch_object($emps)) {
                            echo '<option value="'.$fchemps->id.'">'.$fchemps->fullname.'</option>';
                          }
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="hndovrdt">Date of Hand Over</label>
                      <div class='input-group date' id='datetimepicker5'>
                        <input type='text' class="form-control" name="hndovrdt" id="hndovrdt" placeholder="yyyy-mm-dd" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->hndovrdt; } ?>">
                        <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
    				</fieldset>
            <!-- END OF JV DETAILS -->

            <div class="col-lg-12">
    				  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upusrsbmt"; } else { echo "usrsbmt";} ?>" id="usrsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD";} ?>" class="btn btn-success mr-2" style="float: right;">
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
