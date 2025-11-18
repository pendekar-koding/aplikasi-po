-- Run these commands to setup WhatsApp confirmation
INSERT INTO settings (setting_key, setting_value) VALUES ('admin_whatsapp', '08123456789');

-- Or if the setting already exists, update it:
UPDATE settings SET setting_value = '08123456789' WHERE setting_key = 'admin_whatsapp';