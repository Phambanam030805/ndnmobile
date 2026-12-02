<?php
$sortValue = isset($current_sort) ? $current_sort : 'created_at-desc';
$sortBase  = isset($sort_base_url) ? $sort_base_url : base_url('san-pham');
$priceKeep = isset($current_price) ? $current_price : '';
$sortOptions = [
    'created_at-desc' => 'Mới nhất',
    'number_buy-desc' => 'Bán chạy nhất',
    'price-asc'       => 'Giá thấp đến cao',
    'price-desc'      => 'Giá cao đến thấp',
    'name-asc'        => 'Tên A - Z',
];
?>
<div class="sort-container-modern">
    <label for="sortControl" class="hidden-xs">Ưu tiên xem: </label>
    <select id="sortControl" class="sort-select-modern" onchange="sortby(this.value)">
        <?php foreach ($sortOptions as $optVal => $optLabel): ?>
            <option value="<?php echo $optVal; ?>" <?php echo ($sortValue === $optVal) ? 'selected' : ''; ?>>
                <?php echo $optLabel; ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

<script type="text/javascript">
function sortby(option) {
    var params = new URLSearchParams(window.location.search);
    <?php if ($priceKeep !== ''): ?>
    if (!params.get('price')) {
        params.set('price', <?php echo json_encode($priceKeep); ?>);
    }
    <?php endif; ?>
    params.set('sort', option);
    window.location.href = <?php echo json_encode($sortBase); ?> + '?' + params.toString();
}
</script>

