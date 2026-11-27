<?php require_once('../../auth.php'); ?>
<?php 
   require_once('../../config.php'); 
   require_once '../../new_header.php' ;
   require_once('PHPMailer/PHPMailer_v5.1/class.phpmailer.php'); //library added in download source.
   
   ?>
<?php
function convertDateFormat($inputDate) {        
        $dateArray = explode('/', $inputDate);
     
        $result = $dateArray['2'] . '-' . $dateArray['1'] . '-' . $dateArray['0'];
        return $result;
      }
   if(isset($_POST['mnlrfqsbmt'])){ 
   
   $maker_id = $_SESSION['ERP_SESS_ID'];
   
   $last_id_qry = mysqli_query($con,"SELECT `rfq_no` FROM `prj_rfq` WHERE `status` = '1' ORDER BY `id` DESC LIMIT 1;");
   
     $count = mysqli_num_rows($last_id_qry);
   
      if($count >= 1) {
   
     $get_last_id = mysqli_fetch_object($last_id_qry);
   
     $rfq_no = $get_last_id->rfq_no+1;
   
      } else {
   
     $rfq_no = 1;
   
      }
   
   $rfq_no     = $rfq_no;
   
   
   $need_date = convertDateFormat($_POST['need_date']);
   
   $sup_loc    = mysqli_real_escape_string($con, $_POST['sup_loc']);
   
   $prj_id     = $_POST['prj_id'];
   
   $prj_type     = $_POST['prj_type'];
    $pr_no = $_POST['pr_number'];
   $sub_prjct = $_POST['sub_prjct'];
   /*if(isset($_POST['sub_prjct'])){
    $sub_prjct = implode(',', $_POST['sub_prjct']);
   }else{
          if($prj_type == '1'){
        $sql_fetchs = mysqli_query($con,"SELECT y.`sp_id` FROM `prj_order` x, `prj_requisition` y,`prj_subproject` z, `prj_req_approval` a WHERE x.`project_name` = '$prj_id' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND y.`sp_id`=z.`id` AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'EPC' AND y.`reqno` = '$pr_no'");
        $row = mysqli_fetch_object($sql_fetchs);
        $sub_prjct = $row->sp_id;
      }
      if($prj_type == '6'){
      
        $sql_fetchs = mysqli_query($con,"SELECT y.`sp_id` FROM `prj_order` x, `prj_requisition` y, `prj_req_approval` a WHERE y.`project_name` = '$prj_id' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'Office' AND y.`reqno` = '$pr_no'");
        $row = mysqli_fetch_object($sql_fetchs);
        $sub_prjct = $row->sp_id;
        
      }
      if($prj_type == '3'){
        $nw_qr = mysqli_query($con,"SELECT x.`subprj_id` FROM `main_pr_req` x WHERE x.`approval`= '2'   AND x.`project_id`=".$prj_id." AND x.`cmcpr_no` = '".$pr_no."'");
        $nw_ft = mysqli_fetch_object($nw_qr);
        $sub_prjct = $nw_ft->subprj_id;
      }
      if($prj_type == '4'){
      
        $rsc_qry = mysqli_query($con,"SELECT x.`subprj_id` FROM `resco_pr_req` x WHERE x.`approval`= '2' AND x.`project_id`=".$prj_id." AND x.`rescopr_no` = '".$pr_no."'");
        $rsco_ft = mysqli_fetch_object($rsc_qry);
        $sub_prjct = $rsco_ft->subprj_id;
      }
      if($prj_type == '5'){
        $aset_qry = mysqli_query($con,"SELECT x.* FROM `aset_pr` x WHERE x.`status`= '1' AND x.`project`=".$prj_id." AND x.`aset_pr_no` = '".$pr_no."'");
          $aset_ft = mysqli_fetch_object($aset_qry);
        $sub_prjct = $aset_ft->sub_prj;
      }
    if($prj_type == '7'){
        $aset_qry = mysqli_query($con,"SELECT x.* FROM `order_requirement_stock` x WHERE x.`Approve_status`= 'APPROVE' AND x.`Unit_Name`=".$prj_id." AND x.`Stock_Order_No` = '".$pr_no."'");
          $aset_ft = mysqli_fetch_object($aset_qry);
        $sub_prjct = $aset_ft->Plant_Name;
      }
      
        }*/
   
   $result1 = "SELECT `ptype_org` `prj_project` WHERE `id`='$prj_id'";
   $qry1 = mysqli_query($con, $result1);
   $org = $qry1->ptype_org;
   if($org==''){
      $org = 0; 
   }
   
   
   $prjct_cntct_prsn_id = $_POST['prjct_cntct_prsn_id'];
   
   $prjct_conact_no = mysqli_real_escape_string($con, $_POST['prjct_conact_no']);
   
   $created_on = date('Y-m-d H:i:s');
   
   $unique_id  = date('Ymdhis');
   
   $rfq_type   = 'MANUAL';
   
   $ins_qry = "INSERT INTO `prj_rfq`(`rfq_no`, `unique_id`, `maker_id`, `need_date`,`organisation`,`sup_loc`, `prj_type`, `prj_id`,`sp_id`,`prjct_cntct_prsn_id`,`prjct_conact_no`,`billing_address_name`,`billing_address`,`shipping_address_name`,`shipping_address`,`sub_work_id`,`req_no`,`gst_no`,`rfq_status`, `created_on`, `status`, `rfq_type`) VALUES ('$rfq_no','$unique_id','$maker_id','$need_date','$org','$sup_loc','$prj_type','$prj_id','$sub_prjct','$prjct_cntct_prsn_id','$prjct_conact_no','','','','','0','','','0','$created_on','1','$rfq_type')";
   
   
   
   $sql1 = mysqli_query($con, $ins_qry);
   
   
   $mid = $_POST['choose_mat'];
  $get_mid = implode(',', $mid);
  
$query = "SELECT pur_supplier.`supplier_mail`, `pur_supplier`.`id` FROM pur_supplier join pur_supplier_material_info ON pur_supplier.id = pur_supplier_material_info.supl_id WHERE pur_supplier_material_info.material_name IN ($get_mid)";

$result = mysqli_query($con, $query);

$supl_id = [];
$supl_mail = [];

while ($row = mysqli_fetch_assoc($result)) {
    // Process each supplier ID
    $supl_id[] = $row['id'];
    $supl_mail[] = $row['supplier_mail'];
}




   if($sql1){
   

       if(isset($_POST['choose_mat'])){
   
         $nm = count($_POST['choose_mat']);
   
         for ($i=0; $i <$nm ; $i++) { 
   
 
           $numat = $_POST['choose_mat'][$i];
   
           //$qty = $_POST["qty$numat"];
   
           $qty = $_POST['qty'][$i];
   
           $spec = addslashes($_POST['spec'][$i]);
   
   
           $itemq = mysqli_query($con,"INSERT INTO `prj_item_req_all` (`unique_id`, `material_id`,`spec`, `qty`,`remarks`, `status`, `created_on`) VALUES ('$unique_id' , '$numat','$spec', '$qty','', '1', '$created_on')");
   
   
         }
   
       }
   
       $suplml = count($supl_id);
   
       for ($i=0; $i < $suplml ; $i++) { 
           
          // print_r()
   
           $current_supl_mail  = $supl_mail[$i];

               $current_supl_id  = $supl_id[$i];
   
           //$cc_mail_id = $_POST['cc_mail_id'][$i];
   
           //$bcc_mail_id = $_POST['bcc_mail_id'][$i];
   
         // $req_no = $_POST['req_no'];
   
   
          // $new_query = "INSERT INTO `prj_rfq_supl_mail`(`unique_id`, `supl_mail`, `cc_mail_id`, `bcc_mail_id`, `created_on`, `status`) VALUES ('$unique_id', '$supl_mail', '', '', '$created_on', '1')";
          $new_query = "INSERT INTO `prj_rfq_supl_mail`(`unique_id`, `supl_id`, `supl_mail`, `created_on`, `status`) VALUES ('$unique_id', '$current_supl_id', '$current_supl_mail', '$created_on', '1')";
   
           $new_sql = mysqli_query($con, $new_query);
   
       }    
   
       //Mail Integration
   
   $supml = count($supl_id);
   
   
   
           for($j=0;$j<$supml;$j++){
   
             
   
   // $mail_1 = "abhishek.prad94@gmail.com";
   
      //$cc_mail_id = $_POST['cc_mail_id'][$j];
   
           //$bcc_mail_id = $_POST['bcc_mail_id'][$j];
   
    $to = $supl_mail[$j];
   
   
         $from = 'noreply@groupsurya.co.in'; // Constant
         $from_name = 'Surya International';
   
   
         $subject = 'Enquiry For Quotation';
   
         $msg = file_get_contents('rfq_mnl_mail.php');
   
         $msg = str_replace("[\]",'',$msg);
   
         $rfqno = $rfq_no;
   
         $sender_name = $_SESSION['ERP_SESS_FULLNAME'];
   
         $msg = str_replace("#RFQNO",$rfqno,$msg);
   
   
   
         $msg = str_replace("#UNIQUE",$unique_id,$msg);
   
   
   
         $msg = str_replace("#NAMES",$sender_name,$msg);
         $msg = str_replace("#SUPLR", $supl_id[$j], $msg);
   
   
   
         //echo $j;
   
   
   
         //$newsmtp =  'smtpmailer'.$j;
   
   
   
       //  echo $newsmtp;
   
   echo smtpmailer($from,$to, $from_name ,$subject, $msg,$cc_mail_id,$bcc_mail_id);
   
      //$$newsmtp($from,$to, $from_name ,$subject, $msg,$cc_mail_id,$bcc_mail_id);
   
   
   
      }
   
   //Mail Integration
   
   }
   
   
   
     if($sql1) {
   
   
   
       $msg_nw="RFQ Added Successfully.";
   
   echo '<script type="text/javascript">location.href="mng_rfq.php?msg='.$msg_nw.'"</script>';
       exit;
   
       //header( "refresh:3;url=view_orders.php" );
   
     } 
   
   }
   
   //$$newsmtp = function ($from,$to, $from_name, $subject, $msg,$cc_mail_id,$bcc_mail_id)
   
   function smtpmailer($from,$to, $from_name, $subject, $msg,$cc_mail_id,$bcc_mail_id)
   
         {
   
             global $message;
   
   
   
             $mail = new PHPMailer();
   
   
   
             $mail->IsSMTP();
   
   
   
             //$mail->SMTPDebug = 1;
   
   
   
             $mail->SMTPAuth = true;
   
   
             //$mail->SMTPSecure = 'ssl';
   
   
   
             $mail->Host =  'smtpout.secureserver.net';
   
   
   
             $mail->Port = 587; //465
   
   
   
             $mail->Username = 'noreply@groupsurya.co.in';
   
   
   
             $mail->Password =  'aMu2vbdn7vzF';   
   
   
             $mail->WordWrap = 50; // set word wrap to 50 characters // break to new line after 50 characters.
   
   
   
             $mail->IsHTML(true);
   
   
   
             $mail->From = $from;
   
   
   
             $mail->FromName = $from_name;
   
   
   
             $mail->Sender=$from; // indicates ReturnPath header
   
   
   
             $mail->AddReplyTo($from, $from_name); // indicates ReplyTo headers
   
   
   
         //  $mail->AddCC('jitendra@syonindia.com', 'ziten');
   
             $mail->Subject = $subject;
   
             $mail->Body = $msg;
   
            //$mail->AddCC($cc_mail_id);
            
            //$mail->AddBCC($bcc_mail_id);
   
             $mail->AddAddress($to);
   
             if(!$mail->Send())
   
             {
               $message = 'Mail error: '.$mail->ErrorInfo;
                return true;
   
             }
   
             else
   
             {
               $message = 'Mail sent successfully!';
               //echo $message;
               return false;
   
             }
       };
    ?>
