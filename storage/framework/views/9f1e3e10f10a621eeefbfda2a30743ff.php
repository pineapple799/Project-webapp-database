<?php
if (!function_exists('_9f1e3e10f10a621eeefbfda2a30743ff')):
function _9f1e3e10f10a621eeefbfda2a30743ff($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
$classes = Flux::classes()
    ->add('*:data-flux-field:mb-3')
    ->add('[&>[data-flux-field]:has(>[data-flux-description])]:mb-4')
    ->add('[&>[data-flux-field]:last-child]:mb-0!')
    ;

// Support adding the .self modifier to the wire:model directive...
if (($wireModel = $attributes->wire('model')) && $wireModel->directive && ! $wireModel->hasModifier('self')) {
    unset($attributes[$wireModel->directive]);

    $wireModel->directive .= '.self';

    $attributes = $attributes->merge([$wireModel->directive => $wireModel->value]);
}
?>

<?php if (!function_exists('_f62cf9d0cc27ef804acbbb2905acb1b4')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/with-field.blade.php', $__blaze->compiledPath.'/f62cf9d0cc27ef804acbbb2905acb1b4.php'); require $__blaze->compiledPath.'/f62cf9d0cc27ef804acbbb2905acb1b4.php'; } ?>
<?php if (isset($__slotsf62cf9d0cc27ef804acbbb2905acb1b4)) { $__slotsStackf62cf9d0cc27ef804acbbb2905acb1b4[] = $__slotsf62cf9d0cc27ef804acbbb2905acb1b4; } ?>
<?php if (isset($__attrsf62cf9d0cc27ef804acbbb2905acb1b4)) { $__attrsStackf62cf9d0cc27ef804acbbb2905acb1b4[] = $__attrsf62cf9d0cc27ef804acbbb2905acb1b4; } ?>
<?php $__attrsf62cf9d0cc27ef804acbbb2905acb1b4 = ['attributes' => $attributes]; ?>
<?php $__slotsf62cf9d0cc27ef804acbbb2905acb1b4 = []; ?>
<?php $__blaze->pushData($__attrsf62cf9d0cc27ef804acbbb2905acb1b4); ?>
<?php ob_start(); ?>
    <ui-checkbox-group <?php echo e($attributes->class($classes)); ?> data-flux-checkbox-group>
        <?php echo e($slot); ?>

    </ui-checkbox-group>
<?php $__slotsf62cf9d0cc27ef804acbbb2905acb1b4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsf62cf9d0cc27ef804acbbb2905acb1b4); ?>
<?php _f62cf9d0cc27ef804acbbb2905acb1b4($__blaze, $__attrsf62cf9d0cc27ef804acbbb2905acb1b4, $__slotsf62cf9d0cc27ef804acbbb2905acb1b4, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf62cf9d0cc27ef804acbbb2905acb1b4)) { $__slotsf62cf9d0cc27ef804acbbb2905acb1b4 = array_pop($__slotsStackf62cf9d0cc27ef804acbbb2905acb1b4); } ?>
<?php if (! empty($__attrsStackf62cf9d0cc27ef804acbbb2905acb1b4)) { $__attrsf62cf9d0cc27ef804acbbb2905acb1b4 = array_pop($__attrsStackf62cf9d0cc27ef804acbbb2905acb1b4); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\stubs\resources\views\flux\checkbox\group\variants\default.blade.php ENDPATH**/ ?>