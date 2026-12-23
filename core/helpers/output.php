<?php
declare(strict_types=1);

function h(string|int|null $value): string
{
  return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function siteUrl(string $path): string
{
  return rtrim(SITE_ROOT, '/') . '/' . ltrim($path, '/');
}

function assetUrl(string $url): string
{
  return $url . (str_contains($url, '?') ? '&' : '?') . 'up=' . rawurlencode((string) SITE_UPDATE);
}

function logFilePart(string $value): string
{
  $value = preg_replace('/[\x00-\x1F\x7F]/u', '', $value);
  return trim(preg_replace('/[!"#$%&\'()\-\^\\\\@\[\];:\/|*?<>`~+=,]/u', '', $value));
}

function sendLogFileName(string $name, string $fallback, bool $inline = false): void
{
  $mode = $inline ? 'inline' : 'attachment';
  header("Content-Disposition: $mode; filename=\"$fallback\"; filename*=UTF-8''" . rawurlencode($name));
}
