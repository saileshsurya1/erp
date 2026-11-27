 <?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
           <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
          
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->
<?php
if(isset($_POST['s_d'])) // Delete query
{
 $id = $_POST['s_d'];
 $sub_id = $_POST['p_id'];


 
?>
 <script>
  $(document).ready(function() {
    $('#list_table').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        stateSave: true,
        "bDestroy": true
    });
  });
</script>



   
<table class="table table-striped" id="list_table">
    <thead> 
         <tr> 
                <th>Slno</th>
                <th> Distict</th>
                <th>Block</th>
                <th id="gp" data-toggle="tooltip" title="Gram Panchayat">GP</th>
                <th>Habitat</th>
               <?php
         $hand_over = mysqli_query($con,"SELECT sum(accept) as sum_accept,sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$id' AND`s_id` = '$sub_id' AND status='1'");
         if(mysqli_num_rows($hand_over)>0)
         {
            $fetch_handover = mysqli_fetch_object($hand_over);
            $total_handover =  $fetch_handover->sum_accept;
            $total_review = $fetch_handover->sum_review;
         }
         ?>
                
                <th id="unit" data-toggle="tooltip" title="Total Unit">Unit</th> 
               
                <th id="cu" data-toggle="tooltip" title=" Work Completed">WC</th>
                  <th>Raise Unit</th>

                <th>Handover<span class="badge"><?php echo $total_handover ;?></span></th>
                <th>Review<span class="badge"><?php echo $total_review ;?></span></th>
              <th id="ap" data-toggle="tooltip" title="Accept to Pending">Acpt Pending</th>
            <th id="rp" data-toggle="tooltip" title="Pending To Raise">Pending Raise</th>
              
                <th id="tr_start" data-toggle="tooltip" title="Trial Run Start Time">Tr St</th>
            <th id="tr_comp" data-toggle="tooltip" title="Trial Run comp Time">Tr Comp</th>
                <th>Status</th>
                <th>Operation</th>
                </tr> 
    </thead>
     <tbody>
       <?php
    $result = mysqli_query($con,"SELECT x.*,y.* FROM `main_prj_details` x, `main_prj` y WHERE x.p_id = y.id AND y.project = '$id' AND y.sub_project = '$sub_id' GROUP BY x.habitat "); 

            $i = 1;
           
              
                  while($fetch = mysqli_fetch_object($result))
                {
                     
                   
                       
                     ?>
                    <tr>
  <td><?php echo $i;?></td>
  <td><?php 
   $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$fetch->dist."'AND status='1'");
    $f_dist_name = mysqli_fetch_object($dist_name);
    echo $f_dist_name->distname;
   ?></td>
    <td><?php 
  $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch->block."'AND status='1'");
  $f_block_name = mysqli_fetch_object($block_name);
    echo $f_block_name->blockname;
   ?></td>
   <td> 
    <?php
 
  $gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch->gp."'AND status='1'");
  $f_gp_name = mysqli_fetch_object($gname);
  echo $f_gp_name->gpname;
  ?>
  
   </td>
   <td><?php echo $fetch->habitat;?></td>
   <td><?php echo $total_unit = $fetch->unit_no;?></td>
    <td><?php echo $fetch->complet_unit;?></td>
      <td><?php 
     $comp = mysqli_query($con, "SELECT SUM(`raise_unit`) AS raise_unit FROM  main_prj_details WHERE habitat = '".$fetch->habitat."'AND status='1'");
// echo "SELECT SUM(`raise_unit`) AS raise_unit FROM  main_prj_details WHERE habitat = '".$fetch->habitat."'";
     $total_comp = mysqli_fetch_object($comp);
     echo $raise_unit = $total_comp->raise_unit;
     ?></td>
    <td><?php
         $hand_over = mysqli_query($con,"SELECT sum(accept) as sum_accept FROM `main_accept` WHERE  `p_id` = '$id' AND`s_id` = '$sub_id' AND `habitat` = '$fetch->habitat'AND status='1'");
         if(mysqli_num_rows($hand_over)>0)
         {
            $fetch_handover = mysqli_fetch_object($hand_over);
            echo$handovered = $fetch_handover->sum_accept;
         }
         ?></td>
         <td>
          <?php
         $review = mysqli_query($con,"SELECT sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$id' AND`s_id` = '$sub_id' AND `habitat` = '$fetch->habitat'AND status='1'");
         if(mysqli_num_rows($review)>0)
         {
            $fetch_review = mysqli_fetch_object($review);
            echo $review =$fetch_review->sum_review;
         }
         else{
          $review = "0";
         }
         ?>
       </td>
    <td>
                         <?php
                         echo $acpt_pending = $raise_unit-($handovered+$review);
                        ?>
                     
                     </td>
    <td>  <?php
                         echo $pending_raise = $total_unit - $handovered - $acpt_pending;
                         ?></td>
    <!-- <td>
     
         ?>
    </td> -->

  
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
                      
                     <?php
                  
                $i++;
             }
         
        ?>
        
     </tbody>
  </table>
                  
        
  <?php
}
?>