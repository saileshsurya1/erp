<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once "../../new_header.php"; ?>

<?php
if (isset($_GET['new_id'])) {
   $new_id = $_GET['new_id'];

  $sql_fetch_old = mysqli_query($con, "SELECT * FROM `prj_supplier` x WHERE x.`sup_status` = '1' AND x.`id`=" . $new_id);
    $fetch_old = mysqli_fetch_object($sql_fetch_old);
    $get_old_id=$fetch_old->new_sup_id;
    $get_id=$fetch_old->id;
}
if(isset($_POST['suplsbmt'])) // Add query
{
$supplier_name = mysqli_real_escape_string($con,$_POST['supplier_name']);
$sup_tin_no = trim(mysqli_real_escape_string($con,$_POST['sup_tin_no']));
$supplier_contact = mysqli_real_escape_string($con,$_POST['supplier_contact']);
$supplier_altno = mysqli_real_escape_string($con,$_POST['supplier_altno']);
$contact_person = mysqli_real_escape_string($con,$_POST['contact_person']);
$supplier_mail = implode(",", $_POST['supplier_mail']);
$supplier_pan = trim(mysqli_real_escape_string($con,$_POST['sup_pan_no']));
$supplier_dsgntn = mysqli_real_escape_string($con,$_POST['supplier_dsgntn']);
$supplier_type = mysqli_real_escape_string($con,$_POST['supplier_type']);
$supplier_source = mysqli_real_escape_string($con,$_POST['sup_source']);
$positive_review = mysqli_real_escape_string($con,$_POST['positive_review']);
$negetive_review = mysqli_real_escape_string($con,$_POST['negetive_review']);
$regular_file = mysqli_real_escape_string($con,$_POST['file_reg']);
$legal_matter = mysqli_real_escape_string($con,$_POST['legal_matter']);
//$gst_file_attach = $_FILES['gst_file'];
$bilcntry = mysqli_real_escape_string($con,$_POST['bilcntry']); 
$created_by = $_SESSION['ERP_SESS_ID'];
$created_on = date('Y-m-d H:i:s');
$ipaddress = $_SERVER['REMOTE_ADDR'];
$dtls_msg = mysqli_real_escape_string($con,$_POST['dtls_msg']);
$fetchchk = mysqli_query($con, "SELECT `sup_tin_no`,`supplier_pan` FROM `pur_supplier` WHERE `supplier_pan`='$supplier_pan'  ");
      $numchk = mysqli_num_rows($fetchchk);
    if ($numchk > 0 && $supplier_pan !='') {
      $msg = "Supplier Details Already Added";
      echo '<script type="text/javascript">location.href="mng_supplier.php?msg=' . $msg . '"</script>';
    } else {

 $query = "INSERT INTO `pur_supplier` (`supplier_name`, `sup_tin_no`, `supplier_contact`, `supplier_altno`, `contact_person`, `supplier_mail`, `supplier_pan`, `dsgntn`,`supplier_type`,`supplier_source`,`positive_review`,`negetive_review`,`legal_matter`,`regular_file`,`bilcntry`, `created_on`,`created_by`, `status`) VALUES ('$supplier_name', '$sup_tin_no', '$supplier_contact', '$supplier_altno', '$contact_person', '$supplier_mail', '$supplier_pan', '$supplier_dsgntn','$supplier_type','$supplier_source','$positive_review','$negetive_review','$legal_matter','$regular_file','$bilcntry', '$created_on','$created_by', '1')"; 

    $sql = mysqli_query($con , $query);

    $id = mysqli_insert_id($con);
    if($supplier_pan!=''){
    $check_query = "SELECT id FROM `prj_supplier` WHERE `supplier_pan` = '$supplier_pan' AND `sup_status` = '1'";
   $check_result = mysqli_query($con, $check_query);
   if (mysqli_num_rows($check_result) > 0) {
    // If PAN exists, fetch the ID
    $row = mysqli_fetch_assoc($check_result);
    $new_sup_id = $row['id'];

    // Update pur_supplier with the new_sup_id
    $update_query = "UPDATE `pur_supplier` SET `old_id` = '$new_sup_id' WHERE `supplier_pan` = '$supplier_pan'";
    $update_result = mysqli_query($con, $update_query);
    //$update_id=mysqli_query($con,"UPDATE `prj_supplier` SET `new_sup_id`='$id' WHERE `id`='$new_sup_id'");
    $update_id=mysqli_query($con,"UPDATE `prj_supplier` SET `new_sup_id`='$id' WHERE `supplier_pan` = '$supplier_pan' AND `sup_status` = '1'");
   }
    if (isset($_GET['new_id'])) {
        $new_id = $_GET['new_id'];
    //$update_id=mysqli_query($con,"UPDATE `prj_supplier` SET `new_sup_id`='$id' WHERE `id`='$new_id'");
    $update_query = mysqli_query($con,"UPDATE `prj_supplier` SET `new_sup_id` = '$new_sup_id' WHERE `supplier_pan` = '$supplier_pan' AND `sup_status` = '1'");
    $update_id=mysqli_query($con,"UPDATE `pur_supplier` SET `old_id`='$get_id' WHERE `id`='$id'");
    }}
    if(!empty($_FILES['gst_file']['name'])){
            $ext = pathinfo($_FILES['gst_file']['name'], PATHINFO_EXTENSION);
            $pic_name = time() . rand(1000, 9999) . '.' . $ext;
            $upl = move_uploaded_file($_FILES["gst_file"]["tmp_name"], '../customer_attach/gst_attach/' . $pic_name);
            $attach_qry = mysqli_query($con,"UPDATE `pur_supplier` SET `gst_file_attach` = '$pic_name' WHERE `id` = '$id'");
            
       } 

    
if(!empty($_FILES['zuaba']['name'])){

$attach=$_FILES['zuaba']['name'];
        foreach($attach as $key=>$attachment){

            if($attachment)

            {
            $ext = pathinfo($_FILES['zuaba']['name'][$key], PATHINFO_EXTENSION);

            $pic_name = time() . rand(1000, 9999) . '.' . $ext;

            $attach_qry = mysqli_query($con,"INSERT INTO `prj_supplier_attachment`(`supl_id`,`zuaba_attach`,`created_on`,`status`) VALUES ('$id','$pic_name','$created_on', '1')");

            $upl = move_uploaded_file($_FILES["zuaba"]["tmp_name"][$key], '../customer_attach/other_attach/' . $pic_name);

            }

          }
      }
      if(!empty($_POST['turnover_year'])){
          foreach($_POST['turnover_year'] as $key=>$value){
           if($value){

            $turnover_year = mysqli_real_escape_string($con, $value);

            $turnover_amount = mysqli_real_escape_string($con, $_POST['turnover_amount'][$key]);

            

            $attach_qry = mysqli_query($con,"INSERT INTO `prj_supl_turnover`(`supl_id`,`year`,`amount`) VALUES ('$id','$turnover_year','$turnover_amount')");

            
}
           

        }
    }
if(!empty($_POST['material_name'])){
        $materials = count($_POST['material_name']);
        for($i=0; $i <$materials; $i++) { 

            $material_name = mysqli_real_escape_string($con, $_POST['material_name'][$i]);
            $sub_group_name = mysqli_real_escape_string($con,$_POST['sub_group_name'][$i]);
            $group_name = mysqli_real_escape_string($con,$_POST['group_name'][$i]);
            $sub_category_name = mysqli_real_escape_string($con,$_POST['sub_category_name'][$i]);
            $category_name = mysqli_real_escape_string($con,$_POST['category_name'][$i]);
            $brand_name = mysqli_real_escape_string($con,$_POST['brand_name'][$i]);

               $new_query = "INSERT INTO `pur_supplier_material_info` (`supl_id`,`material_name`, `category_name`, `sub_category_name`, `group_name`, `sub_group_name`,`brand_name`,`created_by`,`created_on`,`status`) VALUES ('$id','$material_name','$category_name','$sub_category_name','$group_name','$sub_group_name','$brand_name','$created_by','$created_on', '1')";

            $new_sql = mysqli_query($con, $new_query);

        }
}
$dtls_qry = mysqli_query($con,"INSERT INTO `pur_supplier_details`(`suplr_id`,`dtls_msg`,`prsn_id`,`created_on`,`status`,`ip_address`,`remark`) VALUES ('$id','$dtls_msg','$created_by','$created_on','1','$ipaddress','Added')");

    if ($sql) {
        $msg="Supplier Details Added Successfully.";
        //header( "refresh:3;url=mng_supplier.php" );
         echo '<script type="text/javascript">location.href="mng_supplier.php?msg=' . $msg . '"</script>';
    }
  }
}
?>

