// Multi-Tab Session Tracker
// Menampilkan informasi tab dan session yang sedang aktif

(function() {
    'use strict';

    // Get tab ID dari cookie
    const getTabId = () => {
        const match = document.cookie.split('; ').find(row => row.startsWith('SYBOOK_TAB_ID='));
        if (match) {
            return match.split('=')[1];
        }
        return null;
    };

    // Get user info dari session (via fetch)
    const getUserInfo = async () => {
        try {
            const response = await fetch('/api/user', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                },
            });
            
            if (response.ok) {
                return await response.json();
            }
        } catch (error) {
            console.log('User info not available');
        }
        return null;
    };

    // Display session info di console
    const displaySessionInfo = async () => {
        const tabId = getTabId();
        const userInfo = await getUserInfo();
        
        if (tabId) {
            console.log('%c✅ Multi-Tab Session Enabled', 'color: green; font-weight: bold; font-size: 14px;');
            console.log(`%cTab ID: ${tabId}`, 'color: blue; font-size: 12px;');
            
            if (userInfo) {
                console.log(`%cLogged in as: ${userInfo.nama || userInfo.email}`, 'color: green; font-size: 12px;');
                console.log(`%cRole: ${userInfo.role || 'N/A'}`, 'color: green; font-size: 12px;');
            }
        }
    };

    // Initialize on page load
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', displaySessionInfo);
    } else {
        displaySessionInfo();
    }

    // Add tab info to page (optional: uncomment untuk menampilkan badge)
    const showTabBadge = () => {
        const tabId = getTabId();
        if (!tabId) return;

        const badge = document.createElement('div');
        badge.id = 'tab-info-badge';
        badge.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 9999;
            font-family: 'Courier New', monospace;
            display: none;
        `;

        badge.innerHTML = `
            <div style="font-weight: bold; margin-bottom: 4px;">🔖 Tab ID</div>
            <div>${tabId.substring(0, 12)}...</div>
        `;

        document.body.appendChild(badge);

        // Show badge on demand (bisa dengan keyboard shortcut atau button)
        window.toggleTabBadge = () => {
            const display = badge.style.display === 'none' ? 'block' : 'none';
            badge.style.display = display;
            console.log(display === 'block' ? 'Tab badge shown' : 'Tab badge hidden');
        };

        // Show badge dengan Ctrl+Shift+T
        document.addEventListener('keydown', (e) => {
            if (e.ctrlKey && e.shiftKey && e.key === 'T') {
                e.preventDefault();
                window.toggleTabBadge();
            }
        });
    };

    // Uncomment baris di bawah untuk menampilkan badge otomatis
    // showTabBadge();

    console.log('💡 Tip: Press Ctrl+Shift+T to toggle tab info badge');
    console.log('💡 Or call: window.toggleTabBadge()');
})();
