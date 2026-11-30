-- ============================================================
-- File: database/schema.sql
-- Project: Gym Tracker
-- Author: Zidane
-- What it does: creates the database and its two tables.
--   users    = people who can log in
--   workouts = the exercises each user logs
-- ============================================================

-- Create the database (only if it does not exist yet)
CREATE DATABASE IF NOT EXISTS gym_tracker;
USE gym_tracker;

-- Table 1: users (for login and registration)
CREATE TABLE IF NOT EXISTS users (
    id            INT AUTO_INCREMENT PRIMARY KEY,  -- unique number for each user
    username      VARCHAR(50)  NOT NULL UNIQUE,    -- login name, no duplicates
    password_hash VARCHAR(255) NOT NULL            -- encrypted password (never plain text)
);

-- Table 2: workouts (the records users create, read, update, delete)
CREATE TABLE IF NOT EXISTS workouts (
    id            INT AUTO_INCREMENT PRIMARY KEY,  -- unique number for each workout
    user_id       INT          NOT NULL,           -- which user owns this workout
    exercise      VARCHAR(100) NOT NULL,           -- e.g. Bench Press
    category      VARCHAR(50)  NOT NULL,           -- e.g. Chest, Legs, Cardio
    difficulty    VARCHAR(20)  NOT NULL,           -- Easy, Medium or Hard
    sets_count    INT          NOT NULL,           -- number of sets
    reps          INT          NOT NULL,           -- reps per set
    weight_kg     DECIMAL(5,1) NOT NULL DEFAULT 0, -- weight used
    workout_date  DATE         NOT NULL,           -- the day it was done
    notes         VARCHAR(255) NULL,               -- optional comment
    FOREIGN KEY (user_id) REFERENCES users(id)     -- link to the users table
);
