<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
    $action = $_REQUEST['action'];
    
?>

<?php
if($action=="main_cmc_details"){
    //print_r($_POST); exit;
    $limit = $_POST['limit'];
    $page = 1;
    if($_POST['page']){
        if($_POST['page'] > 1)
        {
            $start = (($_POST['page'] - 1) * $limit);
            $page = $_POST['page'];
        }else{
            $start = 0;
        }
    } else if(isset($_SESSION['pgNum'])){
        if($_POST['start']==0){
            $start = 0;
        }else{
            $start = (($_SESSION['pgNum'] - 1) * $limit);
            $page = $_SESSION['pgNum'];
        }
    }else{
        $start = 0;
    }

    $response = array();

    $_SESSION['maxRow']=$limit;
    $_SESSION['pgNum']=$page;

    $p_id = $_POST['p_id'];
    $s_id = $_POST['s_id'];

    $district = $_POST['district'];
    $block = $_POST['block'];
    $grampanchayat = $_POST['grampanchayat'];
    $village = $_POST['village']; 
    $habitat = $_POST['habitat'];

    if($district=="" || $district=="null"){
        $dist .="";
    }else{
        $dist .= "AND z.did ='".$district."'";
    }

    if($block=="" || $block=="null"){
        $blk .="";
    }else{
        $blk .= "AND z.bid ='".$block."'";
    }

    if($grampanchayat=="" || $grampanchayat=="null"){
        $gp .="";
    }else{
        $gp .= "AND z.gid ='".$grampanchayat."'";
    }

    if($village=="" || $village=="null"){
        $vlg .="";
    }else{
        $vlg .= "AND z.vid ='".$village."'";
    }

    if($habitat=="" || $habitat=="null"){
        $hbt .="";
    }else{
        $hbt .= "AND z.habitatname ='".$habitat."'";
    }

    $col = $_POST['col'];
    $ord = $_POST['ord'];

    
    if($col == "did"){
        $table = "prj_district a";
        $column = "a.distname";
    }

    if($col == "bid"){
        $table = "prj_block a";
        $column = "a.blockname";
    }

    if($col == "gid"){
        $table = "prj_gpanchayat a";
        $column = "a.gpname";
    }

    if($col == "vid"){
        $table = "prj_village a";
        $column = "a.villagename";
    }

    if($col == "habitatname"){
        $table = "prj_habitat a";
        $column = "a.habitatname";
    }

    if($col == "habitatname"){
        $table = "";
        $column = "";
    }
    
    
   
    
    $output ="";
    $output1 ="";  
    

    

     $ab = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$s_id' ORDER BY z.`id` ASC ");

     if(mysqli_num_rows($ab) > 0){
                
                
                if($col == "" && $ord == "desc"){
                  $result = "SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE  x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$s_id' $dist $blk $gp $vlg $hbt ORDER BY z.`id` DESC ";
                }else{


                    if($col == "zid"){
                        $result = "SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$s_id' $dist $blk $gp $vlg $hbt ORDER BY $col $ord";
                
                    }elseif($col == "habitatname"){
                        $result = "SELECT x.*,x.id as xid,y.*,z.*,z.id as zid FROM prj_order x,prj_order_details y,prj_order_add z WHERE x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$s_id' $dist $blk $gp $vlg $hbt ORDER BY $col $ord";
                    }
                    else
                    {
                        $result = "SELECT x.*,x.id as xid,y.*,z.*,z.id as zid,$column FROM prj_order x,prj_order_details y,prj_order_add z,$table WHERE x.unique_id = y.unique_id AND x.unique_id = z.unique_id AND x.project_name = '$p_id' AND y.sp_name = '$s_id'   AND a.id = z.$col $dist $blk $gp $vlg $hbt ORDER BY $col $ord";
                    }
                  
                }
                
               }else{
                //  $result = "SELECT *,id as zid FROM `main_prj_add` WHERE `project_id` = '$p_id' AND `subprj_id` = '$s_id' $dist $blk  $gp $vlg  $hbt ORDER BY `id` ASC ";



                 if($col == "" && $ord == "desc"){
                    $result = "SELECT *,z.id as zid FROM `main_prj_add` z WHERE z.`project_id` = '$p_id' AND z.`subprj_id` = '$s_id' $dist $blk  $gp $vlg  $hbt ORDER BY zid DESC ";
                }elseif($col == "did"){
                     $result = "SELECT *,z.id as zid,a.distname FROM `main_prj_add` z,prj_district a WHERE z.`project_id` = '$p_id' AND z.`subprj_id` = '$s_id' $dist $blk  $gp $vlg  $hbt AND z.did=a.id ORDER BY a.distname $ord";
                }elseif($col == "bid"){
                    $result = "SELECT *,z.id as zid,a.blockname FROM `main_prj_add` z,prj_block a WHERE z.`project_id` = '$p_id' AND z.`subprj_id` = '$s_id' $dist $blk  $gp $vlg  $hbt AND z.bid=a.id ORDER BY a.blockname $ord";
               }elseif($col == "gid"){
                $result = "SELECT *,z.id as zid,a.gpname FROM `main_prj_add` z,prj_gpanchayat a WHERE z.`project_id` = '$p_id' AND z.`subprj_id` = '$s_id' $dist $blk  $gp $vlg  $hbt AND z.gid=a.id ORDER BY a.gpname $ord";
               }elseif($col == "vid"){
                $result = "SELECT *,z.id as zid,a.villagename FROM `main_prj_add` z,prj_village a WHERE z.`project_id` = '$p_id' AND z.`subprj_id` = '$s_id' $dist $blk  $gp $vlg  $hbt AND z.vid=a.id ORDER BY a.villagename $ord";
               }elseif($col == "habitatname"){
                $result = "SELECT *,z.id as zid FROM `main_prj_add` z WHERE `project_id` = '$p_id' AND `subprj_id` = '$s_id' $dist $blk  $gp $vlg  $hbt ORDER BY  `habitatname` $ord";
               }else{
                $result = "SELECT *,z.id as zid FROM `main_prj_add` z WHERE z.`project_id` = '$p_id' AND z.`subprj_id` = '$s_id' $dist $blk  $gp $vlg  $hbt ORDER BY zid $ord "; 
               }
                }

                // echo $result; exit;
                
    $filter_query = $result . ' LIMIT '.$start.', '.$limit.'';
    $statement = mysqli_query($con, $result);
    
    $total_data = mysqli_num_rows($statement);

    $statement = mysqli_query($con, $filter_query);
    ?>
    
    <?php
    if($total_data > 0){
        $i= $start + 1;
        
        while($fetch = $statement->fetch_object()){
?>
            
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php 
                    $dist_name = mysqli_query($con,"SELECT * FROM `prj_district` WHERE id = '".$fetch->did."' AND status='1'");
                    $f_dist_name = mysqli_fetch_object($dist_name);
                    echo $f_dist_name->distname;
                    ?>
                </td>
                <td><?php 
                    $block_name = mysqli_query($con,"SELECT * FROM `prj_block` WHERE id = '".$fetch->bid."' AND status='1'");
                    $f_block_name = mysqli_fetch_object($block_name);
                        echo $f_block_name->blockname;
                    ?>
                </td>
                <td> 
                    <?php
                        $gname = mysqli_query($con,"SELECT * FROM `prj_gpanchayat` WHERE id = '".$fetch->gid."'AND status='1'");
                        $f_gp_name = mysqli_fetch_object($gname);
                        echo $f_gp_name->gpname;
                        ?>
                </td>
                <td> 
                    <?php
                        $vname = mysqli_query($con,"SELECT * FROM `prj_village` WHERE id = '".$fetch->vid."'AND status='1'");
                        $f_v_name = mysqli_fetch_object($vname);
                        echo $f_v_name->villagename;
                        ?>
                </td>
                <td><?php echo $fetch->habitatname; ?></td>
                <td><?php echo $fetch->qty; ?></td>
                <td>
                    <?php
                    // echo "SELECT * FROM `main_accept` WHERE  `p_id` = '$p_id' AND`s_id` = '$s_id' AND `habitat` = '$fetch->habitatname' ORDER BY `id` DESC LIMIT 1";  
                        $comp_date = mysqli_query($con,"SELECT * FROM `main_accept` WHERE  `p_id` = '$p_id' AND`s_id` = '$s_id' AND `habitat` = '$fetch->habitatname' ORDER BY `id` DESC LIMIT 1");
                        if(mysqli_num_rows($comp_date) > 0)
                        {
                            $fetch_date = mysqli_fetch_object($comp_date);
                            // if($fetch_date->accept )
                            // {
                                echo $fetch_date->raise_date;
                            // }
                        }
                        ?>
                </td>
                <td>
                    <?php 
                        if(mysqli_num_rows($ab) > 0)
                        {
                        // echo"SELECT x.*,x.id as xid,sum(raise_unit) as sum_raise_unit,y.* FROM `main_prj_details` x, `main_prj` y WHERE x.p_id = y.id AND y.project = '$p_id' AND y.sub_project = '$s_id' AND x.habitat = '$fetch->habitatname' GROUP BY x.habitat";
                        $raise = mysqli_query($con,"SELECT x.*,x.id as xid,sum(raise_unit) as sum_raise_unit,y.* FROM `main_prj_details` x, `main_prj` y WHERE x.p_id = y.id AND y.project = '$p_id' AND y.sub_project = '$s_id' AND x.habitat = '$fetch->habitatname' GROUP BY x.habitat");
                        if (mysqli_num_rows($raise)>0) {
                        $fetch_raise = mysqli_fetch_object($raise);
                        echo $fetch_raise->sum_raise_unit;
                        $raise_unit = $fetch_raise->sum_raise_unit;
                        }
                        else{
                        $raise_unit = 0;
                        echo "No Raised Units";
                        }
                        }
                        else{
                        echo $fetch->raise_unit;
                        $raise_unit = $fetch->raise_unit;
                        }
                        ?> 
                </td>
                <td>
                    <?php
                        // echo"SELECT sum(accept) as sum_accept,sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$p_id' AND`s_id` = '$s_id' AND `habitat` = '$fetch->habitatname'AND status='1' GROUP BY habitat";
                        $accept = mysqli_query($con,"SELECT sum(accept) as sum_accept,sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$p_id' AND`s_id` = '$s_id' AND `habitat` = '$fetch->habitatname'AND status='1' GROUP BY habitat");
                            if(mysqli_num_rows($accept) > 0){
                                $fetch_accept = mysqli_fetch_object($accept);
                                echo $fetch_accept->sum_accept;
                                $sum_accept = $fetch_accept->sum_accept;
                                $sum_review = $fetch_accept->sum_review;
                            }
                            else{
                                echo "0";
                                $sum_accept = 0;
                                $sum_review = 0;
                            }
                        ?>
                </td>
                <td><?php 
                    $pend = $raise_unit - $sum_accept ;
                    if($pend != '')
                    {
                        echo $pend;
                    }
                    else
                    {
                        echo "0";
                    }
                    ?></td>
                <td>
                    <?php
                    //  if(isset($fetch->approve_status))
                    //           {
                    //           if($fetch->approve_status == '1' ){
                    //              echo "<b style='color:green;'>Approved</b>";
                    //            }
                    //            else if($fetch->approve_status == '0'  && $fetch->first_stage_approve == '0'){
                    //              echo "<b style='color:Orange;'>Pending</b>";
                    //            }
                    //          else if($fetch->approve_status == '5' || $fetch->first_stage_approve == '3'){
                    //              echo "<b style='color:red;'>Rejected </b>";
                    //            }
                    //            }
                    //           else{
                    //            echo"<b style='color:green;'>Approved</b>";
                    //             }


                    if($fetch->approve_status == "0"){
                        echo "<b style='color:orange'>Raised</b>";
                    }else{
                       $getsts =  getstatus($con, "main_cmc_approval","prjm_id", $fetch->id ,"remarks","status");
                       if($fetch->approve_status == "2"){
                        echo "<b style='color:Orange'>".$getsts."<b>";
                       }
                       if($fetch->approve_status == "6"){
                        echo "<b style='color:Red'>".$getsts."<b>";
                       }
                       if($fetch->approve_status == "1"){
                        echo "<b style='color:green'>".$getsts."<b>";
                       }
                    }
                        ?>
                </td>



             
                              

                <td>

                <?php 
                           //echo "SELECT * from main_cmc_approval where prjm_id ='$fetch->id'";  
                            $resultapp = mysqli_query($con,"SELECT * from main_cmc_approval where prjm_id ='$fetch->id' ORDER BY id DESC");
                              
                              if (mysqli_num_rows($resultapp)>0) {
                                $ftchappv = mysqli_fetch_object($resultapp);
                                
                              
                                 $action_by = $ftchappv->approve_by;
                                 $stage_no = $fetch->stage_no;
                                 $status_app = $fetch->approve_status;
                                 $approve_date = $ftchappv->approve_date;
                                 
                              
                              
                              
                                $id = $ftchappv->prjm_id;
                              
                                   
                                   $url = "maintenance/cmc_panel/main_prj.php";
                                   $menuid = getMenuById($con , $url) ;
                                   $create_by = $fetch->create_by;
                                             
                                 
                                   if($create_by == 0){
                                     $created_by = "";
                                   }else{
                                     $created_by = $create_by;
                                   }
                                 
                                  $dept_id = getdeptid($con , $created_by);
                                  //$request_amount = "";
                              
                                  if($status_app=='0' || $status_app=='2'){
                                    //echo $dept_id;
                                   $approval_emp = getapprover($con, $menuid,$stage_no,$status_app,$p_id,$s_id,$dept_id,"",$created_by);
                                   $emp_array = explode(',', $approval_emp);
                                   
                                //    print_r($emp_array);
                              
                            //        $count_emp = count($emp_array);

                                    $Pending_name="";
                                   foreach ($emp_array as $count_emp) {

                                    $emp_id = $count_emp;
                                    $sql  = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $emp_id");
                                    //"SELECT fullname FROM mstr_emp WHERE id = $emp_id"; 
                                    $sqlfetch =  mysqli_fetch_object($sql);
                              
                                    $Pending_name .= $sqlfetch->fullname;
                                  }
                              
                            //        for($j = 0; $j<$count_emp; $j++){
                            //         $emp_id = $emp_array[$j];
                                    
                            //         $sql  = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $emp_id");
                              
                            //         $sqlfetch =  mysqli_fetch_object($sql);
                              
                            //         $Pending_name .= $sqlfetch->fullname;
                            //     }
                                
                            }else{
                                
                                    $sql1  = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $action_by");
                                    
                                    $sqlfetch1 =  mysqli_fetch_object($sql1);
                                    
                                     $Approve_name = $sqlfetch1->fullname;
                                    
                                }
                                
                                
                                
                                   if($ftchappv->status == 0 || $ftchappv->status == 2){
                                    $sts = "<b style='color:Orange'>Pending with ".$Pending_name."<b>" ;
                                   }
                                   else if($ftchappv->status == 1){
                                    
                                    $sts = "<b style='color:Green'>Approved by ".$Approve_name."<b>" ;
                                   }else if($ftchappv->status == 6){
                                    $sts = "<b style='color:red'>Rejected by ".$Approve_name."<b>";
                                   }
                              echo $sts;
                              
                              }
                              ?>

                </td>

                <td> <?php echo $approve_date ?> </td>




                <td>
                    <?php
                        // echo"SELECT * FROM `main_accept` WHERE  `p_id` = '$p_id' AND`s_id` = '$s_id' AND `habitat` = '$fetch->habitatname' ORDER BY `id` DESC LIMIT 1";
                        $comp_date = mysqli_query($con,"SELECT * FROM `main_accept` WHERE  `p_id` = '$p_id' AND`s_id` = '$s_id' AND `habitat` = '$fetch->habitatname' ORDER BY `id` DESC LIMIT 1");
                        if(mysqli_num_rows($comp_date) > 0)
                        {
                            $fetch_date = mysqli_fetch_object($comp_date);
                            if($fetch_date->omdate!='0000-00-00')
                            {
                                echo $fetch_date->omdate;
                                $updt_dt=$fetch_date->omdate;
                            }
                            elseif($fetch_date->omdate=='0000-00-00'){
                                echo"<b>O&M Not Start Yet</b>";
                            }
                        }
                        ?>
                </td>
                <td>
                    <?php if(mysqli_num_rows($ab) > 0){ ?>
                    <button type="button" id="acpt<?php echo $fetch->zid; ?>" class="btn btn-warning btn-xs" onkeypress="return validateNumber(event);" >Accept</button>
                    <?php } elseif ($fetch->first_stage_approve == '1' || $fetch->approve_status == '1') { ?>
                    <button type="button" id="acpt<?php echo $fetch->zid; ?>" class="btn btn-warning btn-xs" onkeypress="return validateNumber(event);" >Accept</button>
                    <?php }?>
                </td>
                <td>
                    <?php
                        $test_query = mysqli_query($con,"SELECT * FROM `main_test` WHERE `project_id` = '$p_id' AND `subp_id` = '$s_id' AND `habitat` = '$fetch->habitatname'AND status='1'");
                        
                        $backwash_query = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `project_id` = '$p_id' AND `subp_id` = '$s_id' AND `habitat` = '$fetch->habitatname'AND status='1'");
                        if(mysqli_num_rows($comp_date) > 0)
                        {
                        ?>
                    <button type="button" id="assign<?php echo $fetch->zid; ?>" class="btn btn-primary btn-xs"><?php if(mysqli_num_rows($test_query)>0 || mysqli_num_rows($backwash_query) >0) {echo "Re-assign";} else{ echo "Assign";}?></button>
                </td>
                <?php
                    }
                    if(mysqli_num_rows($ab) > 0){
                    ?>
                <td><a href="cmc_details.php?id=<?php echo $fetch->zid; ?>&p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id;?>&habitat=<?php echo $fetch->habitatname;?> " style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a></td>
                <?php  }  
                    else { ?>
                <td><a href="cmc_details.php?id=<?php echo $fetch->zid; ?>&p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id;?>&habitat=<?php echo $fetch->habitatname;?> " style="text-decoration:none;" class="btn btn-success btn-xs" ><b>VIEW</b></a></td>
                <?php  }  ?>
                </tr>
                <script type="text/javascript">
                $(document).ready(function(){
                    $("#itemsbmt<?php echo $fetch->zid; ?>").hide();
                    $("#showdetail<?php echo $fetch->zid; ?>").hide();
                    $("#assigndetails<?php echo $fetch->zid; ?>").hide();
                    $("#acpt<?php echo $fetch->zid; ?>").click(function(){    
                    $("#showdetail<?php echo $fetch->zid; ?>").toggle();
                    $("#itemsbmt<?php echo $fetch->zid; ?>").toggle();  
                
                    });
                    $("#assign<?php echo $fetch->zid; ?>").click(function(){
                    var cmc_value = $("#cmc_per").val();
                    var mode_val = $('#mode').val();
                    if(cmc_value != '' && mode_val != '')
                    {
                
                    $("#assigndetails<?php echo $fetch->zid; ?>").toggle();
                    }
                    else
                    {
                    alert("First Give Valuation Of Respective Project");
                    }
                    }); 
                    });
                </script>
                <tr>
                <td colspan='18'>
                    <form name="accept" method="post">
                        <table class="table table-striped" id="showdetail<?php echo $fetch->zid; ?>" border='5' bordercolor="darkred">
                            <thead>
                            <tr>
                                <th>SlNo</th>
                                <th>Date</th>
                                <th>Raised</th>
                                <th>Accepted</th>
                                <th>Reviewed</th>
                                <th>Accept</th>
                                <th>Review</th>
                                <th>Pending</th>
                                <th>Attachment</th>
                                <th>Comments</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                                $check = mysqli_query($con,"SELECT x.*,x.id as xid,x.unique_id as xunique,x.raise_unit,y.* FROM `main_prj_details` x, `main_prj` y WHERE x.p_id = y.id AND y.project = '$p_id' AND y.sub_project = '$s_id' AND x.habitat = '$fetch->habitatname' AND x.status = '1'");
                                if(mysqli_num_rows($check) > 0)
                                {
                                $table = mysqli_query($con,"SELECT x.*,x.unique_id as xunique,x.id as xid,x.raise_unit,y.* FROM `main_prj_details` x, `main_prj` y WHERE x.p_id = y.id AND y.project = '$p_id' AND y.sub_project = '$s_id' AND x.habitat = '$fetch->habitatname' AND x.status = '1'");
                                }
                                else{
                                    $table = mysqli_query($con,"SELECT *,id as zid FROM `main_prj_add` WHERE `project_id` = '$p_id' AND `subprj_id` = '$s_id' AND `habitatname` = '$fetch->habitatname' AND status = '1'");
                                }
                                
                                $get_prj=mysqli_query($con,"SELECT pname FROM prj_project WHERE id=$p_id");
                                $get_prj_dtls=mysqli_fetch_object($get_prj);
                                $get_prj_dtls->pname;
                                $get_subprj=mysqli_query($con,"SELECT spname FROM prj_subproject WHERE id=$s_id");
                                $get_subprj_dtls=mysqli_fetch_object($get_subprj);
                                $get_subprj_dtls->spname;
                                ?>
                            <?php
                                if(mysqli_num_rows($table) > 0)
                                {
                                $a=1;
                                while($ftch_data = mysqli_fetch_object($table))
                                {
                                ?>
                            <tr>
                                <td><?php echo $a;?>
                                    <input type="hidden" name="habitat[]" id="habitat<?php echo $fetch->zid; echo$a; ?>" value="<?php if(mysqli_num_rows($check) > 0)
                                        { echo $ftch_data->habitat; } else{ echo $ftch_data->habitatname ;} ?>">

                                        <input type="hidden" name="district[]" value="<?php echo $fetch->did ?>">
                                        <input type="hidden" name="block[]" value="<?php echo $fetch->bid ?>">
                                        <input type="hidden" name="gpanchayat[]" value="<?php echo $fetch->gid ?>">
                                        <input type="hidden" name="village[]" value="<?php echo $fetch->vid ?>">
                                </td>
                                <td>
                                    <?php
                                        if(mysqli_num_rows($check) > 0)
                                        {
                                        echo $ftch_data->date; 
                                        }
                                        else{
                                        echo $ftch_data->present_date;
                                        }
                                        ?>
                                    <input type="hidden" name="udate[]" id="udate<?php echo $fetch->zid; echo$a; ?>" value="<?php if(mysqli_num_rows($check) > 0) {echo $ftch_data->date;}else{ echo $ftch_data->present_date; } ?>">
                                </td>
                                <td><?php 
                                    if(mysqli_num_rows($check) > 0)
                                        {
                                    
                                    echo $ftch_data->raise_unit;
                                    
                                        $reise = $ftch_data->raise_unit;
                                    }
                                    else{
                                        echo $ftch_data->raise_unit;
                                    
                                        $reise = $ftch_data->raise_unit;
                                    
                                    }
                                        ?>
                                    <input type="hidden" name="rsunt" id="rsunt<?php echo $i; ?>" value="<?=$raise_unit?>"> 
                                    <input type="hidden" name="uraise[]" id="uraise<?php echo $fetch->zid; echo$a; ?>" value="<?php echo $ftch_data->raise_unit; ?>">
                                </td>
                                <td><?php
                                    if(mysqli_num_rows($check) > 0)
                                    {
                                        ?>
                                    <?php
                                        // if(mysqli_num_rows($check) > 0)
                                        // {
                                        $accept_query = mysqli_query($con,"SELECT sum(accept) as sum_accept,sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$p_id' AND`s_id` = '$s_id' AND `habitat` = '$ftch_data->habitat' AND `raise_date` = '$ftch_data->date' AND `unique_id` = '$ftch_data->unique_id'" );
                                        if(mysqli_num_rows($accept_query) > 0){
                                            $fetch_accept_query = mysqli_fetch_object($accept_query);
                                            echo $fetch_accept_query->sum_accept;
                                            $accept = $fetch_accept_query->sum_accept;
                                            $review = $fetch_accept_query->sum_review;
                                        
                                        }
                                        else{
                                            
                                            $accept = '0';
                                            $review = '0';
                                        }
                                        
                                        }
                                        
                                        else{
                                            ?>
                                    <input type="hidden" name="unique[]" id="unique<?php echo $fetch->zid; echo$a; ?>" >
                                    <?php
                                        // if(mysqli_num_rows($check) > 0)
                                        // {
                                        $accept_query = mysqli_query($con,"SELECT sum(accept) as sum_accept,sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$p_id' AND`s_id` = '$s_id' AND `habitat` = '$ftch_data->habitatname' AND `raise_date` = '$ftch_data->present_date'AND status='1'" );
                                        if(mysqli_num_rows($accept_query) > 0){
                                            $fetch_accept_query = mysqli_fetch_object($accept_query);
                                            echo $fetch_accept_query->sum_accept;
                                        $accept = $fetch_accept_query->sum_accept;
                                        $review = $fetch_accept_query->sum_review;
                                            //echo $fetch_accept_query->review;
                                            //echo "HELLO";
                                        
                                        }
                                        else{
                                            
                                            $accept = '0';
                                            $review = '0';
                                        }
                                            
                                        }
                                        
                                        ?>
                                    <input type="hidden" name="acceptttl" id="acceptttl<?php echo $i; ?>" value="<?=$sum_accept?>">
                                </td>
                                <td><?php
                                    echo $review;
                                    ?></td>
                                <?php
                                    if($reise == ($accept + $review))
                                    {
                                    ?>
                                <td>
                                    <input type="hidden" name="unique[]" id="unique<?php echo $fetch->zid; echo$a; ?>" value="<?php echo $ftch_data->xunique; ?>">
                                    <input type="text" name="acpt[]" value="" class="accepti<?php echo$i;?>" id="acpt<?php echo $fetch->zid; echo$a; ?>" readonly autocomplete ="off" onkeypress="return validateNumber(event);">
                                </td>
                                <td><input type="text" name="review[]" value="" id="review<?php echo $fetch->zid; echo$a; ?>" readonly autocomplete ="off" onkeypress="return validateNumber(event);"></td>
                                <td>
                                    <?php
                                        }
                                        else{
                                        ?>
                                <td>
                                    <input type="hidden" name="unique[]" id="unique<?php echo $fetch->zid; echo$a; ?>" value="<?php echo $ftch_data->xunique; ?>">
                                    <input type="text" name="acpt[]" id="acpt<?php echo $fetch->zid; echo$a; ?>" class="accepti<?php echo$i;?>" autocomplete ="off" onkeypress="return validateNumber(event);">
                                </td>
                                <?php
                                    if(mysqli_num_rows($ab) >0)
                                    {
                                    ?>
                                <td><input type="text" name="review[]" id="review<?php echo $fetch->zid; echo$a; ?>" autocomplete ="off" onkeypress="return validateNumber(event);"></td>
                                <?php
                                    }
                                    else
                                    {
                                    ?>
                                <td><input type="text" name="review[]" id="review<?php echo $fetch->zid; echo$a; ?>" disabled autocomplete ="off" onkeypress="return validateNumber(event);"></td>
                                <?php
                                    }
                                    ?>
                                <td>
                                    <?php
                                        }
                                            $pending = $reise-($accept+$review);
                                            echo $pending;
                                        
                                            ?> 
                                    <input type="hidden" name="rvw" id="rvw<?php echo $fetch->zid; echo$a; ?>" value="<?php echo $pending; ?>">
                                    <!-- <input type="hidden" name="rvws" id="rvw<?php echo $i; ?>" value="<?php echo $pending; ?>"> -->
                                </td>
                                <td>
                                    <?php
                                        if(mysqli_num_rows($check) > 0)
                                        {
                                        
                                        $file_array = $ftch_data->comp_cert;
                                        $array = explode(",",$file_array);
                                        // print_r ($array);
                                        
                                        ?>
                                    <ul>
                                        <?php
                                        foreach ($array as &$value)
                                        {
                                        ?>
                                        <li><a href="att_doc/<?php echo $value; ?>" target="_blank"><?php echo $value; ?></a></li>
                                        <?php
                                        }
                                        }
                                        ?>
                                    </ul>
                                </td>
                                <?php
                                    if($reise == ($accept + $review))
                                    {
                                    ?>
                                <td><textarea name="comment[]" id="commment<?php echo $fetch->zid; echo$a; ?>" disabled autocomplete ="off"></textarea></td>
                                <?php
                                    }
                                    else{
                                        ?>
                                <td><textarea name="comment[]" id="commment<?php echo $fetch->zid; echo$a; ?>" autocomplete ="off"></textarea></td>
                                <?php
                                    }  
                                    ?>
                            </tr>
                            <script type="text/javascript">
                                $(document).ready(function(){
                                $("#acpt<?php echo $fetch->zid; echo $a; ?>").keyup(function(){
                                var raise = parseInt($('#rvw<?php echo $fetch->zid; echo $a; ?>').val());
                                var accept = parseInt($('#acpt<?php echo $fetch->zid; echo $a; ?>').val());
                                var review = parseInt($('#review<?php echo $fetch->zid; echo $a; ?>').val());
                                var sum = parseInt(review) + parseInt(accept); 
                                var rsunt = parseInt($('#rsunt<?php echo $i; ?>').val());                                 
                                    var acceptttl = parseInt($('#acceptttl<?php echo $i; ?>').val());
                                    var userInput = 0;
                                    var j = 1;
                                    document.querySelectorAll('.accepti<?php echo $i;?>').forEach(input => {
                                
                                        var accept = parseInt($('#acpt<?php echo $fetch->zid; ?>'+j).val());
                                
                                
                                
                                        const difference = rsunt - acceptttl;
                                        // Check if the user input matches the difference
                                        userInput = userInput + +accept;
                                        //alert(userInput);
                                        if (userInput == difference) {
                                            // Open the modal
                                        $('#myModal_<?php echo $i; ?>').modal('show');
                                
                                            // document.getElementById('myModal_<?php echo $i; ?>').style.display = 'block';
                                        }
                                        j = j + +1;
                                        return userInput;
                                
                                            //input.addEventListener('keyup', checkAndOpenModal);
                                        });
                                        window.addEventListener('click', function(event) {
                                        // alert(123);
                                            const modal = document.getElementById('myModal_<?php echo $i; ?>');
                                            if (event.target == modal) {
                                                modal.style.display = 'none';
                                            }
                                        });
                                
                                
                                
                                // var rsunt = $('#rsunt').val();
                                    // alert(userInput);
                                if(accept>raise)
                                
                                {
                                
                                    alert("You can accept maximum of "+raise);
                                    $('#acpt<?php echo $fetch->zid; echo$a; ?>').val('');
                                }
                                else if(sum >raise)
                                {
                                    
                                    alert("Check your inputs");
                                    $('#acpt<?php echo $fetch->zid; echo$a; ?>').val('');
                                    $('#review<?php echo $fetch->zid; echo$a; ?>').val('');
                                }
                                // else if (raise === accept) {
                                // else if (raise === accept) {
                                //     $('#myModal_<?php echo $i; ?>').modal('show');
                                //     //$('#itemsbmt<?php echo $fetch->zid; ?>').hide();
                                
                                // }
                                
                                // alert(raise);
                                });
                                $("#review<?php echo $fetch->zid; echo$a; ?>").keyup(function(){
                                var raise = parseInt($('#rvw<?php echo $fetch->zid; echo$a; ?>').val());
                                
                                var review = parseInt($('#review<?php echo $fetch->zid; echo$a; ?>').val());
                                
                                var accept = parseInt($('#acpt<?php echo $fetch->zid; echo$a; ?>').val());
                                
                                    var sum = parseInt(review) + parseInt(accept);
                                if(review > raise)
                                {
                                    //alert("hello");
                                    alert("You can review maximum of "+raise);
                                    $('#review<?php echo $fetch->zid; echo$a; ?>').val('');
                                    
                                }
                                else if(sum > raise)
                                {
                                    
                                    alert("Check your inputs");
                                    $('#acpt<?php echo $fetch->zid; echo$a; ?>').val('');
                                    $('#review<?php echo $fetch->zid; echo$a; ?>').val('');
                                }
                                // alert(raise);
                                });
                                });
                            </script>
                            <?php
                                $a++;
                                }
                                
                                }
                                else{
                                echo "<tr align='center'><td colspan='18'> No Records </td></tr>";
                                
                                }
                                ?>
                            </tbody>
                        </table>
                        <?php
                            if(mysqli_num_rows($table) > 0)
                            {?>
                        <div id="myModal_<?php echo $i; ?>" class="modal">
                            <div class="modal-dialog" style="width: 400px; height: 300px;">
                            <div class="modal-content">
                                <!-- <span class="close">&times;</span> -->
                                <div class="modal-header">
                                    <h4 class="modal-title">Operation & Maintenance date For Project <b><?=$get_prj_dtls->pname?></b>,Subproject <b><?=$get_subprj_dtls->spname?></b> & Habitat <b><?=$fetch->habitatname?></b></h4>
                                </div>
                                <div class="modal-body">
                                    <input type="date" name="RemarkData_<?php echo $i; ?>" class="form-control">
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-primary" data-dismiss="modal" name="">ADD</button> 
                                    <!-- <button type="button" class="btn btn-danger" class="close-modal-button" data-dismiss="modal">Close</button>  -->
                                </div>
                            </div>
                            </div>
                        </div>
                        <input type="hidden" value="<?php echo $i; ?>" name="flag_id">
                        <input type="submit" name="itemsbmt"  id="itemsbmt<?php echo $fetch->zid; ?>" value="SUBMIT"   class="btn btn-success mr-2" style="float: right;" >  
                        <?php
                            }
                            ?>
                    </form>
                </td>
                </tr>
                <tr>
                <tr>
                <td colspan="18">
                    <div id="assigndetails<?php echo $fetch->zid; ?>" style = "border-style: solid; border-width: 5px; border-color: darkred;">
                        <ul class="nav nav-pills" style="margin-left: 20px; margin-top: 10px;">
                            <li class="active"><a href="#testing<?php echo $fetch->zid; ?>" data-toggle="tab">Testing Assignment</a>
                            </li>
                            <li><a href="#backwash<?php echo $fetch->zid; ?>" data-toggle="tab" >Backwash Assignment</a>
                            </li>
                        </ul>
                        <div class="tab-content" style="margin-left: 20px; margin-right: 20px;">
                            <div class="tab-pane fade in active" id="testing<?php echo $fetch->zid; ?>">
                            <form name="testing" method="POST">
                                <h4>Testing Assignment</h4>
                                <?php
                                    $test_query = mysqli_query($con,"SELECT * FROM `main_test` WHERE `project_id` = '$p_id' AND `subp_id` = '$s_id' AND `habitat` = '$fetch->habitatname'");
                                    
                                    if(mysqli_num_rows($test_query) > 0)
                                    {
                                        $fetch_test = mysqli_fetch_object($test_query);
                                        ?>
                                <!--                                         <div class="container" style="width: 80%";
                                    -->                                 
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                        <label for="type_project">Type Of Project</label>
                                        <select name="type_project" id="type_project<?php echo $fetch->zid; ?>" class="form-control" readonly>
                                            <option value="<?php echo $fetch_test->project_type; ?>"><?php echo $fetch_test->project_type; ?></option>
                                        </select>
                                        <input type="hidden" name="h1" id="h1" value="<?php echo $fetch->habitatname; ?>">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                        <label for="periodically_test">Periodically Testing Required</label>
                                        <select name="periodically_test" id="periodically_test<?php echo $fetch->zid; ?>" class="form-control" readonly>
                                            <option value="<?php echo $fetch_test->req_testing; ?>"><?php echo $fetch_test->req_testing; ?></option>
                                        </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                        <label for="person_assigned">Person Assigned</label>
                                        <select name="person_assigned" id="person_assigned<?php echo $fetch->zid; ?>" class="form-control operator">
                                            <?php
                                                $fullname = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$fetch_test->assign_person'");
                                                $fetch_fullname = mysqli_fetch_object($fullname);
                                                ?>
                                            <option value="<?php echo $fetch_fullname->id ;?>"><?php echo $fetch_fullname->fullname ;?></option>
                                            <?php
                                                $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' ";
                                                $efq=mysqli_query($con,$eq); 
                                                while ($egq = mysqli_fetch_object($efq))
                                                {
                                                echo '<option value="'. $egq->id . '">'.$egq->fullname.'</option>';
                                                }
                                                ?>
                                        </select>
                                        <script type="text/javascript">
                                            $(document).ready(function () {
                                            $('#person_assigned<?php echo $fetch->zid; ?>').selectize({
                                            sortField: 'text'
                                            });
                                            });
                                        </script>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                        <label for="mode">Mode</label>
                                        <select name="mode" id="mode<?php echo $fetch->zid; ?>" class="form-control" readonly>
                                            <option value="<?php echo $fetch_test->mode; ?>"><?php echo $fetch_test->mode; ?></option>
                                        </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                        <label for="1st_month">Day</label>
                                        <input type="text" name="1st_month" id="1st_month<?php echo $fetch->zid; ?>" class="form-control" value = "<?php echo $fetch_test->initial_month ; ?>" readonly>
                                        </div>
                                        <script type="text/javascript">
                                        $(document).ready(function () {
                                        $('#1st_month<?php echo $fetch->zid; ?>').datetimepicker({
                                        
                                            format:'YYYY-MM-DD',
                                            
                                            widgetPositioning:{
                                                horizontal: 'auto',
                                                vertical: 'bottom'
                                                
                                            }
                                            });
                                        });
                                        </script>
                                    </div>
                                </div>
                                <div class="row">
                                    <input type="submit" name="testupdate"  id="testupdate<?php echo $fetch->zid; ?>" value="UPDATE"   class="btn btn-success mr-2" style="float: right; margin-bottom: 20px;" > 
                                </div>
                                <?php
                                    }
                                    else{
                                        ?>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                        <label for="type_project">Type Of Project</label>
                                        <select name="type_project" id="type_project<?php echo $fetch->zid; ?>" class="form-control">
                                            <option value="">--SELECT--</option>
                                            <option value="WTP">WTP</option>
                                            <option value="STP">STP</option>
                                            <option value="Medical">Medical</option>
                                            <option value="Power Plant">Power Plant</option>
                                            <option value="Street Light">Street Light</option>
                                        </select>
                                        <input type="hidden" name="h1" id="h1" value="<?php echo $fetch->habitatname; ?>">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                        <label for="periodically_test">Periodically Testing Required</label>
                                        <select name="periodically_test" id="periodically_test<?php echo $fetch->zid; ?>" class="form-control">
                                            <option value="">--SELECT--</option>
                                            <option value="Yes">YES</option>
                                            <option value="No">No</option>
                                        </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                        <label for="person_assigned">Person Assigned</label>
                                        <select name="person_assigned" id="person_assigned<?php echo $fetch->zid; ?>" class="form-control operator">
                                            <option value="">--SELECT--</option>
                                            <?php
                                                $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' ";
                                                $efq=mysqli_query($con,$eq); 
                                                while ($egq = mysqli_fetch_object($efq))
                                                {
                                                echo '<option value="'. $egq->id . '">'.$egq->fullname.'</option>';
                                                }
                                                ?>
                                        </select>
                                        <script type="text/javascript">
                                            $(document).ready(function () {
                                            $('#person_assigned<?php echo $fetch->zid; ?>').selectize({
                                            sortField: 'text'
                                            });
                                            });
                                        </script>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                        <label for="mode">Mode</label>
                                        <select name="mode" id="mode<?php echo $fetch->zid; ?>" class="form-control">
                                            <option value="">--SELECT--</option>
                                            <option value="Weekly">Weekly</option>
                                            <option value="Monthly">Monthly</option>
                                            <option value="Quaterly">Quaterly</option>
                                            <option value="Half Yearly">Half yearly</option>
                                            <option value="Yearly">Yearly</option>
                                        </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                        <label for="1st_month">1st Month</label>
                                        <input type="text" name="1st_month" id="1st_month<?php echo $fetch->zid; ?>" class="form-control">
                                        </div>
                                        <script type="text/javascript">
                                        $(document).ready(function () {
                                        $('#1st_month<?php echo $fetch->zid; ?>').datetimepicker({
                                        
                                            format:'YYYY-MM-DD',
                                            
                                            widgetPositioning:{
                                                horizontal: 'auto',
                                                vertical: 'bottom'
                                                
                                            }
                                            });
                                        });
                                        </script>
                                    </div>
                                </div>
                                <div class="row">
                                    <input type="submit" name="testsbmt"  id="testsbmt<?php echo $fetch->zid; ?>" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-bottom: 20px;" > 
                                </div>
                                <?php
                                    }
                                    ?>
                                <!-- </div> -->
                            </form>
                            </div>
                            <div class="tab-pane fade" id="backwash<?php echo $fetch->zid; ?>">
                            <h4>Backwash Assignment</h4>
                            <form name="back_wash" method="Post">
                                <!--  <div class="container"> -->
                                <?php
                                    $backwash_query = mysqli_query($con,"SELECT * FROM `main_backwash` WHERE `project_id` = '$p_id' AND `subp_id` = '$s_id' AND `habitat` = '$fetch->habitatname'");
                                    
                                    if(mysqli_num_rows($backwash_query) > 0)
                                    {
                                        $fetch_backwash = mysqli_fetch_object($backwash_query);
                                        ?>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                        <label for="main_periodic">Periodically Maintenance Required </label>
                                        <select name="main_periodic" id="main_periodic<?php echo $fetch->zid; ?>" class="form-control" readonly>
                                            <option value="<?php echo $fetch_backwash->req_testing; ?>"><?php echo $fetch_backwash->req_testing; ?></option>
                                        </select>
                                        <input type="hidden" name="h1" id="h1" value="<?php echo $fetch->habitatname; ?>">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                        <label for="person_operating">Assigned Operator</label>
                                        <select name="person_operating" id="person_operating<?php echo $fetch->zid; ?>" class="form-control operator">
                                            <?php
                                                $fullname = mysqli_query($con,"SELECT * FROM `mstr_emp` WHERE `id` = '$fetch_backwash->assign_person'");
                                                $fetch_fullname = mysqli_fetch_object($fullname);
                                                ?>
                                            <option value="<?php echo $fetch_fullname->id ; ?>"><?php echo $fetch_fullname->fullname ; ?></option>
                                            <?php
                                                $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' ";
                                                $efq=mysqli_query($con,$eq); 
                                                while ($egq = mysqli_fetch_object($efq))
                                                {
                                                echo '<option value="'. $egq->id . '">'.$egq->fullname.'</option>';
                                                }
                                                ?>
                                        </select>
                                        <script type="text/javascript">
                                            $(document).ready(function () {
                                            $('#person_operating<?php echo $fetch->zid; ?>').selectize({
                                            sortField: 'text'
                                            });
                                            });
                                        </script>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                        <label for="mode_back_wash">Mode</label>
                                        <select name="mode_back_wash" id="mode_back_wash<?php echo $fetch->zid; ?>" class="form-control" readonly>
                                            <option value="<?php echo $fetch_backwash->mode ;?> "><?php echo $fetch_backwash->mode ;?> </option>
                                        </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                        <label for="weekday">Day</label>
                                        <input type="text" name="weekday" id="weekday<?php echo $fetch->zid; ?>" class="form-control" value = "<?php echo $fetch_backwash->weekday ;?>" readonly>
                                        </div>
                                        <script type="text/javascript">
                                        $(document).ready(function () {
                                        $('#weekday<?php echo $fetch->zid; ?>').datetimepicker({
                                        
                                            format:'YYYY-MM-DD',
                                            
                                            widgetPositioning:{
                                                horizontal: 'auto',
                                                vertical: 'bottom'
                                                
                                            }
                                            });
                                        });
                                        </script>
                                    </div>
                                </div>
                                <div class="row">
                                    <input type="submit" name="washupdate"  id="washupdate<?php echo $fetch->zid; ?>" value="UPDATE"   class="btn btn-success mr-2" style="float: right; margin-bottom: 20px;" > 
                                </div>
                                <?php
                                    }
                                    
                                    else{
                                    ?>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                        <label for="main_periodic">Periodically Maintenance Required </label>
                                        <select name="main_periodic" id="main_periodic<?php echo $fetch->zid; ?>" class="form-control">
                                            <option value="">--SELECT--</option>
                                            <option value="yes">YES</option>
                                            <option value="no">No</option>
                                        </select>
                                        <input type="hidden" name="h1" id="h1" value="<?php echo $fetch->habitatname; ?>">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                        <label for="person_operating">Assigned Operator</label>
                                        <select name="person_operating" id="person_operating<?php echo $fetch->zid; ?>" class="form-control operator">
                                            <option value="0">--SELECT--</option>
                                            <?php
                                                $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' ";
                                                $efq=mysqli_query($con,$eq); 
                                                while ($egq = mysqli_fetch_object($efq))
                                                {
                                                echo '<option value="'. $egq->id . '">'.$egq->fullname.'</option>';
                                                }
                                                ?>
                                        </select>
                                        <script type="text/javascript">
                                            $(document).ready(function () {
                                            $('#person_operating<?php echo $fetch->zid; ?>').selectize({
                                            sortField: 'text'
                                            });
                                            });
                                        </script>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                        <label for="mode_back_wash">Mode</label>
                                        <select name="mode_back_wash" id="mode_back_wash<?php echo $fetch->zid; ?>" class="form-control">
                                            <option value="">--SELECT--</option>
                                            <option value="Daily">Daily</option>
                                            <option value="Weekly">Weekly</option>
                                            <option value="Monthly">Monthly</option>
                                            <option value="Quaterly">Quaterly</option>
                                            <option value="Half Yearly">Half yearly</option>
                                            <option value="Yearly">yearly</option>
                                        </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                        <label for="weekday">WeekDay</label>
                                        <input type="text" name="weekday" id="weekday<?php echo $fetch->zid; ?>" class="form-control">
                                        </div>
                                        <script type="text/javascript">
                                        $(document).ready(function () {
                                        $('#weekday<?php echo $fetch->zid; ?>').datetimepicker({
                                        
                                            format:'YYYY-MM-DD',
                                            
                                            widgetPositioning:{
                                                horizontal: 'auto',
                                                vertical: 'bottom'
                                                
                                            }
                                            });
                                        });
                                        </script>
                                    </div>
                                </div>
                                <div class="row">
                                    <input type="submit" name="washsbmt"  id="washsbmt<?php echo $fetch->zid; ?>" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-bottom: 20px;" > 
                                </div>
                                <?php
                                    }
                                    ?>
                                <!--                                        </div>
                                    -->                                     
                            </form>
                            </div>
                        </div>
                    </div>
                    <script type="text/javascript">
                        $(document).ready(function() {
                        $("#myformnw<?=$i?>").submit(function(e) {
                        e.preventDefault();
                        $.ajax({
                            type: "POST",
                            url: "updt_ltcn.php",
                            data: $('form.myrownw<?=$i?>').serialize(),
                            success: function(data) {
                            console.log(data);
                            $("#GPSModal_<?=$fetchGPSDeta->id?>").modal("hide");
                            $("#myformnw<?=$i?>")[0].reset();
                                var mydt = $("#mydate").val();
                            $.ajax({
                                        url:"daily_travel.php",
                                        data:{s_d:mydt},
                                        type:'POST',
                                        success:function(data) {
                                        var sd = $.trim(data);
                                        $("#vn2").html(sd);
                                }
                            });
                            }
                        });
                        });
                        });
                    </script> 
                    <script>
                        // Form Validation
                        $(document).ready(function(){
                            
                        $("#testsbmt<?php echo $fetch->zid; ?>").click(function(){
                        var project_type = $("#type_project<?php echo $fetch->zid; ?>").val(); 
                        // alert(project_type)  ; 
                        var test_periodically = $("#periodically_test<?php echo $fetch->zid; ?>").val();
                        var assigned_person = $("#person_assigned<?php echo $fetch->zid; ?>").val();
                        var mode = $("#mode<?php echo $fetch->zid; ?>").val();
                        var initial_month= $('#1st_month<?php echo $fetch->zid; ?>').val();
                        // var desc = $("#itemdesc").val();
                        // var tname = $("#tname").val();
                        
                        // Checking for Blank Fields.
                        if(project_type == 0)
                        {
                            
                        $('#type_project<?php echo $fetch->zid; ?>').css("border","2px solid #ec1313");
                        alert("Please provide project type");
                        $('#type_project<?php echo $fetch->zid; ?>').focus();
                        return false;
                        }
                        if( test_periodically == 0){
                        $('#type_project<?php echo $fetch->zid; ?>').css("border","1px solid #D3D3D3");
                        $('#periodically_test<?php echo $fetch->zid;?>').css("border","2px solid #ec1313");
                        alert("Please provide maintenance required");
                        $('#periodically_test<?php echo $fetch->zid; ?>').focus();
                        return false;
                        }
                        if( assigned_person == 0){
                        $('#periodically_test<?php echo $fetch->zid; ?>,#type_project<?php echo $fetch->zid; ?>').css("border","1px solid #D3D3D3");
                        $('.operator').css("border","2px solid #ec1313");
                        alert("Provide operator name");
                        $('#person_assigned<?php echo $fetch->zid; ?>').focus();
                        return false;
                        }
                        if( mode == 0){
                            $('.operator').css("border","1px solid #D3D3D3");
                        
                        // $('#consumable').css("border","1px solid #D3D3D3");
                            $('#periodically_test<?php echo $fetch->zid; ?>,#type_project<?php echo $fetch->zid; ?>').css("border","1px solid #D3D3D3");
                        $('#mode<?php echo $fetch->zid; ?>').css("border","2px solid #ec1313");
                        alert("Provide mode");
                        $('#mode<?php echo $fetch->zid; ?>').focus();
                        return false;
                        }
                        if( initial_month ==''){
                            $('.operator').css("border","1px solid #D3D3D3");
                        
                        // $('#consumable').css("border","1px solid #D3D3D3");
                            $('#periodically_test<?php echo $fetch->zid; ?>,#type_project<?php echo $fetch->zid; ?>,#mode<?php echo $fetch->zid; ?>').css("border","1px solid #D3D3D3");
                        $('#1st_month<?php echo $fetch->zid; ?>').css("border","2px solid #ec1313");
                        alert("Select date");
                        $('#1st_month<?php echo $fetch->zid; ?>').focus();
                        return false;
                        }
                        // if( desc ==''){
                        //   $('#consumable').css("border","1px solid #D3D3D3");
                        //      $('#itemname, #itemno, #itemcode, #itemtype').css("border","1px solid #D3D3D3");
                        
                        // $('#itemdesc').css("border","2px solid #ec1313");
                        // alert("Provide description ");
                        // $('#itemdesc').focus();
                        // return false;
                        // }
                        
                        else {
                            return true;
                        }
                        
                        });
                        $("#washsbmt<?php echo $fetch->zid; ?>").click(function(){
                        // var project_type = $("#type_project<?php echo $fetch->zid; ?>").val(); 
                        // alert(project_type)  ; 
                        var test_periodically = $("#main_periodic<?php echo $fetch->zid; ?>").val();
                        var assigned_person = $("#person_operating<?php echo $fetch->zid; ?>").val();
                        var mode = $("#mode_back_wash<?php echo $fetch->zid; ?>").val();
                        var initial_month= $('#weekday<?php echo $fetch->zid; ?>').val();
                        // var desc = $("#itemdesc").val();
                        // var tname = $("#tname").val();
                        
                        // Checking for Blank Fields.
                        // if(project_type == 0)
                        // {
                            
                        //   $('#type_project<?php echo $fetch->zid; ?>').css("border","2px solid #ec1313");
                        // alert("Please provide project type");
                        // $('#type_project<?php echo $fetch->zid; ?>').focus();
                        // return false;
                        // }
                        if( test_periodically == 0){
                        // $('#periodically_test<?php echo $fetch->zid; ?>').css("border","1px solid #D3D3D3");
                        $('#main_periodic<?php echo $fetch->zid; ?>').css("border","2px solid #ec1313");
                        alert("Please provide maintenance required");
                        $('#main_periodic<?php echo $fetch->zid; ?>').focus();
                        return false;
                        }
                        if( assigned_person == 0){
                        $('#main_periodic<?php echo $fetch->zid; ?>').css("border","1px solid #D3D3D3");
                        $('.operator').css("border","2px solid #ec1313");
                        alert("Provide operator name");
                        $('.operator').focus();
                        return false;
                        }
                        if( mode == 0){
                            $('.operator').css("border","1px solid #D3D3D3");
                        // $('#consumable').css("border","1px solid #D3D3D3");
                            $('#main_periodic<?php echo $fetch->zid;?>').css("border","1px solid #D3D3D3");
                        $('#mode_back_wash<?php echo $fetch->zid; ?>').css("border","2px solid #ec1313");
                        alert("Provide mode");
                        $('#mode_back_wash<?php echo $fetch->zid; ?>').focus();
                        return false;
                        }
                        if( initial_month ==''){
                            $('.operator').css("border","1px solid #D3D3D3");
                        // $('#consumable').css("border","1px solid #D3D3D3");
                            $('#main_periodic<?php echo $fetch->zid;?>,#mode_back_wash<?php echo $fetch->zid; ?>').css("border","1px solid #D3D3D3");
                        $('#weekday<?php echo $fetch->zid; ?>').css("border","2px solid #ec1313");
                        alert("Select week");
                        $('#weekday<?php echo $fetch->zid; ?>').focus();
                        return false;
                        }
                        // if( desc ==''){
                        //   $('#consumable').css("border","1px solid #D3D3D3");
                        //      $('#itemname, #itemno, #itemcode, #itemtype').css("border","1px solid #D3D3D3");
                        
                        // $('#itemdesc').css("border","2px solid #ec1313");
                        // alert("Provide description ");
                        // $('#itemdesc').focus();
                        // return false;
                        // }
                        
                        else {
                            return true;
                        }
                        
                        });
                        });
                        
                    </script>
                </td>
                </tr>
                <?php
                
                
                
                
                $i++; } ?>
                <?php // Error Message For Record Not Found.
                if(isset($Error_message))
                    {
                echo "<tr align='center'><td colspan='18'> $Error_message </td></tr>";
                    }

        }
        ?>
        
    <?php
    }


?>

<script>
        $(document).ready(function () {
            function get_pagination(start,page,limit,total_data){
                var start=<?php echo $start;?>;
                var page=<?php echo $page;?>;
                var limit=<?php echo $limit;?>;
                var total_data=<?php echo $total_data;?>;

                //alert(page);
                $.ajax({
                    url:"pagination_ajax.php", 
                    method:"POST",                   
                    data:{total_data:total_data,limit:limit,start:start,page:page},

                    success:function(data1)
                    {
                        //alert(data1);
                        var obj = jQuery.parseJSON(data1);
                        $('#rows_count').html(obj['pgHtml']);
                    }
                });
            } 
            
            get_pagination();
        });
    
</script>

<?php
session_abort();
?>