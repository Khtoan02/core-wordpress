<?php
/**
 * Enrich all Post and Product Categories with rich HTML content, buying/reading guides, and inline media images.
 */

define('WP_USE_THEMES', false);
require_once dirname(__DIR__) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/taxonomy.php';

// Remove HTML filters temporarily to allow rich HTML in term descriptions
remove_filter('pre_term_description', 'wp_filter_kses');
remove_filter('term_description', 'wp_kses_data');

echo "🎨 Bắt đầu cập nhật nội dung chi tiết & hình ảnh cho toàn bộ Danh mục (Categories)...\n\n";

// Get available media attachments
$media_posts = get_posts([
    'post_type'      => 'attachment',
    'post_mime_type' => 'image',
    'posts_per_page' => 100,
    'post_status'    => 'inherit'
]);

$media_items = [];
foreach ($media_posts as $m) {
    $media_items[] = [
        'id'  => $m->ID,
        'url' => wp_get_attachment_url($m->ID),
        'title' => $m->post_title
    ];
}

if (empty($media_items)) {
    echo "⚠️ Chưa có media, sẽ dùng fallback URL\n";
}

function get_random_cat_media() {
    global $media_items;
    if (!empty($media_items)) {
        return $media_items[array_rand($media_items)];
    }
    return [
        'id'  => 0,
        'url' => 'https://picsum.photos/1200/600',
        'title' => 'Category Banner'
    ];
}

// -------------------------------------------------------------
// 1. ENRICH POST CATEGORIES
// -------------------------------------------------------------
echo "📝 Đang cập nhật nội dung cho Danh mục Bài viết (Post Categories)...\n";

$post_cats = get_terms([
    'taxonomy'   => 'category',
    'hide_empty' => false
]);

$post_cat_updated = 0;
foreach ($post_cats as $cat) {
    if ($cat->slug === 'uncategorized') continue;
    
    $m1 = get_random_cat_media();
    $m2 = get_random_cat_media();
    
    $rich_desc = <<<HTML
<div class="category-rich-content space-y-6 my-6">
  <div class="category-lead-box p-6 bg-gradient-to-r from-sky-50 to-indigo-50/60 border border-sky-100 rounded-2xl">
    <h3 class="text-xl font-bold text-slate-900 mb-2">🌟 Chuyên đề: {$cat->name}</h3>
    <p class="text-slate-600 leading-relaxed text-sm">
      Chào mừng bạn đến với chuyên mục <strong>{$cat->name}</strong>. Tại đây, chúng tôi tổng hợp các bài viết phân tích chuyên sâu, hướng dẫn thực hành từng bước và cập nhật những xu hướng nghiên cứu thực chứng mới nhất nhằm mang đến cho bạn góc nhìn toàn diện và giá trị ứng dụng cao nhất.
    </p>
  </div>

  <figure class="category-banner-figure my-6">
    <img src="{$m1['url']}" alt="Tổng quan chuyên mục {$cat->name}" class="rounded-2xl w-full object-cover shadow-lg max-h-[380px]">
    <figcaption class="text-center text-xs text-slate-500 mt-2 italic">Hình 1: Bản đồ định hướng kiến thức và tiêu điểm chuyên môn trong danh mục {$cat->name}.</figcaption>
  </figure>

  <div class="category-highlights grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="p-4 bg-white border border-slate-200/80 rounded-xl shadow-sm">
      <h4 class="font-bold text-slate-800 mb-1 flex items-center gap-2">🎯 Mục tiêu & Giá trị cốt lõi</h4>
      <p class="text-xs text-slate-600 leading-relaxed">Cung cấp kiến thức chuẩn hóa, có dẫn chứng khoa học và kiểm chứng thực tiễn, giúp người đọc nắm bắt bản chất vấn đề.</p>
    </div>
    <div class="p-4 bg-white border border-slate-200/80 rounded-xl shadow-sm">
      <h4 class="font-bold text-slate-800 mb-1 flex items-center gap-2">🚀 Định hướng thực hành</h4>
      <p class="text-xs text-slate-600 leading-relaxed">Các bài viết đi kèm hướng dẫn chi tiết (Step-by-step), biểu đồ phân tích và case-study giải quyết bài toán thực tế.</p>
    </div>
  </div>

  <div class="category-guide-box bg-slate-50 border-l-4 border-sky-500 p-5 rounded-r-xl text-sm text-slate-700">
    <strong class="text-slate-900 block mb-1">💡 Lộ trình đọc khuyến nghị:</strong>
    Hãy bắt đầu với các bài viết nền tảng ở đầu trang, sau đó đào sâu vào các chuyên đề kỹ thuật nâng cao được phân loại chi tiết theo từng chủ đề bên dưới.
  </div>
</div>
HTML;

    wp_update_term($cat->term_id, 'category', [
        'description' => $rich_desc
    ]);
    
    // Set category meta for themes that support category images
    update_term_meta($cat->term_id, 'thumbnail_id', $m1['id']);
    update_term_meta($cat->term_id, 'category_image', $m1['url']);
    update_term_meta($cat->term_id, 'image', $m1['id']);
    update_term_meta($cat->term_id, 'term_image', $m1['url']);
    
    $post_cat_updated++;
}
echo "✅ Đã cập nhật xong {$post_cat_updated} danh mục bài viết có đầy đủ ảnh và nội dung chuyên sâu!\n\n";

