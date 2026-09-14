<?php
if (!function_exists('__f97a4f23f803ac8133e2ceff690bf90b')):
function __f97a4f23f803ac8133e2ceff690bf90b($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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

<?php if (!function_exists('__abbb1758863dd0378c1d5af38612bb1d')) { $__blaze->compile('C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/with-field.blade.php', $__blaze->compiledPath.'/abbb1758863dd0378c1d5af38612bb1d.php'); require $__blaze->compiledPath.'/abbb1758863dd0378c1d5af38612bb1d.php'; } ?>
<?php if (isset($__slotsabbb1758863dd0378c1d5af38612bb1d)) { $__slotsStackabbb1758863dd0378c1d5af38612bb1d[] = $__slotsabbb1758863dd0378c1d5af38612bb1d; } ?>
<?php if (isset($__attrsabbb1758863dd0378c1d5af38612bb1d)) { $__attrsStackabbb1758863dd0378c1d5af38612bb1d[] = $__attrsabbb1758863dd0378c1d5af38612bb1d; } ?>
<?php $__attrsabbb1758863dd0378c1d5af38612bb1d = ['attributes' => $attributes]; ?>
<?php $__slotsabbb1758863dd0378c1d5af38612bb1d = []; ?>
<?php $__blaze->pushData($__attrsabbb1758863dd0378c1d5af38612bb1d); ?>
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
                <?php if (!function_exists('__25e3baf2ced1fd2bd2ddc71dea9586c3')) { $__blaze->compile('C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/otp/input.blade.php', $__blaze->compiledPath.'/25e3baf2ced1fd2bd2ddc71dea9586c3.php'); require $__blaze->compiledPath.'/25e3baf2ced1fd2bd2ddc71dea9586c3.php'; } ?>
<?php $__blaze->pushData([]); ?>
<?php __25e3baf2ced1fd2bd2ddc71dea9586c3($__blaze, [], [], [], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
            <?php endfor; ?>
        <?php else: ?>
            <?php echo e($slot); ?>

        <?php endif; ?>
    </ui-otp>
<?php $__slotsabbb1758863dd0378c1d5af38612bb1d['slot'] = new \Illuminate\View\ComponentSlot($__blaze->processPassthroughContent('trim', trim(ob_get_clean())), []); ?>
<?php $__blaze->pushSlots($__slotsabbb1758863dd0378c1d5af38612bb1d); ?>
<?php __abbb1758863dd0378c1d5af38612bb1d($__blaze, $__attrsabbb1758863dd0378c1d5af38612bb1d, $__slotsabbb1758863dd0378c1d5af38612bb1d, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackabbb1758863dd0378c1d5af38612bb1d)) { $__slotsabbb1758863dd0378c1d5af38612bb1d = array_pop($__slotsStackabbb1758863dd0378c1d5af38612bb1d); } ?>
<?php if (! empty($__attrsStackabbb1758863dd0378c1d5af38612bb1d)) { $__attrsabbb1758863dd0378c1d5af38612bb1d = array_pop($__attrsStackabbb1758863dd0378c1d5af38612bb1d); } ?>
<?php $__blaze->popData(); ?><?php
echo $__blaze->processPassthroughContent('ltrim', ltrim(ob_get_clean()));
} endif; ?><?php /**PATH C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/otp/index.blade.php ENDPATH**/ ?>