-- ============================================
-- SEED SCRIPT: Populate Student Dashboard Data
-- Session ID: 19 (2023-24)
-- Student ID: 1 (Demo Student)
-- Class ID: 1 (Nursery), Section ID: 1 (A)
-- Class Section ID: 1
-- Student Session ID: get from student_session
-- ============================================

-- Get current student_session id
SET @student_session_id = (SELECT id FROM student_session WHERE student_id=1 AND session_id=19 LIMIT 1);

-- ============================================
-- 1. SUBJECTS
-- ============================================
INSERT IGNORE INTO subjects (id, name, code, type, is_active) VALUES
(1, 'Mathematics', 'MATH', 'Theory', 'no'),
(2, 'English', 'ENG', 'Theory', 'no'),
(3, 'Science', 'SCI', 'Theory', 'no'),
(4, 'Hindi', 'HIN', 'Theory', 'no'),
(5, 'Computer Science', 'CS', 'Practical', 'no'),
(6, 'Social Studies', 'SST', 'Theory', 'no');

-- ============================================
-- 2. SUBJECT GROUP
-- ============================================
INSERT IGNORE INTO subject_groups (id, name, description, session_id) VALUES
(1, 'Nursery A Subjects', 'All subjects for Nursery Section A', 19);

-- ============================================
-- 3. SUBJECT GROUP -> SUBJECTS MAPPING
-- ============================================
INSERT IGNORE INTO subject_group_subjects (id, subject_group_id, session_id, subject_id) VALUES
(1, 1, 19, 1),
(2, 1, 19, 2),
(3, 1, 19, 3),
(4, 1, 19, 4),
(5, 1, 19, 5),
(6, 1, 19, 6);

-- ============================================
-- 4. SUBJECT GROUP -> CLASS SECTION MAPPING
-- ============================================
INSERT IGNORE INTO subject_group_class_sections (id, subject_group_id, class_section_id, session_id, is_active) VALUES
(1, 1, 1, 19, 1);

-- ============================================
-- 5. LESSONS (for Syllabus Progress)
-- ============================================
INSERT IGNORE INTO lesson (id, session_id, subject_group_subject_id, subject_group_class_sections_id, name) VALUES
(1, 19, 1, 1, 'Number Systems'),
(2, 19, 1, 1, 'Addition & Subtraction'),
(3, 19, 2, 1, 'Alphabets & Phonics'),
(4, 19, 2, 1, 'Basic Sentence Formation'),
(5, 19, 3, 1, 'Living & Non-Living Things'),
(6, 19, 3, 1, 'Plants Around Us'),
(7, 19, 4, 1, 'Hindi Varnamala'),
(8, 19, 5, 1, 'Introduction to Computers'),
(9, 19, 6, 1, 'My Family & Neighborhood');

-- ============================================
-- 6. TOPICS (for Syllabus Status - some complete, some not)
-- ============================================
INSERT IGNORE INTO topic (id, session_id, lesson_id, name, status, complete_date) VALUES
(1, 19, 1, 'Counting 1-50', 1, '2026-05-10'),
(2, 19, 1, 'Counting 51-100', 1, '2026-05-20'),
(3, 19, 1, 'Number Names', 0, NULL),
(4, 19, 2, 'Single Digit Addition', 1, '2026-05-25'),
(5, 19, 2, 'Double Digit Addition', 0, NULL),
(6, 19, 3, 'Capital Letters A-Z', 1, '2026-04-15'),
(7, 19, 3, 'Small Letters a-z', 1, '2026-04-20'),
(8, 19, 3, 'Vowels and Consonants', 1, '2026-05-01'),
(9, 19, 4, 'Simple Words', 1, '2026-05-15'),
(10, 19, 4, 'My Name Is...', 0, NULL),
(11, 19, 5, 'Plants vs Animals', 1, '2026-05-05'),
(12, 19, 5, 'Water and Air', 0, NULL),
(13, 19, 6, 'Parts of a Plant', 1, '2026-05-10'),
(14, 19, 6, 'Seeds and Flowers', 0, NULL),
(15, 19, 7, 'Swar (Vowels)', 1, '2026-04-25'),
(16, 19, 7, 'Vyanjan (Consonants)', 0, NULL),
(17, 19, 8, 'Parts of a Computer', 1, '2026-05-18'),
(18, 19, 8, 'Mouse & Keyboard', 0, NULL),
(19, 19, 9, 'My Family Members', 1, '2026-05-01'),
(20, 19, 9, 'My Neighborhood', 0, NULL);

