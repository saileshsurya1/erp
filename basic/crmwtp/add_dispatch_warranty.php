<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_POST['dispatch_warranty'])){

  //print_r($_POST);exit();

$last_id_qry = mysqli_query($con,"SELECT dispatch_no  FROM crmwtp_dispatch_warranty order by id DESC limit 1;");
$count = mysqli_num_rows($last_id_qry);

if($count >= 1) {
$get_last_id = mysqli_fetch_object($last_id_qry);

$q_no = $get_last_id->dispatch_no; 

$get_last = explode("/", $q_no);

$inc_id= $get_last[3]+1;

} 
else {

$inc_id= 1;

}
                          
 if (date('m') > 3) 
  { $year = date('Y')."-".(date('y') +1); } 
else { $year = (date('Y')-1)."-".date('y'); } 


$customer_id = $_POST['customer_id'];
$unique_id = $_POST['unique_id'];
$date=$_POST['date'];
$factory=$_POST['factory'];
$doc_type=$_POST['doc_type'];
$organasation_id=$_POST['company'];
$compny_addrss=$_POST['compny_addrss'];
$message=mysqli_real_escape_string($con, $_POST['message']);
$status = '1';
$dispatch_status = '0';
$dispatch_no='SI/'.$year.'/RDIS/'.$inc_id;;
$created_on = date('Y-m-d H:i:s');
$created_by=$_POST['enter_by'];
$return_id = $_POST['return_id'];
$rin_no = $_POST['rin_no'];

$query = "INSERT INTO `crmwtp_dispatch_warranty`(`unique_id`,`dispatch_no`,`return_id` ,`organasation_id`,`company_address`, `customer_id`,`date`,`doc_type`,`factory`,`comments`,`created_by`,`created_at`,`dispatch_status`, `status`) VALUES ('$unique_id', '$dispatch_no', '$return_id','$organasation_id','$compny_addrss', '$customer_id','$date','$doc_type', '$factory', '$message', '$created_by','$created_on','$dispatch_status', '$status')";

$sql = mysqli_query($con, $query);


if($sql){
$inser_id=mysqli_insert_id($con);

 $quote_dispitm = mysqli_query($con,"INSERT INTO crmwtp_dispatch_item_invoice (disp_warranty_id,unique_id, return_id,material_id,uom,hsn,disp_qty,status) 
 SELECT '".$inser_id."',unique_id, return_id,material_id,uom,hsn,disp_qty,status FROM crmwtp_dispatch_item_temp where unique_id='$unique_id' ");
 //delete temporary data;
 $del="DELETE FROM `crmwtp_dispatch_item_temp` WHERE `unique_id`='$unique_id'";
 $delsql = mysqli_query($con , $del);
 $_SESSION['token']='';


      $nm = count($_POST['material']);
      
    
      for ($i=0; $i <$nm ; $i++) {
        $k=$i+1;

        $material = $_POST['material'][$i];
       
        $uom = $_POST["uom"][$i];
        $hsn = $_POST["hsn"][$i];
        $qty = $_POST["qty_ord"][$i];
        $rate = $_POST["rate"][$i];
        $amount = $_POST["amount"][$i];
        $igst = $_POST["igst"][$i];
        $cgst = $_POST["cgst"][$i];
        $sgst = $_POST["sgst"][$i];
        $igst_amnt = $_POST["igst_amnt"][$i];
        $cgst_amnt = $_POST["cgst_amnt"][$i];
        $sgst_amnt = $_POST["sgst_amnt"][$i];
        $total_gst = $_POST["total_gst"][$i];
        $total_amount = $_POST["total_amount"][$i];
        
        if($qty!='')
        {

        $quote_qry = mysqli_query($con,"INSERT INTO `crmwtp_dispatch_warranty_items`(`unique_id`,`dispatch_warranty_id`,`material_id`, `uom`,`hsn`,`qty`,`rate`,`amount`,`igst`,`cgst`,`sgst`,`igst_amount`,`cgst_amount`,`sgst_amount`,`total_gst`,`total_amount`,`created_by`,`created_at`,`status`) VALUES ('$unique_id', '$inser_id','$material','$uom','$hsn', '$qty','$rate','$amount','$igst','$cgst','$sgst','$igst_amnt','$cgst_amnt','$sgst_amnt','$total_gst', '$total_amount','$created_by','$created_on','1')");
        
        }
      }
   
}

if($sql){

    //Telegram Notifacation for DO Entry
  //require_once('TelegramNotification.php');
  //doEntryNotification($con,$inser_id);

  $msg = "DO against  warranty  Added Successfully.";
  header("Location: add_dispatch_warranty.php?msg=$msg");
}
else{

  $msg = "DO against  warranty  Added failed ";
  header("Location: add_dispatch_warranty.php?msg=$msg");
}
}


 ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Update  DO against warranty "; } else { echo "Add DO against warranty :" ;} ?> : Suryam Group</title>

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
              
            $("#dispatch_warranty").click(function(){
             
            var factory = $("#factory").val();
            var customer_id =   $("#customer_id").val();
            var doc_type = $("#doc_type").val();
            var company = $("#company").val();
            //var rin_no = $("#rin_no").val();

            
            if( customer_id ==''){

            $('.cust').css("border","2px solid #ec1313");
            alert("Select Customer Name.");
            $('.cust').focus();
            return false;
            }
             
            else if( factory ==''){
            $('.cust').css("border","1px solid #D3D3D3");

            $('#factory').css("border","2px solid #ec1313");
            alert("Select Factory Name.");
            $('#factory').focus();
            return false;
            }
            else if( doc_type ==''){
            $('.cust,#factory').css("border","1px solid #D3D3D3");

            $('#doc_type').css("border","2px solid #ec1313");
            alert("Please select Doc type.");
            $('#doc_type').focus();
            return false;
            } 
            else if( company ==''){
            $('.cust,#factory,#doc_type').css("border","1px solid #D3D3D3");

            $('#company').css("border","2px solid #ec1313");
            alert("Please select Organisation.");
            $('#company').focus();
            return false;
            }
             /*else if( rin_no ==''){
            $('.cust,#factory,#doc_type,#company').css("border","1px solid #D3D3D3");

            $('#rin_no').css("border","2px solid #ec1313");
            alert("Please select RIN No.");
            $('#rin_no').focus();
            return false;
            }*/
           
           
            

            else {
              return true;
            }

            });
            });

          </script>

