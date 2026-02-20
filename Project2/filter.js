
 document.addEventListener('DOMContentLoaded', function() {
            // Get all filter buttons and product cards
            const filterButtons = document.querySelectorAll('.filter-btn');
            const productCards = document.querySelectorAll('.product_card');
            
            // Add click event to each filter button
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    // Get the filter value
                    const filterValue = this.getAttribute('data-filter');
                    
                    // Filter the product cards
                    productCards.forEach(card => {
                        if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
                            card.style.display = 'block';
                            // Add animation
                            card.style.animation = 'fadeIn 0.5s ease';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                    
                    // Check if there are no results
                    const visibleCards = document.querySelectorAll('.product_card[style="display: block"]');
                    let noResults = document.querySelector('.no-results');
                    
                    if (visibleCards.length === 0) {
                        if (!noResults) {
                            noResults = document.createElement('div');
                            noResults.className = 'no-results';
                            noResults.innerHTML = '<h3>No products found</h3><p>Try selecting a different category.</p>';
                            document.querySelector('.product-gallery').appendChild(noResults);
                        }
                    } else if (noResults) {
                        noResults.remove();
                    }
                });
            });
        });