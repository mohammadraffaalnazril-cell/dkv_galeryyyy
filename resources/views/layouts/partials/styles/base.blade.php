:root {
    --dark-footer: #18113c;
}

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background-color: #f8fafc;
    background-image: url('{{ asset('images/wikrama-bg.jpg') }}');
    background-size: cover;
    background-position: center top;
    background-repeat: no-repeat;
    background-attachment: fixed;
    color: #1e293b;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

.dkv-surface {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(226, 232, 240, 0.95);
    border-radius: 20px;
    box-shadow: 0 10px 28px -10px rgba(30, 27, 75, 0.14);
}

.dkv-back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 1px solid rgba(226, 232, 240, 0.95);
    box-shadow: 0 4px 12px rgba(30, 27, 75, 0.08);
    color: #334155 !important;
    font-weight: 600;
    font-size: 0.875rem;
    text-decoration: none;
    transition: all 0.2s ease;
}

.dkv-back-link:hover {
    background: #ffffff;
    color: #4f46e5 !important;
    transform: translateX(-2px);
}

.dkv-pagination nav {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(226, 232, 240, 0.95);
    border-radius: 16px;
    padding: 12px 18px;
    box-shadow: 0 8px 20px -8px rgba(30, 27, 75, 0.12);
}

.dkv-pagination .pagination {
    margin-bottom: 0;
}

main .container > .mb-4:not(.dkv-surface):not(.row):not(form):has(h1, h2, h3, h4, h5, h6) {
    width: 100%;
    padding: 18px 22px;
    border-radius: 20px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(226, 232, 240, 0.95);
    box-shadow: 0 10px 28px -10px rgba(30, 27, 75, 0.14);
}

main .container > .mb-4:not(.dkv-surface):not(.row):not(form):has(h1, h2, h3, h4, h5, h6) h1,
main .container > .mb-4:not(.dkv-surface):not(.row):not(form):has(h1, h2, h3, h4, h5, h6) h2,
main .container > .mb-4:not(.dkv-surface):not(.row):not(form):has(h1, h2, h3, h4, h5, h6) h3,
main .container > .mb-4:not(.dkv-surface):not(.row):not(form):has(h1, h2, h3, h4, h5, h6) h4,
main .container > .mb-4:not(.dkv-surface):not(.row):not(form):has(h1, h2, h3, h4, h5, h6) h5,
main .container > .mb-4:not(.dkv-surface):not(.row):not(form):has(h1, h2, h3, h4, h5, h6) h6,
main .container > .mb-4:not(.dkv-surface):not(.row):not(form):has(h1, h2, h3, h4, h5, h6) p {
    background: transparent;
    box-shadow: none;
    padding: 0;
    border-radius: 0;
}

main .container > .mb-4:not(.dkv-surface):not(.row):not(form):has(h1, h2, h3, h4, h5, h6) p {
    margin-bottom: 0;
}
