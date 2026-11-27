<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php

if(isset($_POST['invce'])){


$customer_id = $_POST['customer_id'];
$quote_no = mysqli_real_escape_string($con,$_POST['quote_no']);
$cmpny_nme = mysqli_real_escape_string($con,$_POST['cmpny_nme']);
$compny_addrss = mysqli_real_escape_string($con,$_POST['compny_addrss']);
$bill_addrss = mysqli_real_escape_string($con,$_POST['bill_addrss']);
$state_id = $_POST['state_id'];
$dist_id = $_POST['dist_id'];
$ship_addrss = mysqli_real_escape_string($con,$_POST['ship_addrss']);
$mob_no = mysqli_real_escape_string($con,$_POST['mob_no']); 
$email = mysqli_real_escape_string($con,$_POST['email']);
$invce_date = $_POST['invce_date'];
$invce_no = mysqli_real_escape_string($con,$_POST['invce_no']);
$nit_no = mysqli_real_escape_string($con,$_POST['nit_no']);
$gr_no = mysqli_real_escape_string($con,$_POST['gr_no']);
$lettr_no = mysqli_real_escape_string($con,$_POST['lettr_no']);
$calc_amnt = mysqli_real_escape_string($con,$_POST['calc_amnt']);
$totl_trnsprt = mysqli_real_escape_string($con,$_POST['totl_trnsprt']);
$totl_grs = mysqli_real_escape_string($con,$_POST['totl_grs']);
$totl_gst = mysqli_real_escape_string($con,$_POST['totl_gst']);
$amnt_in_totl = mysqli_real_escape_string($con,$_POST['amnt_in_totl']);
$pi_status = 'Pending';
$created_on = date('Y-m-d H:i:s');
$unique_id = rand(10000,99999);


$query = "INSERT INTO `crmwtp_proforma_invoice`( `customer_id`, `quote_no`, `cmpny_nme`, `compny_addrss`, `bill_addrss`,`state_id`,`dist_id` ,`ship_addrss`,`mob_no`,`email` ,`invce_date`, `invce_no`,`nit_no`,`gr_no`,`lettr_no`,`calc_amnt`, `totl_trnsprt`, `totl_grs`, `totl_gst`, `amnt_in_totl`,`pi_status`,`created_on`, `unique_id`, `status`) VALUES ('$customer_id', '$quote_no', '$cmpny_nme', '$compny_addrss', '$bill_addrss','$state_id','$dist_id' ,'$ship_addrss','$mob_no','$email' ,'$invce_date', '$invce_no','$nit_no','$gr_no','$lettr_no' ,'$calc_amnt', '$totl_trnsprt', '$totl_grs', '$totl_gst', '$amnt_in_totl','$pi_status' ,'$created_on', '$unique_id', '1')";

$sql=mysqli_query($con,$query);

if($sql){

  if(isset($_POST['invce_modl'])){

      $nm = count($_POST['invce_modl']);

    
      for ($i=0; $i <$nm ; $i++) { 

         $cnt=$_POST['invce_modl'][$i];

        $invce_cnt = $_POST["invce_modl_id$cnt"];
        $hsn = $_POST["hsn$cnt"];
        $ordr_qnty = $_POST["ordr_qnty$cnt"];
        $wt_pr_mtr = $_POST["wt_pr_mtr$cnt"];
        $wt_in_totl = $_POST["wt_in_totl$cnt"];
        $rate = $_POST["rate$cnt"];
        $amnt = $_POST["amnt$cnt"];
        $transport = $_POST["transport$cnt"];
        $grs_amnt = $_POST["grs_amnt$cnt"];
        $gst = $_POST["gst$cnt"];
        $totl_amnt = $_POST["totl_amnt$cnt"];


        $quote_qry = mysqli_query($con,"INSERT INTO `crmwtp_proforma_invoice_products`(`invce_modl_id`, `hsn`, `ordr_qnty`, `wt_pr_mtr`, `wt_in_totl`, `rate`, `amnt`, `transport`, `grs_amnt`, `gst`, `totl_amnt`, `unique_id`, `status`) VALUES ('$invce_cnt','$hsn','$ordr_qnty','$wt_pr_mtr','$wt_in_totl','$rate','$amnt','$transport','$grs_amnt','$gst','$totl_amnt','$unique_id','1')");
      }
    }


}

if($sql){

  $msg="Proforma Invoice Added Successfully.";
}
else{

  $msg = "Proforma Invoice Already Added ";
}

}



 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Add Proforma Invoice :" ;} ?> : Suryam Group</title>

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
    $('#datetimepicker1').datetimepicker({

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
         
            $("#invce").click(function(){
             
            var customer_id = $("#customer_id").val();
            var quote_no = $("#quote_no").val();
            var invce_date = $("#invce_date").val();
            var invce_no =   $("#invce_no").val();
            var calc_amnt =   $("#calc_amnt").val();
          
         

            

            if( customer_id ==''){
            $('#customer_id').css("border","2px solid #ec1313");
            alert("Select Customer Name.");
            $('#customer_id').focus();
            return false;
            }

            else if( quote_no ==''){
           $('#customer_id').css("border","1px solid #D3D3D3");

            $('#quote_no').css("border","2px solid #ec1313");
            alert("Select Quotation Number.");
            $('#quote_no').focus();
            return false;
            }

            else if( invce_date ==''){
           $('#customer_id,#quote_no').css("border","1px solid #D3D3D3");

            $('#invce_date').css("border","2px solid #ec1313");
            alert("Select Invoice Date.");
            $('#invce_date').focus();
            return false;
            }
             else if( invce_no ==''){
           $('#customer_id,#quote_no,#invce_date').css("border","1px solid #D3D3D3");

            $('#invce_no').css("border","2px solid #ec1313");
            alert("Select Invoice Number.");
            $('#invce_no').focus();
            return false;
            }
             else if( calc_amnt =='' || calc_amnt == 0.00){
           $('#customer_id,#quote_no,#invce_date,#invce_no').css("border","1px solid #D3D3D3");

            $('#calc_amnt').css("border","2px solid #ec1313");
            alert("Calculate The Amount.");
            $('#calc_amnt').focus();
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Add Proforma Invoice :" ;} ?> </h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
               <span style="float:right;">
                            <a href="mngprfrminv.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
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
                                    
                                                $qry = "SELECT DISTINCT(y.`custmr_name`),x.`customer_id` FROM `crmwtp_quotation` x,`crmwtp_enquiry` y WHERE x.`customer_id`=y.`id` AND x.`status`='1' AND y.`status`='1' AND x.`quote_status` = 'Accepted' ";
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
                                    <label for="quote_no">Quotation Number</label>
                                    <select name="quote_no" id="quote_no"  class="form-control">
                                  </select>                                     
                                </div>
                            </div>                           
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="cmpny_nme">Company Name</label>
                                     <textarea name="cmpny_nme" id="cmpny_nme" class="form-control"  value="" placeholder="Company Name" readonly autocomplete="off"></textarea>
                                    
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="compny_addrss">Company Address</label>
                                    <textarea name="compny_addrss" id="compny_addrss" class="form-control"  placeholder="Company Address" autocomplete="off" readonly=""></textarea>

                            


                                </div>
                            </div>
                            
                          </div>
                          <div class="col-lg-12">

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="bill_addrss">Bill Address</label>
                                    <textarea name="bill_addrss" id="bill_addrss" class="form-control"   placeholder="Bill Address" autocomplete="off" readonly=""></textarea>

                            


                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="ship_addrss">Ship Address(If Different)</label>
                                    <textarea name="ship_addrss" id="ship_addrss" class="form-control"   placeholder="Ship Address" autocomplete="off" ></textarea>

                            


                                </div>
                            </div>
                            
                          </div>
                             <div class="col-lg-12">

                       <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="mob_no">Mobile No.</label>

                                        
                                    <input type="text" name="mob_no" id="mob_no" placeholder="Mobile No." value=""  class="form-control datepicker" autocomplete="off">
                               
                        
                           
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                     <input type="text" name="email" id="email" class="form-control"  value="" placeholder="Email" readonly="" autocomplete="off">
                                    
                                </div>
                            </div>
                            
                          </div>
                  <div class="col-lg-12">

                       <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="invce_date">Invoice Date</label>

                                        <div class='input-group date' id='datetimepicker1'>
                                    <input type="text" name="invce_date" id="invce_date" placeholder="YYYY-MM-DD" value=""  class="form-control datepicker" autocomplete="off">
                                <span class="input-group-addon">
                                       <span class="glyphicon glyphicon-calendar"></span>
                                   </span>
                          </div>
                           
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="invce_no">Invoice Number</label>
                                     <input type="text" name="invce_no" id="invce_no" class="form-control"  value="" placeholder="Invoice Number"  autocomplete="off">
                                    
                                </div>
                            </div>
                            
                          </div>

                          <div class="col-lg-12">
                               <div class="col-lg-4">
                                  <div class="form-group">


                                    <label for="nit_no">NIT No.</label>
                                     <input type="text" name="nit_no" id="nit_no" class="form-control"  value="" placeholder="NIT No."  autocomplete="off">


                                   </div>
                               </div>
                               <div class="col-lg-4">
                                  <div class="form-group">


                                    <label for="gr_no">GR No.</label>
                                     <input type="text" name="gr_no" id="gr_no" class="form-control"  value="" placeholder="GR No."  autocomplete="off">


                                   </div>
                               </div>
                               <div class="col-lg-4">
                                  <div class="form-group">


                                    <label for="lettr_no">Letter No.</label>
                                     <input type="text" name="lettr_no" id="lettr_no" class="form-control"  value="" placeholder="Letter No."  autocomplete="off">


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

                                  <label for="totl_trnsprt">Total Transport</label>
                                  
                                    <input type="text" name="totl_trnsprt" id="totl_trnsprt" placeholder="Total Transport"  value="" class="form-control totl_trnsprt" autocomplete="off" readonly="">

                                </div>
                             </div>
                             <div class="col-lg-2">
                                <div class="form-group">

                                  <label for="totl_grs">Total Gross</label>
                                  
                                    <input type="text" name="totl_grs" id="totl_grs" placeholder="Total Gross" value="" class="form-control totl_grs" autocomplete="off" readonly="">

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

                                    <input type="hidden" name="state_id" id="state_id" value="">
                                    <input type="hidden" name="dist_id" id="dist_id" value="">

                                </div>
                             </div>
                            </div>


                      </fieldset>
                        <div class="col-lg-12">

                            <input type="submit" name="invce" id="invce" value="ADD" class="btn btn-success mr-2" style="display:none;">
                         </div>


    <script>
   $(document).ready(function() { 
    $("#customer_id").change(function() { 

        var prdct = $("#customer_id").val();
        if(prdct != "") {
          $.ajax({
            url:"check_invoice.php",
            data:{c_id:prdct},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#quote_no").html(resp);

              $("#add_resp").html('');

                      document.getElementById("cmpny_nme").value = '';
            document.getElementById("compny_addrss").value = '';
            document.getElementById("bill_addrss").value = '';
            document.getElementById("calc_amnt").value = '';
            document.getElementById("totl_trnsprt").value = '';
            document.getElementById("totl_grs").value = '';
            document.getElementById("totl_gst").value = '';
            document.getElementById("amnt_in_totl").value = '';
            document.getElementById("state_id").value = '';
            document.getElementById("dist_id").value = ''; 
            document.getElementById("mob_no").value = '';
            document.getElementById("email").value = ''; 
             
            }
          });
        } 
        else if(prdct == ""){
        
          $("#quote_no").html('');
          $("#add_resp").html('');

           document.getElementById("cmpny_nme").value = '';
            document.getElementById("compny_addrss").value = '';
            document.getElementById("bill_addrss").value = '';
            document.getElementById("calc_amnt").value = '';
            document.getElementById("totl_trnsprt").value = '';
            document.getElementById("totl_grs").value = '';
            document.getElementById("totl_gst").value = '';
            document.getElementById("amnt_in_totl").value = '';
            document.getElementById("state_id").value = '';
            document.getElementById("dist_id").value = ''; 
            document.getElementById("mob_no").value = '';
            document.getElementById("email").value = '';  
        }
    });
  });
</script>

<script>
   $(document).ready(function() { 
    $("#quote_no").change(function() { 
  
        var q_no = $("#quote_no").val();
        if(q_no != "") {
          $.ajax({
            url:"check_invoice.php",
            data:{q_id:q_no},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#add_resp").html(resp);
             
            }
          });
        } 
        else if(q_no == ""){
    
          $("#add_resp").html('');
        }
    });
  });
</script>  
<script>



  $(document).ready(function() {

    $("#quote_no").change(function() { 
      var quote = $(this).val();

      

      if(quote != "") {
        $.ajax({
          url:"check_inv_nw.php",
          data:{quote_id:quote},
          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;
            var cst_id = str.split("*");

            document.getElementById("cmpny_nme").value = cst_id[0];
            document.getElementById("compny_addrss").value = cst_id[1];
            document.getElementById("bill_addrss").value = cst_id[2];
            document.getElementById("calc_amnt").value = cst_id[3];
            document.getElementById("totl_trnsprt").value = cst_id[4];
            document.getElementById("totl_grs").value = cst_id[5];
            document.getElementById("totl_gst").value = cst_id[6];
            document.getElementById("amnt_in_totl").value = cst_id[7];
            document.getElementById("state_id").value = cst_id[8];
            document.getElementById("dist_id").value = cst_id[9];
            document.getElementById("mob_no").value = cst_id[10];
            document.getElementById("email").value = cst_id[11];


          }

        });

      } 
      else if(quote == ""){
    
          document.getElementById("cmpny_nme").value = '';
            document.getElementById("compny_addrss").value = '';
            document.getElementById("bill_addrss").value = '';
            document.getElementById("calc_amnt").value = '';
            document.getElementById("totl_trnsprt").value = '';
            document.getElementById("totl_grs").value = '';
            document.getElementById("totl_gst").value = '';
            document.getElementById("amnt_in_totl").value = '';
            document.getElementById("state_id").value = '';
            document.getElementById("dist_id").value = ''; 
            document.getElementById("mob_no").value = '';
            document.getElementById("email").value = '';       
          }

    });

  });

</script>     

    


           
              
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