<script>

function getReturnItems()
{
  var rin_no = $('#rin_no').val();
  var customer = $('#customer_id').val();
  if(rin_no != "") {
        $.ajax({
          url:"get_return_items.php",
          data:{rin_no:rin_no,customer:customer},
          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            $('#returnitem_list').html(resp);
            $('#addbtn').show();

          }

        });

      } 
      else if(rin_no ==''){
         
         $('#returnitem_list').html('');

      }
  
}
function getCustomerDetails()
{
  var customer = $('#customer_id').val();
  if(customer != "") {
        $.ajax({
          url:"getcustomerdetails.php",
          data:{customer:customer},
          type:'POST',

          success:function(response) {

            var resp = JSON.parse(response);

            $('#contact').val(resp['title']);
            $('#cell').val(resp['cell']);


          }

        });

      } 
      else if(customer ==''){
         
         $('#contact').val('');
         $('#cell').val('');

      }
  
}
</script>


<style type="text/css">
  .cursor{
    pointer-events: none;
    background: #eee;
  }
  .table-responsive
  {
    overflow: unset;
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update DO  against warranty :"; } else { echo "Add DO against  warranty :" ;} ?> </h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
               <span style="float:right;">
                            <a href="dispatch_warranty.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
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

                                   <span style="text-align:center;color:#2e5f77;"><h3><u>DO against  warranty</u></h3></span>
                              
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
                                    <label for="customer_id">Customer Name</label>
                                      <select name="customer_id" id="customer_id"  class="form-control selectized cust">

                                       
                                    <option value="">--Select--</option>
                                    <?php 
                                      $sql = "SELECT x.* FROM `fin_customers` x WHERE x.`status` = '1' AND x.`cust_status`='1' and x.`group_subtype`='11'  order by x.companynm ASC ";
                                        $res = mysqli_query($con, $sql);
                                          if(mysqli_num_rows($res) > 0) {
                                            while($row = mysqli_fetch_object($res)) {

                                              echo "<option value='".$row->id."'>".$row->companynm."</option>"; 

                                            }
                                        } 
                                     ?>
                                    
                                    </select>
                                     <input type="hidden" name="cu_sid" id="cu_sid" class="form-control" >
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
                             
                            
                             
                            
                            
                          </div>
                          <div class="col-lg-12">
                          
                           
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="contact">Contact</label>
                                        <input type="text" name="contact" id="contact"  value=""  class="form-control" autocomplete="off"  readonly=""  >

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="doc_type">Doc Type</label>
                                      <select name="doc_type" id="doc_type"  class="form-control">
                                        <option value="">--Select--</option>
                                        <option value="1">Invoice</option>
                                        <option value="2">Challan</option>
                                     
                                   
                                     
                                    </select>
                                    
                                </div>
                            </div>
                            
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="factory">Factory</label>

                                       <select name="factory" id="factory"  class="form-control">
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
                              <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="cell">Cell</label>
                                        <input type="text" name="cell" id="cell"  value=""  class="form-control" autocomplete="off" readonly="" >

                                    
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="company">Organisation</label>
                                        <select name="company" id="company" class="form-control" onchange="getComapanyAddress();" >
                                      <option value="">--Select--</option>
                                       <?php $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status` = '1' ");
                                     while ($roworg = mysqli_fetch_object($orgn)) { 
                                         echo "<option value='" . $roworg->id ."'>" . $roworg->organisation."</option>";
                                      } ?>
                                      
                                    </select>
                                    <input type="hidden" name="co_sid" id="co_sid">
                                    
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
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="rin_no">RIN No</label>
                                        <select name="rin_no" id="rin_no" class="form-control" >
                                      <option value="">--Select--</option>
                                       
                                      
                                    </select>

                                    
                                </div>
                            </div>
                            
                            
                          </div>
                          
                         
                            
                            <div class="col-lg-12">

                                 <div class="table-responsive" id="aptbl">
                                   <!-- <div class="form-group" style="text-align:right;">
                                    <input type="button" id="addrem" name="addrem" class="btn btn-xs btn-primary" value="+ Add">
                                    </div> -->
                                    <table  class="table table-bordered" >
                                        <thead> 

                                          <tr> 
                                              <th>SL NO</th>
                                              <th>MATERIAL</th>
                                              <th>UOM</th>
                                              <th>HSN</th>
                                              <th>QTY RET.</th>
                                              <th>DISPATCHED</th>
                                              <th>DISP</th>
                                              <th>PENDING</th>

                                          </tr> 

                                          

                                      </thead> 


                                      <tbody id="returnitem_list">
                                        
                                      </tbody>
                                    </table>
                                      <div id="addbtn" class="form-group" style="text-align:right; display: none;">
                                      <input type="button" id="addrem" name="addrem" class="btn btn-xs btn-primary" value="+ Add">
                                      </div>
                                    </div>

                                  </div> 
                              <div class="col-lg-12">
                                 <div class="table-responsive" id="item_list">
                                 </div>
                               </div>
                            
                            
                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="message">Message </label>
                                    
                                </div>
                            </div>
                             <div class="col-lg-9">
                                <div class="form-group">
                                     <textarea cols="3" rows="4" class="form-control" name="message" id="message"></textarea> 
                                    
                                </div>
                            </div>
                            </div>
                            
                    
</fieldset>

                         
                           
                        
                        <div class="col-lg-12">
                                  
                                  <div class="col-lg-8">
                                <div class="form-group" style="float: right;">
                                          <label for="returnitm">&nbsp; </label>
                                        
                                        
                                    </div>
                                </div>
                                  
                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "uppo"; } else { echo "dispatch_warranty" ;} ?>" id="dispatch_warranty"
                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "Submit" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                            </div>
                    </form>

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
           
                $("#customer_id").change(function() { 
                 getreturn_no();
                 getCustomerDetails();

                });
                $("#company").change(function() { 
                 getreturn_no();

                });
                $("#rin_no").change(function() { 
                 getReturnItems();

                });
            $(".checkall").click(function () {
                $(".checkbtntt").prop('checked', $(this).prop('checked'));
                //$('.qtt').attr('readonly', false);
            });
            $('#material_name').selectize({
                sortField: 'text'
            });
             $('#customer_id').selectize({
                sortField: 'text'
            });
            
          });

          $(document).ready(function() {
            var wrapper         = $("#aptbl"); 
            var add_button      = $("#addrem"); 
            
            var x = 1; 
            var y = 10;
            $(add_button).click(function(e){ 
                var serial=$('#aptbl').find('*').serialize();
                //alert(serial);
                var doc_type=$('#doc_type').val();
                var customer_id=$('#customer_id').val();
                var compny_addrss=$('#compny_addrss').val();
                if(customer_id=='')
                {
                   $('.cust').css("border","2px solid #ec1313");
                    alert("Select Customer Name.");
                    $('.cust').focus();
                }
                else if(compny_addrss=='')
                {
                  $('#compny_addrss').css("border","2px solid #ec1313");
                    alert("Select Company Address.");
                    $('#compny_addrss').focus();
                }
                else if(doc_type=='')
                {
                  $('#doc_type').css("border","2px solid #ec1313");
                    alert("Select Doc Type.");
                    $('#doc_type').focus();
                }
                else
                {
                  $('.cust,#compny_addrss,#doc_type').css("border","1px solid #D3D3D3");
                $.ajax({
                      url:"get_return_item_entry_temp.php",
                      data:serial+ "&doc_type="+doc_type,
                      type:'POST',

                      success:function(response) {

                        var resp = $.trim(response);

                        $('#item_list').html(resp);
                        $('#returnitem_list').html('');
                        $('#rin_no').val('');
                         setGST();

                      }

                    });
            }
            
            });

             $("#customer_id").change(function() { 
                  var customer = $(this).val();

                  if(customer != "") {
                    $.ajax({
                      url:"getcust_state.php",
                      data:{custmr_id:customer},
                      type:'POST',

                      success:function(response) {

                        var resp = $.trim(response);

                        $('#cu_sid').val(resp);

                       setGST();

                      }

                    });

                  } 
                  else if(customer ==''){
                     
                     $('#cu_sid').val(resp);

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

          
           function getreturn_no()
               {
                   var customer = $('#customer_id').val();
                   var company = $('#company').val();

                  if(customer != "") {
                    $.ajax({
                      url:"get_return_inwardno.php",
                      data:{socustmr_id:customer,company:company},
                      type:'POST',

                      success:function(response) {

                        var resp = $.trim(response);

                        $('#rin_no').html(resp);


                      }

                    });

                  } 
                  else if(customer ==''){
                     
                     $('#rin_no').html('');

                  }
               }
            function getbalance(str)
            {
              var qty=$('#qty_appv'+str).val();
              var qty_pend=$('#qty_pend'+str).val();
              if(Number(qty)>Number(qty_pend)){
                alert('Qty disp should not grater than qty pending ');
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
            function getComapanyAddress()
            {
              var comp_id=$('#company').val();
              if(comp_id!='')
              { 
                $.ajax({
                url:"get_companywise_address_list.php",
                data:{comp_id:comp_id},
                type:'POST',

                success:function(response) {

                  var resp = $.trim(response);

                  $('#compny_addrss').html(resp);
                 

                }

              });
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
            /*$(document).on("change",".matsel", function(e){ //user click on remove text
             var matid= $(this).val();
             var wrwp=$(this);
               if(matid!=''){
                  $.ajax({
                      url:"getmaterialdetails.php",
                      data:{matid:matid,transpt:0,distns:0},
                      type:'POST',

                      success:function(response) {

                        var resp = JSON.parse($.trim(response));

                         $(wrwp).closest('#append').find('#hsn_code').val(resp['hsn']);
                         $(wrwp).closest('#append').find('#uom').val(resp['uom']);


                      }

                    });
                  
                }
              });*/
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



               if(obj[i].name == "qty_ord[]"){ 
                var ordr_qnty = obj[i].value;
                }
             
               if(obj[i].name == "rate[]"){
                var rate = obj[i].value;

               }
              if(obj[i].name == "amount[]"){
                var amount = obj[i].value;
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
               
               
             
              
              if(obj[i].name == "amount[]") {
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
              if(obj[i].name == "total_gst[]") {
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

              if(obj[i].name == "total_amount[]") {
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

  /*$(document).on("keyup change", function() { //input type added due to multiple field key up......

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
}*/

 
</script> 
    </body>
</html>
