<?php include("../../config.php"); ?>

<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: getbms_all.php <self page name>
# About Page: This page is used to fetch all the BMS from rate_rqst.php as per the Project and Sub Project.
        
# Creation By: Prabhat Pani 
# Creation Date: 2020-11-20

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-12

# Linked Page(s): rate_rqst.php
# Database Tables: 

-->
        
<!-- jQuery -->
<script src="../../js/jquery.min.js"></script>
<!-- Bootstrap Core JavaScript -->
<script src="../../js/bootstrap.min.js"></script>

	<?php
		
		if(isset($_POST['prid'])) {
            $pid = $_POST['prid'];
            $spide = $_POST['spr_id'];

	?>

		<!-- <fieldset>
			<legend><h5><b>Material Details</b></h5></legend>
		</fieldset> -->
	<table class="table table-bordered table-hover">
        <thead>
          <tr>
            <th>Sl. No</th>
            <th style="width: 100px;">
            	<input type="checkbox" class="form-check-input" id="choose_all_mat" name="choose_all_mat" style="float: left;">&nbsp; BMS Name
            </th>
            <th style="width: 200px;">Work Desc</th>                            
            <th>UOM</th>
            <th>Unit Rate</th>
            <th>CGST</th>
            <th>SGST</th>
            <th>IGST</th>
            <th>GST Value</th>
            <th>Total Value</th>
          </tr>
        </thead>

	<?php   
                          
        $sql_fetchs = mysqli_query($con,"SELECT * FROM `prj_sub_bms` WHERE `project_id` = $pid AND bms_type = 'Work' AND FIND_IN_SET('$spide',`sproject_id`) ORDER BY id ");
        //echo "SELECT `sub_bms` FROM `prj_sub_bms` WHERE `project_id` = $pid AND bms_type = 'Work'";


        $i=1;
        while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
        
    ?>
	
	<tbody>
        <tr>
            <td><?php echo $i; ?></td>
            <td>
            	<input type="checkbox" class="form-check-input" id="choose_mat<?php echo $i; ?>" name="choose_mat[]" value="<?php echo $i; ?>">

            	<input type="hidden" name="bms_id<?php echo $i; ?>" id="bms_id<?php echo $i; ?>" class="form-control" value="<?php echo $fetchs->id; ?>" readonly required>
            	<?php echo $fetchs->sub_bms; ?>
            </td>
            <td>
                <textarea name="wrk_desc<?php echo $i; ?>" id="wrk_desc<?php echo $i; ?>" class="form-control" readonly><?php echo $fetchs->alias_name; ?></textarea>
            </td>                                  
            <td>
            	<input type="text" name="uom<?php echo $i; ?>" id="uom<?php echo $i; ?>" class="form-control tst" required readonly autocomplete='off'>
            </td>
            <td>
            	<input type="text" name="unit_rate<?php echo $i; ?>" id="unit_rate<?php echo $i; ?>" class="form-control tst unitadd" required readonly autocomplete='off'>
            </td>
            <td>
            	<input type="text" name="cgst<?php echo $i; ?>" id="cgst<?php echo $i; ?>" class="form-control tst"  required readonly autocomplete='off'>
                <input type="hidden" name="cgstn<?php echo $i; ?>" id="cgstn<?php echo $i; ?>" class="form-control" required readonly>
            </td>
            <td>
            	<input type="text" name="sgst<?php echo $i; ?>" id="sgst<?php echo $i; ?>" class="form-control tst unitsg" required readonly autocomplete='off'>
                <input type="hidden" name="sgstn<?php echo $i; ?>" id="sgstn<?php echo $i; ?>" class="form-control" required readonly>
            </td>
            <td>
            	<input type="text" name="igst<?php echo $i; ?>" id="igst<?php echo $i; ?>" class="form-control tst" required readonly autocomplete='off'>
                <input type="hidden" name="igstn<?php echo $i; ?>" id="igstn<?php echo $i; ?>" class="form-control" required>
            </td>
            <td>
            	<input type="text" name="gst_value<?php echo $i; ?>" id="gst_value<?php echo $i; ?>" class="form-control unitgst" required readonly autocomplete='off'>
            </td>
            <td>
                <input type="text" name="total_value<?php echo $i; ?>" id="total_value<?php echo $i; ?>" class="form-control unitttl" required readonly autocomplete='off'>
            </td>
            
        </tr>

    </tbody>

    <script>
        $('#choose_mat<?php echo $i; ?>').click(function(){
            if ($("#choose_mat<?php echo $i; ?>").is(":checked")) {
                $('#uom<?php echo $i; ?>').removeAttr('readonly');
                $('#unit_rate<?php echo $i; ?>').removeAttr('readonly');
                $('#cgst<?php echo $i; ?>').removeAttr('readonly');
                $('#sgst<?php echo $i; ?>').removeAttr('readonly');
                $('#igst<?php echo $i; ?>').removeAttr('readonly');
                
            }else{
                $('#uom<?php echo $i; ?>').attr('readonly', 'readonly');
                $('#unit_rate<?php echo $i; ?>').attr('readonly', 'readonly');
                $('#cgst<?php echo $i; ?>').attr('readonly', 'readonly');
                $('#sgst<?php echo $i; ?>').attr('readonly', 'readonly');
                $('#igst<?php echo $i; ?>').attr('readonly', 'readonly');
                
            }
        });
    </script>

<script>
    $("#cgst<?php echo $i; ?>").blur(function(){

        var cg = $("#cgst<?php echo $i; ?>").val();
        if(cg != ''){
            $("#igst<?php echo $i; ?>").prop('disabled', true);
            $("#igst<?php echo $i; ?>").val('0');
        }

        var unit_rate = $("#unit_rate<?php echo $i; ?>").val();
        var cgst = Number($("#cgst<?php echo $i; ?>").val());
        var sgst = Number($("#sgst<?php echo $i; ?>").val());
        var mix = Number(cgst+sgst);
        //alert(mix);
        var gstv = (unit_rate*mix)/100;
        var ttl = +unit_rate+gstv;

        $("#gst_value<?php echo $i; ?>").val(gstv);
        $("#total_value<?php echo $i; ?>").val(ttl);

    });
    $("#sgst<?php echo $i; ?>").blur(function(){

        var sg = $("#sgst<?php echo $i; ?>").val();
        if(sg != ''){
            $("#igst<?php echo $i; ?>").prop('disabled', true);
            $("#igst<?php echo $i; ?>").val('0');
        }

        var unit_rate = $("#unit_rate<?php echo $i; ?>").val();
        var cgst = Number($("#cgst<?php echo $i; ?>").val());
        var sgst = Number($("#sgst<?php echo $i; ?>").val());
        var mix = +(cgst+sgst);
        var gstv = (unit_rate*mix)/100;
        var ttl = +unit_rate+gstv;

        $("#gst_value<?php echo $i; ?>").val(gstv);
        $("#total_value<?php echo $i; ?>").val(ttl);

    });
</script>

<script>
    $("#igst<?php echo $i; ?>").blur(function(){

        var ig = $("#igst<?php echo $i; ?>").val();
        if(ig != ''){
            $("#cgst<?php echo $i; ?>").prop('disabled', true);
            $("#sgst<?php echo $i; ?>").prop('disabled', true);
            $("#cgst<?php echo $i; ?>").val('0');
            $("#sgst<?php echo $i; ?>").val('0');
        }

        var unit_ratev = $("#unit_rate<?php echo $i; ?>").val();
        var igst = $("#igst<?php echo $i; ?>").val();
        var gstvi = (unit_ratev*igst)/100;
        var ttliv = +unit_ratev+gstvi;

        $("#gst_value<?php echo $i; ?>").val(gstvi);
        $("#total_value<?php echo $i; ?>").val(ttliv);

    });
</script>

<script>
        $("#igst<?php echo $i; ?>").keyup(function(){
            var b = $("#igst<?php echo $i; ?>").val();
            $("#igstn<?php echo $i; ?>").val(b);
        });
        $("#cgst<?php echo $i; ?>").keyup(function(){
            var b = $("#cgst<?php echo $i; ?>").val();
            $("#cgstn<?php echo $i; ?>").val(b);
        });
        $("#sgst<?php echo $i; ?>").keyup(function(){
            var b = $("#sgst<?php echo $i; ?>").val();
            $("#sgstn<?php echo $i; ?>").val(b);
        });
    </script>

	
            <?php
                $i++; 
                } 
            ?>
            <tr>
                <td colspan="4"><b><button type="button" class="btn btn-success" id="ttl">CLICK TO CALCULATE TOTAL</button></b></td>
                <td><input type="text" name="unit" id="unit" class="form-control" readonly></td>
                <td colspan="3"></td>
                <td><input type="text" name="gstl" id="gstl" class="form-control" readonly></td>
                <td><input type="text" name="ttlamt" id="ttlamt" class="form-control" readonly></td>
            </tr>
            <tr>
                <td colspan="4"><b>STANDARD TERMS AND CONDITIONS</b></td>
                <td colspan="6">
                    <textarea name="terms" id="terms" placeholder="Enter Terms and Conditions" class="form-control"></textarea>
                </td>
            </tr>
        </table>
				

		<?php } ?>
	
	<script>
	    $(document).ready(function() {
	      $('#choose_all_mat').click(function() {
	        $(this.form.elements).filter(':checkbox').prop('checked', this.checked);
            if ($("#choose_all_mat").is(":checked")) {
                $('.tst').removeAttr('readonly');  
            }else{
                $('.tst').attr('readonly', 'readonly');
            }
	      });
	    });
	</script>

    <script>
        $(document).on("click", "#ttl", function() {

            var sum = 0;
            $(".unitadd").each(function(){
                sum += +$(this).val();

            });
            $("#unit").val(sum);
        });
    </script>

    <script>
        $(document).on("click", "#ttl", function() {

            var sum = 0;
            $(".unitgst").each(function(){
                sum += +$(this).val();

            });
            $("#gstl").val(sum);
        });
    </script>

    <script>
        $(document).on("click", "#ttl", function() {

            var sum = 0;
            $(".unitttl").each(function(){
                sum += +$(this).val();

            });
            $("#ttlamt").val(sum);
        });
    </script>
