<?php
if (!function_exists('_05bfee5f862c03e3bcb26d83788a785e')):
function _05bfee5f862c03e3bcb26d83788a785e($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
$__env = $__blaze->env;
$__slots['slot'] ??= new \Illuminate\View\ComponentSlot('');
if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = \Livewire\Blaze\Runtime\BlazeAttributeBag::make($__data, $__bound, $__keys);
unset($__data, $__bound, $__keys);
ob_start();
?>


<?php $onLabel ??= $attributes->pluck('on:label'); ?>
<?php $offLabel ??= $attributes->pluck('off:label'); ?>
<?php $onIcon ??= $attributes->pluck('on:icon'); ?>
<?php $offIcon ??= $attributes->pluck('off:icon'); ?>

<?php
$__defaults = [
    'variant' => 'outline',
    'checked' => null,
    'size' => 'base',
    'name' => null,
    'icon' => null,
    'label' => null,
    'color' => null,
    'inset' => null,
    'onLabel' => null,
    'offLabel' => null,
    'onIcon' => null,
    'offIcon' => null,
];
$variant ??= $attributes['variant'] ?? $__defaults['variant']; unset($attributes['variant']);
$checked ??= $attributes['checked'] ?? $__defaults['checked']; unset($attributes['checked']);
$size ??= $attributes['size'] ?? $__defaults['size']; unset($attributes['size']);
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
$icon ??= $attributes['icon'] ?? $__defaults['icon']; unset($attributes['icon']);
$label ??= $attributes['label'] ?? $__defaults['label']; unset($attributes['label']);
$color ??= $attributes['color'] ?? $__defaults['color']; unset($attributes['color']);
$inset ??= $attributes['inset'] ?? $__defaults['inset']; unset($attributes['inset']);
$onLabel ??= $attributes['on-label'] ?? $attributes['onLabel'] ?? $__defaults['onLabel']; unset($attributes['onLabel'], $attributes['on-label']);
$offLabel ??= $attributes['off-label'] ?? $attributes['offLabel'] ?? $__defaults['offLabel']; unset($attributes['offLabel'], $attributes['off-label']);
$onIcon ??= $attributes['on-icon'] ?? $attributes['onIcon'] ?? $__defaults['onIcon']; unset($attributes['onIcon'], $attributes['on-icon']);
$offIcon ??= $attributes['off-icon'] ?? $attributes['offIcon'] ?? $__defaults['offIcon']; unset($attributes['offIcon'], $attributes['off-icon']);
unset($__defaults);
?>

<?php
// We only want to show the name attribute if it has been set manually,
// but not if it has been inferred from the wire:model attribute...
$showName = isset($name);

if (! isset($name)) {
    $name = $attributes->whereStartsWith('wire:model')->first();
}

$onIcon = is_string($onIcon) && $onIcon !== '' ? $onIcon : null;
$offIcon = is_string($offIcon) && $offIcon !== '' ? $offIcon : null;

$square = $slot->isEmpty() && ! $onLabel && ! $label;
$hasIcon = $icon || $onIcon;

$iconClasses = Flux::classes()
    ->add(match ($variant) {
        'outline' => 'text-zinc-500/85 dark:text-zinc-300/80 in-data-checked:text-(--color-accent-content) dark:in-data-checked:text-(--color-accent-content)',
        'filled' => 'text-zinc-500/85 dark:text-zinc-300/80 in-data-checked:text-(--color-accent-content) dark:in-data-checked:text-(--color-accent-content)',
        'ghost' => 'text-zinc-500/85 dark:text-zinc-300/80 in-data-checked:text-(--color-accent-content) dark:in-data-checked:text-(--color-accent-content)',
        'subtle' => join(' ', [
            'text-zinc-400/90 group-hover:text-zinc-500 in-data-checked:text-zinc-500 in-data-checked:group-hover:text-zinc-800',
            'dark:text-zinc-500/90 dark:group-hover:text-zinc-400 dark:in-data-checked:text-zinc-400 dark:in-data-checked:group-hover:text-white',
        ])
    })
    ->add($square && $size !== 'xs' ? 'size-5' : 'size-4')
    ->add($attributes->pluck('icon:class'))
    ;

$classes = Flux::classes()
    ->add('group relative inline-flex items-center font-medium justify-center whitespace-nowrap outline-offset-2')
    ->add('transition touch-manipulation')
    ->add('[&[disabled]]:opacity-50 dark:[&[disabled]]:opacity-50 [&[disabled]]:shadow-none [&[disabled]]:cursor-default [&[disabled]]:pointer-events-none')
    ->add(match ($size) {
        'base' => 'h-10 text-sm rounded-lg gap-2' . ' ' . ($square ? 'w-10' : ($hasIcon ? 'ps-3 pe-4' : 'px-4')),
        'sm' => 'h-8 text-sm rounded-md gap-2' . ' ' . ($square ? 'w-8' : ($hasIcon ? 'ps-2 pe-3' : 'px-3')),
        'xs' => 'h-6 text-xs rounded-md gap-1' . ' ' . ($square ? 'w-6' : ($hasIcon ? 'ps-1 pe-2' : 'px-2')),
    })
    ->add($inset ? match ($size) {
        'base' => $square
            ? Flux::applyInset($inset, top: '-mt-2.5', right: '-me-2.5', bottom: '-mb-2.5', left: '-ms-2.5')
            : Flux::applyInset($inset, top: '-mt-2.5', right: '-me-4', bottom: '-mb-3', left: ($hasIcon ? '-ms-3' : '-ms-4')),
        'sm' => $square
            ? Flux::applyInset($inset, top: '-mt-1.5', right: '-me-1.5', bottom: '-mb-1.5', left: '-ms-1.5')
            : Flux::applyInset($inset, top: '-mt-1.5', right: '-me-3', bottom: '-mb-1.5', left: ($hasIcon ? '-ms-2' : '-ms-3')),
        'xs' => $square
            ? Flux::applyInset($inset, top: '-mt-1', right: '-me-1', bottom: '-mb-1', left: '-ms-1')
            : Flux::applyInset($inset, top: '-mt-1', right: '-me-2', bottom: '-mb-1', left: ($hasIcon ? '-ms-1' : '-ms-2')),
    } : '')
    ->add(match ($variant) {
        'outline' => 'bg-white hover:bg-zinc-50 dark:bg-zinc-700 dark:hover:bg-zinc-600/75',
        'filled' => 'bg-zinc-800/5 hover:bg-zinc-800/10 dark:bg-white/10 dark:hover:bg-white/20',
        'ghost' => 'bg-transparent hover:bg-zinc-800/5 dark:hover:bg-white/15',
        'subtle' => 'bg-transparent hover:bg-zinc-800/5 dark:hover:bg-white/15',
    })
    ->add(match ($variant) { // Text color...
        'outline' => 'text-zinc-600/85 data-checked:text-zinc-800 dark:text-zinc-300/95 dark:data-checked:text-white',
        'filled' => 'text-zinc-600/85 data-checked:text-zinc-800 dark:text-zinc-300/95 dark:data-checked:text-white',
        'ghost' => 'text-zinc-600/85 data-checked:text-zinc-800 dark:text-zinc-300/95 dark:data-checked:text-white',
        'subtle' => join(' ', [
            'text-zinc-500/85 hover:text-zinc-500 data-checked:text-zinc-500 data-checked:hover:text-zinc-800',
            'dark:text-zinc-400/80 dark:hover:text-zinc-300 dark:data-checked:text-zinc-400 dark:data-checked:hover:text-white',
        ])
    })
    ->add(match ($variant) {
        'outline' => 'border border-zinc-200 hover:border-zinc-200 border-b-zinc-300/80 dark:border-zinc-600 dark:hover:border-zinc-600',
        default => '',
    })
    ->add(match ($variant) {
        'outline' => match ($size) {
            'base', 'sm' => 'shadow-xs',
            'xs' => 'shadow-none',
        },
        default => '',
    })
    ;
?>

<?php if (!function_exists('_f3cbde01eefb8cd75ce3da87ecd286cb')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/accent.blade.php', $__blaze->compiledPath.'/f3cbde01eefb8cd75ce3da87ecd286cb.php'); require $__blaze->compiledPath.'/f3cbde01eefb8cd75ce3da87ecd286cb.php'; } ?>
<?php if (isset($__slotsf3cbde01eefb8cd75ce3da87ecd286cb)) { $__slotsStackf3cbde01eefb8cd75ce3da87ecd286cb[] = $__slotsf3cbde01eefb8cd75ce3da87ecd286cb; } ?>
<?php if (isset($__attrsf3cbde01eefb8cd75ce3da87ecd286cb)) { $__attrsStackf3cbde01eefb8cd75ce3da87ecd286cb[] = $__attrsf3cbde01eefb8cd75ce3da87ecd286cb; } ?>
<?php $__attrsf3cbde01eefb8cd75ce3da87ecd286cb = ['color' => $color,'class' => 'contents']; ?>
<?php $__slotsf3cbde01eefb8cd75ce3da87ecd286cb = []; ?>
<?php $__blaze->pushData($__attrsf3cbde01eefb8cd75ce3da87ecd286cb); ?>
<?php ob_start(); ?>
    <?php if (!function_exists('_b21141bec8b1c8b2f6371e331bc9e48f')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/with-tooltip.blade.php', $__blaze->compiledPath.'/b21141bec8b1c8b2f6371e331bc9e48f.php'); require $__blaze->compiledPath.'/b21141bec8b1c8b2f6371e331bc9e48f.php'; } ?>
<?php if (isset($__slotsb21141bec8b1c8b2f6371e331bc9e48f)) { $__slotsStackb21141bec8b1c8b2f6371e331bc9e48f[] = $__slotsb21141bec8b1c8b2f6371e331bc9e48f; } ?>
<?php if (isset($__attrsb21141bec8b1c8b2f6371e331bc9e48f)) { $__attrsStackb21141bec8b1c8b2f6371e331bc9e48f[] = $__attrsb21141bec8b1c8b2f6371e331bc9e48f; } ?>
<?php $__attrsb21141bec8b1c8b2f6371e331bc9e48f = ['attributes' => $attributes]; ?>
<?php $__slotsb21141bec8b1c8b2f6371e331bc9e48f = []; ?>
<?php $__blaze->pushData($__attrsb21141bec8b1c8b2f6371e331bc9e48f); ?>
<?php ob_start(); ?>
        <ui-switch <?php echo e($attributes->class($classes)); ?> <?php if($showName): ?> name="<?php echo e($name); ?>" <?php endif; ?> <?php if($checked): ?> checked data-checked <?php endif; ?> data-flux-control data-flux-toggle>
            <?php if ((is_string($icon) && $icon !== '') || $onIcon): ?>
                <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['icon' => $onIcon ?? $icon, 'variant' => 'solid', 'class' => $iconClasses->add('hidden group-data-checked:block')]); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_fb09939f7d00f9737c3016981990fc34')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/fb09939f7d00f9737c3016981990fc34.php'); require $__blaze->compiledPath.'/fb09939f7d00f9737c3016981990fc34.php'; } ?>
