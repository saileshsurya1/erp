<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>

<?php

if(isset($_POST['sls_ordr'])){
   
   $customer_id = $_POST['customer_id'];
   $amnt_id = $_POST['amnt_id'];
   $so_no = mysqli_escape_string($con, $_POST['so_no']);
   $so_date = $_POST['so_date'];
   $dsptch_thro = mysqli_escape_string($con, $_POST['dsptch_thro']);
   $calc_amnt = mysqli_escape_string($con, $_POST['calc_amnt']);
   $totl_gst = mysqli_escape_string($con, $_POST['totl_gst']);
   $amnt_in_totl = mysqli_escape_string($con, $_POST['amnt_in_totl']);
   $rndf_amnt = mysqli_escape_string($con, $_POST['rndf_amnt']);
   $grnd_totl_amnt = mysqli_escape_string($con, $_POST['grnd_totl_amnt']);
   $so_status = 'Pending';
   $created_on = date('Y-m-d H:i:s');
   $unique_id = rand(10000,99999);

$insqry = "INSERT INTO `crmmed_sales_order`(`customer_id`, `amnt_id`, `so_no`, `so_date`, `dsptch_thro`, `calc_amnt`, `totl_gst`, `amnt_in_totl`, `rndf_amnt`, `grnd_totl_amnt`, `so_status`, `created_on`, `unique_id`, `status`) VALUES ('$customer_id', '$amnt_id', '$so_no', '$so_date', '$dsptch_thro', '$calc_amnt', '$totl_gst', '$amnt_in_totl', '$rndf_amnt', '$grnd_totl_amnt', '$so_status',  '$created_on', '$unique_id', '1')";

$sql = mysqli_query($con,$insqry);

if($sql){



      if(isset($_POST['paymnt'])){

      $nm = count($_POST['paymnt']);

    
      for ($i=0; $i <$nm ; $i++) { 

         $cnt=$_POST['paymnt'][$i];

        $paymnt_modl_id = $_POST["paymnt_modl_id$cnt"];
        $ordr_qnty = $_POST["ordr_qnty$cnt"];
        $rate = $_POST["rate$cnt"];
        $amnt = $_POST["amnt$cnt"];
        $gst = $_POST["gst$cnt"];
        $totl_amnt = $_POST["totl_amnt$cnt"];


        $quote_qry = mysqli_query($con,"INSERT INTO `crmmed_sales_order_products`(`paymnt_modl_id`, `ordr_qnty`, `rate`, `amnt`, `gst`, `totl_amnt`, `unique_id`, `status`) VALUES ('$paymnt_modl_id', '$ordr_qnty', '$rate', '$amnt', '$gst', '$totl_amnt', '$unique_id', '1')");
      }
    }
}

if ($sql){

    $msg = "Sales Order Added Successfully.";
}
else{

    $msg = "Sales Order Already Added.";
}

}


 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Add Sales Order :" ;} ?> : Suryam Group</title>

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
    
$("#sls_ordr").click(function(){
    
var customer_id = $("#customer_id").val();
var amnt_id = $("#amnt_id").val();
var so_no = $("#so_no").val();
var so_date = $("#so_date").val();
var pmnt_val = $("#pmnt_val").val();
var grnd_totl_amnt = $("#grnd_totl_amnt").val();

// Checking for Blank Fields.

if(customer_id ==''){
$('#customer_id').css("border","2px solid #ec1313");
alert("Select Customer.");
$('#customer_id').focus();
return false;
}

else if(amnt_id ==''){
$('#customer_id').css("border","1px solid #D3D3D3");


$('#amnt_id').css("border","2px solid #ec1313");
alert("Select Amount Value / Deposited Amount.");
$('#amnt_id').focus();
return false;
}

else if(so_no ==''){
$('#customer_id,#amnt_id').css("border","1px solid #D3D3D3");


$('#so_no').css("border","2px solid #ec1313");
alert("Enter So. No.");
$('#so_no').focus();
return false;
}
else if(so_date ==''){
$('#customer_id,#amnt_id,#so_date').css("border","1px solid #D3D3D3");


$('#so_date').css("border","2px solid #ec1313");
alert("Enter SO Date.");
$('#so_date').focus();
return false;
}
 
else if (parseInt(grnd_totl_amnt) > parseInt(pmnt_val) || parseInt(grnd_totl_amnt) < parseInt(pmnt_val)) {

  
$('#customer_id,#amnt_id,#so_date').css("border","1px solid #D3D3D3");


$('#grnd_totl_amnt').css("border","2px solid #ec1313");
alert("Deposite Amount And Grand Total Amount Should be Same.");
$('#grnd_totl_amnt').focus();

        return false;

}

else {
    return true;
}

});
});

