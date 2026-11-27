<?php require_once('../../config.php');
if (session_id() == "") {
  session_start();
}
 ?>

<?php

  if(isset($_POST['cstmrsbmt'])) // Add query

  { 
    $group_type = mysqli_real_escape_string($con, $_POST['group_type']);

    $group_subtype = mysqli_real_escape_string($con, $_POST['group_subtype']);

    $cstmrtype = mysqli_real_escape_string($con, $_POST['cstmrtype']);

    $prmcontact = mysqli_real_escape_string($con, $_POST['prmcontact']);

    $companynm = mysqli_real_escape_string($con, $_POST['companynm']);

    $cusmail = mysqli_real_escape_string($con, $_POST['cusmail']);

    $workph = mysqli_real_escape_string($con, $_POST['workph']);

    $mobileno = mysqli_real_escape_string($con, $_POST['mobileno']);

    $dsgntn = mysqli_real_escape_string($con, $_POST['dsgntn']);

    $dprtmnt = mysqli_real_escape_string($con, $_POST['dprtmnt']);

    $website = mysqli_real_escape_string($con, $_POST['website']);

    $gsttreat = mysqli_real_escape_string($con, $_POST['gsttreat']);

    $gstin = mysqli_real_escape_string($con, $_POST['gstin']);

if($_FILES['gstin_attach']['name']!='') {

    $extq = pathinfo($_FILES['gstin_attach']['name'], PATHINFO_EXTENSION);

    $gstin_attach = time().rand(1000,9999).'.'.$extq;

    $appntupl = move_uploaded_file($_FILES["gstin_attach"]["tmp_name"], '../../master/customer_attach/gst_attach/'.$gstin_attach);

}

else {

    $gstin_attach = '';

}

if($_FILES['pan_attach']['name']!='') {

    $extn = pathinfo($_FILES['pan_attach']['name'], PATHINFO_EXTENSION);

    $pan_attach = time().rand(1000,9999).'.'.$extn;

    $appntupl = move_uploaded_file($_FILES["pan_attach"]["tmp_name"], '../../master/customer_attach/pan_attach/'.$pan_attach);

}

else {

    $pan_attach = '';

}

    $pan = mysqli_real_escape_string($con, $_POST['pan']);

    $supplyplace = mysqli_real_escape_string($con, $_POST['supplyplace']);

    $taxprefer = mysqli_real_escape_string($con, $_POST['taxprefer']);

    if ($taxprefer == "Taxable") {

      $exmrsn = '';

    } 

    else {

      $exmrsn = mysqli_real_escape_string($con, $_POST['exmrsn']);

    }

    $bilattn = mysqli_real_escape_string($con, $_POST['bilattn']);

    $bilcntry = mysqli_real_escape_string($con, $_POST['bilcntry']);

    $biladd = mysqli_real_escape_string($con, $_POST['biladd']);

    $bilcity = mysqli_real_escape_string($con, $_POST['bilcity']);

    $bilstate = mysqli_real_escape_string($con, $_POST['bilstate']);

    $bilzip = mysqli_real_escape_string($con, $_POST['bilzip']);

    $bilphone = mysqli_real_escape_string($con, $_POST['bilphone']);

    $bilfax = mysqli_real_escape_string($con, $_POST['bilfax']);

    $shpattn = mysqli_real_escape_string($con, $_POST['shpattn']);

    $shpcntry = mysqli_real_escape_string($con, $_POST['shpcntry']);

    $shpadd = mysqli_real_escape_string($con, $_POST['shpadd']);

    $shpcity = mysqli_real_escape_string($con, $_POST['shpcity']);

    $shpstate = mysqli_real_escape_string($con, $_POST['shpstate']);

    $shpzip = mysqli_real_escape_string($con, $_POST['shpzip']);

    $shpphone = mysqli_real_escape_string($con, $_POST['shpphone']);

    $shpfax = mysqli_real_escape_string($con, $_POST['shpfax']);

    $created_by = $_SESSION['ERP_SESS_ID'];  

    //$unique_id = date('Ymdhis');
    $unique_id = $_GET['unique_id'];

    $created_on = date('Y-m-d H:i:s');

if($group_subtype == '1'){

    $fetchchk = mysqli_query($con,"SELECT * FROM `prj_supplier` WHERE `sup_tin_no`='$gstin' and gsttreat !='Unregistered Business' and `sup_status`!='2' ");

    $numchk=mysqli_num_rows($fetchchk);

    if($numchk>0)

    {

      $msg="Supplier Details Already Added"; 

    }

    else{

    $query = "INSERT INTO `prj_supplier`(`group_type`, `group_subtype`, `cstmrtype`, `supplier_name`, `supplier_contact`, `supplier_altno`, `contact_person`, `supplier_mail`, `dsgntn`, `dprtmnt`, `website`, `gsttreat`, `sup_tin_no`, `gstin_attach`, `supplier_pan`, `pan_attach`, `supplyplace`, `taxprefer`, `exmrsn`, `bilattn`, `bilcntry`, `supplier_address`, `bilcity`, `bilstate`, `bilphone`, `bilfax`, `suplr_pincode`, `shpattn`, `shpcntry`, `shpadd`, `shpcity`, `shpstate`, `shpzip`, `shpphone`, `shpfax`,`created_by`,`sup_status`,`unique_id`, `created_on`, `status`) VALUES ('$group_type','$group_subtype','$cstmrtype','$companynm','$workph','$mobileno','$prmcontact','$cusmail','$dsgntn','$dprtmnt','$website','$gsttreat','$gstin','$gstin_attach','$pan','$pan_attach','$supplyplace','$taxprefer','$exmrsn','$bilattn','$bilcntry','$biladd','$bilcity','$bilstate','$bilphone','$bilfax','$bilzip','$shpattn','$shpcntry','$shpadd','$shpcity','$shpstate','$shpzip','$shpphone','$shpfax','$created_by','1','$unique_id','$created_on','0')";
  


    $sql = mysqli_query($con , $query);

    $last_id=mysqli_insert_id($con);

    if($sql){


    $oth = count($_POST['other_name']);

    for ($i = 0; $i < $oth; $i++) {
          if ($_POST['other_name'][0] != '') {
            $other_name = $_POST['other_name'][$i];

            if ($_FILES['other_attach']['name'][$i] != '') {

              $exn = pathinfo($_FILES['other_attach']['name'][$i], PATHINFO_EXTENSION);

              $other_attach = time() . rand(1000, 9999) . '.' . $exn;

              $ottupl = move_uploaded_file($_FILES["other_attach"]["tmp_name"][$i], '../../master/customer_attach/other_attach/' . $other_attach);
            } else {
              $other_attach = '';
            }
            $othins = mysqli_query($con, "INSERT INTO `prj_supplier_otherdocs`( `document_name`, `doc_attach`, `unique_id`, `status`) VALUES ('$other_name','$other_attach','$unique_id','1')");
          }
        }

    //require_once('tlgrm_crdtr_notification.php');

   // SupplierAddNotification($con,$last_id);

$msg="Supplier Details Added";


}

  }

  } 

}
?>


