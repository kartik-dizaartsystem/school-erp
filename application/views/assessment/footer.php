        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script>
        // Initialize datepicker
        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true
        });
        
        // Rest of your JavaScript from the original file
        // (Toggling questions, adding topics, etc.)
    </script>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Toggle MCQ options
        $('#question-type').change(function() {
            $('#options-container').toggleClass('hidden', $(this).val() !== 'mcq');
        }).trigger('change');

        // Add/remove topic fields
        $('#add-topic').click(function() {
            const container = $('#topics-container');
            const newRow = $(`
                <div class="grid grid-cols-12 gap-3 items-end">
                    <div class="col-span-5">
                        <input type="text" name="topics[]" placeholder="Topic" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                    </div>
                    <div class="col-span-5">
                        <input type="number" name="topic_counts[]" min="1" max="20" required value="5"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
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

        $(document).on('click', '.remove-topic', function() {
            if ($('#topics-container > div').length > 1) {
                $(this).closest('div.grid').remove();
            } else {
                alert('At least one topic is required');
            }
        });

        // Toggle question selection with AJAX and update UI
        $(document).on('click', '.question-card', function() {
            const questionId = $(this).data('id');
            const card = $(this);
            
            $.ajax({
                url: window.location.href,
                type: 'POST',
                data: {
                    toggle_question: true,
                    question_id: questionId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Toggle the visual selection
                        card.toggleClass('selected-question');
                        
                        // Update the selected questions section
                        updateSelectedQuestions(response.selectedQuestions);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error toggling question:', error);
                }
            });
        });

        // Function to update the selected questions display
        function updateSelectedQuestions(selectedQuestions) {
            // Get all questions (auto and manual)
            const allQuestions = [];
            
            // Add auto-generated questions
            $('#auto-questions-container .question-card').each(function() {
                const id = $(this).data('id');
                const text = $(this).find('> div > span:first').text();
                const type = $(this).find('.bg-blue-100').text();
                const difficulty = $(this).find('.bg-purple-100').text();
                
                const options = [];
                $(this).find('.mt-2.pl-4 p').each(function() {
                    options.push($(this).text());
                });
                
                allQuestions.push({
                    id: id,
                    text: text,
                    type: type,
                    difficulty: difficulty,
                    options: options,
                    is_ai_generated: true
                });
            });
            
            // Add manual questions
            $('#manual-questions-container .question-card').each(function() {
                const id = $(this).data('id');
                const text = $(this).find('> div > span:first').text();
                const type = $(this).find('.bg-blue-100').text();
                const difficulty = $(this).find('.bg-purple-100').text();
                
                const options = [];
                $(this).find('.mt-2.pl-4 p').each(function() {
                    options.push($(this).text());
                });
                
                allQuestions.push({
                    id: id,
                    text: text,
                    type: type,
                    difficulty: difficulty,
                    options: options,
                    is_ai_generated: false
                });
            });
            
            // Filter to only selected questions
            const finalQuestions = allQuestions.filter(q => selectedQuestions.includes(q.id));
            
            // Update the count
            $('h2 i.fa-check-circle').parent().find('span').remove();
            $('h2 i.fa-check-circle').parent().append(`<span>(${finalQuestions.length})</span>`);
            
            // Update the questions list
            const questionsContainer = $('#selected-questions-container');
            const emptyMessage = $('#empty-selection-message');
            const actionButtons = $('#action-buttons');
            
            questionsContainer.empty();
            
            if (finalQuestions.length > 0) {
                emptyMessage.addClass('hidden');
                actionButtons.removeClass('hidden');
                
                finalQuestions.forEach((q, index) => {
                    const questionHtml = `
                        <div class="bg-white p-4 rounded-md shadow-sm border border-gray-200">
                            <p class="font-medium">
                                <span class="text-indigo-600">Q${index + 1}:</span> ${q.text}
                            </p>
                            <div class="flex items-center mt-2 text-sm text-gray-500">
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded mr-2">
                                    ${q.type}
                                </span>
                                <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded mr-2">
                                    ${q.difficulty}
                                </span>
                                <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded">
                                    ${q.is_ai_generated ? 'AI Generated' : 'Manual'}
                                </span>
                            </div>
                            ${q.options.length > 0 ? `
                            <div class="mt-3 pl-4">
                                ${q.options.map((opt, j) => `
                                    <p class="text-sm text-gray-700 mb-1">
                                        <span class="font-medium">
                                            ${String.fromCharCode(65 + j)}.
                                        </span> ${opt}
                                    </p>
                                `).join('')}
                            </div>
                            ` : ''}
                        </div>
                    `;
                    
                    questionsContainer.append(questionHtml);
                });
            } else {
                emptyMessage.removeClass('hidden');
                actionButtons.addClass('hidden');
            }
        }

        // Initialize
        $('#question-type').trigger('change');
    </script>
</body>
</html>