-- Update URL untuk submenu Regulasi
-- Jalankan di database atau via tinker

-- Update Undang-Undang
UPDATE menus 
SET url = '/regulations?type=undang-undang' 
WHERE title = 'Undang-Undang' 
AND parent_id = (SELECT id FROM (SELECT id FROM menus WHERE title = 'Regulasi' AND parent_id IS NULL) AS temp);

-- Update PKPU
UPDATE menus 
SET url = '/regulations?type=pkpu' 
WHERE title = 'PKPU' 
AND parent_id = (SELECT id FROM (SELECT id FROM menus WHERE title = 'Regulasi' AND parent_id IS NULL) AS temp);

-- Update PERBAWASLU
UPDATE menus 
SET url = '/regulations?type=perbawaslu' 
WHERE title = 'PERBAWASLU' 
AND parent_id = (SELECT id FROM (SELECT id FROM menus WHERE title = 'Regulasi' AND parent_id IS NULL) AS temp);

-- Update KPT
UPDATE menus 
SET url = '/regulations?type=kpt' 
WHERE title = 'KPT' 
AND parent_id = (SELECT id FROM (SELECT id FROM menus WHERE title = 'Regulasi' AND parent_id IS NULL) AS temp);

-- Update Putusan MK
UPDATE menus 
SET url = '/regulations?type=putusan-mk' 
WHERE title = 'Putusan MK' 
AND parent_id = (SELECT id FROM (SELECT id FROM menus WHERE title = 'Regulasi' AND parent_id IS NULL) AS temp);

-- Update Peraturan Lain
UPDATE menus 
SET url = '/regulations?type=peraturan-lain' 
WHERE title = 'Peraturan Lain' 
AND parent_id = (SELECT id FROM (SELECT id FROM menus WHERE title = 'Regulasi' AND parent_id IS NULL) AS temp);
