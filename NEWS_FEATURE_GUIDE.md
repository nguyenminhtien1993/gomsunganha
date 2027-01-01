# HƯỚNG DẪN SỬ DỤNG TÍNH NĂNG TIN TỨC

## Đã hoàn thành:

### 1. Backend News Management (Admin Panel)
- **Model News** với đầy đủ relationships và accessors
- **Controller News** với CRUD hoàn chỉnh (index, create, store, show, edit, update, destroy)
- **Views Backend:**
  - `index.blade.php`: Danh sách tin tức với phân trang
  - `create.blade.php`: Form tạo tin tức mới
  - `edit.blade.php`: Form chỉnh sửa tin tức
  - `show.blade.php`: Xem chi tiết tin tức

### 2. Frontend News Display
- **Controller Frontend News** 
- **Views Frontend:** (đã có sẵn)
  - `index.blade.php`: Trang danh sách tin tức với filter
  - `show.blade.php`: Trang chi tiết tin tức
  - `_news_list.blade.php`: Partial view hiển thị danh sách

### 3. Database & Routes
- **Migration** với đầy đủ cấu trúc bảng news
- **Seeder** với dữ liệu mẫu 6 bài viết
- **Routes:** 
  - Backend: `admin/news/*` (resource routes)
  - Frontend: `tin-tuc/*`

### 4. File Upload
- Storage link đã được tạo (`php artisan storage:link`)
- Thư mục `storage/app/public/news` đã được tạo để lưu ảnh

## Cách sử dụng:

### Backend (Admin Panel):
1. Truy cập: `http://localhost:8001/admin/news`
2. Click "Thêm tin tức mới" để tạo bài viết
3. Điền thông tin: tiêu đề, tóm tắt, nội dung, danh mục, trạng thái
4. Upload ảnh (tùy chọn)
5. Chọn thời gian xuất bản (tự động nếu để trống)

### Frontend:
1. Truy cập: `http://localhost:8001/tin-tuc`
2. Filter theo danh mục: Sự kiện, Khuyến mãi, Cộng đồng
3. Click vào bài viết để xem chi tiết

## Tính năng:

### Backend:
- ✅ Quản lý CRUD tin tức đầy đủ
- ✅ Upload và quản lý ảnh
- ✅ Quản lý trạng thái (Draft, Published, Archived)
- ✅ Tự động tạo slug từ tiêu đề
- ✅ Validation form đầy đủ
- ✅ Soft delete (xóa mềm)
- ✅ Phân trang
- ✅ Toast notifications

### Frontend:
- ✅ Hiển thị danh sách tin tức với phân trang
- ✅ Filter theo danh mục với AJAX
- ✅ Xem chi tiết bài viết
- ✅ Hiển thị bài viết liên quan
- ✅ Đếm lượt xem tự động
- ✅ Responsive design
- ✅ SEO friendly URLs

### Model Features:
- ✅ Relationships với User (author)
- ✅ Accessors cho image_url và category_name
- ✅ Scopes để filter published và by category
- ✅ Auto slug generation
- ✅ Soft deletes
- ✅ View counter

## Cấu trúc Database:
```
news table:
- id (bigint)
- title (string)
- slug (string, unique)
- summary (text, nullable)
- content (longtext)
- image (string, nullable)
- category (enum: events, promotions, community)
- status (enum: draft, published, archived)
- views (integer, default 0)
- published_at (timestamp, nullable)
- user_id (foreign key to users)
- timestamps
- deleted_at (soft delete)
```

## Test Data:
- 6 bài viết mẫu đã được tạo
- 5 bài published, 1 bài draft
- Đa dạng category
- Có lượt xem mẫu

## Next Steps (Tùy chọn):
1. Thêm Rich Text Editor (CKEditor/TinyMCE)
2. Thêm tags cho bài viết
3. Comment system
4. Search functionality
5. Email notifications
6. Social media sharing
7. SEO meta fields

## Server đang chạy:
- URL: http://localhost:8001
- Backend: http://localhost:8001/admin/news
- Frontend: http://localhost:8001/tin-tuc