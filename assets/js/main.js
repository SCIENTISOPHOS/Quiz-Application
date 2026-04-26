// Script principal pour MyIUC Quiz
document.addEventListener("DOMContentLoaded", () => {
    // Gestion du thème
    const themeToggleBtn = document.getElementById("theme-toggle-btn")
    const themeIcon = themeToggleBtn.querySelector("i")

    // Vérifier si l'utilisateur a déjà une préférence de thème
    const savedTheme = localStorage.getItem("theme")

    // Vérifier la préférence système
    const prefersDarkScheme = window.matchMedia("(prefers-color-scheme: dark)")

    // Appliquer le thème initial
    if (savedTheme === "dark" || (!savedTheme && prefersDarkScheme.matches)) {
        document.documentElement.setAttribute("data-theme", "dark")
        themeIcon.classList.replace("fa-sun", "fa-moon")
    } else {
        document.documentElement.setAttribute("data-theme", "light")
        themeIcon.classList.replace("fa-moon", "fa-sun")
    }

    // Fonction pour basculer le thème
    function toggleTheme() {
        const currentTheme = document.documentElement.getAttribute("data-theme")
        const newTheme = currentTheme === "light" ? "dark" : "light"

        document.documentElement.setAttribute("data-theme", newTheme)
        localStorage.setItem("theme", newTheme)

        // Mettre à jour l'icône
        if (newTheme === "dark") {
            themeIcon.classList.replace("fa-sun", "fa-moon")
        } else {
            themeIcon.classList.replace("fa-moon", "fa-sun")
        }
    }

    // Ajouter l'événement de clic au bouton
    themeToggleBtn.addEventListener("click", toggleTheme)

    // Écouter les changements de préférence système
    prefersDarkScheme.addEventListener("change", (e) => {
        if (!localStorage.getItem("theme")) {
            if (e.matches) {
                document.documentElement.setAttribute("data-theme", "dark")
                themeIcon.classList.replace("fa-sun", "fa-moon")
            } else {
                document.documentElement.setAttribute("data-theme", "light")
                themeIcon.classList.replace("fa-moon", "fa-sun")
            }
        }
    })

    // Initialiser les tooltips Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map((tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl))

    // Animation pour les éléments qui apparaissent au scroll
    const animateOnScroll = () => {
        const elements = document.querySelectorAll(".animate-on-scroll")

        elements.forEach((element) => {
            const elementPosition = element.getBoundingClientRect().top
            const windowHeight = window.innerHeight

            if (elementPosition < windowHeight - 50) {
                element.classList.add("animated")
            }
        })
    }

    // Ajouter la classe animate-on-scroll aux éléments à animer
    const addAnimationClass = () => {
        const elementsToAnimate = document.querySelectorAll(".card, .summary-card, .top-player, .result-content > div")

        elementsToAnimate.forEach((element) => {
            element.classList.add("animate-on-scroll")
        })
    }

    // Exécuter les fonctions
    addAnimationClass()
    animateOnScroll()

    // Ajouter l'événement de scroll
    window.addEventListener("scroll", animateOnScroll)

    // Fonction pour créer des confettis
    window.createConfetti = () => {
        const confettiCount = 100
        const colors = ["#f39c12", "#2ecc71", "#3498db", "#e74c3c", "#9b59b6"]

        for (let i = 0; i < confettiCount; i++) {
            const confetti = document.createElement("div")
            confetti.className = "confetti"
            confetti.style.left = `${Math.random() * 100}vw`
            confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)]
            confetti.style.animationDelay = `${Math.random() * 3}s`
            confetti.style.width = `${Math.random() * 10 + 5}px`
            confetti.style.height = `${Math.random() * 10 + 5}px`

            document.body.appendChild(confetti)

            // Supprimer le confetti après l'animation
            setTimeout(() => {
                confetti.remove()
            }, 3000)
        }
    }

    // Fonction pour afficher une notification
    window.showNotification = (message) => {
        // Supprimer les notifications existantes
        const existingNotifications = document.querySelectorAll(".notification")
        existingNotifications.forEach((notification) => {
            notification.remove()
        })

        // Créer une nouvelle notification
        const notification = document.createElement("div")
        notification.className = "notification"
        notification.textContent = message

        // Ajouter la notification au body
        document.body.appendChild(notification)

        // Supprimer la notification après 3 secondes
        setTimeout(() => {
            notification.remove()
        }, 3000)
    }
})