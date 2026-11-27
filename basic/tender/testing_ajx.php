<?php include("../config.php"); ?>
<?php
	if(isset($_POST['ts_id']))  {
$id = $_POST['ts_id']; 
//echo $id;
	
?>
          <div class="panel panel-default">
                <div class="panel-heading">
                </div>

                <!-- /.panel-heading -->
                <div class="panel-body">
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead>
                     <tr>
                          <th>#</th>
                          <th>Tender Number</th>
                          <th>Sample Name</th>
                          <th>Testing Start Dt</th>
                          <th>Testing Complete Dt</th>
                          <th>Attachment</th>
                          <th>Operations</th>
                      </tr>
                     </thead>
                            
                    <tbody>
<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num`, x.*,y.`fullname`, x.`id` as r_id FROM `tend_testing_tst_folwup` x, `mstr_emp` y WHERE x.`testengg`= y.`id`AND x.`tst_id`='$id' AND x.`status`='1'");

    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
    //echo $total_pages;
  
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
  
    if(isset($_GET['tndrnum'])) // For Search
    {
          
      $tndrnum = mysqli_real_escape_string($con,$_GET['tndrnum']); // Prevent SQL-Injection

      $result = mysqli_query($con,"SELECT x.*,y.fullname FROM `tend_testing_tst_folwup` x, `mstr_emp` y  WHERE x.`tend_num` LIKE '%$tend_num%' AND x.`testengg`=y.`id` AND x.`tst_id`='$id' AND x.`status`='1' ORDER BY X.`created_on` DESC");
    }

    else // For Normal
    {

  $result = mysqli_query($con,"SELECT x.*, y.`fullname`, x.`id` as ts_id FROM `tend_testing_tst_folwup` x, `mstr_emp` y  WHERE x.`testengg`=y.`id` AND x.`tst_id`='$id' AND x.`status`='1' ORDER BY x.`created_on` DESC limit $start,$limit");
    }
          
    $total_results = mysqli_num_rows($result);
    
    if($total_results == 0) // Set For Record Not Found
    {
      $Error_message="NO RECORDS FOUND";
    }
   
    $i=$start;
    while($fetch=mysqli_fetch_object($result))
    {
?>
              <tr>
               <td><?php echo $i; ?></td>
                <td><?php echo $fetch->tend_num; ?></td>
                <td><?php echo $fetch->tsmpname; ?></td>
                <td><?php echo $fetch->tststrdt; ?></td>
                <td><?php echo $fetch->cmplt_date; ?></td>
                <td><a style="text-decoration: none;" href="dwnl_testingfollowup.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->uplode_tf; ?>"><strong><?php echo $fetch->uplode_tf; ?></strong></a></td>
                <td><button type="button" class="btn btn-danger btn-xs" name="followupts" id="followupts<?php echo $fetch->ts_id; ?>" style="margin-right:5px;float: right;">Follow up</button></td>
              </tr>
<script>
// This Script is Dynamic Hide/Show for "Tracking Report" Table.
$(document).ready(function(){
    $("#tstdetail<?php echo $fetch->ts_id; ?>").hide();
  $("#followupts<?php echo $fetch->ts_id; ?>").click(function(){
    $("#tstdetail<?php echo $fetch->ts_id; ?>").show();
  });
  $("#ftmessage<?php echo $fetch->ts_id; ?>").click(function(){
    $("#tstdetail<?php echo $fetch->ts_id; ?>").hide();
  });
});
</script>



                              <tr> 
                      <td colspan='12'>
                      <table class="table table-striped" id="tstdetail<?php echo $fetch->ts_id; ?>" border='5' bordercolor="darkred">
                        <tr>

                        <td colspan='6'>
                        </td>
                        </tr>
                        <tr> 
                        <th>#</th> 
                        <th>Creation Date</th>
                         <th>Message By</th>
                        <th>Message</th>
                        <th><button id="ftmessage<?php echo $fetch->ts_id; ?>" class="btn btn-danger btn-xs"><strong>Close</strong></button></th>
                        <th></th>

                        </tr>
                        
    
<?php   
$qryftst = mysqli_query($con, "SELECT x.*, y.fullname, DATE(x.created_on) as cdate FROM `tend_testing_tst_folwup_msgs` x, `mstr_emp` y where x.tmsg_by = y.id AND `ft_id` =". $fetch->id." ORDER BY `id` DESC");



              

$p = 1;

 while($fch_tflwup = mysqli_fetch_object($qryftst))

    {

?>   

                        <tr> 
                        <td><?php echo $p; ?></td> 
                        <td ><?php echo $fch_tflwup->cdate; ?></td>
                        <td><?php echo $fch_tflwup->fullname; ?></td>
                        <td><?php echo $fch_tflwup->folw_tst_msg; ?></td>
                        <td></td>
                        <td>&nbsp;</td>                       
                        </tr> 

                        

 <?php $p++; }  ?> 

                        </table> 

                      </td>     

                    </tr> 

                 

<?php $i++; } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
    }
?>
            </tbody>
        </table>
<?php 
//Displaying Pagination. 
 if(!isset($_GET['tend_num']))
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



                        <?php } ?>