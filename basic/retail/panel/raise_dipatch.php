<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Retail Module <Module name for which is it used>
# Page Name: raise_dipatch.php <self page name>
# About Page: This page is used to raise the Dispatch and here only the data gets inserted in to table rtl_dispatch_details and rtl_dispatch_items
# Creation By: Sushmita Bhadra <who created the page>
# Creation Date: 2021-09-14 <page creation date>

# Modification By:  <who recently modified this page>
# Modification Date:  <page modification date>

# Linked Page(s): dofactory_list.php<pages name that link with this page>
# Database Tables:rtl_dispatch_details,rtl_doitems, rtl_dolist, rtl_dispatch_items,`mstr_emp` ,fin_customers ,rtl_add_so  <tables name that link with this page>

-->

<?php
if(isset($_POST['dispatch']))
{


$last_id_qry = mysqli_query($con,"SELECT challan_no  FROM rtl_dispatch_details order by id DESC limit 1;");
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


 $query = "INSERT INTO `rtl_dispatch_details`( `date` ,`do_id`,`customer`,`challan_no`, `so_no`,`challan_date`,`shipping_contperson`,`shipping_country`,`shipping_address`,`shipping_city`,`shipping_state`,`shipping_pin`,`shipping_phone`,`shipping_fax`,`delivery_schedule`,`transporter`,`gstin_no`,`lr_no`,`vehicle_no`,`mode`,`rc_status`,`driver_name`,`driver_contno`,`driver_altno`,`dl_no`,`dl_status`,`created_by`,`created_at`, `status`) VALUES ('$date','$do_no','$customer_id','$challan_no','$po_no','$chalan_date', '$shipping_contperson', '$shipping_country','$shipping_address','$shipping_city','$shipping_state','$shipping_pin','$shipping_phone','$shipping_fax','$delivery_schedule','$transporter','$gstin_no','$lr_no', '$vehicle_no','$mode','$rc_status','$driver_name','$driver_no','$alt_no','$dl_no','$dl_status', '$created_by','$created_on', '$status')"; 

$sql = mysqli_query($con, $query);




if($sql){
$inser_id=mysqli_insert_id($con);

      $nm = count($_POST['material']);

      for ($i=0; $i <$nm ; $i++) { 

        $material = $_POST['material'][$i];
       /* if($material=='transport' || $material=='insurance' || $material=='others'){
          $material_type=2;
        }
        else{
           $material_type=1;
        }
        if($material=='others')
        { 
          $material = $_POST['other_name'];
        }*/
       
        $qty_disp = $_POST["qty_disp"][$i];
        if($qty_disp!='')
        {
        $quote_qry = mysqli_query($con,"INSERT INTO `rtl_dispatch_items`(`dispatch_id`,`do_id`,`so_no`, `material_id`, `dispatch_qty`,`status`) VALUES ('$inser_id','$do_no','$po_no','$material','$qty_disp','1')");
        }

      }

      //challan amount updated
        $total_amt = 0;
  $result2 = mysqli_query($con,"SELECT x.*,y.* FROM `rtl_so_items` x,rtl_dispatch_items y ,rtl_add_so z WHERE   x.`status`='1'  AND z.`id`=x.`po_id` AND  z.`ref_id`=y.`so_no`  AND  y.`material_id`=x.`material_id` AND y.`dispatch_id`='$inser_id' ORDER BY x.`id` ASC ");


  //echo "SELECT x.*,y.* FROM `rtl_so_items` x,rtl_dispatch_items y ,rtl_add_so z WHERE   x.`status`='1'  AND z.`id`=x.`po_id` AND  z.`ref_id`=y.`so_no`  AND  y.`material_id`=x.`material_id` AND y.`dispatch_id`='$inser_id' ORDER BY x.`id` ASC ";

           while($row2=mysqli_fetch_object($result2))
           {
              $amount=$row2->dispatch_qty*$row2->rate;
             // $igst=($amount*$row2->igst)/100;
              //$cgst=($amount*$row2->cgst)/100;
             // $sgst=($amount*$row2->sgst)/100;
              //$tot_gst=$igst+$cgst+$sgst;
              //$tot_amount=$amount// +$tot_gst;
                
              $total_amt+=$amount;
          }
        $querychln=mysqli_query($con,"UPDATE rtl_dispatch_details SET `challan_amount`='$total_amt' WHERE id='$inser_id'");
        //Chalan amount end
   
}

if($sql){

  //Telegram Notifacation for Invoice Generation
  //require_once('TelegramNotification.php');
  //challanEntryNotification($con,$inser_id);

  

  $msg = "Dispatch Added Successfully.";
  header("Location: dispatch_details.php?msg=$msg");
}
else{

  $msg = "Dispatch  Added failed ";
  header("Location: dispatch_details.php?msg=$msg");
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

        <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
   

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->
    
        <link rel="shortcut icon" href="images/favicon.png" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous">
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
});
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
              
            $("#dispatch").click(function(){
             
            var do_no = $("#do_no").val();
            var driver_name=$("#driver_name").val();
           //var valid_driver_name=@"^[a-zA-Z\s\.]+$";
             var driver_no=$("#driver_no").val();
             var alt_no=$("#alt_no").val();
            var valid_contact_no1 = /^\d{10}$/;
             var valid_contact_no2 = /^\d{10}$/;
            
            if( do_no ==''){
            $('#customer_id').css("border","1px solid #D3D3D3");

            $('#do_no').css("border","2px solid #ec1313");
            alert("Select DO Number.");
            $('#do_no').focus();
            return false;
            }



           if( driver_name ==''){
            $('#customer_id').css("border","1px solid #D3D3D3");

            $('#driver_name').css("border","2px solid #ec1313");
            alert("Enter Driver Name.");
            $('#driver_name').focus();
            return false;
            }

           //  else if(!valid_driver_name.test(driver_name))
           // {
           //  $('#customer_id').css("border","1px solid #D3D3D3");

           //  $('#driver_name').css("border","2px solid #ec1313");
           //  alert("Enter a valid name");
           //  $('#driver_name').focus();
           //  return false;
           // }
// 



            else if( driver_no ==''){
            $('#customer_id,#driver_name').css("border","1px solid #D3D3D3");

            $('#driver_no').css("border","2px solid #ec1313");
            alert("Select Driver's Mobile Number.");
            $('#driver_no').focus();
            return false;
            }

             else if(!valid_contact_no1.test(driver_no)){
          $('#customer_id,#driver_name').css("border","1px solid #D3D3D3");

            $('#driver_no').css("border","2px solid #ec1313");
            alert("Enter a valid Contact number.");
            $('#driver_no').focus();
            return false;
            } 



            else if( alt_no ==''){
            $('#customer_id,#driver_name,#driver_no').css("border","1px solid #D3D3D3");

            $('#alt_no').css("border","2px solid #ec1313");
            alert("Enter alternate phone number.");
            $('#alt_no').focus();
            return false;
            }

             else if(!valid_contact_no2.test(alt_no)){
           $('#customer_id,#driver_name,#driver_no').css("border","1px solid #D3D3D3");

            $('#alt_no').css("border","2px solid #ec1313");
            alert("Enter a valid Contact number.");
            $('#alt_no').focus();
            return false;
            } 



           else  if($('input[type=checkbox]:checked').length == 0)
            {
                alert ( "Please select at least one  Material" );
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
   getDodetails();
  function getDodetails()
{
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
            getFactorydetails();
            getCustomeraddress();
            getPoItems();

          }

        });

      } 
      else if(do_no ==''){
        getFactorydetails();
        getCustomeraddress();
         getPoItems();
          $('#po_no').html('');
         $('#po_contact').val('');
         $('#po_cell').val('');
         $('#datetimepicker1').val('');
         $('#datetimepicker2').val('');
         $('#customer_id').val('');
         $('#factory').val('');
         $('#delivery_schedule').val('');
      }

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
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Dispatch Details :"; } else { echo "Add Dispatch Details :" ;} ?> </h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
               <span style="float:right;">
                            <a href="dofactory_list.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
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

                                   <span style="text-align:center;color:#2e5f77;"><h3><u>Dispatch Entry</u></h3></span>
                              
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
                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="factory">Factory</label>

                                       <select name="factory" id="factory"  class="form-control cursor" readonly>
                                        <option value="">--Select--</option>
                                      <?php $orgn = mysqli_query($con,"SELECT * FROM `crmwtp_factory` WHERE `status` = '1'  ");
                                        
                                           while ($rowadd = mysqli_fetch_object($orgn)) { 
                                             
                                               echo "<option value='" . $rowadd->id ."'>" . $rowadd->factory_name."</option>";
                                            } ?>
                                    
                                   
                                     
                                    </select>


                                </div>
                            </div>
                             
                            </div>
                          <div class="col-lg-12">
                             <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="enter_by">Entered By</label>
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
                            
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="po_contact">Contact</label>
                                        <input type="text" name="po_contact" id="po_contact"  value=""  class="form-control" autocomplete="off" readonly="" >

                                    
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="factory_contact">Factory Contact</label>
                                        <input type="text" name="factory_contact" id="factory_contact"  value=""  class="form-control" autocomplete="off"  readonly="">

                                    
                                </div>
                            </div>

                            
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="do_no">DO No</label>
                                     <select name="do_no" id="do_no"  class="form-control">

                                     <?php
                                        $eq = "SELECT * FROM `rtl_dolist` WHERE `status`='1' AND so_status='1' AND id='".$_GET['so_id']."'";
                                        $efq=mysqli_query($con,$eq); 

                                        while ($egq = mysqli_fetch_object($efq))
                                            { 
                                          echo '<option value="'. $egq->id . '">' . $egq->so_no.'</option>';
                                            }
                                      ?>
                                       </select>

                                    
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="po_cell">Cell</label>
                                        <input type="text" name="po_cell" id="po_cell"  value=""  class="form-control" autocomplete="off" readonly="" >

                                    
                                </div>
                            </div>
                            
                              <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="factory_cell">Factory Cell</label>
                                        <input type="text" name="factory_cell" id="factory_cell"  value=""  class="form-control" autocomplete="off" readonly="" >

                                    
                                </div>
                            </div>
                             
                           
                          </div>

                          <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="so_date">DO Date</label>
                                       <input type="text" name="so_date" id="datetimepicker2" placeholder="YYYY-MM-DD" value=""  class="form-control datepicker" autocomplete="off" readonly="" >

                                    
                                </div>
                            </div>
                            
                             
                            
                        
                           
                           
                          </div>
                          <div class="col-lg-12">
                            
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
                                    <label for="so_date">SO Date</label>
                                       <input type="text" name="so_date" id="datetimepicker1" placeholder="YYYY-MM-DD" value=""  class="form-control datepicker" autocomplete="off"  readonly="">

                                    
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
                                     <input type="text" class="form-control" name="delivery_schedule" id="delivery_schedule" readonly="">
                                    
                                </div>
                            </div>
                            </div>
                          
                         <div class="col-lg-12" id="add_resp">
                             
                                <div class="form-group">

                                </div>
                            </div>

                            
                            <div class="col-lg-12">

                                 <div class="table-responsive">
                                    <table class="table table-bordered" >
                                        <thead> 

                                          <tr> 
                                              <th><input type="checkbox" name="selectall" class="checkall cursor" value="all"></th>
                                              <th>SlNo</th>
                                              <th>Material</th>
                                              <th>UOM</th>
                                              <th>HSN</th>
                                              <th>DO Qty</th>
                                              <th>Dispatch</th>
                                              <th>Balance</th>
                                              

                                          </tr> 

                                          

                                      </thead> 


                                      <tbody id="poitem_list">
                                      </tbody>
                                    </table>

                                    </div>

                                  </div> 
                            
                            
                            
                            
                    
