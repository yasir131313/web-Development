function isFullscreenEnabled() {
    return document.fullscreenElement || document.webkitFullscreenElement || document.mozFullScreenElement || document.msFullscreenElement;
}

// Function to enter fullscreen mode
function enterFullscreen() {
    
    const element = document.documentElement;
    if (element.requestFullscreen) {
        element.requestFullscreen();
    } else if (element.webkitRequestFullscreen) {
        element.webkitRequestFullscreen();
    } else if (element.mozRequestFullScreen) {
        element.mozRequestFullScreen();
    } else if (element.msRequestFullscreen) {
        element.msRequestFullscreen();
    }
}

// Function to exit fullscreen mode
function exitFullscreen() {
    if (document.exitFullscreen) {
        document.exitFullscreen();
    } else if (document.webkitExitFullscreen) {
        document.webkitExitFullscreen();
    } else if (document.mozCancelFullScreen) {
        document.mozCancelFullScreen();
    } else if (document.msExitFullscreen) {
        document.msExitFullscreen();
    }
}

// Function to handle fullscreen button click
function handleFullscreenButtonClick() {
    if (isFullscreenEnabled()) {
        exitFullscreen();
        // Save user preference in local storage
        localStorage.setItem('fullscreenPreference', 'disabled');
    } else {
        enterFullscreen();
        // Save user preference in local storage
        localStorage.setItem('fullscreenPreference', 'enabled');
    }
}

// Function to set the HTML attributes from local storage
function setAttributesFromLocalStorage() {
    // Get the settings from local storage
    const layout = localStorage.getItem('layout') || 'vertical';
    const sidebar = localStorage.getItem('sidebar') || 'dark';
    const sidebarSize = localStorage.getItem('sidebarSize') || 'lg';
    const preloader = localStorage.getItem('preloader') || 'disable';
    const theme = localStorage.getItem('theme') || 'default';
    const topbar = localStorage.getItem('topbar') || 'light';

    // Set the attributes or classes in the HTML
    document.getElementById('myHtml').setAttribute('data-layout', layout);
    document.getElementById('myHtml').setAttribute('data-sidebar', sidebar);
    document.getElementById('myHtml').setAttribute('data-sidebar-size', sidebarSize);
    document.getElementById('myHtml').setAttribute('data-preloader', preloader);
    document.getElementById('myHtml').setAttribute('data-theme', theme);
    document.getElementById('myHtml').setAttribute('data-topbar', topbar);
}

// Function to update the user preferences in local storage
function updateUserPreferences() {
    // Get the values of user preferences from the elements they interact with
    const layout = document.documentElement.getAttribute('data-layout'); 
    const sidebar = document.documentElement.getAttribute('data-sidebar'); 
    const sidebarSize = document.documentElement.getAttribute('data-sidebar-size'); 
    const preloader = document.documentElement.getAttribute('data-preloader'); 
    const theme = document.documentElement.getAttribute('data-theme'); 
    const topbar = document.documentElement.getAttribute('data-topbar'); 

    // Update the local storage with the user preferences
    localStorage.setItem('layout', layout);
    localStorage.setItem('sidebar', sidebar);
    localStorage.setItem('sidebarSize', sidebarSize);
    localStorage.setItem('preloader', preloader);
    localStorage.setItem('theme', theme);
    localStorage.setItem('topbar', topbar);

    Swal.fire({
        icon: 'success',
        title: 'Successful',
        text: 'Builder preferences successfully applied!',
    });
}


$("#apply-layout").click(function (e) {
    updateUserPreferences();
    setAttributesFromLocalStorage(); // Update the HTML attributes based on new preferences
    
    

});

// Set initial fullscreen state based on user preference in local storage
$(document).ready(function () {
    const fullscreenPreference = localStorage.getItem('fullscreenPreference');
    if (fullscreenPreference === 'enabled') {
        // Add a delay to ensure the page is loaded before entering fullscreen mode
        setTimeout(function () {
            enterFullscreen();
        }, 100);
    }
// Call the function to set the attributes from local storage
setAttributesFromLocalStorage();
    
});

// Add click event listener to the fullscreen button using jQuery
$(document).ready(function () {
    $('#fullscreenBtn').on('click', handleFullscreenButtonClick);
});