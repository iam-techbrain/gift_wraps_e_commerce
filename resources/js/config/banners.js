/**
 * Central Page Banners Configuration
 * =========================================================================
 * Sabhi pages ke banners ka text, image, background color, opacity,
 * height, width aur styling ab aap yahan se ek hi jagah se control kar sakte hain!
 * 
 * 🛠️ AVAILABLE SETTINGS (Har page ke liye):
 * -------------------------------------------------------------------------
 * - title              : Main heading text
 * - subtitle           : Description paragraph text
 * - badge              : Top small pill badge ka text (optional)
 * - badgeIcon          : Badge icon class (e.g. 'fa-solid fa-sparkles')
 * 
 * 🖼️ IMAGE & BACKGROUND:
 * - hasImage           : true (background image dikhana hai) ya false (sirf solid/gradient color)
 * - image              : Image ka URL / path (e.g. '/uploads/banners/xyz.webp' ya '/assets/images/xyz.jpg')
 * - bgColor            : Base background color ya gradient (jab hasImage: false ho ya image load na ho)
 * - overlayColor       : Image ke upar ka color ya gradient:
 *                        • Horizontal Vignette (Best for banners with product on right):
 *                          'linear-gradient(90deg, rgba(22, 4, 11, 0.92) 0%, rgba(22, 4, 11, 0.70) 38%, rgba(22, 4, 11, 0.15) 62%, transparent 100%)'
 *                        • Uniform tint: '#5c1830', '#000000', ya 'rgba(0,0,0,0.5)'
 * - overlayOpacity     : Overlay ka dhundhlapan (0 se 1 tak):
 *                        • 0    = Koi overlay nahi (Image 100% original, bright dikhegi)
 *                        • 0.40 = Halka tint
 *                        • 1.0  = Full gradient fidelity (Horizontal gradient ke liye best)
 * - backgroundPosition : Image position (e.g. 'center', 'center top', 'center bottom')
 * - backgroundSize     : Image size (e.g. 'cover', 'contain')
 * 
 * 📐 DIMENSIONS (HEIGHT & WIDTH):
 * - minHeight          : Banner ki minimum height (e.g. '280px', '320px', '360px')
 * - height             : Exact height (e.g. 'auto' ya '300px')
 * - width              : Banner ki width (e.g. '100%')
 * - maxWidth           : Banner ki maximum width (e.g. '100%' ya '1280px')
 * - textMaxWidth       : Text block ki max-width (e.g. '520px') taaki right side ke products par text na chadhhe
 * - glassCard          : true (text ke peeche luxury frosted glass card ban jayega) ya false
 * - borderRadius       : Corners ki roundness (e.g. '28px', '32px', '16px')
 * - padding            : Andar ka padding (e.g. '42px 48px')
 * 
 * 🔘 BUTTON (Optional):
 * - buttonText         : Action button text
 * - buttonLink         : Button click karne par URL
 * - buttonIcon         : Button icon class
 * =========================================================================
 */

export const defaultBannerConfig = {
    hasImage: false,
    image: '',
    bgColor: 'linear-gradient(135deg, #5c1830 0%, #8e2a4e 100%)',
    overlayColor: 'linear-gradient(90deg, rgba(22, 4, 11, 0.90) 0%, rgba(22, 4, 11, 0.65) 45%, rgba(22, 4, 11, 0.12) 75%, transparent 100%)',
    overlayOpacity: 1,
    minHeight: '280px',
    height: 'auto',
    width: '100%',
    maxWidth: '100%',
    textMaxWidth: '520px',
    glassCard: false,
    borderRadius: '28px',
    backgroundPosition: 'center',
    backgroundSize: 'cover',
    padding: '42px 48px',
};

