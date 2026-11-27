<?php require_once('../auth.php'); ?>

<?php require_once('../config.php'); ?>



<?php

 $today_date = date('Y-m-d');



if(isset($_REQUEST['sbmtenqry']))

{

    // print_r($_POST);exit;

    $location = $_REQUEST['location'];

    $file_arrival = $_REQUEST['file_arrival'];

    $next_followup = date("Y-m-d");

    $unique = date("YmdHis");

    $bill_approve_id = $_REQUEST['bill_approve_id'];

    $bill_type = $_REQUEST['bill_type'];

    $inv_no = $_REQUEST['inv_no'];
    
    $created_by = $_SESSION['ERP_SESS_ID'];



    $sql_folowup = mysqli_query($con,"INSERT INTO coll_bill_followup(tdate, next_followup, location, arrival_date, unique_id, bill_approve_id, bill_type, inv_no, created_by)VALUES('".$today_date."', '".$next_followup."', '".$location."', '".$file_arrival."', '".$unique."', '".$bill_approve_id."', '".$bill_type."', '".$inv_no."', '".$created_by."') ");



    if($sql_folowup)

    {

        $msg = "Followup Sucessfuly Done";

        echo "<script>window.location.href = 'bill_followup_project.php?msg=$msg'</script>";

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

    $created_by = $_SESSION['ERP_SESS_ID'];



    if ($follow_clear>=$today_date) 

    {

        if ($status=="followup_date") 

        {

            $sql_folowup_clear = mysqli_query($con,"INSERT INTO coll_bill_followup_clear(followup_id,followup_date,inv_no,remark,action_taken,created_by)VALUES('$followup_id','$follow_clear','$EP_inv_no','$remark','$action_taken','$created_by')");

        }



        if ($status=="clear_date")

        {        

            $location = $_REQUEST['location'];

            $unique = date("YmdHis");

            $bill_approve_id = $_REQUEST['bill_approve_id'];

            $bill_type = $_REQUEST['bill_type'];

            $inv_no = $_REQUEST['inv_no'];



            if ($location!='') 

            {

                $sql_folowup = mysqli_query($con,"INSERT INTO coll_bill_followup(tdate, location, arrival_date, unique_id, bill_approve_id, bill_type, inv_no, next_followup,created_by)VALUES('".$today_date."', '".$location."', '".$follow_clear."', '".$unique."', '".$bill_approve_id."', '".$bill_type."', '".$inv_no."', '".$follow_clear."', '".$created_by."') ");

            }

            else

            {

                $updt_next_followup = mysqli_query($con, "UPDATE `coll_bill_followup` SET `followup_status`='1' WHERE `inv_no`='".$EP_inv_no."' ");

            }



            $sql_folowup_clear = mysqli_query($con,"INSERT INTO coll_bill_followup_clear(followup_id,followup_date,inv_no,clear_date,remark,action_taken,created_by)VALUES('$followup_id','$follow_clear','$EP_inv_no','$follow_clear','$remark','$action_taken','$created_by')");

            

        }



        $updt_next_followup = mysqli_query($con, "UPDATE `coll_bill_followup` SET `next_followup`='".$follow_clear."' WHERE `inv_no`='".$EP_inv_no."' ");

        

        if( $sql_folowup_clear )

        {

            $msg = "Followup Sucessfuly Done";

            echo "<script>window.location.href = 'bill_followup_project.php?msg=$msg'</script>";

        }

        else

        {

            $msg="Network Error... Kindly Try Again.";

        }

    }

    else

    {

        echo "<script>alert('Followup date should be greater than today date');</script>";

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

    <!-- // -->

    <!-- Calendar Date Picker-->

    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>



    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>



    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>



    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">



    <!-- //Calendar -->

    <!-- select2 -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- select2 -->

    <!-- Used For Auto Typing Search -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css"/>



    <!-- Custom CSS -->

    <link href="../css/startmin.css" rel="stylesheet">

    

    <link rel="shortcut icon" href="../images/favicon.png" />

    <!--Clock-->

    <script src="../js/clock.js" type="text/javascript"></script>

    <!--//Clock-->

    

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
                            <div class="row">
                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                                    <ul class="nav nav-tabs ss">

                                        <li class="item1 active"><a href="#project" data-toggle="tab"><i class="fa fa-briefcase fa-fw"></i>PROJECT</a></li>

                                    </ul>
                                </div>
                                
                            </div>

                        </div>



                        <!-- START project Section -->

                        <div class="tab-pane fade in active" id="project">

                            <div class="panel-body">

                                <div class="col-lg-12">



                                    <section class="home-content-top">

                                        <div class="tabbable-panel">

                                            <div class="tabbable-line">
                                                <div class="row">
                                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8" style="text-align:right;">
                                                <ul class="nav nav-tabs tabtop">                                                

                                                    <li class="active" id="all"> 

                                                        <a href="#tab_default1" data-toggle="tab" onclick="Project_bill_followup('all_followup','');">All</a>

                                                    </li>

                                                    <li class="" id="today_followup">

                                                        <a href="#tab_default3" data-toggle="tab" aria-expanded="true" onclick="Project_bill_followup('today_followup','');">Today Followup</a>

                                                    </li>

                                                    <li class="" id="overdue">

                                                        <a href="#tab_default4" data-toggle="tab" aria-expanded="true" onclick="Project_bill_followup('overdue_followup','');">Overdue</a>

                                                    </li>

                                                    <li class="" id="completed">

                                                        <a href="#tab_default5" data-toggle="tab" aria-expanded="true" onclick="Project_bill_followup('completed_followup','');">Completed</a>
                                                    </li>

                                                </ul>
                                                </div>
                                                <input type="hidden" name="tb_type" id="tb_type" value="all_followup">
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4" style="text-align:right;">
                                                    <button class="btn btn-warning" onclick="Dwnld_Followup(2)">Excel</button>
                                                </div>
                                                </div>
                                                <input type="hidden" name="tname" id="tname" value="">
                                                <div class="tab-content margin-tops">
                                                    <form name='search'>
                                                    <div class="form-row">
                                                        <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
                                                            <div class="form-group mb-1">
                                                               <label for="p_id"><b>PROJECT NAME:</b></label>
                                                               <select name="p_id" id="p_id" class="form-control select2" onchange="callFunc(1);">
                                                               <?php
                                                                  $getprj = mysqli_query($con, "SELECT * FROM `prj_project` WHERE status='1'");
                                                                  echo "<option value='' >--Select Project--</option>";
                                                                  if($getprj->num_rows > 0){
                                                                    while ($ftch_prj = $getprj->fetch_object()) {
                                                                      echo "<option value='".$ftch_prj->id."'>".$ftch_prj->pname."</option>";
                                                                    }
                                                                  }
                                                                  ?>
                                                               </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
                                                            <div class="form-group mb-1">
                                                               <label for="sub_id"><b>SUBPROJECT NAME:</b></label>
                                                               <select name="sub_id" id="sub_id" class="form-control select2" onchange="callFunc(2);">
                                                               <?php
                                                                  $getsprj = mysqli_query($con, "SELECT  * FROM `prj_subproject` WHERE status='1' ");
                                                                  echo "<option value='' >--Select Subproject--</option>";
                                                                  if($getsprj->num_rows > 0){
                                                                    while ($ftch_sprj = $getsprj->fetch_object()) {
                                                                      echo "<option value='".$ftch_sprj->id."'>".$ftch_sprj->spname."</option>";
                                                                    }
                                                                  }
                                                                  ?>
                                                               </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-1 col-md-1 col-sm-4 col-xs-2">
                                                            <a  type="button" class="btn btn-info mt-2" onClick="history.go(0);"><span class="glyphicon glyphicon-refresh"></span></a>
                                                        </div>

                                                        <div class="col-lg-3 col-md-9 col-sm-7 col-xs-4 mt-2"></div>
                                                        <div class="col-lg-2 col-md-2 col-sm-3 col-xs-4 mt-2">
                                                            <div class="num_rows">
                                                            <!--Show Numbers Of Rows 
                                                                <select class="form-control" name="state" id="maxRows" onChange="flwup_data()">
                                                                    <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                                    <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                                    <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                                    <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                                    <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                                                </select>-->
                                                            </div>
                                                        </div>
                                                    </div>
                                                    </form>
                                                    <div class="tab-pane fade active in" id="tab_default1">
    
                                                        <div class="col-md-12 table-responsive" >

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

                                                                        <th>CLOSING DATE</th>

                                                                        <th>Operation</th>

                                                                    </tr> 

                                                                </thead> 

                                                                <tbody id="get_data">
        


                                                                </tbody>

                                                            </table>

                                                        </div>  

                                                    </div> 
                                                    <!--tab end-->
                                                    <div id="rows_count"></div>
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

<script type="text/javascript">

    function load_html(val,val1){
        if(val1=="clear_date"){
            $(".next_followup_div"+val).show();
        }else{
            $(".next_followup_div"+val).hide();
        }
    }

    function callFunc(opt){
     if(opt == 1)
     {
      var p_id = $('#p_id').val();
      getSubProject(p_id);
      $('#sub_id').val("");
      flwup_data('', 0);
     }
     if(opt == 2)
     {
      var p_id = $('#p_id').val();
      
      flwup_data('', 0);
     }
    }

    function getSubProject(p_id){
        if(p_id!=""){
          var sub_id = $('#sub_id').val();
          $.ajax({
           url:"ajax_Collection/getsubproject_ajax.php", 
           method:"POST",                   
           data:{p_id:p_id},
                            
           success:function(data)
           {
             // alert(data);
             $('#sub_id').html(data);
            
           }
         });
        }
    }

    function flwup_data(current, start){ 
    
     var limit = $('#maxRows').val();
     //alert(start);
     
   
     
     var p_id = $('#p_id').val();

     if(p_id != ""){
      if(sub_id == ""){
         getSubProject(p_id);  
      }       
     }else{
      getSubProject(p_id); 
     }

     var sub_id = $('#sub_id').val();
     var tab_type = $('#tb_type').val();

     if(tab_type=="all_followup"){
        var lnk="get_bill_followup_prj.php";
     }else if(tab_type=="today_followup"){
        var lnk = "get_bill_t_followup_prj.php"
     }else if(tab_type=="overdue_followup"){
        var lnk = "get_bill_o_followup_prj.php"
     }else if(tab_type=="completed_followup"){
        var lnk = "get_bill_c_followup_prj.php"
     }


     //alert(tab_type);
     $.ajax({
       url:lnk, 
       method:"POST",                   
       data:{page:current,limit:limit,start:start,p_id:p_id,sub_id:sub_id,tab_type:tab_type},
                       
       success:function(data)
       {
         //alert(data);
         $('#get_data').html(data);
       }
     });
    }

    function Project_bill_followup(tab_type, search_id){
        $('#tb_type').val(tab_type);
        flwup_data("",0);
    }

    function navPage(current){
        $('li.page-item').removeClass('active');

        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        //alert(current);
        flwup_data(current);
    }   


    function Dwnld_Followup(d_type){
        tb_type = $('#tb_type').val();
        //search_id = $('#tname').val();
        var sub_id = $('#sub_id').val();
        var p_id = $('#p_id').val();
        
        //alert(tb_type);
           window.location.replace("<?php echo SITE_URL; ?>/basic/collection/dwnld_prj_followup_xlxs.php?tab_type=" + tb_type +"&p_id="+p_id+"&sub_id="+sub_id);

        
    }



    $('#tname').on('change',function(){

        let search_id = $('#tname').val(),

            tab_type = $('.tabtop li.active').attr('id');



        Project_bill_followup(tab_type, search_id);

        

    });
    

    $(document).ready(function(){
     $("#p_id").select2();
     $("#sub_id").select2(); 

     flwup_data("",0);

   
    });

</script>            

    <?php require_once('../footer.php'); ?>



    <!-- Metis Menu Plugin JavaScript -->

    <script src="../js/metisMenu.min.js"></script>



    <!-- Custom Theme JavaScript -->

    <script src="../js/startmin.js"></script>



</body>




</html>