<?php
if(isset($_POST['upsuplsbmt'])) // Add query
{
    $id = $_GET['id'];
$supplier_name = mysqli_real_escape_string($con,$_POST['supplier_name']);
$sup_tin_no = trim(mysqli_real_escape_string($con,$_POST['sup_tin_no']));
$supplier_contact = mysqli_real_escape_string($con,$_POST['supplier_contact']);
$supplier_altno = mysqli_real_escape_string($con,$_POST['supplier_altno']);
$contact_person = mysqli_real_escape_string($con,$_POST['contact_person']);
$supplier_mail = implode(",", $_POST['supplier_mail']);
$sup_pan_no = trim(mysqli_real_escape_string($con,$_POST['sup_pan_no']));
$supplier_dsgntn = mysqli_real_escape_string($con,$_POST['supplier_dsgntn']);
$supplier_type = mysqli_real_escape_string($con,$_POST['supplier_type']);
$supplier_source = mysqli_real_escape_string($con,$_POST['sup_source']);
$positive_review = mysqli_real_escape_string($con,$_POST['positive_review']);
$negetive_review = mysqli_real_escape_string($con,$_POST['negetive_review']);
$regular_file = mysqli_real_escape_string($con,$_POST['file_reg']);
$legal_matter = mysqli_real_escape_string($con,$_POST['legal_matter']);
$gst_file_attach = $_FILES['gst_file'];
$created_by = $_SESSION['ERP_SESS_ID'];
$created_on = date('Y-m-d H:i:s');
$ipaddress = $_SERVER['REMOTE_ADDR'];
$dtls_msg = mysqli_real_escape_string($con,$_POST['dtls_msg']);
$bilcntry = mysqli_real_escape_string($con,$_POST['bilcntry']);
if(!empty($_FILES['gst_file']['name'])){
            $ext = pathinfo($_FILES['gst_file']['name'], PATHINFO_EXTENSION);
            $pic_name = time() . rand(1000, 9999) . '.' . $ext;
            $upl = move_uploaded_file($_FILES["gst_file"]["tmp_name"], '../customer_attach/gst_attach/' . $pic_name);
            $up_qry1 = mysqli_query($con, "UPDATE `pur_supplier` SET  `gst_file_attach` = '$pic_name' WHERE `id`=" . $id);
            
       } 
if(!empty($_FILES['zuaba']['name'])){
       $attach=$_FILES['zuaba']['name'];

        foreach($attach as $key=>$attachment){

            if($attachment)

            {
            $ext = pathinfo($_FILES['zuaba']['name'][$key], PATHINFO_EXTENSION);

            $pic_name = time() . rand(1000, 9999) . '.' . $ext;

            $attach_qry = mysqli_query($con,"INSERT INTO `prj_supplier_attachment`(`supl_id`,`zuaba_attach`,`created_on`,`status`) VALUES ('$id','$pic_name','$created_on', '1')");

            $upl = move_uploaded_file($_FILES["zuaba"]["tmp_name"][$key], '../customer_attach/other_attach/' . $pic_name);

            }

          }
}
if(!empty($_POST['turnover_year'])){
          foreach($_POST['turnover_year'] as $key=>$value){
if($value){
            $turnover_year = mysqli_real_escape_string($con, $value);

            $turnover_amount = mysqli_real_escape_string($con, $_POST['turnover_amount'][$key]);

            

            $attach_qry = mysqli_query($con,"INSERT INTO `prj_supl_turnover`(`supl_id`,`year`,`amount`) VALUES ('$id','$turnover_year','$turnover_amount')");

            
}
           

        }

}

    $query = "UPDATE `pur_supplier` SET `supplier_name`='$supplier_name', `sup_tin_no`='$sup_tin_no',`supplier_contact`='$supplier_contact', `supplier_altno`='$supplier_altno', `contact_person`='$contact_person', `supplier_mail`='$supplier_mail', `supplier_pan` = '$sup_pan_no', `dsgntn`='$supplier_dsgntn',`supplier_type`='$supplier_type',`supplier_source`='$supplier_source',`positive_review`='$positive_review',`negetive_review`='$negetive_review',`legal_matter`='$legal_matter',`regular_file`='$regular_file',`bilcntry`='$bilcntry' WHERE `id`=".$id;

    $sql = mysqli_query($con , $query);

    if(!empty($_POST['material_name'])){

    $materials = count($_POST['material_name']);
        for($i=0; $i <$materials; $i++) { 

            $material_name = mysqli_real_escape_string($con, $_POST['material_name'][$i]);
            $sub_group_name = mysqli_real_escape_string($con,$_POST['sub_group_name'][$i]);
            $group_name = mysqli_real_escape_string($con,$_POST['group_name'][$i]);
            $sub_category_name = mysqli_real_escape_string($con,$_POST['sub_category_name'][$i]);
            $category_name = mysqli_real_escape_string($con,$_POST['category_name'][$i]);
            $brand_name = mysqli_real_escape_string($con,$_POST['brand_name'][$i]);

               $new_query = "INSERT INTO `pur_supplier_material_info` (`supl_id`,`material_name`, `category_name`, `sub_category_name`, `group_name`, `sub_group_name`,`brand_name`,`created_by`,`created_on`,`status`) VALUES ('$id','$material_name','$category_name','$sub_category_name','$group_name','$sub_group_name','$brand_name','$created_by','$created_on', '1')";

            $new_sql = mysqli_query($con, $new_query);

        }
    }
    $dtls_qry = mysqli_query($con,"INSERT INTO `pur_supplier_details`(`suplr_id`,`dtls_msg`,`prsn_id`,`created_on`,`status`,`ip_address`,`remark`) VALUES ('$id','$dtls_msg','$created_by','$created_on','1','$ipaddress','Edited')");

    if ($sql) {
        $msg="Supplier Details Updated Successfully.";
        //header( "refresh:3;url=mng_supplier.php" );
        echo '<script type="text/javascript">location.href="mng_supplier.php?msg=' . $msg . '"</script>';
    }
}

