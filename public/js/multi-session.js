// Multi-Session Support untuk Perpussybook
// Memungkinkan multiple tab dengan akun berbeda

(function() {
    // Generate unique tab ID jika belum ada
    const getTabId = () => {
        let tabId = sessionStorage.getItem('TAB_SESSION_ID');
        if (!tabId) {
            tabId = 'tab_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
            sessionStorage.setItem('TAB_SESSION_ID', tabId);
        }
        return tabId;
    };

    // Store tab ID di localStorage dengan timestamp
    const storeTabInfo = () => {
        const tabId = getTabId();
        const tabInfo = {
            id: tabId,
            lastActivity: Date.now(),
            url: window.location.href
        };
        localStorage.setItem('TAB_' + tabId, JSON.stringify(tabInfo));
    };

    // Update last activity setiap kali user berinteraksi
    const trackActivity = () => {
        const tabId = getTabId();
        const tabInfo = JSON.parse(localStorage.getItem('TAB_' + tabId) || '{}');
        tabInfo.lastActivity = Date.now();
        localStorage.setItem('TAB_' + tabId, JSON.stringify(tabInfo));
    };

    // Clean up ketika tab ditutup
    const cleanupTab = () => {
        const tabId = getTabId();
        localStorage.removeItem('TAB_' + tabId);
    };

    // Initialize
    storeTabInfo();
    
    // Track activity
    document.addEventListener('click', trackActivity);
    document.addEventListener('keypress', trackActivity);
    document.addEventListener('scroll', trackActivity);
    
    // Cleanup on unload
    window.addEventListener('beforeunload', cleanupTab);

    // Set custom session cookie untuk tab ini
    const setCookieForTab = () => {
        const tabId = getTabId();
        document.cookie = `TAB_ID=${tabId}; path=/; SameSite=Lax`;
    };

    setCookieForTab();

    // Log untuk debugging
    console.log('Multi-Session Support initialized. Tab ID: ' + getTabId());
})();
