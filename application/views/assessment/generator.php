<div class="bg-white rounded-xl shadow-md overflow-hidden p-6 mb-8">
    <!-- Back Button -->
    <div class="mb-4">
        <a href="<?= site_url('dashboard') ?>" class="text-indigo-600 hover:text-indigo-800">
            <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
        </a>
    </div>
    
    <h1 class="text-3xl font-bold text-center text-indigo-700 mb-2">
        <i class="fas fa-tasks mr-2"></i>Assessment Generator
    </h1>
    
    <!-- Tabs -->
    <div class="flex border-b border-gray-200 mb-6">
        <a href="<?= site_url('assessment/index/test') ?>" class="px-4 py-2 font-medium <?= $active_tab === 'test' ? 'tab-active' : 'text-gray-500 hover:text-gray-700' ?>">
            <i class="fas fa-file-alt mr-2"></i>Test Generator
        </a>
        <a href="<?= site_url('assessment/index/homework') ?>" class="px-4 py-2 font-medium <?= $active_tab === 'homework' ? 'tab-active' : 'text-gray-500 hover:text-gray-700' ?>">
            <i class="fas fa-book mr-2"></i>Homework Generator
        </a>
        <a href="<?= site_url('assessment/index/past') ?>" class="px-4 py-2 font-medium <?= $active_tab === 'past' ? 'tab-active' : 'text-gray-500 hover:text-gray-700' ?>">
            <i class="fas fa-history mr-2"></i>Past Questions
        </a>
    </div>
    
    <?php if ($active_tab === 'test' || $active_tab === 'homework'): ?>
        <!-- Test/Homework Generator Content -->
        <?php $this->load->view('assessment/generator_form', [
            'active_tab' => $active_tab,
            'subjects' => $subjects,
            'grades' => $grades,
            'teachers' => $teachers
        ]); ?>
    <?php elseif ($active_tab === 'past'): ?>
        <!-- Past Assessments Content -->
        <?php $this->load->view('assessment/past_assessments', [
            'past_assessments' => $past_assessments,
            'subjects' => $subjects,
            'grades' => $grades,
            'teachers' => $teachers
        ]); ?>
    <?php endif; ?>
</div>