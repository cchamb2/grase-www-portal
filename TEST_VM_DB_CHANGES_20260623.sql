-- Manual DB changes made on the Test VM during subscription/payment testing.
-- These are included here so the source backup records the DB-side changes
-- that accompanied the PHP/Twig changes.

-- Receipt metadata columns for payment gateway approval code and card last four.
-- Apply only if these columns do not already exist.
ALTER TABLE subscription_purchase
  ADD COLUMN payment_approval_code VARCHAR(128) DEFAULT NULL AFTER payment_reference,
  ADD COLUMN payment_card_last_four VARCHAR(4) DEFAULT NULL AFTER payment_approval_code;

-- Settings cleanup used on the Test VM after quoted JSON-style values were found.
UPDATE settings
SET value = JSON_UNQUOTE(value)
WHERE LEFT(value, 1) = '"'
  AND RIGHT(value, 1) = '"';

-- Rebranding/support settings used on the Test VM.
UPDATE settings
SET value = 'Charles Chambers'
WHERE setting = 'supportContactName';

UPDATE settings
SET value = 'http://www.wifi-hotspot.us'
WHERE setting IN ('supportContactLink', 'websiteLink');

UPDATE settings
SET value = 'Wifi Hotspot Project'
WHERE setting = 'websiteName';
