<?php
  require_once('../../../auth.php');
  require_once('../../../config.php');
  //error_reporting(0);
    $_SESSION['fromdate']="";
    $_SESSION['todate']="";
    $_SESSION['selectnumber']="";
   ?>
 <?php
                                      if(isset($_POST['from_dt']) || isset($_POST['to_dt']))
                                      {
                                        $from_dt = $_POST['from_dt'];
                                        $to_dt = $_POST['to_dt'];
                                        $whr_complit="AND DATE(resco_trackso_untdatadtls.date) BETWEEN '$from_dt' AND '$to_dt'";
                                      }else{
                                        $whr_complit="AND 1=1";
                                      }
                                  
                                  ?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>RESCO Unit Data Details : Suryam Group</title>
      <!-- Bootstrap Core CSS -->
      <!-- MetisMenu CSS -->
      <link href="../../../css/metisMenu.min.css" rel="stylesheet">
      <!-- Timeline CSS -->
      <link href="../../../css/timeline.css" rel="stylesheet">
      <!-- Morris Charts CSS -->
      <link href="../../../css/morris.css" rel="stylesheet">
      <!-- Custom Fonts -->
      <link href="../../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

      <link href="../../../css/bootstrap.min.css" rel="stylesheet">
      <script src="../../../js/jquery.min.js"></script>


      <link rel="shortcut icon" href="../../../images/favicon.png" />
      <!-- Data tables-->
      <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css"/>
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
      <!-- // -->
      <!-- Custom CSS -->
      <link href="../../../css/startmin.css" rel="stylesheet">
      <!--Clock-->
      <script src="../../../js/clock.js" type="text/javascript"></script>
      <!--Choosen typing select style-->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">

      <!-- DATETIMEPICKER CDNs -->
      <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

      <script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js"></script>

      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/css/bootstrap-multiselect.css">
      <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
       
      <!--//Clock-->
      <script>
        $(document).ready(function() { 
          startclock ();
        })
      </script>
      <script>
        $(document).ready(function() { 
          $('#to_dt, #from_dt').datetimepicker({
            format:'YYYY-MM-DD',
            widgetPositioning:{
              horizontal: 'auto',
              vertical: 'bottom'
            }
          });
        });
      </script>
      <script>
        $(document).ready(function() {
          $('#maintain_table1,#maintain_table3').DataTable({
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
        ]
          });
        });
      </script>
      <script type="text/javascript">
        $(document).ready(function(){
          var dataTable = $('#maintain_table2').DataTable({
            dom: 'lBfrtip',
              buttons: [
              {extend: 'copy'},
              {extend: 'csv'},
              {extend: 'excel'},
              {extend: 'pdfHtml5',orientation: 'landscape',pageSize: 'A0'},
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

          $('#column_name').change(function(){
            var from_dt = $("#from_dt").val();
            var to_dt=$("#to_dt").val();
            var all_column = $('#column_name').val();
            var unit_key = '<?php echo $_GET['unit_key'] ?>';
             if( $('#column_name :selected') )
             {
              var selectednumbers = [];
              $('#column_name :selected').each(function(i, selected) {
                  selectednumbers[i] = $(selected).val();
              });
              $.ajax({
                  url: 'fetch1.php',
                  data: {'selectednumbers':selectednumbers,unit_key:unit_key},
                  type: 'POST',
                  success: function(data) {
                    $('.fff').html(data);
                  }
              });
            }
            
          });

        }); 
      </script>
     
      <script>
        $(document).ready(function() {
          $('#column_name').multiselect({
            includeSelectAllOption: true,
            maxHeight: 300 
          });
        });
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
      .tabtop .active a{background-color:#5cb85c !important;color:#FFF !important;}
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
      </style>
      <script>
        // function datsrch()
        // {
        //   //var column_name = $("#column_name").val();
        //   var site_key = '<?php echo $_GET['site_key'] ?>';
        //   var unit_key = '<?php echo $_GET['unit_key'] ?>';
        //   var category = '<?php echo $_GET['category'] ?>';
        //   var from_dt = $("#from_dt").val();
        //   var to_dt=$("#to_dt").val();
     
        //   if(from_dt!='' && to_dt!=''){
        //     //alert("hju");
        //     //window.location='units_data.php?site_key='+site_key+'&unit_key='+unit_key+'&category='+category+'&from_dt='+from_dt+'&to_dt='+to_dt;
        //   }
        
        // }
       
          $(document).ready(function(){
            $("#to_dt").blur(function(){
                var from_dt = $("#from_dt").val();
                var to_dt=$("#to_dt").val();
                var site_key = '<?php echo $_GET['site_key'] ?>';
                var unit_key = '<?php echo $_GET['unit_key'] ?>';
                var category = '<?php echo $_GET['category'] ?>';
              $.ajax({
                  url: 'units_data1.php',
                  data: {'from_dt':from_dt,'to_dt':to_dt,'unit_key':unit_key},
                  type: 'POST',
                  success: function(data) {
                      $('#fff').html(data);
                  }
                });
            });
          });
    

      </script>
      <script>
        function GetDataFromDB(tab_type)
        {
         //alert(tab_type);
          var unit_key = '<?php echo $_GET['unit_key'] ?>';
          //alert(unit_key);
          $.post('get_unitwise_parmdtls.php',
          {
              tab_type: tab_type,
              unit_key:unit_key
          },
          function(data, status){
            $('#tab_default3').html(data);
          });
        }
      </script>
      
      </head>
      <body>
        <div id="wrapper">
          <!-- Navigation -->
          <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../../../header.php'); // include Header Portion ?>
            <?php require_once('../../../menu.php'); // include Menu Portion ?>
          </nav>

          <div id="page-wrapper">
            <div class="row">
              <div class="col-lg-12">
                
            </div>
          </div>
          <div class="panel-heading" style="height: 40px;">
            <span>
                
                  <button onclick="javascript:location.href='unit_details.php?site_key=<?php echo $_GET['site_key'];?>'" class="btn btn-warning" style="font-weight: bold; float: right;margin-top: 30px;">Back to List</button>
                </span>
          </div> 
          <!-- /.row -->
          <div class="row" style="margin-top:25px;">
            <?php //if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?> 
            <!-- Body Starts Here -->    
            <div class="tabbable-panel">
              <div class="tabbable-line">
                <ul class="nav nav-tabs tabtop">
                  <li class="active"><a href="#tab_default1" data-toggle="tab">DATA</a></li>
                  <li> <a href="#tab_default2" data-toggle="tab">Parameters</a></li>
                  <li> <a href="#tab_default3" data-toggle="tab" onclick="GetDataFromDB('details');">Details</a></li>
                </ul>
        
                <div class="tab-content margin-tops">
                  <!-- /.row -->
                  <?php
                
                  ?>
                  <div class="tab-pane fade in active" id="tab_default1">
                    <div class="col-lg-12">
                      <div class="panel panel-default">
                        <div class="panel-heading" id="" style="height: 70px;">
                          <div class="col-lg-12">
                            <form name='search' method='POST'>
                              <div class="col-lg-3">
                                <div class="form-group">
                                
                                   <select name="column_name[]" id="column_name" class="form-control" multiple="multiple">
                                    <?php 
                                     $param="SELECT * FROM `resco_trckso_parm` WHERE unitkey_id='".$_GET['unit_key']."'";
                                      $get_untparm = mysqli_query($con,$param );
                                      while($fetch = mysqli_fetch_object($get_untparm))
                                      {
                                        $parm_nm[] = str_replace(' ', '_', $fetch->parm_nm);

                                      }
                                      $parm_name = '`'.implode('`, `', $parm_nm).'`';

                                      $sql = "SELECT $parm_name FROM resco_trackso_untdatadtls WHERE unitkey_id ='".$_GET['unit_key']."' $whr_complit ORDER BY id DESC";
                
                                      $result = mysqli_query($con, $sql);
                                      $arr = mysqli_fetch_all($result, MYSQLI_ASSOC);

                                      $coloumns = array_keys($arr[0]);
                                      $count = count($coloumns);
                                      for($i=0;$i<$count;$i++)
                                      {
                                        //if($arr[0][$coloumns[$i]] != NULL && $arr[0][$coloumns[$i]] != '0')
                                        if($arr[0][$coloumns[$i]] == $arr[0][$coloumns[$i]])
                                        {
                                          $coloumns_fld = str_replace('_', '  ', $coloumns[$i]);
                                          //echo '<option value="'.$coloumns_fld.'" if>'.$coloumns_fld.'</option>';
                                          ?>
                                          <option value="<?php echo $coloumns[$i] ; ?>" <?php if($arr[0][$coloumns[$i]] != NULL && $arr[0]){ echo "selected";}?> ><?php echo $coloumns_fld; ?></option>
                                          <?php
                                        }
                                      }
                                    ?>
                                  </select>
                                </div>
                              </div>
                            </form>
                            <form name='search' method='get'>
                              <div class="col-lg-3">
                                <div class="form-group">
                                  <input type='text' id="from_dt" name='from_dt' placeholder='FROM DATE' autocomplete="off" class="form-control" value="<?php if(isset($_GET['from_dt']) || isset($_GET['to_dt'])){ $from_dt = $_GET['from_dt']; echo $from_dt; }?>" required>
                                </div>
                                </div>
                                <div class="col-lg-3">
                                <div class="form-group">
                                  <input type='text' id="to_dt" name='to_dt' placeholder='TO DATE' autocomplete="off" class="form-control" value="<?php if(isset($_GET['from_dt']) || isset($_GET['to_dt'])){ $to_dt = $_GET['to_dt']; echo $to_dt; }?>" required>
                                </div>
                                </div>
                            </form> 
                            <?php 
                            if(isset($_GET['from_dt']) || isset($_GET['to_dt'])){ ?>
                              <td style="text-align:center;" width="1%"></td>
                              <td align="center">
                                <button onclick="javascript:location.href='units_data.php?site_key=<?php echo $_GET['site_key'];?>&unit_key=<?php echo $_GET['unit_key'];?>&category=<?php echo $_GET['category'];?>'" class="btn btn-primary">Refresh</button>
                              </td>
                            <?php 
                            } ?> 
                          </div>
                        </div>
                        <div class="panel-body">
                    
                          <div class="table-responsive fff" id="fff">
                            <table class="table table-striped" id="maintain_table2">
                              <?php
                              $sql = "SELECT * FROM resco_trackso_untdatadtls WHERE unitkey_id ='".$_GET['unit_key']."' $whr_complit ORDER BY id DESC";
                              $result = mysqli_query($con, $sql);
                              $arr = mysqli_fetch_all($result, MYSQLI_ASSOC);
                              
                              echo "<pre>";
                              //print_r($arr);
                               $count=count($arr);
                          
                              if($count >0)
                              {
                                $coloumns = array_keys($arr[0]);

                                $count = count($coloumns);
                                $count1 = count($arr);

                                ?>
                                <thead> 
                                  <tr>
                                    <?php
                                    for($i=3;$i<$count;$i++)
                                    {
                            
                                      if($arr[0][$coloumns[$i]] != NULL)
                                      {
                                        $coloumns_fld = str_replace('_', '  ', $coloumns[$i]);
                                        echo '<th>'.$coloumns_fld.'</th>';
                                      }
                                    }
                                    ?>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php
                                    for($j=0;$j<$count1;$j++)
                                    {
                                      echo "<tr>";
                                      for($i=3;$i<$count;$i++)
                                      {
                                        //if($arr[$j][$coloumns[$i]] != NULL)
                                        if($arr[0][$coloumns[$i]] != NULL )
                                        {
                                          echo '<td>'.$arr[$j][$coloumns[$i]].'</td>';
                                        }
                                      }
                                      echo "</tr>";
                                    }
                                  ?>
                                </tbody>
                              <?php
                              }
                              else
                              {
                                echo '<thead><tr><td></td></tr></thead>';
                                
                              } ?>

                              <?php
                             
                              ?>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="tab-pane fade in" id="tab_default2">
                    <div class="col-lg-12">
                      <div class="panel panel-default">
                        <div class="panel-heading">
                                  
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                          <div class="table-responsive">
                            <table class="table table-striped" id="maintain_table1">
                              <thead> 
                                <tr> 
                                  <th>SlNO</th>
                                  <th>Parameter</th>
                                  <th>Abbreviation</th>
                                  <th>Data Type</th>
                                  <th>Unit of Measure</th>
                                  <th>Derived Expression</th>
                                  <th>Description</th>
                                </tr> 
                              </thead> 
                                <?php
                                $unit_key = $_GET['unit_key'];
                                $category = $_GET['category'];
                                $i =0;
                                $get_untdtls = mysqli_query($con, "SELECT * FROM `resco_trckso_parm` WHERE unitkey_id='$unit_key' ORDER BY parm_nm Asc");
                                while($fetch = mysqli_fetch_object($get_untdtls))
                                { 
                                  $i++;
                                  ?>
                                  <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $fetch->parm_nm; ?></td>
                                    <td></td>
                                    <td><?php echo $fetch->datatype; ?></td>
                                    <td><?php echo $fetch->unit_of_measur;?></td>
                                    <td></td>
                                    <td><?php echo $fetch->description; ?></td>
                                  </tr>
                                <?php 
                                }      
                                ?>
                              <tbody>
                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="tab-pane fade in" id="tab_default3">
                    <div class="col-lg-12">
                      <!--get unit details-->
                    </div>
                  </div> 
                
                  <!------------------------------>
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
      <?php require_once('../../../footer.php'); ?>
      </div>
      <!-- /#wrapper -->
      <!-- Metis Menu Plugin JavaScript -->
      <script src="../../../js/metisMenu.min.js"></script>
      <!-- Custom Theme JavaScript -->
      <script src="../../../js/startmin.js"></script>
    </body>
  </html>

    
