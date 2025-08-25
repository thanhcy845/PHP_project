// Grid/List View Toggle Functionality
document.addEventListener('DOMContentLoaded', function() {
    const gridViewBtn = document.getElementById('gridViewBtn');
    const listViewBtn = document.getElementById('listViewBtn');
    const productsContainer = document.getElementById('productsContainer');

    if (!gridViewBtn || !listViewBtn || !productsContainer) {
        return; // Exit if elements not found
    }

    // Grid View Function
    function showGridView() {
        if (gridViewBtn.classList.contains('active')) return;
        
        productsContainer.classList.remove('product-list-view');
        productsContainer.className = 'row g-4';
        
        // Reset all product columns to grid layout
        const productCols = productsContainer.querySelectorAll('.col-lg-3, .col-md-4, .col-sm-6');
        productCols.forEach(col => {
            col.className = 'col-lg-3 col-md-4 col-sm-6';
        });

        // Reset grid card layout
        const cards = productsContainer.querySelectorAll('.card');
        cards.forEach(card => {
            card.style.flexDirection = 'column';
            card.style.height = 'auto';
        });

        // Reset image sizes
        const images = productsContainer.querySelectorAll('.card-img-top');
        images.forEach(img => {
            img.style.width = '';
            img.style.height = '280px';
        });

        // Update button states
        gridViewBtn.classList.add('active');
        listViewBtn.classList.remove('active');
    }

    // List View Function
    function showListView() {
        if (listViewBtn.classList.contains('active')) return;
        
        productsContainer.classList.add('product-list-view');
        productsContainer.className = 'row g-4 product-list-view';
        
        // Update button states
        listViewBtn.classList.add('active');
        gridViewBtn.classList.remove('active');
    }

    // Event Listeners
    gridViewBtn.addEventListener('click', function() {
        showGridView();
        // Save preference to localStorage
        localStorage.setItem('viewMode', 'grid');
    });

    listViewBtn.addEventListener('click', function() {
        showListView();
        // Save preference to localStorage
        localStorage.setItem('viewMode', 'list');
    });

    // Load saved preference
    const savedViewMode = localStorage.getItem('viewMode');
    if (savedViewMode === 'list') {
        showListView();
    } else {
        showGridView(); // Default to grid view
    }

    // Add smooth transitions without any scale/zoom effects
    const style = document.createElement('style');
    style.textContent = `
        #productsContainer {
            transition: none !important;
        }
        
        #productsContainer * {
            transition: none !important;
            transform: none !important;
        }
        
        .product-card {
            transition: box-shadow 0.2s ease !important;
            transform: none !important;
        }
        
        .product-card:hover {
            transform: none !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
        }
        
        .card-img-top {
            transition: none !important;
            transform: none !important;
        }
        
        .card-img-top:hover {
            transform: none !important;
        }
        
        .product-list-view .product-card,
        .product-list-view .product-card:hover {
            transform: none !important;
        }
    `;
    document.head.appendChild(style);
});
