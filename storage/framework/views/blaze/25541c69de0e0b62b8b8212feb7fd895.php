<?php
if (!function_exists('__25541c69de0e0b62b8b8212feb7fd895')):
function __25541c69de0e0b62b8b8212feb7fd895($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
$__env = $__blaze->env;
$__slots['slot'] ??= new \Illuminate\View\ComponentSlot('');
if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = \Livewire\Blaze\Runtime\BlazeAttributeBag::make($__data, $__bound, $__keys);
unset($__data, $__bound, $__keys);
ob_start();
?>


<?php
extract(Flux::forwardedAttributes($attributes, [
    'tooltipPosition',
    'tooltipKbd',
    'tooltip',
]));
?>

<?php $tooltipPosition = $tooltipPosition ??= $attributes->pluck('tooltip:position'); ?>
<?php $tooltipKbd = $tooltipKbd ??= $attributes->pluck('tooltip:kbd'); ?>
<?php $tooltip = $tooltip ??= $attributes->pluck('tooltip'); ?>

<?php
$__defaults = [
    'tooltipPosition' => 'top',
    'tooltipKbd' => null,
    'tooltip' => null,
];
$tooltipPosition ??= $attributes['tooltip-position'] ?? $attributes['tooltipPosition'] ?? $__defaults['tooltipPosition']; unset($attributes['tooltipPosition'], $attributes['tooltip-position']);
$tooltipKbd ??= $attributes['tooltip-kbd'] ?? $attributes['tooltipKbd'] ?? $__defaults['tooltipKbd']; unset($attributes['tooltipKbd'], $attributes['tooltip-kbd']);
$tooltip ??= $attributes['tooltip'] ?? $__defaults['tooltip']; unset($attributes['tooltip']);
unset($__defaults);
?>

<?php if ($tooltip): ?>
    <?php if (!function_exists('__381c090bc91f841484fefe5c079132c7')) { $__blaze->compile('D:\Laravel\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/tooltip/index.blade.php', $__blaze->compiledPath.'/381c090bc91f841484fefe5c079132c7.php'); require $__blaze->compiledPath.'/381c090bc91f841484fefe5c079132c7.php'; } ?>
<?php if (isset($__slots381c090bc91f841484fefe5c079132c7)) { $__slotsStack381c090bc91f841484fefe5c079132c7[] = $__slots381c090bc91f841484fefe5c079132c7; } ?>
<?php if (isset($__attrs381c090bc91f841484fefe5c079132c7)) { $__attrsStack381c090bc91f841484fefe5c079132c7[] = $__attrs381c090bc91f841484fefe5c079132c7; } ?>
<?php $__attrs381c090bc91f841484fefe5c079132c7 = ['class' => 'inline-flex','content' => $tooltip,'position' => $tooltipPosition,'kbd' => $tooltipKbd]; ?>
<?php $__slots381c090bc91f841484fefe5c079132c7 = []; ?>
<?php $__blaze->pushData($__attrs381c090bc91f841484fefe5c079132c7); ?>
<?php ob_start(); ?>
        <?php echo e($slot); ?>

    <?php $__slots381c090bc91f841484fefe5c079132c7['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots381c090bc91f841484fefe5c079132c7); ?>
<?php __381c090bc91f841484fefe5c079132c7($__blaze, $__attrs381c090bc91f841484fefe5c079132c7, $__slots381c090bc91f841484fefe5c079132c7, ['content', 'position', 'kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack381c090bc91f841484fefe5c079132c7)) { $__slots381c090bc91f841484fefe5c079132c7 = array_pop($__slotsStack381c090bc91f841484fefe5c079132c7); } ?>
<?php if (! empty($__attrsStack381c090bc91f841484fefe5c079132c7)) { $__attrs381c090bc91f841484fefe5c079132c7 = array_pop($__attrsStack381c090bc91f841484fefe5c079132c7); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php echo e($slot); ?>

<?php endif; ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH D:\Laravel\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/with-tooltip.blade.php ENDPATH**/ ?>