<title>RFQ Manual: Suryam Group</title>

<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"/>
   <style>
         @media (min-width: 320px) and (max-width: 1199px) {
            .form-control{
                width: -webkit-fill-available;
            }
         }
   </style>

<script>
   $(function () {
    $('#datetimepicker1').datetimepicker({format:'DD/MM/YYYY'});
   });
</script>
<script type="text/javascript">//serach option in select box
   $(document).ready(function () {
   
      $("#prjct_cntct_prsn_id").selectize({
   
          sortField: 'text'
   
      });
   
   });
</script> 
<script type="text/javascript">
   if(window.history.replaceState){
   
     history.replaceState(null, null, window.location.href);
   
   }
</script>

<script>
   $(document).ready(function(){

   $("#mnlrfqsbmt").click(function(){

    var need_date = $("#need_date").val();
   
   var prj_type = $("#prj_type").val();
   
    var prj_id = $("#prj_id").val();
   
    var sup_loc = $("#sup_loc").val();
   
   var prjct_cntct_prsn_id = $("#prjct_cntct_prsn_id").val();
   
    var prjct_conact_no = $("#prjct_conact_no").val();
   
   var supl_mail = $("#supl_mail").val();
   
   
       if( need_date ==''){
   
     $('#need_date').css("border","2px solid #ec1313");
   
     alert("Select Need By Date.");
   
     $('#need_date').focus();
   
     return false;
   
     }
   
         else if( prj_id ==''){
   
     $('#need_date').css("border","1px solid #D3D3D3");
   
   
   
     $('#prj_id').css("border","2px solid #ec1313");
   
     alert("Select Project Name.");
   
     $('#prj_id-selectized').focus();
   
     return false;
   
     }
   
           else if( sup_loc ==''){
   
     $('#need_date,#prj_id').css("border","1px solid #D3D3D3");
   
   
   
     $('#sup_loc').css("border","2px solid #ec1313");
   
     alert("Enter Supply Location.");
   
     $('#sup_loc').focus();
   
     return false;
   
     }
   
             else if( prjct_cntct_prsn_id ==''){
   
     $('#need_date,#prj_id,#sup_loc').css("border","1px solid #D3D3D3");
   
   
   
     $('#prjct_cntct_prsn_id').css("border","2px solid #ec1313");
   
     alert("Select Contact Person.");
   
     $('#prjct_cntct_prsn_id-selectized').focus();
   
     return false;
   
     }
   
   
   
      else if( prjct_conact_no ==''){
   
     $('#need_date,#prj_id,#sup_loc,#prjct_cntct_prsn_id').css("border","1px solid #D3D3D3");
   
   
   
     $('#prjct_conact_no').css("border","2px solid #ec1313");
   
     alert("Enter Contact No.");
   
     $('#prjct_conact_no').focus();
   
     return false;
   
     }
   
     /* else if( supl_mail ==''){
   
     $('#need_date,#prj_id,#sup_loc,#prjct_cntct_prsn_id,#prjct_conact_no').css("border","1px solid #D3D3D3");
   
   
   
     $('#supl_mail').css("border","2px solid #ec1313");
   
     alert("Enter Supplier Mail Id.");
   
     $('#supl_mail').focus();
   
     return false;
   
     }*/
   
     else{
   
       return true;
   
     }
   
   })
   
   })

   function material() {

    $('#choose_mat').closest('tr').nextAll('tr').remove();
    $('#choose_mat').selectize()[0].selectize.destroy();
    $('#choose_mat').html('');
           
           var reqtype = $("input[name=material_type]:checked").val();
           if (reqtype == '1') {
             //$("#subproject").show();
             $("#prdetails").hide();
             var prj = $('#prj_id').val();
            var prjtype = $('#prj_type').val();
            var subprj = $("#sub_prjct").val();
              if (prj != "") {
                           $.ajax({
                             url: "get_mtrls_rr.php",
                             data: {
                               p_id: prj,
                               ptype: prjtype,
                               subprj :subprj,
                             },
                             type: 'POST',
                             beforeSend: function() {    
                                 $("#bind_mtrl").html('<h5 style="color:darkred;text-shadow: 20px;">Loading... Please Wait...</h5>');
                                 
                              },
                             success: function(response) {
                               var resp = $.trim(response);
                               if(resp==0){
                     
                                 $("#bind_mtrl").html('<div class="col-lg-12"><h4 style="color:darkred;text-shadow: 20px;">NO MATERIALS FOUND</h4></div>');
                              
                               } else {
                                  
                                  $("#choose_mat").html(resp);
                                  $("#bind_mtrl").html('');
                                  
                                  $("#choose_mat").selectize({
                                    sortField: 'text'
                                  });
                               }
                             }
                           });
                         }
           } else if (reqtype == '0') { 
             $("#prdetails").show();
             //$("#subproject").hide();
           } else{ 
            $("#prdetails").hide();
            //$("#subproject").hide();
            var prjtype = $('#prj_type').val();
            var prj = $("#prj_id").val();
             $.ajax({
                 url: "bind_req_mnl_matrl.php",
                 data: {prjj_id: prj,ptype:prjtype},
                 type: 'POST',
                 beforeSend: function() {    
                    $("#bind_mtrl").html('<h5 style="color:darkred;text-shadow: 20px;">Loading... Please Wait...</h5>');
                },
                success: function(response) { 
                    var resp = $.trim(response);
                    if(resp==0){
                                 
                        $("#bind_mtrl").html('<div class="col-lg-12"><h4 style="color:darkred;text-shadow: 20px;">NO MATERIALS FOUND</h4></div>');
                                 
                    } else {
                        $("#choose_mat").html(resp);
                        $("#bind_mtrl").html('');
                                        
                        $("#choose_mat").selectize({
                            sortField: 'text'
                        });
                    }
                }                              
             });
           }
         }
         
