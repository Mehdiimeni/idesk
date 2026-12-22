<?php
/** Restricted rich ticket description. Legacy plain-text tickets are unchanged. */
const IWEB_TICKET_RICH_MARKER = '[[IWEB_TICKET_RICH_V1]]';

function iwebSanitizeTicketRichHtml($html)
{
    $html = (string) $html;
    if (!class_exists('DOMDocument')) {
        return nl2br(htmlspecialchars(strip_tags($html), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
    }
    $dom = new DOMDocument('1.0', 'UTF-8');
    $old = libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="utf-8" ?><div id="iweb-rich-root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
    libxml_clear_errors();
    libxml_use_internal_errors($old);
    $root = $dom->getElementById('iweb-rich-root');
    if (!$root) return '';
    $allowed = ['div', 'p', 'br', 'b', 'strong', 'i', 'em', 'u', 'span', 'ul', 'ol', 'li'];
    $clean = function ($node) use (&$clean, $allowed, $dom) {
        if ($node->nodeType === XML_TEXT_NODE) {
            return htmlspecialchars($node->nodeValue, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }
        if ($node->nodeType !== XML_ELEMENT_NODE) return '';
        $tag = strtolower($node->nodeName);
        $inner = '';
        foreach ($node->childNodes as $child) $inner .= $clean($child);
        if (!in_array($tag, $allowed, true)) return $inner;
        $styleAllowed = [];
        if (in_array($tag, ['div','p','span'], true)) {
            $style = $node->getAttribute('style');
            if (preg_match('/(?:^|;)\s*text-align\s*:\s*(left|right|center|justify)\s*(?:;|$)/i', $style, $m)) {
                $styleAllowed[] = 'text-align:' . strtolower($m[1]);
            }
            if (preg_match('/(?:^|;)\s*color\s*:\s*(#[0-9a-f]{3,8}|rgb\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*\))\s*(?:;|$)/i', $style, $m)) {
                $styleAllowed[] = 'color:' . strtolower($m[1]);
            }
        }
        $attrs = $styleAllowed ? ' style="' . htmlspecialchars(implode(';', $styleAllowed), ENT_QUOTES, 'UTF-8') . '"' : '';
        if ($tag === 'br') return '<br>';
        return '<' . $tag . $attrs . '>' . $inner . '</' . $tag . '>';
    };
    $output = '';
    foreach ($root->childNodes as $child) $output .= $clean($child);
    return $output;
}

function iwebRenderTicketDescription($value)
{
    $value = (string) $value;
    // Preserve the original behavior for all existing tickets.
    if (strncmp($value, IWEB_TICKET_RICH_MARKER, strlen(IWEB_TICKET_RICH_MARKER)) !== 0) {
        return nl2br(htmlspecialchars(html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
    }
    return '<div class="iweb-rich-ticket-description" dir="auto">' . iwebSanitizeTicketRichHtml(substr($value, strlen(IWEB_TICKET_RICH_MARKER))) . '</div>';
}
