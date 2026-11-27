<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  if (isset($_GET['sid'])) {
    $sid = $_GET['sid'];
    $srch = mysqli_query($con, "SELECT * FROM `tend_searching` WHERE `status`='1' AND `id`='$sid'");
    $fthsrch = mysqli_fetch_object($srch);
  }
  //echo $fthsrch->costeng ,$fthsrch->testeng;
?>

<?php
$history="-1"; // Variable set for History back to just 1 recent page.

 if(isset($_POST['usrsbmt'])){
	 $srch_id = $_GET['sid'];
    $tndrnum = $fthsrch->tndrnum;
	$bidengg = $_SESSION['ERP_SESS_ID'];
	 $costengg =  $fthsrch->costeng;
	 $testengg =  $fthsrch->testeng;
	 $state = $fthsrch->state;
	 $bidmeetdt = $fthsrch->bidmeetdt;
	 //echo $bidmeetdt;
	 $bdipubdt= $fthsrch->pubdt;
	 //echo $bdipubdt;
	 $onlstdt = $fthsrch->onsubdt;
	/// echo  $onlstdt;
	 $offlstdt = $fthsrch->offsubdt;
	// echo  $offlstdt;
	 $bidopdt = $fthsrch->tchbidodt;
	 //echo $bidopdt;
	 $submode = $fthsrch->tndrsubmode;
	  //$bidmeetdt = date("Y-m-d H:i", strtotime($_POST['bidmeetdt']));
    $unique_code = mysqli_real_escape_string($con, $_POST['unique_code']);
	$lisondoc = mysqli_real_escape_string($con, $_POST['lisondoc']);
	$lisonagt = mysqli_real_escape_string($con, $_POST['lisonagt']);
	$anpblmon = mysqli_real_escape_string($con, $_POST['anpblmon']);
	$hlpdk = mysqli_real_escape_string($con, $_POST['hlpdk']);
	$tndqnty = mysqli_real_escape_string($con, $_POST['tndqnty']);
	 $tndvle = mysqli_real_escape_string($con, $_POST['tndvle']);
	 $apldqnty = mysqli_real_escape_string($con, $_POST['apldqnty']);
	 $apldvle = mysqli_real_escape_string($con, $_POST['apldvle']);
	 $emdvle = mysqli_real_escape_string($con, $_POST['emdvle']);
	 $emdshp = mysqli_real_escape_string($con, $_POST['emdshp']);
	 $docfee = mysqli_real_escape_string($con, $_POST['docfee']);
	 $docshp = mysqli_real_escape_string($con, $_POST['docshp']);
	 $prcsfee = mysqli_real_escape_string($con, $_POST['prcsfee']);
	 $prcshp = mysqli_real_escape_string($con, $_POST['prcshp']);
	 $rgstfee = mysqli_real_escape_string($con, $_POST['rgstfee']);
	 $rgstshp = mysqli_real_escape_string($con, $_POST['rgstshp']);
    $bidcmpny = mysqli_real_escape_string($con, $_POST['bidcmpny']);
    $chklst = mysqli_real_escape_string($con, $_POST['chklst']);
    //$bidsheet = mysqli_real_escape_string($con, $_POST['bidsheet']);
   // $cststs = mysqli_real_escape_string($con, $_POST['cststs']);
    //$prcbid = mysqli_real_escape_string($con, $_POST['prcbid']);
    //$ltrnum1 = mysqli_real_escape_string($con, $_POST['ltrnum1']);
   // $ltrnum2 = mysqli_real_escape_string($con, $_POST['ltrnum2']);jvrq
   $jvrq = mysqli_real_escape_string($con, $_POST['jvrq']);
   if ($jvrq == "Yes") {
	$jvname = mysqli_real_escape_string($con, $_POST['jvname']);   
   }
    else {
		$jvname = '';
	}
   // $etpsts = mysqli_real_escape_string($con, $_POST['etpsts']);
    //$tstrpt = mysqli_real_escape_string($con, $_POST['tstrpt']);
   // $bidduedt = date("Y-m-d", strtotime($_POST['bidduedt']));
    //$trgtdt = date("Y-m-d", strtotime($_POST['trgtdt']));
    //$preparedt = date("Y-m-d", strtotime($_POST['preparedt']));
    $smplsub = mysqli_real_escape_string($con, $_POST['smplsub']);
    //$smplmnf = mysqli_real_escape_string($con, $_POST['smplmnf']);
    //$smlsubdtl = mysqli_real_escape_string($con, $_POST['smlsubdtl']);
    //$actsubdtol = date("Y-m-d", strtotime($_POST['actsubdtol']));
    //$tchbidopn = mysqli_real_escape_string($con, $_POST['tchbidopn']);
    //$actsubdtoff = date("Y-m-d", strtotime($_POST['actsubdtoff']));
   // $submode = mysqli_real_escape_string($con, $_POST['submode']);
    //$fncbidopn = mysqli_real_escape_string($con, $_POST['fncbidopn']);
	 $created_on = date('Y-m-d H:i:s');
	 /* if ($_FILES['upldrpt']['name'] != '') {
      $upldrpt_name = time().$_FILES['upldrpt']['name'];
      $upldrpt_tmpname = $_FILES['upldrpt']['tmp_name'];
      move_uploaded_file($upldrpt_tmpname, 'uploads/techbid/testreport/'.$upldrpt_name);
    }
    else {
      $upldrpt_name = '';
    }

    if ($_FILES['updackn']['name'] != '') {
      $updackn_name = time().$_FILES['updackn']['name'];
      $updackn_tmpname = $_FILES['updackn']['tmp_name'];
      move_uploaded_file($updackn_tmpname, 'uploads/techbid/acknowledgement/'.$updackn_name);
    }
    else {
      $updackn_name = '';
    }*/
	 // Main Table Insertion
    $insquery = "INSERT INTO `tend_techbid` (`srch_id`, `unique_code`, `tndrnum`,`state`,`bdipubdt`, `onlstdt`, `offlstdt`, `bidmeetdt`,`bidopdt`, `lisondoc`, `lisonagt`, `submode`, `anpblmon`, `hlpdk`, `tndqnty`, `tndvle`,   `apldqnty`, `apldvle`, `emdvle`, `emdshp`, `docfee`, `docshp`, `prcsfee`, `prcshp`, `rgstfee`, `rgstshp`, `bidcmpny`, `chklst`, `jvrq`, `jvname`, `bidengg`, `costengg`, `testengg`, `smplsub`, `approval_stage`,`final_approval`, `created_on`, `status`) VALUES ('$srch_id', '$unique_code','$tndrnum','$state','$bdipubdt','$onlstdt','$offlstdt', '$bidmeetdt', '$bidopdt', '$lisondoc', '$lisonagt', '$submode', '$anpblmon', '$hlpdk', '$tndqnty', '$tndvle', '$apldqnty', '$apldvle', '$emdvle', '$emdshp', '$docfee', '$docshp', '$prcsfee', '$prcshp', '$rgstfee', '$rgstshp', '$bidcmpny', '$chklst','$jvrq','$jvname', '$bidengg', '$costengg', '$testengg', '$smplsub','1', '0', '$created_on', '1')";
	//echo "INSERT INTO `tend_techbid` (`srch_id`, `unique_code`, `tndrnum`, `bidcmpny`, `chklst`,`jvrq`,`jvname`,`bidengg`, `costengg`, `testengg`, `smplsub`, `approval_stage`,`final_approval`, `created_on`, `status`) VALUES ('$srch_id', '$unique_code', '$tndrnum', '$bidcmpny', '$chklst','$jvrq','$jvname', '$bidengg', '$costengg', '$testengg', '$smplsub','1', '0', '$created_on', '1')";
	//$insquery = "INSERT INTO `tend_techbid` (`srch_id`, `unique_code`, `tndrnum`, `bidcmpny`, `chklst`,`jvrq`, `etpsts`, `tstrpt`, `upldrpt`, `bidduedt`, `trgtdt`, `preparedt`, `bidengg`, `costengg`, `testengg`, `smplsub`, `actsubdtol`, `tchbidopn`, `actsubdtoff`, `submode`, `fncbidopn`, `updackn`, `created_on`, `status`) VALUES ('$srch_id', '$unique_code', '$tndrnum', '$bidcmpny', '$chklst','$jvrq', '$etpsts', '$tstrpt', '$upldrpt_name', '$bidduedt', '$trgtdt', '$preparedt', '$bidengg', '$costengg', '$testengg', '$smplsub','$actsubdtol', '$tchbidopn', '$actsubdtoff', '$submode', '$fncbidopn', '$updackn_name', '$created_on', '1')";
	
	$sql = mysqli_query($con, $insquery);
    $last_id = mysqli_insert_id($con);//last insert id
	 if ($sql) {
		 
		 if ($_FILES['upldlstsht']['name'][0] != ''){
		$cnt = count($_FILES['upldlstsht']['name']);

        for($i = 0; $i < $cnt; $i++) {

          $flnm = pathinfo($_FILES['upldlstsht']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['upldlstsht']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["upldlstsht"]["tmp_name"][$i], 'uploads/techbid/checklist/'.$docs);  
		  
          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_checklist` (`unq_code`, `upldlstsht`, `status`) VALUES ('$unique_code', '$docs', '1')");
		  //echo "INSERT INTO `tend_techbid_checklist` (`unq_code`, `upldlstsht`, `status`) VALUES ('$unique_code', '$docs', '1')";
        }
	}	
      // End of Upload Check List/Bid Sheet
	  
	  // Technical Documents
      if ($_FILES['uptechdocs']['name'][0] != ''){
		$cnt = count($_FILES['uptechdocs']['name']);

        for($i = 0; $i < $cnt; $i++) {

          $flnm = pathinfo($_FILES['uptechdocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['uptechdocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["uptechdocs"]["tmp_name"][$i], 'uploads/techbid/techdocs/'.$docs);
		  
		  //for upload document
		   $filnm = pathinfo($_FILES['tupdoc']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extns = pathinfo($_FILES['tupdoc']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docments = $filnm.'-'.date("dmY").$i.'.'.$extns;
          $movefli = move_uploaded_file($_FILES["tupdoc"]["tmp_name"][$i], 'uploads/techbid/tuploadocs/'.$docments);
		  
		   $docname =  mysqli_real_escape_string($con, $_POST['docname'][$i]);  
		    $rfcpgno =  mysqli_real_escape_string($con, $_POST['rfcpgno'][$i]);  
			 $tdisos =  mysqli_real_escape_string($con, $_POST['tdisos'][$i]);  
			  $tprsp =  mysqli_real_escape_string($con, $_POST['tprsp'][$i]);
			  $trmk =  mysqli_real_escape_string($con, $_POST['trmk'][$i]);

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_techdocs` (`unq_code`,`docname`,`rfcpgno`, `uptechdocs`,`tdisos`,`tprsp`,`tupdoc`,`trmk`, `status`) VALUES ('$unique_code','$docname','$rfcpgno', '$docs','$tdisos','$tprsp','$docments','$trmk', '1')");
		  //echo "INSERT INTO `tend_techbid_techdocs` (`unq_code`,`docname`, `uptechdocs`, `status`) VALUES ('$unique_code','$docname', '$docs', '1')" ;
        }
	}	
      // End of Technical Documents
	  
	  // Technical Corrigendum
      if ($_FILES['cuptechdocs']['name'][0] != ''){
		$cnt = count($_FILES['cuptechdocs']['name']);

        for($i = 0; $i < $cnt; $i++) {

          $flnm = pathinfo($_FILES['cuptechdocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['cuptechdocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["cuptechdocs"]["tmp_name"][$i], 'uploads/techbid/techcorgdums/'.$docs);
		  
		  //for upload document
		   $filnm = pathinfo($_FILES['ctupdoc']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['ctupdoc']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docments = $filnm.'-'.date("dmY").$i.'.'.$extn;
        $movefl = move_uploaded_file($_FILES["ctupdoc"]["tmp_name"][$i], 'uploads/techbid/tcrgndmupldocs/'.$docments);
		  
		   $cdocname =  mysqli_real_escape_string($con, $_POST['cdocname'][$i]);  
		    $crfcpgno =  mysqli_real_escape_string($con, $_POST['crfcpgno'][$i]);  
			 $ctdisos =  mysqli_real_escape_string($con, $_POST['ctdisos'][$i]);  
			  $ctprsp =  mysqli_real_escape_string($con, $_POST['ctprsp'][$i]);
			  $ctrmk =  mysqli_real_escape_string($con, $_POST['ctrmk'][$i]);

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_tcrgndm` (`unq_code`,`cdocname`,`crfcpgno`, `cuptechdocs`,`ctdisos`,`ctprsp`,`ctupdoc`,`ctrmk`, `status`) VALUES ('$unique_code','$cdocname','$crfcpgno', '$docs','$ctdisos','$ctprsp','$docments','$ctrmk', '1')");
		  //echo "INSERT INTO `tend_techbid_techdocs` (`unq_code`,`docname`, `uptechdocs`, `status`) VALUES ('$unique_code','$docname', '$docs', '1')" ;
        }
	}	
      // End of Technical Corrigendum
	  
	  
	  
	   // Financial Documents
       if ($_FILES['upfindocs']['name'][0] != '') {
		 $cnt = count($_FILES['upfindocs']['name']);
		
		//echo $cnt;
		//exit();

        for($i = 0; $i < $cnt; $i++) {

          $flnm = pathinfo($_FILES['upfindocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['upfindocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["upfindocs"]["tmp_name"][$i], 'uploads/techbid/financedocs/'.$docs);
		  
		  //for upload document
		   $filnm = pathinfo($_FILES['ftupdoc']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extns = pathinfo($_FILES['ftupdoc']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docments = $filnm.'-'.date("dmY").$i.'.'.$extns;
         $movefl = move_uploaded_file($_FILES["ftupdoc"]["tmp_name"][$i], 'uploads/techbid/fuploadocs/'.$docments);
		  
		  
		  $docnamef =  mysqli_real_escape_string($con, $_POST['docnamef'][$i]);//add for docnamef
		  $frfcpgno =  mysqli_real_escape_string($con, $_POST['frfcpgno'][$i]);
		  $ftdisos =  mysqli_real_escape_string($con, $_POST['ftdisos'][$i]);
		  $ftprsp =  mysqli_real_escape_string($con, $_POST['ftprsp'][$i]);
		  $ftrmk =  mysqli_real_escape_string($con, $_POST['ftrmk'][$i]);

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_findocs` (`unq_code`, `docnamef`,`frfcpgno`,`upfindocs`,`ftdisos`,`ftprsp`,`ftupdoc`,`ftrmk`, `status`) VALUES ('$unique_code', '$docnamef','$frfcpgno','$docs','$ftdisos','$ftprsp','$docments','$ftrmk', '1')");
		  //echo "INSERT INTO `tend_techbid_findocs` (`unq_code`, `docnamef`,`frfcpgno`,`upfindocs`,`ftdisos`,`ftprsp`,`ftupdoc`,`ftrmk`, `status`) VALUES ('$unique_code', '$docnamef','$frfcpgno','$docs','$ftdisos','$ftprsp','$docments','$ftrmk', '1')";
		 
        }
	 }
	 
	 // End of Financial Documents
	 
	 
	  // Financial Corrigendum
       if ($_FILES['upfincdocs']['name'][0] != '') {
		 $cnt = count($_FILES['upfincdocs']['name']);
		
		//echo $cnt;
		//exit();

        for($i = 0; $i < $cnt; $i++) {

          $flnm = pathinfo($_FILES['upfincdocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['upfincdocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["upfincdocs"]["tmp_name"][$i], 'uploads/techbid/financorgdums/'.$docs);
		  
		  //for upload document
		   $filnm = pathinfo($_FILES['fctupdoc']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extns = pathinfo($_FILES['fctupdoc']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docments = $filnm.'-'.date("dmY").$i.'.'.$extns;
        $movefl = move_uploaded_file($_FILES["fctupdoc"]["tmp_name"][$i], 'uploads/techbid/fcrgndmupldocs/'.$docments);
		  
		  
		  $docnamefc =  mysqli_real_escape_string($con, $_POST['docnamefc'][$i]);//add for docnamef
		  $fcrfcpgno =  mysqli_real_escape_string($con, $_POST['fcrfcpgno'][$i]);
		  $fctdisos =  mysqli_real_escape_string($con, $_POST['fctdisos'][$i]);
		  $fctprsp =  mysqli_real_escape_string($con, $_POST['fctprsp'][$i]);
		  $fctrmk =  mysqli_real_escape_string($con, $_POST['fctrmk'][$i]);

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_fcrgndm` (`unq_code`, `docnamefc`,`fcrfcpgno`,`upfincdocs`,`fctdisos`,`fctprsp`,`fctupdoc`,`fctrmk`, `status`) VALUES ('$unique_code', '$docnamefc','$fcrfcpgno','$docs','$fctdisos','$fctprsp','$docments','$fctrmk', '1')");
		 // echo "INSERT INTO `tend_techbid_findocs` (`unq_code`, `docnamef`,`upfindocs`, `status`) VALUES ('$unique_code', '$docnamef','$docs', '1')";
        }
	 }
	 
	 // End of Financial Corrigendum
	 

      // Supporting Documents
       /*if ($_FILES['sptdocs']['name'][0] != ''){
		   
		 $cnt = count($_FILES['sptdocs']['name']);

          for($i = 0; $i < $cnt; $i++) {

          $flnm = pathinfo($_FILES['sptdocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['sptdocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["sptdocs"]["tmp_name"][$i], 'uploads/techbid/supportdocs/'.$docs);

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_supportdocs` (`unq_code`, `sptdocs`, `status`) VALUES ('$unique_code', '$docs', '1')");
        }
	 }*/
      // End of Supporting Documents

      // Upgraded Documents
        /*if ($_FILES['upgrddocs']['name'][0] != ''){
			
		 $cnt = count($_FILES['upgrddocs']['name']);

          for($i = 0; $i < $cnt; $i++) {

          $flnm = pathinfo($_FILES['upgrddocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['upgrddocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["upgrddocs"]["tmp_name"][$i], 'uploads/techbid/upgrds/'.$docs);

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_upgradedocs` (`unq_code`, `upgrddocs`, `status`) VALUES ('$unique_code', '$docs', '1')");
        }
	}*/
      // End of Upgraded Documents

      // JV Documents
        
		/*if ($_FILES['jvdocs']['name'][0] != ''){
			
		$cnt = count($_FILES['jvdocs']['name']);

          for($i = 0; $i < $cnt; $i++) {

          $flnm = pathinfo($_FILES['jvdocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['jvdocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["jvdocs"]["tmp_name"][$i], 'uploads/techbid/jvdocs/'.$docs);

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_jvdocs` (`unq_code`, `jvdocs`, `status`) VALUES ('$unique_code', '$docs', '1')");
        }
	}	*/
      // End of JV Documents

      // Scope of Work
        $num = count($_POST['scpwrk']);

        for($i = 0; $i < $num; $i++) {

          if($_POST['scpwrk'][0]!="") {
			  
            $scpwrkdoc =  mysqli_real_escape_string($con, $_POST['scpwrkdoc'][$i]);
            $scpwrk =  mysqli_real_escape_string($con, $_POST['scpwrk'][$i]);	
			

            $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_workscope` (`unq_code`,`scpwrkdoc`, `scpwrk`, `status`) VALUES ('$unique_code','$scpwrkdoc', '$scpwrk', '1')");
          }
        }
      // End of Scope of Work
	  // Uplaod Corrigendums
      /* if ($_FILES['upcr']['name'][0] != '') {
          
          $cnt = count($_FILES['upcr']['name']);

          for($i = 0; $i < $cnt; $i++) {

            $flnm = pathinfo($_FILES['upcr']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
            $extn = pathinfo($_FILES['upcr']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
            $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
            $movefl = move_uploaded_file($_FILES["upcr"]["tmp_name"][$i], 'uploads/techbid/corrigendums/'.$docs);

            $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_crgndm` (`unq_code`, `upcr`, `status`) VALUES ('$unique_code', '$docs', '1')");
          }
        }*/
      // End of Uplaod Corrigendums
	  
	   //sample submission
	  $cnt = count($_POST['smplmnf']);
		//echo $cnt;
		//exit();

        for($i = 0; $i < $cnt; $i++) {
		
		 $smlsubdtl =  mysqli_real_escape_string($con, $_POST['smlsubdtl'][$i]);
		 $smptchdtl =  mysqli_real_escape_string($con, $_POST['smptchdtl'][$i]);
         $smplmnf =  mysqli_real_escape_string($con, $_POST['smplmnf'][$i]);	
          $smpadrs =  mysqli_real_escape_string($con, $_POST['smpadrs'][$i]); 
		  

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_sampsub` (`unq_code`,`smlsubdtl`, `smptchdtl`,`smplmnf`,`smpadrs`, `status`) VALUES ('$unique_code','$smlsubdtl', '$smptchdtl','$smplmnf','$smpadrs', '1')");
		  
		 //echo "$insqry";
		  //echo "INSERT INTO `tend_techbid_sampsub` (`unq_code`,`smplmnf`, `smlsubdtl`, `status`) VALUES ('$unique_code','$smplmnf', '$smlsubdtl', '1')" ; 
		  
        }
	//End Of sample Submission	
	
	//Sample Submission Corrigendum
      
		 $cnt = count($_POST['smplmnf']);
		//echo $cnt;
		//exit();

        for($i = 0; $i < $cnt; $i++) {
		
		 $csmlsubdtl =  mysqli_real_escape_string($con, $_POST['csmlsubdtl'][$i]);
		 $smpctchdtl =  mysqli_real_escape_string($con, $_POST['smpctchdtl'][$i]);
         $smpclmnf =  mysqli_real_escape_string($con, $_POST['smpclmnf'][$i]);	
          $smpcadrs =  mysqli_real_escape_string($con, $_POST['smpcadrs'][$i]); 
		  

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_smpcrgndm` (`unq_code`,`csmlsubdtl`, `smpctchdtl`,`smpclmnf`,`smpcadrs`, `status`) VALUES ('$unique_code','$csmlsubdtl', '$smpctchdtl','$smpclmnf','$smpcadrs', '1')");
		  
		 //echo "$insqry";
		  //echo "INSERT INTO `tend_techbid_sampsub` (`unq_code`,`smplmnf`, `smlsubdtl`, `status`) VALUES ('$unique_code','$smplmnf', '$smlsubdtl', '1')" ; 
	 }
	  
	 
	//End Of sample Submission	Corrigendum
	
	
	//Important Points Of Tender
	
		 $cnt = count($_POST['impdata']);
		
		//echo $cnt;
		//exit();

        for($i = 0; $i < $cnt; $i++) {

		  $impdata =  mysqli_real_escape_string($con, $_POST['impdata'][$i]);

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_impoint` (`unq_code`, `impdata`, `status`) VALUES ('$unique_code', '$impdata', '1')");
		 // echo "INSERT INTO `tend_techbid_findocs` (`unq_code`, `docnamef`,`upfindocs`, `status`) VALUES ('$unique_code', '$docnamef','$docs', '1')";
        }
	 
	 
	//End Of Important Points Of Tender
	
	
	//Important Points Of Tender Corrigendum
	 
		 $cnt = count($_POST['cimpdata']);
		
		//echo $cnt;
		//exit();

        for($i = 0; $i < $cnt; $i++) {

		  $cimpdata =  mysqli_real_escape_string($con, $_POST['cimpdata'][$i]);

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_impcrgndm` (`unq_code`, `cimpdata`, `status`) VALUES ('$unique_code', '$cimpdata', '1')");
		 // echo "INSERT INTO `tend_techbid_findocs` (`unq_code`, `docnamef`,`upfindocs`, `status`) VALUES ('$unique_code', '$docnamef','$docs', '1')";
        }
	
	//End Of Important Points Of Tender Corrigendum
	
	//Date Extension
	
		 $cnt = count($_POST['dtexet']);
		
		//echo $cnt;
		//exit();

        for($i = 0; $i < $cnt; $i++) {

		  $dtexet =  mysqli_real_escape_string($con, $_POST['dtexet'][$i]);
		  
		  $onlstdtc =  mysqli_real_escape_string($con, $_POST['onlstdtc'][$i]);
		  
		  $offlstdtc =  mysqli_real_escape_string($con, $_POST['offlstdtc'][$i]);

          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_crgdmdate` (`unq_code`, `dtexet`,`onlstdtc`,`offlstdtc`, `status`) VALUES ('$unique_code', '$dtexet','$onlstdtc','$offlstdtc', '1')");
		//echo  "INSERT INTO `tend_techbid_crgdmdate` (`unq_code`, `dtexet`,`onlstdtc`,`offlstdtc`, `status`) VALUES ('$unique_code', '$dtexet','$onlstdtc','$offlstdtc', '1')";
		 // echo "INSERT INTO `tend_techbid_findocs` (`unq_code`, `docnamef`,`upfindocs`, `status`) VALUES ('$unique_code', '$docnamef','$docs', '1')";
        }
	
	//End Of Date Extension 
	
	
		
		
      // Approval Insertion
      $apprvqr = mysqli_query($con,"SELECT * FROM `tend_approval_matrix` WHERE `aprv_form`='Tech Bidding' AND `status`='1'");
      $getemp = mysqli_fetch_object($apprvqr);
      $firstemp = $getemp->frstgemp;
  
          $empid = $firstemp;
        

        $ins = mysqli_query($con, "INSERT INTO `tend_final_approval` (`tndrnum`, `fmtype`, `fmid`, `aprvlstg`, `empid`, `rjct_rsn`, `status`) VALUES ('$tndrnum','Tech Bidding', '$last_id', '1', '$empid', '', '0')");
      

      // End of Approval Insertion
	  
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
 if (isset($_POST['upusrsbmt']) || isset($_POST['upreapply'])) // Update Query
 
 {
	//echo " Say hello";
$sid = $_GET['sid'];
	
    $id = $_GET['id'];
    $tndrnum = $fthsrch->tndrnum;
	$bidengg = $_SESSION['ERP_SESS_ID'];
	 $costengg =  $fthsrch->costeng;
	 $testengg =  $fthsrch->testeng; 
	$state = $fthsrch->state;
	 $bidmeetdt = $fthsrch->bidmeetdt;
	 //echo $bidmeetdt;
	 $bdipubdt= $fthsrch->pubdt;
	 //echo $bdipubdt;
	 $onlstdt = $fthsrch->onsubdt;
	/// echo  $onlstdt;
	 $offlstdt = $fthsrch->offsubdt;
	// echo  $offlstdt;
	 $bidopdt = $fthsrch->tchbidodt;
	 $submode = $fthsrch->tndrsubmode;
    $unique_code = mysqli_real_escape_string($con, $_POST['unique_code']);
	//echo "$testengg";
	$lisondoc = mysqli_real_escape_string($con, $_POST['lisondoc']);
	$lisonagt = mysqli_real_escape_string($con, $_POST['lisonagt']);
	$anpblmon = mysqli_real_escape_string($con, $_POST['anpblmon']);
	$hlpdk = mysqli_real_escape_string($con, $_POST['hlpdk']);
	$tndqnty = mysqli_real_escape_string($con, $_POST['tndqnty']);
	 $tndvle = mysqli_real_escape_string($con, $_POST['tndvle']);
	 $apldqnty = mysqli_real_escape_string($con, $_POST['apldqnty']);
	 $apldvle = mysqli_real_escape_string($con, $_POST['apldvle']);
	 $emdvle = mysqli_real_escape_string($con, $_POST['emdvle']);
	 $emdshp = mysqli_real_escape_string($con, $_POST['emdshp']);
	 $docfee = mysqli_real_escape_string($con, $_POST['docfee']);
	 $docshp = mysqli_real_escape_string($con, $_POST['docshp']);
	 $prcsfee = mysqli_real_escape_string($con, $_POST['prcsfee']);
	 $prcshp = mysqli_real_escape_string($con, $_POST['prcshp']);
	 $rgstfee = mysqli_real_escape_string($con, $_POST['rgstfee']);
	 $rgstshp = mysqli_real_escape_string($con, $_POST['rgstshp']);
    $bidcmpny = mysqli_real_escape_string($con, $_POST['bidcmpny']);
    $chklst = mysqli_real_escape_string($con, $_POST['chklst']);
    //$bidsheet = mysqli_real_escape_string($con, $_POST['bidsheet']);
    //$cststs = mysqli_real_escape_string($con, $_POST['cststs']);
    //$prcbid = mysqli_real_escape_string($con, $_POST['prcbid']);
    //$ltrnum1 = mysqli_real_escape_string($con, $_POST['ltrnum1']);jvrq
    //$ltrnum2 = mysqli_real_escape_string($con, $_POST['ltrnum2']);
	$jvrq = mysqli_real_escape_string($con, $_POST['jvrq']);
	$jvname = mysqli_real_escape_string($con, $_POST['jvname']);
    //tpsts = mysqli_real_escape_string($con, $_POST['etpsts']);
   //tstrpt = mysqli_real_escape_string($con, $_POST['tstrpt']);
    //idduedt = date("Y-m-d", strtotime($_POST['bidduedt']));
   //trgtdt = date("Y-m-d", strtotime($_POST['trgtdt']));
   //preparedt = date("Y-m-d", strtotime($_POST['preparedt']));
    $smplsub = mysqli_real_escape_string($con, $_POST['smplsub']);
   // $smplmnf = mysqli_real_escape_string($con, $_POST['smplmnf']);
    //$smlsubdtl = mysqli_real_escape_string($con, $_POST['smlsubdtl']);
    //ctsubdtol = date("Y-m-d", strtotime($_POST['actsubdtol']));
   //tchbidopn = mysqli_real_escape_string($con, $_POST['tchbidopn']);
   //actsubdtoff = date("Y-m-d", strtotime($_POST['actsubdtoff']));
    //$submode = mysqli_real_escape_string($con, $_POST['submode']);
    //ncbidopn = mysqli_real_escape_string($con, $_POST['fncbidopn']);

    $created_on = date('Y-m-d H:i:s');

   //if($_POST['prcbidold']!='' && $_FILES['updprcbid']['name']== FALSE) {
      //$updprcbid_name = $_POST['prcbidold']; // old value
    //}
    
    //else {
      //$updprcbid_name = time().'-'.$_FILES['updprcbid']['name'];
      //$updprcbid_tmpname = $_FILES['updprcbid']['tmp_name'];
      //move_uploaded_file($updprcbid_tmpname, 'uploads/techbid/pricebid/'.$updprcbid_name);
   // } 

  /* if($_POST['rptold']!='' && $_FILES['upldrpt']['name']== FALSE) {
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
    }*/
	
	 $updqry = "UPDATE `tend_techbid` SET `srch_id`='$sid',`unique_code`='$unique_code',`tndrnum`='$tndrnum', `state`='$state',`bidmeetdt`='$bidmeetdt',`bdipubdt`='$bdipubdt',`onlstdt`='$onlstdt',`offlstdt`='$offlstdt',`bidopdt`='$bidopdt',`lisondoc`='$lisondoc',`lisonagt`='$lisonagt',`submode`='$submode',`anpblmon`='$anpblmon',`hlpdk`='$hlpdk',`tndqnty`='$tndqnty',`tndvle`='$tndvle',`apldqnty`='$apldqnty',`apldvle`='$apldvle',`emdvle`='$emdvle',`emdshp`='$emdshp',`docfee`='$docfee',`docshp`='$docshp',`prcsfee`='$prcsfee',`prcshp`='$prcshp',`rgstfee`='$rgstfee',`rgstshp`='$rgstshp',`bidcmpny`='$bidcmpny',`chklst`='$chklst',`jvrq`='$jvrq',`jvname`='$jvname',`bidengg`='$bidengg',`costengg`='$costengg',`testengg`='$testengg',`smplsub`='$smplsub', WHERE `id`=".$id;
  // echo "UPDATE `tend_techbid` SET `srch_id`='$sid',`unique_code`='$unique_code',`tndrnum`='$tndrnum', `state`='$state',`bidmeetdt`='$bidmeetdt',`bdipubdt`='$bdipubdt',`onlstdt`='$onlstdt',`offlstdt`='$offlstdt',`bidopdt`='$bidopdt',`lisondoc`='$lisondoc',`lisonagt`='$lisonagt',`anpblmon`='$anpblmon',`hlpdk`='$hlpdk',`tndqnty`='$tndqnty',`tndvle`='$tndvle',`apldqnty`='$apldqnty',`apldvle`='$apldvle',`emdvle`='$emdvle',`emdshp`='$emdshp',`docfee`='$docfee',`docshp`='$docshp',`prcsfee`='$prcsfee',`prcshp`='$prcshp',`rgstfee`='$rgstfee',`rgstshp`='$rgstshp',`bidcmpny`='$bidcmpny',`chklst`='$chklst',`jvrq`='$jvrq',`jvname`='$jvname',`bidengg`='$bidengg',`costengg`='$costengg',`testengg`='$testengg',`smplsub`='$smplsub', WHERE `id`=".$id;
  //ry = "UPDATE `tend_techbid` SET `srch_id`='$sid',`unique_code`='$unique_code',`tndrnum`='$tndrnum',`bidcmpny`='$bidcmpny',`chklst`='$chklst',`jvrq`='$jvrq',`etpsts`='$etpsts',`tstrpt`='$tstrpt',`upldrpt`='$upldrpt_name',`bidduedt`='$bidduedt',`trgtdt`='$trgtdt',`preparedt`='$preparedt',`bidengg`='$bidengg',`costengg`='$costengg',`testengg`='$testengg',`smplsub`='$smplsub',`actsubdtol`='$actsubdtol',`tchbidopn`='$tchbidopn',`actsubdtoff`='$actsubdtoff',`submode`='$submode',`fncbidopn`='$fncbidopn',`updackn`='$updackn_name' WHERE `id`=".$id;

    $updsql = mysqli_query($con, $updqry);
	//echo "$updsql";

    if ($updsql) {

      // Scope Of Work
        $dltsw = mysqli_query($con , "DELETE FROM `tend_techbid_workscope` WHERE `unq_code`='$_POST[unique_code]'");

        $cnt_sw = count($_POST['scpwrk']);

        for($k = 0; $k < $cnt_sw;  $k++) {

          $unq_code = $_POST['unique_code'];
		  $scpwrkdoc = mysqli_real_escape_string($con, $_POST['scpwrkdoc'] [$k]);
          $scpwrk = mysqli_real_escape_string($con, $_POST['scpwrk'][$k]);
		  
          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_workscope` (`unq_code`,`scpwrkdoc`, `scpwrk`, `status`) VALUES ('$unq_code','$scpwrkdoc','$scpwrk', '1')");
		// echo "INSERT INTO `tend_techbid_workscope` (`unq_code`, `scpwrk`, `status`) VALUES ('$unq_code','$scpwrk', '1')";
        }
      // End of Scope Of Work


      // Upload Check list 

        //First Delete all the records from the database before any action
        $dltcr = mysqli_query($con , "DELETE FROM `tend_techbid_checklist` WHERE `unq_code`='$_POST[unique_code]'"); 
      if (isset($_FILES['upldlstsht']['name'][0]) && ($_FILES['upldlstsht']['name'][0] != '')) {

        $cntt = count($_FILES['upldlstsht']['name']);
      
        for($i = 0; $i < $cntt; $i++) {
         $uncd = $_POST['unique_code'];
          if(isset($_POST['upldlstsht_u'][$i])!='' && $_FILES['upldlstsht']['name'][$i]== FALSE) //For File update with existing value
          {
            $docs = $_POST['upldlstsht_u'][$i]; // hidden value
          }
          
          else{

            if($_FILES['upldlstsht']['name'][$i]!='') { // for new file insert with previous data exist
              $flnm = pathinfo($_FILES['upldlstsht']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['upldlstsht']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$i.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["upldlstsht"]["tmp_name"][$i], 'uploads/techbid/checklist/'.$docs);
            }

            else {
              $docs = '';
            }
          }
    
		  $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_checklist` (`unq_code`, `upldlstsht`, `status`) VALUES ('$uncd','$docs','1')");
		  //echo "INSERT INTO `tend_techbid_checklist` (`unq_code`, `upldlstsht`, `status`) VALUES ('$uncd','$docs','1')";
        }
      }
	  
      // End of Upload Check list Or Bid Sheet


      // Technical Documents

        //First Delete all the records from the database before any action
        $dlttd = mysqli_query($con , "DELETE FROM `tend_techbid_techdocs` WHERE `unq_code`='$_POST[unique_code]'"); 

        if (isset($_FILES['uptechdocs']['name'][0]) && ($_FILES['uptechdocs']['name'][0] != '')) {

        $cntt = count($_FILES['uptechdocs']['name']);
      
        for($i = 0; $i < $cntt; $i++) {

			$docname =  mysqli_real_escape_string($con, $_POST['docname'][$i]);
			$rfcpgno =  mysqli_real_escape_string($con, $_POST['rfcpgno'][$i]);
			$tdisos =  mysqli_real_escape_string($con, $_POST['tdisos'][$i]);
			$tprsp =  mysqli_real_escape_string($con, $_POST['tprsp'][$i]);
			  $trmk =  mysqli_real_escape_string($con, $_POST['trmk'][$i]);
			
          $uncd = $_POST['unique_code'];
          if(isset($_POST['uptechdocs_u'][$i])!='' && $_FILES['uptechdocs']['name'][$i]== FALSE) //For File update with existing value
          {
            $docs = $_POST['uptechdocs_u'][$i]; // hidden value
          }
          
          else{

            if($_FILES['uptechdocs']['name'][$i]!='') { // for new file insert with previous data exist
              $flnm = pathinfo($_FILES['uptechdocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['uptechdocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$i.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["uptechdocs"]["tmp_name"][$i], 'uploads/techbid/techcorgdums/'.$docs);
			 // $docname =  mysqli_real_escape_string($con, $_POST['docname'][$x]);
            }

            else {
              $docs = '';
            }
          }
		  //for 
		   if(isset($_POST['tupdoc_u'][$i])!='' && $_FILES['tupdoc']['name'][$i]== FALSE) //For File update with existing value
          {
            $docments = $_POST['tupdoc_u'][$i]; // hidden value
          }
          
          else{

            if($_FILES['tupdoc']['name'][$i]!='') { // for new file insert with previous data exist
              $flname = pathinfo($_FILES['tupdoc']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
              $extn = pathinfo($_FILES['tupdoc']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
              $docments = $flname.'-'.date("dmY").$i.'.'.$extn;
              $movedcmnt = move_uploaded_file($_FILES["tupdoc"]["tmp_name"][$i],'uploads/techbid/tuploadocs/'.$docments);
			 // $docname =  mysqli_real_escape_string($con, $_POST['docname'][$x]);
            }

            else {
              $docments = '';
            }
          }
    
		  $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_techdocs` (`unq_code`,`docname`,`rfcpgno`, `uptechdocs`,`tdisos`,`tprsp`,`tupdoc`,`trmk`, `status`) VALUES ('$uncd','$docname','$rfcpgno','$docs','$tdisos','$tprsp','$docments','$trmk','1')");
		  //echo "INSERT INTO `tend_techbid_techdocs` (`unq_code`,`docname`, `uptechdocs`, `status`) VALUES ('$uncd','$docname','$docs','1')";
        }
      }
      // End of Technical Documents
	  
	  //Technical corrigendum
     
	  //First Delete all the records from the database before any action
        $dltctd = mysqli_query($con , "DELETE FROM `tend_techbid_tcrgndm` WHERE `unq_code`='$_POST[unique_code]'"); 

        if (isset($_FILES['cuptechdocs']['name'][0]) && ($_FILES['cuptechdocs']['name'][0] != '')) {

        $cntt = count($_FILES['cuptechdocs']['name']);
      
        for($i = 0; $i < $cntt; $i++) {

			$cdocname =  mysqli_real_escape_string($con, $_POST['cdocname'][$i]);
			$crfcpgno =  mysqli_real_escape_string($con, $_POST['crfcpgno'][$i]);
			$ctdisos =  mysqli_real_escape_string($con, $_POST['ctdisos'][$i]);
			$ctprsp =  mysqli_real_escape_string($con, $_POST['ctprsp'][$i]);
			  $ctrmk =  mysqli_real_escape_string($con, $_POST['ctrmk'][$i]);
			
          $uncd = $_POST['unique_code'];
          if(isset($_POST['cuptechdocs_u'][$i])!='' && $_FILES['cuptechdocs']['name'][$i]== FALSE) //For File update with existing value
          {
            $docs = $_POST['cuptechdocs_u'][$i]; // hidden value
          }
          
          else{

            if($_FILES['cuptechdocs']['name'][$i]!='') { // for new file insert with previous data exist
              $flnm = pathinfo($_FILES['cuptechdocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['cuptechdocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$i.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["cuptechdocs"]["tmp_name"][$i], 'uploads/techbid/techcorgdums/'.$docs);
			 // $docname =  mysqli_real_escape_string($con, $_POST['docname'][$x]);
            }

            else {
              $docs = '';
            }
          }
		  //for 
		   if(isset($_POST['ctupdoc_u'][$i])!='' && $_FILES['ctupdoc']['name'][$i]== FALSE) //For File update with existing value
          {
            $docments = $_POST['ctupdoc_u'][$i]; // hidden value
          }
          
          else{

            if($_FILES['ctupdoc']['name'][$i]!='') { // for new file insert with previous data exist
              $flname = pathinfo($_FILES['ctupdoc']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
              $extn = pathinfo($_FILES['ctupdoc']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
              $docments = $flname.'-'.date("dmY").$i.'.'.$extn;
              $movedcmnt = move_uploaded_file($_FILES["ctupdoc"]["tmp_name"][$i],'uploads/techbid/tcrgndmupldocs/'.$docments);
			 // $docname =  mysqli_real_escape_string($con, $_POST['docname'][$x]);
            }

            else {
              $docments = '';
            }
          }
    
		  $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_tcrgndm` (`unq_code`,`cdocname`,`crfcpgno`, `cuptechdocs`,`ctdisos`,`ctprsp`,`ctupdoc`,`ctrmk`, `status`) VALUES ('$uncd','$cdocname','$crfcpgno','$docs','$ctdisos','$ctprsp','$docments','$ctrmk','1')");
		  //echo "INSERT INTO `tend_techbid_techdocs` (`unq_code`,`docname`, `uptechdocs`, `status`) VALUES ('$uncd','$docname','$docs','1')";
        }
      }
      // End of Technical Corrigendum



      // Financial Documents

        //First Delete all the records from the database before any action
        $dltfd = mysqli_query($con , "DELETE FROM `tend_techbid_findocs` WHERE `unq_code`='$_POST[unique_code]'"); 

        if (isset($_FILES['upfindocs']['name'][0]) && ($_FILES['upfindocs']['name'][0] != '')) {

        $cntt = count($_FILES['upfindocs']['name']);
      
        for($i = 0; $i < $cntt; $i++) {
			
		  $docnamef =  mysqli_real_escape_string($con, $_POST['docnamef'][$i]);
		  $frfcpgno =  mysqli_real_escape_string($con, $_POST['frfcpgno'][$i]);
		  $ftdisos =  mysqli_real_escape_string($con, $_POST['ftdisos'][$i]);
		  $ftprsp =  mysqli_real_escape_string($con, $_POST['ftprsp'][$i]);
		  $ftrmk =  mysqli_real_escape_string($con, $_POST['ftrmk'][$i]);
		  
          $uncd = $_POST['unique_code'];
          if(isset($_POST['upfindocs_u'][$i])!='' && $_FILES['upfindocs']['name'][$i]== FALSE) //For File update with existing value
          {
            $docs = $_POST['upfindocs_u'][$i]; // hidden value
          }
          
          else{

            if($_FILES['upfindocs']['name'][$i]!='') { // for new file insert with previous data exist
              $flnm = pathinfo($_FILES['upfindocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['upfindocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$i.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["upfindocs"]["tmp_name"][$i], 'uploads/techbid/financedocs/'.$docs);
			  //$docnamef =  mysqli_real_escape_string($con, $_POST['docnamef'][$i]);
            }

            else {
              $docs = '';
            }
          }
		  
		  if(isset($_POST['ftupdoc_u'][$i])!='' && $_FILES['ftupdoc']['name'][$i]== FALSE) //For File update with existing value
          {
            $docments = $_POST['ftupdoc_u'][$i]; // hidden value
          }
          
          else{

            if($_FILES['ftupdoc']['name'][$i]!='') { // for new file insert with previous data exist
              $flname = pathinfo($_FILES['ftupdoc']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
              $extn = pathinfo($_FILES['ftupdoc']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
              $docments = $flname.'-'.date("dmY").$i.'.'.$extn;
              $movedcmnt = move_uploaded_file($_FILES["ftupdoc"]["tmp_name"][$i],'uploads/techbid/fuploadocs/'.$docments);
			 // $docname =  mysqli_real_escape_string($con, $_POST['docname'][$x]);
            }

            else {
              $docments = '';
            }
          }
    
		  $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_findocs` (`unq_code`,`docnamef`, `frfcpgno`, `upfindocs`,`ftdisos`,`ftprsp`,`ftupdoc`,`ftrmk`,`status`) VALUES ('$uncd','$docnamef','$frfcpgno','$docs','$ftdisos','$ftprsp','$docments','$ftrmk','1')");
		 
        }
      }
      // End of Financial Documents
	  
	 // Finacial Corrigendum 
	  
	  //First Delete all the records from the database before any action
        $dltfdc = mysqli_query($con , "DELETE FROM `tend_techbid_fcrgndm` WHERE `unq_code`='$_POST[unique_code]'"); 

        if (isset($_FILES['upfincdocs']['name'][0]) && ($_FILES['upfincdocs']['name'][0] != '')) {

        $cntt = count($_FILES['upfincdocs']['name']);
      
        for($i = 0; $i < $cntt; $i++) {
			
		   $docnamefc =  mysqli_real_escape_string($con, $_POST['docnamefc'][$i]);
		  $fcrfcpgno =  mysqli_real_escape_string($con, $_POST['fcrfcpgno'][$i]);
		  $fctdisos =  mysqli_real_escape_string($con, $_POST['fctdisos'][$i]);
		  $fctprsp =  mysqli_real_escape_string($con, $_POST['fctprsp'][$i]);
		  $fctrmk =  mysqli_real_escape_string($con, $_POST['fctrmk'][$i]);
		  
          $uncd = $_POST['unique_code'];
          if(isset($_POST['upfincdocs_u'][$i])!='' && $_FILES['upfincdocs']['name'][$i]== FALSE) //For File update with existing value
          {
            $docs = $_POST['upfincdocs_u'][$i]; // hidden value
          }
          
          else{

            if($_FILES['upfincdocs']['name'][$i]!='') { // for new file insert with previous data exist
              $flnm = pathinfo($_FILES['upfincdocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['upfincdocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$i.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["upfincdocs"]["tmp_name"][$i], 'uploads/techbid/financorgdums/'.$docs);
			  //$docnamef =  mysqli_real_escape_string($con, $_POST['docnamef'][$i]);
            }

            else {
              $docs = '';
            }
          }
		  
		  if(isset($_POST['fctupdoc_u'][$i])!='' && $_FILES['fctupdoc']['name'][$i]== FALSE) //For File update with existing value
          {
            $docments = $_POST['fctupdoc_u'][$i]; // hidden value
          }
          
          else{

            if($_FILES['fctupdoc']['name'][$i]!='') { // for new file insert with previous data exist
              $flname = pathinfo($_FILES['fctupdoc']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
              $extn = pathinfo($_FILES['fctupdoc']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
              $docments = $flname.'-'.date("dmY").$i.'.'.$extn;
              $movedcmnt = move_uploaded_file($_FILES["fctupdoc"]["tmp_name"][$i],'uploads/techbid/fcrgndmupldocs/'.$docments);
			 // $docname =  mysqli_real_escape_string($con, $_POST['docname'][$x]);
            }

            else {
              $docments = '';
            }
          }
    
		  $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_fcrgndm` (`unq_code`,`docnamef`, `fcrfcpgno`, `upfincdocs`,`fctdisos`,`fctprsp`,`fctupdoc`,`fctrmk`,`status`) VALUES ('$uncd','$docnamef','$fcrfcpgno','$docs','$fctdisos','$fctprsp','$docments','$fctrmk','1')");
		 
        }
      }
      // End of Financial Corrigendum
	  


      // Supporting Documents

      //First Delete all the records from the database before any action
        /*$dltsd = mysqli_query($con , "DELETE FROM `tend_techbid_supportdocs` WHERE `unq_code`='$_POST[unique_code]'"); 

         if (isset($_FILES['sptdocs']['name'][0]) && ($_FILES['sptdocs']['name'][0] != '')) {

        $cntt = count($_FILES['sptdocs']['name']);
      
        for($i = 0; $i < $cntt; $i++) {
          $uncd = $_POST['unique_code'];
          if(isset($_POST['sptdocs_u'][$i])!='' && $_FILES['sptdocs']['name'][$i]== FALSE) //For File update with existing value
          {
            $docs = $_POST['sptdocs_u'][$i]; // hidden value
          }
          
          else{

            if($_FILES['sptdocs']['name'][$i]!='') { // for new file insert with previous data exist
              $flnm = pathinfo($_FILES['sptdocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['sptdocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$i.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["sptdocs"]["tmp_name"][$i], 'uploads/techbid/supportdocs/'.$docs);

            }

            else {
              $docs = '';
            }
          }
           
         $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_supportdocs` (`unq_code`, `sptdocs`, `status`) VALUES ('$uncd','$docs','1')");
		 //echo  $docsins;
        }
      }*/
      // End of Supporting Documents
	  
	  
      // Upgraded Documents

        //First Delete all the records from the database before any action
        /*$dltud = mysqli_query($con , "DELETE FROM `tend_techbid_upgradedocs` WHERE `unq_code`='$_POST[unique_code]'"); 
		
        if (isset($_FILES['upgrddocs']['name'][0]) && ($_FILES['upgrddocs']['name'][0] != '')) {

        $cntt = count($_FILES['upgrddocs']['name']);
      
        for($i = 0; $i < $cntt; $i++) {
          $uncd = $_POST['unique_code'];
          if(isset($_POST['upgrddocs_u'][$i])!='' && $_FILES['upgrddocs']['name'][$i]== FALSE) //For File update with existing value
          {
            $docs = $_POST['upgrddocs_u'][$i]; // hidden value
          }
          
          else{

            if($_FILES['upgrddocs']['name'][$i]!='') { // for new file insert with previous data exist
             $flnm = pathinfo($_FILES['upgrddocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['upgrddocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$i.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["upgrddocs"]["tmp_name"][$i], 'uploads/techbid/upgrds/'.$docs);

            }

            else {
              $docs = '';
            }
          }
           
         $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_upgradedocs` (`unq_code`, `upgrddocs`, `status`) VALUES ('$uncd','$docs','1')");
        }
      }*/

      // End of Upgraded Documents


      // JV Documents

        //First Delete all the records from the database before any action
       /* $dltjvd = mysqli_query($con , "DELETE FROM `tend_techbid_jvdocs` WHERE `unq_code`='$_POST[unique_code]'"); 

       if (isset($_FILES['jvdocs']['name'][0]) && ($_FILES['jvdocs']['name'][0] != '')) {

        $cntt = count($_FILES['jvdocs']['name']);
      
        for($i = 0; $i < $cntt; $i++) {
          $uncd = $_POST['unique_code'];
          if(isset($_POST['jvdocs_u'][$i])!='' && $_FILES['jvdocs']['name'][$i]== FALSE) //For File update with existing value
          {
            $docs = $_POST['jvdocs_u'][$i];	// hidden value
			//echo $docs;
          }
          
          else{

            if($_FILES['jvdocs']['name'][$i]!='') { // for new file insert with previous data exist
            $flnm = pathinfo($_FILES['jvdocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['jvdocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$i.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["jvdocs"]["tmp_name"][$i], 'uploads/techbid/jvdocs/'.$docs);

            }

            else {
              $docs = '';
            }
          }
           
          $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_jvdocs` (`unq_code`, `jvdocs`, `status`) VALUES ('$uncd','$docs','1')");
		  //echo  "INSERT INTO `tend_techbid_jvdocs` (`unq_code`, `jvdocs`, `status`) VALUES ('$uncd','$docs','1')";
        }
      }*/
      // End of JV Documents


      // Upload Corrigendums

        //First Delete all the records from the database before any action
       /* $dltcr = mysqli_query($con , "DELETE FROM `tend_techbid_crgndm` WHERE `unq_code`='$_POST[unique_code]'"); 
      if (isset($_FILES['upcr']['name'][0]) && ($_FILES['upcr']['name'][0] != '')) {

        $cntt = count($_FILES['upcr']['name']);
      
        for($i = 0; $i < $cntt; $i++) {
			
          $uc = $_POST['unique_code'];
		  
          if(isset($_POST['upcr_u'][$i])!='' && $_FILES['upcr']['name'][$i]== FALSE) //For File update with existing value
          {
            $docs = $_POST['upcr_u'][$i]; // hidden value
          }
          
          else{

            if($_FILES['upcr']['name'][$i]!='') { // for new file insert with previous data exist
              $flnm = pathinfo($_FILES['upcr']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
              $extn = pathinfo($_FILES['upcr']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
            
              $movefl = move_uploaded_file($_FILES["upcr"]["tmp_name"][$i], 'uploads/techbid/corrigendums/'.$docs);
            }

            else {
              $docs = '';
            }
          }
           
          $insrtn = mysqli_query($con, "INSERT INTO `tend_techbid_crgndm` (`unq_code`, `upcr`, `status`) VALUES ('$uc', '$docs', '1')");
        }
      }*/


      // End of Upload Corrigendums
	  
	  //sample submission
        if ($smplsub == "Yes") {
			$dltsmp = mysqli_query($con , "DELETE FROM `tend_techbid_sampsub` WHERE `unq_code`='$_POST[unique_code]'");

			$cnt_smp = count($_POST['smplmnf']);

			for($x = 0; $x < $cnt_smp;  $x++) {

			  $unq_code = $_POST['unique_code'];
			   
			  $smlsubdtl =  mysqli_real_escape_string($con, $_POST['smlsubdtl'][$x]);
			  $smptchdtl =  mysqli_real_escape_string($con, $_POST['smptchdtl'][$x]);
		        $smplmnf =  mysqli_real_escape_string($con, $_POST['smplmnf'][$x]);
				$smpadrs =  mysqli_real_escape_string($con, $_POST['smpadrs'][$x]);
				
				
			 $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_sampsub` (`unq_code`,`smlsubdtl`, `smptchdtl`,`smplmnf`,`smpadrs`, `status`) VALUES ('$unique_code','$smlsubdtl', '$smptchdtl','$smplmnf','$smpadrs', '1')");
			// echo "INSERT INTO `tend_techbid_sampsub` (`unq_code`,`smplmnf`, `smlsubdtl`, `status`) VALUES ('$unique_code','$smplmnf', '$smlsubdtl', '1'";
			
			}
		}
    // end of sample submission
	
	 //sample submission corrigendum
        if ($smplsub == "Yes") {
			$dltsmpc = mysqli_query($con , "DELETE FROM `tend_techbid_sampsub` WHERE `unq_code`='$_POST[unique_code]'");

			$cnt_smp = count($_POST['smpclmnf']);

			for($x = 0; $x < $cnt_smp;  $x++) {

			  $unq_code = $_POST['unique_code'];
			   
			  $csmlsubdtl =  mysqli_real_escape_string($con, $_POST['csmlsubdtl'][$x]);
			  $smpctchdtl =  mysqli_real_escape_string($con, $_POST['smpctchdtl'][$x]);
		        $smpclmnf =  mysqli_real_escape_string($con, $_POST['smpclmnf'][$x]);
				$smpcadrs =  mysqli_real_escape_string($con, $_POST['smpcadrs'][$x]);
				
				
			 $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_sampsub` (`unq_code`,`csmlsubdtl`, `smpctchdtl`,`smpclmnf`,`smpcadrs`, `status`) VALUES ('$unique_code','$csmlsubdtl', '$smpctchdtl','$smpclmnf','$smpcadrs', '1')");
			// echo "INSERT INTO `tend_techbid_sampsub` (`unq_code`,`smplmnf`, `smlsubdtl`, `status`) VALUES ('$unique_code','$smplmnf', '$smlsubdtl', '1'";
			
			}
		}
    // end of sample submission corrigendum
	//important point
	
	$dltimp = mysqli_query($con , "DELETE FROM `tend_techbid_impoint` WHERE `unq_code`='$_POST[unique_code]'");

			$cnt_imp = count($_POST['impdata']);

			for($x = 0; $x < $cnt_imp;  $x++) {

			  $unq_code = $_POST['unique_code'];
			   
			  $impdata =  mysqli_real_escape_string($con, $_POST['impdata'][$x]);
			
			 $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_impoint` (`unq_code`,`impdata`, `status`) VALUES ('$unique_code','$impdata', '1')");
			}
	
	// End important
	
	//Important Point Corrigendum
	$dltcimp = mysqli_query($con , "DELETE FROM `tend_techbid_impcrgndm` WHERE `unq_code`='$_POST[unique_code]'");

			$cnt_imp = count($_POST['cimpdata']);

			for($x = 0; $x < $cnt_imp;  $x++) {

			  $unq_code = $_POST['unique_code'];
			   
			  $cimpdata =  mysqli_real_escape_string($con, $_POST['cimpdata'][$x]);
			
			 $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_impcrgndm` (`unq_code`,`cimpdata`, `status`) VALUES ('$unique_code','$cimpdata', '1')");
			}
	//End Of Important  Point Corrigendum
	
	//for approval
	  if (isset($_POST['upreapply'])) {
        $updstg = mysqli_query($con, "UPDATE `tend_techbid` SET `approval_stage`='1' WHERE `id`='$id'");
		//echo "UPDATE `tend_techbid` SET `approval_stage`='1' WHERE `id`='$id'";
      }
      $msg = "Tech Bidding details updated successfully";
	  //echo "hello";
    }
    else {
      $msg = "Tech Bidding details can not be updated";
	  //echo " Say hello";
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
	   var jvrq = $("#jvrq").val();
	  var jvname = $("#jvname").val();
      var chklst = $("#chklst").val();
	  var upldlstsht = $("#upldlstsht").val();
	 
      //var bidsheet = $("#bidsheet").val();
      //var prcbid = $("#prcbid").val();
	 //var bidduedt = $("#bidduedt").val();
	  //var trgtdt = $("#trgtdt").val();
	  //var preparedt = $("#preparedt").val();
	  var smplsub = $("#smplsub").val();
	  var smlsubdtl = $("#smlsubdtl").val();
	  var smptchdtl = $("#smptchdtl").val();
	  var smplmnf = $("#smplmnf").val();
	  var smpadrs = $("#smpadrs").val();
	  
	 // var actsubdtol = $("#actsubdtol").val();
	 // var actsubdtoff = $("#actsubdtoff").val(); 
     // var submode = $("#submode").val();

      // Checking for Blank Fields.

      if( bidcmpny ==''){
        $('#bidcmpny').css("border","2px solid #ec1313");
        alert("Provide The Bidding Organisation/Company Name");
        $('#bidcmpny').focus();
        return false;
      }
	   else if(jvrq ==''){
		  $('#bidcmpny').css("border","1px solid #D3D3D3");
		   $('#jvrq').css("border","2px solid #ec1313");
        alert("Provide the provide jv is required or Not");
        $('#jvrq').focus();
        return false;
	  }
	  
	  else if(jvrq == "Yes" && jvname ==''){

        $('#bidcmpny,#jvrq').css("border","1px solid #D3D3D3");

        $('#jvname').css("border","2px solid #ec1313");
        alert("Provide the JV attachment");
        $('#jvname').focus();
        return false;
      }
	  
	  

      else if( chklst =='') {
        $('#bidcmpny,#jvrq,#jvname').css("border","1px solid #D3D3D3");

        $('#chklst').css("border","2px solid #ec1313");
        alert("Mention Whether Check List Has Been Prepared Or Not");
        $('#chklst').focus();
        return false;
		
		
      }
	   else if(chklst == "Yes" && upldlstsht ==''){

        $('#bidcmpny,#jvrq,#jvname, #chklst').css("border","1px solid #D3D3D3");

        $('#upldlstsht').css("border","2px solid #ec1313");
        alert("Provide the check list attachment");
        $('#upldlstsht').focus();
        return false;
      }
	  
	 

	 //else if( bidduedt =='') {
		//$('#bidcmpny,#chklst, #upldlstsht').css("border","1px solid #D3D3D3");

		//$('#bidduedt').css("border","2px solid #ec1313");
		//alert("Provide Bid Due Date");
		//$('#bidduedt').focus();
		//return false;
	  //}
	  
	   // else if( trgtdt =='') {
       // $('#bidcmpny,#chklst, #upldlstsht, #bidduedt ').css("border","1px solid #D3D3D3");

        //$('#trgtdt').css("border","2px solid #ec1313");
        //alert("Provide Target Date");
        //$('#trgtdt').focus();
        //return false;
     // }
	  //else if( preparedt =='') {
       // $('#bidcmpny,#jvrq,#chklst, #upldlstsht, #bidduedt, #trgtdt ').css("border","1px solid #D3D3D3");

       // $('#preparedt').css("border","2px solid #ec1313");
        //alert("Provide Actual Date of Preparation");
        //$('#preparedt').focus();
        //return false;
      //}
	   
	   else if( smplsub =='') {
        $('#bidcmpny,#jvrq,#chklst,#upldlstsht').css("border","1px solid #D3D3D3");

        $('#smplsub').css("border","2px solid #ec1313");
        alert("Mention Sample Submission");
        $('#smplsub').focus();
        return false;
      }
	  
	  else if(smplsub == "Yes" && smlsubdtl ==''){


        $('#bidcmpny,#jvrq, #chklst, #upldlstsht, #smplsub').css("border","1px solid #D3D3D3");

        $('#smlsubdtl').css("border","2px solid #ec1313");
        alert("Provide The Sample Name ");
        $('#smlsubdtl').focus();
        return false;
      }
	  
	   else if(smplsub == "Yes" && smptchdtl ==''){

        $('#bidcmpny,#jvrq, #chklst,#upldlstsht, #smplsub, #smlsubdtl').css("border","1px solid #D3D3D3");

        $('#smptchdtl').css("border","2px solid #ec1313");
        alert("Provide The  Technical Details");
        $('#smptchdtl').focus();
        return false;
	   }
	   else if(smplsub == "Yes" && smplmnf ==''){

        $('#bidcmpny,#jvrq, #chklst,#upldlstsht, #smplsub, #smlsubdtl,#smptchdtl').css("border","1px solid #D3D3D3");

        $('#smplmnf').css("border","2px solid #ec1313");
        alert("Mention The  Manufacturer");
        $('#smplmnf').focus();
        return false;
	   }
	   else if(smplsub == "Yes" && smpadrs ==''){

        $('#bidcmpny,#jvrq, #chklst,#upldlstsht, #smplsub, #smlsubdtl,#smptchdtl,#smplmnf').css("border","1px solid #D3D3D3");

        $('#smpadrs').css("border","2px solid #ec1313");
        alert("Provide  The Address");
        $('#smpadrs').focus();
        return false;
	   }
	   
	  
	  //else if( actsubdtol =='') {
        //$('#bidcmpny, #chklst, #bidduedt, #trgtdt, #preparedt, #smplsub, #smplmnf, #smlsubdtl').css("border","1px solid #D3D3D3");

       // $('#actsubdtol').css("border","2px solid #ec1313");
        //alert("Actual Date of Submission Online");
       // $('#actsubdtol').focus();
       // return false;
     // }
	  
	   //else if( actsubdtoff =='') {
        //$('#bidcmpny, #chklst, #bidduedt, #trgtdt, #preparedt, #smplsub, #smplmnf, #smlsubdtl,#actsubdtol').css("border","1px solid #D3D3D3");

       // $('#actsubdtoff').css("border","2px solid #ec1313");
       // alert("Provide Actual Date of Submission Offline");
        //$('#actsubdtoff').focus();
        //return false;
      //}

     // else if( submode ==''){
        //$('#bidcmpny, #chklst, #bidduedt, #trgtdt, #preparedt, #smplsub, #smplmnf, #smlsubdtl, #actsubdtol, #actsubdtoff ').css("border","1px solid #D3D3D3");

        //$('#submode').css("border","2px solid #ec1313");
       // alert("Select The Mode of Submission");
       // $('#submode').focus();
       // return false;
      //}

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
    
        $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-8"><div class="form-group"><input type="file" name="upldlstsht[]" id="upldlstsht" class="form-control" required></div></div><button class="btn btn-danger remove_list" style="margin-left: 15px;"><strong>X</strong></button></div>');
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
    
        $(wrapper).append('<div class="col-lg-12" id="append2" style="margin-top: 10px;"><div class="col-lg-3"><div class="form-group"><label for="docname">Requirement</label><input type="text" class="form-control" name="docname[]" id="docname" placeholder="Mention The Requirement" autocomplete="off"></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="rfcpgno">Reference Page No.</label><input type="text" class="form-control" name="rfcpgno[]" id="rfcpgno" placeholder="Mention The Reference Page No." autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="uptechdocs">Attachment</label><input type="file" class="form-control" name="uptechdocs[]" id="uptechdocs" rows="2" required></div></div><div class="col-lg-3"> <div class="form-group"><label for="tdisos">Document In Support Of Eligibility</label><input type="text" name="tdisos[]" id="tdisos" class="form-control" placeholder="Mention The Support Of Eligibility" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="tprsp">Person Responsable</label><input type="text" name="tprsp[]" id="tprsp" class="form-control" placeholder="Person Responsable" autocomplete="off"></div></div> <div class="col-lg-3"> <div class="form-group"><label for="tupdoc">Upload Document</label><input type="file" name="tupdoc[]" id="tupdoc" class="form-control"></div></div><div class="col-lg-3"><div class="form-group"><label for="trmk">Remark</label><input type="text" name="trmk[]" id="trmk" class="form-control" placeholder="Mention Remark" autocomplete="off"></div></div><button class="btn btn-danger remove_tchdoc" style="margin-left: 15px;"><strong>X</strong></button></div>');
      }
    });

    $(wrapper).on("click",".remove_tchdoc", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append2').remove(); x--;
    });
  });
</script>
<!-- End of Append of Technical Docs -->

<!-- Append of Technical Corrigendum -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addCTechDocs"); //Fields wrapper
    var add_button      = $(".AddCTD"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append11" style="margin-top: 10px;"><div class="col-lg-3"><div class="form-group"><label for="cdocname">Requirement</label><input type="text" class="form-control" name="cdocname[]" id="cdocname" placeholder="Mention The Requirement" autocomplete="off"></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="crfcpgno">Reference Page No.</label><input type="text" class="form-control" name="crfcpgno[]" id="crfcpgno" placeholder="Mention The Reference Page No" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="cuptechdocs">Attachment</label><input type="file" class="form-control" name="cuptechdocs[]" id="cuptechdocs"  rows="2" required></div></div><div class="col-lg-3"> <div class="form-group"><label for="ctdisos">Document In Support Of Eligibility</label><input type="text" name="ctdisos[]" id="ctdisos" class="form-control" placeholder="Mention The Support Of Eligibility" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="ctprsp">Person Responsable</label><input type="text" name="ctprsp[]" id="ctprsp" class="form-control" placeholder="Person Responsable" autocomplete="off"></div></div> <div class="col-lg-3"> <div class="form-group" required><label for="ctupdoc">Upload Document</label><input type="file" name="ctupdoc[]" id="ctupdoc" class="form-control"></div></div><div class="col-lg-3"><div class="form-group"><label for="ctrmk">Remark</label><input type="text" name="ctrmk[]" id="ctrmk" class="form-control" placeholder="Mention Remark" autocomplete="off"></div></div><button class="btn btn-danger remove_tchcdoc" style="margin-left: 15px;"><strong>X</strong></button></div>');
      }
    });

    $(wrapper).on("click",".remove_tchcdoc", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append11').remove(); x--;
    });
  });
</script>
<!-- End of Append of Technical corrigendum -->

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
    
        $(wrapper).append('<div class="col-lg-12" id="append4" style="margin-top: 10px;"> <div class="col-lg-3" ><div class="form-group"> <label for="docnamef">Requirement</label><input type="text" class="form-control" name="docnamef[]" id="docnamef" placeholder="Mention The Requirement" autocomplete="off" ></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="frfcpgno">Reference Page No.</label><input type="text" class="form-control" name="frfcpgno[]" id="frfcpgno"  placeholder="Mention The Reference Page No." autocomplete="off"></div></div><div class="col-lg-3" ><div class="form-group"> <label for="upfindocs">Attachment</label><input type="file" name="upfindocs[]" id="upfindocs" class="form-control" required></div></div> <div class="col-lg-3"><div class="form-group"><label for="ftdisos">Document In Support Of Eligibility</label><input type="text" name="ftdisos[]" id="ftdisos" class="form-control" placeholder="Mention The Support Of Eligibility" autocomplete="off"></div></div><div class="col-lg-3"> <div class="form-group"><label for="ftprsp">Person Responsable</label><input type="text" name="ftprsp[]" id="ftprsp" class="form-control" placeholder="Person Responsable" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="ftupdoc">Upload Document</label> <input type="file" name="ftupdoc[]" id="ftupdoc" class="form-control"></div></div><div class="col-lg-3"><div class="form-group"> <label for="ftrmk">Remark</label><input type="text" name="ftrmk[]" id="ftrmk" class="form-control" placeholder="Mention Remark" autocomplete="off"></div></div><button class="btn btn-danger remove_findoc" style="margin-left: 15px;"><strong>X</strong></button></div>');
      }
    });

    $(wrapper).on("click",".remove_findoc", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append4').remove(); x--;
    });
  });
