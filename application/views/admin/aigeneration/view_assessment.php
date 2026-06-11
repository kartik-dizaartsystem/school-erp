<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-file-text"></i> <?= htmlspecialchars($assessment['title']) ?>
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?= site_url('admin/aigeneration/search') ?>"><i class="fa fa-search"></i> Search Assessments</a></li>
            <li class="active">View Assessment</li>
        </ol>
    </section>
    
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-info-circle"></i> Assessment Details</h3>
                        <div class="box-tools pull-right">
                            <a href="<?= site_url('admin/aigeneration/download_assessment/' . $assessment['id']) ?>" 
                               class="btn btn-primary">
                                <i class="fa fa-download"></i> Download
                            </a>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h4 class="panel-title"><i class="fa fa-info-circle"></i> Basic Information</h4>
                                    </div>
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-xs-4 .align-items-start text-muted">
                                                <p><i class="fa fa-book fa-fw"></i> Subject:</p>
                                                <p><i class="fa fa-graduation-cap fa-fw"></i> Grade:</p>
                                                <p><i class="fa fa-tag fa-fw"></i> Title:</p>
                                            </div>
                                            <div class="col-xs-8 ">
                                                <p><strong><?= htmlspecialchars($assessment['subject']) ?></strong></p>
                                                <p><strong><?= htmlspecialchars($assessment['grade']) ?></strong></p>
                                                <p><strong><?= htmlspecialchars($assessment['title']) ?></strong></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h4 class="panel-title"><i class="fa fa-user-circle"></i> Additional Information</h4>
                                    </div>
                                    <div class="panel-body">
                                        <div class="row" style="display: flex; justify-content: center; align-items: center;">
                                            <div class="col-xs-4 text-muted">
                                                <p><i class="fa fa-user fa-fw"></i> Teacher:</p>
                                                <p><i class="fa fa-question-circle fa-fw"></i> Type:</p>
                                                <p><i class="fa fa-calendar fa-fw"></i> Date:</p>
                                            </div>
                                            <div class="col-xs-8">
                                                <p><strong><?= htmlspecialchars($assessment['teacher_name']) ?></strong></p>
                                                <p><strong><?= ucfirst($assessment['assessment_type']) ?></strong></p>
                                                <p><strong><?= date('M j, Y', strtotime($assessment['created_at'])) ?></strong></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <h4><i class="fa fa-question"></i> Questions</h4>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th width="5%">#</th>
                                        <th width="60%">Question</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($questions as $i => $q): ?>
                                    <tr>
                                        <td><?= $i + 1 ?></td>
                                        <td>
                                            <?= htmlspecialchars($q['question_text']) ?>
                                            <?php if ($q['question_type'] === 'mcq' && !empty($q['options'])): ?>
                                                <?php $options = json_decode($q['options']); ?>
                                                <ol type="A" style="margin-top: 10px;">
                                                    <?php foreach ($options as $j => $opt): ?>
                                                        <li class="<?= $j == $q['correct_option'] ? 'text-success' : '' ?>">
                                                            <?= htmlspecialchars($opt) ?>
                                                            <?= $j == $q['correct_option'] ? ' (Correct)' : '' ?>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ol>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>