<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-tasks"></i> Assign Tests/Homework</h1>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        <li class="<?= $activeTab === 'test' ? 'active' : '' ?>">
                            <a href="<?= site_url('admin/aigeneration') ?>">
                                <i class="fa fa-file-text"></i> Test Generator
                            </a>
                        </li>
                        <li class="<?= $activeTab === 'homework' ? 'active' : '' ?>">
                            <a href="<?= site_url('admin/aigeneration?type=homework') ?>">
                                <i class="fa fa-book"></i> Homework Generator
                            </a>
                        </li>
                        <li class="<?= $activeTab === 'past' ? 'active' : '' ?>">
                            <a href="<?= site_url('admin/aigeneration/past_assessments') ?>">
                                <i class="fa fa-history"></i> Past Assessments
                            </a>
                        </li>
                        <li class="<?= $activeTab === 'assignments' ? 'active' : '' ?>">
                            <a href="<?= site_url('admin/aigeneration/assignments') ?>">
                                <i class="fa fa-tasks"></i> Assign Tests
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane active">
                            <form method="post" action="<?= site_url('admin/aigeneration/assign_to_students') ?>">
                                <div class="box box-primary">
                                    <div class="box-header with-border">
                                        <h3 class="box-title">Select Assessments to Assign</h3>
                                    </div>
                                    <div class="box-body">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th width="30"><input type="checkbox" id="select-all"></th>
                                                    <th>Title</th>
                                                    <th>Type</th>
                                                    <th>Created</th>
                                                    <th>Assigned Count</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($assessments as $assessment): ?>
                                                <tr>
                                                    <td><input type="checkbox" name="assessment_ids[]" value="<?= $assessment['id'] ?>"></td>
                                                    <td><?= htmlspecialchars($assessment['title']) ?></td>
                                                    <td><?= ucfirst($assessment['type']) ?></td>
                                                    <td><?= date('M d, Y', strtotime($assessment['created_at'])) ?></td>
                                                    <td><?= $assessment['assigned_count'] ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="box box-info">
                                    <div class="box-header with-border">
                                        <h3 class="box-title">Assignment Details</h3>
                                    </div>
                                    <div class="box-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Class</label>
                                                    <select name="class_id" class="form-control" required>
                                                        <option value="">Select Class</option>
                                                        <?php foreach ($classes as $class): ?>
                                                        <option value="<?= $class['id'] ?>"><?= htmlspecialchars($class['name']) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Section</label>
                                                    <select name="section" class="form-control">
                                                        <option value="">All Sections</option>
                                                        <option value="A">Section A</option>
                                                        <option value="B">Section B</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Due Date</label>
                                                    <input type="datetime-local" name="due_date" class="form-control" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="box-footer">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fa fa-arrow-right"></i> Select Students
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
$(document).ready(function() {
    $('#select-all').click(function() {
        $('input[name="assessment_ids[]"]').prop('checked', this.checked);
    });
});
</script>