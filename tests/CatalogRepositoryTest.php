<?php
declare(strict_types=1);

use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;

test('categories: all() ordered, find()', function () {
    $repo = new CategoryRepository(test_db());
    $all = $repo->all();
    assert_same(6, count($all));
    assert_same('Choux', $all[0]['name']);
    assert_same(null, $repo->find(999999));
    assert_same('Choux', $repo->find((int) $all[0]['id'])['name']);
});

test('categories: create/update/delete round-trip', function () {
    $repo = new CategoryRepository(test_db());
    $id = $repo->create('Temp Cat');
    assert_same('Temp Cat', $repo->find($id)['name']);
    $repo->update($id, 'Temp Cat 2');
    assert_same('Temp Cat 2', $repo->find($id)['name']);
    $repo->delete($id);
    assert_same(null, $repo->find($id));
});

test('products: allWithCategory and filter', function () {
    $repo = new ProductRepository(test_db());
    $count = (int) test_db()->query('select count(*) from product')->fetchColumn();
    assert_same($count, count($repo->allWithCategory()));
    $rows = $repo->allWithCategory(1);
    assert_true(count($rows) > 0, 'category 1 has products');
    foreach ($rows as $r) {
        assert_same(1, $r['category_id']);
        assert_true(isset($r['category_name'], $r['updated_at'], $r['description']));
    }
});

test('products: find and findMany', function () {
    $repo = new ProductRepository(test_db());
    assert_same(null, $repo->find(999999));
    assert_same([], $repo->findMany([]));
    $ids = array_map(fn ($r) => (int) $r['id'], array_slice($repo->allWithCategory(), 0, 2));
    $many = $repo->findMany($ids);
    assert_same($ids, array_keys($many));
    assert_same($ids[0], $repo->find($ids[0])['id']);
});

test('products: create/update/delete round-trip with Vietnamese title', function () {
    $repo = new ProductRepository(test_db());
    $id = $repo->create(['title' => 'Bánh su kem', 'price' => 30000, 'discount' => 25000,
        'thumbnail' => 'http://x/y.jpg', 'description' => 'mô tả', 'category_id' => 1]);
    $p = $repo->find($id);
    assert_same('Bánh su kem', $p['title']);
    assert_same(25000, $p['discount']);
    assert_same('Choux', $p['category_name']);
    $repo->update($id, ['title' => 'Bánh su kem 2', 'price' => 31000, 'discount' => 26000,
        'thumbnail' => 'http://x/z.jpg', 'description' => 'd', 'category_id' => 2]);
    $p = $repo->find($id);
    assert_same('Bánh su kem 2', $p['title']);
    assert_same(2, $p['category_id']);
    $repo->delete($id);
    assert_same(null, $repo->find($id));
});
