<?php include("../config.php"); ?>
<?php
	if(isset($_POST['employee_id'])) {
		$emp = $_POST['employee_id'];
        $t_id = $_POST['tid'];
        $p_id = $_POST['pid'];
	  	$sql = "SELECT x.*,z.deduction_type,z.gross_deduction FROM `hr_assign_department` x, hr_salary_allocation y, `hr_salary_deduction` z WHERE x.`empname_id`= '$emp' AND x.empname_id=y.emp_name_id AND y.unique_id= z.unique_id AND x.status='1' ";
	
		$res = mysqli_query($con, $sql);
		$cnt = mysqli_num_rows($res);

	  	$i=0;
		    while($row = mysqli_fetch_object($res)){ ?>

		     	<div class="col-lg-12">  
                                   <div class="col-lg-4">  
                                    <div class="form-group">
                                     <label for="deduction">Deduction Type</label>
                                          <input type="text" name="deduction" id="deduction<?php echo $i; ?>" placeholder="Deduction Type" value="<?php echo $row->deduction_type; ?>" class="form-control" autocomplete="off" readonly="">          
                                    </div>
                                </div>
                                <div class="col-lg-4">  
                                    <div class="form-group">
                                    <label for="gross_deduct">Gross Salary</label>
                                     <div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                             <input type="text" name="gross_deduct" id="gross_deduct<?php echo $i; ?>" placeholder="Gross Salary" value="<?php echo $row->gross_deduction; ?>" class="form-control grossdeduct" autocomplete="off" readonly="">  </div>       
                                    </div>
                                </div>
                                <div class="col-lg-4">  
                                    <div class="form-group">
                                    <label for="gross_deduct_amnt">Amount</label>
                                     <div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                             <input type="text" name="gross_deduct_amnt" id="gross_deduct_amnt<?php echo $i; ?>" placeholder="Amount" value="" class="form-control deductamnt" autocomplete="off" readonly="">   </div>      
                                    </div>
                                </div>
                            
                            </div>

                            <script>
    $(document).ready(function(){
        
        var mix = 0;
        $(".grossdeduct").each(function(){
        mix += +$(this).val();
        });
        $(".totalgross").val(mix);

            var qty = $("#gross_deduct<?php echo $i; ?>").val();
         
            var rate = '<?php echo $t_id; ?>';
            var pre = '<?php echo $p_id; ?>';
         
            var aded = ((qty/rate)*pre).toFixed(2);
           
            $("#gross_deduct_amnt<?php echo $i; ?>").val(aded);

        });
</script>

<script>
    $(document).ready(function(){
        var totsum = 0;
            $(".deductamnt").each(function(){
                totsum += +$(this).val();
            });

            $(".totaldeduct").val(totsum.toFixed(2));
        });
</script> 


	<?php	    
		$i++; } 
	

	}
?>