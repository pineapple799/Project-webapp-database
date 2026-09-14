<?php
if (!function_exists('_abbb1758863dd0378c1d5af38612bb1d')):
function _abbb1758863dd0378c1d5af38612bb1d($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
extract(Flux::forwardedAttributes($attributes, [
    'name',
    'descriptionTrailing',
    'description',
    'label',
    'badge',
]));
?>

<?php $descriptionTrailing = $descriptionTrailing ??= $attributes->pluck('description:trailing'); ?>

<?php
$__defaults = [
    'name' => $attributes->whereStartsWith('wire:model')->first(),
    'descriptionTrailing' => null,
    'description' => null,
    'label' => null,
    'badge' => null,
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
$descriptionTrailing ??= $attributes['description-trailing'] ?? $attributes['descriptionTrailing'] ?? $__defaults['descriptionTrailing']; unset($attributes['descriptionTrailing'], $attributes['description-trailing']);
$description ??= $attributes['description'] ?? $__defaults['description']; unset($attributes['description']);
$label ??= $attributes['label'] ?? $__defaults['label']; unset($attributes['label']);
$badge ??= $attributes['badge'] ?? $__defaults['badge']; unset($attributes['badge']);
unset($__defaults);
?>

<?php if (isset($label) || isset($description) || isset($descriptionTrailing)): ?>
    <?php

        $fieldAttributes = Flux::attributesAfter('field:', $attributes, []);
        $labelAttributes = Flux::attributesAfter('label:', $attributes, ['badge' => $badge]);
        $descriptionAttributes = Flux::attributesAfter('description:', $attributes, []);
        $errorAttributes = Flux::attributesAfter('error:', $attributes, ['name' => $name]);
    ?>
    <?php if (!function_exists('_830aa6d9c132133dcac0cda13a3825c4')) { $__blaze->compile('C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/field.blade.php', $__blaze->compiledPath.'/830aa6d9c132133dcac0cda13a3825c4.php'); require $__blaze->compiledPath.'/830aa6d9c132133dcac0cda13a3825c4.php'; } ?>
<?php if (isset($__slots830aa6d9c132133dcac0cda13a3825c4)) { $__slotsStack830aa6d9c132133dcac0cda13a3825c4[] = $__slots830aa6d9c132133dcac0cda13a3825c4; } ?>
<?php if (isset($__attrs830aa6d9c132133dcac0cda13a3825c4)) { $__attrsStack830aa6d9c132133dcac0cda13a3825c4[] = $__attrs830aa6d9c132133dcac0cda13a3825c4; } ?>
<?php $__attrs830aa6d9c132133dcac0cda13a3825c4 = ['attributes' => $fieldAttributes]; ?>
<?php $__slots830aa6d9c132133dcac0cda13a3825c4 = []; ?>
<?php $__blaze->pushData($__attrs830aa6d9c132133dcac0cda13a3825c4); ?>
<?php ob_start(); ?>
        <?php if (isset($label)): ?>
            <?php if (!function_exists('_f1e96ab792c41a78b4dab6b11cac0cea')) { $__blaze->compile('C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/label.blade.php', $__blaze->compiledPath.'/f1e96ab792c41a78b4dab6b11cac0cea.php'); require $__blaze->compiledPath.'/f1e96ab792c41a78b4dab6b11cac0cea.php'; } ?>
<?php if (isset($__slotsf1e96ab792c41a78b4dab6b11cac0cea)) { $__slotsStackf1e96ab792c41a78b4dab6b11cac0cea[] = $__slotsf1e96ab792c41a78b4dab6b11cac0cea; } ?>
<?php if (isset($__attrsf1e96ab792c41a78b4dab6b11cac0cea)) { $__attrsStackf1e96ab792c41a78b4dab6b11cac0cea[] = $__attrsf1e96ab792c41a78b4dab6b11cac0cea; } ?>
<?php $__attrsf1e96ab792c41a78b4dab6b11cac0cea = ['attributes' => $labelAttributes]; ?>
<?php $__slotsf1e96ab792c41a78b4dab6b11cac0cea = []; ?>
<?php $__blaze->pushData($__attrsf1e96ab792c41a78b4dab6b11cac0cea); ?>
<?php ob_start(); ?><?php echo e($label); ?><?php $__slotsf1e96ab792c41a78b4dab6b11cac0cea['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsf1e96ab792c41a78b4dab6b11cac0cea); ?>
<?php _f1e96ab792c41a78b4dab6b11cac0cea($__blaze, $__attrsf1e96ab792c41a78b4dab6b11cac0cea, $__slotsf1e96ab792c41a78b4dab6b11cac0cea, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf1e96ab792c41a78b4dab6b11cac0cea)) { $__slotsf1e96ab792c41a78b4dab6b11cac0cea = array_pop($__slotsStackf1e96ab792c41a78b4dab6b11cac0cea); } ?>
<?php if (! empty($__attrsStackf1e96ab792c41a78b4dab6b11cac0cea)) { $__attrsf1e96ab792c41a78b4dab6b11cac0cea = array_pop($__attrsStackf1e96ab792c41a78b4dab6b11cac0cea); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        <?php if (isset($description)): ?>
            <?php if (!function_exists('_3eb223c785f8158f7df3b5db587e3991')) { $__blaze->compile('C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/description.blade.php', $__blaze->compiledPath.'/3eb223c785f8158f7df3b5db587e3991.php'); require $__blaze->compiledPath.'/3eb223c785f8158f7df3b5db587e3991.php'; } ?>
<?php if (isset($__slots3eb223c785f8158f7df3b5db587e3991)) { $__slotsStack3eb223c785f8158f7df3b5db587e3991[] = $__slots3eb223c785f8158f7df3b5db587e3991; } ?>
<?php if (isset($__attrs3eb223c785f8158f7df3b5db587e3991)) { $__attrsStack3eb223c785f8158f7df3b5db587e3991[] = $__attrs3eb223c785f8158f7df3b5db587e3991; } ?>
<?php $__attrs3eb223c785f8158f7df3b5db587e3991 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slots3eb223c785f8158f7df3b5db587e3991 = []; ?>
<?php $__blaze->pushData($__attrs3eb223c785f8158f7df3b5db587e3991); ?>
<?php ob_start(); ?><?php echo e($description); ?><?php $__slots3eb223c785f8158f7df3b5db587e3991['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots3eb223c785f8158f7df3b5db587e3991); ?>
<?php _3eb223c785f8158f7df3b5db587e3991($__blaze, $__attrs3eb223c785f8158f7df3b5db587e3991, $__slots3eb223c785f8158f7df3b5db587e3991, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack3eb223c785f8158f7df3b5db587e3991)) { $__slots3eb223c785f8158f7df3b5db587e3991 = array_pop($__slotsStack3eb223c785f8158f7df3b5db587e3991); } ?>
<?php if (! empty($__attrsStack3eb223c785f8158f7df3b5db587e3991)) { $__attrs3eb223c785f8158f7df3b5db587e3991 = array_pop($__attrsStack3eb223c785f8158f7df3b5db587e3991); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        <?php echo e($slot); ?>


        
        <?php $__getScope = fn($scope = []) => $scope; ?><?php if (isset($scope)) $__scope = $scope; ?><?php $scope = $__getScope(scope: ['attributes' => $errorAttributes->getAttributes()]); ?>
        <?php if (!function_exists('_6ef1d0b3afb76108f07154d976008997')) { $__blaze->compile('C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/6ef1d0b3afb76108f07154d976008997.php'); require $__blaze->compiledPath.'/6ef1d0b3afb76108f07154d976008997.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _6ef1d0b3afb76108f07154d976008997($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
        <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>

        <?php if (isset($descriptionTrailing)): ?>
            <?php if (!function_exists('_3eb223c785f8158f7df3b5db587e3991')) { $__blaze->compile('C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/description.blade.php', $__blaze->compiledPath.'/3eb223c785f8158f7df3b5db587e3991.php'); require $__blaze->compiledPath.'/3eb223c785f8158f7df3b5db587e3991.php'; } ?>
<?php if (isset($__slots3eb223c785f8158f7df3b5db587e3991)) { $__slotsStack3eb223c785f8158f7df3b5db587e3991[] = $__slots3eb223c785f8158f7df3b5db587e3991; } ?>
<?php if (isset($__attrs3eb223c785f8158f7df3b5db587e3991)) { $__attrsStack3eb223c785f8158f7df3b5db587e3991[] = $__attrs3eb223c785f8158f7df3b5db587e3991; } ?>
<?php $__attrs3eb223c785f8158f7df3b5db587e3991 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slots3eb223c785f8158f7df3b5db587e3991 = []; ?>
<?php $__blaze->pushData($__attrs3eb223c785f8158f7df3b5db587e3991); ?>
<?php ob_start(); ?><?php echo e($descriptionTrailing); ?><?php $__slots3eb223c785f8158f7df3b5db587e3991['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots3eb223c785f8158f7df3b5db587e3991); ?>
<?php _3eb223c785f8158f7df3b5db587e3991($__blaze, $__attrs3eb223c785f8158f7df3b5db587e3991, $__slots3eb223c785f8158f7df3b5db587e3991, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack3eb223c785f8158f7df3b5db587e3991)) { $__slots3eb223c785f8158f7df3b5db587e3991 = array_pop($__slotsStack3eb223c785f8158f7df3b5db587e3991); } ?>
<?php if (! empty($__attrsStack3eb223c785f8158f7df3b5db587e3991)) { $__attrs3eb223c785f8158f7df3b5db587e3991 = array_pop($__attrsStack3eb223c785f8158f7df3b5db587e3991); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>
    <?php $__slots830aa6d9c132133dcac0cda13a3825c4['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots830aa6d9c132133dcac0cda13a3825c4); ?>
<?php _830aa6d9c132133dcac0cda13a3825c4($__blaze, $__attrs830aa6d9c132133dcac0cda13a3825c4, $__slots830aa6d9c132133dcac0cda13a3825c4, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack830aa6d9c132133dcac0cda13a3825c4)) { $__slots830aa6d9c132133dcac0cda13a3825c4 = array_pop($__slotsStack830aa6d9c132133dcac0cda13a3825c4); } ?>
<?php if (! empty($__attrsStack830aa6d9c132133dcac0cda13a3825c4)) { $__attrs830aa6d9c132133dcac0cda13a3825c4 = array_pop($__attrsStack830aa6d9c132133dcac0cda13a3825c4); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php echo e($slot); ?>

<?php endif; ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/with-field.blade.php ENDPATH**/ ?>