<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\ProductRepository;

final class Cart
{
    private const COOKIE = 'cart';
    public const MAX_QTY = 99;
    private const LIFETIME = 30 * 24 * 3600;

    /** @var array<int,int> product id => quantity */
    private array $items = [];

    public static function fromCookie(mixed $json): self
    {
        $cart = new self();
        if (!is_string($json) || $json === '') {
            return $cart;
        }
        $data = json_decode($json, true);
        if (!is_array($data) || !array_is_list($data)) {
            return $cart;
        }
        foreach ($data as $row) {
            if (!is_array($row) || !isset($row['id'], $row['num'])) {
                continue;
            }
            $id = $row['id'];
            $num = $row['num'];
            if (!is_int($id) || !is_int($num) || $id < 1 || $num < 1) {
                continue;
            }
            $cart->items[$id] = min(self::MAX_QTY, ($cart->items[$id] ?? 0) + min($num, self::MAX_QTY));
        }
        return $cart;
    }

    public function add(int $productId, int $num = 1): void
    {
        $this->items[$productId] = min(self::MAX_QTY, ($this->items[$productId] ?? 0) + min(self::MAX_QTY, max(1, $num)));
    }

    public function remove(int $productId): void
    {
        unset($this->items[$productId]);
    }

    /** @return array<int,int> */
    public function items(): array
    {
        return $this->items;
    }

    public function count(): int
    {
        return array_sum($this->items);
    }

    public function isEmpty(): bool
    {
        return $this->items === [];
    }

    public function toCookie(): string
    {
        $list = [];
        foreach ($this->items as $id => $num) {
            $list[] = ['id' => $id, 'num' => $num];
        }
        return json_encode($list, JSON_THROW_ON_ERROR);
    }

    /** @return array{lines: list<array{product: array, num: int, total: int}>, total: int} */
    public function lines(ProductRepository $products): array
    {
        $found = $products->findMany(array_keys($this->items));
        $lines = [];
        $total = 0;
        foreach ($this->items as $id => $num) {
            if (!isset($found[$id])) {
                continue;
            }
            $lineTotal = $num * (int) $found[$id]['discount'];
            $lines[] = ['product' => $found[$id], 'num' => $num, 'total' => $lineTotal];
            $total += $lineTotal;
        }
        return ['lines' => $lines, 'total' => $total];
    }

    /** @return array{expires:int, path:string, httponly:bool, samesite:string, secure:bool} */
    private static function cookieOptions(int $expires): array
    {
        return ['expires' => $expires, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => is_https()];
    }

    public static function save(self $cart): void
    {
        $json = $cart->toCookie();
        setcookie(self::COOKIE, $json, self::cookieOptions(time() + self::LIFETIME));
        $_COOKIE[self::COOKIE] = $json;
    }

    public static function clear(): void
    {
        setcookie(self::COOKIE, '', self::cookieOptions(time() - 3600));
        unset($_COOKIE[self::COOKIE]);
    }
}
