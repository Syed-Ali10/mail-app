CREATE TABLE IF NOT EXISTS mail (
    id SERIAL PRIMARY KEY,
    subject TEXT NOT NULL,
    body TEXT NOT NULL
);

-- Insert a default entry for testing
INSERT INTO mail (subject, body)
VALUES ('Welcome!', 'This is your first mail.')
ON CONFLICT DO NOTHING;