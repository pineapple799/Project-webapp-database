<?php
if (!function_exists('__f6267d73b67b356fa410b46b09506715')):
function __f6267d73b67b356fa410b46b09506715($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
            <?php if (!function_exists('__802543e242bf655a8303178501e33a01')) { $__blaze->compile('C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/tooltip/content.blade.php', $__blaze->compiledPath.'/802543e242bf655a8303178501e33a01.php'); require $__blaze->compiledPath.'/802543e242bf655a8303178501e33a01.php'; } ?>
<?php if (isset($__slots802543e242bf655a8303178501e33a01)) { $__slotsStack802543e242bf655a8303178501e33a01[] = $__slots802543e242bf655a8303178501e33a01; } ?>
<?php if (isset($__attrs802543e242bf655a8303178501e33a01)) { $__attrsStack802543e242bf655a8303178501e33a01[] = $__attrs802543e242bf655a8303178501e33a01; } ?>
<?php $__attrs802543e242bf655a8303178501e33a01 = ['kbd' => $kbd]; ?>
<?php $__slots802543e242bf655a8303178501e33a01 = []; ?>
<?php $__blaze->pushData($__attrs802543e242bf655a8303178501e33a01); ?>
<?php ob_start(); ?><?php echo e($content); ?><?php $__slots802543e242bf655a8303178501e33a01['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots802543e242bf655a8303178501e33a01); ?>
<?php __802543e242bf655a8303178501e33a01($__blaze, $__attrs802543e242bf655a8303178501e33a01, $__slots802543e242bf655a8303178501e33a01, ['kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack802543e242bf655a8303178501e33a01)) { $__slots802543e242bf655a8303178501e33a01 = array_pop($__slotsStack802543e242bf655a8303178501e33a01); } ?>
<?php if (! empty($__attrsStack802543e242bf655a8303178501e33a01)) { $__attrs802543e242bf655a8303178501e33a01 = array_pop($__attrsStack802543e242bf655a8303178501e33a01); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>
    </ui-dropdown>
<?php else: ?>
    <ui-tooltip position="<?php echo e($position); ?> <?php echo e($align); ?>" <?php echo e($attributes); ?> data-flux-tooltip <?php if($interactive): ?> interactive <?php endif; ?>>
        <?php echo e($slot); ?>


        <?php if ($content !== null): ?>
            <?php if (!function_exists('__802543e242bf655a8303178501e33a01')) { $__blaze->compile('C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/tooltip/content.blade.php', $__blaze->compiledPath.'/802543e242bf655a8303178501e33a01.php'); require $__blaze->compiledPath.'/802543e242bf655a8303178501e33a01.php'; } ?>
<?php if (isset($__slots802543e242bf655a8303178501e33a01)) { $__slotsStack802543e242bf655a8303178501e33a01[] = $__slots802543e242bf655a8303178501e33a01; } ?>
<?php if (isset($__attrs802543e242bf655a8303178501e33a01)) { $__attrsStack802543e242bf655a8303178501e33a01[] = $__attrs802543e242bf655a8303178501e33a01; } ?>
<?php $__attrs802543e242bf655a8303178501e33a01 = ['kbd' => $kbd]; ?>
<?php $__slots802543e242bf655a8303178501e33a01 = []; ?>
<?php $__blaze->pushData($__attrs802543e242bf655a8303178501e33a01); ?>
<?php ob_start(); ?><?php echo e($content); ?><?php $__slots802543e242bf655a8303178501e33a01['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slots802543e242bf655a8303178501e33a01); ?>
<?php __802543e242bf655a8303178501e33a01($__blaze, $__attrs802543e242bf655a8303178501e33a01, $__slots802543e242bf655a8303178501e33a01, ['kbd'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack802543e242bf655a8303178501e33a01)) { $__slots802543e242bf655a8303178501e33a01 = array_pop($__slotsStack802543e242bf655a8303178501e33a01); } ?>
<?php if (! empty($__attrsStack802543e242bf655a8303178501e33a01)) { $__attrs802543e242bf655a8303178501e33a01 = array_pop($__attrsStack802543e242bf655a8303178501e33a01); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>
    </ui-tooltip>
<?php endif; ?>
<?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/tooltip/index.blade.php ENDPATH**/ ?>