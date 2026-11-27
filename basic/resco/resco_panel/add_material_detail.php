<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: RESCO Module 
# Page Name: add_material_detail.php 
# About Page: add material list to the product details
        
# Creation By: Manaswini Samantaray 
# Creation Date: 2021-08-06

# Modification By: Manaswini Samantaray
# Modification Date: 2021-11-24  

# Linked Page(s): mat_replace.php, deetail_listing.php 
# Database Tables: resco_prj_material

-->

<?php
if(isset($_GET['p_id']))
{  
  $p_id = $_GET['p_id'];
  $sub_id = $_GET['sub_id'];
  $bms = $_GET['bms'];
  $unique = $_GET['unique'];

  if(isset($_POST['unitsbmt'])) /// add query 
  {
    $material_unique = date('ymdhis');
    $material = mysqli_real_escape_string($con,$_POST['material']);
    $manufacturer = mysqli_real_escape_string($con,$_POST['manufacturer']);
    $install_date = $_POST['i_date'];
    $qty = mysqli_real_escape_string($con,$_POST['qty']);
    $unit = mysqli_real_escape_string($con,$_POST['unit']);
    $modul_cpty = mysqli_real_escape_string($con,$_POST['modul_cpty']);
    $cpty_in = mysqli_real_escape_string($con,$_POST['cpty_in']);
    $totl_cpty = mysqli_real_escape_string($con,$_POST['totl_cpty']);
    $material_location = $_POST['mat_loc'];
    $cover_type =$_POST['cover_type'];
    $area_position = mysqli_real_escape_string($con,$_POST['area_position']);
    $facing_direction = mysqli_real_escape_string($con,$_POST['facing_direction']);
    $to_day = date('Y-m-d');
    if(isset($_POST['check_module']))
    {
      $module = "YES";
    }
    else{
      $module = "No";

    }
    $insert = mysqli_query($con,"INSERT INTO `resco_prj_material`(`prj_id`, `subprj_id`, `bms`, `unique`, `mat_unique`, `module`, `material`, `manufacturer`, `install_dt`, `qty`, `unit`, `modul_cpty`,`cpty_in`, `totl_cpty`, `mat_location`, `cover_type`, `area_position`, `facing_direction`, `current_date`, `status`) VALUES ('$p_id','$sub_id', '$bms','$unique','$material_unique','$module','$material','$manufacturer','$install_date','$qty','$unit','$modul_cpty','$cpty_in','$totl_cpty','$material_location','$cover_type','$area_position','$facing_direction','$to_day','1')");
    if($insert){
      $msg="RESCO material add is success";
      ?>
      <script type="text/javascript">
        setTimeout(function(){location.href="add_material_detail.php?msg=<?php echo $msg; ?>&p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&bms=<?php echo $bms;?>&unique=<?php echo $unique; ?>"} , 100);
      </script>
      <?php
    }
    else {
      $msgel="Unsuccessfull in material adding...retry again";
    }
  }
  if(isset($_POST['replacesbmt']))
  {
    // $material = mysqli_real_escape_string($con,$_POST['material']);
    $material_unique = $_POST['mat_unique'];
    $install_date = $_POST['r_date'];
    $qty =$_POST['qty1'];
    $modul_cpty = mysqli_real_escape_string($con,$_POST['modul_cpty1']);
    $cpty_in = mysqli_real_escape_string($con,$_POST['cpty_in1']);
    $totl_cpty = mysqli_real_escape_string($con,$_POST['totl_cpty1']);
    $manufacturer = mysqli_real_escape_string($con,$_POST['manufacturer1']);;
    $reson = mysqli_real_escape_string($con,$_POST['reson']);
    $to_day = date('Y-m-d');

    

    // $get_dtls = mysqli_query($con, "SELECT * FROM `resco_prj_material_replacement` WHERE mat_unique='$material_unique' AND status='1' ");
    // //while($ftch_dtls = mysqli_fetch_object($get_dtls)){
    // $ftch_dtls = mysqli_fetch_object($get_dtls);
    //   if($ftch_dtls->reson==''){
    //     $insert = mysqli_query($con, "UPDATE `resco_prj_material_replacement` SET `reson`='$reson' WHERE `mat_unique`='$material_unique'");
    //   }
    //   if($ftch_dtls->reson!=''){
        $get_dtls1 = mysqli_query($con, "SELECT * FROM `resco_prj_material` WHERE `mat_unique`='$material_unique' ");
        $ftch_dtls1 = mysqli_fetch_object($get_dtls1);
        $install_date1 = $ftch_dtls1->install_dt;
        $qty2 = $ftch_dtls1->qty;
        $modul_cpty2 = $ftch_dtls1->modul_cpty;
        $cpty_in2 = $ftch_dtls1->cpty_in;
        $totl_cpty2 = $ftch_dtls1->totl_cpty;
        $manufacturer1 = $ftch_dtls1->manufacturer;
       
        $insert = mysqli_query($con,"INSERT INTO `resco_prj_material_replacement` (`mat_unique`,`replace_date`,`qty`,`modul_cpty`,`cpty_in`,`totl_cpty`,`manufacturer`, `reson`, `status`,`current_date`) VALUES ('$material_unique','$install_date1', '$qty2','$modul_cpty2','$cpty_in2','$totl_cpty2','$manufacturer1','$reson' ,'1','$to_day')");
      //}
    
    $updt_rplce = mysqli_query($con, "UPDATE `resco_prj_material` SET `manufacturer`='$manufacturer',`install_dt`='$install_date',`qty`='$qty',`modul_cpty`='$modul_cpty',`cpty_in`='$cpty_in',`totl_cpty`='$totl_cpty' WHERE `mat_unique`='$material_unique'"); 
   if($insert && $updt_rplce){
      $msg="RESCO material replace is success";
      ?>
     <script type="text/javascript">
        setTimeout(function(){location.href="add_material_detail.php?msg=<?php echo $msg; ?>&p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>&bms=<?php echo $bms;?>&unique=<?php echo $unique; ?>"} , 100);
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
      <title>RESCO Mateial Details : Suryam Group</title>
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
          $('#i_date').datetimepicker({
            format:'YYYY-MM-DD',
            widgetPositioning:{
              horizontal: 'auto',
              vertical: 'bottom'
            }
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
      <script type="text/javascript">
        $(document).ready(function () {
          $('#hid_row').hide();
           $("#facing_direction").keyup(function() {
            $('#hid_row').show();
          });
         });
      </script>
      <script>
        // Form Validation
        $(document).ready(function(){
          $("#unitsbmt").click(function(){
            var material = $("#material").val(); 
            var manufacturer = $("#manufacturer").val();
            var install_date =$("#i_date").val();
            var qty = $("#qty").val();
            var unit = $("#unit").val();
            var modul_cpty = $("#modul_cpty").val();
            var cpty_in = $("#cpty_in").val();
            var mat_location =$("#mat_loc").val();
            var cover_type = $("#cover_type").val();
            var area_position = $("#area_position").val();
            var facing_direction = $("#facing_direction").val();

            if(material == '')
            {

              $('#material').css("border","2px solid #ec1313");
              alert("Please give material");
              $('#material').focus();
              return false;
            }
            if( manufacturer == ''){
              $('#material').css("border","1px solid #D3D3D3");
              $('#manufacturer').css("border","2px solid #ec1313");
              alert("Please give manufacturer name");
              $('#manufacturer').focus();
              return false;
            }
            if( install_date == ''){
              $('#manufacturer').css("border","1px solid #D3D3D3");
              $('#i_date').css("border","2px solid #ec1313");
              alert("Please give date of manufacturer raised");
              $('#i_date').focus();
              return false;
            }
            if( qty == ''){
              $('#i_date').css("border","1px solid #D3D3D3");
              $('#qty').css("border","2px solid #ec1313");
              alert("Please give quantity");
              $('#qty').focus();
              return false;
            }
            if( unit == ''){
              $('#qty').css("border","1px solid #D3D3D3");
              $('#unit').css("border","2px solid #ec1313");
              alert("Please give unit");
              $('#unit').focus();
              return false;
            }
            if( modul_cpty == ''){
              $('#unit').css("border","1px solid #D3D3D3");
              $('#modul_cpty').css("border","2px solid #ec1313");
              alert("Please Give Specification");
              $('#modul_cpty').focus();
              return false;
            }
            if( cpty_in == ''){
              $('#unit,#modul_cpty').css("border","1px solid #D3D3D3");
              $('#cpty_in').css("border","2px solid #ec1313");
              alert("Please Select Capsity In");
              $('#cpty_in').focus();
              return false;
            }
            if( mat_location == ''){
              $('#unit').css("border","1px solid #D3D3D3");
              $('#mat_loc').css("border","2px solid #ec1313");
              alert("Please give material location");
              $('#mat_loc').focus();
              return false;
            }
            if( cover_type == ''){
              $('#mat_loc').css("border","1px solid #D3D3D3");
              $('#cover_type').css("border","2px solid #ec1313");
              alert("Please give cover type");
              $('#cover_type').focus();
              return false;
            }
            if( area_position == ''){
              $('#cover_type').css("border","1px solid #D3D3D3");
              $('#area_position').css("border","2px solid #ec1313");
              alert("Please give the area position");
              $('#area_position').focus();
              return false;
            }
            if( facing_direction == ''){
              $('#area_position').css("border","1px solid #D3D3D3");
              $('#facing_direction').css("border","2px solid #ec1313");
              alert("Please give the facingg direction");
              $('#facing_direction').focus();
              return false;
            }
            else {
              return true;
            }
          });

          $("#replacesbmt").click(function(){
            var replace_date =$("#r_date").val();
            var qty = $("#qty1").val();
            var modul_cpty1 = $("#modul_cpty1").val();
            var cpty_in1 = $("#cpty_in1").val();
            var manufacturer = $("#manufacturer1").val();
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
              $('#qty1').css("border","2px solid #ec1313");
              alert("Please give quantity");
              $('#qty1').focus();
              return false;
            }
            if( modul_cpty1 == ''){
              $('#qty1').css("border","1px solid #D3D3D3");
              $('#modul_cpty1').css("border","2px solid #ec1313");
              alert("Please Give Specification");
              $('#modul_cpty1').focus();
              return false;
            }
            if( cpty_in1 == ''){
              $('#qty1,#modul_cpty1').css("border","1px solid #D3D3D3");
              $('#cpty_in1').css("border","2px solid #ec1313");
              alert("Please Select Capsity In");
              $('#cpty_in1').focus();
              return false;
            }
            if( manufacturer == ''){
              $('#qty1').css("border","1px solid #D3D3D3");
              $('#manufacturer1').css("border","2px solid #ec1313");
              alert("Please give manufacturer name");
              $('#manufacturer1').focus();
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
      <script>
        // function get_totlcpty(){
        //   var qty = parseFloat($("#qty").val()); 
        //   var modul_cpty = parseFloat($("#modul_cpty").val());
        //   var totlcpty =0;
        //   if(qty != '' && modul_cpty != '' )
        //   {
        //     totlcpty = parseFloat(qty * modul_cpty);
        //     //alert(totlcpty);
        //     $("#totl_cpty").val((totlcpty).toFixed(2));
        //   }
        // }
        function get_totlcpty(){
          var qty = parseFloat($("#qty").val()); 
          var modul_cpty = parseFloat($("#modul_cpty").val());
          var totlcpty =0;
          if(qty != '' && modul_cpty == '0' )
          {
            totlcpty = parseFloat($("#qty").val());
            //alert(totlcpty);
            $("#totl_cpty").val(totlcpty);
          }
          if(qty != '' && modul_cpty != '0' )
          {
            totlcpty = parseFloat(qty * modul_cpty);
            //alert(totlcpty);
            $("#totl_cpty").val((totlcpty).toFixed(2));
          }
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
              <h4 class="page-header">Mateial Details:</h4>
              <span>
                <button onClick='javascript:location.href="deetail_listing.php?&p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>
              </span>
              <?php 
              if(isset($_GET['msg'])) 
              { 
                $msg = $_GET['msg'];
                echo "<i style=color:#33D15B;>".$msg."</i>";
              } ?>
              <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <div class="col-lg-12">
            <p style="color: red;">*clicking on checkbox denote the material added is a module.</p>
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
                      <input type='text' name='spname' placeholder='Search Material-Name' autocomplete='off' style="width:105px;" required>
                      <input type="hidden" name="p_id" value="<?php echo $p_id;?>">
                      <input type="hidden" name="sub_id" value="<?php echo $sub_id;?>">
                      <input type="hidden" name="bms" value="<?php echo $bms;?>">
                      <input type="hidden" name="unique" value="<?php echo $unique;?>">
                      <input type='submit' value='Search' id="abcd" class="btn btn-success btn-xs">
                    </form>
                  </span>
                  <?php if(isset($_GET['spname']))
                  { // Show Only if Search Action Performed ?>
                    <span style="float:right; padding-right:10px;">
                    <button onClick='javascript:location.href="add_material_detail.php?p_id=<?php echo $p_id?>&sub_id=<?php echo $sub_id?>&bms=<?php echo $bms;?>&unique=<?php echo $unique;?>"' class="btn btn-primary btn-xs">Refresh</button>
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
                          <th>Material</th>
                          <th>Manufacturer</th>
                          <th>Install Dt</th>
                          <th>QTY</th>
                          <th>UOM</th>
                          <th>Specification</th>
                          <th>CapacityIN</th>
                          <th>Total CPTY</th>
                          <th>Indoor/Outdoor</th>
                          <th>Covered or Not</th>
                          <th>Location</th>
                          <th>Facing Direction</th>
                          <th>Replacement</th>
                        </tr> 
                      </thead> 
                      <tbody>
                        <?php if(!isset($_GET['spname']))    
                        { // Show Only if Search Action Performed 
                          ?>
                          <tr>
                            <form name='insert' method='POST'>
                              <td>
                                <input type="checkbox" name="check_module" id="check_module" value="">
                              </td>
                              <td>
                                <input type="text" name="material" id="material" class="form-control" autocomplete="off">
                              </td>
                              <td>
                                <input type="text" name="manufacturer" id="manufacturer" class="form-control" autocomplete="off">
                              </td>
                              <td>
                                <input type="text" name="i_date" id="i_date" class="form-control" autocomplete="off">
                              </td>
                              <td>
                                <input type="text" name="qty" id="qty" class="form-control"  onkeypress="return validateNumber(event);" autocomplete="off" onkeyup="get_totlcpty();">
                              </td>
                              <td>
                                <input type="text" name="unit" id="unit" class="form-control" autocomplete="off">
                              </td>
                              <td>
                                <input type="text" name="modul_cpty" id="modul_cpty" class="form-control" autocomplete="off" onkeypress="return validateNumber(event);" onkeyup="get_totlcpty();">
                              </td>
                              <td>
                                <select name="cpty_in" id="cpty_in" class="form-control">
                                  <option value="">-SELECT-</option>
                                  <option value="Wp">Wp</option>
                                  <option value="Kw">Kw</option>
                                  <option value="Mtr">Meter</option>
                                  <option value="V">Volt </option>
                                  <option value="A">Ampere</option>
                                  <option value="No.">Number</option>

                                </select>
                              </td>
                              <td>
                                <input type="text" name="totl_cpty" id="totl_cpty" class="form-control" autocomplete="off" readonly>
                              </td>
                              <td>
                                <!-- <input type="text" name=" " id="unit" class="form-control"> -->
                                <select name="mat_loc" id="mat_loc" class="form-control">
                                  <option value="">--SELECT--</option>
                                  <option value="outdoor">Outdoor</option>
                                  <option value="indoor">Indoor</option>
                                </select>
                              </td>
                              <td>
                                <select name="cover_type" id="cover_type" class="form-control">
                                  <option value="">--SELECT--</option>
                                  <option value="Covered">Covered</option>
                                  <option value="Not Covered">Not Covered</option>
                                </select>
                              </td>
                              <td>
                                <input type="text" name="area_position" id="area_position" class="form-control" autocomplete="off">
                              </td>
                              <td >
                                <input type="text" name="facing_direction" id="facing_direction" class="form-control" autocomplete="off">
                              </td>
                              <td></td>
                            </tr>
                            <tr id="hid_row">
                              <td colspan="14">
                                <input type="submit" name="unitsbmt"  id="unitsbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;" > 
                              </td>
                            </tr>
                          </form>
                        <?php
                        }
                        ?>
                        <?php
                        // Pagination
                        $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `resco_prj_material` WHERE `status` = '1'");
                        $total_pages = mysqli_fetch_array($query);
                        $total_pages = $total_pages['num'];
                        // echo $total_pages;
                        $limit = 30;// How many items to show per page
                        if(isset($_GET['page'])) 
                        { 
                          $page = $_GET['page'];
                        }else{
                          $page = 0;
                        }
                            
                        if($page) 
                          $start = ($page - 1) * $limit;// First item to display on this page
                        else
                          $start = 0; // If no page var is given, set start to 

                        /* Setup page vars for display. */
                        if ($page == 0) $page = 1; // If no page var is given, default to 1.
                        $prev = $page - 1;     //0 // Previous page is page - 1

                        $first_number = $prev+1;  //1 // Mid Portion 
                        $showing_limit = $first_number+2; //3 // Pagination

                        $next = $showing_limit + 1;//4 // Next page is page + 1

                        $lastpage = ceil($total_pages/$limit); //1 // Lastpage is = total pages / items per page, rounded up.
                        $last_number = $lastpage-2; //-1
                        $pagination = "";

                        if($lastpage > 1)
                        {   
                          $pagination .= "<div class=\"pagination\">";
                          // Previous button
                          if ($page > 1) 
                          {
                            $pagination.= "<a href=\"?page=1&p_id=$p_id&sub_id=$sub_id&bms=$bms&unique=$unique\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
                              $pagination.= "<a href=\"?page=$prev&p_id=$p_id&sub_id=$sub_id&bms=$bms&unique=$unique\">« Previous</a> &nbsp;&nbsp;&nbsp;";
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
                              $pagination .= '<a href="?page='.$i.'&p_id='.$p_id.'&sub_id='.$sub_id.'&bms='.$bms.'&unique='.$unique.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                            }
                          }
                          else
                          {
                            for($i = $first_number; $i <= $showing_limit; $i++)
                            {
                              $pagination .= '<a href="?page='.$i.'&p_id='.$p_id.'&sub_id='.$sub_id.'&bms='.$bms.'&unique='.$unique.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                            }
                          }
                                
                          // Next button
                          if ($page < $last_number)
                          {
                            $pagination.= "<a href=\"?page=$next\">Next »</a> &nbsp;&nbsp;&nbsp;";
                            $pagination.= "<a href=\"?page=$lastpage\">Last »|</a>";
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
                          $result = mysqli_query($con,"SELECT * FROM `resco_prj_material` WHERE `prj_id` = '$p_id' AND `subprj_id` = '$sub_id' AND `bms`='$bms' AND `unique` = '$unique' AND `status` = '1' AND `material` LIKE '%$spname%' ORDER BY `id` ASC");
                        }
                        else // For Normal
                        {
                          $result = mysqli_query($con,"SELECT * FROM `resco_prj_material` WHERE `prj_id` = '$p_id' AND `subprj_id` = '$sub_id' AND `bms`='$bms' AND `unique` = '$unique' AND `status` = '1' ORDER BY `id` ASC limit $start,$limit"); 
                        }
                        $total_results = mysqli_num_rows($result);
                        if($total_results == 0) // Set For Record Not Found 
                        {
                            $Error_message="NO RECORDS FOUND.";
                        }
                             
                        $i=$start; 
                        while($fetch=mysqli_fetch_object($result))
                        {
                          if($fetch->cpty_in !=''){
                            $cpty = $fetch->cpty_in ;
                          }
                          else{
                            $cpty = '';
                          }
                          ?>
                          <tr>
                            <td>
                              <?php
                              if($fetch->module=='YES'){
                              ?>
                                <input type="checkbox" value="<?php echo $fetch->module;?>" checked disabled alt="This is Module">
                              <?php
                                echo  $i ;
                              }
                              else{
                                echo  $i ;
                              } 
                              ?> 
                            </td>
                            <td><?php echo  $fetch->material;?></td>
                            <td><?php echo  $fetch->manufacturer;?></td>
                            <td><?php echo  $fetch->install_dt;?></td>
                            <td><?php echo  $fetch->qty ;?></td>
                            <td><?php echo  $fetch->unit ;?></td>
                            <td><?php echo  $fetch->modul_cpty.' '.$cpty;?></td>
                            <td><?php //echo  $fetch->cpty_in;?></td>
                            <td><?php echo  round($fetch->totl_cpty, 2) .' '.$cpty;?></td>
                            <td><?php echo  $fetch->mat_location ;?></td>
                            <td><?php echo  $fetch->cover_type ;?></td>
                            <td><?php echo  $fetch->area_position ;?></td>
                            <td><?php echo  $fetch->facing_direction ;?></td>
                            <td><button type="button" id="replace<?php echo $fetch->id; ?>" class="btn btn-warning btn-xs" >REPLACE</button></td>
                          </tr>
                          <?php
                          ////////////////// for Replacement///////////////////
                          if(isset($_GET['page1']))
                          {
                            ?>
                            <script>
                              $(document).ready(function(){
                                $("#showreplace<?php echo $fetch->id; ?>").show();
                              });
                            </script>
                          <?php
                          }
                          else
                          {
                          ?>
                            <script>
                              $(document).ready(function(){
                                $("#showreplace<?php echo $fetch->id; ?>").hide();
                                $("#replace<?php echo $fetch->id; ?>").click(function(){
                                  $("#showreplace<?php echo $fetch->id; ?>").toggle();
                                });
                              });
                            </script>
                          <?php
                          }
                          ?>
                          <tr>
                            <td colspan="14">
                              <div id="showreplace<?php echo $fetch->id; ?>" style = "border-style: solid; border-width: 5px; border-color: darkred;">
                                <div class="table-responsive">
                                  <table class="table table-striped">
                                    <thead> 
                                      <tr> 
                                        <th>SlNO</th>
                                        <th>Date</th>
                                        <th>QTY</th>
                                        <th>Specification</th>
                                        <th>CapacityIN</th>
                                        <th>Total CPTY</th>
                                        <th>Manufacturer</th>
                                        <th>REASON</th>
                                      </tr> 
                                    </thead> 
                                    <tbody>
                                      <?php 
                                      if(!isset($_GET['spname']))
                                      { // Show Only if Search Action Performed ?>
                                        <form name='insert' method='POST'>   
                                          <tr>
                                            <td></td>
                                            <input type="hidden" name="mat_unique" id="mat_unique" value="<?php echo $fetch->mat_unique;?>">
                                            <td>
                                              <input type="text" name="r_date" id="r_date<?php echo $fetch->id; ?>" class="form-control" autocomplete="off" required>
                                            </td>
                                            <td>
                                              <input type="text" name="qty1" id="qty1<?php echo $fetch->id; ?>" class="form-control" onkeypress="return validateNumber(event);" autocomplete="off" required onkeyup="get_totlcpty1(<?php echo $fetch->id; ?>);">
                                            </td>
                                            <td>
                                              <input type="text" name="modul_cpty1" id="modul_cpty1<?php echo $fetch->id; ?>" class="form-control" autocomplete="off" onkeypress="return validateNumber(event);" onkeyup="get_totlcpty1(<?php echo $fetch->id; ?>);">
                                            </td>
                                            <td>
                                              <select name="cpty_in1" id="cpty_in1<?php echo $fetch->id; ?>" class="form-control">
                                                <option value="">-SELECT-</option>
                                                <option value="Wp">Wp</option>
                                                <option value="Kw">Kw</option>
                                                <option value="Mtr">Meter</option>
                                                <option value="V">Volt </option>
                                                <option value="A">Ampere</option>
                                                <option value="No.">Number</option>
                                              </select>
                                            </td>
                                            <td>
                                              <input type="text" name="totl_cpty1" id="totl_cpty1<?php echo $fetch->id; ?>" class="form-control totl_cpty1" autocomplete="off" readonly>
                                            </td>
                                            <td>
                                              <input type="text" name="manufacturer1" id="manufacturer1" class="form-control" autocomplete="off" required>
                                            </td>
                                            <td>
                                              <input type="text" name="reson" id="reson<?php echo $fetch->id; ?>" class="form-control" autocomplete="off" required>
                                            </td>
                                          </tr>
                                          <tr id="hid_row1<?php echo $fetch->id; ?>">
                                            <td colspan="11">
                                              <input type="submit" name="replacesbmt"  id="replacesbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;" > 
                                            </td>
                                          </tr>
                                        </form>                          
                                        <script>
                                          $(document).ready(function () {
                                            $('#r_date<?php echo $fetch->id; ?>').datetimepicker({
                                              format:'YYYY-MM-DD',
                                              widgetPositioning:{
                                                horizontal: 'auto',
                                                vertical: 'bottom'
                                              }
                                            });
                                          });
                                        </script>
                                                       
                                        <script>
                                          $(document).ready(function () {
                                            $('#hid_row1<?php echo $fetch->id; ?>').hide();
                                            $("#reson<?php echo $fetch->id; ?>").keyup(function() {
                                              $('#hid_row1<?php echo $fetch->id; ?>').show();
                                            });
                                          });
                                        </script>
                                        <?php
                                      }
                                      ?>



                                      <?php
                                      // Pagination
                                      $query = mysqli_query($con, "SELECT COUNT(*) as `num` from `resco_prj_material_replacement` where `status`='1' AND `mat_unique` = '$fetch->mat_unique' ORDER BY id DESC");
                                      $total_pages = mysqli_fetch_array($query);
                                      $total_pages1 = $total_pages['num'];
                                      $limit1 = 20;
                                      // echo $limit1;  // How many items to show per page
                                      if(isset($_GET['page1'])) { 
                                        $page1 = $_GET['page1'];
                                      }else{
                                        $page1 = 0;
                                      }
                                      if($page1) 
                                        $start1 = ($page1 - 1) * $limit1; // First item to display on this page
                                      else
                                        $start1 = 0; // If no page var is given, set start to 
                                         
                                         
                                      /* Setup page vars for display. */
                                      if ($page1 == 0) $page1 = 1;  // If no page var is given, default to 1.
                                      $prev1 = $page1 - 1;  // Previous page is page - 1

                                      $first_number1 = $prev1+1;    // Mid Portion 
                                      $showing_limit1 = $first_number1+2;  // Pagination

                                      $next1 = $showing_limit1 + 1;// Next page is page + 1

                                      $lastpage1 = ceil($total_pages1/$limit1);// Lastpage is = total pages / items per page, rounded up.
                                      $last_number1 = $lastpage1-2;

                                      $pagination1 = "";
                                      if($lastpage1 > 1)
                                      {   
                                        $pagination1 .= "<div class=\"pagination\">";
                                        // Previous button
                                        if ($page1 > 1) 
                                        {
                                          $pagination1.= "<a href=\"?page1=1&p_id=$p_id&sub_id=$sub_id&bms=$bms&unique=$unique\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
                                          $pagination1.= "<a href=\"?page1=$prev&p_id=$p_id&sub_id=$sub_id&bms=$bms&unique=$unique\">« Previous</a> &nbsp;&nbsp;&nbsp;";
                                        }
                                        else
                                        {
                                          $pagination1.= "<span class=\"disabled\">|« First</span> &nbsp;&nbsp;&nbsp;"; 
                                          $pagination1.= "<span class=\"disabled\">« Previous</span> &nbsp;&nbsp;&nbsp;"; 
                                        }
                                        if ($page1 > $last_number1)
                                        {
                                          for($k = $last_number1; $k <= $last_number1+2; $k++)
                                          {
                                            $pagination1 .= '<a href="?page1='.$k.'&p_id='.$p_id.'&sub_id='.$sub_id.'&bms='.$bms.'&unique='.$unique.'">'.$k.'</a> &nbsp;&nbsp;&nbsp;';
                                          }
                                        }
                                        else
                                        {
                                          for($k = $first_number1; $k <= $showing_limit1; $k++)
                                          {
                                            $pagination1 .= '<a href="?page1='.$k.'&p_id='.$p_id.'&sub_id='.$sub_id.'&bms='.$bms.'&unique='.$unique.'">'.$k.'</a> &nbsp;&nbsp;&nbsp;';
                                          }
                                        }
                                            
                                        // Next button
                                        if ($page1 < $last_number1)
                                        {
                                          $pagination1.= "<a href=\"?page1=$next&p_id=$p_id&sub_id=$sub_id&bms=$bms&unique=$unique\">Next »</a> &nbsp;&nbsp;&nbsp;";
                                          $pagination1.= "<a href=\"?page1=$lastpage&p_id=$p_id&sub_id=$sub_id&bms=$bms&unique=$unique\">Last »|</a>";
                                        }
                                        else
                                        {
                                          $pagination1.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
                                          $pagination1.= "<span class=\"disabled\">Last »|</span>";
                                        }
                                        $pagination1.= "</div>\n";       
                                      }
                                      $result1 = mysqli_query($con,"SELECT * FROM `resco_prj_material_replacement` WHERE `mat_unique` = '$fetch->mat_unique' AND `status` = '1' ORDER BY `id` DESC limit $start1,$limit1"); 
                                      $total_results = mysqli_num_rows($result);
                                      if($total_results == 0) // Set For Record Not Found 
                                      {
                                        $Error_message="NO RECORDS FOUND.";
                                      }
                                      $k=$start1; 
                                      while($fetch=mysqli_fetch_object($result1))
                                      { 
                                        if($fetch->cpty_in !=''){
                                          $cpty = $fetch->cpty_in ;
                                        }
                                        else{
                                          $cpty = '';
                                        }
                                        ?>
                                        <tr>
                                          <td><?php echo $k;?></td>
                                          <td><?php echo $fetch->replace_date;?></td>
                                          <td><?php echo $fetch->qty;?></td>
                                          <td><?php echo $fetch->modul_cpty.' '.$cpty;?></td>
                                          <td><?php //echo $fetch->cpty_in;?></td>
                                          <td><?php echo round($fetch->totl_cpty, 2) .' '.$cpty; ?></td>
                                          <td><?php echo $fetch->manufacturer;?></td>
                                          <td><?php echo $fetch->reson;?></td>
                                        </tr>
                                        <?php $k++; 
                                      } ?>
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
                                    echo $pagination1;
                                  } 
                                  ?>
                                </div>
                              </div>
                            </td>
                          </tr>
                          <?php 
                          $i++; 
                        } ?>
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
      <script>
        function get_totlcpty1(num_id)
        {
          //alert();
          var qty1 = $("#qty1"+num_id).val(); 
          var modul_cpty1 = $("#modul_cpty1"+num_id).val();
          // alert(qty1);
          // alert(modul_cpty1);
          var totlcptytt =0;
          if(qty1 != '' && modul_cpty1 == '0' )
          {
            totlcptytt = $("#qty1"+num_id).val();
            //alert(totlcptytt);
            $("#totl_cpty1"+num_id).val(totlcptytt);
          }
          if(qty1 != '' && modul_cpty1 != '0' )
          {
            totlcptytt = parseFloat(qty1 * modul_cpty1);
            //alert(totlcptytt);
            $("#totl_cpty1"+num_id).val((totlcptytt).toFixed(2));
          }
          
        }
      </script>
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../js/startmin.js"></script>
    </body>
  </html>
<?php
}
?>
