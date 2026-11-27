<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 
 if(isset($_GET['unique']))
{
    $unique = $_GET['unique'];
    $mode = $_GET['mode'];

    


?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>CMC Backwash : Suryam Group</title>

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
  $(document).ready(function() { 
   $('#spname').datetimepicker({

        format:'YYYY-MM-DD',

        widgetPositioning:{
            horizontal: 'auto',
            vertical: 'bottom'

        }
    });
 });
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
              <h4 class="page-header">Backwash View </h4>
                <span><button onClick='javascript:location.href="backwashupdate.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
                  </span>
                  <?php if(isset($_GET['msg'])) { 
                   $msg = $_GET['msg'];
                  echo "<i style=color:#33D15B;>".$msg."</i>";
                   } ?>
                   <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
                         
              </div>
                    <!-- /.col-lg-12 -->
          </div>
               
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                             <div class="panel-heading" style="height: 45px;">
                               
                                    
                                <span style="float:right;">
                                <form name='search' method='get'>

                                    <input type='text' name='spname' id="spname" placeholder='Search Schedule Date' autocomplete='off' style="width:105px;" required>
                                     <input type='hidden' name='unique' value="<?php echo $unique;?>">
                                      
                                       
                                        <input type='hidden' name='mode' value="<?php echo $_GET['mode'];?>">
                                       
                                    <input type='submit' value='Search' class="btn btn-success btn-xs">
<!--                                     <button onClick='javascript:location.href="backwash_view.php?spname=<?php echo $_POST['spname'];?>&p_id=<?php echo $p_id;?>&sub_id=<?php echo $s_id;?>&habitat=<?php echo $habitat;?>unit=$unit&weekdate=<?php echo $weekdate;?>"' class="btn btn-success btn-xs">Submit</button> -->
                                </form>
                                </span>
                            <?php if(isset($_GET['spname']))    { // Show Only if Search Action Performed ?>
                                <span style="float:right; padding-right:10px;">
                                <button onClick='javascript:location.href="backwash_view.php?unique=<?php echo $_GET['unique']; ?>&mode=<?php echo $_GET['mode'];?>"' class="btn btn-primary btn-xs">Refresh</button>
                                </span>
                            <?php } ?>
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" >
                                        <thead> 
                                            <tr>
                                              <?php
                                               if(isset($_GET['mode']) )

         {
          $mode = $_GET['mode'];
          if($mode == 'Weekly')

          {
            // if(isset($_GET['spname']))
            // {
            //  if($_GET['spname'] == '')
            //  {


            


          ?>
                                            <th style="width:60px;">Week</th> 
                                            <?php
                                        }
                                        if($mode == 'Monthly')

          {
          
          ?>
                                            <th style="width:60px;">Month</th> 
                                            <?php
                                        }
                                      if($mode == 'Quaterly')

                                      {

                                      ?>
                                      <th style="width:60px;">Quater</th> 
                                      <?php
                                      }
                                       if($mode == 'Half Yearly')

                                      {

                                      ?>
                                      <th style="width:60px;">Half Year</th> 
                                      <?php
                                      }
                                       if($mode == 'Yearly')

                                      {

                                      ?>
                                      <th style="width:60px;">Year</th> 
                                      <?php
                                      }

                                      }
                                      // }
                                      // }
            
                                    ?>
                                               <th style="width:30px;">SlNO</th>
                                <th style="width:60px;">Date</th>
                                <th style="width:60px;">Remarks</th>
                                <th style="width:70px;">Photo</th>
                                
                                <th style="width:60px;">Updated By</th>
                                <th style="width:60px;">Unit Completed</th>
                                <th style="width:60px;">Unit pending</th>
                               
                                                
                                                
                                            </tr> 
                                        </thead> 
                                        <tbody>


<?php
// Pagination
         
    
    $query =  mysqli_query($con, "SELECT COUNT(id) as `num` FROM `main_backwash_update` WHERE `status` ='1'");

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
            $pagination.= "<a href=\"?page=1&unique=$unique&mode=$mode\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
            $pagination.= "<a href=\"?page=$prev&unique=$unique&mode=$mode\">« Previous</a> &nbsp;&nbsp;&nbsp;";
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
                  $pagination .= '<a href="?page='.$i.'&unique='.$unique.'&mode='.$mode.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
             }
        
        else
          {
                 for($i = $first_number; $i <= $showing_limit; $i++)
             
                {
                 $pagination .= '<a href="?page='.$i.'&unique='.$unique.'&mode='.$mode.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
          }
        
        // Next button
        if ($page < $last_number)
            {
            $pagination.= "<a href=\"?page=$next&unique=$unique&mode=$mode\">Next »</a> &nbsp;&nbsp;&nbsp;";
            $pagination.= "<a href=\"?page=$lastpage&unique=$unique&mode=$mode\">Last »|</a>";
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
                    $spname = $_GET['spname'];
                    
             
                $result = mysqli_query($con,"SELECT * FROM `main_backwash_update` WHERE `unique_id` = '$unique' AND `status` ='1' AND `scedule_date`<='$spname' GROUP BY `scedule_date` ");
                
                    
              }
                else // For Normal
                    {

                                              
           $result = mysqli_query($con,"SELECT * FROM `main_backwash_update` WHERE `unique_id` = '$unique' AND `status` ='1' GROUP BY `scedule_date` ORDER BY id limit $start,$limit"); 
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
         
                                         <td style="width:25px;"><?php echo $i; ?></td>  
                                         <td colspan="7">
                                            <table class="table table-bordered">
                                              <?php
                                              if(isset($_GET['spname']))
                                              {
                                                $spname = $_GET['spname'];
                                               $res_query = mysqli_query($con,"SELECT * FROM `main_backwash_update` WHERE `scedule_date` = '$fetch->scedule_date' AND `status` ='1' AND `date`='$spname'");


                                             }
                                              else
                                              {
                                              $res_query = mysqli_query($con,"SELECT * FROM `main_backwash_update` WHERE `scedule_date` = '$fetch->scedule_date' AND `status` ='1'");
                                              }

               $total_results1 = mysqli_num_rows($res_query);
        if($total_results1 == 0) // Set For Record Not Found 
        {
            $Error_message1="NO RECORDS FOUND.";
        }
     
                                              
                                          $a=1;
                                              while($fetch_data = mysqli_fetch_object($res_query))

                                              {
                                                ?>
                                                <tr>

                                             <?php
                                               if(isset($_GET['mode']) )

         {
          $mode = $_GET['mode'];
          if($mode != 'Daily')

          {
            // if(isset($_GET['spname']))
            // {
            //  if($_GET['spname'] == '')
            //  {


            


          ?>
                                             <td style="width:25px;"><?php echo $a; ?></td>
                                            <?php
                                        }

                                    }
                                // }
                                // }
            
                                    ?>
                                     
                                            <td style="width:57px;"><?php echo $fetch_data->date;?></td>
                                          <td style="width:57px;"><?php echo $fetch_data->remark;?></td>
                                          <td style="width:57px;"> <?php $file_array = $fetch_data->photo;
                                              $array = explode(",",$file_array);
                                                      // print_r ($array);

                                                      ?>
                                                      <ul> 
                                                      <?php
                                                      foreach ($array as $value)
                                                      {
                                                      ?>
                                                      <li><a href="backwash_update/<?php echo $value; ?>" target="_blank"><?php echo $value; ?></a></li> 
                                                      <?php
                                                      }
                                                      ?>
                                                          </ul> </td>
                                          <td style="width:57px;"><?php 
                                          $person_id = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id`='$fetch_data->updated_by' AND `status`='1'");
                                          if(mysqli_num_rows($person_id)>0)
                                          {
                                            $person_name = mysqli_fetch_object($person_id);
                                            echo $person_name->fullname;
                                          }
                                          ?></td>
                                          <td style="width:57px;"><?php echo $fetch_data->comp_unit;?></td>
                                          <td style="width:57px;"><?php echo $fetch_data->pend_unit  ;?></td>
                                          </tr>
                                          <?php
                                      $a++;
                                    }
                                      ?>
                                      <?php // Error Message For Record Not Found.
  if(isset($Error_message1))
    {
  echo "<tr align='center'><td colspan='12'> $Error_message1 </td></tr>";
    }
?>
                                            </table>
                                         </td>
                                       
                                          
                                           
                                         

                                         
                                         
                                            </tr>
<?php $i++;  } ?>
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