-- ============================================
-- 7. SUBJECT TIMETABLE (Mon-Fri schedule)
-- ============================================
INSERT IGNORE INTO subject_timetable (id, session_id, class_id, section_id, subject_group_id, subject_group_subject_id, staff_id, day, time_from, time_to, start_time, end_time, room_no) VALUES
-- Monday
(1,  19, 1, 1, 1, 1, 1, 'Monday',    '08:00 AM', '08:45 AM', '08:00:00', '08:45:00', '101'),
(2,  19, 1, 1, 1, 2, 1, 'Monday',    '08:45 AM', '09:30 AM', '08:45:00', '09:30:00', '101'),
(3,  19, 1, 1, 1, 3, 1, 'Monday',    '09:45 AM', '10:30 AM', '09:45:00', '10:30:00', '101'),
(4,  19, 1, 1, 1, 4, 2, 'Monday',    '10:30 AM', '11:15 AM', '10:30:00', '11:15:00', '101'),
-- Tuesday
(5,  19, 1, 1, 1, 5, 2, 'Tuesday',   '08:00 AM', '08:45 AM', '08:00:00', '08:45:00', 'Lab-1'),
(6,  19, 1, 1, 1, 6, 1, 'Tuesday',   '08:45 AM', '09:30 AM', '08:45:00', '09:30:00', '101'),
(7,  19, 1, 1, 1, 1, 1, 'Tuesday',   '09:45 AM', '10:30 AM', '09:45:00', '10:30:00', '101'),
(8,  19, 1, 1, 1, 2, 1, 'Tuesday',   '10:30 AM', '11:15 AM', '10:30:00', '11:15:00', '101'),
-- Wednesday
(9,  19, 1, 1, 1, 3, 1, 'Wednesday', '08:00 AM', '08:45 AM', '08:00:00', '08:45:00', '101'),
(10, 19, 1, 1, 1, 4, 2, 'Wednesday', '08:45 AM', '09:30 AM', '08:45:00', '09:30:00', '101'),
(11, 19, 1, 1, 1, 5, 2, 'Wednesday', '09:45 AM', '10:30 AM', '09:45:00', '10:30:00', 'Lab-1'),
(12, 19, 1, 1, 1, 6, 1, 'Wednesday', '10:30 AM', '11:15 AM', '10:30:00', '11:15:00', '101'),
-- Thursday
(13, 19, 1, 1, 1, 1, 1, 'Thursday',  '08:00 AM', '08:45 AM', '08:00:00', '08:45:00', '101'),
(14, 19, 1, 1, 1, 2, 1, 'Thursday',  '08:45 AM', '09:30 AM', '08:45:00', '09:30:00', '101'),
(15, 19, 1, 1, 1, 3, 1, 'Thursday',  '09:45 AM', '10:30 AM', '09:45:00', '10:30:00', '101'),
(16, 19, 1, 1, 1, 6, 1, 'Thursday',  '10:30 AM', '11:15 AM', '10:30:00', '11:15:00', '101'),
-- Friday
(17, 19, 1, 1, 1, 4, 2, 'Friday',    '08:00 AM', '08:45 AM', '08:00:00', '08:45:00', '101'),
(18, 19, 1, 1, 1, 5, 2, 'Friday',    '08:45 AM', '09:30 AM', '08:45:00', '09:30:00', 'Lab-1'),
(19, 19, 1, 1, 1, 1, 1, 'Friday',    '09:45 AM', '10:30 AM', '09:45:00', '10:30:00', '101'),
(20, 19, 1, 1, 1, 2, 1, 'Friday',    '10:30 AM', '11:15 AM', '10:30:00', '11:15:00', '101');

