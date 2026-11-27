<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php error_reporting(0); ?>
<?php
  $history="-1"; // Variable set for History back to just 1 recent page.
?>
<!-- 
::Page Nomenclature::

# Module Name: Tender Module <Tender JV Selection>
# Page Name: vwjv_agrement.php <self page name>
# About Page:Final Selection of Jv client.
        
# Creation By: Reemarani Prusty <who created the page>
# Creation Date: 2021-08-18<page creation date>

# Linked Page(s):jvagrement.php,getserch_vw.php,editjv_jvclent.php,vwjv_agrement.php getfclrcd.php,vwjvclnt_agrement.php,getfslctd.php,getjvclnts_asgn.php,getjvclnta_cal.php,getjvfslct.php <pages name that link with this page>

# Database Tables: tend_jv_agremnt_assign,tend_jv_client_finalsmnp,tend_jv_client_finalscothi,tend_jv_cllient_finalsmndtl,tend_jv_client_finalscrdtl,tend_jv_client_finalsbals,tend_jv_client_finalsincomt,tend_jv_client_finalscreditl,tend_jv_client_finalscshclm,tend_jv_client_finalsvcrtlm,tend_jv_client_finalsturnos,tend_jv_client_finalsnetwrth,tend_jv_client_finalswrkcpt,tend_jvasg_call_dtls.

#Link tables:tend_jv_mnpr_apnd,tend_jv_client_company_otherinf,tend_jv_client_credential_apndetails,tend_jv_client_fbalancesht,tend_jv_client_fincometaskr,tend_jv_client_fcredit_limit,tend_jv_client_fin_cashclimit,tend_jv_client_sovency_certificate_limit,tend_jv_client_turnover_summary_sheet,tend_jv_client_net_worth,tend_jv_client_fworking_capital,tend_jv_client_basic_info.
 <tables name that link with this page>
