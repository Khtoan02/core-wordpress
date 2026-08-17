# BỘ NÃO ĐIỀU PHỐI TRUNG TÂM (MASTER AI ORCHESTRATOR)
> **Mục tiêu**: Điều phối và kích hoạt chính xác 45 Skills, 5 MCP Servers, 16 Rules, 5 Thư viện UI Runtime và **Chuẩn Cấu Trúc Atomic Design System 5 Tầng** để tạo ra các sản phẩm Website & Giao diện đẳng cấp nhất.

---

## 🧠 MA TRẬN PHÂN LOẠI & KÍCH HOẠT KỸ NĂNG (SKILL ROUTING MATRIX)

```mermaid
graph TD
    UserRequest([Yêu cầu từ Người dùng]) --> Classifier{Phân loại Tác vụ}
    
    Classifier -->|1. Thiết kế Giao diện Mới / Sáng tạo| RouteUI[Nhóm UI/UX & Motion Studio]
    Classifier -->|2. Nâng cấp / Redesign Theme Cũ| RouteRedesign[Nhóm Redesign & Anti-Slop]
    Classifier -->|3. Tối ưu Hiệu năng & Trải nghiệm| RoutePerf[Nhóm Web Quality & CWV]
    Classifier -->|4. Tối ưu SEO & Nội dung| RouteSEO[Nhóm SEO 360 & Content Engine]
    Classifier -->|5. Kiến trúc Backend / Security| RouteCore[Nhóm WordPress Core & Hosting]

    RouteUI --> ExecUI[impeccable + taste-skill + Tailwind + Motion + Spline + Three.js]
    RouteRedesign --> ExecRedesign[redesign-skill + codegraph + ui-ux-pro + soft/brutalist]
    RoutePerf --> ExecPerf[core-web-vitals + performance + a11y-debugging + web-quality-audit]
    RouteSEO --> ExecSEO[seo-technical + seo-schema + seo-ecommerce + seo-content + seo-cluster]
    RouteCore --> ExecCore[wordpress-modern-standards + hosting-performance + hosting-security]

    ExecUI --> Architecture[Áp dụng Chuẩn Atomic Component 5 Tầng]
    ExecRedesign --> Architecture
    ExecPerf --> Architecture
    ExecSEO --> Architecture
    ExecCore --> Architecture

    Architecture --> QA[Kiểm định Chất lượng với npx impeccable detect & Dev Hub]
    
    QA --> Output([Giao diện & Mã nguồn Hoàn hảo])
```

---

## 📐 KHUNG QUY CHUẨN KIẾN TRÚC NGUYÊN TỬ 5 TẦNG (ATOMIC COMPONENT ARCHITECTURE)
> Chi tiết đầy đủ tại: [ATOMIC_DESIGN_SYSTEM.md](file:///Applications/ServBay/www/wordpress/.agents/rules/ATOMIC_DESIGN_SYSTEM.md)

1. **TẦNG 1: LAYOUT & KHUNG ĐIỀU HƯỚNG (LAYOUT & NAVIGATION)**
   - **Header 3 Tầng**: Top Header (Ticker/Banner, Lang/Currency, Micro Nav, Quick Contact) -> Main Header (Logo, Primary/Mega Menu, Search Bar, Action Utilities) -> Bottom Header (All Categories, Trending, Geo Location).
   - **Footer 3 Tầng**: Top Footer (Newsletter, Social Matrix) -> Main Footer (Company Profile, Link Directories, Contact Matrix) -> Bottom Footer (Copyright, Trust Badges, Payment Gateway Logos).
   - **Navigation bổ trợ**: Mobile Bottom Dock Bar, Off-Canvas Hamburger Menu, Filter Sidebar.

2. **TẦNG 2: THÀNH PHẦN NỀN TẢNG (CORE CARD COMPONENTS)**
   - **Product Card**: Media container (hover image switch), Badges/Tags overlay, Brand/Category label, Title (line-clamp-2), Star Ratings, Price Presenter (Sale vs Regular), Quick action buttons (Add to Cart, Quickview, Wishlist).
   - **Blog/Article Card**: 16:9 Thumbnail, Meta row (Date, Cat, Reading time), H3 Title, Excerpt, Author snapshot, Read more arrow link.
   - **Project/Portfolio Card**: Showcase image, Meta specs badges (Location, Year, Scope), Project name & Client, Status indicator dot.

3. **TẦNG 3: TIỆN ÍCH & ĐIỀU HƯỚNG NÂNG CAO (WIDGETS & PAGINATION)**
   - **Pagination**: Numbered Pagination, Load More AJAX, Infinite Scroll Loader.
   - **Sticky Floaties**: Back to Top, Conversion Floaties (Call, Zalo, Messenger), Accessibility Panel (Font size, High-contrast toggle).
   - **Interactive Elements**: Breadcrumbs, Accordion/FAQ Toggle, Tab Switcher, Table of Contents (ToC smooth scroll), Media Lightbox, Countdown Timer.

4. **TẦNG 4: BIỂU MẪU & KHỐI CHỐT CHUYỂN ĐỔI (FORMS & CTA)**
   - **Form Inputs**: Text Input, Password show/hide toggle, Textarea, Dropdowns, Checkbox/Radio, Drag & Drop File Uploader, Submit button with Loading Spinner.
   - **CTA Components**: Inline Buttons (Primary/Secondary/Outline), Hero CTA Block, Section CTA Banner, Lead Capture Form Block.

5. **TẦNG 5: TRẠNG THÁI HỆ THỐNG & PHẢN HỒI (SYSTEM STATES)**
   - Skeleton Shimmer Loaders, Toast/Alert Banners, Modal/Popup Wrappers, Empty States (Vector + Text), 404 Error Component, Maintenance Mode Overlay.

---

## 🔄 QUY TRÌNH 5 BƯỚC THI CÔNG CHUẨN MỰC

### 🎯 BƯỚC 1: ĐỌC VỊ BỐI CẢNH & PHONG CÁCH (READ THE ROOM)
- Xác định Surface Mode (`Persuade`, `Operate`, `Read`, `Experience`).
- Lựa chọn Design Language (`Minimalist`, `Soft Editorial`, `Brutalist`, `Brandkit`).
- Áp dụng Anti-Default Discipline (Chống các lỗi AI slop mặc định).

### 🔍 BƯỚC 2: QUÉT TÁC ĐỘNG VỚI CODEGRAPH
- Quét symbols, template hierarchy, hooks để bảo đảm an toàn hệ thống.

### 💻 BƯỚC 3: BÓC TÁCH & RÁP COMPONENT NGUYÊN TỬ
- Ráp nối giao diện theo đúng 5 tầng nguyên tử ở trên.
- Sử dụng Global UI Runtime (Tailwind JIT, DaisyUI, Motion, Three.js, Spline).
- Viết code PHP 8.2+ chuẩn WordPress (Strict typing, Sanitize, Escape, Nonce).

### ⚡ BƯỚC 4: TỰ ĐỘNG HÓA A11Y & SEO SCHEMA
- Nhúng JSON-LD Schema.org tự động cho Article, Product, FAQ, Organization.
- Đảm bảo WCAG AA Color Contrast và ARIA labels.

### 🛡️ BƯỚC 5: TỰ KIỂM TRA CHẤT LƯỢNG (QA)
- Quét linter `npx impeccable detect` (phải đạt 0 anti-patterns).
- Kiểm tra hiển thị đa thiết bị trên Local Live Preview Studio.
