@extends('templates.base::layouts.master')

@section('head')
<style>
    body.ProteinStore .navigation-holder,
    body.ProteinStore #footer-layout,
    body.ProteinStore .mw-powered-by { display: none !important; }
    .shop { color: #f4f4f4; background: #111; font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif; }
    .shop a { color: inherit; text-decoration: none; }
    .shop-header { background: #141414; position: sticky; top: 0; z-index: 5; }
    .shop-bar { max-width: 1120px; margin: 0 auto; padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
    .shop-wordmark { color: #8bc53f; font-weight: 800; letter-spacing: 0.04em; font-size: 20px; }
    .shop-nav { display: flex; gap: 20px; list-style: none; margin: 0; padding: 0; align-items: center; }
    .shop-nav a { color: #fff; font-size: 15px; }
    .shop-green { display: inline-block; background: #8bc53f; color: #142006; border: 0; border-radius: 999px; padding: 10px 16px; font-weight: 800; }
    .shop-hero { position: relative; min-height: 560px; display: grid; }
    .shop-hero img { width: 100%; height: 560px; object-fit: cover; grid-area: 1 / 1; }
    .shop-hero-copy { grid-area: 1 / 1; align-self: center; justify-self: center; text-align: center; max-width: 760px; padding: 24px; }
    .shop-hero h1 { font-size: 56px; margin: 0 0 12px; }
    .shop-hero p { margin: 0 0 10px; font-size: 18px; }
    .shop-place { color: #8bc53f; font-weight: 700; }
    .shop-barbell { max-width: 1120px; margin: 0 auto; padding: 36px 20px; display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 24px; align-items: center; }
    .shop-barbell img { width: 100%; height: 320px; object-fit: cover; }
    .shop-goods { max-width: 1120px; margin: 0 auto; padding: 12px 20px 48px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
    .shop-goods article { background: #1b1b1b; padding: 18px; }
    .shop-goods h3 { margin: 0 0 8px; }
    .shop-price { color: #8bc53f; font-size: 22px; font-weight: 800; margin: 0; }
    .shop-blog, .shop-contact { max-width: 800px; margin: 0 auto; padding: 12px 20px 36px; }
    .shop-blog h2, .shop-contact h2 { color: #fff; }
    .shop-footer { background: #0c0c0c; padding: 28px 20px; }
    .shop-footer-bar { max-width: 1120px; margin: 0 auto; display: flex; justify-content: space-between; gap: 16px; }
    .shop-footer ul { display: flex; gap: 14px; list-style: none; margin: 8px 0 0; padding: 0; }
    .shop-copy { margin: 0; text-align: center; color: #9aa; background: #111; padding: 12px; font-size: 13px; }
    @media (max-width: 800px) {
        .shop-bar, .shop-barbell, .shop-goods, .shop-footer-bar { display: block; }
        .shop-hero h1 { font-size: 36px; }
        .shop-goods article { margin-top: 12px; }
    }
</style>
@endsection

@section('content')
<div class="shop" id="top">
    <header class="shop-header">
        <div class="shop-bar">
            <a class="shop-wordmark" href="#top">Protein Store</a>
            <nav aria-label="Primary">
                <ul class="shop-nav">
                    <li><a href="#top">Home</a></li>
                    <li><a href="#shop">Shop</a></li>
                    <li><a href="#blog">Blog</a></li>
                    <li><a href="#contact">Contacts</a></li>
                    <li><a class="shop-green" href="#contact">Contact Us</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="shop-hero">
        <img src="{{ template_asset('img/shop/lifter.jpg') }}" alt="Athlete setting up to lift a plate-loaded barbell">
        <div class="shop-hero-copy">
            <h1>No Pain . No Gain .</h1>
            <p>For more than 20 years we have been making sure that you are full of energy, healthy and beautiful.</p>
            <p class="shop-place">California, USA</p>
        </div>
    </section>

    <section class="shop-barbell" id="shop">
        <img src="{{ template_asset('img/shop/bar.jpg') }}" alt="Plate-loaded barbell on the gym floor">
        <div>
            <h2>Shop</h2>
            <p>Pick up the goods from our warehouse for free, or use courier service on the territory of the city and its environs for $35. Mail delivery is available throughout USA.</p>
        </div>
    </section>

    <section class="shop-goods" aria-label="Priced goods">
        <article>
            <h3>Protein Pack $199.00</h3>
        </article>
        <article>
            <h3>Protein $58.00</h3>
        </article>
        <article>
            <h3>Multi-vitamin $42.00</h3>
        </article>
        <article>
            <h3>Omega 3</h3>
            <p class="shop-price">$125.00</p>
        </article>
        <article>
            <h3>Diet Protein</h3>
            <p class="shop-price">$130.00</p>
        </article>
        <article>
            <h3>Creatine</h3>
            <p class="shop-price">$60.00</p>
        </article>
    </section>

    <section class="shop-blog" id="blog">
        <h2>Motivation is the first step to success</h2>
        <p>Setting the goal is the first step on the road to success, regardless of how difficult the circumstances are. Human will is stronger than anything in this world.</p>
        <h2>Drink water</h2>
        <p>The human body comprises around 60% water. Staying hydrated is important.</p>
    </section>

    <section class="shop-contact" id="contact">
        <h2>Contacts</h2>
        <p>California, USA</p>
        <p>Contact us to learn more about delivery.</p>
    </section>

    <footer class="shop-footer">
        <div class="shop-footer-bar">
            <strong>Protein Store</strong>
            <ul>
                <li><a href="#top">Home</a></li>
                <li><a href="#shop">Shop</a></li>
                <li><a href="#blog">Blog</a></li>
                <li><a href="#contact">Contacts</a></li>
            </ul>
        </div>
    </footer>
    <p class="shop-copy">© All Rights Reserved. Protein Store</p>
</div>
@endsection
