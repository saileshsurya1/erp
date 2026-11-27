<div class="panel-heading">
      <div class="row">
            <form class="" name="search" id="filtering" method="get" action="">
                  <div class="form-row">
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                              <div class="form-group mb-1">
                                    <label for="pname">Form Date</label>
                                    <div class="input-group">
                                          <input type="text" name="ddate" class="form-control" id="id_0" value="" placeholder="Form Date" onchange="toggleColumnFilter()">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                    </div>
                              </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                                    <label for="pname">To Date</label>
                                    <div class="input-group">
                                          <input type="text" name="ddate" class="form-control" id="id_1" value="" placeholder="To Date" onchange="toggleColumnFilter()">
                                          <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                    </div>
                              </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                                    <label for="creditor">Creditor Name</label>
                                    <select name="crname" id="crname" class="form-control select2" onchange="toggleColumnFilter()">
                                          <option value="">Select Creditor</option>
                                          <?php $result = $db->getRecordsfromDatabase("DISTINCT a.organisation_id", "");
                                          if ($result->num_rows > 0) {
                                                while ($row = $result->fetch_assoc()) {
                                                      $id = $row['organisation_id'];
                                                      $values =  $db->ShowNamefromid("organisation", "prj_organisation", "id='$id'");
                                          ?><option value="<?= $id ?>"><?= $values ?></option>
                                          <?php }
                                          }
                                          ?>
                                    </select>
                              </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                                    <label for="pname">Project</label>
                                    <select name="pnam" id="pnam" class="form-control select2" onchange="toggleColumnFilter()">
                                          <option value="">Select Project</option>
                                          <?php $result = $db->getRecordsfromDatabase("DISTINCT b.prjid", "");
                                          if ($result->num_rows > 0) {
                                                while ($row = $result->fetch_assoc()) {
                                                      $id = $row['prjid'];
                                                      $values =  $db->ShowNamefromid("pname", "prj_project", "id='$id'");
                                          ?><option value="<?= $id ?>"><?= $values ?></option>
                                          <?php }
                                          }
                                          ?>
                                    </select>
                              </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                                    <label for="spname">Sub Project</label>
                                    <select name="spnam" id="spnam" class="form-control select2" onchange="toggleColumnFilter()">
                                          <option value="">Select Sub Project</option>
                                          <?php $result = $db->getRecordsfromDatabase("DISTINCT b.subprj_id", "");
                                          if ($result->num_rows > 0) {
                                                while ($row = $result->fetch_assoc()) {
                                                      $id = $row['subprj_id'];
                                                      $values =  $db->ShowNamefromid("spname", "prj_subproject", "id='$id'");
                                          ?><option value="<?= $id ?>"><?= $values ?></option>
                                          <?php }
                                          }
                                          ?>
                                    </select>
                              </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                              <div class="form-group mb-1">
                                    <label for="reqby">Request By</label>
                                    <select name="reqby" id="reqby" class="form-control select2" onchange="toggleColumnFilter()">
                                          <option value="">Select Name</option>
                                          <?php $result = $db->getRecordsfromDatabase("DISTINCT a.payreq_by_id", "");
                                          if ($result->num_rows > 0) {
                                                while ($row = $result->fetch_assoc()) {
                                                      $id = $row['payreq_by_id'];
                                                      $values =  $db->ShowNamefromid("fullname", "mstr_emp", "id='$id'");
                                          ?><option value="<?= $id ?>"><?= $values ?></option>
                                          <?php }
                                          }
                                          ?>
                                    </select>
                              </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                              <div class="form-group mb-1">
                                    <label for="resperson">Responsible Person</label>
                                    <select name="resperson" id="resperson" class="form-control select2" onchange="toggleColumnFilter()">
                                          <option value="">Select Name</option>
                                          <?php $result = $db->getRecordsfromDatabase("DISTINCT b.res_person", "");
                                          if ($result->num_rows > 0) {
                                                while ($row = $result->fetch_assoc()) {
                                                      $id = $row['res_person'];
                                                      $values =  $db->ShowNamefromid("fullname", "mstr_emp", "id='$id'");
                                          ?><option value="<?= $id ?>"><?= $values ?></option>
                                          <?php }
                                          }
                                          ?>
                                    </select>
                              </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                              <div class="form-group mb-1">
                                    <label for="reqnumber">Request Number</label>
                                    <select name="reqnumber" id="reqnumber" class="form-control select2" onchange="toggleColumnFilter()">
                                          <option value="">Select Number</option>
                                          <?php $result = $db->getRecordsfromDatabase("DISTINCT a.pay_request_id", "");
                                          if ($result->num_rows > 0) {
                                                while ($row = $result->fetch_assoc()) {
                                                      $id = $row['pay_request_id'];
                                          ?><option value="<?= $id ?>"><?= $id ?></option>
                                          <?php }
                                          }
                                          ?>
                                    </select>
                              </div>
                        </div>
                        <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6" style="padding-top:20px">
                              <button id="deselectAllBtn" class="btn btn-danger">Deselect All</button>
                        </div>
                        <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6" style="padding-top:20px">
                              <div class="dropdown">
                                    <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                          <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                    </span>
                                    <div class="table_column_filter">
                                          <div class="toggles">
                                                <label>
                                                      <input type="checkbox" value="all">
                                                      <span>All</span>
                                                </label>
                                          </div>
                                    </div>
                              </div>
                        </div>
                  </div>
            </form>
      </div>
</div>