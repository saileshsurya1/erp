<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  if (isset($_GET['sid'])) {
    $sid = $_GET['sid'];
	//$costeng = $_GET['costeng'];
    $srch = mysqli_query($con, "SELECT * FROM `tend_searching` WHERE `status`='1' AND `id`='$sid'");
    $fthsrch = mysqli_fetch_object($srch);
  }
?>



<?php
  $history="-1"; // Variable set for History back to just 1 recent page.

  if(isset($_POST['usrsbmt'])) // Add query
  {
    $srch_id = $_GET['sid'];
    $tndrnum = $fthsrch->tndrnum;
	//$costengg = $fetch->costengg;
    $unique_code = mysqli_real_escape_string($con, $_POST['unique_code']);
    $bidcmpny = mysqli_real_escape_string($con, $_POST['bidcmpny']);
    $chklst = mysqli_real_escape_string($con, $_POST['chklst']);
    //$bidsheet = mysqli_real_escape_string($con, $_POST['bidsheet']);
   // $cststs = mysqli_real_escape_string($con, $_POST['cststs']);
    //$prcbid = mysqli_real_escape_string($con, $_POST['prcbid']);
    //$ltrnum1 = mysqli_real_escape_string($con, $_POST['ltrnum1']);
   // $ltrnum2 = mysqli_real_escape_string($con, $_POST['ltrnum2']);
    $etpsts = mysqli_real_escape_string($con, $_POST['etpsts']);
    $tstrpt = mysqli_real_escape_string($con, $_POST['tstrpt']);
    $bidduedt = date("Y-m-d", strtotime($_POST['bidduedt']));
    $trgtdt = date("Y-m-d", strtotime($_POST['trgtdt']));
    $preparedt = date("Y-m-d", strtotime($_POST['preparedt']));
    $bidengg = mysqli_real_escape_string($con, $_POST['bidengg']);
    $costengg = mysqli_real_escape_string($con, $_POST['costengg']);
    $testengg = mysqli_real_escape_string($con, $_POST['testengg']);
    $smplsub = mysqli_real_escape_string($con, $_POST['smplsub']);
    //$smplmnf = mysqli_real_escape_string($con, $_POST['smplmnf']);
    //$smlsubdtl = mysqli_real_escape_string($con, $_POST['smlsubdtl']);
    $actsubdtol = date("Y-m-d", strtotime($_POST['actsubdtol']));
    $tchbidopn = mysqli_real_escape_string($con, $_POST['tchbidopn']);
    $actsubdtoff = date("Y-m-d", strtotime($_POST['actsubdtoff']));
    $submode = mysqli_real_escape_string($con, $_POST['submode']);
    $fncbidopn = mysqli_real_escape_string($con, $_POST['fncbidopn']);

    //$updprcbid_name = time().$_FILES['updprcbid']['name'];
    //$updprcbid_tmpname = $_FILES['updprcbid']['tmp_name'];

    $upldrpt_name = time().$_FILES['upldrpt']['name'];
    $upldrpt_tmpname = $_FILES['upldrpt']['tmp_name'];

    $updackn_name = time().$_FILES['updackn']['name'];
    $updackn_tmpname = $_FILES['updackn']['tmp_name'];

    $created_on = date('Y-m-d H:i:s');

    //move_uploaded_file($updprcbid_tmpname, 'uploads/techbid/pricebid/'.$updprcbid_name);
    move_uploaded_file($upldrpt_tmpname, 'uploads/techbid/testreport/'.$upldrpt_name);
    move_uploaded_file($updackn_tmpname, 'uploads/techbid/acknowledgement/'.$updackn_name);
    
    // Main Table Insertion
    $insquery = "INSERT INTO `tend_techbid` (`srch_id`, `unique_code`, `tndrnum`, `bidcmpny`, `chklst`, `etpsts`, `tstrpt`, `upldrpt`, `bidduedt`, `trgtdt`, `preparedt`, `bidengg`, `costengg`, `testengg`, `smplsub`, `actsubdtol`, `tchbidopn`, `actsubdtoff`, `submode`, `fncbidopn`, `updackn`, `created_on`, `status`) VALUES ('$srch_id', '$unique_code', '$tndrnum', '$bidcmpny', '$chklst', '$etpsts', '$tstrpt', '$upldrpt_name', '$bidduedt', '$trgtdt', '$preparedt', '$bidengg', '$costengg', '$testengg', '$smplsub','$actsubdtol', '$tchbidopn', '$actsubdtoff', '$submode', '$fncbidopn', '$updackn_name', '$created_on', '1')";

    $sql = mysqli_query($con, $insquery);

    if ($sql) {

      // Upload Check List/Bid Sheet
        $cnt = count($_FILES['upldlstsht']['name']);

        for($i = 0; $i < $cnt; $i++) {

          $flnm = pathinfo($_FILES['upldlstsht']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['upldlstsht']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["upldlstsht"]["tmp_name"][$i], 'uploads/techbid/checklist/'.$docs);          
          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_checklist` (`unq_code`, `upldlstsht`, `status`) VALUES ('$unique_code', '$docs', '1')");
        }
      // End of Upload Check List/Bid Sheet


      // Technical Documents
        $cnt = count($_FILES['uptechdocs']['name']);

        for($i = 0; $i < $cnt; $i++) {

          $flnm = pathinfo($_FILES['uptechdocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['uptechdocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["uptechdocs"]["tmp_name"][$i], 'uploads/techbid/techdocs/'.$docs);
		  
		   $docname =  mysqli_real_escape_string($con, $_POST['docname'][$i]);  

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_techdocs` (`unq_code`,`docname`, `uptechdocs`, `status`) VALUES ('$unique_code','$docname', '$docs', '1')");
		  //echo "INSERT INTO `tend_techbid_techdocs` (`unq_code`,`docname`, `uptechdocs`, `status`) VALUES ('$unique_code','$docname', '$docs', '1')" ;
        }
      // End of Technical Documents

      // Financial Documents
       $cnt = count($_FILES['upfindocs']['name']);
		
		//echo $cnt;
		//exit();

        for($i = 0; $i < $cnt; $i++) {

          $flnm = pathinfo($_FILES['upfindocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['upfindocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["upfindocs"]["tmp_name"][$i], 'uploads/techbid/financedocs/'.$docs);
		  
		  $docnamef =  mysqli_real_escape_string($con, $_POST['docnamef'][$i]);//add for docnamef

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_findocs` (`unq_code`, `docnamef`,`upfindocs`, `status`) VALUES ('$unique_code', '$docnamef','$docs', '1')");
		 // echo "INSERT INTO `tend_techbid_findocs` (`unq_code`, `docnamef`,`upfindocs`, `status`) VALUES ('$unique_code', '$docnamef','$docs', '1')";
        }
      // End of Financial Documents

      // Supporting Documents
        $cnt = count($_FILES['sptdocs']['name']);

        for($i = 0; $i < $cnt; $i++) {

          $flnm = pathinfo($_FILES['sptdocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['sptdocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["sptdocs"]["tmp_name"][$i], 'uploads/techbid/supportdocs/'.$docs);

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_supportdocs` (`unq_code`, `sptdocs`, `status`) VALUES ('$unique_code', '$docs', '1')");
        }
      // End of Supporting Documents

      // Upgraded Documents
        $cnt = count($_FILES['upgrddocs']['name']);

        for($i = 0; $i < $cnt; $i++) {

          $flnm = pathinfo($_FILES['upgrddocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['upgrddocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["upgrddocs"]["tmp_name"][$i], 'uploads/techbid/upgrds/'.$docs);

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_upgradedocs` (`unq_code`, `upgrddocs`, `status`) VALUES ('$unique_code', '$docs', '1')");
        }
      // End of Upgraded Documents

      // JV Documents
        $cnt = count($_FILES['jvdocs']['name']);

        for($i = 0; $i < $cnt; $i++) {

          $flnm = pathinfo($_FILES['jvdocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['jvdocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["jvdocs"]["tmp_name"][$i], 'uploads/techbid/jvdocs/'.$docs);

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_jvdocs` (`unq_code`, `jvdocs`, `status`) VALUES ('$unique_code', '$docs', '1')");
        }
      // End of JV Documents

      // Scope of Work
        $num = count($_POST['scpwrk']);

        for($i = 0; $i < $num; $i++) {

          if($_POST['scpwrk'][0]!="") {

            $scpwrk =  mysqli_real_escape_string($con, $_POST['scpwrk'][$i]);

            $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_workscope` (`unq_code`, `scpwrk`, `status`) VALUES ('$unique_code', '$scpwrk', '1')");
          }
        }
      // End of Scope of Work

      // Uplaod Corrigendums
        $cnt = count($_FILES['upcr']['name']);

        for($i = 0; $i < $cnt; $i++) {

          $flnm = pathinfo($_FILES['upcr']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['upcr']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["upcr"]["tmp_name"][$i], 'uploads/techbid/corrigendums/'.$docs);

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_crgndm` (`unq_code`, `upcr`, `status`) VALUES ('$unique_code', '$docs', '1')");
        }
      // End of Uplaod Corrigendums
	  
	  //sample submission
	  $cnt = count($_POST['smplmnf']);
		//echo $cnt;
		//exit();

        for($i = 0; $i < $cnt; $i++) {
		
         $smplmnf =  mysqli_real_escape_string($con, $_POST['smplmnf'][$i]); 
          $smlsubdtl =  mysqli_real_escape_string($con, $_POST['smlsubdtl'][$i]); 		 
		  

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_sampsub` (`unq_code`,`smplmnf`, `smlsubdtl`, `status`) VALUES ('$unique_code','$smplmnf', '$smlsubdtl', '1')");
		  
		 //echo "$insqry";
		  //echo "INSERT INTO `tend_techbid_sampsub` (`unq_code`,`smplmnf`, `smlsubdtl`, `status`) VALUES ('$unique_code','$smplmnf', '$smlsubdtl', '1')" ; 
		  
        }

      if ($insqry) {
        $updbidinsrch = mysqli_query($con, "UPDATE `tend_searching` SET `is_bid_done`='1' WHERE `tndrnum`='$tndrnum'");

        if ($updbidinsrch) {
          $msg = "<p style='color:#1578a5;'><strong>Tech Bidding details has been added successfully</strong></p>";
        }
      }
      else {
        $msg = "<p style='color:#c40e0e;'><strong>Tech Bidding details can't be added or Similar data already exist</strong></p>";
      }
    }
  }
?>

<?php

  if (isset($_POST['upusrsbmt'])) // Update Query
  {
    $sid = $_GET['sid'];
    $id = $_GET['id'];
    $tndrnum = $fthsrch->tndrnum;
    $unique_code = mysqli_real_escape_string($con, $_POST['unique_code']);
    $bidcmpny = mysqli_real_escape_string($con, $_POST['bidcmpny']);
    $chklst = mysqli_real_escape_string($con, $_POST['chklst']);
    //$bidsheet = mysqli_real_escape_string($con, $_POST['bidsheet']);
    //$cststs = mysqli_real_escape_string($con, $_POST['cststs']);
    //$prcbid = mysqli_real_escape_string($con, $_POST['prcbid']);
    //$ltrnum1 = mysqli_real_escape_string($con, $_POST['ltrnum1']);
    //$ltrnum2 = mysqli_real_escape_string($con, $_POST['ltrnum2']);
    $etpsts = mysqli_real_escape_string($con, $_POST['etpsts']);
    $tstrpt = mysqli_real_escape_string($con, $_POST['tstrpt']);
    $bidduedt = date("Y-m-d", strtotime($_POST['bidduedt']));
    $trgtdt = date("Y-m-d", strtotime($_POST['trgtdt']));
    $preparedt = date("Y-m-d", strtotime($_POST['preparedt']));
    $bidengg = mysqli_real_escape_string($con, $_POST['bidengg']);
    $costengg = mysqli_real_escape_string($con, $_POST['costengg']);
    $testengg = mysqli_real_escape_string($con, $_POST['testengg']);
    $smplsub = mysqli_real_escape_string($con, $_POST['smplsub']);
   // $smplmnf = mysqli_real_escape_string($con, $_POST['smplmnf']);
    //$smlsubdtl = mysqli_real_escape_string($con, $_POST['smlsubdtl']);
    $actsubdtol = date("Y-m-d", strtotime($_POST['actsubdtol']));
    $tchbidopn = mysqli_real_escape_string($con, $_POST['tchbidopn']);
    $actsubdtoff = date("Y-m-d", strtotime($_POST['actsubdtoff']));
    $submode = mysqli_real_escape_string($con, $_POST['submode']);
    $fncbidopn = mysqli_real_escape_string($con, $_POST['fncbidopn']);

    $created_on = date('Y-m-d H:i:s');

    //if($_POST['prcbidold']!='' && $_FILES['updprcbid']['name']== FALSE) {
      //$updprcbid_name = $_POST['prcbidold']; // old value
    //}
    
    //else {
      //$updprcbid_name = time().'-'.$_FILES['updprcbid']['name'];
      //$updprcbid_tmpname = $_FILES['updprcbid']['tmp_name'];
      //move_uploaded_file($updprcbid_tmpname, 'uploads/techbid/pricebid/'.$updprcbid_name);
   // } 

    if($_POST['rptold']!='' && $_FILES['upldrpt']['name']== FALSE) {
      $upldrpt_name = $_POST['rptold']; // old value
    }
    
    else {
      $upldrpt_name = time().'-'.$_FILES['upldrpt']['name'];
      $upldrpt_tmpname = $_FILES['upldrpt']['tmp_name'];
      move_uploaded_file($upldrpt_tmpname, 'uploads/techbid/testreport/'.$upldrpt_name);
    }

    if($_POST['acknold']!='' && $_FILES['updackn']['name']== FALSE) {
      $updackn_name = $_POST['acknold']; // old value
    }
    
    else {
      $updackn_name = time().'-'.$_FILES['updackn']['name'];
      $updackn_tmpname = $_FILES['updackn']['tmp_name'];
      move_uploaded_file($updackn_tmpname, 'uploads/techbid/acknowledgement/'.$updackn_name);
    }


    $updqry = "UPDATE `tend_techbid` SET `srch_id`='$sid',`unique_code`='$unique_code',`tndrnum`='$tndrnum',`bidcmpny`='$bidcmpny',`chklst`='$chklst',`etpsts`='$etpsts',`tstrpt`='$tstrpt',`upldrpt`='$upldrpt_name',`bidduedt`='$bidduedt',`trgtdt`='$trgtdt',`preparedt`='$preparedt',`bidengg`='$bidengg',`costengg`='$costengg',`testengg`='$testengg',`smplsub`='$smplsub',`actsubdtol`='$actsubdtol',`tchbidopn`='$tchbidopn',`actsubdtoff`='$actsubdtoff',`submode`='$submode',`fncbidopn`='$fncbidopn',`updackn`='$updackn_name' WHERE `id`=".$id;

    $updsql = mysqli_query($con, $updqry);

    if ($updsql) {

      // Scope Of Work
        $dltsw = mysqli_query($con , "DELETE FROM `tend_techbid_workscope` WHERE `unq_code`='$_POST[unique_code]'");

        $cnt_sw = count($_POST['scpwrk']);

        for($k = 0; $k < $cnt_sw;  $k++) {

          $unq_code = $_POST['unique_code'];
          $scpwrk = mysqli_real_escape_string($con, $_POST['scpwrk'][$k]);
      
          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_workscope` (`unq_code`, `scpwrk`, `status`) VALUES ('$unq_code','$scpwrk', '1')");
        }
      // End of Scope Of Work


      // Upload Check list Or Bid Sheet

        //First Delete all the records from the database before any action
        $dltcl = mysqli_query($con , "DELETE FROM `tend_techbid_checklist` WHERE `unq_code`='$_POST[unique_code]'"); 

        $uncd = $_POST['unique_code'];

        // When Previous Inserted data fetched but No New Files added
        if(isset($_POST['upldlstsht'][0])!='' && empty($_FILES['upldlstsht']['name']))
        {

          $cl_docs = count($_POST['upldlstsht']);
          
          for ($x=0; $x < $cl_docs; $x++)
          { // start loop

            $docs = $_POST['upldlstsht'][$x];

            $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_checklist` (`unq_code`, `upldlstsht`, `status`) VALUES ('$uncd','$docs','1')");
          }

        }

        // When Previous Inserted data fetched and New Files also added
        else if(isset($_POST['upldlstsht'][0])!='' && $_FILES['upldlstsht']['name']== TRUE)
        {

          $cl_docs = count($_POST['upldlstsht']);

          for ($x=0; $x < $cl_docs; $x++) 
          { // start loop

            $docs = $_POST['upldlstsht'][$x];

            $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_checklist` (`unq_code`, `upldlstsht`, `status`) VALUES ('$uncd','$docs','1')");
          }

          
          $cl_files = count($_FILES['upldlstsht']['name']);

          for ($x=0; $x < $cl_files; $x++) 
            { // start loop
              
              $flnm = pathinfo($_FILES['upldlstsht']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['upldlstsht']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$x.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["upldlstsht"]["tmp_name"][$x], 'uploads/techbid/checklist/'.$docs);

              $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_checklist` (`unq_code`, `upldlstsht`, `status`) VALUES ('$uncd','$docs','1')");
            }
          }


          // When fetched all Previous Inserted data deleted and only New Files added
          else {

            $cl_files = count($_FILES['upldlstsht']['name']);

            for ($x=0; $x < $cl_files; $x++) 
            { // start loop

              $flnm = pathinfo($_FILES['upldlstsht']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['upldlstsht']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$x.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["upldlstsht"]["tmp_name"][$x], 'uploads/techbid/checklist/'.$docs);
           
              $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_checklist` (`unq_code`, `upldlstsht`, `status`) VALUES ('$uncd','$docs','1')");
            }
          }
      // End of Upload Check list Or Bid Sheet


      // Technical Documents

        //First Delete all the records from the database before any action
        $dlttd = mysqli_query($con , "DELETE FROM `tend_techbid_techdocs` WHERE `unq_code`='$_POST[unique_code]'"); 

        $uncd = $_POST['unique_code'];

        // When Previous Inserted data fetched but No New Files added
        if(isset($_POST['uptechdocs'][0])!='' && empty($_FILES['uptechdocs']['name']))
        {
          $td_docs = count($_POST['uptechdocs']);
          
          for ($x=0; $x < $td_docs; $x++)
          { // start loop
            $docname =  mysqli_real_escape_string($con, $_POST['docname'][$x]);
			//echo $docname;
            $docs = $_POST['uptechdocs'][$x];
		
            $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_techdocs` (`unq_code`, `docname`,`uptechdocs`, `status`) VALUES ('$uncd','$docname','$docs','1')");
			//echo "INSERT INTO `tend_techbid_techdocs` (`unq_code`, `docname`,`uptechdocs`, `status`) VALUES ('$uncd','$docname','$docs','1')";
          }

        }

        // When Previous Inserted data fetched and New Files also added
        else if(isset($_POST['uptechdocs'][0])!='' && $_FILES['uptechdocs']['name']== TRUE)
        {

          $td_docs = count($_POST['uptechdocs']);

          for ($x=0; $x < $td_docs; $x++) 
          { // start loop
          $docname =  mysqli_real_escape_string($con, $_POST['docname'][$x]);
            $docs = $_POST['uptechdocs'][$x];

            $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_techdocs` (`unq_code`,`docname`, `uptechdocs`, `status`) VALUES ('$uncd','$docname','$docs','1')");
          }

          
          $td_files = count($_FILES['uptechdocs']['name']);

          for ($x=0; $x < $td_files; $x++) 
            { // start loop
              
              $flnm = pathinfo($_FILES['uptechdocs']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['uptechdocs']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$x.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["uptechdocs"]["tmp_name"][$x], 'uploads/techbid/techdocs/'.$docs);
			  //$docname =  mysqli_real_escape_string($con, $_POST['docname'][$x]);
			  $docname =  mysqli_real_escape_string($con, $_POST['docname'][$x]);

              $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_techdocs` (`unq_code`,`docname`, `uptechdocs`, `status`) VALUES ('$uncd','$docname','$docs','1')");
            }
          }


          // When fetched all Previous Inserted data deleted and only New Files added
          else {

            $td_files = count($_FILES['uptechdocs']['name']);

            for ($x=0; $x < $td_files; $x++) 
            { // start loop

              $flnm = pathinfo($_FILES['uptechdocs']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['uptechdocs']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$x.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["uptechdocs"]["tmp_name"][$x], 'uploads/techbid/techdocs/'.$docs);
			  $docname =  mysqli_real_escape_string($con, $_POST['docname'][$x]);
           
              $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_techdocs` (`unq_code`,`docname`, `uptechdocs`, `status`) VALUES ('$uncd','$docname','$docs','1')");
            }
          }
      // End of Technical Documents


      // Financial Documents

        //First Delete all the records from the database before any action
        $dltfd = mysqli_query($con , "DELETE FROM `tend_techbid_findocs` WHERE `unq_code`='$_POST[unique_code]'"); 

        $uncd = $_POST['unique_code'];

        // When Previous Inserted data fetched but No New Files added
        if(isset($_POST['upfindocs'][0])!='' && empty($_FILES['upfindocs']['name']))
        {
          $docnamef =  mysqli_real_escape_string($con, $_POST['docnamef'][$x]);
          $fd_docs = count($_POST['upfindocs']);
		  //$docnamef =  mysqli_real_escape_string($con, $_POST['docnamef'][$i]);
          
          for ($x=0; $x < $fd_docs; $x++)
          { // start loop
           $docnamef =  mysqli_real_escape_string($con, $_POST['docnamef'][$x]);
            $docs = $_POST['upfindocs'][$x];

            $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_findocs` (`unq_code`,`docnamef`, `upfindocs`, `status`) VALUES ('$uncd','$docnamef','$docs','1')");
          }

        }

        // When Previous Inserted data fetched and New Files also added
        else if(isset($_POST['upfindocs'][0])!='' && $_FILES['upfindocs']['name']== TRUE)
        {
       // $docnamef =  mysqli_real_escape_string($con, $_POST['docnamef'][$i]);
          $fd_docs = count($_POST['upfindocs']);

          for ($x=0; $x < $fd_docs; $x++) 
          { // start loop
            $docnamef =  mysqli_real_escape_string($con, $_POST['docnamef'][$x]);
            $docs = $_POST['upfindocs'][$x];

            $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_findocs` (`unq_code`,'docnamef', `upfindocs`, `status`) VALUES ('$uncd','$docnamef','$docs','1')");
          }

          
          $fd_files = count($_FILES['upfindocs']['name']);

          for ($x=0; $x < $fd_files; $x++) 
            { // start loop
              
              $flnm = pathinfo($_FILES['upfindocs']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['upfindocs']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$x.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["upfindocs"]["tmp_name"][$x], 'uploads/techbid/financedocs/'.$docs);
			  $docnamef =  mysqli_real_escape_string($con, $_POST['docnamef'][$x]);

              $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_findocs` (`unq_code`,`docnamef`, `upfindocs`, `status`) VALUES ('$uncd','$docnamef','$docs','1')");
            }
          }


          // When fetched all Previous Inserted data deleted and only New Files added
          else {

            $fd_files = count($_FILES['upfindocs']['name']);

            for ($x=0; $x < $fd_files; $x++) 
            { // start loop

              $flnm = pathinfo($_FILES['upfindocs']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['upfindocs']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$x.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["upfindocs"]["tmp_name"][$x], 'uploads/techbid/financedocs/'.$docs);
			  $docnamef =  mysqli_real_escape_string($con, $_POST['docnamef'][$x]);
           
              $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_findocs` (`unq_code`,`docnamef`, `upfindocs`, `status`) VALUES ('$uncd','$docnamef','$docs','1')");
            }
          }
      // End of Financial Documents


      // Supporting Documents

        //First Delete all the records from the database before any action
        $dltsd = mysqli_query($con , "DELETE FROM `tend_techbid_supportdocs` WHERE `unq_code`='$_POST[unique_code]'"); 

        $uncd = $_POST['unique_code'];

        // When Previous Inserted data fetched but No New Files added
        if(isset($_POST['sptdocs'][0])!='' && empty($_FILES['sptdocs']['name']))
        {

          $sd_docs = count($_POST['sptdocs']);
          
          for ($x=0; $x < $sd_docs; $x++)
          { // start loop

            $docs = $_POST['sptdocs'][$x];

            $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_supportdocs` (`unq_code`, `sptdocs`, `status`) VALUES ('$uncd','$docs','1')");
          }

        }

        // When Previous Inserted data fetched and New Files also added
        else if(isset($_POST['sptdocs'][0])!='' && $_FILES['sptdocs']['name']== TRUE)
        {

          $sd_docs = count($_POST['sptdocs']);

          for ($x=0; $x < $sd_docs; $x++) 
          { // start loop

            $docs = $_POST['sptdocs'][$x];

            $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_supportdocs` (`unq_code`, `sptdocs`, `status`) VALUES ('$uncd','$docs','1')");
          }

          
          $sd_files = count($_FILES['sptdocs']['name']);

          for ($x=0; $x < $sd_files; $x++) 
            { // start loop
              
              $flnm = pathinfo($_FILES['sptdocs']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['sptdocs']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$x.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["sptdocs"]["tmp_name"][$x], 'uploads/techbid/supportdocs/'.$docs);

              $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_supportdocs` (`unq_code`, `sptdocs`, `status`) VALUES ('$uncd','$docs','1')");
            }
          }


          // When fetched all Previous Inserted data deleted and only New Files added
          else {

            $sd_files = count($_FILES['sptdocs']['name']);

            for ($x=0; $x < $sd_files; $x++) 
            { // start loop

              $flnm = pathinfo($_FILES['sptdocs']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['sptdocs']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$x.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["sptdocs"]["tmp_name"][$x], 'uploads/techbid/supportdocs/'.$docs);
           
              $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_supportdocs` (`unq_code`, `sptdocs`, `status`) VALUES ('$uncd','$docs','1')");
            }
          }
      // End of Supporting Documents


      // Upgraded Documents

        //First Delete all the records from the database before any action
        $dltud = mysqli_query($con , "DELETE FROM `tend_techbid_upgradedocs` WHERE `unq_code`='$_POST[unique_code]'"); 

        $uncd = $_POST['unique_code'];

        // When Previous Inserted data fetched but No New Files added
        if(isset($_POST['upgrddocs'][0])!='' && empty($_FILES['upgrddocs']['name']))
        {

          $ud_docs = count($_POST['upgrddocs']);
          
          for ($x=0; $x < $ud_docs; $x++)
          { // start loop

            $docs = $_POST['upgrddocs'][$x];

            $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_upgradedocs` (`unq_code`, `upgrddocs`, `status`) VALUES ('$uncd','$docs','1')");
          }

        }

        // When Previous Inserted data fetched and New Files also added
        else if(isset($_POST['upgrddocs'][0])!='' && $_FILES['upgrddocs']['name']== TRUE)
        {

          $ud_docs = count($_POST['upgrddocs']);

          for ($x=0; $x < $ud_docs; $x++) 
          { // start loop

            $docs = $_POST['upgrddocs'][$x];

            $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_upgradedocs` (`unq_code`, `upgrddocs`, `status`) VALUES ('$uncd','$docs','1')");
          }

          
          $ud_files = count($_FILES['upgrddocs']['name']);

          for ($x=0; $x < $ud_files; $x++)
            { // start loop
              
              $flnm = pathinfo($_FILES['upgrddocs']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['upgrddocs']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$x.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["upgrddocs"]["tmp_name"][$x], 'uploads/techbid/upgrds/'.$docs);

              $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_upgradedocs` (`unq_code`, `upgrddocs`, `status`) VALUES ('$uncd','$docs','1')");
            }
          }


          // When fetched all Previous Inserted data deleted and only New Files added
          else {

            $ud_files = count($_FILES['upgrddocs']['name']);

            for ($x=0; $x < $ud_files; $x++) 
            { // start loop

              $flnm = pathinfo($_FILES['upgrddocs']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['upgrddocs']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$x.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["upgrddocs"]["tmp_name"][$x], 'uploads/techbid/upgrds/'.$docs);
           
              $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_upgradedocs` (`unq_code`, `upgrddocs`, `status`) VALUES ('$uncd','$docs','1')");
            }
          }
      // End of Upgraded Documents


      // JV Documents

        //First Delete all the records from the database before any action
        $dltjvd = mysqli_query($con , "DELETE FROM `tend_techbid_jvdocs` WHERE `unq_code`='$_POST[unique_code]'"); 

        $uncd = $_POST['unique_code'];

        // When Previous Inserted data fetched but No New Files added
        if(isset($_POST['jvdocs'][0])!='' && empty($_FILES['jvdocs']['name']))
        {

          $jvd_docs = count($_POST['jvdocs']);
          
          for ($x=0; $x < $jvd_docs; $x++)
          { // start loop

            $docs = $_POST['jvdocs'][$x];

            $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_jvdocs` (`unq_code`, `jvdocs`, `status`) VALUES ('$uncd','$docs','1')");
          }

        }

        // When Previous Inserted data fetched and New Files also added
        else if(isset($_POST['jvdocs'][0])!='' && $_FILES['jvdocs']['name']== TRUE)
        {

          $jvd_docs = count($_POST['jvdocs']);

          for ($x=0; $x < $jvd_docs; $x++) 
          { // start loop

            $docs = $_POST['jvdocs'][$x];

            $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_jvdocs` (`unq_code`, `jvdocs`, `status`) VALUES ('$uncd','$docs','1')");
          }

          
          $jvd_files = count($_FILES['jvdocs']['name']);

          for ($x=0; $x < $jvd_files; $x++)
            { // start loop
              
              $flnm = pathinfo($_FILES['jvdocs']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['jvdocs']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$x.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["jvdocs"]["tmp_name"][$x], 'uploads/techbid/jvdocs/'.$docs);

              $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_jvdocs` (`unq_code`, `jvdocs`, `status`) VALUES ('$uncd','$docs','1')");
            }
          }


          // When fetched all Previous Inserted data deleted and only New Files added
          else {

            $jvd_files = count($_FILES['jvdocs']['name']);

            for ($x=0; $x < $jvd_files; $x++)
            { // start loop

              $flnm = pathinfo($_FILES['jvdocs']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['jvdocs']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$x.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["jvdocs"]["tmp_name"][$x], 'uploads/techbid/jvdocs/'.$docs);
           
              $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_jvdocs` (`unq_code`, `jvdocs`, `status`) VALUES ('$uncd','$docs','1')");
            }
          }
      // End of JV Documents


      // Upload Corrigendums

        //First Delete all the records from the database before any action
        $dltcr = mysqli_query($con , "DELETE FROM `tend_techbid_crgndm` WHERE `unq_code`='$_POST[unique_code]'"); 

        $uncd = $_POST['unique_code'];

        // When Previous Inserted data fetched but No New Files added
        if(isset($_POST['upcr'][0])!='' && empty($_FILES['upcr']['name']))
        {

          $cr_docs = count($_POST['upcr']);
          
          for ($x=0; $x < $cr_docs; $x++)
          { // start loop

            $docs = $_POST['upcr'][$x];

            $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_crgndm` (`unq_code`, `upcr`, `status`) VALUES ('$uncd','$docs','1')");
          }

        }

        // When Previous Inserted data fetched and New Files also added
        else if(isset($_POST['upcr'][0])!='' && $_FILES['upcr']['name']== TRUE)
        {

          $cr_docs = count($_POST['upcr']);

          for ($x=0; $x < $cr_docs; $x++) 
          { // start loop

            $docs = $_POST['upcr'][$x];

            $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_crgndm` (`unq_code`, `upcr`, `status`) VALUES ('$uncd','$docs','1')");
          }

          
          $cr_files = count($_FILES['upcr']['name']);

          for ($x=0; $x < $cr_files; $x++)
            { // start loop
              
              $flnm = pathinfo($_FILES['upcr']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['upcr']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$x.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["upcr"]["tmp_name"][$x], 'uploads/techbid/corrigendums/'.$docs);

              $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_crgndm` (`unq_code`, `upcr`, `status`) VALUES ('$uncd','$docs','1')");
            }
          }


          // When fetched all Previous Inserted data deleted and only New Files added
          else {

            $cr_files = count($_FILES['upcr']['name']);

            for ($x=0; $x < $cr_files; $x++)
            { // start loop

              $flnm = pathinfo($_FILES['upcr']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['upcr']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$i.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["upcr"]["tmp_name"][$x], 'uploads/techbid/corrigendums/'.$docs);
           
              $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_crgndm` (`unq_code`, `upcr`, `status`) VALUES ('$uncd','$docs','1')");
            }
          }
      // End of Upload Corrigendums

    
      $msg = "Tech Bidding details updated successfully";
    }
    else {
      $msg = "Tech Bidding details can not be updated";
    }
  }
?>

<?php
  if(isset($_GET['sid']) && isset($_GET['id'])) // Fetch query w.r.t `id` 
  {
    $sid = $_GET['sid'];
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT * FROM `tend_techbid` WHERE `id`='$id' AND `srch_id`='$sid'");
    $row = mysqli_fetch_object($fetch);
  }
?>

<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
     
      <title><?php if (isset($_GET['sid']) && isset($_GET['id'])) { echo "Update Tech Bidding : Suryam Group";} else { echo "Add Tech Bidding : Suryam Group";} ?></title>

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
  $(document).ready(function(){
    
    $("#usrsbmt").click(function(){
      
      var bidcmpny = $("#bidcmpny").val();
      var chklst = $("#chklst").val();
      var bidsheet = $("#bidsheet").val();
      var prcbid = $("#prcbid").val();
      var submode = $("#submode").val();

      // Checking for Blank Fields.

      if( bidcmpny ==''){
        $('#bidcmpny').css("border","2px solid #ec1313");
        alert("Provide The Bidding Organisation/Company Name");
        $('#bidcmpny').focus();
        return false;
      }

      else if( chklst ==''){
        $('#bidcmpny').css("border","1px solid #D3D3D3");

        $('#chklst').css("border","2px solid #ec1313");
        alert("Mention Whether Check List Has Been Prepared Or Not");
        $('#chklst').focus();
        return false;
      }

      else if( bidsheet ==''){
        $('#bidcmpny, #chklst').css("border","1px solid #D3D3D3");

        $('#bidsheet').css("border","2px solid #ec1313");
        alert("Mention Whether Bid Sheet Has Been Prepared Or Not");
        $('#bidsheet').focus();
        return false;
      }

      else if( prcbid ==''){
        $('#bidcmpny, #chklst, #bidsheet').css("border","1px solid #D3D3D3");

        $('#prcbid').css("border","2px solid #ec1313");
        alert("Mention Whether Price Bid/BOQ Has Been Prepared Or Not");
        $('#prcbid').focus();
        return false;
      }

      else if( submode ==''){
        $('#bidcmpny, #chklst, #bidsheet, #prcbid').css("border","1px solid #D3D3D3");

        $('#submode').css("border","2px solid #ec1313");
        alert("Select The Mode of Submission");
        $('#submode').focus();
        return false;
      }

      else {
        return true;
      }

    });
  });
</script>

<!-- Fetch of Department Details -->
<script>
  // $(document).ready(function() {
  //   $("#dprtmnt").change(function() { 
  //     var depart = $(this).val();
      
  //     if(depart != "") {
  //       $.ajax({
  //         url:"department.php",
  //         data:{dprtmnt:depart},
  //         type:'POST',
  //         success:function(response) {
  //           var resp = $.trim(response);
  //           var str = resp;
  //           var dprtinfo = str.split("*");
            
  //           document.getElementById("address").value = dprtinfo[0];
  //           document.getElementById("conprsn").value = dprtinfo[1];
  //           document.getElementById("contact").value = dprtinfo[2];
  //           document.getElementById("conemail").value = dprtinfo[3];
            
  //           // alert(str);
  //         }
  //       });
  //     } 

  //   });
  // });
</script>
<!-- End of Fetch of Department Details -->

<!-- Append of Check list/Bid Sheet -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addLists"); //Fields wrapper
    var add_button      = $(".Add"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-6"><div class="form-group"><input type="file" name="upldlstsht[]" id="upldlstsht" class="form-control" required></div></div><button class="btn btn-danger remove_list" style="margin-left: 15px;"><strong>X</strong></button></div>');
      }
    });

    $(wrapper).on("click",".remove_list", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append').remove(); x--;
    });
  });
