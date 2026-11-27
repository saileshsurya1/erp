<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['suplsbmt'])) // Add query
{
$supplier_name = mysqli_real_escape_string($con,$_POST['supplier_name']);
$sup_tin_no = mysqli_real_escape_string($con,$_POST['sup_tin_no']);
$supplier_contact = mysqli_real_escape_string($con,$_POST['supplier_contact']);
$supplier_altno = mysqli_real_escape_string($con,$_POST['supplier_altno']);
$contact_person = mysqli_real_escape_string($con,$_POST['contact_person']);
$supplier_mail = implode(",", $_POST['supplier_mail']);
$supplier_dsgntn = mysqli_real_escape_string($con,$_POST['supplier_dsgntn']);
$created_on = date('Y-m-d H:i:s');

    $query = "INSERT INTO `pur_supplier` (`supplier_name`, `sup_tin_no`, `supplier_contact`, `supplier_altno`, `contact_person`, `supplier_mail`, `dsgntn`, `created_on`, `status`) VALUES ('$supplier_name', '$sup_tin_no', '$supplier_contact', '$supplier_altno', '$contact_person', '$supplier_mail', '$supplier_dsgntn', '$created_on', '1')"; 

    $sql = mysqli_query($con , $query);

    if ($sql) {
        $msg="Supplier Details Added Successfully.";
        header( "refresh:3;url=mng_supplier.php" );
    }
}
?>

<?php
if(isset($_POST['upsuplsbmt'])) // Add query
{
    $id = $_GET['id'];
$supplier_name = mysqli_real_escape_string($con,$_POST['supplier_name']);
$sup_tin_no = mysqli_real_escape_string($con,$_POST['sup_tin_no']);
$supplier_contact = mysqli_real_escape_string($con,$_POST['supplier_contact']);
$supplier_altno = mysqli_real_escape_string($con,$_POST['supplier_altno']);
$contact_person = mysqli_real_escape_string($con,$_POST['contact_person']);
$supplier_mail = mysqli_real_escape_string($con,$_POST['supplier_mail']);
$supplier_dsgntn = mysqli_real_escape_string($con,$_POST['supplier_dsgntn']);


    $query = "UPDATE `pur_supplier` SET `supplier_name`='$supplier_name', `sup_tin_no`='$sup_tin_no',`supplier_contact`='$supplier_contact', `supplier_altno`='$supplier_altno', `contact_person`='$contact_person', `supplier_mail`='$supplier_mail', `dsgntn`='$supplier_dsgntn' WHERE `id`=".$id;

    $sql = mysqli_query($con , $query);

    if ($sql) {
        $msg="Supplier Details Updated Successfully.";
        header( "refresh:3;url=mng_supplier.php" );
    }
}
?>




<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title><?php if(isset($_GET['id'])) { echo "Update Supplier Details :"; } else { echo "Supplier Details :" ;} ?> : Suryam Group</title>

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
        <script src="../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="../images/favicon.png" />

        <style>
            label{
                text-align: center;
            }
        </style>
        
<!-- Calendar -->
<script type="text/javascript" src="../calendar/datepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
<!-- //Calendar -->
        
<!--Clock-->
<script src="../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
    $(document).ready(function() { 
      startclock ();
    })
