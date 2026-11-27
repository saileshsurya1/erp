<?php
require_once('../../auth.php');
require_once('../../config.php'); 
error_reporting(0);
?>

  <!-- 
::Page Nomenclature::

# Module Name: RESCO Module 
# Page Name: Cleaning_report_periodwise.php 
# About Page: cleaning report of a module period details
        
# Creation By: Manaswini Samantaray 
# Creation Date: 2021-10-27

# Modification By: Manaswini Samantaray
# Modification Date: 2021-11-26

# Linked Page(s): 
# Database Tables: resco_cleaning_followup,resco_prj_material

-->
<?php
if(isset($_GET['p_id']))
{
 $p_id = $_GET['p_id'];
 $sub_id = $_GET['sub_id'];
 $habitat = $_GET['habitat'];
 $matril_id = $_GET['matril_id'];
 $completed_dates = $_GET['time_comp'];
 $unique = $_GET['unique'];
 $scedule_date = $_GET['scedule_date'];
 $material = $_GET['material'];



 $comp_date = explode(" ",$completed_dates);
$first_date = array_values($comp_date)[0];
 ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>RESCO Maintenance : Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        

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
        <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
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
    $('#to_date,#from_date').datetimepicker({

        format:'YYYY-MM-DD',

        widgetPositioning:{
            horizontal: 'auto',
            vertical: 'bottom'

        }
    });
  });

