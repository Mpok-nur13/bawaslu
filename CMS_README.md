# Sistem CMS Dinamis BAWASLU

Sistem Content Management System (CMS) yang dinamis untuk website BAWASLU dengan fitur manajemen menu, postingan, dan kategori seperti WordPress.

## Fitur Utama

✅ **Menu Management** - Buat, edit, dan kelola menu website dengan urutan custom
✅ **Post Management** - Membuat postingan dengan featured image dan status publikasi
✅ **Category System** - Organisir postingan dalam kategori
✅ **Featured Posts** - Tampilkan postingan terpilih di halaman utama
✅ **Auto Slug Generation** - Slug otomatis dari judul
✅ **User Attribution** - Setiap postingan terikat dengan penulis
✅ **Soft Deletes** - Data dapat di-restore
✅ **Image Upload** - Upload featured image untuk setiap postingan
✅ **Status Control** - Draft, Published, Archived
✅ **Responsive & Clean** - UI yang user-friendly

## File yang Dibuat

### Migrations (Database)
```
database/migrations/
  ├── 2025_11_26_000001_create_menus_table.php
  ├── 2025_11_26_000002_create_posts_table.php
  ├── 2025_11_26_000003_create_post_categories_table.php
  └── 2025_11_26_000004_create_post_category_table.php
```

### Models
```
app/Models/
  ├── Menu.php
  ├── Post.php
  └── PostCategory.php
```

### Controllers
```
app/Http/Controllers/
  ├── MenuController.php
  ├── PostController.php
  └── PostCategoryController.php
```

### Routes
```
routes/web.php (Updated)
```

## Instalasi & Setup

### 1. Jalankan Migrations
```bash
php artisan migrate
```

### 2. Seeder Data (Optional)
Buat menu dan kategori awal:
```bash
php artisan make:seeder MenuSeeder
php artisan make:seeder CategorySeeder
php artisan db:seed
```

### 3. Struktur Database

#### Table: menus
| Column | Type | Keterangan |
|--------|------|-----------|
| id | bigint | Primary Key |
| title | string | Judul menu |
| slug | string | URL-friendly (auto) |
| url | string | Link tujuan |
| order | integer | Urutan tampilan |
| is_active | boolean | Status aktif |
| created_at | timestamp | |
| updated_at | timestamp | |

#### Table: posts
| Column | Type | Keterangan |
|--------|------|-----------|
| id | bigint | Primary Key |
| title | string | Judul postingan |
| slug | string | URL-friendly (auto) |
| content | longtext | Isi postingan |
| excerpt | text | Ringkasan |
| featured_image | string | Path gambar |
| status | enum | draft/published/archived |
| is_featured | boolean | Tampil di featured |
| user_id | bigint | FK ke users |
| published_at | timestamp | Tanggal publikasi |
| created_at | timestamp | |
| updated_at | timestamp | |

#### Table: post_categories
| Column | Type | Keterangan |
|--------|------|-----------|
| id | bigint | Primary Key |
| name | string | Nama kategori |
| slug | string | URL-friendly (auto) |
| description | text | Deskripsi |
| icon | string | Icon CSS class |
| created_at | timestamp | |
| updated_at | timestamp | |

#### Table: post_category (Pivot)
| Column | Type | Keterangan |
|--------|------|-----------|
| post_id | bigint | FK ke posts |
| post_category_id | bigint | FK ke post_categories |

## Cara Penggunaan

### Admin Panel Routes

#### Menu Management
- `GET  /menus` - Daftar menu
- `GET  /menus/create` - Form buat menu
- `POST /menus` - Simpan menu baru
- `GET  /menus/{id}/edit` - Form edit menu
- `PATCH /menus/{id}` - Update menu
- `DELETE /menus/{id}` - Hapus menu
- `PATCH /menus/{id}/toggle-status` - Toggle aktif/tidak

#### Category Management
- `GET  /categories` - Daftar kategori
- `GET  /categories/create` - Form buat kategori
- `POST /categories` - Simpan kategori
- `GET  /categories/{id}/edit` - Form edit kategori
- `PATCH /categories/{id}` - Update kategori
- `DELETE /categories/{id}` - Hapus kategori

#### Post Management
- `GET  /posts` - Daftar postingan
- `GET  /posts/create` - Form buat postingan
- `POST /posts` - Simpan postingan
- `GET  /posts/{id}/edit` - Form edit postingan
- `PATCH /posts/{id}` - Update postingan
- `DELETE /posts/{id}` - Hapus postingan
- `PATCH /posts/{id}/publish` - Publikasikan
- `PATCH /posts/{id}/archive` - Arsipkan
- `PATCH /posts/{id}/toggle-featured` - Toggle featured

### Frontend Routes

- `GET /blog` - Daftar postingan terbaru
- `GET /blog/post/{slug}` - Detail postingan
- `GET /blog/category/{slug}` - Postingan per kategori

## Model Relations

### Menu Model
```php
// Scopes
Menu::active()  // Hanya menu aktif, urut by order

// Attributes
$menu->title
$menu->slug
$menu->url
$menu->order
$menu->is_active
```

