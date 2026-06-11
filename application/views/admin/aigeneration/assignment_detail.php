<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-file-text"></i> Assignment Details
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?= site_url('admin/aigeneration/view_assignments') ?>"><i class="fa fa-list"></i> Assignments</a></li>
            <li class="active">View Assignment</li>
        </ol>
    </section>
    
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?= htmlspecialchars($assignment['title']) ?></h3>
                        <div class="box-tools pull-right">
                            <a href="<?= site_url('admin/aigeneration/download_assignment/' . $assignment['id']) ?>" class="btn btn-sm btn-default">
                                <i class="fa fa-download"></i> Download
                            </a>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-4">
                                <p><strong>Subject:</strong> <?= htmlspecialchars($assignment['subject']) ?></p>
                            </div>
                            <div class="col-md-4">
                                <p><strong>Grade:</strong> <?= htmlspecialchars($assignment['grade']) ?></p>
                            </div>
                            <div class="col-md-4">
                                <p><strong>Teacher:</strong> <?= htmlspecialchars($assignment['teacher_name']) ?></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <p><strong>Type:</strong> <?= ucfirst($assignment['type']) ?></p>
                            </div>
                            <div class="col-md-4">
                                <p><strong>Created:</strong> <?= date('M d, Y h:i A', strtotime($assignment['created_at'])) ?></p>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <h4>Questions</h4>
                        
                        <?php foreach ($questions as $i => $q): ?>
                            <div class="question-card" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 4px;">
                                <h4><?= ($i + 1) ?>. <?= htmlspecialchars($q['text']) ?></h4>
                                
                                <div class="row">
                                    <div class="col-md-3">
                                        <span class="label label-info">Type: <?= ucfirst($q['type']) ?></span>
                                    </div>
                                    <div class="col-md-3">
                                        <span class="label label-warning">Difficulty: <?= ucfirst($q['difficulty']) ?></span>
                                    </div>
                                </div>
                                
                                <?php if ($q['type'] === 'mcq' && !empty($q['options'])): ?>
                                    <div class="options-container" style="margin-top: 15px;">
                                        <h5>Options:</h5>
                                        <ol type="A">
                                            <?php foreach ($q['options'] as $optIndex => $option): ?>
                                                <li class="<?= $q['correct_option'] == $optIndex ? 'text-success font-weight-bold' : '' ?>">
                                                    <?= htmlspecialchars($option) ?>
                                                    <?= $q['correct_option'] == $optIndex ? ' (Correct)' : '' ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ol>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>