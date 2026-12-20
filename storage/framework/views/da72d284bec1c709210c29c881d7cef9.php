<?php $__env->startSection('title', $record->domain_name.$record->domain_extension); ?>
<?php $__env->startSection('crumb', 'Domain details'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading"><div><span class="eyebrow">DOMAIN DETAILS</span><h1><?php echo e($record->domain_name); ?><span class="domain-title-extension"><?php echo e($record->domain_extension); ?></span></h1><p>Saved in your digital garden.</p></div><div class="heading-actions"><a class="button button-outline" href="<?php echo e(route('user.domains.index')); ?>">← Back to domains</a><a class="button" href="<?php echo e(route('user.domains.edit', $record)); ?>">Edit record <span>✎</span></a></div></div>
<section class="detail-card"><div class="detail-top"><span class="detail-domain-icon" data-detail-orb data-status="<?php echo e($record->display_status); ?>">◎</span><div><span class="eyebrow">YOUR DOMAIN RECORD</span><h2><?php echo e($record->domain_name); ?><?php echo e($record->domain_extension); ?></h2><span class="detail-registrar"><?php echo e($record->registrar); ?></span></div><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $record->display_status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($record->display_status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?></div><div class="detail-grid"><div class="detail-item"><span>Registration date</span><strong><?php echo e($record->registration_date->format('F j, Y')); ?></strong></div><div class="detail-item"><span>Expiry date</span><strong><?php echo e($record->expiry_date->format('F j, Y')); ?></strong><?php if($record->display_status==='expiring'): ?><small class="expiry-hint"><?php echo e(max(0, $record->days_until_expiry)); ?> days remaining</small><?php elseif($record->display_status==='expired'): ?><small class="expiry-hint">This date has passed</small><?php endif; ?></div><div class="detail-item"><span>Auto-renewal</span><strong><?php echo e($record->auto_renewal ? 'On' : 'Off'); ?></strong></div><div class="detail-item"><span>Annual cost</span><strong><?php echo e($record->price !== null ? '$'.number_format((float)$record->price, 2) : 'Not added'); ?></strong></div><div class="detail-item"><span>Record status</span><strong><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $record->display_status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($record->display_status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?></strong></div><div class="detail-item"><span>Added to DomainBloom</span><strong><?php echo e($record->created_at->format('F j, Y')); ?></strong></div></div><div class="detail-notes"><span>Notes</span><p><?php echo e($record->notes ?: 'No notes yet. Add a helpful reminder for future you.'); ?></p></div><div class="detail-footnote"><span>✧</span> DomainBloom tracks the details you enter. Make renewals with your registrar.</div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH A:\laragon\www\DomainManagementSystem\resources\views/user/domains/show.blade.php ENDPATH**/ ?>