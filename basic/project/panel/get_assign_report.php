<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php require_once('function.php'); ?>



<script>

  $(document).ready(function() {

    $('#proid,#table2excel').DataTable({

        responsive: true,

    });

  })

</script>

<!-- VENDOR SEARCH -->

<div class="panel panel-default">

  <div class="panel-heading">

                   <ul class="nav nav-tabs tabtop">

                

                   <li class="active"> <a href="#tab_default1" data-toggle="tab">ALL &nbsp&nbsp&nbsp</a></li>

                   <li> <a href="#tab_default2" data-toggle="tab">Close &nbsp&nbsp&nbsp</a></li>

                  

                  </ul>

          </div>



<div class="panel-body">

<div class="table-responsive">

<div class="tab-content margin-tops">

<?php if((isset($_POST['vndr_id']))){ ?>

      <div class="tab-pane fade in active" id="tab_default1">

       <div class="col-md-12 table-responsive">

                  

			<table class="table table-bordered" style="border: 3px double black;" id="table2excel">

              <thead style="background-color: #d9edf7;">

                <tr>

                  <th>SL. NO.</th>

                  <th>JO NO.</th>

                  <th>PROJ</th>

                  <th>SUB PROJ</th>

                  <th>DIST</th>

                  <th>BLOCK</th>

                  <th>GP</th>

                  <th>VILLAGE</th>

                  <th>HABITAT</th>

                  <th>BM</th>

                  <th>UNIT</th>

                  <th>STATUS</th>

                </tr>

              </thead>

              <tbody>



  <?php

    $vndr_id = $_POST['vndr_id'];



    $ftqry = mysqli_query($con,"SELECT x.*, y.`did`, y.`bid`, y.`gid`, y.`vid`, y.`habitat`, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename`,z.bms,z.qty,e.project_name FROM prj_vendor_assign x, prj_vndr_all_assign y,prj_vndr_bms_assign z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d,prj_order e WHERE x.project_id = e.id and x.`vendor_id`='$vndr_id' AND x.`unique_id`=y.`unique_id` AND z.`habitat`=y.`habitat`AND y.`did`=a.`id` AND y.`bid`=b.`id` AND y.`gid`=c.`id` AND y.`vid`=d.`id`  GROUP BY y.habitat order by x.vendor_jo ");





    $i = 1;

    while ($fetch= mysqli_fetch_object($ftqry)) {



  ?>                      

        

          <tr>

            <td><?php echo $i; ?></td>

            <td><?php echo $fetch->vendor_jo ?></td>

            <td>

              <?php

                $pro = $fetch->project_name; 

        echo $projnm = getDtls($con,'pname','prj_project','id',$pro);


              ?>



            </td>

            <td> 

            <?php 

              $sub_proj = $fetch->spj_id;

              $get_subname = mysqli_query($con,"select * FROM prj_subproject where id='$sub_proj'") or die($con);

              $get_subprj = mysqli_fetch_object($get_subname);

             echo $sub_name =  $get_subprj->spname;

             ?>   

            </td>

            <td><?php echo $fetch->distname; ?></td>

            <td><?php echo $fetch->blockname; ?></td>

            <td><?php echo $fetch->gpname; ?></td>

            <td><?php echo $fetch->villagename; ?></td>

            <td><?php echo $fetch->habitat; ?></td>

            <td><?php

               $wd = mysqli_query($con,"SELECT sub_bms FROM prj_sub_bms WHERE id = '$fetch->bms' ");

              $sub_bmsname = mysqli_fetch_object($wd);

              echo $sub_bmsname->sub_bms;

              ?></td>

            <td><?php echo $fetch->qty; ?></td>



             <td>

          <?php  $status = $fetch->status;?>

              <?php  if($status=='0'){?> 

              <span style="font-size:11px; color:red;">CANCEL</span>

              <?php }?>    

              <?php  

              if($status=='2'){



                echo '<span style="font-size:11px; color:red;">CLOSE</span>';

              }        

    

           ?>



          <?php 

           if($status=='1'){



              $workqry = mysqli_query($con,"SELECT *  FROM `prj_dpr_subwork` WHERE project_name = '$pro' AND sub_prj_id = '$sub_proj' AND sub_work = '$fetch->bms' AND vendor_name = '$vndr_id' AND `habitat`= '$fetch->habitat' and did='$fetch->did' and bid='$fetch->bid' and gid='$fetch->gid'and vid='$fetch->vid' and work_percent=100"); 



               $get_data = mysqli_num_rows($workqry); 



              if($get_data>0){



                echo '<span style="font-size:11px; color:red;">COMPLETED</span>';

              }else{



                echo '<span style="font-size:11px; color:green;">PROGRESS</span>';

              }



            }

          ?>





             </td>



          </tr>

          </tr>   

          <?php $i++; }?>

        </tbody>

                     

                  

    





  </table>

</div>

</div>

 

<div class="tab-pane fade in" id="tab_default2">

<div class="col-md-12 table-responsive"> 

 

                <table class="table table-bordered" style="border: 3px double black;" id="table2excel">

              <thead style="background-color: #d9edf7;">

                <tr>

                  <th>SL. NO.</th>

                  <th>JO NO.</th>

                  <th>PROJ</th>

                  <th>SUB PROJ</th>

                  <th>DIST</th>

                  <th>BLOCK</th>

                  <th>GP</th>

                  <th>VILLAGE</th>

                  <th>HABITAT</th>

                  <th>BM</th>

                  <th>UNIT</th>

                  <th>STATUS</th>

                </tr>

              </thead>

              <tbody>



  <?php

    $vndr_id = $_POST['vndr_id'];



    $ftqry = mysqli_query($con,"SELECT x.*, y.`did`, y.`bid`, y.`gid`, y.`vid`, y.`habitat`, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename`,z.bms,z.qty,e.project_name FROM prj_vendor_assign x, prj_vndr_all_assign y,prj_vndr_bms_assign z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d,prj_order e WHERE x.project_id = e.id and x.`vendor_id`='$vndr_id' AND x.`unique_id`=y.`unique_id` AND z.`habitat`=y.`habitat`AND y.`did`=a.`id` AND y.`bid`=b.`id` AND y.`gid`=c.`id` AND y.`vid`=d.`id` AND x.status='2'  GROUP BY y.habitat order by x.vendor_jo ");



    $i = 1;

    while ($fetch= mysqli_fetch_object($ftqry)) {



  ?>                      

        

          <tr>

            <td><?php echo $i; ?></td>

            <td><?php echo $fetch->vendor_jo ?></td>

            <td>

              <?php

                $pro = $fetch->project_name; 

              echo $projnm = getDtls($con,'pname','prj_project','id',$pro);    



              ?>



            </td>

            <td> 

            <?php 

              $sub_proj = $fetch->spj_id;

              $get_subname = mysqli_query($con,"select * FROM prj_subproject where id='$sub_proj'") or die($con);

              $get_subprj = mysqli_fetch_object($get_subname);

             echo $sub_name =  $get_subprj->spname;

             ?>   

            </td>

            <td><?php echo $fetch->distname; ?></td>

            <td><?php echo $fetch->blockname; ?></td>

            <td><?php echo $fetch->gpname; ?></td>

            <td><?php echo $fetch->villagename; ?></td>

            <td><?php echo $fetch->habitat; ?></td>

            <td>

              <?php 

               $wd = mysqli_query($con,"SELECT sub_bms FROM prj_sub_bms WHERE id = '$fetch->bms' ");

              $sub_bmsname = mysqli_fetch_object($wd);

              echo $sub_bmsname->sub_bms;

              ?>



            </td>

            <td><?php echo $fetch->qty; ?></td>



             <td>

          <?php  $status = $fetch->status;?>

              <?php  if($status=='0'){?> 

              <span style="font-size:11px; color:red;">CANCEL</span>

              <?php }?>    

              <?php  

              if($status=='2'){



                echo '<span style="font-size:11px; color:red;">CLOSE</span>';

              }        

    

           ?>



          <?php 

           if($status=='1'){



              $workqry = mysqli_query($con,"SELECT *  FROM `prj_dpr_subwork` WHERE project_name = '$pro' AND sub_prj_id = '$sub_proj' AND sub_work = '$fetch->bms' AND vendor_name = '$vndr_id' AND `habitat`= '$fetch->habitat' and did='$fetch->did' and bid='$fetch->bid' and gid='$fetch->gid'and vid='$fetch->vid' and work_percent=100"); 



               $get_data = mysqli_num_rows($workqry); 



              if($get_data>0){



                echo '<span style="font-size:11px; color:red;">COMPLETED</span>';

              }else{



                echo '<span style="font-size:11px; color:green;">PROGRESS</span>';

              }



            }

          ?>





             </td>



          </tr>

          </tr>   

          <?php $i++; }?>

        </tbody>

                     

                  

    



  </table>



 </div>

   </div>

  <?php } ?>



