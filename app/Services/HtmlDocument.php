<?php

namespace App\Services;

use DOMDocument;
use DOMXPath;

final readonly class HtmlDocument
{
    public DOMDocument $document;
    public DOMXPath $xpath;

    public function __construct(string $html)
    {
        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $this->document = $document;
        $this->xpath = new DOMXPath($document);
    }

    public function firstText(string $query): ?string
    {
        $node = $this->xpath->query($query)?->item(0);
        $value = trim((string) $node?->textContent);

        return $value === '' ? null : $value;
    }

    public function meta(string $name): ?string
    {
        $nodes = $this->xpath->query('//meta[translate(@name,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="'.strtolower($name).'"]/@content');
        $value = trim((string) $nodes?->item(0)?->nodeValue);

        return $value === '' ? null : $value;
    }
}
