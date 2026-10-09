<?php
if (!function_exists('_dbfa531f39ec3e040810107e403fea69')):
function _dbfa531f39ec3e040810107e403fea69($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
    'name' => $attributes->whereStartsWith('wire:model')->first(),
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
unset($__defaults);
?>

<?php if (!function_exists('_cdeceeacf9dbb4d506c83c2ab51e0fab')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/with-inline-field.blade.php', $__blaze->compiledPath.'/cdeceeacf9dbb4d506c83c2ab51e0fab.php'); require $__blaze->compiledPath.'/cdeceeacf9dbb4d506c83c2ab51e0fab.php'; } ?>
<?php if (isset($__slotscdeceeacf9dbb4d506c83c2ab51e0fab)) { $__slotsStackcdeceeacf9dbb4d506c83c2ab51e0fab[] = $__slotscdeceeacf9dbb4d506c83c2ab51e0fab; } ?>
<?php if (isset($__attrscdeceeacf9dbb4d506c83c2ab51e0fab)) { $__attrsStackcdeceeacf9dbb4d506c83c2ab51e0fab[] = $__attrscdeceeacf9dbb4d506c83c2ab51e0fab; } ?>
<?php $__attrscdeceeacf9dbb4d506c83c2ab51e0fab = ['variant' => 'inline','attributes' => $attributes]; ?>
<?php $__slotscdeceeacf9dbb4d506c83c2ab51e0fab = []; ?>
<?php $__blaze->pushData($__attrscdeceeacf9dbb4d506c83c2ab51e0fab); ?>
<?php ob_start(); ?>
    
    
    
    <ui-radio <?php echo e($attributes->class('flex size-[1.125rem] rounded-full mt-px outline-offset-2')); ?> data-flux-control data-flux-radio tabindex="-1">
        <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::radio.indicator", []); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_7711e481bdbb7a269092b0fcd065ae62')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/radio/indicator.blade.php', $__blaze->compiledPath.'/7711e481bdbb7a269092b0fcd065ae62.php'); require $__blaze->compiledPath.'/7711e481bdbb7a269092b0fcd065ae62.php'; } ?>
<?php $__blaze->pushData([]); ?>
<?php _7711e481bdbb7a269092b0fcd065ae62($__blaze, [], [], [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
    </ui-radio>
<?php $__slotscdeceeacf9dbb4d506c83c2ab51e0fab['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotscdeceeacf9dbb4d506c83c2ab51e0fab); ?>
<?php _cdeceeacf9dbb4d506c83c2ab51e0fab($__blaze, $__attrscdeceeacf9dbb4d506c83c2ab51e0fab, $__slotscdeceeacf9dbb4d506c83c2ab51e0fab, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackcdeceeacf9dbb4d506c83c2ab51e0fab)) { $__slotscdeceeacf9dbb4d506c83c2ab51e0fab = array_pop($__slotsStackcdeceeacf9dbb4d506c83c2ab51e0fab); } ?>
<?php if (! empty($__attrsStackcdeceeacf9dbb4d506c83c2ab51e0fab)) { $__attrscdeceeacf9dbb4d506c83c2ab51e0fab = array_pop($__attrsStackcdeceeacf9dbb4d506c83c2ab51e0fab); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\stubs\resources\views\flux\radio\variants\default.blade.php ENDPATH**/ ?>