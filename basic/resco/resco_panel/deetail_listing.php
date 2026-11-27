<?php
    require_once('../../auth.php'); 
    require_once('../../config.php'); 
?>
<!-- 
::Page Nomenclature::

# Module Name: RESCO Module 
# Page Name: add_material_detail.php 
# About Page: add material list to the product details
        
# Creation By: Manaswini Samantaray 
# Creation Date: 2021-08-03

# Modification By: Puja Verma
# Modification Date: 2022-08-16 

# Linked Page(s): add_material_detail.php,mat_replace.php,add_component.php,accept_detail.php
# Database Tables: 

-->
<?php
if(isset($_GET['p_id']))
{
    $p_id = $_GET['p_id'];
    $sub_id = $_GET['sub_id'];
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
        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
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
            <div id="page-wrapper">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Project Details</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
                <div class="row">
                    <span>
                        <button onClick='javascript:location.href="project_details.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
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
                    </div>
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading" style="height: 40px;">
                                <span>
                                    <?php 
                                    $get_valutadd = mysqli_query($con, "SELECT * FROM `resco_valuation_add` WHERE `project_id` = '$p_id' AND `subproject_id` = '$sub_id' AND `apvl_status` = '1' AND `status`='1' ");
                                    $get_valut1 = mysqli_query($con,"SELECT * FROM `prj_valuation` x LEFT JOIN prj_project y ON x.project_id = y.id LEFT JOIN prj_subproject z ON x.subprj_id = z.id WHERE x.project_id='$p_id' AND x.subprj_id='$sub_id' AND x.status ='1' AND y.ptype = 'RESCO' AND x.first_stage_aprrove='1' AND x.second_stage_aprrove='1' ");
                                    // if(mysqli_num_rows($get_valut1) > 0)
                                    // {  ?>
                                       <!--  <button onClick='javascript:location.href="add_component.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>"' class="btn btn-primary" style="font-weight: bold;">ADD COMPONENT</button> -->
                                        <?php
                                    //}else{       
                                        if( (mysqli_num_rows($get_valutadd) > 0) || (mysqli_num_rows($get_valut1) > 0) ) 
                                        {   ?>
                                            <button onClick='javascript:location.href="add_detail.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>"' class="btn btn-success" style="font-weight: bold;">ADD UNIT</button>
                                            <button onClick='javascript:location.href="add_component.php?p_id=<?php echo $p_id;?>&sub_id=<?php echo $sub_id;?>"' class="btn btn-primary" style="font-weight: bold;">ADD CHECK LIST</button>
                                        <?php
                                        }else{
                                            ?>
                                            <button class="btn btn-success" onclick="swal('First Give Valuation Of Respective Project');">ADD UNIT</button>
                                            <button class="btn btn-primary" onclick="swal('First Give Valuation Of Respective Project');">ADD CHECK LIST</button>
                                        <?php
                                        }
                                    //}  ?>  
                                    
                                </span>
                            </div>    
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="maintain_table">
                                        <thead> 
                                            <tr> 
                                                <th>SlNO</th>
                                                <th>Unit/BMS</th>
                                                <th>COMP Dt</th>
                                                <th>Accept</th>
                                                <th>Assignment</th>
                                                <th>Material</th>
                                                <th>View</th>
                                                
                                            </tr> 
                                        </thead> 
                                        <tbody>
                                            <?php
                                            $result = mysqli_query($con, "SELECT * FROM `resco_prjdetails` WHERE `prj_id` = '$p_id' AND `subprj_id` = '$sub_id' AND `status` ='1' AND `apvl_status`='1' ");
                                            $i=1; 
                                            if(mysqli_num_rows($result)>0)
                                            {
                                                while($fetch=mysqli_fetch_object($result))
                                                {     ?>
                                   
                                                    <tr>  
                                                        <td><?php echo $i; ?></td> 
                                                        <td><?php echo $fetch->unit;?></td>
                                                        <td><?php echo $fetch->comp_date; ?></td>
                                                        <td>
                                                            <?php 
                                                            $status = mysqli_query($con,"SELECT * FROM `resco_accept` WHERE `unique_id` = '$fetch->unique' AND `accept_status` = '1'");
                                                      
                                                            if(mysqli_num_rows($status)>0)
                                                            {
                                                                echo "ACCEPTED";
                                                            }
                                                            else
                                                            { ?>
                                                            <a href="accept_detail.php?p_id=<?php echo $fetch->prj_id; ?>&sub_id=<?php echo $fetch->subprj_id;?>&bms=<?php echo $fetch->unit;?>&unique=<?php echo $fetch->unique;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Accept</b></a>
                                                            <?php
                                                            }
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $up_check = mysqli_query($con,"SELECT * FROM `resco_assignment` WHERE `unique_id` = '$fetch->unique'");
                                                            if(mysqli_num_rows($up_check)>0)
                                                            {   ?>
                                                                <a href="assignment_detail.php?p_id=<?php echo $fetch->prj_id; ?>&sub_id=<?php echo $fetch->subprj_id;?>&bms=<?php echo $fetch->unit;?>&unique=<?php echo $fetch->unique;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Re-Assignment</b></a>
                                                            <?php
                                                            }
                                                            else{
                                                                $chek_valutapvl1 = mysqli_query($con,"SELECT * FROM `prj_valuation` x LEFT JOIN prj_project y ON x.project_id = y.id LEFT JOIN prj_subproject z ON x.subprj_id = z.id WHERE x.project_id='$p_id' AND x.subprj_id='$sub_id' AND x.status ='1' AND y.ptype = 'RESCO' AND x.first_stage_aprrove='1' AND x.second_stage_aprrove='1' ");
                                                                
                                                                $chek_valutnapvl = mysqli_query($con, "SELECT * FROM `resco_valuation_add` WHERE `project_id` = '$p_id' AND `subproject_id` = '$sub_id' AND `apvl_status` = '1' AND `status`='1' ");
                                                                $chek_compnt= mysqli_query($con, "SELECT * FROM `resco_add_components` WHERE `project_id` ='$p_id' AND `subproject_id`='$sub_id' AND `status`='1'");
                                                                $chek=mysqli_query($con,"SELECT * FROM `resco_prj_material` WHERE `prj_id`='$p_id' AND `subprj_id`='$sub_id' AND `status`='1' AND `unique`='$fetch->unique'");
                                                                
                                                                if((mysqli_num_rows($chek_valutnapvl) > 0) || (mysqli_num_rows($chek_valutapvl1) > 0) )
                                                                {  
                                                                    if(mysqli_num_rows($chek_compnt) > 0)
                                                                    {
                                                                        if(mysqli_num_rows($chek) > 0){
                                                                ?> 
                                                                    <a href="assignment_detail.php?p_id=<?php echo $fetch->prj_id; ?>&sub_id=<?php echo $fetch->subprj_id;?>&bms=<?php echo $fetch->unit;?>&unique=<?php echo $fetch->unique;?>" style="text-decoration:none;" class="btn btn-success btn-xs" ><b>Assignment</b></a>
                                                                        <?php
                                                                        }
                                                                        else{
                                                                        //echo "m";
                                                                        ?>
                                                                        <button class="btn btn-primary btn-xs" onclick="swal('First Give Material Of Respective Unit/bms');">Assignment</button>
                                                                        <?php
                                                                        }
                                                                    }
                                                                    else{
                                                                        ?>
                                                                        <button class="btn btn-primary btn-xs" onclick="swal('First Add CHECK LIST Of Respective Project And Sub Project');">Assignment</button>
                                                                    <?php
                                                                    }
                                                                }else{
                                                                   ?>
                                                                    <button class="btn btn-primary btn-xs" onclick="swal('First Give Valuation Of Respective Project');">Assignment</button>
                                                                <?php   
                                                                }
                                                            } ?>
                                                        </td>
                                                        <td>
                                                            <a href="add_material_detail.php?p_id=<?php echo $fetch->prj_id; ?>&sub_id=<?php echo $fetch->subprj_id;?>&bms=<?php echo $fetch->unit;?>&unique=<?php echo $fetch->unique;?>" style="text-decoration:none;" class="btn btn-warning btn-xs" ><b>Material</b></a>
                                                        </td>
                                                        <td>
                                                            <a href="detail_view.php?p_id=<?php echo $fetch->prj_id; ?>&sub_id=<?php echo $fetch->subprj_id;?>&bms=<?php echo $fetch->unit;?>&unique=<?php echo $fetch->unique;?>&comp=<?php echo $fetch->comp_date;?>" style="text-decoration:none;" class="btn btn-primary btn-xs" ><b>VIEW</b></a>
                                                        </td>
                                                    </tr>
                                                    <?php $i++; 
                                                } 
                                            }   ?>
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
