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


?>


<?php
 if (isset($_POST['upusrsbmt']) || isset($_POST['upreapply'])) // Update Query
 
 {
//print_r($_POST);exit();
$tbl_id = $_GET['tbl_id'];
 $ftdnq = mysqli_query($con, "SELECT * FROM `tend_techbid` WHERE `status`='1' AND `id`='$tbl_id'");
 $fthtdnum = mysqli_fetch_object($ftdnq);

   $tndrnum = $fthtdnum->tndrnum;
   $last_id =  $fthtdnum->id;
   $unique_code = $fthtdnum->unique_code;
   //echo $last_id;
	$chklst = mysqli_real_escape_string($con, $_POST['chklst']);
     $updqry = "UPDATE `tend_techbid` SET `chklst`='$chklst',`approval_stage`='4',`bid_status`='1' WHERE `id`=".$tbl_id;
     $updsql = mysqli_query($con, $updqry);
 
 if ($updsql) {
      // Upload Check list 

        //First Delete all the records from the database before any action
		
          $dltcr = mysqli_query($con , "DELETE FROM `tend_techbid_checklist` WHERE `unq_code`='$_POST[unique_code]'"); 

        $uncd = $_POST['unique_code'];
    //echo $uncd;
     if($chklst == "Yes") {
        // When Previous Inserted data fetched but No New Files added
        if(isset($_POST['upldlstsht'][0])!='' && empty($_FILES['upldlstsht']['name']) )
        {
           
          $tndr_docs = count($_POST['upldlstsht']);
              
          for ($x=0; $x < $tndr_docs; $x++) 
          { // start loop

            $docs = $_POST['upldlstsht'][$x];

            $tdocsins = mysqli_query($con, "INSERT INTO `tend_techbid_checklist` (`unq_code`, `upldlstsht`, `status`) VALUES ('$uncd','$docs','1')");
          }

        }

        // When Previous Inserted data fetched and New Files also added
        else if(isset($_POST['upldlstsht'][0])!='' && $_FILES['upldlstsht']['name']!='' )
        {

          $tndr_docs = count($_POST['upldlstsht']);

          for ($x=0; $x < $tndr_docs; $x++) 
          { // start loop

            $docs = $_POST['upldlstsht'][$x];

            $tdocsins = mysqli_query($con,"INSERT INTO `tend_techbid_checklist` (`unq_code`, `upldlstsht`, `status`) VALUES ('$uncd','$docs','1')");
          }

          
          $tndr_files = count($_FILES['upldlstsht']['name']);

          for ($x=0; $x < $tndr_files; $x++) 
            { // start loop
              
              $flnm = pathinfo($_FILES['upldlstsht']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['upldlstsht']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$x.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["upldlstsht"]["tmp_name"][$x], 'uploads/techbid/checklist/'.$docs);

              $tdocsins = mysqli_query($con, "INSERT INTO `tend_techbid_checklist` (`unq_code`, `upldlstsht`, `status`) VALUES ('$uncd','$docs','1')");
            }
          }

          // When fetched all Previous Inserted data deleted and only New Files added
          else {

            $tndr_files = count($_FILES['upldlstsht']['name']);

            for ($x=0; $x < $tndr_files; $x++) 
            { // start loop

              $flnm = pathinfo($_FILES['upldlstsht']['name'][$x], PATHINFO_FILENAME); // Returns Filename without extention
              $ext = pathinfo($_FILES['upldlstsht']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename
              $docs = $flnm.'-'.date("dmY").$x.'.'.$ext;
              $movedoc = move_uploaded_file($_FILES["upldlstsht"]["tmp_name"][$x], 'uploads/techbid/checklist/'.$docs);
           
              $tdocsins = mysqli_query($con, "INSERT INTO `tend_techbid_checklist` (`unq_code`, `upldlstsht`, `status`) VALUES ('$uncd','$docs','1')");
            }
          }
	 }

      // End of Upload Check list Or Bid Sheet
 //Technical Documents
$cntdc= count($_POST['tprsp']);
//echo $cntdc; 
 for($i = 0; $i < $cntdc; $i++){
   if($_POST['hidden_field_id'][$i] ==""){
    //echo hi;
    $docname =  mysqli_real_escape_string($con, $_POST['docname'][$i]);
      $rfcpgno =  mysqli_real_escape_string($con, $_POST['rfcpgno'][$i]);
          //$uncd = $_POST['unique_code'];
               if ($_FILES['uptechdocs']['name'][$i] != "") {
             $flnm = pathinfo($_FILES['uptechdocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['uptechdocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["uptechdocs"]["tmp_name"][$i], 'uploads/techbid/techdocs/'.$docs);
            }

            else {
              $docs = "";
            }
      $tdisos =  mysqli_real_escape_string($con, $_POST['tdisos'][$i]);
      $tprsp =  mysqli_real_escape_string($con, $_POST['tprsp'][$i]);
     $tprsp =  mysqli_real_escape_string($con, $_POST['tprsp'][$i]);
    if ($_FILES['tupdoc']['name'][$i] != "") {
       $filnm = pathinfo($_FILES['tupdoc']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extns = pathinfo($_FILES['tupdoc']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docments = $filnm.'-'.date("dmY").$i.'.'.$extns;
          $movefli = move_uploaded_file($_FILES["tupdoc"]["tmp_name"][$i], 'uploads/techbid/tuploadocs/'.$docments);
        }
      else {
              $docments = "";
            };
      $trmk =  mysqli_real_escape_string($con, $_POST['trmk'][$i]);
      $docsins = mysqli_query($con, "INSERT INTO `tend_techbid_techdocs` (`unq_code`,`tchtype`,`docname`,`rfcpgno`,`uptechdocs`,`tdisos`,`tprsp`,`tupdoc`,`trmk`,`status`) VALUES ('$unique_code','2','$docname','$rfcpgno','$docs','$tdisos','$tprsp','$docments','$trmk','1')");
      //echo "INSERT INTO `tend_techbid_techdocs` (`unq_code`,`tchtype`,`docname`,`rfcpgno`,`uptechdocs`,`tdisos`,`tprsp`,`tupdoc`,`trmk`,`status`) VALUES ('$unique_code','2','$docname','$rfcpgno','$docs','$tdisos','$tprsp','$docments','$trmk','1')";

      

   }
   elseif($_POST['hidden_field_id'][$i]!=""){
      //$cnt = count($_POST['tprsp']);
      //for($i = 0; $i < $cnt; $i++){
    //echo hi;
   $tprsp =  mysqli_real_escape_string($con, $_POST['tprsp'][$i]);
  $trmk =  mysqli_real_escape_string($con, $_POST['trmk'][$i]);
  $total_field = mysqli_real_escape_string($con, $_POST['hidden_field_id'][$i]);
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
      
            }

            else{
              $docments = '';
            }
          }
         $queryup = "UPDATE tend_techbid_techdocs SET tprsp='$tprsp',trmk='$trmk',tupdoc='$docments' WHERE id =$total_field";
         //echo "UPDATE tend_techbid_techdocs SET tprsp='$tprsp',trmk='$trmk',tupdoc='$docments' WHERE id =$total_field";

            $sql1 = mysqli_query($con, $queryup);
    //}
   }
 }

// End Technical Documents
//Technical corrigendum
 //Technical Documents
$cntdcc= count($_POST['ctprsp']);
//echo $cntdc; 
 for($i = 0; $i < $cntdcc; $i++){
   if($_POST['hidden_fieldc_id'][$i] == ""){

     $cdocname =  mysqli_real_escape_string($con, $_POST['cdocname'][$i]);  
        $crfcpgno =  mysqli_real_escape_string($con, $_POST['crfcpgno'][$i]);
          if ($_FILES['cuptechdocs']['name'][$i] != "") {
             $flnm = pathinfo($_FILES['cuptechdocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['cuptechdocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["cuptechdocs"]["tmp_name"][$i], 'uploads/techbid/techcorgdums/'.$docs);
            }

            else {
              $docs = "";
            }
       $ctdisos =  mysqli_real_escape_string($con, $_POST['ctdisos'][$i]);  
       $ctprsp =  mysqli_real_escape_string($con, $_POST['ctprsp'][$i]);
      if ($_FILES['ctupdoc']['name'][$i] != "") {
      $filnm = pathinfo($_FILES['ctupdoc']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['ctupdoc']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docments = $filnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["ctupdoc"]["tmp_name"][$i], 'uploads/techbid/tcrgndmupldocs/'.$docments);
         }
       else {
              $docments = "";
            }
        $ctrmk =  mysqli_real_escape_string($con, $_POST['ctrmk'][$i]);

         $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_tcrgndm` (`unq_code`,`tchctype`,`cdocname`,`crfcpgno`, `cuptechdocs`,`ctdisos`,`ctprsp`,`ctupdoc`,`ctrmk`, `status`) VALUES ('$unique_code','2','$cdocname','$crfcpgno','$docs','$ctdisos','$ctprsp','$docments','$ctrmk','1')");


   }
    elseif($_POST['hidden_fieldc_id'][$i] != ""){
      //echo hi;
    	// $cnttc = count($_POST['ctprsp']);
    	// for($i = 0; $i < $cnttc; $i++){
        $ctprsp =  mysqli_real_escape_string($con, $_POST['ctprsp'][$i]);
	    $ctrmk =  mysqli_real_escape_string($con, $_POST['ctrmk'][$i]);
	   $total_fieldtc = mysqli_real_escape_string($con, $_POST['hidden_fieldc_id'][$i]);
	   if(isset($_POST['ctupdoc_u'][$i])!='' && $_FILES['ctupdoc']['name'][$i] == FALSE) //For File update with existing value
          {
            $docments = $_POST['ctupdoc_u'][$i]; // hidden value
          }
          
          else{

            if($_FILES['ctupdoc']['name'][$i]!='') { // for new file insert with previous data exist
              $flname = pathinfo($_FILES['ctupdoc']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
              $extn = pathinfo($_FILES['ctupdoc']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
              $docments = $flname.'-'.date("dmY").$i.'.'.$extn;
              $movedcmnt = move_uploaded_file($_FILES["ctupdoc"]["tmp_name"][$i],'uploads/techbid/tcrgndmupldocs/'.$docments);
            }

            else {
              $docments = '';
            }
          }
    

         $queryup = "UPDATE tend_techbid_tcrgndm SET ctprsp='$ctprsp',ctupdoc='$docments',ctrmk='$ctrmk' WHERE id =$total_fieldtc";
         //echo "UPDATE tend_techbid_tcrgndm SET ctprsp='$ctprsp',ctupdoc='$docments',ctrmk='$ctrmk' WHERE id =$total_fieldtc";

            $sqltc = mysqli_query($con, $queryup);

       }
}
// End Technical corrigendum
//Financial Documents
$cntdf= count($_POST['ftprsp']);
//echo $cntdc; 
 for($i = 0; $i < $cntdf; $i++){
  if($_POST['hidden_fieldf_id'][$i] == ""){
     $docnamef =  mysqli_real_escape_string($con, $_POST['docnamef'][$i]);//add for docnamef
      $frfcpgno =  mysqli_real_escape_string($con, $_POST['frfcpgno'][$i]);
      
      
          if ($_FILES['upfindocs']['name'][$i] != "") {
          $flnm = pathinfo($_FILES['upfindocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['upfindocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["upfindocs"]["tmp_name"][$i], 'uploads/techbid/financedocs/'.$docs);
            }

            else {
              $docs = "";
            }
      
       $ftdisos =  mysqli_real_escape_string($con, $_POST['ftdisos'][$i]);
      $ftprsp =  mysqli_real_escape_string($con, $_POST['ftprsp'][$i]);
      
      if ($_FILES['ftupdoc']['name'][$i] != "") {
       $filnm = pathinfo($_FILES['ftupdoc']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extns = pathinfo($_FILES['ftupdoc']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docments = $filnm.'-'.date("dmY").$i.'.'.$extns;
         $movefl = move_uploaded_file($_FILES["ftupdoc"]["tmp_name"][$i], 'uploads/techbid/fuploadocs/'.$docments);
      
         }
       else {
              $docments = "";
            }
         $ftrmk =  mysqli_real_escape_string($con, $_POST['ftrmk'][$i]);
      
           $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_findocs` (`unq_code`,`fnctype`,`docnamef`,`frfcpgno`,`upfindocs`,`ftdisos`,`ftprsp`,`ftupdoc`,`ftrmk`,`status`) VALUES ('$unique_code','2','$docnamef','$frfcpgno','$docs','$ftdisos','$ftprsp','$docments','$ftrmk','1')");
  }

    	elseif($_POST['hidden_fieldf_id'][$i] != ""){
    	//$cntfd = count($_POST['ftprsp']);
    	//for($i = 0; $i < $cntfd; $i++){
         $ftprsp =  mysqli_real_escape_string($con, $_POST['ftprsp'][$i]);
		 $ftrmk =  mysqli_real_escape_string($con, $_POST['ftrmk'][$i]);
		 $total_fieldfd = mysqli_real_escape_string($con, $_POST['hidden_fieldf_id'][$i]);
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
            }

            else {
              $docments = '';
            }
          }
    

         $queryup = "UPDATE tend_techbid_findocs SET ftprsp='$ftprsp',ftupdoc='$docments',ftrmk='$ftrmk' WHERE id =$total_fieldfd";

            $sqltc = mysqli_query($con, $queryup);

       //}
 }
}
//End Financial Documents
//Financial Corrigendum
$cntdfc= count($_POST['docnamefc']);
//echo $cntdc; 
 for($i = 0; $i < $cntdfc; $i++){
  if($_POST['hidden_fieldfc_id'][$i] == ""){
     $docnamefc =  mysqli_real_escape_string($con, $_POST['docnamefc'][$i]);//add for docnamef
      $fcrfcpgno =  mysqli_real_escape_string($con, $_POST['fcrfcpgno'][$i]);
      
      
          if ($_FILES['upfincdocs']['name'][$i] != "") {
         $flnm = pathinfo($_FILES['upfincdocs']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extn = pathinfo($_FILES['upfincdocs']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docs = $flnm.'-'.date("dmY").$i.'.'.$extn;
          $movefl = move_uploaded_file($_FILES["upfincdocs"]["tmp_name"][$i], 'uploads/techbid/financorgdums/'.$docs);
            }

            else {
              $docs = "";
            }
      
     $fctdisos =  mysqli_real_escape_string($con, $_POST['fctdisos'][$i]);
      $fctprsp =  mysqli_real_escape_string($con, $_POST['fctprsp'][$i]);
      
      if ($_FILES['fctupdoc']['name'][$i] != "") {
     $filnm = pathinfo($_FILES['fctupdoc']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
          $extns = pathinfo($_FILES['fctupdoc']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
          $docments = $filnm.'-'.date("dmY").$i.'.'.$extns;
        $movefl = move_uploaded_file($_FILES["fctupdoc"]["tmp_name"][$i], 'uploads/techbid/fcrgndmupldocs/'.$docments);
      
         }
       else {
              $docments = "";
            }
        $fctrmk =  mysqli_real_escape_string($con, $_POST['fctrmk'][$i]);
      
          $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_fcrgndm` (`unq_code`,`fncrtype`,`docnamefc`,`fcrfcpgno`,`upfincdocs`,`fctdisos`,`fctprsp`,`fctupdoc`,`fctrmk`,`status`) VALUES ('$unique_code','2','$docnamefc','$fcrfcpgno','$docs','$fctdisos','$fctprsp','$docments','$fctrmk','1')");
  } 
    	elseif($_POST['hidden_fieldfc_id'][$i] != ""){
    	//$cntfd = count($_POST['ftprsp']);
    	//for($i = 0; $i < $cntfd; $i++){
        $docnamefc = mysqli_real_escape_string($con, $_POST['docnamefc'][$i]);
         $fctprsp =  mysqli_real_escape_string($con, $_POST['fctprsp'][$i]);
	     $fctrmk =  mysqli_real_escape_string($con, $_POST['fctrmk'][$i]);
		 $total_fieldfc = mysqli_real_escape_string($con, $_POST['hidden_fieldfc_id'][$i]);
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
            }

            else {
              $docments = '';
            }
          }
    

        $queryup = "UPDATE tend_techbid_fcrgndm SET fctprsp='$fctprsp',fctupdoc='$docments',fctrmk='$fctrmk' WHERE id =$total_fieldfc";
   

            $sqltc = mysqli_query($con, $queryup);

      // }
}
}
//End of Finacial Corrigendum
//sample submission hidden_fieldsmp_id
//if($_POST['smlsubdtl'][0]!=""){

      $cnt_smp = count($_POST['smlsubdtl']);
            //echo $cnt_smp;
      for($x = 0; $x < $cnt_smp;  $x++) {
            if($_POST['hidden_fieldsmp_id'][$x] ==""){      
        //$unq_code = $_POST['unique_code'];
         echo "hi";
        $smlsubdtl =  mysqli_real_escape_string($con, $_POST['smlsubdtl'][$x]);
        $smptchdtl =  mysqli_real_escape_string($con, $_POST['smptchdtl'][$x]);
        $smplmnf =  mysqli_real_escape_string($con, $_POST['smplmnf'][$x]);
        $smpadrs =  mysqli_real_escape_string($con, $_POST['smpadrs'][$x]);
        
        
       $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_sampsub` (`unq_code`,`smptype`,`smlsubdtl`,`smptchdtl`,`smplmnf`,`smpadrs`,`status`) VALUES ('$unique_code','2','$smlsubdtl','$smptchdtl','$smplmnf','$smpadrs','1')");
      
           }
         }
      //}
//End sample submission
 //sample submission corrigendum
       //if($_POST['csmlsubdtl'][0]!=""){
      $cnt_smpc = count($_POST['csmlsubdtl']);
      for($x = 0; $x < $cnt_smpc;  $x++) {
         if($_POST['hidden_fieldsmpc_id'][$x] ==""){   
               
        //$unq_code = $_POST['unique_code'];
         
        $csmlsubdtl =  mysqli_real_escape_string($con, $_POST['csmlsubdtl'][$x]);
        $smpctchdtl =  mysqli_real_escape_string($con, $_POST['smpctchdtl'][$x]);
        $smpclmnf =  mysqli_real_escape_string($con, $_POST['smpclmnf'][$x]);
        $smpcadrs =  mysqli_real_escape_string($con, $_POST['smpcadrs'][$x]);
        
        
       $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_smpcrgndm` (`unq_code`,`smpctype`,`csmlsubdtl`,`smpctchdtl`,`smpclmnf`,`smpcadrs`,`status`) VALUES ('$unique_code','2','$csmlsubdtl','$smpctchdtl','$smpclmnf','$smpcadrs','1')");
      
         }
       }
 // end sample submission corrigendum
 //important point
       //if($_POST['impdata'][0]!=""){
      $cnt_imp = count($_POST['impdata']);
      for($x = 0; $x < $cnt_imp; $x++) {
           if($_POST['hidden_fieldimp_id'][$x] ==""){
            echo"hi";
        //$unq_code = $_POST['unique_code'];
         
        $impdata =  mysqli_real_escape_string($con, $_POST['impdata'][$x]);
      //echo $impdata;
       $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_impoint` (`unq_code`,`impcrtype`,`impdata`,`status`) VALUES ('$unique_code','2','$impdata','1')");

       //echo "INSERT INTO `tend_techbid_impoint` (`unq_code`,`impcrtype`,`impdata`,`status`) VALUES ('$unique_code','2','$impdata','1')";
       }
      }
 //  end important point
 //Important Point Corrigendum
     // if($_POST['cimpdata'][0]!=""){
      $cnt_impc = count($_POST['cimpdata']);

      for($x = 0; $x < $cnt_impc;  $x++) {
           if($_POST['hidden_fieldimpc_id'][$x] ==""){
        //$unq_code = $_POST['unique_code'];
         
        $cimpdata =  mysqli_real_escape_string($con, $_POST['cimpdata'][$x]);
      
       $insqry = mysqli_query($con, "INSERT INTO `tend_techbid_impcrgndm` (`unq_code`,`imptype`,`cimpdata`,`status`) VALUES ('$unique_code','2','$cimpdata','1')");
   // echo  "INSERT INTO `tend_techbid_impcrgndm` (`unq_code`,`imptype`,`cimpdata`,`status`) VALUES ('$unique_code','2','$cimpdata','1')";
        }
      }
 //  end Important Point Corrigendum
	//for approval
	  if ($fthtdnum->bid_status==3) {
	  	//echo "hi";
       $updstg = mysqli_query($con, "UPDATE `tend_techbid` SET `approval_stage`='4' WHERE `id`=".$_GET['tbl_id']);
		//echo "UPDATE `tend_techbid` SET `approval_stage`='1' WHERE `id`='$id'";
      } else{
      	//echo "hello";
      $apprvqr = mysqli_query($con,"SELECT * FROM `tend_approval_matrix` WHERE `aprv_form`='Tech Bidding' AND `status`='1'");
      $getemp = mysqli_fetch_object($apprvqr);
      $firstemp = $getemp->frstgemp;
      $empid = $firstemp;

        $ins = mysqli_query($con, "INSERT INTO `tend_final_approval` (`tndrnum`, `fmtype`, `fmid`, `aprvlstg`, `empid`, `rjct_rsn`, `status`) VALUES ('$tndrnum','Tech Bidding', '$last_id', '4', '$empid', '', '0')");
      }
      
 if ($updsql)
 {
      $msg = "Tech Bidding details updated successfully";
      header("Location: mngtechbid.php?msg=$msg");
	  //echo "hello";
    }
    else {
      $msg = "Tech Bidding details can not be updated";
	  //echo " Say hello";
    }  
 } 
}
?>

<?php
  if(isset($_GET['tbl_id'])) // Fetch query w.r.t `id` 
  {
    
    $tbl_id = $_GET['tbl_id'];
    $fetch = mysqli_query($con,"SELECT x.*,y.`tndrname` FROM `tend_techbid` x,`tend_searching` y WHERE x.`unique_code`=y.`unique_code` AND x.`id`='$tbl_id'");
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
	  var lisondoc = $("#lisondoc").val();
	  
      var bidcmpny = $("#bidcmpny").val();
	   var jvrq = $("#jvrq").val();
	  var jvname = $("#jvname").val();
	  var scpwrk = $("#scpwrk").val();
      var chklst = $("#chklst").val();
      
	  //if(!isset($_GET['tbl_id'])){
	  var upldlstsht = $("#upldlstsht").val();
	 //}
     if( lisondoc ==''){
        $('#lisondoc').css("border","2px solid #ec1313");
        alert("Provide The Liasion Executive Name");
        $('#lisondoc').focus();
        return false;
      }

     if( bidcmpny ==''){
		 $('#lisondoc').css("border","1px solid #D3D3D3");
          $('#bidcmpny').css("border","2px solid #ec1313");
        alert("Provide The Bidding Organisation/Company Name");
        $('#bidcmpny').focus();
        return false;
      }
	   else if(jvrq ==''){
		  $('#lisondoc,#bidcmpny').css("border","1px solid #D3D3D3");
		   $('#jvrq').css("border","2px solid #ec1313");
        alert("Provide the provide jv is required or Not");
        $('#jvrq').focus();
        return false;
	  }
	  
	  else if(jvrq == "Yes" && jvname ==''){

        $('#lisondoc,#bidcmpny,#jvrq').css("border","1px solid #D3D3D3");

        $('#jvname').css("border","2px solid #ec1313");
        alert("Provide the JV attachment");
        $('#jvname').focus();
        return false;
      }
	  
	  
	  else if(jvrq == "Yes" && scpwrk ==''){

      $('#lisondoc,#bidcmpny,#jvrq,#jvname').css("border","1px solid #D3D3D3");

        $('#scpwrk').css("border","2px solid #ec1313");
        alert("Provide The Scope of Work For JV");
        $('#scpwrk').focus();
        return false;
      }
	  
	  
	  

      else if( chklst =='') {
        $('#lisondoc,#bidcmpny,#jvrq,#jvname,#scpwrk').css("border","1px solid #D3D3D3");

        $('#chklst').css("border","2px solid #ec1313");
        alert("Mention Whether Check List Has Been Prepared Or Not");
        $('#chklst').focus();
        return false;
		
		
      }
	  
	   // else if(chklst == "Yes" && upldlstsht ==''){

    //     $('#lisondoc,#bidcmpny,#jvrq,#jvname,#scpwrk,#chklst').css("border","1px solid #D3D3D3");

    //     $('#upldlstsht').css("border","2px solid #ec1313");
    //     alert("Provide the check list attachment");
    //     $('#upldlstsht').focus();
    //     return false;
    //   }
	  

      else {
        return true;
      }

    });
  });
</script>
<!-- Append of Scope of Work -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addScpWrk"); //Fields wrapper
    var add_button      = $(".AddScW"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append8"><div class="col-lg-10"><div class="form-group"> <label for="scpwrk">Scope Of Work For JV</label><input type="text" name="scpwrk[]" id="scpwrk" class="form-control" placeholder="Mention The Scope of Work For JV" autocomplete="off"></div></div><button class="btn btn-danger remove_scpwrk" style="margin-top: 20px;"><strong>X</strong></button></div>');
      }
    });

    $(wrapper).on("click",".remove_scpwrk", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append8').remove(); x--;
    });
  });
