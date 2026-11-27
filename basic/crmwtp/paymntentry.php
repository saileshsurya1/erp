
<?php require_once('../auth.php'); ?>
<?php require_once('authSadmin.php'); ?>
<?php require_once('../config.php'); ?>

<?php

if(isset($_POST['paymntentry'])){

$customer_id = $_POST['customer_id'];
$inv_id = mysqli_real_escape_string($con, $_POST['inv_id']);
$addrss = mysqli_real_escape_string($con, $_POST['addrss']);
$state_id = $_POST['state_id'];
$dist_id = $_POST['dist_id'];
$mob_no = mysqli_real_escape_string($con,$_POST['mob_no']);
$email =  mysqli_real_escape_string($con, $_POST['email']);
$ordr_date = $_POST['ordr_date'];
$bank_nme = mysqli_real_escape_string($con, $_POST['bank_nme']);
$brnch_nme = mysqli_real_escape_string($con, $_POST['brnch_nme']);
$ifsc_code = mysqli_real_escape_string($con, $_POST['ifsc_code']);
$deposte_date = $_POST['deposte_date'];
$chq_utr_no = mysqli_real_escape_string($con, $_POST['chq_utr_no']);
$amnt_val = mysqli_real_escape_string($con, $_POST['amnt_val']);
$totl_amnt = mysqli_real_escape_string($con,$_POST['totl_amnt']);
$dffrnc_amnt = mysqli_real_escape_string($con, $_POST['dffrnc_amnt']);
$created_on = date('Y-m-d H:i:s');
$p_flag ='1';
 $pymnt_type ='MAIN';


$insqry = "INSERT INTO `crmwtp_payment_entry`(`customer_id`, `inv_id`, `addrss`, `state_id`, `dist_id`, `mob_no`, `email`, `ordr_date`, `bank_nme`, `brnch_nme`, `ifsc_code`, `deposte_date`, `chq_utr_no`, `amnt_val`, `totl_amnt`, `dffrnc_amnt`, `created_on`, `status`,`p_flag`, `pymnt_type`) VALUES ('$customer_id', '$inv_id', '$addrss', '$state_id', '$dist_id', '$mob_no', '$email', '$ordr_date', '$bank_nme', '$brnch_nme', '$ifsc_code', '$deposte_date', '$chq_utr_no', '$amnt_val', '$totl_amnt', '$dffrnc_amnt', '$created_on', '1','$p_flag', '$pymnt_type')";

$sql = mysqli_query($con, $insqry);

if($sql){

    $msg = "Payment Added Successfully.";
}


}


 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Payment Entry :"; } else { echo "Add Payment Entry :" ;} ?> : Suryam Group</title>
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
	
