<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['s_id']) && isset($_POST['p_id']))
{
      $start_date = $_POST['s_id'];
      $to_day = $_POST['p_id'];
    
    ?>
    <script>
/*Ajax Pagination*/
$(document).ready(function(){
  
$('.testj').click(function(pg)
  {
  pg.preventDefault();
  var get_value = $(this).attr('href').split('=');

  var gtv = get_value[1]; 

  //datas = 'page=' + gtv;
  //alert(datas);

  var from_date = $("#from_date").val();
  var to_date = $("#to_date").val();
 
  
  $.ajax({
      type: 'POST',
      url: 'search_dpr.php',
      data: {page:gtv,s_id:from_date,p_id:to_date},
      success:function(results1){
      //alert(results1);
              $('#vn1').html(results1);
        
        }
        
    });
  
  return false;
  });

});
</script>

    <input type="hidden" name="from_date" id="from_date" value="<?php echo $start_date; ?>">
    <input type="hidden" name="to_date" id="to_date" value="<?php echo $to_day; ?>">

      <div class="table-responsive" id="vn1">
            <table class="table table-bordered" >


              <thead> 
               
                                            <tr style="background-color:#a2fc8b;"> 
                                              <th>Slno</th>
                                              <th>Project Name</th>
                                              <th>Opening Balance</th>
                                              <th>Recived</th>
                                              <th>Solved</th>
                                              <th>Pending</th>
                                              <th>Acv%</th>
                                              <th>Week view</th>
                                              <th>Details</th>
                
                                            </tr> 
                                        </thead> 
                            
            <tbody>
           <?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from  `prj_project` WHERE `status`= '1'");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
    
    $limit = 15;                                 // How many items to show per page
    
    
    if(isset($_POST['page'])) { 
        $page = $_POST['page'];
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
            $pagination.= "<a href=\"?page=1\" class=\"testj\" id=\"testj\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
            $pagination.= "<a href=\"?page=$prev\" class=\"testj\" id=\"testj\">« Previous</a> &nbsp;&nbsp;&nbsp;";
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
                  $pagination .= '<a href="?page='.$i.'"class="testj" id="testj">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
             }
        
        else
          {
                 for($i = $first_number; $i <= $showing_limit; $i++)
             
                {
                 $pagination .= '<a href="?page='.$i.'"class="testj" id="testj">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
          }
        
        // Next button
        if ($page < $last_number)
            {
            $pagination.= "<a href=\"?page=$next\" class=\"testj\" id=\"testj\">Next »</a> &nbsp;&nbsp;&nbsp;";
            $pagination.= "<a href=\"?page=$lastpage\" class=\"testj\" id=\"testj\">Last »|</a>";
            }
        else
            {
            $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
            $pagination.= "<span class=\"disabled\">Last »|</span>";
            }
        
      
       $pagination.= "</div>\n";       
    }
              
                 if(isset($_GET['spname'])) // For Search
                    {
               
               
                  $date = date('Y-m-d');
                
                    $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    if($spname == '1')
                    {
                      $result = mysqli_query($con,"SELECT * FROM `main_dpr` WHERE `status`= '1' AND `created_on` LIKE '%$date%'  GROUP BY `created_by` ORDER BY id limit $start,$limit"); 
                 
              }
              else{
                $result = mysqli_query($con,"SELECT * FROM `main_dpr` WHERE `status`= '1' AND `created_on`  NOT LIKE '%$date%'  GROUP BY `created_by` ORDER BY id limit $start,$limit"); 
              }
               
                }
                else // For Normal
                    {
                $result = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`= '1'   ORDER BY id limit $start,$limit");                     }
  
          $total_results = mysqli_num_rows($result);
        if($total_results == 0) // Set For Record Not Found 
        {
            $Error_message="NO RECORDS FOUND.";
        }
     
$i=$start; 
    while($fetch=mysqli_fetch_object($result))
        {
?>
                              
                                                <tr >
<td ><?php echo$i; ?></td>
<td><?php echo $fetch->pname;?></td>
<td>
  <?php
  
  $ob = mysqli_query($con,"SELECT COUNT(*) as `num` from  `main_complaints` WHERE `costcent`= '$fetch->id' AND DATE(created_on)<'$start_date'");

 
  $fetch_num = mysqli_fetch_object($ob);
  echo $ob = $fetch_num->num;
  ?>
</td>
<td>
  <?php

 //$start_date = '2021-01-01';
  $rcv = mysqli_query($con,"SELECT COUNT(*) as `num_rcv` from  `main_complaints` WHERE `costcent`= '$fetch->id' AND DATE(created_on) BETWEEN '$start_date' AND '$to_day'");

 
  $fetch_num = mysqli_fetch_object($rcv);
  echo $rcv = $fetch_num->num_rcv;
  ?>
</td>
<td>
  <?php

 
  $slvd = mysqli_query($con,"SELECT COUNT(*) as `num_slv` from  `main_complaints` WHERE `costcent`= '$fetch->id' AND DATE(created_on) BETWEEN '$start_date' AND '$to_day' AND `complaint_status`='5'");

 
  $fetch_num = mysqli_fetch_object($slvd);
  echo $slv = $fetch_num->num_slv;
  ?>
</td>
<td>
  <?php

  echo ($ob+$rcv)-$slv;
  ?>
</td>
<td>
  <?php
  if($ob == 0 && $rcv == 0)
  {
    echo 0;
  }
  else{
  echo ($slv*100)/($ob+$rcv);
}
  ?>
</td>
<td><a href="weekview.php?id=<?php echo $fetch->id;?>&fromdt=<?php echo $start_date;?>&todate=<?php echo $to_day;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a></td>
<td ><a href="ticketview.php?id=<?php echo $fetch->id; ?>&fromdt=<?php echo $start_date;?>&todate=<?php echo $to_day;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Details</b></a></td>
</tr>
<?php $i++;unset($arr_comp); unset($arr); } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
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
                       <?php
                                }
                                    ?>
