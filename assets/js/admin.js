document.addEventListener('DOMContentLoaded', function() {
    const methodSelect = document.getElementById('webnlive_ai_assistant_default_api_method');
    const modelSelect  = document.getElementById('webnlive_ai_assistant_default_api_model');

    if (!methodSelect || !modelSelect) return;

    function updateModelOptions() {
        const selectedMethod = methodSelect.value;
        const currentSelectedModel = modelSelect.value;

        modelSelect.innerHTML = '';

        if (webnliveModels[selectedMethod]) {
            Object.entries(webnliveModels[selectedMethod]).forEach(([value, label]) => {
                const option = document.createElement('option');
                option.value = value;
                option.textContent = label;

                if (value === currentSelectedModel) option.selected = true;
                modelSelect.appendChild(option);
            });
        }
    }

    // Initial population
    updateModelOptions();

    // Update on method change
    methodSelect.addEventListener('change', updateModelOptions);
});