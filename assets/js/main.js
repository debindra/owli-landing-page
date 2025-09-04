// State management
let currentSlide = 0;
const totalSlides = 3;
let activeTab = 'rant';

// Tab contents data
const tabContents = {
    rant: {
        title: 'Rant',
        description: 'Showcase your unique point of view and capture your audience\'s attention',
        stats: {
            reachRate: '82%',
            reachIncrease: '+75%',
            videos: 3,
            thumbnails: 3,
            pullQuotes: 3,
            captions: 3,
            hashtags: '#',
            emails: 3
        }
    },
    // ... other tab contents ...
};

// Slider functions
function nextSlide() {
    currentSlide = (currentSlide + 1) % totalSlides;
    updateSlider();
}

function previousSlide() {
    currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
    updateSlider();
}

function updateSlider() {
    const slider = document.querySelector('.slider-content');
    slider.style.transform = `translateX(-${currentSlide * (384 + 24)}px)`;
}

// Tab switching function
function switchTab(tabKey) {
    activeTab = tabKey;
    updateTabContent();
}

function updateTabContent() {
    // Update DOM elements based on active tab
    const content = tabContents[activeTab];
    // ... update DOM elements ...
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    updateTabContent();
});