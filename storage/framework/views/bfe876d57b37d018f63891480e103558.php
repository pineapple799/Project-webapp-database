<?php
if (!function_exists('_bfe876d57b37d018f63891480e103558')):
function _bfe876d57b37d018f63891480e103558($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
    'length' => null,
    'private' => false,
];
$length ??= $attributes['length'] ?? $__defaults['length']; unset($attributes['length']);
$private ??= $attributes['private'] ?? $__defaults['private']; unset($attributes['private']);
unset($__defaults);
?>

<?php
    $classes = Flux::classes()
        ->add('flex items-center gap-2 isolate w-fit')
        ->add('[&_[data-flux-input-group]]:w-auto')
?>

<?php if (!function_exists('_f62cf9d0cc27ef804acbbb2905acb1b4')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/with-field.blade.php', $__blaze->compiledPath.'/f62cf9d0cc27ef804acbbb2905acb1b4.php'); require $__blaze->compiledPath.'/f62cf9d0cc27ef804acbbb2905acb1b4.php'; } ?>
<?php if (isset($__slotsf62cf9d0cc27ef804acbbb2905acb1b4)) { $__slotsStackf62cf9d0cc27ef804acbbb2905acb1b4[] = $__slotsf62cf9d0cc27ef804acbbb2905acb1b4; } ?>
<?php if (isset($__attrsf62cf9d0cc27ef804acbbb2905acb1b4)) { $__attrsStackf62cf9d0cc27ef804acbbb2905acb1b4[] = $__attrsf62cf9d0cc27ef804acbbb2905acb1b4; } ?>
<?php $__attrsf62cf9d0cc27ef804acbbb2905acb1b4 = ['attributes' => $attributes]; ?>
<?php $__slotsf62cf9d0cc27ef804acbbb2905acb1b4 = []; ?>
<?php $__blaze->pushData($__attrsf62cf9d0cc27ef804acbbb2905acb1b4); ?>
<?php ob_start(); ?>
    <ui-otp
        <?php echo e($attributes->class($classes)); ?>

        data-flux-otp
        data-flux-control
        role="group"
        data-flux-input-aria-label="<?php echo e(__('Character {current} of {total}')); ?>"
    >
        <?php if($slot->isEmpty() && $length): ?>
            <?php for($i = 0; $i < $length; $i++): ?>
                <?php if (!function_exists('_e3b7771b0c212fddf653972f3fa82f3a')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/otp/input.blade.php', $__blaze->compiledPath.'/e3b7771b0c212fddf653972f3fa82f3a.php'); require $__blaze->compiledPath.'/e3b7771b0c212fddf653972f3fa82f3a.php'; } ?>
<?php $__blaze->pushData([]); ?>
<?php _e3b7771b0c212fddf653972f3fa82f3a($__blaze, [], [], [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
            <?php endfor; ?>
        <?php else: ?>
            <?php echo e($slot); ?>

        <?php endif; ?>
    </ui-otp>
<?php $__slotsf62cf9d0cc27ef804acbbb2905acb1b4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsf62cf9d0cc27ef804acbbb2905acb1b4); ?>
<?php _f62cf9d0cc27ef804acbbb2905acb1b4($__blaze, $__attrsf62cf9d0cc27ef804acbbb2905acb1b4, $__slotsf62cf9d0cc27ef804acbbb2905acb1b4, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf62cf9d0cc27ef804acbbb2905acb1b4)) { $__slotsf62cf9d0cc27ef804acbbb2905acb1b4 = array_pop($__slotsStackf62cf9d0cc27ef804acbbb2905acb1b4); } ?>
<?php if (! empty($__attrsStackf62cf9d0cc27ef804acbbb2905acb1b4)) { $__attrsf62cf9d0cc27ef804acbbb2905acb1b4 = array_pop($__attrsStackf62cf9d0cc27ef804acbbb2905acb1b4); } ?>
<?php $__blaze->popData(); ?><?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\stubs\resources\views\flux\otp\index.blade.php ENDPATH**/ ?>