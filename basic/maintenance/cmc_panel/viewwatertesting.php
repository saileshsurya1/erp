<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if(isset($_GET['unique']))
{
  $unique = $_GET['unique'];
  ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Testing : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
        
         <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
        
        <link rel="shortcut icon" href="../../images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->

<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script type="text/javascript">

function getPic()
{
   var select_search = document.getElementById('select_search').value;
   if(select_search == '1' )
   {

     // $('#spname').datetimepicker();
     showDate();
   }
   else
   {
   $('#ldt').load('gettxtfld.php').fadeIn('fast');
   }
}







function showDate()
{
    $('#spname').datetimepicker({

        format:'YYYY-MM-DD',

        widgetPositioning:{
            horizontal: 'auto',
            vertical: 'bottom'

        }
    });
}
 function closeDate(){
      $('#spname').datepicker({
      format: "YYYY-MM-DD"
    }).on('change', function(){
        $('.datepicker').hide();
    });

 }
</script>

    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
               
               <?php require_once('../../header.php'); // include Header Portion ?>
               
               <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Tested Water</h4>
                        <span><button onClick='javascript:location.href="testing_scedule.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
                  </span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading" style="height: 40px;">
                               
                                
                                <span style="float:right;">
                                <form name='search' method='get' action="viewwatertesting.php?unique=<?php echo $unique;?>">
                                    <div class="col-lg-3" style="margin-right: 20px;">
                                          <select  name="select_search"  id="select_search" style="height: 21px; " onchange="getPic()">
                                             <option value>--select by search--</option>
                                              <option value="1">Schedule Date</option>
                                              <option value = "2">Unit</option>
                                              <option value = "3">Raw Water Value</option>
                                              <option value = "4">Treated Water Value</option>
                                              <option value = "5">Sample Number</option>
                                              <option value="6">Testing Status</option>
                                               <option value="7">Letter Number</option>
                                             
                                             </select>
                                        </div>
                                    <div class="col-lg-3" style="margin-right: 20px;">
                                               <div id="ldt">

                                                 <input type='text' name='spname' placeholder='Search Water Test Feilds'  id="spname" autocomplete="off" >&nbsp &nbsp &nbsp
                                                </div>
                                                </div>
                                               
                                                  <input type="hidden" name="unique" id="unique" value="<?php echo$unique;?>" >
                                                
                                                 <div class="col-lg-1" style="margin-left: 10px;">
                                        <input type='submit' name="submitnm" id="submitnm" value='Search' class="btn btn-success btn-xs" >
                                      <!--   </div> -->
                                        
                                </div>
                                    <!-- <input type='submit' value='Search' class="btn btn-success btn-xs"> -->
                                </form>
                                </span>
                            <?php if(isset($_GET['spname']))    { // Show Only if Search Action Performed ?>
                                <span style="float:right; padding-right:10px;">
                                <button onClick='javascript:location.href="viewwatertesting.php?unique=<?php echo $unique; ?>"' class="btn btn-primary btn-xs">Refresh</button>
                                </span>
                            <?php } ?>
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" style="width: 100%;">
                                        <thead> 
                                                <tr> 
                                                <th>Period</th>
                                                <th>Scedule Date</th>
                                                <th style="width: 11%;">Unit</th>
                                                
                                                <th style="width: 9%;">Raw Water Value</th>
                                                <th style="width: 8%;word-wrap: break-word;">Treated Water Value</th>
                                                <th style="width: 8%;word-wrap: break-word;">Sample Number</th>
                                                <th style="width: 9%;word-wrap: break-word;">Testing Status</th>
                                                <th style="width: 50%;">Test Photo</th>
                                                <th>Letter Number</th> 
                                                
                                                <th>Updated Documents</th>
                                                    </tr> 
                                        </thead> 
                                        <tbody>


<?php
// Pagination

    
    $query =  mysqli_query($con, "SELECT COUNT(*) as num_t FROM ( SELECT COUNT(*) as `num` FROM main_test_report x,main_test y WHERE x.unique_id = y.unique_id GROUP BY x.scedule_date) as X ");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num_t'];
    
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
            $pagination.= "<a href=\"?page=1&unique=<?php echo $unique; ?>\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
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
                  $pagination .= '<a href="?page='.$i.'&unique=<?php echo $unique; ?>">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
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
            $pagination.= "<a href=\"?page=$next&unique=<?php echo $unique; ?>\">Next »</a> &nbsp;&nbsp;&nbsp;";
            $pagination.= "<a href=\"?page=$lastpage&unique=<?php echo $unique; ?>\">Last »|</a>";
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
                    $search = $_GET['select_search'];
                    if($search == 1)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $qut = "x.scedule_date = '$spname'";
                }
                else if($search == 2)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $qut = "x.unit_no = '$spname'";
                }
                else if($search == 3)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $qut = "x.raw_water_value = '$spname'";
                }
                 else if($search == 4)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $qut = "x.treated_water_value = '$spname'";
                }
                 else if($search == 5)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $qut = "x.sample_no = '$spname'";
                }
                 else if($search == 6)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                    $qut = "x.test_status LIKE '%$spname%'";
                }
                 else if($search == 7)
                {
                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                   
                }
                 // Prevent SQL-Injection
                if($search != 7)
                {
                $result = mysqli_query($con,"SELECT x.*,y.* FROM main_test_report x,main_test y WHERE x.unique_id = y.unique_id  AND x.unique_id ='$unique' AND $qut GROUP BY x.scedule_date ORDER BY x.id");
              }
              else{
                $result = mysqli_query($con,"SELECT * FROM `main_test_update` WHERE   unique_id ='$unique' AND `letter_no` = '$spname' AND `status` = '1'");
                
                    }
              }
                else // For Normal
                    {
                $result = mysqli_query($con,"SELECT x.*,y.* FROM main_test_report x,main_test y WHERE x.unique_id = y.unique_id AND x.unique_id ='$unique' GROUP BY x.scedule_date ORDER BY x.id limit $start,$limit"); 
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
                                           <td><?php echo $fetch->scedule_date;?></td>
                                         <td colspan="6">
                                            <table class="table table-bordered" style="width:100%;">
                                              <?php
                                              if(isset($_GET['spname']))
                                              {
                                                $search = $_GET['select_search'];
                                                if($search == '2')
                                                {
                                                  $spname = mysqli_real_escape_string($con,$_GET['spname']);
                                                  $under_val = "`unit_no` = '$spname'";
                                                }

                                               else if($search == 3)
                                                {
                                                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                                                    $under_val = "`raw_water_value` = '$spname'";
                                                }
                                                 else if($search == 4)
                                                {
                                                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                                                    $under_val = "`treated_water_value` = '$spname'";
                                                }
                                                 else if($search == 5)
                                                {
                                                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                                                    $under_val = "`sample_no` = '$spname'";
                                                }
                                                 else if($search == 6)
                                                {
                                                     $spname = mysqli_real_escape_string($con,$_GET['spname']);
                                                    $under_val = "`test_status` LIKE '%$spname%'";
                                                }
                                                if($search != '7' && $search != '1')
                                                {
                                                $res_query = mysqli_query($con,"SELECT * FROM `main_test_report` WHERE `scedule_date` = '$fetch->scedule_date' AND `unique_id` = '$fetch->unique_id' AND $under_val AND `status` ='1'"); 

                                              }
                                              else{
                                                $res_query = mysqli_query($con,"SELECT * FROM `main_test_report` WHERE `scedule_date` = '$fetch->scedule_date' AND `unique_id` = '$fetch->unique_id' AND `status` ='1'");
                                                
                                              }
                                            }

                                              else
                                              {
                                              $res_query = mysqli_query($con,"SELECT * FROM `main_test_report` WHERE `scedule_date` = '$fetch->scedule_date' AND `unique_id` = '$fetch->unique_id' AND `status` ='1'");
                                              }
                                            
                                              while($fetch_data = mysqli_fetch_object($res_query))

                                              {
                                                ?>
                                                <tr>
                                                  <td style="width: 10%;" >
                                                    <?php echo $fetch_data->unit_no; ?>
                                                  </td>
                                                  <td style="width: 10%;"><?php echo $fetch_data->raw_water_value; ?></td>
                                                   <td style="width: 10%;"><?php echo $fetch_data->treated_water_value; ?></td>
                                                    <td style="width: 10%;"><?php echo $fetch_data->sample_no; ?></td>
                                                     <td style="width: 10%;"><?php echo $fetch_data->testing_status; ?></td>
                                                    <td style="word-wrap: break-word; width: 50%;">
                                                      <?php $file_array = $fetch_data->testing_photo;
                                                      $array = explode(",",$file_array);
                                                      // print_r ($array);

                                                      ?>
                                                      <ul> 
                                                      <?php
                                                      foreach ($array as $value)
                                                      {
                                                      ?>
                                                      <li><a href="testingwater_update/<?php echo $value; ?>" target="_blank"><?php echo $value; ?></a></li> 
                                                      <?php
                                                      }
                                                      ?>
                                                      </ul> 
               
                                                     </td>
                                                </tr>
                                                <?php
                                              }
                                              ?>
                                            </table>
                                         </td>
                                  
                                           <?php
                                              $update_query = mysqli_query($con,"SELECT id,letter_no FROM `main_test_update` WHERE `scedule_date` = '$fetch->scedule_date' AND `status` ='1'");
                                              if(mysqli_num_rows($update_query)>0)
                                              {
                                              $fetch_update = mysqli_fetch_object($update_query);
                                              echo "<td>".$fetch_update->letter_no."</td>";
                                              $id = $fetch_update->id;
                                            }else
                                            {
                                              echo  "<td style='color:red;'><b>No Updates Available</b></td>";
                                              $id = 0;
                                            }

                                                ?>
                                       
                                         
                                           <?php
                                           $arr_doc=array();
                                           $update_doc = mysqli_query($con,"SELECT picture_name FROM `main_test_pic_attach_update` WHERE `update_id` = '$id' AND `status` ='1'");
                                           while($fetch_doc = mysqli_fetch_object($update_doc))
                                           {
                                            $arr_doc[]=$fetch_doc->picture_name;
                                           }
                                           ?>
                                            <ul> 
                                                      <?php
                                                      if (!empty($arr_doc))
                                                      {
                                                        echo "<td>";
                                                      foreach ($arr_doc as $document)
                                                      {
                                                      ?>
                                                      <li><a href="testingwater_doc/<?php echo $document; ?>" target="_blank"><?php echo $document; ?></a></li>
                                                      <?php
                                                      }
                                                      echo "</td>";
                                                    }
                                                    else{
                                                      echo  "<td style='color:red;'><b>No Updates Available</b></td>";
                                                    }
                                                      ?>
                                                      </ul> 
                                           
                                         

                                         
                                         
                                            </tr>
<?php $i++; unset($arr_doc); } ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";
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
                    </div>                          
                 <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
   
</html>
<?php
}
?>

