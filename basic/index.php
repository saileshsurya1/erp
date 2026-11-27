<?php require_once('auth.php'); ?>
<?php require_once('config.php'); ?>
<?php require_once 'new_header.php' ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
<link href="css/dashboard.css" rel="stylesheet">
<link href="css/dashboard-custom.css" rel="stylesheet">

<?php 
    if(isset($_POST['uppwd'])) // Update query
    {
        $opwd=md5($_POST['opwd']);
        $pwd=md5($_POST['pwd']);  

        // Check the current password correct or not.
        $selqry = mysqli_query($con,"SELECT `upass` from `mstr_emp` WHERE `upass`='$opwd' AND `id`=".$_SESSION['ERP_SESS_ID']);
        $count = mysqli_num_rows($selqry); 

        if($count > 0)
        {
            $uppwd="UPDATE `mstr_emp` SET `upass`='$pwd' WHERE `id`=".$_SESSION['ERP_SESS_ID'];
            $upsql1=mysqli_query($con , "UPDATE `mstr_emp` SET `login_attempt`='1' WHERE `id`=".$_SESSION['ERP_SESS_ID']);

            $upsql = mysqli_query($con , $uppwd);
            if($upsql) { 
                $msg="<p style='color:#1578a5;'><strong>Password Updated Successfully.</strong></p>"; 
                unset($_SESSION['ERP_SESS_ID']); // Logout from current Session.
                header('Location:../index.php');
            }
        }
    else { $msg="<p style='color:#ec1313;'><strong>Password Updated Failed!</strong> Given Current Password is Wrong!</p>"; }
}?>


