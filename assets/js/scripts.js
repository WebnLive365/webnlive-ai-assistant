<!-- JavaScript for general setting page-->
    document.addEventListener('DOMContentLoaded', function () {
        const headers = document.querySelectorAll('.webnlive-ai-assistant-accordion-header');
        const accordionWrapper = document.querySelector('.webnlive-ai-assistant-accordion-wrapper');

        headers.forEach(function (header) {
            header.addEventListener('click', function () {
                const content = this.nextElementSibling;
                const icon = this.querySelector('.webnlive-ai-assistant-accordion-icon');
                const isActive = content.style.display === 'block';

                // Close all other accordions
                document.querySelectorAll('.webnlive-ai-assistant-accordion-content').forEach(function (item) {
                    item.style.display = 'none';
                });
                document.querySelectorAll('.webnlive-ai-assistant-accordion-icon').forEach(function (icon) {
                    icon.textContent = '+';
                    icon.style.transform = 'rotate(0)';
                });
                document.querySelectorAll('.webnlive-ai-assistant-accordion-header').forEach(function (header) {
                    header.classList.remove('active');
                });

                // Toggle current accordion
                if (!isActive) {
                    content.style.display = 'block';
                    icon.textContent = '-';
                    icon.style.transform = 'rotate(180deg)';
                    this.classList.add('active');
                } else {
                    content.style.display = 'none';
                    icon.textContent = '+';
                    icon.style.transform = 'rotate(0)';
                }
            });
        });

        // By default, only the OpenAI accordion is open
        const openaiAccordion = document.querySelector('.webnlive-ai-assistant-accordion-item.openai .webnlive-ai-assistant-accordion-header');
        if (openaiAccordion) {
            openaiAccordion.click(); // Open OpenAI accordion by default
        }

        // Make accordion visible after initialization
        if (accordionWrapper) {
            accordionWrapper.style.visibility = 'visible';
        }
    });

    // js for dasboard learn more button feature 

  document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("featureModal");
    const modalTitle = document.getElementById("modalTitle");
    const modalDescription = document.getElementById("modalDescription");
    const closeModal = document.querySelector(".webnlive-ai-assistant-close");

    document.querySelectorAll(".learn-more-link").forEach(link => {
        link.addEventListener("click", function (event) {
            event.preventDefault();
            modalTitle.innerText = this.getAttribute("data-title");
            modalDescription.innerText = this.getAttribute("data-description"); 
            modal.style.display = "block";
        });
    });

    closeModal.addEventListener("click", function () {
        modal.style.display = "none";
    });

    window.addEventListener("click", function (event) {
        if (event.target === modal) {
            modal.style.display = "none";
        }
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            modal.style.display = "none";
        }
    });
});

    // js for api key visibility 
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.api-key-toggle').forEach(function(button) {
        button.addEventListener('click', function() {
            var targetId = button.getAttribute('data-target');
            var input    = document.getElementById(targetId);

            if (input.type === 'password') {
                input.type = 'text';
                button.classList.remove('dashicons-visibility');
                button.classList.add('dashicons-hidden');
            } else {
                input.type = 'password';
                button.classList.remove('dashicons-hidden');
                button.classList.add('dashicons-visibility');
            }
        });
    });
});