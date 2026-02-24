document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('bookForm');
    
    // Écouteur pour le submit (Partie 2)
    form.addEventListener('submit', function(event) {
        // Valider tous les champs
        const validations = [
            validateTitle(),
            validateAuthor(),
            validateDate(),
            validateLanguage(),
            validateStatus(),
            validateCopies(),
            validateCategory()
        ];
        
        // Si tout est valide, on laisse le formulaire se soumettre
        if (validations.every(v => v === true)) {
            // Allow form to submit naturally
            return true;
        } else {
            // Prevent submission if validation fails
            event.preventDefault();
            alert("❌ Veuillez corriger les erreurs avant de soumettre.");
            return false;
        }
    });
    
    // ===== PARTIE 3 : Validation en temps réel =====
    
    // 1. Title - keyup (à chaque touche)
    document.getElementById('title').addEventListener('keyup', function() {
        validateTitle();
    });
    
    // 2. Author - blur (quand on quitte le champ)
    document.getElementById('author').addEventListener('blur', function() {
        validateAuthor();
    });
    
    // 3. Publication Date - change (quand la date change)
    document.getElementById('publicationDate').addEventListener('change', function() {
        validateDate();
    });
    
    // 4. Language - change (quand on clique sur un radio)
    document.getElementById('languageAN').addEventListener('change', function() {
        if (this.checked) validateLanguage();
    });
    
    document.getElementById('languageFR').addEventListener('change', function() {
        if (this.checked) validateLanguage();
    });
    
    // Écouteurs optionnels pour les autres champs
    document.getElementById('copies').addEventListener('input', validateCopies);
    document.getElementById('status').addEventListener('change', validateStatus);
    document.getElementById('category').addEventListener('change', validateCategory);
});

// ===== FONCTIONS DE VALIDATION =====

function showMessage(field, isError, message) {
    const errorEl = document.getElementById(field + 'Error');
    const successEl = document.getElementById(field + 'Success');
    
    if (isError) {
        errorEl.textContent = message;
        successEl.textContent = '';
    } else {
        errorEl.textContent = '';
        successEl.textContent = '✓ Valide';
    }
}

// 1. Title - validation keyup
function validateTitle() {
    const title = document.getElementById('title').value.trim();
    
    if (title.length < 3) {
        showMessage('title', true, 'Minimum 3 caractères');
        return false;
    } else {
        showMessage('title', false, '');
        return true;
    }
}

// 2. Author - validation blur
function validateAuthor() {
    const author = document.getElementById('author').value.trim();
    
    if (author.length < 3) {
        showMessage('author', true, 'Minimum 3 caractères');
        return false;
    }
    
    // Vérifier lettres et espaces seulement
    const regex = /^[A-Za-zÀ-ÿ\s]+$/;
    if (!regex.test(author)) {
        showMessage('author', true, 'Uniquement des lettres et espaces');
        return false;
    }
    
    showMessage('author', false, '');
    return true;
}

// 3. Date - validation change
function validateDate() {
    const dateInput = document.getElementById('publicationDate').value;
    const errorEl = document.getElementById('dateError');
    const successEl = document.getElementById('dateSuccess');
    
    if (!dateInput) {
        errorEl.textContent = 'Date obligatoire';
        successEl.textContent = '';
        return false;
    }
    
    errorEl.textContent = '';
    successEl.textContent = '✓ Date valide';
    return true;
}

// 4. Language - validation change avec drapeaux
function validateLanguage() {
    const langAN = document.getElementById('languageAN').checked;
    const langFR = document.getElementById('languageFR').checked;
    const errorEl = document.getElementById('languageError');
    const flagEl = document.getElementById('languageFlag');
    
    if (!langAN && !langFR) {
        errorEl.textContent = 'Sélectionnez AN ou FR';
        flagEl.textContent = '';
        flagEl.style.color = '';
        return false;
    }
    
    errorEl.textContent = '';
    
    if (langFR) {
        flagEl.textContent = '🇫🇷 Français';
        flagEl.style.color = 'green';
    } else if (langAN) {
        flagEl.textContent = '🇬🇧 Anglais';
        flagEl.style.color = 'blue';
    }
    
    return true;
}

// 5. Status
function validateStatus() {
    const status = document.getElementById('status').value;
    
    if (status !== 'Disponible' && status !== 'Indisponible') {
        showMessage('status', true, 'Sélectionnez un statut');
        return false;
    }
    
    showMessage('status', false, '');
    return true;
}

// 6. Copies
function validateCopies() {
    const copies = document.getElementById('copies').value;
    const num = parseInt(copies);
    
    if (isNaN(num) || num < 1) {
        showMessage('copies', true, 'Entier positif ≥ 1');
        return false;
    }
    
    showMessage('copies', false, '');
    return true;
}

// 7. Category
function validateCategory() {
    const category = document.getElementById('category').value;
    
    if (!category) {
        showMessage('category', true, 'Sélectionnez une catégorie');
        return false;
    }
    
    showMessage('category', false, '');
    return true;
}