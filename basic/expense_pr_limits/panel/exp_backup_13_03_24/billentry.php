<?php 
   require_once('../../auth.php');
   require_once('../../config.php'); 
   require_once('../../workflownotif.php');   
   include('../../approvalmatrixfunction.php');  
  
 ?>  
   
 
 <?php if(isset($_POST['rqstsbmt'])){ // Add query 


   $createdby =$_SESSION['ERP_SESS_ID'];
   
   $current_date = date("Y-m-d H:i:s");
   $org =mysqli_real_escape_string($con , $_POST['org']);
   $state =mysqli_real_escape_string($con , $_POST['state']);      
   $gstin =mysqli_real_escape_string($con , $_POST['gstin']);           
   $todaydt =mysqli_real_escape_string($con , $_POST['todaydt']);       
   $invcnmr =mysqli_real_escape_string($con , $_POST['invcnmr']);    
   $splrnm =mysqli_real_escape_string($con , $_POST['splrnm']);        
   $mail=mysqli_real_escape_string($con , $_POST['mail']);
   $suplrentdt=mysqli_real_escape_string($con , $_POST['suplrentdt']);
   $invctyp=mysqli_real_escape_string($con , $_POST['invctyp']);
   $cntnm=mysqli_real_escape_string($con , $_POST['cntnm']);
   $cntnbr=mysqli_real_escape_string($con , $_POST['cntnbr']);
   $suplrgstin=mysqli_real_escape_string($con , $_POST['suplrgstin']);
   $adres=mysqli_real_escape_string($con , $_POST['adres']);
   $ttlqty=mysqli_real_escape_string($con , $_POST['ttlqty']);

   $prrecd=mysqli_query($con,"select id from `exp_suplr_bill_entry`");  // used for generating refence number
   $cntrd=mysqli_num_rows($prrecd);
   $new_cnt=$cntrd+1;
   $refno='Sbe-'.$new_cnt;
   
   $duplicatecntqry=mysqli_query($con,"select id from `exp_suplr_bill_entry` where invc_no='$invcnmr'");
   $duplicatecnt=mysqli_num_rows($duplicatecntqry);
   if($duplicatecnt>0){ ?>
   <script>
      alert('! Unable to Add Expense Bill. Invoice No. already exist.');
   </script>
   
   
   <?php }else{ 
   $datamove=mysqli_query($con,"INSERT INTO exp_suplr_bill_entry(refno,orgid,stateid,gstin,rcdentrydate,invc_no,invc_typ,suplr_comp_nm,sulpr_mail,suplr_dt,suplr_cnct_nm,suplr_cnct_no,sulpr_gstno,suplr_add,ttl_qty,created_on,created_by,status, stage_no) VALUES ('$refno','$org','$state','$gstin','$todaydt','$invcnmr','$invctyp','$splrnm','$mail','$suplrentdt','$cntnm','$cntnbr','$suplrgstin','$adres','$ttlqty','$current_date','$createdby','0', '0')");   
   if($datamove){      
         $current_date = date("Y-m-d H:i:s");
         $last_id = mysqli_insert_id($con);
         $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address 
         $entity = count($_POST['entity']);
         $totalsum=0;
         for($i = 0; $i < $entity; $i++){
            if($_POST['entity'][$i]!='' && $_POST['hsn'][$i]!='' && $_POST['qty'][$i]!='' && $_POST['rate'][$i]!=''  && $_POST['prj_nm'][$i]!=''   ){
               $entity1=mysqli_real_escape_string($con, $_POST['entity'][$i]);   ///   $entity1
               $hsn1=mysqli_real_escape_string($con , $_POST['hsn'][$i]);   ///$hsn1
               $qty1=mysqli_real_escape_string($con , $_POST['qty'][$i]);      ///   $qty1
               $rate1=mysqli_real_escape_string($con , $_POST['rate'][$i]);  ///$rate1
               $uom1=mysqli_real_escape_string($con , $_POST['uom'][$i]);
               $ttlamnt1=$qty1 * $rate1;       /// $ttlamnt
               //igst
               if(isset($_POST['igst'][$i])){
                     $igstprcn1=mysqli_real_escape_string($con , $_POST['igst'][$i]); // //  igst%
                     $igstamount=$ttlamnt1*($igstprcn1/100);
               }else{
                     $igstprcn1=0;
                     $igstamount=0;
               }
               //cgst
               if(isset($_POST['cgst'][$i])){
                     $cgstprcn1=mysqli_real_escape_string($con , $_POST['cgst'][$i]);  // //  cgst%   
                     $cgstamount=$ttlamnt1*($cgstprcn1/100);
               }else{
                     $cgstprcn1=0;  // //  cgst%   
                     $cgstamount=0;
               }
               if(isset($_POST['sgst'][$i])){
                     $sgstprcn1=mysqli_real_escape_string($con , $_POST['sgst'][$i]);   // //  sgst% 
                     $sgstamount=$ttlamnt1*($sgstprcn1/100);
               }else{
                     $sgstprcn1=0;  // //  cgst% 
                     $sgstamount=0;
               }
               $allgstpercentage=$igstprcn1+$cgstprcn1+$sgstprcn1; //$totalgstpercentage
               $totalgstamount=$igstamount+$cgstamount+$sgstamount; //totalgstamount
               $allfinalamnt=$totalgstamount+$ttlamnt1;      // finalcalculatedamount
               $amount1=mysqli_real_escape_string($con , $_POST['amount'][$i]);   // final amount
               $prj_nm1=mysqli_real_escape_string($con , $_POST['prj_nm'][$i]);                    //  project
               $subprojectid1=mysqli_real_escape_string($con , $_POST['subprojectid'][$i]); /// sub project
               if($_POST['bmsid'][$i]>0)$bmsid1=mysqli_real_escape_string($con , $_POST['bmsid'][$i]);
               else $bmsid1=0;
               $totalsum=$totalsum+$allfinalamnt;

              
               $apnddatamove=mysqli_query($con,"INSERT INTO exp_splrbill_amount_dtl(splrbllentryid,entity,hsn,qty,rate,igstprcnt,cgstprcnt,sgstprcnt,igstamnt,cgstamnt,sgstamnt,ttlgstprcnt,ttlgstamnt,finalamnt,amount,prj,prj_sub,bms,uom) VALUES ('$last_id','$entity1','$hsn1','$qty1','$rate1','$igstprcn1','$cgstprcn1','$sgstprcn1','$igstamount','$cgstamount','$sgstamount','$allgstpercentage','$totalgstamount','$allfinalamnt','$ttlamnt1','$prj_nm1','$subprojectid1','$bmsid1','$uom1')");

 
               
               // Insert into the history table using the last inserted ID
               $historyInsertQuery = "INSERT INTO `exp_suplr_bill_entry_history_table`(`parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`, `ip_address`) VALUES ('$last_id','Request Raised','0', '$current_date', '$createdby', 'Raised','0','0000-00-00','0', '$ip_address')";
               $historySql = mysqli_query($con, $historyInsertQuery);


              
            }
         }
   
         //==========upload doc=============
            if(isset($_FILES['attchfile'])){
               $errors= array();
               $file_name = $_FILES['attchfile']['name'];
               $file_size =$_FILES['attchfile']['size'];
               $file_tmp =$_FILES['attchfile']['tmp_name'];
               $file_ext=strtolower(end(explode('.',$_FILES['attchfile']['name'])));
               $extensions= array("jpeg","jpg","pdf");
               if(in_array($file_ext,$extensions)=== false){
                     $errors[]="Extension not allowed, please choose a JPEG or pdf file.";
               }
               if($file_size > 2097152){
                     $errors[]='File size must be exactly 2 MB';
               }
               if(empty($errors)==true){
                     // if(!file_exists("uploads/expensebilldoc/".$lid)){
                     //     mkdir("vendor_voucher_upload/".$lid);
                     // }                        
                     //$pth = "uploads/expensebilldoc/".$file_name;
                     $file_name="expbill_".$last_id.".".$file_ext; 
                     $pth = "uploads/expensebilldoc/".$file_name; 
                     move_uploaded_file($file_tmp,$pth);
                     $squpdt = mysqli_query($con,"UPDATE exp_suplr_bill_entry SET doc_path='$pth' where id='$last_id'") or die(mysqli_error($con));
               }
            }                    
         //==========upload doc=============
   
         if(isset($apnddatamove) || isset($datamove) || isset($historySql)){
            $ttlamntupdt=mysqli_query($con,"UPDATE exp_suplr_bill_entry SET `total_amount`='$totalsum'  WHERE `id`='$last_id'");
            if(isset($ttlamntupdt) || isset($apnddatamove) || isset($datamove) || isset($historySql) ){
               //=========Work Flow Notification============
               // $current_date= date('Y-m-d H:i:s');
               $menuurl = "expense/panel/billlist.php";
               $menuid = getMenuById($con,$menuurl);
               $empid = $createdby;
               $dept_id = getdeptid($con,$empid);
               $stage_no = '0'; 
               $status = '0';
               $employeeid = getapprover($con,$menuid,$stage_no ,$status ,"","",$dept_id,"");
              
               $status_type = "Added";
               $last_id = '';
               $page_url = "expense/panel/billlist.php";
               $notmsg = "Bill Entry  :". $refno ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";   
               sendWfnotification($con,$notmsg,$last_id,"Bill Details",'','',$employeeid,$page_url,$createdby);          
               //=========Work Flow Notification============
               ?>
          <script>
         alert('Expense Bill Added Successfully.');
         document.location = "<?php echo SITE_URL; ?>/basic/expense/panel/billlist.php";
         </script>
      <?php }        
   }
   }
   }
}

