function webnlive_ai_assistant_toggle_visibility(fieldId, iconElement) {
    const inputField = document.getElementById(fieldId);
    if (inputField.type === 'text') {
        inputField.type = 'password';
        iconElement.className = 'dashicons dashicons-visibility';
    } else {
        inputField.type = 'text';
        iconElement.className = 'dashicons dashicons-hidden';
    }
}