</script>
<!-- End of Append of Financial Docs -->

<!-- Append of Financial Docs -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addCFinDocs"); //Fields wrapper
    var add_button      = $(".AddCFD"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append12"  style="margin-top: 10px;"><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="docnamefc">Requirement</label><input type="text" class="form-control" name="docnamefc[]" id="docnamefc" placeholder="Mention The Requirement" autocomplete="off"></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"> <label for="fcrfcpgno">Reference Page No.</label><input type="text" class="form-control" name="fcrfcpgno[]" id="fcrfcpgno"   placeholder="Mention The Reference Page No." autocomplete="off"></div></div><div class="col-lg-3 col-md-4 col-sm-4 col-xs-4"><div class="form-group"><label for="upfincdocs">Attachment</label><input type="file" class="form-control" name="upfincdocs[]" id="upfincdocs"></div></div><div class="col-lg-3"><div class="form-group"><label for="fctdisos">Document In Support Of Eligibility</label><input type="text" name="fctdisos[]" id="fctdisos" class="form-control" placeholder="Mention The Support Of Eligibility" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="fctprsp">Person Responsable</label><input type="text" name="fctprsp[]" id="fctprsp" class="form-control" placeholder="Person Responsable" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="fctupdoc">Upload Document</label><input type="file" name="fctupdoc[]" id="fctupdoc" class="form-control"></div></div><div class="col-lg-3">  <div class="form-group"><label for="fctrmk">Remark</label> <input type="text" name="fctrmk[]" id="fctrmk" class="form-control" placeholder="Mention Remark" autocomplete="off"></div> </div><button class="btn btn-danger remove_cfindoc" style="margin-left: 15px;"><strong>X</strong></button></div>');
      }
    });

    $(wrapper).on("click",".remove_cfindoc", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append12').remove(); x--;
    });
  });
