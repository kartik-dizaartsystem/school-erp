<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <i class="fa fa-question-circle"></i> AI Question Generator
        </h1>
    </section>
    
    <style>
        .question-table tr.selected-question {
            background-color: #f5f5f5;
        }
        .question-table tr.selected-question td {
            background-color: #f5f5f5;
        }
        input[type="checkbox"] {
            margin-right: 8px;
        }
        .question-card {
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-bottom: 15px;
            transition: all 0.3s;
        }
        .question-card:hover {
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .question-card .box-body {
            padding: 15px;
        }
        .question-card .label {
            margin-right: 5px;
        }
        .selected-question {
            border-left-color: #00a65a;
            background-color: #f5f5f5;
        }
        .option-label {
            font-weight: normal;
        }
        .correct-option {
            color: #00a65a;
            font-weight: bold;
        }
        .question-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .question-table th {
            background-color: #f9f9f9;
            padding: 8px;
            text-align: left;
        }
        .question-table td {
            padding: 8px;
            border-bottom: 1px solid #eee;
        }
        .question-table tr:hover td {
            background-color: #f5f5f5;
        }
        .option-input {
            margin-bottom: 10px;
        }
        .modal-question {
            font-size: 18px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .modal-options {
            margin-top: 15px;
        }
        .modal-option {
            padding: 8px;
            margin-bottom: 5px;
            border-radius: 4px;
            border-left: 3px solid #ddd;
        }
        .modal-option.correct {
            border-left-color: #00a65a;
            background-color: #f8f8f8;
        }
        .modal-meta {
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid #eee;
        }
        .meta-item {
            margin-bottom: 5px;
        }
        .meta-label {
            font-weight: bold;
            display: inline-block;
            width: 100px;
        }
    </style>
    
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
                        <li class="<?= $activeTab === 'search' ? 'active' : '' ?>">
                            <a href="<?= site_url('admin/aigeneration/search') ?>">
                                <i class="fa fa-search"></i> Search Assignments
                            </a>
                        </li>
                    </ul>
                    
                    <div class="tab-content">
                        <div class="tab-pane active">
                            <?php if ($this->session->flashdata('error')): ?>
                                <div class="alert alert-danger alert-dismissible">
                                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                    <?= $this->session->flashdata('error') ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($this->session->flashdata('success')): ?>
                                <div class="alert alert-success alert-dismissible">
                                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                    <?= $this->session->flashdata('success') ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="box box-primary">
                                        <div class="box-header with-border">
                                            <h3 class="box-title">
                                                <i class="fa fa-cog"></i> <?= ucfirst($activeTab) ?> Parameters
                                            </h3>
                                        </div>
                                        <div class="box-body">
                                            <form method="post" action="<?= site_url('admin/aigeneration/generate') ?>">
                                                <input type="hidden" name="type" value="<?= $activeTab ?>">
                                                
                                                <div class="form-group">
                                                    <label>Title*</label>
                                                    <input type="text" name="title" class="form-control" required 
                                                        value="<?= htmlspecialchars($params['title']) ?>">
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label>Teacher Name*</label>
                                                    <input type="text" name="teacher_name" class="form-control" required 
                                                        value="<?= htmlspecialchars($params['teacher_name']) ?>">
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Subject*</label>
                                                            <input type="text" name="subject" class="form-control" required
                                                                value="<?= isset($params['subject']) ? htmlspecialchars($params['subject']) : 'Mathematics' ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Grade*</label>
                                                            <input type="text" name="grade" class="form-control" required
                                                                value="<?= isset($params['grade']) ? htmlspecialchars($params['grade']) : 'Grade 1' ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Total Questions</label>
                                                            <input type="number" name="num_questions" class="form-control" 
                                                                min="1" max="50" required value="<?= $params['num_questions'] ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Difficulty</label>
                                                            <select name="difficulty" class="form-control">
                                                                <option value="easy" <?= $params['difficulty'] === 'easy' ? 'selected' : '' ?>>Easy</option>
                                                                <option value="medium" <?= $params['difficulty'] === 'medium' ? 'selected' : '' ?>>Medium</option>
                                                                <option value="hard" <?= $params['difficulty'] === 'hard' ? 'selected' : '' ?>>Hard</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label>Question Type</label>
                                                    <select name="question_type" class="form-control">
                                                        <option value="mcq" <?= $params['question_type'] === 'mcq' ? 'selected' : '' ?>>Multiple Choice</option>
                                                        <option value="short" <?= $params['question_type'] === 'short' ? 'selected' : '' ?>>Short Answer</option>
                                                        <option value="long" <?= $params['question_type'] === 'long' ? 'selected' : '' ?>>Long Answer</option>
                                                        <option value="mixed" <?= $params['question_type'] === 'mixed' ? 'selected' : '' ?>>Mixed Types</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label>Topics*</label>
                                                    <div id="topics-container">
                                                        <?php if (empty($topicsWithCounts)): ?>
                                                            <div class="row topic-row" style="margin-bottom: 10px;">
                                                                <div class="col-xs-5">
                                                                    <input type="text" name="topics[]" class="form-control" placeholder="Topic" required>
                                                                </div>
                                                                <div class="col-xs-5">
                                                                    <input type="number" name="topic_counts[]" class="form-control" min="1" max="20" value="5" required>
                                                                </div>
                                                                <div class="col-xs-2">
                                                                    <button type="button" class="btn btn-danger remove-topic">
                                                                        <i class="fa fa-times"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        <?php else: ?>
                                                            <?php foreach ($topicsWithCounts as $topic => $count): ?>
                                                                <div class="row topic-row" style="margin-bottom: 10px;">
                                                                    <div class="col-xs-5">
                                                                        <input type="text" name="topics[]" class="form-control" 
                                                                            value="<?= htmlspecialchars($topic) ?>" required>
                                                                    </div>
                                                                    <div class="col-xs-5">
                                                                        <input type="number" name="topic_counts[]" class="form-control" 
                                                                            min="1" max="20" value="<?= $count ?>" required>
                                                                    </div>
                                                                    <div class="col-xs-2">
                                                                        <button type="button" class="btn btn-danger remove-topic">
                                                                            <i class="fa fa-times"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </div>
                                                    <button type="button" id="add-topic" class="btn btn-default btn-sm">
                                                        <i class="fa fa-plus"></i> Add Topic
                                                    </button>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <button type="submit" name="generate_auto" class="btn btn-primary">
                                                        <i class="fa fa-magic"></i> Generate Questions
                                                    </button>
                                                    <button type="button" id="clear-session" class="btn btn-danger">
                                                        <i class="fa fa-trash"></i> Clear All
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- sir please review this code why manual question is not stored in the database -->
                                <div class="col-md-6">
                                    <div class="box box-success">
                                        <div class="box-header with-border">
                                            <h3 class="box-title">
                                                <i class="fa fa-pencil"></i> Add MCQ Questions
                                            </h3>
                                        </div>
                                        <div class="box-body">
                                            <form method="post" action="<?= site_url('admin/aigeneration/add_manual') ?>">
                                                <input type="hidden" name="type" value="<?= $activeTab ?>">
                                                
                                                <div class="form-group">
                                                    <label>Question Text*</label>
                                                    <textarea name="question_text" class="form-control" rows="3" required></textarea>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label>Difficulty</label>
                                                    <select name="difficulty" class="form-control">
                                                        <option value="easy">Easy</option>
                                                        <option value="medium" selected>Medium</option>
                                                        <option value="hard">Hard</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label>Options (Optional - Leave blank for single question)</label>
                                                    <div id="option-inputs">
                                                        <?php for ($i = 0; $i < 4; $i++): ?>
                                                            <div class="input-group option-input" style="margin-bottom: 5px;">
                                                                <span class="input-group-addon">
                                                                    <input type="radio" name="correct_option" value="<?= $i ?>" <?= $i === 0 ? 'checked' : '' ?>>
                                                                </span>
                                                                <input type="text" name="options[]" class="form-control" placeholder="Option <?= chr(65 + $i) ?>">
                                                                <?php if ($i >= 2): ?>
                                                                    <span class="input-group-btn">
                                                                        <button type="button" class="btn btn-danger remove-option" <?= $i < 2 ? 'disabled' : '' ?>>
                                                                            <i class="fa fa-times"></i>
                                                                        </button>
                                                                    </span>
                                                                <?php endif; ?>
                                                            </div>
                                                        <?php endfor; ?>
                                                    </div>
                                                    <button type="button" id="add-option" class="btn btn-default btn-sm">
                                                        <i class="fa fa-plus"></i> Add Option
                                                    </button>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="fa fa-plus-circle"></i> Add Question
                                                    </button>
                                                </div>
                                            </form>
                                            
                                            <?php if (!empty($manualQuestions)): ?>
                                                <hr>
                                                <h4>Your Questions</h4>
                                                <div class="table-responsive">
                                                    <table class="question-table">
                                                        <thead>
                                                            <tr>
                                                                <th>Question</th>
                                                                <th>Type</th>
                                                                <th>Difficulty</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($manualQuestions as $i => $q): ?>
                                                                <tr>
                                                                    <td><?= htmlspecialchars($q['text']) ?></td>
                                                                    <td>MCQ</td>
                                                                    <td><?= ucfirst($q['difficulty']) ?></td>
                                                                    <td>
                                                                        <a href="<?= site_url("admin/aigeneration/delete_manual/$i?type=$activeTab") ?>" class="btn btn-xs btn-danger">
                                                                            <i class="fa fa-trash"></i> Delete
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            

                            <?php if (!empty($allQuestions)): ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="box box-info">
                                            <div class="box-header with-border">
                                                <h3 class="box-title">
                                                    <i class="fa fa-list"></i> Questions
                                                </h3>
                                            </div>
                                            <div class="box-body">
                                                <form id="questions-form" method="post" action="<?= site_url('admin/aigeneration/update_selected') ?>">
                                                    <input type="hidden" name="type" value="<?= $activeTab ?>">
                                                    <div class="table-responsive">
                                                        <table class="question-table">
                                                            <thead>
                                                                <tr>
                                                                    <th width="5%">
                                                                        <input type="checkbox" id="select-all-questions">
                                                                    </th>
                                                                    <th width="40%">Question</th>
                                                                    <th width="15%">Type</th>
                                                                    <th width="15%">Difficulty</th>
                                                                    <th width="10%">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($allQuestions as $i => $q): 
                                                                    $isArray = is_array($q);
                                                                    $isObject = is_object($q);
                                                                    $listKey = $isArray ? ($q['list_key'] ?? null) : ($isObject ? ($q->list_key ?? null) : null);
                                                                    if ($listKey === null) {
                                                                        $idPrefix = ($isArray ? ($q['is_ai_generated'] ?? false) : ($isObject ? ($q->is_ai_generated ?? false) : false)) ? 'auto' : 'manual';
                                                                        $listKey = "{$idPrefix}_{$i}";
                                                                    }
                                                                    $isChecked = in_array($listKey, $selectedQuestions) ? 'checked' : '';
                                                                    $questionText = $isArray ? ($q['text'] ?? '') : ($isObject ? ($q->text ?? '') : '');
                                                                    $questionType = $isArray ? ($q['type'] ?? '') : ($isObject ? ($q->type ?? '') : '');
                                                                    $questionDifficulty = $isArray ? ($q['difficulty'] ?? '') : ($isObject ? ($q->difficulty ?? '') : '');
                                                                    $source = ($isArray ? ($q['is_ai_generated'] ?? false) : ($isObject ? ($q->is_ai_generated ?? false) : false)) ? 'AI Generated' : 'Manual';
                                                                ?>
                                                                    <tr class="<?= $isChecked ? 'selected-question' : '' ?>">
                                                                        <td>
                                                                            <input type="checkbox" name="selected_questions[]" 
                                                                                   value="<?= htmlspecialchars($listKey) ?>" <?= $isChecked ?>>
                                                                        </td>
                                                                        <td><?= htmlspecialchars($questionText) ?></td>
                                                                        <td><?= ucfirst($questionType) ?></td>
                                                                        <td><?= ucfirst($questionDifficulty) ?></td>
                                                                        <td>
                                                                            <button type="button" class="btn btn-xs btn-info view-question" data-question='<?= json_encode($q) ?>'>
                                                                                <i class="fa fa-eye"></i> View
                                                                            </button>
                                                                        </td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    
                                                    <div class="form-group" style="margin-top: 20px;">
                                                        <button type="submit" class="btn btn-primary">
                                                            <i class="fa fa-save"></i> Update Selected Questions
                                                        </button>
                                                        <button type="submit" name="save_assessment" formaction="<?= site_url('admin/aigeneration/save_assessment') ?>" 
                                                            class="btn btn-success">
                                                            <i class="fa fa-save"></i> Save Assessment
                                                        </button>
                                                        <button type="button" id="clear-selected" class="btn btn-danger">
                                                            <i class="fa fa-trash"></i> Clear Selected
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php 
                            $finalQuestions = [];
                            foreach ($selectedQuestions as $selected) {
                                list($type, $index) = explode('_', $selected);
                                if ($type === 'auto' && isset($autoQuestions[$index])) {
                                    $finalQuestions[] = $autoQuestions[$index];
                                } elseif ($type === 'manual' && isset($manualQuestions[$index])) {
                                    $finalQuestions[] = $manualQuestions[$index];
                                }
                            }
                            ?>

                            <?php if (!empty($finalQuestions)): ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="box box-success">
                                            <div class="box-header with-border">
                                                <h3 class="box-title">
                                                    <i class="fa fa-check-circle"></i> Selected Questions (<?= count($finalQuestions) ?>)
                                                </h3>
                                            </div>
                                            <div class="box-body">
                                                <div class="table-responsive">
                                                    <table class="question-table">
                                                        <thead>
                                                            <tr>
                                                                <th width="5%">#</th>
                                                                <th width="40%">Question</th>
                                                                <th width="15%">Type</th>
                                                                <th width="15%">Difficulty</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($finalQuestions as $i => $q): ?>
                                                                <tr>
                                                                    <td><?= $i + 1 ?></td>
                                                                    <td><?= htmlspecialchars($q['text']) ?></td>
                                                                    <td><?= ucfirst($q['type']) ?></td>
                                                                    <td><?= ucfirst($q['difficulty']) ?></td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                
                                                <div class="form-group" style="margin-top: 20px;">
                                                    <form method="post" action="<?= site_url('admin/aigeneration/download') ?>">
                                                        <button type="submit" name="download" class="btn btn-primary">
                                                            <i class="fa fa-download"></i> Download <?= ucfirst($activeTab) ?>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                           
                            <div class="modal fade" id="questionModal" tabindex="-1" role="dialog" aria-labelledby="questionModalLabel">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                            <h4 class="modal-title" id="questionModalLabel">Question Details</h4>
                                        </div>
                                        <div class="modal-body">
                                            <div id="questionDetails">
                                                <div class="modal-question" id="modalQuestionText"></div>
                                                
                                                <div class="modal-options" id="modalOptionsContainer" style="display:none;">
                                                    <h5>Options:</h5>
                                                    <div id="modalOptionsList"></div>
                                                </div>
                                                
                                                <div class="modal-meta">
                                                    <div class="meta-item">
                                                        <span class="meta-label">Type:</span>
                                                        <span id="modalQuestionType"></span>
                                                    </div>
                                                    <div class="meta-item">
                                                        <span class="meta-label">Difficulty:</span>
                                                        <span id="modalQuestionDifficulty"></span>
                                                    </div>
                                                    <div class="meta-item">
                                                        <span class="meta-label">Subject:</span>
                                                        <span id="modalQuestionSubject"></span>
                                                    </div>
                                                    <div class="meta-item">
                                                        <span class="meta-label">Grade:</span>
                                                        <span id="modalQuestionGrade"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <script>
                            $(document).ready(function() {
                                $('#add-topic').click(function() {
                                    const container = $('#topics-container');
                                    const newRow = $(`
                                        <div class="row topic-row" style="margin-bottom: 10px;">
                                            <div class="col-xs-5">
                                                <input type="text" name="topics[]" class="form-control" placeholder="Topic" required>
                                            </div>
                                            <div class="col-xs-5">
                                                <input type="number" name="topic_counts[]" class="form-control" min="1" max="20" value="5" required>
                                            </div>
                                            <div class="col-xs-2">
                                                <button type="button" class="btn btn-danger remove-topic">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    `);
                                    container.append(newRow);
                                });

                                $('#add-option').click(function() {
                                    const optionCount = $('.option-input').length;
                                    const newOption = $(`
                                        <div class="input-group option-input" style="margin-bottom: 5px;">
                                            <span class="input-group-addon">
                                                <input type="radio" name="correct_option" value="${optionCount}">
                                            </span>
                                            <input type="text" name="options[]" class="form-control" placeholder="Option ${String.fromCharCode(65 + optionCount)}">
                                            <span class="input-group-btn">
                                                <button type="button" class="btn btn-danger remove-option">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </span>
                                        </div>
                                    `);
                                    $('#option-inputs').append(newOption);
                                });

                                $(document).on('click', '.remove-topic', function() {
                                    if ($('#topics-container > .topic-row').length > 1) {
                                        $(this).closest('.topic-row').remove();
                                    } else {
                                        alert('At least one topic is required');
                                    }
                                });

                                $(document).on('click', '.remove-option', function() {
                                    if ($('.option-input').length > 2) {
                                        $(this).closest('.option-input').remove();
                                        $('.option-input').each(function(index) {
                                            $(this).find('input[type="radio"]').val(index);
                                        });
                                    } else {
                                        alert('At least two options are required for MCQs');
                                    }
                                });

                               
                                $('#select-all-questions').change(function() {
                                    $('input[name="selected_questions[]"]').prop('checked', $(this).prop('checked'));
                                    $('input[name="selected_questions[]"]').trigger('change');
                                });

                                
                                $(document).on('change', 'input[name="selected_questions[]"]', function() {
                                    var allChecked = $('input[name="selected_questions[]"]:checked').length === $('input[name="selected_questions[]"]').length;
                                    $('#select-all-questions').prop('checked', allChecked);
                                    
                                    var row = $(this).closest('tr');
                                    if ($(this).is(':checked')) {
                                        row.addClass('selected-question');
                                    } else {
                                        row.removeClass('selected-question');
                                    }
                                });

                                
                                $(document).on('click', '.view-question', function() {
                                    const question = $(this).data('question');
                                    
                                   
                                    $('#modalQuestionText').text(question.text);
                                    $('#modalQuestionType').text(question.type.charAt(0).toUpperCase() + question.type.slice(1));
                                    $('#modalQuestionDifficulty').text(question.difficulty.charAt(0).toUpperCase() + question.difficulty.slice(1));
                                    $('#modalQuestionSubject').text(question.subject || 'N/A');
                                    $('#modalQuestionGrade').text(question.grade || 'N/A');
                                    $('#modalQuestionSource').text(question.is_ai_generated ? 'AI Generated' : 'Manual');
                                    
                                   
                                    if (question.type === 'mcq' && question.options && question.options.length > 0) {
                                        $('#modalOptionsContainer').show();
                                        $('#modalOptionsList').empty();
                                        
                                        question.options.forEach((opt, i) => {
                                            const isCorrect = (i === question.correct_option);
                                            const optionDiv = $(`
                                                <div class="modal-option ${isCorrect ? 'correct' : ''}">
                                                    <strong>${String.fromCharCode(65 + i)}.</strong> ${opt}
                                                    ${isCorrect ? ' <span class="text-success">(Correct Answer)</span>' : ''}
                                                </div>
                                            `);
                                            $('#modalOptionsList').append(optionDiv);
                                        });
                                    } else {
                                        $('#modalOptionsContainer').hide();
                                    }
                                    
                                    $('#questionModal').modal('show');
                                });
                                
                                $('#clear-session').click(function() {
                                    if (confirm('Are you sure you want to clear all data? This cannot be undone.')) {
                                        window.location.href = "<?= site_url('admin/aigeneration/clear_session?type=') ?>" + "<?= $activeTab ?>";
                                    }
                                });

                                $('#clear-selected').click(function() {
                                    if (confirm('Are you sure you want to clear all selected questions?')) {
                                        window.location.href = "<?= site_url('admin/aigeneration/clear_selected?type=') ?>" + "<?= $activeTab ?>";
                                    }
                                });

                                
                                $('input[name="selected_questions[]"]').each(function() {
                                    if ($(this).is(':checked')) {
                                        $(this).closest('tr').addClass('selected-question');
                                    }
                                });
                            });
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>