<!DOCTYPE html>

<html lang="en">

  <head>

    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1">   

    <title>Add Creditor Details : Suryam Group</title>

    <!-- Bootstrap Core CSS -->

    <link href="../../css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->

    <link href="../../css/startmin.css" rel="stylesheet"> 

    <!-- Custom Fonts -->

    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
   

    <!-- jQuery -->

    <script src="../../js/jquery.min.js"></script>

    <!-- Bootstrap Core JavaScript -->

    <script src="../../js/bootstrap.min.js"></script> 



    <script>
     

    // Form Validation

    $(document).ready(function(){    	

      $("#cstmrsbmt").click(function(){        	

        var group_subtype = $("#group_subtype").val();

        //var salutation = $("#salutation").val();

        var prmcontact = $("#prmcontact").val();

        var companynm = $("#companynm").val();

        var workph = $("#workph").val();

        var website = $("#website").val();

        var gsttreat = $("#gsttreat").val();

        var gstin = $("#gstin").val();

        var gstinval = $("#gstinval").val();

        var pan = $("#pan").val();

        var supplyplace = $("#supplyplace").val();

        var bilattn = $("#bilattn").val();

        var bilcntry = $("#bilcntry").val();

        var biladd = $("#biladd").val();

        var bilcity = $("#bilcity").val();

        var bilstate = $("#bilstate").val();

        var bilzip = $("#bilzip").val();

        var bilphone = $("#bilphone").val();

        var shpattn = $("#shpattn").val();

        var shpcntry = $("#shpcntry").val();

        var shpadd = $("#shpadd").val();

        var shpcity = $("#shpcity").val();

        var shpstate = $("#shpstate").val();

        var shpzip = $("#shpzip").val();

        var shpphone = $("#shpphone").val();

        // Checking for Blank Fields.

        if(group_subtype ==''){

          $('#group_subtype').css("border","2px solid #ec1313");

          alert("Select The Group Sub type For Customer");

          $('#group_subtype').focus();

          return false;

        }

        else if (prmcontact == '') {

          $('#group_subtype,#salutation').css("border","1px solid #D3D3D3");

          $('#prmcontact').css("border","2px solid #ec1313");

          alert("Mention The Primary Contact Name");

          $('#prmcontact').focus();

          return false;

        }

        else if (companynm == '') {

          $('#group_subtype,#salutation, #prmcontact').css("border","1px solid #D3D3D3");

          $('#companynm').css("border","2px solid #ec1313");

          alert("Mention The Company Name");

          $('#companynm').focus();

          return false;

        }

        else if (workph == '') {

          $('#group_subtype,#salutation, #prmcontact, #companynm').css("border","1px solid #D3D3D3");

          $('#workph').css("border","2px solid #ec1313");

          alert("Provide The Work Phone Number");

          $('#workph').focus();

          return false;

        }

        else if (gsttreat == '') {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website').css("border","1px solid #D3D3D3");

          $('#gsttreat').css("border","2px solid #ec1313");

          alert("Select The GST Treatment");

          $('#gsttreat').focus();

          return false;

        }

        else if (gstin == '' && (gsttreat == 'Registered Business - Regular' || gsttreat == 'Registered Business - Composition' || gsttreat == 'Special Economic Zone')) {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website,#gsttreat').css("border","1px solid #D3D3D3");

          $('#gstin').css("border","2px solid #ec1313");

          alert("Please Enter GSTIN");

          $('#gstin').focus();

          return false;

        }        

        else if (pan == '' && (gsttreat == 'Registered Business - Regular' || gsttreat == 'Registered Business - Composition' || gsttreat == 'Special Economic Zone')) {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website,#gsttreat,#gstin').css("border","1px solid #D3D3D3");

          $('#pan').css("border","2px solid #ec1313");

          alert("Please enter pan");

          $('#pan').focus();

          return false;

        }

        else if (supplyplace == '') {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website,#gsttreat,#gstin,#pan').css("border","1px solid #D3D3D3");

          $('.selectized').css("border","2px solid #ec1313");

          alert("Select The supply place");

          $('.selectized').focus();

          return false;

        }

        else if (bilattn == '') {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #supplyplace').css("border","1px solid #D3D3D3");

          $('#bilattn').css("border","2px solid #ec1313");

          alert("Mention The Billing Attention");

          $('#addrs').click();

          $('#bilattn').focus();

          return false;

        }

        else if (bilcntry == '') {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn').css("border","1px solid #D3D3D3");

          $('#bilcntry').css("border","2px solid #ec1313");

          alert("Mention The Billing Country Name");

          $('#bilcntry').focus();

          return false;

        }

        else if (biladd == '') {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry').css("border","1px solid #D3D3D3");

          $('#biladd').css("border","2px solid #ec1313");

          alert("Mention The Billing Address");

          $('#biladd').focus();

          return false;

        }

        else if (bilcity == '') {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd').css("border","1px solid #D3D3D3");

          $('#bilcity').css("border","2px solid #ec1313");

          alert("Mention The Billing City");

          $('#bilcity').focus();

          return false;

        }

        else if (bilstate == '') {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity').css("border","1px solid #D3D3D3");

          $('#bilstate').css("border","2px solid #ec1313");

          alert("Mention The Billing State");

          $('#bilstate').focus();

          return false;

        }

        else if (bilzip == '') {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate').css("border","1px solid #D3D3D3");

          $('#bilzip').css("border","2px solid #ec1313");

          alert("Mention The Billing Zip Code");

          $('#bilzip').focus();

          return false;

        }

        else if (bilphone == '') {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip').css("border","1px solid #D3D3D3");

          $('#bilphone').css("border","2px solid #ec1313");

          alert("Mention The Billing Phone Number");

          $('#bilphone').focus();

          return false;

        }

        else if (shpattn == '') {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone').css("border","1px solid #D3D3D3");

          $('#shpattn').css("border","2px solid #ec1313");

          alert("Mention The Shipping Attention");

          $('#shpattn').focus();

          return false;

        }

        else if (shpcntry == '') {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone, #shpattn').css("border","1px solid #D3D3D3");

          $('#shpcntry').css("border","2px solid #ec1313");

          alert("Mention The Shipping Country");

          $('#shpcntry').focus();

          return false;

        }

        else if (shpadd == '') {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone, #shpattn, #shpcntry').css("border","1px solid #D3D3D3");

          $('#shpadd').css("border","2px solid #ec1313");

          alert("Mention The Shipping Address");

          $('#shpadd').focus();

          return false;

        }

        else if (shpcity == '') {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone, #shpattn, #shpcntry, #shpadd').css("border","1px solid #D3D3D3");

          $('#shpcity').css("border","2px solid #ec1313");

          alert("Mention The Shipping City");

          $('#shpcity').focus();

          return false;

        }

        else if (shpstate == '') {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone, #shpattn, #shpcntry, #shpadd, #shpcity').css("border","1px solid #D3D3D3");

          $('#shpstate').css("border","2px solid #ec1313");

          alert("Mention The Shipping State");

          $('#shpstate').focus();

          return false;

        }

        else if (shpzip == '') {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone, #shpattn, #shpcntry, #shpadd, #shpcity, #shpstate').css("border","1px solid #D3D3D3");

          $('#shpzip').css("border","2px solid #ec1313");

          alert("Mention The Shipping Zip Code");

          $('#shpzip').focus();

          return false;

        }

        else if (shpphone == '') {

          $('#group_subtype,#salutation, #prmcontact, #companynm, #workph, #website, #gsttreat, #opnbal, #bilattn, #bilcntry, #biladd, #bilcity, #bilstate, #bilzip, #bilphone, #shpattn, #shpcntry, #shpadd, #shpcity, #shpstate, #shpzip').css("border","1px solid #D3D3D3");

          $('#shpphone').css("border","2px solid #ec1313");

          alert("Mention The Shipping Phone Number");

          $('#shpphone').focus();

          return false;

        }

        else {

        	return true;

        }

      });

    });

    </script>

    <script type="text/javascript">

      $(document).ready(function(){

        $("input[type='radio']").change(function(){

          if($(this).val()=="Tax Exempt"){

            $("#exmrsn").attr("required",true);

            $("#showReason").show();

          }

          else {

            $("#showReason").hide();

          }

          });

      });

    </script>

