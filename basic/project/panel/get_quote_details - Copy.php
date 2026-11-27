<?php
include("../../config.php");
    $prjid = $_POST['prid'];
    $reid = $_POST['rid'];
    if(isset($_POST['prid'])) { 
        $new = mysqli_query($con, "SELECT * FROM `prj_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ");
        $i = 1;

?>
                        <div class="panel panel-default" style="margin-top: 20px;">
                            <div class="panel-heading">
                                <b>Quotation Details</b>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <!-- Nav tabs -->
                                <ul class="nav nav-tabs">
                                    <?php
                                        while($fetchm = mysqli_fetch_object($new)){  
                                    ?>
                                    <li>
                                        <a href="#home<?php echo $fetchm->id; ?>" data-toggle="tab"><?php echo $fetchm->supl_name; ?></a>
                                    </li>
                                    <?php } ?>
                                </ul>

                                <!-- Tab panes -->
                                <div class="tab-content">
                                    <div class="tab-pane fade in active" id="home<?php echo $fetchm->id; ?>">
                                        <h4>Address</h4>
                                        <p><?php
                                        //$new = $fetchm->id; 
                                        $newq = mysqli_query($con, "SELECT * FROM `prj_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ");
                                        $fetchq = mysqli_fetch_object($newq);
                                         echo $fetchq->supl_address; ?>
                                             
                                        </p>
                                    </div>
                                </div>
                                <?php $i++;  }  ?>
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    