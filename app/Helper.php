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
function changeTitle($str,$strSymbol='-',$case=MB_CASE_LOWER){// MB_CASE_UPPER / MB_CASE_TITLE / MB_CASE_LOWER
	$str=trim($str);
	if ($str=="") return "";
	$str =str_replace('"','',$str);
	$str =str_replace("'",'',$str);
	$str = stripUnicode($str);
	$str = mb_convert_case($str,$case,'utf-8');
	$str = preg_replace('/[\W|_]+/',$strSymbol,$str);
	return $str;
}

function stripUnicode($str){
	if(!$str) return '';
	//$str = str_replace($a, $b, $str);
	$unicode = array(
		'a'=>'á|à|ả|ã|ạ|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ|å|ä|æ|ā|ą|ǻ|ǎ',
		'A'=>'Á|À|Ả|Ã|Ạ|Ă|Ắ|Ằ|Ẳ|Ẵ|Ặ|Â|Ấ|Ầ|Ẩ|Ẫ|Ậ|Å|Ä|Æ|Ā|Ą|Ǻ|Ǎ',
		'ae'=>'ǽ',
		'AE'=>'Ǽ',
		'c'=>'ć|ç|ĉ|ċ|č',
		'C'=>'Ć|Ĉ|Ĉ|Ċ|Č',
		'd'=>'đ|ď',
		'D'=>'Đ|Ď',
		'e'=>'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ|ë|ē|ĕ|ę|ė',
		'E'=>'É|È|Ẻ|Ẽ|Ẹ|Ê|Ế|Ề|Ể|Ễ|Ệ|Ë|Ē|Ĕ|Ę|Ė',
		'f'=>'ƒ',
		'F'=>'',
		'g'=>'ĝ|ğ|ġ|ģ',
		'G'=>'Ĝ|Ğ|Ġ|Ģ',
		'h'=>'ĥ|ħ',
		'H'=>'Ĥ|Ħ',
		'i'=>'í|ì|ỉ|ĩ|ị|î|ï|ī|ĭ|ǐ|į|ı',	  
		'I'=>'Í|Ì|Ỉ|Ĩ|Ị|Î|Ï|Ī|Ĭ|Ǐ|Į|İ',
		'ij'=>'ĳ',	  
		'IJ'=>'Ĳ',
		'j'=>'ĵ',	  
		'J'=>'Ĵ',
		'k'=>'ķ',	  
		'K'=>'Ķ',
		'l'=>'ĺ|ļ|ľ|ŀ|ł',	  
		'L'=>'Ĺ|Ļ|Ľ|Ŀ|Ł',
		'o'=>'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ|ö|ø|ǿ|ǒ|ō|ŏ|ő',
		'O'=>'Ó|Ò|Ỏ|Õ|Ọ|Ô|Ố|Ồ|Ổ|Ỗ|Ộ|Ơ|Ớ|Ờ|Ở|Ỡ|Ợ|Ö|Ø|Ǿ|Ǒ|Ō|Ŏ|Ő',
		'Oe'=>'œ',
		'OE'=>'Œ',
		'n'=>'ñ|ń|ņ|ň|ŉ',
		'N'=>'Ñ|Ń|Ņ|Ň',
		'u'=>'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự|û|ū|ŭ|ü|ů|ű|ų|ǔ|ǖ|ǘ|ǚ|ǜ',
		'U'=>'Ú|Ù|Ủ|Ũ|Ụ|Ư|Ứ|Ừ|Ử|Ữ|Ự|Û|Ū|Ŭ|Ü|Ů|Ű|Ų|Ǔ|Ǖ|Ǘ|Ǚ|Ǜ',
		's'=>'ŕ|ŗ|ř',
		'R'=>'Ŕ|Ŗ|Ř',
		's'=>'ß|ſ|ś|ŝ|ş|š',
		'S'=>'Ś|Ŝ|Ş|Š',
		't'=>'ţ|ť|ŧ',
		'T'=>'Ţ|Ť|Ŧ',
		'w'=>'ŵ',
		'W'=>'Ŵ',
		'y'=>'ý|ỳ|ỷ|ỹ|ỵ|ÿ|ŷ',
		'Y'=>'Ý|Ỳ|Ỷ|Ỹ|Ỵ|Ÿ|Ŷ',
		'z'=>'ź|ż|ž',
		'Z'=>'Ź|Ż|Ž'
	);
	foreach($unicode as $khongdau=>$codau) {
		$arr=explode("|",$codau);
		$str = str_replace($arr,$khongdau,$str);
	}
	return $str;
}

function dateTimeFormat($str)
{
	$arr = explode(" ", $str);
	$date_format = date('d/m/Y',strtotime($arr[0]));
	$time = 'Ngày '.$date_format.' vào lúc '.$arr[1];
	return $time;
}

function getWeekDay()
{
	$weekday = strtolower(date('l'));
	switch ($weekday) {
		case 'monday':
			return 'Thứ Hai';
			break;
		case 'tuesday':
			return 'Thứ Ba';
			break;
		case 'wednesday':
			return 'Thứ Tư';
			break;
		case 'thursday':
			return 'Thứ Năm';
			break;
		case 'friday':
			return 'Thứ Sáu';
			break;

		case 'saturday':
			return 'Thứ Bảy';
			break;

		default:
			return 'Chủ Nhật';
			break;
	}
}

function keywordHighlight($keyword,$str){
	return str_replace($keyword, '<mark style="background:#ff0;">'.$keyword.'</mark>', $str);
}

?>