</script>
<!-- End of Append of Check list/Bid Sheet -->

<!-- Append of Technical Docs -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addTechDocs"); //Fields wrapper
    var add_button      = $(".AddTD"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append2"><div class="col-lg-6"><div class="form-group"><input type="text" class="form-control" name="docname[]" id="docname" placeholder="Mention The Documents Name" autocomplete="off"></div></div><div class="col-lg-4"><div class="form-group"><input type="file" name="uptechdocs[]" id="uptechdocs" class="form-control" required></div></div><button class="btn btn-danger remove_tchdoc" style="margin-left: 15px;"><strong>X</strong></button></div>');
      }
    });

    $(wrapper).on("click",".remove_tchdoc", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append2').remove(); x--;
    });
  });
</script>
<!-- End of Append of Technical Docs -->

<!-- Append of Financial Docs -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addFinDocs"); //Fields wrapper
    var add_button      = $(".AddFD"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append4"> <div class="col-lg-6" ><div class="form-group"><input type="text" class="form-control" name="docnamef[]" id="docnamef" placeholder="Mention The Documents Name" autocomplete="off" ></div></div><div class="col-lg-4" ><div class="form-group"><input type="file" name="upfindocs[]" id="upfindocs" class="form-control" required></div></div><button class="btn btn-danger remove_findoc" style="margin-left: 15px;"><strong>X</strong></button></div>');
      }
    });

    $(wrapper).on("click",".remove_findoc", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append4').remove(); x--;
    });
  });
