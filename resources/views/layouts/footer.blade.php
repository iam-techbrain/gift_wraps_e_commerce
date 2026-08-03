<footer>
    <div class="container-max footer-grid">
        <div>
            <a class="brand image-brand footer-image-brand" href="{{ route('home') }}">
                <img src="{{ asset('assets/users/images/gifts-and-wraps-logo.png') }}" alt="Gifts and Wraps" />
            </a>
            <p>Beautiful gifts for beautiful moments—curated, personalized and delivered with care.</p>
        </div>
        <div>
            <h4>Explore</h4>
            <a href="{{ route('products.index') }}">All Gifts</a>
            <a href="{{ route('categories.index') }}">Categories</a>
        </div>
        <div>
            <h4>Customer Care</h4>
            <a href="{{ route('orders.index') }}">My Orders</a>
            <a href="{{ route('orders.index') }}">Track Order</a>
        </div>
        <div>
            <h4>Stay in the loop</h4>
            <p>Get gift ideas and exclusive offers.</p>
            <form data-newsletter class="newsletter">
                <input required type="email" placeholder="Email address" />
                <button type="submit">Join</button>
            </form>
        </div>
    </div>
    <div class="copyright text-center py-3">© 2026 Gifts and Wraps. All rights reserved.</div>
</footer>
