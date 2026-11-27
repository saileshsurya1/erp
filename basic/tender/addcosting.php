<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
  $history="-1"; // Variable set for History back to just 1 recent page.

  if(isset($_POST['usrsbmt']) || isset($_POST['usrdrft'])) // Add query
  {
  	//print_r($_POST); exit();
   $tndrnum =  mysqli_real_escape_string($con, $_POST['tndrnum']);

    $getids = mysqli_query($con, "SELECT * FROM `tend_techbid` WHERE `tndrnum`='$tndrnum'");
    $fthids = mysqli_fetch_object($getids);
    
    $srch_id = $fthids->srch_id;
    $techbid_id = $fthids->id;
    $unique_code = $fthids->unique_code;
    $cstengg =  $_SESSION['ERP_SESS_ID'];
	$getname = mysqli_query($con, "SELECT * FROM `tend_searching` WHERE `tndrnum`='$tndrnum' AND `status`='1'");
    $fthnm = mysqli_fetch_object($getname);
	$tend_name = $fthnm->tndrname;
	$cmplindt = date("Y-m-d", strtotime($_POST['cmplindt']));
	$ageing =  mysqli_real_escape_string($con, $_POST['ageing']);
	$chkbx =  $_POST['chkbx'];
	$checkv =  mysqli_real_escape_string($con, $_POST['checkv']);
    $checkvlp = mysqli_real_escape_string($con, $_POST['checkvlp']);
   
	$amt_sumw = mysqli_real_escape_string($con, $_POST['amt_sumw']);
	$gst_amt_sumw = mysqli_real_escape_string($con, $_POST['gst_amt_sumw']);
	$act_sumw = mysqli_real_escape_string($con, $_POST['act_sumw']);
	$totl_amt_sumw = mysqli_real_escape_string($con, $_POST['totl_amt_sumw']);
	$amt_sume = mysqli_real_escape_string($con, $_POST['amt_sume']);
    $total_amt_sume = mysqli_real_escape_string($con, $_POST['total_amt_sume']);
    $proft = mysqli_real_escape_string($con, $_POST['proft']);
    // for Drafted
	 if(isset($_POST['usrdrft'])){
      $status = 6; //for Drafted Status
    } else{
      $status = 1; // for other sattus
    }
    $created_on = date('Y-m-d H:i:s');
    // Main Table Insertion
    $insquery = "INSERT INTO `tend_costing` (`srch_id`, `techbid_id`, `unique_code`, `tndrnum`, `cstengg`, `cmplindt`, `ageing`, `checkedvalue`, `checkv`, `checkvlp`, `amt_sumw`, `gst_amt_sumw`, `act_sumw`, `totl_amt_sumw`, `amt_sume`, `total_amt_sume`, `proft`, `approval_stage`,`final_approval`, `created_on`, `status`) VALUES ('$srch_id', '$techbid_id', '$unique_code', '$tndrnum', '$cstengg', '$cmplindt', '$ageing', '$chkbx', '$checkv', '$checkvlp', '$amt_sumw', '$gst_amt_sumw', '$act_sumw', '$totl_amt_sumw','$amt_sume','$total_amt_sume','$proft','$status','0', '$created_on', '1')";
    
    $sql = mysqli_query($con, $insquery);
	$last_id = mysqli_insert_id($con);

    if ($sql) {
	//Major Conderation Of Bid Documents
      if($_POST['mjrcon'][0] != "") {
		  $cnt = count($_POST['mjrcon']);
		
		  for($i=0; $i < $cnt; $i++) {
			  
			$mjrcon = mysqli_real_escape_string($con, $_POST['mjrcon'] [$i]);
			$mjrconpg = mysqli_real_escape_string($con, $_POST['mjrconpg'] [$i]);
			
           if ($_FILES['upldmjrcon']['name'][$i] != "") {
             $flnm = pathinfo($_FILES['upldmjrcon']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['upldmjrcon']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["upldmjrcon"]["tmp_name"][$i], 'uploads/costing/majorconsideration/'.$docs);
            }

            else {
              $docs = "";
            }

			$insrtqm = "INSERT INTO `tend_costing_mngconbid` (`unq_code`, `mjrcon`, `mjrconpg`, `upldmjrcon`, `status`) VALUES ('$unique_code', '$mjrcon', '$mjrconpg', '$docs', '1')";
			
			 $mjsql = mysqli_query($con, $insrtqm);
		  }
		}
	//End Major Conderation Of Bid Documents	
		
	//Allotement Of Contact	
		if($_POST['altcon'][0] != "") {
			$cntalt = count($_POST['altcon']);
			
			for($i=0; $i < $cntalt; $i++) {
				
				$altcon = mysqli_real_escape_string($con, $_POST['altcon'] [$i]);
				
				$insrtalt = "INSERT INTO `tend_costing_altedcontact` (`unq_code`, `altcon`, `status`) VALUES ('$unique_code', '$altcon', '1')";
			
				$alsql = mysqli_query($con, $insrtalt);
			}
			
			
		}
		
	// End Allotement Of Contact

 //Vendors Contacted	
		if($_POST['vendcont'][0] !=""){
			
			$cntven = count($_POST['vendcont']);
			for($i=0; $i < $cntven; $i++) {
			
            $vendcont = mysqli_real_escape_string($con, $_POST['vendcont'] [$i]);
            $vendcgry = mysqli_real_escape_string($con, $_POST['vendcgry'] [$i]);
         
			 if ($_FILES['uplodevnd']['name'][$i] != "") {
             $flnm = pathinfo($_FILES['uplodevnd']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['uplodevnd']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["uplodevnd"]["tmp_name"][$i], 'uploads/costing/vender/'.$docs);
            }
			else {
              $docs = "";
            }
			
			
	   $insrtvnd = "INSERT INTO `tend_costing_vendors` (`unq_code`, `vendcont`, `vendcgry`, `uplodevnd`, `status`) VALUES('$unique_code', '$vendcont', '$vendcgry', '$docs', '1')";
      	   
			$vensql= mysqli_query($con, $insrtvnd);
		  
			}
			
		}
// End Vendors Contacted		
		//Payment Terms
		if($_POST['paymnt'][0] !=""){
			$cntpym = count($_POST['paymnt']);
			for($i=0; $i< $cntpym; $i++)
			{
				$paymnt = mysqli_real_escape_string($con, $_POST['paymnt'] [$i]);
				
				$insertpym = "INSERT INTO `tend_costing_payterm` (`unq_code`, `paymnt`, `status`) VALUES ('$unique_code', '$paymnt', '1')";
				
				$paysql = mysqli_query($con, $insertpym);
			}
		}
		// End Of Payment Terms
		// Price Bid Items
		//print_r($_POST); exit();
		
	   $cntpbi = count($_POST['apnd']);// price bid item hidden input fields name	
		for ($i=0; $i < $cntpbi; $i++) { 
			$apnd = mysqli_real_escape_string($con, $_POST['apnd'] [$i]);
			$cnt_priceap = $i+1;
       $tol_apndam = 'amt_sum_tol'.$cnt_priceap;
       $tol_apndgst = 'gst_sum_tol'.$cnt_priceap;
       $tol_apndtol = 'tl_sum_tol'.$cnt_priceap;
       $tol_apndlpt = 'lpp_sum_tol'.$cnt_priceap;
       $cnttol = count($_POST[$tol_apndam]);
        for($j=0; $j < $cnttol; $j++ ){
    
    $amt_sum_tol = mysqli_real_escape_string($con, $_POST[$tol_apndam] [$j]);
    $gst_sum_tol = mysqli_real_escape_string($con, $_POST[$tol_apndgst] [$j]);
    $tl_sum_tol = mysqli_real_escape_string($con, $_POST[$tol_apndtol] [$j]);
    $lpp_sum_tol = mysqli_real_escape_string($con, $_POST[$tol_apndlpt] [$j]);
    $insap = mysqli_query($con, "INSERT INTO `tend_costing_pbitotal` (`unq_code`,`apnd`,`amt_sum_tol`,`gst_sum_tol`,`tl_sum_tol`,`lpp_sum_tol`,`status`) VALUES ('$unique_code','$apnd','$amt_sum_tol','$gst_sum_tol','$tl_sum_tol','$lpp_sum_tol','1')");
    }

	$no_apnd = 'ptclar'.$cnt_priceap;
    $nop2 = 'specificp'.$cnt_priceap;
    $no_apnd3 = 'qnty'.$cnt_priceap;
    $no_apnd4 = 'uom'.$cnt_priceap;
    $no_apnd5 = 'rate'.$cnt_priceap;
    $no_apnd6 = 'amount'.$cnt_priceap;
    $no_apnd7 = 'gst'.$cnt_priceap;
    $no_apnd8 = 'gst_amt'.$cnt_priceap;
    $no_apnd15 = 't_amt'.$cnt_priceap;
    $no_apnd9 = 'make'.$cnt_priceap;
    $no_apnd10 = 'lpp'.$cnt_priceap;
    $no_apnd11 = 'totala'.$cnt_priceap;
    $no_apnd12 = 'date'.$cnt_priceap;
    $no_apnd13 = 'party'.$cnt_priceap;
    $no_apnd14 = 'project'.$cnt_priceap;
	$cntpbiap = count($_POST[$no_apnd]);
//echo $cntpbiap;
        for($k=0; $k < $cntpbiap; $k++) { 
                $ptclar =$_POST[$no_apnd] [$k];
                //echo $ptclar;
				$specificp = mysqli_real_escape_string($con, $_POST[$nop2] [$k]);
				$qnty = mysqli_real_escape_string($con, $_POST[$no_apnd3] [$k]);
				$uom = mysqli_real_escape_string($con, $_POST[$no_apnd4] [$k]);
				$rate = mysqli_real_escape_string($con, $_POST[$no_apnd5] [$k]);
				$amount = mysqli_real_escape_string($con, $_POST[$no_apnd6] [$k]);
				$gst = mysqli_real_escape_string($con, $_POST[$no_apnd7] [$k]);
				$gst_amt = mysqli_real_escape_string($con, $_POST[$no_apnd8] [$k]);
				$t_amt = mysqli_real_escape_string($con, $_POST[$no_apnd15] [$k]);
				$make = mysqli_real_escape_string($con, $_POST[$no_apnd9] [$k]);
				$lpp = mysqli_real_escape_string($con, $_POST[$no_apnd10] [$k]);
				$totala = mysqli_real_escape_string($con, $_POST[$no_apnd11] [$k]);
				$date = mysqli_real_escape_string($con, $_POST[$no_apnd12] [$k]);
				$party = mysqli_real_escape_string($con, $_POST[$no_apnd13] [$k]);
				$project = $_POST[$no_apnd14] [$k];
				//echo $project;
				
          $qry = mysqli_query($con, "INSERT INTO `tend_costing_pricebidi`(`unq_code`,`apnd_id`,`ptclar`,`specificp`,`qnty`,`uom`,`rate`,`amount`,`gst`,`gst_amt`,`t_amt`,`make`,`lpp`,`totala`,`date`,`party`,`project`,`status`) VALUES ('$unique_code','$apnd','$ptclar','$specificp','$qnty','$uom','$rate','$amount','$gst','$gst_amt','$t_amt','$make','$lpp','$totala','$date','$party','$project','1')");
        
		 
        }
      }
	  //for checkbox insert 
		
		$instchk = mysqli_query($con, "INSERT INTO `tend_costing_pbichkbx` (`tend_name`,`tend_num`,`unq_code`,`chkbx`,`status`) VALUES ('$tend_name','$tndrnum','$unique_code','$chkbx','1')");
		
		//End Of Price Bid Items
		//work
		  if($_POST['ptclar_w'][0] != ""){
			$cntwork = count($_POST['ptclar_w']);
			for($k=0; $k< $cntwork; $k++)
			{
				$ptclar_w = mysqli_real_escape_string($con, $_POST['ptclar_w'] [$k]);
				$qntyw = mysqli_real_escape_string($con, $_POST['qntyw'] [$k]);
				$uomw = mysqli_real_escape_string($con, $_POST['uomw'] [$k]);
				$ratew = mysqli_real_escape_string($con, $_POST['ratew'] [$k]);
				$amountw = mysqli_real_escape_string($con, $_POST['amountw'] [$k]);
				$gstw = mysqli_real_escape_string($con, $_POST['gstw'] [$k]);
				$gst_amtw = mysqli_real_escape_string($con, $_POST['gst_amtw'] [$k]);
				$totalw = mysqli_real_escape_string($con, $_POST['totalw'] [$k]);
				$act = mysqli_real_escape_string($con, $_POST['act'] [$k]);
				$t_amtw = mysqli_real_escape_string($con, $_POST['t_amtw'] [$k]);
				
				$insertwork = "INSERT INTO `tend_costing_work` (`unq_code`,`ptclar_w`,`qntyw`,`uomw`,`ratew`,`amountw`,`gstw`,`gst_amtw`,`totalw`,`act`,`t_amtw`,`status`) VALUES ('$unique_code','$ptclar_w','$qntyw','$uomw','$ratew','$amountw','$gstw','$gst_amtw','$totalw','$act','$t_amtw','1')";
				$worksql = mysqli_query($con, $insertwork);
				
			}
		}
		
		//End of Work
		//Expense
			if($_POST['ptclar_e'][0] != "") {
			$cntexpc = count($_POST['ptclar_e']);
			for($k=0; $k< $cntexpc; $k++)
			{
				$ptclar_e = mysqli_real_escape_string($con, $_POST['ptclar_e'] [$k]);
				$amounte = mysqli_real_escape_string($con, $_POST['amounte'] [$k]);
				$acte = mysqli_real_escape_string($con, $_POST['acte'] [$k]);
				$t_amte = mysqli_real_escape_string($con, $_POST['t_amte'] [$k]);
				
				$insrtexpnc = "INSERT INTO `tend_costing_expence` (`unq_code`,`ptclar_e`,`amounte`,`acte`,`t_amte`,`status`) VALUES ('$unique_code','$ptclar_e','$amounte','$acte','$t_amte','1')";
				$expnsql = mysqli_query($con, $insrtexpnc);
				
			}
		}
      //End Of Expense
		//uplode tend_costing_lastuplode
		if($_POST['cstinp'][0] != "") {
			$cntlst = count($_POST['cstinp']);
			for($k=0; $k< $cntlst; $k++)
			{
				$cstinp = mysqli_real_escape_string($con, $_POST['cstinp'] [$k]);
		 if ($_FILES['uplodext']['name'][$k] != "") {
           $flnm = pathinfo($_FILES['uplodext']['name'][$k], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['uplodext']['name'][$k], PATHINFO_EXTENSION); // Returns extention without Filename
          $docslst = $flnm.'-'.date("dmY").$k.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["uplodext"]["tmp_name"][$k], 'uploads/costing/costuplode/'.$docslst);
            }
			else {
              $docslst = "";
            }
				
			$insrtlst = mysqli_query($con, "INSERT INTO `tend_costing_lastuplode` (`unq_code`,`cstinp`,`uplodext`,`status`) VALUES ('$unique_code','$cstinp','$docslst','1')");
				
			}
		}
		//End of uplode fields

	  
	  $apprvqr = mysqli_query($con,"SELECT * FROM `tend_approval_matrix` WHERE `aprv_form`='Costing' AND `status`='1'");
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

        $ins = mysqli_query($con, "INSERT INTO `tend_final_approval` (`tndrnum`, `fmtype`, `fmid`, `aprvlstg`, `empid`, `rjct_rsn`, `status`) VALUES ('$tndrnum','Costing', '$last_id', '$aprvlstg', '$empid', '', '0')");
      }

      // End of Approval Insertion

      $msg = "<p style='color:#1578a5;'><strong>Tender Costing data has been added successfully</strong></p>";
    }
      
    else {
      $msg = "<p style='color:#c40e0e;'><strong>Costing data can't be added or Similar data already exist</strong></p>";
    }
  }
?>

