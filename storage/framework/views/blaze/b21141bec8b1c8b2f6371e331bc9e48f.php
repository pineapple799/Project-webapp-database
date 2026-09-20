<?php
if (!function_exists('__b21141bec8b1c8b2f6371e331bc9e48f')):
function __b21141bec8b1c8b2f6371e331bc9e48f($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
    <?php if (!function_exists('__8ddd80794f76125d94e4d6d641301f5b')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/tooltip/index.blade.php', $__blaze->compiledPath.'/8ddd80794f76125d94e4d6d641301f5b.php'); require $__blaze->compiledPath.'/8ddd80794f76125d94e4d6d641301f5b.php'; } ?>
<?php if (isset($__slots8ddd80794f76125d94e4d6d641301f5b)) { $__slotsStack8ddd80794f76125d94e4d6d641301f5b[] = $__slots8ddd80794f76125d94e4d6d641301f5b; } ?>
<?php if (isset($__attrs8ddd80794f76125d94e4d6d641301f5b)) { $__attrsStack8ddd80794f76125d94e4d6d641301f5b[] = $__attrs8ddd80794f76125d94e4d6d641301f5b; } ?>
<?php $__attrs8ddd80794f76125d94e4d6d641301f5b = ['class' => 'inline-flex','content' => $tooltip,'position' => $tooltipPosition,'kbd' => $tooltipKbd]; ?>
<?php $__slots8ddd80794f76125d94e4d6d641301f5b = []; ?>
<?php $__blaze->pushData($__attrs8ddd80794f76125d94e4d6d641301f5b); ?>
<?php ob_start(); ?>
        <?php echo e($slot); ?>

    <?php $__slots8ddd80794f76125d94e4d6d641301f5b['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots8ddd80794f76125d94e4d6d641301f5b); ?>
<?php __8ddd80794f76125d94e4d6d641301f5b($__blaze, $__attrs8ddd80794f76125d94e4d6d641301f5b, $__slots8ddd80794f76125d94e4d6d641301f5b, ['content', 'position', 'kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack8ddd80794f76125d94e4d6d641301f5b)) { $__slots8ddd80794f76125d94e4d6d641301f5b = array_pop($__slotsStack8ddd80794f76125d94e4d6d641301f5b); } ?>
<?php if (! empty($__attrsStack8ddd80794f76125d94e4d6d641301f5b)) { $__attrs8ddd80794f76125d94e4d6d641301f5b = array_pop($__attrsStack8ddd80794f76125d94e4d6d641301f5b); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php echo e($slot); ?>

<?php endif; ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/with-tooltip.blade.php ENDPATH**/ ?>