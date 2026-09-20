<?php
if (!function_exists('_f62cf9d0cc27ef804acbbb2905acb1b4')):
function _f62cf9d0cc27ef804acbbb2905acb1b4($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
    <?php if (!function_exists('_bcbd6f615e04475af8e4a3e731c0ece8')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/field.blade.php', $__blaze->compiledPath.'/bcbd6f615e04475af8e4a3e731c0ece8.php'); require $__blaze->compiledPath.'/bcbd6f615e04475af8e4a3e731c0ece8.php'; } ?>
<?php if (isset($__slotsbcbd6f615e04475af8e4a3e731c0ece8)) { $__slotsStackbcbd6f615e04475af8e4a3e731c0ece8[] = $__slotsbcbd6f615e04475af8e4a3e731c0ece8; } ?>
<?php if (isset($__attrsbcbd6f615e04475af8e4a3e731c0ece8)) { $__attrsStackbcbd6f615e04475af8e4a3e731c0ece8[] = $__attrsbcbd6f615e04475af8e4a3e731c0ece8; } ?>
<?php $__attrsbcbd6f615e04475af8e4a3e731c0ece8 = ['attributes' => $fieldAttributes]; ?>
<?php $__slotsbcbd6f615e04475af8e4a3e731c0ece8 = []; ?>
<?php $__blaze->pushData($__attrsbcbd6f615e04475af8e4a3e731c0ece8); ?>
<?php ob_start(); ?>
        <?php if (isset($label)): ?>
            <?php if (!function_exists('_ff46694a0f243241e67eafc5089dc6f1')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/label.blade.php', $__blaze->compiledPath.'/ff46694a0f243241e67eafc5089dc6f1.php'); require $__blaze->compiledPath.'/ff46694a0f243241e67eafc5089dc6f1.php'; } ?>
<?php if (isset($__slotsff46694a0f243241e67eafc5089dc6f1)) { $__slotsStackff46694a0f243241e67eafc5089dc6f1[] = $__slotsff46694a0f243241e67eafc5089dc6f1; } ?>
<?php if (isset($__attrsff46694a0f243241e67eafc5089dc6f1)) { $__attrsStackff46694a0f243241e67eafc5089dc6f1[] = $__attrsff46694a0f243241e67eafc5089dc6f1; } ?>
<?php $__attrsff46694a0f243241e67eafc5089dc6f1 = ['attributes' => $labelAttributes]; ?>
<?php $__slotsff46694a0f243241e67eafc5089dc6f1 = []; ?>
<?php $__blaze->pushData($__attrsff46694a0f243241e67eafc5089dc6f1); ?>
<?php ob_start(); ?><?php echo e($label); ?><?php $__slotsff46694a0f243241e67eafc5089dc6f1['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsff46694a0f243241e67eafc5089dc6f1); ?>
<?php _ff46694a0f243241e67eafc5089dc6f1($__blaze, $__attrsff46694a0f243241e67eafc5089dc6f1, $__slotsff46694a0f243241e67eafc5089dc6f1, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackff46694a0f243241e67eafc5089dc6f1)) { $__slotsff46694a0f243241e67eafc5089dc6f1 = array_pop($__slotsStackff46694a0f243241e67eafc5089dc6f1); } ?>
<?php if (! empty($__attrsStackff46694a0f243241e67eafc5089dc6f1)) { $__attrsff46694a0f243241e67eafc5089dc6f1 = array_pop($__attrsStackff46694a0f243241e67eafc5089dc6f1); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        <?php if (isset($description)): ?>
            <?php if (!function_exists('_0af81f18ba3388a03a58cd162dc496b1')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/description.blade.php', $__blaze->compiledPath.'/0af81f18ba3388a03a58cd162dc496b1.php'); require $__blaze->compiledPath.'/0af81f18ba3388a03a58cd162dc496b1.php'; } ?>
<?php if (isset($__slots0af81f18ba3388a03a58cd162dc496b1)) { $__slotsStack0af81f18ba3388a03a58cd162dc496b1[] = $__slots0af81f18ba3388a03a58cd162dc496b1; } ?>
<?php if (isset($__attrs0af81f18ba3388a03a58cd162dc496b1)) { $__attrsStack0af81f18ba3388a03a58cd162dc496b1[] = $__attrs0af81f18ba3388a03a58cd162dc496b1; } ?>
<?php $__attrs0af81f18ba3388a03a58cd162dc496b1 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slots0af81f18ba3388a03a58cd162dc496b1 = []; ?>
<?php $__blaze->pushData($__attrs0af81f18ba3388a03a58cd162dc496b1); ?>
<?php ob_start(); ?><?php echo e($description); ?><?php $__slots0af81f18ba3388a03a58cd162dc496b1['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots0af81f18ba3388a03a58cd162dc496b1); ?>
<?php _0af81f18ba3388a03a58cd162dc496b1($__blaze, $__attrs0af81f18ba3388a03a58cd162dc496b1, $__slots0af81f18ba3388a03a58cd162dc496b1, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack0af81f18ba3388a03a58cd162dc496b1)) { $__slots0af81f18ba3388a03a58cd162dc496b1 = array_pop($__slotsStack0af81f18ba3388a03a58cd162dc496b1); } ?>
<?php if (! empty($__attrsStack0af81f18ba3388a03a58cd162dc496b1)) { $__attrs0af81f18ba3388a03a58cd162dc496b1 = array_pop($__attrsStack0af81f18ba3388a03a58cd162dc496b1); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        <?php echo e($slot); ?>


        
        <?php $__getScope = fn($scope = []) => $scope; ?><?php if (isset($scope)) $__scope = $scope; ?><?php $scope = $__getScope(scope: ['attributes' => $errorAttributes->getAttributes()]); ?>
        <?php if (!function_exists('_90f2c3c881ed3b9bfcfaf11cc29601c0')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/90f2c3c881ed3b9bfcfaf11cc29601c0.php'); require $__blaze->compiledPath.'/90f2c3c881ed3b9bfcfaf11cc29601c0.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _90f2c3c881ed3b9bfcfaf11cc29601c0($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
        <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>

        <?php if (isset($descriptionTrailing)): ?>
            <?php if (!function_exists('_0af81f18ba3388a03a58cd162dc496b1')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/description.blade.php', $__blaze->compiledPath.'/0af81f18ba3388a03a58cd162dc496b1.php'); require $__blaze->compiledPath.'/0af81f18ba3388a03a58cd162dc496b1.php'; } ?>
<?php if (isset($__slots0af81f18ba3388a03a58cd162dc496b1)) { $__slotsStack0af81f18ba3388a03a58cd162dc496b1[] = $__slots0af81f18ba3388a03a58cd162dc496b1; } ?>
<?php if (isset($__attrs0af81f18ba3388a03a58cd162dc496b1)) { $__attrsStack0af81f18ba3388a03a58cd162dc496b1[] = $__attrs0af81f18ba3388a03a58cd162dc496b1; } ?>
<?php $__attrs0af81f18ba3388a03a58cd162dc496b1 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slots0af81f18ba3388a03a58cd162dc496b1 = []; ?>
<?php $__blaze->pushData($__attrs0af81f18ba3388a03a58cd162dc496b1); ?>
<?php ob_start(); ?><?php echo e($descriptionTrailing); ?><?php $__slots0af81f18ba3388a03a58cd162dc496b1['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots0af81f18ba3388a03a58cd162dc496b1); ?>
<?php _0af81f18ba3388a03a58cd162dc496b1($__blaze, $__attrs0af81f18ba3388a03a58cd162dc496b1, $__slots0af81f18ba3388a03a58cd162dc496b1, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack0af81f18ba3388a03a58cd162dc496b1)) { $__slots0af81f18ba3388a03a58cd162dc496b1 = array_pop($__slotsStack0af81f18ba3388a03a58cd162dc496b1); } ?>
<?php if (! empty($__attrsStack0af81f18ba3388a03a58cd162dc496b1)) { $__attrs0af81f18ba3388a03a58cd162dc496b1 = array_pop($__attrsStack0af81f18ba3388a03a58cd162dc496b1); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>
    <?php $__slotsbcbd6f615e04475af8e4a3e731c0ece8['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsbcbd6f615e04475af8e4a3e731c0ece8); ?>
<?php _bcbd6f615e04475af8e4a3e731c0ece8($__blaze, $__attrsbcbd6f615e04475af8e4a3e731c0ece8, $__slotsbcbd6f615e04475af8e4a3e731c0ece8, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackbcbd6f615e04475af8e4a3e731c0ece8)) { $__slotsbcbd6f615e04475af8e4a3e731c0ece8 = array_pop($__slotsStackbcbd6f615e04475af8e4a3e731c0ece8); } ?>
<?php if (! empty($__attrsStackbcbd6f615e04475af8e4a3e731c0ece8)) { $__attrsbcbd6f615e04475af8e4a3e731c0ece8 = array_pop($__attrsStackbcbd6f615e04475af8e4a3e731c0ece8); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php echo e($slot); ?>

<?php endif; ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/with-field.blade.php ENDPATH**/ ?>