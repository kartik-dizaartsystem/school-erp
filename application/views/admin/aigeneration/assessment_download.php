<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($assessment['title']) ?></title>
    <style>
        body { font-family: Arial; margin: 2cm; }
        .header { text-align: center; margin-bottom: 30px; }
        .title { font-size: 24px; font-weight: bold; }
        .subtitle { font-size: 18px; margin-top: 10px; }
        .info { margin-top: 15px; font-size: 14px; }
        .question { margin-bottom: 25px; page-break-inside: avoid; }
        .question-number { font-weight: bold; }
        .options { margin-left: 20px; margin-top: 5px; }
        .option { margin-bottom: 5px; }
        .answer-space { margin-top: 15px; min-height: 30px; border-bottom: 1px solid #000; }
        .footer { margin-top: 50px; font-size: 14px; text-align: center; }
        .question-type { font-style: italic; color: #555; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title"><?= htmlspecialchars($assessment['title']) ?></div>
        <div class="subtitle"><?= htmlspecialchars($assessment['subject']) ?> - <?= htmlspecialchars($assessment['grade']) ?></div>
        <div class="info">
            Type: <?= ucfirst($assessment['assessment_type']) ?> | 
            Date: <?= date('F j, Y', strtotime($assessment['created_at'])) ?> | 
            Teacher: <?= htmlspecialchars($assessment['teacher_name']) ?>
        </div>
    </div>

    <?php foreach ($questions as $i => $q): ?>
    <div class="question">
        <span class="question-number"><?= $i + 1 ?>.</span>
        <span class="question-text"><?= htmlspecialchars($q['question_text']) ?></span>

        <?php if ($q['question_type'] === 'mcq' && !empty($q['options'])): ?>
            <?php $options = json_decode($q['options']); ?>
            <div class="options">
                <?php foreach ($options as $j => $opt): ?>
                    <div class="option">
                        <?= chr(65 + $j) ?>) <?= htmlspecialchars($opt) ?>
                        <?= ($j == $q['correct_option']) ? ' (Correct)' : '' ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="answer-space"></div>
    </div>
    <?php endforeach; ?>

    <div class="footer">
        <p>End of <?= ucfirst($assessment['assessment_type']) ?></p>
    </div>
</body>
</html>