document.addEventListener("DOMContentLoaded", () => {
    // Fetch Dynamic Notices from Backend
    const marquee = document.getElementById('dynamic-notices');
    if (marquee) {
        fetch('api/get_notices.php')
            .then(res => res.json())
            .then(data => {
                if (data.length > 0) {
                    // Combine all notice messages with a separator
                    marquee.innerHTML = data.map(n => n.message).join(' &nbsp; | &nbsp; ');
                } else {
                    marquee.innerHTML = 'No new notices at this time.';
                }
            })
            .catch(err => console.error('Error fetching notices:', err));
    }

    // Mobile Menu Toggle
    const mobileMenu = document.getElementById('mobile-menu');
    const navLinks = document.querySelector('.nav-links');

    if(mobileMenu) {
        mobileMenu.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            mobileMenu.classList.toggle('is-active');
        });
    }

    // Number Counter Animation for Stats
    const counters = document.querySelectorAll('.counter');
    const speed = 200; 

    const animateCounters = () => {
        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                const inc = target / speed;

                if (count < target) {
                    counter.innerText = Math.ceil(count + inc);
                    setTimeout(updateCount, 15);
                } else {
                    counter.innerText = target + "+";
                }
            };
            
            // Start counter when in viewport
            const rect = counter.getBoundingClientRect();
            if(rect.top < window.innerHeight && rect.bottom >= 0) {
                updateCount();
            }
        });
    };
    
    window.addEventListener('scroll', animateCounters);
    setTimeout(animateCounters, 300); // run initially

    // Form Submission Interactive Feedback (Connected to PHP Backend)
    const admissionForm = document.getElementById("admissionForm");
    if(admissionForm) {
        admissionForm.addEventListener("submit", function(e){
            e.preventDefault();
            const btn = this.querySelector('button');
            const originalText = btn.innerText;

            // Gather data from inputs
            const formData = new FormData();
            formData.append('fname', document.getElementById('fname').value);
            formData.append('email', document.getElementById('email').value);
            formData.append('phone', document.getElementById('phone').value);
            formData.append('department', document.getElementById('department').value);
            formData.append('message', this.querySelector('textarea').value);

            btn.innerText = "Submitting...";
            btn.style.background = "#fff";
            btn.style.color = "#00eaff";
            
            fetch('api/submit_admission.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    alert("Application Submitted Successfully!");
                    btn.innerText = "Submitted ✅";
                    this.reset();
                    setTimeout(() => {
                        btn.innerText = originalText;
                        btn.style = "";
                    }, 3000);
                } else {
                    alert("Submission failed: " + data.message);
                    btn.innerText = originalText;
                    btn.style = "";
                }
            })
            .catch(err => {
                alert("Server Error. Please try again later.");
                btn.innerText = originalText;
                btn.style = "";
            });
        });
    }

    // Faculty Filter Logic
    const filterBtns = document.querySelectorAll('.filter-btn');
    const facultyCards = document.querySelectorAll('.faculty-card');

    if(filterBtns.length > 0) {
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const filterValue = btn.getAttribute('data-filter');

                facultyCards.forEach(card => {
                    if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
                        card.style.display = 'block';
                        setTimeout(() => card.style.opacity = '1', 10);
                    } else {
                        card.style.opacity = '0';
                        setTimeout(() => card.style.display = 'none', 300);
                    }
                });
            });
        });
    }

    // Lightbox Logic for Gallery
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const captionText = document.getElementById('lightbox-caption');
    const triggers = document.querySelectorAll('.lightbox-trigger');
    const closeBtn = document.querySelector('.lightbox-close');

    if(lightbox) {
        triggers.forEach(img => {
            img.addEventListener('click', function() {
                lightbox.style.display = "flex";
                const highResUrl = this.src.replace('w=400', 'w=1200').replace('h=300', 'h=900');
                lightboxImg.src = highResUrl;
                captionText.innerHTML = this.alt;
            });
        });

        if(closeBtn) {
            closeBtn.addEventListener('click', () => {
                lightbox.style.display = "none";
            });
        }

        lightbox.addEventListener('click', (e) => {
            if(e.target === lightbox) {
                lightbox.style.display = "none";
            }
        });
    }

    // FAQ Accordion
    const accordions = document.querySelectorAll('.accordion-header');
    if(accordions.length > 0) {
        accordions.forEach(acc => {
            acc.addEventListener('click', function() {
                this.classList.toggle('active');
                const panel = this.nextElementSibling;
                if (panel.style.maxHeight) {
                    panel.style.maxHeight = null;
                } else {
                    panel.style.maxHeight = panel.scrollHeight + "px";
                } 
            });
        });
    }
});
