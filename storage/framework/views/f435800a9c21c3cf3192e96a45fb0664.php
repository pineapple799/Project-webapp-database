<?php
if (!function_exists('_f435800a9c21c3cf3192e96a45fb0664')):
function _f435800a9c21c3cf3192e96a45fb0664($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
    'name' => null,
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
unset($__defaults);
?>

<?php
// We only want to show the name attribute on the checkbox if it has been set
// manually, but not if it has been set from the wire:model attribute...
$showName = isset($name);

if (! isset($name)) {
    $name = $attributes->whereStartsWith('wire:model')->first();
}

$classes = Flux::classes()
    ->add('flex size-[1.125rem] rounded-[.3rem] mt-px outline-offset-2')
    ;
?>

<?php if (!function_exists('_22c5d4a1b20cc894c32c0b49d679f109')) { $__blaze->compile('C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/with-inline-field.blade.php', $__blaze->compiledPath.'/22c5d4a1b20cc894c32c0b49d679f109.php'); require $__blaze->compiledPath.'/22c5d4a1b20cc894c32c0b49d679f109.php'; } ?>
<?php if (isset($__slots22c5d4a1b20cc894c32c0b49d679f109)) { $__slotsStack22c5d4a1b20cc894c32c0b49d679f109[] = $__slots22c5d4a1b20cc894c32c0b49d679f109; } ?>
<?php if (isset($__attrs22c5d4a1b20cc894c32c0b49d679f109)) { $__attrsStack22c5d4a1b20cc894c32c0b49d679f109[] = $__attrs22c5d4a1b20cc894c32c0b49d679f109; } ?>
<?php $__attrs22c5d4a1b20cc894c32c0b49d679f109 = ['attributes' => $attributes]; ?>
<?php $__slots22c5d4a1b20cc894c32c0b49d679f109 = []; ?>
<?php $__blaze->pushData($__attrs22c5d4a1b20cc894c32c0b49d679f109); ?>
<?php ob_start(); ?>
    <ui-checkbox <?php echo e($attributes->class($classes)); ?> <?php if($showName): ?> name="<?php echo e($name); ?>" <?php endif; ?> data-flux-control data-flux-checkbox>
        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::checkbox.indicator", []); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_c89dd1c070d56f45f62105993bd92937')) { $__blaze->compile('C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/checkbox/indicator.blade.php', $__blaze->compiledPath.'/c89dd1c070d56f45f62105993bd92937.php'); require $__blaze->compiledPath.'/c89dd1c070d56f45f62105993bd92937.php'; } ?>
<?php $__blaze->pushData([]); ?>
<?php _c89dd1c070d56f45f62105993bd92937($__blaze, [], [], [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
    </ui-checkbox>
<?php $__slots22c5d4a1b20cc894c32c0b49d679f109['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots22c5d4a1b20cc894c32c0b49d679f109); ?>
<?php _22c5d4a1b20cc894c32c0b49d679f109($__blaze, $__attrs22c5d4a1b20cc894c32c0b49d679f109, $__slots22c5d4a1b20cc894c32c0b49d679f109, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack22c5d4a1b20cc894c32c0b49d679f109)) { $__slots22c5d4a1b20cc894c32c0b49d679f109 = array_pop($__slotsStack22c5d4a1b20cc894c32c0b49d679f109); } ?>
<?php if (! empty($__attrsStack22c5d4a1b20cc894c32c0b49d679f109)) { $__attrs22c5d4a1b20cc894c32c0b49d679f109 = array_pop($__attrsStack22c5d4a1b20cc894c32c0b49d679f109); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/checkbox/variants/default.blade.php ENDPATH**/ ?>