</script>
<!-- End of Append of Financial Docs -->

<!-- Append of Supporting Docs -->
<!--<script type="text/javascript">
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
</script>-->
<!-- End of Append of Supporting Docs -->

<!-- Append of Upgraded Docs -->
<!--<script type="text/javascript">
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
</script>-->
<!-- End of Append of Upgraded Docs -->

<!-- Append of JV Docs -->
<!--<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addJvDocs"); //Fields wrapper
    var add_button      = $(".AddJvD"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append7"><div class="col-lg-6"><div class="form-group"><input type="file" name="jvdocs[]" id="jvdocs" class="form-control" required></div></div><button class="btn btn-danger remove_jvdoc" style="margin-left: 15px;"><strong>X</strong></button></div>');
      }
    });

    $(wrapper).on("click",".remove_jvdoc", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append7').remove(); x--;
    });
  });
</script>-->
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
    
        $(wrapper).append('<div class="col-lg-12" id="append8"><div class="col-lg-4 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><input type="text" class="form-control" name="scpwrkdoc[]" id="scpwrkdoc" placeholder="Mention The Document Name" autocomplete="off"></div> </div><div class="col-lg-6"><div class="form-group"><input type="text" name="scpwrk[]" id="scpwrk" class="form-control" placeholder="Mention The Scope of Work For JV" autocomplete="off" required></div></div><button class="btn btn-danger remove_scpwrk" style="margin-left: 15px;"><strong>X</strong></button></div>');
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
<!--<script type="text/javascript">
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
</script>-->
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
    
        $(wrapper).append('<div id="append10" class="col-lg-12"><div class="col-lg-2"><div class="form-group"><input type="text" class="form-control" name="smlsubdtl[]" id="smlsubdtl" placeholder="Mention The Sample Name" autocomplete="off" ></div></div> <div class="col-lg-3"><div class="form-group"><input type="text" class="form-control" name="smptchdtl[]" id="smptchdtl" placeholder="Mention The  Technical Details" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><input type="text" class="form-control" name="smplmnf[]" id="smplmnf" placeholder="Mention The  Manufacturer Name" autocomplete="off" ></div></div><div class="col-lg-3"><div class="form-group"><input type="text" class="form-control" name="smpadrs[]" id="smpadrs" placeholder="Mention The Address" autocomplete="off"></div></div><button class="btn btn-danger remove_smp" style="margin-left: 5px;"><strong>X</strong></button>');
      }
    });

    $(wrapper).on("click",".remove_smp", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append10').remove(); x--;
    });
  });
