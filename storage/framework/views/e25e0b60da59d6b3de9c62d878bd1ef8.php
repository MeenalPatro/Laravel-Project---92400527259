<?php $__env->startSection('title', 'Admin overview'); ?>
<?php $__env->startSection('crumb', 'Overview'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading dashboard-heading"><div><span class="eyebrow"><?php echo e(strtoupper(now()->format('l, F j, Y'))); ?></span><h1>Good day, <?php echo e(auth()->user()->name); ?> <span class="heading-flower">✿</span><span class="dashboard-sparkle" aria-hidden="true">✧</span></h1><p>Here’s what’s growing across DomainBloom today.</p></div><a class="button" href="<?php echo e(route('admin.domains.create')); ?>">＋ Add a domain record</a></div>
<div class="stat-grid stat-grid-six"><?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Registered users','value' => $stats['users'],'icon' => '♧','tone' => 'lavender','hint' => 'All accounts']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Registered users','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['users']),'icon' => '♧','tone' => 'lavender','hint' => 'All accounts']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?><?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Domain records','value' => $stats['domains'],'icon' => '◎','tone' => 'pink','hint' => 'Across all users']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Domain records','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['domains']),'icon' => '◎','tone' => 'pink','hint' => 'Across all users']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?><?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Active','value' => $stats['active'],'icon' => '✿','tone' => 'mint','hint' => 'Not yet expired']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Active','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['active']),'icon' => '✿','tone' => 'mint','hint' => 'Not yet expired']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?><?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Expired','value' => $stats['expired'],'icon' => '◷','tone' => 'peach','hint' => 'Past expiry date']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Expired','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['expired']),'icon' => '◷','tone' => 'peach','hint' => 'Past expiry date']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?><?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Pending / inactive','value' => $stats['pending'],'icon' => '☼','tone' => 'yellow','hint' => 'Needs a check-in']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Pending / inactive','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['pending']),'icon' => '☼','tone' => 'yellow','hint' => 'Needs a check-in']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?><?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['label' => 'Added this week','value' => $stats['recent'],'icon' => '✧','tone' => 'blue','hint' => 'Last 7 days']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Added this week','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats['recent']),'icon' => '✧','tone' => 'blue','hint' => 'Last 7 days']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?></div>
<?php if (isset($component)) { $__componentOriginal1fbda443aa8ce407fb35b150f243514c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1fbda443aa8ce407fb35b150f243514c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.domain-galaxy','data' => ['nodes' => $galaxyNodes ?? [],'title' => '3D Solar Domain Command','subtitle' => 'Platform-wide domains orbiting in 3D · Drag to rotate, click any planet or card to inspect']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('domain-galaxy'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nodes' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($galaxyNodes ?? []),'title' => '3D Solar Domain Command','subtitle' => 'Platform-wide domains orbiting in 3D · Drag to rotate, click any planet or card to inspect']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1fbda443aa8ce407fb35b150f243514c)): ?>
<?php $attributes = $__attributesOriginal1fbda443aa8ce407fb35b150f243514c; ?>
<?php unset($__attributesOriginal1fbda443aa8ce407fb35b150f243514c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1fbda443aa8ce407fb35b150f243514c)): ?>
<?php $component = $__componentOriginal1fbda443aa8ce407fb35b150f243514c; ?>
<?php unset($__componentOriginal1fbda443aa8ce407fb35b150f243514c); ?>
<?php endif; ?>
<?php
    $totalDomains = max(1, (int) ($stats['domains'] ?? 0));
    $healthPct = $stats['domains'] > 0 ? (int) round(($stats['active'] / $totalDomains) * 100) : 100;
    $autoPct = $stats['domains'] > 0 ? (int) round(($insights['autoRenewOn'] / $totalDomains) * 100) : 0;
    $ringCirc = 264;
    $ringOffset = $ringCirc - ($ringCirc * $healthPct) / 100;
    $maxMonthCount = max(1, ...($chartMonths['values']->all() ?: [1]));
