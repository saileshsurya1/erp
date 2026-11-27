<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_POST['updispatch'])){

$last_id_qry = mysqli_query($con,"SELECT challan_no  FROM crmmed_dispatch_details order by id DESC limit 1;");
$count = mysqli_num_rows($last_id_qry);

if($count >= 1) {
$get_last_id = mysqli_fetch_object($last_id_qry);

$q_no = $get_last_id->challan_no; 

$get_last = explode("/", $q_no);

$inc_id= $get_last[3]+1;

} 
else {

$inc_id= 1;

}
                          
 if (date('m') > 3) 
  { $year = date('Y')."-".(date('y') +1); } 
else { $year = (date('Y')-1)."-".date('y'); } 
 



$date=date('Y-m-d');
$do_no=$_POST['do_no'];
$po_no=$_POST['po_no'];
$customer_id = $_POST['customer_id'];
$chalan_date=$_POST['date'];

$shipping_contperson=$_POST['shipping_contperson'];
$shipping_country=$_POST['shipping_country'];
$shipping_address=$_POST['shipping_address'];
$shipping_city=$_POST['shipping_city'];
$shipping_state=$_POST['shipping_state'];
$shipping_pin=$_POST['shipping_pin'];
$shipping_phone=$_POST['shipping_phone'];
$shipping_fax=$_POST['shipping_fax'];

$delivery_schedule=mysqli_real_escape_string($con, $_POST['delivery_schedule']);
$transporter=mysqli_real_escape_string($con, $_POST['transporter']);
$gstin_no=$_POST['gstin_no'];
$lr_no=$_POST['lr_no'];
$vehicle_no=mysqli_real_escape_string($con, $_POST['vehicle_no']);
$rc_status=mysqli_real_escape_string($con, $_POST['rc_status']);
$driver_name=mysqli_real_escape_string($con, $_POST['driver_name']);
$driver_no=mysqli_real_escape_string($con, $_POST['driver_no']);
$mode=mysqli_real_escape_string($con, $_POST['mode']);
$alt_no=mysqli_real_escape_string($con, $_POST['alt_no']);
$dl_no=mysqli_real_escape_string($con, $_POST['dl_no']);
$dl_status=mysqli_real_escape_string($con, $_POST['dl_status']);

$status = '1';
$challan_no='SI/'.$year.'/CHALLAN/'.$inc_id;
$created_on = date('Y-m-d H:i:s');
$created_by=$_POST['enter_by'];


 $query = "UPDATE  `crmmed_dispatch_details` SET  `shipping_contperson`= '$shipping_contperson',`shipping_country`='$shipping_country',`shipping_address`='$shipping_address',`shipping_city`='$shipping_city',`shipping_state`='$shipping_state',`shipping_pin`='$shipping_pin',`shipping_phone`='$shipping_phone',`shipping_fax`='$shipping_fax',`transporter`='$transporter',`gstin_no`='$gstin_no',`lr_no`='$lr_no',`vehicle_no`='$vehicle_no',`mode`='$mode',`rc_status`='$rc_status',`driver_name`='$driver_name',`driver_contno`='$driver_no',`driver_altno`='$alt_no',`dl_no`='$dl_no',`dl_status`='$dl_status' WHERE id='".$_GET['id']."' "; 

$sql = mysqli_query($con, $query);




if($sql){
$inser_id=$_GET['id'];

      $nm = count($_POST['material']);
    
      for ($i=0; $i <$nm ; $i++) { 

        $material = $_POST['material'][$i];
      
       
        $qty_disp = $_POST["qty_disp"][$i];
         if($qty_disp!='')
        {

          $sql3 = "SELECT x.*,x.`id` as did FROM `crmmed_dispatch_items` x ,crmmed_dispatch_details y  WHERE y.`id`='".$_GET['id']."' and x.`material_id`='$material' and x.`dispatch_id`=y.`id`  ";
          $res3 = mysqli_query($con, $sql3);
          $row3 = mysqli_fetch_object($res3);
          $num3=mysqli_num_rows($res3);
          if($num3>0){
            $quote_qry = mysqli_query($con,"UPDATE `crmmed_dispatch_items` SET  `dispatch_qty`='$qty_disp' WHERE id='".$row3->did."'");
              }
          else{
             $quote_qry = mysqli_query($con,"INSERT INTO `crmmed_dispatch_items`(`dispatch_id`,`do_id`,`so_no`, `material_id`, `dispatch_qty`,`status`) VALUES ('$inser_id','$do_no','$po_no','$material','$qty_disp','1')");
             }
        }

       
      }
      //challan amount updated
    $total_amt = 0;
  $result2 = mysqli_query($con,"SELECT x.*,y.* FROM `crmmed_po_items` x,crmmed_dispatch_items y ,crmmed_po_details z WHERE   x.`status`='1'  AND z.`id`=x.`po_id` AND  z.`ref_id`=y.`so_no`  AND  y.`material_id`=x.`material_id` AND y.`dispatch_id`='$inser_id' ORDER BY x.`id` ASC ");
           while($row2=mysqli_fetch_object($result2))
           {
              $amount=$row2->dispatch_qty*$row2->rate;
              $igst=($amount*$row2->igst)/100;
              $cgst=($amount*$row2->cgst)/100;
              $sgst=($amount*$row2->sgst)/100;
              $tot_gst=$igst+$cgst+$sgst;
              $tot_amount=$amount+$tot_gst;
                
              $total_amt+=$tot_amount;
          }
        $querychln=mysqli_query($con,"UPDATE crmmed_dispatch_details SET `challan_amount`='$total_amt' WHERE id='$inser_id'");
        //Chalan amount end
   
}

if($sql){

  $msg = "Dispatch Updated Successfully.";
  header("Location: dispatch_details.php?msg=$msg");
}
else{

  $msg = "Dispatch  Updated failed ";
  header("Location: dispatch_details.php?msg=$msg");
}
}