$("#paymntentry").click(function(){
	
var customer_id = $("#customer_id").val();
var inv_id = $("#inv_id").val();
var ordr_date = $("#ordr_date").val();
var bank_nme = $("#bank_nme").val();
var deposte_date = $("#deposte_date").val();
var chq_utr_no = $("#chq_utr_no").val();
var amnt_val = $("#amnt_val").val();

// Checking for Blank Fields.

if(customer_id ==''){
$('#customer_id').css("border","2px solid #ec1313");
alert("Select Customer.");
$('#customer_id').focus();
return false;
}

else if(inv_id ==''){
$('#customer_id').css("border","1px solid #D3D3D3");


$('#inv_id').css("border","2px solid #ec1313");
alert("Select Invoice No.");
$('#inv_id').focus();
return false;
}

else if(ordr_date ==''){
$('#customer_id,#inv_id').css("border","1px solid #D3D3D3");


$('#ordr_date').css("border","2px solid #ec1313");
alert("Select Order Date.");
$('#ordr_date').focus();
return false;
}

else if(bank_nme ==''){
$('#customer_id,#inv_id,#ordr_date').css("border","1px solid #D3D3D3");


$('#bank_nme').css("border","2px solid #ec1313");
alert("Select Bank Name.");
$('#bank_nme').focus();
return false;
}

else if(deposte_date ==''){
$('#customer_id,#inv_id,#ordr_date,#bank_nme').css("border","1px solid #D3D3D3");


$('#deposte_date').css("border","2px solid #ec1313");
alert("Select Deposite Date.");
$('#deposte_date').focus();
return false;
}

else if(chq_utr_no ==''){
$('#customer_id,#inv_id,#ordr_date,#bank_nme,#deposte_date').css("border","1px solid #D3D3D3");


$('#chq_utr_no').css("border","2px solid #ec1313");
alert("Enter Cheque/UTR No.");
$('#chq_utr_no').focus();
return false;
}

else if(amnt_val ==''){
$('#customer_id,#inv_id,#ordr_date,#bank_nme,#deposte_date,#chq_utr_no').css("border","1px solid #D3D3D3");


$('#amnt_val').css("border","2px solid #ec1313");
alert("Enter Amount Value.");
$('#amnt_val').focus();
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
    $("#customer_id").change(function() { 

        var prdct = $("#customer_id").val();
        if(prdct != "") {
          $.ajax({
            url:"check_pymnt.php",
            data:{c_id:prdct},
            type:'POST',
            success:function(response) {
              var resp = $.trim(response);
              $("#inv_id").html(resp);
             
            }
          });
        } 

        else if (prdct == ""){
            $("#inv_id").html('');

            document.getElementById("addrss").value = '';
            document.getElementById("state").value = '';
            document.getElementById("dist").value = '';
            document.getElementById("mob_no").value = '';
            document.getElementById("email").value = '';
            document.getElementById("totl_amnt").value = '';
            document.getElementById("state_id").value ='';
            document.getElementById("dist_id").value = '';


        }

    });
  });
</script>

<script>



  $(document).ready(function() {

    $("#inv_id").change(function() { 
      var invc = $(this).val();

      

      if(invc != "") {
        $.ajax({
          url:"check_pymnt.php",
          data:{invc_id:invc},
          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;
            var cst_id = str.split("*");

            document.getElementById("addrss").value = cst_id[0];
            document.getElementById("state").value = cst_id[1];
            document.getElementById("dist").value = cst_id[2];
            document.getElementById("mob_no").value = cst_id[3];
            document.getElementById("email").value = cst_id[4];
            document.getElementById("totl_amnt").value = cst_id[5];
             document.getElementById("state_id").value = cst_id[6];
            document.getElementById("dist_id").value = cst_id[7];
            


          }



        });

      } 

      else if(invc == ""){

         document.getElementById("addrss").value = '';
            document.getElementById("state").value = '';
            document.getElementById("dist").value = '';
            document.getElementById("mob_no").value = '';
            document.getElementById("email").value = '';
            document.getElementById("totl_amnt").value = '';
            document.getElementById("state_id").value ='';
            document.getElementById("dist_id").value = '';
      }

    });

  });

</script>  


<script>

  $(document).on("keyup", "#amnt_val", function() { //input type added due to multiple field key up......




          var v_amnt = $('#amnt_val').val();
          var t_amnt = $('#totl_amnt').val();

          

          if ( v_amnt == ""){


            $("#dffrnc_amnt").val('');


          }

          else{

            var cal_sum = t_amnt - v_amnt;

         

         
          $("#dffrnc_amnt").val(cal_sum.toFixed(2));


          }
          


      });

</script>

<script> 

    $(document).ready(function() {
      $("#inv_id").change(function() { 

        var invoice_id = $(this).val();

        if(invoice_id != "") {
          $.ajax({
            url:"check_pymnt.php",
            data:{invoice_chck:invoice_id},
            type:'POST',
            success:function(response) {

              var resp = $.trim(response);

               var data = resp.split("-");
              $("#paymnt_msg").html(data[0]);
              if(data[1]==1) {

              document.getElementById("ordr_date").readOnly = true;
                            }
                            else
                            {
              document.getElementById("ordr_date").readOnly = false;               
                            }
            }

          });

        } 
      });

    });

