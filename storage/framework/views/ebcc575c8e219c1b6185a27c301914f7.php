<?php
    $admin = $admin ?? false;
    $hasFilters = $hasFilters ?? false;
    $selectedDomainId = $selectedDomainId ?? null;
    $prefix = $admin ? 'admin' : 'user';
    $createUrl = route($prefix.'.dns-records.create', $selectedDomainId ? ['domain_id' => $selectedDomainId] : []);
?>
<div class="table-wrap">
    <table class="data-table">
        <colgroup>
            <col style="width: 10%">
            <col style="width: 17%">
            <col style="width: 24%">
            <col style="width: 9%">
            <col style="width: 9%">
            <col style="width: 16%">
            <col style="width: 15%">
        </colgroup>
        <thead>
            <tr>
                <th>Record Type</th>
                <th>Name/Host</th>
                <th>Content/Value</th>
                <th>TTL</th>
                <th>Priority</th>
                <th>Domain</th>
                <th class="table-actions-head">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php ($domainLabel = $record->domain->domain_name.$record->domain->domain_extension); ?>
                <tr>
                    <td>
                        <span class="role-pill <?php echo e(in_array($record->type, ['A', 'AAAA'], true) ? 'role-admin' : ''); ?>"><?php echo e($record->type); ?></span>
                    </td>
                    <td><strong><?php echo e($record->name); ?></strong></td>
                    <td><?php echo e(\Illuminate\Support\Str::limit($record->content, 56)); ?></td>
                    <td><?php echo e($record->ttl); ?>s</td>
                    <td><?php echo e($record->type === 'MX' && $record->priority !== null ? $record->priority : '—'); ?></td>
                    <td>
                        <a class="owner-link" href="<?php echo e(route($prefix.'.domains.show', $record->domain)); ?>"><?php echo e($domainLabel); ?></a>
                        <?php if($admin && $record->domain->user): ?>
                            <small class="cell-subline"><?php echo e($record->domain->user->name); ?></small>
                        <?php endif; ?>
                    </td>
                    <td class="table-actions-cell">
                        <div class="row-actions">
                            <a href="<?php echo e(route($prefix.'.dns-records.show', $record)); ?>" aria-label="View <?php echo e($record->type); ?> record <?php echo e($record->name); ?>">View</a>
                            <a href="<?php echo e(route($prefix.'.dns-records.edit', $record)); ?>" aria-label="Edit <?php echo e($record->type); ?> record <?php echo e($record->name); ?>">Edit</a>
                            <form method="post" action="<?php echo e(route($prefix.'.dns-records.destroy', $record)); ?>" data-confirm="Delete <?php echo e($record->type); ?> record '<?php echo e($record->name); ?>' for <?php echo e($domainLabel); ?>? This cannot be undone.">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7">
                        <?php if($hasFilters): ?>
                            <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['title' => 'No DNS records match your filters','description' => 'Try a different search or clear your filters to see all DNS records.','action' => route($prefix.'.dns-records.index'),'actionLabel' => 'Clear filters','icon' => '⌕']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'No DNS records match your filters','description' => 'Try a different search or clear your filters to see all DNS records.','action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route($prefix.'.dns-records.index')),'action-label' => 'Clear filters','icon' => '⌕']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
                        <?php else: ?>
                            <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['title' => 'No DNS records yet','description' => 'Add your first A, AAAA, CNAME, MX, TXT, or NS record for a registered domain.','action' => $createUrl,'actionLabel' => 'Add DNS record','icon' => '⇄']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'No DNS records yet','description' => 'Add your first A, AAAA, CNAME, MX, TXT, or NS record for a registered domain.','action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($createUrl),'action-label' => 'Add DNS record','icon' => '⇄']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<div class="mobile-domain-list">
    <?php $__empty_1 = true; $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php ($domainLabel = $record->domain->domain_name.$record->domain->domain_extension); ?>
        <article class="mobile-domain-card">
            <div class="mobile-domain-head">
                <span class="domain-mini-icon">⇄</span>
                <span>
                    <strong><?php echo e($record->name); ?></strong>
                    <small><?php echo e($domainLabel); ?><?php if($admin && $record->domain->user): ?> · <?php echo e($record->domain->user->name); ?><?php endif; ?></small>
                </span>
                <span class="role-pill <?php echo e(in_array($record->type, ['A', 'AAAA'], true) ? 'role-admin' : ''); ?>"><?php echo e($record->type); ?></span>
            </div>
            <div class="mobile-domain-meta">
                <span><?php echo e(\Illuminate\Support\Str::limit($record->content, 48)); ?></span>
                <span>TTL <?php echo e($record->ttl); ?>s</span>
                <?php if($record->type === 'MX' && $record->priority !== null): ?>
                    <span>Priority <?php echo e($record->priority); ?></span>
                <?php endif; ?>
            </div>
            <div class="mobile-domain-actions">
                <a href="<?php echo e(route($prefix.'.dns-records.show', $record)); ?>">View</a>
                <a href="<?php echo e(route($prefix.'.dns-records.edit', $record)); ?>">Edit</a>
                <form method="post" action="<?php echo e(route($prefix.'.dns-records.destroy', $record)); ?>" data-confirm="Delete <?php echo e($record->type); ?> record '<?php echo e($record->name); ?>' for <?php echo e($domainLabel); ?>? This cannot be undone.">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit">Delete</button>
                </form>
            </div>
        </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="mobile-empty">
            <?php if($hasFilters): ?>
                <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['title' => 'No DNS records match your filters','description' => 'Try a different search or clear your filters to see all DNS records.','action' => route($prefix.'.dns-records.index'),'actionLabel' => 'Clear filters','icon' => '⌕']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'No DNS records match your filters','description' => 'Try a different search or clear your filters to see all DNS records.','action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route($prefix.'.dns-records.index')),'action-label' => 'Clear filters','icon' => '⌕']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
            <?php else: ?>
                <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['title' => 'No DNS records yet','description' => 'Add your first A, AAAA, CNAME, MX, TXT, or NS record for a registered domain.','action' => $createUrl,'actionLabel' => 'Add DNS record','icon' => '⇄']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'No DNS records yet','description' => 'Add your first A, AAAA, CNAME, MX, TXT, or NS record for a registered domain.','action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($createUrl),'action-label' => 'Add DNS record','icon' => '⇄']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH A:\laragon\www\DomainManagementSystem\resources\views/components/dns-record-table.blade.php ENDPATH**/ ?>