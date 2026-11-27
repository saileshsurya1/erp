<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once "../../new_header.php"; ?>

<?php
if (isset($_GET['new_id'])) {
   $new_id = $_GET['new_id'];
}
if (isset($_GET['new_id'])) {
  $sql_fetch_old = mysqli_query($con, "SELECT * FROM `prj_supplier` x WHERE  x.`id`=" . $new_id);
    $fetch_old = mysqli_fetch_object($sql_fetch_old);
    $get_old_id=$fetch_old->new_sup_id;
}
if(isset($_POST['suplsbmt'])) // Add query
{
$supplier_name = mysqli_real_escape_string($con,$_POST['supplier_name']);
$sup_tin_no = mysqli_real_escape_string($con,$_POST['sup_tin_no']);
$supplier_contact = mysqli_real_escape_string($con,$_POST['supplier_contact']);
$supplier_altno = mysqli_real_escape_string($con,$_POST['supplier_altno']);
$contact_person = mysqli_real_escape_string($con,$_POST['contact_person']);
$supplier_mail = implode(",", $_POST['supplier_mail']);
$supplier_pan = mysqli_real_escape_string($con,$_POST['supplier_pan']);
$supplier_dsgntn = mysqli_real_escape_string($con,$_POST['supplier_dsgntn']);
$created_on = date('Y-m-d H:i:s');

    $query = "INSERT INTO `pur_supplier` (`supplier_name`, `sup_tin_no`, `supplier_contact`, `supplier_altno`, `contact_person`, `supplier_mail`, `supplier_pan`, `dsgntn`, `created_on`, `status`) VALUES ('$supplier_name', '$sup_tin_no', '$supplier_contact', '$supplier_altno', '$contact_person', '$supplier_mail', '$sup_pan_no', '$supplier_dsgntn', '$created_on', '1')"; 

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
$sup_pan_no = mysqli_real_escape_string($con,$_POST['sup_pan_no']);
$supplier_dsgntn = mysqli_real_escape_string($con,$_POST['supplier_dsgntn']);


    $query = "UPDATE `pur_supplier` SET `supplier_name`='$supplier_name', `sup_tin_no`='$sup_tin_no',`supplier_contact`='$supplier_contact', `supplier_altno`='$supplier_altno', `contact_person`='$contact_person', `supplier_mail`='$supplier_mail', `supplier_pan` = '$sup_pan_no', `dsgntn`='$supplier_dsgntn' WHERE `id`=".$id;

    $sql = mysqli_query($con , $query);

    if ($sql) {
        $msg="Supplier Details Updated Successfully.";
        header( "refresh:3;url=mng_supplier.php" );
    }
}
?>





       
        <title><?php if(isset($_GET['id'])) { echo "Update Supplier Details :"; } else { echo "Supplier Details :" ;} ?> : Suryam Group</title>

        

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

   

            <div id="page-wrapper">
                <section class="top-sec">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="alert-success p-3 text-center">Supplier Details :
                        <span class="pull-right">
                               <a href="mng_supplier.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                               </span>
                           </h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                
                
                

                <?php 
                    if(isset($msg)) { echo '<strong class="text-success p-3">'.$msg.'</strong>'; }
                ?>
            <form name="form" method="post" class="forms-sample">
                 <h5 class="fw-bolder border-bottom p-2">Supplier Management Form:-</h5> 
                    
                    <div class="col-lg-12">
                        <div class="col-lg-3">
                            <div class="form-group">
                              <label for="supplier_name">Name of the Supplier*</label>
                              <input type="text" class="form-control" name="supplier_name" id="supplier_name" placeholder="Enter Supplier Name" value="<?php  if (isset($_GET['new_id'])) {echo $fetch_old->supplier_name;} ?>">
                            </div>
                        </div> 

                        <div class="col-lg-3">  
                            <div class="form-group">
                              <label for="contact_person">Name of the Customer*</label>
                              <input type="text" class="form-control" name="contact_person" id="contact_person" placeholder="Enter Customer Name" value="<?php  if (isset($_GET['new_id'])) {echo $fetch_old->contact_person;} ?>">
                            </div>
                        </div>                        

                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="supplier_contact">Customer Contact No.*</label>
                                <input type="text" class="form-control" name="supplier_contact" id="supplier_contact" placeholder="Enter Customer Contact No" value="<?php  if (isset($_GET['new_id'])) {echo $fetch_old->supplier_contact;} ?>">
                            </div>
                        </div>

                        <div class="col-lg-3">  
                            <div class="form-group">
                              <label for="supplier_altno">Alternate Contact No</label>
                              <input type="text" class="form-control" name="supplier_altno" id="supplier_altno" placeholder="Enter Customer Alternate Contact No" value="<?php  if (isset($_GET['new_id'])) {echo $fetch_old->supplier_altno;} ?>">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                  <label for="supplier_dsgntn">Designation</label>
                                  <input type="text" class="form-control" name="supplier_dsgntn" id="supplier_dsgntn" placeholder="Enter Designation" value="<?php  if (isset($_GET['new_id'])) {echo $fetch_old->dsgntn;} ?>">
                            </div>
                        </div> 

                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_tin_no">GST No (Optional)</label>
                                <input type="text" class="form-control" name="sup_tin_no" id="sup_tin_no" placeholder="Enter Tin/Srin No" value="<?php  if (isset($_GET['new_id'])) {echo $fetch_old->sup_tin_no;} ?>">
                            </div>
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">PAN No (Optional)</label>
                                <input type="text" class="form-control" name="sup_pan_no" id="sup_pan_no" placeholder="Enter PAN No" value="<?php  if (isset($_GET['new_id'])) {echo $fetch_old->supplier_pan;} ?>">
                            </div>
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">Supplier Type</label>
                                 <select class="form-control" name="supplier_type" id="supplier_type">  
                                 <option value=''>--Select Supplier Type--</option>
                                 <?php
                                              $efq = mysqli_query($con, "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE parent_name='master-suppliertype'");
                                              while ($egq = mysqli_fetch_object($efq)) {
                                              ?>
                                                  <option value="<?= $egq->id ?>"><?= $egq->mstr_type_name ?></option>
                                              <?php } ?>
                              </select>
                            </div>
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">Source of Supplier</label>
                                <select class="form-control" name="sup_source" id="sup_source">
                                   <option value=''>--Select Source of the Supplier--</option>
                                 <?php
                                              $efqs = mysqli_query($con, "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE parent_name='master-sourceofsupplier'");
                                              while ($egqs = mysqli_fetch_object($efqs)) {
                                              ?>
                                                  <option value="<?= $egqs->id ?>"><?= $egqs->mstr_type_name ?></option>
                                              <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">Howmany Review</label>
                                <div class="row">
                            <div class="col-lg-6">
                            <div class="form-group">
                              <label for="type">+ve</label>
                              <input type="text" name="material_type" class="form-control" id="material_type" />
                                                
                              
                            </div>
                          </div>
                          <div class="col-lg-6">
                            <div class="form-group">
                              <label for="type">-ve</label>
                              <input type="text" name="material_type" class="form-control" id="material_type" />
                                               
                              
                            </div>
                          </div>
                          </div>
                            </div>
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">Legal Matter with that Supplier</label>
                                <textarea class="form-control" name="sup_pan_no" id="sup_pan_no">
                                    
                                </textarea>
                            </div>
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">Financial Study of Supplier (Year Wise Turnover)</label>
                                <div class="row">
                            <div class="col-lg-6">
                            <div class="form-group">
                              <label for="type">Year</label>
                              <input type="text" name="material_type" class="form-control" id="material_type" />
                                                
                              
                            </div>
                          </div>
                          <div class="col-lg-6">
                            <div class="form-group">
                              <label for="type">Amount</label>
                              <input type="text" name="material_type" class="form-control" id="material_type" />
                                               
                              
                            </div>
                          </div>
                          </div>
                            </div>
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">Zauba Attachment</label>
                                <input type="file" class="form-control" name="sup_pan_no" id="sup_pan_no" multiple />
                                    
                                </textarea>
                            </div>
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">GST Filling Study Attachment</label>
                                <input type="file" class="form-control" name="sup_pan_no" id="sup_pan_no" />
                                    
                                </textarea>
                            </div>
                        </div>
                        <div class="col-lg-3">  
                            <div class="form-group"> 
                                <label for="sup_pan_no">Filling Regular</label>
                                
                                    
                                </textarea>
                            </div>
                        </div>
                    </div>
                    <div class="addMailBox">
                         <div class="col-lg-12">
                            <div class="col-lg-3">
                            <div class="form-group">
                              <label for="supplier_mail">Customer Email ID*</label>
                              <input type="email" class="form-control" name="supplier_mail[]" id="supplier_mail" placeholder="Enter Customer Mail ID" value="<?php  if (isset($_GET['new_id'])) {echo $fetch_old->supplier_mail;} ?>">
                            </div>
                          </div>                          
                          <div class="col-lg-3"><button id="addBtn" class="btn btn-primary btn-xs" style="margin-top: 25px;">+</button></div> </div>                     
                    </div>                   
                    
                    <h5 class="fw-bolder border-bottom p-2">Deals with the Material Type*</h5> 
                    
                    <div class="addType">
                         <div class="col-lg-12">
                            <div class="col-lg-2">
                            <div class="form-group">
                              <label for="type">Material Name</label>
                              <select name="material_type" class="form-control" id="material_type" onchange="showlist()">
                                                <option>Select Material Name</option>
                                                <option>Category</option>
                                                <option>Sub Category</option>
                                                <option>Group</option>
                                                <option>Sub Group</option>
                                            </select>
                              
                            </div>
                          </div>
                          <div class="col-lg-2">
                            <div class="form-group">
                              <label for="type">Category</label>
                              <input type="text" class="form-control" name="sup_pan_no" id="sup_pan_no" />
                              
                            </div>
                          </div>
                          <div class="col-lg-2">
                            <div class="form-group">
                              <label for="type">Sub Category</label>
                              <input type="text" class="form-control" name="sup_pan_no" id="sup_pan_no" />
                              
                            </div>
                          </div>
                          <div class="col-lg-2">
                            <div class="form-group">
                              <label for="type">Group</label>
                              <input type="text" class="form-control" name="sup_pan_no" id="sup_pan_no" multiple/>
                              
                            </div>
                          </div>
                          <div class="col-lg-2">
                            <div class="form-group">
                              <label for="type">Sub Group</label>
                              <input type="text" class="form-control" name="sup_pan_no" id="sup_pan_no" />
                              
                            </div>
                          </div>
                          
                          <div class="col-lg-2">
                            <div class="form-group">
                              <label for="type">Brand</label>
                              <input type="text" name="material_name" class="form-control" id="material_name" />
                              
                            </div>
                          </div>                          
                          <div class="col-lg-1"><button id="addMatBtn" class="btn btn-primary btn-xs" style="margin-top: 25px;">+</button></div> </div>                     
                    </div> 
                

                <div class="col-lg-12">
                   <input type="submit" name="suplsbmt" id="suplsbmt"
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