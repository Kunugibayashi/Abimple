<?php
/** @var array $post */
$created = new DateTimeImmutable($post['created_at'], new DateTimeZone('UTC'));
$local = $created->setTimezone(new DateTimeZone(date_default_timezone_get()));
?>
<time datetime="<?= h($local->format(DATE_ATOM)) ?>"><?= h($local->format('Y-m-d H:i:s')) ?></time>
