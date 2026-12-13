.category-pill {
    display: inline-block;
    padding: 8px 20px;
    border-radius: 50px;
    background: #ffffff;
    color: #64748b;
    font-weight: 600;
    font-size: 0.88rem;
    border: 1px solid #e2e8f0;
    text-decoration: none;
    transition: all 0.2s;
}

.category-pill:hover,
.category-pill.active {
    background: #1e1b4b;
    color: #ffffff;
    border-color: #1e1b4b;
}

.work-card {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 8px;
    overflow: hidden;
    border: 3px solid rgba(224, 231, 255, 0.95);
    box-shadow: 0 10px 26px -10px rgba(30, 27, 75, 0.16), 0 0 0 1px rgba(79, 70, 229, 0.12);
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.work-card:hover {
    transform: translateY(-5px);
    border-color: #a5b4fc;
    box-shadow: 0 18px 34px -12px rgba(79, 70, 229, 0.28), 0 0 0 2px rgba(99, 102, 241, 0.2);
}

.work-card-img-wrapper {
    position: relative;
    aspect-ratio: 16/10;
    background: #f1f5f9;
    border: 2px solid rgba(224, 231, 255, 0.9);
    border-radius: 14px;
    overflow: hidden;
}

.work-card-img-wrapper::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 12px;
    box-shadow: inset 0 -22px 26px -16px rgba(30, 27, 75, 0.2), inset 0 0 14px rgba(79, 70, 229, 0.1);
    pointer-events: none;
}

.work-card-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.category-tag-badge {
    background: #eef2ff;
    color: #4f46e5;
    font-weight: 700;
    font-size: 0.72rem;
    padding: 4px 10px;
    border-radius: 6px;
    text-transform: capitalize;
    display: inline-block;
}
