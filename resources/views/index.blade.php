@extends('templates.base::layouts.master')

@section('head')
<style>
    body.Barbershop .navigation-holder,
    body.Barbershop #footer-layout,
    body.Barbershop .mw-powered-by {
        display: none !important;
    }
    .shop {
        background: #fff;
        color: #222;
        font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
    }
    .shop h1, .shop h2, .shop h3, .shop p, .shop a, .shop li, .shop span {
        font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
    }
    .shop a { text-decoration: none; }
    .shop-header {
        background: #0d0d0d;
        position: sticky;
        top: 0;
        z-index: 20;
    }
    .shop-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        min-height: 72px;
        max-width: 1180px;
        margin: 0 auto;
        padding: 10px 24px;
    }
    .shop-wordmark {
        color: #b08968;
        font-size: 18px;
        font-weight: 500;
        letter-spacing: 0.01em;
    }
    .shop-nav {
        display: flex;
        gap: 28px;
        list-style: none;
        margin: 0;
        padding: 0;
    }
    .shop-nav a { color: #fff; font-size: 15px; }
    .shop-nav a:hover { color: #b08968; }
    .shop-btn {
        display: inline-block;
        background: #8d6e4c;
        color: #fff;
        padding: 10px 18px;
        font-size: 13px;
        letter-spacing: 0.06em;
        font-weight: 600;
    }
    .shop-btn:hover { background: #73583c; color: #fff; }
    .shop-menu-btn {
        display: none;
        width: 25px;
        height: 25px;
        border: 0;
        background: transparent;
        padding: 0;
        flex-direction: column;
        justify-content: center;
        gap: 4px;
    }
    .shop-menu-btn span { display: block; width: 18px; height: 2px; background: #fff; }
    .shop-hero {
        position: relative;
        min-height: 640px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #fff;
        background: #1a120e center / cover no-repeat;
    }
    .shop-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(20, 12, 8, 0.32);
    }
    .shop-hero-copy { position: relative; z-index: 1; max-width: 760px; padding: 48px 20px 80px; }
    .shop-hero h1 { font-size: 64px; font-weight: 600; margin: 0 0 16px; color: #fff; }
    .shop-hero p { margin: 0 auto; max-width: 640px; font-size: 16px; line-height: 1.5; color: #fff; }
    .shop-down {
        position: absolute;
        left: 50%;
        bottom: 28px;
        z-index: 1;
        transform: translateX(-50%);
        width: 42px;
        height: 42px;
        border: 1px solid rgba(255,255,255,0.7);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }
    .shop-info {
        background: #f3f3f3;
        padding: 54px 20px;
    }
    .shop-info-grid {
        max-width: 980px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        text-align: center;
    }
    .shop-info svg { width: 36px; height: 36px; stroke: #222; fill: none; }
    .shop-info p { margin: 12px 0 0; color: #444; font-size: 14px; line-height: 1.45; }
    .shop-info a { color: #8d6e4c; }
    .shop-mission {
        max-width: 860px;
        margin: 0 auto;
        padding: 90px 24px 40px;
        text-align: center;
    }
    .shop-mission h2 {
        font-size: 34px;
        font-weight: 600;
        line-height: 1.35;
        margin: 0;
        color: #222;
    }
    .shop-service {
        max-width: 1040px;
        margin: 0 auto;
        padding: 36px 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 36px;
        align-items: center;
    }
    .shop-service img { width: 100%; height: 320px; object-fit: cover; display: block; }
    .shop-service h3 { font-size: 32px; margin: 0 0 14px; font-weight: 600; color: rgb(32, 32, 32); }
    .shop-service p { margin: 0; color: #666; line-height: 1.6; font-size: 15px; }
    .shop-style {
        background: #000;
        color: #fff;
        text-align: center;
        padding: 72px 20px 80px;
    }
    .shop-style-mark { width: 54px; height: 54px; margin-bottom: 8px; }
    .shop-style h2 { color: #fff; font-size: 40px; margin: 8px 0 14px; font-weight: 600; }
    .shop-style .shop-lead { margin: 0; font-size: 15px; color: rgb(255, 255, 255); }
    .shop-style-grid {
        max-width: 820px;
        margin: 48px auto 0;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 28px;
        text-align: left;
    }
    .shop-style-grid img { width: 100%; height: 280px; object-fit: cover; display: block; }
    .shop-style-grid p { margin: 14px 0 0; font-size: 14px; line-height: 1.5; color: #eee; }
    .shop-prices { background: #f7f7f7; padding: 80px 20px 90px; }
    .shop-prices h2 { text-align: center; font-size: 36px; margin: 0 0 48px; font-weight: 600; color: rgb(32, 32, 32); }
    .shop-price-list { max-width: 760px; margin: 0 auto; }
    .shop-price { margin: 0 0 28px; }
    .shop-price h3 { margin: 0 0 8px; font-size: 18px; font-weight: 650; color: rgb(32, 32, 32); }
    .shop-price-line span { color: rgb(32, 32, 32); }
    .shop-price-line {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        color: #555;
        font-size: 15px;
        border-bottom: 1px solid #ddd;
        padding-bottom: 12px;
    }
    .shop-footer { background: #000; color: #fff; padding: 54px 24px 40px; }
    .shop-footer-grid {
        max-width: 1040px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr;
        gap: 24px;
    }
    .shop-footer h2 { color: #b08968; font-size: 20px; margin: 0 0 18px; font-weight: 500; }
    .shop-footer p, .shop-footer a { color: #eee; font-size: 15px; line-height: 1.5; }
    .shop-footer ul { list-style: none; margin: 18px 0 0; padding: 0; display: flex; gap: 18px; }
    .shop-footer ul a { color: #b08968; }
    .shop-social { display: flex; gap: 14px; margin-top: 12px; }
    .shop-social a { color: #b08968; width: 22px; height: 22px; }
    .shop-social svg { width: 18px; height: 18px; fill: currentColor; display: block; }
    .shop-footer .shop-k { color: #aaa; font-size: 13px; margin: 0 0 4px; }
    .shop-copy {
        background: #f4f4f4;
        color: #777;
        text-align: center;
        padding: 16px 12px;
        font-size: 13px;
    }
    @media (max-width: 800px) {
        .shop-bar { flex-wrap: nowrap; gap: 10px; }
        .shop-wordmark { white-space: nowrap; }
        .shop-menu-btn { display: inline-flex; }
        .shop-header nav { display: none; }
        .shop-header.is-open nav {
            display: block;
            position: absolute;
            left: 0;
            right: 0;
            top: 72px;
            background: #0d0d0d;
            padding: 8px 16px 16px;
        }
        .shop-header.is-open .shop-nav { flex-direction: column; gap: 12px; }
        .shop-info-grid, .shop-service, .shop-style-grid, .shop-footer-grid { display: block; }
        .shop-hero { min-height: 70vh; }
        .shop-hero h1 { font-size: 40px; }
        .shop-service img, .shop-info-grid div, .shop-style-grid figure { margin-top: 18px; }
        .shop-mission h2 { font-size: 26px; }
    }
/* mw-menu-close */
.shop-header.is-open .shop-menu-btn { position: relative; }
.shop-header.is-open .shop-menu-btn span { visibility: hidden; }
.shop-header.is-open .shop-menu-btn::before {
    content: "\00d7";
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 32px;
    line-height: 1;
    font-weight: 300;
    pointer-events: none;
}

</style>
@endsection

@section('content')
<div class="edit" rel="content" field="content">
<div class="shop" id="top">
    <header class="shop-header">
        <div class="shop-bar">
            <a class="shop-wordmark" href="#top">Your Logo</a>
            <button class="shop-menu-btn" type="button" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
            <nav aria-label="Primary">
                <ul class="shop-nav">
                    <li><a href="#top">Home</a></li>
                    <li><a href="#prices">Prices</a></li>
                    <li><a href="#contacts">Contacts</a></li>
                </ul>
            </nav>
            <a class="shop-btn" href="#contacts">CONTACT US</a>
        </div>
    </header>

    <section class="shop-hero" style="background-image: url('{{ template_asset('img/shop/hero-chairs.jpg') }}?v=2');">
        <div class="shop-hero-copy">
            <h1>The Barbershop</h1>
            <p>Taking care of your vision is our mission. Trust our professionals with many years of experience to take care of your vision</p>
        </div>
        <a class="shop-down" href="#info" aria-label="Address and services">v</a>
    </section>

    <section class="shop-info" id="info">
        <div class="shop-info-grid">
            <div>
                <svg viewBox="0 0 48 48" aria-hidden="true"><path d="M8 28c6 2 10 2 16-2 6 4 10 4 16 2M14 28c0-6 4-10 10-10s10 4 10 10" stroke-width="1.6"/></svg>
                <p>6100 Hackett Plain Suite 705<br>Palo Alto, CA</p>
            </div>
            <div>
                <svg viewBox="0 0 48 48" aria-hidden="true"><rect x="8" y="14" width="32" height="22" stroke-width="1.6"/><path d="M8 16l16 12L40 16" stroke-width="1.6"/></svg>
                <p><a href="mailto:info@company.com">info@company.com</a></p>
            </div>
            <div>
                <svg viewBox="0 0 48 48" aria-hidden="true"><rect x="16" y="8" width="16" height="30" rx="2" stroke-width="1.6"/><path d="M30 14h8v8" stroke-width="1.6"/></svg>
                <p><a href="tel:+1234567890">+1 234 567 890</a></p>
            </div>
        </div>
    </section>

    <section class="shop-mission">
        <h2>We take care of your appearance, your style is our mission. Come to us and we will take care of your new look</h2>
    </section>

    <section class="shop-service">
        <div>
            <h3>Mustache shaping</h3>
            <p>The good vision is a great business card. In addition to dressing well, we must also take care of our appearance. In our salon you will receive the desired attention. We will take care of the transformation of your appearance. We can try new styles, depending on your preferences.</p>
        </div>
        <img src="{{ template_asset('img/shop/mustache.jpg') }}?v=2" alt="Barber trimming a mustache">
    </section>

    <section class="shop-service">
        <img src="{{ template_asset('img/shop/beard.jpg') }}?v=2" alt="Scissors along a beard">
        <div>
            <h3>Beard shaping</h3>
            <p>The good vision is a great business card. In addition to dressing well, we must also take care of our appearance. In our salon you will receive the desired attention. We will take care of the transformation of your appearance. We can try new styles, depending on your preferences.</p>
        </div>
    </section>

    <section class="shop-service">
        <div>
            <h3>Hairstyle styling</h3>
            <p>The good vision is a great business card. In addition to dressing well, we must also take care of our appearance. In our salon you will receive the desired attention. We will take care of the transformation of your appearance. We can try new styles, depending on your preferences.</p>
        </div>
        <img src="{{ template_asset('img/shop/haircut.jpg') }}?v=2" alt="Scissors at the back of the head">
    </section>

    <section class="shop-style">
        <svg class="shop-style-mark" viewBox="0 0 64 64" aria-hidden="true">
            <circle cx="22" cy="22" r="8" fill="none" stroke="#fff" stroke-width="2"/>
            <circle cx="42" cy="22" r="8" fill="none" stroke="#fff" stroke-width="2"/>
            <path d="M14 24h36" fill="none" stroke="#fff" stroke-width="2"/>
            <path d="M18 42c8 8 20 8 28 0" fill="none" stroke="#fff" stroke-width="2"/>
        </svg>
        <h2>The Barbershop Style</h2>
        <p class="shop-lead">Welcome to our salon.</p>
        <p class="shop-lead">You will enjoy on a great athmosphere and good music.</p>
        <div class="shop-style-grid">
            <figure>
                <img src="{{ template_asset('img/shop/salon-row.jpg') }}?v=2" alt="Long mirror and a row of chairs">
                <figcaption><p>Nice place with nice people. You will find this in our salon. Come and see for yourself.</p></figcaption>
            </figure>
            <figure>
                <img src="{{ template_asset('img/shop/pomade.jpg') }}?v=2" alt="Pomade tin, a box with a face, and a comb">
                <figcaption><p>We work only with the highest quality cosmetics on the market. This guarantees the quality we offer you.</p></figcaption>
            </figure>
        </div>
    </section>

    <section class="shop-prices" id="prices">
        <h2>Price List</h2>
        <div class="shop-price-list">
            <article class="shop-price">
                <h3>Mustache shaping</h3>
                <div class="shop-price-line"><span>Haircut and mustache shaping</span><span>$23.00</span></div>
            </article>
            <article class="shop-price">
                <h3>Beard shaping</h3>
                <div class="shop-price-line"><span>Beard trimming and shaping</span><span>$30.00</span></div>
            </article>
            <article class="shop-price">
                <h3>Hairstyle styling</h3>
                <div class="shop-price-line"><span>Haircuts and styling</span><span>$35.00</span></div>
            </article>
        </div>
    </section>

    <footer class="shop-footer" id="contacts">
        <div class="shop-footer-grid">
            <div>
                <h2>Your Logo</h2>
                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                <ul>
                    <li><a href="#top">Home</a></li>
                    <li><a href="#prices">Prices</a></li>
                    <li><a href="#contacts">Contacts</a></li>
                </ul>
            </div>
            <div>
                <p class="shop-k">Phone</p>
                <p><a href="tel:1234567890">123-456-7890</a></p>
                <p class="shop-k">Email</p>
                <p><a href="mailto:mail@yourcompany.com">mail@yourcompany.com</a></p>
                <p class="shop-k">Social</p>
                <div class="shop-social">
                    <a href="https://facebook.com/" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H7v3h3v7h3v-7h3l1-3h-4v-2c0-.6.4-1 1-1z"/></svg></a>
                    <a href="https://twitter.com/" aria-label="Twitter"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7.4c-.6.3-1.2.4-1.9.5a3.3 3.3 0 0 0 1.4-1.8 6.6 6.6 0 0 1-2.1.8 3.3 3.3 0 0 0-5.6 3 9.3 9.3 0 0 1-6.8-3.4 3.3 3.3 0 0 0 1 4.4 3.3 3.3 0 0 1-1.5-.4v.1a3.3 3.3 0 0 0 2.6 3.2 3.3 3.3 0 0 1-1.5.1 3.3 3.3 0 0 0 3.1 2.3A6.6 6.6 0 0 1 4 17.5 9.3 9.3 0 0 0 9 19c6 0 9.3-5 9.3-9.3v-.4A6.5 6.5 0 0 0 20 7.4z"/></svg></a>
                    <a href="https://youtube.com/" aria-label="YouTube"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23 12.2s0-3.2-.4-4.6c-.2-.9-.9-1.6-1.8-1.8C19.2 5.4 12 5.4 12 5.4s-7.2 0-8.8.4c-.9.2-1.6.9-1.8 1.8C1 9 1 12.2 1 12.2s0 3.2.4 4.6c.2.9.9 1.6 1.8 1.8 1.6.4 8.8.4 8.8.4s7.2 0 8.8-.4c.9-.2 1.6-.9 1.8-1.8.4-1.4.4-4.6.4-4.6zM9.8 15.5v-6.6l6.2 3.3-6.2 3.3z"/></svg></a>
                </div>
            </div>
            <div>
                <p class="shop-k">California</p>
                <p>21 Lebsack Harbor Apt. 276 Palo Alto, CA</p>
                <p class="shop-k">New York</p>
                <p>74 Howell Islands Suite 834 Rochester, NY</p>
            </div>
        </div>
    </footer>
    <p class="shop-copy">© All Rights Reserved. Your Website Design</p>
</div>
<script>
    document.querySelector('.shop-menu-btn').addEventListener('click', function () {
        var header = document.querySelector('.shop-header');
        var open = header.classList.toggle('is-open');
        this.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
</script>
<script>
/* mw-menu-close */
(function () {
    var root = document.querySelector('.shop-header');
    var btn = document.querySelector('.shop-menu-btn');
    var nav = document.querySelector('.shop-nav');
    if (!root || !nav) return;
    function isOpen() { return root.classList.contains('is-open'); }
    function closeMenu() {
        root.classList.remove('is-open');
        if (btn) {
            btn.setAttribute('aria-expanded', 'false');
            btn.setAttribute('aria-label', 'Menu');
        }
    }
    root.addEventListener('click', function (event) {
        if (event.target.closest('a')) closeMenu();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });
    document.addEventListener('click', function (event) {
        if (!isOpen()) return;
        if (root.contains(event.target)) return;
        closeMenu();
    });
    if (btn) {
        btn.addEventListener('click', function () {
            var open = isOpen();
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            btn.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
        });
    }
})();
</script>

</div>
@endsection