</script>
<!-- End of Append of Scope of Work -->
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
    
        $(wrapper).append('<div class="col-lg-12" id="append" style="margin-right: 10px;"><div class="col-lg-10"><div class="form-group"><input type="file" name="upldlstsht[]" id="upldlstsht" class="form-control"></div></div><button class="btn btn-danger remove_list" style="margin-left: 5px;"><strong>X</strong></button></div>');
      }
    });

    $(wrapper).on("click",".remove_list", function(e){ //user click on remove text
      e.preventDefault(); 
      $(this).parent('#append').remove(); x--;
    });
  });
</script>
<!-- End of Append of Check list/Bid Sheet -->
<!--Append of  Corrigendum Date -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addCrgdmdt"); //Fields wrapper
    var add_button      = $(".AddCDT"); //Add button ID
   
    var x = 1; //initlal text box count
	 //var y = 10; // for datepicker x
	 var z = 15; //for datepicker z
	 var a = 20; //for datepicker a
	 
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div id="append14" class="col-lg-12" style="margin-top: 10px;" ><div class="col-lg-4 col-md-6"><div class="form-group"><label for="onlstdtc"> Last Date Online</label><div class="input-group date" id="datetimepicker'+z+'"><input type="text" name="onlstdtc[]" id="onlstdtc" class="form-control" autocomplete="off" placeholder="DD-MM-YYYY"><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span> </span></div></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><label for="offlstdtc">Last Date Offline</label><div class="input-group date" id="datetimepicker'+a+'"><input type="text" name="offlstdtc[]" id="offlstdtc" class="form-control" autocomplete="off" placeholder="DD-MM-YYYY"><span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span></div></div> </div><button class="btn btn-danger remove_cdt" style="margin-top: 20px;"><strong>X</strong></button></div>');
      }
	    
		$('#datetimepicker'+z).datetimepicker({ format:'YYYY-MM-DD', });
		$('#datetimepicker'+a).datetimepicker({ format:'YYYY-MM-DD', });
       z++; a++;
    });

    $(wrapper).on("click",".remove_cdt", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append14').remove(); x--;
    });
  });
