<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); 
error_reporting(0);?>

<?php
if(isset($_POST['s_id']) )
{
      //$start_date = $_POST['s_id'];
      $to_day = $_POST['s_id'];
    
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
  // var to_date = $("#to_date").val();
 
  
  $.ajax({
      type: 'POST',
      url: 'search_resco_techticket.php',
      data: {page:gtv,s_id:from_date},
      success:function(results1){
      //alert(results1);
              $('#vn1').html(results1);
        
        }
        
    });
  
  return false;
  });

});
</script>

    <input type="hidden" name="from_date" id="from_date" value="<?php echo  $to_day; ?>">
    

      <div class="table-responsive" id="vn1">
            <table class="table table-bordered" id="tab-1" >


              <thead> 
               
                                           <tr  class="stickone"style="background-color:#a2fc8b;"> 
                                              <th >TKT name</th>
                                              <th>State</th>
                                             <th colspan="3">January</th>
                                             <th  colspan="3">February</th>
                                             <th  colspan="3">March</th>
                                             <th  colspan="3">April</th>
                                             <th  colspan="3">May</th>
                                             <th colspan="3">June</th>
                                             <th  colspan="3">July</th>
                                             <th  colspan="3">August</th>
                                             <th  colspan="3">September</th>
                                             <th  colspan="3">October</th>
                                             <th  colspan="3">November</th>
                                             <th  colspan="3">December</th>
                                             <th  colspan="3">Total</th>
                                             <th  > Details</th>
                                            </tr>  
                                        </thead> 
                            
            <tbody>
              <tr>
                                           <tr class="stickones">
                                            <td class="fixcol"></td>
                                            <td></td>
                                            <td style="background-color:#FFF192;">TKT Raised</td>
                                           <td  style="background-color:#FFF192;">TKT Solved</td>
                                           <td  style="background-color:#FFF192;">% Solved</td>
                                           <td  style="background-color:#B7E9F7;">TKT Raised</td>
                                           <td style="background-color:#B7E9F7;">TKT Solved</td>
                                           <td style="background-color:#B7E9F7;">% Solved</td>
                                           <td  style="background-color:#aed581;">TKT Raised</td>
                                           <td style="background-color:#aed581;">TKT Solved</td>
                                           <td style="background-color:#aed581;">% Solved</td>
                                           <td style="background-color:#FFF192;">TKT Raised</td>
                                           <td style="background-color:#FFF192;">TKT Solved</td>
                                           <td style="background-color:#FFF192;">% Solved</td>
                                           <td style="background-color:#B7E9F7;">TKT Raised</td>
                                           <td style="background-color:#B7E9F7;">TKT Solved</td>
                                           <td style="background-color:#B7E9F7;">% Solved</td>
                                           <td style="background-color:#aed581;">TKT Raised</td>
                                           <td style="background-color:#aed581;">TKT Solved</td>
                                           <td style="background-color:#aed581;">% Solved</td>
                                           <td  style="background-color:#FFF192;">TKT Raised</td>
                                           <td  style="background-color:#FFF192;">TKT Solved</td>
                                           <td  style="background-color:#FFF192;">% Solved</td>
                                           <td style="background-color:#B7E9F7;">TKT Raised</td>
                                           <td style="background-color:#B7E9F7;">TKT Solved</td>
                                           <td style="background-color:#B7E9F7;">% Solved</td>
                                           <td style="background-color:#aed581;">TKT Raised</td>
                                           <td style="background-color:#aed581;">TKT Solved</td>
                                           <td style="background-color:#aed581;">% Solved</td>
                                           <td  style="background-color:#FFF192;">TKT Raised</td>
                                           <td  style="background-color:#FFF192;">TKT Solved</td>
                                           <td  style="background-color:#FFF192;">% Solved</td>
                                           <td style="background-color:#B7E9F7;">TKT Raised</td>
                                           <td style="background-color:#B7E9F7;">TKT Solved</td>
                                           <td style="background-color:#B7E9F7;">% Solved</td>
                                           <td style="background-color:#aed581;">TKT Raised</td>
                                           <td style="background-color:#aed581;">TKT Solved</td>
                                           <td style="background-color:#aed581;">% Solved</td>
                                           <td  style="background-color:#FFF192;">TKT Raised</td>
                                           <td  style="background-color:#FFF192;">TKT Solved</td>
                                           <td style="background-color:#FFF192;">% Solved</td>
                                           <td class="poscol"></td>
                                          </tr>
           <?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as num_t FROM ( SELECT COUNT(*) as `num` FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND  AND x.status ='1' GROUP BY x.cmplnt_assignedto) as X");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num_t'];
    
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
                $result = mysqli_query($con,"SELECT x.*,y.* FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.status ='1' GROUP BY x.cmplnt_assignedto ORDER BY x.id limit $start,$limit");                     }
  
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
                                                <td class="fixcol">

       <?php

       $emp = mysqli_query($con,"SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->cmplnt_assignedto'");
       
     
      $fetch_name = mysqli_fetch_object($emp);
      echo "<b>".$fetch_name->fullname."</b>";
