<?php include("../../config.php"); ?>
<!-- 
::Page Nomenclature::

# Module Name: Retail Module <Module name for which is it used>
# Page Name: getreturninvoicedetais.php <self page name>
# About Page: This page is used for viewing the company name, challan no along with the material details when the assign button in the view_return_inward_list.php is clicked.
        
# Creation By: Sushmita Bhadra <who created the page>
# Creation Date: 2021-09-22 <page creation date>

# Modification By: <who recently modified this page>
# Modification Date: <page modification date>

# Linked Page(s): view_return_inward_list.php, get_invoice_no.php , get_invoice_material_details.php<pages name that link with this page>
# Database Tables: rtl_return_inward_items,  <tables name that link with this page>

-->

<?php
	if(isset($_POST['return_id'])) {

    $return_id=$_POST['return_id'];
    $return_item_id=$_POST['return_item_id'];
    $sql_rtn =mysqli_query($con, "SELECT x.* FROM `rtl_return_inward_items` x WHERE x.`status` = '1' AND x.`id`='$return_item_id'   ");
    $row_rtn = mysqli_fetch_object($sql_rtn);

    ?>
      
    <div class="table-responsive">
     <button type="button" class="btn btn-primary btn-xs add_field_button" style="margin-top: 20px;float: right;"><i class="fa fa-plus fa-fw"></i></button>
     <div class="form-group pull-left">
          <label for="cmpny_nme">Company Name</label>
            <select name="cmpny_nme" id="cmpny_nme"  class="form-control" onchange="getInvoiceNo(this.value,1);" required="">
               <option value="">--select--</option>
               <?php $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status` = '1' ");
              
                 while ($roworg = mysqli_fetch_object($orgn)) { 
                   $select='';
                    
                     echo "<option value='" . $roworg->id ."' ".$select.">" . $roworg->organisation."</option>";
                  } ?>
           
          </select>
          <input type="hidden" name="returndb_qty" id="returndb_qty" value="<?php echo $row_rtn->qty; ?>">
          <input type="hidden" name="return_id" id="return_id" value="<?php echo $return_id; ?>">
          <input type="hidden" name="return_item_id" id="return_item_id" value="<?php echo $return_item_id; ?>">
          
      </div>
      <table class="table table-bordered" >
        <thead> 

              <tr> 
                  <th>CHALLAN No.</th>
                  <th>Material</th>
                  <th>UOM</th>
                  <th>HSN</th>
                  <th>Disp</th>
                  
                  <th>Return</th>
                  <th>W. Status</th>
                  <th>Valid upto</th>
                  <th>&nbsp;</th>

              </tr> 

              

          </thead> 


           <tbody>

          <tr>
             <td> 
              <select class="form-control invno" name="challan_no[]" id="challan_no1" style="width: 200px;" required="" onchange="getMaterialDetails(this.value,1);">
                <option value="">--select--</option>
                 
                
              </select>
             </td>
             <td> 
              <select class="form-control selectized cursor" name="material[]" id="material1" style="width: 200px;" required="">
                 <?php
                    $plcqr = mysqli_query($con, "SELECT * FROM `crmwtp_product_details` WHERE   `status`='1' and `id`='$row_rtn->material_id'");
                    while ($fthplc = mysqli_fetch_object($plcqr)) {
                       $select='';
                      
                      echo "<option value='".$fthplc->id."'".$select.">".$fthplc->model_name."</option>";
                    }
                  ?>
                
              </select>
             </td>
             <td><input type="text" name="uom[]" id="uom1"    class="form-control" autocomplete="off" required readonly="" value="<?php echo $row_rtn->uom; ?>"></td>
             <td><input type="text" name="hsn[]" id="hsn1"    class="form-control" autocomplete="off" required readonly="" value="<?php echo $row_rtn->hsn; ?>"></td>
             <td><input type="text" name="disp_qty[]" id="disp_qty1"  value=""  class="form-control" autocomplete="off" required  readonly=""></td>
             
            <td><input type="text" name="return[]" id="return1"  value=""  class="form-control return" autocomplete="off" required onkeyup="getbalance(1)" onkeypress="ValidateNumberOnly();">
              </td>
            <td>
              <select class="form-control w_status" name="w_status[]" id="w_status"  style="width: 80px;">
                <option value="">--select--</option>
                <option value="Yes">Yes</option>
                <option value="No">No</option>
                 
              </select>
            </td>
            
            <td><input type="text" name="valid_upto[]" id="valid_upto"  value=""  class="form-control valid_upto"  autocomplete="off"  readonly="" style="width: 80px;" ></td>
            <td>&nbsp;</td>
       </tr>
       <tr class="input_fields_wrap">
          <td colspan="5" ><span style="float: right;">TOTAL</span>   </td>
          <td><input type="text" name="total_qty" id="total_qty"  value=""  class="form-control total_qty"  autocomplete="off"  readonly=""></td>
          <td colspan="2"></td>
       </tr>


               </tbody>
              </table>
              <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upreturn_submit"; } else { echo "return_submit" ;} ?>" id="return_submit"
                             value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "SUBMIT" ;} ?>" class="btn btn-success mr-2" style="float:right;">
      </div>
    <?php

		
	}
  
?>
<script type="text/javascript">
    $(document).ready(function() {
       $('#material1').selectize({
                sortField: 'text'
            });
       $('.add_field_button').hide();
        var max_fields      = 50; //Maximum input boxes allowed
        var wrapper         = $(".input_fields_wrap"); //Fields wrapper
        var add_button      = $(".add_field_button"); //Add button ID
       
        var x = 1; //initlal text box count
        $(add_button).click(function(e){ //on add input button click
            e.preventDefault();
            if(x < max_fields){ //max input box allowed
                x++; //text box increment
               $(wrapper).before('<tr id="append"><td>  <select class="form-control invno" name="challan_no[]" id="challan_no'+x+'" onchange="getMaterialDetails(this.value,'+x+');" required> <option value="">--select--</option>   </select>  </td><td>  <select class="form-control cursor" name="material[]" id="material'+x+'" required>  <?php $plcqr = mysqli_query($con, "SELECT * FROM `crmwtp_product_details` WHERE   `status`='1' and `id`='$row_rtn->material_id'"); while ($fthplc = mysqli_fetch_object($plcqr)) { ?>  <option value="<?php echo $fthplc->id ?>"><?php echo $fthplc->model_name ?></option> <?php }    ?>  </select>  </td>      <td><input type="text" name="uom[]" id="uom'+x+'"  value="<?php echo $row_rtn->uom; ?>"  class="form-control" autocomplete="off" required readonly=""></td>   <td><input type="text" name="hsn[]" id="hsn'+x+'"  value="<?php echo $row_rtn->hsn; ?>" class="form-control" autocomplete="off" required readonly=""></td>    <td><input type="text" name="disp_qty[]" id="disp_qty'+x+'"  value=""  class="form-control" autocomplete="off" required  readonly=""></td>   <td><input type="text" name="return[]" id="return'+x+'"  value=""  class="form-control return tcc" autocomplete="off" required onkeyup="getbalance('+x+')" onkeypress="ValidateNumberOnly();"> </td>    <td><select class="form-control w_status tcc" name="w_status[]" id="w_status"  style="width: 80px;" > <option value="">--select--</option> <option value="Yes">Yes</option><option value="No">No</option> </select>   </td>   <td><input type="text" name="valid_upto[]" id="valid_upto"  value=""  class="form-control valid_upto"  autocomplete="off"  readonly="" style="width: 80px;" ></td>  <td><button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></td>  </tr>'); //add input box
        } 
        
         $('#material'+x).selectize({
                  sortField: 'text'
              });
         //fetch invoice no
          var cmpny_nme=$('#cmpny_nme').val();
         getInvoiceNo(cmpny_nme,x);
         
        });
       
        $(document).on("click",".remove_field", function(e){ //user click on remove text
            e.preventDefault(); 
            $(this).closest('#append').remove();
            CalculateTotal();
             x--;
        });

         $(document).on("keyup",".return", function(e){ //user click on remove text
          CalculateTotal();
        });
        
    });

    function CalculateTotal()
    {
      var total=0;
           $( ".return" ).each(function() {
               total+=+$(this).val();
            });
           $('#total_qty').val(total);
    }
     function getInvoiceNo(str,val)
           {
            var customer_id=$('#customer_id').val();
              if(str != "") {
                $('.add_field_button').show();
                $.ajax({
                  url:"get_invoice_no.php",
                  data:{customer_id:customer_id,company:str},
                  type:'POST',
                  beforeSend: function() {
                    $('#challan_no'+val).html('Loading...');
                  },
                  success:function(response) {

                    var resp = $.trim(response);

                    $('#challan_no'+val).html(resp);


                  }

                });

              } 
              else if(return_id ==''){
                  $('.add_field_button').hide();
                 $('#challan_no'+val).html('');

              }
           }
      function getMaterialDetails(str,val)
           {
            var customer_id=$('#customer_id').val();
            //alert(str);
              if(str != "") {
                $.ajax({
                  url:"get_invoice_material_details.php",
                  data:{customer_id:customer_id,challan_id:str},
                  type:'POST',
                  beforeSend: function() {
                    $('#disp_qty'+val).val('Loading...');
                  },
                  success:function(response) {
                   // alert(response);

                    var resp = $.trim(response);
                   var detail= JSON.parse(resp);

                    //$('#disp_qty'+val).val(resp);
                     $('#disp_qty'+val).val(detail.dispatch_qty);



                  }

                });

              } 
              else if(str ==''){
                 
                 $('#disp_qty'+val).val('');

              }
           }
        $(document).ready(function(){
              $("#return_submit").click(function(){

              var cmpny_nme =   $("#cmpny_nme").val();
              var returndb_qty = parseFloat($("#returndb_qty").val());
              var total_qty =   parseFloat($("#total_qty").val());
              if( cmpny_nme ==''){

              $('#cmpny_nme').css("border","2px solid #ec1313");
              alert("Select Company Name.");
              $('#cmpny_nme').focus();
              return false;
              }

              else if( returndb_qty != total_qty){
                $('#cmpny_nme').css("border","1px solid #D3D3D3");
                $('#total_qty').css("border","2px solid #ec1313");
                alert("Total qty should same as return material  qty  .");
                $('#total_qty').focus();
                return false;
                }
              else {
                return true;
              }

              });
          });
           
    </script> 