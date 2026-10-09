<?php
if (!function_exists('_554a78f1d9944ccf8456c4d06f6ca0ca')):
function _554a78f1d9944ccf8456c4d06f6ca0ca($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
    'align' => 'right',
    'checked' => null
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
$align ??= $attributes['align'] ?? $__defaults['align']; unset($attributes['align']);
$checked ??= $attributes['checked'] ?? $__defaults['checked']; unset($attributes['checked']);
unset($__defaults);
?>

<?php
// We only want to show the name attribute it has been set manually
// but not if it has been set from the `wire:model` attribute...
$showName = isset($name);
if (! isset($name)) {
    $name = $attributes->whereStartsWith('wire:model')->first();
}

$classes = Flux::classes()
    ->add('group h-5 w-8 min-w-8 relative inline-flex items-center outline-offset-2')
    ->add('rounded-full')
    ->add('transition')
    ->add('bg-zinc-800/15 [&[disabled]]:opacity-50 dark:bg-transparent dark:border dark:border-white/20 dark:[&[disabled]]:border-white/10')
    ->add('[print-color-adjust:exact]')
    ->add([
        'data-checked:bg-(--color-accent)',
        'data-checked:border-0',
    ])
    ;

$indicatorClasses = Flux::classes()
    ->add('size-3.5')
    ->add('rounded-full')
    ->add('transition translate-x-[0.1875rem] dark:translate-x-[0.125rem] rtl:-translate-x-[0.1875rem] dark:rtl:-translate-x-[0.125rem]')
    ->add('bg-white')
    ->add([
        'group-data-checked:translate-x-[0.9375rem] rtl:group-data-checked:-translate-x-[0.9375rem]',
        // We have to add the dark variant of the `translate-x-[0.9375rem]` to ensure that if `.dark` is added to an element mid way
        // down the DOM instead of on the root HTML element, that the above `dark:translate-x-[0.125rem]` doesn't over ride it...
        'dark:group-data-checked:translate-x-[0.9375rem] dark:rtl:group-data-checked:-translate-x-[0.9375rem]',
        'group-data-checked:bg-(--color-accent-foreground)',
    ]);
?>

<?php if ($align === 'left' || $align === 'start'): ?>
    <?php if (!function_exists('_cdeceeacf9dbb4d506c83c2ab51e0fab')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/with-inline-field.blade.php', $__blaze->compiledPath.'/cdeceeacf9dbb4d506c83c2ab51e0fab.php'); require $__blaze->compiledPath.'/cdeceeacf9dbb4d506c83c2ab51e0fab.php'; } ?>
<?php if (isset($__slotscdeceeacf9dbb4d506c83c2ab51e0fab)) { $__slotsStackcdeceeacf9dbb4d506c83c2ab51e0fab[] = $__slotscdeceeacf9dbb4d506c83c2ab51e0fab; } ?>
<?php if (isset($__attrscdeceeacf9dbb4d506c83c2ab51e0fab)) { $__attrsStackcdeceeacf9dbb4d506c83c2ab51e0fab[] = $__attrscdeceeacf9dbb4d506c83c2ab51e0fab; } ?>
<?php $__attrscdeceeacf9dbb4d506c83c2ab51e0fab = ['attributes' => $attributes]; ?>
<?php $__slotscdeceeacf9dbb4d506c83c2ab51e0fab = []; ?>
<?php $__blaze->pushData($__attrscdeceeacf9dbb4d506c83c2ab51e0fab); ?>
<?php ob_start(); ?>
        <ui-switch <?php echo e($attributes->class($classes)); ?> <?php if($showName): ?> name="<?php echo e($name); ?>" <?php endif; ?> <?php if($checked): ?> checked data-checked <?php endif; ?> data-flux-control data-flux-switch>
            <span class="<?php echo e(\Illuminate\Support\Arr::toCssClasses($indicatorClasses)); ?>"></span>
        </ui-switch>
    <?php $__slotscdeceeacf9dbb4d506c83c2ab51e0fab['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotscdeceeacf9dbb4d506c83c2ab51e0fab); ?>
<?php _cdeceeacf9dbb4d506c83c2ab51e0fab($__blaze, $__attrscdeceeacf9dbb4d506c83c2ab51e0fab, $__slotscdeceeacf9dbb4d506c83c2ab51e0fab, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackcdeceeacf9dbb4d506c83c2ab51e0fab)) { $__slotscdeceeacf9dbb4d506c83c2ab51e0fab = array_pop($__slotsStackcdeceeacf9dbb4d506c83c2ab51e0fab); } ?>
<?php if (! empty($__attrsStackcdeceeacf9dbb4d506c83c2ab51e0fab)) { $__attrscdeceeacf9dbb4d506c83c2ab51e0fab = array_pop($__attrsStackcdeceeacf9dbb4d506c83c2ab51e0fab); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php if (!function_exists('_1a8b0a1b566df29cd1f1faf92d94d7ed')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/with-reversed-inline-field.blade.php', $__blaze->compiledPath.'/1a8b0a1b566df29cd1f1faf92d94d7ed.php'); require $__blaze->compiledPath.'/1a8b0a1b566df29cd1f1faf92d94d7ed.php'; } ?>
<?php if (isset($__slots1a8b0a1b566df29cd1f1faf92d94d7ed)) { $__slotsStack1a8b0a1b566df29cd1f1faf92d94d7ed[] = $__slots1a8b0a1b566df29cd1f1faf92d94d7ed; } ?>
<?php if (isset($__attrs1a8b0a1b566df29cd1f1faf92d94d7ed)) { $__attrsStack1a8b0a1b566df29cd1f1faf92d94d7ed[] = $__attrs1a8b0a1b566df29cd1f1faf92d94d7ed; } ?>
<?php $__attrs1a8b0a1b566df29cd1f1faf92d94d7ed = ['attributes' => $attributes]; ?>
<?php $__slots1a8b0a1b566df29cd1f1faf92d94d7ed = []; ?>
<?php $__blaze->pushData($__attrs1a8b0a1b566df29cd1f1faf92d94d7ed); ?>
<?php ob_start(); ?>
        <ui-switch <?php echo e($attributes->class($classes)); ?> <?php if($showName): ?> name="<?php echo e($name); ?>" <?php endif; ?> <?php if($checked): ?> checked data-checked <?php endif; ?> data-flux-control data-flux-switch>
            <span class="<?php echo e(\Illuminate\Support\Arr::toCssClasses($indicatorClasses)); ?>"></span>
        </ui-switch>
    <?php $__slots1a8b0a1b566df29cd1f1faf92d94d7ed['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots1a8b0a1b566df29cd1f1faf92d94d7ed); ?>
<?php _1a8b0a1b566df29cd1f1faf92d94d7ed($__blaze, $__attrs1a8b0a1b566df29cd1f1faf92d94d7ed, $__slots1a8b0a1b566df29cd1f1faf92d94d7ed, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack1a8b0a1b566df29cd1f1faf92d94d7ed)) { $__slots1a8b0a1b566df29cd1f1faf92d94d7ed = array_pop($__slotsStack1a8b0a1b566df29cd1f1faf92d94d7ed); } ?>
<?php if (! empty($__attrsStack1a8b0a1b566df29cd1f1faf92d94d7ed)) { $__attrs1a8b0a1b566df29cd1f1faf92d94d7ed = array_pop($__attrsStack1a8b0a1b566df29cd1f1faf92d94d7ed); } ?>
<?php $__blaze->popData(); ?>
<?php endif; ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\stubs\resources\views\flux\switch.blade.php ENDPATH**/ ?>