?>
<div class="dashboard-grid">
    <section class="panel-card health-radar-card">
        <div class="card-heading">
            <div>
                <h2>Domain health radar</h2>
                <p>Live portfolio status &amp; auto-renewal protection</p>
            </div>
            <span class="card-kicker"><?php echo e($healthPct); ?>% HEALTHY</span>
        </div>
        <div class="health-radar-body">
            <div class="health-gauge-wrap">
                <svg class="health-gauge" viewBox="0 0 100 100" aria-label="Domain health <?php echo e($healthPct); ?>%">
                    <defs>
                        <linearGradient id="dbHealthGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#4ee8a8"/>
                            <stop offset="55%" stop-color="#8be8ff"/>
                            <stop offset="100%" stop-color="#d4b3ff"/>
                        </linearGradient>
                    </defs>
                    <circle class="gauge-track" cx="50" cy="50" r="42"/>
                    <circle class="gauge-fill" cx="50" cy="50" r="42" stroke="url(#dbHealthGrad)" stroke-dasharray="<?php echo e($ringCirc); ?>" stroke-dashoffset="<?php echo e($ringOffset); ?>"/>
                </svg>
                <div class="gauge-center">
                    <strong><?php echo e($healthPct); ?>%</strong>
                    <small><?php echo e($stats['active']); ?>/<?php echo e($stats['domains']); ?> active</small>
                </div>
            </div>
            <div class="health-bars">
                <a class="health-bar-row" href="<?php echo e(route('admin.domains.index', ['status' => 'active'])); ?>">
                    <div class="health-bar-meta"><span><i class="galaxy-dot dot-active"></i> Active domains</span><strong><?php echo e($stats['active']); ?></strong></div>
                    <div class="health-bar-track"><span class="fill-active" style="width: <?php echo e($stats['domains'] > 0 ? round(($stats['active'] / $totalDomains) * 100) : 0); ?>%"></span></div>
                </a>
                <a class="health-bar-row" href="<?php echo e(route('admin.domains.index', ['expiry' => 'soon'])); ?>">
                    <div class="health-bar-meta"><span><i class="galaxy-dot dot-expiring"></i> Expiring in 30 days</span><strong><?php echo e($insights['expiringSoon']); ?></strong></div>
                    <div class="health-bar-track"><span class="fill-expiring" style="width: <?php echo e($stats['domains'] > 0 ? round(($insights['expiringSoon'] / $totalDomains) * 100) : 0); ?>%"></span></div>
                </a>
                <a class="health-bar-row" href="<?php echo e(route('admin.domains.index', ['status' => 'pending'])); ?>">
                    <div class="health-bar-meta"><span><i class="galaxy-dot dot-pending"></i> Pending / inactive</span><strong><?php echo e($stats['pending']); ?></strong></div>
                    <div class="health-bar-track"><span class="fill-pending" style="width: <?php echo e($stats['domains'] > 0 ? round(($stats['pending'] / $totalDomains) * 100) : 0); ?>%"></span></div>
                </a>
                <div class="health-bar-row">
                    <div class="health-bar-meta"><span>◎ Auto-renew coverage</span><strong><?php echo e($autoPct); ?>% (<?php echo e($insights['autoRenewOn']); ?>)</strong></div>
                    <div class="health-bar-track"><span class="fill-auto" style="width: <?php echo e($autoPct); ?>%"></span></div>
                </div>
            </div>
        </div>
    </section>

    <section class="panel-card portfolio-pulse-card">
        <div class="card-heading">
            <div>
                <h2>Registrars &amp; growth pulse</h2>
                <p>Top providers &amp; 6-month domain activity</p>
            </div>
            <span class="spend-pill">$<?php echo e(number_format($insights['annualSpend'], 2)); ?> / yr</span>
        </div>
        <div class="registrar-list">
            <?php $__empty_1 = true; $__currentLoopData = $insights['registrars']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a class="registrar-row" href="<?php echo e(route('admin.domains.index', ['registrar' => $reg->registrar])); ?>">
                    <span class="registrar-name"><?php echo e($reg->registrar); ?></span>
                    <div class="registrar-track"><span style="width: <?php echo e(round(($reg->total / $totalDomains) * 100)); ?>%"></span></div>
                    <strong><?php echo e($reg->total); ?></strong>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="muted-copy">Registrar distribution will appear once domains are added.</p>
            <?php endif; ?>
        </div>
        <div class="pulse-timeline">
            <div class="pulse-timeline-head"><span>6-month additions</span><small>Total: <?php echo e($stats['domains']); ?></small></div>
            <div class="pulse-bars">
                <?php $__currentLoopData = $chartMonths['labels']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $mLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php ($mVal = (int) ($chartMonths['values'][$idx] ?? 0)); ?>
                    <div class="pulse-col <?php echo e($mVal > 0 ? 'has-data' : ''); ?>">
                        <strong class="pulse-val"><?php echo e($mVal); ?></strong>
                        <div class="pulse-rail"><span style="height: <?php echo e($mVal > 0 ? max(22, round(($mVal / $maxMonthCount) * 100)) : 10); ?>%"></span></div>
                        <small><?php echo e($mLabel); ?></small>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
</div>
<div class="dashboard-grid dashboard-grid-bottom"><section class="panel-card recent-card"><div class="card-heading"><div><h2>Recently added</h2><p>The newest domain records across accounts</p></div><a class="text-link" href="<?php echo e(route('admin.domains.index')); ?>">All domains <span>→</span></a></div><?php if($recentRecords->isEmpty()): ?><?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['title' => 'No domains yet','description' => 'When a user adds a record, it will appear here.','icon' => '🌱']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'No domains yet','description' => 'When a user adds a record, it will appear here.','icon' => '🌱']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?><?php else: ?><div class="compact-record-list"><?php $__currentLoopData = $recentRecords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(route('admin.domains.show', $record)); ?>" class="compact-record"><span class="compact-flower">✿</span><span class="compact-main"><strong><?php echo e($record->domain_name); ?><?php echo e($record->domain_extension); ?></strong><small><?php echo e($record->user->name); ?> · <?php echo e($record->registrar); ?></small></span><span class="compact-date"><?php echo e($record->created_at->diffForHumans()); ?></span></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php endif; ?></section><section class="panel-card owner-card"><div class="card-heading"><div><h2>Domain gardens</h2><p>Accounts with the most saved records</p></div><a class="card-arrow" href="<?php echo e(route('admin.users.index')); ?>">↗</a></div><?php $__empty_1 = true; $__currentLoopData = $leaders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leader): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="owner-row"><span class="avatar avatar-small"><?php echo e(mb_substr($leader->name, 0, 1)); ?></span><span class="owner-name"><?php echo e($leader->name); ?></span><strong><?php echo e($leader->domain_records_count); ?></strong></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="muted-copy">Users’ records will show here.</p><?php endif; ?></section></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH A:\laragon\www\DomainManagementSystem\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>