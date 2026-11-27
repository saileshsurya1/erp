<?php   require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include('../conditionsformatrix.php'); ?>
<?php //require_once('../../project/panel/function.php');
error_reporting(0);
$empid = $_SESSION['ERP_SESS_ID'];
 ?>
<!-- Custom CSS -->
<script>
$(document).ready(function() {  
  $('#maintain_table2').DataTable();


});
</script>
               <div class="tab-pane fade in" id="tab_default2">
                <!-- Body Starts Here -->    
            <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>     
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                            
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="maintain_table2">
                                        <thead> 
                                             <tr> 
                        <th>Sl.no</th>
                        <th>Project Name</th>
                        <th>SubProject Name</th>
                        <th>Raised By</th>
                        <th>Created Date</th>
                        <th>Status</th>
                        <th>Operations</th>
                      </tr> 
                                        </thead> 
                                        <tbody>

<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `prj_adtnl_rate_rqst` where `status`='1' ");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
  
    $limit = 20;                                 // How many items to show per page
    
  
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
  
    $next = $showing_limit + 1;               // Next page is page + 1
  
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
    if($_SESSION['ERP_SESS_ID'] == '90') //For Normal
          {
            $test = "SELECT x.*,y.`pname` ,a.`spname`,z.* ,x.`id` as xid  FROM `prj_adtnl_rate_rqst` x, `prj_project` y ,`prj_adtnl_rqst` z ,`prj_subproject` a WHERE x.`stg1_approve` = '0' AND x.`stg2_approve` = '0' AND x.`prj_id` = y.`id` AND  x.`status` = '1' AND x.`unique_id`=z.`unique_id` AND x.`subprj_id`=a.`id`   GROUP BY x.`unique_id` ORDER BY x.`id` DESC limit $start,$limit";
            $result = mysqli_query($con,$test); // Modified later
          }

        elseif($_SESSION['ERP_SESS_ID'] == '16') //For Normal
          {
            $test = "SELECT x.*,y.`pname` ,a.`spname`,z.*,x.`id` as xid  FROM `prj_adtnl_rate_rqst` x, `prj_project` y ,`prj_adtnl_rqst` z ,`prj_subproject` a WHERE x.`stg1_approve` = '1' AND x.`stg2_approve` = '0' AND x.`prj_id` = y.`id` AND  x.`status` = '1' AND x.`unique_id`=z.`unique_id` AND x.`subprj_id`=a.`id` GROUP BY x.`unique_id` ORDER BY x.`id` DESC limit $start,$limit";
            $result = mysqli_query($con,$test); //Modified later
          }
          
    // $total_results = mysqli_num_rows($result);
    // if($total_results == 0) // Set For Record Not Found 
    // {
    //   $Error_message="NO RECORDS FOUND.";
    // }
   
$i=$start; 
    while($fetchp=mysqli_fetch_object($result))
      {

?>
                    <tr>  
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetchp->pname; ?></td> 
                        <td><?php echo $fetchp->spname; ?></td> 

                        <td>
                         <?php
                            $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='".$fetchp->created_by."' ");
                            $fetch_dpr_by=mysqli_fetch_object($dpr_by);
                            echo $fetch_dpr_by->fullname;
                          ?> 
                       </td>
                        

                        <td><?php echo $fetchp->created_on; ?></td>
                        <td>
                          <?php
                           if($fetchp->stg1_approve =='0'){
                            echo "<b style='color:orange;'>Pending Form Akash Mohanty</b>";
                           } else if($fetchp->stg1_approve =='1' && $fetchp->stg2_approve =='0'){
                            echo "<b style='color:orange;'>Pending Form Paresh Kumar Samantray</b>";
                           }
                           else if($fetchp->stg2_approve =='1' && $fetchp->stg1_approve =='1'){
                            echo "<b style='color:green;'>Approved By Paresh Kumar Samantray</b>";
                           }
                           else if($fetchp->stg1_approve =='2'){
                            echo "<b style='color:orange;'>Rechecked By Akash Mohanty</b>";
                           }
                           else if($fetchp->stg2_approve =='2'){
                            echo "<b style='color:orange;'>Rechecked By Paresh Kumar Samantray</b>";
                           }else if($fetchp->stg1_approve =='3'){
                            echo "<b style='color:red;'>Rejected By Akash Mohanty</b>";
                           }
                            else if($fetchp->stg2_approve =='3'){
                            echo "<b style='color:red;'>Rejected By Paresh Kumar Samantray</b>";
                           }
                          ?>
                        </td>
                        <td nowrap>
                          <a href="../project/panel/view_adtnl_rate.php?id=<?php echo $fetchp->xid; ?>&ex=1" style="text-decoration:none;" class="btn btn-success btn-xs"><b>View</b></a>
                        </td>
                    </tr> 
<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='5'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>
                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
<!-- /row ends here -->