function setmatvalue(str, id)

 {

    var data=[];

    $('.item').each(function () {

        var mid=$(this).data('value');

        data.push(mid);

       });

    var sttr=str.value;

    var chckvl= findValueInArray(sttr,data);

    if(chckvl>1)

    { 

      $('#choose_mat'+id).siblings().css("border","2px solid #ec1313");

      alert('Duplicate value found! Please select another value.');

     $('#choose_mat'+id).closest('tr').remove();

   

      $('#choose_mat'+id).siblings().focus();

      return false;

      

    }

    else{

      $('#choose_mat'+id).siblings().css("border","1px solid #D3D3D3");

      return true;

    }

    



  }

    function findValueInArray(value,arr){

  var result = 0;

 

  for(var i=0; i<arr.length; i++){

    var name = arr[i];

    if(name == value){

      result =result+1;

      //break;

    }

  }



  return result;

}


</script>
<script>
   $(document).ready(function() {
   
     var max_fields      = 100; //Maximum input boxes allowed
   
     var wrapper         = $(".addSupplier"); //Fields wrapper
   
     var add_button      = $(".addv"); //Add button ID

     var x = 1; //initlal text box count
   
     $(add_button).click(function(e){ //on add input button click
   
   
   
         e.preventDefault();
   
    if(x < max_fields){ //max input box allowed
   
        x++; //text box increment
   
      $(wrapper).append('<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 append"><div class="col-lg-3 col-md-4 col-sm-6 col-xs-12"><div class="form-group"><input type="email" name="supl_mail[]" id="supl_mail" class="form-control" required placeholder="Supplier Mail Id" autocomplete="off"></div></div> <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12"><div class="form-group"><input type="email" name="cc_mail_id[]" id="cc_mail_id" class="form-control" value="" placeholder="CC" autocomplete="off"></div></div><div class="col-lg-3 col-md-4 col-sm-6 col-xs-12"><div class="form-group"><input type="email" name="bcc_mail_id[]" id="bcc_mail_id" class="form-control" value="" placeholder="BCC" autocomplete="off"></div></div><button id="addrem" class="btn btn-danger btn-xs remove_field" style="margin-top: 3px;">X</button></div>');
   
   
     }else{
   
       alert('Maximum '+max_fields+' groups are allowed.');
   
     }
   
   
   
     });
   
     $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
   
         e.preventDefault(); 
   
     $(this).parent('.append').remove(); x--;
   
     });
   
   });
