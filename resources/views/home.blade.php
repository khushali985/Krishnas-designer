@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="hero"></section>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Custom Designed Indian Wear<br>For Your Special Moments</h1>
        <p>Bridal • Festive • Navratri • Couture</p>
        <div class="hero-buttons">
            <a href="#" class="btn gold-btn">Explore Designs</a>
            <a href="#" class="btn outline-btn">Customize Your Outfit</a>
        </div>
    </div>
</section>

<!-- COLLECTIONS -->
<section class="collections">
    <h2>Featured Collections</h2>
    <div class="collection-grid">

        <div class="collection-card">
            <img src="{{ asset('images/lehenga.jpeg') }}" alt="">
            <div class="card-overlay">Bridal Collection</div>
        </div>

        <div class="collection-card">
            <img src="{{ asset('images/chaniya.jpeg') }}" alt="">
            <div class="card-overlay">Navratri Special</div>
        </div>

        <div class="collection-card">
            <img src="{{ asset('images/anarkali.jpeg') }}" alt="">
            <div class="card-overlay">Modern Anarkalis</div>
        </div>

        <div class="collection-card">
            <img src="{{ asset('images/custom.jpeg') }}" alt="">
            <div class="card-overlay">Festive Elegance</div>
        </div>

    </div>
</section>

<!-- ABOUT -->
<section class="about">
    <div class="about-content">
        <div class="about-text">
            <h2>Crafted With Heritage & Modern Elegance</h2>
            <p>
                Every outfit is custom-designed with precision,
                premium fabrics, and intricate embroidery work.
                We collaborate personally with each client to
                create timeless pieces for unforgettable occasions.
            </p>
            <a href="#" class="btn gold-btn">Learn More</a>
        </div>
        <div class="about-image">
            <img src="{{ asset('images/designer.jpeg') }}" alt="">
        </div>
    </div>
</section>

<!-- PROCESS -->
<section class="process">
    <h2>How It Works</h2>
    <div class="process-steps">
        <div class="step">Consultation</div>
        <div class="step">Design Concept</div>
        <div class="step">Fabric & Measurements</div>
        <div class="step">Stitching & Delivery</div>
    </div>
</section>

<!-- TESTIMONIAL -->
<section class="testimonial">
    <p>“My bridal lehenga was exactly how I imagined. Every detail was perfect.”</p>
    <h4>– Priya S.</h4>
</section>

<!-- FINAL CTA -->
<section class="cta">
    <h2>Let’s Design Your Dream Outfit</h2>
    <a href="https://wa.me/917984253718" target="_blank" class="btn gold-btn">
        Start On WhatsApp
    </a>
</section>

@endsection