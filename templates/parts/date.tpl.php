<?php
/** @var string $date */
$instant = new DateTimeImmutable($date, new DateTimeZone('UTC'));
$local = $instant->setTimezone(new DateTimeZone(date_default_timezone_get()));
?>
<time datetime="<?= h($local->format(DATE_ATOM)) ?>"><?= h($local->format('Y-m-d H:i:s')) ?></time>
