/**
 * Central Page Banners Configuration
 * Sabhi page ke banners ka text, image, aur settings yahan se ek jagah se manage hoti hain.
 * 
 * Options:
 * - badge: Chhota pill badge ka text
 * - badgeIcon: FontAwesome icon class (jaise: 'fa-solid fa-sparkles')
 * - title: Main heading
 * - subtitle: Description text
 * - hasImage: true (image dikhana hai) ya false (sirf red/maroon gradient dikhana hai)
 * - image: Background image ka URL ya path (jaise: '/assets/images/your_image.jpg')
 * - buttonText: Optional button text
 * - buttonLink: Optional button link URL
 * - buttonIcon: Optional button icon class
 */

export const pageBanners = {
    // 1. Products / Catalog Page
    products: {
        badge: 'Catalog',
        badgeIcon: 'fa-solid fa-sparkles',
        title: 'Discover Luxury Gifts & Hampers',
        subtitle: 'Carefully curated with artisanal chocolates, gourmet goodies, scented candles, and signature gift wrapping.',
        hasImage: true,
        image: '/uploads/banners/1793764195_6aeaab63c486d.webp',
        buttonText: '',
        buttonLink: '',
        buttonIcon: '',
    },

    // 2. Services Page
    services: {
        badge: 'Bespoke & Corporate Offerings',
        badgeIcon: 'fa-solid fa-bell-concierge',
        title: 'Our Premium Gifting Services',
        subtitle: 'From luxury gift wraps and personalized hampers to corporate bulk gifting and express delivery — we craft unforgettable gifting experiences.',
        hasImage: true,
        image: '/assets/images/page_banner_default.jpg',
        buttonText: 'Book a Consultation',
        buttonLink: '',
        buttonIcon: 'fa-solid fa-paper-plane',
    },

    // 3. Categories Page
    categories: {
        badge: 'Catalog Collections',
        badgeIcon: 'fa-solid fa-layer-group',
        title: 'Shop by Category',
        subtitle: 'Find the perfect present for birthdays, anniversaries, corporate celebrations, and festive moments.',
        hasImage: true,
        image: '/assets/images/page_banner_default.jpg',
        buttonText: 'Browse All Gifts',
        buttonLink: '/products',
        buttonIcon: 'fa-solid fa-gift',
    },

    // 4. Wishlist Page
    wishlist: {
        badge: 'Favorites',
        badgeIcon: 'fa-solid fa-heart',
        title: 'My Curated Wishlist',
        subtitle: 'Your saved luxury gifts, bespoke hampers, and floral keepsakes ready for whenever you want to celebrate.',
        hasImage: true,
        image: '/assets/images/page_banner_default.jpg',
        buttonText: '',
        buttonLink: '',
        buttonIcon: '',
    },

    // 5. Orders Page
    orders: {
        badge: 'Customer Portal',
        badgeIcon: 'fa-solid fa-box-open',
        title: 'My Orders & Tracking',
        subtitle: 'Track the live delivery progress and history of your handcrafted gifts and hampers.',
        hasImage: true,
        image: '/assets/images/page_banner_default.jpg',
        buttonText: '',
        buttonLink: '',
        buttonIcon: '',
    },

    // 6. Cart Page
    cart: {
        badge: 'Your Shopping Bag',
        badgeIcon: 'fa-solid fa-bag-shopping',
        title: 'Review & Complete Your Gift Bag',
        subtitle: 'Handcrafted packaging, complimentary gift wrapping, and instant express delivery across India.',
        hasImage: true,
        image: '/assets/images/page_banner_default.jpg',
        buttonText: 'Add More Gifts',
        buttonLink: '/products',
        buttonIcon: 'fa-solid fa-plus',
    },

    // 7. Dashboard (My Account) Page
    dashboard: {
        badge: 'Your Gifting Dashboard',
        badgeIcon: 'fa-solid fa-crown',
        title: 'My Account',
        subtitle: 'Manage your orders, saved luxury gifts, cart items, and profile settings.',
        hasImage: true,
        image: '/assets/images/page_banner_default.jpg',
        buttonText: 'Account Settings',
        buttonLink: '/profile/edit',
        buttonIcon: 'fa-solid fa-gear',
    },
};
