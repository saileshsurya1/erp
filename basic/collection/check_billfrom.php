<?php
require_once('../auth.php');
require_once('../config.php');

if(isset($_REQUEST['orgn']))
{
	  $orgn = $_REQUEST['orgn'];

?>

 <?php
						 $sql = mysqli_query($con,"SELECT x.*,y.sname FROM pur_address x,prj_state y  WHERE x.addrss_type='Billing Address' AND x.sid=y.id AND x.org_id='$orgn'");
						$count = mysqli_num_rows($sql);
						if($count > 0){?>
							<option value="">PLEASE SELECT</option>
							<?php
						while ($fetch_sql = mysqli_fetch_object($sql)) { ?>
							<option value="<?php echo $fetch_sql->sid;?>"><?php echo $fetch_sql->sname;?></option>
						<?php

					} }
					else {  ?>
						<option value="">NO DATA Found</option>
					<?php } }?>
				
