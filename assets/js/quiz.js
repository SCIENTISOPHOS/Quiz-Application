document.addEventListener("DOMContentLoaded", () => {
    // Éléments du DOM
    const quizForm = document.getElementById("quiz-form")
    const timerElement = document.getElementById("timer")
    const currentQuestionElement = document.getElementById("current-question")
    const totalQuestionsElement = document.getElementById("total-questions")
    const quizResult = document.getElementById("quiz-result")
    const progressBar = document.getElementById("quiz-progress-bar")

    // Variables pour le quiz
    let currentQuestion = 1
    const totalQuestions = document.querySelectorAll(".question-card").length
    let startTime = new Date()
    let timerInterval
    const answers = {}
    let quizData

    // Initialiser le timer
    startTimer()

    // Mettre à jour le nombre total de questions
    if (totalQuestionsElement) {
        totalQuestionsElement.textContent = totalQuestions
    }

    // Mettre à jour la barre de progression
    updateProgressBar(1)

    // Ajouter des classes d'animation aux cartes de questions
    document.querySelectorAll(".question-card").forEach((card) => {
        card.classList.add("slide-in")
    })

    // Gérer les boutons "Suivant"
    document.querySelectorAll(".next-question").forEach((button) => {
        button.addEventListener("click", function() {
            // Vérifier si une option est sélectionnée
            const questionCard = this.closest(".question-card")
            const questionId = questionCard.id.split("-")[1]
            const selectedOption = questionCard.querySelector('input[type="radio"]:checked')

            if (!selectedOption) {
                // Animation de secousse pour indiquer une erreur
                questionCard.classList.add("shake")
                setTimeout(() => {
                    questionCard.classList.remove("shake")
                }, 500)

                // Afficher une notification
                showNotification("Veuillez sélectionner une réponse avant de continuer.")
                return
            }

            // Enregistrer la réponse
            const questionDataId = selectedOption.getAttribute("data-question-id")
            answers[questionDataId] = selectedOption.value

            // Animation de sortie
            questionCard.classList.remove("slide-in")
            questionCard.classList.add("slide-out")

            // Passer à la question suivante après l'animation
            setTimeout(() => {
                questionCard.style.display = "none"
                questionCard.classList.remove("slide-out")

                // Afficher la question suivante
                const nextQuestionId = Number.parseInt(questionId) + 1
                const nextQuestionCard = document.getElementById(`question-${nextQuestionId}`)

                if (nextQuestionCard) {
                    nextQuestionCard.style.display = "block"
                    nextQuestionCard.classList.add("slide-in")

                    // Mettre à jour l'indicateur de progression
                    if (currentQuestionElement) {
                        currentQuestionElement.textContent = nextQuestionId
                        updateProgressBar(nextQuestionId)
                    }

                    currentQuestion = nextQuestionId
                }
            }, 300)
        })
    })

    // Gérer les boutons "Précédent"
    document.querySelectorAll(".prev-question").forEach((button) => {
        button.addEventListener("click", function() {
            const questionCard = this.closest(".question-card")
            const questionId = questionCard.id.split("-")[1]

            // Animation de sortie
            questionCard.classList.remove("slide-in")
            questionCard.classList.add("slide-out")

            // Revenir à la question précédente après l'animation
            setTimeout(() => {
                questionCard.style.display = "none"
                questionCard.classList.remove("slide-out")

                // Afficher la question précédente
                const prevQuestionId = Number.parseInt(questionId) - 1
                const prevQuestionCard = document.getElementById(`question-${prevQuestionId}`)

                if (prevQuestionCard) {
                    prevQuestionCard.style.display = "block"
                    prevQuestionCard.classList.add("slide-in")

                    // Mettre à jour l'indicateur de progression
                    if (currentQuestionElement) {
                        currentQuestionElement.textContent = prevQuestionId
                        updateProgressBar(prevQuestionId)
                    }

                    currentQuestion = prevQuestionId
                }
            }, 300)
        })
    })

    // Gérer le bouton "Terminer le quiz"
    const submitButton = document.querySelector(".submit-quiz")
    if (submitButton) {
        submitButton.addEventListener("click", function() {
            // Vérifier si une option est sélectionnée
            const questionCard = this.closest(".question-card")
            const selectedOption = questionCard.querySelector('input[type="radio"]:checked')

            if (!selectedOption) {
                // Animation de secousse pour indiquer une erreur
                questionCard.classList.add("shake")
                setTimeout(() => {
                    questionCard.classList.remove("shake")
                }, 500)

                // Afficher une notification
                showNotification("Veuillez sélectionner une réponse avant de terminer le quiz.")
                return
            }

            // Enregistrer la dernière réponse
            const questionDataId = selectedOption.getAttribute("data-question-id")
            answers[questionDataId] = selectedOption.value

            // Arrêter le timer
            clearInterval(timerInterval)
            const endTime = new Date()
            const timeTaken = Math.floor((endTime - startTime) / 1000) // en secondes

            // Préparer les données à envoyer
            quizData = {
                category: quizForm.getAttribute("data-category"),
                answers: answers,
                timeTaken: timeTaken,
            }

            // Animation de chargement
            showLoading()

            // Envoyer les données au serveur
            submitQuizResults(quizData, timeTaken)
        })
    }

    // Fonction pour démarrer le timer
    function startTimer() {
        startTime = new Date()

        timerInterval = setInterval(() => {
            const currentTime = new Date()
            const elapsedTime = Math.floor((currentTime - startTime) / 1000) // en secondes

            const minutes = Math.floor(elapsedTime / 60)
            const seconds = elapsedTime % 60

            timerElement.textContent = `${minutes.toString().padStart(2, "0")}:${seconds.toString().padStart(2, "0")}`
        }, 1000)
    }

    // Fonction pour mettre à jour la barre de progression
    function updateProgressBar(questionNumber) {
        if (progressBar) {
            const progress = (questionNumber / totalQuestions) * 100
            progressBar.style.width = `${progress}%`
            progressBar.setAttribute("aria-valuenow", progress)
        }
    }

    // Fonction pour soumettre les résultats du quiz
    function submitQuizResults(quizData, timeTaken) {
        fetch("save_result.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify(quizData),
            })
            .then((response) => response.json())
            .then((data) => {
                hideLoading()
                if (data.success) {
                    displayResults(data.data, timeTaken)
                } else {
                    showNotification("Erreur: " + data.message)
                        // Afficher quand même les résultats en cas d'erreur
                    calculateAndDisplayResults(timeTaken)
                }
            })
            .catch((error) => {
                hideLoading()
                console.error("Erreur:", error)
                showNotification("Une erreur est survenue. Vos résultats seront calculés localement.")
                    // Afficher quand même les résultats en cas d'erreur
                calculateAndDisplayResults(timeTaken)
            })
    }

    // Fonction pour calculer et afficher les résultats localement (en cas d'erreur serveur)
    function calculateAndDisplayResults(timeTaken) {
        // Calculer le score localement
        let score = 0

        // Parcourir les questions et vérifier les réponses
        if (window.quizData && Array.isArray(window.quizData)) {
            window.quizData.forEach((question) => {
                const questionId = question.id
                const userAnswerId = answers[questionId]

                if (userAnswerId) {
                    // Trouver l'option sélectionnée
                    const selectedOption = question.options.find((option) => option.id == userAnswerId)
                    if (selectedOption && selectedOption.is_correct == 1) {
                        score++
                    }
                }
            })
        } else {
            console.error("quizData is not available or is not an array.")
            return // Exit the function if quizData is not valid
        }

        // Afficher les résultats
        const resultData = {
            score: score,
            total_questions: totalQuestions,
            percentage: Math.round((score / totalQuestions) * 100),
        }

        displayResults(resultData, timeTaken)
    }

    // Fonction pour afficher les résultats
    function displayResults(resultData, timeTaken) {
        // Cacher le formulaire de quiz avec animation
        quizForm.style.opacity = 0
        setTimeout(() => {
            quizForm.style.display = "none"

            // Afficher les résultats avec animation
            quizResult.style.display = "block"
            setTimeout(() => {
                quizResult.style.opacity = 1
            }, 100)

            // Mettre à jour les valeurs
            document.getElementById("score-value").textContent = resultData.score
            document.getElementById("score-total").textContent = resultData.total_questions
            document.getElementById("score-percentage").textContent = resultData.percentage

            // Ajouter une classe en fonction du score
            const scoreCircle = document.querySelector(".score-circle")
            if (resultData.percentage >= 80) {
                scoreCircle.classList.add("high")
                    // Ajouter des confettis pour les bons scores
                createConfetti()
            } else if (resultData.percentage >= 50) {
                scoreCircle.classList.add("medium")
            } else {
                scoreCircle.classList.add("low")
            }

            // Formater le temps
            const minutes = Math.floor(timeTaken / 60)
            const seconds = timeTaken % 60
            document.getElementById("result-time").textContent =
                `${minutes.toString().padStart(2, "0")}:${seconds.toString().padStart(2, "0")}`

            // Afficher un message en fonction du score
            const resultMessage = document.getElementById("result-message")
            let message = ""

            if (resultData.percentage >= 90) {
                message = "Excellent ! Vous avez une maîtrise exceptionnelle du sujet. 🏆"
            } else if (resultData.percentage >= 70) {
                message = "Très bien ! Vous avez de bonnes connaissances sur ce sujet. 👏"
            } else if (resultData.percentage >= 50) {
                message = "Bien ! Vous avez des connaissances correctes, mais il y a encore place à l'amélioration. 👍"
            } else if (resultData.percentage >= 30) {
                message = "Vous avez quelques connaissances de base, mais vous devriez réviser ce sujet. 📚"
            } else {
                message = "Il semble que ce sujet soit nouveau pour vous. Continuez à apprendre ! 💪"
            }

            resultMessage.textContent = message

            // Animer les boutons d'action
            document.querySelectorAll(".result-actions .btn").forEach((btn, index) => {
                btn.style.opacity = 0
                btn.style.transform = "translateY(20px)"
                setTimeout(
                    () => {
                        btn.style.transition = "all 0.5s ease"
                        btn.style.opacity = 1
                        btn.style.transform = "translateY(0)"
                    },
                    500 + index * 200,
                )
            })
        }, 500)
    }

    // Fonction pour afficher l'animation de chargement
    function showLoading() {
        // Créer l'élément de chargement
        const loading = document.createElement("div")
        loading.className = "loading"
        loading.id = "loading-indicator"

        // Ajouter au formulaire
        quizForm.appendChild(loading)
        quizForm.style.opacity = 0.7
    }

    // Fonction pour cacher l'animation de chargement
    function hideLoading() {
        const loading = document.getElementById("loading-indicator")
        if (loading) {
            loading.remove()
        }
        quizForm.style.opacity = 1
    }

    // Mock functions for showNotification and createConfetti
    function showNotification(message) {
        alert(message) // Replace with your desired notification implementation
    }

    function createConfetti() {
        // Replace with your desired confetti implementation
        console.log("Confetti!")
    }
})