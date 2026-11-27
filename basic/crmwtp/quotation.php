<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_POST['quote'])){


  $last_id_qry = mysqli_query($con,"SELECT quote_no  FROM crmwtp_quotation order by id DESC limit 1;");
$count = mysqli_num_rows($last_id_qry);

if($count >= 1) {
$get_last_id = mysqli_fetch_object($last_id_qry);

$q_no = $get_last_id->quote_no; 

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
$address = mysqli_real_escape_string($con, $_POST['address']);
$email = mysqli_real_escape_string($con, $_POST['email']);
$phone = mysqli_real_escape_string($con, $_POST['phone']);
$state_id = $_POST['state_id'];
$dist_id = $_POST['dist_id'];
$quote_no = $q_com.'/'.$year.'/QUOTE/'.$inc_id;
$quote_date = $_POST['quote_date'];
$quote_val_dt = $_POST['quote_val_dt'];
$calc_amnt = $_POST['calc_amnt'];
$totl_trnsprt = $_POST['totl_trnsprt'];
$totl_grs = $_POST['totl_grs'];
$totl_gst = $_POST['totl_gst'];
$amnt_in_totl = $_POST['amnt_in_totl'];
$quote_status = 'Pending';
$created_on = date('Y-m-d H:i:s');
$unique_id = rand(100000,999999);





$query = "INSERT INTO `crmwtp_quotation`( `cmpny_nme`,`compny_addrss`,`customer_id`, `address`, `email`, `phone`,`state_id`,`dist_id` ,`quote_no`, `quote_date`, `quote_val_dt`, `calc_amnt`,`totl_trnsprt`,`totl_grs`,`totl_gst`,`amnt_in_totl`,`quote_status`,`created_on`, `unique_id`, `status`) VALUES ('$cmpny_nme','$compny_addrss','$customer_id','$address','$email','$phone','$state_id','$dist_id','$quote_no','$quote_date','$quote_val_dt','$calc_amnt','$totl_trnsprt','$totl_grs','$totl_gst','$amnt_in_totl','$quote_status','$created_on','$unique_id','1')";

$sql = mysqli_query($con, $query);


if($sql){


  

      $nm = count($_POST['qut_modl']);
    
      for ($i=0; $i <$nm ; $i++) { 

        $quotw_cnt = $_POST['qut_modl'][$i];

        $hsn = $_POST["hsn"][$i];
        $ordr_qnty = $_POST["ordr_qnty"][$i];
        $wt_pr_mtr = $_POST["wt_pr_mtr"][$i];
        $wt_in_totl = $_POST["wt_in_totl"][$i];
        $rate = $_POST["rate"][$i];
        $amnt = $_POST["amnt"][$i];
        $transport = $_POST["transport"][$i];
        $grs_amnt = $_POST["grs_amnt"][$i];
        $gst = $_POST["gst"][$i];
        $totl_amnt = $_POST["totl_amnt"][$i];


        $quote_qry = mysqli_query($con,"INSERT INTO `crmwtp_quotation_products`(`qut_modl`, `hsn`, `ordr_qnty`, `wt_pr_mtr`, `wt_in_totl`, `rate`, `amnt`, `transport`, `grs_amnt`, `gst`, `totl_amnt`, `unique_id`, `status`) VALUES ('$quotw_cnt','$hsn','$ordr_qnty','$wt_pr_mtr','$wt_in_totl','$rate','$amnt','$transport','$grs_amnt','$gst','$totl_amnt','$unique_id','1')");
      }
   
}

if($sql){

  $msg = "Quotation Added Successfully.";
}
else{

  $msg = "Quotation Already Added ";
}
}



 ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Add Quotation :" ;} ?> : Suryam Group</title>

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
              
            $("#quote").click(function(){
             
            var cmpny_nme = $("#cmpny_nme").val();
            var compny_addrss = $("#compny_addrss").val();
            var customer_id =   $("#customer_id").val();
            var quote_no = $("#quote_no").val();
            var quote_date = $("#quote_date").val();
            var quote_val_dt = $("#quote_val_dt").val();

            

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

           else if( customer_id ==''){
           	$('#cmpny_nme,#compny_addrss').css("border","1px solid #D3D3D3");


            $('#customer_id').css("border","2px solid #ec1313");
            alert("Select Customer Name.");
            $('#customer_id').focus();
            return false;
            }


            else if( quote_no ==''){
            $('#cmpny_nme,#compny_addrss,#customer_id').css("border","1px solid #D3D3D3");

            $('#quote_no').css("border","2px solid #ec1313");
            alert("Enter Quotation Number.");
            $('#quote_no').focus();
            return false;
            }
            else if( quote_date ==''){
            $('#cmpny_nme,#compny_addrss,#customer_id,#quote_no').css("border","1px solid #D3D3D3");

            $('#quote_date').css("border","2px solid #ec1313");
            alert("Enter Quotation Date.");
            $('#quote_date').focus();
            return false;
            }
            else if( quote_val_dt ==''){
            $('#cmpny_nme,#compny_addrss,#customer_id,#quote_no,#quote_date').css("border","1px solid #D3D3D3");

            $('#quote_val_dt').css("border","2px solid #ec1313");
            alert("Enter Quotation Valid Till.");
            $('#quote_val_dt').focus();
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
      var customer = $(this).val();

      

      if(customer != "") {
        $.ajax({
          url:"check_quote.php",
          data:{custmr_id:customer},
          type:'POST',

          success:function(response) {

            var resp = $.trim(response);

            var str = resp;
            var cst_id = str.split("*");

            document.getElementById("address").value = cst_id[0];
            document.getElementById("email").value = cst_id[1];
            document.getElementById("phone").value = cst_id[2];
            document.getElementById("state").value = cst_id[3];
            document.getElementById("district").value = cst_id[4];
            document.getElementById("state_id").value = cst_id[5];
            document.getElementById("dist_id").value = cst_id[6];


          }

        });

      } 
      else if(customer ==''){

         document.getElementById("address").value = '';
            document.getElementById("email").value = '';
            document.getElementById("phone").value = '';
            document.getElementById("state").value = '';
            document.getElementById("district").value = '';
            document.getElementById("state_id").value = '';
            document.getElementById("dist_id").value = '';


      }

    });

  });

