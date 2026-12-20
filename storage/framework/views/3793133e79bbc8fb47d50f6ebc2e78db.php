<?php $__env->startSection('title', 'Add DNS record'); ?>
<?php $__env->startSection('crumb', 'Add DNS record'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading">
    <div>
        <span class="eyebrow">ADMIN DNS ENTRY</span>
        <h1>Add DNS record <span class="heading-flower">✿</span></h1>
        <p>Select any registered domain and configure a new DNS record.</p>
    </div>
</div>
<?php if (isset($component)) { $__componentOriginal97e118234c55a31cd3a7f01b8865a1fe = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal97e118234c55a31cd3a7f01b8865a1fe = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dns-record-form','data' => ['action' => route('admin.dns-records.store'),'record' => $record,'domains' => $domains,'selectedDomainId' => $selectedDomainId,'isAdmin' => true,'isLocalOnly' => $isLocalOnly,'submitLabel' => 'Save DNS record']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dns-record-form'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.dns-records.store')),'record' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($record),'domains' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($domains),'selected-domain-id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($selectedDomainId),'is-admin' => true,'is-local-only' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isLocalOnly),'submit-label' => 'Save DNS record']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal97e118234c55a31cd3a7f01b8865a1fe)): ?>
<?php $attributes = $__attributesOriginal97e118234c55a31cd3a7f01b8865a1fe; ?>
<?php unset($__attributesOriginal97e118234c55a31cd3a7f01b8865a1fe); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal97e118234c55a31cd3a7f01b8865a1fe)): ?>
<?php $component = $__componentOriginal97e118234c55a31cd3a7f01b8865a1fe; ?>
<?php unset($__componentOriginal97e118234c55a31cd3a7f01b8865a1fe); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH A:\laragon\www\DomainManagementSystem\resources\views/admin/dns_records/create.blade.php ENDPATH**/ ?>