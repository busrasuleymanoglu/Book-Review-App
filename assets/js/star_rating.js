// ========== INTERACTIVE STAR RATING WIDGET ==========
// This is the EXTRA EVENT HANDLER (not validation)

document.addEventListener('DOMContentLoaded', function() {
    const starContainer = document.getElementById('star-rating-widget');
    
    if (starContainer) {
        createStarRating(starContainer);
    }
});

function createStarRating(container) {
    const stars = [1, 2, 3, 4, 5];
    let currentRating = 0;
    
    // Create hidden input to store rating value
    const ratingInput = document.createElement('input');
    ratingInput.type = 'hidden';
    ratingInput.name = 'rating';
    ratingInput.id = 'rating-value';
    container.appendChild(ratingInput);
    
    // Create star wrapper
    const starWrapper = document.createElement('div');
    starWrapper.className = 'star-rating';
    container.appendChild(starWrapper);
    
    // Create stars (reverse order for CSS trick)
    stars.reverse().forEach(starValue => {
        const star = document.createElement('span');
        star.innerHTML = '☆';
        star.style.fontSize = '2rem';
        star.style.cursor = 'pointer';
        star.style.padding = '0 0.1rem';
        star.style.transition = 'all 0.2s';
        star.dataset.value = starValue;
        
        // HOVER EVENT HANDLER (extra event)
        star.addEventListener('mouseenter', function() {
            highlightStars(starValue);
        });
        
        star.addEventListener('mouseleave', function() {
            if (currentRating > 0) {
                highlightStars(currentRating);
            } else {
                resetStars();
            }
        });
        
        // CLICK EVENT HANDLER (extra event)
        star.addEventListener('click', function() {
            currentRating = starValue;
            ratingInput.value = currentRating;
            highlightStars(currentRating);
            
            // Optional: show feedback
            const feedback = document.getElementById('rating-feedback');
            if (feedback) {
                feedback.innerHTML = `You rated this ${currentRating} star${currentRating > 1 ? 's' : ''}`;
                feedback.style.color = '#e8a735';
                setTimeout(() => {
                    feedback.innerHTML = '';
                }, 2000);
            }
        });
        
        starWrapper.appendChild(star);
    });
    
    function highlightStars(rating) {
        const allStars = starWrapper.querySelectorAll('span');
        allStars.forEach(star => {
            const starValue = parseInt(star.dataset.value);
            if (starValue <= rating) {
                star.innerHTML = '★';
                star.style.color = '#f4b942';
            } else {
                star.innerHTML = '☆';
                star.style.color = '#ddd';
            }
        });
    }
    
    function resetStars() {
        const allStars = starWrapper.querySelectorAll('span');
        allStars.forEach(star => {
            star.innerHTML = '☆';
            star.style.color = '#ddd';
        });
    }
}

// Display static stars for existing reviews
function displayStars(rating, elementId) {
    const container = document.getElementById(elementId);
    if (container) {
        const fullStars = '★'.repeat(rating);
        const emptyStars = '☆'.repeat(5 - rating);
        container.innerHTML = fullStars + emptyStars;
        container.style.color = '#f4b942';
        container.style.fontSize = '1.2rem';
        container.style.letterSpacing = '2px';
    }
}