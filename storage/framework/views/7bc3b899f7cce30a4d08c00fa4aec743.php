<?php $__env->startSection('title', 'Edit DNS record'); ?>
<?php $__env->startSection('crumb', 'Edit DNS record'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading">
    <div>
        <span class="eyebrow">ADMIN DNS EDIT</span>
        <h1>Edit <?php echo e($record->type); ?> record</h1>
        <p>Update DNS settings for <?php echo e($record->domain->domain_name); ?><?php echo e($record->domain->domain_extension); ?>.</p>
    </div>
</div>
<?php if (isset($component)) { $__componentOriginal97e118234c55a31cd3a7f01b8865a1fe = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal97e118234c55a31cd3a7f01b8865a1fe = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dns-record-form','data' => ['action' => route('admin.dns-records.update', $record),'method' => 'PUT','record' => $record,'domains' => $domains,'isAdmin' => true,'isLocalOnly' => $isLocalOnly,'submitLabel' => 'Save changes']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dns-record-form'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.dns-records.update', $record)),'method' => 'PUT','record' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($record),'domains' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($domains),'is-admin' => true,'is-local-only' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isLocalOnly),'submit-label' => 'Save changes']); ?>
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

<?php echo $__env->make('layouts.panel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH A:\laragon\www\DomainManagementSystem\resources\views/admin/dns_records/edit.blade.php ENDPATH**/ ?>