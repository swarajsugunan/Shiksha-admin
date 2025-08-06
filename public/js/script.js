$(document).ready(function() {
        document.querySelectorAll('.dropdown-container').forEach((dropdown) => {
            dropdown.addEventListener('mouseenter', () => {
                dropdown.querySelector('.dropdown-content').style.display = 'block';
            });
        
            dropdown.addEventListener('mouseleave', () => {
                setTimeout(() => {
                    dropdown.querySelector('.dropdown-content').style.display = 'none';
                }, 300); // Adjust delay if necessary
            });
        });

        const allLinks = document.querySelectorAll('.sb2-13 a');
        const currentUrl = window.location.pathname;
        const routeGroups = {
            '/list-teacher': ['/list-teacher', '/create-teacher', '/edit-teacher', '/view-teacher'],
            '/list-student': ['/list-student', '/create-student', '/edit-student', '/view-student'],
            '/list-subject': ['/list-subject', '/create-subject', '/edit-subject'],
            '/list-board': ['/list-board', '/create-board', '/edit-board'],
            '/list-qualification': ['/list-qualification', '/create-qualification', '/edit-qualification'],
            '/list-category': ['/list-category', '/create-category', '/edit-category'],
            '/list-slot': ['/list-slot', '/create-slot', '/edit-slot',, '/view-slot'],
            '/list-enquiry': ['/list-enquiry', '/create-enquiry', '/edit-enquiry','/view-enquiry'],
            '/list-slot': ['/list-slot', '/create-slot', '/edit-slot', '/view-slot'],
            '/list-grade': ['/list-grade', '/create-grade', '/edit-grade', '/view-grade'],
            '/list-slot': ['/list-classtype', '/create-classtype', '/edit-classtype', '/view-classtype'],
            '/dashboard': ['/dashboard']
        };

        const activateMainLink = () => {
            let activeMainLink = null;
            for (const [mainLink, relatedRoutes] of Object.entries(routeGroups)) {
                if (relatedRoutes.some(route => currentUrl.startsWith(route))) {
                    activeMainLink = mainLink;
                    break;
                }
            }
            if (activeMainLink) {
                const mainLinkElement = document.querySelector(`.sb2-13 a[href="${activeMainLink}"]`);
                if (mainLinkElement) {
                    mainLinkElement.classList.add('menu-active');
                    const parentMenu = mainLinkElement.closest('.collapsible-body');
                    if (parentMenu) {
                        parentMenu.style.display = 'block'; 
                    }
                }
            }
        };

        allLinks.forEach(link => link.classList.remove('menu-active'));
        activateMainLink();
        allLinks.forEach(link => {
            link.addEventListener('click', () => {
                allLinks.forEach(l => l.classList.remove('menu-active'));
                activateMainLink();
            });
        });

});


function confirmDelete(url) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'You want to delete this?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;  // Redirect to the delete route
        }
    });
}



    
        
