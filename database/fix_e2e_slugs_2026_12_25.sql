-- Idempotent DB fixes from E2E QA Audit (2026-12-25)
-- BUG-01: Resolve table_news vs table_product slug collisions and deactivate short stub #755
-- BUG-14: Clean HTML entities (-amp- / &amp;) from title and slug in table_news

SET NAMES utf8mb4;

UPDATE `table_news` SET `tenvi` = 'Khám phá & Ký kết', `tenkhongdauvi` = 'kham-pha-ky-ket' WHERE `id` = 691;
UPDATE `table_news` SET `tenkhongdauvi` = 'dich-vu-thiet-ke-website-theo-yeu-cau' WHERE `id` = 730;
UPDATE `table_news` SET `tenkhongdauvi` = 'dich-vu-thiet-ke-phan-mem' WHERE `id` = 733;
UPDATE `table_news` SET `tenkhongdauvi` = 'dich-vu-thiet-ke-profile-cong-ty' WHERE `id` = 734;
UPDATE `table_news` SET `tenkhongdauvi` = 'dich-vu-email-server' WHERE `id` = 737;
UPDATE `table_news` SET `tenkhongdauvi` = 'tin-tuc-tuyen-dung', `hienthi` = 0 WHERE `id` = 755;
UPDATE `table_news` SET `tenvi` = 'Trụ sở TP.HCM & Gia Lai', `tenkhongdauvi` = 'tru-so-tphcm-gia-lai' WHERE `id` = 767;