</script>

    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Payment Entry :"; } else { echo "Add Payment Entry :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
				<span style="float:right;">
					<button onClick='javascript:location.href="mngpaymntentry.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
				</span>					
				<?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
					<form name="form" method="post" class="forms-sample">
				<fieldset>
                    <legend><h5><b>Basic:</b></h5></legend>	 

                    <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="customer_id">Customer Name</label>
                                      <select name="customer_id" id="customer_id"  class="form-control">

                                       
                                    <option value="">--Select--</option>
                                     <?php
                                    
                                                $qry = "SELECT DISTINCT(y.`custmr_name`),x.`customer_id` FROM `crmwtp_proforma_invoice` x,`crmwtp_enquiry` y WHERE x.`customer_id`=y.`id` AND x.`status`='1' AND y.`status`='1' AND x.`pi_status` = 'Accepted' ";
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
                                    <label for="inv_id">Invoice Number</label>
                                    <select name="inv_id" id="inv_id"  class="form-control">
                                  </select>                                     
                                </div>
                            </div>                           
                          </div>
                          <div class="col-lg-12"> <!-- for binding purpose -->

                            <b><p style="color: darkred;" id="paymnt_msg"></p></b>

            </div>
                          <div class="col-lg-12">

                             <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="addrss">Address</label>
                                    <textarea name="addrss" id="addrss" class="form-control"   placeholder="Address" autocomplete="off" readonly=""></textarea>

                                </div>
                            </div>
                         <div class="col-lg-3">
                            <div class="form-group">
                                    <label for="state">State</label>
                                    
                                        <input type="text" name="state" id="state" placeholder="State" value="" readonly="" class="form-control" autocomplete="off">
                                        <input type="hidden" name="state_id" id="state_id" >
                                                                      
                                </div>
                            </div>
                                 <div class="col-lg-3">
                            <div class="form-group">
                                    <label for="dist">District</label>
                                    
                                        <input type="text" name="dist" id="dist" placeholder="District" value="" readonly="" class="form-control " autocomplete="off">
                                        <input type="hidden" name="dist_id" id="dist_id" >
                                                                      
                                </div>
                            </div>

                          </div>
                           <div class="col-lg-12">

            
                         <div class="col-lg-6">
                            <div class="form-group">
                                    <label for="mob_no">Mobile No.</label>
                                    
                                        <input type="text" name="mob_no" id="mob_no" placeholder="Mobile No." value="" readonly="" class="form-control" autocomplete="off">
                                                                      
                                </div>
                            </div>
                                 <div class="col-lg-6">
                            <div class="form-group">
                                    <label for="email">Email</label>
                                    
                                        <input type="text" name="email" id="email" placeholder="Email" value="" readonly="" class="form-control" autocomplete="off">
                                                                      
                                </div>
                            </div>

                          </div>
                                         <div class="col-lg-12">

                       <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="ordr_date">Order Date</label>

                                        <div class='input-group date' id='datetimepicker1'>
                                    <input type="text" name="ordr_date" id="ordr_date" placeholder="YYYY-MM-DD" value=""  class="form-control datepicker" autocomplete="off">
                                <span class="input-group-addon">
                                       <span class="glyphicon glyphicon-calendar"></span>
                                   </span>
                          </div>
                           
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="bank_nme">Bank Name</label>
                                    <select name="bank_nme" id="bank_nme"  class="form-control">

                                       
                                    <option value="">--Select--</option>
                                    <option value="Allahabad Bank">Allahabad Bank</option>
                                    <option value="Andhra Bank">Andhra Bank</option>
                                    <option value="Axis Bank">Axis Bank</option>
                                    <option value="Bandhan Bank">Bandhan Bank</option>
                                    <option value="Bank of Baroda">Bank of Baroda</option>
                                    <option value="Bank of India">Bank of India</option>
                                    <option value="Bank of Maharashtra">Bank of Maharashtra</option>                                    
                                    <option value="Canara Bank">Canara Bank</option>
                                    <option value="Catholic Syrian Bank">Catholic Syrian Bank</option>
                                    <option value="Central Bank of India">Central Bank of India</option>
                                    <option value="City Bank">City Union Bank</option>
                                    <option value="City Union Bank">City Union Bank</option>
                                    <option value="Corporation Bank">Corporation Bank</option>
                                    <option value="DCB Bank">DCB Bank</option>
                                    <option value="Dena Bank">Dena Bank</option>
                                    <option value="Dhanlaxmi Bank">Dhanlaxmi Bank</option>
                                    <option value="Federal Bank">Federal Bank</option>
                                    <option value="HDFC Bank">HDFC Bank</option>
                                    <option value="ICICI Bank">ICICI Bank</option>
                                    <option value="IDBI Bank">IDBI Bank</option>
                                    <option value="IDFC FIRST Bank">IDFC FIRST Bank</option>
                                    <option value="Indian Bank">Indian Bank</option>
                                    <option value="Indian Overseas Bank">Indian Overseas Bank</option>
                                    <option value="IndusInd Bank">IndusInd Bank</option>
                                    <option value="Jammu & Kashmir Bank">Jammu & Kashmir Bank</option>
                                    <option value="Karnataka Bank">Karnataka Bank</option>
                                    <option value="Karur Vysya Bank">Karur Vysya Bank</option>
                                    <option value="Kotak Mahindra Bank">Kotak Mahindra Bank</option>
                                    <option value="Lakshmi Vilas Bank">Lakshmi Vilas Bank</option>
                                    <option value="Nainital Bank">Nainital Bank</option>
                                    <option value="Oriental Bank of Commerce">Oriental Bank of Commerce</option>
                                    <option value="Punjab National Bank">Punjab National Bank</option>
                                    <option value="Punjab & Sind Bank">Punjab & Sind Bank</option>
                                    <option value="RBL Bank">RBL Bank</option>
                                    <option value="South Indian Bank">South Indian Bank</option>
                                    <option value="Standard Chartered">Standard Chartered</option>
                                    <option value="State Bank of India">State Bank of India</option>
                                    <option value="Syndicate Bank">Syndicate Bank</option>
                                    <option value="Tamilnad Mercantile Bank">Tamilnad Mercantile Bank</option>                                    
                                    <option value="Union Bank of India">Union Bank of India</option>
                                    <option value="United Bank of India">United Bank of India</option>
                                    <option value="UCO Bank">UCO Bank</option>
                                    <option value="Vijaya Bank">Vijaya Bank</option>
                                    <option value="YES Bank">YES Bank</option>
                       

                                </select>
                                     
                                    
                                </div>
                            </div>
                            
                          </div>
                          <div class="col-lg-12">

            
                         <div class="col-lg-6">
                            <div class="form-group">
                                    <label for="brnch_nme">Branch Name</label>
                                    
                                        <input type="text" name="brnch_nme" id="brnch_nme" placeholder="Branch Name" value="" class="form-control" autocomplete="off">
                                                                      
                                </div>
                            </div>
                                 <div class="col-lg-6">
                            <div class="form-group">
                                    <label for="ifsc_code">IFSC Code</label>
                                    
                                        <input type="text" name="ifsc_code" id="ifsc_code" placeholder="IFSC Code" value="" class="form-control" autocomplete="off">
                                                                      
                                </div>
                            </div>

                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="deposte_date">Deposite Date</label>

                                        <div class='input-group date' id='datetimepicker2'>
                                    <input type="text" name="deposte_date" id="deposte_date" placeholder="YYYY-MM-DD" value=""  class="form-control datepicker" autocomplete="off">
                                <span class="input-group-addon">
                                       <span class="glyphicon glyphicon-calendar"></span>
                                   </span>
                          </div>
                           
                                </div>
                            </div>
                                     <div class="col-lg-6">
                            <div class="form-group">
                                    <label for="chq_utr_no">Cheque/UTR No.</label>
                                    
                                        <input type="text" name="chq_utr_no" id="chq_utr_no" placeholder="Cheque/UTR No." value=""  class="form-control" autocomplete="off">
                                                                      
                                </div>
                            </div>


                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4">
                            <div class="form-group">
                                    <label for="amnt_val">Amount Value</label>
                                    
                                        <input type="text" name="amnt_val" id="amnt_val" placeholder="Amount Value" value=""  class="form-control" autocomplete="off">
                                                                      
                                </div>
                            </div>

                            <div class="col-lg-4">
                            <div class="form-group">
                                    <label for="totl_amnt">Total Amount</label>
                                    
                                        <input type="text" name="totl_amnt" id="totl_amnt" placeholder="Total Amount" value="" readonly="" class="form-control" autocomplete="off">
                                                                      
                                </div>
                            </div>
                            <div class="col-lg-4">
                            <div class="form-group">
                                    <label for="dffrnc_amnt">Difference Amount</label>
                                    
                                        <input type="text" name="dffrnc_amnt" id="dffrnc_amnt" placeholder="Difference Amount" value="" readonly="" class="form-control" autocomplete="off">
                                                                      
                                </div>
                            </div>


                          </div>

                          <div class="col-lg-12">

                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "uppaymntentry"; } else { echo "paymntentry" ;} ?>" id="paymntentry"
                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                            </div>
		
				</fieldset> 
					</form>
				
				<p style="padding-top:20px;">&nbsp;</p>
							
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
