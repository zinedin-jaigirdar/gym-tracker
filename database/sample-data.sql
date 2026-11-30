-- ============================================================
-- File: database/sample-data.sql
-- Project: Gym Tracker
-- Author: Zidane
-- What it does: adds a demo user and some workouts for testing
-- and for the demonstration. Run it AFTER schema.sql.
--   Demo login:  username = demo   password = Demo1234!
-- The password is stored as a bcrypt hash (made with password_hash),
-- never as plain text.
-- ============================================================

INSERT INTO users (username, password_hash) VALUES
('demo', '$2y$10$g8v/FvF/q8XqGsB1AbsI6.dVGEofp33T1Waq2K/YE1SAAAEDX/GKy');

-- @demo_id = the id the database just gave the demo user
SET @demo_id = LAST_INSERT_ID();

INSERT INTO workouts (user_id, exercise, category, difficulty, sets_count, reps, weight_kg, workout_date, notes) VALUES
(@demo_id, 'Bench Press',        'Chest',     'Medium', 4, 8,  60.0,  '2026-11-03', 'Felt strong today'),
(@demo_id, 'Incline Bench Press','Chest',     'Hard',   3, 8,  50.0,  '2026-11-10', NULL),
(@demo_id, 'Back Squat',         'Legs',      'Hard',   5, 5,  90.0,  '2026-11-04', 'New personal best'),
(@demo_id, 'Leg Press',          'Legs',      'Medium', 3, 12, 140.0, '2026-11-11', NULL),
(@demo_id, 'Walking Lunges',     'Legs',      'Easy',   3, 12, 10.0,  '2026-11-18', 'Dumbbells in each hand'),
(@demo_id, 'Deadlift',           'Back',      'Hard',   3, 5,  110.0, '2026-11-06', 'Keep the back straight'),
(@demo_id, 'Lat Pulldown',       'Back',      'Easy',   3, 12, 45.0,  '2026-11-13', NULL),
(@demo_id, 'Overhead Press',     'Shoulders', 'Medium', 4, 8,  40.0,  '2026-11-07', NULL),
(@demo_id, 'Bicep Curl',         'Arms',      'Easy',   3, 12, 12.5,  '2026-11-14', NULL),
(@demo_id, 'Plank',              'Core',      'Medium', 3, 1,  0.0,   '2026-11-20', '60 seconds each set'),
(@demo_id, 'Treadmill Run',      'Cardio',    'Medium', 1, 1,  0.0,   '2026-11-21', '5 km in 27 minutes'),
(@demo_id, 'Back Squat',         'Legs',      'Hard',   5, 5,  95.0,  '2026-11-25', 'Up 5 kg from last time');
