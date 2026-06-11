<?php
// Get session data
$params = $this->session->userdata('params') ?: [];
$auto_questions = $this->session->userdata('auto_questions') ?: [];
$manual_questions = $this->session->userdata('manual_questions') ?: [];
$selected_questions = $this->session->userdata('selected_questions') ?: [];

// Combine all questions for display
$all_questions = [];
foreach ($auto_questions as $index => $q) {
    $q['index'] = $index;
    $q['id'] = 'auto_' . $index;
    $q['is_ai_generated'] = true;
    // Ensure type is set
    if (!isset($q['type']) || empty($q['type'])) {
        $q['type'] = 'short';
    }
    $all_questions[] = $q;
}
foreach ($manual_questions as $index => $q) {
    $q['index'] = $index;
    $q['id'] = 'manual_' . $index;
    $q['is_ai_generated'] = false;
    // Ensure type is set for manual questions
    if (!isset($q['type']) || empty($q['type'])) {
        $q['type'] = 'short';
    }
    $all_questions[] = $q;
}
?>

<!-- AI Question Generation Form -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-4">
        <i class="fas fa-magic mr-2"></i>Generate AI Questions
    </h2>
    
    <form method="post" action="<?= site_url('assessment/generate') ?>">
        <input type="hidden" name="type" value="<?= $active_tab ?>">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                <input type="text" name="title" value="<?= htmlspecialchars($params['title'] ?? '') ?>" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Subject *</label>
                <select name="subject_id" class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                    <option value="">Select Subject</option>
                    <?php foreach ($subjects as $subject): ?>
                        <option value="<?= $subject['id'] ?>" 
                            <?= (isset($params['subject_id']) && $params['subject_id'] == $subject['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($subject['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Grade *</label>
                <select name="grade_id" class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                    <option value="">Select Grade</option>
                    <?php foreach ($grades as $grade): ?>
                        <option value="<?= $grade['id'] ?>" 
                            <?= (isset($params['grade_id']) && $params['grade_id'] == $grade['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($grade['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Teacher *</label>
                <select name="teacher_id" class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                    <option value="">Select Teacher</option>
                    <?php foreach ($teachers as $teacher): ?>
                        <option value="<?= $teacher['id'] ?>" 
                            <?= (isset($params['teacher_id']) && $params['teacher_id'] == $teacher['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($teacher['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Difficulty</label>
                <select name="difficulty" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="easy" <?= (isset($params['difficulty']) && $params['difficulty'] == 'easy') ? 'selected' : '' ?>>Easy</option>
                    <option value="medium" <?= (!isset($params['difficulty']) || $params['difficulty'] == 'medium') ? 'selected' : '' ?>>Medium</option>
                    <option value="hard" <?= (isset($params['difficulty']) && $params['difficulty'] == 'hard') ? 'selected' : '' ?>>Hard</option>
                </select>
            </div>
        </div>
        
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Topics *</label>
            <div id="topics-container" class="space-y-2">
                <?php if (!empty($params['topics'])): ?>
                    <?php foreach ($params['topics'] as $index => $topic): ?>
                        <div class="grid grid-cols-12 gap-2 items-end">
                            <div class="col-span-5">
                                <input type="text" name="topics[]" value="<?= htmlspecialchars($topic) ?>" 
                                    placeholder="Topic" class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                            </div>
                            <div class="col-span-5">
                                <input type="number" name="topic_counts[]" 
                                    value="<?= isset($params['topic_counts'][$index]) ? $params['topic_counts'][$index] : 5 ?>" 
                                    min="1" max="20" placeholder="Count" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                            </div>
                            <div class="col-span-2">
                                <button type="button" class="remove-topic w-full bg-red-500 text-white py-2 px-3 rounded-md">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="grid grid-cols-12 gap-2 items-end">
                        <div class="col-span-5">
                            <input type="text" name="topics[]" placeholder="Topic" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                        </div>
                        <div class="col-span-5">
                            <input type="number" name="topic_counts[]" value="5" min="1" max="20" placeholder="Count" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                        </div>
                        <div class="col-span-2">
                            <button type="button" class="remove-topic w-full bg-red-500 text-white py-2 px-3 rounded-md">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <button type="button" id="add-topic" class="mt-2 bg-blue-500 text-white py-2 px-4 rounded-md">
                <i class="fas fa-plus mr-1"></i>Add Topic
            </button>
        </div>
        
        <button type="submit" class="bg-indigo-600 text-white py-2 px-6 rounded-md hover:bg-indigo-700">
            <i class="fas fa-magic mr-2"></i>Generate Questions
        </button>
    </form>
</div>

<!-- Manual Question Form -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-4">
        <i class="fas fa-pencil-alt mr-2"></i>Add Manual Question
    </h2>
    
    <form method="post" action="<?= site_url('assessment/add_manual') ?>">
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Question Text *</label>
            <textarea name="question_text" rows="3" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md" required></textarea>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Question Type *</label>
                <select name="question_type" id="question-type" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                    <option value="mcq">Multiple Choice (MCQ)</option>
                    <option value="short">Short Answer</option>
                    <option value="long">Long Answer</option>
                    <option value="mixed">Mixed</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Difficulty</label>
                <select name="difficulty" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="easy">Easy</option>
                    <option value="medium" selected>Medium</option>
                    <option value="hard">Hard</option>
                </select>
            </div>
        </div>
        
        <!-- MCQ Options Container -->
        <div id="options-container" class="mb-4" style="display: none;">
            <label class="block text-sm font-medium text-gray-700 mb-2">Options (for MCQ) *</label>
            <div id="option-inputs" class="space-y-2">
                <?php for ($i = 0; $i < 4; $i++): ?>
                    <div class="flex items-center gap-2 option-input">
                        <input type="radio" name="correct_option" value="<?= $i ?>" 
                            <?= $i === 0 ? 'checked' : '' ?> class="mr-2">
                        <input type="text" name="options[]" placeholder="Option <?= chr(65 + $i) ?>" 
                            class="flex-1 px-3 py-2 border border-gray-300 rounded-md">
                        <?php if ($i >= 2): ?>
                            <button type="button" class="remove-option bg-red-500 text-white py-2 px-3 rounded-md">
                                <i class="fas fa-times"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                <?php endfor; ?>
            </div>
            <button type="button" id="add-option" class="mt-2 bg-blue-500 text-white py-2 px-4 rounded-md">
                <i class="fas fa-plus mr-1"></i>Add Option
            </button>
        </div>
        
        <button type="submit" class="bg-green-600 text-white py-2 px-6 rounded-md hover:bg-green-700">
            <i class="fas fa-plus-circle mr-2"></i>Add Question
        </button>
    </form>
    
    <?php if (!empty($manual_questions)): ?>
        <div class="mt-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Your Manual Questions (<?= count($manual_questions) ?>)</h3>
            <div class="space-y-2">
                <?php foreach ($manual_questions as $index => $q): ?>
                    <div class="bg-gray-50 border border-gray-200 rounded p-3">
                        <p class="text-gray-800 font-medium">
                            <?= htmlspecialchars($q['text']) ?>
                        </p>
                        <div class="flex items-center gap-2 mt-2 text-sm">
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">
                                <?= ucfirst(str_replace('_', ' ', $q['type'])) ?>
                            </span>
                            <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded">
                                <?= ucfirst($q['difficulty'] ?? 'medium') ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Questions Display -->
<?php if (!empty($all_questions)): ?>
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            <i class="fas fa-list mr-2"></i>All Questions
        </h2>
        
        <form id="questions-selection-form">
            <div class="space-y-4" id="questions-container">
                <?php foreach ($all_questions as $q): ?>
                    <div class="question-card border border-gray-300 rounded-lg p-4 cursor-pointer 
                        <?= in_array($q['id'], $selected_questions) ? 'selected-question bg-indigo-50 border-indigo-500' : '' ?>"
                        data-id="<?= $q['id'] ?>"
                        data-selected="<?= in_array($q['id'], $selected_questions) ? '1' : '0' ?>">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <p class="text-gray-800 font-medium mb-2">
                                    <?= htmlspecialchars($q['text']) ?>
                                </p>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">
                                        <?= ucfirst(str_replace('_', ' ', isset($q['type']) ? $q['type'] : 'short')) ?>
                                    </span>
                                    <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-sm">
                                        <?= ucfirst($q['difficulty'] ?? 'medium') ?>
                                    </span>
                                    <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-sm">
                                        <?= $q['is_ai_generated'] ? 'AI Generated' : 'Manual' ?>
                                    </span>
                                </div>
                                <?php if (isset($q['type']) && $q['type'] === 'mcq' && !empty($q['options'])): ?>
                                    <div class="mt-2 pl-4">
                                        <?php foreach ($q['options'] as $opt_index => $opt): ?>
                                            <p class="text-sm text-gray-600 mb-1">
                                                <span class="font-medium"><?= chr(65 + $opt_index) ?>.</span> 
                                                <?= htmlspecialchars($opt) ?>
                                                <?php if ($opt_index === ($q['correct_option'] ?? 0)): ?>
                                                    <span class="text-green-600 font-semibold">(Correct)</span>
                                                <?php endif; ?>
                                            </p>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="ml-4">
                                <input type="checkbox" name="selected_questions[]" class="question-checkbox" 
                                    value="<?= htmlspecialchars($q['id']) ?>"
                                    data-id="<?= $q['id'] ?>"
                                    <?= in_array($q['id'], $selected_questions) ? 'checked' : '' ?>>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </form>
        
        <div class="mt-6 flex items-center justify-between">
            <div>
                <p class="text-gray-600">
                    Selected: <span id="selected-count" class="font-bold text-indigo-600">
                        <?= count($selected_questions) ?>
                    </span> questions
                </p>
            </div>
            <div class="flex gap-2">
                <form method="post" action="<?= site_url('assessment/save_assessment') ?>" id="save-assessment-form" class="inline">
                    <!-- Selected questions will be added here by JavaScript -->
                    <button type="button" class="bg-green-600 text-white py-2 px-6 rounded-md hover:bg-green-700" onclick="submitAssessmentForm('save');">
                        <i class="fas fa-save mr-2"></i>Save Assessment
                    </button>
                </form>
                <form method="post" action="<?= site_url('assessment/download') ?>" id="download-assessment-form" class="inline">
                    <!-- Selected questions will be added here by JavaScript -->
                    <button type="button" class="bg-blue-600 text-white py-2 px-6 rounded-md hover:bg-blue-700" onclick="submitAssessmentForm('download');">
                        <i class="fas fa-download mr-2"></i>Download
                    </button>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Selected Questions Summary -->
<?php 
$final_questions = [];
foreach ($selected_questions as $selected_id) {
    foreach ($all_questions as $q) {
        if ($q['id'] === $selected_id) {
            $final_questions[] = $q;
            break;
        }
    }
}
?>

<?php if (!empty($final_questions)): ?>
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            <i class="fas fa-check-circle mr-2"></i>Selected Questions (<?= count($final_questions) ?>)
        </h2>
        
        <div id="selected-questions-container" class="space-y-3">
            <?php foreach ($final_questions as $index => $q): ?>
                <div class="bg-gray-50 border border-gray-200 rounded p-3">
                    <p class="font-medium text-gray-800">
                        <span class="text-indigo-600">Q<?= $index + 1 ?>:</span> 
                        <?= htmlspecialchars($q['text']) ?>
                    </p>
                    <div class="flex items-center gap-2 mt-2 text-sm">
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">
                            <?= ucfirst(str_replace('_', ' ', $q['type'])) ?>
                        </span>
                        <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded">
                            <?= ucfirst($q['difficulty'] ?? 'medium') ?>
                        </span>
                        <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded">
                            <?= $q['is_ai_generated'] ? 'AI Generated' : 'Manual' ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<script>
$(document).ready(function() {
    // Toggle MCQ options visibility
    $('#question-type').change(function() {
        const isMCQ = $(this).val() === 'mcq';
        $('#options-container').toggle(isMCQ);
        if (isMCQ) {
            // For MCQ, make options required
            $('#options-container input[name="options[]"]').each(function() {
                if ($(this).val().trim() !== '') {
                    $(this).attr('required', true);
                }
            });
        } else {
            // For non-MCQ, remove required and clear options
            $('#options-container input[name="options[]"]').removeAttr('required');
            $('#options-container input[name="options[]"]').val('');
        }
    }).trigger('change');
    
    // Validate form before submission
    $('form[action*="add_manual"]').on('submit', function(e) {
        const questionType = $('#question-type').val();
        const questionText = $('textarea[name="question_text"]').val().trim();
        
        if (!questionText) {
            e.preventDefault();
            alert('Please enter question text');
            return false;
        }
        
        if (questionType === 'mcq') {
            // Check if at least 2 options are filled
            const filledOptions = [];
            $('#options-container input[name="options[]"]').each(function() {
                const val = $(this).val().trim();
                if (val) {
                    filledOptions.push(val);
                }
            });
            
            if (filledOptions.length < 2) {
                e.preventDefault();
                alert('MCQ questions require at least 2 options');
                return false;
            }
        }
    });
    
    // Add topic
    $('#add-topic').click(function() {
        const container = $('#topics-container');
        const newRow = $(`
            <div class="grid grid-cols-12 gap-2 items-end">
                <div class="col-span-5">
                    <input type="text" name="topics[]" placeholder="Topic" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                </div>
                <div class="col-span-5">
                    <input type="number" name="topic_counts[]" value="5" min="1" max="20" placeholder="Count" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md" required>
                </div>
                <div class="col-span-2">
                    <button type="button" class="remove-topic w-full bg-red-500 text-white py-2 px-3 rounded-md">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `);
        container.append(newRow);
    });
    
    // Remove topic
    $(document).on('click', '.remove-topic', function() {
        if ($('#topics-container > div').length > 1) {
            $(this).closest('.grid').remove();
        } else {
            alert('At least one topic is required');
        }
    });
    
    // Add option
    $('#add-option').click(function() {
        const optionCount = $('.option-input').length;
        const newOption = $(`
            <div class="flex items-center gap-2 option-input">
                <input type="radio" name="correct_option" value="${optionCount}" class="mr-2">
                <input type="text" name="options[]" placeholder="Option ${String.fromCharCode(65 + optionCount)}" 
                    class="flex-1 px-3 py-2 border border-gray-300 rounded-md">
                <button type="button" class="remove-option bg-red-500 text-white py-2 px-3 rounded-md">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `);
        $('#option-inputs').append(newOption);
    });
    
    // Remove option
    $(document).on('click', '.remove-option', function() {
        if ($('.option-input').length > 2) {
            $(this).closest('.option-input').remove();
            // Update radio button values
            $('.option-input').each(function(index) {
                $(this).find('input[type="radio"]').val(index);
            });
        } else {
            alert('At least two options are required for MCQs');
        }
    });
    
    // Toggle question selection when clicking on card
    $(document).on('click', '.question-card', function(e) {
        // Don't toggle if clicking on checkbox (checkbox handles its own change event)
        if ($(e.target).is('input[type="checkbox"]') || $(e.target).closest('input[type="checkbox"]').length) {
            return;
        }
        
        const checkbox = $(this).find('.question-checkbox');
        checkbox.prop('checked', !checkbox.prop('checked'));
        checkbox.trigger('change');
    });
    
    // Function to submit assessment form
    function submitAssessmentForm(actionType) {
        // Get all checked checkboxes from the questions selection form
        const checkedBoxes = $('#questions-selection-form .question-checkbox:checked');
        const selectedQuestions = [];
        
        console.log('Found checked boxes: ' + checkedBoxes.length);
        
        checkedBoxes.each(function() {
            const val = $(this).val();
            if (val) {
                selectedQuestions.push(val);
                console.log('Added question ID: ' + val);
            }
        });
        
        console.log('Selected questions: ' + selectedQuestions.join(', '));
        
        if (selectedQuestions.length === 0) {
            alert('Please select at least one question before ' + (actionType === 'save' ? 'saving' : 'downloading') + '.');
            return false;
        }
        
        // Get the appropriate form
        const form = actionType === 'save' ? $('#save-assessment-form') : $('#download-assessment-form');
        
        // Clear existing hidden inputs
        form.find('input[name="selected_questions[]"]').remove();
        
        // Add selected questions as hidden inputs
        selectedQuestions.forEach(function(qId) {
            const input = $('<input>').attr({
                type: 'hidden',
                name: 'selected_questions[]',
                value: qId
            });
            form.append(input);
        });
        
        console.log('Form prepared with ' + selectedQuestions.length + ' questions');
        
        // Update session via AJAX before form submission (optional, not blocking)
        $.ajax({
            url: '<?= site_url("assessment/update_selected") ?>',
            type: 'POST',
            data: {
                selected_questions: selectedQuestions
            },
            async: false, // Wait for this to complete
            success: function(response) {
                console.log('Session updated successfully');
            },
            error: function(xhr, status, error) {
                console.warn('Failed to update session: ' + error);
                // Continue anyway
            }
        });
        
        // Submit the form
        console.log('Submitting form...');
        form.submit();
        return true;
    }
    
    // Update selected count when checkboxes change
    function updateSelectedCount() {
        const checkedCount = $('.question-checkbox:checked').length;
        $('#selected-count').text(checkedCount);
    }
    
    // Handle checkbox changes
    $(document).on('change', '.question-checkbox', function() {
        const questionId = $(this).val();
        const isChecked = $(this).is(':checked');
        const card = $(`.question-card[data-id="${questionId}"]`);
        
        // Update UI
        if (isChecked) {
            card.addClass('selected-question bg-indigo-50 border-indigo-500');
            card.attr('data-selected', '1');
        } else {
            card.removeClass('selected-question bg-indigo-50 border-indigo-500');
            card.attr('data-selected', '0');
        }
        
        // Update selected count
        updateSelectedCount();
        
        // Update session via AJAX
        $.ajax({
            url: '<?= site_url("assessment/toggle_question") ?>',
            type: 'POST',
            data: {
                question_id: questionId
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    console.log('Question selection updated');
                }
            },
            error: function() {
                console.warn('Failed to update session');
            }
        });
    });
    
    // Initialize selected count
    updateSelectedCount();
});
</script>

