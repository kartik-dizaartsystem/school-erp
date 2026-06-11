<div class="container">
    <h1>Select Questions for Test</h1>
    
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger">
            <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>
    
    <div class="card mb-4">
        <div class="card-header">
            <h3>Test Parameters</h3>
        </div>
        <div class="card-body">
            <p><strong>Subject:</strong> <?= html_escape($testParams['subject']) ?></p>
            <p><strong>Grade:</strong> <?= html_escape($testParams['grade']) ?></p>
            <p><strong>Difficulty:</strong> <?= ucfirst($testParams['difficulty']) ?></p>
        </div>
    </div>
    
    <form method="post" action="<?= site_url('testgenerator/save_test') ?>">
        <div class="card mb-4">
            <div class="card-header">
                <h3>AI Generated Questions</h3>
            </div>
            <div class="card-body">
                <?php if (empty($autoQuestions)): ?>
                    <p>No AI generated questions available.</p>
                <?php else: ?>
                    <div class="list-group">
                        <?php foreach ($autoQuestions as $i => $question): ?>
                            <div class="list-group-item">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                        name="selected[]" value="auto_<?= $i ?>"
                                        id="auto_<?= $i ?>"
                                        <?= in_array("auto_$i", $selectedQuestions) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="auto_<?= $i ?>">
                                        <?= html_escape($question['text']) ?>
                                        <span class="badge badge-info">
                                            <?= ucfirst($question['type']) ?>
                                        </span>
                                        <span class="badge badge-secondary">
                                            <?= ucfirst($question['difficulty']) ?>
                                        </span>
                                    </label>
                                </div>
                                <?php if ($question['type'] === 'mcq' && !empty($question['options'])): ?>
                                    <div class="pl-4 mt-2">
                                        <?php foreach ($question['options'] as $j => $option): ?>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" 
                                                    name="correct_auto_<?= $i ?>" 
                                                    id="option_auto_<?= $i ?>_<?= $j ?>"
                                                    value="<?= $j ?>">
                                                <label class="form-check-label" for="option_auto_<?= $i ?>_<?= $j ?>">
                                                    <?= html_escape($option) ?>
                                                </label>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header">
                <h3>Manual Questions</h3>
            </div>
            <div class="card-body">
                <form method="post" action="<?= site_url('testgenerator/add_manual_question') ?>">
                    <div class="form-group">
                        <label>Question Text*</label>
                        <textarea name="question_text" class="form-control" rows="3" required></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Question Type*</label>
                                <select name="question_type" class="form-control" required>
                                    <option value="mcq">Multiple Choice</option>
                                    <option value="short">Short Answer</option>
                                    <option value="long">Long Answer</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Difficulty*</label>
                                <select name="difficulty" class="form-control" required>
                                    <option value="easy">Easy</option>
                                    <option value="medium" selected>Medium</option>
                                    <option value="hard">Hard</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div id="mcq-options" class="form-group" style="display: none;">
                        <label>Options (for MCQ)*</label>
                        <div id="options-container">
                            <input type="text" name="options[]" class="form-control mb-2" placeholder="Option 1">
                            <input type="text" name="options[]" class="form-control mb-2" placeholder="Option 2">
                            <input type="text" name="options[]" class="form-control mb-2" placeholder="Option 3">
                            <input type="text" name="options[]" class="form-control mb-2" placeholder="Option 4">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Add Manual Question</button>
                </form>
                
                <?php if (!empty($manualQuestions)): ?>
                    <hr>
                    <div class="list-group mt-4">
                        <?php foreach ($manualQuestions as $i => $question): ?>
                            <div class="list-group-item">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                        name="selected[]" value="manual_<?= $i ?>"
                                        id="manual_<?= $i ?>"
                                        <?= in_array("manual_$i", $selectedQuestions) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="manual_<?= $i ?>">
                                        <?= html_escape($question['text']) ?>
                                        <span class="badge badge-info">
                                            <?= ucfirst($question['type']) ?>
                                        </span>
                                        <span class="badge badge-secondary">
                                            <?= ucfirst($question['difficulty']) ?>
                                        </span>
                                    </label>
                                </div>
                                <?php if ($question['type'] === 'mcq' && !empty($question['options'])): ?>
                                    <div class="pl-4 mt-2">
                                        <?php foreach ($question['options'] as $j => $option): ?>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" 
                                                    name="correct_manual_<?= $i ?>" 
                                                    id="option_manual_<?= $i ?>_<?= $j ?>"
                                                    value="<?= $j ?>">
                                                <label class="form-check-label" for="option_manual_<?= $i ?>_<?= $j ?>">
                                                    <?= html_escape($option) ?>
                                                </label>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="text-center">
            <button type="submit" class="btn btn-success btn-lg">Save Test</button>
        </div>
    </form>
</div>

<script>
$(document).ready(function() {
    // Show/hide MCQ options based on question type
    $('[name="question_type"]').change(function() {
        if ($(this).val() === 'mcq') {
            $('#mcq-options').show();
        } else {
            $('#mcq-options').hide();
        }
    }).trigger('change');
});
</script>