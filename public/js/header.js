document.addEventListener('DOMContentLoaded', function() {
    /**
     * make header sticky on scroll
     */
    const header = document.getElementById('flavor-header');
    const stickyClass = 'sticky-header';
    window.addEventListener('scroll', function() {
        if (window.scrollY > 100) {
            header.classList.add(stickyClass);
        } else {
            header.classList.remove(stickyClass);
        }
    });

    /** open close menu */
    const menuToggle = document.querySelector('.menu-toggle');
    const siteNav = document.querySelector('.nav-container');
    menuToggle.addEventListener('click', function() {
        siteNav.classList.toggle('open');
    });
    /** close main menu if click outside */
    document.addEventListener('click', function(e) {
        if (!siteNav.contains(e.target) && !menuToggle.contains(e.target)) {
            siteNav.classList.remove('open');
        }
    });

    /** add a down arrow to all submenu */
    const subMenus = document.querySelectorAll('.sub-menu');
    const downArrow = '';
    subMenus.forEach(function(subMenu) {
        const parentLink = subMenu.previousElementSibling;
        if (parentLink) {
            const downArrow = document.createElement('span');
            downArrow.classList.add('submenu-arrow');
            downArrow.innerHTML = ' ▼';
            parentLink.appendChild(downArrow);

            /** click */
            downArrow.addEventListener('click', function(e) {
                e.preventDefault();                
                subMenu.classList.toggle('open'); 
                this.style.transform = '' + (subMenu.classList.contains('open') ? 'rotate(180deg)' : 'rotate(0deg)');               
            });

            /** close the submenu if click outside */
            document.addEventListener('click', function(e) {
                if (!subMenu.contains(e.target) && !parentLink.contains(e.target)) {
                    subMenu.classList.remove('open');
                    downArrow.style.transform = 'rotate(0deg)';
                }
            });
        }
    });
    
});