-- ============================================
-- 8. HOMEWORK ASSIGNMENTS
-- ============================================
INSERT IGNORE INTO homework (id, class_id, section_id, session_id, staff_id, subject_group_subject_id, subject_id, homework_date, submit_date, marks, description, create_date, created_by) VALUES
(1, 1, 1, 19, 1, 1, 1, '2026-06-02', '2026-06-05', 10.00, 'Complete exercises 1-10 from Chapter 3: Addition of single-digit numbers.', '2026-06-01', 1),
(2, 1, 1, 19, 1, 2, 2, '2026-06-02', '2026-06-06', 20.00, 'Write 5 sentences about your family members using proper grammar.', '2026-06-01', 1),
(3, 1, 1, 19, 1, 3, 3, '2026-06-03', '2026-06-07', 15.00, 'Draw and label 5 living things and 5 non-living things from your surroundings.', '2026-06-02', 1),
(4, 1, 1, 19, 2, 4, 4, '2026-06-03', '2026-06-08', 10.00, 'Hindi Varnamala: Write all swar 5 times each neatly in your notebook.', '2026-06-02', 2),
(5, 1, 1, 19, 2, 5, 5, '2026-06-04', '2026-06-09', 25.00, 'Identify parts of a computer at home and draw them in your project file.', '2026-06-03', 2);

-- ============================================
-- 9. NOTIFICATIONS / NOTICE BOARD
-- ============================================
INSERT IGNORE INTO send_notification (id, title, publish_date, date, message, visible_student, visible_staff, visible_parent, created_by, created_id, is_active) VALUES
(1, 'Summer Vacation Notice', '2026-06-01', '2026-06-01', 'Dear Students, Summer vacation will begin from June 15, 2026 to July 15, 2026. Enjoy your holidays and complete the holiday homework on time!', 'yes', 'yes', 'yes', 'Super Admin', 1, 'yes'),
(2, 'Annual Sports Day', '2026-06-02', '2026-06-02', 'Annual Sports Day will be held on June 10, 2026. All students must wear their sports uniform. Parents are welcome to attend.', 'yes', 'yes', 'yes', 'Super Admin', 1, 'yes'),
(3, 'PTM Reminder', '2026-06-03', '2026-06-03', 'Parent-Teacher Meeting is scheduled for June 8, 2026 from 10 AM to 1 PM. All parents are requested to attend without fail.', 'yes', 'yes', 'yes', 'Super Admin', 1, 'yes'),
(4, 'Library Week Celebration', '2026-06-03', '2026-06-03', 'Library Week will be celebrated from June 5-10. Students are encouraged to read at least 2 books and submit a short review.', 'yes', 'no', 'yes', 'Super Admin', 1, 'yes'),
(5, 'Fee Payment Reminder', '2026-06-01', '2026-06-01', 'This is a reminder that the last date for fee payment for Q2 is June 30, 2026. Late fees will be applicable after the due date.', 'yes', 'no', 'yes', 'Super Admin', 1, 'yes');

-- ============================================
-- 10. ATTENDANCE TYPE (if not already present)
-- ============================================
INSERT IGNORE INTO attendence_type (id, type, key_value, is_active) VALUES
(1, 'Present', 'P', 'yes'),
(2, 'Late', 'L', 'yes'),
(3, 'Half Day', 'HD', 'yes'),
(4, 'Absent', 'A', 'yes');

-- ============================================
-- 11. STUDENT ATTENDANCE (last 30 days)
-- ============================================
INSERT IGNORE INTO student_attendences (id, student_session_id, date, attendence_type_id, remark, is_active) VALUES
(1,  @student_session_id, '2026-05-05', 1, '', 'yes'),
(2,  @student_session_id, '2026-05-06', 1, '', 'yes'),
(3,  @student_session_id, '2026-05-07', 1, '', 'yes'),
(4,  @student_session_id, '2026-05-08', 2, 'Came 10 min late', 'yes'),
(5,  @student_session_id, '2026-05-09', 1, '', 'yes'),
(6,  @student_session_id, '2026-05-12', 1, '', 'yes'),
(7,  @student_session_id, '2026-05-13', 4, 'Sick leave', 'yes'),
(8,  @student_session_id, '2026-05-14', 4, 'Sick leave', 'yes'),
(9,  @student_session_id, '2026-05-15', 1, '', 'yes'),
(10, @student_session_id, '2026-05-16', 1, '', 'yes'),
(11, @student_session_id, '2026-05-19', 1, '', 'yes'),
(12, @student_session_id, '2026-05-20', 1, '', 'yes'),
(13, @student_session_id, '2026-05-21', 3, 'Left at 12 PM', 'yes'),
(14, @student_session_id, '2026-05-22', 1, '', 'yes'),
(15, @student_session_id, '2026-05-23', 1, '', 'yes'),
(16, @student_session_id, '2026-05-26', 1, '', 'yes'),
(17, @student_session_id, '2026-05-27', 1, '', 'yes'),
(18, @student_session_id, '2026-05-28', 1, '', 'yes'),
(19, @student_session_id, '2026-05-29', 4, 'Family function', 'yes'),
(20, @student_session_id, '2026-05-30', 1, '', 'yes'),
(21, @student_session_id, '2026-06-02', 1, '', 'yes'),
(22, @student_session_id, '2026-06-03', 1, '', 'yes');

