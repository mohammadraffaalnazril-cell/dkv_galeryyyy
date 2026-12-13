.admin-layout,
.student-layout {
    display: flex;
    flex: 1;
    min-height: 100vh;
}

.admin-sidebar,
.student-sidebar {
    position: sticky;
    top: 0;
    display: flex;
    flex: 0 0 270px;
    flex-direction: column;
    width: 270px;
    height: 100vh;
    padding: 22px 16px;
    overflow-y: auto;
    background: #1e1b4b;
    color: #cbd5e1;
    z-index: 1045;
}

.admin-sidebar-brand,
.admin-brand-link {
    display: flex;
    align-items: center;
}

.admin-sidebar-brand {
    justify-content: space-between;
    margin-bottom: 24px;
}

.admin-brand-link {
    gap: 10px;
    color: #ffffff;
    font-size: 1.1rem;
    font-weight: 700;
    text-decoration: none;
}

.admin-brand-link .logo-image {
    width: 40px;
    height: 40px;
}

.admin-sidebar-user {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 24px;
    padding: 12px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.06);
}

.admin-sidebar-user-details {
    min-width: 0;
}

.admin-user-avatar {
    width: 40px;
    height: 40px;
    flex: 0 0 40px;
    border: 2px solid rgba(199, 210, 254, 0.8);
    border-radius: 50%;
    object-fit: cover;
}

.admin-user-name {
    color: #ffffff;
    font-size: 0.88rem;
    font-weight: 700;
}

.admin-user-role {
    color: #a5b4fc;
    font-size: 0.75rem;
}

.admin-sidebar-nav {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.admin-nav-heading {
    margin: 0 10px 8px;
    color: #8187a8;
    font-size: 0.68rem;
    font-weight: 800;
    letter-spacing: 0.1em;
    text-transform: uppercase;
}

.admin-nav-heading-spaced {
    margin-top: 20px;
}

.admin-nav-link,
.admin-nav-sub-link {
    display: flex;
    min-height: 44px;
    align-items: center;
    gap: 12px;
    padding: 10px 12px;
    border-radius: 10px;
    color: #cbd5e1;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
    transition: background-color 0.18s ease, color 0.18s ease;
}

.admin-nav-link > i,
.admin-nav-sub-link > i {
    width: 20px;
    flex: 0 0 20px;
    font-size: 1rem;
    text-align: center;
}

.admin-nav-link:hover,
.admin-nav-sub-link:hover,
.admin-nav-link.active,
.admin-nav-sub-link.active {
    background: rgba(129, 140, 248, 0.2);
    color: #ffffff;
}

.admin-nav-sub-link {
    min-height: 38px;
    margin-left: 32px;
    padding: 8px 10px;
    color: #aab2ce;
    font-size: 0.82rem;
}

.admin-sidebar-bottom {
    display: grid;
    gap: 8px;
    margin-top: auto;
    padding-top: 20px;
}

.sidebar-website-link,
.admin-logout-button {
    display: flex;
    width: 100%;
    align-items: center;
    gap: 12px;
    padding: 11px 12px;
    border: 0;
    border-radius: 10px;
    background: transparent;
    color: #cbd5e1;
    font-size: 0.88rem;
    font-weight: 600;
    text-align: left;
    text-decoration: none;
    transition: background-color 0.18s ease, color 0.18s ease;
}

.sidebar-website-link:hover {
    background: rgba(255, 255, 255, 0.08);
    color: #ffffff;
}

.admin-logout-button {
    color: #fca5a5;
    cursor: pointer;
}

.admin-logout-button:hover {
    background: rgba(248, 113, 113, 0.12);
    color: #fecaca;
}

.admin-mobile-header {
    display: none;
    min-height: 58px;
    align-items: center;
    gap: 12px;
    padding: 10px 16px;
    border-bottom: 1px solid #e2e8f0;
    background: #ffffff;
}

.admin-sidebar-open,
.admin-sidebar-close {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    background: #ffffff;
    color: #312e81;
    font-size: 1.1rem;
}

.admin-sidebar-close {
    border-color: rgba(255, 255, 255, 0.14);
    background: rgba(255, 255, 255, 0.08);
    color: #ffffff;
}

.admin-mobile-title {
    color: #1e1b4b;
    font-size: 0.95rem;
    font-weight: 700;
}

.admin-main,
.student-main {
    display: flex;
    min-width: 0;
    flex: 1;
    flex-direction: column;
}

.admin-main-content,
.student-main-content {
    width: 100%;
}

.admin-sidebar-backdrop {
    display: none;
}

@media (max-width: 991.98px) {
    .admin-sidebar,
    .student-sidebar {
        position: fixed;
        top: 0;
        bottom: 0;
        left: 0;
        width: min(290px, 86vw);
        height: 100vh;
        transform: translateX(-100%);
        transition: transform 0.22s ease;
    }

    .admin-sidebar.is-open,
    .student-sidebar.is-open {
        transform: translateX(0);
    }

    .admin-sidebar-backdrop.is-open {
        position: fixed;
        inset: 0;
        display: block;
        border: 0;
        background: rgba(15, 23, 42, 0.55);
        z-index: 1040;
    }

    .admin-mobile-header {
        display: flex;
    }
}