<script type="text/javascript">

$(document).ready(function() {

    var max_fields      = 7; //Maximum input boxes allowed

    var wrapper         = $(".input_fields_wrap"); //Fields wrapper

    var add_button      = $(".add_field_button"); //Add button ID   

    var x = 1; //initlal text box count

    var s = 2;

    $(add_button).click(function(e){ //on add input button click

        e.preventDefault();

        if(x < max_fields){ //max input box allowed

            x++; //text box increment

           $(wrapper).append('<div class="col-lg-12" id="append"> <div class="col-lg-3 col-md-5 col-sm-5 col-xs-5">   <div class="form-group">        <input type="text" class="form-control other_name" name="other_name[]" id="other_name'+s+'"  placeholder="Enter Name" autocomplete="off"> </div>   </div><div class="col-lg-3 col-md-5 col-sm-5 col-xs-5"><div class="form-group"> <input type="file" class="form-control" name="other_attach[]" id="other_attach'+s+'" placeholder="Mention GSTIN/UIN" autocomplete="off"></div></div><div class="col-lg-2 col-md-2 col-sm-2 col-xs-2"><button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div> </div>'); //add input box


    }

    });

    s++;

    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text

        e.preventDefault(); 

    $(this).parent('#append').remove(); x--;

    })      

});

