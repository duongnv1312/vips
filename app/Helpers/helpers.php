<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class TocHelper
{
    public static function generateTocWithAutop(string $rawContent): array
    {
        // B1: Xử lý [caption]
        $processed = preg_replace_callback(
            '/\[caption(.*?)\](.*?)\[\/caption\]/is',
            function ($matches) {
                $attrs = $matches[1];
                $content = trim($matches[2]);
                
                preg_match('/align="([^"]+)"/i', $attrs, $alignMatch);
                $alignClass = isset($alignMatch[1]) ? ' ' . $alignMatch[1] : '';
                
                preg_match('/width="(\d+)"/i', $attrs, $widthMatch);
                $style = isset($widthMatch[1]) ? ' style="width:' . intval($widthMatch[1]) . 'px"' : '';
                
                return '<figure class="' . trim($alignClass) . '"' . $style . '>' . $content . '</figure>';
            },
            $rawContent
            );
        
        // B2: Thêm thẻ <p>
        $processed = preg_replace('|<br\s*/?>\s*<br\s*/?>|', "\n\n", $processed);
        $processed = str_replace(["\r\n", "\r"], "\n", $processed);
        $processed = preg_replace("/\n\n+/", "\n\n", $processed);
        $paragraphs = preg_split('/\n\s*\n/', $processed, -1, PREG_SPLIT_NO_EMPTY);
        
        $content = '';
        foreach ($paragraphs as $p) {
            $content .= '<p>' . trim($p) . '</p>' . "\n";
        }
        
        // B3: Load DOM
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML('<?xml encoding="utf-8" ?><div id="wrapper">' . $content . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        $wrapper = $dom->getElementById('wrapper');
        
        // B4: Xóa <p> đầu rỗng
        while ($wrapper->hasChildNodes()) {
            $firstChild = $wrapper->firstChild;
            if ($firstChild->nodeName === 'p') {
                $text = trim($firstChild->textContent);
                $html = $dom->saveHTML($firstChild);
                if ($text === '' || $text === "\xC2\xA0" || preg_match('/^<p[^>]*>(\s|&nbsp;|<br\s*\/?>)*<\/p>$/i', $html)) {
                    $wrapper->removeChild($firstChild);
                    continue;
                }
            }
            break;
        }
        
        // B5: Tạo TOC
        $headings = [];
        foreach (['h2', 'h3', 'h4'] as $tag) {
            $nodes = $wrapper->getElementsByTagName($tag);
            foreach ($nodes as $node) {
                $headings[] = $node;
            }
        }
        
        usort($headings, fn($a, $b) => $a->getLineNo() <=> $b->getLineNo());
        
        if (empty($headings)) {
            $htmlContent = '';
            foreach ($wrapper->childNodes as $child) {
                $htmlContent .= $dom->saveHTML($child);
            }
            return ['content' => $htmlContent, 'toc' => null];
        }
        
        // B6: Tạo TOC HTML có ẩn/hiện
        $tocList = '<ul>';
        foreach ($headings as $index => $heading) {
            $title = trim($heading->textContent);
            $slug = Str::slug($title) . '-' . $index;
            $heading->setAttribute('id', $slug);
            $level = intval(substr($heading->nodeName, 1));
            $tocList .= '<li class="toc-h' . $level . '"><a href="#' . $slug . '">' . $title . '</a></li>';
        }
        $tocList .= '</ul>';
        
        $tocHtml = <<<HTML
<div class="ez-toc-wrapper">
    <button class="ez-toc-toggle" onclick="toggleToc(this)">Ẩn mục lục</button>
    <div class="ez-toc-container">{$tocList}</div>
</div>

<script>
function toggleToc(button) {
    const container = button.nextElementSibling;
    if (container.style.display === 'none') {
        container.style.display = 'block';
        button.textContent = 'Ẩn mục lục';
    } else {
        container.style.display = 'none';
        button.textContent = 'Hiện mục lục';
    }
}
</script>
HTML;
        
        // B7: Chèn TOC sau <p> đầu tiên
        $firstP = null;
        foreach ($wrapper->childNodes as $child) {
            if ($child->nodeName === 'p') {
                $firstP = $child;
                break;
            }
        }
        
        $fragment = $dom->createDocumentFragment();
        $fragment->appendXML($tocHtml);
        
        if ($firstP && $firstP->nextSibling) {
            $wrapper->insertBefore($fragment, $firstP->nextSibling);
        } else {
            $wrapper->appendChild($fragment);
        }
        
        // B8: Trả nội dung HTML đã xử lý
        $htmlContent = '';
        foreach ($wrapper->childNodes as $child) {
            $htmlContent .= $dom->saveHTML($child);
        }
        
        return [
            'content' => $htmlContent,
            'toc' => null // vì TOC đã chèn vào content
        ];
    }
}
