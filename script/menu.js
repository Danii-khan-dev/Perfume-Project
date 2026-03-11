<script>
    document.addEventListener('DOMContentLoaded', function() {
        const userProfile = document.querySelector('.user-profile');
        const userIcon = document.querySelector('.user-icon');
        
        // Toggle dropdown on mobile
        if (window.innerWidth <= 768) {
            userIcon.addEventListener('click', function(e) {
                e.stopPropagation();
                userProfile.classList.toggle('dropdown-active');
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!userProfile.contains(e.target)) {
                    userProfile.classList.remove('dropdown-active');
                }
            });
        }
        
        // Add active class for mobile dropdown
        document.querySelector('style').textContent += `
            @media (max-width: 768px) {
                .user-profile.dropdown-active .dropdown-menu {
                    opacity: 1;
                    visibility: visible;
                    transform: translateY(0);
                }
            }
        `;
    });
</script>