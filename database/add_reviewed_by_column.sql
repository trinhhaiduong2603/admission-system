-- Add reviewed_by column to applications table
ALTER TABLE applications ADD COLUMN reviewed_by INTEGER;

-- Create index for faster queries
CREATE INDEX IF NOT EXISTS idx_applications_reviewed_by ON applications(reviewed_by);
