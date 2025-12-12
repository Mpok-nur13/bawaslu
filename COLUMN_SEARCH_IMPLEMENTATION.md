# Column Search Implementation - DataTables

## Overview

Fitur pencarian per kolom telah ditambahkan ke semua tabel data menggunakan DataTables dengan input search di setiap kolom header.

## Features

✅ **Individual Column Search** - Setiap kolom memiliki input search sendiri
✅ **Real-time Filtering** - Filter otomatis saat mengetik
✅ **Global Search** - Tetap ada search global di kanan atas
✅ **Sorting** - Klik header untuk sort ascending/descending
✅ **Pagination** - Pilih jumlah data per halaman (10, 25, 50, 100, Semua)
✅ **Responsive** - Tabel menyesuaikan dengan ukuran layar
✅ **Bahasa Indonesia** - Semua label dalam Bahasa Indonesia

## Implementation

### 1. Files Updated

#### Controllers
- `app/Http/Controllers/DocumentController.php` - Changed from `paginate()` to `get()`
- `app/Http/Controllers/RegulationDocumentController.php` - Changed from `paginate()` to `get()`

#### Views
- `resources/views/admin/documents/index.blade.php` - Added DataTables with column search
- `resources/views/admin/regulation-documents/index.blade.php` - Added DataTables with column search

### 2. DataTables Configuration

```javascript
$('#documentsTable').DataTable({
    orderCellsTop: true,        // Sort menggunakan row pertama
    fixedHeader: true,          // Header tetap saat scroll
    responsive: true,           // Responsive design
    pageLength: 25,             // Default 25 rows per page
    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
    language: {
        // Bahasa Indonesia
    },
    columnDefs: [
        {
            targets: 'no-sort',  // Kolom Actions tidak bisa di-sort
            orderable: false
        }
    ]
});
```

### 3. Column Search Implementation

```javascript
initComplete: function () {
    var api = this.api();
    
    // Clone header row untuk input search
    $('#documentsTable thead tr').clone(true).addClass('filters')
        .appendTo('#documentsTable thead');
    
    // Untuk setiap kolom
    api.columns().eq(0).each(function (colIdx) {
        // Skip kolom Actions
        if (colIdx === 6) {
            $('.filters th').eq(colIdx).html('');
            return;
        }
        
        // Tambahkan input search
        var cell = $('.filters th').eq(colIdx);
        var title = $(cell).text();
        $(cell).html('<input type="text" placeholder="Cari ' + title + '" />');
        
        // Event handler untuk search
        $('input', cell)
            .on('keyup change', function () {
                api.column(colIdx)
                    .search(this.value)
                    .draw();
            });
    });
}
```

## Usage

### For Users

1. **Global Search**: Gunakan search box di kanan atas untuk mencari di semua kolom
2. **Column Search**: Ketik di input box di bawah header kolom untuk filter kolom spesifik
3. **Sorting**: Klik header kolom untuk sort data
4. **Pagination**: Pilih jumlah data per halaman di kiri bawah
5. **Clear Filter**: Hapus text di input untuk clear filter

### For Developers

#### Adding Column Search to New Table

1. **Add DataTables ID and Class**:
```html
<table id="yourTable" class="datatable">
```

2. **Mark Non-Sortable Columns**:
```html
<th class="no-sort">Actions</th>
```

3. **Update Controller** - Remove pagination:
```php
$data = Model::with('relations')->get(); // Instead of paginate()
```

4. **Add Scripts** - Copy @push('scripts') section from documents/index.blade.php

5. **Update Table ID** in JavaScript:
```javascript
$('#yourTable').DataTable({ ... });
```

## Benefits

1. **Faster Search** - Users can quickly find specific data
2. **Better UX** - Intuitive search per column
3. **No Page Reload** - All filtering happens client-side
4. **Flexible** - Can combine multiple column filters
5. **Professional** - Industry-standard DataTables library

## Browser Compatibility

- ✅ Chrome/Edge (Latest)
- ✅ Firefox (Latest)
- ✅ Safari (Latest)
- ✅ Mobile Browsers

## Dependencies

- jQuery 3.7.0
- DataTables 1.13.7
- DataTables Responsive 2.5.0

All loaded from CDN, no local installation required.

## Performance

- **Client-side Processing**: All data loaded once, filtering happens in browser
- **Recommended**: Up to 1000 rows for optimal performance
- **For Larger Datasets**: Consider server-side processing (future enhancement)

## Future Enhancements

- [ ] Server-side processing for large datasets
- [ ] Export to Excel/PDF
- [ ] Column visibility toggle
- [ ] Save filter preferences
- [ ] Advanced filters (date range, multi-select)

## Testing

### Test Column Search
1. Go to Documents page
2. Type in "Title" column search
3. Verify only matching titles show
4. Type in multiple columns
5. Verify combined filters work

### Test Sorting
1. Click column header
2. Verify data sorts ascending
3. Click again
4. Verify data sorts descending

### Test Pagination
1. Select "10" from dropdown
2. Verify only 10 rows show
3. Navigate pages
4. Verify pagination works

## Notes

- Column search is case-insensitive
- Search uses "contains" logic (not exact match)
- Actions column is excluded from search and sort
- Empty search clears the filter
- Multiple column filters work together (AND logic)
