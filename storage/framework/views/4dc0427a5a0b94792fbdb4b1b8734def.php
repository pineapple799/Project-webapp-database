<?php
if (!function_exists('_4dc0427a5a0b94792fbdb4b1b8734def')):
function _4dc0427a5a0b94792fbdb4b1b8734def($__blaze, $__data = [], $__slots = [], $__bound = [], $__keys = [], $__this = null) {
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
    'iconVariant' => 'mini',
    'size' => null,
];
$iconVariant ??= $attributes['icon-variant'] ?? $attributes['iconVariant'] ?? $__defaults['iconVariant']; unset($attributes['iconVariant'], $attributes['icon-variant']);
$size ??= $attributes['size'] ?? $__defaults['size']; unset($attributes['size']);
unset($__defaults);
?>

<?php
$attributes = $attributes->merge([
    'variant' => 'subtle',
    'class' => '-me-1',
    'square' => true,
    'size' => null,
]);
?>

<?php if (!function_exists('_054b0a1fa665317863074101941c89af')) { $__blaze->compile('C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/button/index.blade.php', $__blaze->compiledPath.'/054b0a1fa665317863074101941c89af.php'); require $__blaze->compiledPath.'/054b0a1fa665317863074101941c89af.php'; } ?>
<?php if (isset($__slots054b0a1fa665317863074101941c89af)) { $__slotsStack054b0a1fa665317863074101941c89af[] = $__slots054b0a1fa665317863074101941c89af; } ?>
<?php if (isset($__attrs054b0a1fa665317863074101941c89af)) { $__attrsStack054b0a1fa665317863074101941c89af[] = $__attrs054b0a1fa665317863074101941c89af; } ?>
<?php $__attrs054b0a1fa665317863074101941c89af = ['attributes' => $attributes,'size' => $size === 'sm' || $size === 'xs' ? 'xs' : 'sm','xData' => 'fluxInputViewable','xOn:click' => 'toggle()','xBind:dataViewableOpen' => 'open','ariaLabel' => e(__('Toggle password visibility'))]; ?>
<?php $__slots054b0a1fa665317863074101941c89af = []; ?>
<?php $__blaze->pushData($__attrs054b0a1fa665317863074101941c89af); ?>
<?php ob_start(); ?>
    <?php if (!function_exists('_e5a388bd5080a40514c73ac84857a33f')) { $__blaze->compile('C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/eye-slash.blade.php', $__blaze->compiledPath.'/e5a388bd5080a40514c73ac84857a33f.php'); require $__blaze->compiledPath.'/e5a388bd5080a40514c73ac84857a33f.php'; } ?>
<?php $__blaze->pushData(['variant' => $iconVariant,'class' => 'hidden [[data-viewable-open]>&]:block']); ?>
<?php _e5a388bd5080a40514c73ac84857a33f($__blaze, ['variant' => $iconVariant,'class' => 'hidden [[data-viewable-open]>&]:block'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
    <?php if (!function_exists('_e2a30d59a2bba7dea9457b4f0c95354c')) { $__blaze->compile('C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/icon/eye.blade.php', $__blaze->compiledPath.'/e2a30d59a2bba7dea9457b4f0c95354c.php'); require $__blaze->compiledPath.'/e2a30d59a2bba7dea9457b4f0c95354c.php'; } ?>
<?php $__blaze->pushData(['variant' => $iconVariant,'class' => 'block [[data-viewable-open]>&]:hidden']); ?>
<?php _e2a30d59a2bba7dea9457b4f0c95354c($__blaze, ['variant' => $iconVariant,'class' => 'block [[data-viewable-open]>&]:hidden'], [], ['variant'], [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
<?php $__slots054b0a1fa665317863074101941c89af['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots054b0a1fa665317863074101941c89af); ?>
<?php _054b0a1fa665317863074101941c89af($__blaze, $__attrs054b0a1fa665317863074101941c89af, $__slots054b0a1fa665317863074101941c89af, ['attributes', 'size'], ['xData' => 'x-data', 'xOn:click' => 'x-on:click', 'xBind:dataViewableOpen' => 'x-bind:data-viewable-open', 'ariaLabel' => 'aria-label'], $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack054b0a1fa665317863074101941c89af)) { $__slots054b0a1fa665317863074101941c89af = array_pop($__slotsStack054b0a1fa665317863074101941c89af); } ?>
<?php if (! empty($__attrsStack054b0a1fa665317863074101941c89af)) { $__attrs054b0a1fa665317863074101941c89af = array_pop($__attrsStack054b0a1fa665317863074101941c89af); } ?>
<?php $__blaze->popData(); ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\Users\nuttu\OneDrive\Desktop\vscode\larabel project\Project-webapp-database\vendor\livewire\flux\src/../stubs/resources/views/flux/input/viewable.blade.php ENDPATH**/ ?>