</script> 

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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Add Sales Order :" ;} ?> </h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
               <span style="float:right;">
                            <a href="mngsalsordr.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span> 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->      <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample">
                      <fieldset><legend><h5><b>Basic:</b></h5></legend>

                         <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="customer_id">Customer Name</label>
                                      <select name="customer_id" id="customer_id"  class="form-control">

                                       
                                    <option value="">--Select--</option>
                                     <?php
                                    
                                                $qry = "SELECT DISTINCT(y.`custmr_name`),x.`customer_id` FROM `crmmed_payment_entry` x,`crmmed_enquiry` y WHERE x.`customer_id`=y.`id` AND x.`status`='1' AND y.`status`='1' ";
                                                $res = mysqli_query($con,$qry );
                                                while ($restat = mysqli_fetch_object($res))
                                                {
                                                    echo '<option value="'. $restat->customer_id .'">'. $restat->custmr_name .'</option> ';
                                                }
                                            ?>
                                    </select>

                                    
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="amnt_id">Amount Value / Deposited Amount</label>
                                    <select name="amnt_id" id="amnt_id"  class="form-control">
                                  </select> 
                                  <input type="hidden" name="pmnt_val" id="pmnt_val" value="">

                                </div>
                            </div>                           
                          </div>
                                      <div class="col-lg-12"> <!-- for binding purpose -->

                            <b><p style="color: darkred;" id="paymnt_msg"></p></b>

            </div>
                        <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="so_no">SO No.</label>
                                      <input type="text" name="so_no" id="so_no" placeholder="SO No." value=""  class="form-control" autocomplete="off">
            
                                    
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="so_date">SO Date</label>
                                     <div class='input-group date' id='datetimepicker1'>
                                    <input type="text" name="so_date" id="so_date" placeholder="YYYY-MM-DD" value=""  class="form-control datepicker" autocomplete="off">
                                <span class="input-group-addon">
                                       <span class="glyphicon glyphicon-calendar"></span>
                                   </span>
                          </div>                                  
                                </div>
                            </div>                           
                          </div>
                         <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="dsptch_thro">Despatch Through(If Any)</label>
                                      <input type="text" name="dsptch_thro" id="dsptch_thro" placeholder="SO No." value=""  class="form-control" autocomplete="off">
            
                                    
                                </div>
                            </div>
                          
                          </div>
                           <div class="col-lg-12" id="add_resp">
                             
                                <div class="form-group">


                                </div>
                            </div>
                             <div class="col-lg-12" >
                             
                                <div class="col-lg-2">
                                <div class="form-group">

                                  <label for="calc_amnt">Calculated Amount</label>
                                  
                                    <input type="text" name="calc_amnt" id="calc_amnt" placeholder="Calculated Amount"  value="" class="form-control calc_amnt" autocomplete="off" readonly="">

                                </div>
                             </div>
                
                           
                             <div class="col-lg-2">
                                <div class="form-group">

                                  <label for="totl_gst">Total GST</label>
                                  
                                    <input type="text" name="totl_gst" id="totl_gst" placeholder="Total GST" value=""  class="form-control totl_gst" autocomplete="off" readonly="">

                                </div>
                             </div>
                             <div class="col-lg-2">
                                <div class="form-group">

                                  <label for="amnt_in_totl">Total Amount</label>
                                  
                                    <input type="text" name="amnt_in_totl" id="amnt_in_totl" placeholder="Total Amount" value="" class="form-control amnt_in_totl" autocomplete="off" readonly="">

                         
                                </div>
                             </div>
                                  <div class="col-lg-2">
                                <div class="form-group">

                                  <label for="rndf_amnt">Round Off Amount</label>
                                  
                                    <input type="text" name="rndf_amnt" id="rndf_amnt" placeholder="Round Off Amount" value="" class="form-control rndf_amnt" autocomplete="off" >
