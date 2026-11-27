<?php
error_reporting(0);
 require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_POST['quote'])){
//print_r($_POST);exit();

$last_id_qry = mysqli_query($con,"SELECT quotation_no  FROM crmwtp_quotation_list order by id DESC limit 1;");
$count = mysqli_num_rows($last_id_qry);

if($count >= 1) {
$get_last_id = mysqli_fetch_object($last_id_qry);

$q_no = $get_last_id->quotation_no; 

$get_last = explode("/", $q_no);

$inc_id= $get_last[3]+1;

} 
else {

$inc_id= 1;

}
                          
 if (date('m') > 3) 
  { $year = date('Y')."-".(date('y') +1); } 
else { $year = (date('Y')-1)."-".date('y'); } 
 



$cmpny_nme = mysqli_real_escape_string($con,$_POST['cmpny_nme']);
$q_com = $_POST['q_com'];
$compny_addrss = $_POST['compny_addrss'];

$enquiry_through = $_POST['enquiry_through'];
$enquiry_date = $_POST['enquiry_date'];
$valid_upto = $_POST['valid_upto'];

$date=$_POST['date'];
$state=$_POST['state'];
$quote_date=$_POST['date'];
$customer_type=$_POST['customer_type'];
if($customer_type==1)
{
  $customer_id = $_POST['customer_name'];
}
else{
  $customer_name = mysqli_real_escape_string($con,$_POST['customer_name']);
}
$cus_address=$_POST['cus_address'];
$gstin_no=$_POST['gstin_no'];
$contact_person=$_POST['title'];
$cell=$_POST['cell'];
$email=$_POST['email'];

$offer_validity=$_POST['offer_validity'];
$transportation=$_POST['transportation'];
$distance=$_POST['distance'];

$pay_terms=implode(',',$_POST['pay_terms']);
$delivery_period=mysqli_real_escape_string($con, $_POST['delivery_period']);
$terms_conditions=implode(',',$_POST['terms_conditions']);
$qt_status = '1';
$quotation_no=$q_com.'/'.$year.'/QT/'.$inc_id;
$created_on = date('Y-m-d H:i:s');
$created_by=$_POST['enter_by'];

$grandgst_amnt=$_POST['grandgst_amnt'];
$grandtotal_amnt=$_POST['grandtotal_amnt'];
$tot_total=$_POST['tot_total'];
$no_approval=$_POST['no_approval'];


  $query = "INSERT INTO `crmwtp_quotation_list`( `organisation_id`,`company_address`,`date`,`state_id`, `customer_type`, `customer_id`,`customer_name`,`address`,`gstin_no`,`contact_person`,`mobile`,`email`, `enquiry_through`,`enquiry_date`,`valid_upto` ,`quotation_no`, `quotation_date`,`total_amount`,`total_gst`,`total_basic`, `term_conditions`, `delivery_periods`,`offer_validity`,`transportation`,`distance`,`pay_terms`,`other_terms`,`quote_status`,`status`,`created_date`,`created_by`,`no_approval`) VALUES ('$cmpny_nme','$compny_addrss', '$date','$state','$customer_type', '$customer_id','$customer_name','$cus_address','$gstin_no','$contact_person','$cell','$email', '$enquiry_through','$enquiry_date','$valid_upto','$quotation_no','$quote_date','$grandtotal_amnt','$grandgst_amnt','$tot_total','$terms_conditions','$delivery_period','$offer_validity','$transportation','$distance', '$pay_terms','$terms_conditions','$qt_status','1','$created_on','$created_by','$no_approval')";

$sql = mysqli_query($con, $query);
$last_id = mysqli_insert_id($con); // Getting Last inserted record ID , for Telegram purpose `TelegramTask.php`

if($sql){
$inser_id=mysqli_insert_id($con);

      $nm = count($_POST['material']);
    
      for ($i=0; $i <$nm ; $i++) { 

        $material = $_POST['material'][$i];
              
        $hsn = $_POST["hsn"][$i];
        $uom = $_POST["uom"][$i];
        $specification = $_POST["specification"][$i];
        $ordr_qnty = $_POST["ordr_qnty"][$i];
        $rate = $_POST["rate"][$i];
        $min_rate = $_POST["minrate"][$i];
        $amnt = $_POST["amnt"][$i];
        $gst = $_POST["igst"][$i];
        $igst_amt = $_POST["igst_amnt"][$i];
        $total_gst = $_POST["totalgst_amnt"][$i];
        $total_amt = $_POST["totl_amnt"][$i];


        $quote_qry = mysqli_query($con,"INSERT INTO `crmwtp_quotation_items`(`quote_id`, `material`,`specification`,`hsn_code`,`uom`, `qty`,  `rate`,`min_rate`, `amount`, `gst_rate`, `gst_amount`, `total_amount`,`created_by`,`created_on`,`status`) VALUES ('$inser_id','$material','$specification','$hsn','$uom', '$ordr_qnty','$rate','$min_rate', '$amnt','$gst','$total_gst','$total_amt','$created_by','$created_on','1')");
      }
   
}

if($sql){

  //Telegram Notifacation for SO Entry
  //require_once('TelegramNotification.php');
  //soEntryNotification($con,$last_id);


  $msg = "Quotation Created Successfully.";
  header("Location: add_quotation.php?msg=$msg");
}
else{

  $msg = "Quotation  Creation failed ";
  header("Location: add_quotation.php?msg=$msg");
}
}

