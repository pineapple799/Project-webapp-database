<?php
if (!function_exists('_c889f6940ce9f49a2f1dbb2513c0be43')):
function _c889f6940ce9f49a2f1dbb2513c0be43($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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

<?php if (!function_exists('_8ec71f259db0a520badbae799879dd89')) { $__blaze->compile('D:\Laravel\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/button/index.blade.php', $__blaze->compiledPath.'/8ec71f259db0a520badbae799879dd89.php'); require $__blaze->compiledPath.'/8ec71f259db0a520badbae799879dd89.php'; } ?>
<?php if (isset($__slots8ec71f259db0a520badbae799879dd89)) { $__slotsStack8ec71f259db0a520badbae799879dd89[] = $__slots8ec71f259db0a520badbae799879dd89; } ?>
<?php if (isset($__attrs8ec71f259db0a520badbae799879dd89)) { $__attrsStack8ec71f259db0a520badbae799879dd89[] = $__attrs8ec71f259db0a520badbae799879dd89; } ?>
<?php $__attrs8ec71f259db0a520badbae799879dd89 = ['attributes' => $attributes,'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm','xData' => 'fluxInputViewable','xOn:click' => 'toggle()','xBind:dataViewableOpen' => 'open','ariaLabel' => e(__('Toggle password visibility'))]; ?>
<?php $__slots8ec71f259db0a520badbae799879dd89 = []; ?>
<?php $__blaze->pushData($__attrs8ec71f259db0a520badbae799879dd89); ?>
<?php ob_start(); ?>
    <?php if (!function_exists('_3bf74ef8b4a055512f969a2ac0d79bba')) { $__blaze->compile('D:\Laravel\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/eye-slash.blade.php', $__blaze->compiledPath.'/3bf74ef8b4a055512f969a2ac0d79bba.php'); require $__blaze->compiledPath.'/3bf74ef8b4a055512f969a2ac0d79bba.php'; } ?>
<?php $__blaze->pushData(['variant' => $iconVariant,'class' => 'hidden [[data-viewable-open]>&]:block']); ?>
<?php _3bf74ef8b4a055512f969a2ac0d79bba($__blaze, ['variant' => $iconVariant,'class' => 'hidden [[data-viewable-open]>&]:block'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
    <?php if (!function_exists('_24ab5d8dbc99384d037e0c16f5176ce2')) { $__blaze->compile('D:\Laravel\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/eye.blade.php', $__blaze->compiledPath.'/24ab5d8dbc99384d037e0c16f5176ce2.php'); require $__blaze->compiledPath.'/24ab5d8dbc99384d037e0c16f5176ce2.php'; } ?>
<?php $__blaze->pushData(['variant' => $iconVariant,'class' => 'block [[data-viewable-open]>&]:hidden']); ?>
<?php _24ab5d8dbc99384d037e0c16f5176ce2($__blaze, ['variant' => $iconVariant,'class' => 'block [[data-viewable-open]>&]:hidden'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php $__slots8ec71f259db0a520badbae799879dd89['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots8ec71f259db0a520badbae799879dd89); ?>
<?php _8ec71f259db0a520badbae799879dd89($__blaze, $__attrs8ec71f259db0a520badbae799879dd89, $__slots8ec71f259db0a520badbae799879dd89, ['attributes', 'size'], ['xData' => 'x-data', 'xOn:click' => 'x-on:click', 'xBind:dataViewableOpen' => 'x-bind:data-viewable-open', 'ariaLabel' => 'aria-label'], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack8ec71f259db0a520badbae799879dd89)) { $__slots8ec71f259db0a520badbae799879dd89 = array_pop($__slotsStack8ec71f259db0a520badbae799879dd89); } ?>
<?php if (! empty($__attrsStack8ec71f259db0a520badbae799879dd89)) { $__attrs8ec71f259db0a520badbae799879dd89 = array_pop($__attrsStack8ec71f259db0a520badbae799879dd89); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH D:\Laravel\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/input/viewable.blade.php ENDPATH**/ ?>