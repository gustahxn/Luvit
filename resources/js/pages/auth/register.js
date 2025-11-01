import "../../../css/pages/auth/register.css"; // CSS da página

// Multi-step form logic with enhanced username validation
document.addEventListener('DOMContentLoaded', function() {
    // Form elements
    const step1 = document.getElementById("step1");
    const step2 = document.getElementById("step2");
    const nextBtn = document.getElementById("nextBtn");
    const backBtn = document.getElementById("backBtn");
    const submitBtn = document.getElementById("submitBtn");
    const form = document.getElementById("registerForm");
    const progressBar = document.getElementById("progress-bar");

    // Step indicators
    const stepIndicator1 = document.getElementById("step-indicator-1");
    const stepIndicator2 = document.getElementById("step-indicator-2");
    const connector1 = document.getElementById("connector-1");

    // Form inputs
    const nameInput = document.getElementById("name");
    const usernameInput = document.getElementById("username");
    const emailInput = document.getElementById("email");
    const passwordInput = document.getElementById("password");
    const passwordConfirmInput = document.getElementById(
        "password_confirmation"
    );
    const profileInput = document.getElementById("profile_picture");
    const imagePreview = document.getElementById("imagePreview");
    const bioTextarea = document.getElementById("bio");
    const bioCounter = document.getElementById("bio-counter");

    // Username validation elements
    const usernameFeedback = document.getElementById("username-feedback");
    const usernameStatus = document.getElementById("username-status");

    // Validation states
    let currentStep = 1;
    let usernameCheckTimeout = null;
    let usernameAvailable = false;

    // Step management
    function updateStepIndicators(step) {
        if (step === 1) {
            stepIndicator1.classList.add("active");
            stepIndicator2.classList.remove("active");
            connector1.classList.remove("active");
            progressBar.style.width = "50%";
        } else {
            stepIndicator1.classList.add("active");
            stepIndicator2.classList.add("active");
            connector1.classList.add("active");
            progressBar.style.width = "100%";
        }
    }

    function showStep(step) {
        if (step === 1) {
            step1.classList.remove("hidden");
            step2.classList.add("hidden");
        } else {
            step1.classList.add("hidden");
            step2.classList.remove("hidden");
        }
        updateStepIndicators(step);
        currentStep = step;
    }

    // Username availability check
    async function checkUsernameAvailability(username) {
        if (!username || username.length < 3) {
            return { available: false, message: "Username muito curto" };
        }

        // Validate username format
        const usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;
        if (!usernameRegex.test(username)) {
            return { available: false, message: "Apenas letras, números e _" };
        }

        try {
            // Simulate API call - replace with actual endpoint
            const response = await fetch(
                `/api/check-username?username=${encodeURIComponent(username)}`,
                {
                    method: "GET",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN":
                            document.querySelector('meta[name="csrf-token"]')
                                ?.content || "",
                    },
                }
            );

            if (response.ok) {
                const data = await response.json();
                return data;
            } else {
                // For demo purposes, simulate random availability
                const isAvailable = Math.random() > 0.3; // 70% chance of being available
                return {
                    available: isAvailable,
                    message: isAvailable
                        ? "Username disponível!"
                        : "Username já está em uso",
                };
            }
        } catch (error) {
            console.error("Error checking username:", error);
            return {
                available: false,
                message: "Erro ao verificar disponibilidade",
            };
        }
    }

    function updateUsernameStatus(status, message, isChecking = false) {
        usernameStatus.textContent = message;
        usernameStatus.className = "username-status";

        // Remove previous status classes from input
        usernameInput.classList.remove("valid", "invalid");

        // Clear feedback icon
        usernameFeedback.innerHTML = "";

        if (isChecking) {
            usernameStatus.classList.add("checking");
            usernameFeedback.innerHTML = `
                <svg class="w-5 h-5 text-purple-500 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
            `;
        } else if (status === "available") {
            usernameStatus.classList.add("available");
            usernameInput.classList.add("valid");
            usernameAvailable = true;
            usernameFeedback.innerHTML = `
                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            `;
        } else if (status === "unavailable") {
            usernameStatus.classList.add("unavailable");
            usernameInput.classList.add("invalid");
            usernameAvailable = false;
            usernameFeedback.innerHTML = `
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            `;
        } else if (status === "invalid") {
            usernameStatus.classList.add("invalid");
            usernameInput.classList.add("invalid");
            usernameAvailable = false;
            usernameFeedback.innerHTML = `
                <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>
            `;
        }
    }

    // Form validation
    function validateStep1() {
        const name = nameInput.value.trim();
        const username = usernameInput.value.trim();
        const email = emailInput.value.trim();
        const password = passwordInput.value;
        const passwordConfirm = passwordConfirmInput.value;

        // Reset previous error states
        [
            nameInput,
            usernameInput,
            emailInput,
            passwordInput,
            passwordConfirmInput,
        ].forEach((input) => {
            input.classList.remove("invalid");
        });

        let isValid = true;
        let errors = [];

        // Name validation
        if (!name || name.length < 2) {
            nameInput.classList.add("invalid");
            errors.push("Nome deve ter pelo menos 2 caracteres");
            isValid = false;
        }

        // Username validation
        const usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;
        if (!username || !usernameRegex.test(username)) {
            usernameInput.classList.add("invalid");
            errors.push(
                "Username deve ter 3-20 caracteres (apenas letras, números e _)"
            );
            isValid = false;
        } else if (!usernameAvailable) {
            usernameInput.classList.add("invalid");
            errors.push("Username não está disponível");
            isValid = false;
        }

        // Email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email || !emailRegex.test(email)) {
            emailInput.classList.add("invalid");
            errors.push("Email deve ser válido");
            isValid = false;
        }

        // Password validation
        if (!password || password.length < 8) {
            passwordInput.classList.add("invalid");
            errors.push("Senha deve ter pelo menos 8 caracteres");
            isValid = false;
        }

        // Password confirmation
        if (password !== passwordConfirm) {
            passwordConfirmInput.classList.add("invalid");
            errors.push("Senhas não conferem");
            isValid = false;
        }

        if (!isValid) {
            showNotification(errors.join(", "), "error");
        }

        return isValid;
    }

    // Password strength checker
    function updatePasswordStrength(password) {
        const strengthBars = document.querySelectorAll(".strength-bar");
        let strength = 0;

        // Reset all bars
        strengthBars.forEach((bar) => {
            bar.className = "strength-bar";
        });

        if (password.length >= 8) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password) || /[^A-Za-z0-9]/.test(password)) strength++;

        // Apply strength classes
        for (let i = 0; i < strength; i++) {
            if (strength <= 1) {
                strengthBars[i].classList.add("weak");
            } else if (strength <= 2) {
                strengthBars[i].classList.add("medium");
            } else {
                strengthBars[i].classList.add("strong");
            }
        }
    }

    // Real-time validation setup
    function setupRealTimeValidation() {
        // Name validation
        nameInput.addEventListener("input", function () {
            if (this.value.trim().length >= 2) {
                this.classList.remove("invalid");
                this.classList.add("valid");
            } else {
                this.classList.remove("valid");
                this.classList.add("invalid");
            }
        });

        // Username validation with availability check
        usernameInput.addEventListener("input", function () {
            const username = this.value
                .toLowerCase()
                .replace(/[^a-zA-Z0-9_]/g, "");
            this.value = username;

            // Clear previous timeout
            if (usernameCheckTimeout) {
                clearTimeout(usernameCheckTimeout);
            }

            if (username.length === 0) {
                updateUsernameStatus(
                    "",
                    "Escolha um nome único (3-20 caracteres, apenas letras, números e _)"
                );
                return;
            }

            if (username.length < 3) {
                updateUsernameStatus(
                    "invalid",
                    "Username muito curto (mínimo 3 caracteres)"
                );
                return;
            }

            if (username.length > 20) {
                updateUsernameStatus(
                    "invalid",
                    "Username muito longo (máximo 20 caracteres)"
                );
                return;
            }

            // Show checking status
            updateUsernameStatus(
                "checking",
                "Verificando disponibilidade...",
                true
            );

            // Debounce the availability check
            usernameCheckTimeout = setTimeout(async () => {
                const result = await checkUsernameAvailability(username);

                if (result.available) {
                    updateUsernameStatus(
                        "available",
                        result.message || "Username disponível!"
                    );
                } else {
                    updateUsernameStatus(
                        "unavailable",
                        result.message || "Username não disponível"
                    );
                }
            }, 800);
        });

        // Email validation
        emailInput.addEventListener("input", function () {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (emailRegex.test(this.value)) {
                this.classList.remove("invalid");
                this.classList.add("valid");
            } else {
                this.classList.remove("valid");
                this.classList.add("invalid");
            }
        });

        // Password validation and strength
        passwordInput.addEventListener("input", function () {
            updatePasswordStrength(this.value);

            if (this.value.length >= 8) {
                this.classList.remove("invalid");
                this.classList.add("valid");
            } else {
                this.classList.remove("valid");
                this.classList.add("invalid");
            }

            // Check password confirmation match
            if (passwordConfirmInput.value) {
                if (this.value === passwordConfirmInput.value) {
                    passwordConfirmInput.classList.remove("invalid");
                    passwordConfirmInput.classList.add("valid");
                } else {
                    passwordConfirmInput.classList.remove("valid");
                    passwordConfirmInput.classList.add("invalid");
                }
            }
        });

        // Password confirmation validation
        passwordConfirmInput.addEventListener("input", function () {
            if (this.value === passwordInput.value && this.value.length >= 8) {
                this.classList.remove("invalid");
                this.classList.add("valid");
            } else {
                this.classList.remove("valid");
                this.classList.add("invalid");
            }
        });

        // Bio character counter
        bioTextarea.addEventListener("input", function () {
            const length = this.value.length;
            bioCounter.textContent = `${length}/500 caracteres`;

            bioCounter.className = "char-counter";
            if (length > 450) {
                bioCounter.classList.add("warning");
            }
            if (length >= 500) {
                bioCounter.classList.add("error");
            }
        });
    }

    // Profile picture preview
    profileInput.addEventListener("change", function () {
        const file = this.files[0];
        if (file) {
            // Validate file size (max 5MB)
            if (file.size > 5 * 1024 * 1024) {
                showNotification(
                    "Imagem muito grande. Máximo 5MB permitido.",
                    "error"
                );
                this.value = "";
                return;
            }

            // Validate file type
            if (!file.type.startsWith("image/")) {
                showNotification(
                    "Por favor, selecione apenas arquivos de imagem.",
                    "error"
                );
                this.value = "";
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                imagePreview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    // Navigation handlers
    nextBtn.addEventListener("click", function () {
        if (validateStep1()) {
            // Add loading state
            nextBtn.classList.add("loading");
            nextBtn.disabled = true;

            // Simulate processing delay
            setTimeout(() => {
                showStep(2);
                nextBtn.classList.remove("loading");
                nextBtn.disabled = false;
            }, 800);
        }
    });

    // Para o enter não skipar a Step2
    step1.addEventListener("keydown", function (e) {
        if (e.key === "Enter") {
            e.preventDefault(); 
            nextBtn.click(); 
        }
    });

    backBtn.addEventListener("click", function () {
        showStep(1);
    });

    // Form submission
    form.addEventListener("submit", function (e) {
        // Final validation
        if (!usernameAvailable) {
            e.preventDefault();
            showNotification(
                "Por favor, escolha um username disponível antes de continuar.",
                "error"
            );
            showStep(1);
            usernameInput.focus();
            return;
        }

        submitBtn.classList.add("loading");
        submitBtn.disabled = true;

        // Re-enable after 10 seconds (fallback)
        setTimeout(() => {
            submitBtn.classList.remove("loading");
            submitBtn.disabled = false;
        }, 10000);
    });

    // Notification system
    function showNotification(message, type = "info") {
        // Remove existing notifications
        const existingNotifications =
            document.querySelectorAll(".notification");
        existingNotifications.forEach((notif) => notif.remove());

        const notification = document.createElement("div");
        const bgColor = type === "error" ? "bg-red-500" : "bg-blue-500";

        notification.className = `notification fixed top-4 right-4 ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg z-50 max-w-sm transition-all duration-300 transform translate-x-full`;
        notification.innerHTML = `
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0 mt-0.5">
                    ${
                        type === "error"
                            ? '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>'
                            : '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>'
                    }
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium">${message}</p>
                </div>
                <button class="flex-shrink-0 ml-2" onclick="this.parentElement.parentElement.remove()">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </div>
        `;

        document.body.appendChild(notification);

        // Animate in
        setTimeout(() => {
            notification.classList.remove("translate-x-full");
        }, 100);

        // Auto remove after 5 seconds
        setTimeout(() => {
            notification.classList.add("translate-x-full");
            setTimeout(() => notification.remove(), 300);
        }, 5000);
    }

    // Initialize
    setupRealTimeValidation();
    updateStepIndicators(1);

    // Initialize bio counter
    bioCounter.textContent = "0/500 caracteres";

    console.log(
        "🎨 Enhanced Register Page with Username - Loaded successfully!"
    );
});