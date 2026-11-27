<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!-- 
::Page Nomenclature::

# Module Name: Retail Module <Module name for which is it used>
# Page Name: add_return_inward.php <self page name>
# About Page: This page is used for adding the materials that are to be returned..
        
# Creation By: Sushmita Bhadra <who created the page>
# Creation Date: 2021-09-21 <page creation date>

# Modification By: <who recently modified this page>
# Modification Date: <page modification date>

# Linked Page(s): getcollection_polist.php, corres_cust_mate.php, getmaterialdetails.php, return_inward_list.php<pages name that link with this page>
# Database Tables: rtl_return_inward, rtl_return_inward_items, rtl_return_attachment <tables name that link with this page>

-->
<?php
if(isset($_POST['return_inward'])){

  

$last_id_qry = mysqli_query($con,"SELECT return_inward_no  FROM rtl_return_inward order by id DESC limit 1;");// $last_id_qry=SI/2021-22/RET_RETURN/2;
$count = mysqli_num_rows($last_id_qry);//$count=1;

if($count >= 1) {//1>=1(condition true)
$get_last_id = mysqli_fetch_object($last_id_qry);
// $get_last_id=mysqli_fetch_object(SI/2021-22/RET_RETURN/2);

$q_no = $get_last_id->return_inward_no;//$q_no=SI/2021-22/RET_RETURN/2 

$get_last = explode("/", $q_no);
/*$get_last= explode("/",SI/2021-22/RET_RETURN/2);
o/p : of explode() 
Array ( [0] => SI
        [1] => 2021-22 
        [2] => RET_RETURN 
        [3] => 2 ) ;

*/


$inc_id= $get_last[3]+1;// $inc_id=2 +1= 3;

} 
else {

$inc_id= 1;

}
                          
 if (date('m') > 3) 
  { $year = date('Y')."-".(date('y') +1); } 
else { $year = (date('Y')-1)."-".date('y'); } 
 



$customer_id = $_POST['customer_id'];
$date=$_POST['date'];
$factory=$_POST['factory'];
$vehicle_no=$_POST['vehicle_no'];
$transporter=$_POST['transport'];
$stock_qlty=$_POST['stock_qlty'];
$message=mysqli_real_escape_string($con, $_POST['message']);
$status = '1';
$return_inward_no='SI/'.$year.'/RET_RETURN/'.$inc_id;
$created_on = date('Y-m-d H:i:s');
$created_by=$_POST['enter_by'];


$query = "INSERT INTO `rtl_return_inward`( `date` ,`return_inward_no`,`customer_id`, `factory`,`vehicle_no`,`transporter`,`stock_qlty`,`message`,`created_by`,`created_on`, `status`) VALUES ('$date','$return_inward_no','$customer_id','$factory', '$vehicle_no','$transporter','$stock_qlty', '$message', '$created_by','$created_on', '$status')";

$sql = mysqli_query($con, $query);


if($sql){
$inser_id=mysqli_insert_id($con);/*

eg:
1st Time
----------

$inser_id= 1;

2nd time
--------

$inser_id= 2;
*/

      $nm = count($_POST['material_name']);
      /*
      for 1st time
      ---------
       nm=1;

      for 2nd time
      -----------
      nm=2;
      */
    
      for ($i=0; $i <$nm ; $i++) {
        $k=$i+1;
       $athh= 'attach'.$k;
       /*
       when nm=2;
       $athh= attach1;
       $atth= attach2
       */

       $attach=$_FILES[$athh]['name'];

        $material = $_POST['material_name'][$i];
       
        $uom = $_POST["uom"][$i];
        $hsn_code = $_POST["hsn_code"][$i];
        $qty = $_POST["qty"][$i];
        
        if($qty!='')
        {

        $quote_qry = mysqli_query($con,"INSERT INTO `rtl_return_inward_items`(`return_id`,`material_id`, `uom`,`hsn`,`qty`,`status`) VALUES ('$inser_id','$material','$uom','$hsn_code','$qty','1')");

         /*
eg:
1st Time 
---------
$inser_id=1; and only one material is there
         $quote_qry = mysqli_query($con,"INSERT INTO `rtl_return_inward_items`(`return_id`,`material_id`, `uom`,`hsn`,`qty`,`status`) VALUES ('1','$material','$uom','$hsn_code','$qty','1')");


2nd time
---------

$inser_id=2; and only 2 materials are there

        $quote_qry = mysqli_query($con,"INSERT INTO `rtl_return_inward_items`(`return_id`,`material_id`, `uom`,`hsn`,`qty`,`status`) VALUES ('2','$material','$uom','$hsn_code','$qty','1')");

        $quote_qry = mysqli_query($con,"INSERT INTO `rtl_return_inward_items`(`return_id`,`material_id`, `uom`,`hsn`,`qty`,`status`) VALUES ('2','$material','$uom','$hsn_code','$qty','1')");

 */
        //Attachment upload
         $return_item_id=mysqli_insert_id($con);
          foreach($attach as $key=>$attachment){
            if($attachment)
            {
          $attach_qry = mysqli_query($con,"INSERT INTO `rtl_return_attachment`(`return_item_id`,`attach`,`status`) VALUES ('$return_item_id','$attachment','1')");
          move_uploaded_file($_FILES[$athh]['tmp_name'][$key], 'image_store/return_attachment/'.$attachment);
            }
          }
        }
      }
   
}

if($sql){

    //Telegram Notifacation for DO Entry
  //require_once('TelegramNotification.php');
  //doEntryNotification($con,$inser_id);

  $msg = "Retun quantity  Added Successfully.";
  header("Location: add_return_inward.php?msg=$msg");
}
else{

  $msg = "Retun quantity  Added failed ";
  header("Location: add_return_inward.php?msg=$msg");
}
}


 ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Update  Return Inward Details :"; } else { echo "Add Return Inward Dettails :" ;} ?> : Suryam Group</title>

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
              
            $("#return_inward").click(function(){
             
            var factory = $("#factory").val();
            var customer_id =   $("#customer_id").val();
            var stock_qlty = $("#stock_qlty").val();

            
            if( customer_id ==''){

            $('#customer_id').css("border","2px solid #ec1313");
            alert("Select Customer Name.");
            $('#customer_id').focus();
            return false;
            }
             
            else if( factory ==''){
            $('#customer_id').css("border","1px solid #D3D3D3");

            $('#factory').css("border","2px solid #ec1313");
            alert("Select Factory Name.");
            $('#factory').focus();
            return false;
            }
            else if( stock_qlty ==''){
            $('#customer_id,#factory').css("border","1px solid #D3D3D3");

            $('#stock_qlty').css("border","2px solid #ec1313");
            alert("Please select stock quality.");
            $('#stock_qlty').focus();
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
   

    $("#po_no").change(function() { 
      var po_no = $(this).val();
      var customer = $('#customer_id').val();

      if(po_no != "") {
        $.ajax({
          url:"getpodetails.php",
          data:{po_no:po_no,customer:customer},
          type:'POST',

          success:function(response) {

            var resp = JSON.parse($.trim(response));

            $('#po_contact').val(resp['po_contact']);
            $('#po_cell').val(resp['po_cell']);
            $('#organisation').val(resp['po_org']);
            $('#po_id').val(resp['po_id']);

            getPoItems();

          }

        });

      } 
      else if(po_no ==''){
         getPoItems();
         $('#po_contact').val('');
         $('#po_cell').val('');
         $('#organisation').val('');
         $('#po_id').val('');
      }

    });
 /* $("#factory").change(function() { 
      var factory = $(this).val();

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

    });*/

  });
/*function getPoItems()
{
  var po_no = $('#po_no').val();
  var customer = $('#customer_id').val();
  if(po_no != "") {
        $.ajax({
          url:"get_poitems.php",
          data:{po_no:po_no,customer:customer},
          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            $('#poitem_list').html(resp);


          }

        });

      } 
      else if(po_no ==''){
         
         $('#poitem_list').html('');

      }
  
}*/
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
               
			   <?php require_once('../../header.php'); // include Header Portion ?>
               
			   <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Return Inward Details :"; } else { echo "Add Return Inward Details :" ;} ?> </h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
               <span style="float:right;">
                            <a href="return_inward_list.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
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

                                   <span style="text-align:center;color:#2e5f77;"><h3><u>Return Inward Entry</u></h3></span>
                              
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
            
                                     <select name="customer_id" id="customer_id"  class="form-control" onchange="getmaterial()">

                                       
                                    <option value="">--Select--</option>
                                    <?php 
                                      $sql = "SELECT x.*,x.`id` as 'cust_id' ,y.`customer` as 'ycustomer' FROM `fin_customers` x,`rtl_dispatch_details` y WHERE x.`id`=y.`customer`AND x.`status` = '1' AND y.`dispatch_status`='1' AND x.`cust_status`='1' and x.`group_subtype`='11'  group by ycustomer order by x.companynm ASC ";//we did group by ycustomer because more than one times the customer materials are dispatched.
                                        $res = mysqli_query($con, $sql);
                                          if(mysqli_num_rows($res) > 0) {
                                            while($row = mysqli_fetch_object($res)) {

                                              echo "<option value='".$row->cust_id."'>".$row->companynm."</option>"; 

                                            }
                                        } 
                                     ?>
                                    
                                    </select>
                                    
                                </div>
                            </div>


         <script>
   function getmaterial()
    {
    //$("#customer_id").change(function() { 
      var dispatched_cust = $("#customer_id").val();
     // alert(dispatched_cust);

      if(dispatched_cust != "") {
        //alert(dispatched_cust);
        $.ajax({
          url:"corres_cust_mate.php",
          data:{d_cust:dispatched_cust},
          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            $('#material_name').html(resp);


          }

        });

      } 

         } 
            
                            </script>
                             
                            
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
                                    <label for="vehicle_no">Vehicle No</label>
                                        <input type="text" name="vehicle_no" id="vehicle_no"  value=""  class="form-control" autocomplete="off"   >

                                    
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group">
                                    <label for="transport">Transporter</label>
                                        <input type="text" name="transport" id="transport"  value=""  class="form-control" autocomplete="off" >

                                    
                                </div>
                            </div>
                            
                            
                            
                          </div>
                          <div class="col-lg-12">
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="stock_qlty">Stock QLTY</label>
                                      <select name="stock_qlty" id="stock_qlty"  class="form-control">
                                        <option value="">--Select--</option>
                                        <option value="1">SCRAP</option>
                                        <option value="2">STOCK</option>
                                     
                                   
                                     
                                    </select>
                                    
                                </div>
                            </div>
                            
                          </div>
                          
                         
                            
                            <div class="col-lg-12">

                                 <div class="table-responsive">
                                   <div class="form-group" style="text-align:right;">
                                    <input type="button" id="addrem" name="addrem" class="btn btn-xs btn-primary" value="+ Add">
                                    </div>
                                    <table id="aptbl" class="table table-bordered" >
                                        <thead> 

                                          <tr> 
                                              <th>Material</th>
                                              <th>UOM</th>
                                              <th>HSN</th>
                                              <th>QTY</th>
                                              <th>Attachment</th>
                                              <th></th>

                                          </tr> 

                                          

                                      </thead> 


                                      <tbody id="poitem_list">
                                        <tr id="append"> 
                                          <td> <!--<select name="material_name[]" id="material_name" class="form-control matsel" style="width: 200px;" required=""><option value="">---Select---</option> <?php //$getbmsqr = mysqli_query($con, "Select * FROM `crmwtp_product_details`  where `status`='1'");  while ($fthbms = mysqli_fetch_object($getbmsqr)) {  ?>  <option value="<?php //echo $fthbms->id; ?>"><?php //echo $fthbms->model_name; ?></option> <?php  // } ?> </select> -->
                                            
                                             

                                             <select name="material_name[]" id="material_name" class="form-control matsel" style="width: 200px;" required="" onchange="get_material_details()">
                                              <option value="">--select--</option>

                                            
                                       </select> 
                                          </td>

                                        <td><input type="text" name="uom[]" id="uom" required class="form-control cursor" onkeydown="return false;" >
                                         </td>   

                                          <td><input type="text" name="hsn_code[]" id="hsn_code" required class="form-control cursor" onkeydown="return false;"> 
                                          </td> 

                                          <td>  <input type="text" name="qty[]" id="qty"  class="form-control"  onkeypress="ValidateNumberOnly();"  required="" ></td> 
                                          <td><input type="file" name="attach1[]" multiple="" /> 
                                          </td>  <td></td> </tr>
                                      </tbody>
                                    </table>

                                    </div>

                                  </div> 
                            
                            
                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="customer_id">Message </label>
                                    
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
                                          <label for="customer_id">&nbsp; </label>
                                        
                                        
                                    </div>
                                </div>
                                  
                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "uppo"; } else { echo "return_inward" ;} ?>" id="return_inward"
                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "Submit" ;} ?>" class="btn btn-success mr-2" style="float:right;">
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
           
                $("#customer_id").change(function() { 
                 getcollection_po();

                });
            $(".checkall").click(function () {
                $(".checkbtntt").prop('checked', $(this).prop('checked'));
                //$('.qtt').attr('readonly', false);
            });
         
             //$('#customer_id').selectize({
              //  sortField: 'text'
           // });
            
          });

          $(document).ready(function() {
            var max_fields      = 10; 
            var wrapper         = $("#aptbl"); 
            var add_button      = $("#addrem"); 
            
            var x = 1; 
            var y = 10;
            $(add_button).click(function(e){ 
          
            e.preventDefault();
                if(x < max_fields){ 
                    x++; 
              
             $(wrapper).append('<tr id="append"> <td> <select name="material_name[]" id="material_name'+x+'" class="form-control matsel" style="width: 200px;" required="" onchange="get_material_details()"><option value="">---Select---</option> <?php $getbmsqr = mysqli_query($con, "Select * FROM `crmwtp_product_details`  where `status`='1'");  while ($fthbms = mysqli_fetch_object($getbmsqr)) {  ?>  <option value="<?php echo $fthbms->id; ?>"><?php echo $fthbms->model_name; ?></option> <?php   } ?> </select> </td><td><input type="text" name="uom[]" id="uom" required class="form-control cursor"  onkeydown="return false;" > </td>    <td><input type="text" name="hsn_code[]" id="hsn_code" required class="form-control cursor" onkeydown="return false;" > </td> <td>  <input type="text" name="qty[]" id="qty"  class="form-control"  onkeypress="ValidateNumberOnly();"  required="" ></td>  <td><input type="file" name="attach'+x+'[]" multiple=""/> </td>  <td class="remove_field"><button class="btn btn-xs btn-danger" style="margin-top: 5px;">X</button></td> </tr>');   
                      }
        else{
              alert('Maximum '+max_fields+' groups are allowed.');
            }
             
            
          
           getmaterial();//on clicking the add button this function agai gets called  
      function getmaterial()
    {
    //$("#customer_id").change(function() { 
      var dispatched_cust = $("#customer_id").val();
      //alert(dispatched_cust);

      if(dispatched_cust != "") {
        //alert(dispatched_cust);
        $.ajax({
          url:"corres_cust_mate.php",
          data:{d_cust:dispatched_cust},
          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            $('#material_name'+x).html(resp);


          }

        });

      } 

         } 
           
    
            
            

            $('#material_name'+x)({
                sortField: 'text'
            });

            y++;
            });

             $(wrapper).on("click",".remove_field", function(e){ 
                e.preventDefault(); 
            $(this).parent().remove(); 
            x--;
              });



        });//append ends here
 
          
           function getcollection_po()
               {
                   var customer = $('#customer_id').val();

                  if(customer != "") {
                    $.ajax({
                      url:"getcollection_polist.php",
                      data:{socustmr_id:customer},
                      type:'POST',

                      success:function(response) {

                        var resp = $.trim(response);

                        $('#po_no').html(resp);


                      }

                    });

                  } 
                  else if(customer ==''){
                     
                     $('#po_no').html('');

                  }
               }
            // function getbalance(str)
            // {
            //   var qty=$('#qty_appv'+str).val();
            //   var qty_pend=$('#qty_pend'+str).val();
            //   if(Number(qty)>Number(qty_pend)){
            //     alert('Qty Approve should not grater than qty pending ');
            //     $('#qty_appv'+str).val('');
            //     $('#bal'+str).html('');
            //   }
            //   else{
            //     var bal=qty_pend-qty;
            //   $('#bal'+str).html(bal);
            //   }
              
            // }
            function ValidateNumberOnly()
            {
            if ((event.keyCode < 48 || event.keyCode > 57)) 
            {
               event.returnValue = false;
            }
            }
            
        </script> 
        <script>
          //$(document).on("change",".matsel", function(e){ //user click on remove text
            function get_material_details(){
             var matid= $(".matsel").val();
               //alert(matid);
             var wrwp=$(".matsel");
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
              }
              
        </script>
    </body>
</html>
