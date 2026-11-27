<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
$slid = $_SESSION['ERP_SESS_ID'];

$qry = mysqli_query($con,"SELECT mstr_ref_id FROM mstr_emp WHERE id='$slid'");

$res = mysqli_fetch_object($qry);
$m_ref = $res->mstr_ref_id;
if($m_ref == 0)
{
  $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.id=y.emp_name AND y.department_id=k.id AND y.location_id=z.id AND x.id='$slid'");                                           
} 
else 
{
  $ftchmstrdata = mysqli_query($con,"SELECT y.department_id,z.loc_type,k.dept_name FROM mstr_emp x, hr_employee_service_register y,hr_location z,hr_department k WHERE x.mstr_ref_id=y.ref_id AND y.department_id=k.id AND y.location_id=z.id AND y.ref_id='$m_ref'");
}
$afmstrdata =mysqli_fetch_object($ftchmstrdata);
// echo "<pre>";
// print_r($afmstrdata);exit();

$admin=$user='';
if ( ($afmstrdata->loc_type=="office" && $afmstrdata->department_id==19) || $_SESSION['ERP_SESS_ID']=='74')
{
  $admin=$_SESSION['ERP_SESS_ID'];
}
if ($afmstrdata->loc_type=="project"  && $afmstrdata->department_id==19)
{
  $user=$_SESSION['ERP_SESS_ID'];
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>RESCO SITE ENGINEER : Suryam Group</title>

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
        <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->
        
        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
        <script src="../../js/bootstrap.min.js"></script>
        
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
            $('#maintain_table').DataTable({
                responsive: true,
                pagingType: "full_numbers",
                stateSave: true,
                "bDestroy": true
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

            <?php
            if($slid==$admin) 
            {
            ?>
	            <div id="page-wrapper">
	                <div class="row">
	                    <div class="col-lg-12">
	                        <h4 class="page-header">RESCO SITE ENGINEER REPORT</h4>
	                    </div>
	                    <!-- /.col-lg-12 -->
                      <form method="get">
                        <div class="col-lg-2">
                          <label>
                            From Date:
                            <input type="date" name="from_date" class="form-control" placeholder="From Date">
                          </label>
                        </div>
                        <div class="col-lg-2">
                          <label>
                            To Date:
                            <input type="date" name="to_date" class="form-control" placeholder="To Date">
                          </label>
                        </div>
                        <div class="col-lg-2">
                          <input type="submit" name="search_site_enginer_dpr" id="search_site_enginer_dpr" value="SUBMIT" class="btn btn-success mr-2" style="float: right; margin-right: 20px;">
                        </div>
                      </form>
	                </div>
	    
	                <!-- /.row -->
	                <div class="row">
	                <!-- Body Starts Here -->  
	                
	                    <div class="col-lg-12">
	                        <div class="panel panel-default">
	                            <div class="panel-heading" >

	                            </div> 

	                            <!-- /.panel-heading -->
	                            <div class="panel-body">
	                                <div class="table-responsive">
	                                    <table class="table table-striped" id="maintain_table">
	                                        <thead> 
	                                            <tr> 
	                                                <th>SlNo</th>
	                                                <th>Site Engineer Name</th>
	                                                <th>No. of Unit</th>
	                                                <th>Operation</th>
	                                            </tr> 
	                                        </thead> 
	                                        <tbody>
	                                        	<?php
	                                        	$i=0;
                                            if (isset($_REQUEST['search_site_enginer_dpr'])) 
                                            {
                                              $fetch_project_data = mysqli_query($con, "SELECT DISTINCT (b.id) , b.fullname , a.* FROM `mstr_emp` b LEFT JOIN `resco_dpr` a  ON a.adminId=b.id WHERE DATE(a.created_date) BETWEEN '".$_REQUEST['from_date']."' AND '".$_REQUEST['to_date']."' GROUP BY a.adminId ");
                                            }
                                            else
                                            {
                                              $fetch_project_data = mysqli_query($con,"SELECT x.id, x.fullname,y.department_id,y.location_id,z.loc_type FROM mstr_emp x, hr_employee_service_register y, hr_location z WHERE x.id=y.emp_name AND y.department_id='19' AND z.loc_type='project' AND y.location_id=z.id ");
                                            }

                    												while($res_resco_project =mysqli_fetch_object($fetch_project_data))
                    												{
                    													$i++;
                    													// echo "<pre>";
                    													// print_r($res_resco_project);
                    													?>
                    													<tr>
                    														<td><?= $i; ?></td>
                    														<td><?= $res_resco_project->fullname; ?></td>
                                                <td>
                                                  <?php
                                                  	$countunits = mysqli_query($con,"SELECT a.*,COUNT(a.rescoID) as cnt FROM resco_detail_dpr a LEFT JOIN resco_dpr b  ON a.rescoID=b.rescoID WHERE b.adminId='".$res_resco_project->id."' ");
                                                   	$fetch_countunit= mysqli_fetch_object($countunits);
                                                    echo $fetch_countunit->cnt;
                                                  ?>
                                              	</td>
                                                <td>
                                                  <a href="resco_site_engineer_detail.php?userid=<?=$res_resco_project->id;?>"  style="text-decoration:none;" class="btn btn-success btn-xs" ><b>View</b></a>
                                                </td>
                    													</tr>
                    													<?php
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
	                <!-- /.row -->
	            </div>
	        <?php
	    	}
	    	else
	    	{
	    		?>
          <script type="text/javascript">window.location="../../accessdenied.php";</script>
          <?php
	    	}
	    	?>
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

<style type="text/css">
  input[type="submit"]
  {
    margin: 10px 0;
    color: #fff;
    font-weight: bold;
    text-transform: uppercase;
  }

  b{
    color: #000;
    letter-spacing: 1px;
    font-size: 13px;
  }
  .project_detail>div
  {
    margin: 5px auto;
  }
  .project_detail h5
  {
    margin: 0 5px;
  }
  .project_detail
  {
    background: #d7d5d682;
  }
  .heading_detail_unit
  {
    background: #800000;
  }
  .project_detail, .heading_detail_unit, .detail_unit
  {
    margin: 10px auto;
  }
  .detail_unit>div
  {
   margin: 10px auto; 
  }
  .heading_detail_unit h4
  {
    font-size: 16px;
    font-weight: 500;
    letter-spacing: 1px;
    color: #fff;
  }
</style>