--> 
<?php
if(isset($_POST['userins'])){

$serhid= $_GET['srch_id'];

$sbasicid = $_POST['sbasicid'];

$jvasignf= $_POST['jvasignf']; // Final selection Id 

if(isset($_POST['jvasignf']) !=''){

  $updtfs= mysqli_query($con, "UPDATE `tend_jv_agremnt_assign` SET `finals_status`='1' WHERE `jv_company`='$jvasignf' AND `srch_id`='$serhid'");
}


if(isset($_POST['prv_rupchk'])){ // For Private Registration Of Firm checkbox

  $prv_rupchk= 1;

}else{

  $prv_rupchk= 0;
}

if(isset($_POST['prv_dupchk'])){ // For Private Deed checkbox

  $prv_dupchk= 1;

}else{

  $prv_dupchk= 0;
}
if(isset($_POST['pro_rupdchk'])){ // For Proprietorship Registration checkbox

$pro_rupdchk= 1;

} else{

  $pro_rupdchk= 0;

}

if(isset($_POST['pro_pupldchk'])){ //For Proprietorship Deed checkbox

  $pro_pupldchk= 1;

}else{

  $pro_pupldchk= 0;

}

if(isset($_POST['ptr_rupldchk'])){ // For Partnership Registration checkbox

  $ptr_rupldchk= 1;

}else{

  $ptr_rupldchk=0;
}

if(isset($_POST['ptr_pupdchk'])){ //For Partnership Deed checkbox

  $ptr_pupdchk=1;
}
else{

  $ptr_pupdchk=0;
}

if(isset($_POST['pl_ruplchkv'])){ //For Private Limited Cretificate Of Incorpation checkbox

$pl_ruplchkv= 1;

}else{

  $pl_ruplchkv=0;

}

if(isset($_POST['pl_mupchk'])){ //For Private Limited MOA checkbox

$pl_mupchk= 1;

}else{

  $pl_mupchk=0;

}

if(isset($_POST['upl_aupchk'])){ //For Private Limited AOA checkbox

$upl_aupchk= 1;

}else{

  $upl_aupchk=0;

}

if(isset($_POST['lm_rupchkv'])){ // For Limited Cretificate Of Incorpation checkbox

  $lm_rupchkv=1;

}
else{

  $lm_rupchkv=0;

}

if(isset($_POST['lm_mupchkv'])){ //For Limited MOA checkbox

  $lm_mupchkv= 1;

}
else{

  $lm_mupchkv=0;
}

if(isset($_POST['up_almchkv'])){ //For Limited AOA checkbox

  $up_almchkv=1;

}else{

  $up_almchkv=0;

}

if(isset($_POST['cmprf_chkv'])){ // For Company Profile

$cmprf_chkv=1;

}
else{
  $cmprf_chkv=0;
}

if(isset($_POST['uppan_chkv'])){ // For PAN

  $uppan_chkv=1;
}
else{

  $uppan_chkv=0;
}

if(isset($_POST['upmsme_chkv'])){ // For MSME

$upmsme_chkv=1;

}else{

$upmsme_chkv=0;

}

if(isset($_POST['upgst_chkv'])){ // For GST

  $upgst_chkv=1;
}
else{
  $upgst_chkv=0;
}

if(isset($_POST['upcntlis_chkv'])){ //For Contractor Licence

  $upcntlis_chkv=1;

}
else{

  $upcntlis_chkv=0;
}



$updsl= mysqli_query($con, "UPDATE `tend_jv_client_finalsmnp` SET `prv_rupchk`='$prv_rupchk',`prv_dupchk`='$prv_dupchk',`pro_rupdchk`='$pro_rupdchk',`pro_pupldchk`='$pro_pupldchk',`ptr_rupldchk`='$ptr_rupldchk',`ptr_pupdchk`='$ptr_pupdchk',`pl_ruplchkv`='$pl_ruplchkv',`pl_mupchk`='$pl_mupchk',`upl_aupchk`='$upl_aupchk',`lm_rupchkv`='$lm_rupchkv',`lm_mupchkv`='$lm_mupchkv',`up_almchkv`='$up_almchkv',`cmprf_chkv`='$cmprf_chkv',`uppan_chkv`='$uppan_chkv',`upmsme_chkv`='$upmsme_chkv',`upgst_chkv`='$upgst_chkv',`upcntlis_chkv`='$upcntlis_chkv' WHERE `select_id`= '$sbasicid'");


// Start Of Companys Other Details 
        $cntothch = count($_POST['othid']);
       
        for($j = 0; $j < $cntothch; $j++) {

          $othid= mysqli_real_escape_string($con, $_POST['othid'] [$j]);

          $cnt_actp = $j+1;

          $no_apnd = 'upothr_chkv'.$cnt_actp;
          

           $cntpbiap = $_POST[$no_apnd];
   
         if(isset($cntpbiap)){

           $upothr_chkv = 1;
          
           } 
           else{

            $upothr_chkv = 0;

           }
            

          $upcoth = mysqli_query($con, "UPDATE `tend_jv_client_finalscothi` SET `upothr_chkv`='$upothr_chkv' WHERE `id`='$othid'");
         
         
        }
// End Of Companys Other Details 

  // Start Of Manpower Details Append

        $cntmnpda = count($_POST['mnpwaid']);

         for($j = 0; $j < $cntmnpda; $j++){
          $mnpwaid= mysqli_real_escape_string($con, $_POST['mnpwaid'] [$j]);

          $cnt_mnpapn = $j+1;

          $nomnpapn = 'md_upchkv'.$cnt_mnpapn;
        
           $chkmnapn = $_POST[$nomnpapn];
        
           
         if(isset($chkmnapn)){

           $md_upchkv = 1;
          
           }
           else{

            $md_upchkv = 0;

           }
            

          $upmnpd = mysqli_query($con, "UPDATE `tend_jv_cllient_finalsmndtl` SET `md_upchkv`='$md_upchkv' WHERE `id`='$mnpwaid'");
         
        }
        //End Of Manpower Details Append

        //Start Of Credential Details

      $cntcrdl = count($_POST['crdeaid']);

         for($j = 0; $j < $cntmnpda; $j++){

          $crdeaid= mysqli_real_escape_string($con, $_POST['crdeaid'] [$j]);

          $cntcrdnt = $j+1;

          $crdapno = 'crddtls_chkv'.$cntcrdnt;
        
           $capnd = $_POST[$crdapno];
        
           
         if(isset($capnd)){

           $crddtls_chkv = 1;
          
           }
           else{

            $crddtls_chkv = 0;

           }
            


          $upcrdtl = mysqli_query($con, "UPDATE `tend_jv_client_finalscrdtl` SET `crddtls_chkv`='$crddtls_chkv' WHERE `id`='$crdeaid'");
         

          }

        //End Of Credential Details

    //Balance Sheet
   
       $cntblns = count($_POST['blncstid']);

         for($j = 0; $j < $cntblns; $j++){

          $blncstid= mysqli_real_escape_string($con, $_POST['blncstid'] [$j]);

          $cntfblncs = $j+1;

          $blshapno = 'bls_attchkv'.$cntfblncs;
        
           $fbalsapnd = $_POST[$blshapno];
        
           
         if(isset($fbalsapnd)){

           $bls_attchkv = 1;
          
           }
           else{

            $bls_attchkv = 0;

           }
            


          $upblsh = mysqli_query($con, "UPDATE `tend_jv_client_finalsbals` SET `bls_attchkv`='$bls_attchkv' WHERE `id`='$blncstid'");
         

          }


    //End Of Balance Sheet  

    //Start Of Income Tax Return
             $cntinctrt = count($_POST['intrid']);

         for($j = 0; $j < $cntinctrt; $j++){

          $intrid= mysqli_real_escape_string($con, $_POST['intrid'] [$j]);

          $cntfinctr = $j+1;

          $inctrapno = 'itr_attchkv'.$cntfinctr;
        
           $finctrapnd = $_POST[$inctrapno];
        
           
         if(isset($finctrapnd)){

           $itr_attchkv = 1;
          
           }
           else{

            $itr_attchkv = 0;

           }
            


          $upintrt = mysqli_query($con, "UPDATE `tend_jv_client_finalsincomt` SET `itr_attchkv`='$itr_attchkv' WHERE `id`='$intrid'");

         
          }    
    // End Of Income Tax Return

    //Credit Limit
             $cntcrdlt = count($_POST['intrid']);

         for($j = 0; $j < $cntcrdlt; $j++){

          $crdlmtid= mysqli_real_escape_string($con, $_POST['crdlmtid'] [$j]);

          $cntfcrdlmt = $j+1;

          $crdlmtapno = 'crd_attchkv'.$cntfcrdlmt;
        
           $fcrdlmtapnd = $_POST[$crdlmtapno];
        
           
         if(isset($fcrdlmtapnd)){

           $crd_attchkv = 1;
          
           }
           else{

            $crd_attchkv = 0;

           }
            


          $upcrdlm = mysqli_query($con, "UPDATE `tend_jv_client_finalscreditl` SET `crd_attchkv`='$crd_attchkv' WHERE `id`='$crdlmtid'");
         
   
          }
    // End Of Credit Limit  
 
    //Cash Credit Limit
          $cntcshcdl = count($_POST['cshcrdid']);
        

         for($j = 0; $j < $cntcshcdl; $j++){

          $cshcrdid= mysqli_real_escape_string($con, $_POST['cshcrdid'] [$j]);

          $cntfchclmt = $j+1;

         $ccrlmapno = 'ccl_attchkv'.$cntfchclmt;

        
         $fcclmtapnd = $_POST[$ccrlmapno];
        
        
           
         if(isset($fcclmtapnd)){

           $ccl_attchkv = 1;
          
           }
           else{

            $ccl_attchkv = 0;

           }
            


          $upchcrdlm = mysqli_query($con, "UPDATE `tend_jv_client_finalscshclm` SET `ccl_attchkv`='$ccl_attchkv' WHERE `id`='$cshcrdid'");
         
   
          }  
    //End Cash Credit Limit 

    //Sovency Certificate Limit
          $cntsclmt = count($_POST['sclid']);

         for($j = 0; $j < $cntsclmt; $j++){

          $sclid= mysqli_real_escape_string($con, $_POST['sclid'] [$j]);

          $cntfsclmt = $j+1;

          $sclmtapno = 'scl_attchkv'.$cntfsclmt;
        
           $fsclmtapnd = $_POST[$sclmtapno];
        
           
         if(isset($fsclmtapnd)){

           $scl_attchkv = 1;
          
           }
           else{

            $scl_attchkv = 0;

           }
            


          $upsvcrl = mysqli_query($con, "UPDATE `tend_jv_client_finalsvcrtlm` SET `scl_attchkv`='$scl_attchkv' WHERE `id`='$sclid'");
         
   
          }    
    //End Sovency Certificate Limit 

    //Turnover Summary Sheet
          $cnttosmsh = count($_POST['tnosid']);

         for($j = 0; $j < $cnttosmsh; $j++){

          $tnosid= mysqli_real_escape_string($con, $_POST['tnosid'] [$j]);

          $cntftonssh = $j+1;

          $tonsapno = 'tos_attchkv'.$cntftonssh;
        
           $ftonsshapnd = $_POST[$tonsapno];
        
           
         if(isset($ftonsshapnd)){

           $tos_attchkv = 1;
          
           }
           else{

            $tos_attchkv = 0;

           }
            


          $uptunss = mysqli_query($con, "UPDATE `tend_jv_client_finalsturnos` SET `tos_attchkv`='$tos_attchkv' WHERE `id`='$tnosid'");
         
   
          }    
    // End Of Turnover Summary Sheet 
         
    //Net Worth
        $cntnetwrt = count($_POST['ntwrtid']);

         for($j = 0; $j < $cntnetwrt; $j++){

          $ntwrtid= mysqli_real_escape_string($con, $_POST['ntwrtid'] [$j]);

          $cntntwrt = $j+1;

          $ntwrtapno = 'nw_attchkv'.$cntntwrt;
        
           $fnetwrtapnd = $_POST[$ntwrtapno];
        
           
         if(isset($fnetwrtapnd)){

           $nw_attchkv = 1;
          
           }
           else{

            $nw_attchkv = 0;

           }
            


          $uptunss = mysqli_query($con, "UPDATE `tend_jv_client_finalsnetwrth` SET `nw_attchkv`='$nw_attchkv' WHERE `id`='$ntwrtid'");
         
   
          } 
    // End Net Worth

     //Working Capital
      
          $cntworcapt = count($_POST['wrcid']);

         for($j = 0; $j < $cntworcapt; $j++){

          $wrcid = mysqli_real_escape_string($con, $_POST['wrcid'] [$j]);

          $cntwrkca = $j+1;

          $wrkapno = 'wrc_attchkv'.$cntwrkca;
        
           $fwrkcpapnd = $_POST[$wrkapno];
        
           
         if(isset($fwrkcpapnd)){

           $wrc_attchkv = 1;
          
           }
           else{

            $wrc_attchkv = 0;

           }
            


          $uptunss = mysqli_query($con, "UPDATE `tend_jv_client_finalswrkcpt` SET `wrc_attchkv`='$wrc_attchkv' WHERE `id`='$wrcid'");
         
   
          } 

     // End Working Capital    

if(isset($_POST['userins'])){

  $msg="Final Selection Done Successfully";

}
else{

  $msg= "Unsuccessful";
}


}

 ?>
