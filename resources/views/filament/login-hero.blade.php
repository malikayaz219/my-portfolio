<style>
    .fi-simple-layout{flex-direction:row!important;align-items:stretch!important;min-height:100vh!important;height:auto!important;background:#fff}
    .login-hero{display:none;min-height:100vh;position:relative;overflow:hidden;flex:1;padding:56px;color:#fff;background:linear-gradient(135deg,#011e4d 0%,#075985 60%,#0284c7 100%);flex-direction:column;justify-content:space-between}
    .login-hero::before,.login-hero::after{content:"";position:absolute;border-radius:50%;background:rgba(255,255,255,.07)}
    .login-hero::before{width:480px;height:480px;top:-160px;right:-140px}
    .login-hero::after{width:360px;height:360px;bottom:-140px;left:-100px}
    .login-hero>*{position:relative;z-index:1}
    .login-hero h2{font-size:2.25rem;line-height:1.2;font-weight:700;max-width:30rem}
    .login-hero p{margin-top:1rem;color:rgba(255,255,255,.75);max-width:28rem}
    .login-hero ul{margin-top:2rem;display:grid;gap:.75rem;list-style:none;padding:0}
    .login-hero li{display:flex;gap:.75rem;align-items:center;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.15);border-radius:.75rem;padding:.85rem 1.1rem;max-width:26rem;backdrop-filter:blur(6px)}
    .login-hero li span{font-size:1.25rem}
    .fi-simple-main-ctn{flex:none!important;width:100%!important;background:#fff}
    .fi-simple-main{box-shadow:none!important;--tw-ring-shadow:0 0 #0000!important;background:transparent!important;border:0!important;max-width:28rem!important;padding-inline:1.5rem!important}
    @media(min-width:1024px){.login-hero{display:flex}.fi-simple-main-ctn{width:560px!important}}
    @media(prefers-color-scheme:dark){.fi-simple-layout,.fi-simple-main-ctn{background:#0b1220}}
    .dark .fi-simple-layout,.dark .fi-simple-main-ctn{background:#0b1220}
</style>
<aside class="login-hero" aria-hidden="true">
    <div style="font-weight:700;font-size:1.25rem;letter-spacing:.01em">{{ config('portfolio.name') }}</div>
    <div>
        <h2>Manage your projects, services and messages in one place.</h2>
        <p>Update your portfolio, reply to enquiries and keep the site fresh, without touching code.</p>
        <ul>
            <li><span>🗂️</span> Projects &amp; screenshots</li>
            <li><span>🛠️</span> Services, FAQs &amp; testimonials</li>
            <li><span>✉️</span> Contact messages inbox</li>
        </ul>
    </div>
    <div style="font-size:.8rem;color:rgba(255,255,255,.6)">&copy; {{ date('Y') }} {{ config('portfolio.name') }}</div>
</aside>
