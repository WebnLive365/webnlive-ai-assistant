// Common JavaScript functions for WebnLive AI Assistant will go here
// common-scripts.js - common script of accordian for content generator & metabox page
jQuery(document).ready(function($) {
    $(document).on('click', '#webnlive_ai_assistant_adjustment_btn', function(event) {
        event.preventDefault(); // Prevent default behavior

        $('#webnlive_ai_assistant_adjustment_section').slideToggle(400);

        var icon = $('#webnlive_ai_assistant_plus_icon');

        if ($('#webnlive_ai_assistant_adjustment_section').is(':visible')) {
            icon.removeClass('dashicons-plus').addClass('dashicons-minus');
        } else {
            icon.removeClass('dashicons-minus').addClass('dashicons-plus');
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    // ------------------------------
    // Prompt Suggestion Logic
    // ------------------------------
    var promptBox = document.getElementById('webnlive_ai_assistant_prompt_box');
    var promptSuggestions = [
        "Tell me more about the impact of AI on business.",
        "What are the challenges faced by AI technology?",
        "Describe the future of AI in healthcare.",
        "Give me an overview of AI ethics and privacy issues."
    ];

    var promptTypingInterval;
    var isPromptTyping = false;
    var promptSuggestionIndex = 0;

    function typePromptSuggestions() {
        if (isPromptTyping || !promptBox) return;

        isPromptTyping = true;
        var suggestion = promptSuggestions[promptSuggestionIndex];
        var charIndex = 0;
        promptBox.value = '';
        promptBox.classList.add('typing-animation');

        promptTypingInterval = setInterval(function () {
            if (charIndex < suggestion.length) {
                promptBox.value += suggestion[charIndex++];
            } else {
                clearInterval(promptTypingInterval);
                promptBox.classList.remove('typing-animation');
                isPromptTyping = false;

                promptSuggestionIndex = (promptSuggestionIndex + 1) % promptSuggestions.length;
                setTimeout(typePromptSuggestions, 2000);
            }
        }, 100);
    }

    if (promptBox) {
        typePromptSuggestions();

        promptBox.addEventListener('focus', function () {
            if (isPromptTyping) {
                clearInterval(promptTypingInterval);
                promptBox.classList.remove('typing-animation');
                promptBox.value = '';
                isPromptTyping = false;
            }
        });
    }
});

//Method Model Update
jQuery(document).ready(function($) {
    $('#webnlive_ai_assistant_api_method').change(function() {
        var selectedMethod = $(this).val();
        var models = webnlive_ai_assistant.models;
        var $modelDropdown = $('#webnlive_ai_assistant_api_model');

        $modelDropdown.empty();

        if (models[selectedMethod]) {
            $.each(models[selectedMethod], function(key, value) {
                $modelDropdown.append('<option value="' + key + '">' + value + '</option>');
            });
        }
    });
});

// Common content generation logic for both content generator page and metabox
document.addEventListener("DOMContentLoaded", function () {
    const generateBtn = document.getElementById('webnlive_ai_assistant_generate_content_btn');
    const loaderContainer = document.getElementById('webnlive-ai-assistant-loader-container');
    const previewModal = document.getElementById('webnlive_ai_assistant_preview_modal');
    const previewContent = document.getElementById('webnlive_ai_assistant_preview_content');

    // If no button found, stop script execution
    if (!generateBtn) return;

    generateBtn.addEventListener('click', function (e) {
        e.preventDefault();

        // Show loader
        if (loaderContainer) loaderContainer.style.display = 'block';

        // Collect prompt and API options
        const promptBox = document.getElementById('webnlive_ai_assistant_prompt_box');
        const apiMethodEl = document.getElementById('webnlive_ai_assistant_api_method');
        const apiModelEl = document.getElementById('webnlive_ai_assistant_api_model');

        const prompt = promptBox ? promptBox.value.trim() : '';
        const apiMethod = apiMethodEl ? apiMethodEl.value : '';
        const apiModel = apiModelEl ? apiModelEl.value : '';

        // Validation
        if (!prompt) {
            alert(webnlive_ai_assistant.messages.empty_prompt);
            if (promptBox) promptBox.focus();
            if (loaderContainer) loaderContainer.style.display = 'none';
            return;
        }

        if (!apiMethod) {
            alert(webnlive_ai_assistant.messages.select_api_method);
            if (apiMethodEl) apiMethodEl.focus();
            if (loaderContainer) loaderContainer.style.display = 'none';
            return;
        }

        if (!apiModel) {
            alert(webnlive_ai_assistant.messages.select_api_model);
            if (apiModelEl) apiModelEl.focus();
            if (loaderContainer) loaderContainer.style.display = 'none';
            return;
        }

        // Settings for content generation
        const settings = {
            seoEnabled: true,
            grammarCheck: false,
            plagiarismCheck: false
        };

        // Build default hint
        let defaultHint = "Generate a well-structured and engaging article following these guidelines:\n\n";
        defaultHint += "Title and Headings:\n- Use H1 for the main title, H2 for sections, and H3 for sub-sections.\n- Maintain a logical flow with bullet points and lists.\n\n";

        if (settings.seoEnabled) {
            defaultHint += "SEO Optimization:\n- Integrate focus and LSI keywords naturally.\n- Avoid keyword stuffing.\n\n";
        }
        if (settings.grammarCheck) {
            defaultHint += "Grammar:\n- Use proper grammar and transition words.\n\n";
        }
        if (settings.plagiarismCheck) {
            defaultHint += "Uniqueness:\n- Ensure it's 100% plagiarism-free.\n\n";
        }

        defaultHint += "Now, generate a high-quality article on the following topic:\n";
        const promptWithHint = defaultHint + prompt;

        const previousFocus = document.activeElement;

        // Send AJAX request
        fetch(webnlive_ai_assistant.ajax_url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                action: 'webnlive_ai_assistant_generate_content',
                nonce: webnlive_ai_assistant.nonce,
                prompt: promptWithHint,
                api_method: apiMethod,
                api_model: apiModel
            })
        })
        .then(res => res.json())
        .then(data => {
            if (loaderContainer) loaderContainer.style.display = 'none';

            if (data.success) {
                let content = data.data.generated_content;

                // Convert markdown-like content to HTML
                content = content.replace(/^#+\s*(.*)$/gm, '<h2>$1</h2>')
                                 .replace(/\n\s*\n/g, '</p><p>')
                                 .replace(/\n/g, ' ')
                                 .replace(/\*/g, '')
                                 .trim();
                content = `<p>${content}</p>`.replace(/<p>\s*<\/p>/g, '');

                // Fill title field (works in both metabox and content page if field exists)
                const titleField = document.getElementById('aicb_title');
                if (titleField) {
                    const firstHeading = content.match(/<h2>(.*?)<\/h2>/);
                    titleField.value = firstHeading ? firstHeading[1] : "";
                }

                // Fill excerpt field if exists
                const excerptField = document.getElementById('webnlive_ai_assistant_excerpt');
                if (excerptField) {
                    let cleanText = content.replace(/<[^>]+>/g, '');
                    let sentences = cleanText.split('.').map(s => s.trim()).filter(Boolean);
                    let excerpt = sentences.slice(0, 3).join('. ') + (sentences.length > 3 ? '...' : '');
                    excerpt = excerpt.substring(0, 200).trim();
                    let lastDot = excerpt.lastIndexOf('.');
                    excerpt = lastDot !== -1 ? excerpt.substring(0, lastDot + 1) : excerpt + '...';
                    excerptField.value = excerpt;
                }

                if (previousFocus) previousFocus.focus();

                // Show preview modal (if exists)
                if (previewContent) {
                    previewContent.innerHTML = `<div style="font-size: 18px; line-height: 1.8; color: #555;">${content}</div>`;
                }
                if (previewModal) previewModal.style.display = 'block';

                // Insert into editor (Gutenberg or TinyMCE)
                // Insert into editor (Gutenberg or TinyMCE)
                const insertBtn = document.getElementById('webnlive_ai_assistant_insert_content');
                
                if (insertBtn) {
                    insertBtn.onclick = function(e) {
                        e.preventDefault();
                
                        // Get content directly from preview div
                        const previewContentDiv = document.getElementById('webnlive_ai_assistant_preview_content');
                        if (!previewContentDiv) {
                            alert(webnlive_ai_assistant.messages.generate_error);
                            return;
                        }
                
                        const trimmedContent = previewContentDiv.innerHTML.replace(/\s+/g, ' ').trim();
                
                        // Classic TinyMCE
                        if (typeof tinymce !== 'undefined' && tinymce.activeEditor) {
                            tinymce.activeEditor.setContent(trimmedContent);
                        }
                        // Gutenberg editor
                        else if (typeof wp !== 'undefined' && wp.data && wp.data.dispatch) {
                            wp.data.dispatch('core/editor').editPost({ content: trimmedContent });
                        }
                        else {
                            alert(webnlive_ai_assistant.messages.editor_missing);
                        }
                
                        // Hide preview modal
                        const previewModal = document.getElementById('webnlive_ai_assistant_preview_modal');
                        if (previewModal) previewModal.style.display = 'none';
                    };
                }

                // Copy to clipboard
                const copyBtn = document.getElementById('webnlive_ai_assistant_copy_content');
                if (copyBtn) {
                    copyBtn.onclick = function (e) {
                        e.preventDefault();
                        const text = previewContent ? previewContent.innerText : '';
                        navigator.clipboard.writeText(text).then(() => {
                            alert(webnlive_ai_assistant.messages.copy_success);
                        }).catch(err => {
                            console.error("Copy failed", err);
                        });
                    };
                }
            } else {
                alert(data.data.error || webnlive_ai_assistant.messages.generate_error);
            }
        })
        .catch(err => {
            if (loaderContainer) loaderContainer.style.display = 'none';
            alert(webnlive_ai_assistant.messages.server_error);
            console.error("Fetch error:", err);
        });
    });
});