<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 mt-2">
                <marquee scrollamount='4'>
                    <strong class="text-danger">* Life is what happens when you're busy making other plans. - <i>John Lennon</i> *</strong>
                </marquee>
            </div>
            <div class="col-lg-12 text-center">
                <div class="dashboard-suryam">
                  <h3 class="h3-text mt-1">WELCOME TO SURYAM</h3>
                  <p class="ptext">[ ERP MODULE ]</p>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class='cursor' id="cursor"></div>
                <div class='cursor2' id="cursor2"></div>
                <div class='cursor3' id="cursor3"></div> 
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-blue">
                    <div class="inner">
                      <h3>255</h3>
                      <p>Pending Approvals</p>
                    </div>
                <div class="icon">
                    <i class="fa-solid fa-hourglass-clock"></i>
                </div>
                <a href="#" class="small-box-footer">More info <i class="fa fa-arrow-right"></i></a>
              </div>
            </div>
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-success">
                <div class="inner">
                  <h3>67<sup style="font-size: 20px">%</sup></h3>
                  <p>Purchase</p>
                </div>
                <div class="icon">
                    <i class="fa-sharp fa-solid fa-chart-mixed"></i>
                </div>
                <a href="#" class="small-box-footer">More info <i class="fa fa-arrow-right"></i></a>
              </div>
            </div>
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-purple">
                <div class="inner">
                  <h3>78</h3>
                  <p>Human Resources</p>
                </div>
                <div class="icon">
                  <i class="fa-duotone fa-users"></i>
                </div>
                <a href="#" class="small-box-footer">More info <i class="fa fa-arrow-right"></i></a>
              </div>
            </div>
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-danger">
                <div class="inner">
                  <h3>65</h3>
                  <p>Project</p>
                </div>
                <div class="icon">
                  <i class="fa-duotone fa-chart-pie-simple"></i>
                </div>
                <a href="#" class="small-box-footer">More info <i class="fa fa-arrow-right"></i></a>
              </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-12">
                <div class="panel panel-default">
                    <div class="bg-dark fs-5 fw-bold panel-heading">
                        Pending Approvals
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="table-responsive">
                           <table class="table table-bordered table-hover w-100" id="example">
                                <thead class="thead-dark" style="background-color: #343a40; color: white;">
                                    <tr>
                                        <th scope="col">SL No</th>
                                        <th scope="col">Task ID</th>
                                        <th scope="col">Type</th>
                                        <th scope="col">Title</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Assignee</th>
                                        <th scope="col">Reporter</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td scope="row">1</td>
                                        <td>COMP0000001</td>
                                        <td>New</td>
                                        <td>Details are not showing in view page</td>
                                        <td>Inprogress</td>
                                        <td>Deenabandhu</td>
                                        <td>Umesh</td>
                                    </tr>
                                    <tr>
                                        <td scope="row">2</td>
                                         <td>COMP0000001</td>
                                        <td>New</td>
                                        <td>Details are not showing in view page</td>
                                        <td>Inprogress</td>
                                        <td>Deenabandhu</td>
                                        <td>Umesh</td>
                                    </tr>
                                    </tr>
                                    <tr>
                                        <td scope="row">3</td>
                                         <td>COMP0000001</td>
                                        <td>New</td>
                                        <td>Details are not showing in view page</td>
                                        <td>Inprogress</td>
                                        <td>Deenabandhu</td>
                                        <td>Umesh</td>
                                    </tr>
                                    </tr>
                                    <tr>
                                        <td scope="row">4</td>
                                          <td>COMP0000001</td>
                                        <td>New</td>
                                        <td>Details are not showing in view page</td>
                                        <td>Inprogress</td>
                                        <td>Deenabandhu</td>
                                        <td>Umesh</td>
                                    </tr>
                                    </tr>
                                    <tr>
                                        <th scope="row">5</th>
                                          <td>COMP0000001</td>
                                        <td>New</td>
                                        <td>Details are not showing in view page</td>
                                        <td>Inprogress</td>
                                        <td>Deenabandhu</td>
                                        <td>Umesh</td>
                                    </tr>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.table-responsive -->
                    </div>
                    <!-- /.panel-body -->
                </div>
            </div>
           <div class="col-lg-4 col-md-4 col-sm-12">
                <div class="panel panel-default">
                    <div class="bg-dark fs-5 fw-bold panel-heading">
                        Pie Chart Example
                    </div>
                    <div class="panel-body">
                        <div class="flot-chart" id="flot-pienew">
                            <div class="flot-chart-content" id="flot-pie-chart"></div>
                        </div>
                    </div>
                </div>
                <!-- /.panel -->
            </div>
         <!--    <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="panel panel-default">
                    <div class="bg-dark panel-heading">
                        Pie Chart Example
                    </div>
                    <div class="panel-body">
                        <canvas id="myChart" style="width:100%;max-width:600px"></canvas>
                    </div>
                </div>
            </div> -->
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="panel panel-default">
                    <div class="bg-dark fs-5 fw-bold panel-heading">
                        Pending Approvals
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="table-responsive">
                           <table class="table table-bordered table-hover w-100" id="example">
                                <thead class="thead-dark" style="background-color: #343a40; color: white;">
                                    <tr>
                                        <th scope="col" class="thborder">SL No</th>
                                        <th scope="col" class="thborder">First</th>
                                        <th scope="col" class="thborder">Last</th>
                                        <th scope="col" class="thborder">Handle</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td scope="row">1</td>
                                        <td>Mark</td>
                                        <td>Otto</td>
                                        <td>@mdo</td>
                                    </tr>
                                    <tr>
                                        <td scope="row">2</td>
                                        <td>Jacob</td>
                                        <td>Thornton</td>
                                        <td>@fat</td>
                                    </tr>
                                    <tr>
                                        <td scope="row">3</td>
                                        <td>Larry</td>
                                        <td>the Bird</td>
                                        <td>@twitter</td>
                                    </tr>
                                    <tr>
                                        <td scope="row">4</td>
                                        <td>Larry</td>
                                        <td>the Bird</td>
                                        <td>@twitter</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">5</th>
                                        <td>Larry</td>
                                        <td>the Bird</td>
                                        <td>@twitter</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.table-responsive -->
                    </div>
                    <!-- /.panel-body -->
                </div>
            </div>
            <div class="col-lg-6">
                <div class="panel panel-default">
                    <div class="bg-dark fs-5 fw-bold panel-heading">
                        Pending Approvals
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="table-responsive">
                           <table class="table table-bordered table-hover w-100" id="example">
                                <thead class="thead-dark" style="background-color: #343a40; color: white;">
                                    <tr>
                                        <th scope="col">SL No</th>
                                        <th scope="col">First</th>
                                        <th scope="col">Last</th>
                                        <th scope="col">Handle</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td scope="row">1</td>
                                        <td>Mark</td>
                                        <td>Otto</td>
                                        <td>@mdo</td>
                                    </tr>
                                    <tr>
                                        <td scope="row">2</td>
                                        <td>Jacob</td>
                                        <td>Thornton</td>
                                        <td>@fat</td>
                                    </tr>
                                    <tr>
                                        <td scope="row">3</td>
                                        <td>Larry</td>
                                        <td>the Bird</td>
                                        <td>@twitter</td>
                                    </tr>
                                    <tr>
                                        <td scope="row">4</td>
                                        <td>Larry</td>
                                        <td>the Bird</td>
                                        <td>@twitter</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">5</th>
                                        <td>Larry</td>
                                        <td>the Bird</td>
                                        <td>@twitter</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.table-responsive -->
                    </div>
                    <!-- /.panel-body -->
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        Area Chart Example
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div id="morris-area-chart"></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>
            <div class="col-lg-6">
                <div class="panel panel-default">
                    <div class="bg-dark fs-5 fw-bold panel-heading">
                        Bar Chart Example
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div id="morris-bar-chart"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="panel panel-default">
                    <div class="bg-dark fs-5 fw-bold panel-heading">
                        Multiple Axes Line Chart Example
                    </div>
                    <div class="panel-body">
                        <div class="flot-chart">
                            <div class="flot-chart-content hide" id="flot-pie-chart"></div>
                            <div class="flot-chart-content hide" id="flot-line-chart"></div>
                            <div class="flot-chart-content" id="flot-line-chart-multi"></div>
                        </div>
                    </div>
                </div>
            </div>
           <div class="col-lg-6">
                <div class="panel panel-default">
                    <div class="bg-dark fs-5 fw-bold panel-heading">
                        Bar Chart Example
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="flot-chart">
                           <div class="flot-chart-content hide" id="flot-line-chart-multi"></div>
                            <div class="flot-chart-content hide" id="flot-line-chart-moving"></div>
                            <div class="flot-chart-content" id="flot-bar-chart"></div>
                        </div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>
        </div>
	</section>
