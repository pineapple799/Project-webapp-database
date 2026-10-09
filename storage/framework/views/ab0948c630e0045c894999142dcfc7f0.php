<?php
if (!function_exists('_ab0948c630e0045c894999142dcfc7f0')):
function _ab0948c630e0045c894999142dcfc7f0($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
$classes = Flux::classes('[grid-area:footer]')
    ->add($attributes->has('container') ? '' : 'p-6 lg:p-8')
    ;
?>

<div <?php echo e($attributes->class($classes)); ?> data-flux-footer>
    <?php if (!function_exists('_4c94d31bd1829e2cf00d79adfc11eb41')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/with-container.blade.php', $__blaze->compiledPath.'/4c94d31bd1829e2cf00d79adfc11eb41.php'); require $__blaze->compiledPath.'/4c94d31bd1829e2cf00d79adfc11eb41.php'; } ?>
<?php if (isset($__slots4c94d31bd1829e2cf00d79adfc11eb41)) { $__slotsStack4c94d31bd1829e2cf00d79adfc11eb41[] = $__slots4c94d31bd1829e2cf00d79adfc11eb41; } ?>
<?php if (isset($__attrs4c94d31bd1829e2cf00d79adfc11eb41)) { $__attrsStack4c94d31bd1829e2cf00d79adfc11eb41[] = $__attrs4c94d31bd1829e2cf00d79adfc11eb41; } ?>
<?php $__attrs4c94d31bd1829e2cf00d79adfc11eb41 = ['attributes' => $attributes->except('class')->class('p-6 lg:p-8')]; ?>
<?php $__slots4c94d31bd1829e2cf00d79adfc11eb41 = []; ?>
<?php $__blaze->pushData($__attrs4c94d31bd1829e2cf00d79adfc11eb41); ?>
<?php ob_start(); ?>
        <?php echo e($slot); ?>

    <?php $__slots4c94d31bd1829e2cf00d79adfc11eb41['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots4c94d31bd1829e2cf00d79adfc11eb41); ?>
<?php _4c94d31bd1829e2cf00d79adfc11eb41($__blaze, $__attrs4c94d31bd1829e2cf00d79adfc11eb41, $__slots4c94d31bd1829e2cf00d79adfc11eb41, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack4c94d31bd1829e2cf00d79adfc11eb41)) { $__slots4c94d31bd1829e2cf00d79adfc11eb41 = array_pop($__slotsStack4c94d31bd1829e2cf00d79adfc11eb41); } ?>
<?php if (! empty($__attrsStack4c94d31bd1829e2cf00d79adfc11eb41)) { $__attrs4c94d31bd1829e2cf00d79adfc11eb41 = array_pop($__attrsStack4c94d31bd1829e2cf00d79adfc11eb41); } ?>
<?php $__blaze->popData(); ?>
</div>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\stubs\resources\views\flux\footer.blade.php ENDPATH**/ ?>