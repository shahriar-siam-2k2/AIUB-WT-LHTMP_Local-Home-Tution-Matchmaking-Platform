CREATE DATABASE IF NOT EXISTS tuition_matchmaking
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE tuition_matchmaking;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role VARCHAR(20) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(11) NOT NULL,
    dob DATE NOT NULL,
    gender VARCHAR(10) NOT NULL,
    division VARCHAR(30) NOT NULL,
    area VARCHAR(50) NOT NULL,
    grade VARCHAR(30) NOT NULL DEFAULT '',
    detailed_grade VARCHAR(150) NOT NULL DEFAULT '',
    picture VARCHAR(100) NULL,
    password VARCHAR(255) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Pending Verification',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_email (email),
    UNIQUE KEY unique_user_phone (phone)
);

CREATE TABLE IF NOT EXISTS subjects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tutor_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    level VARCHAR(50) NOT NULL,
    curriculum VARCHAR(50) NOT NULL,
    fee INT UNSIGNED NOT NULL,
    mode VARCHAR(30) NOT NULL,
    description VARCHAR(500) NOT NULL DEFAULT '',
    status VARCHAR(30) NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tutor_id) REFERENCES users (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS slots (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tutor_id INT UNSIGNED NOT NULL,
    day VARCHAR(10) NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Available',
    FOREIGN KEY (tutor_id) REFERENCES users (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS bookings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    subject_id INT UNSIGNED NOT NULL,
    slot_id INT UNSIGNED NOT NULL,
    session_date DATE NOT NULL,
    mode VARCHAR(20) NOT NULL,
    payment_method VARCHAR(20) NOT NULL,
    note VARCHAR(500) NOT NULL DEFAULT '',
    status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects (id) ON DELETE CASCADE,
    FOREIGN KEY (slot_id) REFERENCES slots (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS payments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id INT UNSIGNED NOT NULL,
    amount INT UNSIGNED NOT NULL,
    commission INT UNSIGNED NOT NULL,
    method VARCHAR(20) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_payment_booking (booking_id),
    FOREIGN KEY (booking_id) REFERENCES bookings (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS payouts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tutor_id INT UNSIGNED NOT NULL,
    amount INT UNSIGNED NOT NULL,
    method VARCHAR(20) NOT NULL,
    account_number VARCHAR(20) NOT NULL,
    account_name VARCHAR(100) NOT NULL,
    note VARCHAR(200) NOT NULL DEFAULT '',
    status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tutor_id) REFERENCES users (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS materials (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tutor_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    subject VARCHAR(50) NOT NULL,
    grade VARCHAR(50) NOT NULL,
    type VARCHAR(50) NOT NULL,
    notes VARCHAR(500) NOT NULL,
    file_name VARCHAR(100) NOT NULL,
    file_size INT UNSIGNED NOT NULL,
    downloads INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tutor_id) REFERENCES users (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id INT UNSIGNED NOT NULL,
    rating INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    comments VARCHAR(1000) NOT NULL,
    reply VARCHAR(1000) NOT NULL DEFAULT '',
    status VARCHAR(20) NOT NULL DEFAULT 'Visible',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_review_booking (booking_id),
    FOREIGN KEY (booking_id) REFERENCES bookings (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS reports (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    review_id INT UNSIGNED NOT NULL,
    reporter_id INT UNSIGNED NOT NULL,
    reason VARCHAR(300) NOT NULL,
    severity VARCHAR(20) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    moderator_note VARCHAR(300) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (review_id) REFERENCES reviews (id) ON DELETE CASCADE,
    FOREIGN KEY (reporter_id) REFERENCES users (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS progress_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id INT UNSIGNED NOT NULL,
    attendance VARCHAR(20) NOT NULL,
    score INT UNSIGNED NOT NULL,
    syllabus INT UNSIGNED NOT NULL,
    notes VARCHAR(500) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_progress_booking (booking_id),
    FOREIGN KEY (booking_id) REFERENCES bookings (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS disputes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    complainant_id INT UNSIGNED NOT NULL,
    respondent_id INT UNSIGNED NOT NULL,
    category VARCHAR(50) NOT NULL,
    priority VARCHAR(20) NOT NULL,
    incident_date DATE NOT NULL,
    description VARCHAR(1000) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Open',
    verdict VARCHAR(50) NOT NULL DEFAULT '',
    ruling_notes VARCHAR(1000) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (complainant_id) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (respondent_id) REFERENCES users (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS suspensions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    violation VARCHAR(100) NOT NULL,
    description VARCHAR(500) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reinstated_at DATETIME NULL,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS alerts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sender_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    category VARCHAR(30) NOT NULL,
    priority VARCHAR(20) NOT NULL,
    audience VARCHAR(30) NOT NULL,
    division VARCHAR(30) NOT NULL DEFAULT '',
    message VARCHAR(1000) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sender_id INT UNSIGNED NOT NULL,
    receiver_id INT UNSIGNED NOT NULL,
    body VARCHAR(1000) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users (id) ON DELETE CASCADE
);

-- Sample rows. Users 1 to 4 are the demo accounts shown on the login page.
-- Passwords: simba, tbn, jerin, jui. Every other account uses demo1234.
INSERT IGNORE INTO users (id, role, full_name, email, phone, dob, gender, division, area, grade, detailed_grade, password, status) VALUES
(1, 'Admin', 'System Admin', 'simba@gmail.com', '01629054073', '1998-04-12', 'Male', 'Dhaka', 'Dhaka', '', '', '$2y$10$sCadKSy377Nn6ugBf4lN4OxYfhvPPRImgP2C9OSkDddB1UAkr9.Ru', 'Active'),
(2, 'Area Coordinator', 'Tariqul Islam', 'tbn@gmail.com', '01849239584', '1995-09-20', 'Male', 'Dhaka', 'Mirpur', '', '', '$2y$10$dv6XfTN1D9dN.b0p.ofe6.qxJ78L7EEJnm9xG.O1ixdK9ODpMeyFK', 'Active'),
(3, 'Tutor', 'Jerin Akter', 'jerin@gmail.com', '01957495765', '2000-06-03', 'Female', 'Dhaka', 'Dhanmondi', 'Graduate', 'BSc. EEE, BUET', '$2y$10$Rei718gUL/j8iDErNsqXg.JxSKKFJ4XDIeC6TWq9I/dXHnWwthcQK', 'Active'),
(4, 'Student', 'Jui Sultana', 'jui@gmail.com', '01284039498', '2009-08-15', 'Female', 'Dhaka', 'Mirpur', 'HSC-1st Year', 'Science', '$2y$10$JN4LXY1a69SywjnN7U9Qju6DNhORFF1bEavGODjq.myHkiesIlzdC', 'Active'),
(5, 'Tutor', 'Tariq Hasan', 'tariq@example.com', '01711000005', '1999-01-10', 'Male', 'Dhaka', 'Mirpur', 'Graduate', 'BSc. CSE, BUET', '$2y$10$CP.pqKMByDm5fgdDu9ETEO3OROhgUa/Azja9PLJmDACWf8xONkJAm', 'Active'),
(6, 'Tutor', 'Rafiqul Islam', 'rafiqul@example.com', '01711000006', '1997-11-02', 'Male', 'Dhaka', 'Dhanmondi', 'Graduate', 'BSc. Physics, Dhaka University', '$2y$10$CP.pqKMByDm5fgdDu9ETEO3OROhgUa/Azja9PLJmDACWf8xONkJAm', 'Active'),
(7, 'Tutor', 'Sadia Afrin', 'sadia@example.com', '01711000007', '2001-03-25', 'Female', 'Dhaka', 'Gazipur', 'Undergraduate', 'BA. English, Jahangirnagar University', '$2y$10$CP.pqKMByDm5fgdDu9ETEO3OROhgUa/Azja9PLJmDACWf8xONkJAm', 'Active'),
(8, 'Tutor', 'Kamrul Islam', 'kamrul@example.com', '01711000008', '1998-07-19', 'Male', 'Dhaka', 'Dhaka', 'Graduate', 'MBBS, Dhaka Medical College', '$2y$10$CP.pqKMByDm5fgdDu9ETEO3OROhgUa/Azja9PLJmDACWf8xONkJAm', 'Active'),
(9, 'Tutor', 'Nusrat Jahan', 'nusrat@example.com', '01711000009', '1999-12-05', 'Female', 'Chittagong', 'Chittagong', 'Graduate', 'BSc. Applied Math, Chittagong University', '$2y$10$CP.pqKMByDm5fgdDu9ETEO3OROhgUa/Azja9PLJmDACWf8xONkJAm', 'Active'),
(10, 'Tutor', 'Zubair Hossain', 'zubair@example.com', '01711000010', '2000-02-14', 'Male', 'Dhaka', 'Narayanganj', 'Undergraduate', 'BSc. Zoology, Dhaka University', '$2y$10$CP.pqKMByDm5fgdDu9ETEO3OROhgUa/Azja9PLJmDACWf8xONkJAm', 'Pending Verification'),
(11, 'Student', 'Farhan Kabir', 'farhan@example.com', '01711000011', '2010-05-30', 'Male', 'Dhaka', 'Mirpur', 'Class-10', 'Science', '$2y$10$CP.pqKMByDm5fgdDu9ETEO3OROhgUa/Azja9PLJmDACWf8xONkJAm', 'Active'),
(12, 'Student', 'Nafis Iqbal', 'nafis@example.com', '01711000012', '2008-10-08', 'Male', 'Dhaka', 'Dhanmondi', 'HSC-2nd Year', 'Science', '$2y$10$CP.pqKMByDm5fgdDu9ETEO3OROhgUa/Azja9PLJmDACWf8xONkJAm', 'Active'),
(13, 'Student', 'Tanbeen Noman', 'tanbeen@example.com', '01711000013', '2009-02-21', 'Female', 'Dhaka', 'Dhanmondi', 'HSC-1st Year', 'Science', '$2y$10$CP.pqKMByDm5fgdDu9ETEO3OROhgUa/Azja9PLJmDACWf8xONkJAm', 'Active'),
(14, 'Student', 'Rahat Karim', 'rahat@example.com', '01711000014', '2008-06-11', 'Male', 'Dhaka', 'Gazipur', 'SSC', 'Commerce', '$2y$10$CP.pqKMByDm5fgdDu9ETEO3OROhgUa/Azja9PLJmDACWf8xONkJAm', 'Suspended');

INSERT IGNORE INTO subjects (id, tutor_id, name, level, curriculum, fee, mode, description, status) VALUES
(1, 3, 'Higher Mathematics', 'Class 11-12 (HSC)', 'English Version', 6000, 'Home & Online', 'Calculus, vectors and trigonometry with weekly problem practice.', 'Approved'),
(2, 3, 'Physics', 'Class 11-12 (HSC)', 'English Version', 6500, 'Home Tuition Only', 'Mechanics and electrodynamics with formula summaries.', 'Approved'),
(3, 3, 'Chemistry', 'O-Level', 'English Medium', 7000, 'Online Only', 'Organic reactions and stoichiometry.', 'Pending'),
(4, 5, 'Higher Mathematics', 'Class 11-12 (HSC)', 'Bangla Medium', 3000, 'Home & Online', 'Calculus and coordinate geometry from the basics.', 'Approved'),
(5, 6, 'Physics', 'Class 9-10 (SSC)', 'Bangla Medium', 2700, 'Home & Online', 'Motion, waves and thermodynamics.', 'Approved'),
(6, 7, 'English', 'Class 9-10 (SSC)', 'Bangla Medium', 2400, 'Home Tuition Only', 'Grammar, composition and reading practice.', 'Approved'),
(7, 8, 'Chemistry', 'Class 11-12 (HSC)', 'English Version', 3300, 'Home & Online', 'Organic and inorganic chemistry with board questions.', 'Approved'),
(8, 9, 'General Mathematics', 'Class 9-10 (SSC)', 'Bangla Medium', 2500, 'Online Only', 'Algebra and geometry for SSC students.', 'Approved');

INSERT IGNORE INTO slots (id, tutor_id, day, start_time, end_time, status) VALUES
(1, 3, 'Sunday', '09:00', '10:30', 'Available'),
(2, 3, 'Sunday', '15:00', '16:30', 'Available'),
(3, 3, 'Tuesday', '17:00', '18:30', 'Available'),
(4, 3, 'Wednesday', '16:00', '17:30', 'Available'),
(5, 3, 'Friday', '09:30', '11:00', 'Available'),
(6, 3, 'Friday', '19:30', '21:00', 'Disabled'),
(7, 5, 'Monday', '10:00', '11:30', 'Available'),
(8, 5, 'Thursday', '17:00', '18:30', 'Available'),
(9, 6, 'Sunday', '16:00', '17:30', 'Available'),
(10, 6, 'Wednesday', '18:00', '19:30', 'Available'),
(11, 7, 'Saturday', '11:00', '12:30', 'Available'),
(12, 8, 'Tuesday', '18:00', '19:30', 'Available'),
(13, 9, 'Monday', '15:00', '16:30', 'Available');

-- The next Sunday, so that the sample sessions always fall around today.
SET @sunday = DATE_ADD(CURDATE(), INTERVAL 8 - DAYOFWEEK(CURDATE()) DAY);

INSERT IGNORE INTO bookings (id, student_id, subject_id, slot_id, session_date, mode, payment_method, note, status) VALUES
(1, 4, 1, 1, DATE_SUB(@sunday, INTERVAL 14 DAY), 'Home Tuition', 'bKash', 'Need help with differentiation.', 'Completed'),
(2, 4, 2, 3, DATE_SUB(@sunday, INTERVAL 12 DAY), 'Home Tuition', 'Nagad', '', 'Completed'),
(3, 4, 4, 7, DATE_SUB(@sunday, INTERVAL 13 DAY), 'Online', 'bKash', '', 'Completed'),
(4, 4, 1, 2, @sunday, 'Online', 'bKash', 'Chapter 5 revision.', 'Confirmed'),
(5, 4, 5, 10, DATE_ADD(@sunday, INTERVAL 3 DAY), 'Home Tuition', 'Rocket', '', 'Pending'),
(6, 11, 1, 4, DATE_SUB(@sunday, INTERVAL 11 DAY), 'Home Tuition', 'UCB', '', 'Completed'),
(7, 11, 2, 5, DATE_ADD(@sunday, INTERVAL 5 DAY), 'Home Tuition', 'Nagad', 'First session.', 'Pending'),
(8, 12, 1, 1, @sunday, 'Online', 'bKash', '', 'Pending'),
(9, 13, 7, 12, DATE_ADD(@sunday, INTERVAL 2 DAY), 'Online', 'Rocket', '', 'Confirmed'),
(10, 12, 2, 3, DATE_SUB(@sunday, INTERVAL 5 DAY), 'Home Tuition', 'bKash', '', 'Declined');

INSERT IGNORE INTO payments (id, booking_id, amount, commission, method, status, created_at) VALUES
(1, 1, 6000, 600, 'bKash', 'Completed', DATE_SUB(@sunday, INTERVAL 15 DAY)),
(2, 2, 6500, 650, 'Nagad', 'Completed', DATE_SUB(@sunday, INTERVAL 13 DAY)),
(3, 3, 3000, 300, 'bKash', 'Completed', DATE_SUB(@sunday, INTERVAL 14 DAY)),
(4, 4, 6000, 600, 'bKash', 'Pending', DATE_SUB(@sunday, INTERVAL 8 DAY)),
(5, 6, 6000, 600, 'UCB', 'Completed', DATE_SUB(@sunday, INTERVAL 12 DAY)),
(6, 9, 3300, 330, 'Rocket', 'Pending', DATE_SUB(@sunday, INTERVAL 8 DAY));

INSERT IGNORE INTO payouts (id, tutor_id, amount, method, account_number, account_name, note, status) VALUES
(1, 3, 5000, 'bKash', '01957495765', 'Jerin Akter', 'First withdrawal', 'Disbursed'),
(2, 5, 2000, 'Nagad', '01711000005', 'Tariq Hasan', '', 'Pending');

INSERT IGNORE INTO materials (id, tutor_id, title, subject, grade, type, notes, file_name, file_size, downloads) VALUES
(1, 3, 'HSC Higher Math Formula Sheet', 'Higher Mathematics', 'Class 11-12 (HSC)', 'Formula Sheet', 'Revise these formulas before the next session.', 'sample_math_formulas.pdf', 710, 42),
(2, 3, 'Physics Motion and Dynamics Practice', 'Physics', 'Class 11-12 (HSC)', 'Practice Worksheet', 'Solve questions 1 to 5.', 'sample_physics_practice.pdf', 750, 38),
(3, 8, 'Organic Chemistry Reaction Pathways', 'Chemistry', 'Class 11-12 (HSC)', 'Lecture Notes', 'Summary of the reactions from class.', 'sample_chemistry_notes.pdf', 712, 56);

INSERT IGNORE INTO reviews (id, booking_id, rating, title, comments, reply) VALUES
(1, 1, 5, 'Very clear explanations', 'She explains math concepts with patience and clarity. My problem solving speed improved a lot.', 'Thank you! Keep up the daily practice.'),
(2, 6, 4, 'Good teacher', 'Helpful session and approachable tutor, but the class started a little late.', ''),
(3, 3, 5, 'Excellent calculus lessons', 'Differential calculus was explained from the ground up. Highly recommended.', '');

INSERT IGNORE INTO reports (id, review_id, reporter_id, reason, severity) VALUES
(1, 2, 3, 'The class started on time. This comment is not accurate.', 'Low');

INSERT IGNORE INTO progress_logs (id, booking_id, attendance, score, syllabus, notes) VALUES
(1, 1, 'Present', 88, 60, 'Good understanding of limits. Practise the chain rule.'),
(2, 6, 'Late', 74, 45, 'Needs more practice with trigonometric identities.');

INSERT IGNORE INTO disputes (id, complainant_id, respondent_id, category, priority, incident_date, description, status, verdict, ruling_notes) VALUES
(1, 11, 3, 'Schedule Conflict', 'Medium', DATE_SUB(@sunday, INTERVAL 11 DAY), 'The student says the session was shorter than the booked time.', 'Open', '', ''),
(2, 13, 8, 'Payment Issue', 'High', DATE_SUB(@sunday, INTERVAL 9 DAY), 'The student says the payment was sent twice for one session.', 'Escalated', '', '');

INSERT IGNORE INTO suspensions (id, user_id, violation, description) VALUES
(1, 14, 'Repeated No-Show', 'Missed four confirmed sessions without telling the tutor.');

INSERT IGNORE INTO alerts (id, sender_id, title, category, priority, audience, division, message) VALUES
(1, 1, 'Welcome to the platform', 'Global', 'Normal', 'All Users', '', 'Complete your profile and keep your contact details up to date.'),
(2, 1, 'Payout schedule for tutors', 'Finance', 'Important', 'Tutor', '', 'Payout requests are checked and disbursed every Thursday.'),
(3, 2, 'Weekend session notice', 'Academic', 'Normal', 'Student', 'Dhaka', 'Please confirm weekend sessions with your tutor one day before.');

INSERT IGNORE INTO messages (id, sender_id, receiver_id, body) VALUES
(1, 3, 4, 'Are you prepared for our next session? We will solve exercise 5.2.'),
(2, 4, 3, 'Yes, I have already reviewed the theorems.'),
(3, 3, 4, 'Great. Please keep your calculator and graph paper ready.');
