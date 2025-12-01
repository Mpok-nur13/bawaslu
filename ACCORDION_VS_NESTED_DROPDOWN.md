# Accordion vs Nested Dropdown - Visual Guide

## 🎯 Perbedaan Utama

### **ACCORDION** (Pemilu/Pilkada)
```
📁 Pemilu (hover)
  ↓ KLIK untuk expand
  📅 2019 ← Level 1 (bold, icon kalender, background putih)
    ↓ KLIK untuk expand
    📂 SDM ← Level 2 (semi-bold, icon arrow, background abu-abu)
      ↓ KLIK untuk expand
      • SK ← Level 3 (normal, bullet, background putih)
      • Laporan
      • Berita Acara
```

**Karakteristik:**
- ✅ Expand **KE BAWAH** (vertical)
- ✅ Menggunakan **CLICK** untuk expand/collapse
- ✅ Semua level dalam **SATU DROPDOWN**
- ✅ Visual hierarchy dengan **indentasi** dan **background color**
- ✅ Icon berbeda per level (kalender, arrow, bullet)

---

### **NESTED DROPDOWN** (Menu Lain)
```
📁 Profil & Struktur Organisasi (hover)
  ↓ Dropdown muncul
  📄 Profil Lembaga
  📄 Profil Pimpinan
  📄 Profil Sekertariat → (hover)
                          ↓ Nested dropdown muncul DI SAMPING →
                          📄 Sub Item 1
                          📄 Sub Item 2
```

**Karakteristik:**
- ✅ Muncul **DI SAMPING KANAN** (horizontal)
- ✅ Menggunakan **HOVER** untuk show/hide
- ✅ Setiap level dalam **DROPDOWN TERPISAH**
- ✅ Border merah di sisi kiri nested dropdown
- ✅ Shadow dan spacing untuk visual separation

---

## 🎨 Visual Styling

### **Accordion Levels:**

**Level 1 (Year):**
```css
- Font: Bold (font-bold)
- Padding: px-5 py-3
- Background: White
- Hover: Red-50
- Icon: Calendar (red-600)
- Arrow: Down (red-600)
- Border: Bottom gray-200
```

**Level 2 (Division):**
```css
- Font: Semi-bold (font-semibold)
- Padding: pl-8 pr-4 py-2.5
- Background: Gray-50
- Hover: Red-100
- Icon: Arrow right (gray-500)
- Arrow: Down (gray-500)
- Border: Bottom gray-200
```

**Level 3 (Items):**
```css
- Font: Normal
- Padding: pl-12 pr-4 py-2.5
- Background: White
- Hover: Red-50
- Icon: Bullet (gray-400)
- Border-left: Transparent → Red-600 on hover
```

---

### **Nested Dropdown:**

**Main Dropdown:**
```css
- Position: Absolute (below parent)
- Background: White
- Border-radius: 0.5rem
- Shadow: 0 10px 25px
- Border: 1px solid gray
```

**Nested Dropdown:**
```css
- Position: Absolute (right of parent)
- Left: calc(100% + 0.5rem)
- Border-left: 3px solid red-600 ← VISUAL SEPARATOR
- Shadow: Stronger (0 10px 25px)
- Z-index: Higher (52 vs 50)
```

---

## 📊 Comparison Table

| Feature | Accordion | Nested Dropdown |
|---------|-----------|-----------------|
| **Direction** | Vertical (down) | Horizontal (right) |
| **Trigger** | Click | Hover |
| **Container** | Single dropdown | Multiple dropdowns |
| **Visual Separation** | Indentation + Background | Border + Shadow + Position |
| **Use Case** | Deep hierarchy (3+ levels) | Shallow hierarchy (2 levels) |
| **Example** | Pemilu, Pilkada | Profil, Regulasi |

---

## 🔧 Implementation

### **Accordion:**
```blade
@if(in_array(strtolower($menu->title), ['pemilu', 'pilkada']))
    @include('components.dropdown-menu-accordion', ['children' => $menu->activeChildren])
@endif
```

### **Nested Dropdown:**
```blade
@else
    @include('components.dropdown-menu', ['children' => $menu->activeChildren, 'level' => 1])
@endif
```

---

## ✅ Visual Checklist

### **Accordion harus:**
- [ ] Level 1 (Year) bold dengan icon kalender
- [ ] Level 2 (Division) semi-bold dengan icon arrow
- [ ] Level 3 (Items) normal dengan bullet
- [ ] Background berbeda per level (white → gray → white)
- [ ] Indentasi jelas (px-5 → pl-8 → pl-12)
- [ ] Border bottom di setiap section

### **Nested Dropdown harus:**
- [ ] Muncul di samping kanan parent
- [ ] Border merah di sisi kiri
- [ ] Shadow lebih kuat dari parent
- [ ] Spacing 0.5rem dari parent
- [ ] Hover area untuk smooth transition

---

## 🎯 Expected Result

**Accordion (Pemilu/Pilkada):**
```
┌─────────────────────────────┐
│ 📅 2019                  ▼  │ ← Bold, white bg
├─────────────────────────────┤
│   📂 SDM                 ▼  │ ← Semi-bold, gray bg
│   📂 Penanganan          ▼  │
│   📂 Pengawasan          ▼  │
└─────────────────────────────┘
```

**Nested Dropdown:**
```
┌──────────────┐
│ Profil       │
│ Pimpinan  →  │ ┌──────────────┐
│ Sekertariat  │ │ Sub Item 1   │ ← Muncul di samping
└──────────────┘ │ Sub Item 2   │
                 └──────────────┘
```

---

## 🚀 Testing

1. **Clear cache:**
   ```bash
   php artisan view:clear
   php artisan cache:clear
   ```

2. **Clear browser cache:** Ctrl + F5

3. **Test Accordion:**
   - Hover "Pemilu"
   - Klik "2019" → harus expand dengan visual hierarchy jelas
   - Klik "SDM" → harus expand dengan indentasi lebih dalam

4. **Test Nested Dropdown:**
   - Hover "Profil & Struktur Organisasi"
   - Hover submenu → nested dropdown muncul di samping

5. **Visual Check:**
   - Accordion: Indentasi jelas, background berbeda
   - Nested: Muncul di samping, border merah, shadow
