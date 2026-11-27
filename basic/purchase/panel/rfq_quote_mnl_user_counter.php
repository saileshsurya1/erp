<?php
   error_reporting(E_ALL);
   require_once ('../../config.php');
   session_start();
   $prsn_id = $_SESSION['ERP_SESS_ID'];
   ?>
<?php
   if (isset($_POST['quotesbmt'])) // Add query
   {
       $rfq_no = $_POST['rfq_no'];
       $res_qry = mysqli_query($con, "SELECT `apprval_flag` FROM `prj_cs_approval` WHERE `rfq_no` = '$rfq_no' AND `status` = '1';");
       $fet_res = mysqli_fetch_object($res_qry);
       $cnt_res = mysqli_num_rows($res_qry);
       $fet_res1 = 1;
       if ($cnt_res > 0) {
           $res_qry1 = mysqli_query($con, "SELECT `apprval_flag` FROM `prj_cs_approval` WHERE `rfq_no` = '$rfq_no' AND `status` = '1';");
           $cnt_res1 = mysqli_fetch_object($res_qry1);
           $fet_res1 = $cnt_res1->apprval_flag;
       }
       if ($cnt_res == 0 || $fet_res1 == 0) {
           $last_id_qry = mysqli_query($con, "SELECT `quote_no` FROM `prj_cs_quotation` order by `id` DESC limit 1;");
           $count = mysqli_num_rows($last_id_qry);
           if ($count >= 1) {
               $get_last_id = mysqli_fetch_object($last_id_qry);
               $quote_no = $get_last_id->quote_no + 1;
           } else {
               $quote_no = 1;
           }
           $rfq_no = $_POST['rfq_no'];
           $prj_id = $_POST['prj_id'];
           $project_contact = $_POST['project_contact'];
           $phone_no = $_POST['phone_no'];
           $supl_name = addslashes($_POST['supl_name']);
           $supl_address = addslashes($_POST['supl_address']);
           $supl_gst = $_POST['supl_gst'];
           $supl_mail = $_POST['supl_mail'];
           $supl_contact = $_POST['supl_contact'];
           $transport = $_POST['transport'];
           $transport_rate = $_POST['transport_rate'];
           $transport_gst_rate = $_POST['transport_gst_rate'];
           $transport_amount = $_POST['transport_amount'];
           $transport_gst_amount = $_POST['transport_gst_amount'];
           $transport_total = $_POST['transport_total'];
           $inspection = $_POST['inspection'];
           $inspection_rate = $_POST['inspection_rate'];
           $inspection_gst_rate = $_POST['inspection_gst_rate'];
           $inspection_amount = $_POST['inspection_amount'];
           $inspection_gst_amount = $_POST['inspection_gst_amount'];
           $inspection_total = $_POST['inspection_total'];
           $total_sum_amount = $_POST['total_sum_amount'];
           $total_sum_gst = $_POST['total_sum_gst'];
           $total_sum_all = $_POST['total_sum_all'];
           $warranty = $_POST['warranty'];
           $warranty_days = $_POST['warranty_days'];
           $other_terms = addslashes($_POST['other_terms']);
           $delivery_schedule = addslashes($_POST['delivery_schedule']);
           $created_on = date('Y-m-d H:i:s');
           $random = date('Ymdhis');
           $ipaddress = $_SERVER['REMOTE_ADDR'];
           $attachment = $_FILES['quote_attach']['name'];
           $result1 = "SELECT `ptype_org` `prj_project` WHERE `id`='$prj_id'";
           $qry1 = mysqli_query($con,$result1);
           $org = $qry1->ptype_org;
           if ($org == '') {
               $org = 0;
           }
           if ($attachment) {
               $ext = pathinfo($_FILES['quote_attach']['name'], PATHINFO_EXTENSION);
               $pic_name = time() . rand(1000, 9999) . '.' . $ext;
               $upl = move_uploaded_file($_FILES["quote_attach"]["tmp_name"], 'uploads/quote_document/' . $pic_name);
           } else {
               $pic_name = '';
           }
           $query = "INSERT INTO `prj_cs_quotation`(`unique_id`, `po_type`, `quote_no`, `rfq_no`, `prj_id`,`org_id`,`gst_no`, `project_contact`, `phone_no`,`mail_id`,`supl_name`, `supl_address`, `supl_gst`, `supl_mail`, `supl_contact`, `transport`, `transport_rate`, `transport_gst_rate`, `transport_amount`, `transport_gst_amount`, `transport_total`, `inspection`, `inspection_rate`, `inspection_gst_rate`, `inspection_amount`, `inspection_gst_amount`, `inspection_total`, `total_sum_amount`, `total_sum_gst`, `total_sum_all`, `warranty`, `warranty_days`,`billing_address_name`,`billing_address`,`shipping_address_name`,`shipping_address`, `other_terms`, `delivery_schedule`, `quote_attach`, `ipaddress`, `created_on`, `status`) VALUES ('$random', 'po_order', '$quote_no', '$rfq_no', '$prj_id','$org','', '$project_contact', '$phone_no','', '$supl_name', '$supl_address', '$supl_gst', '$supl_mail', '$supl_contact', '$transport', '$transport_rate', '$transport_gst_rate', '$transport_amount', '$transport_gst_amount', '$transport_total', '$inspection', '$inspection_rate', '$inspection_gst_rate', '$inspection_amount', '$inspection_gst_amount', '$inspection_total', '$total_sum_amount', '$total_sum_gst', '$total_sum_all', '$warranty', '$warranty_days','','','','', '$other_terms', '$delivery_schedule', '$pic_name', '$ipaddress', '$created_on', '1')";
           $sql = mysqli_query($con, $query);
           $last_id = mysqli_insert_id($con);
           if ($sql) {
               $query_nw = mysqli_query($con, "INSERT INTO `prj_cs_quotation_original`(`unique_id`, `po_type`, `quote_no`, `rfq_no`, `prj_id`,`org_id`,`gst_no`, `project_contact`, `phone_no`,`mail_id`,`supl_name`, `supl_address`, `supl_gst`, `supl_mail`, `supl_contact`, `transport`, `transport_rate`, `transport_gst_rate`, `transport_amount`, `transport_gst_amount`, `transport_total`, `inspection`, `inspection_rate`, `inspection_gst_rate`, `inspection_amount`, `inspection_gst_amount`, `inspection_total`, `total_sum_amount`, `total_sum_gst`, `total_sum_all`, `warranty`, `warranty_days`,`billing_address_name`,`billing_address`,`shipping_address_name`,`shipping_address`, `other_terms`, `delivery_schedule`, `quote_attach`, `ipaddress`, `created_on`, `status`) VALUES ('$random', 'po_order', '$quote_no', '$rfq_no', '$prj_id','$org','', '$project_contact', '$phone_no','', '$supl_name', '$supl_address', '$supl_gst', '$supl_mail', '$supl_contact', '$transport', '$transport_rate', '$transport_gst_rate', '$transport_amount', '$transport_gst_amount', '$transport_total', '$inspection', '$inspection_rate', '$inspection_gst_rate', '$inspection_amount', '$inspection_gst_amount', '$inspection_total', '$total_sum_amount', '$total_sum_gst', '$total_sum_all', '$warranty', '$warranty_days','','','','', '$other_terms', '$delivery_schedule', '$pic_name', '$ipaddress', '$created_on', '1')");
               $mat_id = 0;
               $mat_id = count($_POST['matid']);
               for ($i = 0;$i < $mat_id;$i++) {
                   $matid = $_POST['matid'][$i];
                   $specs = addslashes($_POST['specs'][$i]);
                   $hsn_code = $_POST['hsn_code'][$i];
                   $qty = $_POST['qty'][$i];
                   $rate = $_POST['rate'][$i];
                   $gst_rate = $_POST['gst_rate'][$i];
                   $amount = $_POST['amount'][$i];
                   $gst_amount = $_POST['gst_amount'][$i];
                   $total_amount = $_POST['total_amount'][$i];
                   $result = mysqli_query($con, "SELECT `id` FROM `prj_cs_quotation_material` WHERE `status`='1' AND `unique_id`=" . $random . " AND `matid` = '" . $matid . "'");
                   $cnt1 = mysqli_num_rows($result);
                   if ($cnt1 == 0) {
                       $new_query = "INSERT INTO `prj_cs_quotation_material` (`matid`, `specs`, `hsn_code`,`uom`, `qty`, `rate`, `gst_rate`, `amount`, `gst_amount`, `total_amount`, `unique_id`, `status`) VALUES ('$matid' , '$specs', '$hsn_code','', '$qty', '$rate', '$gst_rate', '$amount', '$gst_amount', '$total_amount', '$random', '1')";
                       $new_sql = mysqli_query($con, $new_query);
                       $new_query_org = mysqli_query($con, "INSERT INTO `prj_cs_quotation_material_original` (`matid`, `specs`, `hsn_code`,`uom`, `qty`, `rate`, `gst_rate`, `amount`, `gst_amount`, `total_amount`, `unique_id`, `status`) VALUES ('$matid' , '$specs', '$hsn_code','', '$qty', '$rate', '$gst_rate', '$amount', '$gst_amount', '$total_amount', '$random', '1')");
                   $new_query_updt = "INSERT INTO `prj_quotation_counter_update` (`supp_name`,`material_id`, `user_rate`, `customer_rate`, `gst`, `amount`, `gst_amt`, `ttl_amt`,`type`,`unique_id`, `status`,`created_by`) VALUES ('$supl_name','$matid' ,'0','$rate', '$gst_rate', '$amount', '$gst_amount', '$total_amount','Supplier', '$random', '1','Supplier')";
                        $new_sql_updt = mysqli_query($con, $new_query_updt);
                       
                   }
               }
               $pay = count($_POST['pay_terms']);
               for ($j = 0;$j < $pay;$j++) {
                   $pay_terms = $_POST['pay_terms'][$j];
                   $new_query_pay = "INSERT INTO `prj_cs_quotation_payterm` (`pay_terms`, `unique_id`, `status`) VALUES ('$pay_terms' , '$random', '1')";
                   $new_sql_pay = mysqli_query($con, $new_query_pay);
                   $new_query_pay_org = mysqli_query($con, "INSERT INTO `prj_cs_quotation_payterm_original` (`pay_terms`, `unique_id`, `status`) VALUES ('$pay_terms' , '$random', '1')");
               }
           }
           if ($sql) {
               //include_once('purchseqtcn.php');
               require_once ('rfq_comp.php');
               $msg = "Your Quotation Submitted Successfully.";
           } else {
               $msg = "Your Quotation Already Submitted.";
           }
       }
   }
   ?>
