<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
  if (isset($_GET['tid'])) {
    $tid = $_GET['tid'];
    $tendernum= $_GET['tendernum'];
    $tbidqry = mysqli_query($con, "SELECT * FROM `tend_techbid` WHERE `status`='1' AND `tndrnum`='$tendernum'");
    $fthids = mysqli_fetch_object($tbidqry);
  }
  
?>
<?php
  $history="-1"; // Variable set for History back to just 1 recent page.

  if(isset($_POST['usrsbmt']) || isset($_POST['usrdrft'])) // Add query
  {
   
    $tndrnum = $fthids->tndrnum;
    $srch_id = $fthids->srch_id;
    $techbid_id = $fthids->id;
    $unique_code = $fthids->unique_code;
    $testengg =  $_SESSION['ERP_SESS_ID'];
   $cmplindt_t = date("Y-m-d", strtotime($_POST['cmplindt_t']));
   $aging =  mysqli_real_escape_string($con, $_POST['aging']);
   $treq = mysqli_real_escape_string($con, $_POST['treq']);
   $tstrq= mysqli_real_escape_string($con, $_POST['tstrq']);
   if ($tstrq == "Yes") { // For checkckbox
  $chkbx =  $_POST['chkbx'];
   }
    else {
     $chkbx = '';
  }

   $tst_price = mysqli_real_escape_string($con, $_POST['tst_price']);
     // for Drafted
   if(isset($_POST['usrdrft'])){
      $status = 6; //for Drafted Status
    } else{
      $status = 1; //for other Status
    }
   
    $created_on = date('Y-m-d H:i:s');

  
    // Main Table Insertion
    $insquery = "INSERT INTO `tend_testing` (`srch_id`,`techbid_id`,`unique_code`,`tndrnum`,`testengg`,`cmplindt_t`,`aging`,`treq`,`tstrq`,`tst_price`,`checkv`,`approval_stage`,`final_approval`,`created_on`,`status`) VALUES ('$srch_id','$techbid_id','$unique_code','$tndrnum','$testengg','$cmplindt_t','$aging','$treq','$tstrq','$tst_price','$chkbx','$status','0','$created_on','1')";
    $sql = mysqli_query($con, $insquery);
  $last_id = mysqli_insert_id($con);

    if ($sql) {
        //MNRE GUIDE LINES 

    if($_POST['mirgud_l'][0] != "") {
      $cnt = count($_POST['mirgud_l']);
    
      for($i=0; $i < $cnt; $i++) {
        
      $mirgud_l = mysqli_real_escape_string($con, $_POST['mirgud_l'] [$i]);
      
           if ($_FILES['m_uplode']['name'][$i] != "") {
          $flnm = pathinfo($_FILES['m_uplode']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['m_uplode']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["m_uplode"]["tmp_name"][$i], 'uploads/testing/mnreglin/'.$docs);
            }

            else {
              $docs = "";
            }

      $insrtqmrn = "INSERT INTO `tend_testing_mgl` (`unq_code`, `mirgud_l`, `m_uplode`, `status`) VALUES ('$unique_code', '$mirgud_l', '$docs', '1')";
       $mjsql = mysqli_query($con, $insrtqmrn);
      }
    }
    //MNRE GUIDE LINES
     //Test Report Available
      if($treq == "Yes" && $_POST['dtr'][0] != "") {
      $cnt = count($_POST['dtr']);
    
      for($i=0; $i < $cnt; $i++) {
        
      $dtr =  $_POST['dtr'][$i];
      $reqp= mysqli_real_escape_string($con, $_POST['reqp'] [$i]);

      
           if ($_FILES['requp']['name'][$i] != "") {
          $flnm = pathinfo($_FILES['requp']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['requp']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["requp"]["tmp_name"][$i], 'uploads/testing/tstreport/'.$docs);
            }

            else {
              $docs = "";
            }

      $insrtqrop = "INSERT INTO `tend_testing_t_report` (`unq_code`, `dtr`, `reqp`, `requp`, `status`) VALUES ('$unique_code', '$dtr', '$reqp', '$docs', '1')";
      
       $mjsql = mysqli_query($con, $insrtqrop);
      }
    }
 //Test Report Available
      //TESTING PRICE APPROVAL  
    if($treq== "Yes" && $_POST['mtrt'][0] != "") {
      $cnt = count($_POST['mtrt']);
    
      for($i=0; $i < $cnt; $i++) {
        
      $mtrt = mysqli_real_escape_string($con, $_POST['mtrt'] [$i]);
      $t_price= mysqli_real_escape_string($con, $_POST['t_price'] [$i]);
      $tming= mysqli_real_escape_string($con,$_POST['tming'] [$i]);
      $labt= mysqli_real_escape_string($con,$_POST['labt'] [$i]);
      $labty= mysqli_real_escape_string($con,$_POST['labty'] [$i]);
      $cntnm= mysqli_real_escape_string($con,$_POST['cntnm'] [$i]);
      $degnt= mysqli_real_escape_string($con,$_POST['degnt'] [$i]);
      $cellt= mysqli_real_escape_string($con,$_POST['cellt'] [$i]);
      $mailt= mysqli_real_escape_string($con,$_POST['mailt'] [$i]);
       
      $insrtqrop = "INSERT INTO `tend_testing_pri_aprv` (`unq_code`, `mtrt`, `t_price`, `tming`, `labt`, `labty`, `cntnm`, `degnt`, `cellt`,`mailt`, `status`) VALUES ('$unique_code', '$mtrt', '$t_price', '$tming', '$labt', '$labty', '$cntnm', '$degnt', '$cellt', '$mailt', '1')";
      //echo "INSERT INTO `tend_testing_pri_aprv` (`unq_code`, `mtrt`, `t_price`, `tming`, `labt`, `labty`, `cntnm`, `degnt`, `cellt`,`mailt`, `status`) VALUES ('$unique_code', '$mtrt', '$t_price', '$tming', '$labt', '$labty', '$cntnm', '$degnt', '$cellt', '$mailt', '1')";
       $mjsql = mysqli_query($con, $insrtqrop);
      }
    }
    //TESTING PRICE APPROVAL
    //Material Approval
     $cntmap = count($_POST['apnd']);// price bid item hidden input fields name 
    for ($i=0; $i < $cntmap; $i++) { 
      $apnd = mysqli_real_escape_string($con, $_POST['apnd'] [$i]);
      $cnt_mtrapv = $i+1;
       $tol_apgst = 'tst_tol_gst'.$cnt_mtrapv;
       $cnttolgst = count($_POST[$tol_apgst]);
        for($j=0; $j < $cnttolgst; $j++ ){
    if ($tstrq == "Yes"){
    $tst_tol_gst = mysqli_real_escape_string($con, $_POST[$tol_apgst] [$j]);
    if ($tstrq == "Yes"){
    $insap = mysqli_query($con, "INSERT INTO `tend_testing_mtrap_tol` (`unq_code`,`apnd`,`tst_tol_gst`,`status`) VALUES ('$unique_code','$apnd','$tst_tol_gst','1')");
    //echo "INSERT INTO `tend_testing_mtrap_tol` (`unq_code`,`apnd`,`tst_tol_gst`,`status`) VALUES ('$unique_code','$apnd','$tst_tol_gst','1')";
  }
  }
    }

   $no_apnd = 'mtrilap'.$cnt_mtrapv;
    $noapgst = 'tstin_gst'.$cnt_mtrapv;
    $no_apmf = 'manuf'.$cnt_mtrapv;
    $no_apup = 'qtup'.$cnt_mtrapv;
    $cntpbiap = count($_POST[$no_apnd]);
        for($k=0; $k < $cntpbiap; $k++) { 
        $mtrilap =mysqli_real_escape_string($con, $_POST[$no_apnd] [$k]);
        $tstin_gst = mysqli_real_escape_string($con, $_POST[$noapgst] [$k]);
        $manuf = mysqli_real_escape_string($con, $_POST[$no_apmf] [$k]);
       if ($_FILES[$no_apup]['name'][$k] != "") {
          $flnm = pathinfo($_FILES[$no_apup]['name'][$k], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES[$no_apup]['name'][$k], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmYhms").$k.'.'.$extn;
          $movefl = move_uploaded_file($_FILES[$no_apup]["tmp_name"][$k], 'uploads/testing/tstmtrapvl/'.$docs);
            }

            else {
              $docs = "";
            }
        //echo $project;
        if ($tstrq == "Yes"){
          $qry = mysqli_query($con, "INSERT INTO `tend_testing_maprvr` (`unq_code`,`apnd_id`,`mtrilap`,`tstin_gst`,`manuf`,`qtup`,`status`) VALUES ('$unique_code','$apnd','$mtrilap','$tstin_gst','$manuf','$docs','1')");
          
        }
     
        }
      }
    //for checkbox insert 
  if ($tstrq == "Yes"){
    $instchk = mysqli_query($con, "INSERT INTO `tend_testing_checklistap` (`tend_num`,`unq_code`,`chkbx`,`status`) VALUES ('$tndrnum','$unique_code','$chkbx','1')");
  }
    //echo "INSERT INTO `tend_testing_checklistap` (`tend_num`,`unq_code`,`chkbx`,`status`) VALUES ('$tndrnum','$unique_code','$chkbx','1')";

    // End Material Approval
    //Insertion of approval
    $apprvqr = mysqli_query($con,"SELECT * FROM `tend_approval_matrix` WHERE `aprv_form`='Testing' AND `status`='1'");
      $getemp = mysqli_fetch_object($apprvqr);
      $firstemp = $getemp->frstgemp;
      $scndemp = $getemp->scstgemp;
      $thirdemp = $getemp->thstgemp;

      for ($cn=1; $cn <= 3; $cn++) { 
        $aprvlstg = $cn;
        
        if ($cn == 1) {
          $empid = $firstemp;
        }

        else if ($cn == 2) {
          $empid = $scndemp;
        }

        else {
          $empid = $thirdemp;
        }

        $ins = mysqli_query($con, "INSERT INTO `tend_final_approval` (`tndrnum`, `fmtype`, `fmid`, `aprvlstg`, `empid`, `rjct_rsn`, `status`) VALUES ('$tndrnum','Testing', '$last_id', '$aprvlstg', '$empid', '', '0')");
      }

      // End of Approval Insertion
      if(isset($_POST['usrdrft']))
      {
       $msg = "<p style='color:#1578a5;'><strong>Tender Testing Data Has Been Drafted Successfully</strong></p>";
      }
      else{
      $msg = "<p style='color:#1578a5;'><strong>Tender Testing Data Has Been Ddded Successfully</strong></p>";
    }
      //header("Location: mngtesting.php?msg=$msg");
    }
      
    else {
      $msg = "<p style='color:#c40e0e;'><strong>Testing data can't be added or Similar data already exist</strong></p>";
    }
  }
?>

<?php

  if (isset($_POST['upusrsbmt'])|| isset($_POST['upreapply']) || isset($_POST['upusrdrft'])) // Update Query
  {
    $id=$_GET['id'];
   // $unique_code = $fthids->unique_code;
    //echo $unique_code;
    $tstqry = mysqli_query($con, "SELECT * FROM `tend_testing` WHERE `status`='1' AND `id`='$id'");
    $fthids = mysqli_fetch_object($tstqry);
    $tndrnum = $fthids->tndrnum;
    $unique_code = $fthids->unique_code;
    $cmplindt_t = date("Y-m-d", strtotime($_POST['cmplindt_t']));
   $aging =  mysqli_real_escape_string($con, $_POST['aging']);
   $treq = mysqli_real_escape_string($con, $_POST['treq']);
   $tstrq= mysqli_real_escape_string($con, $_POST['tstrq']);
   if ($tstrq == "Yes") {
  $chkbx =  $_POST['chkbx'];
   }
    else {
     $chkbx = '';
  }

   // for Drafted
   if(isset($_POST['upusrdrft'])){ 
      $status = 6; // for Drafted status
    } else{
      $status = 1; // for other status
    }
    $tst_price = mysqli_real_escape_string($con, $_POST['tst_price']);
   //$chkbx =  $_POST['chkbx'];

    $updqry = "UPDATE `tend_testing` SET `cmplindt_t`='$cmplindt_t',`aging`='$aging',`treq`='$treq',`tstrq`='$tstrq',`tst_price`='$tst_price',`checkv`='$chkbx', `approval_stage`='$status' WHERE `id`=".$id;

    $updsql = mysqli_query($con, $updqry);

    if ($updsql) {
//For MNRE GUIDE LINES
 $dltmgl = mysqli_query($con , "DELETE FROM `tend_testing_mgl` WHERE `unq_code`='$unique_code'");

   if ($_POST['mirgud_l'][0] !="")  {

       $cntmgl = count($_POST['mirgud_l']);
      
        for($i = 0; $i < $cntmgl; $i++) {
          $unique_code = $unique_code;
        $mirgud_l = mysqli_real_escape_string($con, $_POST['mirgud_l'] [$i]);
      //$mjrconpg = mysqli_real_escape_string($con, $_POST['mjrconpg'] [$i]);
      
          //$uncodemj = $_POST['unique_code'];
          if(isset($_POST['m_uplode_u'][$i])!='' && $_FILES['m_uplode']['name'][$i]== FALSE) //For File update with existing value
          {
            $docmns = $_POST['m_uplode_u'][$i]; // hidden value 
          }
          
          else {

            if($_FILES['m_uplode']['name'][$i]!='') { // for new file insert with previous data exist
              $flnm = pathinfo($_FILES['m_uplode']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['m_uplode']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docmns = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["m_uplode"]["tmp_name"][$i], 'uploads/testing/mnreglin/'.$docmns);
        
            }

            else {
              $docmns = '';
            }
          }
    
      $vndsins = mysqli_query($con, "INSERT INTO `tend_testing_mgl` (`unq_code`, `mirgud_l`, `m_uplode`, `status`) VALUES ('$unique_code', '$mirgud_l', '$docmns', '1')");
   
     
     
        }
      }

  //End Of MNRE GUIDE LINES    
  // For Test Report treq
       $dlttstrp = mysqli_query($con , "DELETE FROM `tend_testing_t_report` WHERE `unq_code`='$unique_code'");
 if ($treq == "Yes"){

   if ($_POST['dtr'][0] !="")  {

       $cnttr = count($_POST['dtr']);
      
        for($i = 0; $i < $cnttr; $i++) {
          $unique_code = $unique_code;
        $dtr =  $_POST['dtr'][$i];
        $reqp= mysqli_real_escape_string($con, $_POST['reqp'] [$i]);
      
          if(isset($_POST['requp_u'][$i])!='' && $_FILES['requp']['name'][$i]== FALSE) //For File update with existing value
          {
            $docmns = $_POST['requp_u'][$i]; // hidden value 
          }
          
          else {

            if($_FILES['requp']['name'][$i]!='') { // for new file insert with previous data exist
              $flnm = pathinfo($_FILES['requp']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['requp']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docmns = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["requp"]["tmp_name"][$i], 'uploads/testing/tstreport/'.$docmns);
        
            }

            else {
              $docmns = '';
            }
          }
    
      $vndsins = mysqli_query($con, "INSERT INTO `tend_testing_t_report` (`unq_code`, `dtr`, `reqp`, `requp`, `status`) VALUES ('$unique_code', '$dtr', '$reqp', '$docmns', '1')");
     
     
     
        }
      }
    }
   // End Test Report 
   //For Testing Price Approval
   $dlttstpa = mysqli_query($con , "DELETE FROM `tend_testing_pri_aprv` WHERE `unq_code`='$unique_code'");
 if ($tstrq == "Yes"){
   if ($_POST['mtrt'][0] !="")  {

       $cnttpra = count($_POST['mtrt']);
      
        for($i = 0; $i < $cnttpra; $i++) {
        $unique_code = $unique_code;
        $mtrt= mysqli_real_escape_string($con, $_POST['mtrt'] [$i]);
        $t_price= mysqli_real_escape_string($con, $_POST['t_price'] [$i]);
        $tming= mysqli_real_escape_string($con, $_POST['tming'] [$i]);
        $labt= mysqli_real_escape_string($con, $_POST['labt'] [$i]);
        $labty= mysqli_real_escape_string($con, $_POST['labty'] [$i]);
        $cntnm= mysqli_real_escape_string($con, $_POST['cntnm'] [$i]);
        $degnt= mysqli_real_escape_string($con, $_POST['degnt'] [$i]);
        $cellt= mysqli_real_escape_string($con, $_POST['cellt'] [$i]);
        $mailt= mysqli_real_escape_string($con, $_POST['mailt'] [$i]);
    
      $vndsins = mysqli_query($con, "INSERT INTO `tend_testing_pri_aprv` (`unq_code`, `mtrt`, `t_price`, `tming`, `labt`, `labty`, `cntnm`, `degnt`, `cellt`, `mailt`, `status`) VALUES ('$unique_code', '$mtrt', '$t_price', '$tming', '$labt', '$labty', '$cntnm', '$degnt', '$cellt', '$mailt', '1')");
     
     
     
        }
      }

}
   // End Testing Price Approval  
  //material Approval
  $dltrwqr = mysqli_query($con, "DELETE FROM `tend_testing_maprvr` WHERE `unq_code`='$unique_code'");
  $dltqrtol = mysqli_query($con, "DELETE FROM `tend_testing_mtrap_tol` WHERE `unq_code`='$unique_code'");
  $dltchkqr = mysqli_query($con, "DELETE FROM `tend_testing_checklistap` wHERE `unq_code`='$unique_code'");
  $unique_code = $unique_code;
 if ($tstrq == "Yes"){
        $cntmap = count($_POST['apnd']);// price bid item hidden input fields name 
    for ($i=0; $i < $cntmap; $i++) { 
      $apnd = mysqli_real_escape_string($con, $_POST['apnd'] [$i]);
      $cnt_mtrapv = $i+1;
       $tol_apgst = 'tst_tol_gst'.$cnt_mtrapv;
       $cnttolgst = count($_POST[$tol_apgst]);
        for($j=0; $j < $cnttolgst; $j++ ){
    
    $tst_tol_gst = mysqli_real_escape_string($con, $_POST[$tol_apgst] [$j]);
    $insap = mysqli_query($con, "INSERT INTO `tend_testing_mtrap_tol` (`unq_code`,`apnd`,`tst_tol_gst`,`status`) VALUES ('$unique_code','$apnd','$tst_tol_gst','1')");
   
    }

    $no_apndup = 'mtrilap'.$cnt_mtrapv;
    $noapgstup = 'tstin_gst'.$cnt_mtrapv;
    $no_apmfup = 'manuf'.$cnt_mtrapv;
    $no_apupupd = 'qtup'.$cnt_mtrapv;
    $no_apupupdh = 'qtup_u'.$cnt_mtrapv;
    $cntpbiap = count($_POST[$no_apndup]);
        for($k=0; $k < $cntpbiap; $k++) { 
                $mtrilap =mysqli_real_escape_string($con, $_POST[$no_apndup] [$k]);
                //echo $ptclar;
        $tstin_gst = mysqli_real_escape_string($con, $_POST[$noapgstup] [$k]);
        $manuf = mysqli_real_escape_string($con, $_POST[$no_apmfup] [$k]);

                if(isset($_POST[$no_apupupdh][$k])!='' && $_FILES[$no_apupupd]['name'][$k]== '') //For File update with existing value
          {
            $docs = $_POST[$no_apupupdh][$k]; // hidden value 
          }
          
          else{

            if($_FILES[$no_apupupd]['name'][$k]!='') { // for new file insert with previous data exist
              $flnm = pathinfo($_FILES[$no_apupupd]['name'][$k], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES[$no_apupupd]['name'][$k], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmYhms").$k.'.'.$extn;
          $movefl = move_uploaded_file($_FILES[$no_apupupd]["tmp_name"][$k], 'uploads/testing/tstmtrapvl/'.$docs);
        
            }

            else {
              $docs = '';
            }
          }

        
          $qry = mysqli_query($con, "INSERT INTO `tend_testing_maprvr` (`unq_code`,`apnd_id`,`mtrilap`,`tstin_gst`,`manuf`,`qtup`,`status`) VALUES ('$unique_code','$apnd','$mtrilap','$tstin_gst','$manuf','$docs','1')");
          
     
        }
      }
    }
    else{
       $updtst = mysqli_query($con, "UPDATE `tend_testing` SET `tst_price`='0' WHERE `id`='$id'");
    }
    //for checkbox insert 
    
    $instchk = mysqli_query($con, "INSERT INTO `tend_testing_checklistap` (`tend_num`,`unq_code`,`chkbx`,`status`) VALUES ('$tndrnum','$unique_code','$chkbx','1')");
  // End material Approval    
    //for approval
    if (isset($_POST['upreapply'])) {
        $updstg = mysqli_query($con, "UPDATE `tend_testing` SET `approval_stage`='1' WHERE `id`='$id'");
      }
    if(isset($_POST['upusrdrft'])){
       $msg = "Testing Details Drafted Successfully";
    } else{
      $msg = "Testing Details Updated Successfully";
    }
       header("Location: mngtesting.php?msg=$msg"); 
    }
    else {
      $msg = "Problem occurs during updation of Testing details";
    }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id`
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `tend_testing` x, `mstr_emp` y WHERE x.`testengg`=y.`id` AND x.`status`='1' AND x.`id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Testing : Suryam Group"; } else { echo "Add Testing : Suryam Group" ;} ?></title>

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
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
        <!--//Clock-->
        <script>

        $(document).ready(function() { 
          startclock ();
        })
        </script>
            <script type="text/javascript">
       $(document).ready(function(){
              $("#usrsbmt").click(function(){
                  //alert ("hi");
                        var checkedbx = $(".check:checked").length > 0;
                         var tstrq = $("#tstrq").val();
                        //alert('hi');
                             if (!checkedbx && tstrq=="Yes"){
                                   alert("Please check at least one checkbox in Material Approval");
                                      return false;
                                                
                                            }
                                           
                                    });
          });
    </script>
       <script type="text/javascript">
       $(document).ready(function(){
              $("#usrdrft").click(function(){
                  //alert ("hi");
                        var checkedbxd = $(".check:checked").length > 0;
                         var tstrqd = $("#tstrq").val();
                        //alert('hi');
                             if (!checkedbxd && tstrqd=="Yes"){
                                   alert("Please check at least one checkbox in Material Approval");
                                      return false;
                                                
                                            }
                                           
                                    });
          });
    </script>

<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addMgl"); //Fields wrapper
    var add_button      = $(".AddMl"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><label for="mirgud_l">MNRE Guide Lines</label><input type="text" name="mirgud_l[]" id="mirgud_l" class="form-control" value="" placeholder="MNRE Guide Lines"></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><label for="m_uplode">Uplode</label><input type="file" name="m_uplode[]" id="m_uplode" class="form-control" placeholder="Uplode"></div></div><button type="button" class="btn btn-danger btn-xs remove_mgl" style="margin-top: 22px;">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_mgl", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append').remove(); x--;
    });
  });