?>

     </td>
     <td></td>
     
      <?php
       $start_date = $to_day."/01"."/01";
          $end_date = $to_day."/01"."/31";
          ?>
     <td style="background-color:#FFF192;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#FFF192;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#FFF192;">
                <?php
if($rcv != '0')
{
 echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
<?php
          $start_date = $to_day."/02"."/01";
         $leap =  (date('L', strtotime("$to_day-02-01")) ? 'Yes' : 'No');
         if($leap == 'Yes')
         {
          $end_date = $to_day."/02"."/29";

         }
         else{
          $end_date = $to_day."/02"."/28"; 
         }
          
            ?>
      <td style="background-color:#B7E9F7;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#B7E9F7;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#B7E9F7;">
                <?php

  if($rcv != '0')
{
 echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>
              </td>
                 <?php
       $start_date = $to_day."/03"."/01";
          $end_date = $to_day."/03"."/31";
          ?>
     <td style="background-color:#aed581;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#aed581;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#aed581;">
                <?php
if($rcv != '0')
{
 echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
   <?php
       $start_date = $to_day."/04"."/01";
          $end_date = $to_day."/04"."/30";
          ?>
     <td style="background-color:#FFF192;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#FFF192;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#FFF192;">
                <?php
if($rcv != '0')
{
  echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
   <?php
       $start_date = $to_day."/05"."/01";
          $end_date = $to_day."/05"."/31";
          ?>
     <td style="background-color:#B7E9F7;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#B7E9F7;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#B7E9F7;">
                <?php
if($rcv != '0')
{
echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
   <?php
       $start_date = $to_day."/06"."/01";
          $end_date = $to_day."/06"."/30";
          ?>
     <td style="background-color:#aed581;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#aed581;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#aed581;">
                <?php
if($rcv != '0')
{
 echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
<?php
       $start_date = $to_day."/07"."/01";
          $end_date = $to_day."/07"."/31";
          ?>
     <td style="background-color:#FFF192;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#FFF192;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#FFF192;">
                <?php
if($rcv != '0')
{
 echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
<?php
       $start_date = $to_day."/08"."/01";
          $end_date = $to_day."/08"."/31";
          ?>
     <td style="background-color:#B7E9F7;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#B7E9F7;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#B7E9F7;">
                <?php
if($rcv != '0')
{
echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
<?php
       $start_date = $to_day."/09"."/01";
          $end_date = $to_day."/09"."/30";
          ?>
     <td style="background-color:#aed581;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#aed581;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#aed581;">
                <?php
if($rcv != '0')
{
  echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
<?php
       $start_date = $to_day."/10"."/01";
          $end_date = $to_day."/10"."/31";
          ?>
     <td style="background-color:#FFF192;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#FFF192;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#FFF192;">
                <?php
if($rcv != '0')
{
echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
<?php
       $start_date = $to_day."/11"."/01";
          $end_date = $to_day."/11"."/30";
          ?>
     <td style="background-color:#B7E9F7;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#B7E9F7;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#B7E9F7;">
                <?php
if($rcv != '0')
{
echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
<?php
       $start_date = $to_day."/12"."/01";
          $end_date = $to_day."/12"."/31";
          ?>
     <td style="background-color:#aed581;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto'AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date'");


                 $fetch_data = mysqli_fetch_object($data);
                 echo $rcv = $fetch_data->num;
                 $total_raise[] = $fetch_data->num;
                ?>
              </td>
              <td style="background-color:#aed581;">
                <?php
                 $data = mysqli_query($con,"SELECT count(*) as num_slv FROM main_complaints_assigned_to x,main_complaints y WHERE x.ticket_number = y.ticket_number AND x.cmplnt_assignedto = '$fetch->cmplnt_assignedto' AND DATE(y.created_on) BETWEEN '$start_date' AND '$end_date' AND y.complaint_status='5'");

                 $fetch_data = mysqli_fetch_object($data);
                 echo $slv = $fetch_data->num_slv;
                 $total_slv[] = $fetch_data->num_slv;
                ?>
              </td>
              <td style="background-color:#aed581;">
                <?php
if($rcv != '0')
{
 echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
<td style="background-color:#FFF192;">
  <?php
 echo $rcv = array_sum($total_raise);
  ?>
</td>
<td style="background-color:#FFF192;">
  <?php
 echo $slv = array_sum($total_slv);
  ?>
</td>
<td style="background-color:#FFF192;">
                <?php
if($rcv != '0')
{
 echo round(($slv*100)/($rcv), 2);
}
else{
  echo round(($slv *100),2);
}
  ?>

</td>
     
            <td ><a href="tech_details.php?tech_id=<?php echo $fetch->cmplnt_assignedto;?>&date=<?php echo $to_day;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Details</b></a></td>

</tr>
<?php $i++;unset($total_raise);unset($total_slv); } ?>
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
