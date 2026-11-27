<?php 
// this file also used to add value after security type changed 
require_once('../auth.php');
require_once('../config.php'); 	

$fin_sts = $_POST['fin_sts'];
$cashrange = $_POST['cashrange'];
echo $_POST['incid'];
if($fin_sts == 1 && $cashrange == ''){?>
	<legend style="margin-left: 15px;"><h5 style="color: #18a0a0;"><strong>Approval In Financial With Cash Range</strong></h5></legend><div class="row" style="margin-left: 10px;"><div class="col-lg-4 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="minamt">Minimum Amount</label><br><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="text" class="form-control" name="minamt[]" id="minamt'+x+'" value="₹ 0.00" placeholder="" autocomplete="off" readonly><input type="hidden" name="is_fixed" id="is_fixed" value="1"><input type="hidden" name="status" id="status" value="'+x+'"></div></div></div><div class="col-lg-4 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="maxamt">Maximum Amount</label><br><div class="input-group"><span class="input-group-addon"><i class="fa fa-rupee"></i></span><input type="number" step="0.01" class="form-control" name="maxamt[]" id="maxamt'+x+'" placeholder="₹ 0.00" autocomplete="off"></div><div class="col-md-12" id="errormaxamt'+x+'" style="display:none;" align="center"><strong style="color:red;font-size: 12px;" id="maxamt_msg'+x+'"></strong></div></div></div></div><div class="col-lg-12"></div></div></div></div>
<?php } ?>