</script>
 	

<script>



  $(document).ready(function() {

    $("#customer_id").change(function() { 
      var custo = $(this).val();

      if(custo != "") {
        $.ajax({
          url:"check_quote.php",
          data:{cust_id:custo},
          type:'POST',

          success:function(response) {
            var resp = $.trim(response);
            $("#add_resp").html(resp);

          }

        });

      } 
      else if(custo ==''){
        $("#add_resp").html('');


      }

    });

  });

</script>
<script>



  $(document).ready(function() {

    $("#cmpny_nme").change(function() { 
      var com = $(this).val();

      if( com == 'SURYA INTERNATIONAL'){

         $("#q_com").val('SI');



      }
      else if( com == 'SURYA INDUSTRIES'){

         $("#q_com").val('Si');



      }

      else { 

        $("#q_com").val('');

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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Details :"; } else { echo "Add Quotation :" ;} ?> </h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
               <span style="float:right;">
                            <a href="mngquotation.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span> 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->      <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                        <fieldset><legend><h5><b>Basic:</b></h5></legend>


                            <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">

                                   <span style="text-align:center;color:#2e5f77;"><h3><u>Surya Group</u></h3></span>
                              
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                              
                                </div>
                            </div>
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="cmpny_nme">Company Name</label>
                                      <select name="cmpny_nme" id="cmpny_nme"  class="form-control">

                                       
                                    <option value="">--Select--</option>
                                    <option value="SURYA INTERNATIONAL">SURYA INTERNATIONAL</option>
                                    <option value="SURYA INDUSTRIES">SURYA INDUSTRIES</option>
                                     
                                    </select>
                                    <input type="hidden" name="q_com" id="q_com">
                                    
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="compny_addrss">Company Address</label>

                                       <select name="compny_addrss" id="compny_addrss"  class="form-control">

                                      
                                    <option value="">--Select--</option>
                                    <option value="ROHAPATHA,NOKHA,ROHTAS,BIHAR-802216,EMAIL-anil.samantaray@groupsurya.co.in,GST NO.-10ADJFS6241H1Z9 " title="ROHAPATHA,NOKHA,ROHTAS,BIHAR-802216,EMAIL-anil.samantaray@groupsurya.co.in,GST NO.-10ADJFS6241H1Z9 " >ROHTAS,BIHAR...</option>
                                     <option value="1ST FLOOR, PALAM CORPORATE PLAZA,OFFICE NO.-242,PALAM VIHAR,GURUGRAM,HARYANA,INDIA-122017,PHONE-9868028264/7440012130,EMAIL-anil.samantaray@groupsurya.co.in,GST NO.-06ADJFS6241H1ZY" title="1ST FLOOR, PALAM CORPORATE PLAZA,OFFICE NO.-242,PALAM VIHAR,GURUGRAM,HARYANA,INDIA-122017,PHONE-9868028264/7440012130,EMAIL-anil.samantaray@groupsurya.co.in,GST NO.-06ADJFS6241H1ZY" >PALAM VIHAR,HARYANA...</option>
                                      <option value=">H/O-M.SHIVAJI,2ND LANE,GANDHI NAGAR,BERHAMPUR,ODISHA,INDIA,PHONE NO.-9439525334,EMAIL-anil.samantaray@groupsurya.co.in" title="H/O-M.SHIVAJI,2ND LANE,GANDHI NAGAR,BERHAMPUR,ODISHA,INDIA,PHONE NO.-9439525334,EMAIL-anil.samantaray@groupsurya.co.in" >BERHAMPUR,ODISHA...</option>
                                       <option value="PLOT NO.-3,NEAR CHOTU RAM CHOWK,GALI NO.-7,ASHOK VIHAR,PHASE-3,GURUGRAM,HARYANA,122001,EMAIL-anil.samantaray@groupsurya.co.in,GST NO.-06BOZPS4156R1ZM" title="PLOT NO.-3,NEAR CHOTU RAM CHOWK,GALI NO.-7,ASHOK VIHAR,PHASE-3,GURUGRAM,HARYANA,122001,EMAIL-anil.samantaray@groupsurya.co.in,GST NO.-06BOZPS4156R1ZM" >ASHOK VIHAR,,HARYANA...</option>

                                        <option value="VILL-BUDHGERE, POST-BUDHGERE, P.S-MUFFASIL, DIST-GAYA-823003, BIHAR. LANDMARK- NH-82- NEAR BUDHGERE MARKET ,EMAIL-anil.samantaray@groupsurya.co.in,GST NO.-10ADJFS6241H1Z9" title="VILL-BUDHGERE, POST-BUDHGERE, P.S-MUFFASIL, DIST-GAYA-823003, BIHAR. LANDMARK- NH-82- NEAR BUDHGERE MARKET ,EMAIL-anil.samantaray@groupsurya.co.in,GST NO.-10ADJFS6241H1Z9 " >GAYA, BIHAR...</option>

                                        
                                     
                                    </select>


                                </div>
                            </div>
                            
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="customer_id">Customer Name</label>
                                      <select name="customer_id" id="customer_id"  class="form-control">

                                       
                                    <option value="">--Select--</option>
                                     <?php
                                    
                                                $qry = "SELECT * FROM crmwtp_enquiry WHERE status='1' AND sls_stg = 'HOT' ";
                                                $res = mysqli_query($con,$qry );
                                                while ($restat = mysqli_fetch_object($res))
                                                {
                                                    echo '<option value="'. $restat->id .'">'. $restat->custmr_name .'</option> ';
                                                }
                                            ?>
                                    </select>
                                    
                                </div>
                            </div>
                             <div class="col-lg-6">

                              
                             
                                <div class="form-group">
                                    <input type="hidden" name="c_nme" id="c_nme">


                                </div>
                            </div> 
                         
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="address">Address</label>
                                    <textarea name="address" id="address" class="form-control"  rows="4" placeholder="Address" autocomplete="off" readonly=""></textarea>
                  
                                    
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="quote_date">Quotation Date</label>

                                        <div class='input-group date' id='datetimepicker1'>
                                    <input type="text" name="quote_date" id="quote_date" placeholder="YYYY-MM-DD" value=""  class="form-control datepicker" autocomplete="off">
                                <span class="input-group-addon">
                                       <span class="glyphicon glyphicon-calendar"></span>
                                   </span>
                          </div>
                           
                                </div>
                            </div>
                            
                             <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="quote_val_dt">Quotation Valid Till</label>

                                      <div class='input-group date' id='datetimepicker2'>
                                    <input type="text" name="quote_val_dt" id="quote_val_dt" placeholder="YYYY-MM-DD" value=""  class="form-control datepicker" autocomplete="off">
                                <span class="input-group-addon">
                                       <span class="glyphicon glyphicon-calendar"></span>
                                   </span>
                          </div>


                                </div>
                            </div>
                          </div>

                            <div class="col-lg-12">
                              <div class="col-lg-3">
                   
                               <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="text" name="email" id="email" placeholder="Email" value=""  class="form-control" autocomplete="off" readonly="">

                                </div>
                             </div>
                             <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="phone">Phone No.</label>
                                    <input type="text" name="phone" id="phone" placeholder="Phone No." value=""  class="form-control" autocomplete="off" readonly="">

                                </div>
                             </div>
                            </div> 
                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="state">State</label>
                                    <input type="text" name="state" id="state" placeholder="State" value=""  class="form-control" autocomplete="off" readonly="">

                                </div>
                             </div>
                             <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="district">District</label>
                                    <input type="text" name="district" id="district" placeholder="District" value=""  class="form-control" autocomplete="off" readonly="">

                                </div>
                             </div>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  
                                    <input type="hidden" name="state_id" id="state_id" placeholder="State" value=""  class="form-control" autocomplete="off" readonly="">

                                </div>
                             </div>
                             <div class="col-lg-3">
                                <div class="form-group">
                                   
                                    <input type="hidden" name="dist_id" id="dist_id" placeholder="District" value=""  class="form-control" autocomplete="off" readonly="">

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
                                  
                                    <input type="text" name="calc_amnt" id="calc_amnt" placeholder="Calculated Amount" value=""  class="form-control calc_amnt" autocomplete="off" readonly="">

                                </div>
                             </div>
                             <div class="col-lg-2">
                                <div class="form-group">

                                	<label for="totl_trnsprt">Total Transport</label>
                                  
                                    <input type="text" name="totl_trnsprt" id="totl_trnsprt" placeholder="Total Transport" value=""  class="form-control totl_trnsprt" autocomplete="off" readonly="">

                                </div>
                             </div>
                             <div class="col-lg-2">
                                <div class="form-group">

                                	<label for="totl_grs">Total Gross</label>
                                  
                                    <input type="text" name="totl_grs" id="totl_grs" placeholder="Total Gross" value=""  class="form-control totl_grs" autocomplete="off" readonly="">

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
                                  
                                    <input type="text" name="amnt_in_totl" id="amnt_in_totl" placeholder="Total Amount" value=""  class="form-control amnt_in_totl" autocomplete="off" readonly="">

                                </div>
                             </div>
                            </div>
                    
</fieldset>

                         
                           
                        
                        <div class="col-lg-12">

                                  <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upquote"; } else { echo "quote" ;} ?>" id="quote"
                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="float:right;">
                            </div>
                    </form>

     <script>
          
          function getValues() {
         
            
            var obj = document.getElementsByTagName("input");
            
            for(var i=0; i<obj.length; i++) {



               if(obj[i].name == "ordr_qnty[]"){ 
                var ordr_qnty = obj[i].value;
                }
              if(obj[i].name == "wt_pr_mtr[]"){
                var wt_pr_mtr = obj[i].value;
               }
               
               if(obj[i].name == "rate[]"){
                var rate = obj[i].value;
               }
                 if(obj[i].name == "amnt[]"){
                var amnt = obj[i].value;
               }
               
               if(obj[i].name == "transport[]"){
                var transport = obj[i].value;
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
              if(obj[i].name == "wt_in_totl[]") {
                if(ordr_qnty > 0 && wt_pr_mtr > 0){
                  obj[i].value = (ordr_qnty * wt_pr_mtr);
                  var wt = obj[i].value;
               
                }
                else{
                  obj[i].value = 0;
                }
              }
              if(obj[i].name == "transport[]") {
                if(wt_pr_mtr > 0){
                  obj[i].value = (wt * 11).toFixed(2);
                  var tport = obj[i].value;
               
                }
                else{
                  obj[i].value = 0;
                }
              }
         
               if(obj[i].name == "grs_amnt[]") {
                if(rate > 0 &&  ordr_qnty > 0 && wt > 0 && wt_pr_mtr >0 ){
                  obj[i].value = (parseFloat(amount) + parseFloat(tport));
                  var g_amnt = obj[i].value;
               
                }
                else if (rate > 0 &&  ordr_qnty > 0 && wt_pr_mtr == '' ){
                 obj[i].value = (ordr_qnty * rate).toFixed(2);
                 var g_amnt = obj[i].value;

                }
                else{
                 obj[i].value = 0;
                }
              }

              if(obj[i].name == "gst[]") {
                if(g_amnt > 0 && rate > 0  ){
                  obj[i].value = ((g_amnt) * 18/100).toFixed(2);
                  
                  var g_val = obj[i].value;
               
                }
                else{
                  obj[i].value = 0;
                }
              }
              if(obj[i].name == "totl_amnt[]") {
                if(g_amnt > 0 && rate > 0 && g_val > 0 ){

                  obj[i].value = (parseFloat(g_amnt) + parseFloat(g_val)).toFixed(2);
                  
               
                }
                else{
                  obj[i].value = 0;
                }
              }

        
            
            }
          }
        </script> 		

        
        <script>

  $(document).on("keyup", "input[type='text']", function() { //input type added due to multiple field key up......

          var cal_sum = 0;
          var cal_tport = 0;
          var cal_grss = 0;
          var cal_gst = 0;
          var cal_ttl = 0;

          $(".amnt").each(function(){

              cal_sum += +$(this).val();

          });
          $(".transport").each(function(){

              cal_tport += +$(this).val();

          });
          $(".grs_amnt").each(function(){

              cal_grss += +$(this).val();

          });
          $(".gst").each(function(){

              cal_gst += +$(this).val();

          });
          $(".totl_amnt").each(function(){

              cal_ttl += +$(this).val();

          });

          $(".calc_amnt").val(cal_sum.toFixed(2));
          $(".totl_trnsprt").val(cal_tport.toFixed(2));
          $(".totl_grs").val(cal_grss.toFixed(2));
          $(".totl_gst").val(cal_gst.toFixed(2));
          $(".amnt_in_totl").val(cal_ttl.toFixed(2));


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

    </body>
</html>