<?php
   if (isset($_POST['upquotesbmt'])) {
       $id = $_GET['id'];
       $supl_name = addslashes($_POST['supl_name']);
       $supl_address = addslashes($_POST['supl_address']);
       $supl_gst = $_POST['supl_gst'];
       $supl_mail = $_POST['supl_mail'];
       $supl_contact = $_POST['supl_contact'];
       $transport = $_POST['transport'];
       $transport_rate = $_POST['transport_rate'];
       $transport_gst_rate = $_POST['transport_gst_rate'];
       $transport_amount = $_POST['transport_amount'];
       $transport_gst_amount = $_POST['transport_gst_amount'];
       $transport_total = $_POST['transport_total'];
       $inspection = $_POST['inspection'];
       $inspection_rate = $_POST['inspection_rate'];
       $inspection_gst_rate = $_POST['inspection_gst_rate'];
       $inspection_amount = $_POST['inspection_amount'];
       $inspection_gst_amount = $_POST['inspection_gst_amount'];
       $inspection_total = $_POST['inspection_total'];
       $total_sum_amount = $_POST['total_sum_amount'];
       $total_sum_gst = $_POST['total_sum_gst'];
       $total_sum_all = $_POST['total_sum_all'];
       $warranty = $_POST['warranty'];
       $warranty_days = $_POST['warranty_days'];
       $other_terms = addslashes($_POST['other_terms']);
       $delivery_schedule = addslashes($_POST['delivery_schedule']);
       $attachment = $_FILES['quote_attach']['name'];
       if ($attachment) {
           $ext = pathinfo($_FILES['quote_attach']['name'], PATHINFO_EXTENSION);
           $pic_name = time() . rand(1000, 9999) . '.' . $ext;
           $upl = move_uploaded_file($_FILES["quote_attach"]["tmp_name"], 'uploads/quote_document/' . $pic_name);
           $upsql1 = mysqli_query($con, "UPDATE `prj_cs_quotation` SET `quote_attach`='$pic_name' WHERE `id`=" . $id);
       }
        if($prsn_id==''){
        $upqry = "UPDATE `prj_cs_quotation` SET `supl_name`='$supl_name',`supl_address`='$supl_address',`supl_gst`='$supl_gst',`supl_mail`='$supl_mail',`supl_contact`='$supl_contact',`transport`='$transport',`transport_rate`='$transport_rate',`transport_gst_rate`='$transport_gst_rate',`transport_amount`='$transport_amount',`transport_gst_amount`='$transport_gst_amount',`transport_total`='$transport_total',`inspection`='$inspection',`inspection_rate`='$inspection_rate',`inspection_gst_rate`='$inspection_gst_rate',`inspection_amount`='$inspection_amount',`inspection_gst_amount`='$inspection_gst_amount',`inspection_total`='$inspection_total',`total_sum_amount`='$total_sum_amount',`total_sum_gst`='$total_sum_gst',`total_sum_all`='$total_sum_all',`warranty`='$warranty',`warranty_days`='$warranty_days',`other_terms`='$other_terms',`delivery_schedule`='$delivery_schedule' WHERE `id`=" . $id;
       $upsql = mysqli_query($con, $upqry);
        }

           //$deleteqry1 = mysqli_query($con, "DELETE from `prj_cs_quotation_material` where `unique_id`='$_POST[unique_id]'");
           // $deleteqry2 =mysqli_query($con , "DELETE from `prj_quotation_pr_no` where `unique_id`='$_POST[unique_id]'");
           $deleteqry3 = mysqli_query($con, "DELETE from `prj_cs_quotation_payterm` where `unique_id`='$_POST[unique_id]'");
           $mat_id = count($_POST['matid']);
           for ($i = 0;$i < $mat_id;$i++) {
               $unique_id = $_POST['unique_id'];
               $matid = $_POST['matid'][$i];
               $specs = $_POST['specs'][$i];
               $hsn_code = $_POST['hsn_code'][$i];
               $qty = $_POST['qty'][$i];
               $rate = $_POST['rate'][$i];
               $supplier_rate = $_POST['supplier_rate'][$i];
               $negotiation_rate = $_POST['negotiation_rate'][$i];
               $gst_rate = $_POST['gst_rate'][$i];
               $amount = $_POST['amount'][$i];
               $gst_amount = $_POST['gst_amount'][$i];
               $total_amount = $_POST['total_amount'][$i];
            //   $result = mysqli_query($con, "SELECT `id` FROM `prj_cs_quotation_material` WHERE `status`='1' AND `unique_id`=" . $unique_id . " AND `matid` = '" . $matid . "'");
            //   $cnt1 = mysqli_num_rows($result);
            //   if ($cnt1 == 0) {
                   if($prsn_id!=''){
                    //   $new_query = "INSERT INTO `prj_cs_quotation_material` (`matid`, `specs`, `hsn_code`,`uom`, `qty`, `rate`, `gst_rate`, `amount`, `gst_amount`, `total_amount`, `unique_id`, `status`) VALUES ('$matid' , '$specs', '$hsn_code','', '$qty', '$rate', '$gst_rate', '$amount', '$gst_amount', '$total_amount', '$unique_id', '1')";
                    //      $new_sql = mysqli_query($con, $new_query);
                         $new_query_updt = "INSERT INTO `prj_quotation_counter_update` (`supp_name`,`material_id`, `user_rate`, `customer_rate`, `gst`, `amount`, `gst_amt`, `ttl_amt`,`type`,`unique_id`, `status`,`created_by`) VALUES ('$supl_name','$matid' ,'$negotiation_rate','$supplier_rate', '$gst_rate', '$amount', '$gst_amount', '$total_amount','User', '$unique_id', '1','$prsn_id')";
                        $new_sql_updt = mysqli_query($con, $new_query_updt);
                   }else{
                       $new_query = "INSERT INTO `prj_cs_quotation_material` (`matid`, `specs`, `hsn_code`,`uom`, `qty`, `rate`, `gst_rate`, `amount`, `gst_amount`, `total_amount`, `unique_id`, `status`) VALUES ('$matid' , '$specs', '$hsn_code','', '$qty', '$supplier_rate', '$gst_rate', '$amount', '$gst_amount', '$total_amount', '$unique_id', '1')";
                        $new_sql = mysqli_query($con, $new_query);
                         $new_query_updt = "INSERT INTO `prj_quotation_counter_update` (`supp_name`,`material_id`, `user_rate`, `customer_rate`, `gst`, `amount`, `gst_amt`, `ttl_amt`,`type`,`unique_id`, `status`,`created_by`) VALUES ('$supl_name','$matid' ,'$negotiation_rate','$supplier_rate', '$gst_rate', '$amount', '$gst_amount', '$total_amount','Supplier', '$unique_id', '1','Supplier')";
                        $new_sql_updt = mysqli_query($con, $new_query_updt); 
                       
                   }
               //}
           }
           $pay = count($_POST['pay_terms']);
           for ($j = 0;$j < $pay;$j++) {
               $unique_id = $_POST['unique_id'];
               $pay_terms = $_POST['pay_terms'][$j];
               $new_query_pay = "INSERT INTO `prj_cs_quotation_payterm` (`pay_terms`, `unique_id`, `status`) VALUES ('$pay_terms' , '$unique_id', '1')";
               $new_sql_pay = mysqli_query($con, $new_query_pay);
           }
    //   if ($upsql) {
           require_once ('rfq_comp.php');
           $msg = "Your Quotation Updated Successfully.";
      // }
   }
   ?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Quotation: Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <link href="../../css/bootstrap.min.css" rel="stylesheet">
      <!-- MetisMenu CSS -->
      <link href="../../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../../css/timeline.css" rel="stylesheet">
      <!-- Custom CSS -->
      <link href="../../css/startmin.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
      <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet">
      <!-- jQuery -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
      <!-- DATETIMEPICKER CDNs -->
      <link rel="shortcut icon" href="images/favicon.png" />
      <script>
         // Form Validation
         
         $(document).ready(function(){
         
           
         
         $("#quotesbmt").click(function(){
         
         var supl_name = $("#supl_name").val();
         
         var supl_address = $("#supl_address").val();
         
         var supl_gst = $("#supl_gst").val();
         
         var supl_mail = $("#supl_mail").val();
         
         var supl_contact = $("#supl_contact").val();
         
         var phoneno = /^\d{10}$/;
         
         // Checking for Blank Fields.
         
         
         
         if( supl_name ==''){
         
         $('#supl_name').css("border","2px solid #ec1313");
         
         alert("Enter Name");
         
         $('#supl_name').focus();
         
         return false;
         
         }
         
         else if( supl_address ==''){
         
         $('#supl_name').css("border","1px solid #D3D3D3");
         
         
         
         $('#supl_address').css("border","2px solid #ec1313");
         
         alert("Enter Address");
         
         $('#supl_address').focus();
         
         return false;
         
         }
         
         
         
         else if( supl_gst ==''){
         
         $('#supl_name,#supl_address').css("border","1px solid #D3D3D3");
         
         
         
         $('#supl_gst').css("border","2px solid #ec1313");
         
         
         
         alert("Enter GST No");
         
         $('#supl_gst').focus();
         
         return false;
         
         }
         
         else if(supl_gst.length != 15) {
         
           alert("GST No must be exactly 15 characters");
         
           $('#supl_gst').focus();
         
           return false;
         
         }
         
         
         
         else if( supl_mail ==''){
         
         $('#supl_name,#supl_address,#supl_gst').css("border","1px solid #D3D3D3");
         
         
         
         $('#supl_mail').css("border","2px solid #ec1313");
         
         alert("Enter Mail Id");
         
         $('#supl_mail').focus();
         
         return false;
         
         }
         
         /*else if(supl_contact == '' || isNaN(supl_contact)){
         
         $('#supl_name,#supl_address,#supl_gst,#supl_mail').css("border","1px solid #D3D3D3");
         
         
         
         $('#supl_contact').css("border","2px solid #ec1313");
         
         alert("Enter Phone No");
         
         $('#supl_contact').focus();
         
         return false;
         
         }*/
         
         else if(supl_contact == ''){
         
         $('#supl_name,#supl_address,#supl_gst,#supl_mail').css("border","1px solid #D3D3D3");
         
         
         
         $('#supl_contact').css("border","2px solid #ec1313");
         
         alert("Enter Phone No");
         
         $('#supl_contact').focus();
         
         return false;
         
         }
         
         else if(!supl_contact.match(phoneno)){
         
         $('#supl_name,#supl_address,#supl_gst,#supl_mail').css("border","1px solid #D3D3D3");
         
         
         
         $('#supl_contact').css("border","2px solid #ec1313");
         
         alert("Only 10 digits allowed");
         
         $('#supl_contact').focus();
         
         return false;
         
         }
         
         else{
         
         return true;
         
         }
         
         
         
         });
         
         });
         
      </script>
      <script>
         $(document).ready(function() {
         
           var max_fields      = 10; //Maximum input boxes allowed
         
           var wrapper         = $(".addnew"); //Fields wrapper
         
           var add_button      = $(".addv"); //Add button ID
         
          
         
           var x = 1; //initlal text box count
         
           $(add_button).click(function(e){ //on add input button click
         
               e.preventDefault();
         
               if(x < max_fields){ //max input box allowed
         
                   x++; //text box increment
         
             
         
                  $(wrapper).append('<div class="col-lg-12 p-0" id="append"><table class="table table-bordered table-hover table-responsive" style="width: 85%;border:2px solid grey;"><tr><th>Pay Terms</th><td><select name="pay_terms[]" id="pay_terms" class="form-control" required><option value="">Select</option><option value="10%">10%</option><option value="20%">20%</option><option value="30%">30%</option><option value="40%">40%</option><option value="50%">50%</option><option value="60%">60%</option><option value="70%">70%</option><option value="80%">80%</option><option value="90%">90%</option><option value="100%">100%</option><option value="no_advance">No Advance</option></select></td></tr></table><button id="addrem" class="pull-right btn btn-danger btn-xs remove_field" style="margin-top: -54px;">X</button></div>');
         
           }else{
         
             alert('Maximum '+max_fields+' groups are allowed.');
         
           }
         
           });
         
          
         
           $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
         
               e.preventDefault(); 
         
           $(this).parent('#append').remove(); x--;
         
           });
         
         });
         
      </script>
      <script type="text/javascript">
         $(document).ready(function(){
          
            $("[id='transport']").click(function(){
          
              //alert(this.value);
          
              if($(this).val()=="Yes"){
          
                $("[id='displayform']").show();
          
              }
          
              else {
          
                $("[id='displayform']").hide();
          
                $("#transport_rate,#transport_gst_rate,#transport_amount,#transport_gst_amount,#transport_total").val("0");
          
              }
          
              });
         });
      </script>
      <script type="text/javascript">
         $(document).ready(function(){
         
           $("[id='inspection']").click(function(){
         
             //alert(this.value);
         
             if($(this).val()=="Yes"){
         
               $("[id='displaynewform']").show();
         
             }
         
             else {
         
               $("[id='displaynewform']").hide();
         
               $("#inspection_rate,#inspection_gst_rate,#inspection_amount,#inspection_gst_amount,#inspection_total").val("0");
         
             }
         
             });
         
         });
      </script>
      <script type="text/javascript">
         $(document).ready(function(){
          
            $("[id='warranty']").click(function(){
          
              //alert(this.value);
          
              if($(this).val()=="Yes"){
          
                $("[id='displaywarranty']").show();
          
              }
          
              else {
          
                $("[id='displaywarranty']").hide();
          
              }
          
              });
         });
      </script>
      <script>
         $(function () {
          
           $('#datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
          
         });
      </script>
      <script type="text/javascript">
         if(window.history.replaceState){
         
           history.replaceState(null, null, window.location.href);
         
         }
         
      </script>
      <style type="text/css">
         table td input.form-control {
         min-width: 142px !important;
         }
      </style>
   </head>
   <body>
      <div id="wrapper">
         <div class="container-fluid">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <h5 class="alert-success fw-bolder p-3 text-center">QUOTATION
                    <?php if (isset($_GET['id'])) { ?>
                  <span class="pull-right">                           
                           <a onclick='javascript:location.href="comparison_statement_rqst.php"'><i class="fa-duotone fa-square-left fa-lg"></i></a>
                        </span>
                        <?php
                  } ?>
                    </h5>
               </div>
               <!-- /.col-lg-12 -->
               
               
               
            </div>
            <div class="row">
               <!-- Body Starts Here --> 
               <?php
                  if (isset($msg)) {
                      echo '<strong class="text-success p-3">' . $msg . "</strong>";
                      echo "<br>";
                  }
                  ?>
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <form name="form" method="POST" class="forms-sample" enctype="multipart/form-data">
                     <fieldset>
                        <?php
                           if (!isset($_GET['id'])) {
                               $rfq_no = $_GET['rfq_no'];
                               $sql_fetchs = mysqli_query($con, "SELECT x.*,y.`pname`,z.`fullname`, a.`prj_type` as ptype FROM `prj_rfq` x,`prj_project` y,`mstr_emp` z,`mstr_rate_rqst_type` a WHERE x.`prjct_cntct_prsn_id` =z.`id` AND x.`prj_id`=y.`id` AND x.`prj_type`= a.`id` AND x.`rfq_no`='$rfq_no'");
                               $fetchs = mysqli_fetch_object($sql_fetchs); ?>
                        <legend>
                           <h5><b>RFQ Details info:-</b></h5>
                        </legend>
                       
                           <table class="table table-bordered table-hover">
                              <!-- <thead> -->
                              <tr>
                                 <th>RFQ No</th>
                                 <td>
                                    <?php echo $fetchs->rfq_no; ?>
                                    <input type="hidden" name="rfq_no" id="rfq_no" value="<?php echo $fetchs->rfq_no; ?>">
                                 </td>
                                 <th>RFQ Date</th>
                                 <td>
                                    <?php
                                       $dt = new DateTime($fetchs->created_on);
                                       echo $dt->format('d/m/Y');
                                       ?>
                                 </td>
                              </tr>
                              <!--  </thead> -->
                              <tr>
                                 <th>Project Type</th>
                                 <td>
                                    <?php echo $fetchs->ptype; ?>
                                 </td>
                                 <th>Project Name</th>
                                 <td>
                                    <?php echo $fetchs->pname; ?>
                                    <input type="hidden" name="prj_id" id="prj_id" value="<?php echo $fetchs->prj_id; ?>">
                                 </td>
                              </tr>
                              <tr>
                                 <th>Supply Location</th>
                                 <td colspan="3"><?php echo $fetchs->sup_loc; ?></td>
                              </tr>
                              <tr>
                                 <th>Project Contact</th>
                                 <td>
                                    <?php echo $fetchs->fullname; ?>
                                    <input type="hidden" name="project_contact" id="project_contact" value="<?php echo $fetchs->prjct_cntct_prsn_id; ?>">
                                 </td>
                                 <th>Phone No</th>
                                 <td>
                                    <?php echo $fetchs->prjct_conact_no; ?>
                                    <input type="hidden" name="phone_no" id="phone_no" value="<?php echo $fetchs->prjct_conact_no; ?>"> 
                                 </td>
                              </tr>
                              <tr>
                                 <th>Supplier Name</th>
                                 <td colspan="3">
                                    <input type="text" name="supl_name" id="supl_name" class="form-control" placeholder="Enter Name">
                                 </td>
                              </tr>
                              <tr>
                                 <th>Address</th>
                                 <td colspan="3">
                                    <textarea name="supl_address" id="supl_address" class="form-control" placeholder="Enter Address" style="resize: none;"></textarea>
                                 </td>
                              </tr>
                              <tr>
                                 <th>GST No</th>
                                 <td colspan="3">
                                    <input type="text" name="supl_gst" id="supl_gst" class="form-control" placeholder="Enter GST No">
                                 </td>
                              </tr>
                              <tr>
                                 <th>Mail Id</th>
                                 <td>
                                    <input type="email" name="supl_mail" id="supl_mail" class="form-control" placeholder="Enter Mail ID">
                                 </td>
                                 <th>Contact No</th>
                                 <td>
                                    <input type="text" name="supl_contact" id="supl_contact" class="form-control" placeholder="Enter Contact No">
                                 </td>
                              </tr>
                              </table>
                              <div class="table-responsive">
                               <table class="table table-bordered table-hover">
                              <tr>
                                 <th>Sl. No</th>
                                 <th>Materials</th>
                                 <th>Requested Specification</th>
                                 <th>Supplier Specification</th>
                                 <th>HSN Code</th>
                                 <th>Qty</th>
                                 <th>Rate</th>
                                 <th>GST Rate</th>
                                 <th>Amount</th>
                                 <th>GST Amount</th>
                                 <th>Total Amount</th>
                              </tr>
                              <?php
                                 $rfqid = $_GET['rfq_no'];
                                 $sql_fetchm = mysqli_query($con, "SELECT x.*,y.`material_name`, y.`uom` FROM `prj_item_req_all` x,`prj_material` y,`prj_rfq` z WHERE x.`unique_id`=z.`unique_id`  AND z.`rfq_no` = '$rfqid'  AND x.`material_id` =y.`id`");
                                 $j = 1;
                                 while ($show = mysqli_fetch_object($sql_fetchm)) {
                                 ?>
                              <tr>
                                 <td><?php echo $j; ?></td>
                                 <td>
                                    <?php echo $show->material_name; ?>
                                    <input type="hidden" name="matid[]" id="matid" value="<?php echo $show->material_id; ?>">
                                 </td>
                                 <td>
                                    <?php echo stripcslashes($show->spec); ?>
                                 </td>
                                 <td>
                                    <input type="text" name="specs[]" id="specs" class="form-control" placeholder="Enter Specification" autocomplete="off">
                                 </td>
                                 <td>
                                    <input type="text" name="hsn_code[]" id="hsn_code" class="form-control" placeholder="Enter HSN Code" autocomplete="off">
                                 </td>
                                 <td>
                                    <div class="input-group">
                                       <input type="text" name="qty[]" id="qty" class="form-control" placeholder="Enter Quantity" value="<?php echo $show->qty; ?>"  onkeyup="return getValuesNew();" required readonly>
                                       <span class="input-group-addon"><?php echo $show->uom; ?></span>
                                    </div>
                                 </td>
                                 <td>
                                    <div class="input-group">
                                       <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                       <input type="text" name="rate[]" id="rate" class="form-control" placeholder="Enter Rate"  onkeyup="return getValuesNew();" autocomplete="off" required>
                                    </div>
                                 </td>
                                 <td>
                                    <div class="input-group">
                                       <!-- <input type="text" name="gst_rate[]" id="gst_rate" class="form-control" placeholder="Enter GST Rate" autocomplete="off" onkeyup="return getValues()" required> -->
                                       <select class="form-control" name="gst_rate[]" id="gst_rate"  onchange="return getValuesNew();" required>
                                          <option value="">--Select--</option>
                                          <option value="0">0</option>
                                          <option value="5">5</option>
                                          <option value="12">12</option>
                                          <option value="18">18</option>
                                          <option value="28">28</option>
                                       </select>
                                    </div>
                                 </td>
                                 <td>
                                    <div class="input-group">
                                       <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                       <input type="text" name="amount[]" id="amount" class="form-control amount" placeholder="Enter Amount" readonly>
                                    </div>
                                 </td>
                                 <td>
                                    <div class="input-group">
                                       <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                       <input type="text" name="gst_amount[]" id="gst_amount" class="form-control gst_amount" placeholder="Enter GST Amount" readonly>
                                    </div>
                                 </td>
                                 <td>
                                    <div class="input-group">
                                       <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                       <input type="text" name="total_amount[]" id="total_amount" class="form-control total_amount" placeholder="Enter Total Amount" readonly>
                                    </div>
                                 </td>
                              </tr>
                              <?php $j++;
                                 } ?>
                              <tr>
                                 <th colspan="3">Transportation</th>
                                 <td colspan="1">
                                    <input type="radio" name="transport" id="transport" value="Yes"> Yes &nbsp; &nbsp;
                                    <input type="radio" name="transport" id="transport" value="No" checked> No
                                 </td>
                                 <td colspan="2"></td>
                                 <td>
                                    <div style="display: none;" id="displayform" class="input-group">
                                       <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                       <input type="text" name="transport_rate" value="0" id="transport_rate" class="form-control" placeholder="Enter Rate" onkeyup="return getValuesNew();">
                                    </div>
                                 </td>
                                 <td>
                                    <div style="display: none;" id="displayform" class="input-group">
                                       <input type="text" name="transport_gst_rate" value="0" id="transport_gst_rate" class="form-control" placeholder="Enter GST Rate" onkeyup="return getValuesNew();">
                                       <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                                    </div>
                                 </td>
                                 <td>
                                    <div style="display: none;" id="displayform" class="input-group">
                                       <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                       <input type="text" name="transport_amount" value="0" id="transport_amount" class="form-control" placeholder="Enter Amount" readonly>
                                    </div>
                                 </td>
                                 <td>
                                    <div style="display: none;" id="displayform" class="input-group">
                                       <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                       <input type="text" name="transport_gst_amount" value="0" id="transport_gst_amount" class="form-control" placeholder="Enter GST Amount" readonly>
                                    </div>
                                 </td>
                                 <td>
                                    <div style="display: none;" id="displayform" class="input-group">
                                       <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                       <input type="text" name="transport_total" value="0" id="transport_total" class="form-control" placeholder="Enter Total Amount" readonly>
                                    </div>
                                 </td>
                              </tr>
                              <tr>
                                 <th colspan="3">Inspection</th>
                                 <td colspan="1">
                                    <input type="radio" name="inspection" id="inspection" value="Yes"> Yes &nbsp; &nbsp;
                                    <input type="radio" name="inspection" id="inspection" value="No" checked> No
                                 </td>
                                 <td colspan="2"></td>
                                 <td>
                                    <div style="display: none;" id="displaynewform" class="input-group">
                                       <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                       <input type="text" name="inspection_rate" value="0" id="inspection_rate" class="form-control" placeholder="Enter Rate" onkeyup="return getValuesNew();">
                                    </div>
                                 </td>
                                 <td>
                                    <div style="display: none;" id="displaynewform" class="input-group">
                                       <input type="text" name="inspection_gst_rate" value="0" id="inspection_gst_rate" class="form-control" placeholder="Enter GST Rate" onkeyup="return getValuesNew();">
                                       <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                                    </div>
                                 </td>
                                 <td>
                                    <div style="display: none;" id="displaynewform" class="input-group">
                                       <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                       <input type="text" name="inspection_amount" value="0" id="inspection_amount" class="form-control" placeholder="Enter Amount" readonly>
                                    </div>
                                 </td>
                                 <td>
                                    <div style="display: none;" id="displaynewform" class="input-group">
                                       <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                       <input type="text" name="inspection_gst_amount" value="0" id="inspection_gst_amount" class="form-control" placeholder="Enter GST Amount" readonly>
                                    </div>
                                 </td>
                                 <td>
                                    <div style="display: none;" id="displaynewform" class="input-group">
                                       <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                       <input type="text" name="inspection_total" value="0" id="inspection_total" class="form-control" placeholder="Enter Total Amount" readonly>
                                    </div>
                                 </td>
                              </tr>
                              <tr>
                                 <td colspan="8"></td>
                                 <td>
                                    <div class="input-group">
                                       <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                       <input type="text" name="total_sum_amount" id="total_sum_amount" class="form-control" readonly>
                                    </div>
                                 </td>
                                 <td>
                                    <div class="input-group">
                                       <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                       <input type="text" name="total_sum_gst" id="total_sum_gst" class="form-control" readonly>
                                    </div>
                                 </td>
                                 <td>
                                    <div class="input-group">
                                       <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                       <input type="text" name="total_sum_all" id="total_sum_all" class="form-control" readonly>
                                    </div>
                                 </td>
                              </tr>
                          </table>
                      </div>
                              <table class="table table-bordered table-hover">
                              <tr>
                                 <th colspan="2">Warranty</th>
                                 <td colspan="2">
                                    <input type="radio" name="warranty" id="warranty" value="Yes"> Yes &nbsp; &nbsp;
                                    <input type="radio" name="warranty" id="warranty" value="No" checked> No
                                 </td>
                                 <td colspan="3">
                                    <div style="display: none;" id="displaywarranty" class="input-group">
                                       <input type="text" name="warranty_days" id="warranty_days" class="form-control" placeholder="Enter Warranty Period in No" >
                                       <span class="input-group-addon">Yrs</span>
                                    </div>
                                 </td>
                                 <th style="white-space: nowrap;">Quotation Attachment</th>
                                 <td colspan="4"><input type="file" name="quote_attach" class="form-control"  style="width:250px;"  /></td>
                              </tr>
                           </table>
                        </div>
                        <div class="clearfix"></div>
                        <div class="col-lg-6 col-md-12 col-sm-12 addnew">
                           <table class="table table-bordered table-hover" style="border: 2px solid grey;">
                              <tr>
                                 <th>Pay Terms</th>
                                 <td>
                                    <select name="pay_terms[]" id="pay_terms" class="form-control" required>
                                       <option value="">Select</option>
                                       <option value="10%">10%</option>
                                       <option value="20%">20%</option>
                                       <option value="30%">30%</option>
                                       <option value="40%">40%</option>
                                       <option value="50%">50%</option>
                                       <option value="60%">60%</option>
                                       <option value="70%">70%</option>
                                       <option value="80%">80%</option>
                                       <option value="90%">90%</option>
                                       <option value="100%">100%</option>
                                       <option value="no_advance">No Advance</option>
                                    </select>
                                 </td>
                                 <td>
                                    <button id="addrem" class="addv btn btn-primary btn-xs pull-right">+</button>
                                 </td>
                              </tr>
                           </table>
                        </div>
                        <div class="clearfix"></div>
                        <div class="table-responsive">
                           <table class="table table-bordered table-hover">
                              <tr>
                                 <th colspan="2">Other Terms</th>
                                 <td colspan="8">
                                    <textarea name="other_terms" id="other_terms" rows="5" class="form-control"></textarea>
                                 </td>
                              </tr>
                              <tr>
                                 <th colspan="2">Delivery Schedule</th>
                                 <td colspan="8">
                                    <input type="text" name="delivery_schedule" id="delivery_schedule" class="form-control">
                                 </td>
                              </tr>
                           </table>
                        </div>
                        <?php
                           } ?>
                        <!-- for update -->
                        <?php
                           if (isset($_GET['id'])) {
                               $id = $_GET['id'];
                               $ft_qry = mysqli_query($con, "SELECT x.*,y.`pname`,z.`sup_loc`,a.`fullname` FROM `prj_cs_quotation` x,`prj_project` y,`prj_rfq` z,`mstr_emp` a WHERE x.`project_contact` = a.`id` AND x.`rfq_no`=z.`rfq_no` AND x.`prj_id`=y.`id` AND x.`id`='$id'");
                               $fetch = mysqli_fetch_object($ft_qry);
                               $get_sup = mysqli_query($con,"SELECT 
                                                                CASE 
                                                                    WHEN supl_name REGEXP '^[0-9]+$' THEN pur_supplier.supplier_name 
                                                                    ELSE supl_name 
                                                                END AS getsup
                                                            FROM prj_cs_quotation
                                                            LEFT JOIN pur_supplier 
                                                                ON prj_cs_quotation.supl_name = pur_supplier.id
                                                            WHERE prj_cs_quotation.supl_name = '$fetch->supl_name'");
                
                                                            $getsupres =  mysqli_fetch_object($get_sup);
                           ?>
                        <table class="table table-bordered table-hover">
                           <tr>
                              <th>RFQ No</th>
                              <td>
                                 <?php echo $fetch->rfq_no; ?>
                                 <input type="hidden" name="rfq_no" id="rfq_no" value="<?php echo $fetch->rfq_no; ?>">
                              </td>
                              <th>RFQ Date</th>
                              <td>
                                 <?php
                                    $dt = new DateTime($fetch->created_on);
                                    echo $dt->format('Y-m-d');
                                    ?>
                              </td>
                           </tr>
                           <tr>
                              <th>Project Name</th>
                              <td colspan="3">
                                 <?php echo $fetch->pname; ?>
                                 <input type="hidden" name="prj_id" id="prj_id" value="<?php echo $fetch->prj_id; ?>">
                              </td>
                           </tr>
                           <tr>
                              <th>Supply Location</th>
                              <td colspan="3"><?php echo $fetch->sup_loc; ?></td>
                           </tr>
                           <tr>
                              <th>Project Contact</th>
                              <td>
                                 <?php echo $fetch->fullname; ?>
                                 <input type="hidden" name="project_contact" id="project_contact" value="<?php echo $fetch->project_contact; ?>">
                              </td>
                              <th>Phone No</th>
                              <td>
                                 <?php echo $fetch->phone_no; ?>
                                 <input type="hidden" name="phone_no" id="phone_no" value="<?php echo $fetch->phone_no; ?>"> 
                              </td>
                           </tr>
                           <tr>
                              <th>Supplier Name</th>
                              <td colspan="3">
                                 <input type="text" name="supl_name" id="supl_name" class="form-control" placeholder="Enter Name" value="<?php echo $getsupres->getsup; ?>" readonly>
                              </td>
                           </tr>
                           <tr>
                              <th>Address</th>
                              <td colspan="3">
                                 <textarea name="supl_address" id="supl_address" class="form-control" readonly placeholder="Enter Address" style="resize: none;"><?php echo $fetch->supl_address; ?></textarea>
                              </td>
                           </tr>
                           <tr>
                              <th>GST No</th>
                              <td colspan="3">
                                 <input type="text" name="supl_gst" id="supl_gst" class="form-control" placeholder="Enter GST No" value="<?php echo $fetch->supl_gst; ?>" readonly>
                              </td>
                           </tr>
                           <tr>
                              <th>Mail Id</th>
                              <td>
                                 <input type="email" name="supl_mail" id="supl_mail" class="form-control" placeholder="Enter Mail ID" value="<?php echo $fetch->supl_mail; ?>" readonly>
                              </td>
                              <th>Contact No</th>
                              <td>
                                 <input type="text" name="supl_contact" id="supl_contact" class="form-control" placeholder="Enter Contact No" value="<?php echo $fetch->supl_contact; ?>" readonly>
                                 <input type="hidden" name="unique_id" id="unique_id"  value="<?php echo $fetch->unique_id; ?>">
                              </td>
                           </tr>
                           
                       </table>
                       <div class="table-responsive">
                           <table class="table table-bordered table-hover">
                           <tr>
                              <th>Sl. No</th>
                              <th>Materials</th>
                              <th>Specification</th>
                              
                              <th>HSN Code</th>
                              <th>Qty</th>
                              <th>Supplier Rate</th>
                              <th>Negotiation Rate</th>
                              <th>GST Rate</th>
                              <th>Amount</th>
                              <th>GST Amount</th>
                              <th>Total Amount</th>
                           </tr>
                           <?php
                              $sql_fetchm = mysqli_query($con, "SELECT x.*,z.`material_name` FROM `prj_cs_quotation_material` x,`prj_cs_quotation` y,`prj_material` z WHERE x.`unique_id` = y.`unique_id` AND x.`matid`=z.`id` AND y.`id`='$id' ");
                              $j = 1;
                              while ($show = mysqli_fetch_object($sql_fetchm)) {
                              ?>
                           <tr>
                              <td><?php echo $j; ?></td>
                              <td>
                                 <?php echo $show->material_name; ?>
                                 <input type="hidden" name="matid[]" id="matid" value="<?php echo $show->matid; ?>">
                              </td>
                              <td>
                                 <input type="text" name="specs[]" id="specs" class="form-control" placeholder="Enter Specification" value="<?php echo $show->specs; ?>" autocomplete="off">
                              </td>
                              <td>
                                 <input type="text" name="hsn_code[]" id="hsn_code" class="form-control" placeholder="Enter HSN Code" value="<?php echo $show->hsn_code; ?>" autocomplete="off">
                              </td>
                              <td>
                                 <div class="input-group">
                                    <input type="text" name="qty[]" id="qty" class="form-control" placeholder="Enter Quantity" value="<?php echo $show->qty; ?>" required readonly>
                                    <span class="input-group-addon">Nos</span>
                                 </div>
                              </td>
                              <?php
                                  $getsupp=mysqli_query($con,"SELECT 
                                                                pq.unique_id, 
                                                                pq.created_on, 
                                                                pq.user_rate, 
                                                                pq.customer_rate
                                                            FROM 
                                                                prj_quotation_counter_update pq
                                                            LEFT JOIN 
                                                                prj_cs_quotation pcq 
                                                            ON 
                                                                pq.unique_id = pcq.unique_id
                                                            WHERE 
                                                                pq.material_id = '$show->matid' 
                                                                AND pcq.id = '$id'
                                                            ORDER BY 
                                                                pq.created_on DESC
                                                            LIMIT 1");

                                   $supp=mysqli_fetch_object($getsupp);         echo $supp->user_rate;                          
                                   
                                   ?>
                                   <td>
        <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="hidden" name="rate[]" value="<?php echo $show->rate; ?>">
            <input type="text" name="supplier_rate[]" class="form-control" 
                   value="<?php echo (mysqli_num_rows($getsupp) > 0) ? $supp->customer_rate : $show->rate; ?>" 
                   onkeyup="getValuesNew();" 
                   <?php echo ($prsn_id == '') ? '' : 'readonly'; ?>>
        </div>
    </td>
    <td>
        <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
            <input type="text" name="negotiation_rate[]" class="form-control" 
                   value="<?php echo (mysqli_num_rows($getsupp) > 0) ? $supp->user_rate : ''; ?>" 
                   onkeyup="getValuesNew();" 
                   <?php echo ($prsn_id != '') ? '' : 'readonly'; ?>>
        </div>
    </td>
                              <td>
                                 <div class="input-group">
                                    <select class="form-control" name="gst_rate[]" id="gst_rate" onchange="return getValuesNew();" required>
                                       <?php echo "<option value='" . $show->gst_rate . "'>" . $show->gst_rate . "</option>"; ?>
                                       <option value="">--Select--</option>
                                       <option value="0">0</option>
                                       <option value="5">5</option>
                                       <option value="12">12</option>
                                       <option value="18">18</option>
                                       <option value="28">28</option>
                                    </select>
                                 </div>
                              </td>
                              <td>
                                 <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="amount[]" id="amount" class="form-control amount" placeholder="Enter Amount" value="<?php echo $show->amount; ?>" readonly>
                                 </div>
                              </td>
                              <td>
                                 <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="gst_amount[]" id="gst_amount" class="form-control gst_amount" placeholder="Enter GST Amount" value="<?php echo $show->gst_amount; ?>" readonly>
                                 </div>
                              </td>
                              <td>
                                 <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="total_amount[]" id="total_amount" class="form-control total_amount" placeholder="Enter Total Amount" value="<?php echo $show->total_amount; ?>" readonly>
                                 </div>
                              </td>
                           </tr>
                           <?php $j++;
                              } ?>
                           <tr>
                              <?php $trns = $fetch->transport; ?>
                              <th colspan="3">Transportation</th>
                              <td colspan="2">
                                 <input type="radio" name="transport" id="transport" value="Yes" <?php echo ($trns == 'Yes') ? 'checked' : '' ?>> Yes &nbsp; &nbsp;
                                 <input type="radio" name="transport" id="transport" value="No" <?php echo ($trns == 'No') ? 'checked' : '' ?>> No
                              </td>
                              <td colspan="1"></td>
                              <?php //echo $fetchs->transport_rate;
                                 ?>
                              <?php
                                 if ($trns == 'Yes') {
                                 ?>
                              <td>
                                 <div id="displayform" class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="transport_rate" id="transport_rate" class="form-control" placeholder="Enter Rate" value="<?php echo $fetch->transport_rate; ?>" onkeyup="return getValuesNew();">
                                 </div>
                              </td>
                              <td>
                                 <div id="displayform" class="input-group">
                                    <input type="text" name="transport_gst_rate" value="<?php echo $fetch->transport_gst_rate; ?>" id="transport_gst_rate" class="form-control" placeholder="Enter GST Rate" onkeyup="return getValuesNew();">
                                    <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                                 </div>
                              </td>
                              <td>
                                 <div id="displayform" class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="transport_amount" value="<?php echo $fetch->transport_amount; ?>" id="transport_amount" class="form-control" placeholder="Enter Amount" readonly>
                                 </div>
                              </td>
                              <td>
                                 <div id="displayform" class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="transport_gst_amount" value="<?php echo $fetch->transport_gst_amount; ?>" id="transport_gst_amount" class="form-control" placeholder="Enter GST Amount" readonly>
                                 </div>
                              </td>
                              <td>
                                 <div id="displayform" class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="transport_total" value="<?php echo $fetch->transport_total; ?>" id="transport_total" class="form-control" placeholder="Enter Total Amount" readonly>
                                 </div>
                              </td>
                              <?php
                                 } else { ?>
                              <td>
                                 <div style="display: none;" id="displayform" class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="transport_rate" value="0" id="transport_rate" class="form-control" placeholder="Enter Rate" onkeyup="return getValuesNew();">
                                 </div>
                              </td>
                              <td>
                                 <div style="display: none;" id="displayform" class="input-group">
                                    <input type="text" name="transport_gst_rate" value="0" id="transport_gst_rate" class="form-control" placeholder="Enter GST Rate" onkeyup="return getValuesNew();">
                                    <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                                 </div>
                              </td>
                              <td>
                                 <div style="display: none;" id="displayform" class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="transport_amount" value="0" id="transport_amount" class="form-control" placeholder="Enter Amount" readonly>
                                 </div>
                              </td>
                              <td>
                                 <div style="display: none;" id="displayform" class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="transport_gst_amount" value="0" id="transport_gst_amount" class="form-control" placeholder="Enter GST Amount" readonly>
                                 </div>
                              </td>
                              <td>
                                 <div style="display: none;" id="displayform" class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="transport_total" value="0" id="transport_total" class="form-control" placeholder="Enter Total Amount" readonly>
                                 </div>
                              </td>
                              <?php
                                 } ?>
                           </tr>
                           <tr>
                              <?php $insp = $fetch->inspection; ?>
                              <th colspan="3">Inspection</th>
                              <td colspan="2">
                                 <input type="radio" name="inspection" id="inspection" value="Yes" <?php echo ($insp == 'Yes') ? 'checked' : '' ?>> Yes &nbsp; &nbsp;
                                 <input type="radio" name="inspection" id="inspection" value="No" <?php echo ($insp == 'No') ? 'checked' : '' ?>> No
                              </td>
                              <td colspan="1"></td>
                              <?php if ($insp == 'Yes') { ?>
                              <td>
                                 <div id="displaynewform" class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="inspection_rate" value="<?php echo $fetch->inspection_rate; ?>" id="inspection_rate" class="form-control" placeholder="Enter Rate" onkeyup="return getValuesNew();" >
                                 </div>
                              </td>
                              <td>
                                 <div id="displaynewform" class="input-group">
                                    <input type="text" name="inspection_gst_rate" value="<?php echo $fetch->inspection_gst_rate; ?>" id="inspection_gst_rate" class="form-control" placeholder="Enter GST Rate" onkeyup="return getValuesNew();">
                                    <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                                 </div>
                              </td>
                              <td>
                                 <div id="displaynewform" class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="inspection_amount" value="<?php echo $fetch->inspection_amount; ?>" id="inspection_amount" class="form-control" placeholder="Enter Amount" readonly>
                                 </div>
                              </td>
                              <td>
                                 <div id="displaynewform" class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="inspection_gst_amount" value="<?php echo $fetch->inspection_gst_amount; ?>" id="inspection_gst_amount" class="form-control" placeholder="Enter GST Amount" readonly>
                                 </div>
                              </td>
                              <td>
                                 <div id="displaynewform" class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="inspection_total" value="<?php echo $fetch->inspection_total; ?>" id="inspection_total" class="form-control" placeholder="Enter Total Amount" readonly>
                                 </div>
                              </td>
                              <?php
                                 } else { ?>
                              <td>
                                 <div style="display: none;" id="displaynewform" class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="inspection_rate" value="0" id="inspection_rate" class="form-control" placeholder="Enter Rate" onkeyup="return getValuesNew();" >
                                 </div>
                              </td>
                              <td>
                                 <div style="display: none;" id="displaynewform" class="input-group">
                                    <input type="text" name="inspection_gst_rate" value="0" id="inspection_gst_rate" class="form-control" placeholder="Enter GST Rate" onkeyup="return getValuesNew();">
                                    <span class="input-group-addon"><i class="fa fa-percent"></i></span>
                                 </div>
                              </td>
                              <td>
                                 <div style="display: none;" id="displaynewform" class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="inspection_amount" value="0" id="inspection_amount" class="form-control" placeholder="Enter Amount" readonly>
                                 </div>
                              </td>
                              <td>
                                 <div style="display: none;" id="displaynewform" class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="inspection_gst_amount" value="0" id="inspection_gst_amount" class="form-control" placeholder="Enter GST Amount" readonly>
                                 </div>
                              </td>
                              <td>
                                 <div style="display: none;" id="displaynewform" class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="inspection_total" value="0" id="inspection_total" class="form-control" placeholder="Enter Total Amount" readonly>
                                 </div>
                              </td>
                              <?php
                                 } ?>
                           </tr>
                           <tr>
                              <td colspan="8"></td>
                              <td>
                                 <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="total_sum_amount" id="total_sum_amount" class="form-control" readonly value="<?php echo $fetch->total_sum_amount; ?>">
                                 </div>
                              </td>
                              <td>
                                 <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="total_sum_gst" id="total_sum_gst" class="form-control" readonly value="<?php echo $fetch->total_sum_gst; ?>">
                                 </div>
                              </td>
                              <td>
                                 <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" name="total_sum_all" id="total_sum_all" class="form-control" readonly value="<?php echo $fetch->total_sum_all; ?>">
                                 </div>
                              </td>
                           </tr>
                            </table>
                        </div>
                           <table class="table table-bordered table-hover">
                           <tr>
                              <?php $wrnt = $fetch->warranty; ?>
                              <th>Warranty</th>
                              <td>
                                 <input type="radio" name="warranty" id="warranty" value="Yes" <?php echo ($wrnt == 'Yes') ? 'checked' : '' ?>> Yes &nbsp; &nbsp;
                                 <input type="radio" name="warranty" id="warranty" value="No" <?php echo ($wrnt == 'No') ? 'checked' : '' ?>> No
                              </td>
                              <?php if ($wrnt == 'Yes') { ?>
                              <td>
                                 <div id="displaywarranty" class="input-group">
                                    <input type="text" name="warranty_days" id="warranty_days" class="form-control" placeholder="Enter Warranty Period in No" value="<?php echo $fetch->warranty_days; ?>">
                                    <span class="input-group-addon">Yrs</span>
                                 </div>
                              </td>
                              <?php
                                 } else { ?>
                              <td>
                                 <div style="display: none;" id="displaywarranty" class="input-group">
                                    <input type="text" name="warranty_days" id="warranty_days" class="form-control" placeholder="Enter Warranty Period in No" >
                                    <span class="input-group-addon">Yrs</span>
                                 </div>
                              </td>
                              <?php
                                 } ?>
                              
                           </tr>
                        </table>
                        <div class="col-lg-12">
                        <div class="col-lg-6 addnew1" id="append1">
                           <?php
                              $id_nw = $_GET['id'];
                              
                              $pytrm_ftch = mysqli_query($con, "SELECT x.* FROM `prj_cs_quotation` y,`prj_cs_quotation_payterm` x WHERE x.`unique_id`=y.`unique_id` AND y.`id`=" . $id_nw);
                              $c = 1;
                              while ($pytrm = mysqli_fetch_object($pytrm_ftch)) {
                                  // echo "<option value='" . $pytrm->pay_terms ."'>" . $pytrm->pay_terms."</option>";
                                  
                              ?> 
                           <div id="append123">
                              <table class="table table-bordered table-hover" style="width: 75%; border: 2px solid grey;" >
                                 <tr>
                                    <th>Pay Terms</th>
                                    <td>
                                       <select name="pay_terms[]" id="pay_terms" class="form-control" required>
                                          <?php echo "<option value='" . $pytrm->pay_terms . "'>" . $pytrm->pay_terms . "</option>"; ?>
                                          <option value="">Select</option>
                                          <option value="10%">10%</option>
                                          <option value="20%">20%</option>
                                          <option value="30%">30%</option>
                                          <option value="40%">40%</option>
                                          <option value="50%">50%</option>
                                          <option value="60%">60%</option>
                                          <option value="70%">70%</option>
                                          <option value="80%">80%</option>
                                          <option value="90%">90%</option>
                                          <option value="100%">100%</option>
                                          <option value="no_advance">No Advance</option>
                                       </select>
                                    </td>
                                 </tr>
                              </table>
                              <?php if ($c > 1) { ?>
                              <button id="addrem" class="pull-right btn btn-danger btn-xs remove_field1" style="margin-top: -52px; margin-right: 132px;">X</button>
                              <?php
                                 }
                                 $c++; ?>
                           </div>
                           <?php
                              } ?>
                        </div>
                        <div class="col-lg-1">
                           <button id="addrem" class="btn btn-primary btn-xs addv1">+</button>
                        </div>
                    </div>
                        <table class="table table-bordered table-hover">
                           <tr>
                              <th>Other Terms</th>
                              <td>
                                 <textarea name="other_terms" id="other_terms" rows="5" class="form-control"><?php echo $fetch->other_terms; ?></textarea>
                              </td>
                           </tr>
                           <tr>
                              <th>Delivery Schedule</th>
                              <td>
                                 <input type="text" name="delivery_schedule" id="delivery_schedule" class="form-control"value="<?php echo $fetch->delivery_schedule; ?>">
                              </td>
                           </tr>
                        </table>
                        <?php
                           } ?>
                        <!-- end of update -->
                     </fieldset>
                     <div class="col-lg-12">
                        <div class="form-group">
                           <input type="submit" name="<?php if (isset($_GET['id'])) {
                              echo "upquotesbmt";
                              } else {
                              echo "quotesbmt";
                              } ?>" id="quotesbmt" value="<?php if (isset($_GET['id'])) {
                              echo "UPDATE";
                              } else {
                              echo "SUBMIT";
                              } ?>" class="btn btn-success mr-2" style="float:right;">
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
         <!-- //Body Ends Here -->      
      </div>
      <!-- /#page-wrapper -->
      <!-- Footer Section -->
      <footer class="footer">
         <div class="container-fluid ">
            <div class="row">
               <div class="col-lg-12 col-md-12">
                  <p style="margin-top: 15px; text-align: center;"><b>&copy;<?php echo date('Y'); ?> All Rights Reserved | Developed By <a style="text-decoration:none;" href="http://www.groupsurya.co.in" target="_blank">Suryam Group</a></b></p>
               </div>
            </div>
         </div>
      </footer>
      <!-- //End Footer Section -->
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>    
      <script>
        <?php if (isset($_GET['id'])) { ?>
function getValuesNew() {
    // Declare variables in the correct scope
    let totalAmount = 0, totalGstAmount = 0, grandTotal = 0;

    // Loop through each row of the table
    document.querySelectorAll("tr").forEach((row) => {
        const qty = parseFloat(row.querySelector('[name="qty[]"]')?.value) || 0;

        // Only proceed if quantity is greater than 0
        if (qty <= 0) return;

        // Get the supplier and negotiation rate fields
        const supplierRateField = row.querySelector('[name="supplier_rate[]"]');
        const negotiationRateField = row.querySelector('[name="negotiation_rate[]"]');

        // Determine which rate to use (only if valid and not readonly)
        let applicableRate = 0;
        if (supplierRateField && !supplierRateField.hasAttribute('readonly') && !isNaN(parseFloat(supplierRateField.value))) {
            applicableRate = parseFloat(supplierRateField.value) || 0;
        } else if (negotiationRateField && !negotiationRateField.hasAttribute('readonly') && !isNaN(parseFloat(negotiationRateField.value))) {
            applicableRate = parseFloat(negotiationRateField.value) || 0;
        }

        // If no rate is found, skip this row
        if (applicableRate <= 0) return;

        const gstRate = parseFloat(row.querySelector('[name="gst_rate[]"]')?.value) || 0;

        // Only proceed if GST rate is valid
        if (gstRate < 0) return;

        // Calculate amount, GST, and total amount for the current row
        const amount = qty * applicableRate;
        const gstAmount = (amount * gstRate) / 100;
        const totalRowAmount = amount + gstAmount;

        // Set calculated values in their respective fields
        if (row.querySelector('[name="amount[]"]')) {
            row.querySelector('[name="amount[]"]').value = amount.toFixed(2);
        }
        if (row.querySelector('[name="gst_amount[]"]')) {
            row.querySelector('[name="gst_amount[]"]').value = gstAmount.toFixed(2);
        }
        if (row.querySelector('[name="total_amount[]"]')) {
            row.querySelector('[name="total_amount[]"]').value = totalRowAmount.toFixed(2);
        }

        // Add to totals
        totalAmount += amount;
        totalGstAmount += gstAmount;
        grandTotal += totalRowAmount;
    });

    // Transport calculations (only if transport rate is > 0)
    const transportRate = parseFloat(document.getElementById("transport_rate")?.value) || 0;
    const transportGstRate = parseFloat(document.getElementById("transport_gst_rate")?.value) || 0;
    if (transportRate > 0) {
        const transportAmount = transportRate;
        const transportGstAmount = (transportAmount * transportGstRate) / 100;
        const transportTotal = transportAmount + transportGstAmount;

        // Set transport values
        document.getElementById("transport_amount").value = transportAmount.toFixed(2);
        document.getElementById("transport_gst_amount").value = transportGstAmount.toFixed(2);
        document.getElementById("transport_total").value = transportTotal.toFixed(2);

        // Add transport to final totals
        totalAmount += transportAmount;
        totalGstAmount += transportGstAmount;
        grandTotal += transportTotal;
    }

    // Inspection calculations (only if inspection rate is > 0)
    const inspectionRate = parseFloat(document.getElementById("inspection_rate")?.value) || 0;
    const inspectionGstRate = parseFloat(document.getElementById("inspection_gst_rate")?.value) || 0;
    if (inspectionRate > 0) {
        const inspectionAmount = inspectionRate;
        const inspectionGstAmount = (inspectionAmount * inspectionGstRate) / 100;
        const inspectionTotal = inspectionAmount + inspectionGstAmount;

        // Set inspection values
        document.getElementById("inspection_amount").value = inspectionAmount.toFixed(2);
        document.getElementById("inspection_gst_amount").value = inspectionGstAmount.toFixed(2);
        document.getElementById("inspection_total").value = inspectionTotal.toFixed(2);

        // Add inspection to final totals
        totalAmount += inspectionAmount;
        totalGstAmount += inspectionGstAmount;
        grandTotal += inspectionTotal;
    }

    // Final totals
    const finalAmount = totalAmount;
    const finalGstAmount = totalGstAmount;
    const finalGrandTotal = grandTotal;

    // Round the totals before displaying them
    document.getElementById("total_sum_amount").value = finalAmount.toFixed(2);
    document.getElementById("total_sum_gst").value = finalGstAmount.toFixed(2);
    document.getElementById("total_sum_all").value = finalGrandTotal.toFixed(2);
}

<?php } 
 else { ?> 
         function getValuesNew(event){
         
           
         
             //event.preventDefault();
         
             $totalnew=0;
         
             $totalgst=0;
         
             $totalsum =0;
         
             $trns=0;
         
             $insp=0;
         
             $qty = 0;
         
           $rate = 0;
         
           $gst_percent=0;
         
           var obj = document.getElementsByTagName("*");
         
           
         
          for(var i=0; i<obj.length; i++) {
         
             if(obj[i].name == "qty[]"){ 
         
               var qty = obj[i].value;
         
             }
         
         
         
             if(obj[i].name == "rate[]"){
         
               var rate = obj[i].value;
         
             }
         
         
         
             if(obj[i].name == "gst_rate[]"){
         
               var gst_percent= obj[i].value;
         
             }
         
             if(obj[i].name == "amount[]") {
         
               if(qty > 0 && rate > 0){
         
                 obj[i].value = (qty*rate).toFixed(2);
         
               }
         
               else{
         
                 obj[i].value = 0;
         
               }
         
             }
         
         
         
             if(obj[i].name == "gst_amount[]") {
         
               if(qty > 0 && rate > 0){
         
                 obj[i].value = ((qty*rate*gst_percent)/100).toFixed(2);
         
               }
         
               else{
         
                 obj[i].value = 0;
         
               }
         
             }
         
         
         
             if(obj[i].name == "total_amount[]") {
         
               if(qty > 0 && rate > 0){
         
                 obj[i].value = ((qty*rate)+((qty*rate)*gst_percent/100)).toFixed(2);
         
               }
         
               else{
         
                 obj[i].value = 0;
         
               }
         
             }
         
           }
         
         
            $b = $("#transport_rate").val();
         
           // alert(b);
         
          $tnsamt = parseFloat($b).toFixed(2);
         
           
         
            $("#transport_amount").val($tnsamt);
         
         
            $amount = $("#transport_amount").val();
         
            $gst = $("#transport_gst_rate").val();
         
            $new = (($amount*$gst)/100).toFixed(2);
         
            $("#transport_gst_amount").val($new);
         
         
             $gsa = parseFloat($("#transport_gst_amount").val());
         
            $amounts = parseFloat($("#transport_amount").val());
         
            $mix = ($amounts+$gsa).toFixed(2);
         
            $("#transport_total").val($mix);
         
         
         
         
           $b = $("#inspection_rate").val();
         
            $insamt = parseFloat($b).toFixed(2);
         
            $("#inspection_amount").val($insamt);
         
         
            $amount = $("#inspection_amount").val();
         
            $gst = $("#inspection_gst_rate").val();
         
            $new = (($amount*$gst)/100).toFixed(2);
         
            $("#inspection_gst_amount").val($new);
         
         
            $gsa = parseFloat($("#inspection_gst_amount").val());
         
            $amounts = parseFloat($("#inspection_amount").val());
         
            $mix = ($amounts+$gsa).toFixed(2);
         
            $("#inspection_total").val($mix);
         
         
         
             $(".amount").each(function() {
         
               
         
               $totalnew += parseFloat($(this).val()); 
         
             });
         
         
         
             //alert(totalnew);
         
             $trns = parseFloat($("#transport_amount").val());
         
             $insp = parseFloat($("#inspection_amount").val());
         
         
         
             $sumnew = ($totalnew+$trns+$insp).toFixed(2);
         
            // alert($totalnew);
         
             $("#total_sum_amount").val($sumnew);
         
         
         
             $(".gst_amount").each(function() {
         
               
         
               $totalgst += parseFloat($(this).val()); 
         
             });
         
         
         
             //alert(totalnew);
         
             $trnsgst = parseFloat($("#transport_gst_amount").val());
         
             $inspgst = parseFloat($("#inspection_gst_amount").val());
         
         
         
             $sumnew = ($totalgst+$trnsgst+$inspgst).toFixed(2);
         
            // alert($totalnew);
         
             $("#total_sum_gst").val($sumnew);
         
         
         
             $(".total_amount").each(function() {
         
               
         
               $totalsum += parseFloat($(this).val()); 
         
             });
         
         
         
             //alert(totalnew);
         
             $trnstotal = parseFloat($("#transport_total").val());
         
             $insptotal = parseFloat($("#inspection_total").val());
         
         
         
             $sumnew = ($totalsum+$trnstotal+$insptotal).toFixed(2);
         
            // alert($totalnew);
         
             $("#total_sum_all").val($sumnew);
         
           }
         
         
         <?php }?>
      </script>
   </body>
</html>