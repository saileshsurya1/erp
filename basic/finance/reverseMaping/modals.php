<?php
$type = $_POST['type'];
$output = '';
if ($type == 'approve') {
    $output .= '<div class="tab-pane fade active in" id="approvel-pills">
                    <div class="row">
                        <!-- <form action="util_approve.php" method="post" enctype="multipart/form-data" id="approveformdata"> -->
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="approve">
                                            <h5 class="fw-bolder m-0">Approver Message</h5>
                                    </label>
                                    <textarea class="form-control" name="appr_msg" id="appr_msg" rows="3" style="resize: none;" placeholder="Mention description"></textarea>
                                </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">

                                <button type="submit" name="approve_submit" id="approve_Submit" onclick="return aprve()" class="btn btn-success mr-2 mt-4">Submit</button>
                        </div>
                        <!-- </form> -->
                    </div>
            </div>';
} else if ($type == 'recheck') {

    $output .= '<div class="tab-pane fade active in " id="recheck-pills">
                    <div class="row">
                            <!-- <form action="util_approve.php" method="post" enctype="multipart/form-data" id="approveformdata"> -->
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                        <label for="approve">
                                            <h5 class="fw-bolder m-0">Recheck Reason</h5>
                                        </label>
                                        <textarea class="form-control" name="rechk_msg" id="rechk_msg" rows="3" style="resize: none;" placeholder="Mention briefly why you want to Recheck it"></textarea>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">

                                <button type="submit" name="recheck_submit" id="recheck_submit" onclick="return reck()" class="btn btn-success mr-2 mt-4">Submit</button>
                            </div>
                            <!-- </form> -->
                    </div>
                </div>';
} else if ($type == 'reject') {
    $output .= '<div class="tab-pane fade active in" id="reject-pills">
                <div class="row">
                    <!-- <form action="util_approve.php" method="post" enctype="multipart/form-data" id="cancelformdata"> -->
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="cancel_rf">
                                <h5 class="fw-bolder m-0">Reject Reason</h5>
                            </label>
                            <textarea class="form-control" name="cancel_rf" id="cancel_rf" rows="3" style="resize: none;" placeholder="Mention briefly why you want to Cancel it"></textarea>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                        <button type="submit" name="cancel_submit" id="cancel_submit" onclick="return cencel()" class="btn btn-success mr-2 mt-4">Submit</button>
                    </div>
                    <!-- </form> -->
                    </form>
                </div>
            </div>';
} else if ($type == 'hold') {
    $output .= '<div class="tab-pane fade active in" id="hold-pills">
                <div class="row">
                    <!-- <form action="util_approve.php" method="post" enctype="multipart/form-data" id="holdformdata"> -->
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                        <div class="form-group">
                            <label>Hold Days</label>
                            <input type="number" class="form-control" name="hold_days" id="hold_days">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                        <div class="form-group">
                            <label for="hold_msg">
                                <h5 class="fw-bolder m-0">Hold Message</h5>
                            </label>
                            <textarea class="form-control" name="hold_msg" id="hold_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                        <button type="submit" name="hold_Submit" id="hold_Submit" onclick="return hold()" value="SUBMIT" class="btn btn-success mr-2 mt-4">SUBMIT</button>
                    </div>
                    <!-- </form> -->
                </div>
            </div>';
} else if ($type == 'release') {
    $output .= '<div class="tab-pane fade active in" id="release-pills">
                <div class="row">
                    <!-- <form action="util_approve.php" method="post" enctype="multipart/form-data" id="releaseformdata"> -->
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label for="cancel_rf">
                                <h5 class="fw-bolder m-0">Release Message</h5>
                            </label>
                            <textarea class="form-control" name="release_msg" id="release_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                        <button type="submit" name="release_Submit" id="release_Submit" onclick="return rels()" value="SUBMIT" class="btn btn-success mr-2 mt-4">SUBMIT</button>
                    </div>
                    <!-- </form> -->
                </div>
            </div>';
} else if ($type == 'notReqr') {
    $output .= '<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                    <div class="col-lg-2 ">
                        <label for="descpp" class="required-label">Attachment </label>
                        <input type="file" id="attachment0" class="form-control attachment" name="attachment[]"  accept=".pdf,.jpeg,.jpg,.png,.jpj,.image" capture="environment" multiple>
                        <small class="text-danger error-msg" id="err-attachment1"></small>
                    </div>
                    <div class="col-lg-8 ">
                        <div class="form-group">
                            <input type="hidden" name="revMapreq" id="revMapreq" value="0" readonly>
                            <label for="descpp" class="required-label"> Reason of Reverse mapping Not required (Description). </label>
                            <textarea name="descpp" id="descpp" class="form-control" placeholder="Description. ....."></textarea>
                            <small class="text-danger error-msg" id="err-descpp"></small>
                        </div>
                    </div>
                    <div class="col-lg-2 ">
                        <input type="submit" name="NotReqSubmit" id="NotReqSubmit" value="Submit" class="btn btn-primary" style="margin-top:45px;float:right;font-weight: 600;">
                    </div>
                </div>';
}

$response["pgHtml"] = $output;
echo json_encode($response);
// Debug
