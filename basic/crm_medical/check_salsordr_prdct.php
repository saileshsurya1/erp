<?php include("../config.php"); ?>




<?php

	if(isset($_POST['amt_id'])) {
		$amount = $_POST['amt_id'];
	  	$sqll = "SELECT x.*,y.`model_name`,z.`ordr_qnty`,z.`rate`,z.`amnt`,z.`gst`,z.`totl_amnt`,z.`invce_modl_id` FROM `crmmed_payment_entry` x,`crmmed_product_details` y,`crmmed_proforma_invoice_products` z,`crmmed_proforma_invoice` a WHERE x.`inv_id` =a.`id` AND a.`unique_id`=z.`unique_id` AND z.`invce_modl_id`=y.`id` AND x.`id`='$amount' AND x.`status`='1'";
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

                                                <th>Description Of Goods</th>
                                                

                                                <th>Order Quantity</th>
                                                
                                                <th>Rate</th>

                                                <th>Amount</th>
                                   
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
                             <td> <input type="checkbox" class="form-check-input ckbox" name="paymnt[]" id="paymnt<?php echo $j; ?>"  value="<?php echo $j; ?>" >&nbsp;<?php echo $roww->model_name; ?><input type="hidden" name="paymnt_modl_id<?php echo $j; ?>" id="paymnt_modl_id" value="<?php echo $roww->invce_modl_id; ?>"></td>
                             
                             
                             <td><input type="text" name="ordr_qnty<?php echo $j; ?>" id="ordr_qnty<?php echo $j; ?>"  value="<?php echo $roww->ordr_qnty; ?>"  class="form-control" autocomplete="off" required readonly ></td>
                             
                          
                            <td><input type="text" name="rate<?php echo $j; ?>" id="rate<?php echo $j; ?>" readonly value="<?php echo $roww->rate; ?>"  class="form-control rate" autocomplete="off" required ></td>
                            <td><input type="text" name="amnt<?php echo $j; ?>" id="amnt<?php echo $j; ?>"  value="<?php echo $roww->amnt; ?>"  class="form-control amnt" autocomplete="off"    readonly=""></td>
                           
                            <td><input type="text" name="gst<?php echo $j; ?>" id="gst<?php echo $j; ?>"  value="<?php echo $roww->gst; ?>"  class="form-control gst" autocomplete="off"  readonly=""></td>
                            <td><input type="text" name="totl_amnt<?php echo $j; ?>" id="totl_amnt<?php echo $j; ?>"  value="<?php echo $roww->totl_amnt; ?>"  class="form-control totl_amnt" autocomplete="off" readonly=""></td>
                

            </tr>



<script>

      $('#paymnt<?php echo $j; ?>').click(function(){


        if ($("#paymnt<?php echo $j; ?>").is(":checked")) {

        $('#ordr_qnty<?php echo $j; ?>').removeAttr('readonly');
        $('#rate<?php echo $j; ?>').removeAttr('readonly');


            $('#calc_amnt').val('');
            $('#totl_gst').val('');
            $('#amnt_in_totl').val('');
            $('#rndf_amnt').val('');



        } 

        else{
          $('#ordr_qnty<?php echo $j; ?>').attr('readonly', 'readonly');
          $('#rate<?php echo $j; ?>').attr('readonly', 'readonly');

          $('#calc_amnt').val('');
            $('#totl_gst').val('');
            $('#amnt_in_totl').val('');
            $('#rndf_amnt').val('');

     

           

            }
      });
     
</script>  

<script>
         
$(document).ready(function(){

        $("#paymnt<?php echo $j; ?>").click(function(){ 

          

          $("#ordr_qnty<?php echo $j; ?>,#rate<?php echo $j; ?>").keyup(function(){

            var ordr  = $('#ordr_qnty<?php echo $j; ?>').val();
      

            var rate_in = $('#rate<?php echo $j; ?>').val();

            var amnt = rate_in*ordr;

   

            var gst_t = amnt *(18/100);

            var t_amt = +amnt+gst_t;

          
            $('#amnt<?php echo $j; ?>').val(amnt.toFixed(2));
            $('#gst<?php echo $j; ?>').val(gst_t.toFixed(2));
             $('#totl_amnt<?php echo $j; ?>').val(t_amt.toFixed(2));


          });

      



        });
        
  });  
 </script>   



         
                   </tbody>
<?php  $j++;}    ?>

                                            </table>


                                    </div>

                                  </div>       

     <?php  

    

  } 
?>                             


<script>

$(document).ready(function(){

$("#calculate").click(function() { 

       var cal_sum   = 0;
       var cal_gst   = 0;
       var cal_ttl   = 0;

          $(".ckbox:checked").each(function(){

            var i = $(this).val();
            
            cal_sum += +$("#amnt"+i).val();
            cal_gst += +$("#gst"+i).val();
            cal_ttl += +$("#totl_amnt"+i).val();
          
        });

        $(".calc_amnt").val(cal_sum.toFixed(2));
        $(".totl_gst").val(cal_gst.toFixed(2));
        $(".amnt_in_totl").val(cal_ttl.toFixed(2));
        $(".grnd_totl_amnt").val(cal_ttl.toFixed(2));
        $('#rndf_amnt').val('');



         $('#sls_ordr').attr('style', 'float:right;display:block');


    });
  
});
    </script>  
    

 <button type="button" id="calculate" class="btn btn-info mr-4" style="float:right;">Calculate</button> 





<?php   
  }
?>


<?php
if(isset($_POST['amt_id_nw'])) {
   
  $sql1 = "SELECT * from `crmmed_payment_entry` where status='1'  AND `id`=".mysqli_real_escape_string($con, $_POST['amt_id_nw']);
  $res1 = mysqli_query($con, $sql1);
  if(mysqli_num_rows($res1) > 0) {
 
    while($row1 = mysqli_fetch_object($res1)) {

        echo $row1->amnt_val; 
      
    }
  }
} 
?>