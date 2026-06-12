{{-- resources/views/layouts/partials/sidebar.blade.php --}}
@php
$colorMap = [
    'blue'    => ['bg' => '#eff6ff', 'text' => '#2563eb'],
    'emerald' => ['bg' => '#ecfdf5', 'text' => '#059669'],
    'sky'     => ['bg' => '#f0f9ff', 'text' => '#0284c7'],
    'amber'   => ['bg' => '#fffbeb', 'text' => '#d97706'],
    'orange'  => ['bg' => '#fff7ed', 'text' => '#ea580c'],
    'rose'    => ['bg' => '#fff1f2', 'text' => '#e11d48'],
    'indigo'  => ['bg' => '#eef2ff', 'text' => '#4f46e5'],
    'teal'    => ['bg' => '#f0fdfa', 'text' => '#0d9488'],
    'violet'  => ['bg' => '#f5f3ff', 'text' => '#7c3aed'],
];

$user = auth()->user();

$dashboardLabel = match($user->role ?? 'admin') {
    'cashier'    => 'Point de Vente',
    'accountant' => 'Comptabilité',
    'seller'     => 'Ventes',
    default      => 'Tableau de bord',
};

$navPrincipal = [
    [
        'module' => 'dashboard',
        'label'  => $dashboardLabel,
        'route'  => $user->getDashboardRoute(),
        'active' => request()->routeIs('dashboard') || request()->routeIs('accounting.dashboard'),
        'color'  => 'blue',
        'icon'   => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
    ],
];

$navStock = [];
if ($user->canAccessModule('products')) {
    $navStock[] = ['module'=>'products','label'=>'Produits','route'=>'products.index','active'=>request()->routeIs('products.*'),'color'=>'sky','icon'=>'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'];
}
if ($user->isAdmin() || $user->isStockManager()) {
    $navStock[] = ['module'=>'categories','label'=>'Catégories','route'=>'categories.index','active'=>request()->routeIs('categories.*'),'color'=>'violet','icon'=>'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'];
}
if ($user->canCreateTransfer() || $user->canApproveTransfer() || $user->canReceiveTransfer()) {
    $navStock[] = ['module'=>'transfers','label'=>'Transferts','route'=>'stock.transfers.index','active'=>request()->routeIs('stock.transfers.*'),'color'=>'indigo','icon'=>'M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4'];
}
if ($user->canCreateTransfer() || $user->isCashier() || $user->isAdmin() || $user->isStockManager()) {
    $navStock[] = ['module'=>'transfer-requests','label'=>'Demandes','route'=>'stock.transfer-requests.index','active'=>request()->routeIs('stock.transfer-requests.*'),'color'=>'amber','icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'];
}

$navCommercial = [];
if ($user->isSeller() || $user->isCashier()) {
    $navCommercial[] = ['module'=>'sales','label'=>'Ventes','route'=>'sales.index','active'=>request()->routeIs('sales.*'),'color'=>'emerald','icon'=>'M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z'];
}
if ($user->isAdmin() || $user->isStockManager()) {
    $navCommercial[] = ['module'=>'magasins','label'=>'Magasins','route'=>'magasins.index','active'=>request()->routeIs('magasins.*'),'color'=>'rose','icon'=>'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'];
}
$navCommercial[] = ['module'=>'clients','label'=>'Clients','route'=>'clients.index','active'=>request()->routeIs('clients.*'),'color'=>'amber','icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'];
if ($user->isAdmin() || $user->isStockManager() || $user->isAccountant()) {
    $navCommercial[] = ['module'=>'fournisseurs','label'=>'Fournisseurs','route'=>'fournisseurs.index','active'=>request()->routeIs('fournisseurs.*'),'color'=>'orange','icon'=>'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'];
}

$navFinance = [];
if ($user->isAdmin() || $user->isAccountant()) {
    $navFinance[] = ['module'=>'accounting','label'=>'Comptabilité','route'=>'accounting.dashboard','active'=>request()->routeIs('accounting.dashboard'),'color'=>'emerald','icon'=>'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'];
    $navFinance[] = ['module'=>'accounting','label'=>'Journal','route'=>'accounting.journal.index','active'=>request()->routeIs('accounting.journal.*'),'color'=>'indigo','icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'];
    $navFinance[] = ['module'=>'reports','label'=>'Rapports','route'=>'accounting.reports.balance','active'=>request()->routeIs('accounting.reports.*'),'color'=>'teal','icon'=>'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'];
}

// ✅ NOUVEAU : Recouvrement (Admin/Comptable/Caissier) — SANS 'module' pour éviter canAccessModule()
if ($user->isAdmin() || $user->isAccountant() || $user->isCashier()) {
    $navFinance[] = [
        // 'module' => 'recouvrement',  ← ✅ SUPPRIMÉ pour contourner canAccessModule()
        'label'  => 'Recouvrement',
        'route'  => 'recouvrement.index',
        'active' => request()->routeIs('recouvrement.*'),
        'color'  => 'amber',
        'icon'   => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'
    ];
}