</script>
<script>
  $(document).ready(function() {
    $('#maintain_table').DataTable({
        responsive: true,
        pagingType: "full_numbers",
        //stateSave: true,
        "bDestroy": true,
        sort:false,
        searching:false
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
                        <h4 class="page-header">Period Wise Cleaning Report</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">
                     <span><button onClick='javascript:location.href="cleaning_module.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
                </span>
                <!-- Body Starts Here -->    
                  <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
                      <div class="col-lg-12" style="margin-bottom: 20px;">
                    <div class="col-lg-6">
                       <label for="project">Project:</label> 
                       <?php 
                        $prj_name = mysqli_query($con,"SELECT * FROM `prj_project` WHERE id = '".$p_id."'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                       ?>
                    </div>
                    <div class="col-lg-6">
                       <label for="sub_project">Sub Project:</label> 
                       <?php 
                        $sub_prj_name = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE id = '".$sub_id."'");
                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                       ?>
                    </div>
                     <div class="col-lg-6">
                       <label for="habitat">Habitat:</label> 
                       <?php 
                      
                             echo $habitat_name = $_GET['habitat'];
                       ?>
                    </div>
                    <div class="col-lg-6">
                       <label for="material">Material Name:</label> 
                       <?php 
                      
                             echo $material_name = $_GET['material'];
                       ?>
                    </div>
                </div>
                                 <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading" style="height:40px;">
                              <!--   <div class="row"> -->
                                   
                                    

                                      <!--  -->
                                    <span style="float:right;">
                                      <div class="col-lg-2">
                                      <?php 
                                if(isset($_GET['submitnm']))    { // Show Only if Search Action Performed ?>
                                  <!--   <span style="float:left; padding-right:10px;"> -->
                                       
                                    <button onClick='javascript:location.href="cleaning_report_periodwise.php?unique=<?php echo $unique;?>&p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&habitat=<?php echo $habitat_name;?>&time_comp=<?php echo $completed_dates?>&scedule_date=<?php echo $scedule_date;?>&material=<?php echo $material; ?>"' class="btn btn-primary btn-xs">Refresh</button>
                                
                                    <!-- </span> -->
                                <?php } ?>
                                </div>
                                       <form name="text_search" method="GET">
                                        <div class="col-lg-4">
                                          <input type="hidden" name="unique" id="unique" value="<?php echo $unique;?>">
                                          <input type="hidden" name="p_id" id="p_id" value="<?php echo $p_id;?>">
                                          <input type="hidden" name="sub_id" id="sub_id" value="<?php echo $sub_id;?>">
                                          <input type="hidden" name="habitat" id="habitat" value="<?php echo $habitat_name;?>">
                                          <input type="hidden" name="time_comp" id="time_comp" value="<?php echo $completed_dates;?>">
                                          <input type="hidden" name="scedule_date" id="scedule_date" value="<?php echo $scedule_date;?>">
                                          <input type ="hidden" name="material" id="material" value="<?php echo $material;?>">
                                          <div id="ldt1">

                                                 <input type='text' name='from_date' id="from_date" placeholder='from Date'>&nbsp &nbsp &nbsp
                                                </div>
                                        </div>
                                               <div class="col-lg-4" >
                                               <div id="ldt2">

                                                 <input type='text' name='to_date' id="to_date" placeholder='To Date' autocomplete="off" >&nbsp &nbsp &nbsp
                                                </div>
                                                </div>
                                  <!--   <div class="col-lg-4" style="float: right;"> -->
                                        <div class="col-lg-2" >
                                        <input type='submit' name="submitnm" id="submitnm" style="margin-left: 5px;" value='Search' class="btn btn-success btn-xs" >
                                      <!--   </div> -->
                                        
                                </div>
                                       
                                       </span>
                                     </form>
                                     
                            </div>
                                         
                                    
                                 <!--    </div> -->
                               <!--      </div> -->
                                    
                            
                         <!--             </div> -->
                              
                                
                                 
                            
                                
                           
                            <!-- /.panel-heading -->
                              <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="maintain_table">
                                         <thead> 
                                            <tr style="background-color:#E5AA70;"> 
                                                <th>SLNO.</th>
                                                
                                                <th>Period</th>
                                                
                                                <th>Total QTY</th>
                                                <th>QTY Cleaned</th>
                                               <!--  <th>No.Of Clean Done</th> -->
                                                <th>Pending Qty</th>
                                               
                                               
                                                <th>View</th>
                                                
                                                
                                            </tr> 
                                        </thead> 
                                        <tbody>


<?php

$z=1;
if(isset($_GET['submitnm'])) // For Search
                    {
                     $first_date = $_GET['from_date'];
                    $next_date = $_GET['to_date'];
                    $material = $_GET['material'];
                   
          ?>
           <tr>
                                              <td><?php echo $z;?></td> 
 
                                                
                                                <td> <?php echo $first_date." to ".$next_date;?></td>
                                                <td><?php 
                                                $total_units = mysqli_query($con,"SELECT x.qty as qty_sum FROM resco_cleaning_followup x,resco_prj_material y,resco_prj_material z WHERE x.unique_id=y.unique AND x.material = z.id AND y.module='YES' AND y.id = x.material AND x.follow_date BETWEEN '$first_date' AND '$next_date' AND x.status ='1' AND z.material='$material' AND x.unique_id = '$unique'");
                                              
                                               
                                                $total_qty = mysqli_fetch_object($total_units);
                                                if($total_qty->qty_sum != 0)
                                                {
                                                echo $qty_total = $total_qty->qty_sum;
                                              }
                                              else
                                              {
                                                echo $qty_total = "0";
                                              }

                                                ?></td>
                                                <td><?php 
                                                $total_units = mysqli_query($con,"SELECT sum(x.comp_qty) as comp_qty_sum FROM resco_cleaning_followup x,resco_prj_material y,resco_prj_material z WHERE x.unique_id=y.unique AND x.material = z.id AND y.module='YES' AND y.id = x.material AND x.follow_date BETWEEN '$first_date' AND '$next_date' AND z.material='$material' AND x.status ='1' AND x.unique_id = '$unique'");
                                                $total_qty = mysqli_fetch_object($total_units);
                                                if($total_qty->comp_qty_sum != 0)
                                                {
                                                echo $qty_comp = $total_qty->comp_qty_sum;
                                              }
                                              else
                                              {
                                                echo $qty_comp = "0";
                                              }

                                                ?></td>
                                                <td>
                                                  <?php echo $qty_total -$qty_comp;?>
                                                </td>
                                                 <td> <a href="period_details_cleaning_report.php?unique=<?php echo $unique; ?>&p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&habitat=<?php echo $habitat; ?>&time_comp=<?php echo $completed_dates;?>&scedule_date=<?php echo $scedule_date;?>&first_date=<?php echo $first_date;?>&next_date=<?php echo $next_date;?>&material=<?php echo $material_name;?>" style="text-decoration:none;" class="btn btn-success btn-xs" id='view' ><b>VIEW</b></a></td>
                                                               
                                                 
  </tr>
                                   
                    <?php
                     // $i++; 
                   
                     
               
                    
                 
               
                
                 }  


   //echo "hyy".$m;

else
{

              
$arr_color = array("#FFFFFF","#F5F5F5");
    $color_length = sizeof($arr_color); //2
     $total= sizeof($comp_date);//2
     // echo $limit;
     //print_r($comp_date);
     $x=0;
     // $k = $limit;
    // $i=1;
     
    
    for($a=0; $a < $total; $a++)
    { 
      
      $compqty=0;  
     if($x == 2)
        {
            $x=0;
        }
            
             
                $first_date = array_values($comp_date)[$a];
                $weekdays= new DateTime($first_date);
      $weekdays->modify('+1day');
       $first_date = $weekdays->format('Y-m-d');
                if(($a + 1) == $total)
                {
                    $next_date = $scedule_date;
                }
                else{
                $next_date = array_values($comp_date)[$a+1];
              }

?>
 <tr>
                                              <td><?php echo $z;?></td> 
 
                                                
                                                <td> <?php echo $first_date." to ".$next_date;?></td>
                                                <td><?php 
                                                $total_units = mysqli_query($con,"SELECT x.qty as qty_sum, z.cpty_in FROM resco_cleaning_followup x,resco_prj_material y,resco_prj_material z WHERE x.unique_id=y.unique AND x.material = z.id AND y.module='YES' AND y.id = x.material AND x.follow_date BETWEEN '$first_date' AND '$next_date' AND z.material='$material' AND x.status ='1' AND x.unique_id = '$unique' ");
                                                // echo "SELECT x.qty as qty_sum FROM resco_cleaning_followup x,resco_prj_material y,resco_prj_material z WHERE x.unique_id=y.unique AND x.material = z.id AND y.module='YES' AND y.id = x.material AND x.follow_date BETWEEN '$first_date' AND '$next_date' AND z.material='$material' AND x.status ='1' AND x.unique_id = '$unique' ";


                                                $total_qty = mysqli_fetch_object($total_units);
                                                if($total_qty->cpty_in !='')
                                                {
                                                  $cpty = $total_qty->cpty_in ;
                                                }
                                                else{
                                                  $cpty = '';
                                                }

                                                if($total_qty->qty_sum != 0)
                                                {
                                                echo $qty_total = round($total_qty->qty_sum, 2).' '.$cpty;
                                              }
                                              else
                                              {
                                                echo $qty_total = "0";
                                              }

                                                ?></td>
                                                <td><?php 
                                                $total_units = mysqli_query($con,"SELECT sum(x.comp_qty) as comp_qty_sum, z.cpty_in FROM resco_cleaning_followup x,resco_prj_material y,resco_prj_material z WHERE x.unique_id=y.unique AND x.material = z.id AND y.module='YES' AND y.id = x.material AND x.follow_date BETWEEN '$first_date' AND '$next_date' AND z.material='$material' AND x.status ='1' AND x.unique_id = '$unique'  ");
                                                $total_qty = mysqli_fetch_object($total_units);
                                                if($total_qty->cpty_in !='')
                                                {
                                                  $cpty = $total_qty->cpty_in ;
                                                }
                                                else{
                                                  $cpty = '';
                                                }
                                                if($total_qty->comp_qty_sum != 0)
                                                {
                                                echo $qty_comp = round($total_qty->comp_qty_sum, 2) .' '.$cpty;
                                              }
                                              else
                                              {
                                                echo $qty_comp = "0";
                                              }

                                                ?></td>
                                                <td>
                                                  <?php echo $qty_total -$qty_comp .' '.$cpty;?>
                                                </td>
                                                 <td> <a href="period_details_cleaning_report.php?unique=<?php echo $unique; ?>&p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&habitat=<?php echo $habitat; ?>&time_comp=<?php echo $completed_dates;?>&scedule_date=<?php echo $scedule_date;?>&first_date=<?php echo $first_date;?>&next_date=<?php echo $next_date;?>&material=<?php echo $material_name;?>" style="text-decoration:none;" class="btn btn-success btn-xs" id='view' ><b>VIEW</b></a></td>
                                                               
                                                 
  </tr>
                                   
                    <?php
                     // $i++; 
                     $z++;
                     
               
                    
                 
               
                 $x++;

                 unset($qty_arr);
                 } 
                 } 
               
                //}
  
                 // if($total_results != 0)
                 // {
                    
                
                 
                 
 ?>
<?php // Error Message For Record Not Found.
  if(isset($Error_message))
    {
  echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";
    }
?>
                                        </tbody>
                                    </table>

                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>                          
                 <!-- //Body Ends Here -->      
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
