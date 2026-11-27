<?php 
    require_once('../../auth.php');    
    require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible     
    require_once('../../config.php');     
    include('../../workflownotif.php');   
    include "Rentfunctions.php";
    include('../../approvalmatrixfunction.php');
    require_once '../../new_header.php'; 
?>
<?php
    if(isset($_GET['id'])) // Delete query
    {
        $id = $_GET['id'];
        $del="UPDATE `prj_organisation` SET `status`='0' WHERE `id`=".$id;
        $delsql = mysqli_query($con , $del);
        if($delsql) { 
            $delmsg="Organisation Deleted Successfully.";
        }
    }
?>


<script>
$(document).ready(function() { 
  startclock ();
})
</script>

            <div id="page-wrapper">
            <section class="top-sec">
				<div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                        <h4 class="m-1">Manage Business Organisation</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
                <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>		
					<div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <span><button onClick='javascript:location.href="addorganisation.php"' class="btn btn-success btn-xs" style="font-weight: bold;">ADD BUSINESS ORGANISATION</button>
								</span>
								
								<span style="float:right;">
    								<form name='search' method='get'>
    									<input type='text' name='orgname' placeholder='Organisation Name' autocomplete='off' style="width:130px;" required>
    									<input type='submit' value='Search' class="btn btn-success btn-xs">
    								</form>
								</span>
                                <?php if(isset($_GET['orgname']))	{ // Show Only if Search Action Performed ?>
								<span style="float:right; padding-right:10px;">
								<button onClick='javascript:location.href="mngorganisation.php"' class="btn btn-primary btn-xs">Refresh</button>
								</span>
							<?php } ?>
							</div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead> 
											<tr> 
												<th>#</th>
												<th>Organisation Name</th>
                                                <th>Description</th>
												<th>Letter Head</th>
												<th>Operations</th> 
											</tr> 
										</thead> 
                                        <tbody>
                    <?php
                    // Pagination
                        $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `prj_organisation` where `status`='1'");
                        $total_pages = mysqli_fetch_array($query);
                        $total_pages = $total_pages['num'];
                        
                        $limit = 15;                                 // How many items to show per page    
                        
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
                        
                        $next = $showing_limit + 1;            		// Next page is page + 1
                        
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
                                    for($i = $last_number; $i <= $last_number+2; $i++)
                                
                                    {
                                    $pagination .= '<a href="?page='.$i.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                    }
                                }
                            
                            else
                            {
                                    for($i = $first_number; $i <= $showing_limit; $i++)
                                
                                    {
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
                        
                            if(isset($_GET['orgname'])) // For Search
                                    {
                                
                                    $orgname = mysqli_real_escape_string($con,$_GET['orgname']); // Prevent SQL-Injection
                                    $result = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `organisation` LIKE '%$orgname%' AND `id` != 0  AND `status`='1' ORDER BY `created_on` desc");
                            
                                    }
                                    else // For Normal
                                    {
                        
                                        $result = mysqli_query($con,"SELECT * FROM `prj_organisation` where `status`='1' AND `id` != 0 ORDER BY `created_on` desc limit $start,$limit"); 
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
								<td><?php echo $fetch->organisation; ?></td>
								<td><?php echo $fetch->description; ?></td>
								<td><a href="downloadfile.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->ltrhead_image; ?>"><?php echo $fetch->ltrhead_image; ?></a></td>

								<td>
									<a href="addorganisation.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
								    <!-- <a href="mngorganisation.php?id=<?php // echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');"><b>Delete</b></a> -->
								</td>
							</tr>
                        <?php $i++; } ?>
                        <?php // Error Message For Record Not Found.
                        if(isset($Error_message))
                            {
                        echo "<tr align='center'><td colspan='6'> $Error_message </td></tr>";
                            }
                        ?>
                                        </tbody>
                                    </table>
                        <?php 
                        //Displaying Pagination. 
                        if(!isset($_GET['orgname']))
                            {
                        echo $pagination;
                            } 
                        ?>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>							
				 <!-- //Body Ends Here -->    	
                </div>
             </section>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
            <?php
                require_once('../../new_footer.php');
            ?>
        
             

       

   
