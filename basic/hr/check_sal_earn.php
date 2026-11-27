<?php include("../config.php"); ?>
<?php
	if(isset($_POST['employee_id'])) {
		$emp = $_POST['employee_id'];
		$t_id = $_POST['tid'];
		$p_id = $_POST['pid'];
		
	  	$sql = "SELECT x.*,z.earning_type,z.gross_earning FROM `hr_assign_department` x, hr_salary_allocation y, `hr_salary_earning` z WHERE x.`empname_id`= '$emp' AND x.empname_id=y.emp_name_id AND y.unique_id= z.unique_id AND x.status='1' ";
	
		$res = mysqli_query($con, $sql);
		$i =0;
		    while($row = mysqli_fetch_object($res)) { ?>

		     	<div class="col-lg-12">  
                                   <div class="col-lg-4">  
                                    <div class="form-group">
                                     <label for="earning">Earning Type</label>
                                          <input type="text" name="earning" id="earning<?php echo $i; ?>" placeholder="Earning Type" value="<?php echo $row->earning_type; ?>" class="form-control" autocomplete="off" readonly="">          
                                    </div>
                                </div>
                                <div class="col-lg-4">  
                                    <div class="form-group">
                                    <label for="gross_earn">Gross Salary</label>
                                     <div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                             <input type="text" name="gross_earn" id="gross_earn<?php echo $i; ?>" placeholder="Gross Salary" value="<?php echo $row->gross_earning; ?>" class="form-control sumadd" autocomplete="off" readonly="">  </div>       
                                    </div>
                                </div>
                                <div class="col-lg-4">  
                                    <div class="form-group">
                                    <label for="gross_earn_amnt">Amount</label>
                                     <div class="input-group"> <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                             <input type="text" name="gross_earn_amnt" id="gross_earn_amnt<?php echo $i; ?>" placeholder="Amount" value="" class="form-control grossamt" autocomplete="off" readonly="">   </div>      
                                    </div>
                                </div>
                            
                            </div>

<script>
	$(document).ready(function(){
		
		var suma = 0;
		$(".sumadd").each(function(){
		suma += +$(this).val();
		});
		$(".totaladd").val(suma);

		 	var qtya = $("#gross_earn<?php echo $i; ?>").val();
       
            var ratea = '<?php echo $t_id; ?>';
            var prea = '<?php echo $p_id; ?>';
      
            var awarda = ((qtya/ratea)*prea).toFixed(2);

            $("#gross_earn_amnt<?php echo $i; ?>").val(awarda);

		});
</script>

<script>
	$(document).ready(function(){
		var sumsa = 0;
			$(".grossamt").each(function(){
				sumsa += +$(this).val();

			});
			$(".totalamt").val(sumsa.toFixed(2));
		});
</script>

	<?php	    
		$i++ ;} 
		}
?>





