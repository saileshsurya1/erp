<?php include("../config.php"); ?>

<?php
	if(isset($_POST['return_id'])) {

    $return_id=$_POST['return_id'];
    $return_item_id=$_POST['return_item_id'];
    $sql_rtn =mysqli_query($con, "SELECT x.* FROM `crmwtp_return_inward_return_item` x WHERE x.`status` = '1' AND x.`return_item_id`='$return_item_id'   ");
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
                  <th>INV No.</th>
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
            $sql_rtnitm =mysqli_query($con, "SELECT x.*,y.`model_name`,z.invoice_no FROM `crmwtp_return_inward_return_item` x,crmwtp_product_details y,crmwtp_dispatch_details z WHERE x.`status` = '1' AND x.`return_item_id`='$return_item_id' AND x.material_id=y.id and x.invoice_no=z.id ");
              while($row_rtnitm = mysqli_fetch_object($sql_rtnitm))
              {
                $total_qty+=$row_rtnitm->return_qty;
     ?>
          <tr>
             <td> 
              <?php echo $row_rtnitm->invoice_no; ?>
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