</script>
<!-- End Of  script sample submission  -->

<!-- Append of sample submission Corrigendum -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addCSpSbm"); //Fields wrapper
    var add_button      = $(".AddCSaM"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div id="append15" class="col-lg-12"><div class="col-lg-2"><div class="form-group"> <label for="csmlsubdtl">Sample Name</label><input type="text" class="form-control" name="csmlsubdtl[]" id="csmlsubdtl" placeholder="Mention The Sample Name" autocomplete="off"></div></div><div class="col-lg-3"> <div class="form-group"><label for="smpctchdtl">Technical Details</label><input type="text" class="form-control" name="smpctchdtl[]" id="smpctchdtl" placeholder="Mention The  Technical Details" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="smpclmnf">Manufacturer</label><input type="text" class="form-control" name="smpclmnf[]" id="smpclmnf" placeholder="Mention The  Manufacturer Name" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="smpcadrs">Address</label><input type="text" class="form-control" name="smpcadrs[]" id="smpcadrs" placeholder="Mention The Address" autocomplete="off"></div></div><button class="btn btn-danger remove_csmp" style="margin-left: 5px;"><strong>X</strong></button>');
      }
    });

    $(wrapper).on("click",".remove_csmp", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append15').remove(); x--;
    });
  });
</script>
<!-- End  script for sample submission Corrigendum-->

