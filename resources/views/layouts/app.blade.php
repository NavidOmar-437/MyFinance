<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MyFinance')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--purple:#7C3AED;--deep:#5B21B6;--bg:#100B1D;--surface:#1A1428}
        *{box-sizing:border-box} body{margin:0;font-family:Inter,sans-serif;background:radial-gradient(circle at 80% 0%,rgba(124,58,237,.18),transparent 28%),#100B1D;color:#F8FAFC}
        .glass{background:linear-gradient(135deg,rgba(255,255,255,.09),rgba(255,255,255,.025));border:1px solid rgba(255,255,255,.09);backdrop-filter:blur(18px);box-shadow:0 18px 50px rgba(0,0,0,.18)}
        .sidebar{position:fixed;inset:0 auto 0 0;width:248px;height:100vh;height:100dvh;padding:24px 16px;border-right:1px solid rgba(255,255,255,.07);background:rgba(16,11,29,.94);backdrop-filter:blur(24px);z-index:70;transform:translateX(-100%);transition:transform .28s ease;box-shadow:24px 0 60px rgba(0,0,0,.32);overflow-y:auto;overscroll-behavior:contain;scrollbar-width:thin;scrollbar-color:rgba(167,139,250,.4) transparent}
        .sidebar::-webkit-scrollbar{width:6px}.sidebar::-webkit-scrollbar-thumb{background:rgba(167,139,250,.4);border-radius:8px}
        .sidebar.open{transform:translateX(0)}
        body.sidebar-open{overflow:hidden}
        .sidebar-overlay{position:fixed;inset:0;background:rgba(5,3,12,.58);z-index:65;opacity:0;pointer-events:none;transition:opacity .28s ease}
        .sidebar-overlay.show{opacity:1;pointer-events:auto}
        .main{margin-left:0;min-height:100vh;padding:76px 34px 90px}
        .sidebar-toggle{position:fixed;left:18px;top:18px;z-index:60;width:42px;height:42px;border:1px solid rgba(255,255,255,.1);border-radius:12px;background:rgba(26,20,40,.92);color:white;display:flex;align-items:center;justify-content:center;box-shadow:0 10px 30px rgba(0,0,0,.22)}
        .sidebar-toggle.shifted{left:266px}
        .page-header{padding-left:0}
        .brand{font-family:"Plus Jakarta Sans",sans-serif;font-size:21px;font-weight:800}.brand span{color:#A78BFA}
        .nav-link{display:flex;align-items:center;gap:12px;padding:11px 12px;margin:3px 0;border-radius:12px;color:#A9A5B5;text-decoration:none;font-size:14px}
        .nav-link:hover,.nav-link.active{background:linear-gradient(90deg,rgba(124,58,237,.24),rgba(124,58,237,.06));color:white}
        .nav-section{margin-top:18px;margin-bottom:6px;padding:0 12px;color:#625D70;font-size:10px;font-weight:800;letter-spacing:.12em}
        .card{border-radius:20px;padding:20px}.stat-value{font-family:"Plus Jakarta Sans",sans-serif;font-size:26px;font-weight:800}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;border:0;border-radius:12px;padding:10px 14px;font-weight:700;text-decoration:none;cursor:pointer}
        .btn-primary{background:linear-gradient(135deg,#7C3AED,#5B21B6);color:white}.btn-ghost{background:rgba(255,255,255,.07);color:#EDE9FE}
        .input,.select{width:100%;border:1px solid rgba(255,255,255,.09);border-radius:12px;background:#171225;color:white;padding:11px 12px;outline:none}
        .input:focus,.select:focus{border-color:#7C3AED;box-shadow:0 0 0 3px rgba(124,58,237,.15)}
        .crud-form{display:grid;width:100%;max-width:720px;margin-inline:auto;gap:16px;min-width:0}.crud-form>div>label{display:block;color:#D1D5DB}.crud-form .input,.crud-form .select{min-height:44px}.crud-form textarea.input{min-height:96px}.crud-form>.btn,.crud-form>button{min-height:44px}
        .crud-edit{min-width:0}.crud-edit>summary{cursor:pointer;color:#A78BFA;font-size:14px}.crud-edit[open]{flex:1 1 100%}
        .crud-filter{display:flex;flex-wrap:wrap;align-items:center;gap:12px}.crud-filter>.input{flex:1 1 240px;min-width:0}.crud-filter>.select{flex:0 1 180px}
        .crud-inline-form{display:grid;width:100%;max-width:640px;margin-inline:auto;align-items:end;gap:10px;min-width:0}.crud-inline-form>.input,.crud-inline-form>.select{min-width:0}.crud-layout{align-items:start;min-width:0}
        .table-wrap{overflow-x:auto;min-width:0;border-radius:14px}.table{width:100%;border-collapse:collapse}.table th{text-align:left;color:#A9A5B5;background:rgba(255,255,255,.025);font-size:11px;text-transform:uppercase;letter-spacing:.04em;padding:13px 12px;white-space:nowrap}.table td{padding:14px 12px;border-top:1px solid rgba(255,255,255,.06);font-size:14px}.table tbody tr:hover td{background:rgba(255,255,255,.025)}
        .toast{position:fixed;right:24px;top:24px;z-index:60}.mobile-nav{display:none}
        @media(max-width:900px){.main{margin-left:0;padding:76px 16px 94px}.sidebar-toggle.shifted{left:18px}.mobile-nav{display:flex;position:fixed;bottom:12px;left:12px;right:12px;height:64px;border-radius:18px;z-index:50;justify-content:space-around;align-items:center}.mobile-nav a{color:#A9A5B5}.mobile-nav a.active{color:#A78BFA}}
    </style>
</head>
<body>
@auth
<button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar"><i data-lucide="panel-left" width="20"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<aside class="sidebar">
    <div class="flex items-center justify-between mb-8"><div class="brand"><span>◆</span> MyFinance</div><button type="button" class="text-gray-400" id="sidebarClose" aria-label="Close sidebar"><i data-lucide="x" width="18"></i></button></div>
    <div class="nav-section">OVERVIEW</div>
    <a class="nav-link {{ request()->routeIs('dashboard')?'active':'' }}" href="{{ route('dashboard') }}"><i data-lucide="layout-dashboard" width="18"></i>Dashboard</a>
    <a class="nav-link {{ request()->routeIs('analytics')?'active':'' }}" href="{{ route('analytics') }}"><i data-lucide="chart-no-axes-combined" width="18"></i>Analytics</a>
    <a class="nav-link {{ request()->routeIs('transactions.*')?'active':'' }}" href="{{ route('transactions.index') }}"><i data-lucide="arrow-left-right" width="18"></i>Transactions</a>
    <div class="nav-section">MONEY MANAGEMENT</div>
    <a class="nav-link {{ request()->routeIs('accounts.*')?'active':'' }}" href="{{ route('accounts.index') }}"><i data-lucide="wallet-cards" width="18"></i>Accounts</a>
    <a class="nav-link {{ request()->routeIs('categories.*')?'active':'' }}" href="{{ route('categories.index') }}"><i data-lucide="tags" width="18"></i>Categories</a>
    <a class="nav-link {{ request()->routeIs('budgets.*')?'active':'' }}" href="{{ route('budgets.index') }}"><i data-lucide="pie-chart" width="18"></i>Budgets</a>
    <a class="nav-link {{ request()->routeIs('saving-goals.*')?'active':'' }}" href="{{ route('saving-goals.index') }}"><i data-lucide="goal" width="18"></i>Saving Goals</a>
    <a class="nav-link {{ request()->routeIs('saving-streak')?'active':'' }}" href="{{ route('saving-streak') }}"><i data-lucide="flame" width="18"></i>Saving Streak</a>
    <a class="nav-link {{ request()->routeIs('subscriptions.*')?'active':'' }}" href="{{ route('subscriptions.index') }}"><i data-lucide="repeat-2" width="18"></i>Subscriptions</a>
    <a class="nav-link {{ request()->routeIs('debts-bills.*')?'active':'' }}" href="{{ route('debts-bills.index') }}"><i data-lucide="receipt-text" width="18"></i>Debts & Bills</a>
    <a class="nav-link {{ request()->routeIs('assets.*')?'active':'' }}" href="{{ route('assets.index') }}"><i data-lucide="landmark" width="18"></i>Assets & Net Worth</a>
    <div class="nav-section">SYSTEM</div>
    <a class="nav-link {{ request()->routeIs('notifications.*')?'active':'' }}" href="{{ route('notifications.index') }}"><i data-lucide="bell" width="18"></i>Notifications</a>
    <a class="nav-link {{ request()->routeIs('reports.*')?'active':'' }}" href="{{ route('reports.index') }}"><i data-lucide="file-chart-column" width="18"></i>Reports</a>
    <a class="nav-link {{ request()->routeIs('settings.*')?'active':'' }}" href="{{ route('settings.index') }}"><i data-lucide="settings" width="18"></i>Settings</a>
    <form method="POST" action="{{ route('logout') }}" class="mt-5">@csrf<button class="nav-link w-full border-0 bg-transparent cursor-pointer"><i data-lucide="log-out" width="18"></i>Logout</button></form>
</aside>
<nav class="mobile-nav glass">
    <a href="{{ route('dashboard') }}"><i data-lucide="layout-dashboard"></i></a>
    <a href="{{ route('transactions.index') }}"><i data-lucide="arrow-left-right"></i></a>
    <a href="{{ route('saving-goals.index') }}"><i data-lucide="goal"></i></a>
    <a href="{{ route('budgets.index') }}"><i data-lucide="pie-chart"></i></a>
</nav>
@endauth
<main class="@auth main @else min-h-screen @endauth">
@auth
    @if($errors->any())
        <div class="glass card border border-red-500/30 text-sm text-red-300 mb-5" role="alert">
            <ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
@endauth
@yield('content')
</main>
@if(session('success'))<div class="toast glass card" id="toast">{{ session('success') }}</div>@endif
<script>
lucide.createIcons();
document.querySelectorAll('[data-password-toggle]').forEach(button=>{
    const input=document.getElementById(button.getAttribute('aria-controls'));
    const showIcon=button.querySelector('.password-toggle-show');
    const hideIcon=button.querySelector('.password-toggle-hide');
    button.addEventListener('click',()=>{
        const showPassword=input.type==='password';
        input.type=showPassword?'text':'password';
        button.setAttribute('aria-pressed',String(showPassword));
        button.setAttribute('aria-label',showPassword?'Sembunyikan password':'Tampilkan password');
        showIcon.classList.toggle('hidden',showPassword);
        hideIcon.classList.toggle('hidden',!showPassword);
    });
});
const sidebar=document.querySelector('.sidebar');
const sidebarToggle=document.getElementById('sidebarToggle');
const sidebarOverlay=document.getElementById('sidebarOverlay');
const sidebarClose=document.getElementById('sidebarClose');
function toggleSidebar(open){
    sidebar?.classList.toggle('open',open);
    sidebarOverlay?.classList.toggle('show',open);
    sidebarToggle?.classList.toggle('shifted',open);
    document.body.classList.toggle('sidebar-open',open);
}
sidebarToggle?.addEventListener('click',()=>toggleSidebar(!sidebar.classList.contains('open')));
sidebarOverlay?.addEventListener('click',()=>toggleSidebar(false));
sidebarClose?.addEventListener('click',()=>toggleSidebar(false));
document.addEventListener('keydown',event=>{if(event.key==='Escape')toggleSidebar(false)});
document.querySelectorAll('.sidebar a').forEach(link=>link.addEventListener('click',()=>{if(window.innerWidth<901)toggleSidebar(false)}));
setTimeout(()=>document.getElementById('toast')?.remove(),3500);
</script>
@yield('scripts')
</body>
</html>
