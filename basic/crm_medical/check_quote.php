<?php include("../config.php"); ?>

<?php

	if(isset($_POST['custmr_id'])) {
		$cust = $_POST['custmr_id'];
	  	$sql = "SELECT x.*,y.`sname`,z.`distname` FROM `crmmed_enquiry` x,`crmwtp_state` y, `crmwtp_district` z WHERE x.`status` = '1' AND x.`state_id`=y.`id` AND x.`district_id`= z.`id` AND x.`id` = '$cust' ";
		$res = mysqli_query($con, $sql);

	  	if(mysqli_num_rows($res) > 0) {
		    while($row = mysqli_fetch_object($res)) {

		     	echo $row->bill_address.'*'.$row->email_id.'*'.$row->mob_no.'*'.$row->sname.'*'.$row->distname.'*'.$row->state_id.'*'.$row->district_id; 

		    }
		} 
	}
?>




<?php

	if(isset($_POST['cust_id'])) {
		$cus_nm = $_POST['cust_id'];
	  	$sqll = "SELECT x.`unique_id`,y.*,z.`model_name` FROM `crmmed_enquiry` x,`crmmed_enquiry_prdcts` y,`crmmed_product_details` z WHERE x.`unique_id` = y.`unique_id` AND x.`status` = '1' AND y.`model_id` = z.`id` AND x.`id` = '$cus_nm' ";
		$ress = mysqli_query($con, $sqll);
$j=1; 
	  	if(mysqli_num_rows($ress) > 0) {
	  		
		    ?>

		 <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">
                                    	<thead> 

                                            <tr> 

                                            	

                                                <th>Sl.No.</th>

                                                <th>Description</th>
                                                <th>HSN</th>

                                                <th>Order Quantity</th>
                                                <th>Weight Per Mtr</th>

                                                <th>Weight In Total</th>
                                                <th>Rate</th>

                                                <th>Amount</th>
                                                <th>Transport</th>

                                                <th>Gross amount</th>
                                                <th>GST 18%</th>

                                                <th>Total Amount</th>

                                                

                                            </tr> 

                                            

                                        </thead> 

                   <?php 
                    while($roww = mysqli_fetch_object($ress)) {?>             

                                         <tbody>

                                               <tr>
                             
                             <td> <?php echo $j; ?></td>
                             <td> <input type="hidden" class="form-check-input" id="qut_modl" name="qut_modl[]" value="<?php echo $roww->model_id; ?>" ><?php echo $roww->model_name; ?></td>
                             <td><input type="text" name="hsn[]" id="hsn"  value=""  class="form-control" autocomplete="off" required></td>
                             <td><input type="text" name="ordr_qnty[]" id="ordr_qnty"  value=""  class="form-control" autocomplete="off" required onkeyup="return getValues();"></td>
                             <td><input type="text" name="wt_pr_mtr[]" id="wt_pr_mtr"  value=""  class="form-control" autocomplete="off" onkeyup="return getValues();"></td>
                             <td><input type="text" name="wt_in_totl[]" id="wt_in_totl"  value=""  class="form-control " autocomplete="off" readonly onkeyup="return getValues();"></td>
                            <td><input type="text" name="rate[]" id="rate"  value=""  class="form-control rate" autocomplete="off" required onkeyup="return getValues();"></td>
                            <td><input type="text" name="amnt[]" id="amnt"  value=""  class="form-control amnt" autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                            <td><input type="text" name="transport[]" id="transport"  value=""  class="form-control transport" autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                            <td><input type="text" name="grs_amnt[]" id="grs_amnt"  value=""  class="form-control grs_amnt"  autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                            <td><input type="text" name="gst[]" id="gst"  value=""  class="form-control gst" autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                            <td><input type="text" name="totl_amnt[]" id="totl_amnt"  value=""  class="form-control totl_amnt" autocomplete="off" onkeyup="return getValues();" readonly=""></td>
                

            </tr>

         
                                         

                                          

                                                

                                                

                                          



                                             </tbody>
<?php $j++;} 	 ?>
                                            </table>

                                    </div>

                                  </div>       

		 <?php  

		

	} 
		
	}
?>

