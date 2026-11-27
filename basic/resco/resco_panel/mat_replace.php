
 <?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
 <!-- 
::Page Nomenclature::

# Module Name: RESCO Module 
# Page Name: add_material_detail.php 
# About Page: add material list to the product details
        
# Creation By: Manaswini Samantaray 
# Creation Date: 2021-08-09

# Modification By: Manaswini Samantaray
# Modification Date: 2021-08-09 

# Linked Page(s): add_material_detail.php
# Database Tables: resco_prj_material_replacement

-->
<?php
if(isset($_GET['mat_unique']))
{
 
 $material_unique = $_GET['mat_unique'];
 if(isset($_POST['unitsbmt']))
{
    
    $material = mysqli_real_escape_string($con,$_POST['material']);
    $manufacturer = mysqli_real_escape_string($con,$_POST['manufacturer']);
    $install_date = $_POST['r_date'];
    $qty =$_POST['qty'];
    $manufacturer = $_POST['manufacturer'];
    
    $reson = mysqli_real_escape_string($con,$_POST['reson']);
    
    $to_day = date('Y-m-d');

  $insert = mysqli_query($con,"INSERT INTO `resco_prj_material_replacement` (`mat_unique`,`replace_date`,`qty`,`manufacturer`, `reson`, `status`,`current_date`) VALUES ('$material_unique','$install_date', '$qty','$manufacturer','$reson' ,'1','$to_day')");
   if($insert){
      $msg="RESCO material replace is success";
      ?>
      <script type="text/javascript">
        setTimeout(function(){location.href="mat_replace.php?msg=<?php echo $msg; ?>&mat_unique=<?php echo $material_unique;?>"} , 100);
      </script>
      <?php

  }
  else {
       $msgel="Unsuccessfull in material replace ...retry again";

}

    
    }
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
                                $(document).ready(function () {
                                $('#r_date').datetimepicker({

                                    format:'YYYY-MM-DD',
                                    
                                    
                                    widgetPositioning:{
                                      horizontal: 'auto',
                                      vertical: 'bottom'
                                     
                                  }
                                   
                                  });
                                });
                                </script>
                               
<script type="text/javascript">
     $(document).ready(function () {
        $('#hid_row').hide();
         $("#reson").keyup(function() {
        $('#hid_row').show();

        });

     });
</script>
<script type="text/javascript">
  function validateNumber(event) {
    var key = window.event ? event.keyCode : event.which;
    if (event.keyCode === 8 || event.keyCode === 46) {
        return true;
    } else if ( key < 48 || key > 57 ) {
        return false;
    } else {
        return true;
    }
};

</script>
<script>
// Form Validation
$(document).ready(function(){
    
$("#unitsbmt").click(function(){

var replace_date =$("#r_date").val();
var qty = $("#qty").val();
var manufacturer = $("#manufacturer").val();

var reson = $("#reson").val(); 





if( replace_date == ''){
  $('#manufacturer').css("border","1px solid #D3D3D3");
$('#r_date').css("border","2px solid #ec1313");
alert("Please give replaced date of manufacturer raised");
$('#r_date').focus();
return false;
}
if( qty == ''){
  $('#r_date').css("border","1px solid #D3D3D3");
$('#qty').css("border","2px solid #ec1313");
alert("Please give quantity");
$('#qty').focus();
return false;
}
if( manufacturer == ''){
  $('#qty').css("border","1px solid #D3D3D3");
$('#manufacturer').css("border","2px solid #ec1313");
alert("Please give manufacturer name");
$('#manufacturer').focus();
return false;
}
if(reson == '')
{
   
 $('#manufacturer').css("border","1px solid #D3D3D3");
$('#reson').css("border","2px solid #ec1313");
alert("Please give material");
$('#reson').focus();
return false;
}


else {
    return true;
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
                        <h4 class="page-header">Mateial Details:</h4>
                        <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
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
                  <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading" style="height: 40px;">
                            
                                    
                                <span style="float:right;">
                                <form id="abcd" name='search' method='get'>
                                    <input type='text' name='spname' placeholder='Search Manufacturer-Name' autocomplete='off' style="width:105px;" required>
                                    <input type="hidden" name="mat_unique" value="<?php echo $material_unique; ?>">
                                    <input type='submit' value='Search' id="abcd" class="btn btn-success btn-xs">
                                </form>
                                </span>
                            <?php if(isset($_GET['spname']))    { // Show Only if Search Action Performed ?>
                                <span style="float:right; padding-right:10px;">
                                <button onClick='javascript:location.href="mat_replace.php?mat_unique=<?php echo $material_unique;?>"' class="btn btn-primary btn-xs">Refresh</button>
                                </span>
                            <?php } ?>
                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead> 
                                            <tr> 
                                                 <th>SlNO</th>
                                                <th>Date</th>
                                                <th>QTY</th>
                                                
                                                <th>Manufacturer</th>
                                                <th>RESON</th>
                                                
                                            </tr> 
                                        </thead> 
                                        <tbody>
                                            <?php if(!isset($_GET['spname']))    { // Show Only if Search Action Performed ?>
                                            
                                            <tr>
                                                <form name='insert' method='POST'>
                                                <td></td>
                                                <td>
                                                    <input type="text" name="r_date" id="r_date" class="form-control">
                                                </td>
                                                <td>
                                                    <input type="text" name="qty" id="qty" class="form-control" onkeypress="return validateNumber(event);" >
                                                </td>
                                                <td>
                                                    <input type="text" name="manufacturer" id="manufacturer" class="form-control">
                                                </td>
                                                <td>
                                                    <input type="text" name="reson" id="reson" class="form-control">
                                                </td>
                                                
                                       
                                            </tr>
                                            <tr id="hid_row">
                                                <td colspan="11">
                                           <input type="submit" name="unitsbmt"  id="unitsbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;" > 
                                          </td>
                                      </form>
                                            </tr>
                                            <?php
                                        }
                                            ?>



<?php
// Pagination
    
    $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `resco_prj_material_replacement` where `status`='1' AND `mat_unique` = '$material_unique'");
    $total_pages = mysqli_fetch_array($query);
    $total_pages = $total_pages['num'];
    
    $limit = 30;                                 // How many items to show per page
    
    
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
            $pagination.= "<a href=\"?page=1&mat_unique=$material_unique\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
            $pagination.= "<a href=\"?page=$prev&mat_unique=$material_unique\">« Previous</a> &nbsp;&nbsp;&nbsp;";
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
                  $pagination .= '<a href="?page='.$i.'&mat_unique='.$material_unique.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
             }
        
        else
          {
                 for($i = $first_number; $i <= $showing_limit; $i++)
             
                {
                 $pagination .= '<a href="?page='.$i.'&mat_unique='.$material_unique.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                }
          }
        
        // Next button
        if ($page < $last_number)
            {
            $pagination.= "<a href=\"?page=$next&mat_unique=$material_unique\">Next »</a> &nbsp;&nbsp;&nbsp;";
            $pagination.= "<a href=\"?page=$lastpage&mat_unique=$material_unique\">Last »|</a>";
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
                $result = mysqli_query($con,"SELECT * FROM `resco_prj_material_replacement` WHERE `mat_unique` = '$material_unique' AND `status` = '1' AND `manufacturer` LIKE '%$spname%' ORDER BY `id` ASC"); 
                    }
                else // For Normal
                    {
                $result = mysqli_query($con,"SELECT * FROM `resco_prj_material_replacement` WHERE `mat_unique` = '$material_unique' AND `status` = '1' ORDER BY `id` ASC limit $start,$limit"); 
               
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
    <td><?php echo $i;?></td>
    <td><?php echo $fetch->replace_date;?></td>
     <td><?php echo $fetch->qty;?></td>
      <td><?php echo $fetch->manufacturer;?></td>
       <td><?php echo $fetch->reson;?></td>
</tr>

                                   
                                              
<?php $i++; } ?>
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
