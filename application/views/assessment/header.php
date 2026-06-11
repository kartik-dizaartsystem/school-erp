<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management - Assessment Generator</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .tab-active {
            border-bottom: 3px solid #4f46e5;
            color: #4f46e5;
            font-weight: 600;
        }
        .question-card {
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .question-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .selected-question {
            border-left: 4px solid #4f46e5;
            background-color: #f5f3ff;
        }
        .option-input {
            margin-bottom: 8px;
        }
        .datepicker {
            z-index: 10000 !important;
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php $this->load->view('sidebar'); ?>
    
    <div class="ml-64 p-4">
        <div class="container mx-auto px-4 py-8 max-w-6xl">
            <?php if ($this->session->flashdata('error')): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                    <p><?= htmlspecialchars($this->session->flashdata('error')) ?></p>
                </div>
            <?php endif; ?>
            
            <?php if ($this->session->flashdata('success')): ?>
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                    <p><?= htmlspecialchars($this->session->flashdata('success')) ?></p>
                </div>
            <?php endif; ?>