<?php

  if (isset($_POST['upusrsbmt']) || isset($_POST['upreapply']) || isset($_POST['upusrdrft'])) // Update Query
  {
  	//print_r($_POST);exit();

  	$tndrnum =  mysqli_real_escape_string($con, $_POST['tndrnum']);

    $getids = mysqli_query($con, "SELECT * FROM `tend_techbid` WHERE `tndrnum`='$tndrnum'");
    $fthids = mysqli_fetch_object($getids);
    $unique_code = $fthids->unique_code;
    
  
	$getname = mysqli_query($con, "SELECT * FROM `tend_searching` WHERE `tndrnum`='$tndrnum' AND `status`='1'");
    $fthnm = mysqli_fetch_object($getname);
	$tend_name = $fthnm->tndrname;

    $id=$_GET['id'];
    $cmplindt = date("Y-m-d", strtotime($_POST['cmplindt']));
	$ageing =  mysqli_real_escape_string($con, $_POST['ageing']);  
	$chkbx =  $_POST['chkbx'];
    $checkv =  mysqli_real_escape_string($con, $_POST['checkv']);
    $checkvlp = mysqli_real_escape_string($con, $_POST['checkvlp']);

    $amt_sumw = mysqli_real_escape_string($con, $_POST['amt_sumw']);
	$gst_amt_sumw = mysqli_real_escape_string($con, $_POST['gst_amt_sumw']);
	$act_sumw = mysqli_real_escape_string($con, $_POST['act_sumw']);
	$totl_amt_sumw = mysqli_real_escape_string($con, $_POST['totl_amt_sumw']);
	$amt_sume = mysqli_real_escape_string($con, $_POST['amt_sume']);
    $total_amt_sume = mysqli_real_escape_string($con, $_POST['total_amt_sume']);
    $proft = mysqli_real_escape_string($con, $_POST['proft']);

    // for Drafted
	 if(isset($_POST['upusrdrft'])){
      $status = 6; //for Drafted Status
    } else{
    	$status = 1; //for other Status
    }
	 
    $updqry = "UPDATE `tend_costing` SET `cmplindt`='$cmplindt',`ageing`='$ageing',`checkedvalue`='$chkbx',`checkv`='$checkv',`checkvlp`='$checkvlp',`amt_sumw`='$amt_sumw',`gst_amt_sumw`='$gst_amt_sumw',`act_sumw`='$act_sumw',`totl_amt_sumw`='$totl_amt_sumw',`amt_sume`='$amt_sume',`total_amt_sume`='$total_amt_sume',`proft`='$proft', `approval_stage`='$status' WHERE `id`=".$id;
    
   

    $updsql = mysqli_query($con, $updqry);

    if ($updsql) {
// Major Conderation Of Bid Documents

//First Delete all the records from the database before any action
        $dltmjcob = mysqli_query($con , "DELETE FROM `tend_costing_mngconbid` WHERE `unq_code`='$unique_code'"); 

        
   
  if ($_POST['mjrcon'][0] !="")  {

       $cntmjcob = count($_POST['mjrcon']);
      
        for($i = 0; $i < $cntmjcob; $i++) {
		    $mjrcon = mysqli_real_escape_string($con, $_POST['mjrcon'] [$i]);
			$mjrconpg = mysqli_real_escape_string($con, $_POST['mjrconpg'] [$i]);
		  
          //$uncodemj = $_POST['unique_code'];
          if(isset($_POST['upldmjrcon_u'][$i])!='' && $_FILES['upldmjrcon']['name'][$i]== FALSE) //For File update with existing value
          {
            $docs = $_POST['upldmjrcon_u'][$i]; // hidden value 
          }
          
          else {

            if($_FILES['upldmjrcon']['name'][$i]!='') { // for new file insert with previous data exist
              $flnm = pathinfo($_FILES['upldmjrcon']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['upldmjrcon']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["upldmjrcon"]["tmp_name"][$i], 'uploads/costing/majorconsideration/'.$docs);
			  
            }

            else {
              $docs = '';
            }
          }
    
		  $vndsins = mysqli_query($con, "INSERT INTO `tend_costing_mngconbid` (`unq_code`, `mjrcon`, `mjrconpg`, `upldmjrcon`, `status`) VALUES ('$unique_code', '$mjrcon', '$mjrconpg', '$docs', '1')");
		  //echo "INSERT INTO `tend_costing_mngconbid` (`unq_code`, `mjrcon`, `mjrconpg`, `upldmjrcon`, `status`) VALUES ('$unique_code', '$mjrcon', '$mjrconpg', '$docs', '1')";
		 
		 
        }
      }
// End Of Major Conderation Of Bid Documents.

//Allotement Of Contact

         $dltalt = mysqli_query($con , "DELETE FROM `tend_costing_altedcontact` WHERE `unq_code`='$unique_code'");
         if($_POST['altcon'][0]!=""){

			$cnt_alt = count($_POST['altcon']);
            //echo $cnt_alt;
			for($x = 0; $x < $cnt_alt;  $x++) {
                  
			  $unq_codealt = $unique_code;
			   
			  $altcon =  mysqli_real_escape_string($con, $_POST['altcon'][$x]);
			
			 $alinsqry = mysqli_query($con, "INSERT INTO `tend_costing_altedcontact` (`unq_code`, `altcon`, `status`) VALUES ('$unq_codealt', '$altcon', '1')");
			 //echo "INSERT INTO `tend_costing_altedcontact` (`unq_code`, `altcon`, `status`) VALUES ('$unq_codealt', '$altcon', '1')";
			
				   }
				   
		}

//End Allotement Of Contact

// Vendors Contacted
    //First Delete all the records from the database before any action
        $dltvnd = mysqli_query($con , "DELETE FROM `tend_costing_vendors` WHERE `unq_code`='$unique_code'"); 

        
     if ($_POST['vendcont'][0] !="")  {

       $cntvnd = count($_POST['vendcont']);
      
        for($i = 0; $i < $cntvnd; $i++) {
		    $vendcont = mysqli_real_escape_string($con, $_POST['vendcont'] [$i]);
			$vendcgry = mysqli_real_escape_string($con, $_POST['vendcgry'] [$i]);
		  
          $uncode = $unique_code;
          if(isset($_POST['uplodevnd_u'][$i])!='' && $_FILES['uplodevnd']['name'][$i]== FALSE) //For File update with existing value
          {
            $docs = $_POST['uplodevnd_u'][$i]; // hidden value 
          }
          
          else{

            if($_FILES['uplodevnd']['name'][$i]!='') { // for new file insert with previous data exist
              $flnm = pathinfo($_FILES['uplodevnd']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['uplodevnd']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["uplodevnd"]["tmp_name"][$i], 'uploads/costing/vender/'.$docs);
			  
            }

            else {
              $docs = '';
            }
          }
    
		  $vndsins = mysqli_query($con, "INSERT INTO `tend_costing_vendors` (`unq_code`, `vendcont`, `vendcgry`, `uplodevnd`, `status`) VALUES ('$uncode', '$vendcont', '$vendcgry', '$docs', '1')");
		 
		 
        }
      }

// End Vendors Contacted
// Start Of Payment
  $dtlpay = mysqli_query($con, "DELETE FROM `tend_costing_payterm` WHERE `unq_code` ='$unique_code'");
  
   if($_POST['paymnt'][0] != ""){
	   $cntpaymt = count($_POST['paymnt']);
	   
	   for($i=0; $i < $cntpaymt; $i++) {
		 $unq_codepaymt = $unique_code; 
         $paymnt = mysqli_real_escape_string($con, $_POST['paymnt'] [$i]);
     
 	$instpaymt = mysqli_query($con, "INSERT INTO `tend_costing_payterm` (`unq_code`,`paymnt`,`status`) VALUES ('$unq_codepaymt','$paymnt','1')");	 
	   }
   }


//End Of Payment

/// Start Of Price Bid  Items
	$dltwkqr = mysqli_query($con, "DELETE FROM `tend_costing_pricebidi` WHERE `unq_code`='$unique_code'");
	$dltwkqrtol = mysqli_query($con, "DELETE FROM `tend_costing_pbitotal` WHERE `unq_code`='$unique_code'");
	$dltchkqr = mysqli_query($con, "DELETE FROM `tend_costing_pbichkbx` wHERE `unq_code`='$unique_code'");

    $unique_code = $unique_code;

     $cntpbi = count($_POST['apnd']);// price bid item hidden input fields name	
		for ($i=0; $i < $cntpbi; $i++) { 
	$apnd = mysqli_real_escape_string($con, $_POST['apnd'] [$i]);
	  $cnt_priceap = $i+1;
       $tol_apndam = 'amt_sum_tol'.$cnt_priceap;
       $tol_apndgst = 'gst_sum_tol'.$cnt_priceap;
       $tol_apndtol = 'tl_sum_tol'.$cnt_priceap;
       $tol_apndlpt = 'lpp_sum_tol'.$cnt_priceap;
       $cnttol = count($_POST[$tol_apndam]);
        for($j=0; $j < $cnttol; $j++ ){
        //$apnd = mysqli_real_escape_string($con, $_POST['apnd'] [$j]);
    $amt_sum_tol = mysqli_real_escape_string($con, $_POST[$tol_apndam] [$j]);
    $gst_sum_tol = mysqli_real_escape_string($con, $_POST[$tol_apndgst] [$j]);
    $tl_sum_tol = mysqli_real_escape_string($con, $_POST[$tol_apndtol] [$j]);
    $lpp_sum_tol = mysqli_real_escape_string($con, $_POST[$tol_apndlpt] [$j]);
    $insap = mysqli_query($con, "INSERT INTO `tend_costing_pbitotal` (`unq_code`,`apnd`,`amt_sum_tol`,`gst_sum_tol`,`tl_sum_tol`,`lpp_sum_tol`,`status`) VALUES ('$unique_code','$apnd','$amt_sum_tol','$gst_sum_tol','$tl_sum_tol','$lpp_sum_tol','1')");
    
    }
	$no_apnd = 'ptclar'.$cnt_priceap;
    $nopup = 'specificp'.$cnt_priceap;
    $no_apnduq = 'qnty'.$cnt_priceap;
    $no_apnduo = 'uom'.$cnt_priceap;
    $no_apndur = 'rate'.$cnt_priceap;
    $no_apndua = 'amount'.$cnt_priceap;
    $no_apndug = 'gst'.$cnt_priceap;
    $no_apnduga = 'gst_amt'.$cnt_priceap;
    $no_apnduta = 't_amt'.$cnt_priceap;
    $no_apndum = 'make'.$cnt_priceap;
    $no_apndul = 'lpp'.$cnt_priceap;
    $no_apnduto = 'totala'.$cnt_priceap;
    $no_apndudt = 'date'.$cnt_priceap;
    $no_apndupt = 'party'.$cnt_priceap;
    $no_apnduprj = 'project'.$cnt_priceap;
	$cntpbiap = count($_POST[$no_apnd]);

        for ($k=0; $k < $cntpbiap; $k++) { 
                $ptclar = $_POST[$no_apnd] [$k];
				$specificp = mysqli_real_escape_string($con, $_POST[$nopup] [$k]);
				$qnty = mysqli_real_escape_string($con, $_POST[$no_apnduq] [$k]);
				$uom = mysqli_real_escape_string($con, $_POST[$no_apnduo] [$k]);
				$rate = mysqli_real_escape_string($con, $_POST[$no_apndur] [$k]);
				$amount = mysqli_real_escape_string($con, $_POST[$no_apndua] [$k]);
				$gst = mysqli_real_escape_string($con, $_POST[$no_apndug] [$k]);
				$gst_amt = mysqli_real_escape_string($con, $_POST[$no_apnduga] [$k]);
				$t_amt = mysqli_real_escape_string($con, $_POST[$no_apnduta] [$k]);
				$make = mysqli_real_escape_string($con, $_POST[$no_apndum] [$k]);
				$lpp = mysqli_real_escape_string($con, $_POST[$no_apndul] [$k]);
				$totala = mysqli_real_escape_string($con, $_POST[$no_apnduto] [$k]);
				$date = mysqli_real_escape_string($con, $_POST[$no_apndudt] [$k]);
				$party = mysqli_real_escape_string($con, $_POST[$no_apndupt] [$k]);
				$project = $_POST[$no_apnduprj] [$k];
				
          $qry = mysqli_query($con, "INSERT INTO `tend_costing_pricebidi`(`unq_code`,`apnd_id`,`ptclar`,`specificp`,`qnty`,`uom`,`rate`,`amount`,`gst`,`gst_amt`,`t_amt`,`make`,`lpp`,`totala`,`date`,`party`,`project`,`status`) VALUES ('$unique_code','$apnd','$ptclar','$specificp','$qnty','$uom','$rate','$amount','$gst','$gst_amt','$t_amt','$make','$lpp','$totala','$date','$party','$project','1')");
          
		 
        }
      }
     //}
       //for checkbox insert 
		
 $instchk = mysqli_query($con, "INSERT INTO `tend_costing_pbichkbx` (`tend_name`,`tend_num`,`unq_code`,`chkbx`,`status`) VALUES ('$tend_name','$tndrnum','$unique_code','$chkbx','1')" );
		
		//End Of Price Bid Items

// Start Of Work
  $dltwork = mysqli_query($con , "DELETE FROM `tend_costing_work` WHERE `unq_code`='$unique_code'"); 

        
     if ($_POST['ptclar_w'][0] !="")  {

       $cntwork = count($_POST['ptclar_w']);
      
        for($i = 0; $i < $cntwork; $i++) {
			$unq_codewrk = $unique_code;
		    $ptclar_w = mysqli_real_escape_string($con, $_POST['ptclar_w'] [$i]);
			$qntyw = mysqli_real_escape_string($con, $_POST['qntyw'] [$i]);
			$uomw = mysqli_real_escape_string($con, $_POST['uomw'] [$i]);
			$ratew = mysqli_real_escape_string($con, $_POST['ratew'] [$i]);
			$amountw = mysqli_real_escape_string($con, $_POST['amountw'] [$i]);
			$gstw = mysqli_real_escape_string($con, $_POST['gstw'] [$i]);
			$gst_amtw = mysqli_real_escape_string($con, $_POST['gst_amtw'] [$i]);
			$totalw = mysqli_real_escape_string($con, $_POST['totalw'] [$i]);
			$act = mysqli_real_escape_string($con, $_POST['act'] [$i]);
			$t_amtw = mysqli_real_escape_string($con, $_POST['t_amtw'] [$i]);
		  
          
    
		  $wrkins = mysqli_query($con, "INSERT INTO `tend_costing_work` (`unq_code`, `ptclar_w`, `qntyw`, `uomw`,`ratew`,`amountw`,`gstw`,`gst_amtw`,`totalw`,`act`,`t_amtw`,`status`) VALUES ('$unq_codewrk', '$ptclar_w', '$qntyw', '$uomw','$ratew','$amountw','$gstw','$gst_amtw','$totalw','$act','$t_amtw','1')");
		 
		 
        }
      }


//End Of Work

//Expense
 $dltexp = mysqli_query($con, "DELETE FROM `tend_costing_expence` WHERE `unq_code`= '$unique_code'");
 
  if($_POST['ptclar_e'][0] !="") {
	  $cntexp = count($_POST['ptclar_e']);
	  
	   for($i = 0; $i < $cntexp; $i++) {
		    $unq_codexp = $unique_code;
		   $ptclar_e = mysqli_real_escape_string($con, $_POST['ptclar_e'] [$i]);
		   $amounte = mysqli_real_escape_string($con, $_POST['amounte'] [$i]);
		   $acte = mysqli_real_escape_string($con, $_POST['acte'] [$i]);
		   $t_amte = mysqli_real_escape_string($con, $_POST['t_amte'] [$i]);
		   
		   $expins = mysqli_query($con, "INSERT INTO `tend_costing_expence` (`unq_code`,`ptclar_e`,`amounte`,`acte`,`t_amte`,`status`) VALUES ('$unq_codexp', '$ptclar_e', '$amounte', '$acte', '$t_amte', '1')");
		   
	   }
  }
//End Of Expense
//Uplode Field
   //First Delete all the records from the database before any action
        $dltvnd = mysqli_query($con , "DELETE FROM `tend_costing_lastuplode` WHERE `unq_code`='$unique_code'"); 

        
     if ($_POST['cstinp'][0] !="")  {

       $cntupf = count($_POST['cstinp']);
      
        for($i = 0; $i < $cntupf; $i++) {
		    $cstinp = mysqli_real_escape_string($con, $_POST['cstinp'] [$i]);
			
		  
          $uncode = $unique_code;
          if(isset($_POST['uplodext_u'][$i])!='' && $_FILES['uplodext']['name'][$i]== FALSE) //For File update with existing value
          {
            $docs = $_POST['uplodext_u'][$i]; // hidden value 
          }
          
          else{

            if($_FILES['uplodext']['name'][$i]!='') { // for new file insert with previous data exist
              $flnm = pathinfo($_FILES['uplodext']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['uplodext']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["uplodext"]["tmp_name"][$i], 'uploads/costing/costuplode/'.$docs);
			  
            }

            else {
              $docs = '';
            }
          }
    
		  $vndsins = mysqli_query($con, "INSERT INTO `tend_costing_lastuplode` (`unq_code`, `cstinp`, `uplodext`, `status`) VALUES ('$uncode', '$cstinp', '$docs', '1')");
		  //echo "INSERT INTO `tend_costing_lastuplode` (`unq_code`, `cstinp`, `uplodext`, `status`) VALUES ('$uncode', '$cstinp', '$docs', '1')";
		 
		 
        }
      }
  //End Uplode Field

      // Update of Materials Approval Upload

    
	  //for approval
	  if (isset($_POST['upreapply'])) {
        $updstg = mysqli_query($con, "UPDATE `tend_costing` SET `approval_stage`='1' WHERE `id`='$id'");
      }
    
    if(isset($_POST['upusrdrft']))
    {

       $msg = "Costing Details Drafted Successfully";
     }
   else{
      $msg = "Costing Details Updated Successfully";
    }
    }
    else {
      $msg = "Problem occurs during updation of Costing details";
    }
  }
?>

<?php
  if(isset($_GET['id'])) // Fetch query w.r.t `id`
  {
    $id = $_GET['id'];
    $fetch = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `tend_costing` x, `mstr_emp` y WHERE x.`cstengg`=y.`id` AND x.`status`='1' AND x.`id`=".$id);
    $row = mysqli_fetch_object($fetch);
  }
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Costing : Suryam Group"; } else { echo "Add Costing : Suryam Group" ;} ?></title>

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
		<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>

     <!-- Used For Auto Typing Search -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
<!-- // Used For Auto Typing Search-->
        <script>
        $(document).ready(function() { 
          startclock ();
        })
        </script>
<style type="text/css">
	.cursor{
		pointer-events: none;
		opacity : 0.4;
	}
</style>

    <script type="text/javascript">
    	 $(document).ready(function(){
    	        $("#usrsbmt").click(function(){
    	        		//alert ("hi");
                        var checkedbx = $(".check:checked").length > 0;
                        //alert(checkedbx);
                             if (!checkedbx){
                                   alert("Please check at least one checkbox");
                                      return false;
                                                
                                            }
                                           
                                    });

    	    });
    </script>
        <script type="text/javascript">
    	 $(document).ready(function(){
    	        $("#usrdrft").click(function(){
    	        		//alert ("hi");
                        var checkedbx = $(".check:checked").length > 0;
                        //alert(checkedbx);
                             if (!checkedbx){
                                   alert("Please check at least one checkbox");
                                      return false;
                                                
                                            }
                                           
                                    });
    	        
    	    });
    </script>

<!-- Append of Major Conderation Of Bid Documents -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addMjrCn"); //Fields wrapper
    var add_button      = $(".AddMj"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-3"><div class="form-group"><label for="mjrcon">Points</label><input type="text" class="form-control" name="mjrcon[]" id="mjrcon" placeholder="Enter" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="mjrconpg">Page No.</label><input type="text" class="form-control" name="mjrconpg[]" id="mjrconpg" placeholder="Enter Page No" autocomplete="off"></div></div><div class="col-lg-4"><div class="form-group"><label for="upldmjrcon">Attachment</label><input type="file" class="form-control" name="upldmjrcon[]" id="upldmjrcon"  autocomplete="off"></div></div><button class="btn btn-danger btn-xs remove_mjcn" style="margin-top: 22px;">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_mjcn", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append').remove(); x--;
    });
  });
</script>
<!-- End of Append of Major Conderation Of Bid Documents -->


<!-- Append of Allotement Of Contact -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addAltoCnt"); //Fields wrapper
    var add_button      = $(".AddAC"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append1"><div class="col-lg-4"><div class="form-group"><label for="altcon">Award Details</label><input type="text" class="form-control" name="altcon[]" id="altcon" placeholder="Allotement Of Contact" autocomplete="off"></div></div><button class="btn btn-danger btn-xs remove_altofcn" style="margin-top: 22px;">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_altofcn", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append1').remove(); x--;
    });
  });
</script>
<!-- End of Append of Allotement Of Contact -->

<!-- Append of Vendors Contacted -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addVendCon"); //Fields wrapper
    var add_button      = $(".AddVC"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append2"><div class="col-lg-3"><div class="form-group"><label for="vendcont">Category</label><input type="text" class="form-control" name="vendcont[]" id="vendcont" placeholder="Enter The Category" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="vendcgry">Vendors</label><input type="text" class="form-control" name="vendcgry[]" id="vendcgry" placeholder="Enter Vendors" autocomplete="off"></div></div><div class="col-lg-4"><div class="form-group"><label for="uplodevnd">Attachment</label><input type="file" class="form-control" name="uplodevnd[]" id="uplodevnd" autocomplete="off"></div></div><button class="btn btn-danger btn-xs remove_vndcn" style="margin-top: 20px;">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_vndcn", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append2').remove(); x--;
    });
  });
</script>
<!-- End of Append of Vendors Contacted -->

<!--Append Of Payment Terms -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addPayment"); //Fields wrapper
    var add_button      = $(".AddPT"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append3"><div class="col-lg-6"><div class="form-group"><label for="paymnt">Terms</label><input type="text" class="form-control" name="paymnt[]" id="paymnt" placeholder="Payment Terms"></div></div><button class="btn btn-danger btn-xs remove_payment" style="margin-top: 20px;">X</button></div>');
      }
    });

    $(wrapper).on("click",".remove_payment", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append3').remove(); x--;
    });
  });