export const pageBanners = {
    // ---------------------------------------------------------------------
    // 1. PRODUCTS / CATALOG PAGE (/products)
    // ---------------------------------------------------------------------
    products: {
        badge: 'Catalog',
        badgeIcon: 'fa-solid fa-sparkles',
        title: 'Discover Luxury Gifts & Hampers',
        subtitle: 'Carefully curated with artisanal chocolates, gourmet goodies, scented candles, and signature gift wrapping.',
        
        // 🖼️ Image & Background:
        hasImage: true,
        image: '/uploads/banners/1793764195_6aeaab63c486d.webp',
        bgColor: 'linear-gradient(135deg, #5c1830 0%, #8e2a4e 100%)',
        // 🎨 Left dark vignette taaki left ka text super crisp padha jaye aur right ke saare products 100% bright & clear dikhein:
        overlayColor: 'linear-gradient(90deg, rgba(22, 4, 11, 0.93) 0%, rgba(22, 4, 11, 0.72) 36%, rgba(22, 4, 11, 0.15) 60%, transparent 100%)',
        overlayOpacity: 1,
        backgroundPosition: 'center',
        backgroundSize: 'cover',
        
        // 📐 Height & Width:
        minHeight: '350px', // ✨ Shaandaar expansive luxury height
        height: 'auto',
        width: '100%',
        maxWidth: '100%',
        textMaxWidth: '520px', // 👈 Text right side ke products par nahi chadhega
        glassCard: false,
        borderRadius: '28px',
        padding: '44px 50px',
        
        // 🔘 Button:
        buttonText: '',
        buttonLink: '',
        buttonIcon: '',
    },

    // ---------------------------------------------------------------------
    // 2. SERVICES PAGE (/services)
    // ---------------------------------------------------------------------
    services: {
        badge: 'Bespoke & Corporate Offerings',
        badgeIcon: 'fa-solid fa-bell-concierge',
        title: 'Our Premium Gifting Services',
        subtitle: 'From luxury gift wraps and personalized hampers to corporate bulk gifting and express delivery — we craft unforgettable gifting experiences.',
        
        // 🖼️ Image & Background:
        hasImage: true,
        image: '/uploads/banners/1793764195_6aeaab63c486d.webp',
        bgColor: 'linear-gradient(135deg, #5c1830 0%, #8e2a4e 100%)',
        overlayColor: 'linear-gradient(90deg, rgba(22, 4, 11, 0.90) 0%, rgba(22, 4, 11, 0.65) 45%, rgba(22, 4, 11, 0.15) 75%, transparent 100%)',
        overlayOpacity: 1,
        backgroundPosition: 'center',
        backgroundSize: 'cover',
        
        // 📐 Height & Width:
        minHeight: '350px',
        height: 'auto',
        width: '100%',
        maxWidth: '100%',
        textMaxWidth: '540px',
        glassCard: false,
        borderRadius: '28px',
        padding: '42px 48px',
        
        // 🔘 Button:
        buttonText: 'Book a Consultation',
        buttonLink: '',
        buttonIcon: 'fa-solid fa-paper-plane',
    },

    // ---------------------------------------------------------------------
    // 3. CATEGORIES PAGE (/categories)
    // ---------------------------------------------------------------------
    categories: {
        badge: 'Catalog Collections',
        badgeIcon: 'fa-solid fa-layer-group',
        title: 'Shop by Category',
        subtitle: 'Find the perfect present for birthdays, anniversaries, corporate celebrations, and festive moments.',
        
        // 🖼️ Image & Background:
        hasImage: true,
        image: '/assets/images/page_banner_default.jpg',
        bgColor: 'linear-gradient(135deg, #5c1830 0%, #8e2a4e 100%)',
        overlayColor: 'linear-gradient(90deg, rgba(22, 4, 11, 0.90) 0%, rgba(22, 4, 11, 0.65) 45%, rgba(22, 4, 11, 0.15) 75%, transparent 100%)',
        overlayOpacity: 1,
        backgroundPosition: 'center',
        backgroundSize: 'cover',
        
        // 📐 Height & Width:
        minHeight: '280px',
        height: 'auto',
        width: '100%',
        maxWidth: '100%',
        textMaxWidth: '540px',
        glassCard: false,
        borderRadius: '28px',
        padding: '42px 48px',
        
        // 🔘 Button:
        buttonText: 'Browse All Gifts',
        buttonLink: '/products',
        buttonIcon: 'fa-solid fa-gift',
    },

    // ---------------------------------------------------------------------
    // 4. WISHLIST PAGE (/wishlist)
    // ---------------------------------------------------------------------
    wishlist: {
        badge: 'Favorites',
        badgeIcon: 'fa-solid fa-heart',
        title: 'My Curated Wishlist',
        subtitle: 'Your saved luxury gifts, bespoke hampers, and floral keepsakes ready for whenever you want to celebrate.',
        
        // 🖼️ Image & Background:
        hasImage: true,
        image: '/assets/images/page_banner_default.jpg',
        bgColor: 'linear-gradient(135deg, #5c1830 0%, #8e2a4e 100%)',
        overlayColor: 'linear-gradient(90deg, rgba(22, 4, 11, 0.90) 0%, rgba(22, 4, 11, 0.65) 45%, rgba(22, 4, 11, 0.15) 75%, transparent 100%)',
        overlayOpacity: 1,
        backgroundPosition: 'center',
        backgroundSize: 'cover',
        
        // 📐 Height & Width:
        minHeight: '260px',
        height: 'auto',
        width: '100%',
        maxWidth: '100%',
        textMaxWidth: '540px',
        glassCard: false,
        borderRadius: '28px',
        padding: '40px 48px',
        
        // 🔘 Button:
        buttonText: '',
        buttonLink: '',
        buttonIcon: '',
    },

    // ---------------------------------------------------------------------
    // 5. ORDERS PAGE (/orders)
    // ---------------------------------------------------------------------
    orders: {
        badge: 'Customer Portal',
        badgeIcon: 'fa-solid fa-box-open',
        title: 'My Orders & Tracking',
        subtitle: 'Track the live delivery progress and history of your handcrafted gifts and hampers.',
        
        // 🖼️ Image & Background:
        hasImage: true,
        image: '/assets/images/page_banner_default.jpg',
        bgColor: 'linear-gradient(135deg, #5c1830 0%, #8e2a4e 100%)',
        overlayColor: 'linear-gradient(90deg, rgba(22, 4, 11, 0.90) 0%, rgba(22, 4, 11, 0.65) 45%, rgba(22, 4, 11, 0.15) 75%, transparent 100%)',
        overlayOpacity: 1,
        backgroundPosition: 'center',
        backgroundSize: 'cover',
        
        // 📐 Height & Width:
        minHeight: '260px',
        height: 'auto',
        width: '100%',
        maxWidth: '100%',
        textMaxWidth: '540px',
        glassCard: false,
        borderRadius: '28px',
        padding: '40px 48px',
        
        // 🔘 Button:
        buttonText: '',
        buttonLink: '',
        buttonIcon: '',
    },

    // ---------------------------------------------------------------------
    // 6. CART PAGE (/cart)
    // ---------------------------------------------------------------------
    cart: {
        badge: 'Your Shopping Bag',
        badgeIcon: 'fa-solid fa-bag-shopping',
        title: 'Review & Complete Your Gift Bag',
        subtitle: 'Handcrafted packaging, complimentary gift wrapping, and instant express delivery across India.',
        
        // 🖼️ Image & Background:
        hasImage: true,
        image: '/assets/images/page_banner_default.jpg',
        bgColor: 'linear-gradient(135deg, #5c1830 0%, #8e2a4e 100%)',
        overlayColor: 'linear-gradient(90deg, rgba(22, 4, 11, 0.90) 0%, rgba(22, 4, 11, 0.65) 45%, rgba(22, 4, 11, 0.15) 75%, transparent 100%)',
        overlayOpacity: 1,
        backgroundPosition: 'center',
        backgroundSize: 'cover',
        
        // 📐 Height & Width:
        minHeight: '260px',
        height: 'auto',
        width: '100%',
        maxWidth: '100%',
        textMaxWidth: '540px',
        glassCard: false,
        borderRadius: '28px',
        padding: '40px 48px',
        
        // 🔘 Button:
        buttonText: 'Add More Gifts',
        buttonLink: '/products',
        buttonIcon: 'fa-solid fa-plus',
    },

    // ---------------------------------------------------------------------
    // 7. DASHBOARD (MY ACCOUNT) PAGE (/dashboard)
    // ---------------------------------------------------------------------
    dashboard: {
        badge: 'Your Gifting Dashboard',
        badgeIcon: 'fa-solid fa-crown',
        title: 'My Account',
        subtitle: 'Manage your orders, saved luxury gifts, cart items, and profile settings.',
        
        // 🖼️ Image & Background:
        hasImage: true,
        image: '/assets/images/page_banner_default.jpg',
        bgColor: 'linear-gradient(135deg, #5c1830 0%, #8e2a4e 100%)',
        overlayColor: 'linear-gradient(90deg, rgba(22, 4, 11, 0.90) 0%, rgba(22, 4, 11, 0.65) 45%, rgba(22, 4, 11, 0.15) 75%, transparent 100%)',
        overlayOpacity: 1,
        backgroundPosition: 'center',
        backgroundSize: 'cover',
        
        // 📐 Height & Width:
        minHeight: '260px',
        height: 'auto',
        width: '100%',
        maxWidth: '100%',
        textMaxWidth: '540px',
        glassCard: false,
        borderRadius: '28px',
        padding: '40px 48px',
        
        // 🔘 Button:
        buttonText: 'Account Settings',
        buttonLink: '/profile/edit',
        buttonIcon: 'fa-solid fa-gear',
    },

    // ---------------------------------------------------------------------
    // 8. PRIVACY POLICY PAGE (/privacy-policy)
    // ---------------------------------------------------------------------
    privacy: {
        badge: 'Trust & Transparency',
        badgeIcon: 'fa-solid fa-shield-halved',
        title: 'Privacy Policy',
        subtitle: 'Learn how Gifts & Wraps safeguards your personal details, custom gift photographs, and transaction data.',
        
        // 🖼️ Image & Background:
        hasImage: true,
        image: '/assets/images/page_banner_default.jpg',
        bgColor: 'linear-gradient(135deg, #5c1830 0%, #8e2a4e 100%)',
        overlayColor: 'linear-gradient(90deg, rgba(22, 4, 11, 0.92) 0%, rgba(22, 4, 11, 0.70) 45%, rgba(22, 4, 11, 0.15) 75%, transparent 100%)',
        overlayOpacity: 1,
        backgroundPosition: 'center',
        backgroundSize: 'cover',
        
        // 📐 Height & Width:
        minHeight: '260px',
        height: 'auto',
        width: '100%',
        maxWidth: '100%',
        textMaxWidth: '540px',
        glassCard: false,
        borderRadius: '28px',
        padding: '40px 48px',
        
        // 🔘 Button:
        buttonText: 'Contact Support',
        buttonLink: 'https://wa.me/918847764659?text=Hello%20I%20have%20a%20question%20regarding%20privacy%20policy',
        buttonIcon: 'fa-brands fa-whatsapp',
    },

    // ---------------------------------------------------------------------
    // 9. TERMS & CONDITIONS PAGE (/terms-and-conditions)
    // ---------------------------------------------------------------------
    terms: {
        badge: 'Customer Agreement',
        badgeIcon: 'fa-solid fa-file-contract',
        title: 'Terms & Conditions',
        subtitle: 'Please review our service agreement, customized orders policy, shipping guidelines, and refund terms.',
        
        // 🖼️ Image & Background:
        hasImage: true,
        image: '/assets/images/page_banner_default.jpg',
        bgColor: 'linear-gradient(135deg, #5c1830 0%, #8e2a4e 100%)',
        overlayColor: 'linear-gradient(90deg, rgba(22, 4, 11, 0.92) 0%, rgba(22, 4, 11, 0.70) 45%, rgba(22, 4, 11, 0.15) 75%, transparent 100%)',
        overlayOpacity: 1,
        backgroundPosition: 'center',
        backgroundSize: 'cover',
        
        // 📐 Height & Width:
        minHeight: '260px',
        height: 'auto',
        width: '100%',
        maxWidth: '100%',
        textMaxWidth: '540px',
        glassCard: false,
        borderRadius: '28px',
        padding: '40px 48px',
        
        // 🔘 Button:
        buttonText: 'Shop Gifts',
        buttonLink: '/products',
        buttonIcon: 'fa-solid fa-gift',
    },
};
