<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-search"></i> Search Assessments
        </h1>
    </section>
    
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Search Criteria</h3>
                    </div>
                    <div class="box-body">
                        <form method="post" action="<?= site_url('admin/aigeneration/search') ?>">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Title</label>
                                        <input type="text" name="title" class="form-control" 
                                            value="<?= htmlspecialchars($search_params['title']) ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Subject</label>
                                        <input type="text" name="subject" class="form-control" 
                                            value="<?= htmlspecialchars($search_params['subject']) ?>">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Teacher Name</label>
                                        <input type="text" name="teacher_name" class="form-control" 
                                            value="<?= htmlspecialchars($search_params['teacher_name']) ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>From Date</label>
                                        <input type="date" name="from_date" class="form-control" 
                                            value="<?= htmlspecialchars($search_params['from_date']) ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>To Date</label>
                                        <input type="date" name="to_date" class="form-control" 
                                            value="<?= htmlspecialchars($search_params['to_date']) ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Assessment Type</label>
                                        <select name="assessment_type" class="form-control">
                                            <option value="">All Types</option>
                                            <option value="test" <?= $search_params['assessment_type'] === 'test' ? 'selected' : '' ?>>Test</option>
                                            <option value="homework" <?= $search_params['assessment_type'] === 'homework' ? 'selected' : '' ?>>Homework</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3" style="padding-top: 25px;">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-search"></i> Search
                                    </button>
                                    <a href="<?= site_url('admin/aigeneration/search') ?>" class="btn btn-default">
                                        <i class="fa fa-refresh"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <?php if (!empty($search_results)): ?>
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">
                            Search Results 
                            <span class="badge"><?= count($search_results) ?> assessment(s) found</span>
                        </h3>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Subject</th>
                                        <th>Grade</th>
                                        <th>Teacher</th>
                                        <th>Type</th>
                                        <th>Difficulty</th>
                                        <th>Date</th>
                                        <th>Questions</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($search_results as $assessment): ?>
                                    <tr>
                                        <td><?= $assessment['id'] ?></td>
                                        <td><?= htmlspecialchars($assessment['title']) ?></td>
                                        <td><?= htmlspecialchars($assessment['subject']) ?></td>
                                        <td><?= htmlspecialchars($assessment['grade']) ?></td>
                                        <td><?= htmlspecialchars($assessment['teacher_name']) ?></td>
                                        <td><?= ucfirst($assessment['assessment_type']) ?></td>
                                        <td><?= ucfirst($assessment['difficulty'] ?? 'medium') ?></td>
                                        <td><?= date('M j, Y H:i', strtotime($assessment['created_at'])) ?></td>
                                        <td>
                                            <?php 
                                            $questionIds = !empty($assessment['question_ids']) ? explode(',', $assessment['question_ids']) : [];
                                            $questionCount = count(array_filter($questionIds, function($id) { return !empty($id) && $id > 0; }));
                                            echo $questionCount;
                                            ?>
                                        </td>
                                        <td>
                                            <a href="<?= site_url('admin/aigeneration/view_assessment/' . $assessment['id']) ?>" 
                                               class="btn btn-xs btn-info" title="View">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <a href="<?= site_url('admin/aigeneration/download_assessment/' . $assessment['id']) ?>" 
                                               class="btn btn-xs btn-primary" title="Download">
                                                <i class="fa fa-download"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php elseif ($this->input->server('REQUEST_METHOD') === 'POST' || (!empty($search_params['title']) || !empty($search_params['subject']) || !empty($search_params['teacher_name']))): ?>
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> No assessments found matching your criteria.
                    <br><small>Try removing some search filters or check if assessments have been saved correctly.</small>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>