<!---PROJECT SEARCH -->







<?php if((isset($_POST['pct_id']))   && (isset($_POST['vnd_id']))   && (!isset($_POST['spct_id']))) {?>

      <div class="tab-pane fade in active" id="tab_default1">

       <div class="col-md-12 table-responsive">

                  

      <table class="table table-bordered" style="border: 3px double black;" id="table2excel">

              <thead style="background-color: #d9edf7;">

                <tr>

                  <th>SL. NO.</th>

                  <th>JO NO.</th>

                  <th>PROJ</th>

                  <th>SUB PROJ</th>

                  <th>DIST</th>

                  <th>BLOCK</th>

                  <th>GP</th>

                  <th>VILLAGE</th>

                  <th>HABITAT</th>

                  <th>BM</th>

                  <th>UNIT</th>

                  <th>STATUS</th>

                </tr>

              </thead>

              <tbody>



  <?php

    $vndr_id = $_POST['vnd_id'];



     $pct_id = $_POST['pct_id'];



    $ftqry = mysqli_query($con,"SELECT x.*, y.`did`, y.`bid`, y.`gid`, y.`vid`, y.`habitat`, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename`,z.bms,z.qty,e.project_name FROM prj_vendor_assign x, prj_vndr_all_assign y,prj_vndr_bms_assign z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d,prj_order e WHERE x.project_id = e.id and x.`vendor_id`='$vndr_id' AND x.`unique_id`=y.`unique_id` AND z.`habitat`=y.`habitat`AND y.`did`=a.`id` AND y.`bid`=b.`id` AND y.`gid`=c.`id` AND y.`vid`=d.`id` AND e.project_name='$pct_id'   GROUP BY y.habitat order by x.vendor_jo  ");



    $i = 1;

    while ($fetch= mysqli_fetch_object($ftqry)) {



  ?>                      

        

          <tr>

            <td><?php echo $i; ?></td>

            <td><?php echo $fetch->vendor_jo ?></td>

            <td>

              <?php

                $pro = $fetch->project_name; 

                echo $projnm = getDtls($con,'pname','prj_project','id',$pro);           

              ?>



            </td>

            <td> 

            <?php 

              $sub_proj = $fetch->spj_id;

              $get_subname = mysqli_query($con,"select * FROM prj_subproject where id='$sub_proj'") or die($con);

              $get_subprj = mysqli_fetch_object($get_subname);

             echo $sub_name =  $get_subprj->spname;

             ?>   

            </td>

            <td><?php echo $fetch->distname; ?></td>

            <td><?php echo $fetch->blockname; ?></td>

            <td><?php echo $fetch->gpname; ?></td>

            <td><?php echo $fetch->villagename; ?></td>

            <td><?php echo $fetch->habitat; ?></td>

            <td><?php

               $wd = mysqli_query($con,"SELECT sub_bms FROM prj_sub_bms WHERE id = '$fetch->bms' ");

              $sub_bmsname = mysqli_fetch_object($wd);

              echo $sub_bmsname->sub_bms;

              ?></td>

            <td><?php echo $fetch->qty; ?></td>



             <td>

          <?php  $status = $fetch->status;?>

              <?php  if($status=='0'){?> 

              <span style="font-size:11px; color:red;">CANCEL</span>

              <?php }?>    

              <?php  

              if($status=='2'){



                echo '<span style="font-size:11px; color:red;">CLOSE</span>';

              }        

    

           ?>



          <?php 

           if($status=='1'){



              $workqry = mysqli_query($con,"SELECT *  FROM `prj_dpr_subwork` WHERE project_name = '$pro' AND sub_prj_id = '$sub_proj' AND sub_work = '$fetch->bms' AND vendor_name = '$vndr_id' AND `habitat`= '$fetch->habitat' and did='$fetch->did' and bid='$fetch->bid' and gid='$fetch->gid'and vid='$fetch->vid' and work_percent=100"); 



               $get_data = mysqli_num_rows($workqry); 



              if($get_data>0){



                echo '<span style="font-size:11px; color:red;">COMPLETED</span>';

              }else{



                echo '<span style="font-size:11px; color:green;">PROGRESS</span>';

              }



            }

          ?>





             </td>



          </tr>

          </tr>   

          <?php $i++; }?>

        </tbody>

                     



  </table>

</div>

</div>

 

<div class="tab-pane fade in" id="tab_default2">

<div class="col-md-12 table-responsive"> 

 

                <table class="table table-bordered" style="border: 3px double black;" id="table2excel">

              <thead style="background-color: #d9edf7;">

                <tr>

                  <th>SL. NO.</th>

                  <th>JO NO.</th>

                  <th>PROJ</th>

                  <th>SUB PROJ</th>

                  <th>DIST</th>

                  <th>BLOCK</th>

                  <th>GP</th>

                  <th>VILLAGE</th>

                  <th>HABITAT</th>

                  <th>BM</th>

                  <th>UNIT</th>

                  <th>STATUS</th>

                </tr>

              </thead>

              <tbody>



  <?php

      $vndr_id = $_POST['vnd_id'];



     $pct_id = $_POST['pct_id'];



     $pcorder = mysqli_query($con,"SELECT * from prj_order where project_name='$pct_id'");

     $projectord = mysqli_fetch_object($pcorder);



     $proid = $projectord->id;



    $ftqry = mysqli_query($con,"SELECT x.*, y.`did`, y.`bid`, y.`gid`, y.`vid`, y.`habitat`, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename`,z.bms,z.qty,e.project_name FROM prj_vendor_assign x, prj_vndr_all_assign y,prj_vndr_bms_assign z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d,prj_order e WHERE x.project_id = e.id and x.`vendor_id`='$vndr_id' AND x.`unique_id`=y.`unique_id` AND z.`habitat`=y.`habitat`AND y.`did`=a.`id` AND y.`bid`=b.`id` AND y.`gid`=c.`id` AND y.`vid`=d.`id` AND x.status='2' AND e.project_name='$pct_id' GROUP BY y.habitat order by x.vendor_jo ");



    $i = 1;

    while ($fetch= mysqli_fetch_object($ftqry)) {



  ?>                      

        

          <tr>

            <td><?php echo $i; ?></td>

            <td><?php echo $fetch->vendor_jo ?></td>

            <td>

              <?php

                $pro = $fetch->project_name; 

              echo $projnm = getDtls($con,'pname','prj_project','id',$pro);    



              ?>



            </td>

            <td> 

            <?php 

              $sub_proj = $fetch->spj_id;

              $get_subname = mysqli_query($con,"select * FROM prj_subproject where id='$sub_proj'") or die($con);

              $get_subprj = mysqli_fetch_object($get_subname);

             echo $sub_name =  $get_subprj->spname;

             ?>   

            </td>

            <td><?php echo $fetch->distname; ?></td>

            <td><?php echo $fetch->blockname; ?></td>

            <td><?php echo $fetch->gpname; ?></td>

            <td><?php echo $fetch->villagename; ?></td>

            <td><?php echo $fetch->habitat; ?></td>

            <td>

              <?php 

               $wd = mysqli_query($con,"SELECT sub_bms FROM prj_sub_bms WHERE id = '$fetch->bms' ");

              $sub_bmsname = mysqli_fetch_object($wd);

              echo $sub_bmsname->sub_bms;

              ?>



            </td>

            <td><?php echo $fetch->qty; ?></td>



             <td>

          <?php  $status = $fetch->status;?>

              <?php  if($status=='0'){?> 

              <span style="font-size:11px; color:red;">CANCEL</span>

              <?php }?>    

              <?php  

              if($status=='2'){



                echo '<span style="font-size:11px; color:red;">CLOSE</span>';

              }        

    

           ?>



          <?php 

           if($status=='1'){



              $workqry = mysqli_query($con,"SELECT *  FROM `prj_dpr_subwork` WHERE project_name = '$pro' AND sub_prj_id = '$sub_proj' AND sub_work = '$fetch->bms' AND vendor_name = '$vndr_id' AND `habitat`= '$fetch->habitat' and did='$fetch->did' and bid='$fetch->bid' and gid='$fetch->gid'and vid='$fetch->vid' and work_percent=100"); 



               $get_data = mysqli_num_rows($workqry); 



              if($get_data>0){



                echo '<span style="font-size:11px; color:red;">COMPLETED</span>';

              }else{



                echo '<span style="font-size:11px; color:green;">PROGRESS</span>';

              }



            }

          ?>





             </td>



          </tr>

          </tr>   

          <?php $i++; }?>

        </tbody>

                     

                  

    



  </table>



 </div>

   </div>

  <?php } ?>

