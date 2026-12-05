// Admin Navigation Redirect Script
// Points "Our Animals" links to the admin panel when the logged-in user
// is an admin. Who is an admin comes from the server (check-admin.php /
// PHP session), not from localStorage - a client-side flag can be set by
// anyone in DevTools.

document.addEventListener('DOMContentLoaded', function() {
    fetch('check-admin.php', { credentials: 'same-origin' })
        .then(r => (r.ok ? r.json() : null))
        .then(session => {
            if (session && session.loggedIn && session.isAdmin) {
                // Redirect all "Our Animals" links (desktop + mobile nav)
                const ourAnimalsLinks = document.querySelectorAll('a[href="ourAnimals.html"], a[href="ourAnimals.php"]');
                ourAnimalsLinks.forEach(link => {
                    link.href = 'adminAnimals.html';
                });
                console.log('Admin detected: Our Animals links redirected to admin panel');
            }
        })
        .catch(error => console.error('Error checking admin session:', error));
});
