# Web Design System & Atomic Component Architecture
> **Quy chuẩn Kiến trúc Component Nguyên tử & Hệ thống Khung giao diện Vạn năng**
> Mọi giao diện (Retail, B2B, Service, Portfolio, Media, SaaS) khi thiết kế và lập trình PHẢI tuân thủ đầy đủ 5 tầng thành phần nguyên tử sau đây.

---

## 1. TẦNG LAYOUT & KHUNG ĐIỀU HƯỚNG (LAYOUT & NAVIGATION)

### 1.1. Hệ thống Header (Đầu trang - 3 Tầng)
* **Top Header (Thanh tiện ích trên cùng)**
  * `Ticker / Announcement Banner`: Thanh thông báo chữ chạy hoặc tĩnh (Khuyến mãi, tin khẩn).
  * `Language / Currency Switcher`: Nút chuyển đổi ngôn ngữ (EN/VI) hoặc loại tiền tệ ($/đ).
  * `Micro Navigation`: Cụm link phụ (Tra cứu đơn hàng, Hệ thống đại lý, Tuyển dụng).
  * `Quick Contact Mini`: Hotline / Email hiển thị dạng icon kèm chữ nhỏ.
* **Main Header (Thanh chính)**
  * `Brand Identity / Logo`: Khối chứa logo (Biến thể SVG, Light/Dark mode, Mobile/Desktop logo).
  * `Primary Navigation Menu`: Thanh menu cấp 1 và hệ thống Mega Menu (Dropdown đa cấp).
  * `Search Bar Widget`: Ô tìm kiếm trực tiếp (Inline) hoặc Icon kích hoạt Popup Search.
  * `Action Utilities Matrix`: Cụm icon chức năng (Giỏ hàng kèm số nổi, Tài khoản, Wishlist thả tim).
* **Bottom Header (Thanh danh mục / Xu hướng)**
  * `All Categories Trigger`: Nút bấm bung toàn bộ danh mục sản phẩm/dịch vụ (Sidebar/Dropdown).
  * `Trending Keywords`: Các từ khóa/thẻ tag được tìm kiếm nhiều nhất nằm ngay dưới ô search.
  * `Geographic Location Selector`: Trình chọn khu vực/tỉnh thành để cá nhân hóa kho hàng.

### 1.2. Hệ thống Footer (Chân trang - 3 Tầng)
* **Top Footer (Khối tương tác & Chuyển đổi)**
  * `Newsletter Signup Widget`: Ô nhập Email nhận tin + Nút Submit đăng ký.
  * `Social Connect Matrix`: Cụm icon mạng xã hội (Facebook, TikTok, YouTube, LinkedIn, Zalo...).
* **Main Footer (Khối thông tin cốt lõi)**
  * `Company Profile Block`: Tên doanh nghiệp, Địa chỉ trụ sở, Mã số thuế, Giấy phép ĐKKD.
  * `Link Directories (Multi-column)`: Các cột liên kết nhanh (Về chúng tôi, Hỗ trợ, Chính sách).
  * `Contact Matrix`: Danh sách địa chỉ chi nhánh, showroom kèm link bản đồ đường đi.
* **Bottom Footer (Thanh pháp lý & Bản quyền)**
  * `Copyright Statement`: Dòng chữ bản quyền tiêu chuẩn (`© 2026 [Tên_Công_Ty]. All rights reserved`).
  * `Trust Badges`: Icon chứng nhận (Đã thông báo Bộ Công Thương, DMCA Protected, SSL).
  * `Payment Gateway Logos`: Lưới icon các phương thức thanh toán (Visa, Mastercard, Momo, Napas).

### 1.3. Hệ thống Navigation Khác
* **Mobile Bottom Navigation (Dock Menu)**: Cụm 4-5 icon cố định dưới đáy màn hình điện thoại (Trang chủ, Danh mục, Chat, Tài khoản).
* **Off-Canvas Menu (Hamburger Menu)**: Menu ẩn trượt từ cạnh màn hình ra khi bấm vào icon ba dấu gạch (`三`).
* **Sidebar Menu**: Thanh điều hướng bên trái hoặc phải (Thường dùng cho trang Admin hoặc trang bộ lọc).

