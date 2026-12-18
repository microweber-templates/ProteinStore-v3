@extends('templates.base::layouts.master')

@section('head')
<style>
    body.ProteinStore .navigation-holder,
    body.ProteinStore #footer-layout,
    body.ProteinStore .mw-powered-by { display: none !important; }
    .ps { color: #111; background: #fff; font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif; }
    .ps a { color: inherit; text-decoration: none; }
    .ps-header { background: rgb(18, 18, 18); position: sticky; top: 0; z-index: 6; }
    .ps-top { min-height: 64px; display: flex; align-items: center; justify-content: flex-end; gap: 18px; padding: 8px 28px; color: #669933; }
    .ps-flag { width: 21px; height: 16px; display: block; }
    .ps-ico { width: 24px; height: 24px; display: block; fill: currentColor; }
    .ps-bag { width: 28px; height: 28px; }
    .ps-zero { display: inline-flex; align-items: center; justify-content: center; min-width: 28px; height: 26px; padding: 0 8px; border: 1px solid #669933; border-radius: 4px; background: #669933; color: #fff; font-size: 14px; line-height: 1; }
    .ps-tools { display: flex; align-items: center; gap: 14px; color: #669933; }
    .ps-bar { min-height: 60px; display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 8px 48px; position: relative; }
    .ps a.ps-word, .ps a.ps-footer-word { color: rgb(102, 153, 51); }
    .ps-word { font-size: 25px; font-weight: 700; white-space: nowrap; }
    .ps-nav { display: flex; gap: 8px; list-style: none; margin: 0; padding: 0; align-items: center; }
    .ps-nav a { color: rgb(102, 153, 51); font-size: 16px; padding: 8px 12px; display: block; }
    .ps-burger { display: none; width: 25px; height: 25px; padding: 0; border: 0; background: transparent; color: #669933; align-items: center; justify-content: center; }
    .ps-burger span, .ps-burger span:before, .ps-burger span:after { display: block; width: 22px; height: 2px; background: currentColor; position: relative; }
    .ps-burger span:before, .ps-burger span:after { content: ""; position: absolute; left: 0; }
    .ps-burger span:before { top: -7px; }
    .ps-burger span:after { top: 7px; }
    .ps-hero { position: relative; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #000 url("{{ template_asset('img/shop/header-girl.jpg') }}?v=2") center / cover no-repeat; color: #fff; overflow: hidden; }
    .ps-hero:before { content: ""; position: absolute; inset: 0; background: rgba(0, 0, 0, 0.376); }
    .ps-hero-copy { position: relative; z-index: 1; width: min(844px, calc(100% - 40px)); text-align: center; }
    .ps-hero h1 { margin: 0 0 18px; font-size: 64px; font-weight: 600; color: #fff; line-height: 1.15; }
    .ps-hero h1 span { font-size: 72px; font-weight: 600; color: #fff; }
    .ps-hero h1 .ps-dot { color: #669933; }
    .ps-sub { margin: 0; }
    .ps-sub span { font-size: 28px; color: #fff; }
    .ps-place { position: absolute; z-index: 1; left: max(20px, calc((100% - 844px) / 2)); bottom: 80px; margin: 0; color: #fff; font-size: 20px; display: flex; align-items: center; gap: 6px; }
    .ps-pin { width: 22px; height: 30px; fill: rgb(102, 153, 51); flex: 0 0 auto; }
    .ps-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; padding: 119px 78px 28px; }
    .ps-card { min-width: 0; }
    .ps-photo { position: relative; display: block; }
    .ps-photo img { width: 100%; height: auto; aspect-ratio: 354 / 264; object-fit: cover; display: block; }
    .ps-badge { position: absolute; top: 8px; left: 8px; z-index: 2; color: #fff; background: #ffc107; padding: 8px 12px 4px; font-size: 14px; line-height: 1.2; }
    .ps-badge-best { background: #80fe01; }
    .ps-off { position: absolute; top: 0; left: 0; z-index: 2; width: 72px; display: flex; flex-direction: column; text-align: center; }
    .ps-off-n { background: #fff; color: #000; font-size: 25.6px; line-height: 48px; height: 48px; }
    .ps-off-t { background: rgb(237, 28, 36); color: #fff; font-size: 11.2px; line-height: 26px; height: 26px; }
    .ps-meta { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; padding-top: 8px; }
    .ps-meta h6 { margin: 0; font-size: 20px; font-weight: 400; color: #000; }
    .ps-meta p { margin: 0; font-size: 20px; white-space: nowrap; }
    .ps-old { color: #ccc; text-decoration: line-through; margin-right: 6px; }
    .ps-sale { color: rgb(102, 153, 51); }
    .ps-pages { display: flex; justify-content: center; gap: 8px; padding: 18px 0 8px; }
    .ps-pages a { color: #669933; border: 1px solid #ddd; min-width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center; }
    .ps-pages .is-on { background: #669933; color: #fff; border-color: #669933; }
    .ps-delivery { text-align: center; padding: 50px 20px; max-width: 820px; margin: 0 auto; }
    .ps-delivery h3 { font-size: 28px; font-weight: 500; margin: 0 0 18px; }
    .ps-icons { display: flex; justify-content: space-around; color: #669933; margin-bottom: 16px; }
    .ps-icons svg { width: 65px; height: 65px; fill: currentColor; }
    .ps-delivery p { font-size: 20px; margin: 0; line-height: 1.5; }
    .ps-split { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; align-items: center; padding: 40px 48px; }
    .ps-split h3 { margin: 0 0 16px; font-size: 32px; font-weight: 700; }
    .ps-split p { margin: 0; font-size: 16px; line-height: 1.6; }
    .ps-split img { width: 100%; height: auto; display: block; }
    .ps-join { text-align: center; padding: 50px 20px 70px; }
    .ps-join h3 { margin: 0 0 10px; font-size: 28px; font-weight: 500; }
    .ps-join p { margin: 0 0 22px; font-size: 18px; }
    .ps-form { max-width: 420px; margin: 0 auto; display: grid; gap: 12px; }
    .ps-form input { width: 100%; box-sizing: border-box; border: 1px solid #ccc; padding: 10px 12px; font-size: 16px; }
    .ps-form button { background: #669933; color: #fff; border: 0; padding: 12px 16px; font-size: 16px; cursor: pointer; }
    .ps-footer { background: #fff; color: #000; padding: 28px 40px 10px; }
    .ps-footer-row { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
    .ps-footer-word { color: #669933; font-size: 30px; font-weight: 700; white-space: nowrap; }
    .ps-footer-links { display: flex; gap: 8px; list-style: none; margin: 0; padding: 0; flex-wrap: wrap; justify-content: center; }
    .ps-footer-links a { color: #000; padding: 8px 10px; }
    .ps-social { display: flex; gap: 14px; align-items: center; }
    .ps-social a { color: #669933; display: inline-flex; }
    .ps-social svg { width: 36px; height: 36px; fill: currentColor; }
    .ps-credit { margin: 18px 0 8px; font-size: 14px; }
    @media (max-width: 1024px) {
        .ps-bar { padding: 8px 16px; }
        .ps-nav { display: none; }
        .ps-burger { display: inline-flex; }
        .ps-header.is-open .ps-nav { display: flex; flex-direction: column; align-items: flex-start; position: absolute; left: 0; right: 0; top: 100%; background: rgb(18, 18, 18); padding: 8px 0 12px; z-index: 7; }
        .ps-grid { grid-template-columns: 1fr; padding: 48px 26px 20px; }
        .ps-split { grid-template-columns: 1fr; padding: 28px 20px; }
        .ps-footer-row { flex-wrap: wrap; justify-content: center; text-align: center; }
    }
    @media (max-width: 991px) {
        .ps-hero h1, .ps-hero h1 span { font-size: 3rem; }
    }
    @media (max-width: 600px) {
        .ps-hero h1, .ps-hero h1 span { font-size: 2.5rem !important; }
    }
    @media (max-width: 400px) {
        .ps-hero h1, .ps-hero h1 span { font-size: 2rem !important; }
        .ps-hero-copy { width: min(844px, calc(100% - 24px)); }
    }
</style>
@endsection

@section('content')
<div class="ps" id="top">
    <header class="ps-header">
        <div class="ps-top">
            <svg class="ps-flag" viewBox="0 0 21 16" aria-hidden="true">
                <rect width="21" height="16" fill="#bf0a30"/>
                <rect y="1.23" width="21" height="1.23" fill="#fff"/>
                <rect y="3.69" width="21" height="1.23" fill="#fff"/>
                <rect y="6.15" width="21" height="1.23" fill="#fff"/>
                <rect y="8.62" width="21" height="1.23" fill="#fff"/>
                <rect y="11.08" width="21" height="1.23" fill="#fff"/>
                <rect y="13.54" width="21" height="1.23" fill="#fff"/>
                <rect width="8.4" height="8.6" fill="#002868"/>
            </svg>
            <div class="ps-tools">
                <svg class="ps-ico" viewBox="0 -960 960 960" aria-hidden="true"><path d="M234-276q51-39 114-61.5T480-360q69 0 132 22.5T726-276q35-41 54.5-93T800-480q0-133-93.5-226.5T480-800q-133 0-226.5 93.5T160-480q0 59 19.5 111t54.5 93Zm246-164q-59 0-99.5-40.5T340-580q0-59 40.5-99.5T480-720q59 0 99.5 40.5T620-580q0 59-40.5 99.5T480-440Zm0 360q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm0-80q53 0 100-15.5t86-44.5q-39-29-86-44.5T480-280q-53 0-100 15.5T294-220q39 29 86 44.5T480-160Zm0-360q26 0 43-17t17-43q0-26-17-43t-43-17q-26 0-43 17t-17 43q0 26 17 43t43 17Zm0-60Zm0 360Z"/></svg>
                <span class="ps-zero">0</span>
                <svg class="ps-ico ps-bag" viewBox="0 -960 960 960" aria-hidden="true"><path d="M240-80q-33 0-56.5-23.5T160-160v-480q0-33 23.5-56.5T240-720h80q0-66 47-113t113-47q66 0 113 47t47 113h80q33 0 56.5 23.5T800-640v480q0 33-23.5 56.5T720-80H240Zm0-80h480v-480h-80v80q0 17-11.5 28.5T600-520q-17 0-28.5-11.5T560-560v-80H400v80q0 17-11.5 28.5T360-520q-17 0-28.5-11.5T320-560v-80h-80v480Zm160-560h160q0-33-23.5-56.5T480-800q-33 0-56.5 23.5T400-720ZM240-160v-480 480Z"/></svg>
            </div>
        </div>
        <div class="ps-bar">
            <a class="ps-word" href="#top">Protein Store</a>
            <nav aria-label="Primary">
                <ul class="ps-nav">
                    <li><a href="#top">Home</a></li>
                    <li><a href="#shop">Shop</a></li>
                    <li><a href="#blog">Blog</a></li>
                    <li><a href="#contact">Contacts</a></li>
                </ul>
            </nav>
            <button class="ps-burger" type="button" aria-label="Menu" aria-expanded="false"><span></span></button>
        </div>
    </header>

    <section class="ps-hero">
        <div class="ps-hero-copy">
            <h1><b><span>No Pain</span><span class="ps-dot">.</span><span> No Gain</span><span class="ps-dot">.</span></b></h1>
            <p class="ps-sub"><span>For more than 20 years we have been making sure that you are full<br> of energy, healthy and beautiful.</span></p>
        </div>
        <p class="ps-place"><svg class="ps-pin" viewBox="0 0 24 32" aria-hidden="true"><path d="M12 0C5.4 0 0 5.4 0 12c0 9 12 20 12 20s12-11 12-20C24 5.4 18.6 0 12 0zm0 16.5A4.5 4.5 0 1 1 12 7.5a4.5 4.5 0 0 1 0 9z"/></svg> California, USA</p>
    </section>

    <section class="ps-grid" id="shop" aria-label="Priced goods">
        <article class="ps-card">
            <div class="ps-photo">
                <span class="ps-badge">OFFER</span>
                <img src="{{ template_asset('img/shop/protein.jpg') }}?v=2" width="354" height="264" alt="Purple protein tub">
            </div>
            <div class="ps-meta">
                <h6>Protein</h6>
                <p><span class="ps-old">$ 98.00</span><span class="ps-sale">$ 92.00</span></p>
            </div>
        </article>
        <article class="ps-card">
            <div class="ps-photo">
                <div class="ps-off"><span class="ps-off-n">9%</span><span class="ps-off-t">Discount</span></div>
                <img src="{{ template_asset('img/shop/protein-pack.jpg') }}?v=2" width="354" height="264" alt="Pink and black protein pack">
            </div>
            <div class="ps-meta">
                <h6>Protein Pack</h6>
                <p><span class="ps-old">$ 220.00</span><span class="ps-sale">$ 199.00</span></p>
            </div>
        </article>
        <article class="ps-card">
            <div class="ps-photo">
                <img src="{{ template_asset('img/shop/omega.jpg') }}?v=2" width="354" height="264" alt="Black shaker pair">
            </div>
            <div class="ps-meta">
                <h6>Omega 3</h6>
                <p><span class="ps-sale">$ 125.00</span></p>
            </div>
        </article>
        <article class="ps-card">
            <div class="ps-photo">
                <img src="{{ template_asset('img/shop/diet.jpg') }}?v=2" width="354" height="264" alt="Purple protein pouch">
            </div>
            <div class="ps-meta">
                <h6>Diet Protein</h6>
                <p><span class="ps-sale">$ 130.00</span></p>
            </div>
        </article>
        <article class="ps-card">
            <div class="ps-photo">
                <img src="{{ template_asset('img/shop/creatine.jpg') }}?v=2" width="354" height="264" alt="Orange creatine tub with dumbbells">
            </div>
            <div class="ps-meta">
                <h6>Creatine</h6>
                <p><span class="ps-sale">$ 60.00</span></p>
            </div>
        </article>
        <article class="ps-card">
            <div class="ps-photo">
                <span class="ps-badge ps-badge-best">Best quality</span>
                <img src="{{ template_asset('img/shop/bcaa.jpg') }}?v=2" width="354" height="264" alt="Pink BCAA tub">
            </div>
            <div class="ps-meta">
                <h6>BCAA</h6>
                <p><span class="ps-old">$ 89.00</span><span class="ps-sale">$ 80.00</span></p>
            </div>
        </article>
    </section>
    <nav class="ps-pages" aria-label="Shop pages"><a class="is-on" href="#shop">1</a><a href="#shop">2</a></nav>

    <section class="ps-delivery">
        <h3>About Our Delivery</h3>
        <div class="ps-icons" aria-hidden="true">
            <svg viewBox="0 0 24 24"><path d="M2 12c4-6 8-6 10-4 1 4-2 6-2 6l4 2s4-2 8-1c0 4-6 7-10 5l-2 2s-2-4-8-10z"/></svg>
            <svg viewBox="0 0 24 24"><path d="M2 10h6l2-4h4l2 4h6v3h-2v7h-3v-7H7v7H4v-7H2v-3zm8 1h4v2h-4v-2z"/></svg>
            <svg viewBox="0 0 24 24"><path d="M14 4a3 3 0 1 1-2 5.2V11l7 2v2h-2v5h-2v-4H9v4H7v-5H5v-2l7-2V9.2A3 3 0 0 1 14 4z"/></svg>
        </div>
        <p>Pick up the goods from our warehouse for free, or use courier service on the territory of the city and its environs for $35. Mail delivery is available throughout USA. Fast and simple delivery.<br>Return of products.<br>Contact us to learn more about delivery.</p>
    </section>

    <section class="ps-split" id="blog">
        <div>
            <h3>Motivation is the first step to<br> success</h3>
            <p>Setting the goal is the first step on the road to success, regardless of how difficult the circumstances are. Human will is stronger than anything in this world. Learning is not only a means to get a job. Learning is much more than that – it strengthens our self-confidence and enhances our awareness and culture.</p>
        </div>
        <img src="{{ template_asset('img/shop/instructors.jpg') }}?v=2" alt="Two instructors">
    </section>

    <section class="ps-split">
        <img src="{{ template_asset('img/shop/water.jpg') }}?v=2" alt="Glass of water">
        <div>
            <h3>Drink water</h3>
            <p>The human body comprises around 60% water. It's commonly recommended that you drink eight 8-ounce (237-mL) glasses of water per day (the 8×8 rule). Although there's little science behind this specific rule, staying hydrated is important. Here are 7 evidence-based health benefits of drinking plenty of water.</p>
        </div>
    </section>

    <section class="ps-join" id="contact">
        <h3>Join 215,000 Fellow Marketers</h3>
        <p>Get expert marketing tips straight to your inbox, and become a better marketer. Subscribe to the<br> Marketing Blog below.</p>
        <form class="ps-form" action="#contact" method="get">
            <input type="email" name="email" placeholder="Email" aria-label="Email">
            <input type="text" name="name" placeholder="Name" aria-label="Name">
            <button type="submit">Send</button>
        </form>
    </section>

    <footer class="ps-footer">
        <div class="ps-footer-row">
            <a class="ps-footer-word" href="#top">Protein Store</a>
            <ul class="ps-footer-links">
                <li><a href="#top">Privacy Policy</a></li>
                <li><a href="#top">Terms and conditions</a></li>
                <li><a href="#shop">Shop</a></li>
            </ul>
            <div class="ps-social">
                <a href="https://facebook.com/" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h2.6l.4-3H13v-2c0-.6.4-1 1-1z"/></svg></a>
                <a href="https://twitter.com/" aria-label="Twitter"><svg viewBox="0 0 24 24"><path d="M20 7.5c-.6.3-1.2.4-1.9.5.7-.4 1.2-1 1.4-1.8-.6.4-1.3.7-2.1.8A3.3 3.3 0 0 0 12 9.6c0 .3 0 .5.1.8-2.7-.1-5.1-1.4-6.7-3.4-.3.5-.4 1-.4 1.6 0 1.1.6 2.1 1.5 2.7-.5 0-1-.2-1.5-.4 0 1.6 1.1 2.9 2.6 3.2-.3.1-.6.1-.9.1-.2 0-.4 0-.6-.1.4 1.3 1.6 2.2 3 2.3A6.6 6.6 0 0 1 4 17.6 9.3 9.3 0 0 0 9 19c6 0 9.3-5 9.3-9.3v-.4c.6-.5 1.2-1 1.7-1.8z"/></svg></a>
                <a href="https://linkedin.com/" aria-label="LinkedIn"><svg viewBox="0 0 24 24"><path d="M6.5 9H4V20h2.5V9zM5.2 4C4.3 4 3.6 4.7 3.6 5.5S4.3 7 5.2 7 6.9 6.3 6.9 5.5 6.2 4 5.2 4zM20 20h-2.5v-5.6c0-1.6-.6-2.6-2-2.6-1 0-1.6.7-1.9 1.4-.1.2-.1.6-.1.9V20H11V9h2.4v1.5c.4-.7 1.4-1.8 3.3-1.8 2.4 0 4.3 1.6 4.3 5.1V20z"/></svg></a>
            </div>
        </div>
        <p class="ps-credit">© All Rights Reserved.</p>
    </footer>
</div>
<script>
    document.querySelector('.ps-burger').addEventListener('click', function () {
        var open = document.querySelector('.ps-header').classList.toggle('is-open');
        this.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
</script>
@endsection
