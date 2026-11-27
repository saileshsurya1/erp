<?php include("../../config.php"); ?>
<!-- 
::Page Nomenclature::

# Module Name: Retail Module <Module name for which is it used>
# Page Name: getreturninvoicedetaisview.php <self page name>
# About Page: This page is used for adding the callaned items.
        
# Creation By: Sushmita Bhadra <who created the page>
# Creation Date: 2021-09-24 <page creation date>

# Modification By:  <who recently modified this page>
# Modification Date: <page modification date>

# Linked Page(s):<pages name that link with this page>
# Database Tables: crmwtp_product_details, rtl_return_inward_return_item <tables name that link with this page>

-->

<?php
	if(isset($_POST['return_id'])) {

    $return_id=$_POST['return_id'];
    $return_item_id=$_POST['return_item_id'];
   $sql_rtn =mysqli_query($con, "SELECT x.* FROM `rtl_return_inward_return_item` x WHERE x.`status` = '1' AND x.`return_item_id`='$return_item_id'   ");
    $row_rtn = mysqli_fetch_object($sql_rtn);

   



    ?>
      
    <div class="table-responsive">
     <div class="form-group pull-left">
          <label for="cmpny_nme">Company Name</label>
            <select name="cmpny_nme" id="cmpny_nme"  class="form-control" onchange="getInvoiceNo(this.value,1);" required="">
               <?php $orgn = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `status` = '1' and id='$row_rtn->organisation_id' ");
              
                 while ($roworg = mysqli_fetch_object($orgn)) { 
                   $select='';
                    
                     echo "<option value='" . $roworg->id ."' ".$select.">" . $roworg->organisation."</option>";
                  } ?>
           
          </select>
         
          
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

              </tr> 

              

          </thead> 


           <tbody>
            <?php  
            $total_qty=0;
            $sql_rtnitm =mysqli_query($con, "SELECT x.*,y.`model_name`,z.challan_no as 'challanNo' FROM `rtl_return_inward_return_item` x,crmwtp_product_details y,rtl_dispatch_details z WHERE x.`status` = '1' AND x.`return_item_id`='$return_item_id' AND x.material_id=y.id and x.challan_no=z.id ");
              while($row_rtnitm = mysqli_fetch_object($sql_rtnitm))
              {
                $total_qty+=$row_rtnitm->return_qty;
     ?>
          <tr>
             <td> 
              <?php echo $row_rtnitm->challanNo; ?>
             </td>
             <td> 
              <?php echo $row_rtnitm->model_name; ?>
             </td>
             <td><?php echo $row_rtnitm->uom; ?></td>
             <td><?php echo $row_rtnitm->hsn; ?></td>
             <td><?php echo $row_rtnitm->disp_qty; ?></td>
             
            <td><?php echo $row_rtnitm->return_qty; ?>
              </td>
            <td>
              <?php echo $row_rtnitm->w_status; ?>
            </td>
            
            <td><?php echo $row_rtnitm->valid_upto; ?></td>
       </tr>
     <?php } ?>
       <tr class="input_fields_wrap">
          <td colspan="5" ><span style="float: right;">TOTAL</span>   </td>
          <td><input type="text" name="total_qty" id="total_qty"  value="<?php echo $total_qty; ?>"  class="form-control total_qty"  autocomplete="off"  readonly=""></td>
          <td colspan="2"></td>
       </tr>


               </tbody>
              </table>
             
      </div>
    <?php

		
	}
  
?>