</script>
<!-- End of Append of Financial Docs -->

<!-- Append of Supporting Docs -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addSpDocs"); //Fields wrapper
    var add_button      = $(".AddSD"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append5"><div class="col-lg-10"><div class="form-group"><input type="file" name="sptdocs[]" id="sptdocs" class="form-control" required></div></div><button class="btn btn-danger remove_sptdoc" style="margin-left: 15px;"><strong>X</strong></button></div>');
      }
    });

    $(wrapper).on("click",".remove_sptdoc", function(e) { //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append5').remove(); x--;
    });
  });
</script>
<!-- End of Append of Supporting Docs -->

<!-- Append of Upgraded Docs -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addUpgDocs"); //Fields wrapper
    var add_button      = $(".AddUpD"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append6"><div class="col-lg-10"><div class="form-group"><input type="file" name="upgrddocs[]" id="upgrddocs" class="form-control" required></div></div><button class="btn btn-danger remove_upgdoc" style="margin-left: 15px;"><strong>X</strong></button></div>');
      }
    });

    $(wrapper).on("click",".remove_upgdoc", function(e){ //user click on remove text
      e.preventDefault();
      $(this).parent('#append6').remove(); x--;
    });
  });
</script>
<!-- End of Append of Upgraded Docs -->

<!-- Append of JV Docs -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addJvDocs"); //Fields wrapper
    var add_button      = $(".AddJvD"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append7"><div class="col-lg-10"><div class="form-group"><input type="file" name="jvdocs[]" id="jvdocs" class="form-control" required></div></div><button class="btn btn-danger remove_jvdoc" style="margin-left: 15px;"><strong>X</strong></button></div>');
      }
    });

    $(wrapper).on("click",".remove_jvdoc", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append7').remove(); x--;
    });
  });
