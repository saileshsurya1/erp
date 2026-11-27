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

  if(isset($_POST['usrsbmt'])) // Add query
  {
    $tndrname =  mysqli_real_escape_string($con, $_POST['tndrname']);
    $tndrcode = $str;
    $tndrnum =  mysqli_real_escape_string($con, $_POST['tndrnum']);
    $tndrid = mysqli_escape_string($con, $_POST['tndrid']);
	$tndorg = mysqli_escape_string($con, $_POST['tndorg']);
	$state = mysqli_real_escape_string($con, $_POST['state']);
	$pubdt = date("Y-m-d", strtotime($_POST['pubdt']));
    $onsubdt = date("Y-m-d H:i", strtotime($_POST['onsubdt']));
    $offsubdt = date("Y-m-d H:i", strtotime($_POST['offsubdt']));
	$bidmeetdt = date("Y-m-d H:i", strtotime($_POST['bidmeetdt']));
	$tchbidodt = date("Y-m-d", strtotime($_POST['tchbidodt']));
	$tndrsubmode = mysqli_real_escape_string($con, $_POST['tndrsubmode']);
	$subdt = date("Y-m-d H:i", strtotime($_POST['tchbidodt']));
	$searchby = mysqli_real_escape_string($con, $_POST['searchby']);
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
    
    //$currency = mysqli_real_escape_string($con, $_POST['currency']);
   
  
    
    //$tdoccost = mysqli_real_escape_string($con, $_POST['tdoccost']);
    //$tprocfee = mysqli_real_escape_string($con, $_POST['tprocfee']);
   
    //$cstshpdoc = mysqli_real_escape_string($con, $_POST['cstshpdoc']);
   // $procshpfee = mysqli_real_escape_string($con, $_POST['procshpfee']);
    //$jvconsor = mysqli_real_escape_string($con, $_POST['jvconsor']);
    //$meetpqc = mysqli_real_escape_string($con, $_POST['meetpqc']);
   // $testrpt = mysqli_real_escape_string($con, $_POST['testrpt']);
	//if ($testrpt != "Not Required") { // after submit value are not inserted in database and inserted 0 
    //$innmof = mysqli_escape_string($con, $_POST['innmof']);
  //}
 // else {
   // $innmof =0;
  //} 
    
   // $finbidodt = date("Y-m-d", strtotime($_POST['finbidodt']));
   // 
    
    //$geneligjv = mysqli_real_escape_string($con, $_POST['geneligjv']);
   // $techeligjv = mysqli_real_escape_string($con, $_POST['techeligjv']);
    //$fineligjv = mysqli_real_escape_string($con, $_POST['fineligjv']);
    //$comperiod_yr = mysqli_real_escape_string($con, $_POST['comperiod_yr']);
    //$comperiod_mnth = mysqli_real_escape_string($con, $_POST['comperiod_mnth']);
    //$comperiod_days = mysqli_real_escape_string($con, $_POST['comperiod_days']);
    //$comperiod = $comperiod_yr."*".$comperiod_mnth."*".$comperiod_days;
    //$othrcnd = mysqli_real_escape_string($con, $_POST['othrcnd']);
    //$bidval = mysqli_real_escape_string($con, $_POST['bidval']);
   // $omperiod = mysqli_real_escape_string($con, $_POST['omperiod']);
   // $penaltycls = mysqli_real_escape_string($con, $_POST['penaltycls']);
    //$omterms = mysqli_real_escape_string($con, $_POST['omterms']);
    //$tdocavl = mysqli_real_escape_string($con, $_POST['tdocavl']);
    // $techspec = mysqli_real_escape_string($con, $_POST['techspec']);
    $bideng = mysqli_real_escape_string($con, $_POST['bideng']);
    $costeng = mysqli_real_escape_string($con, $_POST['costeng']);
    $testeng = mysqli_real_escape_string($con, $_POST['testeng']);
    $created_by = $_SESSION['ERP_SESS_ID'];
    $unique_code = "T".rand(100,999)."END".rand(100,999)."ER";

    $created_on = date('Y-m-d H:i:s');
    
    // Main Table Insertion
    $insquery = "INSERT INTO `tend_searching` (`unique_code`, `tndrname`, `tndrcode`, `tndrnum`, `tndrid`, `tndorg`, `state`, `pubdt`, `onsubdt`, `offsubdt`, `bidmeetdt`, `tchbidodt`, `tndrsubmode`, `subdt`, `searchby`, `searchdt`, `srcweb`, `eprcrweb`, `departweb`, `cntry`, `dprtmnt`, `address`, `conprsn`, `contact`, `conemail`, `prjtyp`, `segment`, `tndrtype`, `slcttd`, `estquan`, `inrecost`, `secdpst`, `emdshp`, `techelig`, `finelig`, `genelig`, `qfyst`, `bideng`, `costeng`, `testeng`,`is_bid_done`,`approval_stage`,`final_approval`, `created_on`, `created_by`, `status`) VALUES ('$unique_code', '$tndrname', '$tndrcode', '$tndrnum', '$tndrid', '$tndorg', '$state', '$pubdt', '$onsubdt', '$offsubdt', '$bidmeetdt', '$tchbidodt', '$tndrsubmode', '$subdt','$searchby', '$searchdt', '$srcweb', '$eprcrweb', '$departweb', '$cntry', '$dprtmnt', '$address', '$conprsn', '$contact', '$conemail', '$prjtyp','$segment','$tndrtype', '$slcttd', '$estquan', '$inrecost', '$secdpst', '$emdshp', '$techelig', '$finelig', '$genelig', '$qfyst', '$bideng', '$costeng', '$testeng', '0','1','0', '$created_on', '$created_by', '1')";
   
    $sql = mysqli_query($con, $insquery);
  
    $last_id = mysqli_insert_id($con);

    if ($sql) {

      // Payment Terms Append Table Insertion
       /* $num = count($_POST['payterms']);

        for($i = 0; $i < $num; $i++) {

          if($_POST['payterms'][0]!="") {

            $payterms =  mysqli_real_escape_string($con, $_POST['payterms'][$i]);

            $inquery = "INSERT INTO `tend_searching_payterms` (`unique_code`, `payterms`, `status`) VALUES ('$unique_code', '$payterms', '1')";

            $ptsql = mysqli_query($con, $inquery);
          }
        }*/
      // End of Payment Terms Append Table Insertion

      // O&M Payment Terms Append Table Insertion
        /*$cnt = count($_POST['ompayterms']);

        for($j = 0; $j < $cnt; $j++) {

          if($_POST['ompayterms'][0]!="") {

            $ompayterms =  mysqli_real_escape_string($con, $_POST['ompayterms'][$j]);

            $inqry = "INSERT INTO `tend_searching_ompayterms` (`unique_code`, `ompayterms`, `status`) VALUES ('$unique_code', '$ompayterms', '1')";

            $omptsql = mysqli_query($con, $inqry);
          }
        }*/
      // End of O&M Payment Terms Append Table Insertion

      // Technical Specifications Append Table Insertion
       /* $cnt = count($_POST['itemnm']);

        for($p = 0; $p < $cnt; $p++) {

          if($_POST['itemnm'][0]!="") {

            $itemnm =  mysqli_real_escape_string($con, $_POST['itemnm'][$p]);
            $itemspecs =  mysqli_real_escape_string($con, $_POST['itemspecs'][$p]);

            if ($_FILES['itemattach']['name'][$p] != '') {
              $itmdoc = pathinfo($_FILES['itemattach']['name'][$p], PATHINFO_FILENAME); // Returns Filename without extention
              $docext = pathinfo($_FILES['itemattach']['name'][$p], PATHINFO_EXTENSION); // Returns extention without Filename
              $itemattach = $itmdoc.'-'.time().'.'.$docext;
              move_uploaded_file($_FILES["itemattach"]["tmp_name"][$p], 'uploads/searching/techspecdocs/'.$itemattach);
            }

            else {
              $itemattach = '';
            }

            $inqry = "INSERT INTO `tend_searching_techspecs` (`unique_code`, `itemnm`, `itemspecs`, `itemattach`, `status`) VALUES ('$unique_code', '$itemnm', '$itemspecs', '$itemattach', '1')";

            $tspecsql = mysqli_query($con, $inqry);
          }
        }*/
      // End of Technical Specifications Append Table Insertion

      // Any Corrigendum Append Table Insertion
        /*$num_results = count($_POST['crgndm']);

        for($k = 0; $k < $num_results; $k++) {

          if($_POST['crgndm'][0]!="") {

            $crgndm =  mysqli_real_escape_string($con, $_POST['crgndm'][$k]);

            $insqry = "INSERT INTO `tend_searching_corrigendums` (`unique_code`, `crgndm`, `status`) VALUES ('$unique_code', '$crgndm', '1')";

            $crgndmsql = mysqli_query($con, $insqry);
          }
        }*/
      // End of Any Corrigendum Append Table Insertion

      // Contract Award Terms Append Table Insertion
        /*$total = count($_POST['conawdterms']);

        for($l = 0; $l < $total; $l++) {

          if($_POST['conawdterms'][0]!="") {

            $conawdterms =  mysqli_real_escape_string($con, $_POST['conawdterms'][$l]);

            $ins = "INSERT INTO `tend_searching_conawrd_terms` (`unique_code`, `conawdterms`, `status`) VALUES ('$unique_code', '$conawdterms', '1')";

            $catsql = mysqli_query($con, $ins);
          }
        }*/
      // End of Contract Award Terms Append Table Insertion

      // Other Information Append Table Insertion
        /*$all = count($_POST['othrinfo']);

        for($m = 0; $m < $all; $m++) {

          if($_POST['othrinfo'][0]!="") {

            $othrinfo =  mysqli_real_escape_string($con, $_POST['othrinfo'][$m]);

            $insertqry = "INSERT INTO `tend_searching_otherinfo` (`unique_code`, `othrinfo`, `status`) VALUES ('$unique_code', '$othrinfo', '1')";

            $oisql = mysqli_query($con, $insertqry);
          }
        }*/
      // End of Other Information Append Table Insertion

      // Upload Tender Documents
        $cn_td = count($_FILES['updtendocs']['name']);

        for($g = 0; $g < $cn_td; $g++) {

          $fnm = pathinfo($_FILES['updtendocs']['name'][$g], PATHINFO_FILENAME); // Returns Filename without extention
          $exn = pathinfo($_FILES['updtendocs']['name'][$g], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $fnm.'-'.date("dmY").$g.'.'.$exn;
          $intd = move_uploaded_file($_FILES["updtendocs"]["tmp_name"][$g], 'uploads/searching/tenderdocs/'.$docs);

          $instd = mysqli_query($con, "INSERT INTO `tend_searching_tendocs` (`unique_code`, `updtendocs`, `status`) VALUES ('$unique_code', '$docs', '1')");
        }
      // End of Upload Tender Documents

      // Upload Corrigendums
        $cn_cr = count($_FILES['updcrgndm']['name']);

        for($h = 0; $h < $cn_cr; $h++) {

          $filenm = pathinfo($_FILES['updcrgndm']['name'][$h], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['updcrgndm']['name'][$h], PATHINFO_EXTENSION); // Returns extention without Filename
          $crs = $filenm.'-'.date("dmY").$h.'.'.$extn;
          $incr = move_uploaded_file($_FILES["updcrgndm"]["tmp_name"][$h], 'uploads/searching/corrigendums/'.$crs);

          $inscr = mysqli_query($con, "INSERT INTO `tend_searching_upldcrgndm` (`unique_code`, `updcrgndm`, `status`) VALUES ('$unique_code', '$crs', '1')");        
        }
    
      // End of Upload Corrigendums
    

      // Approval Insertion
      $apprvqr = mysqli_query($con,"SELECT * FROM `tend_approval_matrix` WHERE `aprv_form`='Searching' AND `status`='1'");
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

        $ins = mysqli_query($con, "INSERT INTO `tend_final_approval` (`tndrnum`, `fmtype`, `fmid`, `aprvlstg`, `empid`, `rjct_rsn`, `status`) VALUES ('$tndrnum','Searching', '$last_id', '$aprvlstg', '$empid', '', '0')");
      }

      // End of Approval Insertion
    

      $msg = "<p style='color:#1578a5;'><strong>Searching data has been added successfully</strong></p>";
    }
      
    else {
      $msg = "<p style='color:#c40e0e;'><strong>Searching data can't be added or Similar data already exist</strong></p>";
    }
  }
