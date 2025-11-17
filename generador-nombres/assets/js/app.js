/**
 * Generador de Nombres - Aplicación Frontend
 */

document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('generatorForm');
    const letterInput = document.getElementById('letter');
    const saveCheckbox = document.getElementById('save');
    const alertBox = document.getElementById('alert');
    const resultsContainer = document.getElementById('results');
    const resultsList = document.getElementById('resultsList');

    // API endpoint
    const API_URL = './api/names.php';

    // Event Listeners
    form.addEventListener('submit', handleSubmit);
    
    // Convertir a mayúsculas automáticamente
    letterInput.addEventListener('input', function() {
        this.value = this.value.toUpperCase().slice(0, 1);
    });

    /**
     * Manejador del formulario
     */
    async function handleSubmit(e) {
        e.preventDefault();
        
        const letter = letterInput.value.trim();
        const save = saveCheckbox.checked;
        const genderRadio = document.querySelector('input[name="gender"]:checked');
        const gender = genderRadio ? genderRadio.value : 'any';

        // Limpiar UI
        clearUI();

        // Validación básica
        if (!letter) {
            showAlert('Por favor, ingresa una letra (A-Z)', 'error');
            return;
        }

        try {
            // Mostrar loading
            showAlert('Generando nombres...', 'info');
            
            // Realizar petición
            const response = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    letter: letter,
                    save: save,
                    gender: gender
                })
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.error || 'Error desconocido');
            }

            // Mostrar resultados
            displayResults(data.results, data.count);
            showAlert(`✓ Se generaron ${data.count} nombre(s) exitosamente`, 'success');

        } catch (error) {
            showAlert(`Error: ${error.message}`, 'error');
            console.error('Error:', error);
        }
    }

    /**
     * Mostrar resultados
     */
    function displayResults(results, count) {
        if (!results || results.length === 0) {
            showAlert('No se generaron nombres', 'info');
            return;
        }

        resultsList.innerHTML = '';
        
        results.forEach(result => {
            const li = document.createElement('li');
            li.className = `result-item ${result.saved ? 'saved' : 'not-saved'}`;
            li.innerHTML = `
                <span class="name">${escapeHtml(result.name)}</span>
                <span class="badge ${result.saved ? 'bg-success' : 'bg-warning'}">
                    ${result.saved ? 'Guardado' : 'No guardado'}
                </span>
                ${result.error ? `<div class="error">Error: ${escapeHtml(result.error)}</div>` : ''}
            `;
            resultsList.appendChild(li);
        });

        resultsContainer.classList.add('show');
    }

    /**
     * Mostrar alerta
     */
    function showAlert(message, type = 'info') {
        alertBox.textContent = message;
        alertBox.className = `alert alert-${type} show`;
        
        // Auto-ocultar después de 5 segundos si es success
        if (type === 'success') {
            setTimeout(() => {
                alertBox.classList.remove('show');
            }, 5000);
        }
    }

    /**
     * Limpiar UI
     */
    function clearUI() {
        alertBox.classList.remove('show');
        resultsContainer.classList.remove('show');
        resultsList.innerHTML = '';
    }

    /**
     * Escapar HTML para evitar XSS
     */
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    }
});
