<?php
session_start();
include 'header.php';
?>

<div class="container mt-5">
    <h2>🛒 カート</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>商品名</th>
                <th>価格</th>
                <th>数量</th>
                <th>小計</th>
                <th>削除</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total = 0;
            if (!empty($_SESSION['cart'])):
                foreach ($_SESSION['cart'] as $item):
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
            ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= htmlspecialchars($item['price']) ?> 円</td>
                <td><?= htmlspecialchars($item['quantity']) ?></td>
                <td><?= htmlspecialchars($subtotal) ?> 円</td>
                <td>
                    <a href="cart_remove.php?id=<?= $item['id'] ?>" class="btn btn-danger btn-sm">🗑 削除</a>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="5" class="text-center">カートは空です。</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <h3 class="text-end">合計: <?= $total ?> 円</h3>
    <div class="text-center">
        <a href="products_list.php" class="btn btn-secondary">商品一覧へ戻る</a>
    </div>
</div>

<?php include 'footer.php'; ?>