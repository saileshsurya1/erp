<?php 
    require_once('../auth.php');
    require_once('../config.php'); 
    $sessionid = $_SESSION['ERP_SESS_ID']; 
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>CMC File Movement: Suryam Group</title>
          <!-- Bootstrap Core CSS -->
        <link href="../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../css/timeline.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
        <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
        <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet" />

        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>

        <!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>

        <!-- Data tables-->
        <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
        <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
        <script src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript" charset="utf8"></script>
        <script src="//cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" type="text/css" charset="utf8"></script>
        <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
        <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
        <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
        <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
        <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>

        <!-- Custom CSS -->
        <link href="../css/startmin.css" rel="stylesheet">
        <link rel="shortcut icon" href="../images/favicon.png" />

        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->

        <script>
            $(document).ready(function() { 
                startclock ();
            })
        </script>
    </head>

    <body>
        <div id="wrapper">

          <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
                <?php require_once('../header.php'); // include Header Portion ?>
                <?php require_once('../menu.php'); // include Menu Portion ?>
            </nav>

            <div id="page-wrapper">
                <section class="top-sec">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <h4 class="alert-success p-3 text-center">CMC File Movement List
                            </h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="home-content-top">
                                <div class="panel tabbed-panel panel-info">
                                    <div class="panel-heading clearfix">
                                        <div class=" pull-left">
                                            <ul class="nav nav-tabs p-3">
                                                <!-- <li class="active">
                                                    <a href="#tab-info-1" data-toggle="tab" aria-expanded="false"></a>
                                                </li> -->
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="panel-body p-1">
                                        <div class="tab-content">
                                            <div class="tab-pane fade active in" id="tab-info-1">
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-hover table-bordered" id="EI_approve_tbl">
                                                        <thead>
                                                            <tr>
                                                                <th>Sl. No.</th>
                                                                <th>Project</th>
                                                                <th>Sub Project</th>
                                                                <th>Invoice Date</th>
                                                                <th>Invoice No.</th>
                                                                <th>Bill Type</th>
                                                                <th>Schedule Date</th>
                                                                <th>Followuped On</th>
                                                                <th>Next Followup</th>
                                                                <th>Clear Date</th>
                                                                <th>Followup With</th>
                                                                <th>Remarks</th>
                                                                <th>Action</th>
                                                                <th>Aging</th>
                                                                <th>Closing Date</th>
                                                                <th>Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php 
                                                            $sql= "SELECT t.* FROM ( 
                                                                (SELECT x.*,y.EI_inv_no AS all_invno,y.EI_invoice_date AS inv_date,y.bill_type,p.pname,s.spname,col.cmcflowloc,z.mstr_type_value FROM `coll_cmc_bill_followup` x 
                                                                    INNER JOIN `coll_cmc_billprint_ei` y ON x.`bill_approve_id`=y.id
                                                                    LEFT JOIN `prj_project` p ON y.`project_id`=p.id
                                                                    LEFT JOIN `prj_subproject` s ON y.`sp_id`=s.id
                                                                    LEFT JOIN `coll_cmcflowloc` col ON x.`location`=col.id 
                                                                    LEFT JOIN `master_type_dtls` z ON (col.cmcflowloc=z.id AND z.parent_name='master-jccflowlocation')
                                                                     WHERE y.bill_type='EI')
                                                                UNION
                                                                (SELECT x.*,y.inv_no AS all_invno,y.invoice_date AS inv_date,y.bill_type,p.pname,s.spname,col.cmcflowloc,z.mstr_type_value FROM `coll_cmc_bill_followup` x 
                                                                INNER JOIN `coll_cmc_billprint` y ON `bill_approve_id`=y.id
                                                                LEFT JOIN `prj_project` p ON y.`project_id`=p.id
                                                                LEFT JOIN `prj_subproject` s ON y.`sp_id`=s.id
                                                                LEFT JOIN `coll_cmcflowloc` col ON x.`location`=col.id
                                                                LEFT JOIN `master_type_dtls` z ON (col.cmcflowloc=z.id AND z.parent_name='master-jccflowlocation') 
                                                                 WHERE y.bill_type='PI' )
                                                            ) AS t ";
                                                            $reslt = mysqli_query($con, $sql);
                                                            $i=1;
                                                            if($reslt->num_rows > 0){
                                                                while($fetch = mysqli_fetch_object($reslt)){
                                                                    $main_id = $fetch->id;
                                                                    $project_nm = $fetch->pname;
                                                                    $subproject_nm = $fetch->spname;
                                                                    $inv_date = date('d-m-Y',strtotime($fetch->inv_date));
                                                                    $all_invno = $fetch->all_invno;
                                                                    //- get location 
                                                                    $loction = $fetch->mstr_type_value;

                                                                    $folowup_on = date('d-m-Y',strtotime($fetch->tdate));
                                                                    
                                                                    $bill_type = $fetch->bill_type;
                                                                    $arrival_date = $fetch->arrival_date;
                                                                    $tdate = $fetch->tdate;

                                                                    $get_folowclr = mysqli_query($con, "SELECT * FROM `coll_cmc_bill_followup_clear` WHERE followup_id='$main_id' ");
                                                                    $num = mysqli_num_rows($get_folowclr);

                                                                    if($bill_type=="PI"){
                                                                        $pi_billprint_sql=mysqli_query($con,"SELECT * FROM coll_cmc_billprint WHERE inv_no='$all_invno' AND approve_status='7' AND followup_status='1'");
                                                                        if(mysqli_num_rows($pi_billprint_sql)>0){
                                                                          $pi_billprint_fetch=mysqli_fetch_object($pi_billprint_sql);
                                                                          $billprint_followup_status=$pi_billprint_fetch->followup_status;
                                                                          
                                                                          $closing_date=$pi_billprint_fetch->followup_comp_date;
                                                                          if($closing_date == 0000-00-00){
                                                                            $ei_billprint_sql=mysqli_query($con,"SELECT * FROM coll_cmc_billprint_ei WHERE PI_inv_no='$all_invno' AND ei_type='1' LIMIT 0,1");
                                                                            if(mysqli_num_rows($ei_billprint_dtl_sql)>0){
                                                                              $ei_billprint_fetch=mysqli_fetch_object($ei_billprint_sql);
                                                                              $closing_date_time=$ei_billprint_fetch->created_date;
                                                                              $closing_date = date('Y-m-d',strtotime($closing_date_time));
                                                                            }else{
                                                                              $closing_date="";
                                                                            }
                                                                          }else{
                                                                            $closing_date=$pi_billprint_fetch->followup_comp_date;
                                                                          }
                                                                        }else{
                                                                          $closing_date="";
                                                                        }
                                                                      }else{
                                                                        $ei_billprint_sql=mysqli_query($con,"SELECT * FROM prj_billprint_ei WHERE EI_inv_no='$all_invno' AND approve_status='7',AND followup_status='1'");
                                                                        if(mysqli_num_rows($ei_billprint_sql)>0){
                                                                          $ei_billprint_fetch=mysqli_fetch_object($ei_billprint_sql);
                                                                          $billprint_followup_status=$pi_billprint_fetch->followup_status;
                                                                          $closing_date=$pi_billprint_fetch->followup_comp_date;
                                                                        }else{
                                                                          $closing_date="";
                                                                        }
                                                                      }

                                                                    if($num>0){
                                                                        $ml = 0;

                                                                        while($ftch_folowclr = mysqli_fetch_object($get_folowclr)){
                                                                            $ml++;

                                                                            //- Schedule date and clear date 
                                                                            if($ml == 1){
                                                                                if($ftch_folowclr->clear_date==''){
                                                                                    $schedul_dt = '';
                                                                                    $clear_dt ='';
                                                                                    $cleardate ='';
                                                                                    $staus = 'No Clear';
                                                                                    $class_style = 'badgecancelled';
                                                                                    $colr = 'color:red;';
                                                                                }else{
                                                                                    //$schedul_dt = $ftch_folowclr->clear_date;
                                                                                    $schedul_dt = '';
                                                                                    $clear_dt = $ftch_folowclr->clear_date;
                                                                                    $cleardate = date('d-m-Y',strtotime($ftch_folowclr->clear_date));
                                                                                    $staus = 'Cleared';
                                                                                    $class_style = 'badgeapproved';
                                                                                    $colr = 'color:#419f0f;';
                                                                                } 
                                                                            }else{
                                                                                if($ftch_folowclr->clear_date==''){
                                                                                    $staus = 'No Clear';
                                                                                    $class_style = 'badgecancelled';
                                                                                    $colr = 'color:red;';
                                                                                    $schedul_dt = date('d-m-Y',strtotime($ftch_folowclr->followup_date));
                                                                                    $clear_dt ='';
                                                                                    $cleardate ='';
                                                                                }else{
                                                                                    $clear_dt ='';
                                                                                    $cleardate =date('d-m-Y',strtotime($ftch_folowclr->clear_date));
                                                                                    $schedul_dt = '';
                                                                                    $staus = 'Clear';
                                                                                    $class_style = 'badgecancelled';
                                                                                    $colr = 'color:#419f0f;';

                                                                                } 
                                                                            }
                                                                            //- next follow update
                                                                            if($ftch_folowclr->clear_date==''){
                                                                                $next_followup = date('d-m-Y',strtotime($fetch->next_followup));
                                                                            }else{
                                                                                $next_followup ='';
                                                                            }
                                                                            //-aging
                                                                            if(isset($clear_dt)){ 
                                                                                $datetime1 = date_create($arrival_date);
                                                                                $datetime2 = date_create($clear_dt);
                                                                                $interval = date_diff($datetime1, $datetime2);
                                                                                $aging = $interval->format('%a');
                                                                            }
                                                                            $remark = $ftch_folowclr->remark;
                                                                            $action_taken = $ftch_folowclr->action_taken;
                                                                           
                                                                                ?>
                                                                                <tr>
                                                                                    
                                                                                    <td <?php if($ml == 1){ ?> rowspan="<?php  echo $num;?>" <?php } else{
                                                                                            ?> style="display:none;" <?php

                                                                                        } ?>> <?php echo $i;?></td>
                                                                                    <td><?php echo $project_nm;?></td>
                                                                                    <td><?php echo $subproject_nm;?></td>
                                                                                    <td><?php echo $inv_date;?></td>
                                                                                    <td><?php echo $all_invno;?></td>
                                                                                    <td><?php echo $bill_type;?></td>
                                                                                    <td><?php echo $schedul_dt;?></td>
                                                                                    <td><?php echo $folowup_on;?></td>
                                                                                    <td><?php echo $next_followup;?></td>
                                                                                    <td><?php echo $cleardate;?></td>
                                                                                    <td><?php echo $loction;?></td>
                                                                                    <td><?php echo $remark;?></td>
                                                                                    <td><?php echo $action_taken;?></td>
                                                                                    <td><?php echo $aging;?></td>
                                                                                    <td><span class="<?php echo $class_style;?>" style="<?php echo $colr;?>"><?php echo $staus;?></span></td>
                                                                                    
                                                                                </tr>
                                                                                <?php
                                                                        }

                                                                        $i++;
                                                                    }else{
                                                                        $schedul_dt ='';
                                                                        $cleardate = '';
                                                                        //-aging 
                                                                        $datetime1 = date_create($arrival_date);
                                                                        $datetime2 = date_create($tdate);
                                                                        $interval = date_diff($datetime1, $datetime2);
                                                                        $aging = $interval->format('%a');
                                                                        $remark ='';
                                                                        $action_taken =''; 
                                                                        $staus = 'No Clear';
                                                                        $colr = 'color:red;';
                                                                        $class_style = 'badgecancelled';
                                                                        ?>
                                                                            <tr>
                                                                                <td><?php echo $i;?></td>
                                                                                <td><?php echo $project_nm;?></td>
                                                                                <td><?php echo $subproject_nm;?></td>
                                                                                <td><?php echo $inv_date;?></td>
                                                                                <td><?php echo $all_invno;?></td>
                                                                                <td><?php echo $bill_type;?></td>
                                                                                <td><?php echo $schedul_dt;?></td>
                                                                                <td><?php echo $folowup_on;?></td>
                                                                                <td><?php echo date('d-m-Y',strtotime($fetch->next_followup));?></td>
                                                                                <td><?php echo $cleardate;?></td>
                                                                                <td><?php echo $loction;?></td>
                                                                                <td><?php echo $remark;?></td>
                                                                                <td><?php echo $action_taken;?></td>
                                                                                <td><?php echo $aging;?></td>
                                                                                <td><span class="<?php echo $class_style;?>" style="<?php echo $colr;?>"><?php echo $staus;?></span></td>
                                                                            </tr>
                                                                            <?php
                                                                            $i++;
                                                                    }
                                                                    // echo $output;
                                                                }
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <!-- /#page-wrapper -->
            <?php require_once('../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

        
        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
        <script src="<?php echo SITE_URL;?>/basic/js/custom-menu.js"></script>

        <script type="text/javascript">
            $(document).ready(function(){
                $('#EI_approve_tbl').DataTable({
                    "pagingType": "simple_numbers",
                    "destroy": true,
                    "language": {
                        "paginate": {
                            "previous": "Previous",
                            "next": "Next"
                        }
                    },
                    dom: 'lBfrtip',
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
                    ],
                });
            });
        </script>

    </body>
</html>