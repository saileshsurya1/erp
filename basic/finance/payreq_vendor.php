<?php include("../config.php"); ?>

<div class="table-responsive">
	<table class="table table-striped">
		<thead> 
			<tr> 
				<th>#</th>
				<th>Request Date</th>
				<th>Vendor Name</th>
				<th>Project Name</th>
				<th>Sub-Project Name</th>
				<th>Required Amount</th>
				<th>Created By</th>
				<th>Operations</th>
			</tr>
		</thead>

		<tbody>

<?php
// Pagination
	if(isset($_POST['trtype'])) {
		$transactype = mysqli_real_escape_string($con, $_POST['trtype']);

		$query = mysqli_query($con, "SELECT COUNT(*) as `num` from `fin_payment_request` WHERE `transactyp`='Vendor' AND `status`='1'");

		$total_pages = mysqli_fetch_array($query);
		$total_pages = $total_pages['num'];

		$limit = 50;                                 // How many items to show per page


		if(isset($_GET['page'])) { 
			$page = $_GET['page'];
		} else {
			$page = 0;
		}

		if($page) 
		$start = ($page - 1) * $limit;          // First item to display on this page
		else
		$start = 0;                             // If no page var is given, set start to 

		/* Setup page vars for display. */
		if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
		$prev = $page - 1;                          // Previous page is page - 1

		$first_number = $prev+1;                    // Mid Portion 
		$showing_limit = $first_number+2;           // Pagination

		$next = $showing_limit + 1;                 // Next page is page + 1

		$lastpage = ceil($total_pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
		$last_number = $lastpage-2;

		$pagination = "";

		if($lastpage > 1)
		{   
			$pagination .= "<div class=\"pagination\">";

			// Previous button
			if ($page > 1) 
			{
				$pagination.= "<a href=\"?page=1\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
				$pagination.= "<a href=\"?page=$prev\">« Previous</a> &nbsp;&nbsp;&nbsp;";
			}
			else
			{
				$pagination.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
				$pagination.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 
			}


			if ($page > $last_number)
			{
				for($i = $last_number; $i <= $last_number+2; $i++) {
					$pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
				}
			}

			else {
				for($i = $first_number; $i <= $showing_limit; $i++) {
					$pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
				}
			}

			// Next button
			if ($page < $last_number)
			{
				$pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
				$pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
			}
			else
			{
				$pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
				$pagination.= "<span class=\"disabled\">Last »|</span>";
			}

			$pagination.= "</div>\n";       
		}

		// if(isset($_GET['lnaccsearch'])) // For Search
		// {
		// 	$lnaccsearch = mysqli_real_escape_string($con,$_GET['lnaccsearch']); // Prevent SQL-Injection

		// 	$result = mysqli_query($con,"SELECT x.*, y.fullname FROM `fin_loan` x, `mstr_emp` y WHERE `laccn` LIKE '%$lnaccsearch%' AND x.`created_by`=y.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC");
		// }

		else // For Normal
		{
			$result = mysqli_query($con,"SELECT x.*, y.*, z.fullname, y.reqnum as `request_number` FROM `fin_payment_request` x, `fin_payment_request_vendor` y, `mstr_emp` z WHERE x.`reqnum`=y.`reqnum` AND x.`reqbyid`=z.`id` AND x.`status`='1' ORDER BY x.`created_on` DESC limit $start,$limit");
		}

		$total_results = mysqli_num_rows($result);
		if($total_results == 0) // Set For Record Not Found
		{
			$Error_message="NO RECORDS FOUND.";
		}

		$i=$start;
		while($fetch=mysqli_fetch_object($result))
		{
?>
			<tr>
				<td><?php echo $i; ?></td>
				<td><?php echo $fetch->laccn; ?></td>
				<td><?php echo $fetch->sancdt; ?></td>
				<td><?php echo $fetch->intrate." %"; ?></td>
				<td><?php echo $fetch->eminum; ?></td>
				<td><?php echo $fetch->emistdt; ?></td>
				<td><?php echo $fetch->fullname; ?></td>
				<td>
					<a href="addloan.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
					<a href="vwloan.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
				</td>
			</tr>

<?php $i++; } } ?>
<?php // Error Message For Record Not Found.
	if(isset($Error_message))
	{
		echo "<tr align='center'><td colspan='8'> $Error_message </td></tr>";
	}
?>
		</tbody>
	</table>
<?php 
	//Displaying Pagination. 
	if(!isset($_GET['lnaccsearch']))
	{
		// echo $pagination;
	}
?>
</div>
<!-- /.table-responsive -->