?>

<?php

  if (isset($_POST['upusrsbmt']) || isset($_POST['upreapply'])) // Update Query
  {
    $id=$_GET['id'];

    $slctqry = mysqli_query($con, "SELECT `tndrcode` FROM `tend_searching` WHERE `id`='$id'");
    $fth = mysqli_fetch_object($slctqry);

    $tndrname = mysqli_real_escape_string($con, $_POST['tndrname']);
    $tndrcode = $fth->tndrcode;
    $tndrnum = mysqli_real_escape_string($con, $_POST['tndrnum']);
    $tndrid = mysqli_escape_string($con, $_POST['tndrid']);
    $tndorg = mysqli_escape_string($con, $_POST['tndorg']);
	$state = mysqli_real_escape_string($con, $_POST['state']);
	$pubdt = date("Y-m-d", strtotime($_POST['pubdt']));
    $onsubdt = date("Y-m-d H:i", strtotime($_POST['onsubdt']));
    $offsubdt = date("Y-m-d H:i", strtotime($_POST['offsubdt']));
	$bidmeetdt = date("Y-m-d H:i", strtotime($_POST['bidmeetdt']));
	$tchbidodt = date("Y-m-d", strtotime($_POST['tchbidodt']));
	$tndrsubmode = mysqli_real_escape_string($con, $_POST['tndrsubmode']);
	$subdt = mysqli_real_escape_string($con, $_POST['subdt']);
	$searchby = mysqli_real_escape_string($con, $_POST['searchby']);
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
	$typeoftd = mysqli_real_escape_string($con, $_POST['typeoftd']);
    $estquan = mysqli_real_escape_string($con, $_POST['estquan']);
    $inrecost = mysqli_real_escape_string($con, $_POST['inrecost']);
	$secdpst = mysqli_real_escape_string($con, $_POST['secdpst']);
	$emdshp = mysqli_real_escape_string($con, $_POST['emdshp']);
    $techelig = mysqli_real_escape_string($con, $_POST['techelig']);
    $finelig = mysqli_real_escape_string($con, $_POST['finelig']); 
	$genelig = mysqli_real_escape_string($con, $_POST['genelig']);
	$qfyst = mysqli_real_escape_string($con, $_POST['qfyst']);
    // $techspec = mysqli_real_escape_string($con, $_POST['techspec']);
    $bideng = mysqli_real_escape_string($con, $_POST['bideng']);
    $costeng = mysqli_real_escape_string($con, $_POST['costeng']);
    $testeng = mysqli_real_escape_string($con, $_POST['testeng']);

    $updqry = "UPDATE `tend_searching` SET `tndrname`='$tndrname',`tndrcode`='$tndrcode',`tndrnum`='$tndrnum',`tndrid`='$tndrid',`onsubdt`='$onsubdt',`offsubdt`='$offsubdt',`searchdt`='$searchdt',`searchby`='$searchby',`segment`='$segment',`srcweb`='$srcweb',`eprcrweb`='$eprcrweb',`departweb`='$departweb',`tndrtype`='$tndrtype',`cntry`='$cntry',`state`='$state',`dprtmnt`='$dprtmnt',`address`='$address',`conprsn`='$conprsn',`contact`='$contact',`conemail`='$conemail',`pubdt`='$pubdt',`bidmeetdt`='$bidmeetdt',`tndrsubmode`='$tndrsubmode',`currency`='$currency',`inrecost`='$inrecost',`estquan`='$estquan',`secdpst`='$secdpst',`tdoccost`='$tdoccost',`tprocfee`='$tprocfee',`emdshp`='$emdshp',`cstshpdoc`='$cstshpdoc',`procshpfee`='$procshpfee',`jvconsor`='$jvconsor',`meetpqc`='$meetpqc',`testrpt`='$testrpt',`innmof`='$innmof',`tchbidodt`='$tchbidodt',`finbidodt`='$finbidodt',`genelig`='$genelig',`techelig`='$techelig',`finelig`='$finelig',`geneligjv`='$geneligjv',`techeligjv`='$techeligjv',`fineligjv`='$fineligjv',`comperiod`='$comperiod',`othrcnd`='$othrcnd',`bidval`='$bidval',`omperiod`='$omperiod',`penaltycls`='$penaltycls',`omterms`='$omterms',`tdocavl`='$tdocavl',`bideng`='$bideng',`costeng`='$costeng',`testeng`='$testeng' WHERE `id`=".$id;

    $updsql = mysqli_query($con, $updqry);

    if ($updsql) {

      // Update of Payment Terms Append
       /*$dltpt = mysqli_query($con , "DELETE FROM `tend_searching_payterms` WHERE `unique_code`='$_POST[unique_code]'");

        $num_pts = count($_POST['payterms']);

        for($cnt = 0; $cnt < $num_pts;  $cnt++) {

          $uqcode = $_POST['unique_code'];
          $pytrms = mysqli_real_escape_string($con, $_POST['payterms'][$cnt]);
      
          $inspt = mysqli_query($con, "INSERT INTO `tend_searching_payterms` (`unique_code`, `payterms`, `status`) VALUES ('$uqcode','$pytrms', '1')");
        }*/
      // End of Update of Payment Terms Append

      // Update of O&M Payment Terms Append
        /*$dltompt = mysqli_query($con , "DELETE FROM `tend_searching_ompayterms` WHERE `unique_code`='$_POST[unique_code]'");

        $num_ompts = count($_POST['ompayterms']);

        for($cn = 0; $cn < $num_ompts;  $cn++) {

          $unqcode = $_POST['unique_code'];
          $ompytrms = mysqli_real_escape_string($con, $_POST['ompayterms'][$cn]);
      
          $insompt = mysqli_query($con, "INSERT INTO `tend_searching_ompayterms` (`unique_code`, `ompayterms`, `status`) VALUES ('$unqcode','$ompytrms', '1')");
        }*/
      // End of Update of O&M Payment Terms Append

      // Update of Technical Specifications Append
        /*$dltspec = mysqli_query($con , "DELETE FROM `tend_searching_techspecs` WHERE `unique_code`='$_POST[unique_code]'");

        $num_specs = count($_POST['itemnm']);

        for($ts = 0; $ts < $num_specs;  $ts++) {

          $uncode = $_POST['unique_code'];
          $itemnm = mysqli_real_escape_string($con, $_POST['itemnm'][$ts]);
          $itemspecs = mysqli_real_escape_string($con, $_POST['itemspecs'][$ts]);

          if(isset($_POST['olditemattach'][$ts])!='' && $_FILES['itemattach']['name'][$ts] == FALSE) { // Old file will kept remain
            $itemattach = $_POST['olditemattach'][$ts]; // old value
          }
          
          else if($_FILES['itemattach']['name'][$ts] == TRUE) {

            $fitma = pathinfo($_FILES['itemattach']['name'][$ts], PATHINFO_FILENAME); // Returns Filename without extention
            $itmaext = pathinfo($_FILES['itemattach']['name'][$ts], PATHINFO_EXTENSION); // Returns extention without Filename
            $itemattach = $fitma.'-'.time().'.'.$itmaext;
            move_uploaded_file($_FILES["itemattach"]["tmp_name"][$ts], 'uploads/searching/techspecdocs/'.$itemattach);
          }

          else {
            $itemattach = '';
          }
      
          $instspecs = mysqli_query($con, "INSERT INTO `tend_searching_techspecs` (`unique_code`, `itemnm`, `itemspecs`, `itemattach`, `status`) VALUES ('$unqcode','$itemnm', '$itemspecs', '$itemattach', '1')");
        }*/
      // End of Update of Technical Specifications Append

      // Update of Corrigendum Append
       /* $dltcrgndm = mysqli_query($con , "DELETE FROM `tend_searching_corrigendums` WHERE `unique_code`='$_POST[unique_code]'");

        $num_cr = count($_POST['crgndm']);

        for($kk = 0; $kk < $num_cr;  $kk++) {

          $ucode = $_POST['unique_code'];
          $corigndm = mysqli_real_escape_string($con, $_POST['crgndm'][$kk]);
      
          $insqry = mysqli_query($con, "INSERT INTO `tend_searching_corrigendums` (`unique_code`, `crgndm`, `status`) VALUES ('$ucode','$corigndm', '1')");
        }*/
      // End of Update of Corrigendum Append

      // Update of Contract Award Terms Append
        /*$dltcat = mysqli_query($con , "DELETE FROM `tend_searching_conawrd_terms` WHERE `unique_code`='$_POST[unique_code]'");

        $num_cat = count($_POST['conawdterms']);

        for($ttl = 0; $ttl < $num_cat;  $ttl++) {

          $unqcd = $_POST['unique_code'];
          $cnadtrms = mysqli_real_escape_string($con, $_POST['conawdterms'][$ttl]);
      
          $insqry = mysqli_query($con, "INSERT INTO `tend_searching_conawrd_terms` (`unique_code`, `conawdterms`, `status`) VALUES ('$unqcd','$cnadtrms', '1')");
        }*/
      // End of Update of Contract Award Terms Append

      // Update of Other Information Append
        /*$dltoin = mysqli_query($con , "DELETE FROM `tend_searching_otherinfo` WHERE `unique_code`='$_POST[unique_code]'");

        $num_oin = count($_POST['othrinfo']);

        for($tnum = 0; $tnum < $num_oin;  $tnum++) {

          $unqcd = $_POST['unique_code'];
          $orinfo = mysqli_real_escape_string($con, $_POST['othrinfo'][$tnum]);
      
          $insqry = mysqli_query($con, "INSERT INTO `tend_searching_otherinfo` (`unique_code`, `othrinfo`, `status`) VALUES ('$unqcd','$orinfo', '1')");
        }*/
      // End of Update Other Information Append


      // Update of Upload Tender Docs

        // First Delete all the Tender-docs records from the database before any action
        $deltd = mysqli_query($con , "DELETE FROM `tend_searching_tendocs` WHERE `unique_code`='$_POST[unique_code]'"); 

        $uncd = $_POST['unique_code'];

        // When Previous Inserted data fetched but No New Files added
        if(isset($_POST['updtendocs'][0])!='' && empty($_FILES['updtendocs']['name']))
        {

          $tndr_docs = count($_POST['updtendocs']);
              
          for ($x=0; $x < $tndr_docs; $x++) 
          { // start loop

            $tdocs = $_POST['updtendocs'][$x];

            $tdocsins = mysqli_query($con, "INSERT INTO `tend_searching_tendocs` (`unique_code`, `updtendocs`, `status`) VALUES ('$uncd','$tdocs','1')");
          }

        }

        // When Previous Inserted data fetched and New Files also added
        else if(isset($_POST['updtendocs'][0])!='' && $_FILES['updtendocs']['name']== TRUE)
        {

          $tndr_docs = count($_POST['updtendocs']);

          for ($x=0; $x < $tndr_docs; $x++) 
          { // start loop

            $tdocs = $_POST['updtendocs'][$x];

            $tdocsins = mysqli_query($con, "INSERT INTO `tend_searching_tendocs` (`unique_code`, `updtendocs`, `status`) VALUES ('$uncd','$tdocs','1')");
          }

          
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

          // When fetched all Previous Inserted data deleted and only New Files added
          else {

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

      // First Delete all the Corrigendum records from the database before any action
      $delcr = mysqli_query($con , "DELETE FROM `tend_searching_upldcrgndm` WHERE `unique_code`='$_POST[unique_code]'"); 

      $uc = $_POST['unique_code'];

      // When Previous Inserted data fetched but No New Files added
      if(isset($_POST['updcrgndm'][0])!='' && empty($_FILES['updcrgndm']['name']))
      {

        $ttl_crs = count($_POST['updcrgndm']);
            
        for ($r=0; $r < $ttl_crs; $r++)
        { // start loop

          $crs = $_POST['updcrgndm'][$r];

          $crins = mysqli_query($con, "INSERT INTO `tend_searching_upldcrgndm` (`unique_code`, `updcrgndm`, `status`) VALUES ('$uc','$crs','1')");
        }
      }

      
      // When Previous Inserted data fetched and New Files also added
      else if(isset($_POST['updcrgndm'][0])!='' && $_FILES['updcrgndm']['name']== TRUE)
      {

        $ttl_crs = count($_POST['updcrgndm']);

        for ($r=0; $r < $ttl_crs; $r++)
        { // start loop

          $crs = $_POST['updcrgndm'][$r];

          $crins = mysqli_query($con, "INSERT INTO `tend_searching_upldcrgndm` (`unique_code`, `updcrgndm`, `status`) VALUES ('$uc','$crs','1')");
        }

        
        $cr_files = count($_FILES['updcrgndm']['name']);

        for ($r=0; $r < $cr_files; $r++)
        { // start loop

          $fname = pathinfo($_FILES['updcrgndm']['name'][$r], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['updcrgndm']['name'][$r], PATHINFO_EXTENSION); // Returns extention without Filename
          $crs = $fname.date("dmY").$r.'.'.$extn;
          $movecr = move_uploaded_file($_FILES["updcrgndm"]["tmp_name"][$r], 'uploads/searching/corrigendums/'.$crs);

          $crins = mysqli_query($con, "INSERT INTO `tend_searching_upldcrgndm` (`unique_code`, `updcrgndm`, `status`) VALUES ('$uc','$crs','1')");
        }
      }


      // When fetched all Previous Inserted data deleted and only New Files added
      else {

        $cr_files = count($_FILES['updcrgndm']['name']);

        for ($r=0; $r < $cr_files; $r++)
        { // start loop

          $fname = pathinfo($_FILES['updcrgndm']['name'][$r], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['updcrgndm']['name'][$r], PATHINFO_EXTENSION); // Returns extention without Filename
          $crs = $fname.date("dmY").$r.'.'.$extn;
          $movecr = move_uploaded_file($_FILES["updcrgndm"]["tmp_name"][$r], 'uploads/searching/corrigendums/'.$crs);
       
          $crins = mysqli_query($con, "INSERT INTO `tend_searching_upldcrgndm` (`unique_code`, `updcrgndm`, `status`) VALUES ('$uc','$crs','1')");
        }
      }
      // End of Update of Upload Corrigendum
	  //for approval
	  if (isset($_POST['upreapply'])) {
        $updstg = mysqli_query($con, "UPDATE `tend_searching` SET `approval_stage`='1' WHERE `id`='$id'");
      }
    
      $msg = "Searching details updated successfully.";
    }
    else {
      $msg = "Problem occurs during updation of Searching details.";
    }
  }
?>

<?php
  // if(isset($_GET['id']) && isset($_GET['tdoc_id'])) // Delete query of Tender Docs
  // {
  //   $tid = $_GET['tdoc_id'];
  //   $del="UPDATE `tend_searching_tendocs` SET `status`='0' WHERE `id`=".$tid;
  //   $delsql = mysqli_query($con , $del);

  //   if($delsql) { 
  //     $delmsg="Tender Document Deleted Successfully."; 
  //   }
  // }
?>

<?php
  // if(isset($_GET['id']) && isset($_GET['crgndm_id'])) // Delete query of Tender Docs
  // {
  //   $crid = $_GET['crgndm_id'];
  //   $dlt="UPDATE `tend_searching_upldcrgndm` SET `status`='0' WHERE `id`=".$crid;
  //   $delcr = mysqli_query($con , $dlt);

  //   if($delcr) { 
  //     $delmsg="Corrigendum Deleted Successfully."; 
  //   }
  // }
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
	  var tndorg = $("#tndorg").val();
	  var state = $("#state").val();
	  var pubdt = $("#pubdt").val();
      var onsubdt = $("#onsubdt").val();
      var offsubdt = $("#offsubdt").val();
	  var bidmeetdt = $("#bidmeetdt").val();
	  var tchbidodt = $("#tchbidodt").val();
	  var tndrsubmode = $("#tndrsubmode").val();
	  var subdt = $("#subdt").val();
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
	  var secdpst = $("#secdpst").val();
      var emdshp = $("#emdshp").val();
	  var techelig = $("#techelig").val();
	  var finelig = $("#finelig").val();
	  var genelig = $("#genelig").val();
	  var updtendocs = $("#updtendocs").val();
	  var updcrgndm = $("#updcrgndm").val();
	  var qfyst = $("#qfyst").val();
      
     
      var currency = $("#currency").val();
     
     
      
      //var tdoccost = $("#tdoccost").val();
      //var tprocfee = $("#tprocfee").val();
     
     //var cstshpdoc = $("#cstshpdoc").val();
     // var procshpfee = $("#procshpfee").val();
     // var jvconsor = $("#jvconsor").val();
      //var meetpqc = $("#meetpqc").val();
      //var testrpt = $("#testrpt").val();
      
     
     
     // var geneligjv = $("#geneligjv").val();
      //var techeligjv = $("#techeligjv").val();
     /// var fineligjv = $("#fineligjv").val();
    //  var comperiod_yr = $("#comperiod_yr").val();
    //  var comperiod_mnth = $("#comperiod_mnth").val();
    // var comperiod_days = $("#comperiod_days").val();
     // var othrcnd = $("#othrcnd").val();
      //var payterms = $("#payterms").val();
    //  var bidval = $("#bidval").val();
     // var omperiod = $("#omperiod").val();
      //var penaltycls = $("#penaltycls").val();
     // var ompayterms = $("#ompayterms").val();
     //// var omterms = $("#omterms").val();
     // var tdocavl = $("#tdocavl").val();
     // var itemnm = $("#itemnm").val();
      //var itemspecs = $("#itemspecs").val();
      
      // var updcrgndm = $("#updcrgndm").val();
    <?php // if (isset($_GET['id'])) { ?>
      // var uptendolds = $("#updtendocs_old").val();
      // var updcrgndolds = $("#updcrgndm_old").val();
    <?php // } ?>
      ///var conawdterms = $("#conawdterms").val();
      //var othrinfo = $("#othrinfo").val();
      var bideng = $("#bideng").val();

      // Checking for Blank Fields.
      var numbers = /^[0-9]+\.?[0-9]*$/;

      if( tndrname ==''){
        $('#tndrname').css("border","2px solid #ec1313");
        alert("Provide The Tender Name");
        $('#tndrname').focus();
        return false;
      }

      else if( tndrnum ==''){
        $('#tndrname').css("border","1px solid #D3D3D3");

        $('#tndrnum').css("border","2px solid #ec1313");
        alert("Provide Tender Number");
        $('#tndrnum').focus();
        return false;
      }
	  else if( tndrid ==''){
        $('#tndrname, #tndrnum').css("border","1px solid #D3D3D3");

        $('#tndrid').css("border","2px solid #ec1313");
        alert("Provide Tender ID");
        $('#tndrid').focus();
        return false;
      }
	  
	  else if( tndorg ==''){
        $('#tndrname, #tndrnum, #tndrid').css("border","1px solid #D3D3D3");

        $('#tndorg').css("border","2px solid #ec1313");
        alert("Provide Tender Organisation");
        $('#tndorg').focus();
        return false;
      }
	  
	   else if( state ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg').css("border","1px solid #D3D3D3");

        $('#state').css("border","2px solid #ec1313");
        alert("Provide State");
        $('#state').focus();
        return false;
      }
	  
	  else if( pubdt ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state').css("border","1px solid #D3D3D3");

        $('#pubdt').css("border","2px solid #ec1313");
        alert("Provide The Bid Publish Date");
        $('#pubdt').focus();
        return false;
      }
	  
	   //else if( departweb ==''){
       // $('#tndrname,#tndrnum,#tndrid,#tndorg,#state').css("border","1px solid #D3D3D3");

       // $('#departweb').css("border","2px solid #ec1313");
       // alert("Provide State");
       // $('#departweb').focus();
        //return false;
     // }
	 
	  

      else if( onsubdt ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt').css("border","1px solid #D3D3D3");

        $('#onsubdt').css("border","2px solid #ec1313");
        alert("Provide Last Date For Online Submission");
        $('#onsubdt').focus();
        return false;
      }

      else if( offsubdt ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt').css("border","1px solid #D3D3D3");

        $('#offsubdt').css("border","2px solid #ec1313");
        alert("Provide Last Date For Offline Submission");
        $('#offsubdt').focus();
        return false;
      }
	  
	  else if( bidmeetdt ==''){
         $('#tndrname, #tndrnum,#tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt').css("border","1px solid #D3D3D3");

         $('#bidmeetdt').css("border","2px solid #ec1313");
         alert("Provide Pre-Bid Meeting Date and Time");
        $('#bidmeetdt').focus();
        return false;
       }
	   
	    else if( tchbidodt ==''){
         $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt').css("border","1px solid #D3D3D3");

         $('#tchbidodt').css("border","2px solid #ec1313");
         alert("Provide Technical Bid Opening Date");
        $('#tchbidodt').focus();
        return false;
       }
	   
	   else if( tndrsubmode ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt').css("border","1px solid #D3D3D3");

        $('#tndrsubmode').css("border","2px solid #ec1313");
        alert("Select Tender Submission Mode");
        $('#tndrsubmode').focus();
        return false;
      }
	  
	  else if( subdt ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode').css("border","1px solid #D3D3D3");

        $('#subdt').css("border","2px solid #ec1313");
        alert(" Provide Submission Date");
        $('#subdt').focus();
        return false;
      }
	  
	   else if( searchby ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt').css("border","1px solid #D3D3D3");

        $('#searchby').css("border","2px solid #ec1313");
        alert("Select The Search By");
        $('#searchby').focus();
        return false;
      }


      else if( searchdt ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby').css("border","1px solid #D3D3D3");

        $('#searchdt').css("border","2px solid #ec1313");
        alert("Provide The Search Date");
        $('#searchdt').focus();
        return false;
      }
	  
	   else if( srcweb ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby, #searchdt').css("border","1px solid #D3D3D3");

        $('#srcweb').css("border","2px solid #ec1313");
        alert("Provide The Source Website Address");
        $('#srcweb').focus();
        return false;
      }

      else if( eprcrweb ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby, #searchdt, #srcweb').css("border","1px solid #D3D3D3");

        $('#eprcrweb').css("border","2px solid #ec1313");
        alert("Provide The E-Procurement Website Address");
        $('#eprcrweb').focus();
        return false;
      }

      else if( departweb ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby, #searchdt, #srcweb, #eprcrweb').css("border","1px solid #D3D3D3");

        $('#departweb').css("border","2px solid #ec1313");
        alert("Provide The Department Website Address");
        $('#departweb').focus();
        return false;
      }
	  
	   else if( cntry ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby, #searchdt, #srcweb, #eprcrweb, #departweb').css("border","1px solid #D3D3D3");

        $('#cntry').css("border","2px solid #ec1313");
        alert("Provide The Name of The Country");
        $('#cntry').focus();
        return false;
      }

      

      else if( dprtmnt ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry').css("border","1px solid #D3D3D3");

        $('#dprtmnt').css("border","2px solid #ec1313");
        alert("Provide The Department Name of The Tender");
        $('#dprtmnt').focus();
        return false;
      }
	  
	   else if( prjtyp ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt').css("border","1px solid #D3D3D3");

        $('#prjtyp').css("border","2px solid #ec1313");
        alert("Provide The Project Type");
        $('#prjtyp').focus();
        return false;
      }

      else if( segment ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp').css("border","1px solid #D3D3D3");

        $('#segment').css("border","2px solid #ec1313");
        alert("Select Segment Type");
        $('#segment').focus();
        return false;
      }

     

      else if( tndrtype ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment').css("border","1px solid #D3D3D3");

        $('#tndrtype').css("border","2px solid #ec1313");
        alert("Select Tender Type");
        $('#tndrtype').focus();
        return false;
      }

     else if( typeoftd ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype').css("border","1px solid #D3D3D3");

        $('#typeoftd').css("border","2px solid #ec1313");
        alert("Select The Type of Selected Tender");
        $('#typeoftd').focus();
        return false;
      }
	  
	  else if( estquan =='' || isNaN(estquan)){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype, #typeoftd').css("border","1px solid #D3D3D3");

        $('#estquan').css("border","2px solid #ec1313");
        alert("Provide The Estimated Quantity In Numbers");
        $('#estquan').focus();
        return false;
      }
	  
	   else if( inrecost ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt, #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype, #typeoftd, #estquan').css("border","1px solid #D3D3D3");

        $('#inrecost').css("border","2px solid #ec1313");
        alert("Provide The Estimated Cost In INR");
        $('#inrecost').focus();
        return false;
      }

      else if (!inrecost.match(numbers)) {
        $('#inrecost').css("border","2px solid #ec1313");
        alert("Provide Estimated Cost In INR In Number Or Decimal Format");
        $('#inrecost').focus();
        return false;
      }
	  else if( secdpst ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype, #typeoftd, #estquan, #inrecost').css("border","1px solid #D3D3D3");

        $('#secdpst').css("border","2px solid #ec1313");
        alert("Provide The EMD/Security Deposit In INR");
        $('#secdpst').focus();
        return false;
      }

      else if (!secdpst.match(numbers)) {
        $('#secdpst').css("border","2px solid #ec1313");
        alert("Provide EMD/Security Deposit In Number Or Decimal Format");
        $('#secdpst').focus();
        return false;
      }
	  
	   else if( emdshp ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype, #typeoftd, #estquan, #inrecost, #secdpst, #emdshp').css("border","1px solid #D3D3D3");

        $('#emdshp').css("border","2px solid #ec1313");
        alert("Provide The Shape of EMD");
        $('#emdshp').focus();
        return false;
      }
	  
	  
	   else if( techelig ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype, #typeoftd, #estquan, #inrecost, #secdpst, #emdshp').css("border","1px solid #D3D3D3");

        $('#techelig').css("border","2px solid #ec1313");
        alert("Mention Technical Eligibility");
        $('#techelig').focus();
        return false;
      }
	  
	  
	  else if( finelig ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype, #typeoftd, #estquan, #inrecost, #secdpst, #emdshp, #techelig').css("border","1px solid #D3D3D3");

        $('#finelig').css("border","2px solid #ec1313");
        alert("Mention Financial Eligibility");
        $('#finelig').focus();
        return false;
      }

     else if( genelig ==''){
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype, #typeoftd, #estquan, #inrecost, #secdpst, #emdshp, #techelig, #finelig').css("border","1px solid #D3D3D3");

        $('#genelig').css("border","2px solid #ec1313");
        alert("Mention General Eligibility");
        $('#genelig').focus();
        return false;
      }
	  
	  
	   else if( updtendocs ==''){
     
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype, #typeoftd, #estquan, #inrecost, #secdpst, #emdshp, #techelig, #finelig, #genelig').css("border","1px solid #D3D3D3");

        $('#updtendocs').css("border","2px solid #ec1313");
        alert("Pick Tender Documents To Upload");
        $('#updtendocs').focus();
        return false;
    
      }
	  
	  else if( updcrgndm ==''){
     
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype, #typeoftd, #estquan, #inrecost, #secdpst, #emdshp, #techelig, #finelig, #genelig, #updtendocs').css("border","1px solid #D3D3D3");

        $('#updcrgndm').css("border","2px solid #ec1313");
        alert("Pick Tender Corrigendum Documents To Upload");
        $('#updcrgndm').focus();
        return false;
    
      }
	  
	   else if( qfyst ==''){
     
        $('#tndrname, #tndrnum, #tndrid, #tndorg, #state, #pubdt, #onsubdt, #offsubdt, #bidmeetdt, #tchbidodt, #tndrsubmode, #subdt , #searchby, #searchdt, #srcweb, #eprcrweb, #departweb, #cntry, #dprtmnt, #prjtyp, #segment, #tndrtype, #typeoftd, #estquan, #inrecost, #secdpst, #emdshp, #techelig, #finelig, #genelig, #updtendocs, #updcrgndm').css("border","1px solid #D3D3D3");

        $('#qfyst').css("border","2px solid #ec1313");
        alert("Select Qualifying Status");
        $('#qfyst').focus();
        return false;
    
      }
	  

      

      // 

      
      //else if( currency ==''){
        //$('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode').css("border","1px solid #D3D3D3");

       // $('#currency').css("border","2px solid #ec1313");
       // alert("Select Currency Type");
        //$('#currency').focus();
        //return false;
      //}
      //else if( tdoccost ==''){
        //$('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst').css("border","1px solid #D3D3D3");

       // $('#tdoccost').css("border","2px solid #ec1313");
       // alert("Provide The Tender Document Cost In INR");
        //$('#tdoccost').focus();
        //return false;
     // }

      /*else if (!tdoccost.match(numbers)) {
        $('#tdoccost').css("border","2px solid #ec1313");
        alert("Provide Tender Document Cost In Number Or Decimal Format");
        $('#tdoccost').focus();
        return false;
      } */

      /*else if( tprocfee ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost').css("border","1px solid #D3D3D3");

        $('#tprocfee').css("border","2px solid #ec1313");
        alert("Provide The Tender Processing Fee In INR");
        $('#tprocfee').focus();
        return false;
      }*/

     /* else if (!tprocfee.match(numbers)) {
        $('#tprocfee').css("border","2px solid #ec1313");
        alert("Provide Tender Processing Fee In Number Or Decimal Format");
        $('#tprocfee').focus();
        return false;
      }*/

     

     /* else if( cstshpdoc ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp').css("border","1px solid #D3D3D3");

        $('#cstshpdoc').css("border","2px solid #ec1313");
        alert("Provide The Shape of Document Cost");
        $('#cstshpdoc').focus();
        return false;
      }*/

     /* else if( procshpfee ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc').css("border","1px solid #D3D3D3");

        $('#procshpfee').css("border","2px solid #ec1313");
        alert("Provide The Shape of Processing Fee");
        $('#procshpfee').focus();
        return false;
      }*/

     /* else if( jvconsor ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee').css("border","1px solid #D3D3D3");

        $('#jvconsor').css("border","2px solid #ec1313");
        alert("Select The JV/Consortium");
        $('#jvconsor').focus();
        return false;
      }*/

      /*else if( meetpqc ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor').css("border","1px solid #D3D3D3");

        $('#meetpqc').css("border","2px solid #ec1313");
        alert("Select The Type of Meeting PQC");
        $('#meetpqc').focus();
        return false;
      }*/

     /* else if( testrpt ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc').css("border","1px solid #D3D3D3");

        $('#testrpt').css("border","2px solid #ec1313");
        alert("Select The Type of Requirement of The Test Report");
        $('#testrpt').focus();
        return false;
      }*/

      

     

      

      /*else if( techeligjv ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv').css("border","1px solid #D3D3D3");

        $('#techeligjv').css("border","2px solid #ec1313");
        alert("Mention Technical Eligibility - JV");
        $('#techeligjv').focus();
        return false;
      }*/

      /*else if( fineligjv ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv').css("border","1px solid #D3D3D3");

        $('#fineligjv').css("border","2px solid #ec1313");
        alert("Mention Financial Eligibility - JV");
        $('#fineligjv').focus();
        return false;
      }*/

     /* else if((comperiod_yr =='') || isNaN(comperiod_yr)){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv').css("border","1px solid #D3D3D3");

        $('#comperiod_yr').css("border","2px solid #ec1313");
        alert("Mention Years of The Completion Period In Numbers");
        $('#comperiod_yr').focus();
        return false;
      }*/

     /* else if((comperiod_mnth =='') || isNaN(comperiod_mnth)){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv, #comperiod_yr').css("border","1px solid #D3D3D3");

        $('#comperiod_mnth').css("border","2px solid #ec1313");
        alert("Mention Month of The Completion Period In Numbers");
        $('#comperiod_mnth').focus();
        return false;
      }*/

      // else if (comperiod_mnth >=12) {
      //   $('#comperiod_mnth').css("border","2px solid #ec1313");
      //   alert("Month of The Completion Period Can't Be More Than 11");
      //   $('#comperiod_mnth').focus();
      //   return false;
      // }

      /*else if((comperiod_days =='') || isNaN(comperiod_days)){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv, #comperiod_yr, #comperiod_mnth').css("border","1px solid #D3D3D3");

        $('#comperiod_days').css("border","2px solid #ec1313");
        alert("Mention Days of The Completion Period In Numbers");
        $('#comperiod_days').focus();
        return false;
      }*/

      /*else if (comperiod_days >=31) {
        $('#comperiod_days').css("border","2px solid #ec1313");
        alert("Days of The Completion Period Can't Be More Than 30");
        $('#comperiod_days').focus();
        return false;
      }*/

      /*else if( othrcnd ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv, #comperiod_yr, #comperiod_mnth, #comperiod_days').css("border","1px solid #D3D3D3");

        $('#othrcnd').css("border","2px solid #ec1313");
        alert("Mention Any Other Conditions");
        $('#othrcnd').focus();
        return false;
      }*/

     /* else if( payterms ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv, #comperiod_yr, #comperiod_mnth, #comperiod_days, #othrcnd').css("border","1px solid #D3D3D3");

        $('#payterms').css("border","2px solid #ec1313");
        alert("Mention Payment Terms");
        $('#payterms').focus();
        return false;
      }*/

     /* else if( bidval ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv, #comperiod_yr, #comperiod_mnth, #comperiod_days, #othrcnd, #payterms').css("border","1px solid #D3D3D3");

        $('#bidval').css("border","2px solid #ec1313");
        alert("Provide The Bid Validity In Days");
        $('#bidval').focus();
        return false;
      }*/

      /*else if( omperiod ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv, #comperiod_yr, #comperiod_mnth, #comperiod_days, #othrcnd, #payterms, #bidval').css("border","1px solid #D3D3D3");

        $('#omperiod').css("border","2px solid #ec1313");
        alert("Provide O&M Period In Days");
        $('#omperiod').focus();
        return false;
      }*/

      /*else if( penaltycls ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv, #comperiod_yr, #comperiod_mnth, #comperiod_days, #othrcnd, #payterms, #bidval, #omperiod').css("border","1px solid #D3D3D3");

        $('#penaltycls').css("border","2px solid #ec1313");
        alert("Mention Penalty Clause");
        $('#penaltycls').focus();
        return false;
      }*/

     /* else if( ompayterms ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv, #comperiod_yr, #comperiod_mnth, #comperiod_days, #othrcnd, #payterms, #bidval, #omperiod, #penaltycls').css("border","1px solid #D3D3D3");

        $('#ompayterms').css("border","2px solid #ec1313");
        alert("Mention O&M Payment Terms");
        $('#ompayterms').focus();
        return false;
      }

      else if( omterms ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv, #comperiod_yr, #comperiod_mnth, #comperiod_days, #othrcnd, #payterms, #bidval, #omperiod, #penaltycls, #ompayterms').css("border","1px solid #D3D3D3");

        $('#omterms').css("border","2px solid #ec1313");
        alert("Mention O&M Terms");
        $('#omterms').focus();
        return false;
      }

      else if( tdocavl ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv, #comperiod_yr, #comperiod_mnth, #comperiod_days, #othrcnd, #payterms, #bidval, #omperiod, #penaltycls, #ompayterms, #omterms').css("border","1px solid #D3D3D3");

        $('#tdocavl').css("border","2px solid #ec1313");
        alert("Select Whether Tender Document Available Or Not");
        $('#tdocavl').focus();
        return false;
      }

      else if( itemnm ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv, #comperiod_yr, #comperiod_mnth, #comperiod_days, #othrcnd, #payterms, #bidval, #omperiod, #penaltycls, #ompayterms, #omterms, #tdocavl').css("border","1px solid #D3D3D3");

        $('#itemnm').css("border","2px solid #ec1313");
        alert("Mention Item Name");
        $('#itemnm').focus();
        return false;
      }

      else if( itemspecs ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv, #comperiod_yr, #comperiod_mnth, #comperiod_days, #othrcnd, #payterms, #bidval, #omperiod, #penaltycls, #ompayterms, #omterms, #tdocavl, #itemnm').css("border","1px solid #D3D3D3");

        $('#itemspecs').css("border","2px solid #ec1313");
        alert("Mention Item Name");
        $('#itemspecs').focus();
        return false;
      }*/

  <?php //if (!isset($_GET['id'])) { ?>
     
      
      // else if( updcrgndm ==''){
      //   $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv, #comperiod_yr, #comperiod_mnth, #comperiod_days, #othrcnd, #payterms, #bidval, #omperiod, #penaltycls, #ompayterms, #omterms, #tdocavl, #itemnm, #itemspecs, #updtendocs').css("border","1px solid #D3D3D3");

      //   $('#updcrgndm').css("border","2px solid #ec1313");
      //   alert("Upload The Attachments of Corrigendum");
      //   $('#updcrgndm').focus();
      //   return false;
      // }
    <?php // } else { // for update ?>

      // else if( uptendolds =='' && updtendocs ==''){
      //   $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv, #comperiod_yr, #comperiod_mnth, #comperiod_days, #othrcnd, #payterms, #bidval, #omperiod, #penaltycls, #ompayterms, #omterms, #tdocavl, #itemnm, #itemspecs').css("border","1px solid #D3D3D3");

      //   $('#updtendocs').css("border","2px solid #ec1313");
      //   alert("Pick Tender Documents To Upload");
      //   $('#updtendocs').focus();
      //   return false;
      // }

      // else if( updcrgndolds =='' && updcrgndm ==''){
      //   $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv, #comperiod_yr, #comperiod_mnth, #comperiod_days, #othrcnd, #payterms, #bidval, #omperiod, #penaltycls, #ompayterms, #omterms, #tdocavl, #itemnm, #itemspecs, #updtendocs').css("border","1px solid #D3D3D3");

      //   $('#updcrgndm').css("border","2px solid #ec1313");
      //   alert("Upload The Attachments of Corrigendum");
      //   $('#updcrgndm').focus();
      //   return false;
      // }
    <?php // } ?>

      // else if( crgndm ==''){
      //   $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv, #comperiod_yr, #comperiod_mnth, #comperiod_days, #othrcnd, #payterms, #bidval, #omperiod, #penaltycls, #ompayterms, #omterms, #tdocavl, #itemnm, #itemspecs, #updtendocs, #updcrgndm').css("border","1px solid #D3D3D3");

      //   $('#crgndm').css("border","2px solid #ec1313");
      //   alert("Mention Corrigendums");
      //   $('#crgndm').focus();
      //   return false;
      // }

    /*  else if( conawdterms ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv, #comperiod_yr, #comperiod_mnth, #comperiod_days, #othrcnd, #payterms, #bidval, #omperiod, #penaltycls, #ompayterms, #omterms, #tdocavl, #itemnm, #itemspecs, #updtendocs').css("border","1px solid #D3D3D3");

        $('#conawdterms').css("border","2px solid #ec1313");
        alert("Mention Contract Award Terms");
        $('#conawdterms').focus();
        return false;
      }

      else if( othrinfo ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv, #comperiod_yr, #comperiod_mnth, #comperiod_days, #othrcnd, #payterms, #bidval, #omperiod, #penaltycls, #ompayterms, #omterms, #tdocavl, #itemnm, #itemspecs, #updtendocs, #conawdterms').css("border","1px solid #D3D3D3");

        $('#othrinfo').css("border","2px solid #ec1313");
        alert("Provide Other Information");
        $('#othrinfo').focus();
        return false;
      }

      else if( bideng ==''){
        $('#tndrname, #tndrnum, #onsubdt, #offsubdt, #searchdt, #searchby, #segment, #srcweb, #eprcrweb, #departweb, #tndrtype, #cntry, #state, #dprtmnt, #pubdt, #tndrsubmode, #currency, #inrecost, #estquan, #secdpst, #tdoccost, #tprocfee, #emdshp, #cstshpdoc, #procshpfee, #jvconsor, #meetpqc, #testrpt, #genelig, #techelig, #finelig, #geneligjv, #techeligjv, #fineligjv, #comperiod_yr, #comperiod_mnth, #comperiod_days, #othrcnd, #payterms, #bidval, #omperiod, #penaltycls, #ompayterms, #omterms, #tdocavl, #itemnm, #itemspecs, #updtendocs, #conawdterms, #othrinfo').css("border","1px solid #D3D3D3");

        $('#bideng').css("border","2px solid #ec1313");
        alert("Select The Alloted Bidding Engineer");
        $('#bideng').focus();
        return false;
      }*/

      else {
        return true;
      }

    });
  });

