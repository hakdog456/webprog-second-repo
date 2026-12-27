-- One-time migration after the Dec 2026 project restructure.
-- Pet images moved from <root>/images/ to public/assets/images/, and the
-- imageDirectory column now stores root-relative paths starting with /assets/.
-- Run once against any database imported from an older adoptiondb.sql:
UPDATE pets
   SET imageDirectory = CONCAT('/assets/', imageDirectory)
 WHERE imageDirectory LIKE 'images/%';
