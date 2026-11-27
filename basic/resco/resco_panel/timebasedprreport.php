<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Time Based Pr Report</title>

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
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <!-- DATETIMEPICKER CDNs -->
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
<link rel="stylesheet" href=
"https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">
    
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>
   <script>
         $(document).ready(function() {
         $('#site_id').select2();
         });
      
    </script>
        <script>
    $(function()
    {
        $('#datepicker1, #datepicker2').datetimepicker({
        format:'YYYY-MM-DD',
        });
    });
    </script>
            <script>
      $(document).ready(function() {
        $('#bnkaccs').DataTable({
              // scrollY: 400,
              // scrollX: true,
              paging:false,
              //searching:false
        }); 
        });
    </script>
    <style>
        .py-2 {

        padding-top: 8px!important;

        padding-bottom: 8px!important;

        }
        .w-100 {

        width: 100%!important; 

        }
    </style>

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
            <h4 class="page-header mark  alert-success p-3">Time Based PR Report</h4>
          </div>
          <div class="col-lg-12 col-md-12 col-sm-12">
              
          <form name='search' method='get'>
                    <div class="form-group  col-sm-12 col-lg-3">
                      <label for="pid"><b>SITE NAME</b></label>
                          <select name="site_id" id="site_id" class="form-control ">
                          <option value="">--All Sites--</option>
                          <?php
                        // $pq = "SELECT id,spname FROM prj_subproject "; 
                           $pq= "SELECT prj_subproject.spname,prj_subproject.id FROM `prj_subproject` 
                           LEFT JOIN prj_project ON prj_project.id = prj_subproject.pid
                           WHERE prj_project.id = prj_subproject.pid AND prj_project.ptype='resco' AND prj_project.status = '1' AND prj_subproject.status = '1'";
                          $pfq=mysqli_query($con,$pq); 
                           while ($pgq = mysqli_fetch_object($pfq))
                                  { 
                              $selected = ( $pgq->id==$_GET['site_id'] ? ' selected' : '' );
                              echo '<option value="'.$pgq->id.'"'.$selected.'>'.$pgq->spname.'</option>';
                                  }
                          ?>
                      </select>
                    </div>
                  
                  <div class="form-group col-sm-12 col-lg-3">
                 
                    <label for="pid"><b>Choose Your Date</b></label>
                    <div class='input-group date' id='datepicker1'>
                    <input type="text" class="form-control" placeholder="From Date" autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>" name="date1" id="date1" required>
                          <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                  
                  </div>
                  <div class="form-group col-sm-12 col-lg-3">
                  
                  <label for="pid"><b>To Date</b></label>
                    <div class='input-group date' id='datepicker2'>
                    <input type="text" class="form-control" placeholder="To Date" autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>" name="date2" id="date2">
                      <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                
                  </div>
                  <div class="col-sm-12 col-lg-2">
                  <input type="submit" id="srcbtn" name="search" value="search" class="btn btn-success" style="margin-top: 20px;">
                  </div>
                  <div class="col-sm-12 col-lg-1">
                    <a href="timebasedprreport.php" type="button" class="btn btn-info" style="margin-top: 20px;"><span class = "glyphicon glyphicon-refresh"><span></a>
                  </div>
                </form>
              </div>
          <!-- /.col-lg-12 -->
        </div>
        
        <!-- /.row -->
        <div class="row">
        <!-- Body Starts Here -->
          <div class="col-lg-12">
            <div class="panel panel-default">
              <div class="panel-heading" style="height: 40px;">
              <?php 
                          if(isset($_GET['site_id'])){ 
                              $site_id = $_GET['site_id'];
                              $date_1 = $_GET['date1'];
                              $date_2 = $_GET['date2']; 
                              $edt = date('Y-m-d');
                              $bf1year=date('Y-m-d', strtotime('-365 day', strtotime($edt)));
                      ?>    

                      <form method="post" class="form-inline" action="timebased_pr_pdfdownload.php?site_id=<?php echo $site_id ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                          <input type="submit" name="smtdown_treport" style="margin-left: 10px;" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
                      </form>
                      <form method="post" class="form-inline" action="timebased_pr_excelexport.php?site_id=<?php echo $site_id ?>&date1=<?php echo $date_1 ?>&date2=<?php echo $date_2 ?>"> 
                          <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
                      </form>
                  <?php } ?> 
              </div>
              <?php //if(isset($_GET['date1'])){ ?>
              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                    <table border="1px solid" class="table table-striped w-100">
                        <thead style="background-color:#bec3ac;">
                          <tr>
                            <!-- <th>BMS NAME</th> -->
                            <th>PROJECT NAME</th>
                            <th>OUTAKER NAME(SITES)</th>
                            <th>SITE KEY</th>
                            <th>PLANT CAPACITY</th>
                            <th>STATE</th>
                            <th>CITY</th>
                            <th>Date Wise</th>
                          </tr>
                        </thead>
                            <?php
                              if(isset($_GET['search'])){
                              $site_id = $_GET['site_id'];
                              $date1 = date("Y-m-d", strtotime($_GET['date1']));
                              $date2 = date("Y-m-d", strtotime($_GET['date2']));  

                              $search='&site_id='.$site_id.'&date1='.$date_1.'&date2='.$date_2.'&search='.$search;
                              if(isset($_GET['date1']) && $_GET['date1']!=''){
                                  $date1=$_GET['date1'];
                                  $date2=$_GET['date2'];
                                  $dtstmt="WHERE DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date1' AND '$date2'";
                              }else $dtstmt="WHERE 1=1";
                          
                              if(isset($_GET['site_id']) && $_GET['site_id']!=''){
                                  $site_id=$_GET['site_id'];
                                  $site="AND y.id='$site_id'";
                              }else $site="AND 1=1";
                              
                  
                              $res = "SELECT x.*,x.id as xid,y.*,y.id as yid,x.id as prjid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='resco'
                                AND x.status = '1' AND y.status = '1' $site";
                              $datatble=mysqli_query($con,$res);
                            }else{
                              $date1 = date("Y-m-d");
                              $res = "SELECT x.*,x.id as xid,y.*,y.id as yid,x.id as prjid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='resco'
                                AND x.status = '1' AND y.status = '1'";
                              $datatble=mysqli_query($con,$res);

                            }
                                $data_num=mysqli_num_rows($datatble);
                                $pages = $data_num;
                                $limit = 10;
                                if (isset($_GET['page']))
                                {
                                $page = $_GET['page'];
                                } else {
                                $page = 0;
                                }
                                if($page) 
                                $start = ($page - 1) * $limit;
                                else
                                $start = 0;
                                if ($page == 0) $page = 1;                  // If no page var is given, default to 1.
                                $prev = $page - 1;                          // Previous page is page - 1
                                $first_number = $prev+1;                    // Mid Portion 
                                $showing_limit = $first_number+2;           // Pagination
                                $next = $showing_limit + 1;                 // Next page is page + 1
                                $lastpage = ceil($pages/$limit);      // Lastpage is = total pages / items per page, rounded up.
                                $last_number = $lastpage-2;
                                $pagination = "";
                                if($lastpage > 1)
                                {   
                                $pagination .= "<div class=\"pagination\">";
                                // Previous button
                                if ($page > 1) 
                                {
                                $pagination.= "<a href=\"?page=1$search\">|« First</a> &nbsp;&nbsp;&nbsp;"; // First Page Link
                                $pagination.= "<a href=\"?page=$prev$search\">« Previous</a> &nbsp;&nbsp;&nbsp;";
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
                                if($i!=0){
                                $pagination .= '<a href="?page='.$i.''.$search.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                }
                                }
                                }
                                else
                                {
                                for($i = $first_number; $i <= $showing_limit; $i++)
                                {
                                $pagination .= '<a href="?page='.$i.''.$search.'">'.$i.'</a> &nbsp;&nbsp;&nbsp;';
                                }
                                }
                                // Next button
                                if ($page < $last_number)
                                {
                                $pagination.= "<a href=\"?page=$next$search\">Next »</a> &nbsp;&nbsp;&nbsp;";
                                $pagination.= "<a href=\"?page=$lastpage$search\">Last »|</a>";
                                }
                                else
                                {
                                $pagination.= "<span class=\"disabled\">Next »</span> &nbsp;&nbsp;&nbsp;";
                                $pagination.= "<span class=\"disabled\">Last »|</span>";
                                }
                                $pagination.= "</div>\n";       
                                }
                                if($data_num == 0) // Set For Record Not Found 
                                {
                                $Error_message="NO RECORDS FOUND.";
                                }

                              if(isset($_GET['search'])){
                                  $res = "SELECT x.*,x.id as xid,y.*,y.id as yid,x.id as prjid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='resco'
                                  AND x.status = '1' AND y.status = '1' $site limit $start,$limit";
                                  $result=mysqli_query($con,$res);
                              }else{
                                  $res = "SELECT x.*,x.id as xid,y.*,y.id as yid,x.id as prjid from prj_project x,prj_subproject y WHERE x.id = y.pid AND x.ptype='resco'
                                  AND x.status = '1' AND y.status = '1' limit $start,$limit";
                                  $result=mysqli_query($con,$res);

                              }

                              
                                ?>
                            
                          <tbody>
                                <?php 
                    $i=$start+1;
                    while($sitedetails =mysqli_fetch_object($result))
                    {
                    $i++;
                    // $bmsname2 = "SELECT * FROM `resco_prjdetails` WHERE `prj_id` = '$sitedetails->prjid' AND `subprj_id` = '$sitedetails->yid' 
                    // AND `status` ='1'  ORDER BY id DESC";
                    // $bmsname2sql=mysqli_query($con,$bmsname2);
                    // $bmsname2qry=mysqli_fetch_object($bmsname2sql);
                                ?>
                                  <tr>  
                                        <!-- <td><?php //echo $bmsname2qry->unit; ?></td>   -->
                                        <td><?php echo $sitedetails->pname; ?></td>  
                                        <td><?php echo $sitedetails->spname; ?></td> 
                                            <?php  
                                            $fetchdevicekey= "SELECT resco_device_details.device_key,resco_tracso_unit.site_key FROM `resco_device_details` 
                                            LEFT JOIN resco_tracso_unit ON resco_tracso_unit.unit_key = resco_device_details.device_key
                                            WHERE resco_device_details.project= '$sitedetails->prjid' AND resco_device_details.sub_project = '$sitedetails->yid'
                                              AND resco_device_details.status = '1' ORDER BY resco_device_details.id ASC";
                                            $fetchdevicekeysql=mysqli_query($con,$fetchdevicekey);
                                            $fetchdevicekeyqry=mysqli_fetch_object($fetchdevicekeysql);

                                            $inverter_capacity = mysqli_query($con,"SELECT SUM(`ac_capacity`) as `total_capacity` FROM `resco_device_details` 
                                            WHERE `project`='$sitedetails->prjid' AND `sub_project` = '$sitedetails->yid'  AND `category` = 'Inverter'");
                                            $invertercapacityqry=mysqli_fetch_object($inverter_capacity);

                                                
                                                ?>
                                        <td><span style="color:green;"><b><?php echo $fetchdevicekeyqry->site_key; ?></b></span> </td>  
                                        <td>
                                          <span style="color:green;"><b><?php 
                                                        echo $invertercapacityqry->total_capacity;  
                                          ?></b>
                                          </span>
                                        </td>  
                                        
                                        <td></td>  
                                        <td></td>  
                                        
            
                                        <td>
                                            <table class="table-bordered w-100">
                                                <thead class="py-2">
                                                        <tr>
                                                            <th>Date</th>
                                                            <!-- <th>Unit Key</th> -->
                                                            <th>INSTANT P.R</th>
                                                            <th>DAY P.R</th>
                                                            <th>MONTH P.R</th>
                                                            <th>YEAR P.R</th>
                                                            <th>S.Y</th>
                                                            <th>CUF</th>
                                                            <th>Action</th>
                                                        </tr>
                                                </thead>
                                                <tbody class="py-2">
                                                <?php
                                                        $from_date=date_create($date1);
                                                        $to_date=date_create($date2);
                                                        $sumofsumofdaypr=0;
                                                        $diff=date_diff($from_date,$to_date);
                                                        $diffcal= $diff->format("%a");
                                                        $difference=$diffcal+1;
                                                        $countmonth=0;
                                                        $countyear=0;
                                                        $countsy=0;
                                                        $countcuf=0;
                                    for($j=0;$j<$difference;$j++)
                                    {
                                      
                                      if($j == 0){
                                        $date=$date1;
                                      }else{
                                        $date=date('Y-m-d', strtotime($date1 . '+'.$j.' day'));
                                      }
                                      $fetchtimebasedpr="SELECT instantpr,daypr,monthpr,yearpr,sy,cuf  FROM `resco_timebased_pr`
                                      WHERE site_key = '$fetchdevicekeyqry->site_key'
                                      AND DATE(Trackso_Date) BETWEEN '$date' AND '$date'
                                      ORDER BY Trackso_Date DESC LIMIT 1";
                                      $fetchtimebasedprsql=mysqli_query($con,$fetchtimebasedpr);
                                      $fetchtimebasedprqry =mysqli_fetch_object($fetchtimebasedprsql);

                                                ?>
                                                <tr>
                                                    <td><?php echo $date; ?></td>
                                                    <td><?php 
                                                    if($fetchdevicekeyqry->site_key != ""){
                                                      echo number_format($fetchtimebasedprqry->instantpr,2); 
                                                    }else{
                                                      echo "0.00";
                                                    }
                                                    ?></td> 
                                                    <td><?php 
                                                    if($fetchdevicekeyqry->site_key != ""){
                                                    echo number_format($fetchtimebasedprqry->daypr,2);
                                                    }else{
                                                      echo "0.00";
                                                    }
                                                     ?></td>  
                                  
                                                    <?php if($fetchdevicekeyqry->site_key != ""){
                                                      $countmonth =  $countmonth + number_format($fetchtimebasedprqry->monthpr,2) ;?>
                                                      
                                                    <?php if($j == $difference-1){ ?>
                                                      <td>
                                                        <?php echo  $countmonth ;?>
                                                      </td> 
                                                    <?php }else{
                                                    echo '<td ></td >';
                                                    } ?>
                                                    <?php
                                                    } else{ ?>
                                                    <td>0.00</td>
                                                    <?php } ?>
                                                    <?php if($fetchdevicekeyqry->site_key != "") {
                                                    $countyear=$countyear+number_format($fetchtimebasedprqry->yearpr,2);?>
                                                    <?php if($j == $difference-1){ ?>
                                                    <td ><?php echo $countyear;?></td> 
                                                    <?php }else{
                                                    echo '<td ></td >';
                                                    } ?>
                                                      <?php
                                                    } else{?>
                                                    <td>0.00</td>
                                                    <?php } ?>

                                                    <?php if($fetchdevicekeyqry->site_key != "") {
                                                    $countsy=$countsy+number_format($fetchtimebasedprqry->sy,2);?>
                                                    <?php if($j == $difference-1){ ?>
                                                    <td ><?php echo $countsy;?></td> 
                                                    <?php }else{
                                                    echo '<td ></td >';
                                                    } ?>
                                                      <?php
                                                    } else{?>
                                                    <td>0.00</td>
                                                    <?php } ?>
                                                    <?php if($fetchdevicekeyqry->site_key != "") {
                                                    $countcuf=$countcuf+number_format($fetchtimebasedprqry->cuf,2);?>
                                                    <?php if($j == $difference-1){ ?>
                                                    <td ><?php echo $countcuf;?></td> 
                                                    <?php }else{
                                                    echo '<td ></td >';
                                                    } ?>
                                                      <?php
                                                    } else{?>
                                                    <td>0.00</td>
                                                    <?php } ?>

                                                    <td><a href="viewdetailsitespr.php?site_id=<?php echo $sitedetails->yid; ?>&p_id=<?php echo $sitedetails->xid;?>&date1=<?php echo $date;?>&date2=<?php echo $date;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>SITE DETAILS</b></a></td> 
                                                </tr>
                                  
                                      
                                      <?php
                                    }  
                                                                                                                 
                                                ?> 
                                                    
                                                        
                                                </tbody>
                                            </table>
                                        </td>
                                  </tr>
                  <?php } ?>
                      </tbody>
                        
                    </table>
                                     
                </div>
                <?php 
                    //Displaying Pagination. 
                  echo $pagination;
                ?>
                          
                <!-- /.table-responsive -->
              </div>
              <?php // } ?>
           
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