</script>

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

<!-- Append of Payment Terms -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addPayTerms"); //Fields wrapper
    var add_button      = $(".Plus"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-6"><div class="form-group"><input type="text" name="payterms[]" id="payterms" class="form-control" placeholder="Terms of Payment" autocomplete="off" required></div></div><button class="btn btn-danger remove_paytrms">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_paytrms", function(e){   // user click on remove text
        e.preventDefault(); 
    $(this).parent('#append').remove(); x--;
    });
  });
</script>
<!-- End of Append of Payment Terms -->

<!-- Append of O&M Payment Terms -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addOMPayTerms"); //Fields wrapper
    var add_button      = $(".Addom"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append1"><div class="col-lg-6"><div class="form-group"><input type="text" name="ompayterms[]" id="ompayterms" class="form-control" placeholder="Terms of O&M Payment" autocomplete="off" required></div></div><button class="btn btn-danger remove_pays">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_pays", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append1').remove(); x--;
    });
  });
</script>
<!-- End of Append of O&M Payment Terms -->

<!-- Append of Any Corrigendum -->
<script type="text/javascript">
  $(document).ready(function() {
    var maxfields = 10; //Maximum input boxes allowed
    var wrapper = $(".addCorrigendum"); //Fields wrapper
    var addbtn = $(".Add"); //Add button ID
  
    var i = 1; //initlal text box count
    $(addbtn).click(function(e){ //on add input button click
      e.preventDefault();
      if(i < maxfields){ //max input box allowed
        i++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append2"><div class="col-lg-6 col-md-8"><div class="form-group"><input type="text" class="form-control" name="crgndm[]" id="crgndm" autocomplete="off" placeholder="any corrigendum" required></div></div><button class="btn btn-danger remove_crgndm">X</button></div>'); //add input box
      }
    });

    $(wrapper).on("click",".remove_crgndm", function(e){ //user click on remove text
      e.preventDefault();
      $(this).parent('#append2').remove();
      i--;
    });
  });
