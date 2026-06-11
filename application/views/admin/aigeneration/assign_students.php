<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-user-plus"></i> Assign to Students</h1>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <form method="post" action="<?= site_url('admin/aigeneration/save_assignment') ?>">
                    <input type="hidden" name="assessment_ids" value="<?= htmlspecialchars(json_encode($assessment_ids)) ?>">
                    <input type="hidden" name="due_date" value="<?= htmlspecialchars($due_date) ?>">
                    <input type="hidden" name="class_id" value="<?= htmlspecialchars($class_id) ?>">
                    <input type="hidden" name="section" value="<?= htmlspecialchars($section) ?>">
                    
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title">Select Students</h3>
                            <div class="box-tools">
                                <div class="input-group">
                                    <input type="text" id="student-search" class="form-control" placeholder="Search students...">
                                    <div class="input-group-btn">
                                        <button type="button" class="btn btn-default"><i class="fa fa-search"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="box-body">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th width="30"><input type="checkbox" id="select-all-students"></th>
                                        <th>Roll No.</th>
                                        <th>Name</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($students as $student): ?>
                                    <tr>
                                        <td><input type="checkbox" name="student_ids[]" value="<?= $student['id'] ?>"></td>
                                        <td><?= htmlspecialchars($student['roll_number']) ?></td>
                                        <td><?= htmlspecialchars($student['name']) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="box-footer">
                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-check"></i> Complete Assignment
                            </button>
                            <a href="<?= site_url('admin/aigeneration/assignments') ?>" class="btn btn-default">
                                <i class="fa fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<script>
$(document).ready(function() {
    $('#select-all-students').click(function() {
        $('input[name="student_ids[]"]').prop('checked', this.checked);
    });

    
    $('#student-search').keyup(function() {
        const search = $(this).val().toLowerCase();
        $('table tbody tr').each(function() {
            const text = $(this).text().toLowerCase();
            $(this).toggle(text.indexOf(search) > -1);
        });
    });
});
</script>