if(isset($_GET['id'])) {
    $id = $_GET['id'];
   $sql_fetch = mysqli_query($con, "SELECT * FROM `pur_supplier` WHERE  `id`=" . $id);
    $fetch = mysqli_fetch_object($sql_fetch); 
}
?>
   
        <title><?php if(isset($_GET['id'])) { echo "Update Supplier Details :"; } else { echo "Supplier Details :" ;} ?> : Suryam Group</title>

        

 <script>
    // Form Validation
    $(document).ready(function(){
        
    $("#suplsbmt").click(function(){
    var bilcntry = $("#bilcntry").val();    
    var supplier_name = $("#supplier_name").val();  
    var sup_tin_no = $("#sup_tin_no").val();  
    var supplier_contact = $("#supplier_contact").val();
    //var supplier_altno = $("#supplier_altno").val();
    var contact_person = $("#contact_person").val();
    var supplier_mail = $("#supplier_mail1").val();
    var validRegex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)*$/;
     var regex_tan = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/;
    var regex = /([A-Z]){5}([0-9]){4}([A-Z]){1}$/;
    var pan = $("#sup_pan_no").val();
    
    /* Function to check if PAN field is not empty
  function isPANNotEmpty() {
    var panValue = document.getElementById("sup_pan_no").value;
    return panValue.trim() !== "";
  }

  // Function to check if TAN field is not empty
  function isTANNotEmpty() {
    var tanValue = document.getElementById("sup_tin_no").value;
    return tanValue.trim() !== "";
  }

  // Function to clear the other field if one field is not empty
  function clearOtherField(fieldId) {
    var otherFieldId = fieldId === "pan" ? "tan" : "pan";
    var otherFieldValue = document.getElementById(otherFieldId).value;

    if (otherFieldValue.trim() !== "") {
      document.getElementById(otherFieldId).value = "";
    }
  }

    // Function to handle input event on PAN field
  function handlePANInput() {
    if (isPANNotEmpty()) {
      clearOtherField("pan");
    }
  }

  // Function to handle input event on TAN field
  function handleTANInput() {
    if (isTANNotEmpty()) {
      clearOtherField("tan");
    }
  }

  // Attach event listeners to input fields
  document.getElementById("sup_pan_no").addEventListener("input", handlePANInput);
  document.getElementById("sup_tin_no").addEventListener("input", handleTANInput);

    */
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
    
     
    
    else if( supplier_contact ==''){
    $('#supplier_name,#contact_person').css("border","1px solid #D3D3D3");

    $('#supplier_contact').css("border","2px solid #ec1313");
    alert("Enter Contact No");
    $('#supplier_contact').focus();
    return false;
    }

    /*else if( isNaN(supplier_contact)){
    $('#supplier_name,#contact_person').css("border","1px solid #D3D3D3");

    $('#supplier_contact').css("border","2px solid #ec1313");
    alert("Contact No Sholud Be In Numbers.");
    $('#supplier_contact').focus();
    return false;
    }*/
    
    else if( bilcntry==''){
    $('#supplier_name,#contact_person,#bilcntry').css("border","1px solid #D3D3D3");

    $('#bilcntry').css("border","2px solid #ec1313");
    alert("Select Billing Country.");
    $('#bilcntry').focus();
    return false;
    }
    
    

   else if( sup_tin_no =='' && bilcntry=='India'){
    $('#supplier_name,#contact_person,#supplier_contact,#bilcntry').css("border","1px solid #D3D3D3");

    $('#sup_tin_no').css("border","2px solid #ec1313");
    alert("Enter TIN No");
    $('#sup_tin_no').focus();
    return false;
    }

  
      else if(!regex_tan.test(sup_tin_no) && bilcntry=='India') {
     $('#supplier_name,#contact_person,#supplier_contact,#bilcntry').css("border","1px solid #D3D3D3");

        $('#sup_tin_no').css("border","2px solid #ec1313");
        //alert("First Two Characters Sholud Be In Numbers.");
         alert("Incorrect GST No");
        $('#sup_tin_no').focus();
        return false;
 }
      else if(pan=='' && bilcntry=='India'){
      $('#supplier_name,#contact_person,#supplier_contact,#sup_tin_no,#bilcntry').css("border","1px solid #D3D3D3");

        $('#sup_pan_no').css("border","2px solid #ec1313");
        alert("Enter PAN No.");
        $('#sup_pan_no').focus();
        return false;
}
else if( !pan=='' && pan.length != 10 && bilcntry=='India'){
        $('#supplier_name,#contact_person,#supplier_contact,#sup_tin_no,#bilcntry').css("border","1px solid #D3D3D3");

        $('#sup_pan_no').css("border","2px solid #ec1313");
        alert("Minimum 10 Characters Are Allowed");
        $('#sup_pan_no').focus();
        return false;
      }
      else if(!regex.test(pan) && bilcntry=='India') {
        $('#supplier_name,#contact_person,#supplier_contact,#sup_tin_no,#bilcntry').css("border","1px solid #D3D3D3");
        $('#sup_pan_no').css("border","2px solid #ec1313");
        alert("Incorrect PAN");
        
        $('#sup_pan_no').focus();
        return false;
      }
      else if( supplier_mail ==''){
    $('#supplier_name,#contact_person,#supplier_contact,#sup_tin_no,#sup_pan_no,#bilcntry').css("border","1px solid #D3D3D3");

    $('#supplier_mail1').css("border","2px solid #ec1313");
    alert("Enter Mail ID");
    $('#supplier_mail1').focus();
    return false;
    }



  else if (!supplier_mail.match(validRegex)) {

    alert("Invalid email address!");

    $('#supplier_mail').focus();

    return false;

  }
      
    
    
    else {
        return true;
    }

    });
    $("#material_name").selectize({
                            sortField: 'text'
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

              var wrapper_2         = $(".addturnoverBox"); //Fields wrapper
              var add_turnover_button      = $("#addBtn1"); //Add button ID

             
              var x = 2;
               var y = 2;
               var z = 2;
              
              $(add_button).click(function(e){ //on add input button click

                  e.preventDefault();

                                             
                            
                              
                              $(wrapper).append('<div class="form-group"><div class="row append"><div class="col-lg-10 col-md-10 col-sm-10"><input type="email" class="form-control" name="supplier_mail[]" placeholder="Enter Customer Mail ID" value=""></div><div class="col-lg-2 col-md-2 col-sm-2"><button id="remvBtn" class="btn btn-danger btn-xs remvBtn" style="margin-top: 3px;">X</button></div></div></div>');

                

                     

                


              });

              $(wrapper).on("click",".remvBtn", function(e){ //user click on remove text

                  e.preventDefault(); 
              $(this).parent().parent('.append').remove(); 

              });


              $(add_mat_button).click(function(e){ //on add input button click

                  e.preventDefault();
                 
                // Assuming `wrapper_1` is defined and `y` is incremented elsewhere
                $(wrapper_1).append(
                    '<tr class="append1">' +
                        '<td><select name="material_name[]" class="form-control" id="material_name' + y + '" data-id="' + y + '" onChange="showhint(this,' + y +');">' +
                            '<option>Select Material</option>' +
                        '</select></td>' +
                        '<td><select name="category_name[]" id="category_name' + y + '" class="form-control" required></select></td>' +
                        '<td><select name="sub_category_name[]" id="sub_category_name' + y + '" class="form-control" required ></select></td>' +
                        '<td><select name="group_name[]" id="group_name' + y + '" class="form-control" required ></select></td>' +
                        '<td><select name="sub_group_name[]" id="sub_group_name' + y + '" class="form-control" required ></select></td>' +
                        '<td><input type="text" name="brand_name[]" class="form-control" id="brand_name' + y + '" required /></td>' +
                        '<td><button id="remvBtn" class="btn btn-danger btn-xs remvTypBtn">X</button></td>' +
                    '</tr>'
                );


                 $.ajax({
                 url: "get_splr_rr.php",                
                 
                success: function(response) { 
                    var resp = $.trim(response);
                   
                        $("#material_name" + x).html(resp);

                        $("#material_name" + x).selectize({
                                               sortField: 'text'
                                           });
                       
                                    
                    x++;     
                    
                }    
                                           
             });

                     

                

                

                y++;
              });

              

              $(wrapper_1).on("click",".remvTypBtn", function(e){ //user click on remove text

                  e.preventDefault(); 
              $(this).parent().parent('.append1').remove(); 

              });

              $(add_turnover_button).click(function(e){ //on add input button click

                  e.preventDefault();

                  

                $(wrapper_2).append('<div class="row append2"><div class="col-lg-12 form-group"><div class="row"><div class="col-lg-10 col-md-10 col-sm-10"><div class="row"><div class="col-lg-6 col-md-6 col-sm-6"><div class="input-group"><input type="text" class="form-control" name="turnover_year[]" id="year'+z+'" value="" oninput="this.value = this.value.replace(/[^0-9.]/g, "").replace(/(\..*?)\..*/g, $1);" /><span class="input-group-addon">Yr</span></div></div><div class="col-lg-6 col-md-6 col-sm-6"><div class="input-group"><span class="input-group-addon"><i class="fa-solid fa-indian-rupee-sign"></i></span><input type="text" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" oninput="this.value = this.value.replace(/[^0-9.]/g, "").replace(/(\..*?)\..*/g, $1);" class="form-control" name="turn_over_amount[]" id="amount'+z+'" value="" /></div></div></div></div><div class="col-lg-1 col-md-1 col-sm-1"><button id="remvBtn" class="btn btn-danger btn-xs remvTypBtn" style="margin-top: 3px;">X</button></div></div></div> </div>');

                     

                z++; 


              });

              $(wrapper_2).on("click",".remvTypBtn", function(e){ //user click on remove text 
                

                  e.preventDefault(); 
              $(this).parent().parent().parent().parent('.append2').remove(); 

              });

          });

</script>

   

            <div id="page-wrapper">
                <section class="top-sec">
                
                    <div class="col-lg-12">
                        <div class="row">
                        <h4 class="alert-success p-3 text-center"><?php if(isset($_GET['id'])){ echo 'Update';}else{echo 'Add';}?> Supplier Details :
                        <span class="pull-right">
                               <a href="../purchase/mng_supplier.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                               </span>
                           </h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                
                <!-- Body Starts Here -->  
                
                
                

                
            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                 
                    
                    <div class="col-lg-12">
                        <h5 class="fw-bolder border-bottom py-2">Supplier Management Form:-</h5> 
                        <div class="row">
                        <div class="col-lg-3">
                            <div class="form-group">
                              <label for="supplier_name">Supplier Type*</label>
                              <select class="form-control select2" name="supplier_type" id="supplier_type"> 
                                        <?php if (isset($_GET['id'])) {
                                            $efq = mysqli_query($con, "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE `parent_name` = 'master-suppliertype' AND `id` = '$fetch->supplier_type'");
                                            if(mysqli_num_rows($efq)>0){
                                                $egq = mysqli_fetch_object($efq);?>
                                            <option value="<?= $egq->id ?>"><?= $egq->mstr_type_name ?></option>
                                       <?php }}
                                            $efq = mysqli_query($con, "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE `parent_name` = 'master-suppliertype'");
                                              while ($egq = mysqli_fetch_object($efq)) {
                                              ?>
                                                  <option value="<?= $egq->id ?>"><?= $egq->mstr_type_name ?></option>
                                        <?php } ?>
                              </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                              <label for="supplier_name">Name of the Supplier*</label>
                              <input type="text" class="form-control" name="supplier_name" id="supplier_name" placeholder="Enter Supplier Name" value="<?php  if (isset($_GET['new_id'])) {echo $fetch_old->supplier_name;} if (isset($_GET['id'])) {echo $fetch->supplier_name;} ?>"  <?php if (isset($_GET['new_id']) || isset($_GET['id'])) echo 'readonly'; ?>  />
                            </div>
                        </div> 

                        <div class="col-lg-3">  
                            <div class="form-group">
                              <label for="contact_person">Name of the Customer*</label>
                              <input type="text" class="form-control" name="contact_person" id="contact_person" placeholder="Enter Customer Name" value="<?php  if (isset($_GET['new_id'])) {echo preg_replace('/\s+/', '',$fetch_old->supplier_contact);} if (isset($_GET['id'])) {echo preg_replace('/\s+/', '',$fetch->supplier_contact);}?>"  <?php if (isset($_GET['new_id']) || isset($_GET['id'])) echo 'readonly'; ?> />
                            </div>
                        </div>                        

                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="supplier_contact">Customer Contact No.*</label>
                                <input type="text" class="form-control" name="supplier_contact" id="supplier_contact" placeholder="Enter Customer Contact No" value="<?php  if (isset($_GET['new_id'])) {echo $fetch_old->supplier_contact;} if (isset($_GET['id'])) {echo $fetch->supplier_contact;}?>" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"  <?php if (isset($_GET['new_id']) || isset($_GET['id'])) echo 'readonly'; ?> >
                            </div>
                        </div>

                        <div class="col-lg-3">  
                            <div class="form-group">
                              <label for="supplier_altno">Alternate Contact No</label>
                              <input type="text" class="form-control" name="supplier_altno" id="supplier_altno" placeholder="Enter Customer Alternate Contact No" value="<?php  if (isset($_GET['new_id'])) {echo $fetch_old->supplier_altno;} if (isset($_GET['id'])) {echo $fetch->supplier_altno;}?>" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"  <?php if (isset($_GET['new_id']) || isset($_GET['id'])) echo 'readonly'; ?>  />
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                  <label for="supplier_dsgntn">Designation</label>
                                  <input type="text" class="form-control" name="supplier_dsgntn" id="supplier_dsgntn" placeholder="Enter Designation" value="<?php  if (isset($_GET['new_id'])) {echo $fetch_old->dsgntn;} if (isset($_GET['id'])) {echo $fetch->dsgntn;}?>"  <?php if (isset($_GET['new_id']) || isset($_GET['id'])) echo 'readonly'; ?> />
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                      <div class="form-group">
                                    <label for="bilcntry">Country</label>
                                 
                                  
                                    <select class="form-control" name="bilcntry" id="bilcntry">
                                      <?php
                                      if (isset($_GET['id'])) {
                                        echo "<option value='" . $fetch->bilcntry . "'>" . $fetch->bilcntry . "</option>";
                                      }
                                      ?>
                                      <option value="">Select</option>
                                      <option value="India">India</option>
                                      <option value="Myanmar (Burma)">Myanmar (Burma)</option>
                                      <option value="Sri Lanka">Sri Lanka</option>
                                      <option value="Bangladesh">Bangladesh</option>
                                      <option value="Thailand">Thailand</option>
                                      <option value="China">China</option>
                                      <option value="UK">UK</option>
                                      <option value="Singapore">Singapore</option>
                                      <option value="South Korea">South Korea</option>
                                    </select>
                                </div>
                            </div>

                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_tin_no">GST No*</label>
                                <input type="text" class="form-control" name="sup_tin_no" id="sup_tin_no" placeholder="Enter Tin/Srin No" value="<?php  if (isset($_GET['new_id'])) {echo $fetch_old->sup_tin_no;}if (isset($_GET['id'])) {echo $fetch->sup_tin_no;} ?>"  <?php if (isset($_GET['new_id']) || isset($_GET['id'])) echo 'readonly'; ?> />
                            </div>
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">PAN No*</label>
                                <input type="text" class="form-control" name="sup_pan_no" id="sup_pan_no" placeholder="Enter PAN No" value="<?php  if (isset($_GET['new_id'])) {echo $fetch_old->supplier_pan;}if (isset($_GET['id'])) {echo $fetch->supplier_pan;} ?>"  <?php if (isset($_GET['new_id']) || isset($_GET['id'])) echo 'readonly'; ?> />
                            </div>
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">Source of the Supplier</label>
                                <select class="form-control select2" name="sup_source" id="sup_source">
                                    <?php if (isset($_GET['id'])) {
                                            $efq = mysqli_query($con, "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE `parent_name` = 'master-sourceofsupplier' AND `id` = '$fetch->supplier_source'");
                                            if(mysqli_num_rows($efq)>0){
                                            $egq = mysqli_fetch_object($efq);
                                            ?>
                                            <option value="<?= $egq->id ?>"><?= $egq->mstr_type_name ?></option>
                                       <?php }}
                                        $efqs = mysqli_query($con, "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE `parent_name` ='master-sourceofsupplier'");
                                              while ($egqs = mysqli_fetch_object($efqs)) {
                                              ?>
                                                  <option value="<?= $egqs->id ?>"><?= $egqs->mstr_type_name ?></option>
                                        <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">Review</label>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <div class="input-group">
                                                    <input type="text" class="form-control" name="positive_review" id="positive_review" value="<?php if (isset($_GET['id'])) {echo $fetch->positive_review;}?>" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"  <?php //if (isset($_GET['new_id']) || isset($_GET['id'])) echo 'readonly'; ?> />
                                                    <span class="input-group-addon">+VE</span>
                                                </div>
                                        
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="negetive_review" id="negetive_review" value="<?php if (isset($_GET['id'])) {echo $fetch->negetive_review;}?>" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"  <?php //if (isset($_GET['new_id']) || isset($_GET['id'])) echo 'readonly'; ?> />
                                            <span class="input-group-addon">-VE</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">Legal Matter with the Supplier</label>
                                <textarea class="form-control" name="legal_matter" placeholder="Enter Details"><?php if (isset($_GET['id'])) {echo $fetch->legal_matter;}?></textarea>
                            </div> 
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">Zuaba Corp Attachments</label>
                                <?php if (isset($_GET['id'])) {
                                    $efqs = mysqli_query($con, "SELECT `zuaba_attach` FROM `prj_supplier_attachment` WHERE `supl_id` ='$fetch->id'");
                                              while ($egqs = mysqli_fetch_object($efqs)) {?>
                                    <a href="../customer_attach/other_attach/<?php echo $egqs->zuaba_attach;?>"><?php echo $egqs->zuaba_attach;?></a>
                                <?php }}?>
                                <input type="file" class="form-control" name="zuaba[]" multiple />
                            </div> 
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">GST Filing Status Attachment</label>
                                <?php if (isset($_GET['id'])) {?>
                                    <a href="../customer_attach/gst_attach/<?php echo $fetch->gst_file_attach;?>"><?php echo $fetch->gst_file_attach;?></a>
                                <?php }?>
                                <input type="file" class="form-control" name="gst_file" />
                            </div> 
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">Filing Regular</label>
                                <fieldset class="form-group">
                                   <div class="checkbox-inline p-0">
                                      <label class="form-check-label">
                                      <input type="radio" class="form-check-input" name="file_reg" value="1" <?php if (isset($_GET['id'])) {if($fetch->regular_file=='1'){echo 'checked';}}?>> Yes
                                      </label>
                                   </div>
                                   <div class="checkbox-inline p-0">
                                      <label class="form-check-label">
                                      <input type="radio" class="form-check-input" name="file_reg" value="0" <?php if (isset($_GET['id'])) {if($fetch->regular_file=='0'){echo 'checked';}}?>> No
                                      </label>
                                   </div>
                                   
                                </fieldset>
                            </div> 
                        </div>
                         
                        <div class="addturnoverBox col-lg-3" >                        
                            <div class="col-lg-12"> 
                                <div class="row">
                                <div class="form-group"> 
                                    <label for="sup_pan_no">Financial Status of Supplier (Turnover)</label>
                                    <div class="row"> 
                                    
                                    
                                        <?php 
                                            $efqs = mysqli_query($con, "SELECT `year`,`amount` FROM `prj_supl_turnover` WHERE `supl_id` ='$fetch->id'");
                                            if(mysqli_num_rows($efqs)>0){?>
                                            <div class="col-lg-10 col-md-10 col-sm-10">
                                                 <?php     while ($egqs = mysqli_fetch_object($efqs)) {?>
                                                        <div class="row form-group">
                                                            <div class="col-lg-6 col-md-6 col-sm-6">
                                                                <div class="input-group">
                                                                            <input type="text" class="form-control" value="<?php echo $egqs->year;?>" readonly/>
                                                                            <span class="input-group-addon">Yr</span>
                                                                        </div>
                                                                
                                                            </div>
                                                            <div class="col-lg-6 col-md-6 col-sm-6">
                                                                <div class="input-group">
                                                                    <span class="input-group-addon"><i class="fa-solid fa-indian-rupee-sign"></i></span>
                                                                    <input type="text" class="form-control" value="<?php echo $egqs->amount;?>" readonly />
                                                                    
                                                                </div>
                                                            </div>
                                                        </div></div><?php }?><div class="col-lg-2 col-md-2 col-sm-2"><button id="addBtn1" class="btn btn-primary btn-xs">+</button></div>
                                            <?php }else{?>
                                            <div class="col-lg-10 col-md-10 col-sm-10">
                                        <div class="row">
                                        <div class="col-lg-6 col-md-6 col-sm-6">
                                            <div class="input-group">
                                                        <input type="text" class="form-control" name="turnover_year[]" id="turnoveryear1" value="" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" />
                                                        <span class="input-group-addon">Yr</span>
                                                    </div>
                                            
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6">
                                            <div class="input-group">
                                                <span class="input-group-addon"><i class="fa-solid fa-indian-rupee-sign"></i></span>
                                                <input type="text" class="form-control" onchange="(function(el){el.value=parseFloat(el.value).toFixed(2);})(this)" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" name="turnover_amount[]" id="turnover_amount" value="" />
                                                
                                            </div>
                                        </div>
                                    </div></div>
                                    <div class="col-lg-2 col-md-2 col-sm-2"><button id="addBtn1" class="btn btn-primary btn-xs">+</button></div><?php }?>
                                    
                                </div>
                                </div>
                            </div>
                        </div>
                        </div> 
                        <div class="col-lg-3" style="clear:both;">
                            <div class="form-group">
                             <label for="msg">Message*</label>
                        <textarea name="dtls_msg" name="dtls_msg" class="form-control" required></textarea>
                        </div>
                        </div>
                    <div class="addMailBox col-lg-3">
                         <div class="col-lg-12">
                            <div class="row">                            
                            <div class="form-group">
                              <label for="supplier_mail">Customer Email ID*</label>
                              <?php $emailIds = explode(',',$fetch->supplier_mail);if (isset($_GET['id']) && count($emailIds) > 0) {?>
                                <div class="row form-group">
                                    <div class="col-lg-10 col-md-10 col-sm-10">
                                 <?php   $emailIds = explode(',',$fetch->supplier_mail);
                                    foreach($emailIds as $value){if($value){?>
                                    
                                     <input type="email" class="form-control" name="supplier_mail[]" id="supplier_mail1" placeholder="Enter Customer Mail ID" value="<?php echo $value;?>"  <?php if (isset($_GET['new_id']) || isset($_GET['id'])) echo 'readonly'; ?> />
                                 
                                <?php }}?></div><div class="col-lg-2 col-md-2 col-sm-2"><button id="addBtn" class="btn btn-primary btn-xs">+</button></div></div><?php }else{?>
                              <div class="row">
                                <div class="col-lg-10 col-md-10 col-sm-10">
                              <input type="email" class="form-control" name="supplier_mail[]" id="supplier_mail1" placeholder="Enter Customer Mail ID" value="">
                            </div>
                                                    
                          <div class="col-lg-2 col-md-2 col-sm-2"><button id="addBtn" class="btn btn-primary btn-xs">+</button></div> </div> 
                          <?php }?>
                    </div> 
                        </div>
                        </div>
                        </div>            
                    
                    <h5 class="fw-bolder border-bottom py-2" style="clear: both;">Deals with the Material Type*</h5> 
                    
                    
                        <div class="table-responsive" style="overflow: visible;">
                         <table class="table table-striped table-bordered table-hover">
                             <thead>
                                 <tr>
                                     <th>Material Name</th>
                                     <th>Category</th>
                                     <th>Sub Category</th>
                                     <th>Group</th>
                                     <th>Sub Group</th>
                                     <th>Brand</th>
                                     <th><button id="addMatBtn" class="btn btn-primary btn-xs">+</button></th>
                                 </tr>
                             </thead>
                             <tbody class="addType">
                                <?php if (isset($_GET['id'])) {
                                    $new2 = mysqli_query($con, "SELECT x.*, y.`material_name` as matnm, a.`name` as catName, b.`name` as subCatName, c.`name` as grpName, d.`name` as subGrpName FROM `pur_supplier_material_info` x, `prj_material` y, `prj_category` a, `prj_subcategory` b, `prj_group` c, `prj_subgroup` d WHERE a.`id` = x.`category_name` AND b.`id` = x.`sub_category_name` AND c.`id` =x.`group_name` AND d.`id` = x.`sub_group_name` AND x.`supl_id` = $fetch->id AND x.`status`='1' AND x.`material_name` = y.`id`");
                                if(mysqli_num_rows($new2)>0){
                                            $i = 1;
                              while ($fetchmX1 = mysqli_fetch_object($new2)) {?>
                                <tr>
                            <td>
                            
                              <select  class="form-control" readonly >
                                                
                                                      
                        <option value="<?php echo $fetchmX1->matid;?>"><?php echo $fetchmX1->matnm;?></option>
                                           </select>
                              
                           
                          </td> 
                          <td>
                            
                              
                              <input type="text" class="form-control" value="<?php echo $fetchmX1->catName;?>" readonly />
                              
                            
                          </td>
                          <td>
                           
                              
                              <input type="text"  class="form-control" value="<?php echo $fetchmX1->subCatName;?>" readonly />
                              
                            
                          </td> 
                          <td>
                           
                              <input type="text"  class="form-control" value="<?php echo $fetchmX1->grpName;?>" readonly />
                              
                            
                          </td>
                          <td>
                            
                              <input type="text"  class="form-control" value="<?php echo $fetchmX1->subGrpName;?>" readonly />
                              
                            
                          </td>
                          <td>
                            
                              
                              <input type="text"  class="form-control" value="<?php echo $fetchmX1->brand_name;?>" readonly/>
                              
                            
                          </td>                         
                          <td></td></tr>
                              <?php }}} else{?>
                                <tr>
                            <td>
                            
                              <select name="material_name[]" class="form-control" id="material_name" onchange="showhint(this);">
                                                <option>Select Material</option>
                                            <?php $sqll = "SELECT  DISTINCT(`material_name`)as `mtrl_nm`,`id`  FROM `prj_material` WHERE `status` ='1'";

        $ress = mysqli_query($con, $sqll);

                    while($roww = mysqli_fetch_object($ress)) { ?>           
                        <option value="<?php echo $roww->id;?>"><?php echo $roww->mtrl_nm;?></option>
                     <?php }?>                       </select>
                              
                           
                          </td> 
                          
                          <td>
                            
                            
                            
                             
                                <select name="category_name[]" id="category_name" class="form-control" required>
                                    <option value="">---------------</option>
                                </select>
                           
                     
                            
                          </td>
                          <td>
                           
                              <select name="sub_category_name[]" id="sub_category_name" class="form-control" required>
                                    <option value="">---------------</option>
                                </select>
                             
                              
                            
                          </td> 
                          <td>
                           
                            <select name="group_name[]" id="group_name" class="form-control" required>
                                    <option value="">---------------</option>
                                </select>
                             
                              
                            
                          </td>
                          <td>
                            <select name="sub_group_name[]" id="sub_group_name" class="form-control" required>
                                    <option value="">---------------</option>
                                </select>
                             
                        
                              
                            
                          </td>
                          <td>
                            
                              
                              <input type="text" name="brand_name[]" class="form-control" id="brand_name" />
                              
                            
                          </td><td></td>                         
                          </tr><?php }?></tbody> </table></div>                     
                    </div> 
                

                <div class="col-lg-12">
                   <input type="submit" <?php if (isset($_GET['id'])) {?>name="upsuplsbmt" <?php }else{?> name="suplsbmt"<?php }?>  id="suplsbmt"
                   value="SUBMIT" class="btn btn-success mr-2" style="float:right;">
                </div>                              
            </form>

                
                            
                 <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </section>
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../new_footer.php'); ?>
        <script>
                                 $(document).ready(function() {
                                      
                                 
                                     $("#material_name").change(function() { //alert("HELLO");
                                 
                                     var mtrl = $(this).val();
                                 
                                     if(mtrl != "") {
                                 
                                       $.ajax({
                                 
                                         url:"get_splr_rr.php",
                                 
                                         data:{mtrlId:mtrl},                    
                                 
                                         type:'POST',                    
                         
                                   success: function(response) {
                                            var resp = JSON.parse(response);
                                        
                                            // Helper function to populate a select element with value and text
                                            function populateSelect(elementId, data) {
                                                var selectElement = $("#" + elementId);
                                                
                                                // Clear existing options
                                                selectElement.empty();
                                                
                                                // Create and append a new option with id and name
                                                var option = new Option(data.name, data.id);
                                                selectElement.append(option);
                                                if(data.id!=''){
                                                    selectElement.attr('readonly','true');
                                                }
                                            }
                                        
                                            // Populate the category select box with the id as value and name as text
                                            populateSelect("category_name", resp['category']);
                                            populateSelect("sub_category_name", resp['sub_category']);
                                            populateSelect("group_name", resp['group']);
                                            populateSelect("sub_group_name", resp['sub_group']);
                                               
                                        },

                                 
                                       });
                                 
                                     }
                                 
                                 
                                 
                                 });
                                 
                                 
                                 
                                 });

                                 function showhint(str, n) {
                                     

    var data=[];
     $('.item').each(function () {

        var mid=$(this).data('value');

       data.push(mid);

       });                                 
                                     

    

    

    var sttr=str.value;

    var chckvl= findValueInArray(sttr,data);
    

    if(chckvl>1)

    { 

      $('#material_name'+n).siblings().css("border","2px solid #ec1313");

      alert('Duplicate value found! Please select another value.');

     $('#material_name'+n).closest('tr').remove();

   

      $('#material_name'+n).siblings().focus();

      return false;

      

    }

    else{

      //$('#material_name'+n).siblings().css("border","1px solid #D3D3D3");

     // return true;
    

    



  
                                // Get the material value based on the dynamic element ID
                                var mtrl = $("#material_name" + n).val();
                            
                                
                                $.ajax({
                                    url: "get_splr_rr.php",
                                    data: { mtrlId: mtrl },
                                    type: 'POST',
                                    
                                    success: function(response) {
                                      
                                            var resp = JSON.parse(response);
                            
                                            // Helper function to populate a select element
                                            function populateSelect(elementId, data) {
                                                var selectElement = $("#" + elementId + n);
                            
                                                // Clear any existing options
                                                selectElement.empty();
                            
                            
                                                 var option = new Option(data.name, data.id);
                                                selectElement.append(option);
                                                if(data.id!=''){
                                                selectElement.attr('readonly','true');
                                                }
                                                
                                            }
                                            
                                           populateSelect("category_name", resp['category']);
                                            populateSelect("sub_category_name", resp['sub_category']);
                                            populateSelect("group_name", resp['group']);
                                            populateSelect("sub_group_name", resp['sub_group']);
                            
                                           
                                    },
                            
                                   
                                });
    } 
                            }
function findValueInArray(value,arr){

  var result = 0;

 

  for(var i=0; i<arr.length; i++){

    var name = arr[i];

    if(name == value){

      result =result+1;

      //break;

    }

  }



  return result;

}

                              </script>