<?php
if(isset($_POST['chngresin'])){

  $srch_id= $_GET['srch_id'];

  $finalslct_id= $_POST['finalslct_id'];

  $chang_resn= mysqli_real_escape_string($con, $_POST['chang_resn']);

  $change_by= $_SESSION['ERP_SESS_ID'];

  $updtjvas= mysqli_query($con, "UPDATE `tend_jv_agremnt_assign` SET `finals_status`='0',`chang_resn`='$chang_resn', `change_by`='$change_by' WHERE `jv_company`='$finalslct_id' AND `srch_id`='$srch_id'");



  if($updtjvas){


    $updsl= mysqli_query($con, "UPDATE `tend_jv_client_finalsmnp` SET `prv_rupchk`='0',`prv_dupchk`='0',`pro_rupdchk`='0',`pro_pupldchk`='0',`ptr_rupldchk`='0',`ptr_pupdchk`='0',`pl_ruplchkv`='0',`pl_mupchk`='0',`upl_aupchk`='0',`lm_rupchkv`='0',`lm_mupchkv`='0',`up_almchkv`='0',`cmprf_chkv`='0',`uppan_chkv`='0',`upmsme_chkv`='0',`upgst_chkv`='0',`upcntlis_chkv`='0' WHERE `select_id`= '$finalslct_id' AND `srch_id`='$srch_id'");

   

// Company Other Details
     
 $upcoth = mysqli_query($con, "UPDATE `tend_jv_client_finalscothi` SET `upothr_chkv`='0' WHERE `select_id`='$finalslct_id' AND `srch_id`='$srch_id'");

//End Of Company Other  Details


 // Manpower Append Details
 
   $upmnpd = mysqli_query($con, "UPDATE `tend_jv_cllient_finalsmndtl` SET `md_upchkv`='0' WHERE `mselect_id`='$finalslct_id' AND `srch_id`='$srch_id'");

 // Manpower Details

   // Credential Details

 $upcrdtl = mysqli_query($con, "UPDATE `tend_jv_client_finalscrdtl` SET `crddtls_chkv`='0' WHERE `select_id`='$finalslct_id' AND `srch_id`= '$srch_id'");

   //End Of Credential Details

 //Balance Sheet

 $upblsh = mysqli_query($con, "UPDATE `tend_jv_client_finalsbals` SET `bls_attchkv`='0' WHERE `select_id`='$finalslct_id' AND `srch_id`='$srch_id'");
 //End Of Balance Sheet

 //Income Task Return

  $upintrt = mysqli_query($con, "UPDATE `tend_jv_client_finalsincomt` SET `itr_attchkv`='0' WHERE `select_id`='$finalslct_id' AND `srch_id`='$srch_id'");

 //End Of Income Task

  // Credit Limit
  $upcrdlm = mysqli_query($con, "UPDATE `tend_jv_client_finalscreditl` SET `crd_attchkv`='0' WHERE `select_id`='$finalslct_id' AND `srch_id`='$srch_id'");

  //End Of Credit Limit

  //Cash Credit Limit
  $upchcrdlm = mysqli_query($con, "UPDATE `tend_jv_client_finalscshclm` SET `ccl_attchkv`='0' WHERE `select_id`='$finalslct_id' AND `srch_id`='$srch_id'");
  //End Of Cash Credit Limit

  //Sovency Certificate Limit

 $upsvcrl = mysqli_query($con, "UPDATE `tend_jv_client_finalsvcrtlm` SET `scl_attchkv`='0' WHERE `select_id`='$finalslct_id' AND `srch_id`='$srch_id'");

  //End Sovency Certificate Limit

 // Turnover Summary Sheet 

 $uptunss = mysqli_query($con, "UPDATE `tend_jv_client_finalsturnos` SET `tos_attchkv`='0' WHERE `select_id`='$finalslct_id' AND `srch_id`='$srch_id'");

 //End of Turnover Summary Sheet 

 //Netv Worth

$uptunss = mysqli_query($con, "UPDATE `tend_jv_client_finalsnetwrth` SET `nw_attchkv`='0' WHERE `select_id`='$finalslct_id' AND `srch_id`='$srch_id'");

 //


//Work Capital

 $uptunss = mysqli_query($con, "UPDATE `tend_jv_client_finalswrkcpt` SET `wrc_attchkv`='0' WHERE `select_id`='$finalslct_id' AND `srch_id`='$srch_id'");


//
  
  }
  if(isset($_POST['chngresin'])){

  $msg="Changed Successfully";

}
else{

  $msg= "Unsuccessful";
}


}

 ?>