</script>
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addReq"); //Fields wrapper
    var add_button      = $(".AddRq"); //Add button ID
   
    var x = 1; //initlal text box count
   //var y = 10; // for datepicker x
   var z = 15; //for datepicker z
  
   
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div id="append1" class="col-lg-12" style="margin-top: 10px;" ><div class="col-lg-3 col-md-6"><div class="form-group"><label for="dtr"> Last Date Online</label><div class="input-group date" id="datetimepicker'+z+'"><input type="text" name="dtr[]" id="dtr" class="form-control" autocomplete="off" placeholder="DD-MM-YYYY"><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span></div></div></div> <div class="col-lg-3"><div class="form-group"><label for="reqp">Report</label><input type="text" name="reqp[]" id="reqp" class="form-control" placeholder="Report" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="requp">Attachment</label><input type="file" name="requp[]" id="requp" class="form-control" placeholder="Uplode" autocomplete="off"></div></div><button type="button" class="btn btn-danger remove_rq" style="margin-top: 20px;"><strong>X</strong></button></div>');
      }
      
    $('#datetimepicker'+z).datetimepicker({ format:'YYYY-MM-DD', });
       z++; 
    });

    $(wrapper).on("click",".remove_rq", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append1').remove(); x--;
    });
  });
</script>
<script>
      $(document).ready(function() {


        $("#addTprice").click(function(e){ 
                    $('#price > tbody:last-child').append(

//#work is table id whose tr should be appended.
            '<tr>'// need to change closing tag to an opening <tr> tag.
           
           +'<td><input type="text" class="form-control" name="mtrt[]" id="mtrt" placeholder="Material" style="width: 150px" autocomplete="off"></td>'
           +'<td><input type="text" class="form-control tprice" name="t_price[]" id="t_price" placeholder="Test Price" style="width: 140px" autocomplete="off" ></td>'
            +'<td><input type="text" class="form-control" name="tming[]" id="tming" placeholder="Timining" style="width: 100px" autocomplete="off"></td>'
            +'<td><input type="text" name="labt[]" id="labt" class="form-control" placeholder="Lab" style="width: 100px" autocomplete="off"></td>'
            +'<td><select name="labty[]" id="labty" class="form-control" style="width: 100px;"><option value="">--Select--</option><option value="MNRE">MNRE</option><option value="NABL">NABL</option><option value="BIS">BIS</option></select></td>'
            +'<td><input type="text" class="form-control" name="cntnm[]" id="cntnm" placeholder="Contact Name" style="width: 150px" autocomplete="off"></td>'
            +'<td><input type="text" class="form-control" name="degnt[]" id="degnt" placeholder="Designation" style="width: 100px" autocomplete="off"></td>'
            +'<td><input type="text" class="form-control" name="cellt[]" id="cellt" placeholder="Cell" style="width: 100px" autocomplete="off"></td>'
            +'<td><input type="text" class="form-control" name="mailt[]" id="mailt" placeholder="Mail" style="width: 150px" autocomplete="off"></td>'
            +'<td><button type="button" class="btn btn-danger btn-xs" id="remove_tprice"><strong>X</strong></button></td>'
            +'</tr>');

        });
  
     $("#price").on("click", "#remove_tprice", function() {
   $(this).closest("tr").remove();
    var test_price= 0;
      $(".tprice").each(function(){

              test_price += +$(this).val();
        //console.log(amt_sumwo);

          });
       $(".tst_price").val(test_price.toFixed(2));

   
});

      });
    </script>
     <script>
      $(document).ready(function() {
        var max_fields = 10;
    var x = 1;
       var a = 1;
        $("#addMA").click(function(e){ 
         if(a < max_fields){ 
       a++;
        //alert('hi');
                    $('#m_approval > tbody:last-child').append(
             
        
//#m_approval is table id whose tr should be appended.
            '<tr>'// need to change closing tag to an opening <tr> tag.
            +'<td><input type="text" class="form-control" name="mtrilap1[]" id="mtrilap" placeholder="Material" autocomplete="off"></td>'
            +'<td><input type="text" class="form-control tgst" name="tstin_gst1[]" id="tstin_gst" placeholder="Test INC GST" autocomplete="off" ></td>'
            +'<td><input type="text" class="form-control" name="manuf1[]" id="manuf" placeholder="Manufacture" autocomplete="off" ></td>'
            +'<td><input type="file" name="qtup1[]" id="qtup" class="form-control" placeholder="Quote/SPE" autocomplete="off"></td>'
            +'<td><button type="button" class="btn btn-danger btn-xs" id="rmv_firsta"><strong>X</strong></button></td>'
            +'</tr>');  
      
     }
        });
    
  
     $("#m_approval").on("click", "#rmv_firsta", function() {
   $(this).closest("tr").remove(); a--;
     var test_gst= 0;
      $(".tgst").each(function(){

              test_gst += +$(this).val();
        //console.log(amt_sumwo);

          });
       $(".tst_tol_gst1").val(test_gst.toFixed(2));


});

      });
    </script>
    <?php if (!isset($_GET['id'])) { ?> 
    <script>
      $(document).ready(function() {
        var max_formfields = 5; 
        var wrapper = $("#addMtrA"); 
        var add_button = $("#addMapvl"); 
        
        var x = 1; 
        var a= 20;
        //alert(a);
    
        $(add_button).click(function(e){ 
          if(x < max_formfields){ 
            x++; 
            //alert(x);

            $(wrapper).append('<div id="append4"><div class="panel panel-default"><div class="panel-body"><div id="newAdd"><div class="table-responsive"><input type="hidden" name="apnd[]" id="apnd" value="'+x+'"><input type="checkbox" id="chkbx" name="chkbx" class="check" value="'+x+'"><table id="m_approval'+a+'" data-id="'+a+'" class="table table-striped table-bordered table-hover"><thead><tr><th>Material</th><th>Test INC GST</th> <th>Manufacture</th><th>Quote/SPE</th><th style="text-align: center;"><i class="fa fa-gear" style="font-size:24px"></i></th></tr></thead><tbody><tr><td><input type="text" class="form-control" name="mtrilap'+x+'[]" id="mtrilap" placeholder="Material" autocomplete="off"></td><td><input type="text" class="form-control tgst'+x+'" name="tstin_gst'+x+'[]" id="tstin_gst" placeholder="Test INC GST" autocomplete="off" onkeyup="getMapv('+x+');"></td><td><input type="text" class="form-control" name="manuf'+x+'[]" id="manuf" placeholder="Manufacture" autocomplete="off"></td><td><input type="file" class="form-control" name="qtup'+x+'[]" id="qtup" autocomplete="off"></td><td><div class="form-group"><div><button type="button" class="btn btn-primary btn-xs" id="addMA'+a+'" data-id="'+x+'"><strong>+</strong></button></div></div></td></tr></tbody></table></div></div><div class="abcTable" style="margin-left: 5px; margin-right: 5px;"><table class="table table-striped table-bordered table-hover table-responsive"><thead><tr><th style="color: #af230cf2; width: 21%;">Total</th><th style="color: #af230cf2;"><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" class="form-control tst_tol_gst'+x+'" name="tst_tol_gst'+x+'[]" id="tst_tol_gst" placeholder="Total GST" value="" readonly></div></th><th style="width:57%;"></th></tr></thead></table></div></div></div><button type="button" class="btn btn-danger" id="rmv_tbl"><strong>X</strong></button></div>');

  

 
  //  $(document).on("keyup ", "input[type='text']",  function() {
   
  //   getMapv(x);
  // });
      

                var max_fields = 10;
                
            var dataId = $("#m_approval"+a).attr("data-id");
            //alert(dataId);
      
               $("#addMA"+dataId).click(function(e){ 
                //alert('hi');
              
                var rid = $(this).attr("data-id");
                ///alert(rid);
                    $('#m_approval'+dataId+' > tbody:last-child').append(
                    
     // 2table id whose tr should be appended.
            '<tr>'// need to change closing tag to an opening <tr> tag.
          
            +'<td><input type="text" class="form-control" name="mtrilap'+rid+'[]" id="mtrilap" placeholder="Material" autocomplete="off"></td>'
            +'<td><input type="text" class="form-control tgst'+rid+'" name="tstin_gst'+rid+'[]" id="tstin_gst" placeholder="Test INC GST" autocomplete="off" onkeyup="getMapv('+rid+');"></td>'
            +'<td><input type="text" class="form-control" name="manuf'+rid+'[]" id="manuf" placeholder="Manufacture" autocomplete="off" ></td>'
            +'<td><input type="file" class="form-control" name="qtup'+rid+'[]" id="qtup"  autocomplete="off" ></td>'
            +'<td><button type="button" class="btn btn-danger btn-xs" id="rmv_mtap" data-id="'+rid+'" ><strong>X</strong></button></td>'
            +'</tr>');

        });
  
                  $("#m_approval"+dataId).on("click", "#rmv_mtap", function() {
                    
                    //alert('hi');
                    var rid = $(this).attr("data-id");
                    
                $(this).closest("tr").remove();
       // for calculation removal part
   getMapv(rid);


});
               
   a++;
   //alert(a);
        
          }
       
        });
  $(wrapper).on("click","#rmv_tbl", function(e){ //user click on remove text
          $(this).parent('#append4').remove(); x--;
        });
      });

 
    </script>
  <?php } else {
  
    $id_tid = $_GET['id'];
     $gtstgqr = mysqli_query($con, "SELECT DISTINCT y.`apnd_id` FROM `tend_testing_maprvr` y, `tend_testing` x WHERE x.`unique_code` = y.`unq_code` AND x.`id`='$id_tid'");

     $cnt_rows = mysqli_num_rows($gtstgqr);

  
   ?>
 <script>
      $(document).ready(function() {
        var max_formfields = 5; 
        var wrapper = $("#addMtrA"); 
        var add_button = $("#addMapvl"); 
        
        var x = <?php echo $cnt_rows; ?>; 
        //alert(x);
        var a= 20;
    
        $(add_button).click(function(e){ 
          if(x < max_formfields){ 
            x++; 
           // alert(x);

            $(wrapper).append('<div id="append4"><div class="panel panel-default"><div class="panel-body"><div id="newAdd"><div class="table-responsive"><input type="hidden" name="apnd[]" id="apnd" value="'+x+'"><input type="checkbox" id="chkbx" name="chkbx" class="check" value="'+x+'"><table id="m_approval'+a+'" data-id="'+a+'" class="table table-striped table-bordered table-hover"><thead><tr><th>Material</th><th>Test INC GST</th> <th>Manufacture</th><th>Quote/SPE</th><th style="text-align: center;"><i class="fa fa-gear" style="font-size:24px"></i></th></tr></thead><tbody><tr><td><input type="text" class="form-control" name="mtrilap'+x+'[]" id="mtrilap" placeholder="Material" autocomplete="off"></td><td><input type="text" class="form-control tgst'+x+'" name="tstin_gst'+x+'[]" id="tstin_gst" placeholder="Test INC GST" autocomplete="off" ></td><td><input type="text" class="form-control" name="manuf'+x+'[]" id="manuf" placeholder="Manufacture" autocomplete="off"></td><td><input type="file" class="form-control" name="qtup'+x+'[]" id="qtup" autocomplete="off"></td><td><div class="form-group"><div><button type="button" class="btn btn-primary btn-xs" id="addMA'+a+'" data-id="'+x+'" data-pid= "'+a+'"><strong>+</strong></button></div></div></td></tr></tbody></table></div></div><div class="abcTable" style="margin-left: 5px; margin-right: 5px;"><table class="table table-striped table-bordered table-hover table-responsive"><thead><tr><th style="color: #af230cf2; width: 10%;">Total</th><th style="color: #af230cf2;"><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" class="form-control tst_tol_gst'+x+'" name="tst_tol_gst'+x+'[]" id="tst_tol_gst" placeholder="Total GST" value=""></div></th></tr></thead></table></div></div></div><button type="button" class="btn btn-danger" id="rmv_tbl"><strong>X</strong></button></div>');


  
     $(document).on("keyup blur change ", "input[type='text']",  function() {
    //alert(hi);
  geteMapvl(x);

  });
            
                   //var max_fields = 10;
                
            var dataId = $("#m_approval"+a).attr("data-id");
            //alert(dataId);
      
               $("#addMA"+dataId).click(function(e){ 
                //alert('hi');
               var dataId =$(this).attr("data-pid");
                var x = $(this).attr('data-id');
                
                    $('#m_approval'+dataId+' > tbody:last-child').append(
                    
     // 2table id whose tr should be appended.
            '<tr>'// need to change closing tag to an opening <tr> tag.
          
            +'<td><input type="text" class="form-control" name="mtrilap'+x+'[]" id="mtrilap" placeholder="Material" autocomplete="off"></td>'
            +'<td><input type="text" class="form-control tgst'+x+'" name="tstin_gst'+x+'[]" id="tstin_gst" placeholder="Test INC GST"  autocomplete="off" ></td>'
            +'<td><input type="text" class="form-control" name="manuf'+x+'[]" id="manuf" placeholder="Manufacture" autocomplete="off" ></td>'
            +'<td><input type="file" class="form-control" name="qtup'+x+'[]" id="qtup"  autocomplete="off" ></td>'
            +'<td><button type="button" class="btn btn-danger btn-xs" id="rmv_mtap" ><strong>X</strong></button></td>'
            +'</tr>');

        });
                  $("#m_approval"+dataId).on("click", "#rmv_mtap", function() {
                    //alert('hi');
                $(this).closest("tr").remove();
             //geteMapvl(str);
     //alert('hi');

});
               
   a++;
        
          }
       
        });
  $(wrapper).on("click","#rmv_tbl", function(e){ //user click on remove text
          $(this).parent('#append4').remove(); x--;
        });
      });

 
    </script>
 <script>
      $(document).ready(function() {
       // var max_fields = 10;
          var a = 60;
          var as = 1;
    
        $(".apdrow").click(function(e){ 
        // if(a < max_fields){ 
       //a++;
        var dataId =$(this).attr("data-pid");
                var lt= $(this).attr('data-id');
    
            $('#m_approval'+dataId+' > tbody:last-child').append(
                   
        
//#pricebidi is table id whose tr should be appended.
            '<tr>'// need to change closing tag to an opening <tr> tag.
             +'<td><input type="text" class="form-control" name="mtrilap'+lt+'[]" id="mtrilap" placeholder="Material" autocomplete="off"></td>'
            +'<td><input type="text" class="form-control tgst'+lt+'" name="tstin_gst'+lt+'[]" id="tstin_gst" placeholder="Test INC GST" onkeyup="geteMapvl('+lt+');" autocomplete="off" ></td>'
            +'<td><input type="text" class="form-control" name="manuf'+lt+'[]" id="manuf" placeholder="Manufacture" autocomplete="off" ></td>'
            +'<td><input type="file" class="form-control" name="qtup'+lt+'[]" id="qtup"  autocomplete="off" ></td>'
            +'<td><button type="button" class="btn btn-danger btn-xs" id="rmv_mtap" data-id="'+lt+'"><strong>X</strong></button></td>'
            +'</tr>');  
      lt++;
       //alert ('hi');
     //}
      });
     
     $(wrapper).on("click", "#rmv_mtap", function() {
      //alert('hi');
   $(this).closest("tr").remove(); 
    var dataId =$(this).attr("data-pid");
     var lt= $(this).attr('data-id');
    
      //geteMapvl(str); 
    var test_egst = 0;
      //var y= str;
      //alert(y);
       $(".tgst"+lt).each(function(){

              test_egst += +$(this).val();
       // console.log(test_egst);

          });
       $(".tst_tol_gst"+lt).val(test_egst.toFixed(2));
});
      $(wrapper).on("click","#rmv_tbl", function(e){ //user click on remove text
          $(this).parent('#append4').remove(); lt--;
        });

      a++;
      //alert(a);

      });
    </script>

  <?php } ?>
  <!-- Script for DateTimepickers -->