</script>

 <script>
    // Form Validation
    $(document).ready(function(){
        
    $("#suplsbmt").click(function(){
        
    var supplier_name = $("#supplier_name").val();  
    var sup_tin_no = $("#sup_tin_no").val();  
    var supplier_contact = $("#supplier_contact").val();
    //var supplier_altno = $("#supplier_altno").val();
    var contact_person = $("#contact_person").val();
    var supplier_mail = $("#supplier_mail").val();
    var validRegex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)*$/;

    

    // Checking for Blank Fields.

    if( supplier_name ==''){
    $('#supplier_name').css("border","2px solid #ec1313");
    alert("Enter Supplier Name");
    $('#supplier_name').focus();
    return false;
    }
   else if( contact_person ==''){
    $('#supplier_name').css("border","1px solid #D3D3D3");
    $('#contact_person').css("border","2px solid #ec1313");
    alert("Enter Contact Person");
    $('#contact_person').focus();
    return false;
    }
    
    else if( supplier_mail ==''){
    $('#supplier_name,#contact_person').css("border","1px solid #D3D3D3");

    $('#supplier_mail').css("border","2px solid #ec1313");
    alert("Enter Mail ID");
    $('#supplier_mail').focus();
    return false;
    }



  else if (!supplier_mail.match(validRegex)) {

    alert("Invalid email address!");

    $('#supplier_mail').focus();

    return false;

  } 
    
    else if( supplier_contact ==''){
    $('#supplier_name,#contact_person,#supplier_mail').css("border","1px solid #D3D3D3");

    $('#supplier_contact').css("border","2px solid #ec1313");
    alert("Enter Contact No");
    $('#supplier_contact').focus();
    return false;
    }

    else if( isNaN(supplier_contact)){
    $('#supplier_name,#contact_person,#supplier_mail').css("border","1px solid #D3D3D3");

    $('#supplier_contact').css("border","2px solid #ec1313");
    alert("Contact No Sholud Be In Numbers.");
    $('#supplier_contact').focus();
    return false;
    }
    
    

    /* else if( sup_tin_no ==''){
    $('#supplier_name').css("border","1px solid #D3D3D3");

    $('#sup_tin_no').css("border","2px solid #ec1313");
    alert("Enter TIN No");
    $('#sup_tin_no').focus();
    return false;
    }
*/
    else if(!sup_tin_no=='' && isNaN(sup_tin_no.charAt(0))){
      $('#supplier_name,#contact_person,#supplier_mail,#supplier_contact').css("border","1px solid #D3D3D3");

        $('#sup_tin_no').css("border","2px solid #ec1313");
        alert("First Two Characters Sholud Be In Numbers.");
        $('#sup_tin_no').focus();
        return false;
}
else if(!sup_tin_no=='' && isNaN(sup_tin_no.charAt(1))){
      $('#supplier_name,#contact_person,#supplier_mail,#supplier_contact').css("border","1px solid #D3D3D3");

        $('#sup_tin_no').css("border","2px solid #ec1313");
        alert("First Two Characters Sholud Be In Numbers.");
        $('#sup_tin_no').focus();
        return false;
}
      else if( !sup_tin_no=='' && sup_tin_no.length != 15){
        $('#supplier_name,#contact_person,#supplier_mail,#supplier_contact').css("border","1px solid #D3D3D3");

        $('#sup_tin_no').css("border","2px solid #ec1313");
        alert("Maximum 15 Characters Are Allowed");
        $('#sup_tin_no').focus();
        return false;
      }
    
    
    else {
        return true;
    }

    });
    });

</script>

<style>
/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}
</style>

<script>


            $(document).ready(function() {
              
              var wrapper         = $(".addMailBox"); //Fields wrapper
              var add_button      = $("#addBtn"); //Add button ID

              var wrapper_1         = $(".addType"); //Fields wrapper
              var add_mat_button      = $("#addMatBtn"); //Add button ID

             

              
              $(add_button).click(function(e){ //on add input button click

                  e.preventDefault();

                  

                

                     $(wrapper).append('<div class="col-lg-12 append"><div class="col-lg-3"><div class="form-group"><input type="email" class="form-control" name="supplier_mail[]" placeholder="Enter Customer Mail ID" value=""></div></div><div class="col-lg-1"><button id="remvBtn" class="btn btn-danger btn-xs remvBtn" style="margin-top: 3px;">X</button></div></div>');

                


              });

              $(wrapper).on("click",".remvBtn", function(e){ //user click on remove text

                  e.preventDefault(); 
              $(this).parent().parent('.append').remove(); 

              });


              $(add_mat_button).click(function(e){ //on add input button click

                  e.preventDefault();

                  

                

                     

                $(wrapper_1).append('<div class="col-lg-12 append1"><div class="col-lg-3"><div class="form-group"><select name="material_type" class="form-control" onchange="showlist()"><option>Select Type</option><option>Category</option><option>Sub Category</option><option>Group</option><option>Sub Group</option></select></div></div><div class="col-lg-3"><div class="form-group"><select name="material_name" class="form-control" id="material_name"></select></div></div><div class="col-lg-1"><button id="remvBtn" class="btn btn-danger btn-xs remvTypBtn" style="margin-top: 3px;">X</button></div></div>');


              });

              $(wrapper_1).on("click",".remvTypBtn", function(e){ //user click on remove text

                  e.preventDefault(); 
              $(this).parent().parent('.append1').remove(); 

              });

          });

