<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
 

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Material Receive Report : Suryam Group</title>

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
        
    
        <link rel="shortcut icon" href="images/favicon.png" />

        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

        <!-- Data tables-->
          <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
          <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->

        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <style>
            label{
                text-align: center;
            }
            .glyphicon{
                line-height: 0 !important;
            }
            .button {
              border: none;
              color: white;
              text-align: center;
              text-decoration: none;
              display: inline-block;
              font-size: 14px;
              margin: 4px 2px;
              
              cursor: pointer;
              box-shadow: 3px 3px;
              text-decoration: none;
            }

            .button:focus
            {
              background-color: #4CAF50; /* Green */
              border: none;
              color: white;
              text-align: center;
              text-decoration: none;
              display: inline-block;
              font-size: 17px;
              margin: 4px 2px;
              
              cursor: pointer;
              box-shadow: 3px 3px;
              text-decoration: none;
            }

            .button1 {
              background-color: white; 
              color: black; 
              border: 2px solid #c6b3b9;
            }

            .button1:hover {
              background-color: #c6b3b9;
              color: white;
            }

            .button2 {
              background-color: white; 
              color: black; 
              border: 2px solid #898e5c;
            }

            .button2:hover {
              background-color: #898e5c;
              color: white;
            }

            .button3 {
              background-color: white; 
              color: black; 
              border: 2px solid #9ca459;
            }

            .button3:hover {
              background-color: #9ca459;
              color: white;
            }

        </style>

        <!-- DATETIMEPICKER CDNs -->
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>
<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2').datetimepicker({format:'YYYY-MM-DD'});
  });
</script>

<script>
    $(document).ready(function () {
        $('#godown,#vndr,#prjct,#godown_vndr').selectize({
          sortField: 'text'
        });
    });
</script>

<script>
    $(document).ready(function() {
        $("#godown").change(function() { 
          var gdwn_id = $(this).val();
          if(gdwn_id != "") {
            $.ajax({
              url:"get_mtrl_suplr.php",
              data:{godown_id:gdwn_id},
              type:'POST',
              success:function(response) {
                  var resp = $.trim(response);
                  $("#mat_dtls").animate({top: '20px'});
                  $("#mat_dtls").fadeIn(3000);
                  $("#mat_dtls").html(resp);
              }
            });
            $.ajax({
              url:"get_str_inchrg.php",
              data:{godown_id:gdwn_id},
              type:'POST',
              success:function(response) {
                  var resp = $.trim(response);
                  $("#str_inchrg").val(resp);
              }
            });
          }
        });
    });
</script>

<script>
    $(document).ready(function() {
        $("#godown_vndr").change(function() { 
          var gdwn_id = $(this).val();
          if(gdwn_id != "") {
            $.ajax({
              url:"get_mtrl_suplr.php",
              data:{gdwn_vndr_id:gdwn_id},
              type:'POST',
              success:function(response) {
                  var resp = $.trim(response);
                  $("#vndrs_dtls").animate({top: '20px'});
                  $("#vndrs_dtls").fadeIn(3000);
                  $("#vndrs_dtls").html(resp);
              }
            });
            $.ajax({
              url:"get_str_inchrg.php",
              data:{godown_id:gdwn_id},
              type:'POST',
              success:function(response) {
                  var resp = $.trim(response);
                  $("#str_inchrg_vndr").val(resp);
              }
            });
          }
        });
    });
</script>

<script>
    $(document).ready(function() {
        $("#to_dt").blur(function() { 
          var gdwn_id = $('#godown').val();
          var frm = $('#frm_dt').val();
          var to = $('#to_dt').val();
          if(to != "") {
            $.ajax({
              url:"get_dt_rcv.php",
              data:{godown_id:gdwn_id,frm_dt:frm,to_dt:to},
              type:'POST',
              success:function(response) {
                  var resp = $.trim(response);
                  $("#mat_dtls").animate({top: '20px'});
                  $("#mat_dtls").fadeIn(3000);
                  $("#mat_dtls").html(resp);
              }
            });
          }
        });
    });
</script>

<script>
    $(document).ready(function() {
        $("#to_dt_vndr").blur(function() { 
          var gdwn_vndr_id = $('#godown_vndr').val();
          var frm = $('#frm_dt_vndr').val();
          var to = $('#to_dt_vndr').val();
          if(to != "") {
            $.ajax({
              url:"get_dt_rcv1.php",
              data:{godown_vndr_id:gdwn_vndr_id,frm_dt_vndr:frm,to_dt_vndr:to},
              type:'POST',
              success:function(response) {
                  var resp = $.trim(response);
                  $("#mat_dtls").animate({top: '20px'});
                  $("#mat_dtls").fadeIn(3000);
                  $("#mat_dtls").html(resp);
              }
            });
          }
        });
    });
</script>