<!-- Append of Important point of Tender -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".impTD"); //Fields wrapper
    var add_button      = $(".AddImP"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div id="append13" class="col-lg-12"><div class="col-lg-4"><div class="form-group"> <input type="text" class="form-control" name="impdata[]" id="impdata" placeholder="Mention The Important point "  autocomplete="off" ></div></div><button class="btn btn-danger remove_imp" style="margin-left: 5px;"><strong>X</strong></button>');
      }
    });

    $(wrapper).on("click",".remove_imp", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append13').remove(); x--;
    });
  });
</script>
<!--End of Important point of tender -->

<!-- Append of Important point of tender Corrigendum -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".impCTD"); //Fields wrapper
    var add_button      = $(".AddCImP"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div id="append16" class="col-lg-12"> <div class="col-lg-4"><div class="form-group"> <input type="text" class="form-control" name="cimpdata[]" id="cimpdata" placeholder="Mention The Important points" value="" autocomplete="off" ></div></div><button class="btn btn-danger remove_cimp" style="margin-left: 5px;"><strong>X</strong></button>');
      }
    });

    $(wrapper).on("click",".remove_cimp", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append16').remove(); x--;
    });
  });
</script>
<!-- End  script for Important point of tender Corrigendum-->

<!--Append of  Corrigendum Date -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addCrgdmdt"); //Fields wrapper
    var add_button      = $(".AddCDT"); //Add button ID
   
    var x = 1; //initlal text box count
	 var y = 10; // for datepicker x
	 var z = 15; //for datepicker z
	 var a = 20; //for datepicker a
	 
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div id="append14" class="col-lg-12" style="margin-top: 10px;" ><div class="col-lg-4 col-md-6"><div class="form-group"><label for="dtexet">Date Extension</label><div class="input-group date" id="datetimepicker'+y+'"><input type="text" name="dtexet[]" id="dtexet" class="form-control" placeholder="DD-MM-YYYY" autocomplete="off"><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span></div></div></div><div class="col-lg-3 col-md-6"><div class="form-group"><label for="onlstdtc"> Last Date Online</label><div class="input-group date" id="datetimepicker'+z+'"><input type="text" name="onlstdtc[]" id="onlstdtc" class="form-control" autocomplete="off" placeholder="DD-MM-YYYY"><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span> </span></div></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><label for="offlstdtc">Last Date Offline</label><div class="input-group date" id="datetimepicker'+a+'"><input type="text" name="offlstdtc[]" id="offlstdtc" class="form-control" autocomplete="off" placeholder="DD-MM-YYYY"><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span></div></div> </div><button class="btn btn-danger remove_cdt" style="margin-left: 5px;"><strong>X</strong></button>');
      }
	    $('#datetimepicker'+y).datetimepicker({ format:'DD-MM-YYYY', });
		$('#datetimepicker'+z).datetimepicker({ format:'DD-MM-YYYY', });
		$('#datetimepicker'+a).datetimepicker({ format:'DD-MM-YYYY', });
      y++; z++; a++;
    });

    $(wrapper).on("click",".remove_cdt", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append14').remove(); x--;
    });
  });
</script>
<!--End Of Script Corrigendum Date -->

<!--  script for Upload Check list hidden-->
<script type="text/javascript">
  function display() {
    y = $('#chklst').val();
    if(y == 'Yes')
    {
      $('#rev').show();
    }else{
      $('#rev').hide();
    }
  }
</script>

<?php if (isset($_GET['sid']) && isset($_GET['id'])) { ?>
  <script type="text/javascript">
    $(document).ready(function(){
      display();
       $("#chklst").change(function(){
        display();
      });
    });
  </script>
<?php } else { ?>
<script>
  $(document).ready(function(){
    $('#rev').hide();
    $("#chklst").change(function(){
      display();
    });
  });
</script>
<?php } ?>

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
<!-- Sample submission upload file -->
<script type="text/javascript">
  function display2() {
    z = $('#smplsub').val();
    if(z == 'Yes')
    {
      $('#smp').show();
    }else{
      $('#smp').hide();
    }
  }
</script>

<?php if (isset($_GET['sid']) && isset($_GET['id'])) { ?>
  <script type="text/javascript">
    $(document).ready(function(){
      display2();
       $("#smplsub").change(function(){
        display2();
      });
    });
  </script>
<?php } else { ?>
<script>
  $(document).ready(function(){
    $('#smp').hide();
    $("#smplsub").change(function(){
      display2();
    });
  });
</script>
<?php } ?>
<!--End of  Sample submission upload field -->

<script type="text/javascript">
  function display3() {
    z = $('#jvrq').val();
    if(z == 'Yes')
    {
      $('#jv').show();
    }else{
      $('#jv').hide();
    }
  }
</script>