---

## 2. TẦNG THÀNH PHẦN NỀN TẢNG (CORE CARD COMPONENTS)

### 2.1. Product Card (Thẻ sản phẩm)
* `Media Container`: Khung chứa ảnh sản phẩm (Hỗ trợ hiệu ứng đổi ảnh thứ 2 khi Hover, Video ngắn).
* `Badges / Tags Overlay`: Nhãn đè lên ảnh (Nhãn giảm giá `-%`, Nhãn xu hướng `Hot/New`, Nhãn trạng thái `Hết hàng`).
* `Brand / Category Label`: Dòng chữ nhỏ hiển thị tên thương hiệu hoặc danh mục cha.
* `Product Title`: Tiêu đề sản phẩm (Cấu hình giới hạn tối đa 2 dòng `line-clamp-2` để đều layout).
* `Rating Stars Element`: Khối hiển thị số sao trung bình (1-5 sao) kèm số lượng đánh giá trong ngoặc.
* `Price Presenter`: Khối hiển thị song song Giá bán hiện tại (đậm/màu) và Giá gốc (gạch ngang).
* `Quick Action Button Matrix`: Icon tương tác nhanh xuất hiện khi hover (Thêm vào giỏ hàng, Xem nhanh - Quickview, Thêm vào Wishlist).

### 2.2. Blog / Article Card (Thẻ bài viết)
* `Thumbnail Container`: Khung ảnh đại diện bài viết (Tỷ lệ chuẩn 16:9 hoặc 4:3).
* `Article Meta Row`: Dòng thông tin phụ bao gồm: Ngày đăng, Chuyên mục, Thời gian đọc ước tính.
* `Article Title`: Tiêu đề bài viết (Chuẩn thẻ H3 hoặc Bold tiêu đề).
* `Excerpt Text`: Đoạn trích dẫn ngắn mở đầu bài viết (Giới hạn ký tự, ẩn trên mobile nếu cần).
* `Author Profile Snapshot`: Avatar nhỏ + Tên tác giả bài viết.
* `Read More Link`: Nút hoặc dòng chữ "Xem thêm" kèm icon mũi tên dịch chuyển khi hover.

### 2.3. Project / Portfolio Card (Thẻ dự án)
* `Project Image Showcase`: Ảnh công trình/dự án thực tế.
* `Meta Specifications Badges`: Các nhãn hiển thị nhanh thông số (Vị trí, Năm hoàn thành, Diện tích).
* `Project Name & Client`: Tên dự án và tên chủ đầu tư/khách hàng.
* `Status Indicator Dot`: Chấm màu hiển thị trạng thái (Xanh: Đã hoàn thành, Vàng: Đang triển khai).

---

## 3. TẦNG TIỆN ÍCH & TRÌNH ĐIỀU HƯỚNG (WIDGETS & PAGINATION)

### 3.1. Hệ thống Phân trang (Pagination Elements)
* `Numbered Pagination`: Thanh phân trang truyền thống chứa số trang (`Trước` `1` `2` `3` `...` `10` `Sau`).
* `Load More Controller`: Nút bấm "Xem thêm sản phẩm/bài viết" để tải dữ liệu bất đồng bộ (AJAX).
* `Infinite Scroll Loader`: Spinner biểu tượng loading xoay tròn, tự động kích hoạt tải dữ liệu khi cuộn xuống đáy.

### 3.2. Widget Nổi cố định (Sticky / Floating Widgets)
* `Back to Top Button`: Nút mũi tên ẩn/hiện dựa trên khoảng cách cuộn chuột, giúp cuộn nhanh lên đầu trang.
* `Conversion Floaties / Hotlines`: Cụm nút liên hệ nhanh dạng bong bóng nổi (Icon Gọi điện, Chat Zalo, Chat Messenger).
* `Accessibility Panel Widget`: Bộ công cụ nổi điều chỉnh nhanh cỡ chữ, độ tương phản cho người hạn chế thị lực.

