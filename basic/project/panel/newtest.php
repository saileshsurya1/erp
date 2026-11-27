<?php require_once('../../config.php'); ?>

<table class="table table-striped">
                                        <thead> 
											<tr> 
												<th>Sl.no</th>
												<th>LOA/ PO No</th>
												<th>Project Name</th>
												<th>Client Name</th>
                                                <th>Order Received Date</th>
                                                <th>Operations</th>  
											</tr> 
										</thead> 
                                        <tbody>


<?php
				// $result = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY `client_name` ASC limit $start,$limit"); // Original one
				$fe = "SELECT x.*,y.* FROM `prj_project` x , `prj_order` y WHERE x.id = y.project_name AND y.status ='1' ORDER BY y.`id` DESC limit 10";
                $re = mysqli_query($con,$fe);
				
					
		$total_results = mysqli_num_rows($re);
		if($total_results == 0) // Set For Record Not Found 
		{
			$Error_message="NO RECORDS FOUND.";
		}
	 
$i=1; 
    while ($ne = mysqli_fetch_object($re))
	    {
?>
	                                    <tr> 
												<td><?php echo $i; ?></td> 
												<td><?php echo $ne->pono; ?></td>
												<td><?php echo $ne->pname; ?></td>
                                                <td><?php echo $ne->client_name; ?></td>
                                                <td><?php echo $ne->received_date; ?></td>
												<td>
                                                    <a href="vw_order.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                                                    <!-- <a href="edit_receipt.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a> -->
												    <!-- <a href="view_orders.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b> </a> -->

                                                    <a href="bill_material.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>ADD BOM</b> </a>
                                                    
												</td>
										</tr> 
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='4'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table><br><br><br>


                                    

                              