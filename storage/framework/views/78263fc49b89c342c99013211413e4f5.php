<?php $__env->startSection('title', 'Add a domain record'); ?>
<?php $__env->startSection('crumb', 'Add a domain'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading"><div><span class="eyebrow">ADMIN RECORD ENTRY</span><h1>Add a domain record</h1><p>Choose the account that owns this record.</p></div></div><?php if (isset($component)) { $__componentOriginal7d2c44fd7dd469d9feb741a1e815f5fc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7d2c44fd7dd469d9feb741a1e815f5fc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.domain-form','data' => ['action' => route('admin.domains.store'),'record' => $record,'users' => $users,'isAdmin' => true,'submitLabel' => 'Save record']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('domain-form'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.domains.store')),'record' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($record),'users' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($users),'is-admin' => true,'submit-label' => 'Save record']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7d2c44fd7dd469d9feb741a1e815f5fc)): ?>
<?php $attributes = $__attributesOriginal7d2c44fd7dd469d9feb741a1e815f5fc; ?>
<?php unset($__attributesOriginal7d2c44fd7dd469d9feb741a1e815f5fc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7d2c44fd7dd469d9feb741a1e815f5fc)): ?>
<?php $component = $__componentOriginal7d2c44fd7dd469d9feb741a1e815f5fc; ?>
<?php unset($__componentOriginal7d2c44fd7dd469d9feb741a1e815f5fc); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH A:\laragon\www\DomainManagementSystem\resources\views/admin/domains/create.blade.php ENDPATH**/ ?>