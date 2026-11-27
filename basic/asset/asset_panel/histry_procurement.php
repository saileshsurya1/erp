<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['s_d'])) // Delete query
{
 $asset = $_POST['s_d'];
?>
                       <!--  <div class="col-lg-12"> -->
<div class="col-lg-12">
<span style="float: right; margin: 10px;"> <input type="button" name="cancel"  id="cancel"
value="Close" class="btn btn-danger mr-2" >
</span>
</div>
<div class="col-lg-12">
    <div class="table-responsive"></div>
        <table class="table table-striped">
           <?php
            $dueryer = mysqli_query($con,"SELECT x.* ,y.sub_type FROM aset_stock_entry x,aset_item_creation y WHERE x.item_name = y.id AND x.auto_serial = '$asset'");
           
              $ftch_aset_no = mysqli_fetch_object($dueryer);

             if( $ftch_aset_no->sub_type == '6') {
           ?>
            <thead> 
                <tr> 
                    <th>Slno</th>
                    <th>Req No</th>
                    <th>Date</th>
                    <th>Particulars</th>
                    <th>Amount</th>
                    <th>Kms</th>
                    <th>Request By</th>
                    <th>Status</th> 
                </tr> 
            </thead> 
        <?php } else { ?>
            <thead> 
                <tr> 
                    <th>Slno</th>
                    <th>Pr No</th>
                    <th>Date</th>
                    <th>Particulars</th>
                    <th>Amount</th>
                    <th>Used By</th>
                    <th>Status</th> 
                </tr> 
            </thead> 
            <?php  } ?>
            <tbody>
                <?php
                $i =1;
                $dueryer = mysqli_query($con,"SELECT x.* ,y.sub_type FROM aset_stock_entry x,aset_item_creation y WHERE x.item_name = y.id AND x.auto_serial = '$asset'");
                $ftch_aset_no = mysqli_fetch_object($dueryer);

		             if( $ftch_aset_no->sub_type == '6') {
                     	$result = mysqli_query($con,"SELECT x.*,x.status as xstatus,y.* FROM aset_req_details x,aset_maintainance_req y  WHERE y.asset_id  = x.id AND x.asset_id = '$asset' ORDER BY x.id DESC"); 
		                $i=1; 
		                while($fetch=mysqli_fetch_object($result))
		                {
		                ?>
               <tr> 
                    <td><?php echo $i; ?></td>
                    <td><?php echo $fetch->asset_req_no; ?></td>
                    <td><?php echo$fetch->current_date; ?></td>
                    <td>
	                   <?php if ($fetch->change_type == 1) 
	                   {
	                   echo "Oil Change";
	                   }
	                   else{
	                    echo "Tyre Change";
	                   }
	                   ?> 
                    </td>
                	<td><?php echo $fetch->amount_dt; ?></td>
                	<td><?php echo $fetch->reading_km; ?></td>
                 	<?php
			            $abs = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to =y.id AND x.asset_no = '$asset' ORDER BY x.id DESC LIMIT 1"); 
			            $ftch_name = mysqli_fetch_object($abs);
                	?>
                	<td><?php echo $ftch_name->fullname; ?></td>
                	<td><?php if ($fetch->xstatus == 1) 
			                   {
			                   echo "approved";
			                   }
			                   else if ($fetch->xstatus == 6) 
			                   {
			                    echo "rejected";
			                   }
			                   else{
			                    echo "Pending";
			                   }
			                   ?>
               		</td>
              	</tr>
	                <?php $i++; }
	                 $query1 = mysqli_query($con,"SELECT x.*,x.status as xstatus,y.* FROM aset_req_details x,aset_feild_entry_maintain y  WHERE y.aset_id  = x.id AND x.asset_id = '$asset' ORDER BY x.id DESC");
	              
	               		while($fetch_data = mysqli_fetch_object($query1)){
	                ?>
            	<tr>
	                <td><?php echo $i; ?></td>
	                <td><?php echo $fetch_data->asset_req_no; ?></td>
	                <td><?php echo $fetch_data->date; ?></td>
	                <td><?php echo $fetch_data->feild_name; ?></td>
	                <td><?php echo $fetch_data->amount; ?></td>
	                <td></td>
		            <?php
		            $abs = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to =y.id AND x.asset_no = '$asset' ORDER BY x.id DESC LIMIT 1"); 
		            $ftch_name = mysqli_fetch_object($abs);

		            ?>
	                <td><?php echo $ftch_name->fullname; ?></td>
	                <td><?php if ($fetch_data->xstatus == 1) 
	                   {
	                   echo "approved";
	                   }
	                   else if ($fetch_data->xstatus == 6) 
	                   {
	                    echo "rejected";
	                   }
	                   else{
	                    echo "Pending";
	                   }
	                   ?>
       				</td>
                </tr>
                <?Php $i++;} } else{
                // $result = mysqli_query($con,"SELECT x.*,y.name,z.pr_id,z.amount,w.aset_pr_no,w.id,w.created_on,w.status as wstatus,u.* FROM aset_pr_detail as x LEFT JOIN aset_item_creation as y on x.aset_name = y.id LEFT JOIN aset_pr_req_to as z on x.last_id=z.pr_id LEFT JOIN aset_pr as w on x.last_id=w.id LEFT JOIN aset_stock_assaignment as u on z.req_by=u.assaign_to WHERE z.pr_id = '$asset' GROUP BY x.id DESC"); 
                    $result = mysqli_query($con,"SELECT x.id,x.req_by,x.aset_pr_no,x.created_on,x.status as xstatus,y.id,y.last_id,y.aset_name,y.rate,z.id,z.name FROM aset_pr x,aset_pr_detail y,aset_item_creation z WHERE x.id = y.last_id AND y.aset_name = z.id AND x.req_by = $asset ORDER BY x.id DESC");

                $total_results = mysqli_num_rows($result);
                if($total_results == 0) // Set For Record Not Found 
                {
                $Error_message="NO RECORDS FOUND.";
                }

                $i=1; 
                while($fetch=mysqli_fetch_object($result))
                {
                ?>

               <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $fetch->aset_pr_no; ?></td>
                <td><?php echo $fetch->created_on; ?></td>
                <td><?php echo $fetch->name; ?></td>
                <td><?php echo $fetch->rate; ?></td>
            <?php
            $abs = mysqli_query($con,"SELECT x.*,y.fullname,z.aset_name,z.last_id FROM aset_pr x,mstr_emp y,aset_pr_detail z WHERE x.req_by =y.id AND x.req_by=$asset AND x.id=$fetch->last_id"); 
            
            while($ftch_name = mysqli_fetch_object($abs)){
            	$name = $ftch_name->fullname;
                  }
                ?>
                <td><?php echo $name;?></td>
                <td><?php if ($fetch->xstatus == 1) 
                   {
                   echo "approved";
                   }
                    elseif ($fetch->xstatus == 6) 
                   {
                    echo "rejected";
                   }
                   elseif ($fetch->xstatus == 3) 
                   {
                    echo "rechecked";
                   }
                   elseif ($fetch->xstatus == 4) 
                   {
                    echo "hold";
                   }
                   else{
                    echo "Pending";
                   }
                   ?>
               </td>
           </tr>
               <?Php $i++;} } ?>
                <?php // Error Message For Record Not Found.
                if(isset($Error_message))
                {
                echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";
                }
                ?>
            </tbody>
            </table>
      </div>
  </div>
</div>
<?php } ?>
<script type="text/javascript">
$(document).ready(function(){
   $("#cancel").click(function(){
	   $("#procurement_history").hide();
		   $("#upmaintain").click(function(){
		   $("#maintain_history").show();
		});
    });
});
    </script>