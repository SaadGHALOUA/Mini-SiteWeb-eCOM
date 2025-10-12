// User Profile Dropdown Functionality

// Global function for onclick attribute - this will be called from HTML
function toggleDropdown() {
    const dropdown = document.querySelector('.profile-dropdown');
    if (dropdown) {
        dropdown.classList.toggle('show');
        console.log('Dropdown toggled, classes:', dropdown.className);
    } else {
        console.log('Dropdown not found');
    }
}

function closeDropdown() {
    const dropdown = document.querySelector('.profile-dropdown');
    if (dropdown) {
        dropdown.classList.remove('show');
    }
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    console.log('Profile script loaded');
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        const profileElement = document.querySelector('.user-profile');
        const dropdown = document.querySelector('.profile-dropdown');
        
        if (profileElement && dropdown && 
            !profileElement.contains(e.target) && 
            !dropdown.contains(e.target)) {
            closeDropdown();
        }
    });
    
    // Close dropdown on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDropdown();
        }
    });
});

// Function to get user initials for profile icon
function getUserInitials(name) {
    if (!name) return 'U';
    
    const words = name.trim().split(' ');
    if (words.length >= 2) {
        return (words[0][0] + words[1][0]).toUpperCase();
    } else {
        return words[0][0].toUpperCase();
    }
}

// Function to handle logout
function handleLogout() {
    if (confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
        // Create a form to submit logout request
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'logout.php';
        
        // Submit the form
        document.body.appendChild(form);
        form.submit();
    }
}

// Function to show user profile
function showProfile() {
    alert('Fonctionnalité de profil en cours de développement...');
}

// Function to show user orders
function showOrders() {
    alert('Fonctionnalité de commandes en cours de développement...');
}

// Function to show settings
function showSettings() {
    alert('Fonctionnalité de paramètres en cours de développement...');
}

// Function to show help
function showHelp() {
    alert('Fonctionnalité d\'aide en cours de développement...');
}