//update quotation
if(isset($_POST['upquote'])){

$id=$_POST['updateid'];
$cmpny_nme = mysqli_real_escape_string($con,$_POST['cmpny_nme']);
$q_com = $_POST['q_com'];
$compny_addrss = $_POST['compny_addrss'];

$enquiry_through = $_POST['enquiry_through'];
$enquiry_date = $_POST['enquiry_date'];
$valid_upto = $_POST['valid_upto'];

$date=$_POST['date'];
$state=$_POST['state'];
$quote_date=$_POST['date'];
$customer_type=$_POST['customer_type'];
if($customer_type==1)
{
  $customer_id = $_POST['customer_name'];
}
else{
  $customer_name = $_POST['customer_name'];
}
$cus_address=$_POST['cus_address'];
$gstin_no=$_POST['gstin_no'];
$contact_person=$_POST['title'];
$cell=$_POST['cell'];
$email=$_POST['email'];

$offer_validity=$_POST['offer_validity'];
$transportation=$_POST['transportation'];
$distance=$_POST['distance'];

$pay_terms=implode(',',$_POST['pay_terms']);
$delivery_period=mysqli_real_escape_string($con, $_POST['delivery_period']);
$terms_conditions=implode(',',$_POST['terms_conditions']);
$created_on = date('Y-m-d H:i:s');
$created_by=$_POST['enter_by'];

$grandgst_amnt=$_POST['grandgst_amnt'];
$grandtotal_amnt=$_POST['grandtotal_amnt'];
$tot_total=$_POST['tot_total'];


  $query = "UPDATE  `crmwtp_quotation_list` SET `organisation_id`='$cmpny_nme',`company_address`='$compny_addrss',`date`='$date',`state_id`='$state', `customer_type`='$customer_type', `customer_id`='$customer_id',`customer_name`='$customer_name',`address`='$cus_address',`gstin_no`='$gstin_no',`contact_person`='$contact_person',`mobile`='$cell',`email`='$email', `enquiry_through`='$enquiry_through',`enquiry_date`='$enquiry_date',`valid_upto`='$valid_upto' , `quotation_date`='$quote_date',`total_amount`='$grandtotal_amnt',`total_gst`='$grandgst_amnt',`total_basic`='$tot_total', `term_conditions`='$terms_conditions', `delivery_periods`='$delivery_period',`offer_validity`='$offer_validity',`transportation`='$transportation',`distance`='$distance',`pay_terms`='$pay_terms',`other_terms`='$terms_conditions' WHERE id='$id'";

$sql = mysqli_query($con, $query);
$last_id = $id; // Getting Last inserted record ID , for Telegram purpose `TelegramTask.php`

if($sql){
$inser_id=$id;

      $nm = count($_POST['material']);
    
      for ($i=0; $i <$nm ; $i++) { 

        $material = $_POST['material'][$i];
              
        $hsn = $_POST["hsn"][$i];
        $uom = $_POST["uom"][$i];
        $specification = $_POST["specification"][$i];
        $ordr_qnty = $_POST["ordr_qnty"][$i];
        $rate = $_POST["rate"][$i];
        $amnt = $_POST["amnt"][$i];
        $gst = $_POST["igst"][$i];
        $igst_amt = $_POST["igst_amnt"][$i];
        $total_gst = $_POST["totalgst_amnt"][$i];
        $total_amt = $_POST["totl_amnt"][$i];

        $itemid = $_POST["item_id"][$i];

        if($itemid)
        {
          $quote_qry = mysqli_query($con,"UPDATE  `crmwtp_quotation_items` SET  `material`='$material',`specification`='$specification',`hsn_code`='$hsn',`uom`='$uom', `qty`='$ordr_qnty',  `rate`='$rate', `amount`='$amnt', `gst_rate`='$gst', `gst_amount`='$total_gst', `total_amount`='$total_amt' WHERE id='$itemid'");
        }
        else{
           $quote_qry = mysqli_query($con,"INSERT INTO `crmwtp_quotation_items`(`quote_id`, `material`,`specification`,`hsn_code`,`uom`, `qty`,  `rate`, `amount`, `gst_rate`, `gst_amount`, `total_amount`,`created_by`,`created_on`,`status`) VALUES ('$inser_id','$material','$specification','$hsn','$uom', '$ordr_qnty','$rate','$amnt','$gst','$total_gst','$total_amt','$created_by','$created_on','1')");
        }

       
      }
   
}

if($sql){

  //Telegram Notifacation for SO Entry
  //require_once('TelegramNotification.php');
  //soEntryNotification($con,$last_id);


  $msg = "Quotation Update Successfully.";
  header("Location: add_quotation.php?msg=$msg&id=$id");
}
else{

  $msg = "Quotation  Update failed ";
  header("Location: add_quotation.php?msg=$msg&id=$id");
}
}


$sql22=mysqli_query($con,"SELECT * FROM crmwtp_quotation_list WHERE id='".$_GET['id']."'");
$res22=mysqli_fetch_object($sql22);

