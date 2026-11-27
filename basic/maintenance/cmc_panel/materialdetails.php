<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php 
if(isset($_GET['p_id']) && isset($_GET['sub_id']))
{
  $p_id = $_GET['p_id'];
  $s_id = $_GET['sub_id'];
 

?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>CMC Materials : Suryam Group</title>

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

            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">CMC Project Materials</h4>
                         <span><button onClick='javascript:location.href="cmc_material.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right; margin-bottom: 20px;">Back to List</button>
                </span>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               <div class="row">
                      <div class="col-lg-4">
                        <label for='Project'>Project:</label>
                         <?php if(isset($_GET['p_id'])){
                                    $p_id = $_GET['p_id'];
                                    $prj_name = mysqli_query($con,"SELECT pname FROM `prj_project` WHERE id = '$p_id' AND status='1'");
                             $f_prj_name = mysqli_fetch_object($prj_name);
                             echo $f_prj_name->pname;
                                } ?> 
                      </div>
                      <div class="col-lg-4">
                       <label for='Subproject'>Sub-project:</label>
                       <?php
                                if(isset($_GET['sub_id']))
                                {
                                    $s_id = $_GET['sub_id'];
                                $sub_prj_name = mysqli_query($con,"SELECT spname FROM `prj_subproject` WHERE id = '$s_id'AND status='1'");
                             $f_subprj_name = mysqli_fetch_object($sub_prj_name);
                             echo $f_subprj_name->spname;
                                }
                                ?> 
                      </div>
      
                    </div>
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
                
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                                    <div class="panel-heading" style="height: 40px;">
                                
                                    
                                        <span>
                                    <button onClick='javascript:location.href="addmaterial.php?p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id;?>"' class="btn btn-success btn-xs" style="font-weight: bold;">ASSIGN MATERIAL</button>
                                     </span>
                                   
                            </div> 
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="maintain_table">
                                        <thead> 
                                            <tr> 
                                                <th>SlNO</th>
                                                <th>Material</th>
                                                <th>UOM</th>
                                                <th>HSN Code</th>
                                                
                                                
                                            </tr> 
                                        </thead> 
                                        <tbody>

<?php
              
                    
                $result = mysqli_query($con,"SELECT x.id as xid,y.material_name,z.*  FROM prj_order x,prj_material_info y,prj_material z WHERE x.project_name = '$p_id' AND  x.id = y.project_id AND y.sub_id = '$s_id' AND y.material_name = z.id"); 
                $result1 = mysqli_query($con,"SELECT x.*,x.id as xid,y.* FROM main_material_add x,prj_material y WHERE x.project_id ='$p_id' AND x.subproject_id = '$s_id' AND x.material = y.id");
                 
                 $i=1; 
  
    if(mysqli_num_rows($result) > 0)  
    {
     
    while($fetch=mysqli_fetch_object($result))
        {
?>
                                   
                    <tr>  
                     <td><?php echo $i;?></td> 
                     
                      <td><?php echo $fetch->material_name;?></td> 
                       <td><?php echo $fetch->uom;?></td> 
                         
                         <td><?php echo $fetch->hsn_code;?></td> 

                         
                    </tr>
<?php $i++; }
}
if(mysqli_num_rows($result1) > 0)  
    {
 
   while($fetch_back=mysqli_fetch_object($result1))
        {
?>
                                   
                    <tr>  
                       <td><?php echo $i;?></td> 
                     
                      <td><?php echo $fetch_back->material_name;?></td> 
                       <td><?php echo $fetch_back->uom;?></td> 
                         
                         <td><?php echo $fetch_back->hsn_code;?></td> 

                    </tr>
<?php $i++; }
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