<!-- <input type="text" name="a" id="a" placeholder="Total Amount" value="" class="form-control a" autocomplete="off" readonly=""> -->
                          
                                </div>
                             </div>
                               <div class="col-lg-2">
                                <div class="form-group">

                                  <label for="grnd_totl_amnt">Grand Total Amount</label>
                                  
                                    <input type="text" name="grnd_totl_amnt" id="grnd_totl_amnt" placeholder="Grand Total Amount" value="" readonly class="form-control grnd_totl_amnt" autocomplete="off" >
                          
                                </div>
                             </div>
                            </div>

                       
    <script>
   $(document).ready(function() { 
    $("#customer_id").change(function() { 

        var cst_id = $("#customer_id").val();
        if(cst_id != "") {
          $.ajax({
            url:"check_slsordr.php",
            data:{c_id:cst_id},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#amnt_id").html(resp);
             
            }
          });
        } else if(cst_id == ""){
             $("#amnt_id").html('');
             $("#add_resp").html('');
             document.getElementById("pmnt_val").value = '';


        }

    });
  });
</script>
<script>
   $(document).ready(function() { 
    $("#amnt_id").change(function() { 
  
        var amnt = $("#amnt_id").val();
        if(amnt != "") {
          $.ajax({
            url:"check_salsordr_prdct.php",
            data:{amt_id:amnt},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#add_resp").html(resp);
             
            }
          });
        } 
        else if(amnt == ""){

             $("#add_resp").html('');
        }
      
    });
  });
</script> 


<script>
         
$(document).ready(function(){


          

          $("#rndf_amnt").keyup(function(){

           // alert ('hi');

             var rndf = $('#rndf_amnt').val();

            var a_totl =  $('#amnt_in_totl').val();

  var diff = a_totl - rndf;
     // alert(a_totl - rndf);
       
             $('#grnd_totl_amnt').val(diff);
           


          });


        
  });  
 </script> 

 <script> 

    $(document).ready(function() {
      $("#amnt_id").change(function() { 

        var a_id = $(this).val();

        if(a_id != "") {
          $.ajax({
            url:"check_slsordr.php",
            data:{amnt_chck:a_id},
            type:'POST',
            success:function(response) {

              var resp = $.trim(response);

               var data = resp.split("-");
              $("#paymnt_msg").html(data[0]);
              if(data[1]==1) {

              document.getElementById("so_no").readOnly = true;
              document.getElementById("so_date").readOnly = true;
                            }
                            else
                            {
              document.getElementById("so_no").readOnly = false; 
               document.getElementById("so_date").readOnly = false;               
                            }
            }

          });

        } 
      });

    });

</script>
<script>
   $(document).ready(function() { 
    $("#amnt_id").change(function() { 
  
        var amnt_nw = $("#amnt_id").val();
        if(amnt_nw != "") {
          $.ajax({
            url:"check_salsordr_prdct.php",
            data:{amt_id_nw:amnt_nw},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              var str = resp;
            var amnt_c_val = str.split("*");
            document.getElementById("pmnt_val").value = amnt_c_val[0];

             
            }
          });
        } 
        else if(amnt_nw == ""){

             document.getElementById("pmnt_val").value = '';
        }
      
    });
  });
</script> 


                      </fieldset>
                        <div class="col-lg-12">

                            <input type="submit" name="sls_ordr" id="sls_ordr" value="ADD" class="btn btn-success mr-2" style="display:none;">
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

    </body>
</html>
