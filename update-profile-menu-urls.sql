-- Update URL untuk submenu Profil & Struktur Organisasi
-- Pastikan menu parent "Profil & Struktur Organisasi" sudah ada

-- Update submenu Profil Lembaga
UPDATE menus 
SET url = '/profiles?type=profile', link_type = 'url'
WHERE title = 'Profil Lembaga' 
  AND parent_id IN (SELECT id FROM (SELECT id FROM menus WHERE title LIKE '%Profil%Struktur%') AS temp);

-- Update submenu Struktur Organisasi
UPDATE menus 
SET url = '/profiles?type=structure', link_type = 'url'
WHERE title = 'Struktur Organisasi' 
  AND parent_id IN (SELECT id FROM (SELECT id FROM menus WHERE title LIKE '%Profil%Struktur%') AS temp);

-- Jika nama submenu berbeda, gunakan query ini untuk melihat data yang ada:
-- SELECT id, title, slug, url, parent_id FROM menus WHERE parent_id IN (SELECT id FROM menus WHERE title LIKE '%Profil%');
