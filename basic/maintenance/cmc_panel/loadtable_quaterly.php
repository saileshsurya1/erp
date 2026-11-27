<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['s_d']))
{
  $year = $_POST['s_d'];
  $month = $_POST['p_id'];
     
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

  var year = $("#year").val();
  var week = $("#week").val();
 
  
  $.ajax({
      type: 'POST',
      url: 'loadtable_quaterly.php',
      data: {page:gtv,s_d:,p_id:year},
      success:function(results1){
      //alert(results1);
              $('#vn1').html(results1);
        
        }
        
    });
  
  return false;
  });

});
</script>
    <input type="hidden" name="year" id="year" value="<?php echo $year; ?>">
    <input type="hidden" name="week" id="week" value="<?php if($month == '1'){echo "Jan-Mar";} else if($month == '2'){ echo "Apl-Jun";} else if($month == '3'){ echo "Jul-Sept";} else if($month == '4'){ echo "Oct-Dec";} ?>">

      <div class="table-responsive" id="vn1">
            <table class="table table-striped" >


              <thead> 
                <tr> 

                <th>Slno</th>
                <th>Operator</th>
                <th>Assign Sites</th>
                <th>Total Units</th>
                <th>Comp  Units</th>
               
                <th>Pending Units</th>
                <th>Operations</th>
                
                </tr> 
            </thead>                  
            <tbody>
           <?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` ,x.*,y.* FROM main_backwash x,main_backwash_update y WHERE x.unique_id = y.unique_id");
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
              $year = $_POST['s_d'];
                        $month = $_POST['p_id'];
                        if($month == '1')
                        {
                          $select = $year."-01";
                          $last = $year."-03";
                        }
                        else if($month =='2')
                        {
                          $select = $year."-04";
                           $last = $year."-06";
                        }
                         else if($month =='3')
                        {
                          $select = $year."-07";
                          $last = $year."-09";
                        }
                         else if($month =='4')
                        {
                          $select = $year."-10";
                          $last = $year."-12";
                        }
                        
           $startdate =  date('Y-m-01', strtotime($select));
           $enddate =  date('Y-m-t', strtotime($last));

              $result = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `status`= '1' AND `mode` = 'Quaterly' AND `prj_status`='1' GROUP BY `assign_person` ORDER BY id"); 
                    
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
<td><?php echo$i; ?></td>
<td><?php
$person_id = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`='$fetch->assign_person' AND `status`='1'");
if(mysqli_num_rows($person_id)>0)
{
  $person_name = mysqli_fetch_object($person_id);
  echo $person_name->fullname;
}
    ?></td>
       <?php
      $mode = mysqli_query($con,"SELECT * FROM `prj_valuation` WHERE `project_id`='$fetch->project_id' AND `subprj_id` = '$fetch->subp_id'");

                                if(mysqli_num_rows($mode)>0)
                                {
                                  $fetch_mode = mysqli_fetch_object($mode);
                                     if($fetch_mode->main_time != '')
                                  {
                                   $duration = $fetch_mode->main_time;
                                 }
                                 else{
                                  $duration = 0;
                                 }

                                }
                                else{
                                  
                                $mode_alt = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$fetch->project_id' AND `subproject_id` = '$fetch->subp_id' AND status = '1'");
                                  if(mysqli_num_rows($mode_alt)>0)
                                  {
                                    
                                    $fetch_mode = mysqli_fetch_object($mode_alt);
                                     if($fetch_mode->cmc_per != '')
                                  {
                                 $duration = $fetch_mode->cmc_per;
                                 }
                               } 
                                 else{
                                  $duration = '0';
                                 }
                                
                                  


                                }
                                  $last = mysqli_query($con,"SELECT x.*,y.* FROM main_prj x,main_prj_details y WHERE x.id = y.p_id AND x.project = '$fetch->project_id' AND x.sub_project = '$fetch->subp_id' AND y.habitat = '$fetch->habitat' AND x.status = '1'ORDER BY y.id DESC LIMIT 1");
                            if(mysqli_num_rows($last) > 0)
                            {      
                                               
                            $fetch_last = mysqli_fetch_object($last);
                            $last_date = $fetch_last->date ;
                            $last_dt = $fetch_last->date;
                            
                        }
                        else{
                          
                           $last_1 = mysqli_query($con,"SELECT * FROM `main_prj_add` WHERE `project_id` ='$fetch->project_id' AND `subprj_id`='$fetch->subp_id' AND `habitatname`='$fetch->habitat'");
                          if(mysqli_num_rows($last_1)>0)
                          {
                            $fetch_last = mysqli_fetch_object($last_1);
                            $last_date = $fetch_last->start_date ;
                            $last_dt = $fetch_last->start_date;
                           
                          }
                          else{

                           
                           $last_dt = 0;
                             $last_date = '0000-00-00';
                           }
                        }
                        if($last_date != '0000-00-00')
                        {
                       //new DateTime($last_date)
                          $date = new DateTime($last_date);
                            $date->modify('+'.$duration.'Year');
                            $last_dur = $date->format('Y-m-d');
                             $date = date('Y-m-d');
                             if($date > $last_dur)
                             {
                              $query_update = mysqli_query($con,"UPDATE  main_backwash SET `prj_status` = '0' WHERE `assign_person`='$fetch->assign_person' AND `project_id`='$fetch->project_id' AND `subp_id` = '$fetch->subp_id' AND `habitat` ='$fetch->habitat' AND `status` = '1'");
                            }
                            else{ 
                              $query_update = mysqli_query($con,"UPDATE  main_backwash SET `prj_status` = '1' WHERE `assign_person`='$fetch->assign_person' AND `project_id`='$fetch->project_id' AND `subp_id` = '$fetch->subp_id' AND `habitat` ='$fetch->habitat' AND `status` = '1'");

                            }
                          }
                            else
                            {

                             
                              $query_update = mysqli_query($con,"UPDATE  main_backwash SET `prj_status` = '0' WHERE `assign_person`='$fetch->assign_person' AND `project_id`='$fetch->project_id' AND `subp_id` = '$fetch->subp_id' AND `habitat` ='$fetch->habitat' AND `status` = '1'");

                              }
                                
                                ?>
                            
    <td>
      <?php
       
      $assign_site = mysqli_query($con,"SELECT COUNT(*) as `num` FROM main_backwash  WHERE `assign_person`='$fetch->assign_person'AND prj_status = '1' AND `status`='1'");
      $fetch_total = mysqli_fetch_object($assign_site);
      echo $total = $fetch_total->num;
    
      ?>
    </td>
    <td>

    <?php
     $arr = array();
    $all_unit = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `status`= '1'AND `assign_person` = '$fetch->assign_person' AND `mode` = 'Quaterly'AND prj_status = '1' AND `status`='1'");
     
      while($fetch_unit_total = mysqli_fetch_object($all_unit))
      {
    $unit_val = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid,z.qty as zqty FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$fetch_unit_total->project_id' AND y.sp_name = '$fetch_unit_total->subp_id' AND z.habitatname = '$fetch_unit_total->habitat'");
    // echo "SELECT x.*,x.id as xid,y.*,z.*,z.id as zid,z.qty as zqty FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$fetch_unit_total->project_id' AND y.sp_name = '$fetch_unit_total->subp_id' AND z.habitatname = '$fetch_unit_total->habitat'";
    $unit_total = mysqli_fetch_object($unit_val);
      if(mysqli_num_rows($unit_val)>0)
      {
        $arr[]=$unit_total->zqty;
      }
        else{
         $unit_val1 = mysqli_query($con,"SELECT * FROM `main_prj_add` WHERE `project_id` ='$fetch_unit_total->project_id' AND `subprj_id`='$fetch_unit_total->subp_id' AND `habitatname`='$fetch_unit_total->habitat'");
         if(mysqli_num_rows($unit_val1)>0)
         {
           $unit_total1 = mysqli_fetch_object($unit_val1);
           $arr[] = $unit_total1->qty;
         }
       }
      }  
       echo $qty_total = array_sum($arr);
     
       //unset($arr); 
    ?>
  </td>
    <td>
      <?php
  $arr_comp = array();
   $comp_total = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `status`= '1'AND `assign_person` = '$fetch->assign_person' AND `mode` = 'Quaterly'AND prj_status = '1' AND `status`='1'");
   //echo "SELECT * FROM `main_backwash` WHERE `status`= '1'AND `assign_person` = '$fetch->assign_person' AND `mode` = 'Weekly'AND prj_status = '1' AND `status`='1'";
      while($fetch_unit = mysqli_fetch_object($comp_total))
      {
      
         $comp_unit = mysqli_query($con,"SELECT  SUM(`comp_unit`) AS complete_unit FROM main_backwash_update WHERE date BETWEEN '$startdate' AND '$enddate' AND `unique_id` ='$fetch_unit->unique_id'  AND status='1' ");
         

        
      if(mysqli_num_rows($comp_unit)>0)
      {
      $fetch_comp = mysqli_fetch_object($comp_unit);
      $arr_comp[]= $fetch_comp->complete_unit;
    }
      

        
        
      }
      echo $qty_comp = array_sum($arr_comp);
    
      ?>
    </td>
    <td><?php echo $qty_total-$qty_comp ;?></td>
    <td><a href="operator_report_details.php?p_id=<?php echo $fetch->project_id; ?>&sub_id=<?php echo $fetch->subp_id;?>&habitat=<?php echo $fetch->habitat; ?>&updator=<?php echo $fetch->assign_person;?>&mode=<?php echo $fetch->mode;?>&start_date=<?php echo $startdate;?>&enddate=<?php echo $enddate;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Details</b></a></td>
</tr> 
<?php $i++; unset($arr_comp); unset($arr);}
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
                       <?php
                                }
                                    ?>
