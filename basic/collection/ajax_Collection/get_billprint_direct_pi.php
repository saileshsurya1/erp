<?php require_once('../../config.php'); 

if( isset($_REQUEST['bill_against_id'])){
	$uniq_id = $_REQUEST['uniq_id'];
	$bill_against = $_REQUEST['bill_against_id'];

    $state_frm = $_REQUEST['state_frm'];
    $state_to  = $_REQUEST['state_to'];
	
    if(isset($_POST['temp_row_id'])){
        $temp_row_id=$_POST['temp_row_id'];
        if($bill_against==1 || $bill_against==2){
            if(isset($_POST['bill_type']) && $_POST['bill_type']=='EI'){
            $get_data = mysqli_query($con,"SELECT * FROM  prj_amt_details_ei WHERE unique_id='".$uniq_id."' AND id='".$temp_row_id."'");
            }else{
            $get_data = mysqli_query($con,"SELECT * FROM  prj_amt_details WHERE unique_id='".$uniq_id."' AND id='".$temp_row_id."'");   
            }
        }else{
            if(isset($_POST['bill_type']) && $_POST['bill_type']=='EI'){
            $get_data = mysqli_query($con,"SELECT * FROM  prj_amt_trial_details_ei WHERE unique_id='".$uniq_id."' AND id='".$temp_row_id."' ");
            }else{
            $get_data = mysqli_query($con,"SELECT * FROM  prj_amt_trial_details WHERE unique_id='".$uniq_id."' AND id='".$temp_row_id."' "); 
            }
        }
        $tbl_r = $get_data->num_rows;
        $fetch_olddata=mysqli_fetch_object($get_data);
        if($bill_against==1 || $bill_against==2){
            $desc= $fetch_olddata->bms_desc;
            $basic_percent=$fetch_olddata->basic_percent;
        }else{
            $desc= $fetch_olddata->trial_desc;
            if(isset($_POST['bill_type']) && $_POST['bill_type']=='EI'){
            $basic_percent=$fetch_olddata->basic_req_prcnt;
            }else{
            $basic_percent=$fetch_olddata->basic_raise_prcnt; 
            }
        }
        $tax_amount=$fetch_olddata->total_unit*$fetch_olddata->rate;
        $old_igst=$fetch_olddata->igst;
        $old_cgst=$fetch_olddata->cgst;
        $old_sgst=$fetch_olddata->sgst;
        $old_uom=$fetch_olddata->uom;
    ?>
    
    <?php  
    }else{
        $sub_prj_id = $_REQUEST['sp_id'];
        $prj_id  = $_REQUEST['proj_id'];
        $client_gst  = $_REQUEST['clnt_gst'];
        $state_gst  = $_REQUEST['st_gst'];
        $state_frm = $_REQUEST['state_frm'];
        $state_to  = $_REQUEST['state_to'];
        $tbl_r = $_REQUEST['tbl_r'];
        $client_gst_1 = substr($client_gst, 0, 2);
	    $state_gst_1 = substr($state_gst, 0, 2);
        $i=$tbl_r;
        
    }
    $igst_pntr_css= ( ($state_frm == $state_to) ) ? "pointer-events: none;opacity:0.4;" : '' ; 
	$cgst_sgst_css= ( ($state_frm != $state_to) ) ? "pointer-events: none;opacity:0.4;" : '' ;
	?>
    <input type="hidden" name="bill_against" id="bill_against" value="<?php echo $bill_against;?>">
    <input type="hidden" name="uniqueid" id="uniqueid" value="<?php echo $uniq_id;?>">
    <input type="hidden" name="tbl_r" id="tbl_r" value="<?php echo $tbl_r;?>">
    <?php if(!isset($_POST['temp_row_id'])){?>
    <div class="row">
    <div class="col-lg-12"><input type="button" class="btn btn-success" id="add" value="ADD ROW"></div>
    </div>
    <?php }?>
	<table class="table table-striped" id="df">
		<thead>
			<tr> 
				<th>PRODUCT DESCRIPTION</th>
                <th>UMO</th>
				<th>BASIC RAISE %</th>
				<th>TOTAL UNIT</th>
				<th>RATE</th>
				<th>TAXABLE AMOUNT</th>
				<th>IGST</th>
				<th>CGST</th>
				<th>SGST</th>
				<th>GST VALUE</th>
				<th colspan="2">AMOUNT</th>
			</tr> 
		</thead> 
		<tbody id="ad_rw">
			<?php 
                if(isset($_POST['temp_row_id']) && $_POST['temp_row_id']!=""){
                ?>
                <input type="hidden" name="temp_row_id" id="temp_row_id" value="<?php echo $_POST['temp_row_id'];?>">
                <?php
                for($i=1;$i<=$tbl_r;$i++) {
                ?>
                <tr id="rw<?php echo $i?>">
                    <td>
                        <input type="hidden" name="sl_no<?php echo $i;?>" id="sl_no<?php echo $i;?>" value="<?php echo $i;?>" class="sl_no">
                        <textarea class="form-control" name="bms_desc<?php echo $i;?>" id="bms_desc<?php echo $i;?>"><?php if(isset($_POST['temp_row_id'])){echo $desc;}?></textarea>
                    </td>

                    <td>
                        <select class="form-control" name="uom<?php echo $i;?>" id="uom<?php echo $i;?>">
                            <option value="">SELECT UOM</option> 
                            <?php
                            $sql_uom = "SELECT `id`,`name` FROM `target_mstr_uom` WHERE `tar_cat` = '1'";
                            $res_uom = mysqli_query($con,$sql_uom);
                            while ($fetch_uom = mysqli_fetch_object($res_uom)) {
                                if(isset($_POST['temp_row_id'])){
                                    $old_uom = $fetch_olddata->uom;
                                    if($old_uom==$fetch_uom->id){
                                        $selected="selected";
                                    }else{
                                        $selected="";
                                    }
                                }
                            ?>
                            <option value="<?php echo $fetch_uom->id;?>" <?php echo $selected;?>><?php echo $fetch_uom->name;?></option>
                            <?php 
                            }
                            ?>
                        </select>
                    </td>

                    <td>
                        <input type="text" class="form-control" name="basc_raise<?php echo $i;?>" id="basc_raise<?php echo $i;?>" placeholder="In Percentage"  onkeyup="calculate_taxble_amt('<?= $i ?>');" value="<?php if(isset($_POST['temp_row_id'])){echo $basic_percent;}?>">
                    </td>

                    <td>
                        <input type="text" name="total_unit<?php echo $i;?>" id="total_unit<?= $i; ?>" class="form-control total_unit" onkeyup="calculate_taxble_amt('<?= $i ?>');" autocomplete="off" value="<?php if(isset($_POST['temp_row_id'])){echo $fetch_olddata->total_unit;}?>">
                    </td>

                    <td>
                        <input type="text" class="form-control rate" name="rate<?php echo $i;?>" id="rate<?= $i; ?>" onkeyup="calculate_taxble_amt('<?= $i ?>');" autocomplete="off" value="<?php if(isset($_POST['temp_row_id'])){echo $fetch_olddata->rate;}?>">
                    <td>
                        <input type="text" class="form-control tax_amount" name="tax_amount<?php echo $i;?>" id="tax_amount<?= $i; ?>" value="<?php if(isset($_POST['temp_row_id'])){echo $tax_amount;}?>" readonly>
                    </td>

                    <td>
                        <select class="form-control gst_select" name="igst<?php echo $i;?>" id="igst<?= $i; ?>"  onchange="calculate_GST('<?= $i ?>');" style="<?= $igst_pntr_css ?>">
                            <option value="">SELECT IGST</option>
                            <?php
                            $sql_igst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Integrated' AND `iotyp` = 'Output'";
                            $res = mysqli_query($con,$sql_igst);
                            while ($fetch_igst = mysqli_fetch_object($res)) {
                            if(isset($_POST['temp_row_id'])){
                                $old_igst = $fetch_olddata->igst;
                                if($old_igst==$fetch_igst->id){
                                    $selected="selected";
                                }else{
                                    $selected="";
                                }
                                
                            }

                            ?>
                            <option value="<?php echo $fetch_igst->id;?>" <?php echo $selected;?>><?php echo $fetch_igst->gstslab;?></option>
                            <?php } ?>
                        </select>
                    </td>

                    <td>
                        <select class="form-control gst_select" name="cgst<?php echo $i;?>" id="cgst<?= $i; ?>" onchange="calculate_GST('<?= $i ?>');">

                            <option value="">SELECT CGST</option>

                            <?php
                            $sql_cgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Central' AND `iotyp` = 'Output'";
                            $res1 = mysqli_query($con,$sql_cgst);
                            while($fetch_cgst = mysqli_fetch_object($res1)) {
                                if(isset($_POST['temp_row_id'])){
                                    $old_cgst = $fetch_olddata->cgst;
                                    if($old_cgst==$fetch_cgst->id){
                                        $selected="selected";
                                    }else{
                                        $selected="";
                                    }
                                    
                                }
                            ?>
                            <option value="<?php echo $fetch_cgst->id;?>" <?php echo $selected;?>><?php echo $fetch_cgst->gstslab;?></option>
                            <?php } ?>
                        </select>
                    </td>

                    <td>
                        <select class="form-control gst_select" name="sgst<?php echo $i;?>" id="sgst<?= $i; ?>"  style="pointer-events: none;opacity: 0.4;" >

                            <option value="">SELECT SGST</option>

                            <?php
                            $sql_sgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'State' AND `iotyp` = 'Output'";
                            $res2 = mysqli_query($con,$sql_sgst);
                            while($fetch_sgst = mysqli_fetch_object($res2)) {
                                if(isset($_POST['temp_row_id'])){
                                    $old_sgst = $fetch_olddata->sgst;
                                    if($old_sgst==$fetch_sgst->id){
                                        $selected="selected";
                                    }else{
                                        $selected="";
                                    }
                                }
                            ?>	
                                <option value="<?php echo $fetch_sgst->id;?>" <?php echo $selected;?>><?php echo $fetch_sgst->gstslab;?></option>
                            <?php } ?>
                        </select>
                    </td>

                    <td>
                        <input type="text" name="gst_val<?php echo $i;?>" id="gst_val<?= $i ?>" class="form-control gst_val"  readonly value="<?php if(isset($_POST['temp_row_id'])){echo $fetch_olddata->gst_val;}?>">
                    </td>

                    <td>
                        <input type="text" name="amount<?php echo $i;?>" id="amount<?= $i ?>" class="form-control amount" readonly value="<?php if(isset($_POST['temp_row_id'])){echo $fetch_olddata->amount;}?>">
                    </td>
                </tr>
			<?php }}else{?>
                <input type="hidden" name="temp_row_id" id="temp_row_id" value="">
                <tr id="rw<?php echo $i?>">
                    <td>
                        <input type="hidden" name="sl_no<?php echo $i;?>" id="sl_no<?php echo $i;?>" value="<?php echo $i;?>" class="sl_no">
                        <textarea class="form-control" name="bms_desc<?php echo $i;?>" id="bms_desc<?php echo $i;?>"></textarea>
                    </td>

                    <td>
                        <select class="form-control" name="uom<?php echo $i;?>" id="uom<?php echo $i;?>">
                            <option value="">SELECT UOM</option> 
                            <?php
                            $sql_uom = "SELECT `id`,`name` FROM `target_mstr_uom` WHERE `tar_cat` = '1'";
                            $res_uom = mysqli_query($con,$sql_uom);
                            while ($fetch_uom = mysqli_fetch_object($res_uom)) {
                            ?>
                            <option value="<?php echo $fetch_uom->id;?>"><?php echo $fetch_uom->name;?></option>
                            <?php 
                            }
                            ?>
                        </select>
                    </td>

                    <td>
                        <input type="text" class="form-control" name="basc_raise<?php echo $i;?>" id="basc_raise<?php echo $i;?>" placeholder="In Percentage" onkeyup="calculate_taxble_amt('<?= $i ?>');" value="">
                    </td>

                    <td>
                        <input type="text" name="total_unit<?php echo $i;?>" id="total_unit<?= $i; ?>" class="form-control total_unit" onkeyup="calculate_taxble_amt('<?= $i ?>');" autocomplete="off" value="">
                    </td>

                    <td>
                        <input type="text" class="form-control rate" name="rate<?php echo $i;?>" id="rate<?= $i; ?>" onkeyup="calculate_taxble_amt('<?= $i ?>');" autocomplete="off" value="">
                    <td>
                        <input type="text" class="form-control tax_amount" name="tax_amount<?php echo $i;?>" id="tax_amount<?= $i; ?>" value="" readonly>
                    </td>

                    <td>
                        <select class="form-control gst_select" name="igst<?php echo $i;?>" id="igst<?= $i; ?>"  onchange="calculate_GST('<?= $i ?>');"  style="<?= $igst_pntr_css ?>">
                            <option value="">SELECT IGST</option>
                            <?php
                            $sql_igst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Integrated' AND `iotyp` = 'Output'";
                            $res = mysqli_query($con,$sql_igst);
                            while ($fetch_igst = mysqli_fetch_object($res)) {
                            ?>
                            <option value="<?php echo $fetch_igst->id;?>"><?php echo $fetch_igst->gstslab;?></option>
                            <?php } ?>
                        </select>
                    </td>

                    <td>
                        <select class="form-control gst_select" name="cgst<?php echo $i;?>" id="cgst<?= $i; ?>" onchange="calculate_GST('<?= $i ?>');" style="<?= $cgst_sgst_css ?>">

                            <option value="">SELECT CGST</option>

                            <?php
                            $sql_cgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Central' AND `iotyp` = 'Output'";
                            $res1 = mysqli_query($con,$sql_cgst);
                            while($fetch_cgst = mysqli_fetch_object($res1)) {
                            ?>
                            <option value="<?php echo $fetch_cgst->id;?>"><?php echo $fetch_cgst->gstslab;?></option>
                            <?php } ?>
                        </select>
                    </td>

                    <td>
                        <select class="form-control gst_select" name="sgst<?php echo $i;?>" id="sgst<?= $i; ?>"  style="pointer-events: none;opacity: 0.4;" >

                            <option value="">SELECT SGST</option>

                            <?php
                            $sql_sgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'State' AND `iotyp` = 'Output'";
                            $res2 = mysqli_query($con,$sql_sgst);
                            while($fetch_sgst = mysqli_fetch_object($res2)) {
                            ?>	
                                <option value="<?php echo $fetch_sgst->id;?>"><?php echo $fetch_sgst->gstslab;?></option>
                            <?php } ?>
                        </select>
                    </td>

                    <td>
                        <input type="text" name="gst_val<?php echo $i;?>" id="gst_val<?= $i ?>" class="form-control gst_val"  readonly value="">
                    </td>

                    <td>
                        <input type="text" name="amount<?php echo $i;?>" id="amount<?= $i ?>" class="form-control amount" readonly value="">
                    </td>
                    <td><input type="button" name="remove" id="<?php echo $i;?>" class="btn btn-danger btn_remove" value="X"></td>
                </tr>
            <?php }?>
        </tbody>
    </table>
				

<script type="text/javascript">
	$(document).ready(function(){

		// $('.bill_unit').prop("readonly",true);

	  	$(".rate, .req_gst_pay, .req_basic_pay, .bill_unit").keypress(function(event) {
	      	return isNumberKey(event);
	  	});
        

	});
</script>
<script>
      $(document).ready(function(){
        var dtl_no=$("#tbl_r").val()
        var i=dtl_no;
        $('#add').click(function(){
        i++;
        $('#ad_rw').append('<tr id="rw'+i+'"><td><input type="hidden" name="sl_no'+i+'" id="sl_no'+i+'" value="'+i+'" class="sl_no"><textarea class="form-control" name="bms_desc'+i+'" id="bms_desc'+i+'"></textarea></td><td><select class="form-control" name="uom'+i+'" id="uom'+i+'"><option value="">SELECT UOM</option><?php $sql_uom = "SELECT `id`,`name` FROM `target_mstr_uom` WHERE `tar_cat` = '1'";$res_uom = mysqli_query($con,$sql_uom); while ($fetch_uom = mysqli_fetch_object($res_uom)) { ?><option value="<?php echo $fetch_uom->id;?>"><?php echo $fetch_uom->name;?></option><?php }?></select></td><td><input type="text" class="form-control" name="basc_raise'+i+'" id="basc_raise'+i+'" placeholder="In Percentage" onkeyup="calculate_taxble_amt('+i+');" value=""></td><td><input type="text" name="total_unit'+i+'" id="total_unit'+i+'" class="form-control total_unit" onkeyup="calculate_taxble_amt('+i+');" autocomplete="off" value=""></td><td><input type="text" class="form-control rate" name="rate'+i+'" id="rate'+i+'" onkeyup="calculate_taxble_amt('+i+');" autocomplete="off" value=""><td><input type="text" class="form-control tax_amount" name="tax_amount'+i+'" id="tax_amount'+i+'" value="" readonly></td><td><select class="form-control gst_select" name="igst'+i+'" id="igst'+i+'"  onchange="calculate_GST('+i+');"  style="<?= $igst_pntr_css ?>"><option value="">SELECT IGST</option><?php $sql_igst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Integrated' AND `iotyp` = 'Output'";$res = mysqli_query($con,$sql_igst);while ($fetch_igst = mysqli_fetch_object($res)) {?><option value="<?php echo $fetch_igst->id;?>"><?php echo $fetch_igst->gstslab;?></option><?php } ?></select></td><td><select class="form-control gst_select" name="cgst'+i+'" id="cgst'+i+'" onchange="calculate_GST('+i+');" style="<?= $cgst_sgst_css ?>"><option value="">SELECT CGST</option><?php $sql_cgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'Central' AND `iotyp` = 'Output'";$res1 = mysqli_query($con,$sql_cgst);while($fetch_cgst = mysqli_fetch_object($res1)) {?><option value="<?php echo $fetch_cgst->id;?>"><?php echo $fetch_cgst->gstslab;?></option><?php } ?></select></td><td><select class="form-control gst_select" name="sgst'+i+'" id="sgst'+i+'"  style="pointer-events: none;opacity: 0.4;" ><option value="">SELECT SGST</option><?php $sql_sgst = "SELECT `id`,`gstslab` FROM `fin_gst_slab` WHERE `taxtyp` = 'State' AND `iotyp` = 'Output'";$res2 = mysqli_query($con,$sql_sgst);while($fetch_sgst = mysqli_fetch_object($res2)) {?>	<option value="<?php echo $fetch_sgst->id;?>"><?php echo $fetch_sgst->gstslab;?></option><?php } ?></select></td><td><input type="text" name="gst_val'+i+'" id="gst_val'+i+'" class="form-control gst_val"  readonly value=""></td><td><input type="text" name="amount'+i+'" id="amount'+i+'" class="form-control amount" readonly value=""></td><td><input type="button" name="remove" id="'+i+'" class="btn btn-danger btn_remove" value="X"></td></tr>');
        $('#tbl_r').val(i);
        });
      $(document).on('click', '.btn_remove', function(){
      var button_id = $(this).attr("id"); 
      $('#rw'+button_id+'').remove();
        });
      });
</script>
<?php 
if(isset($_POST['temp_row_id'])){ 
?>
<script type="text/javascript">
	$(document).ready(function(){
    var bms_id = "<?php echo $tbl_r;?>"
    calculate_GST(bms_id);
	});
</script>
<?php }?>
<?php 
}
?>