<!DOCTYPE html>
<html lang="en">
  <head>
      <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>JV Tender : Suryam Group</title>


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

        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>

        <![endif]-->
         <!-- jQuery -->

        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->
         <script src="../js/bootstrap.min.js"></script>
          <link rel="shortcut icon" href="../images/favicon.png" />

      <!--Clock-->
       <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
        <link href = "https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel = "stylesheet"/>

      <script src = "https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
    
<!--Clock-->

<script src="../js/clock.js" type="text/javascript"></script>

<!--//Clock-->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/3.1.4/css/bootstrap-datetimepicker.min.css"/>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.13.0/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/3.1.4/js/bootstrap-datetimepicker.min.js"></script>

    <script>
    $(document).ready(function() { 
      startclock ();
    });
    </script>

<?php $srchid= $_GET['srch_id']; ?>

 <script type="text/javascript">

  $(document).ready(function(){

    $('#abchb<?php echo $srchid; ?>').show();

    $('#abcscnd<?php echo $srchid; ?>').hide();

    $("#abchb<?php echo $srchid; ?>").click(function(){

      $('#showac<?php echo $srchid; ?>').toggle('show');

      $('#lrgtab<?php echo $srchid; ?>').addClass('col-sm-12');

    $('#abcscnd<?php echo $srchid; ?>').show();

    $('#abchb<?php echo $srchid; ?>').hide();

    });

     $("#abcscnd<?php echo $srchid; ?>").click(function(){ 

      $('#showac<?php echo $srchid; ?>').toggle('show');

       $('#lrgtab<?php echo $srchid; ?>').removeClass('col-sm-12');

      $('#abchb<?php echo $srchid; ?>').show();

      $('#abcscnd<?php echo $srchid; ?>').hide();

     });

  });

