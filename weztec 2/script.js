// Function to observe elements when they enter the viewport
document.addEventListener("DOMContentLoaded", function () {
    const options = {
      root: null, // Use the viewport as the root
      rootMargin: "0px",
      threshold: 0.5, // Trigger animation when 50% of the element is in the viewport
    };
  
    // Create an Intersection Observer instance
    const observer = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        // If the element is in the viewport
        if (entry.isIntersecting) {
          if (entry.target.classList.contains("right-column .text")) {
            // Slide-in effect for the paragraph
            entry.target.classList.add("visible");
          } else if (entry.target.classList.contains("image-container .text-container")) {
            // Fade-in effect for the heading and subheading
            entry.target.style.opacity = 1;
          }
          observer.unobserve(entry.target); // Stop observing once the animation is triggered
        }
      });
    }, options);
  
    // Observe the paragraph, heading, and subheading elements
    document.querySelectorAll(".right-column .text").forEach(item => {
      observer.observe(item);
    });
    
    document.querySelectorAll(".image-container .text-container").forEach(item => {
      observer.observe(item);
    });
  });
  