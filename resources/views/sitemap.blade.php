<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach($staticUrls as $u)
  <url>
    <loc>{{ $u }}</loc>
    <changefreq>daily</changefreq>
    <priority>0.8</priority>
  </url>
@endforeach
@foreach($categories as $cat)
  <url>
    <loc>{{ route('category.show', $cat->slug) }}</loc>
    <lastmod>{{ optional($cat->updated_at)->toAtomString() ?? now()->toAtomString() }}</lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.7</priority>
  </url>
@endforeach
@foreach($products as $prod)
  <url>
    <loc>{{ route('product.show', $prod->slug) }}</loc>
    <lastmod>{{ optional($prod->updated_at)->toAtomString() ?? now()->toAtomString() }}</lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.9</priority>
  </url>
@endforeach
</urlset>
