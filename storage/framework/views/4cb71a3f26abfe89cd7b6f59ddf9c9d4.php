<?php
if (!function_exists('_4cb71a3f26abfe89cd7b6f59ddf9c9d4')):
function _4cb71a3f26abfe89cd7b6f59ddf9c9d4($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
    <?php if (!function_exists('_940fe9103471f15299d010d18510fd5e')) { $__blaze->compile('D:\Laravel\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/field.blade.php', $__blaze->compiledPath.'/940fe9103471f15299d010d18510fd5e.php'); require $__blaze->compiledPath.'/940fe9103471f15299d010d18510fd5e.php'; } ?>
<?php if (isset($__slots940fe9103471f15299d010d18510fd5e)) { $__slotsStack940fe9103471f15299d010d18510fd5e[] = $__slots940fe9103471f15299d010d18510fd5e; } ?>
<?php if (isset($__attrs940fe9103471f15299d010d18510fd5e)) { $__attrsStack940fe9103471f15299d010d18510fd5e[] = $__attrs940fe9103471f15299d010d18510fd5e; } ?>
<?php $__attrs940fe9103471f15299d010d18510fd5e = ['attributes' => $fieldAttributes]; ?>
<?php $__slots940fe9103471f15299d010d18510fd5e = []; ?>
<?php $__blaze->pushData($__attrs940fe9103471f15299d010d18510fd5e); ?>
<?php ob_start(); ?>
        <?php if (isset($label)): ?>
            <?php if (!function_exists('_c1e04f00b8552abae36d8a33e3207215')) { $__blaze->compile('D:\Laravel\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/label.blade.php', $__blaze->compiledPath.'/c1e04f00b8552abae36d8a33e3207215.php'); require $__blaze->compiledPath.'/c1e04f00b8552abae36d8a33e3207215.php'; } ?>
<?php if (isset($__slotsc1e04f00b8552abae36d8a33e3207215)) { $__slotsStackc1e04f00b8552abae36d8a33e3207215[] = $__slotsc1e04f00b8552abae36d8a33e3207215; } ?>
<?php if (isset($__attrsc1e04f00b8552abae36d8a33e3207215)) { $__attrsStackc1e04f00b8552abae36d8a33e3207215[] = $__attrsc1e04f00b8552abae36d8a33e3207215; } ?>
<?php $__attrsc1e04f00b8552abae36d8a33e3207215 = ['attributes' => $labelAttributes]; ?>
<?php $__slotsc1e04f00b8552abae36d8a33e3207215 = []; ?>
<?php $__blaze->pushData($__attrsc1e04f00b8552abae36d8a33e3207215); ?>
<?php ob_start(); ?><?php echo e($label); ?><?php $__slotsc1e04f00b8552abae36d8a33e3207215['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsc1e04f00b8552abae36d8a33e3207215); ?>
<?php _c1e04f00b8552abae36d8a33e3207215($__blaze, $__attrsc1e04f00b8552abae36d8a33e3207215, $__slotsc1e04f00b8552abae36d8a33e3207215, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackc1e04f00b8552abae36d8a33e3207215)) { $__slotsc1e04f00b8552abae36d8a33e3207215 = array_pop($__slotsStackc1e04f00b8552abae36d8a33e3207215); } ?>
<?php if (! empty($__attrsStackc1e04f00b8552abae36d8a33e3207215)) { $__attrsc1e04f00b8552abae36d8a33e3207215 = array_pop($__attrsStackc1e04f00b8552abae36d8a33e3207215); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        <?php if (isset($description)): ?>
            <?php if (!function_exists('_ba2771c96e3f12827ae91b70567f9759')) { $__blaze->compile('D:\Laravel\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/description.blade.php', $__blaze->compiledPath.'/ba2771c96e3f12827ae91b70567f9759.php'); require $__blaze->compiledPath.'/ba2771c96e3f12827ae91b70567f9759.php'; } ?>
<?php if (isset($__slotsba2771c96e3f12827ae91b70567f9759)) { $__slotsStackba2771c96e3f12827ae91b70567f9759[] = $__slotsba2771c96e3f12827ae91b70567f9759; } ?>
<?php if (isset($__attrsba2771c96e3f12827ae91b70567f9759)) { $__attrsStackba2771c96e3f12827ae91b70567f9759[] = $__attrsba2771c96e3f12827ae91b70567f9759; } ?>
<?php $__attrsba2771c96e3f12827ae91b70567f9759 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slotsba2771c96e3f12827ae91b70567f9759 = []; ?>
<?php $__blaze->pushData($__attrsba2771c96e3f12827ae91b70567f9759); ?>
<?php ob_start(); ?><?php echo e($description); ?><?php $__slotsba2771c96e3f12827ae91b70567f9759['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsba2771c96e3f12827ae91b70567f9759); ?>
<?php _ba2771c96e3f12827ae91b70567f9759($__blaze, $__attrsba2771c96e3f12827ae91b70567f9759, $__slotsba2771c96e3f12827ae91b70567f9759, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackba2771c96e3f12827ae91b70567f9759)) { $__slotsba2771c96e3f12827ae91b70567f9759 = array_pop($__slotsStackba2771c96e3f12827ae91b70567f9759); } ?>
<?php if (! empty($__attrsStackba2771c96e3f12827ae91b70567f9759)) { $__attrsba2771c96e3f12827ae91b70567f9759 = array_pop($__attrsStackba2771c96e3f12827ae91b70567f9759); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        <?php echo e($slot); ?>


        
        <?php $__getScope = fn($scope = []) => $scope; ?><?php if (isset($scope)) $__scope = $scope; ?><?php $scope = $__getScope(scope: ['attributes' => $errorAttributes->getAttributes()]); ?>
        <?php if (!function_exists('_810afa9e396f735370a255895930753b')) { $__blaze->compile('D:\Laravel\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/error.blade.php', $__blaze->compiledPath.'/810afa9e396f735370a255895930753b.php'); require $__blaze->compiledPath.'/810afa9e396f735370a255895930753b.php'; } ?>
<?php $__blaze->pushData(['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]); ?>
<?php _810afa9e396f735370a255895930753b($__blaze, ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])], [], ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
        <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>

        <?php if (isset($descriptionTrailing)): ?>
            <?php if (!function_exists('_ba2771c96e3f12827ae91b70567f9759')) { $__blaze->compile('D:\Laravel\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/description.blade.php', $__blaze->compiledPath.'/ba2771c96e3f12827ae91b70567f9759.php'); require $__blaze->compiledPath.'/ba2771c96e3f12827ae91b70567f9759.php'; } ?>
<?php if (isset($__slotsba2771c96e3f12827ae91b70567f9759)) { $__slotsStackba2771c96e3f12827ae91b70567f9759[] = $__slotsba2771c96e3f12827ae91b70567f9759; } ?>
<?php if (isset($__attrsba2771c96e3f12827ae91b70567f9759)) { $__attrsStackba2771c96e3f12827ae91b70567f9759[] = $__attrsba2771c96e3f12827ae91b70567f9759; } ?>
<?php $__attrsba2771c96e3f12827ae91b70567f9759 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slotsba2771c96e3f12827ae91b70567f9759 = []; ?>
<?php $__blaze->pushData($__attrsba2771c96e3f12827ae91b70567f9759); ?>
<?php ob_start(); ?><?php echo e($descriptionTrailing); ?><?php $__slotsba2771c96e3f12827ae91b70567f9759['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsba2771c96e3f12827ae91b70567f9759); ?>
<?php _ba2771c96e3f12827ae91b70567f9759($__blaze, $__attrsba2771c96e3f12827ae91b70567f9759, $__slotsba2771c96e3f12827ae91b70567f9759, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackba2771c96e3f12827ae91b70567f9759)) { $__slotsba2771c96e3f12827ae91b70567f9759 = array_pop($__slotsStackba2771c96e3f12827ae91b70567f9759); } ?>
<?php if (! empty($__attrsStackba2771c96e3f12827ae91b70567f9759)) { $__attrsba2771c96e3f12827ae91b70567f9759 = array_pop($__attrsStackba2771c96e3f12827ae91b70567f9759); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>
    <?php $__slots940fe9103471f15299d010d18510fd5e['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots940fe9103471f15299d010d18510fd5e); ?>
<?php _940fe9103471f15299d010d18510fd5e($__blaze, $__attrs940fe9103471f15299d010d18510fd5e, $__slots940fe9103471f15299d010d18510fd5e, ['attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack940fe9103471f15299d010d18510fd5e)) { $__slots940fe9103471f15299d010d18510fd5e = array_pop($__slotsStack940fe9103471f15299d010d18510fd5e); } ?>
<?php if (! empty($__attrsStack940fe9103471f15299d010d18510fd5e)) { $__attrs940fe9103471f15299d010d18510fd5e = array_pop($__attrsStack940fe9103471f15299d010d18510fd5e); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php echo e($slot); ?>

<?php endif; ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH D:\Laravel\it02\vendor\livewire\flux\src/../stubs/resources/views/flux/with-field.blade.php ENDPATH**/ ?>