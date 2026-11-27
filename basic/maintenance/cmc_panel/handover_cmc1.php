<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['s_d1'])) // Delete query
{
 $id = $_POST['s_d1'];
 $sub_id = $_POST['p_id1'];


 
?>

                       <!--  <div class="col-lg-12"> -->
<!-- <div class="col-lg-12">
<span style="float: right; margin: 10px;"> <input type="button" name="cancel"  id="cancel"
value="Close" class="btn btn-danger mr-2" >
</span>
</div> -->
<div class="panel panel-default">
  <div class="panel-body">
      <div class="col-lg-12">

      <div class="table-responsive">

      </div>

            <table class="table table-striped">


              <thead> 
                <tr> 
                <th>Slno</th>
                <th> Distict</th>
                <th>Block</th>
                <th>GP</th>
               
                <th>Habitat</th>
                <th>Unit No</th> 
               
                <th>Completed Unit</th>
                <th>Handover</th>
                <th>Pending</th>
                <!-- <th>Review</th> -->
                <th>Raise Unit</th>
                <th>Tr St</th>
                <th>Tr Comp</th>
                <th>Status</th>
                <th>Operation</th>
                </tr> 
            </thead>                  
            <tbody>
           <?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num`,x.*,y.* FROM `main_prj_details` x, `main_prj` y WHERE x.p_id = y.id  ");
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
               // if(isset($_GET['spname'])) // For Search
               //      {
               //  $spname = mysqli_real_escape_string($con,$_GET['spname']); // Prevent SQL-Injection
               //  $result = mysqli_query($con,"SELECT x.*, y.sub_type,z.* FROM  aset_stock_entry  x, aset_item_creation  y, vw_aset_stock_assaignment z WHERE  z.asset_no = '$asset' AND x.item_name = y.id AND x.auto_serial = z.asset_no AND z.fullname LIKE '%$spname%'  ORDER BY z.id DESC"); 
               //      }
                // else // For Normal
                //     {
                $result = mysqli_query($con,"SELECT x.*,y.* FROM `main_prj_details` x, `main_prj` y WHERE x.p_id = y.id AND y.project = '$id' AND y.sub_project = '$sub_id' GROUP BY x.habitat  limit $start,$limit"); 
                    // }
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
  <td><?php echo $i;?></td>
  <td><?php 
   $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$fetch->dist."'");
    $f_dist_name = mysqli_fetch_object($dist_name);
    echo $f_dist_name->distname;
   ?></td>
    <td><?php 
  $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch->block."'");
  $f_block_name = mysqli_fetch_object($block_name);
    echo $f_block_name->blockname;
   ?></td>
   <td> 
    <?php
 
  $gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch->gp."'");
  $f_gp_name = mysqli_fetch_object($gname);
  echo $f_gp_name->gpname;
  ?>
  
   </td>
   <td><?php echo $fetch->habitat;?></td>
   <td><?php echo $fetch->unit_no;?></td>
    <td><?php echo $fetch->complet_unit;?></td>
    <td><?php
         $hand_over = mysqli_query($con,"SELECT sum(accept) as sum_accept FROM `main_accept` WHERE  `p_id` = '$id' AND`s_id` = '$sub_id' AND `habitat` = '$fetch->habitat'");
         if(mysqli_num_rows($hand_over)>0)
         {
            $fetch_handover = mysqli_fetch_object($hand_over);
            echo $fetch_handover->sum_accept;
         }
         ?></td>
    <td><?php echo $fetch->complet_unit-$fetch_handover->sum_accept;?></td>
    <!-- <td>
      <?php
         $review = mysqli_query($con,"SELECT sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$id' AND`s_id` = '$sub_id' AND `habitat` = '$fetch->habitat'");
         if(mysqli_num_rows($review)>0)
         {
            $fetch_review = mysqli_fetch_object($review);
            echo $fetch_review->sum_review;
         }
         else{
          echo "0";
         }
         ?>
    </td> -->
    <td><?php 
     $comp = mysqli_query($con, "SELECT SUM(`raise_unit`) AS raise_unit FROM  main_prj_details WHERE habitat = '".$fetch->habitat."'");
// echo "SELECT SUM(`raise_unit`) AS raise_unit FROM  main_prj_details WHERE habitat = '".$fetch->habitat."'";
     $total_comp = mysqli_fetch_object($comp);
     echo $total_comp->raise_unit;
     ?>
    <td>
      <?php
      if($fetch->tr_st != '')
      {
        echo $fetch->tr_st;
      }
      ?>
    </td>
    <td>
      <?php
      if($fetch->tr_comp != '')
      {
        echo $fetch->tr_comp;
      }
      ?>
    </td>
    <td>
      <?php
       if($fetch_handover->sum_accept == $total_comp->raise_unit)
      {
        echo "Approved";
      }
      else {
        echo "Pending";
      }
      ?>
    </td>
    <td><a href="handover_view.php?p_id=<?php echo $id; ?>&sub_id=<?php echo $sub_id;?>&habitat=<?php echo $fetch->habitat;?> " style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a></td>
</tr>
                                       
<?php $i++; }
 ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='15'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                        
            </table>
      <?php 
      //Displaying Pagination. 
      if(!isset($_GET['spname']))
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
                 

                 
<?php
}
?>
