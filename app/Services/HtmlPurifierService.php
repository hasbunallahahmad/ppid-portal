<?php

namespace App\Services;

use Illuminate\Support\Facades\Blade;

class HtmlPurifierService
{
  /**
   * Purify and sanitize HTML content
   *
   * @param string $html
   * @return string
   */
  public static function purify(string $html): string
  {
    return clean($html, 'default');
  }

  /**
   * Purify HTML with specific configuration
   *
   * @param string $html
   * @param string|array $config
   * @return string
   */
  public static function purifyWith(string $html, $config = 'default'): string
  {
    return clean($html, $config);
  }

  /**
   * Purify while preserving common formatting tags
   *
   * @param string $html
   * @return string
   */
  public static function purifyPreserveFormatting(string $html): string
  {
    return clean($html, [
      'Allowed' => 'p,br,strong,em,u,i,b,a,h1,h2,h3,h4,h5,h6,ul,ol,li,blockquote,table,thead,tbody,tr,th,td,img,span,div',
      'AllowedAttributes' => 'a.href|a.title|img.src|img.alt|img.width|img.height|table.class|tr.class|td.class|th.class|span.class|div.class',
    ]);
  }

  /**
   * Register Blade directives for easier usage in views
   */
  public static function registerBladeDirectives(): void
  {
    Blade::directive('purify', function ($expression) {
      return "<?php echo clean($expression, 'default'); ?>";
    });

    Blade::directive('purifyFormat', function ($expression) {
      return "<?php echo \App\Services\HtmlPurifierService::purifyPreserveFormatting($expression); ?>";
    });
  }
}
