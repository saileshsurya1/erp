<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
	if(isset($_POST['asign_id']) && isset($_POST['jv_company']))  {

$sid = mysqli_real_escape_string($con,$_POST['asign_id']); 

  $slcmpnm= mysqli_real_escape_string($con, $_POST['jv_company']);

  // echo $slcmpnm;

  if($slcmpnm != '')
  {

  $created_by= $_SESSION['ERP_SESS_ID'];


  $created_on= date('Y-m-d H:i:s');

  $slctchasn= mysqli_query($con, "SELECT * FROM `tend_jv_agremnt_assign` WHERE `jv_company`='$slcmpnm' AND `srch_id`='$sid'");

if(mysqli_num_rows($slctchasn) < 1){

  $instjvas="INSERT INTO `tend_jv_agremnt_assign` (`srch_id`,`jv_company`,`created_by`,`created_on`,`status`) VALUES ('$sid','$slcmpnm','$created_by','$created_on','1')"; 
  
  $sqljv= mysqli_query($con, $instjvas);


 $slqmup= mysqli_query($con, "SELECT * FROM `tend_jv_client_company_dtls` WHERE `basic_id`='$slcmpnm'");

     $fetchjvc= mysqli_fetch_object($slqmup);

  if(mysqli_num_rows($slqmup) > 0){ 


if($fetchjvc->cls_cmp_cd !=''){

   $clscmp= $fetchjvc->cls_cmp_cd; 

 }
 else{
  $clscmp='';
 }

if($fetchjvc->cls_cmp_cd =='Private'){

  $p_rupld= $fetchjvc->prv_rupcd;  
 
  $p_pupld= $fetchjvc->prv_pdup;
 
  $pro_uplds = '';
 
  $pro_pupds= '';
  
  $ptr_rupds= '';
  
  $ptr_pupds= '';
 
  $pl_rups= '';
 
  $pl_mupd= '';
  
  $pl_aupd= '';
 
  $lm_rupls= '';
 
  $lm_mupls= '';
  
  $lm_aupls= '';

}elseif($fetchjvc->cls_cmp_cd =='Proprietorship'){

  $p_rupld= '';  
 
  $p_pupld= '';
 
  $pro_uplds = $fetchjvc->pro_rupldcd;
 
  $pro_pupds= $fetchjvc->pro_pupld;
  
  $ptr_rupds= '';
  
  $ptr_pupds= '';
 
  $pl_rups= '';
 
  $pl_mupd= '';
  
  $pl_aupd= '';
 
  $lm_rupls= '';
 
  $lm_mupls= '';
  
  $lm_aupls= '';


}elseif ($fetchjvc->cls_cmp_cd =='Partnership') {

  $p_rupld= '';  
 
  $p_pupld= '';
 
  $pro_uplds = '';
 
  $pro_pupds= '';
  
  $ptr_rupds= $fetchjvc->ptr_rupld;
  
  $ptr_pupds= $fetchjvc->ptr_pupd;
 
  $pl_rups= '';
 
  $pl_mupd= '';
  
  $pl_aupd= '';
 
  $lm_rupls= '';
 
  $lm_mupls= '';
  
  $lm_aupls= '';

  
}elseif($fetchjvc->cls_cmp_cd =='Private Limited'){

  $p_rupld= '';  
 
  $p_pupld= '';
 
  $pro_uplds = '';
 
  $pro_pupds= '';
  
  $ptr_rupds= '';
  
  $ptr_pupds= '';
 
  $pl_rups= $fetchjvc->pl_ruplcd;
 
  $pl_mupd= $fetchjvc->pl_plupld;
  
  $pl_aupd= $fetchjvc->upl_apvtl;
 
  $lm_rupls= '';
 
  $lm_mupls= '';
  
  $lm_aupls= '';

 
}elseif ($fetchjvc->cls_cmp_cd =='Limited') {

  $p_rupld= '';  
 
  $p_pupld= '';
 
  $pro_uplds = '';
 
  $pro_pupds= '';
  
  $ptr_rupds= '';
  
  $ptr_pupds= '';
 
  $pl_rups= '';
 
  $pl_mupd= '';
  
  $pl_aupd= '';
 
  $lm_rupls= $fetchjvc->lm_ruplcd;
 
  $lm_mupls= $fetchjvc->lm_ldupld;
  
  $lm_aupls= $fetchjvc->updl_alm;

 
}elseif ($fetchjvc->cls_cmp_cd =='') {

  $p_rupld= '';  
 
  $p_pupld= '';
 
  $pro_uplds = '';
 
  $pro_pupds= '';
  
  $ptr_rupds= '';
  
  $ptr_pupds= '';
 
  $pl_rups= '';
 
  $pl_mupd= '';
  
  $pl_aupd= '';

  $lm_rupls= '';
 
  $lm_mupls= '';
  
  $lm_aupls= '';
  
}


  $cprf_upls= $fetchjvc->cmpprf_cd;
 
  $pan_upls= $fetchjvc->uppan_cd;
 
  $msme_upls= $fetchjvc->upmsme_cd;
  
  $gst_upls= $fetchjvc->upgst_cd;
  
  $cnts_upls= $fetchjvc->upcntlis_cd;
 
   $mnpm_id= $fetchjvc->id; 
        

  $instjvs= mysqli_query($con, "INSERT INTO `tend_jv_client_finalsmnp`(`srch_id`, `select_id`,`mnpm_id`,`clscmp`, `p_rupld`, `p_pupld`, `pro_uplds`, `pro_pupds`, `ptr_rupds`, `ptr_pupds`, `pl_rups`, `pl_mupd`, `pl_aupd`, `lm_rupls`, `lm_mupls`, `lm_aupls`, `cprf_upls`, `pan_upls`, `msme_upls`, `gst_upls`, `cnts_upls`, `created_by`, `created_on`, `status`) VALUES ('$sid','$slcmpnm','$mnpm_id','$clscmp','$p_rupld','$p_pupld','$pro_uplds','$pro_pupds','$ptr_rupds','$ptr_pupds','$pl_rups','$pl_mupd','$pl_aupd','$lm_rupls','$lm_mupls','$lm_aupls','$cprf_upls','$pan_upls','$msme_upls','$gst_upls','$cnts_upls','$created_by','$created_on','1')");


}

  if($sqljv){

   $slcpdoa= mysqli_query($con, "SELECT x.*,y.* FROM `tend_jv_client_company_dtls` x, `tend_jv_client_company_otherinf` y WHERE x.`id` = y.`cmpy_id` AND x.`basic_id`='$slcmpnm'");
  
   // $count_oupld = mysqli_num_rows($slcpdoa);


    // Insert For JV comapny Details Other informations featch values 
                            
               if(mysqli_num_rows($slcpdoa) > 0){
                
                while($gtincmt=mysqli_fetch_object($slcpdoa)) {

                  $arr_cmpid[]= $gtincmt->id;

                  $arr_cothnm[]= $gtincmt->othename;

                 
                  $arr_upot[] = $gtincmt->upldothr;

                 }

                if(!empty($arr_cothnm))
                {
                
                  $total = count($arr_cothnm);


                    for($i = 0; $i<$total; $i++)
                    {

                      $cmp_id= array_values($arr_cmpid)[$i];
                     
                      $othname=array_values($arr_cothnm)[$i];

                      $othrup = array_values($arr_upot)[$i];

                    $instcoth= mysqli_query($con, "INSERT INTO `tend_jv_client_finalscothi` (`srch_id`,`select_id`,`coth_id`,`othernm`,`othruplds`,`created_by`,`created_on`,`status`) VALUES('$sid','$slcmpnm','$cmp_id','$othname','$othrup','$created_by','$created_on','1')");
                  
                  }

               }  
        
         }

// End  Of insert other infomations


  // For Manpower Details Uplode field
      $sqrymnp= mysqli_query($con, "SELECT x.*,y.*,y.`id` AS `mpid` FROM `tend_jv_client_manpower_dtls` x, `tend_jv_mnpr_apnd` y WHERE x.`id`= y.`md_id` AND x.`basic_id`='$slcmpnm'"); 

      if(mysqli_num_rows($sqrymnp) > 0){ 

        while ($getmdtlup= mysqli_fetch_object($sqrymnp)) {

          $arr_mpid[]= $getmdtlup->mpid;

          $arr_mdname[]= $getmdtlup->name_md;

          $arr_mddesg[]=  $getmdtlup->desgnt_md;

          $arr_mnupd[]= $getmdtlup->md_upld;
    
        }
      if(!empty($arr_mdname)){

        $mdtotal= count($arr_mdname);

        for($i=0; $i< $mdtotal; $i++)

        {

          $mnp_id= array_values($arr_mpid)[$i];

          $mpd_name= array_values($arr_mdname)[$i];

          $mp_desgn= array_values($arr_mddesg)[$i];

          $mdupdtl= array_values($arr_mnupd)[$i];

        //foreach($arr_mnupd as $mdupdtl) {

         
          $insrmnpd= mysqli_query($con, "INSERT INTO `tend_jv_cllient_finalsmndtl`(`srch_id`, `mselect_id`,`mnpw_id`,`mpdname`,`mpdesgn`, `mnpd_upld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$slcmpnm','$mnp_id','$mpd_name','$mp_desgn','$mdupdtl','$created_by','$created_on','1')");
          
             }

          }
      }
// print_r($arr_mnupd);


  //End Of Manpower Details Uplode field   


     // For JV client Credential Details

      $sltcrd= mysqli_query($con, "SELECT x.*,y.*,y.`id` AS `crdid` FROM `tend_jv_client_basic_info` x, `tend_jv_client_credential_apndetails` y WHERE x.`id`=y.`basic_id` AND y.`basic_id`='$slcmpnm'");

    if(mysqli_num_rows($sltcrd) > 0){ 

        while ($getcrdtl= mysqli_fetch_object($sltcrd)) {

          $arr_crdid[]= $getcrdtl->crdid;

          $arr_segmnt[]= $getcrdtl->sgm_crd; 
          
          $arr_crdltexp[]= $getcrdtl->expcrt;

          $arr_crdlwrk[]= $getcrdtl->wrkod;

        }
      if(!empty($arr_segmnt)){  
 
      $crdtotal= count($arr_segmnt);

      for($i= 0; $i < $crdtotal; $i++)

         {

       $crd_id= array_values($arr_crdid)[$i];   
       
       $crdsgmt= array_values($arr_segmnt)[$i];

       $crdeup= array_values($arr_crdltexp)[$i];

       $crdwrkup = array_values($arr_crdlwrk)[$i];

           $insrtcrd= mysqli_query($con, "INSERT INTO `tend_jv_client_finalscrdtl`(`srch_id`, `select_id`,`crdt_id`,`csegment`, `expupld`, `wrkupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$slcmpnm','$crd_id','$crdsgmt','$crdeup','$crdwrkup','$created_by','$created_on','1')");
          }

        }
      
        
      }



     // End Of JV client Credential Details

    //For Balance Sheet

      $slctbls= mysqli_query($con, "SELECT * FROM `tend_jv_client_fbalancesht` WHERE `basic_id`='$slcmpnm'");

      if(mysqli_num_rows($slctbls) > 0){ 

        while($getfbals= mysqli_fetch_object($slctbls)){

          $arr_bfinid[]=$getfbals->id; 

          $arr_bfinalyr[] = $getfbals->bls_finyr;

          $arr_fblst[] = $getfbals->bls_att;
        }

     if(!empty($arr_bfinalyr)){

        $blstotal= count($arr_bfinalyr);

        for($i= 0; $i < $blstotal; $i++)

        {
          
          $fbls_id= array_values($arr_bfinid)[$i];

          $flbsyear= array_values($arr_bfinalyr)[$i];

          $fbalsht = array_values($arr_fblst)[$i];
          

          $instbls= mysqli_query($con, "INSERT INTO `tend_jv_client_finalsbals`(`srch_id`, `select_id`,`fbls_id`,`blns_year`, `balsupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$slcmpnm','$fbls_id','$flbsyear','$fbalsht','$created_by','$created_on','1')");
        }

       }

      }   

    //End Of Balance Sheet
      //Income Tax Return
         $slctinr= mysqli_query($con, "SELECT * FROM `tend_jv_client_fincometaskr` WHERE `basic_id`='$slcmpnm'");

      if(mysqli_num_rows($slctinr) > 0){ 

        while($getinctr= mysqli_fetch_object($slctinr)){

          $arr_finctid[] = $getinctr->id;

          $arr_finct[] = $getinctr->itr_finyr;

          $arr_inctrtn[] = $getinctr->itr_att;
        }
       
       if(!empty($arr_finct)){

        //foreach ($arr_inctrtn as $inctskupld) 
        $inctotal= count($arr_finct);

        for($i= 0; $i< $inctotal; $i++)
        {

          $finctid= array_values($arr_finctid)[$i];

          $finctyr= array_values($arr_finct)[$i];

          $inctskupld = array_values($arr_inctrtn)[$i];
          
          $institask= mysqli_query($con, "INSERT INTO `tend_jv_client_finalsincomt`(`srch_id`, `select_id`,`finct_id`,`inctskyr`, `inctskupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$slcmpnm','$finctid','$finctyr','$inctskupld','$created_by','$created_on','1')");
        

        }

       }

      }   

      //End Income Tax Return

      //Credit Limit

      $slctcrdl = mysqli_query($con, "SELECT * FROM `tend_jv_client_fcredit_limit` WHERE `basic_id`='$slcmpnm'");

    if(mysqli_num_rows($slctcrdl) > 0){ 

      while ($getcrdlm= mysqli_fetch_object($slctcrdl)) {

        $arr_clmid[]= $getcrdlm->id;

        $arr_clmtyear[]= $getcrdlm->crd_finyr;

        $arr_crdlmt[] = $getcrdlm->crd_att;

      }
       
       if(!empty($arr_clmtyear)){

        $cltotal= count($arr_clmtyear);

      //foreach ($arr_crdlmt as $crdlimup) 
       for($i= 0; $i < $cltotal; $i++) 
      {   

        $clmid= array_values($arr_clmid)[$i];

        $clmyear= array_values($arr_clmtyear)[$i];

        $crdlimup= array_values($arr_crdlmt)[$i];

        $insrcl= mysqli_query($con, "INSERT INTO `tend_jv_client_finalscreditl`(`srch_id`, `select_id`,`clm_id`,`clmtyear`, `crdlimup`, `created_by`, `created_on`, `status`) VALUES ('$sid','$slcmpnm','$clmid','$clmyear','$crdlimup','$created_by','$created_on','1')");
      }
      
      }

     }
      //End Of Credit Limit
    //Cash Credit Limit

  $sccrdlm = mysqli_query($con, "SELECT * FROM `tend_jv_client_fin_cashclimit` WHERE `basic_id`='$slcmpnm'");

      if(mysqli_num_rows($sccrdlm) > 0){ 

      while ($getcshcrdl= mysqli_fetch_object($sccrdlm)) {

        $arr_cshlid[]= $getcshcrdl->id;

        $arr_cshlyr[] = $getcshcrdl->ccl_finyr;

        $arr_cshclmt[] = $getcshcrdl->ccl_att;

      }

    if(!empty($arr_cshlyr)){

      $cshltotal= count($arr_cshlyr);
    
      //foreach ($arr_cshclmt as $ccrdlupl) 
      for($i= 0; $i < $cshltotal; $i++)
      {

         $cshlmid= array_values($arr_cshlid)[$i];

         $cshlmyear= array_values($arr_cshlyr)[$i];

         $ccrdlupl= array_values($arr_cshclmt)[$i];


        $insrccl= mysqli_query($con, "INSERT INTO `tend_jv_client_finalscshclm`(`srch_id`, `select_id`,`cshlm_id`,`cshlmyear`, `ccrdlupl`, `created_by`, `created_on`, `status`) VALUES ('$sid','$slcmpnm','$cshlmid','$cshlmyear','$ccrdlupl','$created_by', '$created_on','1')");
       }

      }

     }

   // End Cash Credit Limit 

     //Sovency Certificate Limit

       $scrtlmt = mysqli_query($con, "SELECT * FROM `tend_jv_client_sovency_certificate_limit` WHERE `basic_id`='$slcmpnm'");

     if(mysqli_num_rows($scrtlmt) > 0){ 

      while ($getsvcl= mysqli_fetch_object($scrtlmt)) {

        $arr_svctid[]= $getsvcl->id;

        $arr_scltyr[]= $getsvcl->scl_finyr;

        $arr_svcl[] = $getsvcl->scl_att;

      }
  
    if(!empty($arr_scltyr)){

      $scltotal= count($arr_scltyr);

       for($i = 0; $i < $scltotal; $i++)
    
      { 

        $scvlid= array_values($arr_svctid)[$i];

        $scvlyear= array_values($arr_scltyr)[$i];

        $svclupld= array_values($arr_svcl)[$i];

        $insrtsvl= mysqli_query($con, "INSERT INTO `tend_jv_client_finalsvcrtlm`(`srch_id`, `select_id`,`scvl_id`,`scvlyear`, `svclupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$slcmpnm','$scvlid','$scvlyear','$svclupld','$created_by','$created_on','1')");
       }

      }

     }

     //End Of Sovency Certificate Limit

     //Turnover Summary Sheet

      $slct_turnov = mysqli_query($con, "SELECT * FROM `tend_jv_client_turnover_summary_sheet` WHERE `basic_id`='$slcmpnm'");

       if(mysqli_num_rows($slct_turnov) > 0){ 


      while ($getturns= mysqli_fetch_object($slct_turnov)) {

        $arr_tssid[]= $getturns->id;

        $arr_tssfyr[]= $getturns->tos_finyr;

        $arr_turnv[] = $getturns->tos_att;

      }
    if(!empty($arr_tssfyr)){

     $tnstotal= count($arr_tssfyr);

     for($i = 0; $i < $tnstotal; $i++)
      {  

         $tnvtid= array_values($arr_tssid)[$i];

        $tnsfyear= array_values($arr_tssfyr)[$i];

        $turnovupld= array_values($arr_turnv)[$i];

        $irturno= mysqli_query($con, "INSERT INTO `tend_jv_client_finalsturnos`(`srch_id`, `select_id`,`tnvr_id`, `tnsfyear`, `turnovupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$slcmpnm','$tnvtid','$tnsfyear','$turnovupld','$created_by','$created_on','1')");
       }

      }

     }

     //End Of Turnover Summary Sheet

     //Net Worth 
     $slct_netwrt = mysqli_query($con, "SELECT * FROM `tend_jv_client_net_worth` WHERE `basic_id`='$slcmpnm'");

      if(mysqli_num_rows($slct_netwrt) > 0){ 

      while ($getnetwr= mysqli_fetch_object($slct_netwrt)) {

        $arr_netwid[]= $getnetwr->id;

        $arr_ntwryr[] = $getnetwr->nw_finyr;

        $arr_netwr[] = $getnetwr->nw_att;

      }

    if(!empty($arr_netwr)){

      $netwtotal= count($arr_ntwryr);

      for($i= 0; $i < $netwtotal; $i++)

      {
        $ntwhid= array_values($arr_netwid)[$i];

         $ntwfyear= array_values($arr_ntwryr)[$i];

          $netwrtupld= array_values($arr_netwr)[$i];

        $irturno= mysqli_query($con, "INSERT INTO `tend_jv_client_finalsnetwrth`(`srch_id`, `select_id`,`nw_id`,`ntwfyear`, `netwrtupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$slcmpnm','$ntwhid','$ntwfyear','$netwrtupld','$created_by','$created_on','1')");

       }
      
      }
   
     }
     //End Of Net Worth

     //Working Capital

      $slct_wrkcpt = mysqli_query($con, "SELECT * FROM `tend_jv_client_fworking_capital` WHERE `basic_id`='$slcmpnm'");

      if(mysqli_num_rows($slct_wrkcpt) > 0){ 

      while ($getwrkcpt= mysqli_fetch_object($slct_wrkcpt)) {

        $arr_wrkid[]= $getwrkcpt->id;

        $arr_wcfyr[] = $getwrkcpt->wrc_finyr;

        $arr_wrkc[] = $getwrkcpt->wrc_att;

      }

     if(!empty($arr_wrkc)){
     
     $wctotal= count($arr_wcfyr);

     for($i= 0; $i < $wctotal; $i++)
      
      {  

        $wrkcid= array_values($arr_wrkid)[$i];

         $wcfyear= array_values($arr_wcfyr)[$i];

         $wrkcupld= array_values($arr_wrkc)[$i];
  

        $instwrkc= mysqli_query($con, "INSERT INTO `tend_jv_client_finalswrkcpt`(`srch_id`, `select_id`, `wrkc_id`, `wcfyear`, `wrkcupld`, `created_by`, `created_on`, `status`) VALUES ('$sid','$slcmpnm','$wrkcid','$wcfyear','$wrkcupld','$created_by','$created_on','1')");
       }

      }

     }

     //End Of Working Capital

  

    }
      echo "Successfully Assign";
  }
  else{

    echo "Problem Occurse During The Assign Or Assign Details Already Exit";

  }
}
    ?>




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
                                            
                                                $sl = 1;
                                                $jvasinq = mysqli_query($con, "SELECT x.*,y.*,y.`id` as `jvb_id` FROM `tend_jv_agremnt_assign` x, `tend_jv_client_basic_info` y WHERE x.`jv_company`=y.`id` AND x.`status`='1' AND  x.`srch_id`='$sid' ORDER BY x.`id` DESC");
                                             
                                                
                                                $countjva = mysqli_num_rows($jvasinq);

                                                if ($countjva > 0) {
                                                   while ($fthjvasn = mysqli_fetch_object($jvasinq)) {
                                            ?>
<script>
// This Script is Dynamic Hide/Show for "Tracking Report" Table.
 $("#calldetail<?php echo $fthjvasn->jvb_id; ?>").hide();

  $("#followupts<?php echo $fthjvasn->jvb_id; ?>").click(function(){

    $("#calldetail<?php echo $fthjvasn->jvb_id; ?>").show();

  });

  $("#ftmessage<?php echo $fthjvasn->jvb_id; ?>").click(function(){
   // alert('hi');

    $("#calldetail<?php echo $fthjvasn->jvb_id; ?>").hide();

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

<!--For Call details ajax -->
<script type="text/javascript">

$(document).ready(function(){
  
  $('#usrcalsbmtaj<?php echo $fthjvasn->jvb_id; ?>').click(function(){

var calida= $("#ascall_id<?php echo $fthjvasn->jvb_id; ?>").val();

var srchid =$("#srchidjv").val(); 

var cmpc = $("#cname_call<?php echo $fthjvasn->jvb_id; ?>").val();
  
  var cldt  =$("#call_date<?php echo $fthjvasn->jvb_id; ?>").val();

    var cldtl = $("#call_detls<?php echo $fthjvasn->jvb_id;?>").val();
 
    if(srchid != "" && calida !="") {

        $.ajax({

          url:"getjvclnta_cal.php",

          data:{sid:srchid,jva_id:calida,name_call:cmpc,call_date:cldt,call_detls:cldtl},

          type:'POST',

          success:function(data) {

             var caldata = $.trim(data);
          
             $("#csldtl<?php echo $fthjvasn->jvb_id; ?>").html(caldata);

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
                                                          
                                                         <a href="vwjvclnt_agrmt.php?bid=<?php echo $fthjvasn->jvb_id; ?>&srch_id=<?php echo $sid; ?>" style="text-decoration: none;" class="btn btn-primary btn-xs"><b>View</b></a>

                                                        </td>

                                            </tr>


                                           <tr>

                                          <td colspan='12' id="calldetail<?php echo $fthjvasn->jvb_id; ?>" style = "border-style: solid; border-width: 5px; border-color: darkred;position: relative;">

                                          <div class="col-lg-12">

                                           <!--  <tr>

                                            <td colspan='9'> -->

                                            <form name="followup" id="followup" method="post" enctype="multipart/form-data">

                                            <input type="hidden" name="ascall_id" id="ascall_id<?php echo $fthjvasn->jvb_id; ?>" value="<?php echo $fthjvasn->jvb_id; ?>"> 

                                            <input type="hidden" name="srchidjv" id="srchidjv" value="<?php echo $sid; ?>">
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

                                              <input type="text" name="call_date" id="call_date<?php echo $fthjvasn->jvb_id;?>" class="form-control call_date" placeholder="YYYY-MM-DD" autocomplete="off">
                                                
                                            </div>

                                           </div>
                                           <div class="col-lg-3">

                                             <div class="form-group">

                                              <label for="call_dur">Duration</label>

                                               <input type="text" name="call_dur" id="call_dur<?php echo $fthjvasn->jvb_id;?>" class="form-control" autocomplete="off" readonly>

                                           </div>

                                           </div>

                                           <div class="col-lg-4">

                                             <div class="form-group">

                                              <label for="call_detls">Details</label>

                                             <textarea name="call_detls" id="call_detls<?php echo $fthjvasn->jvb_id;?>" class="form-control" rows="3"></textarea>

                                            </div>

                                           </div>

                                          </div>
                                         
                                          <button type="button" name="usrcalsbmtaj" id="usrcalsbmtaj<?php echo $fthjvasn->jvb_id; ?>" class="btn btn-success mr-2">Submit</button>
                                            </form>
                                            <br><br>

                                           <!--  </td>

                                            </tr> -->
                                            

                                           <!--  <div class="row" ></div>  -->    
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

                                <th><button type="button" id="ftmessage<?php echo $fthjvasn->jvb_id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
                                

                                </tr>
                                 
                                
                                
                                

                              </thead>  
                              <tbody id="csldtl<?php echo $fthjvasn->jvb_id; ?>">

<?php   

 $qryftst = mysqli_query($con, "SELECT x.*, y.`fullname`, DATE(x.created_on) as cdate FROM `tend_jvasg_call_dtls` x, `mstr_emp` y where x.`jvasgncall_by` = y.`id` AND x.`jvasgn_id` = '$fthjvasn->jvb_id' AND x.`srch_id`='$sid' ORDER BY x.`id` DESC");
 
 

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



                                        
<?php
	}
?>