<?php $__blaze->pushData(['icon' => $onIcon ?? $icon,'variant' => 'solid','class' => $iconClasses->add('hidden group-data-checked:block')]); ?>
<?php _fb09939f7d00f9737c3016981990fc34($__blaze, ['icon' => $onIcon ?? $icon,'variant' => 'solid','class' => $iconClasses->add('hidden group-data-checked:block')], [], ['icon', 'class'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
                <?php $blaze_memoized_key = \Livewire\Blaze\Memoizer\Memo::key("flux::icon", ['icon' => $offIcon ?? $onIcon ?? $icon, 'variant' => 'outline', 'class' => $iconClasses->add('group-data-checked:hidden')]); ?><?php if ($blaze_memoized_key !== null && \Livewire\Blaze\Memoizer\Memo::has($blaze_memoized_key)) : ?><?php echo \Livewire\Blaze\Memoizer\Memo::get($blaze_memoized_key); ?><?php else : ?><?php ob_start(); ?><?php if (!function_exists('_fb09939f7d00f9737c3016981990fc34')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/index.blade.php', $__blaze->compiledPath.'/fb09939f7d00f9737c3016981990fc34.php'); require $__blaze->compiledPath.'/fb09939f7d00f9737c3016981990fc34.php'; } ?>
<?php $__blaze->pushData(['icon' => $offIcon ?? $onIcon ?? $icon,'variant' => 'outline','class' => $iconClasses->add('group-data-checked:hidden')]); ?>
<?php _fb09939f7d00f9737c3016981990fc34($__blaze, ['icon' => $offIcon ?? $onIcon ?? $icon,'variant' => 'outline','class' => $iconClasses->add('group-data-checked:hidden')], [], ['icon', 'class'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?><?php $blaze_memoized_html = ob_get_clean(); ?><?php if ($blaze_memoized_key !== null) { \Livewire\Blaze\Memoizer\Memo::put($blaze_memoized_key, $blaze_memoized_html); } ?><?php echo $blaze_memoized_html; ?><?php endif; ?>
            <?php elseif ($icon): ?>
                <?php echo e($icon); ?>

            <?php endif; ?>

            <?php if ($slot->isNotEmpty() || $onLabel || $label): ?>
                <?php $onLabel = $slot->isNotEmpty() ? $slot : ($onLabel ?? $label); ?>

                <span class="group-data-checked:hidden"><?php echo e($offLabel ?? $onLabel); ?></span>
                <span class="hidden group-data-checked:block"><?php echo e($onLabel); ?></span>
            <?php endif; ?>
        </ui-switch>
    <?php $__slotsb21141bec8b1c8b2f6371e331bc9e48f['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsb21141bec8b1c8b2f6371e331bc9e48f); ?>
<?php _b21141bec8b1c8b2f6371e331bc9e48f($__blaze, $__attrsb21141bec8b1c8b2f6371e331bc9e48f, $__slotsb21141bec8b1c8b2f6371e331bc9e48f, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackb21141bec8b1c8b2f6371e331bc9e48f)) { $__slotsb21141bec8b1c8b2f6371e331bc9e48f = array_pop($__slotsStackb21141bec8b1c8b2f6371e331bc9e48f); } ?>
<?php if (! empty($__attrsStackb21141bec8b1c8b2f6371e331bc9e48f)) { $__attrsb21141bec8b1c8b2f6371e331bc9e48f = array_pop($__attrsStackb21141bec8b1c8b2f6371e331bc9e48f); } ?>
<?php $__blaze->popData(); ?>
<?php $__slotsf3cbde01eefb8cd75ce3da87ecd286cb['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsf3cbde01eefb8cd75ce3da87ecd286cb); ?>
<?php _f3cbde01eefb8cd75ce3da87ecd286cb($__blaze, $__attrsf3cbde01eefb8cd75ce3da87ecd286cb, $__slotsf3cbde01eefb8cd75ce3da87ecd286cb, ['color'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf3cbde01eefb8cd75ce3da87ecd286cb)) { $__slotsf3cbde01eefb8cd75ce3da87ecd286cb = array_pop($__slotsStackf3cbde01eefb8cd75ce3da87ecd286cb); } ?>
<?php if (! empty($__attrsStackf3cbde01eefb8cd75ce3da87ecd286cb)) { $__attrsf3cbde01eefb8cd75ce3da87ecd286cb = array_pop($__attrsStackf3cbde01eefb8cd75ce3da87ecd286cb); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\stubs\resources\views\flux\toggle.blade.php ENDPATH**/ ?>