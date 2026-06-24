<?php
/**
 * Reusable phoenix mark. Used until real logo PNGs are dropped in
 * assets/images/. If a logo.png exists it is preferred; otherwise this
 * gradient SVG placeholder renders.
 *
 * Usage: phoenix_svg('hero');  // unique id prefix to avoid gradient clashes
 */
function phoenix_svg(string $idPrefix = 'p"', float $opacity = 1.0): string
{
    $g = 'grad_' . preg_replace('/[^a-z0-9]/i', '', $idPrefix);
    return <<<SVG
<svg class="phoenix-mark" viewBox="0 0 240 200" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Al-Anqa phoenix" style="opacity:{$opacity}">
  <defs>
    <linearGradient id="{$g}" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#f97316"/>
      <stop offset="45%" stop-color="#dc2626"/>
      <stop offset="100%" stop-color="#16a34a"/>
    </linearGradient>
  </defs>
  <g fill="url(#{$g})">
    <path d="M120 18c-8 18-6 33 6 46-20-6-36-2-50 12 16-2 27 2 35 12-22 4-37 16-44 36 18-12 33-15 47-10-10 14-12 28-6 44 8-16 19-26 33-30-2 22 4 39 20 53 4-22 1-40-8-55 17 6 33 3 49-9-17-2-29-9-36-21 21 1 38-7 51-26-20 8-36 8-49 1 12-11 18-25 18-43-13 13-25 19-38 19 6-15 5-30-3-46-2 6-5 11-9 15-3-9-3-18 2-28-9 5-15 12-18 22-2-7-2-14 0-21-6 5-11 14-15 27 0 0-9-9-15-21z"/>
  </g>
</svg>
SVG;
}

/**
 * Renders the brand logo: real PNG if present, otherwise the SVG mark.
 */
function brand_logo(string $variant = 'logo'): string
{
    $file = __DIR__ . '/../assets/images/' . $variant . '.png';
    if (file_exists($file)) {
        return '<img src="' . asset('images/' . $variant . '.png') . '" alt="' . esc(t('foundation_short')) . '" class="brand-logo">';
    }
    return '<span class="brand-logo brand-logo--svg">' . phoenix_svg($variant) . '</span>';
}
