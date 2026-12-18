/* ============================================
   35 FRAMES BLOG DATA LAYER — API based
   ============================================ */

const BlogDB = (() => {
    const API = '/api';

    // ── Helpers ──────────────────────────────────

    async function apiFetch(endpoint, options = {}) {
        try {
            const res = await fetch(API + endpoint, {
                credentials: 'include',
                headers: { 'Content-Type': 'application/json', ...(options.headers || {}) },
                ...options
            });
            const data = await res.json();
            return { ok: res.ok, status: res.status, data };
        } catch (e) {
            return { ok: false, status: 0, data: { error: 'Network error' } };
        }
    }

    // ── Auth ─────────────────────────────────────

    async function login(user, pass) {
        const r = await apiFetch('/auth.php?action=login', {
            method: 'POST',
            body: JSON.stringify({ username: user, password: pass })
        });
        return r.ok && r.data.success;
    }

    async function logout() {
        await apiFetch('/auth.php?action=logout');
    }

    async function isLoggedIn() {
        const r = await apiFetch('/auth.php?action=check');
        return r.ok && r.data.logged_in;
    }

    async function requireAuth() {
        const ok = await isLoggedIn();
        if (!ok) window.location.href = '/admin/index.html';
    }

    // ── Posts ─────────────────────────────────────

    async function getPublishedPosts(category = '') {
        let url = '/posts.php?action=list&status=published';
        if (category) url += '&category=' + encodeURIComponent(category);
        const r = await apiFetch(url);
        return r.ok ? r.data : [];
    }

    async function getPostsByCategory(cat) {
        return getPublishedPosts(cat);
    }

    async function getPosts() {
        const r = await apiFetch('/posts.php?action=all');
        return r.ok ? r.data : [];
    }

    async function getPost(id) {
        const r = await apiFetch('/posts.php?action=all');
        if (!r.ok) return null;
        return r.data.find(p => p.id === id) || null;
    }

    async function getPostBySlug(slug) {
        const r = await apiFetch('/posts.php?action=get&slug=' + encodeURIComponent(slug));
        return r.ok ? r.data : null;
    }

    async function createPost(data) {
        const r = await apiFetch('/posts.php?action=create', {
            method: 'POST',
            body: JSON.stringify(mapToAPI(data))
        });
        if (!r.ok) return null;
        return { ...data, id: r.data.id, slug: r.data.slug };
    }

    async function updatePost(id, data) {
        const r = await apiFetch('/posts.php?action=update&id=' + encodeURIComponent(id), {
            method: 'POST',
            body: JSON.stringify(mapToAPI(data))
        });
        return r.ok ? { ...data, id } : null;
    }

    async function deletePost(id) {
        await apiFetch('/posts.php?action=delete&id=' + encodeURIComponent(id), { method: 'POST', body: JSON.stringify({}) });
    }

    async function incrementViews(id) {
        await apiFetch('/posts.php?action=view&id=' + encodeURIComponent(id), { method: 'POST', body: JSON.stringify({}) });
    }

    async function toggleStatus(id, newStatus) {
        await apiFetch('/posts.php?action=toggle&id=' + encodeURIComponent(id), {
            method: 'POST',
            body: JSON.stringify({ status: newStatus })
        });
    }

    async function getCategories() {
        const posts = await getPublishedPosts();
        const cats = {};
        posts.forEach(p => { if (p.category) cats[p.category] = (cats[p.category] || 0) + 1; });
        return Object.entries(cats).map(([name, count]) => ({ name, count }));
    }

    // Map frontend field names to what API expects
    function mapToAPI(d) {
        return {
            title:          d.title          || '',
            slug:           d.slug           || '',
            category:       d.category       || '',
            tags:           d.tags           || [],
            status:         d.status         || 'draft',
            coverImage:     d.cover_image    || d.coverImage || '',
            excerpt:        d.excerpt        || '',
            content:        d.content        || '',
            seoTitle:       d.seo_title      || d.seoTitle || '',
            seoDescription: d.seo_description|| d.seoDescription || '',
            canonical:      d.canonical      || '',
            ogImage:        d.og_image       || d.ogImage || '',
            focusKeyword:   d.focus_keyword  || d.focusKeyword || '',
            h1:             d.h1             || d.title || '',
            schema:         d.schema_type    || d.schema || 'Article',
            author:         d.author         || '35 Frames Photography'
        };
    }

    // ── Image Upload ─────────────────────────────

    async function uploadImage(file) {
        const loggedIn = await isLoggedIn();
        if (!loggedIn) return { error: 'Not authenticated' };

        const formData = new FormData();
        formData.append('file', file);

        try {
            const res = await fetch(API + '/upload.php', {
                method: 'POST',
                credentials: 'include',
                body: formData
            });
            const data = await res.json();
            if (data.success) return { path: data.path, url: data.url };
            return { error: data.error || 'Upload failed' };
        } catch (e) {
            return { error: 'Network error during upload' };
        }
    }

    // ── Enquiries ─────────────────────────────────

    async function getEnquiries() {
        const r = await apiFetch('/enquiries.php?action=list');
        return r.ok ? r.data : [];
    }

    async function saveEnquiry(data) {
        const r = await apiFetch('/enquiries.php?action=save', {
            method: 'POST',
            body: JSON.stringify(data)
        });
        return r.ok ? r.data : null;
    }

    async function markEnquiryRead(id) {
        await apiFetch('/enquiries.php?action=read&id=' + encodeURIComponent(id), { method: 'POST', body: JSON.stringify({}) });
    }

    async function deleteEnquiry(id) {
        await apiFetch('/enquiries.php?action=delete&id=' + encodeURIComponent(id), { method: 'POST', body: JSON.stringify({}) });
    }

    async function getUnreadCount() {
        const r = await apiFetch('/enquiries.php?action=stats');
        return r.ok ? (r.data.unread || 0) : 0;
    }

    async function getEnquiryStats() {
        const r = await apiFetch('/enquiries.php?action=stats');
        return r.ok ? r.data : { unread: 0, calls: 0, whatsapp: 0, forms: 0 };
    }

    async function markAllRead() {
        await apiFetch('/enquiries.php?action=read_all', { method: 'POST', body: JSON.stringify({}) });
    }

    async function deleteAllEnquiries() {
        await apiFetch('/enquiries.php?action=delete_all', { method: 'POST', body: JSON.stringify({}) });
    }

    // ── Home Images ───────────────────────────────

    const DEFAULT_HOME_IMAGES = {
        hero: [
            { id:'hero_0', label:'Hero Slide 1', src:'assets/images/engagement/Engagement-9.JPG' },
            { id:'hero_1', label:'Hero Slide 2', src:'assets/images/kids/kid-9.jpg' },
            { id:'hero_2', label:'Hero Slide 3', src:'assets/images/corporate/corporate-4.JPG' }
        ],
        services: [
            { id:'svc_0', label:'Services — Wedding',    src:'assets/images/wedding/wedding-1.JPG' },
            { id:'svc_1', label:'Services — Couple',     src:'assets/images/couple/Couple-10.JPG' },
            { id:'svc_2', label:'Services — Engagement', src:'assets/images/WhatsApp_Image_2025-11-11_at_14_36_28__5_.jpeg' },
            { id:'svc_3', label:'Services — Kids',       src:'assets/images/engagement/Engagement-1.JPG' },
            { id:'svc_4', label:'Services — Corporate',  src:'assets/images/corporate/corporate-22.JPG' },
            { id:'svc_5', label:'Services — Maternity 1',src:'assets/images/35F00173.JPG' },
            { id:'svc_6', label:'Services — Maternity 2',src:'assets/images/kids/kid-30.jpg' },
            { id:'svc_7', label:'Services — Maternity 3',src:'assets/images/WhatsApp_Image_2025-11-11_at_14_36_28__3_.jpeg' },
            { id:'svc_8', label:'Services — Couple 2',   src:'assets/images/WhatsApp_Image_2025-11-11_at_14_36_28__7_.jpeg' }
        ],
        gallery: [
            { id:'gal_0', label:'Gallery 1',  src:'assets/images/birthday/birthday-6.jpg' },
            { id:'gal_1', label:'Gallery 2',  src:'assets/images/family/family-10.JPG' },
            { id:'gal_2', label:'Gallery 3',  src:'assets/images/corporate/corporate-12.JPG' },
            { id:'gal_3', label:'Gallery 4',  src:'assets/images/engagement/Engagement-1.JPG' },
            { id:'gal_4', label:'Gallery 5',  src:'assets/images/WhatsApp_Image_2025-11-11_at_14_36_28__3_.jpeg' },
            { id:'gal_5', label:'Gallery 6',  src:'assets/images/WhatsApp_Image_2025-11-11_at_14_36_28__4_.jpeg' },
            { id:'gal_6', label:'Gallery 7',  src:'assets/images/35F00167.JPG' },
            { id:'gal_7', label:'Gallery 8',  src:'assets/images/05.jpg' },
            { id:'gal_8', label:'Gallery 9',  src:'assets/images/35F00173.JPG' },
            { id:'gal_9', label:'Gallery 10', src:'assets/images/WhatsApp_Image_2025-11-11_at_14_36_28__5_.jpeg' },
            { id:'gal_10',label:'Gallery 11', src:'assets/images/WhatsApp_Image_2025-11-11_at_14_36_28__7_.jpeg' }
        ],
        about: [
            { id:'abt_0', label:'About Section', src:'assets/images/family/family-8.JPG' }
        ]
    };

    async function getHomeImages() {
        const r = await apiFetch('/home_images.php?action=list');
        if (r.ok && r.data && Object.keys(r.data).length) return r.data;
        return JSON.parse(JSON.stringify(DEFAULT_HOME_IMAGES));
    }

    async function saveHomeImages(data) {
        // home_images API updates individual images, no bulk save needed
    }

    async function updateHomeImage(id, src) {
        await apiFetch('/home_images.php?action=update', {
            method: 'POST',
            body: JSON.stringify({ id, src })
        });
    }

    async function resetHomeImages() {
        await apiFetch('/home_images.php?action=reset', { method: 'POST', body: JSON.stringify({}) });
    }

    // ── Utilities ─────────────────────────────────

    function slugify(text) {
        return text.toLowerCase()
            .replace(/[^\w\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/--+/g, '-')
            .trim();
    }

    function formatDate(iso) {
        if (!iso) return '';
        const d = new Date(iso);
        if (isNaN(d)) return '';
        return d.toLocaleDateString('en-IN', { day: 'numeric', month: 'long', year: 'numeric' });
    }

    function readTime(content) {
        const words = (content || '').replace(/<[^>]*>/g, '').split(/\s+/).filter(Boolean).length;
        return Math.max(1, Math.ceil(words / 200)) + ' min read';
    }

    function excerpt(content, len = 160) {
        const text = (content || '').replace(/<[^>]*>/g, '').replace(/\s+/g, ' ').trim();
        return text.length <= len ? text : text.slice(0, len).replace(/\s+\S*$/, '') + '...';
    }

    function getUploadedImageSrc(path) { return path; }

    function seedSamplePosts() { /* no-op: server handles data */ }

    return {
        login, logout, isLoggedIn, requireAuth,
        getPosts, getPost, getPostBySlug, createPost, updatePost, deletePost, toggleStatus,
        getPublishedPosts, getPostsByCategory, getCategories, incrementViews,
        slugify, formatDate, readTime, excerpt, seedSamplePosts,
        getEnquiries, saveEnquiry, markEnquiryRead, deleteEnquiry, getUnreadCount,
        getEnquiryStats, markAllRead, deleteAllEnquiries,
        getHomeImages, saveHomeImages, updateHomeImage, resetHomeImages,
        uploadImage, getUploadedImageSrc
    };
})();