if(isset($_POST['updtchalln'])){
    $dispatchid=$_GET['id'];
    $is_tcs = $_POST['istcs'];
    $tcs_id = $_POST['subtypes'];
    $tcs_per = $_POST['tcsprcnt'];
    $tcs_amt = $_POST['tcstot'];
    $created_on = date('Y-m-d H:i:s');
    $created_by=$_POST['enter_by'];

    //invoice attach
    $attach_invoice=($_FILES['invoice_attach']['name'])?time().$_FILES['invoice_attach']['name']:'';
    $attach_waybill=($_FILES['way_bill']['name'])?time().$_FILES['way_bill']['name']:'';
    $invoice_no=$_POST['invoice_no'];
    $inv_date=$_POST['invoice_date'];

    $nm = count($_POST['material_name']);
    
      for ($i=0; $i <$nm ; $i++) { 

        $material = $_POST['material_name'][$i];
        $material_type=2;
        
       
        $hsn = $_POST["hsn_code"][$i];
        $uom = $_POST["uom"][$i];
        $ordr_qnty = $_POST["qty"][$i];
        $rate = $_POST["rate"][$i];
        $amnt = $_POST["amnt"][$i];
        $igst = $_POST["igst"][$i];
        $cgst = $_POST["cgst"][$i];
        $sgst = $_POST["sgst"][$i];
        $igst_amt = $_POST["igstamnt"][$i];
        $cgst_amt = $_POST["cgstamnt"][$i];
        $sgst_amt = $_POST["sgstamnt"][$i];
        $total_gst = $_POST["gstamnt"][$i];
        $total_amt = $_POST["totalamnt"][$i];


        $quote_qry = mysqli_query($con,"INSERT INTO `crmmed_dispatch_otheritems`(`dispatch_id`, `material_id`,`material_type`,`uom`,`hsn`, `qty`,  `rate`, `amount`, `igst`, `cgst`, `sgst`, `igst_amt`, `cgst_amt`, `sgst_amt`,`total_gst`, `total_amt`,`created_by`,`created_date`,`status`) VALUES ('$dispatchid','$material','$material_type','$uom','$hsn','$ordr_qnty','$rate','$amnt','$igst','$cgst','$sgst','$igst_amt','$cgst_amt','$sgst_amt','$total_gst','$total_amt','$created_by','$created_on',1)");
      }

      $querytcs=mysqli_query($con,"UPDATE crmmed_dispatch_details SET `is_tcs`='$is_tcs',`tcs_id`='$tcs_id',`tcs_per`='$tcs_per',`tcs_amt`='$tcs_amt',`invoice_attach`='$attach_invoice',`waybill_attach`='$attach_waybill',`invoice_no`='$invoice_no',`invoice_date`='$inv_date' WHERE id='$dispatchid'");
      //attachment upload
      move_uploaded_file($_FILES['invoice_attach']['tmp_name'], 'upload/invoice_attachment/'.$attach_invoice);
      move_uploaded_file($_FILES['way_bill']['tmp_name'], 'upload/waybill-attachment/'.$attach_waybill);

      $msg = "Challan update  Successfully.";
      header("Location: dispatch_details.php?msg=$msg");
  }

if(isset($_GET['id'])){

  $sqldis="SELECT * FROM crmmed_dispatch_details WHERE id ='".$_GET['id']."'";
  $resdis=mysqli_query($con,$sqldis);
  $rowdis=mysqli_fetch_object($resdis);

  //basic total amount

   $basic_total = 0;
   $total_amt = 0;
  $result2 = mysqli_query($con,"SELECT x.*,y.*,z.bill_type FROM `crmmed_po_items` x,crmmed_dispatch_items y ,crmmed_po_details z WHERE   x.`status`='1'  AND z.`id`=x.`po_id` AND  z.`ref_id`=y.`so_no`  AND  y.`material_id`=x.`material_id` AND y.`dispatch_id`='".$_GET['id']."' ORDER BY x.`id` ASC ");
           while($row2=mysqli_fetch_object($result2))
           {
              $amount=$row2->dispatch_qty*$row2->rate;
                
              $basic_total+=$amount;

                $igst=($amount*$row2->igst)/100;
                $cgst=($amount*$row2->cgst)/100;
                $sgst=($amount*$row2->sgst)/100;
                $tot_gst=$igst+$cgst+$sgst;
                $tot_amount=$amount+$tot_gst;
                  
                $total_amt+=$tot_amount;
                $bill_type=$row2->bill_type;
          }

}


 ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Update  Dispatch Details :"; } else { echo "Add Dispatch Dettails :" ;} ?> : Suryam Group</title>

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

        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
   

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->
    
        <link rel="shortcut icon" href="../images/favicon.png" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous">
        <!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2,#datetimepicker3').datetimepicker({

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
              
            $("#dispatch").click(function(){
             
            var do_no = $("#do_no").val();

            
            if( do_no ==''){
            $('#customer_id').css("border","1px solid #D3D3D3");

            $('#do_no').css("border","2px solid #ec1313");
            alert("Select DO Number.");
            $('#do_no').focus();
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
   
      var do_no = $("#do_no").val();

      if(do_no != "") {
        $.ajax({
          url:"getdodetails.php",
          data:{do_no:do_no},
          type:'POST',

          success:function(response) {

            var resp = JSON.parse($.trim(response));

            $('#po_no').html(resp['so_no']);
            $('#po_contact').val(resp['so_contact']);
            $('#po_cell').val(resp['so_cell']);
            $('#datetimepicker1').val(resp['so_date']);
            $('#datetimepicker2').val(resp['do_date']);
            $('#factory').val(resp['factory']);
            $('#customer_id').val(resp['customer']);
            $('#delivery_schedule').val(resp['delivery_schdl']);
            $('#company_address').val(resp['company_addr']);
            getFactorydetails();
            getGstState();
            setGST();
            //getCustomeraddress();
            //getPoItems();

          }

        });

      } 
      else if(do_no ==''){
        getFactorydetails();
        getGstState();
        setGST();
        //getCustomeraddress();
        // getPoItems();
          $('#po_no').html('');
         $('#po_contact').val('');
         $('#po_cell').val('');
         $('#datetimepicker1').val('');
         $('#datetimepicker2').val('');
         $('#customer_id').val('');
         $('#factory').val('');
         $('#delivery_schedule').val('');
         $('#company_address').val('');
      }

  });
function getFactorydetails()
{
  var factory = $('#factory').val();

      if(factory != "") {
        $.ajax({
          url:"getfactorydetails.php",
          data:{factory:factory},
          type:'POST',

          success:function(response) {

            var resp = JSON.parse($.trim(response));

            $('#factory_contact').val(resp['factory_contact']);
            $('#factory_cell').val(resp['factory_cell']);


          }

        });

      } 
      else if(factory ==''){
         
         $('#factory_contact').val('');
         $('#factory_cell').val('');

      }
}
function getCustomeraddress()
{
   var customer = $('#customer_id').val();
   var do_no = $('#do_no').val();

      if(customer != "") {
        $.ajax({
          url:"get_soaddresslist.php",
          data:{custmr_id:customer,do_no:do_no},
          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            $('#add_resp').html(resp);


          }

        });

      } 
      else if(customer ==''){
         
         $('#add_resp').html(resp);

      }
}
function getPoItems()
{
  var do_no = $('#do_no').val();
  if(do_no != "") {
        $.ajax({
          url:"get_doitems.php",
          data:{do_no:do_no},
          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            $('#poitem_list').html(resp);


          }

        });

      } 
      else if(do_no ==''){
         
         $('#poitem_list').html('');

      }
  
}
function getGstState()
{
  var customeradid = $('#company_address').val();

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
}
function setGST()
{
  var cu_sid=$('#cu_sid').val();
  var co_sid=$('#co_sid').val();
  if(co_sid !='' && cu_sid !=''){
    if(cu_sid==co_sid)
    {
      $('.igst').addClass('cursor');
      $('.gst').removeClass('cursor');
    }
    else{
      $('.gst').addClass('cursor');
      $('.igst').removeClass('cursor');
    }
  }
}
</script>


