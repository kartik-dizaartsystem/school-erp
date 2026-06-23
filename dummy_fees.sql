USE dizaartdemo_new_school;

-- Insert Fee Type
INSERT INTO feetype (id, type, code, description, is_active, created_at) VALUES (1, 'Tuition Fee', 'TF', 'Monthly Tuition Fee', 'yes', NOW());
INSERT INTO feetype (id, type, code, description, is_active, created_at) VALUES (2, 'Library Fee', 'LF', 'Yearly Library Fee', 'yes', NOW());

-- Insert Fee Group
INSERT INTO fee_groups (id, name, description, is_system, is_active, created_at) VALUES (1, 'Regular Fees', 'Standard school fees', 0, 'yes', NOW());

-- Assign Fee Type to Fee Group
INSERT INTO fee_groups_feetype (id, fee_groups_id, feetype_id, fee_session_group_id, amount, due_date, fine_type, fine_percentage, fine_amount, is_active, created_at) VALUES (1, 1, 1, 1, 5000.00, '2026-06-30', 'none', 0.00, 0.00, 'yes', NOW());
INSERT INTO fee_groups_feetype (id, fee_groups_id, feetype_id, fee_session_group_id, amount, due_date, fine_type, fine_percentage, fine_amount, is_active, created_at) VALUES (2, 1, 2, 1, 1000.00, '2026-06-30', 'none', 0.00, 0.00, 'yes', NOW());

-- Map Fee Group to Session
INSERT INTO fee_session_groups (id, fee_groups_id, session_id, is_active, created_at) VALUES (1, 1, 19, 'yes', NOW());

-- Assign to Demo Student (student_session_id = 0)
INSERT INTO student_fees_master (id, is_system, student_session_id, fee_session_group_id, amount, is_active, created_at) VALUES (1, 0, 0, 1, 0.00, 'yes', NOW());
