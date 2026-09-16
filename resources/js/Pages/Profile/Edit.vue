<script setup>
import { ref, computed } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import StoreLayout from '@/Layouts/StoreLayout.vue';

const page = usePage();
const user = computed(() => page.props.auth?.user || {});

const profileForm = useForm({
    name: user.value?.name || '',
    email: user.value?.email || '',
    phone: user.value?.phone || '',
    address: user.value?.address || '',
    city: user.value?.city || '',
    state: user.value?.state || '',
    pincode: user.value?.pincode || '',
    profile_photo: null,
});

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const avatarPreview = ref(null);

const onFileChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        profileForm.profile_photo = file;
        const reader = new FileReader();
        reader.onload = (event) => {
            avatarPreview.value = event.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const userInitial = computed(() => {
    return user.value?.name ? user.value.name.charAt(0).toUpperCase() : 'U';
});

const currentAvatarUrl = computed(() => {
    if (avatarPreview.value) return avatarPreview.value;
    if (!user.value?.profile_photo) return null;
    if (user.value.profile_photo.startsWith('http')) return user.value.profile_photo;
    if (user.value.profile_photo.startsWith('uploads/')) return '/' + user.value.profile_photo;
    return '/storage/' + user.value.profile_photo;
});

const submitProfile = () => {
    profileForm.transform((data) => ({
        ...data,
        _method: 'patch',
    })).post('/profile', {
        preserveScroll: true,
        onSuccess: () => {
            if (typeof window !== 'undefined' && window.showLuxuryToast) {
                window.showLuxuryToast('Profile Updated Successfully! ✨', 'Your personal details and address have been saved.', 'success');
            }
        },
    });
};

const submitPassword = () => {
    passwordForm.put('/password', {
        preserveScroll: true,
        onSuccess: () => {
            passwordForm.reset();
            if (typeof window !== 'undefined' && window.showLuxuryToast) {
                window.showLuxuryToast('Password Updated! 🔒', 'Your account security password has been changed.', 'success');
            }
        },
    });
};
</script>

<template>
    <StoreLayout>
        <Head title="My Profile & Shipping Address | Gifts and Wraps" />

        <section class="profile-page-wrapper">
            <div class="container-max">
                
                <!-- Hero Header Banner -->
                <div class="hero-banner-profile">
                    <div class="hero-banner-content">
                        <div class="hero-banner-left">
                            <span class="account-settings-badge">
                                <i class="fa-solid fa-user-gear text-amber-300 me-1"></i> Account Settings
                            </span>
                            <h1 class="hero-title">
                                Manage Profile & Address
                            </h1>
                            <p class="hero-subtitle">
                                Update your contact details, primary shipping address, and security credentials for seamless gift ordering.
                            </p>
                        </div>
                        <div class="hero-banner-right">
                            <div class="user-pill-card">
                                <img
                                    v-if="currentAvatarUrl"
                                    :src="currentAvatarUrl"
                                    :alt="user?.name"
                                    class="user-avatar-circle"
                                />
                                <div v-else class="user-avatar-circle-initial">
                                    {{ userInitial }}
                                </div>
                                <div class="user-pill-info">
                                    <span class="user-pill-name">{{ user?.name }}</span>
                                    <span class="user-pill-email">{{ user?.email }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Flash Status Alerts -->
                <div v-if="page.props.status === 'profile-updated'" class="status-alert status-alert-success">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-xl"></i>
                    <div>
                        <h6 class="font-extrabold text-emerald-900 m-0">Profile Updated Successfully!</h6>
                        <p class="text-emerald-700 text-xs m-0">Your profile details and delivery address have been saved.</p>
                    </div>
                </div>

                <div v-if="page.props.status === 'password-updated'" class="status-alert status-alert-success">
                    <i class="fa-solid fa-key text-emerald-600 text-xl"></i>
                    <div>
                        <h6 class="font-extrabold text-emerald-900 m-0">Password Changed Successfully!</h6>
                        <p class="text-emerald-700 text-xs m-0">Your security password has been updated.</p>
                    </div>
                </div>

                <!-- 2-Column Main Form Grid -->
                <div class="profile-grid-layout">
                    
                    <!-- Left Column: Personal Info & Shipping Address Form -->
                    <div class="profile-card-luxury">
                        <h3 class="card-heading">
                            <i class="fa-solid fa-id-card text-pink-700 me-2"></i> Personal Details & Address
                        </h3>
                        <p class="card-subheading">
                            This information will automatically pre-fill your gift checkout forms.
                        </p>

                        <form @submit.prevent="submitProfile">
                            
                            <!-- Profile Photo Upload -->
                            <div class="form-group mb-4">
                                <label class="form-label-luxury">
                                    Profile Picture <span class="label-optional">(Optional)</span>
                                </label>
                                <div class="photo-upload-box">
                                    <img
                                        v-if="currentAvatarUrl"
                                        :src="currentAvatarUrl"
                                        :alt="user?.name"
                                        class="preview-avatar-circle"
                                    />
                                    <div v-else class="preview-avatar-circle-initial">
                                        {{ userInitial }}
                                    </div>
                                    <div class="photo-upload-input-wrap">
                                        <input
                                            type="file"
                                            @change="onFileChange"
                                            accept="image/*"
                                            class="form-file-luxury"
                                        />
                                        <small class="photo-helper-text">
                                            <i class="fa-solid fa-circle-info text-pink-600 me-1"></i>
                                            Stored in storage/app/public/users. Formats: JPG, PNG, WEBP, GIF (Max 2MB)
                                        </small>
                                    </div>
                                </div>
                                <span v-if="profileForm.errors.profile_photo" class="text-error">
                                    {{ profileForm.errors.profile_photo }}
                                </span>
                            </div>

                            <!-- Full Name & Phone Row -->
                            <div class="form-row-2 mb-3">
                                <div class="form-group">
                                    <label class="form-label-luxury">
                                        Full Name <span class="text-rose-600">*</span>
                                    </label>
                                    <input
                                        v-model="profileForm.name"
                                        type="text"
                                        class="form-control-luxury"
                                        placeholder="Enter Your Full Name"
                                        required
                                    />
                                    <span v-if="profileForm.errors.name" class="text-error">
                                        {{ profileForm.errors.name }}
                                    </span>
                                </div>

                                <div class="form-group">
                                    <label class="form-label-luxury">Phone / Mobile Number</label>
                                    <input
                                        v-model="profileForm.phone"
                                        type="text"
                                        class="form-control-luxury"
                                        placeholder="Enter Your Mobile Number"
                                    />
                                    <span v-if="profileForm.errors.phone" class="text-error">
                                        {{ profileForm.errors.phone }}
                                    </span>
                                </div>
                            </div>

                            <!-- Email Address -->
                            <div class="form-group mb-3">
                                <label class="form-label-luxury">
                                    Email Address <span class="text-rose-600">*</span>
                                </label>
                                <input
                                    v-model="profileForm.email"
                                    type="email"
                                    class="form-control-luxury"
                                    placeholder="Enter Your Email Address"
                                    required
                                />
                                <span v-if="profileForm.errors.email" class="text-error">
                                    {{ profileForm.errors.email }}
                                </span>
                            </div>

                            <!-- Default Delivery Address -->
                            <div class="form-group mb-3">
                                <label class="form-label-luxury">Default Delivery Street Address</label>
                                <textarea
                                    v-model="profileForm.address"
                                    rows="3"
                                    class="form-control-luxury"
                                    placeholder="House no, Apartment/Building, Street, Landmark..."
                                ></textarea>
                                <span v-if="profileForm.errors.address" class="text-error">
                                    {{ profileForm.errors.address }}
                                </span>
                            </div>

                            <!-- City, State, Pincode Row -->
                            <div class="form-row-3 mb-4">
                                <div class="form-group">
                                    <label class="form-label-luxury">City / District</label>
                                    <input
                                        v-model="profileForm.city"
                                        type="text"
                                        class="form-control-luxury"
                                        placeholder="Enter Your City / District"
                                    />
                                    <span v-if="profileForm.errors.city" class="text-error">
                                        {{ profileForm.errors.city }}
                                    </span>
                                </div>

                                <div class="form-group">
                                    <label class="form-label-luxury">State</label>
                                    <input
                                        v-model="profileForm.state"
                                        type="text"
                                        class="form-control-luxury"
                                        placeholder="Enter Your State"
                                    />
                                    <span v-if="profileForm.errors.state" class="text-error">
                                        {{ profileForm.errors.state }}
                                    </span>
                                </div>

                                <div class="form-group">
                                    <label class="form-label-luxury">Pincode</label>
                                    <input
                                        v-model="profileForm.pincode"
                                        type="text"
                                        maxlength="10"
                                        class="form-control-luxury"
                                        placeholder="Enter Your Pincode"
                                    />
                                    <span v-if="profileForm.errors.pincode" class="text-error">
                                        {{ profileForm.errors.pincode }}
                                    </span>
                                </div>
                            </div>

                            <!-- Save Button -->
                            <div class="pt-3">
                                <button
                                    type="submit"
                                    :disabled="profileForm.processing"
                                    class="btn-save-profile"
                                >
                                    <i class="fa-solid fa-floppy-disk me-2"></i>
                                    {{ profileForm.processing ? 'Saving...' : 'Save Profile Details' }}
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Right Column: Update Password Form -->
                    <div class="profile-card-luxury">
                        <h3 class="card-heading">
                            <i class="fa-solid fa-lock text-pink-700 me-2"></i> Update Password
                        </h3>
                        <p class="card-subheading">
                            Ensure your account is using a long, random password to stay secure.
                        </p>

                        <form @submit.prevent="submitPassword">
                            
                            <div class="form-group mb-3">
                                <label class="form-label-luxury">Current Password</label>
                                <input
                                    v-model="passwordForm.current_password"
                                    type="password"
                                    class="form-control-luxury"
                                    required
                                    autocomplete="current-password"
                                />
                                <span v-if="passwordForm.errors.current_password" class="text-error">
                                    {{ passwordForm.errors.current_password }}
                                </span>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label-luxury">New Password</label>
                                <input
                                    v-model="passwordForm.password"
                                    type="password"
                                    class="form-control-luxury"
                                    required
                                    autocomplete="new-password"
                                />
                                <span v-if="passwordForm.errors.password" class="text-error">
                                    {{ passwordForm.errors.password }}
                                </span>
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-label-luxury">Confirm New Password</label>
                                <input
                                    v-model="passwordForm.password_confirmation"
                                    type="password"
                                    class="form-control-luxury"
                                    required
                                    autocomplete="new-password"
                                />
                                <span v-if="passwordForm.errors.password_confirmation" class="text-error">
                                    {{ passwordForm.errors.password_confirmation }}
                                </span>
                            </div>

                            <div class="pt-2">
                                <button
                                    type="submit"
                                    :disabled="passwordForm.processing"
                                    class="btn-update-password"
                                >
                                    <i class="fa-solid fa-shield-halved me-2"></i>
                                    {{ passwordForm.processing ? 'Updating...' : 'Update Password' }}
                                </button>
                            </div>
                        </form>
                    </div>

                </div>

            </div>
        </section>
    </StoreLayout>
</template>

<style scoped>
.profile-page-wrapper {
    padding: 32px 0 60px;
    background-color: #f8fafc;
    min-height: calc(100vh - 300px);
}

.container-max {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 16px;
}

/* Hero Header */
.hero-banner-profile {
    background: linear-gradient(135deg, rgba(92, 24, 48, 0.90) 0%, rgba(142, 42, 78, 0.90) 100%),
        url('https://images.unsplash.com/photo-1549465220-1a8b9238cd48?auto=format&fit=crop&w=1600&q=80');
    background-size: cover;
    background-position: center;
    border-radius: 26px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 15px 35px rgba(142, 42, 78, 0.25);
    padding: 36px 44px;
    margin-bottom: 30px;
    color: #ffffff;
}

.hero-banner-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 24px;
}

.hero-banner-left {
    flex: 1;
    max-width: 720px;
}

.account-settings-badge {
    background: rgba(255, 255, 255, 0.2);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 6px 14px;
    border-radius: 50px;
    display: inline-block;
    font-weight: 700;
    font-size: 0.85rem;
    margin-bottom: 12px;
}

.hero-title {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 2.6rem;
    font-weight: 800;
    color: #ffffff;
    margin: 0 0 8px 0;
    line-height: 1.2;
}

.hero-subtitle {
    color: rgba(255, 255, 255, 0.88);
    font-size: 1.05rem;
    margin: 0;
    font-weight: 500;
    line-height: 1.5;
}

.hero-banner-right {
    flex-shrink: 0;
}

.user-pill-card {
    display: flex;
    align-items: center;
    gap: 16px;
}

.user-avatar-circle {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    object-fit: cover;
    border: 2.5px solid #ffffff;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.user-avatar-circle-initial {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background-color: #fbbf24;
    color: #0f172a;
    font-size: 26px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.user-pill-info {
    display: flex;
    flex-direction: column;
}

.user-pill-name {
    font-size: 1.45rem;
    font-weight: 800;
    color: #fde047;
    margin-bottom: 2px;
}

.user-pill-email {
    font-size: 0.82rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: rgba(255, 255, 255, 0.85);
}

/* Status Alert */
.status-alert {
    border-radius: 16px;
    padding: 16px 20px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 14px;
    background: #ecfdf5;
    border-left: 5px solid #10b981;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
}

/* 2-Column Grid Layout */
.profile-grid-layout {
    display: grid;
    grid-template-columns: 1.35fr 1fr;
    gap: 28px;
    align-items: start;
}

/* Luxury Card */
.profile-card-luxury {
    background: #ffffff;
    color: #0f172a;
    border: 1px solid #e2e8f0;
    border-radius: 24px;
    padding: 32px 30px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
}

.card-heading {
    font-size: 1.35rem;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 6px 0;
    display: flex;
    align-items: center;
}

.card-subheading {
    color: #64748b;
    font-size: 0.88rem;
    margin: 0 0 24px 0;
    font-weight: 500;
}

/* Form Styles */
.form-group {
    display: flex;
    flex-direction: column;
}

.form-label-luxury {
    font-weight: 700;
    color: #1e293b;
    font-size: 0.85rem;
    margin-bottom: 6px;
}

.label-optional {
    color: #64748b;
    font-weight: 400;
}

.form-control-luxury {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 14px;
    padding: 11px 16px;
    font-weight: 600;
    color: #0f172a;
    font-size: 0.9rem;
    transition: all 0.2s ease;
    width: 100%;
}

.form-control-luxury:focus {
    outline: none;
    border-color: #8e2a4e;
    box-shadow: 0 0 0 3px rgba(142, 42, 78, 0.15);
}

.form-row-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.form-row-3 {
    display: grid;
    grid-template-columns: 1.4fr 1.2fr 1fr;
    gap: 14px;
}

/* Photo Upload Box */
.photo-upload-box {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 14px 16px;
    border-radius: 18px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
}

.preview-avatar-circle {
    width: 58px;
    height: 58px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #8e2a4e;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    flex-shrink: 0;
}

.preview-avatar-circle-initial {
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background-color: #8e2a4e;
    color: #ffffff;
    font-size: 22px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.photo-upload-input-wrap {
    flex: 1;
    min-width: 0;
}

.form-file-luxury {
    display: block;
    width: 100%;
    font-size: 0.85rem;
    color: #475569;
}

.form-file-luxury::-webkit-file-upload-button {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 6px 14px;
    font-size: 0.82rem;
    font-weight: 600;
    color: #1e293b;
    cursor: pointer;
    margin-right: 12px;
    transition: all 0.2s ease;
}

.form-file-luxury::-webkit-file-upload-button:hover {
    background: #f1f5f9;
}

.photo-helper-text {
    display: block;
    color: #64748b;
    font-size: 0.76rem;
    font-weight: 500;
    margin-top: 6px;
}

.text-error {
    color: #e11d48;
    font-size: 0.78rem;
    font-weight: 600;
    margin-top: 4px;
}

/* Action Buttons */
.btn-save-profile {
    background: linear-gradient(135deg, #8e2a4e 0%, #5c1830 100%);
    color: #ffffff;
    border: none;
    border-radius: 50px;
    padding: 12px 34px;
    font-weight: 700;
    font-size: 0.92rem;
    cursor: pointer;
    box-shadow: 0 6px 18px rgba(142, 42, 78, 0.28);
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
}

.btn-save-profile:hover {
    background: linear-gradient(135deg, #a3325b 0%, #721e3d 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(142, 42, 78, 0.4);
}

.btn-update-password {
    border: 1.5px solid #8e2a4e;
    color: #8e2a4e;
    background: #ffffff;
    border-radius: 50px;
    padding: 11px 24px;
    font-weight: 700;
    font-size: 0.92rem;
    cursor: pointer;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.btn-update-password:hover {
    background: #8e2a4e;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(142, 42, 78, 0.2);
}

/* Responsive Media Queries */
@media (max-width: 991px) {
    .profile-grid-layout {
        grid-template-columns: 1fr;
    }
    .hero-banner-content {
        flex-direction: column;
        align-items: flex-start;
    }
    .hero-banner-profile {
        padding: 28px 24px;
    }
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 2.1rem;
    }
    .form-row-2,
    .form-row-3 {
        grid-template-columns: 1fr;
    }
}
</style>
