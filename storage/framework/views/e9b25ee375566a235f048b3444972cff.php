<?php
if (!function_exists('_e9b25ee375566a235f048b3444972cff')):
function _e9b25ee375566a235f048b3444972cff($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
<?php $__attrs5ded7db006c8891b50c49958d19c0865 = ['attributes' => $attributes,'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm','xData' => 'fluxInputViewable','xOn:click' => 'toggle()','xBind:dataViewableOpen' => 'open','ariaLabel' => e(__('Toggle password visibility'))]; ?>
<?php $__slots5ded7db006c8891b50c49958d19c0865 = []; ?>
<?php $__blaze->pushData($__attrs5ded7db006c8891b50c49958d19c0865); ?>
<?php ob_start(); ?>
    <?php if (!function_exists('_e7ddd7c5ef934413964f6a08ffc861c5')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/eye-slash.blade.php', $__blaze->compiledPath.'/e7ddd7c5ef934413964f6a08ffc861c5.php'); require $__blaze->compiledPath.'/e7ddd7c5ef934413964f6a08ffc861c5.php'; } ?>
<?php $__blaze->pushData(['variant' => $iconVariant,'class' => 'hidden [[data-viewable-open]>&]:block']); ?>
<?php _e7ddd7c5ef934413964f6a08ffc861c5($__blaze, ['variant' => $iconVariant,'class' => 'hidden [[data-viewable-open]>&]:block'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
    <?php if (!function_exists('_3976eb833f78a1c54699c90aa35774da')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/eye.blade.php', $__blaze->compiledPath.'/3976eb833f78a1c54699c90aa35774da.php'); require $__blaze->compiledPath.'/3976eb833f78a1c54699c90aa35774da.php'; } ?>
<?php $__blaze->pushData(['variant' => $iconVariant,'class' => 'block [[data-viewable-open]>&]:hidden']); ?>
<?php _3976eb833f78a1c54699c90aa35774da($__blaze, ['variant' => $iconVariant,'class' => 'block [[data-viewable-open]>&]:hidden'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php $__slots5ded7db006c8891b50c49958d19c0865['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots5ded7db006c8891b50c49958d19c0865); ?>
<?php _5ded7db006c8891b50c49958d19c0865($__blaze, $__attrs5ded7db006c8891b50c49958d19c0865, $__slots5ded7db006c8891b50c49958d19c0865, ['attributes', 'size'], ['xData' => 'x-data', 'xOn:click' => 'x-on:click', 'xBind:dataViewableOpen' => 'x-bind:data-viewable-open', 'ariaLabel' => 'aria-label'], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack5ded7db006c8891b50c49958d19c0865)) { $__slots5ded7db006c8891b50c49958d19c0865 = array_pop($__slotsStack5ded7db006c8891b50c49958d19c0865); } ?>
<?php if (! empty($__attrsStack5ded7db006c8891b50c49958d19c0865)) { $__attrs5ded7db006c8891b50c49958d19c0865 = array_pop($__attrsStack5ded7db006c8891b50c49958d19c0865); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/input/viewable.blade.php ENDPATH**/ ?>