<script>
  $(document).ready(function(){
    $("#suplr").click(function(){
      $("#collapse1").toggle();
      $("#collapse2,#collapse3").hide();
    });
    $("#vndrs").click(function(){
      $("#collapse2").toggle();
      $("#collapse1,#collapse3").hide();
    });
  });
</script>


    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color:#2e5f77;">
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

      <div id="page-wrapper">
         <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Material Receive Report</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  
                <span style="float:right; padding-right:10px;">
                                
            <!-- <form method="post" class="form-inline" action="downld_reprt.php"> 
                
                <input type="submit" name="smtdown_treport" value="Download ALL" class="btn btn-warning btn-xs"> 
            
            </form>  -->
                                
                </span> 

              
                <button class="button button1" id="suplr" style="border-radius: 15px 30px;text-transform: uppercase;">Supplier</button>
                <button class="button button2" id="vndrs" style="border-radius: 15px 30px;text-transform: uppercase;">Vendor</button>
                <!-- <button class="button button3" id="stck" style="border-radius: 15px 30px;text-transform: uppercase;">Stock</button> -->
            
                   
      <div class="accordion">
        <div class="col-lg-12" id="collapse1" style="display: none;background: linear-gradient(to right, #e8cbc0, #636fa4);padding: 20px;border-radius: 15px 30px;margin-top: 25px;">
          
          <div class="col-lg-3">   
              <div class="form-group">
                  <label for="godown">Godown</label>
                  <select name="godown" id="godown" class="form-control">
                    <option value="">Select Godown</option>
                    <?php
                      $qryorg = mysqli_query($con,"SELECT * FROM prj_inventory WHERE status = '1' ");
                    
                      while ($rorg = mysqli_fetch_object($qryorg)) {
                        echo "<option value='". $rorg->id."'>" . $rorg->inventory_name."</option>";
                      }
                    ?>
                  </select>
              </div>
          </div>

          <div class="col-lg-3">   
              <div class="form-group"> 
                  <label for="godown">Store Incharge</label>
                  <input type="text" name="str_inchrg" id="str_inchrg" class="form-control" readonly>
              </div>
          </div>          

          

          <div class="col-lg-3">   
              <div class="form-group"> 
                  <label for="frm_dt">From Date</label>
                  <div class='input-group date' id='datetimepicker1'>
                      <input type="text" class="form-control" name="frm_dt" id="frm_dt" required placeholder="Select From Date">
                      <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                  </div>
              </div>
          </div>

          <div class="col-lg-3">  
              <div class="form-group"> 
                  <label for="to_dt">To Date</label>
                  <div class='input-group date' id='datetimepicker2'>
                      <input type="text" class="form-control" name="to_dt" id="to_dt" required placeholder="Select To Date">
                      <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                  </div>
              </div>
          </div>        
        

        <div class="col-lg-12" style="padding: 20px;" id="mat_dtls">
          
        </div>

        </div>

        <div class="col-lg-12" id="collapse2" style="display: none;background: linear-gradient(to right, #636363, #a2ab58);padding: 20px;border-radius: 15px 30px;margin-top: 25px;">
          
          <div class="col-lg-3">   
              <div class="form-group">
                  <label for="godown_vndr">Godown</label>
                  <select name="godown_vndr" id="godown_vndr" class="form-control">
                    <option value="">Select Godown</option>
                    <?php
                      $qryorg = mysqli_query($con,"SELECT * FROM prj_inventory WHERE status = '1' ");
                    
                      while ($rorg = mysqli_fetch_object($qryorg)) {
                        echo "<option value='". $rorg->id."'>" . $rorg->inventory_name."</option>";
                      }
                    ?>
                  </select>
              </div>
          </div>

          <div class="col-lg-3">   
              <div class="form-group"> 
                  <label for="str_inchrg_vndr">Store Incharge</label>
                  <input type="text" name="str_inchrg_vndr" id="str_inchrg_vndr" class="form-control" readonly>
              </div>
          </div>          

          

          <div class="col-lg-3">   
              <div class="form-group"> 
                  <label for="frm_dt_vndr">From Date</label>
                  <div class='input-group date' id='datetimepicker1'>
                      <input type="text" class="form-control" name="frm_dt_vndr" id="frm_dt_vndr" required placeholder="Select From Date">
                      <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                  </div>
              </div>
          </div>

          <div class="col-lg-3">  
              <div class="form-group"> 
                  <label for="to_dt_vndr">To Date</label>
                  <div class='input-group date' id='datetimepicker2'>
                      <input type="text" class="form-control" name="to_dt_vndr" id="to_dt_vndr" required placeholder="Select To Date">
                      <span class="input-group-addon">
                          <span class="glyphicon glyphicon-calendar"></span>
                      </span>
                  </div>
              </div>
          </div>        
        

        <div class="col-lg-12" style="padding: 20px;" id="vndrs_dtls">
          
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

    </body>
</html>