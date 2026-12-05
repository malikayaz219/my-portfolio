<style>
    /* Vuexy-inspired look: purple primary, light sidebar, floating navbar, soft cards */
    :root{--vx:#7367F0;--vx-soft:#ece9fd;--vx-tx:#5d596c;--vx-hd:#444050;--vx-mu:#a5a3ae}
    .fi-body{background:#f8f7fa;color:var(--vx-tx)}
    .fi-sidebar{background:#fff!important;border:0!important;box-shadow:0 0 15px rgba(75,70,92,.1)!important}
    .fi-sidebar-header{background:#fff!important;box-shadow:none!important}
    .fi-sidebar .fi-global-search,.fi-sidebar .fi-sidebar-header+*:has(.fi-global-search-field){display:none!important}
    .fi-sidebar-group-label{font-size:.72rem!important;letter-spacing:.06em;text-transform:uppercase;color:var(--vx-mu)!important}
    .fi-sidebar-item-btn{border-radius:.375rem!important;color:var(--vx-tx)!important;padding-block:.62rem!important}
    .fi-sidebar-item-btn:hover{background:#f1f0f2!important}
    .fi-sidebar-item.fi-active>.fi-sidebar-item-btn{background:linear-gradient(72.47deg,#7367F0 22.16%,rgba(115,103,240,.7) 76.47%)!important;box-shadow:0 2px 6px rgba(115,103,240,.48)}
    .fi-sidebar-item.fi-active .fi-sidebar-item-label,.fi-sidebar-item.fi-active .fi-sidebar-item-icon{color:#fff!important}
    .fi-sidebar-item-label{font-weight:400}
    .fi-sidebar .fi-user-menu *,.fi-sidebar-footer *{color:var(--vx-tx)}
    .fi-sidebar-header{height:4.5rem!important;padding-inline:1.1rem!important;border-bottom:1px solid #eceaf1!important}
    .fi-sidebar-nav{padding:1rem .85rem!important}
    .fi-sidebar-nav-groups{gap:.35rem!important}
    .fi-sidebar-group-label{padding-top:.9rem}
    .fi-sidebar-item-btn{gap:.8rem!important}
    .fi-sidebar-item-icon{width:1.3rem!important;height:1.3rem!important;color:#8f8c9b!important}
    .fi-sidebar-item.fi-active .fi-sidebar-item-icon{color:#fff!important}
    .fi-sidebar-item-btn:hover .fi-sidebar-item-label{color:var(--vx)}
    .fi-sidebar-item-badge,.fi-sidebar-item .fi-badge{background:#ea5455!important;color:#fff!important;border-radius:50%!important;min-width:1.35rem;height:1.35rem;padding:0!important;justify-content:center}
    .fi-sidebar-footer,.fi-sidebar-footer-ctn{border-top:1px solid #eceaf1;padding:.75rem .85rem}
    .fi-sidebar-footer .fi-user-menu-trigger,.fi-sidebar .fi-user-menu-trigger{border-radius:.5rem;padding:.55rem .6rem;background:#f8f7fa}
    /* floating navbar */
    .vx-navbar{display:flex;align-items:center;justify-content:space-between;gap:1rem;background:#fff;border-radius:.375rem;padding:.65rem 1.25rem;margin-top:.5rem;margin-bottom:1.5rem;box-shadow:0 3px 8px rgba(75,70,92,.1)}
    .vx-search{flex:1;max-width:30rem}
    .vx-search .fi-global-search-field{width:100%}
    .vx-search input{border:0!important;box-shadow:none!important;background:transparent!important}
    .vx-search input::placeholder{color:var(--vx-mu)}
    .vx-actions{display:flex;align-items:center;gap:1.1rem;font-size:.875rem;color:var(--vx-tx)}
    .vx-site{font-weight:500;color:var(--vx)}.vx-site:hover{text-decoration:underline}
    .vx-bell{position:relative;display:inline-flex;color:var(--vx-tx)}
    .vx-bell i{position:absolute;top:-1px;right:0;width:9px;height:9px;border-radius:50%;background:#ea5455;border:2px solid #fff}
    .vx-avatar{width:40px;height:40px;border-radius:50%;background:#fff;border:2px solid var(--vx-soft);display:flex;align-items:center;justify-content:center;position:relative}.vx-avatar img{width:26px;height:auto}
    .vx-avatar::after{content:"";position:absolute;right:0;bottom:0;width:10px;height:10px;border-radius:50%;background:#28c76f;border:2px solid #fff}
    @media(max-width:640px){.vx-site{display:none}}
    /* hero card */
    .vx-hero{position:relative;overflow:hidden;border-radius:.375rem;padding:1.75rem 2rem;background:linear-gradient(135deg,#7367F0 0%,#6a5cf0 55%,#8c82ff 100%);color:#fff;box-shadow:0 4px 18px rgba(115,103,240,.4);display:flex;justify-content:space-between;align-items:center;min-height:15.5rem}
    .vx-hero h2{font-size:1.4rem;font-weight:500}
    .vx-hero p{margin-top:.25rem;opacity:.85;font-size:.9rem}
    .vx-hero-stats{margin-top:1.75rem;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.9rem 1.6rem}
    .vx-hero-stats div{display:flex;align-items:center;gap:.6rem}
    .vx-hero-stats b{background:rgba(255,255,255,.2);border-radius:.375rem;padding:.3rem .65rem;font-weight:500;min-width:2.6rem;text-align:center}
    .vx-hero-stats span{font-size:.9rem;opacity:.95}
    .vx-hero-art{width:210px;height:210px;flex:none;margin-right:1rem}
    @media(max-width:768px){.vx-hero-art{display:none}}
    /* cards */
    .fi-section,.fi-wi-stats-overview-stat,.fi-ta-ctn,.fi-wi-chart{border-radius:.375rem!important;box-shadow:0 .125rem .5rem rgba(75,70,92,.12)!important;border:0!important;--tw-ring-shadow:0 0 #0000!important;background:#fff}
    .fi-wi-stats-overview-stat{transition:transform .15s}.fi-wi-stats-overview-stat:hover{transform:translateY(-2px)}
    .fi-header-heading{font-weight:500;color:var(--vx-hd)}
    .fi-section-header-heading,.fi-ta-header-heading,.fi-wi-chart-header-heading{font-weight:500;color:var(--vx-hd)}
    /* tables */
    .fi-ta-header-cell{text-transform:uppercase;letter-spacing:.05em;font-size:.78rem!important;color:var(--vx-hd)}
    .fi-ta-header-cell-label{font-weight:500!important}
    .fi-ta-row:hover{background:#faf9fc}
    .fi-badge{border-radius:.25rem!important;font-weight:500}
    /* buttons */
    .fi-btn.fi-color-primary:not(.fi-outlined){box-shadow:0 .125rem .25rem rgba(115,103,240,.4)}
    .fi-btn{border-radius:.375rem!important}
    .dark .fi-body{background:#25293c}.dark .fi-sidebar,.dark .fi-sidebar-header,.dark .vx-navbar,.dark .fi-section,.dark .fi-ta-ctn,.dark .fi-wi-stats-overview-stat,.dark .fi-wi-chart{background:#2f3349!important}
    .dark .vx-navbar,.dark .vx-actions,.dark .vx-bell,.dark .fi-sidebar-item-btn,.dark .fi-sidebar .fi-user-menu *{color:#cfd3ec!important}
    .dark .fi-header-heading,.dark .fi-ta-header-cell{color:#fff}
</style>
<style>
    /* Datatable look (Vuexy-style): header strip, entry count, tinted icon actions */
    .fi-ta-header-ctn{padding:1.1rem 1.5rem!important;border-bottom:1px solid #eceaf1}
    .fi-ta-header-toolbar{padding:1rem 1.5rem!important;border-bottom:1px solid #eceaf1}
    .fi-ta-table thead tr{background:#fff!important;border-bottom:1px solid #eceaf1}
    .fi-ta-header-cell{padding-block:1rem!important;border-bottom:1px solid #eceaf1}
    .fi-ta-cell{padding-block:.35rem}
    .fi-ta-text-item-description{color:var(--vx-mu)!important;font-size:.8rem!important}
    .fi-ta-record-checkbox,.fi-ta-page-checkbox{accent-color:var(--vx)}
    .fi-ta-actions .fi-icon-btn{border-radius:.375rem;color:var(--vx-mu)}
    .fi-ta-actions .fi-icon-btn:hover{background:var(--vx-soft);color:var(--vx)}
    .fi-ta-actions .fi-color-danger:hover{background:#fdeaea;color:#ea5455}
    .fi-ta-ctn .fi-pagination-item-btn.fi-active{background:var(--vx)!important;color:#fff!important;box-shadow:0 2px 4px rgba(115,103,240,.4)}
    .fi-ta-search-field input,.fi-input-wrp{border-radius:.375rem}
    .fi-badge.fi-color-success{background:#e1f8ea;color:#28c76f}.fi-badge.fi-color-warning{background:#fff1e3;color:#ff9f43}.fi-badge.fi-color-danger{background:#fce5e6;color:#ea5455}.fi-badge.fi-color-gray{background:#efeff0;color:#7d7b8a}
</style>
