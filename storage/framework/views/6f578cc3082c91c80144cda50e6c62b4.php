<?php
if (!function_exists('_6f578cc3082c91c80144cda50e6c62b4')):
function _6f578cc3082c91c80144cda50e6c62b4($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
    <?php if (!function_exists('_2d073400bdd385fdbe79421c78c23076')) { $__blaze->compile('D:\Laravel\it02\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/field.blade.php', $__blaze->compiledPath.'/2d073400bdd385fdbe79421c78c23076.php'); require $__blaze->compiledPath.'/2d073400bdd385fdbe79421c78c23076.php'; } ?>
<?php if (isset($__slots2d073400bdd385fdbe79421c78c23076)) { $__slotsStack2d073400bdd385fdbe79421c78c23076[] = $__slots2d073400bdd385fdbe79421c78c23076; } ?>
<?php if (isset($__attrs2d073400bdd385fdbe79421c78c23076)) { $__attrsStack2d073400bdd385fdbe79421c78c23076[] = $__attrs2d073400bdd385fdbe79421c78c23076; } ?>
<?php $__attrs2d073400bdd385fdbe79421c78c23076 = ['attributes' => $fieldAttributes]; ?>
<?php $__slots2d073400bdd385fdbe79421c78c23076 = []; ?>
<?php $__blaze->pushData($__attrs2d073400bdd385fdbe79421c78c23076); ?>
<?php ob_start(); ?>
        <?php if (isset($label)): ?>
            <?php if (!function_exists('_f3287c1a5b1243955149e783a0240932')) { $__blaze->compile('D:\Laravel\it02\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/label.blade.php', $__blaze->compiledPath.'/f3287c1a5b1243955149e783a0240932.php'); require $__blaze->compiledPath.'/f3287c1a5b1243955149e783a0240932.php'; } ?>
<?php if (isset($__slotsf3287c1a5b1243955149e783a0240932)) { $__slotsStackf3287c1a5b1243955149e783a0240932[] = $__slotsf3287c1a5b1243955149e783a0240932; } ?>
<?php if (isset($__attrsf3287c1a5b1243955149e783a0240932)) { $__attrsStackf3287c1a5b1243955149e783a0240932[] = $__attrsf3287c1a5b1243955149e783a0240932; } ?>
<?php $__attrsf3287c1a5b1243955149e783a0240932 = ['attributes' => $labelAttributes]; ?>
<?php $__slotsf3287c1a5b1243955149e783a0240932 = []; ?>
<?php $__blaze->pushData($__attrsf3287c1a5b1243955149e783a0240932); ?>
<?php ob_start(); ?><?php echo e($label); ?><?php $__slotsf3287c1a5b1243955149e783a0240932['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsf3287c1a5b1243955149e783a0240932); ?>
<?php _f3287c1a5b1243955149e783a0240932($__blaze, $__attrsf3287c1a5b1243955149e783a0240932, $__slotsf3287c1a5b1243955149e783a0240932, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackf3287c1a5b1243955149e783a0240932)) { $__slotsf3287c1a5b1243955149e783a0240932 = array_pop($__slotsStackf3287c1a5b1243955149e783a0240932); } ?>
<?php if (! empty($__attrsStackf3287c1a5b1243955149e783a0240932)) { $__attrsf3287c1a5b1243955149e783a0240932 = array_pop($__attrsStackf3287c1a5b1243955149e783a0240932); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        <?php if (isset($description)): ?>
            <?php if (!function_exists('_aae6fb91c031e7996ec8451fbe3b7a59')) { $__blaze->compile('D:\Laravel\it02\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/description.blade.php', $__blaze->compiledPath.'/aae6fb91c031e7996ec8451fbe3b7a59.php'); require $__blaze->compiledPath.'/aae6fb91c031e7996ec8451fbe3b7a59.php'; } ?>
<?php if (isset($__slotsaae6fb91c031e7996ec8451fbe3b7a59)) { $__slotsStackaae6fb91c031e7996ec8451fbe3b7a59[] = $__slotsaae6fb91c031e7996ec8451fbe3b7a59; } ?>
<?php if (isset($__attrsaae6fb91c031e7996ec8451fbe3b7a59)) { $__attrsStackaae6fb91c031e7996ec8451fbe3b7a59[] = $__attrsaae6fb91c031e7996ec8451fbe3b7a59; } ?>
<?php $__attrsaae6fb91c031e7996ec8451fbe3b7a59 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slotsaae6fb91c031e7996ec8451fbe3b7a59 = []; ?>
<?php $__blaze->pushData($__attrsaae6fb91c031e7996ec8451fbe3b7a59); ?>
<?php ob_start(); ?><?php echo e($description); ?><?php $__slotsaae6fb91c031e7996ec8451fbe3b7a59['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsaae6fb91c031e7996ec8451fbe3b7a59); ?>
<?php _aae6fb91c031e7996ec8451fbe3b7a59($__blaze, $__attrsaae6fb91c031e7996ec8451fbe3b7a59, $__slotsaae6fb91c031e7996ec8451fbe3b7a59, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackaae6fb91c031e7996ec8451fbe3b7a59)) { $__slotsaae6fb91c031e7996ec8451fbe3b7a59 = array_pop($__slotsStackaae6fb91c031e7996ec8451fbe3b7a59); } ?>
<?php if (! empty($__attrsStackaae6fb91c031e7996ec8451fbe3b7a59)) { $__attrsaae6fb91c031e7996ec8451fbe3b7a59 = array_pop($__attrsStackaae6fb91c031e7996ec8451fbe3b7a59); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        <?php echo e($slot); ?>


        
        <?php $__getScope = fn($scope = []) => $scope; ?><?php if (isset($scope)) $__scope = $scope; ?><?php $scope = $__getScope(scope: ['attributes' => $errorAttributes->getAttributes()]); ?>
        <?php if (!function_exists('_49697c3416273d21b77c3477a2595ca8')) { $__blaze->compile('D:\Laravel\it02\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/49697c3416273d21b77c3477a2595ca8.php'); require $__blaze->compiledPath.'/49697c3416273d21b77c3477a2595ca8.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _49697c3416273d21b77c3477a2595ca8($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
        <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>

        <?php if (isset($descriptionTrailing)): ?>
            <?php if (!function_exists('_aae6fb91c031e7996ec8451fbe3b7a59')) { $__blaze->compile('D:\Laravel\it02\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/description.blade.php', $__blaze->compiledPath.'/aae6fb91c031e7996ec8451fbe3b7a59.php'); require $__blaze->compiledPath.'/aae6fb91c031e7996ec8451fbe3b7a59.php'; } ?>
<?php if (isset($__slotsaae6fb91c031e7996ec8451fbe3b7a59)) { $__slotsStackaae6fb91c031e7996ec8451fbe3b7a59[] = $__slotsaae6fb91c031e7996ec8451fbe3b7a59; } ?>
<?php if (isset($__attrsaae6fb91c031e7996ec8451fbe3b7a59)) { $__attrsStackaae6fb91c031e7996ec8451fbe3b7a59[] = $__attrsaae6fb91c031e7996ec8451fbe3b7a59; } ?>
<?php $__attrsaae6fb91c031e7996ec8451fbe3b7a59 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slotsaae6fb91c031e7996ec8451fbe3b7a59 = []; ?>
<?php $__blaze->pushData($__attrsaae6fb91c031e7996ec8451fbe3b7a59); ?>
<?php ob_start(); ?><?php echo e($descriptionTrailing); ?><?php $__slotsaae6fb91c031e7996ec8451fbe3b7a59['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsaae6fb91c031e7996ec8451fbe3b7a59); ?>
<?php _aae6fb91c031e7996ec8451fbe3b7a59($__blaze, $__attrsaae6fb91c031e7996ec8451fbe3b7a59, $__slotsaae6fb91c031e7996ec8451fbe3b7a59, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackaae6fb91c031e7996ec8451fbe3b7a59)) { $__slotsaae6fb91c031e7996ec8451fbe3b7a59 = array_pop($__slotsStackaae6fb91c031e7996ec8451fbe3b7a59); } ?>
<?php if (! empty($__attrsStackaae6fb91c031e7996ec8451fbe3b7a59)) { $__attrsaae6fb91c031e7996ec8451fbe3b7a59 = array_pop($__attrsStackaae6fb91c031e7996ec8451fbe3b7a59); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>
    <?php $__slots2d073400bdd385fdbe79421c78c23076['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots2d073400bdd385fdbe79421c78c23076); ?>
<?php _2d073400bdd385fdbe79421c78c23076($__blaze, $__attrs2d073400bdd385fdbe79421c78c23076, $__slots2d073400bdd385fdbe79421c78c23076, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack2d073400bdd385fdbe79421c78c23076)) { $__slots2d073400bdd385fdbe79421c78c23076 = array_pop($__slotsStack2d073400bdd385fdbe79421c78c23076); } ?>
<?php if (! empty($__attrsStack2d073400bdd385fdbe79421c78c23076)) { $__attrs2d073400bdd385fdbe79421c78c23076 = array_pop($__attrsStack2d073400bdd385fdbe79421c78c23076); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php echo e($slot); ?>

<?php endif; ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH D:\Laravel\it02\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/with-field.blade.php ENDPATH**/ ?>