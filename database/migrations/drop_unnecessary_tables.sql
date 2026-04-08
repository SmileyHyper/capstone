-- Drop unnecessary tables that are not being used in the application

-- Drop failed_jobs table (not using queue jobs)
DROP TABLE IF EXISTS `failed_jobs`;

-- Drop password_reset_tokens table (not using password reset functionality)
DROP TABLE IF EXISTS `password_reset_tokens`;

-- Drop personal_access_tokens table (Sanctum installed but not actively used)
DROP TABLE IF EXISTS `personal_access_tokens`;

