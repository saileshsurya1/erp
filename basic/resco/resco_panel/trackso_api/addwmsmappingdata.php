<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../authadmin.php'); // Set This Page For Only Admin Accessible ?>
<?php require_once('../../../config.php'); ?>
<?php error_reporting(E_ERROR | E_PARSE);?>
<?php
    if (isset($_GET['id'])){
        $id=$_GET['id'];
        echo $sql="DELETE FROM resco_wms_master WHERE id='$id'";
        if(mysqli_query($con,$sql))
        {
            $msg7="Data Deleted Successfully";
            header("Location:addwmsmappingdata.php?msg7=$msg7");
        }
    }
	if (isset($_POST['orgn_site_key'])) 
	{
		 //echo "<pre>";
		 //print_r($_POST);exit;
	    $orgnsite =$_POST['orgn_site_key'];
	    $sitefrom =$_POST['site_key_from'];

	    $message = mysqli_real_escape_string($con,$_POST['msg']);
	    $updated_by = $_SESSION['ERP_SESS_ID'];

        $findwmsunitkey="SELECT resco_tracso_unit.unit_key,resco_tracso_unit.site_key  FROM `resco_tracso_unit`
        WHERE resco_tracso_unit.site_key='$sitefrom' AND resco_tracso_unit.unit_category_name='Weather Monitoring'";
         $findunitkeyqry=mysqli_query($con,$findwmsunitkey);
         $findunitkeysql =mysqli_fetch_object($findunitkeyqry);
         $unitkeyfrom=$findunitkeysql->unit_key;
         $currentdate = date('d-m-y h:i:s');

         $check2=mysqli_query($con,"select * from resco_wms_master where orgn_site_key='$orgnsite'");
         $checkrows2=mysqli_num_rows($check2);
            if($checkrows2>0){
                $msg4="Data Already Exist";
                header("Location:addwmsmappingdata.php?msg4=$msg4");
            }else { 

            $sql=  "INSERT INTO resco_wms_master (`orgn_site_key`,`site_key_from`, `unit_key_from`, `date`, `Created_By`) VALUES ('$orgnsite','$sitefrom','$unitkeyfrom', '$currentdate','$updated_by')";
        
                $result = mysqli_query($con, $sql);
                if ($result) 
                {
                    $msg5="Data Added Successfully Added";
                    header("Location:addwmsmappingdata.php?msg5=$msg5");
                }
                else
                {
                    $msg5="Failed to be Insert";
                    header("Location:addwmsmappingdata.php?msg6=$msg6");
                }
            }

	    }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">       

    <title>Insert Wms Mapping Data</title>

    <!-- Bootstrap Core CSS -->
    <link href="../../../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../../../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../../../css/timeline.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../../../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- jQuery -->
    <script src="../../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../../js/bootstrap.min.js"></script>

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
    <link href="../../../css/startmin.css" rel="stylesheet">
    
    <link rel="shortcut icon" href="../../../../images/favicon.png" />
    <!--Clock-->
    <script src="../../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>
   <script>
         $(document).ready(function() {
         $('#orgn_site_key,#site_key_from').select2();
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


  </head>
  
  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
      <?php require_once('../../../header.php'); // include Header Portion ?>
      <?php require_once('../../../menu.php'); // include Menu Portion ?>
      </nav>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <h4 class="page-header mark  alert-success p-3">Insert Wms Mapping Data</h4>
          </div>
            <span style="color:red;"><b><?php echo @$_GET['msg4'];?></b></span>
            <span style="color:green;"><b><?php echo @$_GET['msg5'];?></b></span>
            <span style="color:red;"><b><?php echo @$_GET['msg6'];?></b></span>
            <span style="color:red;"><b><?php echo @$_GET['msg7'];?></b></span>
          <div class="col-lg-12 col-md-12 col-sm-12">
              
                <form method="post" action="">
                    <div class="form-group  col-sm-12 col-lg-4">
                      <label for="pid"><b>Original Sites</b></label>
                          <select name="orgn_site_key" id="orgn_site_key" required class="form-control ">
                          <option value="">--All Sites--</option>
                          <?php
                          $pq = "SELECT site_name,site_key FROM resco_site"; 
                          $pfq=mysqli_query($con,$pq); 
                          
                          while ($pgq = mysqli_fetch_object($pfq))
                                  { 
                              $selected = ( $pgq->site_key==$_GET['site_id'] ? ' selected' : '' );
                              echo '<option value="'.$pgq->site_key.'"'.$selected.'>'.$pgq->site_name.'</option>';
                                  }
                          ?>
                      </select>
                    </div>
                  
                    <div class="form-group  col-sm-12 col-lg-4">
                      <label for="pid"><b>Sites Takes From</b></label>
                          <select name="site_key_from" id="site_key_from" required class="form-control ">
                          <option value="">--All Sites--</option>
                          <?php
                          $pq = "SELECT site_name,site_key FROM resco_site"; 
                          $pfq=mysqli_query($con,$pq); 
                          
                          while ($pgq = mysqli_fetch_object($pfq))
                                  { 
                              $selected = ( $pgq->site_key==$_GET['site_id'] ? ' selected' : '' );
                              echo '<option value="'.$pgq->site_key.'"'.$selected.'>'.$pgq->site_name.'</option>';
                                  }
                          ?>
                      </select>
                    </div>
                  <div class="col-sm-12 col-lg-3">
                  <input type="submit" id="srcbtn" value="Save" class="btn btn-success" style="margin-top: 20px;">
                  </div>
                  <div class="col-sm-12 col-lg-1">
                    <a href="addwmsmappingdata.php" type="button" class="btn btn-info" style="margin-top: 20px;"><span class = "glyphicon glyphicon-refresh"><span></a>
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
             
              <!-- /.panel-heading -->
              <div class="panel-body">
                <div class="table-responsive">
                            <table border="1px solid" class="table table-striped" id="bnkaccs">
                                <thead style="background-color:#bec3ac;">
                                  <tr>
                                    <th>Sl No.</th>
                                    <th>Sites Name</th>
                                    <th>Sites Key</th>
                                    <th>Sites From</th>
                                    <th>Sites Key From</th>
                                    <th>Added By</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                 </tr>
                                </thead>
                                <?php
                                  $site_id = $_GET['site_id'];
                                  $date1 = date("Y-m-d", strtotime($_GET['date1']));
                                  $date2 = date("Y-m-d", strtotime($_GET['date2']));  
                              
                                  if(isset($_GET['date1']) && $_GET['date1']!=''){
                                      $date1=$_GET['date1'];
                                      $date2=$_GET['date2'];
                                      $dtstmt="WHERE DATE(resco_trackso_untdatadtls.Trackso_Date) BETWEEN '$date1' AND '$date2'";
                                  }else $dtstmt="WHERE 1=1";
                              
                                  if(isset($_GET['site_id']) && $_GET['site_id']!=''){
                                      $site_id=$_GET['site_id'];
                                      $site="AND y.id='$site_id'";
                                  }else $site="AND 1=1";
                                  
                      
                                  $sql2="SELECT *  FROM resco_wms_master";
                                  $sites=mysqli_query($con,$sql2);
                                  
                                    ?>
                                <tbody>
                                        <?php
                                            $cnt=0;
                                            while($fetchsites=mysqli_fetch_object($sites)) {
                                                $cnt++;
                                        ?>
                                        <tr>
                                            <td><?php echo $cnt; ?></td>
                                            <?php
                                                 $sitename="SELECT DISTINCT site_name FROM resco_tracso_unit
                                                        LEFT JOIN resco_wms_master ON resco_tracso_unit.site_key = resco_wms_master.orgn_site_key
                                                        WHERE resco_tracso_unit.site_key='$fetchsites->orgn_site_key'  ";
                                                $siteqry=mysqli_query($con,$sitename);
                                                $sitesql =mysqli_fetch_object($siteqry);

                                                $sitefromname="SELECT DISTINCT site_name FROM resco_tracso_unit
                                                        LEFT JOIN resco_wms_master ON resco_tracso_unit.site_key = resco_wms_master.site_key_from
                                                        WHERE resco_tracso_unit.site_key='$fetchsites->site_key_from'";
                                                $sitefromqry=mysqli_query($con,$sitefromname);
                                                $sitefromsql =mysqli_fetch_object($sitefromqry);

                                                $sql = "SELECT resco_trackso_untdatadtls.Trackso_Date,resco_trackso_untdatadtls.Output_Active_Power,resco_trackso_untdatadtls.Daily_Energy,resco_site.site_key,resco_trackso_untdatadtls.unitkey_id FROM `resco_trackso_untdatadtls`
                                                LEFT JOIN resco_tracso_unit ON resco_trackso_untdatadtls.unitkey_id = resco_tracso_unit.unit_key
                                                LEFT JOIN resco_site  ON resco_tracso_unit.site_key = resco_site.site_key
                                                $dtstmt AND resco_trackso_untdatadtls.unitkey_id='$unitdetail->unit_key' ORDER BY Trackso_Date DESC LIMIT 1";
                                                $result=mysqli_query($con,$sql);
                                                $unitdatadetails=mysqli_fetch_object($result);
                                            ?>
                                            <td><?php echo $sitesql->site_name;  ?></td>
                                            <td><?php echo  $fetchsites->orgn_site_key;  ?></td>
                                            <td><?php echo $sitefromsql->site_name;  ?></td>
                                            <td><?php echo  $fetchsites->site_key_from;  ?></td>
                                            <?php 
                                             $empname=mysqli_query($con,"SELECT fullname from `mstr_emp` where id = '$fetchsites->Created_By' and status='1'");
                                             $fetchempname=mysqli_fetch_object($empname);
                                             ?>
                                            <td><?php echo $fetchempname->fullname; ?></td>
                                            <td><?php echo  $fetchsites->date;  ?></td>
                                            <td><a href="addwmsmappingdata.php?id=<?php echo $fetchsites->id;?>" onclick="return confirm('Are you sure you want to delete this item?');"><button type="button" class="btn btn-danger" >X</button></a></td>
                                            
                                        </tr>
                                        <?php } ?>
                                                        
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
      <!-- /.row -->
    </div>
    <!-- /#page-wrapper -->
  <?php require_once('../../../footer.php'); ?>
  </div>
  <!-- /#wrapper -->

  <!-- Metis Menu Plugin JavaScript -->
  <script src="../../../js/metisMenu.min.js"></script>

  <!-- Custom Theme JavaScript -->
  <script src="../../../js/startmin.js"></script>

  </body>
</html>
