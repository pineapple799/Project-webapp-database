<?php
if (!function_exists('_1a0dd841442e7ae8a2d2664e4372f806')):
function _1a0dd841442e7ae8a2d2664e4372f806($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
$__env = $__blaze->env;

if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = \Livewire\Blaze\Runtime\BlazeAttributeBag::make($__data, $__bound, $__keys);
unset($__data, $__bound, $__keys);
ob_start();
?>


<?php
$__defaults = [
    'iconVariant' => 'mini',
    'size' => null,
];
$iconVariant ??= $attributes['icon-variant'] ?? $attributes['iconVariant'] ?? $__defaults['iconVariant']; unset($attributes['iconVariant'], $attributes['icon-variant']);
$size ??= $attributes['size'] ?? $__defaults['size']; unset($attributes['size']);
unset($__defaults);
?>

<?php
$attributes = $attributes->merge([
    'variant' => 'subtle',
    'class' => '-me-1',
    'square' => true,
    'size' => null,
]);
?>

<?php if (!function_exists('_5ded7db006c8891b50c49958d19c0865')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/button/index.blade.php', $__blaze->compiledPath.'/5ded7db006c8891b50c49958d19c0865.php'); require $__blaze->compiledPath.'/5ded7db006c8891b50c49958d19c0865.php'; } ?>
<?php if (isset($__slots5ded7db006c8891b50c49958d19c0865)) { $__slotsStack5ded7db006c8891b50c49958d19c0865[] = $__slots5ded7db006c8891b50c49958d19c0865; } ?>
<?php if (isset($__attrs5ded7db006c8891b50c49958d19c0865)) { $__attrsStack5ded7db006c8891b50c49958d19c0865[] = $__attrs5ded7db006c8891b50c49958d19c0865; } ?>
<?php $__attrs5ded7db006c8891b50c49958d19c0865 = ['attributes' => $attributes,'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm','xData' => 'fluxInputCopyable','xOn:click' => 'copy()','xBind:dataCopyableCopied' => 'copied','ariaLabel' => e(__('Copy to clipboard'))]; ?>
<?php $__slots5ded7db006c8891b50c49958d19c0865 = []; ?>
<?php $__blaze->pushData($__attrs5ded7db006c8891b50c49958d19c0865); ?>
<?php ob_start(); ?>
    <?php if (!function_exists('_80ee0c62745bc9e328e993c1227e03e2')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/clipboard-document-check.blade.php', $__blaze->compiledPath.'/80ee0c62745bc9e328e993c1227e03e2.php'); require $__blaze->compiledPath.'/80ee0c62745bc9e328e993c1227e03e2.php'; } ?>
<?php $__blaze->pushData(['variant' => $iconVariant,'class' => 'hidden [[data-copyable-copied]>&]:block']); ?>
<?php _80ee0c62745bc9e328e993c1227e03e2($__blaze, ['variant' => $iconVariant,'class' => 'hidden [[data-copyable-copied]>&]:block'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
    <?php if (!function_exists('_9d17db461a3746fa84226b342485658a')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/clipboard-document.blade.php', $__blaze->compiledPath.'/9d17db461a3746fa84226b342485658a.php'); require $__blaze->compiledPath.'/9d17db461a3746fa84226b342485658a.php'; } ?>
<?php $__blaze->pushData(['variant' => $iconVariant,'class' => 'block [[data-copyable-copied]>&]:hidden']); ?>
<?php _9d17db461a3746fa84226b342485658a($__blaze, ['variant' => $iconVariant,'class' => 'block [[data-copyable-copied]>&]:hidden'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php $__slots5ded7db006c8891b50c49958d19c0865['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5ded7db006c8891b50c49958d19c0865); ?>
<?php _5ded7db006c8891b50c49958d19c0865($__blaze, $__attrs5ded7db006c8891b50c49958d19c0865, $__slots5ded7db006c8891b50c49958d19c0865, ['attributes', 'size'], ['xData' => 'x-data', 'xOn:click' => 'x-on:click', 'xBind:dataCopyableCopied' => 'x-bind:data-copyable-copied', 'ariaLabel' => 'aria-label'], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5ded7db006c8891b50c49958d19c0865)) { $__slots5ded7db006c8891b50c49958d19c0865 = array_pop($__slotsStack5ded7db006c8891b50c49958d19c0865); } ?>
<?php if (! empty($__attrsStack5ded7db006c8891b50c49958d19c0865)) { $__attrs5ded7db006c8891b50c49958d19c0865 = array_pop($__attrsStack5ded7db006c8891b50c49958d19c0865); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\stubs\resources\views\flux\input\copyable.blade.php ENDPATH**/ ?>