</fieldset>
                           <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="compny_addrss">Transporter:</label>

                                        <input type="text" name="transporter" id="transporter"  value=""  class="form-control" autocomplete="off" >


                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="gstin_no">GSTIN  No</label>
                                        <input type="text" name="gstin_no" id="gstin_no"  value=""  class="form-control" autocomplete="off" >

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="lr_no">LR/RR  No</label>
                                        <input type="text" name="lr_no" id="lr_no"  value=""  class="form-control" autocomplete="off" >

                                    
                                </div>
                            </div>
                            
                            
                          </div>
                         <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="vehicle_no">Vehicle no</label>
                                         <input type="text" name="vehicle_no" id="vehicle_no"  value=""  class="form-control" autocomplete="off" >

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="rc_status">RC Status</label>
                                      <select name="rc_status" id="rc_status"    class="form-control">
                                          <option value="">select</option>
                                          <option value="Active">Active</option>
                                          <option value="Inactive">Inactive</option>
                                      </select>

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="mode">Mode</label>
                                      <select name="mode" id="mode"    class="form-control">
                                          <option value="">select</option>
                                          <option value="By Road">By Road</option>
                                          <option value="By Rail">By Rail</option>
                                          <option value="By Ship">By Ship</option>
                                          <option value="By Air">By Air</option>
                                          <option value="By Others">By Others</option>
                                      </select>

                                    
                                </div>
                            </div>
                            
                            
                            
                          </div> 
                           <div class="col-lg-12">
                           
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="driver_name">Driver Name</label>
                                       <input type="text" name="driver_name" id="driver_name"  value=""  class="form-control" autocomplete="off" >

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="driver_no">Driver No</label>
                                         <input type="text" name="driver_no" id="driver_no"  value=""  class="form-control" autocomplete="off" >

                                    
                                </div>
                            </div>
                             <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="alt_no">Alt NO:</label>

                                       <input type="text" name="alt_no" id="alt_no"  value=""  class="form-control" autocomplete="off" >


                                </div>
                            </div>
                            
                            
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="dl_no">DL No</label>
                                         <input type="text" name="dl_no" id="dl_no"  value=""  class="form-control" autocomplete="off" >

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="dl_status">DL Status</label>
                                         <select name="dl_status" id="dl_status"   class="form-control">
                                          <option value="">select</option>
                                          <option value="Active">Active</option>
                                          <option value="Inactive">Inactive</option>
                                      </select>

                                    
                                </div>
                            </div>
                            
                            
                            
                          </div>

                         
                           
                        
                        <div class="col-lg-12">
                                  
                                  <div class="col-lg-8">
                                <div class="form-group" style="float: right;">
                                          <label for="customer_id">&nbsp; </label>
                                        
                                        
                                    </div>
                                </div>
                                  
                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "updispatch"; } else { echo "dispatch" ;} ?>" id="dispatch"
                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                            </div>
                    </form>

				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>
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
             function ValidateNumberOnly()
            {
            if ((event.keyCode < 48 || event.keyCode > 57)) 
            {
               event.returnValue = false;
            }
            }
        </script> 
    </body>
</html>
