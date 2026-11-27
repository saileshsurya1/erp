 
<?php include("../config.php"); ?>

 <?php
if(isset($_POST['c_id'])) {
  $sql = "SELECT * from `crmmed_quotation` where status='1' AND `customer_id`=".mysqli_real_escape_string($con, $_POST['c_id']);
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>--Select--</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->quote_no ."</option>";
    }
  }
} 
?>








<?php

	if(isset($_POST['q_id'])) {
		$cus_nm = $_POST['q_id'];
	  	$sqll = "SELECT x.`unique_id`,y.*,z.`model_name` FROM `crmmed_quotation` x,`crmmed_quotation_products` y,`crmmed_product_details` z WHERE x.`unique_id` = y.`unique_id` AND x.`status` = '1' AND y.`qut_modl` = z.`id` AND x.`id` = '$cus_nm' ";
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
                    while($roww = mysqli_fetch_object($ress)) {
                    	?>             

                                         <tbody>

                                               <tr>
                             
                             <td> <?php echo $j; ?></td>
                             <td> <input type="checkbox" class="form-check-input ckbox" name="invce_modl_id[]" id="invce_modl_id<?php echo $j; ?>"  value="<?php echo $roww->qut_modl; ?>" >&nbsp;<?php echo $roww->model_name; ?></td>
                             
                             <td><input type="text" name="hsn[]" id="hsn"  value="<?php echo $roww->hsn; ?>"  class="form-control" autocomplete="off" readonly></td>
                             <td><input type="text" name="ordr_qnty[]" id="ordr_qnty<?php echo $j; ?>"  value="<?php echo $roww->ordr_qnty; ?>"  class="form-control" autocomplete="off" required readonly ></td>
                             <td><input type="text" name="wt_pr_mtr[]" id="wt_pr_mtr<?php echo $j; ?>" readonly value="<?php echo $roww->wt_pr_mtr; ?>"  class="form-control" autocomplete="off" ></td>
                             <td><input type="text" name="wt_in_totl[]" id="wt_in_totl<?php echo $j; ?>" value="<?php echo $roww->wt_in_totl; ?>"  class="form-control" autocomplete="off" readonly ></td>
                            <td><input type="text" name="rate[]" id="rate<?php echo $j; ?>" readonly value="<?php echo $roww->rate; ?>"  class="form-control rate" autocomplete="off" required ></td>
                            <td><input type="text" name="amnt[]" id="amnt<?php echo $j; ?>"  value="<?php echo $roww->amnt; ?>"  class="form-control amnt" autocomplete="off"    readonly=""></td>
                            <td><input type="text" name="transport[]" id="transport<?php echo $j; ?>"  value="<?php echo $roww->transport; ?>"  class="form-control transport" autocomplete="off"   readonly=""></td>
                            <td><input type="text" name="grs_amnt[]" id="grs_amnt<?php echo $j; ?>"  value="<?php echo $roww->grs_amnt; ?>"  class="form-control grs_amnt"  autocomplete="off"  readonly=""></td>
                            <td><input type="text" name="gst[]" id="gst<?php echo $j; ?>"  value="<?php echo $roww->gst; ?>"  class="form-control gst" autocomplete="off"  readonly=""></td>
                            <td><input type="text" name="totl_amnt[]" id="totl_amnt<?php echo $j; ?>"  value="<?php echo $roww->totl_amnt; ?>"  class="form-control totl_amnt" autocomplete="off" readonly=""></td>
                

            </tr>

         
                                         

<script>

      $('#invce_modl_id<?php echo $j; ?>').click(function(){


        if ($("#invce_modl_id<?php echo $j; ?>").is(":checked")) {

        $('#ordr_qnty<?php echo $j; ?>').removeAttr('readonly');
        $('#wt_pr_mtr<?php echo $j; ?>').removeAttr('readonly');
        $('#rate<?php echo $j; ?>').removeAttr('readonly');
        $('#calc_amnt').val('');
        $('#totl_trnsprt').val('');
        $('#totl_grs').val('');
        $('#totl_gst').val('');
        $('#amnt_in_totl').val('');



        } 

        else{
        	$('#ordr_qnty<?php echo $j; ?>').attr('readonly', 'readonly');
        	$('#wt_pr_mtr<?php echo $j; ?>').attr('readonly', 'readonly');
        	$('#rate<?php echo $j; ?>').attr('readonly', 'readonly');
     

            $('#calc_amnt').val('');
            $('#totl_trnsprt').val('');
            $('#totl_grs').val('');
            $('#totl_gst').val('');
            $('#amnt_in_totl').val('');

            }
      });
     
</script>    


               <script>
         
$(document).ready(function(){

        $("#invce_modl_id<?php echo $j; ?>").click(function(){ 

          

          $("#wt_pr_mtr<?php echo $j; ?>,#ordr_qnty<?php echo $j; ?>,#rate<?php echo $j; ?>").keyup(function(){

            var ordr  = $('#ordr_qnty<?php echo $j; ?>').val();
      
            var wt_mtr = $('#wt_pr_mtr<?php echo $j; ?>').val();

            var rate_in = $('#rate<?php echo $j; ?>').val();

            var amnt = rate_in*ordr;
            var wt_totl = ordr*wt_mtr;
            var tport = wt_totl*11;
            var grs = +amnt +tport;
            var gst_t = grs *(18/100);
            var t_amt = +grs+gst_t;

            $('#wt_in_totl<?php echo $j; ?>').val(wt_totl);
            $('#amnt<?php echo $j; ?>').val(amnt);
            $('#transport<?php echo $j; ?>').val(tport);
            $('#grs_amnt<?php echo $j; ?>').val(grs);
            $('#gst<?php echo $j; ?>').val(gst_t);
             $('#totl_amnt<?php echo $j; ?>').val(t_amt);


          });




        });
        
  });  
 </script>          
                                           

                                          



       </tbody>
<?php  $j++;} 	 ?>

                                            </table>


                                    </div>

                                  </div>       

		 <?php  

		

	} 
?>


 
    <script>
$(document).ready(function(){

    // code to read selected table row cell data (values).
         
    $("#calculate").click(function() { 
  
          var cal_sum   = 0;
       var cal_tport = 0;
       var cal_grss  = 0;
       var cal_gst   = 0;
       var cal_ttl   = 0;

            $('.ckbox:checked').each(function () {

       cal_sum += +$(this).closest("tr").find("td:eq(7) input").val(); // get current row 3rd TD
       cal_tport += +$(this).closest("tr").find("td:eq(8) input").val(); 
       cal_grss += +$(this).closest("tr").find("td:eq(9) input").val(); 
       cal_gst += +$(this).closest("tr").find("td:eq(10) input").val(); 
       cal_ttl += +$(this).closest("tr").find("td:eq(11) input").val(); 

    
            });

          $(".calc_amnt").val(cal_sum.toFixed(2));
        $(".totl_trnsprt").val(cal_tport.toFixed(2));
        $(".totl_grs").val(cal_grss.toFixed(2));
        $(".totl_gst").val(cal_gst.toFixed(2));
        $(".amnt_in_totl").val(cal_ttl.toFixed(2));

$('#invce').attr('style', 'float:right;display:block');
              
    });
});
</script>

 <button type="button" id="calculate" class="btn btn-info mr-4" style="float:right;">Calculate</button>


<?php		
	}
?>

