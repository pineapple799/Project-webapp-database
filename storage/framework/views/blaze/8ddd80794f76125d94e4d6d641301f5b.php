<?php
if (!function_exists('__8ddd80794f76125d94e4d6d641301f5b')):
function __8ddd80794f76125d94e4d6d641301f5b($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
$__defaults = [
    'interactive' => null,
    'position' => 'top',
    'align' => 'center',
    'content' => null,
    'kbd' => null,
    'toggleable' => null,
];
$interactive ??= $attributes['interactive'] ?? $__defaults['interactive']; unset($attributes['interactive']);
$position ??= $attributes['position'] ?? $__defaults['position']; unset($attributes['position']);
$align ??= $attributes['align'] ?? $__defaults['align']; unset($attributes['align']);
$content ??= $attributes['content'] ?? $__defaults['content']; unset($attributes['content']);
$kbd ??= $attributes['kbd'] ?? $__defaults['kbd']; unset($attributes['kbd']);
$toggleable ??= $attributes['toggleable'] ?? $__defaults['toggleable']; unset($attributes['toggleable']);
unset($__defaults);
?>

<?php
// Support adding the .self modifier to the wire:model directive...
if (($wireModel = $attributes->wire('model')) && $wireModel->directive && ! $wireModel->hasModifier('self')) {
    unset($attributes[$wireModel->directive]);

    $wireModel->directive .= '.self';

    $attributes = $attributes->merge([$wireModel->directive => $wireModel->value]);
}
?>

<?php if ($toggleable): ?>
    <ui-dropdown position="<?php echo e($position); ?> <?php echo e($align); ?>" <?php echo e($attributes); ?> data-flux-tooltip>
        <?php echo e($slot); ?>


        <?php if ($content !== null): ?>
            <?php if (!function_exists('__f3b430a9bfa074f314b05ef85228c644')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/tooltip/content.blade.php', $__blaze->compiledPath.'/f3b430a9bfa074f314b05ef85228c644.php'); require $__blaze->compiledPath.'/f3b430a9bfa074f314b05ef85228c644.php'; } ?>
<?php if (isset($__slotsf3b430a9bfa074f314b05ef85228c644)) { $__slotsStackf3b430a9bfa074f314b05ef85228c644[] = $__slotsf3b430a9bfa074f314b05ef85228c644; } ?>
<?php if (isset($__attrsf3b430a9bfa074f314b05ef85228c644)) { $__attrsStackf3b430a9bfa074f314b05ef85228c644[] = $__attrsf3b430a9bfa074f314b05ef85228c644; } ?>
<?php $__attrsf3b430a9bfa074f314b05ef85228c644 = ['kbd' => $kbd]; ?>
<?php $__slotsf3b430a9bfa074f314b05ef85228c644 = []; ?>
<?php $__blaze->pushData($__attrsf3b430a9bfa074f314b05ef85228c644); ?>
<?php ob_start(); ?><?php echo e($content); ?><?php $__slotsf3b430a9bfa074f314b05ef85228c644['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotsf3b430a9bfa074f314b05ef85228c644); ?>
<?php __f3b430a9bfa074f314b05ef85228c644($__blaze, $__attrsf3b430a9bfa074f314b05ef85228c644, $__slotsf3b430a9bfa074f314b05ef85228c644, ['kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf3b430a9bfa074f314b05ef85228c644)) { $__slotsf3b430a9bfa074f314b05ef85228c644 = array_pop($__slotsStackf3b430a9bfa074f314b05ef85228c644); } ?>
<?php if (! empty($__attrsStackf3b430a9bfa074f314b05ef85228c644)) { $__attrsf3b430a9bfa074f314b05ef85228c644 = array_pop($__attrsStackf3b430a9bfa074f314b05ef85228c644); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>
    </ui-dropdown>
<?php else: ?>
    <ui-tooltip position="<?php echo e($position); ?> <?php echo e($align); ?>" <?php echo e($attributes); ?> data-flux-tooltip <?php if($interactive): ?> interactive <?php endif; ?>>
        <?php echo e($slot); ?>


        <?php if ($content !== null): ?>
            <?php if (!function_exists('__f3b430a9bfa074f314b05ef85228c644')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/tooltip/content.blade.php', $__blaze->compiledPath.'/f3b430a9bfa074f314b05ef85228c644.php'); require $__blaze->compiledPath.'/f3b430a9bfa074f314b05ef85228c644.php'; } ?>
<?php if (isset($__slotsf3b430a9bfa074f314b05ef85228c644)) { $__slotsStackf3b430a9bfa074f314b05ef85228c644[] = $__slotsf3b430a9bfa074f314b05ef85228c644; } ?>
<?php if (isset($__attrsf3b430a9bfa074f314b05ef85228c644)) { $__attrsStackf3b430a9bfa074f314b05ef85228c644[] = $__attrsf3b430a9bfa074f314b05ef85228c644; } ?>
<?php $__attrsf3b430a9bfa074f314b05ef85228c644 = ['kbd' => $kbd]; ?>
<?php $__slotsf3b430a9bfa074f314b05ef85228c644 = []; ?>
<?php $__blaze->pushData($__attrsf3b430a9bfa074f314b05ef85228c644); ?>
<?php ob_start(); ?><?php echo e($content); ?><?php $__slotsf3b430a9bfa074f314b05ef85228c644['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotsf3b430a9bfa074f314b05ef85228c644); ?>
<?php __f3b430a9bfa074f314b05ef85228c644($__blaze, $__attrsf3b430a9bfa074f314b05ef85228c644, $__slotsf3b430a9bfa074f314b05ef85228c644, ['kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf3b430a9bfa074f314b05ef85228c644)) { $__slotsf3b430a9bfa074f314b05ef85228c644 = array_pop($__slotsStackf3b430a9bfa074f314b05ef85228c644); } ?>
<?php if (! empty($__attrsStackf3b430a9bfa074f314b05ef85228c644)) { $__attrsf3b430a9bfa074f314b05ef85228c644 = array_pop($__attrsStackf3b430a9bfa074f314b05ef85228c644); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>
    </ui-tooltip>
<?php endif; ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/tooltip/index.blade.php ENDPATH**/ ?>