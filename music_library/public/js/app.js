document.addEventListener('DOMContentLoaded', () => {
    // Handle all data-confirm elements
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function(e) {
            e.preventDefault();
            const message = this.getAttribute('data-confirm');
            const href = this.getAttribute('href');
            
            const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
            
            Swal.fire({
                title: 'Are you sure?',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, proceed',
                background: isDark ? '#1e293b' : '#ffffff',
                color: isDark ? '#f8fafc' : '#0f172a',
                customClass: {
                    popup: 'rounded-4 border shadow-lg'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    if (href) {
                        window.location.href = href;
                    } else if (this.closest('form')) {
                        this.closest('form').submit();
                    }
                }
            });
        });
    });

    // Handle standard logout links explicitly if they don't have data-confirm
    document.querySelectorAll('a[href$="/logout"]').forEach(el => {
        if (!el.hasAttribute('data-confirm')) {
            el.addEventListener('click', function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');
                const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
                
                Swal.fire({
                    title: 'Ready to leave?',
                    text: 'You are about to log out of your account.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#6366f1',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, log out',
                    background: isDark ? '#1e293b' : '#ffffff',
                    color: isDark ? '#f8fafc' : '#0f172a',
                    customClass: {
                        popup: 'rounded-4 border shadow-lg'
                    }
                }).then((result) => {
                    if (result.isConfirmed && href) {
                        window.location.href = href;
                    }
                });
            });
        }
    });
});
