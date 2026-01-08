@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <main class="container">
        <section class="products">
            <h2>All Products</h2>
            <p class="muted">Showing 12 results</p>

            <div class="grid grid-4">
                <!-- 12 product cards (seeded images for variety) -->
                <article class="card">
                    <img src="https://picsum.photos/seed/p11/400/300" alt="Wireless Earbuds">
                    <div class="card-body">
                        <h4>Wireless Earbuds</h4>
                        <p class="muted">Noise-cancelling, 20h battery</p>
                        <div class="card-meta">
                            <p class="price">$59</p>
                            <div class="rating">★★★★☆</div>
                        </div>
                        <div class="card-actions">
                            <button class="btn secondary">View</button>
                            <button class="btn primary">Add to cart</button>
                        </div>
                    </div>
                </article>

                <article class="card">
                    <img src="https://picsum.photos/seed/p12/400/300" alt="Bluetooth Speaker">
                    <div class="card-body">
                        <h4>Bluetooth Speaker</h4>
                        <p class="muted">Rich bass, portable</p>
                        <div class="card-meta">
                            <p class="price">$69</p>
                            <div class="rating">★★★★★</div>
                        </div>
                        <div class="card-actions">
                            <button class="btn secondary">View</button>
                            <button class="btn primary">Add to cart</button>
                        </div>
                    </div>
                </article>

                <article class="card">
                    <img src="https://picsum.photos/seed/p13/400/300" alt="Smartwatch">
                    <div class="card-body">
                        <h4>Smartwatch Pro</h4>
                        <p class="muted">Fitness & notifications</p>
                        <div class="card-meta">
                            <p class="price">$129</p>
                            <div class="rating">★★★★☆</div>
                        </div>
                        <div class="card-actions">
                            <button class="btn secondary">View</button>
                            <button class="btn primary">Add to cart</button>
                        </div>
                    </div>
                </article>

                <article class="card">
                    <img src="https://picsum.photos/seed/p14/400/300" alt="Backpack">
                    <div class="card-body">
                        <h4>Range Backpack</h4>
                        <p class="muted">Water-resistant, 20L</p>
                        <div class="card-meta">
                            <p class="price">$49</p>
                            <div class="rating">★★★★☆</div>
                        </div>
                        <div class="card-actions">
                            <button class="btn secondary">View</button>
                            <button class="btn primary">Add to cart</button>
                        </div>
                    </div>
                </article>

                <article class="card">
                    <img src="https://picsum.photos/seed/p15/400/300" alt="Sunglasses">
                    <div class="card-body">
                        <h4>Polarized Sunglasses</h4>
                        <p class="muted">UV400 protection</p>
                        <div class="card-meta">
                            <p class="price">$29</p>
                            <div class="rating">★★★★☆</div>
                        </div>
                        <div class="card-actions">
                            <button class="btn secondary">View</button>
                            <button class="btn primary">Add to cart</button>
                        </div>
                    </div>
                </article>

                <article class="card">
                    <img src="https://picsum.photos/seed/p16/400/300" alt="Coffee Maker">
                    <div class="card-body">
                        <h4>Auto Coffee Maker</h4>
                        <p class="muted">Programmable, 12-cup</p>
                        <div class="card-meta">
                            <p class="price">$99</p>
                            <div class="rating">★★★☆☆</div>
                        </div>
                        <div class="card-actions">
                            <button class="btn secondary">View</button>
                            <button class="btn primary">Add to cart</button>
                        </div>
                    </div>
                </article>

                <article class="card">
                    <img src="https://picsum.photos/seed/p17/400/300" alt="Yoga Mat">
                    <div class="card-body">
                        <h4>Eco Yoga Mat</h4>
                        <p class="muted">Non-slip, 6mm</p>
                        <div class="card-meta">
                            <p class="price">$39</p>
                            <div class="rating">★★★★☆</div>
                        </div>
                        <div class="card-actions">
                            <button class="btn secondary">View</button>
                            <button class="btn primary">Add to cart</button>
                        </div>
                    </div>
                </article>

                <article class="card">
                    <img src="https://picsum.photos/seed/p18/400/300" alt="Desk Lamp">
                    <div class="card-body">
                        <h4>LED Desk Lamp</h4>
                        <p class="muted">Adjustable brightness</p>
                        <div class="card-meta">
                            <p class="price">$24</p>
                            <div class="rating">★★★★☆</div>
                        </div>
                        <div class="card-actions">
                            <button class="btn secondary">View</button>
                            <button class="btn primary">Add to cart</button>
                        </div>
                    </div>
                </article>

                <article class="card">
                    <img src="https://picsum.photos/seed/p19/400/300" alt="Kitchen Knife Set">
                    <div class="card-body">
                        <h4>Chef Knife Set</h4>
                        <p class="muted">Stainless steel</p>
                        <div class="card-meta">
                            <p class="price">$69</p>
                            <div class="rating">★★★★★</div>
                        </div>
                        <div class="card-actions">
                            <button class="btn secondary">View</button>
                            <button class="btn primary">Add to cart</button>
                        </div>
                    </div>
                </article>

                <article class="card">
                    <img src="https://picsum.photos/seed/p20/400/300" alt="Throw Blanket">
                    <div class="card-body">
                        <h4>Cozy Throw Blanket</h4>
                        <p class="muted">Soft & warm</p>
                        <div class="card-meta">
                            <p class="price">$34</p>
                            <div class="rating">★★★★☆</div>
                        </div>
                        <div class="card-actions">
                            <button class="btn secondary">View</button>
                            <button class="btn primary">Add to cart</button>
                        </div>
                    </div>
                </article>

                <article class="card">
                    <img src="https://picsum.photos/seed/p21/400/300" alt="Board Game">
                    <div class="card-body">
                        <h4>Family Board Game</h4>
                        <p class="muted">2-6 players</p>
                        <div class="card-meta">
                            <p class="price">$22</p>
                            <div class="rating">★★★★☆</div>
                        </div>
                        <div class="card-actions">
                            <button class="btn secondary">View</button>
                            <button class="btn primary">Add to cart</button>
                        </div>
                    </div>
                </article>

                <article class="card">
                    <img src="https://picsum.photos/seed/p22/400/300" alt="Portable Charger">
                    <div class="card-body">
                        <h4>Power Bank 20k</h4>
                        <p class="muted">Fast-charge USB-C</p>
                        <div class="card-meta">
                            <p class="price">$39</p>
                            <div class="rating">★★★★☆</div>
                        </div>
                        <div class="card-actions">
                            <button class="btn secondary">View</button>
                            <button class="btn primary">Add to cart</button>
                        </div>
                    </div>
                </article>

            </div>
        </section>
    </main>
@endsection