<?php
if (!function_exists('_cb5c54dd02bc3e237381b7045327bd34')):
function _cb5c54dd02bc3e237381b7045327bd34($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
    'class' => '-me-1 [[data-flux-input]:has(input:placeholder-shown)_&]:hidden [[data-flux-input]:has(input[disabled])_&]:hidden',
    'square' => true,
    'size' => null,
]);
?>

<?php if (!function_exists('_5ded7db006c8891b50c49958d19c0865')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/button/index.blade.php', $__blaze->compiledPath.'/5ded7db006c8891b50c49958d19c0865.php'); require $__blaze->compiledPath.'/5ded7db006c8891b50c49958d19c0865.php'; } ?>
<?php if (isset($__slots5ded7db006c8891b50c49958d19c0865)) { $__slotsStack5ded7db006c8891b50c49958d19c0865[] = $__slots5ded7db006c8891b50c49958d19c0865; } ?>
<?php if (isset($__attrs5ded7db006c8891b50c49958d19c0865)) { $__attrsStack5ded7db006c8891b50c49958d19c0865[] = $__attrs5ded7db006c8891b50c49958d19c0865; } ?>
<?php $__attrs5ded7db006c8891b50c49958d19c0865 = ['attributes' => $attributes,'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm','xData' => 'fluxInputClearable','xOn:click' => 'clear()','tabindex' => '-1','ariaLabel' => e(__('Clear input')),'dataFluxClearButton' => true]; ?>
<?php $__slots5ded7db006c8891b50c49958d19c0865 = []; ?>
<?php $__blaze->pushData($__attrs5ded7db006c8891b50c49958d19c0865); ?>
<?php ob_start(); ?>
    <?php if (!function_exists('_bae6ecf165ca8fee231f1901b7f44173')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/x-mark.blade.php', $__blaze->compiledPath.'/bae6ecf165ca8fee231f1901b7f44173.php'); require $__blaze->compiledPath.'/bae6ecf165ca8fee231f1901b7f44173.php'; } ?>
<?php $__blaze->pushData(['variant' => $iconVariant]); ?>
<?php _bae6ecf165ca8fee231f1901b7f44173($__blaze, ['variant' => $iconVariant], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php $__slots5ded7db006c8891b50c49958d19c0865['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5ded7db006c8891b50c49958d19c0865); ?>
<?php _5ded7db006c8891b50c49958d19c0865($__blaze, $__attrs5ded7db006c8891b50c49958d19c0865, $__slots5ded7db006c8891b50c49958d19c0865, ['attributes', 'size', 'dataFluxClearButton'], ['xData' => 'x-data', 'xOn:click' => 'x-on:click', 'ariaLabel' => 'aria-label', 'dataFluxClearButton' => 'data-flux-clear-button'], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5ded7db006c8891b50c49958d19c0865)) { $__slots5ded7db006c8891b50c49958d19c0865 = array_pop($__slotsStack5ded7db006c8891b50c49958d19c0865); } ?>
<?php if (! empty($__attrsStack5ded7db006c8891b50c49958d19c0865)) { $__attrs5ded7db006c8891b50c49958d19c0865 = array_pop($__attrsStack5ded7db006c8891b50c49958d19c0865); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\stubs\resources\views\flux\input\clearable.blade.php ENDPATH**/ ?>