</script>

   </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
               
               <?php require_once('../header.php'); // include Header Portion ?>
               
               <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Supplier Details :</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                
                
                <span style="float:right;">
                    <button onClick='javascript:location.href="mng_supplier.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                </span>

                <?php 
                    if(isset($msg)) { echo "<b style=color:#2e5f77;>".$msg."</b>";echo "<br>"; }
                ?>
            <form name="form" method="post" class="forms-sample">
                <fieldset>
                    <legend><h5><b>Supplier Management Form:</b></h5></legend>
                    <div class="col-lg-12">
                        <div class="col-lg-3">
                            <div class="form-group">
                              <label for="supplier_name">Name of the Organisation*</label>
                              <input type="text" class="form-control" name="supplier_name" id="supplier_name" placeholder="Enter Organisation Name" value="">
                            </div>
                        </div> 

                        <div class="col-lg-3">  
                            <div class="form-group">
                              <label for="contact_person">Name of the Customer*</label>
                              <input type="text" class="form-control" name="contact_person" id="contact_person" placeholder="Enter Customer Name" value="">
                            </div>
                        </div>                        

                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="supplier_contact">Customer Contact No.*</label>
                                <input type="text" class="form-control" name="supplier_contact" id="supplier_contact" placeholder="Enter Customer Contact No" value="">
                            </div>
                        </div>

                        <div class="col-lg-3">  
                            <div class="form-group">
                              <label for="supplier_altno">Alternate Contact No</label>
                              <input type="text" class="form-control" name="supplier_altno" id="supplier_altno" placeholder="Enter Customer Alternate Contact No" value="">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                  <label for="supplier_dsgntn">Designation</label>
                                  <input type="text" class="form-control" name="supplier_dsgntn" id="supplier_dsgntn" placeholder="Enter Designation" value="">
                            </div>
                        </div> 

                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_tin_no">GST No (Optional)</label>
                                <input type="text" class="form-control" name="sup_tin_no" id="sup_tin_no" placeholder="Enter Tin/Srin No" value="">
                            </div>
                        </div>
                    </div>
                    <div class="addMailBox">
                         <div class="col-lg-12">
                            <div class="col-lg-3">
                            <div class="form-group">
                              <label for="supplier_mail">Customer Email ID*</label>
                              <input type="email" class="form-control" name="supplier_mail[]" id="supplier_mail" placeholder="Enter Customer Mail ID" value="">
                            </div>
                          </div>                          
                          <div class="col-lg-3"><button id="addBtn" class="btn btn-primary btn-xs" style="margin-top: 25px;">+</button></div> </div>                     
                    </div>                   
                    
                </fieldset>
                <fieldset>
                    <legend><h6><b>Deal with the Material*</b></h6></legend>
                    <div class="addType">
                         <div class="col-lg-12">
                            <div class="col-lg-3">
                            <div class="form-group">
                              <label for="type">Material Type</label>
                              <select name="material_type" class="form-control" id="material_type" onchange="showlist()">
                                                <option>Select Type</option>
                                                <option>Category</option>
                                                <option>Sub Category</option>
                                                <option>Group</option>
                                                <option>Sub Group</option>
                                            </select>
                              
                            </div>
                          </div> 
                          <div class="col-lg-3">
                            <div class="form-group">
                              <label for="type">Material Name</label>
                              <select name="material_name" class="form-control" id="material_name">
                                                
                                            </select>
                              
                            </div>
                          </div>                          
                          <div class="col-lg-1"><button id="addMatBtn" class="btn btn-primary btn-xs" style="margin-top: 25px;">+</button></div> </div>                     
                    </div> 
                </fieldset>

                <div class="col-lg-12">
                   <input type="submit" name="suplsbmt" id="suplsbmt"
                   value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
                </div>                              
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

        <!-- Check both the address same as billing_details -->
        

        

        

    </body>
</html>