</script>
<!--End Of Append Of Payment Terms -->

  <!--Append Of price bid Items --> 
  <script>
      $(document).ready(function() {
        var max_fields = 10;
		var x = 1;
       var a = 1;
        $("#addP").click(function(e){ 
		     if(a < max_fields){ 
			 a++;
			  //alert('hi');
                    $('#pricebidi > tbody:last-child').append(
             
			  
//#pricebidi is table id whose tr should be appended.
            '<tr id="pb_id">'// need to change closing tag to an opening <tr> tag.
             
            +'<td><select class="form-control ptclar" name="ptclar1[]" id="ptclar'+a+'" style="width:150px;" required> <option value="">--Select Materials--</option> <?php $pmatlqry = "SELECT * FROM prj_material WHERE status ='1' ORDER BY material_name ASC";$fetcpmatril = mysqli_query($con, $pmatlqry); while($getpmatrial = mysqli_fetch_object($fetcpmatril)) { echo '<option value ="'. $getpmatrial->id . '" >' . $getpmatrial->material_name .'</option>'; } ?></select></td>'
			+'<td> <input type="text" class="form-control" name="specificp1[]" id="specificp" placeholder="specific" autocomplete="off" style="width:75px;" ></td>'
            +'<td> <input type="text" class="form-control" name="qnty1[]" id="qnty" placeholder="Quantity" autocomplete="off" style="width:75px;" onkeyup="getPbi();" ></td>'
            +'<td> <input type="text" class="form-control" name="uom1[]" id="uom" placeholder="UOM" autocomplete="off"  style="width: 75px;" ></td>'
            +'<td><div class="input-group"><input type="text" name="rate1[]" id="rate" class="form-control" placeholder="Rate" autocomplete="off"  style="width: 75px;" onkeyup="getPbi();" ><span class="input-group-addon"><i class="fa fa-rupee"></i></span></div></td>'
            +'<td> <input type="text" class="form-control amunt1" name="amount1[]" id="amount" placeholder="Amount" autocomplete="off"  style="width: 75px;" readonly></td>'
            +'<td> <select name="gst1[]" id="gst" class="form-control" style="width: 90px;" onchange ="getPbi();" ><option value="">--Select--</option><option value="5">5</option><option value="12">12</option><option value="18">18</option> <option value="28">28</option> </select></td>'
            +'<td> <input type="text" class="form-control gst_amnt1" name="gst_amt1[]" id="gst_amt" placeholder="GST Amt" autocomplete="off"  style="width: 75px;"  onkeyup ="getPbi();" readonly></td>'
            +'<td><div class="input-group"> <input type="text" class="form-control totl_amt1" name="t_amt1[]" id="t_amt" autocomplete="off"  style="width: 75px;" readonly><span class="input-group-addon"><i class="fa fa-rupee"></i></span></div></td>'
            +'<td> <input type="text" class="form-control" name="make1[]" id="make" placeholder="Mark" autocomplete="off"  style="width: 75px;" ></td>'
			+'<td><input type="hidden" name="lppdbval1[]" class="lppdbval" id="lppdbval"><input type="text" class="form-control lpp" name="lpp1[]" id="lpp" placeholder="Lpp" autocomplete="off"  style="width: 75px;" onkeyup ="getPbi();" readonly></td>'
			+'<td><input type="text" class="form-control lpp_totl1" name="totala1[]" id="totala" placeholder="Total Amt" autocomplete="off"  style="width: 75px;" readonly></td>'
			+'<td> <input type="text" class="form-control" name="date1[]" id="date" placeholder="Date" autocomplete="off"  style="width: 95px;" readonly></td>'
			+'<td> <input type="text" class="form-control" name="party1[]" id="party" placeholder="Party" autocomplete="off"  style="width: 75px;" readonly></td>'
			+'<td><select class="form-control project" name="project1[]" id="project" style="width:150px;"> <option value="">--Select Project--</option> <?php $prjqry = "SELECT `id`,`pname` FROM `prj_project` WHERE `status` ='1' ORDER BY `pname` ASC";$fetcprj = mysqli_query($con, $prjqry); while($getprj = mysqli_fetch_object($fetcprj)) { echo '<option value ="'. $getprj->id . '" >' . $getprj->pname .'</option>'; } ?></select></td>'
            +'<td><button type="button" class="btn btn-danger btn-xs" id="rmv_firsta"><strong>X</strong></button></td>'
            +'</tr>');  
			
		 }


		 $('#ptclar'+a).selectize({
				sortField: 'text'
					});

        });
		
  
     $("#pricebidi").on("click", "#rmv_firsta", function() {
   $(this).closest("tr").remove(); a--;
   //alert(a);

        var amt_sum_tol1 = 0;
          var gst_sum_tol1 = 0;
          var tl_sum_tol1 = 0;
         var lpp_sum_tol1 = 0;
    

          $(".amunt1").each(function(){

        amt_sum_tol1 += +$(this).val();
        //onsole.log(amt_sum_tol1);

          });
		   $(".gst_amnt1").each(function(){

        gst_sum_tol1 += +$(this).val();
       // console.log(gst_sum_tol1);

          });
		  $(".totl_amt1").each(function(){

              tl_sum_tol1 += +$(this).val();
             //console.log(tl_sum_tol1);

          });

           $(".lpp_totl1").each(function(){

              lpp_sum_tol1 += +$(this).val();
             //console.log(lpp_sum_tol1);

          });
          
         

          $(".amt_sum_tol1").val(amt_sum_tol1.toFixed(2));
		  $(".gst_sum_tol1").val(gst_sum_tol1.toFixed(2));
		  $(".tl_sum_tol1").val(tl_sum_tol1.toFixed(2));
		   $(".lpp_sum_tol1").val(lpp_sum_tol1.toFixed(2));
});

      });
    </script>
 <?php if (!isset($_GET['id'])) { ?>	
    <script>
      $(document).ready(function() {
        var max_formfields = 100; 
        var wrapper = $("#addPriceBid"); 
        var add_button = $("#addPbi"); 
        
        var x = 1; 
        var a= 20;
        var c=200;
        //alert(a);
		
        $(add_button).click(function(e){ 
          if(x < max_formfields){ 
            x++; 
            //alert(x);

            $(wrapper).append('<div id="append4"><div class="panel panel-default"><div class="panel-body"><div id="newAdd"><div class="table-responsive"><input type="hidden" name="apnd[]" id="apnd" value="'+x+'"><input type="checkbox" id="chkbx" name="chkbx" class="check" value="'+x+'"><table id="pricebidi'+a+'" data-id="'+a+'" class="table table-striped table-bordered table-hover"><thead><tr><th>Particulars</th><th>Specific</th><th>Quantity</th><th>UOM</th><th>Rate</th><th>Amount</th><th>GST %</th><th>GST Amt</th><th>Total Amt</th><th>Make</th><th>LPP</th><th>Total Amount</th><th>Date</th><th>Party</th><th>Project</th><th style="text-align: center;"><i class="fa fa-gear" style="font-size:24px"></i></th></tr></thead><tbody><tr id="pb_id" data-id="'+x+'"><td><select class="form-control ptclar" name="ptclar'+x+'[]" id="ptclar'+a+'" style="width: 150px;" required><option value="">--Select Materials--</option><?php $pmatlqry = "SELECT * FROM prj_material WHERE status ='1' ORDER BY material_name ASC";$fetcpmatril = mysqli_query($con, $pmatlqry); while($getpmatrial = mysqli_fetch_object($fetcpmatril)) { echo '<option value ="'. $getpmatrial->id . '" >' . $getpmatrial->material_name .'</option>'; } ?></select></td><td><input type="text" class="form-control" name="specificp'+x+'[]" id="specificp" placeholder="Specific" autocomplete="off" style="width: 75px;" ></td><td><input type="text" class="form-control" name="qnty'+x+'[]" id="qnty" placeholder="Quantity" autocomplete="off" style="width: 75px;" onkeyup="getPbia('+x+');"></td><td><input type="text" class="form-control" name="uom'+x+'[]" id="uom" placeholder="UOM" autocomplete="off" style="width: 75px;" ></td><td><div class="input-group"><input type="text" name="rate'+x+'[]" id="rate" class="form-control" placeholder="Rate" autocomplete="off" style="width: 75px;"  onkeyup="getPbia('+x+');"><span class="input-group-addon"><i class="fa fa-rupee"></i></span></div></td><td><input type="text" class="form-control amunt'+x+'" name="amount'+x+'[]" id="amount" placeholder="Amount" autocomplete="off" style="width: 75px;" readonly></td><td> <select name="gst'+x+'[]" id="gst" class="form-control" style="width: 90px;" onchange="getPbia('+x+');"><option value="">--Select--</option><option value="5">5</option><option value="12">12</option><option value="18">18</option><option value="28">28</option> </select></td><td><input type="text" class="form-control gst_amnt'+x+'" name="gst_amt'+x+'[]" id="gst_amt" placeholder="GST Amt" autocomplete="off" style="width: 75px;" onkeyup="getPbia('+x+');" readonly></td><td><div class="input-group"><input type="text" class="form-control totl_amt'+x+'" name="t_amt'+x+'[]" id="t_amt" autocomplete="off" style="width: 75px;" readonly><span class="input-group-addon"><i class="fa fa-rupee"></i></span></div></td><td><input type="text" class="form-control" name="make'+x+'[]" id="make" placeholder="Make" autocomplete="off" style="width: 75px;" ></td><td><input type="hidden" name="lppdbval'+x+'[]" class="lppdbval'+x+'" id="lppdbval"><input type="text" class="form-control lpp'+x+'" name="lpp'+x+'[]" id="lpp" placeholder="Lpp" autocomplete="off" style="width: 75px;" onkeyup="getPbia('+x+');" readonly></td><td><input type="text" class="form-control lpp_totl'+x+'" name="totala'+x+'[]" id="totala" placeholder="Total Amt" autocomplete="off" style="width: 75px;" readonly></td><td><input type="text" class="form-control" name="date'+x+'[]" id="date" placeholder="Date" autocomplete="off" style="width: 95px;" readonly></td><td><input type="text" class="form-control" name="party'+x+'[]" id="party" placeholder="Party" autocomplete="off" style="width: 75px;" readonly></td><td><select class="form-control project" name="project'+x+'[]" id="project" style="width:150px;"> <option value="">--Select Project--</option> <?php $prjqry = "SELECT `id`,`pname` FROM `prj_project` WHERE `status` ='1' ORDER BY `pname` ASC";$fetcprj = mysqli_query($con, $prjqry); while($getprj = mysqli_fetch_object($fetcprj)) { echo '<option value ="'. $getprj->id . '" >' . $getprj->pname .'</option>'; } ?></select></td><td><div class="form-group"><div><button type="button" class="btn btn-primary btn-xs" id="addP'+a+'" data-id="'+x+'"><strong>+</strong></button></div></div></td></tr></tbody></table></div></div><div class="abcTable" style="margin-left: 5px; margin-right: 5px;"><table class="table table-striped table-bordered table-hover table-responsive"><thead><tr><th style="color: #af230cf2; width: 10%;">Total</th><th style="color: #af230cf2;"><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" class="form-control amt_sum_tol'+x+'" name="amt_sum_tol'+x+'[]" id="amt_sum_tol" placeholder="Sum Of Amount" value="" readonly></div></th><th style="color: #af230cf2;"><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" class="form-control gst_sum_tol'+x+'" name="gst_sum_tol'+x+'[]" id="gst_sum_tol" placeholder="Sum Of GST% Amount" value="" readonly></div></th><th style="color: #af230cf2;"><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" class="form-control tl_sum_tol'+x+'" name="tl_sum_tol'+x+'[]" id="tl_sum_tol" placeholder="Sum Of Total Amount" value="" readonly></div></th><th style="color: #af230cf2;"><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" class="form-control lpp_sum_tol'+x+'" name="lpp_sum_tol'+x+'[]" id="lpp_sum_tol" placeholder="Sum Of Lpp Total Amount" value="" readonly></div></th></tr></thead></table></div></div></div><button type="button" class="btn btn-danger" id="rmv_tbl"><strong>X</strong></button></div>');

  

//  $(document).on("keyup blur change ", "input[type='text'], select",  function() { //input type added due to multiple field key up......
// ///alert(hi);

// getPbia(x);
// gettotalamdi(x);
//       });
	 
	
	  

  //}
      

                var max_fields = 10;
                
            var dataId = $("#pricebidi"+a).attr("data-id");
            //alert(dataId);
			
               $("#addP"+dataId).click(function(e){ 
               	//alert('hi');
              
                var rid = $(this).attr("data-id");
                //alert(rid);
                    $('#pricebidi'+dataId+' > tbody:last-child').append(
                    
     // 2table id whose tr should be appended.
            '<tr id="pb_id" data-id="'+rid+'">'// need to change closing tag to an opening <tr> tag.
           
            +'<td> <select class="form-control ptclar ptrccl" name="ptclar'+rid+'[]" id="ptclar'+c+'" style="width: 150px;" required> <option value="">--Select Materials--</option> <?php $pmatlqry = "SELECT * FROM prj_material WHERE status ='1' ORDER BY material_name ASC";$fetcpmatril = mysqli_query($con, $pmatlqry); while($getpmatrial = mysqli_fetch_object($fetcpmatril)) { echo '<option value ="'. $getpmatrial->id . '" >' . $getpmatrial->material_name .'</option>'; } ?></select></td>'
			+'<td> <input type="text" class="form-control" name="specificp'+rid+'[]" id="specificp" placeholder="specific" autocomplete="off"  style="width: 75px;" ></td>'
            +'<td> <input type="text" class="form-control" name="qnty'+rid+'[]" id="qnty" placeholder="Quantity" autocomplete="off"  style="width: 75px;" onkeyup="getPbia('+rid+');" ></td>'
            +'<td> <input type="text" class="form-control" name="uom'+rid+'[]" id="uom" placeholder="UOM" autocomplete="off"  style="width: 75px;" ></td>'
            +'<td><div class="input-group"> <input type="text" name="rate'+rid+'[]" id="rate" class="form-control" placeholder="Rate" autocomplete="off"   style="width: 75px;" onkeyup="getPbia('+rid+');" ><span class="input-group-addon"><i class="fa fa-rupee"></i></span></div></td>'
            +'<td> <input type="text" class="form-control amunt'+rid+'" name="amount'+rid+'[]" id="amount" placeholder="Amount" autocomplete="off"  style="width: 75px;" readonly></td>'
            +'<td> <select name="gst'+rid+'[]" id="gst" class="form-control" style="width: 90px;" onchange="getPbia('+rid+');" ><option value="">--Select--</option><option value="5">5</option><option value="12">12</option><option value="18">18</option> <option value="28">28</option> </select></td>'
            +'<td> <input type="text" class="form-control gst_amnt'+rid+'" name="gst_amt'+rid+'[]" id="gst_amt" placeholder="GST Amt" autocomplete="off"  style="width: 75px;" onkeyup ="getPbia('+rid+');" readonly></td>'
            +'<td><div class="input-group"><input type="text" class="form-control totl_amt'+rid+'" name="t_amt'+rid+'[]" id="t_amt" autocomplete="off" style="width: 75px;" readonly><span class="input-group-addon"><i class="fa fa-rupee"></i></span></div></td>'
            +'<td> <input type="text" class="form-control" name="make'+rid+'[]" id="make" placeholder="Make" autocomplete="off" style="width: 75px;" ></td>'
			+'<td><input type="hidden" name="lppdbval'+rid+'[]" class="lppdbval'+rid+'" id="lppdbval"><input type="text" class="form-control lpp'+rid+'" name="lpp'+rid+'[]" id="lpp" placeholder="Lpp" autocomplete="off" style="width: 75px;" onkeyup ="getPbia('+rid+');" readonly></td>'
			+'<td><input type="text" class="form-control lpp_totl'+rid+'" name="totala'+rid+'[]" id="totala" placeholder="Total Amt" autocomplete="off" style="width: 75px;" readonly></td>'
			+'<td><input type="text" class="form-control" name="date'+rid+'[]" id="date" placeholder="Date" autocomplete="off" style="width: 95px;" readonly></td>'
			+'<td><input type="text" class="form-control" name="party'+rid+'[]" id="party" placeholder="Party" autocomplete="off" style="width: 75px;" readonly></td>'
			+'<td><select class="form-control project" name="project'+rid+'[]" id="project" style="width:150px;"> <option value="">--Select Project--</option> <?php $prjqry = "SELECT `id`,`pname` FROM `prj_project` WHERE `status` ='1' ORDER BY `pname` ASC";$fetcprj = mysqli_query($con, $prjqry); while($getprj = mysqli_fetch_object($fetcprj)) { echo '<option value ="'. $getprj->id . '" >' . $getprj->pname .'</option>'; } ?></select></td>'
            +'<td><button type="button" class="btn btn-danger btn-xs" id="rmv_bpi" data-id="'+rid+'"><strong>X</strong></button></td>'
            +'</tr>');

                    $('#ptclar'+c).selectize({
				sortField: 'text'
					});
					c++;

        });
  
                  $("#pricebidi"+dataId).on("click", "#rmv_bpi", function() {
                  	var rid = $(this).attr("data-id");
                $(this).closest("tr").remove();
       // for calculation removal part
gettotalamdi(rid);


});
                   $('#ptclar'+a).selectize({
				sortField: 'text'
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
			
		$id_pbi = $_GET['id'];
		 $gtstgqr = mysqli_query($con, "SELECT DISTINCT y.`apnd_id` FROM `tend_costing_pricebidi` y, `tend_costing` x WHERE x.`unique_code` = y.`unq_code` AND x.`id`='$id_pbi'");

     $cnt_rows = mysqli_num_rows($gtstgqr);
?>	

 <script>
      $(document).ready(function() {
        var max_formfields = 100; 
        var wrapper = $("#addPriceBid"); 
        var add_button = $("#addPbi"); 
        
        var x = <?php echo $cnt_rows; ?>; 
        //alert(x);
        var a= 20;
        var c=200;
		
        $(add_button).click(function(e){ 
          if(x < max_formfields){ 
            x++; 
           // alert(x);

            $(wrapper).append('<div id="append4"><div class="panel panel-default"><div class="panel-body"><div id="newAdd"><div class="table-responsive"><input type="hidden" name="apnd[]" id="apnd" value="'+x+'"><input type="checkbox" id="chkbx" name="chkbx" class="check" value="'+x+'"><table id="pricebidi'+a+'" data-id="'+a+'" class="table table-striped table-bordered table-hover"><thead><tr><th>Particulars</th><th>Specific</th><th>Quantity</th><th>UOM</th><th>Rate</th><th>Amount</th><th>GST %</th><th>GST Amt</th><th>Total Amt</th><th>Make</th><th>LPP</th><th>Total Amount</th><th>Date</th><th>Party</th><th>Project</th><th style="text-align: center;"><i class="fa fa-gear" style="font-size:24px"></i></th></tr></thead><tbody><tr id="pb_id" data-id="'+x+'"><td><select class="form-control ptclar" name="ptclar'+x+'[]" id="ptclar'+a+'" style="width: 150px;" required><option value="">--Select Materials--</option><?php $pmatlqry = "SELECT * FROM prj_material WHERE status ='1' ORDER BY material_name ASC";$fetcpmatril = mysqli_query($con, $pmatlqry); while($getpmatrial = mysqli_fetch_object($fetcpmatril)) { echo '<option value ="'. $getpmatrial->id . '" >' . $getpmatrial->material_name .'</option>'; } ?></select></td><td><input type="text" class="form-control" name="specificp'+x+'[]" id="specificp" placeholder="Specific" autocomplete="off" style="width: 75px;" ></td><td><input type="text" class="form-control" name="qnty'+x+'[]" id="qnty" placeholder="Quantity" autocomplete="off" style="width: 75px;" onkeyup="getPbie('+x+');" ></td><td><input type="text" class="form-control" name="uom'+x+'[]" id="uom" placeholder="UOM" autocomplete="off" style="width: 75px;" ></td><td><div class="input-group"><input type="text" name="rate'+x+'[]" id="rate" class="form-control" placeholder="Rate" autocomplete="off" style="width: 75px;" onkeyup="getPbie('+x+');" ><span class="input-group-addon"><i class="fa fa-rupee"></i></span></div></td><td><input type="text" class="form-control amunt'+x+'" name="amount'+x+'[]" id="amount" placeholder="Amount" autocomplete="off" style="width: 75px;" readonly></td><td> <select name="gst'+x+'[]" id="gst" class="form-control" style="width: 90px;" onchange="getPbie('+x+');" ><option value="">--Select--</option><option value="5">5</option><option value="12">12</option><option value="18">18</option><option value="28">28</option> </select></td><td><input type="text" class="form-control gst_amnt'+x+'" name="gst_amt'+x+'[]" id="gst_amt" placeholder="GST Amt" autocomplete="off" style="width: 75px;" onkeyup="getPbie('+x+');" readonly></td><td><div class="input-group"><input type="text" class="form-control totl_amt'+x+'" name="t_amt'+x+'[]" id="t_amt" autocomplete="off" style="width: 75px;" readonly><span class="input-group-addon"><i class="fa fa-rupee"></i></span></div></td><td><input type="text" class="form-control" name="make'+x+'[]" id="make" placeholder="Make" autocomplete="off" style="width: 75px;" ></td><td><input type="hidden" name="lppdbval'+x+'[]" class="lppdbval'+x+'" id="lppdbval"><input type="text" class="form-control lpp'+x+'" name="lpp'+x+'[]" id="lpp" placeholder="Lpp" autocomplete="off" style="width: 75px;" onkeyup ="getPbie('+x+');" readonly></td><td><input type="text" class="form-control lpp_totl'+x+'" name="totala'+x+'[]" id="totala" placeholder="Total Amt" autocomplete="off" style="width: 75px;" readonly></td><td><input type="text" class="form-control" name="date'+x+'[]" id="date" placeholder="Date" autocomplete="off" style="width: 95px;" readonly></td><td><input type="text" class="form-control" name="party'+x+'[]" id="party" placeholder="Party" autocomplete="off" style="width: 75px;" readonly></td><td><select class="form-control project" name="project'+x+'[]" id="project" style="width:150px;"> <option value="">--Select Project--</option> <?php $prjqry = "SELECT `id`,`pname` FROM `prj_project` WHERE `status` ='1' ORDER BY `pname` ASC";$fetcprj = mysqli_query($con, $prjqry); while($getprj = mysqli_fetch_object($fetcprj)) { echo '<option value ="'. $getprj->id . '" >' . $getprj->pname .'</option>'; } ?></select></td><td><div class="form-group"><div><button type="button" class="btn btn-primary btn-xs" id="addP'+a+'" data-id="'+x+'" data-pid= "'+a+'" ><strong>+</strong></button></div></div></td></tr></tbody></table></div></div><div class="abcTable" style="margin-left: 5px; margin-right: 5px;"><table class="table table-striped table-bordered table-hover table-responsive"><thead><tr><th style="color: #af230cf2; width: 10%;">Total</th><th style="color: #af230cf2;"><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" class="form-control amt_sum_tol'+x+'" name="amt_sum_tol'+x+'[]" id="amt_sum_tol" placeholder="Sum Of Amount" value="" readonly></div></th><th style="color: #af230cf2;"><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" class="form-control gst_sum_tol'+x+'" name="gst_sum_tol'+x+'[]" id="gst_sum_tol" placeholder="Sum Of GST% Amount" value="" readonly></div></th><th style="color: #af230cf2;"><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" class="form-control tl_sum_tol'+x+'" name="tl_sum_tol'+x+'[]" id="tl_sum_tol" placeholder="Sum Of Total Amount" value="" readonly></div></th><th style="color: #af230cf2;"><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" class="form-control lpp_sum_tol'+x+'" name="lpp_sum_tol'+x+'[]" id="lpp_sum_tol" placeholder="Sum Of Lpp Total Amount" value="" readonly></div></th></tr></thead></table></div></div></div><button type="button" class="btn btn-danger" id="rmv_tbl" style="margin-top: 25px;"><strong>X</strong></button></div>');


  

 $(document).on("keyup", "input[type='text']", function() { //input type added due to multiple field key up......

          var amt_sum_tol1 = 0;
          var gst_sum_tol1 = 0;
          var tl_sum_tol1 = 0;
         var lpp_sum_tol1 = 0;
    

          $(".amunt"+x).each(function(){

        amt_sum_tol1 += +$(this).val();
        //onsole.log(amt_sum_tol1);

          });
		   $(".gst_amnt"+x).each(function(){

        gst_sum_tol1 += +$(this).val();
       // console.log(gst_sum_tol1);

          });
		  $(".totl_amt"+x).each(function(){

              tl_sum_tol1 += +$(this).val();
             //console.log(tl_sum_tol1);

          });
           $(".lpp_totl"+x).each(function(){

              lpp_sum_tol1 += +$(this).val();
             //console.log(lpp_sum_tol1);

          });
          
         

          $(".amt_sum_tol"+x).val(amt_sum_tol1.toFixed(2));
		  $(".gst_sum_tol"+x).val(gst_sum_tol1.toFixed(2));
		  $(".tl_sum_tol"+x).val(tl_sum_tol1.toFixed(2));
		   $(".lpp_sum_tol"+x).val(lpp_sum_tol1.toFixed(2));
      });
	 
	  
	  
      //function newcalc() {
//alert("hi");

   
$(document).on("keyup change blur" , function() { 
	 //function getPbie() {
   var quanty = 0;
    var rate = 0;
    var amount = 0;
    var gst = 0;
    var lpp =0;
	var gst_amount=0;
	var total_amt=0;
	var amtotal=0;
  //var x = 2;
 
  
  
  
    var obj = document.getElementsByTagName("*");

    for(var i=0; i < obj.length; i++) {

      if(obj[i].name == "qnty"+x+"[]") {
        var quanty = obj[i].value;
       //alert(quanty);
    //console.log(obj[i].value);
      }

      if(obj[i].name == "rate"+x+"[]") {
        var rate = obj[i].value;
    //alert("rate");
    //console.log(obj[i].value);
      }
    if(obj[i].name == "gst"+x+"[]") {
        var gst = obj[i].value;
    //console.log(obj[i].value);
      }
   if(obj[i].name == "lppdbval"+x+"[]") {
        var lppdbval = obj[i].value;
		//console.log(obj[i].value);
      }
      if(obj[i].name == "lpp"+x+"[]") {
              var lpp = obj[i].value;
	              if(lppdbval=="" ){
	              	obj[i].value=rate;
	              }
              // alert('lpp');
		//console.log(lpp);
                }
      if(obj[i].name == "amount"+x+"[]") {
      if(quanty >0 && rate >0){
           obj[i].value = (quanty * rate).toFixed(2);
           var amount = obj[i].value;
      //console.log(obj[i].value);
      }
      else {
        obj[i].value =0;
      }
        }
    
    if(obj[i]. name == "gst_amt"+x+"[]") {
    if(amount >0 && gst >0){
      obj[i].value = (amount * gst/100).toFixed(2);
    var gst_amount = obj[i].value;
     //console.log(gst_amount);
    //alert(obj[i].value);
    }
    else {
       obj[i].value =0;
    }
  }
  
    if(obj[i].name == "t_amt"+x+"[]") {
        if(rate > 0 && gst_amount > 0){
        obj[i].value =(parseFloat(amount) + parseFloat(gst_amount));
    var total_amt = obj[i].value;
    //console.log(total_amt);
                 
               
                }
                else{
                  obj[i].value =0 ;
                }
              }

        if(obj[i].name == "totala"+x+"[]") {
		 if(quanty >0 && lpp >0){
		 obj[i].value = (parseFloat(quanty*lpp)+(parseFloat(quanty*lpp)*gst/100)) .toFixed(2); 
		 var amtotal = obj[i].value; 
		//console.log(amtotal);
		 }
		 else{
			 obj[i].value = 0;
		 }
	 }
 
    }  
//}

});


	//alert('hi');
  //}
      

                //var max_fields = 10;
                
            
			var dataId = $("#pricebidi"+a).attr("data-id");
				//alert('hi');
             //
               $("#addP"+dataId).click(function(e){ 
               	//alert('hi');
             
                var dataId =$(this).attr("data-pid");
                var x = $(this).attr('data-id');
				//alert(x);
                    $('#pricebidi'+dataId+' > tbody:last-child').append(
                    
     // 2table id whose tr should be appended.
            '<tr id="pb_id" data-id="'+x+'">'// need to change closing tag to an opening <tr> tag.
           
            +'<td> <select class="form-control ptclar" name="ptclar'+x+'[]" id="ptclar'+c+'" style="width: 150px;" required> <option value="">--Select Materials--</option> <?php $pmatlqry = "SELECT * FROM prj_material WHERE status ='1' ORDER BY material_name ASC";$fetcpmatril = mysqli_query($con, $pmatlqry); while($getpmatrial = mysqli_fetch_object($fetcpmatril)) { echo '<option value ="'. $getpmatrial->id . '" >' . $getpmatrial->material_name .'</option>'; } ?></select></td>'
			+'<td> <input type="text" class="form-control" name="specificp'+x+'[]" id="specificp" placeholder="specific" autocomplete="off"  style="width: 75px;" ></td>'
            +'<td> <input type="text" class="form-control" name="qnty'+x+'[]" id="qnty" placeholder="Quantity" autocomplete="off"  style="width: 75px;" onkeyup="getPbie('+x+');" ></td>'
            +'<td> <input type="text" class="form-control" name="uom'+x+'[]" id="uom" placeholder="UOM" autocomplete="off"  style="width: 75px;" ></td>'
            +'<td><div class="input-group"> <input type="text" name="rate'+x+'[]" id="rate" class="form-control" placeholder="Rate" autocomplete="off"   style="width: 75px;" onkeyup="getPbie('+x+');" ><span class="input-group-addon"><i class="fa fa-rupee"></i></span></div></td>'
            +'<td> <input type="text" class="form-control amunt'+x+'" name="amount'+x+'[]" id="amount" placeholder="Amount" autocomplete="off"  style="width: 75px;" readonly></td>'
            +'<td> <select name="gst'+x+'[]" id="gst" class="form-control" style="width: 90px;" onchange="getPbie('+x+');" ><option value="">--Select--</option><option value="5">5</option><option value="12">12</option><option value="18">18</option> <option value="28">28</option> </select></td>'
            +'<td> <input type="text" class="form-control gst_amnt'+x+'" name="gst_amt'+x+'[]" id="gst_amt" placeholder="GST Amt" autocomplete="off"  style="width: 75px;" onkeyup ="getPbie('+x+');" readonly></td>'
            +'<td><div class="input-group"><input type="text" class="form-control totl_amt'+x+'" name="t_amt'+x+'[]" id="t_amt" autocomplete="off" style="width: 75px;" readonly><span class="input-group-addon"><i class="fa fa-rupee"></i></span></div></td>'
            +'<td> <input type="text" class="form-control" name="make'+x+'[]" id="make" placeholder="Make" autocomplete="off" style="width: 75px;" ></td>'
			+'<td><input type="hidden" name="lppdbval'+x+'[]" class="lppdbval'+x+'" id="lppdbval"><input type="text" class="form-control lpp'+x+'" name="lpp'+x+'[]" id="lpp" placeholder="Lpp" autocomplete="off" style="width: 75px;" onkeyup ="getPbie('+x+');" readonly></td>'
			+'<td><input type="text" class="form-control lpp_totl'+x+'" name="totala'+x+'[]" id="totala" placeholder="Total Amt" autocomplete="off" style="width: 75px;" readonly></td>'
			+'<td><input type="text" class="form-control" name="date'+x+'[]" id="date" placeholder="Date" autocomplete="off" style="width: 95px;" readonly></td>'
			+'<td><input type="text" class="form-control" name="party'+x+'[]" id="party" placeholder="Party" autocomplete="off" style="width: 75px;" readonly></td>'
			+'<td><select class="form-control project" name="project'+x+'[]" id="project" style="width:150px;"> <option value="">--Select Project--</option> <?php $prjqry = "SELECT `id`,`pname` FROM `prj_project` WHERE `status` ='1' ORDER BY `pname` ASC";$fetcprj = mysqli_query($con, $prjqry); while($getprj = mysqli_fetch_object($fetcprj)) { echo '<option value ="'. $getprj->id . '" >' . $getprj->pname .'</option>'; } ?></select></td>'
            +'<td><button type="button" class="btn btn-danger btn-xs" id="rmv_bpi" style="margin-left: 15px;"><strong>X</strong></button></td>'
            +'</tr>');
                   // alert('hi');


                     $('#ptclar'+c).selectize({
				sortField: 'text'
					});
					c++;

        });
  
                  $("#pricebidi"+dataId).on("click", "#rmv_bpi", function() {
                $(this).closest("tr").remove();
               //alert(x);
       // for calculation removal part
       var amt_sum_tol1 = 0;
          var gst_sum_tol1 = 0;
          var tl_sum_tol1 = 0;
         var lpp_sum_tol1 = 0;
    

          $(".amunt"+x).each(function(){

        amt_sum_tol1 += +$(this).val();
        //onsole.log(amt_sum_tol1);

          });
		   $(".gst_amnt"+x).each(function(){

        gst_sum_tol1 += +$(this).val();
       // console.log(gst_sum_tol1);

          });
		  $(".totl_amt"+x).each(function(){

              tl_sum_tol1 += +$(this).val();
             //console.log(tl_sum_tol1);

          });
           $(".lpp_totl"+x).each(function(){

              lpp_sum_tol1 += +$(this).val();
             //console.log(lpp_sum_tol1);

          });
          
         

          $(".amt_sum_tol"+x).val(amt_sum_tol1.toFixed(2));
		  $(".gst_sum_tol"+x).val(gst_sum_tol1.toFixed(2));
		  $(".tl_sum_tol"+x).val(tl_sum_tol1.toFixed(2));
		   $(".lpp_sum_tol"+x).val(lpp_sum_tol1.toFixed(2));

});
                  $('#ptclar'+a).selectize({
				sortField: 'text'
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
		  var d = 200;
        $(".asd").click(function(e){ 
		    // if(a < max_fields){ 
			 //a++;
			  var dataId =$(this).attr("data-pid");
                var hp= $(this).attr('data-id');
			 // alert(hp);
                        $('#pricebidi'+dataId+' > tbody:last-child').append(
                   
			  
//#pricebidi is table id whose tr should be appended.
            '<tr id="pb_id" data-id="'+hp+'">'// need to change closing tag to an opening <tr> tag.
             
            +'<td><select class="form-control ptclar" name="ptclar'+hp+'[]" id="ptclar'+d+'" style="width:150px;" required> <option value="">--Select Materials--</option> <?php $pmatlqry = "SELECT * FROM prj_material WHERE status ='1' ORDER BY material_name ASC";$fetcpmatril = mysqli_query($con, $pmatlqry); while($getpmatrial = mysqli_fetch_object($fetcpmatril)) { echo '<option value ="'. $getpmatrial->id . '" >' . $getpmatrial->material_name .'</option>'; } ?></select></td>'
			+'<td> <input type="text" class="form-control" name="specificp'+hp+'[]" id="specificp" placeholder="specific" autocomplete="off" style="width:75px;" ></td>'
            +'<td> <input type="text" class="form-control" name="qnty'+hp+'[]" id="qnty" placeholder="Quantity" autocomplete="off" style="width:75px;" onkeyup="getPbie('+hp+');" ></td>'
            +'<td> <input type="text" class="form-control" name="uom'+hp+'[]" id="uom" placeholder="UOM" autocomplete="off"  style="width: 75px;" ></td>'
            +'<td><div class="input-group"><input type="text" name="rate'+hp+'[]" id="rate" class="form-control" placeholder="Rate" autocomplete="off"  style="width: 75px;" onkeyup="getPbie('+hp+');" ><span class="input-group-addon"><i class="fa fa-rupee"></i></span></div></td>'
            +'<td> <input type="text" class="form-control amunt'+hp+'" name="amount'+hp+'[]" id="amount" placeholder="Amount" autocomplete="off"  style="width: 100px;" readonly></td>'
            +'<td> <select name="gst'+hp+'[]" id="gst" class="form-control" style="width: 90px;" onchange ="getPbie('+hp+');" ><option value="">--Select--</option><option value="5">5</option><option value="12">12</option><option value="18">18</option> <option value="28">28</option> </select></td>'
            +'<td> <input type="text" class="form-control gst_amnt'+hp+'" name="gst_amt'+hp+'[]" id="gst_amt" placeholder="GST Amt" autocomplete="off"  style="width: 75px;"  onkeyup ="getPbie('+hp+');" readonly></td>'
            +'<td><div class="input-group"> <input type="text" class="form-control totl_amt'+hp+'" name="t_amt'+hp+'[]" id="t_amt" autocomplete="off"  style="width: 75px;" readonly><span class="input-group-addon"><i class="fa fa-rupee"></i></span></div></td>'
            +'<td> <input type="text" class="form-control" name="make'+hp+'[]" id="make" placeholder="Make" autocomplete="off"  style="width: 75px;" ></td>'
			+'<td><input type="hidden" name="lppdbval'+hp+'[]" class="lppdbval'+hp+'" id="lppdbval"><input type="text" class="form-control lpp'+hp+'" name="lpp'+hp+'[]" id="lpp" placeholder="Lpp" autocomplete="off"  style="width: 75px;" onkeyup="getPbie('+hp+');" readonly></td>'
			+'<td><input type="text" class="form-control lpp_totl'+hp+'" name="totala'+hp+'[]" id="totala" placeholder="Total Amt" autocomplete="off"  style="width: 75px;" readonly></td>'
			+'<td> <input type="text" class="form-control" name="date'+hp+'[]" id="date" placeholder="Date" autocomplete="off"  style="width: 95px;" readonly></td>'
			+'<td> <input type="text" class="form-control" name="party'+hp+'[]" id="party" placeholder="Party" autocomplete="off"  style="width: 75px;" readonly></td>'
			+'<td> <select class="form-control project" name="project'+hp+'[]" id="project" style="width:150px;"> <option value="">--Select Project--</option> <?php $prjqry = "SELECT `id`,`pname` FROM `prj_project` WHERE `status` ='1' ORDER BY `pname` ASC";$fetcprj = mysqli_query($con, $prjqry); while($getprj = mysqli_fetch_object($fetcprj)) { echo '<option value ="'. $getprj->id . '" >' . $getprj->pname .'</option>'; } ?></select></td>'
            +'<td><button type="button" class="btn btn-danger btn-xs rmv_bpi" id="rmv_bpi" data-id="'+hp+'"><strong>X</strong></button></td>'
            +'</tr>');  
			hp++;
			 //alert ('hi');
             
              $('#ptclar'+d).selectize({
				sortField: 'text'
					});
              d++;
		 //}
        });
		
     $(wrapper).on("click", "#rmv_bpi", function() {
   $(this).closest("tr").remove(); 
//alert('hi');
    var dataId =$(this).attr("data-pid");
     var hp= $(this).attr('data-id');
          var amt_sum_tol1 = 0;
          var gst_sum_tol1 = 0;
          var tl_sum_tol1 = 0;
         var lpp_sum_tol1 = 0;
    

          $(".amunt"+hp).each(function(){

        amt_sum_tol1 += +$(this).val();
        //onsole.log(amt_sum_tol1);

          });
		   $(".gst_amnt"+hp).each(function(){

        gst_sum_tol1 += +$(this).val();
       // console.log(gst_sum_tol1);

          });
		  $(".totl_amt"+hp).each(function(){

              tl_sum_tol1 += +$(this).val();
             //console.log(tl_sum_tol1);

          });
           $(".lpp_totl"+hp).each(function(){

              lpp_sum_tol1 += +$(this).val();
             //console.log(lpp_sum_tol1);

          });
          
         

          $(".amt_sum_tol"+hp).val(amt_sum_tol1.toFixed(2));
		  $(".gst_sum_tol"+hp).val(gst_sum_tol1.toFixed(2));
		  $(".tl_sum_tol"+hp).val(tl_sum_tol1.toFixed(2));
		   $(".lpp_sum_tol"+hp).val(lpp_sum_tol1.toFixed(2));
   //alert(a);
// for calculation removal part
       
  
});
      $(wrapper).on("click","#rmv_tbl", function(e){ //user click on remove text
          $(this).parent('#append4').remove(); hp--;
        });

      a++;
      //alert(a);

      });
    </script>

 <?php } ?>

	 <!--Append Of Work -->
<script>
      $(document).ready(function() {


        $("#addWork").click(function(e){ 
                    $('#work > tbody:last-child').append(

//#work is table id whose tr should be appended.
            '<tr>'// need to change closing tag to an opening <tr> tag.
           
            +'<td> <input type="text" class="form-control" name="ptclar_w[]" id="ptclar_w" placeholder="Particulars" style="width:100px" autocomplete="off" required></td>'
			+'<td> <input type="text" class="form-control" name="qntyw[]" id="qntyw" placeholder="Quantity" style="width: 75px" autocomplete="off" onkeyup="getWork();" ></td>'
            +'<td> <input type="text" class="form-control" name="uomw[]" id="uomw" placeholder="UMO" autocomplete="off" ></td>'
            +'<td><div class="input-group"><input type="text" name="ratew[]" id="ratew" class="form-control" placeholder="Rate" autocomplete="off"  style="width: 75px" onkeyup="getWork();" > <span class="input-group-addon"><i class="fa fa-rupee"></i></span></div></td>'
            +'<td> <input type="text" class="form-control amt" name="amountw[]" id="amountw" placeholder="Amt" autocomplete="off" readonly></td>'
            +'<td> <select name="gstw[]" id="gstw" class="form-control" style="width: 90px;" onchange="getWork();" ><option value="">--Select--</option><option value="5">5</option><option value="12">12</option><option value="18">18</option> <option value="28">28</option> </select></td>'
            +'<td> <input type="text" class="form-control gstamt" name="gst_amtw[]" id="gst_amtw" placeholder="GST Amt" autocomplete="off"  style="width: 75px" onkeyup ="getWork();" readonly></td>'
            +'<td> <input type="text" class="form-control actamw" name="totalw[]" id="totalw" placeholder="Total Amt" autocomplete="off"  style="width: 75px" readonly></td>'
            +'<td> <input type="text" class="form-control" name="act[]" id="act" placeholder="Actual" autocomplete="off" style="width: 75px" onkeyup= "getWork();" ></td>'
            +'<td><div class="input-group"> <input type="text" class="form-control t_amnt_act" name="t_amtw[]" id="t_amtw" placeholder="Total Amount" autocomplete="off" style="width: 90px" readonly><span class="input-group-addon"><i class="fa fa-rupee"></i></span></div></td>'
            +'<td><button type="button" class="btn btn-danger btn-xs" id="remove_work"><strong>X</strong></button></td>'
            +'</tr>');

        });
  
     $("#work").on("click", "#remove_work", function() {
   $(this).closest("tr").remove();
   
//Calculations After Removing One Row
          var amt_sumwo = 0;
          var gst_amt_sumwo = 0;
          var act_sumwo = 0;
		  var totl_amt_sumwo = 0;
    

          $(".amt").each(function(){

              amt_sumwo += +$(this).val();
			  //console.log(amt_sumwo);

          });
		   $(".gstamt").each(function(){

              gst_amt_sumwo += +$(this).val();
			  //console.log(gst_amt_sumwo);

          });
		  $(".actamw").each(function(){

              act_sumwo += +$(this).val();
			  //console.log(act_sumwo);

          });
		  $(".t_amnt_act").each(function(){

              totl_amt_sumwo += +$(this).val();
			  //console.log(totl_amt_sumwo);

          });
		  
         

          $(".amt_sumw").val(amt_sumwo.toFixed(2));
		  $(".gst_amt_sumw").val(gst_amt_sumwo.toFixed(2));
		  $(".act_sumw").val(act_sumwo.toFixed(2));
		  $(".totl_amt_sumw").val(totl_amt_sumwo.toFixed(2));

});

      });
    </script>
<!--End Of Append Of Work -->
	 <!--Append For  -->
 <!--Append Of Expense -->
 <script>
      $(document).ready(function() {


        $("#addExpense").click(function(e){ 
                    $('#expenseAdd > tbody:last-child').append(

//#expenseAdd is table id whose tr should be appended.
            '<tr>'// need to change closing tag to an opening <tr> tag.
           
            +'<td><input type="text" class="form-control" name="ptclar_e[]" id="ptclar_e" placeholder="Particulars" autocomplete="off"></td>'
			+'<td> <input type="text" class="form-control amnt" name="amounte[]" id="amounte" placeholder="Amount" autocomplete="off" onkeyup="getExpensev();" ></td>'
            +'<td> <input type="text" class="form-control total" name="acte[]" id="acte" placeholder="Actual" autocomplete="off"></td>'
            +'<td><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" class="form-control" name="t_amte[]" id="t_amte" placeholder="Total Amount" autocomplete="off" readonly></div></td>'
            +'<td> <button type="button" class="btn btn-danger btn-xs" id="remove_expen"><strong>X</strong></button></td>'
            +'</tr>');

        });
  
     $("#expenseAdd").on("click", "#remove_expen", function() {
		   //e.preventDefault();
   $(this).closest("tr").remove();
   //Calculations for After Removing One Row
   var amnt_sume =0;
   var totl_sume =0;
          $(".amnt").each(function() {
			  amnt_sume += +$(this).val();
	 });
            $(".total").each(function() {
			  totl_sume += +$(this).val();
			  //console.log(totl_sume);
			  
		  });
            
      $(".amt_sume").val(amnt_sume.toFixed(2));
	  $(".total_amt_sume").val(totl_sume.toFixed(2));
  

  
});

      });
    </script>

<!--End Of Append Of Expense -->
<!-- Start Script -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".addcstvng"); //Fields wrapper
    var add_button      = $(".AddLI"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append6"><div class="col-lg-3"><div class="form-group"><label for="cstinp">Name</label><input type="text" class="form-control" name="cstinp[]" id="cstinp" placeholder="Enter The Name" autocomplete="off"></div></div><div class="col-lg-4"><div class="form-group"><label for="uplodext">Attachment</label><input type="file" class="form-control" name="uplodext[]" id="uplodext" autocomplete="off"></div></div><button class="btn btn-danger btn-xs lst_apnd" style="margin-top: 25px;">X</button></div>');
      }
    });

    $(wrapper).on("click",".lst_apnd", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append6').remove(); x--;
    });
  });
</script>
<!-- End Of script -->
<!-- Script for Ageing -->
  <script>
  function sum()
 {
 //alert("hi");
   var iTime = document.getElementById('assigndt').value;// Assign Date
   var oTime = document.getElementById('cmplindt').value;// Completion Date


     let inTime = moment(iTime, 'YYYY-MM-DD');
    let outTime = moment(oTime, 'YYYY-MM-DD');
   let duration = moment.duration(outTime.diff(inTime));
 
//document.writeln("Time difference: ", duration.format("d [days], h [hrs], m [min]"));

    let diff = duration.format("M [months] d [days]");

    document.getElementById('ageing').value = diff;


}
</script>
<!-- End Of Ageing -->

<!-- Script for DateTimepickers -->
<script>
   $(function () {
    $('#datetimepicker2,#datetimepicker8').datetimepicker({
      format:'YYYY-MM-DD',
    });
  });
</script>
<!-- End of Script for DateTimepickers -->



<!-- Start of Price Bid Items -->

<?php if (!isset($_GET['id'])) { ?>
<script type="text/javascript">
 //alert(hi);
  function getPbi(){
//alert(hi);

    var quanty = 0;
    var rate = 0;
    var amount = 0;
	var gst = 0;
	var lpp =0;
	var gst_amount=0;
	var total_amt=0;
	var amtotalpp=0;
	
	
	
	
    var obj = document.getElementsByTagName("*");

    for(var i=0; i < obj.length; i++) {

      if(obj[i].name == "qnty1[]") {
        var quanty = obj[i].value;
		//console.log(obj[i].value);
      }

      if(obj[i].name == "rate1[]") {
        var rate = obj[i].value;
		//alert("rate");
		//console.log(obj[i].value);
      }
	  if(obj[i].name == "gst1[]") {
        var gst = obj[i].value;
		//console.log(obj[i].value);
      }
            if(obj[i].name == "lppdbval1[]") {
        var lppdbval = obj[i].value;
		//console.log(obj[i].value);
      }
      if(obj[i].name == "lpp1[]") {
              var lpp = obj[i].value;
	              if(lppdbval=="" ){
	              	obj[i].value=rate;
	              	var lpp = rate;
	              	//alert(lpp);
	              }

        
                }


      if(obj[i].name == "amount1[]") {
		  if(quanty >0 && rate >0){
           obj[i].value = (quanty * rate).toFixed(2);
           var amount = obj[i].value;
		  //console.log(obj[i].value);
		  }
		  else {
			  obj[i].value =0;
		  }
        }
		
    if(obj[i]. name == "gst_amt1[]") {
		if(amount >0 && gst >0){
	    obj[i].value = (amount * gst/100).toFixed(2);
		var gst_amount = obj[i].value;
		 //console.log(gst_amount);
		//alert(obj[i].value);
		}
		else {
			 obj[i].value =0;
		}
	}
	
	  if(obj[i].name == "t_amt1[]") {
        if(rate > 0 && gst_amount > 0){
        obj[i].value =(parseFloat(amount) + parseFloat(gst_amount));
		var total_amt = obj[i].value;
		//console.log(total_amt);
                 
               
                }
                else{
                  obj[i].value =0 ;
                }
              }
               
      if(obj[i].name == "totala1[]") {
			if(quanty >0 && lpp >0){

			 obj[i].value = parseFloat(parseFloat(quanty*lpp)+(parseFloat(quanty*lpp)*(gst/100))) .toFixed(2);
	         //console.log()

			
			 }
			 else{
				 obj[i].value = 0;
			 }
		 }
	
     
    }


  }
</script>
<script>
 $(document).on("keyup blur change", "input[type='text'], select",  function() { //input type added due to multiple field key up......
 
//calculation For Price Bid Items total calculations
		
		   var amt_sum_tol1 = 0;
          var gst_sum_tol1 = 0;
          var tl_sum_tol1 = 0;
          var lpp_sum_tol1 = 0;
    

          $(".amunt1").each(function(){

              amt_sum_tol1 += +$(this).val();
        //console.log(amt_sum_tol1);

          });
          
         $(".gst_amnt1").each(function(){

              gst_sum_tol1 += +$(this).val();
        //console.log(gst_sum_tol1);

          }); 
      $(".totl_amt1").each(function(){

              tl_sum_tol1 += +$(this).val();
        //console.log(tl_sum_tol1);

          });
          $(".lpp_totl1").each(function(){

              lpp_sum_tol1 += +$(this).val();
        //console.log(lpp_sum_tol);

          });
          

        $(".amt_sum_tol1").val(amt_sum_tol1.toFixed(2));
      $(".gst_sum_tol1").val(gst_sum_tol1.toFixed(2));
      $(".tl_sum_tol1").val(tl_sum_tol1.toFixed(2));
      $(".lpp_sum_tol1").val(lpp_sum_tol1.toFixed(2));
	// Calculation For Work total calculations
		 
		  //getTotalB();
		//getTotala();
		//getTotald();
 //getTotalB();
      });

</script>
<?php } else { ?>

<script type="text/javascript">
 

  function getPbie(str) {
//alert("hi");

    var quanty = 0;
    var rate = 0;
    var amount = 0;
	var gst = 0;
	var lpp =0;
	var gst_amount=0;
	var total_amt=0;
	var amtotal=0;
	
	
	
    var obj = document.getElementsByTagName("*");
    
    //alert ( var x)
	 var x= str;
    for(var i=0; i < obj.length; i++) {
    	

      if(obj[i].name == "qnty"+x+"[]") {
        var quanty = obj[i].value;
		//console.log(obj[i].value);
      }

      if(obj[i].name == "rate"+x+"[]") {
        var rate = obj[i].value;
		//alert("rate");
		//console.log(obj[i].value);
      }
	  if(obj[i].name == "gst"+x+"[]") {
        var gst = obj[i].value;
		//console.log(obj[i].value);
      }
  //     if(obj[i].name == "lpp"+x+"[]") {
  //             var lpp = obj[i].value;
  //             // alert('lpp');
		// //console.log(lpp);
  //               }
     if(obj[i].name == "lppdbval"+x+"[]") {
        var lppdbval = obj[i].value;
		//console.log(obj[i].value);
      }
      if(obj[i].name == "lpp"+x+"[]") {
              var lpp = obj[i].value;
	              if(lppdbval=="" ){
	              	obj[i].value=rate;
	              }
              // alert('lpp');
		//console.log(lpp);
                }


      if(obj[i].name == "amount"+x+"[]") {
		  if(quanty >0 && rate >0){
           obj[i].value = (quanty * rate).toFixed(2);
           var amount = obj[i].value;
		  //console.log(obj[i].value);
		  }
		  else {
			  obj[i].value =0;
		  }
        }
		
    if(obj[i]. name == "gst_amt"+x+"[]") {
		if(amount >0 && gst >0){
	    obj[i].value = (amount * gst/100).toFixed(2);
		var gst_amount = obj[i].value;
		 //console.log(gst_amount);
		//alert(obj[i].value);
		}
		else {
			 obj[i].value =0;
		}
	}
	
	  if(obj[i].name == "t_amt"+x+"[]") {
        if(rate > 0 && gst_amount > 0){
        obj[i].value =(parseFloat(amount) + parseFloat(gst_amount));
		var total_amt = obj[i].value;
		//console.log(total_amt);
                 
               
                }
                else{
                  obj[i].value =0 ;
                }
              }
               
         if(obj[i].name == "totala"+x+"[]") {
		 if(quanty >0 && lpp >0){
		 obj[i].value = (parseFloat(quanty * lpp) + (parseFloat(quanty * lpp) * gst/100)) .toFixed(2);
		 var amtotal = obj[i].value; 
		console.log(amtotal);
		 }
		 else{
			 obj[i].value = 0;
		 }
	 }
     
     //alert(x);

    }
	getTotal(x);


  }
  function getTotal(x){
//alert (hi); 
	    var amt_sum_tol1 = 0;
          var gst_sum_tol1 = 0;
          var tl_sum_tol1 = 0;
		  var lpp_sum_tol1 = 0;
    

          $(".amunt"+x).each(function(){

              amt_sum_tol1 += +$(this).val();
			  //console.log(amt_sum_tol1);

          });
          
         $(".gst_amnt"+x).each(function(){

              gst_sum_tol1 += +$(this).val();
			  //console.log(gst_sum_tol1);

          }); 
		  $(".totl_amt"+x).each(function(){

              tl_sum_tol1 += +$(this).val();
			  //console.log(tl_sum_tol1);

          });
          $(".lpp_totl"+x).each(function(){

              lpp_sum_tol1 += +$(this).val();
			  //console.log(lpp_sum_tol);

          });
          

          $(".amt_sum_tol"+x).val(amt_sum_tol1.toFixed(2));
		  $(".gst_sum_tol"+x).val(gst_sum_tol1.toFixed(2));
		  $(".tl_sum_tol"+x).val(tl_sum_tol1.toFixed(2));
		  $(".lpp_sum_tol"+x).val(lpp_sum_tol1.toFixed(2));
		//alert(x);

}
</script>
<?php } ?>
<!-- End of Price Bid Items -->


<script type="text/javascript">
	 $(document).on("keyup blur change ", "input[type='text'], select",  function() {
			   var amt_sumwo = 0;
          var gst_amt_sumwo = 0;
          var act_sumwo = 0;
		  var totl_amt_sumwo = 0;
    

          $(".amt").each(function(){

              amt_sumwo += +$(this).val();
			  //console.log(amt_sumwo);

          });
		   $(".gstamt").each(function(){

              gst_amt_sumwo += +$(this).val();
			  //console.log(gst_amt_sumwo);

          });
		  $(".actamw").each(function(){

              act_sumwo += +$(this).val();
			  //console.log(act_sumwo);

          });
		  $(".t_amnt_act").each(function(){

              totl_amt_sumwo += +$(this).val();
			  //console.log(totl_amt_sumwo);

          });
		  
         

          $(".amt_sumw").val(amt_sumwo.toFixed(2));
		  $(".gst_amt_sumw").val(gst_amt_sumwo.toFixed(2));
		  $(".act_sumw").val(act_sumwo.toFixed(2));
		  $(".totl_amt_sumw").val(totl_amt_sumwo.toFixed(2));
		  $(".wrk_sumw").text(act_sumwo.toFixed(2));
		  $(".wrktl_amt_sumw ").text(totl_amt_sumwo.toFixed(2));
		  //getWorkd();
		  getWorkd();
		  
	// Calculation For Expense total calculations	  
		  var amnt_sume = 0;
		  var totl_sume = 0;
		  
		  $(".amnt").each(function() {
			  amnt_sume += +$(this).val();
			  //console.log(amnt_sume);
			  
		  });
		   $(".total").each(function() {
			  totl_sume += +$(this).val();
			  //console.log(totl_sume);
			  
		  });
		  
          
        $(".amt_sume").val(amnt_sume.toFixed(2));
		$(".total_amt_sume").val(totl_sume.toFixed(2));
		$(".exp_tol").text(amnt_sume.toFixed(2));
		$(".exp_amt_sume").text(totl_sume.toFixed(2));
	
		//getExpnd();
       getExpnd();
		  getTotalB();
		  getTotala();
		  getTotald();
	});


</script>
<?php if (isset($_GET['id'])) { ?>
<script type="text/javascript">
	$(document).ready(function(){
		//getEmval();
		 getWorkd();
		getExpnd();
		 getTotalB();
		getTotala();
		 getTotald();
		  getTenderV();
        getPerv();
        getalTol();

	});


</script>
<?php } ?> 

<!--Start Script of Work row calculations -->
<script type="text/javascript">

function getWork() {
	quanty1 = 0;
	ratewo = 0;
	amountwo = 0;
	gstwo = 0;
	actwo = 0;
	gstamtwo = 0;
	totalamtwo= 0;
	total_amtwo=0;
	total_amtact=0;
	
	var objct = document.getElementsByTagName("*");
	
	for( var j=0; j< objct.length; j++){

	  if(objct[j].name == "qntyw[]") {
      var quanty1 = objct[j].value;
		//console.log(quanty1);
      }
	  if(objct[j].name == "ratew[]"){
		  var ratewo = objct[j].value;
		  //console.log(ratewo);
		  
	  }
	  if(objct[j].name == "gstw[]"){
		  var gstwo = objct[j].value;
		  //console.log(gstwo);
	  }
	  if(objct[j].name == "act[]"){
		  var actwo = objct[j].value;
	  }
	 
	  
	  if(objct[j].name == "amountw[]"){
		  if(quanty1 >0 && ratewo > 0){
		  objct[j].value = (quanty1 * ratewo).toFixed(2);
		  var amountwo = objct[j].value;
		  //console.log(amountwo);
		  }
		  else {
			objct[j].value=0;  
		  }
	  }
	  if(objct[j].name == "gst_amtw[]"){
		  if(amountwo >0 && gstwo>0 ){
			  objct[j].value = (amountwo*gstwo/100).toFixed(2);
			  var gstamtwo = objct[j].value;
			  //console.log(gstamtwo);
		  }
		  else{
			  objct[j].value=0;
		  }  
	  }
	 if(objct[j].name == "totalw[]") {
		 if(ratewo >0 && gstamtwo >0){
			objct[j].value = (parseFloat(amountwo) + parseFloat(gstamtwo));
			var total_amtwo = objct[j].value;
			//console.log(total_amtwo);
		 }
		 else{
			objct[j].value =0; 
		 }
		 
	 }
	 if(objct[j].name == "t_amtw[]"){
		 if(quanty1 >0 && actwo >0){
		 objct[j].value = (parseFloat(quanty1*actwo)+(parseFloat(quanty1*actwo)*gstwo/100)) .toFixed(2); 
		 var total_amtact = objct[j].value; 
		 //console.log(total_amtact);
		 }
		 else{
			 objct[j].value = 0;
		 }
	 }
	 
	  
	}
	
	
}

</script>
<!-- End of Work -->

<!--Expense row calculation -->
<script>
   function getExpensev() {
	   var amount_e = 0;
	   var actual_e = 0;
	   var t_amt_e = 0;
	   var object = document.getElementsByTagName("*");
	   
	    for(var k=0; k < object.length; k++) {
			if(object[k].name == "amounte[]"){
			  var amount_e = object[k].value;	
				
			}
			if(object[k].name == "acte[]"){
				var actual_e = object[k].value;
			}
			if(object[k].name == "t_amte[]"){
				if(amount_e > 0){
					object[k].value = (1*amount_e).toFixed(2);
					var t_amt_e = object[k].value;
					
				}
			}
		} 
	   
   }

</script>


<script>
$(document).on('click', ".check", function() {
 
  if ($(this).prop("checked")) {
    
    $('.check').prop("checked", false);
    $(this).prop("checked", true);
    var val=$(this).val();
    var total_sum1 = $('.tl_sum_tol'+val).val();
    $('#mbidv').text(total_sum1);
    
	var total_sum2 = $('.lpp_sum_tol'+val).val();
	$('#mactv').text(total_sum2);
	

	$('.checkv').val(total_sum1);

	$('.checkvlp').val(total_sum2);

	var difmt = total_sum1 - total_sum2;
	var difpr = (difmt*100)/total_sum1;
	//console.log(difpr);
	$('#mdfv').text(difmt.toFixed(2));
	
	$('#mdifp').text(difpr.toFixed(2));
	//for total
		 getTotalB();
		  getTotala();
		  getTotald();
		  getTenderV();
        getPerv();
        getalTol();


  } else {
     $('.check').prop("checked", false);
  }
});
</script>
<?php if(isset($_GET['id'])){ ?>
	<script type="text/javascript">
$(document).ready(function(){		
var edt_tol = $('#mbidv').text();
var edt_tolp = $('#mactv').text();
var difmt = edt_tol - edt_tolp;
	var difpr = (difmt*100)/edt_tol;
	$('#mdfv').text(difmt.toFixed(2));
	
	$('#mdifp').text(difpr.toFixed(2));
});

</script>
<?php }?>

 <!--For Final Bid Price Per Unit  -->
 <!-- </script> -->
    <script type="text/javascript">
   function getTenderV(){

    var tenderv = $("#tndvalue").text();
     //console.log(tnd);
    var actvalue = $("#alltol").text();
     //console.log(actvalue);
    var difftende = tenderv - actvalue;
    console.log(difftende);
    $("#dffvlue").text(difftende.toFixed(2));
    var tvldif = (difftende * 100)/tenderv;
     $("#difp").text(tvldif.toFixed(2));
   
 }
    </script>
<script type="text/javascript">
	 function getWorkd()
    {
    var tnd = $(".wrk_sumw").text();
   // $("#wbidv").text(tnd);
    //console.log(tnd);
    var actwvlue = $(".wrktl_amt_sumw").text();
     //$("#wactv").text(actwvlue);
    //console.log(actwvlue);
    var diffwrk = tnd - actwvlue;
   // console.log(diffwrk);
    $("#wdffvlue").text(diffwrk.toFixed(2));
     var wrkp = (diffwrk * 100)/tnd;
     //console.log(wrkp);
    $("#wdifp").text(wrkp.toFixed(2));

}
</script>
<script type="text/javascript">
	 function getExpnd()
    {
    var tnde = $(".exp_tol").text();
     //$("#ebidv").text(tnde);
     //console.log(tnde);
    var actwvluee = $(".exp_amt_sume").text();
    //$("#eactv").text(actwvluee);
   // console.log(actwvluee);
    var diffexp = tnde - actwvluee;
    //console.log(diffexp);
    $("#edffvlue").text(diffexp.toFixed(2));
     var expp = (diffexp * 100)/tnde;
     //console.log(expp);
    $("#edifp").text(expp.toFixed(2));

}
</script>
<script type="text/javascript">
	 function getTotalB()// for total of all bid value
      {
        var tolb=0 ;
        $( ".tolbid" ).each(function() {

               tolb += Number($( this ).text());
               //console.log(tolb);
            });
        $('#sumbidval').text(tolb.toFixed(2));
        getTenderV();
        getPerv();
        getalTol();
      }
</script>

    <script type="text/javascript">
     

      function getTotala()
      {
        var acttol=0 ;
        $( ".tol" ).each(function() {

               acttol += Number($( this ).text());
            });
        $('#sumactval').text(acttol.toFixed(2));
      }
    </script>
 <script type="text/javascript">
      function getTotald()
      {
        //alert('hi');
        var diftol=0 ;
        $( ".told" ).each(function() {

               diftol += Number($( this ).text());
            });
        $('#sumdifval').text(diftol.toFixed(2));
      }
    </script>
    <script type="text/javascript">
    	function getPerv(){
    		
 var sumv = $("#sumbidval").text();
 //console.log(sumv);
 var perv = $("#proft").val();
 //console.log(perv)
 var per = perv/100;
 //console.log(per);
 var pres = $('#proft').text();
var profita= per*sumv;
  $('#profit').text(profita.toFixed(2));
    	}
    </script>
    <script type="text/javascript">
    	function getalTol(){
    		var altotsum = $("#sumbidval").text();
    		//console.log(altotsum);
    		var altolpr = $("#profit").text();
    		//console.log(altolpr);
    		var totalsum = parseFloat(altotsum) + parseFloat(altolpr);
    		//console.log(totalsum);
    		$('#alltol').text(totalsum.toFixed(2)); 
    	}
    </script>
<!--End Of Final Bid Price Per Unit -->
<script>
  $(document).ready(function() {
    $(document).on("change",".ptclar", function() { 
    	 //$(".ptclar").change(function(){
    	//function getMatri(val,y) {
      //var matrilnm = val;
      var matrilnm = $(this).val();
      var warp=$(this);
      //alert('hi');
     //var x=$(this).closest().find();
      //alert(matrilnm);
      if(matrilnm != "") {
        $.ajax({
          url:"getallpp.php",
          data:{mtrl_id:matrilnm},
          type:'POST',
          success:function(response) {
            var resp = $.trim(response);
            //var str = resp;
            var mtrinfo = JSON.parse(resp);

            //console.log(mtrinfo);
            $(warp).closest('#pb_id').find('#lpp').val(mtrinfo['rate']);
            $(warp).closest('#pb_id').find('#lppdbval').val(mtrinfo['rate']);
            //alert()
            $(warp).closest('#pb_id').find('#date').val(mtrinfo['date']);
            $(warp).closest('#pb_id').find('#party').val(mtrinfo['supplier']);
            if(mtrinfo['rate']== null)
            {
            	$(warp).closest('#pb_id').find('#project').val(mtrinfo['project']).addClass('cursor');
            }
            else{
            	$(warp).closest('#pb_id').find('#project').val(mtrinfo['project']).removeClass('cursor');
            }
            
            
          }
        });
      }
  //}
    });
 });
</script>

<script type="text/javascript">
	  $(document).ready(function() {
    $(document).on("change",".project", function() { 	 
      var prjnm = $(this).val();
      var warpp=$(this);
      var mtrli= $(warpp).closest('#pb_id').find('.ptclar').val();
      //alert(prjnm);
      if(prjnm != "") {
        $.ajax({
          url:"getprj.php",
          data:{prj_id:prjnm,mtrl_id:mtrli},
          type:'POST',
          success:function(response) {
            var respp = $.trim(response);
            //var str = resp;
            var prjinfo = JSON.parse(respp)
            
            $(warpp).closest('#pb_id').find('#lpp').val(prjinfo['ratep']);
            $(warpp).closest('#pb_id').find('#date').val(prjinfo['datep']);
            $(warpp).closest('#pb_id').find('#party').val(prjinfo['supplierp']);
            //$(warpp).closest('#pb_id').find('#project').val(prjinfo[3]);
            var x= $(warpp).closest('#pb_id').attr('data-id');
            var str= $(warpp).closest('#pb_id').attr('data-id');
            //alert(x);
            <?php if(isset($_GET['id'])) { ?>
                getPbie(str);
           		getTotal(x);

         <?php } else{ ?>
				getPbi();
				getTotaladd();
				getPbia(x);
				gettotalamdi(x);
        <?php } ?>
          }
        });
      }
    });
 });

</script>
<script type="text/javascript">
function getTotaladd()
	{
		  var amt_sum_tol1 = 0;
          var gst_sum_tol1 = 0;
          var tl_sum_tol1 = 0;
          var lpp_sum_tol1 = 0;
    

          $(".amunt1").each(function(){

              amt_sum_tol1 += +$(this).val();
        //console.log(amt_sum_tol1);

          });
          
         $(".gst_amnt1").each(function(){

              gst_sum_tol1 += +$(this).val();
        //console.log(gst_sum_tol1);

          }); 
      $(".totl_amt1").each(function(){

              tl_sum_tol1 += +$(this).val();
        //console.log(tl_sum_tol1);

          });
          $(".lpp_totl1").each(function(){

              lpp_sum_tol1 += +$(this).val();
        //console.log(lpp_sum_tol);

          });
          

        $(".amt_sum_tol1").val(amt_sum_tol1.toFixed(2));
      $(".gst_sum_tol1").val(gst_sum_tol1.toFixed(2));
      $(".tl_sum_tol1").val(tl_sum_tol1.toFixed(2));
      $(".lpp_sum_tol1").val(lpp_sum_tol1.toFixed(2));
     
	}
</script>
<script type="text/javascript">
	function getPbia(x) {
//alert(x);
	 var quanty = 0;
    var rate = 0;
    var amount = 0;
  var gst = 0;
  var lppdbval =0;
    var lpp =0;
	var gst_amount=0;
	var total_amt=0;
	var amtotal=0;
  //var x = 2;
     var obj = document.getElementsByTagName("*");

    for(var i=0; i < obj.length; i++) {

      if(obj[i].name == "qnty"+x+"[]") {
        var quanty = obj[i].value;
		//console.log(obj[i].value);
		//alert(quanty);
      }

      if(obj[i].name == "rate"+x+"[]") {
        var rate = obj[i].value;
		//alert(rate);
		//console.log(obj[i].value);
      }
	  if(obj[i].name == "gst"+x+"[]") {
        var gst = obj[i].value;
       // alert(gst);
		//console.log(obj[i].value);
      }
            if(obj[i].name == "lppdbval"+x+"[]") {
        var lppdbval = obj[i].value;
        //alert(lppdbval);
		//console.log(obj[i].value);
      }
      if(obj[i].name == "lpp"+x+"[]") {
              var lpp = obj[i].value;
	              if(lppdbval=="" ){
	              	obj[i].value=rate;
	              	var lpp = rate;
	              }

              // alert('lpp');
		//console.log(lpp);
                }


      if(obj[i].name == "amount"+x+"[]") {
		  if(quanty >0 && rate >0){
           obj[i].value = (quanty * rate).toFixed(2);
           var amount = obj[i].value;
		  //console.log(obj[i].value);
		  }
		  else {
			  obj[i].value =0;
		  }
        }
		
    if(obj[i]. name == "gst_amt"+x+"[]") {
		if(amount >0 && gst >0){
	    obj[i].value = (amount * gst/100).toFixed(2);
		var gst_amount = obj[i].value;
		 //console.log(gst_amount);
		//alert(obj[i].value);
		}
		else {
			 obj[i].value =0;
		}
	}
	
	  if(obj[i].name == "t_amt"+x+"[]") {
        if(rate > 0 && gst_amount > 0){
        obj[i].value =(parseFloat(amount) + parseFloat(gst_amount));
		var total_amt = obj[i].value;
		//console.log(total_amt);
                 
               
                }
                else{
                  obj[i].value =0 ;
                }
              }
               
      if(obj[i].name == "totala"+x+"[]") {
			if(quanty >0 && lpp >0){

			 obj[i].value = parseFloat(parseFloat(quanty*lpp)+(parseFloat(quanty*lpp)*(gst/100))) .toFixed(2);
	         //console.log()

			
			 }
			 else{
				 obj[i].value = 0;
			 }
		 }
	
     
    }
gettotalamdi(x);
}

</script>
<script type="text/javascript">
	function gettotalamdi(x){
		   var amt_sum_tol1 = 0;
          var gst_sum_tol1 = 0;
          var tl_sum_tol1 = 0;
         var lpp_sum_tol1 = 0;
    

          $(".amunt"+x).each(function(){

        amt_sum_tol1 += +$(this).val();
        //onsole.log(amt_sum_tol1);

          });
		   $(".gst_amnt"+x).each(function(){

        gst_sum_tol1 += +$(this).val();
       // console.log(gst_sum_tol1);

          });
		  $(".totl_amt"+x).each(function(){

              tl_sum_tol1 += +$(this).val();
             //console.log(tl_sum_tol1);

          });

           $(".lpp_totl"+x).each(function(){

              lpp_sum_tol1 += +$(this).val();
            // console.log(lpp_sum_tol1);

          });
          
         

          $(".amt_sum_tol"+x).val(amt_sum_tol1.toFixed(2));
		  $(".gst_sum_tol"+x).val(gst_sum_tol1.toFixed(2));
		  $(".tl_sum_tol"+x).val(tl_sum_tol1.toFixed(2));
		   $(".lpp_sum_tol"+x).val(lpp_sum_tol1.toFixed(2));
	}

</script>
<script type="text/javascript">
      function slctPtrcl() {
          $('#ptclar').selectize({
            sortField: 'text'
            });
          }
$(document).ready(function(){
	slctPtrcl();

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
                  <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;"><?php if(isset($_GET['id'])) { echo "Update Costing Details"; } else { echo "Add Costing Details" ;} ?></h3>
                </div>
                <!-- /.col-lg-12 -->
				      </div>
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
		            <span style="float:right;">
                  <a href="mngcosting.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
        				</span>
                <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                <?php if(isset($statusMsg)) { echo "<i style=color:#33D15B;>".$statusMsg."</i>"; } ?>
                <?php if(isset($msgStatus)) { echo "<i style=color:#33D15B;>".$msgStatus."</i>"; } ?>
                <?php if(isset($delmsg)) { echo "<i style=color:#b30101;>".$delmsg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
					<!-- Reject Section -->
        <?php
          if (isset($_GET['id']) && $row->approval_stage == 0) {
            $cstid = $_GET['id'];
            $fapqr = mysqli_query($con, "SELECT `rjct_rsn` FROM `tend_final_approval` WHERE `fmtype`='Costing' AND `fmid`='$cstid' ORDER BY `rjct_on` DESC limit 1");
			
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
            <div class="row">
              <div class="col-lg-6 col-lg-offset-3">
                <div class="form-group">
                  <label for="tndrnum">Tender Number</label>
                   
                  <input type="text" class="form-control" name="tndrnum" id="tndrnum" value="<?php
                 
                     if( !isset($_GET['id'])){
                     	 $id = $_GET['cid'];
                     	 //echo  $id;
                        $gettn = mysqli_query($con, "SELECT * FROM `tend_approve_tenders` WHERE `id`=".$id);
                        $fthtn = mysqli_fetch_object($gettn);
                       echo $fthtn->tend_num;
                     }
                     else{
                     	$gettn = mysqli_query($con, "SELECT * FROM `tend_costing` WHERE `id`=".$_GET['id']."");
                        $fthtn1 = mysqli_fetch_object($gettn);
                       echo $fthtn1->tndrnum;
                     }
                   ?>" readonly>
                </div>
              </div>
            </div>
            <!-- START OF TENDER DETAILS -->
            <fieldset style="margin-left: 10px;">
              <legend><h5><b style="color: #752c2c;">Tender Details:</b></h5></legend>
              <?php
                if (isset($_GET['id'])) {
                  $tndrdtls = mysqli_query($con, "SELECT x.*,y.*,z.*,a.*,b.`department`,c.`sname`,d.`organisation` FROM `tend_costing` x, `tend_techbid` y, `tend_approve_tenders` z, `tend_searching` a, `tend_department` b,`tend_state` c,`prj_organisation` d  WHERE  x.`tndrnum`=y.`tndrnum` AND x.`tndrnum`=z.`tend_num` AND x.`tndrnum`=a.`tndrnum` AND y.`tndorg`=b.id AND y.state=c.id AND y.bidcmpny=d.id AND x.`id`=".$_GET['id']."");
                  $fthdtls = mysqli_fetch_object($tndrdtls);
                } 
                else {
                     
                	$cstdtls = mysqli_query($con, "SELECT y.*,z.*,a.*,b.`department`,c.`sname`,d.`organisation` FROM `tend_techbid` y, `tend_approve_tenders` z, `tend_searching` a, `tend_department` b,`tend_state` c,`prj_organisation` d  WHERE z.`tend_num`=y.`tndrnum` AND z.`tend_num`=a.`tndrnum` AND y.`tndorg`=b.`id` AND y.`state`=c.`id` AND y.`bidcmpny`=d.`id` AND z.`id`=".$id);
                  $fthcst = mysqli_fetch_object($cstdtls);
                } 
              ?>
              <div class="col-lg-12">
                <div class="row">
                  <div class="col-lg-12">
                    <div class="form-group">
                      <label for="tndrname">Tender Name</label>
                      <textarea class="form-control" name="tndrname" id="tndrname" rows="3" placeholder="Name of The Tender" style="resize: none;" readonly><?php if (isset($_GET['id'])) {echo $fthdtls->tndrname;} else {echo $fthcst->tndrname; } ?></textarea>
                    </div>
                  </div>	
                </div>
                <div class="row">
                  <div class="col-lg-6">
				    <div class="form-group">
					<label for="client">Client Name</label>
					<input type="text" class="form-control" name="client" id="client" value="<?php if(isset($_GET['id'])) {echo $fthdtls->department;} else{ echo $fthcst->department;}?>"	placeholder="Client Name" readonly>
					</div>
				  </div>
				  <div class="col-lg-6">
				   <div class="form-group">
				    <label for="c_state">State Name </label>
				<input type="text" class="form-control" name="c_state" id="c_state" value="<?php if(isset($_GET['id'])) {echo $fthdtls->sname;} else{ echo $fthcst->sname; }
				        ?>" placeholder="State Name" readonly>
				   </div>
				  </div>
                </div>
              </div>
			  <div class="col-lg-12">
			    <div class="row">
				   <div class="col-lg-3">
				     <div class="form-group">
					   <label for="onsubdt">Submission Last Date (Online)</label>
                      <input type="text" name="onsubdt" id="onsubdt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $fthdtls->onlstdt;} else{ echo $fthcst->onlstdt; } ?>" placeholder="YYYY-MM-DD" readonly>
					 </div>
				   </div>
				   <div class="col-lg-3">
				     <div class="form-group">
					   <label for="offsubdt">Submission Last Date (Offline)</label>
                      <input type="text" name="offsubdt" id="offsubdt" class="form-control" value="<?php if(isset($_GET['id'])) {echo $fthdtls->offlstdt;} else { echo $fthcst->offlstdt; } ?>" placeholder="YYYY-MM-DD" readonly>
					 </div>
				   </div>
				   <div class="col-lg-3">
				    <div class="form-group">
					  <label for="bidder">Bidder Name</label>
					   <input type="text" class="form-control" name="bidder" id="bidder" value="<?php if(isset($_GET['id'])) {echo $fthdtls->organisation;} else {echo $fthcst->organisation;} ?>"  placeholder="Bidder Name" readonly>
					</div>
				   </div>
				   <div class="col-lg-3">
                    <div class="form-group">
                      <label for="cstengg">Costing Engineer</label>
                      <input type="text" name="cstengg" id="cstengg" class="form-control" value="<?php if(isset($_GET['id'])) {echo $row->fullname;} else {echo $_SESSION['ERP_SESS_FULLNAME'];} ?>" readonly>
                    </div>
                  </div>
				</div>
			  </div>
			  <div class="col-lg-12">
			    <div class="row">
				  <div class="col-lg-3">
				     <div class="form-group">
				    <label for="assigndt">Assign Date</label>
					
					<input type="text" class="form-control" name="assigndt" id="assigndt" value="<?php if(isset($_GET['id'])) {echo $fthdtls->assign_date;} else{echo $fthcst->assign_date;} ?>" placeholder="YYYY-MM-DD" readonly>
					</div>
				  </div>
				   <div class="col-lg-3">
				     <div class="form-group">
				    <label for="targetdt">Target Date</label>
					<input type="text" class="form-control" name="targetdt" id="targetdt" value="<?php if(isset($_GET['id'])) {echo $fthdtls->trgcst_date;} else{echo $fthcst->trgcst_date;} ?>" placeholder="YYYY-MM-DD" readonly>
					</div>
				  </div>
				   <div class="col-lg-3">
				     <div class="form-group">
				    <label for="cmplindt">Completion Date</label>
					<div class='input-group date' id='datetimepicker2'>
					<input type="text" class="form-control" name="cmplindt" id="cmplindt" value="<?php if(isset($_GET['id'])) {echo $fthdtls->cmplindt;} ?>"  onblur="sum()" placeholder="YYYY-MM-DD" required>
					<span class="input-group-addon">
					<span class="glyphicon glyphicon-calendar"></span>
					</span>
					</div>
					</div>
				  </div>
				   <div class="col-lg-3">
				     <div class="form-group">
				    <label for="ageing">Ageing</label>
					<input type="text" class="form-control" name="ageing" id="ageing" value="<?php if(isset($_GET['id'])) {echo $fthdtls->ageing;} ?>" placeholder="Ageing"  readonly>
					</div>
				  </div>
				</div>
			  </div>
			  
            </fieldset>	 

   <fieldset style="margin-left: 10px;">
			<legend><h5><b style="color: #752c2c;">Final Bid Price Per Unit</b></h5></legend>
			
		  
              <div class="col-lg-10">
                                    <div class="form-group">
                          <table class="table table-bordered">
                            <thead>
                              <tr style="color: #900c09;">
                                <th>Values</th>
  
                                  <th>Bid Value</th>
                                  <th>Actual Value</th>
                                  <th>Difference</th>
                                  <th>Difference In %</th>
                                  
                              </tr>
                            </thead>
                            <tbody>
                              <tr><td>Material value</td>
                        <td><span id="mbidv" class="mbidv tolbid"><?php if(isset($_GET['id'])){echo $fthdtls->checkv;} ?></span> </td>
                    <td><span id="mactv" class="mactv tol"><?php if(isset($_GET['id'])){echo $fthdtls->checkvlp;} ?></span></td>
                    <td><span id="mdfv" class="told"></span></td>
                    <td><span id="mdifp" class="mdifp"></span></td>
                    
                              </tr>
                              <tr>
                                <td>Work Value</td>
                                <td><span id="wbidv" class="wrk_sumw  tolbid"><?php if(isset($_GET['id'])) {echo $fthdtls->act_sumw;} ?></span></td>
                                <td><span id="wactv" class="wrktl_amt_sumw tol"><?php if(isset($_GET['id'])) {echo $fthdtls->totl_amt_sumw;} ?></span></td>
                                <td><span id="wdffvlue" class="told"></span></td>
                                <td><span id="wdifp"></span></td>
                              </tr>
                              <tr>
                                <td>Expence Value</td>
                                <td><span id="ebidv" class="exp_tol tolbid"><?php if(isset($_GET['id'])) {echo $fthdtls->amt_sume;} ?></span></td>
                                <td><span id="eactv" class="exp_amt_sume tol"><?php if(isset($_GET['id'])){echo $fthdtls->total_amt_sume;} ?></span></td>
                                <td><span id="edffvlue" class="told"></span></td>
                                <td><span id="edifp"></span></td>
                              </tr>
                                <tr>
                                  <td>Sum of values</td>
                                  <td> <span id="sumbidval" class="sumbidval"></span></td>
                                    <td><span id="sumactval" class="sumactval"></span></td>
                                      <td><span id="sumdifval" class="sumdifval"></span></td>
                                      <td></td>

                                </tr>
                                <tr>
                                  <td>Percentage</td>
                                  <td> <span ><input type="text"  id="proft" class="proft" name="proft" value="<?php if(isset($_GET['id'])){echo $fthdtls->proft;} ?>" autocomplete="off" ></span></td>
                                  <td></td>
                                  <td></td>
                                  <td></td>

                                </tr>
                                <tr>
                                  <td>Profit</td>
                                  <td><span id="profit" class="profit"></span></td>
                                  <td></td>
                                  <td></td>
                                  <td></td>
                                </tr>
                                <tr>
                                  <td>All Total</td>
                                  <td><span id="alltol" class="alltol"></span></td>
                                  <td></td>
                                  <td></td>
                                  <td></td>
                                </tr>


                            </tbody>
                          </table>


</div>
</div>
 <div class="col-lg-4">
            <label for="">Tender Value:</label>
            <span id="tndvalue" class="tndvalue"><?php if(isset($_GET['id'])) {echo $fthdtls->tndvle;} else{ echo $fthcst->tndvle; } ?></span>
</div>
<div class="col-lg-3">
    <label for="">Difference:</label>
    
    <span id="dffvlue" class="dffvlue"></span>
</div>
<div class="col-lg-3">
    <label for="">Difference In %:</label>
    <span id="difp" class="difp"></span>
  </div>

			</fieldset><br>
				<div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
      
                            <div class="panel-body">
                                <div class="panel-group" id="accordion">
								<!--Start Of Major Conderation Of Bid Documents  -->
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">Major Considerations/Extreme Scenarios Of Bid Documents</a>
                                            </h4>
                                        </div>
                                        <div id="collapseOne" class="panel-collapse collapse">
                                            <div class="panel-body">
                                               <fieldset><legend><h5><b style="color: #752c2c;">Major Considerations/Extreme Scenarios Of Bid Documents</b></h5></legend>
			   <div class="col-lg-12">
			     <div class="addMjrCn">
			     	  <div class="col-lg-12">	
				  <?php if (!isset($_GET['id'])) {  ?>
				
				  <div class="col-lg-3">
                    <div class="form-group">
                    	<label for="mjrcon">Points</label>
                      <input type="text" class="form-control" name="mjrcon[]" id="mjrcon" placeholder="Enter" autocomplete="off" >					
					</div>				
				  </div>
				  <div class="col-lg-3">
                    <div class="form-group">
                    	<label for="mjrconpg">Page No.</label>
                      <input type="text" class="form-control" name="mjrconpg[]" id="mjrconpg" placeholder="Enter Page No" autocomplete="off">					
					</div>				
				  </div>
				  <div class="col-lg-4">
                    <div class="form-group">
                    	<label for="upldmjrcon">Attachment</label>
                      <input type="file" class="form-control" name="upldmjrcon[]" id="upldmjrcon"  autocomplete="off">					
					</div>				
				  </div>
				  <?php } ?>
				  <div class="col-lg-1">
				    <div class="form-group">
					  <label>Add</label>
                      <div id="AddMj">
                        <a href="javascript:void(0)" class="btn btn-primary btn-xs AddMj" id="add">＋</a>
                      </div>
					</div>
				  </div>
				
			
                 <?php 
                          if (isset($_GET['id'])) {
                            $mjrqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_costing` x, `tend_costing_mngconbid` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                            
                            $count_mjr = mysqli_num_rows($mjrqry);
                            
                            if($count_mjr > 0) {
                              $x = 1;
                              while($gtmjr=mysqli_fetch_object($mjrqry)) {
                        ?>
				  
				 <div id="append" class="col-lg-12">
				   <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">

				    <div class="col-lg-3">
                    <div class="form-group">
                    	<label for="mjrcon">Points</label>
                      <input type="text" class="form-control" name="mjrcon[]" id="mjrcon" value="<?php echo $gtmjr->mjrcon; ?>" autocomplete="off">					
					</div>				
				  </div>
				  <div class="col-lg-3">
                    <div class="form-group">
                    	<label for="mjrconpg">Page No.</label>
                      <input type="text" class="form-control" name="mjrconpg[]" id="mjrconpg" value="<?php echo $gtmjr->mjrconpg; ?>"  autocomplete="off">					
					</div>				
				  </div>
				    <div class="col-lg-4">
                    <div class="form-group">
					<label for="upldmjrcon">Attachment</label>
					 <?php 
                        if (isset($_GET['id'])) {
                          if($gtmjr->upldmjrcon !='') { 
                      ?>
                        <input type="text" class="form-control" name="oldupldmjrcon[]" id="oldupldmjrcon" rows="2" value="<?php echo $gtmjr->upldmjrcon; ?>" readonly>
                      <input type="hidden" class="form-control" name="upldmjrcon_u[]" rows="2" value="<?php echo $gtmjr->upldmjrcon; ?>">
                      <?php } else { ?>
                        <input type="hidden" class="form-control" name="upldmjrcon_u[]" rows="2" value="">
                      <?php } } ?>
					
                      <input type="file" class="form-control" name="upldmjrcon[]" id="upldmjrcon"  autocomplete="off">					
					</div>				
				  </div>
				   
                 <button class="btn btn-danger btn-xs remove_mjcn" style="margin-top: 22px;"><strong>X</strong></button>
                </div>
                        <!-- // -->
                        <?php $x++; } } else { ?>
						<div id="append" class="col-lg-12">
				  
				    <div class="col-lg-4">
                    <div class="form-group">
                    	<label for="mjrcon">Points</label>
                      <input type="text" class="form-control" name="mjrcon[]" id="mjrcon" placeholder="Enter" autocomplete="off">					
					</div>				
				  </div>
				  <div class="col-lg-3">
                    <div class="form-group">
                    	<label for="mjrconpg">Page No.</label>
                      <input type="text" class="form-control" name="mjrconpg[]" id="mjrconpg" placeholder="Enter Page No" autocomplete="off">					
					</div>				
				  </div>
				   <div class="col-lg-4">
                    <div class="form-group">
                    	<label for="upldmjrcon">Attachment</label>
                      <input type="file" class="form-control" name="upldmjrcon[]" id="upldmjrcon"  autocomplete="off">					
					</div>				
				  </div>
				   
                 
                </div>
						  <?php } } ?>
					</div>	  
				 </div>
			   </div>
			</fieldset>
                                           </div>
										   <!--panel-body -->
                                        </div>
										<!-- panel-collapse collapse-->
                                    </div>
									   <!--class="panel panel-default" -->
				<!--End OF Major Conderation Of Bid Documents -->		
				
				<!--Start OF Allotement Contact -->					
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">Allotment Of contract</a>
                                            </h4>
                                        </div>
                                        <div id="collapseTwo" class="panel-collapse collapse">
                                            <div class="panel-body">
                                                <fieldset>
			<legend><h5><b style="color: #752c2c;">Allotment Of contract</b></h5></legend>
			<div class="col-lg-12">
			  <div class="addAltoCnt">
			  	 <div class="col-lg-12">
			   <?php if (!isset($_GET['id'])) {?>
			 
			   <div class="col-lg-4">
			     <div class="form-group">
			     	<label for="altcon">Award Details</label>
			<input type="text" class="form-control" name="altcon[]" id="altcon" placeholder="Allotement Of Contact" autocomplete="off" >
				  </div>
			    </div>
			   <?php } ?>
				<div class="col-lg-8">
                   <div class="form-group">
                      <label> Add</label>
                        <div id="AddAC">
                          <a href="javascript:void(0)" class="btn btn-primary btn-xs AddAC" id="add">＋</a>
                         </div>
                     </div>
                 </div>
				
				  <!-- Division for EDIT -->       
                        <?php 
                          if (isset($_GET['id'])) {
                            $altqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_costing` x, `tend_costing_altedcontact` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                            
                            $count_alt = mysqli_num_rows($altqry);
                            
                            if($count_alt > 0) {
                              $x = 1;
                              while($gtalt=mysqli_fetch_object($altqry)) {
                        ?>
                        <div id="append1" class="col-lg-12">
						 <div class="col-lg-4">
			             <div class="form-group">
			             	<label for="altcon">Award Details</label>
				          <input type="text" class="form-control" name="altcon[]" id="altcon" value="<?php echo $gtalt->altcon; ?>" autocomplete="off">
				         </div>
			            </div>
                          <button class="btn btn-danger btn-xs remove_altofcn" style="margin-top: 22px;"><strong>X</strong></button>
                        </div>
                        <!-- // -->
                        <?php $x++; } } else { ?>
						<div id="append1" class="col-lg-12">
						 <div class="col-lg-4">
			             <div class="form-group">
			             	<label for="altcon">Award Details</label>
				          <input type="text" class="form-control" name="altcon[]" id="altcon"  placeholder="Allotement Of Contact" autocomplete="off">
				         </div>
			            </div>
                          
                        </div>
						
						  <?php } } ?>
		
				  </div>
			   </div>
			</div>
			
			</fieldset>
                                            </div>
										   <!--panel-body -->
                                        </div>
										<!-- panel-collapse collapse-->
                                    </div>
									   <!--class="panel panel-default" -->
									   								
                                
			<!--End OF Allotement Contact -->						
					<!--Start OF Vendors -->				
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseThree">Vendors Contacted</a>
                                            </h4>
                                        </div>
                                        <div id="collapseThree" class="panel-collapse collapse">
                                            <div class="panel-body">
                                                		  <fieldset>
		   <legend><h5><b style="color: #752c2c;">Vendors Contacted:</b></h5></legend>
		   
		     <div class="col-lg-12">
                      <div class="addVendCon">
					    <div class="col-lg-12">	
                        <?php if (!isset($_GET['id'])) {?>
                       
                          <div class="col-lg-3">
                            <div class="form-group">
                              <label for="vendcont">Category</label>
                              <input type="text" class="form-control" name="vendcont[]" id="vendcont" placeholder="Enter The Category" autocomplete="off">
                            </div>
                          </div>
						  <div class="col-lg-3">
                            <div class="form-group">
                              <label for="vendcgry">Vendors</label>
                              <input type="text" class="form-control" name="vendcgry[]" id="vendcgry" placeholder="Enter Vendors" autocomplete="off" >
                            </div>
                          </div>
						  <div class="col-lg-4">
						    <div class="form-group">
							 <label for="uplodevnd">Attachment</label>
							 <input type="file" class="form-control" name="uplodevnd[]" id="uplodevnd" autocomplete="off" >
						     </div>
						  </div>
						   <?php } ?>
                          <div class="col-lg-2">
                            <div class="form-group">
                              <label>Add More</label>
                              <div id="AddVC">
                                <a href="javascript:void(0)" class="btn btn-primary btn-xs AddVC" id="add">＋</a>
                              </div>
                            </div>
                          </div>
                      
                        <!-- Division for EDIT -->       
                        <?php 
                          if (isset($_GET['id'])) {
                            $vndrqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_costing` x, `tend_costing_vendors` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                            
                            $count_vndrs = mysqli_num_rows($vndrqry);
                            
                            if($count_vndrs > 0) {
                              $x = 1;
                              while($gtvndr=mysqli_fetch_object($vndrqry)) {
                        ?>
                        <div id="append2" class="col-lg-12">
                        
                           <div class="col-lg-3">
                            <div class="form-group">
                              <label for="vendcont">Category</label>
                              <input type="text" class="form-control" name="vendcont[]" id="vendcont"  value="<?php echo $gtvndr->vendcont; ?>"  autocomplete="off">
                            </div>
                          </div>
						  <div class="col-lg-3">
                            <div class="form-group">
                              <label for="vendcgry">Vendors</label>
                              <input type="text" class="form-control" name="vendcgry[]" id="vendcgry"  value="<?php echo $gtvndr->vendcgry; ?>"  autocomplete="off">
                            </div>
                          </div>
				  <div class="col-lg-4">
					 <div class="form-group">
					 <?php 
                        if (isset($_GET['id'])) {
                          if($gtvndr->uplodevnd !='') { 
                      ?>
                        <input type="text" class="form-control" name="olduplodevnd[]" id="olduplodevnd" rows="2" value="<?php echo $gtvndr->uplodevnd; ?>" readonly>
                       <input type="hidden" class="form-control" name="uplodevnd_u[]" rows="2" value="<?php echo $gtvndr->uplodevnd; ?>">
                      <?php } else { ?>
                        <input type="hidden" class="form-control" name="uplodevnd_u[]" rows="2" value="">
                      <?php } } ?>
							
							 <input type="file" class="form-control" name="uplodevnd[]" id="uplodevnd" autocomplete="off">
						     </div>
						  </div>
                          <button class="btn btn-danger btn-xs remove_vndcn" style="margin-top: 5px;"><strong>X</strong></button>
                        </div>
                        <!-- // -->
                        <?php $x++; } } else {?>
						
						 <div id="append2" class="col-lg-12">
                          
                           <div class="col-lg-3">
                            <div class="form-group">
                              <label for="vendcont">Name</label>
                              <input type="text" class="form-control" name="vendcont[]" id="vendcont" placeholder="Enter The Name" value=""  autocomplete="off">
                            </div>
                          </div>
						  <div class="col-lg-3">
                            <div class="form-group">
                              <label for="vendcgry">Vendors</label>
                              <input type="text" class="form-control" name="vendcgry[]" id="vendcgry" placeholder="Enter Vendors" value=""  autocomplete="off">
                            </div>
                          </div>
						  <div class="col-lg-4">
						    <div class="form-group">
							 <label for="uplodevnd">Attachment</label>
							 <input type="file" class="form-control" name="uplodevnd[]" id="uplodevnd" autocomplete="off">
						     </div>
						  </div>
                        </div>
						  <?php } } ?>
						   </div>
                      </div>
                    </div>
		  </fieldset>
                                          </div>
										   <!--panel-body -->
                                        </div>
										<!-- panel-collapse collapse-->
                                    </div>
									   <!--class="panel panel-default" -->
	  <!--End OF Vendors -->
			<!--Start OF Payment Terms -->
									 <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseFour">Payment Terms</a>
                                            </h4>
                                        </div>
                                        <div id="collapseFour" class="panel-collapse collapse">
                                            <div class="panel-body">
          <fieldset>
		    <legend><h5><b style="color: #752c2c;">Payment Terms:</b></h5></legend>
		   
		   <div class="col-lg-12">
		    <div class="col-lg-4">
		     <div class="form-group">
		      <label for="tendvlu">Tender Value</label>
		      <input type="text" class="form-control" name="tendvlu" id="tendvlu" placeholder="Tender Value" value="<?php if(isset($_GET['id'])) {echo $fthdtls->tndvle;} else{ echo $fthcst->tndvle; } ?>" readonly>
		   
		     </div>
		    </div>
			
		   <div class="col-lg-8">
		    <div class="addPayment">
		    	<div class="col-lg-12">
			<?php if (!isset($_GET['id'])) {?>
				
			 <div class="col-lg-6">
			  <div class="form-group">
			   <label for="paymnt">Terms</label>
			   <input type="text" class="form-control" name="paymnt[]" id="paymnt" placeholder="Payment Terms">
			  </div>
			 </div>
			<?php } ?>
			 <div class="col-lg-2">
                <div class="form-group">
                   <label>Add More</label>
                     <div id="AddPT">
                       <a href="javascript:void(0)" class="btn btn-primary btn-xs AddPT" id="add">＋</a>
                      </div>
                 </div>
			 </div>
			
			  <!-- Division for EDIT -->       
                        <?php 
                          if (isset($_GET['id'])) {
                            $payqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_costing` x, `tend_costing_payterm` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                            
                            $count_paymt = mysqli_num_rows($payqry);
                            
                            if($count_paymt > 0) {
                              $x = 1;
                              while($gtpaymt=mysqli_fetch_object($payqry)) {
                        ?>
                        <div id="append3" class="col-lg-12">
                          <div class="col-lg-6">
                            <div class="form-group">
							<label for="paymnt">Terms</label>
                            <input type="text" class="form-control" name="paymnt[]" id="paymnt" value="<?php echo $gtpaymt->paymnt; ?>">
                            </div>
                          </div>
                          <button class="btn btn-danger btn-xs remove_payment" style="margin-top: 22px;"><strong>X</strong></button>
                        </div>
                        <!-- // -->
                        <?php $x++; } } else { ?>
						 <div id="append3" class="col-lg-12">
                          <div class="col-lg-6">
                            <div class="form-group">
							<label for="paymnt">Terms</label>
                            <input type="text" class="form-control" name="paymnt[]" id="paymnt" placeholder="Payment Terms">
                            </div>
                          </div>
                        </div>
						  <?php } } ?>
						   </div>
		       </div>
		    </div>
		  </div>
		  
		  </fieldset>
                                          </div>
										   <!--panel-body -->
                                        </div>
										<!-- panel-collapse collapse-->
                                    </div>
									   <!--class="panel panel-default" -->
									
	<!--End OF Payment Terms -->
										<!--Start Of Price Bid Items -->
									 <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseSix">Price Bid Items</a>
                                            </h4>
                                        </div>
                                        <div id="collapseSix" class="panel-collapse collapse ">
                                            <div class="panel-body">
           <fieldset>
		     <legend><h5><b style="color: #752c2c;">Price Bid Items:</b></h5></legend>
			      <div class="row">
				        <div class="col-lg-1" style="padding-left: 40px; padding-top: 15px;">
                      <div class="form-group">
                        <label>Add More</label>
                        <div>
                          <button type="button" class="btn btn-primary" id="addPbi"><strong>+</strong></button>
                        </div>
                      </div>
                 </div>
                 <input type="hidden" name="checkv" id="checkv" class="form-control checkv" value="<?php if(isset($_GET['id'])) {echo $fthdtls->checkv;} ?>">
                  <input type="hidden" name="checkvlp" id="checkvlp" class="form-control checkvlp" value="<?php if(isset($_GET['id'])) {echo $fthdtls->checkvlp;} ?>">
                    <div id="addPriceBid" class="col-lg-12">
                        <div class="panel panel-default">
                            
                            <!-- /.panel-heading -->
                            <div class="panel-body">
							
							<div id="newAdd">
								 <?php if (!isset($_GET['id'])) { ?>
                                <div style="overflow-X:auto;">
								<input type="hidden" name="apnd[]" id="apnd" value="1">
								<input type="checkbox" id="chkbx" name="chkbx" class="check" value="1">
                                  <table id="pricebidi" class="table table-striped table-bordered table-hover" style="width:100%;">
                                       
										
										 <thead>
                                            <tr >
                                              <th>Particulars</th>
                                               <th>Specific</th>
                                               <th>Quantity</th>
								               <th>UOM</th>
                                               <th>Rate</th>
								               <th>Amount</th>
                                               <th>GST %</th>
								               <th>GST Amt</th>
                                               <th>Total Amt</th>
                                               <th>Make</th>
								               <th>LPP</th>
								               <th>Total Amount</th>
								               <th>Date</th>
								                <th>Party</th>
								               <th>Project</th>
											   <th style="text-align: center;"><i class="fa fa-gear" style="font-size:24px"></i></th>
                                            </tr>
                                        </thead>
                               <tbody>
                                   <tr id="pb_id">
											
                                 <td><select class="form-control ptclar" name="ptclar1[]" id="ptclar" style="width: 150px;"  required>
												
                                        <option value="">--Select Materials--</option>
										<?php
										$pmatlqry = "SELECT * FROM prj_material WHERE status ='1' ORDER BY material_name ASC";
										$fetcpmatril = mysqli_query($con, $pmatlqry);
										while($getpmatrial = mysqli_fetch_object($fetcpmatril)) 
										{ 
									echo '<option value ="'. $getpmatrial->id . '" >' . $getpmatrial->material_name .'</option>'; 
									}
									?>

                                </select>
                               <!--  <script type="text/javascript">
                                  $(document).ready(function () {
                                  $('#ptclar').selectize({
                                   sortField: 'text'
                                    });
                                  });
                              </script> -->
                            </td>
                                 <td><input type="text" class="form-control" name="specificp1[]" id="specificp" placeholder="Specific" autocomplete="off" style="width: 75px;"></td>
                                 <td><input type="text" class="form-control" name="qnty1[]" id="qnty" placeholder="Quantity" autocomplete="off" style="width: 75px;" onkeyup ="getPbi();" ></td>
                               <td><input type="text" class="form-control" name="uom1[]" id="uom" placeholder="UOM" autocomplete="off" style="width: 75px;" ></td>
                                <td>
								<div class="input-group">
                                    <input type="text" name="rate1[]" id="rate" class="form-control" placeholder="Rate" autocomplete="off" style="width: 75px;" onkeyup ="getPbi();">
									<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
									</div>
                                </td>
                                <td><input type="text" class="form-control amunt1" name="amount1[]" id="amount" placeholder="Amount" autocomplete="off" style="width: 75px;" readonly></td>
                                <td>
                                  
                                   <select name="gst1[]" id="gst" class="form-control"  style="width: 90px;" onchange ="getPbi();">
								  <option value="">--Select--</option>
								  <option value="5">5</option>
								  <option value="12">12</option>
								  <option value="18">18</option>
								  <option value="28">28</option> </select>
                                   
                                  
                                </td>
                               <td><input type="text" class="form-control gst_amnt1" name="gst_amt1[]" id="gst_amt" placeholder="GST Amt" autocomplete="off" style="width: 75px;" onkeyup ="getPbi();" readonly></td>
							   <td>
                                  <div class="input-group">
                                    
                                    <input type="text" class="form-control totl_amt1" name="t_amt1[]" id="t_amt" autocomplete="off" style="width: 75px;"  readonly>
									<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                 </div>
                                </td>
								 <td><input type="text" class="form-control" name="make1[]" id="make" placeholder="Make" autocomplete="off" style="width: 75px;" ></td>
								<td><input type="hidden" name="lppdbval1[]" class="lppdbval" id="lppdbval">
									<input type="text" class="form-control" name="lpp1[]" id="lpp" placeholder="Lpp" autocomplete="off" style="width: 75px;" onkeyup ="getPbi();" readonly></td>
								<td><input type="text" class="form-control lpp_totl1" name="totala1[]" id="totala" placeholder="Total Amt" autocomplete="off" style="width: 75px;" readonly></td>
								<td><input type="text" class="form-control" name="date1[]" id="date" placeholder="Date" autocomplete="off" style="width: 95px;" readonly></td>
								<td><input type="text" class="form-control" name="party1[]" id="party" placeholder="Party" autocomplete="off" style="width: 75px;" readonly></td>
								<td><!-- <input type="text" class="form-control" name="project1[]" id="project" placeholder="Project" autocomplete="off" style="width: 75px;"> -->
									<select class="form-control project" name="project1[]" id="project" style="width: 150px;">
												
                                        <option value="">--Select Project--</option>
										<?php
										$prjqry = "SELECT `id`,`pname` FROM prj_project WHERE status ='1' ORDER BY pname ASC";
										$fetcprj = mysqli_query($con, $prjqry);
										while($getprj = mysqli_fetch_object($fetcprj)) 
										{ 
									echo '<option value ="'. $getprj->id . '" >' . $getprj->pname .'</option>'; 
									}
									?>	
                                </select>

								</td>
								<td> <div class="form-group">
                                 
                                  <div>
                                    <button type="button" class="btn btn-primary btn-xs" id="addP"><strong>+</strong></button>
                                  </div>
                                </div> </td>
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
                           $gtstgqr = mysqli_query($con, "SELECT DISTINCT y.`apnd_id` FROM `tend_costing_pricebidi` y, `tend_costing` x WHERE x.`unique_code` = y.`unq_code` AND x.`id`='$id' group by y.`apnd_id`");
                    $cnt_rows = mysqli_num_rows($gtstgqr);
                     //echo $cnt_rows;
					
                    if ($cnt_rows > 0) {
                        $x = 1;
                      $z =60;
					   $dslctyp= 200;
                      while ($fthpbi = mysqli_fetch_object($gtstgqr)) {
						  ?> 
						<div id="append4">
						   <div style="overflow-X:auto;">
								<input type="hidden" name="apnd[]" id="apnd" value="<?php echo $x;?>" >
								<?php
								$chekv= mysqli_query($con,"SELECT x.`checkedvalue` FROM `tend_costing` x  WHERE  x.`id`='$id'");
	                        $getrow = mysqli_fetch_object($chekv);
	                        $checkvalue=$getrow->checkedvalue;
								?>
								<input type="checkbox" id="chkbx" name="chkbx" value="<?php echo $x;?>" <?php if($checkvalue==$x){ echo 'checked';} ?> class="check">
								

						   <table id="pricebidi<?php echo $z; ?>" data-id="<?php echo $z; ?>" class="table table-striped table-bordered table-hover" style="width:100%;">

								<thead>
                                            <tr>
                                              <th>Particulars</th>
                                               <th>Specific</th>
                                               <th>Quantity</th>
								               <th>UOM</th>
                                               <th>Rate</th>
								               <th>Amount</th>
                                               <th>GST %</th>
								               <th>GST Amt</th>
                                               <th>Total Amt</th>
                                               <th>Make</th>
								               <th>LPP</th>
								               <th>Total Amount</th>
								               <th>Date</th>
								                <th>Party</th>
								               <th>Project</th>
											   <th style="text-align: center;"><i class="fa fa-gear" style="font-size:24px"></i></th>
                                            </tr>
                                     </thead>			
						 <?php 
						  
                 $apndstg = $fthpbi->apnd_id;           
                  $gtstgqr1 = mysqli_query($con, "SELECT x.*,z.`id` as mid,z.`material_name` FROM `tend_costing_pricebidi` x, `prj_material` z ,`tend_costing` a WHERE x.`apnd_id`='$apndstg' AND x.`ptclar` = z.`id` AND a.`unique_code` =x.`unq_code` AND a.`id`=".$id);
                          $c = 1;

                         

                                $ttlapnd = mysqli_num_rows($gtstgqr1);
                               
                                if ($ttlapnd > 0) {
                                  while ($fthvpbi = mysqli_fetch_object($gtstgqr1)){
									
							 ?>
							  
                             <tbody>
							     <tr id="pb_id" data-id="<?php echo $x; ?>">
											
                                    <td><select class="form-control ptclar" name="ptclar<?php echo $x; ?>[]" id="ptclar<?php echo $dslctyp; ?>" style="width: 150px;">
								<?php  echo "<option value='" . $fthvpbi->mid."'>" . $fthvpbi->material_name."</option>";?>	
                                        <option value="">--Select Materials--</option>
										<?php
										$pmatlqry = "SELECT * FROM prj_material WHERE status ='1' ORDER BY material_name ASC";
										$fetcpmatril = mysqli_query($con, $pmatlqry);
										while($getpmatrial = mysqli_fetch_object($fetcpmatril)) 
										{ 
									echo '<option value ="'. $getpmatrial->id . '" >' . $getpmatrial->material_name .'</option>'; 
									}
									?>
<?php if(isset($_GET['id'])){ ?>

 	<script type="text/javascript">
  
          $('#ptclar<?php echo $dslctyp; ?>').selectize({
            sortField: 'text'
            });
      
	
 </script>

<?php } ?>	

		<?php $dslctyp++; ?>				
										
										
                                </select></td>
                                 <td><input type="text" class="form-control" name="specificp<?php echo $x; ?>[]" id="specificp" placeholder="Specific" autocomplete="off" value="<?php echo $fthvpbi->specificp; ?>"  style="width: 75px;"></td>
                                 <td><input type="text" class="form-control" name="qnty<?php echo $x; ?>[]" id="qnty" placeholder="Quantity" autocomplete="off" style="width: 75px;" value="<?php echo $fthvpbi->qnty; ?>" onkeyup ="getPbie(<?php echo $x; ?>);" ></td>
                               <td><input type="text" class="form-control" name="uom<?php echo $x; ?>[]" id="uom" placeholder="UOM" autocomplete="off" style="width: 75px;" value="<?php echo $fthvpbi->uom; ?>" ></td>
                                <td>
								<div class="input-group">
                                    <input type="text" name="rate<?php echo $x; ?>[]" id="rate" class="form-control" placeholder="Rate" autocomplete="off" style="width: 75px;" value="<?php echo $fthvpbi->rate; ?>" onkeyup ="getPbie(<?php echo $x; ?>);">
									<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
								</div>
                                </td>
                                <td><input type="text" class="form-control amunt<?php echo $x; ?>" name="amount<?php echo $x; ?>[]" id="amount" placeholder="Amount" autocomplete="off" style="width: 100px;" value="<?php echo $fthvpbi->amount; ?>"  onkeyup ="getPbie(<?php echo $x; ?>);" readonly></td>
                                <td>
                                  
                        <select name="gst<?php echo $x; ?>[]" id="gst" class="form-control"  style="width: 90px;" onchange="getPbie(<?php echo $x; ?>);">
						<?php  echo "<option value='" . $fthvpbi->gst."'>" . $fthvpbi->gst."</option>";?>
								  <option value="">--Select--</option>
								  <option value="5">5</option>
								  <option value="12">12</option>
								  <option value="18">18</option>
								  <option value="28">28</option> </select>
                                   
                                 
                                </td>
                               <td><input type="text" class="form-control gst_amnt<?php echo $x; ?>" name="gst_amt<?php echo $x; ?>[]" id="gst_amt" placeholder="GST Amt" autocomplete="off" style="width: 75px;" value="<?php echo $fthvpbi->gst_amt; ?>"   onkeyup ="getPbie(<?php echo $x; ?>);" readonly></td>
							   <td>
                                  <div class="input-group">
                                    
                                    <input type="text" class="form-control totl_amt<?php echo $x; ?>" name="t_amt<?php echo $x; ?>[]" id="t_amt" autocomplete="off" style="width: 75px;" value="<?php echo $fthvpbi->t_amt; ?>"  readonly>
									<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                 </div>
                                </td>
								 <td><input type="text" class="form-control" name="make<?php echo $x; ?>[]" id="make" placeholder="Make" autocomplete="off" value="<?php echo $fthvpbi->make; ?>" style="width: 75px;" ></td>
								<td>
									<input type="text" class="form-control" name="lpp<?php echo $x; ?>[]" id="lpp" placeholder="Lpp" autocomplete="off" style="width: 75px;" value="<?php echo $fthvpbi->lpp; ?>" onkeyup ="getPbie(<?php echo $x; ?>);" readonly></td>
								<td><input type="text" class="form-control lpp_totl<?php echo $x; ?>" name="totala<?php echo $x; ?>[]" id="totala" placeholder="Total Amt" autocomplete="off" style="width: 75px;" value="<?php echo $fthvpbi->totala; ?>" readonly></td>
								<td><input type="text" class="form-control" name="date<?php echo $x; ?>[]" id="date" placeholder="Date" autocomplete="off" style="width: 95px;" value="<?php echo $fthvpbi->date; ?>" readonly></td>
								<td><input type="text" class="form-control" name="party<?php echo $x; ?>[]" id="party" placeholder="Party" autocomplete="off" style="width: 75px;" value="<?php echo $fthvpbi->party; ?>" readonly></td>
								<td><!-- <input type="text" class="form-control" name="project<?php //echo $x; ?>[]" id="project" placeholder="Project" autocomplete="off" style="width: 75px;" value="<?php //echo $fthvpbi->project; ?>"> -->
									<select class="form-control project" name="project<?php echo $x; ?>[]" id="project" style="width: 150px;">
											
											<?php

                                          $prjnam = $fthvpbi->project;
                      $prjqr = mysqli_query($con, "SELECT `id`,`pname` FROM `prj_project` WHERE `status`='1' AND `id`='$prjnam' ORDER BY pname ASC");
                      $getprju = mysqli_fetch_object($prjqr);
                      echo "<option value='".$getprju->id."'>".$getprju->pname."</option>"
                                   ?>

                                        <option value="">--Select Project--</option>
										<?php
										$prjqry = "SELECT `id`,`pname` FROM prj_project WHERE status ='1' ORDER BY pname ASC";
										$fetcprj = mysqli_query($con, $prjqry);
										while($getprj = mysqli_fetch_object($fetcprj)) 
										{ 
									echo '<option value ="'. $getprj->id . '" >' . $getprj->pname .'</option>'; 
									}
									?>
										
										
                                </select>
									
								</td>
						<?php if ($c > 1) { ?>
							<td><button type="button" class="btn btn-danger btn-xs" id="rmv_bpi" data-id="<?php echo $x; ?>" data-pid="<?php echo $z; ?>"><strong>X</strong></button></td>

                                 <?php } else{ ?>

							<td>
									
								<div class="form-group">
                                  <div>
                                    <button type="button" class="btn btn-primary btn-xs asd" id="addP<?php echo $z; ?>" data-id="<?php echo $x; ?>" data-pid="<?php echo $z; ?>"><strong>+</strong></button>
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
                            
						  
                 $apndstg1 = $fthpbi->apnd_id;           
                  $gtstgqr2 = mysqli_query($con, "SELECT x.*  FROM `tend_costing_pbitotal` x,`tend_costing` a WHERE x.`apnd`='$apndstg1' AND a.`unique_code` =x.`unq_code` AND a.`id`=".$id);	
                          $at = 1;
                      
                                  while ($fthtolv = mysqli_fetch_object($gtstgqr2)){
									 
							 ?>
                                       			
                               <table class="table table-striped table-bordered table-hover table-responsive">   
                                  
                              <tr>
                                <th colspan="4" style="color: #af230cf2; width: 10%;">Total</th>
								 
							
                                <th  style="color: #af230cf2;">
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control amt_sum_tol<?php echo $x; ?>" name="amt_sum_tol<?php echo $x; ?>[]" id="amt_sum_tol" placeholder="Sum Of Amount" value="<?php echo $fthtolv->amt_sum_tol; ?>"  readonly>
                                   
                                  </div>
                                </th>
                              

								<th colspan="2" style="color: #af230cf2;">
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control gst_sum_tol<?php echo $x; ?>" name="gst_sum_tol<?php echo $x; ?>[]" id="gst_sum_tol" placeholder="Sum Of GST% Amount" value="<?php echo $fthtolv->gst_sum_tol; ?>" readonly>
                                  </div>
                                </th>
								<th colspan="2" style="color: #af230cf2;">
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control tl_sum_tol<?php echo $x; ?>" name="tl_sum_tol<?php echo $x; ?>[]" id="tl_sum_tol" placeholder="Sum Of Total Amount" value="<?php echo $fthtolv->tl_sum_tol; ?>" readonly>
                                  </div>
                                </th>
								
								<th colspan="2" style="color: #af230cf2;">
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control lpp_sum_tol<?php echo $x; ?>" name="lpp_sum_tol<?php echo $x; ?>[]" id="lpp_sum_tol" placeholder=" Sum Of Lpp Total Amount" value="<?php echo $fthtolv->lpp_sum_tol; ?>" readonly>
                                  </div>
                                </th>
                               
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
                                <th style="color: #af230cf2; width: 10%;">Total</th>
								 
                                <th style="color: #af230cf2;">
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control amt_sum_tol1" name="amt_sum_tol1[]" id="amt_sum_tol" placeholder="Sum Of Amount"  readonly>
                                   
                                  </div>
                                </th>
								<th style="color: #af230cf2;">
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control gst_sum_tol1" name="gst_sum_tol1[]" id="gst_sum_tol" placeholder="Sum Of GST% Amount " readonly>
                                  </div>
                                </th>
								<th style="color: #af230cf2;">
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control tl_sum_tol1" name="tl_sum_tol1[]" id="tl_sum_tol" placeholder="Sum Of Total Amount"   readonly>
                                  </div>
                                </th>
								
								<th style="color: #af230cf2;">
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control lpp_sum_tol1" name="lpp_sum_tol1[]" id="lpp_sum_tol" placeholder=" Sum Of Lpp Total Amount" readonly>
                                  </div>
                                </th>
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
										   <!--panel-body -->
                                        </div>
										<!-- panel-collapse collapse-->
                                    </div>
									   <!--class="panel panel-default" -->
									

										<!--End OF Price Bid Items -->
									
	<!--START OF Work -->

									 <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseSeven">Work</a>
                                            </h4>
                                        </div>
                                        <div id="collapseSeven" class="panel-collapse collapse ">
                                            <div class="panel-body">
            <fieldset>
          <legend><h5><b style="color: #752c2c;">Work:</b></h5></legend>
		           <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                  
                            <div class="panel-body">
							<div class="WorkApp" style="overflow-X:auto;">
                                    <table id="work" class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>Particulars</th>
                                                <th>Quantity</th>
                                                <th>UOM</th>
                                                <th>Rate</th>
												<th>Amount</th>
												<th>GST%</th>
												<th>GST Amt</th>
												<th>Total Amt</th>
												<th>Actual</th>
												<th>Total Amt</th>
											   <th style="text-align: center;"><i class="fa fa-gear" style="font-size:24px"></i></th>
												
                                            </tr>
                                        </thead>
                                        <tbody>
											<?php if (!isset($_GET['id'])) { ?>
                                            <tr>
                                 <td><input type="text" class="form-control" name="ptclar_w[]" id="ptclar_w" placeholder="Particulars" style="width: 100px" autocomplete="off"></td>
                            <td><input type="text" style="width: 75px" class="form-control" name="qntyw[]" id="qntyw" placeholder="Quantity" autocomplete="off" onkeyup="getWork();" ></td>
                            <td><input type="text" class="form-control" name="uomw[]" id="uomw" placeholder="UMO" style="width: 75px" autocomplete="off"  ></td>
                             <td> <div class="input-group">
                              
                              <input type="text" name="ratew[]" id="ratew" class="form-control" placeholder="Rate" style="width: 75px" autocomplete="off" onkeyup="getWork();">
							  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                               </div> </td>
							<td><input type="text" class="form-control amt" name="amountw[]" id="amountw" placeholder="Amt" style="width: 80px" autocomplete="off" readonly></td>
							<td>
							<select name="gstw[]" id="gstw" class="form-control" style="width: 90px;" onchange="getWork();">
							<option value="">--Select--</option>
							<option value="5">5</option>
							<option value="12">12</option>
							<option value="18">18</option> 
							<option value="28">28</option> 
							</select>
							</td>
							  <td><input type="text" class="form-control gstamt" name="gst_amtw[]" id="gst_amtw" placeholder="GST Amt" style="width: 75px" autocomplete="off" onkeyup="getWork();" readonly></td>
							  <td><input type="text" class="form-control actamw" name="totalw[]" id="totalw" placeholder="Total Amt" style="width: 75px" autocomplete="off" readonly></td>
								  <td><input type="text" class="form-control" name="act[]" id="act" placeholder="Actual" style="width: 75px" autocomplete="off" onkeyup="getWork();" ></td>
								  <td> <div class="input-group">
                                   
                            <input type="text" class="form-control t_amnt_act" name="t_amtw[]" id="t_amtw" placeholder="Total Amount" style="width: 90px" autocomplete="off" readonly>
							<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            </div> 
							</td>
							
								  <td> <div class="form-group">
                                  <div>
                                    <button type="button" class="btn btn-primary btn-xs" id="addWork"><strong>+</strong></button>
                                  </div>
                                </div> </td>
							 
                                            </tr>
                                            
                                           <?php } ?> 
                                       
							
                                <?php
								if(isset($_GET['id'])){
                          $workqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_costing` x, `tend_costing_work` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                          
                          $cnt_work = mysqli_num_rows($workqry);
                          
                          if($cnt_work > 0) {
                            $x = 0;
                            while($gtwork = mysqli_fetch_object($workqry)) {
                              $x++;
                              ?>
							  
							  		
                                <tr>
											
                                 <td><input type="text" class="form-control" name="ptclar_w[]" id="ptclar_w" placeholder="Particulars" value= "<?php echo $gtwork->ptclar_w; ?>" style="width: 100px" autocomplete="off" ></td>
                            <td><input type="text" style="width: 75px" class="form-control" name="qntyw[]" id="qntyw" placeholder="Quantity" value= "<?php echo $gtwork->qntyw; ?>" autocomplete="off" onkeyup="getWork();" ></td>
                            <td><input type="text" class="form-control" name="uomw[]" id="uomw" placeholder="UMO" style="width: 75px" value= "<?php echo $gtwork->uomw; ?>" autocomplete="off"  ></td>
                             <td> <div class="input-group">
                              
                              <input type="text" name="ratew[]" id="ratew" class="form-control" placeholder="Rate" style="width: 75px" value= "<?php echo $gtwork->ratew; ?>" autocomplete="off" onkeyup="getWork();">
							  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                               </div> </td>
							<td><input type="text" class="form-control amt" name="amountw[]" id="amountw" placeholder="Amt" style="width: 80px" value= "<?php echo $gtwork->amountw; ?>" autocomplete="off" readonly></td>
							<td>
							<select name="gstw[]" id="gstw" class="form-control" style="width: 90px;" onchange="getWork();">
							<?php  echo "<option value='" . $gtwork->gstw."'>" . $gtwork->gstw."</option>";?>
							<option value="">--Select--</option>
							<option value="5">5</option>
							<option value="12">12</option>
							<option value="18">18</option> 
							<option value="28">28</option> 
							</select>
							</td>
							  <td><input type="text" class="form-control gstamt" name="gst_amtw[]" id="gst_amtw" placeholder="GST Amt" value= "<?php echo $gtwork->gst_amtw; ?>" style="width: 75px" autocomplete="off" onkeyup="getWork();" readonly></td>
							  <td><input type="text" class="form-control actamw" name="totalw[]" id="totalw" value= "<?php echo $gtwork->totalw; ?>" placeholder="Total Amt" style="width: 75px" autocomplete="off" readonly></td>
								  <td><input type="text" class="form-control " name="act[]" id="act" placeholder="Actual" value= "<?php echo $gtwork->act; ?>" style="width: 75px" autocomplete="off" onkeyup= "getWork();" ></td>
								  <td> <div class="input-group">
                                   
                            <input type="text" class="form-control t_amnt_act" name="t_amtw[]" id="t_amtw" placeholder="Total Amount" value= "<?php echo $gtwork->t_amtw; ?>" style="width: 90px" autocomplete="off" readonly>
							<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            </div> 
							</td>
							
							<?php if ($x > 1) { ?>
							<td><button class="btn btn-danger btn-xs" id="remove_work" style="margin-left: 5px;"><strong>X</strong></button></td>
							<?php } else {  ?>
							<td> <div class="form-group">
                                  <div>
                                    <button type="button" class="btn btn-primary btn-xs" id="addWork"><strong>+</strong></button>
                                  </div>
                                </div> </td>
							
							<?php } ?>
                                            </tr>
							<?php } } else{ ?>
                                     <tr>
                                 <td><input type="text" class="form-control" name="ptclar_w[]" id="ptclar_w" placeholder="Particulars" style="width: 100px" autocomplete="off"></td>
                            <td><input type="text" style="width: 75px" class="form-control" name="qntyw[]" id="qntyw" placeholder="Quantity" autocomplete="off" onkeyup="getWork();" ></td>
                            <td><input type="text" class="form-control" name="uomw[]" id="uomw" placeholder="UMO" style="width: 75px" autocomplete="off"  ></td>
                             <td> <div class="input-group">
                              
                              <input type="text" name="ratew[]" id="ratew" class="form-control" placeholder="Rate" style="width: 75px" autocomplete="off" onkeyup="getWork();">
							  <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                               </div> </td>
							<td><input type="text" class="form-control amt" name="amountw[]" id="amountw" placeholder="Amt" style="width: 80px" autocomplete="off" readonly></td>
							<td>
							<select name="gstw[]" id="gstw" class="form-control" style="width: 90px;" onchange="getWork();">
							<option value="">--Select--</option>
							<option value="5">5</option>
							<option value="12">12</option>
							<option value="18">18</option> 
							<option value="28">28</option> 
							</select>
							</td>
							  <td><input type="text" class="form-control gstamt" name="gst_amtw[]" id="gst_amtw" placeholder="GST Amt" style="width: 75px" autocomplete="off" onkeyup="getWork();" readonly></td>
							  <td><input type="text" class="form-control actamw" name="totalw[]" id="totalw" placeholder="Total Amt" style="width: 75px" autocomplete="off" readonly></td>
								  <td><input type="text" class="form-control" name="act[]" id="act" placeholder="Actual" style="width: 75px" autocomplete="off" onkeyup="getWork();" ></td>
								  <td> <div class="input-group">
                                   
                            <input type="text" class="form-control t_amnt_act" name="t_amtw[]" id="t_amtw" placeholder="Total Amount" style="width: 90px" autocomplete="off" readonly>
							<span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                            </div> 
							</td>
							
								  <td> <div class="form-group">
                                  <div>
                                    <button type="button" class="btn btn-primary btn-xs" id="addWork"><strong>+</strong></button>
                                  </div>
                                </div> </td>
							 
                                            </tr>
					    	<?php } } ?>
                       
							    </tbody>
                                    </table>
								
								</div>
								
						<div class="workTable2" style="margin-left: 5px; margin-right: 5px;">
                          <table class="table table-striped table-bordered table-hover table-responsive">
                            <thead>
                              <tr>
                                <th style="color: #af230cf2; width: 10%;">Total</th>
								 
                                <th style="color: #af230cf2;">
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control amt_sumw" name="amt_sumw" id="amt_sumw" placeholder="Sum Of Amount" value="<?php if(isset($_GET['id'])) {echo $fthdtls->amt_sumw;} ?>" readonly>
                                  </div>
                                </th>
								<th style="color: #af230cf2;">
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control gst_amt_sumw" name="gst_amt_sumw" id="gst_amt_sumw" placeholder="Sum Of GST Amount" value="<?php if(isset($_GET['id'])) {echo $fthdtls->gst_amt_sumw; } ?>" readonly>
                                  </div>
                                </th>
								<th style="color: #af230cf2;">
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control act_sumw" name="act_sumw" id="act_sumw" placeholder="Sum Of Act" value="<?php if(isset($_GET['id'])) {echo $fthdtls->act_sumw; } ?>" readonly>
                                  </div>
                                </th>
								<th style="color: #af230cf2;">
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control totl_amt_sumw" name="totl_amt_sumw" id="totl_amt_sumw" placeholder="Sum Of Total Amount" value="<?php if(isset($_GET['id'])) {echo $fthdtls->totl_amt_sumw; } ?>" readonly>
                                  </div>
                                </th>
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
										   <!--panel-body -->
                                        </div>
										<!-- panel-collapse collapse-->
                                    </div>
									   <!--class="panel panel-default" -->
									<!--End OF Work -->
									
				<!--Start OF Expense -->					
									 <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseEight">Expense</a>
                                            </h4>
                                        </div>
                                        <div id="collapseEight" class="panel-collapse collapse">
                                            <div class="panel-body">
                                                <fieldset><legend><h5><b style="color: #752c2c;">Expense:</b></h5></legend>
			
				  <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                  
                            <div class="panel-body">
							<div class="expenseApnd">
							
                              
                                    <table id="expenseAdd" class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>Particulars</th>
												<th>Amount</th>
												<th>ACT</th>
												<th>Total Amt</th>
											<th style="text-align: center;"><i class="fa fa-gear" style="font-size:24px"></i></th>
												
                                            </tr>
                                        </thead>
                                        <tbody>
										<?php if (!isset($_GET['id'])) { ?>
                                            <tr>
                                 <td><input type="text" class="form-control" name="ptclar_e[]" id="ptclar_e" placeholder="Particulars" autocomplete="off"></td>
							    <td><input type="text" class="form-control amnt" name="amounte[]" id="amounte" placeholder="Amount" autocomplete="off" onkeyup="getExpensev();"></td>
								  <td><input type="text" class="form-control total" name="acte[]" id="acte" placeholder="Actual" autocomplete="off" ></td>
								  <td> <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control " name="t_amte[]" id="t_amte" placeholder="Total Amount" autocomplete="off" readonly>
                                  </div> </td>
								  
								  <td> <div class="form-group">
                                   
                                        <div>
                                      <button type="button" class="btn btn-primary btn-xs" id="addExpense"><strong>+</strong></button>
                                     </div>
                                    </div> </td>
							 
                                            </tr>
                                        	<?php } ?>  
                                                
                                <?php
                if(isset($_GET['id'])){
                          $expnceqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_costing` x, `tend_costing_expence` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                          
                          $cnt_expnc = mysqli_num_rows($expnceqry);
                          
                          if($cnt_expnc > 0) {
                            $x = 0;
                            while($gtexpnc = mysqli_fetch_object($expnceqry)) {
                              $x++;
                              ?>
        
                                  <tr>
                                 <td><input type="text" class="form-control" name="ptclar_e[]" id="ptclar_e" placeholder="Particulars" value="<?php  echo $gtexpnc->ptclar_e; ?>" autocomplete="off" ></td>
                  <td><input type="text" class="form-control amnt" name="amounte[]" id="amounte" placeholder="Amount" value= "<?php echo $gtexpnc->amounte; ?>"  autocomplete="off" onkeyup="getExpensev();"></td>
                  <td><input type="text" class="form-control total" name="acte[]" id="acte" placeholder="Actual" value="<?php echo $gtexpnc->acte; ?>" autocomplete="off" ></td>
                  <td> <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control" name="t_amte[]" id="t_amte" placeholder="Total Amount" value=" <?php echo $gtexpnc->t_amte; ?>" autocomplete="off" readonly>
                                  </div> </td>
                    <?php if ($x > 1) { ?>
                  <td>
                  <button class="btn btn-danger btn-xs" id="remove_expen" style="margin-left: 5px;"><strong>X</strong></button></td>
                  <?php } else { ?>
				  <td> <div class="form-group">
                                   
                                        <div>
                                      <button type="button" class="btn btn-primary btn-xs" id="addExpense"><strong>+</strong></button>
                                     </div>
                                    </div> </td>
				  <?php } ?>
                                            </tr>
                                            
                  
              <?php } } else{ ?>

                           <tr>
                                 <td><input type="text" class="form-control" name="ptclar_e[]" id="ptclar_e" placeholder="Particulars" autocomplete="off"></td>
							    <td><input type="text" class="form-control amnt" name="amounte[]" id="amounte" placeholder="Amount" autocomplete="off" onkeyup="getExpensev();"></td>
								  <td><input type="text" class="form-control total" name="acte[]" id="acte" placeholder="Actual" autocomplete="off" ></td>
								  <td> <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control " name="t_amte[]" id="t_amte" placeholder="Total Amount" autocomplete="off" readonly>
                                  </div> </td>
								  
								  <td> <div class="form-group">
                                   
                                        <div>
                                      <button type="button" class="btn btn-primary btn-xs" id="addExpense"><strong>+</strong></button>
                                     </div>
                                    </div> </td>
							 
                                    </tr>
               <?php } } ?>
           
                                            
                                        </tbody>
                                    </table>
			
								
								</div>
								
						<div class="expenTable2" style="margin-left: 5px; margin-right: 5px;">
                          <table class="table table-striped table-bordered table-hover table-responsive">
                            <thead>
                              <tr>
                                <th style="color: #af230cf2; width: 10%;">Total</th>
								 
                                <th style="color: #af230cf2;">
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control amt_sume" name="amt_sume" id="amt_sume" value= "<?php if(isset($_GET['id'])) { echo $fthdtls->amt_sume; } ?>" placeholder="Sum Of Amount" autocomplete = "off"readonly>
                                  </div>
                                </th>
								<th style="color: #af230cf2;">
                                  <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control total_amt_sume" name="total_amt_sume" id="total_amt_sume" value="<?php if(isset($_GET['id'])) { echo $fthdtls->total_amt_sume; } ?>" placeholder="Sum Of Total Amount" autocomplete="off" readonly>
                                  </div>
                                </th>
								
								
								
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
			
			
			
			
			</fieldset>				      </div>
										   <!--panel-body -->
                                        </div>
										<!-- panel-collapse collapse-->
                                    </div>
									   <!--class="panel panel-default" -->
									<!--End OF Expense -->
									
									
                                </div>
								<!--class="panel-group" -->
                            </div>
                            <!-- .panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->	
              <!--   <div class="col-lg-4">
                    <div class="form-group">
                    	<label>Attachment</label>
                    	<?php //if (isset($_GET['id'])){ ?>
                      <input type="text" class="form-control" name="olduplodext" id="olduplodext" value="<?php //if(isset($_GET['id'])) {echo $fthdtls->uplodext;} ?>">
                    <?php //} ?>
                      <input type="file" class="form-control" name="uplodext" id="uplodext" autocomplete="off">
                      <input type="text" class="form-control" name="cstinp" id="cstinp" autocomplete="off">					
					</div>				
				  </div> 
						 -->	
              <div class="col-lg-12">
              	<div class="addcstvng">
              		<div class="col-lg-12">
                        <?php if (!isset($_GET['id'])) {?>
                          <div class="col-lg-3">
                            <div class="form-group">
                              <label for="cstinp">Name</label>
                              <input type="text" class="form-control" name="cstinp[]" id="cstinp" placeholder="Enter The Name" autocomplete="off" required>
                            </div>
                          </div>
						  <div class="col-lg-4">
						    <div class="form-group">
							 <label for="uplodext">Attachment</label>
							 <input type="file" class="form-control" name="uplodext[]" id="uplodext" autocomplete="off" >
						     </div>
						  </div>
						   <?php } ?> 
						   <div class="col-lg-2">
                             <div class="form-group">
                             <label>Add More</label>
                        <div id="AddLI">
                          <a href="javascript:void(0)" class="btn btn-primary btn-xs AddLI" id="add">＋</a>
                        </div>
                    </div>
			     </div>

			                    <?php 
                          if (isset($_GET['id'])) {
                            $lstqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_costing` x, `tend_costing_lastuplode` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['id']);
                            
                            $count_lst = mysqli_num_rows($lstqry);
                            
                            if($count_lst > 0) {
                              $x = 1;
                              while($getlst=mysqli_fetch_object($lstqry)) {
                        ?>
				  
				 <div id="append6" class="col-lg-12">
				    <div class="col-lg-3">
                            <div class="form-group">
                              <label for="cstinp">Name</label>
                              <input type="text" class="form-control" name="cstinp[]" id="cstinp" placeholder="Enter The Name" value="<?php echo $getlst->cstinp; ?>" autocomplete="off">
                            </div>
                          </div>
				    <div class="col-lg-4">
                    <div class="form-group">
					<label for="uplodext">Attachment</label>
					 <?php 
                        if (isset($_GET['id'])) {
                          if($getlst->uplodext !='') { 
                      ?>
                        <input type="hidden" class="form-control" name="olduplodext[]" id="olduplodext" value="<?php echo $getlst->uplodext; ?>" readonly><br>
                        <a style="text-decoration: none;" href="downlodecosting.php?id=<?php echo $getlst->id; ?>&&download_file=<?php echo $getlst->uplodext; ?>"><?php echo $getlst->uplodext; ?></a>
                      <input type="hidden" class="form-control" name="uplodext_u[]" value="<?php echo $getlst->uplodext; ?>">
                      <?php } else { ?>
                        <input type="hidden" class="form-control" name="uplodext_u[]"  value="">
                      <?php } } ?>
					
                      <input type="file" class="form-control" name="uplodext[]" id="uplodext" autocomplete="off">					
					</div>				
				  </div>
				   
                 <button class="btn btn-danger btn-xs lst_apnd" style="margin-top: 25px;"><strong>X</strong></button>
                </div>
                        <!-- // -->
                        <?php $x++; } } else { ?>
						<div id="append6" class="col-lg-12">
				  
                       <div class="col-lg-3">
                            <div class="form-group">
                              <label for="cstinp">Name</label>
                              <input type="text" class="form-control" name="cstinp[]" id="cstinp" placeholder="Enter The Name" autocomplete="off">
                            </div>
                          </div>
						  <div class="col-lg-4">
						    <div class="form-group">
							 <label for="uplodext">Attachment</label>
							 <input type="file" class="form-control" name="uplodext[]" id="uplodext" autocomplete="off" >
						     </div>
						  </div>
                 
                </div>
						  <?php } } ?>




                     </div>
              	</div>
              </div>
							 
							 

			<?php if (isset($_GET['id']) && $row->approval_stage == 0) { ?>
                   <div class="col-lg-12">
                     <input type="submit" name="upreapply" id="upreapply" value="Update & Re-Apply" class="btn btn-success mr-2" style="float:right;">
                     </div>
				   <?php } else { ?>
                      <div class="col-lg-9">
                      	&nbsp;
                      </div>
                      <div class="col-lg-3">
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