</script>
<!--End Of Script Corrigendum Date -->
<!-- Append of Technical Docs -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addTechDocs"); //Fields wrapper
    var add_button      = $(".AddTD"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append2" style="margin-top: 10px;"><div class="col-lg-3"><div class="form-group"><label for="docname">Requirement</label><input type="text" class="form-control" name="docname[]" id="docname" placeholder="Mention The Requirement" autocomplete="off"></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="rfcpgno">Reference Page No.</label><input type="text" class="form-control" name="rfcpgno[]" id="rfcpgno" placeholder="Mention The Reference Page No." autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="uptechdocs">Attachment</label><input type="file" class="form-control" name="uptechdocs[]" id="uptechdocs" rows="2"></div></div><div class="col-lg-3"> <div class="form-group"><label for="tdisos">Document In Support Of Eligibility</label><input type="text" name="tdisos[]" id="tdisos" class="form-control" placeholder="Mention The Support Of Eligibility" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="tprsp">Person Responsable</label><input type="text" name="tprsp[]" id="tprsp" class="form-control ntdsblad" placeholder="Person Responsable" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="tupdoc">Upload Document</label><input type="file" name="tupdoc[]" id="tupdoc" class="form-control ntdsblad"></div></div><div class="col-lg-3"><div class="form-group"><label for="trmk">Remark</label><input type="text" name="trmk[]" id="trmk" class="form-control ntdsblad" placeholder="Mention Remark" autocomplete="off"></div></div><input type="hidden" class="form-control" name="hidden_field_id[]" id="hidden_field_id" value=""><button class="btn btn-danger remove_tchdoc" style="margin-top: 20px;"><strong>X</strong></button></div>');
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
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addCTechDocs"); //Fields wrapper
    var add_button      = $(".AddCTD"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append11" style="margin-top: 10px;"><div class="col-lg-3"><div class="form-group"><label for="cdocname">Requirement</label><input type="text" class="form-control" name="cdocname[]" id="cdocname" placeholder="Mention The Requirement" autocomplete="off"></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="crfcpgno">Reference Page No.</label><input type="text" class="form-control" name="crfcpgno[]" id="crfcpgno" placeholder="Mention The Reference Page No" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="cuptechdocs">Attachment</label><input type="file" class="form-control" name="cuptechdocs[]" id="cuptechdocs"  rows="2" ></div></div><div class="col-lg-3"> <div class="form-group"><label for="ctdisos">Document In Support Of Eligibility</label><input type="text" name="ctdisos[]" id="ctdisos" class="form-control" placeholder="Mention The Support Of Eligibility" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="ctprsp">Person Responsable</label><input type="text" name="ctprsp[]" id="ctprsp" class="form-control ntdsblad" placeholder="Person Responsable" autocomplete="off"></div></div> <div class="col-lg-3"> <div class="form-group"><label for="ctupdoc">Upload Document</label><input type="file" name="ctupdoc[]" id="ctupdoc" class="form-control ntdsblad"></div></div><div class="col-lg-3"><div class="form-group"><label for="ctrmk">Remark</label><input type="text" name="ctrmk[]" id="ctrmk" class="form-control ntdsblad" placeholder="Mention Remark" autocomplete="off"></div></div><input type="hidden" class="form-control" name="hidden_fieldc_id[]" id="hidden_fieldc_id" value=""><button class="btn btn-danger remove_tchcdoc" style="margin-top: 20px;"><strong>X</strong></button></div>');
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
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addFinDocs"); //Fields wrapper
    var add_button      = $(".AddFD"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append4" style="margin-top: 10px;"> <div class="col-lg-3" ><div class="form-group"> <label for="docnamef">Requirement</label><input type="text" class="form-control" name="docnamef[]" id="docnamef" placeholder="Mention The Requirement" autocomplete="off" ></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="frfcpgno">Reference Page No.</label><input type="text" class="form-control" name="frfcpgno[]" id="frfcpgno"  placeholder="Mention The Reference Page No." autocomplete="off"></div></div><div class="col-lg-3" ><div class="form-group"> <label for="upfindocs">Attachment</label><input type="file" name="upfindocs[]" id="upfindocs" rows="2" class="form-control"></div></div> <div class="col-lg-3"><div class="form-group"><label for="ftdisos">Document In Support Of Eligibility</label><input type="text" name="ftdisos[]" id="ftdisos" class="form-control" placeholder="Mention The Support Of Eligibility" autocomplete="off"></div></div><div class="col-lg-3"> <div class="form-group"><label for="ftprsp">Person Responsable</label><input type="text" name="ftprsp[]" id="ftprsp" class="form-control ntdsblad" placeholder="Person Responsable" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="ftupdoc">Upload Document</label> <input type="file" name="ftupdoc[]" id="ftupdoc" class="form-control ntdsblad"></div></div><div class="col-lg-3"><div class="form-group"> <label for="ftrmk">Remark</label><input type="text" name="ftrmk[]" id="ftrmk" class="form-control ntdsblad" placeholder="Mention Remark" autocomplete="off"></div></div><input type="hidden" class="form-control" name="hidden_fieldf_id[]" id="hidden_fieldf_id" value=""><button class="btn btn-danger remove_findoc" style="margin-top: 20px;"><strong>X</strong></button></div>');
      }
      	 
    });

    $(wrapper).on("click",".remove_findoc", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append4').remove(); x--;
    });
  });
</script>
<!-- End of Append of Financial Docs -->

<!-- Append of Financial corrigendum -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addCFinDocs"); //Fields wrapper
    var add_button      = $(".AddCFD"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div class="col-lg-12" id="append12"  style="margin-top: 10px;"><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="docnamefc">Requirement</label><input type="text" class="form-control" name="docnamefc[]" id="docnamefc" placeholder="Mention The Requirement" autocomplete="off"></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"> <label for="fcrfcpgno">Reference Page No.</label><input type="text" class="form-control" name="fcrfcpgno[]" id="fcrfcpgno" placeholder="Mention The Reference Page No." autocomplete="off"></div></div><div class="col-lg-3 col-md-4 col-sm-4 col-xs-4"><div class="form-group"><label for="upfincdocs">Attachment</label><input type="file" class="form-control" name="upfincdocs[]" id="upfincdocs" rows="2"></div></div><div class="col-lg-3"><div class="form-group"><label for="fctdisos">Document In Support Of Eligibility</label><input type="text" name="fctdisos[]" id="fctdisos" class="form-control" placeholder="Mention The Support Of Eligibility" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="fctprsp">Person Responsable</label><input type="text" name="fctprsp[]" id="fctprsp" class="form-control ntdsblad" placeholder="Person Responsable" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="fctupdoc">Upload Document</label><input type="file" name="fctupdoc[]" id="fctupdoc" class="form-control ntdsblad"></div></div><div class="col-lg-3">  <div class="form-group"><label for="fctrmk">Remark</label> <input type="text" name="fctrmk[]" id="fctrmk" class="form-control ntdsblad" placeholder="Mention Remark" autocomplete="off"></div></div><input type="hidden" class="form-control" name="hidden_fieldfc_id[]" id="hidden_fieldfc_id" value=""><button class="btn btn-danger remove_cfindoc" style="margin-top: 20px;"><strong>X</strong></button></div>');
      }
           	
    });

    $(wrapper).on("click",".remove_cfindoc", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append12').remove(); x--;
    });
  });
</script>
<!-- End of Append of Financial corrigendum -->