<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2,#datetimepicker3').datetimepicker({
      format:'YYYY-MM-DD',
    });
  });
</script>
<!-- End of Script for DateTimepickers -->
 <script>
  function dayD()
 {
 //alert("hi");
   var iTime = document.getElementById('asgntd').value;// Assign Date
   //alert(iTime);
   var oTime = document.getElementById('cmplindt_t').value;// Completion Date
   //alert(oTime);

     let inTime = moment(iTime, 'YYYY-MM-DD');
    let outTime = moment(oTime, 'YYYY-MM-DD');
   let duration = moment.duration(outTime.diff(inTime));
   //alert(duration);
 
//document.writeln("Time difference: ", duration.format("d [days], h [hrs], m [min]"));

     let diff = duration.format("M [months] d [days]");
   

    document.getElementById('aging').value = diff;

// alert(diff);
}
</script>
<!-- End Of Ageing -->
<!--For Test Report Available or not -->
<script type="text/javascript">
  function display() {
    y = $('#treq').val();
    if(y == 'Yes')
    {
      $('#req').show();
    }else{
      $('#req').hide();
    }
  }
</script>

<?php if (isset($_GET['id'])) { ?>
  <script type="text/javascript">
    $(document).ready(function(){
      display(); //view for update page
       $("#treq").change(function(){
        display();
      });
    });
  </script>
<?php } else { ?>
<script>
  $(document).ready(function(){
    $('#req').hide();
    $("#treq").change(function(){
      display();
    });
  });
</script>
<?php } ?>
<!--End of Test Report Available or not -->
<!--For Testing required or not ? -->
<script type="text/javascript">
  function displayOne() {
    z = $('#tstrq').val();
    if(z == 'Yes')
    {
      $('#hi').show();
    }else{
      $('#hi').hide();
    }
  }
