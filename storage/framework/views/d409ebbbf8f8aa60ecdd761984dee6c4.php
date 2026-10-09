<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'sidebar' => false,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'sidebar' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sidebar): ?>
    <?php if (!function_exists('_eca2f9562d919325cbb6a6223de2809b')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/sidebar/brand.blade.php', $__blaze->compiledPath.'/eca2f9562d919325cbb6a6223de2809b.php'); require $__blaze->compiledPath.'/eca2f9562d919325cbb6a6223de2809b.php'; } ?>
<?php if (isset($__slotseca2f9562d919325cbb6a6223de2809b)) { $__slotsStackeca2f9562d919325cbb6a6223de2809b[] = $__slotseca2f9562d919325cbb6a6223de2809b; } ?>
<?php if (isset($__attrseca2f9562d919325cbb6a6223de2809b)) { $__attrsStackeca2f9562d919325cbb6a6223de2809b[] = $__attrseca2f9562d919325cbb6a6223de2809b; } ?>
<?php $__attrseca2f9562d919325cbb6a6223de2809b = ['name' => config('app.name', 'Laravel'),'attributes' => $attributes]; ?>
<?php $__slotseca2f9562d919325cbb6a6223de2809b = []; ?>
<?php $__blaze->pushData($__attrseca2f9562d919325cbb6a6223de2809b); ?>
<?php ob_start(); ?>
         <?php ob_start(); ?>
            <?php if (isset($component)) { $__componentOriginal159d6670770cb479b1921cea6416c26c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal159d6670770cb479b1921cea6416c26c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-logo-icon','data' => ['class' => 'size-5 fill-current text-white dark:text-black']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-logo-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'size-5 fill-current text-white dark:text-black']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal159d6670770cb479b1921cea6416c26c)): ?>
<?php $attributes = $__attributesOriginal159d6670770cb479b1921cea6416c26c; ?>
<?php unset($__attributesOriginal159d6670770cb479b1921cea6416c26c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal159d6670770cb479b1921cea6416c26c)): ?>
<?php $component = $__componentOriginal159d6670770cb479b1921cea6416c26c; ?>
<?php unset($__componentOriginal159d6670770cb479b1921cea6416c26c); ?>
<?php endif; ?>
        <?php $__slotseca2f9562d919325cbb6a6223de2809b['logo'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), ['class' => 'flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground']); ?>
    <?php $__slotseca2f9562d919325cbb6a6223de2809b['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotseca2f9562d919325cbb6a6223de2809b); ?>
<?php _eca2f9562d919325cbb6a6223de2809b($__blaze, $__attrseca2f9562d919325cbb6a6223de2809b, $__slotseca2f9562d919325cbb6a6223de2809b, ['name', 'attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStackeca2f9562d919325cbb6a6223de2809b)) { $__slotseca2f9562d919325cbb6a6223de2809b = array_pop($__slotsStackeca2f9562d919325cbb6a6223de2809b); } ?>
<?php if (! empty($__attrsStackeca2f9562d919325cbb6a6223de2809b)) { $__attrseca2f9562d919325cbb6a6223de2809b = array_pop($__attrsStackeca2f9562d919325cbb6a6223de2809b); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php if (!function_exists('_a8bdfc366d1f2f0e7abbe09fce892a66')) { $__blaze->compile('C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/brand.blade.php', $__blaze->compiledPath.'/a8bdfc366d1f2f0e7abbe09fce892a66.php'); require $__blaze->compiledPath.'/a8bdfc366d1f2f0e7abbe09fce892a66.php'; } ?>
<?php if (isset($__slotsa8bdfc366d1f2f0e7abbe09fce892a66)) { $__slotsStacka8bdfc366d1f2f0e7abbe09fce892a66[] = $__slotsa8bdfc366d1f2f0e7abbe09fce892a66; } ?>
<?php if (isset($__attrsa8bdfc366d1f2f0e7abbe09fce892a66)) { $__attrsStacka8bdfc366d1f2f0e7abbe09fce892a66[] = $__attrsa8bdfc366d1f2f0e7abbe09fce892a66; } ?>
<?php $__attrsa8bdfc366d1f2f0e7abbe09fce892a66 = ['name' => config('app.name', 'Laravel'),'attributes' => $attributes]; ?>
<?php $__slotsa8bdfc366d1f2f0e7abbe09fce892a66 = []; ?>
<?php $__blaze->pushData($__attrsa8bdfc366d1f2f0e7abbe09fce892a66); ?>
<?php ob_start(); ?>
         <?php ob_start(); ?>
            <?php if (isset($component)) { $__componentOriginal159d6670770cb479b1921cea6416c26c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal159d6670770cb479b1921cea6416c26c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-logo-icon','data' => ['class' => 'size-5 fill-current text-white dark:text-black']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-logo-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'size-5 fill-current text-white dark:text-black']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal159d6670770cb479b1921cea6416c26c)): ?>
<?php $attributes = $__attributesOriginal159d6670770cb479b1921cea6416c26c; ?>
<?php unset($__attributesOriginal159d6670770cb479b1921cea6416c26c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal159d6670770cb479b1921cea6416c26c)): ?>
<?php $component = $__componentOriginal159d6670770cb479b1921cea6416c26c; ?>
<?php unset($__componentOriginal159d6670770cb479b1921cea6416c26c); ?>
<?php endif; ?>
        <?php $__slotsa8bdfc366d1f2f0e7abbe09fce892a66['logo'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), ['class' => 'flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground']); ?>
    <?php $__slotsa8bdfc366d1f2f0e7abbe09fce892a66['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slotsa8bdfc366d1f2f0e7abbe09fce892a66); ?>
<?php _a8bdfc366d1f2f0e7abbe09fce892a66($__blaze, $__attrsa8bdfc366d1f2f0e7abbe09fce892a66, $__slotsa8bdfc366d1f2f0e7abbe09fce892a66, ['name', 'attributes'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStacka8bdfc366d1f2f0e7abbe09fce892a66)) { $__slotsa8bdfc366d1f2f0e7abbe09fce892a66 = array_pop($__slotsStacka8bdfc366d1f2f0e7abbe09fce892a66); } ?>
<?php if (! empty($__attrsStacka8bdfc366d1f2f0e7abbe09fce892a66)) { $__attrsa8bdfc366d1f2f0e7abbe09fce892a66 = array_pop($__attrsStacka8bdfc366d1f2f0e7abbe09fce892a66); } ?>
<?php $__blaze->popData(); ?>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\Users\Lenovo LOQ\Documents\GitHub\Project-webapp-database\resources\views\components\app-logo.blade.php ENDPATH**/ ?>