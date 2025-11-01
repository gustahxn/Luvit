import "../../../css/pages/auth/register.css";

document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("editProfileForm");
    const nameInput = document.getElementById("name");
    const arrobaInput = document.getElementById("arroba");
    const emailInput = document.getElementById("email");
    const bioTextarea = document.getElementById("bio");
    const bioCounter = document.getElementById("bio-counter");
    const profileInput = document.getElementById("profile_picture");
    const imagePreview = document.getElementById("imagePreview");
    const submitBtn = document.getElementById("submitBtn");

    const currentPasswordInput = document.getElementById("current_password");
    const newPasswordInput = document.getElementById("new_password");
    const newPasswordConfirmInput = document.getElementById(
        "new_password_confirmation"
    );

    const usernameFeedback = document.getElementById("username-feedback");
    const usernameStatus = document.getElementById("username-status");
    let usernameCheckTimeout = null;
    let usernameAvailable = true;
    const originalArroba = arrobaInput.value.toLowerCase().trim();

    console.log("📝 Original arroba:", originalArroba);

    function setupRealTimeValidation() {
        // Nome validation
        nameInput.addEventListener("input", function () {
            if (this.value.trim().length >= 2) {
                this.classList.remove("invalid");
                this.classList.add("valid");
            } else {
                this.classList.remove("valid");
                this.classList.add("invalid");
            }
        });

        // Arroba validation com verificação de disponibilidade
        arrobaInput.addEventListener("input", function () {
            const arroba = this.value
                .toLowerCase()
                .replace(/[^a-zA-Z0-9_]/g, "");
            this.value = arroba;

            if (usernameCheckTimeout) {
                clearTimeout(usernameCheckTimeout);
            }

            // Se for igual ao original, não precisa verificar
            if (arroba === originalArroba) {
                updateUsernameStatus("available", "✓ Nome de usuário atual");
                return;
            }

            if (arroba.length === 0) {
                updateUsernameStatus(
                    "",
                    "3-20 caracteres, apenas letras, números e _"
                );
                return;
            }

            if (arroba.length < 3) {
                updateUsernameStatus(
                    "invalid",
                    "Muito curto (mínimo 3 caracteres)"
                );
                return;
            }

            if (arroba.length > 20) {
                updateUsernameStatus(
                    "invalid",
                    "Muito longo (máximo 20 caracteres)"
                );
                return;
            }

            updateUsernameStatus(
                "checking",
                "Verificando disponibilidade...",
                true
            );

            usernameCheckTimeout = setTimeout(async () => {
                const result = await checkUsernameAvailability(arroba);
                if (result.available) {
                    updateUsernameStatus(
                        "available",
                        result.message || "✓ Nome disponível!"
                    );
                } else {
                    updateUsernameStatus(
                        "unavailable",
                        result.message || "✗ Nome já está em uso"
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

        // Bio counter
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

        // Password validation
        newPasswordInput.addEventListener("input", function () {
            if (this.value.length > 0) {
                updatePasswordStrength(this.value);

                if (this.value.length >= 8) {
                    this.classList.remove("invalid");
                    this.classList.add("valid");
                } else {
                    this.classList.remove("valid");
                    this.classList.add("invalid");
                }

                if (newPasswordConfirmInput.value) {
                    if (this.value === newPasswordConfirmInput.value) {
                        newPasswordConfirmInput.classList.remove("invalid");
                        newPasswordConfirmInput.classList.add("valid");
                    } else {
                        newPasswordConfirmInput.classList.remove("valid");
                        newPasswordConfirmInput.classList.add("invalid");
                    }
                }
            } else {
                document.querySelectorAll(".strength-bar").forEach((bar) => {
                    bar.className = "strength-bar";
                });
            }
        });

        // Password confirmation
        newPasswordConfirmInput.addEventListener("input", function () {
            if (newPasswordInput.value.length > 0) {
                if (
                    this.value === newPasswordInput.value &&
                    this.value.length >= 8
                ) {
                    this.classList.remove("invalid");
                    this.classList.add("valid");
                } else {
                    this.classList.remove("valid");
                    this.classList.add("invalid");
                }
            }
        });
    }

    // ✅ VERIFICAÇÃO DE USERNAME NA API REAL
    async function checkUsernameAvailability(arroba) {
        if (!arroba || arroba.length < 3) {
            return { available: false, message: "Nome muito curto" };
        }

        const usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;
        if (!usernameRegex.test(arroba)) {
            return { available: false, message: "Apenas letras, números e _" };
        }

        try {
            const response = await fetch(
                `/api/check-username?username=${encodeURIComponent(arroba)}`,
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
                console.log("✅ API Response:", data);
                return data;
            } else {
                console.warn("⚠️ API error, status:", response.status);
                return {
                    available: false,
                    message: "Erro ao verificar disponibilidade",
                };
            }
        } catch (error) {
            console.error("❌ Error checking username:", error);
            return {
                available: false,
                message: "Erro ao verificar disponibilidade",
            };
        }
    }

    function updateUsernameStatus(status, message, isChecking = false) {
        usernameStatus.textContent = message;
        usernameStatus.className = "username-status";

        arrobaInput.classList.remove("valid", "invalid");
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
            arrobaInput.classList.add("valid");
            usernameAvailable = true;
            usernameFeedback.innerHTML = `
                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            `;
        } else if (status === "unavailable") {
            usernameStatus.classList.add("unavailable");
            arrobaInput.classList.add("invalid");
            usernameAvailable = false;
            usernameFeedback.innerHTML = `
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            `;
        } else if (status === "invalid") {
            usernameStatus.classList.add("invalid");
            arrobaInput.classList.add("invalid");
            usernameAvailable = false;
            usernameFeedback.innerHTML = `
                <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>
            `;
        }
    }

    function updatePasswordStrength(password) {
        const strengthBars = document.querySelectorAll(".strength-bar");
        let strength = 0;

        strengthBars.forEach((bar) => {
            bar.className = "strength-bar";
        });

        if (password.length >= 8) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password) || /[^A-Za-z0-9]/.test(password)) strength++;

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

    // Form submission validation
    form.addEventListener("submit", function (e) {
        let isValid = true;
        let errors = [];

        if (nameInput.value.trim().length < 2) {
            errors.push("Nome deve ter pelo menos 2 caracteres");
            isValid = false;
        }

        const arrobaRegex = /^[a-zA-Z0-9_]{3,20}$/;
        if (!arrobaRegex.test(arrobaInput.value)) {
            errors.push("Nome de usuário inválido");
            isValid = false;
        }

        if (arrobaInput.value !== originalArroba && !usernameAvailable) {
            errors.push("Nome de usuário não está disponível");
            isValid = false;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(emailInput.value)) {
            errors.push("Email inválido");
            isValid = false;
        }

        if (newPasswordInput.value.length > 0) {
            if (!currentPasswordInput.value) {
                errors.push("Informe a senha atual para alterar a senha");
                isValid = false;
            }

            if (newPasswordInput.value.length < 8) {
                errors.push("Nova senha deve ter pelo menos 8 caracteres");
                isValid = false;
            }

            if (newPasswordInput.value !== newPasswordConfirmInput.value) {
                errors.push("As senhas não conferem");
                isValid = false;
            }
        }

        if (!isValid) {
            e.preventDefault();
            showNotification(errors.join(", "), "error");
            return false;
        }

        submitBtn.classList.add("loading");
        submitBtn.disabled = true;
    });

    function showNotification(message, type = "info") {
        const existingNotifications =
            document.querySelectorAll(".notification");
        existingNotifications.forEach((notif) => notif.remove());

        const notification = document.createElement("div");
        let bgColor = "bg-blue-500";

        if (type === "error") {
            bgColor = "bg-red-500";
        } else if (type === "success") {
            bgColor = "bg-green-500";
        }

        notification.className = `notification fixed top-4 right-4 ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg z-50 max-w-sm transition-all duration-300 transform translate-x-full`;
        notification.innerHTML = `
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0 mt-0.5">
                    ${
                        type === "error"
                            ? '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>'
                            : type === "success"
                            ? '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>'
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

        setTimeout(() => {
            notification.classList.remove("translate-x-full");
        }, 100);

        setTimeout(() => {
            notification.classList.add("translate-x-full");
            setTimeout(() => notification.remove(), 300);
        }, 5000);
    }

    // Initialize
    setupRealTimeValidation();

    console.log("🎨 Edit Profile Page - Loaded successfully!");
});
