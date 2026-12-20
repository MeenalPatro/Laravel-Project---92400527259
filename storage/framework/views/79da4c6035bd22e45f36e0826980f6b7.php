<?php $__env->startSection('title', 'Edit domain record'); ?>
<?php $__env->startSection('crumb', 'Edit domain'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading"><div><span class="eyebrow">ADMIN RECORD EDIT</span><h1>Edit <?php echo e($domain->domain_name); ?><?php echo e($domain->domain_extension); ?></h1><p>Update details or reassign this record to another account.</p></div></div><?php if (isset($component)) { $__componentOriginal7d2c44fd7dd469d9feb741a1e815f5fc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7d2c44fd7dd469d9feb741a1e815f5fc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.domain-form','data' => ['action' => route('admin.domains.update', $domain),'method' => 'PUT','record' => $domain,'users' => $users,'isAdmin' => true,'submitLabel' => 'Save changes']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('domain-form'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.domains.update', $domain)),'method' => 'PUT','record' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($domain),'users' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($users),'is-admin' => true,'submit-label' => 'Save changes']); ?>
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

<?php echo $__env->make('layouts.panel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH A:\laragon\www\DomainManagementSystem\resources\views/admin/domains/edit.blade.php ENDPATH**/ ?>