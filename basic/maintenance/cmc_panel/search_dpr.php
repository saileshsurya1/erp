<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['s_id']) && isset($_POST['p_id']))
{
      $start_date = $_POST['s_id'];
      $from_date = $_POST['p_id'];
    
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
 <script>
    function filterText()
    {  
      var rex = new RegExp($('#filterText').val());
      if(rex =="/all/"){clearFilter()}else{
        $('.content').hide();
        $('.content').filter(function() {
        return rex.test($(this).text());
        }).show();
      }
    }
    
    function clearFilter()
      {
        $('.filterText').val('');
        $('.content').show();
      }
  </script>

   
                 <div class="panel-heading" style="height: 40px;">
                                
                                    
                                <span style="float:right;">
                                <form name='search' method='get'>
                                   <input type="hidden" name="from_date" id="from_date" value="<?php echo $start_date; ?>">
                                    <input type="hidden" name="to_date" id="to_date" value="<?php echo $from_date; ?>">
                                    <input type='text' name='spname' placeholder='Search Employee Name' autocomplete='off' style="width:105px;" required>
                                    <input type='submit' value='Search' class="btn btn-success btn-xs" >
                                </form>
                                </span>
                            <?php if(isset($_GET['spname']))    { // Show Only if Search Action Performed ?>
                                <span style="float:right; padding-right:10px;">
                                <button onClick='javascript:location.href="sitedpr.php"' class="btn btn-primary btn-xs">Refresh</button>
                                </span>
                            <?php } ?>
                                
                            </div>
 <div class="panel-body">
      <div class="table-responsive" id="vn1">
            <table class="table table-striped" >


              <thead> 
                <tr> 

                 <th>Slno</th>
                <th>Site Engineer</th>
                <th>DPR Status
<select id='filterText' onchange='filterText()'>
            <option disabled selected>Select</option>
            <option value="YES">YES</option>
            <option value="NO">NO</option>
            <option value="all">All</option>
            
          </select>
                </th>
                <th>No.of Units</th>
                <th>Details</th>
                
                </tr> 
            </thead>                  
            <tbody>
           <?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as num_t FROM ( SELECT COUNT(*) as `num` from  `main_dpr` WHERE `status`= '1' GROUP BY `created_by`) as X");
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
                $spname = mysqli_real_escape_string($con,$_GET['spname']); // Prevent SQL-Injection
                $result = mysqli_query($con,"SELECT x.*,y.fullname FROM main_dpr x, mstr_emp y WHERE x.created_by = y.id AND  x.status= '1' AND y.fullname LIKE '%$spname%' AND AND `created_on` BETWEEN '$start_date' AND '$from_date'   GROUP BY `created_by` ORDER BY id "); 
                    }
                else // For Normal
                    {
                 $result = mysqli_query($con,"SELECT * FROM `main_dpr` WHERE `status`= '1'  GROUP BY `created_by` ORDER BY id limit $start,$limit"); 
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
                              
                                               <tr class="content">
<td ><?php echo$i; ?></td>
<td ><?php
$person_id = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`='$fetch->created_by' AND `status`='1'");
if(mysqli_num_rows($person_id)>0)
{
  $person_name = mysqli_fetch_object($person_id);
  echo $person_name->fullname;
}
    ?></td>
    <td>
      <?php
      $date = date('Y-m-d');
      //$date = '2020-01-21';
      $task_done = mysqli_query($con,"SELECT * FROM `main_dpr` WHERE `status`= '1'AND `created_on` BETWEEN '$start_date' AND '$from_date' AND `created_by`='$fetch->created_by'");
      if(mysqli_num_rows($task_done)>0)
      {
        echo "YES";
      }
      else{
        echo "NO";
      }
      ?>
    </td>
    <td>
      <?php
      $total_unit = mysqli_query($con,"SELECT COUNT(*)as num FROM `main_dpr` WHERE `status`= '1' AND `created_by`='$fetch->created_by' AND `created_on`  BETWEEN '$start_date' AND '$from_date'");

      $fetch_total_unit = mysqli_fetch_object($total_unit);
      echo $fetch_total_unit->num;
      ?>
    </td>
     <td ><a href="detailed_dpr.php?user=<?php echo $fetch->created_by; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Details</b></a></td>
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
  </div>

                       <?php
                                }
                               ?>