// -------------------------------------------------------------
// 2. ENRICH PRODUCT CATEGORIES (WooCommerce)
// -------------------------------------------------------------
echo "🛒 Đang cập nhật nội dung cho Danh mục Sản phẩm (Product Categories)...\n";

$prod_cats = get_terms([
    'taxonomy'   => 'product_cat',
    'hide_empty' => false
]);

$prod_cat_updated = 0;
foreach ($prod_cats as $pcat) {
    if ($pcat->slug === 'uncategorized') continue;
    
    $m1 = get_random_cat_media();
    $m2 = get_random_cat_media();
    
    $rich_prod_desc = <<<HTML
<div class="product-category-rich-content space-y-6 my-6">
  <div class="prod-cat-hero-banner p-6 bg-gradient-to-br from-slate-900 via-slate-800 to-indigo-950 text-white rounded-2xl shadow-xl relative overflow-hidden">
    <div class="relative z-10 max-w-3xl">
      <span class="inline-block px-3 py-1 bg-sky-500/20 text-sky-300 border border-sky-400/30 rounded-full text-xs font-bold uppercase tracking-wider mb-3">Bộ Sưu Tập Chính Hãng</span>
      <h2 class="text-2xl md:text-3xl font-extrabold mb-2 text-white">{$pcat->name}</h2>
      <p class="text-slate-300 text-sm leading-relaxed">
        Khám phá bộ sưu tập <strong>{$pcat->name}</strong> được tuyển chọn kỹ lưỡng theo tiêu chuẩn chất lượng cao nhất. Đảm bảo 100% chính hãng, bảo hành toàn diện và trải nghiệm mua sắm đẳng cấp.
      </p>
    </div>
  </div>

  <figure class="category-banner-figure my-6">
    <img src="{$m1['url']}" alt="Bộ sưu tập {$pcat->name}" class="rounded-2xl w-full object-cover shadow-lg max-h-[380px]">
    <figcaption class="text-center text-xs text-slate-500 mt-2 italic">Bộ sưu tập sản phẩm cao cấp thuộc phân khúc {$pcat->name}.</figcaption>
  </figure>

  <div class="product-cat-features grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl text-center">
      <div class="text-2xl mb-2">🛡️</div>
      <h4 class="font-bold text-slate-800 text-sm mb-1">Cam Kết Chính Hãng</h4>
      <p class="text-xs text-slate-500">Đầy đủ tem niêm phong và chứng nhận nguồn gốc xuất xứ rõ ràng.</p>
    </div>
    <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl text-center">
      <div class="text-2xl mb-2">⚡</div>
      <h4 class="font-bold text-slate-800 text-sm mb-1">Giao Hàng Hỏa Tốc</h4>
      <p class="text-xs text-slate-500">Đóng gói chuẩn quy cách, giao hàng nhanh chóng trong 24h - 48h.</p>
    </div>
    <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl text-center">
      <div class="text-2xl mb-2">🔄</div>
      <h4 class="font-bold text-slate-800 text-sm mb-1">Đổi Trả Dễ Dàng</h4>
      <p class="text-xs text-slate-500">Hỗ trợ 1 đổi 1 trong 30 ngày nếu phát sinh lỗi kỹ thuật từ nhà sản xuất.</p>
    </div>
  </div>

  <div class="buying-guide-box bg-sky-50/70 border border-sky-200 p-5 rounded-2xl">
    <h4 class="font-bold text-slate-900 text-sm mb-2 flex items-center gap-2">
      <span>📌</span> Hướng Dẫn Lựa Chọn Sản Phẩm Phù Hợp:
    </h4>
    <ul class="list-disc list-inside text-xs text-slate-600 space-y-1.5">
      <li>Xác định chính xác nhu cầu sử dụng và khoảng ngân sách đầu tư tối ưu.</li>
      <li>Tham khảo kỹ bảng thông số kỹ thuật chi tiết tại trang từng sản phẩm.</li>
      <li>Đọc đánh giá và trải nghiệm thực tế từ các khách hàng đã mua trước đó.</li>
      <li>Liên hệ đội ngũ chuyên viên tư vấn 24/7 để nhận giải đáp và ưu đãi độc quyền.</li>
    </ul>
  </div>
</div>
HTML;

    wp_update_term($pcat->term_id, 'product_cat', [
        'description' => $rich_prod_desc
    ]);
    
    // Set WooCommerce Category Thumbnail ID
    update_term_meta($pcat->term_id, 'thumbnail_id', $m1['id']);
    update_term_meta($pcat->term_id, 'category_image', $m1['url']);
    update_term_meta($pcat->term_id, 'term_image', $m1['url']);
    update_term_meta($pcat->term_id, 'banner_id', $m2['id']);
    update_term_meta($pcat->term_id, 'banner_image', $m2['url']);
    
    $prod_cat_updated++;
}
echo "✅ Đã cập nhật xong {$prod_cat_updated} danh mục sản phẩm WooCommerce có đầy đủ banner, ảnh đại diện & nội dung mua sắm!\n\n";

echo "🎉 HOÀN TẤT: Tất cả danh mục bài viết và sản phẩm đã có nội dung phong phú và hình ảnh đầy đủ!\n";
