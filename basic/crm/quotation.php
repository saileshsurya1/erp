<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['quote'])){

  $ref_no = mysqli_real_escape_string($con, $_POST['ref_no']);
  $quote_date = $_POST['quote_date'];
  $customer_id = $_POST['customer_id'];
  $tech_detls = mysqli_real_escape_string($con , $_POST['tech_detls']);
  $driven_by = mysqli_real_escape_string($con, $_POST['driven_by']);
  $transt_ins = mysqli_real_escape_string($con, $_POST['transt_ins']);
  $transport = mysqli_real_escape_string($con, $_POST['transport']);
  $packaging = mysqli_real_escape_string($con, $_POST['packaging']);
  $instl_chrg = mysqli_real_escape_string($con, $_POST['instl_chrg']);
  $pymnt_trm = mysqli_real_escape_string($con, $_POST['pymnt_trm']);
  $delivery_prd = mysqli_real_escape_string($con, $_POST['delivery_prd']);
  $escltn_grnte = mysqli_real_escape_string($con, $_POST['escltn_grnte']);
  $min_ordr = mysqli_real_escape_string($con, $_POST['min_ordr']);
  $created_on = date('Y-m-d H:i:s');


  $insqry= "INSERT INTO crm_quotation (ref_no,quote_date,customer_id,tech_detls,driven_by,transt_ins,transport,packaging,instl_chrg,pymnt_trm,delivery_prd,escltn_grnte,min_ordr,created_on,status) VALUES('$ref_no','$quote_date','$customer_id','$tech_detls','$driven_by','$transt_ins','$transport','$packaging','$instl_chrg','$pymnt_trm','$delivery_prd','$escltn_grnte','$min_ordr','$created_on','1')";
  $sql=mysqli_query($con, $insqry);

  if($sql){
    $msg= "Quotation Created Successfully";
  }

}


 ?>
 <?php
 if(isset($_POST['upquote'])){
  $id=$_GET['id'];
  $ref_no = mysqli_real_escape_string($con, $_POST['ref_no']);
  $quote_date = $_POST['quote_date'];
  $tech_detls = mysqli_real_escape_string($con , $_POST['tech_detls']);
  $driven_by = mysqli_real_escape_string($con, $_POST['driven_by']);
  $transt_ins = mysqli_real_escape_string($con, $_POST['transt_ins']);
  $transport = mysqli_real_escape_string($con, $_POST['transport']);
  $packaging = mysqli_real_escape_string($con, $_POST['packaging']);
  $instl_chrg = mysqli_real_escape_string($con, $_POST['instl_chrg']);
  $pymnt_trm = mysqli_real_escape_string($con, $_POST['pymnt_trm']);
  $delivery_prd = mysqli_real_escape_string($con, $_POST['delivery_prd']);
  $escltn_grnte = mysqli_real_escape_string($con, $_POST['escltn_grnte']);
  $min_ordr = mysqli_real_escape_string($con, $_POST['min_ordr']);

$upqry= "UPDATE crm_quotation SET ref_no='$ref_no',quote_date='$quote_date',tech_detls='$tech_detls',driven_by='$driven_by',transt_ins='$transt_ins',transport='$transport',packaging='$packaging',instl_chrg='$instl_chrg',pymnt_trm='$pymnt_trm',delivery_prd='$delivery_prd',escltn_grnte='$escltn_grnte',min_ordr='$min_ordr' WHERE id=".$id;

$upsql= mysqli_query($con, $upqry);

if($upsql){

  $msg= "Quotation Updated Successfully";
}
 }


  ?>
 <?php
 if(isset($_GET['id'])){ //fetch query

  $id=$_GET['id'];
  $fetchqry= mysqli_query($con, "SELECT x.*,y.`custmr_name` FROM `crm_quotation` x,`crm_enquiry` y WHERE x.`customer_id`=y.`id`  AND x.`status`='1' AND x.`id`=".$id);
  $result=mysqli_fetch_object($fetchqry);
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
        <!-- <script src="../js/bootstrap.min.js"></script> -->

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

    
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
    });
  });
