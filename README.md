
# MiniShop — Phiếu 04: PDO CRUD bảng `categories`

## 1. Thông tin kết nối
| Mục | Giá trị |
|---|---|
| Host | `127.0.0.1` |
| Database | `minishop_cse485` |
| User | `root` |
| Pass | (trống — mặc định XAMPP; đổi trong `config.php` nếu máy bạn khác) |
| Charset | `utf8mb4` |

## 2. Cách import schema
1. Mở **phpMyAdmin** (hoặc dùng CLI `mysql -u root -p`).
2. Import file `schema.sql` (tab **Import** > chọn file > Go), hoặc chạy:
   ```bash
   mysql -u root -p < schema.sql
   ```
3. Lệnh trên sẽ tự tạo database `minishop_cse485`, bảng `categories`, và seed sẵn 3 danh mục gốc: `Ban phim`, `Chuot`, `Man hinh`.

## 3. Kiểm tra nhanh sau khi import
```sql
USE minishop_cse485;
SELECT COUNT(*) FROM categories;   -- kỳ vọng: 3
SELECT * FROM categories;
```

## 4. Cấu trúc thư mục
```
minishop-04/
├── schema.sql     ← tạo DB + bảng + seed
├── config.php     ← hàm db(): PDO (kết nối dùng chung)
├── list.php       ← Read (danh sách) + Create (form thêm)
├── edit.php       ← Read 1 dòng + Update
├── delete.php     ← Delete (chỉ nhận POST)
└── README.md
```

## 5. Chạy trên máy khác
1. Copy cả thư mục vào `htdocs/minishop-04/` trong XAMPP.
2. Bật Apache + MySQL từ XAMPP Control Panel.
3. Import `schema.sql` như bước 2.
4. Mở `http://localhost/minishop-04/list.php`.
5. Nếu MySQL của bạn có mật khẩu root, sửa biến `$pass` trong `config.php`.

## 6. Ghi chú kỹ thuật
- Mọi câu SQL có dữ liệu động đều dùng `prepare()` + `execute()` (placeholder `?`), không nối chuỗi trực tiếp — chống SQL Injection.
- Trùng tên danh mục (`UNIQUE` trên cột `name`) được bắt bằng `try/catch PDOException`, mã lỗi `23000`, hiển thị thông báo thân thiện thay vì trang trắng.
- Xóa dùng **POST + confirm JS**, sau khi xóa redirect về `list.php` (mẫu PRG — Post/Redirect/Get) để tránh xóa lặp khi F5.
=======
# cse485-ms-04