-- ============================================
-- 12. BOOKS (Library)
-- ============================================
INSERT IGNORE INTO books (id, book_title, book_no, isbn_no, subject, rack_no, publish, author, qty, perunitcost, postdate, description, available, is_active) VALUES
(1, 'Fun with Numbers', 'BK001', '978-0-1234-0001', 'Mathematics', 'R-1', 'Scholar Press', 'R.K. Sharma', 10, 150.00, '2026-01-01', 'A colorful math workbook for young learners', 'yes', 'no'),
(2, 'My First English Book', 'BK002', '978-0-1234-0002', 'English', 'R-2', 'Oxford Press', 'Sarah Williams', 15, 200.00, '2026-01-01', 'Basic English reading and writing', 'yes', 'no'),
(3, 'Discover Science', 'BK003', '978-0-1234-0003', 'Science', 'R-3', 'NCERT', 'Dr. P. Kumar', 12, 180.00, '2026-01-01', 'Introductory science for kids', 'yes', 'no'),
(4, 'Hindi Praveshika', 'BK004', '978-0-1234-0004', 'Hindi', 'R-4', 'Rajkamal', 'Sunita Jha', 8, 120.00, '2026-01-01', 'Hindi basics for beginners', 'yes', 'no'),
(5, 'Computer Basics for Kids', 'BK005', '978-0-1234-0005', 'Computer', 'R-5', 'TechBooks', 'Amit Patel', 6, 250.00, '2026-01-01', 'Introduction to computers for children', 'yes', 'no');

-- ============================================
-- 13. LIBRARY MEMBERSHIP & BOOK ISSUES
-- ============================================
INSERT IGNORE INTO libarary_members (id, library_card_no, member_type, member_id, is_active) VALUES
(1, 'LIB-STD-001', 'student', 1, 'yes');

INSERT IGNORE INTO book_issues (id, book_id, member_id, duereturn_date, return_date, issue_date, is_returned, is_active) VALUES
(1, 1, 1, '2026-06-15', NULL, '2026-06-01', 0, 'yes'),
(2, 3, 1, '2026-06-20', NULL, '2026-06-03', 0, 'yes');

-- ============================================
-- 14. VISITOR BOOK
-- ============================================
INSERT IGNORE INTO visitors_book (id, staff_id, student_session_id, source, purpose, name, email, contact, id_proof, no_of_people, date, in_time, out_time, note, meeting_with) VALUES
(1, NULL, @student_session_id, 'Online', 'Academic Discussion', 'Rajesh Kumar', 'rajesh@email.com', '9876543210', 'Aadhar Card', 1, '2026-06-02', '10:00 AM', '11:00 AM', 'Discussed student progress in Mathematics.', 'parent'),
(2, NULL, @student_session_id, 'Walk-in', 'Fee Enquiry', 'Meena Devi', 'meena@email.com', '9876543211', 'PAN Card', 2, '2026-06-03', '11:30 AM', '12:00 PM', 'Enquired about Q2 fee structure and payment options.', 'parent');

-- ============================================
-- 15. UPDATE STUDENT DETAILS (admission info)
-- ============================================
UPDATE students SET 
    admission_no = 'STD2026001',
    roll_no = '01',
    admission_date = '2026-04-01',
    email = 'demo.student@school.com',
    mobileno = '9999999999',
    dob = '2018-05-15',
    gender = 'Male',
    father_name = 'Rajesh Kumar',
    father_phone = '9876543210',
    mother_name = 'Meena Devi',
    mother_phone = '9876543211',
    guardian_is = 'father',
    guardian_name = 'Rajesh Kumar',
    guardian_phone = '9876543210',
    current_address = '123, Main Street, New Delhi - 110001',
    permanent_address = '123, Main Street, New Delhi - 110001'
WHERE id = 1;

-- Done!
SELECT 'Dashboard data seeded successfully!' AS status;
