-- Migration 002: Roles table
CREATE TABLE IF NOT EXISTS roles (
    id    SERIAL       PRIMARY KEY,
    name  VARCHAR(50)  UNIQUE NOT NULL,  -- 'instructor', 'learner', 'admin'
    label VARCHAR(100)
);

-- Seed default roles
INSERT INTO roles (name, label) VALUES
    ('instructor', 'Instructor / Formateur'),
    ('learner',    'Learner / Apprenant'),
    ('admin',      'Administrator')
ON CONFLICT (name) DO NOTHING;
