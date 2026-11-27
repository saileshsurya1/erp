<?php 
    require_once('../auth.php');
    require_once('../config.php'); 
    require_once '../new_header.php';
    include('../workflownotif.php');
    include_once('../approvalmatrixfunction.php');
    date_default_timezone_set("Asia/Kolkata");

    if(isset($_POST['po'])){
        $last_id_qry        = mysqli_query($con,"SELECT ref_id  FROM crmwtp_po_details where ref_id!=''order by id DESC limit 1 ;");
        $count              = mysqli_num_rows($last_id_qry);
        if($count >= 1) {
            $get_last_id    = mysqli_fetch_object($last_id_qry);
            $q_no           = $get_last_id->ref_id; 
            $get_last       = explode("/", $q_no);
            $inc_id         = $get_last[3]+1;
        } else {
            $inc_id= 1;
        }
        
        if (date('m') > 3) { 
            $year           = date('Y')."-".(date('y') +1);
        } else { 
            $year           = (date('Y')-1)."-".date('y');
        } 
          
        $cmpny_nme         = mysqli_real_escape_string($con,$_POST['cmpny_nme']);
        $q_com             = $_POST['q_com'];
        $compny_addrss     = mysqli_real_escape_string($con, $_POST['compny_addrss']);
        $customer_id       = $_POST['customer_id'];
        $date              = $_POST['date'];
        $po_no             = $_POST['po_no'];
        $po_date           = $_POST['po_date'];
        $group_subtype     = $_POST['group_subtype'];
        $comment=$_POST['comment'];

        $shipping_contperson    = mysqli_real_escape_string($con, $_POST['shipping_contperson']);
        $shipping_country       = mysqli_real_escape_string($con, $_POST['shipping_country']);
        $shipping_address       = mysqli_real_escape_string($con, $_POST['shipping_address']);
        $shipping_city          = mysqli_real_escape_string($con, $_POST['shipping_city']);
        $shipping_state         = mysqli_real_escape_string($con, $_POST['shipping_state']);
        $shipping_pin           = mysqli_real_escape_string($con, $_POST['shipping_pin']);
        $shipping_phone         = mysqli_real_escape_string($con, $_POST['shipping_phone']);
        $shipping_fax           = mysqli_real_escape_string($con, $_POST['shipping_fax']);

         $pay_terms             = mysqli_real_escape_string($con, $_POST['pay_terms']);
         $delivery_schedule     = mysqli_real_escape_string($con, $_POST['delivery_schedule']);
         $terms_conditions      = mysqli_real_escape_string($con, $_POST['terms_conditions']);
         $po_status             = '0';
         $ref_id                = $q_com.'/'.$year.'/SO/'.$inc_id;
         $created_on            = date('Y-m-d H:i:s');
         $created_by            = $_POST['enter_by'];
         $attach_po             = ($_FILES['attach_po']['name'])?time().$_FILES['attach_po']['name']:'';
         $grandgst_amnt         = $_POST['grandgst_amnt'];
         $grandtotal_amnt       = $_POST['grandtotal_amnt'];
         $ip_address            = $_SERVER['REMOTE_ADDR']; //-ip address
         
         $fetchchk              = mysqli_query($con,"SELECT * FROM `crmwtp_po_details` WHERE `customer`='$customer_id' and `po_no`='$po_no' ");
         $numchk                = mysqli_num_rows($fetchchk);
         if($numchk>0) {
           $msg                 = "Customer PO Already Exist"; 
           header("Location: new_addpo_order.php?msg=$msg");
         } else {
            $group_subtype      = 0;
            $query              = "INSERT INTO `crmwtp_po_details`( `ref_id`,`date`,`subtype`, `customer`, `organisation`, `company_address`,`po_no`,`po_date` ,`po_amount`, `po_gstamt`,`shipping_contperson`, `shipping_country`, `shipping_address`,`shipping_city`,`shipping_state`,`shipping_pin`,`shipping_phone`,`shipping_fax`,`pay_terms`, `delivery_schedule`, `terms_conditions`,`attach_po`,`po_status`,`stage`,`status`,`created_at`,`created_by`) VALUES ('$ref_id','$date','$group_subtype','$customer_id','$cmpny_nme','$compny_addrss','$po_no','$po_date','$grandtotal_amnt','$grandgst_amnt','$shipping_contperson','$shipping_country','$shipping_address','$shipping_city','$shipping_state','$shipping_pin','$shipping_phone','$shipping_fax','$pay_terms','$delivery_schedule','$terms_conditions','$attach_po','$po_status','0','1','$created_on','$created_by')";
        
        // echo 'query :- '.$query;
        
            $sql                = mysqli_query($con, $query);
            $last_id            = mysqli_insert_id($con); 
            $stageno            = 0;
            $query2             = "";
            $sql2               = mysqli_query($con , "INSERT INTO `crmwtp_po_details_history` (`so_id`, `action_by`, `status`, `app_status`, `stage_no`,`msg`,`stage_remark`, `created_on`,`ip_add`) VALUES ('$last_id', '$created_by', '0', '0', '$stageno','$comment', '','$created_on','$ip_address')");

            move_uploaded_file($_FILES['attach_po']['tmp_name'], 'upload/po_attachment/'.$attach_po);
            $nm = count($_POST['material']);
            for ($i=0; $i <$nm ; $i++) { 
                $material = $_POST['material'][$i];
                if($material=='transport' || $material=='insurance' || $material=='others'){
                    $material_type=2;
                } else {
                  $material_type=1;
                }
                if($material=='others') { 
                   $material = $_POST['other_name'];
                }
              
                $hsn        = $_POST["hsn"][$i];
                $uom        = mysqli_real_escape_string($con,$_POST["uom"][$i]);
                $ordr_qnty  = $_POST["ordr_qnty"][$i];
                $rate       = $_POST["rate"][$i];
                $amnt       = $_POST["amnt"][$i];
                $igst       = $_POST["igst"][$i];
                if($igst==''){
                    $igst='0.00';
                }
                $cgst       = $_POST["cgst"][$i];
                if($cgst==''){
                    $cgst='0.00';
                }
                $sgst = $_POST["sgst"][$i];
                if($sgst==''){
                    $sgst='0.00';
                }
                // -----------------
                 $igst_amt  = $_POST["igst_amnt"][$i];
                $cgst_amt   = $_POST["cgst_amnt"][$i];
                $sgst_amt   = $_POST["sgst_amnt"][$i];
                $total_gst  = $_POST["totalgst_amnt"][$i];
                $total_amt  = $_POST["totl_amnt"][$i];
                $quote_qry  = mysqli_query($con,"INSERT INTO `crmwtp_po_items`(`po_id`, `material_id`,`material_type`,`uom`,`hsn`, `qty`,  `rate`, `amount`, `igst`, `cgst`, `sgst`, `igst_amt`, `cgst_amt`, `sgst_amt`,`total_gst`, `total_amt`,`created_by`,`created_date`,`status`) VALUES ('$last_id','$material','$material_type','$uom','$hsn','$ordr_qnty','$rate','$amnt','$igst','$cgst','$sgst','$igst_amt','$cgst_amt','$sgst_amt','$total_gst','$total_amt','$created_by','$created_on','1')");
                }                      
            }

            if($sql){
               //=========Work Flow Notification============
               $created_on      = date('Y-m-d H:i:s');
               $page_url        = "crmwtp/add_so_details.php";
               $menuid          = getMenuById($con,$page_url);
               $sessionid       = $_SESSION['ERP_SESS_ID'];
               $eqcr            = "SELECT * FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . ""; 
               $efqcr           = mysqli_query($con, $eqcr);
               $egqcr           = mysqli_fetch_object($efqcr);
               $created_by      = $egqcr->fullname;
               $stage_no        = 0;
               $status          = 0;
               $sessionid       = $_SESSION['ERP_SESS_ID'];
               $deptid          = getdeptid($con,$sessionid);
               $reciever        = getapprover($con,$menuid,$stage_no,$status,'','',$deptid,'');
               $notificationmsg = "SO number ".$po_no." is created by ".$created_by." under so details waiting for 1st stage approval in your side."; //notification msg
               saveNotice($con, $last_id, "SO Details", '',"crmwtp/approval_SO_listing.php?so_type=pending",'', $notificationmsg, $reciever, $sessionid, $created_on);
               //=========Work Flow Notification============
              echo "<script>alert('SO created Successfully.');window.location.replace('user_so_details.php?so_type=user_all');</script>";
            } 
        }    
    ?>
    <!-- <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script> -->
    <script>
       $(function () {
          $('#datetimepicker1,#datetimepicker2').datetimepicker({
            format:'YYYY-MM-DD',
            widgetPositioning:{
            horizontal: 'auto',
            vertical: 'bottom'  
           }
          });
       });
    </script>
    <script>
        $(document).ready(function(){
         
            $("#po").click(function(){
                var cmpny_nme = $("#cmpny_nme").val();
                var compny_addrss = $("#compny_addrss").val();
                var customer_id =   $("#customer_id").val();
                var po_no = $("#po_no").val();
                var po_date = $("#datetimepicker1").val();
                var group_subtype = $("#group_subtype").val();
                var pay_terms = $("#pay_terms").val();
                var delivery_schedule = $("#delivery_schedule").val();
                var terms_conditions = $("#terms_conditions").val();
               
                if( cmpny_nme ==''){
                   $('#cmpny_nme').css("border","1px solid #ec1313");
                   alert("Select Company Name.");
                   $('#cmpny_nme').focus();
                   return false;
                }
       
       else if( compny_addrss ==''){
       // $('#cmpny_nme').css("border","1px solid #D3D3D3");
       
       alert("Select Company Address.");
       $('#compny_addrss').css("border","1px solid #ec1313");
       $('#compny_addrss').focus();
       return false;
       } 
        else if( po_no ==''){
       $('#cmpny_nme,#compny_addrss').css("border","1px solid #D3D3D3");
       
       $('#po_no').css("border","1px solid #ec1313");
       alert("Enter Customer PO Number.");
       $('#po_no').focus();
       return false;
       }
       else if( po_date ==''){
       $('#cmpny_nme,#compny_addrss,#po_no').css("border","1px solid #D3D3D3");
       
       $('#datetimepicker1').css("border","1px solid #ec1313");
       alert("Enter SO Date.");
       $('#datetimepicker1').focus();
       return false;
       }
       else if( group_subtype ==''){
       $('#cmpny_nme,#compny_addrss,#po_no,#datetimepicker1').css("border","1px solid #D3D3D3");
       
       $('#group_subtype').css("border","1px solid #ec1313");
       alert("Select Group sub type Address.");
       $('#compny_addrss').focus();
       return false;
       }
       
       else if( customer_id ==''){
       $('#cmpny_nme,#compny_addrss,#po_no,#datetimepicker1,#group_subtype').css("border","1px solid #D3D3D3");
       
       
       $('#customer_id').css("border","1px solid #ec1313");
       alert("Select Customer Name.");
       $('#customer_id').focus();
       return false;
       }
       else if( pay_terms ==''){
       $('#cmpny_nme,#compny_addrss,#po_no,#datetimepicker1,#group_subtype,#customer_id').css("border","1px solid #D3D3D3");
       
       
       $('#pay_terms').css("border","1px solid #ec1313");
       alert("Enter Pay terms Name.");
       $('#pay_terms').focus();
       return false;
       }
       else if( delivery_schedule ==''){
       $('#cmpny_nme,#compny_addrss,#po_no,#datetimepicker1,#group_subtype,#customer_id,#pay_terms').css("border","1px solid #D3D3D3");
       
       
       $('#delivery_schedule').css("border","1px solid #ec1313");
       alert("Enter Delivery Schedule.");
       $('#delivery_schedule').focus();
       return false;
       }
       else if( terms_conditions ==''){
       $('#cmpny_nme,#compny_addrss,#po_no,#datetimepicker1,#group_subtype#customer_id,#pay_terms,#delivery_schedule').css("border","1px solid #D3D3D3");
       
       
       $('#terms_conditions').css("border","1px solid #ec1313");
       alert("Eneter Other Terms and conditions.");
       $('#terms_conditions').focus();
       return false;
       }
       
       
       else {
         return true;
       }
       
       });
       });  
    </script>
    <script>
       $(document).ready(function() {
         var com = $('#cmpny_nme').val();
         if( com == '1'){
              $("#q_com").val('SI');
           }
           else if( com == '3'){
              $("#q_com").val('Si');
       
           }
           else { 
             $("#q_com").val('SY');
       
           }
       
         $("#customer_id").change(function() { 
           var customer = $(this).val();
           if(customer != "") {
             $.ajax({
               url:"getaddresslist.php",
               data:{custmr_id:customer},
               type:'POST',
       
               success:function(response) {
       
                 var resp = $.trim(response);
                  // console.log('resp :- '+resp);

                 $('#add_resp').html(resp);
       
                 setGST();
       
               }
       
             });
       
           } 
           else if(customer ==''){
              
              $('#add_resp').html(resp);
       
           }
       
         });
       $("#compny_addrss").change(function() { 
           var customeradid = $(this).val();
       
           if(customeradid != "") {
             $.ajax({
               url:"getgst_state.php",
               data:{custmrad_id:customeradid},
               type:'POST',
       
               success:function(response) {
       
                 var resp = $.trim(response);
       
                 $('#co_sid').val(resp);
       
                 setGST();
       
               }
       
             });
       
           } 
           else if(customeradid ==''){
              
              $('#co_sid').val(resp);
       
           }
       
         });
       
       });
       function setGST()
       {
       var cu_sid=$('#cu_sid').val();
       var co_sid=$('#co_sid').val();
       if(co_sid !='' && cu_sid !=''){
         if(cu_sid==co_sid)
         {
           $('.igst').addClass('cursor').attr('required',false).val('');
           $('.gst').removeClass('cursor').attr('required',true);
         }
         else if(cu_sid!=co_sid){
           $('.gst').addClass('cursor').attr('required',false).val('');
           $('.igst').removeClass('cursor').attr('required',true);
         }
        
       }
        else{
           $('.gst').addClass('cursor').attr('required',false).val('');
           $('.igst').addClass('cursor').attr('required',false);
         }
       }
    </script>
    <script>
       $(document).ready(function() {
       
         $("#group_subtype").change(function() { 
            var subtype = $(this).val();
       
               if(subtype != "") {
                 $.ajax({
                   url:"getsubtype_customer.php",
                   data:{subtype:subtype},
                   type:'POST',
       
                   success:function(response) {
                     var resp = $.trim(response);
                     $("#customer_id").html(resp);
       
                   }
       
                 });
       
               } 
               else if(subtype ==''){
                 $("#customer_id").html('');

               }
       
         });
       
       }); 
    </script>
    <style type="text/css">
      .cursor{
       pointer-events: none;
       opacity: 0.4;
        }
       table.table.table-bordered.order_teb tbody td input.form-control {
          min-width: 142px !important;
        }
    </style>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />

    <style type="text/css">
      .iti {
        position: relative;
        display: block;
      }
    </style>

    <div id="page-wrapper">
      <section class="top-sec">
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">Add SO Details
                 <span class="float-right list_icon mt-1">
                     <a href="user_so_details.php?so_type=user_all" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                  </span>
              </h4>
            </div>
          </div>
          <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="enter_by">Enter By</label>
                              <select name="enter_by" id="enter_by" class="form-control" readonly>
                                <?php
                                 $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' AND `id`='".$_SESSION['ERP_SESS_ID']."' order by `fullname` ASC";
                                     $efq=mysqli_query($con,$eq); 
                                     
                                     while ($egq = mysqli_fetch_object($efq))
                                         { 
                                       echo '<option value="'. $egq->id . '">' . $egq->fullname .'('.$egq->designation.')</option>';
                                         }
                                ?>
                              </select>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="date">Date</label>
                              <input type="text" name="date" id="date" placeholder="YYYY-MM-DD" value="<?php echo date('Y-m-d'); ?>"  class="form-control datepicker" autocomplete="off" readonly>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                          <label for="cmpny_nme">Company Name</label>
                                <select name="cmpny_nme" id="cmpny_nme"  class="form-control" readonly>
                                <?php $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status` = '1' and id='".$_GET['po_comp']."' ");
                                   while ($roworg = mysqli_fetch_object($orgn)) { 
                                     $select='';
                                       if($roworg->id==$_GET['po_comp'])
                                       {
                                        $select='selected';
                                       }
                                       echo "<option value='" . $roworg->id ."' ".$select.">" . $roworg->organisation."</option>";
                                    } ?>
                                </select>
                                <input type="hidden" name="q_com" id="q_com">
                                <input type="hidden" name="co_sid" id="co_sid">
                          </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="compny_addrss">Company Address</label>
                              <select name="compny_addrss" id="compny_addrss"  class="form-control select2">
                                  <option value="">--Select--</option>
                                    <?php $orgn = mysqli_query($con,"SELECT x.*,y.`sname` FROM `pur_address` x, prj_state y WHERE x.`status` = '1' and x.`org_id`='".$_GET['po_comp']."' and x.`addrss_type`='Billing Address' and x.`sid`=y.`id` ");
                                            while ($rowadd = mysqli_fetch_object($orgn)) { 
                                              
                                                echo "<option value='" . $rowadd->id ."'>" . $rowadd->sname."</option>";
                                             } ?>
                                </select>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="po_no">Customer PO</label>
                            <input type="text" name="po_no" id="po_no"  value=""  class="form-control" autocomplete="off" >
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group">
                              <label for="po_date">PO Date</label>
                               <input type="text" name="po_date" id="datetimepicker1" placeholder="YYYY-MM-DD" value=""  class="form-control datepicker" autocomplete="off" >
                          </div>
                      </div>
                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 mb-2">
                          <label for="customer_id">Customer Name</label>
                            <select name="customer_id" id="customer_id"  class="form-control select2">
                               <option value="">--Select--</option>
                               <?php
                               $sql = mysqli_query($con, "SELECT * FROM fin_customers WHERE status = '1' AND cust_status = '1'");
                               while($cus_res = mysqli_fetch_object($sql)){
                               ?>
                               <option value="<?php echo $cus_res->id; ?>"><?php echo $cus_res->companynm; ?></option>
                               <?php } ?>
                            </select>
                      </div>
                      <div class="clearfix"></div>
                      <div id="add_resp"></div>
                       <div class="clearfix"></div>
                      <div class="col-lg-12">
                          <div class="table-responsive">
                             <table class="table table-bordered order_teb">
                                <thead>
                                   <tr class="bg-dark">
                                      <th>Material</th>
                                      <th>HSN</th>
                                      <th>Quantity</th>
                                      <th>UOM</th>
                                      <th>Rate</th>
                                      <th>IGST</th>
                                      <th>CGST</th>
                                      <th>SGST</th>
                                      <th>GST Amount</th>
                                      <th>Total Amount</th>
                                      <th>
                                        <button type="button" class="btn btn-primary btn-xs add_field_button">
                                          <i class="fa fa-plus fa-fw"></i>
                                        </button>
                                      </th>
                                   </tr>
                                </thead>
                                <tbody>
                                   <tr id="append">
                                      <td>
                                         <select class="form-control select2 mat" name="material[]" id="material" style="width: 200px;" required="">
                                            <option value="">--select--</option>
                                            <?php
                                               $plcqr = mysqli_query($con, "SELECT * FROM `crmwtp_product_details` WHERE   `status`='1' order by model_name ASC");
                                               while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                  $select='';
                                                 
                                                 echo "<option value='".$fthplc->id."'".$select.">".$fthplc->model_name."</option>";
                                               }
                                               ?>
                                         </select>
                                      </td>
                                      <td><input type="text" name="hsn[]" id="hsn"  value=""  class="form-control" autocomplete="off" required></td>
                                      <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value=""  class="form-control" autocomplete="off" required onkeyup="return getValues();" onkeypress="ValidateNumberOnly();"></td>
                                      <td><input type="text" name="uom[]" id="uom"  value=""  class="form-control" autocomplete="off" required></td>
                                      <td><input type="text" name="rate[]" id="rate"  value=""  class="form-control rate" autocomplete="off" required onkeyup="return getValues();" >
                                         <input type="hidden" name="minrate[]" id="minrate"    class="form-control minrateget" autocomplete="off" required onkeyup="return getValues();">
                                         <input type="hidden" name="amnt[]" id="amnt"  value=""  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" >
                                      </td>
                                      <td>
                                         <select class="form-control igst" name="igst[]" id="igst" onchange="return getValues();" style="width: 80px;">
                                            <option value="">--select--</option>
                                            <?php
                                               $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Integrated' and `iotyp`='Output' and  `status`='1'");
                                               while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                  $select='';
                                                 
                                                 echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                               }
                                               ?>
                                         </select>
                                         <input type="hidden" name="igst_amnt[]" id="igst_amnt"  value=""  class="form-control igst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                      </td>
                                      <td>
                                         <select class="form-control gst" name="cgst[]" id="cgst" onchange="return getValues();" style="width: 80px;">
                                            <option value="">--select--</option>
                                            <?php
                                               $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Central' and `iotyp`='Output' and `status`='1'");
                                               while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                  $select='';
                                                 
                                                 echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                               }
                                               ?>
                                         </select>
                                         <input type="hidden" name="cgst_amnt[]" id="cgst_amnt"  value=""  class="form-control cgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                      </td>
                                      <td>
                                         <select class="form-control gst" name="sgst[]" id="sgst" onchange="return getValues();" style="width: 80px;">
                                            <option value="">--select--</option>
                                            <?php
                                               $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='State' and `iotyp`='Output' and  `status`='1'");
                                               while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                  $select='';
                                                 
                                                 echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                               }
                                               ?>
                                         </select>
                                         <input type="hidden" name="sgst_amnt[]" id="sgst_amnt"  value=""  class="form-control sgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                      </td>
                                      <td><input type="text" name="totalgst_amnt[]" id="totalgst_amnt"  value=""  class="form-control totalgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                      <td><input type="text" name="totl_amnt[]" id="totl_amnt"  value=""  class="form-control totl_amnt" autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                      <td>&nbsp;</td>
                                   </tr>
                                   <tr class="input_fields_wrap">
                                      <td>TRANSPORTATION <input type="checkbox" name="material[]" class="checkbtntt" value="transport"></td>
                                      <td><input type="text" name="hsn[]" id="hsn"  value=""  class="form-control tcc" autocomplete="off" required></td>
                                      <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value=""  class="form-control tcc" autocomplete="off" required onkeyup="return getValues();" onkeypress="ValidateNumberOnly();"></td>
                                      <td><input type="text" name="uom[]" id="uom"  value=""  class="form-control tcc" autocomplete="off" required></td>
                                      <td><input type="text" name="rate[]" id="rate"  value=""  class="form-control rate tcc" autocomplete="off" required onkeyup="return getValues();" >
                                         <input type="hidden" name="amnt[]" id="amnt"  value=""  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" >
                                      </td>
                                      <td>
                                         <select class="form-control igst tcc" name="igst[]" id="igst" onchange="return getValues();" style="width: 80px;" readonly>
                                            <option value="">--select--</option>
                                            <?php
                                               $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Integrated' and `iotyp`='Output' and  `status`='1'");
                                               while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                  $select='';
                                                 
                                                 echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                               }
                                               ?>
                                         </select>
                                         <input type="hidden" name="igst_amnt[]" id="igst_amnt"  value=""  class="form-control igst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                      </td>
                                      <td>
                                         <select class="form-control gst tcc" name="cgst[]" id="cgst" onchange="return getValues();" style="width: 80px;" readonly>
                                            <option value="">--select--</option>
                                            <?php
                                               $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Central' and `iotyp`='Output' and `status`='1'");
                                               while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                  $select='';
                                                 
                                                 echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                               }
                                               ?>
                                         </select>
                                         <input type="hidden" name="cgst_amnt[]" id="cgst_amnt"  value=""  class="form-control cgst_amnt" autocomplete="off" onkeyup="return getValues();"  >
                                      </td>
                                      <td>
                                         <select class="form-control gst tcc" name="sgst[]" id="sgst" onchange="return getValues();" style="width: 80px;" readonly>
                                            <option value="">--select--</option>
                                            <?php
                                               $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='State' and `iotyp`='Output' and `status`='1'");
                                               while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                  $select='';
                                                 
                                                 echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                               }
                                               ?>
                                         </select>
                                         <input type="hidden" name="sgst_amnt[]" id="sgst_amnt"  value=""  class="form-control sgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                      </td>
                                      <td><input type="text" name="totalgst_amnt[]" id="totalgst_amnt"  value=""  class="form-control totalgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                      <td><input type="text" name="totl_amnt[]" id="totl_amnt"  value=""  class="form-control totl_amnt" autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                      <td>&nbsp;</td>
                                   </tr>
                                   <tr>
                                      <td>INSURANCE <input type="checkbox" name="material[]" class="checkbtntt" value="insurance"></td>
                                      <td><input type="text" name="hsn[]" id="hsn"  value=""  class="form-control tcc" autocomplete="off" required></td>
                                      <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value=""  class="form-control tcc" autocomplete="off" required onkeyup="return getValues();" onkeypress="ValidateNumberOnly();"></td>
                                      <td><input type="text" name="uom[]" id="uom"  value=""  class="form-control tcc" autocomplete="off" required></td>
                                      <td><input type="text" name="rate[]" id="rate"  value=""  class="form-control rate tcc" autocomplete="off" required onkeyup="return getValues();" >
                                         <input type="hidden" name="amnt[]" id="amnt"  value=""  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" >
                                      </td>
                                      <td>
                                         <select class="form-control igst tcc" name="igst[]" id="igst" onchange="return getValues();" style="width: 80px;" readonly>
                                            <option value="">--select--</option>
                                            <?php
                                               $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Integrated' and `iotyp`='Output' and `status`='1'");
                                               while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                  $select='';
                                                 
                                                 echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                               }
                                               ?>
                                         </select>
                                         <input type="hidden" name="igst_amnt[]" id="igst_amnt"  value=""  class="form-control igst_amnt" autocomplete="off" onkeyup="return getValues();" style="width: 80px;" readonly>
                                      </td>
                                      <td>
                                         <select class="form-control gst tcc" name="cgst[]" id="cgst" onchange="return getValues();" readonly >
                                            <option value="">--select--</option>
                                            <?php
                                               $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Central' and `iotyp`='Output' and `status`='1'");
                                               while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                  $select='';
                                                 
                                                 echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                               }
                                               ?>
                                         </select>
                                         <input type="hidden" name="cgst_amnt[]" id="cgst_amnt"  value=""  class="form-control cgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                      </td>
                                      <td>
                                         <select class="form-control gst tcc" name="sgst[]" id="sgst" onchange="return getValues();" style="width: 80px;" readonly >
                                            <option value="">--select--</option>
                                            <?php
                                               $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='State' and `iotyp`='Output' and `status`='1'");
                                               while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                  $select='';
                                                 
                                                 echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                               }
                                               ?>
                                         </select>
                                         <input type="hidden" name="sgst_amnt[]" id="sgst_amnt"  value=""  class="form-control sgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                      </td>
                                      <td><input type="text" name="totalgst_amnt[]" id="totalgst_amnt"  value=""  class="form-control totalgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""  style="width: 80px;" ></td>
                                      <td><input type="text" name="totl_amnt[]" id="totl_amnt"  value=""  class="form-control totl_amnt" autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                      <td>&nbsp;</td>
                                   </tr>
                                   <tr>
                                      <td>OTHERS <input type="checkbox" name="material[]" class="checkbtntt" value="others"><input type="text" name="other_name" id=""  value=""  class="form-control tcc" autocomplete="off" required>
                                      </td>
                                      <td><input type="text" name="hsn[]" id="hsn"  value=""  class="form-control tcc" autocomplete="off" required></td>
                                      <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value=""  class="form-control tcc" autocomplete="off" required onkeyup="return getValues();" onkeypress="ValidateNumberOnly();"></td>
                                      <td><input type="text" name="uom[]" id="uom"  value=""  class="form-control tcc" autocomplete="off" required></td>
                                      <td><input type="text" name="rate[]" id="rate"  value=""  class="form-control rate tcc" autocomplete="off" required onkeyup="return getValues();" >
                                         <input type="hidden" name="amnt[]" id="amnt"  value=""  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" >
                                      </td>
                                      <td>
                                         <select class="form-control igst tcc" name="igst[]" id="igst" onchange="return getValues();" style="width: 80px;" readonly>
                                            <option value="">--select--</option>
                                            <?php
                                               $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Integrated' and `iotyp`='Output' and `status`='1'");
                                               while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                  $select='';
                                                 
                                                 echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                               }
                                               ?>
                                         </select>
                                         <input type="hidden" name="igst_amnt[]" id="igst_amnt"  value=""  class="form-control igst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                      </td>
                                      <td>
                                         <select class="form-control gst tcc" name="cgst[]" id="cgst" onchange="return getValues();" style="width: 80px;" readonly>
                                            <option value="">--select--</option>
                                            <?php
                                               $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Central' and `iotyp`='Output' and  `status`='1'");
                                               while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                  $select='';
                                                 
                                                 echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                               }
                                               ?>
                                         </select>
                                         <input type="hidden" name="cgst_amnt[]" id="cgst_amnt"  value=""  class="form-control cgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                      </td>
                                      <td>
                                         <select class="form-control gst tcc" name="sgst[]" id="sgst" onchange="return getValues();" style="width: 80px;" readonly >
                                            <option value="">--select--</option>
                                            <?php
                                               $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='State' and `iotyp`='Output' and `status`='1'");
                                               while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                  $select='';
                                                 
                                                 echo "<option value='".$fthplc->intstrate."'".$select.">".$fthplc->gstslab."</option>";
                                               }
                                               ?>
                                         </select>
                                         <input type="hidden" name="sgst_amnt[]" id="sgst_amnt"  value=""  class="form-control sgst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                      </td>
                                      <td><input type="text" name="totalgst_amnt[]" id="totalgst_amnt"  value=""  class="form-control totalgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                      <td><input type="text" name="totl_amnt[]" id="totl_amnt"  value=""  class="form-control totl_amnt" autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                      <td>&nbsp;</td>
                                   </tr>
                                   <tr>
                                      <td colspan="7" ><span style="float: right;">IGST </span>  </td>
                                      <td></td>
                                      <td><input type="text" name="totaligst_amnt" id="totaligst_amnt"  value=""  class="form-control totaligst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                      <td>
                                         <!-- <input type="text" name="grandtotal_amnt" id="grandtotal_amnt"  value=""  class="form-control grandtotal_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""> -->
                                      </td>
                                      <td>&nbsp;</td>
                                   </tr>
                                   <tr>
                                      <td colspan="7" ><span style="float: right;">CGST </span>  </td>
                                      <td></td>
                                      <td><input type="text" name="totalcgst_amnt" id="totalcgst_amnt"  value=""  class="form-control totalcgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                      <td>
                                         <!-- <input type="text" name="grandtotal_amnt" id="grandtotal_amnt"  value=""  class="form-control grandtotal_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""> -->
                                      </td>
                                      <td>&nbsp;</td>
                                   </tr>
                                   <tr>
                                      <td colspan="7" ><span style="float: right;">SGST </span>  </td>
                                      <td></td>
                                      <td><input type="text" name="totalsgst_amnt" id="totalsgst_amnt"  value=""  class="form-control totalsgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                      <td>
                                         <!-- <input type="text" name="grandtotal_amnt" id="grandtotal_amnt"  value=""  class="form-control grandtotal_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""> -->
                                      </td>
                                      <td>&nbsp;</td>
                                   </tr>
                                   <tr>
                                      <td colspan="7" ><span style="float: right;">TOTAL</span>   </td>
                                      <td></td>
                                      <td><input type="text" name="grandgst_amnt" id="grandgst_amnt"  value=""  class="form-control grandgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                      <td><input type="text" name="grandtotal_amnt" id="grandtotal_amnt"  value=""  class="form-control grandtotal_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                      <td>&nbsp;</td>
                                   </tr>
                                </tbody>
                             </table>
                          </div>
                      </div>
         
                     <div class="form-row">
                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group">
                         <label for="customer_id">PAY TERMS  </label>
                      </div>
                   </div>
                   <div class="col-lg-9 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group">
                         <input type="text" class="form-control" name="pay_terms" id="pay_terms">
                      </div>
                   </div>
                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group">
                         <label for="customer_id">DELIVERY SCHEDULE </label>
                      </div>
                   </div>
                   <div class="col-lg-9 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group">
                         <input type="text" class="form-control" name="delivery_schedule" id="delivery_schedule">
                      </div>
                   </div>
             
                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group">
                         <label for="customer_id">OTHER TERMS & CONDITIONS  </label>
                      </div>
                   </div>
                   <div class="col-lg-9 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group">
                         <input type="text" class="form-control" name="terms_conditions" id="terms_conditions">
                      </div>
                   </div>
                   <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group">
                         <label for="customer_id">REMARK</label>
                      </div>
                   </div>
                   <div class="col-lg-9 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <input type="text" class="form-control" placeholder="Enter message" name="comment" id="comment" required>
                      </div>
                   </div>
               
                   <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                      <div class="form-group">
                         <label for="customer_id">Attach PO  </label>
                         <input type="file" class="form-control" name="attach_po" id="attach_po">
                      </div>
                   </div>
                  <div class="col-lg-9 col-md-9 col-sm-6 col-xs-12 text-right">
                      <input type="submit" name="po" id="po" value="ADD" class="btn btn-success mr-2" style="float:right;">
                   </div>
                </div> 
                  </form> 
              </div>
          </div>
      </section>
    </div>

    <script>
        $(function() {
          $("#country").change(function() {
            let countryCode = $(this).find('option:selected').data('country-code');
            let value = "+" + $(this).val();
            $('#txtPhone').val(value).intlTelInput("setCountry", countryCode);
          });
          
          var code = "+91";
          $('#txtPhone').val(code).intlTelInput();
        });
    </script>

    <!-- /#page-wrapper -->
   <?php require_once('../new_footer.php'); ?>



   <script type="text/javascript">
      $(document).ready(function() {
          // Initialize Select2 for existing elements
      $('.select2').select2();
      // Add Select2 to dynamically added elements
      function initializeSelect2() {
          $('.select2').select2();
      }
      // Call the function when adding new rows
      initializeSelect2();
          var max_fields      = 50; //Maximum input boxes allowed
          var wrapper         = $(".input_fields_wrap"); //Fields wrapper
          var add_button      = $(".add_field_button"); //Add button ID
         
          var x = 1; //initlal text box count
          $(add_button).click(function(e){ //on add input button click
            
              e.preventDefault();
              if(x < max_fields){ //max input box allowed
                  x++; //text box increment
                 $(wrapper).before('<tr id="append"><td>  <select class="form-control mat select2" name="material[]" id="material'+x+'" required style="width: 200px;"> <option value="">--select--</option>  <?php
         $plcqr = mysqli_query($con, "SELECT * FROM `crmwtp_product_details` WHERE   `status`='1' order by model_name ASC");
         while ($fthplc = mysqli_fetch_object($plcqr)) {
         ?>  <option value="<?php echo $fthplc->id ?>"><?php echo $fthplc->model_name ?></option> <?php }    ?>  </select>  </td>         <td><input type="text" name="hsn[]" id="hsn"  value=""  class="form-control" autocomplete="off" required></td>    <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value=""  class="form-control" autocomplete="off" required onkeyup="return getValues();" onkeypress="ValidateNumberOnly();"></td> <td><input type="text" name="uom[]" id="uom"  value=""  class="form-control" autocomplete="off" required></td>  <td><input type="text" name="rate[]" id="rate"  value=""  class="form-control rate tcc" autocomplete="off" required onkeyup="return getValues();" >    <input type="hidden" name="amnt[]" id="amnt"  value=""  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" >  <input type="hidden" name="minrate[]" id="minrate"  value=""  class="form-control minrate tcc minrateget" autocomplete="off" required onkeyup="return getValues();"></td>    <td>     <select class="form-control igst tcc" name="igst[]" id="igst" onchange="return getValues();" style="width: 80px;" >         <option value="">--select--</option>  <?php     $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Integrated' and `iotyp`='Output' and  `status`='1'");   while ($fthplc = mysqli_fetch_object($plcqr)) { ?> <option value="<?php echo $fthplc->intstrate ?>"><?php echo $fthplc->gstslab ?></option> <?php   }      ?>   </select>       <input type="hidden" name="igst_amnt[]" id="igst_amnt"  value=""  class="form-control igst_amnt" autocomplete="off" onkeyup="return getValues();" >  </td>  <td> <select class="form-control gst tcc" name="cgst[]" id="cgst" onchange="return getValues();" style="width: 80px;" >            <option value="">--select--</option>     <?php $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Central' and `iotyp`='Output' and `status`='1'");  while ($fthplc = mysqli_fetch_object($plcqr)) { ?> <option value="<?php echo $fthplc->intstrate ?>"><?php echo $fthplc->gstslab ?></option> <?php   }  ?>  </select>   <input type="hidden" name="cgst_amnt[]" id="cgst_amnt"  value=""  class="form-control cgst_amnt" autocomplete="off" onkeyup="return getValues();" >    </td> <td>  <select class="form-control gst tcc" name="sgst[]" id="sgst" onchange="return getValues();" style="width: 80px;"  > <option value="">--select--</option>   <?php $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='State' and `iotyp`='Output' and `status`='1'");    while ($fthplc = mysqli_fetch_object($plcqr)) {     ?> <option value="<?php echo $fthplc->intstrate ?>"><?php echo $fthplc->gstslab ?></option> <?php   }  ?>  </select>   <input type="hidden" name="sgst_amnt[]" id="sgst_amnt"  value=""  class="form-control sgst_amnt" autocomplete="off" onkeyup="return getValues();" >     </td>  <td><input type="text" name="totalgst_amnt[]" id="totalgst_amnt"  value=""  class="form-control totalgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>    <td><input type="text" name="totl_amnt[]" id="totl_amnt"  value=""  class="form-control totl_amnt" autocomplete="off" onkeyup="return getValues();" style="width: 80px;"  readonly=""></td> <td><button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></td>  </tr>'); //add input box
          initializeSelect2();
          } 
          setmatvalue();
           /*$('#material'+x).selectize({
                    sortField: 'text'
                });*/
           setGST();
           $('select[name="sgst[]"]').addClass('cursor');
           
          });
         
          $(document).on("click",".remove_field", function(e){ //user click on remove text
              e.preventDefault(); 
              $(this).closest('#append').remove();
              getTotal();
               x--;
          })
          
      });
      function setmatvalue()
      {
      
      
      
      $('select[name="material[]"]').change(function() {
        //alert('hi');
        var used = new Set;
        $('.mat').each(function () {
          var reset = false;
          $('option', this).each(function () {
            var hide = used.has($(this).text());
            if (hide && $(this).is(':selected')) reset = true;
            $(this).prop('hidden', hide);
          });
          if (reset) $('option:not([hidden]):first', this).prop('selected', true);  
          if($('option:selected', this).text()!='--select--'){
          used.add($('option:selected', this).text());
            }
        });
      }).trigger('change'); // run at load
      }
      
      $(document).on("change",".mat", function(e){ //user click on remove text
           var matid= $(this).val();
           var wrwp=$(this);
           var transpt= 3;
           var distns= '';
           var type= 'dis';
             if(matid!=''){
                $.ajax({
                    url:"getmaterialdetails.php",
                    data:{matid:matid,transpt:transpt,distns:distns,type:type},
                    type:'POST',
      
                    success:function(response) {
      
                      var resp = JSON.parse($.trim(response));
      
                       $(wrwp).closest('#append').find('#hsn').val(resp['hsn']);
                       $(wrwp).closest('#append').find('#uom').val(resp['uom']);
                       $(wrwp).closest('#append').find('#rate').val(resp['rate']);
                       $(wrwp).closest('#append').find('#minrate').val(resp['minrate']);
      
      
                    }
      
                  });
                
                getValues();
              }
            });
      
      $(document).on("blur",".rate", function(e){ //user click on remove text
              var rate=parseFloat($(this).val());
              var minrate  =  parseFloat($(this).closest('#append').find('#minrate').val());
              if(rate<minrate)
              {
                alert('Rate Should not less than minimum rate.  Special approval must be needed for this rate');
                $('#no_approval').val(2);
                $(this).closest('#append').find('#rate').val('');
              }
      
            });
   </script> 
   <script type="text/javascript">
     function ValidateNumberOnly()
      {
      if ((event.keyCode < 48 || event.keyCode > 57)) 
      {
         event.returnValue = false;
      }
      }
     $(document).ready(function () {
      $('.igst').addClass('cursor');
      $('.gst').addClass('cursor');
      $('.tcc').attr('readonly',true);
       $(document).on("click",".checkbtntt", function(e){ //user click on remove text
          if($(this).prop('checked')==true){
            $(this).closest('tr').find('.tcc').attr('readonly',false);
          }
          else{
            $(this).closest('tr').find('.tcc').attr('readonly',true).val('');
          }
          getValues();
        });
        /*$('#material').selectize({
            sortField: 'text'
        });*/
     
         $(document).on("change",".gst", function(e){ //user click on remove text
          $(this).closest('tr').find('.gst').val($(this).val());
          $(this).closest('tr').find('#sgst').addClass('cursor');
          getValues();
        });
     });
   </script>     
   <script>
    //   $(document).ready(function(){
    //      $('#customer_id').selectize();
    //      $('#material').selectize();
    //   });
      function getValues() {
      
          var igst_amnt = 0;
          var cgst_amnt = 0;
          var sgst_amnt = 0;
          var totalgst_amnt = 0;
          var amount = 0;
      
        var obj = document.getElementsByTagName("*");
        //var objsel = document.getElementsByTagName("select");
        
        for(var i=0; i<obj.length; i++) {
      
      
      
           if(obj[i].name == "ordr_qnty[]"){ 
            var ordr_qnty = obj[i].value;
            }
         
           if(obj[i].name == "rate[]"){
            var rate = obj[i].value;
      
           }
          if(obj[i].name == "amnt[]"){
            var amnt = obj[i].value;
           }
           //alert(obj[i].name);
           if(obj[i].name == "igst[]"){
            var igst = obj[i].value;
            //alert(igst);
           }
          
           if(obj[i].name == "cgst[]"){
            var cgst = obj[i].value;
             
           }
           
           if(obj[i].name == "sgst[]"){
            var sgst = obj[i].value;
            
           }
           
           
         
          
          if(obj[i].name == "amnt[]") {
            if(ordr_qnty > 0 && rate > 0){
              obj[i].value = (ordr_qnty * rate).toFixed(2);
              var amount = obj[i].value;
           
            }
            else{
              obj[i].value =0 ;
              var amount = 0;
            }
          }
          
         
           if(obj[i].name == "igst_amnt[]") {
              //alert(igst);
            if(rate > 0 &&  ordr_qnty > 0 && amount > 0 && igst > 0 ){
      
              obj[i].value = (parseFloat(amount) * igst/100).toFixed(2);
              var igst_amnt = obj[i].value;
           
            }
           
            else{
             obj[i].value = 0;
            }
          }
          if(obj[i].name == "cgst_amnt[]") {
            if(rate > 0 &&  ordr_qnty > 0 && amount > 0 && cgst > 0 ){
              obj[i].value = (parseFloat(amount) * cgst/100).toFixed(2);
              var cgst_amnt = obj[i].value;
           
            }
           
            else{
             obj[i].value = 0;
            }
          }
          if(obj[i].name == "sgst_amnt[]") {
            if(rate > 0 &&  ordr_qnty > 0 && amount > 0 && sgst > 0 ){
              obj[i].value = (parseFloat(amount) * sgst/100).toFixed(2);
              var sgst_amnt = obj[i].value;
           
            }
           
            else{
             obj[i].value = 0;
            }
          }
          if(obj[i].name == "totalgst_amnt[]") {
            if(rate > 0 &&  ordr_qnty > 0 && amount > 0 ){
              if(rate > 0 &&  ordr_qnty > 0 && amount > 0 && cgst > 0 && sgst > 0 && cgst_amnt > 0 && sgst_amnt > 0)//
              {
                obj[i].value = (parseFloat(cgst_amnt)+parseFloat(sgst_amnt)).toFixed(2);
                var totalgst_amnt = obj[i].value;
             
              }
              else if(rate > 0 &&  ordr_qnty > 0 && amount > 0 && igst > 0 && igst_amnt > 0) //
              {
                obj[i].value = (parseFloat(igst_amnt)).toFixed(2);
                var totalgst_amnt = obj[i].value;
              }
              else{
               obj[i].value = 0;
               var totalgst_amnt = 0;
              }
           
            }
      
           
            else{
             obj[i].value = 0;
            }
          }
      
          if(obj[i].name == "totl_amnt[]") {
            if(amount > 0 && rate > 0  ){  //&& totalgst_amnt > 0 && (cgst > 0 || sgst > 0 || igst > 0)
      
              obj[i].value = (parseFloat(amount) + parseFloat(totalgst_amnt)).toFixed(2);
              
           
            }
            else{
              obj[i].value = 0;
            }
          }
      
      
        
        }
      }
   </script>
   <script>
      $(document).on("keyup change", function() { //input type added due to multiple field key up......
      
             getTotal();
      
      
          });
      function getTotal()
      {
       var totaligst = 0;
        var totalcgst = 0;
        var totalsgst = 0;
        var grandgst = 0;
        var grandtotal = 0;
      
        $(".igst_amnt").each(function(){
      
            totaligst += +$(this).val();
      
        });
        $(".cgst_amnt").each(function(){
      
            totalcgst += +$(this).val();
      
        });
        $(".sgst_amnt").each(function(){
      
            totalsgst += +$(this).val();
      
        });
        $(".totalgst_amnt").each(function(){
      
            grandgst += +$(this).val();
      
        });
        $(".totl_amnt").each(function(){
      
            grandtotal += +$(this).val();
      
        });
       
      
        $(".totaligst_amnt").val(totaligst.toFixed(2));
        $(".totalcgst_amnt").val(totalcgst.toFixed(2));
        $(".totalsgst_amnt").val(totalsgst.toFixed(2));
        $(".grandgst_amnt").val(grandgst.toFixed(2));
        $(".grandtotal_amnt").val(grandtotal.toFixed(2));
      }
   </script>
   
  