### Post Model
```php
// Relasi
$post->author()      // Relasi ke User (one-to-many reverse)
$post->categories()  // Relasi ke PostCategory (many-to-many)

// Scopes
Post::published()   // Status published, ordered by published_at
Post::featured()    // Featured posts, published
Post::latest()      // Posts terbaru

// Attributes
$post->title
$post->content
$post->excerpt (auto-generate dari content jika kosong)
$post->featured_image
$post->status
$post->is_featured
$post->published_at
```

### PostCategory Model
```php
// Relasi
$category->posts()  // Relasi ke Post (many-to-many)

// Attributes
$category->name
$category->slug
$category->description
$category->icon
```

## Fitur Advanced

### Auto-generate Slug
```php
// Slug otomatis dari title/name
$menu = Menu::create(['title' => 'Home']); 
// slug akan menjadi 'home'

$post = Post::create(['title' => 'Hello World']);
// slug akan menjadi 'hello-world'
```

### Auto-publish
```php
// Saat membuat/update post dengan status 'published'
// published_at akan otomatis diisi dengan waktu saat itu
$post->status = 'published';
$post->save(); // published_at auto-filled
```

### Auto-excerpt
```php
// Jika excerpt tidak diisi, akan auto-generate dari content
$post = Post::create([
    'title' => '...',
    'content' => '<p>Long content here...</p>',
    // excerpt tidak diisi
]);

echo $post->excerpt; // "Long content here..." (max 200 char)
```

### Soft Delete
```php
// Menu/Post bisa di-restore
$menu->delete();           // Soft delete
$post->forceDelete();      // Permanent delete
Menu::withTrashed()->restore();  // Restore semua
```

## Validasi

### Menu
- title: required, string, max 255
- url: required, string, max 255
- order: nullable, integer
- is_active: boolean

### Post
- title: required, string, max 255
- content: required, string
- excerpt: nullable, string, max 500
- featured_image: nullable, image (jpeg/png/jpg/gif), max 2MB
- status: required, in:draft,published,archived
- is_featured: boolean
- categories: nullable, array, exists in post_categories

### Category
- name: required, string, max 255, unique
- description: nullable, string
- icon: nullable, string, max 255

## Tips Implementasi Views

### Tampilkan Menu di Layout
```blade
@php
    $menus = App\Models\Menu::active()->get();
@endphp

<nav>
    @foreach($menus as $menu)
        <a href="{{ $menu->url }}">{{ $menu->title }}</a>
    @endforeach
</nav>
```

### Tampilkan Featured Posts
```blade
@php
    $featured = App\Models\Post::featured()->limit(3)->get();
@endphp

@foreach($featured as $post)
    <article>
        @if($post->featured_image)
            <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}">
        @endif
        <h2>{{ $post->title }}</h2>
        <p>{{ $post->excerpt }}</p>
        <a href="{{ route('posts.show', $post->slug) }}">Baca Selengkapnya</a>
    </article>
@endforeach
```

### Tampilkan All Posts
```blade
@php
    $posts = App\Models\Post::published()->paginate(10);
@endphp

@foreach($posts as $post)
    <article>
        <h3>{{ $post->title }}</h3>
        <p>By {{ $post->author->name }} on {{ $post->published_at->format('d M Y') }}</p>
        <p>{{ $post->excerpt }}</p>
        <a href="{{ route('posts.show', $post->slug) }}">Baca Selengkapnya</a>
    </article>
@endforeach

{{ $posts->links() }}
```

## Security Features

✅ Authentication required untuk admin panel
✅ Image upload validation (type & size)
✅ Soft delete untuk data recovery
✅ User ownership tracking
✅ Slug uniqueness validation

## Performance Tips

1. Gunakan eager loading untuk relasi:
```php
$posts = Post::with('author', 'categories')->published()->get();
```

2. Gunakan pagination untuk list besar:
```php
$posts = Post::published()->paginate(15);
```

3. Cache menu untuk frontend:
```php
$menus = Cache::remember('menus.active', 3600, function() {
    return Menu::active()->get();
});
```

## Troubleshooting

**Error: Table not found**
→ Jalankan `php artisan migrate`

**Error: SQLSTATE 1364 Field 'status' doesn't have default**
→ Pastikan migration sudah sesuai dengan ulasan field 'status'

**Featured image tidak muncul**
→ Pastikan storage link sudah di-setup: `php artisan storage:link`
→ Gunakan `Storage::url($post->featured_image)` di template

**Slug conflict**
→ Sistem sudah validate unique, jika terjadi conflict cek duplicate di DB

## Next Steps

1. Buat Blade templates untuk admin panel
2. Setup image storage & symbolic link
3. Tambahkan policy untuk authorization
4. Tambahkan search & filter functionality
5. Implementasi WYSIWYG editor untuk post content
6. Tambahkan comments system untuk posts
7. Implementasi SEO meta tags
8. Setup caching untuk performance

---

**Created:** 26 November 2025
**Version:** 1.0
**Author:** GitHub Copilot
