<?php

namespace App\Http\Controllers;

use App\Models\Slideshow;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class SlideshowPreviewController extends Controller
{
    public function preview(Request $request, string $slug): Response
    {
        $slideshow = Slideshow::where('slug', $slug)->firstOrFail();
        $isEmbed = $request->has('embed');

        $htmlPath = Storage::disk('public')->path($slideshow->html_file);
        $htmlContent = file_get_contents($htmlPath);

        // Replace relative CSS paths with absolute URLs
        foreach ($slideshow->css_urls as $url) {
            $filename = basename($url);
            $htmlContent = preg_replace(
                '/href=["\']\.?\/?(' . preg_quote($filename, '/') . ')["\']/',
                'href="' . $url . '"',
                $htmlContent
            );
        }

        // Replace relative JS paths with absolute URLs
        foreach ($slideshow->js_urls as $url) {
            $filename = basename($url);
            $htmlContent = preg_replace(
                '/src=["\']\.?\/?(' . preg_quote($filename, '/') . ')["\']/',
                'src="' . $url . '"',
                $htmlContent
            );
        }

        // Build head injection
        $headInject = '<base target="_parent">';

        // In embed mode, hide pagination and fit content
        if ($isEmbed) {
            $headInject .= '
            <style>
                .paneflow-pagination { display: none !important; }
                html, body { margin: 0; padding: 0; overflow: hidden; }
                .paneflow { width: 100vw !important; height: 100vh !important; }
            </style>
            <script>
                // Redirect navigation to parent window
                (function() {
                    if (window.parent === window) return;

                    // Override window.open
                    var originalOpen = window.open;
                    window.open = function(url, target, features) {
                        if (url) {
                            window.parent.postMessage({ type: "paneflow-navigate", url: url }, "*");
                            return null;
                        }
                        return originalOpen.call(window, url, target, features);
                    };

                    // Intercept link clicks on <a> tags
                    document.addEventListener("click", function(e) {
                        var link = e.target.closest("a[href]");
                        if (link) {
                            var href = link.getAttribute("href");
                            if (href && !href.startsWith("javascript:") && !href.startsWith("#")) {
                                e.preventDefault();
                                e.stopPropagation();
                                window.parent.postMessage({ type: "paneflow-navigate", url: link.href }, "*");
                            }
                        }
                    }, true);

                    // Intercept beforeunload to catch programmatic navigation
                    window.addEventListener("beforeunload", function(e) {
                        // This fires when the page is about to navigate away
                    });
                })();
            </script>';
        }

        if (str_contains($htmlContent, '<head>')) {
            $htmlContent = str_replace('<head>', '<head>' . $headInject, $htmlContent);
        }

        return response($htmlContent, 200)
            ->header('Content-Type', 'text/html');
    }
}
