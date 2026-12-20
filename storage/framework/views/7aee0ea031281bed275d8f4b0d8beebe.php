<?php $__env->startSection('title', 'Manage users'); ?>
<?php $__env->startSection('crumb', 'Manage users'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading"><div><span class="eyebrow">YOUR COMMUNITY</span><h1>Manage users <span class="heading-flower">♧</span></h1><p>View accounts and the domain records connected to them.</p></div></div><section class="panel-card list-card"><form class="filter-bar user-search-bar" method="get"><div class="search-field"><span>⌕</span><input name="q" value="<?php echo e(request('q')); ?>" placeholder="Search by name or email…" aria-label="Search users"></div><button class="button button-filter" type="submit">Search</button></form><div class="list-summary"><span><?php echo e($users->total()); ?> <?php echo e(\Illuminate\Support\Str::plural('account', $users->total())); ?></span></div><div class="table-wrap"><table class="data-table"><thead><tr><th>Account</th><th>Role</th><th>Domain records</th><th>Account status</th><th>Joined</th><th>Actions</th></tr></thead><tbody><?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $person): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td><span class="user-cell"><span class="avatar avatar-small"><?php echo e(mb_substr($person->name, 0, 1)); ?></span><span><strong><?php echo e($person->name); ?></strong><small class="cell-subline"><?php echo e($person->email); ?></small></span></span></td><td><span class="role-pill <?php echo e($person->isAdmin() ? 'role-admin' : ''); ?>"><?php echo e(ucfirst($person->role)); ?></span></td><td><strong><?php echo e($person->domain_records_count); ?></strong></td><td><span class="status-badge <?php echo e($person->is_active ? 'status-active' : 'status-inactive'); ?>"><span class="status-dot"></span><?php echo e($person->is_active ? 'Active' : 'Inactive'); ?></span></td><td><?php echo e($person->created_at->format('M j, Y')); ?></td><td><div class="row-actions"><a href="<?php echo e(route('admin.users.show', $person)); ?>">View</a><a href="<?php echo e(route('admin.users.edit', $person)); ?>">Edit</a></div></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="6"><?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['title' => 'No accounts found','description' => 'Try another search or clear your filters.','icon' => '♧']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'No accounts found','description' => 'Try another search or clear your filters.','icon' => '♧']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?></td></tr><?php endif; ?></tbody></table></div><div class="mobile-domain-list"><?php if($users->isEmpty()): ?><?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['title' => 'No accounts found','description' => 'Try another search or clear your filters.','icon' => '♧']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'No accounts found','description' => 'Try another search or clear your filters.','icon' => '♧']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?><?php endif; ?> <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $person): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><article class="mobile-domain-card"><div class="mobile-domain-head"><span class="avatar"><?php echo e(mb_substr($person->name, 0, 1)); ?></span><span><strong><?php echo e($person->name); ?></strong><small><?php echo e($person->email); ?></small></span><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $person->is_active ? 'active' : 'inactive']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($person->is_active ? 'active' : 'inactive')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?></div><div class="mobile-domain-meta"><span><?php echo e(ucfirst($person->role)); ?> account</span><span><?php echo e($person->domain_records_count); ?> domain records</span></div><div class="mobile-domain-actions"><a href="<?php echo e(route('admin.users.show', $person)); ?>">View</a><a href="<?php echo e(route('admin.users.edit', $person)); ?>">Edit</a></div></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php if($users->hasPages()): ?><div class="pagination-wrap"><?php echo e($users->links()); ?></div><?php endif; ?></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH A:\laragon\www\DomainManagementSystem\resources\views/admin/users/index.blade.php ENDPATH**/ ?>