</script>
<script>
  $(document).ready(function(){
   $("#quote").click(function(){

    var ref_no = $("#ref_no").val();
    var quote_date = $("#quote_date").val();
    var customer_id = $("#customer_id").val();
    var tech_detls = $("#tech_detls").val();
    var driven_by = $("#driven_by").val();
    var transt_ins = $("#transt_ins").val();
    var transport = $("#transport").val();
    var packaging = $("#packaging").val();
    var instl_chrg = $("#instl_chrg").val();
    var pymnt_trm = $("#pymnt_trm").val();
    var delivery_prd = $("#delivery_prd").val();
    var escltn_grnte = $("#escltn_grnte").val();
    var min_ordr = $("#min_ordr").val();


if (ref_no == ''){
$('#ref_no').css("border","2px solid #ec1313");
alert("Enter Reference Number.");
$('#ref_no').focus();
return false;
}
else if (quote_date == '' ) {
$('#ref_no').css("border","1px solid #D3D3D3");

$('#quote_date').css("border","2px solid #ec1313");
alert("Enter Date.");
$('#quote_date').focus();
return false;
}
else if (customer_id == '' ) {
$('#ref_no,#quote_date').css("border","1px solid #D3D3D3");

$('#customer_id').css("border","2px solid #ec1313");
alert("Select Customer Name.");
$('#customer_id').focus();
return false;
}
else if (tech_detls == '' ) {
$('#ref_no,#quote_date,#customer_id').css("border","1px solid #D3D3D3");

$('#tech_detls').css("border","2px solid #ec1313");
alert("Enter Technical Details.");
$('#tech_detls').focus();
return false;
}
else if (driven_by == '' ) {
$('#ref_no,#quote_date,#customer_id,#tech_detls').css("border","1px solid #D3D3D3");

$('#driven_by').css("border","2px solid #ec1313");
alert("Enter Driven By.");
$('#driven_by').focus();
return false;
}
else if (transt_ins == '' ) {
$('#ref_no,#quote_date,#customer_id,#tech_detls,#driven_by').css("border","1px solid #D3D3D3");

$('#transt_ins').css("border","2px solid #ec1313");
alert("Enter Transit Insurance.");
$('#transt_ins').focus();
return false;
}

else if (transport == '' ) {
$('#ref_no,#quote_date,#customer_id,#tech_detls,#driven_by,#transt_ins').css("border","1px solid #D3D3D3");

$('#transport').css("border","2px solid #ec1313");
alert("Enter Transportation.");
$('#transport').focus();
return false;
}
else if (packaging == '' ) {
$('#ref_no,#quote_date,#customer_id,#tech_detls,#driven_by,#transt_ins,#transport').css("border","1px solid #D3D3D3");

$('#packaging').css("border","2px solid #ec1313");
alert("Enter Packing and forwarding.");
$('#packaging').focus();
return false;
}
else if (instl_chrg == '' ) {
$('#ref_no,#quote_date,#customer_id,#tech_detls,#driven_by,#transt_ins,#transport,#packaging').css("border","1px solid #D3D3D3");

$('#instl_chrg').css("border","2px solid #ec1313");
alert("Enter Onsite Installation Charges.");
$('#instl_chrg').focus();
return false;
}
else if (pymnt_trm == '' ) {
$('#ref_no,#quote_date,#customer_id,#tech_detls,#driven_by,#transt_ins,#transport,#packaging,#instl_chrg').css("border","1px solid #D3D3D3");

$('#pymnt_trm').css("border","2px solid #ec1313");
alert("Enter Payment Term.");
$('#pymnt_trm').focus();
return false;
}
else if (delivery_prd == '' ) {
$('#ref_no,#quote_date,#customer_id,#tech_detls,#driven_by,#transt_ins,#transport,#packaging,#instl_chrg,#pymnt_trm').css("border","1px solid #D3D3D3");

$('#delivery_prd').css("border","2px solid #ec1313");
alert("Enter Delivery Period.");
$('#delivery_prd').focus();
return false;
}
else if (escltn_grnte == '' ) {
$('#ref_no,#quote_date,#customer_id,#tech_detls,#driven_by,#transt_ins,#transport,#packaging,#instl_chrg,#pymnt_trm,#delivery_prd').css("border","1px solid #D3D3D3");

$('#escltn_grnte').css("border","2px solid #ec1313");
alert("Enter Price Escalation Guarantees.");
$('#escltn_grnte').focus();
return false;
}
else if (min_ordr == '' ) {
$('#ref_no,#quote_date,#customer_id,#tech_detls,#driven_by,#transt_ins,#transport,#packaging,#instl_chrg,#pymnt_trm,#delivery_prd,#escltn_grnte').css("border","1px solid #D3D3D3");

$('#min_ordr').css("border","2px solid #ec1313");
alert("Enter Minimum Order Quantity.");
$('#min_ordr').focus();
return false;
}
else{

  return true;
}




   })

  })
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
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="ref_no">Reference No.</label>
                                    <input type="text" name="ref_no" id="ref_no" class="form-control"  value="<?php if(isset($_GET['id'])){ echo $result->ref_no; } ?>" placeholder="Reference No." autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="quote_date">Date</label>
                            <div class='input-group date' id='datetimepicker1'>
                                    <input type="text" name="quote_date" id="quote_date" placeholder="YYYY-MM-DD" value="<?php if(isset($_GET['id'])){ echo $result->quote_date; } ?>"  class="form-control datepicker" autocomplete="off">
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
                                    <label for="customer_id">Customer Name</label>
                                    <select name="customer_id" id="customer_id"  class="form-control">

                                       <?php
                                             if(isset($_GET['id']))
                                                {
                                                    echo '<option value="'. $result->customer_id .'">'. $result->custmr_name .'</option> ';
                                                }
                                            if(!isset($_GET['id'])){?>
                                    <option value="">--Select--</option>
                                     <?php
                                    
                                                $qry = "SELECT * FROM crm_enquiry WHERE status='1' order by `custmr_name` ASC ";
                                                $res = mysqli_query($con,$qry );
                                                while ($restat = mysqli_fetch_object($res))
                                                {
                                                    echo '<option value="'. $restat->id .'">'. $restat->custmr_name .'</option> ';
                                                }
                                            }?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="product_id">Name Of The Product</label>
                                     
                                 <input type="text" name="product_id" id="product_id" placeholder="Name Of The Product" value=""  class="form-control" autocomplete="off" readonly="">
                                </div>
                            </div>
                            
                          </div>
                           <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="tech_detls">Technical Details</label>
                                   <textarea name="tech_detls" id="tech_detls" class="form-control" rows="4" placeholder="Technical Details" autocomplete="off"><?php if(isset($_GET['id'])){ echo $result->tech_detls; } ?></textarea>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="driven_by">Driven By</label>
                           
                                    <input type="text" name="driven_by" id="driven_by" placeholder="Driven By" value="<?php if(isset($_GET['id'])){ echo $result->driven_by; } ?>"  class="form-control" autocomplete="off">
                                
                                </div>
                            </div>
                          </div>
                           <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="prdct_price">Price</label>
                                   <input type="text" name="prdct_price" id="prdct_price" placeholder="Price" value=""  class="form-control" autocomplete="off" readonly="">
                                </div>
                            </div>
                             <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="transt_ins">Transit Insurance</label>
                           
                                    <input type="text" name="transt_ins" id="transt_ins" placeholder="Transit Insurance" value="<?php if(isset($_GET['id'])){ echo $result->transt_ins; } ?>"  class="form-control" autocomplete="off">
                                
                                </div>
                            </div> 
                          </div>

                          <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="transport">Transportation</label>
                                   <input type="text" name="transport" id="transport" placeholder="Transportation" value="<?php if(isset($_GET['id'])){ echo $result->transport; } ?>"  class="form-control" autocomplete="off" >
                                </div>
                            </div>
                             <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="packaging">Packing and forwarding</label>
                           
                                    <input type="text" name="packaging" id="packaging" placeholder="Packing and forwarding" value="<?php if(isset($_GET['id'])){ echo $result->packaging; } ?>"  class="form-control" autocomplete="off">
                                
                                </div>
                            </div> 
                          </div>
                           <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="instl_chrg">Onsite Installation Charges</label>
                                   <input type="text" name="instl_chrg" id="instl_chrg" placeholder="Onsite Installation charges" value="<?php if(isset($_GET['id'])){ echo $result->instl_chrg; } ?>"  class="form-control" autocomplete="off" >
                                </div>
                            </div>
                             <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="pymnt_trm">Payment Term</label>

                                    <textarea name="pymnt_trm" id="pymnt_trm" class="form-control" rows="4" placeholder="Technical Details" autocomplete="off"><?php if(isset($_GET['id'])){ echo $result->pymnt_trm; } ?></textarea>
                                
                                </div>
                            </div> 
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="delivery_prd">Delivery Period</label>
                                   <input type="text" name="delivery_prd" id="delivery_prd" placeholder="Onsite Installation charges" value="<?php if(isset($_GET['id'])){ echo $result->delivery_prd; } ?>"  class="form-control" autocomplete="off" >
                                </div>
                            </div>
                             <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="escltn_grnte">Price Escalation Guarantees</label>

                                    <input type="text" name="escltn_grnte" id="escltn_grnte" placeholder="Price Escalation Guarantees" value="<?php if(isset($_GET['id'])){ echo $result->escltn_grnte; } ?>"  class="form-control" autocomplete="off" >
                                
                                </div>
                            </div> 
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="min_ordr">Minimum Order Quantity</label>
                                   <input type="text" name="min_ordr" id="min_ordr" placeholder="Minimum Order Quantity" value="<?php if(isset($_GET['id'])){ echo $result->min_ordr; } ?>"  class="form-control" autocomplete="off" >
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
    
    $("#customer_id").change(function() { 
        var cust = $("#customer_id").val();
        if(cust != "") {
          $.ajax({
            url:"check_districts.php",
            data:{cust_id:cust},
            type:'POST',
            success:function(response) {
              
               var resp = $.trim(response);
            var str = resp;
            var empinfo = str.split("*");
           
            document.getElementById("product_id").value = empinfo[0];
            document.getElementById("prdct_price").value = empinfo[1];
           
            }
          });
        } 
    });
</script>

 <script type="text/javascript">//serach option in select box
   $(document).ready(function () {
      $("#customer_id").selectize({
          sortField: 'text'
      });
  });


</script> 
<script>
    
<?php if(isset($_GET['id'])){ ?>
        var cust = $("#customer_id").val();
        if(cust != "") {
          $.ajax({
            url:"check_districts.php",
            data:{cust_id:cust},
            type:'POST',
            success:function(response) {
              
               var resp = $.trim(response);
            var str = resp;
            var empinfo = str.split("*");
           
            document.getElementById("product_id").value = empinfo[0];
            document.getElementById("prdct_price").value = empinfo[1];
           
            }
          });
        } 
<?php } ?>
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