</script>
<!-- End of Append of JV Docs -->

<!-- Append of Scope of Work -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addScpWrk"); //Fields wrapper
    var add_button      = $(".AddScW"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append8"><div class="col-lg-10"><div class="form-group"><input type="text" name="scpwrk[]" id="scpwrk" class="form-control" autocomplete="off" required></div></div><button class="btn btn-danger remove_scpwrk" style="margin-left: 15px;"><strong>X</strong></button></div>');
      }
    });

    $(wrapper).on("click",".remove_scpwrk", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append8').remove(); x--;
    });
  });
</script>
<!-- End of Append of Scope of Work -->

<!-- Append of Upload Corrigendums -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addCrgndm"); //Fields wrapper
    var add_button      = $(".AddCr"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append9"><div class="col-lg-6"><div class="form-group"><input type="file" name="upcr[]" id="upcr" class="form-control" required></div></div><button class="btn btn-danger remove_crg" style="margin-left: 15px;"><strong>X</strong></button></div>');
      }
    });

    $(wrapper).on("click",".remove_crg", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append9').remove(); x--;
    });
  });
</script>
<!-- End of Append of Upload Corrigendums -->
<!-- Append of sample submission -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addSpSbm"); //Fields wrapper
    var add_button      = $(".AddSaM"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div id="append10" class="col-lg-12"> <div class="col-lg-4" style="margin-left: -12px; width:34%;"><div class="form-group"><input type="text" class="form-control" name="smplmnf[]" id="smplmnf" placeholder="Mention The  Manufacturer" autocomplete="off" ></div></div><div class="col-lg-4" style="margin-left: 4px; width:34%;"><div class="form-group"><input type="text" class="form-control" name="smlsubdtl[]" id="smlsubdtl" placeholder=" Sample Name" autocomplete="off" ></div></div><button class="btn btn-danger remove_smp" style="margin-left: 15px;"><strong>X</strong></button>');
      }
    });

    $(wrapper).on("click",".remove_smp", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append10').remove(); x--;
    });
  });