### 3.3. Trình chuyển đổi & Hiển thị Nội dung nâng cao
* `Breadcrumb Component`: Thanh đường dẫn định vị vị trí người dùng (`Trang chủ` / `Danh mục lớn` / `Danh mục con`).
* `Accordion / Toggle Group`: Khối tiêu đề gập mở nội dung (Thường dùng cho mô tả thông số chi tiết hoặc trang FAQ).
* `Tabs Switcher`: Thanh tab ngang/dọc dùng để đổi khối nội dung hiển thị mà không làm tải lại trang.
* `Table of Contents (ToC)`: Khối mục lục tự động cào các thẻ H2, H3 trong bài viết viết, nhấp vào tự cuộn đến vùng (Smooth Scroll).
* `Media Lightbox Wrapper`: Popup mở bung bộ sưu tập ảnh hoặc trình phát video overlay khi nhấp vào thumbnail.
* `Countdown Timer Widget`: Đồng hồ đếm ngược thời gian (Ngày : Giờ : Phút : Giây) phục vụ Flash Sale hoặc đếm ngược sự kiện.

---

## 4. TẦNG BIỂU MẪU & KHỐI CHỐT CHUYỂN ĐỔI (FORMS & CTA)

### 4.1. Hệ thống Form & Trường nhập liệu (Input Elements)
* `Text Input Field`: Ô nhập liệu cơ bản (Họ tên, Số điện thoại, Email) có cấu hình Validate lỗi trực tiếp.
* `Password Field Indicator`: Ô nhập mật khẩu tích hợp icon Ẩn/Hiện mật khẩu (Mắt đóng/mở).
* `Textarea Component`: Khung nhập liệu văn bản dài (Lời nhắn, Địa chỉ chi tiết, Nội dung khiếu nại).
* `Dropdown / Select Option Triggers`: Hộp chọn đổ xuống để chọn thuộc tính (Tỉnh/Thành, Quận/Huyện, Gói dịch vụ).
* `Checkbox & Radio Buttons`: Nút chọn nhiều (Checkbox) hoặc chọn một trong nhiều (Radio) kèm nhãn chữ đi kèm.
* `File Uploader Interface`: Vùng kéo thả hoặc bấm để upload file đính kèm (Ảnh sản phẩm lỗi, file CV ứng tuyển dạng PDF).
* `Form Submit Button`: Nút gửi form đi (Hỗ trợ trạng thái Loading Spinner khi đang gửi dữ liệu).

### 4.2. Khối chốt chuyển đổi (Call-to-Action - CTA Components)
* `Inline CTA Button`: Nút hành động tiêu chuẩn (Biến thể: Primary - Nổi bật, Secondary - Phụ, Outline - Đường viền).
* `Hero CTA Block`: Khối tiêu đề giật gân lớn kèm 2 nút bấm tương phản đặt tại trung tâm trang đầu.
* `Section CTA Banner`: Dải băng rộng nằm cắt ngang trang web chứa thông điệp ngắn và nút đăng ký/gọi ngay.
* `Lead Capture Form Block`: Khối form ngắn đặt cố định bên cạnh nội dung bài viết/dự án để hứng thông tin tư vấn nhanh.

---

## 5. TẦNG TRẠNG THÁI HỆ THỐNG & FEEDBACK (SYSTEM STATES)

* `Skeleton Loaders`: Khung xương xám chuyển động mờ (Shimmer Effect) mô phỏng layout bài viết/sản phẩm khi đang đợi API tải dữ liệu.
* `Toast Messages / Alert Banners`: Thanh thông báo bật ra góc màn hình rồi tự ẩn (Thành công - Xanh, Lỗi - Đỏ, Cảnh báo - Vàng).
* `Modal / Popup Wrapper`: Khung cấu trúc cửa sổ bật lên giữa màn hình làm mờ nền sau (Dùng làm Form xem nhanh, Form báo giá).
* `Empty State Visual`: Giao diện gồm hình minh họa vector + chữ thông báo khi "Giỏ hàng trống" hoặc "Không tìm thấy kết quả tìm kiếm".
* `404 Error Component`: Khối giao diện thông báo đường dẫn không tồn tại kèm nút điều hướng quay lại Trang chủ.
* `Maintenance Mode Overlay`: Màn hình khóa toàn trang báo hệ thống đang bảo trì kèm đồng hồ hẹn giờ mở lại.
