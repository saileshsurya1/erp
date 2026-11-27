<?php 
  require_once('../../auth.php');
  require_once('../../config.php');
  //error_reporting(0); 
?>
<?php include_once('../../workflownotif.php');  // Workflow Notification ?>
<?php
if(isset($_GET['unique'])) // Delete query
{

  $unique = $_GET['unique'];
  $emp_id = $_SESSION['ERP_SESS_ID'];
  $mode_wise = $_GET['mode_wise']; 
  // $weekdate = $_GET['weekdate'];
  // $last_dur = $_GET['last_dur'];
  // $scedule_date = $_GET['schedule_date'];
  // // $current_scedule = $_GET['current_scedule'];
  // // $current_scedule = $_GET['current_scedule'];
  // // $weekdays= new DateTime($current_scedule);
  // // $weekdays->modify('+1day');
  // // $current_scedule = $weekdays->format('Y-m-d');
  // // $completed_dates = $_GET['time_comp'];

  // // $comp_date = explode(" ",$completed_dates);
  // // $first_date = array_values($comp_date)[0];
  $result = mysqli_query($con,"SELECT x.*,x.id as xid,y.*,y.id as yid,z.*,w.* FROM prj_project x,prj_subproject y,resco_prjdetails z,resco_assignment w WHERE x.id = y.pid AND z.prj_id = x.id AND z.subprj_id = y.id AND z.unique = w.unique_id AND w.cleaning_person_assigned = '$emp_id' AND x.status='1' AND z.status = '1'AND y.status='1' AND w.unique_id='$unique' ");
  
  
  if(isset($_POST['unitsbmt']))
  {
    // $unique = date('ymdhis');
    $date = $_POST['Date'];
    $material = $_POST['material'];
    $qty = $_POST['qty'];
    $today = date('Y-m-d h:i:s');
    $comp_qty = mysqli_real_escape_string($con,$_POST['comp_qty']);
    $totl_sum_qty = mysqli_real_escape_string($con,$_POST['totl_sum_qty']);
    $notes = mysqli_real_escape_string($con,$_POST['notes']);
    $total = count($_FILES['photo']['name']);
    for( $x=0 ; $x < $total ; $x++ )
    {
      $fname8 = pathinfo($_FILES['photo']['name'][$x], PATHINFO_FILENAME);
      $exn8 = pathinfo($_FILES['photo']['name'][$x], PATHINFO_EXTENSION); // Returns extention without Filename   jpg
      if($_FILES['photo']['name'][$x]=='') // Returns Filename without extention  a)
      { 
        $docs8 =  '';
      }
      else
      {
        $docs8 = $fname8.'-'.time().'.'.$exn8;
      }
      move_uploaded_file($_FILES["photo"]["tmp_name"][$x], 'imageall/cleaningdata/'.$docs8);
      // $target = "cleaningdata/";
      // $target = $target . $docs8;
      // $pic=($_FILES['photo']['name'][$x]);
      // if(move_uploaded_file($_FILES['photo']['tmp_name'][$x], $target)) {
      //     //Tells you if its all ok
      //     echo "The file ". basename( $_FILES['photo']['name'][$x]). " has been uploaded, and your information has been added to the directory";
      // } else {
      //     //Gives and error if its not
      //     echo "Sorry, there was a problem uploading your file.";
      // }
    
      $filepath[]= $docs8;
    }
    // print_r($filepath);
    $file_name = implode(",",$filepath);

    $followup = mysqli_query($con,"INSERT INTO `resco_cleaning_followup`(`unique_id`,`follow_date`,`material`,`qty`,`comp_qty`,`totl_sum_qty`,`notes`,`attach_photo`,`status`,`current_date`) VALUES ('$unique','$date','$material','$qty','$comp_qty','$totl_sum_qty','$notes','$file_name','1','$today')");
    $last_id = mysqli_insert_id($con);

    if($followup)
    {
      $msg="Followup Is Success";  ?>
        <script type="text/javascript">
          setTimeout(function(){location.href="cleaning_followup.php?msg=<?php echo $msg; ?>&unique=<?php echo $unique; ?>"} , 100);
        </script>
    <?php
    }
    else {
      $msgel="Unsuccessfull In Update...Retry Again";
    }
    $ftch_dtls=mysqli_fetch_object($result);
    $prj_name=$ftch_dtls->pname;
    $sub_prj=$ftch_dtls->spname;
    $created_by_id = $ftch_dtls->created_by_id;

    $get_mat = mysqli_query($con, "SELECT * FROM `resco_prj_material` WHERE `id`='$material' ");
    $ftch_mat = mysqli_fetch_object($get_mat);
    $material = $ftch_mat->material;
    $cpty_in = $ftch_mat->cpty_in;
    //**************notification cleaning***************//
    $getmstrdata = mysqli_query($con,"SELECT y.id as empID, y.fullname as name , x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id = 0 AND x.emp_name = y.id  AND y.id = '$emp_id' AND y.status='1' UNION (SELECT y.id as empID, x.emp_name as name ,x.dept_head FROM hr_employee_service_register x, mstr_emp y WHERE x.ref_id <> 0 AND y.id = '$emp_id'AND y.mstr_ref_id = x.ref_id AND y.status='1')");
    $fetchsql=mysqli_fetch_object($getmstrdata);
    $dept_head=$fetchsql->dept_head;
    $amount = "";
    $apprv_id = "$created_by_id,$dept_head";
    $created_id= $_SESSION['ERP_SESS_ID'];
    $msg = " Schedule of cleaning of  ".  $material ." " . $cpty_in . " Power Plant Under ". $prj_name ."Project, " .$sub_prj. " Sub-Project Complete Quantity ". $comp_qty ." has Successfully Cleaned by Mr. ".$_SESSION['ERP_SESS_FULLNAME'] ." On Date ".$date ;
    // $last_id = mysqli_insert_id($con);
    // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
    $page_url = "resco/resco_panel/cleaning_followup.php?unique=$unique";
    sendWfnotification($con,$msg,$last_id,"Cleaning Followup","",$amount,$apprv_id,$page_url,$created_id);
  }

  ?>


<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Cleaning Followup Assignment : Suryam Group</title>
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
            // "scrollY":"350px",
            // "scrollCollapse": true,
            "bDestroy": true
          });
        });
      </script>
      <!-- <script>
      /*Ajax Pagination*/
      $(document).ready(function(){

      $('.testj').click(function(pg)
      {
      pg.preventDefault();
      var get_value = $(this).attr('href').split('=');

      var gtv = get_value[1]; 

      //datas = 'page=' + gtv;
      //alert(datas);

      var first_date = $("#first_date").val();
      var last_date = $("#next_date").val();


      $.ajax({
      type: 'POST',
      url: 'cleaning_followup.php',
      data: {page:gtv,first_date:first_date,last_date:year},
      success:function(results1){
      //alert(results1);
      $('#vn1').html(results1);

      }

      });

      return false;
      });

      });
      </script> -->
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
              <h4 class="page-header">Material Cleanup Status</h4>
              <span>
                <button onClick='javascript:location.href="cleaning_scedule_my.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;">Back to List</button>
              </span>
            </div>
            <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->
          <div class="row">
            <!-- Body Starts Here -->  
            <h1><?php //echo print_r($first_date);?></h1>  
            <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
            <div class="col-lg-12">
              <div class="col-lg-9">
                <div class="col-lg-12">
                  <div class="panel panel-default" >
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                      <div class="table-responsive">
                        <table class="table table-striped" id="maintain_table">
                          <thead> 
                            <tr> 
                              <!--  <th>Slno</th> -->
                              <th>Period</th>
                              <th> Date</th>
                              <th>Material</th>
                              <th>QTY</th>
                              <th>COMP QTY</th>
                              <th>PEND QTY</th> 
                              <th>NOTES</th>
                              <th>Photos</th>
                            </tr> 
                          </thead> 
                          <tbody >
                            <?php 
                            while($fetch_prj=mysqli_fetch_object($result))
                            {
                              $accept_date = mysqli_query($con,"SELECT created_on FROM `resco_accept` WHERE unique_id = '$fetch_prj->unique' AND status='1'");
                              $fetch_date = mysqli_fetch_object($accept_date);
                              if(mysqli_num_rows($accept_date)>0)
                              {
                                $last_date = $fetch_date->created_on; 
                              }
                              $value_period = mysqli_query($con,"SELECT * FROM prj_valuation WHERE `project_id`='$fetch_prj->xid' AND `subprj_id` = '$fetch_prj->yid'");
                              if(mysqli_num_rows($value_period)>0)
                              {
                               
                                $fetch_mode = mysqli_fetch_object($period);
                                $duration = $fetch_mode->main_time;
                              }
                              else
                              {

                                $period = mysqli_query($con,"SELECT * FROM resco_valuation_add WHERE `project_id`='$fetch_prj->xid' AND `subproject_id` = '$fetch_prj->yid'");
                                $mode_data= mysqli_query($con,"SELECT x.mode_cleaning FROM resco_assign_archive x,resco_prjdetails y WHERE x.unique_id = y.unique AND y.prj_id = $fetch_prj->xid AND y.subprj_id = $fetch_prj->yid AND y.unit ='$fetch_prj->unit'");
                             
                                if(mysqli_num_rows($period)>0)
                                {
                                  if(mysqli_num_rows($mode_data)>0)
                                  {
                                    
                                    $fetch_mode = mysqli_fetch_object($period);
                                    $duration = $fetch_mode->resco_per;
                                    //  while($data_mode = mysqli_fetch_object($mode_data))
                                    // {
                                    //     $arr_mode[]=$data_mode->mode_cleaning;

                                    //  }
                                    $cleaning_date = mysqli_query($con,"SELECT x.* FROM resco_assignment x,resco_prjdetails y WHERE x.unique_id = y.unique AND y.prj_id = '$fetch_prj->xid' AND y.subprj_id = '$fetch_prj->yid' AND y.unit = '$fetch_prj->unit' ORDER BY x.id ASC  ");
                                    if(mysqli_num_rows($cleaning_date)>0)
                                    {
                                      $fetch_cleaningmonth = mysqli_fetch_object($cleaning_date);
                                      //$weekdate = $fetch_cleaningmonth->mode_update;
                                        $over_date = $fetch_cleaningmonth->mode_update;

                                        if($over_date != '')
                                      {
                                        $comp_date_cleaning = explode(" ", $over_date);
                                        // print_r($comp_date_cleaning);
                                        $weekdate = end($comp_date_cleaning);
                                      }
                                      else
                                      {
                                        $comp_date_cleaning = array();
                                        $weekdate = $fetch_cleaningmonth->cleaning_month;
                                      }
                                      $mode = $fetch_cleaningmonth->mode_cleaning;
                                      if(mysqli_num_rows($accept_date)>0)
                                      {
                                        if($last_date != '')
                                        {
                           
                                          $date = new DateTime($last_date);
                                          $date->modify('+'.$duration.'Year');
                                          $last_dur = $date->format('Y-m-d');
                                          // $weekdate = $fetch_prj->initial_month;
                                          $today_date = date('Y-m-d');
                                        }
                                        // echo $mode;
                                        // $i=1;
                                        //$weekdate = $up_data->cleaning_month;
                                        ////////////manual date//////////
                                        if($mode == 'Manually')
                                        {
                                          //echo "string";
                                          $startDate = $weekdate;

                                          $endDate = $last_dur;

                                          $diff = date_diff(date_create($startDate),date_create($endDate));
                                           $s = $diff->format("%R%a");

                                          //exit;
                                          for(; $s > 0;){
                                            
                                            $startDate =  date('Y-m-d', strtotime($startDate. ' +'.$fetch_cleaningmonth->duratn.' days'));
                                            $dayName =date("l", strtotime($startDate));
                                           
                                            if( $dayName!= "Sunday"){
                                              //echo $startDate;
                                              //echo $dayName; 
                                              //echo '<br>';
                                              $arr_date[]=$startDate;
                                              $weekdate = $startDate;
                                            }
                                            else{
                                              $weekdate = 0;
                                            }

                                            $diff = date_diff(date_create($startDate),date_create($endDate));
                                            $s = $diff->format("%R%a");
                                            $today_date = date('Y-m-d');
                                          }
                                        }
                                        else
                                        {
                                          while ($weekdate <= $last_dur) 
                                          {
                                            if( $mode == 'Daily')
                                            {
                                              $weekdays= new DateTime($weekdate);
                                              $weekdays->modify('+1day');
                                              $next_day = $weekdays->format('Y-m-d');
                                              $arr_date[]=$next_day;
                                              $weekdate = $next_day;
                                              // echo "1";
                                            }
                                            else if($mode == 'Weekly')
                                            {
                                              $weekdays= new DateTime($weekdate);
                                              $weekdays->modify('+7day');
                                              $next_day = $weekdays->format('Y-m-d');
                                              $arr_date[]=$next_day;
                                              $weekdate = $next_day;
                                            }
                                            else if($mode == 'fortnight')
                                            {
                                              $weekdays= new DateTime($weekdate);
                                              $weekdays->modify('+15day');
                                              $next_day = $weekdays->format('Y-m-d');
                                              $arr_date[]=$next_day;
                                              $weekdate = $next_day;
                                            }
                                            else if($mode == 'Monthly')
                                            {
                                              $weekdays= new DateTime($weekdate);
                                              $weekdays->modify('+1month');
                                              $next_day = $weekdays->format('Y-m-d');
                                              $arr_date[]=$next_day;
                                              $weekdate = $next_day;
                                                
                                            }
                                            else if($mode == 'Quaterly')
                                            {
                                              $weekdays= new DateTime($weekdate);
                                              $weekdays->modify('+3month');
                                              $next_day = $weekdays->format('Y-m-d');
                                              $arr_date[]=$next_day;
                                              $weekdate = $next_day;
                                                 
                                            }
                                            else if($mode == 'Half Yearly')
                                            {
                                              $weekdays= new DateTime($weekdate);
                                              $weekdays->modify('+6month');
                                              $next_day = $weekdays->format('Y-m-d');
                                              $arr_date[]=$next_day;
                                              $weekdate = $next_day;
                                               
                                            }
                                            else if($mode== 'Yearly')
                                            {
                                              $weekdays= new DateTime($weekdate);
                                              $weekdays->modify('+12month');
                                              $next_day = $weekdays->format('Y-m-d');
                                              $arr_date[]=$next_day;
                                              $weekdate = $next_day;
                                              // echo "6";
                                            }
                                            else{
                                              $weekdate = 0;
                                            }
                                            $today_date = date('Y-m-d');
                                          }
                                        }
                                        
                                        if (isset($comp_arr)) 
                                        {
                                          unset($comp_arr);
                                        }
                                        foreach ($arr_date as $scedule_comp) 
                                        {
                                          if( $scedule_comp < $today_date)
                                          {
                                            // ${"arr" . $mode} = $scedule_comp;
                                            //$comp_arr[] = $scedule_comp; 
                                            $comp_date_cleaning[]=$scedule_comp;
                                          }
                                          else if($scedule_comp >= $today_date)
                                          {
                                            $scedule_arr[] = $scedule_comp;
                                          }
                                        }
                                        //print_r($already_comp);
                                        //echo count($comp_date_cleaning);
                                        $periodnot_complt =count($comp_date_cleaning);
                                        $current_scedule1= end($comp_date_cleaning);
                                        $complete_date = implode(" ",$comp_date_cleaning);

                                      }
                                    }
                                  }
                                }
                                else
                                {
                                  echo "<p style='color:red;'>Project Maintainance Completion Period is Not Added</p>";
                                }
                              }
                            }
                            // $weekdays= new DateTime($current_scedule1);
                            // $weekdays->modify('+1day');
                            // $current_scedule = $weekdays->format('Y-m-d');
                            $comp_date = explode(" ",$complete_date);
                            //print_r($comp_date);                           
                            $first_date = array_values($comp_date)[0];
                            if(mysqli_num_rows($accept_date)>0)
                            {
                              if(mysqli_num_rows($period)>0)
                              {
                                if(mysqli_num_rows($mode_data)>0)
                                {
                                  $scedule_date = array_values($scedule_arr)[0];
                                  if($current_scedule1!='')
                                  {
                                    $weekdays= new DateTime($current_scedule1);
                                    $weekdays->modify('+1day');
                                    $current_scedule = $weekdays->format('Y-m-d');
                                    $comp_date = explode(" ",$complete_date);
                                    $current_scedule;
                                  }
                                  else{
                                    $current_scedule = $scedule_date;
                                  }

                                }
                              }
                              else{
                                echo "";
                              }
                            }

                            ?>
                            <?php
                            $arr_color = array("#FFFFFF","#F5F5F5");
                            $color_length = sizeof($arr_color); //2
                            $total= sizeof($comp_date);//2
                            //print_r($comp_date);
                            $x=0;

                            for($a=0; $a < $total; $a++)
                            { 
                              $compqty=0;  
                              if($x == 2)
                              {
                                $x=0;
                              }
                              $first_date = array_values($comp_date)[$a];
                              //echo $first_date;
                              $weekdays= new DateTime($first_date);
                              $weekdays->modify('+1day');
                              $first_date = $weekdays->format('Y-m-d');
                              if(($a + 1) == $total)
                              {
                                $next_date = $scedule_date;
                              }
                              else{
                                $next_date = array_values($comp_date)[$a+1];
                              }
                              //print_r($result);
                              // $result = mysqli_query($con,"SELECT * FROM `resco_cleaning_followup` WHERE `follow_date` BETWEEN '$first_date' AND '$next_date' AND status ='1' AND `unique_id` = '$unique' ORDER BY id DESC");
                              $result = mysqli_query($con,"SELECT * FROM `resco_cleaning_followup` WHERE ((`follow_date` BETWEEN '$first_date' AND '$next_date') OR (`follow_date` BETWEEN '$next_date' AND '$first_date')) AND status ='1' AND `unique_id` = '$unique'");
                              
                              $value = mysqli_num_rows($result);       
                              //$total_results = mysqli_num_rows($result);
                              $i=1;
                              //echo $comp_date[0];

                              while($fetch=mysqli_fetch_object($result))
                              { 
                                //echo "x value" .$x;
                                ?>
                               
                                <tr style="background-color: <?php echo $arr_color[$x];?>">
                                  <!-- <td><?php echo $i;?></td> -->
                                  <td <?php if($i == 1){ ?> rowspan="<?php  echo $value;?>" <?php } else{
                                  ?> style="display:none;" <?php } ?> > <?php echo $first_date." to ".$next_date;?>
                                    
                                  </td>
                                  <td> <?php echo $fetch->follow_date;?> </td> 
                                  <td>
                                    <?php
                                    $material = mysqli_query($con,"SELECT * FROM `resco_prj_material` WHERE `id`='$fetch->material'");
                                    $material_details = mysqli_fetch_object($material);
                                    echo $material_details->material ;
                                    ?>
                                  </td>
                                  <td>
                                    <?php
                                    //echo round($total_qty = $fetch->qty, 2) .' Kw'; 
                                    if($material_details->cpty_in !='')
                                    {
                                      $cpty = $material_details->cpty_in ;
                                    }
                                    else
                                    {
                                      $cpty = '';
                                    }
                                    echo round($total_qty = $fetch->qty, 2) .' '.$cpty;
                                    
                                    ?> 
                                  </td>
                                  <td>
                                    <?php 
                                    // if($i==1){
                                    //   $material2=$fetch->material;
                                    // } 
                                    // if($fetch->material!=$material2)
                                    // {
                                    //   $material2=$fetch->material;
                                    //   $compqty=0;
                                    // }
                                    // $compqty += $fetch->comp_qty; 
                                    // echo $compqty .' Kw';
                                    // echo $sum_qty = $fetch->comp_qty+$fetch->totl_sum_qty .' Kw';
                                    echo $sum_qty = $fetch->comp_qty+$fetch->totl_sum_qty .' '.$cpty;
                                    ?>
                                  </td>

                                  <td>
                                    <?php 
                                    //echo $total_qty-$sum_qty .' Kw'; 
                                    //echo $total_qty-$compqty .' Kw';
                                    echo $total_qty-$sum_qty .' '.$cpty;
                                    ?>
                                  </td>
                                  <td><?php echo $fetch->notes;?> </td>
                                  <td>
                                    <?php
                                    $data = $fetch->attach_photo;
                                    $photo_arr =  explode(",",$data);
                                    ?>
                                    <ul> 
                                    <?php
                                    if (!empty($photo_arr))
                                    { 
                                      foreach ($photo_arr as $document)
                                      {
                                      ?>
                                        <li>
                                          <!-- <a href="cleaningdata/<?php //echo $document; ?>" target="_blank"><?php //echo $document; ?></a> -->
                                          <a href="download_anyimg.php?unique_id=<?php echo $fetch->unique_id;?>&&download_fil_id=imageall/cleaningdata/<?php echo $document; ?>"><?php echo $document;?></a>
                                        </li>
                                      <?php
                                      }
                                    }
                                    else{
                                    echo  "<li><b>No Updates Available</b></li>";
                                    }
                                    ?>
                                    </ul> 
                                  </td>
                                </tr>
                              <?php
                              //echo $material2;
                              /* if($fetch->material!=$material2)
                                {
                                  $compqty=0;
                                }*/
                              $i++; 
                              }
                              $x++;
                              unset($qty_arr);  
                              //}
                            }
                            // if($total_results != 0)
                            // {
                            ?>
                          </tbody>
                        </table>
                      </div>
                      <!-- /.table-responsive -->
                    </div>
                    <!-- /.panel-body -->
                  </div>
                </div>
              </div>
              <!-- /.panel -->
              <div class="col-lg-3" >
                <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                  <div class="col-lg-12" style="margin-top: 20px;">
                    <h4 class="page-header">Cleaning Entry</h4>
                    <?php if(isset($_GET['msg'])) { 
                      $msg = $_GET['msg']; 
                      echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <?php if(isset($msgel)) { echo "<i style=color:#D71313;>".$msgel."</i>"; } ?> 
                  </div>
                  <div class="col-lg-6" >
                    <div class="form-group">
                      <label for="Date">Date:</label>
                      <input type="text" name="Date" id="Date" class="form-control"value="<?php echo date('Y-m-d');?>" readonly>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="material">Material:</label>
                      <select name="material" id="material" class="form-control">
                        <option value="">--SELECT--</option>
                        <?php
                        $mat_list = mysqli_query($con,"SELECT * FROM `resco_prj_material` WHERE `unique`='$unique'");
                        //echo "SELECT * FROM `resco_prj_material` WHERE `unique`='$unique'";
                        while($fetch_material = mysqli_fetch_object($mat_list))
                        {
                        ?>
                          <option value="<?php echo $fetch_material->id; ?>"><?php echo $fetch_material->material;?></option>
                        <?php
                        }
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <input type="hidden" name="current_scedule" id="current_scedule1" value="<?php echo $current_scedule;?>">
                      <input type="hidden" name="next_scedule" id="next_scedule1" value="<?php echo $scedule_date;?>">
                      <!-- <input type="text" name="current_scedule" id="current_scedule1" value="<?php echo $scedule_date;?>">
                      <input type="text" name="next_scedule" id="next_scedule1" value="<?php echo $current_scedule;?>"> -->
                      <input type="hidden" name="u_id" id="u_id" value="<?php echo $unique;?>">

                      <label for="qty">Total CPTY:</label>
                      <input type="text" name="qty" id="qty" class="form-control" readonly>
                    </div>
                  </div>

                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="comp_qty">Complete CPTY:</label>
                      <input type="text" name="comp_qty" id="comp_qty" class="form-control"  autocomplete="off" onkeypress="return validateNumber(event);">
                    </div>
                    <input type="hidden" name="totl_sum_qty" id="totl_sum_qty" class="form-control">
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="pend_qty">Pending CPTY:</label>
                      <input type="text" name="pend_qty" id="pend_qty" class="form-control" readonly>
                      <input type="hidden" name="pending_qty" id="pending_qty" class="form-control">
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label for="notes">Notes:</label>
                      <textarea id="notes" name="notes" rows="2" class="form-control" ></textarea>
                    </div>
                  </div>
                  <div class="col-lg-12">
                    <div class="form-group">
                      <label for="photo">Photo:</label>
                      <input type="file" name="photo[]" id="photo" class="form-control other" autocomplete="off" multiple>
                    </div>
                  </div>
                  <div class="col-lg-12">
                    <?php 
                    // echo $current_scedule;
                    $today = date("Y-m-d");
                    if($scedule_date > $today && $mode_wise=='Manually')
                    {
                      ?>
                      <button class="btn btn-success" onclick="return confirm('Your Schedule Date-<?php echo $scedule_date;?>');" style="float: right; margin-right: 20px;margin-bottom: 20px;">SUBMIT</button>
                      <?php
                    }
                    //if($scedule_date > $today)
                    else
                    {
                      ?>
                       <input type="submit" name="unitsbmt"  id="unitsbmt" value="SUBMIT"   class="btn btn-success mr-2" style="float: right; margin-right: 20px;margin-bottom: 20px;" >
                      
                      <?php
                    }
                    ?>
                      
                  </div>
                </form>
              </div>
            </div>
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
      <script>
        $(document).ready(function(){
          $("#material").change(function(){
            var material = $("#material").val();
            var unique = $("#u_id").val();
            // var current_date = $("#current_scedule").val();
            // var next_date = $("#next_scedule").val();
            var current_date = $("#current_scedule1").val();
            var next_date = $("#next_scedule1").val();
            if(material != '')
            {
              $.ajax({
                url:"material_qty.php",
                data:{m_id:material},
                type:'POST',
                success:function(data) {
                  var sd = $.trim(data);
                  $("#qty").val(sd);
                }
              });
              $.ajax({
                url:"material_qty.php",
                data:{l_mat:material,u_id:unique,c_d:current_date,n_d:next_date },
                type:'POST',
                success:function(data) {
                  var sd = $.trim(data);
                  $("#pend_qty").val(sd);
                  $("#pending_qty").val(sd);
                  if(sd == '0')
                  {
                    $("#unitsbmt").hide();
                  }
                  if(sd != '0')
                  {
                    $("#unitsbmt").show();
                  }
                }
              });
            }
            else{
              $("#qty").val('');
              $("#pend_qty").val('');
              $("#comp_qty").val('');
              $("#notes").val('');
               $("#unitsbmt").show();
            }
          });
        });
      </script>
      <script type="text/javascript">
          // function get_calutn_quntity(){
          //   //alert('hii');
          //   var qty =parseFloat($("#qty").val());
          //   //alert(qty);
          //   var comp_qty = parseFloat($("#comp_qty").val());
          //   // alert(comp_qty);
          //   var comp_qty1 = $("#comp_qty").val();
          //   //alert(comp_qty1);
          //   var total_pend = parseFloat($("#pend_qty").val());
          //   var total_pend1 = parseFloat($("#pending_qty").val()); 
          //   //alert(total_pend1);
          //   var zt = total_pend - comp_qty;
          //   //alert(zt);
          //   $("#pend_qty").val(zt);
          //   //alert(comp_qty);
          //   if(comp_qty1 == '')
          //   {
          //     //alert(total_pend1);
          //     //("#pend_qty").val(total_pend1);
          //     $("#comp_qty").val('');
          //     $("#pend_qty").val('');
          //   }
          //   if(comp_qty > total_pend)
          //   {
          //     //$("#comp_qty").val(0);
          //     $("#comp_qty").val('0');
          //     alert("Complete Quantity shound not be more than Pending Quantity");
          //     //var comp_qty = $("#comp_qty").val();
          //     $("#pend_qty").val(total_pend);
          //   }else{
          //     var pend = total_pend1-comp_qty1;
          //     $("#pend_qty").val(pend);
          //   }
          // } 

          $(document).ready(function()
          {
            function updatePrice()
            {
              var qty =parseFloat($("#qty").val());
              var comp_qty = $("#comp_qty").val();
              var total_pend = $("#pend_qty").val();
              var total_pend1 = $("#pending_qty").val(); //hidden field

              let rem_pend_qty =  parseFloat(total_pend1) - parseFloat(comp_qty);
              if(comp_qty == '')
              {
                $("#pend_qty").val(total_pend1);
              }
              if ( parseFloat(comp_qty) >  parseFloat(total_pend1) )
              {
                alert("Complete Quantity shound not be more than Pending Quantity");
                $("#comp_qty").val(0);
                $("#pend_qty").val(total_pend1);
              }
              else
              {
                $("#pend_qty").val(rem_pend_qty.toFixed(2));
              }
            }
            $(document).on("change, keyup", "#comp_qty", updatePrice);
            // $(document).on("change, blur", "#comp_qty", updatePrice);
          });
      </script>
      <script>
        $(document).ready(function(){
          $("#unitsbmt").click(function(){
            var material = $("#material").val();

            var qty =parseFloat($("#qty").val());
            var comp_qty = $("#comp_qty").val();
            var total_pend =$("#pend_qty").val();
            var notes = $("#notes").val();
            var photo = $("#photo").val();
            if(material == '') 
            {
              $('#material').css("border","2px solid #ec1313");
              alert("Please provide material required");
              $('#material').focus();
              return false;
            }
            if( qty == ''){
              $('#material').css("border","1px solid #D3D3D3");
              $('#qty').css("border","2px solid #ec1313");
              alert("Please provide toal quantity of material");
              $('#qty').focus() ;
              return false;
            }
            if( comp_qty == ''){
              $('#qty').css("border","1px solid #D3D3D3");
              $('#comp_qty').css("border","2px solid #ec1313");
              alert("Please provide quantity completed");
              $('#comp_qty').focus() ;
              return false;
            }
            // if(comp_qty > total_pend)
            // {
            //    $('#qty').css("border","1px solid #D3D3D3");
            // $('#comp_qty').css("border","2px solid #ec1313");
            // alert("Please provide a valid quantity completed");
            // $('#comp_qty').focus() ;
            // return false;
            // }
            if(notes == '')
            {
              $('#comp_qty').css("border","1px solid #D3D3D3");
              $('#notes').css("border","2px solid #ec1313");
              alert("Please provide the notes");
              $('#notes').focus() ;
              return false;
            }
            if(photo == '')
            {
              $('#notes').css("border","1px solid #D3D3D3");
              $('#photo').css("border","2px solid #ec1313");
              alert("Please attach photo proofs");
              $('#photo').focus() ;
              return false;
            }
            else {
              return true;
            }

          });
        });
      </script>
      <script type="text/javascript">
        function validateNumber(event) {
          var key = window.event ? event.keyCode : event.which;
          if (event.keyCode === 8 || event.keyCode === 46) {
              return true;
          } else if ( key < 48 || key > 57 ) {
              return false;
          } else {
              return true;
          }
        };
      </script>
      <script>
        $(document).ready(function(){
          $("#material").change(function(){
            var m_id = $("#material").val();
            var unique_id = $("#u_id").val();
            var current_date = $("#current_scedule1").val();
            var next_date = $("#next_scedule1").val();
            if(m_id != '')
            {
              $.ajax({
                url:"resco_ajax/clean_chekup_folwup/get_sumqty_cleanflowup.php",
                data:{m_id:m_id,unique_id:unique_id,current_date:current_date,next_date:next_date},
                type:'POST',
                success:function(data) {
                  var sd = $.trim(data);
                  $("#totl_sum_qty").val(sd);
                }
              });
              
            }
            
          });
        });
      </script>
    </body>
  </html>
<?php
}
?>