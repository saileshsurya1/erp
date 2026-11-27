<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    

    <title> CMC Ticket Status : Suryam Group</title>

    <!-- Bootstrap Core CSS -->    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->        <link href="../../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->        <link href="../../css/timeline.css" rel="stylesheet">
    <!-- Morris Charts CSS -->  <link href="../../css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->      <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim AND Respond.js IE8 support of HTML5 elements AND media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond../js/1.4.2/respond.min.js"></script>
    <![endif]-->
     <script src="../../js/jquery.min.js"></script>  <!-- jQuery -->
    <script src="../../js/bootstrap.min.js"></script> <!-- Bootstrap Core JavaScript -->
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <!-- Data tables-->
         <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
        <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
        <script src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
        <!-- <script src="//code.jquery.com/jquery-3.5.1.js"></script> -->
        <link href="//cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
                      <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
               <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/1.6.2/js/buttons.flash.min.js"></script>
              <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
             <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
            <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
           <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
          <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
         <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
        <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- DATETIMEPICKER CDNs -->
        <script src="//cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
        <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- DATETIMEPICKER CDNs -->

    <!-- Custom CSS -->  <link href="../../css/startmin.css" rel="stylesheet">
    <!--Clock--> <script src="../../js/clock.js" type="text/javascript"></script> <!--//Clock-->

    <!-- DATETIMEPICKER CDNs -->

    <script>
      $(document).ready(function() { 
        startclock ();
      });
    </script>

      <script>
        $(function() {
          $('#datepicker1, #datepicker2').datetimepicker({
          format:'YYYY-MM-DD',
          });
        });
      </script>

    <!-- Custom Buttons -->
    <script>
      $(document).ready(function(){
          //Pagination numbers
        $('#myreq').DataTable({"pagingType": "simple_numbers"});
      });
      $(document).ready(function() {
        $('#pname').select2();
      });
      $(document).ready(function() {
        $('#datatable').DataTable({
          dom: 'lBfrtip',
          scrollY: 430,
          buttons: [
          {extend: 'copy'},
          {extend: 'csv'},
          {extend: 'excel'},
          {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'LEGAL'},
          {extend: 'print',
            customize: function(win) {
              $(win.document.body).addClass('white-bg');
              $(win.document.body).css('font-size', '10px');
              $(win.document.body).find('table')
              .addClass('compact')
              .css('font-size', 'inherit');
            }
          }]
        }); 
      });
    </script>
  </head>

  <body>
    <div id="wrapper">
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation"> <!-- Navigation -->
        <?php require_once ('../../header.php'); // include Header Portion ?>
        <?php require_once('../../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header mark alert-basic p-3" style="font-weight: 700; /* color:lightseagreen; */"><i class='fas fa-angle-double-right' style='font-size:25px'><strong>TICKET STATUS :-</strong></i></h4>
          </div>                    <!-- /.col-lg-12 -->
        </div>                <!-- /.row -->
         
          <!--<<<>><<<-- Filter ->>><<>>>-->
        <div class="row">
          <form name='search' method='get'>
            <div class="col-lg-3">      <!--<<<>></Project Name><<>>>-->
              <label for="pname"><b>Project Name :</b></label>
              <select name="pname" id="pname" class="form-control ">
                  <option value="">--Select Project.--</option>
                  <?php
                      $qry1 = "SELECT id, pname FROM prj_project"; 
                      $srch_pname=mysqli_query($con,$qry1);
                      while ($pname = mysqli_fetch_object($srch_pname)) { 
                          $selected = ( $pname->pname==$_GET['pname'] ? ' selected' : '' );
                          echo '<option value="'.$pname->pname.'"'.$selected.'>'.$pname->pname.'</option>';
                      }
                  ?>
              </select>
            </div> 
            <div class="col-lg-3">      <!--<<<>></From-Date><<>>>-->
              <label for="date1">From :</label> 
              <div class='input-group date' id='datepicker1'>
                <input type="text" name="date1" id="date1" class="form-control" placeholder=" YYYY-MM-DD " autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1">
                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
              </div>
            </div>
            <div class="col-lg-3">      <!--<<<>><To-Date><<>>>-->
              <label for="date2">To :</label> 
              <div class='input-group date' id='datepicker2'>
                  <input type="text" name="date2" id="date2" class="form-control" placeholder=" YYYY-MM-DD " autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                  <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
              </div>
            </div>    
            <div class="col-sm-12 col-lg-1"> <!--<<<>><Search><<>>>-->
              <button type="submit" id="srcbtn" class="btn btn-success btn-sm" name="search" style=" font-family:system-ui; margin-top: 18px; font-weight: bold; font-size:14px;">Search <i class="fa fa-search"></i></button>
            </div>
            <div class="col-sm-12 col-lg-1">
              <a href="ticketstatus_rpt.php" type="button" class="btn btn-info btn-sm" style="margin-top: 23px; width:55%; padding: 4px;"><span class = "glyphicon glyphicon-refresh"><span></a>
            </div>
          </form>
        </div> <!--  </filter row end> -->
                                   
        
                    
        <div class="row">
          <div class="col-lg-12">                 <!--<<<>><<<-- table head ->>><<>>>-->
            <div class="panel panel-default">    <!-- /.panel-heading -->
              <div class="panel-heading" style="height: 40px;">
                <?php //<!-->>>>>>EXPORT TABLE DYNAMICALLY --> __________________
                  if(isset($_GET['search'])){ 
                    $pname = $_GET['pname'];
                    $date1=date('Y-m-d', strtotime($_GET['date1']));
                    $date2=date('Y-m-d', strtotime($_GET['date2']));
                ?>     
                <?php } ?>
                <?php                   
                  if(isset($_GET['date1']) && isset($_GET['date2']) && $_GET['date1'] != "" && $_GET['date2'] != ""){ //c1
                    $date1=$_GET['date1'];
                    $date2=$_GET['date2'];
                    $dateS = "CAST(created_on AS date) BETWEEN '$date1' AND '$date2'"; 
                  }else{$dateS = '1=1';}

                  if(isset($_GET['pname']) && $_GET['pname'] !=""){
                    $pname=$_GET['pname'];
                    $pnameS = "pname = '$pname'"; 
                  }else{$pnameS = '1=1';}
                  
                  
                    $sql= "SELECT * FROM `prj_project` WHERE $pnameS AND $dateS AND `status`= '1' ORDER BY id";
                    // echo $sql;
                    $query= mysqli_query($con, $sql);

                    
                ?>
                
                  <!-- <a href="ticketstatus_downld_pdf.php?sql=<?=$sql?>"><button class="btn btn-danger btn-m pull-right" style="font-weight: bold;">PDF_<i class="fa fa-file-pdf-o"></i></button></a>              -->
                  <!-- <a href="ticketstatus_downld_excel.php?sql=<?=$sql?>"><button class="btn btn-success btn-m pull-right" style="font-weight: bold;">Excel_<i class="fa fa-file-excel-o"></i></button></a>              -->
              </div>      <!-- /.panel-heading -->

              <div class="panel-body">
                <div class="table-responsive" id="vn2">
                  <table class="table table-bordered w-100" id="datatable">
                    <thead> 
                      <tr style="background-color:#a2fc8b;"> 
                        <th>Slno</th>
                        <th>Project Name</th>
                        <th>Date</th>
                        <th>Opening Balance</th>
                        <th>Recived</th>
                        <th>Solved</th>
                        <th>Pending</th>
                        <th>Acv%</th>
                        <th>Week view</th>
                        <th>Details</th>
                      </tr> 
                    </thead>  
                    <tbody>
                      
                      <?php // Error Message For Record Not Found.
                        if(isset($Error_message))
                          {
                        echo "<tr align='center'><td colspan='11'> $Error_message </td></tr>";
                          }
                          if(mysqli_num_rows($query) > 0){
                            $to_day = date('Y-m-d');
                            $start_date = date('Y-m-01', strtotime($to_day));
                                              
                            $i=1;
                            while($fetch=mysqli_fetch_object($query)) {
                            ?>
                              <tr>
                                <td ><?php echo $i; ?></td>
                                <td><?php echo $fetch->pname;?></td>
                                <td>
                                  <?php 
                                    // $date = $fetch->created_on; 
                                    // $fd= date('Y-m-d',strtotime($date));
                                    // echo ($fd);
                                    echo $created_on = date("Y-m-d", strtotime($fetch->created_on));
                                  ?>
                                </td>
                                <td>
                                  <?php
                                    $ob = mysqli_query($con,"SELECT COUNT(*) as `num` from  `main_complaints` WHERE `costcent`= '$fetch->id' AND DATE(created_on)<'$start_date'");
                                    $fetch_num = mysqli_fetch_object($ob);
                                    echo $ob = $fetch_num->num;
                                  ?>
                                </td>
                                <td>
                                  <?php
                                    //$dateS = '2021-01-01';
                                    $rcv = mysqli_query($con,"SELECT COUNT(*) as `num_rcv` from  `main_complaints` WHERE `costcent`= '$fetch->id' AND DATE(created_on)BETWEEN '$start_date' AND '$to_day'");
                                    $fetch_num = mysqli_fetch_object($rcv);
                                    echo $rcv = $fetch_num->num_rcv;
                                  ?>
                                </td>
                                <td>
                                  <?php
                                    $slvd = mysqli_query($con,"SELECT COUNT(*) as `num_slv` from  `main_complaints` WHERE `costcent`= '$fetch->id' AND DATE(created_on) BETWEEN '$start_date' AND '$to_day' AND `complaint_status`='5'");
                                    $fetch_num = mysqli_fetch_object($slvd);
                                    echo $slv = $fetch_num->num_slv;
                                  ?>
                                </td>
                                <td>
                                  <?php echo ($ob+$rcv)-$slv; ?>
                                </td>
                                <td>
                                  <?php
                                    if($ob == 0 && $rcv == 0) {
                                      echo 0;
                                    }else{
                                    echo ($slv*100)/($ob + $rcv);
                                    }
                                  ?>
                                </td>
                                <td><a href="weekview.php?id=<?php echo $fetch->id;?>&fromdt=<?php echo $start_date;?>&todate=<?php echo $to_day;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>View</b></a></td>
                                <td ><a href="ticketview.php?id=<?php echo $fetch->id;?>&fromdt=<?php echo $start_date;?>&todate=<?php echo $to_day;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Details</b></a></td>
                              </tr>
                            <?php $i++;unset($arr_comp); unset($arr); } }
                      ?>
                    </tbody>
                  </table>
                </div>          <!-- /.table-responsive -->
              </div>          <!-- /.panel-body -->
            </div>          <!-- /.panel heading-->
          </div>          <!-- //Body Ends Here -->      
        </div>          <!-- /.row -->
      </div>          <!-- /#page-wrapper -->
    </div>          <!-- /#wrapper -->
    <?php require_once('../../footer.php'); ?>   
    <script src="../../js/metisMenu.min.js"></script> <!-- Metis Menu Plugin JavaScript -->
    <script src="../../js/startmin.js"></script>      <!-- Custom Theme JavaScript -->
  </body>
</html>