</script>

<?php if (isset($_GET['id'])) { ?>
  <script type="text/javascript">
    $(document).ready(function(){
      displayOne(); //view for update page
       $("#tstrq").change(function(){
        displayOne();
      });
    });
  </script>
<?php } else { ?>
<script>
  $(document).ready(function(){
    $('#hi').hide();
    $("#tstrq").change(function(){
      displayOne();
    });
  });
</script>
<?php } ?>
<!--End Testing required or not ? -->
<!-- Start Of calculation Testing Price Approval -->
<script type="text/javascript">
   $(document).on("keyup blur change ", "input[type='text'], select",  function() {
    var test_price= 0;
      $(".tprice").each(function(){

              test_price += +$(this).val();
        //console.log(amt_sumwo);

          });
       $(".tst_price").val(test_price.toFixed(2));

   });
</script>
<!-- End of calculation Testing Price Approval -->
<script>
$(document).on('click', ".check", function() {
 
  if ($(this).prop("checked")) {
    
    $('.check').prop("checked", false);
    $(this).prop("checked", true);
    var val=$(this).val();
  //for total
 
  } else {
     $('.check').prop("checked", false);
  }
});
</script>
<!-- start of calculation Material Approval -->
<?php if (!isset($_GET['id'])) { ?>

<script type="text/javascript">
   $(document).on("keyup blur change ", "input[type='text'], select",  function() {
    var test_gst= 0;
      $(".tgst").each(function(){

              test_gst += +$(this).val();
      

          });
       $(".tst_tol_gst1").val(test_gst.toFixed(2));

   });

</script>
<!-- Start of appand Material Approval calculation -->
<script type="text/javascript">
  function getMapv(x){
     var test_gst= 0;
      $(".tgst"+x).each(function(){

              test_gst += +$(this).val();
       

          });
       $(".tst_tol_gst"+x).val(test_gst.toFixed(2));

  }
//geteMapvl(x);
</script>
<?php } else { ?>
  <script type="text/javascript">
   
    function geteMapvl(x){
       
      var test_egst = 0;

       $(".tgst"+x).each(function(){

              test_egst += +$(this).val();
        //console.log(test_egst);

          });
       $(".tst_tol_gst"+x).val(test_egst);
    }
  </script>

<?php } ?>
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
                  <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['id'])) { echo "Update Testing Details"; } else { echo "Add Testing Details" ;} ?></h3>
                </div>
                <!-- /.col-lg-12 -->
              </div>
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
                <span style="float:right;">
                  <a href="mngtesting.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                </span>
                 <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                
          <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
          
          <!-- Reject Section -->
        <?php
          if (isset($_GET['id']) && $row->approval_stage == 0) {
            $tstid = $_GET['id'];
            $fapqr = mysqli_query($con, "SELECT `rjct_rsn` FROM `tend_final_approval` WHERE `fmtype`='Testing' AND `fmid`='$tstid' ORDER BY `rjct_on` DESC limit 1");
            $fthrsn = mysqli_fetch_object($fapqr);
        ?>
          <fieldset style="margin-left: 10px;">
            <legend><h5><b style="color: #752c2c;">Reject Reason:</b></h5></legend>
            <div class="col-lg-12">
              <div class="col-lg-12">
                <div class="form-group">
                  <label for="rjctn">Reason of Tender Rejection</label>
                  <textarea class="form-control" name="rjctn" id="rjctn" rows="3" placeholder="Reason of Tender Rejection" autocomplete="off" style="resize: none;border: 3px solid red;"><?php if(isset($_GET['id'])) { echo $fthrsn->rjct_rsn; } ?></textarea>
                </div>
              </div>
            </div>
          </fieldset>
        <?php } ?>
          <!-- End of Reject Section -->
            <!-- START OF TENDER DETAILS -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Tender Details:</b></h5></legend>
              <?php
                if (isset($_GET['id'])) {
                  $tndrdtls = mysqli_query($con, "SELECT x.*,y.*,z.*,a.*,b.`organisation` FROM `tend_testing` x, `tend_searching` y, `tend_techbid` z, `tend_approve_tenders` a, `prj_organisation` b WHERE x.`tndrnum`=y.`tndrnum` AND x.`tndrnum`=z.`tndrnum` AND x.`tndrnum`=a.`tend_num` AND z.`bidcmpny`=b.`id` AND x.`id`=".$_GET['id']."");
                  $fthdtls = mysqli_fetch_object($tndrdtls);
                } else{
                   $id = $_GET['tid'];
                  $tndadt = mysqli_query($con,"SELECT y.*,z.*,a.*,d.`organisation` FROM `tend_techbid` y, `tend_approve_tenders` z, `tend_searching` a,`prj_organisation` d  WHERE z.`tend_num`=y.`tndrnum` AND z.`tend_num`=a.`tndrnum` AND y.`bidcmpny`=d.`id` AND z.`id`=".$id);
                  $fthtst = mysqli_fetch_object($tndadt);
                } 
              ?>
              <div class="col-lg-12">
                <div class="row">
                  <div class="col-lg-12 col-md-12">
                    <div class="form-group">
                      <label for="tndrname">Tender Name</label>
                      <textarea class="form-control" name="tndrname" id="tndrname" rows="3" placeholder="Name of The Tender" style="resize: none;" readonly><?php if (isset($_GET['id'])) {echo $fthdtls->tndrname;}else{ echo $fthtst->tndrname; } ?></textarea>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="onsubdt">Submission Last Date (Online)</label>
                      <input type="text" name="onsubdt" id="onsubdt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $fthdtls->onsubdt;}else { echo $fthtst->onlstdt;}?>" placeholder="yyyy-mm-dd" readonly>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="offsubdt">Submission Last Date (Offline)</label>
                      <input type="text" name="offsubdt" id="offsubdt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $fthdtls->offsubdt;} else{echo $fthtst->offlstdt;} ?>" placeholder="yyyy-mm-dd" readonly>
                    </div>
                  </div>
                    <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="tbidnm">Bidder Name</label>
                      <input type="text" name="tbidnm" id="tbidnm" class="form-control" value="<?php if(isset($_GET['id'])) {echo $fthdtls->organisation;} else{echo $fthtst->organisation;} ?>" readonly>
                    </div>
                  </div>
                    <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="tsteng">Testing Engineer</label>
                      <input type="text" name="tsteng" id="tsteng" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->fullname;} else {echo $_SESSION['ERP_SESS_FULLNAME'];} ?>" readonly>
                    </div>
                  </div>
                </div>
                 <div class="row">
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="asgntd">Assign Date</label>
                      <input type="text" name="asgntd" id="asgntd" class="form-control" value="<?php if(isset($_GET['id'])) {echo $fthdtls->assign_date;}else { echo $fthtst->assign_date;}?>" placeholder="yyyy-mm-dd" readonly>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="trg_dt_t">Target Date</label>
                      <input type="text" name="trg_dt_t" id="trg_dt_t" class="form-control" value="<?php if(isset($_GET['id'])) {echo $fthdtls->trgtst_date;} else{echo $fthtst->trgtst_date;} ?>" placeholder="yyyy-mm-dd" readonly>
                    </div>
                  </div>
                    <div class="col-lg-3">
                     <div class="form-group">
                       <label for="cmplindt_t">Completion Date</label>
                       <div class='input-group date' id='datetimepicker1'>
                        <input type="text" class="form-control" name="cmplindt_t" id="cmplindt_t" value="<?php if(isset($_GET['id'])) {echo $fthdtls->cmplindt_t;} ?>"  placeholder="YYYY-MM-DD" onblur="dayD();" required>
                         <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                     </span>
                  </div>
                </div>
               </div>
                    <div class="col-lg-3 col-md-6">
                    <div class="form-group">
                      <label for="aging">Ageing</label>
                      <input type="text" name="aging" id="aging" class="form-control" value="<?php if(isset($_GET['id'])) {echo $fthdtls->aging;} ?>" readonly>
                    </div>
                  </div>
                </div>
                <div class="row addMgl">
                   <?php if (!isset($_GET['id'])) {  ?> 
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="mirgud_l">MNRE Guide Lines</label>
                      <input type="text" name="mirgud_l[]" id="mirgud_l" class="form-control" placeholder="MNRE Guide Lines" autocomplete="off">
                    </div>
                  </div>
                   <div class="col-lg-4">
                    <div class="form-group">
                      <label for="m_uplode">Uplode</label>
                      <input type="file" name="m_uplode[]" id="m_uplode" class="form-control" placeholder="Uplode" autocomplete="off">
                    </div>
                  </div>
                  <?php } ?>
                  <div class="col-lg-4">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddMl">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddMl" id="add">＋</a>
                      </div>
                   </div>
                </div> 
                <?php
                if(isset($_GET['id'])){
                       $mrngqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_testing` x, `tend_testing_mgl` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                            
                            $count_mrn = mysqli_num_rows($mrngqry);
                            
                            if($count_mrn > 0) {
                              $x = 1;
                              while($gtmrn=mysqli_fetch_object($mrngqry)) {

                ?>

            <div id="append" class="col-lg-12">
              <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
              <div class="col-lg-4">
                    <div class="form-group">
                      <label for="mirgud_l">Minar Guide Line</label>
                      <input type="text" name="mirgud_l[]" id="mirgud_l" class="form-control" value="<?php echo $gtmrn->mirgud_l;  ?>" placeholder="Minar Guide Line" autocomplete="off">
                    </div>
                  </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label for="m_uplode">Uplode</label>
                  <?php 
                        if (isset($_GET['id'])) {
                          if($gtmrn->m_uplode !='') { 
                  ?>
                 <input type="text" class="form-control" name="oldm_uplode[]" id="oldm_uplode" value="<?php echo $gtmrn->m_uplode; ?>" readonly>
                  <input type="hidden" class="form-control" name="m_uplode_u[]" value="<?php echo $gtmrn->m_uplode; ?>">
                      <?php } else { ?>
                <input type="hidden" class="form-control" name="m_uplode_u[]"  value="">
                      <?php } } ?>
          
                  <input type="file" class="form-control" name="m_uplode[]" id="m_uplode"  autocomplete="off">          
             </div>        
            </div>
           
             <button type="button" class="btn btn-danger btn-xs remove_mgl" style="margin-top: 22px;"><strong>X</strong></button>
                </div> 
            <?php $x++; } } else { ?>
             <div id="append" class="col-lg-12">
          
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="mirgud_l">Minar Guide Line</label>
                      <input type="text" name="mirgud_l[]" id="mirgud_l" class="form-control" placeholder="Minar Guide Line" autocomplete="off">
                    </div>
                  </div>
                   <div class="col-lg-4">
                    <div class="form-group">
                      <label for="m_uplode">Uplode</label>
                      <input type="file" name="m_uplode[]" id="m_uplode" class="form-control" placeholder="Uplode" autocomplete="off">
                    </div>
                  </div>
                 
                </div>
              <?php } } ?>

                </div>
              </div>
            </fieldset>
            <!-- END OF TENDER DETAILS -->
            <fieldset style="margin-left: 10px;">
              <div class="col-lg-12">
                <div class="row">
                  <div class="col-lg-3">
                    <div class="form-group">
                    <label for="treq">Test Report Available or Not</label>
                    <select name="treq" id="treq" class="form-control" autocomplete="off">
                      <?php
                      if (isset($_GET['id'])) {
                        if($row->treq !=''){
                        echo '<option value="'. $row->treq . '">' . $row->treq .'</option>';
                       }
                      }
                    ?>
                     <option value="">--- Select ---</option>
                      <option value="Yes">Yes</option>
                      <option value="No">No</option>
                    </select>
                    </div>
                  </div>
                </div>
                <div id ="req">
                <div class="row addReq">
                  <?php if (!isset($_GET['id'])) {  ?>
                 <div class="col-lg-3 col-md-6">
                   <div class="form-group">
                    <label for="dtr">Date</label>
                    <div class='input-group date' id='datetimepicker3'>
                     <input type="text" name="dtr[]" id="dtr" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                    </div>
                  </div>
                </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="reqp">Report</label>
                       <input type="text" name="reqp[]" id="reqp" class="form-control" placeholder="Report" autocomplete="off">
                    </div>
                    
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                       <label for="requp">Attachment</label>
                    <input type="file" name="requp[]" id="requp" class="form-control" placeholder="Uplode" autocomplete="off">
                    </div>
                  </div>
                <?php } ?>
                <div class="col-lg-3">
                    <div class="form-group">
                     <label>Add</label>
                      <div id="AddRq">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddRq" id="add">＋</a>
                      </div>
                   </div>
                </div>
                <?php 
                  if(isset($_GET['id'])){
                       $troqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_testing` x, `tend_testing_t_report` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                            
                            $count_tstrp = mysqli_num_rows($troqry);
                            
                            if($count_tstrp > 0) {
                              $x = 1;
                              while($gttrept=mysqli_fetch_object($troqry)) {



                ?>
                <div id="append1" class="col-lg-12">
                  <div class="col-lg-3">
                    <div class="form-group">
                       <label for="dtr">Date</label>
                        <div class='input-group date' id='datetimepicker3'>
                         <input type="text" name="dtr[]" id="dtr" class="form-control" placeholder="YYYY-MM-DD" value="<?php echo $gttrept->dtr; ?>" autocomplete="off">
                          <span class="input-group-addon">
                         <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                    </div>
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="reqp">Report</label>
                       <input type="text" name="reqp[]" id="reqp" class="form-control" placeholder="Report" value="<?php echo
                       $gttrept->reqp; ?>" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="requp">Attachment</label>
                      <?php if(isset($_GET['id'])) {
                          if($gttrept->requp !='') {
                       ?>
                       <input type="text" class="form-control" name="oldrequp[]" id="oldrequp" value="<?php echo $gttrept->requp; ?>" readonly>
                       <input type="hidden" class="form-control" name="requp_u[]" value="<?php echo $gttrept->requp; ?>">
                     <?php } else { ?>
                        <input type="hidden" class="form-control" name="requp_u[]" value="">
                     <?php } } ?>
                     <input type="file" class="form-control" name="requp[]" id="requp" autocomplete="off">
                    </div>
                  </div>
                  <button type="button" class="btn btn-danger btn-xs remove_rq" style="margin-top: 22px;"><strong>X</strong></button>
                </div>
                <?php $x++; } } else { ?>
                  <div id="append1" class="col-lg-12">
                  <div class="col-lg-3 col-md-6">
                   <div class="form-group">
                    <label for="dtr">Date</label>
                    <div class='input-group date' id='datetimepicker3'>
                     <input type="text" name="dtr[]" id="dtr" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                    </div>
                  </div>
                </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="reqp">Report</label>
                       <input type="text" name="reqp[]" id="reqp" class="form-control" placeholder="Report" autocomplete="off">
                    </div>
                    
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                       <label for="requp">Attachment</label>
                    <input type="file" name="requp[]" id="requp" class="form-control" placeholder="Uplode" autocomplete="off">
                    </div>
                  </div>
              </div>
              <?php } } ?>
                </div>
              </div>

           <!--   <div class="row">
                  <div class="col-lg-3">
                    <div class="form-group">
                    <label for="treq">Test Required or Not</label>
                    <select name="treq" id="treq" class="form-control" autocomplete="off">
                     <option value="">--- Select ---</option>
                      <option value="Yes">Yes</option>
                      <option value="No">No</option>
                    </select>
                    </div>
                  </div>
                </div>
              </div> -->

            </fieldset>
            <fieldset style="margin-left: 10px;">
              <div class="col-lg-12">
              <div class="row">
                  <div class="col-lg-3">
                    <div class="form-group">
                    <label for="tstrq">Test Required or Not</label>
                    <select name="tstrq" id="tstrq" class="form-control" autocomplete="off">
                        <?php
                      if (isset($_GET['id'])) {
                        if($row->tstrq !=''){
                        echo '<option value="'. $row->tstrq . '">' . $row->tstrq .'</option>';
                       }
                      }
                    ?>
                     <option value="">--- Select ---</option>
                      <option value="Yes">Yes</option>
                      <option value="No">No</option>
                    </select>
                    </div>
                  </div>
                </div>

                 <div id="hi" class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <!-- .panel-heading -->
                            <div class="panel-body">
                                <div class="panel-group" id="accordion">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">Testing Price Approval</a>
                                            </h4>
                                        </div>
                                        <div id="collapseOne" class="panel-collapse collapse">
                                            <div class="panel-body">
                                                            <fieldset>
          <legend><h5><b style="color: #752c2c;">Testing Price Approval:</b></h5></legend>
               <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                  
                            <div class="panel-body">
                               <div class="TstApp" style="overflow-X:auto;">
                                    <table id="price" class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>Material</th>
                                                <th>Test Price</th>
                                                <th>Timining</th>
                                                <th>Lab</th>
                                                <th>Lab Test</th>
                                                <th>Contact Name</th>
                                                <th>Designation</th>
                                                <th>Cell</th>
                                                <th>Mail</th>
                                                <th style="text-align: center;"><i class="fa fa-gear" style="font-size:24px"></i></th>
                        
                                            </tr>
                                        </thead>
                                        <tbody>
                      <?php if (!isset($_GET['id'])) { ?>
                         <tr>
                            <td><input type="text" class="form-control" name="mtrt[]" id="mtrt" placeholder="Material" style="width: 150px" autocomplete="off"></td>
                            <td><input type="text" class="form-control tprice" name="t_price[]" id="t_price" placeholder="Test Price" style="width: 140px" autocomplete="off" ></td>
                            <td><input type="text" class="form-control" name="tming[]" id="tming" placeholder="Timining" style="width: 100px" autocomplete="off"></td>
                             <td> 
                              <input type="text" name="labt[]" id="labt" class="form-control" placeholder="Lab" style="width: 100px" autocomplete="off">
                              </td>
                           <td>
                          <select name="labty[]" id="labty" class="form-control" style="width: 100px;">
                           <option value="">--Select--</option>
                           <option value="MNRE">MNRE</option>
                           <option value="NABL">NABL</option>
                           <option value="BIS">BIS</option> 
                          </select>
                        </td>
                     <td><input type="text" class="form-control" name="cntnm[]" id="cntnm" placeholder="Contact Name" style="width: 150px" autocomplete="off"></td>
                    <td><input type="text" class="form-control" name="degnt[]" id="degnt" placeholder="Designation" style="width: 100px" autocomplete="off"></td>
                    <td><input type="text" class="form-control" name="cellt[]" id="cellt" placeholder="Cell" style="width: 100px" autocomplete="off"></td>
                    <td>          
                      <input type="text" class="form-control" name="mailt[]" id="mailt" placeholder="Mail" style="width: 150px" autocomplete="off">
                    </td>
              
                    <td> <div class="form-group">
                                  <div>
                                    <button type="button" class="btn btn-primary btn-xs" id="addTprice"><strong>+</strong></button>
                                  </div>
                                </div> </td>
               
                                            </tr>
                                            
                                           <?php } ?> 
                                       
              
                                <?php
                if(isset($_GET['id'])){
                          $tprcqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_testing` x, `tend_testing_pri_aprv` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                          
                          $cnt_tstp = mysqli_num_rows($tprcqry);
                          
                          if($cnt_tstp > 0) {
                            $x = 0;
                            while($gttstp = mysqli_fetch_object($tprcqry)) {
                              $x++;
                              ?>
                
                    
                                <tr>
                      
                            <td><input type="text" class="form-control" name="mtrt[]" id="mtrt" placeholder="Particulars" value= "<?php echo $gttstp->mtrt; ?>" style="width: 150px" autocomplete="off" ></td>
                            <td><input type="text" class="form-control tprice" name="t_price[]" id="t_price" placeholder="Quantity" value= "<?php echo $gttstp->t_price; ?>" style="width: 140px" autocomplete="off" ></td>
                            <td><input type="text" class="form-control" name="tming[]" id="tming" placeholder="UMO" style="width: 100px" value= "<?php echo $gttstp->tming; ?>" autocomplete="off"  ></td>
                            <td> 
                              
                              <input type="text" name="labt[]" id="labt" class="form-control" placeholder="Rate" style="width: 100px" value= "<?php echo $gttstp->labt; ?>" autocomplete="off"></td>
                           <td>
                            <select name="labty[]" id="labty" class="form-control" style="width: 100px;">
                              <?php  echo "<option value='" . $gttstp->labty."'>" . $gttstp->labty."</option>";?>
                             <option value="">--Select--</option>
                             <option value="MNRE">MNRE</option>
                             <option value="NABL">NABL</option>
                             <option value="BIS">BIS</option> 
                             </select>
                          </td>
                     <td><input type="text" class="form-control" name="cntnm[]" id="cntnm" placeholder="Contact Name" style="width: 150px" value="<?php echo $gttstp->cntnm; ?>" autocomplete="off"></td>
                    <td><input type="text" class="form-control" name="degnt[]" id="degnt" placeholder="Designation" style="width: 100px" value="<?php echo $gttstp->degnt; ?>" autocomplete="off"></td>
                    <td><input type="text" class="form-control" name="cellt[]" id="cellt" placeholder="Cell" style="width: 100px" value="<?php echo $gttstp->cellt; ?>" autocomplete="off"></td>
                    <td>          
                      <input type="text" class="form-control" name="mailt[]" id="mailt" placeholder="Mail" style="width: 150px" value="<?php echo $gttstp->mailt; ?>" autocomplete="off">
                    </td>
              
              <?php if ($x > 1) { ?>
              <td><button class="btn btn-danger btn-xs" id="remove_tprice" style="margin-left: 5px;"><strong>X</strong></button></td>
              <?php } else {  ?>
              <td> <div class="form-group">
                                  <div>
                                    <button type="button" class="btn btn-primary btn-xs" id="addTprice"><strong>+</strong></button>
                                  </div>
                                </div></td>
              
              <?php } ?>
                                            </tr>
              <?php } } else{ ?>
                  <tr>
                            <td><input type="text" class="form-control" name="mtrt[]" id="mtrt" placeholder="Material" style="width: 150px" autocomplete="off"></td>
                            <td><input type="text" class="form-control tprice" name="t_price[]" id="t_price" placeholder="Test Price" style="width: 140px" autocomplete="off" ></td>
                            <td><input type="text" class="form-control" name="tming[]" id="tming" placeholder="Timining" style="width: 100px" autocomplete="off"></td>
                             <td> 
                              <input type="text" name="labt[]" id="labt" class="form-control" placeholder="Lab" style="width: 100px" autocomplete="off">
                              </td>
                           <td>
                          <select name="labty[]" id="labty" class="form-control" style="width: 100px;">
                           <option value="">--Select--</option>
                           <option value="MNRE">MNRE</option>
                           <option value="NABL">NABL</option>
                           <option value="BIS">BIS</option> 
                          </select>
                        </td>
                     <td><input type="text" class="form-control" name="cntnm[]" id="cntnm" placeholder="Contact Name" style="width: 150px" autocomplete="off"></td>
                    <td><input type="text" class="form-control" name="degnt[]" id="degnt" placeholder="Designation" style="width: 100px" autocomplete="off"></td>
                    <td><input type="text" class="form-control" name="cellt[]" id="cellt" placeholder="Cell" style="width: 100px" autocomplete="off"></td>
                    <td>          
                      <input type="text" class="form-control" name="mailt[]" id="mailt" placeholder="Mail" style="width: 150px" autocomplete="off">
                    </td>
              
                    <td> <div class="form-group">
                                  <div>
                                    <button type="button" class="btn btn-primary btn-xs" id="addTprice"><strong>+</strong></button>
                                  </div>
                                </div> </td>
               
                                            </tr>

             <?php } } ?>
                       
                  </tbody>
                                    </table>
                
                </div>
                
            <div class="tstprapv" style="margin-left: 5px; margin-right: 5px;">
                          <table class="table table-striped table-bordered table-hover table-responsive">
                            <thead>
                              <tr>
                                <th style="color: #af230cf2; width: 12%;">Total</th>
                 
                                <th style="color: #af230cf2;">
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control tst_price" name="tst_price" id="tst_price" placeholder="Sum Of Test Price" value="<?php if(isset($_GET['id'])) { echo $fthdtls->tst_price; }?>" readonly>
                                  </div>
                                </th>
                                 <th style="width:57%;"></th>
                              </tr>
                            </thead>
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

    </fieldset>    
                                           </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">Material Approval</a>
                                            </h4>
                                        </div>
                                        <div id="collapseTwo" class="panel-collapse collapse">
                                            <div class="panel-body">
              <fieldset>
                  <legend><h5><b style="color: #752c2c;">Material Approval:</b></h5></legend>
                   <div class="row">
                    <div class="col-lg-1" style="padding-left: 40px; padding-top: 15px;">
                      <div class="form-group">
                        <label>Add More</label>
                        <div>
                          <button type="button" class="btn btn-primary" id="addMapvl"><strong>+</strong></button>
                        </div>
                      </div>
                 </div>
                    <div id="addMtrA" class="col-lg-12">
                        <div class="panel panel-default">
                            
                            <!-- /.panel-heading -->
                            <div class="panel-body">
              
              <div id="newAdd">
                 <?php if (!isset($_GET['id'])) { ?>
                <div style="overflow-X:auto;">
                <input type="hidden" name="apnd[]" id="apnd" value="1">
                <input type="checkbox" id="chkbx" name="chkbx" class="check" value="1">
                  <table id="m_approval" class="table table-striped table-bordered table-hover" style="width:100%;">
                    <thead>
                      <tr>
                        <th>Material</th>
                          <th>Test INC GST</th>
                          <th>Manufacture</th>
                          <th>Quote/SPE</th>
                      <th style="text-align: center;"><i class="fa fa-gear" style="font-size:24px"></i></th>
                        </tr>
                    </thead>
                      <tbody>
                        <tr>
                      
                            <td><input type="text" class="form-control" name="mtrilap1[]" id="mtrilap" placeholder="Material" autocomplete="off"></td>
                             <td><input type="text" class="form-control tgst" name="tstin_gst1[]" id="tstin_gst" placeholder="Test INC GST" autocomplete="off" ></td>
                            <td><input type="text" class="form-control" name="manuf1[]" id="manuf" placeholder="Manufacture" autocomplete="off" ></td>
                            <td><input type="file" name="qtup1[]" id="qtup" class="form-control" placeholder="Quote/SPE" autocomplete="off"></td>
                           <td><div class="form-group"> 
                            <div>
                              <button type="button" class="btn btn-primary btn-xs" id="addMA"><strong>+</strong></button>
                              </div>
                             </div> 
                           </td>
                          </tr>
                       </tbody>
                     </table>        
                 </div>
                   <!-- class= table-responsive -->
                   <?php } ?>
                 </div> 
               
               <?php
                if (isset($_GET['id'])) {
                     $id = $_GET['id'];
                     $gtstgqr = mysqli_query($con, "SELECT DISTINCT y.`apnd_id` FROM `tend_testing_maprvr` y, `tend_testing` x WHERE x.`unique_code` = y.`unq_code` AND x.`id`='$id' group by y.`apnd_id`");
                    $cnt_rows = mysqli_num_rows($gtstgqr);
                     //echo $cnt_rows;
          
                    if ($cnt_rows > 0) {
                        $x = 1;
                      $z =60;
            
                      while ($fthmrap = mysqli_fetch_object($gtstgqr)) {
              ?> 
            <div id="append4">
               <div style="overflow-X:auto;">
                <input type="hidden" name="apnd[]" id="apnd" value="<?php echo $x;?>" >
              <?php
                $chekv= mysqli_query($con,"SELECT x.`checkv` FROM `tend_testing` x  WHERE  x.`id`='$id'");
                          $getrow = mysqli_fetch_object($chekv);
                          $checkvalue=$getrow->checkv;
                ?>
                <input type="checkbox" id="chkbx" name="chkbx" value="<?php echo $x;?>" <?php if($checkvalue==$x){ echo 'checked';} ?> class="check">
                

               <table id="m_approval<?php echo $z; ?>" data-id="<?php echo $z; ?>" class="table table-striped table-bordered table-hover" style="width:100%;">

                <thead>
                         <tr>
                           <th>Material</th>
                          <th>Test INC GST</th>
                          <th>Manufacture</th>
                          <th>Quote/SPE</th>
                         <th style="text-align: center;"><i class="fa fa-gear" style="font-size:24px"></i></th>
                         </tr>
                </thead>     
             <?php 
              
                 $apndstg = $fthmrap->apnd_id;           
                  $gtstgqr1 = mysqli_query($con, "SELECT x.* FROM `tend_testing_maprvr` x,`tend_testing` a WHERE x.`apnd_id`='$apndstg' AND a.`unique_code` =x.`unq_code` AND a.`id`=".$id);
                          $c = 1;
                                $ttlapnd = mysqli_num_rows($gtstgqr1);
                                //echo $ttlapnd;
                                if ($ttlapnd > 0) {
                                  while ($fthvmrap = mysqli_fetch_object($gtstgqr1)){
                  // echo $fthvpbi->id;
               ?>
                
                             <tbody>
                   <tr>
                    <td><input type="text" class="form-control" name="mtrilap<?php echo $x; ?>[]" id="mtrilap" placeholder="Material" value="<?php echo $fthvmrap->mtrilap; ?>" autocomplete="off"  ></td>
                     <td><input type="text" class="form-control tgst<?php echo $x; ?>" name="tstin_gst<?php echo $x; ?>[]" id="tstin_gst" placeholder="Test INC GST" value="<?php echo $fthvmrap->tstin_gst; ?>" onkeyup="geteMapvl(<?php echo $x; ?>);" autocomplete="off" ></td>
                <td><input type="text" class="form-control" name="manuf<?php echo $x; ?>[]" id="manuf" placeholder="Manufacture" value="<?php echo $fthvmrap->manuf; ?>" autocomplete="off" ></td>
                <td>
                  
                  <?php if(isset($_GET['id'])) {
                          if($fthvmrap->qtup !='') {
                       ?>
                       <input type="text" class="form-control" name="oldqtup<?php echo $x; ?>[]" id="oldqtup" value="<?php echo $fthvmrap->qtup; ?>" readonly>
                       <input type="hidden" class="form-control" name="qtup_u<?php echo $x; ?>[]" value="<?php echo $fthvmrap->qtup; ?>">
                     <?php } else { ?>
                        <input type="hidden" class="form-control" name="qtup_u<?php echo $x; ?>[]" value="">
                     <?php } } ?>
                     <input type="file" class="form-control" name="qtup<?php echo $x; ?>[]" id="qtup" autocomplete="off">
                </td>
            <?php if ($c > 1) { ?>
              <td><button type="button" class="btn btn-danger btn-xs" id="rmv_mtap" data-id="<?php echo $x; ?>" data-pid="<?php echo $z; ?>"><strong>X</strong></button></td>

                  <?php } else{ ?>

              <td>
                  
                             <div class="form-group">
                                  <div>
                                    <button type="button" class="btn btn-primary btn-xs apdrow" id="addMA<?php echo $z; ?>" data-id="<?php echo $x; ?>" data-pid="<?php echo $z; ?>"><strong>+</strong></button>
                                  </div>
                                </div>
                                  
                            </td>
                            <?php }  ?>
                            
                
                                            </tr>
 
                       
                    
                             
  <?php $c++; } } ?>
                                </tbody>    
                     </table>   
                              </div>
                         
                  <?php
                            
              
                 $apndstgtol = $fthmrap->apnd_id;           
                  $gtstgqrtol = mysqli_query($con, "SELECT x.*  FROM `tend_testing_mtrap_tol` x,`tend_testing` a WHERE x.`apnd`='$apndstgtol' AND a.`unique_code` =x.`unq_code` AND a.`id`=".$id); 
                          $at = 1;
                      
                                  while ($fthtolv = mysqli_fetch_object($gtstgqrtol)){
                   
               ?>
                                            
                               <table class="table table-striped table-bordered table-hover table-responsive">   
                                  
                              <tr>
                                <th style="color: #af230cf2; width: 21%;">Total</th>
                               <th  style="color: #af230cf2;">
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control tst_tol_gst<?php echo $x; ?>" name="tst_tol_gst<?php echo $x; ?>[]" id="tst_tol_gst" placeholder="Total GST" value="<?php echo $fthtolv->tst_tol_gst; ?>"  readonly>
                                   
                                  </div>
                                </th>
                                <th style="width:57%;"></th>
                            </tr>
                          </table>
                              <?php $at++; }  ?>


                        
                           

                  <!-- /.table-responsive --> 
      
  <?php if ($x > 1) { ?>
    <button type="button" class="btn btn-danger" id="rmv_tbl" style="margin-top: 25px;"><strong>X</strong></button>
     <?php } ?>
      </div>   
                  <?php $z++; $x++;  } } } ?>

          
        
                                   

                                
                
          <?php if(!isset($_GET['id'])){ ?>
            <div class="abcTable" style="margin-left: 5px; margin-right: 5px;">
                          <table class="table table-striped table-bordered table-hover table-responsive">
                            <thead>
                              <tr>
                                <th style="color: #af230cf2; width: 21%;">Total</th>
                 
                                <th style="color: #af230cf2;">
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control tst_tol_gst1" name="tst_tol_gst1[]" id="tst_tol_gst" placeholder="Total GST" readonly>
                                   
                                  </div>
                                </th>
                                <th style="width:57%;"></th>
                               
                              </tr>
                            </thead>
                          </table>  
                        </div>
                <?php } ?> 
                
                
                
                
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>
                    <!-- /.col-lg-12 -->
          
          
          

                </div>
                <!-- /.row -->
        
        
      </fieldset>
      
                               
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- .panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
              </div>

            </fieldset>

            <!-- START OF TESTING DETAILS -->

            <!-- END OF COSTING DETAILS -->
                 <?php if (isset($_GET['id']) && $row->approval_stage == 0) { ?>
                   <div class="col-lg-12">
                     <input type="submit" name="upreapply" id="upreapply" value="Update & Re-Apply" class="btn btn-success mr-2" style="float:right;">
                     </div>
           <?php } else { ?>
                <div class="col-lg-10">
                        &nbsp;
                  </div>
              <div class="col-lg-2">
               <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upusrsbmt"; } else { echo "usrsbmt" ;} ?>" id="usrsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
