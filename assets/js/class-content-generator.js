document.addEventListener('DOMContentLoaded', function () {
    // ------------------------------
    // Title Suggestion Logic
    // ------------------------------
    var titleButton = document.getElementById('suggest_title');
    var titleInput = document.getElementById('aicb_title');
    var typingInterval;
    var isTyping = false;

    var titleSuggestions = [
        "Write a post about AI",
        "The Future of Technology in 2024...",
        "Exploring AI and Machine Learning...",
        "The Impact of AI on Society..."
    ];

    var suggestionIndex = 0;

    function typeTitleSuggestion() {
        if (isTyping) return;

        isTyping = true;
        var suggestion = titleSuggestions[suggestionIndex];
        var charIndex = 0;
        titleInput.value = '';
        titleInput.classList.add('typing-animation');

        typingInterval = setInterval(function () {
            if (charIndex < suggestion.length) {
                titleInput.value += suggestion[charIndex++];
            } else {
                clearInterval(typingInterval);
                titleInput.classList.remove('typing-animation');
                isTyping = false;

                suggestionIndex = (suggestionIndex + 1) % titleSuggestions.length;
                setTimeout(typeTitleSuggestion, 2000);
            }
        }, 100);
    }

    if (titleButton && titleInput) {
        titleButton.addEventListener('click', typeTitleSuggestion);

        titleInput.addEventListener('focus', function () {
            if (isTyping) {
                clearInterval(typingInterval);
                titleInput.classList.remove('typing-animation');
                titleInput.value = '';
                isTyping = false;
            }
        });
    }

});

document.addEventListener('DOMContentLoaded', function () {
    // Post status select & publish button logic
    const postStatusSelect = document.getElementById('webnlive_ai_assistant_post_status');
    const publishButton = document.getElementById('publish_button');

    if (postStatusSelect && publishButton) {
        postStatusSelect.addEventListener('change', function () {
            if (postStatusSelect.value === 'draft') {
                publishButton.textContent = 'Save as Draft';
            } else if (postStatusSelect.value === 'publish') {
                publishButton.textContent = 'Publish';
            }
        });
    }
});

document.addEventListener("DOMContentLoaded", function () {
    const postForm = document.getElementById('webnlive_ai_assistant_post_form');
    if (!postForm) return;

    postForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const postTitle = document.getElementById('aicb_title').value.trim();
        const postType = document.getElementById('webnlive_ai_assistant_post_type').value;
        const postStatus = document.getElementById('webnlive_ai_assistant_post_status').value;
        const postContent = tinymce.activeEditor ? tinymce.activeEditor.getContent() : '';
        let postCategory = document.getElementById('webnlive_ai_assistant_category').value;

        if (!postTitle) {
            alert(webnlive_ai_assistant.messages.title_required);
            return;
        }

        if (!postContent.trim()) {
            alert(webnlive_ai_assistant.messages.content_required);
            return;
        }

        if (!postCategory || postCategory === "0") {
            postCategory = "1";
        }

        fetch(webnlive_ai_assistant.ajax_url, {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: new URLSearchParams({
                action: "webnlive_ai_assistant_save_post",
                nonce: webnlive_ai_assistant.nonce,
                post_title: postTitle,
                post_type: postType,
                post_status: postStatus,
                post_content: postContent,
                post_category: postCategory
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(webnlive_ai_assistant.messages.save_success);
            } else {
                alert(webnlive_ai_assistant.messages.save_error);
            }
        })
        .catch(error => {
            alert(webnlive_ai_assistant.messages.fetch_error);
            console.error("Fetch error:", error);
        });
    });
});