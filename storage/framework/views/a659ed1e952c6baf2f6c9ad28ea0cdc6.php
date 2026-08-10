<?php $__env->startSection('title', 'More Insights'); ?>
<?php $__env->startSection('content'); ?>

<div style="max-width:800px">
    <div class="mb-5">
        <h3 style="font-size:1.1rem;font-weight:800;color:var(--primary);margin-bottom:6px">More Insights</h3>
        <p class="text-muted text-sm">Ask natural language questions about your church data and get instant insights across all churches, groups, and journeys.</p>
    </div>

    <div class="search-box-big">
        <?php echo App\Support\Icons::render('search'); ?>
        <input id="semantic-input" type="text" placeholder='e.g. "Show churches with retention below 60%" or "First timers with no 24-hour contact"' onkeydown="if(event.key==='Enter') runSearch()">
        <button class="btn btn-primary" onclick="runSearch()">Search</button>
    </div>

    <div id="search-results"></div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function runSearch() {
    const q = document.getElementById('semantic-input').value;
    if (!q) return;
    const results = document.getElementById('search-results');
    results.innerHTML = `<div class="alert alert-info">🔍 Searching: "${q}"...</div>`;

    fetch(`<?php echo e(route('search.run')); ?>`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ q }),
    })
    .then(r => r.json())
    .then(data => {
        const items = data.results || [];
        results.innerHTML = `
            <p style="font-size:.84rem;font-weight:700;margin-bottom:12px">${items.length} result(s) for: <em>"${q}"</em></p>
            ${items.map(r => `
                <div class="search-result-item">
                    <div class="flex-between mb-1">
                        <h4>${r.title}</h4>
                        <span class="badge badge-blue">${r.type}</span>
                    </div>
                    <p>${r.detail}</p>
                </div>
            `).join('')}
        `;
    });
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\kings\vision-double\resources\views/analytics/search.blade.php ENDPATH**/ ?>