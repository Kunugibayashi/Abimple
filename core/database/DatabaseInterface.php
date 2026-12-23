<?php
declare(strict_types=1);

interface DatabaseInterface
{
  public function hasExistingData(): bool;
  public function createTables(): void;
  public function verifyTables(): void;
  public function connection(string $name): PDO;
  public function table(string $name): string;
  public function readRoomTable(int $roomId, string $directory, string $name): array;
  public function withLockedAccount(int $userId, callable $operation): mixed;
  public function transaction(PDO $connection, callable $operation): mixed;
}