</script>
<!-- End of Append of Any Corrigendum -->

<!-- Append of Contract Award Terms -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addConAwdTerms"); //Fields wrapper
    var add_button      = $(".Addcons"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append3"><div class="col-lg-6"><div class="form-group"><input type="text" name="conawdterms[]" id="conawdterms" class="form-control" placeholder="Mention Contract Award Terms" autocomplete="off" required></div></div><button class="btn btn-danger remove_conts">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_conts", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append3').remove(); x--;
    });
  });
</script>
<!-- End of Append of Contratct Award Terms -->

<!-- Append of Other Information -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addOthrInfo"); //Fields wrapper
    var add_button      = $(".Addinfo"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append4"><div class="col-lg-6"><div class="form-group"><input type="text" name="othrinfo[]" id="othrinfo" class="form-control" placeholder="Mention other information" autocomplete="off" required></div></div><button class="btn btn-danger remove_info">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_info", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append4').remove(); x--;
    });
  });
</script>
<!-- End of Append of Other Information -->

<!-- Append of Upload Tender Docs -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addTenDocs"); //Fields wrapper
    var add_button      = $(".Addtd"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append5"><div class="col-lg-8"><div class="form-group"><input type="file" name="updtendocs[]" id="updtendocs" class="form-control"></div></div><button class="btn btn-danger remove_tend">X</button></div>');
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
    var max_fields      = 10; //Maximum input boxes allowed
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

<!-- Append of Technical Specifications -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addTechSpecs"); //Fields wrapper
    var add_button      = $(".Addts"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="row" id="append7"><div class="col-lg-3"><div class="form-group"> <label for="itemnm">Item Name</label> <input type="text" class="form-control" name="itemnm[]" id="itemnm" placeholder="Item Name" autocomplete="off"> </div></div><div class="col-lg-4"><div class="form-group"> <label for="itemspecs">Item Specifications</label> <input type="text" class="form-control" name="itemspecs[]" id="itemspecs" placeholder="Item Name" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="itemattach">Attachment</label><input type="file" class="form-control" name="itemattach[]" id="itemattach"></div></div><button class="btn btn-danger remove_tspec" style="margin-top: 22px;">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_tspec", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append7').remove(); x--;
    });
  });
