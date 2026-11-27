<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_POST['po'])){
//print_r($_POST);exit();

$last_id_qry = mysqli_query($con,"SELECT ref_id  FROM crmmed_po_details order by id DESC limit 1;");
$count = mysqli_num_rows($last_id_qry);

if($count >= 1) {
$get_last_id = mysqli_fetch_object($last_id_qry);

$q_no = $get_last_id->ref_id; 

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
$compny_addrss = mysqli_real_escape_string($con, $_POST['compny_addrss']);
$customer_id = $_POST['customer_id'];
$date=$_POST['date'];
$po_no=$_POST['po_no'];
$po_date=$_POST['po_date'];
$group_subtype=$_POST['group_subtype'];
$shipping_contperson=mysqli_real_escape_string($con, $_POST['shipping_contperson']);
$shipping_country=mysqli_real_escape_string($con, $_POST['shipping_country']);
$shipping_address=mysqli_real_escape_string($con, $_POST['shipping_address']);
$shipping_city=mysqli_real_escape_string($con, $_POST['shipping_city']);
$shipping_state=mysqli_real_escape_string($con, $_POST['shipping_state']);
$shipping_pin=mysqli_real_escape_string($con, $_POST['shipping_pin']);
$shipping_phone=mysqli_real_escape_string($con, $_POST['shipping_phone']);
$shipping_fax=mysqli_real_escape_string($con, $_POST['shipping_fax']);
$pay_terms=mysqli_real_escape_string($con, $_POST['pay_terms']);
$delivery_schedule=mysqli_real_escape_string($con, $_POST['delivery_schedule']);
$terms_conditions=mysqli_real_escape_string($con, $_POST['terms_conditions']);
$po_status = '0';
$ref_id=$q_com.'/'.$year.'/MEDSO/'.$inc_id;
$created_on = date('Y-m-d H:i:s');
$created_by=$_POST['enter_by'];
$attach_po=($_FILES['attach_po']['name'])?time().$_FILES['attach_po']['name']:'';
$grandgst_amnt=$_POST['grandgst_amnt'];
$grandtotal_amnt=$_POST['grandtotal_amnt'];
$bill_type=$_POST['bill_type'];

$fetchchk = mysqli_query($con,"SELECT * FROM `crmmed_po_details` WHERE `customer`='$customer_id' and `po_no`='$po_no' ");
$numchk=mysqli_num_rows($fetchchk);
if($numchk>0)
{
  $msg="Customer PO Already Exist"; 
  header("Location: addpo_order.php?msg=$msg");
}
else{

$query = "INSERT INTO `crmmed_po_details`( `ref_id`,`date`,`subtype`, `customer`, `organisation`, `company_address`,`po_no`,`po_date` ,`po_amount`, `po_gstamt`,`shipping_contperson`, `shipping_country`, `shipping_address`,`shipping_city`,`shipping_state`,`shipping_pin`,`shipping_phone`,`shipping_fax`,`pay_terms`, `delivery_schedule`, `terms_conditions`,`attach_po`,`po_status`,`status`,`created_at`,`created_by`,`bill_type`) VALUES ('$ref_id','$date','$group_subtype','$customer_id','$cmpny_nme','$compny_addrss','$po_no','$po_date','$grandtotal_amnt','$grandgst_amnt','$shipping_contperson','$shipping_country','$shipping_address','$shipping_city','$shipping_state','$shipping_pin','$shipping_phone','$shipping_fax','$pay_terms','$delivery_schedule','$terms_conditions','$attach_po','$po_status','1','$created_on','$created_by','$bill_type')";

$sql = mysqli_query($con, $query);
$last_id = mysqli_insert_id($con); // Getting Last inserted record ID , for Telegram purpose `TelegramTask.php`

if($sql){
move_uploaded_file($_FILES['attach_po']['tmp_name'], 'upload/po_attachment/'.$attach_po);
//$inser_id=mysqli_insert_id($con);

      $nm = count($_POST['material']);
    
      for ($i=0; $i <$nm ; $i++) { 

        $material = $_POST['material'][$i];
        if($material=='transport' || $material=='insurance' || $material=='others'){
          $material_type=2;
        }
        else{
           $material_type=1;
        }
        if($material=='others')
        { 
          $material = $_POST['other_name'];
        }
       
        $hsn = $_POST["hsn"][$i];
        $uom = mysqli_real_escape_string($con,$_POST["uom"][$i]);
        $ordr_qnty = $_POST["ordr_qnty"][$i];
        $rate = $_POST["rate"][$i];
        $amnt = $_POST["amnt"][$i];
        $igst = $_POST["igst"][$i];
        $cgst = $_POST["cgst"][$i];
        $sgst = $_POST["sgst"][$i];
        $igst_amt = $_POST["igst_amnt"][$i];
        $cgst_amt = $_POST["cgst_amnt"][$i];
        $sgst_amt = $_POST["sgst_amnt"][$i];
        $total_gst = $_POST["totalgst_amnt"][$i];
        $total_amt = $_POST["totl_amnt"][$i];


        $quote_qry = mysqli_query($con,"INSERT INTO `crmmed_po_items`(`po_id`, `material_id`,`material_type`,`uom`,`hsn`, `qty`,  `rate`, `amount`, `igst`, `cgst`, `sgst`, `igst_amt`, `cgst_amt`, `sgst_amt`,`total_gst`, `total_amt`,`created_by`,`created_date`,`status`) VALUES ('$last_id','$material','$material_type','$uom','$hsn','$ordr_qnty','$rate','$amnt','$igst','$cgst','$sgst','$igst_amt','$cgst_amt','$sgst_amt','$total_gst','$total_amt','$created_by','$created_on','1')");
      }
   
}

  if($sql){

    //Telegram Notifacation for SO Entry
    //require_once('TelegramNotification.php');
    //soEntryNotification($con,$last_id);


    $msg = "SO Added Successfully.";
    header("Location: addpo_order.php?msg=$msg");
  }
  else{

    $msg = "SO  Added failed ";
    header("Location: addpo_order.php?msg=$msg");
  }
}
}


 ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Add SO Details :" ;} ?> : Suryam Group</title>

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
            var compny_addrss = $("#compny_addrss").val();
            var customer_id =   $("#customer_id").val();
            var po_no = $("#po_no").val();
            var po_date = $("#datetimepicker1").val();
            var group_subtype = $("#group_subtype").val();
            var pay_terms = $("#pay_terms").val();
            var delivery_schedule = $("#delivery_schedule").val();
            var terms_conditions = $("#terms_conditions").val();

            

            if( cmpny_nme ==''){
            $('#cmpny_nme').css("border","2px solid #ec1313");
            alert("Select Company Name.");
            $('#cmpny_nme').focus();
            return false;
            }

            else if( compny_addrss ==''){
           $('#cmpny_nme').css("border","1px solid #D3D3D3");

            $('#compny_addrss').css("border","2px solid #ec1313");
            alert("Select Company Address.");
            $('#compny_addrss').focus();
            return false;
            } 
             else if( po_no ==''){
            $('#cmpny_nme,#compny_addrss').css("border","1px solid #D3D3D3");

            $('#po_no').css("border","2px solid #ec1313");
            alert("Enter Customer PO Number.");
            $('#po_no').focus();
            return false;
            }
            else if( po_date ==''){
            $('#cmpny_nme,#compny_addrss,#po_no').css("border","1px solid #D3D3D3");

            $('#datetimepicker1').css("border","2px solid #ec1313");
            alert("Enter SO Date.");
            $('#datetimepicker1').focus();
            return false;
            }
            else if( group_subtype ==''){
           $('#cmpny_nme,#compny_addrss,#po_no,#datetimepicker1').css("border","1px solid #D3D3D3");

            $('#group_subtype').css("border","2px solid #ec1313");
            alert("Select Group sub type Address.");
            $('#compny_addrss').focus();
            return false;
            }

           else if( customer_id ==''){
           	$('#cmpny_nme,#compny_addrss,#po_no,#datetimepicker1,#group_subtype').css("border","1px solid #D3D3D3");


            $('#customer_id').css("border","2px solid #ec1313");
            alert("Select Customer Name.");
            $('#customer_id').focus();
            return false;
            }
            else if( pay_terms ==''){
            $('#cmpny_nme,#compny_addrss,#po_no,#datetimepicker1,#group_subtype,#customer_id').css("border","1px solid #D3D3D3");


            $('#pay_terms').css("border","2px solid #ec1313");
            alert("Enter Pay terms Name.");
            $('#pay_terms').focus();
            return false;
            }
            else if( delivery_schedule ==''){
          $('#cmpny_nme,#compny_addrss,#po_no,#datetimepicker1,#group_subtype,#customer_id,#pay_terms').css("border","1px solid #D3D3D3");


            $('#delivery_schedule').css("border","2px solid #ec1313");
            alert("Enter Delivery Schedule.");
            $('#delivery_schedule').focus();
            return false;
            }
            else if( terms_conditions ==''){
            $('#cmpny_nme,#compny_addrss,#po_no,#datetimepicker1,#group_subtype#customer_id,#pay_terms,#delivery_schedule').css("border","1px solid #D3D3D3");


            $('#terms_conditions').css("border","2px solid #ec1313");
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update SO Details :"; } else { echo "Add SO Details :" ;} ?> </h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
               <span style="float:right;">
                            <a href="podetails_list.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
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

                                   <span style="text-align:center;color:#2e5f77;"><h3><u>SO Entry</u></h3></span>
                              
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
                                    <label for="date">Date</label>

                                       <input type="text" name="date" id="date" placeholder="YYYY-MM-DD" value="<?php echo date('Y-m-d'); ?>"  class="form-control datepicker" autocomplete="off" readonly>


                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="cmpny_nme">Company Name</label>
                                      <select name="cmpny_nme" id="cmpny_nme"  class="form-control">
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
                            
                            
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="compny_addrss">Company Address</label>

                                       <select name="compny_addrss" id="compny_addrss"  class="form-control">
                                        <option value="">--Select--</option>
                                      <?php $orgn = mysqli_query($con,"SELECT x.*,y.`sname` FROM `pur_address` x, prj_state y WHERE x.`status` = '1' and x.`org_id`='".$_GET['po_comp']."' and x.`addrss_type`='Billing Address' and x.`sid`=y.`id` ");
                                        
                                           while ($rowadd = mysqli_fetch_object($orgn)) { 
                                             
                                               echo "<option value='" . $rowadd->id ."'>" . $rowadd->sname."</option>";
                                            } ?>
                                    
                                   
                                     
                                    </select>


                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="po_no">Customer PO</label>
                                        <input type="text" name="po_no" id="po_no"  value=""  class="form-control" autocomplete="off" >

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="po_date">PO Date</label>
                                       <input type="text" name="po_date" id="datetimepicker1" placeholder="YYYY-MM-DD" value=""  class="form-control datepicker" autocomplete="off" >

                                    
                                </div>
                            </div>
                            
                            
                          </div>
                          <div class="col-lg-12">
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="group_subtype">Sub Type</label>
                                      <select name="group_subtype" id="group_subtype"  class="form-control">

                                       
                                    <option value="">--Select--</option>
                                    <?php
                                        $plcqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `undergrp`='Type' and `grptypnm`='5' and id='70' and  `status`='1'");
                                        while ($fthplc = mysqli_fetch_object($plcqr)) {
                                           $select='';
                                           if ($row->group_subtype == $fthplc->id) {
                                             $select='selected';
                                          }
                                          echo "<option value='".$fthplc->id."'".$select.">".$fthplc->subtypenm."</option>";
                                        }
                                      ?>
                                    </select>
                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="customer_id">Customer Name</label>
                                      <select name="customer_id" id="customer_id"  class="form-control">

                                       
                                    <option value="">--Select--</option>
                                    
                                    </select>
                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="customer_id">Bill Type</label>
                                      <select name="bill_type" id="bill_type"  class="form-control">

                                       
                                    <option value="">--Select--</option>
                                    <option value="1">B2B</option>
                                    <option value="2">B2C</option>
                                    
                                    </select>
                                    
                                </div>
                            </div>
                          </div>
                          
                         
                            <div class="col-lg-12" id="add_resp">
                             
                                <div class="form-group">


                                </div>
                            </div>
                            <div class="col-lg-12">

                                 <div class="table-responsive">
                                   <button type="button" class="btn btn-primary btn-xs add_field_button" style="margin-top: 20px;float: right;"><i class="fa fa-plus fa-fw"></i></button>
                                    <table class="table table-bordered" >
                                      <thead> 

                                            <tr> 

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
                                                <th>&nbsp;</th>

                                                

                                            </tr> 

                                            

                                        </thead> 


                                         <tbody>

                                        <tr>
                             
                                           <td> 
                                            <select class="form-control selectized" name="material[]" id="material" style="width: 200px;" required="">
                                              <option value="">--select--</option>
                                               <?php
                                                  $plcqr = mysqli_query($con, "SELECT * FROM `crmmed_product_details` WHERE   `status`='1'");
                                                  while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                     $select='';
                                                    
                                                    echo "<option value='".$fthplc->id."'".$select.">".$fthplc->model_name."</option>";
                                                  }
                                                ?>
                                              
                                            </select>
                                           </td>
                                           
                                           <td><input type="text" name="hsn[]" id="hsn"  value=""  class="form-control" autocomplete="off" required></td>
                                           <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value=""  class="form-control" autocomplete="off" required onkeyup="return getValues();"></td>
                                           <td><input type="text" name="uom[]" id="uom"  value=""  class="form-control" autocomplete="off" required></td>
                                          <td><input type="text" name="rate[]" id="rate"  value=""  class="form-control rate" autocomplete="off" required onkeyup="return getValues();">
                                            <input type="hidden" name="amnt[]" id="amnt"  value=""  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" ></td>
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
                                           <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value=""  class="form-control tcc" autocomplete="off" required onkeyup="return getValues();"></td>
                                           <td><input type="text" name="uom[]" id="uom"  value=""  class="form-control tcc" autocomplete="off" required></td>
                                          <td><input type="text" name="rate[]" id="rate"  value=""  class="form-control rate tcc" autocomplete="off" required onkeyup="return getValues();">
                                            <input type="hidden" name="amnt[]" id="amnt"  value=""  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" ></td>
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
                                     </tr>
                                      <tr>
                                        <td>INSURANCE <input type="checkbox" name="material[]" class="checkbtntt" value="insurance"></td>
                                        
                                           <td><input type="text" name="hsn[]" id="hsn"  value=""  class="form-control tcc" autocomplete="off" required></td>
                                           <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value=""  class="form-control tcc" autocomplete="off" required onkeyup="return getValues();"></td>
                                            <td><input type="text" name="uom[]" id="uom"  value=""  class="form-control tcc" autocomplete="off" required></td>
                                          <td><input type="text" name="rate[]" id="rate"  value=""  class="form-control rate tcc" autocomplete="off" required onkeyup="return getValues();">
                                            <input type="hidden" name="amnt[]" id="amnt"  value=""  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" ></td>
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
                                     </tr>
                                      <tr>
                                        <td>OTHERS <input type="checkbox" name="material[]" class="checkbtntt" value="others"><input type="text" name="other_name" id=""  value=""  class="form-control tcc" autocomplete="off" required>
                                        </td>
                                        
                                           <td><input type="text" name="hsn[]" id="hsn"  value=""  class="form-control tcc" autocomplete="off" required></td>
                                           <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value=""  class="form-control tcc" autocomplete="off" required onkeyup="return getValues();"></td>
                                            <td><input type="text" name="uom[]" id="uom"  value=""  class="form-control tcc" autocomplete="off" required></td>
                                          <td><input type="text" name="rate[]" id="rate"  value=""  class="form-control rate tcc" autocomplete="off" required onkeyup="return getValues();">
                                            <input type="hidden" name="amnt[]" id="amnt"  value=""  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" ></td>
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
                                     </tr>
                                     <tr>
                                        <td colspan="7" ><span style="float: right;">IGST </span>  </td>
                                        <td></td>
                                        <td><input type="text" name="totaligst_amnt" id="totaligst_amnt"  value=""  class="form-control totaligst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                        <td><!-- <input type="text" name="grandtotal_amnt" id="grandtotal_amnt"  value=""  class="form-control grandtotal_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""> --></td>
                                     </tr>
                                     <tr>
                                        <td colspan="7" ><span style="float: right;">CGST </span>  </td>
                                        <td></td>
                                        <td><input type="text" name="totalcgst_amnt" id="totalcgst_amnt"  value=""  class="form-control totalcgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                        <td><!-- <input type="text" name="grandtotal_amnt" id="grandtotal_amnt"  value=""  class="form-control grandtotal_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""> --></td>
                                     </tr>
                                     <tr>
                                        <td colspan="7" ><span style="float: right;">SGST </span>  </td>
                                        <td></td>
                                        <td><input type="text" name="totalsgst_amnt" id="totalsgst_amnt"  value=""  class="form-control totalsgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                        <td><!-- <input type="text" name="grandtotal_amnt" id="grandtotal_amnt"  value=""  class="form-control grandtotal_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""> --></td>
                                     </tr>
                                     <tr>
                                        <td colspan="7" ><span style="float: right;">TOTAL</span>   </td>
                                        <td></td>
                                        <td><input type="text" name="grandgst_amnt" id="grandgst_amnt"  value=""  class="form-control grandgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                        <td><input type="text" name="grandtotal_amnt" id="grandtotal_amnt"  value=""  class="form-control grandtotal_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                                     </tr>

                                             </tbody>
                                            </table>

                                    </div>

                                  </div> 
                            
                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="customer_id">PAY TERMS  </label>
                                    
                                </div>
                            </div>
                             <div class="col-lg-9">
                                <div class="form-group">
                                     <input type="text" class="form-control" name="pay_terms" id="pay_terms">
                                    
                                </div>
                            </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="customer_id">DELIVERY SCHEDULE </label>
                                    
                                </div>
                            </div>
                             <div class="col-lg-9">
                                <div class="form-group">
                                     <input type="text" class="form-control" name="delivery_schedule" id="delivery_schedule">
                                    
                                </div>
                            </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="customer_id">OTHER TERMS & CONDITIONS  </label>
                                    
                                </div>
                            </div>
                             <div class="col-lg-9">
                                <div class="form-group">
                                     <input type="text" class="form-control" name="terms_conditions" id="terms_conditions">
                                    
                                </div>
                            </div>
                            </div>
                    
</fieldset>

                         
                           
                        
                        <div class="col-lg-12">
                                  <div class="col-lg-3">
                                      <div class="form-group">
                                           <label for="customer_id">Attach PO  </label>
                                           <input type="file" class="form-control" name="attach_po" id="attach_po">
                                          
                                      </div>
                                  </div>
                                  <div class="col-lg-8">
                                <div class="form-group" style="float: right;">
                                          <label for="customer_id">&nbsp; </label>
                                        
                                        
                                    </div>
                                </div>
                                  
                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "uppo"; } else { echo "po" ;} ?>" id="po"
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
               $(wrapper).before('<tr id="append"><td>  <select class="form-control" name="material[]" id="material'+x+'" required> <option value="">--select--</option>  <?php
                          $plcqr = mysqli_query($con, "SELECT * FROM `crmmed_product_details` WHERE   `status`='1'");
                   while ($fthplc = mysqli_fetch_object($plcqr)) {
                    ?>  <option value="<?php echo $fthplc->id ?>"><?php echo $fthplc->model_name ?></option> <?php }    ?>  </select>  </td>         <td><input type="text" name="hsn[]" id="hsn"  value=""  class="form-control" autocomplete="off" required></td>    <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value=""  class="form-control" autocomplete="off" required onkeyup="return getValues();"></td> <td><input type="text" name="uom[]" id="uom"  value=""  class="form-control" autocomplete="off" required></td>  <td><input type="text" name="rate[]" id="rate"  value=""  class="form-control rate tcc" autocomplete="off" required onkeyup="return getValues();">    <input type="hidden" name="amnt[]" id="amnt"  value=""  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" ></td>    <td>     <select class="form-control igst tcc" name="igst[]" id="igst" onchange="return getValues();" style="width: 80px;" >         <option value="">--select--</option>  <?php     $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Integrated' and `iotyp`='Output' and  `status`='1'");   while ($fthplc = mysqli_fetch_object($plcqr)) { ?> <option value="<?php echo $fthplc->intstrate ?>"><?php echo $fthplc->gstslab ?></option> <?php   }      ?>   </select>       <input type="hidden" name="igst_amnt[]" id="igst_amnt"  value=""  class="form-control igst_amnt" autocomplete="off" onkeyup="return getValues();" >  </td>  <td> <select class="form-control gst tcc" name="cgst[]" id="cgst" onchange="return getValues();" style="width: 80px;" >            <option value="">--select--</option>     <?php $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='Central' and `iotyp`='Output' and `status`='1'");  while ($fthplc = mysqli_fetch_object($plcqr)) { ?> <option value="<?php echo $fthplc->intstrate ?>"><?php echo $fthplc->gstslab ?></option> <?php   }  ?>  </select>   <input type="hidden" name="cgst_amnt[]" id="cgst_amnt"  value=""  class="form-control cgst_amnt" autocomplete="off" onkeyup="return getValues();" >    </td> <td>  <select class="form-control gst tcc" name="sgst[]" id="sgst" onchange="return getValues();" style="width: 80px;"  > <option value="">--select--</option>   <?php $plcqr = mysqli_query($con, "SELECT * FROM `fin_gst_slab` WHERE  `taxtyp`='State' and `iotyp`='Output' and `status`='1'");    while ($fthplc = mysqli_fetch_object($plcqr)) {     ?> <option value="<?php echo $fthplc->intstrate ?>"><?php echo $fthplc->gstslab ?></option> <?php   }  ?>  </select>   <input type="hidden" name="sgst_amnt[]" id="sgst_amnt"  value=""  class="form-control sgst_amnt" autocomplete="off" onkeyup="return getValues();" >     </td>  <td><input type="text" name="totalgst_amnt[]" id="totalgst_amnt"  value=""  class="form-control totalgst_amnt"  autocomplete="off" onkeyup="return getValues();" readonly="" style="width: 80px;" ></td>    <td><input type="text" name="totl_amnt[]" id="totl_amnt"  value=""  class="form-control totl_amnt" autocomplete="off" onkeyup="return getValues();" style="width: 80px;"  readonly=""></td> <td><button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></td>  </tr>'); //add input box
        } 
        
         $('#material'+x).selectize({
                  sortField: 'text'
              });
         setGST();
         $('select[name="sgst[]"]').addClass('cursor');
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
        <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
        <script type="text/javascript">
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
              $('#material').selectize({
                  sortField: 'text'
              });

               $(document).on("change",".gst", function(e){ //user click on remove text
                $(this).closest('tr').find('.gst').val($(this).val());
                $(this).closest('tr').find('#sgst').addClass('cursor');
                getValues();
              });
              $(document).on("change","#bill_type", function(e){ //user click on remove text
                if($(this).val()==1)
                {
                   $('.igst').removeClass('cursor');
                   $('.gst').removeClass('cursor');
                   setGST();
                }
                else{
                  $('.igst').addClass('cursor');
                   $('.gst').addClass('cursor');
                }
              });
          });
        </script> 
    </body>
</html>