</script>


    <!--FOR TAB DESIGN -->
 <style type="text/css">
   .tabs-left {
  border-bottom: none;
  border-right: 1px solid #ddd;
}

.tabs-left>li {
  float: none;
 margin:0px;
  
}

.tabs-left>li.active>a,
.tabs-left>li.active>a:hover,
.tabs-left>li.active>a:focus {
  border-bottom-color: #ddd;
  border-right-color: transparent;
  background:#f90;
  border:none;
  border-radius:0px;
  margin:0px;
}
.nav-tabs>li>a:hover {
    /* margin-right: 2px; */
    line-height: 1.42857143;
    border: 1px solid transparent;
    /* border-radius: 4px 4px 0 0; */
}
.tabs-left>li.active>a::after{content: "";
    position: absolute;
    top: 10px;
    right: -10px;
    border-top: 10px solid transparent;
  border-bottom: 10px solid transparent;
  
  border-left: 10px solid #f90;
    display: block;
    width: 0;}

 </style>
 <!--END TAB DESIGN -->

 <!--Searching Details -->
 <script type="text/javascript">

  $(document).ready(function(){

        var pbvalue = $("#serchid").val();

      if(pbvalue != "") {

        $.ajax({

          url:"getserch_vw.php",

          data:{srh_id:pbvalue},

          type:'POST',

          success:function(data) {

             var sd = $.trim(data);

              $("#vwsrch").html(sd);
   
          }
        });
      }
   $("#bidv").click(function() { 
      var pbvalue = $("#serchid").val();

      if(pbvalue != "") {

        $.ajax({

          url:"getserch_vw.php",

          data:{srh_id:pbvalue},

          type:'POST',

          success:function(data) {

             var sd = $.trim(data);

              $("#vwsrch").html(sd);
   
          }
        });
      }
    });

  });
</script>
<!--End of Searching -->


<!--For Call Record -->
 <script type="text/javascript">

  $(document).ready(function(){

 $(".fcalrcd").click(function() { 

     
 var serchid= $("#serhid").val();
   

      if(serchid != "") {

        $.ajax({

          url:"getfclrcd.php",

          data:{search_id:serchid},

          type:'POST',

          success:function(data) {

             var fcdata = $.trim(data);

             $("#callrcod-v").html(fcdata);
   
          }

        });

      }
    
  });

 });
  
</script>
<!--End Call Record -->

<!--For Final Selection -->
 <script type="text/javascript">

  $(document).ready(function(){

 $(".ffslclct").click(function() { 

     
 var serchid= $("#shrid").val();
   

      if(serchid != "") {

        $.ajax({

          url:"getfslctd.php",

          data:{serch_id:serchid},

          type:'POST',

          success:function(data) {

             var fdata = $.trim(data);

             $("#finaslct-v").html(fdata);
   
          }

        });

      }
    
  });

 });