</script>
<!--  script for Upload Check list hidden-->

<script>
$(document).ready(function(){
	$('#rev').hide();
  $("#chklst").change(function(){
   y = $('#chklst').val();
   if(y == 'Yes')
   {
   		$('#rev').show();
   }else{
   		$('#rev').hide();
   }
  });
});
</script
<!-- End of script Upload Check list hidden-->

<script>
$(document).ready(function(){
	$('#smp').hide();
  $("#smplsub").change(function(){
   y = $('#smplsub').val();
   if(y == 'Yes')
   {
   		$('#smp').show();
   }else{
   		$('#smp').hide();
   }
  });
});
</script>
<!-- End of script Upload Check list hidden-->

<!-- Script for DateTimepickers -->
<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2,#datetimepicker3,#datetimepicker4,#datetimepicker5,#datetimepicker6,#datetimepicker7,#datetimepicker8,#datetimepicker9,#datetimepicker10,#datetimepicker11,#datetimepicker12').datetimepicker({
      format:'DD-MM-YYYY',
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
                <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-align: center;">
                  <?php
                    if(isset($_GET['sid']) && isset($_GET['id'])) {                        
                      echo "UPDATE TECH BIDDING FOR TENDER NUMBER: ".$fthsrch->tndrnum;
                    }
                    else { 
                      echo "ADD TECH BIDDING FOR TENDER NUMBER: ".$fthsrch->tndrnum;
                    }
                  ?>
                </h3>
              </div>
              <!-- /.col-lg-12 -->
            </div>
              <!-- /.row -->
              <div class="row">
              <!-- Body Starts Here -->
              <span style="float:right;">
                <a href="mngtechbid.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
              </span>
              <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
          <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
            <!-- START OF TENDER DETAILS -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Tender Details:</b></h5></legend>
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <div class="form-group">
                    <label for="tndrname">Tender Name</label>
                    <textarea class="form-control" name="tndrname" id="tndrname" rows="3" style="resize: none;" readonly><?php echo $fthsrch->tndrname; ?></textarea>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="col-lg-4 col-md-7">
                  <div class="form-group">
                    <label for="tndrnum">Tender Number</label>
                    <input type="text" class="form-control" name="tndrnum" id="tndrnum" value="<?php echo $fthsrch->tndrnum; ?>" readonly>
                  </div>
                </div>
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="onsubdt">Submission Last Date (Online)</label>
                    <input type="text" name="onsubdt" id="onsubdt" class="form-control" value="<?php echo date("d-m-Y h:i A", strtotime($fthsrch->onsubdt)); ?>" readonly>
                  </div>
                </div>
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="offsubdt">Submission Last Date (Offline)</label>
                    <input type="text" name="offsubdt" id="offsubdt" class="form-control" value="<?php echo date("d-m-Y h:i A", strtotime($fthsrch->offsubdt)); ?>" readonly>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="col-lg-12">
                  <div class="form-group">
                    <input type="hidden" class="form-control" name="unique_code" id="unique_code" value="<?php echo $fthsrch->unique_code; ?>">
                  </div>
                </div>
              </div>
            </fieldset>
            <!-- END OF TENDER DETAILS -->

            <!-- START OF SEARCH DETAILS -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Bidding Details:</b></h5></legend>
              <div class="col-lg-12">
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="bidcmpny">Bidding Company</label>
                    <select class="form-control" name="bidcmpny" id="bidcmpny">
                      <?php
                        if (isset($_GET['sid']) && isset($_GET['id'])) {
                          $getbc = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1' AND `id`='$row->bidcmpny'");
                          $fthbc = mysqli_fetch_object($getbc);
                          echo '<option value="'. $fthbc->id . '">' . $fthbc->organisation .'</option>';
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <?php
                        $getorg = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1'");
                        while ($fthorg = mysqli_fetch_object($getorg)) {
                          echo "<option value='$fthorg->id'>".$fthorg->organisation."</option>";
                        }                        
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="chklst">Check List Prepared ?</label>
                    <select class="form-control" name="chklst" id="chklst">
                      <?php
                        if (isset($_GET['sid']) && isset($_GET['id'])) {
                          echo "<option value='$row->chklst'>".$row->chklst."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <option value="Yes">Yes</option>
                      <option value="No">No</option>
                    </select>
                  </div>
                </div>
              <!--  <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="bidsheet">Bid Sheet Prepared ?</label>
                    <select class="form-control" name="bidsheet" id="bidsheet">
                      <?php
                       // if (isset($_GET['sid']) && isset($_GET['id'])) {
                          //echo "<option value='$row->bidsheet'>".$row->bidsheet."</option>";
                        //}
                      ?>
                      <option value="">--- Select ---</option>
                      <option value="Yes">Yes</option>
                      <option value="No">No</option>
                    </select>
                  </div>
                </div> -->
              </div>

              <!-- Start of Uplaod Check List/Bid Sheet Append -->
              <div id="rev"  class="col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin: 10px;">
                <div class="addLists" style="margin-top: 10px; margin-bottom: 20px;">
                  <div class="col-lg-12">
                    <div class="col-lg-6 col-md-8">
                      <div class="form-group">
                        <label for="upldlstsht">Upload Check list Or Bid Sheet</label>
                       
                        <input type="file" class="form-control" name="upldlstsht[]" id="upldlstsht">
                        
                      </div>
                    </div>
                    <div class="col-lg-3 col-md-4">
                      <div class="form-group">
                        <label>Add More</label>
                        <div id="Add">
                          <button class="btn btn-primary Add" id="add"><strong>+</strong></button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- Division for EDIT -->       
                  <?php 
                    if (isset($_GET['sid']) && isset($_GET['id'])) {
                      $chklstqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_checklist` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                      
                      $count_chklst = mysqli_num_rows($chklstqry);
                      
                      if($count_chklst > 0) {
                        $x = 1;
                        while($gtchklst=mysqli_fetch_object($chklstqry)) {
                  ?>
                  <div id="append" class="col-lg-12">
                    <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                    <div class="col-lg-6 ">
                      <div class="form-group">
                        <input type="text" class="form-control" name="upldlstsht[]" id="upldlstsht" value="<?php echo $gtchklst->upldlstsht; ?>" readonly>
                      </div>
                    </div>
                    <button class="btn btn-danger remove_list" style="margin-left: 15px;"><strong>X</strong></button>
                  </div>
                  <!-- // -->
                  <?php $x++; } } } ?>
                </div>
              </div>
              <!-- End of Uplaod Check List/Bid Sheet Append -->

          <!--    <div class="col-lg-12" style="margin-top: 10px;">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="cststs">Costing Status</label>
                    <input type="text" class="form-control" name="cststs" id="cststs" placeholder="Status of Costing" autocomplete="off" value="<?php //if (isset($_GET['sid']) && isset($_GET['id'])) { echo $row->cststs; }?>">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="prcbid">Price Bid/BOQ Prepared ?</label>
                    <select class="form-control" name="prcbid" id="prcbid">
                      <?php
                       // if (isset($_GET['sid']) && isset($_GET['id'])) {
                         // echo "<option value='$row->prcbid'>".$row->prcbid."</option>";
                       // }
                      ?>
                      <option value="">--- Select ---</option>
                      <option value="Yes">Yes</option>
                      <option value="No">No</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="updprcbid">Upload Price Bid</label>
                    <?php //if (isset($_GET['sid']) && isset($_GET['id']) && $row->updprcbid != '') { ?>
                    <input type="text" class="form-control" name="prcbidold" value="<?php//echo $row->updprcbid; ?>" readonly>
                    <?php //} ?>
                    <input type="file" class="form-control" name="updprcbid" id="updprcbid">
                  </div>
                </div>
              </div> -->
			  
             <!-- <div class="col-lg-12 " style="border: 3px double #1f5d4b; border-radius: 10px; margin-top: 10px; margin-bottom: 10px;">
			  <div class="col-lg-8 addTechDocs">
                <div class="col-lg-4" style="margin-top: 10px;">
                  <div class="form-group">
                    <label for="docname">Documents Name</label>
					<?php //if(!isset($_GET['id'])) { ?>
                    <input type="text" class="form-control" name="docname[]" id="docname" placeholder="Mention The Documents Name" autocomplete="off" >
					<?php //} ?>
                  </div>
                </div>
                  <div  style="margin-top: 30px;">
                    <div class="col-lg-10">
                      <div class="col-lg-12 col-md-10">
                        <div class="form-group">
                          <label for="uptechdocs">Technical Documents</label>
                          <?php //if(!isset($_GET['id'])) { ?>
                          <input type="file" class="form-control" name="uptechdocs[]" id="uptechdocs">
                          <?php //} ?>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4">
                        <div class="form-group">
                          <label>Add</label>
                          <div id="AddTD">
                            <button class="btn btn-primary AddTD" id="add"><strong>+</strong></button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Division for EDIT -->       
                    <?php 
                    //if (isset($_GET['sid']) && isset($_GET['id'])) {
                     // $tchdqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_techdocs` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                      
                      //$count_tchd = mysqli_num_rows($tchdqry);
					  //echo $count_tchd;
                      
                     // if($count_tchd > 0) {
                       // $x = 1;
                        //while($gttchd=mysqli_fetch_object($tchdqry)) {
							//echo $gttchd;
                    ?>
                  <!--<div id="append2" class="col-lg-12">
                    <input type="hidden" name="unique_code" id="unique_code" value="<?php //echo $row->unique_code; ?>">
                    <div class="col-lg-10 ">
					<div class="form-group">
					     <input type="text" class="form-control" name="docname[]" id="docname"  placeholder="Mention The Documents Name" value="<?php //echo $gttchd->docname;?>" autocomplete="off"  >
					
					</div>
                      <div class="form-group">
                        <input type="text" class="form-control" name="uptechdocs[]" id="uptechdocs" value="<?php //echo $gttchd->uptechdocs; ?>" readonly>
                      </div>
					  
                    </div>
                    <button class="btn btn-danger remove_tchdoc" style="margin-left: 15px;"><strong>X</strong></button>
                  </div>
                  <!-- // -->
                  <!--<?php //$x++; } } } ?>
                  </div>
                </div>
              </div>-->
			  <div class="col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin-top: 10px; margin-bottom: 10px;">
              
              <div class="addTechDocs">
				<legend><h6>Technical Documents</h6></legend>
                <div class="col-lg-12">
                <?php if (!isset($_GET['id'])) { ?>
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="docname">Document Name</label>
                      <input type="text" class="form-control" name="docname[]" id="docname" placeholder="docname Name" autocomplete="off">
                    </div>
                  </div>
                 
                  <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                    <div class="form-group">
                      <label for="uptechdocs">Attachment</label>
                      <input type="file" class="form-control" name="uptechdocs[]" id="uptechdocs">
                    </div>
                  </div>
                <?php } ?>
                  <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                    <div class="form-group">
                      <label>Add</label>
                      <div id="AddTD">
                        <a href="javascript:void(0)" class="btn btn-primary AddTD" id="add">+</a>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Division for EDIT -->       
              <?php 
                    if (isset($_GET['sid']) && isset($_GET['id'])) {
                      $tchdqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_techdocs` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                      
                      $count_tchd = mysqli_num_rows($tchdqry);
					  //echo $count_tchd;
                      
                      if($count_tchd > 0) {
                        $x = 1;
                        while($gttchd=mysqli_fetch_object($tchdqry)) {
							//echo $gttchd;
                    ?>
                <div id="append2" class="row">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="docname">Docname Name</label>
                      <input type="text" class="form-control" name="docname[]" id="docname" placeholder="docname Name" value="<?php echo $gttchd->docname;?>" autocomplete="off" required>
                    </div>
                  </div>
                  
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="uptechdocs">Attachment</label>
                      <?php if (isset($_GET['id']) && ($gttchd->uptechdocs) != '') {?>
                        <input type="text" class="form-control" name="olduptechdocs[]" id="olduptechdocs" value="<?php echo $gttchd->uptechdocs; ?>" readonly>
                      <?php } ?>
                      <input type="file" class="form-control" name="uptechdocs[]" id="uptechdocs">
                    </div>
                  </div>
                  <?php //if ($n > 1) { ?>
                  <button class="btn btn-danger remove_tchdoc" style="margin-top:22px;">X</button>
                  <?php //} ?>
                </div>
                <!-- // -->
              <?php $x++; } } } ?>
              </div>
            </div>
			  <!-- End of Uplaod Technical Documents Append -->

             <!-- <div class="col-lg-12 " style="border: 3px double #1f5d4b; border-radius: 10px; margin-top: 10px; margin-bottom: 10px;">
			   <div class="col-lg-8 addFinDocs">
			   <div class="row">
                <div class="col-lg-4" style="margin-top: 10px;">
                  <div class="form-group">
                    <label for="docnamef">Documents Name</label>
					
                    <input type="text" class="form-control" name="docnamef[]" id="docnamef" placeholder="Mention The Documents Name" autocomplete="off" value="<?php //echo $gtfind->docnamef;  ?>">
					
                  </div>
                </div>
                  <div  style="margin-top: 10px;">
                    
                      <div class="col-lg-10 col-md-8">
                        <div class="form-group">
                          <label for="upfindocs">Financial Documents</label>
                          <?php //if(!isset($_GET['id'])) { ?>
                          <input type="file" class="form-control" name="upfindocs[]" id="upfindocs">
                          <?php //} ?>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-8">
                        <div class="form-group">
                          <label>Add</label>
                          <div id="AddFD">
                            <button class="btn btn-primary AddFD"><strong>+</strong></button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Division for EDIT -->       
                    <?php 
                    //if (isset($_GET['sid']) && isset($_GET['id'])) {
                     // $findqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_findocs` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                      
                      //$count_find = mysqli_num_rows($findqry);
                      
                      //if($count_find > 0) {
                        //$x = 1;
                        //while($gtfind=mysqli_fetch_object($findqry)) {
                    ?>
                 <!-- <div id="append4" class="col-lg-12">
                    <input type="hidden" name="unique_code" id="unique_code" value="<?php //echo $row->unique_code; ?>">
					<div class="form-group">
                    <input type="text" class="form-control" name="docnamef[]" id="docnamef" placeholder="Mention The Documents Name" autocomplete="off" value="<?php //echo $gtfind->docnamef;  ?>">
					
                  </div>
                    <div class="col-lg-10 ">
                      <div class="form-group">
                        <input type="text" class="form-control" name="upfindocs[]" id="upfindocs" value="<?php //echo $gtfind->upfindocs; ?>" readonly>
                      </div>
                    </div>
                    <button class="btn btn-danger remove_findoc" style="margin-left: 15px;"><strong>X</strong></button>
                  </div>-->
                  <!-- // -->
                  <?php// $x++; } } } ?>
                  <!--</div>
                </div>
              </div> -->
			  <div class="col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin-top: 10px; margin-bottom: 10px;">
              
              <div class="addFinDocs">
				<legend><h6>Financial  Documents</h6></legend>
                <div class="col-lg-12">
                <?php if (!isset($_GET['id'])) { ?>
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="docnamef">Document Name</label>
                      <input type="text" class="form-control" name="docnamef[]" id="docnamef" placeholder="docment Name" autocomplete="off">
                    </div>
                  </div>
                 
                  <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                    <div class="form-group">
                      <label for="upfindocs">Attachment</label>
                      <input type="file" class="form-control" name="upfindocs[]" id="upfindocs">
                    </div>
                  </div>
                <?php } ?>
                  <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                    <div class="form-group">
                      <label>Add</label>
                      <div id="AddFD">
                        <a href="javascript:void(0)" class="btn btn-primary AddFD" id="add">+</a>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Division for EDIT -->       
               <?php 
                    if (isset($_GET['sid']) && isset($_GET['id'])) {
                      $findqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_findocs` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                      
                      $count_find = mysqli_num_rows($findqry);
                      
                      if($count_find > 0) {
                        $x = 1;
                        while($gtfind=mysqli_fetch_object($findqry)) {
                    ?>
                <div id="append4" class="row">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="docnamef">Docname Name</label>
                      <input type="text" class="form-control" name="docnamef[]" id="docnamef" placeholder="docname Name" value="<?php echo $gtfind->docnamef;?>" autocomplete="off" required>
                    </div>
                  </div>
                  
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label for="upfindocs">Attachment</label>
                      <?php if (isset($_GET['id']) && ($gtfind->upfindocs) != '') {?>
                        <input type="text" class="form-control" name="oldupfindocs[]" id="oldupfindocs" value="<?php echo $gtfind->upfindocs; ?>" readonly>
                      <?php } ?>
                      <input type="file" class="form-control" name="upfindocs[]" id="upfindocs">
                    </div>
                  </div>
                  <?php //if ($n > 1) { ?>
                  <button class="btn btn-danger remove_findoc" style="margin-top:22px;">X</button>
                  <?php //} ?>
                </div>
                <!-- // -->
              <?php $x++; } } } ?>
              </div>
            </div>
			   <!-- End of Uplaod Financial Documents Append -->
			  
			  

              <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 10px;">
                <!-- Start of Supporting Docs Append -->
                <div class="col-lg-6" style="border: 3px double #1f5d4b; border-radius: 10px;">
                  <div class="addSpDocs" style="margin-top: 10px; margin-bottom: 20px;">
                    <div class="col-lg-12">
                      <div class="col-lg-10 col-md-8">
                        <div class="form-group">
                          <label for="sptdocs">Supporting Documents</label>
                          <?php if(!isset($_GET['id'])) { ?>
                          <input type="file" class="form-control" name="sptdocs[]" id="sptdocs">
                          <?php } ?>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4">
                        <div class="form-group">
                          <label>Add</label>
                          <div id="AddSD">
                            <button class="btn btn-primary AddSD"><strong>+</strong></button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Division for EDIT -->       
                    <?php 
                    if (isset($_GET['sid']) && isset($_GET['id'])) {
                      $sptqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_supportdocs` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                      
                      $count_spt = mysqli_num_rows($sptqry);
                      
                      if($count_spt > 0) {
                        $x = 1;
                        while($gtspt=mysqli_fetch_object($sptqry)) {
                    ?>
                  <div id="append5" class="col-lg-12">
                    <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                    <div class="col-lg-10 ">
                      <div class="form-group">
                        <input type="text" class="form-control" name="sptdocs[]" id="sptdocs" value="<?php echo $gtspt->sptdocs; ?>" readonly>
                      </div>
                    </div>
                    <button class="btn btn-danger remove_sptdoc" style="margin-left: 15px;"><strong>X</strong></button>
                  </div>
                  <!-- // -->
                  <?php $x++; } } } ?>
                  </div>
                </div>
                <!-- End of Supporting Docs Append -->

                <!-- Start of Uplaod Financial Documents Append -->
                <div class="col-lg-6" style="border: 3px double #1f5d4b; border-radius: 10px;">
                  <div class="addUpgDocs" style="margin-top: 10px; margin-bottom: 20px;">
                    <div class="col-lg-12">
                      <div class="col-lg-10 col-md-8">
                        <div class="form-group">
                          <label for="upgrddocs">Upgraded Documents</label>
                          <?php if(!isset($_GET['id'])) { ?>
                          <input type="file" class="form-control" name="upgrddocs[]" id="upgrddocs">
                          <?php } ?>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4">
                        <div class="form-group">
                          <label>Add</label>
                          <div id="AddUpD">
                            <button class="btn btn-primary AddUpD"><strong>+</strong></button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Division for EDIT -->       
                    <?php 
                    if (isset($_GET['sid']) && isset($_GET['id'])) {
                      $upgqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_upgradedocs` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                      
                      $count_upg = mysqli_num_rows($upgqry);
                      
                      if($count_upg > 0) {
                        $x = 1;
                        while($gtupg=mysqli_fetch_object($upgqry)) {
                    ?>
                  <div id="append6" class="col-lg-12">
                    <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                    <div class="col-lg-10 ">
                      <div class="form-group">
                        <input type="text" class="form-control" name="upgrddocs[]" id="upgrddocs" value="<?php echo $gtupg->upgrddocs; ?>" readonly>
                      </div>
                    </div>
                    <button class="btn btn-danger remove_upgdoc" style="margin-left: 15px;"><strong>X</strong></button>
                  </div>
                  <!-- // -->
                  <?php $x++; } } } ?>
                  </div>
                </div>
                <!-- End of Uplaod Financial Documents Append -->
              </div>

              <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 10px;">
                <!-- Start of JV Docs Append -->
                <div class="col-lg-6" style="border: 3px double #1f5d4b; border-radius: 10px;">
                  <div class="addJvDocs" style="margin-top: 10px; margin-bottom: 20px;">
                    <div class="col-lg-12">
                      <div class="col-lg-10 col-md-8">
                        <div class="form-group">
                          <label for="jvdocs">JV Documents</label>
                          <?php if(!isset($_GET['id'])) { ?>
                          <input type="file" class="form-control" name="jvdocs[]" id="jvdocs">
                          <?php } ?>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4">
                        <div class="form-group">
                          <label>Add</label>
                          <div id="AddJvD">
                            <button class="btn btn-primary AddJvD"><strong>+</strong></button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Division for EDIT -->       
                    <?php 
                    if (isset($_GET['sid']) && isset($_GET['id'])) {
                      $jvqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_jvdocs` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                      
                      $count_jv = mysqli_num_rows($jvqry);
                      
                      if($count_jv > 0) {
                        $x = 1;
                        while($gtjv=mysqli_fetch_object($jvqry)) {
                    ?>
                  <div id="append7" class="col-lg-12">
                    <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                    <div class="col-lg-10 ">
                      <div class="form-group">
                        <input type="text" class="form-control" name="jvdocs[]" id="jvdocs" value="<?php echo $gtjv->jvdocs; ?>" readonly>
                      </div>
                    </div>
                    <button class="btn btn-danger remove_jvdoc" style="margin-left: 15px;"><strong>X</strong></button>
                  </div>
                  <!-- // -->
                  <?php $x++; } } } ?>
                  </div>
                </div>
                <!-- End of JV Docs Append -->

                <!-- Start of Scope of Work Append -->
                <div class="col-lg-6" style="border: 3px double #1f5d4b; border-radius: 10px;">
                  <div class="addScpWrk" style="margin-top: 10px; margin-bottom: 20px;">
                    <div class="col-lg-12">
                      <div class="col-lg-10 col-md-8">
                        <div class="form-group">
                          <label for="scpwrk">Scope Of Work</label>
                          <?php if(!isset($_GET['id'])) { ?>
                          <input type="text" class="form-control" name="scpwrk[]" id="scpwrk" placeholder="Mention The Scope of Work" autocomplete="off">
                          <?php } ?>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4">
                        <div class="form-group">
                          <label>Add</label>
                          <div id="AddScW">
                            <button class="btn btn-primary AddScW"><strong>+</strong></button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Division for EDIT -->       
                    <?php 
                    if (isset($_GET['sid']) && isset($_GET['id'])) {
                      $scpwqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_workscope` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                      
                      $count_scpw = mysqli_num_rows($scpwqry);
                      
                      if($count_scpw > 0) {
                        $x = 1;
                        while($gtscpw=mysqli_fetch_object($scpwqry)) {
                    ?>
                  <div id="append8" class="col-lg-12">
                    <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                    <div class="col-lg-10 ">
                      <div class="form-group">
                        <input type="text" class="form-control" name="scpwrk[]" id="scpwrk" value="<?php echo $gtscpw->scpwrk; ?>">
                      </div>
                    </div>
                    <button class="btn btn-danger remove_scpwrk" style="margin-left: 15px;"><strong>X</strong></button>
                  </div>
                  <!-- // -->
                  <?php $x++; } } } ?>
                  </div>
                </div>
                <!-- End of Scope Of Work Append -->
              </div>

              <div class="col-lg-12">
                <!-- Start of Upload Corrigendums Append -->
                <div class="col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin: 10px;">
                  <div class="addCrgndm" style="margin-top: 10px; margin-bottom: 20px;">
                    <div class="col-lg-12">
                      <div class="col-lg-6 col-md-8">
                        <div class="form-group">
                          <label for="upcr">Upload Corrigendums</label>
                          <?php if(!isset($_GET['id'])) { ?>
                          <input type="file" class="form-control" name="upcr[]" id="upcr">
                          <?php } ?>
                        </div>
                      </div>
                      <div class="col-lg-2 col-md-4">
                        <div class="form-group">
                          <label>Add</label>
                          <div id="AddCr">
                            <button class="btn btn-primary AddCr"><strong>+</strong></button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Division for EDIT -->       
                    <?php 
                    if (isset($_GET['sid']) && isset($_GET['id'])) {
                      $crqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_crgndm` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                      
                      $count_cr = mysqli_num_rows($crqry);
                      
                      if($count_cr > 0) {
                        $x = 1;
                        while($gtcr=mysqli_fetch_object($crqry)) {
                    ?>
                  <div id="append9" class="col-lg-12">
                    <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                    <div class="col-lg-6 ">
                      <div class="form-group">
                        <input type="text" class="form-control" name="upcr[]" id="upcr" value="<?php echo $gtcr->upcr; ?>" readonly>
                      </div>
                    </div>
                    <button class="btn btn-danger remove_crg" style="margin-left: 15px;"><strong>X</strong></button>
                  </div>
                  <!-- // -->
                  <?php $x++; } } } ?>
                  </div>
                </div>
                <!-- End of Upload Corrigendums Append -->
              </div>

              <div class="col-lg-12" style="margin-top: 10px;">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="etpsts">EMD, TD Fee & Proc. Fee Status</label>
                    <input type="text" class="form-control" name="etpsts" id="etpsts" placeholder="Status of EMD, TD Fee & Proc. Fee" autocomplete="off" value="<?php if (isset($_GET['sid']) && isset($_GET['id'])) { echo $row->etpsts;} ?>">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="tstrpt">Test Report Status</label>
                    <input type="text" class="form-control" name="tstrpt" id="tstrpt" placeholder="Status of Test Report" autocomplete="off" value="<?php if (isset($_GET['sid']) && isset($_GET['id'])) { echo $row->tstrpt;} ?>">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="upldrpt">Upload Test Report</label>
                    <?php if (isset($_GET['sid']) && isset($_GET['id']) && $row->upldrpt != '') { ?>
                    <input type="text" class="form-control" name="rptold" value="<?php echo $row->upldrpt; ?>" readonly>
                    <?php } ?>
                    <input type="file" class="form-control" name="upldrpt" id="upldrpt">
                  </div>
                </div>
              </div>

              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="bidduedt">Bid Due Date</label>
                    <div class='input-group date' id='datetimepicker1'>
                      <input type='text' class="form-control" name="bidduedt" id="bidduedt" placeholder="dd-mm-yyyy" autocomplete="off" value="<?php if(isset($_GET['sid']) && isset($_GET['id'])) { echo date("d-m-Y", strtotime($row->bidduedt)); } ?>">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="trgtdt">Target Date</label>
                    <div class='input-group date' id='datetimepicker2'>
                      <input type='text' class="form-control" name="trgtdt" id="trgtdt" placeholder="dd-mm-yyyy"  autocomplete="off" value="<?php if(isset($_GET['sid']) && isset($_GET['id'])) { echo date("d-m-Y", strtotime($row->trgtdt)); } ?>">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="preparedt">Actual Date of Preparation</label>
                    <div class='input-group date' id='datetimepicker3'>
                      <input type='text' class="form-control" name="preparedt" id="preparedt" placeholder="dd-mm-yyyy"  autocomplete="off" value="<?php if(isset($_GET['sid']) && isset($_GET['id'])) { echo date("d-m-Y", strtotime($row->preparedt)); } ?>">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
              </div>

             <!-- <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="bidengg">Bidding Engineer</label>
                    <select class="form-control" name="bidengg" id="bidengg" readonly>
                      <option value="<?php //echo $_SESSION['ERP_SESS_ID']; ?>"><?php //echo $_SESSION['ERP_SESS_FULLNAME']; ?></option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="costengg">Costing Engineer</label>
                    <select class="form-control" name="costengg" id="costengg">
                      <?php
                        //if (isset($_GET['sid']) && isset($_GET['id'])) {
                         // $getce = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$row->costengg'");
                        // $fthce = mysqli_fetch_object($getce);
                          //echo '<option value="'. $fthce->id . '">' . $fthce->fullname .'</option>';
                        //}
                      ?>
                      <option value="">--- Select ---</option>
                      <?php
                        //$fthq = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                        //while ($getq = mysqli_fetch_object($fthq)) {
                         // echo '<option value="'. $getq->id . '">' . $getq->fullname .'</option>';
                       // }
                      ?>
                    </select>
                  </div>
                </div> 
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="testengg">Testing Engineer</label>
                    <select class="form-control" name="testengg" id="testengg">
                      <?php
                       // if (isset($_GET['sid']) && isset($_GET['id'])) {
                         // $gette = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$row->testengg'");
                          //$fthte = mysqli_fetch_object($gette);
                          //echo '<option value="'. $fthte->id . '">' . $fthte->fullname .'</option>';
                        //}
                      ?>
                      <option value="">--- Select ---</option>
                      <?php
                        //$fthq = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                       // while ($getq = mysqli_fetch_object($fthq)) {
                         // echo '<option value="'. $getq->id . '">' . $getq->fullname .'</option>';
                        //}
                      ?>
                    </select>
                  </div>
                </div>
              </div>-->

              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="smplsub">Sample Submission</label>
                    <select class="form-control" name="smplsub" id="smplsub">
                      <?php
                        if (isset($_GET['sid']) && isset($_GET['id'])) {
                          echo "<option value='$row->smplsub'>".$row->smplsub."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <option value="Yes">Yes</option>
                      <option value="No">No</option>
                    </select>
                  </div>
                </div>
				
				<div id = "smp" class="col-lg-12 " style="border: 3px double #1f5d4b; border-radius: 10px; margin: 10px;">
				<div class="addSpSbm" style="margin-top: 10px;margin-bottom:20px;">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="smplmnf"> Manufacturer</label>
                    <input type="text" class="form-control" name="smplmnf[]" id="smplmnf" placeholder="Mention The  Manufacturer" autocomplete="off" value="<?php if (isset($_GET['sid']) && isset($_GET['id'])) { echo $row->smplmnf;} ?>">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="smlsubdtl">Sample Name</label>
                    <input type="text" class="form-control" name="smlsubdtl[]" id="smlsubdtl" placeholder="Sample Name" autocomplete="off" value="<?php if (isset($_GET['sid']) && isset($_GET['id'])) { echo $row->smlsubdtl;} ?>">
                  </div>
                </div>
				
				<div class="col-lg-3 col-md-4">
                      <div class="form-group">
                        <label>Add More</label>
                        <div id="AddSaM">
                          <button class="btn btn-primary AddSaM" id="AddSaM"><strong>+</strong></button>
                        </div>
                      </div>
                    </div>
					
					<?php 
                    if (isset($_GET['sid']) && isset($_GET['id'])) {
                      $smpsubqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_sampsub` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                      
                      $count_smpsub = mysqli_num_rows($smpsubqry);
                      
                      if($count_smpsub > 0) {
                        $x = 1;
                        while($gttchd=mysqli_fetch_object($smpsubqry)) {
                    ?>
					 <div id="append10" class="col-lg-12">
                    <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                  </div>
				   <?php $x++; } } } ?>
                  </div>
              </div>
              </div>

              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="actsubdtol">Actual Date of Submission (Online)</label>
                    <div class='input-group date' id='datetimepicker4'>
                      <input type='text' class="form-control" name="actsubdtol" id="actsubdtol" placeholder="dd-mm-yyyy"  autocomplete="off" value="<?php if(isset($_GET['sid']) && isset($_GET['id'])) { echo date("d-m-Y", strtotime($row->actsubdtol)); } ?>">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="tchbidopn">Technical Bid Opening</label>
                    <input type='text' class="form-control" name="tchbidopn" id="tchbidopn" placeholder="Mention Technical Bid Opening" autocomplete="off" value="<?php if (isset($_GET['sid']) && isset($_GET['id'])) { echo $row->tchbidopn;} ?>">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="actsubdtoff">Actual Date of Submission (Offline)</label>
                    <div class='input-group date' id='datetimepicker5'>
                      <input type='text' class="form-control" name="actsubdtoff" id="actsubdtoff" placeholder="dd-mm-yyyy" autocomplete="off" value="<?php if(isset($_GET['sid']) && isset($_GET['id'])) { echo date("d-m-Y", strtotime($row->actsubdtoff)); } ?>">
                      <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="submode">Mode of Submission</label>
                    <select class="form-control" name="submode" id="submode">
                      <?php
                        if (isset($_GET['sid']) && isset($_GET['id'])) {
                          echo "<option value='$row->submode'>".$row->submode."</option>";
                        }
                      ?>
                      <option value="">--- Select ---</option>
                      <option value="Online">Online</option>
                      <option value="Offline">Offline</option>
					  <option value="Online & Offline">Online & Offline</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="fncbidopn">Financial Bid Opening</label>
                    <input type='text' class="form-control" name="fncbidopn" id="fncbidopn" placeholder="Mention Financial Bid Opening" autocomplete="off" value="<?php if (isset($_GET['sid']) && isset($_GET['id'])) { echo $row->fncbidopn;} ?>">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="updackn">Upload Acknowledgement</label>
                    <?php if (isset($_GET['sid']) && isset($_GET['id']) && $row->updackn != '') { ?>
                    <input type="text" class="form-control" name="acknold" value="<?php echo $row->updackn; ?>" readonly>
                    <?php } ?>
                    <input type='file' class="form-control" name="updackn" id="updackn">
                  </div>
                </div>
              </div>
			  <div class="col-lg-12">
			  <div class="form-group">
			 <table class="table table-bordered">
			 <thead>
                                                <tr style="color: #900c09;">
                                                    <th>PERSON RESPONSIBLE</th>
                                                    <th>NAME</th>
													<th>TARGET DATE</th>
													<th>COMPLETION DATE</th>
													<th>Attachments</th>
                                                </tr>
                                            </thead>
											<tbody>
                                                <tr>
                                                    <td><label for="bidengg">Bidding Engineer</label></td>
													
													<?php //echo $sub ->smplsub; ?>
													<td>
													<div class="form-group">
                   
                                       <input type='text' class="form-control" name="bidengg" id="bidengg" autocomplete="off" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" readonly>
                                              </div>
													</td>
                                                    <td>
                                                        <div class='input-group date' id='datetimepicker7'>
														<input type='text' class="form-control" name="actsubdtoff1" id="actsubdtoff1" placeholder="dd-mm-yyyy" autocomplete="off" readonly>
														
                                                        
														</div>
                                                    </td>
													<td>
                                                         <div class='input-group date' id='datetimepicker8'>
														<input type='text' class="form-control" name="actsubdtoff2" id="actsubdtoff2" placeholder="dd-mm-yyyy" autocomplete="off" readonly>
														
                                                           
														</div>
                                                    </td>
													<td>
                                                       <div class="form-group">
                                                          <a href=""  >Download File</a> <!-- Bidding Engineer Download File -->
                                                            
                                                             </div>
                                                    </td>
                                                </tr>
												<tr>
                                                    <td><label for="costengg">Costing Engineer</label></td>
													
													
													<td>
													<div class="form-group">
                                                  <input  class="form-control" name="costengg" id="costengg" value="<?php
                                            $csteng = $fthsrch ->costeng;
                                            $qr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$csteng'");
                                            $fthcst = mysqli_fetch_object($qr);
                                            echo $fthcst->fullname;
                                        ?>" readonly>
                                       
									     
										
                                              </div>
													</td>
                                                    <td>
                                                       <div class='input-group date' id='datetimepicker9'>
														<input type='text' class="form-control" name="actsubdtoff3" id="actsubdtoff3" placeholder="dd-mm-yyyy" autocomplete="off" readonly>
														
														</div> 
                                                    </td>
													<td>
                                                         <div class='input-group date' id='datetimepicker10'>
														<input type='text' class="form-control" name="actsubdtoff4" id="actsubdtoff4" placeholder="dd-mm-yyyy" autocomplete="off" readonly >
														
														</div>
                                                    </td>
													<td>
                                                   <div class="form-group">
                                         
                                                             
                                                    <a href="" download>Download File</a>
                                                             <?php //} ?>
                                                         </div>
                                                    </td>
                                                </tr>
												<tr>
                                                    <td><label for="testengg">Testing Engineer</label></td>
													
													
													<td>
													<div class="form-group">
                                    <input  class="form-control" name="testengg" id="testengg" value="<?php
                                            $tsteng = $fthsrch ->testeng;
                                            $qr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$tsteng'");
                                            $fthtst = mysqli_fetch_object($qr);
                                            echo $fthtst->fullname;
                                        ?>" readonly>
                                       
                                              </div>
													</td>
                                                    <td>
                                                        <div class='input-group date' id='datetimepicker11'>
														<input type='text' class="form-control" name="actsubdtoff5" id="actsubdtoff5" placeholder="dd-mm-yyyy" autocomplete="off" readonly>
														
														</div>
                                                    </td>
													<td>
                                                         <div class='input-group date' id='datetimepicker12'>
														<input type='text' class="form-control" name="actsubdtoff6" id="actsubdtoff6" placeholder="dd-mm-yyyy" autocomplete="off" readonly>
														
														</div>
                                                    </td>
													<td>
                                                        <div class="form-group">
                                         
                                                             <?php //if(!isset($_GET['id'])) { ?>
                                                  <a href="" download>Download File</a>
                                                             <?php //} ?>
                                                         </div>
                                                    </td>
                                                </tr>
												
                                            </tbody>
											
			                     </table>
			               </div>
			       </div>
            </fieldset>

            <div class="col-lg-12" style="margin-top: 10px;">
               <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upusrsbmt"; } else { echo "usrsbmt" ;} ?>" id="usrsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
            </div>                   
                    
          </form>
        
        <p style="padding-top: 20px;">&nbsp;</p>
              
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
