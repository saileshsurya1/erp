<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_POST['quote'])){

$customer_id = $_POST['customer_id'];
$address = mysqli_real_escape_string($con, $_POST['address']);
$email = mysqli_real_escape_string($con, $_POST['email']);
$phone = mysqli_real_escape_string($con, $_POST['phone']);
$state_id = $_POST['state_id'];
$dist_id = $_POST['dist_id'];
$quote_no = mysqli_real_escape_string($con, $_POST['quote_no']);
$quote_date = $_POST['quote_date'];
$quote_val_dt = $_POST['quote_val_dt'];
$created_on = date('Y-m-d H:i:s');
$unique_id = rand(100000,999999);


$query = "INSERT INTO `crmmed_quotation`( `customer_id`, `address`, `email`, `phone`,`state_id`,`dist_id` ,`quote_no`, `quote_date`, `quote_val_dt`, `created_on`, `unique_id`, `status`) VALUES ('$customer_id','$address','$email','$phone','$state_id','$dist_id','$quote_no','$quote_date','$quote_val_dt','$created_on','$unique_id','1')";

$sql = mysqli_query($con, $query);


if($sql){


  if(isset($_POST['qut_modl'])){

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


        $quote_qry = mysqli_query($con,"INSERT INTO `crmmed_quotation_products`(`qut_modl`, `hsn`, `ordr_qnty`, `wt_pr_mtr`, `wt_in_totl`, `rate`, `amnt`, `transport`, `grs_amnt`, `gst`, `totl_amnt`, `unique_id`, `status`) VALUES ('$quotw_cnt','$hsn','$ordr_qnty','$wt_pr_mtr','$wt_in_totl','$rate','$amnt','$transport','$grs_amnt','$gst','$totl_amnt','$unique_id','1')");
      }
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

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        
        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <!-- <script src="../js/bootstrap.min.js"></script> -->

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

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

            var customer_id =   $("#customer_id").val();
            var quote_no = $("#quote_no").val();
            var quote_date = $("#quote_date").val();
            var quote_val_dt = $("#quote_val_dt").val();



            if( customer_id ==''){
            $('#customer_id').css("border","2px solid #ec1313");
            alert("Select Customer Name.");
            $('#customer_id').focus();
            return false;
            }


            else if( quote_no ==''){
            $('#customer_id').css("border","1px solid #D3D3D3");

            $('#quote_no').css("border","2px solid #ec1313");
            alert("Enter Quotation Number.");
            $('#quote_no').focus();
            return false;
            }
            else if( quote_date ==''){
            $('#customer_id,#quote_no').css("border","1px solid #D3D3D3");

            $('#quote_date').css("border","2px solid #ec1313");
            alert("Enter Quotation Date.");
            $('#quote_date').focus();
            return false;
            }
            else if( quote_val_dt ==''){
            $('#customer_id,#quote_no,#quote_date').css("border","1px solid #D3D3D3");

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
                                    <label for="ref_no">Customer Name</label>
                                      <select name="customer_id" id="customer_id"  class="form-control">

                                       
                                    <option value="">--Select--</option>
                                     <?php
                                    
                                                $qry = "SELECT * FROM crmmed_enquiry WHERE status='1' AND sls_stg= 'HOT' ";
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
                                    <label for="quote_no">Quotation Number</label>

                                       <input type="text" name="quote_no" id="quote_no" class="form-control"  value="" placeholder="Quotation Number" autocomplete="off">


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
                  obj[i].value = (ordr_qnty * rate);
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
                  obj[i].value = (wt_pr_mtr * 11);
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
                 obj[i].value = (ordr_qnty * rate);
                 var g_amnt = obj[i].value;

                }
                else{
                 obj[i].value = 0;
                }
              }

              if(obj[i].name == "gst[]") {
                if(g_amnt > 0 && rate > 0  ){
                  obj[i].value = ((g_amnt) * 18/100);
                  
                  var g_val = obj[i].value;
               
                }
                else{
                  obj[i].value = 0;
                }
              }
              if(obj[i].name == "totl_amnt[]") {
                if(g_amnt > 0 && rate > 0 && g_val > 0 ){

                  obj[i].value = (parseFloat(g_amnt) + parseFloat(g_val));
                  
               
                }
                else{
                  obj[i].value = 0;
                }
              }

        
            
            }
          }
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