</script>
<!-- End of Append of Technical Specifications -->

<!-- Script for DateTimepickers -->
<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2,#datetimepicker5,#datetimepicker8').datetimepicker({
      format:'DD-MM-YYYY LT',//
    });

    $('#datetimepicker3,#datetimepicker4,#datetimepicker6,#datetimepicker7').datetimepicker({
      format:'DD-MM-YYYY',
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
        <?php if(isset($delmsg)) { echo "<i style=color:#b30101;>".$delmsg."</i>"; } ?>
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
                  <textarea class="form-control" name="rjctn" id="rjctn" rows="3" placeholder="Name of The Tender" autocomplete="off" style="resize: none;border: 3px solid red;"><?php if(isset($_GET['id'])) { echo $fthrsn->rjct_rsn; } ?></textarea>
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
              <!-- <div class="col-lg-5 col-md-5">
                <div class="form-group">
                    <label for="tndrcode">Tender Code</label> -->
                    <?php
                      // $fth = mysqli_query($con,"SELECT tndrcode FROM `tend_searching` ORDER BY tndrcode DESC");
                      // $nrows = mysqli_num_rows($fth);
                      // if ($nrows > 0) {
                      //   $rows = mysqli_fetch_object($fth);
                      //   $tndcode = $rows->tndrcode+1;
                      // }
                      // else {
                      //   $tndcode = 1;
                      // }
                    ?>
                    <!-- <input type="text" class="form-control" name="tndrcode" id="tndrcode" value="<?php // if(isset($_GET['id'])) { echo $row->tndrcode; } else { echo $tndcode; } ?>" readonly>
                </div>
              </div> -->
            </div>
            <div class="col-lg-12">
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="tndrnum">Tender Number</label>
                  <input type="text" class="form-control" name="tndrnum" id="tndrnum" placeholder="Number of The Tender" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->tndrnum; } ?>">
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="tndrid">Tender ID</label>
                  <input type="text" class="form-control" name="tndrid" id="tndrid" placeholder="Mention The Tender ID" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->tndrid; } ?>">
                </div>
              </div>
              <div class="col-lg-3 col-md-6">
                <div class="form-group">
                 <label for="tndorg">Tender Organisation</label>
                  <select class="form-control" name="tndorg" id="tndorg">
                   <?php
                        if (isset($_GET['id'])) {
                          $gettor = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1' AND `id`='$row->tndorg'");
                          $fthor = mysqli_fetch_object($gettor);
                          echo '<option value="'. $fthor->id . '">' . $fthor->organisation .'</option>';
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <?php
                        $gettorg = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1'");
                        while ($fthorg = mysqli_fetch_object($gettorg)) {
                          echo "<option value='$fthorg->id'>".$fthorg->organisation."</option>";
                        }                        
                      ?>
                  </select>
                </div>
              </div>
                <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="state">State</label>
                  <select name="state" class="form-control" id="state">
                    <?php
                      if (isset($_GET['id'])) { // update purpose
                        $fthqry = mysqli_query($con, "SELECT x.*, y.sname FROM `tend_searching` x, `tend_state` y WHERE x.`state`= y.`id` AND x.`id`=".$_GET['id']);
                        $getqry = mysqli_fetch_object($fthqry);

                        echo '<option value="'. $getqry->id . '">' . $getqry->sname .'</option>';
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
			<div class="col-lg-4 col-md-6">
                <div class="form-group">
                  <label for="pubdt">Bid Publish Date</label>
                  <div class='input-group date' id='datetimepicker4'>
                    <input type="text" name="pubdt" id="pubdt" class="form-control" placeholder="dd-mm-yyyy" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo date("d-m-Y", strtotime($row->pubdt)); } ?>">
                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div>
                </div>
              </div>
			  
              <div class="col-lg-4 col-md-6">
                <div class="form-group">
                  <label for="onsubdt">Submission Last Date (Online)</label>
                  <div class='input-group date' id='datetimepicker1'>
                    <input type="text" name="onsubdt" id="onsubdt" class="form-control" placeholder="dd-mm-yyyy" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo date("d-m-Y H:i", strtotime($row->onsubdt)); } ?>">
                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div> 
                </div>
              </div>
			  
			   <div class="col-lg-4 col-md-6">
                <div class="form-group">
                  <label for="offsubdt">Submission Last Date (Offline)</label>
                  <div class='input-group date' id='datetimepicker2'>
                    <input type="text" name="offsubdt" id="offsubdt" class="form-control" placeholder="dd-mm-yyyy" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo date("d-m-Y H:i", strtotime($row->offsubdt)); } ?>">
                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div> 
                </div>
              </div>
       
            </div>
			
			
			<div class="col-lg-12">
             <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="bidmeetdt">Pre-Bid Meeting Date & Time</label>
                  <div class='input-group date' id='datetimepicker5'>
                    <input type="text" name="bidmeetdt" id="bidmeetdt" class="form-control" placeholder="dd-mm-yyyy" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo date("d-m-Y H:i", strtotime($row->bidmeetdt)); } ?>">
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
                    <input type="text" name="tchbidodt" id="tchbidodt" class="form-control" placeholder="dd-mm-yyyy" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo date("d-m-Y", strtotime($row->tchbidodt)); } ?>">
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
                        echo '<option value="'. $row->tndrsubmode . '">' . $row->tndrsubmode .'</option>';;
                      }
                    ?>
                    <option value="">--- Select ---</option>
                    <option value="Online">Online</option>
                    <option value="Offline">Offline</option>
                    <option value="Online & Offline">Online & Offline</option>
                    <!-- <option value="Online & Offline (TD Fee & EMD)">Online & Offline (TD Fee & EMD)</option> -->
                  </select>
                </div>
              </div>
			  
			   <div class="col-lg-3 col-md-6">
                <div class="form-group"><!--Not right only for check -->
                  <label for="subdt">Submission Date</label>
                  <div class='input-group date' id='datetimepicker8'>
                    <input type="text" name="subdt" id="subdt" class="form-control" placeholder="dd-mm-yyyy" autocomplete="off" value="<?php //if(isset($_GET['id'])) { echo date("d-m-Y H:i", strtotime($row->onsubdt)); } ?>">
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
                  <select class="form-control" name="searchby" id="searchby">
                    <?php
                      if (isset($_GET['id'])) {
                        $getsb = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`=".$row->searchby);
                        $fthsb = mysqli_fetch_object($getsb);
                        echo '<option value="'. $row->searchby . '">' . $fthsb->fullname .'</option>';
                      }
                    ?>
                    <option value="">--- Select ---</option>
                    <?php
                      $fthq = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                      while ($getq = mysqli_fetch_object($fthq)) {
                        echo '<option value="'. $getq->id . '">' . $getq->fullname .'</option>';
                      }
                    ?>
                  </select>
                </div>
              </div>
			  
			  <div class="col-lg-3">
                <div class="form-group">
                  <label for="searchdt">Search Date</label>
                  <div class='input-group date' id='datetimepicker3'>
                    <input type="text" name="searchdt" id="searchdt" class="form-control" placeholder="dd-mm-yyyy" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo date("d-m-Y", strtotime($row->searchdt)); } ?>">
                    <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                  </div> 
                </div>
              </div>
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
                        $getdprt = mysqli_query($con, "SELECT * FROM `tend_department` WHERE `status`='1' AND `id`=".$row->dprtmnt);
                        $fthdprt = mysqli_fetch_object($getdprt);
                        echo '<option value="'. $row->dprtmnt . '">' . $fthdprt->department .'</option>';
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
                        echo '<option value="'. $row->prjtyp . '">' . $row->prjtyp .'</option>';;
                      }
                    ?>
                    <option value="">--- Select ---</option>
                    <option value="Solar">Solar</option>
                    <option value="Electrical">Electrical</option>
                    <option value="Mechanical">Mechanical</option>
                    <option value="Civil">Civil</option>
                  </select>
                </div>
              </div>
			  <div class="col-lg-3">
                <div class="form-group">
                  <label for="segment">Segment</label>
                  <select class="form-control" name="segment" id="segment">
                    <?php
                      if (isset($_GET['id'])) {
                        echo '<option value="'. $row->segment . '">' . $row->segment .'</option>';;
                      }
                    ?>
                    <option value="">--- Select ---</option>
                    <option value="WTP">WTP</option>
                    <option value="STP">STP</option>
                    <option value="Meter">Meter</option>
                    <option value="Medical Equipment">Medical Equipment</option>
                    <option value="Other">Other</option>
                  </select>
                </div>
              </div>
			  
			  <div class="col-lg-3">
                <div class="form-group">
                  <label for="tndrtype">Type of Tender</label>
                  <select name="tndrtype" id="tndrtype" class="form-control">
                    <?php
                      if (isset($_GET['id'])) {
                        echo '<option value="'. $row->tndrtype . '">' . $row->tndrtype .'</option>';;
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
                  <label for="slcttd">Type of Selected Tender</label>
                  <select name="slcttd" id="slcttd" class="form-control">
                    <?php
                      if (isset($_GET['id'])) {
                        echo '<option value="'. $row->slcttd . '">' . $row->slcttd .'</option>';;
                      }
                    ?>
                    <option value="">--- Select ---</option>
                    <option value="CAPEX">CAPEX</option>
                    <option value="EMPALMENT">EMPALMENT</option>
					<option value="RATE CONTRACT">RATE CONTRACT</option>
					<option value="RESCO">RESCO</option>
                  </select>
                </div>
              </div>
			  
            </div>
			
			<legend><h5><b style="color: #752c2c;">Finance:</b></h5></legend>
		 <div class="col-lg-12">
			  <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="estquan">Estimated Quantity</label>
                  <input type="text" name="estquan" id="estquan" class="form-control" placeholder="Estimated Quantity" value="<?php if(isset($_GET['id'])) { echo $row->estquan; } ?>" autocomplete="off">
                </div>
              </div>
			  
			   <div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="inrecost">Estimated Cost (INR)</label>
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" name="inrecost" id="inrecost" class="form-control" placeholder="9699.99" value="<?php if(isset($_GET['id'])) { echo $row->inrecost; } ?>" autocomplete="off">
                  </div>
                </div>
              </div>
			<div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="secdpst">EMD/Security Deposit (INR)</label>
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" name="secdpst" id="secdpst" class="form-control" placeholder="9699.99" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->secdpst; } ?>">
                  </div>
                </div>
              </div>
			<div class="col-lg-3 col-md-6">
                <div class="form-group">
                  <label for="emdshp">Shape of EMD</label>
                  <input type="text" name="emdshp" id="emdshp" class="form-control" placeholder="EMD Shape" autocomplete="off" value="<?php if(isset($_GET['id'])) { echo $row->emdshp; } ?>">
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
            <legend><h5><b style="color: #752c2c;">Terms & Others:</b></h5></legend>
        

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
                    
                    $c = 1;
                    while($gettd=mysqli_fetch_object($tdqry)) {
                  ?>
                  <div id="append5" class="col-lg-12">
                    <div class="col-lg-8 col-md-8">
                      <div class="form-group">
                        <input type="text" class="form-control" name="updtendocs[]" id="updtendocs" value="<?php echo $gettd->updtendocs;?>" readonly>
                      </div>
                    </div>
                    <button class="btn btn-danger remove_tend"><b>X</b></button>
                  </div>
                  <!-- // -->
                  <?php $c++; }  } ?>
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
                    
                    $f = 1;
                    while($getcat=mysqli_fetch_object($crqry)) {
                  ?>
                  <div id="append6" class="col-lg-12">
                    <div class="col-lg-8 col-md-8">
                      <div class="form-group">
                        <input type="text" class="form-control" name="updcrgndm[]" id="updcrgndm" value="<?php echo $getcat->updcrgndm;?>" autocomplete="off" readonly>                                              
                      </div>
                    </div>
                    <button class="btn btn-danger remove_corri"><b>X</b></button>
                  </div>
                  <!-- // -->
                  <?php $f++; }  } ?>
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
                        echo '<option value="'. $row->qfyst . '">' . $row->qfyst .'</option>';
                      }
                    ?>
            
                      <option value="">--- Select Qualifying ---</option>
                      <option value="Yes">Yes</option>
                      <option value="No">No</option>
                    </select>
                  </div>
                </div>
			</div>

          <?php
            // if (isset($_GET['id'])) {
            //   $tndnm = $row->tndrnum;
            //   $isbidavl = mysqli_query($con, "SELECT * FROM `tend_techbid` WHERE `tndrnum`='$tndnm'");
            //   $cntbid = mysqli_num_rows($isbidavl);

            //   if ($cntbid == 0) {
          ?>
            <div class="col-lg-12">
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="bideng">Alloted Bidding Engineer</label>
                  <select name="bideng" class="form-control" id="bideng">
                  <?php
                    // update purpose
                    if (isset($_GET['id']) && ($row->is_bid_done == 1)) { // Searching Done, Bid Also Added
                      $enggid = $row->bideng;
                      $fqry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$enggid'");
                      $gqry = mysqli_fetch_object($fqry);

                      echo '<option value="'. $gqry->id . '">' . $gqry->fullname .'</option>';
                    }

                    else if (isset($_GET['id']) && ($row->is_bid_done == 0)) { // Searching Done, Bid Not Added

                      $enggid = $row->bideng;
                      $fqry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$enggid'");
                      $gqry = mysqli_fetch_object($fqry);
                      echo '<option value="'. $gqry->id . '">' . $gqry->fullname .'</option>';
                  ?> 
                    <option value="">--- Select ---</option>
                  <?php
                      $bidqry = "SELECT * FROM `mstr_emp` where `status`='1' ORDER BY `fullname` ASC"; 
                      $fetbidqry=mysqli_query($con, $bidqry);

                      while ($getbid = mysqli_fetch_object($fetbidqry))
                      { 
                        echo '<option value="'. $getbid->id . '">' . $getbid->fullname .'</option>';
                      }
                    } else { // Add New Searching
                  ?>
                    <option value="">--- Select ---</option>
                  <?php
                      $bidqry = "SELECT * FROM `mstr_emp` where `status`='1' ORDER BY `fullname` ASC"; 
                      $fetbidqry=mysqli_query($con, $bidqry);

                      while ($getbid = mysqli_fetch_object($fetbidqry))
                      { 
                        echo '<option value="'. $getbid->id . '">' . $getbid->fullname .'</option>';
                      }
                    }
                  ?>
                  </select>
                </div>
              </div>

              <div class="col-lg-4">
                <div class="form-group">
                  <label for="costeng">Alloted Costing Engineer</label>
                  <select name="costeng" id="costeng" class="form-control">
                  <?php
                    if (isset($_GET['id'])) {
                      $cstengid = $row->costeng;
                      $cengqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$cstengid'");
                      $gtceng = mysqli_fetch_object($cengqr);
                      echo "<option value='".$gtceng->id."'>".$gtceng->fullname."</option>";
                    }
                  ?>
                    <option value="">--- Select ---</option>
                  <?php
                    $cstqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                    while ($getcst = mysqli_fetch_object($cstqr)) {
                      echo "<option value='".$getcst->id."'>".$getcst->fullname."</option>";
                    }
                  ?>
                  </select>
                </div>
              </div>

              <div class="col-lg-4">
                <div class="form-group">
                  <label for="testeng">Alloted Testing Engineer</label>
                  <select name="testeng" id="testeng" class="form-control">
                  <?php
                    if (isset($_GET['id'])) {
                      $tstengid = $row->testeng;
                      $tengqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$tstengid'");
                      $gtteng = mysqli_fetch_object($tengqr);
                      echo "<option value='".$gtteng->id."'>".$gtteng->fullname."</option>";
                    }
                  ?>
                    <option value="">--- Select ---</option>
                  <?php
                    $cstqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                    while ($getcst = mysqli_fetch_object($cstqr)) {
                      echo "<option value='".$getcst->id."'>".$getcst->fullname."</option>";
                    }
                  ?>
                  </select>
                </div>
              </div>
            </div>         
          </fieldset>
      <div>
      
      
      </div>

          <?php if (isset($_GET['id']) && $row->approval_stage == 0) { ?>
          <div class="col-lg-12">
            <input type="submit" name="upreapply" id="upreapply" value="Update & Re-Apply" class="btn btn-success mr-2" style="float:right;">
          </div>
        <?php } else { ?>
          <div class="col-lg-12">
            <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upusrsbmt"; } else { echo "usrsbmt"; } ?>" id="usrsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD";} ?>" class="btn btn-success mr-2" style="float:right;">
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