<!---SUB PROJECT SEARCH -->



<?php if((isset($_POST['pct_id']))  && (isset($_POST['spct_id'])) && (isset($_POST['vnd_id']))  ) {?>

      <div class="tab-pane fade in active" id="tab_default1">

       <div class="col-md-12 table-responsive">

                  

      <table class="table table-bordered" style="border: 3px double black;" id="table2excel">

              <thead style="background-color: #d9edf7;">

                <tr>

                  <th>SL. NO.</th>

                  <th>JO NO.</th>

                  <th>PROJ</th>

                  <th>SUB PROJ</th>

                  <th>DIST</th>

                  <th>BLOCK</th>

                  <th>GP</th>

                  <th>VILLAGE</th>

                  <th>HABITAT</th>

                  <th>BM</th>

                  <th>UNIT</th>

                  <th>STATUS</th>

                </tr>

              </thead>

              <tbody>



  <?php

    $vndr_id = $_POST['vnd_id'];



     $pct_id = $_POST['pct_id'];

    $spct_id = $_POST['spct_id'];





    $ftqry = mysqli_query($con,"SELECT x.*, y.`did`, y.`bid`, y.`gid`, y.`vid`, y.`habitat`, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename`,z.bms,z.qty,e.project_name FROM prj_vendor_assign x, prj_vndr_all_assign y,prj_vndr_bms_assign z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d,prj_order e WHERE x.project_id = e.id and x.`vendor_id`='$vndr_id' AND x.`unique_id`=y.`unique_id` AND z.`habitat`=y.`habitat`AND y.`did`=a.`id` AND y.`bid`=b.`id` AND y.`gid`=c.`id` AND y.`vid`=d.`id` AND e.project_name='$pct_id'AND x.spj_id='$spct_id'   GROUP BY y.habitat order by x.vendor_jo  ");



    $i = 1;

    while ($fetch= mysqli_fetch_object($ftqry)) {



  ?>                      

        

          <tr>

            <td><?php echo $i; ?></td>

            <td><?php echo $fetch->vendor_jo ?></td>

            <td>

              <?php

                $pro = $fetch->project_name; 

                echo $projnm = getDtls($con,'pname','prj_project','id',$pro);           

              ?>



            </td>

            <td> 

            <?php 

              $sub_proj = $fetch->spj_id;

              $get_subname = mysqli_query($con,"select * FROM prj_subproject where id='$sub_proj'") or die($con);

              $get_subprj = mysqli_fetch_object($get_subname);

             echo $sub_name =  $get_subprj->spname;

             ?>   

            </td>

            <td><?php echo $fetch->distname; ?></td>

            <td><?php echo $fetch->blockname; ?></td>

            <td><?php echo $fetch->gpname; ?></td>

            <td><?php echo $fetch->villagename; ?></td>

            <td><?php echo $fetch->habitat; ?></td>

            <td><?php

               $wd = mysqli_query($con,"SELECT sub_bms FROM prj_sub_bms WHERE id = '$fetch->bms' ");

              $sub_bmsname = mysqli_fetch_object($wd);

              echo $sub_bmsname->sub_bms;

              ?></td>

            <td><?php echo $fetch->qty; ?></td>



             <td>

          <?php  $status = $fetch->status;?>

              <?php  if($status=='0'){?> 

              <span style="font-size:11px; color:red;">CANCEL</span>

              <?php }?>    

              <?php  

              if($status=='2'){



                echo '<span style="font-size:11px; color:red;">CLOSE</span>';

              }        

    

           ?>



          <?php 

           if($status=='1'){



              $workqry = mysqli_query($con,"SELECT *  FROM `prj_dpr_subwork` WHERE project_name = '$pro' AND sub_prj_id = '$sub_proj' AND sub_work = '$fetch->bms' AND vendor_name = '$vndr_id' AND `habitat`= '$fetch->habitat' and did='$fetch->did' and bid='$fetch->bid' and gid='$fetch->gid'and vid='$fetch->vid' and work_percent=100"); 



               $get_data = mysqli_num_rows($workqry); 



              if($get_data>0){



                echo '<span style="font-size:11px; color:red;">COMPLETED</span>';

              }else{



                echo '<span style="font-size:11px; color:green;">PROGRESS</span>';

              }



            }

          ?>





             </td>



          </tr>

          </tr>   

          <?php $i++; }?>

        </tbody>

                     



  </table>

</div>

</div>

 

<div class="tab-pane fade in" id="tab_default2">

<div class="col-md-12 table-responsive"> 

 

                <table class="table table-bordered" style="border: 3px double black;" id="table2excel">

              <thead style="background-color: #d9edf7;">

                <tr>

                  <th>SL. NO.</th>

                  <th>JO NO.</th>

                  <th>PROJ</th>

                  <th>SUB PROJ</th>

                  <th>DIST</th>

                  <th>BLOCK</th>

                  <th>GP</th>

                  <th>VILLAGE</th>

                  <th>HABITAT</th>

                  <th>BM</th>

                  <th>UNIT</th>

                  <th>STATUS</th>

                </tr>

              </thead>

              <tbody>



  <?php



      $vndr_id = $_POST['vnd_id'];



     $pct_id = $_POST['pct_id'];



    $spct_id = $_POST['spct_id'];



    $ftqry = mysqli_query($con,"SELECT x.*, y.`did`, y.`bid`, y.`gid`, y.`vid`, y.`habitat`, a.`distname`, b.`blockname`, c.`gpname`, d.`villagename`,z.bms,z.qty,e.project_name FROM prj_vendor_assign x, prj_vndr_all_assign y,prj_vndr_bms_assign z, prj_district a, prj_block b, prj_gpanchayat c, prj_village d,prj_order e WHERE x.project_id = e.id and x.`vendor_id`='$vndr_id' AND x.`unique_id`=y.`unique_id` AND z.`habitat`=y.`habitat`AND y.`did`=a.`id` AND y.`bid`=b.`id` AND y.`gid`=c.`id` AND y.`vid`=d.`id` AND x.status='2' AND e.project_name='$pct_id' AND x.spj_id='$spct_id'   GROUP BY y.habitat order by x.vendor_jo ");



    $i = 1;

    while ($fetch= mysqli_fetch_object($ftqry)) {



  ?>                      

        

          <tr>

            <td><?php echo $i; ?></td>

            <td><?php echo $fetch->vendor_jo ?></td>

            <td>

              <?php

                $pro = $fetch->project_name; 

              echo $projnm = getDtls($con,'pname','prj_project','id',$pro);    



              ?>



            </td>

            <td> 

            <?php 

              $sub_proj = $fetch->spj_id;

              $get_subname = mysqli_query($con,"select * FROM prj_subproject where id='$sub_proj'") or die($con);

              $get_subprj = mysqli_fetch_object($get_subname);

             echo $sub_name =  $get_subprj->spname;

             ?>   

            </td>

            <td><?php echo $fetch->distname; ?></td>

            <td><?php echo $fetch->blockname; ?></td>

            <td><?php echo $fetch->gpname; ?></td>

            <td><?php echo $fetch->villagename; ?></td>

            <td><?php echo $fetch->habitat; ?></td>

            <td>

              <?php 

               $wd = mysqli_query($con,"SELECT sub_bms FROM prj_sub_bms WHERE id = '$fetch->bms' ");

              $sub_bmsname = mysqli_fetch_object($wd);

              echo $sub_bmsname->sub_bms;

              ?>



            </td>

            <td><?php echo $fetch->qty; ?></td>



             <td>

          <?php  $status = $fetch->status;?>

              <?php  if($status=='0'){?> 

              <span style="font-size:11px; color:red;">CANCEL</span>

              <?php }?>    

              <?php  

              if($status=='2'){



                echo '<span style="font-size:11px; color:red;">CLOSE</span>';

              }        

    

           ?>



          <?php 

           if($status=='1'){



              $workqry = mysqli_query($con,"SELECT *  FROM `prj_dpr_subwork` WHERE project_name = '$pro' AND sub_prj_id = '$sub_proj' AND sub_work = '$fetch->bms' AND vendor_name = '$vndr_id' AND `habitat`= '$fetch->habitat' and did='$fetch->did' and bid='$fetch->bid' and gid='$fetch->gid'and vid='$fetch->vid' and work_percent=100"); 



               $get_data = mysqli_num_rows($workqry); 



              if($get_data>0){



                echo '<span style="font-size:11px; color:red;">COMPLETED</span>';

              }else{



                echo '<span style="font-size:11px; color:green;">PROGRESS</span>';

              }



            }

          ?>





             </td>



          </tr>

          </tr>   

          <?php $i++; }?>

        </tbody>

                     

                  

    



  </table>



 </div>

   </div>

  <?php } ?>

</div>



</div>

</div>



</div>

