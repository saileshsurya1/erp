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
$supplier_mail = mysqli_real_escape_string($con,$_POST['supplier_mail']);
$supplier_address = mysqli_real_escape_string($con,$_POST['supplier_address']);
$suplr_pincode = mysqli_real_escape_string($con,$_POST['suplr_pincode']);
$supplier_pan = $_POST['supplier_pan'];
$supply_details = $_POST['supply_details'];
$supplier_bank = mysqli_real_escape_string($con,$_POST['supplier_bank']);
$supplier_account = mysqli_real_escape_string($con,$_POST['supplier_account']);
$supplier_ifsc = $_POST['supplier_ifsc'];
$created_on = date('Y-m-d H:i:s');

    $query = "INSERT INTO `prj_supplier` (`supplier_name`, `sup_tin_no`,`supplier_contact`, `supplier_altno`, `contact_person`, `supplier_mail`, `supplier_address`, `suplr_pincode`, `supplier_pan`, `supply_details`, `supplier_bank`, `supplier_account`, `supplier_ifsc`, `created_on`, `status`) VALUES ('$supplier_name', '$sup_tin_no','$supplier_contact', '$supplier_altno', '$contact_person', '$supplier_mail', '$supplier_address', '$suplr_pincode', '$supplier_pan', '$supply_details', '$supplier_bank', '$supplier_account', '$supplier_ifsc', '$created_on', '1')";

    $sql = mysqli_query($con , $query);

    if ($sql) {
        $msg="Supplier Details Added Successfully.";
        header( "refresh:3;url=mngSupplier.php" );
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
$supplier_address = mysqli_real_escape_string($con,$_POST['supplier_address']);
$suplr_pincode = mysqli_real_escape_string($con,$_POST['suplr_pincode']);
$supplier_pan = $_POST['supplier_pan'];
$supply_details = $_POST['supply_details'];
$supplier_bank = mysqli_real_escape_string($con,$_POST['supplier_bank']);
$supplier_account = mysqli_real_escape_string($con,$_POST['supplier_account']);
$supplier_ifsc = $_POST['supplier_ifsc'];

    $query = "UPDATE `prj_supplier` SET `supplier_name`='$supplier_name', `sup_tin_no`='$sup_tin_no',`supplier_contact`='$supplier_contact', `supplier_altno`='$supplier_altno', `contact_person`='$contact_person', `supplier_mail`='$supplier_mail', `supplier_address`='$supplier_address', `suplr_pincode`='$suplr_pincode' , `supplier_pan`='$supplier_pan', `supply_details`='$supply_details', `supplier_bank`='$supplier_bank', `supplier_account`='$supplier_account', `supplier_ifsc`='$supplier_ifsc' WHERE `id`=".$id;

    $sql = mysqli_query($con , $query);

    if ($sql) {
        $msg="Supplier Details Updated Successfully.";
        header( "refresh:3;url=mngSupplier.php" );
    }
}
?>

