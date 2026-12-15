@props(['nodes' => [], 'title' => '3D Solar Domain Explorer', 'subtitle' => 'Interactive 3D planetary view of your domains · Drag to orbit, click any planet to inspect'])
<section class="panel-card galaxy-card" data-domain-galaxy data-nodes='@json($nodes)'>
    <div class="galaxy-header">
        <div>
            <span class="eyebrow"><span class="eyebrow-dot"></span> 3D SOLAR COMMAND DECK</span>
            <h2>{{ $title }}</h2>
            <p>{{ $subtitle }}</p>
        </div>
        <div class="galaxy-controls">
            <button class="galaxy-btn" type="button" data-galaxy-spin>⏸ Pause orbit</button>
            <button class="galaxy-btn" type="button" data-galaxy-reset>⌖ Reset view</button>
        </div>
    </div>

    <div class="galaxy-deck-grid">
        <div class="galaxy-canvas-wrap" aria-label="{{ $title }}">
            <div class="galaxy-labels-layer" data-galaxy-labels></div>
            <div class="galaxy-tooltip" data-galaxy-tooltip hidden></div>
        </div>

        <aside class="galaxy-inspector" data-galaxy-inspector>
            <div class="inspector-top">
                <span class="eyebrow">LIVE TELEMETRY</span>
                <span class="inspector-count">{{ count($nodes) }} {{ \Illuminate\Support\Str::plural('domain', count($nodes)) }}</span>
            </div>
            <div class="inspector-focus" data-inspector-focus></div>
            <div class="inspector-list" data-inspector-list></div>
        </aside>
    </div>

    <div class="galaxy-legend">
        <div class="galaxy-legend-items">
            <span><i class="galaxy-dot dot-active"></i> Active</span>
            <span><i class="galaxy-dot dot-expiring"></i> Expiring soon</span>
            <span><i class="galaxy-dot dot-expired"></i> Expired</span>
            <span><i class="galaxy-dot dot-pending"></i> Pending / inactive</span>
        </div>
        <span>◎ Halo ring = Auto-renew enabled</span>
    </div>
</section>
