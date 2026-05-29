<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Task Overview Matrix</h1>
        <p class="text-sm text-slate-500">Monitor workflow distribution diagnostics across team members.</p>
    </div>
    <div>
        <a href="/tasks/create" class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition dynamic-shadow">
            + Assign New Directive
        </a>
    </div>
</div>

<div class="bg-white p-4 rounded-xl border border-slate-200 mb-6 flex items-center justify-between">
    <form method="get" action="/tasks" class="w-full max-w-md flex gap-2">
        <input type="text" name="search" value="<?= esc($search) ?>" placeholder="Search system resources..." class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 transition">
        <button type="submit" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium text-sm px-4 py-2 rounded-lg transition">Filter Matrix</button>
    </form>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                <th class="px-6 py-4">Task Specification</th>
                <th class="px-6 py-4">Resource Node</th>
                <th class="px-6 py-4">Lifecycle Status</th>
                <th class="px-6 py-4">Documentation File</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm">
            <?php if (!empty($tasks) && is_array($tasks)): ?>
                <?php foreach ($tasks as $task): ?>
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-6 py-4.5">
                            <div class="font-semibold text-slate-900"><?= esc($task['title'], 'html') ?></div>
                            <div class="text-xs text-slate-500 mt-0.5"><?= esc($task['description'], 'html') ?></div>
                        </td>
                        <td class="px-6 py-4.5 text-slate-600 font-mono text-xs">
                            <?= esc($task['assignee_email'], 'html') ?>
                        </td>
                        <td class="px-6 py-4.5">
                            <span class="px-2.5 py-1 text-xs font-medium bg-amber-50 text-amber-700 rounded-full border border-amber-200">Processing</span>
                        </td>
                        <td class="px-6 py-4.5 text-slate-500 text-xs">
                            <?php if (!empty($task['attachment'])): ?>
                                <span class="text-emerald-600 font-medium inline-flex items-center">
                                    💾 Secure Attachment Loaded
                                </span>
                            <?php else: ?>
                                <span class="text-slate-400 font-light">None Provided</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-slate-400 font-light">No records matched specified matrix criteria.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <div class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
        <div class="text-xs text-slate-500">Active System Monitor Allocation System</div>
        <div><?= $pager->links('default', 'default_full') ?></div>
    </div>
</div>

<?= $this->endSection() ?>