if ($user->isCashier() || $user->isAccountant() || $user->isAdmin()) {
    $navFinance[] = ['module'=>'expenses','label'=>'Dépenses','route'=>'expenses.index','active'=>request()->routeIs('expenses.*'),'color'=>'rose','icon'=>'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'];
}

$navAdmin = [];
if ($user->isAdmin()) {
    $navAdmin[] = ['label'=>'Utilisateurs','route'=>'users.index','active'=>request()->routeIs('users.*'),'color'=>'indigo','icon'=>'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'];
}
if ($user->isAdmin() || $user->isAccountant() || $user->isStockManager()) {
    $navAdmin[] = ['label'=>'Audit Logs','route'=>'admin.audit.index','active'=>request()->routeIs('admin.audit.*'),'color'=>'rose','icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'];
}

$allMenus = array_merge($navPrincipal, $navStock, $navCommercial, $navFinance, $navAdmin);
@endphp

<style>
/* ══ SIDEBAR SECTIONS TOGGLE ══ */
.section-content {
    overflow: hidden;
    max-height: 600px;
    transition: max-height 0.28s ease;
}
.section-content.closed {
    max-height: 0 !important;
}

.section-chevron {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
    transition: transform 0.25s ease;
    color: #9ca3af;
}
.section-chevron.rotated {
    transform: rotate(-90deg);
}
</style>