<style type="text/css">
  .cursor{
    pointer-events: none;
    opacity: 0.4;
  }
</style>
    </head>
    <body>

  <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Dispatch Details :"; } else { echo "Add Dispatch Details :" ;} ?> </h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
               <span style="float:right;">
                            <a href="dispatch_details.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span> 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->      
                <?php if(isset($_GET['msg'])) { $msg = $_GET['msg']; echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                        <fieldset><legend><h5><b>Basic:</b></h5></legend>


                            <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">

                                   <span style="text-align:center;color:#2e5f77;"><h3><u>Dispatch Edit</u></h3></span>
                              
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                              
                                </div>
                            </div>
                          </div>
                          <div class="col-lg-12">
                             <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="date">Date</label>

                                       <input type="text" name="date" id="date" placeholder="YYYY-MM-DD" value="<?php echo date('Y-m-d'); ?>"  class="form-control datepicker" autocomplete="off" readonly>


                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="do_no">DO No</label>
                                     <select name="do_no" id="do_no"  class="form-control cursor" readonly>

                                     <?php
                                        $eq = "SELECT * FROM `crmmed_solist` WHERE `status`='1' AND `so_status`='1'  AND `id`='".$rowdis->do_id."'";
                                        $efq=mysqli_query($con,$eq); 

                                        while ($egq = mysqli_fetch_object($efq))
                                            { 
                                          echo '<option value="'. $egq->id . '">' . $egq->so_no.'</option>';
                                            }
                                      ?>
                                       </select>

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="po_no">SO No</label>
                                     <select name="po_no" id="po_no"  class="form-control cursor" readonly>
                                        <option value="">--Select--</option>
                                       </select>

                                    
                                </div>
                            </div>
                             
                            </div>
                          <div class="col-lg-12">
                             <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="enter_by">Entered By</label>
                                      <select name="enter_by" id="enter_by"  class="form-control cursor" readonly>

                                       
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
                            

                             <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="so_date">DO Date</label>
                                       <input type="text" name="so_date" id="datetimepicker2" placeholder="YYYY-MM-DD" value=""  class="form-control datepicker" autocomplete="off" readonly="" >

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="so_date">SO Date</label>
                                       <input type="text" name="so_date" id="datetimepicker1" placeholder="YYYY-MM-DD" value=""  class="form-control datepicker" autocomplete="off"  readonly="">

                                    
                                </div>
                            </div>
                             
                            
                             
                            
                            
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="factory">Factory</label>

                                       <select name="factory" id="factory"  class="form-control cursor" readonly>
                                        <option value="">--Select--</option>
                                      <?php $orgn = mysqli_query($con,"SELECT * FROM `crmmed_factory` WHERE `status` = '1'  ");
                                        
                                           while ($rowadd = mysqli_fetch_object($orgn)) { 
                                             
                                               echo "<option value='" . $rowadd->id ."'>" . $rowadd->factory_name."</option>";
                                            } ?>
                                    
                                   
                                     
                                    </select>


                                </div>
                            </div>
                              <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="factory_contact">Factory Contact</label>
                                        <input type="text" name="factory_contact" id="factory_contact"  value=""  class="form-control" autocomplete="off"  readonly="">

                                    
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="po_contact">Contact</label>
                                        <input type="text" name="po_contact" id="po_contact"  value=""  class="form-control" autocomplete="off" readonly="" >

                                    
                                </div>
                            </div>
                             
                           
                          </div>

                          <div class="col-lg-12">
                             <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="customer_id">Customer Name</label>
                                      <select name="customer_id" id="customer_id"  class="form-control cursor" readonly>

                                       
                                    <option value="">--Select--</option>
                                    <?php 
                                      $sql = "SELECT x.* FROM `fin_customers` x WHERE x.`status` = '1' AND x.`cust_status`='1'   ";
                                        $res = mysqli_query($con, $sql);
                                          if(mysqli_num_rows($res) > 0) {
                                            while($row = mysqli_fetch_object($res)) {

                                              echo "<option value='".$row->id."'>".$row->companynm."</option>"; 

                                            }
                                        } 
                                     ?>
                                    
                                    </select>
                                    
                                    <input type="hidden" name="company_address" id="company_address">
                                    <input type="hidden" name="co_sid" id="co_sid">
                                    
                                </div>
                            </div>
                             <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="factory_cell">Factory Cell</label>
                                        <input type="text" name="factory_cell" id="factory_cell"  value=""  class="form-control" autocomplete="off" readonly="" >

                                    
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="po_cell">Cell</label>
                                        <input type="text" name="po_cell" id="po_cell"  value=""  class="form-control" autocomplete="off" readonly="" >
                                         <input type="hidden" name="bill_type" id="bill_type" value="<?php echo $bill_type; ?>">
                                    
                                </div>
                            </div>
                        
                           
                           
                          </div>
                          <?php if($bill_type==1){ ?>
                          <div class="col-lg-12">
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="invoice_no">Invoice No</label>
                                        <input type="text" name="invoice_no" id="invoice_no"  value=""  class="form-control" autocomplete="off" required="" >
                                    
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="invoice_date">Invoice Date</label>
                                        <input type="text" name="invoice_date" id="datetimepicker3"  value=""  class="form-control" autocomplete="off" required="" >
                                       
                                    
                                </div>
                            </div>
                          </div>
                        <?php } ?>
                          <div class="col-lg-12">
                              <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="customer_id">DELIVERY SCHEDULE </label>
                                    
                                </div>
                            </div>
                             <div class="col-lg-9">
                                <div class="form-group">
                                     <input type="text" class="form-control" name="delivery_schedule" id="delivery_schedule" readonly="">
                                    
                                </div>
                            </div>
                            </div>
                          
                         <div class="col-lg-12" id="add_resp">
                             <?php 
                               $sql_fetch = mysqli_query($con,"SELECT x.*, y.fullname, z.sname,a.typenm,b.subtypenm FROM `fin_customers` x, `mstr_emp` y, `prj_state` z,fin_grouping_type a, fin_grouping_subtype b WHERE x.`created_by`=y.`id` AND x.`supplyplace`=z.`id` AND x.`status`='1' AND x.`group_type`=a.`id` AND x.`group_subtype`=b.`id` AND x.`id`=".$rowdis->customer);

                                $fetch = mysqli_fetch_object($sql_fetch);

                                
                                
                                 ?>

                                <div class="col-lg-12">
                                    <div class="col-lg-6">
                                      <h5><strong style="text-decoration: underline; color: #465213;">BILLING ADDRESS</strong></h5>
                                      <div class="row">
                                        <div class="col-lg-3">
                                          <label>Contact Person: </label>
                                        </div>
                                        <div class="col-lg-9">
                                          <?php echo $fetch->prmcontnm; ?>
                                        </div>
                                      </div>
                                      <div class="row">
                                        <div class="col-lg-3">
                                          <label>Country: </label>
                                        </div>
                                        <div class="col-lg-9">
                                          <?php echo $fetch->bilcntry; ?>
                                        </div>
                                      </div>
                                      <div class="row">
                                        <div class="col-lg-3">
                                          <label>Address: </label>
                                        </div>
                                        <div class="col-lg-9">
                                          <?php echo $fetch->biladd; ?>
                                        </div>
                                      </div>
                                      <div class="row">
                                        <div class="col-lg-3">
                                          <label>City: </label>
                                        </div>
                                        <div class="col-lg-9">
                                          <?php echo $fetch->bilcity; ?>
                                        </div>
                                      </div>
                                      <div class="row">
                                        <div class="col-lg-3">
                                          <label>State: </label>
                                        </div>
                                        <div class="col-lg-9">
                                          <?php echo getStateName($con,$fetch->bilstate); ?>
                                          <input type="hidden" name="cu_sid" id="cu_sid" class="form-control" value="<?php echo $fetch->bilstate; ?>">
                                        </div>
                                      </div>
                                      <div class="row">
                                        <div class="col-lg-3">
                                          <label>Zip Code: </label>
                                        </div>
                                        <div class="col-lg-9">
                                          <?php echo $fetch->bilzip; ?>
                                        </div>
                                      </div>
                                      <div class="row">
                                        <div class="col-lg-3">
                                          <label>Phone: </label>
                                        </div>
                                        <div class="col-lg-9">
                                          <?php echo $fetch->bilphone; ?>
                                        </div>
                                      </div>
                                      <div class="row">
                                        <div class="col-lg-3">
                                          <label>Fax: </label>
                                        </div>
                                        <div class="col-lg-9">
                                          <?php echo $fetch->bilfax; ?>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="col-lg-6">
                                      <h5><strong style="text-decoration: underline; color: #465213;">SHIPPING ADDRESS</strong></h5>
                                      <div class="row">
                                        <div class="col-lg-3">
                                          <label>Contact Person: </label>
                                        </div>
                                        <div class="col-lg-9">
                                          <input type="text" name="shipping_contperson" class="form-control" value="<?php echo $rowdis->shipping_contperson; ?>" readonly>
                                        </div>
                                      </div>
                                      <div class="row">
                                        <div class="col-lg-3">
                                          <label>Country: </label>
                                        </div>
                                        <div class="col-lg-9">
                                          <input type="text" name="shipping_country" class="form-control" value="<?php echo $rowdis->shipping_country; ?>" readonly>
                                        </div>
                                      </div>
                                      <div class="row">
                                        <div class="col-lg-3">
                                          <label>Address: </label>
                                        </div>
                                        <div class="col-lg-9">
                                          <input type="text" name="shipping_address" class="form-control" value="<?php echo $rowdis->shipping_address; ?>" readonly>
                                        </div>
                                      </div>
                                      <div class="row">
                                        <div class="col-lg-3">
                                          <label>City: </label>
                                        </div>
                                        <div class="col-lg-9">
                                          <input type="text" name="shipping_city" class="form-control" value="<?php echo $rowdis->shipping_city; ?>" readonly>
                                        </div>
                                      </div>
                                      <div class="row">
                                        <div class="col-lg-3">
                                          <label>State: </label>
                                        </div>
                                        <div class="col-lg-9">
                                           <select class="form-control selectized cursor" name="shipping_state" id="shipping_state" readonly>
                                            <?php
                                                $stid = $rowdis->shipping_state;
                                                $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
                                                $fthst = mysqli_fetch_object($splyqr);
                                                echo "<option value='".$fthst->id."'>".$fthst->sname."</option>";
                                            ?>
                                            <option value="">--- Select ---</option>
                                            <?php
                                              $plcqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");
                                              while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                echo "<option value='".$fthplc->id."'>".$fthplc->sname."</option>";
                                              }
                                            ?>
                                          </select>
                                         <!-- <input type="text" name="shipping_state" class="form-control" value="<?php echo $fetch->shpstate; ?>"> --> 
                                        </div>
                                      </div>
                                      <div class="row">
                                        <div class="col-lg-3">
                                          <label>Zip Code: </label>
                                        </div>
                                        <div class="col-lg-9">
                                          <input type="text" name="shipping_pin" class="form-control" value="<?php echo $rowdis->shipping_pin; ?>" readonly>
                                        </div>
                                      </div>
                                      <div class="row">
                                        <div class="col-lg-3">
                                          <label>Phone: </label>
                                        </div>
                                        <div class="col-lg-9">
                                          <input type="text" name="shipping_phone" class="form-control" value="<?php echo $rowdis->shipping_phone; ?>" readonly>
                                        </div>
                                      </div>
                                      <div class="row">
                                        <div class="col-lg-3">
                                          <label>Fax: </label>
                                        </div>
                                        <div class="col-lg-9">
                                         <input type="text" name="shipping_fax" class="form-control" value="<?php echo $rowdis->shipping_fax; ?>" readonly>
                                        </div>
                                      </div>
                                    </div>
                                    <br>
                                  </div>

                            </div>

                            
                            <div class="col-lg-12">

                                 <div class="table table-responsive table-bordered">
                                    <table class="table table-bordered" >
                                        <thead> 

                                          <tr> 
                                              <th><input type="checkbox" name="selectall" class="checkall" value="all" disabled></th>
                                              <th>SlNo</th>
                                              <th>Material</th>
                                              <th>UOM</th>
                                              <th>HSN</th>
                                              <th>DO Qty</th>
                                              <th>Dispatch</th>
                                              <th>Balance</th>
                                              

                                          </tr> 
                                          <?php
                                             $result = mysqli_query($con,"SELECT x.*,c.*,m.`model_name` FROM `crmmed_solist` x,crmmed_soitems c,crmmed_product_details m WHERE  x.`id`='".$rowdis->do_id."' AND x.`status`='1'  AND c.`so_id`=x.`id` AND c.`material_id`=m.`id` ORDER BY x.`id` DESC ");
                                            $i=1;
                                             while ($row=mysqli_fetch_object($result)) {

                                                $matid=$row->material_id;
                                                $po_no=$row->po_no;

                                                $sql2 = "SELECT * FROM `crmmed_po_items` x ,crmmed_po_details y  WHERE y.`po_no`='$po_no' and x.`material_id`='$matid' and x.`po_id`=y.`id`  ";
                                                $res2 = mysqli_query($con, $sql2);
                                                $row2 = mysqli_fetch_object($res2);

                                                $sql3 = "SELECT * FROM `crmmed_dispatch_items` x ,crmmed_dispatch_details y  WHERE x.`dispatch_id`='".$rowdis->id."' and x.`material_id`='$matid' and x.`dispatch_id`=y.`id`  ";
                                                $res3 = mysqli_query($con, $sql3);
                                                $row3 = mysqli_fetch_object($res3);
                                                $num3=mysqli_num_rows($res3);
                                                if($num3>0){
                                                  $dispatch_qty=$row3->dispatch_qty;
                                                  $material_id=$row3->material_id;
                                                }
                                                else
                                                {
                                                  $dispatch_qty='';
                                                  $material_id='';
                                                }
                                                

                                            ?>


                                            <tr>
                                                <td><input type="checkbox" name="material[]" class="checkbtntt  <?php if($material_id== $matid){  echo 'cursor';} ?>" value="<?php echo $matid; ?>" <?php if($material_id== $matid){ echo 'checked' ;} ?>></td>
                                                <td><?php echo $i; ?></td>

                                                 <td> 
                                                  <?php echo $row->model_name ?>
                                                 </td>
                                                 
                                                 <td><?php echo $row2->uom ?></td>
                                                 <td><?php echo $row2->hsn ?></td>
                                                 <td><?php echo $row->qty_apprv ?><input type="hidden" name="qty_ord[]" id="qty_ord" class="form-control" value=""></td>
                                                 <td>
                                                <?php $qty_pend= $row->qty_apprv; ?> 
                                                 <input type="hidden" name="qty_pend[]" id="qty_pend<?php echo $i;?>" class="form-control" value="<?php echo $qty_pend; ?>">
                                                    <?php if($qty_pend>0){ ?>
                                                    <input type="text" name="qty_disp[]" id="qty_appv<?php echo $i;?>" class="form-control" style="width: 100px;" onkeyup="getbalance(<?php echo $i;?>)"  value="<?php echo $dispatch_qty; ?>" readonly >
                                                <?php }else{ ?>
                                                     <input type="text" name="qty_disp[]" id="qty_appv<?php echo $i;?>" class="form-control" style="width: 100px;" onkeyup="getbalance(<?php echo $i;?>)" readonly>
                                                <?php } ?>
                                                </td>

                                                <td id="bal<?php echo $i;?>"><?php echo $row->qty_apprv-$dispatch_qty;  ?></td>
                                            </tr>
                                            <?php $i++; } ?>

                                          <input type="hidden" name="basic_total" id="basic_total" value="<?php echo $basic_total; ?>">
                                          <input type="hidden" name="total_amt" id="total_amt" value="<?php echo $total_amt; ?>" class="totl_amnt">

                                      </thead> 


                                      <tbody id="poitem_list">
                                      </tbody>
                                    </table>
                                    <div class="form-group" style="text-align:right;">
                                    <input type="button" id="addrem" name="addrem" class="btn btn-xs btn-primary" value="+ Add">
                                    </div>
                                    <table id="aptbl" class="table table-bordered " border="1">
                                      <tr>

                                       <th width="7%">SL.NO. </th>
                                       <th width="15%">MATERIAL</th>
                                        <th width="7%">UOM</th>
                                        <th width="7%">HSN CODE</th>
                                        <th width="7%">QTY </th>
                                        <th width="7%">RATE</th>
                                        <th width="7%">AMOUNT</th>
                                      <th width="7%">IGST</th>
                                      <th width="7%">CGST</th>
                                      <th width="7%">SGST</th>
                                      <th width="7%">GST TOTAL</th>
                                      <th width="10%">TOTAL AMOUNT</th>
                                      <th width="3%">ACTION</th>
                                      </tr>
                                      
                                     
                              
                                   
                              </table> 
                              <?php if($bill_type==1){ ?>    
                              <table  class="table table-bordered" border="1">         
                              <tr> 
                                <td>
                              <div class="row">

                              <div class="form-group">
                              <label for="istcs" class="col-sm-2 control-label" style="text-align:left;">Is TCS applicable:</label>
                              <div class="col-sm-4" style="padding-right:200px;">
                              <div class="input-group">
                              <select class="form-control" name="istcs" id="istcs" required onchange="getTcs()">
                              <option value="">---Select---</option> 
                              <option value="1">Yes</option>
                              <option value="0">No</option>
                              </select>
                              <div class="input-group-addon"><i class="ti-user"></i></div>
                              </div>
                              </div>
                              <div class="col-sm-6">

                              </div>
                              
                              </div>  
                              
                              </div>
                            
                              
                              </td>
                              </tr>    
                              </table> 
                              <?php } ?>        
                               <table id="tcs_list" class="table table-bordered" border="1">    
                              <tr> 
                              <td width="20%">
                              <select name="subtypes" id="subtypes" class="form-control">
                              <option value="">---Select---</option> 
                              <?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'"); 
                              while ($fthbms = mysqli_fetch_object($getbmsqr)) 
                              { 
                              ?> 
                              <option value="<?php echo $fthbms->id; ?>"><?php echo $fthbms->subtypenm; ?></option>
                              <?php 
                              } 
                              ?> 
                              </select>
                              </td>  
                              

                              <td width="20%"> 
                              <input type="text" name="tcsprcnt" id="tcsprcnt" value="0.075" required class="form-control" readonly>
                              </td>
                              
                              <td width="20%"> 
                              <input type="text" name="tcstot" id="tcstot" required class="form-control" readonly>
                              </td>
                              </tr>
                              
                              
                              
                              
                                  </table>
                                  <table width="100%" class="table table-bordered" border="1">
                                    <tr>
                                    <td width="30" style="text-align:right;">Total Amount :</td>
                                    <td width="20"><div>
                                      <input type="text" readonly style="text-align: right;" class="form-control totl_amnt" name="amt" id="amt" >
                                    <td width="30" style="text-align:right;">Grand Total :</td>
                                    <td width="20"><div>
                                      <input type="text" readonly style="text-align: right;" class="form-control" name="tam" id="tam" value="<?php echo $total_amt; ?>">
                                     </div></td>
                                    </tr>
                                    </table>

                                    </div>

                                  </div> 
                            
                            
                            
                            
                    
