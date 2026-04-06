-- Migration 007: Extended profile tables for Mentors and Learners
-- Experts in relational DB: we use separate tables for role-specific attributes to keep 'users' table clean (Single Responsibility Principle)

ALTER TABLE users ADD COLUMN IF NOT EXISTS username VARCHAR(100) UNIQUE;

-- Mentor Profiles
CREATE TABLE IF NOT EXISTS mentor_profiles (
    user_id          UUID         PRIMARY KEY REFERENCES users(id) ON DELETE CASCADE,
    specialty        VARCHAR(255),
    experience_years VARCHAR(50),
    bio              TEXT,
    teaching_style   VARCHAR(100), -- Sessions live, Formation enregistrée, or both
    plan_type        VARCHAR(50)  DEFAULT 'free', -- free, pro, team
    created_at       TIMESTAMPTZ  NOT NULL DEFAULT NOW(),
    updated_at       TIMESTAMPTZ  NOT NULL DEFAULT NOW()
);

-- Mentor Categories (Many-to-Many)
CREATE TABLE IF NOT EXISTS mentor_categories (
    user_id          UUID         REFERENCES mentor_profiles(user_id) ON DELETE CASCADE,
    category_name    VARCHAR(100) NOT NULL,
    PRIMARY KEY (user_id, category_name)
);

-- Learner Profiles
CREATE TABLE IF NOT EXISTS learner_profiles (
    user_id          UUID         PRIMARY KEY REFERENCES users(id) ON DELETE CASCADE,
    main_goal        VARCHAR(255),
    current_level    VARCHAR(50),
    weekly_availability VARCHAR(100),
    created_at       TIMESTAMPTZ  NOT NULL DEFAULT NOW(),
    updated_at       TIMESTAMPTZ  NOT NULL DEFAULT NOW()
);

-- Learner Interests (Many-to-Many)
CREATE TABLE IF NOT EXISTS learner_interests (
    user_id          UUID         REFERENCES learner_profiles(user_id) ON DELETE CASCADE,
    interest_name    VARCHAR(100) NOT NULL,
    PRIMARY KEY (user_id, interest_name)
);