</script>
<!--End Of Final Selection -->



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
           
             <h4 class="page-header" style="color: #752c2c;">JV Tender</h4>

          </div>
          <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->

        <span style="float:right;">

          <a href="jvagrement.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>

        </span>

        <?php //$srch_id=$_GET['srch_id']; ?>

         <button type="button" id="abchb<?php echo $srchid; ?>"><i class="fa fa-arrow-left"></i></button>

         <button type="button" id="abcscnd<?php echo $srchid; ?>"><i class="fa fa-arrow-right"></i></button> 

        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
            
          <fieldset style="margin-left: 10px;">
              <br><br>

               <div  class="col-sm-12">
       
           <hr/>
            <div id="showac<?php echo $srchid; ?>" class="col-xs-3"> <!-- required for floating -->
              <!-- Nav tabs -->
              <ul class="nav nav-tabs tabs-left sideways">

                <li class="stv" id="bidv"><a href="#details-v" data-toggle="tab">Details</a></li>

                <li class="abc"><a href="#jvassign-v" data-toggle="tab">JV Assign</a></li>

                <li class="fcalrcd"><a href="#callrcod-v" data-toggle="tab">Call Records</a></li>

                <li class="ffslclct"><a href="#finaslct-v" data-toggle="tab">Final Selection</a></li>

              </ul>

            </div>

         <div id="lrgtab<?php echo $srchid; ?>" class="col-xs-9">
          <!-- Tab panes -->

          <div class="tab-content">

            <div class="tab-pane active" id="details-v">
                <?php
                 $sid= $_GET['srch_id'];
                 ?>
             <input type="hidden" name="serchid" id="serchid" value="<?php echo $sid; ?>">

             <div id="vwsrch"></div>

            </div>

            <div class="tab-pane" id="jvassign-v">

           <legend><h5><b style="color: #148c98;">Assign JV:</b></h5></legend>
       
              <div class="col-lg-12">

                <div class="col-lg-4">

                 <?php  $sid= $_GET['srch_id']; ?>

                  <div class="form-group">

                   <input type="hidden" name="slsrchid" id="slsrchid" value="<?php echo $sid; ?>">
                   
                   <select  name="jv_company" id="jv_company" class="form-control">

                    <option value=''>--Select Name--</option>
                    <?php
                      
                       $jvaqry = "SELECT * FROM `tend_jv_client_basic_info` WHERE `status`='1' ORDER BY `cmp_name` ASC"; 
      
                        $fetagqry = mysqli_query($con,$jvaqry); 

                        $slctdt= mysqli_query($con, "SELECT x.*,y.*, y.`id` as basic_id  FROM `tend_jv_agremnt_assign` x, `tend_jv_client_basic_info` y WHERE x.`jv_company`=y.`id` AND x.`status`='1' AND x.`srch_id`='$sid'");
                     
                        if(mysqli_num_rows($slctdt)>0)
                        {
                          
                          while($fetch_slctdt = mysqli_fetch_object($slctdt))
                          {
                            $arr_slt[] = $fetch_slctdt->id;

                          }
                        
                         $jvaqry_fe = mysqli_query($con,"SELECT * FROM `tend_jv_client_basic_info` WHERE `status`='1' AND `id` NOT IN (" . implode(",",$arr_slt) . ")  ORDER BY `id` ASC"); 
                        
                        while ($getjvargg = mysqli_fetch_object($jvaqry_fe))
                          { 
                            echo '<option value="'. $getjvargg->id . '">' . $getjvargg->cmp_name .'</option>';
                          }

                   
                      }
                      else{

                          while ($getjvarg = mysqli_fetch_object($fetagqry))

                          { 
                            echo '<option value="'. $getjvarg->id . '">' . $getjvarg->cmp_name .'</option>';
                          }

                        }
                     ?>

                   </select>

                  </div>

                 </div>

                 <div class="col-lg-8">
             

                 </div>

               </div>
                      <div class="col-lg-12">
                           
                                    <div class="form-group" id="listjv">


                                            <table class="table table-bordered">

                                                <thead>

                                                    <tr style="color: #900c09;">

                                                        <th>#</th>

                                                        <th>Name</th>

                                                        <th>Address</th>

                                                        <th>Cell</th>

                                                        <th>Email</th>

                                                        <th>Action</th>

                                                    </tr>

                                                </thead>

                                            <?php
                                            $sid= $_GET['srch_id'];
                                                $sl = 1;
                                                $jvasinq = mysqli_query($con, "SELECT x.*,y.*,y.`id` as `jvb_id` FROM `tend_jv_agremnt_assign` x, `tend_jv_client_basic_info` y WHERE x.`jv_company`=y.`id` AND x.`status`='1' AND  x.`srch_id`='$sid' ORDER BY x.`id` DESC");
                                             
                                                
                                                $countjva = mysqli_num_rows($jvasinq);

                                                if ($countjva > 0) {
                                                   while ($fthjvasn = mysqli_fetch_object($jvasinq)) {
                                            ?>

<script>
// This Script is Dynamic Hide/Show for "Tracking Report" Table.
$(document).ready(function(){
    $("#calldetail<?php echo $fthjvasn->id; ?>").hide();

  $("#followupts<?php echo $fthjvasn->id; ?>").click(function(){

    $("#calldetail<?php echo $fthjvasn->id; ?>").show();

  });

  $("#ftmessage<?php echo $fthjvasn->id; ?>").click(function(){

    $("#calldetail<?php echo $fthjvasn->id; ?>").hide();

  });

});
</script>


<script type="text/javascript">
  // For All Date Fields
  $(document).ready(function(){

$(".call_date").datetimepicker({

  format:'YYYY/MM/DD HH:mm:ss',

 });

});

</script>
<script type="text/javascript">

$(document).ready(function(){
  //var callida = str;  

  $('#usrcalsbmt<?php echo $fthjvasn->jvb_id; ?>').click(function(){

var callida= $("#ascall_id<?php echo $fthjvasn->id; ?>").val();

var serchid =$("#srchidjv").val(); 

var cmpcr = $("#cname_call<?php echo $fthjvasn->jvb_id; ?>").val();
  

  var caldt  =$("#call_date<?php echo $fthjvasn->jvb_id; ?>").val();

    var caldtls = $("#call_detls<?php echo $fthjvasn->jvb_id;?>").val();
  
    if(serchid != "" && callida !="") {

        $.ajax({

          url:"getjvclnta_cal.php",

          data:{sid:serchid,jva_id:callida,name_call:cmpcr,call_date:caldt,call_detls:caldtls},

          type:'POST',

          success:function(data) {

             var caldata = $.trim(data);
          
             $("#cdfttbl<?php echo $fthjvasn->jvb_id; ?>").html(caldata);

             $("#call_date<?php echo $fthjvasn->jvb_id; ?>").val(''); // For after submit button click the fields are blank
              $("#call_detls<?php echo $fthjvasn->jvb_id;?>").val('');
   
          }

        });

      }

  })
      
})




</script>
                                       <tbody>
                                                   
                                                <tr>
                                                        <td><?php echo $sl; ?></td>
                                                        
                                                        <td>

                                                        <strong><?php echo $fthjvasn->cmp_name; ?></strong>

                                                        </td>
                                                        <td>

                                                            <strong><?php echo $fthjvasn->b_address; ?></strong>

                                                        </td>
                                                         <td>

                                                            <strong><?php echo $fthjvasn->b_cntno; ?></strong>

                                                        </td>
                                                         <td>

                                                            <strong><?php echo $fthjvasn->b_email; ?></strong>

                                                        </td>
                                                        <td>

                                                           <button type="button" class="btn btn-danger btn-xs" name="followupts" id="followupts<?php echo $fthjvasn->id; ?>"><b>Call</b></button>
                                                          <?php  $sid= $_GET['srch_id']; ?>
                                                         <a href="vwjvclnt_agrmt.php?bid=<?php echo $fthjvasn->jvb_id; ?>&srch_id=<?php echo $sid; ?> " style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                                                        </td>

                                            </tr>


                                           <tr>

                                          <td colspan='12' id="calldetail<?php echo $fthjvasn->jvb_id; ?>" style = "border-style: solid; border-width: 5px; border-color: darkred;position: relative;">

                                          <div class="col-lg-12">

                                            <form name="followup" id="followup" method="post" enctype="multipart/form-data">

                                            <input type="hidden" name="ascall_id" id="ascall_id<?php echo $fthjvasn->jvb_id; ?>" value="<?php echo $fthjvasn->jvb_id; ?>"> 
                                         
                                            <input type="hidden" name="srchidjv" id="srchidjv" value="<?php echo $_GET['srch_id']; ?>">
                                             <input type="hidden" name="call_by" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>"> 


                                            <div class="row">
                            
                                          <div class="col-lg-3">

                                           <div class="form-group">

                                             <label for="call_prcby">Processed By</label>

                                             <input type="text" name="call_prcby" id="call_prcby" class="form-control" placeholder="Process By" value="<?php echo $_SESSION['ERP_SESS_FULLNAME']; ?>" autocomplete="off" readonly>

                                           </div>

                                          </div>

                                        <?php
                                 
                                         $slcmpqr= mysqli_query($con, "SELECT * FROM `tend_jv_client_basic_info` WHERE `id`='$fthjvasn->jv_company'");
                                         $fetcmp= mysqli_fetch_object($slcmpqr);
                                         $jvcmp = $fetcmp->cmp_name;
                                        ?>
                                           <div class="col-lg-3">

                                           <div class="form-group">

                                             <label for="cname_call">Client Name</label>

                                             <input type="text" name="cname_call" id="cname_call<?php echo $fthjvasn->jvb_id; ?>" class="form-control" placeholder="Name" value="<?php echo $jvcmp; ?>" autocomplete="off" readonly>

                                           </div>

                                          </div>

                                           <div class="col-lg-3">

                                           <div class="form-group">

                                             <label for="call_date">Date</label>   

                                              <input type="text" name="call_date" id="call_date<?php echo $fthjvasn->jvb_id; ?>" class="form-control call_date" placeholder="YYYY-MM-DD" autocomplete="off">
                                                
                                            </div>

                                           </div>
                                           <div class="col-lg-3">

                                             <div class="form-group">

                                              <label for="call_dur">Duration</label>

                                               <input type="text" name="call_dur" id="call_dur<?php echo $fthjvasn->jvb_id; ?>" class="form-control" autocomplete="off" readonly>

                                           </div>

                                           </div>

                                           <div class="col-lg-4">

                                             <div class="form-group">

                                              <label for="call_detls">Details</label>

                                             <textarea name="call_detls" id="call_detls<?php echo $fthjvasn->jvb_id; ?>" class="form-control" rows="3"></textarea>

                                            </div>

                                           </div>

                                          </div>
                                         
                                         <button type="button" name="usrcalsbmt" id="usrcalsbmt<?php echo $fthjvasn->jvb_id; ?>" value="Submit" class="btn btn-success mr-2">Submit</button> 

                                            </form>
                                            <br><br>

                                           <!--  </td>

                                            </tr> -->
                                            

                                  <div class="row" id="csldtl"> 
                                <table class="table table-bordered" style="border: 2px solid red;">
                              <thead>
                                <tr> 
                                <th>#</th> 

                                <th>Creation Date</th>

                                <th>Process By</th>

                                <th>Client Name</th>

                                <th>Call Date</th>

                                <th>Duration</th>

                                <th>Details</th>

                                <th> <button type="button" id="ftmessage<?php echo $fthjvasn->id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
                                

                                </tr>
                              </thead>
                              <tbody id="cdfttbl<?php echo $fthjvasn->jvb_id; ?>">

<?php   
$schid= $_GET['srch_id'];
$qryftst = mysqli_query($con, "SELECT x.*, y.`fullname`, DATE(x.created_on) as cdate FROM `tend_jvasg_call_dtls` x, `mstr_emp` y where x.`jvasgncall_by` = y.`id` AND x.`jvasgn_id` ='$fthjvasn->id' AND x.`srch_id`='$schid' ORDER BY x.`id` DESC");
 
 
 

 $p = 1;

  while($fch_jvcall = mysqli_fetch_object($qryftst))

    {

?>   



                            
                                 <tr>

                                  <td><?php echo $p; ?></td> 

                                  <td ><?php echo $fch_jvcall->cdate; ?></td>

                                  <td><?php echo $fch_jvcall->fullname; ?></td>

                                  <td><?php echo $fch_jvcall->clnt_name ?></td>

                                  <td><?php echo $fch_jvcall->call_date; ?></td>

                                  <td><?php echo $fch_jvcall->call_dur; ?></td>

                                  <td><?php echo $fch_jvcall->call_detls; ?></td>

                                  <td></td>     

                                 </tr>


                        

 <?php $p++; }  ?>
                               </tbody>

                             </table>
                        </div>            
                          
                                       </div> 


                                      </td>     

                                    </tr> 

                                      
                                            </tbody>
                                            <?php
                                                $sl++;
                                                }
                                               } else { ?>
                                            <tbody>
                                                <tr>
                                                    <td colspan="6" style="text-align: center;"><strong>No Records Found</strong></td>                                                    
                                                </tr>
                                            </tbody>
                                            <?php } ?>
                                        </table>

  
                                </div>
                               
                </div>
            </div>
               
              <!--  For Call Records -->
               <?php 
                $srhid= $_GET['srch_id'];
                
                 ?>
           <input type="hidden" name="serhid" id="serhid" value="<?php echo $srhid; ?>">

            <div class="tab-pane" id="callrcod-v">

            </div>

             <!-- End Of Call Records -->

             <!--For Final Selection -->

           <?php 
                $sid= $_GET['srch_id'];
                
                 ?>
           <input type="hidden" name="shrid" id="shrid" value="<?php echo $sid; ?>">

            <div class="tab-pane" id="finaslct-v">
              
              <legend>Final Selection</legend>
                 
             
            </div>

    <!--End Of Final Selection -->

          </div>

        </div>

        <div class="clearfix"></div>

      </div>
 
            </fieldset><br>

       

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

<!--For Assign -->

 <script type="text/javascript">

  $(document).ready(function(){

   $("#jv_company").change(function(){

    var searchid = $("#slsrchid").val();

    var cmpjv = $("#jv_company").val();
    
    if(searchid != "" && cmpjv != "") {

        $.ajax({
   
          url:"getjvclnts_asgn.php",

          data:{asign_id:searchid,jv_company:cmpjv},

          type:'POST',

          success:function(data) {

             var fdata = $.trim(data);

             $("#listjv").html(fdata);
   
          }
        });
      }


   });

  });
 
 
 
</script>
<!--For Assign -->


    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

  </body>
</html>