//echo var_dump(PHP_INT_SIZE === 8);
//echo date('Y-m-d',strtotime('+10 years','Y-m-d'));

 ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Update quotation :"; } else { echo "Add  quotation :" ;} ?> : Suryam Group</title>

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
            var state = $("#state").val();
            var compny_addrss = $("#compny_addrss").val();
            var customer_name =   $("#customer_name").val();
            var customer_type =   $("#customer_type").val();
           

            
          if( state ==''){
            $('#state').css("border","2px solid #ec1313");
            alert("Select State Name.");
            $('#state').focus();
            return false;
            }
            else if( cmpny_nme ==''){
            $('#state').css("border","1px solid #D3D3D3");

            $('#cmpny_nme').css("border","2px solid #ec1313");
            alert("Select Company Name.");
            $('#cmpny_nme').focus();
            return false;
            }

            else if( compny_addrss ==''){
           $('#cmpny_nme,#state').css("border","1px solid #D3D3D3");

            $('#compny_addrss').css("border","2px solid #ec1313");
            alert("Select Company Address.");
            $('#compny_addrss').focus();
            return false;
            } 
            else if( customer_type ==''){
            $('#cmpny_nme,#state,#compny_addrss').css("border","1px solid #D3D3D3");


            $('#customer_type').css("border","2px solid #ec1313");
            alert("Select customer type Name.");
            $('#customer_type').focus();
            return false;
            }

           else if( customer_name ==''){
            $('#cmpny_nme,#state,#compny_addrss,#customer_type').css("border","1px solid #D3D3D3");


            $('#customer_name').css("border","2px solid #ec1313");
            alert("Select Customer Name.");
            $('#customer_name').focus();
            return false;
            }
             else if($("input[type=checkbox][name='pay_terms[]']:checked").length == 0)
            {
                alert ( "Please select at least one  Payment Terms" );
                return false;
            }
             else if($("input[type=checkbox][name='terms_conditions[]']:checked").length == 0)
            {
                alert ( "Please select at least one  Other terms & conditions" );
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
  .table-responsive {
    overflow-x: visible !important;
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update quotation:"; } else { echo "Add quotation :" ;} ?> </h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
               <span style="float:right;">
                            <a href="quotation_list.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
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

                                   <span style="text-align:center;color:#2e5f77;"><h3><u><?php if(isset($_GET['id'])) { echo "Quotation Update"; } else { echo "Quotation  Entry" ;} ?></u></h3></span>
                              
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
                                    <label for="enter_by">Enter By</label>
                                      <select name="enter_by" id="enter_by"  class="form-control">

                                       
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
                                    <label for="date"> Date</label>

                                       <input type="text" name="date" id="date" placeholder="YYYY-MM-DD" value="<?php echo date('Y-m-d'); ?>"  class="form-control datepicker" autocomplete="off" readonly>


                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="cmpny_nme">Company Name</label>
                                      <select name="cmpny_nme" id="cmpny_nme"  class="form-control" onchange="getComapanyAddress();">
                                        <option value="">--Select--</option>
                                         <?php $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status` = '1' ");
                                        
                                           while ($roworg = mysqli_fetch_object($orgn)) { 
                                             $select='';
                                               if($res22->organisation_id==$roworg->id){ $select='selected';} 
                                               echo "<option value='" . $roworg->id ."' ".$select.">" . $roworg->organisation."</option>";
                                            } ?>
                                     
                                    </select>
                                    <input type="hidden" name="q_com" id="q_com">
                                    <input type="hidden" name="co_sid" id="co_sid">
                                    
                                </div>
                            </div>
                            
                            
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="po_no">State</label>
                                         <select name="state" id="state"  class="form-control" onchange="getComapanyAddress();">
                                        <option value="">--Select--</option>
                                      <?php $orgn = mysqli_query($con,"SELECT * FROM `crmwtp_state` WHERE `status` = '1'   ");
                                        
                                           while ($rowadd = mysqli_fetch_object($orgn)) { 
                                            $select='';
                                             if($res22->state_id==$rowadd->id){ $select='selected';}
                                               echo "<option value='" . $rowadd->id ."'".$select.">" . $rowadd->sname."</option>";
                                            } ?>
                                    
                                   
                                     
                                    </select>

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="compny_addrss">Company Address</label>

                                    <select name="compny_addrss" id="compny_addrss"  class="form-control">
                                        <option value="">--Select--</option>
                                    </select>


                                </div>
                            </div>
                            
                            <!-- <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="po_date">QT Date</label>
                                       <input type="text" name="quote_date" id="datetimepicker1" placeholder="YYYY-MM-DD" value=""  class="form-control datepicker" autocomplete="off" >

                                    
                                </div>
                            </div> -->
                            
                            
                          </div>
                          
                          <div class="col-lg-12">
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="customer_type">Customer Type</label>
                                  <select name="customer_type" id="customer_type"  class="form-control" onchange="getcustomer(this.value);">

                                    <option value="">--Select--</option>
                                    <option value="1" <?php if($res22->customer_type=='1'){ echo 'selected';} ?>>Existing</option>
                                    <option value="2" <?php if($res22->customer_type=='2'){ echo 'selected';} ?>>New</option>
                                   
                                    </select>
                                    
                                </div>
                                <div class="form-group" id="cnew">
                                    <label for="customer_id">Customer Name</label>
                                      <input type="text" name="customer_name" id="customer_name" placeholder="" value="<?php echo $res22->customer_name; ?>"  class="form-control " autocomplete="off" >
                                    
                                </div>
                                
                                <div class="form-group">
                                    <label for="customer_id">Address</label>
                                      <input type="text" name="cus_address" id="cus_address" placeholder="" value="<?php echo $res22->address; ?>"  class="form-control " autocomplete="off" >
                                    
                                </div>
                                <div class="form-group">
                                    <label for="customer_id">GSTIN no</label>
                                     <input type="text" name="gstin_no" id="gstin_no" placeholder="" value="<?php echo $res22->gstin_no; ?>"  class="form-control " autocomplete="off" >
                                    
                                </div>
                                <div class="form-group">
                                    <label for="customer_id">Kind Attn Mr.</label>
                                      <input type="text" name="title" id="title" placeholder="" value="<?php echo $res22->contact_person; ?>"  class="form-control " autocomplete="off" >
                                    
                                </div>
                                 <div class="form-group">
                                    <label for="customer_id">Cell:</label>
                                      <input type="text" name="cell" id="cell" placeholder="" value="<?php echo $res22->mobile; ?>"  class="form-control " autocomplete="off" >
                                    
                                </div>
                                 <div class="form-group">
                                    <label for="customer_id">E-Mail:</label>
                                     <input type="text" name="email" id="email" placeholder="" value="<?php echo $res22->email; ?>"  class="form-control " autocomplete="off" >
                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                              <div class="form-group">
                                    <label for="po_date">Delivery Period</label>
                                       <input type="number" name="delivery_period" id="delivery_period" placeholder="" value="<?php echo $res22->delivery_periods; ?>"  class="form-control " autocomplete="off" >

                                    
                                </div>
                                <div class="form-group">
                                    <label for="po_date">Offer Validity</label>
                                       <input type="number" name="offer_validity" id="offer_validity" placeholder="" value="<?php echo $res22->offer_validity; ?>"  class="form-control " autocomplete="off" >

                                    
                                </div>
                                <div class="form-group">
                                    <label for="po_date">Transportation</label>
                                        <select name="transportation" id="transportation"   class="form-control " onchange="changeprice();">
                                          <option value="">--Select--</option>
                                          <option value="1" <?php if($res22->transportation=='1'){ echo 'selected';} ?>>FOR</option>
                                          <option value="2" <?php if($res22->transportation=='2'){ echo 'selected';} ?>>Ex-price</option>
                                        </select>

                                    
                                </div>
                                <div class="form-group">
                                    <label for="po_date">Distance</label>
                                       <input type="number" name="distance" id="distance" placeholder="" value="<?php echo $res22->distance; ?>"  class="form-control " autocomplete="off" onblur="changeprice();" >

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="po_date">Enquiry through</label>
                                       <input type="text" name="enquiry_through" id="enquiry_through" placeholder="" value="<?php if(isset($_GET['id'])){ echo $res22->enquiry_through;} ?>"  class="form-control " autocomplete="off" >

                                    
                                </div>
                                <div class="form-group">
                                    <label for="po_date">Enquiry dt.</label>
                                       <input type="text" name="enquiry_date" id="datetimepicker1" placeholder="" value="<?php if(isset($_GET['id'])){ echo $res22->enquiry_date;} ?>"  class="form-control " autocomplete="off" >

                                    
                                </div>
                                <!-- <div class="form-group">
                                    <label for="po_date">Valid Upto</label>
                                       <input type="text" name="valid_upto" id="valid_upto" placeholder="" value=""  class="form-control " autocomplete="off" >

                                    
                                </div> -->
                            </div>
                          </div>
                          
                          
                         
                            <div class="col-lg-12" id="add_resp">
                             
                                <div class="form-group">


                                </div>
                            </div>
                            <div class="col-lg-12">

                                 <div class="table-responsive" >
                                   <button type="button" class="btn btn-primary btn-xs add_field_button" style="margin-top: 20px;float: right;"><i class="fa fa-plus fa-fw"></i></button>
                                    <table class="table table-bordered" >
                                      <thead> 

                                            <tr> 
                                                <th>SL No</th>
                                                <th>Material</th> 
                                                <th>Specification</th>
                                                <th>HSN</th>
                                                <th>UOM</th>
                                                <th>Quantity</th>
                                                <th>Rate</th>
                                                <th>GST Rate</th>
                                                <th>Amount</th>
                                                <th>GST Amount</th>
                                                <th>Total Amount</th>
                                                <th>&nbsp;</th>
                                            </tr> 

                                            

                                        </thead> 


                                         <tbody>
                                        <?php if(isset($_GET['id'])){
                                  $sql23=mysqli_query($con,"SELECT * FROM crmwtp_quotation_items WHERE quote_id='".$_GET['id']."'");
                                  while ($res23=mysqli_fetch_object($sql23)) {
                                    

                                         ?>
                                          <tr id="append">
                                            <td>1 <input type="hidden" name="item_id[]" value="<?php echo $res23->id; ?>" ></td>
                                           <td> 
                                            <select class="form-control selectized matsel" name="material[]" id="material" style="width: 200px;" required>
                                              <option value="">--select--</option>
                                               <?php
                                                  $plcqr = mysqli_query($con, "SELECT * FROM `crmwtp_product_details` WHERE   `status`='1'");
                                                  while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                     $select='';
                                                    if($res23->material==$fthplc->id)
                                                    {
                                                      $select='selected';
                                                    }
                                                    echo "<option value='".$fthplc->id."'".$select.">".$fthplc->model_name."</option>";
                                                  }
                                                ?>
                                              
                                            </select>
                                           </td>
                                           <td><input type="text" name="specification[]" id="specification"  value="<?php echo $res23->specification; ?>"  class="form-control" autocomplete="off" ></td>
                                           
                                           <td><input type="text" name="hsn[]" id="hsn"  value="<?php echo $res23->hsn_code; ?>"  class="form-control hsnget" autocomplete="off" required readonly=""></td>
                                           <td><input type="text" name="uom[]" id="uom"  value="<?php echo $res23->uom; ?>"  class="form-control uomget" autocomplete="off" required readonly=""></td>
                                           <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value="<?php echo $res23->qty; ?>"  class="form-control" autocomplete="off" required onkeyup="return getValues();"></td>
                                           
                                          <td><input type="text" name="rate[]" id="rate"    class="form-control rateget" autocomplete="off" required onkeyup="return getValues();" value="<?php echo $res23->rate; ?>">
                                            <input type="hidden" name="minrate[]" id="minrate"    class="form-control minrateget" autocomplete="off" required onkeyup="return getValues();">
                                          </td>
                                          
                                          <td>
                                            <select class="form-control igst" name="igst[]" id="igst" onchange="return getValues();" style="width: 120px;" required="">
                                              <option value="">--select--</option>
                                              <option value="5" <?php if($res23->gst_rate=='5'){ echo 'selected';} ?>>GST 5%</option>
                                              <option value="12" <?php if($res23->gst_rate=='12'){ echo 'selected';} ?>>GST 12%</option>
                                              <option value="18" <?php if($res23->gst_rate=='18'){ echo 'selected';} ?>>GST 18%</option>
                                              <option value="28" <?php if($res23->gst_rate=='28'){ echo 'selected';} ?>>GST 28%</option>
                                              
                                              
                                            </select>
                                            
                                          </td>
                                          <td> <input type="text" name="amnt[]" id="amnt"  value="<?php echo $res23->amount; ?>"  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" readonly="" >
                                             <input type="hidden" name="igst_amnt[]" id="igst_amnt"  value=""  class="form-control igst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                          </td>
                                         
                                          <td><input type="text" name="totalgst_amnt[]" id="totalgst_amnt"  value="<?php echo $res23->gst_amount; ?>"  class="form-control totalgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                          <td><input type="text" name="totl_amnt[]" id="totl_amnt"  value="<?php echo $res23->total_amount; ?>"  class="form-control totl_amnt" autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                              
                                          <td>&nbsp;</td>
                                        </tr>
                                      <?php } ?>
                                      
                                     
                                     <tr class="input_fields_wrap">
                                        <td colspan="8" ><span style="float: right;">TOTAL</span>   </td>
                                        <td><input type="text" name="tot_total" id="tot_total"  value=""  class="form-control tot_total"  autocomplete="off"  readonly=""></td>
                                        <td><input type="text" name="grandgst_amnt" id="grandgst_amnt"  value=""  class="form-control grandgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                        <td><input type="text" name="grandtotal_amnt" id="grandtotal_amnt"  value=""  class="form-control grandtotal_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                     </tr>
                                        <?php } else{ ?>
                                        <tr id="append">
                                            <td>1</td>
                                           <td> 
                                            <select class="form-control selectized matsel" name="material[]" id="material" style="width: 200px;" required>
                                              <option value="">--select--</option>
                                               <?php
                                                  $plcqr = mysqli_query($con, "SELECT * FROM `crmwtp_product_details` WHERE   `status`='1'");
                                                  while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                     $select='';
                                                    
                                                    echo "<option value='".$fthplc->id."'".$select.">".$fthplc->model_name."</option>";
                                                  }
                                                ?>
                                              
                                            </select>
                                           </td>
                                           <td><input type="text" name="specification[]" id="specification"  value=""  class="form-control" autocomplete="off" ></td>
                                           
                                           <td><input type="text" name="hsn[]" id="hsn"  value=""  class="form-control hsnget" autocomplete="off" required readonly=""></td>
                                           <td><input type="text" name="uom[]" id="uom"  value=""  class="form-control uomget" autocomplete="off" required readonly=""></td>
                                           <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value=""  class="form-control" autocomplete="off" required onkeyup="return getValues();"></td>
                                           
                                          <td><input type="text" name="rate[]" id="rate"    class="form-control rateget" autocomplete="off" required onkeyup="return getValues();">
                                            <input type="hidden" name="minrate[]" id="minrate"    class="form-control minrateget" autocomplete="off" required onkeyup="return getValues();">
                                          </td>
                                          
                                          <td>
                                            <select class="form-control igst" name="igst[]" id="igst" onchange="return getValues();" style="width: 120px;" required="">
                                              <option value="">--select--</option>
                                              <option value="5">GST 5%</option>
                                              <option value="12">GST 12%</option>
                                              <option value="18">GST 18%</option>
                                              <option value="28">GST 28%</option>
                                              
                                              
                                            </select>
                                            
                                          </td>
                                          <td> <input type="text" name="amnt[]" id="amnt"  value=""  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" readonly="">
                                             <input type="hidden" name="igst_amnt[]" id="igst_amnt"  value=""  class="form-control igst_amnt" autocomplete="off" onkeyup="return getValues();" >
                                          </td>
                                         
                                          <td><input type="text" name="totalgst_amnt[]" id="totalgst_amnt"  value=""  class="form-control totalgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                                          <td><input type="text" name="totl_amnt[]" id="totl_amnt"  value=""  class="form-control totl_amnt" autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>
                              
                                          <td>&nbsp;</td>
                                        </tr>
                                      
                                     
                                     <tr class="input_fields_wrap">
                                        <td colspan="8" ><span style="float: right;">TOTAL</span>   </td>
                                        <td><input type="text" name="tot_total" id="tot_total"  value=""  class="form-control tot_total"  autocomplete="off"  readonly=""></td>
                                        <td><input type="text" name="grandgst_amnt" id="grandgst_amnt"  value=""  class="form-control grandgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                        <td><input type="text" name="grandtotal_amnt" id="grandtotal_amnt"  value=""  class="form-control grandtotal_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                     </tr>
                                   <?php } ?>
                                     <!-- <tr>
                                        <td colspan="2" ><span style="float: right;">AMOUNT IN WORDS</span>   </td>
                                        <td colspan="9"><?php //echo $convert=getIndianCurrency($total_amt); ?></td>
                                     </tr> -->

                                             </tbody>
                                            </table>

                                    </div>

                                  </div>
                                  <div class="col-lg-12">
                             
                             <div class="col-lg-12">
                                <div class="form-group">
                                  <input type="hidden" name="no_approval" id="no_approval" value="<?php if(isset($_GET['id'])){ echo $res22->no_approval; } else{ echo '1';} ?>">
                                     <label for="pay_terms">TERMS & CONDITIONS </label>
                                   <p>Goods once sold will not be taken back</p>
                                   <p>Loading of materials is in our (seller) scope , however unloading is in the scope of buyer at their cost.</p>
                                   <p>Rates are <span id="ratetype"></span>.</p>
                                   <p>Delivery will be within <span id="deliveryperiod"></span> days from the confirmed techno-commercial purchase order and payment.</p>
                                    <p>In case any changes in the tax norm by Govt. then same will be recovered/paid from the buyer.</p>
                                    <p>Transit Insurance and transit damage in the scope of buyer. However in case of FOR , the transit damage is in the scope of seller.</p>
                                    <p>Third Party inspection/involvement charges will be extra if required.</p>
                                    <p>Prices are subjected to change without prior notice.</p>
                                    <p>Interest of 24%PA will be charged extra on due payment bills, if not paid on time.</p>
                                </div>
                            </div>
                            </div> 
                            
                            <div class="col-lg-12">
                              <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="pay_terms">PAY TERMS  </label>
                                    <?php
                                    $pay_terms=explode(',',$res22->pay_terms);
                                      $plcqr = mysqli_query($con, "SELECT * FROM `crmwtp_payment_terms` WHERE  `status`='1'");
                                      while ($fthplc = mysqli_fetch_object($plcqr)) {
                                         $select='';
                                       if (in_array($fthplc->id,$pay_terms)) {
                                           $select='checked'; 
                                       }
                                        echo '<p> <input type="checkbox"  name="pay_terms[]" id="pay_terms" class="paytrm" value="'.$fthplc->id.'"'.$select.'> '.$fthplc->payment_terms."</p>";
                                      }
                                    ?>
                                </div>
                            </div>
                             
                            </div>
                           
                            <div class="col-lg-12">
                              <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="terms_conditions">OTHER TERMS & CONDITIONS  </label>
                                    <?php
                                    $other_terms=explode(',',$res22->other_terms);
                                      $plcqr = mysqli_query($con, "SELECT * FROM `crmwtp_other_terms` WHERE  `status`='1'");
                                      while ($fthplc = mysqli_fetch_object($plcqr)) {
                                         $select='';
                                        if (in_array($fthplc->id ,$other_terms )) {
                                           $select='checked'; 
                                       }
                                        echo '<p> <input type="checkbox"  name="terms_conditions[]" id="terms_conditions" value="'.$fthplc->id.'"'.$select.'> '.$fthplc->other_terms."</p>";
                                      }
                                    ?>
                                </div>
                            </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-12">
                                <div class="form-group">
                                  <p>This offer is valid for <span id="offervalid"></span> days only.</p>
                                </div>
                            </div>
                          </div>
                    
</fieldset>

                         
                           
                        
                        <div class="col-lg-12">
                                 <input type="hidden" name="updateid" value="<?php echo $res22->id; ?>">
                                  
                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upquote"; } else { echo "quote" ;} ?>" id="po"
                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                            </div>
                    </form>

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
              
            
               
               
             
              
              if(obj[i].name == "amnt[]") {
                
                if(ordr_qnty > 0 && rate > 0){
                  obj[i].value = (ordr_qnty * rate).toFixed(2);
                  var amount = obj[i].value;
               
                }
                else{
                  obj[i].value =0 ;
                }
                //alert(amount);
              }
              
             
               if(obj[i].name == "igst_amnt[]") {
                if(rate > 0 &&  ordr_qnty > 0 && amount > 0 && igst > 0 ){

                  obj[i].value = (parseFloat(amount) * igst/100).toFixed(2);
                  var igst_amnt = obj[i].value;
               
                }
               
                else{
                 obj[i].value = 0;
                }
              }
              
              if(obj[i].name == "totalgst_amnt[]") {
                if(rate > 0 &&  ordr_qnty > 0 && amount > 0 ){
                   if(rate > 0 &&  ordr_qnty > 0 && amount > 0 && igst > 0 && igst_amnt > 0) //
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
                if(amount > 0 &&  ordr_qnty > 0 && rate > 0  ){  //&& totalgst_amnt > 0 && (cgst > 0 || sgst > 0 || igst > 0)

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
    var tot_total = 0;

    $(".igst_amnt").each(function(){

        totaligst += +$(this).val();

    });
  
    $(".totalgst_amnt").each(function(){

        grandgst += +$(this).val();

    });
    $(".totl_amnt").each(function(){

        grandtotal += +$(this).val();

    });
    $(".amnt").each(function(){

        tot_total += +$(this).val();

    });
   
 $(".tot_total").val(tot_total.toFixed(2));
    $(".totaligst_amnt").val(totaligst.toFixed(2));
   
    $(".grandgst_amnt").val(grandgst.toFixed(2));
    $(".grandtotal_amnt").val(grandtotal.toFixed(2));
}
</script>
   <script type="text/javascript">
    $(document).ready(function() {
        var max_fields      = 50; //Maximum input boxes allowed
        var wrapper         = $(".input_fields_wrap"); //Fields wrapper
        var add_button      = $(".add_field_button"); //Add button ID
       
        var x = 1; //initlal text box count
        $(add_button).click(function(e){ //on add input button click
            e.preventDefault();
            if(x < max_fields){ //max input box allowed
                x++; //text box increment
               $(wrapper).before('<tr id="append"><td>'+x+'</td> <td>  <select class="form-control matsel" name="material[]" id="material'+x+'" required> <option value="">--select--</option>  <?php
                          $plcqr = mysqli_query($con, "SELECT * FROM `crmwtp_product_details` WHERE   `status`='1'");
                   while ($fthplc = mysqli_fetch_object($plcqr)) {
                    ?>  <option value="<?php echo $fthplc->id ?>"><?php echo $fthplc->model_name ?></option> <?php }    ?>  </select>  </td>  <td><input type="text" name="specification[]" id="specification"  value=""  class="form-control" autocomplete="off" ></td>        <td><input type="text" name="hsn[]" id="hsn"  value=""  class="form-control hsnget" autocomplete="off" required readonly></td><td><input type="text" name="uom[]" id="uom"  value=""  class="form-control uomget" autocomplete="off" required readonly></td>    <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value=""  class="form-control" autocomplete="off" required onkeyup="return getValues();"></td>  <td><input type="text" name="rate[]" id="rate"  value=""  class="form-control rate tcc rateget" autocomplete="off" required onkeyup="return getValues();"> <input type="hidden" name="minrate[]" id="minrate"  value=""  class="form-control minrate tcc minrateget" autocomplete="off" required onkeyup="return getValues();">   </td>    <td>     <select class="form-control igst tcc" name="igst[]" id="igst" onchange="return getValues();" style="width: 120px;" required >   <option value="">--select--</option> <option value="5">GST 5%</option> <option value="12">GST 12%</option> <option value="18">GST 18%</option> <option value="28">GST 28%</option>   </select>      </td> <td><input type="text" name="amnt[]" id="amnt"  value=""  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" readonly >   <input type="hidden" name="igst_amnt[]" id="igst_amnt"  value=""  class="form-control igst_amnt" autocomplete="off" onkeyup="return getValues();" > </td>   <td><input type="text" name="totalgst_amnt[]" id="totalgst_amnt"  value=""  class="form-control totalgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>    <td><input type="text" name="totl_amnt[]" id="totl_amnt"  value=""  class="form-control totl_amnt" autocomplete="off" onkeyup="return getValues();" style="width: 80px;"  readonly=""></td> <td><button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></td>  </tr>'); //add input box
        } 
        
         $('#material'+x).selectize({
                  sortField: 'text'
              });
         setGST();
        });
       
        $(document).on("click",".remove_field", function(e){ //user click on remove text
            e.preventDefault(); 
            $(this).closest('#append').remove();
            getTotal();
             x--;
        })
        
    });
    </script>   


          

         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); 
        function getIndianCurrency($number) {
          $no = round($number);
          $decimal = round($number - ($no = floor($number)), 2) * 100;    
          $digits_length = strlen($no);    
          $i = 0;
          $str = array();
          $words = array(
              0 => '',
              1 => 'One',
              2 => 'Two',
              3 => 'Three',
              4 => 'Four',
              5 => 'Five',
              6 => 'Six',
              7 => 'Seven',
              8 => 'Eight',
              9 => 'Nine',
              10 => 'Ten',
              11 => 'Eleven',
              12 => 'Twelve',
              13 => 'Thirteen',
              14 => 'Fourteen',
              15 => 'Fifteen',
              16 => 'Sixteen',
              17 => 'Seventeen',
              18 => 'Eighteen',
              19 => 'Nineteen',
              20 => 'Twenty',
              30 => 'Thirty',
              40 => 'Forty',
              50 => 'Fifty',
              60 => 'Sixty',
              70 => 'Seventy',
              80 => 'Eighty',
              90 => 'Ninety');
          $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
          while ($i < $digits_length) {
              $divider = ($i == 2) ? 10 : 100;
              $number = floor($no % $divider);
              $no = floor($no / $divider);
              $i += $divider == 10 ? 1 : 2;
              if ($number) {
                  $plural = (($counter = count($str)) && $number > 9) ? '' : null;            
                  $str [] = ($number < 21) ? $words[$number] . ' ' . $digits[$counter] . $plural : $words[floor($number / 10) * 10] . ' ' . $words[$number % 10] . ' ' . $digits[$counter] . $plural;
              } else {
                  $str [] = null;
              }  
          }
          
          $Rupees = implode(' ', array_reverse($str));
          $paise = ($decimal) ? "And Paise " . ($words[$decimal - $decimal%10]) ." " .($words[$decimal%10])  : '';
          return ($Rupees ? 'Rupees ' . $Rupees : '') . $paise . " Only";
      }
        ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
        <?php if(isset($_GET['id'])){ ?>
        <script type="text/javascript">
           $(document).ready(function () {
            getComapanyAddress();
            <?php if($res22->customer_type==1){ ?>
            getcustomer(<?php echo $res22->customer_type; ?>);
          <?php } ?>
            $('#offervalid').text($('#offer_validity').val());
            $('#deliveryperiod').text($('#delivery_period').val());
                var trans=$('#transportation').val();
                if(trans==1){

                  $('#ratetype').text('FOR at site');
                }
                else{
                  $('#ratetype').text('In Ex- Factory basis');
                }
            getTotal();
           });
        </script>
      <?php } ?>
        <script type="text/javascript">
          $(document).ready(function () {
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
              $('#material').selectize({
                  sortField: 'text'
              });

               $(document).on("change",".gst", function(e){ //user click on remove text
                $(this).closest('tr').find('.gst').val($(this).val());
                $(this).closest('tr').find('#sgst').addClass('cursor');
                getValues();
              });
             $(document).on("change",".matsel", function(e){ //user click on remove text
             var matid= $(this).val();
             var wrwp=$(this);
             var transpt= $('#transportation').val();
             var distns= $('#distance').val();
               if(matid!=''){
                  $.ajax({
                      url:"getmaterialdetails.php",
                      data:{matid:matid,transpt:transpt,distns:distns},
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
             $(document).on("click",".paytrm", function(e){ //user click on remove text
              $('.paytrm').prop('checked',false);
               $(this).prop('checked',true);
              });
              $(document).on("blur",".rateget", function(e){ //user click on remove text
                var rate=parseFloat($(this).val());
                var minrate  =  parseFloat($(this).closest('#append').find('#minrate').val());
                if(rate<minrate)
                {
                  alert('Rate Should not less than minimum rate.  Special approval must be needed for this rate');
                  $('#no_approval').val(2);
                  //$(this).closest('#append').find('#rate').val('');
                }

              });
              //value change
              $('#offer_validity').keyup(function() {
                  $('#offervalid').text($(this).val());
              });
              $('#delivery_period').keyup(function() {
                  $('#deliveryperiod').text($(this).val());
              });
              $('#transportation').change(function() {
                var trans=$(this).val();
                if(trans==1){

                  $('#ratetype').text('FOR at site');
                }
                else{
                  $('#ratetype').text('In Ex- Factory basis');
                }
              });
          });
          function changeprice()
          {
            var transpt= $('#transportation').val();
             var distns= $('#distance').val();
             if(transpt==1)
             {
              $('#distance').prop('readonly',false);
             }
             else{
              $('#distance').prop('readonly',true);
             }

            $( ".matsel" ).each(function() {
              var matid= $(this).val();
              var wrwp=$(this);
              if(matid!=''){
                  $.ajax({
                      url:"getmaterialdetails.php",
                      data:{matid:matid,transpt:transpt,distns:distns},
                      type:'POST',

                      success:function(response) {

                        var resp = JSON.parse($.trim(response));

                         $(wrwp).closest('#append').find('#hsn').val(resp['hsn']);
                         $(wrwp).closest('#append').find('#uom').val(resp['uom']);
                         $(wrwp).closest('#append').find('#rate').val(resp['rate']);
                         $(wrwp).closest('#append').find('#minrate').val(resp['minrate']);

                         getValues();
                      }

                    });
                  
                  
                }

              });

          }
          function getcustomer(val)
          {
            if(val==1)
            { 
              $('#cnew').html('<label for="customer_id">Customer Name</label> <select name="customer_name" id="customer_name"  class="form-control" onchange="getCustomerDetails(this.value);"><option value="">--Select--</option> <?php $orgn = mysqli_query($con,"SELECT * FROM `fin_customers` WHERE `status` = '1'  and cust_status='1' ");  while ($rowadd = mysqli_fetch_object($orgn)) { 
                $select=''; if($res22->customer_id==$rowadd->id){ $select='selected';}?><option value="<?php echo $rowadd->id; ?>" <?php echo $select; ?>><?php echo mysqli_real_escape_string($con, $rowadd->companynm); ?></option> <?php  } ?> </select>');
            }
            else{
              $('#cnew').html('<label for="customer_id">Customer Name</label> <input type="text" name="customer_name" id="customer_name" placeholder="" value=""  class="form-control " autocomplete="off" >');

                $('#cus_address').val('');
                $('#gstin_no').val('');
                $('#title').val('');
                $('#cell').val('');
                $('#email').val('');
            }
          }
          function getCustomerDetails(val)
          {
            if(val!='')
            { 
              $.ajax({
              url:"getcustomerdetails.php",
              data:{customer:val},
              type:'POST',

              success:function(response) {

                var resp = JSON.parse($.trim(response));

                $('#cus_address').val(resp['address']);
                $('#gstin_no').val(resp['gstin']);
                $('#title').val(resp['title']);
                $('#cell').val(resp['cell']);
                $('#email').val(resp['email']);


              }

            });
            }
            else{
              $('#cus_address').val('');
                $('#gstin_no').val('');
                $('#title').val('');
                $('#cell').val('');
                $('#email').val('');
            }
            
          }
          function getComapanyAddress()
          {
            var comp_id=$('#cmpny_nme').val();
            var state=$('#state').val();
            if(comp_id!='' && state!='')
            { 
              $.ajax({
              url:"getcompanyaddress.php",
              data:{comp_id:comp_id,state:state},
              type:'POST',

              success:function(response) {

                var resp = $.trim(response);

                $('#compny_addrss').html(resp);
               

              }

            });
            }
            
          }
        </script> 
    </body>
</html>