{{-- ══ SIDEBAR EXPANDED ══ --}}
<aside id="sidebar-expanded"
    style="position:fixed;top:0;left:0;z-index:50;height:100vh;width:14rem;background:white;border-right:1px solid #e5e7eb;box-shadow:0 1px 3px rgba(0,0,0,0.1);display:flex;flex-direction:column;transition:transform 0.3s;">

    {{-- Header --}}
    <div style="height:4rem;display:flex;align-items:center;padding:0 0.75rem;border-bottom:1px solid #f3f4f6;flex-shrink:0;background:linear-gradient(to right,white,#fafafa);">
        <a href="{{ route($user->getDashboardRoute()) }}" style="display:flex;align-items:center;gap:0.5rem;flex:1;min-width:0;text-decoration:none;">
            <span style="font-size:0.9rem;font-weight:700;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">Gestion Com</span>
        </a>
        <button onclick="collapseSidebar()" title="Réduire"
            style="width:28px;height:28px;display:flex;align-items:center;justify-content:center;border-radius:8px;border:none;background:transparent;cursor:pointer;color:#9ca3af;flex-shrink:0;"
            onmouseenter="this.style.background='#eff6ff';this.style.color='#2563eb'"
            onmouseleave="this.style.background='transparent';this.style.color='#9ca3af'">
            <svg style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
    </div>

    {{-- Navigation --}}
    <nav style="flex:1;overflow-y:auto;overflow-x:hidden;padding:0.75rem;display:flex;flex-direction:column;gap:0.25rem;">

        @php
        $sections = [
            ['id' => 'principal',  'label' => 'Principal',           'items' => $navPrincipal,  'hasModule' => true],
            ['id' => 'stock',      'label' => 'Gestion de Stock',    'items' => $navStock,      'hasModule' => true],
            ['id' => 'commercial', 'label' => 'Gestion Commerciale', 'items' => $navCommercial, 'hasModule' => true],
            ['id' => 'finance',    'label' => 'Compta & Rapports',   'items' => $navFinance,    'hasModule' => true],
            ['id' => 'admin',      'label' => 'Administration',      'items' => $navAdmin,      'hasModule' => false],
        ];
        @endphp

        @foreach($sections as $section)
            @if(count($section['items']) > 0)
            <div style="margin-bottom:0.25rem;">

                {{-- Section Header Button --}}
                <button onclick="toggleSection('{{ $section['id'] }}')"
                    style="width:100%;display:flex;align-items:center;gap:0.5rem;padding:0.4rem 0.75rem;border-radius:0.5rem;background:transparent;border:none;cursor:pointer;"
                    onmouseenter="this.style.background='#f9fafb'" onmouseleave="this.style.background='transparent'">
                    <svg id="chevron-{{ $section['id'] }}" class="section-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                    <span style="flex:1;text-align:left;font-size:0.68rem;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:0.06em;">{{ $section['label'] }}</span>
                </button>

                {{-- Section Content --}}
                <div id="section-{{ $section['id'] }}" class="section-content">
                    @foreach($section['items'] as $item)
                        @php
                            // ✅ CORRECTION : Ne vérifie canAccessModule QUE si l'item a une clé 'module'
                            $canAccess = ($section['hasModule'] && isset($item['module']))
                                ? auth()->user()->canAccessModule($item['module'])
                                : true;
                            $c = $colorMap[$item['color'] ?? 'blue'];
                        @endphp
                        @if($canAccess)
                        <a href="{{ route($item['route']) }}"
                           style="display:flex;align-items:center;gap:0.75rem;padding:0.6rem 0.75rem 0.6rem 2.25rem;font-size:0.875rem;font-weight:500;text-decoration:none;border-radius:0.5rem;margin-bottom:1px;transition:background 0.12s;{{ ($item['active'] ?? false) ? 'background:'.$c['bg'].';color:'.$c['text'].';font-weight:600;' : 'color:#4b5563;' }}"
                           onmouseenter="if(!{{ ($item['active'] ?? false) ? 'true' : 'false' }}) this.style.background='#f3f4f6'"
                           onmouseleave="if(!{{ ($item['active'] ?? false) ? 'true' : 'false' }}) this.style.background='transparent'">
                            <svg style="width:17px;height:17px;flex-shrink:0;color:{{ ($item['active'] ?? false) ? $c['text'] : '#9ca3af' }};" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                            </svg>
                            <span>{{ $item['label'] }}</span>
                        </a>
                        @endif
                    @endforeach
                </div>
            </div>
            @endif
        @endforeach

    </nav>

    {{-- Footer --}}
    <div style="border-top:1px solid #f3f4f6;padding:1rem;flex-shrink:0;background:linear-gradient(to bottom,white,#fafafa);">
        <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:0.75rem;">
            <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#2563eb,#1d4ed8);display:flex;align-items:center;justify-content:center;color:white;font-size:0.875rem;font-weight:700;flex-shrink:0;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div style="min-width:0;">
                <p style="font-size:0.875rem;font-weight:500;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin:0;">{{ $user->name }}</p>
                <p style="font-size:0.75rem;color:#6b7280;margin:0;text-transform:capitalize;">{{ str_replace('_', ' ', $user->role) }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                style="width:100%;display:flex;align-items:center;gap:0.75rem;padding:0.75rem;font-size:0.875rem;color:#f87171;border:none;background:transparent;border-radius:0.75rem;cursor:pointer;transition:all 0.15s;text-align:left;"
                onmouseenter="this.style.background='#fff1f2';this.style.color='#dc2626'"
                onmouseleave="this.style.background='transparent';this.style.color='#f87171'">
                <svg style="width:20px;height:20px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span>Déconnexion</span>
            </button>
        </form>
    </div>
</aside>

{{-- ══ SIDEBAR COLLAPSED ══ --}}
<aside id="sidebar-collapsed"
    style="position:fixed;top:0;left:0;z-index:50;height:100vh;width:4rem;background:white;border-right:1px solid #e5e7eb;box-shadow:0 1px 3px rgba(0,0,0,0.1);display:none;flex-direction:column;align-items:center;">

    <div style="height:4rem;width:100%;display:flex;align-items:center;justify-content:center;border-bottom:1px solid #f3f4f6;flex-shrink:0;">
        <button onclick="expandSidebar()" title="Agrandir"
            style="width:32px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:8px;border:none;background:transparent;cursor:pointer;color:#9ca3af;"
            onmouseenter="this.style.background='#eff6ff';this.style.color='#2563eb'"
            onmouseleave="this.style.background='transparent';this.style.color='#9ca3af'">
            <svg style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>

    <nav style="flex:1;overflow-y:auto;overflow-x:hidden;width:100%;padding:12px 0;display:flex;flex-direction:column;align-items:center;gap:4px;">
        @foreach($allMenus as $item)
            @php
                $canAccess = isset($item['module'])
                    ? auth()->user()->canAccessModule($item['module'])
                    : true;
                $c = $colorMap[$item['color'] ?? 'blue'];
            @endphp
            @if($canAccess)
            <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}"
               style="position:relative;width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;text-decoration:none;color:{{ ($item['active'] ?? false) ? $c['text'] : '#374151' }};{{ ($item['active'] ?? false) ? 'background:'.$c['bg'].';' : '' }}"
               onmouseenter="this.querySelector('.sb-tooltip').style.opacity='1'; this.style.background='{{ ($item['active'] ?? false) ? $c['bg'] : '#f3f4f6' }}'"
               onmouseleave="this.querySelector('.sb-tooltip').style.opacity='0'; this.style.background='{{ ($item['active'] ?? false) ? $c['bg'] : 'transparent' }}'">
                <svg style="width:20px;height:20px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                </svg>
                <span class="sb-tooltip" style="position:absolute;left:calc(100% + 12px);top:50%;transform:translateY(-50%);background:#111827;color:white;padding:4px 10px;border-radius:6px;font-size:12px;font-weight:500;white-space:nowrap;opacity:0;pointer-events:none;transition:opacity 0.15s;z-index:999;">
                    {{ $item['label'] }}
                </span>
            </a>
            @endif
        @endforeach
    </nav>

    <div style="border-top:1px solid #f3f4f6;padding:12px 0;width:100%;display:flex;flex-direction:column;align-items:center;gap:8px;flex-shrink:0;">
        <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#2563eb,#1d4ed8);display:flex;align-items:center;justify-content:center;color:white;font-size:12px;font-weight:700;">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" title="Déconnexion"
                style="position:relative;width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;border:none;background:transparent;cursor:pointer;color:#f87171;"
                onmouseenter="this.style.background='#fff1f2';this.style.color='#dc2626'"
                onmouseleave="this.style.background='transparent';this.style.color='#f87171'">
                <svg style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
            </button>
        </form>
    </div>
