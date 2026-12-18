<?php require_once('../../config.php'); ?>
<script>
    $(document).ready(function () {
      //Pagination numbers
      $('#dlrtbl').DataTable({
                dom: 'lBfrtip',
                scrollY: 300,
                scrollX: true,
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
            }
        ]
      });
    });
</script>
<?php if(isset($_POST['org']) && isset($_POST['type']) && $_POST['type']==1){
    $o_id  = $_POST['org'];
    $st = 1;
    if(isset($_POST['date1']) && $_POST['date1']!='' && isset($_POST['date2']) && $_POST['date2']!=''){
    $date1=$_POST['date1'];
    $date2=$_POST['date2'];
    $dtstmt="AND DATE(x.rent_start_dt) BETWEEN '$date1' AND '$date2'";
    }else{
    $dtstmt="AND 1=1";    
    }
    $sql_a="SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`status`='1' AND x.`ent_status`='1' AND x.`currenr_rent_status`='$st' AND x.`org_id`='$o_id' $dtstmt";
    $query = mysqli_query($con,$sql_a);
    
    
    ?>
<div class="col-lg-12">
<div class="panel panel-default">
    <div class="panel-heading" style="height: 40px;">
      <div class="row">
        <div class="col-lg-12">
        <span id="bttn" style="display:none; ">            
        <button type="button" class="btn btn-default btn-md active" style="margin-bottom: 5px;" id="ongoing" disabled>Ongoing</button>
        <button type="button"   class="btn btn-info btn-md" style="margin-bottom: 5px;" id="closed" onclick="return Details_close();">Closed</button>
        <input type="hidden" name="type1" id="type1" value="2">
        </span>
        <span style="float:right;">
        <?php
            if(isset($_POST['org'])){
            $orgnstn_id = $_POST['org'];
            }else{
            $orgnstn_id ="";  
            }
            
            if(isset($_POST['date1'])){
            $date1 = $_POST['date1'];
            }else{
            $date1 ="";  
            }
            if(isset($_POST['date2'])){
            $date2 = $_POST['date2'];
            }else{
            $date2 ="";  
            }
        ?>
        <form method="post" class="form-inline" action="downld_renw_rent_reprt.php?orgnstn_id=<?php echo $orgnstn_id;?>&date1=<?php echo $date1 ?>&date2=<?php echo $date2 ?>&type=1"> 
            <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
        </form>
        </span>
        <span style="float:right;">
        <form method="post" class="form-inline" action="downld_renw_rent_reprt_xlxs.php?orgnstn_id=<?php echo $orgnstn_id;?>&date1=<?php echo $date1 ?>&date2=<?php echo $date2 ?>&type=1">
            <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
        </form>
        
        </span>
        </div>
      
      </div>
    </div>
    <!-- /.panel-heading -->
    <div class="panel-body">
        <div class="table-responsive">
            <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                <thead>
                    <tr>
                        <th>Sl. No.</th>
                        <th>Rent Code</th>
                        <th>Owner</th>
                        <th>Organisation</th>
                        <th>Project</th>
                        <th>Sub Project</th>
                        <th>Amount</th>
                        <th>Start Dt.</th>
                        <th>End Dt.</th>
                        <!--  <th>Remaining</th> -->
                        <th>Operation</th>
                    </tr>
                </thead>
                <tbody id="new_bind" class="new_bind">
                    <?php
                        $i=1;
                        while($fetch=mysqli_fetch_object($query)){
                         ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetch->rent_code; ?></td>
                        <td><?php echo $fetch->companynm; ?></td>
                        <td><?php echo $fetch->organisation; ?></td>
                        <td><?php echo $fetch->pname; ?></td>
                        <td><?php echo $fetch->spname; ?></td>
                        <td><?php echo $fetch->sd_amount; ?></td>
                        <td><?php echo $fetch->rent_start_dt; ?></td>
                        <td><?php echo $fetch->rent_end_dt; ?></td>
                        <!--                                             <td >
                            <?php 
                                //                                               $date1 = $fetch->rent_start_dt;;
                                // $date2 = $fetch->rent_end_dt;
                                
                                // $diff = abs(strtotime($date2) - strtotime($date1));
                                
                                // $years = floor($diff / (365*60*60*24));
                                // $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
                                // $days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
                                
                                // if(!empty($years)){
                                
                                //   printf("%d years\n", $years);
                                // } if(!empty($months)){
                                
                                //     printf("%d months\n", $months);
                                // }
                                // if(!empty($days)){
                                
                                //     printf("%d days\n", $days);
                                // }
                                
                                ?>   </td> -->
                        <td nowrap="">
                            <a href="view_renw_dtls_report.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                            <!-- <a href="add_rent_renewal_report.php?id=<?php //echo $fetch->id; ?>&u_id=<?php //echo $fetch->unique_id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Renew</b></a> -->
                            <a href="mng_renw_rent_report.php?id=<?php echo $fetch->id; ?>"></a>
                            <button type="button" class="btn btn-danger btn-xs" style="font-weight: bold;" onclick="return confirm('Are you sure to close?');">Close</button>
                        </td>
                    </tr>
                    <?php $i++; } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
<?php }?>
<?php if(isset($_POST['org']) && isset($_POST['type']) && $_POST['type']==2){
    $o_id  = $_POST['org'];
    $st = 2;
    if(isset($_POST['date1']) && $_POST['date1']!='' && isset($_POST['date2']) && $_POST['date2']!=''){
    $date1=$_POST['date1'];
    $date2=$_POST['date2'];
    $dtstmt="AND DATE(x.rent_start_dt) BETWEEN '$date1' AND '$date2'";
    }else{
    $dtstmt="AND 1=1";    
    }
    $sql_a="SELECT x.*,y.`companynm`,z.`organisation`,a.`pname`,b.`spname`,c.`fullname` FROM `rent_entry_details` x,`prj_creditor` y,`prj_organisation` z,`prj_project` a,`prj_subproject` b,`mstr_emp` c WHERE x.`owner_id`=y.`id` AND x.`sp_id`=b.`id` AND x.`org_id`=z.`id` AND x.`prj_id`=a.`id` AND x.`created_by`=c.`id` AND x.`status`='1' AND x.`ent_status`='1' AND x.`currenr_rent_status`='$st' AND x.`org_id`='$o_id' $dtstmt";
    $query = mysqli_query($con,$sql_a);
    
    
    ?>
<div class="col-lg-12">
<div class="panel panel-default">
    <div class="panel-heading" style="height: 40px;">
      <div class="row">
        <div class="col-lg-12">
        <span id="bttn" style="display:none; ">            
        <button type="button" class="btn btn-info btn-md" style="margin-bottom: 5px;" id="ongoing" onclick="return Details_ongo();">Ongoing</button>
        <button type="button"   class="btn btn-default btn-md active" style="margin-bottom: 5px;" id="closed" disabled>Closed</button>
        <input type="hidden" name="type1" id="type1" value="1">
        </span>
        <span style="float:right;">
        <?php
            if(isset($_POST['org'])){
            $orgnstn_id = $_POST['org'];
            }else{
            $orgnstn_id ="";  
            }
            
            if(isset($_POST['date1'])){
            $date1 = $_POST['date1'];
            }else{
            $date1 ="";  
            }
            if(isset($_POST['date2'])){
            $date2 = $_POST['date2'];
            }else{
            $date2 ="";  
            }
        ?>
        <form method="post" class="form-inline" action="downld_renw_rent_reprt.php?orgnstn_id=<?php echo $orgnstn_id;?>&date1=<?php echo $date1 ?>&date2=<?php echo $date2 ?>&type=2"> 
            <input type="submit" style="margin-left: 10px;" name="smtdown_treport" value="PDF" class="btn btn-warning btn-xs pull-right" style="font-weight: bold;">
        </form>
        </span>
        <span style="float:right;">
        <form method="post" class="form-inline" action="downld_renw_rent_reprt_xlxs.php?orgnstn_id=<?php echo $orgnstn_id;?>&date1=<?php echo $date1 ?>&date2=<?php echo $date2 ?>&type=2">
            <input type="submit" name="smtdown_treport" value="EXCEL" class="btn btn-success btn-xs pull-right" style="font-weight: bold;">
        </form>
        
        </span>
        </div>
      
      </div>
    </div>
    <!-- /.panel-heading -->
    <div class="panel-body">
        <div class="table-responsive">
            <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">
                <thead>
                    <tr>
                        <th>Sl. No.</th>
                        <th>Rent Code</th>
                        <th>Owner</th>
                        <th>Organisation</th>
                        <th>Project</th>
                        <th>Sub Project</th>
                        <th>Amount</th>
                        <th>Start Dt.</th>
                        <th>End Dt.</th>
                        <!--  <th>Remaining</th> -->
                        <th>Operation</th>
                    </tr>
                </thead>
                <tbody id="new_bind" class="new_bind">
                    <?php
                        $i=1;
                        while($fetch=mysqli_fetch_object($query)){
                         ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $fetch->rent_code; ?></td>
                        <td><?php echo $fetch->companynm; ?></td>
                        <td><?php echo $fetch->organisation; ?></td>
                        <td><?php echo $fetch->pname; ?></td>
                        <td><?php echo $fetch->spname; ?></td>
                        <td><?php echo $fetch->sd_amount; ?></td>
                        <td><?php echo $fetch->rent_start_dt; ?></td>
                        <td><?php echo $fetch->rent_end_dt; ?></td>
                        <td nowrap="">
                           <a href="view_renw_dtls_report.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                           <!-- <a href="add_rent_renewal_report.php?id=<?php //echo $fetch->id; ?>&u_id=<?php //echo $fetch->unique_id; ?>" style="text-decoration:none;" class="btn btn-success btn-xs"><b>Renew</b></a> -->
                          <!--  <a href="mng_renw_rent_report.php?id=<?php //echo $fetch->id; ?>">
                           <button type="button" class="btn btn-danger btn-xs" style="font-weight: bold;" onclick="return confirm('Are you sure to close?');">Close</button></a>  -->
                        </td>
                    </tr>
                    <?php $i++; } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
<?php }?>