</fieldset>
                           <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="compny_addrss">Transporter:</label>

                                        <input type="text" name="transporter" id="transporter"  value="<?php echo $rowdis->transporter; ?>"  class="form-control" autocomplete="off" readonly >


                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="gstin_no">GSTIN  No</label>
                                        <input type="text" name="gstin_no" id="gstin_no"  value="<?php echo $rowdis->gstin_no; ?>"  class="form-control" autocomplete="off"  readonly>

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="lr_no">LR/RR  No</label>
                                        <input type="text" name="lr_no" id="lr_no"  value="<?php echo $rowdis->lr_no; ?>"  class="form-control" autocomplete="off"  readonly>

                                    
                                </div>
                            </div>
                            
                            
                          </div>
                         <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="vehicle_no">Vehicle no</label>
                                         <input type="text" name="vehicle_no" id="vehicle_no"  value="<?php echo $rowdis->vehicle_no; ?>"  class="form-control" autocomplete="off"  readonly>

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="rc_status">RC Status</label>
                                      <select name="rc_status" id="rc_status"    class="form-control cursor" readonly>
                                          <option value="">select</option>
                                          <option value="Active" <?php if($rowdis->rc_status=='Active'){ echo 'selected'; } ?>>Active</option>
                                          <option value="Inactive" <?php if($rowdis->rc_status=='Inactive'){ echo 'selected'; } ?>>Inactive</option>
                                      </select>

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="mode">Mode</label>
                                      <select name="mode" id="mode"    class="form-control cursor" readonly>
                                          <option value="">select</option>
                                          <option value="By Road" <?php if($rowdis->mode=='By Road'){ echo 'selected'; } ?>>By Road</option>
                                          <option value="By Rail" <?php if($rowdis->mode=='By Rail'){ echo 'selected'; } ?>>By Rail</option>
                                          <option value="By Ship" <?php if($rowdis->mode=='By Ship'){ echo 'selected'; } ?>>By Ship</option>
                                          <option value="By Air" <?php if($rowdis->mode=='By Air'){ echo 'selected'; } ?>>By Air</option>
                                          <option value="By Others" <?php if($rowdis->mode=='By Others'){ echo 'selected'; } ?>>By Others</option>
                                      </select>

                                    
                                </div>
                            </div>
                            
                            
                            
                          </div> 
                           <div class="col-lg-12">
                           
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="driver_name">Driver Name</label>
                                       <input type="text" name="driver_name" id="driver_name"  value="<?php echo $rowdis->driver_name; ?>"  class="form-control" autocomplete="off"  readonly>

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="driver_no">Driver No</label>
                                         <input type="text" name="driver_no" id="driver_no"  value="<?php echo $rowdis->driver_contno; ?>"  class="form-control" autocomplete="off"  readonly>

                                    
                                </div>
                            </div>
                             <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="alt_no">Alt NO:</label>

                                       <input type="text" name="alt_no" id="alt_no"  value="<?php echo $rowdis->driver_altno; ?>"  class="form-control" autocomplete="off"  readonly>


                                </div>
                            </div>
                            
                            
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="dl_no">DL No</label>
                                         <input type="text" name="dl_no" id="dl_no"  value="<?php echo $rowdis->dl_no; ?>"  class="form-control" autocomplete="off"  readonly>

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="dl_status">DL Status</label>
                                         <select name="dl_status" id="dl_status"   class="form-control cursor" readonly>
                                          <option value="">select</option>
                                          <option value="Active" <?php if($rowdis->dl_status=='Active'){ echo 'selected'; } ?>>Active</option>
                                          <option value="Inactive" <?php if($rowdis->dl_status=='Inactive'){ echo 'selected'; } ?>>Inactive</option>
                                      </select>

                                    
                                </div>
                            </div>
                            
                            
                            
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="invoice_attach">Invoice</label>
                                         <input type="file" name="invoice_attach" id="invoice_attach"  value="<?php echo $rowdis->invoice_attach; ?>"  class="form-control" autocomplete="off"  >

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="dl_status">Way Bill</label>
                                         <input type="file" name="way_bill" id="way_bill"  value="<?php echo $rowdis->waybill_attach; ?>"  class="form-control" autocomplete="off"  >

                                    
                                </div>
                            </div>
                            
                            
                            
                          </div>

                         
                           
                        
                        <div class="col-lg-12">
                                  
                                  <div class="col-lg-8">
                                <div class="form-group" style="float: right;">
                                          <label for="customer_id">&nbsp; </label>
                                        
                                        
                                    </div>
                                </div>
                                  
                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "updtchalln"; } else { echo "dispatch" ;} ?>" id="dispatch"
                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                            </div>
                    </form>

				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php');
         function getStateName($con,$stid)
            {
              $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
              $fthst = mysqli_fetch_object($splyqr);
              return $fthst->sname;
            }
         ?>
        </div>
        <!-- /#wrapper -->
        <script>
          $(document).ready(function() {
            $('#tcs_list').hide();
            $('#aptbl').hide();
            var max_fields      = 10; 
            var wrapper         = $("#aptbl"); 
            var add_button      = $("#addrem"); 
            
            var x = 0; 
            var y = 10;
            $(add_button).click(function(e){ 
          
            $('#aptbl').show();
            e.preventDefault();
                if(x < max_fields){ 
                    x++; 
              
             $(wrapper).append('<tr><td>'+x+'</td> <td> <select name="material_name[]" id="material_name" class="form-control"><option value="">---Select---</option> <?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'");  while ($fthbms = mysqli_fetch_object($getbmsqr)) {  ?>  <option value="<?php echo $fthbms->id; ?>"><?php echo $fthbms->subtypenm; ?></option> <?php   } ?> </select> </td><td><input type="text" name="uom[]" id="uom" required class="form-control"  > </td>    <td><input type="text" name="hsn_code[]" id="hsn_code" required class="form-control" > </td> <td>  <input type="text" name="qty[]" id="qty"  class="form-control" onkeyup="getValues();" ></td> <td> <input type="text" name="rate[]" id="rate" required class="form-control" onkeyup="getValues();" >  </td> <td><input type="text" name="amnt[]" id="amnt" required class="form-control" readonly> <input type="hidden" name="amntss[]" id="amntss" class="form-control"></td> <td>  <select name="igst[]" id="igst" class="form-control igst tcc" onchange="getValues()"  > <option value="">Select</option> <?php  $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Integrated' and iotyp='Output' and status='1'") or die(mysqli_error($con));  while($rsm = mysqli_fetch_array($sqs)) { $intstrate = $rsm['intstrate']; $gstslab = $rsm['gstslab']; $intstrate = (int)($intstrate); ?> <option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option><?php } ?>  </select> </td> <input type="hidden" name="igstamnt[]" id="igstamnt" class="form-control" >  class="form-control" >   <td> <select name="cgst[]" id="cgst" class="form-control gst tcc" onchange="getValues()" > <option value="">Select</option> <?php  $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='Central' and iotyp='Output' and status='1'") or die(mysqli_error($con)); while($rsm =mysqli_fetch_array($sqs))  { $intstrate = $rsm['intstrate'];  $gstslab = $rsm['gstslab'];  ?> <option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option><?php }   ?>  </select> </td> <input type="hidden" name="cgstamnt[]" id="cgstamnt"  class="form-control">class="form-control"><td> <select name="sgst[]" id="sgst" class="form-control gst tcc"  onchange="getValues()" > <option value="">Select</option> <?php   $sqs = mysqli_query($con,"select * from fin_gst_slab where taxtyp='State' and iotyp='Output' and status='1'") or die(mysqli_error($con));  while($rsm = mysqli_fetch_array($sqs))  {  $intstrate = $rsm['intstrate']; $gstslab = $rsm['gstslab'];  ?> <option value="<?php echo $intstrate; ?>"><?php echo $gstslab; ?></option><?php  } ?></select></td><input type="hidden" name="sgstamnt[]" id="sgstamnt"  class="form-control" >  class="form-control" > <td><input type="text" name="gstamnt[]" id="gstamnt" class="form-control" style="pointer-events:none;" readonly></td> <td><input type="text" name="totalamnt[]" id="totalamnt" class="form-control total_amnt" style="pointer-events:none;" readonly></td> <td class="remove_field"><button class="btn btn-xs btn-danger" style="margin-top: 5px;">X</button></td> </tr>');   
                      }
        else{
              alert('Maximum '+max_fields+' groups are allowed.');
            }
             
             setGST();
            
            if($('#bill_type').val()==1)
                {
                   $('.igst').removeClass('cursor');
                   $('.gst').removeClass('cursor');
                   setGST();
                }
                else{
                  $('.igst').addClass('cursor');
                   $('.gst').addClass('cursor');
                }
            
            
            
            

            $('#matid'+y).selectize({
                sortField: 'text'
            });

            y++;
            });
            $(wrapper).on("click",".remove_field", function(e){ 
                e.preventDefault(); 
            $(this).parent().remove();
             
            getValues();
            x--;
              });
           

        });
       function getTcs() {
              var vv = document.getElementById('istcs').value;
              if(vv == 1)
              {
                $('#tcs_list').show();
                $('#tcstot').addClass('totl_amnt');
                 //totamt
                 var gtot = 0;
                 gtot = document.getElementById('tam').value;
                 var amm = document.getElementById('basic_total').value;
                 var tcsprcnt = document.getElementById('tcsprcnt').value;
                 var vlls = (amm * tcsprcnt)/100;   
                 document.getElementById('tcstot').value  = (vlls).toFixed(2);
                 
                getTotal();
              }
              else if(vv == 0)
              {
                $('#tcs_list').hide();
                $('#tcstot').removeClass('totl_amnt');

                 
                  getTotal();
          
              }

                }
        </script>
       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
        <script type="text/javascript">
          $(document).ready(function () {
           
               
            $(".checkall").click(function () {
                $(".checkbtntt").prop('checked', $(this).prop('checked'));
            });
          });
          
          
            function getbalance(str)
            {
              var qty=$('#qty_appv'+str).val();
              var qty_pend=$('#qty_pend'+str).val();
              if(Number(qty)>Number(qty_pend)){
                alert('Qty Approve should not grater than qty pending ');
                $('#qty_appv'+str).val('');
                $('#bal'+str).html('');
              }
              else{
                var bal=qty_pend-qty;
              $('#bal'+str).html(bal);
              }
              
            }
        </script> 
         <script>
          
          function getValues() {
         
              var igst_amnt = 0;
              var cgst_amnt = 0;
              var sgst_amnt = 0;
              var totalgst_amnt = 0;
              var amount = 0;

            var obj = document.getElementsByTagName("*");
            //var objsel = document.getElementsByTagName("select");
            
            for(var i=0; i<obj.length; i++) {



               if(obj[i].name == "qty[]"){ 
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
                }
              }
              
             
               if(obj[i].name == "igstamnt[]") {
                  //alert(igst);
                if(rate > 0 &&  ordr_qnty > 0 && amount > 0 && igst > 0 ){

                  obj[i].value = (parseFloat(amount) * igst/100).toFixed(2);
                  var igst_amnt = obj[i].value;
               
                }
               
                else{
                 obj[i].value = 0;
                }
              }
              if(obj[i].name == "cgstamnt[]") {
                if(rate > 0 &&  ordr_qnty > 0 && amount > 0 && cgst > 0 ){
                  obj[i].value = (parseFloat(amount) * cgst/100).toFixed(2);
                  var cgst_amnt = obj[i].value;
               
                }
               
                else{
                 obj[i].value = 0;
                }
              }
              if(obj[i].name == "sgstamnt[]") {
                if(rate > 0 &&  ordr_qnty > 0 && amount > 0 && sgst > 0 ){
                  obj[i].value = (parseFloat(amount) * sgst/100).toFixed(2);
                  var sgst_amnt = obj[i].value;
               
                }
               
                else{
                 obj[i].value = 0;
                }
              }
              if(obj[i].name == "gstamnt[]") {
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

              if(obj[i].name == "totalamnt[]") {
                if(amount > 0 && rate > 0  ){  //&& totalgst_amnt > 0 && (cgst > 0 || sgst > 0 || igst > 0)

                  obj[i].value = (parseFloat(amount) + parseFloat(totalgst_amnt)).toFixed(2);
                  
               
                }
                else{
                  obj[i].value = 0;
                }
              }

        
            
            }
            getTotal();
          }
          function getTotal()
          {
              var totalamount = 0;
              var grandtotal = 0;

              
              $(".total_amnt").each(function(){

                  totalamount += +$(this).val();

              });
              $("#amt").val(totalamount.toFixed(2));

              $(".totl_amnt").each(function(){

                  grandtotal += +$(this).val();

              });
             

              
              $("#tam").val(grandtotal.toFixed(2));
          }
        </script>
    </body>
</html>
