-- ============================================================
-- File: database/more-test-data.sql
-- Project: Gym Tracker
-- Author: Zidane
-- What it does: adds 8 more test workouts for the demo user,
-- so search and autocomplete have more to work with.
-- Run it AFTER schema.sql and sample-data.sql.
-- ============================================================

USE gym_tracker;

-- Find the id of the demo user
SET @demo_id = (SELECT id FROM users WHERE username = 'demo');

INSERT INTO workouts (user_id, exercise, category, difficulty, sets_count, reps, weight_kg, workout_date, notes) VALUES
(@demo_id, 'Pull Ups',            'Back',      'Hard',   4, 8,  0.0,   '2026-11-02', 'Bodyweight only'),
(@demo_id, 'Dumbbell Row',        'Back',      'Medium', 3, 10, 26.0,  '2026-11-09', NULL),
(@demo_id, 'Romanian Deadlift',   'Legs',      'Medium', 3, 10, 70.0,  '2026-11-16', 'Slow on the way down'),
(@demo_id, 'Lateral Raise',       'Shoulders', 'Easy',   3, 15, 8.0,   '2026-11-17', NULL),
(@demo_id, 'Tricep Dips',         'Arms',      'Medium', 3, 12, 0.0,   '2026-11-19', NULL),
(@demo_id, 'Hanging Leg Raise',   'Core',      'Hard',   3, 12, 0.0,   '2026-11-23', 'Tough one'),
(@demo_id, 'Rowing Machine',      'Cardio',    'Easy',   1, 1,  0.0,   '2026-11-24', '2 km steady pace'),
(@demo_id, 'Bench Press',         'Chest',     'Hard',   5, 5,  70.0,  '2026-11-27', 'Heaviest bench so far');