<!-- Append of sample submission -->
<script type="text/javascript">
  $(document).ready(function() {
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addSpSbm"); //Fields wrapper
    var add_button      = $(".AddSaM"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div id="append10" class="col-lg-12"><div class="col-lg-2"><div class="form-group"><label for="smlsubdtl">Sample Name</label><input type="text" class="form-control" name="smlsubdtl[]" id="smlsubdtl" placeholder="Mention The Sample Name" autocomplete="off" ></div></div> <div class="col-lg-3"><div class="form-group"> <label for="smptchdtl">Technical Details</label><input type="text" class="form-control" name="smptchdtl[]" id="smptchdtl" placeholder="Mention The  Technical Details" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="smplmnf">Manufacturer</label><input type="text" class="form-control" name="smplmnf[]" id="smplmnf" placeholder="Mention The  Manufacturer Name" autocomplete="off" ></div></div><div class="col-lg-3"><div class="form-group"> <label for="smpadrs">Address</label><input type="text" class="form-control" name="smpadrs[]" id="smpadrs" placeholder="Mention The Address" autocomplete="off"></div></div><input type="hidden" class="form-control" name="hidden_fieldsmp_id[]" id="hidden_fieldsmp_id" value=""><button class="btn btn-danger remove_smp" style="margin-top: 20px;"><strong>X</strong></button></div>');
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
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".addCSpSbm"); //Fields wrapper
    var add_button      = $(".AddCSaM"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div id="append15" class="col-lg-12"><div class="col-lg-2"><div class="form-group"> <label for="csmlsubdtl">Sample Name</label><input type="text" class="form-control" name="csmlsubdtl[]" id="csmlsubdtl" placeholder="Mention The Sample Name" autocomplete="off"></div></div><div class="col-lg-3"> <div class="form-group"><label for="smpctchdtl">Technical Details</label><input type="text" class="form-control" name="smpctchdtl[]" id="smpctchdtl" placeholder="Mention The  Technical Details" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="smpclmnf">Manufacturer</label><input type="text" class="form-control" name="smpclmnf[]" id="smpclmnf" placeholder="Mention The  Manufacturer Name" autocomplete="off"></div></div><div class="col-lg-3"><div class="form-group"><label for="smpcadrs">Address</label><input type="text" class="form-control" name="smpcadrs[]" id="smpcadrs" placeholder="Mention The Address" autocomplete="off"></div></div> <input type="hidden" class="form-control" name="hidden_fieldsmpc_id[]" id="hidden_fieldsmpc_id" value=""><button class="btn btn-danger remove_csmp" style="margin-top: 20px;"><strong>X</strong></button></div>');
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
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".impTD"); //Fields wrapper
    var add_button      = $(".AddImP"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div id="append13" class="col-lg-12"><div class="col-lg-4"><div class="form-group"> <input type="text" class="form-control" name="impdata[]" id="impdata" placeholder="Mention The Important point " autocomplete="off" ></div></div>  <input type="hidden" class="form-control" name="hidden_fieldimp_id[]" id="hidden_fieldimp_id" value=""><button class="btn btn-danger remove_imp" style="margin-left: 5px;"><strong>X</strong></button></div>');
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
    var max_fields      = 30; //Maximum input boxes allowed
    var wrapper         = $(".impCTD"); //Fields wrapper
    var add_button      = $(".AddCImP"); //Add button ID
   
    var x = 1; //initlal text box count
    $(add_button).click(function(e){ //on add input button click
      e.preventDefault();
      if(x < max_fields){ //max input box allowed
        x++; //text box increment
    
        $(wrapper).append('<div id="append16" class="col-lg-12"> <div class="col-lg-4"><div class="form-group"> <input type="text" class="form-control" name="cimpdata[]" id="cimpdata" placeholder="Mention The Important points" value="" autocomplete="off" ></div></div> <input type="hidden" class="form-control" name="hidden_fieldimpc_id[]" id="hidden_fieldimpc_id" value=""><button class="btn btn-danger remove_cimp" style="margin-left: 5px;"><strong>X</strong></button></div>');
      }
    });

    $(wrapper).on("click",".remove_cimp", function(e){ //user click on remove text
        e.preventDefault(); 
    $(this).parent('#append16').remove(); x--;
    });
  });
</script>
<!-- End  script for Important point of tender Corrigendum-->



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

<?php if (isset($_GET['tbl_id'])) { ?>
  <script type="text/javascript">
    $(document).ready(function(){
      display(); //view for update page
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
    $('#datetimepicker2,#datetimepicker3,#datetimepicker4,#datetimepicker5,#datetimepicker6,#datetimepicker7,#datetimepicker8,#datetimepicker9,#datetimepicker10,#datetimepicker11,#datetimepicker12').datetimepicker({
      format:'YYYY-MM-DD',
    });
  });
</script>
<!-- End of Script for DateTimepickers -->


<script type="text/javascript">
  function display3() {
    z = $('#jvrq').val();
    if(z == 'Yes')
    {
      $('#jv,#scpwrkd').show();
    }else{
      $('#jv,#scpwrkd').hide();
    }
  }
</script>

<?php if ( isset($_GET['tbl_id'])) { ?>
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
    $('#jv,#scpwrkd').hide();
    $("#jvrq").change(function(){
      display3();
    });
  });
</script>
<?php } ?>
<?php  if ((isset($_GET['tbl_id'])) && $row->final_approval== 1) {?>
<script>
    $(document).ready(function () {
    
       //alert('hi');
            // for disable  
            $(".dsblcls").attr("readonly", true);

            //For enable
            $(".ntdsblcls").attr("readonly", false);

            return true;

    
    });
</script>
<?php } else { ?>
		<script type="text/javascript">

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
                    if(isset($_GET['tbl_id'])) {                        
                      echo "UPDATE TECH BIDDING FOR TENDER NUMBER: ".$row->tndrnum;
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
			   <?php if(isset($msg)) { 
          $msg = $_GET['msg'];
          echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

		 <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
		 <!-- Reject Section -->
        <?php
          if (isset($_GET['tbl_id']) && $row->bid_status == 3) {
            $tbidid = $_GET['tbl_id'];
			
            $fapqr = mysqli_query($con, "SELECT `rjct_rsn` FROM `tend_final_approval` WHERE `fmtype`='Tech Bidding' AND `fmid`='$tbidid' ORDER BY `rjct_on` DESC limit 1");
            $fthrsn = mysqli_fetch_object($fapqr);
        ?>
          <fieldset style="margin-left: 10px;">
            <legend><h5><b style="color: #752c2c;">Reject Reason:</b></h5></legend>
            <div class="col-lg-12">
              <div class="col-lg-12">
                <div class="form-group">
                  <label for="rjctn">Reason of Tender Rejection</label>
                  <textarea class="form-control" name="rjctn" id="rjctn" rows="3" placeholder="Name of The Tender" autocomplete="off" style="resize: none;border: 3px solid red;"><?php if(isset($_GET['tbl_id'])) { echo $fthrsn->rjct_rsn; } ?></textarea>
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
                    <textarea class="form-control" name="tndrname" id="tndrname" rows="3" style="resize: none;" readonly><?php if(isset($_GET['tbl_id'])){echo $row->tndrname;} else{echo $fthsrch->tndrname;} ?></textarea>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="col-lg-4 col-md-7">
                  <div class="form-group">
                    <label for="tndrnum">Tender Number</label>
                    <input type="text" class="form-control" name="tndrnum" id="tndrnum" value="<?php  if(isset($_GET['tbl_id'])){echo $row->tndrnum;}else{echo $fthsrch->tndrnum;} ?>" readonly>
                  </div>
                </div>
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="tndorg">Tender Organisation/Company</label>
                    <input type="text" name="tndorg" id="tndorg" class="form-control" value="<?php if(isset($_GET['tbl_id'])){ $tndorg =  $row->tndorg ;}else{ $tndorg = $fthsrch->dprtmnt; }
                        //$oqr= mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$tndorg'");	
                  		 $qro = mysqli_query($con, "SELECT `department` FROM `tend_department` WHERE `id`='$tndorg'");
                                            $fthtorg = mysqli_fetch_object($qro);
					echo  $fthtorg->department; ?>" readonly>				
					
                  </div>
                </div>
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="state">State</label>
                    <input type="text" name="state" id="state" class="form-control"  value="<?php if(isset($_GET['tbl_id'])){  $state = $row->state;}else{ $state = $fthsrch->state; }
                                            $qr = mysqli_query($con, "SELECT `sname` FROM `tend_state` WHERE `id`='$state'");
                                            $fthtstat = mysqli_fetch_object($qr);
                                            echo  $fthtstat->sname; ?>" readonly>
                  <input type="hidden" name="state_id" id="state_id" value="<?php if(isset($_GET['tbl_id'])){  $state = $row->state;}else{ $state = $fthsrch->state; } echo $state;?>">
                  </div>
                </div>
              </div>
			  <div class="col-lg-12">
			  <div class="col-lg-4 col-md-6">
			  <div class="form-group">
                  <label for="bdipubdt">Bidding Publish Date</label>
                    <input type="text" name="bdipubdt" id="bdipubdt" class="form-control" value="<?php if(isset($_GET['tbl_id'])){ echo $row->bdipubdt;}else{ echo $fthsrch->pubdt;} ?>" readonly>
                </div>
				</div>
				<div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="onlstdt">Last Date (Online)</label>
                    <input type="text" name="onlstdt" id="onlstdt" class="form-control" value="<?php if(isset($_GET['tbl_id'])){ echo $row->onlstdt;}else{ echo $fthsrch->onsubdt;} ?>" readonly>
                  </div>
                </div>
				 <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="offlstdt"> Last Date (Offline)</label>
                    <input type="text" name="offlstdt" id="offlstdt" class="form-control" value="<?php if(isset($_GET['tbl_id'])){ echo $row->offlstdt;}else{ echo $fthsrch->offsubdt;} ?>" readonly>
                  </div>
                </div>
			  </div>
			  <div class="col-lg-12">
			  <div class="col-lg-4 col-md-6">
                <div class="form-group">
                  <label for="bidmeetdt">Pre-Bid Meeting Date & Time</label>
                    <input type="text" name="bidmeetdt" id="bidmeetdt" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off" value="<?php if(isset($_GET['tbl_id'])){ echo $row->bidmeetdt;}else{ echo $fthsrch->bidmeetdt;} ?>" readonly>
                </div>
              </div>
			  <div class="col-lg-4 col-md-6">
                <div class="form-group">
                  <label for="bidopdt">Bidding Opening Date </label>
                    <input type="text" name="bidopdt" id="bidopdt" class="form-control" placeholder="YYYY-MM-DD" autocomplete="off" value="<?php if(isset($_GET['tbl_id'])){ echo $row->bidopdt;}else{ echo $fthsrch->tchbidodt;} ?>" readonly>
                </div>
              </div>
			  <div class="col-lg-4 col-md-6">
                <div class="form-group">
                  <label for="compldt">Completion Period </label>
				  
                    <input type="text" name="compldt" id="compldt" class="form-control dsblcls"  autocomplete="off" value="<?php if(isset($_GET['tbl_id'])) { echo $row->compldt; }  ?>">
                </div>
              </div>
			  </div>
			  <div class="col-lg-12">
			    <div class="col-lg-4 col-md-6">
			      <div class="form-group">
			       <label for="tendocmnt">Tender Document Executive </label>
			       <input type="text" class="form-control" name="tendocmnt" id="tendocmnt" placeholder="Enter The Tender Document" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" readonly>
			      </div>
			     </div>
			      <div class="col-lg-4 col-md-6">
			      <div class="form-group">
			        <label for="lisondoc">Liasion Executive </label>
			          <select name="lisondoc" id="lisondoc" class="form-control dsblcls">
					  <?php
                    if (isset($_GET['tbl_id'])) {
                      $lsnengid = $row->lisondoc;
                      $lsnengqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='$lsnengid'");
                      $gtlsneng = mysqli_fetch_object($lsnengqr);
                      echo "<option value='".$gtlsneng->id."'>".$gtlsneng->fullname."</option>";
                    }
                  ?>
                    <option value="">--- Select Liasion Executive ---</option>
                  <?php
                    $lsnqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' ORDER BY `fullname` ASC");
                    while ($getlsn = mysqli_fetch_object($lsnqr)) {
                      echo "<option value='".$getlsn->id."'>".$getlsn->fullname."</option>";
                    }
                  ?>
				  </select>
			       </div>
			     </div>
			  <div class="col-lg-4 col-md-6">
			    <div class="form-group">
			      <label for="lisonagt">Liasion Agent </label>
			        <input type="text" class="form-control dsblcls" name="lisonagt" id="lisonagt" placeholder="Enter The Liasion Agent" value="<?php if(isset($_GET['tbl_id'])) { echo $row->lisonagt; } ?>" autocomplete="off">
			    </div>
			   </div>     
			  </div>
			  <div class="col-lg-12">
			    <div class="col-lg-4 col-md-6">
			      <div class="form-group">
			       <label for="submode">Submission Mode</label>
			       <input type="text" class="form-control" name="submode" id="submode" autocomplete="off" value="<?php if(isset($_GET['tbl_id'])){ echo $row->submode;}else{ echo $fthsrch->tndrsubmode; } ?>" readonly>
			      </div>
			     </div>
			     <div class="col-lg-4 col-md-6">
			      <div class="form-group">
			        <label for="anpblmon">Any Problem Online </label>
			          <input type="text" class="form-control dsblcls" name="anpblmon" id="anpblmon" placeholder="Enter The Any Problem Online"  value="<?php if(isset($_GET['tbl_id'])) { echo $row->anpblmon; } ?>">
			       </div>
			     </div>
			  <div class="col-lg-4 col-md-6">
			    <div class="form-group">
			      <label for="hlpdk">Help Desk </label>
			        <input type="text" class="form-control dsblcls" name="hlpdk" id="hlpdk" placeholder="Enter The Help Desk" value="<?php if(isset($_GET['tbl_id'])) { echo $row->hlpdk; } ?>" >
			    </div>
			   </div>     
			  </div>
			  <div class="col-lg-12">
			  <div class="col-lg-3 col-md-6">
                <div class="form-group">
				<label for="tndqnty">Tender Quantity</label>
                  <input type="text" name="tndqnty" id="tndqnty" class="form-control"  value="<?php if(isset($_GET['tbl_id'])){ echo $row->tndqnty;}else{ echo $fthsrch->estquan;} ?>" placeholder="Enter The Tender Quantity"  autocomplete="off" readonly>
                </div>
              </div>
			  <div class="col-lg-3 col-md-6">
                <div class="form-group">
				<label for="tndvle"> Tender Value</label>
				 <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" name="tndvle" id="tndvle" class="form-control"   placeholder="Enter The Value"  value="<?php if(isset($_GET['tbl_id'])){ echo $row->tndvle; }else{ echo $fthsrch->inrecost; } ?>" autocomplete="off" readonly>
				  </div>
                </div>
              </div>
			   <div class="col-lg-3 col-md-6">
                <div class="form-group">
				<label for="apldqnty">Applied Quantity</label>
                  <input type="text" name="apldqnty" id="apldqnty" class="form-control dsblcls"  placeholder="Enter The Applied Quantity " value="<?php if(isset($_GET['tbl_id'])) { echo $row->apldqnty; } ?>"  autocomplete="off">
                </div>
              </div>
			   <div class="col-lg-3 col-md-6">
                <div class="form-group">
				<label for="apldvle">Applied Value</label>
				 <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" name="apldvle" id="apldvle" class="form-control dsblcls" placeholder="Enter The Value " value="<?php if(isset($_GET['tbl_id'])) { echo $row->apldvle; } ?>" autocomplete="off">
				  </div>
                </div>
              </div>
			  
			  </div>
	
			   <div class="col-lg-12">
			  <div class="col-lg-3 col-md-6">
                <div class="form-group">
				<label for="emdvle">EMD Value</label>
				 <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" name="emdvle" id="emdvle" class="form-control dsblcls" placeholder="Enter The EMD Value" value="<?php if(isset($_GET['tbl_id'])){ echo $row->emdvle; }else{ echo $fthsrch->secdpst; } ?>"  autocomplete="off">
				  </div>
                </div>
              </div>
			  <div class="col-lg-3 col-md-6">
                <div class="form-group">
				<label for="emdshp">EMD Value Shape</label>
                  <input type="text" name="emdshp" id="emdshp" class="form-control" placeholder="Enter The Shape"  value="<?php if(isset($_GET['tbl_id'])){ echo $row->emdshp; }else{ echo $fthsrch->emdshp; } ?>" autocomplete="off" readonly>
                </div>
              </div>
			  
			  <div class="col-lg-3 col-md-6">
                <div class="form-group">
				<label for="docfee">Document Fee</label>
				 <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" name="docfee" id="docfee" class="form-control dsblcls" placeholder="Enter The Document Fee" value="<?php if(isset($_GET['tbl_id'])) { echo $row->docfee; } ?>" autocomplete="off">
				  </div>
                </div>
              </div>
			    <div class="col-lg-3 col-md-6">
                <div class="form-group">
				<label for="docshp">Document Fee Shape</label>
                  <input type="text" name="docshp" id="docshp" class="form-control dsblcls" placeholder="Enter The Shape" value="<?php if(isset($_GET['tbl_id'])) { echo $row->docshp; } ?>" autocomplete="off">
                </div>
              </div>
			  
			   </div>
			 
			  <div class="col-lg-12">
			  <div class="col-lg-3 col-md-6">
                <div class="form-group">
				<label for="prcsfee">Processing Fee</label>
				 <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" name="prcsfee" id="prcsfee" class="form-control dsblcls" placeholder="Enter The Processing Fee" value="<?php if(isset($_GET['tbl_id'])) { echo $row->prcsfee; } ?>" autocomplete="off">
				  </div>
                </div>
              </div>
			  <div class="col-lg-3 col-md-6">
                <div class="form-group">
				<label for="prcshp">Processing Fee Shape</label>
                  <input type="text" name="prcshp" id="prcshp" class="form-control dsblcls" placeholder="Enter The Shape" value="<?php if(isset($_GET['tbl_id'])) { echo $row->prcshp; } ?>" autocomplete="off">
                </div>
              </div>
			  
			  <div class="col-lg-3 col-md-6">
                <div class="form-group">
				<label for="rgstfee">Registration Fee</label>
				 <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                  <input type="text" name="rgstfee" id="rgstfee" class="form-control dsblcls"  placeholder="Enter The Registration Fee" value="<?php if(isset($_GET['tbl_id'])) { echo $row->rgstfee; } ?>" autocomplete="off">
				  </div>
                </div>
              </div>
			     <div class="col-lg-3 col-md-6">
                <div class="form-group">
				     <label for="rgstshp">Registration Fee Shape</label>
                  <input type="text" name="rgstshp" id="rgstshp" class="form-control dsblcls" placeholder="Enter The Shape" value="<?php if(isset($_GET['tbl_id'])) { echo $row->rgstshp; } ?>" autocomplete="off">
                </div>
              </div>
			  
			  </div>
			  

            </fieldset>
            <!-- END OF TENDER DETAILS -->
			<!-- START OF SEARCH DETAILS -->
			<fieldset style="margin-left: 10px;">
			<legend><h5><b style="color: #752c2c;">Bidding Details:</b></h5></legend>
			<div class="col-lg-12" style="margin-top:10px; margin-bottom: 10px;">
                <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="bidcmpny">Bidding Company</label>
                    <select class="form-control dsblcls" name="bidcmpny" id="bidcmpny" autocomplete="off">
                      <?php
                        if (isset($_GET['tbl_id'])) {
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
                    <select class="form-control dsblcls" name="jvrq" id="jvrq" autocomplete="off">
                      <?php
                      if (isset($_GET['tbl_id'])) {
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
                      <input type="text" class="form-control" name="jvname" id="jvname" placeholder="Mention The JV Name" value="<?php if(isset($_GET['tbl_id'])) { echo $row->jvname; } ?>" autocomplete="off">
                    </div>
                  </div>
				  
				  
			     <div id="scpwrkd" class="col-lg-4 addScpWrk">
					<?php if (!isset($_GET['tbl_id'])) { ?>
                      <div class="col-lg-10 col-md-8">
                        <div class="form-group">
                          <label for="scpwrk">Scope Of Work For JV</label>
                          <input type="text" class="form-control" name="scpwrk[]" id="scpwrk" placeholder="Mention The Scope of Work For JV" autocomplete="off">
                        </div>
                      </div>
					   <?php } ?>
                      <div class="col-lg-1 col-md-4">
                        <div class="form-group">
                          <label>Add</label>
                          <div id="AddScW">
                            <button class="btn btn-primary AddScW"><strong>+</strong></button>
                          </div>
                        </div>
                      </div> </br></br></br></br></br>
                    
                    <!-- Division for EDIT -->      
                    <?php 
                    if (isset($_GET['tbl_id'])) {
                      $scpwqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_workscope` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['tbl_id']);
                      
                      $count_scpw = mysqli_num_rows($scpwqry);
                      
                      if($count_scpw > 0) {
                        $x = 1;
                        while($gtscpw=mysqli_fetch_object($scpwqry)) {
                    ?>
                  <div id="append8"  style="margin:auto;">
                   <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                    <div class="col-lg-10">
                      <div class="form-group">
					  <label for="scpwrk">Scope Of Work For JV</label>
                        <input type="text" class="form-control dsblcls" name="scpwrk[]" id="scpwrk" value="<?php echo $gtscpw->scpwrk; ?>">

                      </div>
                    </div>
                    <button class="btn btn-danger remove_scpwrk" style="margin-top: 25px;"><strong>X</strong></button>
                  </div>
                  <!-- // -->
                  <?php $x++; } } else{ ?>

                  <div id="append8"  style="margin:auto;">
                   <input type="hidden" name="unique_code" id="unique_code" value="<?php echo $row->unique_code; ?>">
                    <div class="col-lg-10">
                      <div class="form-group">
                       <label for="scpwrk">Scope Of Work For JV</label>
                        <input type="text" class="form-control dsblcls" name="scpwrk[]" id="scpwrk" placeholder="Mention The Scope of Work For JV" value="">
                      </div>
                    </div>
                   
                  </div>

                  <?php } } ?>
                  </div>
               
				<!--End of Scope Of Work  -->
				
								<!-- Start of check list  -->
				
                  <div class="col-lg-4">
                  <div class="form-group">
                    <label for="chklst">Check List Prepared ?</label>
                    <select class="form-control ntdsblcls" name="chklst" id="chklst" autocomplete="off">
                      <?php
                        if (isset($_GET['tbl_id'])) {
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
             
                <div  id="rev" class="col-lg-4 addLists">
                    <div class="col-lg-10">
                      <div class="form-group">
					  <?php if(!isset($_GET['tbl_id'])) { ?>
                        <label for="upldlstsht">Upload Check list </label>
                      
                        <input type="file" class="form-control" name="upldlstsht[]" id="upldlstsht" autocomplete="off">
					  <?php } ?>
                      </div>
                    </div>
                    <div class="col-lg-2 col-md-4">
                      <div class="form-group">
                        <label>Add </label>
                        <div id="Add">
                          <button class="btn btn-primary Add" id="add"><strong>+</strong></button>
                        </div>
                      </div>
                    </div>
                  
                  <!-- Division for EDIT -->       
                  <?php 
                    if (isset($_GET['tbl_id'])) {
                      $chklstqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_checklist` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['tbl_id']);
                      
                      $count_chklst = mysqli_num_rows($chklstqry);
                      
                      if($count_chklst > 0) {
                        $x = 1;
                        while($gtchklst=mysqli_fetch_object($chklstqry)) {
                  ?>
                  <div id="append"  style="margin: auto;">
                   <div class="col-lg-8 col-md-8">
                      <div class="form-group">
                        <input type="text" class="form-control ntdsblcls" name="upldlstsht[]" id="upldlstsht" value="<?php echo $gtchklst->upldlstsht;?>" readonly>
                      </div>
                    </div>
<!--                    <div class="col-lg-8">
                     <div class="form-group">
                      <label for="upldlstsht">Attachment</label>
                      <?php 
                        //if (isset($_GET['tbl_id'])) {
                          //if($gtchklst->upldlstsht !='') { 
                      ?>
                        <input type="text" class="form-control ntdsblcls ntdsblad" name="oldupldlstsht[]" id="oldupldlstsht" value="<?php //echo $gtchklst->upldlstsht; ?>" readonly>
                      <input type="hidden" class="form-control ntdsblcls ntdsblad" name="upldlstsht_u[]" value="<?php //echo $gtchklst->upldlstsht; ?>">
                      <?php //} else { ?>
                        <input type="hidden" class="form-control ntdsblcls ntdsblad" name="upldlstsht_u[]" value="">
                      <?php //} } ?>
                      <input type="file" class="form-control ntdsblcls ntdsblad" name="upldlstsht[]" id="upldlstsht">
                    </div>
                  </div> -->
                    <input type="hidden" class="form-control" name="hidden_fieldcl_id[]" id="hidden_fieldcl_id" value="<?php echo $gtchklst->id;?>">
                    <?php if($x > 1) {?>
                    <button class="btn btn-danger remove_list" style="margin-top: 24px;"><strong>X</strong></button>
                  <?php } ?>
                  </div>
                  <!-- // -->
                  <?php $x++; } } else { ?>
               <div id="append"  style="margin: auto;">
                    <div class="col-lg-10">
                      <div class="form-group">
                  <label for="upldlstsht">Upload Check list </label>
            
                        <input type="file" class="form-control ntdsblcls" name="upldlstsht[]" id="upldlstsht">
                      </div>
                    </div>
                  </div>
                  <?php } } ?>
                </div>
				  
			 </div>
			 

            
              <!-- End of Uplaod Check List/Bid Sheet Append -->
			  
			  
			  	<!--Start Of Corrigendum Date -->
			  
			  <div class="addCrgdmdt">
			  <legend><h6>Corrigendum Date Extension</h6></legend>
			 <?php if (!isset($_GET['tbl_id'])) { ?>
			  
				<div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="onlstdtc">Last Date Online</label>
					 <div class='input-group date' id='datetimepicker2'>
                    <input type="text" name="onlstdtc[]" id="onlstdtc" class="form-control" autocomplete="off" placeholder="YYYY-MM-DD" value="<?php echo $fthsrch->onsubdt; ?>" readonly >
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
                    <input type="text" name="offlstdtc[]" id="offlstdtc" class="form-control" autocomplete="off" placeholder="YYYY-MM-DD" value="<?php echo $fthsrch->offsubdt; ?>" readonly >
					<span class="input-group-addon">
                              <span class="glyphicon glyphicon-calendar"></span>
                            </span>
					</div>
                  </div>
                </div>
				
				  <?php } ?>
                  <div class="col-lg-4 col-md-2">
                    <div class="form-group">
                      <label>Add</label>
                      <div id="AddCDT">
                        <a href="javascript:void(0)" class="btn btn-primary AddCDT" id="add">+</a>
                      </div>
                    </div>
                  </div>
				
				
				<!-- Division for EDIT -->       
              <?php 
                    if (isset($_GET['tbl_id'])) {
                      $cdateqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_crgdmdate` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['tbl_id']);
                      
                      $count_cdt = mysqli_num_rows($cdateqry);
					  //echo $count_cdt;
                      
                      if($count_cdt > 0) {
                        $x = 1;
                        while($gtdt=mysqli_fetch_object($cdateqry)) {
							//echo $gtdt;
                    ?>
			   <div id="append14" class="col-lg-12" style="margin: auto;">
                  <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="onlstdtc"> Last Date Online</label>
					 <div class='input-group date' id='datetimepicker2'>
                    <input type="text" name="onlstdtc[]" id="onlstdtc" class="form-control dsblcls" autocomplete="off" placeholder="YYYY-MM-DD" value="<?php echo $gtdt->onlstdtc;?>">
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
                    <input type="text" name="offlstdtc[]" id="offlstdtc" class="form-control dsblcls" autocomplete="off" placeholder="YYYY-MM-DD" value="<?php echo $gtdt->offlstdtc;?>">
					<span class="input-group-addon">
                              <span class="glyphicon glyphicon-calendar"></span>
                            </span>
					</div>
                  </div>
                </div>

                  <?php if ($x > 1) { ?>
				 
                  <button class="btn btn-danger remove_cdt" style="margin-top:22px;">X</button>
                  <?php } ?>
                
                
				 </div>
              <?php $x++; } } else{ ?>
			  
              <div id="append14" class="col-lg-12" style="margin: auto;">
                  <div class="col-lg-4 col-md-6">
                  <div class="form-group">
                    <label for="onlstdtc">Last Date Online</label>
					 <div class='input-group date' id='datetimepicker2'>
                    <input type="text" name="onlstdtc[]" id="onlstdtc" class="form-control dsblcls" autocomplete="off" placeholder="DD-MM-YYYY" value="">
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
                    <input type="text" name="offlstdtc[]" id="offlstdtc" class="form-control dsblcls" autocomplete="off" placeholder="DD-MM-YYYY" value="">
					<span class="input-group-addon">
                              <span class="glyphicon glyphicon-calendar"></span>
                            </span>
					</div>
                  </div>
                </div>
				 </div>
				<?php } } ?>
				</div>
			  
			 <!-- End Of Corrigendum Date -->
                
				     <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            
                            <!-- .panel-heading -->
                            <div class="panel-body">
                                <div class="panel-group" id="accordion">
								
								
								 <div class="panel panel-default">
                                       <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">Technical</a>
                                            </h4>
                                        </div>
										
                                        <div id="collapseOne" class="panel-collapse collapse">
                                            <div class="panel-body">
                                              
				<!--Technical Documents -->
			 <div class="addTechDocs">
			   <div class="col-lg-12" style="margin-top: 10px; ">
				<legend><h6>Technical Documents</h6></legend>
      
                <?php if (!isset($_GET['tbl_id'])) { ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="docname">Requirement</label>
                      <input type="text" class="form-control" name="docname[]" id="docname" placeholder="Mention The Requirement" autocomplete="off">
                    </div>
                  </div>
                 <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="rfcpgno">Reference Page No. </label>
                      <input type="text" class="form-control" name="rfcpgno[]" id="rfcpgno" placeholder="Mention The Reference Page No" autocomplete="off">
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
                          <input type="text" name="tprsp[]" id="tprsp" class="form-control ntdsblad" placeholder="Mention The Person Responsable" autocomplete="off">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="tupdoc">Upload Document</label>
                          <input type="file" name="tupdoc[]" id="tupdoc" class="form-control ntdsblad">
                        </div>
                      </div>
					   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="trmk">Remark</label>
                          <input type="text" name="trmk[]" id="trmk" class="form-control ntdsblad" placeholder="Mention The Remark" autocomplete="off">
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
                    if (isset($_GET['tbl_id'])) {
                      $tchdqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_techdocs` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['tbl_id']);
                      
                      $count_tchd = mysqli_num_rows($tchdqry);
					  //echo $count_tchd;
                      
                       if($count_tchd > 0) {
                        $x = 1;
                        while($gttchd=mysqli_fetch_object($tchdqry)) {
							//echo $gttchd;
                    ?>
                <div id="append2" class="col-lg-12" style="margin: auto;">
				        
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="docname">Requirement</label>
                      <input type="text" class="form-control dsblcls" name="docname[]" id="docname" placeholder="Mention The Requirement" value="<?php echo $gttchd->docname;?>" autocomplete="off" >
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="rfcpgno">Reference Page No.</label>
                      <input type="text" class="form-control dsblcls" name="rfcpgno[]" id="rfcpgno" placeholder="Mention The Reference Page No." value="<?php echo $gttchd->rfcpgno;?>" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="uptechdocs">Attachment</label>
                      <?php 
                        if (isset($_GET['tbl_id'])) {
                          if($gttchd->uptechdocs !='') { 
                      ?>
                        <input type="text" class="form-control dsblcls" name="olduptechdocs[]" id="olduptechdocs" value="<?php echo $gttchd->uptechdocs; ?>" row="2" readonly>
                      <input type="hidden" class="form-control dsblcls" name="uptechdocs_u[]" value="<?php echo $gttchd->uptechdocs; ?>" >
                      <?php } else { ?>
                        <input type="hidden" class="form-control dsblcls" name="uptechdocs_u[]"  value="">
                      <?php } } ?>
                      <input type="file" class="form-control dsblcls" name="uptechdocs[]" id="uptechdocs" row="2">
                    </div>
                  </div>
				       <div class="col-lg-3">
                        <div class="form-group">
                          <label for="tdisos">Document In Support Of Eligibility</label>
                          <input type="text" name="tdisos[]" id="tdisos" class="form-control dsblcls" placeholder="Mention The Document In Support Of Eligibility" value="<?php echo $gttchd->tdisos;?>" autocomplete="off">
                        </div>
                      </div><br><br>
                      <div class="col-lg-4">
                        <div class="form-group">
                          <label for="tprsp">Person Responsable</label>
                          <input type="text" name="tprsp[]" id="tprsp" class="form-control ntdsblcls ntdsblad" placeholder="Mention The Person Responsable" value="<?php echo $gttchd->tprsp;?>" autocomplete="off">
                        </div>
                      </div>
                     <div class="col-lg-3">
                     <div class="form-group">
                      <label for="tupdoc">Attachment</label>
                      <?php 
                        if (isset($_GET['tbl_id'])) {
                          if($gttchd->tupdoc !='') { 
                      ?>
                        <input type="text" class="form-control ntdsblcls ntdsblad" name="oldtupdoc[]" id="oldtupdoc" value="<?php echo $gttchd->tupdoc; ?>" readonly>
                      <input type="hidden" class="form-control ntdsblcls ntdsblad" name="tupdoc_u[]" value="<?php echo $gttchd->tupdoc; ?>">
                      <?php } else { ?>
                        <input type="hidden" class="form-control ntdsblcls ntdsblad" name="tupdoc_u[]" value="">
                      <?php } } ?>
                      <input type="file" class="form-control ntdsblcls ntdsblad" name="tupdoc[]" id="tupdoc">
                    </div>
                  </div>
			          <div class="col-lg-3">
                    <div class="form-group">
                      <label for="trmk">Remark</label>
                       <input type="text" name="trmk[]" id="trmk" class="form-control ntdsblcls ntdsblad" placeholder="Mention The Remark" value="<?php echo $gttchd->trmk;?>" autocomplete="off">
                      </div>
						      </div>
						      <input type="hidden" class="form-control" name="hidden_field_id[]" id="hidden_field_id" value="<?php echo  $gttchd->id; ?>">
                  <?php if (($x > 1) && $gttchd->tchtype){ ?>
				 
                  <button class="btn btn-danger remove_tchdoc" style="margin-top:45px;">X</button>
                  <?php } ?>
				     </div>
              <?php $x++; } } else { ?>


             <div id="append2" class="col-lg-12" style="margin: auto;">
             
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="docname">Requirement</label>
                      <input type="text" class="form-control dsblcls" name="docname[]" id="docname" placeholder="Mention The Requirement" value="" autocomplete="off" >
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6 ">
                    <div class="form-group">
                      <label for="rfcpgno">Reference Page No.</label>
                      <input type="text" class="form-control dsblcls" name="rfcpgno[]" id="rfcpgno"   placeholder="Mention The Reference Page No." value="" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="uptechdocs">Attachment</label>
                      <input type="file" class="form-control dsblcls" name="uptechdocs[]" id="uptechdocs" rows="2">
                    </div>
                  </div>
                  <div class="col-lg-3">
                        <div class="form-group">
                          <label for="tdisos">Document In Support Of Eligibility</label>
                          <input type="text" name="tdisos[]" id="tdisos" class="form-control dsblcls" placeholder="Mention The Document In Support Of Eligibility" value="" autocomplete="off">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="tprsp">Person Responsable</label>
                          <input type="text" name="tprsp[]" id="tprsp" class="form-control ntdsblcls ntdsblad" placeholder="Mention The Person Responsable" value="" autocomplete="off">
                        </div>
                      </div>
                     <div class="col-lg-3">
                     <div class="form-group">
                      <label for="tupdoc">Attachment</label>
                      <input type="file" class="form-control ntdsblcls ntdsblad" name="tupdoc[]" id="tupdoc">
                    </div>
                  </div>
             <div class="col-lg-3">
                        <div class="form-group">
                          <label for="trmk">Remark</label>
                          <input type="text" name="trmk[]" id="trmk" class="form-control ntdsblcls ntdsblad" placeholder="Mention The Remark" value="" autocomplete="off">
                        </div>
             </div>
      
                
                <!-- // -->
         </div>
              <?php } } ?>
             
			</div>
			<!--End of Technical Document -->
											
											
										<!--Technical Corrigendum -->
										  <div class="addCTechDocs">
										   <div class="col-lg-12" style="margin-top: ">
											<legend><h6>Technical Corrigendum  </h6></legend>
											
											<?php if (!isset($_GET['tbl_id'])) { ?>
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
													  <input type="text" name="ctprsp[]" id="ctprsp" class="form-control ntdsblad" placeholder="Mention The Person Responsable" autocomplete="off">
													</div>
												  </div>
												  <div class="col-lg-3">
													<div class="form-group">
													  <label for="ctupdoc">Upload Document</label>
													  <input type="file" name="ctupdoc[]" id="ctupdoc" class="form-control ntdsblad">
													</div>
												  </div>
												   <div class="col-lg-3">
													<div class="form-group">
													  <label for="ctrmk">Remark</label>
													  <input type="text" name="ctrmk[]" id="ctrmk" class="form-control ntdsblad" placeholder="Mention Remark" autocomplete="off">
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
												if (isset($_GET['tbl_id'])) {
												  $tcrghdqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_tcrgndm` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['tbl_id']);
												  
												  $count_tchd = mysqli_num_rows($tcrghdqry);
												  //echo $count_tchd;
												  
												  if($count_tchd > 0) {
													$x = 1;
													while($gtchcrg=mysqli_fetch_object($tcrghdqry)) {
														//echo $gttchd;
												?>
											<div id="append11" class="col-lg-12" style="margin: auto;">
											
											  <div class="col-lg-3">
												<div class="form-group">
												  <label for="cdocname">Requirement</label>
												  <input type="text" class="form-control dsblcls" name="cdocname[]" id="cdocname" placeholder="Mention The Requirement" value="<?php echo $gtchcrg->cdocname;?>" autocomplete="off">
												</div>
											  </div>
											  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
												<div class="form-group">
												  <label for="crfcpgno">Reference Page No.</label>
												  <input type="text" class="form-control dsblcls" name="crfcpgno[]" id="crfcpgno" placeholder="Mention The Reference Page No" rows="2" value="<?php echo $gtchcrg->crfcpgno;?>"  autocomplete="off">
												</div>
											  </div>
											  <div class="col-lg-3">
												<div class="form-group">
												  <label for="cuptechdocs">Attachment</label>
												  <?php 
													if (isset($_GET['tbl_id'])) {
													  if($gtchcrg->cuptechdocs !='') { 
												  ?>
													<input type="text" class="form-control dsblcls" name="oldcuptechdocs[]" id="oldcuptechdocs" value="<?php echo $gtchcrg->cuptechdocs; ?>" readonly>
												  <input type="hidden" class="form-control dsblcls" name="cuptechdocs_u[]" value="<?php echo $gtchcrg->cuptechdocs; ?>">
												  <?php } else { ?>
													<input type="hidden" class="form-control dsblcls" name="cuptechdocs_u[]" value="">
												  <?php } } ?>
												  <input type="file" class="form-control dsblcls" name="cuptechdocs[]" id="cuptechdocs" >
												</div>
											  </div>
												 <div class="col-lg-3">
													<div class="form-group">
													  <label for="ctdisos">Document In Support Of Eligibility</label>
													  <input type="text" name="ctdisos[]" id="ctdisos" class="form-control dsblcls" placeholder="Mention The Document In Support Of Eligibility" value ="<?php echo $gtchcrg->ctdisos ?>" autocomplete="off">
													</div>
												  </div>
												  <div class="col-lg-4">
													<div class="form-group">
													  <label for="ctprsp">Person Responsable</label>
													  <input type="text" name="ctprsp[]" id="ctprsp" class="form-control ntdsblcls ntdsblad" placeholder="Mention The Person Responsable" value ="<?php echo $gtchcrg->ctprsp  ?>" autocomplete="off">
													</div>
												  </div>
												   <div class="col-lg-3">
													<div class="form-group">
													  <label for="ctupdoc">Upload Document</label>
													  <?php 
													if (isset($_GET['tbl_id'])) {
													  if($gtchcrg->ctupdoc !='') { 
												  ?>
													  <input type="text" class="form-control ntdsblcls ntdsblad" name="oldctupdoc[]" id="oldctupdoc" value="<?php echo $gtchcrg->ctupdoc; ?>" readonly>
													  <input type="hidden" class="form-control ntdsblcls ntdsblad" name="ctupdoc_u[]" value="<?php echo $gtchcrg->ctupdoc; ?>">
													   <?php } else { ?>
													<input type="hidden" class="form-control ntdsblcls ntdsblad" name="ctupdoc_u[]" value="">
												  <?php } } ?>
												  <input type="file" class="form-control ntdsblcls ntdsblad" name="ctupdoc[]" id="ctupdoc">
													</div>
												  </div>
												   <div class="col-lg-3">
													<div class="form-group">
													  <label for="ctrmk">Remark</label>
													  <input type="text" name="ctrmk[]" id="ctrmk" class="form-control ntdsblcls ntdsblad" placeholder="Mention The Remark" value="<?php echo $gtchcrg->ctrmk ?>" autocomplete="off">
													</div>
												</div>
												 <input type="hidden" class="form-control" name="hidden_fieldc_id[]" id="hidden_fieldc_id" value="<?php echo $gtchcrg->id; ?>">
												 <?php if (($x > 1) && $gtchcrg->tchctype==2)  { ?>
											  <button class="btn btn-danger remove_tchcdoc" style="margin-top:50px;">X</button>
											  <?php } ?>
											 
											 </div>
											 <!-- // -->
											<?php $x++; } } else{ ?>
											  <div id="append11" class="col-lg-12" style="margin: auto;">
											
											  <div class="col-lg-3">
												<div class="form-group">
												  <label for="cdocname">Requirement</label>
												  <input type="text" class="form-control dsblcls" name="cdocname[]" id="cdocname" placeholder="Mention The Requiremen" value="" autocomplete="off" >
												</div>
											  </div>
											  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
												<div class="form-group">
												  <label for="crfcpgno">Reference Page No.</label>
												  <input type="text" class="form-control dsblcls" name="crfcpgno[]" id="crfcpgno" placeholder="Mention The Reference Page No" value=""  autocomplete="off">
												</div>
											  </div>
											  <div class="col-lg-3">
												<div class="form-group">
												  <label for="cuptechdocs">Attachment</label>
												  <input type="file" class="form-control dsblcls" name="cuptechdocs[]" id="cuptechdocs" rows="2">
												</div>
											  </div>
												 <div class="col-lg-3">
													<div class="form-group">
													  <label for="ctdisos">Document In Support Of Eligibility</label>
													  <input type="text" name="ctdisos[]" id="ctdisos" class="form-control dsblcls" placeholder="Mention The Document In Support Of Eligibility" value ="" autocomplete="off">
													</div>
												  </div>
												  <div class="col-lg-3">
													<div class="form-group">
													  <label for="ctprsp">Person Responsable</label>
													  <input type="text" name="ctprsp[]" id="ctprsp" class="form-control ntdsblcls ntdsblad" placeholder="Mention The Person Responsable" value ="" autocomplete="off">
													</div>
												  </div>
												   <div class="col-lg-3">
													<div class="form-group">
													  <label for="ctupdoc">Upload Document</label>
												  <input type="file" class="form-control ntdsblcls ntdsblad" name="ctupdoc[]" id="ctupdoc">
													</div>
												  </div>
												   <div class="col-lg-3">
													<div class="form-group">
													  <label for="ctrmk">Remark</label>
													  <input type="text" name="ctrmk[]" id="ctrmk" class="form-control ntdsblcls ntdsblad" placeholder="Mention The Remark" value="" autocomplete="off">
													</div>
												</div>
											 </div>
											
											<?php }} ?>
											
										   </div>
										  									   
										   
										<!--End of Technical Corrigendum -->
									
											  
                                            </div>
	
                                        </div>
                                    </div>
								
								
								    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">Financial</a>
                                            </h4>
                                        </div>
                                        <div id="collapseTwo" class="panel-collapse collapse">
                                            <div class="panel-body">
                                                              <!--Start Of Financial  Documents -->
			<div class="addFinDocs">
			<div class="col-lg-12" style="margin-top: 10px;">
				<legend><h6>Financial  Documents</h6></legend>
                
                <?php if (!isset($_GET['tbl_id'])) { ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="docnamef">Requirement</label>
                      <input type="text" class="form-control" name="docnamef[]" id="docnamef" placeholder="Mention The Requirement" autocomplete="off">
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
                          <input type="text" name="ftprsp[]" id="ftprsp" class="form-control ntdsblad" placeholder="Person Responsable" autocomplete="off">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ftupdoc">Upload Document</label>
                          <input type="file" name="ftupdoc[]" id="ftupdoc" class="form-control ntdsblad">
                        </div>
                      </div>
					   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ftrmk">Remark</label>
                          <input type="text" name="ftrmk[]" id="ftrmk" class="form-control ntdsblad" placeholder="Mention Remark" autocomplete="off">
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
                    if (isset($_GET['tbl_id'])) {
                      $findqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_findocs` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['tbl_id']);
                      
                      $count_find = mysqli_num_rows($findqry);
                      
                      if($count_find > 0) {
                        $x = 1;
                        while($gtfind=mysqli_fetch_object($findqry)) {
                    ?>
                <div id="append4" class="col-lg-12" style="margin: auto;">
				
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="docnamef">Requirement</label>
                      <input type="text" class="form-control dsblcls" name="docnamef[]" id="docnamef" placeholder="Mention The Requirement" value="<?php echo $gtfind->docnamef;?>" autocomplete="off" >
                    </div>
                  </div>
				  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="frfcpgno">Reference Page No.</label>
                      <input type="text" class="form-control dsblcls" name="frfcpgno[]" id="frfcpgno" placeholder=" Mention The Reference Page No"  value="<?php echo $gtfind->frfcpgno;?>" autocomplete="off">
                    </div>
                  </div>
                  
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="upfindocs">Attachment</label>
                       <?php 
                        if (isset($_GET['tbl_id'])) {
                          if($gtfind->upfindocs !='') { 
                      ?>
                        <input type="text" class="form-control dsblcls" name="oldupfindocs[]" id="oldupfindocs" value="<?php echo $gtfind->upfindocs; ?>" readonly>
                      <input type="hidden" class="form-control dsblcls" name="upfindocs_u[]" value="<?php echo $gtfind->upfindocs; ?>">
                      <?php } else { ?>
                        <input type="hidden" class="form-control dsblcls" name="upfindocs_u[]"  value="">
                      <?php } } ?>
                      <input type="file" class="form-control dsblcls" name="upfindocs[]" id="upfindocs">
                    </div>
                  </div>
				  <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ftdisos">Document In Support Of Eligibility</label>
                          <input type="text" name="ftdisos[]" id="ftdisos" class="form-control dsblcls" placeholder="Mention The Support Of Eligibility" value="<?php echo $gtfind->ftdisos;?>" row="2" autocomplete="off">
                        </div>
                      </div>
					  <div class="col-lg-4">
                        <div class="form-group">
                          <label for="ftprsp">Person Responsable</label>
                          <input type="text" name="ftprsp[]" id="ftprsp" class="form-control ntdsblcls ntdsblad" placeholder="Person Responsable" value="<?php echo $gtfind->ftprsp;?>" autocomplete="off">
						  </div>
						  </div>
					<div class="col-lg-3">
                    <div class="form-group">
                      <label for="ftupdoc">Attachment</label>
                       <?php 
                        if (isset($_GET['tbl_id'])) {
                          if($gtfind->ftupdoc !='') { 
                      ?>
                        <input type="text" class="form-control ntdsblcls ntdsblad" name="oldftupdoc[]" id="oldupfindocs" value="<?php echo $gtfind->ftupdoc; ?>" readonly>
                      <input type="hidden" class="form-control ntdsblcls ntdsblad" name="ftupdoc_u[]" value="<?php echo $gtfind->ftupdoc; ?>">
                      <?php } else { ?>
                        <input type="hidden" class="form-control ntdsblcls ntdsblad" name="ftupdoc_u[]" value="">
                      <?php } } ?>
                      <input type="file" class="form-control ntdsblcls ntdsblad" name="ftupdoc[]" id="ftupdoc">
                    </div>
                  </div>
						   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ftrmk">Remark</label>
                          <input type="text" name="ftrmk[]" id="ftrmk" class="form-control ntdsblcls ntdsblad" placeholder="Mention Remark" value="<?php echo $gtfind->ftrmk;?>" autocomplete="off">
                        </div>
                      </div>
                      <input type="hidden" class="form-control" name="hidden_fieldf_id[]" id="hidden_fieldf_id" value="<?php echo $gtfind->id; ?>">
                        
                  <?php if (($x > 1) && $gtfind->fnctype==2) { ?>
                  <button class="btn btn-danger remove_findoc" style="margin-top:50px;">X</button>
                  <?php } ?>
                
				
                <!-- // -->
				 </div>
              <?php $x++; } } else { ?>
			  <div id="append4" class="col-lg-12" style="margin: auto;">
				
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="docnamef">Requirement</label>
                      <input type="text" class="form-control dsblcls" name="docnamef[]" id="docnamef" placeholder="Mention The Requirement  " value="" autocomplete="off">
                    </div>
                  </div>
				  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="frfcpgno">Reference Page No.</label>
                      <input type="text" class="form-control dsblcls" name="frfcpgno[]" id="frfcpgno" placeholder="Mention The DReference Page No"  value="" autocomplete="off">
                    </div>
                  </div>
                  
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="upfindocs">Attachment</label>
                      <input type="file" class="form-control dsblcls" name="upfindocs[]" id="upfindocs" rows="2">
                    </div>
                  </div>
				  <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ftdisos">Document In Support Of Eligibility</label>
                          <input type="text" name="ftdisos[]" id="ftdisos" class="form-control dsblcls" placeholder="Mention The Support Of Eligibility" value= "" autocomplete="off">
                        </div>
                      </div>
					  <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ftprsp">Person Responsable</label>
                          <input type="text" name="ftprsp[]" id="ftprsp" class="form-control ntdsblcls ntdsblad" placeholder="Person Responsable" value="" autocomplete="off">
						  </div>
						  </div>
					<div class="col-lg-3">
                    <div class="form-group">
                      <label for="ftupdoc">Attachment</label>
                       
                      <input type="file" class="form-control ntdsblcls ntdsblad" name="ftupdoc[]" id="ftupdoc">
                    </div>
                  </div>
						   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="ftrmk">Remark</label>
                          <input type="text" name="ftrmk[]" id="ftrmk" class="form-control ntdsblcls ntdsblad" placeholder="Mention Remark" value="" autocomplete="off">
                        </div>
                      </div>
				
                <!-- // -->
				 </div>
			  
				<?php } } ?>
               </div>
          <!--End Finacial Document -->
		  
		  	<!--Financial corrigendum -->
			  
              <div class="addCFinDocs">
				<legend><h6>Financial Corrigendum  </h6></legend>
                <div class="col-lg-12" style="margin-top: 10px; ">
                <?php if (!isset($_GET['tbl_id'])) { ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="docnamefc">Requirement</label>
                      <input type="text" class="form-control" name="docnamefc[]" id="docnamefc" placeholder="Mention The Requirement" autocomplete="off">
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
                      <input type="file" class="form-control" name="upfincdocs[]" id="upfincdocs" rows="2">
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
                          <input type="text" name="fctprsp[]" id="fctprsp" class="form-control ntdsblad" placeholder="Mention The Person Responsable" autocomplete="off">
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="form-group">
                          <label for="fctupdoc">Upload Document</label>
                          <input type="file" name="fctupdoc[]" id="fctupdoc" class="form-control ntdsblad">
                        </div>
                      </div>
					   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="fctrmk">Remark</label>
                          <input type="text" name="fctrmk[]" id="fctrmk" class="form-control ntdsblad" placeholder="Mention The Remark" autocomplete="off">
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
                    if (isset($_GET['tbl_id'])) {
                      $fincqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_fcrgndm` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['tbl_id']);
                      
                      $count_find = mysqli_num_rows($fincqry);
                      
                      if($count_find > 0) {
                        $x = 1;
                        while($gtfinc=mysqli_fetch_object($fincqry)) {
                    ?>
                <div id="append12" class="col-lg-12" style="margin: auto; ">
				
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="docnamefc">Requirement</label>
                      <input type="text" class="form-control dsblcls" name="docnamefc[]" id="docnamefc" placeholder="Mention The Requirement" value="<?php echo $gtfinc->docnamefc;?>">
                    </div>
                  </div>
				  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="fcrfcpgno">Reference Page No.</label>
                      <input type="text" class="form-control dsblcls" name="fcrfcpgno[]" id="fcrfcpgno"   placeholder="Mention The Reference Page No." value="<?php echo $gtfinc->fcrfcpgno;?>" >
                    </div>
                  </div>
                  
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="upfincdocs">Attachment</label>
                       <?php 
                        if (isset($_GET['tbl_id'])) {
                          if($gtfinc->upfincdocs !='') { 
                      ?>
                        <input type="text" class="form-control dsblcls" name="oldupfincdocs[]" id="oldupfincdocs" value="<?php echo $gtfinc->upfincdocs; ?>" readonly>
                      <input type="hidden" class="form-control dsblcls" name="upfincdocs_u[]"  value="<?php echo $gtfinc->upfincdocs; ?>">
                      <?php } else { ?>
                        <input type="hidden" class="form-control dsblcls" name="upfincdocs_u[]"  value="">
                      <?php } } ?>
                      <input type="file" class="form-control dsblcls" name="upfincdocs[]" id="upfincdocs">
                    </div>
                  </div>
				   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="fctdisos">Document In Support Of Eligibility</label>
                          <input type="text" name="fctdisos[]" id="fctdisos" class="form-control dsblcls" placeholder="Mention The Support Of Eligibility" value= "<?php echo $gtfinc->fctdisos;?>" >
                        </div>
                      </div>
					  <div class="col-lg-4">
                        <div class="form-group">
                          <label for="fctprsp">Person Responsable</label>
                          <input type="text" name="fctprsp[]" id="fctprsp" class="form-control ntdsblcls ntdsblad" placeholder="Mention The Person Responsable" value="<?php echo $gtfinc->fctprsp;?>" >
						  </div>
						  </div>
				  <div class="col-lg-3">
                     <div class="form-group">
                      <label for="fctupdoc">Attachment</label>
                       <?php 
                        if (isset($_GET['tbl_id'])) {
                          if($gtfinc->fctupdoc !='') { 
                      ?>
                        <input type="text" class="form-control ntdsblcls ntdsblad" name="oldfctupdoc[]" id="oldfctupdoc" value="<?php echo $gtfinc->fctupdoc; ?>" readonly>
                      <input type="hidden" class="form-control ntdsblcls ntdsblad" name="fctupdoc_u[]" value="<?php echo $gtfinc->fctupdoc; ?>">
                      <?php } else { ?>
                        <input type="hidden" class="form-control ntdsblcls ntdsblad" name="fctupdoc_u[]" value="">
                      <?php } } ?>
                      <input type="file" class="form-control ntdsblcls ntdsblad" name="fctupdoc[]" id="fctupdoc">
                    </div>
                  </div>
					<div class="col-lg-3">
                        <div class="form-group">
                          <label for="fctrmk">Remark</label>
                          <input type="text" name="fctrmk[]" id="fctrmk" class="form-control ntdsblcls ntdsblad" placeholder="Mention The Remark" value="<?php echo $gtfinc->fctrmk;?>" >
                        </div>
                      </div>
                      <input type="hidden" class="form-control" name="hidden_fieldfc_id[]" id="hidden_fieldfc_id" value="<?php echo $gtfinc->id; ?>">
                        
                    <?php if (($x > 1) && $gtfinc->fncrtype== 2) { ?>
                    <button class="btn btn-danger remove_cfindoc" style="margin-top:50px;">X</button>
                    <?php } ?>
                     
				
                      <!-- // -->
					  </div>
                   <?php $x++; } } else{ ?>
				    <div id="append12" class="col-lg-12" style="margin: auto; ">
				
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="docnamefc">Requirement</label>
                      <input type="text" class="form-control dsblcls" name="docnamefc[]" id="docnamefc" placeholder="Mention The Requirement" value="">
                    </div>
                  </div>
				  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                    <div class="form-group">
                      <label for="fcrfcpgno">Reference Page No.</label>
                      <input type="text" class="form-control dsblcls" name="fcrfcpgno[]" id="fcrfcpgno"   placeholder="Mention The Reference Page No." value="" >
                    </div>
                  </div>
                  
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="upfincdocs">Attachment</label>
                      <input type="file" class="form-control dsblcls" name="upfincdocs[]" id="upfincdocs" rows="2">
                    </div>
                  </div>
				   <div class="col-lg-3">
                        <div class="form-group">
                          <label for="fctdisos">Document In Support Of Eligibility</label>
                          <input type="text" name="fctdisos[]" id="fctdisos" class="form-control dsblcls" placeholder="Mention The Support Of Eligibility" value= "" >
                        </div>
                      </div>
					  <div class="col-lg-3">
                        <div class="form-group">
                          <label for="fctprsp">Person Responsable</label>
                          <input type="text" name="fctprsp[]" id="fctprsp" class="form-control ntdsblcls ntdsblad" placeholder="Mention The Person Responsable" value="">
						  </div>
						  </div>
				  <div class="col-lg-3">
                     <div class="form-group">
                      <label for="fctupdoc">Attachment</label>
                       
                      <input type="file" class="form-control ntdsblcls ntdsblad" name="fctupdoc[]" id="fctupdoc">
                    </div>
                  </div>
					<div class="col-lg-3">
                        <div class="form-group">
                          <label for="fctrmk">Remark</label>
                          <input type="text" name="fctrmk[]" id="fctrmk" class="form-control ntdsblcls ntdsblad" placeholder="Mention The Remark" value="" >
                        </div>
                      </div>
                        
                   
					  </div>
					<?php } } ?>
			      
                  </div>
			    
				  <!--End of Finacial Corrigendum  -->
		  
		  
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseThree">Sample Submission</a>
                                            </h4>
                                        </div>
                                        <div id="collapseThree" class="panel-collapse collapse">
                                            <div class="panel-body">
                                              
											  
			   <div   class="col-lg-12" style=" margin: 10px;">
             
              <div  class="addSpSbm">
               <legend><h6>Sample Submission</h6></legend>
				<div class="col-lg-12">
                <?php if (!isset($_GET['tbl_id'])) { ?>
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
                    if (isset($_GET['tbl_id'])) {
                      $smpsubqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_sampsub` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['tbl_id']);
                      
                      $count_smpsub = mysqli_num_rows($smpsubqry);
                      
                      if($count_smpsub > 0) {
                        $x = 1;
                        while($gtsmp=mysqli_fetch_object($smpsubqry)) {
                    ?>

					
                <div id="append10" class="col-lg-12">
				
                  <div class="col-lg-2">
                    <div class="form-group">
					<label for="smlsubdtl">Sample Name</label>
                     <input type="text" class="form-control dsblcls" name="smlsubdtl[]" id="smlsubdtl" placeholder="Mention The Sample Name"  value="<?php echo $gtsmp->smlsubdtl;?>"  autocomplete="off">
                    </div>
                  </div>
				  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smptchdtl">Technical Details</label>
                      <input type="text" class="form-control dsblcls" name="smptchdtl[]" id="smptchdtl" placeholder="Mention The  Technical Details" value="<?php echo $gtsmp->smptchdtl;?>" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smplmnf">Manufacturer</label>
                     <input type="text" class="form-control dsblcls" name="smplmnf[]" id="smplmnf" placeholder="Mention The  Manufacturer Name"   value="<?php echo $gtsmp->smplmnf;?>" autocomplete="off" >
                    </div>
                  </div>
				      <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smpadrs">Address</label>
                      <input type="text" class="form-control dsblcls" name="smpadrs[]" id="smpadrs" placeholder="Mention The Address" value="<?php echo $gtsmp->smpadrs;?>" autocomplete="off">
                    </div>
                  </div>
                  <input type="hidden" class="form-control" name="hidden_fieldsmp_id[]" id="hidden_fieldsmp_id" value="<?php echo $gtsmp->id; ?>">
                  <?php if (($x > 1) && $gtsmp->smptype==2) { ?>
                  <button class="btn btn-danger remove_smp" style="margin-top:22px;">X</button>
                  <?php } ?>
				  
                </div>
                <!-- // -->
              <?php $x++; } } else { ?>
			       <div id="append10" class="col-lg-12">
				
                  <div class="col-lg-2">
                    <div class="form-group">
					<label for="smlsubdtl">Sample Name</label>
                     <input type="text" class="form-control dsblcls" name="smlsubdtl[]" id="smlsubdtl" placeholder="Mention The Sample Name"  value=""  autocomplete="off">
                    </div>
                  </div>
				  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smptchdtl">Technical Details</label>
                      <input type="text" class="form-control dsblcls" name="smptchdtl[]" id="smptchdtl" placeholder="Mention The  Technical Details" value="" autocomplete="off">
                    </div>
                  </div>
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smplmnf">Manufacturer</label>
                     <input type="text" class="form-control dsblcls" name="smplmnf[]" id="smplmnf" placeholder="Mention The  Manufacturer Name"   value="" autocomplete="off" >
                    </div>
                  </div>
				  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smpadrs">Address</label>
                      <input type="text" class="form-control dsblcls" name="smpadrs[]" id="smpadrs" placeholder="Mention The Address" value="" autocomplete="off">
                    </div>
                  </div>
                  
                 
				  
                </div>
			  
					<?php } } ?>
              </div>
			  
			   </div>
			<!-- End Of Sample submission-->
			  
			  <!--Sample submission Corrigendum  -->
			 
              <div class="addCSpSbm">
				<legend><h6>Sample submission Corrigendum  </h6></legend>
                <div class="col-lg-12" style="margin-top: 10px;">
                <?php if (!isset($_GET['tbl_id'])) { ?>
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
                    if (isset($_GET['tbl_id'])) {
                      $smpcqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_smpcrgndm` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['tbl_id']);
                      
                      $count_find = mysqli_num_rows($smpcqry);
                      
                      if($count_find > 0) {
                        $x = 1;
                        while($gtsmpc=mysqli_fetch_object($smpcqry)) {
                    ?>
                <div id="append15" class="col-lg-12" style="margin: auto; ">
				
                <div class="col-lg-2">
                    <div class="form-group">
                      <label for="csmlsubdtl">Sample Name</label>
                      <input type="text" class="form-control dsblcls" name="csmlsubdtl[]" id="csmlsubdtl" placeholder="Mention The Sample Name" value="<?php echo $gtsmpc->csmlsubdtl;?>" autocomplete="off">
                    </div>
                  </div>
                  
				  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smpctchdtl">Technical Details</label>
                      <input type="text" class="form-control dsblcls" name="smpctchdtl[]" id="smpctchdtl" placeholder="Mention The  Technical Details" value="<?php echo $gtsmpc->smpctchdtl;?>" autocomplete="off">
                    </div>
                  </div>
                 <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smpclmnf">Manufacturer</label>
                      <input type="text" class="form-control dsblcls" name="smpclmnf[]" id="smpclmnf" placeholder="Mention The  Manufacturer Name" value="<?php echo $gtsmpc->smpclmnf;?>" autocomplete="off">
                    </div>
                  </div>
				   <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smpcadrs">Address</label>
                      <input type="text" class="form-control dsblcls" name="smpcadrs[]" id="smpcadrs" placeholder="Mention The Address" value="<?php echo $gtsmpc->smpcadrs;?>" autocomplete="off">
                    </div>
                  </div>
                  <input type="hidden" class="form-control" name="hidden_fieldsmpc_id[]" id="hidden_fieldsmpc_id" value="<?php echo $gtsmpc->id; ?>">
                    <?php if (($x > 1) && $gtsmpc->smpctype==2) { ?>
                    <button class="btn btn-danger remove_csmp" style="margin-top:22px;">X</button>
                    <?php } ?>
					   </div>
                   <?php $x++; } } else{ ?>
				   
				    <div id="append15" class="col-lg-12" style="margin: auto; ">
                    <div class="col-lg-2">
                    <div class="form-group">
                      <label for="csmlsubdtl">Sample Name</label>
                      <input type="text" class="form-control dsblcls" name="csmlsubdtl[]" id="csmlsubdtl" placeholder="Mention The Sample Name" value="" autocomplete="off">
                    </div>
                  </div>
                  
				  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smpctchdtl">Technical Details</label>
                      <input type="text" class="form-control dsblcls" name="smpctchdtl[]" id="smpctchdtl" placeholder="Mention The  Technical Details" value="" autocomplete="off">
                    </div>
                  </div>
                 <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smpclmnf">Manufacturer</label>
                      <input type="text" class="form-control dsblcls" name="smpclmnf[]" id="smpclmnf" placeholder="Mention The  Manufacturer Name" value="" autocomplete="off">
                    </div>
                  </div>
				   <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smpcadrs">Address</label>
                      <input type="text" class="form-control dsblcls" name="smpcadrs[]" id="smpcadrs" placeholder="Mention The Address" value="" autocomplete="off">
                    </div>
                  </div>
					   </div>
				   
					<?php }} ?>
                  </div>
			      
			  <!--End Of Sample submission Corrigendum  -->
			  
           
											  
											  
											  
                                            </div>
                                        </div>
                                    </div>
								
								 <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseT">Important Point Of Tender</a>
                                            </h4>
                                        </div>
                                        <div id="collapseT" class="panel-collapse collapse">
                                            <div class="panel-body">
                 <!--Important Point Of Tender -->
		     
			  <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 10px;">
              <div class="impTD">
				<legend><h6>Important Point Of Tender   </h6></legend>
                <div class="col-lg-12">
                <?php if (!isset($_GET['tbl_id'])) { ?>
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
                    if (isset($_GET['tbl_id'])) {
                      $impqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_impoint` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['tbl_id']);
                      
                      $count_imp = mysqli_num_rows($impqry);
                      
                      if($count_imp > 0) {
                        $x = 1;
                        while($gtimp=mysqli_fetch_object($impqry)) {
                    ?>
                <div id="append13" class="col-lg-12" style="margin: auto; ">
				
                   <div class="col-lg-4">
                    <div class="form-group">
                      <input type="text" class="form-control dsblcls" name="impdata[]" id="impdata" placeholder="Mention The Important points " value="<?php echo $gtimp->impdata ?>" autocomplete="off" >
                    </div>
			   </div>  
      <input type="hidden" class="form-control" name="hidden_fieldimp_id[]" id="hidden_fieldimp_id" value="<?php echo $gtimp->id; ?>">
                    <?php if (($x > 1) && $gtimp->impcrtype == 2) { ?>
                    <button class="btn btn-danger remove_imp" style="margin-top:0px;">X</button>
                    <?php } ?>
                    
				
                      <!-- // -->
					  </div>
                   <?php $x++; } } else{?>
                <div id="append13" class="col-lg-12" style="margin: auto; ">
        
                   <div class="col-lg-4">
                    <div class="form-group">
                      <input type="text" class="form-control dsblcls" name="impdata[]" id="impdata" placeholder="Mention The Important points" value="" autocomplete="off" >
                    </div>
         </div>  

            </div>
                   <?php }} ?>
			      
                  </div>
			      </div>
			 
			<!--End of Important Point Of Tender -->
			
			
			
				<!--Important Point Of Tender Corrigendum -->
			  <div class="col-lg-12" style="margin-top: 10px; margin-bottom: 10px;">
              <div class="impCTD">
				<legend><h6>Important Point Of Tender Corrigendum  </h6></legend>
                <div class="col-lg-12">
                <?php if (!isset($_GET['tbl_id'])) { ?>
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
                    if (isset($_GET['tbl_id'])) {
                      $impcqry=mysqli_query($con, "SELECT x.*,y.* FROM `tend_techbid` x, `tend_techbid_impcrgndm` y WHERE x.`unique_code` = y.`unq_code` AND x.`id`=".$_GET['tbl_id']);
                      
                      $count_impc = mysqli_num_rows($impcqry);
                      
                      if($count_impc > 0) {
                        $x = 1;
                        while($gtimpc=mysqli_fetch_object($impcqry)) {
                    ?>
                <div id="append16" class="col-lg-12" style="margin: auto;">
				
                   <div class="col-lg-4">
                    <div class="form-group">
                      <input type="text" class="form-control dsblcls" name="cimpdata[]" id="cimpdata" placeholder="Mention The Important points " value="<?php echo $gtimpc->cimpdata ?>" autocomplete="off" >
                    </div>
			   </div>  
         <input type="hidden" class="form-control" name="hidden_fieldimpc_id[]" id="hidden_fieldimpc_id" value="<?php echo $gtimpc->id; ?>">
                    <?php if (($x > 1) && $gtimpc->imptype == 2) { ?>
                    <button class="btn btn-danger remove_cimp" style="margin-top:0px;">X</button>
                    <?php } ?>
                   
				
                      <!-- // -->
					   </div>
                   <?php $x++; } } else{ ?>
			      <div id="append16" class="col-lg-12" style="margin: auto;">
				
                   <div class="col-lg-4">
                    <div class="form-group">
                      <input type="text" class="form-control dsblcls" name="cimpdata[]" id="cimpdata" placeholder="Mention The Important points" value="" autocomplete="off" >
                    </div>
			   </div>  
                    
					   </div>
					<?php } }?>
                  </div>
			      </div>
			<!--End Of Important Point Of Tender Corrigendum -->
			
			
			
                                            </div>
                                        </div>
                                    </div>
								
								
								
								

                                </div>
                            </div>
                            <!-- .panel-body -->
                        </div>
                        <!-- /.panel -->
               <!--     </div>  ///-->
                    <!-- /.col-lg-12 -->
             <!--     </div>  ///-->
                <!-- /.row -->
				
                 
				
			   
            
				
			  

			 
			                 
           <!--Start Of PERSON Responsable -->
         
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
										 <input type='text' class="form-control" name="bidtgdate" id="bidtgdate" placeholder="YYYY-MM-DD" autocomplete="off" readonly>
																	
																	
										</div>
										 </td>
									  <td>
                                      <div class='input-group date' id='datetimepicker8'>
										<input type='text' class="form-control" name="bidcmdate" id="bidcmdate" placeholder="YYYY-MM-DD" autocomplete="off" readonly>               
										</div>
                                           </td>
											 <td>
                                               <div class="form-group">
                                                  <a href="javascript:void(0)">Download File</a> <!-- Bidding Engineer Download File -->
                                                   </div>
                                                 </td>
                                                </tr>
												
												<!--<tr>
                                               <td><label for="costengg">Costing Engineer</label></td>
											    <td>
											    <div class="form-group">
                                              <input  class="form-control" name="costengg" id="costengg" value="<?php
                                            //$csteng =  $fthsrch->costeng;
                                            //$qr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$csteng'");
                                            //$fthcst = mysqli_fetch_object($qr);
                                            //echo $fthcst->fullname;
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
                                                </tr>-->
												
												<!--<tr>
                                                    <td><label for="testengg">Testing Engineer</label></td>
													
													
													<td>
													<div class="form-group">
                                    <input  class="form-control" name="testengg" id="testengg" value="<?php
                                           // $tsteng =  $fthsrch->testeng;
                                           // $qr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$tsteng'");
                                           // $fthtst = mysqli_fetch_object($qr);
                                           // echo  $fthtst->fullname;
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
                                                </tr>-->
												
                                            </tbody>
											
			                     </table>
			               </div>
			       
			  <!--End Of Person Responsable -->
			

			   
		
				
         <!-- end -->
       </fieldset>			
			
		<?php if (isset($_GET['tbl_id']) && $row->bid_status == 3) { ?>
			
          <div class="col-lg-12">
            <input type="submit" name="upreapply" id="upreapply" value="Update & Re-Apply" class="btn btn-success mr-2" style="float:right;">
          </div>
		  <?php } else { ?>
            <div class="col-lg-12" style="margin-top: 10px;">
               <input type="submit" name="<?php if(isset($_GET['tbl_id'])) { echo "upusrsbmt"; } else { echo "usrsbmt" ;} ?>" id="usrsbmt" value="<?php if(isset($_GET['tbl_id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2 tb" style="float:right;">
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
