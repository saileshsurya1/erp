<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
  <!-- 
::Page Nomenclature::

# Module Name: RESCO Module 
# Page Name: period_details_cleaning_report.php 
# About Page: cleaning report of a module period folloup dates
        
# Creation By: Manaswini Samantaray 
# Creation Date: 2021-11-26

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
 $completed_dates = $_GET['time_comp'];
 $unique = $_GET['unique'];
 $scedule_date = $_GET['scedule_date'];
 $first_date = $_GET['first_date'];
 $next_date = $_GET['next_date'];
 $habitat = $_GET['habitat'];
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

function getPic()
{
   var select_search = document.getElementById('select_search').value;
   if(select_search == '1')
   {

     // $('#spname').datetimepicker();
     showDate();
   }
  
   else
   {
    //alert(select_search);
   $('#ldt').load('txtfeild.php').fadeIn('fast');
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
                     <span><button onClick='javascript:location.href="cleaning_report_periodwise.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&habitat=<?php echo $habitat;?>&time_comp=<?php echo $completed_dates;?>&unique=<?php echo $unique;?>&scedule_date=<?php echo $scedule_date;?>&material=<?php echo $material;?>"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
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
                       <label for="material">Material:</label> 
                       <?php 
                      
                             echo $material_name = $_GET['material'] ;
                                                 ?>
                    </div>
                    <div class="col-lg-6">
                       <label for="Period">Period:</label> 
                       <?php 
                      
                             echo $first_date." to ".$next_date;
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
                                       
                        <button onClick='javascript:location.href="period_details_cleaning_report.php?unique=<?php echo $unique;?>&p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&habitat=<?php echo $habitat_name;?>&time_comp=<?php echo $completed_dates?>&scedule_date=<?php echo $scedule_date;?>&first_date=<?php echo $first_date;?>&next_date=<?php echo $next_date;?>&material=<?php echo $material;?>"' class="btn btn-primary btn-xs">Refresh</button>
                                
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
                                          <input type="hidden" name="first_date" id="first_date" value="<?php echo $first_date;?>">
                                          <input type="hidden" name="next_date" id="next_date" value="<?php echo $next_date;?>">
                                           <input type="hidden" name="material" id="material" value="<?php echo $material;?>">
                                          <select  name="select_search"  id="select_search" style="height: 21px;" onchange="getPic()">
                                             <option value>--select by search--</option>
                                              <option value="1">Clean Date</option>
                                              <!-- <option value = "2">Period</option> -->
                                              <option value = "3">Material</option>
                                              <option value = "4">Total Qty</option>
                                              <option value = "5">QTY Cleaned</option>
                                              <!-- <option value="6">Pending Qty</option> -->
                                             </select>
                                        </div>
                                               <div class="col-lg-4" >
                                               <div id="ldt">

                                                 <input type='text' name='spname' placeholder='Search Asset-Name'  id="spname" autocomplete="off" >&nbsp &nbsp &nbsp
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
                                                <th>Clean Date</th>
                                               
                                                <th>Material</th>
                                                <th>Total QTY</th>
                                                <th>QTY Cleaned</th>
                                               <!--  <th>No.Of Clean Done</th> -->
                                                <th>Pending Qty</th>
                                                <th>Cleaning Photo/Vedio</th>
                                                <th>Details</th>
                                               
                                                
                                                
                                            </tr> 
                                        </thead> 
                                        <tbody>


<?php
if(isset($_GET['submitnm'])) // For Search
                    {
                    $search = $_GET['select_search'];
                    if($search == 1)
                {
                   $spname = mysqli_real_escape_string($con,$_GET['spname']);
                   $result = mysqli_query($con,"SELECT x.*,x.material as xmaterial FROM resco_cleaning_followup x, resco_prj_material y WHERE x.unique_id=y.unique AND y.module='YES' AND y.id = x.material AND x.follow_date = '$spname' AND x.status ='1' AND x.unique_id = '$unique' AND y.material = '$material'"); 
                 
 
//echo "SELECT * FROM `resco_cleaning_followup` WHERE `follow_date` BETWEEN '$first_date' AND '$next_date' AND status ='1' AND `unique_id` = '$unique'";
 $value = mysqli_num_rows($result);
                }

                else if($search == 3)
                {

                   $spname = mysqli_real_escape_string($con,$_GET['spname']);
                   $result = mysqli_query($con,"SELECT x.*,x.material as xmaterial,z.* FROM resco_cleaning_followup x, resco_prj_material y,resco_prj_material z WHERE x.material = z.id AND z.material LIKE '%$spname%' AND x.unique_id=y.unique AND y.module='YES' AND y.id = x.material AND x.follow_date BETWEEN '$first_date' AND '$next_date' AND x.status ='1' AND x.unique_id = '$unique'AND y.material = '$material'"); 
                   // echo "SELECT x.*,z.* FROM resco_cleaning_followup x, resco_prj_material y,resco_prj_material z WHERE x.material = z.id AND z.material LIKE '%$spname%' AND x.unique_id=y.unique AND y.module='YES' AND y.id = x.material AND x.follow_date BETWEEN '$first_date' AND '$next_date' AND x.status ='1' AND x.unique_id = '$unique'";
                  // $result = mysqli_query($con,"SELECT x.*,y.*,x.material as xmaterial FROM resco_cleaning_followup x,resco_prj_material y WHERE x.material = y.id AND y.material LIKE '%$spname%'  AND x.follow_date BETWEEN '$first_date' AND '$next_date' AND x.status ='1' AND x.unique_id = '$unique' ");  
                  //echo "SELECT x.*,y.* FROM resco_cleaning_followup x,resco_prj_material y,x.material as xmaterial WHERE x.material = y.id AND y.material LIKE '%$spname%'  AND x.follow_date BETWEEN '$first_date' AND '$next_date' AND x.status ='1' AND x.unique_id = '$unique'";
 
//echo "SELECT * FROM `resco_cleaning_followup` WHERE `follow_date` BETWEEN '$first_date' AND '$next_date' AND status ='1' AND `unique_id` = '$unique'";
 $value = mysqli_num_rows($result);       
                }
                else if($search == 4)
                {
                  $spname = mysqli_real_escape_string($con,$_GET['spname']);
                  $result = mysqli_query($con,"SELECT x.*,x.material as xmaterial FROM resco_cleaning_followup x, resco_prj_material y WHERE x.unique_id=y.unique AND y.module='YES' AND y.id = x.material AND x.follow_date BETWEEN '$first_date' AND '$next_date' AND x.status ='1' AND x.unique_id = '$unique' AND  x.qty ='$spname' AND y.material = '$material'"); 
                    // $result = mysqli_query($con,"SELECT *,`material` as xmaterial FROM `resco_cleaning_followup` WHERE `qty`='$spname'AND`follow_date` BETWEEN '$first_date' AND '$next_date' AND status ='1' AND `unique_id` = '$unique'");  
 
//echo "SELECT * FROM `resco_cleaning_followup` WHERE `follow_date` BETWEEN '$first_date' AND '$next_date' AND status ='1' AND `unique_id` = '$unique'";
 $value = mysqli_num_rows($result);

                }
                else if($search == 5)
                {
                  $spname = mysqli_real_escape_string($con,$_GET['spname']);
                   $result = mysqli_query($con,"SELECT x.*,x.material as xmaterial FROM resco_cleaning_followup x, resco_prj_material y WHERE x.unique_id=y.unique AND y.module='YES' AND y.id = x.material AND x.follow_date BETWEEN '$first_date' AND '$next_date' AND x.status ='1' AND x.unique_id = '$unique' AND x.comp_qty ='$spname' AND y.material = '$material'"); 
                    // $result = mysqli_query($con,"SELECT *,`material` as xmaterial FROM `resco_cleaning_followup` WHERE `comp_qty`='$spname'AND`follow_date` BETWEEN '$first_date' AND '$next_date' AND status ='1' AND `unique_id` = '$unique' ");  
 
//echo "SELECT * FROM `resco_cleaning_followup` WHERE `follow_date` BETWEEN '$first_date' AND '$next_date' AND status ='1' AND `unique_id` = '$unique'";
 $value = mysqli_num_rows($result);
                }
                  else if($search == 6)
                {
                  $spname = mysqli_real_escape_string($con,$_GET['spname']);
                  $rest = mysqli_query($con,"SELECT *l FROM `resco_cleaning_followup` WHERE `follow_date` BETWEEN '$first_date' AND '$next_date' AND status ='1' AND `unique_id` = '$unique'");
                  while($rest_data = mysqli_fetch_object($rest))
                  {
                    $total_qty = $rest_data->qty;
                    $comp_qty = $rest_data->comp_qty;
                    $pending = $total_qty - $comp_qty;
                    if($pending == $spname)
                    {
                      $result = mysqli_query($con,"SELECT * FROM `resco_cleaning_followup` WHERE `follow_date` BETWEEN '$first_date' AND '$next_date' AND status ='1' AND `unique_id` = '$unique' AND `qty`='$rest_data->qty' AND `comp_qty`='$rest_data->comp_qty'");  
 
//echo "SELECT * FROM `resco_cleaning_followup` WHERE `follow_date` BETWEEN '$first_date' AND '$next_date' AND status ='1' AND `unique_id` = '$unique'";
              $value = mysqli_num_rows($result); 
                    }

                  }



                }


               }    
               else
               {

$result = mysqli_query($con,"SELECT x.*,x.material as xmaterial FROM resco_cleaning_followup x, resco_prj_material y WHERE x.unique_id=y.unique AND y.module='YES' AND y.id = x.material AND x.follow_date BETWEEN '$first_date' AND '$next_date' AND x.status ='1' AND x.unique_id = '$unique' AND y.material = '$material'"); 

               }
               $i = 1;
                while($fetch=mysqli_fetch_object($result))
        {

?>
<tr>
    <td><?php echo $i;?></td> 
 
                                                <td>
                                                    <?php echo $fetch->follow_date;?>
                                                </td> 
                                                                <td>
                                                    <?php
                                                   $material = mysqli_query($con,"SELECT * FROM `resco_prj_material` WHERE `id`='$fetch->xmaterial'");
                                                 $material_details = mysqli_fetch_object($material);
                                                 echo $material_details->material ;
                                                     ?>
                                                </td>
                                                 <td>
                                                    <?php
                                                    //echo round($total_panel = $fetch->qty, 2) .' Kw';
                                                    //echo $total_panel = $fetch->qty;
                                                    if($material_details->cpty_in !='')
                                                    {
                                                      $cpty = $material_details->cpty_in ;
                                                    }
                                                    else{
                                                      $cpty = '';
                                                    }
                                                    echo round($total_qty = $fetch->qty, 2) .' '.$cpty;
                                                    ?>
                                                </td>
                                                <td>
                                                  <?php
                                                  // $qty_comp = mysqli_query($con,"SELECT sum(`comp_qty`) as comp_qty_sum FROM `resco_cleaning_followup` WHERE `follow_date` BETWEEN '$first_date' AND '$next_date' AND status ='1' AND `unique_id` = '$unique' AND `material` = '$fetch->xmaterial'");
                                                  // $total_qty = mysqli_fetch_object($qty_comp);
                                                  // if(mysqli_num_rows($qty_comp)>0)
                                                  // {
                                                  //   echo $compqty = $total_qty->comp_qty_sum;
                                                  // }
                                                  // else
                                                  // {
                                                  //   echo "0";
                                                  // }
                                                  //echo $sum_qty = $fetch->comp_qty+$fetch->totl_sum_qty .' Kw';
                                                  echo $sum_qty = $fetch->comp_qty+$fetch->totl_sum_qty .' '.$cpty;
                                                  ?>
                                                </td>
                                                <td>
                                                  <?php echo $total_qty-$sum_qty .' '.$cpty; //echo $total_panel-$sum_qty .' Kw';?>
                                                </td>
                                                 <td>
                                                    <?php
                                                    $data = $fetch->attach_photo;
                                                    $photo_arr =  explode(",",$data);
                                                
                                                    ?>
                                                    <ul> 
                                                      <?php
                                                      if (!empty($photo_arr))
                                                      {

                                                       
                                                      foreach ($photo_arr as $document)
                                                      {
                                                      ?>
                                                      <li><a href="cleaningdata/<?php echo $document; ?>" target="_blank"><?php echo $document; ?></a></li>
                                                      <?php
                                                      }
                                                      
                                                    }
                                                    else{
                                                      echo  "<li><b>No Updates Available</b></li>";
                                                    }
                                                      ?>
                                                      </ul> 
                                                </td>
                                                <td>
                                                    <?php echo $fetch->notes;?>
                                                </td>
</tr>
<?php
$i++;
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