if(isset($_POST['updatesbmt'])) // update query    
   {
      
   $id = $_GET['id'];   
   $fetch_query = "SELECT * FROM exp_suplr_bill_entry WHERE id = $id";  
   $result = mysqli_query($con, $fetch_query);
   $row = mysqli_fetch_assoc($result);
   $createdby =$_SESSION['ERP_SESS_ID'];   
   $current_date = date("Y-m-d H:i:s");
   $org =mysqli_real_escape_string($con , $_POST['org']);   
   $state =mysqli_real_escape_string($con , $_POST['state']);      
   $gstin =mysqli_real_escape_string($con , $_POST['gstin']);           
   $todaydt =mysqli_real_escape_string($con , $_POST['todaydt']);       
   $invcnmr =mysqli_real_escape_string($con , $_POST['invcnmr']);   
   $splrnm =mysqli_real_escape_string($con , $_POST['splrnm']);        
   $mail=mysqli_real_escape_string($con , $_POST['mail']);              
   $suplrentdt=mysqli_real_escape_string($con , $_POST['suplrentdt']);         
   $invctyp=mysqli_real_escape_string($con , $_POST['invctyp']);         
   $cntnm=mysqli_real_escape_string($con , $_POST['cntnm']);    
   $cntnbr=mysqli_real_escape_string($con , $_POST['cntnbr']);
   $suplrgstin=mysqli_real_escape_string($con , $_POST['suplrgstin']);
   $adres=mysqli_real_escape_string($con , $_POST['adres']);  
   $ttlqty=mysqli_real_escape_string($con , $_POST['ttlqty']);
   //$ttlamount=mysqli_real_escape_string($con , $_POST['ttlamount']);
   
   $gstin=trim($gstin);  
   $prrecd=mysqli_query($con,"select id from `exp_suplr_bill_entry`");  // used for generating refence number
   $cntrd=mysqli_num_rows($prrecd);
   $new_cnt=$cntrd+1;
   $refno='Sbe-'.$new_cnt;

   $datamove=mysqli_query($con,"UPDATE exp_suplr_bill_entry SET `orgid` = '$org', `stateid` = '$state', `gstin` = '$gstin' ,`invc_no` = '$invcnmr', `invc_typ`='$invctyp' , `suplr_comp_nm`='$splrnm' , `sulpr_mail`='$mail' , `suplr_cnct_nm`='$cntnm' , `suplr_cnct_no`= '$cntnbr' , `sulpr_gstno`= '$suplrgstin' , `suplr_add`= '$adres',`ttl_qty`='$ttlqty',`status` ='0', `stage_no`= '0'  WHERE `id`='$id'");

  
   //  $dataquery=mysqli_query($con,$datamove);
   if($datamove)
   {     
      $deletedata=mysqli_query($con,"delete from  exp_splrbill_amount_dtl where `splrbllentryid`='$id' ");
      if($deletedata)
    {   
      $totalsum=0;
      $entity = count($_POST['entity']);
      for($i = 0; $i < $entity; $i++)
    {     
     if($_POST['entity'][$i]!='' && $_POST['hsn'][$i]!='' && $_POST['qty'][$i]!='' && $_POST['rate'][$i]!='' && ($_POST['igst'][$i]!='' || $_POST['cgst'][$i]!='' || $_POST['sgst'][$i]!='' ) && $_POST['prj_nm'][$i]!=''   ){   
      $entity1=mysqli_real_escape_string($con, $_POST['entity'][$i]); ///   $entity1
      $hsn1=mysqli_real_escape_string($con , $_POST['hsn'][$i]);   ///$hsn1
      $qty1=mysqli_real_escape_string($con , $_POST['qty'][$i]);      ///   $qty1
      $uom1=mysqli_real_escape_string($con , $_POST['uom'][$i]);
      $rate1=mysqli_real_escape_string($con , $_POST['rate'][$i]);  ///$rate1
      $ttlamnt1=$qty1 * $rate1;       /// $ttlamnt
   
      //igst
      if(isset($_POST['igst'][$i])){
      $igstprcn1=mysqli_real_escape_string($con , $_POST['igst'][$i]); // //  igst%
      $igstamount=$ttlamnt1*($igstprcn1/100);
      }else{
      $igstprcn1=0;
      $igstamount=0;
      }   
   
      //cgst
      if(isset($_POST['cgst'][$i])){
      $cgstprcn1=mysqli_real_escape_string($con , $_POST['cgst'][$i]);  // //  cgst%   
      $cgstamount=$ttlamnt1*($cgstprcn1/100);
      }else{
      $cgstprcn1=0;  // //  cgst%   
      $cgstamount=0;
      }
   
      if(isset($_POST['sgst'][$i])){
      $sgstprcn1=mysqli_real_escape_string($con , $_POST['sgst'][$i]);   // //  sgst%  
      $sgstamount=$ttlamnt1*($sgstprcn1/100);
      }else{
      $sgstprcn1=0;  // //  cgst%   
      $sgstamount=0;
      }
    
      $allgstpercentage=$igstprcn1+$cgstprcn1+$sgstprcn1; //$totalgstpercentage
      $totalgstamount=$igstamount+$cgstamount+$sgstamount; 
   
      $allfinalamnt=$totalgstamount+$ttlamnt1;      // finalcalculatedamount
      $amount1=mysqli_real_escape_string($con , $_POST['amount'][$i]);   // final amount
      $prj_nm1=mysqli_real_escape_string($con , $_POST['prj_nm'][$i]);                    //  project
      $subprojectid1=mysqli_real_escape_string($con , $_POST['subprojectid'][$i]); /// sub project
      $bmsid1=mysqli_real_escape_string($con , $_POST['bmsid'][$i]);
      // @@@@@@@@@@@@@@@@@@           %%%%%%%%%%%%%%%%%%        #####################
      $totalsum=$totalsum+$allfinalamnt;

      // $prrecd=mysqli_query($con,"select splrbllentryid from `exp_splrbill_amount_dtl` where `splrbllentryid`='$id'");  // used for generating refence number
      // $cntrd=mysqli_num_rows($prrecd);
      // $new_cnt=$cntrd+1;
      // $refno='Sbe-'.$new_cnt;
     
      $message = "Expense Bill: ".$refno." updated successfully. ";
      
      $created_at = date("Y-m-d H:i:s");
      $ip_address = $_SERVER['REMOTE_ADDR'];
      $createdby = $_SESSION['ERP_SESS_ID'];
      $stage_no = '0';
      $approve_status = '0';
      $parent_id = $id;
      // echo $parent_id;exit;
      $remark = "Updated";        

      $apnddatamove=mysqli_query($con,"INSERT into exp_splrbill_amount_dtl(splrbllentryid,    entity,    hsn,    qty,     rate,   igstprcnt,          cgstprcnt,       sgstprcnt,         igstamnt,         cgstamnt,         sgstamnt,         ttlgstprcnt,       ttlgstamnt,         finalamnt,          amount,          prj,           prj_sub,          bms,      uom) VALUES 
      ('$id',          '$entity1',          '$hsn1'          ,'$qty1',          '$rate1',          '$igstprcn1',          '$cgstprcn1',          '$sgstprcn1',          '$igstamount',          '$cgstamount',          '$sgstamount',          '$allgstpercentage',  '$totalgstamount',        '$allfinalamnt',          '$ttlamnt1',          '$prj_nm1',          '$subprojectid1',          '$bmsid1','$uom1')");

      $up_state_history_details = "INSERT INTO `exp_suplr_bill_entry_history_table` (`parent_id`, `message`, `created_at`, `created_by`,`remark`, `stage_no`, `hold_end_date`, `approve_status`, `ip_address`) VALUES ('$parent_id', '$message', '$created_at', '$createdby','$remark', '$stage_no', '0000-00-00', '$approve_status',  '$ip_address')";

      $up_state_history_details_sql = mysqli_query($con, $up_state_history_details);

    }
      if(isset($apnddatamove) || isset($deletedata)||isset($datamove) || isset($up_state_history_details_sql)){
        
       $ttlamntupdt=mysqli_query($con,"UPDATE exp_suplr_bill_entry SET `total_amount`='$totalsum'  WHERE `id`='$id'");
   
       if(isset($ttlamntupdt) || isset($apnddatamove) || isset($deletedata)||isset($datamove) || isset($up_state_history_details_sql)){
         
        $menuurl = "expense/panel/billlist.php";
        $menuid = getMenuById($con,$menuurl);
        $empid = $createdby;     
        $dept_id = getdeptid($con,$empid);
        $stage_no = '0';
        $status = '0';
        $employeeid = getapprover($con,$menuid,$stage_no ,$status ,'0','0',$dept_id,'0');
        // echo $employeeid;exit;
        $status_type = "Updated";
        $last_id = '';
        $page_url = "expense/panel/billlist.php";
        $notmsg = "Expense Bill :". $refno . " ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." Pending for approval";
        sendWfnotification($con,$notmsg,$last_id,"Expense Bill Details",'0','0',$employeeid,$page_url,$createdby);
       $msg="Supplier Bill Entry Updated";
       }        
      }
   }
   }
   }
   }
?>
      <style type="text/css">
         .form-control{
          padding: 5px 2px;
         }
         .table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th {
         padding: 4px;
         }
      </style>
       

       <script>
        // Form Validation
        $(document).ready(function(){
            $("#rqstsbmt").click(function(){              
                var org = $("#org").val();                
                var state = $("#state").val();
                var gstin = $("#gstin").val();
                var todaydt = $("#todaydt").val();
                var invcnmr = $("#invcnmr").val();
                var splrnm =$("#splrnm").val();
                var mail=$('#mail').val();
                var suplrentdt=$('#suplrentdt').val();
                var invctyp=$('#invctyp').val();
                var cntnm=$('#cntnm').val();
                var cntnbr=$('#cntnbr').val();
                var suplrgstin=$('#suplrgstin').val();
                var uom=$('#uom').val();
                var entity=$('#entity').val();  
                var hsn=$('#hsn').val();
                var qty=$('#qty').val();
                var rate=$('#rate').val();
                var igst=$('#igst').val();
                var cgst=$('#cgst').val();
                var sgst=$('#sgst').val();
                var amount=$('#amount').val();
                var prj_nm=$('#prj_nm').val();
                // Checking for Blank Fields.
   //              if( organisation ==''){        
   //    $("#org_idmsg").html("Please, Enter Organisation Name.");
   //    $("#errororg_id").show().delay(6000).fadeOut();
   //    $('#organisation').css("border","1px solid #ec1313");
   //    $('#organisation').focus();
   //    $("#organisation").delay(5000).css("border", "1px solid #ccc");
   //    return false;

   //  }
                if( org ==''){ 
                  $("#org_idmsg").html("Please, Enter Organisation Name.");
                  $("#errororg_id").show().delay(6000).fadeOut();
                  $('#org').css("border","1px solid #ec1313");
                  $('#org').focus();
                  $("#org").delay(5000).css("border", "1px solid #ccc");
                    return false;
                }else if( state ==''){
                  $("#org_idmsgd").html("Please, Enter State Name.");
                  $("#errororg_idd").show().delay(6000).fadeOut();
                  $('#org').css("border","1px solid #ec1313");
                  $('#state').css("border","2px solid #ec1313");                  
                  $('#state').focus();
                  $("#state").delay(5000).css("border", "1px solid #ccc");
                  return false;
                }else if( invcnmr==''){
                  $("#invcnmr_idmsg").html("Please, Enter Invoice Number.");
                  $("#erroinvcnmr_id").show().delay(6000).fadeOut();
                  $('#org, #state,#gstin').css("border","1px solid #D3D3D3");
                  $('#invcnmr').css("border","2px solid #ec1313");                  
                  $('#invcnmr').focus();
                  $("#invcnmr").delay(5000).css("border", "1px solid #ccc");
                  return false;
                  
                }else if( suplrentdt==''){
                  $("#suplrentdt_idmsg").html("Please, Enter  Supplier Date.");
                  $("#errosuplrentdt_id").show().delay(6000).fadeOut();
                  $('#org, #state,#gstin,#invcnmr').css("border","1px solid #D3D3D3");
                  $('#suplrentdt').css("border","2px solid #ec1313");                  
                  $('#suplrentdt').focus();
                  $("#suplrentdt").delay(5000).css("border", "1px solid #ccc");
                  return false;
                  
                }else if( splrnm==''){
                  $("#splrnm_idmsg").html("Please, Enter Supplier Name.");
                  $("#errosplrnm_id").show().delay(6000).fadeOut();
                  $('#org, #state,#gstin,#invcnmr,#suplrentdt').css("border","1px solid #D3D3D3");
                  $('#splrnm').css("border","2px solid #ec1313");                  
                  $('#splrnm').focus();
                  $("#splrnm").delay(5000).css("border", "1px solid #ccc");
                  return false;
                  
                }else if( invctyp==''){
                  $("#invctyp_idmsg").html("Please, Enter Invoice Type.");
                  $("#erroinvctyp_id").show().delay(6000).fadeOut();
                  $('#org, #state,#gstin,#invcnmr,#suplrentdt,#splrnm').css("border","1px solid #D3D3D3");
                  $('#invctyp').css("border","2px solid #ec1313");
                  $("#invctyp").delay(5000).css("border", "1px solid #ccc");
                  $('#invctyp').focus();
                  return false;
                    
                }else if( entity==''){
                  $("#entity_idmsg").html("Please, Enter Invoice Type.");
                  $("#errentity_id").show().delay(6000).fadeOut();
                    $('#org, #state,#gstin,#invcnmr,#suplrentdt,#invctyp,#splrnm').css("border","1px solid #D3D3D3");
                    $('#entity').css("border","2px solid #ec1313");
                    $("#entity").delay(5000).css("border", "1px solid #ccc");
                    $('#entity').focus();
                    return false;
                }else if( hsn==''){
                    $('#org, #state,#gstin,#invcnmr,#suplrentdt,#suplrentdt,#invctyp,#splrnm,#entity').css("border","1px solid #D3D3D3");
                    $('#hsn').css("border","2px solid #ec1313");
                    alert("Enter hsn");
                    $('#hsn').focus();
                    return false;
                }else if( qty==''){
                  $("#qty_idmsg").html("Please, Enter quantity.");
                  $("#errqty_id").show().delay(6000).fadeOut();
                  $('#org, #state,#gstin,#invcnmr,#suplrentdt,#suplrentdt,#invctyp,#splrnm,#entity,#hsn').css("border","1px solid #D3D3D3");
                  $('#qty').css("border","2px solid #ec1313");
                  $('#qty').delay(5000).queue(function (next) {
                     $(this).css("border", "1px solid #ccc");
                     next();
                  });
                  $('#qty').focus();
                  return false;
                   
                }else if( rate==''){
               $("#rate_idmsg").html("Please, Enter rete.");
               $("#errrate_id").show().delay(6000).fadeOut();               
               $('#org, #state,#gstin,#invcnmr,#suplrentdt,#suplrentdt,#invctyp,#splrnm,#entity,#hsn,#qty').css("border","1px solid #D3D3D3");
               $('#rate').css("border","2px solid #ec1313");
               $('#rate').delay(5000).queue(function (next) {
                     $(this).css("border", "1px solid #ccc");
                     next();
                  });
               $('#rate').focus();
               return false;
                  
                }else if( uom==''){
                    $('#org, #state,#gstin,#invcnmr,#suplrentdt,#invctyp,#splrnm,#entity,#hsn,#qty,#rate').css("border","1px solid #D3D3D3");
                    $('#uom').css("border","2px solid #ec1313");
                    alert("Enter uom");
                    $('#uom').focus();
                    return false;
                }else if( amount==''){
                    $('#org, #state,#gstin,#invcnmr,#suplrentdt,#invctyp,#splrnm,#entity,#hsn,#qty,#igst,#cgst,#sgst,#rate').css("border","1px solid #D3D3D3");
                    $('#amount').css("border","2px solid #ec1313");
                    alert("Enter amount");
                    $('#amount').focus();
                    return false;
                }else if( prj_nm==''){
                    $('#org, #state,#gstin,#invcnmr,#suplrentdt,#invctyp,#splrnm,#entity,#hsn,#qty,,#igst,#cgst,#sgst,#rate,#amount').css("border","1px solid #D3D3D3");
                    $('#prj_nm').css("border","2px solid #ec1313");
                    alert("Enter project name");
                    $('#prj_nm').focus();
                    return false;
                }else{
                    return true;
                }
            });
         });
         
      </script>
      <script type="text/javascript">  
         $(document).ready(function(){
         
             var max_fields      = 100; //Maximum input boxes allowed
             var wrapper         = $(".input_fields_wrap"); //Fields wrapper
             var add_button      = $(".add_field_button"); //Add button ID
               var x = 1; //initlal text box count
               var y =100;         
               $(add_button).click(function(e){ //on add input button click
                 //alert("boom");
                 //var suplrgstin = $("#suplrgstin").val(); 
                 //alert("under append suplrgstin = "+suplrgstin);
                 e.preventDefault(); //max input box allowed
                 if(x < max_fields){ //max input box allowed
                   x++;
                     // y++;
                     $(wrapper).append('<tr id="append" class="odtls"><td><select name="entity[]" id="entity'+y+'" data-id="'+y+'"  class="form-control" required><?php echo '<option value="">Choose Material</option>'; $pq = "SELECT material_name,id FROM `prj_material` where status='1'"; $pfq=mysqli_query($con,$pq); while($pgq = mysqli_fetch_object($pfq)) {echo '<option value="'.$pgq->id.'">'.$pgq->material_name.'</option>'; } ?></select></td><td><input type="text" class="form-control" readonly name="hsn[]" id="hsn'+y+'" value="" autocomplete="off" required></td><td><input type="text" class="form-control qtysum" name="qty[]" id="qty'+y+'" data-id="'+y+'"   value="" autocomplete="off" onkeyup="qnty();" required></td><td><input type="text" class="form-control" name="rate[]" id="rate'+y+'" data-id="'+y+'" value="" autocomplete="off" required></td><td><select id="uom'+y+'" name="uom[]" class="form-control" required><option value="">--Unit of Measurement--</option></select></td><td><select class="form-control igst" name="igst[]" id="igst'+y+'" data-id="'+y+'" autocomplete="off" disabled required onchange="calctn()"><?php $pq = mysqli_query($con,"SELECT * FROM `fin_gst_slab` where taxtyp='Integrated' and iotyp='Input'  and status='1' "); $cntgst=mysqli_num_rows($pq); if($cntgst>0){ echo '<option value="">'."select igst %".'</option>'; while ($pgq = mysqli_fetch_object($pq)) {  echo '<option value="'.$pgq->intstrate.'">'.strtolower($pgq->gstslab).'</option>';  } }else{ echo '<option value="">'."$cntgst NA".'</option>'; } ?> </select></td><td><select class="form-control gst cgst" name="cgst[]"  id="cgst'+y+'" data-id="'+y+'"  autocomplete="off"  disabled required onchange="calctn()"><?php $pq = mysqli_query($con,"SELECT * FROM `fin_gst_slab` where taxtyp='Central' and iotyp='Input'  and status='1' "); $cntgst=mysqli_num_rows($pq); if($cntgst>0){ echo '<option value="">'."select cgst %".'</option>';  while ($pgq = mysqli_fetch_object($pq)) {  echo '<option value="'.$pgq->intstrate.'">'.strtolower($pgq->gstslab).'</option>';  } }else{ echo '<option value="">'."NA".'</option>'; } ?> </select></td><td><select class="form-control gst sgst" name="sgst[]" autocomplete="off"   id="sgst'+y+'" data-id="'+y+'"  disabled required onchange="calctn()"><?php $pq = mysqli_query($con,"SELECT * FROM `fin_gst_slab` where taxtyp='State' and iotyp='Input'  and status='1' "); $cntgst=mysqli_num_rows($pq); if($cntgst>0){ echo '<option value="">'."select sgst %".'</option>';  while ($pgq = mysqli_fetch_object($pq)) {  echo '<option value="'.$pgq->intstrate.'">'.strtolower($pgq->gstslab).'</option>';  } }else{ echo '<option value="">'." NA".'</option>'; } ?> </select></td><td><input type="text" class="form-control amountsum" name="amount[]" readonly  onkeyup="amnt();"  id="amount'+y+'" value="" autocomplete="off" required></td><td><select  name="prj_nm[]" id="prj_nm'+y+'" data-id="'+y+'" class="form-control" required><?php echo '<option value="">Choose Project</option>'; $pq = "SELECT * FROM `prj_project` where status='1'"; $pfq=mysqli_query($con,$pq); while ($pgq = mysqli_fetch_object($pfq)) { echo '<option value="'.$pgq->id.'">'.$pgq->pname.'</option>'; } ?></select></td><td><select id="subprojectid'+y+'" name="subprojectid[]" class="form-control" required><option value="">--Choose bms Project--</option></select></td><td><select id="bmsid'+y+'" name="bmsid[]" class="form-control"><option value="">--Choose bms Project--</option></select></td><td><button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;">X</button></td></tr>');
                 }
                 invoicechange();  //************rte function here******
                 $("#entity"+y).change(function(){        
                   var did = $(this).attr("data-id");
                   var entity = $("#entity"+did).val();
                   if( entity != ''){
                     $.ajax({
                       url:"expbillentryajax.php",
                       data:{entity:entity},
                       type:'POST',
                       success:function(hulk){
                         var pd = $.trim(hulk);
                         $("#hsn"+did).val(pd);
                       }
                     });
                   }
                 });
         
                 $("#entity"+y).change(function(){        
                   var did = $(this).attr("data-id");
                   var entity = $("#entity"+did).val();
                   if( entity != ''){
                     $.ajax({
                       url:"expbillentryajax.php",
                       data:{uom:entity},
                       type:'POST',
                       success:function(hulk){
                         var pd = $.trim(hulk);
                         $("#uom"+did).html(pd);
                       }
                     });
                   }
                 });
         
                 $("#prj_nm"+y).change(function(){           
                   var did = $(this).attr("data-id");
                   var prj_nm = $("#prj_nm"+did).val();
                   if( prj_nm != ''){
                     $.ajax({
                       url:"expbillentryajax.php",
                       data:{prj_sub:prj_nm},
                       type:'POST',
                       success:function(hulk){
                         var pd = $.trim(hulk);
                         $("#subprojectid"+did).html(pd);
                       }
                     });
                   }
                 });
         
                 $("#prj_nm"+y).change(function(){           
                   var did = $(this).attr("data-id");
                   var prj_nm = $("#prj_nm"+did).val();
                   if( prj_nm != ''){
                     $.ajax({
                       url:"expbillentryajax.php",
                       data:{bms:prj_nm},
                       type:'POST',
                       success:function(hulk){
                         var pd = $.trim(hulk);
                         $("#bmsid"+did).html(pd);
                       }
                     });
                   }
                 });
         
         
            // ###########################     ####      **..igst..** #########        #########
         
                 $("#igst"+y).change(function(){
                   //alert("igstcalculation");
                 var did = $(this).attr("data-id");
                 var igstprcent = $("#igst"+ did).val();
                 
                 var qty=$("#qty"+did).val();
                 var rate=$("#rate"+did).val();
                 //alert(qty+" "+rate);
                 if(igstprcent!='' && qty!='' && rate!='' ){
                 var ttlamnt=qty * rate;  /// $ttlamnt
                 //alert(ttlamnt);    
                 var igstamount=ttlamnt*(igstprcent/100);// igst percentage
                 var allfinalamnt=igstamount+ttlamnt;      // finalcalculatedamount
                 $("#amount"+did).val(allfinalamnt);
                 }      
                 amnt();
                 })
              // ##########            ##############      **..sgst..** #########################
         
                 $("#sgst"+y).change(function(){
                 var did = $(this).attr("data-id");
                 var sgstprcent = $("#sgst"+did).val();
                 var cgstprcent = $("#cgst"+did).val();
                 var qty=$("#qty"+did).val();
                 var rate=$("#rate"+did).val();
                 if(sgstprcent!=''){
                 var ttlamnt=qty * rate;  
                 var sgstamount=ttlamnt*(sgstprcent/100);
                 var cgstamount=ttlamnt*(cgstprcent/100);
                 var allfinalamnt=igstamount+ttlamnt+cgstamount;      
                 $("#amount"+did).val(allfinalamnt);
                 }      
                 amnt();
                 })
         
                   $("#entity"+y).selectize({
                   sortField: 'text'
                   });
         
                   $("#rate"+y).keyup(function(){
                     var did = $(this).attr("data-id");
                     var sgstprcent = $("#sgst"+did).val();
                     var cgstprcent = $("#cgst"+did).val();
                     var igstprcent = $("#igst"+did).val();
                     var gstin = $("#gstin").val();
                     //alert(igstprcent);
                     var suplrgstin = $("#suplrgstin").val();
                     var rate=$("#rate"+did).val();
                     var qty=$("#qty"+did).val();
                     var ttlamnt=qty * rate;
                     if(igstprcent!='' && qty!='' && rate!='' ){                 
                     var igstamount=ttlamnt*(igstprcent/100);
                     var allfinalamnt=igstamount+ttlamnt;
                     $("#amount"+did).val(allfinalamnt);
                     amnt();
                     }else if(cgstprcent!='' && sgstprcent!='' && qty!='' && rate!='' ){                 
                     var igstamount=ttlamnt*(igstprcent/100);
                     var allfinalamnt=igstamount+ttlamnt;
                     $("#amount"+did).val(allfinalamnt);
                     amnt();
                     }else{
                       $("#amount"+did).val(ttlamnt);
                       amnt();
                     } 
                   });
         
                   $("#qty"+y).keyup(function(){
                     var did = $(this).attr("data-id");
                     var sgstprcent = $("#sgst"+did).val();
                     var cgstprcent = $("#cgst"+did).val();
                     var igstprcent = $("#igst"+did).val();
                     var gstin = $("#gstin").val();
                     var suplrgstin = $("#suplrgstin").val();
                     var rate=$("#rate"+did).val();
                     var qty=$("#qty"+did).val();
                     var ttlamnt=qty * rate; 
                     if(igstprcent!='' && qty!='' && rate!='' ){                 
                     var igstamount=ttlamnt*(igstprcent/100);
                     var allfinalamnt=igstamount+ttlamnt;
                     $("#amount"+did).val(allfinalamnt);
                     amnt();
                     }else if(cgstprcent!='' && sgstprcent!='' && qty!='' && rate!='' ){                 
                     var igstamount=ttlamnt*(igstprcent/100);
                     var allfinalamnt=igstamount+ttlamnt;
                     $("#amount"+did).val(allfinalamnt);
                     amnt();
                     }else{
                       $("#amount"+did).val(ttlamnt);
                       amnt();
                     }
                   });
                 y++;
               });
         
               $(wrapper).on("click","#remove_field", function(e){ //user click on remove text
                  e.preventDefault();
                 $(this).closest('#append').remove();
                 amnt(); 
                 qnty();
                 x--;
               });
           
         });  
      </script>
<?php require_once '../../new_header.php' ?>

<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
            <h4 class="m-1"><?php if(isset($_GET['id'])) { echo "Update Expense Bill :"; } else { echo "Add Expense Bill" ;} ?></h4>
            
         </div>
         <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
            <div class="list_icon text-right mt-1">
               <a href="billlist.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
            </div>
         </div>
      </div>

      <div class="row">
      <div><?php echo $msg; ?></div>
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
               <div class="panel-body p-1">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div id="message">
                        <?php
                           if (!empty($msg)) {
                              echo "<p style='color: " . ($sql ? 'green' : 'red') . ";'><strong>$msg</strong></p>";
                           }
                           ?>
                     </div>
                     <form name="form" method="POST" class="forms-sample" enctype="multipart/form-data" autocomplete="off">
                        <fieldset style="margin-left: 10px;">
                           <legend>
                              <h5><b style="color: #752c2c;">&nbsp;</b></h5>
                           </legend>
                           <div class="col-lg-12">
                              <?php 
                                 if(isset($_GET['id'])){
                                 $id=$_GET['id'];
                                 $query = mysqli_query($con,"SELECT * FROM `exp_suplr_bill_entry` WHERE id='$id'");
                                 $fetch = mysqli_fetch_object($query); 
                                 }
                                 ?>
                              <div class="form-body">
                                 <div class="form-row">
                                    <?php
                                       $enteredid=$_SESSION['ERP_SESS_ID'];
                                       $enteredby=$_SESSION['ERP_SESS_FULLNAME'];///////
                                       $empunm=$_SESSION['ERP_SESS_USER'];
                                       $emputyp=$_SESSION['ERP_SESS_USERTYPE'];
                                       $dt = date('Y-m-d'); 
                                       ?>  
                                    <div class="col-xs-6 col-lg-3">
                                       <div class="form-group">
                                          <label for="ltr_ctg_nm">  Organisation :</label>
                                          <select name="org" id="org" class="form-control select2">
                                             <?php 
                                                if(isset($_GET['id'])) { 
                                                $sqlprojnm=mysqli_query($con,"SELECT organisation,id FROM `prj_organisation` WHERE id='$fetch->orgid' AND status='1'");
                                                $fetchprojnm=mysqli_fetch_object($sqlprojnm); 
                                                echo '<option value="'.$fetchprojnm->id.'">'.$fetchprojnm->organisation.'</option>';
                                                } ?>
                                             <option value="">--- SELECT ORGANISATION ---</option>
                                             <?php
                                                $sqll = mysqli_query($con,"SELECT * from `prj_organisation` WHERE status='1'") or die(mysqli_error($con));
                                                while($rr = mysqli_fetch_object($sqll))
                                                { 
                                                $ids = $rr->id;
                                                $organisation = $rr->organisation; ?>
                                             <option value="<?php echo $ids; ?>"><?php echo $organisation; ?></option>
                                             <?php 
                                                } 
                                                ?>
                                          </select>
                                             <div class="col-md-12" id="errororg_id" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="org_idmsg"></strong>
                                             </div>
                                       </div>
                                    </div>
                                    <div class="col-xs-6 col-lg-3">
                                       <div class="form-group">
                                          <label for="ltr_ctg_nm"> STATE : </label>
                                          <select class="form-control select2" name="state" id="state">
                                          <?php  
                                             if(isset($_GET['id'])) {  
                                             $sqlqwerty=mysqli_query($con,"SELECT sname,id FROM `prj_state` WHERE id='$fetch->stateid'");
                                             $fetchstate=mysqli_fetch_object($sqlqwerty);
                                             echo '<option value="'.$fetchstate->id.'">'.$fetchstate->sname.'</option>';
                                             }
                                             echo '<option value="">'."--SELECT STATE--".'</option>';
                                             ?>
                                          </select> 
                                          <div class="col-md-12" id="errororg_idd" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="org_idmsgd"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-xs-6 col-lg-3">
                                       <div class="form-group">
                                          <label for="ltr_ctg_nm"> GSTIN : </label>
                                          <input type="text" class="form-control" name="gstin" id="gstin" value="<?php if(isset($_GET['id'])) {  echo $fetch->gstin; } ?>" autocomplete="off" placeholder="GSTIN here" readonly>
                                       </div>
                                       
                                    </div>
                                    <div class="col-xs-6 col-lg-3">
                                       <div class="form-group">
                                          <label for="ltr_ctg_nm"> Current Date : </label>
                                          <input type="text" class="form-control" name="todaydt" id="todaydt" value=" <?php if(isset($_GET['id'])) {  echo $fetch->suplr_dt; }else{ echo  $dt; }  ?>"  readonly>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="form-row">
                                    <div class="col-xs-6 col-lg-3">
                                       <div class="form-group">
                                          <label for="ltr_ctg_nm"> Invoice Number : </label>
                                          <input type="text" class="form-control" name="invcnmr" id="invcnmr" value="<?php if(isset($_GET['id'])) {  echo $fetch->invc_no; } ?>" autocomplete="off" placeholder="Invoice Number Entry">
                                       </div>
                                       <div class="col-md-12" id="erroinvcnmr_id" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="invcnmr_idmsg"></strong>
                                          </div>
                                    </div>
                                    <div class="col-xs-6 col-lg-3">
                                       <div class="form-group">
                                          <label for="pydt"> Invoice Date :</label>
                                          <div class="input-group"  id='datepicker1'>
                                             <input type="text" class="form-control" name="suplrentdt" placeholder="Invoice Date Here" id="suplrentdt" value="<?php if(isset($_GET['id'])) {  echo $fetch->suplr_dt; }?>" autocomplete="off">
                                             <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                          </div>
                                          <div class="col-md-12" id="errosuplrentdt_id" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="suplrentdt_idmsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-xs-6 col-lg-3">
                                       <div class="form-group">
                                          <label for="ltr_ctg_nm"> Name of the Supplier : </label>
                                          <select class="form-control select2" name="splrnm" id="splrnm">
                                             <?php 
                                                if(isset($_GET['id'])) { 
                                                $sqlprojnm=mysqli_query($con,"select companynm,id from `fin_local_supplier` where id='$fetch->suplr_comp_nm' and status='1'");
                                                $fetchprojnm=mysqli_fetch_object($sqlprojnm); 
                                                echo '<option value="'.$fetchprojnm->id.'">'.$fetchprojnm->companynm.'</option>';
                                                } ?>
                                             <option value="">--- Select ---</option>
                                             <?php
                                                $plcqr = mysqli_query($con, "SELECT * FROM `fin_local_supplier` WHERE `status`='1'");
                                                while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                echo "<option value='".$fthplc->id."'>".$fthplc->companynm."</option>";
                                                }
                                                ?>
                                          </select>
                                          <div class="col-md-12" id="errosplrnm_id" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="splrnm_idmsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-xs-6 col-lg-3">
                                       <div class="form-group">
                                          <label for="ltr_ctg_nm">Mail : </label>
                                          <input type="email" class="form-control" name="mail" id="mail" value="<?php if(isset($_GET['id'])) { if($fetch->sulpr_mail!='') {  echo $fetch->sulpr_mail; }else{ echo "NA"; }  } ?>" placeholder="Enter Mail" autocomplete="off" readonly>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="form-row">
                                    <div class="col-xs-6 col-lg-3">
                                       <div class="form-group">
                                          <label for="ltr_ctg_nm"> INVOICE TYPE : </label>
                                          <select class="form-control select2" name="invctyp" id="invctyp">
                                             <?php   
                                                if(isset($_GET['id'])) {
                                                echo '<option value="'.$fetch->invc_typ.'">'.$fetch->invc_typ.'</option>';
                                                } ?>
                                             <option value=""> --Select Invoice Type--</option>
                                             <option value="taxinvoice"> Tax Invoice</option>
                                             <option value="debitnote"> Debit Note</option>
                                             <option value="creditnote"> Credit Note</option>
                                             <option value="challan"> Challan</option>
                                             <option value="retailinvoices"> Retail Invoice</option>
                                          </select>
                                          <div class="col-md-12" id="erroinvctyp_id" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="invctyp_idmsg"></strong>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-xs-6 col-lg-3">
                                       <div class="form-group">
                                          <label for="ltr_ctg_nm"> Contact Name : </label>
                                          <input type="text" class="form-control" name="cntnm" id="cntnm" value="<?php if(isset($_GET['id'])) {  echo $fetch->suplr_cnct_nm; }?>" autocomplete="off"  readonly placeholder="Enter Contact Number">
                                       </div>
                                    </div>
                                    <div class="col-xs-6 col-lg-3">
                                       <div class="form-group">
                                          <label for="ltr_ctg_nm"> Contact Number : </label>
                                          <input type="text" class="form-control" name="cntnbr" id="cntnbr" value="<?php if(isset($_GET['id'])) { if($fetch->suplr_cnct_no!=0) { echo $fetch->suplr_cnct_no; }else{ echo "NA"; }   }?>" autocomplete="off"  readonly placeholder="Enter Contact Number">
                                       </div>
                                    </div>
                                    <div class="col-xs-6 col-lg-3">
                                       <div class="form-group">
                                          <label for="ltr_ctg_nm"> GST NO. : </label>
                                          <input type="text" class="form-control" name="suplrgstin" id="suplrgstin" value="<?php if(isset($_GET['id'])) {  echo $fetch->sulpr_gstno; }?>" autocomplete="off"  readonly placeholder="Enter GSt amount">
                                       </div>
                                    </div>
                                    <div class="col-xs-12 col-lg-3">
                                       <div class="form-group">
                                          <label for="attchfile">Upload Doc</label>
                                          <input type="file" name="attchfile" id="attchfile" class="btn btn-warning" style="width:100%">
                                       </div>
                                    </div>
                                 </div>
                                 <div class="form-row">
                                    <div class="col-xs-12 col-lg-9">
                                       <div class="form-group">
                                          <label for="ltr_ctg_nm"> ADDRESS : </label>
                                          <textarea name="adres" id="adres" class="form-control" id="des" rows="3"  placeholder="Enter Address Here" value="" style="resize:none"  readonly><?php if(isset($_GET['id'])) {  echo $fetch->suplr_add; }  ?></textarea>
                                       </div>
                                    </div>
                                    <div class="col-lg-6 col-xs-12">
                                       <div style="padding-top: 35px;">              
                                          <strong style="color:red;display:none;font-size: 13px;" id="errormsg"></strong>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <!--end form-body -->
                              <?php if(isset($_GET['id'])){ ?>
                              <div class="col-lg-12" id="matdiv">
                                 <?php }else{ ?>
                                 <div class="col-lg-12 col-md-12" id="matdiv" style="display:none;">
                                    <?php } ?>
                                    <legend>
                                       <h5><b>Calculate  Info:</b></h5>
                                    </legend>
                                    <div class="table-responsive">
                                       <div style="width:130%;">
                                          <table class="table table-bordered">
                                             <thead class="thead-dark">
                                                <tr>
                                                   <th style="width:17%;background-color: #85929E;color: white;">Entity</th>
                                                   <th style="width:6%;background-color: #85929E;color: white;">HSN/SAC</th>
                                                   <th style="width:4%;background-color: #85929E;color: white;">QTY</th>
                                                   <th style="width:6%;background-color: #85929E;color: white;">Rate</th>
                                                   <th style="width:6%;background-color: #85929E;color: white;">UOM</th>
                                                   <th style="width:7%;background-color: #85929E;color: white;">IGST</th>
                                                   <th style="width:6%;background-color: #85929E;color: white;">CGST</th>
                                                   <th style="width:6%;background-color: #85929E;color: white;">SGST</th>
                                                   <th style="width:7%;background-color: #85929E;color: white;">Amount</th>
                                                   <th style="width:10%;background-color: #85929E;color: white;">Project</th>
                                                   <th style="width:10%;background-color: #85929E;color: white;">Sub Prj</th>
                                                   <th style="width:5%;background-color: #85929E;color: white;">BMS</th>
                                                   <th style="width:3%;background-color: #85929E;color: white;"></th>
                                                </tr>
                                             </thead>
                                             <tbody class="input_fields_wrap">
                                                <!-- ////////////////////////////////////////////////////          When ID  **..AVAILABLE..**  -->
                                                <?php
                                                   if(isset($_GET['id'])){
                                                   $y=1;
                                                   $t=200;
                                                   $z=1; 
                                                   $id=$_GET['id'];
                                                   $sqlquery=mysqli_query($con,"SELECT * from exp_splrbill_amount_dtl WHERE splrbllentryid='$id'");
                                                   while($data=mysqli_fetch_object($sqlquery)){ ?>
                                                <tr id="append">
                                                   <td>
                                                      <select name="entity[]"  id='<?php echo "entity$t"; ?>'   data-id='<?php echo $t; ?>'   class="form-control entity">
                                                      <?php
                                                         $entityqry=mysqli_query($con,"select * from prj_material where id='$data->entity'");
                                                         $entitydt=mysqli_fetch_object($entityqry);
                                                         echo '<option value="'.$entitydt->id.'">'.$entitydt->material_name.'</option>';                           
                                                         echo '<option value="">Choose Material</option>';
                                                         $pq = "SELECT material_name,id FROM `prj_material` WHERE status='1'";
                                                         $pfq=mysqli_query($con,$pq);
                                                         while ($pgq = mysqli_fetch_object($pfq)) {
                                                         echo '<option value="'.$pgq->id.'">'.ucwords(strtolower($pgq->material_name)).'</option>';
                                                         } ?>
                                                      </select>
                                                         <div class="col-md-12" id="errentity_id" style="display:none;" align="center">
                                                            <strong style="color:red;font-size: 12px;" id="entity_idmsg"></strong>
                                                      </div>
                                                   </td>
                                                   <script type="text/javascript">
                                                      $(document).ready(function(){
                                                      
                                                         $("#entity<?php echo $t; ?>").change(function(){  
                                                         var entity = $("#entity<?php  echo $t; ?>").val();
                                                         if( entity != ''){
                                                            $.ajax({
                                                            url:"expbillentryajax.php",
                                                            data:{entity:entity},
                                                            type:'POST',
                                                         success:function(hulk){
                                                            var pd = $.trim(hulk);
                                                            $("#hsn<?php echo $t; ?>").val(pd);
                                                            }
                                                            });
                                                         }
                                                         });
                                                      
                                                         $("#entity<?php echo $t; ?>").change(function(){  
                                                      var entity = $("#entity<?php  echo $t; ?>").val();
                                                         if( entity != ''){
                                                            $.ajax({
                                                            url:"expbillentryajax.php",
                                                            data:{uom:entity},
                                                            type:'POST',
                                                         success:function(hulk){
                                                            var pd = $.trim(hulk);
                                                            $("#uom<?php echo $t; ?>").html(pd);
                                                            }
                                                            });
                                                         }
                                                         });
                                                      
                                                      });
                                                   </script>
                                                   <td>
                                                      <input type="text" class="form-control hsn" readonly name="hsn[]" id='<?php echo "hsn$t"; ?>' value="<?php if(isset($_GET['id'])) {  echo $data->hsn; }  ?>" autocomplete="off">
                                                   </td>
                                                   <td>
                                                      <input type="text" class="form-control qtysum" name="qty[]"  id='qty<?php echo $t; ?>'  value="<?php if(isset($_GET['id'])) {  echo $data->qty; }  ?>" autocomplete="off" onkeyup="qnty();">
                                                      <div class="col-md-12" id="errqty_id" style="display:none;" align="center">
                                                            <strong style="color:red;font-size: 12px;" id="qty_idmsg"></strong>
                                                      </div>
                                                   </td>
                                                   <td>
                                                      <input type="text" class="form-control rate" name="rate[]" id='rate<?php echo $t; ?>' value="<?php if(isset($_GET['id'])) {  echo $data->rate; }  ?>"    autocomplete="off" >
                                                      <div class="col-md-12" id="errrate_id" style="display:none;" align="center">
                                                            <strong style="color:red;font-size: 12px;" id="rate_idmsg"></strong>
                                                      </div>
                                                   </td>
                                                   <td>
                                                      <select id='<?php echo "uom$t"; ?>' name="uom[]" class="form-control uom">
                                                      <?php 
                                                         if($data->uom!=0){
                                                         $sqlprojnm=mysqli_query($con,"select id,uom from prj_material where id='$data->uom'");
                                                         $fetchprojnm=mysqli_fetch_object($sqlprojnm);
                                                         echo '<option value="'.$fetchprojnm->id.'">'.$fetchprojnm->uom.'</option>';
                                                         }                   
                                                         ?>
                                                      </select>
                                                   </td>
                                                   <td>
                                                      <select class="form-control igst" id='igst<?php echo $t; ?>' name="igst[]" <?php if($data->igstprcnt==0){ echo "disabled"; } ?> required onchange="calctn()">
                                                         <!-- #########     ^^^^^^^^^       ************ $$$$$$ -->
                                                         <?php 
                                                            if($data->igstprcnt!=0){
                                                            $sqlprojnm=mysqli_query($con,"select gstslab,intstrate from `fin_gst_slab` where intstrate='$data->igstprcnt'");
                                                            $fetchprojnm=mysqli_fetch_object($sqlprojnm);
                                                            echo '<option value="'.$fetchprojnm->intstrate.'">'.strtolower($fetchprojnm->gstslab).'</option>';
                                                            }else{
                                                            echo '<option value="">NA<option>';
                                                            }
                                                            
                                                            $pq = mysqli_query($con,"SELECT * FROM `fin_gst_slab` where taxtyp='Integrated' and iotyp='Input'  and status='1' ");
                                                            
                                                                  $cntgst=mysqli_num_rows($pq);
                                                                  if($cntgst>0){
                                                                     echo '<option value="">'."select".'</option>';
                                                                  while ($pgq = mysqli_fetch_object($pq)) {
                                                                  
                                                                  echo '<option value="'.$pgq->intstrate.'">'.strtolower($pgq->gstslab).'</option>';
                                                                  }
                                                                  }else{
                                                                  
                                                                  echo '<option value="">'."$cntgst NA".'</option>';
                                                                  }
                                                            ?>
                                                      </select>
                                                   </td>
                                                   <td>
                                                      <select class="form-control gst cgst" name="cgst[]"    id='<?php echo "cgst$t"; ?>' autocomplete="off"  <?php if($data->cgstprcnt==0){ echo "disabled"; } ?> required onchange="calctn()">
                                                         <!-- #########     ^^^^^^^^^       ************ $$$$$$$$$$ -->
                                                         <!-- #########     ^^^^^^^^^       ************ $$$$$$$$$$ -->
                                                         <?php 
                                                            if($data->cgstprcnt!=0){
                                                            $sqlprojnm=mysqli_query($con,"select gstslab,intstrate from `fin_gst_slab` where intstrate='$data->cgstprcnt'");
                                                            $fetchprojnm=mysqli_fetch_object($sqlprojnm);
                                                            echo '<option value="'.$fetchprojnm->intstrate.'">'.strtolower($fetchprojnm->gstslab).'</option>';
                                                            }else{
                                                            echo '<option value="">NA<option>';
                                                            }
                                                            
                                                            $pq = mysqli_query($con,"SELECT * FROM `fin_gst_slab` where taxtyp='Central' and iotyp='Input'  and status='1' ");
                                                                  $cntgst=mysqli_num_rows($pq);
                                                                  if($cntgst>0){
                                                                        echo '<option value="">'."select".'</option>'; 
                                                                        while ($pgq = mysqli_fetch_object($pq)) {
                                                                           echo '<option value="'.$pgq->intstrate.'">'.strtolower($pgq->gstslab).'</option>';
                                                                        }
                                                                  }else{                               
                                                                        echo '<option value="">'."$cntgst NA".'</option>';
                                                                  }
                                                            ?>
                                                      </select>
                                                   </td>
                                                   <td>
                                                      <select class="form-control gst sgst" name="sgst[]"    id='<?php echo "sgst$t"; ?>' autocomplete="off"   <?php if($data->sgstprcnt==0){ echo "disabled"; } ?> required onchange="calctn()">
                                                         <!-- #########     ^^^^^^^^^       ************ $$$$$$$$$$ -->
                                                         <!-- #########     ^^^^^^^^^       ************ $$$    $$ -->
                                                         <?php 
                                                            if($data->sgstprcnt!=0){
                                                            $sqlprojnm=mysqli_query($con,"select gstslab,intstrate from `fin_gst_slab` where intstrate='$data->sgstprcnt'");
                                                            $fetchprojnm=mysqli_fetch_object($sqlprojnm);
                                                            echo '<option value="'.$fetchprojnm->intstrate.'">'.strtolower($fetchprojnm->gstslab).'</option>';
                                                            }else{
                                                            echo '<option value="">NA<option>';
                                                            }
                                                            
                                                            $pq = mysqli_query($con,"SELECT * FROM `fin_gst_slab` where taxtyp='State' and iotyp='Input'  and status='1' ");
                                                            $cntgst=mysqli_num_rows($pq);
                                                            
                                                            if($cntgst>0){
                                                               echo '<option value="">'."select".'</option>';
                                                            while ($pgq = mysqli_fetch_object($pq)) {                          
                                                            echo '<option value="'.$pgq->intstrate.'">'.strtolower($pgq->gstslab).'</option>';
                                                            }
                                                            }else{
                                                            echo '<option value="">'."$cntgst NA".'</option>';
                                                            }
                                                            ?>
                                                      </select>
                                                   </td>
                                                   <!-- script here ############################################ -->
                                                   <script type="text/javascript">
                                                      function amnt(){
                                                         var totalsum= 0;
                                                         $(".amountsum").each(function() 
                                                         {
                                                            totalsum += +$(this).val();
                                                         });
                                                         $("#ttlamount").val(totalsum);
                                                      }
                                                      
                                                      $(document).ready(function(){
                                                      // ###########################     ####      **..igst..** #########        #########
                                                            $("#igst<?php  echo $t; ?>").change(function(){
                                                            //alert("under igst");
                                                            var igstprcent = $("#igst<?php  echo $t; ?>").val();
                                                            var qty=$("#qty<?php  echo $t; ?>").val();
                                                            var rate=$("#rate<?php  echo $t; ?>").val();
                                                            //alert(qty+" "+rate);
                                                            if(igstprcent!='' && qty!='' && rate!='' ){
                                                            var ttlamnt=qty * rate;  /// $ttlamnt
                                                            //alert(ttlamnt);    
                                                            var igstamount=ttlamnt*(igstprcent/100);// igst percentage
                                                            var allfinalamnt=igstamount+ttlamnt;      // finalcalculatedamount
                                                            $("#amount<?php  echo $t; ?>").val(allfinalamnt);
                                                            amnt();
                                                            }
                                                            })
                                                         // ##########            ##############      **..sgst..** #########################
                                                            $("#sgst<?php  echo $t; ?>").change(function(){
                                                            var sgstprcent = $("#sgst<?php  echo $t; ?>").val();
                                                            var cgstprcent = $("#cgst<?php  echo $t; ?>").val();
                                                            var qty=$("#qty<?php  echo $t; ?>").val();
                                                            var rate=$("#rate<?php  echo $t; ?>").val();
                                                            if(sgstprcent!=''){
                                                            var ttlamnt=qty * rate;
                                                            var sgstamount=ttlamnt*(sgstprcent/100);
                                                            var cgstamount=ttlamnt*(cgstprcent/100);
                                                            var allfinalamnt=igstamount+ttlamnt+cgstamount;      
                                                            $("#amount<?php  echo $t; ?>").val(allfinalamnt);
                                                            amnt();
                                                            }
                                                            });
                                                            
                                                      });
                                                   </script>
                                                   <td>
                                                      <input type="text" class="form-control amountsum" name="amount[]" readonly    id='<?php echo "amount$t"; ?>' value="<?php if(isset($_GET['id'])) {  echo $data->finalamnt; }  ?>" autocomplete="off" onkeyup="amnt();">
                                                   </td>
                                                   <td>
                                                      <select name="prj_nm[]"  id='prj_nm<?php echo $t; ?>' class="form-control prj" required>
                                                      <?php
                                                         if($data->prj!=0){
                                                         $sqlprojnm=mysqli_query($con,"SELECT pname,id FROM `prj_project` WHERE id='$data->prj' AND status='1'");
                                                         $fetchprojnm=mysqli_fetch_object($sqlprojnm);
                                                         echo '<option value="'.$fetchprojnm->id.'">'.$fetchprojnm->pname.'</option>'; 
                                                         }else{
                                                         echo '<option value="">'."NA".'</option>';
                                                         }
                                                         echo '<option value="">Choose Project</option>';
                                                         $pfq=mysqli_query($con,"SELECT * FROM `prj_project` where status='1'");
                                                         while ($pgq = mysqli_fetch_object($pfq)) { 
                                                         echo '<option value="'.$pgq->id.'">'.$pgq->pname.'</option>';
                                                         } ?>
                                                      </select>
                                                   </td>
                                                   <script type="text/javascript">
                                                      $(document).ready(function(){
                                                      
                                                         $("#rate<?php echo $t; ?>").keyup(function(){
                                                            var sgstprcent = $("#sgst<?php echo $t; ?>").val();
                                                            var cgstprcent = $("#cgst<?php echo $t; ?>").val();
                                                            var igstprcent = $("#igst<?php echo $t; ?>").val();
                                                            var gstin = $("#gstin").val();
                                                            //alert(igstprcent);
                                                            var suplrgstin = $("#suplrgstin").val();
                                                            var rate=$("#rate<?php echo $t; ?>").val();
                                                            var qty=$("#qty<?php echo $t; ?>").val();
                                                            var ttlamnt=qty * rate;
                                                            if(igstprcent!='' && qty!='' && rate!='' ){
                                                            var igstamount=ttlamnt*(igstprcent/100);
                                                            var allfinalamnt=igstamount+ttlamnt;
                                                            $("#amount<?php echo $t; ?>").val(allfinalamnt);
                                                            amnt();
                                                            }else if(cgstprcent!='' && sgstprcent!='' && qty!='' && rate!='' ){ 
                                                            var igstamount=ttlamnt*(igstprcent/100);
                                                            var allfinalamnt=igstamount+ttlamnt;
                                                            $("#amount<?php echo $t; ?>").val(allfinalamnt);
                                                            amnt();
                                                         }else{
                                                            $("#amount<?php echo $t; ?>").val(ttlamnt);
                                                            amnt();
                                                            }
                                                         });
                                                      
                                                            $("#entity<?php echo $t; ?>").selectize({
                                                            sortField: 'text'
                                                            });
                                                      
                                                            $("#qty<?php echo $t; ?>").keyup(function(){
                                                            var sgstprcent = $("#sgst<?php echo $t; ?>").val();
                                                            var cgstprcent = $("#cgst<?php echo $t; ?>").val();
                                                            var igstprcent = $("#igst<?php echo $t; ?>").val();
                                                            var gstin = $("#gstin").val();
                                                            var suplrgstin = $("#suplrgstin").val();
                                                            var rate=$("#rate<?php echo $t; ?>").val();
                                                            var qty=$("#qty<?php echo $t; ?>").val();
                                                            var ttlamnt=qty * rate;
                                                            if(igstprcent!='' && qty!='' && rate!='' ){ 
                                                            var igstamount=ttlamnt*(igstprcent/100);
                                                            var allfinalamnt=igstamount+ttlamnt;
                                                            $("#amount<?php echo $t; ?>").val(allfinalamnt);
                                                            amnt();
                                                            }else if(cgstprcent!='' && sgstprcent!='' && qty!='' && rate!='' ){ 
                                                            var igstamount=ttlamnt*(igstprcent/100);
                                                            var allfinalamnt=igstamount+ttlamnt;
                                                            $("#amount<?php echo $t; ?>").val(allfinalamnt);
                                                            amnt();
                                                            }else{
                                                               $("#amount<?php echo $t; ?>").val(ttlamnt);
                                                               amnt();
                                                            }
                                                            });
                                                      
                                                      
                                                         $("#prj_nm<?php echo $t; ?>").change(function(){  
                                                      var prj_nm = $("#prj_nm<?php  echo $t; ?>").val();
                                                         if( prj_nm != ''){
                                                            $.ajax({
                                                            url:"expbillentryajax.php",
                                                            data:{prj_sub:prj_nm},
                                                            type:'POST',
                                                         success:function(hulk){
                                                            var pd = $.trim(hulk);
                                                            $("#subprojectid<?php  echo $t; ?>").html(pd);
                                                            }
                                                            });
                                                         }
                                                         else {
                                                            $("#subprojectid<?php echo $t; ?>").html('<option value="">Select Sub Project</option>');
                                                         }
                                                      
                                                      
                                                         if( prj_nm != ''){
                                                            $.ajax({
                                                            url:"expbillentryajax.php",
                                                            data:{bms:prj_nm},
                                                            type:'POST',
                                                         success:function(hulk){
                                                            var pd = $.trim(hulk);
                                                            $("#bmsid<?php  echo $t; ?>").html(pd);
                                                            }
                                                            });
                                                         }
                                                         else {
                                                            $("#bmsid<?php echo $t; ?>").html('<option value="">Select BMS</option>');
                                                         }
                                                      
                                                         });
                                                      });
                                                   </script>          
                                                   <td>
                                                      <select id='<?php echo "subprojectid$t"; ?>' name="subprojectid[]" class="form-control subprj" required>
                                                         <?php 
                                                            if($data->prj_sub!=0){
                                                            $sqlprojnm=mysqli_query($con,"select spname,id from `prj_subproject` where id='$data->prj_sub'");
                                                            $fetchprojnm=mysqli_fetch_object($sqlprojnm);
                                                            echo '<option value="'.$fetchprojnm->id.'">'.$fetchprojnm->spname.'</option>';
                                                            }else{
                                                            echo '<option value="">'."NA".'</option>';
                                                            }
                                                            ?>
                                                         <option value="">--Choose Sub Project--</option>
                                                      </select>
                                                   </td>
                                                   <td>
                                                      <select id='<?php echo "bmsid$t"; ?>' name="bmsid[]" class="form-control bmsid">
                                                         <?php 
                                                            if($data->bms!=0){
                                                            $sqlprojnm=mysqli_query($con,"select sub_bms,id from `prj_sub_bms` where id='$data->bms'");
                                                            $fetchprojnm=mysqli_fetch_object($sqlprojnm);
                                                            echo '<option value="'.$fetchprojnm->id.'">'.$fetchprojnm->sub_bms.'</option>';
                                                            }else{
                                                            echo '<option value="">NA<option>';
                                                            }?>
                                                         <option value="">--Choose bms Project--</option>
                                                      </select>
                                                   </td>
                                                   <td>
                                                      <?php if($z==1){  ?>
                                                      <button class="btn btn-primary btn-xs add_field_button">+</button>
                                                      <?php     }else{?>
                                                      <button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;">X</button>
                                                      <?php } ?>
                                                   </td>
                                                </tr>
                                                <?php    
                                                   $y++;
                                                   $t++;
                                                   $z++;
                                                   }  }  ?>
                                                <!-----#####################################//////////  ID  data ends here ///////#####  WHEN iD UNAVAILABLE ############################----->
                                                <?php if(!isset($_GET['id'])){ ?>
                                                <tr>
                                                   <td>
                                                      <select name="entity[]" id="entity" class="form-control entity">
                                                      <?php
                                                         echo '<option value="">Choose Material</option>';
                                                         $pq = "SELECT material_name,id FROM `prj_material` WHERE status='1'";
                                                         $pfq=mysqli_query($con,$pq);
                                                         while ($pgq = mysqli_fetch_object($pfq)) {
                                                         echo '<option value="'.$pgq->id.'">'.$pgq->material_name.'</option>';
                                                         } ?>                            
                                                      </select>
                                                   </td>
                                                   <td>
                                                      <input type="text" class="form-control hsn" readonly name="hsn[]" id="hsn" value="" autocomplete="off" readonly>
                                                   </td>
                                                   <td>
                                                      <input type="text" class="form-control qtysum" name="qty[]" id="qty" value="" autocomplete="off" onkeyup="qnty();" >
                                                   </td>
                                                   <td>
                                                      <input type="text" class="form-control rate" name="rate[]" id="rate" value="" autocomplete="off">
                                                   </td>
                                                   <td>
                                                      <select id="uom" name="uom[]" class="form-control uom">
                                                         <option value="">--Unit of Measurement--</option>
                                                      </select>
                                                   </td>
                                                   <td>
                                                      <select class="form-control igst" name="igst[]" id="igst" autocomplete="off"  disabled required onchange="calctn()">
                                                      <?php 
                                                         $pq = mysqli_query($con,"SELECT * FROM `fin_gst_slab` where taxtyp='Integrated' and iotyp='Input'  and status='1' ");
                                                         $cntgst=mysqli_num_rows($pq);
                                                         echo '<option value="">'."select igst %".'</option>';
                                                         if($cntgst>0){
                                                         while ($pgq = mysqli_fetch_object($pq)) { 
                                                         echo '<option value="'.$pgq->intstrate.'">'.strtolower($pgq->gstslab).'</option>';
                                                         }
                                                         }else{
                                                         echo '<option value="">'."$cntgst".'</option>';
                                                         } ?>
                                                      </select>
                                                   </td>
                                                   <td>
                                                      <select class="form-control gst cgst" name="cgst[]" id="cgst" autocomplete="off"  disabled required onchange="calctn()">
                                                      <?php 
                                                         $pq = mysqli_query($con,"SELECT * FROM `fin_gst_slab` where taxtyp='Central' and iotyp='Input'  and status='1' ");
                                                         $cntgst=mysqli_num_rows($pq);
                                                         if($cntgst>0){
                                                         echo '<option value="">'."select cgst %".'</option>';
                                                         while ($pgq = mysqli_fetch_object($pq)) {
                                                         echo '<option value="'.$pgq->intstrate.'">'.strtolower($pgq->gstslab).'</option>';
                                                         }
                                                         }else{
                                                         echo '<option value="">'."NA".'</option>';
                                                         } ?>
                                                      </select>
                                                   <td>
                                                      <select class="form-control gst sgst" name="sgst[]" id="sgst" autocomplete="off"  disabled required onchange="calctn()">
                                                      <?php 
                                                         $pq = mysqli_query($con,"SELECT * FROM `fin_gst_slab` where taxtyp='State' and iotyp='Input'  and status='1' ");
                                                         $cntgst=mysqli_num_rows($pq);
                                                         if($cntgst>0){
                                                         echo '<option value="">'."select sgst %".'</option>';
                                                         while ($pgq = mysqli_fetch_object($pq)) {                                     
                                                         echo '<option value="'.$pgq->intstrate.'">'.strtolower($pgq->gstslab).'</option>';
                                                         }
                                                         }else{
                                                         echo '<option value="">'."NA".'</option>';
                                                         } ?>
                                                      </select>
                                                   <td>
                                                      <input type="text" class="form-control amountsum" name="amount[]" readonly  onkeyup="amnt();" id="amount" value="" autocomplete="off" readonly>
                                                   </td>
                                                   <td>
                                                      <select id="prj_nm" name="prj_nm[]" class="form-control prj" required>
                                                         <option value="">Choose Project</option>
                                                         <?php
                                                            $pq = "SELECT * FROM `prj_project` where status='1'";
                                                            $pfq=mysqli_query($con,$pq);
                                                            while ($pgq = mysqli_fetch_object($pfq)) { 
                                                            echo '<option value="'.$pgq->id.'">'.$pgq->pname.'</option>';
                                                            } ?>
                                                      </select>
                                                   </td>
                                                   <td>
                                                      <select id="subprojectid" name="subprojectid[]" class="form-control subprj" required>
                                                         <?php 
                                                            if(isset($_GET['id'])) { 
                                                            $sqlprojnm=mysqli_query($con,"select spname,id from `prj_subproject` where id='$fetch->prj_sub'");
                                                            $fetchprojnm=mysqli_fetch_object($sqlprojnm);
                                                            echo '<option value="'.$fetchprojnm->id.'">'.$fetchprojnm->spname.'</option>';
                                                            }
                                                            ?>
                                                         <option value="">--Choose Sub Project--</option>
                                                      </select>
                                                   </td>
                                                   <td>
                                                      <select id="bmsid" name="bmsid[]" class="form-control bmsid">
                                                         <?php 
                                                            if(isset($_GET['id'])){
                                                            $sqlprojnm=mysqli_query($con,"select sub_bms,id from `prj_sub_bms` where id='$fetch->bms'");
                                                            $fetchprojnm=mysqli_fetch_object($sqlprojnm);
                                                            echo '<option value="'.$fetchprojnm->id.'">'.$fetchprojnm->sub_bms.'</option>';
                                                            } ?>
                                                         <option value="">--Choose bms Project--</option>
                                                      </select>
                                                   </td>
                                                   <td><button class="btn btn-primary btn-xs add_field_button">+</button></td>
                                                </tr>
                                                <?php } ?>
                                             </tbody>
                                             <tfoot>
                                                <tr>
                                                   <td colspan="2" align="center"><b> Total </b></td>
                                                   <td><input type="text" class="form-control" name="ttlqty" id="ttlqty" value="<?php if(isset($_GET['id'])) {  echo $fetch->ttl_qty; }  ?>" autocomplete="off" readonly></td>
                                                   <td colspan="5">&nbsp;</td>
                                                   <td><input type="text" class="form-control" name="ttlamount" id="ttlamount" value="<?php if(isset($_GET['id'])) {  echo $fetch->total_amount; }  ?>" autocomplete="off" readonly></td>
                                                   <td colspan="4">&nbsp;</td>
                                                </tr>
                                             </tfoot>
                                          </table>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="col-lg-12">
                                    <input type="submit" name="<?php if(isset($_GET['id'])) { echo "updatesbmt"; } else { echo "rqstsbmt" ;} ?>" id="rqstsbmt" value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "INSERT"; } ?>" class="btn btn-success float-right mb-2">
                                 </div>
                              </div>
                        </fieldset>
                     </form>
                     </div>                  
                  </div>
               </div>
         </div>
      </div>
   </section>
