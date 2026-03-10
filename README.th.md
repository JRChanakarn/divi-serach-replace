# Custom Divi Search & Replace

เอกสารภาษาอังกฤษ: [README.md](README.md)

ปลั๊กอิน WordPress ขนาดเล็กสำหรับเรนเดอร์ Divi-style shortcodes ให้กลายเป็น static HTML และบันทึกผลลัพธ์กลับลงใน `post_content` ผ่าน WP-CLI

ภายในมี lightweight renderer สำหรับโมดูล Divi พื้นฐาน รวมถึง `et_pb_cta`

## ไฟล์หลัก

- `divi-search-replace.php` - ลงทะเบียนคำสั่ง WP-CLI `wp divi-render replace` สำหรับค้นหาโพสต์หรือเพจที่มี Divi shortcodes, เรนเดอร์เนื้อหา, และบันทึก HTML กลับลงฐานข้อมูล
- `divi-render-only.php` - ตัว renderer แบบ lightweight สำหรับ Divi-style shortcodes ที่พบบ่อย โดยไม่ต้องพึ่งธีม Divi

## การติดตั้ง

1. วางไฟล์ปลั๊กอินทั้งสองไฟล์ไว้ในโฟลเดอร์ปลั๊กอินเดียวกัน เช่น `wp-content/plugins/custom-divi-search-replace/`
2. เปิดใช้งานปลั๊กอินจาก WordPress dashboard หรือโหลดปลั๊กอินใน environment ที่ใช้รัน WP-CLI

## การใช้งาน

รันคำสั่งด้านล่างเพื่อเรนเดอร์ Divi shortcodes ที่รองรับ และเขียน HTML ที่ได้กลับลง `post_content`

```bash
wp divi-render replace --post_type=page --status=publish
```

ออปชันที่รองรับ:

- `--post_type` (ค่าเริ่มต้น: `any`) กรองตาม post type
- `--status` (ค่าเริ่มต้น: `publish,draft,future,private,pending`) รายการ post status แบบคั่นด้วยคอมมา
- `--dry-run` แสดงรายการโพสต์ที่จะถูกอัปเดตโดยยังไม่เขียนข้อมูลจริง

ควรทดสอบด้วย `--dry-run` ก่อน และสำรองฐานข้อมูลก่อนรันคำสั่งจริง

## Shortcodes ที่รองรับ

`et_pb_section`, `et_pb_row`, `et_pb_row_inner`, `et_pb_column`, `et_pb_column_inner`, `et_pb_text`, `et_pb_image`, `et_pb_gallery`, `et_pb_button`, `et_pb_video`, `et_pb_blurb`, `et_pb_divider`, `et_pb_code`, `et_pb_heading`, `et_pb_cta`

## หมายเหตุ

- ตัว renderer พยายามคงโครงสร้างแบบ Divi และสไตล์พื้นฐานไว้ โดยไม่ต้องพึ่งธีม Divi
- โมดูล Divi ที่ยังไม่รองรับจะถูกข้าม และจะไม่ถูกเรนเดอร์
