<?php
if (!function_exists('_ffa9e873fa5c9ec0f8259341cdfafc25')):
function _ffa9e873fa5c9ec0f8259341cdfafc25($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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

<?php if (!function_exists('_f612de84b5557f40303d7b214be59c40')) { $__blaze->compile('D:\Laravel\it02\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/button/index.blade.php', $__blaze->compiledPath.'/f612de84b5557f40303d7b214be59c40.php'); require $__blaze->compiledPath.'/f612de84b5557f40303d7b214be59c40.php'; } ?>
<?php if (isset($__slotsf612de84b5557f40303d7b214be59c40)) { $__slotsStackf612de84b5557f40303d7b214be59c40[] = $__slotsf612de84b5557f40303d7b214be59c40; } ?>
<?php if (isset($__attrsf612de84b5557f40303d7b214be59c40)) { $__attrsStackf612de84b5557f40303d7b214be59c40[] = $__attrsf612de84b5557f40303d7b214be59c40; } ?>
<?php $__attrsf612de84b5557f40303d7b214be59c40 = ['attributes' => $attributes,'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm','xData' => 'fluxInputViewable','xOn:click' => 'toggle()','xBind:dataViewableOpen' => 'open','ariaLabel' => e(__('Toggle password visibility'))]; ?>
<?php $__slotsf612de84b5557f40303d7b214be59c40 = []; ?>
<?php $__blaze->pushData($__attrsf612de84b5557f40303d7b214be59c40); ?>
<?php ob_start(); ?>
    <?php if (!function_exists('_ccb352079579e73f0ba171ff90542810')) { $__blaze->compile('D:\Laravel\it02\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/eye-slash.blade.php', $__blaze->compiledPath.'/ccb352079579e73f0ba171ff90542810.php'); require $__blaze->compiledPath.'/ccb352079579e73f0ba171ff90542810.php'; } ?>
<?php $__blaze->pushData(['variant' => $iconVariant,'class' => 'hidden [[data-viewable-open]>&]:block']); ?>
<?php _ccb352079579e73f0ba171ff90542810($__blaze, ['variant' => $iconVariant,'class' => 'hidden [[data-viewable-open]>&]:block'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
    <?php if (!function_exists('_b3748635cdbdcc6453aaefaae0fd157e')) { $__blaze->compile('D:\Laravel\it02\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/eye.blade.php', $__blaze->compiledPath.'/b3748635cdbdcc6453aaefaae0fd157e.php'); require $__blaze->compiledPath.'/b3748635cdbdcc6453aaefaae0fd157e.php'; } ?>
<?php $__blaze->pushData(['variant' => $iconVariant,'class' => 'block [[data-viewable-open]>&]:hidden']); ?>
<?php _b3748635cdbdcc6453aaefaae0fd157e($__blaze, ['variant' => $iconVariant,'class' => 'block [[data-viewable-open]>&]:hidden'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php $__slotsf612de84b5557f40303d7b214be59c40['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsf612de84b5557f40303d7b214be59c40); ?>
<?php _f612de84b5557f40303d7b214be59c40($__blaze, $__attrsf612de84b5557f40303d7b214be59c40, $__slotsf612de84b5557f40303d7b214be59c40, ['attributes', 'size'], ['xData' => 'x-data', 'xOn:click' => 'x-on:click', 'xBind:dataViewableOpen' => 'x-bind:data-viewable-open', 'ariaLabel' => 'aria-label'], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf612de84b5557f40303d7b214be59c40)) { $__slotsf612de84b5557f40303d7b214be59c40 = array_pop($__slotsStackf612de84b5557f40303d7b214be59c40); } ?>
<?php if (! empty($__attrsStackf612de84b5557f40303d7b214be59c40)) { $__attrsf612de84b5557f40303d7b214be59c40 = array_pop($__attrsStackf612de84b5557f40303d7b214be59c40); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH D:\Laravel\it02\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/input/viewable.blade.php ENDPATH**/ ?>