</aside>

{{-- Overlay Mobile --}}
<div id="sidebar-overlay" style="display:none;position:fixed;inset:0;background:rgba(17,24,39,0.5);z-index:40;" onclick="toggleSidebar()"></div>

<script>
(function () {
    const sExp    = document.getElementById('sidebar-expanded');
    const sCol    = document.getElementById('sidebar-collapsed');
    const overlay = document.getElementById('sidebar-overlay');
    const body    = document.body;
    const isDesk  = () => window.innerWidth >= 1024;

    function setSidebarState(collapsed) {
        if (collapsed) {
            body.classList.remove('sidebar-expanded');
            body.classList.add('sidebar-collapsed');
            sExp.style.display = 'none';
            sCol.style.display = 'flex';
            localStorage.setItem('sidebar-collapsed', 'true');
        } else {
            body.classList.remove('sidebar-collapsed');
            body.classList.add('sidebar-expanded');
            sExp.style.display = 'flex';
            sCol.style.display = 'none';
            localStorage.setItem('sidebar-collapsed', 'false');
        }
    }

    // Init desktop
    if (isDesk()) {
        if (localStorage.getItem('sidebar-collapsed') === 'true') {
            setSidebarState(true);
        } else {
            setSidebarState(false);
        }
    } else {
        // Mobile: sidebar cache par defaut
        sExp.style.display = 'flex';
        sExp.style.transform = 'translateX(-100%)';
        sCol.style.display = 'none';
        body.classList.remove('sidebar-expanded', 'sidebar-collapsed');
    }

    window.collapseSidebar = function() {
        if (isDesk()) setSidebarState(true);
    };

    window.expandSidebar = function() {
        if (isDesk()) setSidebarState(false);
    };

    window.toggleSidebar = function () {
        if (isDesk()) return;
        const isClosed = sExp.style.transform === 'translateX(-100%)';
        if (isClosed) {
            sExp.style.transform = 'translateX(0)';
            overlay.style.display = 'block';
            body.style.overflow = 'hidden';
        } else {
            sExp.style.transform = 'translateX(-100%)';
            overlay.style.display = 'none';
            body.style.overflow = '';
        }
    };

    // TOGGLE SECTION
    window.toggleSection = function(sectionId) {
        var content  = document.getElementById('section-' + sectionId);
        var chevron  = document.getElementById('chevron-' + sectionId);
        if (!content) return;

        var isClosed = content.classList.contains('closed');

        if (isClosed) {
            content.classList.remove('closed');
            if (chevron) chevron.classList.remove('rotated');
            localStorage.setItem('section-' + sectionId, 'open');
        } else {
            content.classList.add('closed');
            if (chevron) chevron.classList.add('rotated');
            localStorage.setItem('section-' + sectionId, 'closed');
        }
    };

    // Restaurer l'etat des sections au chargement
    document.addEventListener('DOMContentLoaded', function () {
        ['principal', 'stock', 'commercial', 'finance', 'admin'].forEach(function (id) {
            var content = document.getElementById('section-' + id);
            var chevron = document.getElementById('chevron-' + id);
            var state   = localStorage.getItem('section-' + id);

            if (!content) return;

            if (state === 'closed') {
                content.style.transition = 'none';
                content.classList.add('closed');
                if (chevron) chevron.classList.add('rotated');
                setTimeout(function () {
                    content.style.transition = '';
                }, 50);
            }
        });
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !isDesk()) {
            sExp.style.transform = 'translateX(-100%)';
            overlay.style.display = 'none';
            body.style.overflow = '';
        }
    });

    window.addEventListener('resize', function () {
        if (isDesk()) {
            overlay.style.display = 'none';
            body.style.overflow = '';
            if (localStorage.getItem('sidebar-collapsed') === 'true') {
                setSidebarState(true);
            } else {
                setSidebarState(false);
            }
        } else {
            sExp.style.transform = 'translateX(-100%)';
            overlay.style.display = 'none';
            body.classList.remove('sidebar-expanded', 'sidebar-collapsed');
        }
    });
})();
</script>