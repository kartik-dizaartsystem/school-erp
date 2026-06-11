<div class="container">
    <h1>Test Generator</h1>
    
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger">
            <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>
    
    <form method="post" action="<?= site_url('testgenerator/generate_questions') ?>">
        <div class="form-group">
            <label>Subject*</label>
            <select name="subject" class="form-control" required>
                <?php foreach ($subjects as $subject): ?>
                    <option value="<?= html_escape($subject) ?>"><?= html_escape($subject) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Grade*</label>
            <select name="grade" class="form-control" required>
                <?php foreach ($grades as $grade): ?>
                    <option value="<?= html_escape($grade) ?>"><?= html_escape($grade) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Teacher</label>
            <select name="teacher_id" class="form-control">
                <option value="">-- Select Teacher --</option>
                <?php foreach ($teachers as $teacher): ?>
                    <option value="<?= $teacher['id'] ?>"><?= html_escape($teacher['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Difficulty*</label>
            <select name="difficulty" class="form-control" required>
                <option value="easy">Easy</option>
                <option value="medium" selected>Medium</option>
                <option value="hard">Hard</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Default Question Type</label>
            <select name="question_type" class="form-control">
                <option value="mcq">Multiple Choice</option>
                <option value="short">Short Answer</option>
                <option value="long">Long Answer</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Topics*</label>
            <div id="topics-container">
                <div class="topic-row row mb-2">
                    <div class="col-md-6">
                        <input type="text" name="topics[]" class="form-control" placeholder="Topic" required>
                    </div>
                    <div class="col-md-4">
                        <input type="number" name="topic_counts[]" class="form-control" min="1" value="5" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger remove-topic">Remove</button>
                    </div>
                </div>
            </div>
            <button type="button" id="add-topic" class="btn btn-secondary">Add Topic</button>
        </div>
        
        <button type="submit" class="btn btn-primary">Generate Questions</button>
    </form>
</div>

<script>
$(document).ready(function() {
    // Add topic row
    $('#add-topic').click(function() {
        const newRow = `
            <div class="topic-row row mb-2">
                <div class="col-md-6">
                    <input type="text" name="topics[]" class="form-control" placeholder="Topic" required>
                </div>
                <div class="col-md-4">
                    <input type="number" name="topic_counts[]" class="form-control" min="1" value="5" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove-topic">Remove</button>
                </div>
            </div>
        `;
        $('#topics-container').append(newRow);
    });
    
    // Remove topic row
    $(document).on('click', '.remove-topic', function() {
        if ($('.topic-row').length > 1) {
            $(this).closest('.topic-row').remove();
        } else {
            alert('At least one topic is required');
        }
    });
});
</script>