</script>

<script type="text/javascript">  

  if(window.history.replaceState){

    history.replaceState(null, null, window.location.href);

  }

</script>

<script>

      function getShipDtls() {

        var bilattn = document.getElementById("bilattn");

        var shpattn = document.getElementById("shpattn");

        var attn = bilattn.value;

        shpattn.value = attn;

        var bilcntry = document.getElementById("bilcntry");

        var shpcntry = document.getElementById("shpcntry");

        var cntry = bilcntry.value;

        shpcntry.value = cntry;

        var biladd = document.getElementById("biladd");

        var shpadd = document.getElementById("shpadd");

        var addrs = biladd.value;

        shpadd.value = addrs;

        var bilcity = document.getElementById("bilcity");

        var shpcity = document.getElementById("shpcity");

        var city = bilcity.value;

        shpcity.value = city;

        var bilstate = document.getElementById("bilstate");

        var shpstate = document.getElementById("shpstate");

        var state = bilstate.value;

        shpstate.value = state;

        var bilzip = document.getElementById("bilzip");

        var shpzip = document.getElementById("shpzip");

        var zip = bilzip.value;

        shpzip.value = zip;

        var bilphone = document.getElementById("bilphone");

        var shpphone = document.getElementById("shpphone");

        var phone = bilphone.value;

        shpphone.value = phone;

        var bilfax = document.getElementById("bilfax");

        var shpfax = document.getElementById("shpfax");

        var fax = bilfax.value;

        shpfax.value = fax;

      }

    </script>
 
  </head> 

  <body>

      <div class="container">

		<div class="row">

          <div class="col-lg-12">

            <h4 class="page-header">Add Creditor Details</h4>

          </div>

          <!-- /.col-lg-12 -->

        </div>

			  <!-- /.row -->

        <div class="row">

        <!-- Body Starts Here -->

				  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>

					<form name="form" method="post" class="forms-sample" enctype="multipart/form-data">

				    <fieldset>

              <legend><h5><b>&nbsp;</b></h5></legend>	

               <div class="row" style="margin-left: 10px;">

                <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">

                  <div class="form-group">

                    <label for="cstmrtype">Type </label><br>

                     <select class="form-control " name="group_type" readonly>

                      <?php

                        $plcqr = mysqli_query($con, "SELECT * FROM `fin_grouping_type` WHERE `status`='1' and id='3'");

                        while ($fthplc = mysqli_fetch_object($plcqr)) {                          

                          echo "<option value='".$fthplc->id."'".$select.">".$fthplc->typenm."</option>";

                        }

                      ?>
                    </select>                   

                  </div>

                </div>

                <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">

                  <div class="form-group">

                    <label for="cstmrtype"> SubType</label><br>

                   <select class="form-control " name="group_subtype" id="group_subtype">

                      

                      <?php

                        $plcqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `undergrp`='Type' and `grptypnm`='3' and id='1' and  `status`='1'");

                        while ($fthplc = mysqli_fetch_object($plcqr)) {                           

                          echo "<option value='".$fthplc->id."'".$select.">".$fthplc->subtypenm."</option>";

                        }

                      ?>

                    </select>

                  </div>

                </div>

              </div>

			  <div class="row" style="margin-left: 10px;">

                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">

                  <div class="form-group">

                    <label for="cstmrtype">Customer Type</label><br>

                    <input type="radio" name="cstmrtype" id="cstmrtype" value="Business" checked> Business &nbsp; &nbsp;

                    <input type="radio" name="cstmrtype" id="cstmrtype" value="Individual"> Individual

                  </div>

                </div>

              </div>

              <div class="row" style="margin-left: 10px;">

                                <div class="col-lg-4 ">

                  <div class="form-group">

                    <label for="prmcontact">Primary Contact</label><br>

                    <div class="row">

                      <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">

                        <input type="text" class="form-control" name="prmcontact" id="prmcontact" placeholder="Name of The Customer" autocomplete="off">

                      </div>    

                    </div>

                  </div>

                </div>

                <div class="col-lg-4">

                  <div class="form-group">

                    <label for="companynm">Company Name</label><br>

                    <input type="text" class="form-control" name="companynm" id="companynm" value="<?php echo $_GET['nm'];?>" placeholder="Name of The Company" autocomplete="off" readonly>

                  </div>

                </div>

                <div class="col-lg-3 ">

                  <div class="form-group">

                    <label for="cusmail">Customer Email</label><br>

                    <input type="email" class="form-control" name="cusmail" id="cusmail" placeholder="Mail ID of The Customer" autocomplete="off">

                  </div>

                </div>

                <div class="col-lg-4 ">

                  <div class="form-group">

                    <label for="cusphone">Customer Phone</label><br>

                    <div class="row">

                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">

                        <input type="text" class="form-control" name="workph" id="workph" placeholder="Work Phone" autocomplete="off">

                      </div>

                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6" style="margin-left: -20px;">

                        <input type="text" class="form-control" name="mobileno" id="mobileno" placeholder="Mobile" autocomplete="off">

                      </div>

                    </div>

                  </div>

                </div>

                <div class="col-lg-2 ">

                  <div class="form-group">

                    <label for="dsgntn">Designation</label><br>

                    <input type="text" class="form-control" name="dsgntn" id="dsgntn" placeholder="Mention Designation" autocomplete="off">

                  </div>

                </div>

                <div class="col-lg-3">

                  <div class="form-group">

                    <label for="dprtmnt">Department</label><br>

                    <input type="text" class="form-control" name="dprtmnt" id="dprtmnt" placeholder="Department Name" autocomplete="off">

                  </div>

                </div>

                <div class="col-lg-3">

                  <div class="form-group">

                    <label for="website">Website</label><br>

                    <input type="text" class="form-control" name="website" id="website" placeholder="www.websitename.com" autocomplete="off">

                  </div>

                </div>

                <div class="col-lg-12" style="margin-top: 10px;">

                  <div class="panel panel-default" style="overflow: auto;">                    

                    <!-- /.panel-heading -->

                    <div class="panel-body">

                      <!-- Nav tabs -->

                      <ul class="nav nav-tabs">

                        <li class="active"><a href="#othrdtls" data-toggle="tab">Other Details</a></li>

                        <li><a href="#address" data-toggle="tab" id="addrs">Address</a></li>                       

                      </ul>

                      <!-- Tab panes -->

                      <div class="tab-content">

                        <div class="tab-pane fade in active" id="othrdtls">

                          <div class="othrcontent" style="margin-top: 10px;">

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

                              <div class="form-group">

                                <label for="gsttreat">GST Treatment</label><br>

                                <select class="form-control" name="gsttreat" id="gsttreat">                                  

                                  <option value="">--- Select ---</option>

                                  <option value="Registered Business - Regular">Registered Business - Regular</option>

                                  <option value="Registered Business - Composition">Registered Business - Composition</option>

                                  <option value="Unregistered Business">Unregistered Business</option>

                                  <option value="Consumer">Consumer</option>

                                  <option value="Overseas">Overseas</option>

                                  <option value="Special Economic Zone">Special Economic Zone</option>

                                  <option value="Deemed Export">Deemed Export</option>

                                </select>

                              </div>

                            </div>

                             <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

                              <div class="form-group">

                                <label for="supplyplace">Place Of Supply</label><br>

                                <select class="form-control selectized" name="supplyplace" id="supplyplace">                                  

                                  <option value="">--- Select ---</option>

                                  <?php

                                    $plcqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");

                                    while ($fthplc = mysqli_fetch_object($plcqr)) {

                                      echo "<option value='".$fthplc->id."'>".$fthplc->sname."</option>";

                                    }

                                  ?>

                                </select>

                              </div>

                            </div>

                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">

                              <div class="form-group">

                                <label for="taxprefer">Tax Preference</label><br>

                                <input type="radio" name="taxprefer" id="taxprefer" value="Taxable" checked> Taxable &nbsp; &nbsp;

                                <input type="radio" name="taxprefer" id="taxprefer" value="Tax Exempt"> Tax Exempt

                              </div>

                            </div>

                            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12" id="showReason" style="display: none;">

                              <div class="form-group">

                                <label for="exmrsn">Exemption Reason</label><br>

                                <input type="text" class="form-control" name="exmrsn" id="exmrsn" placeholder="Reason for Excluding This Contact From GST" autocomplete="off">

                              </div>

                            </div>

                            <div class="clearfix"></div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

                              <div class="form-group">

                                <label for="gstin">GSTIN / UIN</label><br>

                                <input type="text" class="form-control" name="gstin" id="gstin" placeholder="Mention GSTIN/UIN" autocomplete="off">

                                <input type="hidden" name="gstinval" id="gstinval" value="">

                              </div>

                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

                                <label for="gstin_attach">GSTIN Attachment</label><br>

                                <input type="file" class="form-control" name="gstin_attach" id="gstin_attach" value="" placeholder="Mention GSTIN/UIN" autocomplete="off">                                

                              </div>

                            </div>
                            <div class="clearfix"></div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

                              <div class="form-group">

                                <label for="pan">PAN</label><br>

                                <input type="text" class="form-control" name="pan" id="pan" placeholder="Provide PAN" autocomplete="off">

                              </div>

                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">

                              <div class="form-group">

                                <label for="pan_attach">Pan Attachment</label><br>

                                <input type="file" class="form-control" name="pan_attach" id="pan_attach" value="" placeholder="Mention GSTIN/UIN" autocomplete="off">                                 

                              </div>

                            </div>
                            <div class="clearfix"></div>
                            <div class="input_fields_wrap">                             

                            <div  class="col-lg-12">              

                                <div class="clearfix"></div>                               

                                <div class="col-lg-3 col-md-4 col-sm-5 col-xs-5">

                                  <div class="form-group">

                                    <label for="other_name">Other</label><br>

                                    <input type="text" class="form-control" name="other_name[]" id="other_name"  placeholder="Enter Attachment Name" autocomplete="off">

                                  </div>

                                </div>                            

                                <div class="col-lg-3 col-md-4 col-sm-5 col-xs-5">

                                  <div class="form-group">

                                    <label for="other_attach">Other Attachment</label><br>

                                    <input type="file" class="form-control" name="other_attach[]" id="other_attach"  placeholder="Mention GSTIN/UIN" autocomplete="off">
                                  </div>

                                </div>

                                <div class="col-lg-3 col-md-2 col-sm-2 col-xs-2">

                                  <div class="form-group">

                                    <label for="other">&nbsp;</label>

                                    <button type="button" class="btn btn-primary btn-xs add_field_button" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>

                                  </div>

                                </div>                              

                             </div>

                          </div>

                        </div>

                        <div class="tab-pane fade" id="address">

                          <div class="adrs" style="margin-top: 10px;">

                            <div class="row">

                              <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">

                                <h5><strong style="text-decoration: underline;">BILLING ADDRESS</strong></h5>

                                <div class="row">

                                  <div class="col-lg-4">

                                    <label for="bilattn">Attention</label>

                                  </div>

                                  <div class="col-lg-8 form-group">

                                    <input class="form-control" type="text" name="bilattn" id="bilattn" placeholder="Billing Attention" autocomplete="off">

                                  </div>

                                </div>

                                <div class="row">

                                  <div class="col-lg-4">

                                    <label for="bilcntry">Country</label>

                                  </div>

                                  <div class="col-lg-8 form-group">

                                    <select class="form-control" name="bilcntry" id="bilcntry">                                      

                                      <option value="">Select</option>

                                      <option value="India">India</option>

                                      <option value="Myanmar (Burma)">Myanmar (Burma)</option>

                                      <option value="Sri Lanka">Sri Lanka</option>

                                      <option value="Bangladesh">Bangladesh</option>

                                      <option value="Thailand">Thailand</option>

                                      <option value="China">China</option>

                                    </select>

                                  </div>

                                </div>

                                <div class="row">

                                  <div class="col-lg-4">

                                    <label for="biladd">Address</label>

                                  </div>

                                  <div class="col-lg-8 form-group">

                                    <textarea class="form-control" name="biladd" id="biladd" rows="3" placeholder="Billing Address Details" autocomplete="off" style="resize: none;"></textarea>

                                  </div>

                                </div>

                                <div class="row">

                                  <div class="col-lg-4">

                                    <label for="bilcity">City</label>

                                  </div>

                                  <div class="col-lg-8 form-group">

                                    <input class="form-control" type="text" name="bilcity" id="bilcity" placeholder="Name of The City" autocomplete="off">

                                  </div>

                                </div>

                                <div class="row">

                                  <div class="col-lg-4">

                                    <label for="bilstate">State</label>

                                  </div>

                                  <div class="col-lg-8 form-group">

                                    <select class="form-control" name="bilstate" id="bilstate">                                      

                                      <option value="">--Select--</option>

                                      <?php

                                        $sqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");

                                        while ($fthst = mysqli_fetch_object($sqr)) {

                                          echo "<option value='".$fthst->id."'>".$fthst->sname."</option>";

                                        }

                                      ?>

                                    </select>

                                  </div>

                                </div>

                                <div class="row">

                                  <div class="col-lg-4">

                                    <label for="bilzip">Zip Code</label>

                                  </div>

                                  <div class="col-lg-8 form-group">

                                    <input type="text" class="form-control" name="bilzip" id="bilzip" placeholder="Enter ZIP" autocomplete="off">

                                  </div>

                                </div>

                                <div class="row">

                                  <div class="col-lg-4">

                                    <label for="bilphone">Phone</label>

                                  </div>

                                  <div class="col-lg-8 form-group">

                                    <input type="text" class="form-control" name="bilphone" id="bilphone" placeholder="Provide Phone Number" autocomplete="off">

                                  </div>

                                </div>

                                <div class="row">

                                  <div class="col-lg-4">

                                    <label for="bilfax">Fax</label>

                                  </div>

                                  <div class="col-lg-8 form-group">

                                    <input type="text" class="form-control" name="bilfax" id="bilfax" placeholder="Fax Number If Any" autocomplete="off">

                                  </div>

                                </div>

                              </div>

                              <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">

                                <div class="row">

                                  <div class="col-lg-6">

                                    <h5><strong style="text-decoration: underline;">SHIPPING ADDRESS</strong></h5>

                                  </div>

                                  <div class="col-lg-6">

                                    <input type="button" class="btn btn-info" name="copybildtls" id="copybildtls" value="▼ Copy Billing Address" onClick="getShipDtls();">

                                  </div>

                                </div>

                                <div class="row">

                                  <div class="col-lg-4">

                                    <label for="shpattn">Attention</label>

                                  </div>

                                  <div class="col-lg-8 form-group">

                                    <input class="form-control" type="text" name="shpattn" id="shpattn" placeholder="Shipping Attention" autocomplete="off">

                                  </div>

                                </div>

                                <div class="row">

                                  <div class="col-lg-4">

                                    <label for="shpcntry">Country</label>

                                  </div>

                                  <div class="col-lg-8 form-group">

                                    <select class="form-control" name="shpcntry" id="shpcntry">                                      

                                      <option value="">--Select--</option>

                                      <option value="India">India</option>

                                      <option value="Myanmar (Burma)">Myanmar (Burma)</option>

                                      <option value="Sri Lanka">Sri Lanka</option>

                                      <option value="Bangladesh">Bangladesh</option>

                                      <option value="Thailand">Thailand</option>

                                      <option value="China">China</option>

                                    </select>

                                  </div>

                                </div>

                                <div class="row">

                                  <div class="col-lg-4">

                                    <label for="shpadd">Address</label>

                                  </div>

                                  <div class="col-lg-8 form-group">

                                    <textarea class="form-control" name="shpadd" id="shpadd" rows="3" placeholder="Shipping Address Details" autocomplete="off" style="resize: none;"></textarea>

                                  </div>

                                </div>

                                <div class="row">

                                  <div class="col-lg-4">

                                    <label for="shpcity">City</label>

                                  </div>

                                  <div class="col-lg-8 form-group">

                                    <input class="form-control" type="text" name="shpcity" id="shpcity" placeholder="Name of The City" autocomplete="off">

                                  </div>

                                </div>

                                <div class="row">

                                  <div class="col-lg-4">

                                    <label for="shpstate">State</label>

                                  </div>

                                  <div class="col-lg-8 form-group">

                                    <select class="form-control" name="shpstate" id="shpstate">                                      

                                      <option value="">Select</option>

                                      <?php

                                        $sqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `status`='1'");

                                        while ($fthst = mysqli_fetch_object($sqr)) {

                                          echo "<option value='".$fthst->id."'>".$fthst->sname."</option>";

                                        }

                                      ?>

                                    </select>

                                  </div>

                                </div>

                                <div class="row">

                                  <div class="col-lg-4">

                                    <label for="shpzip">Zip Code</label>

                                  </div>

                                  <div class="col-lg-8 form-group">

                                    <input type="text" class="form-control" name="shpzip" id="shpzip" placeholder="Enter ZIP" autocomplete="off">

                                  </div>

                                </div>

                                <div class="row">

                                  <div class="col-lg-4">

                                    <label for="shpphone">Phone</label>

                                  </div>

                                  <div class="col-lg-8 form-group">

                                    <input type="text" class="form-control" name="shpphone" id="shpphone" placeholder="Provide Phone Number" autocomplete="off">

                                  </div>

                                </div>

                                <div class="row">

                                  <div class="col-lg-4">

                                    <label for="shpfax">Fax</label>

                                  </div>

                                  <div class="col-lg-8 form-group">

                                    <input type="text" class="form-control" name="shpfax" id="shpfax" placeholder="Fax Number If Any" autocomplete="off">

                                  </div>

                                </div>

                              </div>

                            </div>

                          </div>

                        </div>                       

                      </div>

                    </div>

                    <!-- /.panel-body -->

                  </div>

                  <!-- /.panel -->

                </div>

                <!-- /.col-lg-6 -->

                <div class="col-lg-12">	

                  <div class="form-group">

    						    <input type="submit" name="cstmrsbmt" id="cstmrsbmt" value="ADD" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">

    				      </div>

                </div>

				      </div>

				    </fieldset> 

					</form>				

				  <p style="padding-top:20px;">&nbsp;</p>							

        <!-- //Body Ends Here -->    	

        </div>

        <!-- /.row -->
</div>
     

   <!--<script type="text/javascript">

  $(document).ready(function () {

      $('#supplyplace').selectize({

          sortField: 'text'

      });

  });
</script>-->

<?php if(isset($msg)) {?>
        <script type="text/javascript">
$(document).ready(function () {
    alert('<?php echo $msg;?>');
   const div =  window.opener.document.getElementById("supl_name");
   div.innerHTML = ('<option value="<?php echo $last_id;?>"><?php echo $companynm;?></option>');
   div.nextElementSibling.remove();
   div.style.display = 'block';
   setTimeout("window.close()",7000);            
   //window.close();
   });
</script>
      <?php } ?>

  </body>

</html>