<?php 
    require_once('../../../auth.php');
    require_once('../../../config.php');
    require_once('../../../new_header.php'); //-  for header
?>
    <title><?php if(isset($_GET['id'])) { echo "Update Project Valuation :"; } else { echo "Add Project Valuation :" ;} ?> : Suryam Group</title>


    <script>
        $(document).ready(function() {
            $("#project_name").change(function() { 
                var p_id = $(this).val();
                if(p_id != "") {
                    $.ajax({
                        url:"getSub_chk.php",
                        data:{prid:p_id},
                        type:'POST',
                        success:function(response) {
                            var resp = $.trim(response);
                            $("#sp_name").html(resp);
                        }
                    });
                } else {
                    $("#sp_name").html("<option value=''>----Select Sub Project----</option>");
                }
            });
        });
    </script>
        
    <script>
        $(document).ready(function() {
            $("#sp_name").change(function() { 
                var project_id = $("#project_name").val();
                var sub_id = $("#sp_name").val();
                if(project_id != "") {
                    $.ajax({
                        url:"get_valu_chk.php",
                        data:{p_id:project_id,sid:sub_id},
                        type:'POST',
                        success:function(response) {
                            var resp = $.trim(response);
                            $("[id='check']").html(resp);           
                        }
                    });
                }
            });
        });
    </script>
    <style>
    .notes {
        background-color: lightgrey;
        width: 800px;
        border: 3px solid red;
        padding: 5px;
        margin: 5px;
        font-style: italic;
    }
    </style>
   
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success p-3 text-center"><?php if(isset($_GET['id'])) { echo "Project Valuation "; } else { echo "Project Valuation " ;} ?>
                        <span class="pull-right list_icon">
                            <a href="#" onclick="javascript:location.href ='prj_valuation_usrList.php'"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                        </span>
                    </h4>
                </div>     
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-body p-1">
                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                                <fieldset>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="project_name">Project Name</label>
                                                <select name="project_name" id="project_name" class="form-control select2">
                                                    <option value="">Select Project Name</option>
                                                    <?php
                                                    $get_prj = mysqli_query($con,"SELECT DISTINCT y.pname,y.id FROM `prj_order` x 
                                                        LEFT JOIN `prj_project` y ON x.project_name = y.id WHERE x.status ='1' AND x.approve_status='1' ORDER BY y.pname ASC");
                                                    if($get_prj->num_rows > 0){
                                                        while ($ftch_prj = $get_prj->fetch_object()) {
                                                            echo "<option value='" . $ftch_prj->id ."'>" . $ftch_prj->pname."</option>";
                                                        }
                                                    }else{
                                                        echo "<option value=''>No Record Found</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="sp_name">Sub Project Name</label>
                                                <select name="sp_name" id="sp_name" class="form-control select2">
                                                    <option value="">---------------</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div id="check">
                                            
                                        </div>
                                    </div>
                                </fieldset>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
