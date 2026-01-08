@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h2>Quality picks. Everyday prices.</h2>
                <p>Discover hand-picked products across electronics, home, fashion, and more.</p>
                <a class="btn primary" href="{{ url('/products') }}">Browse Products</a>
            </div>
            <div class="hero-image" aria-hidden>
                <img src="https://picsum.photos/seed/hero/900/600" alt="Shopping with stylish products">
            </div>
        </div>
    </section>

    <section class="container featured">
        <h3>Featured Products</h3>
        <div class="grid grid-3">
            <!-- 6 Featured product cards -->
            <article class="card">
                <img src="https://picsum.photos/seed/p1/400/300" alt="Product 1">
                <div class="card-body">
                    <h4>Wireless Headphones</h4>
                    <p class="price">$79</p>
                    <a class="btn secondary" href="{{ url('/products') }}">View</a>
                </div>
            </article>

            <article class="card">
                <img src="https://picsum.photos/seed/p2/400/300" alt="Product 2">
                <div class="card-body">
                    <h4>Smart Speaker</h4>
                    <p class="price">$49</p>
                    <a class="btn secondary" href="{{ url('/products') }}">View</a>
                </div>
            </article>

            <article class="card">
                <img src="https://picsum.photos/seed/p3/400/300" alt="Product 3">
                <div class="card-body">
                    <h4>Classic Watch</h4>
                    <p class="price">$129</p>
                    <a class="btn secondary" href="{{ url('/products') }}">View</a>
                </div>
            </article>

            <article class="card">
                <img src="https://picsum.photos/seed/p4/400/300" alt="Product 4">
                <div class="card-body">
                    <h4>Leather Wallet</h4>
                    <p class="price">$39</p>
                    <a class="btn secondary" href="{{ url('/products') }}">View</a>
                </div>
            </article>

            <article class="card">
                <img src="https://picsum.photos/seed/p5/400/300" alt="Product 5">
                <div class="card-body">
                    <h4>Running Shoes</h4>
                    <p class="price">$89</p>
                    <a class="btn secondary" href="{{ url('/products') }}">View</a>
                </div>
            </article>

            <article class="card">
                <img src="https://picsum.photos/seed/p6/400/300" alt="Product 6">
                <div class="card-body">
                    <h4>Travel Mug</h4>
                    <p class="price">$19</p>
                    <a class="btn secondary" href="{{ url('/products') }}">View</a>
                </div>
            </article>

        </div>
    </section>
@endsection