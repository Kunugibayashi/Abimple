<?php
/** @var array $letter */
$date = new DateTimeImmutable($letter['created_at'], new DateTimeZone('UTC'));
$date = $date->setTimezone(new DateTimeZone(date_default_timezone_get()));
?>
<time datetime="<?= h($date->format(DATE_ATOM)) ?>"><?= h($date->format('Y-m-d H:i:s')) ?></time>