</script>

<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success fw-bolder p-3 text-center">
               RFQ Manual
               <span class="pull-right list_icon">
            <a href="mng_rfq.php" ><i class="fa-lg fa-duotone fa-square-left"></i></a>
            </span>
            </h4>
            
         </div>
      </div>
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php 
               if(isset($msg_nw)) { echo "<b style=color:green;>".$msg_nw."</b>";echo "<br><br>"; }
               
               if(isset($message)) { echo "<b style=color:green;>".$message."</b>";echo "<br>"; }
               
               ?>
            <form name="form" method="POST" class="forms-sample">
               <fieldset>
                
                     <h5 class="fw-bolder border-bottom">Details:-</h5>
                
                  <div class="form-row">
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>RFQ No</label>
                           <?php
                              $last_id_qry = mysqli_query($con,"SELECT `rfq_no` FROM `prj_rfq` WHERE `status`='1' ORDER BY `id` DESC LIMIT 1;");
                              
                              $count = mysqli_num_rows($last_id_qry);
                              
                              if($count >= 1) {
                              
                                  $get_last_id = mysqli_fetch_object($last_id_qry);
                              
                                  $req_auto_id = $get_last_id->rfq_no+1;
                              
                                  } else {
                              
                                  $req_auto_id = 1;
                                 }
                              ?>                        
                           <input type="text" class="form-control" name="rfq_no" id="rfq_no" value="<?php echo $req_auto_id; ?>" readonly>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>RFQ Date</label>
                           <input type="text" class="form-control" name="rfq_dt" id="rfq_dt" value="<?php echo date('d/m/Y'); ?>" readonly>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label>Need By Date</label>
                           <div class='input-group date' id='datetimepicker1'>
                              <input type="text" class="form-control" name="need_date" id="need_date" value="" placeholder="Need By Date">
                              <span class="input-group-addon">
                              <span class="glyphicon glyphicon-calendar"></span>
                              </span>
                           </div>
                        </div>
                     </div>
               
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="prj_type">Project Type</label>
                           <select name="prj_type" class="form-control select2" id="prj_type"  required="">
                              <option value="">--Select--</option>
                              <?php $typ = "SELECT * from mstr_rate_rqst_type WHERE status= '1' ";
                                 $typqry = mysqli_query($con,$typ); 
                                 
                                 while ($typftch = mysqli_fetch_object($typqry)) { ?>
                              <?php echo "<option value='" .$typftch->id."'>" .$typftch->prj_type."</option>";
                                 } ?>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="prj_id">Project Name</label>
                           <select name="prj_id" id="prj_id" class="form-control select2">
                              <option value="">Select Project Name</option>
                           </select>
                        </div>
                     </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" id="subproject">
                         <div class="form-group">
                            <label for="sub_prjct">Sub Project</label>
                            <select name="sub_prjct" id="sub_prjct" class="form-control sub_prjct">
                               <?php
                                  if (isset($_GET['id'])) {
                                    echo "<option value='" . $result->sub_prjct . "'>" . $result->spname . "</option>";
                                  }
                                  if (!isset($_GET['id'])) { ?>
                               <option value="">Select Sub Project Name</option>
                               <?php
                                  } ?>
                            </select>
                         </div>
                      </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="sup_loc">Supply Location</label>
                           <textarea class="form-control" name="sup_loc" id="sup_loc" placeholder="Supply Location"></textarea>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="prjct_cntct_prsn_id">Contact Person</label>
                           <select name="prjct_cntct_prsn_id" id="prjct_cntct_prsn_id" class="form-control">
                              <option value="">--Select--</option>
                              <?php $sell = "SELECT * from mstr_emp WHERE status= '1' ORDER BY `fullname` ASC  ";
                                 $resl = mysqli_query($con,$sell); 
                                 
                                 while ($rowl = mysqli_fetch_object($resl)) { ?>
                              <?php echo "<option value='" . $rowl->id ."'>" . $rowl->fullname."</option>";
                                 } ?>
                           </select>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="prjct_conact_no">Contact No.</label>
                           <input type="text" class="form-control" name="prjct_conact_no" id="prjct_conact_no" autocomplete="off" value=""  placeholder="Contact No." readonly>
                        </div>
                     </div>
                 
                  <script type="text/javascript">
                     $(document).ready(function(){
                     
                      $("#prjct_cntct_prsn_id").change(function() {          
                     
                                   var emp = $(this).val();                 
                     
                                   if(emp != "") {
                     
                                     $.ajax({
                     
                                       url:"getmtrlpo.php",
                     
                                       data:{emp_id:emp},
                     
                                       type:'POST',
                     
                                       success:function(response) {
                     
                                         $("#prjct_conact_no").val(response);
                     
                                       }
                     
                                     });
                     
                                   }
                     
                                   else if(emp == ''){
                     
                                      $("#prjct_conact_no").val('');
                     
                                   }
                     
                                 });
                     
                      $("#prj_type").change(function() { 
                     
                          $('#choose_mat').closest('tr').nextAll('tr').remove();
                     
                                 //$('#choose_mat').find('option').remove();
                     
                              $('#choose_mat').selectize()[0].selectize.destroy();
                     
                              // $('input[name="chkoption"]').removeAttr('checked');
                     
                               $('#hsn').val('');
                     
                                 $('#uom').val('');
                     
                                   var prjtype = $(this).val();
                     
                                   if(prjtype != "") {         
                     
                                     $.ajax({
                     
                                       //url:"bind_req_mnl_matrl.php",

                                       url: "get_mtrls_rr.php",
                     
                                       data:{p_type:prjtype},                                      
                                       
                     
                                       type:'POST',
                     
                                       success:function(response) {
                     
                                         var resp = $.trim(response);
                     
                                         $("#prj_id").html(resp); 

                                         
                                         $('#choose_mat').html('');
                                         $("#sub_prjct").html('');
                                         $("#pr_number").html('');                      
                     
                                         $("#bind_mtrl").html('');
                     
                             }
                     
                           });
                     
                           }
                     
                         });
                         $(document).ready(function() {
                     
                         var x = 2;
                         
                         var y= 2;
                         
                         var z= 2;
                     
                       $("#add_mtrl").click(function(e){  
                     
                     var prjtype = $('#prj_type').val();
                     
                        var prj = $("#prj_id").val();

                        var subprj = $("#sub_prjct").val();
                        var prno = $("#pr_number").val();             
                        var reqtype = $("input[name=material_type]:checked").val();

                        var data = localStorage.getItem("matrlIds");
                     
                        //var chkoption = $('input[name="chkoption"]:checked').val();
                     
                    /* $.ajax({
                     
                           url:"bind_req_mnl_matrl.php",
                     
                           data:{prjj_id:prj,ptype:prjtype,chkoption:chkoption},
                     
                           type:'POST',
                     
                           success:function(response) {
                     
                             var resp = $.trim(response);
                     
                             $("#choose_mat"+y).html(resp);
                     
                             $("#choose_mat"+y).selectize({
                     
                             sortField: 'text'
                     
                         });
                     
                       y++;
                     
                     }
                     
                     });*/

                        if(reqtype=='1'){
                            $.ajax({
                              url: "get_mtrls_rr.php",
                              data: {p_id: prj,ptype:prjtype,subprj :subprj},
                              type: 'POST',
                              success: function(response) {  
                                var resp = $.trim(response);
                                $("#choose_mat" + y).html(resp);
                                $("#choose_mat" + y).selectize({
                                  sortField: 'text'
                                });
                                y++;
                              }
                            });
                          }else if(reqtype=='0'){
                           $.ajax({
                              url: "get_mtrls_rr.php",
                              data: {prp_id: prj,prptype:prjtype,prno :prno,subprj :subprj},
                              type: 'POST',
                              success: function(response) {  
                                var resp = $.trim(response);
                                $("#choose_mat" + y).html(resp);
                                $("#choose_mat" + y).selectize({
                                  sortField: 'text'
                                });
                                y++;
                              }
                            });

                          } else{
                               $.ajax({
                                 url: "bind_req_mnl_matrl.php",
                                 data: {prjj_id: prj,ptype:prjtype,subprj :subprj},
                                 type: 'POST',
                                 
                                success: function(response) { 
                                    var resp = $.trim(response);
                                    
                                        $("#choose_mat" + y).html(resp);
                                        
                                                        
                                        $("#choose_mat" + y).selectize({
                                            sortField: 'text'
                                        });
                                   
                                }                              
                             });
                           }
                     
                             $('#nw_tbl > tbody:last-child').append(
                     
                     
                     
                               '<tr>'// need to change closing tag to an opening `<tr>` tag.
                     
                              
                     
                               +'<td style="20em;"> <select name="choose_mat[]" id="choose_mat'+x+'" data-id="'+x+'" class="form-control" onchange="setmatvalue(this,'+x+');"><option value="">--Select--</option></select></td>'
                     
                               +'<td><input type="text" name="hsn[]" id="hsn'+x+'" placeholder="HSN" data-id="'+x+'" class="form-control" value="" readonly> </td>'
                     
                               +'<td> <input type="text" name="uom[]" id="uom'+x+'" placeholder="UOM" data-id="'+x+'" autocomplete="off" readonly class="form-control" value=""></td>'
                     
                               +'<td> <textarea name="spec[]" id="spec'+x+'" placeholder="Specification" data-id="'+x+'" autocomplete="off"  class="form-control"></textarea></td>'
                     
                               +'<td> <input type="text" name="qty[]" id="qty" placeholder="QTY" autocomplete="off" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" required="" class="form-control" value="" ></td>'
                     
                               
                     
                               +'<td> <button type="button" class="btn btn-danger btn-xs" id="rmv"><strong>X</strong></button></td>'
                     
                               +'</tr>');
                     
                                                          
                     
                         x++;  
                     
                      $("#choose_mat"+z).change(function() { 
                     
                     
                     
                       var dataId = $(this).attr("data-id");
                     
                                  
                     
                                   var mtrl = $("#choose_mat"+dataId).val();
                     
                                  
                     
                                     $.ajax({
                     
                                       url:"get_mtrls_rr.php",
                     
                                       data:{mtrlId:mtrl,ptype:prjtype},
                     
                                       type:'POST',
                     
                                       success:function(response) {
                     
                                         var resp = JSON.parse(response);                     
                     
                                         $("#uom"+dataId).val(resp['uom']);
                     
                                         $("#hsn"+dataId).val(resp['hsn']);
                     
                                       }
                     
                                     });
                                     var selectedOptions = $('select option:selected');
                                        $('select option').removeAttr('disabled');
                                        
                                    selectedOptions.each(function() {
                                         var value = this.value;
                                         if (value !== ''){           
                                         var id = $(this).parent('select[name*="choose_mat"]').prop('id');
                                     var options = $('select[name*="choose_mat"]:not(#' + id + ') option[value=' + value + ']');
                                         options.css('display', 'none');
                                         }
                               }); 
                     
                                    }); 
                     
                        z++;
                     
                        });
                     
                      
                     
                         $("#nw_tbl").on("click", "#rmv", function() {
                     
                      $(this).closest("tr").remove();
                     
                     
                     
                     });
                     
                     
                     
                        });
                     
                       
                     
                       $("#prj_id").change(function(){                     
                       
                     
                                         $('#hsn').val('');
                     
                                          $('#uom').val('');


            
             var prj = $(this).val();
             var prjtype = $('#prj_type').val();
             if (prjtype != "") {
               $.ajax({
                 url: "get_mtrls_rr.php",
                 data: {
                   prj_type: prjtype,
                   prj: prj
                 },
                 type: 'POST',
                 success: function(response) {
                   var resp = $.trim(response);
                   $("#sub_prjct").html(resp);
                   
                   $('#choose_mat').closest('tr').nextAll('tr').remove();
                   $('#choose_mat').selectize()[0].selectize.destroy();
                   $('#choose_mat').html('');
                    $('#sub_prjct').select2();
                 }
               });
             }


                     
                        });

                       $("#sub_prjct").change(function() {
                         $('#hsn').val('');
                     
                         $('#uom').val('');
                         var prjid = $("#prj_id").val();
                         var prjtype = $("#prj_type").val();
                          var subprj = $(this).val();
                         if (prjid != "") {
                           $.ajax({
                             url: "get_mtrls_rr.php",
                             data: {
                               prjid: prjid,
                               prptype: prjtype,
                               subprj :subprj
                             },
                             type: 'POST',
                             success: function(response) {
                               var resp = $.trim(response);
                               $("#pr_number").html(resp);
                               $('#choose_mat').closest('tr').nextAll('tr').remove();
                               $('#choose_mat').selectize()[0].selectize.destroy();
                               $('#choose_mat').html('');
                             }
                           });
                         }
                       });

                       $("#sub_prjct").change(function() {
                         $('#hsn').val('');
                     
                         $('#uom').val('');
                         $('#choose_mat').closest('tr').nextAll('tr').remove();
                         $('#choose_mat').selectize()[0].selectize.destroy();
                         $('#choose_mat').html('');
                         
                         var prj = $('#prj_id').val();
                         var prjtype = $('#prj_type').val();
                         var subprj = $(this).val();
                         if (prj != "") {
                           $.ajax({
                             url: "get_mtrls_rr.php",
                             data: {
                               p_id: prj,
                               ptype: prjtype,
                               subprj :subprj,
                             },
                             type: 'POST',
                             beforeSend: function() {    
                                 $("#bind_mtrl").html('<h5 style="color:darkred;text-shadow: 20px;">Loading... Please Wait...</h5>');
                                 
                              },
                             success: function(response) {
                               var resp = $.trim(response);
                               if(resp==0){
                     
                                 $("#bind_mtrl").html('<div class="col-lg-12"><h4 style="color:darkred;text-shadow: 20px;">NO MATERIALS FOUND</h4></div>');
                              
                               } else {
                                  
                                  $("#choose_mat").html(resp);
                                  $("#bind_mtrl").html('');
                                  
                                  $("#choose_mat").selectize({
                                    sortField: 'text'
                                  });
                               }
                             }
                           });
                         }
           });
           
           
           
           $("#pr_number").change(function() {
             $('#lpp_amnt').val('');
             $('#uom').val('');
             $('#choose_mat').closest('tr').nextAll('tr').remove();
             $('#choose_mat').selectize()[0].selectize.destroy();
             $('#choose_mat').html('');             
             var prj = $('#prj_id').val();
             var prjtype = $('#prj_type').val();
             var prno = $(this).val();
             var subprj = $("#sub_prjct").val();
             if (prj != "") {
               $.ajax({
                 url: "get_mtrls_rr.php",
                 data: {
                   prp_id: prj,
                   prptype: prjtype,
                   prno :prno,
                   subprj :subprj
                 },
                 type: 'POST',
                 beforeSend: function() {    
                     $("#bind_mtrl").html('<h5 style="color:darkred;text-shadow: 20px;">Loading... Please Wait...</h5>');
                     
                  },
                 success: function(response) { 
                   var resp = $.trim(response);
                   
                   if(resp==0){
                    
                        $("#bind_mtrl").html('<div class="col-lg-12"><h4 style="color:darkred;text-shadow: 20px;">NO MATERIALS FOUND</h4></div>');
                     
                      } else {
                          
                            $("#choose_mat").html(resp);
                            $("#bind_mtrl").html('');
                            
                            $("#choose_mat").selectize({
                              sortField: 'text'
                            });
                         }
                 }
               });
             }
           });
                     
                         
                     
                     /*$("#prj_id").change(function(){
                     
                     $('input[name="chkoption"]').click(function () {
                     
                     $('#choose_mat').selectize()[0].selectize.destroy();
                     
                     
                     
                     
                     
                     $('#choose_mat').closest('tr').nextAll('tr').remove();
                     
                                         $('#choose_mat').find('option').remove();
                     
                                          $('#hsn').val('');
                     
                                          $('#uom').val('');
                     
                     var prj = $('#prj_id').val();
                     
                     var chkoption = $(this).val();
                     
                     var prjtype = $('#prj_type').val();
                     
                     
                     
                     if(prj != ''){
                     
                     
                     
                     $.ajax({
                     
                      
                     
                      url:"bind_req_mnl_matrl.php",
                     
                      data:{prjj_id:prj,ptype:prjtype,chkoption:chkoption},
                     
                      type:"POST",
                     
                      beforeSend: function() {    
                     
                               $("#bind_mtrl").html('<h5 style="color:darkred;text-shadow: 20px;">Loading... Please Wait...</h5>');
                     
                               
                     
                           },
                     
                     
                     
                      success:function(response){
                     
                     
                     
                       var resp = $.trim(response);    
                     
                       if(resp==0){
                     
                        $("#bind_mtrl").html('<div class="col-lg-12"><h4 style="color:darkred;text-shadow: 20px;">NO MATERIALS FOUND</h4></div>');
                     
                      } else {
                     
                        $("#choose_mat").html(resp);
                     
                        $("#bind_mtrl").html('');
                     
                         $("#choose_mat").selectize({
                     
                             sortField: 'text'
                     
                         });
                     
                      }
                     
                      }
                     
                     
                     
                     
                     
                     })
                     
                     
                     
                     }
                     
                     else{
                     
                     $("#bind_mtrl").html('');
                     
                     }
                     
                     
                     
                     })*/
                     
                     
                     
                     })
                     
                  </script>
                 
                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <label>&nbsp;</label>
                         <fieldset class="form-group">
                            <div class="checkbox-inline p-0">
                               <label class="form-check-label">
                               <input type="radio" checked class="form-check-input" name="material_type" value="1" onClick="material();"> General
                               </label>
                            </div>
                            <div class="checkbox-inline p-0">
                               <label class="form-check-label">
                               <input type="radio" class="form-check-input" name="material_type" value="0" onClick="material();"> PR Wise
                               </label>
                            </div>
                            <div class="checkbox-inline p-0">
                               <label class="form-check-label">
                               <input type="radio" class="form-check-input" name="material_type" value="2" onClick="material();"> Additional
                               </label>
                            </div>
                         </fieldset>
                      </div>
                      
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" style="display:none;" id="prdetails">
                         <div class="form-group">
                            <label for="prdetails">PR Number</label>
                            <select name="pr_number" id="pr_number" class="form-control select2">
                              
                               <?php
                                  if (!isset($_GET['id'])) { ?>
                               <option value="">Select PR Number</option>
                               <?php
                                  } ?>
                            </select>
                         </div>
                      </div>
                     
               </div>
              
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="bind_mtrl"></div>
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="table-responsive" style="overflow:visible;">
                     <table class="table table-bordered" id="nw_tbl">
                        <thead>
                           <tr class="bg-dark">
                              <th> 
                                 Materials
                              </th>
                              <th>HSN</th>
                              <th>UOM</th>
                              <th>Specification</th>
                              <th>Quantity</th>
                              <th></th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td style="width: 20em;">
                                 <select name="choose_mat[]" id="choose_mat" class="form-control" onchange="setmatvalue(this);">
                                    <option value="">--Select--</option>
                                 </select>
                              </td>
                              <td>
                                 <input type="text" name="hsn[]" id="hsn" class="form-control" value="" readonly placeholder="HSN" autocomplete="off"> 
                              </td>
                              <td>
                               <input type="text" name="uom[]" id="uom" placeholder="UOM" autocomplete="off" readonly class="form-control" value="">
                            </td>
                              <td> 
                                 <textarea name="spec[]" id="spec" placeholder="Specification" autocomplete="off" class="form-control"></textarea>
                              </td>
                              <td> 
                                 <input type="text" name="qty[]" id="qty" placeholder="QTY" autocomplete="off" required="" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"class="form-control" value="">
                              </td>
                              <td>
                                 <button type="button" class="btn btn-primary btn-xs" id="add_mtrl"><strong>+</strong></button>
                              </td>
                           </tr>

                          
                           </tr>
                           <script>
                              $(document).ready(function() {
                                    var prjtype = $('#prj_type').val();
                              
                                  $("#choose_mat").change(function() { //alert("HELLO");
                              
                                  var mtrl = $(this).val();
                              
                                  if(mtrl != "") {
                              
                                    $.ajax({
                              
                                      url:"get_mtrls_rr.php",
                              
                                      data:{mtrlId:mtrl,ptype:prjtype},                    
                              
                                      type:'POST',                    
                              
                                      success:function(response) {
                              
                                        var resp = JSON.parse(response);                      
                              
                                        $("#uom").val(resp['uom']);
                              
                                         $("#hsn").val(resp['hsn']);

                                      }
                              
                                    });
                              
                                  }
                              
                              
                              
                              });
                              
                              
                              
                              });
                              
                           </script>
                        </tbody>
                     </table>
                  </div>
               </div>
               </fieldset>

               <!--<fieldset>
                  <div class="addSupplier">
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="supl_mail">Supplier Mail Id</label>
                              <input type="email" name="supl_mail[]" id="supl_mail" class="form-control" value="" placeholder="Supplier Mail Id" autocomplete="off">
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="cc_mail_id">CC</label>
                              <input type="email" name="cc_mail_id[]" id="cc_mail_id" class="form-control" value="" placeholder="CC" autocomplete="off">
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="bcc_mail_id">BCC</label>
                              <input type="email" name="bcc_mail_id[]" id="bcc_mail_id" class="form-control" value="" placeholder="BCC" autocomplete="off">
                           </div>
                        </div>
                        <div class="col-lg-1 col-md-1 col-sm-6 col-xs-12">
                           <button id="addrem" class="addv btn btn-primary btn-xs mb-1 mt-3">+</button>
                        </div>
                        
                     </div>
                  </div>
               </fieldset>-->
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <input type="submit" name="mnlrfqsbmt" id="mnlrfqsbmt" value="SEND LINK" class="btn btn-success mb-2 pull-right">
               </div>
                 <?php 

        if(isset($sql1)) {?>
                <div class="col-lg-12">



          <p>If mail is not deliverd please share this link : http://erpsurya.co.in/basic/purchase/panel/rfq_quote_mnl.php?rfq_no=<?php echo $rfq_no;?>&unique_id=<?php echo $unique_id;?></p>



        </div>
                       <?php }

?>
            </form>
         </div>
      </div>
   </section>
</div>
<?php require_once('../../new_footer.php'); ?>