</div>
<?php require_once('new_footer.php'); ?>

<!-- Morris Charts JavaScript -->
<script src="js/raphael.min.js"></script>
<script src="js/morris.min.js"></script>
<!-- <script src="js/morris-data.js"></script> -->

<script src="js/flot/excanvas.min.js"></script>
<script src="js/flot/jquery.flot.js"></script>
<script src="js/flot/jquery.flot.pie.js"></script>
<script src="js/flot/jquery.flot.resize.js"></script>
<script src="js/flot/jquery.flot.time.js"></script>
<script src="js/flot/jquery.flot.tooltip.min.js"></script>
<script src="js/flot-data.js"></script>

<script>
    // const xValues = ["HR", "Project", "Pending Approvals", "Purchase", "Finance"];
    // const yValues = [55, 49, 44, 24, 15];
    // const barColors = [
    //   "#ff6384",
    //   "#4bc0c0",
    //   "#36a2eb",
    //   "#ffcf9f",
    //   "#7460ee"
    // ];

    // new Chart("myChart", {
    //   type: "pie",
    //   data: {
    //     labels: xValues,
    //     datasets: [{
    //       backgroundColor: barColors,
    //       data: yValues
    //     }]
    //   },
    //   options: {
    //     title: {
    //       display: true,
    //       text: "Works Overview 2024"
    //     }
    //   }
    // });


Morris.Area({
    element: 'morris-area-chart',
    data: [{
        period: '2010 Q1',
        iphone: 2666,
        ipad: null,
        itouch: 2647
    }, {
        period: '2010 Q2',
        iphone: 2778,
        ipad: 2294,
        itouch: 2441
    }, {
        period: '2010 Q3',
        iphone: 4912,
        ipad: 1969,
        itouch: 2501
    }, {
        period: '2010 Q4',
        iphone: 3767,
        ipad: 3597,
        itouch: 5689
    }, {
        period: '2011 Q1',
        iphone: 6810,
        ipad: 1914,
        itouch: 2293
    }, {
        period: '2011 Q2',
        iphone: 5670,
        ipad: 4293,
        itouch: 1881
    }, {
        period: '2011 Q3',
        iphone: 4820,
        ipad: 3795,
        itouch: 1588
    }, {
        period: '2011 Q4',
        iphone: 15073,
        ipad: 5967,
        itouch: 5175
    }, {
        period: '2012 Q1',
        iphone: 10687,
        ipad: 4460,
        itouch: 2028
    }, {
        period: '2012 Q2',
        iphone: 8432,
        ipad: 5713,
        itouch: 1791
    }],
    xkey: 'period',
    ykeys: ['iphone', 'ipad', 'itouch'],
    labels: ['iPhone', 'iPad', 'iPod Touch'],
    pointSize: 2,
    hideHover: 'auto',
    resize: true,
    lineColors: ['#36a2eb', '#ff6384', '#4bc0c0']
});

</script>
<!--Bar Chart Example-->
<script>
    Morris.Bar({
        element: 'morris-bar-chart',
        data: [{
            y: '2006',
            a: 100,
            b: 90
        }, {
            y: '2007',
            a: 75,
            b: 65
        }, {
            y: '2008',
            a: 50,
            b: 40
        }, {
            y: '2009',
            a: 75,
            b: 65
        }, {
            y: '2010',
            a: 50,
            b: 40
        }, {
            y: '2011',
            a: 75,
            b: 65
        }, {
            y: '2012',
            a: 100,
            b: 90
        }],
        xkey: 'y',
        ykeys: ['a', 'b'],
        labels: ['Series A', 'Series B'],
        hideHover: 'auto',
        resize: true,
        barColors: ['#36a2eb', '#ff6384']
    });
</script>


<!--DataTable -->
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', (event) => {
    console.log('Signup page loaded');
    $('#example').DataTable();
});
</script>
 