</div>

   <?php
   require_once('../../new_footer.php');
   ?> 
   <script>
         $(function(){
           $('#datepicker1').datetimepicker({
             format:'YYYY-MM-DD',
           });
         });
      </script>
      <script>
         $(document).ready(function () { 
             $('#entity').selectize({
                 sortField: 'text'
             });
         });
      </script>
      <script type="text/javascript">  
         $(document).ready(function(){
         
             var max_fields      = 100; //Maximum input boxes allowed
             var wrapper         = $(".input_fields_wrap"); //Fields wrapper
             var add_button      = $(".add_field_button"); //Add button ID
               var x = 1; //initlal text box count
               var y =100;         
               $(add_button).click(function(e){ //on add input button click
                 //alert("boom");
                 //var suplrgstin = $("#suplrgstin").val(); 
                 //alert("under append suplrgstin = "+suplrgstin);
                 e.preventDefault(); //max input box allowed
                 if(x < max_fields){ //max input box allowed
                   x++;
                     // y++;
                     $(wrapper).append('<tr id="append" class="odtls"><td><select name="entity[]" id="entity'+y+'" data-id="'+y+'"  class="form-control" required><?php echo '<option value="">Choose Material</option>'; $pq = "SELECT material_name,id FROM `prj_material` where status='1'"; $pfq=mysqli_query($con,$pq); while($pgq = mysqli_fetch_object($pfq)) {echo '<option value="'.$pgq->id.'">'.$pgq->material_name.'</option>'; } ?></select></td><td><input type="text" class="form-control" readonly name="hsn[]" id="hsn'+y+'" value="" autocomplete="off" required></td><td><input type="text" class="form-control qtysum" name="qty[]" id="qty'+y+'" data-id="'+y+'"   value="" autocomplete="off" onkeyup="qnty();" required></td><td><input type="text" class="form-control" name="rate[]" id="rate'+y+'" data-id="'+y+'" value="" autocomplete="off" required></td><td><select id="uom'+y+'" name="uom[]" class="form-control" required><option value="">--Unit of Measurement--</option></select></td><td><select class="form-control igst" name="igst[]" id="igst'+y+'" data-id="'+y+'" autocomplete="off" disabled required onchange="calctn()"><?php $pq = mysqli_query($con,"SELECT * FROM `fin_gst_slab` where taxtyp='Integrated' and iotyp='Input'  and status='1' "); $cntgst=mysqli_num_rows($pq); if($cntgst>0){ echo '<option value="">'."select igst %".'</option>'; while ($pgq = mysqli_fetch_object($pq)) {  echo '<option value="'.$pgq->intstrate.'">'.strtolower($pgq->gstslab).'</option>';  } }else{ echo '<option value="">'."$cntgst NA".'</option>'; } ?> </select></td><td><select class="form-control gst cgst" name="cgst[]"  id="cgst'+y+'" data-id="'+y+'"  autocomplete="off"  disabled required onchange="calctn()"><?php $pq = mysqli_query($con,"SELECT * FROM `fin_gst_slab` where taxtyp='Central' and iotyp='Input'  and status='1' "); $cntgst=mysqli_num_rows($pq); if($cntgst>0){ echo '<option value="">'."select cgst %".'</option>';  while ($pgq = mysqli_fetch_object($pq)) {  echo '<option value="'.$pgq->intstrate.'">'.strtolower($pgq->gstslab).'</option>';  } }else{ echo '<option value="">'."NA".'</option>'; } ?> </select></td><td><select class="form-control gst sgst" name="sgst[]" autocomplete="off"   id="sgst'+y+'" data-id="'+y+'"  disabled required onchange="calctn()"><?php $pq = mysqli_query($con,"SELECT * FROM `fin_gst_slab` where taxtyp='State' and iotyp='Input'  and status='1' "); $cntgst=mysqli_num_rows($pq); if($cntgst>0){ echo '<option value="">'."select sgst %".'</option>';  while ($pgq = mysqli_fetch_object($pq)) {  echo '<option value="'.$pgq->intstrate.'">'.strtolower($pgq->gstslab).'</option>';  } }else{ echo '<option value="">'." NA".'</option>'; } ?> </select></td><td><input type="text" class="form-control amountsum" name="amount[]" readonly  onkeyup="amnt();"  id="amount'+y+'" value="" autocomplete="off" required></td><td><select  name="prj_nm[]" id="prj_nm'+y+'" data-id="'+y+'" class="form-control" required><?php echo '<option value="">Choose Project</option>'; $pq = "SELECT * FROM `prj_project` where status='1'"; $pfq=mysqli_query($con,$pq); while ($pgq = mysqli_fetch_object($pfq)) { echo '<option value="'.$pgq->id.'">'.$pgq->pname.'</option>'; } ?></select></td><td><select id="subprojectid'+y+'" name="subprojectid[]" class="form-control" required><option value="">--Choose bms Project--</option></select></td><td><select id="bmsid'+y+'" name="bmsid[]" class="form-control"><option value="">--Choose bms Project--</option></select></td><td><button class="btn btn-danger btn-xs" id="remove_field" style="margin-top:3px;">X</button></td></tr>');
                 }
                 invoicechange();  //************rte function here******
                 $("#entity"+y).change(function(){        
                   var did = $(this).attr("data-id");
                   var entity = $("#entity"+did).val();
                   if( entity != ''){
                     $.ajax({
                       url:"expbillentryajax.php",
                       data:{entity:entity},
                       type:'POST',
                       success:function(hulk){
                         var pd = $.trim(hulk);
                         $("#hsn"+did).val(pd);
                       }
                     });
                   }
                 });
         
                 $("#entity"+y).change(function(){        
                   var did = $(this).attr("data-id");
                   var entity = $("#entity"+did).val();
                   if( entity != ''){
                     $.ajax({
                       url:"expbillentryajax.php",
                       data:{uom:entity},
                       type:'POST',
                       success:function(hulk){
                         var pd = $.trim(hulk);
                         $("#uom"+did).html(pd);
                       }
                     });
                   }
                 });
         
                 $("#prj_nm"+y).change(function(){           
                   var did = $(this).attr("data-id");
                   var prj_nm = $("#prj_nm"+did).val();
                   if( prj_nm != ''){
                     $.ajax({
                       url:"expbillentryajax.php",
                       data:{prj_sub:prj_nm},
                       type:'POST',
                       success:function(hulk){
                         var pd = $.trim(hulk);
                         $("#subprojectid"+did).html(pd);
                       }
                     });
                   }
                 });
         
                 $("#prj_nm"+y).change(function(){           
                   var did = $(this).attr("data-id");
                   var prj_nm = $("#prj_nm"+did).val();
                   if( prj_nm != ''){
                     $.ajax({
                       url:"expbillentryajax.php",
                       data:{bms:prj_nm},
                       type:'POST',
                       success:function(hulk){
                         var pd = $.trim(hulk);
                         $("#bmsid"+did).html(pd);
                       }
                     });
                   }
                 });
         
         
            // ###########################     ####      **..igst..** #########        #########
         
                 $("#igst"+y).change(function(){
                   //alert("igstcalculation");
                 var did = $(this).attr("data-id");
                 var igstprcent = $("#igst"+ did).val();
                 
                 var qty=$("#qty"+did).val();
                 var rate=$("#rate"+did).val();
                 //alert(qty+" "+rate);
                 if(igstprcent!='' && qty!='' && rate!='' ){
                 var ttlamnt=qty * rate;  /// $ttlamnt
                 //alert(ttlamnt);    
                 var igstamount=ttlamnt*(igstprcent/100);// igst percentage
                 var allfinalamnt=igstamount+ttlamnt;      // finalcalculatedamount
                 $("#amount"+did).val(allfinalamnt);
                 }      
                 amnt();
                 })
              // ##########            ##############      **..sgst..** #########################
         
                 $("#sgst"+y).change(function(){
                 var did = $(this).attr("data-id");
                 var sgstprcent = $("#sgst"+did).val();
                 var cgstprcent = $("#cgst"+did).val();
                 var qty=$("#qty"+did).val();
                 var rate=$("#rate"+did).val();
                 if(sgstprcent!=''){
                 var ttlamnt=qty * rate;  
                 var sgstamount=ttlamnt*(sgstprcent/100);
                 var cgstamount=ttlamnt*(cgstprcent/100);
                 var allfinalamnt=igstamount+ttlamnt+cgstamount;      
                 $("#amount"+did).val(allfinalamnt);
                 }      
                 amnt();
                 })
         
                   $("#entity"+y).selectize({
                   sortField: 'text'
                   });
         
                   $("#rate"+y).keyup(function(){
                     var did = $(this).attr("data-id");
                     var sgstprcent = $("#sgst"+did).val();
                     var cgstprcent = $("#cgst"+did).val();
                     var igstprcent = $("#igst"+did).val();
                     var gstin = $("#gstin").val();
                     //alert(igstprcent);
                     var suplrgstin = $("#suplrgstin").val();
                     var rate=$("#rate"+did).val();
                     var qty=$("#qty"+did).val();
                     var ttlamnt=qty * rate;
                     if(igstprcent!='' && qty!='' && rate!='' ){                 
                     var igstamount=ttlamnt*(igstprcent/100);
                     var allfinalamnt=igstamount+ttlamnt;
                     $("#amount"+did).val(allfinalamnt);
                     amnt();
                     }else if(cgstprcent!='' && sgstprcent!='' && qty!='' && rate!='' ){                 
                     var igstamount=ttlamnt*(igstprcent/100);
                     var allfinalamnt=igstamount+ttlamnt;
                     $("#amount"+did).val(allfinalamnt);
                     amnt();
                     }else{
                       $("#amount"+did).val(ttlamnt);
                       amnt();
                     } 
                   });
         
                   $("#qty"+y).keyup(function(){
                     var did = $(this).attr("data-id");
                     var sgstprcent = $("#sgst"+did).val();
                     var cgstprcent = $("#cgst"+did).val();
                     var igstprcent = $("#igst"+did).val();
                     var gstin = $("#gstin").val();
                     var suplrgstin = $("#suplrgstin").val();
                     var rate=$("#rate"+did).val();
                     var qty=$("#qty"+did).val();
                     var ttlamnt=qty * rate; 
                     if(igstprcent!='' && qty!='' && rate!='' ){                 
                     var igstamount=ttlamnt*(igstprcent/100);
                     var allfinalamnt=igstamount+ttlamnt;
                     $("#amount"+did).val(allfinalamnt);
                     amnt();
                     }else if(cgstprcent!='' && sgstprcent!='' && qty!='' && rate!='' ){                 
                     var igstamount=ttlamnt*(igstprcent/100);
                     var allfinalamnt=igstamount+ttlamnt;
                     $("#amount"+did).val(allfinalamnt);
                     amnt();
                     }else{
                       $("#amount"+did).val(ttlamnt);
                       amnt();
                     }
                   });
                 y++;
               });
         
               $(wrapper).on("click","#remove_field", function(e){ //user click on remove text
                  e.preventDefault();
                 $(this).closest('#append').remove();
                 amnt(); 
                 qnty();
                 x--;
               });
           
         });  
      </script>
     
      <!-- ////// Calculate  amount  -->
      <script type="text/javascript">
         function amnt(){
           var totalsum= 0;
           $(".amountsum").each(function() 
           {
             totalsum += +$(this).val();
           });
           $("#ttlamount").val(totalsum);
         }
      </script>
      <!-- ////// Calculate  quantity    **..QUANTITY..**  ####### ////////    -->
      <script type="text/javascript">
         function qnty() {
           var totalsum= 0;
           $(".qtysum").each(function() 
           {
             totalsum += +$(this).val();
           });
           $("#ttlqty").val(totalsum);
         }  
           
         
         // ###############     rte() function   **..RATE..**     #########  //
                                                   
      </script>
      <script>
         $(document).ready(function () {
            $('#expres').selectize({
                 sortField: 'text'
            });
         });
      </script>          
      <script type="text/javascript">
         function rte(){
           var gstin = $("#gstin").val();
           var suplrgstin = $("#suplrgstin").val();
           //alert('this is rte function gstin = '+gstin+' suplrstin = '+suplrgstin);
           if(gstin!=="" && suplrgstin!==""){
             if(gstin!==suplrgstin) {    
               $('.igst').prop('disabled', false);
               $('.gst').prop('disabled', true);   
             }
             else{
               $('.gst').prop('disabled', false);
               $('.igst').prop('disabled', true);
             }
           }else{
             $('.gst').prop('disabled', true);
             $('.igst').prop('disabled', true);
           }
         }
         
         
         
         //rted()
         function rted(){
           var gstin = $("#gstin").val();
           var suplrgstin = $("#suplrgstin").val();
         }
         
         $("#splrnm").change(function(){
             splrnmchange();
             rte();
             //invoicechange();
         })
         
         function splrnmchange(){
           var qw='';
           var splrnm = $("#splrnm").val();
           if( splrnm != '')
           {
             $.ajax(
             {
               url:"expbillentryajax.php",
               data:{s_nm:splrnm},
               type:'POST',
               success:function(hulk)
               {
                 var sd = $.trim(hulk);
                 var str = sd;
                 var dprtinfo = str.split("*");
                 document.getElementById("mail").value = dprtinfo[1];
                 document.getElementById("cntnbr").value = dprtinfo[2];
                 document.getElementById("suplrgstin").value = dprtinfo[3];
                 document.getElementById("adres").value = dprtinfo[4];
                 document.getElementById("cntnm").value = dprtinfo[5];
               }
             });          
           }else{
             $("#mail").val(qw);
             $("#cntnbr").val(qw);
             $("#suplrgstin").val(qw);
             $("#adres").val(qw);
             $("#cntnm").val(qw);
           }
         }  
         
           function statecheck(){
              var stt=$("#state").val();
              //alert(stt);     
           }
         
           $("#org").change(function(){
             $("#gstin").val("");
             $("#invctyp").val("");
             $('.gst').prop('disabled', true);
             $('.igst').prop('disabled', true);
             var qw='';
             var org = $("#org").val();
             if( org != ''){
               $.ajax({
                 url:"expbillentryajax.php",
                 data:{orgid:org},
                 type:'POST',
                 success:function(hulk) {
                   var pd = $.trim(hulk);
                   //alert(pd);
                   $("#state").html(pd);
                   statecheck();
                 }
               });
             }else{
               $("#state").html(qw);
               $("#gstin").val(qw);
             }
           })
         
         //   ############       ##############   all new for expense reason        ##########       #####
         $("#state").change(function(){
           var st=$("#state").val();
           $("#invctyp").val("");
           $("#matdiv").hide();
           //var gstin=$("#gstin").val();
           if(st!=''){
             //statechange();
             getorggst(st);
             rte();
             // if(gstin!=''){
             //invoicechange();
             // }
           }
           else{
             $('.gst').prop('disabled', true);
             $('.igst').prop('disabled', true);
             $("#gstin").val("");
           }
         });
         
         //=========gst issue=============
         function getorggst(stateid){
           var org=$("#org").val();
           //var billstate=$("#billstate").val();
           //var vendnm=$("#vendnm").val();
           //var vndrstateid=$("#vndrstateid").val();
           if(stateid!=""){
             $("#vendorsec").show();
             $.ajax({
               url: "util2.php",
               type: "POST",
               data: {action : "getorggst",stateid:stateid,org:org},
               success: function(res){
                 var gst_no = JSON.parse(res);
                 $("#gstin").val(gst_no);
         
                 /*if(typeof vndrstateid !== 'undefined'){
                   if(vndrstateid==billstate){
                     $("#gsttype").val(2);
                   }else{
                     $("#gsttype").val(1);
                   }
                   var gsttype=$("#gsttype").val();
                   $('#getdtll').load('getdtls_vendor.php?bst='+billstate+'&vendnm='+vendnm+'&gsttype='+gsttype).fadeIn('fast');
                   $("#jobordr").val("");
                   $("#mat_dtl_div").hide();
                 }*/
                 
               }
             });
             
           }else{
             $("#gstin").val("");
           }         
         }
         //=========gst issue=============
         
          // alert('already js active');
          function statechange(){
           var state = $("#state").val();
           if(state == '')
           {
             $("#state").val("");
             $("#gstin").val("");
             alert('select state');
             $('#state').focus();
             return false;
           }
           if(state != '')
           {
             $.ajax({
               url:"expbillentryajax.php",
               data:{sid:state},
               type:'POST',
               success:function(hulk){
                 var pd = $.trim(hulk);
                 $("#gstin").val(pd);
                 rted(pd);
               }
             });
           }
         }
         
         
         $("#prj_nm").change(function(){
             var prj_nm = $("#prj_nm").val();
             if( prj_nm != ''){
               $.ajax(
               {
                 url:"expbillentryajax.php",
                 data:{prj_sub:prj_nm},
                 type:'POST',
                 success:function(hulk)
                 {
                   var sd = $.trim(hulk);
                   $("#subprojectid").html(sd);
                 }
               });
             }
         })
         
         $("#prj_nm").change(function(){
             var prj_nm = $("#prj_nm").val();
             if( prj_nm != ''){
               $.ajax(
               {
                 url:"expbillentryajax.php",
                 data:{bms:prj_nm},
                 type:'POST',
                 success:function(hulk) 
                 {
                   var sd = $.trim(hulk);
                   $("#bmsid").html(sd);
                 }
               });
             }
         })  
         
         
         
         $("#entity").change(function(){ 
           var entity = $("#entity").val();
           if(entity == '')
           {
             alert("choose entity");
             $('#entity').focus();
             $("#entity").val("");
             return false;
           }
           if(entity != '')
           {
             $.ajax({
               url:"expbillentryajax.php",
               data:{entity:entity},
               type:'POST',
               success:function(hulk){
                 var pd = $.trim(hulk);
                 $("#hsn").val(pd);
               }
             });
           }
         })
         
         $("#entity").change(function(){
          //alert('uom js active');
           var entity = $("#entity").val();
           if(entity == '')
           {
             alert("choose entity");
             $('#entity').focus();
             $("#entity").val("");
             return false;
           }
           if(entity != '')
           {
             //alert(entity)
             $.ajax({
               url:"expbillentryajax.php",
               data:{uom:entity},
               type:'POST',
               success:function(hulk){
                 var pd = $.trim(hulk);
                 $("#uom").html(pd);
               }
             });
           }
         })
         
         
         
         
         function cgstcalc(){
           var sgstprcent = $("#sgst").val();
           var cgstprcent = $("#cgst").val();
           var qty=$("#qty").val();
           var rate=$("#rate").val();
           if(sgstprcent!=''){
             var ttlamnt=qty * rate;  
             var sgstamount=ttlamnt*(sgstprcent/100);
             var cgstamount=ttlamnt*(cgstprcent/100);
             var allfinalamnt=igstamount+ttlamnt+cgstamount;      
             $("#amount").val(allfinalamnt);
             amnt();
           }
         }
         function igstcalc(){
           var igstprcent = $("#igst").val();
           //console.log("igstprcent="+igstprcent);
           var qty=$("#qty").val();
           var rate=$("#rate").val();
           //alert(qty+" "+rate);
           if(igstprcent!='' && qty!='' && rate!='' ){
             var ttlamnt=qty * rate;  /// $ttlamnt
             //alert(ttlamnt);
             var igstamount=ttlamnt*(igstprcent/100);   // igst percentage
             var allfinalamnt=igstamount+ttlamnt;      // finalcalculatedamount
             $("#amount").val(allfinalamnt);
             amnt();
           }
         }
         
         
         // ###########################     ####      **..igst..** #########        #########
         /*$(".igst").change(function(){
           console.log($(this).val());
           igstcalc();
         })*/
         
         
         //===========calculation=============
         function calctn(){
           var newsgst=0;
             var totamnt=0;
             var obj = document.getElementsByTagName("*");
             for(var i=0; i<obj.length; i++) {
                 if(obj[i].name == "igst[]"){ 
                     var igst_prst = obj[i].value;
                 }
                 if(obj[i].name == "cgst[]"){ 
                     var cgst_prst = obj[i].value;
                 }
                 if(obj[i].name == "sgst[]"){
                   if(cgst_prst!=''){
                     var sgst_prst = obj[i].value=cgst_prst;
                   }else{
                     var sgst_prst = obj[i].value='';
                   }
                     
                 }
                 if(obj[i].name == "qty[]"){ 
                     var qty = obj[i].value;
                 }
                 if(obj[i].name == "rate[]"){ 
                     var rate = obj[i].value;
                 }
         
                 if(obj[i].name == "amount[]"){ 
                     var amount = qty*rate;
                     if(igst_prst!=''){
                         var gst=(igst_prst*amount)/100;
                         amount=(parseFloat(amount)+parseFloat(gst)).toFixed(2);
                     }
                     else if(cgst_prst!='' && sgst_prst!=''){
                         var gst=((parseFloat(cgst_prst)+parseFloat(sgst_prst))*amount)/100;
                         amount=(parseFloat(amount)+parseFloat(gst)).toFixed(2);
                     }
                     else{
                         amount=amount;
                     }
                     obj[i].value=amount;
                     totamnt=parseFloat(totamnt)+parseFloat(amount);
                     //totamnt=(totamnt+parseFloat(amount)).toFixed(2);
                 }
             }
         
             $("#ttlamount").val(parseFloat(totamnt).toFixed(2));
         }
         //===========calculation=============
         
         
         
         // ##########            ##############      **..sgst..** #########################
         $("#sgst").change(function(){
          //alert('already js active in sgst');
           cgstcalc();
         })
         
         // RATE  ONKEYUP
         $("#rate").keyup(function(){
         var sgstprcent = $("#sgst").val();
         var cgstprcent = $("#cgst").val();
         var igstprcent = $("#igst").val();
         var gstin = $("#gstin").val();
         
         var suplrgstin = $("#suplrgstin").val();
         var rate=$("#rate").val();
         var qty=$("#qty").val();
         var ttlamnt=qty * rate;
           if(igstprcent!='' && qty!='' && rate!='' ){    
             var igstamount=ttlamnt*(igstprcent/100);
             var allfinalamnt=igstamount+ttlamnt;
             $("#amount").val(allfinalamnt);
             amnt();
           }else if(cgstprcent!='' && sgstprcent!='' && qty!='' && rate!='' ){     
             var igstamount=ttlamnt*(igstprcent/100);
             var allfinalamnt=igstamount+ttlamnt;
             $("#amount").val(allfinalamnt);
             amnt();
           }else{
             $("#amount").val(ttlamnt);
             amnt();                 
           }
         });
         
         $("#qty").keyup(function(){
         var sgstprcent = $("#sgst").val();
         var cgstprcent = $("#cgst").val();
         var igstprcent = $("#igst").val();
         var gstin = $("#gstin").val();
         var suplrgstin = $("#suplrgstin").val();
         var rate=$("#rate").val();
         var qty=$("#qty").val();
         var ttlamnt=qty * rate;
           if(igstprcent!='' && qty!='' && rate!='' ){    
             var igstamount=ttlamnt*(igstprcent/100);   
             var allfinalamnt=igstamount+ttlamnt;      
             $("#amount").val(allfinalamnt);
             amnt();
           }else if(cgstprcent!='' && sgstprcent!='' && qty!='' && rate!='' ){
             var ttlamnt=qty * rate; 
             var igstamount=ttlamnt*(igstprcent/100);
             var allfinalamnt=igstamount+ttlamnt;
             $("#amount").val(allfinalamnt);
             amnt();
           }else{
             $("#amount").val(ttlamnt);
             amnt();
           }
         });
      </script>
      <script type="text/javascript">
         $("#invctyp").change(function(){
             invoicechange();
             resetdiv();
         })
         
         function invoicechange(){
             
             var org = $("#org").val();
             var state = $("#state").val();
             var gstin = $("#gstin").val();
             var splrnm = $("#splrnm").val();
             var invctyp = $("#invctyp").val();
             var gstin = $("#gstin").val();
             var suplrgstin = $("#suplrgstin").val();
             //alert('under invoicechange function invctyp = '+invctyp+'gstin = '+gstin+'suplrgstin = '+suplrgstin);
         
             if(org==""){
                 $("#invctyp").val("");
                 $("#errormsg").html("! Organisation is Required");
                 $("#org").focus();
                 $("#errormsg").show();
                 return false;
             }else if(state==""){
                 $("#invctyp").val("");
                 $("#errormsg").html("! Organisation State is Required");
                 $("#state").focus();
                 $("#errormsg").show();
                 return false;
             }else if(gstin==""){
                 $("#invctyp").val("");
                 $("#errormsg").html("! Organisation GST is Required");
                  $("#gstin").focus();
                 $("#errormsg").show();
                 return false;
             }else if(splrnm==""){
                 $("#invctyp").val("");
                 $("#errormsg").html("! Supplier is Required");
                 $("#splrnm").focus();
                 $("#errormsg").show();
                 return false;
             }else{
                 $("#errormsg").html("");
                 $("#errormsg").hide();
             }
         
             if(invctyp!='' && gstin!='' && suplrgstin!='' ){
                 if(invctyp!='challan'){
                     /*if(gstin!==suplrgstin){    
                         $('.igst').prop('disabled', false);
                         $('.gst').prop('disabled', true);   
                     }else{
                         $('.gst').prop('disabled', false);
                         $('.igst').prop('disabled', true);
                     }*/
         
                     $.ajax({
                         url: "util2.php",
                         type: "POST",
                         data: {action : "checkgsttype",gstin:gstin,suplrgstin:suplrgstin},
                         success: function(res){
                             if(res==1){
                                 $('.gst').prop('disabled', false);
                                 $('.sgst').prop('readonly', true);
                                 $('.igst').prop('disabled', true);
                             }else if(res==2){
                                 $('.igst').prop('disabled', false);
                                 $('.gst').prop('disabled', true);
                             }
                             $("#matdiv").show();
                         }
                     });
                 }else{
                     $('.gst').prop('disabled', true);
                     $('.igst').prop('disabled', true);
                     $("#matdiv").show();
                 }
             }else{
                 $('.gst').prop('disabled', true);
                 $('.igst').prop('disabled', true);
             }
         }
         
         function resetdiv(){
             var obj = document.getElementsByTagName("*");
             for(var i=0; i<obj.length; i++) {
                 if(obj[i].name=="entity[]" || obj[i].name=="hsn[]" || obj[i].name=="qty[]" || obj[i].name=="rate[]" || obj[i].name=="uom[]" || obj[i].name=="igst[]" || obj[i].name=="cgst[]" || obj[i].name=="sgst[]" || obj[i].name=="amount[]" || obj[i].name=="prj_nm[]" || obj[i].name=="subprojectid[]" || obj[i].name=="bmsid[]"){
                     obj[i].value="";
                 }            
             }
         
             $("#ttlqty").val("");
             $("#ttlamount").val("");
             $(".odtls").remove();
         }
      </script>
      