<?php
if(isset($_GET['id'])) // Fetch query w.r.t `id` 
{
$id = $_GET['id'];
$fetch = mysqli_query($con,"SELECT * FROM `prj_supplier` where `id`=".$id);
$row = mysqli_fetch_object($fetch);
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
    var supplier_address = $("#supplier_address").val();
    var supplier_pan = $("#supplier_pan").val();
    // var supplier_bank = $("#supplier_bank").val();
    // var supplier_account = $("#supplier_account").val();
    // var supplier_ifsc = $("#supplier_ifsc").val();

    //sDate = new Date(sdate); // For validating which date is greater than.
    //cDate = new Date(cdate); // For validating which date is greater than.

    // Checking for Blank Fields.

    if( supplier_name ==''){
    $('#supplier_name').css("border","2px solid #ec1313");
    alert("Select Supplier Name");
    $('#supplier_name').focus();
    return false;
    }
    else if( sup_tin_no ==''){
    $('#supplier_name').css("border","1px solid #D3D3D3");

    $('#sup_tin_no').css("border","2px solid #ec1313");
    alert("Enter TIN No");
    $('#sup_tin_no').focus();
    return false;
    }
    else if(isNaN(sup_tin_no.charAt(0))){
      $('#supplier_name').css("border","1px solid #D3D3D3");

        $('#sup_tin_no').css("border","2px solid #ec1313");
        alert("First Two Characters Sholud Be In Numbers.");
        $('#sup_tin_no').focus();
        return false;
}
else if(isNaN(sup_tin_no.charAt(1))){
      $('#supplier_name').css("border","1px solid #D3D3D3");

        $('#sup_tin_no').css("border","2px solid #ec1313");
        alert("First Two Characters Sholud Be In Numbers.");
        $('#sup_tin_no').focus();
        return false;
}
      else if( sup_tin_no.length != 15){
        $('#supplier_name').css("border","1px solid #D3D3D3");

        $('#sup_tin_no').css("border","2px solid #ec1313");
        alert("Maximum 15 Characters Are Allowed");
        $('#sup_tin_no').focus();
        return false;
      }
    else if( supplier_contact ==''){
    $('#supplier_name,#sup_tin_no').css("border","1px solid #D3D3D3");

    $('#supplier_contact').css("border","2px solid #ec1313");
    alert("Enter Contact No");
    $('#supplier_contact').focus();
    return false;
    }
    // else if( supplier_altno ==''){
    // $('#supplier_name,#sup_tin_no,#supplier_contact').css("border","1px solid #D3D3D3");

    // $('#supplier_altno').css("border","2px solid #ec1313");
    // alert("Enter Alternate Contact No");
    // $('#supplier_altno').focus();
    // return false;
    // }
    else if( supplier_mail ==''){
    $('#supplier_name,#sup_tin_no,#supplier_contact').css("border","1px solid #D3D3D3");

    $('#supplier_mail').css("border","2px solid #ec1313");
    alert("Enter Mail ID");
    $('#supplier_mail').focus();
    return false;
    }
    else if( supplier_pan ==''){
    $('#supplier_name,#sup_tin_no,#supplier_contact,#supplier_mail').css("border","1px solid #D3D3D3");

    $('#supplier_pan').css("border","2px solid #ec1313");
    alert("Enter PAN No");
    $('#supplier_pan').focus();
    return false;
    }
    else if( supplier_address ==''){
    $('#supplier_name,#sup_tin_no,#supplier_contact,#supplier_mail,#supplier_pan').css("border","1px solid #D3D3D3");

    $('#supplier_address').css("border","2px solid #ec1313");
    alert("Enter Address");
    $('#supplier_address').focus();
    return false;
    }
    else if( suplr_pincode ==''){
    $('#supplier_name,#sup_tin_no,#supplier_contact,#supplier_mail,#supplier_pan,#supplier_address').css("border","1px solid #D3D3D3");

    $('#suplr_pincode').css("border","2px solid #ec1313");
    alert("Enter Pincode");
    $('#suplr_pincode').focus();
    return false;
    }
    // else if( supplier_bank ==''){
    // $('#supplier_name,#sup_tin_no,#supplier_contact,#supplier_altno,#supplier_mail,#supplier_pan,#supplier_address').css("border","1px solid #D3D3D3");

    // $('#supplier_bank').css("border","2px solid #ec1313");
    // alert("Enter Bank Name");
    // $('#supplier_bank').focus();
    // return false;
    // }
    // else if( supplier_account ==''){
    // $('#supplier_name,#sup_tin_no,#supplier_contact,#supplier_altno,#supplier_mail,#supplier_pan,#supplier_address,#supplier_bank').css("border","1px solid #D3D3D3");

    // $('#supplier_account').css("border","2px solid #ec1313");
    // alert("Enter Account No");
    // $('#supplier_account').focus();
    // return false;
    // }
    // else if( supplier_ifsc ==''){
    // $('#supplier_name,#sup_tin_no,#supplier_contact,#supplier_altno,#supplier_mail,#supplier_pan,#supplier_address,#supplier_bank,#supplier_account').css("border","1px solid #D3D3D3");

    // $('#supplier_ifsc').css("border","2px solid #ec1313");
    // alert("Enter IFSC Code");
    // $('#supplier_ifsc').focus();
    // return false;
    // }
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Supplier Details :"; } else { echo "Supplier Details :" ;} ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <!-- <span style="float:right;">
                    <button onClick='javascript:location.href="mytask.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">MY TASK</button>
                </span> --> 
                
                <span style="float:right;">
                    <button onClick='javascript:location.href="mngsupplier.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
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
                              <label for="supplier_name">Supplier Name</label>
                              <input type="text" class="form-control" name="supplier_name" id="supplier_name" placeholder="Enter Supplier Name" value="<?php if(isset($_GET['id'])){echo $row->supplier_name;} ?>">
                            </div>
                        </div> 
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_tin_no">GSTIN No (if present)</label>
                                <input type="text" class="form-control" name="sup_tin_no" id="sup_tin_no" placeholder="Enter Tin/Srin No" value="<?php if(isset($_GET['id'])){echo $row->sup_tin_no;} ?>">
                            </div>
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="supplier_contact">Mobile No</label>
                                <input type="text" class="form-control" name="supplier_contact" id="supplier_contact" placeholder="Enter Supplier Contact No" value="<?php if(isset($_GET['id'])){echo $row->supplier_contact;} ?>" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group">
                              <label for="supplier_altno">Alternate Contact No</label>
                              <input type="text" class="form-control" name="supplier_altno" id="supplier_altno" placeholder="Enter Supplier Alternate Contact No" value="<?php if(isset($_GET['id'])){echo $row->supplier_altno;} ?>">
                            </div>
                        </div>
                        <div class="col-lg-2">  
                            <div class="form-group">
                              <label for="contact_person">Contact Person</label>
                              <input type="text" class="form-control" name="contact_person" id="contact_person" placeholder="Enter Supplier Contact Person" value="<?php if(isset($_GET['id'])){echo $row->contact_person;} ?>">
                            </div>
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group">
                              <label for="supplier_mail">Mail ID</label>
                              <input type="text" class="form-control" name="supplier_mail" id="supplier_mail" placeholder="Enter Supplier Mail ID" value="<?php if(isset($_GET['id'])){echo $row->supplier_mail;} ?>">
                            </div>
                        </div>
                        <div class="col-lg-2">  
                            <div class="form-group">
                              <label for="supplier_pan">PAN No</label>
                              <input type="text" class="form-control" name="supplier_pan" id="supplier_pan" placeholder="Enter Supplier PAN No" value="<?php if(isset($_GET['id'])){echo $row->supplier_pan;} ?>">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                              <label for="supplier_address">Address</label>
                              <textarea class="form-control" name="supplier_address" id="supplier_address" style="resize: none;" placeholder="Enter Address"><?php if(isset($_GET['id'])){echo $row->supplier_address;} ?></textarea>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="form-group">
                                <label for="suplr_pincode">Pincode</label>
                                <input type="text" name="suplr_pincode" id="suplr_pincode" class="form-control" placeholder="Enter Pincode" value="<?php if(isset($_GET['id'])){echo $row->suplr_pincode;} ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="col-lg-3">
                            <div class="form-group">
                              <label for="supply_details">Supply Details</label>
                              <input type="text" class="form-control" name="supply_details" id="supply_details" placeholder="Enter Supplier Supply Details" value="<?php if(isset($_GET['id'])){echo $row->supply_details;} ?>">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                              <label for="supplier_bank">Bank Name, Branch</label>
                              <input type="text" class="form-control" name="supplier_bank" id="supplier_bank" placeholder="Enter Supplier Bank and Branch Name" value="<?php if(isset($_GET['id'])){echo $row->supplier_bank;} ?>">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                              <label for="supplier_account">Account No</label>
                                <input type="text" class="form-control" name="supplier_account" id="supplier_account" placeholder="Enter Supplier Account No" value="<?php if(isset($_GET['id'])){echo $row->supplier_account;} ?>">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                              <label for="supplier_ifsc">IFSC Code</label>
                                <input type="text" class="form-control" name="supplier_ifsc" id="supplier_ifsc" placeholder="Enter Supplier Account IFSC Code" value="<?php if(isset($_GET['id'])){echo $row->supplier_ifsc;} ?>">
                            </div>
                        </div>
                    </div>
                    
                </fieldset>

                <div class="col-lg-12">
                   <input type="submit" name="<?php if(isset($_GET['id'])){echo "upsuplsbmt";}else{echo "suplsbmt";} ?>" id="suplsbmt"
                   value="<?php if(isset($_GET['id'])){echo "UPDATE";}else{echo "SUBMIT";} ?>" class="btn btn-success mr-2" style="float:right;">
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
        

        <!-- <script>
            $(document).ready(function(){
                //group add limit
                var maxGroup = 10;
                
                //add more fields group
                $(".add").click(function(){
                    if($('body').find('.fieldGroup').length < maxGroup){
                        var fieldHTML = '<div class="col-lg-12 fieldGroup">'+$(".fieldGroupCopy").html()+'</div>';
                        $('body').find('.fieldGroup:last').after(fieldHTML);
                    }else{
                        alert('Maximum '+maxGroup+' groups are allowed.');
                    }
                });
                
                //remove fields group
                $("body").on("click",".remove",function(){ 
                    $(this).parents(".fieldGroup").remove();
                });
            });
        </script> -->

        <script>
            document.querySelector("#duration").addEventListener("click", function() {
              var invoiceDate = document.querySelector("#received_date").value;
              var days = Number(document.querySelector("#duration").value);
              var dueDateElement = document.querySelector("#close_date");

              if (!isNaN(days) && invoiceDate.length) {
                invoiceDate = invoiceDate.split("-");
                invoiceDate = new Date(invoiceDate[0], invoiceDate[1] - 1, invoiceDate[2]);
                invoiceDate.setDate(invoiceDate.getDate() + days);
                dueDateElement.valueAsDate = null;
                dueDateElement.valueAsDate = invoiceDate;
                //console.log(invoiceDate, dueDateElement.value);
              }
            });
        </script>


        <script>
             $(function() 
             { 
                  $( "#datepicker" ).datepicker({
                  changeMonth:true,
                  changeYear:true,
                  yearRange:"-100:+0",
                  dateFormat:"dd MM yy"
                 });
             });
        </script>

<!-- <script>
    $(document).ready(function(){
  $("#addDays").click(function(event){
    event.preventDefault();
  });
});
</script>  -->

    </body>
</html>
