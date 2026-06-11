<div class="document-header">
    <div class="document-title"><?= strtoupper(htmlspecialchars($assessment['title'])) ?></div>
    <div class="document-subtitle">Assessment Document</div>
</div>

<div class="assessment-info">
    <div class="info-block">
        <div><span class="info-label">Subject:</span> <?= htmlspecialchars($assessment['subject']) ?></div>
        <div><span class="info-label">Grade:</span> <?= htmlspecialchars($assessment['grade']) ?></div>
    </div>
    <div class="info-block">
        <div><span class="info-label">Teacher:</span> <?= htmlspecialchars($assessment['teacher_name']) ?></div>
        <div><span class="info-label">Date:</span> <?= date('F j, Y', strtotime($assessment['created_at'])) ?></div>
    </div>
    <div class="info-block">
        <div><span class="info-label">Type:</span> <?= ucfirst($assessment['assessment_type']) ?></div>
    </div>
</div>

<div class="questions-header">QUESTIONS</div>

<?php foreach ($questions as $i => $q): ?>
<div class="question-item">
    <div>
        <span class="question-number"><?= ($i + 1) ?></span>
        <span class="question-text"><?= nl2br(htmlspecialchars($q['question_text'])) ?></span>
    </div>
    
    <?php if ($q['question_type'] === 'mcq' && !empty($q['options'])): ?>
        <?php $options = json_decode($q['options']); ?>
        <ul class="options-list">
            <?php foreach ($options as $j => $opt): ?>
                <li class="option-item <?= $j == $q['correct_option'] ? 'correct-answer' : '' ?>">
                    <?= htmlspecialchars($opt) ?>
                    <?= $j == $q['correct_option'] ? ' (Correct)' : '' ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
<?php endforeach; ?>