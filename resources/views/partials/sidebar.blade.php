<!-- WAJIB: icon tabler -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

<style>
    body {
        padding-top: 70px;
    }

    .sidebar {
        position: fixed;
        top: 60px;
        left: 0;
        width: 60px;
        height: calc(100vh - 60px);
        background: #f5f6f8;
        border-right: 1px solid #e5e7eb;
        transition: width 0.25s ease;
        z-index: 999;
    }

    /* expand */
    .sidebar.expanded {
        width: 180px;
    }

    /* toggle button */
    .sidebar-top {
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    /* menu */
    .sidebar-menu {
        display: flex;
        flex-direction: column;
        gap: 6px;
        padding: 8px;
    }

    /* item */
    .menu-item {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 44px;
        border-radius: 10px;
        color: #555;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    /* icon */
    .menu-item i {
        font-size: 20px;
    }

    /* text (hidden default) */
    .menu-item span {
        position: absolute;
        left: 50px;
        white-space: nowrap;
        opacity: 0;
        transform: translateX(-10px);
        transition: 0.2s;
    }

    /* saat expand */
    .sidebar.expanded .menu-item {
        justify-content: flex-start;
        padding-left: 14px;
    }

    .sidebar.expanded .menu-item span {
        opacity: 1;
        transform: translateX(0);
        position: static;
        margin-left: 10px;
    }

    /* hover */
    .menu-item:hover {
        background: #eaecef;
    }

    /* ACTIVE */
    .menu-item.active {
        background: #e6f0ff;
        color: #2a7c6f;
    }

    /* garis kiri indicator */
    .menu-item.active::before {
        content: "";
        position: absolute;
        left: 0;
        width: 3px;
        height: 60%;
        background: #2a7c6f;
        border-radius: 2px;
    }

    /* TOOLTIP (saat belum expand) */
    .menu-item::after {
        content: attr(data-title);
        position: absolute;
        left: 65px;
        background: #111;
        color: #fff;
        font-size: 12px;
        padding: 4px 8px;
        border-radius: 6px;
        opacity: 0;
        pointer-events: none;
        transform: translateY(-50%);
        top: 50%;
        transition: 0.2s;
    }

    .sidebar:not(.expanded) .menu-item:hover::after {
        opacity: 1;
    }
</style>

<div class="sidebar">

    <div class="sidebar-top" onclick="toggleSidebar()">
        <i class="ti ti-menu-2"></i>
    </div>

    <div class="sidebar-menu">

        <a href="/plagiarism" data-title="Plagiarism"
            class="menu-item {{ request()->is('plagiarism') ? 'active' : '' }}">
            <i class="ti ti-file-search"></i>
            <span>Plagiarism</span>
        </a>

        <a href="/paraphrase" data-title="Paraphrase"
            class="menu-item {{ request()->is('paraphrase') ? 'active' : '' }}">
            <i class="ti ti-arrows-exchange"></i>
            <span>Paraphrase</span>
        </a>

        <a href="/detector" data-title="Detector" class="menu-item {{ request()->is('detector') ? 'active' : '' }}">
            <i class="ti ti-scan"></i>
            <span>AI Detector</span>
        </a>

        <a href="/grammar" data-title="Grammar" class="menu-item {{ request()->is('grammar') ? 'active' : '' }}">
            <i class="ti ti-letter-a"></i>
            <span>Grammar Check</span>
        </a>

        <a href="/humanizer" data-title="Humanizer" class="menu-item {{ request()->is('humanizer') ? 'active' : '' }}">
            <i class="ti ti-robot"></i>
            <span>AI Humanizer</span>
        </a>

        <a href="/chat" data-title="AI Chat" class="menu-item {{ request()->is('chat') ? 'active' : '' }}">
            <i class="ti ti-message-chatbot"></i>
            <span>AI Chat</span>
        </a>

    </div>
</div>

<script>
    function toggleSidebar() {
        document.querySelector('.sidebar').classList.toggle('expanded');
    }
</script>