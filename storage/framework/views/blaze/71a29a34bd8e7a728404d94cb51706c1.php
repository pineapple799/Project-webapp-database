<?php
if (!function_exists('__71a29a34bd8e7a728404d94cb51706c1')):
function __71a29a34bd8e7a728404d94cb51706c1($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
    <?php if (!function_exists('__f6267d73b67b356fa410b46b09506715')) { $__blaze->compile('C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/tooltip/index.blade.php', $__blaze->compiledPath.'/f6267d73b67b356fa410b46b09506715.php'); require $__blaze->compiledPath.'/f6267d73b67b356fa410b46b09506715.php'; } ?>
<?php if (isset($__slotsf6267d73b67b356fa410b46b09506715)) { $__slotsStackf6267d73b67b356fa410b46b09506715[] = $__slotsf6267d73b67b356fa410b46b09506715; } ?>
<?php if (isset($__attrsf6267d73b67b356fa410b46b09506715)) { $__attrsStackf6267d73b67b356fa410b46b09506715[] = $__attrsf6267d73b67b356fa410b46b09506715; } ?>
<?php $__attrsf6267d73b67b356fa410b46b09506715 = ['class' => 'inline-flex','content' => $tooltip,'position' => $tooltipPosition,'kbd' => $tooltipKbd]; ?>
<?php $__slotsf6267d73b67b356fa410b46b09506715 = []; ?>
<?php $__blaze->pushData($__attrsf6267d73b67b356fa410b46b09506715); ?>
<?php ob_start(); ?>
        <?php echo e($slot); ?>

    <?php $__slotsf6267d73b67b356fa410b46b09506715['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotsf6267d73b67b356fa410b46b09506715); ?>
<?php __f6267d73b67b356fa410b46b09506715($__blaze, $__attrsf6267d73b67b356fa410b46b09506715, $__slotsf6267d73b67b356fa410b46b09506715, ['content', 'position', 'kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf6267d73b67b356fa410b46b09506715)) { $__slotsf6267d73b67b356fa410b46b09506715 = array_pop($__slotsStackf6267d73b67b356fa410b46b09506715); } ?>
<?php if (! empty($__attrsStackf6267d73b67b356fa410b46b09506715)) { $__attrsf6267d73b67b356fa410b46b09506715 = array_pop($__attrsStackf6267d73b67b356fa410b46b09506715); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php echo e($slot); ?>

<?php endif; ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/with-tooltip.blade.php ENDPATH**/ ?>