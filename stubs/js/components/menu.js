function Menu() {
    /**
     * The large width in pixels to automatically display menu sidebar.
     */
    this.largeWidth = 1024;
    
    /**
     * The smallest width that the sidebar menu should be toggled without being fixed over content.
     */
    this.smallWidth = 768;

    /**
     * Initiate the menu.
     */
    this.init = function() {
        // Sidebar should default to open on page load for large screens
        if (window.innerWidth >= this.largeWidth) {
            document.querySelector('body').classList.add('sidebar-open');
        }

        this.registerSidebarTogglerEvents();
        this.registerUserMenuTogglerEvents();
        this.showActiveMenuItem();
    }

    /**
     * Register the sidebar toggler events.
     */
    this.registerSidebarTogglerEvents = function () {
        let body = document.querySelector('body');

        // Toggle menu
        document.getElementById('menu-toggler').addEventListener('click', function () {
            if (body.classList.contains('sidebar-open')) {
                body.classList.remove('sidebar-open');
            } else {
                body.classList.add('sidebar-open');
            }
        });

        // Hide menu on small screens when click anywhere on the page except sidebar and menu toggler icon
        document.addEventListener('click', function (event) {
            if (! event.target.closest('#sidebar') && ! event.target.closest('#menu-toggler') && body.classList.contains('sidebar-open') && window.innerWidth < this.smallWidth) {
                body.classList.remove('sidebar-open');
            }
        });
    }

    /**
     * Register the user menu toggle events.
     */
    this.registerUserMenuTogglerEvents = function () {
        document.getElementById('header-user-profile').addEventListener('click', function () {
            let dropdown = document.getElementById('header-user-profile-dropdown');

            if (dropdown.classList.contains('hidden')) {
                dropdown.classList.add('flex');
                dropdown.classList.remove('hidden');
            } else {
                dropdown.classList.remove('flex');
                dropdown.classList.add('hidden');
            }
        });
    }

    /**
     * Show the active menu item.
     */
    this.showActiveMenuItem = function () {
        let currentUrl = this.getCurrentUrl();

        for (const element of this.getMenuAnchorElements()) {
            let menuUrl = element.getAttribute('href');

            if (menuUrl == '#') {
                continue;
            }

            let base = new URL(menuUrl);
            let target = new URL(currentUrl);

            if (! base.origin === target.origin) {
                continue;
            }

            if (base.pathname == '/' && target.pathname != '/') {
                continue;
            }

            if (target.pathname.startsWith(base.pathname)) {
                element.parentElement.classList.add('active');
            }
        }
    }

    /**
     * Get the current url.
     */
    this.getCurrentUrl = function () {
        return document.head.querySelector("meta[name='route-uri']").content;
    }

    /**
     * Get the menu anchor elements as a list.
     */
    this.getMenuAnchorElements = function () {
        return document.getElementById('menu-list').querySelectorAll('.menu-item');
    }
}

new Menu().init();