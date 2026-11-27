<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>




<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title> CMC DPR : Suryam Group</title>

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

       
    });
</script>
<script type="text/javascript">
                                $(document).ready(function () {
                                $('#f_date,#t_date').datetimepicker({

                                    format:'YYYY-MM-DD',
                                    
                                    
                                    widgetPositioning:{
                                      horizontal: 'auto',
                                      vertical: 'bottom'
                                     
                                  }
                                   
                                  });
                                });
                                </script>


 <script>
  function getvalue()
 {
  var from_date = document.getElementById('f_date').value;
  var to_date = document.getElementById('t_date').value;

  if(to_date != '' && from_date != '')
      {
         $.ajax({
                  url:"search_dpr.php",
                  data:{s_id:from_date,p_id:to_date},
                  type:'POST',
                  success:function(data) {

                  var sd = $.trim(data);
               
                 
                  $("#vn2").html(sd);
                  
                 
      
       }

                });
       }
                
       

}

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
<!-- <script type="text/javascript">
    
   $("#select_search").change(function(){

 var select = $("#select_search").val();
  if( select == '4'){

   $('#spname').datetimepicker({

        format:'YYYY-MM-DD',

        widgetPositioning:{
            horizontal: 'auto',
            vertical: 'bottom'

        }
    });

  }
  else{
    closeDate();
  }

   });
</script> -->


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
                        <h4 class="page-header">Site Engineer Dpr Report</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                
                <!-- Body Starts Here --> 
                            <!-- <span style="float:right;"> --> 
                                               <form name='search' method='POST'>  
                                <div class="row"> 
                                    <div class="col-lg-3">  
                                        <div class="form-group"> 
                                            
                                           <label for="f_date">From:</label>

                  <input type="text" name="f_date" id="f_date" class="form-control"  autocomplete="off"  value="<?php if(isset($_GET['from_date'])){ echo $from_date = $_GET['from_date']; }else{  echo $from_date =date('Y-m-d');}?>"  >
                                        </div>
                                     </div>
                                      <div class="col-lg-3">  
                                        <div class="form-group"> 
                                            
                                           <label for="t_date">To:</label>
                    <input type="text" name="t_date" id="t_date" class="form-control"  onblur="getvalue()" value="<?php if(isset($_GET['to_date'])){ echo $to_date = $_GET['to_date']; }else{ echo  $to_date = date('Y-m-d');}?>"  >
                                        </div>
                                     </div>
                                           <!-- <div class="col-lg-3">  
                                                <div class="form-group"> 
                                                    <input type='submit' name="submitdt" id="submitdt" value='Search' class="btn btn-success btn-xs">
                                                </div>
                                            </div> -->

                                            <!--  -->
                                            

                                          </form>
                                </div>
                                                       

                    
                    <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default" id="vn2">
            
                                <div class="panel-heading" style="height: 40px;">
                                
                                    
                                <span style="float:right;">
                                <form name='search' method='get'>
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
                           
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive" >
                                    <table class="table table-striped">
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
            $pagination.= "<a href=\"?page=1\"testj\" id=\"testj\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
            $pagination.= "<a href=\"?page=$prev\"testj\" id=\"testj\">« Previous</a> &nbsp;&nbsp;&nbsp;";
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
            $pagination.= "<a href=\"?page=$next\"testj\" id=\"testj\">Next »</a> &nbsp;&nbsp;&nbsp;";
            $pagination.= "<a href=\"?page=$lastpage\"testj\" id=\"testj\">Last »|</a>";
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
                $result = mysqli_query($con,"SELECT x.*,y.fullname FROM main_dpr x, mstr_emp y WHERE x.created_by = y.id AND  x.status= '1' AND y.fullname LIKE '%$spname%'  GROUP BY `created_by` ORDER BY id "); 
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
<td><?php
$person_id = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`='$fetch->created_by' AND `status`='1'");
if(mysqli_num_rows($person_id)>0)
{
  $person_name = mysqli_fetch_object($person_id);
  echo $person_name->fullname;
}
    ?></td>
    <td >
      <?php
      $date = date('Y-m-d');
      //$date = '2020-05-06';
      $task_done = mysqli_query($con,"SELECT * FROM `main_dpr` WHERE `status`= '1'AND `created_on` BETWEEN '$from_date' AND '$to_date'  AND `created_by`='$fetch->created_by'");
      //echo "SELECT * FROM `main_dpr` WHERE `status`= '1'AND `created_on` BETWEEN '$from_date' AND '$to_date'  AND `created_by`='$fetch->created_by'";
      
      if(mysqli_num_rows($task_done)>0)
      {
        echo "YES";
      }
      else{
        echo "NO";
      }
      ?>
    </td>
    <td >
      <?php
      $total_unit = mysqli_query($con,"SELECT COUNT(*)as num FROM `main_dpr` WHERE `status`= '1'AND `created_on` BETWEEN '$from_date' AND '$to_date'  AND `created_by`='$fetch->created_by'");
      $fetch_total_unit = mysqli_fetch_object($total_unit);
      echo $fetch_total_unit->num;
      ?>
    </td>
    <td><a href="detailed_dpr.php?user=<?php echo $fetch->created_by; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Details</b></a></td>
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
            
              </form>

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
