-- Update patients table to allow NULL values for optional fields
-- This makes birth_date, gender, and address optional since registration form doesn't collect them

USE bite_vaccination;

-- Modify patients table
ALTER TABLE patients 
MODIFY COLUMN birth_date DATE NULL,
MODIFY COLUMN gender ENUM('male', 'female', 'other') NULL,
MODIFY COLUMN address TEXT NULL;

-- Add indexes for better performance
CREATE INDEX IF NOT EXISTS idx_patients_user_id ON patients(user_id);
CREATE INDEX IF NOT EXISTS idx_patients_email ON patients(email);

ALTER TABLE users DROP COLUMN IF EXISTS is_active;

-- Add booster vaccine type
ALTER TABLE vaccinations
MODIFY COLUMN vaccine_type ENUM('anti_rabies', 'tetanus', 'immunoglobulin', 'booster') NOT NULL;

ALTER TABLE vaccine_inventory
MODIFY COLUMN vaccine_type ENUM('anti_rabies', 'tetanus', 'immunoglobulin', 'booster') NOT NULL;

-- Admin-only staff: merge staff/receptionist into admin, then restrict roles
UPDATE users SET role = 'admin' WHERE role IN ('staff', 'receptionist');
ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'patient') NOT NULL;