<?php if ( isset($_GET['id'])) { ?>
  <script type="text/javascript">
    $(document).ready(function(){
      display3();
       $("#jvrq").change(function(){
        display3();
      });
    });
  </script>
<?php } else { ?>
<script>
  $(document).ready(function(){
    $('#jv').hide();
    $("#jvrq").change(function(){
      display3();
    });
  });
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
		 <!-- Reject Section -->
        <?php
          if (isset($_GET['id']) && $row->approval_stage == 0) {
            $tbidid = $_GET['id'];
			
            $fapqr = mysqli_query($con, "SELECT `rjct_rsn` FROM `tend_final_approval` WHERE `fmtype`='Tech Bidding' AND `fmid`='$tbidid' ORDER BY `rjct_on` DESC limit 1");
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
                    <label for="tndorg">Tender Organisation/Company</label>
                    <input type="text" name="tndorg" id="tndorg" class="form-control" value="<?php  ?>" readonly>
                  </div>
                </div>
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="state">State</label>
                    <input type="text" name="state" id="state" class="form-control"  value="<?php $state =  $fthsrch->state;
                                            $qr = mysqli_query($con, "SELECT `sname` FROM `tend_state` WHERE `id`='$state'");
                                            $fthtstat = mysqli_fetch_object($qr);
                                            echo  $fthtstat->sname; ?>" readonly>
                  </div>
                </div>
              </div>
			  <div class="col-lg-12">
			  <div class="col-lg-4 col-md-6">
			  <div class="form-group">
                  <label for="bdipubdt">Bidding Publish Date</label>
                    <input type="text" name="bdipubdt" id="bdipubdt" class="form-control"   value="<?php echo date("d-m-Y h:i A", strtotime($fthsrch->pubdt)); ?>" readonly>
                </div>
				</div>
				<div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="onlstdt">Last Date (Online)</label>
                    <input type="text" name="onlstdt" id="onlstdt" class="form-control" value="<?php echo date("d-m-Y h:i A", strtotime($fthsrch->onsubdt)); ?>" readonly>
                  </div>
                </div>
				 <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="offlstdt"> Last Date (Offline)</label>
                    <input type="text" name="offlstdt" id="offlstdt" class="form-control" value="<?php echo date("d-m-Y h:i A", strtotime($fthsrch->offsubdt)); ?>" readonly>
                  </div>
                </div>
			  </div>
			  <div class="col-lg-12">
			  <div class="col-lg-4 col-md-6">
                <div class="form-group">
                  <label for="bidmeetdt">Pre-Bid Meeting Date & Time</label>
                    <input type="text" name="bidmeetdt" id="bidmeetdt" class="form-control" placeholder="dd-mm-yyyy" autocomplete="off" value="<?php echo date("d-m-Y h:i A", strtotime($fthsrch->bidmeetdt)); ?>" readonly>
                </div>
              </div>
			  <div class="col-lg-4 col-md-6">
                <div class="form-group">
                  <label for="bidopdt">Bidding Opening Date </label>
                    <input type="text" name="bidopdt" id="bidopdt" class="form-control" placeholder="dd-mm-yyyy" autocomplete="off" value="<?php echo date("d-m-Y", strtotime($fthsrch->tchbidodt)); ?>" readonly>
                </div>
              </div>
			  <div class="col-lg-4 col-md-6">
                <div class="form-group">
                  <label for="compldt">Completion Period </label>
                    <input type="text" name="compldt" id="compldt" class="form-control" placeholder="dd-mm-yyyy" autocomplete="off" value="<?php  ?>">
                </div>
              </div>
			  </div>
			  <div class="col-lg-12">
			    <div class="col-lg-4 col-md-6">
			      <div class="form-group">
			       <label for="tendocmnt">Tender Document </label>
			       <input type="file" class="form-control" name="tendocmnt" id="tendocmnt" placeholder="Enter The Tender Document" autocomplete="off">
			      </div>
			     </div>
			     <div class="col-lg-4 col-md-6">
			      <div class="form-group">
			        <label for="lisondoc">Liasion Document </label>
			          <input type="text" class="form-control" name="lisondoc" id="lisondoc" placeholder="Enter The Liasion Document" value="<?php if(isset($_GET['id'])) { echo $row->lisondoc; } ?>" autocomplete="off">
			       </div>
			     </div>
			  <div class="col-lg-4 col-md-6">
			    <div class="form-group">
			      <label for="lisonagt">Liasion Agent </label>
			        <input type="text" class="form-control" name="lisonagt" id="lisonagt" placeholder="Enter The Liasion Agent" value="<?php if(isset($_GET['id'])) { echo $row->lisonagt; } ?>" autocomplete="off">
			    </div>
			   </div>     
			  </div>
			  <div class="col-lg-12">
			    <div class="col-lg-4 col-md-6">
			      <div class="form-group">
			       <label for="submode">Submission Mode</label>
			       <input type="text" class="form-control" name="submode" id="submode" autocomplete="off" value="<?php echo $fthsrch->tndrsubmode; ?>" readonly>
			      </div>
			     </div>
			     <div class="col-lg-4 col-md-6">
			      <div class="form-group">
			        <label for="anpblmon">Any Problem Online </label>
			          <input type="text" class="form-control" name="anpblmon" id="anpblmon" placeholder="Enter The Any Problem Online"  value="<?php if(isset($_GET['id'])) { echo $row->anpblmon; } ?>">
			       </div>
			     </div>
			  <div class="col-lg-4 col-md-6">
			    <div class="form-group">
			      <label for="hlpdk">Help Desk </label>
			        <input type="text" class="form-control" name="hlpdk" id="hlpdk" placeholder="Enter The Help Desk" value="<?php if(isset($_GET['id'])) { echo $row->hlpdk; } ?>" >
			    </div>
			   </div>     
			  </div>
			  <div class="col-lg-12">
			  <div class="col-lg-6 col-md-6">
                <div class="form-group">
				<label for="tndqnty">Tender Quantity</label>
                  <input type="text" name="tndqnty" id="tndqnty" class="form-control"  value="<?php if(isset($_GET['id'])) { echo $row->tndqnty; } ?>" placeholder="Enter The Tender Quantity "  autocomplete="off">
                </div>
              </div>
			  <div class="col-lg-6 col-md-6">
                <div class="form-group">
				<label for="tndvle">Value</label>
                  <input type="text" name="tndvle" id="tndvle" class="form-control"   placeholder="Enter The Value "value="<?php if(isset($_GET['id'])) { echo $row->tndvle; } ?>" autocomplete="off">
                </div>
              </div>
			  
			  </div>
			   <div class="col-lg-12">
			  <div class="col-lg-6 col-md-6">
                <div class="form-group">
				<label for="apldqnty">Applied Quantity</label>
                  <input type="text" name="apldqnty" id="apldqnty" class="form-control"  placeholder="Enter The Applied Quantity " value="<?php if(isset($_GET['id'])) { echo $row->apldqnty; } ?>"  autocomplete="off">
                </div>
              </div>
			  <div class="col-lg-6 col-md-6">
                <div class="form-group">
				<label for="apldvle">Value</label>
                  <input type="text" name="apldvle" id="apldvle" class="form-control"   placeholder="Enter The Value " value="<?php if(isset($_GET['id'])) { echo $row->apldvle; } ?>" autocomplete="off">
                </div>
              </div>
			  
			  </div>
			   <div class="col-lg-12">
			  <div class="col-lg-6 col-md-6">
                <div class="form-group">
				<label for="emdvle">EMD Value</label>
                  <input type="text" name="emdvle" id="emdvle" class="form-control"   placeholder="Enter The EMD Value" value="<?php if(isset($_GET['id'])) { echo $row->emdvle; } ?>"  autocomplete="off">
                </div>
              </div>
			  <div class="col-lg-6 col-md-6">
                <div class="form-group">
				<label for="emdshp">Shape</label>
                  <input type="text" name="emdshp" id="emdshp" class="form-control"   placeholder="Enter The Shape" value="<?php if(isset($_GET['id'])) { echo $row->emdshp; } ?>" autocomplete="off">
                </div>
              </div>
			   </div>
			   
			   <div class="col-lg-12">
			  <div class="col-lg-6 col-md-6">
                <div class="form-group">
				<label for="docfee">Document Fee</label>
                  <input type="text" name="docfee" id="docfee" class="form-control"   placeholder="Enter The Document Fee" value="<?php if(isset($_GET['id'])) { echo $row->docfee; } ?>" autocomplete="off">
                </div>
              </div>
			  <div class="col-lg-6 col-md-6">
                <div class="form-group">
				<label for="docshp">Shape</label>
                  <input type="text" name="docshp" id="docshp" class="form-control"    placeholder="Enter The Shape" value="<?php if(isset($_GET['id'])) { echo $row->docshp; } ?>" autocomplete="off">
                </div>
              </div>
			  </div>
			  <div class="col-lg-12">
			  <div class="col-lg-6 col-md-6">
                <div class="form-group">
				<label for="prcsfee">Processing Fee</label>
                  <input type="text" name="prcsfee" id="prcsfee" class="form-control"   placeholder="Enter The Processing Fee" value="<?php if(isset($_GET['id'])) { echo $row->prcsfee; } ?>" autocomplete="off">
                </div>
              </div>
			  <div class="col-lg-6 col-md-6">
                <div class="form-group">
				<label for="prcshp">Shape</label>
                  <input type="text" name="prcshp" id="prcshp" class="form-control"   placeholder="Enter The Shape" value="<?php if(isset($_GET['id'])) { echo $row->prcshp; } ?>" autocomplete="off">
                </div>
              </div>
			   
			  </div>
			  <div class="col-lg-12">
			  <div class="col-lg-6 col-md-6">
                <div class="form-group">
				<label for="rgstfee">Registration Fee</label>
                  <input type="text" name="rgstfee" id="rgstfee" class="form-control"  placeholder="Enter The Registration Fee" value="<?php if(isset($_GET['id'])) { echo $row->rgstfee; } ?>" autocomplete="off">
                </div>
              </div>
			  <div class="col-lg-6 col-md-6">
                <div class="form-group">
				<label for="rgstshp">Shape</label>
                  <input type="text" name="rgstshp" id="rgstshp" class="form-control"   placeholder="Enter The Shape" value="<?php if(isset($_GET['id'])) { echo $row->rgstshp; } ?>" autocomplete="off">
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
			<div class="col-lg-12" style="margin-top:10px; margin-bottom: 20px;">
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
                    <label for="jvrq">IS JV REQUIRED  ?</label>
                    <select class="form-control" name="jvrq" id="jvrq">
                      <?php
                      if (isset($_GET['id'])) {
                        echo '<option value="'. $row->jvrq . '">' . $row->jvrq .'</option>';
                      }
                    ?>
            
                      <option value="">--- Select JV ---</option>
                      <option value="Yes">Yes</option>
                      <option value="No">No</option>
                    </select>
                  </div>
                </div>
				
				 <div id="jv" class="col-lg-4">
                    <div  class="form-group">
                      <label for="jvname">JV Name</label>
                      <input type="text" class="form-control" name="jvname" id="jvname" placeholder="Mention The JV Name" value="<?php if(isset($_GET['id'])) { echo $row->jvname; } ?>" autocomplete="off">
                    </div>
                  </div>
			 </div>
                <!-- Start of Scope of Work Append -->
				
				
                 <div class="col-lg-12 addScpWrk" style="margin-top: 10px; margin-bottom: 20px;">
					<div class="col-lg-12">
					<?php if (!isset($_GET['id'])) { ?>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="scpwrkdoc">Document Name</label>
                      <input type="text" class="form-control" name="scpwrkdoc[]" id="scpwrkdoc" placeholder="Mention The Document  Name" autocomplete="off">
                    </div>
                  </div>
                      <div class="col-lg-6 col-md-8">
                        <div class="form-group">
                          <label for="scpwrk">Scope Of Work For JV</label>
                          <input type="text" class="form-control" name="scpwrk[]" id="scpwrk" placeholder="Mention The Scope of Work For JV" autocomplete="off">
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
				    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="scpwrkdoc">Document Name</label>
                      <input type="text" class="form-control" name="scpwrkdoc[]" id="scpwrkdoc" value="<?php echo $gtscpw->scpwrkdoc; ?>">
                    </div>
                  </div>
                    <div class="col-lg-6">
                      <div class="form-group">
					  <label for="scpwrk">Scope Of Work For JV</label>
                        <input type="text" class="form-control" name="scpwrk[]" id="scpwrk" value="<?php echo $gtscpw->scpwrk; ?>">
                      </div>
                    </div>
                    <button class="btn btn-danger remove_scpwrk" style="margin-left: 15px;"><strong>X</strong></button>
                  </div>
                  <!-- // -->
                  <?php $x++; } } } ?>
                  </div>
               
				<!--End of Scope Of Work  -->
				
				
			   
            
				<!-- Start of check list  -->
				<div class="col-lg-12" style=" float: right; margin-top: 10px; margin-bottom: 20px;">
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
              <!-- Start of Uplaod Check List/Bid Sheet Append -->
             
                <div  id="rev" class=" col-lg-8 addLists" >
                  <div class="col-lg-12">
                    <div class="col-lg-8 col-md-8">
                      <div class="form-group">
                        <label for="upldlstsht">Upload Check list </label>
                      <?php if(!isset($_GET['id'])) { ?>
                        <input type="file" class="form-control" name="upldlstsht[]" id="upldlstsht">
					  <?php } ?>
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
					  <?php 
                        if (isset($_GET['sid']) && isset($_GET['id'])) {
                          if($gtchklst->upldlstsht !='') { 
                      ?>
                        <input type="text" class="form-control" name="upldlstsht[]" id="upldlstsht" value="<?php echo $gtchklst->upldlstsht; ?>" readonly>
						<input type="hidden" class="form-control" name="upldlstsht_u[]" value="<?php echo $gtchklst->upldlstsht; ?>">
                      <?php } else { ?>
                        <input type="hidden" class="form-control" name="upldlstsht_u[]" value="">
                      <?php } } ?>
                        <input type="file" class="form-control" name="upldlstsht[]" id="upldlstsht">
                      </div>
                    </div>
                    <button class="btn btn-danger remove_list" style="margin-left: 15px;"><strong>X</strong></button>
                  </div>
                  <!-- // -->
                  <?php $x++; } } } ?>
                </div>
            
              <!-- End of Uplaod Check List/Bid Sheet Append -->
			  </div>
			  
			  <!--Start Of Corrigendum Date -->
			  <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 10px;">
			  <div class="addCrgdmdt">
			  <legend><h6>Corrigendum Date Changes</h6></legend>
			 <div class="col-lg-12">
			 <?php if (!isset($_GET['id'])) { ?>
			  <div class="col-lg-4 col-md-6">
			  <div class="form-group">
                  <label for="dtexet">Date Extension</label>
				  <div class='input-group date' id='datetimepicker1'>
                    <input type="text" name="dtexet[]" id="dtexet" class="form-control" placeholder="DD-MM-YYYY" autocomplete="off">
					<span class="input-group-addon">
                              <span class="glyphicon glyphicon-calendar"></span>
                            </span>
					</div>
                </div>
				</div>
				<div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="onlstdtc"> Last Date Online</label>
					 <div class='input-group date' id='datetimepicker2'>
                    <input type="text" name="onlstdtc[]" id="onlstdtc" class="form-control" autocomplete="off" placeholder="DD-MM-YYYY" value="<?php echo date("d-m-Y ", strtotime($fthsrch->onsubdt)); ?>" readonly >
					<span class="input-group-addon">
                              <span class="glyphicon glyphicon-calendar"></span>
                            </span>
					</div>
                  </div>
                </div>
				 <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="offlstdtc">Last Date Offline</label>
					<div class='input-group date' id='datetimepicker3'>
                    <input type="text" name="offlstdtc[]" id="offlstdtc" class="form-control" autocomplete="off" placeholder="DD-MM-YYYY" value="<?php echo date("d-m-Y ", strtotime($fthsrch->offsubdt)); ?>" readonly >
					<span class="input-group-addon">
                              <span class="glyphicon glyphicon-calendar"></span>
                            </span>
					</div>
                  </div>
                </div>
				
				  <?php } ?>
                  <div class="col-lg-1 col-md-2 col-sm-2 col-xs-2">
                    <div class="form-group">
                      <label>Add</label>
                      <div id="AddCDT">
                        <a href="javascript:void(0)" class="btn btn-primary AddCDT" id="add">+</a>
                      </div>
                    </div>
                  </div>
				</div>
				
				<!-- Division for EDIT -->       
              <?php 
                    if (isset($_GET['sid']) && isset($_GET['id'])) {
                      $cdateqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_crgdmdate` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                      
                      $count_cdt = mysqli_num_rows($cdateqry);
					  //echo $count_cdt;
                      
                      if($count_cdt > 0) {
                        $x = 1;
                        while($gtdt=mysqli_fetch_object($cdateqry)) {
							//echo $gtdt;
                    ?>
			   <div id="append14" style="margin: auto;">
				<div class="col-lg-12" style="margin-top: 20px;">
               <div class="col-lg-4 col-md-6">
			    <div class="form-group">
                  <label for="dtexet">Date Extension</label>
				  <div class='input-group date' id='datetimepicker1'>
                    <input type="text" name="dtexet[]" id="dtexet" class="form-control" placeholder="DD-MM-YYYY" value="<?php echo $gtdt->dtexet;?>" autocomplete="off">
					<span class="input-group-addon">
                              <span class="glyphicon glyphicon-calendar"></span>
                            </span>
					</div>
                </div>
				</div>
                  <div class="col-lg-3 col-md-6">
                  <div class="form-group">
                    <label for="onlstdtc"> Last Date Online</label>
					 <div class='input-group date' id='datetimepicker2'>
                    <input type="text" name="onlstdtc[]" id="onlstdtc" class="form-control" autocomplete="off" placeholder="DD-MM-YYYY" value="<?php echo $gtdt->onlstdtc;?>">
					<span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                      </span>
					</div>
                  </div>
				  </div>
				<div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="offlstdtc">Last Date Offline</label>
					<div class='input-group date' id='datetimepicker3'>
                    <input type="text" name="offlstdtc[]" id="offlstdtc" class="form-control" autocomplete="off" placeholder="DD-MM-YYYY"value="<?php echo $gtdt->offlstdtc;?>">
					<span class="input-group-addon">
                              <span class="glyphicon glyphicon-calendar"></span>
                            </span>
					</div>
                  </div>
                </div>

                  <?php //if ($n > 1) { ?>
				 
                  <button class="btn btn-danger remove_cdt" style="margin-top:22px;">X</button>
                  <?php //} ?>
                </div>
                <!-- // -->
              <?php $x++; } } } ?>
              </div>
				
				</div>
			  </div>
			 <!-- End Of Corrigendum Date -->
			  
                             <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Collapsible Accordion Panel Group
                            </div>
                            <!-- .panel-heading -->
                            <div class="panel-body">
                                <div class="panel-group" id="accordion">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">Collapsible Group Item #1</a>
                                            </h4>
                                        </div>
                                        <div id="collapseOne" class="panel-collapse collapse in">
                                            <div class="panel-body">
                                                             <!--Technical Documents -->
			 <div class="addTechDocs">
			   <div class="col-lg-12" style="margin-top: 10px; border-bottom: 2px dotted blue;">
				<legend><h6>Technical Documents</h6></legend>
      
                <?php if (!isset($_GET['id'])) { ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="docname">Requirement</label>
                      <input type="text" class="form-control" name="docname[]" id="docname" placeholder="Mention The Document  Name" autocomplete="off">
                    </div>
                  </div>
                 <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="rfcpgno">Reference Page No. </label>
                      <input type="text" class="form-control" name="rfcpgno[]" id="rfcpgno"   placeholder="Mention The Reference Page No." autocomplete="off">
                    </div>
                  </div>
				 
                  <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                    <div class="form-group">
                      <label for="uptechdocs">Attachment</label>
                      <input type="file" class="form-control" name="uptechdocs[]" id="uptechdocs"  rows="2" >
                    </div>
                  </div>
				   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="tdisos">Document In Support Of Eligibility</label>
                          <input type="text" name="tdisos[]" id="tdisos" class="form-control" placeholder="Mention The Support Of Eligibility" autocomplete="off">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="tprsp">Person Responsable</label>
                          <input type="text" name="tprsp[]" id="tprsp" class="form-control" placeholder="Person Responsable" autocomplete="off">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="tupdoc">Upload Document</label>
                          <input type="file" name="tupdoc[]" id="tupdoc" class="form-control">
                        </div>
                      </div>
					   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="trmk">Remark</label>
                          <input type="text" name="trmk[]" id="trmk" class="form-control" placeholder="Mention Remark" autocomplete="off">
                        </div>
                      </div>
				  
                <?php } ?>
                  <div class="col-lg-1 col-md-2 col-sm-2 col-xs-2">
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
                <div id="append2" class="row" style="margin: auto; border-bottom: 2px dotted blue;">
				<div class="col-lg-12" style="margin-top: 20px;">
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="docname">Requirement</label>
                      <input type="text" class="form-control" name="docname[]" id="docname" placeholder="Mention The Document  Name" value="<?php echo $gttchd->docname;?>" autocomplete="off" required>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6 ">
                    <div class="form-group">
                      <label for="rfcpgno">Reference Page No.</label>
                      <input type="text" class="form-control" name="rfcpgno[]" id="rfcpgno" rows="2"  placeholder="Mention The Requirement" value="<?php echo $gttchd->rfcpgno;?>" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="uptechdocs">Attachment</label>
                      <?php 
                        if (isset($_GET['sid']) && isset($_GET['id'])) {
                          if($gttchd->uptechdocs !='') { 
                      ?>
                        <input type="text" class="form-control" name="olduptechdocs[]" id="olduptechdocs" value="<?php echo $gttchd->uptechdocs; ?>" readonly>
                      <input type="hidden" class="form-control" name="uptechdocs_u[]" value="<?php echo $gttchd->uptechdocs; ?>">
                      <?php } else { ?>
                        <input type="hidden" class="form-control" name="uptechdocs_u[]" value="">
                      <?php } } ?>
                      <input type="file" class="form-control" name="uptechdocs[]" id="uptechdocs">
                    </div>
                  </div>
				     <div class="col-lg-3">
                        <div class="form-group">
                          <label for="tdisos">Document In Support Of Eligibility</label>
                          <input type="text" name="tdisos[]" id="tdisos" class="form-control" placeholder="Mention The Name of The Brand" value="<?php echo $gttchd->tdisos;?>" autocomplete="off">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="tprsp">Person Responsable</label>
                          <input type="text" name="tprsp[]" id="tprsp" class="form-control" placeholder="Source of Material" value="<?php echo $gttchd->tprsp;?>" autocomplete="off">
                        </div>
                      </div>
                     <div class="col-lg-3">
                     <div class="form-group">
                      <label for="tupdoc">Attachment</label>
                      <?php 
                        if (isset($_GET['sid']) && isset($_GET['id'])) {
                          if($gttchd->tupdoc !='') { 
                      ?>
                        <input type="text" class="form-control" name="oldtupdoc[]" id="oldtupdoc" value="<?php echo $gttchd->tupdoc; ?>" readonly>
                      <input type="hidden" class="form-control" name="tupdoc_u[]" value="<?php echo $gttchd->tupdoc; ?>">
                      <?php } else { ?>
                        <input type="hidden" class="form-control" name="tupdoc_u[]" value="">
                      <?php } } ?>
                      <input type="file" class="form-control" name="tupdoc[]" id="tupdoc">
                    </div>
                  </div>
					   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="trmk">Remark</label>
                          <input type="text" name="trmk[]" id="trmk" class="form-control" placeholder="Source of Material"value="<?php echo $gttchd->trmk;?>" autocomplete="off">
                        </div>
						 </div>
                  <?php //if ($n > 1) { ?>
				 
                  <button class="btn btn-danger remove_tchdoc" style="margin-top:22px;">X</button>
                  <?php //} ?>
                </div>
                <!-- // -->
              <?php $x++; } } } ?>
              </div>
			  
			  
			  <!--Technical Corrigendum -->
			  <div class="addCTechDocs">
			   <div class="col-lg-12" style="margin-top: 10px; border-bottom: 2px dotted blue;">
				<legend><h6>Technical Corrigendum  </h6></legend>
                
                <?php if (!isset($_GET['id'])) { ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="cdocname">Requirement</label>
                      <input type="text" class="form-control" name="cdocname[]" id="cdocname" placeholder="Mention The Requirement" autocomplete="off">
                    </div>
                  </div>
                 <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="crfcpgno">Reference Page No.</label>
                      <input type="text" class="form-control" name="crfcpgno[]" id="crfcpgno"   placeholder="Mention The Reference Page No." autocomplete="off">
                    </div>
                  </div>
				 
                  <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                    <div class="form-group">
                      <label for="cuptechdocs">Attachment</label>
                      <input type="file" class="form-control" name="cuptechdocs[]" id="cuptechdocs"  rows="2" >
                    </div>
                  </div>
				  <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ctdisos">Document In Support Of Eligibility</label>
                          <input type="text" name="ctdisos[]" id="ctdisos" class="form-control" placeholder="Mention The Support Of Eligibility" autocomplete="off">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ctprsp">Person Responsable</label>
                          <input type="text" name="ctprsp[]" id="ctprsp" class="form-control" placeholder="Person Responsable" autocomplete="off">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ctupdoc">Upload Document</label>
                          <input type="file" name="ctupdoc[]" id="ctupdoc" class="form-control">
                        </div>
                      </div>
					   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ctrmk">Remark</label>
                          <input type="text" name="ctrmk[]" id="ctrmk" class="form-control" placeholder="Mention Remark" autocomplete="off">
                        </div>
                      </div>
				  
                   <?php } ?>
                    <div class="col-lg-1 col-md-2 col-sm-2 col-xs-2">
                       <div class="form-group">
                      <label>Add</label>
                      <div id="AddCTD">
                        <a href="javascript:void(0)" class="btn btn-primary AddCTD" id="add">+</a>
                      </div>
                    </div>
                  </div>
                
				</div>
                <!-- Division for EDIT -->       
              <?php 
                    if (isset($_GET['sid']) && isset($_GET['id'])) {
                      $tcrghdqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_tcrgndm` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                      
                      $count_tchd = mysqli_num_rows($tcrghdqry);
					  //echo $count_tchd;
                      
                      if($count_tchd > 0) {
                        $x = 1;
                        while($gtchcrg=mysqli_fetch_object($tcrghdqry)) {
							//echo $gttchd;
                    ?>
                <div id="append11" class="row" style="margin: auto; border-bottom: 2px dotted blue;">
				<div class="col-lg-12" style="margin-top: 20px;">
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="cdocname">Requirement</label>
                      <input type="text" class="form-control" name="cdocname[]" id="cdocname" placeholder="Mention The Document  Name" value="<?php echo $gtchcrg->docname;?>" autocomplete="off" required>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="crfcpgno">Reference Page No.</label>
                      <input type="text" class="form-control" name="crfcpgno[]" id="crfcpgno" rows="2" value="<?php echo $gtchcrg->crfcpgno;?>"  autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="cuptechdocs">Attachment</label>
                      <?php 
                        if (isset($_GET['sid']) && isset($_GET['id'])) {
                          if($gtchcrg->cuptechdocs !='') { 
                      ?>
                        <input type="text" class="form-control" name="oldcuptechdocs[]" id="oldcuptechdocs" value="<?php echo $gtchcrg->cuptechdocs; ?>" readonly>
                      <input type="hidden" class="form-control" name="cuptechdocs_u[]" value="<?php echo $gtchcrg->cuptechdocs; ?>">
                      <?php } else { ?>
                        <input type="hidden" class="form-control" name="cuptechdocs_u[]" value="">
                      <?php } } ?>
                      <input type="file" class="form-control" name="cuptechdocs[]" id="cuptechdocs">
                    </div>
                  </div>
				     <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ctdisos">Document In Support Of Eligibility</label>
                          <input type="text" name="ctdisos[]" id="ctdisos" class="form-control" value =<?php echo $gtchcrg->ctdisos ?> autocomplete="off">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ctprsp">Person Responsable</label>
                          <input type="text" name="ctprsp[]" id="ctprsp" class="form-control" value =<?php echo $gtchcrg->ctprsp  ?> autocomplete="off">
                        </div>
                      </div>
                       <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ctupdoc">Upload Document</label>
						  <?php 
                        if (isset($_GET['sid']) && isset($_GET['id'])) {
                          if($gtchcrg->ctupdoc !='') { 
                      ?>
                          <input type="text" class="form-control" name="oldctupdoc[]" id="oldctupdoc" value="<?php echo $gtchcrg->ctupdoc; ?>" readonly>
						  <input type="hidden" class="form-control" name="ctupdoc_u[]" value="<?php echo $gtchcrg->ctupdoc; ?>">
						   <?php } else { ?>
                        <input type="hidden" class="form-control" name="ctupdoc_u[]" value="">
                      <?php } } ?>
                      <input type="file" class="form-control" name="ctupdoc[]" id="ctupdoc">
                        </div>
                      </div>
					   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ctrmk">Remark</label>
                          <input type="text" name="ctrmk[]" id="ctrmk" class="form-control" value=<?php echo $gtchcrg->ctrmk ?> autocomplete="off">
                        </div>
				    </div>
                  <button class="btn btn-danger remove_tchcdoc" style="margin-top:22px;">X</button>
                  <?php //} ?>
                 </div>
                 <!-- // -->
                <?php $x++; } } } ?>
                </div>
               </div>
		   	<!--End of Technical Corrigendum -->
			
			</div>
			<!--End of Technical Document -->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">Collapsible Group Item #2</a>
                                            </h4>
                                        </div>
                                        <div id="collapseTwo" class="panel-collapse collapse">
                                            <div class="panel-body">
               <!--Start Of Financial  Documents -->
			<div class="addFinDocs">
			<div class="col-lg-12" style="margin-top: 10px; border-bottom: 2px dotted blue;">
				<legend><h6>Financial  Documents</h6></legend>
                
                <?php if (!isset($_GET['id'])) { ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="docnamef">Requirement</label>
                      <input type="text" class="form-control" name="docnamef[]" id="docnamef" placeholder="Mention The Document  Name" autocomplete="off">
                    </div>
                  </div>
				  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="frfcpgno">Reference Page No.</label>
                      <input type="text" class="form-control" name="frfcpgno[]" id="frfcpgno"   placeholder="Mention The Reference Page No." autocomplete="off">
                    </div>
                  </div>
                 
                  <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                    <div class="form-group">
                      <label for="upfindocs">Attachment</label>
                      <input type="file" class="form-control" name="upfindocs[]" id="upfindocs" rows="2">
                    </div>
                  </div>
				   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ftdisos">Document In Support Of Eligibility</label>
                          <input type="text" name="ftdisos[]" id="ftdisos" class="form-control" placeholder="Mention The Support Of Eligibility" autocomplete="off">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ftprsp">Person Responsable</label>
                          <input type="text" name="ftprsp[]" id="ftprsp" class="form-control" placeholder="Person Responsable" autocomplete="off">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ftupdoc">Upload Document</label>
                          <input type="file" name="ftupdoc[]" id="ftupdoc" class="form-control">
                        </div>
                      </div>
					   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ftrmk">Remark</label>
                          <input type="text" name="ftrmk[]" id="ftrmk" class="form-control" placeholder="Mention Remark" autocomplete="off">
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
                <div id="append4" class="row" style="margin: auto; border-bottom: 2px dotted blue;">
				<div class="col-lg-12" style="margin-top: 20px;">
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="docnamef">Requirement</label>
                      <input type="text" class="form-control" name="docnamef[]" id="docnamef" placeholder="Mention The Document  Name" value="<?php echo $gtfind->docnamef;?>" autocomplete="off" required>
                    </div>
                  </div>
				  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="frfcpgno">Reference Page No.</label>
                      <input type="text" class="form-control" name="frfcpgno[]" id="frfcpgno" rows="2"   value="<?php echo $gtfind->frfcpgno;?>" autocomplete="off">
                    </div>
                  </div>
                  
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="upfindocs">Attachment</label>
                       <?php 
                        if (isset($_GET['sid']) && isset($_GET['id'])) {
                          if($gtfind->upfindocs !='') { 
                      ?>
                        <input type="text" class="form-control" name="oldupfindocs[]" id="oldupfindocs" value="<?php echo $gtfind->upfindocs; ?>" readonly>
                      <input type="hidden" class="form-control" name="upfindocs_u[]" value="<?php echo $gtfind->upfindocs; ?>">
                      <?php } else { ?>
                        <input type="hidden" class="form-control" name="upfindocs_u[]" value="">
                      <?php } } ?>
                      <input type="file" class="form-control" name="upfindocs[]" id="upfindocs">
                    </div>
                  </div>
				  <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ftdisos">Document In Support Of Eligibility</label>
                          <input type="text" name="ftdisos[]" id="ftdisos" class="form-control" placeholder="Mention The Support Of Eligibility" value= "<?php echo $gtfind->ftdisos;?>" autocomplete="off">
                        </div>
                      </div>
					  <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ftprsp">Person Responsable</label>
                          <input type="text" name="ftprsp[]" id="ftprsp" class="form-control" placeholder="Person Responsable" value="<?php echo $gtfind->ftprsp;?>" autocomplete="off">
						  </div>
						  </div>
					<div class="col-lg-3">
                    <div class="form-group">
                      <label for="ftupdoc">Attachment</label>
                       <?php 
                        if (isset($_GET['sid']) && isset($_GET['id'])) {
                          if($gtfind->ftupdoc !='') { 
                      ?>
                        <input type="text" class="form-control" name="oldftupdoc[]" id="oldupfindocs" value="<?php echo $gtfind->ftupdoc; ?>" readonly>
                      <input type="hidden" class="form-control" name="ftupdoc_u[]" value="<?php echo $gtfind->ftupdoc; ?>">
                      <?php } else { ?>
                        <input type="hidden" class="form-control" name="ftupdoc_u[]" value="">
                      <?php } } ?>
                      <input type="file" class="form-control" name="ftupdoc[]" id="ftupdoc">
                    </div>
                  </div>
						   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ftrmk">Remark</label>
                          <input type="text" name="ftrmk[]" id="ftrmk" class="form-control" placeholder="Mention Remark" value="<?php echo $gtfind->ftrmk;?>" autocomplete="off">
                        </div>
                      </div>
                        
                  <?php //if ($n > 1) { ?>
                  <button class="btn btn-danger remove_findoc" style="margin-top:22px;">X</button>
                  <?php //} ?>
                </div>
				
                <!-- // -->
				 </div>
              <?php $x++; } } } ?>
			 
               </div>
          <!--End Finacial Document -->
			  
			  
			  <!--Financial corrigendum -->
			  
              <div class="addCFinDocs">
				<legend><h6>Financial Corrigendum  </h6></legend>
                <div class="col-lg-12" style="margin-top: 10px; border-bottom: 2px dotted blue;">
                <?php if (!isset($_GET['id'])) { ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="docnamefc">Requirement</label>
                      <input type="text" class="form-control" name="docnamefc[]" id="docnamefc" placeholder="Mention The Document  Name" autocomplete="off">
                    </div>
                  </div>
				  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="fcrfcpgno">Reference Page No.</label>
                      <input type="text" class="form-control" name="fcrfcpgno[]" id="fcrfcpgno"   placeholder="Mention The Reference Page No." autocomplete="off">
                    </div>
                  </div>
                 
                  <div class="col-lg-3 col-md-4 col-sm-4 col-xs-4">
                    <div class="form-group">
                      <label for="upfincdocs">Attachment</label>
                      <input type="file" class="form-control" name="upfincdocs[]" id="upfincdocs">
                    </div>
                  </div>
				   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="fctdisos">Document In Support Of Eligibility</label>
                          <input type="text" name="fctdisos[]" id="fctdisos" class="form-control" placeholder="Mention The Support Of Eligibility" autocomplete="off">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="fctprsp">Person Responsable</label>
                          <input type="text" name="fctprsp[]" id="fctprsp" class="form-control" placeholder="Person Responsable" autocomplete="off">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="fctupdoc">Upload Document</label>
                          <input type="file" name="fctupdoc[]" id="fctupdoc" class="form-control">
                        </div>
                      </div>
					   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="fctrmk">Remark</label>
                          <input type="text" name="fctrmk[]" id="fctrmk" class="form-control" placeholder="Mention Remark" autocomplete="off">
                        </div>
                      </div>
				  
                <?php } ?>
                  <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                    <div class="form-group">
                      <label>Add</label>
                      <div id="AddCFD">
                        <a href="javascript:void(0)" class="btn btn-primary AddCFD" id="add">+</a>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Division for EDIT -->       
               <?php 
                    if (isset($_GET['sid']) && isset($_GET['id'])) {
                      $fincqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_fcrgndm` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                      
                      $count_find = mysqli_num_rows($fincqry);
                      
                      if($count_find > 0) {
                        $x = 1;
                        while($gtfinc=mysqli_fetch_object($fincqry)) {
                    ?>
                <div id="append12" class="row" style="margin: auto; border-bottom: 2px dotted blue;">
				<div class="col-lg-12" style="margin-top: 20px;">
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="docnamefc">Requirement</label>
                      <input type="text" class="form-control" name="docnamefc[]" id="docnamefc" placeholder="Mention The Document  Name" value="<?php echo $gtfinc->docnamefc;?>"  required>
                    </div>
                  </div>
				  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="fcrfcpgno">Reference Page No.</label>
                      <input type="text" class="form-control" name="fcrfcpgno[]" id="fcrfcpgno"   placeholder="Mention The Reference Page No." value="<?php echo $gtfinc->fcrfcpgno;?>" >
                    </div>
                  </div>
                  
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="upfincdocs">Attachment</label>
                       <?php 
                        if (isset($_GET['sid']) && isset($_GET['id'])) {
                          if($gtfinc->upfincdocs !='') { 
                      ?>
                        <input type="text" class="form-control" name="oldupfincdocs[]" id="oldupfincdocs" value="<?php echo $gtfinc->upfincdocs; ?>" readonly>
                      <input type="hidden" class="form-control" name="upfincdocs_u[]" value="<?php echo $gtfinc->upfincdocs; ?>">
                      <?php } else { ?>
                        <input type="hidden" class="form-control" name="upfincdocs_u[]" value="">
                      <?php } } ?>
                      <input type="file" class="form-control" name="upfincdocs[]" id="upfincdocs">
                    </div>
                  </div>
				   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="fctdisos">Document In Support Of Eligibility</label>
                          <input type="text" name="fctdisos[]" id="fctdisos" class="form-control" placeholder="Mention The Support Of Eligibility" value= "<?php echo $gtfinc->fctdisos;?>" >
                        </div>
                      </div>
					  <div class="col-lg-3">
                        <div class="form-group">
                          <label for="fctprsp">Person Responsable</label>
                          <input type="text" name="fctprsp[]" id="fctprsp" class="form-control" placeholder="Person Responsable" value="<?php echo $gtfinc->fctprsp;?>" >
						  </div>
						  </div>
				  <div class="col-lg-3">
                     <div class="form-group">
                      <label for="fctupdoc">Attachment</label>
                       <?php 
                        if (isset($_GET['sid']) && isset($_GET['id'])) {
                          if($gtfinc->fctupdoc !='') { 
                      ?>
                        <input type="text" class="form-control" name="oldfctupdoc[]" id="oldfctupdoc" value="<?php echo $gtfinc->fctupdoc; ?>" readonly>
                      <input type="hidden" class="form-control" name="fctupdoc_u[]" value="<?php echo $gtfinc->fctupdoc; ?>">
                      <?php } else { ?>
                        <input type="hidden" class="form-control" name="fctupdoc_u[]" value="">
                      <?php } } ?>
                      <input type="file" class="form-control" name="fctupdoc[]" id="fctupdoc">
                    </div>
                  </div>
						   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="fctrmk">Remark</label>
                          <input type="text" name="fctrmk[]" id="fctrmk" class="form-control" placeholder="Mention Remark" value="<?php echo $gtfinc->fctrmk;?>" >
                        </div>
                      </div>
                        
                    <?php //if ($n > 1) { ?>
                    <button class="btn btn-danger remove_cfindoc" style="margin-top:22px;">X</button>
                    <?php //} ?>
                      </div>
				
                      <!-- // -->
					  </div>
                   <?php $x++; } } } ?>
			      
                  </div>
			    
				  <!--End of Finacial Corrigendum  -->
				  
			
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseThree">Collapsible Group Item #3</a>
                                            </h4>
                                        </div>
                                        <div id="collapseThree" class="panel-collapse collapse">
                                            <div class="panel-body">
                   <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="smplsub">Sample Submission</label>
                    <select class="form-control" name="smplsub" id="smplsub" >
                      <?php
                      if (isset($_GET['id'])) {
                        echo '<option value="'. $row->smplsub . '">' . $row->smplsub .'</option>';
                      }
                    ?>
					  
                      <option value="">--- Select ---</option>
                      <option value="Yes">Yes</option>
                      <option value="No">No</option>
                    </select>
                  </div>
                </div>
				</div>
               <!-- end -->
               <div  id="smp" class="col-lg-12" style="border: 3px double #1f5d4b; border-radius: 10px; margin: 10px;">
              <legend><h6><strong>Sample Submission</strong></h6></legend>
              <div  class="addSpSbm">
              
				<div class="col-lg-12">
                <?php if (!isset($_GET['id'])) { ?>
				<div class="col-lg-2">
                    <div class="form-group">
                      <label for="smlsubdtl">Sample Name</label>
                      <input type="text" class="form-control" name="smlsubdtl[]" id="smlsubdtl" placeholder="Mention The Sample Name" autocomplete="off">
                    </div>
                  </div>
                  
				  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smptchdtl">Technical Details</label>
                      <input type="text" class="form-control" name="smptchdtl[]" id="smptchdtl" placeholder="Mention The  Technical Details" autocomplete="off">
                    </div>
                  </div>
                 <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smplmnf">Manufacturer</label>
                      <input type="text" class="form-control" name="smplmnf[]" id="smplmnf" placeholder="Mention The  Manufacturer Name" autocomplete="off">
                    </div>
                  </div>
				   <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smpadrs">Address</label>
                      <input type="text" class="form-control" name="smpadrs[]" id="smpadrs" placeholder="Mention The Address" autocomplete="off">
                    </div>
                  </div>
                  
                <?php } ?>
                  <div class="col-lg-1">
                    <div class="form-group">
                      <label>Add</label>
                      <div id="AddSaM">
                        <a href="javascript:void(0)" class="btn btn-primary AddSaM" id="add">+</a>
                      </div>
                    </div>
                  </div>
				  </div>
                
                <!-- Division for EDIT -->       
              <?php 
                    if (isset($_GET['sid']) && isset($_GET['id'])) {
                      $smpsubqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_sampsub` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                      
                      $count_smpsub = mysqli_num_rows($smpsubqry);
                      
                      if($count_smpsub > 0) {
                        $x = 1;
                        while($gtsmp=mysqli_fetch_object($smpsubqry)) {
                    ?>

					
                <div id="append10" class="row">
				<div class="col-lg-12">
                  <div class="col-lg-3">
                    <div class="form-group">
					<label for="smlsubdtl">Sample Name</label>
                     <input type="text" class="form-control" name="smlsubdtl[]" id="smlsubdtl" placeholder="Mention The Sample Name"  value="<?php echo $gtsmp->smlsubdtl;?>"  autocomplete="off">
                    </div>
                  </div>
				  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smptchdtl">Technical Details</label>
                      <input type="text" class="form-control" name="smptchdtl[]" id="smptchdtl" placeholder="Mention The  Technical Details" value="<?php echo $gtsmp->smptchdtl;?>" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smplmnf">Manufacturer</label>
                     <input type="text" class="form-control" name="smplmnf[]" id="smplmnf" placeholder="Mention The  Manufacturer Name"   value="<?php echo $gtsmp->smplmnf;?>" autocomplete="off" >
                    </div>
                  </div>
				  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smpadrs">Address</label>
                      <input type="text" class="form-control" name="smpadrs[]" id="smpadrs" placeholder="Mention The Address" value="<?php echo $gtsmp->smpadrs;?>" autocomplete="off">
                    </div>
                  </div>
                  
                  <?php //if ($n > 1) { ?>
                  <button class="btn btn-danger remove_smp" style="margin-top:22px;">X</button>
                  <?php //} ?>
				  </div>
                </div>
                <!-- // -->
              <?php $x++; } } } ?>
              </div>
			  <!--End Of sample submission  -->
			  
			  
			  <!--Sample submission Corrigendum  -->
			  <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 10px;">
              <div class="addCSpSbm">
				<legend><h6>Sample submission Corrigendum  </h6></legend>
                <div class="col-lg-12" style="margin-top: 10px;">
                <?php if (!isset($_GET['id'])) { ?>
                  <div class="col-lg-2">
                    <div class="form-group">
                      <label for="csmlsubdtl">Sample Name</label>
                      <input type="text" class="form-control" name="csmlsubdtl[]" id="csmlsubdtl" placeholder="Mention The Sample Name" autocomplete="off">
                    </div>
                  </div>
                  
				  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smpctchdtl">Technical Details</label>
                      <input type="text" class="form-control" name="smpctchdtl[]" id="smpctchdtl" placeholder="Mention The  Technical Details" autocomplete="off">
                    </div>
                  </div>
                 <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smpclmnf">Manufacturer</label>
                      <input type="text" class="form-control" name="smpclmnf[]" id="smpclmnf" placeholder="Mention The  Manufacturer Name" autocomplete="off">
                    </div>
                  </div>
				   <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smpcadrs">Address</label>
                      <input type="text" class="form-control" name="smpcadrs[]" id="smpcadrs" placeholder="Mention The Address" autocomplete="off">
                    </div>
                  </div>
				  
                <?php } ?>
                  <div class="col-lg-1 col-md-2 col-sm-2 col-xs-2">
                    <div class="form-group">
                      <label>Add</label>
                      <div id="AddCSaM">
                        <a href="javascript:void(0)" class="btn btn-primary AddCSaM" id="add">+</a>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Division for EDIT -->       
               <?php 
                    if (isset($_GET['sid']) && isset($_GET['id'])) {
                      $smpcqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_smpcrgndm` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                      
                      $count_find = mysqli_num_rows($smpcqry);
                      
                      if($count_find > 0) {
                        $x = 1;
                        while($gtsmpc=mysqli_fetch_object($smpcqry)) {
                    ?>
                <div id="append15" class="row" style="margin: auto; border-bottom: 2px dotted blue;">
				<div class="col-lg-12" style="margin-top: 20px;">
                <div class="col-lg-2">
                    <div class="form-group">
                      <label for="csmlsubdtl">Sample Name</label>
                      <input type="text" class="form-control" name="csmlsubdtl[]" id="csmlsubdtl" placeholder="Mention The Sample Name" value="<?php echo $gtsmpc->smpadrs;?>" autocomplete="off">
                    </div>
                  </div>
                  
				  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smpctchdtl">Technical Details</label>
                      <input type="text" class="form-control" name="smpctchdtl[]" id="smpctchdtl" placeholder="Mention The  Technical Details" value="<?php echo $gtsmpc->smpctchdtl;?>" autocomplete="off">
                    </div>
                  </div>
                 <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smpclmnf">Manufacturer</label>
                      <input type="text" class="form-control" name="smpclmnf[]" id="smpclmnf" placeholder="Mention The  Manufacturer Name" value="<?php echo $gtsmpc->smpclmnf;?>" autocomplete="off">
                    </div>
                  </div>
				   <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smpcadrs">Address</label>
                      <input type="text" class="form-control" name="smpcadrs[]" id="smpcadrs" placeholder="Mention The Address" value="<?php echo $gtsmpc->smpcadrs;?>" autocomplete="off">
                    </div>
                  </div>
                    <?php //if ($n > 1) { ?>
                    <button class="btn btn-danger remove_csmp" style="margin-top:22px;">X</button>
                    <?php //} ?>
                      </div>
				
                      <!-- // -->
					   </div>
                   <?php $x++; } } } ?>
			     
                  </div>
			      </div>
			  <!--End Of Sample submission Corrigendum  -->
			  
            </div>
			<!-- End Of Sample submission-->
                                            </div>
                                        </div>
                                    </div>
									                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseFour">Collapsible Group Item #3</a>
                                            </h4>
                                        </div>
                                        <div id="collapseFour" class="panel-collapse collapse">
                                            <div class="panel-body">
                    <!--Important Point Of Tender -->
		     
			  <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 10px;">
              <div class="impTD">
				<legend><h6>Important Point Of Tender Corrigendum  </h6></legend>
                <div class="col-lg-12" style="margin-top: 10px; ">
                <?php if (!isset($_GET['id'])) { ?>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <input type="text" class="form-control" name="impdata[]" id="impdata" placeholder="Mention The Important points" value="" autocomplete="off" >
                    </div>
			   </div>
				 
				  
                <?php } ?>
                  <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                    <div class="form-group">
                      <label>Add</label>
                      <div id="AddImP">
                        <a href="javascript:void(0)" class="btn btn-primary AddImP" id="add">+</a>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Division for EDIT -->       
               <?php 
                    if (isset($_GET['sid']) && isset($_GET['id'])) {
                      $impqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_impoint` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                      
                      $count_imp = mysqli_num_rows($impqry);
                      
                      if($count_imp > 0) {
                        $x = 1;
                        while($gtimp=mysqli_fetch_object($impqry)) {
                    ?>
                <div id="append13" class="row" style="margin: auto; border-bottom: 2px dotted blue;">
				<div class="col-lg-12" style="margin-top: 20px;">
                   <div class="col-lg-4">
                    <div class="form-group">
                      <input type="text" class="form-control" name="impdata[]" id="impdata" placeholder="Mention The Important points " value="<?php echo $gtimp->impdata ?>" autocomplete="off" >
                    </div>
			   </div>  
                    <?php //if ($n > 1) { ?>
                    <button class="btn btn-danger remove_imp" style="margin-top:22px;">X</button>
                    <?php //} ?>
                    </div>
				
                      <!-- // -->
					  </div>
                   <?php $x++; } } } ?>
			      
                  </div>
			      </div>
			 
			<!--End of Important Point Of Tender -->
			  
			  
			  <!--Important Point Of Tender Corrigendum -->
			  <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 10px;">
              <div class="impCTD">
				<legend><h6>Important Point Of Tender Corrigendum  </h6></legend>
                <div class="col-lg-12" style="margin-top: 10px; ">
                <?php if (!isset($_GET['id'])) { ?>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <input type="text" class="form-control" name="cimpdata[]" id="cimpdata" placeholder="Mention The Important points" value="" autocomplete="off" >
                    </div>
			   </div>
				 
				  
                <?php } ?>
                  <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                    <div class="form-group">
                      <label>Add</label>
                      <div id="AddCImP">
                        <a href="javascript:void(0)" class="btn btn-primary AddCImP" id="add">+</a>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Division for EDIT -->       
               <?php 
                    if (isset($_GET['sid']) && isset($_GET['id'])) {
                      $impcqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_impcrgndm` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                      
                      $count_impc = mysqli_num_rows($impcqry);
                      
                      if($count_impc > 0) {
                        $x = 1;
                        while($gtimpc=mysqli_fetch_object($impcqry)) {
                    ?>
                <div id="append16" class="row" style="margin: auto; border-bottom: 2px dotted blue;">
				<div class="col-lg-12" style="margin-top: 20px;">
                   <div class="col-lg-4">
                    <div class="form-group">
                      <input type="text" class="form-control" name="cimpdata[]" id="cimpdata" placeholder="Mention The Important points " value="<?php echo $gtimpc->cimpdata ?>" autocomplete="off" >
                    </div>
			   </div>  
                    <?php //if ($n > 1) { ?>
                    <button class="btn btn-danger remove_cimp" style="margin-top:22px;">X</button>
                    <?php //} ?>
                    </div>
				
                      <!-- // -->
					   </div>
                   <?php $x++; } } } ?>
			     
                  </div>
			      </div>
			<!--End Of Important Point Of Tender Corrigendum -->
			
                                            </div>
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
			
			<!--Start Of PERSON Responsable -->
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
										 <input type='text' class="form-control" name="bidtgdate" id="bidtgdate" placeholder="dd-mm-yyyy" autocomplete="off" readonly>
																	
																	
										</div>
										 </td>
									  <td>
                                      <div class='input-group date' id='datetimepicker8'>
										<input type='text' class="form-control" name="bidcmdate" id="bidcmdate" placeholder="dd-mm-yyyy" autocomplete="off" readonly>               
										</div>
                                           </td>
											 <td>
                                               <div class="form-group">
                                                  <a href="javascript:void(0)">Download File</a> <!-- Bidding Engineer Download File -->
                                                   </div>
                                                 </td>
                                                </tr>
												<tr>
                                               <td><label for="costengg">Costing Engineer</label></td>
											    <td>
											    <div class="form-group">
                                              <input  class="form-control" name="costengg" id="costengg" value="<?php
                                            $csteng =  $fthsrch->costeng;
                                            $qr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$csteng'");
                                            $fthcst = mysqli_fetch_object($qr);
                                            echo $fthcst->fullname;
											// echo $fthcst->id;
                                               ?>" readonly>
                                       
									     
										
                                              </div>
													</td>
                                                    <td>
                                                       <div class='input-group date' id='datetimepicker9'>
														<input type='text' class="form-control" name="csgtgdate" id="csgtgdate" placeholder="dd-mm-yyyy" autocomplete="off" readonly>
														
														</div> 
                                                    </td>
													<td>
                                                         <div class='input-group date' id='datetimepicker10'>
														<input type='text' class="form-control" name="csgcmdate" id="csgcmdate" placeholder="dd-mm-yyyy" autocomplete="off" readonly >
														
														</div>
                                                    </td>
													<td>
                                                   <div class="form-group">
                                         
                                                             
                                                    <a href="javascript:void(0)">Download File</a>
                                                             <?php //} ?>
                                                         </div>
                                                    </td>
                                                </tr>
												<tr>
                                                    <td><label for="testengg">Testing Engineer</label></td>
													
													
													<td>
													<div class="form-group">
                                    <input  class="form-control" name="testengg" id="testengg" value="<?php
                                            $tsteng =  $fthsrch->testeng;
                                            $qr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$tsteng'");
                                            $fthtst = mysqli_fetch_object($qr);
                                            echo  $fthtst->fullname;
                                        ?>" readonly>
                                       
                                              </div>
													</td>
                                                    <td>
                                                        <div class='input-group date' id='datetimepicker11'>
														<input type='text' class="form-control" name="tstgdate" id="tstgdate" placeholder="dd-mm-yyyy" autocomplete="off" readonly>
														
														</div>
                                                    </td>
													<td>
                                                         <div class='input-group date' id='datetimepicker12'>
														<input type='text' class="form-control" name="tstcmdate" id="tstcmdate" placeholder="dd-mm-yyyy" autocomplete="off" readonly>
														
														</div>
                                                    </td>
													<td>
                                                        <div class="form-group">
                                         
                                                             <?php //if(!isset($_GET['id'])) { ?>
                                                  <a href="javascript:void(0)">Download File</a>
                                                             <?php //} ?>
                                                         </div>
                                                    </td>
                                                </tr>
												
                                            </tbody>
											
			                     </table>
			               </div>
			       </div>
			  <!--End Of Person Responsable -->
			   
		
				
         <!-- end -->
       </fieldset>			
			
		<?php if (isset($_GET['id']) && $row->approval_stage == 0) { ?>
			
          <div class="col-lg-12">
            <input type="submit" name="upreapply" id="upreapply" value="Update & Re-Apply" class="btn btn-success mr-2" style="float:right;">
          </div>
		  <?php } else { ?>
            <div class="col-lg-12" style="margin-top: 10px;">
               <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upusrsbmt"; } else { echo "usrsbmt" ;} ?>" id="usrsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
            </div> 
			<?php } ?>		  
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
