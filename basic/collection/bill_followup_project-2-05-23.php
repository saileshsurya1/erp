<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
 $date_followup = date('Y-m-d');

if(isset($_REQUEST['sbmtenqry']))
{
    // print_r($_POST);exit;
    $location = $_REQUEST['location'];
    $file_arrival = $_REQUEST['file_arrival'];
    // $next_followup = $_REQUEST['next_followup'];
    $unique = date("YmdHis");
    $bill_approve_id = $_REQUEST['bill_approve_id'];
    $bill_type = $_REQUEST['bill_type'];
    $inv_no = $_REQUEST['inv_no'];

    $sql_folowup = mysqli_query($con,"INSERT INTO coll_bill_followup(tdate, location, arrival_date, unique_id, bill_approve_id, bill_type, inv_no)VALUES('".$date_followup."', '".$location."', '".$file_arrival."', '".$unique."', '".$bill_approve_id."', '".$bill_type."', '".$inv_no."') ");

    if($sql_folowup)
    {
        $msg = "Followup Sucessfuly Done";
    }
    else
    {
      $msg="Network Error... Kindly Try Again.";
    }
}
?>  

<?php
if(isset($_REQUEST['insert']))
{
    $status = $_REQUEST['status'];
    $follow_clear = $_REQUEST['follow_clear'];
    $followup_id = $_REQUEST['followup_id'];
    $remark = $_REQUEST['remark'];
    $action_taken = $_REQUEST['action_taken'];
    $EP_inv_no = $_REQUEST['EP_inv_no'];
    // $followup_date = date('Y-m-d');

    if ($status=="followup_date") 
    {
        $sql_folowup_clear = mysqli_query($con,"INSERT INTO coll_bill_followup_clear(followup_id,followup_date,inv_no,remark,action_taken)VALUES('$followup_id','$follow_clear','$EP_inv_no','$remark','$action_taken')");
    }

    if ($status=="clear_date")
    {        
        $location = $_REQUEST['location'];
        $unique = date("YmdHis");
        $bill_approve_id = $_REQUEST['bill_approve_id'];
        $bill_type = $_REQUEST['bill_type'];
        $inv_no = $_REQUEST['inv_no'];

        $sql_folowup = mysqli_query($con,"INSERT INTO coll_bill_followup(tdate, location, arrival_date, unique_id, bill_approve_id, bill_type, inv_no)VALUES('".$date_followup."', '".$location."', '".$follow_clear."', '".$unique."', '".$bill_approve_id."', '".$bill_type."', '".$inv_no."') ");
    }

     if ( $status=="clear_date" || $status=="all_clear" )
     {
        $sql_clr =  mysqli_query($con,"SELECT followup_date, clear_date FROM coll_bill_followup_clear WHERE followup_id='".$followup_id."' ORDER BY id DESC LIMIT 1");
        $fetch_clr = mysqli_fetch_object($sql_clr);
        $followup_date = $fetch_clr->followup_date;

        $sql_folowup_clear = mysqli_query($con,"INSERT INTO coll_bill_followup_clear(followup_id,followup_date,inv_no,clear_date,remark,action_taken)VALUES('$followup_id','$followup_date','$EP_inv_no','$follow_clear','$remark','$action_taken')");
     }
    
    if($sql_folowup_clear)
    {
        $msg = "Followup Sucessfuly Done";
    }
    else
    {
        $msg="Network Error... Kindly Try Again.";
    }

}
  if(isset($_REQUEST['submit']))
  {
     $date_followup = $_REQUEST['date_followup'];
    $location = $_REQUEST['location'];
    $file_arrival = $_REQUEST['file_arrival'];
    //$aging = $_REQUEST['aging'];
    $unique = date("YmdHis");
    $bill_approve_id = $_REQUEST['bill_approve_id'];

    $sql_folowup = mysqli_query($con,"INSERT INTO coll_cmc_bill_followup(tdate,location,arrival_date,unique_id,bill_approve_id)VALUES('$date_followup','$location','$file_arrival','$unique','$bill_approve_id')");
    if($sql_folowup){
      $msg = "CMC Collection Followup Sucessfuly Done";
    }else{
      $msg="Network Error... Kindly Try Again.";
    }

  }
    if(isset($_REQUEST['cmc_insert']))
  {
    $file_clear = $_REQUEST['file_clear'];
    $followup_id = $_REQUEST['followup_id'];
    $remark = $_REQUEST['remark'];
    $action_taken = $_REQUEST['action_taken'];
    $followup_date = date('Y-m-d');

    $sql_folowup = mysqli_query($con,"INSERT INTO coll_cmc_bill_followup_clear(followup_id,followup_date,clear_date,remark,action_taken)VALUES('$followup_id','$followup_date','$file_clear','$remark','$action_taken')");
    if($sql_folowup){
      $msg = "CMC Collection Followup Sucessfuly Done";
    }else{
      $msg="Network Error... Kindly Try Again.";
    }

  }
  ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
       
    <title>Bill Details: Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    
    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    <!-- <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>

    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <!-- // -->
    <!-- Calendar Date Picker-->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

    <!-- //Calendar -->
    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">
    
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
    $(document).ready(function() { 
      startclock ();
      $('.table').DataTable();
      $('.datetimepicker1').datetimepicker({format:'YYYY-MM-DD'});
    })
    </script>
    <style>
    @import url(https://fonts.googleapis.com/css?family=Lato:400,900,700,300);
    .heading4{font-size:18px;font-weight:400;font-family:'Lato', sans-serif;color:#111111;margin:0px 0px 5px 0px;}
    .heading1{font-size:30px;line-height:20px;font-family:'Lato', sans-serif;text-transform:uppercase;color:#1b2834;font-weight:900;}
    .content-quality{float:left;width:193px;}
    .content-quality p{margin-left:10px;font-family:'Open Sans', sans-serif;font-size:14px;font-weight:600;line-height:17px;}
    .content-quality p span{display:block;}
    .tabtop li a{font-family:'Lato', sans-serif;font-weight:700;color:#1b2834;border-radius:0px;margin-right:22.008px;border:1px solid #ebebeb !important;}
    .tabtop .active a:before{content:"";position:absolute;top:15px;left:82px;color:#e31837;font-size:30px;}
    .tabtop li a:hover{color:#e31837 !important;text-decoration:none;}
    .tabtop .active a:hover{color:#fff !important;}
    .tabtop .active a{background-color:#e31837 !important;color:#FFF !important;}
    .margin-tops{margin-top:30px;}
    .tabtop li a:last-child{padding:10px 22px;}
    .thbada{padding:10px 28px !important;}
    section p{font-family:'Lato', sans-serif;}
    .margin-tops4{margin-top:20px;}
    .tabsetting{border-top:5px solid #ebebeb;padding-top:6px;}
    .services{background-color:#d4d4d4;min-height:710px;padding:65px 0 27px 0;}
    .services a:hover{color:#000;}
    .services h1{margin-top:0px !important;}
    .heading-container p{font-family:'Lato', sans-serif;text-align:center;font-size:16px !important;text-transform:uppercase;}
    .panel {margin-top: 25px;}
    .panel .panel-heading { padding: 5px 5px 0 5px;}
    .panel .nav-tabs {border-bottom: none;}

    /* inactive tabs */ 
    .ss > li > a               { background-color: #f5f5f5; color: #676767; border-color: #dddddd; border-width: 1px; padding: 5px 15px; line-height: 2; -webkit-transition: all 0.75s; -moz-transition: all 0.75s; transition: all 0.75s; }} 
    .ss > li > a:active        { background-color: #f5f5f5; color: #676767;}
    .ss > li > a:focus         { background-color: #f5f5f5; color: #676767;} 
    .ss > li > a:hover         { background-color: #eeeeee; color: #676767; border-color: #dddddd;} 

    /* active tabs */ 
    .nav > li.active > a:hover  {color: #222222;} 

    .top{ inset:auto auto -80px  !important; }
    </style>
</head>
<body>
    <div id="wrapper">

        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">               
            <?php require_once('../header.php'); // include Header Portion ?>               
            <?php require_once('../menu.php'); // include Menu Portion ?>              
        </nav>

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="page-header">Bill Details</h4>            
                </div>
                <span style=color:#33D15B><?php if(isset($msg)) { echo $msg; } ?></span>
            </div>
         
            <div class="row"> <!-- //row start -->
                <div class="col-lg-12">
                    <div class="panel panel-default">

                        <div class="panel-heading">
                            <ul class="nav nav-tabs ss">
                                <li class="item1 active"><a href="#project" data-toggle="tab"><i class="fa fa-briefcase fa-fw"></i>PROJECT</a></li>
                            </ul>
                        </div>

                        <!-- START project Section -->
                        <div class="tab-pane fade in active" id="project">
                            <div class="panel-body">
                                <div class="col-lg-12">

                                    <section class="home-content-top">
                                        <div class="tabbable-panel">
                                            <div class="tabbable-line">
                                                <ul class="nav nav-tabs tabtop">                                                
                                                    <li class="active"> <a href="#tab_default1" data-toggle="tab" onclick="Project_bill_followup('all_pending');">Pending</a></li>
                                                    <li class="">
                                                        <a href="#tab_default1" data-toggle="tab" aria-expanded="true" onclick="Project_bill_followup('today_followup');">Today Followup</a>
                                                    </li>
                                                    <li class="">
                                                        <a href="#tab_default1" data-toggle="tab" aria-expanded="true" onclick="Project_bill_followup('overdue');">Overdue</a>
                                                    </li>
                                                    <li class="">
                                                        <a href="#tab_default1" data-toggle="tab" aria-expanded="true" onclick="Project_bill_followup('completed');">Completed</a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content margin-tops">
                                                    <div class="tab-pane fade in active" id="tab_default1">
                                                        <!--<span style="float:right;">
                                                            <form name='search' method='GET'>
                                                                <input type='text' name='tname' placeholder='Search Project' autocomplete='off' style="width:95px;" required>
                                                                <input type='submit' value='Search' class="btn btn-success btn-xs">
                                                            </form>
                                                        </span> --> 
                                                        <?php if(isset($_GET['tname']))  
                                                        { // Show Only if Search Action Performed 
                                                            ?>
                                                            <span style="float:right; padding-right:10px;">
                                                                <button onClick='javascript:location.href="bill_details.php"' class="btn btn-primary btn-xs">Refresh</button>
                                                            </span> 
                                                            <?php 
                                                        } 
                                                        ?>
                                                        <div class="col-md-12 table-responsive">
                                                            <table class="table table-striped" id="bill_followup_prj">
                                                                <thead> 
                                                                    <tr> 
                                                                        <th>SL.NO.</th>
                                                                        <th>DATE</th>
                                                                        <th>BILL NO</th>
                                                                        <th>INSTRUMENT DATE</th> 
                                                                        <th>BILL TYPE</th>
                                                                        <th>FOLLOWUP DATE</th>
                                                                        <th>VALUE</th> 
                                                                        <th>PROJ</th> 
                                                                        <th>SUB PROJ</th> 
                                                                        <th>COLL EXE</th>
                                                                        <th>Operation</th>
                                                                    </tr> 
                                                                </thead> 
                                                                <tbody>

                                                                </tbody>
                                                            </table>
                                                        </div>  
                                                    </div>           
                                                </div>
                                            </div>
                                        </div>
                                    </section>

                                </div>
                            </div>
                        </div>
                        <!-- END project Section -->

                    </div>
                </div>
            </div> <!-- //row end -->           
          
        </div><!-- #page-wrapper --> 

    </div><!-- /#wrapper -->
            
    <?php require_once('../footer.php'); ?>

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

</body>

<script>
 
$(document).ready(function(){

    $(".item2").click(function(){

        $("#project").hide();
        $("#cmc").show();

    });

    $(".item1").click(function(){

        $("#project").show();
        $("#cmc").hide();

    });

});

</script>
<script type="text/javascript">
    $(document).ready(function(){

        Project_bill_followup('all_pending');

    });

    function Project_bill_followup(tab_type)
    {

        //Pagination numbers
        /*$('#bill_followup_prj').DataTable({

            "pagingType": "simple_numbers",
            "destroy": true,
            'ajax': {
                'type':'POST',
                'url':'ajax_Collection/ajax_bill_followup_project.php',
                'dataType': 'json',
                'data':{
                    'tab_type':tab_type
                },
                'dataSrc': function (response) { 
                    // console.log(response) ; 
                    return response;
                }
            },
            'columns': [
                { data: 'cont_num' },
                { data: 'dated' },
                { data: 'bill_no' },
                { data: 'ins_date' },
                { data: 'EP_type' },                     
                { data: 'total_value' },
                { data: 'prj_name' },
                { data: 'sub_prj' },
                { data: 'collection_exe' },
                { data: 'action_html'},
            ]

        });*/

        $.ajax({

            url:'ajax_Collection/ajax_bill_followup_project.php',
            data: { tab_type:tab_type },
            type:'POST',
            dataType: "html",
            beforeSend:function(){
                //alert(this.data);return false;
            },
            success:function(response){
                
                $('#bill_followup_prj tbody').html(response);
            }

        });

    }
        
    function load_html(followup_id, selected_val)
    {
        if (selected_val=='clear_date') 
        {
            $('form#showdetails'+followup_id+' .next_followup_div'+followup_id).show();
        }
        else
        {
            $('form#showdetails'+followup_id+' .next_followup_div'+followup_id).hide();
        }
    }
</script>

</html>

