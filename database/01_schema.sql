-- ============================================================
-- InstructorEngagementPlatform — Database Schema
-- File: 01_schema.sql
-- Run this FIRST before the seed script
-- ============================================================

-- Create and select the database
CREATE DATABASE IF NOT EXISTS iep_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE iep_db;

-- ============================================================
-- TABLE: courses
-- One row per class section (maps to one CSV file)
-- Filename format: CRN-Term Year-SUBJECTnumberSECTION.csv
-- Example: 83129-Fall 2025-CSCI1302A.csv
-- ============================================================
CREATE TABLE IF NOT EXISTS courses (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    crn             VARCHAR(20)     NOT NULL UNIQUE,    -- 83129
    subject         VARCHAR(10)     NOT NULL,           -- CSCI
    course_number   VARCHAR(10)     NOT NULL,           -- 1302
    section         VARCHAR(10)     NOT NULL,           -- A
    term            VARCHAR(20)     NOT NULL,           -- Fall
    year            YEAR            NOT NULL,           -- 2025
    course_name     VARCHAR(150),                       -- optional full name e.g. "Intro to CS II"
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE: students
-- One row per unique student — Eagle ID is the natural key
-- A student appears once even across multiple semesters/courses
-- ============================================================
CREATE TABLE IF NOT EXISTS students (
    id                      INT AUTO_INCREMENT PRIMARY KEY,
    eagle_id                VARCHAR(20)     NOT NULL UNIQUE,    -- 901427704
    last_name               VARCHAR(100)    NOT NULL,
    first_name              VARCHAR(100)    NOT NULL,
    middle_name             VARCHAR(100),
    preferred_first_name    VARCHAR(100),
    email                   VARCHAR(150)    NOT NULL UNIQUE,
    major                   VARCHAR(150),
    campus                  VARCHAR(100),
    created_at              TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at              TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE: roster_entries
-- Joins students to courses — one row per enrollment
-- Replaces the CSV row data that ILEP previously read from disk
-- ============================================================
CREATE TABLE IF NOT EXISTS roster_entries (
    id                                  INT AUTO_INCREMENT PRIMARY KEY,
    student_id                          INT             NOT NULL,
    course_id                           INT             NOT NULL,
    registered_late                     DATE,                           -- "Apr 23, 2025"
    first_day_isolation_modification    DATE,                           -- optional
    last_day_isolation_modification     DATE,                           -- optional
    attendance_status                   TINYINT(1)      NOT NULL DEFAULT 1, -- Y=1 N=0
    enrolled_at                         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at                          TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id)  REFERENCES courses(id)  ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (student_id, course_id)    -- no duplicate enrollments
);

-- ============================================================
-- TABLE: attendance_records
-- Daily attendance per student per course enrollment
-- This is what AttendanceManager will read and write
-- ============================================================
CREATE TABLE IF NOT EXISTS attendance_records (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    roster_entry_id     INT             NOT NULL,       -- ties to the specific enrollment
    class_date          DATE            NOT NULL,       -- the date of the class session
    status              ENUM(
                            'present',
                            'absent',
                            'late',
                            'excused'
                        )               NOT NULL DEFAULT 'present',
    note                VARCHAR(255),                   -- optional instructor note
    recorded_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (roster_entry_id) REFERENCES roster_entries(id) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (roster_entry_id, class_date) -- one record per student per day
);

-- ============================================================
-- TABLE: projects
-- Student project catalog — linked to students and courses
-- ============================================================
CREATE TABLE IF NOT EXISTS projects (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    student_id      INT             NOT NULL,
    course_id       INT,                                -- optional — project may span courses
    title           VARCHAR(200)    NOT NULL,
    description     TEXT,
    language        VARCHAR(50),                        -- Java, PHP, Python, etc.
    github_url      VARCHAR(255),
    demo_url        VARCHAR(255),
    status          ENUM(
                        'in_progress',
                        'submitted',
                        'graded',
                        'archived'
                    )               NOT NULL DEFAULT 'in_progress',
    grade           DECIMAL(5,2),                       -- optional numeric grade
    submitted_at    TIMESTAMP,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id)  REFERENCES courses(id)  ON DELETE SET NULL
);

-- ============================================================
-- TABLE: activities
-- Instructor engagement activities and games log
-- ============================================================
CREATE TABLE IF NOT EXISTS activities (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    course_id       INT             NOT NULL,
    activity_type   VARCHAR(100)    NOT NULL,           -- 'random_selector','quiz','timer', etc.
    title           VARCHAR(200),
    data            JSON,                               -- flexible — stores activity config/results
    conducted_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- ============================================================
-- VIEW: student_attendance_metrics
-- Pre-calculated attendance stats per student per course
-- Query this from both PHP and JavaFX ILEP like a regular table
-- ============================================================
CREATE OR REPLACE VIEW student_attendance_metrics AS
SELECT
    s.id                                                            AS student_id,
    s.eagle_id,
    s.last_name,
    s.first_name,
    s.preferred_first_name,
    s.email,
    s.major,
    s.campus,
    c.id                                                            AS course_id,
    c.crn,
    c.subject,
    c.course_number,
    c.section,
    c.term,
    c.year,
    re.registered_late,
    re.attendance_status                                            AS enrollment_status,
    COUNT(ar.id)                                                    AS total_classes,
    COALESCE(SUM(ar.status = 'present'), 0)                        AS present_count,
    COALESCE(SUM(ar.status = 'absent'),  0)                        AS absent_count,
    COALESCE(SUM(ar.status = 'late'),    0)                        AS late_count,
    COALESCE(SUM(ar.status = 'excused'), 0)                        AS excused_count,
    CASE
        WHEN COUNT(ar.id) = 0 THEN NULL
        ELSE ROUND(SUM(ar.status = 'present') / COUNT(ar.id) * 100, 1)
    END                                                             AS attendance_pct
FROM students s
JOIN roster_entries  re ON s.id  = re.student_id
JOIN courses          c ON c.id  = re.course_id
LEFT JOIN attendance_records ar ON ar.roster_entry_id = re.id
GROUP BY s.id, c.id;

-- ============================================================
-- VIEW: course_summary
-- Quick overview of each course — useful for dashboard cards
-- ============================================================
CREATE OR REPLACE VIEW course_summary AS
SELECT
    c.id,
    c.crn,
    c.subject,
    c.course_number,
    c.section,
    c.term,
    c.year,
    c.course_name,
    COUNT(DISTINCT re.student_id)   AS enrolled_students,
    COUNT(DISTINCT p.id)            AS total_projects
FROM courses c
LEFT JOIN roster_entries re ON re.course_id = c.id
LEFT JOIN projects        p  ON p.course_id  = c.id
GROUP BY c.id;

-- ============================================================
-- Confirm tables were created
-- ============================================================
SHOW TABLES;
